<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenilaianPerilaku extends Model
{
    use HasFactory;

    // 1. BERI TAHU LARAVEL NAMA TABEL YANG BENAR (TANPA 'S')
    protected $table = 'penilaian_perilaku';

    // 2. DAFTARKAN KOLOM YANG BOLEH DIISI
    protected $fillable = [
        'skp_document_id',
        'periode', // <-- pastikan periode ada di sini
        'berorientasi_pelayanan',
        'akuntabel',
        'kompeten',
        'harmonis',
        'loyal',
        'adaptif',
        'kolaboratif',
        'rata_rata_perilaku',
        'nilai_perilaku_bobot',
        'nilai_skp_bobot',
        'nilai_prestasi_kerja',
        'predikat',
    ];

    public static function periodeMap(): array
    {
        return [
            'Triwulan 1' => 3,
            'Triwulan 2' => 6,
            'Triwulan 3' => 9,
            'Triwulan 4' => 12,
            'Tahunan'    => 12,
        ];
    }

    public static function isPeriodeOpen(string $periode, int $tahun): bool
    {
        $bulanBuka = self::periodeMap()[$periode] ?? 1;
        $now = now();

        if ($tahun < $now->year) {
            return true;
        }

        if ($tahun > $now->year) {
            return false;
        }

        return $now->month >= $bulanBuka;
    }
}
