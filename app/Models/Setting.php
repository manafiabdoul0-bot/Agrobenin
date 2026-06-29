<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
        'label',
        'description',
        'options',
        'order',
    ];

    protected $casts = [
        'options' => 'array',
    ];

    // Helper pour récupérer une valeur
    public static function get($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    // Helper pour définir une valeur
    public static function set($key, $value)
    {
        $setting = self::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
        return $setting;
    }

    // Helper pour récupérer toutes les valeurs d'un groupe
    public static function getGroup($group)
    {
        return self::where('group', $group)->get()->pluck('value', 'key');
    }
}