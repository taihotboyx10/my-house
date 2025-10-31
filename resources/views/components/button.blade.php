@props([
    'type' => 'submit',
    'variant' => 'primary', // 'primary' (yellow bg, black text), 'secondary' (black bg, yellow text)
])

@php
    $baseClasses =
        'w-full inline-flex justify-center items-center px-4 py-2 border rounded-md shadow-sm text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2';
    $variantClasses = match ($variant) {
        'primary' => 'bg-theme-yellow border-transparent text-theme-black hover:bg-yellow-500 focus:ring-theme-yellow',
        'secondary' => 'bg-theme-black border-theme-yellow text-theme-yellow hover:bg-gray-700 hover:text-yellow-300 focus:ring-theme-yellow',
        default => 'bg-white border-theme-yellow text-theme-yellow hover:bg-theme-yellow hover:text-white focus:ring-white-yellow',
    };
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $baseClasses . ' ' . $variantClasses]) }}>
    {{-- スロット --}}
    {{ $slot }}
</button>
