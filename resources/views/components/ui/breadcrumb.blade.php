@props(['items' => []])

<nav aria-label="Breadcrumb" class="text-sm text-muted">
  <ol class="flex flex-wrap items-center gap-1">
    @foreach($items as $i => $it)
      <li class="flex items-center gap-1">
        @if($i > 0) <span aria-hidden="true">/</span> @endif
        @if(!empty($it['href']))
          <a class="hover:text-brand-600" href="{{ $it['href'] }}">{{ $it['label'] }}</a>
        @else
          <span class="text-[rgb(var(--text))]">{{ $it['label'] }}</span>
        @endif
      </li>
    @endforeach
  </ol>
</nav>
