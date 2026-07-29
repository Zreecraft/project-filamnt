<?php

namespace App\Filament\Widgets;

use App\Models\Item;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LowStockItemsWidget extends TableWidget
{
    protected static ?string $heading = 'Stok Menipis';
    protected static ?string $description = 'Item dengan stok ≤ 10';
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(Item::where('stock', '<=', 10)->orderBy('stock', 'asc'))
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Item')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->sortable(),
                TextColumn::make('price')
                    ->label('Harga')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('stock')
                    ->label('Stok')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state <= 0 => 'danger',
                        $state <= 5 => 'danger',
                        default => 'warning',
                    }),
            ])
            ->paginated([5, 10, 25]);
    }
}
