@extends('layouts.base', ['title' => 'Admin Panel - Platform Undangan Digital'])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Admin Operasional</h1>
            <p class="text-sm text-slate-500">Kelola master template, verifikasi pembayaran, materi pesanan, dan publikasi.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2"></span>
                Sistem Aktif (Fase 1: Fondasi)
            </span>
        </div>
    </div>

    <!-- Quick Stats Cards Placeholder -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total User Terdaftar</div>
            <div class="text-2xl font-bold text-slate-900 mt-2">{{ \App\Models\User::count() }}</div>
            <div class="text-xs text-slate-500 mt-1">Admin & Pelanggan terdaftar</div>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Status Database</div>
            <div class="text-2xl font-bold text-emerald-600 mt-2">MySQL OK</div>
            <div class="text-xs text-slate-500 mt-1">Database `undangan_db` aktif</div>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Role Pengguna Saat Ini</div>
            <div class="text-2xl font-bold text-slate-900 mt-2">{{ Auth::user()->role->label() }}</div>
            <div class="text-xs text-slate-500 mt-1">Hak akses super-admin</div>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Langkah Berikutnya</div>
            <div class="text-lg font-bold text-brand-600 mt-2">Fase 2: Filament</div>
            <div class="text-xs text-slate-500 mt-1">Panel CRUD Template & Order</div>
        </div>
    </div>

    <!-- Info Box -->
    <div class="p-6 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900">
        <h3 class="font-bold text-base flex items-center gap-2">
            <svg class="w-5 h-5 text-amber-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
            Catatan Fase 1 Selesai
        </h3>
        <p class="text-sm mt-1 text-amber-800">
            Fondasi autentikasi, model User, enum UserRole, middleware pemisah otorisasi, dan database migration telah beroperasi dengan sukses. Pada Fase 2, panel Filament akan dipasang untuk mengelola katalog paket dan alur pesanan secara komprehensif.
        </p>
    </div>
</div>
@endsection
