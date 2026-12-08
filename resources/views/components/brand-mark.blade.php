@props(['class' => 'h-10'])

<span {{ $attributes->merge(['class' => 'inline-flex shrink-0 items-center justify-center ' . $class]) }}>
    <svg
        class="max-h-full w-auto max-w-full"
        width="241"
        height="44"
        viewBox="0 0 241 44"
        role="img"
        aria-label="PT Surtec Kariya Indonesia"
        xmlns="http://www.w3.org/2000/svg"
    >
        <svg x="0" y="0" width="44" height="44" viewBox="0 0 44 44">
            <image href="{{ asset('surtec-logo.png') }}" width="241" height="44" />
        </svg>
        <text
            x="52"
            y="29"
            fill="currentColor"
            class="text-black dark:text-white"
            font-family="Arial, Helvetica, sans-serif"
            font-size="20"
            font-weight="500"
            letter-spacing=".3"
        >SURTECKARIYA</text>
    </svg>
</span>