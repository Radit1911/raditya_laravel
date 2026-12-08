@props(['kondisi'])

@php
    $isNg = $kondisi === 'NG';
@endphp

<span class="badge {{ $isNg ? 'badge-ng' : 'badge-ok' }}">
    @if ($isNg)
        <span class="relative flex h-1.5 w-1.5">
            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-danger-500 opacity-75"></span>
            <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-danger-500"></span>
        </span>
    @else
        <x-icon name="check" class="h-3 w-3" />
    @endif
    {{ $kondisi }}
</span>
