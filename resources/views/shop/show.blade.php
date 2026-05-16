@extends('layouts.app')

@section('title', $product->name . ' - IoT Store')

@section('content')
<div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <a href="{{ route('products.index') }}" class="text-blue-600 font-semibold hover:text-blue-800 transition-colors flex items-center group w-max">
            <div class="p-1 rounded-full bg-blue-50 group-hover:bg-blue-100 mr-2 transition-colors">
                <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </div>
            Back to components
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 overflow-hidden border border-slate-100">
        <div class="md:flex">
            <!-- Product Image -->
            <div class="md:w-1/2 p-8 md:p-12 bg-gradient-to-br from-slate-50 to-slate-100 flex items-center justify-center min-h-[400px] relative group">
                <div class="absolute inset-0 bg-blue-600/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-l-3xl"></div>
                <svg class="w-40 h-40 text-slate-300 transform group-hover:scale-110 transition-transform duration-500 drop-shadow-md" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>
            </div>
            
            <!-- Product Info -->
            <div class="md:w-1/2 p-8 md:p-14 flex flex-col justify-center">
                <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold tracking-widest bg-blue-100 text-blue-700 uppercase mb-4 w-max">
                    {{ $product->category->name }}
                </div>
                <h1 class="text-4xl font-extrabold text-slate-900 mb-6 leading-tight">{{ $product->name }}</h1>
                
                <div class="flex items-center mb-8">
                    <span class="text-4xl font-black text-slate-900 tracking-tight">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    @if($product->stock > 0)
                        <span class="ml-6 inline-flex items-center px-4 py-1.5 rounded-full text-sm font-bold bg-green-100 text-green-800 shadow-sm border border-green-200">
                            <span class="w-2 h-2 rounded-full bg-green-500 mr-2"></span>
                            In Stock ({{ $product->stock }})
                        </span>
                    @else
                        <span class="ml-6 inline-flex items-center px-4 py-1.5 rounded-full text-sm font-bold bg-red-100 text-red-800 shadow-sm border border-red-200">
                            <span class="w-2 h-2 rounded-full bg-red-500 mr-2"></span>
                            Out of Stock
                        </span>
                    @endif
                </div>
                
                <div class="prose prose-blue max-w-none text-slate-600 font-medium mb-10 leading-relaxed">
                    <p>{{ $product->description }}</p>
                </div>
                
                <div class="mt-auto">
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-lg py-4 px-8 rounded-2xl shadow-lg shadow-blue-500/30 transition-all duration-300 transform hover:-translate-y-1 flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed group" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                            <svg class="w-6 h-6 mr-3 transform group-hover:-rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            Add to Cart
                        </button>
                    </form>
                    
                    <div class="mt-6 grid grid-cols-3 gap-4 border-t border-slate-100 pt-6">
                        <div class="flex flex-col items-center justify-center text-center p-3 rounded-xl bg-slate-50">
                            <svg class="w-6 h-6 text-slate-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span class="text-xs font-semibold text-slate-600">Quality Assured</span>
                        </div>
                        <div class="flex flex-col items-center justify-center text-center p-3 rounded-xl bg-slate-50">
                            <svg class="w-6 h-6 text-slate-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="text-xs font-semibold text-slate-600">Fast Shipping</span>
                        </div>
                        <div class="flex flex-col items-center justify-center text-center p-3 rounded-xl bg-slate-50">
                            <svg class="w-6 h-6 text-slate-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            <span class="text-xs font-semibold text-slate-600">Secure Payment</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
