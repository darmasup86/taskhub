<x-app-layout>
    <x-slot name="header">Tambah Target SKP</x-slot>

    <div class="max-w-4xl mx-auto py-6">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <form action="{{ route('skp.target.store') }}" method="POST">
                @csrf

                <!-- ID Dokumen SKP (Dinamis dari Controller) -->
                <input type="hidden" name="skp_document_id" value="{{ $document->id }}">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jenis Unsur</label>
                        <select name="jenis_unsur" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                            <option value="utama">Kinerja Utama</option>
                            <option value="penunjang">Kinerja Tambahan</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Uraian Kegiatan (Rencana Kinerja)</label>
                    <textarea name="uraian_kegiatan" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required></textarea>
                </div>

                <!-- Aspek Kuantitas -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Target Kuantitas</label>
                        <input type="number" name="target_qty" placeholder="Contoh: 10" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Satuan (Contoh: Dokumen/Laporan)</label>
                        <input type="text" name="satuan_qty" placeholder="Contoh: Laporan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                </div>

                <!-- Aspek Kualitas & Waktu -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Target Mutu/Kualitas (%)</label>
                        <input type="number" name="target_mutu" value="100" max="100" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Target Waktu</label>
                        <input type="number" name="target_waktu" placeholder="Contoh: 12" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Satuan Waktu</label>
                        <input type="text" name="satuan_waktu" value="Bulan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <a href="{{ route('skp.target.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">Batal</a>
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Simpan Rencana</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
