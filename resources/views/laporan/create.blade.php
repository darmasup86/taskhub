<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 sm:px-6 lg:px-8">

        <div class="bg-white p-6 rounded-lg shadow-sm border mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-2">Unggah Laporan Realisasi Kinerja (Tahun {{ $tahun_aktif }})</h2>
            <p class="text-sm text-gray-500 mb-6">Silakan pilih target SKP yang ingin Anda laporkan capaiannya dan unggah dokumen bukti pendukung (PDF).</p>

            @if ($errors->any())
                <div class="bg-red-50 text-red-700 p-4 rounded mb-4 text-sm">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="hidden" name="skp_target_id" value="{{ $target->id }}">
    <input type="hidden" name="jenis_laporan" value="{{ $jenis_laporan }}">
    <input type="hidden" name="periode_label" value="{{ $periode_label }}">

    <div class="mb-5 grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Target SKP (RHK)</label>
            <div class="p-3 bg-gray-50 border rounded-md text-sm text-gray-800 font-medium">
                {{ $target->uraian_kegiatan }}
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Periode Pelaporan</label>
            <div class="p-3 bg-blue-50 border border-blue-200 rounded-md text-sm text-blue-800 font-bold uppercase">
                Laporan {{ $jenis_laporan }} - {{ $periode_label }}
            </div>
        </div>
    </div>

    <div class="mb-6">
        <label for="file_laporan" class="block text-sm font-medium text-gray-700 mb-1">Dokumen Bukti Pendukung (PDF) <span class="text-red-500">*</span></label>
        <input type="file" name="file_laporan" id="file_laporan" accept=".pdf" required class="w-full text-sm text-gray-500 border border-gray-300 rounded-md bg-white">
    </div>

    <div class="flex justify-end gap-2">
        <a href="{{ route('laporan.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded shadow text-sm transition">
            Batal
        </a>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow text-sm transition">
            Simpan Laporan
        </button>
    </div>

    </form>
        </div>
    </div>
</x-app-layout>
