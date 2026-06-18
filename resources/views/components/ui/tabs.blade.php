@props(['tabs' => [], 'active' => null])

<div class="admin-tabs overflow-x-auto pb-1">
  <div class="flex min-w-max gap-2">
    @foreach($tabs as $t)
      @php $isActive = ($active === $t['key']); @endphp
      <a href="{{ $t['href'] }}"
         class="admin-tab-item whitespace-nowrap {{ $isActive ? 'is-active' : '' }}">
        {{ $t['label'] }}
      </a>
    @endforeach
  </div>
</div>
