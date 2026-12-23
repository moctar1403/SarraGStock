<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
        {{ __('Nouveau encaissement') }}
        </h2>
        @include('navs.nav_tiers')
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
              @livewire('create-encaissement-fournisseur')
               </div> 
        </div>
    </div>
</x-app-layout>
