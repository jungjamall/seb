@extends('layouts.customer')
@section('title', 'Login Penjual — Seblak Seuhah Express')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4 bg-gradient-to-br from-red-700 via-red-600 to-orange-600">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-8">
        <div class="text-center mb-6">
            <span class="inline-block bg-red-100 text-red-700 text-xs font-extrabold px-3 py-1 rounded-full uppercase tracking-wider">Portal Penjual</span>
            <h1 class="text-2xl font-extrabold text-stone-900 mt-2">🔥 Seblak Seuhah Express</h1>
            <p class="text-xs text-stone-500 mt-1">Masuk sebagai Owner atau Kasir / Dapur</p>
        </div>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-300 text-red-700 text-xs p-3 rounded-xl">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-stone-700 mb-1">Email Akun</label>
                <input type="email" name="email" value="{{ old('email', 'owner@seblak.test') }}" required
                    class="w-full border border-stone-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-stone-700 mb-1">Password</label>
                <input type="password" name="password" value="password" required
                    class="w-full border border-stone-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-500 outline-none">
            </div>
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl shadow-lg transition">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-stone-100 text-xs text-stone-500 space-y-1.5">
            <p class="font-bold text-stone-700">Akun Demo Tugas Besar:</p>
            <p>• <strong>Owner:</strong> <code>owner@seblak.test</code> / <code>password</code></p>
            <p>• <strong>Staff/Kasir:</strong> <code>staff@seblak.test</code> / <code>password</code></p>
            <div class="pt-2">
                <a href="{{ route('qr.hub') }}" class="text-red-600 font-bold hover:underline">← Kembali ke Simulasi QR Pembeli</a>
            </div>
        </div>
    </div>
</div>
@endsection
