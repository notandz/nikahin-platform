@extends('layouts.base', ['title' => 'Dashboard Pengantin - Manajemen Tamu & Tautan WhatsApp'])

@section('content')
<div class="space-y-8 max-w-6xl mx-auto pb-16">

    <!-- Header & Welcome -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2">
                <span class="text-2xl">💍</span>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Dashboard Pelanggan &bull; Pengantin</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">
                Kelola daftar nama tamu, buat tautan undangan personal, dan kirim langsung via WhatsApp.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                {{ Auth::user()->name }}
            </span>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-xs text-rose-600 hover:text-rose-800 font-medium px-3 py-1.5 rounded-lg border border-rose-200 hover:bg-rose-50 transition">
                    Keluar
                </button>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-sm animate-fade-in">
            <div class="flex items-center gap-2">
                <span class="text-lg">✅</span>
                <p class="text-sm font-semibold">{{ session('success') }}</p>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold">&times;</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 space-y-1 shadow-sm">
            <div class="flex items-center gap-2 font-bold text-sm">
                <span>⚠️</span>
                <span>Terjadi kesalahan pada input:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-0.5 ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (!$currentOrder)
        <!-- Empty State: Belum ada pesanan yang di-assign oleh Admin -->
        <div class="p-8 text-center rounded-2xl bg-white border border-slate-200 shadow-sm space-y-4">
            <div class="w-16 h-16 bg-amber-50 rounded-full flex items-center justify-center mx-auto text-3xl">
                ⏳
            </div>
            <h2 class="text-xl font-bold text-slate-800">Pesanan Belum Ditemukan</h2>
            <p class="text-sm text-slate-500 max-w-md mx-auto">
                Akun Anda belum ditautkan dengan pesanan undangan digital. Silakan hubungi admin atau tunggu hingga admin mengaitkan nomor pesanan ke akun Anda.
            </p>
        </div>
    @else
        <!-- Multi-Order Selector (jika akun memiliki lebih dari 1 pesanan) -->
        @if ($orders->count() > 1)
            <div class="p-4 rounded-xl bg-slate-100 border border-slate-200 flex items-center gap-3">
                <span class="text-xs font-bold text-slate-700">Pilih Pesanan:</span>
                <div class="flex flex-wrap gap-2">
                    @foreach ($orders as $orderItem)
                        <a href="{{ route('customer.dashboard', ['order_id' => $orderItem->id]) }}"
                           class="px-3 py-1 rounded-lg text-xs font-semibold transition {{ $orderItem->id === $currentOrder->id ? 'bg-amber-600 text-white shadow-sm' : 'bg-white text-slate-700 hover:bg-slate-50 border border-slate-200' }}">
                            {{ $orderItem->order_number }} ({{ $orderItem->customer_name }})
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Card Info Pesanan & Link Undangan Utama -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 p-6 rounded-2xl bg-white border border-slate-200 shadow-sm space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-bold tracking-wider text-slate-400 uppercase">Detail Pesanan</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $currentOrder->payment_status->value === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        Pembayaran: {{ $currentOrder->payment_status->label() }}
                    </span>
                </div>
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">{{ $currentOrder->customer_name }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        No. Pesanan: <strong class="text-slate-800">{{ $currentOrder->order_number }}</strong> &bull; Paket: <span class="font-semibold text-amber-700">{{ $currentOrder->package->name }}</span>
                    </p>
                </div>

                @if ($invitation)
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                                <span>🌐</span> Tautan Publik Utama:
                            </span>
                            <span class="text-[11px] text-emerald-600 font-semibold flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <input id="main-invitation-url" type="text" readonly
                                   value="{{ url('/u/' . $invitation->slug) }}"
                                   class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs text-slate-700 font-mono select-all focus:outline-none">
                            <button type="button" onclick="copyMainUrl()"
                                    class="px-3 py-1.5 text-xs font-semibold text-white bg-slate-800 hover:bg-slate-900 rounded-lg transition whitespace-nowrap shadow-sm">
                                📋 Salin
                            </button>
                            <a href="{{ url('/u/' . $invitation->slug) }}" target="_blank"
                               class="px-3 py-1.5 text-xs font-semibold text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200 rounded-lg transition whitespace-nowrap">
                                ↗️ Buka
                            </a>
                        </div>
                    </div>
                @else
                    <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs">
                        ⚠️ <strong>Salinan kerja desain belum dibuat oleh tim admin.</strong> Setelah admin mengonfirmasi dan membuat salinan desain, generator nama tamu akan aktif otomatis.
                    </div>
                @endif
            </div>

            <!-- Card Statistik Tamu -->
            <div class="p-6 rounded-2xl bg-gradient-to-br from-slate-900 to-slate-800 text-white shadow-md flex flex-col justify-between">
                <div>
                    <h3 class="text-xs font-semibold tracking-wider text-amber-300 uppercase">Statistik Undangan</h3>
                    <div class="mt-4 grid grid-cols-3 gap-2 text-center">
                        <div class="p-2.5 rounded-xl bg-slate-800/80 border border-slate-700">
                            <div class="text-2xl font-extrabold text-amber-400">{{ $stats['total'] }}</div>
                            <div class="text-[10px] text-slate-300 mt-1">Total Tamu</div>
                        </div>
                        <div class="p-2.5 rounded-xl bg-slate-800/80 border border-slate-700">
                            <div class="text-2xl font-extrabold text-emerald-400">{{ $stats['sent'] }}</div>
                            <div class="text-[10px] text-slate-300 mt-1">Terkirim WA</div>
                        </div>
                        <div class="p-2.5 rounded-xl bg-slate-800/80 border border-slate-700">
                            <div class="text-2xl font-extrabold text-rose-400">{{ $stats['pending'] }}</div>
                            <div class="text-[10px] text-slate-300 mt-1">Belum Kirim</div>
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-700/60 text-[11px] text-slate-400">
                    💡 Setiap tamu memiliki link unik dengan nama mereka di sampul depan.
                </div>
            </div>
        </div>

        @if ($invitation)
            <!-- Section Tambah Tamu (Tabs) & Template WhatsApp -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Generator Input Panel -->
                <div class="lg:col-span-2 p-6 rounded-2xl bg-white border border-slate-200 shadow-sm space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                            <span>✨</span> Tambah Nama Tamu Undangan
                        </h3>
                        <div class="flex gap-1 bg-slate-100 p-1 rounded-xl">
                            <button type="button" onclick="switchGuestTab('single')" id="tab-btn-single"
                                    class="px-3 py-1 rounded-lg text-xs font-semibold bg-white text-slate-800 shadow-sm transition">
                                Satu per Satu
                            </button>
                            <button type="button" onclick="switchGuestTab('bulk')" id="tab-btn-bulk"
                                    class="px-3 py-1 rounded-lg text-xs font-semibold text-slate-500 hover:text-slate-800 transition">
                                Paste Banyak Sekaligus (Bulk)
                            </button>
                        </div>
                    </div>

                    <!-- Tab 1: Single Guest Form -->
                    <div id="tab-panel-single">
                        <form method="POST" action="{{ route('customer.guests.store') }}" class="space-y-4">
                            @csrf
                            <input type="hidden" name="invitation_id" value="{{ $invitation->id }}">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="sm:col-span-2 space-y-1">
                                    <label class="block text-xs font-semibold text-slate-700">Nama Tamu / Keluarga <span class="text-rose-500">*</span></label>
                                    <input type="text" name="name" required placeholder="Contoh: Bpk. Joko Widodo & Istri"
                                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-800 focus:outline-none focus:border-amber-500 focus:bg-white transition">
                                </div>
                                <div class="space-y-1">
                                    <label class="block text-xs font-semibold text-slate-700">Kategori</label>
                                    <select name="category" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-800 focus:outline-none focus:border-amber-500 focus:bg-white transition">
                                        <option value="Umum">Umum</option>
                                        <option value="Keluarga">Keluarga</option>
                                        <option value="VIP">VIP</option>
                                        <option value="Sahabat">Sahabat</option>
                                        <option value="Rekan Kerja">Rekan Kerja</option>
                                    </select>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                                <div class="sm:col-span-2 space-y-1">
                                    <label class="block text-xs font-semibold text-slate-700">Nomor WhatsApp (Opsional)</label>
                                    <input type="tel" name="phone" placeholder="Contoh: 081234567890 (awalan 0 atau 62)"
                                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-800 focus:outline-none focus:border-amber-500 focus:bg-white transition">
                                </div>
                                <div>
                                    <button type="submit" class="w-full py-2 px-4 rounded-xl text-xs font-bold text-white bg-amber-600 hover:bg-amber-700 shadow-sm transition">
                                        ➕ Tambah Tamu
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Tab 2: Bulk Guests Form -->
                    <div id="tab-panel-bulk" class="hidden space-y-3">
                        <form method="POST" action="{{ route('customer.guests.bulk') }}" class="space-y-3">
                            @csrf
                            <input type="hidden" name="invitation_id" value="{{ $invitation->id }}">
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-slate-700">
                                    Salin & Tempel Daftar Nama (1 nama per baris):
                                </label>
                                <textarea name="names" rows="5" required
                                          placeholder="Bpk. Rahmat & Keluarga&#10;Ibu Siti Aminah&#10;dr. Hendra Pratama, Sp.A&#10;Sahabat Andi Wijaya"
                                          class="w-full bg-slate-50 border border-slate-300 rounded-xl p-3 text-xs text-slate-800 font-mono focus:outline-none focus:border-amber-500 focus:bg-white transition"></textarea>
                                <p class="text-[11px] text-slate-400">
                                    Tips: Anda dapat menyalin langsung dari Excel atau catatan Anda. Setiap baris baru akan menjadi 1 tamu.
                                </p>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <div class="w-1/2 space-y-1">
                                    <label class="block text-xs font-semibold text-slate-700">Kategori untuk Semua Nama Ini</label>
                                    <select name="category" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-1.5 text-xs text-slate-800 focus:outline-none focus:border-amber-500">
                                        <option value="Umum">Umum</option>
                                        <option value="Keluarga">Keluarga</option>
                                        <option value="VIP">VIP</option>
                                        <option value="Sahabat">Sahabat</option>
                                        <option value="Rekan Kerja">Rekan Kerja</option>
                                    </select>
                                </div>
                                <button type="submit" class="py-2 px-5 rounded-xl text-xs font-bold text-white bg-slate-900 hover:bg-slate-800 shadow-sm transition self-end">
                                    ⚡ Generate Semua Tamu
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Template Pesan WhatsApp Kustom -->
                <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-slate-800 text-sm flex items-center gap-1.5">
                            <span>💬</span> Draf Pesan WhatsApp
                        </h3>
                        <span class="text-[10px] text-emerald-600 font-semibold bg-emerald-50 px-2 py-0.5 rounded-md">
                            Auto-Sync
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-500">
                        Pesan ini akan otomatis terisi saat Anda mengklik tombol "Kirim WA" pada setiap tamu.
                    </p>
                    <textarea id="wa-template-input" rows="7"
                              class="w-full bg-slate-50 border border-slate-300 rounded-xl p-2.5 text-xs text-slate-700 font-sans focus:outline-none focus:border-amber-500 transition"></textarea>
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] text-slate-400">Placeholder: <code class="text-amber-700">&#123;&#123;nama_tamu&#125;&#125;</code>, <code class="text-amber-700">&#123;&#123;link_undangan&#125;&#125;</code></span>
                        <button type="button" onclick="resetWaTemplate()" class="text-[11px] text-slate-500 hover:text-slate-800 font-semibold">
                            Reset Draf Standar
                        </button>
                    </div>
                </div>
            </div>

            <!-- Tabel Daftar Tamu -->
            <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                            <span>📋</span> Daftar Tamu Undangan ({{ $guests->count() }})
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Klik "Salin Link" atau "Kirim WhatsApp" untuk membagikan undangan personal kepada masing-masing tamu.
                        </p>
                    </div>

                    <!-- Filter & Search -->
                    <form method="GET" action="{{ route('customer.dashboard') }}" class="flex items-center gap-2">
                        <input type="hidden" name="order_id" value="{{ $currentOrder->id }}">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama tamu..."
                               class="bg-slate-50 border border-slate-300 rounded-xl px-3 py-1.5 text-xs text-slate-800 focus:outline-none focus:border-amber-500">
                        <select name="category" onchange="this.form.submit()"
                                class="bg-slate-50 border border-slate-300 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 focus:outline-none focus:border-amber-500">
                            <option value="">Semua Kategori</option>
                            <option value="Umum" {{ request('category') === 'Umum' ? 'selected' : '' }}>Umum</option>
                            <option value="Keluarga" {{ request('category') === 'Keluarga' ? 'selected' : '' }}>Keluarga</option>
                            <option value="VIP" {{ request('category') === 'VIP' ? 'selected' : '' }}>VIP</option>
                            <option value="Sahabat" {{ request('category') === 'Sahabat' ? 'selected' : '' }}>Sahabat</option>
                            <option value="Rekan Kerja" {{ request('category') === 'Rekan Kerja' ? 'selected' : '' }}>Rekan Kerja</option>
                        </select>
                        <button type="submit" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                            Cari
                        </button>
                    </form>
                </div>

                @if ($guests->isEmpty())
                    <div class="p-8 text-center text-slate-400 space-y-2">
                        <div class="text-3xl">👥</div>
                        <p class="text-xs font-semibold">Belum ada nama tamu yang dimasukkan.</p>
                        <p class="text-[11px] text-slate-400">Gunakan formulir di atas untuk menambahkan tamu pertama Anda.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-200 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                                    <th class="py-3 px-3">No</th>
                                    <th class="py-3 px-3">Nama Tamu</th>
                                    <th class="py-3 px-3">Kategori</th>
                                    <th class="py-3 px-3">WhatsApp / No. HP</th>
                                    <th class="py-3 px-3 text-center">Status</th>
                                    <th class="py-3 px-3 text-right">Aksi & Bagikan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                                @foreach ($guests as $index => $guest)
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-3 px-3 font-semibold text-slate-400 text-center w-8">
                                            {{ $index + 1 }}
                                        </td>
                                        <td class="py-3 px-3 font-bold text-slate-900">
                                            {{ $guest->name }}
                                        </td>
                                        <td class="py-3 px-3">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-700">
                                                {{ $guest->category }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-3 font-mono text-[11px] text-slate-500">
                                            {{ $guest->phone ?: '-' }}
                                        </td>
                                        <td class="py-3 px-3 text-center">
                                            <form method="POST" action="{{ route('customer.guests.toggle-sent', $guest) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" title="Klik untuk ubah status pengiriman"
                                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold transition cursor-pointer {{ $guest->is_sent ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                                    <span>{{ $guest->is_sent ? '✅ Terkirim' : '⏳ Belum' }}</span>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="py-3 px-3 text-right">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <!-- Tombol Salin Link Personal -->
                                                <button type="button"
                                                        onclick="copyGuestLink('{{ $guest->personal_invitation_url }}', this)"
                                                        class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition"
                                                        title="Salin Link Personal Tamu Ini">
                                                    📋 Salin Link
                                                </button>

                                                <!-- Tombol Kirim WhatsApp -->
                                                <button type="button"
                                                        onclick="openWaShare('{{ addslashes($guest->name) }}', '{{ $guest->personal_invitation_url }}', '{{ $guest->phone }}')"
                                                        class="px-2.5 py-1 text-[11px] font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg shadow-sm transition flex items-center gap-1"
                                                        title="Kirim Undangan via WhatsApp">
                                                    <span>💬</span> WhatsApp
                                                </button>

                                                <!-- Hapus Tamu -->
                                                <form method="POST" action="{{ route('customer.guests.destroy', $guest) }}"
                                                      onsubmit="return confirm('Hapus {{ addslashes($guest->name) }} dari daftar tamu?')" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="p-1 text-slate-400 hover:text-rose-600 transition" title="Hapus Tamu">
                                                        🗑️
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endif

    @endif

</div>

<!-- Script Interaktif Guest Generator & WhatsApp Dispatcher -->
<script>
    const T_GUEST = '{' + '{nama_tamu}' + '}';
    const T_LINK = '{' + '{link_undangan}' + '}';
    const T_TITLE = '{' + '{judul_undangan}' + '}';

    const DEFAULT_WA_TEMPLATE = "Kepada Yth.\nBpk/Ibu/Saudara/i *" + T_GUEST + "*,\n\n"
        + "Tanpa mengurangi rasa hormat, perkenankan kami mengundang Anda untuk hadir dan memberikan doa restu pada acara pernikahan kami:\n"
        + "*" + T_TITLE + "*\n\n"
        + "Detail acara dan konfirmasi kehadiran dapat dilihat melalui tautan undangan online berikut:\n"
        + T_LINK + "\n\n"
        + "Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Anda berkenan hadir.\n"
        + "Terima kasih.";

    const INVITATION_TITLE = "{{ addslashes($invitation->title ?? 'Pernikahan Kami') }}";

    // Inisialisasi Template WA dari LocalStorage atau Default
    const waInput = document.getElementById('wa-template-input');
    if (waInput) {
        const saved = localStorage.getItem('nikahyuk_wa_template');
        waInput.value = saved || DEFAULT_WA_TEMPLATE;

        waInput.addEventListener('input', () => {
            localStorage.setItem('nikahyuk_wa_template', waInput.value);
        });
    }

    function resetWaTemplate() {
        if (confirm('Kembalikan draf WhatsApp ke teks standar?')) {
            localStorage.removeItem('nikahyuk_wa_template');
            if (waInput) waInput.value = DEFAULT_WA_TEMPLATE;
        }
    }

    // Switch Single / Bulk Tab
    function switchGuestTab(type) {
        const singleP = document.getElementById('tab-panel-single');
        const bulkP = document.getElementById('tab-panel-bulk');
        const singleB = document.getElementById('tab-btn-single');
        const bulkB = document.getElementById('tab-btn-bulk');

        if (type === 'single') {
            singleP.classList.remove('hidden');
            bulkP.classList.add('hidden');
            singleB.className = "px-3 py-1 rounded-lg text-xs font-semibold bg-white text-slate-800 shadow-sm transition";
            bulkB.className = "px-3 py-1 rounded-lg text-xs font-semibold text-slate-500 hover:text-slate-800 transition";
        } else {
            singleP.classList.add('hidden');
            bulkP.classList.remove('hidden');
            bulkB.className = "px-3 py-1 rounded-lg text-xs font-semibold bg-white text-slate-800 shadow-sm transition";
            singleB.className = "px-3 py-1 rounded-lg text-xs font-semibold text-slate-500 hover:text-slate-800 transition";
        }
    }

    // Salin Link Utama
    function copyMainUrl() {
        const inp = document.getElementById('main-invitation-url');
        if (inp) {
            navigator.clipboard.writeText(inp.value).then(() => {
                alert('Tautan utama undangan berhasil disalin!');
            }).catch(() => {
                inp.select();
                document.execCommand('copy');
                alert('Tautan utama undangan disalin!');
            });
        }
    }

    // Salin Link Tamu Personal
    function copyGuestLink(url, btn) {
        navigator.clipboard.writeText(url).then(() => {
            const originalText = btn.innerHTML;
            btn.innerHTML = '✅ Tersalin!';
            btn.classList.add('bg-emerald-100', 'text-emerald-800');
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.classList.remove('bg-emerald-100', 'text-emerald-800');
            }, 1800);
        }).catch(() => {
            prompt('Salin link berikut:', url);
        });
    }

    // Buka WhatsApp Share
    function openWaShare(guestName, guestUrl, phone) {
        let template = (waInput && waInput.value) ? waInput.value : DEFAULT_WA_TEMPLATE;

        let message = template
            .split(T_GUEST).join(guestName)
            .split(T_LINK).join(guestUrl)
            .split(T_TITLE).join(INVITATION_TITLE);

        let cleanPhone = (phone || '').replace(/[^0-9]/g, '');
        if (cleanPhone.startsWith('0')) {
            cleanPhone = '62' + cleanPhone.substring(1);
        }

        let targetUrl = cleanPhone
            ? `https://api.whatsapp.com/send?phone=${cleanPhone}&text=${encodeURIComponent(message)}`
            : `https://api.whatsapp.com/send?text=${encodeURIComponent(message)}`;

        window.open(targetUrl, '_blank');
    }
</script>
@endsection
