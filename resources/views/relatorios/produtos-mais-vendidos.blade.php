<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Produtos Mais Vendidos</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <form action="{{ route('relatorios.produtos-mais-vendidos') }}" method="GET" class="flex gap-4 items-end">
                    <div>
                        <label class="block text-xs text-gray-500">Data Início</label>
                        <input type="date" name="data_inicio" value="{{ $dataInicio }}" class="rounded-md border-gray-300 shadow-sm text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500">Data Fim</label>
                        <input type="date" name="data_fim" value="{{ $dataFim }}" class="rounded-md border-gray-300 shadow-sm text-sm">
                    </div>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm">Filtrar</button>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produto</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Qtd Vendida</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Valor Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($produtos as $index => $produto)
                        <tr>
                            <td class="px-6 py-4 text-sm font-bold">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-sm font-medium">{{ $produto->nome }}</td>
                            <td class="px-6 py-4 text-sm text-right">{{ $produto->total_quantidade }}</td>
                            <td class="px-6 py-4 text-sm text-right font-bold">R$ {{ number_format($produto->total_valor, 2, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">Nenhuma venda encontrada no período.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
