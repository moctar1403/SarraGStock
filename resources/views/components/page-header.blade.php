@props(['title'])

<div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
    <div class="flex flex-col items-center justify-center space-y-3 py-2 w-full">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            {{ $title }}
        </h2>

        {{-- Affichage conditionnel des menus --}}
        @if(request()->routeIs('articles.*'))
            @include('navs.nav4')
        @elseif(request()->routeIs('dashboard*'))
            @include('navs.nav1')
        @endif
    </div>
</div>