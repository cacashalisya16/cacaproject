<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Produk') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Form Edit Produk --}}
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Nama Produk --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold">Nama Produk</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full border-gray-300 rounded-md shadow-sm mt-1" required>
                        @error('name')
                            <small class="text-red-600">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Deskripsi Produk --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold">Deskripsi</label>
                        <textarea name="description" class="w-full border-gray-300 rounded-md shadow-sm mt-1" rows="3">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <small class="text-red-600">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Harga Produk --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold">Harga</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" class="w-full border-gray-300 rounded-md shadow-sm mt-1" required>
                        @error('price')
                            <small class="text-red-600">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Stok Produk --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold">Stok</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="w-full border-gray-300 rounded-md shadow-sm mt-1" required>
                        @error('stock')
                            <small class="text-red-600">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Upload & Preview Gambar Produk --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold">Gambar Produk</label>
                        <input type="file" name="image" accept="image/*" class="w-full border rounded p-2">
                        @error('image')
                            <small class="text-red-600">{{ $message }}</small>
                        @enderror

                        {{-- Preview Gambar Lama --}}
                        @if ($product->image)
                            <div class="mt-3">
                                <p class="text-gray-600 font-semibold">Gambar saat ini:</p>
                                <img src="{{ asset('storage/' . $product->image) }}" alt="Gambar Produk" width="120" class="rounded shadow">
                            </div>
                        @else
                            <p class="text-gray-500 text-sm mt-2">Belum ada gambar produk.</p>
                        @endif
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="flex justify-end">
                        <a href="{{ route('products.index') }}" class="px-4 py-2 bg-gray-200 rounded-md mr-2">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md">Perbarui</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
