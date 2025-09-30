<x-layout :title="'Editar equipo #'.$device->id">
  <form action="{{ route('devices.update',$device) }}" method="POST" class="bg-white p-4 rounded border space-y-4">
    @csrf @method('PUT')
    @include('devices._form', ['device' => $device])
    <div class="flex gap-2">
      <button class="px-4 py-2 bg-amber-600 text-white rounded">Actualizar</button>
      <a href="{{ route('devices.show',$device) }}" class="px-4 py-2 rounded border">Volver</a>
    </div>
  </form>
</x-layout>
