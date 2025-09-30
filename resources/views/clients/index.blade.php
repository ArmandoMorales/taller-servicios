<x-layout :title="'Clientes'">
  <div class="flex justify-between items-center mb-4">
    <h2 class="text-xl font-semibold">Listado de clientes</h2>
    <a href="{{ route('clients.create') }}" class="px-3 py-2 rounded bg-blue-600 text-white">Nuevo</a>
  </div>

  <table class="w-full border border-gray-200 bg-white">
    <thead class="bg-gray-100 text-left">
      <tr>
        <th class="p-2 border">ID</th>
        <th class="p-2 border">Nombre</th>
        <th class="p-2 border">Teléfono</th>
        <th class="p-2 border">Email</th>
        <th class="p-2 border">Acciones</th>
      </tr>
    </thead>
    <tbody>
      @forelse($clients as $c)
      <tr>
        <td class="p-2 border">{{ $c->id }}</td>
        <td class="p-2 border">{{ $c->full_name }}</td>
        <td class="p-2 border">{{ $c->phone ?? '-' }}</td>
        <td class="p-2 border">{{ $c->email ?? '-' }}</td>
        <td class="p-2 border">
          <a class="text-blue-700" href="{{ route('clients.show',$c) }}">Ver</a> |
          <a class="text-amber-700" href="{{ route('clients.edit',$c) }}">Editar</a> |
          <form action="{{ route('clients.destroy',$c) }}" method="POST" class="inline"
                onsubmit="return confirm('¿Eliminar cliente #{{ $c->id }}?')">
            @csrf @method('DELETE')
            <button class="text-red-700">Borrar</button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="5" class="p-4 text-center text-gray-500">Sin registros</td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="mt-4">{{ $clients->links() }}</div>
</x-layout>
