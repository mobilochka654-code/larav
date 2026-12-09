<x-layout title="Log In">
    <div class="card bg-base-100 shadow-sm max-w-md mx-auto">
        <div class="card-body">
            <h1 class="card-title text-2xl mb-4">Log In</h1>

            <form method="POST" action="/login" class="space-y-4">
                @csrf

                <div>
                    <label class="label" for="email"><span class="label-text">Email</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="input input-bordered w-full" required>
                    @error('email')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="label" for="password"><span class="label-text">Password</span></label>
                    <input type="password" id="password" name="password" class="input input-bordered w-full" required>
                    @error('password')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-full">Log In</button>
            </form>
        </div>
    </div>
</x-layout>