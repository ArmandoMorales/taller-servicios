<x-layout :title="'Técnico #'.$technician->id">
  <div class="bg-white p-4 border rounded">
    <h3 class="font-semibold mb-2">Datos del técnico</h3>
    <ul class="text-sm space-y-1">
      <li><b>ID:</b> {{ $technician->id }}</li>
      <li><b>Nombre:</b> {{ $technician->full_name }}</li>
      <li><b>Email:</b> {{ $technician->email }}</li>
      <li><b>Teléfono:</b> {{ $technician->phone ?? '-' }}</li>
      <li><b>Creado:</b> {{ $technician->created_at?->format('Y-m-d H:i') ?? '-' }}</li>
      <li><b>Actualizado:</b> {{ $technician->updated_at?->format('Y-m-d H:i') ?? '-' }}</li>
    </ul>
    <div class="mt-4 flex gap-2">
      <a class="px-3 py-2 bg-amber-600 text-white rounded" href="{{ route('technicians.edit',$technician) }}">Editar</a>
      <a class="px-3 py-2 border rounded" href="{{ route('technicians.index') }}">Volver</a>
    </div>
  </div>
</x-layout>
