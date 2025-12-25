<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    // Baris ini sangat penting agar data bisa disimpan:
    protected $fillable = ['user_id', 'name', 'type', 'breed'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
