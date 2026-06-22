<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Setting;

class NumberService
{
    public static function next(string $model, string $column, string $prefix, int $padding = 5): string
    {
        $latest = $model::query()->lockForUpdate()->latest('id')->value('id') ?? 0;

        return $prefix.'-'.now()->format('Y').'-'.str_pad((string) ($latest + 1), $padding, '0', STR_PAD_LEFT);
    }

    public static function invoice(): string
    {
        return self::next(Invoice::class, 'invoice_number', Setting::valueOf('invoice_prefix', 'INV'));
    }
}
