@props(['paginator'])

@if ($paginator->hasPages())
  <nav class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between" role="navigation" aria-label="Pagination Navigation">
    <div class="flex flex-wrap gap-2">
      @if ($paginator->onFirstPage())
        <span class="px-3 py-2 rounded-xl text-sm border border-[rgb(var(--border))] text-muted">Prev</span>
      @else
        <a class="px-3 py-2 rounded-xl text-sm border border-[rgb(var(--border))] hover:text-brand-600" href="{{ $paginator->previousPageUrl() }}" rel="prev">Prev</a>
      @endif

      @if ($paginator->hasMorePages())
        <a class="px-3 py-2 rounded-xl text-sm border border-[rgb(var(--border))] hover:text-brand-600" href="{{ $paginator->nextPageUrl() }}" rel="next">Next</a>
      @else
        <span class="px-3 py-2 rounded-xl text-sm border border-[rgb(var(--border))] text-muted">Next</span>
      @endif
    </div>
    <div class="text-sm text-muted sm:text-right">
      Hal {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
    </div>
  </nav>
@endif
