<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Produk') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Form Tambah Produk --}}
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Nama Produk --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold">Nama Produk</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="w-full border-gray-300 rounded-md shadow-sm mt-1" required>
                        @error('name')
                            <small class="text-red-600">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Deskripsi Produk --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold">Deskripsi</label>
                        <textarea name="description" class="w-full border-gray-300 rounded-md shadow-sm mt-1" rows="3">{{ old('description') }}</textarea>
                        @error('description')
                            <small class="text-red-600">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Harga Produk --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold">Harga</label>
                        <input type="number" name="price" value="{{ old('price') }}" class="w-full border-gray-300 rounded-md shadow-sm mt-1" required>
                        @error('price')
                            <small class="text-red-600">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Stok Produk --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold">Stok</label>
                        <input type="number" name="stock" value="{{ old('stock') }}" class="w-full border-gray-300 rounded-md shadow-sm mt-1" required>
                        @error('stock')
                            <small class="text-red-600">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Upload Gambar Produk --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold">Gambar Produk</label>
                        <input type="file" name="image" accept="image/*" class="w-full border-gray-300 rounded-md shadow-sm mt-1">
                        @error('image')
                            <small class="text-red-600">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="flex justify-end">
                        <a href="{{ route('products.index') }}" class="px-4 py-2 bg-gray-200 rounded-md mr-2">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">Simpan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
