<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait SchoolScoped
{
    public static function bootSchoolScoped(): void
    {
        static::addGlobalScope('school', function (Builder $builder) {
            if (auth()->check() && auth()->user()->school_id) {
                $builder->where(
                    (new static)->getTable() . '.school_id',
                    auth()->user()->school_id
                );
            }
        });

        static::creating(function ($model) {
            if (auth()->check() && auth()->user()->school_id && empty($model->school_id)) {
                $model->school_id = auth()->user()->school_id;
            }
        });
    }
}
