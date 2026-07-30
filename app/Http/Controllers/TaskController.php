<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create(Project $project)
    {
        abort_if($project->user_id !== auth()->id(), 403);

        return view('tasks.create', compact('project'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Project $project)
    {
        abort_if($project->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'title'         => 'required|string|min:3|max:255',
            'description'   => 'nullable|string',
            'priority'      => 'required|in:low,medium,high',
            'due_date'      => 'nullable|date|after_or_equal:today',
            'attachments'   => 'nullable|array',
            'attachments.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $task = $project->tasks()->create([
            'user_id'      => auth()->id(),
            'title'        => $validated['title'],
            'description'  => $validated['description'] ?? null,
            'priority'     => $validated['priority'],
            'due_date'     => $validated['due_date'] ?? null,
            'is_completed' => false,
        ]);

        $this->storeAttachments($request, $task);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Tugas berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project, Task $task)
    {
        abort_if($task->user_id !== auth()->id(), 403);

        return view('tasks.edit', compact('project', 'task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project, Task $task)
    {
        abort_if($task->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'title'         => 'required|string|min:3|max:255',
            'description'   => 'nullable|string',
            'priority'      => 'required|in:low,medium,high',
            'due_date'      => 'nullable|date',
            'attachments'   => 'nullable|array',
            'attachments.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $task->update([
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'priority'    => $validated['priority'],
            'due_date'    => $validated['due_date'] ?? null,
        ]);

        $this->storeAttachments($request, $task);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Tugas berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project, Task $task)
    {
        abort_if($task->user_id !== auth()->id(), 403);

        $task->delete();

        return redirect()->route('projects.show', $project)
            ->with('success', 'Tugas berhasil dihapus!');
    }

    /**
     * Toggle status selesai / belum selesai.
     */
    public function toggle(Task $task)
    {
        abort_if($task->user_id !== auth()->id(), 403);

        $task->update(['is_completed' => ! $task->is_completed]);

        $msg = $task->is_completed
            ? 'Tugas ditandai selesai!'
            : 'Tugas dibuka kembali.';

        return back()->with('success', $msg);
    }

    private function storeAttachments(Request $request, Task $task): void
    {
        if (! $request->hasFile('attachments')) {
            return;
        }

        foreach ($request->file('attachments') as $file) {
            $path = $file->store('attachments', 'public');

            $task->attachments()->create([
                'file_path'     => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type'     => $file->getMimeType(),
                'file_size'     => $file->getSize(),
            ]);
        }
    }
}
