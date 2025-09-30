<x-layout :title="'Nuevo cliente'">
  <form action="{{ route('clients.store') }}" method="POST" class="bg-white p-4 rounded border space-y-4">
    @include('clients._form', ['client' => null])
    <div class="flex gap-2">
      <button class="px-4 py-2 bg-blue-600 text-white rounded">Guardar</button>
      <a href="{{ route('clients.index') }}" class="px-4 py-2 rounded border">Cancelar</a>
    </div>
  </form>
</x-layout>
