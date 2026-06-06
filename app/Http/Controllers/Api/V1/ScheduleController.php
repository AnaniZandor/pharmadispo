<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Schedule\StoreScheduleRequest;
use App\Http\Resources\OnDutyScheduleResource;
use App\Models\OnDutySchedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ScheduleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $pharmacy = $request->user()->pharmacy;

        if (!$pharmacy) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune pharmacie associée à ce compte.',
            ], 404);
        }

        $schedules = OnDutySchedule::where('pharmacy_id', $pharmacy->id)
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

    public function store(StoreScheduleRequest $request): JsonResponse
    {
        $pharmacy = $request->user()->pharmacy;

        if (!$pharmacy) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune pharmacie associée à ce compte.',
            ], 404);
        }

        // Vérifier si une garde existe déjà pour cette date
        $existing = OnDutySchedule::where('pharmacy_id', $pharmacy->id)
            ->whereDate('duty_date', $request->duty_date)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Une garde est déjà planifiée pour cette date.',
            ], 409);
        }

        $schedule = OnDutySchedule::create([
            'id'           => Str::uuid(),
            'pharmacy_id'  => $pharmacy->id,
            'duty_date'    => $request->duty_date,
            'open_time'    => $request->is_24h ? null : $request->open_time,
            'close_time'   => $request->is_24h ? null : $request->close_time,
            'is_24h'       => $request->is_24h,
            'is_confirmed' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Garde soumise avec succès. En attente de confirmation par l\'administrateur.',
            'data'    => new OnDutyScheduleResource($schedule->load('pharmacy')),
        ], 201);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $pharmacy = $request->user()->pharmacy;

        if (!$pharmacy) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune pharmacie associée à ce compte.',
            ], 404);
        }

        $schedule = OnDutySchedule::where('pharmacy_id', $pharmacy->id)
            ->where('is_confirmed', false)
            ->findOrFail($id);

        $schedule->delete();

        return response()->json([
            'success' => true,
            'message' => 'Garde annulée avec succès.',
        ]);
    }
}