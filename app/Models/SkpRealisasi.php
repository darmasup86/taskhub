<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SkpRealisasi extends Model
{
    use HasFactory;

    // Tambahkan ini untuk mengizinkan pengisian massal
    protected $fillable = [
        'skp_target_id',
        'tipe_periode',
        'periode_ke',
        'realisasi_qty',
        'catatan_pegawai',
        'bukti_file',
        'status_validasi',
        'umpan_balik_atasan'
    ];

    // Opsional: Tambahkan relasi ke target agar mudah dipanggil
    public function target()
    {
        return $this->belongsTo(SkpTarget::class, 'skp_target_id');
    }
}
