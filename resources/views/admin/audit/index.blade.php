@extends('layouts.admin')

@section('title', 'Audit Logs - CMS')

@section('content')
  <x-admin.page-header title="Audit logs" description="Telusuri jejak perubahan workflow dan event keamanan dari satu tampilan investigasi yang lebih rapi.">
    <x-slot:actions>
      <form method="get" class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
        <x-ui.input name="q" placeholder="Cari action/entity..." :value="$q" />
        <x-ui.button class="w-full sm:w-auto" type="submit" variant="secondary">Cari</x-ui.button>
      </form>
    </x-slot:actions>
  </x-admin.page-header>

  <div class="mt-4">
    <x-ui.table :headers="['Waktu', 'Actor', 'Action', 'Entity', 'Meta']">
      @foreach($logs as $l)
        <tr class="border-t" style="border-color: rgb(var(--border));">
          <td class="px-4 py-3 text-xs text-muted">{{ $l->created_at->format('d M Y H:i:s') }}</td>
          <td class="px-4 py-3 text-sm">{{ $l->displayActor() }}</td>
          <td class="px-4 py-3 text-sm font-semibold">{{ $l->displayAction() }}</td>
          <td class="px-4 py-3 text-xs text-muted">{{ $l->displayEntity() }}</td>
          <td class="break-all px-4 py-3 text-xs text-muted">{{ $l->displayMeta() }}</td>
        </tr>
      @endforeach

      @slot('mobile')
        @foreach($logs as $l)
          <div class="surface p-4">
            <div class="text-xs text-muted">{{ $l->created_at->format('d M Y H:i:s') }}</div>
            <div class="mt-1 font-semibold">{{ $l->displayAction() }}</div>
            <div class="text-xs text-muted">Actor: {{ $l->displayActor() }}</div>
            <div class="text-xs text-muted">Entity: {{ $l->displayEntity() }}</div>
            <div class="mt-2 break-all text-xs text-muted">{{ $l->displayMeta() }}</div>
          </div>
        @endforeach
      @endslot
    </x-ui.table>
  </div>
@endsection
