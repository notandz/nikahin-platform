import grapesjs from 'grapesjs';

window.grapesjs = grapesjs;

/**
 * Custom Figma-Style Visual Wedding Editor with Strict Builder Rules (`data-el-type`)
 * Roles: root | section | card | text | button | image | decoration | shape
 */
window.initWeddingEditor = function (config) {
    const {
        container = '#gjs-canvas',
        saveUrl,
        uploadUrl,
        versionBaseUrl,
        csrfToken,
        initialDesignData,
        initialAssets = [],
    } = config;

    let mediaAssets = Array.isArray(initialAssets) ? [...initialAssets] : [];

    const DEFAULT_ORNAMENT_SVG =
        "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200' fill='none'%3E%3Cpath d='M12 188V28C12 19.163 19.163 12 28 12H188' stroke='%23debc78' stroke-width='2.5' stroke-opacity='0.8'/%3E%3Cpath d='M24 160V36C24 29.373 29.373 24 36 24H160' stroke='%23debc78' stroke-width='1.2' stroke-opacity='0.5'/%3E%3Ccircle cx='28' cy='28' r='5' fill='%23debc78'/%3E%3Cpath d='M48 24C58 40 72 44 84 44C72 48 58 58 48 76C44 58 34 48 24 44C36 44 44 38 48 24Z' fill='%23debc78' fill-opacity='0.4'/%3E%3C/svg%3E";

    const ROLE_META = {
        root: { label: 'Halaman Utama', badge: '💌 Halaman', badgeClass: 'bg-indigo-500/20 text-indigo-300 border-indigo-500/40' },
        section: { label: 'Bagian (Induk)', badge: '📦 Bagian', badgeClass: 'bg-sky-500/20 text-sky-300 border-sky-500/40' },
        card: { label: 'Kartu / Wadah', badge: '🗂️ Kartu', badgeClass: 'bg-cyan-500/20 text-cyan-300 border-cyan-500/40' },
        text: { label: 'Teks / Tulisan', badge: '🔤 Teks', badgeClass: 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40' },
        button: { label: 'Tombol Link', badge: '🔘 Tombol', badgeClass: 'bg-amber-500/20 text-amber-300 border-amber-500/40' },
        image: { label: 'Foto Konten', badge: '🖼️ Foto', badgeClass: 'bg-rose-500/20 text-rose-300 border-rose-500/40' },
        decoration: { label: 'Dekorasi PNG', badge: '✨ Dekorasi', badgeClass: 'bg-fuchsia-500/20 text-fuchsia-300 border-fuchsia-500/40' },
        shape: { label: 'Bentuk / Garis', badge: '🔷 Shape', badgeClass: 'bg-violet-500/20 text-violet-300 border-violet-500/40' },
    };

    // ==========================================
    // TOAST NOTIFICATION HELPER
    // ==========================================
    function showToast(message, type = 'success') {
        const toast = document.getElementById('editor-toast');
        if (!toast) return;
        toast.textContent = message;
        toast.className =
            'fixed bottom-5 left-1/2 -translate-x-1/2 z-[9999] px-4 py-2 rounded-xl text-xs font-semibold shadow-xl border transition-all duration-200 ' +
            (type === 'error'
                ? 'bg-red-950/95 text-red-200 border-red-500/50'
                : type === 'info'
                ? 'bg-slate-900/95 text-slate-200 border-slate-600'
                : 'bg-emerald-950/95 text-emerald-200 border-emerald-500/50');
        toast.classList.remove('hidden', 'opacity-0');
        clearTimeout(window.__editorToastTimer);
        window.__editorToastTimer = setTimeout(() => {
            toast.classList.add('opacity-0');
            setTimeout(() => toast.classList.add('hidden'), 200);
        }, 2500);
    }
    window.showEditorToast = showToast;

    // ==========================================
    // ELEMENT ROLE DETECTION & STRICT RULES ENGINE
    // ==========================================
    function resolveElementRole(comp) {
        if (!comp) return 'card';
        const attrs = comp.getAttributes() || {};
        if (attrs['data-el-type'] && ROLE_META[attrs['data-el-type']]) {
            return attrs['data-el-type'];
        }
        if (comp.getId() === 'wedding-invitation') return 'root';

        const tag = (comp.get('tagName') || '').toLowerCase();
        if (comp.is('image') || tag === 'img') return 'image';
        if (tag === 'a' || tag === 'button') return 'button';
        if (tag === 'section' || tag === 'footer') return 'section';

        // Deteksi otomatis apakah div ini induk dari beberapa blok/div anak
        const children = comp.components();
        if (children && children.length > 0) {
            const hasBlockChildren = children.some((c) => {
                const ct = (c.get('tagName') || '').toLowerCase();
                return c.get('type') !== 'textnode' && !['br', 'strong', 'b', 'i', 'em', 'span'].includes(ct);
            });
            if (hasBlockChildren) return 'card';
        }

        if (['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'span', 'blockquote', 'cite', 'div'].includes(tag)) {
            return 'text';
        }
        return 'card';
    }

    function enforceElementRules(comp) {
        if (!comp || comp === editor.getWrapper()) return;
        const role = resolveElementRole(comp);

        // Pastikan atribut data-el-type selalu sinkron
        if (comp.getAttributes()?.['data-el-type'] !== role) {
            comp.addAttributes({ 'data-el-type': role });
        }

        // Nama ramah di panel Lapisan (kiri)
        const attrName = comp.getAttributes()?.['data-gjs-custom-name'];
        if (attrName && !comp.get('custom-name')) {
            comp.set('custom-name', attrName);
        } else if (!comp.get('custom-name')) {
            comp.set('custom-name', getFriendlyName(comp, role));
        }

        // Aturan Drop Zone & Proteksi Struktur (Anti Acak-Adul!)
        if (role === 'root') {
            comp.set({
                removable: false,
                draggable: false,
                copyable: false,
                droppable: '[data-el-type="section"], section, footer',
            });
        } else if (role === 'section') {
            comp.set({
                draggable: '#wedding-invitation',
                droppable: '[data-el-type="card"], [data-el-type="text"], [data-el-type="image"], [data-el-type="button"], [data-el-type="shape"], [data-el-type="decoration"]',
            });
        } else if (role === 'card') {
            comp.set({
                droppable: '[data-el-type="card"], [data-el-type="text"], [data-el-type="image"], [data-el-type="button"], [data-el-type="shape"], [data-el-type="decoration"]',
            });
        } else {
            // text, button, image, decoration, shape TIDAK boleh menampung blok lain
            comp.set({ droppable: false });
        }

        const children = comp.components();
        if (children) children.forEach(enforceElementRules);
    }

    function findEnclosingContainer(comp) {
        if (!comp) return null;
        let curr = comp;
        while (curr && curr !== editor.getWrapper()) {
            const role = resolveElementRole(curr);
            if (role === 'section' || role === 'card') {
                return curr;
            }
            curr = curr.parent();
        }
        // Fallback: ambil section pertama di dalam root
        const sections = editor.getWrapper().find('[data-el-type="section"]');
        return sections[0] || null;
    }

    // ==========================================
    // COLOR & CSS PARSING HELPERS
    // ==========================================
    function rgbToHex(colorStr) {
        if (!colorStr || colorStr === 'transparent' || colorStr === 'rgba(0, 0, 0, 0)') return null;
        if (colorStr.startsWith('#')) {
            if (colorStr.length === 4) {
                return '#' + colorStr[1] + colorStr[1] + colorStr[2] + colorStr[2] + colorStr[3] + colorStr[3];
            }
            return colorStr.slice(0, 7).toLowerCase();
        }
        const match = colorStr.match(/rgba?\(\s*(\d+),\s*(\d+),\s*(\d+)(?:,\s*([\d.]+))?\s*\)/i);
        if (!match) return null;
        if (match[4] !== undefined && parseFloat(match[4]) === 0) return null;
        const hex = (n) => parseInt(n, 10).toString(16).padStart(2, '0');
        return `#${hex(match[1])}${hex(match[2])}${hex(match[3])}`;
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function getComponentRuleStyle(comp) {
        if (!comp) return {};
        const id = comp.getId();
        const baseRule = id && editor?.CssComposer ? editor.CssComposer.getIdRule(id) : null;
        const ruleStyle = baseRule ? { ...(baseRule.getStyle() || {}) } : {};
        const compStyle = { ...(comp.getStyle() || {}) };
        return { ...ruleStyle, ...compStyle };
    }

    function extractBgImageUrl(comp, cs) {
        const dataBg = comp.getAttributes()?.['data-bg-url'];
        if (dataBg) return dataBg;
        const st = getComponentRuleStyle(comp);
        const raw = st['background-image'] || st['background'] || cs?.backgroundImage || '';
        const match = raw.match(/url\(["']?([^"')]+)["']?\)/i);
        return match ? match[1] : '';
    }

    function extractOverlayOpacity(comp, cs) {
        const attrOp = comp.getAttributes()?.['data-overlay-opacity'];
        if (attrOp !== undefined && attrOp !== '') {
            const parsed = parseFloat(attrOp);
            if (!Number.isNaN(parsed)) return parsed;
        }
        const st = getComponentRuleStyle(comp);
        const raw = st['background-image'] || st['background'] || cs?.backgroundImage || '';
        const match = raw.match(/rgba\(\s*\d+,\s*\d+,\s*\d+,\s*([\d.]+)\s*\)/i);
        return match ? parseFloat(match[1]) : 0;
    }

    function getFriendlyName(comp, roleOverride) {
        if (!comp) return 'Elemen';
        const customName = comp.get('custom-name') || comp.getAttributes()?.['data-gjs-custom-name'];
        if (customName) return customName;
        const role = roleOverride || resolveElementRole(comp);
        if (role === 'text') {
            const txt = (comp.getEl()?.innerText || '').trim().slice(0, 18);
            return txt ? `🔤 ${txt}` : '🔤 Teks';
        }
        return ROLE_META[role]?.badge || '📐 Elemen';
    }

    function applyStyle(comp, props, removeKeys = []) {
        if (!comp) return;
        const current = getComponentRuleStyle(comp);
        removeKeys.forEach((key) => delete current[key]);
        Object.entries(props).forEach(([key, val]) => {
            if (val === null || val === undefined || val === '') delete current[key];
            else current[key] = val;
        });
        comp.setStyle(current);

        // Pastikan aturan CSS berbasis ID sinkron tanpa bentrok media query
        const id = comp.getId();
        if (id && editor?.CssComposer) {
            const baseRule = editor.CssComposer.getIdRule(id);
            if (baseRule) {
                baseRule.setStyle(current);
            }
        }
        markDirty();
    }

    // Gabungkan & bersihkan aturan @media lama (mis. max-width: 480px) ke aturan dasar agar mode HP & Desktop selalu merespon identik
    function normalizeLegacyMediaRules() {
        if (!editor?.CssComposer) return;
        const allRules = editor.CssComposer.getAll();
        const mediaRules = allRules.filter((r) => Boolean(r.get('mediaText')));
        mediaRules.forEach((rule) => {
            const style = rule.getStyle() || {};
            const selectors = rule.getSelectors();
            if (selectors && selectors.length === 1 && selectors.at(0)?.isId()) {
                const id = selectors.at(0).get('name');
                const baseRule = editor.CssComposer.getIdRule(id);
                if (baseRule) {
                    baseRule.setStyle({ ...(baseRule.getStyle() || {}), ...style });
                } else {
                    rule.set('mediaText', '');
                    return;
                }
            }
            allRules.remove(rule);
        });
    }

    // ==========================================
    // GRAPESJS CORE ENGINE INITIALIZATION
    // ==========================================
    const editor = grapesjs.init({
        container,
        height: '100%',
        width: 'auto',
        fromElement: false,
        storageManager: false,
        panels: { defaults: [] },
        canvas: {
            styles: [
                'https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700;800&family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Great+Vibes&family=Inter:wght@300;400;500;600;700&family=Lora:ital,wght@0,400;0,600;0,700;1,400&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap',
            ],
        },
        deviceManager: {
            default: 'Mobile',
            devices: [
                { id: 'Mobile', name: 'Mobile', width: '400px', widthMedia: '' },
                { id: 'Desktop', name: 'Desktop', width: '', widthMedia: '' },
            ],
        },
        layerManager: {
            appendTo: '#left-panel-layers',
            showWrapper: false,
        },
        blockManager: {
            appendTo: '#left-panel-blocks',
        },
        assetManager: {
            upload: uploadUrl,
            uploadName: 'files',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            autoAdd: 1,
            assets: mediaAssets,
            uploadText: 'Klik atau seret foto / PNG transparan ke sini (JPG, PNG, WEBP, maks 5MB)',
            addBtnText: 'Tambah URL',
            modalTitle: 'Galeri Media Undangan',
        },
    });

    editor.on('load', () => {
        const doc = editor.Canvas.getDocument();
        if (doc && !doc.getElementById('studio-base-css')) {
            const style = doc.createElement('style');
            style.id = 'studio-base-css';
            style.innerHTML = `
                *, *::before, *::after { box-sizing: border-box; }
                html, body { margin: 0; padding: 0; overflow-x: hidden; background-color: #060a17; }
                img { max-width: 100%; }
            `;
            doc.head.appendChild(style);
        }
        normalizeLegacyMediaRules();
        enforceElementRules(editor.getWrapper());
        editor.Devices.select('Mobile');
        setTimeout(() => editor.refresh(), 120);
    });

    // Unsaved changes guard
    let isDirty = false;
    let isLoadingCanvas = true;

    function markDirty() {
        if (isLoadingCanvas) return;
        isDirty = true;
        const saveText = document.getElementById('saveText');
        if (saveText && saveText.textContent === 'Simpan Perubahan') {
            saveText.textContent = 'Simpan Perubahan •';
        }
    }

    function clearDirty() {
        isDirty = false;
        const saveText = document.getElementById('saveText');
        if (saveText && saveText.textContent.endsWith('•')) {
            saveText.textContent = 'Simpan Perubahan';
        }
    }

    window.addEventListener('beforeunload', (e) => {
        if (isDirty) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    const STARTER_BLANK_HTML = `
        <div id="wedding-invitation" data-el-type="root" data-gjs-custom-name="💌 Halaman Undangan" style="background-color: #060a17; color: #cbd5e1; font-family: 'Plus Jakarta Sans', sans-serif; width: 100%; min-height: 100vh; overflow-x: hidden;">
            <section data-el-type="section" data-gjs-custom-name="👰 Bagian Pembuka" style="position: relative; overflow: hidden; min-height: 80vh; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; background-color: #0b1329; padding-top: 60px; padding-bottom: 60px; padding-left: 20px; padding-right: 20px;">
                <div data-el-type="card" data-gjs-custom-name="🗂️ Konten Pembuka" style="position: relative; z-index: 10; max-width: 420px; background-color: transparent;">
                    <h1 data-el-type="text" data-gjs-custom-name="🔤 Nama Pengantin" style="font-family: 'Playfair Display', serif; font-size: 36px; font-weight: 700; color: #ffffff; margin-bottom: 12px;">Judul Undangan</h1>
                    <p data-el-type="text" data-gjs-custom-name="📝 Subjudul" style="font-size: 14px; color: #cbd5e1;">Klik dua kali untuk mengubah teks atau seret bagian baru dari menu Tambah di kiri.</p>
                </div>
            </section>
        </div>
    `;

    function loadDesignIntoCanvas(rawData) {
        isLoadingCanvas = true;
        let parsedData = rawData;
        if (typeof rawData === 'string') {
            try {
                parsedData = JSON.parse(rawData);
            } catch (e) {
                parsedData = rawData;
            }
        }

        let loaded = false;
        if (typeof parsedData === 'object' && parsedData !== null && (parsedData.pages || parsedData.components)) {
            const hasPagesContent = Array.isArray(parsedData.pages) && parsedData.pages.length > 0;
            const hasComponentsContent = Array.isArray(parsedData.components) && parsedData.components.length > 0;
            if (hasPagesContent || hasComponentsContent) {
                editor.loadProjectData(parsedData);
                loaded = true;
            }
        } else if (typeof parsedData === 'object' && parsedData !== null && parsedData.html) {
            editor.setComponents(parsedData.html);
            if (parsedData.css) editor.setStyle(parsedData.css);
            loaded = true;
        } else if (typeof parsedData === 'string' && parsedData.trim().startsWith('<')) {
            editor.setComponents(parsedData);
            loaded = true;
        }

        // Pastikan selalu ada root #wedding-invitation agar builder rules & drop zone tidak rusak pada undangan kosong
        const hasRoot = editor.getWrapper()?.find('#wedding-invitation')?.length > 0;
        const hasAnyChild = (editor.getWrapper()?.components()?.length || 0) > 0;
        if (!loaded || (!hasRoot && !hasAnyChild)) {
            editor.setComponents(STARTER_BLANK_HTML);
        }

        normalizeLegacyMediaRules();
        enforceElementRules(editor.getWrapper());
        setTimeout(() => {
            isLoadingCanvas = false;
            clearDirty();
        }, 200);
    }

    // Load initial design data
    loadDesignIntoCanvas(initialDesignData);

    // ==========================================
    // DECORATION (PNG / ORNAMENT) ENGINE
    // ==========================================
    function addDecorationToContainer(src, displayName = 'Dekorasi PNG', targetOverride = null) {
        const containerComp = targetOverride || findEnclosingContainer(editor.getSelected());
        if (!containerComp) {
            showToast('Pilih salah satu Bagian/Kartu terlebih dahulu', 'info');
            return;
        }

        // Pastikan wadah memiliki position: relative agar posisi absolute dekorasi terkunci rapi di dalamnya
        const curStyle = getComponentRuleStyle(containerComp);
        if (!curStyle.position || curStyle.position === 'static') {
            applyStyle(containerComp, { position: 'relative', overflow: 'hidden' });
        }

        const cleanName = escapeHtml(displayName.replace(/\.[^/.]+$/, '').slice(0, 22));
        const safeSrc = escapeHtml(src);
        const decoHtml = `<img data-el-type="decoration" data-gjs-custom-name="✨ ${cleanName}" data-pos-x="10" data-pos-y="10" data-rotate="0" data-flip-x="0" data-flip-y="0" src="${safeSrc}" alt="${cleanName}" style="position: absolute; left: 10%; top: 10%; width: 130px; height: auto; opacity: 0.9; z-index: 25; transform: rotate(0deg) scaleX(1) scaleY(1);">`;

        const added = containerComp.components().add(decoHtml, { at: 0 });
        const decoComp = Array.isArray(added) ? added[0] : added;
        if (decoComp) {
            enforceElementRules(decoComp);
            editor.select(decoComp);
            showToast('✨ Dekorasi PNG ditambahkan! Atur posisinya di panel kanan.');
        }
    }

    function updateDecorationTransform(comp, patch = {}) {
        if (!comp) return;
        const attrs = comp.getAttributes() || {};
        const rotate = patch.rotate !== undefined ? patch.rotate : parseInt(attrs['data-rotate'] || '0', 10) || 0;
        const flipX = patch.flipX !== undefined ? patch.flipX : parseInt(attrs['data-flip-x'] || '0', 10) || 0;
        const flipY = patch.flipY !== undefined ? patch.flipY : parseInt(attrs['data-flip-y'] || '0', 10) || 0;

        comp.addAttributes({
            'data-rotate': String(rotate),
            'data-flip-x': String(flipX),
            'data-flip-y': String(flipY),
        });

        const sx = flipX ? -1 : 1;
        const sy = flipY ? -1 : 1;
        applyStyle(comp, {
            transform: `rotate(${rotate}deg) scaleX(${sx}) scaleY(${sy})`,
        });
    }

    function setDecorationPosition(comp, xPct, yPct) {
        if (!comp) return;
        comp.addAttributes({
            'data-pos-x': String(xPct),
            'data-pos-y': String(yPct),
        });
        applyStyle(
            comp,
            {
                position: 'absolute',
                left: `${xPct}%`,
                top: `${yPct}%`,
            },
            ['right', 'bottom']
        );
    }

    // ==========================================
    // MEDIA PICKER & UPLOAD (GRAPESJS 0.23.9 API)
    // ==========================================
    function openMediaPicker(mode, targetComp = null) {
        const target = targetComp || editor.getSelected();
        editor.AssetManager.open({
            types: ['image'],
            select(asset) {
                const src = typeof asset.getSrc === 'function' ? asset.getSrc() : asset.get('src');
                const name = asset.get('name') || 'Dekorasi PNG';
                if (!src) return;

                if (mode === 'decoration-new') {
                    addDecorationToContainer(src, name, target);
                } else if (mode === 'background') {
                    applyBackgroundImageToComponent(target, src);
                } else {
                    applyImageSource(target, src);
                }
                editor.AssetManager.close();
            },
        });
    }

    function applyImageSource(comp, src) {
        if (!comp || !src) return;
        const role = resolveElementRole(comp);
        if (role === 'image' || role === 'decoration') {
            comp.set('src', src);
            comp.addAttributes({ src });
            showToast(role === 'decoration' ? '✨ Gambar PNG dekorasi diganti!' : '✅ Foto berhasil diganti!');
            renderRightInspector(comp);
        } else if (role === 'section' || role === 'card') {
            applyBackgroundImageToComponent(comp, src);
        }
    }

    function applyBackgroundImageToComponent(comp, src, opacityOverride) {
        if (!comp || !src) return;
        const win = editor.Canvas.getWindow();
        const cs = comp.getEl() && win ? win.getComputedStyle(comp.getEl()) : null;
        const opacity = opacityOverride !== undefined ? opacityOverride : extractOverlayOpacity(comp, cs);

        comp.addAttributes({
            'data-bg-url': src,
            'data-overlay-opacity': String(opacity),
        });

        const bgImageValue =
            opacity > 0
                ? `linear-gradient(rgba(6, 10, 23, ${opacity}), rgba(6, 10, 23, ${Math.min(0.96, opacity + 0.1)})), url("${src}")`
                : `url("${src}")`;

        applyStyle(
            comp,
            {
                'background-image': bgImageValue,
                'background-size': 'cover',
                'background-position': 'center',
                'background-repeat': 'no-repeat',
            },
            ['background']
        );
        showToast('✅ Gambar latar berhasil dipasang!');
        renderRightInspector(comp);
    }

    editor.on('asset:upload:response', (response) => {
        const items = response?.data || [];
        if (Array.isArray(items) && items.length > 0) {
            items.forEach((item) => {
                if (!mediaAssets.some((m) => m.src === item.src)) mediaAssets.unshift(item);
            });
            renderLeftGallery();
            showToast(`✅ ${items.length} file berhasil diunggah!`);
        }
    });

    editor.on('asset:upload:error', () => {
        showToast('❌ Gagal mengunggah file. Pastikan JPG/PNG/WEBP/MP3 maks 5MB.', 'error');
    });

    async function uploadFilesToServer(fileList, onUploaded) {
        if (!fileList || fileList.length === 0) return;
        const formData = new FormData();
        Array.from(fileList).forEach((f) => formData.append('files[]', f));

        showToast('⬆️ Mengunggah file...', 'info');
        try {
            const res = await fetch(uploadUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, Accept: 'application/json' },
                body: formData,
            });
            const json = await res.json();
            if (!res.ok || json.error) {
                showToast('❌ ' + (json.error || 'Gagal upload file'), 'error');
                return;
            }
            const uploaded = json.data || [];
            uploaded.forEach((item) => {
                if (!mediaAssets.some((m) => m.src === item.src)) mediaAssets.unshift(item);
                editor.AssetManager.add(item);
            });
            renderLeftGallery();
            showToast(`✅ ${uploaded.length} file berhasil diunggah!`);
            if (typeof onUploaded === 'function' && uploaded.length > 0) {
                onUploaded(uploaded[0]);
            }
        } catch (err) {
            console.error(err);
            showToast('❌ Terjadi kesalahan koneksi saat upload.', 'error');
        }
    }

    // ==========================================
    // LEFT GALLERY PANEL (FOTO / BG / DEKORASI PNG)
    // ==========================================
    function renderLeftGallery() {
        const grid = document.getElementById('left-gallery-grid');
        if (!grid) return;

        const imagesOnly = mediaAssets.filter((m) => m.type !== 'audio');
        if (imagesOnly.length === 0) {
            grid.innerHTML = `
                <div class="col-span-2 text-center py-6 px-3 text-[11px] text-slate-500 border border-dashed border-slate-800 rounded-xl">
                    Belum ada foto/PNG diunggah. Klik <strong>Upload Foto / PNG</strong> di atas.
                </div>
            `;
            return;
        }

        grid.innerHTML = '';
        imagesOnly.forEach((item) => {
            const safeSrc = escapeHtml(item.src);
            const safeName = escapeHtml(item.name || 'Media');
            const card = document.createElement('div');
            card.className = 'group relative rounded-xl overflow-hidden border border-slate-800 bg-slate-950 hover:border-rose-500 transition';
            card.innerHTML = `
                <div class="aspect-square overflow-hidden flex items-center justify-center" style="background-color: #111827; background-image: linear-gradient(45deg, #1f2937 25%, transparent 25%), linear-gradient(-45deg, #1f2937 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #1f2937 75%), linear-gradient(-45deg, transparent 75%, #1f2937 75%); background-size: 12px 12px; background-position: 0 0, 0 6px, 6px -6px, -6px 0px;">
                    <img src="${safeSrc}" alt="${safeName}" class="w-full h-full object-contain group-hover:scale-105 transition duration-200">
                </div>
                <div class="p-1.5 bg-slate-950/95">
                    <div class="text-[10px] text-slate-300 truncate font-medium mb-1" title="${safeName}">${safeName}</div>
                    <div class="grid grid-cols-3 gap-1">
                        <button type="button" data-action="foto" class="py-1 rounded bg-rose-600 hover:bg-rose-500 text-white text-[9px] font-semibold transition" title="Ganti foto yang sedang dipilih">Foto</button>
                        <button type="button" data-action="bg" class="py-1 rounded bg-slate-800 hover:bg-slate-700 text-slate-200 text-[9px] font-semibold transition" title="Pasang jadi Background bagian/kartu">BG</button>
                        <button type="button" data-action="deco" class="py-1 rounded bg-fuchsia-700/80 hover:bg-fuchsia-600 text-white text-[9px] font-semibold transition" title="Tambahkan sebagai Dekorasi PNG melayang">✨Dekor</button>
                    </div>
                </div>
            `;

            card.querySelector('[data-action="foto"]').addEventListener('click', () => {
                const sel = editor.getSelected();
                const role = sel ? resolveElementRole(sel) : null;
                if (!sel || (role !== 'image' && role !== 'decoration')) {
                    showToast('Pilih elemen Foto atau Dekorasi di layar terlebih dahulu', 'info');
                    return;
                }
                applyImageSource(sel, item.src);
            });

            card.querySelector('[data-action="bg"]').addEventListener('click', () => {
                const containerTarget = findEnclosingContainer(editor.getSelected());
                if (!containerTarget) {
                    showToast('Pilih Bagian atau Kartu di layar terlebih dahulu', 'info');
                    return;
                }
                applyBackgroundImageToComponent(containerTarget, item.src);
            });

            card.querySelector('[data-action="deco"]').addEventListener('click', () => {
                const containerTarget = findEnclosingContainer(editor.getSelected());
                addDecorationToContainer(item.src, item.name || 'Dekorasi PNG', containerTarget);
            });

            grid.appendChild(card);
        });
    }

    // ==========================================
    // BREADCRUMBS (TOP OF CANVAS)
    // ==========================================
    function renderBreadcrumbs(comp) {
        const containerEl = document.getElementById('breadcrumb-items');
        if (!containerEl) return;
        if (!comp || comp === editor.getWrapper()) {
            containerEl.innerHTML =
                '<span class="italic text-slate-500 text-[11px]">Klik elemen di layar atau pilih dari panel Lapisan di kiri</span>';
            return;
        }

        const trail = [];
        let curr = comp;
        while (curr && curr !== editor.getWrapper()) {
            trail.unshift(curr);
            curr = curr.parent();
        }

        containerEl.innerHTML = '';
        trail.forEach((node, idx) => {
            const isLast = idx === trail.length - 1;
            const pill = document.createElement('button');
            pill.type = 'button';
            pill.className = 'breadcrumb-pill ' + (isLast ? 'active' : '');
            pill.textContent = getFriendlyName(node);
            pill.addEventListener('click', () => editor.select(node));
            containerEl.appendChild(pill);

            if (!isLast) {
                const sep = document.createElement('span');
                sep.className = 'text-slate-600 text-[10px]';
                sep.textContent = '›';
                containerEl.appendChild(sep);
            }
        });
    }

    // ==========================================
    // ROLE-BASED RIGHT INSPECTOR (CONTEXTUAL FIGMA PANEL)
    // ==========================================
    function renderRightInspector(comp) {
        const emptyState = document.getElementById('inspector-empty');
        const activePanel = document.getElementById('inspector-active');
        if (!emptyState || !activePanel) return;

        if (!comp || comp === editor.getWrapper()) {
            emptyState.classList.remove('hidden');
            activePanel.classList.add('hidden');
            return;
        }

        emptyState.classList.add('hidden');
        activePanel.classList.remove('hidden');

        const role = resolveElementRole(comp);
        const meta = ROLE_META[role] || ROLE_META.card;
        const el = comp.getEl();
        const win = editor.Canvas.getWindow();
        const cs = el && win ? win.getComputedStyle(el) : null;
        const styles = getComponentRuleStyle(comp);
        const attrs = comp.getAttributes() || {};

        // 1. Header Name + Role Badge + Action Buttons
        const nameEl = document.getElementById('insp-element-name');
        const roleBadge = document.getElementById('insp-role-badge');
        if (nameEl) nameEl.textContent = getFriendlyName(comp, role);
        if (roleBadge) {
            roleBadge.textContent = meta.badge;
            roleBadge.className = `px-2 py-0.5 rounded-full text-[10px] font-semibold border shrink-0 ${meta.badgeClass}`;
        }

        const parentBtn = document.getElementById('insp-btn-parent');
        const cloneBtn = document.getElementById('insp-btn-clone');
        const deleteBtn = document.getElementById('insp-btn-delete');
        const isRoot = role === 'root';
        const hasParent = comp.parent() && comp.parent() !== editor.getWrapper();
        if (parentBtn) {
            parentBtn.disabled = !hasParent;
            parentBtn.classList.toggle('opacity-40', !hasParent);
        }
        if (cloneBtn) {
            cloneBtn.disabled = isRoot;
            cloneBtn.classList.toggle('opacity-40', isRoot);
        }
        if (deleteBtn) {
            deleteBtn.disabled = isRoot;
            deleteBtn.classList.toggle('opacity-40', isRoot);
        }

        // VISIBILITY MATRIX BERDASARKAN BUILDER RULES:
        const showContainerTools = role === 'section' || role === 'card';
        const showDecoration = role === 'decoration';
        const showImage = role === 'image';
        const showShape = role === 'shape';
        const showLink = role === 'button';
        const showTypography = role === 'text' || role === 'button'; // HANYA text & button! Induk (root/section/card) TIDAK boleh ubah font!
        const showBackground = role === 'root' || role === 'section' || role === 'card' || role === 'button';
        const showBgImageControls = role === 'section' || role === 'card';
        const showSpacingBorder = role === 'section' || role === 'card' || role === 'button' || role === 'image' || role === 'text';

        document.getElementById('insp-sec-container')?.classList.toggle('hidden', !showContainerTools);
        document.getElementById('insp-sec-decoration')?.classList.toggle('hidden', !showDecoration);
        document.getElementById('insp-sec-image')?.classList.toggle('hidden', !showImage);
        document.getElementById('insp-sec-shape')?.classList.toggle('hidden', !showShape);
        document.getElementById('insp-sec-link')?.classList.toggle('hidden', !showLink);
        document.getElementById('insp-sec-typography')?.classList.toggle('hidden', !showTypography);
        document.getElementById('insp-sec-background')?.classList.toggle('hidden', !showBackground);
        document.getElementById('insp-bg-image-block')?.classList.toggle('hidden', !showBgImageControls);
        document.getElementById('insp-sec-spacing')?.classList.toggle('hidden', !showSpacingBorder);

        // Populate Decoration PNG Inspector
        if (showDecoration) {
            const src = comp.get('src') || attrs.src || '';
            const preview = document.getElementById('insp-deco-preview');
            if (preview) preview.src = src;

            const posX = parseInt(attrs['data-pos-x'] ?? styles['left'] ?? '10', 10) || 0;
            const posY = parseInt(attrs['data-pos-y'] ?? styles['top'] ?? '10', 10) || 0;
            const widthPx = parseInt(styles['width'] || cs?.width || '120', 10) || 120;
            const rotate = parseInt(attrs['data-rotate'] || '0', 10) || 0;
            const opacityPct = Math.round((parseFloat(styles['opacity'] || cs?.opacity || '1') || 1) * 100);
            const zIndex = parseInt(styles['z-index'] || cs?.zIndex || '25', 10) || 25;

            const setVal = (id, v) => { const n = document.getElementById(id); if (n) n.value = v; };
            const setTxt = (id, t) => { const n = document.getElementById(id); if (n) n.textContent = t; };

            setVal('insp-deco-x', posX); setTxt('insp-deco-x-val', `${posX}%`);
            setVal('insp-deco-y', posY); setTxt('insp-deco-y-val', `${posY}%`);
            setVal('insp-deco-width', Math.min(420, Math.max(30, widthPx))); setTxt('insp-deco-width-val', `${widthPx}px`);
            setVal('insp-deco-rotate', rotate); setTxt('insp-deco-rotate-val', `${rotate}°`);
            setVal('insp-deco-opacity', opacityPct); setTxt('insp-deco-opacity-val', `${opacityPct}%`);

            const btnBack = document.getElementById('insp-deco-z-back');
            const btnFront = document.getElementById('insp-deco-z-front');
            const isBehind = zIndex < 10;
            btnBack?.classList.toggle('bg-fuchsia-600', isBehind);
            btnBack?.classList.toggle('text-white', isBehind);
            btnFront?.classList.toggle('bg-fuchsia-600', !isBehind);
            btnFront?.classList.toggle('text-white', !isBehind);

            const isFlipX = parseInt(attrs['data-flip-x'] || '0', 10) === 1;
            const isFlipY = parseInt(attrs['data-flip-y'] || '0', 10) === 1;
            const btnFlipX = document.getElementById('insp-deco-flip-x');
            const btnFlipY = document.getElementById('insp-deco-flip-y');
            btnFlipX?.classList.toggle('bg-fuchsia-600', isFlipX);
            btnFlipX?.classList.toggle('text-white', isFlipX);
            btnFlipY?.classList.toggle('bg-fuchsia-600', isFlipY);
            btnFlipY?.classList.toggle('text-white', isFlipY);
        }

        // Populate Image Inspector
        if (showImage) {
            const src = comp.get('src') || attrs.src || '';
            const preview = document.getElementById('insp-img-preview');
            const urlInput = document.getElementById('insp-img-url');
            const fitSelect = document.getElementById('insp-img-fit');
            const heightInput = document.getElementById('insp-img-height');
            if (preview) preview.src = src;
            if (urlInput) urlInput.value = src;
            if (fitSelect) fitSelect.value = styles['object-fit'] || cs?.objectFit || 'cover';
            if (heightInput) {
                const h = parseInt(styles['height'] || cs?.height || '160', 10);
                heightInput.value = Number.isNaN(h) ? '' : h;
            }
        }

        // Populate Shape Inspector
        if (showShape) {
            const shapeHex = rgbToHex(styles['background-color'] || cs?.backgroundColor) || '#debc78';
            const shapeW = styles['width'] || '80px';
            const shapeH = parseInt(styles['height'] || cs?.height || '2', 10) || 2;
            const shapeRad = parseInt(styles['border-radius'] || cs?.borderRadius || '0', 10) || 0;
            const shapeOp = Math.round((parseFloat(styles['opacity'] || cs?.opacity || '1') || 1) * 100);

            const sc = document.getElementById('insp-shape-color');
            const shHex = document.getElementById('insp-shape-color-hex');
            const sw = document.getElementById('insp-shape-width');
            const sh = document.getElementById('insp-shape-height');
            const sr = document.getElementById('insp-shape-radius');
            const so = document.getElementById('insp-shape-opacity');
            const soVal = document.getElementById('insp-shape-opacity-val');

            if (sc) sc.value = shapeHex;
            if (shHex) shHex.value = shapeHex;
            if (sw) sw.value = shapeW;
            if (sh) sh.value = shapeH;
            if (sr) sr.value = Math.min(100, shapeRad);
            if (so) so.value = shapeOp;
            if (soVal) soVal.textContent = `${shapeOp}%`;
        }

        // Populate Link Inspector
        if (showLink) {
            const hrefInput = document.getElementById('insp-link-href');
            if (hrefInput) hrefInput.value = attrs.href || '';
        }

        // Populate Typography Inspector (ONLY text & button)
        if (showTypography) {
            const fontSelect = document.getElementById('insp-font-family');
            if (fontSelect) {
                const rawFont = (styles['font-family'] || cs?.fontFamily || '').toLowerCase();
                let matched = '';
                for (const opt of fontSelect.options) {
                    if (!opt.value) continue;
                    const primary = opt.value.split(',')[0].replace(/['"]/g, '').trim().toLowerCase();
                    if (rawFont.includes(primary)) {
                        matched = opt.value;
                        break;
                    }
                }
                fontSelect.value = matched;
            }

            const sizeVal = parseInt(styles['font-size'] || cs?.fontSize || '16', 10) || 16;
            const sizeSlider = document.getElementById('insp-font-size-slider');
            const sizeNum = document.getElementById('insp-font-size-num');
            if (sizeSlider) sizeSlider.value = Math.min(72, Math.max(10, sizeVal));
            if (sizeNum) sizeNum.value = sizeVal;

            const weightSelect = document.getElementById('insp-font-weight');
            if (weightSelect) {
                const w = String(styles['font-weight'] || cs?.fontWeight || '400');
                weightSelect.value = ['300', '400', '500', '600', '700', '800'].includes(w) ? w : '400';
            }

            const lhSelect = document.getElementById('insp-line-height');
            if (lhSelect) {
                const lh = styles['line-height'] || '';
                lhSelect.value = ['1.1', '1.3', '1.5', '1.8', '2'].includes(lh) ? lh : '';
            }

            const textHex = rgbToHex(styles['color'] || cs?.color) || '#ffffff';
            const colorPicker = document.getElementById('insp-text-color');
            const colorHex = document.getElementById('insp-text-color-hex');
            if (colorPicker) colorPicker.value = textHex;
            if (colorHex) colorHex.value = textHex;

            const align = styles['text-align'] || cs?.textAlign || 'center';
            document.querySelectorAll('[data-align-btn]').forEach((btn) => {
                const active = btn.getAttribute('data-align-btn') === align;
                btn.classList.toggle('bg-rose-600', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('text-slate-400', !active);
            });

            const isItalic = (styles['font-style'] || cs?.fontStyle) === 'italic';
            const italicBtn = document.getElementById('insp-btn-italic');
            if (italicBtn) {
                italicBtn.classList.toggle('bg-rose-600', isItalic);
                italicBtn.classList.toggle('text-white', isItalic);
            }
        }

        // Populate Background Inspector
        if (showBackground) {
            const bgHex = rgbToHex(styles['background-color'] || cs?.backgroundColor);
            const bgPicker = document.getElementById('insp-bg-color');
            const bgHexInput = document.getElementById('insp-bg-color-hex');
            if (bgPicker) bgPicker.value = bgHex || '#0b1329';
            if (bgHexInput) bgHexInput.value = bgHex || 'transparan';

            if (showBgImageControls) {
                const bgUrl = extractBgImageUrl(comp, cs);
                const bgImgBox = document.getElementById('insp-bg-img-active');
                const bgImgThumb = document.getElementById('insp-bg-img-thumb');
                const overlaySlider = document.getElementById('insp-bg-overlay-slider');
                const overlayValLabel = document.getElementById('insp-bg-overlay-val');

                if (bgImgBox) bgImgBox.classList.toggle('hidden', !bgUrl);
                if (bgImgThumb && bgUrl) bgImgThumb.src = bgUrl;

                const pct = Math.round(extractOverlayOpacity(comp, cs) * 100);
                if (overlaySlider) overlaySlider.value = pct;
                if (overlayValLabel) overlayValLabel.textContent = `${pct}%`;
            }
        }

        // Populate Spacing & Border Inspector
        if (showSpacingBorder) {
            const padY = parseInt(styles['padding-top'] || cs?.paddingTop || '0', 10) || 0;
            const padX = parseInt(styles['padding-left'] || cs?.paddingLeft || '0', 10) || 0;
            const radius = parseInt(styles['border-radius'] || cs?.borderRadius || '0', 10) || 0;
            const borderW = parseInt(styles['border-width'] || cs?.borderTopWidth || '0', 10) || 0;
            const borderHex = rgbToHex(styles['border-color'] || cs?.borderTopColor) || '#c59b43';

            const setVal = (id, v) => { const n = document.getElementById(id); if (n) n.value = v; };
            const setTxt = (id, t) => { const n = document.getElementById(id); if (n) n.textContent = t; };

            setVal('insp-pad-y', Math.min(120, Math.max(0, padY))); setTxt('insp-pad-y-val', `${padY}px`);
            setVal('insp-pad-x', Math.min(80, Math.max(0, padX))); setTxt('insp-pad-x-val', `${padX}px`);
            setVal('insp-radius', Math.min(100, Math.max(0, radius))); setTxt('insp-radius-val', radius >= 999 ? 'Bulat' : `${radius}px`);
            setVal('insp-border-w', Math.min(8, Math.max(0, borderW)));
            setVal('insp-border-color', borderHex);
        }
    }

    // ==========================================
    // CANVAS SELECTION & EVENTS
    // ==========================================
    editor.on('component:selected', (comp) => {
        renderBreadcrumbs(comp);
        renderRightInspector(comp);

        const el = comp?.getEl();
        if (el && typeof el.scrollIntoView === 'function') {
            el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        const role = resolveElementRole(comp);
        if (role === 'image' || role === 'decoration') {
            comp.set('toolbar', [
                {
                    id: 'custom-img-pick',
                    label: role === 'decoration' ? '✨ Ganti PNG' : '🖼️ Ganti Foto',
                    command: () => openMediaPicker('image', comp),
                },
                { command: 'tlb-move', label: '✥' },
                { command: 'tlb-clone', label: '📋' },
                { command: 'tlb-delete', label: '🗑️' },
            ]);
        }
    });

    editor.on('component:deselected', () => {
        if (!editor.getSelected()) {
            renderBreadcrumbs(null);
            renderRightInspector(null);
        }
    });

    editor.on('component:dblclick', (comp) => {
        if (!comp) return;
        const role = resolveElementRole(comp);
        if (role === 'image' || role === 'decoration') {
            openMediaPicker('image', comp);
        }
    });

    editor.on('component:add', (comp) => {
        enforceElementRules(comp);
        if (resolveElementRole(comp) === 'decoration') {
            const parent = comp.parent();
            if (parent && parent !== editor.getWrapper()) {
                const pStyle = getComponentRuleStyle(parent);
                if (!pStyle.position || pStyle.position === 'static') {
                    applyStyle(parent, { position: 'relative', overflow: 'hidden' });
                }
            }
        }
        markDirty();
    });

    editor.on('component:remove', () => {
        markDirty();
    });

    editor.on('component:update:content', () => {
        markDirty();
    });

    // ==========================================
    // BIND ALL INSPECTOR EVENTS
    // ==========================================
    function bindInspectorEvents() {
        const on = (id, event, fn) => {
            const el = document.getElementById(id);
            if (el) el.addEventListener(event, fn);
        };

        // Header actions
        on('insp-btn-parent', 'click', () => {
            const sel = editor.getSelected();
            if (sel && sel.parent() && sel.parent() !== editor.getWrapper()) {
                editor.select(sel.parent());
            }
        });
        on('insp-btn-clone', 'click', () => {
            const sel = editor.getSelected();
            if (!sel || resolveElementRole(sel) === 'root') return;
            const cloned = sel.clone();
            const parent = sel.parent();
            if (parent) {
                const idx = parent.components().indexOf(sel);
                parent.components().add(cloned, { at: idx + 1 });
                enforceElementRules(cloned);
                editor.select(cloned);
                showToast('📋 Elemen diduplikasi');
            }
        });
        on('insp-btn-delete', 'click', () => {
            const sel = editor.getSelected();
            if (!sel || resolveElementRole(sel) === 'root') return;
            const parent = sel.parent();
            sel.remove();
            if (parent && parent !== editor.getWrapper()) editor.select(parent);
            else {
                renderBreadcrumbs(null);
                renderRightInspector(null);
            }
            showToast('🗑️ Elemen dihapus');
        });

        // Container Tools (Add PNG Decoration to Section / Card)
        on('insp-btn-add-deco-gallery', 'click', () => {
            openMediaPicker('decoration-new', findEnclosingContainer(editor.getSelected()));
        });
        on('insp-upload-deco-new-input', 'change', (e) => {
            const containerTarget = findEnclosingContainer(editor.getSelected());
            uploadFilesToServer(e.target.files, (asset) => {
                if (asset?.src) addDecorationToContainer(asset.src, asset.name || 'Dekorasi PNG', containerTarget);
            });
            e.target.value = '';
        });

        // Decoration PNG Controls (Position 9-point, X/Y, Width, Rotate, Flip, Opacity, Z-Index)
        on('insp-deco-btn-pick', 'click', () => openMediaPicker('image'));
        on('insp-deco-upload-input', 'change', (e) => {
            const sel = editor.getSelected();
            uploadFilesToServer(e.target.files, (asset) => {
                if (sel && asset?.src) applyImageSource(sel, asset.src);
            });
            e.target.value = '';
        });

        document.querySelectorAll('[data-deco-preset]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const sel = editor.getSelected();
                if (!sel) return;
                const [x, y] = btn.getAttribute('data-deco-preset').split(',').map((v) => parseInt(v, 10));
                setDecorationPosition(sel, x, y);
                renderRightInspector(sel);
            });
        });

        on('insp-deco-x', 'input', (e) => {
            const sel = editor.getSelected();
            if (!sel) return;
            const x = parseInt(e.target.value, 10) || 0;
            const y = parseInt(document.getElementById('insp-deco-y')?.value || '0', 10) || 0;
            const lbl = document.getElementById('insp-deco-x-val');
            if (lbl) lbl.textContent = `${x}%`;
            setDecorationPosition(sel, x, y);
        });
        on('insp-deco-y', 'input', (e) => {
            const sel = editor.getSelected();
            if (!sel) return;
            const x = parseInt(document.getElementById('insp-deco-x')?.value || '0', 10) || 0;
            const y = parseInt(e.target.value, 10) || 0;
            const lbl = document.getElementById('insp-deco-y-val');
            if (lbl) lbl.textContent = `${y}%`;
            setDecorationPosition(sel, x, y);
        });
        on('insp-deco-width', 'input', (e) => {
            const sel = editor.getSelected();
            const w = parseInt(e.target.value, 10) || 120;
            const lbl = document.getElementById('insp-deco-width-val');
            if (lbl) lbl.textContent = `${w}px`;
            applyStyle(sel, { width: `${w}px`, height: 'auto' });
        });
        on('insp-deco-rotate', 'input', (e) => {
            const sel = editor.getSelected();
            const deg = parseInt(e.target.value, 10) || 0;
            const lbl = document.getElementById('insp-deco-rotate-val');
            if (lbl) lbl.textContent = `${deg}°`;
            updateDecorationTransform(sel, { rotate: deg });
        });
        on('insp-deco-flip-x', 'click', () => {
            const sel = editor.getSelected();
            if (!sel) return;
            const cur = parseInt(sel.getAttributes()?.['data-flip-x'] || '0', 10);
            updateDecorationTransform(sel, { flipX: cur ? 0 : 1 });
            renderRightInspector(sel);
        });
        on('insp-deco-flip-y', 'click', () => {
            const sel = editor.getSelected();
            if (!sel) return;
            const cur = parseInt(sel.getAttributes()?.['data-flip-y'] || '0', 10);
            updateDecorationTransform(sel, { flipY: cur ? 0 : 1 });
            renderRightInspector(sel);
        });
        on('insp-deco-opacity', 'input', (e) => {
            const sel = editor.getSelected();
            const pct = parseInt(e.target.value, 10) || 100;
            const lbl = document.getElementById('insp-deco-opacity-val');
            if (lbl) lbl.textContent = `${pct}%`;
            applyStyle(sel, { opacity: String((pct / 100).toFixed(2)) });
        });
        on('insp-deco-z-back', 'click', () => {
            const sel = editor.getSelected();
            if (!sel) return;
            applyStyle(sel, { 'z-index': '1' });
            renderRightInspector(sel);
            showToast('⬇️ Dekorasi dipindah ke belakang teks');
        });
        on('insp-deco-z-front', 'click', () => {
            const sel = editor.getSelected();
            if (!sel) return;
            applyStyle(sel, { 'z-index': '25' });
            renderRightInspector(sel);
            showToast('⬆️ Dekorasi dipindah ke depan teks');
        });

        // Image controls
        on('insp-btn-pick-img', 'click', () => openMediaPicker('image'));
        on('insp-upload-img-input', 'change', (e) => {
            const sel = editor.getSelected();
            uploadFilesToServer(e.target.files, (asset) => {
                if (sel && asset?.src) applyImageSource(sel, asset.src);
            });
            e.target.value = '';
        });
        on('insp-img-url', 'change', (e) => {
            const sel = editor.getSelected();
            if (sel && e.target.value.trim()) applyImageSource(sel, e.target.value.trim());
        });
        on('insp-img-fit', 'change', (e) => applyStyle(editor.getSelected(), { 'object-fit': e.target.value }));
        on('insp-img-height', 'input', (e) => {
            const v = parseInt(e.target.value, 10);
            if (!Number.isNaN(v) && v > 0) applyStyle(editor.getSelected(), { height: `${v}px` });
        });
        on('insp-btn-img-circle', 'click', () => {
            const sel = editor.getSelected();
            if (!sel) return;
            applyStyle(sel, { 'border-radius': '9999px', width: '140px', height: '140px', 'object-fit': 'cover' });
            renderRightInspector(sel);
        });
        on('insp-btn-img-rounded', 'click', () => {
            const sel = editor.getSelected();
            if (!sel) return;
            applyStyle(sel, { 'border-radius': '16px', width: '100%', 'object-fit': 'cover' });
            renderRightInspector(sel);
        });

        // Shape controls
        on('insp-shape-color', 'input', (e) => {
            applyStyle(editor.getSelected(), { 'background-color': e.target.value }, ['background']);
            const h = document.getElementById('insp-shape-color-hex');
            if (h) h.value = e.target.value;
        });
        on('insp-shape-color-hex', 'change', (e) => {
            const v = e.target.value.trim();
            if (!/^#[0-9a-f]{3,6}$/i.test(v)) return;
            applyStyle(editor.getSelected(), { 'background-color': v }, ['background']);
            const p = document.getElementById('insp-shape-color');
            if (p) p.value = rgbToHex(v) || v;
        });
        on('insp-shape-width', 'change', (e) => {
            const v = e.target.value.trim();
            if (v) applyStyle(editor.getSelected(), { width: /^\d+$/.test(v) ? `${v}px` : v });
        });
        on('insp-shape-height', 'input', (e) => {
            const v = parseInt(e.target.value, 10);
            if (!Number.isNaN(v) && v > 0) applyStyle(editor.getSelected(), { height: `${v}px` });
        });
        on('insp-shape-radius', 'input', (e) => {
            const v = parseInt(e.target.value, 10) || 0;
            applyStyle(editor.getSelected(), { 'border-radius': `${v}px` });
        });
        on('insp-shape-opacity', 'input', (e) => {
            const pct = parseInt(e.target.value, 10) || 100;
            const lbl = document.getElementById('insp-shape-opacity-val');
            if (lbl) lbl.textContent = `${pct}%`;
            applyStyle(editor.getSelected(), { opacity: String((pct / 100).toFixed(2)) });
        });

        // Link controls
        on('insp-link-href', 'change', (e) => {
            const sel = editor.getSelected();
            if (sel) {
                sel.addAttributes({ href: e.target.value.trim() || '#' });
                showToast('🔗 Link tombol diperbarui');
            }
        });

        // Typography controls
        on('insp-font-family', 'change', (e) => applyStyle(editor.getSelected(), { 'font-family': e.target.value || null }));
        const updateFontSize = (val) => {
            const sel = editor.getSelected();
            const px = parseInt(val, 10);
            if (!sel || Number.isNaN(px) || px < 8) return;
            applyStyle(sel, { 'font-size': `${px}px` });
            const slider = document.getElementById('insp-font-size-slider');
            const num = document.getElementById('insp-font-size-num');
            if (slider) slider.value = Math.min(72, Math.max(10, px));
            if (num) num.value = px;
        };
        on('insp-font-size-slider', 'input', (e) => updateFontSize(e.target.value));
        on('insp-font-size-num', 'input', (e) => updateFontSize(e.target.value));
        on('insp-font-weight', 'change', (e) => applyStyle(editor.getSelected(), { 'font-weight': e.target.value }));
        on('insp-line-height', 'change', (e) => applyStyle(editor.getSelected(), { 'line-height': e.target.value || null }));
        on('insp-text-color', 'input', (e) => {
            applyStyle(editor.getSelected(), { color: e.target.value });
            const h = document.getElementById('insp-text-color-hex');
            if (h) h.value = e.target.value;
        });
        on('insp-text-color-hex', 'change', (e) => {
            const val = e.target.value.trim();
            if (!/^#[0-9a-f]{3,6}$/i.test(val)) return;
            applyStyle(editor.getSelected(), { color: val });
            const p = document.getElementById('insp-text-color');
            if (p) p.value = rgbToHex(val) || val;
        });
        document.querySelectorAll('[data-align-btn]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const sel = editor.getSelected();
                if (!sel) return;
                applyStyle(sel, { 'text-align': btn.getAttribute('data-align-btn') });
                renderRightInspector(sel);
            });
        });
        on('insp-btn-italic', 'click', () => {
            const sel = editor.getSelected();
            if (!sel) return;
            const win = editor.Canvas.getWindow();
            const cs = sel.getEl() && win ? win.getComputedStyle(sel.getEl()) : null;
            const isItalic = (getComponentRuleStyle(sel)['font-style'] || cs?.fontStyle) === 'italic';
            applyStyle(sel, { 'font-style': isItalic ? 'normal' : 'italic' });
            renderRightInspector(sel);
        });

        // Background controls
        on('insp-bg-color', 'input', (e) => {
            applyStyle(editor.getSelected(), { 'background-color': e.target.value }, ['background']);
            const h = document.getElementById('insp-bg-color-hex');
            if (h) h.value = e.target.value;
        });
        on('insp-bg-color-hex', 'change', (e) => {
            const sel = editor.getSelected();
            const val = e.target.value.trim();
            if (!sel) return;
            if (val === 'transparent' || val === 'transparan' || val === '') {
                applyStyle(sel, { 'background-color': 'transparent' }, ['background']);
                return;
            }
            if (!/^#[0-9a-f]{3,6}$/i.test(val)) return;
            applyStyle(sel, { 'background-color': val }, ['background']);
            const p = document.getElementById('insp-bg-color');
            if (p) p.value = rgbToHex(val) || val;
        });
        on('insp-btn-bg-transparent', 'click', () => {
            const sel = editor.getSelected();
            if (!sel) return;
            applyStyle(sel, { 'background-color': 'transparent' }, ['background']);
            renderRightInspector(sel);
        });
        on('insp-btn-pick-bg', 'click', () => openMediaPicker('background'));
        on('insp-upload-bg-input', 'change', (e) => {
            const sel = editor.getSelected();
            uploadFilesToServer(e.target.files, (asset) => {
                if (sel && asset?.src) applyBackgroundImageToComponent(sel, asset.src);
            });
            e.target.value = '';
        });
        on('insp-btn-remove-bg-img', 'click', () => {
            const sel = editor.getSelected();
            if (!sel) return;
            sel.removeAttributes(['data-bg-url', 'data-overlay-opacity']);
            applyStyle(sel, {}, ['background', 'background-image', 'background-size', 'background-position', 'background-repeat']);
            showToast('🗑️ Gambar latar dihapus');
            renderRightInspector(sel);
        });
        on('insp-bg-overlay-slider', 'input', (e) => {
            const sel = editor.getSelected();
            if (!sel) return;
            const win = editor.Canvas.getWindow();
            const cs = sel.getEl() && win ? win.getComputedStyle(sel.getEl()) : null;
            const bgUrl = extractBgImageUrl(sel, cs);
            const pct = parseInt(e.target.value, 10) || 0;
            const label = document.getElementById('insp-bg-overlay-val');
            if (label) label.textContent = `${pct}%`;
            if (!bgUrl) return;
            const op = Number((pct / 100).toFixed(2));
            sel.addAttributes({ 'data-bg-url': bgUrl, 'data-overlay-opacity': String(op) });
            const bgVal =
                op > 0
                    ? `linear-gradient(rgba(6, 10, 23, ${op}), rgba(6, 10, 23, ${Math.min(0.96, op + 0.1)})), url("${bgUrl}")`
                    : `url("${bgUrl}")`;
            applyStyle(
                sel,
                {
                    'background-image': bgVal,
                    'background-size': 'cover',
                    'background-position': 'center',
                    'background-repeat': 'no-repeat',
                },
                ['background']
            );
        });

        // Spacing & Border controls
        on('insp-pad-y', 'input', (e) => {
            const sel = editor.getSelected();
            if (!sel) return;
            const v = parseInt(e.target.value, 10) || 0;
            const lbl = document.getElementById('insp-pad-y-val');
            if (lbl) lbl.textContent = `${v}px`;
            const cur = getComponentRuleStyle(sel);
            const win = editor.Canvas.getWindow();
            const cs = sel.getEl() && win ? win.getComputedStyle(sel.getEl()) : null;
            const patch = { 'padding-top': `${v}px`, 'padding-bottom': `${v}px` };
            if (cur['padding'] && !cur['padding-left'] && cs) {
                patch['padding-left'] = cs.paddingLeft;
                patch['padding-right'] = cs.paddingRight;
            }
            applyStyle(sel, patch, ['padding']);
        });
        on('insp-pad-x', 'input', (e) => {
            const sel = editor.getSelected();
            if (!sel) return;
            const v = parseInt(e.target.value, 10) || 0;
            const lbl = document.getElementById('insp-pad-x-val');
            if (lbl) lbl.textContent = `${v}px`;
            const cur = getComponentRuleStyle(sel);
            const win = editor.Canvas.getWindow();
            const cs = sel.getEl() && win ? win.getComputedStyle(sel.getEl()) : null;
            const patch = { 'padding-left': `${v}px`, 'padding-right': `${v}px` };
            if (cur['padding'] && !cur['padding-top'] && cs) {
                patch['padding-top'] = cs.paddingTop;
                patch['padding-bottom'] = cs.paddingBottom;
            }
            applyStyle(sel, patch, ['padding']);
        });
        on('insp-radius', 'input', (e) => {
            const v = parseInt(e.target.value, 10) || 0;
            const lbl = document.getElementById('insp-radius-val');
            if (lbl) lbl.textContent = `${v}px`;
            applyStyle(editor.getSelected(), { 'border-radius': `${v}px` });
        });
        on('insp-border-w', 'input', (e) => {
            const w = parseInt(e.target.value, 10) || 0;
            const color = document.getElementById('insp-border-color')?.value || '#c59b43';
            if (w === 0) applyStyle(editor.getSelected(), { 'border-width': '0px', 'border-style': 'none' }, ['border']);
            else applyStyle(editor.getSelected(), { 'border-width': `${w}px`, 'border-style': 'solid', 'border-color': color }, ['border']);
        });
        on('insp-border-color', 'input', (e) => {
            const bwInput = document.getElementById('insp-border-w');
            let w = parseInt(bwInput?.value || '0', 10) || 0;
            if (w === 0) {
                w = 1;
                if (bwInput) bwInput.value = 1;
            }
            applyStyle(editor.getSelected(), { 'border-width': `${w}px`, 'border-style': 'solid', 'border-color': e.target.value }, ['border']);
        });

        // Left Gallery Direct Upload
        on('left-gallery-upload-input', 'change', (e) => {
            uploadFilesToServer(e.target.files);
            e.target.value = '';
        });
    }

    // ==========================================
    // SYNCHRONIZED BLOCKS FOLLOWING BUILDER RULES
    // ==========================================
    const bm = editor.BlockManager;

    // 1. Dekorasi PNG & Shape
    bm.add('deco-corner-ornament', {
        label: '<div class="text-xl mb-1">✨</div><div>Ornamen Sudut</div>',
        category: 'Dekorasi PNG & Shape',
        content: `<img data-el-type="decoration" data-gjs-custom-name="✨ Ornamen Sudut" data-pos-x="0" data-pos-y="0" data-rotate="0" data-flip-x="0" data-flip-y="0" src="${DEFAULT_ORNAMENT_SVG}" alt="Ornamen" style="position: absolute; left: 0%; top: 0%; width: 120px; height: auto; opacity: 0.85; z-index: 25; transform: rotate(0deg) scaleX(1) scaleY(1);">`,
    });

    bm.add('shape-divider', {
        label: '<div class="text-xl mb-1">➖</div><div>Garis Emas</div>',
        category: 'Dekorasi PNG & Shape',
        content: `<div data-el-type="shape" data-gjs-custom-name="🔷 Garis Pemisah" style="width: 100px; height: 2px; background-color: #debc78; border-radius: 9999px; opacity: 0.85; margin-left: auto; margin-right: auto; margin-top: 12px; margin-bottom: 12px;"></div>`,
    });

    bm.add('shape-box', {
        label: '<div class="text-xl mb-1">🔷</div><div>Kotak Aksen</div>',
        category: 'Dekorasi PNG & Shape',
        content: `<div data-el-type="shape" data-gjs-custom-name="🔷 Kotak Aksen" style="width: 120px; height: 12px; background-color: #c59b43; border-radius: 6px; opacity: 0.9; margin-left: auto; margin-right: auto; margin-top: 10px; margin-bottom: 10px;"></div>`,
    });

    bm.add('shape-circle', {
        label: '<div class="text-xl mb-1">⚪</div><div>Lingkaran</div>',
        category: 'Dekorasi PNG & Shape',
        content: `<div data-el-type="shape" data-gjs-custom-name="🔷 Lingkaran Aksen" style="width: 48px; height: 48px; background-color: #c59b43; border-radius: 9999px; opacity: 0.35; margin-left: auto; margin-right: auto; margin-top: 10px; margin-bottom: 10px;"></div>`,
    });

    // 2. Elemen Konten (Text, Foto, Tombol, Kartu)
    bm.add('basic-heading', {
        label: '<div class="text-xl mb-1">🔤</div><div>Judul Teks</div>',
        category: 'Elemen Konten',
        content: `<h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Baru" style="font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 700; color: #ffffff; text-align: center; padding-top: 8px; padding-bottom: 8px;">Judul Bagian Baru</h2>`,
    });

    bm.add('basic-text', {
        label: '<div class="text-xl mb-1">✍️</div><div>Paragraf</div>',
        category: 'Elemen Konten',
        content: `<p data-el-type="text" data-gjs-custom-name="📝 Paragraf Baru" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; color: #cbd5e1; line-height: 1.6; text-align: center; padding-top: 8px; padding-bottom: 8px;">Klik dua kali untuk menulis teks atau doa Anda di sini.</p>`,
    });

    bm.add('basic-image', {
        label: '<div class="text-xl mb-1">🖼️</div><div>Foto Konten</div>',
        category: 'Elemen Konten',
        content: `<img data-el-type="image" data-gjs-custom-name="🖼️ Foto Baru" src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80" alt="Foto" style="width: 100%; height: 220px; object-fit: cover; border-radius: 16px; display: block;">`,
    });

    bm.add('basic-button', {
        label: '<div class="text-xl mb-1">🔘</div><div>Tombol Link</div>',
        category: 'Elemen Konten',
        content: `<a data-el-type="button" data-gjs-custom-name="🔘 Tombol Baru" href="https://maps.google.com" target="_blank" style="display: inline-block; padding-top: 12px; padding-bottom: 12px; padding-left: 28px; padding-right: 28px; border-radius: 9999px; background-color: #c59b43; color: #060a17; font-weight: 700; font-size: 13px; text-decoration: none;">Klik Di Sini</a>`,
    });

    // 3. Bagian Lengkap (Section)
    bm.add('section-blank', {
        label: '<div class="text-xl mb-1">📦</div><div>Bagian Baru</div>',
        category: 'Bagian (Section)',
        content: `
            <section data-el-type="section" data-gjs-custom-name="📦 Bagian Baru" style="position: relative; overflow: hidden; padding-top: 60px; padding-bottom: 60px; padding-left: 20px; padding-right: 20px; background-color: #0b1329; text-align: center;">
                <div data-el-type="card" data-gjs-custom-name="🗂️ Konten Bagian" style="position: relative; z-index: 10; max-width: 600px; margin-left: auto; margin-right: auto; background-color: transparent;">
                    <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Bagian" style="font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 700; color: #ffffff; margin-bottom: 12px;">Judul Bagian</h2>
                    <p data-el-type="text" data-gjs-custom-name="📝 Keterangan" style="font-size: 13px; color: #cbd5e1; line-height: 1.6;">Klik dua kali untuk mengubah isi bagian ini, atau tambahkan dekorasi PNG.</p>
                </div>
            </section>
        `,
    });

    bm.add('section-events', {
        label: '<div class="text-xl mb-1">📅</div><div>Jadwal Acara</div>',
        category: 'Bagian (Section)',
        content: `
            <section data-el-type="section" data-gjs-custom-name="📅 Bagian Jadwal Acara" style="position: relative; overflow: hidden; padding-top: 60px; padding-bottom: 60px; padding-left: 20px; padding-right: 20px; background-color: #0b1329; text-align: center;">
                <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Jadwal" style="position: relative; z-index: 10; max-width: 500px; margin-left: auto; margin-right: auto; background-color: transparent;">
                    <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Jadwal" style="font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: #ffffff; margin-bottom: 24px;">Waktu &amp; Tempat</h2>
                    <div data-el-type="card" data-gjs-custom-name="💍 Kartu Acara" style="position: relative; overflow: hidden; background-color: #060a17; border-width: 1px; border-style: solid; border-color: #3d3118; border-radius: 20px; padding-top: 26px; padding-bottom: 26px; padding-left: 20px; padding-right: 20px;">
                        <h3 data-el-type="text" data-gjs-custom-name="🔤 Nama Acara" style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: #debc78; margin-bottom: 6px;">Akad Nikah</h3>
                        <p data-el-type="text" data-gjs-custom-name="📝 Waktu Acara" style="font-size: 13px; color: #ffffff; font-weight: 600; margin-bottom: 8px;">Minggu, 15 Desember 2026 &bull; 08.00 WIB</p>
                        <p data-el-type="text" data-gjs-custom-name="📝 Lokasi Acara" style="font-size: 13px; color: #cbd5e1; margin-bottom: 16px;">Masjid Nasional Al-Akbar Surabaya</p>
                        <a data-el-type="button" data-gjs-custom-name="🔘 Tombol Maps" href="https://maps.google.com" target="_blank" style="display: inline-block; padding-top: 10px; padding-bottom: 10px; padding-left: 24px; padding-right: 24px; border-radius: 10px; background-color: #c59b43; color: #060a17; font-weight: 700; font-size: 12px; text-decoration: none;">📍 Buka Google Maps</a>
                    </div>
                </div>
            </section>
        `,
    });

    bm.add('section-gift', {
        label: '<div class="text-xl mb-1">💳</div><div>Amplop Digital</div>',
        category: 'Bagian (Section)',
        content: `
            <section data-el-type="section" data-gjs-custom-name="💳 Bagian Amplop Digital" style="position: relative; overflow: hidden; padding-top: 50px; padding-bottom: 50px; padding-left: 20px; padding-right: 20px; background-color: #060a17; text-align: center;">
                <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Amplop" style="position: relative; z-index: 10; max-width: 400px; margin-left: auto; margin-right: auto; background-color: transparent;">
                    <h3 data-el-type="text" data-gjs-custom-name="🔤 Judul Amplop" style="font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 700; color: #ffffff; margin-bottom: 16px;">Amplop Digital</h3>
                    <div data-el-type="card" data-gjs-custom-name="🏦 Kartu Rekening" style="position: relative; overflow: hidden; background-color: #0b1329; border-width: 1px; border-style: solid; border-color: #4f3e1d; border-radius: 18px; padding-top: 20px; padding-bottom: 20px; padding-left: 20px; padding-right: 20px; text-align: left;">
                        <div data-el-type="text" data-gjs-custom-name="🔤 Nama Bank" style="font-size: 16px; font-weight: 800; color: #60a5fa; margin-bottom: 8px;">BANK BCA</div>
                        <div data-el-type="text" data-gjs-custom-name="🔤 Nomor Rekening" style="font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 6px;">8290-1234-56</div>
                        <p data-el-type="text" data-gjs-custom-name="📝 Atas Nama" style="font-size: 12px; color: #cbd5e1; margin: 0px;">Atas Nama: Dimas Prasetyo</p>
                    </div>
                </div>
            </section>
        `,
    });

    // ==========================================
    // GLOBAL TOP BAR ACTIONS
    // ==========================================
    window.switchLeftTab = function (tabId) {
        document.querySelectorAll('.left-tab-btn').forEach((btn) => {
            btn.classList.remove('text-rose-400', 'border-rose-500', 'bg-slate-900/60');
            btn.classList.add('text-slate-400', 'border-transparent');
        });
        const activeBtn = document.getElementById('left-tab-' + tabId);
        if (activeBtn) {
            activeBtn.classList.add('text-rose-400', 'border-rose-500', 'bg-slate-900/60');
            activeBtn.classList.remove('text-slate-400', 'border-transparent');
        }
        document.querySelectorAll('.left-tab-panel').forEach((p) => p.classList.add('hidden'));
        const activePanel = document.getElementById('left-panel-' + tabId + '-wrap');
        if (activePanel) activePanel.classList.remove('hidden');
    };

    window.setEditorDevice = function (device) {
        editor.Devices.select(device);
        document.querySelectorAll('.device-btn').forEach((btn) => {
            btn.classList.remove('bg-slate-700', 'text-white');
            btn.classList.add('text-slate-400');
        });
        const activeBtn = document.getElementById('btnDevice' + device);
        if (activeBtn) {
            activeBtn.classList.add('bg-slate-700', 'text-white');
            activeBtn.classList.remove('text-slate-400');
        }
        setTimeout(() => {
            editor.refresh();
            const sel = editor.getSelected();
            if (sel) renderRightInspector(sel);
        }, 380);
    };

    // Toggle drawer untuk layar sempit (< 1024px) agar editor juga nyaman dibuka dari HP/tablet
    window.toggleMobilePanel = function (side) {
        const left = document.getElementById('studio-left-sidebar');
        const right = document.getElementById('studio-right-sidebar');
        if (side === 'left' && left) {
            const willOpen = left.classList.contains('hidden');
            left.classList.toggle('hidden', !willOpen);
            if (willOpen && right) right.classList.add('hidden');
        } else if (side === 'right' && right) {
            const willOpen = right.classList.contains('hidden');
            right.classList.toggle('hidden', !willOpen);
            if (willOpen && left) left.classList.add('hidden');
        }
        setTimeout(() => editor.refresh(), 100);
    };

    let isPreview = false;
    window.toggleEditorPreview = function () {
        isPreview = !isPreview;
        const btn = document.getElementById('btnPreview');
        const leftSidebar = document.getElementById('studio-left-sidebar');
        const rightSidebar = document.getElementById('studio-right-sidebar');
        const breadcrumbs = document.getElementById('editor-breadcrumbs');

        if (isPreview) {
            editor.runCommand('core:preview');
            if (leftSidebar) leftSidebar.style.display = 'none';
            if (rightSidebar) rightSidebar.style.display = 'none';
            if (breadcrumbs) breadcrumbs.style.display = 'none';
            btn?.classList.add('bg-rose-600', 'text-white');
            btn?.classList.remove('text-slate-300');
        } else {
            editor.stopCommand('core:preview');
            if (leftSidebar) leftSidebar.style.display = '';
            if (rightSidebar) rightSidebar.style.display = '';
            if (breadcrumbs) breadcrumbs.style.display = '';
            btn?.classList.remove('bg-rose-600', 'text-white');
            btn?.classList.add('text-slate-300');
        }
        setTimeout(() => editor.refresh(), 100);
    };

    window.saveEditorDesign = async function () {
        const btn = document.getElementById('btnSaveDraft');
        const saveText = document.getElementById('saveText');
        if (saveText) saveText.textContent = 'Menyimpan...';
        if (btn) btn.disabled = true;

        try {
            const response = await fetch(saveUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, Accept: 'application/json' },
                body: JSON.stringify({
                    design_data: editor.getProjectData(),
                    html: editor.getHtml(),
                    css: editor.getCss(),
                    summary: 'Simpan dari studio editor ' + new Date().toLocaleTimeString(),
                }),
            });

            const result = await response.json();
            if (result.success) {
                clearDirty();
                showToast(`✅ Berhasil disimpan ke Versi ${result.version_number}!`);
                if (saveText) saveText.textContent = `Tersimpan (V${result.version_number})`;
                btn?.classList.replace('bg-rose-600', 'bg-emerald-600');

                const versionSelect = document.getElementById('versionSelect');
                if (versionSelect) {
                    const opt = document.createElement('option');
                    opt.value = result.version_id;
                    opt.text = `V${result.version_number} (${result.saved_at})`;
                    versionSelect.appendChild(opt);
                }

                setTimeout(() => {
                    if (saveText) saveText.textContent = isDirty ? 'Simpan Perubahan •' : 'Simpan Perubahan';
                    btn?.classList.replace('bg-emerald-600', 'bg-rose-600');
                    if (btn) btn.disabled = false;
                }, 1800);
            } else {
                showToast('❌ ' + (result.message || 'Gagal menyimpan desain'), 'error');
                if (btn) btn.disabled = false;
                if (saveText) saveText.textContent = isDirty ? 'Simpan Perubahan •' : 'Simpan Perubahan';
            }
        } catch (err) {
            console.error(err);
            showToast('❌ Terjadi kesalahan koneksi saat menyimpan.', 'error');
            if (btn) btn.disabled = false;
            if (saveText) saveText.textContent = isDirty ? 'Simpan Perubahan •' : 'Simpan Perubahan';
        }
    };

    window.switchEditorVersion = async function (versionId) {
        if (versionId === 'current') return;
        if (!confirm('Muat versi snapshot ini ke kanvas editor?')) {
            document.getElementById('versionSelect').value = 'current';
            return;
        }
        try {
            const res = await fetch(`${versionBaseUrl}/${versionId}`, { headers: { Accept: 'application/json' } });
            const data = await res.json();
            if (data.design_data) {
                loadDesignIntoCanvas(data.design_data);
                setTimeout(() => editor.refresh(), 150);
                showToast(`✅ Versi ${data.version_number} dimuat!`);
            } else {
                showToast('❌ Data versi kosong.', 'error');
            }
        } catch (e) {
            console.error(e);
            showToast('❌ Gagal memuat versi.', 'error');
        }
    };

    window.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') {
            e.preventDefault();
            window.saveEditorDesign();
        }
    });

    bindInspectorEvents();
    renderLeftGallery();

    window.editor = editor;
    return editor;
};
