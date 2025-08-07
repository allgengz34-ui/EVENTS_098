<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // Tampilkan semua event
    public function index()
    {
        $events = Event::all();
        return view('events.index', compact('events'));
    }

    // Form tambah
    public function create()
    {
        return view('events.create');
    }

    // Simpan event baru
// EventController.php

public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'description' => 'nullable',
        'date' => 'required|date',
    ]);

    // Simpan event
    Event::create([
        'title' => $request->title,
        'description' => $request->description,
        'date' => $request->date,
    ]);

    return redirect()->route('events.index')->with('success', 'Event berhasil ditambahkan!');
}


    // Detail
    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    // Edit
    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    // Update
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
        ]);

        $event->update($validated);

        return redirect()->route('events.index')->with('success', 'Event berhasil diperbarui!');
    }

    // Hapus
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event berhasil dihapus!');
    }
}
