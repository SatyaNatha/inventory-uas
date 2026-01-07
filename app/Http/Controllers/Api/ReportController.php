<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\StockTransaction;

class ReportController extends Controller
{
    public function index()
    {
        $data = Item::all()->map(function ($item) {
            return [
                'name' => $item->name,
                'quantity' => $item->quantity,
                'asset_value' => $item->quantity * $item->price
            ];
        });

        return response()->json([
            'status' => true,
            'message' => 'Laporan inventori',
            'data' => $data
        ]);
    }

    public function store(Request $request)
    {
        $item = Item::findOrFail($request->item_id);

        if ($request->type === 'out' && $item->quantity < $request->quantity) {
            return response()->json([
                'status' => false,
                'message' => 'Stok tidak mencukupi'
            ], 400);
        }

        StockTransaction::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Transaksi berhasil'
        ]);
    }
}
