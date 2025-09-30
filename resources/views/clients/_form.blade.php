@csrf
<div class="grid md:grid-cols-2 gap-4">
  <label class="block">
    <span class="block text-sm">Nombre completo</span>
    <input type="text" name="full_name" class="w-full border p-2 rounded"
           value="{{ old('full_name', $client->full_name ?? '') }}" required maxlength="100">
    @error('full_name')<div class="text-red-700 text-sm">{{ $message }}</div>@enderror
  </label>

  <label class="block">
    <span class="block text-sm">Teléfono</span>
    <input type="text" name="phone" class="w-full border p-2 rounded"
           value="{{ old('phone', $client->phone ?? '') }}" maxlength="25">
    @error('phone')<div class="text-red-700 text-sm">{{ $message }}</div>@enderror
  </label>

  <label class="block">
    <span class="block text-sm">Email</span>
    <input type="email" name="email" class="w-full border p-2 rounded"
           value="{{ old('email', $client->email ?? '') }}" maxlength="100">
    @error('email')<div class="text-red-700 text-sm">{{ $message }}</div>@enderror
  </label>

  <label class="block md:col-span-2">
    <span class="block text-sm">Dirección</span>
    <input type="text" name="address" class="w-full border p-2 rounded"
           value="{{ old('address', $client->address ?? '') }}" maxlength="255">
    @error('address')<div class="text-red-700 text-sm">{{ $message }}</div>@enderror
  </label>
</div>
