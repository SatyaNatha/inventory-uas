@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto p-6">
    <h2 class="text-xl font-bold mb-4">
        Transaksi {{ $type === 'in' ? 'Barang Masuk' : 'Barang Keluar' }}
    </h2>

    @if ($errors->any())
        <div class="text-red-600 mb-4">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('stock.store') }}">
        @csrf

        <input type="hidden" name="item_id" value="{{ $item->id }}">
        <input type="hidden" name="type" value="{{ $type }}">

        <div class="mb-4">
            <label>Nama Barang</label>
            <input type="text" value="{{ $item->name }}" disabled class="w-full border px-3 py-2">
        </div>

        <div class="mb-4">
            <label>Jumlah</label>
            <input type="number" name="quantity" min="1" required class="w-full border px-3 py-2">
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Simpan
        </button>
    </form>
</div>
@endsection
