@extends('layouts.app')

@section('title', 'All Products - IoT Store')

@section('content')
<div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-10">
        <div>
            <h1 class="text-4xl font-extrabold text-slate-900 mb-2">Shop Components</h1>
            <p class="text-slate-600 font-medium">Find the perfect parts for your next build.</p>
        </div>
        
        <!-- Category Filter -->
        <div class="flex space-x-2 overflow-x-auto pb-2 md:pb-0 mt-6 md:mt-0 hide-scrollbar">
            <a href="{{ route('products.index') }}" class="px-5 py-2.5 rounded-full text-sm font-bold whitespace-nowrap transition-all {{ !request('category') ? 'bg-slate-800 text-white shadow-md shadow-slate-800/20' : 'bg-white text-slate-600 border border-slate-200 hover:border-slate-300 hover:bg-slate-50' }}">
                All
            </a>
            @foreach($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="px-5 py-2.5 rounded-full text-sm font-bold whitespace-nowrap transition-all {{ request('category') == $category->slug ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30' : 'bg-white text-slate-600 border border-slate-200 hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700' }}">
                {{ $category->name }}
            </a>
            @endforeach
        </div>
    </div>

    @if($products->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        @foreach($products as $product)
        <div class="group bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-2 flex flex-col">
            <a href="{{ route('products.show', $product->slug) }}" class="block relative h-56 bg-slate-100 flex items-center justify-center overflow-hidden">
                <div class="absolute inset-0 bg-blue-600 opacity-0 group-hover:opacity-10 transition-opacity duration-300 z-10"></div>
                <svg class="w-20 h-20 text-slate-300 transform group-hover:scale-110 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>
            </a>
            <div class="p-6 flex-grow flex flex-col">
                <p class="text-xs font-bold tracking-wider text-blue-600 uppercase mb-2">{{ $product->category->name }}</p>
                <h3 class="text-lg font-bold text-slate-900 mb-2 flex-grow">
                    <a href="{{ route('products.show', $product->slug) }}" class="hover:text-blue-600 transition-colors">{{ $product->name }}</a>
                </h3>
                <div class="flex items-center justify-between mt-4">
                    <span class="text-xl font-extrabold text-slate-900">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="p-3 rounded-xl bg-slate-50 text-slate-600 hover:bg-blue-600 hover:text-white transition-all duration-300 hover:shadow-md hover:shadow-blue-500/30 group-hover:scale-110" title="Add to Cart">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <div class="mt-14">
        {{ $products->links() }}
    </div>
    @else
    <div class="text-center py-20 bg-white border border-slate-200 rounded-3xl shadow-sm">
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-slate-50 mb-6">
            <svg class="h-10 w-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
        </div>
        <h3 class="text-xl font-bold text-slate-900 mb-2">No products found</h3>
        <p class="text-slate-500 font-medium">Try selecting a different category or clear the filter.</p>
        <a href="{{ route('products.index') }}" class="mt-6 inline-flex items-center px-6 py-3 border border-transparent text-sm font-bold rounded-full shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all">
            Clear Filters
        </a>
    </div>
    @endif
</div>

<style>
/* Hide scrollbar for category filter but keep functionality */
.hide-scrollbar::-webkit-scrollbar {
  display: none;
}
.hide-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
@endsection
