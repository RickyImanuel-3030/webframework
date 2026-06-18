@props(['type' => 'text', 'name' => null, 'value' => null])

<input
  type="{{ $type }}"
  @if($name) name="{{ $name }}" @endif
  value="{{ old($name, $value) }}"
  {{ $attributes->merge(['class' => 'w-full rounded-xl border px-3 py-2 text-sm bg-[rgb(var(--surface))] border-[rgb(var(--border))] text-[rgb(var(--text))] focus:ring-2 focus:ring-[rgb(var(--focus))] focus:border-[rgb(var(--focus))]']) }}
/>
