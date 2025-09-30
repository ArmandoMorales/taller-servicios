@props(['items' => []])
<nav class="text-sm text-gray-600 mb-4">
  <ol class="list-reset flex flex-wrap gap-2">
    @foreach($items as $i => $item)
      @if(!empty($item['url']) && $i < count($items)-1)
        <li>
          <a href="{{ $item['url'] }}" class="text-blue-700 hover:underline">{{ $item['label'] }}</a>
          <span class="mx-2">/</span>
        </li>
      @else
        <li class="text-gray-800 font-medium">{{ $item['label'] }}</li>
      @endif
    @endforeach
  </ol>
</nav>
