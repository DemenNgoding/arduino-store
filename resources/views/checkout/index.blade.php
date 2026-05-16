@extends('layouts.app')

@section('title', 'Checkout - IoT Store')

@section('content')
<div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="mb-8 text-center">
        <h1 class="text-4xl font-extrabold text-slate-900 mb-2">Secure Checkout</h1>
        <p class="text-slate-600 font-medium">Choose your preferred payment method.</p>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 overflow-hidden border border-slate-100 mb-8">
            <div class="p-8 border-b border-slate-100 bg-slate-50">
                <h2 class="text-xl font-bold text-slate-900 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    Payment Method
                </h2>
            </div>
            
            <div class="p-8">
                <!-- Error handling display -->
                @error('payment_method')
                    <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-xl font-semibold border border-red-200">
                        Please select a payment method to continue.
                    </div>
                @enderror

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- BCA -->
                    <label class="relative flex cursor-pointer rounded-2xl border border-slate-200 bg-white p-6 shadow-sm focus:outline-none hover:border-blue-300 hover:bg-blue-50 transition-all has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50 has-[:checked]:ring-1 has-[:checked]:ring-blue-600 group">
                        <input type="radio" name="payment_method" value="BCA" class="sr-only" required>
                        <span class="flex flex-1">
                            <span class="flex flex-col">
                                <span class="block text-sm font-bold text-slate-900 mb-1">BCA Virtual Account</span>
                                <span class="block text-sm text-slate-500 font-medium">Pay from BCA Mobile or ATM</span>
                            </span>
                        </span>
                        <div class="ml-4 h-10 w-16 bg-blue-100 rounded-lg flex items-center justify-center text-blue-700 font-black text-xs">
                            BCA
                        </div>
                    </label>

                    <!-- Mandiri -->
                    <label class="relative flex cursor-pointer rounded-2xl border border-slate-200 bg-white p-6 shadow-sm focus:outline-none hover:border-blue-300 hover:bg-blue-50 transition-all has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50 has-[:checked]:ring-1 has-[:checked]:ring-blue-600 group">
                        <input type="radio" name="payment_method" value="MANDIRI" class="sr-only" required>
                        <span class="flex flex-1">
                            <span class="flex flex-col">
                                <span class="block text-sm font-bold text-slate-900 mb-1">Mandiri Virtual Account</span>
                                <span class="block text-sm text-slate-500 font-medium">Pay from Livin' by Mandiri</span>
                            </span>
                        </span>
                        <div class="ml-4 h-10 w-16 bg-yellow-100 rounded-lg flex items-center justify-center text-yellow-700 font-black text-xs">
                            MANDIRI
                        </div>
                    </label>

                    <!-- BNI -->
                    <label class="relative flex cursor-pointer rounded-2xl border border-slate-200 bg-white p-6 shadow-sm focus:outline-none hover:border-blue-300 hover:bg-blue-50 transition-all has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50 has-[:checked]:ring-1 has-[:checked]:ring-blue-600 group">
                        <input type="radio" name="payment_method" value="BNI" class="sr-only" required>
                        <span class="flex flex-1">
                            <span class="flex flex-col">
                                <span class="block text-sm font-bold text-slate-900 mb-1">BNI Virtual Account</span>
                                <span class="block text-sm text-slate-500 font-medium">Pay from BNI Mobile Banking</span>
                            </span>
                        </span>
                        <div class="ml-4 h-10 w-16 bg-orange-100 rounded-lg flex items-center justify-center text-orange-700 font-black text-xs">
                            BNI
                        </div>
                    </label>

                    <!-- QRIS -->
                    <label class="relative flex cursor-pointer rounded-2xl border border-slate-200 bg-white p-6 shadow-sm focus:outline-none hover:border-blue-300 hover:bg-blue-50 transition-all has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50 has-[:checked]:ring-1 has-[:checked]:ring-blue-600 group">
                        <input type="radio" name="payment_method" value="QRIS" class="sr-only" required>
                        <span class="flex flex-1">
                            <span class="flex flex-col">
                                <span class="block text-sm font-bold text-slate-900 mb-1">QRIS (Gopay, OVO, Dana)</span>
                                <span class="block text-sm text-slate-500 font-medium">Scan QR Code using any App</span>
                            </span>
                        </span>
                        <div class="ml-4 h-10 w-16 bg-red-100 rounded-lg flex items-center justify-center text-red-700 font-black text-xs">
                            QRIS
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 p-8 border border-slate-100 flex flex-col md:flex-row items-center justify-between">
            <div class="mb-6 md:mb-0 text-center md:text-left">
                <p class="text-sm text-slate-500 font-medium">Total Amount to Pay</p>
                <p class="text-3xl font-black text-slate-900">Rp {{ number_format($grandTotal, 0, ',', '.') }}</p>
            </div>
            
            <button type="submit" class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold text-lg py-4 px-10 rounded-2xl shadow-lg shadow-blue-500/30 transition-all duration-300 transform hover:-translate-y-1 flex items-center justify-center group">
                Pay Now
                <svg class="w-6 h-6 ml-3 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const labels = document.querySelectorAll('label.cursor-pointer');
        const radios = document.querySelectorAll('input[type="radio"]');

        radios.forEach(radio => {
            radio.addEventListener('change', function() {
                // Reset all labels
                labels.forEach(l => {
                    l.classList.remove('border-blue-600', 'bg-blue-50', 'ring-1', 'ring-blue-600');
                    l.classList.add('border-slate-200', 'bg-white');
                });
                
                // Highlight selected label
                if(this.checked) {
                    const parentLabel = this.closest('label');
                    parentLabel.classList.remove('border-slate-200', 'bg-white');
                    parentLabel.classList.add('border-blue-600', 'bg-blue-50', 'ring-1', 'ring-blue-600');
                }
            });
        });
    });
</script>
@endsection
