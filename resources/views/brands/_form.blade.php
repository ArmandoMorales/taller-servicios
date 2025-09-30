@csrf
<label class="block">
  <span class="block text-sm">Nombre de la marca</span>
  <input name="name" class="w-full border p-2 rounded" value="{{ old('name', $brand->name ?? '') }}" required maxlength="80">
  @error('name')<div class="text-red-700 text-sm">{{ $message }}</div>@enderror
</label>
