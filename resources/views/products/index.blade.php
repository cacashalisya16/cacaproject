{{-- resources/views/products/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Produk') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-grey overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Data Produk</h3>

                        {{-- Tombol tambah produk hanya muncul untuk admin --}}
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('products.create') }}" 
                               class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                               + Tambah Produk
                            </a>
                        @endif
                    </div>

                    <table class="w-full border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-2 text-left border">#</th>
                                <th class="p-2 text-left border">Nama</th>
                                <th class="p-2 text-left border">Deskripsi</th>
                                <th class="p-2 text-left border">Harga</th>
                                <th class="p-2 text-left border">Stok</th>
                                <th class="p-2 text-left border">Gambar Produk</th>
                                <th class="p-2 text-center border w-40">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $p)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-2 border">{{ $loop->iteration }}</td>
                                    <td class="p-2 border">{{ $p->name }}</td>
                                    <td class="p-2 border">{{ $p->description }}</td>
                                    <td class="p-2 border">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                                    <td class="p-2 border">{{ $p->stock }}</td>

                                    {{-- Kolom gambar produk --}}
                                    <td class="p-2 border text-center">
                                        @if ($p->image)
                                            <img src="{{ asset('storage/' . $p->image) }}" 
                                                 alt="{{ $p->name }}" 
                                                 class="h-16 w-16 object-cover mx-auto rounded">
                                        @else
                                            <span class="text-gray-500 text-sm">Tidak ada Gambar</span>
                                        @endif
                                    </td>

                                    <td class="p-2 border text-center">
                                        {{-- Semua user bisa lihat produk --}}
                                        <a href="{{ route('products.show', $p->id) }}" 
                                           class="px-2 py-1 bg-gray-200 rounded hover:bg-gray-300">
                                           Lihat
                                        </a>

                                        {{-- Hanya admin yang bisa edit & hapus --}}
                                        @if (auth()->user()->role === 'admin')
                                            <a href="{{ route('products.edit', $p->id) }}" 
                                               class="px-2 py-1 bg-yellow-400 rounded hover:bg-yellow-500">
                                               Edit
                                            </a>

                                            <form action="{{ route('products.destroy', $p->id) }}" 
                                                  method="POST" class="inline-block"
                                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if($products->isEmpty())
                        <p class="text-center text-gray-500 mt-4">Belum ada produk.</p>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
