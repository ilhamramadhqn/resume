<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /** Site-wide values used until an admin overrides them in Admin > Settings. */
    public const DEFAULTS = [
        'site_name' => 'Ilham Ramadhan',
        'site_initials' => 'IR',
        'site_tagline' => 'Building dependable web products that turn complex operational needs into clear, useful experiences.',
        'footer_note' => 'Designed and built with Laravel.',
        'contact_recipient_email' => '',
    ];

    protected $guarded = [];

    public static function value(string $key, mixed $default = null): mixed
    {
        return static::query()->where('key', $key)->value('value')
            ?? $default
            ?? static::DEFAULTS[$key]
            ?? null;
    }

    public static function put(string $key, mixed $value, string $type = 'text', string $group = 'general'): void
    {
        static::query()->updateOrCreate(compact('key'), compact('value', 'type', 'group'));
    }
}
