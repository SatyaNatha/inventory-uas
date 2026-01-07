<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\User;
use App\Models\StockTransaction;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalItems = Item::count();
        $totalUsers = User::count();

        // ✅ HITUNG NILAI ASET DARI TRANSAKSI STOK
        $totalAsset = DB::table('stock_transactions as st')
            ->join('items as i', 'i.id', '=', 'st.item_id')
            ->selectRaw("
                SUM(
                    CASE 
                        WHEN st.type = 'in' THEN st.quantity * i.price
                        WHEN st.type = 'out' THEN -st.quantity * i.price
                        ELSE 0
                    END
                ) as total_asset
            ")
            ->value('total_asset') ?? 0;

        // Grafik barang masuk
        $chartData = StockTransaction::where('type', 'in')
            ->selectRaw('DATE(created_at) as date, SUM(quantity) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('dashboard', compact(
            'totalItems',
            'totalUsers',
            'totalAsset',
            'chartData'
        ));
    }
}
