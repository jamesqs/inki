<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\VoiceAssistantController;
use App\Http\Controllers\Api\EmailPreviewController;
use App\Http\Controllers\Api\StatisticsController;
use App\Http\Controllers\Api\AnalyticsController;

// Authentication Routes (rate limited + bot protection)
Route::middleware(['throttle:5,1', 'turnstile'])->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

// Partner Registration (rate limited + bot protection)
Route::middleware(['throttle:3,1', 'turnstile'])->group(function () {
    Route::post('/partner/register', [\App\Http\Controllers\Api\PartnerRegistrationController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/user', [AuthController::class, 'user'])->middleware('auth:sanctum');

// Debug endpoint to check auth and role
if (config('app.env') !== 'production') {
    Route::get('/debug/auth', function (Request $request) {
        $user = $request->user();

        return response()->json([
            'authenticated' => $user !== null,
            'user' => $user ? [
                'id' => $user->id,
                'email' => $user->email,
                'role' => $user->role,
                'role_type' => gettype($user->role),
                'role_is_null' => $user->role === null,
            ] : null,
            'token_check' => $request->bearerToken() ? 'Token present' : 'No token',
        ]);
    })->middleware('auth:sanctum');
}

// User Profile Routes
Route::put('/user/profile', [AuthController::class, 'updateProfile'])->middleware('auth:sanctum');
Route::post('/user/profile-picture', [AuthController::class, 'uploadProfilePicture'])->middleware('auth:sanctum');
Route::delete('/user/profile-picture', [AuthController::class, 'deleteProfilePicture'])->middleware('auth:sanctum');

// Social Authentication Routes (rate limited)
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/auth/google', [AuthController::class, 'googleAuth']);
    Route::post('/auth/facebook', [AuthController::class, 'facebookAuth']);
});

// Password Reset Routes (rate limited)
Route::middleware('throttle:3,1')->group(function () {
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
});

// Invitation acceptance (optional auth)
Route::post('/invitation/accept', [\App\Http\Controllers\Api\PartnerCompanyController::class, 'acceptInvitation'])
    ->middleware('auth:sanctum');
Route::get('/invitation/{token}', function (string $token) {
    $invitation = \App\Models\CompanyInvitation::where('token', $token)
        ->where('status', 'pending')
        ->where('expires_at', '>', now())
        ->with('company:id,name')
        ->first();

    if (!$invitation) {
        return response()->json(['message' => 'Érvénytelen vagy lejárt meghívó.'], 404);
    }

    return response()->json([
        'company_name' => $invitation->company->name,
        'email' => $invitation->email,
        'expires_at' => $invitation->expires_at->toIso8601String(),
    ]);
});

// public endpoints for basic data and public information
Route::group(['prefix' => 'public/v1'], function () {
    Route::get('/', function (Request $request) {
        return json_encode('echo bázis');
    });

    // Estates Module Routes
    Route::prefix('estate')->group(function () {
        Route::get('/', [App\Modules\Estates\Http\Controllers\EstateController::class, 'index']);
        Route::get('/featured', [App\Modules\Estates\Http\Controllers\EstateController::class, 'getFeatured']);
        Route::get('/heatmap', [App\Modules\Estates\Http\Controllers\EstateController::class, 'heatmapData']);
        Route::get('/street-search', [App\Modules\Estates\Http\Controllers\EstateController::class, 'streetSearch']);
        Route::get('/{Estate}', [App\Modules\Estates\Http\Controllers\EstateController::class, 'show']);
    });

    // Projects Public Routes
    Route::prefix('project')->group(function () {
        Route::get('/', [App\Modules\Estates\Http\Controllers\ProjectController::class, 'publicIndex']);
        Route::get('/{slug}', [App\Modules\Estates\Http\Controllers\ProjectController::class, 'publicShow']);
    });

    // Highlight Types Public Routes
    Route::prefix('highlight-type')->group(function () {
        Route::get('/', [App\Modules\Estates\Http\Controllers\HighlightTypeController::class, 'index']);
        Route::get('/slug/{slug}', [App\Modules\Estates\Http\Controllers\HighlightTypeController::class, 'getBySlug']);
    });

    // Homepage Blocks Public Routes
    Route::get('/homepage/blocks', [App\Http\Controllers\HomepageBlockController::class, 'getPublicConfig']);

    // Category Module Routes
    Route::prefix('category')->group(function () {
        Route::get('/', [App\Modules\Categories\Http\Controllers\CategoryController::class, 'index']);
        Route::get('/{category}', [App\Modules\Categories\Http\Controllers\CategoryController::class, 'show']);

        Route::get('/{category}/attributes', [App\Modules\Categories\Http\Controllers\CategoryController::class, 'getAttributes']);
        Route::get('/{category}/subcategories', [App\Modules\Categories\Http\Controllers\SubcategoryController::class, 'getByCategoryId']);
    });

    // Subcategory Module Routes
    Route::prefix('subcategory')->group(function () {
        Route::get('/', [App\Modules\Categories\Http\Controllers\SubcategoryController::class, 'index']);
        Route::get('/{subcategory}', [App\Modules\Categories\Http\Controllers\SubcategoryController::class, 'show']);
        Route::get('/{subcategory}/attributes', [App\Modules\Categories\Http\Controllers\SubcategoryController::class, 'getAttributes']);
    });

    // Locations Module Routes
    Route::prefix('location')->group(function () {
        Route::get('/search', [App\Modules\Locations\Http\Controllers\LocationController::class, 'search']);
        Route::get('/search-by-zip', [App\Modules\Locations\Http\Controllers\LocationController::class, 'searchByZip']);
        Route::get('/', [App\Modules\Locations\Http\Controllers\LocationController::class, 'index']);
    });

    // Districts Module Routes
    Route::prefix('district')->group(function () {
        Route::get('/search', [App\Modules\Locations\Http\Controllers\DistrictController::class, 'search']);
        Route::get('/', [App\Modules\Locations\Http\Controllers\DistrictController::class, 'index']);
        Route::get('/{district}', [App\Modules\Locations\Http\Controllers\DistrictController::class, 'show']);
    });

    // Attributes Module Routes
    Route::prefix('attribute')->group(function () {
        Route::get('/', [App\Modules\Attributes\Http\Controllers\AttributeController::class, 'index']);
        Route::get('/{Attribute}', [App\Modules\Attributes\Http\Controllers\AttributeController::class, 'show']);
    });

    // Counties Module Routes
    Route::prefix('county')->group(function () {
        Route::get('/', [App\Modules\Counties\Http\Controllers\CountyController::class, 'index']);
    });

    // Media Module Routes
    Route::prefix('media')->group(function () {
        Route::get('/', [App\Modules\Media\Http\Controllers\MediaController::class, 'index']);
        Route::get('/{media}', [App\Modules\Media\Http\Controllers\MediaController::class, 'show']);
    });

    // Statistics Module Routes
    Route::prefix('statistics')->group(function () {
        Route::post('/pricing-analysis', [App\Modules\Statistics\Http\Controllers\StatisticsController::class, 'getPricingAnalysis']);
        Route::get('/market-trends', [App\Modules\Statistics\Http\Controllers\StatisticsController::class, 'getMarketTrends']);
        Route::get('/price-distribution', [App\Modules\Statistics\Http\Controllers\StatisticsController::class, 'getPriceDistribution']);
        Route::get('/market-insights', [App\Modules\Statistics\Http\Controllers\StatisticsController::class, 'getMarketInsights']);
        Route::get('/available-attributes', [App\Modules\Statistics\Http\Controllers\StatisticsController::class, 'getAvailableAttributes']);
    });

    // Blog Module Routes
    Route::prefix('blog')->group(function () {
        Route::get('/', [App\Modules\Blog\Http\Controllers\BlogPostController::class, 'index']);
        Route::get('/{blogPost}', [App\Modules\Blog\Http\Controllers\BlogPostController::class, 'show']);
    });

    // News Module Routes
    Route::prefix('news')->group(function () {
        Route::get('/', [App\Modules\News\Http\Controllers\NewsArticleController::class, 'index']);
        Route::get('/{newsArticle}', [App\Modules\News\Http\Controllers\NewsArticleController::class, 'show']);
    });

    // Seller Profile Route
    Route::get('seller/{id}', [App\Modules\Users\Http\Controllers\SellerController::class, 'show']);

    // Feature Flags (public)
    Route::get('/feature-flags', [App\Http\Controllers\Api\FeatureFlagController::class, 'publicIndex']);

    // Analytics tracking (public endpoint - no auth required)
    Route::post('/analytics/track', [AnalyticsController::class, 'track']);

    // Bug Report (public endpoint - no auth required)
    Route::post('/bug-report', [App\Http\Controllers\Api\BugReportController::class, 'store']);

    // Static Pages (public)
    Route::get('/static-pages/{slug}', [App\Http\Controllers\Api\StaticPageController::class, 'show']);
});

// private endpoints for authenticated users
Route::prefix('private/v1/user')->middleware(['auth:sanctum', 'role:user'])->group(function () {
    // Estates - users can create and manage their own properties
    Route::prefix('estate')->group(function () {
        Route::post('/', [App\Modules\Estates\Http\Controllers\EstateController::class, 'store']);
        Route::get('/my', [App\Modules\Estates\Http\Controllers\EstateController::class, 'myEstates']);
        Route::get('/{id}', [App\Modules\Estates\Http\Controllers\EstateController::class, 'showForUser']);
        Route::put('/{estate}', [App\Modules\Estates\Http\Controllers\EstateController::class, 'update']);
        Route::delete('/{estate}', [App\Modules\Estates\Http\Controllers\EstateController::class, 'destroy']);

        // Status workflow
        Route::post('/{estate}/submit', [App\Modules\Estates\Http\Controllers\EstateController::class, 'submitForReview']);
        Route::post('/{estate}/cancel-review', [App\Modules\Estates\Http\Controllers\EstateController::class, 'cancelReview']);

        // Property removal with statistics
        Route::post('/{id}/remove', [App\Modules\Estates\Http\Controllers\EstateController::class, 'remove']);

        // Photo management
        Route::post('/{estate}/photos', [App\Modules\Estates\Http\Controllers\EstateController::class, 'uploadPhotos']);
        Route::delete('/{estate}/photos/{photoId}', [App\Modules\Estates\Http\Controllers\EstateController::class, 'deletePhoto']);
        Route::put('/{estate}/photos/reorder', [App\Modules\Estates\Http\Controllers\EstateController::class, 'reorderPhotos']);

        // Floor plan management
        Route::post('/{estate}/floor-plan', [App\Modules\Estates\Http\Controllers\EstateController::class, 'uploadFloorPlan']);
        Route::delete('/{estate}/floor-plan', [App\Modules\Estates\Http\Controllers\EstateController::class, 'deleteFloorPlan']);
    });

    // Messages - users can communicate about estates
    Route::prefix('messages')->group(function () {
        Route::get('/conversations', [App\Modules\Messages\Http\Controllers\MessageController::class, 'getConversations']);
        Route::get('/unread-count', [App\Modules\Messages\Http\Controllers\MessageController::class, 'getUnreadCount']);
        Route::get('/estate/{estateId}', [App\Modules\Messages\Http\Controllers\MessageController::class, 'getMessagesForEstate']);
        Route::get('/estate/{estateId}/user/{userId}', [App\Modules\Messages\Http\Controllers\MessageController::class, 'getConversationWith']);
        Route::post('/send', [App\Modules\Messages\Http\Controllers\MessageController::class, 'sendMessage'])->middleware(['throttle:10,1', 'turnstile']);
        Route::put('/{messageId}/read', [App\Modules\Messages\Http\Controllers\MessageController::class, 'markAsRead']);
        Route::put('/estate/{estateId}/user/{senderId}/read', [App\Modules\Messages\Http\Controllers\MessageController::class, 'markConversationAsRead']);
        Route::delete('/{messageId}', [App\Modules\Messages\Http\Controllers\MessageController::class, 'deleteMessage']);
    });

    // Favorites - users can save properties to their favorites
    Route::prefix('favorites')->group(function () {
        Route::get('/', [FavoriteController::class, 'index']);
        Route::post('/', [FavoriteController::class, 'store']);
        Route::delete('/{estateId}', [FavoriteController::class, 'destroy']);
        Route::get('/check/{estateId}', [FavoriteController::class, 'check']);
    });

    // Saved searches - users can save searches and AI results
    Route::prefix('saved-searches')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\SavedSearchController::class, 'index']);
        Route::post('/', [App\Http\Controllers\Api\SavedSearchController::class, 'store']);
        Route::delete('/{id}', [App\Http\Controllers\Api\SavedSearchController::class, 'destroy']);
        Route::put('/{id}/notifications', [App\Http\Controllers\Api\SavedSearchController::class, 'toggleNotifications']);
    });

    // Analytics - get analytics for user's own estates
    Route::prefix('analytics')->group(function () {
        Route::get('/estate/{estateId}', [AnalyticsController::class, 'getEstateAnalytics']);
    });
});

// AI Voice Assistant - authenticated users only
Route::prefix('private/v1/ai')->middleware(['auth:sanctum'])->group(function () {
    Route::post('/speech-to-text', [VoiceAssistantController::class, 'speechToText']);
    Route::post('/text-to-speech', [VoiceAssistantController::class, 'textToSpeech']);
    Route::post('/voice-assistant', [VoiceAssistantController::class, 'processConversation']);
});

// Newsletter User Preferences Routes (Authenticated users)
Route::middleware('auth:sanctum')->prefix('private/v1/newsletter-preferences')->group(function () {
    Route::get('/', [App\Http\Controllers\Api\UserNewsletterPreferenceController::class, 'show']);
    Route::put('/', [App\Http\Controllers\Api\UserNewsletterPreferenceController::class, 'update']);
    Route::post('/unsubscribe/{type}', [App\Http\Controllers\Api\UserNewsletterPreferenceController::class, 'unsubscribe']);
});

// Newsletter Tracking Routes (Public - no auth required)
Route::prefix('newsletter/track')->group(function () {
    Route::get('/open/{newsletter}/{user}/{token}', [App\Http\Controllers\NewsletterTrackingController::class, 'trackOpen'])->name('newsletter.track.open');
    Route::get('/click/{newsletter}/{user}/{token}', [App\Http\Controllers\NewsletterTrackingController::class, 'trackClick'])->name('newsletter.track.click');
});

// private endpoints for authenticated company users (partner app)
Route::prefix('private/v1/partner')->middleware(['auth:sanctum', 'role:company-user'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\Api\PartnerDashboardController::class, 'index']);

    // Estate management
    Route::prefix('estate')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\PartnerEstateController::class, 'index']);
        Route::get('/counts', [\App\Http\Controllers\Api\PartnerEstateController::class, 'counts']);
        Route::get('/price-stats', [\App\Http\Controllers\Api\PartnerEstateController::class, 'priceStats']);
        Route::post('/', [\App\Http\Controllers\Api\PartnerEstateController::class, 'store']);
        Route::get('/{id}', [\App\Http\Controllers\Api\PartnerEstateController::class, 'show']);
        Route::put('/{estate}', [\App\Http\Controllers\Api\PartnerEstateController::class, 'update']);
        Route::delete('/{estate}', [\App\Http\Controllers\Api\PartnerEstateController::class, 'destroy']);

        // Status workflow
        Route::post('/{estate}/submit', [\App\Http\Controllers\Api\PartnerEstateController::class, 'submitForReview']);

        // Photo management
        Route::post('/{estate}/photos', [\App\Http\Controllers\Api\PartnerEstateController::class, 'uploadPhotos']);
        Route::delete('/{estate}/photos/{photoId}', [\App\Http\Controllers\Api\PartnerEstateController::class, 'deletePhoto']);
        Route::put('/{estate}/photos/reorder', [\App\Http\Controllers\Api\PartnerEstateController::class, 'reorderPhotos']);
        Route::post('/{estate}/photos/{photoId}/analyze', [\App\Http\Controllers\Api\PartnerEstateController::class, 'analyzePhoto']);
    });

    // Company management
    Route::prefix('company')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\PartnerCompanyController::class, 'show']);
        Route::put('/', [\App\Http\Controllers\Api\PartnerCompanyController::class, 'update']);
        Route::get('/members', [\App\Http\Controllers\Api\PartnerCompanyController::class, 'members']);
        Route::post('/invite', [\App\Http\Controllers\Api\PartnerCompanyController::class, 'invite']);
        Route::get('/invitations', [\App\Http\Controllers\Api\PartnerCompanyController::class, 'pendingInvitations']);
        Route::delete('/invitations/{invitationId}', [\App\Http\Controllers\Api\PartnerCompanyController::class, 'cancelInvitation']);
        Route::delete('/members/{userId}', [\App\Http\Controllers\Api\PartnerCompanyController::class, 'removeMember']);
    });

    // Credit management
    Route::prefix('credits')->group(function () {
        Route::get('/balance', [\App\Http\Controllers\Api\PartnerCreditController::class, 'balance']);
        Route::get('/transactions', [\App\Http\Controllers\Api\PartnerCreditController::class, 'transactions']);
        Route::get('/team', [\App\Http\Controllers\Api\PartnerCreditController::class, 'teamOverview']);
        Route::post('/purchase', [\App\Http\Controllers\Api\PartnerCreditController::class, 'purchase']);
        Route::post('/allocate', [\App\Http\Controllers\Api\PartnerCreditController::class, 'allocate']);
    });

    // Boost management
    Route::prefix('boosts')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\PartnerBoostController::class, 'index']);
        Route::post('/preview-position', [\App\Http\Controllers\Api\PartnerBoostController::class, 'previewPosition']);
        Route::post('/', [\App\Http\Controllers\Api\PartnerBoostController::class, 'store']);
        Route::put('/{boost}', [\App\Http\Controllers\Api\PartnerBoostController::class, 'update']);
        Route::post('/{boost}/pause', [\App\Http\Controllers\Api\PartnerBoostController::class, 'pause']);
        Route::post('/{boost}/resume', [\App\Http\Controllers\Api\PartnerBoostController::class, 'resume']);
        Route::post('/{boost}/stop', [\App\Http\Controllers\Api\PartnerBoostController::class, 'stop']);
    });

    // Feed
    Route::prefix('feed')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\PartnerFeedController::class, 'index']);
        Route::post('/', [\App\Http\Controllers\Api\PartnerFeedController::class, 'store']);
        Route::delete('/{id}', [\App\Http\Controllers\Api\PartnerFeedController::class, 'destroy']);
        Route::post('/{feedItem}/comment', [\App\Http\Controllers\Api\PartnerFeedController::class, 'comment']);
        Route::delete('/comment/{comment}', [\App\Http\Controllers\Api\PartnerFeedController::class, 'deleteComment']);
    });

    // Partner messages (inquiries from users about company estates)
    Route::prefix('messages')->group(function () {
        Route::get('/conversations', [\App\Http\Controllers\Api\PartnerMessageController::class, 'conversations']);
        Route::get('/estate/{estateId}/user/{userId}', [\App\Http\Controllers\Api\PartnerMessageController::class, 'show']);
        Route::post('/send', [\App\Http\Controllers\Api\PartnerMessageController::class, 'send']);
    });

    // Internal chat
    Route::prefix('chat')->group(function () {
        Route::get('/conversations', [\App\Http\Controllers\Api\PartnerChatController::class, 'conversations']);
        Route::get('/conversations/{conversationId}/messages', [\App\Http\Controllers\Api\PartnerChatController::class, 'messages']);
        Route::post('/send', [\App\Http\Controllers\Api\PartnerChatController::class, 'send']);
        Route::put('/conversations/{conversationId}/read', [\App\Http\Controllers\Api\PartnerChatController::class, 'markRead']);
        Route::get('/members', [\App\Http\Controllers\Api\PartnerChatController::class, 'members']);
        Route::get('/unread-count', [\App\Http\Controllers\Api\PartnerChatController::class, 'unreadCount']);
    });

    // Documents
    Route::prefix('documents')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\PartnerDocumentController::class, 'index']);
        Route::post('/', [\App\Http\Controllers\Api\PartnerDocumentController::class, 'store']);
        Route::put('/{id}', [\App\Http\Controllers\Api\PartnerDocumentController::class, 'update']);
        Route::delete('/{id}', [\App\Http\Controllers\Api\PartnerDocumentController::class, 'destroy']);
        Route::get('/{id}/download', [\App\Http\Controllers\Api\PartnerDocumentController::class, 'download']);
    });

    // Notifications
    Route::prefix('notifications')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\PartnerNotificationController::class, 'index']);
        Route::get('/unread-count', [\App\Http\Controllers\Api\PartnerNotificationController::class, 'unreadCount']);
        Route::put('/all/read', [\App\Http\Controllers\Api\PartnerNotificationController::class, 'markAllRead']);
        Route::put('/{id}/read', [\App\Http\Controllers\Api\PartnerNotificationController::class, 'markAsRead']);
        Route::delete('/{id}', [\App\Http\Controllers\Api\PartnerNotificationController::class, 'destroy']);
    });
});

// private endpoints for authenticated admins
Route::prefix('private/v1/admin')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    // Attributes Module Routes
    Route::prefix('attribute')->group(function () {
        Route::post('/', [App\Modules\Attributes\Http\Controllers\AttributeController::class, 'store']);
        Route::put('/{attribute}', [App\Modules\Attributes\Http\Controllers\AttributeController::class, 'update']);
        Route::delete('/{attribute}', [App\Modules\Attributes\Http\Controllers\AttributeController::class, 'destroy']);
    });

    // Categories Module Routes
    Route::prefix('category')->group(function () {
        Route::post('/', [App\Modules\Categories\Http\Controllers\CategoryController::class, 'store']);
        Route::put('/{category}', [App\Modules\Categories\Http\Controllers\CategoryController::class, 'update']);
        Route::delete('/{category}', [App\Modules\Categories\Http\Controllers\CategoryController::class, 'destroy']);

        Route::post('/{category}/attributes', [App\Modules\Categories\Http\Controllers\CategoryController::class, 'attachAttributes']);
        Route::put('/{category}/attributes', [App\Modules\Categories\Http\Controllers\CategoryController::class, 'syncAttributes']);
        Route::delete('/{category}/attributes', [App\Modules\Categories\Http\Controllers\CategoryController::class, 'detachAttributes']);
        Route::put('/{category}/attributes/{attribute}', [App\Modules\Categories\Http\Controllers\CategoryController::class, 'updateAttributePivot']);
    });

    // Subcategories Module Routes
    Route::prefix('subcategory')->group(function () {
        Route::post('/', [App\Modules\Categories\Http\Controllers\SubcategoryController::class, 'store']);
        Route::put('/{subcategory}', [App\Modules\Categories\Http\Controllers\SubcategoryController::class, 'update']);
        Route::delete('/{subcategory}', [App\Modules\Categories\Http\Controllers\SubcategoryController::class, 'destroy']);

        Route::post('/{subcategory}/attributes', [App\Modules\Categories\Http\Controllers\SubcategoryController::class, 'attachAttributes']);
        Route::put('/{subcategory}/attributes', [App\Modules\Categories\Http\Controllers\SubcategoryController::class, 'syncAttributes']);
        Route::delete('/{subcategory}/attributes', [App\Modules\Categories\Http\Controllers\SubcategoryController::class, 'detachAttributes']);
        Route::put('/{subcategory}/attributes/{attribute}', [App\Modules\Categories\Http\Controllers\SubcategoryController::class, 'updateAttributePivot']);
    });


    // Counties Module Routes
    Route::prefix('county')->group(function () {
        Route::post('/', [App\Modules\Counties\Http\Controllers\CountyController::class, 'store']);
        Route::put('/{county}', [App\Modules\Counties\Http\Controllers\CountyController::class, 'update']);
        Route::delete('/{county}', [App\Modules\Counties\Http\Controllers\CountyController::class, 'destroy']);
    });

    // Companies Module Routes
    Route::prefix('company')->group(function () {
        Route::get('/', [App\Modules\Companies\Http\Controllers\CompanyController::class, 'index']);
        Route::post('/', [App\Modules\Companies\Http\Controllers\CompanyController::class, 'store']);
        Route::get('/{company}', [App\Modules\Companies\Http\Controllers\CompanyController::class, 'show']);
        Route::put('/{company}', [App\Modules\Companies\Http\Controllers\CompanyController::class, 'update']);
        Route::delete('/{company}', [App\Modules\Companies\Http\Controllers\CompanyController::class, 'destroy']);

        // Company users management
        Route::get('/{company}/users', [App\Modules\Companies\Http\Controllers\CompanyController::class, 'users']);
        Route::post('/{company}/users', [App\Modules\Companies\Http\Controllers\CompanyController::class, 'addUser']);
        Route::delete('/{company}/users/{user}', [App\Modules\Companies\Http\Controllers\CompanyController::class, 'removeUser']);
    });

    // Estates Module Routes
    Route::prefix('estate')->group(function () {
        Route::post('/', [App\Modules\Estates\Http\Controllers\EstateController::class, 'store']);
        Route::put('/{estate}', [App\Modules\Estates\Http\Controllers\EstateController::class, 'update']);
        Route::post('/{estate}/update', [App\Modules\Estates\Http\Controllers\EstateController::class, 'update']); // POST fallback for FormData
        Route::delete('/{estate}', [App\Modules\Estates\Http\Controllers\EstateController::class, 'destroy']);

        // Admin workflow routes
        Route::get('/', [App\Modules\Estates\Http\Controllers\EstateController::class, 'adminIndex']);

        // Featured estates management (Admin only) - MUST be before /{id} route!
        Route::get('/featured', [App\Modules\Estates\Http\Controllers\EstateController::class, 'getFeaturedAdmin']);
        Route::post('/featured/order', [App\Modules\Estates\Http\Controllers\EstateController::class, 'updateFeaturedOrder']);

        Route::get('/pending-review', [App\Modules\Estates\Http\Controllers\EstateController::class, 'getPendingReview']);

        // Admin review system (Admin only) - MUST be before /{id} route!
        Route::get('/pending-admin-review', [App\Modules\Estates\Http\Controllers\EstateController::class, 'getPendingAdminReview']);

        // Get counts by status (Admin only) - MUST be before /{id} route!
        Route::get('/counts', [App\Modules\Estates\Http\Controllers\EstateController::class, 'counts']);

        // Cleanup routes (Admin only) - MUST be before /{id} route!
        Route::get('/cleanup', [App\Modules\Estates\Http\Controllers\EstateController::class, 'cleanup']);
        Route::post('/bulk-delete', [App\Modules\Estates\Http\Controllers\EstateController::class, 'bulkDelete']);

        // Get revision history for estate (Admin only) - MUST be before /{id} route!
        Route::get('/{id}/revisions', [App\Modules\Estates\Http\Controllers\EstateController::class, 'getRevisionHistory']);

        Route::get('/{id}', [App\Modules\Estates\Http\Controllers\EstateController::class, 'showForAdmin']);
        Route::post('/{estate}/approve', [App\Modules\Estates\Http\Controllers\EstateController::class, 'approve']);
        Route::post('/{estate}/reject', [App\Modules\Estates\Http\Controllers\EstateController::class, 'reject']);
        Route::post('/{estate}/return-to-draft', [App\Modules\Estates\Http\Controllers\EstateController::class, 'returnToDraft']);
        Route::delete('/{estate}/force', [App\Modules\Estates\Http\Controllers\EstateController::class, 'forceDelete']);
        Route::post('/{estate}/flag-photos', [App\Modules\Estates\Http\Controllers\EstateController::class, 'flagPhotos']);
        Route::delete('/{estate}/flag-photos', [App\Modules\Estates\Http\Controllers\EstateController::class, 'clearFlaggedPhotos']);
        Route::post('/{estate}/feature', [App\Modules\Estates\Http\Controllers\EstateController::class, 'setFeatured']);
        Route::delete('/{estate}/feature', [App\Modules\Estates\Http\Controllers\EstateController::class, 'removeFeatured']);

        // New highlight system (Admin only)
        Route::post('/{estate}/highlight', [App\Modules\Estates\Http\Controllers\EstateController::class, 'addHighlight']);
        Route::delete('/{estate}/highlight/{highlightTypeId}', [App\Modules\Estates\Http\Controllers\EstateController::class, 'removeHighlight']);
        Route::get('/by-highlight/{highlightTypeSlug}', [App\Modules\Estates\Http\Controllers\EstateController::class, 'getEstatesByHighlightType']);
        Route::post('/highlight/{highlightTypeId}/order', [App\Modules\Estates\Http\Controllers\EstateController::class, 'updateHighlightOrder']);

        // Admin review actions (Admin only)
        Route::post('/{estate}/admin-review/approve', [App\Modules\Estates\Http\Controllers\EstateController::class, 'approveAdminReview']);
        Route::post('/{estate}/admin-review/suggestions', [App\Modules\Estates\Http\Controllers\EstateController::class, 'sendAdminSuggestions']);
        Route::post('/{estate}/admin-review/return-to-draft', [App\Modules\Estates\Http\Controllers\EstateController::class, 'returnToDraftFromAdminReview']);
    });

    // Highlight Types Management (Admin only)
    Route::prefix('highlight-type')->group(function () {
        Route::get('/', [App\Modules\Estates\Http\Controllers\HighlightTypeController::class, 'index']);
        Route::get('/statistics', [App\Modules\Estates\Http\Controllers\HighlightTypeController::class, 'statistics']);
        Route::get('/{id}', [App\Modules\Estates\Http\Controllers\HighlightTypeController::class, 'show']);
        Route::get('/slug/{slug}', [App\Modules\Estates\Http\Controllers\HighlightTypeController::class, 'getBySlug']);
    });

    // Projects Management (Admin only)
    Route::prefix('project')->group(function () {
        Route::get('/', [App\Modules\Estates\Http\Controllers\ProjectController::class, 'index']);
        Route::post('/', [App\Modules\Estates\Http\Controllers\ProjectController::class, 'store']);
        Route::get('/{project}', [App\Modules\Estates\Http\Controllers\ProjectController::class, 'show']);
        Route::put('/{project}', [App\Modules\Estates\Http\Controllers\ProjectController::class, 'update']);
        Route::delete('/{project}', [App\Modules\Estates\Http\Controllers\ProjectController::class, 'destroy']);

        // Project images
        Route::post('/{project}/image', [App\Modules\Estates\Http\Controllers\ProjectController::class, 'addImage']);
        Route::delete('/{project}/image/{image}', [App\Modules\Estates\Http\Controllers\ProjectController::class, 'deleteImage']);
        Route::post('/{project}/images/reorder', [App\Modules\Estates\Http\Controllers\ProjectController::class, 'reorderImages']);

        // Project estates
        Route::post('/{project}/estate', [App\Modules\Estates\Http\Controllers\ProjectController::class, 'addEstate']);
        Route::delete('/{project}/estate/{estateId}', [App\Modules\Estates\Http\Controllers\ProjectController::class, 'removeEstate']);
        Route::put('/{project}/estate/{estateId}', [App\Modules\Estates\Http\Controllers\ProjectController::class, 'updateEstate']);
        Route::get('/{project}/estates/grouped', [App\Modules\Estates\Http\Controllers\ProjectController::class, 'getEstatesGrouped']);
    });

    // Homepage Blocks Management (Admin only)
    Route::prefix('homepage')->group(function () {
        Route::get('/blocks', [App\Http\Controllers\HomepageBlockController::class, 'getAdminConfig']);
        Route::post('/blocks', [App\Http\Controllers\HomepageBlockController::class, 'saveConfig']);
        Route::post('/blocks/publish', [App\Http\Controllers\HomepageBlockController::class, 'publish']);
        Route::post('/blocks/reset', [App\Http\Controllers\HomepageBlockController::class, 'resetToDefault']);
        Route::get('/block-types', [App\Http\Controllers\HomepageBlockController::class, 'getBlockTypes']);
    });

    // Location module routes
    Route::prefix('location')->group(function () {
        Route::post('/', [App\Modules\Locations\Http\Controllers\LocationController::class, 'store']);
        Route::put('/{location}', [App\Modules\Locations\Http\Controllers\LocationController::class, 'update']);
        Route::delete('/{location}', [App\Modules\Locations\Http\Controllers\LocationController::class, 'destroy']);
    });

    // Districts Module Routes (Admin)
    Route::prefix('district')->group(function () {
        Route::post('/', [App\Modules\Locations\Http\Controllers\DistrictController::class, 'store']);
        Route::put('/{district}', [App\Modules\Locations\Http\Controllers\DistrictController::class, 'update']);
        Route::delete('/{district}', [App\Modules\Locations\Http\Controllers\DistrictController::class, 'destroy']);
    });

    // Users Module Routes
    Route::prefix('user')->group(function () {
        Route::get('/', [App\Modules\Users\Http\Controllers\UserController::class, 'index']);
        #Route::post('/', [App\Modules\Users\Http\Controllers\UserController::class, 'store']);
        Route::get('/{user}', [App\Modules\Users\Http\Controllers\UserController::class, 'show']);
        Route::delete('/{user}', [App\Modules\Users\Http\Controllers\UserController::class, 'destroy']);
        #Route::put('/user', [App\Modules\Users\Http\Controllers\UserController::class, 'update']);
    });

    // Blog Module Routes
    Route::prefix('blog')->group(function () {
        Route::post('/', [App\Modules\Blog\Http\Controllers\BlogPostController::class, 'store']);
        Route::put('/{blogPost}', [App\Modules\Blog\Http\Controllers\BlogPostController::class, 'update']);
        Route::delete('/{blogPost}', [App\Modules\Blog\Http\Controllers\BlogPostController::class, 'destroy']);

        // Attach/Detach media
        Route::post('/{blogPost}/media', [App\Modules\Blog\Http\Controllers\BlogPostController::class, 'attachMedia']);
        Route::delete('/{blogPost}/media', [App\Modules\Blog\Http\Controllers\BlogPostController::class, 'detachMedia']);
    });

    // News Module Routes
    Route::prefix('news')->group(function () {
        Route::post('/', [App\Modules\News\Http\Controllers\NewsArticleController::class, 'store']);
        Route::put('/{newsArticle}', [App\Modules\News\Http\Controllers\NewsArticleController::class, 'update']);
        Route::delete('/{newsArticle}', [App\Modules\News\Http\Controllers\NewsArticleController::class, 'destroy']);
    });

    // Media Module Routes (Admin)
    Route::prefix('media')->group(function () {
        Route::post('/upload', [App\Modules\Media\Http\Controllers\MediaController::class, 'upload']);
        Route::put('/{media}', [App\Modules\Media\Http\Controllers\MediaController::class, 'update']);
        Route::delete('/{media}', [App\Modules\Media\Http\Controllers\MediaController::class, 'destroy']);
        Route::delete('/{media}/force', [App\Modules\Media\Http\Controllers\MediaController::class, 'forceDestroy']);
    });

    // Landing Pages Routes (Admin)
    Route::prefix('landing-pages')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\LandingPageController::class, 'index']);
        Route::post('/', [App\Http\Controllers\Api\LandingPageController::class, 'store']);
        Route::get('/{id}', [App\Http\Controllers\Api\LandingPageController::class, 'show']);
        Route::put('/{id}', [App\Http\Controllers\Api\LandingPageController::class, 'update']);
        Route::delete('/{id}', [App\Http\Controllers\Api\LandingPageController::class, 'destroy']);
    });

    // Email Templates Routes (Admin)
    Route::prefix('email-templates')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\EmailTemplateController::class, 'index']);
        Route::get('/{id}', [App\Http\Controllers\Api\EmailTemplateController::class, 'show']);
        Route::put('/{id}', [App\Http\Controllers\Api\EmailTemplateController::class, 'update']);
        Route::get('/{id}/preview', [App\Http\Controllers\Api\EmailTemplateController::class, 'preview']);
        Route::post('/{id}/send-test', [App\Http\Controllers\Api\EmailTemplateController::class, 'sendTest']);
    });

    // Newsletter Routes (Admin)
    Route::prefix('newsletters')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\NewsletterController::class, 'index']);
        Route::post('/', [App\Http\Controllers\Api\NewsletterController::class, 'store']);
        Route::get('/subscriber-stats', [App\Http\Controllers\Api\NewsletterController::class, 'subscriberStats']);
        Route::get('/subscribers', [App\Http\Controllers\Api\NewsletterController::class, 'subscribers']);
        Route::get('/subscribers/export', [App\Http\Controllers\Api\NewsletterController::class, 'exportSubscribers']);
        Route::get('/{id}', [App\Http\Controllers\Api\NewsletterController::class, 'show']);
        Route::put('/{id}', [App\Http\Controllers\Api\NewsletterController::class, 'update']);
        Route::delete('/{id}', [App\Http\Controllers\Api\NewsletterController::class, 'destroy']);
        Route::post('/{id}/send', [App\Http\Controllers\Api\NewsletterController::class, 'send']);
        Route::post('/{id}/send-test', [App\Http\Controllers\Api\NewsletterController::class, 'sendTest']);
        Route::get('/{id}/statistics', [App\Http\Controllers\Api\NewsletterController::class, 'statistics']);
        Route::get('/{id}/recipients', [App\Http\Controllers\Api\NewsletterController::class, 'recipients']);
    });

    // Newsletter Automation Routes (Admin)
    Route::prefix('newsletter-automations')->group(function () {
        Route::get('/trigger-events', [App\Http\Controllers\Api\NewsletterAutomationController::class, 'triggerEvents']);
        Route::get('/', [App\Http\Controllers\Api\NewsletterAutomationController::class, 'index']);
        Route::post('/', [App\Http\Controllers\Api\NewsletterAutomationController::class, 'store']);
        Route::get('/{id}', [App\Http\Controllers\Api\NewsletterAutomationController::class, 'show']);
        Route::put('/{id}', [App\Http\Controllers\Api\NewsletterAutomationController::class, 'update']);
        Route::delete('/{id}', [App\Http\Controllers\Api\NewsletterAutomationController::class, 'destroy']);
        Route::post('/{id}/toggle', [App\Http\Controllers\Api\NewsletterAutomationController::class, 'toggle']);
        Route::get('/{id}/logs', [App\Http\Controllers\Api\NewsletterAutomationController::class, 'logs']);
    });

    // Feature Flags Routes (Admin)
    Route::prefix('feature-flags')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\FeatureFlagController::class, 'index']);
        Route::put('/{key}', [App\Http\Controllers\Api\FeatureFlagController::class, 'update']);
        Route::post('/{key}/toggle', [App\Http\Controllers\Api\FeatureFlagController::class, 'toggle']);
    });

    // Statistics Routes (Admin)
    Route::prefix('statistics')->group(function () {
        Route::get('/dashboard', [StatisticsController::class, 'dashboard']);
        Route::get('/ai-usage', [StatisticsController::class, 'aiUsage']);
    });

    // Static Pages Routes (Admin)
    Route::prefix('static-pages')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\StaticPageController::class, 'index']);
        Route::get('/{slug}', [App\Http\Controllers\Api\StaticPageController::class, 'show']);
        Route::put('/{slug}', [App\Http\Controllers\Api\StaticPageController::class, 'update']);
    });

    // Reports Routes (Admin)
    Route::prefix('reports')->group(function () {
        Route::get('/overview', [App\Http\Controllers\Api\ReportsController::class, 'overview']);
        Route::get('/estates', [App\Http\Controllers\Api\ReportsController::class, 'estates']);
        Route::get('/locations', [App\Http\Controllers\Api\ReportsController::class, 'locations']);
        Route::get('/users', [App\Http\Controllers\Api\ReportsController::class, 'users']);
        Route::get('/engagement', [App\Http\Controllers\Api\ReportsController::class, 'engagement']);
        Route::get('/removals', [App\Http\Controllers\Api\ReportsController::class, 'removals']);
        Route::get('/time-series', [App\Http\Controllers\Api\ReportsController::class, 'timeSeries']);
        Route::get('/daily-active', [App\Http\Controllers\Api\ReportsController::class, 'dailyActive']);
        Route::get('/export', [App\Http\Controllers\Api\ReportsController::class, 'export']);
    });
});

// Public Landing Pages Routes
Route::prefix('landing-pages')->group(function () {
    Route::get('/slug/{slug}', [App\Http\Controllers\Api\LandingPageController::class, 'getBySlug']);
    Route::post('/slug/{slug}/submit', [App\Http\Controllers\Api\LandingPageController::class, 'submitForm']);
});

// Email Preview Routes (Development/Testing only - disable in production!)
if (config('app.env') !== 'production') {
    Route::prefix('email-preview')->group(function () {
        Route::get('/welcome', [EmailPreviewController::class, 'welcome']);
        Route::get('/password-reset', [EmailPreviewController::class, 'passwordReset']);
        Route::get('/estate-uploaded', [EmailPreviewController::class, 'estateUploaded']);
        Route::get('/estate-approved', [EmailPreviewController::class, 'estateApproved']);
        Route::get('/estate-rejected', [EmailPreviewController::class, 'estateRejected']);
        Route::get('/admin-estate-submitted', [EmailPreviewController::class, 'adminEstateSubmitted']);
        Route::get('/new-message', [EmailPreviewController::class, 'newMessage']);
    });

    // Slack test route
    Route::get('/test-slack', function () {
        $estate = \App\Modules\Estates\Models\Estate::first();
        $user = \App\Models\User::first();

        if (!$estate || !$user) {
            return response()->json(['error' => 'No estate or user found in database']);
        }

        $slackService = new \App\Services\SlackNotificationService();
        $result = $slackService->notifyEstateSubmitted($estate, $user);

        return response()->json([
            'success' => $result,
            'webhook_url' => config('services.slack.webhook_url') ? 'configured' : 'NOT configured',
            'estate_id' => $estate->id,
            'user_id' => $user->id,
        ]);
    });
}
