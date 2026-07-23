@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'mt-2 space-y-1 text-sm font-medium text-red-600']) }}>
        @foreach ((array) $messages as $message)
            <li class="flex gap-1.5">
                <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86l-7.47 12.5A2 2 0 0 0 4.53 19.5h14.94a2 2 0 0 0 1.71-3.14l-7.47-12.5a2 2 0 0 0-3.42 0Z" /></svg>
                <span>{{ $message }}</span>
            </li>
        @endforeach
    </ul>
@endif
