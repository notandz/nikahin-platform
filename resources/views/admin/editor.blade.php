<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visual Editor - {{ $invitation->title }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Tailwind CSS untuk UI Studio -->
    <script src="https://cdn.tailwindcss.com"></script>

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

        <!-- Right: Versions & Save -->
        <div class="flex items-center gap-2.5">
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
        <aside id="studio-left-sidebar" class="w-[270px] bg-slate-900 border-r border-slate-800 flex flex-col h-full shrink-0 z-20">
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
                <!-- TAB 1: FIGMA LAYER TREE (DEFAULT ACTIVE) -->
                <div id="left-panel-layers-wrap" class="left-tab-panel p-2">
                    <div class="px-2 py-1.5 mb-2 rounded-lg bg-slate-950/70 border border-slate-800 text-[10.5px] text-slate-400 leading-relaxed">
                        Klik lapisan di bawah untuk memilih elemen &amp; mengatur desainnya di panel kanan.
                    </div>
                    <div id="left-panel-layers"></div>
                </div>

                <!-- TAB 2: ADD WEDDING BLOCKS -->
                <div id="left-panel-blocks-wrap" class="left-tab-panel hidden p-2.5">
                    <div class="px-2 py-1.5 mb-2 rounded-lg bg-slate-950/70 border border-slate-800 text-[10.5px] text-slate-400">
                        Seret (drag) blok ke layar untuk menambah bagian baru.
                    </div>
                    <div id="left-panel-blocks"></div>
                </div>

                <!-- TAB 3: MEDIA GALLERY & DIRECT UPLOAD -->
                <div id="left-panel-gallery-wrap" class="left-tab-panel hidden p-2.5 space-y-3">
                    <label class="block w-full py-2.5 px-3 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold text-center cursor-pointer shadow transition">
                        <span>⬆️ Upload Foto / Musik Baru</span>
                        <input id="left-gallery-upload-input" type="file" accept=".jpg,.jpeg,.png,.webp,.mp3" multiple class="hidden">
                    </label>
                    <p class="text-[10.5px] text-slate-400 leading-relaxed">
                        Pilih elemen foto atau bagian di layar, lalu klik <strong>Pakai</strong> atau <strong>BG</strong> pada foto di bawah.
                    </p>
                    <div id="left-gallery-grid" class="grid grid-cols-2 gap-2"></div>
                </div>
            </div>
        </aside>

        <!-- ================================================================== -->
        <!-- COLUMN 2 (CENTER): BREADCRUMBS + LIVE CANVAS                       -->
        <!-- ================================================================== -->
        <main class="flex-1 h-full bg-slate-950 flex flex-col relative overflow-hidden" id="canvas-area">
            <!-- Top Breadcrumbs Bar -->
            <div id="editor-breadcrumbs" class="h-9 bg-slate-900/95 border-b border-slate-800 px-3.5 flex items-center gap-2 text-xs text-slate-400 overflow-x-auto shrink-0">
                <span class="text-[11px] font-semibold text-slate-500 shrink-0">Posisi:</span>
                <div id="breadcrumb-items" class="flex items-center gap-1.5 overflow-x-auto">
                    <span class="italic text-slate-500 text-[11px]">Klik elemen di layar atau pilih dari panel Lapisan di kiri</span>
                </div>
            </div>

            <!-- Canvas Mount Point -->
            <div class="flex-1 relative overflow-hidden">
                <div id="gjs-canvas" class="h-full w-full"></div>
            </div>
        </main>

        <!-- ================================================================== -->
        <!-- COLUMN 3 (RIGHT): CUSTOM FIGMA ELEMENT INSPECTOR                   -->
        <!-- ================================================================== -->
        <aside id="studio-right-sidebar" class="w-[300px] bg-slate-900 border-l border-slate-800 flex flex-col h-full shrink-0 z-20">
            <!-- Inspector Title -->
            <div class="h-9 px-3.5 bg-slate-950 border-b border-slate-800 flex items-center justify-between shrink-0">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-300">🎨 Pengaturan Elemen</span>
                <span class="text-[10px] text-slate-500">Per-Elemen</span>
            </div>

            <div class="flex-1 overflow-y-auto p-3">
                <!-- EMPTY STATE (No Element Selected) -->
                <div id="inspector-empty" class="h-full flex flex-col items-center justify-center text-center px-4 py-12">
                    <div class="w-12 h-12 rounded-2xl bg-slate-800/80 border border-slate-700 flex items-center justify-center text-2xl mb-3">
                        👆
                    </div>
                    <h3 class="text-xs font-bold text-slate-200 mb-1.5">Belum Ada Elemen Dipilih</h3>
                    <p class="text-[11px] text-slate-400 leading-relaxed mb-4">
                        Klik teks, foto, kartu, atau bagian mana saja di layar (atau pilih dari <strong>Lapisan</strong> di kiri) untuk mengubah font, warna, gambar, dan jaraknya.
                    </p>
                    <div class="w-full p-2.5 rounded-xl bg-slate-950/70 border border-slate-800 text-[10.5px] text-slate-400 text-left space-y-1.5">
                        <div>💡 <strong>Edit Teks:</strong> Klik 2x pada tulisan di layar.</div>
                        <div>🖼️ <strong>Ganti Foto:</strong> Klik 2x pada foto di layar.</div>
                        <div>💾 <strong>Simpan Cepat:</strong> Tekan <kbd class="px-1 py-0.5 bg-slate-800 rounded text-slate-200">Ctrl+S</kbd>.</div>
                    </div>
                </div>

                <!-- ACTIVE ELEMENT INSPECTOR -->
                <div id="inspector-active" class="hidden space-y-3.5">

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

                    <!-- SECTION 1: IMAGE CONTROLS (Visible when <img> is selected) -->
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

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[10.5px] text-slate-400 mb-1">Tinggi (px):</label>
                                <input id="insp-img-height" type="number" min="20" max="1200" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs text-slate-200">
                            </div>
                            <div>
                                <label class="block text-[10.5px] text-slate-400 mb-1">Potongan:</label>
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
                    </div>

                    <!-- SECTION 2: LINK CONTROLS (Visible when <a> is selected) -->
                    <div id="insp-sec-link" class="hidden p-3 rounded-xl bg-slate-950 border border-slate-800 space-y-2">
                        <div class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">🔗 Tautan Tombol</div>
                        <div>
                            <label class="block text-[10.5px] text-slate-400 mb-1">Link Tujuan (Maps / IG / Bagian):</label>
                            <input id="insp-link-href" type="text" placeholder="https://maps.google.com/..." class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 focus:outline-none focus:border-rose-500">
                        </div>
                    </div>

                    <!-- SECTION 3: TYPOGRAPHY (Visible for all non-image elements) -->
                    <div id="insp-sec-typography" class="p-3 rounded-xl bg-slate-950 border border-slate-800 space-y-2.5">
                        <div class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">🔤 Tipografi &amp; Tulisan</div>

                        <!-- Font Family -->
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

                        <!-- Font Size Slider + Number -->
                        <div>
                            <div class="flex items-center justify-between text-[10.5px] text-slate-400 mb-1">
                                <span>Ukuran Huruf (px):</span>
                                <input id="insp-font-size-num" type="number" min="8" max="120" class="w-14 bg-slate-900 border border-slate-700 rounded px-1.5 py-0.5 text-right text-xs text-white">
                            </div>
                            <input id="insp-font-size-slider" type="range" min="10" max="72" value="16" class="figma-range w-full">
                        </div>

                        <!-- Weight & Line Height -->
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

                        <!-- Text Color -->
                        <div>
                            <label class="block text-[10.5px] text-slate-400 mb-1">Warna Tulisan:</label>
                            <div class="flex items-center gap-2 bg-slate-900 border border-slate-700 rounded-lg px-2 py-1">
                                <input id="insp-text-color" type="color" value="#ffffff" class="w-6 h-6 rounded bg-transparent border-0 cursor-pointer shrink-0">
                                <input id="insp-text-color-hex" type="text" value="#ffffff" class="flex-1 bg-transparent text-xs font-mono text-slate-200 focus:outline-none">
                            </div>
                        </div>

                        <!-- Alignment & Italic -->
                        <div class="flex items-center justify-between gap-2 pt-0.5">
                            <div class="flex items-center bg-slate-900 border border-slate-700 rounded-lg p-0.5 flex-1">
                                <button type="button" data-align-btn="left" class="flex-1 py-1 rounded text-[11px] font-semibold transition" title="Rata Kiri">Kiri</button>
                                <button type="button" data-align-btn="center" class="flex-1 py-1 rounded text-[11px] font-semibold transition" title="Rata Tengah">Tengah</button>
                                <button type="button" data-align-btn="right" class="flex-1 py-1 rounded text-[11px] font-semibold transition" title="Rata Kanan">Kanan</button>
                            </div>
                            <button type="button" id="insp-btn-italic" class="px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs italic font-serif text-slate-300 transition" title="Huruf Miring">I</button>
                        </div>
                    </div>

                    <!-- SECTION 4: BACKGROUND & OVERLAY -->
                    <div id="insp-sec-background" class="p-3 rounded-xl bg-slate-950 border border-slate-800 space-y-2.5">
                        <div class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">🎨 Latar Belakang (BG)</div>

                        <!-- Solid Background Color -->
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

                        <!-- Background Image Picker & 1-Step Upload -->
                        <div class="pt-1 border-t border-slate-800/80 space-y-2">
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

                            <!-- Active Background Image Preview + Overlay Darkness Slider -->
                            <div id="insp-bg-img-active" class="hidden space-y-2 p-2 rounded-lg bg-slate-900 border border-slate-800">
                                <div class="flex items-center gap-2">
                                    <img id="insp-bg-img-thumb" src="" alt="BG" class="w-10 h-10 rounded object-cover border border-slate-700 shrink-0">
                                    <div class="flex-1 text-[10px] text-slate-300">Gambar latar aktif</div>
                                    <button type="button" id="insp-btn-remove-bg-img" class="px-2 py-1 rounded bg-red-950/80 hover:bg-red-600 text-red-300 hover:text-white text-[10px] font-semibold transition">
                                        Hapus
                                    </button>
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

                    <!-- SECTION 5: SPACING, RADIUS & BORDER -->
                    <div class="p-3 rounded-xl bg-slate-950 border border-slate-800 space-y-2.5">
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

                </div>
            </div>
        </aside>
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
                    invitationId: {{ $invitation->id }},
                });
            } else {
                setTimeout(bootStudio, 40);
            }
        })();
    </script>
</body>
</html>
