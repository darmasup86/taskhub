<x-app-layout>
    <div class="max-w-3xl mx-auto py-8 sm:px-6 lg:px-8">

        <div class="bg-white p-6 rounded-lg shadow-sm border mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-1">Penilaian Perilaku (BerAKHLAK)</h2>
            <p class="text-sm text-gray-500 mb-6">
                Pegawai: <strong class="text-gray-700">{{ $skp->user->name ?? '-' }}</strong> |
                Periode: <strong class="text-gray-700">{{ $periode }}</strong> |
                Tahun: <strong class="text-gray-700">{{ $skp->tahun }}</strong>
            </p>

            @if ($errors->any())
                <div class="bg-red-50 text-red-700 p-4 rounded mb-4 text-sm">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('katimker.perilaku.store') }}" method="POST">
                @csrf

                <input type="hidden" name="skp_document_id" value="{{ $skp->id }}">
                <input type="hidden" name="periode" value="{{ $periode }}">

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

                <div class="mb-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($aspek as $field => $label)
                        <div>
                            <label for="{{ $field }}" class="block text-sm font-medium text-gray-700 mb-1">{{ $label }} <span class="text-red-500">*</span></label>
                            <select name="{{ $field }}" id="{{ $field }}" required class="w-full border-gray-300 rounded-md shadow-sm sm:text-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">-- Pilih Nilai --</option>
                                @for ($n = 1; $n <= 5; $n++)
                                    <option value="{{ $n }}" {{ (old($field, $penilaian->{$field} ?? null) == $n) ? 'selected' : '' }}>{{ $n }}</option>
                                @endfor
                            </select>
                        </div>
                    @endforeach
                </div>

                <p class="text-xs text-gray-400 mb-6">Skala 1 (kurang) - 5 (sangat baik).</p>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('katimker.laporan.review', $skp->user_id) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded shadow text-sm transition">
                        Batal
                    </a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow text-sm transition">
                        Simpan Penilaian
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
