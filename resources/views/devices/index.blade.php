<x-layout :title="'Equipos'">
  <div class="flex justify-between items-center mb-4">
    <h2 class="text-xl font-semibold">Listado de equipos</h2>
    <a href="{{ route('devices.create') }}" class="px-3 py-2 rounded bg-blue-600 text-white">Nuevo</a>
  </div>

  <table class="w-full border border-gray-200 bg-white">
    <thead class="bg-gray-100 text-left">
      <tr>
        <th class="p-2 border">ID</th>
        <th class="p-2 border">Cliente</th>
        <th class="p-2 border">Marca</th>
        <th class="p-2 border">Tipo</th>
        <th class="p-2 border">Modelo</th>
        <th class="p-2 border">Serie</th>
        <th class="p-2 border">Acciones</th>
      </tr>
    </thead>
    <tbody>
      @forelse($devices as $d)
      <tr>
        <td class="p-2 border">{{ $d->id }}</td>
        <td class="p-2 border">{{ $d->client->full_name }}</td>
        <td class="p-2 border">{{ $d->brand->name }}</td>
        <td class="p-2 border">{{ $d->type }}</td>
        <td class="p-2 border">{{ $d->model ?? '-' }}</td>
        <td class="p-2 border">{{ $d->serial_number ?? '-' }}</td>
        <td class="p-2 border">
          <a class="text-blue-700" href="{{ route('devices.show',$d) }}">Ver</a> |
          <a class="text-amber-700" href="{{ route('devices.edit',$d) }}">Editar</a> |
          <form action="{{ route('devices.destroy',$d) }}" method="POST" class="inline"
                onsubmit="return confirm('¿Eliminar equipo #{{ $d->id }}?')">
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

  <div class="mt-4">{{ $devices->links() }}</div>
</x-layout>
