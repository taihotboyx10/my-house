@props([
    'href' => '#', // リンク先 (必須)
    'variant' => 'primary', // 'primary' (黄色の背景、黒のテキスト), 'secondary' (黒の背景、黄色のテキスト)
])

@php
    $baseClasses =
        'w-full inline-flex justify-center items-center px-4 py-2 border rounded-md shadow-sm text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 transition ease-in-out duration-150'; // buttonコンポーネントの基本クラスに合わせる
    $variantClasses = match ($variant) {
        'primary' => 'bg-theme-yellow border-transparent text-theme-black hover:bg-yellow-500 focus:ring-theme-yellow',
        'secondary'
            => 'bg-theme-black border-theme-yellow text-theme-yellow hover:bg-gray-700 hover:text-yellow-300 focus:ring-theme-yellow',
        default => 'bg-theme-yellow border-transparent text-theme-black hover:bg-yellow-500 focus:ring-theme-yellow',
    };
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $baseClasses . ' ' . $variantClasses]) }}>
    {{-- スロット --}}
    {{ $slot }}
</a> 