<?php

namespace App\Http\Controllers;

use App\Models\SkpDocument;
use Illuminate\Http\Request;
use App\Models\LaporanKinerja;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\SkpTarget;
use App\Models\PenilaianPerilaku;

class KatimkerController extends Controller
{
    // =========================================================================
    // 1. HALAMAN UTAMA: MONITORING KINERJA BAWAHAN (MENAMPILKAN GRID KARTU PROFIL)
    // =========================================================================
    public function indexLaporanBawahan()
    {
        $katimker_id = Auth::id();
        $tahun_aktif = session('skp_year', date('Y'));

        // Eager loading relasi 'skpDocuments' agar database query efisien
        $bawahans = User::where('katimker_id', $katimker_id)
                        ->with(['skpDocuments'])
                        ->get();

        return view('katimker.laporan.index', compact('bawahans', 'tahun_aktif'));
    }

    // =========================================================================
    // 2. REVIEW TARGET SKP TAHUNAN AWAL (FITUR BAWAAN ANDA SEBELUMNYA)
    // =========================================================================
    public function review($id)
    {
        // Mengambil dokumen SKP beserta data target kegiatannya dan data pegawai (user)
        $skp = SkpDocument::with(['targets.realisasis', 'user'])->findOrFail($id);

        return view('katimker.review_skp', compact('skp'));
    }

    public function updateStatus(Request $request, $id)
    {
        // Validasi: Jika status 'rejected', maka catatan_revisi wajib diisi
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'catatan_revisi' => 'required_if:status,rejected|nullable|string',
        ]);

        $skp = SkpDocument::findOrFail($id);

        // Update status dokumen SKP beserta catatan revisinya
        $skp->update([
            'status' => $request->status,
            'catatan_revisi' => $request->status === 'rejected' ? $request->catatan_revisi : null,
        ]);

        $pesan = $request->status === 'approved'
            ? 'SKP pegawai berhasil disetujui!'
            : 'SKP berhasil ditolak dan dikembalikan ke pegawai untuk revisi.';

        // Redirect kembali ke halaman dashboard katimker
        return redirect('/katimker/dashboard')->with('success', $pesan);
    }

    // =========================================================================
    // 3. DETAIL MATRIKS: MELIHAT MATRIKS LOG 1 TAHUN MILIK PEGAWAI BAWAHAN
    // =========================================================================
    public function reviewLaporanBawahan($id)
    {
        $tahun_aktif = session('skp_year', date('Y'));

        // Cari user bawahan dan pastikan dia memang bawahan dari katimker yang login
        $pegawai = User::where('id', $id)->where('katimker_id', Auth::id())->firstOrFail();

        // Ambil dokumen SKP pegawai tersebut yang sudah disetujui (approved)
        $document = SkpDocument::where('user_id', $pegawai->id)
                                ->where('tahun', $tahun_aktif)
                                ->where('status', 'approved')
                                ->first();

        if (!$document) {
            return redirect()->route('katimker.laporan.index')
                             ->with('error', 'Pegawai yang bersangkutan belum memiliki SKP yang disetujui untuk tahun ini.');
        }

        // Load RHK beserta target bulanan (realisasis) dan berkas laporan yang diunggah
        // Menggunakan relasi 'laporanKinerja' agar sesuai dengan property call di review.blade.php
        $targets = SkpTarget::where('skp_document_id', $document->id)
                            ->with(['realisasis', 'laporanKinerja'])
                            ->get();

        $perilakus = PenilaianPerilaku::where('skp_document_id', $document->id)->get()->keyBy('periode');

        return view('katimker.laporan.review', compact('pegawai', 'targets', 'tahun_aktif', 'document', 'perilakus'));
    }

    // =========================================================================
    // 4. PROSES AKSI VERIFIKASI: SETUJU / KEMBALIKAN BERKAS LAPORAN (PATCH)
    // =========================================================================
    public function updateLaporanStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:disetujui,dikembalikan',
            'catatan_penilai' => 'nullable|string'
        ]);

        $laporan = LaporanKinerja::findOrFail($id);

        // Update status berkas laporan di database
        $laporan->update([
            'status' => $request->status,
            'catatan_penilai' => $request->catatan_penilai
        ]);

        $statusText = $request->status === 'disetujui' ? 'disetujui' : 'dikembalikan untuk revisi';

        return back()->with('success', 'Status laporan berhasil diperbarui menjadi ' . $statusText . '.');
    }
    // =========================================================================
    // 5. PROSES PENILAIAN EKSPEKTASI HASIL KERJA OLEH KATIMKER
    // =========================================================================
    public function storePenilaian(Request $request, $id)
    {
        // Validasi input dari form
        $request->validate([
            'rating_ekspektasi' => 'required|in:di_atas,sesuai,di_bawah',
            'catatan_penilai' => 'nullable|string'
        ]);

        $laporan = LaporanKinerja::findOrFail($id);

        // Simpan nilai ekspektasi dan catatan (sekaligus mengubah status menjadi dinilai/disetujui)
        $laporan->update([
            'rating_ekspektasi' => $request->rating_ekspektasi,
            'catatan_penilai' => $request->catatan_penilai,
            'status' => 'disetujui' // Otomatis disetujui jika sudah diberi nilai
        ]);

        return back()->with('success', 'Penilaian hasil kerja bawahan berhasil disimpan!');
    }
    public function formPerilaku($skp_id, $periode)
{
    $skp = \App\Models\SkpDocument::findOrFail($skp_id);

    abort_if($skp->penilai_id !== Auth::id(), 403);

    // Cek apakah sudah ada penilaian untuk periode ini
    $penilaian = \App\Models\PenilaianPerilaku::where('skp_document_id', $skp_id)
                    ->where('periode', $periode)
                    ->first();

    return view('katimker.perilaku.form', compact('skp', 'periode', 'penilaian'));
}

public function storePerilaku(Request $request)
{
    $request->validate([
        'skp_document_id' => 'required',
        'periode' => 'required',
        'berorientasi_pelayanan' => 'required|numeric|min:1|max:5',
        // ... validasi untuk 7 aspek lainnya ...
    ]);

    $skp = \App\Models\SkpDocument::findOrFail($request->skp_document_id);
    abort_if($skp->penilai_id !== Auth::id(), 403);

    // Kalkulasi Rata-rata sederhana
    $total = $request->berorientasi_pelayanan + $request->akuntabel + $request->kompeten +
             $request->harmonis + $request->loyal + $request->adaptif + $request->kolaboratif;
    $rataRata = $total / 7;

    \App\Models\PenilaianPerilaku::updateOrCreate(
        ['skp_document_id' => $request->skp_document_id, 'periode' => $request->periode],
        [
            'berorientasi_pelayanan' => $request->berorientasi_pelayanan,
            'akuntabel' => $request->akuntabel,
            'kompeten' => $request->kompeten,
            'harmonis' => $request->harmonis,
            'loyal' => $request->loyal,
            'adaptif' => $request->adaptif,
            'kolaboratif' => $request->kolaboratif,
            'rata_rata_perilaku' => $rataRata,
            // Nilai bobot bisa diset default atau hitung nanti
        ]
    );

    return redirect()->route('katimker.laporan.index')->with('success', 'Penilaian perilaku periode ' . $request->periode . ' berhasil disimpan.');
}
}
