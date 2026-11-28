@extends('layouts.base', ['title' => 'Platform Undangan Digital & Katalog Tema'])

@section('content')
<div class="py-12 sm:py-16 text-center">
    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 mb-4">
        ✨ Koleksi Eksklusif Tema Undangan Digital Modern
    </span>
    <h1 class="text-4xl sm:text-6xl font-extrabold text-slate-900 tracking-tight max-w-4xl mx-auto leading-tight">
        Katalog Tema Undangan Pernikahan, <span class="text-brand-500">Mewah &amp; Siap Pakai</span>
    </h1>
    <p class="mt-4 text-base sm:text-lg text-slate-600 max-w-2xl mx-auto">
        Jelajahi berbagai pilihan tema premium mulai dari Dark Luxury, Light Ivory, Maroon Velvet, hingga Bohemian Sand. Setiap desain siap dikustomisasi penuh oleh tim desainer kami.
    </p>

    <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
        <a href="#katalog-tema" class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-semibold text-sm shadow transition flex items-center justify-center gap-2">
            <span>Jelajahi Katalog Tema</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </a>
        <a href="{{ route('login') }}" class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 font-semibold text-sm transition">
            Masuk ke Dashboard Tamu
        </a>
    </div>
</div>

<!-- KATALOG TEMPLATE GRID -->
<div id="katalog-tema" class="py-12 border-t border-slate-200">
    <div class="text-center max-w-3xl mx-auto mb-10">
        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Pilihan Tema Terpopuler</h2>
        <p class="mt-2 text-sm text-slate-600">Klik &ldquo;Lihat Demo&rdquo; untuk mencoba preview interaktif lengkap dengan personalisasi nama tamu, musik, dan navigasi acara.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($templates ?? [] as $template)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden hover:shadow-lg transition-all duration-300 flex flex-col group">
            <div class="relative h-56 bg-slate-100 overflow-hidden">
                <img src="{{ $template->thumbnail_url ?? 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80' }}" alt="{{ $template->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="absolute top-3 left-3">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-white/90 backdrop-blur text-slate-800 shadow-sm border border-slate-100">
                        {{ $template->category ?? 'Umum' }}
                    </span>
                </div>
            </div>

            <div class="p-6 flex-1 flex flex-col justify-between">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 group-hover:text-brand-500 transition-colors">
                        {{ $template->name }}
                    </h3>
                    <p class="mt-2 text-xs text-slate-500 line-clamp-2">
                        Desain responsif mobile-first, support ornamen layering bergaya Figma, amplop digital, RSVP, &amp; Google Maps.
                    </p>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                    <a href="{{ url('/demo/' . $template->slug) }}" target="_blank" class="flex-1 text-center py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow-sm transition flex items-center justify-center gap-1.5">
                        <span>👁️ Lihat Demo</span>
                    </a>
                    <a href="https://wa.me/?text={{ urlencode('Halo admin, saya tertarik memesan tema ' . $template->name) }}" target="_blank" class="py-2.5 px-4 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-semibold transition">
                        💬 Pesan
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12 text-slate-500">
            Belum ada tema di katalog.
        </div>
        @endforelse
    </div>
</div>
@endsection
