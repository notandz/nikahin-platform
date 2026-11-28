<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Undangan Digital' }}</title>

    <!-- Google Fonts Lengkap (Selaras dengan Visual Editor) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700;800&family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Great+Vibes&family=Inter:wght@300;400;500;600;700&family=Lora:ital,wght@0,400;0,600;0,700;1,400&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- SoundCloud Widget API untuk audio streaming -->
    <script src="https://w.soundcloud.com/player/api.js"></script>

    <!-- AOS (Animate on Scroll) Library -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }
        html, body {
            margin: 0;
            padding: 0;
            scroll-behavior: smooth;
            overflow-x: hidden;
        }
        img {
            max-width: 100%;
        }

        /* Scroll Lock State sebelum Buka Undangan diklik */
        html.wedding-locked, body.wedding-locked {
            overflow: hidden !important;
            height: 100vh !important;
            touch-action: none;
            -ms-touch-action: none;
        }

        /* Sembunyikan Navigasi Melayang dan Tombol Musik sebelum Buka Undangan */
        body.wedding-locked .wedding-bottom-nav,
        body.wedding-locked #wedding-floating-music {
            opacity: 0 !important;
            pointer-events: none !important;
            transform: translateY(20px) !important;
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        .wedding-bottom-nav,
        #wedding-floating-music {
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        /* Built-in Keyframe Fallback HANYA aktif jika AOS offline / CDN gagal dimuat */
        html.aos-fallback [data-aos="fade-up"]:not(.aos-animate) { opacity: 0; transform: translateY(35px); }
        html.aos-fallback [data-aos="fade-down"]:not(.aos-animate) { opacity: 0; transform: translateY(-35px); }
        html.aos-fallback [data-aos="fade-left"]:not(.aos-animate) { opacity: 0; transform: translateX(35px); }
        html.aos-fallback [data-aos="fade-right"]:not(.aos-animate) { opacity: 0; transform: translateX(-35px); }
        html.aos-fallback [data-aos="zoom-in"]:not(.aos-animate) { opacity: 0; transform: scale(0.88); }
        html.aos-fallback [data-aos="zoom-out"]:not(.aos-animate) { opacity: 0; transform: scale(1.12); }
        html.aos-fallback [data-aos="flip-up"]:not(.aos-animate) { opacity: 0; transform: perspective(800px) rotateX(35deg); }

        html.aos-fallback [data-aos].aos-animate {
            opacity: 1 !important;
            transform: none !important;
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* Animasi Piringan Musik Berputar */
        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .music-spin-active {
            animation: spinSlow 4s linear infinite;
        }

        {!! $css ?? '' !!}

        /* Dynamic Gallery Mobile Responsive Harmonizer (ditempatkan SETELAH compiled CSS agar tidak tertimpa) */
        @media (max-width: 640px) {
            [data-gallery-grid] {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 10px !important;
                max-width: 100% !important;
            }
            [data-gallery-grid] > img {
                grid-column: span 1 !important;
                height: 175px !important;
            }
            [data-gallery-grid][data-gallery-count="1"] {
                grid-template-columns: 1fr !important;
            }
            [data-gallery-grid][data-gallery-count="1"] > img {
                grid-column: span 1 !important;
                height: 280px !important;
            }
            [data-gallery-grid][data-gallery-count="3"] > img:first-child,
            [data-gallery-grid][data-gallery-count="5"] > img:first-child,
            [data-gallery-grid][data-gallery-count="7"] > img:first-child,
            [data-gallery-grid][data-gallery-count="9"] > img:first-child {
                grid-column: span 2 !important;
                height: 230px !important;
            }
        }
    </style>
</head>
<body>
    {!! $html !!}

    @php
        $musicConfig = $metaData['music'] ?? [];
        $isMusicEnabled = !empty($musicConfig['enabled']);
        $musicUrl = !empty($musicConfig['url'])
            ? $musicConfig['url']
            : 'https://assets.mixkit.co/music/preview/mixkit-wedding-waltz-296.mp3';
        $musicPos = ($musicConfig['position'] ?? 'bottom-right') === 'bottom-left' ? 'left: 20px;' : 'right: 20px;';
        $isSoundCloud = str_contains($musicUrl, 'soundcloud.com');
        $isAutoplay = !empty($musicConfig['autoplay']);
    @endphp

    @if($isMusicEnabled)
        <!-- Floating Ambient Music Widget (Global Setting) -->
        <div id="wedding-floating-music" style="position: fixed; {{ $musicPos }} bottom: 85px; z-index: 9999; display: flex; align-items: center; justify-content: center;">
            <button type="button" class="btn-music-toggle" aria-label="Toggle Musik" style="width: 44px; height: 44px; border-radius: 9999px; background-color: #111827; border: 2px solid #debc78; box-shadow: 0 10px 25px rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; color: #debc78; cursor: pointer; font-size: 18px; outline: none; transition: transform 0.2s ease;">
                <span class="music-icon-spin" style="display: inline-block;">🎵</span>
            </button>
            @if($isSoundCloud)
                <iframe id="sc-widget" style="position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none; border: 0;" allow="autoplay" src="https://w.soundcloud.com/player/?url={{ urlencode($musicUrl) }}&auto_play=false&hide_related=true&show_comments=false&show_user=false&show_reposts=false&show_teaser=false&visual=false"></iframe>
            @else
                <audio id="wedding-audio" loop src="{{ $musicUrl }}" preload="auto"></audio>
            @endif
        </div>
    @endif

    <!-- RUNTIME SCRIPTS UNTUK KOMPONEN INTERAKTIF (COUNTDOWN, COPY REKENING, AUDIO, GUEST NAME) -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 0. Cover Gate Scroll Lock & Buka Undangan Handling
            const openBtns = document.querySelectorAll('.btn-open-invitation, .wd-open-btn, [data-action="open-invitation"], [data-gjs-custom-name*="Buka Undangan"], .cover-section a.btn, #sampul a');
            const coverSection = document.querySelector('#sampul, .cover-section, .wd-cover-gate');
            const hasCoverGate = openBtns.length > 0 && Boolean(coverSection);
            let hasUserToggledMusic = false;

            if (hasCoverGate) {
                document.documentElement.classList.add('wedding-locked');
                document.body.classList.add('wedding-locked');
                window.scrollTo(0, 0);
            }

            function openInvitation(triggerBtn) {
                document.documentElement.classList.remove('wedding-locked');
                document.body.classList.remove('wedding-locked');

                // Trigger audio jika autoplay diaktifkan dan user belum manual mematikan musik
                @if($isMusicEnabled && $isAutoplay)
                    if (!hasUserToggledMusic) {
                        toggleAudio(true);
                    }
                @endif

                // Tentukan target scroll dinamis dari href tombol atau data-scroll-to
                let targetSelector = '';
                if (triggerBtn) {
                    targetSelector = triggerBtn.getAttribute('href') || triggerBtn.getAttribute('data-scroll-to') || '';
                }

                let targetSection = null;
                if (targetSelector && targetSelector.startsWith('#') && targetSelector.length > 1) {
                    try {
                        targetSection = document.querySelector(targetSelector);
                    } catch (e) {
                        targetSection = null;
                    }
                }

                // Fallback jika targetSelector tidak ditemukan atau tidak berupa hash
                if (!targetSection) {
                    targetSection = document.getElementById('mempelai') || (coverSection && coverSection.nextElementSibling);
                }

                if (targetSection) {
                    targetSection.scrollIntoView({ behavior: 'smooth' });
                }

                // Hitung ulang offset AOS setelah kunci tinggi 100vh dibuka
                setTimeout(() => {
                    if (window.AOS) {
                        if (typeof window.AOS.refreshHard === 'function') {
                            window.AOS.refreshHard();
                        } else {
                            window.AOS.refresh();
                        }
                    } else {
                        triggerAnimationObserver();
                    }
                }, 60);
            }

            openBtns.forEach(btn => {
                btn.addEventListener('click', function (e) {
                    const href = this.getAttribute('href') || '';
                    if (href.startsWith('#')) {
                        e.preventDefault();
                    }
                    openInvitation(this);
                });
            });

            // 1. Dynamic Guest Name replacement dari ?to=... jika masih ada placeholder
            const urlParams = new URLSearchParams(window.location.search);
            const guest = urlParams.get('to');
            if (guest) {
                document.querySelectorAll('*').forEach(el => {
                    if (el.children.length === 0 && el.textContent.includes('@{{guest_name}}')) {
                        el.textContent = el.textContent.replace(/@{{guest_name}}/g, guest);
                    }
                });
            }

            // 2. Audio Player & Autoplay trigger saat "Buka Undangan" diklik
            const audio = document.getElementById('wedding-audio');
            const scIframe = document.getElementById('sc-widget');
            const musicBtn = document.querySelector('.btn-music-toggle');
            const musicIcon = document.querySelector('.music-icon-spin');

            function getSCWidget() {
                if (scIframe && window.SC && window.SC.Widget) {
                    return window.SC.Widget(scIframe);
                }
                return null;
            }

            function toggleAudio(play) {
                const scWidget = getSCWidget();
                if (scWidget) {
                    if (play === true) {
                        scWidget.play();
                        if (musicIcon) musicIcon.classList.add('music-spin-active');
                    } else if (play === false) {
                        scWidget.pause();
                        if (musicIcon) musicIcon.classList.remove('music-spin-active');
                    } else {
                        scWidget.isPaused(function(isPaused) {
                            if (isPaused) {
                                scWidget.play();
                                if (musicIcon) musicIcon.classList.add('music-spin-active');
                            } else {
                                scWidget.pause();
                                if (musicIcon) musicIcon.classList.remove('music-spin-active');
                            }
                        });
                    }
                    return;
                }

                if (!audio) return;
                if (play === true || (play === undefined && audio.paused)) {
                    audio.play().then(() => {
                        if (musicIcon) musicIcon.classList.add('music-spin-active');
                    }).catch(() => {
                        // Browser autoplay policy
                    });
                } else if (play === false || (play === undefined && !audio.paused)) {
                    audio.pause();
                    if (musicIcon) musicIcon.classList.remove('music-spin-active');
                }
            }

            if (musicBtn) {
                musicBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    hasUserToggledMusic = true;
                    toggleAudio();
                });
            }

            @if($isMusicEnabled && $isAutoplay)
                // Hanya pasang autoplay pada klik dokumen bebas jika TIDAK ada cover gate terkunci
                if (!hasCoverGate) {
                    const triggerAutoplayOnce = function (e) {
                        if (e.target && e.target.closest && e.target.closest('#wedding-floating-music')) {
                            return;
                        }
                        if (!hasUserToggledMusic) {
                            toggleAudio(true);
                        }
                        document.removeEventListener('click', triggerAutoplayOnce);
                        document.removeEventListener('touchstart', triggerAutoplayOnce);
                    };
                    document.addEventListener('click', triggerAutoplayOnce);
                    document.addEventListener('touchstart', triggerAutoplayOnce);
                }
            @endif

            // 3. Tombol Salin Nomor Rekening (Copy to Clipboard + Fallback Non-HTTPS)
            function copyTextFallback(text) {
                if (navigator.clipboard && window.isSecureContext) {
                    return navigator.clipboard.writeText(text);
                }
                return new Promise((resolve, reject) => {
                    try {
                        const ta = document.createElement('textarea');
                        ta.value = text;
                        ta.style.position = 'fixed';
                        ta.style.opacity = '0';
                        document.body.appendChild(ta);
                        ta.focus();
                        ta.select();
                        document.execCommand('copy');
                        ta.remove();
                        resolve();
                    } catch (err) {
                        reject(err);
                    }
                });
            }

            document.querySelectorAll('.btn-copy-rekening').forEach(btn => {
                btn.addEventListener('click', function () {
                    if (this.dataset.copying === '1') return;
                    let textToCopy = this.getAttribute('data-copy-text');
                    if (!textToCopy) {
                        const rekEl = this.closest('[data-el-type="card"]')?.querySelector('.rek-number');
                        if (rekEl) textToCopy = rekEl.innerText.replace(/[^0-9]/g, '');
                    }
                    if (textToCopy) {
                        this.dataset.copying = '1';
                        const original = this.innerHTML;
                        const origBg = this.style.backgroundColor;
                        const origColor = this.style.color;
                        copyTextFallback(textToCopy).then(() => {
                            this.innerHTML = '✅ Tersalin!';
                            this.style.backgroundColor = '#10b981';
                            this.style.color = '#ffffff';
                            setTimeout(() => {
                                this.innerHTML = original;
                                this.style.backgroundColor = origBg;
                                this.style.color = origColor;
                                this.dataset.copying = '0';
                            }, 2000);
                        }).catch(() => {
                            this.dataset.copying = '0';
                        });
                    }
                });
            });

            // 4. Hitung Mundur (Countdown Timer) Real-time
            const countdownEls = document.querySelectorAll('.wedding-countdown');
            countdownEls.forEach(cd => {
                const targetStr = cd.getAttribute('data-target-date') || '2026-12-15T08:00';
                const targetDate = new Date(targetStr).getTime();

                const daysEl = cd.querySelector('.cd-days');
                const hoursEl = cd.querySelector('.cd-hours');
                const minutesEl = cd.querySelector('.cd-minutes');
                const secondsEl = cd.querySelector('.cd-seconds');

                function updateCountdown() {
                    const now = new Date().getTime();
                    const diff = targetDate - now;

                    if (Number.isNaN(targetDate) || diff <= 0) {
                        if (daysEl) daysEl.textContent = '00';
                        if (hoursEl) hoursEl.textContent = '00';
                        if (minutesEl) minutesEl.textContent = '00';
                        if (secondsEl) secondsEl.textContent = '00';
                        return;
                    }

                    const d = Math.floor(diff / (1000 * 60 * 60 * 24));
                    const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                    const s = Math.floor((diff % (1000 * 60)) / 1000);

                    if (daysEl) daysEl.textContent = String(d).padStart(2, '0');
                    if (hoursEl) hoursEl.textContent = String(h).padStart(2, '0');
                    if (minutesEl) minutesEl.textContent = String(m).padStart(2, '0');
                    if (secondsEl) secondsEl.textContent = String(s).padStart(2, '0');
                }

                updateCountdown();
                setInterval(updateCountdown, 1000);
            });

            // 5. Inisialisasi Animasi Scroll (AOS & IntersectionObserver Fallback)
            function triggerAnimationObserver() {
                document.documentElement.classList.add('aos-fallback');
                const animEls = document.querySelectorAll('[data-aos], [data-animate]');
                if (!animEls.length) return;

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('aos-animate');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1 });

                animEls.forEach(el => observer.observe(el));
            }

            if (window.AOS) {
                window.AOS.init({
                    duration: 1000,
                    once: true,
                    offset: 60,
                });
            } else {
                triggerAnimationObserver();
            }
        });
    </script>
</body>
</html>
