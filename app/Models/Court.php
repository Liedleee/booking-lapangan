<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // Opsional, tapi baik untuk kejelasan

class Court extends Model
{
    use HasFactory;

    /**
     * Mendefinisikan relasi one-to-many ke model Booking.
     * Satu lapangan bisa memiliki banyak booking.
     */
    protected $fillable = [
        'name',
        'description',
        'price_per_hour',
    ];
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}