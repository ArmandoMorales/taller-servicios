<x-layout :title="'Servicio #'.$service->id">
  <x-breadcrumb :items="[
    ['label'=>'Servicios','url'=>route('services.index')],
    ['label'=>'Servicio #'.$service->id]
  ]" />
  <x-alert />

  <div class="grid md:grid-cols-2 gap-4">
    <x-card :title="'Detalle'" :actions="view()->make('components.card',[])->with([])">
      <ul class="space-y-1 text-sm">
        <li><b>Equipo:</b> {{ $service->device->brand->name }} {{ $service->device->model }} ({{ $service->device->type }})</li>
        <li><b>Cliente:</b> {{ $service->device->client->full_name }}</li>
        <li><b>Técnico:</b> {{ $service->technician?->full_name ?? '-' }}</li>
        <li><b>Estado:</b> {{ ucfirst($service->status) }}</li>
        <li><b>Recibido:</b> {{ $service->received_at->format('Y-m-d H:i') }}</li>
        <li><b>Entregado:</b> {{ $service->delivered_at?->format('Y-m-d H:i') ?? '-' }}</li>
        <li><b>Costo:</b> Q{{ number_format($service->cost,2) }}</li>
      </ul>
      <div class="mt-4 flex gap-2">
        <a class="px-3 py-2 bg-amber-600 text-white rounded" href="{{ route('services.edit',$service) }}">Editar</a>
        <a class="px-3 py-2 border rounded" href="{{ route('services.index') }}">Volver</a>
      </div>
    </x-card>

    <x-card :title="'Historial de estados'">
      <ol class="space-y-2">
        @foreach($service->statusLogs()->latest('changed_at')->get() as $log)
          <li class="text-sm">
            <b>{{ ucfirst($log->status) }}</b> — {{ $log->changed_at->format('Y-m-d H:i') }}
            @if($log->technician) por {{ $log->technician->full_name }} @endif
            @if($log->note) <div class="text-gray-600">Nota: {{ $log->note }}</div> @endif
          </li>
        @endforeach
      </ol>
    </x-card>
  </div>
</x-layout>
