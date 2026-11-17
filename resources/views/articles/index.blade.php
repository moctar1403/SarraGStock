<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="__('Liste des Articles de Stock')" />
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
              <livewire:Liste-articles />
            </div>
        </div>
    </div>
</x-app-layout>
