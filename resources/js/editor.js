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
        initialMetaData = {},
    } = config;

    let mediaAssets = Array.isArray(initialAssets) ? [...initialAssets] : [];

    let editorMetaData = {
        music: {
            enabled: true,
            autoplay: true,
            source: 'preset',
            preset: 'https://assets.mixkit.co/music/preview/mixkit-wedding-waltz-296.mp3',
            url: 'https://assets.mixkit.co/music/preview/mixkit-wedding-waltz-296.mp3',
            position: 'bottom-right',
        },
        ...(initialMetaData || {}),
    };
    window.__editorMetaData = editorMetaData;

    const DEFAULT_ORNAMENT_SVG =
        "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200' fill='none'%3E%3Cpath d='M12 188V28C12 19.163 19.163 12 28 12H188' stroke='%23debc78' stroke-width='2.5' stroke-opacity='0.8'/%3E%3Cpath d='M24 160V36C24 29.373 29.373 24 36 24H160' stroke='%23debc78' stroke-width='1.2' stroke-opacity='0.5'/%3E%3Ccircle cx='28' cy='28' r='5' fill='%23debc78'/%3E%3Cpath d='M48 24C58 40 72 44 84 44C72 48 58 58 48 76C44 58 34 48 24 44C36 44 44 38 48 24Z' fill='%23debc78' fill-opacity='0.4'/%3E%3C/svg%3E";

    const GALLERY_PLACEHOLDERS = [
        'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1537633552985-df8429e8048b?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1591604466107-ec97de577aff?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1520854221256-17451cc331bf?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1529636798458-92182e662485?auto=format&fit=crop&w=800&q=80',
    ];

    function parseObjectPosition(posStr) {
        if (!posStr || typeof posStr !== 'string') return [50, 50];
        const s = posStr.trim().toLowerCase();
        if (s === 'center' || s === 'center center') return [50, 50];
        if (s === 'top' || s === 'center top' || s === 'top center') return [50, 0];
        if (s === 'bottom' || s === 'center bottom' || s === 'bottom center') return [50, 100];
        if (s === 'left' || s === 'left center' || s === 'center left') return [0, 50];
        if (s === 'right' || s === 'right center' || s === 'center right') return [100, 50];
        if (s === 'left top' || s === 'top left') return [0, 0];
        if (s === 'right top' || s === 'top right') return [100, 0];
        if (s === 'left bottom' || s === 'bottom left') return [0, 100];
        if (s === 'right bottom' || s === 'bottom right') return [100, 100];

        const parts = s.split(/\s+/);
        if (parts.length >= 2) {
            const x = parseInt(parts[0], 10);
            const y = parseInt(parts[1], 10);
            return [Number.isNaN(x) ? 50 : Math.min(100, Math.max(0, x)), Number.isNaN(y) ? 50 : Math.min(100, Math.max(0, y))];
        }
        const single = parseInt(parts[0], 10);
        return [Number.isNaN(single) ? 50 : single, 50];
    }

    function computeObjectViewBox(zoomPct, posX = 50, posY = 50) {
        const parsedZ = parseInt(zoomPct, 10);
        const z = Number.isNaN(parsedZ) ? 100 : parsedZ;
        if (z <= 100) return null;
        const scale = z / 100;
        const crop = 1 - 1 / scale;
        const parsedX = parseInt(posX, 10);
        const parsedY = parseInt(posY, 10);
        const fx = Math.min(100, Math.max(0, Number.isNaN(parsedX) ? 50 : parsedX)) / 100;
        const fy = Math.min(100, Math.max(0, Number.isNaN(parsedY) ? 50 : parsedY)) / 100;

        const topInset = (fy * crop * 100).toFixed(2);
        const bottomInset = ((1 - fy) * crop * 100).toFixed(2);
        const leftInset = (fx * crop * 100).toFixed(2);
        const rightInset = ((1 - fx) * crop * 100).toFixed(2);

        return `inset(${topInset}% ${rightInset}% ${bottomInset}% ${leftInset}%)`;
    }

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

        const existingPos = getComponentRuleStyle(comp)['background-position'] || 'center center';
        applyStyle(
            comp,
            {
                'background-image': bgImageValue,
                'background-size': 'cover',
                'background-position': existingPos,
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
    // DYNAMIC COMPONENT HELPERS (COUNTDOWN, BANK CARD, VIDEO)
    // ==========================================
    function findCountdownComponent(comp) {
        if (!comp) return null;
        if (comp.getAttributes()?.['data-target-date'] || (comp.getClasses && comp.getClasses().includes('wedding-countdown'))) {
            return comp;
        }
        const children = comp.find ? comp.find('.wedding-countdown, [data-target-date]') : [];
        if (children && children.length > 0) return children[0];
        let parent = comp.parent && comp.parent();
        while (parent && parent !== editor.getWrapper()) {
            if (parent.getAttributes()?.['data-target-date'] || (parent.getClasses && parent.getClasses().includes('wedding-countdown'))) {
                return parent;
            }
            parent = parent.parent && parent.parent();
        }
        return null;
    }

    function findBankCardComponent(comp) {
        if (!comp) return null;
        const attrs = comp.getAttributes() || {};
        const customName = attrs['data-gjs-custom-name'] || comp.get('custom-name') || '';
        if (customName.toLowerCase().includes('bank') || attrs['data-copy-text'] || (comp.find && comp.find('.btn-copy-rekening').length > 0)) {
            return comp;
        }
        let parent = comp.parent && comp.parent();
        while (parent && parent !== editor.getWrapper()) {
            const pAttrs = parent.getAttributes() || {};
            const pName = pAttrs['data-gjs-custom-name'] || parent.get('custom-name') || '';
            if (pName.toLowerCase().includes('bank') || (parent.find && parent.find('.btn-copy-rekening').length > 0)) {
                return parent;
            }
            parent = parent.parent && parent.parent();
        }
        return null;
    }

    function findVideoComponent(comp) {
        if (!comp) return null;
        const tag = (comp.get('tagName') || '').toLowerCase();
        if (tag === 'iframe') return comp;
        const iframes = comp.find ? comp.find('iframe') : [];
        if (iframes && iframes.length > 0) return iframes[0];
        let parent = comp.parent && comp.parent();
        while (parent && parent !== editor.getWrapper()) {
            const pTag = (parent.get('tagName') || '').toLowerCase();
            if (pTag === 'iframe') return parent;
            const pIframes = parent.find ? parent.find('iframe') : [];
            if (pIframes && pIframes.length > 0) return pIframes[0];
            parent = parent.parent && parent.parent();
        }
        return null;
    }

    function findGalleryGridComponent(comp) {
        if (!comp || comp === editor.getWrapper()) return null;

        // 1. Direct match on grid element
        const isDirectGrid = comp.getAttributes()?.['data-gallery-grid'] === 'true' ||
            (comp.getAttributes()?.['data-gjs-custom-name'] || comp.get('custom-name') || '').toLowerCase().includes('grid foto') ||
            (comp.getId() === 'galeri' && comp.get('tagName') === 'div');
        if (isDirectGrid) return comp;

        // 2. If comp is the Section (e.g. #galeri or Custom Name includes 'Galeri')
        const secId = comp.getId();
        const secName = (comp.getAttributes()?.['data-gjs-custom-name'] || comp.get('custom-name') || '').toLowerCase();
        if (secId === 'galeri' || secName.includes('galeri')) {
            if (comp.find) {
                const grid = comp.find('[data-gallery-grid="true"], [data-gjs-custom-name*="Grid Foto"], [data-gjs-custom-name*="Grid"]')[0];
                if (grid) return grid;
                const cards = comp.find('[data-el-type="card"]');
                for (const c of cards) {
                    const imgs = c.components().filter((ch) => ch.get('tagName') === 'img' || ch.getAttributes()?.['data-el-type'] === 'image');
                    if (imgs.length >= 1) return c;
                }
            }
        }

        // 3. If comp is an image or inner card inside a gallery
        let curr = comp.parent && comp.parent();
        while (curr && curr !== editor.getWrapper()) {
            const currAttrs = curr.getAttributes() || {};
            const currName = (currAttrs['data-gjs-custom-name'] || curr.get('custom-name') || '').toLowerCase();
            if (currAttrs['data-gallery-grid'] === 'true' || currName.includes('grid foto')) {
                return curr;
            }
            if (currAttrs['data-el-type'] === 'card') {
                const imgs = curr.components().filter((ch) => ch.get('tagName') === 'img' || ch.getAttributes()?.['data-el-type'] === 'image');
                if (imgs.length >= 2) {
                    const pSec = curr.closest && curr.closest('section');
                    const pSecName = pSec ? (pSec.getAttributes()?.['data-gjs-custom-name'] || pSec.get('custom-name') || '').toLowerCase() : '';
                    if ((pSec && pSec.getId() === 'galeri') || pSecName.includes('galeri') || currName.includes('galeri')) {
                        return curr;
                    }
                }
            }
            curr = curr.parent && curr.parent();
        }

        return null;
    }

    function applyGalleryLayout(galleryGrid, count) {
        if (!galleryGrid) return;
        const targetCount = Math.min(10, Math.max(1, parseInt(count, 10) || 4));
        galleryGrid.addAttributes({
            'data-gallery-grid': 'true',
            'data-gallery-count': String(targetCount),
        });

        // 1. Get existing images in the grid
        let images = galleryGrid.components().filter((c) => c.get('tagName') === 'img' || c.getAttributes()?.['data-el-type'] === 'image');
        const prevSelected = editor.getSelected();
        let selectedWasRemoved = false;

        // 2. Adjust count
        if (images.length < targetCount) {
            for (let i = images.length; i < targetCount; i++) {
                const placeholder = GALLERY_PLACEHOLDERS[i] || GALLERY_PLACEHOLDERS[0];
                galleryGrid.append({
                    type: 'image',
                    tagName: 'img',
                    attributes: {
                        'data-el-type': 'image',
                        'data-gjs-custom-name': `🖼️ Foto Prewedding ${i + 1}`,
                        src: placeholder,
                        alt: `Prewedding ${i + 1}`,
                    },
                    style: {
                        'object-fit': 'cover',
                        'object-position': '50% 50%',
                        'border-radius': '14px',
                        border: '1px solid #3d3118',
                        display: 'block',
                        width: '100%',
                    },
                });
            }
        } else if (images.length > targetCount) {
            for (let i = images.length - 1; i >= targetCount; i--) {
                if (images[i] === prevSelected) {
                    selectedWasRemoved = true;
                }
                images[i].remove();
            }
        }

        // Refresh images list
        images = galleryGrid.components().filter((c) => c.get('tagName') === 'img' || c.getAttributes()?.['data-el-type'] === 'image');

        // 3. Apply Harmonious Layout based on targetCount
        const gridStyle = {
            position: 'relative',
            display: 'grid',
            'background-color': 'transparent',
        };
        const removeGridKeys = targetCount === 1 ? [] : ['max-width', 'margin-left', 'margin-right'];

        if (targetCount === 1) {
            gridStyle['grid-template-columns'] = '1fr';
            gridStyle['max-width'] = '580px';
            gridStyle['margin-left'] = 'auto';
            gridStyle['margin-right'] = 'auto';
            gridStyle.gap = '0px';
            if (images[0]) {
                applyStyle(images[0], {
                    width: '100%',
                    height: '360px',
                    'object-fit': 'cover',
                    'border-radius': '18px',
                    'grid-column': 'span 1',
                });
            }
        } else if (targetCount === 2) {
            gridStyle['grid-template-columns'] = 'repeat(2, 1fr)';
            gridStyle.gap = '14px';
            images.forEach((img) => {
                applyStyle(img, { width: '100%', height: '260px', 'object-fit': 'cover', 'border-radius': '14px', 'grid-column': 'span 1' });
            });
        } else if (targetCount === 3) {
            // Editorial: Row 1 = 1 wide hero, Row 2 = 2 photos
            gridStyle['grid-template-columns'] = 'repeat(2, 1fr)';
            gridStyle.gap = '14px';
            if (images[0]) applyStyle(images[0], { width: '100%', height: '260px', 'object-fit': 'cover', 'border-radius': '14px', 'grid-column': 'span 2' });
            if (images[1]) applyStyle(images[1], { width: '100%', height: '200px', 'object-fit': 'cover', 'border-radius': '14px', 'grid-column': 'span 1' });
            if (images[2]) applyStyle(images[2], { width: '100%', height: '200px', 'object-fit': 'cover', 'border-radius': '14px', 'grid-column': 'span 1' });
        } else if (targetCount === 4) {
            gridStyle['grid-template-columns'] = 'repeat(2, 1fr)';
            gridStyle.gap = '14px';
            images.forEach((img) => {
                applyStyle(img, { width: '100%', height: '220px', 'object-fit': 'cover', 'border-radius': '14px', 'grid-column': 'span 1' });
            });
        } else if (targetCount === 5) {
            // Balanced 2-tier: Row 1 (2 photos @ 3 cols), Row 2 (3 photos @ 2 cols) of 6-col grid
            gridStyle['grid-template-columns'] = 'repeat(6, 1fr)';
            gridStyle.gap = '14px';
            if (images[0]) applyStyle(images[0], { width: '100%', height: '230px', 'object-fit': 'cover', 'border-radius': '14px', 'grid-column': 'span 3' });
            if (images[1]) applyStyle(images[1], { width: '100%', height: '230px', 'object-fit': 'cover', 'border-radius': '14px', 'grid-column': 'span 3' });
            if (images[2]) applyStyle(images[2], { width: '100%', height: '180px', 'object-fit': 'cover', 'border-radius': '14px', 'grid-column': 'span 2' });
            if (images[3]) applyStyle(images[3], { width: '100%', height: '180px', 'object-fit': 'cover', 'border-radius': '14px', 'grid-column': 'span 2' });
            if (images[4]) applyStyle(images[4], { width: '100%', height: '180px', 'object-fit': 'cover', 'border-radius': '14px', 'grid-column': 'span 2' });
        } else if (targetCount === 6) {
            gridStyle['grid-template-columns'] = 'repeat(3, 1fr)';
            gridStyle.gap = '14px';
            images.forEach((img) => {
                applyStyle(img, { width: '100%', height: '210px', 'object-fit': 'cover', 'border-radius': '14px', 'grid-column': 'span 1' });
            });
        } else if (targetCount === 7) {
            // Editorial: Row 1 (1 wide hero @ span 3), Row 2 (3 photos), Row 3 (3 photos)
            gridStyle['grid-template-columns'] = 'repeat(3, 1fr)';
            gridStyle.gap = '14px';
            if (images[0]) applyStyle(images[0], { width: '100%', height: '260px', 'object-fit': 'cover', 'border-radius': '14px', 'grid-column': 'span 3' });
            for (let i = 1; i < 7; i++) {
                if (images[i]) applyStyle(images[i], { width: '100%', height: '180px', 'object-fit': 'cover', 'border-radius': '14px', 'grid-column': 'span 1' });
            }
        } else if (targetCount === 8) {
            gridStyle['grid-template-columns'] = 'repeat(4, 1fr)';
            gridStyle.gap = '12px';
            images.forEach((img) => {
                applyStyle(img, { width: '100%', height: '190px', 'object-fit': 'cover', 'border-radius': '12px', 'grid-column': 'span 1' });
            });
        } else if (targetCount === 9) {
            gridStyle['grid-template-columns'] = 'repeat(3, 1fr)';
            gridStyle.gap = '14px';
            images.forEach((img) => {
                applyStyle(img, { width: '100%', height: '190px', 'object-fit': 'cover', 'border-radius': '14px', 'grid-column': 'span 1' });
            });
        } else if (targetCount === 10) {
            // Balanced 3-tier: Row 1 (2 @ span 6), Row 2 (4 @ span 3), Row 3 (4 @ span 3) of 12-col grid
            gridStyle['grid-template-columns'] = 'repeat(12, 1fr)';
            gridStyle.gap = '12px';
            if (images[0]) applyStyle(images[0], { width: '100%', height: '240px', 'object-fit': 'cover', 'border-radius': '14px', 'grid-column': 'span 6' });
            if (images[1]) applyStyle(images[1], { width: '100%', height: '240px', 'object-fit': 'cover', 'border-radius': '14px', 'grid-column': 'span 6' });
            for (let i = 2; i < 10; i++) {
                if (images[i]) applyStyle(images[i], { width: '100%', height: '170px', 'object-fit': 'cover', 'border-radius': '12px', 'grid-column': 'span 3' });
            }
        }

        applyStyle(galleryGrid, gridStyle, removeGridKeys);
        markDirty();
        showToast(`📷 Galeri diperbarui: ${targetCount} foto (Tata Letak Harmonis)`);
        if (selectedWasRemoved) {
            editor.select(galleryGrid);
        } else {
            renderRightInspector(editor.getSelected() || galleryGrid);
        }
    }

    function updateCountdownDisplayInCanvas(cdComp, targetDateStr) {
        if (!cdComp) return;
        const targetDate = new Date(targetDateStr).getTime();
        if (Number.isNaN(targetDate)) return;
        const now = new Date().getTime();
        const diff = Math.max(0, targetDate - now);

        const d = Math.floor(diff / (1000 * 60 * 60 * 24));
        const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const s = Math.floor((diff % (1000 * 60)) / 1000);

        const daysEl = cdComp.find ? cdComp.find('.cd-days')[0] : null;
        const hoursEl = cdComp.find ? cdComp.find('.cd-hours')[0] : null;
        const minsEl = cdComp.find ? cdComp.find('.cd-minutes')[0] : null;
        const secsEl = cdComp.find ? cdComp.find('.cd-seconds')[0] : null;

        if (daysEl) { daysEl.set('content', ''); daysEl.components(String(d)); }
        if (hoursEl) { hoursEl.set('content', ''); hoursEl.components(String(h).padStart(2, '0')); }
        if (minsEl) { minsEl.set('content', ''); minsEl.components(String(m).padStart(2, '0')); }
        if (secsEl) { secsEl.set('content', ''); secsEl.components(String(s).padStart(2, '0')); }
    }

    function previewAnimationOnComponent(comp, animName) {
        if (!comp) return;
        const el = comp.getEl();
        if (!el) return;

        const doc = editor.Canvas.getDocument();
        if (doc && !doc.getElementById('wedding-anim-keyframes')) {
            const style = doc.createElement('style');
            style.id = 'wedding-anim-keyframes';
            style.textContent = `
                @keyframes animFadeUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }
                @keyframes animFadeDown { from { opacity: 0; transform: translateY(-40px); } to { opacity: 1; transform: translateY(0); } }
                @keyframes animFadeLeft { from { opacity: 0; transform: translateX(40px); } to { opacity: 1; transform: translateX(0); } }
                @keyframes animFadeRight { from { opacity: 0; transform: translateX(-40px); } to { opacity: 1; transform: translateX(0); } }
                @keyframes animZoomIn { from { opacity: 0; transform: scale(0.85); } to { opacity: 1; transform: scale(1); } }
                @keyframes animZoomOut { from { opacity: 0; transform: scale(1.15); } to { opacity: 1; transform: scale(1); } }
                @keyframes animFlipUp { from { opacity: 0; transform: perspective(800px) rotateX(40deg); } to { opacity: 1; transform: perspective(800px) rotateX(0deg); } }
            `;
            doc.head.appendChild(style);
        }

        const animMap = {
            'fade-up': 'animFadeUp',
            'fade-down': 'animFadeDown',
            'fade-left': 'animFadeLeft',
            'fade-right': 'animFadeRight',
            'zoom-in': 'animZoomIn',
            'zoom-out': 'animZoomOut',
            'flip-up': 'animFlipUp',
        };

        const keyframe = animMap[animName] || 'animFadeUp';
        const dur = (parseInt(comp.getAttributes()?.['data-aos-duration'] || '1000', 10) || 1000) / 1000;

        el.style.animation = 'none';
        void el.offsetWidth;
        el.style.animation = `${keyframe} ${dur}s cubic-bezier(0.16, 1, 0.3, 1) both`;

        setTimeout(() => {
            el.style.animation = '';
        }, dur * 1000 + 100);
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
            document.getElementById('insp-role-badge')?.classList.add('hidden');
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
        const showLink = role === 'button' || (comp.get('tagName') || '').toLowerCase() === 'a';
        const showTypography = role === 'text' || role === 'button'; // HANYA text & button! Induk (root/section/card) TIDAK boleh ubah font!
        const showBackground = role === 'root' || role === 'section' || role === 'card' || role === 'button';
        const showBgImageControls = role === 'section' || role === 'card';
        const showSpacingBorder = role === 'section' || role === 'card' || role === 'button' || role === 'image' || role === 'text';

        // Dynamic Inspector Detection (Countdown, Bank, Video, Gallery)
        const cdComp = findCountdownComponent(comp);
        const bankCard = findBankCardComponent(comp);
        const videoComp = findVideoComponent(comp);
        const galleryGrid = findGalleryGridComponent(comp);

        const showCountdown = Boolean(cdComp);
        const showBank = Boolean(bankCard);
        const showVideo = Boolean(videoComp);
        const showGallery = Boolean(galleryGrid);

        document.getElementById('insp-sec-container')?.classList.toggle('hidden', !showContainerTools);
        document.getElementById('insp-sec-decoration')?.classList.toggle('hidden', !showDecoration);
        document.getElementById('insp-sec-image')?.classList.toggle('hidden', !showImage);
        document.getElementById('insp-sec-shape')?.classList.toggle('hidden', !showShape);
        document.getElementById('insp-sec-link')?.classList.toggle('hidden', !showLink);
        document.getElementById('insp-sec-countdown')?.classList.toggle('hidden', !showCountdown);
        document.getElementById('insp-sec-bank')?.classList.toggle('hidden', !showBank);
        document.getElementById('insp-sec-video')?.classList.toggle('hidden', !showVideo);
        document.getElementById('insp-sec-gallery')?.classList.toggle('hidden', !showGallery);
        document.getElementById('insp-sec-typography')?.classList.toggle('hidden', !showTypography);
        document.getElementById('insp-sec-background')?.classList.toggle('hidden', !showBackground);
        document.getElementById('insp-bg-image-block')?.classList.toggle('hidden', !showBgImageControls);
        document.getElementById('insp-sec-spacing')?.classList.toggle('hidden', !showSpacingBorder);
        const showAnimation = role !== 'root';
        document.getElementById('insp-sec-animation')?.classList.toggle('hidden', !showAnimation);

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
            const widthInput = document.getElementById('insp-img-width');
            const heightInput = document.getElementById('insp-img-height');
            if (preview) preview.src = src;
            if (urlInput) urlInput.value = src;
            if (fitSelect) fitSelect.value = styles['object-fit'] || cs?.objectFit || 'cover';
            if (widthInput) widthInput.value = styles['width'] || (cs ? cs.width : '130px');
            if (heightInput) {
                const h = parseInt(styles['height'] || cs?.height || '160', 10);
                heightInput.value = Number.isNaN(h) ? '' : h;
            }

            // Populate Object-Position & Focal Point
            const objPos = styles['object-position'] || cs?.objectPosition || '50% 50%';
            const [posX, posY] = parseObjectPosition(objPos);

            const sliderY = document.getElementById('insp-img-pos-y');
            const sliderX = document.getElementById('insp-img-pos-x');
            const valY = document.getElementById('insp-img-pos-y-val');
            const valX = document.getElementById('insp-img-pos-x-val');
            if (sliderY) sliderY.value = posY;
            if (sliderX) sliderX.value = posX;
            if (valY) valY.textContent = `${posY}%`;
            if (valX) valX.textContent = `${posX}%`;

            // Populate Zoom (HANYA Zoom Konten di Dalam Bingkai!)
            let zoomPct = parseInt(attrs['data-img-zoom'] || '100', 10);
            if (Number.isNaN(zoomPct) || zoomPct < 100) {
                const matchScale = (styles['transform'] || cs?.transform || '').match(/scale\(([\d.]+)\)/);
                zoomPct = matchScale && matchScale[1] ? Math.round(parseFloat(matchScale[1]) * 100) : 100;
            }

            const sliderZoom = document.getElementById('insp-img-zoom');
            const valZoom = document.getElementById('insp-img-zoom-val');
            if (sliderZoom) sliderZoom.value = zoomPct;
            if (valZoom) valZoom.textContent = `${zoomPct}%`;

            const ovb = computeObjectViewBox(zoomPct, posX, posY);
            if (preview) {
                preview.style.objectPosition = `${posX}% ${posY}%`;
                preview.style.objectFit = styles['object-fit'] || cs?.objectFit || 'cover';
                preview.style.objectViewBox = ovb || 'none';
                preview.style.transform = 'none';
            }

            // Hapus transform scale legacy jika ada pada elemen agar container tidak melar
            if (styles['transform'] && styles['transform'].includes('scale(')) {
                applyStyle(comp, { transform: null, 'object-view-box': ovb });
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

        // Populate Link & Scroll Target Inspector
        if (showLink) {
            const hrefInput = document.getElementById('insp-link-href');
            const secSelect = document.getElementById('insp-link-section-select');
            const badgeOpen = document.getElementById('insp-link-badge-open');
            const openGuidance = document.getElementById('insp-open-guidance');

            const currentHref = (attrs.href || '').trim();

            // Cek apakah tombol ini adalah "Buka Undangan"
            const compClasses = comp.getClasses ? comp.getClasses() : [];
            const customName = (comp.getAttributes()?.['data-gjs-custom-name'] || comp.get('custom-name') || '').toLowerCase();
            const textContent = (comp.get('content') || comp.getEl()?.textContent || '').toLowerCase();
            const isOpenBtn = compClasses.includes('btn-open-invitation') ||
                compClasses.includes('wd-open-btn') ||
                customName.includes('buka undangan') ||
                textContent.includes('buka undangan') ||
                attrs['data-action'] === 'open-invitation';

            if (badgeOpen) badgeOpen.classList.toggle('hidden', !isOpenBtn);
            if (openGuidance) openGuidance.classList.toggle('hidden', !isOpenBtn);

            // Jika ini tombol Buka Undangan dan belum punya class btn-open-invitation, tambahkan untuk konsistensi
            if (isOpenBtn && !compClasses.includes('btn-open-invitation')) {
                comp.addClass('btn-open-invitation');
            }

            // Dynamically scan sections from canvas to add to dropdown if not already in list
            if (secSelect) {
                // Collect existing sections from canvas that have an ID
                const canvasSections = editor.getWrapper().find('section, [data-el-type="section"], footer');
                const knownValues = new Set(['', '#mempelai', '#acara', '#salam', '#galeri', '#cerita', '#amplop', '#rsvp', 'custom']);

                // Remove previously added dynamic options if any
                Array.from(secSelect.options).forEach((opt) => {
                    if (opt.getAttribute('data-dynamic-section') === '1') {
                        opt.remove();
                    }
                });

                // Add any other section ID found in canvas
                canvasSections.forEach((sec) => {
                    const secId = sec.getId ? sec.getId() : (sec.getAttributes()?.id || '');
                    if (secId && secId !== 'wedding-invitation' && secId !== 'sampul') {
                        const hashId = '#' + secId;
                        if (!knownValues.has(hashId)) {
                            knownValues.add(hashId);
                            const opt = document.createElement('option');
                            opt.value = hashId;
                            opt.setAttribute('data-dynamic-section', '1');
                            const secName = sec.getAttributes()?.['data-gjs-custom-name'] || sec.get('custom-name') || secId;
                            opt.textContent = `📌 ${secName} (${hashId})`;
                            const customOpt = secSelect.querySelector('option[value="custom"]');
                            secSelect.insertBefore(opt, customOpt);
                        }
                    }
                });

                // Match current href
                let matched = false;
                for (let i = 0; i < secSelect.options.length; i++) {
                    if (secSelect.options[i].value === currentHref) {
                        secSelect.selectedIndex = i;
                        matched = true;
                        break;
                    }
                }
                if (!matched) {
                    if (currentHref) {
                        secSelect.value = 'custom';
                    } else {
                        secSelect.value = '';
                    }
                }
            }

            if (hrefInput) {
                hrefInput.value = currentHref;
            }
        }

        // Populate Countdown Inspector
        if (showCountdown && cdComp) {
            const cdAttrs = cdComp.getAttributes() || {};
            const targetDateStr = cdAttrs['data-target-date'] || '2026-12-15T08:00';
            const cdInput = document.getElementById('insp-countdown-target');
            if (cdInput) cdInput.value = targetDateStr;
        }

        // Populate Bank Rekening Inspector
        if (showBank && bankCard) {
            const copyBtn = bankCard.find ? bankCard.find('.btn-copy-rekening')[0] : null;
            const rekComp = bankCard.find ? bankCard.find('.rek-number')[0] : null;
            const copyText = copyBtn ? copyBtn.getAttributes()?.['data-copy-text'] || '' : '';
            const rekText = rekComp ? (rekComp.getEl()?.textContent || rekComp.get('content') || '').trim() : copyText;

            let bankName = '';
            let holderName = '';
            const textNodes = bankCard.find ? bankCard.find('[data-el-type="text"]') : [];
            if (textNodes.length > 0) {
                bankName = (textNodes[0].getEl()?.textContent || textNodes[0].get('content') || '').trim();
            }
            textNodes.forEach((t) => {
                const c = (t.getEl()?.textContent || t.get('content') || '').trim();
                if (c.toLowerCase().includes('atas nama:')) {
                    holderName = c.replace(/atas nama:\s*/i, '').trim();
                }
            });

            const nameIn = document.getElementById('insp-bank-name');
            const numIn = document.getElementById('insp-bank-number');
            const holderIn = document.getElementById('insp-bank-holder');
            if (nameIn) nameIn.value = bankName;
            if (numIn) numIn.value = rekText || copyText;
            if (holderIn) holderIn.value = holderName;
        }

        // Populate Video Inspector
        if (showVideo && videoComp) {
            const vAttrs = videoComp.getAttributes() || {};
            const vInput = document.getElementById('insp-video-url');
            if (vInput) vInput.value = vAttrs.src || '';
        }

        // Populate Gallery Inspector
        if (showGallery && galleryGrid) {
            const imgs = galleryGrid.components().filter((ch) => ch.get('tagName') === 'img' || ch.getAttributes()?.['data-el-type'] === 'image');
            const count = Math.min(10, Math.max(1, imgs.length));

            const badge = document.getElementById('insp-gallery-count-badge');
            const valTxt = document.getElementById('insp-gallery-count-val');
            const slider = document.getElementById('insp-gallery-count-slider');
            if (badge) badge.textContent = `${count} Foto`;
            if (valTxt) valTxt.textContent = `${count} Foto`;
            if (slider) slider.value = count;

            // Highlight active count button
            document.querySelectorAll('[data-gallery-set-count]').forEach((btn) => {
                const btnCount = parseInt(btn.getAttribute('data-gallery-set-count'), 10);
                const isActive = btnCount === count;
                btn.classList.toggle('bg-amber-500', isActive);
                btn.classList.toggle('text-slate-950', isActive);
                btn.classList.toggle('font-bold', isActive);
                btn.classList.toggle('border-amber-400', isActive);
                btn.classList.toggle('bg-slate-900', !isActive);
                btn.classList.toggle('text-slate-300', !isActive);
            });

            // Populate slots list (Placeholders)
            const slotsContainer = document.getElementById('insp-gallery-slots-list');
            if (slotsContainer) {
                slotsContainer.innerHTML = '';
                imgs.forEach((imgComp, idx) => {
                    const src = imgComp.get('src') || imgComp.getAttributes()?.src || '';
                    const isSelected = imgComp === editor.getSelected();
                    const slotDiv = document.createElement('div');
                    slotDiv.className = `flex items-center gap-2 p-1.5 rounded-lg border text-left cursor-pointer transition ${
                        isSelected
                            ? 'bg-amber-950/60 border-amber-500/80 ring-1 ring-amber-500/50'
                            : 'bg-slate-900/90 border-slate-800 hover:border-slate-700'
                    }`;
                    slotDiv.innerHTML = `
                        <img src="${escapeHtml(src)}" class="w-8 h-8 rounded object-cover border border-slate-700 shrink-0">
                        <div class="flex-1 min-w-0">
                            <div class="text-[10px] font-bold ${isSelected ? 'text-amber-300' : 'text-slate-200'} truncate">Foto ${idx + 1}</div>
                            <div class="text-[9px] text-slate-400 truncate">Klik untuk edit</div>
                        </div>
                    `;
                    slotDiv.addEventListener('click', () => {
                        editor.select(imgComp);
                    });
                    slotsContainer.appendChild(slotDiv);
                });
            }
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

                const bgPosSelect = document.getElementById('insp-bg-position-select');
                if (bgPosSelect) {
                    const rawBgPos = (styles['background-position'] || cs?.backgroundPosition || 'center center').toLowerCase();
                    if (rawBgPos.includes('top')) {
                        bgPosSelect.value = 'center top';
                    } else if (rawBgPos.includes('bottom')) {
                        bgPosSelect.value = 'center bottom';
                    } else {
                        bgPosSelect.value = 'center center';
                    }
                }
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

        // Populate Animation Inspector
        if (showAnimation) {
            const animType = attrs['data-aos'] || attrs['data-animate'] || '';
            const animDur = attrs['data-aos-duration'] || '1000';
            const animDel = attrs['data-aos-delay'] || '0';

            const selAnim = document.getElementById('insp-anim-type');
            const selDur = document.getElementById('insp-anim-duration');
            const selDel = document.getElementById('insp-anim-delay');

            if (selAnim) selAnim.value = animType;
            if (selDur) selDur.value = animDur;
            if (selDel) selDel.value = animDel;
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
            const parsed = parseInt(e.target.value, 10);
            const pct = Number.isNaN(parsed) ? 100 : parsed;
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
        on('insp-img-width', 'change', (e) => {
            const sel = editor.getSelected();
            if (!sel) return;
            const v = e.target.value.trim();
            if (v) {
                applyStyle(sel, { width: /^\d+$/.test(v) ? `${v}px` : v });
                markDirty();
            }
        });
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

        // Image Focal Point & Pan Controls (Anti-Wajah Terpotong & Anti-Container Melar!)
        document.querySelectorAll('[data-focal-pos]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const sel = editor.getSelected();
                if (!sel) return;
                const posStr = btn.getAttribute('data-focal-pos') || '50% 50%';
                const [x, y] = parseObjectPosition(posStr);
                const sliderZ = document.getElementById('insp-img-zoom');
                const z = sliderZ ? parseInt(sliderZ.value, 10) : 100;
                const ovb = computeObjectViewBox(z, x, y);

                applyStyle(sel, {
                    'object-position': `${x}% ${y}%`,
                    'object-view-box': ovb,
                    'object-fit': 'cover',
                    transform: null, // Jangan pernah scale container elemen!
                });
                const sliderY = document.getElementById('insp-img-pos-y');
                const sliderX = document.getElementById('insp-img-pos-x');
                const valY = document.getElementById('insp-img-pos-y-val');
                const valX = document.getElementById('insp-img-pos-x-val');
                if (sliderY) sliderY.value = y;
                if (sliderX) sliderX.value = x;
                if (valY) valY.textContent = `${y}%`;
                if (valX) valX.textContent = `${x}%`;

                const preview = document.getElementById('insp-img-preview');
                if (preview) {
                    preview.style.objectPosition = `${x}% ${y}%`;
                    preview.style.objectViewBox = ovb || 'none';
                    preview.style.objectFit = 'cover';
                    preview.style.transform = 'none';
                }
                markDirty();
                showToast(`🎯 Posisi foto disetel: ${x}% ${y}%`);
            });
        });

        on('insp-img-pos-y', 'input', (e) => {
            const sel = editor.getSelected();
            if (!sel) return;
            const y = parseInt(e.target.value, 10);
            const sliderX = document.getElementById('insp-img-pos-x');
            const sliderZ = document.getElementById('insp-img-zoom');
            const x = sliderX ? parseInt(sliderX.value, 10) : 50;
            const z = sliderZ ? parseInt(sliderZ.value, 10) : 100;

            const ovb = computeObjectViewBox(z, x, y);
            applyStyle(sel, {
                'object-position': `${x}% ${y}%`,
                'object-view-box': ovb,
                'object-fit': 'cover',
                transform: null,
            });
            const valY = document.getElementById('insp-img-pos-y-val');
            if (valY) valY.textContent = `${y}%`;
            const preview = document.getElementById('insp-img-preview');
            if (preview) {
                preview.style.objectPosition = `${x}% ${y}%`;
                preview.style.objectViewBox = ovb || 'none';
                preview.style.objectFit = 'cover';
                preview.style.transform = 'none';
            }
            markDirty();
        });

        on('insp-img-pos-x', 'input', (e) => {
            const sel = editor.getSelected();
            if (!sel) return;
            const x = parseInt(e.target.value, 10);
            const sliderY = document.getElementById('insp-img-pos-y');
            const sliderZ = document.getElementById('insp-img-zoom');
            const y = sliderY ? parseInt(sliderY.value, 10) : 50;
            const z = sliderZ ? parseInt(sliderZ.value, 10) : 100;

            const ovb = computeObjectViewBox(z, x, y);
            applyStyle(sel, {
                'object-position': `${x}% ${y}%`,
                'object-view-box': ovb,
                'object-fit': 'cover',
                transform: null,
            });
            const valX = document.getElementById('insp-img-pos-x-val');
            if (valX) valX.textContent = `${x}%`;
            const preview = document.getElementById('insp-img-preview');
            if (preview) {
                preview.style.objectPosition = `${x}% ${y}%`;
                preview.style.objectViewBox = ovb || 'none';
                preview.style.objectFit = 'cover';
                preview.style.transform = 'none';
            }
            markDirty();
        });

        on('insp-img-zoom', 'input', (e) => {
            const sel = editor.getSelected();
            if (!sel) return;
            const z = parseInt(e.target.value, 10) || 100;
            const valZ = document.getElementById('insp-img-zoom-val');
            if (valZ) valZ.textContent = `${z}%`;

            const sliderX = document.getElementById('insp-img-pos-x');
            const sliderY = document.getElementById('insp-img-pos-y');
            const x = sliderX ? parseInt(sliderX.value, 10) : 50;
            const y = sliderY ? parseInt(sliderY.value, 10) : 50;

            const ovb = computeObjectViewBox(z, x, y);
            sel.addAttributes({ 'data-img-zoom': String(z) });
            applyStyle(sel, {
                'object-view-box': ovb,
                'object-fit': 'cover',
                transform: null, // HANYA perbesar isi foto di dalam frame, BUKAN container-nya!
            });

            const preview = document.getElementById('insp-img-preview');
            if (preview) {
                preview.style.objectPosition = `${x}% ${y}%`;
                preview.style.objectViewBox = ovb || 'none';
                preview.style.objectFit = 'cover';
                preview.style.transform = 'none';
            }
            markDirty();
        });

        // Gallery Dynamic Layout Controls
        on('insp-gallery-count-slider', 'input', (e) => {
            const sel = editor.getSelected();
            const grid = findGalleryGridComponent(sel);
            if (!grid) return;
            applyGalleryLayout(grid, e.target.value);
        });

        document.querySelectorAll('[data-gallery-set-count]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const sel = editor.getSelected();
                const grid = findGalleryGridComponent(sel);
                if (!grid) return;
                const count = parseInt(btn.getAttribute('data-gallery-set-count'), 10);
                applyGalleryLayout(grid, count);
            });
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
            const parsed = parseInt(e.target.value, 10);
            const pct = Number.isNaN(parsed) ? 100 : parsed;
            const lbl = document.getElementById('insp-shape-opacity-val');
            if (lbl) lbl.textContent = `${pct}%`;
            applyStyle(editor.getSelected(), { opacity: String((pct / 100).toFixed(2)) });
        });

        // Link & Scroll Target controls
        on('insp-link-section-select', 'change', (e) => {
            const sel = editor.getSelected();
            if (!sel) return;
            const val = e.target.value;
            const hrefInput = document.getElementById('insp-link-href');

            if (val === 'custom') {
                if (hrefInput) {
                    hrefInput.focus();
                    hrefInput.select();
                }
            } else if (val !== '') {
                sel.addAttributes({ href: val });
                if (hrefInput) hrefInput.value = val;
                markDirty();
                showToast(`🎯 Target scroll diarahkan ke: ${val}`);
            } else {
                sel.addAttributes({ href: '#' });
                if (hrefInput) hrefInput.value = '#';
                markDirty();
            }
        });

        on('insp-link-href', 'input', (e) => {
            const sel = editor.getSelected();
            if (!sel) return;
            const val = e.target.value.trim();
            sel.addAttributes({ href: val });
            markDirty();

            // Sinkronkan select jika nilainya cocok
            const secSelect = document.getElementById('insp-link-section-select');
            if (secSelect) {
                let matched = false;
                for (let i = 0; i < secSelect.options.length; i++) {
                    if (secSelect.options[i].value === val) {
                        secSelect.selectedIndex = i;
                        matched = true;
                        break;
                    }
                }
                if (!matched) {
                    secSelect.value = val ? 'custom' : '';
                }
            }
        });

        on('insp-link-href', 'change', (e) => {
            showToast('🔗 Link / Target scroll disimpan');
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
            const existingBgPos = getComponentRuleStyle(sel)['background-position'] || 'center center';
            applyStyle(
                sel,
                {
                    'background-image': bgVal,
                    'background-size': 'cover',
                    'background-position': existingBgPos,
                    'background-repeat': 'no-repeat',
                },
                ['background']
            );
        });

        on('insp-bg-position-select', 'change', (e) => {
            const sel = editor.getSelected();
            if (!sel) return;
            applyStyle(sel, { 'background-position': e.target.value });
            markDirty();
            showToast(`🖼️ Posisi fokus latar diatur ke: ${e.target.value}`);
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

        // Dynamic Countdown Controls
        on('insp-countdown-target', 'input', (e) => {
            const sel = editor.getSelected();
            const cdComp = findCountdownComponent(sel);
            if (!cdComp) return;
            const targetVal = e.target.value;
            cdComp.addAttributes({ 'data-target-date': targetVal });
            updateCountdownDisplayInCanvas(cdComp, targetVal);
            markDirty();
        });

        document.querySelectorAll('.btn-cd-preset').forEach((btn) => {
            btn.addEventListener('click', () => {
                const sel = editor.getSelected();
                const cdComp = findCountdownComponent(sel);
                if (!cdComp) return;
                const days = parseInt(btn.getAttribute('data-days') || '30', 10);
                const target = new Date();
                target.setDate(target.getDate() + days);
                const yyyy = target.getFullYear();
                const mm = String(target.getMonth() + 1).padStart(2, '0');
                const dd = String(target.getDate()).padStart(2, '0');
                const hh = String(target.getHours()).padStart(2, '0');
                const min = String(target.getMinutes()).padStart(2, '0');
                const formatted = `${yyyy}-${mm}-${dd}T${hh}:${min}`;

                const input = document.getElementById('insp-countdown-target');
                if (input) input.value = formatted;
                cdComp.addAttributes({ 'data-target-date': formatted });
                updateCountdownDisplayInCanvas(cdComp, formatted);
                markDirty();
                showToast(`⏰ Tanggal target diubah (+${days} hari)!`);
            });
        });

        // Dynamic Bank Rekening Controls
        on('insp-btn-apply-bank', 'click', () => {
            const sel = editor.getSelected();
            const bankCard = findBankCardComponent(sel);
            if (!bankCard) return;

            const nameInput = document.getElementById('insp-bank-name')?.value?.trim();
            const numInput = document.getElementById('insp-bank-number')?.value?.trim();
            const holderInput = document.getElementById('insp-bank-holder')?.value?.trim();

            if (numInput) {
                const cleanNumber = numInput.replace(/[^0-9]/g, '');
                const rekComp = bankCard.find ? bankCard.find('.rek-number')[0] : null;
                if (rekComp) {
                    rekComp.set('content', '');
                    rekComp.components(numInput);
                }

                const copyBtns = bankCard.find ? bankCard.find('.btn-copy-rekening') : [];
                copyBtns.forEach((b) => b.addAttributes({ 'data-copy-text': cleanNumber }));
            }

            if (nameInput) {
                const textNodes = bankCard.find ? bankCard.find('[data-el-type="text"]') : [];
                if (textNodes.length > 0) {
                    textNodes[0].set('content', '');
                    textNodes[0].components(nameInput.toUpperCase());
                }
            }

            if (holderInput) {
                const textNodes = bankCard.find ? bankCard.find('[data-el-type="text"]') : [];
                textNodes.forEach((t) => {
                    const content = t.getEl()?.textContent || t.get('content') || '';
                    if (content.toLowerCase().includes('atas nama:')) {
                        t.set('content', '');
                        t.components(`Atas Nama: ${holderInput}`);
                    }
                });
            }

            markDirty();
            showToast('🏦 Kartu rekening berhasil diperbarui!');
        });

        // Dynamic Video Embed Controls
        on('insp-btn-apply-video', 'click', () => {
            const sel = editor.getSelected();
            const videoComp = findVideoComponent(sel);
            if (!videoComp) return;

            let url = document.getElementById('insp-video-url')?.value?.trim() || '';
            if (!url) return;

            let embedUrl = url;
            const ytMatch = url.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/|shorts\/))([\w-]{11})/);
            if (ytMatch && ytMatch[1]) {
                embedUrl = `https://www.youtube.com/embed/${ytMatch[1]}`;
            }

            videoComp.set('src', embedUrl);
            videoComp.addAttributes({ src: embedUrl });
            const vInput = document.getElementById('insp-video-url');
            if (vInput) vInput.value = embedUrl;
            markDirty();
            showToast('🎬 Video embed berhasil diperbarui!');
        });

        // Scroll Animation Controls (AOS & Keyframes)
        on('insp-anim-type', 'change', (e) => {
            const sel = editor.getSelected();
            if (!sel) return;
            const val = e.target.value;
            if (val) {
                sel.addAttributes({ 'data-aos': val, 'data-animate': val });
                previewAnimationOnComponent(sel, val);
                showToast(`✨ Efek animasi ${val} dipasang!`);
            } else {
                sel.removeAttributes(['data-aos', 'data-animate']);
                showToast('Animasi dinonaktifkan.');
            }
            markDirty();
        });

        on('insp-anim-duration', 'change', (e) => {
            const sel = editor.getSelected();
            if (!sel) return;
            sel.addAttributes({ 'data-aos-duration': e.target.value });
            markDirty();
        });

        on('insp-anim-delay', 'change', (e) => {
            const sel = editor.getSelected();
            if (!sel) return;
            sel.addAttributes({ 'data-aos-delay': e.target.value });
            markDirty();
        });

        on('insp-btn-test-anim', 'click', () => {
            const sel = editor.getSelected();
            if (!sel) return;
            const anim = sel.getAttributes()?.['data-aos'] || document.getElementById('insp-anim-type')?.value;
            if (!anim) {
                showToast('Pilih jenis animasi terlebih dahulu.', 'info');
                return;
            }
            previewAnimationOnComponent(sel, anim);
        });

        // Left Gallery Direct Upload
        on('left-gallery-upload-input', 'change', (e) => {
            uploadFilesToServer(e.target.files);
            e.target.value = '';
        });
    }

    // ==========================================
    // GLOBAL MUSIC SETTINGS MODAL CONTROLLERS
    // ==========================================
    window.openGlobalMusicModal = function () {
        const modal = document.getElementById('music-settings-modal');
        if (!modal) return;

        const music = window.__editorMetaData?.music || {
            enabled: true,
            autoplay: true,
            source: 'preset',
            preset: 'https://assets.mixkit.co/music/preview/mixkit-wedding-waltz-296.mp3',
            url: 'https://assets.mixkit.co/music/preview/mixkit-wedding-waltz-296.mp3',
            position: 'bottom-right',
        };

        const enabledToggle = document.getElementById('music-enabled-toggle');
        const autoplayToggle = document.getElementById('music-autoplay-toggle');
        if (enabledToggle) enabledToggle.checked = Boolean(music.enabled);
        if (autoplayToggle) autoplayToggle.checked = Boolean(music.autoplay);

        const localSelect = document.getElementById('music-local-select');
        if (localSelect) {
            localSelect.innerHTML = '';
            const audioAssets = mediaAssets.filter((m) => m.type === 'audio' || (m.src && m.src.endsWith('.mp3')));
            if (audioAssets.length === 0) {
                localSelect.innerHTML = '<option value="">— Belum ada MP3 di galeri —</option>';
            } else {
                audioAssets.forEach((a) => {
                    const opt = document.createElement('option');
                    opt.value = a.src;
                    opt.textContent = a.name || a.src.split('/').pop();
                    localSelect.appendChild(opt);
                });
            }
        }

        const source = music.source || 'preset';
        window.switchMusicSource(source);

        if (source === 'preset') {
            const presetSelect = document.getElementById('music-preset-select');
            if (presetSelect && music.url) presetSelect.value = music.url;
        } else if (source === 'upload') {
            if (localSelect && music.url) localSelect.value = music.url;
        } else if (source === 'custom') {
            const customInput = document.getElementById('music-custom-url-input');
            if (customInput && music.url) {
                customInput.value = music.url;
                if (music.url.includes('soundcloud.com')) {
                    const scWrapper = document.getElementById('sc-modal-preview-wrapper');
                    const scIframe = document.getElementById('sc-modal-preview-iframe');
                    if (scWrapper && scIframe) {
                        scWrapper.classList.remove('hidden');
                        scIframe.src = `https://w.soundcloud.com/player/?url=${encodeURIComponent(music.url)}&color=%23debc78&auto_play=false&hide_related=true&show_comments=false&show_user=true&show_reposts=false&show_teaser=false&visual=false`;
                    }
                }
            }
        }

        const posRadios = document.querySelectorAll('input[name="music_position"]');
        posRadios.forEach((r) => {
            r.checked = r.value === (music.position || 'bottom-right');
        });

        modal.classList.remove('hidden');
    };

    window.closeGlobalMusicModal = function () {
        const modal = document.getElementById('music-settings-modal');
        if (modal) modal.classList.add('hidden');
        const previewer = document.getElementById('global-music-previewer');
        if (previewer) {
            previewer.pause();
            previewer.src = '';
        }

        const scIframe = document.getElementById('sc-modal-preview-iframe');
        if (scIframe) {
            if (window.SC && window.SC.Widget) {
                try {
                    window.SC.Widget(scIframe).pause();
                } catch (e) {}
            }
            scIframe.src = '';
        }
        const scWrapper = document.getElementById('sc-modal-preview-wrapper');
        if (scWrapper) scWrapper.classList.add('hidden');

        const btn = document.getElementById('btn-test-preview-audio');
        if (btn) btn.textContent = '▶️ Putar';
        const st = document.getElementById('music-preview-status');
        if (st) st.textContent = 'Uji dengar audio...';
    };

    window.switchMusicSource = function (source) {
        window.__activeMusicSource = source;
        const tabs = ['preset', 'upload', 'custom'];
        tabs.forEach((t) => {
            const tabBtn = document.getElementById(`tab-music-${t}`);
            const panel = document.getElementById(`panel-music-${t}`);
            const isActive = t === source;
            if (tabBtn) {
                tabBtn.className = isActive
                    ? 'music-src-tab py-2 px-2.5 rounded-xl border border-rose-500 bg-rose-950/40 text-rose-300 font-semibold text-center transition'
                    : 'music-src-tab py-2 px-2.5 rounded-xl border border-slate-800 bg-slate-950 text-slate-400 hover:text-slate-200 font-semibold text-center transition';
            }
            if (panel) {
                panel.classList.toggle('hidden', !isActive);
            }
        });
    };

    window.testAudioPreview = function () {
        const previewer = document.getElementById('global-music-previewer');
        const btn = document.getElementById('btn-test-preview-audio');
        const st = document.getElementById('music-preview-status');
        if (!previewer) return;

        let url = '';
        const src = window.__activeMusicSource || 'preset';
        if (src === 'preset') {
            url = document.getElementById('music-preset-select')?.value;
        } else if (src === 'upload') {
            url = document.getElementById('music-local-select')?.value;
        } else if (src === 'custom') {
            url = document.getElementById('music-custom-url-input')?.value?.trim();
        }

        if (!url) {
            showToast('⚠️ Silakan pilih atau masukkan URL audio.', 'error');
            return;
        }

        // Penanganan Khusus untuk Lagu SoundCloud via SoundCloud Widget Player
        if (url.includes('soundcloud.com')) {
            // Hentikan audio MP3 jika sedang berputar agar tidak tumpang tindih
            if (!previewer.paused) {
                previewer.pause();
            }
            const scWrapper = document.getElementById('sc-modal-preview-wrapper');
            const scIframe = document.getElementById('sc-modal-preview-iframe');
            if (scWrapper && scIframe) {
                scWrapper.classList.remove('hidden');
                const encodedUrl = encodeURIComponent(url);
                const targetSrc = `https://w.soundcloud.com/player/?url=${encodedUrl}&color=%23debc78&auto_play=true&hide_related=true&show_comments=false&show_user=true&show_reposts=false&show_teaser=false&visual=false`;

                if (!scIframe.src || !scIframe.src.includes(encodedUrl)) {
                    scIframe.src = targetSrc;
                    if (btn) btn.textContent = '⏸️ Jeda';
                    if (st) st.textContent = 'Memuat & memutar SoundCloud...';
                    showToast('📻 Memutar lagu dari SoundCloud!', 'info');
                    return;
                }

                if (window.SC && window.SC.Widget) {
                    const widget = window.SC.Widget(scIframe);
                    widget.isPaused((isPaused) => {
                        if (isPaused) {
                            widget.play();
                            if (btn) btn.textContent = '⏸️ Jeda';
                            if (st) st.textContent = 'Sedang memutar SoundCloud...';
                        } else {
                            widget.pause();
                            if (btn) btn.textContent = '▶️ Putar';
                            if (st) st.textContent = 'SoundCloud dijeda';
                        }
                    });
                } else {
                    scIframe.contentWindow.postMessage('{"method":"toggle"}', '*');
                    if (btn) btn.textContent = btn.textContent === '⏸️ Jeda' ? '▶️ Putar' : '⏸️ Jeda';
                }
            }
            return;
        }

        // Hentikan SoundCloud jika sebelumnya sedang diputar agar tidak tumpang tindih
        const scIframeActive = document.getElementById('sc-modal-preview-iframe');
        if (scIframeActive && scIframeActive.src && window.SC && window.SC.Widget) {
            try {
                window.SC.Widget(scIframeActive).pause();
            } catch (e) {}
        }

        // Penanganan Format Audio MP3 Biasa (jika lagu sama sedang diputar, jeda; jika lagu berbeda, langsung ganti & putar)
        const resolvedUrl = new URL(url, window.location.origin).href;
        if (!previewer.paused && previewer.src === resolvedUrl) {
            previewer.pause();
            if (btn) btn.textContent = '▶️ Putar';
            if (st) st.textContent = 'Audio dijeda';
            return;
        }

        previewer.src = url;
        previewer.play().then(() => {
            if (btn) btn.textContent = '⏸️ Jeda';
            if (st) st.textContent = 'Sedang memutar musik...';
        }).catch((e) => {
            console.error(e);
            if (st) st.textContent = 'Gagal memutar audio';
            showToast('❌ Gagal memutar audio.', 'error');
        });
    };

    window.saveGlobalMusicSettings = function () {
        const enabled = document.getElementById('music-enabled-toggle')?.checked ?? true;
        const autoplay = document.getElementById('music-autoplay-toggle')?.checked ?? true;
        const source = window.__activeMusicSource || 'preset';

        let url = '';
        if (source === 'preset') {
            url = document.getElementById('music-preset-select')?.value || 'https://assets.mixkit.co/music/preview/mixkit-wedding-waltz-296.mp3';
        } else if (source === 'upload') {
            url = document.getElementById('music-local-select')?.value || '';
        } else if (source === 'custom') {
            url = document.getElementById('music-custom-url-input')?.value?.trim() || '';
        }

        if (enabled && !url) {
            showToast('⚠️ Pilih atau masukkan tautan musik terlebih dahulu sebelum menyimpan.', 'error');
            return;
        }

        const posEl = document.querySelector('input[name="music_position"]:checked');
        const position = posEl ? posEl.value : 'bottom-right';

        window.__editorMetaData = {
            ...(window.__editorMetaData || {}),
            music: {
                enabled,
                autoplay,
                source,
                url,
                position,
            },
        };

        markDirty();
        showToast('✅ Pengaturan musik latar global tersimpan!');
        window.closeGlobalMusicModal();
    };

    // Upload MP3 handler from Music Modal
    const musicFileInput = document.getElementById('music-file-upload-input');
    if (musicFileInput) {
        musicFileInput.addEventListener('change', async (e) => {
            const file = e.target.files[0];
            if (!file) return;

            const st = document.getElementById('music-upload-status');
            if (st) {
                st.textContent = `⏳ Mengunggah ${file.name}...`;
                st.classList.remove('hidden');
            }

            const formData = new FormData();
            formData.append('files[]', file);

            try {
                const res = await fetch(uploadUrl, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, Accept: 'application/json' },
                    body: formData,
                });
                const data = await res.json();
                if (data.data && data.data.length > 0) {
                    const uploaded = data.data[0];
                    mediaAssets.push(uploaded);
                    renderLeftGallery();

                    const localSelect = document.getElementById('music-local-select');
                    if (localSelect) {
                        const emptyOpt = localSelect.querySelector('option[value=""]');
                        if (emptyOpt) emptyOpt.remove();
                        const opt = document.createElement('option');
                        opt.value = uploaded.src;
                        opt.textContent = uploaded.name || file.name;
                        localSelect.appendChild(opt);
                        localSelect.value = uploaded.src;
                    }
                    if (st) st.textContent = `✅ Berhasil mengunggah ${file.name}`;
                    showToast('✅ Musik MP3 berhasil diunggah!');
                } else {
                    if (st) st.textContent = '❌ Gagal mengunggah file';
                    showToast('❌ ' + (data.error || 'Gagal mengunggah file'), 'error');
                }
            } catch (err) {
                console.error(err);
                if (st) st.textContent = '❌ Terjadi kesalahan saat mengunggah';
                showToast('❌ Terjadi kesalahan koneksi saat upload.', 'error');
            }
            e.target.value = '';
        });
    }

    // Auto-detect SoundCloud URL on typing/paste
    const customUrlInput = document.getElementById('music-custom-url-input');
    if (customUrlInput) {
        customUrlInput.addEventListener('input', (e) => {
            const val = e.target.value.trim();
            const scWrapper = document.getElementById('sc-modal-preview-wrapper');
            const scIframe = document.getElementById('sc-modal-preview-iframe');
            if (val.includes('soundcloud.com')) {
                if (scWrapper && scIframe) {
                    scWrapper.classList.remove('hidden');
                    const encoded = encodeURIComponent(val);
                    if (!scIframe.src || !scIframe.src.includes(encoded)) {
                        scIframe.src = `https://w.soundcloud.com/player/?url=${encoded}&color=%23debc78&auto_play=false&hide_related=true&show_comments=false&show_user=true&show_reposts=false&show_teaser=false&visual=false`;
                    }
                }
            } else if (scWrapper) {
                scWrapper.classList.add('hidden');
                if (scIframe) scIframe.src = '';
            }
        });
    }

    // ==========================================
    // SYNCHRONIZED BLOCKS FOLLOWING BLUEPRINT (template_engine/instruksi.md)
    // ==========================================
    const bm = editor.BlockManager;

    // ------------------------------------------
    // KATEGORI 1: SAMPUL & SISTEM (COVER & AMBIENT)
    // ------------------------------------------
    bm.add('block-cover-gate', {
        label: '<div class="text-xl mb-1">👰</div><div>Cover Undangan</div>',
        category: '1. Sampul & Sistem',
        content: `
            <section data-el-type="section" data-gjs-custom-name="👰 Sampul Pembuka" id="sampul" class="cover-section" style="position: relative; overflow: hidden; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; background-color: #060a17; background-image: linear-gradient(rgba(6, 10, 23, 0.75), rgba(6, 10, 23, 0.88)), url('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center; background-repeat: no-repeat; padding-top: 60px; padding-bottom: 60px; padding-left: 20px; padding-right: 20px;">
                <img data-el-type="decoration" data-gjs-custom-name="✨ Ornamen Kiri Atas" data-pos-x="0" data-pos-y="0" data-rotate="0" data-flip-x="0" data-flip-y="0" src="${DEFAULT_ORNAMENT_SVG}" alt="Ornamen" style="position: absolute; left: 0%; top: 0%; width: 120px; height: auto; opacity: 0.85; z-index: 1; transform: rotate(0deg) scaleX(1) scaleY(1);">
                <img data-el-type="decoration" data-gjs-custom-name="✨ Ornamen Kanan Bawah" data-pos-x="68" data-pos-y="82" data-rotate="180" data-flip-x="0" data-flip-y="0" src="${DEFAULT_ORNAMENT_SVG}" alt="Ornamen" style="position: absolute; left: 68%; top: 82%; width: 120px; height: auto; opacity: 0.85; z-index: 1; transform: rotate(180deg) scaleX(1) scaleY(1);">
                <div data-el-type="card" data-gjs-custom-name="📦 Konten Sampul" style="position: relative; z-index: 10; display: flex; flex-direction: column; align-items: center; width: 100%; max-width: 420px; background-color: transparent;">
                    <div data-el-type="text" data-gjs-custom-name="🔤 Monogram Inisial" style="width: 64px; height: 64px; border-radius: 9999px; border-width: 1px; border-style: solid; border-color: #debc78; background-color: rgba(6, 10, 23, 0.45); display: flex; align-items: center; justify-content: center; margin-bottom: 20px; color: #debc78; font-family: 'Cinzel', serif; font-size: 18px; letter-spacing: 2px;">R &amp; J</div>
                    <p data-el-type="text" data-gjs-custom-name="📝 Subjudul Sampul" style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; color: #debc78; margin-top: 0px; margin-bottom: 10px;">The Wedding Celebration Of</p>
                    <h1 data-el-type="text" data-gjs-custom-name="🔤 Nama Pengantin" style="font-family: 'Playfair Display', serif; font-size: 42px; font-weight: 700; color: #ffffff; margin-top: 0px; margin-bottom: 10px; line-height: 1.2;">Romeo &amp; Juliet</h1>
                    <div data-el-type="shape" data-gjs-custom-name="🔷 Garis Aksen Emas" style="width: 80px; height: 2px; background-color: #debc78; border-radius: 9999px; opacity: 0.85; margin-top: 4px; margin-bottom: 14px;"></div>
                    <p data-el-type="text" data-gjs-custom-name="📝 Tanggal & Kota" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; color: #cbd5e1; font-weight: 300; margin-top: 0px; margin-bottom: 28px;">Minggu, 15 Desember 2026 &bull; Surabaya, Jawa Timur</p>
                    <div data-el-type="card" data-gjs-custom-name="🗂️ Kartu Nama Tamu" style="position: relative; background-color: rgba(11, 19, 41, 0.75); border-width: 1px; border-style: solid; border-color: #c59b43; border-radius: 16px; padding-top: 18px; padding-bottom: 18px; padding-left: 24px; padding-right: 24px; max-width: 360px; width: 100%; margin-bottom: 28px;">
                        <p data-el-type="text" data-gjs-custom-name="📝 Label Kepada Yth" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: #94a3b8; margin-top: 0px; margin-bottom: 6px;">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
                        <div data-el-type="text" data-gjs-custom-name="🔤 Nama Tamu Undangan" style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: #e9d4a6;">{{guest_name}}</div>
                    </div>
                    <a data-el-type="button" data-gjs-custom-name="🔘 Tombol Buka Undangan" href="#mempelai" class="btn-open-invitation" style="display: inline-flex; align-items: center; gap: 8px; padding-top: 14px; padding-bottom: 14px; padding-left: 36px; padding-right: 36px; border-radius: 9999px; background-color: #c59b43; color: #060a17; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; text-decoration: none;">💌 Buka Undangan</a>
                </div>
            </section>
        `,
    });

    bm.add('block-bottom-nav', {
        label: '<div class="text-xl mb-1">🧭</div><div>Navigasi Melayang</div>',
        category: '1. Sampul & Sistem',
        content: `
            <nav data-el-type="card" data-gjs-custom-name="🧭 Navigasi Cepat Melayang" class="wedding-bottom-nav" style="position: fixed; bottom: 16px; left: 50%; transform: translateX(-50%); z-index: 90; display: flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 9999px; background-color: rgba(15, 23, 42, 0.88); backdrop-filter: blur(12px); border: 1px solid rgba(222, 188, 120, 0.4); box-shadow: 0 10px 30px rgba(0,0,0,0.5); max-width: 90vw;">
                <a data-el-type="button" data-gjs-custom-name="🔘 Nav Sampul" href="#sampul" style="display: flex; flex-direction: column; align-items: center; color: #debc78; font-size: 10px; font-weight: 600; text-decoration: none; padding: 4px 8px;"><span style="font-size: 15px;">🏠</span><span>Sampul</span></a>
                <a data-el-type="button" data-gjs-custom-name="🔘 Nav Mempelai" href="#mempelai" style="display: flex; flex-direction: column; align-items: center; color: #cbd5e1; font-size: 10px; font-weight: 600; text-decoration: none; padding: 4px 8px;"><span style="font-size: 15px;">💑</span><span>Mempelai</span></a>
                <a data-el-type="button" data-gjs-custom-name="🔘 Nav Acara" href="#acara" style="display: flex; flex-direction: column; align-items: center; color: #cbd5e1; font-size: 10px; font-weight: 600; text-decoration: none; padding: 4px 8px;"><span style="font-size: 15px;">🗓️</span><span>Acara</span></a>
                <a data-el-type="button" data-gjs-custom-name="🔘 Nav Galeri" href="#galeri" style="display: flex; flex-direction: column; align-items: center; color: #cbd5e1; font-size: 10px; font-weight: 600; text-decoration: none; padding: 4px 8px;"><span style="font-size: 15px;">📷</span><span>Galeri</span></a>
                <a data-el-type="button" data-gjs-custom-name="🔘 Nav Amplop" href="#amplop" style="display: flex; flex-direction: column; align-items: center; color: #cbd5e1; font-size: 10px; font-weight: 600; text-decoration: none; padding: 4px 8px;"><span style="font-size: 15px;">💳</span><span>Kado</span></a>
            </nav>
        `,
    });

    bm.add('block-hero-header', {
        label: '<div class="text-xl mb-1">👑</div><div>Hero Monogram</div>',
        category: '1. Sampul & Sistem',
        content: `
            <section data-el-type="section" data-gjs-custom-name="👑 Hero Header" style="position: relative; overflow: hidden; padding-top: 60px; padding-bottom: 60px; padding-left: 20px; padding-right: 20px; background-color: #0b1329; text-align: center;">
                <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Hero" style="position: relative; z-index: 10; max-width: 520px; margin-left: auto; margin-right: auto; background-color: transparent;">
                    <div data-el-type="text" data-gjs-custom-name="🔤 Monogram Aksen" style="width: 54px; height: 54px; border-radius: 9999px; border: 1px solid #debc78; margin: 0 auto 16px; display: flex; align-items: center; justify-content: center; color: #debc78; font-family: 'Cinzel', serif; font-size: 16px;">R &amp; J</div>
                    <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Hero" style="font-family: 'Playfair Display', serif; font-size: 32px; font-weight: 700; color: #ffffff; margin-bottom: 8px;">Romeo &amp; Juliet</h2>
                    <p data-el-type="text" data-gjs-custom-name="📝 Tanggal Hero" style="font-size: 13px; color: #debc78; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 24px;">15 . 12 . 2026</p>
                    <img data-el-type="image" data-gjs-custom-name="🖼️ Foto Utama Hero" src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80" alt="Hero Photo" style="width: 100%; height: 320px; object-fit: cover; border-radius: 24px; border: 2px solid #3d3118; display: block;">
                </div>
            </section>
        `,
    });

    // ------------------------------------------
    // KATEGORI 2: KONTEN ACARA & PASANGAN (CORE SECTIONS)
    // ------------------------------------------
    bm.add('block-greeting-quote', {
        label: '<div class="text-xl mb-1">📖</div><div>Salam & Ayat</div>',
        category: '2. Acara & Pasangan',
        content: `
            <section data-el-type="section" data-gjs-custom-name="📖 Bagian Doa & Ayat" style="position: relative; overflow: hidden; padding-top: 60px; padding-bottom: 60px; padding-left: 20px; padding-right: 20px; background-color: #0b1329; text-align: center; border-bottom: 1px solid #2c2416;">
                <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Ayat" style="position: relative; z-index: 10; max-width: 640px; margin-left: auto; margin-right: auto; background-color: transparent;">
                    <p data-el-type="text" data-gjs-custom-name="🔤 Bismillah / Salam" style="color: #debc78; font-size: 24px; font-family: 'Great Vibes', cursive; margin-bottom: 12px;">~ Bismillahir Rahmanir Rahim ~</p>
                    <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Ayat" style="font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 700; color: #ffffff; margin-bottom: 16px;">Mahasuci Allah Yang Menciptakan Pasangan</h2>
                    <p data-el-type="text" data-gjs-custom-name="📝 Isi Ayat" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; color: #cbd5e1; font-style: italic; line-height: 1.8; margin-bottom: 16px;">
                        &ldquo;Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.&rdquo;
                    </p>
                    <div data-el-type="shape" data-gjs-custom-name="🔷 Garis Pemisah" style="width: 60px; height: 2px; background-color: #c59b43; border-radius: 9999px; opacity: 0.7; margin: 0 auto 14px;"></div>
                    <p data-el-type="text" data-gjs-custom-name="📝 Sumber Ayat" style="font-family: 'Cinzel', serif; font-size: 12px; font-weight: 600; color: #debc78; letter-spacing: 2px; margin: 0;">— QS. Ar-Rum : 21 —</p>
                </div>
            </section>
        `,
    });

    bm.add('block-couple-profile', {
        label: '<div class="text-xl mb-1">💑</div><div>Profil Mempelai</div>',
        category: '2. Acara & Pasangan',
        content: `
            <section id="mempelai" data-el-type="section" data-gjs-custom-name="💑 Bagian Profil Mempelai" style="position: relative; overflow: hidden; padding-top: 70px; padding-bottom: 70px; padding-left: 20px; padding-right: 20px; background-color: #060a17; text-align: center;">
                <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Profil" style="position: relative; z-index: 10; max-width: 800px; margin-left: auto; margin-right: auto; background-color: transparent;">
                    <p data-el-type="text" data-gjs-custom-name="📝 Subjudul Mempelai" style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: #debc78; margin-bottom: 8px;">Mempelai Yang Berbahagia</p>
                    <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Mempelai" style="font-family: 'Playfair Display', serif; font-size: 30px; font-weight: 700; color: #ffffff; margin-bottom: 36px;">Dua Hati Menjadi Satu Janji</h2>
                    <div data-el-type="card" data-gjs-custom-name="🗂️ Grid Mempelai" style="position: relative; display: flex; flex-wrap: wrap; justify-content: center; gap: 24px; background-color: transparent;">
                        <!-- Pria -->
                        <div data-el-type="card" data-gjs-custom-name="🤵 Kartu Mempelai Pria" style="position: relative; overflow: hidden; flex: 1; min-width: 260px; background-color: #0b1329; border: 1px solid #3d3118; border-radius: 24px; padding: 32px 20px;">
                            <img data-el-type="image" data-gjs-custom-name="🖼️ Foto Mempelai Pria" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80" alt="Groom" style="width: 130px; height: 130px; border-radius: 9999px; object-fit: cover; margin: 0 auto 16px; border: 3px solid #debc78; display: block;">
                            <h3 data-el-type="text" data-gjs-custom-name="🔤 Nama Pria" style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 6px;">Dimas Prasetyo, S.T.</h3>
                            <p data-el-type="text" data-gjs-custom-name="📝 Peran Pria" style="font-size: 12px; color: #debc78; font-weight: 600; margin-bottom: 12px;">Mempelai Pria</p>
                            <p data-el-type="text" data-gjs-custom-name="📝 Ortu Pria" style="font-size: 13px; color: #cbd5e1; line-height: 1.6; margin-bottom: 16px;">Putra dari Bpk. Bambang Soediro &amp; Ibu Sri Utami</p>
                            <a data-el-type="button" data-gjs-custom-name="🔘 IG Pria" href="https://instagram.com" style="display: inline-block; padding: 6px 18px; border-radius: 9999px; background-color: #16203d; border: 1px solid #c59b43; color: #debc78; font-size: 12px; text-decoration: none;">@dimas.prasetyo</a>
                        </div>
                        <!-- Wanita -->
                        <div data-el-type="card" data-gjs-custom-name="👰 Kartu Mempelai Wanita" style="position: relative; overflow: hidden; flex: 1; min-width: 260px; background-color: #0b1329; border: 1px solid #3d3118; border-radius: 24px; padding: 32px 20px;">
                            <img data-el-type="image" data-gjs-custom-name="🖼️ Foto Mempelai Wanita" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80" alt="Bride" style="width: 130px; height: 130px; border-radius: 9999px; object-fit: cover; margin: 0 auto 16px; border: 3px solid #debc78; display: block;">
                            <h3 data-el-type="text" data-gjs-custom-name="🔤 Nama Wanita" style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 6px;">dr. Anisa Rahmawati</h3>
                            <p data-el-type="text" data-gjs-custom-name="📝 Peran Wanita" style="font-size: 12px; color: #debc78; font-weight: 600; margin-bottom: 12px;">Mempelai Wanita</p>
                            <p data-el-type="text" data-gjs-custom-name="📝 Ortu Wanita" style="font-size: 13px; color: #cbd5e1; line-height: 1.6; margin-bottom: 16px;">Putri dari Bpk. Dr. Suryono &amp; Ibu Hj. Fatimah</p>
                            <a data-el-type="button" data-gjs-custom-name="🔘 IG Wanita" href="https://instagram.com" style="display: inline-block; padding: 6px 18px; border-radius: 9999px; background-color: #16203d; border: 1px solid #c59b43; color: #debc78; font-size: 12px; text-decoration: none;">@anisa.rahma</a>
                        </div>
                    </div>
                </div>
            </section>
        `,
    });

    bm.add('block-event-schedule', {
        label: '<div class="text-xl mb-1">🗓️</div><div>Jadwal Acara</div>',
        category: '2. Acara & Pasangan',
        content: `
            <section id="acara" data-el-type="section" data-gjs-custom-name="🗓️ Bagian Jadwal Acara" style="position: relative; overflow: hidden; padding-top: 70px; padding-bottom: 70px; padding-left: 20px; padding-right: 20px; background-color: #060a17; text-align: center;">
                <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Jadwal" style="position: relative; z-index: 10; max-width: 800px; margin-left: auto; margin-right: auto; background-color: transparent;">
                    <p data-el-type="text" data-gjs-custom-name="📝 Subjudul Acara" style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: #debc78; margin-bottom: 8px;">Agenda Bahagia</p>
                    <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Acara" style="font-family: 'Playfair Display', serif; font-size: 30px; font-weight: 700; color: #ffffff; margin-bottom: 36px;">Rangkaian Acara Pernikahan</h2>
                    <div data-el-type="card" data-gjs-custom-name="🗂️ Grid Kartu Acara" style="position: relative; display: flex; flex-wrap: wrap; justify-content: center; gap: 24px; background-color: transparent;">
                        <!-- Acara 1 -->
                        <div data-el-type="card" data-gjs-custom-name="💍 Kartu Akad / Pokok" style="position: relative; overflow: hidden; flex: 1; min-width: 270px; background-color: #0b1329; border: 1px solid #3d3118; border-radius: 20px; padding: 32px 24px;">
                            <div data-el-type="text" data-gjs-custom-name="🔤 Ikon Acara 1" style="font-size: 32px; margin-bottom: 12px;">💍</div>
                            <h3 data-el-type="text" data-gjs-custom-name="🔤 Nama Acara 1" style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 10px;">Akad Nikah / Pemberkatan</h3>
                            <p data-el-type="text" data-gjs-custom-name="📝 Waktu Acara 1" style="font-size: 13px; color: #debc78; font-weight: 600; margin-bottom: 10px;">Minggu, 15 Desember 2026<br>08.00 - 10.00 WIB</p>
                            <p data-el-type="text" data-gjs-custom-name="📝 Lokasi Acara 1" style="font-size: 13px; color: #cbd5e1; line-height: 1.6; margin-bottom: 20px;">Masjid Al-Akbar / Gedung Pernikahan<br>Jl. Pagesangan No. 1, Surabaya</p>
                            <a data-el-type="button" data-gjs-custom-name="🔘 Tombol Maps 1" href="https://maps.google.com" target="_blank" style="display: inline-block; padding: 8px 20px; border-radius: 9999px; background-color: #c59b43; color: #060a17; font-size: 12px; font-weight: 700; text-decoration: none;">📍 Google Maps</a>
                        </div>
                        <!-- Acara 2 -->
                        <div data-el-type="card" data-gjs-custom-name="🥂 Kartu Resepsi" style="position: relative; overflow: hidden; flex: 1; min-width: 270px; background-color: #0b1329; border: 1px solid #3d3118; border-radius: 20px; padding: 32px 24px;">
                            <div data-el-type="text" data-gjs-custom-name="🔤 Ikon Acara 2" style="font-size: 32px; margin-bottom: 12px;">🥂</div>
                            <h3 data-el-type="text" data-gjs-custom-name="🔤 Nama Acara 2" style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 10px;">Resepsi Pernikahan</h3>
                            <p data-el-type="text" data-gjs-custom-name="📝 Waktu Acara 2" style="font-size: 13px; color: #debc78; font-weight: 600; margin-bottom: 10px;">Minggu, 15 Desember 2026<br>11.30 - 15.00 WIB</p>
                            <p data-el-type="text" data-gjs-custom-name="📝 Lokasi Acara 2" style="font-size: 13px; color: #cbd5e1; line-height: 1.6; margin-bottom: 20px;">Grand Ballroom Hotel Majapahit<br>Jl. Tunjungan No. 65, Surabaya</p>
                            <a data-el-type="button" data-gjs-custom-name="🔘 Tombol Maps 2" href="https://maps.google.com" target="_blank" style="display: inline-block; padding: 8px 20px; border-radius: 9999px; background-color: #c59b43; color: #060a17; font-size: 12px; font-weight: 700; text-decoration: none;">📍 Google Maps</a>
                        </div>
                    </div>
                </div>
            </section>
        `,
    });

    bm.add('block-countdown', {
        label: '<div class="text-xl mb-1">⏰</div><div>Hitung Mundur</div>',
        category: '2. Acara & Pasangan',
        content: `
            <section data-el-type="section" data-gjs-custom-name="⏰ Bagian Hitung Mundur" class="wedding-countdown-section" style="position: relative; overflow: hidden; padding-top: 60px; padding-bottom: 60px; padding-left: 20px; padding-right: 20px; background-color: #0b1329; text-align: center;">
                <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Countdown" style="position: relative; z-index: 10; max-width: 520px; margin-left: auto; margin-right: auto; background-color: transparent;">
                    <p data-el-type="text" data-gjs-custom-name="📝 Subjudul Countdown" style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: #debc78; margin-bottom: 8px;">Save The Date</p>
                    <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Countdown" style="font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 700; color: #ffffff; margin-bottom: 24px;">Menghitung Hari Bahagia</h2>
                    <div data-el-type="card" data-gjs-custom-name="🗂️ Grid 4 Kotak Waktu" class="wedding-countdown" data-target-date="2026-12-15T08:00" style="position: relative; display: flex; justify-content: center; gap: 12px; margin-bottom: 24px; background-color: transparent;">
                        <div data-el-type="card" data-gjs-custom-name="📦 Kotak Hari" style="background-color: #16203d; border: 1px solid #3d3118; border-radius: 12px; padding: 14px; min-width: 70px;">
                            <div data-el-type="text" data-gjs-custom-name="🔤 Angka Hari" class="cd-days" style="font-family: 'Cinzel', serif; font-size: 24px; font-weight: 700; color: #debc78;">180</div>
                            <div data-el-type="text" data-gjs-custom-name="📝 Label Hari" style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; margin-top: 4px;">Hari</div>
                        </div>
                        <div data-el-type="card" data-gjs-custom-name="📦 Kotak Jam" style="background-color: #16203d; border: 1px solid #3d3118; border-radius: 12px; padding: 14px; min-width: 70px;">
                            <div data-el-type="text" data-gjs-custom-name="🔤 Angka Jam" class="cd-hours" style="font-family: 'Cinzel', serif; font-size: 24px; font-weight: 700; color: #debc78;">12</div>
                            <div data-el-type="text" data-gjs-custom-name="📝 Label Jam" style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; margin-top: 4px;">Jam</div>
                        </div>
                        <div data-el-type="card" data-gjs-custom-name="📦 Kotak Menit" style="background-color: #16203d; border: 1px solid #3d3118; border-radius: 12px; padding: 14px; min-width: 70px;">
                            <div data-el-type="text" data-gjs-custom-name="🔤 Angka Menit" class="cd-minutes" style="font-family: 'Cinzel', serif; font-size: 24px; font-weight: 700; color: #debc78;">30</div>
                            <div data-el-type="text" data-gjs-custom-name="📝 Label Menit" style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; margin-top: 4px;">Menit</div>
                        </div>
                        <div data-el-type="card" data-gjs-custom-name="📦 Kotak Detik" style="background-color: #16203d; border: 1px solid #3d3118; border-radius: 12px; padding: 14px; min-width: 70px;">
                            <div data-el-type="text" data-gjs-custom-name="🔤 Angka Detik" class="cd-seconds" style="font-family: 'Cinzel', serif; font-size: 24px; font-weight: 700; color: #debc78;">45</div>
                            <div data-el-type="text" data-gjs-custom-name="📝 Label Detik" style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; margin-top: 4px;">Detik</div>
                        </div>
                    </div>
                    <a data-el-type="button" data-gjs-custom-name="🔘 Simpan Kalender" href="#acara" style="display: inline-block; padding: 10px 24px; border-radius: 9999px; background-color: #c59b43; color: #060a17; font-size: 12px; font-weight: 700; text-decoration: none;">📅 Tambahkan ke Google Calendar</a>
                </div>
            </section>
        `,
    });

    bm.add('block-live-streaming', {
        label: '<div class="text-xl mb-1">🎥</div><div>Siaran Langsung</div>',
        category: '2. Acara & Pasangan',
        content: `
            <section data-el-type="section" data-gjs-custom-name="🎥 Bagian Live Streaming" style="position: relative; overflow: hidden; padding-top: 50px; padding-bottom: 50px; padding-left: 20px; padding-right: 20px; background-color: #060a17; text-align: center;">
                <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Live Stream" style="position: relative; z-index: 10; max-width: 500px; margin-left: auto; margin-right: auto; background-color: #0b1329; border: 1px solid #3d3118; border-radius: 20px; padding: 30px 24px;">
                    <div data-el-type="text" data-gjs-custom-name="🔤 Ikon Live" style="font-size: 36px; margin-bottom: 12px;">📡</div>
                    <h3 data-el-type="text" data-gjs-custom-name="🔤 Judul Live" style="font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 700; color: #ffffff; margin-bottom: 8px;">Siaran Langsung Pernikahan</h3>
                    <p data-el-type="text" data-gjs-custom-name="📝 Keterangan Live" style="font-size: 13px; color: #cbd5e1; line-height: 1.6; margin-bottom: 20px;">Bagi keluarga dan kerabat yang berhalangan hadir secara langsung, silakan bergabung secara virtual:</p>
                    <a data-el-type="button" data-gjs-custom-name="🔘 Tombol Nonton Live" href="https://youtube.com/live" target="_blank" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 28px; border-radius: 9999px; background-color: #ef4444; color: #ffffff; font-weight: 700; font-size: 13px; text-decoration: none;">▶️ Tonton di YouTube Live</a>
                </div>
            </section>
        `,
    });

    // ------------------------------------------
    // KATEGORI 3: MEDIA & CERITA (GALLERY & STORY)
    // ------------------------------------------
    bm.add('block-gallery-grid', {
        label: '<div class="text-xl mb-1">📷</div><div>Galeri Foto</div>',
        category: '3. Media & Cerita',
        content: `
            <section id="galeri" data-component-type="gallery" data-el-type="section" data-gjs-custom-name="📷 Bagian Galeri Prewedding" style="position: relative; overflow: hidden; padding-top: 70px; padding-bottom: 70px; padding-left: 20px; padding-right: 20px; background-color: #0b1329; text-align: center;">
                <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Galeri" style="position: relative; z-index: 10; max-width: 800px; margin-left: auto; margin-right: auto; background-color: transparent;">
                    <p data-el-type="text" data-gjs-custom-name="📝 Subjudul Galeri" style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: #debc78; margin-bottom: 8px;">Koleksi Kenangan</p>
                    <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Galeri" style="font-family: 'Playfair Display', serif; font-size: 30px; font-weight: 700; color: #ffffff; margin-bottom: 30px;">Momen Bahagia Kami</h2>
                    <div data-gallery-grid="true" data-gallery-count="4" data-el-type="card" data-gjs-custom-name="🗂️ Grid Foto Prewedding" style="position: relative; display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; background-color: transparent;">
                        <img data-el-type="image" data-gjs-custom-name="🖼️ Foto Prewedding 1" src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80" alt="Galeri 1" style="width: 100%; height: 220px; object-fit: cover; object-position: 50% 50%; border-radius: 14px; border: 1px solid #3d3118; display: block;">
                        <img data-el-type="image" data-gjs-custom-name="🖼️ Foto Prewedding 2" src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=600&q=80" alt="Galeri 2" style="width: 100%; height: 220px; object-fit: cover; object-position: 50% 50%; border-radius: 14px; border: 1px solid #3d3118; display: block;">
                        <img data-el-type="image" data-gjs-custom-name="🖼️ Foto Prewedding 3" src="https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=600&q=80" alt="Galeri 3" style="width: 100%; height: 220px; object-fit: cover; object-position: 50% 50%; border-radius: 14px; border: 1px solid #3d3118; display: block;">
                        <img data-el-type="image" data-gjs-custom-name="🖼️ Foto Prewedding 4" src="https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?auto=format&fit=crop&w=600&q=80" alt="Galeri 4" style="width: 100%; height: 220px; object-fit: cover; object-position: 50% 50%; border-radius: 14px; border: 1px solid #3d3118; display: block;">
                    </div>
                </div>
            </section>
        `,
    });

    bm.add('block-video-film', {
        label: '<div class="text-xl mb-1">🎬</div><div>Video Film</div>',
        category: '3. Media & Cerita',
        content: `
            <section data-el-type="section" data-gjs-custom-name="🎬 Bagian Video Film" style="position: relative; overflow: hidden; padding-top: 60px; padding-bottom: 60px; padding-left: 20px; padding-right: 20px; background-color: #060a17; text-align: center;">
                <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Video" style="position: relative; z-index: 10; max-width: 640px; margin-left: auto; margin-right: auto; background-color: transparent;">
                    <p data-el-type="text" data-gjs-custom-name="📝 Subjudul Video" style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: #debc78; margin-bottom: 8px;">Cinematic Film</p>
                    <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Video" style="font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: #ffffff; margin-bottom: 24px;">Video Prewedding</h2>
                    <div data-el-type="card" data-gjs-custom-name="📦 Kotak Video 16:9" style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 20px; border: 1px solid #3d3118; background-color: #000000;">
                        <iframe style="position: absolute; top:0; left:0; width:100%; height:100%; border:0;" src="https://www.youtube.com/embed/dQw4w9WgXcQ" title="Video Prewedding" allowfullscreen></iframe>
                    </div>
                </div>
            </section>
        `,
    });

    bm.add('block-love-story', {
        label: '<div class="text-xl mb-1">💖</div><div>Cerita Cinta</div>',
        category: '3. Media & Cerita',
        content: `
            <section data-el-type="section" data-gjs-custom-name="💖 Bagian Cerita Cinta" style="position: relative; overflow: hidden; padding-top: 70px; padding-bottom: 70px; padding-left: 20px; padding-right: 20px; background-color: #0b1329; text-align: center;">
                <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Cerita" style="position: relative; z-index: 10; max-width: 600px; margin-left: auto; margin-right: auto; background-color: transparent;">
                    <p data-el-type="text" data-gjs-custom-name="📝 Subjudul Cerita" style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: #debc78; margin-bottom: 8px;">Our Love Journey</p>
                    <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Cerita" style="font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: #ffffff; margin-bottom: 36px;">Kisah Dua Hati</h2>
                    <div data-el-type="card" data-gjs-custom-name="🗂️ Timeline List" style="position: relative; display: flex; flex-direction: column; gap: 20px; text-align: left; background-color: transparent;">
                        <!-- Momen 1 -->
                        <div data-el-type="card" data-gjs-custom-name="📦 Momen Pertama Bertemu" style="background-color: #060a17; border: 1px solid #3d3118; border-radius: 16px; padding: 20px 24px;">
                            <span data-el-type="text" data-gjs-custom-name="📝 Tahun Momen 1" style="font-size: 11px; font-weight: 700; color: #debc78; text-transform: uppercase; letter-spacing: 1.5px;">2022 &bull; Awal Pertemuan</span>
                            <h3 data-el-type="text" data-gjs-custom-name="🔤 Judul Momen 1" style="font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; color: #ffffff; margin: 6px 0 8px;">Pandangan Pertama di Kampus</h3>
                            <p data-el-type="text" data-gjs-custom-name="📝 Cerita Momen 1" style="font-size: 13px; color: #cbd5e1; line-height: 1.6; margin: 0;">Takdir mempertemukan kami dalam sebuah kegiatan bersama, bermula dari obrolan sederhana hingga saling mengagumi.</p>
                        </div>
                        <!-- Momen 2 -->
                        <div data-el-type="card" data-gjs-custom-name="📦 Momen Komitmen" style="background-color: #060a17; border: 1px solid #3d3118; border-radius: 16px; padding: 20px 24px;">
                            <span data-el-type="text" data-gjs-custom-name="📝 Tahun Momen 2" style="font-size: 11px; font-weight: 700; color: #debc78; text-transform: uppercase; letter-spacing: 1.5px;">2024 &bull; Menjalin Hubungan</span>
                            <h3 data-el-type="text" data-gjs-custom-name="🔤 Judul Momen 2" style="font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; color: #ffffff; margin: 6px 0 8px;">Tumbuh Bersama &amp; Saling Mendukung</h3>
                            <p data-el-type="text" data-gjs-custom-name="📝 Cerita Momen 2" style="font-size: 13px; color: #cbd5e1; line-height: 1.6; margin: 0;">Melewati berbagai cerita, suka maupun duka, membuat keyakinan kami semakin teguh untuk melangkah bersama.</p>
                        </div>
                        <!-- Momen 3 -->
                        <div data-el-type="card" data-gjs-custom-name="📦 Momen Lamaran" style="background-color: #060a17; border: 1px solid #3d3118; border-radius: 16px; padding: 20px 24px;">
                            <span data-el-type="text" data-gjs-custom-name="📝 Tahun Momen 3" style="font-size: 11px; font-weight: 700; color: #debc78; text-transform: uppercase; letter-spacing: 1.5px;">2026 &bull; Lamaran &amp; Pernikahan</span>
                            <h3 data-el-type="text" data-gjs-custom-name="🔤 Judul Momen 3" style="font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; color: #ffffff; margin: 6px 0 8px;">Janji Suci Menuju Pelaminan</h3>
                            <p data-el-type="text" data-gjs-custom-name="📝 Cerita Momen 3" style="font-size: 13px; color: #cbd5e1; line-height: 1.6; margin: 0;">Dengan restu kedua orang tua, kami mengikat janji suci untuk saling menyayangi dan mendampingi hingga akhir hayat.</p>
                        </div>
                    </div>
                </div>
            </section>
        `,
    });

    // ------------------------------------------
    // KATEGORI 4: INTERAKTIF & KADO (GIFT & RSVP)
    // ------------------------------------------
    bm.add('block-digital-gift', {
        label: '<div class="text-xl mb-1">💳</div><div>Amplop Digital</div>',
        category: '4. Interaktif & Kado',
        content: `
            <section id="amplop" data-el-type="section" data-gjs-custom-name="💳 Bagian Amplop Digital" style="position: relative; overflow: hidden; padding-top: 70px; padding-bottom: 70px; padding-left: 20px; padding-right: 20px; background-color: #060a17; text-align: center;">
                <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Amplop" style="position: relative; z-index: 10; max-width: 480px; margin-left: auto; margin-right: auto; background-color: transparent;">
                    <p data-el-type="text" data-gjs-custom-name="📝 Subjudul Amplop" style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: #debc78; margin-bottom: 8px;">Tanda Kasih</p>
                    <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Amplop" style="font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 700; color: #ffffff; margin-bottom: 12px;">Amplop Digital</h2>
                    <p data-el-type="text" data-gjs-custom-name="📝 Keterangan Amplop" style="font-size: 13px; color: #94a3b8; line-height: 1.6; margin-bottom: 24px;">Doa restu Anda adalah hadiah terindah bagi kami. Bagi yang berkenan memberikan tanda kasih secara digital:</p>

                    <!-- Kartu BCA -->
                    <div data-el-type="card" data-gjs-custom-name="🏦 Kartu Bank BCA" style="position: relative; overflow: hidden; background-color: #0b1329; border: 1px solid #4f3e1d; border-radius: 20px; padding: 22px; text-align: left; margin-bottom: 16px;">
                        <div data-el-type="text" data-gjs-custom-name="🔤 Nama Bank BCA" style="font-size: 18px; font-weight: 800; color: #60a5fa; margin-bottom: 12px;">BANK BCA</div>
                        <p data-el-type="text" data-gjs-custom-name="📝 Label Norek BCA" style="font-size: 11px; color: #94a3b8; text-transform: uppercase; margin: 0 0 4px;">Nomor Rekening:</p>
                        <div data-el-type="text" data-gjs-custom-name="🔤 Nomor Rekening BCA" class="rek-number" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 8px;">8290-1234-56</div>
                        <p data-el-type="text" data-gjs-custom-name="📝 Atas Nama BCA" style="font-size: 12px; color: #cbd5e1; margin-bottom: 14px;">Atas Nama: Dimas Prasetyo</p>
                        <button type="button" class="btn-copy-rekening" data-copy-text="8290123456" style="padding: 8px 18px; border-radius: 9999px; background-color: #16203d; border: 1px solid #c59b43; color: #debc78; font-size: 12px; font-weight: 600; cursor: pointer;">📋 Salin Rekening</button>
                    </div>

                    <!-- Kartu Mandiri -->
                    <div data-el-type="card" data-gjs-custom-name="🏦 Kartu Bank Mandiri" style="position: relative; overflow: hidden; background-color: #0b1329; border: 1px solid #4f3e1d; border-radius: 20px; padding: 22px; text-align: left;">
                        <div data-el-type="text" data-gjs-custom-name="🔤 Nama Bank Mandiri" style="font-size: 18px; font-weight: 800; color: #fbbf24; margin-bottom: 12px;">BANK MANDIRI</div>
                        <p data-el-type="text" data-gjs-custom-name="📝 Label Norek Mandiri" style="font-size: 11px; color: #94a3b8; text-transform: uppercase; margin: 0 0 4px;">Nomor Rekening:</p>
                        <div data-el-type="text" data-gjs-custom-name="🔤 Nomor Rekening Mandiri" class="rek-number" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 8px;">1420-0987-6543</div>
                        <p data-el-type="text" data-gjs-custom-name="📝 Atas Nama Mandiri" style="font-size: 12px; color: #cbd5e1; margin-bottom: 14px;">Atas Nama: Anisa Rahmawati</p>
                        <button type="button" class="btn-copy-rekening" data-copy-text="142009876543" style="padding: 8px 18px; border-radius: 9999px; background-color: #16203d; border: 1px solid #c59b43; color: #debc78; font-size: 12px; font-weight: 600; cursor: pointer;">📋 Salin Rekening</button>
                    </div>
                </div>
            </section>
        `,
    });

    bm.add('block-qris-code', {
        label: '<div class="text-xl mb-1">📱</div><div>QRIS Donasi</div>',
        category: '4. Interaktif & Kado',
        content: `
            <section data-el-type="section" data-gjs-custom-name="📱 Bagian QRIS Donasi" style="position: relative; overflow: hidden; padding-top: 50px; padding-bottom: 50px; padding-left: 20px; padding-right: 20px; background-color: #0b1329; text-align: center;">
                <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah QRIS" style="position: relative; z-index: 10; max-width: 400px; margin-left: auto; margin-right: auto; background-color: #060a17; border: 1px solid #3d3118; border-radius: 20px; padding: 26px 20px;">
                    <h3 data-el-type="text" data-gjs-custom-name="🔤 Judul QRIS" style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 6px;">QRIS Donasi Digital</h3>
                    <p data-el-type="text" data-gjs-custom-name="📝 Keterangan QRIS" style="font-size: 12px; color: #94a3b8; margin-bottom: 16px;">Scan menggunakan GoPay, OVO, Dana, ShopeePay, atau BCA Mobile:</p>
                    <img data-el-type="image" data-gjs-custom-name="🖼️ Gambar Barcode QRIS" src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=WEDDING-DIMAS-ANISA" alt="QRIS" style="width: 170px; height: 170px; margin: 0 auto 12px; border-radius: 12px; background-color: #ffffff; padding: 8px; display: block;">
                    <p data-el-type="text" data-gjs-custom-name="📝 Label Pemilik QRIS" style="font-size: 11px; color: #debc78; font-weight: 600; margin: 0;">Dimas &amp; Anisa Wedding</p>
                </div>
            </section>
        `,
    });

    bm.add('block-rsvp-form', {
        label: '<div class="text-xl mb-1">📝</div><div>Formulir RSVP</div>',
        category: '4. Interaktif & Kado',
        content: `
            <section id="rsvp" data-el-type="section" data-gjs-custom-name="📝 Bagian Konfirmasi RSVP" style="position: relative; overflow: hidden; padding-top: 70px; padding-bottom: 70px; padding-left: 20px; padding-right: 20px; background-color: #0b1329; text-align: center;">
                <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Formulir RSVP" style="position: relative; z-index: 10; max-width: 500px; margin-left: auto; margin-right: auto; background-color: #060a17; border: 1px solid #3d3118; border-radius: 24px; padding: 32px 24px; text-align: left;">
                    <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul RSVP" style="font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 700; color: #ffffff; text-align: center; margin-bottom: 8px;">Konfirmasi Kehadiran (RSVP)</h2>
                    <p data-el-type="text" data-gjs-custom-name="📝 Keterangan RSVP" style="font-size: 13px; color: #94a3b8; text-align: center; margin-bottom: 24px;">Mohon konfirmasi kehadiran Bapak/Ibu/Saudara/i untuk kenyamanan acara:</p>

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; color: #cbd5e1; margin-bottom: 6px; font-weight: 600;">Nama Lengkap</label>
                        <input type="text" placeholder="Masukkan nama Anda" style="width: 100%; padding: 10px 14px; border-radius: 10px; background-color: #0b1329; border: 1px solid #3d3118; color: #ffffff; font-size: 13px; outline: none; box-sizing: border-box;">
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; color: #cbd5e1; margin-bottom: 6px; font-weight: 600;">Status Kehadiran</label>
                        <select style="width: 100%; padding: 10px 14px; border-radius: 10px; background-color: #0b1329; border: 1px solid #3d3118; color: #ffffff; font-size: 13px; outline: none; box-sizing: border-box;">
                            <option value="hadir">✅ Hadir</option>
                            <option value="ragu">❓ Ragu-ragu</option>
                            <option value="tidak_hadir">❌ Maaf, Tidak Bisa Hadir</option>
                        </select>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-size: 12px; color: #cbd5e1; margin-bottom: 6px; font-weight: 600;">Doa &amp; Ucapan Selamat</label>
                        <textarea rows="3" placeholder="Tuliskan ucapan dan doa terbaik untuk kedua mempelai..." style="width: 100%; padding: 10px 14px; border-radius: 10px; background-color: #0b1329; border: 1px solid #3d3118; color: #ffffff; font-size: 13px; outline: none; box-sizing: border-box; resize: vertical;"></textarea>
                    </div>

                    <button type="button" style="width: 100%; padding: 12px; border-radius: 9999px; background-color: #c59b43; color: #060a17; font-weight: 700; font-size: 13px; border: none; cursor: pointer;">💌 Kirim Konfirmasi</button>
                </div>
            </section>
        `,
    });

    bm.add('block-closing-footer', {
        label: '<div class="text-xl mb-1">💌</div><div>Penutup & Doa</div>',
        category: '4. Interaktif & Kado',
        content: `
            <footer data-el-type="section" data-gjs-custom-name="💌 Bagian Penutup" style="position: relative; overflow: hidden; padding-top: 50px; padding-bottom: 50px; padding-left: 20px; padding-right: 20px; background-color: #060a17; border-top: 1px solid #2c2416; text-align: center;">
                <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Penutup" style="position: relative; z-index: 10; max-width: 480px; margin-left: auto; margin-right: auto; background-color: transparent;">
                    <p data-el-type="text" data-gjs-custom-name="📝 Ucapan Terima Kasih" style="font-size: 13px; color: #94a3b8; line-height: 1.6; margin-bottom: 16px;">
                        Terima kasih atas segala doa restu dan kehadiran Bapak/Ibu/Saudara/i di hari bahagia kami.
                    </p>
                    <p data-el-type="text" data-gjs-custom-name="📝 Salam Penutup" style="font-family: 'Playfair Display', serif; font-size: 14px; font-style: italic; color: #debc78; margin-bottom: 20px;">
                        Wassalamu'alaikum Warahmatullahi Wabarakatuh
                    </p>
                    <div data-el-type="text" data-gjs-custom-name="🔤 Nama Pengantin Penutup" style="font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 700; color: #ffffff; margin-bottom: 8px;">
                        Dimas &amp; Anisa
                    </div>
                    <p data-el-type="text" data-gjs-custom-name="📝 Nama Keluarga Besar" style="font-size: 11px; color: #64748b; margin: 0;">
                        Keluarga Besar Bpk. Ir. Bambang Soediro &bull; Keluarga Besar Bpk. Dr. H. Suryono
                    </p>
                </div>
            </footer>
        `,
    });

    // ------------------------------------------
    // KATEGORI 5: DEKORASI PNG & BENTUK
    // ------------------------------------------
    bm.add('deco-corner-ornament', {
        label: '<div class="text-xl mb-1">✨</div><div>Ornamen Sudut</div>',
        category: '5. Dekorasi & Bentuk',
        content: `<img data-el-type="decoration" data-gjs-custom-name="✨ Ornamen Sudut" data-pos-x="0" data-pos-y="0" data-rotate="0" data-flip-x="0" data-flip-y="0" src="${DEFAULT_ORNAMENT_SVG}" alt="Ornamen" style="position: absolute; left: 0%; top: 0%; width: 120px; height: auto; opacity: 0.85; z-index: 25; transform: rotate(0deg) scaleX(1) scaleY(1);">`,
    });

    bm.add('shape-divider', {
        label: '<div class="text-xl mb-1">➖</div><div>Garis Pemisah</div>',
        category: '5. Dekorasi & Bentuk',
        content: `<div data-el-type="shape" data-gjs-custom-name="🔷 Garis Pemisah" style="width: 100px; height: 2px; background-color: #debc78; border-radius: 9999px; opacity: 0.85; margin: 12px auto;"></div>`,
    });

    bm.add('shape-box', {
        label: '<div class="text-xl mb-1">🔷</div><div>Kotak Aksen</div>',
        category: '5. Dekorasi & Bentuk',
        content: `<div data-el-type="shape" data-gjs-custom-name="🔷 Kotak Aksen" style="width: 120px; height: 12px; background-color: #c59b43; border-radius: 6px; opacity: 0.9; margin: 10px auto;"></div>`,
    });

    bm.add('shape-circle', {
        label: '<div class="text-xl mb-1">⚪</div><div>Lingkaran</div>',
        category: '5. Dekorasi & Bentuk',
        content: `<div data-el-type="shape" data-gjs-custom-name="🔷 Lingkaran Aksen" style="width: 48px; height: 48px; background-color: #c59b43; border-radius: 9999px; opacity: 0.35; margin: 10px auto;"></div>`,
    });

    // ------------------------------------------
    // KATEGORI 6: ELEMEN DASAR
    // ------------------------------------------
    bm.add('basic-heading', {
        label: '<div class="text-xl mb-1">🔤</div><div>Judul Teks</div>',
        category: '6. Elemen Dasar',
        content: `<h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Baru" style="font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 700; color: #ffffff; text-align: center; padding-top: 8px; padding-bottom: 8px;">Judul Bagian Baru</h2>`,
    });

    bm.add('basic-text', {
        label: '<div class="text-xl mb-1">✍️</div><div>Paragraf</div>',
        category: '6. Elemen Dasar',
        content: `<p data-el-type="text" data-gjs-custom-name="📝 Paragraf Baru" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; color: #cbd5e1; line-height: 1.6; text-align: center; padding-top: 8px; padding-bottom: 8px;">Klik dua kali untuk menulis teks atau doa Anda di sini.</p>`,
    });

    bm.add('basic-image', {
        label: '<div class="text-xl mb-1">🖼️</div><div>Foto Konten</div>',
        category: '6. Elemen Dasar',
        content: `<img data-el-type="image" data-gjs-custom-name="🖼️ Foto Baru" src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80" alt="Foto" style="width: 100%; height: 220px; object-fit: cover; border-radius: 16px; display: block;">`,
    });

    bm.add('basic-button', {
        label: '<div class="text-xl mb-1">🔘</div><div>Tombol Link</div>',
        category: '6. Elemen Dasar',
        content: `<a data-el-type="button" data-gjs-custom-name="🔘 Tombol Baru" href="https://maps.google.com" target="_blank" style="display: inline-block; padding-top: 12px; padding-bottom: 12px; padding-left: 28px; padding-right: 28px; border-radius: 9999px; background-color: #c59b43; color: #060a17; font-weight: 700; font-size: 13px; text-decoration: none;">Klik Di Sini</a>`,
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
                    meta_data: window.__editorMetaData || initialMetaData,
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
