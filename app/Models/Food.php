<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    use HasFactory;

    public const CATEGORIES = ['Makanan Pokok', 'Lauk', 'Roti', 'Camilan', 'Minuman', 'Sayur & Buah', 'Bumbu', 'Lainnya'];

    public const LOCATIONS = ['Kulkas', 'Freezer', 'Lemari dapur', 'Meja makan', 'Lainnya'];

    protected $table = 'foods';

    protected $fillable = ['user_id', 'name', 'category', 'quantity', 'storage_location', 'expiry_date', 'remind_at', 'notify', 'finished_at', 'status'];

    protected $casts = ['expiry_date' => 'date', 'remind_at' => 'date', 'finished_at' => 'date', 'notify' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Sisa hari sampai kadaluwarsa (negatif = sudah lewat). */
    public function getDaysLeftAttribute(): int
    {
        return (int) now()->startOfDay()->diffInDays($this->expiry_date, false);
    }
}
