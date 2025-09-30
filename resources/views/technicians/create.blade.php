<x-layout :title="'Nuevo técnico'">
  <form action="{{ route('technicians.store') }}" method="POST" class="bg-white p-4 border rounded space-y-4">
    @include('technicians._form', ['technician' => null])
    <div class="flex gap-2">
      <button class="px-4 py-2 bg-blue-600 text-white rounded">Guardar</button>
      <a href="{{ route('technicians.index') }}" class="px-4 py-2 border rounded">Cancelar</a>
    </div>
  </form>
</x-layout>
