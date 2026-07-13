@php
    // Cek Perencanaan di Step 2
    $isPlanned = $target->realisasis
                        ->where('tipe_periode', $tipe)
                        ->where('periode_ke', $kode)
                        ->first();

    // Cek apakah laporan sudah diupload
    $laporan = $target->laporans
                      ->where('jenis_laporan', $tipe)
                      ->where('periode_label', $label)
                      ->first();
@endphp

<td class="px-1 py-3 text-center border border-gray-300 text-xs align-middle">
    @if($isPlanned)
        @if($laporan)
            {{-- JIKA SUDAH UPLOAD --}}
            @if($laporan->status === 'disetujui')
                <span class="block bg-green-100 text-green-800 px-1 py-1 rounded font-bold text-[10px] whitespace-nowrap" title="Disetujui">✅ OK</span>
            @elseif($laporan->status === 'dikembalikan')
                <a href="{{ route('laporan.create', ['target_id' => $target->id, 'jenis_laporan' => $tipe, 'periode_label' => $label]) }}"
                   class="block bg-red-100 text-red-800 px-1 py-1 rounded font-semibold underline hover:bg-red-200 text-[10px] whitespace-nowrap" title="Revisi, Klik untuk upload ulang">
                    ↩️ Rvs
                </a>
            @else
                <span class="block bg-amber-100 text-amber-800 px-1 py-1 rounded font-medium text-[10px] whitespace-nowrap" title="Menunggu Verifikasi">⏳ Pnd</span>
            @endif
        @else
            {{-- JIKA BELUM UPLOAD, TAMPILKAN TOMBOL --}}
            <a href="{{ route('laporan.create', ['target_id' => $target->id, 'jenis_laporan' => $tipe, 'periode_label' => $label]) }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-1 px-2 rounded shadow transition text-[10px]">
                Upload
            </a>
        @endif
    @else
        {{-- JIKA TIDAK DIRENCANAKAN --}}
        <span class="text-gray-300 font-bold">-</span>
    @endif
</td>
