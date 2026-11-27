<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visual Editor - {{ $invitation->title }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- GrapesJS Core & Stylesheet -->
    <link rel="stylesheet" href="https://unpkg.com/grapesjs/dist/css/grapes.min.css">
    <script src="https://unpkg.com/grapesjs/dist/grapes.min.js"></script>

    <style>
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        #editor-container {
            height: calc(100vh - 60px);
        }
        /* Custom GrapesJS Theme Enhancements */
        .gjs-cv-canvas {
            background-color: #f1f5f9;
        }
        .gjs-block {
            padding: 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            text-align: center;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
        }
        .gjs-block:hover {
            border-color: #e11d48;
            color: #e11d48;
            transform: translateY(-1px);
        }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 flex flex-col h-screen">

    <!-- Top Navigation Toolbar -->
    <header class="h-[60px] bg-slate-900 border-b border-slate-800 px-4 flex items-center justify-between shrink-0 select-none">
        <!-- Left: Project Info -->
        <div class="flex items-center gap-3">
            <a href="{{ url('/admin/orders') }}" class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 transition" title="Kembali ke Pesanan">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <span class="font-bold text-sm text-white tracking-tight">{{ $invitation->title }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-500/20 text-rose-400 border border-rose-500/30">
                        {{ $order->order_number ?? 'DRAFT' }}
                    </span>
                </div>
                <div class="text-[11px] text-slate-400">
                    Paket: <strong class="text-slate-300">{{ $package->name ?? 'Custom' }}</strong> |
                    Slug: <code class="text-rose-400">/u/{{ $invitation->slug }}</code>
                </div>
            </div>
        </div>

        <!-- Center: Device Switcher -->
        <div class="flex items-center bg-slate-800 p-1 rounded-xl border border-slate-700/60 text-xs">
            <button id="btnDeviceDesktop" class="device-btn px-3 py-1.5 rounded-lg font-medium text-white bg-slate-700 transition flex items-center gap-1.5" onclick="setDevice('Desktop')">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Desktop
            </button>
            <button id="btnDeviceTablet" class="device-btn px-3 py-1.5 rounded-lg font-medium text-slate-400 hover:text-white transition flex items-center gap-1.5" onclick="setDevice('Tablet')">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                Tablet
            </button>
            <button id="btnDeviceMobile" class="device-btn px-3 py-1.5 rounded-lg font-medium text-slate-400 hover:text-white transition flex items-center gap-1.5" onclick="setDevice('Mobile')">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                Mobile
            </button>
        </div>

        <!-- Right: Version History & Save Button -->
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-1.5 text-xs text-slate-400">
                <span>Versi:</span>
                <select id="versionSelect" onchange="switchVersion(this.value)" class="bg-slate-800 border border-slate-700 rounded-lg px-2 py-1 text-slate-200 text-xs focus:outline-none focus:ring-1 focus:ring-rose-500">
                    <option value="current">Versi Aktif Saat Ini</option>
                    @foreach($versions as $ver)
                        <option value="{{ $ver->id }}">V{{ $ver->version_number }} ({{ $ver->created_at->format('d/m H:i') }})</option>
                    @endforeach
                </select>
            </div>

            <button id="btnSaveDraft" onclick="saveDesign()" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-semibold text-xs shadow-md transition flex items-center gap-1.5">
                <svg id="saveIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                <span id="saveText">Simpan Draft</span>
            </button>
        </div>
    </header>

    <!-- Editor Canvas Container -->
    <div id="editor-container" class="w-full">
        <div id="gjs"></div>
    </div>

    <!-- Script GrapesJS Initialization & Custom Blocks -->
    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const saveUrl = "{{ route('admin.editor.save', $invitation) }}";
        const assetUrl = "{{ route('admin.editor.assets', $invitation) }}";
        const uploadUrl = "{{ route('admin.editor.upload', $invitation) }}";

        // Raw initial design data from database
        let initialDesignData = {!! json_encode($invitation->design_data) !!};

        // Inisialisasi GrapesJS
        const editor = grapesjs.init({
            container: '#gjs',
            height: '100%',
            width: 'auto',
            fromElement: false,
            storageManager: false, // Disimpan manual via AJAX ke server Laravel
            canvas: {
                styles: [
                    'https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Great+Vibes&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap',
                    'https://cdn.tailwindcss.com',
                ],
            },
            deviceManager: {
                devices: [
                    { name: 'Desktop', width: '' },
                    { name: 'Tablet', width: '768px', widthMedia: '992px' },
                    { name: 'Mobile', width: '375px', widthMedia: '480px' },
                ]
            },
            assetManager: {
                upload: uploadUrl,
                uploadName: 'files',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                autoAdd: 1,
            },
            blockManager: {
                appendTo: null, // Default sidebar panel
            }
        });

        // Load data awal
        if (initialDesignData) {
            let parsedData = initialDesignData;
            if (typeof initialDesignData === 'string') {
                try {
                    parsedData = JSON.parse(initialDesignData);
                } catch (e) {
                    parsedData = initialDesignData;
                }
            }

            if (typeof parsedData === 'object' && (parsedData.pages || parsedData.components)) {
                editor.loadProjectData(parsedData);
            } else if (typeof parsedData === 'object' && parsedData.html) {
                editor.setComponents(parsedData.html);
                if (parsedData.css) editor.setStyle(parsedData.css);
            } else if (typeof parsedData === 'string' && parsedData.trim().startsWith('<')) {
                editor.setComponents(parsedData);
            }
        }

        // ==========================================
        // REGISTER CUSTOM INVITATION BLOCKS
        // ==========================================
        const bm = editor.BlockManager;

        // 1. Cover Section (Hero)
        bm.add('section-cover', {
            label: '👰 Cover Utama',
            category: 'Bagian Undangan',
            content: `
                <section class="cover-section" style="min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1200&q=80') center/cover; color: #ffffff; padding: 40px 20px;">
                    <div style="font-size: 14px; text-transform: uppercase; letter-spacing: 3px; margin-bottom: 12px;">Walimatul Ursy / The Wedding Of</div>
                    <h1 style="font-size: 42px; font-weight: 700; margin: 0 0 10px 0; font-family: 'Playfair Display', serif;">Dimas &amp; Anisa</h1>
                    <p style="font-size: 16px; margin: 0 0 24px 0; opacity: 0.9;">Minggu, 15 Desember 2026</p>
                    <a href="#mempelai" style="display: inline-block; padding: 12px 28px; background: #e11d48; color: #ffffff; text-decoration: none; border-radius: 9999px; font-weight: 600; font-size: 14px; box-shadow: 0 4px 12px rgba(225,29,72,0.4);">
                        💌 Buka Undangan
                    </a>
                </section>
            `
        });

        // 2. Profil Mempelai (Couple)
        bm.add('section-couple', {
            label: '💑 Profil Mempelai',
            category: 'Bagian Undangan',
            content: `
                <section id="mempelai" style="padding: 60px 20px; background: #ffffff; text-align: center;">
                    <h2 style="font-size: 28px; font-weight: 700; color: #1e293b; margin-bottom: 8px;">Mempelai Yang Berbahagia</h2>
                    <p style="color: #64748b; font-size: 14px; max-width: 600px; margin: 0 auto 40px auto;">Maha Suci Allah yang telah menciptakan makhluk-Nya berpasang-pasangan.</p>
                    
                    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 40px; max-width: 900px; margin: 0 auto;">
                        <div style="flex: 1; min-width: 260px; padding: 20px; border-radius: 16px; background: #fdf4f5;">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80" style="width: 130px; height: 130px; border-radius: 50%; object-fit: cover; margin: 0 auto 16px auto; border: 4px solid #ffffff; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                            <h3 style="font-size: 20px; font-weight: 700; color: #0f172a; margin: 0 0 6px 0;">Dimas Prasetyo, S.T.</h3>
                            <p style="color: #64748b; font-size: 13px; margin: 0;">Putra pertama dari Bapak Bambang &amp; Ibu Sri Utami</p>
                        </div>
                        <div style="flex: 1; min-width: 260px; padding: 20px; border-radius: 16px; background: #fdf4f5;">
                            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=300&q=80" style="width: 130px; height: 130px; border-radius: 50%; object-fit: cover; margin: 0 auto 16px auto; border: 4px solid #ffffff; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                            <h3 style="font-size: 20px; font-weight: 700; color: #0f172a; margin: 0 0 6px 0;">Anisa Rahmawati, S.Ked.</h3>
                            <p style="color: #64748b; font-size: 13px; margin: 0;">Putri kedua dari Bapak Dr. H. Suryono &amp; Ibu Hj. Fatimah</p>
                        </div>
                    </div>
                </section>
            `
        });

        // 3. Rangkaian Acara (Events)
        bm.add('section-events', {
            label: '📅 Rangkaian Acara',
            category: 'Bagian Undangan',
            content: `
                <section style="padding: 60px 20px; background: #f8fafc; text-align: center;">
                    <h2 style="font-size: 28px; font-weight: 700; color: #0f172a; margin-bottom: 30px;">Waktu &amp; Tempat</h2>
                    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 24px; max-width: 800px; margin: 0 auto;">
                        <div style="flex: 1; min-width: 260px; background: #ffffff; padding: 30px 20px; border-radius: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid #e2e8f0;">
                            <h3 style="font-size: 18px; font-weight: 700; color: #e11d48; margin-top: 0;">Akad Nikah</h3>
                            <p style="font-size: 14px; font-weight: 600; color: #334155;">Minggu, 15 Desember 2026</p>
                            <p style="font-size: 13px; color: #64748b;">Pukul 08.00 - 10.00 WIB</p>
                            <hr style="border: none; border-top: 1px dashed #e2e8f0; margin: 16px 0;">
                            <p style="font-size: 13px; color: #475569; margin: 0;"><strong>Masjid Agung Al-Akbar</strong><br>Jl. Masjid Agung Timur No. 1, Surabaya</p>
                        </div>
                        <div style="flex: 1; min-width: 260px; background: #ffffff; padding: 30px 20px; border-radius: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid #e2e8f0;">
                            <h3 style="font-size: 18px; font-weight: 700; color: #e11d48; margin-top: 0;">Resepsi Pernikahan</h3>
                            <p style="font-size: 14px; font-weight: 600; color: #334155;">Minggu, 15 Desember 2026</p>
                            <p style="font-size: 13px; color: #64748b;">Pukul 11.00 - 14.00 WIB</p>
                            <hr style="border: none; border-top: 1px dashed #e2e8f0; margin: 16px 0;">
                            <p style="font-size: 13px; color: #475569; margin: 0;"><strong>Grand Ballroom Hotel Majapahit</strong><br>Jl. Tunjungan No. 65, Surabaya</p>
                        </div>
                    </div>
                </section>
            `
        });

        // 4. Countdown Timer
        bm.add('section-countdown', {
            label: '⏳ Countdown Timer',
            category: 'Bagian Undangan',
            content: `
                <section style="padding: 40px 20px; background: #e11d48; color: #ffffff; text-align: center;">
                    <div style="font-size: 14px; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 16px;">Menghitung Hari Bahagia</div>
                    <div style="display: flex; justify-content: center; gap: 16px; max-width: 400px; margin: 0 auto;">
                        <div style="background: rgba(255,255,255,0.2); padding: 12px; border-radius: 12px; flex: 1;">
                            <div style="font-size: 26px; font-weight: 700;">18</div>
                            <div style="font-size: 11px;">Hari</div>
                        </div>
                        <div style="background: rgba(255,255,255,0.2); padding: 12px; border-radius: 12px; flex: 1;">
                            <div style="font-size: 26px; font-weight: 700;">06</div>
                            <div style="font-size: 11px;">Jam</div>
                        </div>
                        <div style="background: rgba(255,255,255,0.2); padding: 12px; border-radius: 12px; flex: 1;">
                            <div style="font-size: 26px; font-weight: 700;">45</div>
                            <div style="font-size: 11px;">Menit</div>
                        </div>
                    </div>
                </section>
            `
        });

        // 5. Galeri Foto
        bm.add('section-gallery', {
            label: '🖼️ Galeri Foto',
            category: 'Bagian Undangan',
            content: `
                <section style="padding: 60px 20px; background: #ffffff; text-align: center;">
                    <h2 style="font-size: 26px; font-weight: 700; color: #0f172a; margin-bottom: 24px;">Galeri Momen Bahagia</h2>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; max-width: 900px; margin: 0 auto;">
                        <img src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=400&q=80" style="width: 100%; height: 200px; object-fit: cover; border-radius: 12px;">
                        <img src="https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=400&q=80" style="width: 100%; height: 200px; object-fit: cover; border-radius: 12px;">
                        <img src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=400&q=80" style="width: 100%; height: 200px; object-fit: cover; border-radius: 12px;">
                        <img src="https://images.unsplash.com/photo-1522673607200-164d1b6ce486?auto=format&fit=crop&w=400&q=80" style="width: 100%; height: 200px; object-fit: cover; border-radius: 12px;">
                    </div>
                </section>
            `
        });

        // 6. Form RSVP & Buku Tamu
        bm.add('section-rsvp', {
            label: '✍️ Form RSVP & Ucapan',
            category: 'Bagian Undangan',
            content: `
                <section style="padding: 60px 20px; background: #fdf4f5; text-align: center;">
                    <div style="max-width: 500px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 20px; box-shadow: 0 4px 16px rgba(0,0,0,0.05);">
                        <h2 style="font-size: 22px; font-weight: 700; color: #0f172a; margin-top: 0;">Konfirmasi Kehadiran &amp; Doa</h2>
                        <form style="display: flex; flex-direction: column; gap: 14px; text-align: left; margin-top: 20px;">
                            <div>
                                <label style="font-size: 12px; font-weight: 600; color: #475569;">Nama Anda</label>
                                <input type="text" placeholder="Masukkan nama Anda" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 13px; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: 600; color: #475569;">Konfirmasi Kehadiran</label>
                                <select style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 13px; box-sizing: border-box;">
                                    <option>Hadir</option>
                                    <option>Tidak Hadir</option>
                                    <option>Masih Ragu</option>
                                </select>
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: 600; color: #475569;">Doa &amp; Ucapan</label>
                                <textarea rows="3" placeholder="Tuliskan ucapan selamat untuk kedua mempelai..." style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 13px; box-sizing: border-box;"></textarea>
                            </div>
                            <button type="button" style="padding: 12px; background: #e11d48; color: #ffffff; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; margin-top: 8px;">Kirim Ucapan</button>
                        </form>
                    </div>
                </section>
            `
        });

        // ==========================================
        // DEVICE CONTROLS
        // ==========================================
        function setDevice(device) {
            editor.setDevice(device);
            document.querySelectorAll('.device-btn').forEach(btn => {
                btn.classList.remove('bg-slate-700', 'text-white');
                btn.classList.add('text-slate-400');
            });
            const activeBtn = document.getElementById('btnDevice' + device);
            if (activeBtn) {
                activeBtn.classList.add('bg-slate-700', 'text-white');
                activeBtn.classList.remove('text-slate-400');
            }
        }

        // ==========================================
        // SAVE DESIGN HANDLER
        // ==========================================
        async function saveDesign() {
            const btn = document.getElementById('btnSaveDraft');
            const saveText = document.getElementById('saveText');
            saveText.innerText = 'Menyimpan...';
            btn.disabled = true;

            const projectData = editor.getProjectData();
            const compiledHtml = editor.getHtml();
            const compiledCss = editor.getCss();

            try {
                const response = await fetch(saveUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        design_data: projectData,
                        html: compiledHtml,
                        css: compiledCss,
                        summary: 'Simpan dari visual editor ' + new Date().toLocaleTimeString(),
                    })
                });

                const result = await response.json();

                if (result.success) {
                    saveText.innerText = 'Tersimpan (V' + result.version_number + ')';
                    btn.classList.remove('bg-rose-600', 'hover:bg-rose-500');
                    btn.classList.add('bg-emerald-600', 'hover:bg-emerald-500');

                    // Tambahkan opsi versi baru ke dropdown jika belum ada
                    const versionSelect = document.getElementById('versionSelect');
                    const newOption = document.createElement('option');
                    newOption.value = result.version_id;
                    newOption.text = 'V' + result.version_number + ' (' + result.saved_at + ')';
                    versionSelect.appendChild(newOption);

                    setTimeout(() => {
                        saveText.innerText = 'Simpan Draft';
                        btn.classList.remove('bg-emerald-600', 'hover:bg-emerald-500');
                        btn.classList.add('bg-rose-600', 'hover:bg-rose-500');
                        btn.disabled = false;
                    }, 2500);
                } else {
                    alert('Gagal menyimpan: ' + (result.message || 'Error server'));
                    btn.disabled = false;
                    saveText.innerText = 'Simpan Draft';
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan saat menyimpan desain.');
                btn.disabled = false;
                saveText.innerText = 'Simpan Draft';
            }
        }

        // ==========================================
        // SWITCH / RESTORE HISTORICAL VERSION
        // ==========================================
        async function switchVersion(versionId) {
            if (versionId === 'current') return;

            if (!confirm('Apakah Anda ingin memuat versi snapshot ini ke canvas editor?')) {
                return;
            }

            try {
                const res = await fetch(`{{ url('/admin/editor/' . $invitation->id . '/versions') }}/${versionId}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.design_data) {
                    editor.loadProjectData(data.design_data);
                    alert('Berhasil memuat Versi ' + data.version_number);
                }
            } catch (e) {
                console.error(e);
                alert('Gagal memuat versi.');
            }
        }
    </script>
</body>
</html>
