<x-layout :title="'Editar marca #'.$brand->id">
  <form action="{{ route('brands.update',$brand) }}" method="POST" class="bg-white p-4 border rounded space-y-4">
    @csrf @method('PUT')
    @include('brands._form', ['brand' => $brand])
    <div class="flex gap-2">
      <button class="px-4 py-2 bg-amber-600 text-white rounded">Actualizar</button>
      <a href="{{ route('brands.show',$brand) }}" class="px-4 py-2 border rounded">Volver</a>
    </div>
  </form>
</x-layout>
