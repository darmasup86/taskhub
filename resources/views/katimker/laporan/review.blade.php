<x-app-layout>
    <div class="max-w-full mx-auto py-8 sm:px-6 lg:px-8">

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white p-6 rounded-lg shadow-sm border overflow-hidden">
            <div class="mb-6 flex justify-between items-center border-b pb-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Verifikasi Matriks Kinerja Bawahan</h2>
                    <p class="text-sm text-gray-500">Nama Pegawai: <strong class="text-gray-700">{{ $pegawai->name }}</strong> | Tahun Periode: {{ $tahun_aktif }}</p>
                </div>
                <a href="{{ route('katimker.laporan.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded text-sm hover:bg-gray-300">Kembali</a>
            </div>

            @php
                // Definisikan pemetaan data periode sama seperti di dasbor pegawai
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
                        @foreach($targets as $index => $target)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-3 text-center border border-gray-300 font-medium text-gray-600">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 border border-gray-300 text-gray-800 font-medium whitespace-normal">{{ $target->uraian_kegiatan }}</td>

                                {{-- Loop Gabungan untuk Memeriksa Tiga Tipe Periode --}}
                                @foreach([['bulanan', $bulanan], ['triwulan', $triwulanan], ['tahunan', $tahunan]] as $grup)
                                    @foreach($grup[1] as $kode => $label)
                                        @php
                                            $isPlanned = $target->realisasis->where('tipe_periode', $grup[0])->where('periode_ke', $kode)->first();
                                            // Menggunakan penamaan relasi 'laporanKinerja' sesuai dengan model SkpTarget.php Anda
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
                                                        {{-- STATUS PENDING: TOMBOL PERIKSA BAGI KATIMKER --}}
                                                        <button type="button" onclick="openModal('{{ $laporan->id }}', '{{ asset('storage/' . $laporan->file_path) }}', '{{ $label }}', '{{ addslashes($target->uraian_kegiatan) }}')"
                                                                class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-1 px-1.5 rounded shadow text-[10px] whitespace-nowrap animate-pulse">
                                                            Periksa
                                                        </button>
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
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border mt-6">
            <div class="mb-4">
                <h3 class="text-lg font-bold text-gray-800">Penilaian Perilaku (BerAKHLAK)</h3>
                <p class="text-sm text-gray-500">Penilaian dibuka otomatis sesuai jadwal: Triwulan 1 (Maret), Triwulan 2 (Juni), Triwulan 3 (September), Triwulan 4 & Tahunan (Desember).</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                @foreach(\App\Models\PenilaianPerilaku::periodeMap() as $label => $bulanBuka)
                    @php
                        $penilaian = $perilakus->get($label);
                        $terbuka = \App\Models\PenilaianPerilaku::isPeriodeOpen($label, $tahun_aktif);
                    @endphp
                    <div class="border rounded-lg p-3 text-center">
                        <p class="text-xs font-bold text-gray-600 mb-2 uppercase">{{ $label }}</p>
                        @if(!$terbuka)
                            <button disabled class="w-full bg-gray-100 text-gray-400 text-xs font-bold py-2 px-2 rounded cursor-not-allowed">
                                🔒 Terkunci
                            </button>
                        @elseif($penilaian)
                            <a href="{{ route('katimker.perilaku.form', [$document->id, $label]) }}" class="block w-full bg-green-100 text-green-800 text-xs font-bold py-2 px-2 rounded hover:bg-green-200 transition">
                                ✏️ Rata-rata: {{ $penilaian->rata_rata_perilaku }}
                            </a>
                        @else
                            <a href="{{ route('katimker.perilaku.form', [$document->id, $label]) }}" class="block w-full bg-blue-600 text-white text-xs font-bold py-2 px-2 rounded hover:bg-blue-700 transition">
                                📝 Isi Penilaian
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div id="verifikasiModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-[650px] shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center border-b pb-3 mb-4">
                <h3 class="text-lg font-bold text-gray-800">Evaluasi & Penilaian Laporan</h3>
                <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
            </div>

            <div class="mb-4 bg-slate-50 p-3 rounded border text-sm">
                <p class="mb-1 text-xs text-gray-500 uppercase font-bold tracking-wider">Rencana Hasil Kerja:</p>
                <p id="modalRhk" class="font-semibold text-gray-800 mb-3"></p>
                <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Periode: <span id="modalPeriode" class="text-blue-700 font-bold"></span></p>
            </div>

            <div class="mb-4">
                <a id="modalFileLink" href="#" target="_blank" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-bold underline text-sm bg-blue-50 px-3 py-2 rounded border border-blue-200 w-full justify-center">
                    📁 Klik di sini untuk melihat Dokumen PDF Laporan
                </a>
            </div>

            <form id="modalForm" method="POST">
                @csrf
                @method('PATCH')

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Penilaian Hasil Kerja <span class="text-xs text-gray-500 font-normal">(Isi jika laporan disetujui)</span>
                    </label>
                    <select name="rating_ekspektasi" class="w-full border-gray-300 rounded-md shadow-sm sm:text-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih Rating Ekspektasi --</option>
                        <option value="di_atas">Di Atas Ekspektasi</option>
                        <option value="sesuai">Sesuai Ekspektasi</option>
                        <option value="di_bawah">Di Bawah Ekspektasi</option>
                    </select>
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catatan / Umpan Balik</label>
                    <textarea name="catatan_penilai" rows="3" placeholder="Berikan catatan positif, atau alasan/instruksi jika laporan dikembalikan..." class="w-full border-gray-300 rounded-md shadow-sm sm:text-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>

                <div class="flex justify-between border-t pt-4 mt-2">
                    <div>
                        <button type="submit" id="btnKembalikan" name="status" value="dikembalikan" class="bg-red-50 text-red-700 border border-red-200 px-4 py-2 rounded text-sm font-bold hover:bg-red-100 transition">
                            ❌ Kembalikan Laporan
                        </button>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" onclick="closeModal()" class="bg-gray-200 text-gray-700 px-4 py-2 rounded text-sm hover:bg-gray-300 transition">Batal</button>

                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm font-bold hover:bg-blue-700 transition shadow-sm">
                            ✔ Setujui & Simpan Nilai
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(id, filePath, periode, rhk) {
            document.getElementById('modalRhk').innerText = rhk;
            document.getElementById('modalPeriode').innerText = periode;
            document.getElementById('modalFileLink').href = filePath;

            // 1. Aksi Default Form (Untuk tombol "Setujui & Simpan Nilai")
            document.getElementById('modalForm').action = "/katimker/laporan/" + id + "/penilaian";

            // 2. Aksi Khusus Tombol Tolak (Menimpa aksi default agar mengarah ke route penolakan)
            document.getElementById('btnKembalikan').formAction = "/katimker/laporan-bawahan/" + id + "/status";

            document.getElementById('verifikasiModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('verifikasiModal').classList.add('hidden');
        }
    </script>
</x-app-layout>
