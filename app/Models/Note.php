<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    protected $fillable = [
        'title',
        'text'
    ];
    
    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
