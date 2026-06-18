@props([
  'variant' => 'primary', // primary|secondary|ghost|danger
  'type' => 'button',
])

@php
  $base = 'btn-ui inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2';
  $ring = 'focus-visible:ring-[rgb(var(--focus))] focus-visible:ring-offset-[rgb(var(--surface))]';
  $variants = [
    'primary' => 'btn-mesh-primary',
    'secondary' => 'btn-ui-secondary',
    'ghost' => 'btn-ui-ghost',
    'danger' => 'btn-mesh-danger',
  ];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $base.' '.$ring.' '.($variants[$variant] ?? $variants['primary'])]) }}>
  {{ $slot }}
</button>
