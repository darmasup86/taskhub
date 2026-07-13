<x-app-layout>
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-white p-6 rounded-lg shadow-sm border mb-6 gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Siklus Penilaian Kinerja PPPK</h2>
                <p class="text-sm text-gray-500">Saat ini Anda melihat data kinerja tahun: <span class="font-bold text-blue-600 text-base">{{ $tahun_dipilih }}</span></p>
            </div>

            <form action="{{ route('year.switch') }}" method="POST" class="flex items-center gap-2">
                @csrf
                <label for="tahun" class="text-sm font-medium text-gray-700">Pilih Tahun Kinerja:</label>
                <select name="tahun" id="tahun" onchange="this.form.submit()" class="border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                    @foreach($list_tahun as $th)
                        <option value="{{ $th }}" {{ $th == $tahun_dipilih ? 'selected' : '' }}>{{ $th }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">

            <div class="bg-white p-5 rounded-lg shadow-sm border flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase">Menu Perencanaan</span>
                    <h3 class="font-bold text-lg text-gray-800 mt-1">Rencana SKP {{ $tahun_dipilih }}</h3>
                    <p class="text-xs text-gray-500 mt-1">
                        Status:
                        @if($skp_aktif)
                            <span class="font-semibold text-blue-600">{{ ucfirst($skp_aktif->status) }}</span>
                        @else
                            <span class="font-semibold text-red-500">Belum Dibuat</span>
                        @endif
                    </p>
                </div>
                <div class="mt-4">
    @if($skp_aktif && in_array($skp_aktif->status, ['approved', 'disetujui']))
        <a href="{{ route('skp.show', $skp_aktif->id) }}" class="inline-block bg-green-600 text-white text-xs font-bold px-4 py-2 rounded shadow hover:bg-green-700 w-full text-center">
            📄 Lihat & Cetak SKP (Disetujui)
        </a>
    @elseif($skp_aktif && $skp_aktif->status === 'pending')
        <div class="bg-gray-100 border text-gray-600 text-xs font-bold px-4 py-2 rounded w-full text-center cursor-not-allowed">
            ⏳ SKP Sedang Diverifikasi Katimker (Terkunci)
        </div>
    @elseif($skp_aktif && in_array($skp_aktif->status, ['ditolak', 'revisi', 'draft']))
        <div class="mb-2">
            @if($skp_aktif->status === 'ditolak')
                <p class="text-xs text-red-600 font-semibold mb-1">⚠️ SKP Ditolak Katimker: "{{ $skp_aktif->catatan_revisi }}"</p>
            @endif
        </div>
        <a href="{{ route('skp.step1') }}" class="inline-block bg-yellow-500 text-white text-xs font-bold px-4 py-2 rounded shadow hover:bg-yellow-600 w-full text-center">
            ✏️ Perbaiki / Lanjutkan Isi SKP
        </a>
    @else
        <a href="{{ route('skp.step1') }}" class="inline-block bg-blue-600 text-white text-xs font-bold px-4 py-2 rounded shadow hover:bg-blue-700 w-full text-center">
            ➕ Mulai Buat Rencana SKP Baru
        </a>
    @endif
</div>

            </div>

            <div class="bg-white p-5 rounded-lg shadow-sm border flex flex-col justify-between md:col-span-3">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase">Menu Eksekusi</span>
                    <h3 class="font-bold text-lg text-gray-800 mt-1">Upload & Riwayat Laporan Realisasi Kinerja</h3>

                    @if($skp_aktif && $skp_aktif->status === 'approved')
                        <p class="text-sm text-green-600 mt-1">Akses Terbuka. Silakan unggah laporan bulanan atau triwulanan Anda untuk tahun {{ $tahun_dipilih }}.</p>
                    @else
                        <p class="text-sm text-red-500 mt-1 flex items-center gap-1">
                            ⚠️ Akses Terkunci. Menu upload laporan belum tersedia karena draf SKP tahun {{ $tahun_dipilih }} belum disetujui (Approved) oleh Katimker.
                        </p>
                    @endif
                </div>

                <div class="mt-6 flex justify-end gap-2">
                    @if($skp_aktif && $skp_aktif->status === 'approved')
                        <a href="{{ route('perilaku.index') }}" class="bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold py-2.5 px-5 rounded shadow transition">
                            📊 Matriks Penilaian Perilaku
                        </a>
                        <a href="{{ route('laporan.index') }}" class="bg-green-600 hover:bg-green-700 text-white text-xs font-bold py-2.5 px-5 rounded shadow transition">
                            + Unggah Laporan Kinerja Baru
                        </a>
                    @else
                        <button disabled class="bg-gray-300 text-gray-500 text-xs font-bold py-2.5 px-5 rounded cursor-not-allowed">
                            🔒 Upload Laporan Terkunci
                        </button>
                    @endif
                </div>
            </div>
        </div>

        @if($skp_aktif && $skp_aktif->status === 'approved')
            <div class="bg-white shadow-sm border rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b bg-gray-50">
                    <h3 class="font-bold text-gray-700">Daftar Dokumen Laporan Kinerja - Tahun {{ $tahun_dipilih }}</h3>
                </div>

                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">Periode</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">Status Verifikasi</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($laporans as $report)
                            <tr>
                                <td class="px-6 py-4 font-medium text-gray-800">{{ $report->periode_label }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-0.5 rounded text-xs {{ $report->status == 'disetujui' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ ucfirst($report->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="#" class="text-blue-600 hover:underline">Lihat PDF</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-gray-400">Belum ada laporan diunggah untuk tahun {{ $tahun_dipilih }}.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif

    </div>
</x-app-layout>
