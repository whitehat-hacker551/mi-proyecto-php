<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;

class NoteController extends Controller
{

    public function index()
    {

        $notes = Note::all();

        return view('notes.index', compact('notes'));
    }

    public function show($id)
    {
        $note = Note::findOrFail($id);

        return view('notes.show', compact('note'));

    }

    public function destroy($id)
    {

        $note = Note::findOrFail($id);

        $note->delete();

        return redirect()->route('note.index');
    }

    public function edit($id)
    {
        $note = Note::findOrFail($id);
        return view('notes.edit', compact('note'));
    }

    public function store(Request $request)
    {

        $note = new Note();

        $note->title = $request->input('title');

        $note->description = $request->input('description');

        $note->date = $request->input('date');

        $note->done = $request->input('done') ? 1 : 0;

        $note->save();

        // Redirigir a la lista de notas

        return redirect()->route('note.index');
    }

    public function create()
    {
        return view('notes.create');
    }

    public function update(Request $request, $id)
    {

        $note = Note::findOrFail($id);

        $note->update($request->all());

        return redirect()->route('note.index');
    }



}
