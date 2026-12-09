<x-layout title="Note #{{ $note->id }}">
    @php
        $typeLabels = [
            'temporary' => 'Тимчасова',
            'pinned' => 'Закріплена',
            'permanent' => 'Постійна',
        ];
        $currentType = $note->note_type ?? 'permanent';
    @endphp

    <div class="card bg-base-100 border border-base-300 shadow-sm max-w-3xl mx-auto">
        <div class="card-body p-3 space-y-1.5 text-sm">
            <div class="flex items-center justify-between gap-2">
                <h1 class="card-title text-base">Note #{{ $note->id }}</h1>
                <div class="flex gap-1.5">
                    <span class="badge badge-sm {{ $currentType === 'pinned' ? 'badge-warning' : ($currentType === 'temporary' ? 'badge-ghost' : 'badge-neutral') }}">
                        {{ $typeLabels[$currentType] ?? 'Постійна' }}
                    </span>
                    <span class="badge badge-outline badge-sm">
                        {{ $note->state ?? 'Без статусу' }}
                    </span>
                </div>
            </div>

            <p><span class="font-semibold">Опис:</span> {{ $note->description }}</p>

            <div class="flex flex-wrap items-center justify-between gap-2 pt-1.5 border-t border-base-200 text-xs">
                <div class="flex gap-3 opacity-75">
                    <span><strong>Статус:</strong> {{ $note->state ?? 'Не вказано' }}</span>
                    <span><strong>Дата:</strong> {{ $note->due_date ?? 'Не вказано' }}</span>
                </div>

                <div class="flex gap-1.5">
                    @can('update', $note)
                        <a href="/notes/{{ $note->id }}/edit" class="btn btn-warning btn-xs">Edit</a>
                    @endcan
                    @can('delete', $note)
                        <form method="POST" action="/notes/{{ $note->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-error btn-xs">Delete</button>
                        </form>
                    @endcan
                    <a href="/notes" class="btn btn-outline btn-xs">Back to notes</a>
                </div>
            </div>
        </div>
    </div>
</x-layout>