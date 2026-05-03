<?php

namespace App\Models;

use App\Traits\SchoolScoped;
use Illuminate\Database\Eloquent\Model;

class SchoolSetting extends Model
{
    use SchoolScoped;

    protected $fillable = [
        'school_id',
        'name', 'motto', 'address', 'phone', 'email', 'logo',
        'website', 'current_academic_year', 'current_term', 'currency',
    ];

    public static function get(): ?self
    {
        return static::first();
    }
}
