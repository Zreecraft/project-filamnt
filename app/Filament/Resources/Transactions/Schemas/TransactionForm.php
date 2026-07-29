<?php

namespace App\Filament\Resources\Transactions\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Transaksi')
                    ->description('Masukkan data transaksi')
                    ->icon('heroicon-o-information-circle')
                    ->schema([
                        Select::make('user_id')
                            ->label('Kasir')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->placeholder('Pilih Kasir'),
                        DateTimePicker::make('date')
                            ->label('Tanggal')
                            ->required()
                            ->native(false),
                    ])
                    ->columns(2),

                Section::make('Detail Pembayaran')
                    ->description('Masukkan detail pembayaran')
                    ->icon('heroicon-o-banknotes')
                    ->schema([
                        TextInput::make('total')
                            ->label('Total')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->prefix('Rp')
                            ->placeholder('0'),
                        TextInput::make('pay_total')
                            ->label('Bayar')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->prefix('Rp')
                            ->placeholder('0'),
                    ])
                    ->columns(2),
            ]);
    }
}
