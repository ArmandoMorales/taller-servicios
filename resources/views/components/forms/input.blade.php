@props(['name','label'=>null,'type'=>'text','value'=>null,'required'=>false,'attrs'=>[]])
<label class="block">
  <span class="block text-sm">{{ $label ?? ucfirst($name) }}</span>
  <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}"
         @required($required)
         {{ $attributes->merge(['class'=>'w-full border p-2 rounded']) }}>
  @error($name)<div class="text-red-700 text-xs mt-1">{{ $message }}</div>@enderror
</label>
