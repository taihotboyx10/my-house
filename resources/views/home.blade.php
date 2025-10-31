<x-app-layout :title="'Home - ' . (Auth::user()->nickname ?? Auth::user()->name)">
    {{-- The outer div for centering is removed as app-layout's main tag now handles it. --}}
    {{-- Main content grid container --}}
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 w-full py-8">
        @if(session('status'))
            <div class="mb-4 p-4 bg-green-500 text-white rounded-md">
                {{ session('status') }}
            </div>
        @endif

        {{-- Feature grid --}}
        @if($features->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($features as $feature)
                    <x-feature-card :feature="$feature" :loopIndex="$loop->index" />
                @endforeach
            </div>
        @else
            <p class="text-center text-theme-dark-gray text-xl">No features available at the moment.</p>
        @endif
    </div>
</x-app-layout>
