<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NewsletterAutomation;
use App\Services\NewsletterAutomationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NewsletterAutomationController extends Controller
{
    public function __construct(
        protected NewsletterAutomationService $automationService
    ) {}

    /**
     * Get all automations
     */
    public function index(Request $request): \Illuminate\Http\JsonResponse
    {
        $query = NewsletterAutomation::with('creator')
            ->orderBy('priority')
            ->orderBy('created_at', 'desc');

        if ($request->has('trigger_event')) {
            $query->where('trigger_event', $request->trigger_event);
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $automations = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $automations,
        ]);
    }

    /**
     * Get available trigger events
     */
    public function triggerEvents(): \Illuminate\Http\JsonResponse
    {
        $events = collect(NewsletterAutomation::TRIGGER_EVENTS)
            ->map(function ($event, $key) {
                return [
                    'key' => $key,
                    ...$event,
                ];
            })
            ->groupBy('category')
            ->toArray();

        return response()->json([
            'success' => true,
            'data' => $events,
        ]);
    }

    /**
     * Get single automation
     */
    public function show($id): \Illuminate\Http\JsonResponse
    {
        $automation = NewsletterAutomation::with('creator')->findOrFail($id);
        $stats = $this->automationService->getStatistics($automation);

        return response()->json([
            'success' => true,
            'data' => [
                'automation' => $automation,
                'statistics' => $stats,
            ],
        ]);
    }

    /**
     * Create new automation
     */
    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'trigger_event' => 'required|string|in:' . implode(',', array_keys(NewsletterAutomation::TRIGGER_EVENTS)),
            'delay_value' => 'required|integer|min:0',
            'delay_unit' => 'required|in:minutes,hours,days,weeks',
            'email_subject' => 'required|string|max:255',
            'email_content' => 'required|string',
            'recipient_filters' => 'nullable|array',
            'conditions' => 'nullable|array',
            'is_active' => 'boolean',
            'priority' => 'integer|min:0',
        ]);

        $automation = NewsletterAutomation::create([
            ...$validated,
            'created_by' => Auth::id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Automatizáció sikeresen létrehozva!',
            'data' => $automation,
        ], 201);
    }

    /**
     * Update automation
     */
    public function update(Request $request, $id): \Illuminate\Http\JsonResponse
    {
        $automation = NewsletterAutomation::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'trigger_event' => 'sometimes|string|in:' . implode(',', array_keys(NewsletterAutomation::TRIGGER_EVENTS)),
            'delay_value' => 'sometimes|integer|min:0',
            'delay_unit' => 'sometimes|in:minutes,hours,days,weeks',
            'email_subject' => 'sometimes|string|max:255',
            'email_content' => 'sometimes|string',
            'recipient_filters' => 'nullable|array',
            'conditions' => 'nullable|array',
            'is_active' => 'boolean',
            'priority' => 'integer|min:0',
        ]);

        $automation->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Automatizáció sikeresen frissítve!',
            'data' => $automation,
        ]);
    }

    /**
     * Toggle automation active status
     */
    public function toggle($id): \Illuminate\Http\JsonResponse
    {
        $automation = NewsletterAutomation::findOrFail($id);
        $automation->update(['is_active' => !$automation->is_active]);

        return response()->json([
            'success' => true,
            'message' => $automation->is_active ? 'Automatizáció aktiválva!' : 'Automatizáció deaktiválva!',
            'data' => $automation,
        ]);
    }

    /**
     * Delete automation
     */
    public function destroy($id): \Illuminate\Http\JsonResponse
    {
        $automation = NewsletterAutomation::findOrFail($id);
        $automation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Automatizáció sikeresen törölve!',
        ]);
    }

    /**
     * Get automation logs
     */
    public function logs($id, Request $request): \Illuminate\Http\JsonResponse
    {
        $automation = NewsletterAutomation::findOrFail($id);

        $logs = $automation->logs()
            ->with('user:id,name,email')
            ->orderByDesc('created_at')
            ->paginate($request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $logs,
        ]);
    }
}
