<?php

namespace App\Filament\Resources\Transactions\Schemas;

use App\Models\Item;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(1)
                    ->columnSpanFull()
                    ->extraAttributes(['class' => 'pos-layout'])
                    ->schema([
                        Grid::make(1)
                            ->extraAttributes(['class' => 'pos-left'])
                            ->schema([
                                Section::make('Informasi Transaksi')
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
                                            ->native(false)
                                            ->default(now()),
                                    ])
                                    ->columns(2),

                                Section::make('Ringkasan Pembayaran')
                                    ->icon('heroicon-o-calculator')
                                    ->schema([
                                        TextInput::make('total')
                                            ->label('Total Belanja')
                                            ->disabled()
                                            ->dehydrated()
                                            ->numeric()
                                            ->prefix('Rp')
                                            ->placeholder('0'),
                                        TextInput::make('pay_total')
                                            ->label('Bayar')
                                            ->required()
                                            ->numeric()
                                            ->minValue(0)
                                            ->prefix('Rp')
                                            ->placeholder('Masukkan jumlah bayar')
                                            ->live()
                                            ->afterStateUpdated(function (Get $get, Set $set, $state) {
                                                $total = (int) ($get('total') ?? 0);
                                                $pay = (int) ($state ?? 0);
                                                $set('change', $pay > 0 ? max(0, $pay - $total) : 0);
                                            }),
                                        TextInput::make('change')
                                            ->label('Kembalian')
                                            ->disabled()
                                            ->dehydrated(false)
                                            ->numeric()
                                            ->prefix('Rp')
                                            ->placeholder('0'),
                                    ])
                                    ->columns(1),
                            ]),

                        Section::make('Keranjang Belanja')
                            ->description('Pilih item yang dibeli')
                            ->icon('heroicon-o-shopping-cart')
                            ->extraAttributes(['class' => 'pos-right'])
                            ->schema([
                                Repeater::make('transactionDetails')
                                    ->relationship()
                                    ->collapsible(false)
                                    ->collapsed(false)
                                    ->itemLabel(fn (array $state): ?string => isset($state['item_id']) ? Item::find($state['item_id'])?->name : null)
                                    ->schema([
                                        Select::make('item_id')
                                            ->label('Item')
                                            ->options(fn () => Item::with('category')->get()->mapWithKeys(fn ($item) => [$item->id => $item->category->name.' - '.$item->name.' (Rp '.number_format($item->price, 0, ',', '.').')']))
                                            ->searchable()
                                            ->preload()
                                            ->required()
                                            ->placeholder('Pilih Item')
                                            ->live()
                                            ->afterStateUpdated(function ($state, Set $set) {
                                                if ($state) {
                                                    $item = Item::find($state);
                                                    if ($item) {
                                                        $set('price', $item->price);
                                                        $set('subtotal', $item->price);
                                                    }
                                                }
                                            })
                                            ->afterStateUpdatedJs(<<<'JS'
                                                $wire.recalculateTotal()
                                            JS),
                                        TextInput::make('qty')
                                            ->label('Qty')
                                            ->required()
                                            ->numeric()
                                            ->minValue(1)
                                            ->default(1)
                                            ->placeholder('0')
                                            ->live()
                                            ->afterStateUpdated(function (Get $get, Set $set, $state) {
                                                $price = (int) ($get('price') ?? 0);
                                                $qty = (int) ($state ?? 1);
                                                $set('subtotal', $price * $qty);
                                            })
                                            ->afterStateUpdatedJs(<<<'JS'
                                                $wire.recalculateTotal()
                                            JS),
                                        TextInput::make('price')
                                            ->label('Harga')
                                            ->disabled()
                                            ->dehydrated()
                                            ->numeric()
                                            ->prefix('Rp')
                                            ->placeholder('0'),
                                        TextInput::make('subtotal')
                                            ->label('Subtotal')
                                            ->disabled()
                                            ->dehydrated()
                                            ->numeric()
                                            ->prefix('Rp')
                                            ->placeholder('0'),
                                    ])
                                    ->columns(4)
                                    ->defaultItems(1)
                                    ->addActionLabel('Tambah Item'),
                            ]),
                    ]),
            ]);
    }
}
