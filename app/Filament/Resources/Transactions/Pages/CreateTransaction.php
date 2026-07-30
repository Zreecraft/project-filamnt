<?php

namespace App\Filament\Resources\Transactions\Pages;

use App\Filament\Resources\Transactions\TransactionResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateTransaction extends CreateRecord
{
    protected static string $resource = TransactionResource::class;

    public function recalculateTotal(): void
    {
        $items = $this->data['transactionDetails'] ?? [];
        $total = collect($items)->sum('subtotal');
        $this->data['total'] = $total;

        $payTotal = (int) ($this->data['pay_total'] ?? 0);
        $this->data['change'] = $payTotal > $total ? $payTotal - $total : 0;
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $total = collect($data['transactionDetails'] ?? [])
            ->sum('subtotal');

        $data['total'] = $total;

        return $data;
    }

    protected function afterValidate(): void
    {
        $data = $this->data;

        $details = $data['transactionDetails'] ?? [];
        $total = collect($details)->sum('subtotal');
        $payTotal = (int) ($data['pay_total'] ?? 0);

        if (empty($details) || $total <= 0) {
            Notification::make()
                ->danger()
                ->title('Keranjang Kosong!')
                ->body('Waduh, belum ada item yang dipilih nih!')
                ->persistent()
                ->send();

            throw ValidationException::withMessages([
                'transactionDetails' => 'Minimal harus ada 1 item di keranjang.',
            ]);
        }

        if ($payTotal < $total) {
            $kurang = $total - $payTotal;

            Notification::make()
                ->danger()
                ->title('Uangnya Kurang!')
                ->body('Waduh, uangnya kurang nih! Kurang Rp '.number_format($kurang, 0, ',', '.'))
                ->persistent()
                ->send();

            throw ValidationException::withMessages([
                'pay_total' => 'Uang bayar tidak mencukupi! Kurang Rp '.number_format($kurang, 0, ',', '.'),
            ]);
        }
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Transaksi Berhasil Dibuat');
    }
}
