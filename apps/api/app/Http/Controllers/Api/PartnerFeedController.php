<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FeedComment;
use App\Models\FeedItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartnerFeedController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $items = FeedItem::where('company_id', $user->company_id)
            ->with([
                'user:id,first_name,last_name,profile_picture_id',
                'user.profilePicture',
                'estate:id,name,slug,photos',
                'comments' => fn ($q) => $q->orderBy('created_at')->limit(10),
                'comments.user:id,first_name,last_name,profile_picture_id',
                'comments.user.profilePicture',
            ])
            ->orderByDesc('created_at')
            ->paginate(20);

        // Add thumbnail to estates
        $items->getCollection()->transform(function ($item) {
            if ($item->estate && $item->estate->photos) {
                $photos = $item->estate->photos;
                $item->estate->thumbnail = !empty($photos) ? ($photos[0]['url'] ?? null) : null;
                unset($item->estate->photos);
            }
            return $item;
        });

        return response()->json($items);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'body' => 'nullable|string|max:2000',
            'estate_id' => 'nullable|integer|exists:estates,id',
            'images' => 'nullable|array|max:4',
            'images.*' => 'image|max:10240',
        ]);

        // Must have body, images, or estate
        if (!$request->body && !$request->hasFile('images') && !$request->estate_id) {
            return response()->json(['message' => 'Szöveg, kép vagy hirdetés szükséges.'], 422);
        }

        $user = $request->user();

        $metadata = null;
        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $file) {
                $path = $file->store('feed/' . $user->company_id, 'public');
                $images[] = [
                    'url' => '/storage/' . $path,
                    'name' => $file->getClientOriginalName(),
                ];
            }
            $metadata = ['images' => $images];
        }

        $item = FeedItem::create([
            'company_id' => $user->company_id,
            'user_id' => $user->id,
            'type' => 'post',
            'body' => $request->body,
            'estate_id' => $request->estate_id,
            'metadata' => $metadata,
        ]);

        $item->load([
            'user:id,first_name,last_name,profile_picture_id',
            'user.profilePicture',
            'estate:id,name,slug',
            'comments',
        ]);

        return response()->json($item, 201);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $item = FeedItem::where('id', $id)
            ->where('company_id', $user->company_id)
            ->where('user_id', $user->id)
            ->where('type', 'post')
            ->firstOrFail();

        // Delete uploaded images
        if ($item->metadata && !empty($item->metadata['images'])) {
            foreach ($item->metadata['images'] as $image) {
                $path = str_replace('/storage/', '', $image['url']);
                Storage::disk('public')->delete($path);
            }
        }

        $item->delete();

        return response()->json(['success' => true]);
    }

    public function comment(Request $request, int $feedItemId): JsonResponse
    {
        $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        $user = $request->user();

        // Verify feed item belongs to user's company
        $feedItem = FeedItem::where('id', $feedItemId)
            ->where('company_id', $user->company_id)
            ->firstOrFail();

        $comment = FeedComment::create([
            'feed_item_id' => $feedItem->id,
            'user_id' => $user->id,
            'body' => $request->body,
        ]);

        // Notify post author
        if ($feedItem->user_id !== $user->id) {
            \App\Models\Notification::send(
                $feedItem->user_id,
                'feed_mention',
                $user->last_name . ' ' . $user->first_name . ' hozzászólt a bejegyzésedhez',
                \Illuminate\Support\Str::limit($request->body, 80),
                $user->id,
                ['feed_item_id' => $feedItem->id],
            );
        }

        return response()->json(
            $comment->load('user:id,first_name,last_name,profile_picture_id', 'user.profilePicture'),
            201,
        );
    }

    public function deleteComment(Request $request, int $commentId): JsonResponse
    {
        $user = $request->user();
        $comment = FeedComment::where('id', $commentId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $comment->delete();

        return response()->json(['success' => true]);
    }
}
