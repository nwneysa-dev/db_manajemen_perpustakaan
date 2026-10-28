<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    // Menyesuaikan nama tabel di database
    protected $table = 'anggota';

    // Menonaktifkan created_at dan updated_at karena tidak ada di tabel database
    public $timestamps = false;

    // Kolom yang diizinkan untuk diisi secara mass-assignment
    protected $fillable = [
        'nomor_kartu',
        'nama',
        'tipe',
        'status_kartu',
    ];
}