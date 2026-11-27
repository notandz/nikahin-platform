<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visual Editor - {{ $invitation->title }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- grapesjs self-hosted bundle via vite -->
    @vite(['resources/css/editor.css', 'resources/js/editor.js'])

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
    <header class="h-[62px] bg-slate-900 border-b border-slate-800 px-4 flex items-center justify-between shrink-0 z-20">
        <!-- Left: Project Info & Back -->
        <div class="flex items-center gap-3">
            <a href="{{ url('/admin/orders') }}" class="p-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 transition flex items-center gap-1.5 text-xs font-medium" title="Kembali ke Daftar Pesanan">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span class="hidden sm:inline">Pesanan</span>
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
                    Link Tamu: <code class="text-rose-400">/u/{{ $invitation->slug }}</code>
                </div>
            </div>
        </div>

        <!-- Center: Device Switcher & Quick Tools -->
        <div class="flex items-center gap-2">
            <!-- Device Switcher (Mobile First) -->
            <div class="flex items-center bg-slate-800 p-1 rounded-xl border border-slate-700/60 text-xs">
                <button id="btnDeviceMobile" class="device-btn px-3 py-1.5 rounded-lg font-medium text-white bg-slate-700 transition flex items-center gap-1.5" onclick="setDevice('Mobile')" title="Lihat Tampilan Smartphone (95% Tamu Membuka di HP)">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <span>Layar HP</span>
                </button>
                <button id="btnDeviceDesktop" class="device-btn px-3 py-1.5 rounded-lg font-medium text-slate-400 hover:text-white transition flex items-center gap-1.5" onclick="setDevice('Desktop')" title="Lihat Tampilan Komputer / Laptop">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>Komputer</span>
                </button>
            </div>

            <!-- Tombol Aksi Cepat: Galeri, Undo, Redo, Preview -->
            <div class="flex items-center bg-slate-800 p-1 rounded-xl border border-slate-700/60 text-xs">
                <button onclick="openAssetManager()" class="px-2.5 py-1.5 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition flex items-center gap-1.5 font-medium" title="Buka Galeri Foto & Musik">
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span class="hidden md:inline">Galeri Foto</span>
                </button>
                <div class="w-px h-4 bg-slate-700 mx-1"></div>
                <button onclick="editor.runCommand('core:undo')" class="p-1.5 text-slate-400 hover:text-white hover:bg-slate-700 rounded-lg transition" title="Batal (Undo / Ctrl+Z)">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                </button>
                <button onclick="editor.runCommand('core:redo')" class="p-1.5 text-slate-400 hover:text-white hover:bg-slate-700 rounded-lg transition" title="Ulangi (Redo / Ctrl+Y)">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 10h-10a8 8 0 00-8 8v2M21 10l-6 6m6-6l-6-6"/></svg>
                </button>
                <div class="w-px h-4 bg-slate-700 mx-1"></div>
                <button onclick="togglePreview()" id="btnPreview" class="px-2.5 py-1.5 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition flex items-center gap-1.5 font-medium" title="Pratinjau Layar Penuh">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span class="hidden md:inline">Pratinjau</span>
                </button>
            </div>
        </div>

        <!-- Right: Version History & Save Button -->
        <div class="flex items-center gap-3">
            <div class="hidden lg:flex items-center gap-1.5 text-xs text-slate-400">
                <span>Versi:</span>
                <select id="versionSelect" onchange="switchVersion(this.value)" class="bg-slate-800 border border-slate-700 rounded-lg px-2 py-1 text-slate-200 text-xs focus:outline-none focus:ring-1 focus:ring-rose-500">
                    <option value="current">Versi Terakhir</option>
                    @foreach($versions as $ver)
                        <option value="{{ $ver->id }}">V{{ $ver->version_number }} ({{ $ver->created_at->format('d/m H:i') }})</option>
                    @endforeach
                </select>
            </div>

            <button id="btnSaveDraft" onclick="saveDesign()" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs shadow-md transition flex items-center gap-1.5">
                <svg id="saveIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                <span id="saveText">Simpan Perubahan</span>
            </button>
        </div>
    </header>

    <!-- Quick Help & User Guide Banner -->
    <div class="bg-slate-900/90 border-b border-slate-800 px-4 py-1.5 flex items-center justify-between text-[11px] text-slate-300 shrink-0">
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center justify-center w-4 h-4 rounded-full bg-rose-500/20 text-rose-400 font-bold text-[10px]">💡</span>
            <span><strong>Cara Mudah:</strong> Klik 2x pada tulisan untuk langsung mengetik di layar. Klik 2x pada foto untuk mengganti gambar dari galeri.</span>
        </div>
        <div class="text-[11px] text-slate-400 hidden lg:block">
            Tarik (drag) blok dari menu kanan ke layar untuk menambah bagian baru.
        </div>
    </div>

    <!-- Main Workspace (Canvas + Sidebar) -->
    <div class="flex flex-1 overflow-hidden relative">
        <!-- Canvas Area with Figma-Style Breadcrumbs -->
        <div class="flex-1 h-full bg-slate-950 flex flex-col relative overflow-hidden" id="canvas-area">
            <!-- Breadcrumbs Bar (Figma-Style Path Navigator) -->
            <div id="editor-breadcrumbs" class="h-9 bg-slate-900 border-b border-slate-800 px-4 flex items-center gap-2 text-xs text-slate-400 overflow-x-auto shrink-0 select-none">
                <span class="text-slate-500 flex items-center gap-1 font-medium text-[11px] shrink-0">
                    <svg class="w-3.5 h-3.5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>Posisi:</span>
                </span>
                <div id="breadcrumb-items" class="flex items-center gap-1.5 overflow-x-auto">
                    <span class="italic text-slate-500 text-[11px]">Klik elemen di layar atau buka tab Lapisan</span>
                </div>
            </div>
            <!-- Canvas Frame -->
            <div class="flex-1 relative overflow-hidden">
                <div id="gjs-canvas" class="h-full w-full"></div>
            </div>
        </div>

        <!-- Right Sidebar (340px) Figma-Style Navigation -->
        <aside class="w-[340px] bg-slate-900 border-l border-slate-800 flex flex-col h-full shrink-0 z-10">
            <!-- Sidebar Navigation: 3 Tab Figma Style -->
            <div class="grid grid-cols-3 bg-slate-950 border-b border-slate-800 text-xs">
                <button onclick="switchTab('layers')" id="tab-layers" class="tab-btn py-3 font-semibold text-slate-400 hover:text-slate-200 border-b-2 border-transparent flex items-center justify-center gap-1 transition" title="Struktur Lapisan & Hirarki Elemen">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>📂 Lapisan</span>
                </button>
                <button onclick="switchTab('styles')" id="tab-styles" class="tab-btn py-3 font-semibold text-rose-500 border-b-2 border-rose-500 flex items-center justify-center gap-1 transition" title="Gaya, Font, Warna & Tema">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4 5 5 0 013-4.5 5 5 0 011.5-3.5 5 5 0 017 0 5 5 0 011.5 3.5 5 5 0 013 4.5 4 4 0 01-4 4H7z"/></svg>
                    <span>🎨 Desain</span>
                </button>
                <button onclick="switchTab('blocks')" id="tab-blocks" class="tab-btn py-3 font-semibold text-slate-400 hover:text-slate-200 border-b-2 border-transparent flex items-center justify-center gap-1 transition" title="Tambah Bagian Baru">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    <span>🧩 Tambah</span>
                </button>
            </div>

            <!-- Tab Content Panels -->
            <div class="flex-1 overflow-y-auto">
                <!-- Panel 1: Lapisan / Layers (Figma Tree) -->
                <div id="panel-layers" class="tab-panel hidden p-2">
                    <div class="text-[11px] text-slate-400 p-2 mb-2 bg-slate-950/60 rounded-xl border border-slate-800">
                        💡 <strong>Struktur Lapisan:</strong> Klik nama bagian atau kartu di bawah untuk langsung memilihnya di layar.
                    </div>
                </div>

                <!-- Panel 2: Desain & Tema (Inspector) -->
                <div id="panel-styles" class="tab-panel p-2 space-y-3">

                    <!-- PENGATURAN LANGSUNG ELEMEN AKTIF (FIGMA INSPECTOR) -->
                    <div id="activeElementCard" class="bg-slate-950/90 border border-slate-800 rounded-2xl p-3 shadow-sm space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-white flex items-center gap-1.5">
                                <span>⚡</span> Ubah Elemen yang Dipilih
                            </span>
                            <span id="activeElementTag" class="text-[10px] px-2 py-0.5 rounded-full bg-slate-800 text-rose-400 font-medium">Klik elemen di layar</span>
                        </div>

                        <!-- Kontrol Cepat Teks -->
                        <div id="quickTextControls" class="space-y-2 border-t border-slate-800/80 pt-2.5">
                            <div>
                                <label class="block text-[11px] text-slate-400 mb-1">Ganti Huruf (Font):</label>
                                <select id="elFontFamily" onchange="updateSelectedFont(this.value)" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-2.5 py-1.5 text-slate-200 text-xs focus:ring-1 focus:ring-rose-500">
                                    <option value="'Playfair Display', serif">Playfair Display (Anggun Romantis)</option>
                                    <option value="'Plus Jakarta Sans', sans-serif">Plus Jakarta Sans (Modern Bersih)</option>
                                    <option value="'Cinzel', serif">Cinzel (Mewah Kerajaan)</option>
                                    <option value="'Great Vibes', cursive">Great Vibes (Kaligrafi Cantik)</option>
                                    <option value="'Inter', sans-serif">Inter (Simpel Minimalis)</option>
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[11px] text-slate-400 mb-1">Ukuran Huruf:</label>
                                    <select id="elFontSize" onchange="updateSelectedFontSize(this.value)" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-2.5 py-1.5 text-slate-200 text-xs">
                                        <option value="12px">12px (Sangat Kecil)</option>
                                        <option value="14px">14px (Kecil)</option>
                                        <option value="16px">16px (Normal)</option>
                                        <option value="20px">20px (Sedang)</option>
                                        <option value="26px">26px (Sub Judul)</option>
                                        <option value="32px">32px (Judul)</option>
                                        <option value="42px">42px (Nama Pengantin)</option>
                                        <option value="54px">54px (Ekstra Besar)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] text-slate-400 mb-1">Warna Tulisan:</label>
                                    <div class="flex items-center gap-1.5 bg-slate-900 border border-slate-700 rounded-xl px-2.5 py-1">
                                        <input type="color" id="elTextColor" onchange="updateSelectedColor(this.value)" class="w-5 h-5 rounded bg-transparent border-0 cursor-pointer">
                                        <span id="elTextColorHex" class="text-[10px] text-slate-300 font-mono">#ffffff</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-1">
                                <button onclick="toggleSelectedBold()" class="px-3 py-1 bg-slate-900 border border-slate-700 hover:bg-slate-800 rounded-lg text-xs font-bold text-slate-200">
                                    B (Tebal)
                                </button>
                                <div class="flex items-center bg-slate-900 border border-slate-700 rounded-lg p-0.5 text-xs">
                                    <button onclick="updateSelectedTextAlign('left')" class="p-1 hover:bg-slate-800 rounded text-slate-300" title="Rata Kiri">⬅️</button>
                                    <button onclick="updateSelectedTextAlign('center')" class="p-1 hover:bg-slate-800 rounded text-slate-300" title="Rata Tengah">⏺️</button>
                                    <button onclick="updateSelectedTextAlign('right')" class="p-1 hover:bg-slate-800 rounded text-slate-300" title="Rata Kanan">➡️</button>
                                </div>
                            </div>
                        </div>

                        <!-- Kontrol Cepat Foto / Gambar -->
                        <div id="quickImageControls" class="space-y-2 border-t border-slate-800/80 pt-2.5">
                            <button onclick="replaceSelectedImage()" class="w-full py-2.5 px-3 bg-gradient-to-r from-rose-600 to-rose-500 hover:from-rose-500 hover:to-rose-400 text-white rounded-xl text-xs font-bold shadow-md transition flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>Pilih / Ganti Foto dari Galeri</span>
                            </button>
                        </div>

                        <!-- Kontrol Cepat Latar Belakang (BG) & Wadah -->
                        <div id="quickBgControls" class="space-y-2 border-t border-slate-800/80 pt-2.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-300 font-medium">Warna Latar Elemen (BG):</span>
                                <input type="color" id="elBgColor" onchange="updateSelectedBgColor(this.value)" class="w-7 h-7 rounded-lg bg-transparent border-0 cursor-pointer">
                            </div>
                            <button onclick="replaceSelectedBgImage()" class="w-full py-1.5 px-2 bg-slate-900 border border-slate-700 hover:bg-slate-800 text-slate-300 rounded-lg text-xs transition flex items-center justify-center gap-1.5">
                                <span>🖼️ Ganti Gambar Background</span>
                            </button>
                        </div>
                    </div>

                    <!-- WIDGET PRESET TEMA & WARNA 1-KLIK JADI -->
                    <div class="bg-slate-950/80 border border-slate-800 rounded-2xl p-3 shadow-sm">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold text-white flex items-center gap-1.5">
                                <span>🎨</span> Tema Keseluruhan (1-Klik)
                            </span>
                            <span class="text-[10px] px-2 py-0.5 rounded-full bg-rose-500/20 text-rose-400 font-semibold border border-rose-500/30">Cepat</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mb-2.5 leading-relaxed">
                            Ganti warna tema, latar belakang, dan suasana satu undangan sekaligus:
                        </p>
                        
                        <!-- Pilihan 5 Preset Tema Cepat -->
                        <div class="grid grid-cols-2 gap-2 text-xs mb-3">
                            <button onclick="applyPresetTheme('royal_gold')" class="p-2 rounded-xl border border-slate-700 bg-slate-900 hover:border-amber-400 text-left transition flex items-center gap-2 group">
                                <div class="w-4 h-4 rounded-full bg-[#060a17] border border-amber-400 shrink-0 shadow-sm flex items-center justify-center text-[8px]">👑</div>
                                <div>
                                    <div class="font-semibold text-[11px] text-slate-200 group-hover:text-amber-400">Navy Gold</div>
                                    <div class="text-[9px] text-slate-400">Mewah & Klasik</div>
                                </div>
                            </button>

                            <button onclick="applyPresetTheme('rose_gold')" class="p-2 rounded-xl border border-slate-700 bg-slate-900 hover:border-rose-400 text-left transition flex items-center gap-2 group">
                                <div class="w-4 h-4 rounded-full bg-[#1c0f18] border border-rose-400 shrink-0 shadow-sm flex items-center justify-center text-[8px]">🌸</div>
                                <div>
                                    <div class="font-semibold text-[11px] text-slate-200 group-hover:text-rose-400">Rose Gold</div>
                                    <div class="text-[9px] text-slate-400">Romantis Anggun</div>
                                </div>
                            </button>

                            <button onclick="applyPresetTheme('emerald_botanical')" class="p-2 rounded-xl border border-slate-700 bg-slate-900 hover:border-emerald-400 text-left transition flex items-center gap-2 group">
                                <div class="w-4 h-4 rounded-full bg-[#051912] border border-emerald-400 shrink-0 shadow-sm flex items-center justify-center text-[8px]">🌿</div>
                                <div>
                                    <div class="font-semibold text-[11px] text-slate-200 group-hover:text-emerald-400">Emerald Sage</div>
                                    <div class="text-[9px] text-slate-400">Nuansa Alam</div>
                                </div>
                            </button>

                            <button onclick="applyPresetTheme('pure_ivory')" class="p-2 rounded-xl border border-slate-700 bg-slate-900 hover:border-amber-300 text-left transition flex items-center gap-2 group">
                                <div class="w-4 h-4 rounded-full bg-[#fdfbf7] border border-amber-500 shrink-0 shadow-sm flex items-center justify-center text-[8px]">🤍</div>
                                <div>
                                    <div class="font-semibold text-[11px] text-slate-200 group-hover:text-amber-300">Pure Ivory</div>
                                    <div class="text-[9px] text-slate-400">Putih & Cerah</div>
                                </div>
                            </button>

                            <button onclick="applyPresetTheme('majestic_lilac')" class="col-span-2 p-2 rounded-xl border border-slate-700 bg-slate-900 hover:border-purple-400 text-left transition flex items-center gap-2 group">
                                <div class="w-4 h-4 rounded-full bg-[#13091e] border border-purple-400 shrink-0 shadow-sm flex items-center justify-center text-[8px]">💜</div>
                                <div>
                                    <div class="font-semibold text-[11px] text-slate-200 group-hover:text-purple-400">Majestic Lilac</div>
                                    <div class="text-[9px] text-slate-400">Ungu Anggun & Modern</div>
                                </div>
                            </button>
                        </div>

                        <!-- Kustom Warna Cepat -->
                        <div class="border-t border-slate-800/80 pt-2.5 space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-300 font-medium">Warna Aksen / Tombol:</span>
                                <input type="color" id="themeAccentPicker" value="#c59b43" onchange="onCustomAccentChange(this.value)" class="w-7 h-7 rounded-lg bg-transparent border-0 cursor-pointer">
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-300 font-medium">Warna Latar (BG):</span>
                                <input type="color" id="themeBgPicker" value="#060a17" onchange="onCustomBgChange(this.value)" class="w-7 h-7 rounded-lg bg-transparent border-0 cursor-pointer">
                            </div>
                            <div class="pt-1">
                                <span class="block text-slate-300 text-xs font-medium mb-1">Model Huruf Tema:</span>
                                <select id="themeFontPairing" onchange="onCustomFontPairingChange(this.value)" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-2.5 py-1.5 text-slate-200 text-xs focus:ring-1 focus:ring-rose-500">
                                    <option value="royal">👑 Mewah Kerajaan (Cinzel + Playfair)</option>
                                    <option value="modern">✨ Modern Bersih (Plus Jakarta Sans)</option>
                                    <option value="romantic">💖 Romantis Manis (Playfair + Great Vibes)</option>
                                    <option value="minimalist">🌿 Simpel Minimalis (Inter)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- WIDGET PENGATURAN GRAPESJS LANJUTAN -->
                    <div class="border-t border-slate-800 pt-2">
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                            <span>🛠️</span> Pengaturan Detail Elemen
                        </div>
                        <div id="panel-styles-gjs"></div>
                    </div>
                </div>

                <!-- Panel 3: Blok / Bagian Undangan -->
                <div id="panel-blocks" class="tab-panel hidden p-2"></div>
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
        window.switchTab = switchTab;

        // ==========================================
        // THEME PRESETS & 1-CLICK GLOBAL CUSTOMIZER
        // ==========================================
        const THEME_PRESETS = {
            royal_gold: {
                bg: '#060a17',
                cardBg: '#0b1329',
                cardBorder: 'rgba(197, 155, 67, 0.3)',
                accent: '#c59b43',
                accentLight: '#debc78',
                textPrimary: '#ffffff',
                textSecondary: '#cbd5e1',
                textMuted: '#94a3b8',
                fontHeading: "'Playfair Display', serif",
                fontBody: "'Plus Jakarta Sans', sans-serif",
                fontScript: "'Great Vibes', cursive",
                isLight: false
            },
            rose_gold: {
                bg: '#1c0f18',
                cardBg: '#2d1424',
                cardBorder: 'rgba(244, 63, 94, 0.35)',
                accent: '#f43f5e',
                accentLight: '#fb7185',
                textPrimary: '#ffffff',
                textSecondary: '#fce7f3',
                textMuted: '#f472b6',
                fontHeading: "'Playfair Display', serif",
                fontBody: "'Plus Jakarta Sans', sans-serif",
                fontScript: "'Great Vibes', cursive",
                isLight: false
            },
            emerald_botanical: {
                bg: '#051912',
                cardBg: '#0a2c20',
                cardBorder: 'rgba(16, 185, 129, 0.35)',
                accent: '#10b981',
                accentLight: '#6ee7b7',
                textPrimary: '#ffffff',
                textSecondary: '#d1fae5',
                textMuted: '#6ee7b7',
                fontHeading: "'Playfair Display', serif",
                fontBody: "'Plus Jakarta Sans', sans-serif",
                fontScript: "'Great Vibes', cursive",
                isLight: false
            },
            pure_ivory: {
                bg: '#fdfbf7',
                cardBg: '#ffffff',
                cardBorder: 'rgba(0, 0, 0, 0.08)',
                accent: '#b48c36',
                accentLight: '#c59b43',
                textPrimary: '#1e293b',
                textSecondary: '#475569',
                textMuted: '#64748b',
                fontHeading: "'Playfair Display', serif",
                fontBody: "'Plus Jakarta Sans', sans-serif",
                fontScript: "'Great Vibes', cursive",
                isLight: true
            },
            majestic_lilac: {
                bg: '#13091e',
                cardBg: '#211033',
                cardBorder: 'rgba(168, 85, 247, 0.35)',
                accent: '#a855f7',
                accentLight: '#d8b4fe',
                textPrimary: '#ffffff',
                textSecondary: '#f3e8ff',
                textMuted: '#c084fc',
                fontHeading: "'Playfair Display', serif",
                fontBody: "'Plus Jakarta Sans', sans-serif",
                fontScript: "'Great Vibes', cursive",
                isLight: false
            }
        };

        function applyPresetTheme(key) {
            const preset = THEME_PRESETS[key];
            if (!preset) return;
            
            const accentPicker = document.getElementById('themeAccentPicker');
            if (accentPicker) accentPicker.value = preset.accent;
            const bgPicker = document.getElementById('themeBgPicker');
            if (bgPicker) bgPicker.value = preset.bg;

            applyGlobalTheme(preset);
        }

        function onCustomAccentChange(accentColor) {
            applyGlobalTheme({
                accent: accentColor,
                accentLight: accentColor
            });
        }

        function onCustomBgChange(bgColor) {
            const isLight = isColorLight(bgColor);
            applyGlobalTheme({
                bg: bgColor,
                cardBg: isLight ? 'rgba(255, 255, 255, 0.95)' : 'rgba(11, 19, 41, 0.85)',
                cardBorder: isLight ? 'rgba(0,0,0,0.1)' : 'rgba(197, 155, 67, 0.3)',
                textPrimary: isLight ? '#0f172a' : '#ffffff',
                textSecondary: isLight ? '#334155' : '#cbd5e1',
                textMuted: isLight ? '#64748b' : '#94a3b8'
            });
        }

        function onCustomFontPairingChange(pairing) {
            if (pairing === 'royal') {
                applyGlobalTheme({
                    fontHeading: "'Playfair Display', serif",
                    fontBody: "'Plus Jakarta Sans', sans-serif"
                });
            } else if (pairing === 'modern') {
                applyGlobalTheme({
                    fontHeading: "'Plus Jakarta Sans', sans-serif",
                    fontBody: "'Plus Jakarta Sans', sans-serif"
                });
            } else if (pairing === 'romantic') {
                applyGlobalTheme({
                    fontHeading: "'Playfair Display', serif",
                    fontBody: "'Great Vibes', cursive"
                });
            } else if (pairing === 'minimalist') {
                applyGlobalTheme({
                    fontHeading: "'Inter', sans-serif",
                    fontBody: "'Inter', sans-serif"
                });
            }
        }

        function isColorLight(hex) {
            let c = hex.replace('#', '');
            if (c.length === 3) c = c.split('').map(x => x + x).join('');
            const r = parseInt(c.substr(0, 2), 16);
            const g = parseInt(c.substr(2, 2), 16);
            const b = parseInt(c.substr(4, 2), 16);
            const luminance = (0.299 * r + 0.587 * g + 0.114 * b) / 255;
            return luminance > 0.5;
        }

        function applyGlobalTheme(theme) {
            if (!window.editor) return;
            const iframeDoc = window.editor.Canvas.getDocument();
            if (!iframeDoc) return;
            const rootEl = iframeDoc.getElementById('wedding-invitation') || iframeDoc.body;
            if (!rootEl) return;

            // Live DOM update
            if (theme.accent) {
                rootEl.style.setProperty('--theme-accent', theme.accent);
                rootEl.style.setProperty('--theme-accent-light', theme.accentLight || theme.accent);
            }
            if (theme.bg) rootEl.style.setProperty('--theme-bg', theme.bg);
            if (theme.cardBg) rootEl.style.setProperty('--theme-card-bg', theme.cardBg);
            if (theme.cardBorder) rootEl.style.setProperty('--theme-card-border', theme.cardBorder);
            if (theme.textPrimary) rootEl.style.setProperty('--theme-text-primary', theme.textPrimary);
            if (theme.textSecondary) rootEl.style.setProperty('--theme-text-secondary', theme.textSecondary);
            if (theme.textMuted) rootEl.style.setProperty('--theme-text-muted', theme.textMuted);
            if (theme.fontHeading) rootEl.style.setProperty('--theme-font-heading', theme.fontHeading);
            if (theme.fontBody) rootEl.style.setProperty('--theme-font-body', theme.fontBody);
            if (theme.fontScript) rootEl.style.setProperty('--theme-font-script', theme.fontScript);

            // Persist to GrapesJS Component Style Model
            const wrapper = window.editor.getWrapper();
            const rootComponent = wrapper.find('#wedding-invitation')[0] || wrapper;
            if (rootComponent) {
                const curStyle = rootComponent.getStyle() || {};
                const newStyle = Object.assign({}, curStyle);
                if (theme.accent) {
                    newStyle['--theme-accent'] = theme.accent;
                    newStyle['--theme-accent-light'] = theme.accentLight || theme.accent;
                }
                if (theme.bg) newStyle['--theme-bg'] = theme.bg;
                if (theme.cardBg) newStyle['--theme-card-bg'] = theme.cardBg;
                if (theme.cardBorder) newStyle['--theme-card-border'] = theme.cardBorder;
                if (theme.textPrimary) newStyle['--theme-text-primary'] = theme.textPrimary;
                if (theme.textSecondary) newStyle['--theme-text-secondary'] = theme.textSecondary;
                if (theme.textMuted) newStyle['--theme-text-muted'] = theme.textMuted;
                if (theme.fontHeading) newStyle['--theme-font-heading'] = theme.fontHeading;
                if (theme.fontBody) newStyle['--theme-font-body'] = theme.fontBody;
                if (theme.fontScript) newStyle['--theme-font-script'] = theme.fontScript;
                rootComponent.setStyle(newStyle);
            }
        }

        // ==========================================
        // FIGMA-STYLE BREADCRUMBS & ELEMENT CONTROLS
        // ==========================================
        function getFriendlyComponentName(comp) {
            if (!comp) return 'Elemen';
            const customName = comp.get('custom-name');
            if (customName) return customName;
            const tag = (comp.get('tagName') || '').toLowerCase();
            const isImage = comp.is('image') || tag === 'img';
            if (isImage) return '🖼️ Foto';
            if (['h1','h2','h3','h4'].includes(tag)) return '🔤 Judul (' + tag.toUpperCase() + ')';
            if (tag === 'p') return '📝 Paragraf';
            if (tag === 'a' || tag === 'button') return '🔘 Tombol';
            if (tag === 'section') return '📦 Bagian';
            return '📐 Wadah (' + (tag || 'div') + ')';
        }

        function updateBreadcrumbs(model) {
            const container = document.getElementById('breadcrumb-items');
            if (!container) return;
            if (!model) {
                container.innerHTML = '<span class="italic text-slate-500 text-[11px]">Klik elemen di layar atau buka tab Lapisan</span>';
                return;
            }

            const trail = [];
            let curr = model;
            while (curr && curr !== editor.getWrapper()) {
                trail.unshift(curr);
                curr = curr.parent();
            }

            container.innerHTML = '';
            trail.forEach((comp, idx) => {
                const name = getFriendlyComponentName(comp);
                const isLast = idx === trail.length - 1;
                const pill = document.createElement('button');
                pill.className = 'breadcrumb-pill ' + (isLast ? 'active' : '');
                pill.innerText = name;
                pill.title = 'Pilih ' + name;
                pill.onclick = () => {
                    editor.select(comp);
                };
                container.appendChild(pill);

                if (!isLast) {
                    const sep = document.createElement('span');
                    sep.className = 'text-slate-600 text-[10px]';
                    sep.innerText = '>';
                    container.appendChild(sep);
                }
            });
        }
        window.updateBreadcrumbs = updateBreadcrumbs;

        function updateActiveElementControls(model) {
            if (!model) return;
            const tagBadge = document.getElementById('activeElementTag');
            if (tagBadge) {
                tagBadge.innerText = getFriendlyComponentName(model);
            }

            const isImage = model.is('image') || (model.get('tagName') || '').toLowerCase() === 'img';
            const isText = ['h1','h2','h3','h4','h5','h6','p','span','a','b','strong','cite','blockquote'].includes((model.get('tagName') || '').toLowerCase());
            
            const textControls = document.getElementById('quickTextControls');
            const imageControls = document.getElementById('quickImageControls');
            const bgControls = document.getElementById('quickBgControls');

            if (textControls) textControls.style.display = isText ? 'block' : 'none';
            if (imageControls) imageControls.style.display = isImage ? 'block' : 'none';
            if (bgControls) bgControls.style.display = !isImage ? 'block' : 'none';

            // Pre-fill form inputs with active styles
            const styles = model.getStyle() || {};
            const elFontFamily = document.getElementById('elFontFamily');
            if (elFontFamily && styles['font-family']) {
                elFontFamily.value = styles['font-family'];
            }
            const elFontSize = document.getElementById('elFontSize');
            if (elFontSize && styles['font-size']) {
                elFontSize.value = styles['font-size'];
            }
            const elTextColor = document.getElementById('elTextColor');
            const elTextColorHex = document.getElementById('elTextColorHex');
            if (elTextColor && styles['color']) {
                elTextColor.value = styles['color'];
                if (elTextColorHex) elTextColorHex.innerText = styles['color'];
            }
            const elBgColor = document.getElementById('elBgColor');
            if (elBgColor && styles['background-color']) {
                elBgColor.value = styles['background-color'];
            }
        }
        window.updateActiveElementControls = updateActiveElementControls;

        // Direct Style Modifiers (100% Guaranteed Inline Application)
        function updateSelectedFont(fontFamily) {
            const selected = editor.getSelected();
            if (!selected) return;
            selected.addStyle({ 'font-family': fontFamily });
        }
        window.updateSelectedFont = updateSelectedFont;

        function updateSelectedFontSize(fontSize) {
            const selected = editor.getSelected();
            if (!selected) return;
            selected.addStyle({ 'font-size': fontSize });
        }
        window.updateSelectedFontSize = updateSelectedFontSize;

        function updateSelectedColor(color) {
            const selected = editor.getSelected();
            if (!selected) return;
            selected.addStyle({ 'color': color });
            const hexEl = document.getElementById('elTextColorHex');
            if (hexEl) hexEl.innerText = color;
        }
        window.updateSelectedColor = updateSelectedColor;

        function updateSelectedBgColor(bgColor) {
            const selected = editor.getSelected();
            if (!selected) return;
            selected.addStyle({ 'background-color': bgColor });
        }
        window.updateSelectedBgColor = updateSelectedBgColor;

        function updateSelectedTextAlign(align) {
            const selected = editor.getSelected();
            if (!selected) return;
            selected.addStyle({ 'text-align': align });
        }
        window.updateSelectedTextAlign = updateSelectedTextAlign;

        function toggleSelectedBold() {
            const selected = editor.getSelected();
            if (!selected) return;
            const curWeight = (selected.getStyle()['font-weight'] || '400') + '';
            const newWeight = (curWeight === '700' || curWeight === 'bold') ? '400' : '700';
            selected.addStyle({ 'font-weight': newWeight });
        }
        window.toggleSelectedBold = toggleSelectedBold;

        function replaceSelectedImage(targetModel) {
            const target = targetModel || editor.getSelected();
            if (!target) return;
            editor.runCommand('open-assets', {
                target: target,
                types: ['image'],
                accept: 'image/*',
                onSelect(asset) {
                    const src = typeof asset === 'string' ? asset : asset.get('src');
                    if (target.is('image') || (target.get('tagName') || '').toLowerCase() === 'img') {
                        target.set('src', src);
                        target.addAttributes({ src: src });
                    } else {
                        target.addStyle({ 'background-image': `url("${src}")` });
                    }
                    editor.Modal.close();
                }
            });
        }
        window.replaceSelectedImage = replaceSelectedImage;

        function replaceSelectedBgImage() {
            const target = editor.getSelected();
            if (!target) return;
            editor.runCommand('open-assets', {
                target: target,
                types: ['image'],
                accept: 'image/*',
                onSelect(asset) {
                    const src = typeof asset === 'string' ? asset : asset.get('src');
                    target.addStyle({
                        'background-image': `url("${src}")`,
                        'background-size': 'cover',
                        'background-position': 'center'
                    });
                    editor.Modal.close();
                }
            });
        }
        window.replaceSelectedBgImage = replaceSelectedBgImage;

        // Inisialisasi Wedding Visual Editor via Bundle Vite
        let editor = null;
        function startEditor() {
            if (typeof window.initWeddingEditor === 'function') {
                editor = window.initWeddingEditor({
                    container: '#gjs-canvas',
                    saveUrl: saveUrl,
                    uploadUrl: uploadUrl,
                    csrfToken: csrfToken,
                    initialDesignData: initialDesignData,
                    initialAssets: initialAssets,
                    invitationId: {{ $invitation->id }}
                });
                window.editor = editor;
            } else {
                setTimeout(startEditor, 50);
            }
        }
        startEditor();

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
