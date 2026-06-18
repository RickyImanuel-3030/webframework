@props(['title' => null, 'desc' => null])

<div {{ $attributes->merge(['class' => 'admin-card surface p-5 sm:p-6']) }}>
  @if($title)
    <div class="admin-card-title">{{ $title }}</div>
  @endif
  @if($desc)
    <div class="admin-card-desc text-sm text-muted">{{ $desc }}</div>
  @endif
  <div class="mt-4">
    {{ $slot }}
  </div>
</div>
