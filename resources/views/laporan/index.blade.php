<x-app-layout>
    <div class="max-w-full mx-auto py-8 sm:px-6 lg:px-8">

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white p-6 rounded-lg shadow-sm border overflow-hidden">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-800">Matriks Pelaporan Kinerja - Tahun {{ $tahun_aktif }}</h2>
                <p class="text-sm text-gray-500">Klik "Upload" pada periode yang telah Anda rencanakan di Step 2.</p>
            </div>

            @php
                // Mapping Data Periode
                $bulanan = [
                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                ];
                $triwulanan = [
                    1 => 'Triwulan 1', 2 => 'Triwulan 2', 3 => 'Triwulan 3', 4 => 'Triwulan 4'
                ];
                $tahunan = [ 1 => 'Tahunan' ];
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
                            @foreach($bulanan as $nama)
                                <th class="px-2 py-2 text-center font-semibold text-gray-600 border border-gray-300 w-16 bg-blue-50/50">{{ substr($nama, 0, 3) }}</th>
                            @endforeach
                            @foreach($triwulanan as $nama)
                                <th class="px-2 py-2 text-center font-semibold text-gray-600 border border-gray-300 w-20 bg-green-50/50">{{ str_replace('Triwulan ', 'TW', $nama) }}</th>
                            @endforeach
                            <th class="px-2 py-2 text-center font-semibold text-gray-600 border border-gray-300 w-20 bg-purple-50/50">Thn</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($targets as $index => $target)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-3 text-center border border-gray-300 font-medium text-gray-600">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 border border-gray-300 text-gray-800 font-medium whitespace-normal">{{ $target->uraian_kegiatan }}</td>

                                {{-- 1. LOOPING BULANAN --}}
                                @foreach($bulanan as $kode => $nama_label)
                                    @include('laporan.partials.cell', ['tipe' => 'bulanan', 'kode' => $kode, 'label' => $nama_label])
                                @endforeach

                                {{-- 2. LOOPING TRIWULAN --}}
                                @foreach($triwulanan as $kode => $nama_label)
                                    @include('laporan.partials.cell', ['tipe' => 'triwulan', 'kode' => $kode, 'label' => $nama_label])
                                @endforeach

                                {{-- 3. LOOPING TAHUNAN --}}
                                @foreach($tahunan as $kode => $nama_label)
                                    @include('laporan.partials.cell', ['tipe' => 'tahunan', 'kode' => $kode, 'label' => $nama_label])
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
