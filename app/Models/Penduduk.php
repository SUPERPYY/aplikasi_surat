<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penduduk extends Model
{
    protected $table = 'penduduks';

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
