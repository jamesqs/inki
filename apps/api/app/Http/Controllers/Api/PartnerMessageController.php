<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Modules\Messages\Models\Message;
use App\Modules\Estates\Models\Estate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PartnerMessageController extends Controller
{
    /**
     * Get all inquiry conversations for the partner's company estates.
     */
    public function conversations(Request $request): JsonResponse
    {
        $user = $request->user();

        $companyEstateIds = Estate::whereHas('user', fn ($q) => $q->where('company_id', $user->company_id))
            ->pluck('id');

        $conversations = Message::whereIn('estate_id', $companyEstateIds)
            ->with(['estate.location', 'sender.profilePicture', 'receiver.profilePicture'])
            ->get()
            ->groupBy(fn ($m) => $m->estate_id . '-' . ($m->sender_id === $user->id ? $m->receiver_id : $m->sender_id))
            ->map(function ($messages) use ($user) {
                $latestMessage = $messages->sortByDesc('created_at')->first();
                $unreadCount = $messages->where('receiver_id', $user->id)->whereNull('read_at')->count();

                $otherUser = $latestMessage->sender_id === $user->id
                    ? $latestMessage->receiver
                    : $latestMessage->sender;

                $estate = $latestMessage->estate;

                if (!$estate || !$otherUser) {
                    return null;
                }

                // Only show conversations with external users (not company members)
                if ($otherUser->company_id === $user->company_id) {
                    return null;
                }

                $photos = is_array($estate->photos) ? $estate->photos : [];
                $firstPhoto = !empty($photos) ? $photos[0] : null;

                return [
                    'estate_id' => $estate->id,
                    'estate' => [
                        'id' => $estate->id,
                        'name' => $estate->name,
                        'slug' => $estate->slug,
                        'price' => $estate->price,
                        'currency' => $estate->currency ?? 'HUF',
                        'formatted_price' => number_format($estate->price, 0, ',', ' ') . ' ' . ($estate->currency ?? 'HUF'),
                        'photo' => $firstPhoto ? [
                            'url' => $firstPhoto['url'] ?? $firstPhoto,
                        ] : null,
                        'location' => $estate->location ? [
                            'name' => $estate->location->name,
                        ] : null,
                    ],
                    'other_user' => [
                        'id' => $otherUser->id,
                        'name' => $otherUser->name,
                        'phone' => $otherUser->show_phone ? $otherUser->phone : null,
                        'profile_picture' => $otherUser->profilePicture ? [
                            'url' => $otherUser->profilePicture->url,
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
            ->filter()
            ->sortByDesc('updated_at')
            ->values();

        return response()->json(['data' => $conversations]);
    }

    /**
     * Get messages for a specific estate + user conversation.
     */
    public function show(Request $request, int $estateId, int $userId): JsonResponse
    {
        $user = $request->user();

        // Verify estate belongs to company
        $estate = Estate::whereHas('user', fn ($q) => $q->where('company_id', $user->company_id))
            ->findOrFail($estateId);

        $messages = Message::forEstate($estateId)
            ->betweenUsers($user->id, $userId)
            ->with(['sender.profilePicture', 'receiver.profilePicture'])
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(fn ($m) => [
                'id' => $m->id,
                'estate_id' => $m->estate_id,
                'message' => $m->message,
                'read_at' => $m->read_at?->toISOString(),
                'created_at' => $m->created_at->toISOString(),
                'is_read' => $m->read_at !== null,
                'sender' => [
                    'id' => $m->sender->id,
                    'first_name' => $m->sender->first_name,
                    'last_name' => $m->sender->last_name,
                    'profile_picture' => $m->sender->profilePicture ? ['url' => $m->sender->profilePicture->url] : null,
                ],
                'receiver' => [
                    'id' => $m->receiver->id,
                    'first_name' => $m->receiver->first_name,
                    'last_name' => $m->receiver->last_name,
                ],
            ]);

        // Mark received messages as read
        Message::forEstate($estateId)
            ->where('sender_id', $userId)
            ->where('receiver_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['data' => $messages]);
    }

    /**
     * Send a reply to an inquiry.
     */
    public function send(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'estate_id' => 'required|integer',
            'receiver_id' => 'required|integer|exists:users,id',
            'message' => 'required|string|min:1|max:5000',
        ]);

        $user = $request->user();

        // Verify estate belongs to company
        Estate::whereHas('user', fn ($q) => $q->where('company_id', $user->company_id))
            ->findOrFail($validated['estate_id']);

        $message = Message::create([
            'estate_id' => $validated['estate_id'],
            'sender_id' => $user->id,
            'receiver_id' => $validated['receiver_id'],
            'message' => $validated['message'],
        ]);

        $message->load(['sender.profilePicture', 'receiver.profilePicture']);

        return response()->json([
            'data' => [
                'id' => $message->id,
                'estate_id' => $message->estate_id,
                'message' => $message->message,
                'read_at' => null,
                'created_at' => $message->created_at->toISOString(),
                'is_read' => false,
                'sender' => [
                    'id' => $message->sender->id,
                    'first_name' => $message->sender->first_name,
                    'last_name' => $message->sender->last_name,
                    'profile_picture' => $message->sender->profilePicture ? ['url' => $message->sender->profilePicture->url] : null,
                ],
                'receiver' => [
                    'id' => $message->receiver->id,
                    'first_name' => $message->receiver->first_name,
                    'last_name' => $message->receiver->last_name,
                ],
            ],
        ], 201);
    }
}
