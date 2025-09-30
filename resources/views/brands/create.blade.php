<x-layout :title="'Nueva marca'">
  <form action="{{ route('brands.store') }}" method="POST" class="bg-white p-4 border rounded space-y-4">
    @include('brands._form', ['brand' => null])
    <div class="flex gap-2">
      <button class="px-4 py-2 bg-blue-600 text-white rounded">Guardar</button>
      <a href="{{ route('brands.index') }}" class="px-4 py-2 border rounded">Cancelar</a>
    </div>
  </form>
</x-layout>
