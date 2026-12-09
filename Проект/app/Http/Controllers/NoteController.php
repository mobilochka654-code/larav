<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoteRequest;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class NoteController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Note::class);

        $notes = Auth::user()
            ->notes()
            ->orderByRaw("CASE WHEN note_type = 'pinned' THEN 0 ELSE 1 END")
            ->latest()
            ->get();

        return view('notes.index', ['notes' => $notes]);
    }

    public function create()
    {
        Gate::authorize('create', Note::class);

        return view('notes.create');
    }

    public function store(StoreNoteRequest $request)
    {
        Gate::authorize('create', Note::class);

        Auth::user()->notes()->create($request->validated());

        return redirect('/notes');
    }

    public function show(Note $note)
    {
        Gate::authorize('view', $note);

        return view('notes.show', ['note' => $note]);
    }

    public function edit(Note $note)
    {
        Gate::authorize('update', $note);

        return view('notes.edit', ['note' => $note]);
    }

    public function update(Request $request, Note $note)
    {
        Gate::authorize('update', $note);

        $validated = $request->validate(
            [
                'description' => ['required', 'string', 'min:5'],
                'state' => ['nullable', 'string', 'max:50'],
                'due_date' => ['nullable', 'date'],
            ],
            [
                'description.required' => 'Вкажи опис нотатки перед оновленням.',
                'description.min' => 'Опис має містити щонайменше :min символи.',
                'state.max' => 'Статус не може бути довшим за :max символів.',
                'due_date.date' => 'Вкажи коректну дату завершення.',
            ]
        );

        $note->update($validated);

        return redirect('/notes/' . $note->id);
    }

    public function updateType(Request $request, Note $note)
    {
        Gate::authorize('update', $note);

        $validated = $request->validate([
            'note_type' => ['required', 'in:temporary,pinned,permanent'],
        ]);

        $note->update(['note_type' => $validated['note_type']]);

        return back();
    }

    public function destroy(Note $note)
    {
        Gate::authorize('delete', $note);

        $note->delete();

        return redirect('/notes');
    }
}