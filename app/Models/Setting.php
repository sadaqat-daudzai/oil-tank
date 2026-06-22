<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public const LOCALES = ['en', 'ps', 'fa'];

    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    public static function valueOf(string $key, mixed $default = null): mixed
    {
        return cache()->remember("setting.{$key}", 300, fn () => static::query()->whereKey($key)->value('value')) ?? $default;
    }

    public static function enabledLocales(): array
    {
        try {
            $enabled = array_values(array_filter(self::LOCALES, fn (string $locale) => in_array(
                self::valueOf("language_{$locale}_enabled", $locale === 'ps' ? '1' : '0'),
                [1, '1', true, 'true'],
                true
            )));

            return $enabled ?: ['ps'];
        } catch (\Throwable) {
            return ['ps'];
        }
    }

    public static function defaultLocale(): string
    {
        try {
            $default = (string) self::valueOf('default_locale', 'ps');
            $enabled = self::enabledLocales();

            return in_array($default, $enabled, true) ? $default : $enabled[0];
        } catch (\Throwable) {
            return 'ps';
        }
    }
}
