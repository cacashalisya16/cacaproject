{{-- resources/views/products/show.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Produk') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">

                {{-- Menampilkan gambar produk jika ada --}}
                @if ($product->image)
                    <div class="text-center mb-6">
                        <img src="{{ asset('storage/' . $product->image) }}" 
                             alt="{{ $product->name }}" 
                             class="mx-auto w-64 h-64 object-cover rounded-lg shadow">
                    </div>
                @else
                    <p class="text-center text-gray-500 italic mb-6">Tidak ada gambar untuk produk ini.</p>
                @endif

                <p><strong>Nama:</strong> {{ $product->name }}</p>
                <p><strong>Deskripsi:</strong> {{ $product->description ?? '-' }}</p>
                <p><strong>Harga:</strong> Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <p><strong>Stok:</strong> {{ $product->stock }}</p>

                <a href="{{ route('products.index') }}" 
                   class="text-blue-600 mt-4 inline-block hover:underline">
                    ← Kembali
                </a>

            </div>
        </div>
    </div>
</x-app-layout>
