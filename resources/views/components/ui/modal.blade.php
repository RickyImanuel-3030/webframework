@props(['id'])

<div x-data="{ open:false }" x-cloak>
  <div @open-modal.window="if($event.detail === '{{ $id }}') open=true" @close-modal.window="open=false">
    <template x-if="open">
      <div class="fixed inset-0 z-40">
        <div class="absolute inset-0 bg-black/50" @click="open=false" aria-hidden="true"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
          <div class="surface w-full max-w-xl p-4">
            <div class="flex items-center justify-between">
              <div class="font-bold">{{ $title ?? 'Modal' }}</div>
              <button @click="open=false" aria-label="Close">
                <x-ui.button variant="ghost">Tutup</x-ui.button>
              </button>
            </div>
            <div class="mt-3">
              {{ $slot }}
            </div>
          </div>
        </div>
      </div>
    </template>
  </div>
</div>
