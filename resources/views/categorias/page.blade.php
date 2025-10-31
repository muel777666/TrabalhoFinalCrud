<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Categorias') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <!-- Botão para Listar Categorias -->
                        <a href="{{ route('categorias.index') }}" class="block p-6 bg-white dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600 shadow-md hover:bg-gray-50 dark:hover:bg-gray-600 transition duration-300">
                            <div class="flex flex-col items-center">
                                <svg class="w-8 h-8 text-blue-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                </svg>
                                <h5 class="mb-2 text-lg font-semibold tracking-tight text-gray-900 dark:text-white">Listar Categorias</h5>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Visualize todas as categorias cadastradas</p>
                            </div>
                        </a>

                        <!-- Botão para Nova Categoria -->
                        <a href="{{ route('categorias.create') }}" class="block p-6 bg-white dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600 shadow-md hover:bg-gray-50 dark:hover:bg-gray-600 transition duration-300">
                            <div class="flex flex-col items-center">
                                <svg class="w-8 h-8 text-green-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                <h5 class="mb-2 text-lg font-semibold tracking-tight text-gray-900 dark:text-white">Nova Categoria</h5>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Cadastre uma nova categoria</p>
                            </div>
                        </a>

                        <!-- Relatório de Categorias -->
                        <a href="#" class="block p-6 bg-white dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600 shadow-md hover:bg-gray-50 dark:hover:bg-gray-600 transition duration-300">
                            <div class="flex flex-col items-center">
                                <svg class="w-8 h-8 text-purple-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <h5 class="mb-2 text-lg font-semibold tracking-tight text-gray-900 dark:text-white">Relatório</h5>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Gerar relatório de categorias</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
