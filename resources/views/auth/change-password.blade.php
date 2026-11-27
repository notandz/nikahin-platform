@extends('layouts.base', ['title' => 'Wajib Ubah Password - Platform Undangan Digital'])

@section('content')
<div class="max-w-md mx-auto my-8">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <div class="text-center mb-6">
            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Perbarui Password Anda</h1>
            <p class="text-sm text-slate-500 mt-1">Untuk keamanan akun Anda, silakan buat password baru sebelum mengakses dashboard.</p>
        </div>

        <form method="POST" action="{{ route('password.change.update') }}" class="space-y-4">
            @csrf

            <div>
                <label for="current_password" class="block text-sm font-medium text-slate-700 mb-1">Password Sementara Saat Ini</label>
                <input type="password" id="current_password" name="current_password" required
                    class="w-full px-4 py-2.5 rounded-xl border @error('current_password') border-rose-400 bg-rose-50 @else border-slate-300 @enderror text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500 text-sm">
                @error('current_password')
                    <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password Baru</label>
                <input type="password" id="password" name="password" required
                    class="w-full px-4 py-2.5 rounded-xl border @error('password') border-rose-400 bg-rose-50 @else border-slate-300 @enderror text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500 text-sm">
                <p class="text-[11px] text-slate-500 mt-1">Minimal 8 karakter, mengandung huruf dan angka.</p>
                @error('password')
                    <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Ulangi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500 text-sm">
            </div>

            <button type="submit" class="w-full py-3 px-4 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-semibold text-sm shadow transition mt-2">
                Simpan Password & Lanjutkan
            </button>
        </form>
    </div>
</div>
@endsection
