<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkpTarget extends Model
{
    // Menggunakan fillable lebih disarankan agar lebih aman (hanya field ini yang bisa diisi)
    protected $fillable = [
        'skp_document_id',
        'user_id',
        'jenis_unsur',
        'uraian_kegiatan',
        'target_qty',
        'satuan_qty',
        'target_mutu',
        'target_waktu',
        'satuan_waktu',
        'realisasi_qty',
        'realisasi_mutu',
        'realisasi_waktu',
        'nilai_penghitungan',
        'nilai_capaian_skp',
    ];

    public function document()
    {
        return $this->belongsTo(SkpDocument::class, 'skp_document_id');
    }

   public function laporanKinerja()
    {
        // Pastikan model LaporanKinerja sudah di-import di atas,
        // atau gunakan penulisan \App\Models\LaporanKinerja::class
        return $this->hasMany(\App\Models\LaporanKinerja::class, 'skp_target_id');
    }

    public function laporans()
    {
        return $this->hasMany(\App\Models\LaporanKinerja::class, 'skp_target_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function realisasis()
{
    return $this->hasMany(SkpRealisasi::class, 'skp_target_id');
}
}
