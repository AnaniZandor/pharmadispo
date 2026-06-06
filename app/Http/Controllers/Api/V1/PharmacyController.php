<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pharmacy\UpdatePharmacyRequest;
use App\Http\Resources\PharmacyResource;
use App\Models\Pharmacy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PharmacyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $pharmacies = Pharmacy::where('is_active', true)
            ->where('is_verified', true)
            ->when($request->district, fn($q) => $q->where('district', $request->district))
            ->when($request->city, fn($q) => $q->where('city', $request->city))
            ->orderBy('name')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data'    => PharmacyResource::collection($pharmacies),
            'meta'    => [
                'total'        => $pharmacies->total(),
                'per_page'     => $pharmacies->perPage(),
                'current_page' => $pharmacies->currentPage(),
                'last_page'    => $pharmacies->lastPage(),
            ],
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $pharmacy = Pharmacy::where('is_active', true)
            ->where('is_verified', true)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => new PharmacyResource($pharmacy),
        ]);
    }

    public function onDutyToday(): JsonResponse
    {
        $pharmacies = Pharmacy::where('is_active', true)
            ->where('is_verified', true)
            ->whereHas('dutySchedules', function ($q) {
                $q->whereDate('duty_date', today())
                  ->where('is_confirmed', true);
            })
            ->with(['dutySchedules' => function ($q) {
                $q->whereDate('duty_date', today())
                  ->where('is_confirmed', true);
            }])
            ->get();

        return response()->json([
            'success' => true,
            'count'   => $pharmacies->count(),
            'data'    => PharmacyResource::collection($pharmacies),
        ]);
    }

    public function nearby(Request $request): JsonResponse
{
    $request->validate([
        'latitude'  => 'required|numeric|between:-90,90',
        'longitude' => 'required|numeric|between:-180,180',
        'radius'    => 'sometimes|numeric|min:0.1|max:50',
    ]);

    $lat    = $request->latitude;
    $lng    = $request->longitude;
    $radius = $request->radius ?? 5;

    $pharmacies = Pharmacy::where('is_active', true)
        ->where('is_verified', true)
        ->selectRaw("
            *,
            (6371 * acos(
                cos(radians(?)) * cos(radians(latitude)) *
                cos(radians(longitude) - radians(?)) +
                sin(radians(?)) * sin(radians(latitude))
            )) AS distance
        ", [$lat, $lng, $lat])
        ->whereRaw("
            (6371 * acos(
                cos(radians(?)) * cos(radians(latitude)) *
                cos(radians(longitude) - radians(?)) +
                sin(radians(?)) * sin(radians(latitude))
            )) <= ?
        ", [$lat, $lng, $lat, $radius])
        ->orderByRaw("
            (6371 * acos(
                cos(radians(?)) * cos(radians(latitude)) *
                cos(radians(longitude) - radians(?)) +
                sin(radians(?)) * sin(radians(latitude))
            )) ASC
        ", [$lat, $lng, $lat])
        ->get();

    return response()->json([
        'success' => true,
        'count'   => $pharmacies->count(),
        'radius'  => $radius . ' km',
        'data'    => PharmacyResource::collection($pharmacies),
    ]);
}

    public function myPharmacy(Request $request): JsonResponse
    {
        $pharmacy = $request->user()->pharmacy;

        if (!$pharmacy) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune pharmacie associée à ce compte.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => new PharmacyResource($pharmacy),
        ]);
    }

    public function update(UpdatePharmacyRequest $request): JsonResponse
    {
        $pharmacy = $request->user()->pharmacy;

        if (!$pharmacy) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune pharmacie associée à ce compte.',
            ], 404);
        }

        $pharmacy->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Pharmacie mise à jour avec succès.',
            'data'    => new PharmacyResource($pharmacy),
        ]);
    }
}