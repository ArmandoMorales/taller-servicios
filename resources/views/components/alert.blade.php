@if(session('ok'))
  <div class="mb-4 p-3 rounded bg-green-100 border border-green-300 text-sm">
    {{ session('ok') }}
  </div>
@endif

@if ($errors->any())
  <div class="mb-4 p-3 rounded bg-red-100 border border-red-300 text-sm">
    <div class="font-semibold mb-1">Corrige los siguientes errores:</div>
    <ul class="list-disc pl-5">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif
