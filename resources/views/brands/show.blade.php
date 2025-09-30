<x-layout :title="'Marca #'.$brand->id">
  <div class="bg-white p-4 border rounded">
    <h3 class="font-semibold mb-2">Datos de la marca</h3>
    <ul class="text-sm space-y-1">
      <li><b>ID:</b> {{ $brand->id }}</li>
      <li><b>Nombre:</b> {{ $brand->name }}</li>
      <li><b>Creada:</b> {{ $brand->created_at?->format('Y-m-d H:i') ?? '-' }}</li>
      <li><b>Actualizada:</b> {{ $brand->updated_at?->format('Y-m-d H:i') ?? '-' }}</li>
    </ul>
    <div class="mt-4 flex gap-2">
      <a class="px-3 py-2 bg-amber-600 text-white rounded" href="{{ route('brands.edit',$brand) }}">Editar</a>
      <a class="px-3 py-2 border rounded" href="{{ route('brands.index') }}">Volver</a>
    </div>
  </div>
</x-layout>
