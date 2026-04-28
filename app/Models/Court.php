<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Court extends Model
{
    // Tambahkan 'image' ke dalam array fillable
   // Tambahkan 'status' agar bisa disimpan
   protected $fillable = ['name', 'category', 'harga_per_jam', 'image', 'status'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
