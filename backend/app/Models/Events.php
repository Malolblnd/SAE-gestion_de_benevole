<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Events extends Model
{
    use HasFactory;
    protected $fillable = [
        "name",
        "description",
        'start',
        'end',
    ];

    public function tasks() {
        return $this->hasMany(Task::class);
    }
}
