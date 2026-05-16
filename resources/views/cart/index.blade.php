@extends('layouts.app')

@section('title', 'Shopping Cart - IoT Store')

@section('content')
<div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-4xl font-extrabold text-slate-900 mb-2">Shopping Cart</h1>
        <p class="text-slate-600 font-medium">Review your items before checkout.</p>
    </div>

    @if(count($cart) > 0)
    <div class="lg:grid lg:grid-cols-12 lg:gap-x-12 lg:items-start">
        <div class="lg:col-span-8">
            <div class="bg-white shadow-sm border border-slate-200 rounded-3xl overflow-hidden">
                <ul role="list" class="divide-y divide-slate-200">
                    @foreach($cart as $id => $details)
                    <li class="flex py-8 px-6 hover:bg-slate-50 transition-colors">
                        <div class="flex-shrink-0 w-24 h-24 bg-slate-100 rounded-xl flex items-center justify-center border border-slate-200">
                            <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>
                        </div>

                        <div class="ml-6 flex-1 flex flex-col justify-center">
                            <div class="flex justify-between">
                                <div>
                                    <h4 class="text-lg font-bold text-slate-900">
                                        <a href="{{ route('products.show', $details['slug']) }}" class="hover:text-blue-600 transition-colors">{{ $details['name'] }}</a>
                                    </h4>
                                    <p class="mt-1 text-sm font-semibold text-blue-600">Rp {{ number_format($details['price'], 0, ',', '.') }}</p>
                                </div>
                                <div class="ml-4 flex-shrink-0">
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                                            <span class="sr-only">Remove</span>
                                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 10.23 1.482l.149-.022.841 10.518A2.75 2.75 0 007.596 19h4.807a2.75 2.75 0 002.742-2.53l.841-10.52.149.023a.75.75 0 00.23-1.482A41.03 41.03 0 0014 4.193V3.75A2.75 2.75 0 0011.25 1h-2.5zM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4zM8.58 7.72a.75.75 0 00-1.5.06l.3 7.5a.75.75 0 101.5-.06l-.3-7.5zm4.34.06a.75.75 0 10-1.5-.06l-.3 7.5a.75.75 0 101.5.06l.3-7.5z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            
                            <div class="mt-4 flex flex-1 items-end justify-between">
                                <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center space-x-2">
                                    @csrf
                                    @method('PATCH')
                                    <label for="quantity-{{ $id }}" class="sr-only">Quantity</label>
                                    <input type="number" id="quantity-{{ $id }}" name="quantity" value="{{ $details['quantity'] }}" min="1" class="block w-20 rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm font-semibold text-center py-2 border bg-slate-50">
                                    <button type="submit" class="text-sm font-semibold text-blue-600 hover:text-blue-800 transition-colors">Update</button>
                                </form>
                                
                                <p class="text-lg font-extrabold text-slate-900">
                                    Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Order summary -->
        <div class="mt-12 lg:mt-0 lg:col-span-4">
            <div class="bg-white shadow-sm border border-slate-200 rounded-3xl p-8 sticky top-28">
                <h2 class="text-xl font-extrabold text-slate-900 mb-6">Order Summary</h2>
                
                <dl class="space-y-4 text-sm text-slate-600 font-medium">
                    <div class="flex items-center justify-between">
                        <dt>Subtotal</dt>
                        <dd class="text-slate-900 font-bold text-base">Rp {{ number_format($total, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-center justify-between border-t border-slate-100 pt-4">
                        <dt class="flex items-center">Shipping estimate</dt>
                        <dd class="text-slate-900 font-bold text-base">Rp 15.000</dd>
                    </div>
                    <div class="flex items-center justify-between border-t border-slate-100 pt-4">
                        <dt class="flex items-center">Tax estimate</dt>
                        <dd class="text-slate-900 font-bold text-base">Rp {{ number_format($total * 0.11, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-center justify-between border-t border-slate-200 pt-6">
                        <dt class="text-lg font-bold text-slate-900">Order total</dt>
                        <dd class="text-2xl font-black text-slate-900">Rp {{ number_format($total + 15000 + ($total * 0.11), 0, ',', '.') }}</dd>
                    </div>
                </dl>

                <div class="mt-8">
                    <a href="{{ route('checkout.index') }}" class="w-full bg-blue-600 border border-transparent rounded-2xl shadow-lg shadow-blue-500/30 py-4 px-4 text-lg font-bold text-white hover:bg-blue-700 hover:-translate-y-1 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 flex justify-center items-center">
                        Proceed to Checkout
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-20 bg-white border border-slate-200 rounded-3xl shadow-sm">
        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-slate-50 mb-6">
            <svg class="h-12 w-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
        <h3 class="text-2xl font-extrabold text-slate-900 mb-2">Your cart is empty</h3>
        <p class="text-slate-500 font-medium text-lg">Looks like you haven't added any components yet.</p>
        <a href="{{ route('products.index') }}" class="mt-8 inline-flex items-center px-8 py-4 border border-transparent text-base font-bold rounded-full shadow-lg shadow-blue-500/30 text-white bg-blue-600 hover:bg-blue-700 hover:-translate-y-1 transition-all duration-300">
            Start Shopping
        </a>
    </div>
    @endif
</div>
@endsection
