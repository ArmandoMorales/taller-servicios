@props(['name','label'=>null,'options'=>[],'value'=>null,'required'=>false])
<label class="block">
  <span class="block text-sm">{{ $label ?? ucfirst($name) }}</span>
  <select name="{{ $name }}" @required($required) class="w-full border p-2 rounded">
    <option value="">-- seleccione --</option>
    @foreach($options as $key => $text)
      <option value="{{ $key }}" @selected(old($name,$value)==$key)>{{ $text }}</option>
    @endforeach
  </select>
  @error($name)<div class="text-red-700 text-xs mt-1">{{ $message }}</div>@enderror
</label>
