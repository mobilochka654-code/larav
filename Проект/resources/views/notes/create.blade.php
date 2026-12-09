<x-layout title="Create Note">
    <div class="card bg-base-100 shadow-sm max-w-xl mx-auto">
        <div class="card-body">
            <h1 class="card-title text-2xl mb-4">Create Note</h1>

            <form method="POST" action="/notes" class="space-y-4">
                @csrf

                <div>
                    <label class="label" for="description">
                        <span class="label-text">Description</span>
                    </label>
                    <textarea id="description" name="description" rows="3" class="textarea textarea-bordered w-full" required>{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="label" for="state">
                        <span class="label-text">State</span>
                    </label>
                    <input type="text" id="state" name="state" value="{{ old('state') }}" class="input input-bordered w-full">
                    @error('state')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="label" for="due_date">
                        <span class="label-text">Due date</span>
                    </label>
                    <input type="date" id="due_date" name="due_date" value="{{ old('due_date') }}" class="input input-bordered w-full">
                    @error('due_date')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="submit" class="btn btn-primary">Save Note</button>
                    <a href="/notes" class="btn btn-ghost">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-layout>