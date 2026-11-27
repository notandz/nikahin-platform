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
        <!-- Canvas Area -->
        <div class="flex-1 h-full bg-slate-950 relative overflow-hidden" id="canvas-area">
            <div id="gjs-canvas" class="h-full w-full"></div>
        </div>

        <!-- Right Sidebar (340px) Sederhana untuk Awam -->
        <aside class="w-[340px] bg-slate-900 border-l border-slate-800 flex flex-col h-full shrink-0 z-10">
            <!-- Sidebar Navigation: Hanya 2 Tab Ramah Pengguna -->
            <div class="grid grid-cols-2 bg-slate-950 border-b border-slate-800 text-xs">
                <button onclick="switchTab('blocks')" id="tab-blocks" class="tab-btn py-3 font-semibold text-rose-500 border-b-2 border-rose-500 flex items-center justify-center gap-1.5 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    <span>🧩 Tambah Bagian</span>
                </button>
                <button onclick="switchTab('styles')" id="tab-styles" class="tab-btn py-3 font-semibold text-slate-400 hover:text-slate-200 border-b-2 border-transparent flex items-center justify-center gap-1.5 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4 5 5 0 013-4.5 5 5 0 011.5-3.5 5 5 0 017 0 5 5 0 011.5 3.5 5 5 0 013 4.5 4 4 0 01-4 4H7z"/></svg>
                    <span>🎨 Atur Tampilan</span>
                </button>
            </div>

            <!-- Tab Content Panels -->
            <div class="flex-1 overflow-y-auto">
                <!-- Panel 1: Blok / Bagian Undangan -->
                <div id="panel-blocks" class="tab-panel p-2"></div>

                <!-- Panel 2: Pengaturan Gaya / Tampilan -->
                <div id="panel-styles" class="tab-panel hidden p-2">
                    <!-- Tombol Cepat Ganti Foto saat Gambar Dipilih -->
                    <div id="quickChangePhotoBtn" class="hidden mb-3 p-3 bg-rose-500/10 border border-rose-500/30 rounded-xl text-center">
                        <p class="text-xs text-rose-300 font-semibold mb-2">📸 Foto Sedang Dipilih</p>
                        <button onclick="editor.runCommand('open-assets')" class="w-full py-2 px-3 bg-rose-600 hover:bg-rose-500 text-white rounded-lg text-xs font-semibold shadow transition">
                            Pilih / Ganti Foto dari Galeri
                        </button>
                    </div>

                    <div class="p-2 mb-2 text-center text-xs text-slate-400 bg-slate-800/60 rounded-xl border border-slate-700/50">
                        👆 Klik tulisan, tombol, atau latar mana saja di layar untuk mengatur tampilannya.
                    </div>
                </div>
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
