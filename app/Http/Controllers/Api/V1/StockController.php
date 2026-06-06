<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Stock\StoreStockRequest;
use App\Http\Requests\Stock\UpdateStockRequest;
use App\Http\Resources\PharmacyStockResource;
use App\Models\PharmacyStock;
use App\Models\StockHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StockController extends Controller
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

        $stocks = PharmacyStock::with('medicine')
            ->where('pharmacy_id', $pharmacy->id)
            ->when($request->available, fn($q) =>
                $q->where('is_available', true)
            )
            ->when($request->low_stock, fn($q) =>
                $q->where('quantity', '<=', 5)->where('quantity', '>', 0)
            )
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data'    => PharmacyStockResource::collection($stocks),
            'meta'    => [
                'total'        => $stocks->total(),
                'per_page'     => $stocks->perPage(),
                'current_page' => $stocks->currentPage(),
                'last_page'    => $stocks->lastPage(),
            ],
        ]);
    }

    public function store(StoreStockRequest $request): JsonResponse
    {
        $pharmacy = $request->user()->pharmacy;

        if (!$pharmacy) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune pharmacie associée à ce compte.',
            ], 404);
        }

        // Vérifier si le stock existe déjà
        $existing = PharmacyStock::where('pharmacy_id', $pharmacy->id)
            ->where('medicine_id', $request->medicine_id)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Ce médicament est déjà dans votre stock. Utilisez la mise à jour.',
            ], 409);
        }

        $stock = PharmacyStock::create([
            'id'           => Str::uuid(),
            'pharmacy_id'  => $pharmacy->id,
            'medicine_id'  => $request->medicine_id,
            'quantity'     => $request->quantity,
            'unit_price'   => $request->unit_price,
            'expiry_date'  => $request->expiry_date,
            'is_available' => $request->quantity > 0,
        ]);

        // Enregistrer dans l'historique
        StockHistory::create([
            'id'              => Str::uuid(),
            'pharmacy_id'     => $pharmacy->id,
            'medicine_id'     => $request->medicine_id,
            'user_id'         => $request->user()->id,
            'action'          => 'add',
            'quantity_before' => 0,
            'quantity_after'  => $request->quantity,
            'note'            => 'Ajout initial au stock',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Médicament ajouté au stock avec succès.',
            'data'    => new PharmacyStockResource($stock->load('medicine')),
        ], 201);
    }

    public function update(UpdateStockRequest $request, string $id): JsonResponse
    {
        $pharmacy = $request->user()->pharmacy;

        $stock = PharmacyStock::where('pharmacy_id', $pharmacy->id)
            ->findOrFail($id);

        $quantityBefore = $stock->quantity;

        $stock->update($request->validated());

        // Enregistrer dans l'historique
        if ($request->has('quantity')) {
            $action = $request->quantity > $quantityBefore ? 'add' : 'remove';
            if ($request->has('note') && str_contains(strtolower($request->note ?? ''), 'périm')) {
                $action = 'expire';
            }

            StockHistory::create([
                'id'              => Str::uuid(),
                'pharmacy_id'     => $pharmacy->id,
                'medicine_id'     => $stock->medicine_id,
                'user_id'         => $request->user()->id,
                'action'          => $action,
                'quantity_before' => $quantityBefore,
                'quantity_after'  => $request->quantity,
                'note'            => $request->note,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Stock mis à jour avec succès.',
            'data'    => new PharmacyStockResource($stock->load('medicine')),
        ]);
    }
}