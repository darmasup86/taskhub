<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SkpDocument;
use App\Models\SkpTarget;
use App\Models\LaporanKinerja;
use App\Models\PenilaianPerilaku;
use Illuminate\Support\Facades\Auth;

class LaporanKinerjaController extends Controller
{
    public function index()
    {
        $user_id = Auth::id();
        $tahun_aktif = session('skp_year', date('Y')); // Menyesuaikan dengan session Anda 'skp_year'

        $document = SkpDocument::where('user_id', $user_id)
                                ->where('tahun', $tahun_aktif)
                                ->first();

        if (!$document || $document->status !== 'approved') {
            return redirect()->route('pegawai.dashboard')
                             ->with('error', 'Akses ditolak. SKP Anda belum disetujui.');
        }

        // Ambil target RHK beserta data perencanaan bulanan (Step 2) dan data laporan yang sudah diupload
        $targets = SkpTarget::where('skp_document_id', $document->id)
                            ->with(['realisasis', 'laporans'])
                            ->get();

        return view('laporan.index', compact('targets', 'tahun_aktif'));
    }

    // Method index() TETAP SAMA seperti sebelumnya
    // ...

    // UPDATE method create()
    public function create(Request $request)
    {
        $request->validate([
            'target_id'     => 'required|exists:skp_targets,id',
            'jenis_laporan' => 'required|in:bulanan,triwulan,tahunan',
            'periode_label' => 'required|string'
        ]);

        $tahun_aktif = session('skp_year', date('Y'));
        $target = SkpTarget::findOrFail($request->target_id);

        $jenis_laporan = $request->jenis_laporan;
        $periode_label = $request->periode_label;

        return view('laporan.create', compact('target', 'tahun_aktif', 'jenis_laporan', 'periode_label'));
    }

    public function store(Request $request)
    {
        // 1. Validasi input disesuaikan dengan field di database
        $request->validate([
            'skp_target_id' => 'required|exists:skp_targets,id',
            'jenis_laporan' => 'required|in:bulanan,triwulan,tahunan',
            'periode_label' => 'required|string|max:255',
            'file_laporan'  => 'required|mimes:pdf|max:5120',
        ]);

        // 2. Proses Upload File PDF
        if ($request->hasFile('file_laporan')) {
            $file = $request->file('file_laporan');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('laporan_kinerja', $filename, 'public');

            // Ambil tahun dari session untuk disimpan ke tabel
            $tahun_aktif = session('skp_year', date('Y'));

            // 3. Simpan data ke Database
            LaporanKinerja::create([
                'user_id'       => Auth::id(),
                'skp_target_id' => $request->skp_target_id,
                'jenis_laporan' => $request->jenis_laporan,
                'periode_label' => $request->periode_label,
                'tahun'         => $tahun_aktif,
                'file_path'     => $path,
                'status'        => 'pending',
            ]);

            return redirect()->route('pegawai.dashboard')->with('success', 'Laporan Kinerja berhasil diunggah dan menunggu verifikasi Katimker.');
        }

        return back()->with('error', 'Gagal mengunggah file. Silakan coba lagi.');
    }

    public function matriksPerilaku()
    {
        $tahun_dipilih = session('selected_year', date('Y'));

        $document = SkpDocument::where('user_id', Auth::id())
                                ->where('tahun', $tahun_dipilih)
                                ->first();

        if (!$document || $document->status !== 'approved') {
            return redirect()->route('pegawai.dashboard')->with('error', 'Matriks perilaku belum tersedia karena SKP belum disetujui.');
        }

        $perilakus = PenilaianPerilaku::where('skp_document_id', $document->id)->get()->keyBy('periode');

        return view('perilaku.index', compact('document', 'perilakus', 'tahun_dipilih'));
    }
}
