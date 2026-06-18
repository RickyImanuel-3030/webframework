@extends('layouts.admin')

@section('title', $article->exists ? 'Edit Artikel - CMS' : 'Buat Artikel - CMS')

@push('head')
  @vite(['resources/js/ckeditor-article.js'])
@endpush

@section('content')
  @php
    $canUpdateArticle = $article->exists
      ? auth()->user()->can('update', $article)
      : auth()->user()->can('create', \App\Models\Article::class);
    $reviewOnly = $article->exists && ! $canUpdateArticle && auth()->user()->can('review', \App\Models\Article::class);
    $statusValue = $article->status?->value;
    $articleContentPreview = app(\App\Services\ArticleContentRenderer::class)->render(old('content_html', $article->content_html ?? ''));
  @endphp

  <x-admin.page-header
    :title="$article->exists ? ($reviewOnly ? 'Review artikel' : 'Edit artikel') : 'Buat artikel'"
    :description="$reviewOnly
      ? 'Mode review aktif. Reviewer dapat memproses workflow tanpa mengubah isi artikel.'
      : 'Gunakan editor visual. Konten tetap disanitasi di server sebelum disimpan.'"
  >
    @if($article->exists)
      <x-slot:actions>
        <a href="{{ route('admin.articles.preview', $article) }}" target="_blank" rel="noopener" class="w-full sm:w-auto">
          <x-ui.button class="w-full sm:w-auto" variant="secondary">Preview publik</x-ui.button>
        </a>
      </x-slot:actions>
    @endif
  </x-admin.page-header>

  <div class="mt-4 grid gap-4 xl:grid-cols-3">
    <div class="xl:col-span-2 surface p-4 sm:p-5">
      <form id="article-main-form" method="post" action="{{ $article->exists ? route('admin.articles.update',$article) : route('admin.articles.store') }}" enctype="multipart/form-data" class="grid gap-3">
        @csrf
        @if($article->exists) @method('PUT') @endif
        <input type="hidden" name="publish_now" id="publish_now_input" value="0">

        <fieldset class="grid gap-3" @disabled($reviewOnly)>
          <div>
            <label class="text-sm font-semibold">Judul</label>
            <x-ui.input name="title" required maxlength="190" :value="$article->title" />
            @error('title')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
          </div>

          <div>
            <label class="text-sm font-semibold">Excerpt</label>
            <textarea name="excerpt" maxlength="400"
              class="w-full rounded-xl border px-3 py-2 text-sm bg-[rgb(var(--surface))] border-[rgb(var(--border))] text-[rgb(var(--text))] focus:ring-2 focus:ring-[rgb(var(--focus))] focus:border-[rgb(var(--focus))]">{{ old('excerpt', $article->excerpt) }}</textarea>
            @error('excerpt')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
          </div>

          <div class="grid md:grid-cols-2 gap-3">
            <div>
              <label class="text-sm font-semibold">Kategori</label>
              <x-ui.select name="category_id" required>
                @foreach($categories as $c)
                  <option value="{{ $c->id }}" @selected(old('category_id', $article->category_id) == $c->id)>{{ $c->name }}</option>
                @endforeach
              </x-ui.select>
              @error('category_id')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
            </div>
            <div>
              <label class="text-sm font-semibold">Cover Image Path</label>
              <x-ui.input name="cover_image_path" placeholder="storage/public/..." :value="$article->cover_image_path" />
              @error('cover_image_path')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
            </div>
            <div>
              <label class="text-sm font-semibold">Upload Cover Image (opsional)</label>
              <input
                type="file"
                name="cover_image_file"
                accept="image/*"
                class="w-full rounded-xl border px-3 py-2 text-sm bg-[rgb(var(--surface))] border-[rgb(var(--border))] text-[rgb(var(--text))]"
              >
              @error('cover_image_file')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
              <div class="text-xs text-muted mt-1">Jika file dipilih, path cover akan terisi otomatis dari hasil upload.</div>
            </div>
          </div>

          <div>
            <label class="text-sm font-semibold">Isi Berita</label>
            @if($reviewOnly)
              <div class="prose dark:prose-invert max-w-none rounded-xl border px-4 py-4 bg-[rgb(var(--surface))] border-[rgb(var(--border))]">
                {!! $articleContentPreview !!}
              </div>
            @else
              <textarea
                id="content_html"
                name="content_html"
                rows="14"
                class="hidden w-full rounded-xl border px-3 py-2 text-sm bg-[rgb(var(--surface))] border-[rgb(var(--border))] text-[rgb(var(--text))] focus:ring-2 focus:ring-[rgb(var(--focus))] focus:border-[rgb(var(--focus))]"
              >{{ old('content_html', $article->content_html) }}</textarea>
              <div id="editor" data-target="#content_html" class="rounded-xl border border-[rgb(var(--border))] bg-[rgb(var(--surface))] text-[rgb(var(--text))] p-2"></div>
            @endif
            @error('content_html')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
            <div class="text-xs text-muted mt-2">
              @if($reviewOnly)
                Reviewer hanya membaca isi artikel pada layar ini.
              @else
                Editor visual aktif penuh untuk isi berita, termasuk ukuran font, numbering huruf, gambar, tabel, dan embed video dari tautan.
              @endif
            </div>
          </div>

          <div>
            <label class="text-sm font-semibold">Tag</label>
            <div class="grid md:grid-cols-2 gap-2">
              @foreach($tags as $t)
                <label class="flex items-center gap-2 text-sm">
                  <input type="checkbox" name="tag_ids[]" value="{{ $t->id }}"
                    @checked(in_array($t->id, old('tag_ids', $article->tags->pluck('id')->all() ?? []))) />
                  <span>#{{ $t->name }}</span>
                </label>
              @endforeach
            </div>
          </div>

          <div class="grid md:grid-cols-2 gap-3">
            <label class="flex items-center gap-2 text-sm">
              <input type="checkbox" name="is_breaking" value="1" @checked(old('is_breaking', $article->is_breaking)) />
              <span>Breaking</span>
            </label>
            <label class="flex items-center gap-2 text-sm">
              <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $article->is_featured)) />
              <span>Featured</span>
            </label>
          </div>

          <hr class="my-2" style="border-color: rgb(var(--border));">

          <div class="font-bold">SEO Artikel</div>
          <div class="grid gap-3">
            <div>
              <label class="text-sm font-semibold">SEO Title</label>
              <x-ui.input name="seo_title" maxlength="190" :value="$article->seo_title" />
            </div>
            <div>
              <label class="text-sm font-semibold">SEO Description</label>
              <textarea name="seo_desc" maxlength="300"
                class="w-full rounded-xl border px-3 py-2 text-sm bg-[rgb(var(--surface))] border-[rgb(var(--border))] text-[rgb(var(--text))] focus:ring-2 focus:ring-[rgb(var(--focus))] focus:border-[rgb(var(--focus))]">{{ old('seo_desc', $article->seo_desc) }}</textarea>
            </div>
            <div>
              <label class="text-sm font-semibold">Canonical URL (optional)</label>
              <x-ui.input name="canonical_url" maxlength="500" :value="$article->canonical_url" />
            </div>
          </div>
        </fieldset>

        @if($canUpdateArticle)
          <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-center">
            <x-ui.button type="submit">{{ $article->exists ? 'Simpan' : 'Buat' }}</x-ui.button>

            @if($article->exists)
              <label class="flex items-center gap-2 text-sm text-muted sm:ml-3">
                <input type="checkbox" name="regenerate_slug" value="1">
                Regenerate slug (akan 301 dari slug lama)
              </label>
            @endif
          </div>
        @endif
      </form>
    </div>

    <aside class="surface admin-workflow-panel self-start">
      <div class="font-bold">Workflow</div>

      @if($article->exists)
        <div class="admin-workflow-status">
          <div class="text-sm font-semibold">Status</div>
          <x-ui.badge-status :status="$article->status" />
        </div>

        <div class="admin-workflow-actions">
          @can('submit', $article)
            <form method="post" action="{{ route('admin.articles.submit',$article) }}" class="admin-workflow-action">
              @csrf
              <x-ui.button class="admin-workflow-btn" type="submit">Submit</x-ui.button>
            </form>
          @endcan

          @can('review', \App\Models\Article::class)
            @if(in_array($statusValue, ['submitted', 'revision'], true))
              <form method="post" action="{{ route('admin.articles.startReview',$article) }}" class="admin-workflow-action">
                @csrf
                <x-ui.button class="admin-workflow-btn" type="submit">Start Review</x-ui.button>
              </form>
            @endif

            @if($statusValue === 'review')
              <form method="post" action="{{ route('admin.articles.requestRevision',$article) }}" class="admin-workflow-action admin-workflow-revision-form">
                @csrf
                <textarea name="note" required maxlength="1000"
                  class="admin-workflow-textarea"
                  placeholder="Catatan revisi (wajib)..."></textarea>
                <x-ui.button class="admin-workflow-btn" type="submit">Request Revision</x-ui.button>
              </form>
            @endif
          @endcan

          @can('publish', \App\Models\Article::class)
            <x-ui.button
              class="admin-workflow-btn"
              type="button"
              id="publish-now-btn"
            >
              Publish
            </x-ui.button>
            <div class="admin-workflow-note">Publish akan menyimpan perubahan isi berita dan gambar terlebih dahulu.</div>
          @endcan

          @can('archive', \App\Models\Article::class)
            <form method="post" action="{{ route('admin.articles.archive',$article) }}" onsubmit="return confirm('Arsipkan artikel?')" class="admin-workflow-action">
              @csrf
              <x-ui.button class="admin-workflow-btn" variant="danger" type="submit">Archive</x-ui.button>
            </form>
          @endcan
        </div>

        <hr style="border-color: rgb(var(--border));">

        <div>
          <div class="font-bold">History Status</div>
          <div class="admin-workflow-history">
            @foreach($article->statusHistory()->latest()->take(10)->get() as $h)
              <div class="surface admin-workflow-history-item">
                <div class="text-xs text-muted">{{ $h->created_at->format('d M Y H:i') }}</div>
                <div class="mt-1"><x-ui.badge-status :status="$h->from_status" /> -> <x-ui.badge-status :status="$h->to_status" /></div>
                @if($h->note)<div class="mt-1 text-xs text-muted">{{ $h->note }}</div>@endif
              </div>
            @endforeach
          </div>
        </div>
      @else
        <div class="text-sm text-muted">Simpan dulu untuk memakai workflow.</div>
      @endif

      <hr style="border-color: rgb(var(--border));">
      <div class="text-xs text-muted">
        Semua perubahan status dilakukan melalui service layer, DB transaction, dan audit log.
      </div>
    </aside>
  </div>

  <script>
    window.addEventListener('DOMContentLoaded', async () => {
      const reviewOnly = @json($reviewOnly);
      const mainForm = document.getElementById('article-main-form');
      const publishBtn = document.getElementById('publish-now-btn');
      const publishInput = document.getElementById('publish_now_input');
      let editorInstance = null;

      const syncEditorValue = () => {
        if (typeof editorInstance?.getData !== 'function') return;
        const textarea = document.querySelector('#content_html');
        if (textarea) textarea.value = editorInstance.getData();
      };

      const submitMainForm = () => {
        if (!mainForm) return;
        syncEditorValue();

        if (typeof mainForm.requestSubmit === 'function') {
          mainForm.requestSubmit();
          return;
        }

        if (typeof mainForm.reportValidity === 'function' && !mainForm.reportValidity()) {
          return;
        }

        mainForm.submit();
      };

      if (mainForm && publishBtn && publishInput) {
        publishBtn.addEventListener('click', () => {
          const ok = window.confirm('Simpan perubahan lalu publish artikel sekarang?');
          if (!ok) return;
          publishInput.value = '1';
          submitMainForm();
        });

        mainForm.addEventListener('submit', () => {
          syncEditorValue();
        });
      }

      if (reviewOnly) return;

      const textarea = document.querySelector('#content_html');
      const editorHost = document.querySelector('#editor');
      if (!textarea || !editorHost || !window.initCkeditorArticle) return;

      try {
        editorInstance = await window.initCkeditorArticle('#editor', textarea.value || '');
      } catch (e) {
        editorHost.classList.add('hidden');
        textarea.classList.remove('hidden');
      }
    });
  </script>
@endsection
