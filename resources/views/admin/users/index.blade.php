@extends('layouts.admin')

@section('title', 'Users/Roles - CMS')

@section('content')
  <x-admin.page-header title="Users, roles, dan permissions" description="Kelola akses pengguna dengan tampilan yang lebih tenang dan mudah dipindai. Semua perubahan tetap tunduk pada audit trail." />

  <div class="grid gap-4">
    @foreach($users as $u)
      <div class="surface p-5">
        <div class="flex flex-wrap items-start justify-between gap-3">
          <div>
            <div class="font-semibold">{{ $u->name }} <span class="text-xs text-muted">({{ $u->email }})</span></div>
            <div class="break-words text-xs text-muted">Roles: {{ $u->roles->pluck('name')->join(', ') ?: '-' }}</div>
            <div class="break-words text-xs text-muted">Direct perms: {{ $u->permissions->pluck('name')->join(', ') ?: '-' }}</div>
          </div>
        </div>

        @canany(['roles.manage', 'permissions.manage'])
          <div class="mt-4 grid gap-3 xl:grid-cols-2">
            @can('roles.manage')
              <form method="post" action="{{ route('admin.users.roles.sync', $u) }}" class="surface p-4">
                @csrf
                <div class="font-semibold">Sync Roles</div>
                <div class="mt-3 grid gap-2 text-sm">
                  @foreach($roles as $r)
                    <label class="flex items-center gap-2">
                      <input type="checkbox" name="roles[]" value="{{ $r->name }}" @checked($u->hasRole($r->name)) />
                      <span>{{ $r->name }}</span>
                    </label>
                  @endforeach
                </div>
                <x-ui.button type="submit" variant="secondary" class="mt-4">Simpan Roles</x-ui.button>
              </form>
            @endcan

            @can('permissions.manage')
              <form method="post" action="{{ route('admin.users.permissions.sync', $u) }}" class="surface p-4">
                @csrf
                <div class="font-semibold">Sync Direct Permissions</div>
                <div class="mt-3 grid gap-2 text-sm">
                  @foreach($permissions as $p)
                    <label class="flex items-center gap-2">
                      <input type="checkbox" name="permissions[]" value="{{ $p->name }}" @checked($u->hasDirectPermission($p->name)) />
                      <span>{{ $p->name }}</span>
                    </label>
                  @endforeach
                </div>
                <x-ui.button type="submit" variant="secondary" class="mt-4">Simpan Permissions</x-ui.button>
              </form>
            @endcan
          </div>
        @endcanany
      </div>
    @endforeach
  </div>

  <x-ui.pagination :paginator="$users" />
@endsection
