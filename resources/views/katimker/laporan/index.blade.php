<x-app-layout>
    <div class="max-w-7xl mx-auto py-8 sm:px-6 lg:px-8">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Monitoring Kinerja Bawahan</h2>
            <p class="text-sm text-gray-500">Daftar pegawai PPPK Paruh Waktu yang berada di bawah tim kerja Anda untuk periode tahun {{ $tahun_aktif }}.</p>
        </div>

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm font-semibold">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($bawahans as $bawahan)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex flex-col justify-between hover:shadow-md transition">

                    <div class="flex items-start gap-4 mb-4">
                        <div class="w-14 h-14 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center font-bold text-xl uppercase shadow-inner">
                            {{ substr($bawahan->name, 0, 2) }}
                        </div>

                        <div class="flex-1 min-w-0">
                            <h3 class="text-base font-bold text-gray-800 truncate" title="{{ $bawahan->name }}">
                                {{ $bawahan->name }}
                            </h3>
                            <p class="text-xs text-gray-500 font-medium">NIP/NIPPPK. {{ $bawahan->nip ?? '-' }}</p>
                            <p class="text-xs text-gray-600 mt-1 font-semibold bg-gray-100 inline-block px-2 py-0.5 rounded">
                                {{ $bawahan->jabatan ?? 'PPPK Paruh Waktu' }}
                            </p>
                        </div>
                    </div>

                    <div class="border-t border-b border-gray-100 py-3 my-2 text-xs text-gray-600 space-y-1.5">
                        <div class="flex justify-between">
                            <span class="text-gray-400">Unit Kerja:</span>
                            <span class="font-medium text-gray-700 truncate max-w-[180px]">{{ $bawahan->unit_kerja ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400">Status SKP:</span>
                            @php
                                // Mengambil data dokumen SKP tahun aktif bawahan
                                $skp = $bawahan->skpDocuments->where('tahun', $tahun_aktif)->first();
                            @endphp

                            @if(!$skp)
                                <span class="text-red-600 font-bold">Belum Buat</span>
                            @elseif($skp->status === 'approved')
                                <span class="bg-green-100 text-green-800 px-2 py-0.5 rounded-full font-bold text-[10px]">APPROVED</span>
                            @elseif($skp->status === 'submitted')
                                <span class="bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full font-bold text-[10px]">SUBMITTED</span>
                            @else
                                <span class="bg-gray-100 text-gray-800 px-2 py-0.5 rounded-full font-bold text-[10px]">DRAFT</span>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4">
                        @if($skp && $skp->status === 'approved')
                            <a href="{{ route('katimker.laporan.review', $bawahan->id) }}"
                               class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2 px-4 rounded-lg shadow-sm transition">
                                🔍 Periksa Matriks Laporan
                            </a>
                        @else
                            <button disabled
                                    class="block w-full text-center bg-gray-100 text-gray-400 text-xs font-bold py-2 px-4 rounded-lg cursor-not-allowed"
                                    title="Matriks belum bisa dibuka karena SKP tahunan belum disetujui">
                                Matriks Dikunci
                            </button>
                        @endif
                    </div>

                </div>
            @empty
                <div class="col-span-full bg-gray-50 border rounded-xl p-8 text-center text-gray-500">
                    <p class="text-sm font-medium">Anda belum memiliki bawahan PPPK Paruh Waktu yang terdaftar.</p>
                </div>
            @endforelse
        </div>

    </div>
</x-app-layout>
