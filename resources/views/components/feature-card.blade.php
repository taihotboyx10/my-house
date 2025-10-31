@props([
    'feature' // Featureモデルのインスタンスを期待
])

@php
    // 「課題解決」機能カードかどうかを判定します。
    // 画像に表示されているテキスト「Resolve issues」と完全に一致するか確認します。
    // データベースに保存されている実際のf_nameに応じて、この条件を調整する必要があるかもしれません。
    $isResolveIssuesCard = $feature->f_name === 'Resolve issues';
    $tag = $isResolveIssuesCard ? 'a' : 'div';
    $linkAttributes = $isResolveIssuesCard ? 'href="' . route('issues.index') . '"' : '';
@endphp

<{{ $tag }} {!! $linkAttributes !!} 
    class="relative bg-opacity-50 bg-white rounded-lg shadow-md overflow-hidden group @if($isResolveIssuesCard) block hover:shadow-xl transition-shadow duration-300 @endif"
    style="background-image: url('{{ asset('storage/feature-bg-img/' . $feature->f_image_path) }}'); background-size: cover; background-position: center; min-height: 250px;"
    >
    {{-- カードのコンテンツコンテナ --}}
    <div class="p-4 flex flex-col justify-center items-center h-full bg-black bg-opacity-30 group-hover:bg-opacity-50 transition-all duration-300">
        {{-- 機能名 --}}
        <div class="bg-white p-1 rounded-md shadow">
            <h3 class="text-xl font-semibold text-theme-yellow text-center">{{ $feature->f_name }}</h3>
        </div>
    </div>
    {{-- ホバー時に説明を表示するツールチップ --}}
    @if($feature->f_desc)
    <div class="absolute inset-x-0 bottom-0 mb-2 px-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10">
        <div class="bg-theme-black text-theme-white text-xs rounded-md p-2 shadow-lg text-center">
            {{ $feature->f_desc }}
        </div>
    </div>
    @endif
</{{ $tag }}> 