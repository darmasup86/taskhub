<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanKinerja extends Model
{
    use HasFactory;

    // Sesuaikan nama tabel jika perlu, biasanya Laravel otomatis membacanya sebagai 'laporan_kinerjas'
    protected $table = 'laporan_kinerja';

    protected $fillable = [
        'user_id',
        'skp_target_id',
        'jenis_laporan',
        'periode_label',
        'tahun',
        'file_path',
        'status',
        'catatan_penilai',
    ];

    // Relasi ke User (Pegawai)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Target SKP
    public function target()
    {
        return $this->belongsTo(SkpTarget::class, 'skp_target_id');
    }
}
