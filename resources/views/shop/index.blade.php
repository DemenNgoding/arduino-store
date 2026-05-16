@extends('layouts.app')

@section('title', 'Home - IoT Store')

@section('content')
<!-- Hero Section -->
<div class="relative bg-white overflow-hidden">
    <!-- Abstract Background Pattern -->
    <div class="absolute inset-0 z-0">
        <svg class="absolute right-0 top-0 translate-x-1/3 -translate-y-1/4 transform text-blue-50 opacity-50" width="800" height="800" fill="none" viewBox="0 0 404 784"><defs><pattern id="svg-pattern" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse"><rect x="0" y="0" width="4" height="4" fill="currentColor"></rect></pattern></defs><rect width="404" height="784" fill="url(#svg-pattern)"></rect></svg>
    </div>
    
    <div class="relative z-10 max-w-7xl mx-auto pt-20 pb-24 px-4 sm:pt-24 sm:pb-32 sm:px-6 lg:px-8 flex flex-col items-center text-center">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-800 mb-6">
            <span class="flex w-2 h-2 rounded-full bg-blue-600 mr-2 animate-pulse"></span>
            New ESP32 Boards Available
        </span>
        <h1 class="text-5xl font-extrabold tracking-tight text-slate-900 sm:text-6xl lg:text-7xl mb-6">
            Build Your Next <br/>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">IoT Project</span>
        </h1>
        <p class="max-w-2xl text-xl text-slate-600 mb-10 leading-relaxed font-medium">
            Get the best microcontrollers, sensors, and modules for your next big idea. Premium components for makers, engineers, and creators.
        </p>
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-white transition-all bg-blue-600 border border-transparent rounded-full shadow-lg hover:bg-blue-700 hover:shadow-blue-500/30 hover:-translate-y-1">
                Shop Components
                <svg class="w-5 h-5 ml-2 -mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
            <a href="#latest" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-slate-700 transition-all bg-white border border-slate-200 rounded-full shadow-sm hover:bg-slate-50 hover:text-blue-600 hover:border-blue-200 hover:-translate-y-1">
                View Latest
            </a>
        </div>
    </div>
</div>

<!-- Latest Products -->
<div id="latest" class="bg-slate-50 py-20 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-12">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-900">Latest Arrivals</h2>
                <p class="mt-2 text-slate-600 font-medium">Fresh components for your workbench.</p>
            </div>
            <a href="{{ route('products.index') }}" class="hidden sm:flex items-center text-blue-600 font-semibold hover:text-blue-700 transition-colors group">
                View all 
                <svg class="w-4 h-4 ml-1 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($latestProducts as $product)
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
    </div>
</div>
@endsection
