<?php

namespace App\Models;

use App\Traits\SchoolScoped;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use SchoolScoped;
    protected $fillable = [
        'school_id','title', 'content', 'audience', 'is_published', 'published_at', 'created_by'];

    protected $casts = ['is_published' => 'boolean', 'published_at' => 'date'];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
