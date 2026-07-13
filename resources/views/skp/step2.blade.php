<x-app-layout>
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        @forelse($skp_targets as $index => $skp)
        <div class="bg-white border border-gray-300 rounded-lg shadow-sm p-6 mb-8">
            <h4 class="font-bold text-lg text-gray-800 mb-4">{{ $index + 1 }}. {{ $skp->uraian_kegiatan }}</h4>
<form action="{{ route('skp.step2.store') }}" method="POST">
    @csrf

    @forelse($skp_targets as $index => $skp)
        <div class="mb-8 border p-6 rounded shadow-sm bg-white">
            <h4 class="font-bold text-lg text-gray-800 mb-4">{{ $index + 1 }}. {{ $skp->uraian_kegiatan }}</h4>
            <input type="hidden" name="skp_target_id" value="{{ $skp->id }}">

            <div class="mb-6">
                <h5 class="font-bold text-blue-600 mb-2">Realisasi Tahunan</h5>
                <table class="w-full text-sm border-collapse border border-gray-300">
                    <tr>
                        <td class="border p-2">{{ $skp->target_qty }} {{ $skp->satuan_qty }}</td>
                        <td class="border p-2">
                            @php $real = $skp->realisasis->where('tipe_periode', 'tahunan')->where('periode_ke', 1)->first(); @endphp
                            <input type="number" name="realisasi[tahunan][1][{{$skp->id}}]"
                                   value="{{ $real ? $real->realisasi_qty : '' }}"
                                   class="w-full border-gray-300 rounded" placeholder="0">
                        </td>
                    </tr>
                </table>
            </div>

            <div class="mb-6">
                <h5 class="font-bold text-blue-600 mb-2">Realisasi Triwulanan</h5>
                <table class="w-full text-sm border-collapse border border-gray-300">
                    @foreach(['TW I' => 1, 'TW II' => 2, 'TW III' => 3, 'TW IV' => 4] as $tw => $i)
                    <tr>
                        <td class="border p-2 w-32">{{ $tw }}</td>
                        <td class="border p-2">
                            @php $real = $skp->realisasis->where('tipe_periode', 'triwulanan')->where('periode_ke', $i)->first(); @endphp
                            <input type="number" name="realisasi[triwulanan][{{$i}}][{{$skp->id}}]"
                                   value="{{ $real ? $real->realisasi_qty : '' }}"
                                   class="w-full border-gray-300 rounded" placeholder="0">
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>

            <div class="mb-6">
                <h5 class="font-bold text-blue-600 mb-2">Realisasi Bulanan</h5>
                <table class="w-full text-sm border-collapse border border-gray-300">
                    @foreach(['Jan' => 1, 'Feb' => 2, 'Mar' => 3, 'Apr' => 4, 'Mei' => 5, 'Jun' => 6, 'Jul' => 7, 'Agu' => 8, 'Sep' => 9, 'Okt' => 10, 'Nov' => 11, 'Des' => 12] as $bln => $i)
                    <tr>
                        <td class="border p-2 w-32">{{ $bln }}</td>
                        <td class="border p-2">
                            @php $real = $skp->realisasis->where('tipe_periode', 'bulanan')->where('periode_ke', $i)->first(); @endphp
                            <input type="number" name="realisasi[bulanan][{{$i}}][{{$skp->id}}]"
                                   value="{{ $real ? $real->realisasi_qty : '' }}"
                                   class="w-full border-gray-300 rounded" placeholder="0">
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
    @empty
        <div class="p-6 text-center text-gray-500">Belum ada target SKP.</div>
    @endforelse

    <div class="mt-8 flex justify-center">
        <button type="submit" class="bg-green-600 text-white font-bold py-3 px-10 rounded-lg shadow-lg hover:bg-green-700 transition">
            Simpan Semua Penjabaran
        </button>
    </div>
</form>
            </form>
        </div>
        @empty
            <p>Belum ada target.</p>
        @endforelse

        <div class="mt-6 flex justify-end">
            <a href="{{ route('skp.step3') }}" class="bg-blue-600 text-white py-2 px-6 rounded shadow">Lanjut ke Step 3 ➔</a>
        </div>
    </div>
</x-app-layout>
