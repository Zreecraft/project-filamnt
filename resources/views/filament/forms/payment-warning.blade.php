<div
    x-data="{
        total: 0,
        payTotal: 0,
        get kurang() { return Math.max(0, this.total - this.payTotal); },
        get kembalian() { return Math.max(0, this.payTotal - this.total); },
        get isKurang() { return this.total > 0 && this.payTotal > 0 && this.payTotal < this.total; },
        get isCukup() { return this.total > 0 && this.payTotal > 0 && this.payTotal >= this.total; },
        formatRp(n) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(n); }
    }"
    x-init="
        $watch('$wire.data.total', value => total = parseFloat(value) || 0);
        $watch('$wire.data.pay_total', value => payTotal = parseFloat(value) || 0);
        total = parseFloat($wire.data?.total) || 0;
        payTotal = parseFloat($wire.data?.pay_total) || 0;
    "
    class="mt-4"
>
    <div x-show="isKurang" x-transition class="rounded-xl bg-danger-50 dark:bg-danger-950/50 border border-danger-300 dark:border-danger-700 p-5">
        <div class="flex items-center gap-4">
            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-danger-100 dark:bg-danger-900 flex items-center justify-center">
                <x-heroicon-o-exclamation-triangle class="h-6 w-6 text-danger-600 dark:text-danger-400" />
            </div>
            <div>
                <p class="text-base font-bold text-danger-700 dark:text-danger-300">
                    Waduh, uangnya kurang nih!
                </p>
                <p class="text-sm text-danger-600 dark:text-danger-400 mt-1">
                    Kurang <span class="font-bold text-danger-700 dark:text-danger-300" x-text="formatRp(kurang)"></span>
                </p>
            </div>
        </div>
    </div>

    <div x-show="isCukup" x-transition class="rounded-xl bg-success-50 dark:bg-success-950/50 border border-success-300 dark:border-success-700 p-5">
        <div class="flex items-center gap-4">
            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-success-100 dark:bg-success-900 flex items-center justify-center">
                <x-heroicon-o-check-circle class="h-6 w-6 text-success-600 dark:text-success-400" />
            </div>
            <div>
                <p class="text-base font-bold text-success-700 dark:text-success-300">
                    Pembayaran cukup
                </p>
                <p x-show="kembalian > 0" class="text-sm text-success-600 dark:text-success-400 mt-1">
                    Kembalian <span class="font-bold text-success-700 dark:text-success-300" x-text="formatRp(kembalian)"></span>
                </p>
                <p x-show="kembalian === 0" class="text-sm text-success-600 dark:text-success-400 mt-1">
                    Pas, tidak ada kembalian
                </p>
            </div>
        </div>
    </div>
</div>
