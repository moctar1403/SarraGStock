<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            {{ __("Edition d'utilisateur") }}
        </h2>
        @include('navs.nav_configs')
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
              {{-- <livewire:{{ __('Editer') }}-permission /> --}}
              @livewire('edit-user2',['user'=>$user,'roles'=>$roles,'userRoles'=>$userRoles])
            </div>
        </div>
    </div>
</x-app-layout>
