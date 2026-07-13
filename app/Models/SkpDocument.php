<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SkpDocument extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    // Relasi ke User (ini yang dipanggil di DashboardController)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Target (Dihapus duplikatnya)
    public function targets()
    {
        return $this->hasMany(SkpTarget::class, 'skp_document_id');
    }

    public function pegawai()
    {
        return $this->belongsTo(User::class, 'pegawai_id');
    }

    public function penilai()
    {
        return $this->belongsTo(User::class, 'penilai_id');
    }

    public function periode()
    {
        return $this->belongsTo(PeriodePenilaian::class, 'periode_id');
    }

    public function perilaku()
    {
        return $this->hasMany(PenilaianPerilaku::class, 'skp_document_id');
    }
}
