<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\ActivityLog;

class StockTransactionController extends Controller
{
    public function create(Request $request)
    {
        $type = $request->query('type'); // in / out
        $item = Item::findOrFail($request->query('item'));

        return view('stock-transactions.create', compact('type', 'item'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1'
        ]);

        $item = Item::findOrFail($request->item_id);

        if ($request->type === 'out' && $item->stock < $request->quantity) {
            return back()->withErrors('Stok tidak mencukupi');
        }

        StockTransaction::create([
            'item_id' => $request->item_id,
            'type' => $request->type,
            'quantity' => $request->quantity
        ]);

        $action = $request->type === 'in' ? 'STOCK_IN' : 'STOCK_OUT';

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'description' => "Barang {$item->name}, jumlah {$request->quantity}"
        ]);

        return redirect()->route('items.index')->with('success', 'Transaksi berhasil');
    }
}
