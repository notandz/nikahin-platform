<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard klien, detail pesanan aktif, dan manajemen daftar tamu.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // Query mutlak terisolasi: hanya mengambil pesanan milik user yang sedang login
        $orders = $user->orders()->with(['package', 'template', 'invitation'])->latest()->get();

        // Tentukan pesanan aktif yang sedang dipilih (default pesanan terbaru)
        $selectedOrderId = $request->query('order_id');
        $currentOrder = $selectedOrderId
            ? $orders->firstWhere('id', $selectedOrderId)
            : $orders->first();

        $invitation = $currentOrder?->invitation;
        $guests = collect();
        $stats = [
            'total' => 0,
            'sent' => 0,
            'pending' => 0,
        ];

        if ($invitation) {
            $guestsQuery = $invitation->guests();

            // Filter kategori jika ada
            if ($request->filled('category')) {
                $guestsQuery->where('category', $request->query('category'));
            }

            // Pencarian nama jika ada
            if ($request->filled('search')) {
                $guestsQuery->where('name', 'like', '%' . $request->query('search') . '%');
            }

            $guests = $guestsQuery->latest()->get();

            $totalGuests = $invitation->guests()->count();
            $sentGuests = $invitation->guests()->where('is_sent', true)->count();
            $stats = [
                'total' => $totalGuests,
                'sent' => $sentGuests,
                'pending' => $totalGuests - $sentGuests,
            ];
        }

        return view('customer.dashboard', [
            'orders' => $orders,
            'currentOrder' => $currentOrder,
            'invitation' => $invitation,
            'guests' => $guests,
            'stats' => $stats,
        ]);
    }

    /**
     * Tambah satu nama tamu secara manual.
     */
    public function storeGuest(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'invitation_id' => ['required', 'exists:invitations,id'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'category' => ['nullable', 'string', 'max:50'],
        ]);

        $invitation = $this->authorizeInvitation($validated['invitation_id']);

        $invitation->guests()->create([
            'name' => trim($validated['name']),
            'phone' => $validated['phone'] ? trim($validated['phone']) : null,
            'category' => $validated['category'] ? trim($validated['category']) : 'Umum',
        ]);

        return redirect()->route('customer.dashboard', ['order_id' => $invitation->order_id])
            ->with('success', "Tamu '{$validated['name']}' berhasil ditambahkan ke daftar!");
    }

    /**
     * Tambah banyak nama tamu sekaligus (Bulk Paste).
     */
    public function storeBulkGuests(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'invitation_id' => ['required', 'exists:invitations,id'],
            'names' => ['required', 'string'],
            'category' => ['nullable', 'string', 'max:50'],
        ]);

        $invitation = $this->authorizeInvitation($validated['invitation_id']);

        $lines = preg_split('/\r\n|\r|\n/', $validated['names']);
        $category = $validated['category'] ? trim($validated['category']) : 'Umum';
        $insertedCount = 0;

        foreach ($lines as $line) {
            $name = trim($line);
            if (empty($name)) {
                continue;
            }

            $invitation->guests()->create([
                'name' => $name,
                'category' => $category,
            ]);
            $insertedCount++;
        }

        return redirect()->route('customer.dashboard', ['order_id' => $invitation->order_id])
            ->with('success', "{$insertedCount} tamu berhasil digenerate sekaligus!");
    }

    /**
     * Tandai status pengiriman WhatsApp tamu (Sudah Terkirim / Belum).
     */
    public function toggleSent(Guest $guest): RedirectResponse
    {
        $this->authorizeInvitation($guest->invitation_id);

        $guest->update([
            'is_sent' => ! $guest->is_sent,
            'sent_at' => ! $guest->is_sent ? now() : null,
        ]);

        return back()->with('success', 'Status pengiriman tamu berhasil diperbarui.');
    }

    /**
     * Hapus nama tamu dari daftar.
     */
    public function destroyGuest(Guest $guest): RedirectResponse
    {
        $this->authorizeInvitation($guest->invitation_id);

        $name = $guest->name;
        $guest->delete();

        return back()->with('success', "Tamu '{$name}' telah dihapus dari daftar.");
    }

    /**
     * Keamanan Otorisasi: Pastikan undangan yang dimanipulasi adalah mutlak milik klien yang login.
     */
    protected function authorizeInvitation(int $invitationId): Invitation
    {
        $invitation = Invitation::where('id', $invitationId)
            ->whereHas('order', function ($query) {
                $query->where('customer_id', auth()->id());
            })
            ->first();

        if (! $invitation) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki izin untuk mengelola undangan ini.');
        }

        return $invitation;
    }
}
