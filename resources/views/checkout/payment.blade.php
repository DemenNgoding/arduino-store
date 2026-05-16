@extends('layouts.app')

@section('title', 'Payment Instructions - IoT Store')

@section('content')
<div class="max-w-3xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-10">
        @if($order->payment_status === 'PAID')
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-sm font-bold bg-green-100 text-green-800 shadow-sm border border-green-200 mb-4">
                <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                Payment Successful
            </span>
            <h1 class="text-4xl font-extrabold text-slate-900 mb-2">Thank you!</h1>
            <p class="text-slate-600 font-medium text-lg">Redirecting to Home in <span id="countdown" class="font-bold text-blue-600">5</span> seconds...</p>
        @else
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-sm font-bold bg-yellow-100 text-yellow-800 shadow-sm border border-yellow-200 mb-4 animate-pulse">
                Waiting for Payment
            </span>
            <h1 class="text-4xl font-extrabold text-slate-900 mb-2">Complete Your Payment</h1>
            <p class="text-slate-600 font-medium text-lg">Order ID: {{ $order->external_id }}</p>
        @endif
    </div>

    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 overflow-hidden border border-slate-100">
        <!-- Amount Header -->
        <div class="bg-slate-50 border-b border-slate-100 p-8 text-center">
            <p class="text-sm font-bold tracking-wider text-slate-500 uppercase mb-2">Total Amount</p>
            <p class="text-5xl font-black text-slate-900 tracking-tight">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
        </div>

        <div class="p-8 md:p-12">
            @if($order->payment_type === 'VA')
                <div class="flex flex-col items-center">
                    <div class="w-20 h-20 bg-blue-50 rounded-2xl flex items-center justify-center mb-6 border border-blue-100">
                        <span class="text-2xl font-black text-blue-600">{{ $order->bank_code }}</span>
                    </div>
                    <p class="text-slate-600 font-medium mb-2 text-center">Transfer exactly to this Virtual Account number:</p>
                    
                    <div class="w-full max-w-sm relative mt-2">
                        <input type="text" id="va-number" value="{{ $order->va_number }}" readonly class="w-full text-center text-3xl font-black tracking-widest text-slate-900 bg-slate-50 border-2 border-slate-200 rounded-2xl py-4 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all">
                        <button onclick="copyVA()" class="absolute right-3 top-1/2 -translate-y-1/2 p-2 bg-white text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-colors border border-slate-200 shadow-sm" title="Copy to clipboard">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        </button>
                    </div>
                    <p id="copy-status" class="text-green-600 font-bold text-sm mt-3 opacity-0 transition-opacity">Number copied!</p>
                </div>

            @elseif($order->payment_type === 'QRIS')
                <div class="flex flex-col items-center">
                    <div class="w-20 h-20 bg-red-50 rounded-2xl flex items-center justify-center mb-6 border border-red-100">
                        <span class="text-xl font-black text-red-600">QRIS</span>
                    </div>
                    <p class="text-slate-600 font-medium mb-6 text-center">Scan this QR Code using Gopay, OVO, Dana, or Mobile Banking:</p>
                    
                    <div class="p-4 bg-white border-4 border-slate-100 rounded-3xl shadow-sm">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data={{ urlencode($order->qr_string) }}" alt="QRIS Code" class="w-64 h-64">
                    </div>
                </div>
            @endif
            
            <!-- Instructions List -->
            <div class="mt-12 border-t border-slate-100 pt-8">
                <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center">
                    <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    How to pay
                </h3>
                <ul class="space-y-4 text-slate-600 font-medium">
                    <li class="flex">
                        <span class="flex-shrink-0 w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs font-bold mt-0.5 mr-3">1</span>
                        <span>Open your mobile banking or e-wallet app.</span>
                    </li>
                    <li class="flex">
                        <span class="flex-shrink-0 w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs font-bold mt-0.5 mr-3">2</span>
                        <span>{{ $order->payment_type === 'VA' ? 'Select Transfer to Virtual Account and enter the number above.' : 'Select the Scan/Pay feature and point your camera at the QR code.' }}</span>
                    </li>
                    <li class="flex">
                        <span class="flex-shrink-0 w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs font-bold mt-0.5 mr-3">3</span>
                        <span>Verify the amount is exactly <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong> and confirm the payment.</span>
                    </li>
                    <li class="flex">
                        <span class="flex-shrink-0 w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs font-bold mt-0.5 mr-3">4</span>
                        <span>This page will automatically update once the payment is received.</span>
                    </li>
                </ul>
            </div>

            <!-- Developer Simulation Button -->
            @if($order->payment_status === 'PENDING')
            <div class="mt-8 pt-8 border-t border-slate-100">
                <form action="{{ route('checkout.simulate', $order->external_id) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold py-3 px-4 rounded-xl flex justify-center items-center text-sm">
                        <svg class="w-4 h-4 mr-2 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path></svg>
                        [Dev Only] Simulate Payment Success
                    </button>
                    <p class="text-xs text-center text-slate-400 mt-2">Clicking this will instantly mark the order as PAID in your database.</p>
                </form>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
    function copyVA() {
        var copyText = document.getElementById("va-number");
        if(copyText) {
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(copyText.value);
            
            var status = document.getElementById("copy-status");
            status.classList.remove("opacity-0");
            setTimeout(function() {
                status.classList.add("opacity-0");
            }, 2000);
        }
    }

    // Auto-redirect jika sudah PAID
    @if($order->payment_status === 'PAID')
        let timeLeft = 5;
        const countdownEl = document.getElementById('countdown');
        
        const timer = setInterval(() => {
            timeLeft--;
            if(countdownEl) countdownEl.textContent = timeLeft;
            
            if (timeLeft <= 0) {
                clearInterval(timer);
                window.location.href = "{{ route('home') }}";
            }
        }, 1000);
    @endif
</script>
@endsection
