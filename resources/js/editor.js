import grapesjs from 'grapesjs';

window.grapesjs = grapesjs;

/**
 * Custom Figma-Style Visual Wedding Editor (Engine: GrapesJS 0.23.x)
 * - Left Panel: Layers Tree, Add Blocks, Media Gallery (Upload & 1-Click Apply)
 * - Center: Breadcrumbs + Live Mobile/Desktop Canvas
 * - Right Panel: Per-Element Figma Inspector (Typography, Image, Link, Background + Overlay, Spacing & Border)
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

    // Local media state for Left Gallery tab
    let mediaAssets = Array.isArray(initialAssets) ? [...initialAssets] : [];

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
        }, 2400);
    }
    window.showEditorToast = showToast;

    // ==========================================
    // COLOR & CSS PARSING HELPERS
    // ==========================================
    function rgbToHex(colorStr) {
        if (!colorStr || colorStr === 'transparent' || colorStr === 'rgba(0, 0, 0, 0)') {
            return null;
        }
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

    function extractBgImageUrl(comp, computedStyle) {
        const dataBg = comp.getAttributes()?.['data-bg-url'];
        if (dataBg) return dataBg;

        const raw =
            comp.getStyle()?.['background-image'] ||
            comp.getStyle()?.['background'] ||
            computedStyle?.backgroundImage ||
            '';
        const match = raw.match(/url\(["']?([^"')]+)["']?\)/i);
        return match ? match[1] : '';
    }

    function extractOverlayOpacity(comp, computedStyle) {
        const attrOp = comp.getAttributes()?.['data-overlay-opacity'];
        if (attrOp !== undefined && attrOp !== '') {
            const parsed = parseFloat(attrOp);
            if (!Number.isNaN(parsed)) return parsed;
        }
        const raw =
            comp.getStyle()?.['background-image'] ||
            comp.getStyle()?.['background'] ||
            computedStyle?.backgroundImage ||
            '';
        const match = raw.match(/rgba\(\s*\d+,\s*\d+,\s*\d+,\s*([\d.]+)\s*\)/i);
        return match ? parseFloat(match[1]) : 0;
    }

    function getFriendlyName(comp) {
        if (!comp) return 'Elemen';
        const customName = comp.get('custom-name') || comp.getAttributes()?.['data-gjs-custom-name'];
        if (customName) return customName;

        const tag = (comp.get('tagName') || '').toLowerCase();
        if (comp.is('image') || tag === 'img') return '🖼️ Foto / Gambar';
        if (['h1', 'h2', 'h3', 'h4', 'h5', 'h6'].includes(tag)) {
            const text = (comp.getEl()?.innerText || '').trim().slice(0, 18);
            return text ? `🔤 ${text}` : `🔤 Judul (${tag.toUpperCase()})`;
        }
        if (tag === 'p' || tag === 'span' || tag === 'blockquote' || tag === 'cite') return '📝 Teks';
        if (tag === 'a' || tag === 'button') return '🔘 Tombol';
        if (tag === 'section') return '📦 Bagian';
        if (tag === 'footer') return '💌 Penutup';
        return '📐 Wadah';
    }

    // ==========================================
    // RELIABLE STYLE APPLICATION HELPER
    // ==========================================
    function applyStyle(comp, props, removeKeys = []) {
        if (!comp) return;
        const current = { ...(comp.getStyle() || {}) };
        removeKeys.forEach((key) => {
            delete current[key];
        });
        Object.entries(props).forEach(([key, val]) => {
            if (val === null || val === undefined || val === '') {
                delete current[key];
            } else {
                current[key] = val;
            }
        });
        comp.setStyle(current);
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
        panels: { defaults: [] }, // Strip ALL default GrapesJS panels
        canvas: {
            styles: [
                'https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700;800&family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Great+Vibes&family=Inter:wght@300;400;500;600;700&family=Lora:ital,wght@0,400;0,600;0,700;1,400&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap',
            ],
        },
        deviceManager: {
            default: 'Mobile',
            devices: [
                { name: 'Mobile', width: '400px', widthMedia: '480px' },
                { name: 'Desktop', width: '' },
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
            uploadText: 'Klik atau seret foto ke sini untuk mengunggah (JPG, PNG, WEBP, maks 5MB)',
            addBtnText: 'Tambah URL',
            modalTitle: 'Galeri Media Undangan',
        },
    });

    editor.setDevice('Mobile');

    // Inject base CSS inside iframe canvas so padding/box-sizing match public view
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
        syncFriendlyNames(editor.getWrapper());
    });

    // ==========================================
    // LOAD INITIAL DESIGN DATA
    // ==========================================
    if (initialDesignData) {
        let parsedData = initialDesignData;
        if (typeof initialDesignData === 'string') {
            try {
                parsedData = JSON.parse(initialDesignData);
            } catch (e) {
                parsedData = initialDesignData;
            }
        }

        if (typeof parsedData === 'object' && parsedData !== null && (parsedData.pages || parsedData.components)) {
            editor.loadProjectData(parsedData);
        } else if (typeof parsedData === 'object' && parsedData !== null && parsedData.html) {
            editor.setComponents(parsedData.html);
            if (parsedData.css) editor.setStyle(parsedData.css);
        } else if (typeof parsedData === 'string' && parsedData.trim().startsWith('<')) {
            editor.setComponents(parsedData);
        }
    }

    function syncFriendlyNames(comp) {
        if (!comp) return;
        const attrName = comp.getAttributes()?.['data-gjs-custom-name'];
        if (attrName && !comp.get('custom-name')) {
            comp.set('custom-name', attrName);
        } else if (!comp.get('custom-name') && comp !== editor.getWrapper()) {
            const tag = (comp.get('tagName') || '').toLowerCase();
            if (comp.is('image') || tag === 'img') comp.set('custom-name', '🖼️ Foto / Gambar');
            else if (tag === 'section') comp.set('custom-name', '📦 Bagian Konten');
            else if (tag === 'footer') comp.set('custom-name', '💌 Penutup');
            else if (['h1', 'h2', 'h3', 'h4'].includes(tag)) {
                const txt = (comp.getEl()?.innerText || '').trim().slice(0, 18);
                comp.set('custom-name', txt ? `🔤 ${txt}` : `🔤 Judul`);
            } else if (tag === 'p') comp.set('custom-name', '📝 Paragraf');
            else if (tag === 'a' || tag === 'button') comp.set('custom-name', '🔘 Tombol');
        }
        const children = comp.components();
        if (children) children.forEach(syncFriendlyNames);
    }

    // ==========================================
    // ASSET MANAGER & UPLOAD INTEGRATION (GRAPESJS 0.23.9 API)
    // ==========================================
    function openMediaPickerForImage(targetComp) {
        const target = targetComp || editor.getSelected();
        if (!target) {
            showToast('Pilih elemen gambar terlebih dahulu', 'info');
            return;
        }
        editor.AssetManager.open({
            types: ['image'],
            select(asset) {
                const src = typeof asset.getSrc === 'function' ? asset.getSrc() : asset.get('src');
                if (!src) return;
                applyImageToComponent(target, src);
                editor.AssetManager.close();
            },
        });
    }

    function openMediaPickerForBackground(targetComp) {
        const target = targetComp || editor.getSelected();
        if (!target) {
            showToast('Pilih bagian/kartu terlebih dahulu', 'info');
            return;
        }
        editor.AssetManager.open({
            types: ['image'],
            select(asset) {
                const src = typeof asset.getSrc === 'function' ? asset.getSrc() : asset.get('src');
                if (!src) return;
                applyBackgroundImageToComponent(target, src);
                editor.AssetManager.close();
            },
        });
    }

    function applyImageToComponent(comp, src) {
        if (!comp || !src) return;
        const isImg = comp.is('image') || (comp.get('tagName') || '').toLowerCase() === 'img';
        if (isImg) {
            comp.set('src', src);
            comp.addAttributes({ src });
            showToast('✅ Foto berhasil diganti!');
            renderRightInspector(comp);
        } else {
            applyBackgroundImageToComponent(comp, src);
        }
    }

    function applyBackgroundImageToComponent(comp, src, opacityOverride) {
        if (!comp || !src) return;
        const win = editor.Canvas.getWindow();
        const cs = comp.getEl() && win ? win.getComputedStyle(comp.getEl()) : null;
        const opacity =
            opacityOverride !== undefined ? opacityOverride : extractOverlayOpacity(comp, cs);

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

    // Sync uploads made inside GrapesJS modal into our Left Gallery
    editor.on('asset:upload:response', (response) => {
        const items = response?.data || [];
        if (Array.isArray(items) && items.length > 0) {
            items.forEach((item) => {
                if (!mediaAssets.some((m) => m.src === item.src)) {
                    mediaAssets.unshift(item);
                }
            });
            renderLeftGallery();
            showToast(`✅ ${items.length} file berhasil diunggah!`);
        }
    });

    editor.on('asset:upload:error', (err) => {
        console.error('Upload error:', err);
        showToast('❌ Gagal mengunggah file. Pastikan JPG/PNG/WEBP/MP3 maks 5MB.', 'error');
    });

    // Direct AJAX upload helper (used by Left Gallery AND Right Inspector 1-step upload!)
    async function uploadFilesToServer(fileList, onUploaded) {
        if (!fileList || fileList.length === 0) return;
        const formData = new FormData();
        Array.from(fileList).forEach((f) => formData.append('files[]', f));

        showToast('⬆️ Mengunggah file...', 'info');
        try {
            const res = await fetch(uploadUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    Accept: 'application/json',
                },
                body: formData,
            });
            const json = await res.json();
            if (!res.ok || json.error) {
                showToast('❌ ' + (json.error || 'Gagal upload file'), 'error');
                return;
            }
            const uploaded = json.data || [];
            uploaded.forEach((item) => {
                if (!mediaAssets.some((m) => m.src === item.src)) {
                    mediaAssets.unshift(item);
                }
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

    // Render Left Gallery Grid
    function renderLeftGallery() {
        const grid = document.getElementById('left-gallery-grid');
        if (!grid) return;

        const imagesOnly = mediaAssets.filter((m) => m.type !== 'audio');
        if (imagesOnly.length === 0) {
            grid.innerHTML = `
                <div class="col-span-2 text-center py-6 px-3 text-[11px] text-slate-500 border border-dashed border-slate-800 rounded-xl">
                    Belum ada foto diunggah. Klik tombol <strong>Upload Foto</strong> di atas.
                </div>
            `;
            return;
        }

        grid.innerHTML = '';
        imagesOnly.forEach((item) => {
            const card = document.createElement('div');
            card.className =
                'group relative rounded-xl overflow-hidden border border-slate-800 bg-slate-950 hover:border-rose-500 transition cursor-pointer';
            card.innerHTML = `
                <div class="aspect-square bg-slate-900 overflow-hidden">
                    <img src="${item.src}" alt="${item.name || 'Foto'}" class="w-full h-full object-cover group-hover:scale-105 transition duration-200">
                </div>
                <div class="p-1.5 bg-slate-950/95">
                    <div class="text-[10px] text-slate-300 truncate font-medium" title="${item.name || ''}">${item.name || 'Foto'}</div>
                    <div class="mt-1 flex gap-1">
                        <button type="button" data-action="apply" class="flex-1 py-1 px-1.5 rounded-md bg-rose-600 hover:bg-rose-500 text-white text-[9px] font-semibold transition">
                            Pakai
                        </button>
                        <button type="button" data-action="bg" class="py-1 px-1.5 rounded-md bg-slate-800 hover:bg-slate-700 text-slate-200 text-[9px] font-semibold transition" title="Pasang sebagai Background elemen terpilih">
                            BG
                        </button>
                    </div>
                </div>
            `;

            card.querySelector('[data-action="apply"]').addEventListener('click', (e) => {
                e.stopPropagation();
                const sel = editor.getSelected();
                if (!sel) {
                    showToast('Pilih foto atau bagian di layar terlebih dahulu', 'info');
                    return;
                }
                applyImageToComponent(sel, item.src);
            });

            card.querySelector('[data-action="bg"]').addEventListener('click', (e) => {
                e.stopPropagation();
                const sel = editor.getSelected();
                if (!sel) {
                    showToast('Pilih bagian/kartu di layar terlebih dahulu', 'info');
                    return;
                }
                applyBackgroundImageToComponent(sel, item.src);
            });

            card.addEventListener('click', () => {
                const sel = editor.getSelected();
                if (!sel) {
                    showToast('Pilih foto atau bagian di layar terlebih dahulu', 'info');
                    return;
                }
                applyImageToComponent(sel, item.src);
            });

            grid.appendChild(card);
        });
    }

    // ==========================================
    // BREADCRUMBS (TOP OF CANVAS)
    // ==========================================
    function renderBreadcrumbs(comp) {
        const container = document.getElementById('breadcrumb-items');
        if (!container) return;
        if (!comp || comp === editor.getWrapper()) {
            container.innerHTML =
                '<span class="italic text-slate-500 text-[11px]">Klik elemen di layar atau pilih dari panel Lapisan di kiri</span>';
            return;
        }

        const trail = [];
        let curr = comp;
        while (curr && curr !== editor.getWrapper()) {
            trail.unshift(curr);
            curr = curr.parent();
        }

        container.innerHTML = '';
        trail.forEach((node, idx) => {
            const isLast = idx === trail.length - 1;
            const pill = document.createElement('button');
            pill.type = 'button';
            pill.className = 'breadcrumb-pill ' + (isLast ? 'active' : '');
            pill.textContent = getFriendlyName(node);
            pill.addEventListener('click', () => editor.select(node));
            container.appendChild(pill);

            if (!isLast) {
                const sep = document.createElement('span');
                sep.className = 'text-slate-600 text-[10px]';
                sep.textContent = '›';
                container.appendChild(sep);
            }
        });
    }

    // ==========================================
    // RIGHT INSPECTOR (100% CUSTOM FIGMA PANEL)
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

        const tag = (comp.get('tagName') || '').toLowerCase();
        const isImage = comp.is('image') || tag === 'img';
        const isLink = tag === 'a';
        const el = comp.getEl();
        const win = editor.Canvas.getWindow();
        const cs = el && win ? win.getComputedStyle(el) : null;
        const styles = comp.getStyle() || {};

        // 1. Header Name
        const nameEl = document.getElementById('insp-element-name');
        if (nameEl) nameEl.textContent = getFriendlyName(comp);

        const parentBtn = document.getElementById('insp-btn-parent');
        if (parentBtn) {
            const hasParent = comp.parent() && comp.parent() !== editor.getWrapper();
            parentBtn.disabled = !hasParent;
            parentBtn.classList.toggle('opacity-40', !hasParent);
        }

        // 2. Image Section
        const secImage = document.getElementById('insp-sec-image');
        if (secImage) {
            secImage.classList.toggle('hidden', !isImage);
            if (isImage) {
                const src = comp.get('src') || comp.getAttributes()?.src || '';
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
        }

        // 3. Link Section
        const secLink = document.getElementById('insp-sec-link');
        if (secLink) {
            secLink.classList.toggle('hidden', !isLink);
            if (isLink) {
                const hrefInput = document.getElementById('insp-link-href');
                if (hrefInput) hrefInput.value = comp.getAttributes()?.href || '';
            }
        }

        // 4. Typography Section (Available for ALL non-image elements!)
        const secText = document.getElementById('insp-sec-typography');
        if (secText) {
            secText.classList.toggle('hidden', isImage);
            if (!isImage) {
                // Match font family reliably
                const fontSelect = document.getElementById('insp-font-family');
                if (fontSelect) {
                    const rawFont = (styles['font-family'] || cs?.fontFamily || '').toLowerCase();
                    let matchedValue = '';
                    for (const opt of fontSelect.options) {
                        if (!opt.value) continue;
                        const primaryName = opt.value.split(',')[0].replace(/['"]/g, '').trim().toLowerCase();
                        if (rawFont.includes(primaryName)) {
                            matchedValue = opt.value;
                            break;
                        }
                    }
                    fontSelect.value = matchedValue;
                }

                // Font Size
                const sizeVal = parseInt(styles['font-size'] || cs?.fontSize || '16', 10) || 16;
                const sizeSlider = document.getElementById('insp-font-size-slider');
                const sizeNum = document.getElementById('insp-font-size-num');
                if (sizeSlider) sizeSlider.value = Math.min(72, Math.max(10, sizeVal));
                if (sizeNum) sizeNum.value = sizeVal;

                // Font Weight
                const weightSelect = document.getElementById('insp-font-weight');
                if (weightSelect) {
                    const w = String(styles['font-weight'] || cs?.fontWeight || '400');
                    weightSelect.value = ['300', '400', '500', '600', '700', '800'].includes(w) ? w : '400';
                }

                // Line Height
                const lhSelect = document.getElementById('insp-line-height');
                if (lhSelect) {
                    const lh = styles['line-height'] || '';
                    lhSelect.value = ['1.1', '1.3', '1.5', '1.8', '2'].includes(lh) ? lh : '';
                }

                // Text Color
                const textHex = rgbToHex(styles['color'] || cs?.color) || '#ffffff';
                const colorPicker = document.getElementById('insp-text-color');
                const colorHex = document.getElementById('insp-text-color-hex');
                if (colorPicker) colorPicker.value = textHex;
                if (colorHex) colorHex.value = textHex;

                // Text Align Buttons
                const align = styles['text-align'] || cs?.textAlign || 'center';
                document.querySelectorAll('[data-align-btn]').forEach((btn) => {
                    const active = btn.getAttribute('data-align-btn') === align;
                    btn.classList.toggle('bg-rose-600', active);
                    btn.classList.toggle('text-white', active);
                    btn.classList.toggle('text-slate-400', !active);
                });

                // Italic button
                const isItalic = (styles['font-style'] || cs?.fontStyle) === 'italic';
                const italicBtn = document.getElementById('insp-btn-italic');
                if (italicBtn) {
                    italicBtn.classList.toggle('bg-rose-600', isItalic);
                    italicBtn.classList.toggle('text-white', isItalic);
                }
            }
        }

        // 5. Background Section (Non-image elements)
        const secBg = document.getElementById('insp-sec-background');
        if (secBg) {
            secBg.classList.toggle('hidden', isImage);
            if (!isImage) {
                const bgHex = rgbToHex(styles['background-color'] || cs?.backgroundColor);
                const bgPicker = document.getElementById('insp-bg-color');
                const bgHexInput = document.getElementById('insp-bg-color-hex');
                if (bgPicker) bgPicker.value = bgHex || '#0b1329';
                if (bgHexInput) bgHexInput.value = bgHex || 'transparan';

                const bgUrl = extractBgImageUrl(comp, cs);
                const bgImgBox = document.getElementById('insp-bg-img-active');
                const bgImgThumb = document.getElementById('insp-bg-img-thumb');
                const overlaySlider = document.getElementById('insp-bg-overlay-slider');
                const overlayValLabel = document.getElementById('insp-bg-overlay-val');

                if (bgImgBox) bgImgBox.classList.toggle('hidden', !bgUrl);
                if (bgImgThumb && bgUrl) bgImgThumb.src = bgUrl;

                const op = extractOverlayOpacity(comp, cs);
                const pct = Math.round(op * 100);
                if (overlaySlider) overlaySlider.value = pct;
                if (overlayValLabel) overlayValLabel.textContent = `${pct}%`;
            }
        }

        // 6. Spacing & Border Section
        const padY = parseInt(styles['padding-top'] || cs?.paddingTop || '0', 10) || 0;
        const padX = parseInt(styles['padding-left'] || cs?.paddingLeft || '0', 10) || 0;
        const radius = parseInt(styles['border-radius'] || cs?.borderRadius || '0', 10) || 0;
        const borderW = parseInt(styles['border-width'] || cs?.borderTopWidth || '0', 10) || 0;
        const borderHex = rgbToHex(styles['border-color'] || cs?.borderTopColor) || '#c59b43';

        const padYEl = document.getElementById('insp-pad-y');
        const padYVal = document.getElementById('insp-pad-y-val');
        const padXEl = document.getElementById('insp-pad-x');
        const padXVal = document.getElementById('insp-pad-x-val');
        const radEl = document.getElementById('insp-radius');
        const radVal = document.getElementById('insp-radius-val');
        const bwEl = document.getElementById('insp-border-w');
        const bcEl = document.getElementById('insp-border-color');

        if (padYEl) padYEl.value = Math.min(120, Math.max(0, padY));
        if (padYVal) padYVal.textContent = `${padY}px`;
        if (padXEl) padXEl.value = Math.min(80, Math.max(0, padX));
        if (padXVal) padXVal.textContent = `${padX}px`;
        if (radEl) radEl.value = Math.min(100, Math.max(0, radius));
        if (radVal) radVal.textContent = radius >= 999 ? 'Bulat' : `${radius}px`;
        if (bwEl) bwEl.value = Math.min(8, Math.max(0, borderW));
        if (bcEl) bcEl.value = borderHex;
    }

    // ==========================================
    // SELECTION & CANVAS EVENTS
    // ==========================================
    editor.on('component:selected', (comp) => {
        renderBreadcrumbs(comp);
        renderRightInspector(comp);

        // Smoothly scroll selected component into view (when selected from Left Layers!)
        const el = comp?.getEl();
        if (el && typeof el.scrollIntoView === 'function') {
            el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        // Clean custom floating toolbar (clone array so prototype is never mutated!)
        const isImg = comp && (comp.is('image') || (comp.get('tagName') || '').toLowerCase() === 'img');
        if (isImg) {
            const baseToolbar = [
                { id: 'custom-img-pick', label: '🖼️ Ganti Foto', command: () => openMediaPickerForImage(comp) },
                { command: 'tlb-move', label: '✥' },
                { command: 'tlb-clone', label: '📋' },
                { command: 'tlb-delete', label: '🗑️' },
            ];
            comp.set('toolbar', baseToolbar);
        }
    });

    editor.on('component:deselected', () => {
        if (!editor.getSelected()) {
            renderBreadcrumbs(null);
            renderRightInspector(null);
        }
    });

    // Override default image double-click so it uses our reliable 0.23.9 select() callback
    editor.on('component:dblclick', (comp) => {
        if (comp && (comp.is('image') || (comp.get('tagName') || '').toLowerCase() === 'img')) {
            openMediaPickerForImage(comp);
        }
    });

    // Clicking a block appends it directly if user prefers clicking instead of dragging
    editor.on('component:add', (comp) => {
        syncFriendlyNames(comp);
    });

    // ==========================================
    // BIND RIGHT INSPECTOR & LEFT PANEL CONTROLS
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
            if (!sel || sel === editor.getWrapper()) return;
            const cloned = sel.clone();
            const parent = sel.parent();
            if (parent) {
                const idx = parent.components().indexOf(sel);
                parent.components().add(cloned, { at: idx + 1 });
                editor.select(cloned);
                showToast('📋 Elemen diduplikasi');
            }
        });
        on('insp-btn-delete', 'click', () => {
            const sel = editor.getSelected();
            if (!sel || sel === editor.getWrapper()) return;
            if (sel.getId() === 'wedding-invitation') {
                showToast('⚠️ Halaman utama tidak bisa dihapus', 'error');
                return;
            }
            const parent = sel.parent();
            sel.remove();
            if (parent && parent !== editor.getWrapper()) editor.select(parent);
            else {
                renderBreadcrumbs(null);
                renderRightInspector(null);
            }
            showToast('🗑️ Elemen dihapus');
        });

        // Image controls
        on('insp-btn-pick-img', 'click', () => openMediaPickerForImage());
        on('insp-upload-img-input', 'change', (e) => {
            const sel = editor.getSelected();
            uploadFilesToServer(e.target.files, (asset) => {
                if (sel && asset?.src) applyImageToComponent(sel, asset.src);
            });
            e.target.value = '';
        });
        on('insp-img-url', 'change', (e) => {
            const sel = editor.getSelected();
            if (sel && e.target.value.trim()) {
                applyImageToComponent(sel, e.target.value.trim());
            }
        });
        on('insp-img-fit', 'change', (e) => {
            applyStyle(editor.getSelected(), { 'object-fit': e.target.value });
        });
        on('insp-img-height', 'input', (e) => {
            const v = parseInt(e.target.value, 10);
            if (!Number.isNaN(v) && v > 0) {
                applyStyle(editor.getSelected(), { height: `${v}px` });
            }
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

        // Link controls
        on('insp-link-href', 'change', (e) => {
            const sel = editor.getSelected();
            if (sel) {
                sel.addAttributes({ href: e.target.value.trim() || '#' });
                showToast('🔗 Link tombol diperbarui');
            }
        });

        // Typography controls
        on('insp-font-family', 'change', (e) => {
            const sel = editor.getSelected();
            if (!sel) return;
            applyStyle(sel, { 'font-family': e.target.value || null });
        });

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

        on('insp-font-weight', 'change', (e) => {
            applyStyle(editor.getSelected(), { 'font-weight': e.target.value });
        });
        on('insp-line-height', 'change', (e) => {
            applyStyle(editor.getSelected(), { 'line-height': e.target.value || null });
        });
        on('insp-text-color', 'input', (e) => {
            const sel = editor.getSelected();
            if (!sel) return;
            applyStyle(sel, { color: e.target.value });
            const hexInput = document.getElementById('insp-text-color-hex');
            if (hexInput) hexInput.value = e.target.value;
        });
        on('insp-text-color-hex', 'change', (e) => {
            const sel = editor.getSelected();
            const val = e.target.value.trim();
            if (!sel || !/^#[0-9a-f]{3,6}$/i.test(val)) return;
            applyStyle(sel, { color: val });
            const picker = document.getElementById('insp-text-color');
            if (picker) picker.value = rgbToHex(val) || val;
        });

        document.querySelectorAll('[data-align-btn]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const sel = editor.getSelected();
                if (!sel) return;
                const align = btn.getAttribute('data-align-btn');
                applyStyle(sel, { 'text-align': align });
                renderRightInspector(sel);
            });
        });

        on('insp-btn-italic', 'click', () => {
            const sel = editor.getSelected();
            if (!sel) return;
            const win = editor.Canvas.getWindow();
            const cs = sel.getEl() && win ? win.getComputedStyle(sel.getEl()) : null;
            const isItalic = (sel.getStyle()?.['font-style'] || cs?.fontStyle) === 'italic';
            applyStyle(sel, { 'font-style': isItalic ? 'normal' : 'italic' });
            renderRightInspector(sel);
        });

        // Background controls
        on('insp-bg-color', 'input', (e) => {
            const sel = editor.getSelected();
            if (!sel) return;
            applyStyle(sel, { 'background-color': e.target.value }, ['background']);
            const hexInput = document.getElementById('insp-bg-color-hex');
            if (hexInput) hexInput.value = e.target.value;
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
            const picker = document.getElementById('insp-bg-color');
            if (picker) picker.value = rgbToHex(val) || val;
        });
        on('insp-btn-bg-transparent', 'click', () => {
            const sel = editor.getSelected();
            if (!sel) return;
            applyStyle(sel, { 'background-color': 'transparent' }, ['background']);
            renderRightInspector(sel);
        });
        on('insp-btn-pick-bg', 'click', () => openMediaPickerForBackground());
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
            const v = parseInt(e.target.value, 10) || 0;
            const lbl = document.getElementById('insp-pad-y-val');
            if (lbl) lbl.textContent = `${v}px`;
            applyStyle(sel, { 'padding-top': `${v}px`, 'padding-bottom': `${v}px` }, ['padding']);
        });
        on('insp-pad-x', 'input', (e) => {
            const sel = editor.getSelected();
            const v = parseInt(e.target.value, 10) || 0;
            const lbl = document.getElementById('insp-pad-x-val');
            if (lbl) lbl.textContent = `${v}px`;
            applyStyle(sel, { 'padding-left': `${v}px`, 'padding-right': `${v}px` }, ['padding']);
        });
        on('insp-radius', 'input', (e) => {
            const sel = editor.getSelected();
            const v = parseInt(e.target.value, 10) || 0;
            const lbl = document.getElementById('insp-radius-val');
            if (lbl) lbl.textContent = `${v}px`;
            applyStyle(sel, { 'border-radius': `${v}px` });
        });
        on('insp-border-w', 'input', (e) => {
            const sel = editor.getSelected();
            const w = parseInt(e.target.value, 10) || 0;
            const color = document.getElementById('insp-border-color')?.value || '#c59b43';
            if (w === 0) {
                applyStyle(sel, { 'border-width': '0px', 'border-style': 'none' }, ['border']);
            } else {
                applyStyle(sel, { 'border-width': `${w}px`, 'border-style': 'solid', 'border-color': color }, ['border']);
            }
        });
        on('insp-border-color', 'input', (e) => {
            const sel = editor.getSelected();
            const w = parseInt(document.getElementById('insp-border-w')?.value || '1', 10) || 1;
            applyStyle(sel, { 'border-width': `${w}px`, 'border-style': 'solid', 'border-color': e.target.value }, ['border']);
        });

        // Left Gallery Direct Upload
        on('left-gallery-upload-input', 'change', (e) => {
            uploadFilesToServer(e.target.files);
            e.target.value = '';
        });
    }

    // ==========================================
    // REGISTER CLEAN WEDDING BLOCKS (NO SHORTHAND BUGS!)
    // ==========================================
    const bm = editor.BlockManager;

    bm.add('section-cover', {
        label: '<div class="text-xl mb-1">👰</div><div>Sampul Pembuka</div>',
        category: 'Bagian Utama',
        content: `
            <section data-gjs-custom-name="👰 Sampul Pembuka" data-bg-url="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1920&q=80" data-overlay-opacity="0.75" style="min-height: 90vh; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; background-color: #060a17; background-image: linear-gradient(rgba(6, 10, 23, 0.75), rgba(6, 10, 23, 0.88)), url('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center; background-repeat: no-repeat; padding-top: 60px; padding-bottom: 60px; padding-left: 20px; padding-right: 20px;">
                <p data-gjs-custom-name="📝 Subjudul Sampul" style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; color: #debc78; margin-top: 0px; margin-bottom: 10px;">The Wedding Celebration Of</p>
                <h1 data-gjs-custom-name="🔤 Nama Pengantin" style="font-family: 'Playfair Display', serif; font-size: 40px; font-weight: 700; color: #ffffff; margin-top: 0px; margin-bottom: 10px;">Dimas &amp; Anisa</h1>
                <p data-gjs-custom-name="📝 Tanggal & Kota" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; color: #cbd5e1; margin-top: 0px; margin-bottom: 24px;">Minggu, 15 Desember 2026 &bull; Surabaya</p>
                <a data-gjs-custom-name="🔘 Tombol Buka Undangan" href="#mempelai" style="display: inline-block; padding-top: 12px; padding-bottom: 12px; padding-left: 32px; padding-right: 32px; border-radius: 9999px; background-color: #c59b43; color: #060a17; font-weight: 700; font-size: 13px; text-decoration: none;">💌 Buka Undangan</a>
            </section>
        `,
    });

    bm.add('section-couple', {
        label: '<div class="text-xl mb-1">💑</div><div>Profil Pengantin</div>',
        category: 'Bagian Utama',
        content: `
            <section data-gjs-custom-name="💑 Profil Pengantin" style="padding-top: 60px; padding-bottom: 60px; padding-left: 20px; padding-right: 20px; background-color: #060a17; text-align: center;">
                <p data-gjs-custom-name="📝 Label Mempelai" style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: #debc78; margin-bottom: 8px;">Mempelai Yang Berbahagia</p>
                <h2 data-gjs-custom-name="🔤 Judul Mempelai" style="font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: #ffffff; margin-bottom: 28px;">Dua Hati Menjadi Satu</h2>
                <div data-gjs-custom-name="🤵 Kartu Mempelai Pria" style="background-color: #0b1329; border-width: 1px; border-style: solid; border-color: #3d3118; border-radius: 20px; padding-top: 28px; padding-bottom: 28px; padding-left: 20px; padding-right: 20px; margin-bottom: 20px;">
                    <img data-gjs-custom-name="🖼️ Foto Pria" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80" alt="Pria" style="width: 130px; height: 130px; border-radius: 9999px; object-fit: cover; margin-left: auto; margin-right: auto; margin-bottom: 14px; border-width: 3px; border-style: solid; border-color: #debc78; display: block;">
                    <h3 data-gjs-custom-name="🔤 Nama Pria" style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 4px;">Dimas Prasetyo, S.T.</h3>
                    <p data-gjs-custom-name="📝 Orang Tua Pria" style="font-size: 13px; color: #cbd5e1; margin: 0px;">Putra dari Bpk. Bambang &amp; Ibu Sri Utami</p>
                </div>
                <div data-gjs-custom-name="👰 Kartu Mempelai Wanita" style="background-color: #0b1329; border-width: 1px; border-style: solid; border-color: #3d3118; border-radius: 20px; padding-top: 28px; padding-bottom: 28px; padding-left: 20px; padding-right: 20px;">
                    <img data-gjs-custom-name="🖼️ Foto Wanita" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80" alt="Wanita" style="width: 130px; height: 130px; border-radius: 9999px; object-fit: cover; margin-left: auto; margin-right: auto; margin-bottom: 14px; border-width: 3px; border-style: solid; border-color: #debc78; display: block;">
                    <h3 data-gjs-custom-name="🔤 Nama Wanita" style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 4px;">dr. Anisa Rahmawati</h3>
                    <p data-gjs-custom-name="📝 Orang Tua Wanita" style="font-size: 13px; color: #cbd5e1; margin: 0px;">Putri dari Bpk. Suryono &amp; Ibu Fatimah</p>
                </div>
            </section>
        `,
    });

    bm.add('section-events', {
        label: '<div class="text-xl mb-1">📅</div><div>Jadwal Acara</div>',
        category: 'Bagian Utama',
        content: `
            <section data-gjs-custom-name="📅 Bagian Jadwal Acara" style="padding-top: 60px; padding-bottom: 60px; padding-left: 20px; padding-right: 20px; background-color: #0b1329; text-align: center;">
                <h2 data-gjs-custom-name="🔤 Judul Jadwal" style="font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: #ffffff; margin-bottom: 24px;">Waktu &amp; Tempat</h2>
                <div data-gjs-custom-name="💍 Kartu Akad Nikah" style="background-color: #060a17; border-width: 1px; border-style: solid; border-color: #3d3118; border-radius: 20px; padding-top: 26px; padding-bottom: 26px; padding-left: 20px; padding-right: 20px; margin-bottom: 16px;">
                    <h3 data-gjs-custom-name="🔤 Nama Acara" style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: #debc78; margin-bottom: 6px;">Akad Nikah</h3>
                    <p data-gjs-custom-name="📝 Waktu Acara" style="font-size: 13px; color: #ffffff; font-weight: 600; margin-bottom: 8px;">Minggu, 15 Desember 2026 &bull; 08.00 WIB</p>
                    <p data-gjs-custom-name="📝 Lokasi Acara" style="font-size: 13px; color: #cbd5e1; margin-bottom: 16px;">Masjid Nasional Al-Akbar Surabaya</p>
                    <a data-gjs-custom-name="🔘 Tombol Maps" href="https://maps.google.com" target="_blank" style="display: inline-block; padding-top: 10px; padding-bottom: 10px; padding-left: 24px; padding-right: 24px; border-radius: 10px; background-color: #c59b43; color: #060a17; font-weight: 700; font-size: 12px; text-decoration: none;">📍 Buka Google Maps</a>
                </div>
            </section>
        `,
    });

    bm.add('section-gallery', {
        label: '<div class="text-xl mb-1">📸</div><div>Galeri Foto</div>',
        category: 'Bagian Tambahan',
        content: `
            <section data-gjs-custom-name="📸 Galeri Foto" style="padding-top: 50px; padding-bottom: 50px; padding-left: 20px; padding-right: 20px; background-color: #0b1329; text-align: center;">
                <h3 data-gjs-custom-name="🔤 Judul Galeri" style="font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 700; color: #ffffff; margin-bottom: 20px;">Momen Bahagia Kami</h3>
                <div data-gjs-custom-name="📦 Grid Foto" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px;">
                    <img data-gjs-custom-name="🖼️ Foto 1" src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80" alt="Foto 1" style="width: 100%; height: 160px; object-fit: cover; border-radius: 12px;">
                    <img data-gjs-custom-name="🖼️ Foto 2" src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=600&q=80" alt="Foto 2" style="width: 100%; height: 160px; object-fit: cover; border-radius: 12px;">
                </div>
            </section>
        `,
    });

    bm.add('section-gift', {
        label: '<div class="text-xl mb-1">💳</div><div>Amplop Digital</div>',
        category: 'Bagian Tambahan',
        content: `
            <section data-gjs-custom-name="💳 Amplop Digital" style="padding-top: 50px; padding-bottom: 50px; padding-left: 20px; padding-right: 20px; background-color: #060a17; text-align: center;">
                <h3 data-gjs-custom-name="🔤 Judul Amplop" style="font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 700; color: #ffffff; margin-bottom: 16px;">Amplop Digital</h3>
                <div data-gjs-custom-name="🏦 Kartu Rekening" style="background-color: #0b1329; border-width: 1px; border-style: solid; border-color: #4f3e1d; border-radius: 18px; padding-top: 20px; padding-bottom: 20px; padding-left: 20px; padding-right: 20px; max-width: 360px; margin-left: auto; margin-right: auto; text-align: left;">
                    <div data-gjs-custom-name="🔤 Nama Bank" style="font-size: 16px; font-weight: 800; color: #60a5fa; margin-bottom: 8px;">BANK BCA</div>
                    <div data-gjs-custom-name="🔤 Nomor Rekening" style="font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 6px;">8290-1234-56</div>
                    <p data-gjs-custom-name="📝 Atas Nama" style="font-size: 12px; color: #cbd5e1; margin: 0px;">Atas Nama: Dimas Prasetyo</p>
                </div>
            </section>
        `,
    });

    bm.add('basic-heading', {
        label: '<div class="text-xl mb-1">🔤</div><div>Judul Teks</div>',
        category: 'Elemen Dasar',
        content: `<h2 data-gjs-custom-name="🔤 Judul Baru" style="font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 700; color: #ffffff; text-align: center; padding-top: 12px; padding-bottom: 12px;">Judul Bagian Baru</h2>`,
    });

    bm.add('basic-text', {
        label: '<div class="text-xl mb-1">✍️</div><div>Paragraf</div>',
        category: 'Elemen Dasar',
        content: `<p data-gjs-custom-name="📝 Paragraf Baru" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; color: #cbd5e1; line-height: 1.6; text-align: center; padding-top: 10px; padding-bottom: 10px; padding-left: 20px; padding-right: 20px;">Klik dua kali untuk menulis teks atau doa Anda di sini.</p>`,
    });

    bm.add('basic-image', {
        label: '<div class="text-xl mb-1">🖼️</div><div>Foto Tunggal</div>',
        category: 'Elemen Dasar',
        content: `<img data-gjs-custom-name="🖼️ Foto Baru" src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80" alt="Foto" style="width: 100%; height: 220px; object-fit: cover; border-radius: 16px; display: block;">`,
    });

    bm.add('basic-button', {
        label: '<div class="text-xl mb-1">🔘</div><div>Tombol Link</div>',
        category: 'Elemen Dasar',
        content: `<div data-gjs-custom-name="📦 Wadah Tombol" style="text-align: center; padding-top: 16px; padding-bottom: 16px;"><a data-gjs-custom-name="🔘 Tombol Baru" href="https://maps.google.com" target="_blank" style="display: inline-block; padding-top: 12px; padding-bottom: 12px; padding-left: 28px; padding-right: 28px; border-radius: 9999px; background-color: #c59b43; color: #060a17; font-weight: 700; font-size: 13px; text-decoration: none;">Klik Di Sini</a></div>`,
    });

    // ==========================================
    // GLOBAL STUDIO ACTIONS (TOP BAR)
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
        editor.setDevice(device);
        document.querySelectorAll('.device-btn').forEach((btn) => {
            btn.classList.remove('bg-slate-700', 'text-white');
            btn.classList.add('text-slate-400');
        });
        const activeBtn = document.getElementById('btnDevice' + device);
        if (activeBtn) {
            activeBtn.classList.add('bg-slate-700', 'text-white');
            activeBtn.classList.remove('text-slate-400');
        }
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
            leftSidebar?.classList.add('hidden');
            rightSidebar?.classList.add('hidden');
            breadcrumbs?.classList.add('hidden');
            btn?.classList.add('bg-rose-600', 'text-white');
            btn?.classList.remove('text-slate-300');
        } else {
            editor.stopCommand('core:preview');
            leftSidebar?.classList.remove('hidden');
            rightSidebar?.classList.remove('hidden');
            breadcrumbs?.classList.remove('hidden');
            btn?.classList.remove('bg-rose-600', 'text-white');
            btn?.classList.add('text-slate-300');
        }
    };

    window.saveEditorDesign = async function () {
        const btn = document.getElementById('btnSaveDraft');
        const saveText = document.getElementById('saveText');
        if (saveText) saveText.textContent = 'Menyimpan...';
        if (btn) btn.disabled = true;

        const projectData = editor.getProjectData();
        const compiledHtml = editor.getHtml();
        const compiledCss = editor.getCss();

        try {
            const response = await fetch(saveUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    Accept: 'application/json',
                },
                body: JSON.stringify({
                    design_data: projectData,
                    html: compiledHtml,
                    css: compiledCss,
                    summary: 'Simpan dari studio editor ' + new Date().toLocaleTimeString(),
                }),
            });

            const result = await response.json();
            if (result.success) {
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
                    if (saveText) saveText.textContent = 'Simpan Perubahan';
                    btn?.classList.replace('bg-emerald-600', 'bg-rose-600');
                    if (btn) btn.disabled = false;
                }, 1800);
            } else {
                showToast('❌ ' + (result.message || 'Gagal menyimpan desain'), 'error');
                if (btn) btn.disabled = false;
                if (saveText) saveText.textContent = 'Simpan Perubahan';
            }
        } catch (err) {
            console.error(err);
            showToast('❌ Terjadi kesalahan koneksi saat menyimpan.', 'error');
            if (btn) btn.disabled = false;
            if (saveText) saveText.textContent = 'Simpan Perubahan';
        }
    };

    window.switchEditorVersion = async function (versionId) {
        if (versionId === 'current') return;
        if (!confirm('Muat versi snapshot ini ke kanvas editor?')) {
            document.getElementById('versionSelect').value = 'current';
            return;
        }
        try {
            const res = await fetch(`${versionBaseUrl}/${versionId}`, {
                headers: { Accept: 'application/json' },
            });
            const data = await res.json();
            if (data.design_data) {
                editor.loadProjectData(data.design_data);
                syncFriendlyNames(editor.getWrapper());
                showToast(`✅ Versi ${data.version_number} dimuat!`);
            }
        } catch (e) {
            console.error(e);
            showToast('❌ Gagal memuat versi.', 'error');
        }
    };

    // Keyboard shortcut Ctrl+S to save
    window.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') {
            e.preventDefault();
            window.saveEditorDesign();
        }
    });

    // Initialize UI
    bindInspectorEvents();
    renderLeftGallery();

    window.editor = editor;
    return editor;
};
