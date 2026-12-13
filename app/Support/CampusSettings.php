<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Reads system settings: defaults from config/campus.php, overridden by the
 * values the admin saved in storage/app/campus-settings.json.
 */
class CampusSettings
{
    private const FILE = 'campus-settings.json';

    private static ?array $cache = null;

    public static function all(): array
    {
        if (self::$cache === null) {
            $saved = Storage::disk('local')->exists(self::FILE)
                ? (json_decode(Storage::disk('local')->get(self::FILE), true) ?: [])
                : [];
            self::$cache = array_replace_recursive(config('campus'), $saved);
        }

        return self::$cache;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return data_get(self::all(), $key, $default);
    }

    public static function rule(string $name): mixed
    {
        return self::get("rules.$name");
    }

    /** Save only the editable sections; secrets stay in .env. */
    public static function save(array $values): void
    {
        $allowed = array_intersect_key($values, array_flip(['venues', 'facility_types', 'equipment_categories', 'equipment_counter', 'rules']));
        Storage::disk('local')->put(self::FILE, json_encode($allowed, JSON_PRETTY_PRINT));
        self::$cache = null;
    }
}
