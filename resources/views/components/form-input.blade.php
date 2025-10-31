@props([
    'disabled' => false,
    'type' => 'text',
    'name',
    'id' => null,
    'value' => '',
    'label' => '',
    'append' => null,
    'required' => false,
])

@php
    $inputId = $id ?? $name;
    // 基本の入力クラス文字列を定義
    $inputClasses = 'w-full px-3 py-2 border border-theme-yellow rounded-md shadow-sm bg-theme-dark-gray text-theme-white focus:outline-none focus:ring-theme-yellow focus:border-theme-yellow sm:text-sm';
    // $append スロットにコンテンツがある場合、右パディングを追加
    if ($append) {
        $inputClasses .= ' pr-10'; // アイコン用のスペースを確保
    }
@endphp

<div class="mb-4">
    {{-- form-labelコンポーネントを使用 --}}
    @if ($label)
        <x-form-label :for="$inputId" :value="$label" :required="$required" />
    @endif
    {{-- 入力フィールドと追加コンテンツ（アイコンなど）のための相対コンテナ --}}
    <div class="relative">
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $inputId }}"
            value="{{ $value }}"
            {{ $disabled ? 'disabled' : '' }}
            {{ $required ? 'required' : '' }}
            {{ $attributes->except(['label', 'required'])->merge(['class' => $inputClasses]) }}
        >
        {{-- $append スロットのコンテンツをレンダリング --}}
        {{ $append ?? '' }}
    </div>
    {{-- エラーメッセージ --}}
    @error($name)
        <p class="mt-1 text-xs text-theme-red">{{ $message }}</p>
    @enderror
</div>
