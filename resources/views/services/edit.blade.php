<x-layout :title="'Editar servicio #'.$service->id">
  <x-breadcrumb :items="[
    ['label'=>'Servicios','url'=>route('services.index')],
    ['label'=>'Servicio #'.$service->id,'url'=>route('services.show',$service)],
    ['label'=>'Editar']
  ]" />
  <x-alert />

  <x-card :title="'Editar servicio #'.$service->id">
    <form action="{{ route('services.update',$service) }}" method="POST" class="space-y-4">
      @csrf @method('PUT')
      @include('services._form', ['service'=>$service])
      <div class="flex gap-2">
        <button class="px-4 py-2 bg-amber-600 text-white rounded">Actualizar</button>
        <a href="{{ route('services.show',$service) }}" class="px-4 py-2 rounded border">Volver</a>
      </div>
    </form>
  </x-card>
</x-layout>
