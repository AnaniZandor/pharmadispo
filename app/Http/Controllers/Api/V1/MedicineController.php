<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\MedicineResource;
use App\Http\Resources\PharmacyResource;
use App\Models\Medicine;
use App\Models\PharmacyStock;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $medicines = Medicine::with('categories')
 ->when($request->search, fn($q) =>
    $q->whereRaw("unaccent(name) ilike unaccent(?)", ['%' . $request->search . '%'])
      ->orWhereRaw("unaccent(dci) ilike unaccent(?)", ['%' . $request->search . '%'])
)
            ->when($request->form, fn($q) =>
                $q->where('form', $request->form)
            )
            ->when($request->category, fn($q) =>
                $q->whereHas('categories', fn($q) =>
                    $q->where('slug', $request->category)
                )
            )
            ->when($request->prescription, fn($q) =>
                $q->where('requires_prescription', $request->prescription === 'true')
            )
            ->orderBy('name')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data'    => MedicineResource::collection($medicines),
            'meta'    => [
                'total'        => $medicines->total(),
                'per_page'     => $medicines->perPage(),
                'current_page' => $medicines->currentPage(),
                'last_page'    => $medicines->lastPage(),
            ],
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $medicine = Medicine::with('categories')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => new MedicineResource($medicine),
        ]);
    }

    public function availablePharmacies(string $id): JsonResponse
    {
        $medicine = Medicine::findOrFail($id);

        $stocks = PharmacyStock::with('pharmacy')
            ->where('medicine_id', $id)
            ->where('is_available', true)
            ->where('quantity', '>', 0)
            ->get();

        $pharmacies = $stocks->map(fn($stock) => [
            'id'          => $stock->pharmacy->id,
            'name'        => $stock->pharmacy->name,
            'address'     => $stock->pharmacy->address,
            'phone'       => $stock->pharmacy->phone,
            'district'    => $stock->pharmacy->district,
            'location'    => [
                'latitude'  => (float) $stock->pharmacy->latitude,
                'longitude' => (float) $stock->pharmacy->longitude,
            ],
            'quantity'    => $stock->quantity,
            'unit_price'  => (float) $stock->unit_price,
            'price_label' => number_format($stock->unit_price, 0, '.', ' ') . ' FCFA',
            'on_duty_today' => $stock->pharmacy->isOnDutyToday(),
        ]);

        return response()->json([
            'success'  => true,
            'medicine' => $medicine->name,
            'count'    => $pharmacies->count(),
            'data'     => $pharmacies,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'generic_name'          => 'sometimes|string|max:255',
            'dci'                   => 'sometimes|string|max:255',
            'dosage'                => 'sometimes|string|max:100',
            'form'                  => 'required|in:tablet,capsule,syrup,injection,cream,drops,other',
            'laboratory'            => 'sometimes|string|max:255',
            'barcode'               => 'sometimes|string|unique:medicines,barcode',
            'description'           => 'sometimes|string',
            'requires_prescription' => 'sometimes|boolean',
            'categories'            => 'sometimes|array',
            'categories.*'          => 'uuid|exists:medicine_categories,id',
        ]);

        $medicine = Medicine::create($validated);

        if (!empty($validated['categories'])) {
            $medicine->categories()->sync($validated['categories']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Médicament créé avec succès.',
            'data'    => new MedicineResource($medicine->load('categories')),
        ], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $medicine = Medicine::findOrFail($id);

        $validated = $request->validate([
            'name'                  => 'sometimes|string|max:255',
            'generic_name'          => 'sometimes|string|max:255',
            'dci'                   => 'sometimes|string|max:255',
            'dosage'                => 'sometimes|string|max:100',
            'form'                  => 'sometimes|in:tablet,capsule,syrup,injection,cream,drops,other',
            'laboratory'            => 'sometimes|string|max:255',
            'barcode'               => 'sometimes|string|unique:medicines,barcode,' . $id,
            'description'           => 'sometimes|string',
            'requires_prescription' => 'sometimes|boolean',
            'categories'            => 'sometimes|array',
            'categories.*'          => 'uuid|exists:medicine_categories,id',
        ]);

        $medicine->update($validated);

        if (isset($validated['categories'])) {
            $medicine->categories()->sync($validated['categories']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Médicament mis à jour avec succès.',
            'data'    => new MedicineResource($medicine->load('categories')),
        ]);
    }
}