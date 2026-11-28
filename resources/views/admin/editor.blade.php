<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visual Editor - {{ $invitation->title }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Tailwind CSS untuk UI Studio -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- SoundCloud Widget API untuk pemutaran musik streaming -->
    <script src="https://w.soundcloud.com/player/api.js"></script>

    <!-- grapesjs self-hosted studio bundle via vite -->
    @vite(['resources/css/editor.css', 'resources/js/editor.js'])
</head>
<body class="bg-slate-950 text-slate-100 flex flex-col h-screen select-none overflow-hidden">

    <!-- ====================================================================== -->
    <!-- TOP BAR (FIGMA STUDIO HEADER)                                          -->
    <!-- ====================================================================== -->
    <header class="h-[56px] bg-slate-900 border-b border-slate-800 px-3.5 flex items-center justify-between shrink-0 z-30">
        <!-- Left: Back & Project Info -->
        <div class="flex items-center gap-2.5 min-w-0">
            <a href="{{ url('/admin/orders') }}" class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition flex items-center gap-1.5 text-xs font-medium shrink-0" title="Kembali ke Daftar Pesanan">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span class="hidden sm:inline">Pesanan</span>
            </a>
            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <span class="font-bold text-sm text-white truncate">{{ $invitation->title }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-500/20 text-rose-400 border border-rose-500/30 shrink-0">
                        {{ $order->order_number ?? 'DRAFT' }}
                    </span>
                </div>
                <div class="text-[11px] text-slate-400 flex items-center gap-2">
                    <span>Paket: <strong class="text-slate-300">{{ $package->name ?? 'Custom' }}</strong></span>
                    <span class="text-slate-600">|</span>
                    <a href="{{ url('/u/' . $invitation->slug) }}" target="_blank" class="text-rose-400 hover:text-rose-300 hover:underline flex items-center gap-1" title="Buka halaman publik di tab baru">
                        <span>/u/{{ $invitation->slug }}</span>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Center: Device Switcher & Undo/Redo/Preview -->
        <div class="flex items-center gap-2">
            <div class="flex items-center bg-slate-950 p-1 rounded-xl border border-slate-800 text-xs">
                <button type="button" id="btnDeviceMobile" onclick="setEditorDevice('Mobile')" class="device-btn px-3 py-1 rounded-lg font-semibold text-white bg-slate-700 transition flex items-center gap-1.5" title="Tampilan HP">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <span>HP</span>
                </button>
                <button type="button" id="btnDeviceDesktop" onclick="setEditorDevice('Desktop')" class="device-btn px-3 py-1 rounded-lg font-semibold text-slate-400 hover:text-white transition flex items-center gap-1.5" title="Tampilan Komputer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>Desktop</span>
                </button>
            </div>

            <div class="flex items-center bg-slate-950 p-1 rounded-xl border border-slate-800 text-xs">
                <button type="button" onclick="window.editor && window.editor.runCommand('core:undo')" class="p-1.5 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition" title="Batal (Ctrl+Z)">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                </button>
                <button type="button" onclick="window.editor && window.editor.runCommand('core:redo')" class="p-1.5 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition" title="Ulangi (Ctrl+Y)">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 10h-10a8 8 0 00-8 8v2M21 10l-6 6m6-6l-6-6"/></svg>
                </button>
                <div class="w-px h-4 bg-slate-800 mx-1"></div>
                <button type="button" id="btnPreview" onclick="toggleEditorPreview()" class="px-2.5 py-1 text-slate-300 hover:text-white hover:bg-slate-800 rounded-lg transition flex items-center gap-1.5 font-medium" title="Pratinjau Layar Penuh">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span class="hidden md:inline">Pratinjau</span>
                </button>
            </div>
        </div>

        <!-- Right: Versions, Music Settings & Save -->
        <div class="flex items-center gap-2.5">
            <button type="button" id="btnOpenMusicModal" onclick="openGlobalMusicModal()" class="px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-amber-300 border border-amber-500/40 text-xs font-semibold flex items-center gap-1.5 transition" title="Pengaturan Musik Latar Global">
                <span>🎵</span>
                <span class="hidden sm:inline">Musik Latar</span>
            </button>

            <select id="versionSelect" onchange="switchEditorVersion(this.value)" class="hidden lg:block bg-slate-950 border border-slate-800 rounded-lg px-2.5 py-1.5 text-slate-200 text-xs focus:outline-none focus:ring-1 focus:ring-rose-500">
                <option value="current">Versi Aktif</option>
                @foreach($versions as $ver)
                    <option value="{{ $ver->id }}">V{{ $ver->version_number }} ({{ $ver->created_at->format('d/m H:i') }})</option>
                @endforeach
            </select>

            <button type="button" id="btnSaveDraft" onclick="saveEditorDesign()" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs shadow-md transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                <span id="saveText">Simpan Perubahan</span>
            </button>
        </div>
    </header>

    <!-- ====================================================================== -->
    <!-- MAIN 3-COLUMN FIGMA STUDIO WORKSPACE                                   -->
    <!-- ====================================================================== -->
    <div class="flex flex-1 overflow-hidden relative">

        <!-- ================================================================== -->
        <!-- COLUMN 1 (LEFT): LAYERS, ADD BLOCKS, MEDIA GALLERY                 -->
        <!-- ================================================================== -->
        <aside id="studio-left-sidebar" class="hidden lg:flex fixed lg:static inset-y-0 left-0 w-[280px] lg:w-[270px] bg-slate-900 border-r border-slate-800 flex-col h-full shrink-0 z-40 lg:z-20 shadow-2xl lg:shadow-none">
            <!-- Mobile Drawer Header -->
            <div class="lg:hidden h-10 px-3 bg-slate-950 border-b border-slate-800 flex items-center justify-between shrink-0">
                <span class="text-xs font-bold text-white">📂 Panel Lapisan &amp; Galeri</span>
                <button type="button" onclick="toggleMobilePanel('left')" class="px-2 py-0.5 rounded bg-slate-800 text-slate-300 hover:text-white text-xs">✕</button>
            </div>
            <!-- Left Sidebar Tabs -->
            <div class="grid grid-cols-3 bg-slate-950 border-b border-slate-800 text-[11px]">
                <button type="button" id="left-tab-layers" onclick="switchLeftTab('layers')" class="left-tab-btn py-2.5 font-semibold text-rose-400 border-b-2 border-rose-500 bg-slate-900/60 flex items-center justify-center gap-1 transition">
                    <span>📂</span><span>Lapisan</span>
                </button>
                <button type="button" id="left-tab-blocks" onclick="switchLeftTab('blocks')" class="left-tab-btn py-2.5 font-semibold text-slate-400 hover:text-slate-200 border-b-2 border-transparent flex items-center justify-center gap-1 transition">
                    <span>🧩</span><span>Tambah</span>
                </button>
                <button type="button" id="left-tab-gallery" onclick="switchLeftTab('gallery')" class="left-tab-btn py-2.5 font-semibold text-slate-400 hover:text-slate-200 border-b-2 border-transparent flex items-center justify-center gap-1 transition">
                    <span>🖼️</span><span>Galeri</span>
                </button>
            </div>

            <!-- Left Panel Content -->
            <div class="flex-1 overflow-y-auto">
                <!-- TAB 1: FIGMA LAYER TREE -->
                <div id="left-panel-layers-wrap" class="left-tab-panel p-2">
                    <div class="px-2 py-1.5 mb-2 rounded-lg bg-slate-950/70 border border-slate-800 text-[10.5px] text-slate-400 leading-relaxed">
                        Klik lapisan di bawah untuk memilih elemen &amp; atur desainnya di panel kanan.
                    </div>
                    <div id="left-panel-layers"></div>
                </div>

                <!-- TAB 2: ADD BLOCKS (DEKORASI, SHAPE, KONTEN, SECTION) -->
                <div id="left-panel-blocks-wrap" class="left-tab-panel hidden p-2.5">
                    <div class="px-2 py-1.5 mb-2 rounded-lg bg-slate-950/70 border border-slate-800 text-[10.5px] text-slate-400">
                        Seret (drag) elemen ke dalam Bagian atau Kartu di layar.
                    </div>
                    <div id="left-panel-blocks"></div>
                </div>

                <!-- TAB 3: MEDIA GALLERY & DIRECT UPLOAD -->
                <div id="left-panel-gallery-wrap" class="left-tab-panel hidden p-2.5 space-y-3">
                    <label class="block w-full py-2.5 px-3 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold text-center cursor-pointer shadow transition">
                        <span>⬆️ Upload Foto / PNG Dekorasi</span>
                        <input id="left-gallery-upload-input" type="file" accept=".jpg,.jpeg,.png,.webp,.mp3" multiple class="hidden">
                    </label>
                    <p class="text-[10.5px] text-slate-400 leading-relaxed">
                        Klik <strong>Foto</strong> untuk ganti gambar, <strong>BG</strong> untuk latar, atau <strong>✨Dekor</strong> untuk tempel PNG melayang.
                    </p>
                    <div id="left-gallery-grid" class="grid grid-cols-2 gap-2"></div>
                </div>
            </div>
        </aside>

        <!-- ================================================================== -->
        <!-- COLUMN 2 (CENTER): BREADCRUMBS + LIVE CANVAS                       -->
        <!-- ================================================================== -->
        <main class="flex-1 h-full bg-slate-950 flex flex-col relative overflow-hidden" id="canvas-area">
            <div id="editor-breadcrumbs" class="h-9 bg-slate-900/95 border-b border-slate-800 px-3.5 flex items-center gap-2 text-xs text-slate-400 overflow-x-auto shrink-0">
                <span class="text-[11px] font-semibold text-slate-500 shrink-0">Posisi:</span>
                <div id="breadcrumb-items" class="flex items-center gap-1.5 overflow-x-auto">
                    <span class="italic text-slate-500 text-[11px]">Klik elemen di layar atau pilih dari panel Lapisan di kiri</span>
                </div>
            </div>

            <div class="flex-1 relative overflow-hidden">
                <div id="gjs-canvas" class="h-full w-full"></div>
            </div>
        </main>

        <!-- ================================================================== -->
        <!-- COLUMN 3 (RIGHT): ROLE-BASED CONTEXTUAL FIGMA INSPECTOR            -->
        <!-- ================================================================== -->
        <aside id="studio-right-sidebar" class="hidden lg:flex fixed lg:static inset-y-0 right-0 w-[300px] lg:w-[310px] bg-slate-900 border-l border-slate-800 flex-col h-full shrink-0 z-40 lg:z-20 shadow-2xl lg:shadow-none">
            <div class="h-10 lg:h-9 px-3.5 bg-slate-950 border-b border-slate-800 flex items-center justify-between shrink-0">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-300">🎨 Pengaturan Elemen</span>
                <div class="flex items-center gap-1.5">
                    <span id="insp-role-badge" class="hidden px-2 py-0.5 rounded-full text-[10px] font-semibold border"></span>
                    <button type="button" onclick="toggleMobilePanel('right')" class="lg:hidden px-2 py-0.5 rounded bg-slate-800 text-slate-300 hover:text-white text-xs">✕</button>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-3">
                <!-- EMPTY STATE -->
                <div id="inspector-empty" class="h-full flex flex-col items-center justify-center text-center px-4 py-12">
                    <div class="w-12 h-12 rounded-2xl bg-slate-800/80 border border-slate-700 flex items-center justify-center text-2xl mb-3">
                        👆
                    </div>
                    <h3 class="text-xs font-bold text-slate-200 mb-1.5">Pilih Elemen untuk Diedit</h3>
                    <p class="text-[11px] text-slate-400 leading-relaxed mb-4">
                        Panel kanan otomatis menyesuaikan pengaturan sesuai jenis elemen yang dipilih:
                    </p>
                    <div class="w-full p-2.5 rounded-xl bg-slate-950/70 border border-slate-800 text-[10.5px] text-slate-400 text-left space-y-1.5">
                        <div>📦 <strong>Bagian / Kartu:</strong> Ganti BG &amp; tambah dekorasi PNG.</div>
                        <div>🔤 <strong>Teks:</strong> Ganti font, ukuran, warna &amp; posisi teks.</div>
                        <div>🖼️ <strong>Foto:</strong> Ganti foto dari galeri / upload.</div>
                        <div>✨ <strong>Dekorasi PNG:</strong> Atur posisi, rotasi, ukuran &amp; lapisan.</div>
                    </div>
                </div>

                <!-- ACTIVE ELEMENT INSPECTOR -->
                <div id="inspector-active" class="hidden space-y-3">

                    <!-- Element Header & Quick Actions -->
                    <div class="p-2.5 rounded-xl bg-slate-950 border border-slate-800">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span id="insp-element-name" class="text-xs font-bold text-white truncate">Elemen</span>
                        </div>
                        <div class="grid grid-cols-3 gap-1.5 text-[11px]">
                            <button type="button" id="insp-btn-parent" class="py-1.5 px-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 font-medium transition flex items-center justify-center gap-1" title="Pilih wadah induknya">
                                <span>⬆️</span><span>Induk</span>
                            </button>
                            <button type="button" id="insp-btn-clone" class="py-1.5 px-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 font-medium transition flex items-center justify-center gap-1" title="Duplikat elemen ini">
                                <span>📋</span><span>Duplikat</span>
                            </button>
                            <button type="button" id="insp-btn-delete" class="py-1.5 px-2 rounded-lg bg-red-950/70 hover:bg-red-600 text-red-300 hover:text-white border border-red-900/60 font-medium transition flex items-center justify-center gap-1" title="Hapus elemen ini">
                                <span>🗑️</span><span>Hapus</span>
                            </button>
                        </div>
                    </div>

                    <!-- SECTION A: CONTAINER TOOLS (ONLY for section & card — NO Typography!) -->
                    <div id="insp-sec-container" class="hidden p-3 rounded-xl bg-fuchsia-950/25 border border-fuchsia-500/30 space-y-2">
                        <div class="text-[11px] font-bold text-fuchsia-300 flex items-center gap-1.5">
                            <span>✨</span> Tambah Dekorasi PNG ke Wadah Ini
                        </div>
                        <p class="text-[10.5px] text-slate-400 leading-relaxed">
                            Wadah induk hanya mengatur latar &amp; dekorasi. Untuk ubah font, klik langsung teks di dalamnya.
                        </p>
                        <div class="grid grid-cols-2 gap-1.5 pt-0.5">
                            <button type="button" id="insp-btn-add-deco-gallery" class="py-2 px-2 rounded-lg bg-fuchsia-600 hover:bg-fuchsia-500 text-white text-[11px] font-bold transition text-center">
                                🖼️ Pilih PNG
                            </button>
                            <label class="py-2 px-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-100 text-[11px] font-bold transition text-center cursor-pointer">
                                ⬆️ Upload PNG
                                <input id="insp-upload-deco-new-input" type="file" accept=".png,.webp,.jpg,.jpeg" class="hidden">
                            </label>
                        </div>
                    </div>

                    <!-- SECTION B: DECORATION PNG CONTROLS (ONLY for decoration) -->
                    <div id="insp-sec-decoration" class="hidden p-3 rounded-xl bg-slate-950 border border-fuchsia-500/30 space-y-3">
                        <div class="text-[11px] font-bold text-fuchsia-300 uppercase tracking-wider">✨ Pengaturan Dekorasi PNG</div>

                        <!-- Checkerboard Preview -->
                        <div class="rounded-xl overflow-hidden border border-slate-800 h-24 flex items-center justify-center p-2" style="background-color: #111827; background-image: linear-gradient(45deg, #1f2937 25%, transparent 25%), linear-gradient(-45deg, #1f2937 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #1f2937 75%), linear-gradient(-45deg, transparent 75%, #1f2937 75%); background-size: 12px 12px; background-position: 0 0, 0 6px, 6px -6px, -6px 0px;">
                            <img id="insp-deco-preview" src="" alt="PNG" class="max-h-full max-w-full object-contain">
                        </div>

                        <div class="grid grid-cols-2 gap-1.5">
                            <button type="button" id="insp-deco-btn-pick" class="py-1.5 px-2 rounded-lg bg-fuchsia-600 hover:bg-fuchsia-500 text-white text-[11px] font-bold transition">
                                🖼️ Ganti PNG
                            </button>
                            <label class="py-1.5 px-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-[11px] font-bold transition text-center cursor-pointer">
                                ⬆️ Upload PNG
                                <input id="insp-deco-upload-input" type="file" accept=".png,.webp,.jpg,.jpeg" class="hidden">
                            </label>
                        </div>

                        <!-- 9-Point Quick Position Presets -->
                        <div>
                            <label class="block text-[10.5px] text-slate-400 mb-1.5">Posisi Cepat (9 Titik):</label>
                            <div class="grid grid-cols-3 gap-1 bg-slate-900 p-1.5 rounded-lg border border-slate-800 text-[11px]">
                                <button type="button" data-deco-preset="0,0" class="py-1 rounded hover:bg-fuchsia-600 text-slate-300 hover:text-white transition" title="Pojok Kiri Atas">↖</button>
                                <button type="button" data-deco-preset="35,0" class="py-1 rounded hover:bg-fuchsia-600 text-slate-300 hover:text-white transition" title="Tengah Atas">↑</button>
                                <button type="button" data-deco-preset="68,0" class="py-1 rounded hover:bg-fuchsia-600 text-slate-300 hover:text-white transition" title="Pojok Kanan Atas">↗</button>
                                <button type="button" data-deco-preset="0,40" class="py-1 rounded hover:bg-fuchsia-600 text-slate-300 hover:text-white transition" title="Kiri Tengah">←</button>
                                <button type="button" data-deco-preset="35,40" class="py-1 rounded hover:bg-fuchsia-600 text-slate-300 hover:text-white transition" title="Tengah">●</button>
                                <button type="button" data-deco-preset="68,40" class="py-1 rounded hover:bg-fuchsia-600 text-slate-300 hover:text-white transition" title="Kanan Tengah">→</button>
                                <button type="button" data-deco-preset="0,78" class="py-1 rounded hover:bg-fuchsia-600 text-slate-300 hover:text-white transition" title="Pojok Kiri Bawah">↙</button>
                                <button type="button" data-deco-preset="35,78" class="py-1 rounded hover:bg-fuchsia-600 text-slate-300 hover:text-white transition" title="Tengah Bawah">↓</button>
                                <button type="button" data-deco-preset="68,78" class="py-1 rounded hover:bg-fuchsia-600 text-slate-300 hover:text-white transition" title="Pojok Kanan Bawah">↘</button>
                            </div>
                        </div>

                        <!-- Sliders: X, Y, Width, Rotate, Opacity -->
                        <div class="space-y-2">
                            <div>
                                <div class="flex justify-between text-[10.5px] text-slate-400 mb-0.5">
                                    <span>Geser Kiri / Kanan (X):</span>
                                    <span id="insp-deco-x-val" class="font-mono text-slate-200">0%</span>
                                </div>
                                <input id="insp-deco-x" type="range" min="-20" max="95" value="0" class="figma-range w-full">
                            </div>
                            <div>
                                <div class="flex justify-between text-[10.5px] text-slate-400 mb-0.5">
                                    <span>Geser Atas / Bawah (Y):</span>
                                    <span id="insp-deco-y-val" class="font-mono text-slate-200">0%</span>
                                </div>
                                <input id="insp-deco-y" type="range" min="-20" max="95" value="0" class="figma-range w-full">
                            </div>
                            <div>
                                <div class="flex justify-between text-[10.5px] text-slate-400 mb-0.5">
                                    <span>Ukuran Lebar:</span>
                                    <span id="insp-deco-width-val" class="font-mono text-slate-200">120px</span>
                                </div>
                                <input id="insp-deco-width" type="range" min="30" max="420" value="120" class="figma-range w-full">
                            </div>
                            <div>
                                <div class="flex justify-between text-[10.5px] text-slate-400 mb-0.5">
                                    <span>Putar (Rotasi):</span>
                                    <span id="insp-deco-rotate-val" class="font-mono text-slate-200">0°</span>
                                </div>
                                <input id="insp-deco-rotate" type="range" min="-180" max="180" value="0" class="figma-range w-full">
                            </div>
                            <div>
                                <div class="flex justify-between text-[10.5px] text-slate-400 mb-0.5">
                                    <span>Transparansi (Opacity):</span>
                                    <span id="insp-deco-opacity-val" class="font-mono text-slate-200">90%</span>
                                </div>
                                <input id="insp-deco-opacity" type="range" min="10" max="100" value="90" class="figma-range w-full">
                            </div>
                        </div>

                        <!-- Flip & Layering Z-Index -->
                        <div class="grid grid-cols-2 gap-1.5 pt-1 border-t border-slate-800">
                            <button type="button" id="insp-deco-flip-x" class="py-1.5 rounded-lg bg-slate-900 border border-slate-700 hover:border-fuchsia-500 text-[10.5px] text-slate-200">⇄ Balik Kiri/Kanan</button>
                            <button type="button" id="insp-deco-flip-y" class="py-1.5 rounded-lg bg-slate-900 border border-slate-700 hover:border-fuchsia-500 text-[10.5px] text-slate-200">⇅ Balik Atas/Bawah</button>
                        </div>
                        <div>
                            <label class="block text-[10.5px] text-slate-400 mb-1">Urutan Lapisan (Layer):</label>
                            <div class="grid grid-cols-2 gap-1.5">
                                <button type="button" id="insp-deco-z-back" class="py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-[10.5px] font-semibold text-slate-300 transition">⬇️ Belakang Teks</button>
                                <button type="button" id="insp-deco-z-front" class="py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-[10.5px] font-semibold text-slate-300 transition">⬆️ Depan Teks</button>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION C: IMAGE CONTROLS (ONLY for image) -->
                    <div id="insp-sec-image" class="hidden p-3 rounded-xl bg-slate-950 border border-slate-800 space-y-2.5">
                        <div class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">🖼️ Pengaturan Foto</div>

                        <div class="rounded-xl overflow-hidden border border-slate-800 bg-slate-900 h-32 flex items-center justify-center">
                            <img id="insp-img-preview" src="" alt="Preview" class="w-full h-full object-cover">
                        </div>

                        <div class="grid grid-cols-2 gap-1.5">
                            <button type="button" id="insp-btn-pick-img" class="py-2 px-2 rounded-lg bg-rose-600 hover:bg-rose-500 text-white text-[11px] font-bold transition text-center">
                                🖼️ Pilih Galeri
                            </button>
                            <label class="py-2 px-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-[11px] font-bold transition text-center cursor-pointer">
                                ⬆️ Upload Baru
                                <input id="insp-upload-img-input" type="file" accept=".jpg,.jpeg,.png,.webp" class="hidden">
                            </label>
                        </div>

                        <div>
                            <label class="block text-[10.5px] text-slate-400 mb-1">URL Gambar:</label>
                            <input id="insp-img-url" type="text" placeholder="https://..." class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-[11px] text-slate-200 focus:outline-none focus:border-rose-500">
                        </div>

                        <div class="grid grid-cols-3 gap-1.5">
                            <div>
                                <label class="block text-[10px] text-slate-400 mb-1">Lebar Bingkai:</label>
                                <input id="insp-img-width" type="text" placeholder="130px / 100%" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs text-slate-200">
                            </div>
                            <div>
                                <label class="block text-[10px] text-slate-400 mb-1">Tinggi Bingkai:</label>
                                <input id="insp-img-height" type="number" min="20" max="1200" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs text-slate-200">
                            </div>
                            <div>
                                <label class="block text-[10px] text-slate-400 mb-1">Potongan:</label>
                                <select id="insp-img-fit" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs text-slate-200">
                                    <option value="cover">Penuh (Cover)</option>
                                    <option value="contain">Utuh (Contain)</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-1.5 pt-1">
                            <button type="button" id="insp-btn-img-circle" class="py-1.5 rounded-lg bg-slate-900 border border-slate-700 hover:border-rose-500 text-[10.5px] text-slate-300">⭕ Bentuk Bulat</button>
                            <button type="button" id="insp-btn-img-rounded" class="py-1.5 rounded-lg bg-slate-900 border border-slate-700 hover:border-rose-500 text-[10.5px] text-slate-300">▢ Persegi Penuh</button>
                        </div>

                        <!-- FOKUS & POSISI GESER FOTO (Anti-Kepala Terpotong!) -->
                        <div class="pt-2 border-t border-slate-800/80 space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="block text-[10.5px] font-bold text-rose-300">🎯 Fokus &amp; Geser Foto:</label>
                                <span class="text-[9.5px] text-slate-400">Anti Wajah Terpotong</span>
                            </div>

                            <!-- 3x3 Focal Presets -->
                            <div class="flex items-center gap-2">
                                <div class="grid grid-cols-3 gap-1 bg-slate-900 p-1.5 rounded-lg border border-slate-800 w-28 shrink-0">
                                    <button type="button" data-focal-pos="0% 0%" title="Kiri Atas" class="h-6 rounded bg-slate-800 hover:bg-rose-600 hover:text-white text-[10px] text-slate-300 flex items-center justify-center transition">↖️</button>
                                    <button type="button" data-focal-pos="50% 10%" title="👤 Fokus Wajah / Atas" class="h-6 rounded bg-rose-950/60 border border-rose-500/40 text-rose-300 hover:bg-rose-600 hover:text-white text-[10px] flex items-center justify-center font-bold transition">👤</button>
                                    <button type="button" data-focal-pos="100% 0%" title="Kanan Atas" class="h-6 rounded bg-slate-800 hover:bg-rose-600 hover:text-white text-[10px] text-slate-300 flex items-center justify-center transition">↗️</button>
                                    <button type="button" data-focal-pos="10% 50%" title="Kiri Tengah" class="h-6 rounded bg-slate-800 hover:bg-rose-600 hover:text-white text-[10px] text-slate-300 flex items-center justify-center transition">⬅️</button>
                                    <button type="button" data-focal-pos="50% 50%" title="🎯 Posisi Tengah" class="h-6 rounded bg-slate-800 hover:bg-rose-600 hover:text-white text-[10px] text-slate-300 flex items-center justify-center transition">🎯</button>
                                    <button type="button" data-focal-pos="90% 50%" title="Kanan Tengah" class="h-6 rounded bg-slate-800 hover:bg-rose-600 hover:text-white text-[10px] text-slate-300 flex items-center justify-center transition">➡️</button>
                                    <button type="button" data-focal-pos="0% 100%" title="Kiri Bawah" class="h-6 rounded bg-slate-800 hover:bg-rose-600 hover:text-white text-[10px] text-slate-300 flex items-center justify-center transition">↙️</button>
                                    <button type="button" data-focal-pos="50% 90%" title="Bawah / Kaki" class="h-6 rounded bg-slate-800 hover:bg-rose-600 hover:text-white text-[10px] text-slate-300 flex items-center justify-center transition">⬇️</button>
                                    <button type="button" data-focal-pos="100% 100%" title="Kanan Bawah" class="h-6 rounded bg-slate-800 hover:bg-rose-600 hover:text-white text-[10px] text-slate-300 flex items-center justify-center transition">↘️</button>
                                </div>
                                <div class="text-[10px] text-slate-400 leading-tight space-y-1">
                                    <p><span class="text-rose-400 font-semibold">Tip Wajah:</span> Klik <strong class="text-rose-300">👤 (Atas)</strong> untuk menaikkan foto agar kepala/wajah orang tua &amp; mempelai terlihat utuh.</p>
                                </div>
                            </div>

                            <!-- Vertical Pan Slider (Y: Atas - Bawah) -->
                            <div class="space-y-1">
                                <div class="flex items-center justify-between text-[10px]">
                                    <span class="text-slate-400">Geser Vertikal (Y - Atas/Bawah):</span>
                                    <span id="insp-img-pos-y-val" class="font-mono text-rose-300">50%</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-[9px] text-slate-500">Atas</span>
                                    <input id="insp-img-pos-y" type="range" min="0" max="100" value="50" class="flex-1 accent-rose-500 cursor-pointer">
                                    <span class="text-[9px] text-slate-500">Bawah</span>
                                </div>
                            </div>

                            <!-- Horizontal Pan Slider (X: Kiri - Kanan) -->
                            <div class="space-y-1">
                                <div class="flex items-center justify-between text-[10px]">
                                    <span class="text-slate-400">Geser Horizontal (X - Kiri/Kanan):</span>
                                    <span id="insp-img-pos-x-val" class="font-mono text-rose-300">50%</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-[9px] text-slate-500">Kiri</span>
                                    <input id="insp-img-pos-x" type="range" min="0" max="100" value="50" class="flex-1 accent-rose-500 cursor-pointer">
                                    <span class="text-[9px] text-slate-500">Kanan</span>
                                </div>
                            </div>

                            <!-- Scale / Zoom Slider (HANYA Zoom Konten di Dalam Bingkai!) -->
                            <div class="space-y-1">
                                <div class="flex items-center justify-between text-[10px]">
                                    <span class="text-rose-300 font-semibold">Zoom Foto di Dalam Bingkai:</span>
                                    <span id="insp-img-zoom-val" class="font-mono text-rose-300">100%</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-[9px] text-slate-500">100%</span>
                                    <input id="insp-img-zoom" type="range" min="100" max="220" value="100" class="flex-1 accent-rose-500 cursor-pointer">
                                    <span class="text-[9px] text-slate-500">220%</span>
                                </div>
                                <div class="text-[9.5px] text-slate-400 leading-tight">
                                    *Hanya memperbesar foto di dalam frame. Ukuran &amp; border bingkai tetap rapi dan tidak membesar.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION D: SHAPE CONTROLS (ONLY for shape) -->
                    <div id="insp-sec-shape" class="hidden p-3 rounded-xl bg-slate-950 border border-violet-500/30 space-y-2.5">
                        <div class="text-[11px] font-bold text-violet-300 uppercase tracking-wider">🔷 Pengaturan Bentuk (Shape)</div>

                        <div>
                            <label class="block text-[10.5px] text-slate-400 mb-1">Warna Bentuk:</label>
                            <div class="flex items-center gap-2 bg-slate-900 border border-slate-700 rounded-lg px-2 py-1">
                                <input id="insp-shape-color" type="color" value="#debc78" class="w-6 h-6 rounded bg-transparent border-0 cursor-pointer shrink-0">
                                <input id="insp-shape-color-hex" type="text" value="#debc78" class="flex-1 bg-transparent text-xs font-mono text-slate-200 focus:outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[10.5px] text-slate-400 mb-1">Lebar (px / %):</label>
                                <input id="insp-shape-width" type="text" placeholder="80px / 100%" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs text-slate-200">
                            </div>
                            <div>
                                <label class="block text-[10.5px] text-slate-400 mb-1">Tinggi (px):</label>
                                <input id="insp-shape-height" type="number" min="1" max="300" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs text-slate-200">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10.5px] text-slate-400 mb-1">Lengkungan Sudut:</label>
                            <input id="insp-shape-radius" type="range" min="0" max="100" value="0" class="figma-range w-full">
                        </div>

                        <div>
                            <div class="flex justify-between text-[10.5px] text-slate-400 mb-0.5">
                                <span>Transparansi:</span>
                                <span id="insp-shape-opacity-val" class="font-mono text-slate-200">100%</span>
                            </div>
                            <input id="insp-shape-opacity" type="range" min="10" max="100" value="100" class="figma-range w-full">
                        </div>
                    </div>

                    <!-- SECTION E: LINK & SCROLL TARGET CONTROLS (ONLY for button) -->
                    <div id="insp-sec-link" class="hidden p-3 rounded-xl bg-slate-950 border border-slate-800 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">🔗 Tautan &amp; Tujuan Scroll</span>
                            <span id="insp-link-badge-open" class="hidden text-[10px] text-rose-400 bg-rose-500/10 px-1.5 py-0.5 rounded font-semibold border border-rose-500/20">💌 Buka Undangan</span>
                        </div>

                        <!-- Special guidance for Buka Undangan button -->
                        <div id="insp-open-guidance" class="hidden p-2.5 rounded-lg bg-rose-950/40 border border-rose-500/30 text-[11px] text-rose-200 space-y-1">
                            <div class="font-bold flex items-center gap-1 text-rose-300">
                                <span>🎯</span><span>Target Scroll Setelah Buka Undangan</span>
                            </div>
                            <p class="text-[10px] text-slate-300 leading-relaxed">
                                Setelah tamu mengklik tombol ini, kunci scroll akan terbuka, musik berputar, dan layar otomatis bergeser (*smooth scroll*) ke bagian yang Anda pilih di bawah:
                            </p>
                        </div>

                        <!-- Quick Section Target Dropdown -->
                        <div>
                            <label class="block text-[10.5px] text-slate-400 mb-1">Scroll ke Bagian / Halaman:</label>
                            <select id="insp-link-section-select" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-100 focus:outline-none focus:border-rose-500">
                                <option value="">— Pilih Bagian Tujuan —</option>
                                <option value="#mempelai">💑 Profil Mempelai (#mempelai)</option>
                                <option value="#acara">🗓️ Rangkaian Acara (#acara)</option>
                                <option value="#salam">📖 Salam &amp; Ayat Suci (#salam)</option>
                                <option value="#galeri">📷 Galeri Foto (#galeri)</option>
                                <option value="#cerita">💖 Kisah Cinta (#cerita)</option>
                                <option value="#amplop">💳 Kado &amp; Rekening (#amplop)</option>
                                <option value="#rsvp">📝 Konfirmasi RSVP (#rsvp)</option>
                                <option value="custom">🌐 Tautan Kustom / Link Luar...</option>
                            </select>
                        </div>

                        <!-- Manual URL input -->
                        <div id="insp-link-manual-wrapper">
                            <label class="block text-[10.5px] text-slate-400 mb-1">URL / Link Lengkap:</label>
                            <input id="insp-link-href" type="text" placeholder="#mempelai atau https://maps.google.com/..." class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 focus:outline-none focus:border-rose-500">
                        </div>
                    </div>

                    <!-- SECTION E2: DYNAMIC COUNTDOWN CONTROLS -->
                    <div id="insp-sec-countdown" class="hidden p-3 rounded-xl bg-slate-950 border border-amber-500/30 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-amber-300 uppercase tracking-wider">⏰ Waktu Acara (Countdown)</span>
                            <span class="text-[10px] text-amber-400/80 bg-amber-500/10 px-1.5 py-0.5 rounded">Otomatis</span>
                        </div>
                        <div>
                            <label class="block text-[10.5px] text-slate-400 mb-1">Target Tanggal &amp; Waktu:</label>
                            <input id="insp-countdown-target" type="datetime-local" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-100 focus:outline-none focus:border-amber-400">
                        </div>
                        <div class="flex items-center gap-1.5 pt-1">
                            <span class="text-[10px] text-slate-400">Cepat:</span>
                            <button type="button" class="btn-cd-preset px-2 py-0.5 rounded bg-slate-800 hover:bg-slate-700 text-slate-300 text-[10px] font-semibold" data-days="30">+30 Hari</button>
                            <button type="button" class="btn-cd-preset px-2 py-0.5 rounded bg-slate-800 hover:bg-slate-700 text-slate-300 text-[10px] font-semibold" data-days="90">+90 Hari</button>
                            <button type="button" class="btn-cd-preset px-2 py-0.5 rounded bg-slate-800 hover:bg-slate-700 text-slate-300 text-[10px] font-semibold" data-days="180">+6 Bulan</button>
                        </div>
                        <p class="text-[10px] text-slate-400 leading-relaxed">
                            💡 Waktu hitung mundur di undangan otomatis menghitung detik, menit, jam, &amp; hari menuju tanggal ini secara real-time.
                        </p>
                    </div>

                    <!-- SECTION E3: DYNAMIC BANK & E-WALLET REKENING CONTROLS -->
                    <div id="insp-sec-bank" class="hidden p-3 rounded-xl bg-slate-950 border border-blue-500/30 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-blue-300 uppercase tracking-wider">🏦 Amplop &amp; Rekening Bank</span>
                            <span class="text-[10px] text-blue-400/80 bg-blue-500/10 px-1.5 py-0.5 rounded">Salin Norek</span>
                        </div>
                        <div>
                            <label class="block text-[10.5px] text-slate-400 mb-1">Nama Bank / Dompet Digital:</label>
                            <input id="insp-bank-name" type="text" placeholder="Contoh: BANK BCA / MANDIRI / DANA" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-100 focus:outline-none focus:border-blue-400">
                        </div>
                        <div>
                            <label class="block text-[10.5px] text-slate-400 mb-1">Nomor Rekening / Akun:</label>
                            <input id="insp-bank-number" type="text" placeholder="Contoh: 8290-1234-56" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-100 font-mono focus:outline-none focus:border-blue-400">
                        </div>
                        <div>
                            <label class="block text-[10.5px] text-slate-400 mb-1">Atas Nama Pemilik:</label>
                            <input id="insp-bank-holder" type="text" placeholder="Contoh: Dimas Prasetyo" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-100 focus:outline-none focus:border-blue-400">
                        </div>
                        <button type="button" id="insp-btn-apply-bank" class="w-full py-1.5 px-3 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold transition">
                            Terapkan ke Kartu Bank
                        </button>
                    </div>

                    <!-- SECTION E4: DYNAMIC VIDEO EMBED CONTROLS -->
                    <div id="insp-sec-video" class="hidden p-3 rounded-xl bg-slate-950 border border-rose-500/30 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-rose-300 uppercase tracking-wider">🎬 Video Player / YouTube</span>
                            <span class="text-[10px] text-rose-400/80 bg-rose-500/10 px-1.5 py-0.5 rounded">Embed 16:9</span>
                        </div>
                        <div>
                            <label class="block text-[10.5px] text-slate-400 mb-1">URL Video YouTube / Embed:</label>
                            <input id="insp-video-url" type="text" placeholder="https://www.youtube.com/watch?v=..." class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-100 focus:outline-none focus:border-rose-400">
                        </div>
                        <button type="button" id="insp-btn-apply-video" class="w-full py-1.5 px-3 rounded-lg bg-rose-600 hover:bg-rose-500 text-white text-xs font-semibold transition">
                            Perbarui Video
                        </button>
                    </div>

                    <!-- SECTION E5: DYNAMIC GALLERY CONTROLS (1-10 Photos, Harmonious Layout) -->
                    <div id="insp-sec-gallery" class="hidden p-3 rounded-xl bg-slate-950 border border-amber-500/30 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-amber-300 uppercase tracking-wider">📷 Galeri Foto (1-10 Foto)</span>
                            <span id="insp-gallery-count-badge" class="text-[10px] text-amber-300 bg-amber-500/10 px-2 py-0.5 rounded font-mono font-bold border border-amber-500/20">4 Foto</span>
                        </div>

                        <div class="p-2.5 rounded-lg bg-amber-950/30 border border-amber-500/20 text-[10.5px] text-amber-200/90 leading-relaxed">
                            Pilih jumlah foto yang ingin ditampilkan. Tata letak akan <strong>disusun otomatis secara harmonis dan seimbang</strong> tanpa ada foto yang janggal/ganjal.
                        </div>

                        <!-- Foto Count Selector Slider & Buttons -->
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-[10.5px]">
                                <span class="text-slate-300 font-semibold">Jumlah Foto:</span>
                                <span id="insp-gallery-count-val" class="text-xs font-bold text-amber-400 font-mono">4 Foto</span>
                            </div>
                            <input id="insp-gallery-count-slider" type="range" min="1" max="10" value="4" class="w-full accent-amber-500 cursor-pointer">
                            
                            <div class="grid grid-cols-5 gap-1 pt-1">
                                <button type="button" data-gallery-set-count="1" class="py-1 rounded bg-slate-900 border border-slate-700 hover:border-amber-500 text-[10px] font-mono text-slate-300 hover:text-white transition">1</button>
                                <button type="button" data-gallery-set-count="2" class="py-1 rounded bg-slate-900 border border-slate-700 hover:border-amber-500 text-[10px] font-mono text-slate-300 hover:text-white transition">2</button>
                                <button type="button" data-gallery-set-count="3" class="py-1 rounded bg-slate-900 border border-slate-700 hover:border-amber-500 text-[10px] font-mono text-slate-300 hover:text-white transition">3</button>
                                <button type="button" data-gallery-set-count="4" class="py-1 rounded bg-slate-900 border border-slate-700 hover:border-amber-500 text-[10px] font-mono text-slate-300 hover:text-white transition">4</button>
                                <button type="button" data-gallery-set-count="5" class="py-1 rounded bg-slate-900 border border-slate-700 hover:border-amber-500 text-[10px] font-mono text-slate-300 hover:text-white transition">5</button>
                                <button type="button" data-gallery-set-count="6" class="py-1 rounded bg-slate-900 border border-slate-700 hover:border-amber-500 text-[10px] font-mono text-slate-300 hover:text-white transition">6</button>
                                <button type="button" data-gallery-set-count="7" class="py-1 rounded bg-slate-900 border border-slate-700 hover:border-amber-500 text-[10px] font-mono text-slate-300 hover:text-white transition">7</button>
                                <button type="button" data-gallery-set-count="8" class="py-1 rounded bg-slate-900 border border-slate-700 hover:border-amber-500 text-[10px] font-mono text-slate-300 hover:text-white transition">8</button>
                                <button type="button" data-gallery-set-count="9" class="py-1 rounded bg-slate-900 border border-slate-700 hover:border-amber-500 text-[10px] font-mono text-slate-300 hover:text-white transition">9</button>
                                <button type="button" data-gallery-set-count="10" class="py-1 rounded bg-slate-900 border border-slate-700 hover:border-amber-500 text-[10px] font-mono text-slate-300 hover:text-white transition">10</button>
                            </div>
                        </div>

                        <!-- Quick Slots List (Placeholders) -->
                        <div class="space-y-1.5 pt-2 border-t border-slate-800">
                            <label class="block text-[10.5px] text-slate-400">Daftar Slot Foto (Klik untuk ganti):</label>
                            <div id="insp-gallery-slots-list" class="grid grid-cols-2 gap-1.5 max-h-48 overflow-y-auto pr-1">
                                <!-- Dynamically populated via JS -->
                            </div>
                        </div>
                    </div>

                    <!-- SECTION F: TYPOGRAPHY (ONLY for text & button — NEVER shown on parent containers!) -->
                    <div id="insp-sec-typography" class="hidden p-3 rounded-xl bg-slate-950 border border-slate-800 space-y-2.5">
                        <div class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">🔤 Tipografi &amp; Tulisan</div>

                        <div>
                            <label class="block text-[10.5px] text-slate-400 mb-1">Model Huruf (Font):</label>
                            <select id="insp-font-family" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-100 focus:outline-none focus:border-rose-500">
                                <option value="">— Ikuti Bawaan —</option>
                                <option value="'Playfair Display', serif">Playfair Display (Romantis Serif)</option>
                                <option value="'Cinzel', serif">Cinzel (Mewah Kerajaan)</option>
                                <option value="'Great Vibes', cursive">Great Vibes (Kaligrafi Indah)</option>
                                <option value="'Cormorant Garamond', serif">Cormorant Garamond (Klasik Elegan)</option>
                                <option value="'Lora', serif">Lora (Serif Hangat)</option>
                                <option value="'Plus Jakarta Sans', sans-serif">Plus Jakarta Sans (Modern Bersih)</option>
                                <option value="'Poppins', sans-serif">Poppins (Bulat Modern)</option>
                                <option value="'Inter', sans-serif">Inter (Simpel Minimalis)</option>
                            </select>
                        </div>

                        <div>
                            <div class="flex items-center justify-between text-[10.5px] text-slate-400 mb-1">
                                <span>Ukuran Huruf (px):</span>
                                <input id="insp-font-size-num" type="number" min="8" max="120" class="w-14 bg-slate-900 border border-slate-700 rounded px-1.5 py-0.5 text-right text-xs text-white">
                            </div>
                            <input id="insp-font-size-slider" type="range" min="10" max="72" value="16" class="figma-range w-full">
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[10.5px] text-slate-400 mb-1">Ketebalan:</label>
                                <select id="insp-font-weight" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs text-slate-200">
                                    <option value="300">Tipis</option>
                                    <option value="400">Normal</option>
                                    <option value="500">Sedang</option>
                                    <option value="600">Semi Tebal</option>
                                    <option value="700">Tebal</option>
                                    <option value="800">Ekstra Tebal</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10.5px] text-slate-400 mb-1">Jarak Baris:</label>
                                <select id="insp-line-height" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs text-slate-200">
                                    <option value="">Bawaan</option>
                                    <option value="1.1">Rapat (1.1)</option>
                                    <option value="1.3">Cukup (1.3)</option>
                                    <option value="1.5">Normal (1.5)</option>
                                    <option value="1.8">Longgar (1.8)</option>
                                    <option value="2">Sangat Longgar (2)</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10.5px] text-slate-400 mb-1">Warna Tulisan:</label>
                            <div class="flex items-center gap-2 bg-slate-900 border border-slate-700 rounded-lg px-2 py-1">
                                <input id="insp-text-color" type="color" value="#ffffff" class="w-6 h-6 rounded bg-transparent border-0 cursor-pointer shrink-0">
                                <input id="insp-text-color-hex" type="text" value="#ffffff" class="flex-1 bg-transparent text-xs font-mono text-slate-200 focus:outline-none">
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-2 pt-0.5">
                            <div class="flex items-center bg-slate-900 border border-slate-700 rounded-lg p-0.5 flex-1">
                                <button type="button" data-align-btn="left" class="flex-1 py-1 rounded text-[11px] font-semibold transition">Kiri</button>
                                <button type="button" data-align-btn="center" class="flex-1 py-1 rounded text-[11px] font-semibold transition">Tengah</button>
                                <button type="button" data-align-btn="right" class="flex-1 py-1 rounded text-[11px] font-semibold transition">Kanan</button>
                            </div>
                            <button type="button" id="insp-btn-italic" class="px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs italic font-serif text-slate-300 transition" title="Huruf Miring">I</button>
                        </div>
                    </div>

                    <!-- SECTION G: BACKGROUND (for root, section, card, button) -->
                    <div id="insp-sec-background" class="hidden p-3 rounded-xl bg-slate-950 border border-slate-800 space-y-2.5">
                        <div class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">🎨 Latar Belakang (BG)</div>

                        <div>
                            <div class="flex items-center justify-between text-[10.5px] text-slate-400 mb-1">
                                <span>Warna Latar:</span>
                                <button type="button" id="insp-btn-bg-transparent" class="text-[10px] text-rose-400 hover:underline">Buat Transparan</button>
                            </div>
                            <div class="flex items-center gap-2 bg-slate-900 border border-slate-700 rounded-lg px-2 py-1">
                                <input id="insp-bg-color" type="color" value="#0b1329" class="w-6 h-6 rounded bg-transparent border-0 cursor-pointer shrink-0">
                                <input id="insp-bg-color-hex" type="text" value="#0b1329" class="flex-1 bg-transparent text-xs font-mono text-slate-200 focus:outline-none">
                            </div>
                        </div>

                        <!-- Background Image Block (ONLY for section & card) -->
                        <div id="insp-bg-image-block" class="pt-1 border-t border-slate-800/80 space-y-2">
                            <label class="block text-[10.5px] text-slate-400">Gambar Latar (Background Image):</label>
                            <div class="grid grid-cols-2 gap-1.5">
                                <button type="button" id="insp-btn-pick-bg" class="py-1.5 px-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-[11px] font-semibold transition">
                                    🖼️ Pilih Galeri
                                </button>
                                <label class="py-1.5 px-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-[11px] font-semibold transition text-center cursor-pointer">
                                    ⬆️ Upload BG
                                    <input id="insp-upload-bg-input" type="file" accept=".jpg,.jpeg,.png,.webp" class="hidden">
                                </label>
                            </div>

                            <div id="insp-bg-img-active" class="hidden space-y-2 p-2 rounded-lg bg-slate-900 border border-slate-800">
                                <div class="flex items-center gap-2">
                                    <img id="insp-bg-img-thumb" src="" alt="BG" class="w-10 h-10 rounded object-cover border border-slate-700 shrink-0">
                                    <div class="flex-1 text-[10px] text-slate-300">Gambar latar aktif</div>
                                    <button type="button" id="insp-btn-remove-bg-img" class="px-2 py-1 rounded bg-red-950/80 hover:bg-red-600 text-red-300 hover:text-white text-[10px] font-semibold transition">
                                        Hapus
                                    </button>
                                </div>
                                <div>
                                    <label class="block text-[10px] text-slate-400 mb-1">Posisi Fokus Latar:</label>
                                    <select id="insp-bg-position-select" class="w-full bg-slate-950 border border-slate-700 rounded-lg px-2 py-1 text-xs text-slate-200">
                                        <option value="center center">🎯 Tengah (Default)</option>
                                        <option value="center top">👤 Atas / Fokus Wajah</option>
                                        <option value="center bottom">Bawah</option>
                                    </select>
                                </div>
                                <div>
                                    <div class="flex items-center justify-between text-[10px] text-slate-400 mb-1">
                                        <span>Kegelapan Overlay:</span>
                                        <span id="insp-bg-overlay-val" class="font-mono text-slate-200">0%</span>
                                    </div>
                                    <input id="insp-bg-overlay-slider" type="range" min="0" max="90" value="0" class="figma-range w-full">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION H: SPACING, RADIUS & BORDER -->
                    <div id="insp-sec-spacing" class="hidden p-3 rounded-xl bg-slate-950 border border-slate-800 space-y-2.5">
                        <div class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">📐 Jarak, Sudut &amp; Garis</div>

                        <div>
                            <div class="flex items-center justify-between text-[10.5px] text-slate-400 mb-1">
                                <span>Jarak Atas &amp; Bawah:</span>
                                <span id="insp-pad-y-val" class="font-mono text-slate-200">0px</span>
                            </div>
                            <input id="insp-pad-y" type="range" min="0" max="120" value="0" class="figma-range w-full">
                        </div>

                        <div>
                            <div class="flex items-center justify-between text-[10.5px] text-slate-400 mb-1">
                                <span>Jarak Kiri &amp; Kanan:</span>
                                <span id="insp-pad-x-val" class="font-mono text-slate-200">0px</span>
                            </div>
                            <input id="insp-pad-x" type="range" min="0" max="80" value="0" class="figma-range w-full">
                        </div>

                        <div>
                            <div class="flex items-center justify-between text-[10.5px] text-slate-400 mb-1">
                                <span>Lengkungan Sudut:</span>
                                <span id="insp-radius-val" class="font-mono text-slate-200">0px</span>
                            </div>
                            <input id="insp-radius" type="range" min="0" max="100" value="0" class="figma-range w-full">
                        </div>

                        <div class="grid grid-cols-2 gap-2 pt-1 border-t border-slate-800/80">
                            <div>
                                <label class="block text-[10.5px] text-slate-400 mb-1">Tebal Garis (px):</label>
                                <input id="insp-border-w" type="number" min="0" max="8" value="0" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs text-slate-200">
                            </div>
                            <div>
                                <label class="block text-[10.5px] text-slate-400 mb-1">Warna Garis:</label>
                                <div class="flex items-center bg-slate-900 border border-slate-700 rounded-lg px-2 py-0.5 h-[28px]">
                                    <input id="insp-border-color" type="color" value="#c59b43" class="w-full h-5 bg-transparent border-0 cursor-pointer">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION I: SCROLL ANIMATION (AOS EFFECTS) -->
                    <div id="insp-sec-animation" class="hidden p-3 rounded-xl bg-slate-950 border border-purple-500/30 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-purple-300 uppercase tracking-wider">✨ Animasi Muncul (Scroll)</span>
                            <span class="text-[10px] text-purple-400/80 bg-purple-500/10 px-1.5 py-0.5 rounded">Efek Halus</span>
                        </div>

                        <div>
                            <label class="block text-[10.5px] text-slate-400 mb-1">Pilihan Efek Animasi:</label>
                            <select id="insp-anim-type" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-100 focus:outline-none focus:border-purple-400">
                                <option value="">— Tanpa Animasi —</option>
                                <option value="fade-up">⬆️ Fade Up (Muncul dari Bawah)</option>
                                <option value="fade-down">⬇️ Fade Down (Muncul dari Atas)</option>
                                <option value="fade-left">⬅️ Fade Left (Meluncur dari Kanan)</option>
                                <option value="fade-right">➡️ Fade Right (Meluncur dari Kiri)</option>
                                <option value="zoom-in">🔍 Zoom In (Memperbesar Elegan)</option>
                                <option value="zoom-out">🔎 Zoom Out (Mengecil Lembut)</option>
                                <option value="flip-up">🔄 Flip Up (Efek Terbuka 3D)</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[10.5px] text-slate-400 mb-1">Durasi:</label>
                                <select id="insp-anim-duration" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs text-slate-200">
                                    <option value="600">Cepat (0.6s)</option>
                                    <option value="1000" selected>Normal (1.0s)</option>
                                    <option value="1500">Lambat (1.5s)</option>
                                    <option value="2000">Sangat Lambat (2.0s)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10.5px] text-slate-400 mb-1">Jeda Waktu (Delay):</label>
                                <select id="insp-anim-delay" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs text-slate-200">
                                    <option value="0" selected>Langsung (0s)</option>
                                    <option value="200">+0.2s</option>
                                    <option value="400">+0.4s</option>
                                    <option value="600">+0.6s</option>
                                    <option value="800">+0.8s</option>
                                </select>
                            </div>
                        </div>

                        <button type="button" id="insp-btn-test-anim" class="w-full py-1.5 px-3 rounded-lg bg-purple-950/80 hover:bg-purple-700 text-purple-200 hover:text-white border border-purple-500/40 text-xs font-semibold transition flex items-center justify-center gap-1.5">
                            <span>▶️</span><span>Uji Animasi di Kanvas</span>
                        </button>
                    </div>

                </div>
            </div>
        </aside>
    </div>

    <!-- Mobile Bottom Dock (< 1024px) -->
    <nav class="lg:hidden h-12 bg-slate-900 border-t border-slate-800 grid grid-cols-3 text-[11px] font-semibold shrink-0 z-30">
        <button type="button" onclick="toggleMobilePanel('left')" class="flex items-center justify-center gap-1.5 text-slate-300 hover:text-white active:bg-slate-800 border-r border-slate-800">
            <span>📂</span><span>Lapisan &amp; Galeri</span>
        </button>
        <button type="button" onclick="toggleMobilePanel('right')" class="flex items-center justify-center gap-1.5 text-rose-400 hover:text-rose-300 active:bg-slate-800 border-r border-slate-800">
            <span>🎨</span><span>Atur Elemen</span>
        </button>
        <button type="button" onclick="saveEditorDesign()" class="flex items-center justify-center gap-1.5 text-emerald-400 hover:text-emerald-300 active:bg-slate-800">
            <span>💾</span><span>Simpan</span>
        </button>
    </nav>

    <!-- Global Music Settings Modal -->
    <div id="music-settings-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/75 backdrop-blur-sm p-4 transition-all">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
            <!-- Modal Header -->
            <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between bg-slate-950/60">
                <div class="flex items-center gap-2.5">
                    <span class="text-xl">🎵</span>
                    <div>
                        <h3 class="text-sm font-bold text-white">Pengaturan Musik Latar Global</h3>
                        <p class="text-[11px] text-slate-400">Musik melayang independen di luar susunan halaman</p>
                    </div>
                </div>
                <button type="button" onclick="closeGlobalMusicModal()" class="w-7 h-7 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center text-xs transition">
                    ✕
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-5 space-y-4 overflow-y-auto text-xs text-slate-300">
                <!-- Toggle 1: Enable Music -->
                <div class="flex items-center justify-between p-3 rounded-xl bg-slate-950 border border-slate-800">
                    <div>
                        <div class="font-semibold text-slate-200">Aktifkan Musik Latar</div>
                        <div class="text-[11px] text-slate-400">Tampilkan tombol pemutar musik mengambang pada undangan</div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="music-enabled-toggle" class="sr-only peer" checked>
                        <div class="w-11 h-6 bg-slate-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rose-600"></div>
                    </label>
                </div>

                <!-- Toggle 2: Autoplay on Open -->
                <div class="flex items-center justify-between p-3 rounded-xl bg-slate-950 border border-slate-800">
                    <div>
                        <div class="font-semibold text-slate-200">Putar Otomatis (Autoplay)</div>
                        <div class="text-[11px] text-slate-400">Otomatis berputar saat tamu mengklik tombol "Buka Undangan"</div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="music-autoplay-toggle" class="sr-only peer" checked>
                        <div class="w-11 h-6 bg-slate-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rose-600"></div>
                    </label>
                </div>

                <!-- Source Selector -->
                <div class="space-y-2">
                    <label class="block font-semibold text-slate-200">Sumber Musik:</label>
                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" id="tab-music-preset" onclick="switchMusicSource('preset')" class="music-src-tab py-2 px-2.5 rounded-xl border border-rose-500 bg-rose-950/40 text-rose-300 font-semibold text-center transition">
                            📻 Pilihan Bawaan
                        </button>
                        <button type="button" id="tab-music-upload" onclick="switchMusicSource('upload')" class="music-src-tab py-2 px-2.5 rounded-xl border border-slate-800 bg-slate-950 text-slate-400 hover:text-slate-200 font-semibold text-center transition">
                            📁 File Lokal (MP3)
                        </button>
                        <button type="button" id="tab-music-custom" onclick="switchMusicSource('custom')" class="music-src-tab py-2 px-2.5 rounded-xl border border-slate-800 bg-slate-950 text-slate-400 hover:text-slate-200 font-semibold text-center transition">
                            🔗 URL / SoundCloud
                        </button>
                    </div>
                </div>

                <!-- Source 1 Panel: Preset -->
                <div id="panel-music-preset" class="p-3 rounded-xl bg-slate-950 border border-slate-800 space-y-2">
                    <label class="block text-[11px] text-slate-400">Pilih Musik Romantis Bebas Royalti:</label>
                    <select id="music-preset-select" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 focus:outline-none focus:border-rose-500">
                        <option value="https://assets.mixkit.co/music/preview/mixkit-wedding-waltz-296.mp3">Wedding Waltz (Romantis Klasik Orchestra)</option>
                        <option value="https://assets.mixkit.co/music/preview/mixkit-serene-view-443.mp3">Serene View (Petikan Akustik Syahdu)</option>
                        <option value="https://assets.mixkit.co/music/preview/mixkit-sweet-love-121.mp3">Sweet Love (Piano Hangat &amp; Menenangkan)</option>
                        <option value="https://assets.mixkit.co/music/preview/mixkit-beautiful-dream-493.mp3">Beautiful Dream (Sinematik Lembut)</option>
                    </select>
                </div>

                <!-- Source 2 Panel: Local Upload / Media Gallery -->
                <div id="panel-music-upload" class="hidden p-3 rounded-xl bg-slate-950 border border-slate-800 space-y-2.5">
                    <label class="block text-[11px] text-slate-400">Pilih Musik dari Galeri Media atau Unggah File Baru:</label>
                    <div class="flex items-center gap-2">
                        <select id="music-local-select" class="flex-1 bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 focus:outline-none focus:border-rose-500">
                            <option value="">— Belum ada MP3 di galeri —</option>
                        </select>
                        <label class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold text-xs cursor-pointer border border-slate-700 transition shrink-0">
                            ⬆️ Unggah MP3
                            <input id="music-file-upload-input" type="file" accept=".mp3,audio/*" class="hidden">
                        </label>
                    </div>
                    <div id="music-upload-status" class="text-[11px] text-emerald-400 hidden"></div>
                </div>

                <!-- Source 3 Panel: Custom URL / SoundCloud -->
                <div id="panel-music-custom" class="hidden p-3 rounded-xl bg-slate-950 border border-slate-800 space-y-2">
                    <label class="block text-[11px] text-slate-400">Tautan Streaming Audio / SoundCloud Track:</label>
                    <input id="music-custom-url-input" type="text" placeholder="https://soundcloud.com/... atau https://example.com/audio.mp3" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 focus:outline-none focus:border-rose-500">
                    <p class="text-[10px] text-slate-500">Mendukung link langsung file audio .mp3 atau tautan publik SoundCloud.</p>

                    <!-- Mini SoundCloud Embedded Player -->
                    <div id="sc-modal-preview-wrapper" class="hidden mt-2 p-2 rounded-xl bg-slate-900 border border-slate-800 space-y-1">
                        <div class="text-[10px] text-amber-300 font-semibold flex items-center gap-1">
                            <span>📻</span><span>Pemutar Musik SoundCloud:</span>
                        </div>
                        <iframe id="sc-modal-preview-iframe" width="100%" height="120" scrolling="no" frameborder="no" allow="autoplay" src="" class="rounded-lg"></iframe>
                    </div>
                </div>

                <!-- Position Selector -->
                <div class="p-3 rounded-xl bg-slate-950 border border-slate-800 space-y-2">
                    <label class="block font-semibold text-slate-200">Posisi Tombol Melayang:</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="flex items-center gap-2 p-2 rounded-lg bg-slate-900 border border-slate-800 cursor-pointer hover:border-slate-700">
                            <input type="radio" name="music_position" value="bottom-right" checked class="text-rose-600 focus:ring-0">
                            <span class="text-xs text-slate-300">Kanan Bawah (Standar)</span>
                        </label>
                        <label class="flex items-center gap-2 p-2 rounded-lg bg-slate-900 border border-slate-800 cursor-pointer hover:border-slate-700">
                            <input type="radio" name="music_position" value="bottom-left" class="text-rose-600 focus:ring-0">
                            <span class="text-xs text-slate-300">Kiri Bawah</span>
                        </label>
                    </div>
                </div>

                <!-- Audio Test Player -->
                <div class="flex items-center justify-between p-3 rounded-xl bg-slate-950/70 border border-slate-800">
                    <div class="flex items-center gap-2 text-xs text-slate-400">
                        <span>🎧</span>
                        <span id="music-preview-status">Uji dengar audio...</span>
                    </div>
                    <button type="button" id="btn-test-preview-audio" onclick="testAudioPreview()" class="px-3 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold transition">
                        ▶️ Putar
                    </button>
                    <audio id="global-music-previewer" preload="none" class="hidden"></audio>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-5 py-3 border-t border-slate-800 flex items-center justify-end gap-2 bg-slate-950/60">
                <button type="button" onclick="closeGlobalMusicModal()" class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition">
                    Batal
                </button>
                <button type="button" onclick="saveGlobalMusicSettings()" class="px-4 py-1.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold shadow-md transition">
                    Simpan Musik Latar
                </button>
            </div>
        </div>
    </div>

    <!-- Floating Toast Notification -->
    <div id="editor-toast" class="hidden opacity-0"></div>

    <!-- Clean Bootstrap Script -->
    <script>
        (function bootStudio() {
            if (typeof window.initWeddingEditor === 'function') {
                window.initWeddingEditor({
                    container: '#gjs-canvas',
                    saveUrl: "{{ route('admin.editor.save', $invitation) }}",
                    uploadUrl: "{{ route('admin.editor.upload', $invitation) }}",
                    versionBaseUrl: "{{ url('/admin/editor/' . $invitation->id . '/versions') }}",
                    csrfToken: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    initialDesignData: {!! json_encode($invitation->design_data) !!},
                    initialAssets: {!! json_encode($media->map(fn($m) => ['id' => $m->id, 'src' => $m->url, 'name' => $m->original_name, 'type' => $m->file_type])) !!},
                    initialMetaData: {!! json_encode($metaData) !!},
                    invitationId: {{ $invitation->id }},
                });
            } else {
                setTimeout(bootStudio, 40);
            }
        })();
    </script>
</body>
</html>
