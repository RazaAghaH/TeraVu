<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarbonPlan extends Model
{
    protected $fillable = ['user_id', 'date', 'text'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
