<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\ActivityLog;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with('stockTransactions')->latest()->get();
        return view('items.index', compact('items'));
    }

    public function create()
    {
        return view('items.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:items,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('items', 'public');
        }

        $validated['created_by'] = Auth::id();

        $item = Item::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'CREATE',
            'description' => "Menambahkan barang {$item->name}"
        ]);

        return redirect()->route('items.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        $oldPrice = $item->price;

        $item->update($request->all());

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'UPDATE',
            'description' => "Mengubah harga barang {$item->name} dari {$oldPrice} menjadi {$item->price}"
        ]);

        return redirect()->route('items.index');
    }

    public function destroy(Item $item)
    {
        $itemName = $item->name;

        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'DELETE',
            'description' => "Menghapus barang {$itemName}"
        ]);

        return redirect()->route('items.index')->with('success', 'Barang berhasil dihapus');
    }
    
    public function show(Item $item)
    {
        // load transaksi stok untuk detail
        $item->load('stockTransactions');

        return view('items.show', compact('item'));
    }
}
