<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use SoftDeletes;

    public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}

    public $table = 'tasks';

    protected $fillable = [
        'user_id',
        'description',
        'completed_at',
        'due_date',
        'priority',
        ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
            'due_date' => 'date',
        ];
    }

    
}
