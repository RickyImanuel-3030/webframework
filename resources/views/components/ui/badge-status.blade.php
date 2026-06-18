@props(['status'])

@php
  $map = [
    'draft' => ['Draft','bg-slate-200 text-slate-900 dark:bg-slate-800 dark:text-slate-100'],
    'submitted' => ['Submitted','bg-blue-200 text-blue-900 dark:bg-blue-950/70 dark:text-blue-100'],
    'review' => ['Review','bg-amber-200 text-amber-900 dark:bg-amber-950/70 dark:text-amber-100'],
    'revision' => ['Revision','bg-orange-200 text-orange-900 dark:bg-orange-950/70 dark:text-orange-100'],
    'published' => ['Published','bg-emerald-200 text-emerald-900 dark:bg-emerald-950/70 dark:text-emerald-100'],
    'archived' => ['Archived','bg-slate-300 text-slate-900 dark:bg-slate-700 dark:text-slate-100'],
  ];
  $k = is_object($status) ? $status->value : (string)$status;
  [$label,$cls] = $map[$k] ?? ['Unknown','bg-slate-200 text-slate-900 dark:bg-slate-800 dark:text-slate-100'];
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $cls }}">
  {{ $label }}
</span>
