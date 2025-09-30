@csrf
<div class="grid md:grid-cols-2 gap-4">
  <label class="block">
    <span class="block text-sm">Nombre completo</span>
    <input name="full_name" class="w-full border p-2 rounded" value="{{ old('full_name', $technician->full_name ?? '') }}" required maxlength="100">
    @error('full_name')<div class="text-red-700 text-sm">{{ $message }}</div>@enderror
  </label>

  <label class="block">
    <span class="block text-sm">Email</span>
    <input type="email" name="email" class="w-full border p-2 rounded" value="{{ old('email', $technician->email ?? '') }}" required maxlength="100">
    @error('email')<div class="text-red-700 text-sm">{{ $message }}</div>@enderror
  </label>

  <label class="block md:col-span-2">
    <span class="block text-sm">Teléfono</span>
    <input name="phone" class="w-full border p-2 rounded" value="{{ old('phone', $technician->phone ?? '') }}" maxlength="25">
    @error('phone')<div class="text-red-700 text-sm">{{ $message }}</div>@enderror
  </label>
</div>
