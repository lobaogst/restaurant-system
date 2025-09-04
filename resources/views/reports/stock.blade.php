<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Relatório de Estoque') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Página de Relatório de Estoque</h3>
                    <p>Aqui você verá os dados do estoque.</p>
                    {{-- Futuramente, você pode adicionar tabelas ou gráficos de estoque aqui --}}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
