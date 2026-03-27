<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CompanyConversation;
use App\Models\CompanyMessage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PartnerChatController extends Controller
{
    /**
     * List conversations for the current user.
     */
    public function conversations(Request $request): JsonResponse
    {
        $user = $request->user();

        $conversations = CompanyConversation::where('company_id', $user->company_id)
            ->whereHas('participants', fn ($q) => $q->where('user_id', $user->id))
            ->with(['participants' => fn ($q) => $q->select('users.id', 'first_name', 'last_name', 'profile_picture_id')->with('profilePicture')])
            ->orderByDesc('last_message_at')
            ->get()
            ->map(function ($conv) use ($user) {
                $participant = $conv->participants->find($user->id);
                $lastReadAt = $participant?->pivot?->last_read_at;
                $unreadCount = $conv->messages()
                    ->where('sender_id', '!=', $user->id)
                    ->when($lastReadAt, fn ($q) => $q->where('created_at', '>', $lastReadAt))
                    ->when(!$lastReadAt, fn ($q) => $q)
                    ->count();

                $otherParticipants = $conv->participants->where('id', '!=', $user->id)->values();

                return [
                    'id' => $conv->id,
                    'is_group' => $conv->is_group,
                    'name' => $conv->is_group ? $conv->name : null,
                    'last_message' => $conv->last_message,
                    'last_message_at' => $conv->last_message_at,
                    'unread_count' => $unreadCount,
                    'participants' => $otherParticipants->map(fn ($p) => [
                        'id' => $p->id,
                        'first_name' => $p->first_name,
                        'last_name' => $p->last_name,
                        'profile_picture' => $p->profilePicture?->url ?? null,
                    ]),
                ];
            });

        return response()->json($conversations);
    }

    /**
     * Get messages for a conversation.
     */
    public function messages(Request $request, int $conversationId): JsonResponse
    {
        $user = $request->user();

        $conversation = CompanyConversation::where('company_id', $user->company_id)
            ->whereHas('participants', fn ($q) => $q->where('user_id', $user->id))
            ->findOrFail($conversationId);

        $messages = $conversation->messages()
            ->with('sender:id,first_name,last_name,profile_picture_id', 'sender.profilePicture')
            ->orderBy('created_at')
            ->paginate(50);

        // Mark as read
        $conversation->participants()->updateExistingPivot($user->id, [
            'last_read_at' => now(),
        ]);

        return response()->json($messages);
    }

    /**
     * Send a message.
     */
    public function send(Request $request): JsonResponse
    {
        $request->validate([
            'conversation_id' => 'required_without:user_id|integer|exists:company_conversations,id',
            'user_id' => 'required_without:conversation_id|integer|exists:users,id',
            'body' => 'required|string|max:5000',
        ]);

        $user = $request->user();

        if ($request->user_id) {
            // Start or continue a direct conversation
            $otherUser = User::where('id', $request->user_id)
                ->where('company_id', $user->company_id)
                ->firstOrFail();

            $conversation = CompanyConversation::findOrCreateDirect(
                $user->company_id,
                $user->id,
                $otherUser->id,
            );
        } else {
            $conversation = CompanyConversation::where('company_id', $user->company_id)
                ->whereHas('participants', fn ($q) => $q->where('user_id', $user->id))
                ->findOrFail($request->conversation_id);
        }

        $message = CompanyMessage::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'body' => $request->body,
        ]);

        $conversation->update([
            'last_message' => \Illuminate\Support\Str::limit($request->body, 100),
            'last_message_at' => now(),
        ]);

        // Mark as read for sender
        $conversation->participants()->updateExistingPivot($user->id, [
            'last_read_at' => now(),
        ]);

        $message->load('sender:id,first_name,last_name,profile_picture_id', 'sender.profilePicture');

        // Notify other participants
        $senderName = $user->last_name . ' ' . $user->first_name;
        $otherParticipantIds = $conversation->participants()->where('user_id', '!=', $user->id)->pluck('user_id');
        foreach ($otherParticipantIds as $recipientId) {
            \App\Models\Notification::send(
                $recipientId,
                'chat_message',
                $senderName . ' üzenetet küldött',
                \Illuminate\Support\Str::limit($request->body, 80),
                $user->id,
                ['conversation_id' => $conversation->id],
            );
        }

        return response()->json([
            'message' => $message,
            'conversation_id' => $conversation->id,
        ], 201);
    }

    /**
     * Mark conversation as read.
     */
    public function markRead(Request $request, int $conversationId): JsonResponse
    {
        $user = $request->user();

        $conversation = CompanyConversation::where('company_id', $user->company_id)
            ->whereHas('participants', fn ($q) => $q->where('user_id', $user->id))
            ->findOrFail($conversationId);

        $conversation->participants()->updateExistingPivot($user->id, [
            'last_read_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * List company members for starting new conversation.
     */
    public function members(Request $request): JsonResponse
    {
        $user = $request->user();

        $members = User::where('company_id', $user->company_id)
            ->where('id', '!=', $user->id)
            ->select('id', 'first_name', 'last_name', 'profile_picture_id')
            ->with('profilePicture')
            ->get()
            ->map(fn ($m) => [
                'id' => $m->id,
                'first_name' => $m->first_name,
                'last_name' => $m->last_name,
                'profile_picture' => $m->profilePicture?->url ?? null,
            ]);

        return response()->json($members);
    }

    /**
     * Total unread count across all conversations.
     */
    public function unreadCount(Request $request): JsonResponse
    {
        $user = $request->user();

        $total = 0;
        $conversations = CompanyConversation::where('company_id', $user->company_id)
            ->whereHas('participants', fn ($q) => $q->where('user_id', $user->id))
            ->with(['participants' => fn ($q) => $q->where('user_id', $user->id)])
            ->get();

        foreach ($conversations as $conv) {
            $lastReadAt = $conv->participants->first()?->pivot?->last_read_at;
            $total += $conv->messages()
                ->where('sender_id', '!=', $user->id)
                ->when($lastReadAt, fn ($q) => $q->where('created_at', '>', $lastReadAt))
                ->count();
        }

        return response()->json(['count' => $total]);
    }
}
