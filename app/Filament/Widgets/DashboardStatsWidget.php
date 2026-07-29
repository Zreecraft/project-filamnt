<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Item;
use App\Models\Transaction;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalCategories = Category::count();
        $totalItems = Item::count();
        $totalTransactions = Transaction::count();
        $totalRevenue = Transaction::sum('total');
        $lowStockItems = Item::where('stock', '<=', 10)->count();

        return [
            Stat::make('Total Kategori', $totalCategories)
                ->description('Kategori aktif'),

            Stat::make('Total Item', $totalItems)
                ->description('Item terdaftar'),

            Stat::make('Total Transaksi', $totalTransactions)
                ->description('Transaksi selesai'),

            Stat::make('Total Pendapatan', 'Rp ' . number_format($totalRevenue, 0, ',', '.'))
                ->description('Pendapatan keseluruhan'),

            Stat::make('Stok Menipis', $lowStockItems)
                ->description('Item dengan stok ≤ 10'),
        ];
    }
}
