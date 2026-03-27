<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use App\Models\NewsletterAnalytic;
use App\Models\User;
use Illuminate\Http\Request;

class NewsletterTrackingController extends Controller
{
    /**
     * Track newsletter open (via tracking pixel)
     */
    public function trackOpen(Request $request, $newsletter, $user, $token)
    {
        // Verify token
        if (!$this->verifyToken($newsletter, $user, $token)) {
            abort(403);
        }

        $newsletterModel = Newsletter::find($newsletter);
        $userModel = User::find($user);

        if ($newsletterModel && $userModel) {
            // Check if already tracked
            $exists = NewsletterAnalytic::where('newsletter_id', $newsletter)
                ->where('user_id', $user)
                ->where('event_type', 'opened')
                ->exists();

            if (!$exists) {
                NewsletterAnalytic::trackOpened(
                    $newsletterModel,
                    $userModel,
                    $request->userAgent(),
                    $request->ip()
                );
            }
        }

        // Return 1x1 transparent pixel
        return response(base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7'))
            ->header('Content-Type', 'image/gif')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    /**
     * Track newsletter click and redirect
     */
    public function trackClick(Request $request, $newsletter, $user, $token)
    {
        // Verify token
        if (!$this->verifyToken($newsletter, $user, $token)) {
            abort(403);
        }

        $url = $request->query('url');
        if (!$url) {
            abort(400, 'Missing URL parameter');
        }

        $url = urldecode($url);

        $newsletterModel = Newsletter::find($newsletter);
        $userModel = User::find($user);

        if ($newsletterModel && $userModel) {
            NewsletterAnalytic::trackClicked(
                $newsletterModel,
                $userModel,
                $url,
                $request->userAgent(),
                $request->ip()
            );
        }

        // Redirect to original URL
        return redirect($url);
    }

    /**
     * Verify tracking token
     */
    protected function verifyToken($newsletterId, $userId, $token): bool
    {
        $expectedToken = hash('sha256', $newsletterId . $userId . config('app.key'));
        return hash_equals($expectedToken, $token);
    }
}
