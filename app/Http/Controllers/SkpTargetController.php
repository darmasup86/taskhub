<?php

namespace App\Http\Controllers;

use App\Models\SkpTarget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SkpTargetController extends Controller
{
    public function index()
{
    // 1. Cek session tahun, jika kosong jangan di-redirect, tapi beri tahun sekarang sebagai default
    if (!session()->has('skp_year')) {
        session(['skp_year' => date('Y')]); // Otomatis set ke tahun aktif sekarang (misal: 2026)
    }

    $activeYear = session('skp_year');
    $katimker = \App\Models\User::with(['profile', 'balai'])->find(auth()->user()->katimker_id);

    // 2. Cari Dokumen SKP tahun tersebut
    $document = \App\Models\SkpDocument::where('user_id', auth()->id())
                    ->where('tahun', $activeYear)
                    ->first();

    // LOGIKA KONDISIONAL UTAMA:
    if (!$document || $document->status !== 'approved') {
        return redirect()->route('skp.step1')->with('info', 'SKP Anda belum disetujui. Silakan isi atau perbaiki perencanaan di Step 1.');
    }

    // 3. Jika statusnya SUDAH APPROVED
    $skp_targets = \App\Models\SkpTarget::where('skp_document_id', $document->id)->get();

    return view('skp.index', compact('skp_targets', 'katimker', 'activeYear', 'document'));
}
    public function setYear($year)
    {
        // Simpan tahun yang dipilih ke dalam session browser
        session(['skp_year' => $year]);

        // Arahkan ke halaman tabel SKP
        return redirect()->route('skp.target.index');
    }
    public function storeStep2(Request $request)
{
    $request->validate([
        'realisasi' => 'array',
    ]);

    foreach ($request->realisasi as $tipe => $data_periode) {
        foreach ($data_periode as $periode_ke => $data_target) {
            foreach ($data_target as $target_id => $nilai) {

                // Tambahkan pengecekan ini:
                // Jika $nilai kosong (string kosong), jangan diproses.
                if ($nilai !== null && $nilai !== '') {
                    \App\Models\SkpRealisasi::updateOrCreate(
                        [
                            'skp_target_id' => $target_id,
                            'tipe_periode'  => $tipe,
                            'periode_ke'    => $periode_ke
                        ],
                        [
                            'realisasi_qty' => $nilai,
                        ]
                    );
                }
                // Opsional: Jika ingin menghapus data jika input dikosongkan kembali:
                else {
                    \App\Models\SkpRealisasi::where([
                        'skp_target_id' => $target_id,
                        'tipe_periode'  => $tipe,
                        'periode_ke'    => $periode_ke
                    ])->delete();
                }
            }
        }
    }

    return back()->with('success', 'Data capaian berhasil disimpan!');
}
    public function store(Request $request)
    {
        $request->validate([
            'skp_document_id' => 'required|exists:skp_documents,id',
            'uraian_kegiatan' => 'required|string',
            'target_qty'      => 'required|numeric',
            'satuan_qty'      => 'required|string',
            'target_waktu'    => 'required|numeric',
            'satuan_waktu'    => 'required|string',
        ]);

        SkpTarget::create([
            'skp_document_id' => $request->skp_document_id,
            'user_id'         => Auth::id(), // Pastikan model SkpTarget punya user_id
            'jenis_unsur'     => 'utama',
            'uraian_kegiatan' => $request->uraian_kegiatan,
            'target_qty'      => $request->target_qty,
            'satuan_qty'      => $request->satuan_qty,
            'target_waktu'    => $request->target_waktu,
            'satuan_waktu'    => $request->satuan_waktu,
        ]);

        return back()->with('success', 'Rencana kerja berhasil ditambahkan.');
    }
    public function create()
    {
        if (!session()->has('skp_year')) {
            return redirect()->route('pegawai.dashboard');
        }

        // Cari dokumen yang sedang aktif berdasarkan tahun di session
        $document = \App\Models\SkpDocument::where('user_id', auth()->id())
                                           ->where('tahun', session('skp_year'))
                                           ->first();

        // Buka form dan bawa data dokumennya
        return view('skp.create', compact('document'));
    }
    public function step1()
{
    // 1. Cek session tahun, jika kosong otomatis set ke tahun sekarang
    if (!session()->has('skp_year')) {
        session(['skp_year' => date('Y')]);
    }

    $activeYear = session('skp_year');
    $katimker = \App\Models\User::with(['profile', 'balai'])->find(auth()->user()->katimker_id);

    if (!$katimker) {
        return redirect()->route('pegawai.dashboard')->with('error', 'Anda belum memiliki Katimker (Pejabat Penilai) yang ditugaskan. Hubungi admin kepegawaian.');
    }

    // 2. Ambil atau buat Periode Penilaian untuk tahun aktif
    $periode = \App\Models\PeriodePenilaian::firstOrCreate(
        ['tahun' => $activeYear],
        ['status' => 'aktif', 'tgl_mulai' => $activeYear . '-01-01', 'tgl_selesai' => $activeYear . '-12-31']
    );

    // 3. Ambil atau buat dokumen SKP untuk tahun tersebut
    $document = \App\Models\SkpDocument::firstOrCreate(
        [
            'user_id' => auth()->id(),
            'tahun'   => $activeYear,
        ],
        [
            'status'     => 'draft', // Jika baru, otomatis jadi draft
            'pegawai_id' => auth()->id(),
            'penilai_id' => $katimker->id,
            'periode_id' => $periode->id,
        ]
    );

    // 4. Ambil Rencana Hasil Kerja (Target)
    $skp_targets = \App\Models\SkpTarget::where('skp_document_id', $document->id)->get();

    // 5. Tampilkan view step1 yang berisi tabel perencanaan awal
    return view('skp.step1', compact('skp_targets', 'katimker', 'activeYear', 'document'));
}
    public function step2()
    {
        // Pastikan session tahun aktif
        if (!session()->has('skp_year')) {
            return redirect()->route('pegawai.dashboard')->with('error', 'Silakan pilih tahun periode terlebih dahulu.');
        }

        $activeYear = session('skp_year');
        $katimker = \App\Models\User::with(['profile', 'balai'])->find(auth()->user()->katimker_id);

        // Ambil dokumen aktif
        $document = \App\Models\SkpDocument::where('user_id', auth()->id())
                                           ->where('tahun', $activeYear)
                                           ->first();

        // Ambil target SKP yang sudah diinput di Step 1
        $skp_targets = \App\Models\SkpTarget::where('skp_document_id', $document->id)->get();

        // Tampilkan ke halaman Step 2
        return view('skp.step2', compact('skp_targets', 'katimker', 'activeYear', 'document'));
    }
    public function step3()
    {
        if (!session()->has('skp_year')) {
            return redirect()->route('pegawai.dashboard');
        }

        $activeYear = session('skp_year');
        // Tidak perlu memanggil $skp_targets lagi karena isinya hanya informasi statis
        $document = \App\Models\SkpDocument::where('user_id', auth()->id())
                                           ->where('tahun', $activeYear)
                                           ->first();

        return view('skp.step3', compact('activeYear', 'document'));
    }

    public function submit(Request $request)
    {
        // Cari dokumen berdasarkan ID yang dikirim dari form Step 3
        $document = \App\Models\SkpDocument::findOrFail($request->document_id);

        // Ubah status menjadi submitted
        $document->update(['status' => 'submitted']);

        // Hapus session tahun agar bersih, lalu kembalikan ke dasbor utama
        session()->forget('skp_year');

        return redirect()->route('pegawai.dashboard')->with('success', 'SKP Tahun ' . $document->tahun . ' berhasil diajukan ke Atasan!');
    }
    public function show($id)
{
    // 1. Cari dokumen berdasarkan ID
    $document = \App\Models\SkpDocument::findOrFail($id);

    // 2. Ambil target/rencana kerja yang berelasi dengan dokumen tersebut
    $skp_targets = \App\Models\SkpTarget::where('skp_document_id', $document->id)->get();

    // 3. Ambil data atasan (Katimker) dan Tahun
    $katimker = \App\Models\User::with(['profile', 'balai'])->find(auth()->user()->katimker_id);
    $activeYear = $document->tahun;

    // 4. Arahkan ke file index.blade.php yang baru (halaman Read-Only)
    return view('skp.index', compact('document', 'skp_targets', 'katimker', 'activeYear'));
}
}
