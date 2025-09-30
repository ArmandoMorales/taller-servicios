<x-layout :title="'Nuevo servicio'">
  <x-breadcrumb :items="[
    ['label'=>'Servicios','url'=>route('services.index')],
    ['label'=>'Nuevo']
  ]" />
  <x-alert />

  <x-card :title="'Nuevo servicio'">
    <form action="{{ route('services.store') }}" method="POST" class="space-y-4">
      @include('services._form', ['service'=>null])
      <div class="flex gap-2">
        <button class="px-4 py-2 bg-blue-600 text-white rounded">Guardar</button>
        <a href="{{ route('services.index') }}" class="px-4 py-2 rounded border">Cancelar</a>
      </div>
    </form>
  </x-card>
</x-layout>
