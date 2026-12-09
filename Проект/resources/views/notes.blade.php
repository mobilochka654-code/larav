<x-layout title="Notes">
    <h1>Notes</h1>
    <h2>Add a note</h2>

    <form action="/notes" method="POST">
        @csrf
        <textarea name="note"></textarea>
        <button type="submit">Submit</button>
    </form>

    @forelse ($notes as $note)
        <p>{{ $note }}</p>
    @empty
        <p>No notes saved yet.</p>
    @endforelse
</x-layout>