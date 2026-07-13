<x-app-layout>
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">

        <!-- HEADER KARTU PEJABAT PENILAI & PEGAWAI -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Kartu I. Pejabat Penilai -->
            <div class="bg-white border border-green-500 rounded-lg overflow-hidden shadow-sm">
                <div class="bg-green-600 text-white px-4 py-2 font-bold text-sm">
                    I. PEJABAT PENILAI
                </div>
                <div class="p-4 flex gap-4">
                    <div class="w-20 h-24 bg-gray-200 rounded flex items-center justify-center flex-shrink-0">
                        <svg class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                    </div>
                    <div class="text-sm space-y-2">
                        <p><span class="font-bold">Nama :</span> {{ $katimker->name ?? '-' }}</p>
                        <p><span class="font-bold">NIP :</span> {{ $katimker?->profile?->ni_pppk ?? '-' }}</p>
                        <p><span class="font-bold">Jabatan :</span> {{ $katimker?->profile?->jabatan_sekarang ?? '-' }}</p>
                        <p><span class="font-bold">Unit Kerja :</span> {{ $katimker?->balai?->nama_unit ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Kartu II. Pegawai Yang Dinilai -->
            <div class="bg-white border border-green-500 rounded-lg overflow-hidden shadow-sm">
                <div class="bg-green-600 text-white px-4 py-2 font-bold text-sm">
                    II. PEGAWAI NEGERI SIPIL YANG DINILAI
                </div>
                <div class="p-4 flex gap-4">
                    <div class="w-20 h-24 bg-gray-200 rounded flex items-center justify-center flex-shrink-0">
                        <svg class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                    </div>
                    <div class="text-sm space-y-2">
                        <p><span class="font-bold">Nama :</span> {{ auth()->user()->name }}</p>
                        <p><span class="font-bold">NIP :</span> {{ auth()->user()->profile?->ni_pppk ?? '-' }}</p>
                        <p><span class="font-bold">Jabatan :</span> {{ auth()->user()->profile?->jabatan_sekarang ?? '-' }}</p>
                        <p><span class="font-bold">Unit Kerja :</span> {{ auth()->user()->balai?->nama_unit ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB STEPPER -->
        <div class="flex mb-6 bg-white shadow-sm rounded-md overflow-hidden text-center text-sm font-bold">
            <div class="flex-1 bg-blue-500 text-white py-3 border-r border-blue-600">Step 1 <br> Rencana Hasil Kerja</div>
            <div class="flex-1 bg-gray-100 text-gray-400 py-3 border-r border-gray-200">Step 2 <br> Penjabaran RCK Pegawai</div>
            <div class="flex-1 bg-gray-100 text-gray-400 py-3">Step 3 <br> Lampiran Rencana SKP</div>
        </div>

        <!-- TABEL RENCANA HASIL KERJA -->
        <div class="bg-white border border-green-600 rounded-t-lg shadow-sm overflow-x-auto">
           <!-- Tombol Tambah Rencana (Hanya muncul jika yang login adalah pegawai) -->
        @if(in_array(auth()->user()->role, ['pegawai', 'pppk_paruh_waktu', 'pppk_penuh_waktu']))
        <div class="flex justify-end mb-3">
            <a href="{{ route('skp.target.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Rencana Hasil Kerja
            </a>
        </div>
        @endif

            <table class="min-w-full border-collapse border border-gray-300 text-sm">
                <thead>
                    <tr class="bg-blue-600 text-white text-center text-xs uppercase">
                        <th class="border border-gray-300 py-2 px-1 w-16">Aksi</th>
                        <th class="border border-gray-300 py-2 px-1 w-8">NO</th>
                        <th class="border border-gray-300 py-2 px-3">Rencana Kinerja Atasan Langsung</th>
                        <th class="border border-gray-300 py-2 px-3">Rencana Kinerja</th>
                        <th class="border border-gray-300 py-2 px-2 w-20">Aspek</th>
                        <th class="border border-gray-300 py-2 px-3">Indikator Kinerja Individu</th>
                        <th class="border border-gray-300 py-2 px-3 w-24">Target</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Header Kinerja Utama -->
                    <tr class="bg-gray-200">
                        <td colspan="7" class="border border-gray-300 py-2 px-4 font-bold text-xs uppercase">
                            A. KINERJA UTAMA
                        </td>
                    </tr>

                    <!-- LOOP DATA SKP DARI DATABASE -->
                    @forelse($skp_targets as $index => $skp)
                        <!-- Baris Pertama (Membawa rowspan 3 untuk Aksi, No, Kinerja Atasan, dan Rencana Kinerja) -->
                        <tr>
                            <td rowspan="3" class="border border-gray-300 text-center align-top py-2">
                                <button class="text-blue-600 hover:underline">Edit</button>
                            </td>
                            <td rowspan="3" class="border border-gray-300 text-center align-top py-2">{{ $index + 1 }}</td>
                            <td rowspan="3" class="border border-gray-300 py-2 px-3 align-top text-green-700 font-medium text-xs">
                                Penugasan Khusus Menteri <br>
                                <span class="text-gray-500 font-normal">{{ $katimker->name ?? '-' }} - {{ $katimker?->balai?->nama_unit ?? '-' }}</span>
                            </td>
                            <td rowspan="3" class="border border-gray-300 py-2 px-3 align-top">
                                {{ $skp->uraian_kegiatan }}
                            </td>

                            <!-- Aspek 1: Kuantitas -->
                            <td class="border border-gray-300 py-2 px-2 text-center bg-gray-50 text-xs">kuantitas</td>
                            <td class="border border-gray-300 py-2 px-3">Tingkat capaian kuantitas {{ strtolower($skp->uraian_kegiatan) }}</td>
                            <td class="border border-gray-300 py-2 px-3 text-center">{{ $skp->target_qty }} {{ $skp->satuan_qty }}</td>
                        </tr>

                        <!-- Baris Kedua: Kualitas (Sisa kolom mengikuti rowspan di atas) -->
                        <tr>
                            <td class="border border-gray-300 py-2 px-2 text-center bg-gray-50 text-xs">kualitas</td>
                            <td class="border border-gray-300 py-2 px-3">Persentase kesesuaian output kinerja dengan target kinerja</td>
                            <td class="border border-gray-300 py-2 px-3 text-center">{{ $skp->target_mutu ?? 100 }} %</td>
                        </tr>

                        <!-- Baris Ketiga: Waktu -->
                        <tr>
                            <td class="border border-gray-300 py-2 px-2 text-center bg-gray-50 text-xs">waktu</td>
                            <td class="border border-gray-300 py-2 px-3">Ketepatan waktu dalam pencapaian target kinerja</td>
                            <td class="border border-gray-300 py-2 px-3 text-center">{{ $skp->target_waktu }} {{ $skp->satuan_waktu }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="border border-gray-300 py-4 text-center text-gray-500">
                                Belum ada rencana kinerja utama yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse

                    <!-- Header Kinerja Tambahan -->
                    <tr class="bg-gray-200">
                        <td colspan="7" class="border border-gray-300 py-2 px-4 font-bold text-xs uppercase">
                            B. KINERJA TAMBAHAN
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
@if(in_array(auth()->user()->role, ['pegawai', 'pppk_paruh_waktu', 'pppk_penuh_waktu']))
        <div class="mt-6 flex justify-end">
            <a href="{{ route('skp.step2') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded shadow flex items-center gap-2 transition">
                Lanjut ke Step 2: Penjabaran RCK ➔
            </a>
        </div>
        @endif
    </div>
</x-app-layout>
