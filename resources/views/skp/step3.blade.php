<x-app-layout>
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">

        <!-- TAB STEPPER (Step 3 Aktif) -->
        <div class="flex mb-6 bg-white shadow-sm rounded-md overflow-hidden text-center text-sm font-bold">
            <a href="{{ route('skp.target.index') }}" class="flex-1 bg-gray-100 text-gray-500 py-3 border-r border-gray-200 hover:bg-gray-200 cursor-pointer">Step 1 <br> Rencana Hasil Kerja</a>
            <a href="{{ route('skp.step2') }}" class="flex-1 bg-gray-100 text-gray-500 py-3 border-r border-gray-200 hover:bg-gray-200 cursor-pointer">Step 2 <br> Penjabaran RCK Pegawai</a>
            <div class="flex-1 bg-blue-500 text-white py-3 shadow-inner">Step 3 <br> Lampiran Rencana SKP</div>
        </div>

        <!-- KONTEN LAMPIRAN -->
        <div class="bg-white border border-green-600 rounded-t-lg shadow-sm overflow-hidden mb-6">
            <div class="bg-green-600 text-white px-4 py-3 font-bold text-lg">
                LAMPIRAN RENCANA SKP ({{ $activeYear }})
            </div>

            <div class="p-6">
                <table class="w-full text-sm border-collapse border border-gray-300">
                    <tbody>
                        <!-- Dukungan Sumber Daya -->
                        <tr class="bg-blue-50">
                            <td class="border border-gray-300 py-2 px-4 text-blue-800 font-semibold">Dukungan Sumber Daya</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-300 py-2 px-4 text-gray-700">Dukungan pegawai / tim kerja yang kompeten</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-300 py-2 px-4 text-gray-700">Ketersediaan sarana dan prasarana yang memadai</td>
                        </tr>

                        <!-- Skema Pertanggungjawaban -->
                        <tr class="bg-blue-50">
                            <td class="border border-gray-300 py-2 px-4 text-blue-800 font-semibold">Skema Pertanggungjawaban</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-300 py-2 px-4 text-gray-700">Prioritas pengembangan karir dan atau pengembangan kompetensi akan diberikan jika mendapat predikat kinerja Sangat Baik 2 (dua) tahun berturut-turut dan melalui telaah kinerja oleh Tim Pengelola Kinerja Pegawai</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-300 py-2 px-4 text-gray-700">Bimbingan kinerja dan atau konseling kinerja akan diberikan jika mendapatkan predikat Butuh Perbaikan, Kurang, dan Sangat Kurang</td>
                        </tr>

                        <!-- Konsekuensi -->
                        <tr class="bg-blue-50">
                            <td class="border border-gray-300 py-2 px-4 text-blue-800 font-semibold">Konsekuensi</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-300 py-2 px-4 text-gray-700">Pemantauan kinerja akan dilakukan setiap bulan dan evaluasi kinerja dilakukan setiap triwulan</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TOMBOL AKSI FINAL -->
        <div class="flex justify-between items-center bg-white p-4 rounded-lg shadow-sm border border-gray-200">
            <a href="{{ route('skp.step2') }}" class="bg-yellow-400 hover:bg-yellow-500 text-white font-bold py-2 px-6 rounded shadow flex items-center gap-2">
                ← Kembali
            </a>

            <form action="{{ route('skp.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="document_id" value="{{ $document->id }}">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded shadow flex items-center gap-2 transition" onclick="return confirm('Apakah Anda yakin ingin mengajukan SKP ini ke atasan? Data tidak bisa diubah setelah diajukan.')">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Ajukan SKP ke Atasan
                </button>
            </form>
        </div>

    </div>
</x-app-layout>
