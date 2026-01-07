<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $item = Item::findOrFail($request->item_id);

            // ❌ stok keluar melebihi jumlah
            if ($request->type === 'out' && $item->quantity < $request->quantity) {
                return response()->json([
                    'status' => false,
                    'message' => 'Stok tidak mencukupi'
                ], 400);
            }

            // Simpan transaksi
            StockTransaction::create([
                'item_id' => $item->id,
                'type' => $request->type,
                'quantity' => $request->quantity
            ]);

            // Update quantity item
            if ($request->type === 'in') {
                $item->quantity += $request->quantity;
            } else {
                $item->quantity -= $request->quantity;
            }

            $item->save();

            // Activity log (API-safe)
            ActivityLog::create([
                'user_id' => null,
                'action' => 'STOCK_' . strtoupper($request->type),
                'description' => "Item {$item->name}, jumlah {$request->quantity}"
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Transaksi berhasil',
                'data' => [
                    'item' => $item->name,
                    'type' => $request->type,
                    'quantity' => $request->quantity,
                    'remaining_stock' => $item->quantity
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
