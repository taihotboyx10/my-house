<x-app-layout title="Login">
    <x-slot name="head">
        {{-- ログインページ専用の追加ヘッドコンテンツがあればここに追加 --}}
    </x-slot>

    <x-card class="text-center">
        {{-- タイトル --}}
        <h1 class="text-3xl font-bold text-theme-yellow mb-2">Login</h1>
        {{-- サブタイトル --}}
        <p class="text-theme-white mb-6">Welcome to tai house</p>

        {{-- ログインフォーム --}}
        <form method="POST" action="{{ route('login') }}" class="space-y-6" novalidate>
            @csrf

            {{-- Eメール入力フィールド --}}
            <x-form-input 
                type="email" 
                name="email" 
                id="email" 
                label="Email" 
                value="{{ old('email') }}" 
                required 
                autofocus 
                placeholder="your@example.com"
            />

            {{-- パスワード入力フィールド --}}
            <x-form-input 
                type="password" 
                name="password" 
                id="password" 
                label="Password" 
                required 
                placeholder="Password"
            >
                <x-slot name="append">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5">
                        <svg class="h-6 w-6 text-theme-yellow cursor-pointer" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" onclick="togglePasswordVisibility('password', this)">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-.274.49-.563.96-.868 1.407M1.001 12.748A17.49 17.49 0 0012 20.5c4.131 0 7.838-1.52 10.235-4.012M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                </x-slot>
            </x-form-input>

            {{-- 「記憶する」チェックボックス --}}
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox"
                        class="h-4 w-4 text-theme-yellow border-theme-dark-gray rounded focus:ring-theme-yellow"
                        {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember" class="ml-2 block text-sm text-theme-white">
                        Remember me
                    </label>
                </div>
            </div>

            {{-- ログインボタン --}}
            <x-button type="submit" variant="primary">
                Login
            </x-button>
        </form>
    </x-card>
</x-app-layout>
