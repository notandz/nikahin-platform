import grapesjs from 'grapesjs';

// Expose grapesjs to window for maximum flexibility and extension
window.grapesjs = grapesjs;

/**
 * Inisialisasi Wedding Visual Editor (Self-Hosted via Vite)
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
            assets: initialAssets || [],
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
        if (window.switchTab) {
            window.switchTab('styles');
        }
    });

    // ==========================================
    // REGISTER CUSTOM INVITATION BLOCKS
    // ==========================================
    const bm = editor.BlockManager;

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

    // Expose editor instance globally
    window.editor = editor;
    return editor;
};
