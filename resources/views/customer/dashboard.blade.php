@extends('layouts.base', ['title' => 'Dashboard Pelanggan - Platform Undangan Digital'])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Dashboard Pelanggan</h1>
            <p class="text-sm text-slate-500">Kelola daftar nama tamu dan bagikan tautan undangan personal ke kerabat.</p>
        </div>
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2"></span>
                Akun Terverifikasi
            </span>
        </div>
    </div>

    <!-- Greeting Card -->
    <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm">
        <h2 class="text-lg font-bold text-slate-800">Halo, {{ Auth::user()->name }}! 👋</h2>
        <p class="text-sm text-slate-500 mt-1">
            Akun Anda terhubung dengan nomor WhatsApp: <strong>{{ Auth::user()->phone ?? 'Belum diisi' }}</strong>.
        </p>
    </div>

    <!-- Notice Card -->
    <div class="p-6 rounded-2xl bg-sky-50 border border-sky-200 text-sky-900">
        <h3 class="font-bold text-base flex items-center gap-2">
            <svg class="w-5 h-5 text-sky-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
            Model Layanan: Admin-Managed
        </h3>
        <p class="text-sm mt-1 text-sky-800">
            Sesuai aturan sistem, seluruh tata letak dan desain undangan dikerjakan langsung oleh tim desainer admin. Di dashboard ini, Anda memiliki kontrol penuh untuk memasukkan daftar nama tamu, mengimpor dari Excel/CSV, dan menyalin tautan WhatsApp personal untuk para tamu undangan Anda (akan aktif pada Fase 5).
        </p>
    </div>
</div>
@endsection
