@props(['headers' => []])

<div class="admin-table-shell hidden overflow-x-auto surface md:block">
  <table class="min-w-full text-sm">
    <thead class="text-left text-muted">
      <tr>
        @foreach($headers as $h)
          <th class="px-4 py-3.5">{{ $h }}</th>
        @endforeach
      </tr>
    </thead>
    <tbody>
      {{ $slot }}
    </tbody>
  </table>
</div>

{{-- Mobile: render children as cards --}}
<div class="grid gap-3 md:hidden">
  {{ $mobile ?? '' }}
</div>
