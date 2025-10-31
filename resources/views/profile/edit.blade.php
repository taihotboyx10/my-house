<x-app-layout :title="__('messages.update_profile') . ' - ' . $user->nickname">
    <div class="min-h-screen bg-theme-light-gray w-full flex flex-col items-center py-10">
        <x-card class="w-full max-w-2xl">
            <h1 class="text-2xl font-bold text-theme-yellow mb-6 text-center">{{ __('messages.update_profile') }}</h1>

            @if (session('status'))
                <div class="mb-4 p-3 bg-green-500 text-white rounded-md text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6" novalidate>
                @csrf
                @method('PATCH')

                {{-- Current Avatar --}}
                @if ($user->avatar_path)
                    <div class="mb-4 text-center">
                        <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="Current Avatar" class="w-32 h-32 rounded-full mx-auto object-cover border-2 border-theme-yellow">
                    </div>
                @else
                     <div class="mb-4 text-center">
                        <div class="w-32 h-32 rounded-full mx-auto bg-theme-dark-gray flex items-center justify-center border-2 border-theme-yellow">
                            <svg class="w-16 h-16 text-theme-light-gray" fill="currentColor" viewBox="0 0 24 24"><path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                        </div>
                    </div>
                @endif

                {{-- Avatar Upload --}}
                <x-form-input type="file" name="avatar" id="avatar" :label="__('messages.avatar')" accept="image/jpeg,image/png,image/gif,image/webp,image/avif" />
                {{-- インプットコンポーネント内で翻訳キーを使用するための注意書きコメント --}}
                {{-- Note: 'Choose File' and 'No file chosen' inside x-form-input might need to be translated within the component itself or passed as props if they are static strings. --}}
                {{-- If x-form-input internally generates these, they won't be translated by __() here. --}}
                {{-- For demonstration, assuming x-form-input has props for these: --}}
                {{-- :choose_file_text="__('messages.choose_file')" --}}
                {{-- :no_file_chosen_text="__('messages.no_file_chosen')" --}}
                <p class="mt-1 text-xs text-gray-500">{{ __('messages.max_file_size') }} {{ __('messages.allowed_types') }}</p>

                {{-- Password --}}
                <x-form-input type="password" name="current_password" id="current_password" :label="__('messages.current_password')" />
                <x-form-input type="password" name="password" id="password" :label="__('messages.new_password')" />
                <x-form-input type="password" name="password_confirmation" id="password_confirmation" :label="__('messages.confirm_new_password')" />

                {{-- Nickname --}}
                <x-form-input type="text" name="nickname" id="nickname" :label="__('messages.nickname')" value="{{ old('nickname', $user->nickname) }}" required />
                
                {{-- Date of Birth --}}
                {{-- Tailwind CSSはデフォルトでdate inputのスタイリングが限定的なので、クラスを追加して調整 --}}
                <div>
                    <x-form-label for="date_of_birth" :value="__('messages.date_of_birth')" required />
                    <input type="date" name="date_of_birth" id="date_of_birth" 
                           value="{{ old('date_of_birth', $user->date_of_birth) }}" 
                           class="mt-1 block w-full px-3 py-2 border border-theme-yellow rounded-md shadow-sm bg-theme-dark-gray text-theme-white focus:outline-none focus:ring-theme-yellow focus:border-theme-yellow sm:text-sm appearance-none" />
                    @error('date_of_birth')
                        <p class="mt-1 text-xs text-theme-red">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Hobby --}}
                <x-form-input type="text" name="hobby" id="hobby" :label="__('messages.hobby')" value="{{ old('hobby', $user->hobby) }}" required />

                {{-- Favorite Food --}}
                <x-form-input type="text" name="favorite_food" id="favorite_food" :label="__('messages.favorite_food')" value="{{ old('favorite_food', $user->favorite_food) }}" required />

                <x-form-input type="text" name="dream" id="dream" :label="__('messages.dream')" value="{{ old('dream', $user->dream) }}" required />

                <x-button type="submit" variant="primary" class="w-full">
                    {{ __('messages.update_profile') }}
                </x-button>
            </form>
        </x-card>
    </div>
</x-app-layout> 