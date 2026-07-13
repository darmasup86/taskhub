<x-app-layout>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>

    <div class="max-w-7xl mx-auto py-8 sm:px-6 lg:px-8">

        <div class="flex justify-between items-center mb-6 no-print">
            <a href="{{ route('admin.dashboard') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded text-sm hover:bg-gray-300">← Kembali</a>
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2 px-4 rounded shadow flex items-center gap-1 transition">
                🖨️ Cetak / Simpan PDF
            </button>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-1">Matriks Kinerja & Perilaku Pegawai</h2>
            <p class="text-sm text-gray-500">
                Nama: <strong class="text-gray-700">{{ $pegawai->name }}</strong> |
                NI PPK: <strong class="text-gray-700">{{ $pegawai->profile->ni_pppk ?? '-' }}</strong> |
                Jabatan: <strong class="text-gray-700">{{ $pegawai->profile->jabatan_sekarang ?? '-' }}</strong> |
                Unit Kerja: <strong class="text-gray-700">{{ $pegawai->balai->nama_unit ?? '-' }}</strong> |
                Tahun: <strong class="text-gray-700">{{ $tahun_aktif }}</strong>
            </p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Matriks Laporan Kinerja</h3>

            @php
                $bulanan = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
                $triwulanan = [1 => 'Triwulan 1', 2 => 'Triwulan 2', 3 => 'Triwulan 3', 4 => 'Triwulan 4'];
                $tahunan = [1 => 'Tahunan'];
            @endphp

            <div class="overflow-x-auto">
                <table class="min-w-max divide-y divide-gray-300 border text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th rowspan="2" class="px-3 py-3 text-center font-bold text-gray-700 border border-gray-300 w-12">No</th>
                            <th rowspan="2" class="px-4 py-3 text-left font-bold text-gray-700 border border-gray-300 min-w-[250px] max-w-sm">Rencana Hasil Kerja (RHK Utama)</th>
                            <th colspan="12" class="px-2 py-2 text-center font-bold text-blue-800 bg-blue-50 border border-gray-300">Target Bulanan</th>
                            <th colspan="4" class="px-2 py-2 text-center font-bold text-green-800 bg-green-50 border border-gray-300">Target Triwulan</th>
                            <th colspan="1" class="px-2 py-2 text-center font-bold text-purple-800 bg-purple-50 border border-gray-300">Target Tahunan</th>
                        </tr>
                        <tr>
                            @foreach($bulanan as $nama) <th class="px-2 py-2 text-center font-semibold text-gray-600 border border-gray-300 w-16 bg-blue-50/50">{{ substr($nama, 0, 3) }}</th> @endforeach
                            @foreach($triwulanan as $nama) <th class="px-2 py-2 text-center font-semibold text-gray-600 border border-gray-300 w-20 bg-green-50/50">{{ str_replace('Triwulan ', 'TW', $nama) }}</th> @endforeach
                            <th class="px-2 py-2 text-center font-semibold text-gray-600 border border-gray-300 w-20 bg-purple-50/50">Thn</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($targets as $index => $target)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-3 text-center border border-gray-300 font-medium text-gray-600">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 border border-gray-300 text-gray-800 font-medium whitespace-normal">{{ $target->uraian_kegiatan }}</td>

                                @foreach([['bulanan', $bulanan], ['triwulan', $triwulanan], ['tahunan', $tahunan]] as $grup)
                                    @foreach($grup[1] as $kode => $label)
                                        @php
                                            $isPlanned = $target->realisasis->where('tipe_periode', $grup[0])->where('periode_ke', $kode)->first();
                                            $laporan = $target->laporanKinerja->where('jenis_laporan', $grup[0])->where('periode_label', $label)->first();
                                        @endphp
                                        <td class="px-1 py-3 text-center border border-gray-300 text-xs align-middle">
                                            @if($isPlanned)
                                                @if($laporan)
                                                    @if($laporan->status === 'disetujui')
                                                        <span class="block bg-green-100 text-green-800 px-1 py-1 rounded font-bold text-[10px] whitespace-nowrap" title="Disetujui">✅ OK</span>
                                                    @elseif($laporan->status === 'dikembalikan')
                                                        <span class="block bg-red-100 text-red-800 px-1 py-1 rounded font-semibold text-[10px] whitespace-nowrap" title="Dikembalikan">↩️ Rvs</span>
                                                    @else
                                                        <span class="block bg-amber-100 text-amber-800 px-1 py-1 rounded font-medium text-[10px] whitespace-nowrap" title="Menunggu Verifikasi">⏳ Pnd</span>
                                                    @endif
                                                @else
                                                    <span class="text-gray-400 text-[10px] whitespace-nowrap">Blm Upload</span>
                                                @endif
                                            @else
                                                <span class="text-gray-200 font-bold">-</span>
                                            @endif
                                        </td>
                                    @endforeach
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="18" class="px-4 py-8 text-center text-gray-400">Belum ada rencana kinerja.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Matriks Penilaian Perilaku (BerAKHLAK)</h3>

            @php
                $aspek = [
                    'berorientasi_pelayanan' => 'Berorientasi Pelayanan',
                    'akuntabel'              => 'Akuntabel',
                    'kompeten'               => 'Kompeten',
                    'harmonis'               => 'Harmonis',
                    'loyal'                  => 'Loyal',
                    'adaptif'                => 'Adaptif',
                    'kolaboratif'            => 'Kolaboratif',
                ];
            @endphp

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-300 border text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-3 py-3 text-left font-bold text-gray-700 border border-gray-300">Periode</th>
                            @foreach($aspek as $label)
                                <th class="px-2 py-3 text-center font-bold text-gray-700 border border-gray-300">{{ $label }}</th>
                            @endforeach
                            <th class="px-2 py-3 text-center font-bold text-gray-700 border border-gray-300 bg-blue-50">Rata-rata</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach(\App\Models\PenilaianPerilaku::periodeMap() as $label => $bulanBuka)
                            @php
                                $penilaian = $perilakus->get($label);
                                $terbuka = \App\Models\PenilaianPerilaku::isPeriodeOpen($label, $tahun_aktif);
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-3 border border-gray-300 font-medium text-gray-800">{{ $label }}</td>
                                @if(!$terbuka)
                                    <td colspan="{{ count($aspek) + 1 }}" class="px-3 py-3 border border-gray-300 text-center text-gray-400 text-xs">
                                        🔒 Belum Dibuka
                                    </td>
                                @elseif(!$penilaian)
                                    <td colspan="{{ count($aspek) + 1 }}" class="px-3 py-3 border border-gray-300 text-center text-amber-600 text-xs font-semibold">
                                        ⏳ Belum Dinilai Katimker
                                    </td>
                                @else
                                    @foreach(array_keys($aspek) as $field)
                                        <td class="px-2 py-3 border border-gray-300 text-center">{{ $penilaian->{$field} ?? '-' }}</td>
                                    @endforeach
                                    <td class="px-2 py-3 border border-gray-300 text-center font-bold bg-blue-50">{{ $penilaian->rata_rata_perilaku ?? '-' }}</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
