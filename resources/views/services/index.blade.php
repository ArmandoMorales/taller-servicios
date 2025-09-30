<x-layout :title="'Servicios'">
  <x-breadcrumb :items="[
    ['label'=>'Inicio','url'=>route('services.index')],
    ['label'=>'Servicios']
  ]" />
  <x-alert />

  <div class="flex justify-between items-center mb-3">
    <h2 class="text-xl font-semibold">Listado de servicios</h2>
    <a href="{{ route('services.create') }}" class="px-3 py-2 rounded bg-blue-600 text-white">Nuevo</a>
  </div>

  <x-card>
    <table class="w-full border bg-white">
      <thead class="bg-gray-100 text-left">
        <tr>
          <th class="p-2 border">ID</th>
          <th class="p-2 border">Equipo</th>
          <th class="p-2 border">Cliente</th>
          <th class="p-2 border">Estado</th>
          <th class="p-2 border">Técnico</th>
          <th class="p-2 border">Recibido</th>
          <th class="p-2 border">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($services as $s)
        <tr>
          <td class="p-2 border">{{ $s->id }}</td>
          <td class="p-2 border">{{ $s->device->brand->name }} {{ $s->device->model }}</td>
          <td class="p-2 border">{{ $s->device->client->full_name }}</td>
          <td class="p-2 border">
            <span class="px-2 py-1 rounded text-white
              @class([
                'bg-gray-600' => $s->status==='recibido',
                'bg-yellow-600' => $s->status==='reparando',
                'bg-blue-600' => $s->status==='finalizado',
                'bg-green-700' => $s->status==='entregado',
              ])">
              {{ ucfirst($s->status) }}
            </span>
          </td>
          <td class="p-2 border">{{ $s->technician?->full_name ?? '-' }}</td>
          <td class="p-2 border">{{ $s->received_at->format('Y-m-d H:i') }}</td>
          <td class="p-2 border space-x-2">
            <a class="text-blue-700" href="{{ route('services.show',$s) }}">Ver</a>
            <a class="text-amber-700" href="{{ route('services.edit',$s) }}">Editar</a>
            <form action="{{ route('services.destroy',$s) }}" method="POST" class="inline"
                  onsubmit="return confirm('¿Eliminar servicio #{{ $s->id }}?')">
              @csrf @method('DELETE')
              <button class="text-red-700">Borrar</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="p-4 text-center text-gray-500">Sin registros</td></tr>
        @endforelse
      </tbody>
    </table>

    <div class="mt-4">{{ $services->links() }}</div>
  </x-card>
</x-layout>
