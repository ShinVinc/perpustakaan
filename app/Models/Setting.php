<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'fine_per_day',
    ];

    protected function casts(): array
    {
        return [
            'fine_per_day' => 'integer',
        ];
    }

    public static function current(): self
    {
        return once(fn () => static::query()->firstOrCreate([], [
            'fine_per_day' => 1000,
        ]));
    }
}
