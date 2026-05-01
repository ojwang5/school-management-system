<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolSetting extends Model
{
    protected $fillable = [
        'name', 'motto', 'address', 'phone', 'email', 'logo',
        'website', 'current_academic_year', 'current_term', 'currency',
    ];

    public static function get(): ?self
    {
        return static::first();
    }
}
