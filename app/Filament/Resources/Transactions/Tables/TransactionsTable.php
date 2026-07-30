<?php

namespace App\Filament\Resources\Transactions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('#')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('Kasir')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('date')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('item_count')
                    ->label('Item')
                    ->state(fn ($record): int => $record->transactionDetails()->count())
                    ->badge()
                    ->color('info'),
                TextColumn::make('total')
                    ->label('Total')
                    ->money('IDR')
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('pay_total')
                    ->label('Bayar')
                    ->money('IDR')
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('kembalian')
                    ->label('Kembali')
                    ->money('IDR')
                    ->state(fn ($record): int => $record->pay_total - $record->total)
                    ->weight('bold')
                    ->color(fn ($record): string => $record->pay_total > $record->total ? 'success' : 'gray'),
                TextColumn::make('status_pembayaran')
                    ->label('Status')
                    ->badge()
                    ->state(fn ($record): string => match (true) {
                        $record->pay_total < $record->total => 'kurang',
                        default => 'lunas',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'kurang' => 'danger',
                        default => 'success',
                    }),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('id', 'desc');
    }
}
