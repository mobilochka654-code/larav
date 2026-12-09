<x-layout title="Notes">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">Нотатки</h1>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">
        @forelse ($notes as $note)
            @php
                $typeLabels = [
                    'temporary' => 'Тимчасова',
                    'pinned' => 'Закріплена',
                    'permanent' => 'Постійна',
                ];
                $currentType = $note->note_type ?? 'permanent';
            @endphp

            <div class="card bg-base-100 border border-base-300 shadow-sm rounded-2xl aspect-square flex flex-col justify-between p-5">
                <div class="overflow-hidden">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="badge badge-sm {{ $currentType === 'pinned' ? 'badge-warning' : ($currentType === 'temporary' ? 'badge-ghost' : 'badge-neutral') }}">
                            {{ $typeLabels[$currentType] ?? 'Постійна' }}
                        </span>
                        <span class="text-xs opacity-60">
                            {{ $note->created_at?->format('H:i') }}
                        </span>
                    </div>

                    <a href="/notes/{{ $note->id }}" class="font-bold text-base block mb-1 hover:underline">
                        Нотатка #{{ $note->id }}
                    </a>

                    <p class="text-sm opacity-80 line-clamp-3 break-words">
                        {{ \Illuminate\Support\Str::limit($note->description, 110) }}
                    </p>
                </div>

                <div class="pt-3 border-t border-base-200 flex items-center justify-between gap-2">
                    @can('update', $note)
                        <form method="POST" action="/notes/{{ $note->id }}/type" class="flex-1">
                            @csrf
                            @method('PATCH')
                            <select
                                name="note_type"
                                onchange="this.form.submit()"
                                class="select select-bordered select-xs w-full"
                            >
                                <option value="temporary" @selected($currentType === 'temporary')>Тимчасова</option>
                                <option value="pinned" @selected($currentType === 'pinned')>Закріплена</option>
                                <option value="permanent" @selected($currentType === 'permanent')>Постійна</option>
                            </select>
                        </form>
                    @endcan

                    <a href="/notes/{{ $note->id }}" class="btn btn-ghost btn-xs">Відкрити</a>
                </div>
            </div>
        @empty
            <div class="col-span-full alert bg-base-100 border border-base-300">
                <span>Немає збережених нотаток.</span>
            </div>
        @endforelse
    </div>
</x-layout>