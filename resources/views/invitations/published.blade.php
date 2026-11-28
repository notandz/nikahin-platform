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

        /* Animasi Piringan Musik Berputar */
        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .music-spin-active {
            animation: spinSlow 4s linear infinite;
        }

        {!! $css ?? '' !!}
    </style>
</head>
<body>
    {!! $html !!}

    @php
        $musicConfig = $metaData['music'] ?? [];
        $isMusicEnabled = !empty($musicConfig['enabled']);
        $musicUrl = $musicConfig['url'] ?? 'https://assets.mixkit.co/music/preview/mixkit-wedding-waltz-296.mp3';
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
                musicBtn.addEventListener('click', () => toggleAudio());
            }

            // Trigger buka undangan
            const openBtns = document.querySelectorAll('.btn-open-invitation, a[href="#mempelai"]');
            openBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    @if($isMusicEnabled && $isAutoplay)
                        toggleAudio(true);
                    @endif
                });
            });

            @if($isMusicEnabled && $isAutoplay)
                const triggerAutoplayOnce = function () {
                    toggleAudio(true);
                    document.removeEventListener('click', triggerAutoplayOnce);
                    document.removeEventListener('touchstart', triggerAutoplayOnce);
                };
                document.addEventListener('click', triggerAutoplayOnce, { once: true });
                document.addEventListener('touchstart', triggerAutoplayOnce, { once: true });
            @endif

            // 3. Tombol Salin Nomor Rekening (Copy to Clipboard)
            document.querySelectorAll('.btn-copy-rekening').forEach(btn => {
                btn.addEventListener('click', function () {
                    let textToCopy = this.getAttribute('data-copy-text');
                    if (!textToCopy) {
                        const rekEl = this.closest('[data-el-type="card"]')?.querySelector('.rek-number');
                        if (rekEl) textToCopy = rekEl.innerText.replace(/[^0-9]/g, '');
                    }
                    if (textToCopy) {
                        navigator.clipboard.writeText(textToCopy).then(() => {
                            const original = this.innerHTML;
                            this.innerHTML = '✅ Tersalin!';
                            this.style.backgroundColor = '#10b981';
                            this.style.color = '#ffffff';
                            setTimeout(() => {
                                this.innerHTML = original;
                                this.style.backgroundColor = '';
                                this.style.color = '';
                            }, 2000);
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

                    if (diff <= 0) {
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
        });
    </script>
</body>
</html>
