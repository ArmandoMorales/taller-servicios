<x-layout :title="'Editar técnico #'.$technician->id">
  <form action="{{ route('technicians.update',$technician) }}" method="POST" class="bg-white p-4 border rounded space-y-4">
    @csrf @method('PUT')
    @include('technicians._form', ['technician' => $technician])
    <div class="flex gap-2">
      <button class="px-4 py-2 bg-amber-600 text-white rounded">Actualizar</button>
      <a href="{{ route('technicians.show',$technician) }}" class="px-4 py-2 border rounded">Volver</a>
    </div>
  </form>
</x-layout>
