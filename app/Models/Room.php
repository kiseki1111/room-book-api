<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <-- Pastikan baris ini ada
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory; // <-- Dan pastikan baris ini ada di dalam class

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'capacity',
    ];
}