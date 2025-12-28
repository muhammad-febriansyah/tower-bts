<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_name',
        'email',
        'address',
        'phone',
        'desc',
        'logo',
    ];

    public static function getSetting()
    {
        return self::first() ?? new self();
    }
}
