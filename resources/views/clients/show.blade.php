<x-layout :title="'Cliente #'.$client->id">
  <div class="bg-white p-4 border rounded mb-6">
    <h3 class="font-semibold mb-2">Datos del cliente</h3>
    <ul class="space-y-1 text-sm">
      <li><b>Nombre:</b> {{ $client->full_name }}</li>
      <li><b>Teléfono:</b> {{ $client->phone ?? '-' }}</li>
      <li><b>Email:</b> {{ $client->email ?? '-' }}</li>
      <li><b>Dirección:</b> {{ $client->address ?? '-' }}</li>
    </ul>
    <div class="mt-4 flex gap-2">
      <a class="px-3 py-2 bg-amber-600 text-white rounded" href="{{ route('clients.edit',$client) }}">Editar</a>
      <a class="px-3 py-2 border rounded" href="{{ route('clients.index') }}">Volver</a>
    </div>
  </div>

  <div class="bg-white p-4 border rounded">
    <h3 class="font-semibold mb-2">Equipos del cliente</h3>
    @if($client->devices->count())
      <ul class="list-disc pl-5 text-sm">
        @foreach($client->devices as $d)
          <li>#{{ $d->id }} — {{ $d->brand->name }} {{ $d->model }} ({{ $d->type }})</li>
        @endforeach
      </ul>
    @else
      <div class="text-gray-600 text-sm">Sin equipos registrados</div>
    @endif
  </div>
</x-layout>
