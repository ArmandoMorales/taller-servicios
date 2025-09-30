<x-layout :title="'Editar cliente #'.$client->id">
  <form action="{{ route('clients.update',$client) }}" method="POST" class="bg-white p-4 rounded border space-y-4">
    @csrf @method('PUT')
    @include('clients._form', ['client' => $client])
    <div class="flex gap-2">
      <button class="px-4 py-2 bg-amber-600 text-white rounded">Actualizar</button>
      <a href="{{ route('clients.show',$client) }}" class="px-4 py-2 rounded border">Volver</a>
    </div>
  </form>
</x-layout>
