<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $fillable = [
        'name',
        'status',
    ];

    // protected $attributes = [
    //     'status' => 0 // デフォルトは「未着手」
    // ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
