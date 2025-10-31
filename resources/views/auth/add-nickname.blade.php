<x-app-layout title="Add Nickname">
    <x-card class="text-center">
        {{-- タイトル --}}
        <h1 class="text-2xl font-bold text-theme-yellow mb-4">Add Your Nickname</h1>
        {{-- メッセージ --}}
        <p class="text-theme-white mb-6">Please add a nickname to continue.</p>

        {{-- ニックネーム追加フォーム --}}
        <form method="POST" action="{{ route('nickname.store') }}" class="space-y-6" novalidate>
            @csrf

            {{-- ニックネーム入力フィールド --}}
            <x-form-input type="text" name="nickname" id="nickname" label="Nickname"
                value="{{ old('nickname', auth()->user()->nickname) }}" autofocus
                placeholder="Your awesome nickname" required="true"/>

            {{-- 保存ボタン --}}
            <x-button type="submit" variant="primary">
                Save Nickname
            </x-button>
        </form>
    </x-card>
</x-app-layout>
