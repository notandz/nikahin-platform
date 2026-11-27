<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PendingPayment = 'pending_payment';
    case Paid = 'paid';
    case AwaitingMaterials = 'awaiting_materials';
    case InProgress = 'in_progress';
    case Preview = 'preview';
    case Revision = 'revision';
    case Approved = 'approved';
    case Published = 'published';
    case Expired = 'expired';
    case Purged = 'purged';

    public function label(): string
    {
        return match ($this) {
            self::PendingPayment => 'Menunggu Pembayaran',
            self::Paid => 'Pembayaran Dikonfirmasi',
            self::AwaitingMaterials => 'Menunggu Materi',
            self::InProgress => 'Sedang Dikerjakan Desainer',
            self::Preview => 'Preview Tersedia',
            self::Revision => 'Dalam Proses Revisi',
            self::Approved => 'Disetujui Pelanggan',
            self::Published => 'Dipublikasikan (Live)',
            self::Expired => 'Kedaluwarsa (365 Hari)',
            self::Purged => 'Aset Dibersihkan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PendingPayment => 'gray',
            self::Paid => 'info',
            self::AwaitingMaterials => 'warning',
            self::InProgress => 'primary',
            self::Preview => 'info',
            self::Revision => 'warning',
            self::Approved => 'success',
            self::Published => 'success',
            self::Expired => 'danger',
            self::Purged => 'gray',
        };
    }
}
