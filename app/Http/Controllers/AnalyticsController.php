<?php

namespace App\Http\Controllers;

use App\Models\VisitorDailyStat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function record(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'track_global' => ['nullable', 'boolean'],
            'job_id' => ['nullable', 'integer', 'exists:job_listings,id'],
        ]);

        if ($request->boolean('track_global')) {
            VisitorDailyStat::recordVisit('global');
        }

        if (! empty($validated['job_id'])) {
            VisitorDailyStat::recordVisit('job', (int) $validated['job_id']);
        }

        return response()->json(['ok' => true]);
    }
}
