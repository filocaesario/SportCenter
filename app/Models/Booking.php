<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    // 1. Mengizinkan kolom-kolom ini untuk diisi data dari form
    protected $fillable = [
        'user_id',
        'court_id',
        'tanggal_main',
        'jam_mulai',
        'jam_selesai',
        'status',
        'is_visible_admin', // Sakelar untuk Admin
        'is_visible_user',  // Sakelar untuk User (Pastikan ini ada!)
    ];
    // 2. Relasi ke tabel User (Setiap booking dimiliki oleh 1 user)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 3. Relasi ke tabel Court (Setiap booking berlaku untuk 1 lapangan)
    public function court()
    {
        return $this->belongsTo(Court::class);
    }
}
