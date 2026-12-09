<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Laravel App' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-base-200 text-base-content" {{ $attributes->merge(['class' => '']) }}>
    <div class="navbar bg-base-100 shadow-sm px-4">
        <div class="navbar-start">
            <a href="/" class="btn btn-ghost text-xl">Laravel Notes</a>
        </div>
        <div class="navbar-center flex gap-2">
            <a href="/" class="btn btn-ghost btn-sm">Welcome</a>
            <a href="/about" class="btn btn-ghost btn-sm">About</a>
            <a href="/notes" class="btn btn-ghost btn-sm">Notes</a>
        </div>
        <div class="navbar-end gap-2">
            @guest
                <a href="/login" class="btn btn-ghost btn-sm">Log In</a>
                <a href="/register" class="btn btn-primary btn-sm">Register</a>
            @endguest

            @auth
                <a href="/notes/create" class="btn btn-primary btn-sm">+ New Note</a>
                <form method="POST" action="/logout">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline btn-sm">Log Out</button>
                </form>
            @endauth
        </div>
    </div>

    <main class="max-w-5xl mx-auto p-6">
        {{ $slot }}
    </main>
</body>
</html>