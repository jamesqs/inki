<?php

namespace App\Modules\Messages\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Messages\Models\Message;
use App\Modules\Messages\Http\Resources\MessageResource;
use App\Modules\Estates\Models\Estate;
use App\Models\User;
use App\Mail\NewMessageNotification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class MessageController extends Controller
{
    /**
     * Get all conversations for the authenticated user
     * Groups messages by estate and shows latest message per conversation
     */
    public function getConversations(Request $request): JsonResponse
    {
        $user = $request->user();

        // Get all estates where user has messages
        $conversations = Message::where(function($query) use ($user) {
                $query->where('sender_id', $user->id)
                    ->orWhere('receiver_id', $user->id);
            })
            ->with(['estate.location', 'sender.profilePicture', 'receiver.profilePicture'])
            ->get()
            ->groupBy('estate_id')
            ->map(function ($messages, $estateId) use ($user) {
                $latestMessage = $messages->sortByDesc('created_at')->first();
                $unreadCount = $messages->where('receiver_id', $user->id)
                    ->where('read_at', null)
                    ->count();

                // Determine the other participant
                $otherUserId = $latestMessage->sender_id === $user->id
                    ? $latestMessage->receiver_id
                    : $latestMessage->sender_id;

                $otherUser = $latestMessage->sender_id === $user->id
                    ? $latestMessage->receiver
                    : $latestMessage->sender;

                $estate = $latestMessage->estate;

                // Skip if estate is null (deleted or not found)
                if (!$estate) {
                    return null;
                }

                $photos = is_array($estate->photos) ? $estate->photos : [];
                $firstPhoto = !empty($photos) ? $photos[0] : null;

                // Get size from custom_attributes
                $customAttributes = is_array($estate->custom_attributes) ? $estate->custom_attributes : [];
                $size = $customAttributes['size'] ?? $customAttributes['terulet'] ?? null;

                return [
                    'estate_id' => $estateId,
                    'estate' => [
                        'id' => $estate->id,
                        'name' => $estate->name,
                        'slug' => $estate->slug,
                        'price' => $estate->price,
                        'currency' => $estate->currency ?? 'HUF',
                        'formatted_price' => $estate->formatted_price ?? number_format($estate->price, 0, ',', ' ') . ' ' . ($estate->currency ?? 'HUF'),
                        'size' => $size,
                        'photo' => $firstPhoto ? [
                            'url' => $firstPhoto['url'] ?? $firstPhoto,
                            'name' => $firstPhoto['name'] ?? null,
                        ] : null,
                        'listing_type' => $estate->listing_type,
                        'location' => $estate->location ? [
                            'id' => $estate->location->id,
                            'name' => $estate->location->name,
                        ] : null,
                    ],
                    'other_user' => [
                        'id' => $otherUser->id,
                        'name' => $otherUser->name,
                        'phone' => $otherUser->show_phone ? $otherUser->phone : null,
                        'profile_picture' => $otherUser->profilePicture ? [
                            'url' => $otherUser->profilePicture->url,
                            'name' => $otherUser->profilePicture->name,
                        ] : null,
                    ],
                    'latest_message' => [
                        'id' => $latestMessage->id,
                        'message' => $latestMessage->message,
                        'created_at' => $latestMessage->created_at->toISOString(),
                        'is_from_me' => $latestMessage->sender_id === $user->id,
                    ],
                    'unread_count' => $unreadCount,
                    'updated_at' => $latestMessage->created_at->toISOString(),
                ];
            })
            ->filter() // Remove null entries
            ->sortByDesc('updated_at')
            ->values();

        return response()->json([
            'success' => true,
            'data' => $conversations,
            'total' => $conversations->count(),
        ]);
    }

    /**
     * Get messages for a specific estate conversation
     */
    public function getMessagesForEstate(Request $request, $estateId): AnonymousResourceCollection
    {
        $user = $request->user();

        // Verify estate exists
        $estate = Estate::findOrFail($estateId);

        // Get all messages for this estate where user is involved
        $messages = Message::forEstate($estateId)
            ->where(function($query) use ($user) {
                $query->where('sender_id', $user->id)
                    ->orWhere('receiver_id', $user->id);
            })
            ->with(['sender.profilePicture', 'receiver.profilePicture', 'estate'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark all received messages as read
        Message::forEstate($estateId)
            ->where('receiver_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return MessageResource::collection($messages);
    }

    /**
     * Get conversation between authenticated user and another user for a specific estate
     */
    public function getConversationWith(Request $request, $estateId, $userId): AnonymousResourceCollection
    {
        $currentUser = $request->user();

        // Verify estate exists
        $estate = Estate::findOrFail($estateId);

        // Get messages between these two users for this estate
        $messages = Message::forEstate($estateId)
            ->betweenUsers($currentUser->id, $userId)
            ->with(['sender.profilePicture', 'receiver.profilePicture', 'estate'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark received messages as read
        Message::forEstate($estateId)
            ->where('sender_id', $userId)
            ->where('receiver_id', $currentUser->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return MessageResource::collection($messages);
    }

    /**
     * Send a message about an estate
     */
    public function sendMessage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'estate_id' => 'required|integer|exists:estates,id',
            'receiver_id' => 'sometimes|integer|exists:users,id',
            'message' => 'required|string|min:1|max:5000',
        ]);

        $sender = $request->user();
        $estate = Estate::findOrFail($validated['estate_id']);

        // Determine receiver: only the estate owner or an existing conversation partner
        if ($sender->id === $estate->user_id) {
            // Sender IS the estate owner — they must be replying to an existing conversation
            if (empty($validated['receiver_id'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'receiver_id is required when replying as the estate owner.',
                ], 422);
            }

            // Verify there is an existing conversation with this user for this estate
            $hasConversation = Message::forEstate($estate->id)
                ->where('sender_id', $validated['receiver_id'])
                ->where('receiver_id', $sender->id)
                ->exists();

            if (!$hasConversation) {
                return response()->json([
                    'success' => false,
                    'message' => 'You can only reply to users who have messaged you about this estate.',
                ], 403);
            }

            $receiverId = $validated['receiver_id'];
        } else {
            // Sender is NOT the estate owner — receiver is always the estate owner
            $receiverId = $estate->user_id;
        }

        // Verify sender is not sending to themselves
        if ($sender->id === $receiverId) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot send a message to yourself.',
            ], 422);
        }

        // Rate limit: max 3 messages per estate per 10 minutes per sender
        $perEstateCount = Message::forEstate($estate->id)
            ->where('sender_id', $sender->id)
            ->where('created_at', '>=', now()->subMinutes(10))
            ->count();

        if ($perEstateCount >= 3) {
            return response()->json([
                'success' => false,
                'message' => 'Túl sok üzenetet küldtél ehhez az ingatlanhoz. Kérjük, várj néhány percet.',
            ], 429);
        }

        // Global rate limit: max 20 messages per hour per sender (across all estates)
        $globalCount = Message::where('sender_id', $sender->id)
            ->where('created_at', '>=', now()->subHour())
            ->count();

        if ($globalCount >= 20) {
            Log::warning('Global message rate limit hit', [
                'sender_id' => $sender->id,
                'message_count' => $globalCount,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Túl sok üzenetet küldtél. Kérjük, várj egy órát.',
            ], 429);
        }

        $receiver = User::findOrFail($receiverId);

        // Create message
        $message = Message::create([
            'estate_id' => $validated['estate_id'],
            'sender_id' => $sender->id,
            'receiver_id' => $receiverId,
            'message' => $validated['message'],
        ]);

        $message->load(['sender.profilePicture', 'receiver.profilePicture', 'estate']);

        // In-app notification
        \App\Models\Notification::send(
            $receiver->id,
            'inquiry_message',
            ($sender->last_name . ' ' . $sender->first_name) . ' érdeklődik',
            \Illuminate\Support\Str::limit($validated['message'], 80),
            $sender->id,
            ['estate_id' => $estate->id, 'message_id' => $message->id],
        );

        // Send email notification to receiver (queued to prevent timing attacks and DoS)
        try {
            Mail::to($receiver->email)->queue(
                new NewMessageNotification($message, $receiver, $sender, $estate)
            );
            Log::info('New message email notification queued', [
                'message_id' => $message->id,
                'receiver_id' => $receiver->id,
                'sender_id' => $sender->id,
                'estate_id' => $estate->id,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to queue new message email notification', [
                'message_id' => $message->id,
                'receiver_id' => $receiver->id,
                'error' => $e->getMessage(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully',
            'data' => new MessageResource($message),
        ], 201);
    }

    /**
     * Mark a message as read
     */
    public function markAsRead(Request $request, $messageId): JsonResponse
    {
        $user = $request->user();

        $message = Message::findOrFail($messageId);

        // Verify user is the receiver
        if ($message->receiver_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You can only mark your own received messages as read.',
            ], 403);
        }

        $message->markAsRead();

        return response()->json([
            'success' => true,
            'message' => 'Message marked as read',
            'data' => new MessageResource($message->fresh(['sender.profilePicture', 'receiver.profilePicture'])),
        ]);
    }

    /**
     * Mark all messages in a conversation as read
     */
    public function markConversationAsRead(Request $request, $estateId, $senderId): JsonResponse
    {
        $user = $request->user();

        // Verify estate exists
        $estate = Estate::findOrFail($estateId);

        // Mark all messages from sender in this estate conversation as read
        $updated = Message::forEstate($estateId)
            ->where('sender_id', $senderId)
            ->where('receiver_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => "Marked {$updated} messages as read",
            'updated_count' => $updated,
        ]);
    }

    /**
     * Get unread message count for authenticated user
     */
    public function getUnreadCount(Request $request): JsonResponse
    {
        $user = $request->user();

        $unreadCount = Message::where('receiver_id', $user->id)
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'success' => true,
            'unread_count' => $unreadCount,
        ]);
    }

    /**
     * Delete a message (soft delete)
     */
    public function deleteMessage(Request $request, $messageId): JsonResponse
    {
        $user = $request->user();

        $message = Message::findOrFail($messageId);

        // Only sender can delete their own messages
        if ($message->sender_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You can only delete your own messages.',
            ], 403);
        }

        $message->delete();

        return response()->json([
            'success' => true,
            'message' => 'Message deleted successfully',
        ]);
    }
}
