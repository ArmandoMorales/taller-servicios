@csrf
<div class="grid md:grid-cols-2 gap-4">
  <label class="block">
    <span class="block text-sm">Cliente</span>
    <select name="client_id" class="w-full border p-2 rounded" required>
      <option value="">-- seleccione --</option>
      @foreach($clients as $c)
        <option value="{{ $c->id }}" @selected(old('client_id', $device->client_id ?? '')==$c->id)>
          {{ $c->full_name }}
        </option>
      @endforeach
    </select>
    @error('client_id')<div class="text-red-700 text-sm">{{ $message }}</div>@enderror
  </label>

  <label class="block">
    <span class="block text-sm">Marca</span>
    <select name="brand_id" class="w-full border p-2 rounded" required>
      <option value="">-- seleccione --</option>
      @foreach($brands as $b)
        <option value="{{ $b->id }}" @selected(old('brand_id', $device->brand_id ?? '')==$b->id)>
          {{ $b->name }}
        </option>
      @endforeach
    </select>
    @error('brand_id')<div class="text-red-700 text-sm">{{ $message }}</div>@enderror
  </label>

  <label class="block">
    <span class="block text-sm">Tipo</span>
    <select name="type" class="w-full border p-2 rounded" required>
      @foreach($types as $t)
        <option value="{{ $t }}" @selected(old('type', $device->type ?? '')==$t)>{{ ucfirst($t) }}</option>
      @endforeach
    </select>
    @error('type')<div class="text-red-700 text-sm">{{ $message }}</div>@enderror
  </label>

  <label class="block">
    <span class="block text-sm">Modelo</span>
    <input type="text" name="model" class="w-full border p-2 rounded"
           value="{{ old('model', $device->model ?? '') }}" maxlength="80">
    @error('model')<div class="text-red-700 text-sm">{{ $message }}</div>@enderror
  </label>

  <label class="block">
    <span class="block text-sm">Serie</span>
    <input type="text" name="serial_number" class="w-full border p-2 rounded"
           value="{{ old('serial_number', $device->serial_number ?? '') }}" maxlength="120">
    @error('serial_number')<div class="text-red-700 text-sm">{{ $message }}</div>@enderror
  </label>

  <label class="block md:col-span-2">
    <span class="block text-sm">Notas</span>
    <textarea name="notes" class="w-full border p-2 rounded">{{ old('notes', $device->notes ?? '') }}</textarea>
    @error('notes')<div class="text-red-700 text-sm">{{ $message }}</div>@enderror
  </label>
</div>
