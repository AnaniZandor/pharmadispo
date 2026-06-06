<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\OnDutyScheduleResource;
use App\Models\OnDutySchedule;
use Illuminate\Http\JsonResponse;

class ScheduleAdminController extends Controller
{
    public function pending(): JsonResponse
    {
        $schedules = OnDutySchedule::with('pharmacy')
            ->where('is_confirmed', false)
            ->whereDate('duty_date', '>=', today())
            ->orderBy('duty_date')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data'    => OnDutyScheduleResource::collection($schedules),
            'meta'    => [
                'total'        => $schedules->total(),
                'per_page'     => $schedules->perPage(),
                'current_page' => $schedules->currentPage(),
                'last_page'    => $schedules->lastPage(),
            ],
        ]);
    }

    public function confirm(string $id): JsonResponse
    {
        $schedule = OnDutySchedule::with('pharmacy')->findOrFail($id);

        $schedule->update([
            'is_confirmed' => !$schedule->is_confirmed,
        ]);

        $status = $schedule->is_confirmed ? 'confirmée' : 'annulée';

        return response()->json([
            'success' => true,
            'message' => "Garde {$status} avec succès.",
            'data'    => new OnDutyScheduleResource($schedule),
        ]);
    }
}