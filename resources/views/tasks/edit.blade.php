{{-- resources/views/tasks/edit.blade.php --}}
{{-- 3 PERBEDAAN dari create: action update, @method(PUT), value dari $task --}}

@extends('layouts.app')
@section('title', 'Edit — '.$task->title)
@section('page-title', 'Edit Tugas')
@section('page-sub', $task->title)

@section('topbar-actions')
    <a href="{{ route('projects.show', $project) }}"
       class="text-gray-500 hover:text-gray-900 text-sm font-medium px-4 py-2 transition-colors">
        Batal
    </a>
@endsection

@section('content')
<div class="max-w-2xl space-y-5">

    {{-- Lampiran yang sudah ada --}}
    @if($task->attachments->isNotEmpty())
        <div class="bg-white rounded-2xl border border-[#ECECE9] p-6">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Lampiran</h2>
            <ul class="space-y-2">
                @foreach($task->attachments as $attachment)
                    <li class="flex items-center justify-between gap-3 bg-[#FAFAF8]
                               border border-[#ECECE9] rounded-xl px-3.5 py-2.5">
                        <a href="{{ Storage::url($attachment->file_path) }}" target="_blank"
                           class="text-sm text-gray-700 hover:text-blue-600 truncate">
                            {{ $attachment->original_name }}
                        </a>
                        <form action="{{ route('attachments.destroy', $attachment) }}" method="POST"
                              onsubmit="return confirm('Hapus lampiran ini?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="text-xs text-gray-400 hover:text-red-600 px-2.5 py-1 rounded-lg transition-colors">
                                Hapus
                            </button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('projects.tasks.update', [$project, $task]) }}" method="POST"
          enctype="multipart/form-data"
          class="bg-white rounded-2xl border border-[#ECECE9] p-6 space-y-5">
        @csrf
        @method('PUT')

        {{-- Judul --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                Judul Tugas <span class="text-red-500">*</span>
            </label>
            <input type="text" name="title" value="{{ old('title', $task->title) }}"
                   class="w-full rounded-xl border border-[#ECECE9] bg-[#FAFAF8]
                          focus:border-blue-500 focus:ring-2 focus:ring-blue-100
                          focus:bg-white px-3.5 py-2.5 text-sm transition-colors
                          @error('title') border-red-400 bg-red-50 @enderror">
            @error('title')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Deskripsi --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                Deskripsi <span class="text-gray-400 font-normal">(opsional)</span>
            </label>
            <textarea name="description" rows="3"
                      class="w-full rounded-xl border border-[#ECECE9] bg-[#FAFAF8]
                             focus:border-blue-500 focus:ring-2 focus:ring-blue-100
                             focus:bg-white px-3.5 py-2.5 text-sm
                             transition-colors resize-none">{{ old('description', $task->description) }}</textarea>
        </div>

        {{-- Prioritas + Tenggat --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Prioritas
                </label>
                <select name="priority"
                        class="w-full rounded-xl border border-[#ECECE9] bg-[#FAFAF8]
                               focus:border-blue-500 focus:ring-2 focus:ring-blue-100
                               focus:bg-white px-3.5 py-2.5 text-sm transition-colors">
                    <option value="low" {{ old('priority', $task->priority) == 'low' ? 'selected' : '' }}>
                        Rendah
                    </option>
                    <option value="medium" {{ old('priority', $task->priority) == 'medium' ? 'selected' : '' }}>
                        Sedang
                    </option>
                    <option value="high" {{ old('priority', $task->priority) == 'high' ? 'selected' : '' }}>
                        Tinggi
                    </option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Tenggat Waktu
                </label>
                <input type="date" name="due_date"
                       value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}"
                       class="w-full rounded-xl border border-[#ECECE9] bg-[#FAFAF8]
                              focus:border-blue-500 focus:ring-2 focus:ring-blue-100
                              focus:bg-white px-3.5 py-2.5 text-sm transition-colors
                              @error('due_date') border-red-400 bg-red-50 @enderror">
                @error('due_date')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Tambah Lampiran --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                Tambah Lampiran
                <span class="text-gray-400 font-normal">
                    (opsional · jpg, png, pdf, doc, docx · maks 2MB)
                </span>
            </label>
            <input type="file" name="attachments[]" multiple
                   accept=".jpg,.jpeg,.png,.pdf,.doc,.docx"
                   class="w-full text-sm text-gray-500
                          file:mr-3 file:py-2 file:px-4
                          file:rounded-xl file:border-0
                          file:text-sm file:font-semibold
                          file:bg-blue-100 file:text-blue-600
                          hover:file:bg-blue-50
                          transition-colors cursor-pointer">
            @error('attachments.*')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tombol --}}
        <div class="flex gap-3 pt-2">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white
                           text-sm font-semibold px-5 py-2.5 rounded-xl transition-colors">
                Simpan Perubahan
            </button>
            <a href="{{ route('projects.show', $project) }}"
               class="text-gray-500 hover:text-gray-900 text-sm
                      font-medium px-5 py-2.5 transition-colors">
                Batal
            </a>
        </div>

    </form>
</div>
@endsection
