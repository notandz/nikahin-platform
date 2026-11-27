<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visual Editor - {{ $invitation->title }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- GrapesJS Core & Official Stylesheet -->
    <link rel="stylesheet" href="https://unpkg.com/grapesjs/dist/css/grapes.min.css">
    <script src="https://unpkg.com/grapesjs/dist/grapes.min.js"></script>

    <style>
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #0f172a;
        }
        
        /* GrapesJS UI Custom Dark Theme Overrides */
        .gjs-one-bg {
            background-color: #1e293b;
        }
        .gjs-two-color {
            color: #94a3b8;
        }
        .gjs-three-bg {
            background-color: #0f172a;
            color: #f1f5f9;
        }
        .gjs-four-color, .gjs-four-color-h:hover {
            color: #e11d48;
        }
        .gjs-cv-canvas {
            background-color: #020617;
            top: 0;
            width: 100%;
            height: 100%;
        }
        .gjs-block {
            padding: 12px 8px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 600;
            text-align: center;
            border: 1px solid #334155;
            background: #1e293b;
            color: #e2e8f0;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.2);
            transition: all 0.2s ease;
            min-height: 70px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .gjs-block:hover {
            border-color: #e11d48;
            color: #ffffff;
            background: #273549;
            transform: translateY(-2px);
        }
        .gjs-sm-sector .gjs-sm-sector-title {
            background-color: #0f172a;
            border-top: 1px solid #334155;
            padding: 10px 14px;
            font-weight: 700;
            font-size: 11px;
            color: #cbd5e1;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .gjs-sm-field {
            background-color: #0f172a;
            border: 1px solid #334155;
            color: #ffffff;
            border-radius: 6px;
        }
        .gjs-sm-field input, .gjs-sm-field select {
            color: #ffffff;
        }
        .gjs-clm-tags {
            background-color: #0f172a;
            border-radius: 8px;
            padding: 6px;
            margin-bottom: 10px;
        }
        .gjs-am-file-uploader {
            border: 2px dashed #475569;
            background: #0f172a;
            border-radius: 12px;
        }
        .gjs-am-assets-cont {
            background-color: #1e293b;
        }
    </style>
</head>
<body class="text-slate-100 flex flex-col h-screen select-none">

    <!-- Top Navigation Toolbar -->
    <header class="h-[60px] bg-slate-900 border-b border-slate-800 px-4 flex items-center justify-between shrink-0 z-20">
        <!-- Left: Project Info & Back -->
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

        <!-- Center: Device Switcher & Quick Tools -->
        <div class="flex items-center gap-2">
            <!-- Device Switcher -->
            <div class="flex items-center bg-slate-800 p-1 rounded-xl border border-slate-700/60 text-xs">
                <button id="btnDeviceDesktop" class="device-btn px-3 py-1.5 rounded-lg font-medium text-white bg-slate-700 transition flex items-center gap-1.5" onclick="setDevice('Desktop')">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>Desktop</span>
                </button>
                <button id="btnDeviceTablet" class="device-btn px-3 py-1.5 rounded-lg font-medium text-slate-400 hover:text-white transition flex items-center gap-1.5" onclick="setDevice('Tablet')">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <span>Tablet</span>
                </button>
                <button id="btnDeviceMobile" class="device-btn px-3 py-1.5 rounded-lg font-medium text-slate-400 hover:text-white transition flex items-center gap-1.5" onclick="setDevice('Mobile')">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <span>Mobile</span>
                </button>
            </div>

            <!-- Action Buttons: Undo, Redo, Preview, View Code -->
            <div class="flex items-center bg-slate-800 p-1 rounded-xl border border-slate-700/60 text-xs">
                <button onclick="editor.runCommand('core:undo')" class="p-1.5 text-slate-400 hover:text-white hover:bg-slate-700 rounded-lg transition" title="Undo (Ctrl+Z)">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                </button>
                <button onclick="editor.runCommand('core:redo')" class="p-1.5 text-slate-400 hover:text-white hover:bg-slate-700 rounded-lg transition" title="Redo (Ctrl+Y)">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 10h-10a8 8 0 00-8 8v2M21 10l-6 6m6-6l-6-6"/></svg>
                </button>
                <div class="w-px h-4 bg-slate-700 mx-1"></div>
                <button onclick="togglePreview()" id="btnPreview" class="p-1.5 text-slate-400 hover:text-white hover:bg-slate-700 rounded-lg transition" title="Mode Pratinjau (Preview)">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </button>
                <button onclick="openAssetManager()" class="p-1.5 text-slate-400 hover:text-white hover:bg-slate-700 rounded-lg transition" title="Galeri Media / Aset">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </button>
            </div>
        </div>

        <!-- Right: Version History & Save Button -->
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-1.5 text-xs text-slate-400">
                <span>Versi:</span>
                <select id="versionSelect" onchange="switchVersion(this.value)" class="bg-slate-800 border border-slate-700 rounded-lg px-2 py-1 text-slate-200 text-xs focus:outline-none focus:ring-1 focus:ring-rose-500">
                    <option value="current">Versi Aktif</option>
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

    <!-- Main Workspace (Canvas + Sidebar) -->
    <div class="flex flex-1 overflow-hidden relative">
        <!-- Canvas Area -->
        <div class="flex-1 h-full bg-slate-950 relative overflow-hidden" id="canvas-area">
            <div id="gjs-canvas" class="h-full w-full"></div>
        </div>

        <!-- Right Sidebar (320px) -->
        <aside class="w-80 bg-slate-900 border-l border-slate-800 flex flex-col h-full shrink-0 z-10">
            <!-- Sidebar Navigation Tabs -->
            <div class="grid grid-cols-4 bg-slate-950 border-b border-slate-800 text-xs">
                <button onclick="switchTab('blocks')" id="tab-blocks" class="tab-btn py-3 font-semibold text-rose-500 border-b-2 border-rose-500 flex flex-col items-center gap-1 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    <span class="text-[10px]">Blok</span>
                </button>
                <button onclick="switchTab('styles')" id="tab-styles" class="tab-btn py-3 font-semibold text-slate-400 hover:text-slate-200 border-b-2 border-transparent flex flex-col items-center gap-1 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4 5 5 0 013-4.5 5 5 0 011.5-3.5 5 5 0 017 0 5 5 0 011.5 3.5 5 5 0 013 4.5 4 4 0 01-4 4H7z"/></svg>
                    <span class="text-[10px]">Gaya</span>
                </button>
                <button onclick="switchTab('traits')" id="tab-traits" class="tab-btn py-3 font-semibold text-slate-400 hover:text-slate-200 border-b-2 border-transparent flex flex-col items-center gap-1 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span class="text-[10px]">Atribut</span>
                </button>
                <button onclick="switchTab('layers')" id="tab-layers" class="tab-btn py-3 font-semibold text-slate-400 hover:text-slate-200 border-b-2 border-transparent flex flex-col items-center gap-1 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span class="text-[10px]">Layer</span>
                </button>
            </div>

            <!-- Tab Content Panels -->
            <div class="flex-1 overflow-y-auto p-3">
                <div id="panel-blocks" class="tab-panel"></div>
                <div id="panel-styles" class="tab-panel hidden"></div>
                <div id="panel-traits" class="tab-panel hidden"></div>
                <div id="panel-layers" class="tab-panel hidden"></div>
            </div>
        </aside>
    </div>

    <!-- Script GrapesJS Initialization & Integration -->
    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const saveUrl = "{{ route('admin.editor.save', $invitation) }}";
        const assetUrl = "{{ route('admin.editor.assets', $invitation) }}";
        const uploadUrl = "{{ route('admin.editor.upload', $invitation) }}";

        // Preloaded Assets from database
        const initialAssets = {!! json_encode($media->map(fn($m) => ['src' => $m->url, 'name' => $m->original_name, 'type' => $m->file_type])) !!};

        // Raw initial design data from database
        let initialDesignData = {!! json_encode($invitation->design_data) !!};

        // Inisialisasi GrapesJS Core dengan Panel & Style Manager Terintegrasi Penuh
        const editor = grapesjs.init({
            container: '#gjs-canvas',
            height: '100%',
            width: 'auto',
            fromElement: false,
            storageManager: false,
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
            blockManager: {
                appendTo: '#panel-blocks',
            },
            styleManager: {
                appendTo: '#panel-styles',
                sectors: [
                    {
                        name: 'Tipografi & Font',
                        open: true,
                        buildProps: ['font-family', 'font-size', 'font-weight', 'letter-spacing', 'color', 'line-height', 'text-align', 'text-transform'],
                        properties: [
                            {
                                property: 'font-family',
                                type: 'select',
                                defaults: 'Plus Jakarta Sans, sans-serif',
                                options: [
                                    { id: 'Plus Jakarta Sans, sans-serif', label: 'Plus Jakarta Sans (Modern)' },
                                    { id: 'Playfair Display, serif', label: 'Playfair Display (Serif Elegance)' },
                                    { id: 'Cinzel, serif', label: 'Cinzel (Royal Headings)' },
                                    { id: 'Great Vibes, cursive', label: 'Great Vibes (Calligraphy)' },
                                    { id: 'sans-serif', label: 'System Sans' },
                                ]
                            },
                            { property: 'color', type: 'color' },
                        ]
                    },
                    {
                        name: 'Warna & Latar Belakang',
                        open: false,
                        buildProps: ['background-color', 'background', 'background-image', 'background-position', 'background-size'],
                    },
                    {
                        name: 'Dimensi & Jarak (Spacing)',
                        open: false,
                        buildProps: ['width', 'max-width', 'min-width', 'height', 'margin', 'padding'],
                    },
                    {
                        name: 'Border & Sudut (Rounding)',
                        open: false,
                        buildProps: ['border-radius', 'border', 'border-color', 'box-shadow'],
                    },
                    {
                        name: 'Tata Letak (Flexbox & Layout)',
                        open: false,
                        buildProps: ['display', 'flex-direction', 'justify-content', 'align-items', 'gap'],
                    }
                ]
            },
            layerManager: {
                appendTo: '#panel-layers',
            },
            traitManager: {
                appendTo: '#panel-traits',
            },
            assetManager: {
                upload: uploadUrl,
                uploadName: 'files',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                autoAdd: 1,
                assets: initialAssets,
            },
        });

        // Load data awal ke Canvas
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

        // Otomatis beralih ke tab Gaya saat elemen di canvas dipilih
        editor.on('component:selected', () => {
            switchTab('styles');
        });

        // ==========================================
        // REGISTER CUSTOM INVITATION BLOCKS
        // ==========================================
        const bm = editor.BlockManager;

        // 1. Cover Section (Hero)
        bm.add('section-cover', {
            label: '👰 Cover Utama',
            category: 'Bagian Undangan',
            content: `
                <section class="cover-section" style="min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; background: linear-gradient(rgba(6, 10, 23, 0.78), rgba(6, 10, 23, 0.92)), url('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1920&q=80') center/cover; padding: 60px 20px; color: #ffffff;">
                    <div style="width: 60px; height: 60px; border-radius: 50%; border: 1px solid rgba(222, 188, 120, 0.5); display: flex; align-items: center; justify-content: center; margin-bottom: 20px; color: #debc78; font-family: 'Cinzel', serif; font-size: 18px; letter-spacing: 2px;">
                        D &amp; A
                    </div>
                    <p style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; color: #debc78; margin: 0 0 10px 0;">
                        The Wedding Celebration Of
                    </p>
                    <h1 style="font-family: 'Playfair Display', serif; font-size: 48px; font-weight: 700; color: #ffffff; margin: 0 0 10px 0;">
                        Dimas &amp; Anisa
                    </h1>
                    <p style="font-size: 14px; color: #cbd5e1; font-weight: 300; margin: 0 0 30px 0;">
                        Minggu, 15 Desember 2026 &bull; Surabaya, Jawa Timur
                    </p>
                    <a href="#mempelai" style="display: inline-flex; align-items: center; gap: 8px; padding: 14px 36px; border-radius: 9999px; background: linear-gradient(135deg, #c59b43, #debc78); color: #060a17; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; text-decoration: none; box-shadow: 0 4px 20px rgba(197, 155, 67, 0.4);">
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
                <section id="mempelai" style="padding: 80px 20px; background-color: #060a17; text-align: center;">
                    <div style="max-width: 900px; margin: 0 auto;">
                        <p style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: #debc78; margin-bottom: 8px;">Mempelai Yang Berbahagia</p>
                        <h2 style="font-family: 'Playfair Display', serif; font-size: 32px; font-weight: 700; color: #ffffff; margin-bottom: 40px;">Dua Hati Menjadi Satu Janji</h2>
                        
                        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 30px;">
                            <div style="flex: 1; min-width: 280px; background: rgba(11, 19, 41, 0.8); border: 1px solid rgba(197, 155, 67, 0.25); border-radius: 24px; padding: 36px 24px;">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80" alt="Dimas" style="width: 140px; height: 140px; border-radius: 50%; object-fit: cover; margin: 0 auto 18px auto; border: 3px solid #debc78;">
                                <h3 style="font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 700; color: #f3e8cf; margin: 0 0 6px 0;">Dimas Prasetyo, S.T.</h3>
                                <p style="font-size: 12px; color: #debc78; font-weight: 600; margin: 0 0 12px 0;">Mempelai Pria</p>
                                <p style="font-size: 13px; color: #cbd5e1; line-height: 1.6; margin: 0;">Putra dari Bpk. Ir. Bambang Soediro &amp; Ibu Hj. Sri Utami</p>
                            </div>
                            <div style="flex: 1; min-width: 280px; background: rgba(11, 19, 41, 0.8); border: 1px solid rgba(197, 155, 67, 0.25); border-radius: 24px; padding: 36px 24px;">
                                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80" alt="Anisa" style="width: 140px; height: 140px; border-radius: 50%; object-fit: cover; margin: 0 auto 18px auto; border: 3px solid #debc78;">
                                <h3 style="font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 700; color: #f3e8cf; margin: 0 0 6px 0;">dr. Anisa Rahmawati</h3>
                                <p style="font-size: 12px; color: #debc78; font-weight: 600; margin: 0 0 12px 0;">Mempelai Wanita</p>
                                <p style="font-size: 13px; color: #cbd5e1; line-height: 1.6; margin: 0;">Putri dari Bpk. Dr. H. Suryono, Sp.A &amp; Ibu Hj. Fatimah Zahra</p>
                            </div>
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
                <section style="padding: 80px 20px; background-color: #0b1329; text-align: center;">
                    <div style="max-width: 900px; margin: 0 auto;">
                        <h2 style="font-family: 'Playfair Display', serif; font-size: 32px; font-weight: 700; color: #ffffff; margin-bottom: 40px;">Waktu &amp; Lokasi Acara</h2>
                        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 24px;">
                            <div style="flex: 1; min-width: 280px; background: #060a17; border: 1px solid rgba(197, 155, 67, 0.3); border-radius: 20px; padding: 36px 24px;">
                                <h3 style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: #debc78; margin: 0 0 6px 0;">Akad Nikah</h3>
                                <p style="font-size: 13px; color: #ffffff; font-weight: 600; margin: 0 0 16px 0;">Minggu, 15 Desember 2026 &bull; 08.00 - 10.00 WIB</p>
                                <p style="font-size: 13px; color: #cbd5e1; margin: 0;">Masjid Nasional Al-Akbar Surabaya</p>
                            </div>
                            <div style="flex: 1; min-width: 280px; background: #060a17; border: 1px solid rgba(197, 155, 67, 0.3); border-radius: 20px; padding: 36px 24px;">
                                <h3 style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: #debc78; margin: 0 0 6px 0;">Resepsi Pernikahan</h3>
                                <p style="font-size: 13px; color: #ffffff; font-weight: 600; margin: 0 0 16px 0;">Minggu, 15 Desember 2026 &bull; 11.00 - 14.00 WIB</p>
                                <p style="font-size: 13px; color: #cbd5e1; margin: 0;">Grand Ballroom Hotel Majapahit Surabaya</p>
                            </div>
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
                <section style="padding: 50px 20px; background: #0b1329; text-align: center; border-top: 1px solid rgba(197, 155, 67, 0.2); border-bottom: 1px solid rgba(197, 155, 67, 0.2);">
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 700; color: #ffffff; margin-bottom: 20px;">Menghitung Hari Bahagia</h3>
                    <div style="display: flex; justify-content: center; gap: 14px; max-width: 400px; margin: 0 auto;">
                        <div style="background: rgba(197, 155, 67, 0.15); border: 1px solid #debc78; padding: 14px; border-radius: 12px; flex: 1;">
                            <div style="font-size: 24px; font-weight: 700; color: #f3e8cf;">18</div>
                            <div style="font-size: 10px; color: #94a3b8; text-transform: uppercase;">Hari</div>
                        </div>
                        <div style="background: rgba(197, 155, 67, 0.15); border: 1px solid #debc78; padding: 14px; border-radius: 12px; flex: 1;">
                            <div style="font-size: 24px; font-weight: 700; color: #f3e8cf;">06</div>
                            <div style="font-size: 10px; color: #94a3b8; text-transform: uppercase;">Jam</div>
                        </div>
                        <div style="background: rgba(197, 155, 67, 0.15); border: 1px solid #debc78; padding: 14px; border-radius: 12px; flex: 1;">
                            <div style="font-size: 24px; font-weight: 700; color: #f3e8cf;">45</div>
                            <div style="font-size: 10px; color: #94a3b8; text-transform: uppercase;">Menit</div>
                        </div>
                    </div>
                </section>
            `
        });

        // 5. Amplop Digital (Gift)
        bm.add('section-gift', {
            label: '💳 Amplop Digital',
            category: 'Bagian Undangan',
            content: `
                <section style="padding: 60px 20px; background-color: #060a17; text-align: center;">
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 700; color: #ffffff; margin-bottom: 20px;">Amplop Digital</h3>
                    <div style="background: linear-gradient(135deg, #0b1329, #1e293b); border: 1px solid rgba(197, 155, 67, 0.4); border-radius: 20px; padding: 24px; max-width: 400px; margin: 0 auto; text-align: left;">
                        <div style="font-size: 16px; font-weight: 800; color: #60a5fa; margin-bottom: 12px;">BANK BCA</div>
                        <div style="font-size: 11px; color: #94a3b8; text-transform: uppercase;">Nomor Rekening:</div>
                        <div style="font-family: monospace; font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 8px;">8290-1234-56</div>
                        <div style="font-size: 12px; color: #cbd5e1;">Atas Nama: <strong style="color: #ffffff;">Dimas Prasetyo</strong></div>
                    </div>
                </section>
            `
        });

        // ==========================================
        // SIDEBAR TAB SWITCHER
        // ==========================================
        function switchTab(tabId) {
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('text-rose-500', 'border-rose-500');
                btn.classList.add('text-slate-400', 'border-transparent');
            });
            const activeTab = document.getElementById('tab-' + tabId);
            if (activeTab) {
                activeTab.classList.add('text-rose-500', 'border-rose-500');
                activeTab.classList.remove('text-slate-400', 'border-transparent');
            }

            document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
            const activePanel = document.getElementById('panel-' + tabId);
            if (activePanel) {
                activePanel.classList.remove('hidden');
            }
        }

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
        // PREVIEW MODE TOGGLE
        // ==========================================
        let isPreview = false;
        function togglePreview() {
            isPreview = !isPreview;
            const btn = document.getElementById('btnPreview');
            if (isPreview) {
                editor.runCommand('core:preview');
                btn.classList.add('bg-rose-600', 'text-white');
                btn.classList.remove('text-slate-400');
            } else {
                editor.stopCommand('core:preview');
                btn.classList.remove('bg-rose-600', 'text-white');
                btn.classList.add('text-slate-400');
            }
        }

        // Open Asset Manager Dialog
        function openAssetManager() {
            editor.runCommand('open-assets');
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

                    // Tambahkan opsi versi baru ke dropdown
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
                    }, 2000);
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
