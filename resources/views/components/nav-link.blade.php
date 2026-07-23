@props(['active'])

@php
    $classes = ($active ?? false)
        ? 'inline-flex items-center rounded-lg bg-blue-50 px-3 py-2 text-sm font-semibold text-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500'
        : 'inline-flex items-center rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
