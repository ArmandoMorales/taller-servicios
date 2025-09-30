<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>{{ $title ?? 'Taller de Servicios' }}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
  <header class="bg-blue-700 text-white">
    <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
      <a href="{{ route('services.index') }}" class="font-bold">Taller de Servicios</a>
      <nav class="space-x-4 text-sm">
        <a href="{{ route('clients.index') }}" class="hover:underline">Clientes</a>
        <a href="{{ route('brands.index') }}" class="hover:underline">Marcas</a>
        <a href="{{ route('technicians.index') }}" class="hover:underline">Técnicos</a>
        <a href="{{ route('devices.index') }}" class="hover:underline">Dispositivos</a>
        <a href="{{ route('services.index') }}" class="hover:underline">Servicios</a>
      </nav>
    </div>
  </header>

  <main class="max-w-6xl mx-auto p-4 md:p-6">
    {{ $slot }}
  </main>

  <footer class="border-t">
    <div class="max-w-6xl mx-auto px-4 py-4 text-xs text-gray-500">
      © {{ date('Y') }} Taller de Servicios
    </div>
  </footer>
</body>
</html>

