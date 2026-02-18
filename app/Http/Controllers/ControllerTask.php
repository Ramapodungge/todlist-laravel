<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class ControllerTask extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil data terbaru dan dikirim ke view index
        $tasks = Task::latest()->get();
        $data = [
            'tasks' => $tasks
        ];
        return view('todolist/index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('todolist/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'title' => 'required|string|min:3|max:255',
            'description' => 'required|string|min:5'
        ], [
            'title.required' => 'Judul tugas nggak boleh kosong ya, Bestie!',
            'title.min' => 'Judulnya kependekan, minimal 3 karakter ya.',
            'description.required' => 'Jangan Dikosongin dong',
            'description.min' => 'Judulnya kependekan, minimal 5 karakter ya.'
        ]);

        // Simpan data
        Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'is_completed' => false
        ]);

        // Redirect ke index dengan pesan sukses
        return redirect()->route('tasks.index')->with('success', 'Tugas baru berhasil ditambah! Semangat ngerjainnya! ✨');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        // Logika toggle: kalau true jadi false, kalau false jadi true
        $task->update([
            'is_completed' => !$task->is_completed
        ]);

        return redirect()->route('tasks.index')->with('success', 'Status tugas berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus. Satu beban hilang! ✅');
    }
}
