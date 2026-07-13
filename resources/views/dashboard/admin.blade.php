<x-app-layout>
    <div class="max-w-6xl mx-auto py-8 sm:px-6 lg:px-8">

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm font-semibold">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white p-6 rounded-lg shadow-sm border">
            <div class="mb-6 border-b pb-4">
                <h2 class="text-xl font-bold text-gray-800">Dashboard Admin SDM</h2>
                <p class="text-sm text-gray-500">Daftar pegawai di unit kerja Anda untuk tahun periode {{ $tahun_aktif }}.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600">Nama</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600">Jabatan</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600">Status SKP {{ $tahun_aktif }}</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($pegawais as $pegawai)
                            @php $skp = $pegawai->skpDocuments->first(); @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-800">{{ $pegawai->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $pegawai->profile->jabatan_sekarang ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    @if(!$skp)
                                        <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded-full font-bold text-xs">Belum Buat SKP</span>
                                    @elseif($skp->status === 'approved')
                                        <span class="bg-green-100 text-green-800 px-2 py-0.5 rounded-full font-bold text-xs">APPROVED</span>
                                    @elseif($skp->status === 'submitted')
                                        <span class="bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full font-bold text-xs">SUBMITTED</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-800 px-2 py-0.5 rounded-full font-bold text-xs">{{ strtoupper($skp->status) }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if($skp && $skp->status === 'approved')
                                        <a href="{{ route('admin.pegawai.show', $pegawai->id) }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-1.5 px-3 rounded shadow transition">
                                            🔍 Lihat & Cetak Matriks
                                        </a>
                                    @else
                                        <button disabled class="bg-gray-100 text-gray-400 text-xs font-bold py-1.5 px-3 rounded cursor-not-allowed" title="Matriks belum bisa dibuka karena SKP tahunan belum disetujui">
                                            Matriks Dikunci
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-400">Belum ada pegawai terdaftar di unit kerja Anda.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
