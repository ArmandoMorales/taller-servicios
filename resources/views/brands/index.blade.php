<x-layout :title="'Marcas'">
  <div class="flex justify-between items-center mb-4">
    <h2 class="text-xl font-semibold">Marcas</h2>
    <a href="{{ route('brands.create') }}" class="px-3 py-2 bg-blue-600 text-white rounded">Nueva</a>
  </div>
  <table class="w-full border bg-white">
    <thead class="bg-gray-100 text-left">
      <tr>
        <th class="p-2 border">ID</th>
        <th class="p-2 border">Nombre</th>
        <th class="p-2 border">Acciones</th>
      </tr>
    </thead>
    <tbody>
      @forelse($brands as $b)
      <tr>
        <td class="p-2 border">{{ $b->id }}</td>
        <td class="p-2 border">{{ $b->name }}</td>
        <td class="p-2 border">
          <a class="text-blue-700" href="{{ route('brands.show',$b) }}">Ver</a> |
          <a class="text-amber-700" href="{{ route('brands.edit',$b) }}">Editar</a> |
          <form action="{{ route('brands.destroy',$b) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar marca #{{ $b->id }}?')">
            @csrf @method('DELETE') <button class="text-red-700">Borrar</button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="3" class="p-4 text-center text-gray-500">Sin registros</td></tr>
      @endforelse
    </tbody>
  </table>
  <div class="mt-4">{{ $brands->links() }}</div>
</x-layout>
