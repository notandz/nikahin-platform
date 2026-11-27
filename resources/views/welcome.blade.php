@extends('layouts.base', ['title' => 'Platform Undangan Digital'])

@section('content')
<div class="py-12 sm:py-20 text-center">
    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 mb-4">
        ✨ Layanan Undangan Digital Admin-Managed
    </span>
    <h1 class="text-4xl sm:text-6xl font-extrabold text-slate-900 tracking-tight max-w-4xl mx-auto leading-tight">
        Undangan Pernikahan Digital Elegan, <span class="text-brand-500">Tanpa Ribet Desain Sendiri</span>
    </h1>
    <p class="mt-4 text-base sm:text-lg text-slate-600 max-w-2xl mx-auto">
        Pilih template favorit Anda, kirim materi lewat WhatsApp, dan biarkan desainer profesional kami yang menyiapkan undangan terbaik untuk hari bahagia Anda.
    </p>

    <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
        <a href="#katalog" class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-semibold text-sm shadow transition">
            Lihat Katalog Template
        </a>
        <a href="{{ route('login') }}" class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 font-semibold text-sm transition">
            Masuk ke Dashboard Tamu
        </a>
    </div>
</div>
@endsection
