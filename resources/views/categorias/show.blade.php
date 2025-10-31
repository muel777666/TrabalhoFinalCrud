<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detalhes da Categoria') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold dark:text-gray-200">Detalhes da Categoria</h2>
                        <a href="{{ route('categorias.index') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-600 dark:bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 dark:focus:ring-offset-gray-800 transition">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Voltar
                        </a>
                    </div>

                    <div class="bg-white dark:bg-gray-700 rounded-lg shadow overflow-hidden">
                        <div class="p-6 space-y-6">
                            <div class="border-b border-gray-200 dark:border-gray-600 pb-4">
                                <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Nome:</label>
                                <p class="mt-2 text-lg text-gray-900 dark:text-gray-200">{{ $categoria->nome }}</p>
                            </div>
                            
                            <div class="border-b border-gray-200 dark:border-gray-600 pb-4">
                                <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Descrição:</label>
                                <p class="mt-2 text-lg text-gray-900 dark:text-gray-200">{{ $categoria->descricao }}</p>
                            </div>
                            
                            <div class="pt-4">
                                <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Produtos nesta categoria:</label>
                                <div class="mt-4">
                                    @if($categoria->produtos->count() > 0)
                                        <ul class="space-y-3">
                                            @foreach($categoria->produtos as $produto)
                                                <li class="flex items-center">
                                                    <svg class="w-5 h-5 text-indigo-500 dark:text-indigo-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                    </svg>
                                                    <span class="text-gray-700 dark:text-gray-300">{{ $produto->nome }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-gray-500 dark:text-gray-400 italic">
                                            <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Nenhum produto cadastrado nesta categoria.
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>