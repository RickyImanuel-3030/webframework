@extends('layouts.admin')

@section('title','Dashboard – CMS')

@section('content')
  @php
    $articleTotal = collect($byStatus)->sum();
    $viewsTotal = collect($views7d)->sum(fn ($row) => (int) $row->total);
    $authorLead = $topAuthors->first();
  @endphp

  <x-admin.page-header title="Ringkasan newsroom hari ini" description="Pantau alur artikel, performa baca, dan kontributor paling aktif dari satu tampilan yang lebih ringkas.">
    <x-slot:actions>
      <div class="admin-kpi-grid w-full max-w-3xl">
        <div class="admin-kpi-card">
          <div class="admin-kpi-label">Total artikel</div>
          <div class="admin-kpi-value">{{ number_format($articleTotal) }}</div>
        </div>
        <div class="admin-kpi-card">
          <div class="admin-kpi-label">Views 7 hari</div>
          <div class="admin-kpi-value">{{ number_format($viewsTotal) }}</div>
        </div>
        <div class="admin-kpi-card">
          <div class="admin-kpi-label">Top author</div>
          <div class="admin-kpi-value text-xl">{{ $authorLead?->name ?? 'Belum ada' }}</div>
        </div>
      </div>
    </x-slot:actions>
  </x-admin.page-header>

  <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
    <x-ui.card title="Artikel per Status">
      <div class="grid gap-2 text-sm">
        @foreach($byStatus as $s => $c)
          <div class="flex items-center justify-between">
            <x-ui.badge-status :status="$s" />
            <span class="font-semibold">{{ $c }}</span>
          </div>
        @endforeach
      </div>
    </x-ui.card>

    <x-ui.card title="Views 7 Hari" desc="Agregasi harian (performant)">
      <div class="grid gap-1 text-sm">
        @php $total = 0; @endphp
        @foreach($views7d as $row)
          @php $total += (int)$row->total; @endphp
          <div class="flex items-center justify-between text-muted">
            <span>{{ \Illuminate\Support\Carbon::parse($row->viewed_date)->format('d M') }}</span>
            <span class="font-semibold text-[rgb(var(--text))]">{{ number_format($row->total) }}</span>
          </div>
        @endforeach
        <div class="mt-2 border-t pt-2 flex items-center justify-between" style="border-color: rgb(var(--border));">
          <span class="text-muted">Total</span>
          <span class="font-extrabold">{{ number_format($total) }}</span>
        </div>
      </div>
    </x-ui.card>

    <x-ui.card title="Top Kategori / Tag / Author">
      <div class="text-sm">
        <div class="font-semibold">Top Kategori</div>
        <div class="mt-1 text-muted">
          @foreach($topCategories as $c) <div>{{ $c->name }} ({{ $c->total }})</div> @endforeach
        </div>
        <div class="font-semibold mt-3">Top Tag</div>
        <div class="mt-1 text-muted">
          @foreach($topTags as $t) <div>{{ $t->name }} ({{ $t->total }})</div> @endforeach
        </div>
        <div class="font-semibold mt-3">Top Author</div>
        <div class="mt-1 text-muted">
          @foreach($topAuthors as $u) <div>{{ $u->name }} ({{ $u->total }})</div> @endforeach
        </div>
      </div>
    </x-ui.card>
  </div>
@endsection
