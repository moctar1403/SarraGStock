<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="__('Analyse des Articles')" />
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <livewire:Homs5 />
            </div>
        </div>
    </div>
</x-app-layout>