@props(['name' => null])

<div class="relative">
  <select
    @if($name) name="{{ $name }}" @endif
    {{ $attributes->merge(['class' => 'w-full appearance-none rounded-xl border px-3 py-2 pr-10 text-sm bg-[rgb(var(--surface))] border-[rgb(var(--border))] text-[rgb(var(--text))] focus:ring-2 focus:ring-[rgb(var(--focus))] focus:border-[rgb(var(--focus))]']) }}
  >
    {{ $slot }}
  </select>
  <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-muted" aria-hidden="true">
    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
  </span>
</div>
