@props(['name','label'=>null,'value'=>null,'required'=>false])
<label class="block">
  <span class="block text-sm">{{ $label ?? ucfirst($name) }}</span>
  <textarea name="{{ $name }}" @required($required) class="w-full border p-2 rounded">{{ old($name, $value) }}</textarea>
  @error($name)<div class="text-red-700 text-xs mt-1">{{ $message }}</div>@enderror
</label>
