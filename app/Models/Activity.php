<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'category',
        'carbon_value',
        'date',
        'description',
    ];

    protected $casts = [
        // Tambahkan format Y-m-d agar tidak muncul jam/zona waktu di API
        'date'         => 'date:Y-m-d', 
        'carbon_value' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}