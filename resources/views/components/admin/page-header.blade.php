@props([
  'title',
  'description' => null,
])

<section {{ $attributes->merge(['class' => 'admin-hero']) }}>
  <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div class="min-w-0">
      <div class="admin-hero-title">{{ $title }}</div>
      @if($description)
        <div class="admin-hero-text mt-2">{{ $description }}</div>
      @endif
    </div>

    @isset($actions)
      <div class="admin-page-header-actions flex w-full flex-col gap-2 sm:w-auto sm:flex-row sm:justify-end">
        {{ $actions }}
      </div>
    @endisset
  </div>
</section>
