<?php

namespace App\Filament\Widgets;

use App\Enums\PaymentStatus;
use App\Models\Invitation;
use App\Models\Order;
use App\Models\Package;
use App\Models\Template;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseStatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseStatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalOrders = Order::count();
        $unpaidOrders = Order::where('payment_status', PaymentStatus::Unpaid)->count();
        $paidRevenue = Order::where('payment_status', PaymentStatus::Paid)->sum('total_amount');
        $paidCount = Order::where('payment_status', PaymentStatus::Paid)->count();
        $activeInvitations = Invitation::where('is_active', true)->count();
        $totalTemplates = Template::where('is_active', true)->count();
        $totalPackages = Package::where('is_active', true)->count();

        return [
            Stat::make('Total Pesanan', $totalOrders . ' Pesanan')
                ->description($unpaidOrders > 0 ? "⚠️ {$unpaidOrders} menunggu konfirmasi bayar" : '✅ Semua pesanan terverifikasi')
                ->descriptionIcon($unpaidOrders > 0 ? Heroicon::OutlinedExclamationTriangle : Heroicon::OutlinedCheckCircle)
                ->color($unpaidOrders > 0 ? 'warning' : 'success')
                ->chart([5, 8, 12, 10, 15, 14, $totalOrders > 0 ? $totalOrders : 1]),

            Stat::make('Omset Terverifikasi', 'Rp ' . number_format($paidRevenue, 0, ',', '.'))
                ->description("{$paidCount} pesanan lunas terbayar")
                ->descriptionIcon(Heroicon::OutlinedBanknotes)
                ->color('success')
                ->chart([200000, 450000, 600000, 900000, 1200000, $paidRevenue > 0 ? (int)$paidRevenue : 1500000]),

            Stat::make('Undangan Aktif', $activeInvitations . ' Undangan')
                ->description('Salinan kerja live & dapat diakses publik')
                ->descriptionIcon(Heroicon::OutlinedSparkles)
                ->color('primary'),

            Stat::make('Katalog Siap Pakai', "{$totalTemplates} Desain / {$totalPackages} Paket")
                ->description('Pilihan master template & paket layanan')
                ->descriptionIcon(Heroicon::OutlinedPaintBrush)
                ->color('info'),
        ];
    }
}
