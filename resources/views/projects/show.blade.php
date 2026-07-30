{{-- resources/views/projects/show.blade.php --}}
@extends('layouts.app')
@section('title', $project->name)
@section('page-title', $project->name)
@section('page-sub', $project->description ?: 'Tidak ada deskripsi')

@section('topbar-actions')
    <a href="{{ route('projects.tasks.create', $project) }}"
       class="inline-flex items-center gap-2 bg-[#FF6B4A] hover:bg-[#FF5733] text-white
              text-sm font-semibold px-4 py-2.5 rounded-xl transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <line x1="12" y1="5" x2="12" y2="19"/>
            <line x1="5"  y1="12" x2="19" y2="12"/>
        </svg>
        Tugas Baru
    </a>
    <a href="{{ route('projects.edit', $project) }}"
       class="text-sm font-medium text-gray-600 hover:text-gray-900
              px-4 py-2 border border-[#ECECE9] rounded-xl transition-colors">
        Edit
    </a>
    <form action="{{ route('projects.destroy', $project) }}" method="POST"
          onsubmit="return confirm('Hapus project ini beserta semua tugasnya?')">
        @csrf @method('DELETE')
        <button type="submit"
                class="text-sm font-medium text-red-600 hover:bg-red-50
                       px-4 py-2 border border-red-200 rounded-xl transition-colors">
            Hapus
        </button>
    </form>
@endsection

@section('content')

    {{-- Info ringkas project --}}
    <div class="flex items-center gap-3 mb-6">
        <span class="w-4 h-4 rounded-full"
              style="background-color:{{ $project->color }}"></span>
        <span class="text-sm text-gray-500">
            {{ $project->tasks->count() }} tugas
        </span>
    </div>

    {{-- Panel daftar task --}}
    <div class="bg-white rounded-2xl border border-[#ECECE9] p-6">
        <h2 class="font-semibold text-gray-900 mb-5">Daftar Tugas</h2>

        @forelse($project->tasks as $task)

            @php
                $borderColor = $task->is_completed
                    ? '#15803D'
                    : ($task->isOverdue() ? '#EF4444' : $project->color);

                $pColors = [
                    'high'   => 'bg-red-50 text-red-500',
                    'medium' => 'bg-amber-50 text-amber-700',
                    'low'    => 'bg-green-50 text-green-600',
                ];
                $pLabels = ['high' => 'Tinggi', 'medium' => 'Sedang', 'low' => 'Rendah'];
            @endphp

            <div class="flex items-center gap-3 bg-white border border-[#ECECE9]
                        rounded-xl px-4 py-3 mb-2 border-l-4 transition-all
                        {{ $task->is_completed ? 'opacity-60' : '' }}"
                 style="border-left-color: {{ $borderColor }}">

                {{-- Checkbox toggle --}}
                <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit"
                            class="w-5 h-5 rounded-md border-2 flex items-center justify-center
                                   text-xs font-bold transition-all shrink-0
                                   {{ $task->is_completed
                                       ? 'bg-green-500 border-green-500 text-white'
                                       : 'border-[#ECECE9] hover:border-green-500 text-transparent' }}">
                        ✓
                    </button>
                </form>

                {{-- Konten task --}}
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-semibold
                                {{ $task->is_completed ? 'line-through text-gray-400' : 'text-gray-900' }}">
                        {{ $task->title }}
                    </div>

                    <div class="flex items-center gap-2 flex-wrap mt-1">
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $pColors[$task->priority] }}">
                            {{ $pLabels[$task->priority] }}
                        </span>

                        @if($task->due_date)
                            <span class="text-xs {{ $task->isOverdue() ? 'text-red-500 font-semibold' : 'text-gray-400' }}">
                                {{ $task->due_date->format('d M Y') }}
                                @if($task->isOverdue())
                                    — Terlambat!
                                @endif
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Aksi --}}
                <div class="flex items-center gap-1 shrink-0">
                    <a href="{{ route('projects.tasks.edit', [$project, $task]) }}"
                       class="text-xs text-gray-400 hover:text-blue-600 px-2.5 py-1 rounded-lg transition-colors">
                        Edit
                    </a>
                    <form action="{{ route('projects.tasks.destroy', [$project, $task]) }}" method="POST"
                          onsubmit="return confirm('Hapus tugas ini?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="text-xs text-gray-400 hover:text-red-600 px-2.5 py-1 rounded-lg transition-colors">
                            Hapus
                        </button>
                    </form>
                </div>

            </div>

        @empty
            <div class="text-center py-12">
                <div class="text-4xl mb-3 opacity-20">✅</div>
                <p class="text-sm text-gray-400 mb-4">
                    Belum ada tugas di project ini.
                </p>
                <a href="{{ route('projects.tasks.create', $project) }}"
                   class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white
                          text-sm font-semibold px-5 py-2.5 rounded-xl transition-colors">
                    + Tambah Tugas Pertama
                </a>
            </div>
        @endforelse
    </div>

@endsection
