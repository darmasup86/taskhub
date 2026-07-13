<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SkpDocument;
use App\Models\LaporanKinerja;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
class DashboardController extends Controller
{
    public function switchYear(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer'
        ]);

        // Simpan tahun yang dipilih ke dalam session
        session(['selected_year' => $request->tahun]);

        return back()->with('success', 'Tahun kinerja berhasil diubah ke ' . $request->tahun);
    }
    public function superAdmin() { return view('dashboard.superadmin'); }

    public function admin()
    {
        abort_if(Auth::user()->role !== 'admin_kepegawaian', 403);

        $tahun_aktif = session('skp_year', date('Y'));

        $pegawais = User::where('balai_pusat_id', Auth::user()->balai_pusat_id)
                         ->where('id', '!=', Auth::id())
                         ->with(['profile', 'skpDocuments' => fn($q) => $q->where('tahun', $tahun_aktif)])
                         ->get();

        return view('dashboard.admin', compact('pegawais', 'tahun_aktif'));
    }
   // app/Http/Controllers/DashboardController.php

// app/Http/Controllers/DashboardController.php

public function katimker()
{
    // 1. Ambil ID bawahan
    $bawahanIds = \App\Models\User::where('katimker_id', auth()->id())->pluck('id');

    // 2. AMBIL PERENCANAAN (SKP) yang statusnya 'submitted'
    // Kita targetkan skp_documents (SKP Tahunan) bukan laporan_kinerja
    $pengajuan_skp = \App\Models\SkpDocument::whereIn('user_id', $bawahanIds)
                        ->where('status', 'submitted') // Hanya yang perlu disetujui
                        ->with('user')
                        ->get();

    return view('dashboard.katimker', compact('pengajuan_skp'));
}
   public function pegawai()
    {
        $user_id = auth()->id();

        // 1. Ambil tahun dari session, jika belum ada set default ke tahun berjalan saat ini
        $tahun_dipilih = session('selected_year', date('Y'));

        // 2. Filter SKP Aktif sesuai user login dan tahun pilihan
        $skp_aktif = SkpDocument::where('user_id', $user_id)
                        ->where('tahun', $tahun_dipilih)
                        ->first();

        // 3. Filter Laporan Kinerja milik pegawai di tahun tersebut
        // Catatan: Jika tabel laporan_kinerja terhubung dengan skp_document_id, gunakan ID tersebut
        $laporans = [];
        if ($skp_aktif) {
            // Ambil seluruh ID target/rencana kerja yang ada di SKP tahun ini
            $target_ids = $skp_aktif->targets()->pluck('id');

            // Tarik data laporan yang berelasi dengan target-target tersebut
            $laporans = LaporanKinerja::where('user_id', $user_id)
                            ->whereIn('skp_target_id', $target_ids) // Relasi yang benar sesuai rencana Anda
                            ->latest()
                            ->get();
        }

        // 4. Sediakan daftar pilihan tahun untuk dropdown (contoh: 3 tahun terakhir hingga tahun depan)
        $list_tahun = range(date('Y') - 2, date('Y') + 1);

        return view('dashboard.pegawai', compact('skp_aktif', 'laporans', 'tahun_dipilih', 'list_tahun'));
    }
}

