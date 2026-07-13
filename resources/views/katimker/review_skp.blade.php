<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-6">
                <div class="flex justify-between items-center border-b pb-4 mb-4">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Review Perencanaan SKP</h2>
                        <p class="text-sm text-gray-500">Periksa draf sasaran kinerja yang diajukan oleh bawahan Anda.</p>
                    </div>
                    <a href="/katimker/dashboard" class="bg-gray-500 text-white px-4 py-2 rounded shadow hover:bg-gray-600 transition text-sm">
                        Kembali ke Dasbor
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-700">
                    <div>
                        <p><strong>Nama Pegawai:</strong> {{ $skp->user->name }}</p>
                        <p><strong>Email:</strong> {{ $skp->user->email }}</p>
                    </div>
                    <div>
                        <p><strong>Tahun SKP:</strong> {{ $skp->tahun }}</p>
                        <p><strong>Status Saat Ini:</strong>
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                {{ ucfirst($skp->status) }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            @if ($errors->any())
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    <strong class="font-bold">Perhatian!</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>- {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden mb-6">
                <div class="bg-gray-50 px-6 py-4 border-b">
                    <h3 class="font-bold text-gray-700">Rincian Target & Penjabaran Kinerja</h3>
                </div>

                <div class="p-6 space-y-8">
                    @forelse($skp->targets as $index => $target)
                        <div class="border border-gray-200 p-4 rounded-lg bg-gray-50">
                            <h4 class="font-bold text-gray-800 text-base mb-3">
                                {{ $index + 1 }}. {{ $target->uraian_kegiatan }}
                            </h4>

                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                <div class="bg-white p-3 rounded border">
                                    <span class="text-xs font-bold uppercase text-blue-600">Target Utama (Tahunan)</span>
                                    <p class="text-lg font-semibold text-gray-800 mt-1">
                                        {{ $target->target_qty }} {{ $target->satuan_qty }}
                                    </p>
                                </div>

                                <div class="bg-white p-3 rounded border">
                                    <span class="text-xs font-bold uppercase text-indigo-600">Penjabaran Triwulanan</span>
                                    <div class="mt-1 text-xs space-y-1 text-gray-600">
                                        @foreach([1 => 'TW I', 2 => 'TW II', 3 => 'TW III', 4 => 'TW IV'] as $num => $label)
                                            @php $twReal = $target->realisasis->where('tipe_periode', 'triwulanan')->where('periode_ke', $num)->first(); @endphp
                                            <div><strong>{{ $label }}:</strong> {{ $twReal ? $twReal->realisasi_qty : '0' }}</div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="bg-white p-3 rounded border">
                                    <span class="text-xs font-bold uppercase text-green-600">Penjabaran Bulanan</span>
                                    <div class="mt-1 text-xs grid grid-cols-2 gap-x-2 gap-y-0.5 text-gray-600">
                                        @php
                                            $months = [1=>'Jan', 2=>'Feb', 3=>'Mar', 4=>'Apr', 5=>'Mei', 6=>'Jun', 7=>'Jul', 8=>'Agu', 9=>'Sep', 10=>'Okt', 11=>'Nov', 12=>'Des'];
                                        @endphp
                                        @foreach($months as $num => $label)
                                            @php $blnReal = $target->realisasis->where('tipe_periode', 'bulanan')->where('periode_ke', $num)->first(); @endphp
                                            <div><strong>{{ $label }}:</strong> {{ $blnReal ? $blnReal->realisasi_qty : '0' }}</div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">Tidak ada rincian kegiatan pada dokumen ini.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <h3 class="font-bold text-gray-800 mb-4">Form Keputusan Verifikasi</h3>

                <form action="{{ route('katimker.skp.status', $skp->id) }}" method="POST" id="approvalForm">
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status" id="statusInput" value="approved">

                    <div class="mb-4">
                        <label for="catatan_revisi" class="block text-sm font-medium text-gray-700 mb-2">
                            Catatan Perbaikan / Alasan Penolakan <span class="text-gray-400 text-xs">(Wajib diisi jika dokumen dikembalikan/ditolak)</span>
                        </label>
                        <textarea name="catatan_revisi" id="catatan_revisi" rows="4"
                                  class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Tuliskan catatan perbaikan secara spesifik di sini..."></textarea>
                    </div>

                    <div class="flex justify-end gap-4 border-t pt-4">
                        <button type="button" onclick="prosesKeputusan('rejected')"
                                class="bg-red-600 text-white font-bold py-2.5 px-6 rounded shadow hover:bg-red-700 transition text-sm">
                            Tolak & Minta Revisi
                        </button>

                        <button type="button" onclick="prosesKeputusan('approved')"
                                class="bg-green-600 text-white font-bold py-2.5 px-6 rounded shadow hover:bg-green-700 transition text-sm">
                            Setujui Rencana SKP
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
        function prosesKeputusan(status) {
            const statusInput = document.getElementById('statusInput');
            const catatanInput = document.getElementById('catatan_revisi');
            const form = document.getElementById('approvalForm');

            statusInput.value = status;

            if (status === 'rejected' && catatanInput.value.trim() === '') {
                alert('Silakan isi Catatan Perbaikan/Alasan Penolakan terlebih dahulu sebelum mengirimkan penolakan.');
                catatanInput.focus();
                return;
            }

            const konfirmasi = status === 'approved'
                ? 'Apakah Anda yakin ingin menyetujui rencana SKP tahunan pegawai ini?'
                : 'Apakah Anda yakin ingin menolak dan mengembalikan SKP ini untuk direvisi?';

            if (confirm(konfirmasi)) {
                form.submit();
            }
        }
    </script>
</x-app-layout>
