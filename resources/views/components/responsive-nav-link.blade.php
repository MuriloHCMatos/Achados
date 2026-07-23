@props(['active'])

@php
    $classes = ($active ?? false)
        ? 'flex w-full items-center rounded-xl bg-blue-50 px-3 py-2.5 text-sm font-semibold text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500'
        : 'flex w-full items-center rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
