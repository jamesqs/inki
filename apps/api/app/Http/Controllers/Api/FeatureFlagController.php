<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FeatureFlag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class FeatureFlagController extends Controller
{
    /**
     * List all feature flags ordered by group and sort_order (admin).
     */
    public function index()
    {
        $flags = FeatureFlag::orderBy('group')
            ->orderBy('sort_order')
            ->get();

        return response()->json($flags);
    }

    /**
     * Update a feature flag by key (admin).
     */
    public function update(Request $request, string $key)
    {
        $flag = FeatureFlag::where('key', $key)->firstOrFail();

        $validated = $request->validate([
            'label' => 'sometimes|string|max:255',
            'description' => 'sometimes|nullable|string',
            'enabled' => 'sometimes|boolean',
            'group' => 'sometimes|string|max:255',
            'sort_order' => 'sometimes|integer',
        ]);

        $flag->update($validated);

        Cache::forget("feature_flag:{$key}");
        Cache::forget('feature_flags:public');

        return response()->json($flag);
    }

    /**
     * Quick toggle a feature flag (admin).
     */
    public function toggle(Request $request, string $key)
    {
        $flag = FeatureFlag::where('key', $key)->firstOrFail();

        $validated = $request->validate([
            'enabled' => 'required|boolean',
        ]);

        $flag->update(['enabled' => $validated['enabled']]);

        Cache::forget("feature_flag:{$key}");
        Cache::forget('feature_flags:public');

        return response()->json($flag);
    }

    /**
     * Return only enabled flag keys as a flat array (public, cached 5 min).
     */
    public function publicIndex()
    {
        $keys = Cache::remember('feature_flags:public', 300, function () {
            return FeatureFlag::enabled()
                ->pluck('key')
                ->values()
                ->toArray();
        });

        return response()->json($keys);
    }
}
