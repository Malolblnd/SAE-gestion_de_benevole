<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class   Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'start',
        'end',
        'location',
        'description',
        'max_participants',
    ];

    public function event() {
        return $this->belongsTo(Events::class);
    }

    public function users() {
        return $this->belongsToMany(User::class);
    }

}
