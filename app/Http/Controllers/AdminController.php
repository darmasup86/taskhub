<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SkpDocument;
use App\Models\SkpTarget;
use App\Models\PenilaianPerilaku;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function pegawaiDetail($id)
    {
        abort_if(Auth::user()->role !== 'admin_kepegawaian', 403);

        $pegawai = User::where('id', $id)
                        ->where('balai_pusat_id', Auth::user()->balai_pusat_id)
                        ->with(['profile', 'balai'])
                        ->firstOrFail();

        $tahun_aktif = session('skp_year', date('Y'));

        $document = SkpDocument::where('user_id', $pegawai->id)
                                ->where('tahun', $tahun_aktif)
                                ->where('status', 'approved')
                                ->first();

        if (!$document) {
            return redirect()->route('admin.dashboard')->with('error', 'Pegawai ini belum memiliki SKP yang disetujui untuk tahun ' . $tahun_aktif . '.');
        }

        $targets = SkpTarget::where('skp_document_id', $document->id)
                            ->with(['realisasis', 'laporanKinerja'])
                            ->get();

        $perilakus = PenilaianPerilaku::where('skp_document_id', $document->id)->get()->keyBy('periode');

        return view('admin.pegawai.show', compact('pegawai', 'document', 'targets', 'perilakus', 'tahun_aktif'));
    }
}
