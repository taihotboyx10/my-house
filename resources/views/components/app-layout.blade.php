<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? __('messages.site_title') }}</title>

    {{-- Viteを使用してCSSとJSを読み込む --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Tailwind CDN and config are still here, they should ideally be removed if Vite + tailwind.config.js is fully working --}}
    {{-- Consider removing this section if your Vite setup handles Tailwind CSS properly --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'theme-yellow': '#FFD700',
                        'theme-black': '#000000',
                        'theme-light-gray': '#f3f4f6',
                        'theme-dark-gray': '#333333',
                        'theme-white': '#FFFFFF',
                        'theme-red': '#FF0000',
                    }
                }
            }
        }
    </script>

    {{-- カスタムヘッドスロット --}}
    {{ $head ?? '' }}
</head>

<body class="bg-theme-light-gray flex flex-col min-h-screen">
    {{-- Global Header --}}
    @auth {{-- ヘッダーは認証済みのユーザーにのみ表示されます --}}
    <header class="bg-theme-black shadow fixed top-0 left-0 right-0 z-50 h-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                {{-- 左側のロゴやタイトル --}}
                <div>
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-theme-yellow">
                        {{ __('messages.site_title') }}
                    </a>
                </div>

                {{-- 右側のユーザー情報とドロップダウン --}}
                <div class="flex items-center">
                    {{-- 言語選択ドロップダウン --}}
                    <div class="relative mr-4">
                        <button type="button"
                            class="flex items-center text-sm font-medium text-theme-white hover:text-theme-yellow focus:outline-none"
                            data-dropdown-toggle="language-dropdown-panel">
                            <span>{{ config('app.available_locales')[App::getLocale()] }}</span>
                            <svg class="ml-1 h-5 w-5 text-theme-yellow" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div id="language-dropdown-panel"
                            class="absolute right-0 mt-2 w-48 bg-theme-white rounded-md shadow-lg py-1 ring-1 ring-theme-black ring-opacity-5 z-50 hidden">
                            @foreach (config('app.available_locales') as $localeCode => $localeName)
                                @if ($localeCode !== App::getLocale())
                                    <a href="{{ route('language.set', $localeCode) }}"
                                        class="block px-4 py-2 text-sm text-theme-dark-gray hover:bg-theme-light-gray hover:text-theme-black">
                                        {{ $localeName }}
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="relative">
                        <button type="button"
                            class="flex items-center text-sm font-medium text-theme-white hover:text-theme-yellow focus:outline-none"
                            data-dropdown-toggle="user-dropdown-panel">
                            <span>{{ __('messages.welcome', ['Name' => Auth::user()->nickname ?? Auth::user()->name]) }}</span>
                            @if (Auth::user()->avatar_path)
                                <img src="{{ asset('storage/' . Auth::user()->avatar_path) }}" alt="User Avatar" class="ml-1 h-8 w-8 rounded-full object-cover">
                            @else
                                <svg class="ml-1 h-8 w-8 rounded-full text-theme-yellow"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            @endif
                            <svg class="ml-1 h-5 w-5 text-theme-yellow" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>

                        {{-- ドロップダウンパネル --}}
                        <div id="user-dropdown-panel"
                            class="absolute right-0 mt-2 w-48 bg-theme-white rounded-md shadow-lg py-1 ring-1 ring-theme-black ring-opacity-5 z-50 hidden">
                            <a href="{{ route('profile.edit') }}"
                                class="block px-4 py-2 text-sm text-theme-dark-gray hover:bg-theme-light-gray hover:text-theme-black">{{ __('messages.edit_profile') }}</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="block w-full text-left px-4 py-2 text-sm text-theme-dark-gray hover:bg-theme-light-gray hover:text-theme-black">{{ __('messages.logout') }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    @endauth

    {{-- メインコンテンツ --}}
    {{-- pt-16を追加して、固定ヘッダーの下にコンテンツが配置されるようにします --}}
    {{-- flex items-center justify-center を追加してスロットコンテンツを中央揃えにします --}}
    <main class="flex-grow w-full @auth pt-16 @endauth flex items-center justify-center">
        <div class="container mx-auto p-4">
            {{ $slot }}
        </div>
    </main>

    {{-- カスタムスクリプトスロット (Vite管理外のスクリプト用) --}}
    {{ $scripts ?? '' }}
</body>

</html>
