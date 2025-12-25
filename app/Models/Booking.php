<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    // Pastikan pet_id ada di dalam daftar fillable ini
    protected $fillable = ['uuid', 'service_id', 'user_id', 'pet_id', 'appointment_date', 'status'];

    protected static function booted()
    {
        static::creating(function ($booking) {
            $booking->uuid = (string) Str::uuid();
        });
    }

    public function service() { return $this->belongsTo(Service::class); }
    public function pet() { return $this->belongsTo(Pet::class); }
}
