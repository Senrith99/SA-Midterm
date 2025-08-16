@vite(['resources/css/app.css','resources/js/app.js'])


<!DOCTYPE html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Lumiere')</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-dvh bg-gray-50 text-gray-900">
  <nav class="bg-white shadow-sm">
    <div class="mx-auto max-w-6xl px-4 py-3 flex justify-between items-center">
      <a href="{{ route('products.index') }}" class="font-semibold">Lumiere</a>
      <a href="{{ route('cart.show') }}" class="inline-flex items-center gap-2">
        🛒 Cart
      </a>
    </div>
  </nav>

  <main class="mx-auto max-w-6xl px-4 py-6">
    @if (session('success'))
      <div class="mb-4 rounded bg-emerald-50 text-emerald-800 px-4 py-2">
        {{ session('success') }}
      </div>
    @endif
    @yield('content')
  </main>
</body>
</html>
