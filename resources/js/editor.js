import grapesjs from 'grapesjs';

// Expose grapesjs to window
window.grapesjs = grapesjs;

/**
 * Inisialisasi Wedding Visual Editor Ramah Pengguna Awam (Figma-Style UI/UX)
 */
window.initWeddingEditor = function (config) {
    const {
        container,
        saveUrl,
        uploadUrl,
        csrfToken,
        initialDesignData,
        initialAssets,
        invitationId
    } = config;

    const editor = grapesjs.init({
        container: container || '#gjs-canvas',
        height: '100%',
        width: 'auto',
        fromElement: false,
        storageManager: false,
        // PENTING: Tulis langsung ke inline styles agar font, background, dan warna langsung berubah tanpa tertimpa!
        avoidInlineStyle: false,
        canvas: {
            styles: [
                'https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Great+Vibes&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap',
                'https://cdn.tailwindcss.com',
            ],
        },
        deviceManager: {
            default: 'Mobile',
            devices: [
                { name: 'Mobile', width: '420px', widthMedia: '480px' },
                { name: 'Desktop', width: '' },
            ]
        },
        // Figma-style Layer Manager
        layerManager: {
            appendTo: '#panel-layers',
            showWrapper: false,
        },
        blockManager: {
            appendTo: '#panel-blocks',
        },
        // Style Manager disederhanakan
        styleManager: {
            appendTo: '#panel-styles-gjs',
            sectors: [
                {
                    name: '📝 Model & Ukuran Tulisan',
                    open: true,
                    properties: [
                        {
                            name: 'Jenis Huruf',
                            property: 'font-family',
                            type: 'select',
                            defaults: 'Plus Jakarta Sans, sans-serif',
                            options: [
                                { id: 'Plus Jakarta Sans, sans-serif', label: 'Modern & Bersih (Plus Jakarta)' },
                                { id: 'Playfair Display, serif', label: 'Anggun & Romantis (Playfair)' },
                                { id: 'Cinzel, serif', label: 'Mewah Kerajaan (Cinzel)' },
                                { id: 'Great Vibes, cursive', label: 'Tulisan Indah / Kaligrafi' },
                                { id: 'Inter, sans-serif', label: 'Simpel Minimalis (Inter)' },
                            ]
                        },
                        {
                            name: 'Ukuran Huruf',
                            property: 'font-size',
                            type: 'select',
                            defaults: '16px',
                            options: [
                                { id: '12px', label: 'Sangat Kecil (12px)' },
                                { id: '14px', label: 'Kecil Keterangan (14px)' },
                                { id: '16px', label: 'Ukuran Normal (16px)' },
                                { id: '18px', label: 'Sedang Penekanan (18px)' },
                                { id: '22px', label: 'Sub-Judul (22px)' },
                                { id: '28px', label: 'Judul Bagian (28px)' },
                                { id: '36px', label: 'Nama Pengantin (36px)' },
                                { id: '48px', label: 'Judul Sangat Besar (48px)' },
                            ]
                        },
                        {
                            name: 'Ketebalan Huruf',
                            property: 'font-weight',
                            type: 'select',
                            defaults: '400',
                            options: [
                                { id: '300', label: 'Tipis (Light)' },
                                { id: '400', label: 'Biasa (Normal)' },
                                { id: '600', label: 'Agak Tebal (Semi-Bold)' },
                                { id: '700', label: 'Tebal (Bold)' },
                                { id: '800', label: 'Sangat Tebal (Extra-Bold)' },
                            ]
                        },
                        {
                            name: 'Warna Tulisan',
                            property: 'color',
                            type: 'color',
                            defaults: '#ffffff'
                        },
                        {
                            name: 'Posisi Tulisan',
                            property: 'text-align',
                            type: 'radio',
                            defaults: 'center',
                            options: [
                                { value: 'left', name: 'Kiri' },
                                { value: 'center', name: 'Tengah' },
                                { value: 'right', name: 'Kanan' },
                            ]
                        },
                        {
                            name: 'Jarak Antar Baris',
                            property: 'line-height',
                            type: 'select',
                            defaults: '1.5',
                            options: [
                                { id: '1.2', label: 'Rapat (1.2)' },
                                { id: '1.5', label: 'Normal Rapi (1.5)' },
                                { id: '1.8', label: 'Renggang Nyaman (1.8)' },
                            ]
                        }
                    ]
                },
                {
                    name: '🎨 Warna & Latar Belakang Bagian',
                    open: false,
                    properties: [
                        {
                            name: 'Warna Latar (Background)',
                            property: 'background-color',
                            type: 'color',
                        },
                        {
                            name: 'Gambar Latar',
                            property: 'background-image',
                            type: 'file',
                            functionName: 'open-assets'
                        },
                        {
                            name: 'Lengkungan Sudut (Bulat)',
                            property: 'border-radius',
                            type: 'select',
                            defaults: '0px',
                            options: [
                                { id: '0px', label: 'Kotak Tegak (0px)' },
                                { id: '8px', label: 'Sedikit Melengkung (8px)' },
                                { id: '16px', label: 'Melengkung Anggun (16px)' },
                                { id: '24px', label: 'Sangat Melengkung (24px)' },
                                { id: '9999px', label: 'Bulat Sempurna / Kapsul' },
                            ]
                        }
                    ]
                },
                {
                    name: '📐 Jarak Ruang (Bantalan)',
                    open: false,
                    properties: [
                        {
                            name: 'Jarak Atas & Bawah',
                            property: 'padding-top',
                            type: 'select',
                            defaults: '40px',
                            options: [
                                { id: '10px', label: 'Rapat (10px)' },
                                { id: '24px', label: 'Sedang (24px)' },
                                { id: '40px', label: 'Luas Proporsional (40px)' },
                                { id: '60px', label: 'Sangat Luas (60px)' },
                                { id: '80px', label: 'Mewah Lapang (80px)' },
                            ]
                        },
                        {
                            name: 'Jarak Kiri & Kanan',
                            property: 'padding-left',
                            type: 'select',
                            defaults: '20px',
                            options: [
                                { id: '10px', label: 'Tipis (10px)' },
                                { id: '20px', label: 'Standar HP (20px)' },
                                { id: '32px', label: 'Lebar Aman (32px)' },
                            ]
                        }
                    ]
                }
            ]
        },
        assetManager: {
            upload: uploadUrl,
            uploadName: 'files',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            autoAdd: 1,
            assets: initialAssets || [],
        },
    });

    // Otomatis atur ke mode tampilan HP
    editor.setDevice('Mobile');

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

    // Beri nama yang ramah pada setiap komponen agar layer manager tampak seperti Figma
    const setFriendlyLayerNames = (component) => {
        if (!component) return;
        const tag = (component.get('tagName') || '').toLowerCase();
        const id = component.getId() || '';
        const classes = component.getClasses() || [];
        const isImage = component.is('image') || tag === 'img';
        const isHeading = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'].includes(tag);
        const isParagraph = tag === 'p';
        const isButton = tag === 'a' || tag === 'button';
        const isSection = tag === 'section';

        if (component.get('custom-name')) {
            // Already has custom name
        } else if (id === 'wedding-invitation') {
            component.set('custom-name', '💌 Halaman Utama Undangan');
        } else if (isSection || classes.includes('cover-section')) {
            if (id === 'mempelai') component.set('custom-name', '💑 Bagian Profil Pengantin');
            else if (classes.includes('cover-section')) component.set('custom-name', '👰 Bagian Sampul Pembuka');
            else component.set('custom-name', '📦 Bagian Konten');
        } else if (isImage) {
            component.set('custom-name', '🖼️ Foto / Gambar');
        } else if (isHeading) {
            component.set('custom-name', '🔤 Judul: ' + (component.toHTML ? component.toHTML().replace(/<[^>]*>/g, '').trim().substring(0, 15) : 'Teks'));
        } else if (isParagraph) {
            component.set('custom-name', '📝 Paragraf Teks');
        } else if (isButton) {
            component.set('custom-name', '🔘 Tombol Aksi');
        }

        // Rekursif ke anak-anaknya
        const children = component.components();
        if (children) {
            children.forEach(setFriendlyLayerNames);
        }
    };

    editor.on('load', () => {
        setFriendlyLayerNames(editor.getWrapper());
    });

    // Ketika elemen di canvas dipilih:
    editor.on('component:selected', (model) => {
        // 1. Perbarui Breadcrumb Navigator (Figma Style)
        if (window.updateBreadcrumbs) {
            window.updateBreadcrumbs(model);
        }

        // 2. Perbarui Kontrol Cepat Elemen Aktif (Font, Ukuran, Warna, BG, Foto)
        if (window.updateActiveElementControls) {
            window.updateActiveElementControls(model);
        }

        // 3. Tambahkan tombol 'Ganti Foto' di floating toolbar jika berupa gambar
        if (model && (model.is('image') || model.get('tagName') === 'img')) {
            const toolbar = model.get('toolbar') || [];
            if (!toolbar.some(t => t.id === 'custom-replace-img')) {
                toolbar.unshift({
                    id: 'custom-replace-img',
                    label: '🖼️ Ganti Foto',
                    command: () => window.replaceSelectedImage()
                });
                model.set('toolbar', toolbar);
            }
        }
    });

    // Klik dua kali pada foto langsung buka galeri media
    editor.on('component:dblclick', (model) => {
        if (model && (model.is('image') || model.get('tagName') === 'img')) {
            window.replaceSelectedImage(model);
        }
    });

    // ==========================================
    // WEDDING BLOCKS DENGAN CSS THEME VARIABLES
    // ==========================================
    const bm = editor.BlockManager;

    // 1. Cover Utama (Hero)
    bm.add('section-cover', {
        label: '<div class="text-xl mb-1">👰</div><div>Sampul Pembuka</div>',
        category: 'Bagian Utama Undangan',
        content: `
            <section data-gjs-custom-name="👰 Sampul Pembuka" class="cover-section" style="min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; background: linear-gradient(rgba(6, 10, 23, 0.78), rgba(6, 10, 23, 0.92)), url('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1920&q=80') center/cover; padding: 60px 20px; color: var(--theme-text-primary, #ffffff);">
                <div data-gjs-custom-name="🔤 Monogram Inisial" style="width: 60px; height: 60px; border-radius: 50%; border: 1px solid var(--theme-card-border, rgba(222, 188, 120, 0.5)); display: flex; align-items: center; justify-content: center; margin-bottom: 20px; color: var(--theme-accent-light, #debc78); font-family: 'Cinzel', serif; font-size: 18px; letter-spacing: 2px;">
                    D &amp; A
                </div>
                <p data-gjs-custom-name="📝 Sub Judul" style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; color: var(--theme-accent-light, #debc78); margin: 0 0 10px 0;">
                    The Wedding Celebration Of
                </p>
                <h1 data-gjs-custom-name="🔤 Nama Pengantin" style="font-family: var(--theme-font-heading, 'Playfair Display', serif); font-size: 40px; font-weight: 700; color: var(--theme-text-primary, #ffffff); margin: 0 0 10px 0;">
                    Dimas &amp; Anisa
                </h1>
                <p data-gjs-custom-name="📝 Tanggal & Tempat" style="font-size: 14px; color: var(--theme-text-secondary, #cbd5e1); font-weight: 300; margin: 0 0 30px 0;">
                    Minggu, 15 Desember 2026 &bull; Surabaya, Jawa Timur
                </p>
                <a data-gjs-custom-name="🔘 Tombol Buka Undangan" href="#mempelai" style="display: inline-flex; align-items: center; gap: 8px; padding: 14px 36px; border-radius: 9999px; background: linear-gradient(135deg, var(--theme-accent, #c59b43), var(--theme-accent-light, #debc78)); color: var(--theme-bg, #060a17); font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; text-decoration: none; box-shadow: 0 4px 20px rgba(197, 155, 67, 0.4);">
                    💌 Buka Undangan
                </a>
            </section>
        `
    });

    // 2. Profil Pengantin
    bm.add('section-couple', {
        label: '<div class="text-xl mb-1">💑</div><div>Profil Pengantin</div>',
        category: 'Bagian Utama Undangan',
        content: `
            <section id="mempelai" data-gjs-custom-name="💑 Profil Pengantin" style="padding: 60px 20px; background-color: var(--theme-bg, #060a17); text-align: center;">
                <div style="max-width: 600px; margin: 0 auto;">
                    <p style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: var(--theme-accent-light, #debc78); margin-bottom: 8px;">Mempelai Yang Berbahagia</p>
                    <h2 style="font-family: var(--theme-font-heading, 'Playfair Display', serif); font-size: 28px; font-weight: 700; color: var(--theme-text-primary, #ffffff); margin-bottom: 30px;">Dua Hati Menjadi Satu Janji</h2>
                    
                    <div style="display: flex; flex-direction: column; gap: 24px;">
                        <div data-gjs-custom-name="🤵 Kartu Mempelai Pria" style="background: var(--theme-card-bg, #0b1329); border: 1px solid var(--theme-card-border, rgba(197, 155, 67, 0.3)); border-radius: 20px; padding: 28px 20px;">
                            <img data-gjs-custom-name="🖼️ Foto Mempelai Pria" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80" alt="Mempelai Pria" style="width: 130px; height: 130px; border-radius: 50%; object-fit: cover; margin: 0 auto 16px auto; border: 3px solid var(--theme-accent-light, #debc78);">
                            <h3 data-gjs-custom-name="🔤 Nama Pria" style="font-family: var(--theme-font-heading, 'Playfair Display', serif); font-size: 20px; font-weight: 700; color: var(--theme-text-primary, #ffffff); margin: 0 0 4px 0;">Dimas Prasetyo, S.T.</h3>
                            <p style="font-size: 12px; color: var(--theme-accent-light, #debc78); font-weight: 600; margin: 0 0 10px 0;">Mempelai Pria</p>
                            <p style="font-size: 13px; color: var(--theme-text-secondary, #cbd5e1); line-height: 1.6; margin: 0;">Putra dari Bpk. Ir. Bambang Soediro &amp; Ibu Hj. Sri Utami</p>
                        </div>
                        <div style="font-family: var(--theme-font-script, 'Great Vibes', cursive); font-size: 36px; color: var(--theme-accent-light, #debc78);">&amp;</div>
                        <div data-gjs-custom-name="👰 Kartu Mempelai Wanita" style="background: var(--theme-card-bg, #0b1329); border: 1px solid var(--theme-card-border, rgba(197, 155, 67, 0.3)); border-radius: 20px; padding: 28px 20px;">
                            <img data-gjs-custom-name="🖼️ Foto Mempelai Wanita" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80" alt="Mempelai Wanita" style="width: 130px; height: 130px; border-radius: 50%; object-fit: cover; margin: 0 auto 16px auto; border: 3px solid var(--theme-accent-light, #debc78);">
                            <h3 data-gjs-custom-name="🔤 Nama Wanita" style="font-family: var(--theme-font-heading, 'Playfair Display', serif); font-size: 20px; font-weight: 700; color: var(--theme-text-primary, #ffffff); margin: 0 0 4px 0;">dr. Anisa Rahmawati</h3>
                            <p style="font-size: 12px; color: var(--theme-accent-light, #debc78); font-weight: 600; margin: 0 0 10px 0;">Mempelai Wanita</p>
                            <p style="font-size: 13px; color: var(--theme-text-secondary, #cbd5e1); line-height: 1.6; margin: 0;">Putri dari Bpk. Dr. H. Suryono, Sp.A &amp; Ibu Hj. Fatimah Zahra</p>
                        </div>
                    </div>
                </div>
            </section>
        `
    });

    // 3. Rangkaian Acara (Jadwal)
    bm.add('section-events', {
        label: '<div class="text-xl mb-1">📅</div><div>Jadwal Acara</div>',
        category: 'Bagian Utama Undangan',
        content: `
            <section data-gjs-custom-name="📅 Jadwal Acara" style="padding: 60px 20px; background-color: var(--theme-card-bg, #0b1329); text-align: center;">
                <div style="max-width: 600px; margin: 0 auto;">
                    <p style="font-family: 'Cinzel', serif; font-size: 11px; letter-spacing: 3px; text-transform: uppercase; color: var(--theme-accent-light, #debc78); margin-bottom: 8px;">Agenda Pernikahan</p>
                    <h2 style="font-family: var(--theme-font-heading, 'Playfair Display', serif); font-size: 28px; font-weight: 700; color: var(--theme-text-primary, #ffffff); margin-bottom: 30px;">Waktu &amp; Tempat</h2>
                    
                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        <div data-gjs-custom-name="💍 Kartu Akad Nikah" style="background: var(--theme-bg, #060a17); border: 1px solid var(--theme-card-border, rgba(197, 155, 67, 0.35)); border-radius: 20px; padding: 26px 20px;">
                            <div style="font-size: 28px; margin-bottom: 8px;">💍</div>
                            <h3 style="font-family: var(--theme-font-heading, 'Playfair Display', serif); font-size: 20px; font-weight: 700; color: var(--theme-accent-light, #debc78); margin: 0 0 6px 0;">Akad Nikah</h3>
                            <p style="font-size: 13px; color: var(--theme-text-primary, #ffffff); font-weight: 600; margin: 0 0 8px 0;">Minggu, 15 Desember 2026</p>
                            <p style="font-size: 13px; color: var(--theme-text-muted, #94a3b8); margin: 0 0 12px 0;">Pukul 08.00 - 10.00 WIB</p>
                            <p style="font-size: 13px; color: var(--theme-text-secondary, #cbd5e1); margin: 0;">Masjid Nasional Al-Akbar Surabaya</p>
                        </div>
                        <div data-gjs-custom-name="🥂 Kartu Resepsi" style="background: var(--theme-bg, #060a17); border: 1px solid var(--theme-card-border, rgba(197, 155, 67, 0.35)); border-radius: 20px; padding: 26px 20px;">
                            <div style="font-size: 28px; margin-bottom: 8px;">🥂</div>
                            <h3 style="font-family: var(--theme-font-heading, 'Playfair Display', serif); font-size: 20px; font-weight: 700; color: var(--theme-accent-light, #debc78); margin: 0 0 6px 0;">Resepsi Pernikahan</h3>
                            <p style="font-size: 13px; color: var(--theme-text-primary, #ffffff); font-weight: 600; margin: 0 0 8px 0;">Minggu, 15 Desember 2026</p>
                            <p style="font-size: 13px; color: var(--theme-text-muted, #94a3b8); margin: 0 0 12px 0;">Pukul 11.00 - 14.00 WIB</p>
                            <p style="font-size: 13px; color: var(--theme-text-secondary, #cbd5e1); margin: 0;">Grand Ballroom Hotel Majapahit Surabaya</p>
                        </div>
                    </div>
                </div>
            </section>
        `
    });

    // 4. Hitung Mundur (Countdown)
    bm.add('section-countdown', {
        label: '<div class="text-xl mb-1">⏳</div><div>Hitung Mundur</div>',
        category: 'Bagian Utama Undangan',
        content: `
            <section data-gjs-custom-name="⏳ Hitung Mundur" style="padding: 40px 20px; background: var(--theme-bg, #060a17); text-align: center; border-top: 1px solid var(--theme-card-border, rgba(197, 155, 67, 0.2)); border-bottom: 1px solid var(--theme-card-border, rgba(197, 155, 67, 0.2));">
                <p style="font-family: 'Cinzel', serif; font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: var(--theme-accent-light, #debc78); margin-bottom: 6px;">Menghitung Hari</p>
                <h3 style="font-family: var(--theme-font-heading, 'Playfair Display', serif); font-size: 22px; font-weight: 700; color: var(--theme-text-primary, #ffffff); margin-bottom: 20px;">Menuju Hari Bahagia</h3>
                <div style="display: flex; justify-content: center; gap: 10px; max-width: 360px; margin: 0 auto;">
                    <div style="background: var(--theme-card-bg, #0b1329); border: 1px solid var(--theme-card-border, rgba(197, 155, 67, 0.3)); padding: 12px 8px; border-radius: 12px; flex: 1;">
                        <div style="font-size: 22px; font-weight: 700; color: var(--theme-accent-light, #f3e8cf);">18</div>
                        <div style="font-size: 10px; color: var(--theme-text-muted, #94a3b8); text-transform: uppercase;">Hari</div>
                    </div>
                    <div style="background: var(--theme-card-bg, #0b1329); border: 1px solid var(--theme-card-border, rgba(197, 155, 67, 0.3)); padding: 12px 8px; border-radius: 12px; flex: 1;">
                        <div style="font-size: 22px; font-weight: 700; color: var(--theme-accent-light, #f3e8cf);">06</div>
                        <div style="font-size: 10px; color: var(--theme-text-muted, #94a3b8); text-transform: uppercase;">Jam</div>
                    </div>
                    <div style="background: var(--theme-card-bg, #0b1329); border: 1px solid var(--theme-card-border, rgba(197, 155, 67, 0.3)); padding: 12px 8px; border-radius: 12px; flex: 1;">
                        <div style="font-size: 22px; font-weight: 700; color: var(--theme-accent-light, #f3e8cf);">45</div>
                        <div style="font-size: 10px; color: var(--theme-text-muted, #94a3b8); text-transform: uppercase;">Menit</div>
                    </div>
                </div>
            </section>
        `
    });

    // 5. Lokasi & Peta
    bm.add('section-maps', {
        label: '<div class="text-xl mb-1">📍</div><div>Lokasi & Peta</div>',
        category: 'Bagian Tambahan',
        content: `
            <section data-gjs-custom-name="📍 Peta Lokasi" style="padding: 50px 20px; background-color: var(--theme-card-bg, #0b1329); text-align: center;">
                <h3 style="font-family: var(--theme-font-heading, 'Playfair Display', serif); font-size: 24px; font-weight: 700; color: var(--theme-text-primary, #ffffff); margin-bottom: 8px;">Peta Lokasi Acara</h3>
                <p style="font-size: 13px; color: var(--theme-text-secondary, #cbd5e1); margin-bottom: 24px;">Klik tombol di bawah untuk petunjuk arah via Google Maps</p>
                <a href="https://maps.google.com" target="_blank" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 28px; border-radius: 9999px; background: var(--theme-accent, #c59b43); color: var(--theme-bg, #060a17); font-weight: 700; font-size: 13px; text-decoration: none;">
                    🗺️ Buka di Google Maps
                </a>
            </section>
        `
    });

    // 6. Amplop Digital (Rekening)
    bm.add('section-gift', {
        label: '<div class="text-xl mb-1">💳</div><div>Amplop / Rekening</div>',
        category: 'Bagian Tambahan',
        content: `
            <section data-gjs-custom-name="💳 Amplop Digital" style="padding: 60px 20px; background-color: var(--theme-bg, #060a17); text-align: center;">
                <p style="font-family: 'Cinzel', serif; font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: var(--theme-accent-light, #debc78); margin-bottom: 6px;">Tanda Kasih</p>
                <h3 style="font-family: var(--theme-font-heading, 'Playfair Display', serif); font-size: 24px; font-weight: 700; color: var(--theme-text-primary, #ffffff); margin-bottom: 12px;">Amplop Digital</h3>
                <p style="font-size: 13px; color: var(--theme-text-muted, #94a3b8); max-width: 400px; margin: 0 auto 24px auto;">Doa restu Anda adalah karunia terindah bagi kami. Bagi yang berkenan memberikan tanda kasih secara digital:</p>
                
                <div data-gjs-custom-name="🏦 Kartu Rekening BCA" style="background: var(--theme-card-bg, #0b1329); border: 1px solid var(--theme-card-border, rgba(197, 155, 67, 0.4)); border-radius: 20px; padding: 22px; max-width: 360px; margin: 0 auto; text-align: left;">
                    <div style="font-size: 15px; font-weight: 800; color: #60a5fa; margin-bottom: 10px;">BANK BCA</div>
                    <div style="font-size: 11px; color: var(--theme-text-muted, #94a3b8); text-transform: uppercase;">Nomor Rekening:</div>
                    <div style="font-family: monospace; font-size: 19px; font-weight: 700; color: var(--theme-text-primary, #ffffff); margin-bottom: 6px;">8290-1234-56</div>
                    <div style="font-size: 12px; color: var(--theme-text-secondary, #cbd5e1);">Atas Nama: <strong style="color: var(--theme-text-primary, #ffffff);">Dimas Prasetyo</strong></div>
                </div>
            </section>
        `
    });

    // 7. Galeri Foto
    bm.add('section-gallery', {
        label: '<div class="text-xl mb-1">📸</div><div>Galeri Foto</div>',
        category: 'Bagian Tambahan',
        content: `
            <section data-gjs-custom-name="📸 Galeri Foto" style="padding: 60px 20px; background-color: var(--theme-card-bg, #0b1329); text-align: center;">
                <h3 style="font-family: var(--theme-font-heading, 'Playfair Display', serif); font-size: 24px; font-weight: 700; color: var(--theme-text-primary, #ffffff); margin-bottom: 24px;">Momen Bahagia Kami</h3>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; max-width: 460px; margin: 0 auto;">
                    <img data-gjs-custom-name="🖼️ Foto Prewedding 1" src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80" alt="Foto 1" style="width: 100%; height: 160px; object-fit: cover; border-radius: 12px; border: 1px solid var(--theme-card-border, rgba(197, 155, 67, 0.25));">
                    <img data-gjs-custom-name="🖼️ Foto Prewedding 2" src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=600&q=80" alt="Foto 2" style="width: 100%; height: 160px; object-fit: cover; border-radius: 12px; border: 1px solid var(--theme-card-border, rgba(197, 155, 67, 0.25));">
                </div>
            </section>
        `
    });

    // 8. Teks Bebas
    bm.add('basic-text', {
        label: '<div class="text-xl mb-1">✍️</div><div>Tulisan Bebas</div>',
        category: 'Elemen Dasar',
        content: `
            <div data-gjs-custom-name="📝 Blok Teks Bebas" style="padding: 20px; text-align: center;">
                <p style="font-size: 14px; color: var(--theme-text-secondary, #cbd5e1); line-height: 1.6; margin: 0;">
                    Ketik teks atau doa Anda di sini. Klik dua kali untuk mengubah tulisan secara langsung.
                </p>
            </div>
        `
    });

    // 9. Foto Satuan
    bm.add('basic-image', {
        label: '<div class="text-xl mb-1">🖼️</div><div>Foto Satuan</div>',
        category: 'Elemen Dasar',
        content: `
            <div data-gjs-custom-name="🖼️ Blok Foto Satuan" style="padding: 16px; text-align: center;">
                <img data-gjs-custom-name="🖼️ Foto Satuan" src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80" alt="Foto" style="max-width: 100%; border-radius: 16px; margin: 0 auto; border: 1px solid var(--theme-card-border, rgba(197, 155, 67, 0.25));">
            </div>
        `
    });

    // Expose editor instance globally
    window.editor = editor;
    return editor;
};
