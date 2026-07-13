<x-app-layout>
    <div class="max-w-6xl mx-auto py-8 sm:px-6 lg:px-8">

        <div class="bg-white p-6 rounded-lg shadow-sm border mb-6">
            <div class="mb-6 flex justify-between items-center border-b pb-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Matriks Penilaian Perilaku (BerAKHLAK)</h2>
                    <p class="text-sm text-gray-500">Tahun Periode: {{ $tahun_dipilih }}</p>
                </div>
                <a href="{{ route('pegawai.dashboard') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded text-sm hover:bg-gray-300">Kembali</a>
            </div>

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
                                $terbuka = \App\Models\PenilaianPerilaku::isPeriodeOpen($label, $tahun_dipilih);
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
