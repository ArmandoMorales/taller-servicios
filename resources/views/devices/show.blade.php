<x-layout :title="'Equipo #'.$device->id">
  <div class="bg-white p-4 border rounded mb-6">
    <h3 class="font-semibold mb-2">Detalle</h3>
    <ul class="space-y-1 text-sm">
      <li><b>Cliente:</b> {{ $device->client->full_name }}</li>
      <li><b>Marca:</b> {{ $device->brand->name }}</li>
      <li><b>Tipo:</b> {{ $device->type }}</li>
      <li><b>Modelo:</b> {{ $device->model ?? '-' }}</li>
      <li><b>Serie:</b> {{ $device->serial_number ?? '-' }}</li>
      <li><b>Notas:</b> {{ $device->notes ?? '-' }}</li>
    </ul>
    <div class="mt-4 flex gap-2">
      <a class="px-3 py-2 bg-amber-600 text-white rounded" href="{{ route('devices.edit',$device) }}">Editar</a>
      <a class="px-3 py-2 border rounded" href="{{ route('devices.index') }}">Volver</a>
    </div>
  </div>

  <div class="bg-white p-4 border rounded">
    <h3 class="font-semibold mb-2">Servicios asociados</h3>
    @if($device->services->count())
      <ul class="list-disc pl-5 text-sm">
        @foreach($device->services as $s)
          <li>#{{ $s->id }} — Estado: {{ $s->status }} — Recibido: {{ $s->received_at->format('Y-m-d H:i') }}</li>
        @endforeach
      </ul>
    @else
      <div class="text-gray-600 text-sm">Sin servicios todavía</div>
    @endif
  </div>
</x-layout>
