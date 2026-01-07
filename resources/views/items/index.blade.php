@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <h1 class="text-2xl font-semibold mb-4">Daftar Barang</h1>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('items.create') }}" 
       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
       + Tambah Barang
    </a>

    <table class="w-full mt-6 bg-white rounded shadow overflow-hidden">
        <thead class="bg-gray-50 border-b text-gray-600">
            <tr>
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Harga</th>
                <th class="px-4 py-3">Stok</th>
                <th class="px-4 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                <td class="px-4 py-3">
                    <a href="{{ route('items.show', $item) }}" class="text-blue-600 hover:underline">
                        {{ $item->name }}
                    </a>
                </td>
                <td class="px-4 py-3">Rp {{ number_format($item->price) }}</td>
                <td class="px-4 py-3">{{ $item->stock }}</td>
                <td class="px-4 py-3 flex gap-2">
                    <!-- Edit -->
                    <a href="{{ route('items.edit', $item) }}" 
                       class="text-yellow-600 hover:underline">
                       Edit
                    </a>

                    <!-- Barang Masuk -->
                    <a href="{{ route('stock.create', ['type' => 'in', 'item' => $item->id]) }}" 
                       class="text-green-600 hover:underline">
                       Masuk
                    </a>

                    <!-- Barang Keluar -->
                    <a href="{{ route('stock.create', ['type' => 'out', 'item' => $item->id]) }}" 
                       class="text-red-600 hover:underline">
                       Keluar
                    </a>

                    <!-- Hapus -->
                    <form action="{{ route('items.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus barang ini?')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline ml-2">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
