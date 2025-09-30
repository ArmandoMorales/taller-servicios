@props(['title' => null, 'actions' => null])
<section class="bg-white border rounded shadow-sm mb-4">
  @if($title || $actions)
    <div class="border-b px-4 py-3 flex items-center justify-between">
      @if($title)<h3 class="font-semibold">{{ $title }}</h3>@endif
      @if($actions)<div class="space-x-2">{{ $actions }}</div>@endif
    </div>
  @endif
  <div class="p-4">
    {{ $slot }}
  </div>
</section>
