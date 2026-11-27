<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Walimatul Ursy: Dimas & Anisa' }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Great+Vibes&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- AOS (Animate On Scroll) -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                        cinzel: ['"Cinzel"', 'serif'],
                        script: ['"Great Vibes"', 'cursive'],
                    },
                    colors: {
                        gold: {
                            50: '#fdfbf7',
                            100: '#f9f4ea',
                            200: '#f3e8cf',
                            300: '#e9d4a6',
                            400: '#debc78',
                            500: '#c59b43',
                            600: '#aa7e33',
                            700: '#8a602a',
                            800: '#714e27',
                            900: '#5e4023',
                        },
                        navy: {
                            900: '#0b1329',
                            950: '#060a17',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        /* Custom Keyframes & Styles */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        .animate-spin-slow {
            animation: spinSlow 8s linear infinite;
        }
        .paused-spin {
            animation-play-state: paused;
        }
        .bg-pattern {
            background-image: radial-gradient(rgba(197, 155, 67, 0.12) 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="bg-navy-950 text-slate-100 font-sans antialiased overflow-x-hidden selection:bg-gold-500 selection:text-white">

    <!-- Audio Player (Background Music) -->
    <audio id="weddingMusic" loop preload="auto">
        <!-- Royalty-free romantic acoustic wedding background soundtrack -->
        <source src="https://cdn.pixabay.com/download/audio/2022/05/27/audio_1808fbf07a.mp3?filename=romantic-wedding-love-112194.mp3" type="audio/mp3">
    </audio>

    <!-- Floating Audio Control Button -->
    <button id="musicToggleBtn" onclick="toggleAudio()" class="fixed bottom-6 right-6 z-50 w-12 h-12 rounded-full bg-gold-500/90 hover:bg-gold-500 text-navy-950 border-2 border-gold-300 shadow-xl backdrop-blur flex items-center justify-center transition-transform hover:scale-110 hidden">
        <svg id="musicIcon" class="w-6 h-6 animate-spin-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
        </svg>
    </button>

    <!-- ======================================================== -->
    <!-- 1. FULLSCREEN HERO COVER / ENVELOPE MODAL                 -->
    <!-- ======================================================== -->
    <section id="coverScreen" class="fixed inset-0 z-50 flex items-center justify-center text-center px-6 transition-all duration-1000 ease-in-out bg-cover bg-center" style="background-image: linear-gradient(to bottom, rgba(6, 10, 23, 0.82), rgba(6, 10, 23, 0.94)), url('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1920&q=80');">
        <div class="max-w-lg w-full py-12 flex flex-col items-center">
            <div class="w-16 h-16 rounded-full border border-gold-400/40 flex items-center justify-center mb-6 text-gold-400 font-cinzel text-xl tracking-widest bg-gold-900/20 backdrop-blur-sm shadow-inner">
                D & A
            </div>

            <p class="font-cinzel text-xs tracking-[0.3em] uppercase text-gold-300/80 mb-3">
                The Wedding Celebration Of
            </p>

            <h1 class="font-serif text-4xl sm:text-5xl md:text-6xl text-white font-bold tracking-tight mb-2">
                Dimas &amp; Anisa
            </h1>

            <p class="font-sans text-xs sm:text-sm text-slate-300 font-light tracking-wide mb-8">
                Minggu, 15 Desember 2026 &bull; Surabaya, Jawa Timur
            </p>

            <!-- Tamu Personalisasi -->
            <div class="w-full max-w-sm bg-white/5 border border-gold-500/30 rounded-2xl p-5 mb-8 backdrop-blur-md shadow-2xl">
                <span class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1">
                    Kepada Yth. Bapak/Ibu/Saudara/i:
                </span>
                <span id="guestNameTag" class="block font-serif text-xl sm:text-2xl font-bold text-gold-300">
                    {{ request('to') ?? request('g') ?? 'Tamu Undangan Yang Berbahagia' }}
                </span>
                <span class="block text-[10px] text-slate-400 mt-1 italic">
                    *Mohon maaf bila ada kesalahan penulisan nama/gelar
                </span>
            </div>

            <!-- Tombol Buka Undangan -->
            <button onclick="openInvitation()" class="group relative px-8 py-3.5 rounded-full bg-gradient-to-r from-gold-600 via-gold-500 to-gold-400 text-navy-950 font-bold text-sm tracking-wider uppercase shadow-lg shadow-gold-500/25 hover:shadow-gold-500/40 hover:scale-105 active:scale-95 transition-all duration-300 flex items-center gap-2.5">
                <svg class="w-5 h-5 text-navy-950 transition-transform group-hover:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span>Buka Undangan</span>
            </button>
        </div>
    </section>

    <!-- ======================================================== -->
    <!-- MAIN INVITATION CONTENT (Scrollable after opened)        -->
    <!-- ======================================================== -->
    <div id="mainContent" class="opacity-0 transition-opacity duration-700">

        <!-- 2. AYAT SUCI / QUOTE SECTION -->
        <section class="py-20 px-6 text-center bg-navy-900 border-b border-gold-900/30 bg-pattern relative">
            <div class="max-w-2xl mx-auto" data-aos="fade-up">
                <!-- Floral Ornament Icon -->
                <div class="text-gold-400 text-3xl font-script mb-3">~ Bismillahir Rahmanir Rahim ~</div>
                
                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-gold-200 mb-6">
                    Mahasuci Allah Yang Menciptakan Pasangan
                </h2>

                <blockquote class="text-sm sm:text-base text-slate-300 italic leading-relaxed font-light mb-6">
                    &ldquo;Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang. Sungguh, pada yang demikian itu benar-benar terdapat tanda-tanda bagi kaum yang berpikir.&rdquo;
                </blockquote>

                <cite class="font-cinzel text-xs text-gold-400 font-semibold tracking-widest block not-italic">
                    — QS. Ar-Rum : 21 —
                </cite>

                <div class="w-24 h-0.5 bg-gradient-to-r from-transparent via-gold-400 to-transparent mx-auto mt-8"></div>
            </div>
        </section>

        <!-- 3. PROFIL MEMPELAI (BRIDE & GROOM) -->
        <section class="py-24 px-6 bg-navy-950 relative">
            <div class="max-w-5xl mx-auto text-center">
                <p class="font-cinzel text-xs tracking-[0.25em] uppercase text-gold-400 mb-2" data-aos="fade-up">
                    Mempelai Yang Berbahagia
                </p>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-white mb-4" data-aos="fade-up">
                    Dua Hati Menjadi Satu Janji
                </h2>
                <p class="text-slate-400 text-xs sm:text-sm max-w-xl mx-auto mb-16" data-aos="fade-up">
                    Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan syukuran pernikahan putra-putri kami:
                </p>

                <!-- Grid Mempelai -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16 items-center">
                    
                    <!-- Mempelai Pria -->
                    <div class="flex flex-col items-center bg-navy-900/70 border border-gold-500/20 rounded-3xl p-8 backdrop-blur-sm hover:border-gold-500/40 transition duration-300" data-aos="fade-right">
                        <div class="relative w-44 h-44 rounded-full p-1.5 bg-gradient-to-tr from-gold-500 to-gold-300 shadow-2xl mb-6">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80" alt="Dimas Prasetyo" class="w-full h-full object-cover rounded-full border-2 border-navy-950">
                        </div>

                        <h3 class="font-serif text-2xl font-bold text-gold-200 mb-1">
                            Dimas Prasetyo, S.T.
                        </h3>
                        <p class="text-xs text-gold-400/90 font-medium mb-3">Mempelai Pria</p>
                        
                        <p class="text-xs sm:text-sm text-slate-300 font-light leading-relaxed mb-6">
                            Putra pertama dari pasangan<br>
                            <strong class="text-white font-medium">Bpk. Ir. Bambang Soediro</strong><br>
                            &amp; <strong class="text-white font-medium">Ibu Hj. Sri Utami</strong>
                        </p>

                        <a href="https://instagram.com" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white/5 border border-gold-500/30 text-gold-300 hover:text-white hover:bg-gold-500/20 text-xs transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            <span>@dimas.prasetyo</span>
                        </a>
                    </div>

                    <!-- Mempelai Wanita -->
                    <div class="flex flex-col items-center bg-navy-900/70 border border-gold-500/20 rounded-3xl p-8 backdrop-blur-sm hover:border-gold-500/40 transition duration-300" data-aos="fade-left">
                        <div class="relative w-44 h-44 rounded-full p-1.5 bg-gradient-to-tr from-gold-500 to-gold-300 shadow-2xl mb-6">
                            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80" alt="Anisa Rahmawati" class="w-full h-full object-cover rounded-full border-2 border-navy-950">
                        </div>

                        <h3 class="font-serif text-2xl font-bold text-gold-200 mb-1">
                            dr. Anisa Rahmawati
                        </h3>
                        <p class="text-xs text-gold-400/90 font-medium mb-3">Mempelai Wanita</p>
                        
                        <p class="text-xs sm:text-sm text-slate-300 font-light leading-relaxed mb-6">
                            Putri kedua dari pasangan<br>
                            <strong class="text-white font-medium">Bpk. Dr. H. Suryono, Sp.A</strong><br>
                            &amp; <strong class="text-white font-medium">Ibu Hj. Fatimah Zahra</strong>
                        </p>

                        <a href="https://instagram.com" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white/5 border border-gold-500/30 text-gold-300 hover:text-white hover:bg-gold-500/20 text-xs transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            <span>@anisa.rahma</span>
                        </a>
                    </div>

                </div>
            </div>
        </section>

        <!-- 4. SAVE THE DATE & COUNTDOWN TIMER -->
        <section class="py-20 px-6 bg-gradient-to-b from-navy-900 to-navy-950 text-center relative border-y border-gold-900/30">
            <div class="max-w-3xl mx-auto" data-aos="zoom-in">
                <span class="font-cinzel text-xs uppercase tracking-[0.3em] text-gold-400 block mb-3">
                    Save The Date
                </span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-white mb-2">
                    Menghitung Hari Menuju Hari Bahagia
                </h2>
                <p class="text-xs sm:text-sm text-slate-400 mb-10">
                    Insya Allah akan diselenggarakan pada: <strong>Minggu, 15 Desember 2026</strong>
                </p>

                <!-- Countdown Units -->
                <div class="grid grid-cols-4 gap-3 sm:gap-6 max-w-lg mx-auto mb-10">
                    <div class="bg-navy-950/80 border border-gold-500/30 rounded-2xl p-4 shadow-xl backdrop-blur">
                        <div id="cdDays" class="font-serif text-2xl sm:text-4xl font-bold text-gold-300">00</div>
                        <div class="text-[10px] sm:text-xs uppercase tracking-wider text-slate-400 mt-1">Hari</div>
                    </div>
                    <div class="bg-navy-950/80 border border-gold-500/30 rounded-2xl p-4 shadow-xl backdrop-blur">
                        <div id="cdHours" class="font-serif text-2xl sm:text-4xl font-bold text-gold-300">00</div>
                        <div class="text-[10px] sm:text-xs uppercase tracking-wider text-slate-400 mt-1">Jam</div>
                    </div>
                    <div class="bg-navy-950/80 border border-gold-500/30 rounded-2xl p-4 shadow-xl backdrop-blur">
                        <div id="cdMinutes" class="font-serif text-2xl sm:text-4xl font-bold text-gold-300">00</div>
                        <div class="text-[10px] sm:text-xs uppercase tracking-wider text-slate-400 mt-1">Menit</div>
                    </div>
                    <div class="bg-navy-950/80 border border-gold-500/30 rounded-2xl p-4 shadow-xl backdrop-blur">
                        <div id="cdSeconds" class="font-serif text-2xl sm:text-4xl font-bold text-gold-300">00</div>
                        <div class="text-[10px] sm:text-xs uppercase tracking-wider text-slate-400 mt-1">Detik</div>
                    </div>
                </div>

                <!-- Add to Calendar Button -->
                <a href="https://calendar.google.com/calendar/render?action=TEMPLATE&text=The+Wedding+of+Dimas+%26+Anisa&dates=20261215T010000Z/20261215T070000Z&details=Pernikahan+Dimas+%26+Anisa+di+Hotel+Majapahit+Surabaya&location=Hotel+Majapahit+Surabaya" target="_blank" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gold-500/15 border border-gold-400 text-gold-300 hover:bg-gold-500 hover:text-navy-950 font-semibold text-xs tracking-wider uppercase transition duration-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Simpan ke Google Calendar</span>
                </a>
            </div>
        </section>

        <!-- 5. DETAIL ACARA (EVENT RUNDOWN) -->
        <section class="py-24 px-6 bg-navy-950">
            <div class="max-w-5xl mx-auto text-center">
                <span class="font-cinzel text-xs tracking-[0.25em] uppercase text-gold-400 mb-2 block" data-aos="fade-up">
                    Waktu &amp; Lokasi Acara
                </span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-white mb-16" data-aos="fade-up">
                    Rangkaian Acara Pernikahan
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
                    
                    <!-- Card Akad Nikah -->
                    <div class="bg-navy-900 border border-gold-500/30 rounded-3xl p-8 sm:p-10 text-center relative overflow-hidden backdrop-blur flex flex-col justify-between" data-aos="fade-up" data-aos-delay="100">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-gold-500/5 rounded-bl-full pointer-events-none"></div>

                        <div>
                            <span class="inline-block px-4 py-1 rounded-full bg-gold-500/10 border border-gold-500/30 text-gold-400 font-cinzel text-xs tracking-wider uppercase mb-6">
                                Akad Nikah
                            </span>
                            
                            <h3 class="font-serif text-2xl font-bold text-white mb-2">
                                Minggu, 15 Desember 2026
                            </h3>
                            <p class="text-gold-300 font-semibold text-sm mb-6">
                                Pukul 08.00 - 10.00 WIB
                            </p>

                            <hr class="border-gold-500/20 my-6">

                            <h4 class="font-serif text-lg font-bold text-gold-200 mb-1">
                                Masjid Nasional Al-Akbar Surabaya
                            </h4>
                            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed mb-8">
                                Jl. Masjid Agung Timur No. 1, Pagesangan, Kec. Jambangan, Kota Surabaya, Jawa Timur
                            </p>
                        </div>

                        <a href="https://maps.google.com/?q=Masjid+Nasional+Al-Akbar+Surabaya" target="_blank" class="w-full py-3 rounded-xl bg-gold-500 hover:bg-gold-400 text-navy-950 font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 transition shadow-lg shadow-gold-500/20">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Buka Google Maps</span>
                        </a>
                    </div>

                    <!-- Card Resepsi -->
                    <div class="bg-navy-900 border border-gold-500/30 rounded-3xl p-8 sm:p-10 text-center relative overflow-hidden backdrop-blur flex flex-col justify-between" data-aos="fade-up" data-aos-delay="200">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-gold-500/5 rounded-bl-full pointer-events-none"></div>

                        <div>
                            <span class="inline-block px-4 py-1 rounded-full bg-gold-500/10 border border-gold-500/30 text-gold-400 font-cinzel text-xs tracking-wider uppercase mb-6">
                                Resepsi Pernikahan
                            </span>
                            
                            <h3 class="font-serif text-2xl font-bold text-white mb-2">
                                Minggu, 15 Desember 2026
                            </h3>
                            <p class="text-gold-300 font-semibold text-sm mb-6">
                                Pukul 11.00 - 14.00 WIB
                            </p>

                            <hr class="border-gold-500/20 my-6">

                            <h4 class="font-serif text-lg font-bold text-gold-200 mb-1">
                                Grand Ballroom Hotel Majapahit
                            </h4>
                            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed mb-8">
                                Jl. Tunjungan No. 65, Genteng, Kec. Genteng, Kota Surabaya, Jawa Timur
                            </p>
                        </div>

                        <a href="https://maps.google.com/?q=Hotel+Majapahit+Surabaya" target="_blank" class="w-full py-3 rounded-xl bg-gold-500 hover:bg-gold-400 text-navy-950 font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 transition shadow-lg shadow-gold-500/20">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Buka Google Maps</span>
                        </a>
                    </div>

                </div>
            </div>
        </section>

        <!-- 6. LOVE STORY TIMELINE -->
        <section class="py-20 px-6 bg-navy-900 border-t border-gold-900/30 text-center">
            <div class="max-w-3xl mx-auto" data-aos="fade-up">
                <span class="font-cinzel text-xs tracking-[0.25em] uppercase text-gold-400 mb-2 block">
                    Kisah Kasih
                </span>
                <h2 class="font-serif text-3xl font-bold text-white mb-12">
                    Perjalanan Menuju Hari Bahagia
                </h2>

                <div class="space-y-8 text-left relative before:absolute before:inset-0 before:left-1/2 before:-ml-px before:w-0.5 before:bg-gold-500/30 hidden sm:block">
                    <!-- Item 1 -->
                    <div class="relative flex items-center justify-between group">
                        <div class="w-[45%] text-right pr-6">
                            <span class="text-xs font-cinzel text-gold-400 font-bold">Tahun 2020</span>
                            <h4 class="font-serif text-lg font-bold text-white">Pertemuan Pertama</h4>
                            <p class="text-xs text-slate-300 mt-1">Bertemu di kampus saat kegiatan seminar nasional kedokteran dan teknik sipil.</p>
                        </div>
                        <div class="absolute left-1/2 -ml-2.5 w-5 h-5 rounded-full bg-gold-500 border-4 border-navy-900 shadow"></div>
                        <div class="w-[45%] pl-6"></div>
                    </div>

                    <!-- Item 2 -->
                    <div class="relative flex items-center justify-between group">
                        <div class="w-[45%] pr-6"></div>
                        <div class="absolute left-1/2 -ml-2.5 w-5 h-5 rounded-full bg-gold-500 border-4 border-navy-900 shadow"></div>
                        <div class="w-[45%] pl-6">
                            <span class="text-xs font-cinzel text-gold-400 font-bold">Januari 2025</span>
                            <h4 class="font-serif text-lg font-bold text-white">Ikatan Pertunangan</h4>
                            <p class="text-xs text-slate-300 mt-1">Mengikat janji suci lamaran di hadapan kedua keluarga besar dengan penuh kehangatan.</p>
                        </div>
                    </div>

                    <!-- Item 3 -->
                    <div class="relative flex items-center justify-between group">
                        <div class="w-[45%] text-right pr-6">
                            <span class="text-xs font-cinzel text-gold-400 font-bold">Desember 2026</span>
                            <h4 class="font-serif text-lg font-bold text-white">Hari Bahagia Kita</h4>
                            <p class="text-xs text-slate-300 mt-1">Mengikrarkan akad suci pernikahan untuk melangkah bersama menggapai ridho-Nya.</p>
                        </div>
                        <div class="absolute left-1/2 -ml-2.5 w-5 h-5 rounded-full bg-gold-500 border-4 border-navy-900 shadow"></div>
                        <div class="w-[45%] pl-6"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. GALERI PREWEDDING -->
        <section class="py-24 px-6 bg-navy-950">
            <div class="max-w-5xl mx-auto text-center">
                <span class="font-cinzel text-xs tracking-[0.25em] uppercase text-gold-400 mb-2 block" data-aos="fade-up">
                    Momen Indah
                </span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-white mb-12" data-aos="fade-up">
                    Galeri Kenangan Prewedding
                </h2>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-4" data-aos="fade-up">
                    <div class="overflow-hidden rounded-2xl group border border-gold-500/20">
                        <img src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=700&q=80" alt="Prewedding 1" class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                    </div>
                    <div class="overflow-hidden rounded-2xl group border border-gold-500/20">
                        <img src="https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=700&q=80" alt="Prewedding 2" class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                    </div>
                    <div class="overflow-hidden rounded-2xl group border border-gold-500/20">
                        <img src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=700&q=80" alt="Prewedding 3" class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                    </div>
                    <div class="overflow-hidden rounded-2xl group border border-gold-500/20">
                        <img src="https://images.unsplash.com/photo-1522673607200-164d1b6ce486?auto=format&fit=crop&w=700&q=80" alt="Prewedding 4" class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                    </div>
                    <div class="overflow-hidden rounded-2xl group border border-gold-500/20">
                        <img src="https://images.unsplash.com/photo-1606800052052-a08af7148866?auto=format&fit=crop&w=700&q=80" alt="Prewedding 5" class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                    </div>
                    <div class="overflow-hidden rounded-2xl group border border-gold-500/20">
                        <img src="https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?auto=format&fit=crop&w=700&q=80" alt="Prewedding 6" class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                    </div>
                </div>
            </div>
        </section>

        <!-- 8. WEDDING GIFT / AMPLOP DIGITAL -->
        <section class="py-20 px-6 bg-navy-900 border-t border-gold-900/30 text-center">
            <div class="max-w-2xl mx-auto" data-aos="fade-up">
                <span class="font-cinzel text-xs tracking-[0.25em] uppercase text-gold-400 mb-2 block">
                    Tanda Kasih
                </span>
                <h2 class="font-serif text-3xl font-bold text-white mb-4">
                    Amplop Digital &amp; Kado
                </h2>
                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed mb-10">
                    Doa restu Anda merupakan karunia yang sangat berharga bagi kami. Jika hendak memberikan tanda kasih, Anda dapat mengirimkannya melalui rekening berikut:
                </p>

                <!-- ATM Card 1: Bank BCA -->
                <div class="bg-gradient-to-br from-slate-900 via-navy-950 to-slate-900 border border-gold-500/30 rounded-3xl p-6 sm:p-8 max-w-md mx-auto shadow-2xl mb-6 text-left relative overflow-hidden">
                    <div class="flex items-center justify-between mb-8">
                        <span class="font-bold text-xl tracking-wider text-blue-400 font-sans">BCA</span>
                        <span class="text-xs uppercase tracking-wider text-gold-400 font-cinzel">Kartu Digital</span>
                    </div>
                    <div class="text-xs text-slate-400 uppercase tracking-widest mb-1">Nomor Rekening</div>
                    <div class="flex items-center justify-between mb-4">
                        <span id="rekeningBCA" class="font-mono text-xl sm:text-2xl font-bold text-white tracking-widest">
                            8290-1234-56
                        </span>
                        <button onclick="copyToClipboard('8290123456', 'Nomor rekening BCA berhasil disalin!')" class="px-3 py-1.5 rounded-lg bg-gold-500/20 border border-gold-400/40 text-gold-300 hover:bg-gold-500 hover:text-navy-950 text-xs font-semibold transition flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            Salin
                        </button>
                    </div>
                    <div class="text-xs text-slate-300">
                        Atas Nama: <strong class="text-white">Dimas Prasetyo</strong>
                    </div>
                </div>

                <!-- ATM Card 2: Bank Mandiri -->
                <div class="bg-gradient-to-br from-slate-900 via-navy-950 to-slate-900 border border-gold-500/30 rounded-3xl p-6 sm:p-8 max-w-md mx-auto shadow-2xl mb-8 text-left relative overflow-hidden">
                    <div class="flex items-center justify-between mb-8">
                        <span class="font-bold text-xl tracking-wider text-amber-400 font-sans">MANDIRI</span>
                        <span class="text-xs uppercase tracking-wider text-gold-400 font-cinzel">Kartu Digital</span>
                    </div>
                    <div class="text-xs text-slate-400 uppercase tracking-widest mb-1">Nomor Rekening</div>
                    <div class="flex items-center justify-between mb-4">
                        <span id="rekeningMandiri" class="font-mono text-xl sm:text-2xl font-bold text-white tracking-widest">
                            1420-0987-6543
                        </span>
                        <button onclick="copyToClipboard('142009876543', 'Nomor rekening Mandiri berhasil disalin!')" class="px-3 py-1.5 rounded-lg bg-gold-500/20 border border-gold-400/40 text-gold-300 hover:bg-gold-500 hover:text-navy-950 text-xs font-semibold transition flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            Salin
                        </button>
                    </div>
                    <div class="text-xs text-slate-300">
                        Atas Nama: <strong class="text-white">Anisa Rahmawati</strong>
                    </div>
                </div>
            </div>
        </section>

        <!-- 9. RSVP & BUKU DOA UCAPAN (INTERAKTIF) -->
        <section class="py-24 px-6 bg-navy-950">
            <div class="max-w-2xl mx-auto">
                <div class="text-center mb-10" data-aos="fade-up">
                    <span class="font-cinzel text-xs tracking-[0.25em] uppercase text-gold-400 mb-2 block">
                        Kehadiran &amp; Doa Restu
                    </span>
                    <h2 class="font-serif text-3xl font-bold text-white mb-2">
                        Buku Tamu Digital
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-400">
                        Silakan konfirmasi kehadiran dan kirimkan untaian doa untuk kami berdua.
                    </p>
                </div>

                <!-- Form RSVP -->
                <div class="bg-navy-900 border border-gold-500/30 rounded-3xl p-6 sm:p-8 shadow-2xl backdrop-blur mb-10" data-aos="fade-up">
                    <form id="rsvpForm" onsubmit="submitRSVP(event)" class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-gold-300 mb-1">Nama Lengkap</label>
                            <input type="text" id="rsvpName" required placeholder="Tuliskan nama Anda" class="w-full px-4 py-2.5 rounded-xl bg-navy-950 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-gold-400 text-sm">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gold-300 mb-1">Konfirmasi Kehadiran</label>
                                <select id="rsvpStatus" class="w-full px-4 py-2.5 rounded-xl bg-navy-950 border border-slate-700 text-white focus:outline-none focus:border-gold-400 text-sm">
                                    <option value="Hadir">Insya Allah Hadir</option>
                                    <option value="Tidak Hadir">Maaf, Tidak Bisa Hadir</option>
                                    <option value="Masih Ragu">Masih Ragu</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gold-300 mb-1">Jumlah Tamu</label>
                                <select id="rsvpPax" class="w-full px-4 py-2.5 rounded-xl bg-navy-950 border border-slate-700 text-white focus:outline-none focus:border-gold-400 text-sm">
                                    <option value="1">1 Orang</option>
                                    <option value="2">2 Orang</option>
                                    <option value="3">3 Orang</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-gold-300 mb-1">Ucapan &amp; Doa Restu</label>
                            <textarea id="rsvpMessage" rows="3" required placeholder="Tuliskan ucapan selamat dan doa terbaik..." class="w-full px-4 py-2.5 rounded-xl bg-navy-950 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-gold-400 text-sm"></textarea>
                        </div>

                        <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-gold-600 via-gold-500 to-gold-400 text-navy-950 font-bold text-xs uppercase tracking-wider shadow-lg hover:shadow-gold-500/30 active:scale-[0.99] transition">
                            Kirim Konfirmasi &amp; Ucapan
                        </button>
                    </form>
                </div>

                <!-- Feed Ucapan Tamu -->
                <div class="space-y-4" id="wishesList">
                    <div class="bg-navy-900/60 border border-slate-800 rounded-2xl p-4">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="font-bold text-sm text-gold-200">Keluarga Besar Bpk. H. Hendra</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] bg-emerald-500/20 text-emerald-400 font-medium">Hadir (2 Orang)</span>
                        </div>
                        <p class="text-xs text-slate-300">
                            Barakallahu lakuma wa baraka 'alaikuma wa jama'a bainakuma fii khair. Selamat menempuh hidup baru Dimas &amp; Anisa, semoga samawa till jannah!
                        </p>
                        <span class="text-[10px] text-slate-500 block mt-1">2 jam yang lalu</span>
                    </div>

                    <div class="bg-navy-900/60 border border-slate-800 rounded-2xl p-4">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="font-bold text-sm text-gold-200">Sarah &amp; Fajar (Sahabat Kampus)</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] bg-emerald-500/20 text-emerald-400 font-medium">Hadir (1 Orang)</span>
                        </div>
                        <p class="text-xs text-slate-300">
                            Happy wedding Anisa &amp; Dimas! Akhirnya berlabuh di pelaminan juga setelah perjuangan koas dan skripsi. Sakinah mawaddah warahmah ya!
                        </p>
                        <span class="text-[10px] text-slate-500 block mt-1">4 jam yang lalu</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- 10. PENUTUP & KELUARGA BESAR -->
        <footer class="py-16 px-6 bg-navy-950 text-center border-t border-gold-900/30 relative">
            <div class="max-w-xl mx-auto">
                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed font-light mb-6">
                    Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu kepada kedua mempelai.
                </p>

                <p class="text-xs text-gold-400 font-serif italic mb-8">
                    Wassalamu'alaikum Warahmatullahi Wabarakatuh
                </p>

                <div class="font-serif text-2xl font-bold text-white mb-6">
                    Dimas &amp; Anisa
                </div>

                <div class="text-[11px] text-slate-500">
                    Keluarga Besar Bpk. Ir. Bambang Soediro &bull; Keluarga Besar Bpk. Dr. H. Suryono
                </div>
                
                <div class="mt-8 pt-6 border-t border-slate-800/60 text-[10px] text-slate-600">
                    Dibuat dengan penuh cinta melalui Platform Undangan Digital
                </div>
            </div>
        </footer>

    </div>

    <!-- Toast Notification Container -->
    <div id="toastNotification" class="fixed top-6 right-6 z-50 bg-emerald-600 text-white text-xs px-4 py-2.5 rounded-xl shadow-2xl transition-all duration-300 transform translate-y-[-100px] opacity-0 flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <span id="toastMessage">Pesan tersalin!</span>
    </div>

    <!-- Scripts Logic -->
    <script>
        AOS.init({
            duration: 800,
            once: true,
        });

        // 1. OPEN INVITATION TRIGGER
        function openInvitation() {
            const cover = document.getElementById('coverScreen');
            const main = document.getElementById('mainContent');
            const musicBtn = document.getElementById('musicToggleBtn');
            const audio = document.getElementById('weddingMusic');

            // Slide out cover screen
            cover.classList.add('opacity-0', '-translate-y-full', 'pointer-events-none');
            main.classList.remove('opacity-0');
            main.classList.add('opacity-100');
            musicBtn.classList.remove('hidden');

            // Play background music
            audio.play().catch(e => console.log('Autoplay dicegah browser:', e));

            // Refresh AOS animations
            setTimeout(() => {
                AOS.refresh();
            }, 500);
        }

        // 2. TOGGLE AUDIO PLAY/PAUSE
        function toggleAudio() {
            const audio = document.getElementById('weddingMusic');
            const icon = document.getElementById('musicIcon');

            if (audio.paused) {
                audio.play();
                icon.classList.remove('paused-spin');
            } else {
                audio.pause();
                icon.classList.add('paused-spin');
            }
        }

        // 3. LIVE COUNTDOWN TIMER (Target: 15 Desember 2026 08:00 WIB)
        const targetDate = new Date('2026-12-15T08:00:00+07:00').getTime();

        function updateCountdown() {
            const now = new Date().getTime();
            const distance = targetDate - now;

            if (distance < 0) {
                document.getElementById('cdDays').innerText = "00";
                document.getElementById('cdHours').innerText = "00";
                document.getElementById('cdMinutes').innerText = "00";
                document.getElementById('cdSeconds').innerText = "00";
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById('cdDays').innerText = days < 10 ? '0' + days : days;
            document.getElementById('cdHours').innerText = hours < 10 ? '0' + hours : hours;
            document.getElementById('cdMinutes').innerText = minutes < 10 ? '0' + minutes : minutes;
            document.getElementById('cdSeconds').innerText = seconds < 10 ? '0' + seconds : seconds;
        }
        setInterval(updateCountdown, 1000);
        updateCountdown();

        // 4. COPY REKENING CLIPBOARD & TOAST
        function copyToClipboard(text, msg) {
            navigator.clipboard.writeText(text).then(() => {
                showToast(msg);
            }).catch(() => {
                alert('Gagal menyalin text');
            });
        }

        function showToast(msg) {
            const toast = document.getElementById('toastNotification');
            const toastMsg = document.getElementById('toastMessage');
            toastMsg.innerText = msg;
            toast.classList.remove('translate-y-[-100px]', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');

            setTimeout(() => {
                toast.classList.remove('translate-y-0', 'opacity-100');
                toast.classList.add('translate-y-[-100px]', 'opacity-0');
            }, 3000);
        }

        // 5. SUBMIT RSVP FEEDBACK (Client-side interactive)
        function submitRSVP(e) {
            e.preventDefault();
            const name = document.getElementById('rsvpName').value;
            const status = document.getElementById('rsvpStatus').value;
            const pax = document.getElementById('rsvpPax').value;
            const message = document.getElementById('rsvpMessage').value;

            const list = document.getElementById('wishesList');
            const newCard = document.createElement('div');
            newCard.className = "bg-navy-900/60 border border-gold-500/40 rounded-2xl p-4 transition-all duration-300";
            
            const badgeColor = status === 'Hadir' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400';

            newCard.innerHTML = `
                <div class="flex items-center justify-between mb-1.5">
                    <span class="font-bold text-sm text-gold-200">${name}</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] ${badgeColor} font-medium">${status} (${pax} Orang)</span>
                </div>
                <p class="text-xs text-slate-300">${message}</p>
                <span class="text-[10px] text-slate-500 block mt-1">Baru saja</span>
            `;

            list.prepend(newCard);
            document.getElementById('rsvpForm').reset();
            showToast('Konfirmasi & ucapan Anda berhasil dikirim!');
        }
    </script>
</body>
</html>
