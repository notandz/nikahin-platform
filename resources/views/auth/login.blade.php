@extends('layouts.base', ['title' => 'Masuk - Platform Undangan Digital'])

@section('content')
<div class="max-w-md mx-auto my-8">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Selamat Datang Kembali</h1>
            <p class="text-sm text-slate-500 mt-1">Masuk ke akun Anda untuk mengelola undangan</p>
        </div>

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Alamat Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-4 py-2.5 rounded-xl border @error('email') border-rose-400 bg-rose-50 @else border-slate-300 @enderror text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500 text-sm">
                @error('email')
                    <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" id="password" name="password" required
                    class="w-full px-4 py-2.5 rounded-xl border @error('password') border-rose-400 bg-rose-50 @else border-slate-300 @enderror text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500 text-sm">
                @error('password')
                    <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded text-brand-600 focus:ring-brand-500 border-slate-300">
                    <span class="text-slate-600 text-xs">Ingat saya di perangkat ini</span>
                </label>
            </div>

            <button type="submit" class="w-full py-3 px-4 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-semibold text-sm shadow transition">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-slate-100 text-xs text-slate-500 space-y-2">
            <p class="font-semibold text-slate-700">Kredensial Pengujian (Demo):</p>
            <div class="p-2.5 rounded-lg bg-slate-50 font-mono text-[11px] space-y-1">
                <div><strong>Admin:</strong> admin@undangan.local / <code>Admin#2026!</code></div>
                <div><strong>Pelanggan:</strong> pelanggan@undangan.local / <code>PasswordAwal123!</code> <span class="text-amber-600">(wajib ganti pw)</span></div>
            </div>
        </div>
    </div>
</div>
@endsection
