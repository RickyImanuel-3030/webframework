<!doctype html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}" class="h-full">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - Fullpower News</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-full" style="background: #021338;">
  <main class="container-safe py-10 max-w-md">
    <div class="surface p-6">
      <h1 class="text-2xl font-extrabold tracking-tight">Login Admin</h1>
      <p class="text-sm text-muted mt-1">Masuk untuk mengakses dashboard.</p>

      <form method="post" action="{{ route('login.store') }}" class="mt-5 grid gap-3">
        @csrf

        <div>
          <label for="email" class="text-sm font-semibold">Email</label>
          <x-ui.input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus />
          @error('email')
            <div class="text-xs text-red-600 mt-1">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label for="password" class="text-sm font-semibold">Password</label>
          <x-ui.input id="password" type="password" name="password" required />
        </div>

        <label class="inline-flex items-center gap-2 text-sm">
          <input type="checkbox" name="remember" value="1" class="rounded border-[rgb(var(--border))]">
          <span>Ingat saya</span>
        </label>

        <x-ui.button type="submit">Masuk</x-ui.button>
      </form>
    </div>
  </main>
</body>
</html>
