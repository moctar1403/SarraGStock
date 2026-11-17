<x-app-layout>
     <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center mb-2">
            {{ __('Sauvegarde & Restauration') }}
        </h2>
        @include('navs.nav_operations')
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
              <livewire:Sauvegarde-restauration />
            </div>
        </div>
    </div>
</x-app-layout>
