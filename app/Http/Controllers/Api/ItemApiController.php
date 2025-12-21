<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ItemApiController extends Controller
{
    // GET /api/items
    public function index()
    {
        $items = Item::all();

        return response()->json([
            'status' => true,
            'message' => 'Data barang berhasil diambil',
            'data' => $items
        ], 200);
    }

    // POST /api/items
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string',
            'name' => 'required|string',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
        ]);

        $item = Item::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Barang berhasil ditambahkan',
            'data' => $item
        ], 201);
    }

    // DELETE /api/items/{id}
    public function destroy($id)
    {
        $item = Item::find($id);

        if (!$item) {
            return response()->json([
                'status' => false,
                'message' => 'Barang tidak ditemukan',
                'data' => null
            ], 404);
        }

        $item->delete();

        return response()->json([
            'status' => true,
            'message' => 'Barang berhasil dihapus',
            'data' => null
        ], 200);
    }
}
