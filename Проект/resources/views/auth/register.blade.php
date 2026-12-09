<x-layout title="Register">
    <div class="card bg-base-100 shadow-sm max-w-md mx-auto">
        <div class="card-body">
            <h1 class="card-title text-2xl mb-4">Register</h1>

            <form method="POST" action="/register" class="space-y-4">
                @csrf

                <div>
                    <label class="label" for="name"><span class="label-text">Name</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="input input-bordered w-full" required>
                    @error('name')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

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

                <div>
                    <label class="label" for="password_confirmation"><span class="label-text">Confirm Password</span></label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="input input-bordered w-full" required>
                </div>

                <button type="submit" class="btn btn-primary w-full">Register</button>
            </form>
        </div>
    </div>
</x-layout>