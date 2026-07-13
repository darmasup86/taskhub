<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="text-xl font-bold mb-6">Verifikasi Laporan Bawahan</h2>

            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left">Pegawai</th>
                            <th class="px-6 py-3 text-left">Tahun SKP</th>
                            <th class="px-6 py-3 text-left">Status</th>
                            <th class="px-6 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($pengajuan_skp as $skp)
                        <tr>
                            <td class="px-6 py-4 align-middle">{{ $skp->user->name }}</td>
                            <td class="px-6 py-4 align-middle">{{ $skp->tahun }}</td>
                            <td class="px-6 py-4 align-middle">
                                @if($skp->status === 'pending')
                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-semibold">Perlu Persetujuan</span>
                                @elseif($skp->status === 'approved' || $skp->status === 'disetujui')
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-semibold">Disetujui</span>
                                @elseif($skp->status === 'ditolak')
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-semibold">Ditolak (Butuh Revisi)</span>
                                @else
                                    <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs font-semibold">{{ ucfirst($skp->status) }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center space-x-2 align-middle">
                                <a href="{{ route('katimker.skp.review', $skp->id) }}" class="text-blue-600 hover:underline text-sm font-medium mr-2">Review Detail</a>

                                @if($skp->status === 'pending')
                                    <form action="/laporan/{{ $skp->id }}/status" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white text-xs px-2 py-1 rounded font-semibold shadow-sm transition">
                                            Setujui
                                        </button>
                                    </form>

                                    <button type="button" onclick="bukaModalTolak({{ $skp->id }})" class="bg-red-600 hover:bg-red-700 text-white text-xs px-2 py-1 rounded font-semibold shadow-sm transition">
                                        Tolak
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="modalTolak" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded shadow-lg w-1/3">
            <h3 class="font-bold mb-4">Catatan Penolakan / Revisi SKP</h3>
            <form id="formTolak" method="POST">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="ditolak">
                <textarea name="catatan_revisi" required class="w-full border rounded p-2 mb-4 h-24" placeholder="Masukkan alasan penolakan atau instruksi revisi pegawai..."></textarea>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="tutupModal()" class="bg-gray-300 px-4 py-2 rounded text-sm font-medium">Batal</button>
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded text-sm font-medium hover:bg-red-700">Kirim Penolakan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function bukaModalTolak(id) {
            document.getElementById('modalTolak').classList.remove('hidden');
            // Menyesuaikan action form menuju URL update status milik dokumen tersebut
            document.getElementById('formTolak').action = "/laporan/" + id + "/status";
        }
        function tutupModal() {
            document.getElementById('modalTolak').classList.add('hidden');
        }
    </script>
</x-app-layout>
