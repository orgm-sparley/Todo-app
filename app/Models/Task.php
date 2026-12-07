<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use SoftDeletes;


    public $table = 'tasks';

    protected $fillable = [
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
