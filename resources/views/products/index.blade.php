@extends('layouts.public')

@section('title', 'Produk')

@section('content')
<div class="bg-white">
    <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="pb-8">
            <h1 class="text-3xl font-extrabold text-gray-900">Semua Produk</h1>
            <p class="mt-2 text-sm text-gray-600">Temukan koleksi produk menakjubkan kami</p>
        </div>

        <!-- Filters -->
        <div class="bg-gray-50 p-4 rounded-lg mb-8">
            <form method="GET" action="{{ route('products.index') }}" class="space-y-4 sm:space-y-0 sm:flex sm:items-end sm:space-x-4">
                <!-- Search -->
                <div class="flex-1">
                    <label for="search" class="block text-sm font-medium text-gray-700">Cari Produk</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" 
                           placeholder="Cari berdasarkan nama..." 
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                </div>

                <!-- Category Filter -->
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700">Kategori</label>
                    <select name="category_id" id="category_id" 
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Price Range -->
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label for="min_price" class="block text-sm font-medium text-gray-700">Harga Min</label>
                        <input type="number" name="min_price" id="min_price" value="{{ request('min_price') }}" 
                               placeholder="0" step="0.01" 
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="max_price" class="block text-sm font-medium text-gray-700">Harga Max</label>
                        <input type="number" name="max_price" id="max_price" value="{{ request('max_price') }}" 
                               placeholder="1000" step="0.01" 
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    </div>
                </div>

                <!-- Submit -->
                <div class="flex space-x-2">
                    <button type="submit" class="bg-indigo-600 border border-transparent rounded-md shadow-sm py-2 px-4 inline-flex justify-center text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Filter
                    </button>
                    <a href="{{ route('products.index') }}" class="bg-gray-300 border border-transparent rounded-md shadow-sm py-2 px-4 inline-flex justify-center text-sm font-medium text-gray-700 hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                        Hapus
                    </a>
                </div>
            </form>
        </div>

        <!-- Products Grid -->
        @if($products->count() > 0)
            <div class="grid grid-cols-1 gap-y-10 gap-x-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 xl:gap-x-8">
                @foreach($products as $product)
                    <div class="group">
                        <div class="w-full aspect-w-1 aspect-h-1 bg-gray-200 rounded-lg overflow-hidden xl:aspect-w-7 xl:aspect-h-8">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-64 object-center object-cover group-hover:opacity-75">
                            @else
                                <div class="w-full h-64 flex items-center justify-center bg-gray-200 group-hover:opacity-75">
                                    <svg class="h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <h3 class="mt-4 text-sm text-gray-700">
                            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                        </h3>
                        <p class="mt-1 text-xs text-gray-500">{{ $product->category->name }}</p>
                        <div class="mt-2 flex items-center justify-between">
                            <p class="text-lg font-medium text-gray-900">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                            @if($product->stock > 0)
                                <span class="text-xs text-green-600">Tersedia ({{ $product->stock }})</span>
                            @else
                                <span class="text-xs text-red-600">Stok Habis</span>
                            @endif
                        </div>
                        <div class="mt-4">
                            @if($product->stock > 0)
                                <a href="{{ route('products.show', $product) }}" class="w-full bg-indigo-600 border border-transparent rounded-md py-2 px-4 flex items-center justify-center text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Lihat Detail
                                </a>
                            @else
                                <button disabled class="w-full bg-gray-300 border border-transparent rounded-md py-2 px-4 flex items-center justify-center text-sm font-medium text-gray-500 cursor-not-allowed">
                                    Stok Habis
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
                <div class="mt-12">
                    {{ $products->appends(request()->query())->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada produk ditemukan</h3>
                <p class="mt-1 text-sm text-gray-500">Coba sesuaikan kriteria pencarian atau filter Anda.</p>
                <div class="mt-6">
                    <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                        Lihat Semua Produk
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection