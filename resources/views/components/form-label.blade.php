@props([
    'for',
    'value',
    'required' => false
])

<label for="{{ $for }}" {{ $attributes->merge(['class' => 'block text-sm font-medium text-theme-yellow mb-1']) }}>
    {{-- ラベルテキスト --}}
    {{ $value ?? $slot }}
    {{-- 必須フィールドの場合、アスタリスクを表示 --}}
    @if ($required)
        <span class="text-theme-red">*</span>
    @endif
</label> 