<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    /**
     * Cache in-memory untuk request lifecycle saat ini agar query instan dan tidak stale
     */
    protected static ?array $runtimeCache = null;

    public static function get(string $key, mixed $default = null): mixed
    {
        if (static::$runtimeCache === null) {
            static::$runtimeCache = static::pluck('value', 'key')->all();
        }

        return static::$runtimeCache[$key] ?? $default;
    }

    public static function set(string $key, mixed $value, string $group = 'general'): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );

        if (static::$runtimeCache !== null) {
            static::$runtimeCache[$key] = $value;
        }

        Cache::forget("setting.{$key}");
    }

    public static function clearRuntimeCache(): void
    {
        static::$runtimeCache = null;
        Cache::flush();
    }
}
