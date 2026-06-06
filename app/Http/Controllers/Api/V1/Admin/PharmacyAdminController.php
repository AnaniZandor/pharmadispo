<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\PharmacyResource;
use App\Models\Pharmacy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PharmacyAdminController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $pharmacies = Pharmacy::with('user')
            ->when($request->verified, fn($q) =>
                $q->where('is_verified', $request->verified === 'true')
            )
            ->when($request->district, fn($q) =>
                $q->where('district', $request->district)
            )
            ->orderBy('created_at', 'desc')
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

    public function verify(string $id): JsonResponse
    {
        $pharmacy = Pharmacy::findOrFail($id);

        $pharmacy->update([
            'is_verified' => !$pharmacy->is_verified,
        ]);

        $status = $pharmacy->is_verified ? 'vérifiée' : 'non vérifiée';

        return response()->json([
            'success' => true,
            'message' => "Pharmacie {$status} avec succès.",
            'data'    => new PharmacyResource($pharmacy),
        ]);
    }
}