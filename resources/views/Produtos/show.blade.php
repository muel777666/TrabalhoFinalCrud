<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detalhes do Produto') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold dark:text-gray-200">Detalhes do Produto</h2>
                        <a href="{{ route('produtos.index') }}" 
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
                                <p class="mt-2 text-lg text-gray-900 dark:text-gray-200">{{ $produto->nome }}</p>
                            </div>
                            
                            <div class="border-b border-gray-200 dark:border-gray-600 pb-4">
                                <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Descrição:</label>
                                <p class="mt-2 text-lg text-gray-900 dark:text-gray-200">{{ $produto->descricao }}</p>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="border-b border-gray-200 dark:border-gray-600 pb-4 md:border-b-0">
                                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Preço:</label>
                                    <p class="mt-2 text-lg text-gray-900 dark:text-gray-200">
                                        <span class="bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300 px-2 py-1 rounded">
                                            R$ {{ number_format($produto->preco, 2, ',', '.') }}
                                        </span>
                                    </p>
                                </div>
                                
                                <div>
                                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Quantidade:</label>
                                    <p class="mt-2 text-lg text-gray-900 dark:text-gray-200">
                                        <span class="bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 px-2 py-1 rounded">
                                            {{ $produto->quantidade }} unidades
                                        </span>
                                    </p>
                                </div>
                            </div>

                            @if($produto->categoria)
                            <div class="pt-4">
                                <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Categoria:</label>
                                <p class="mt-2 text-lg">
                                    <span class="bg-purple-100 dark:bg-purple-900 text-purple-700 dark:text-purple-300 px-2 py-1 rounded">
                                        {{ $produto->categoria->nome }}
                                    </span>
                                </p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>