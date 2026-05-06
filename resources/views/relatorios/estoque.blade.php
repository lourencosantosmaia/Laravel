<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Relatório de Estoque</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Valor Total do Estoque</div>
                    <div class="text-3xl font-bold text-blue-600">R$ {{ number_format($valorTotalEstoque, 2, ',', '.') }}</div>
                    <div class="text-xs text-gray-400">(baseado no preço de custo)</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Produtos com Estoque Baixo</div>
                    <div class="text-3xl font-bold {{ $produtosAbaixoMinimo->count() > 0 ? 'text-red-600' : 'text-green-600' }}">{{ $produtosAbaixoMinimo->count() }}</div>
                </div>
            </div>

            @if($produtosAbaixoMinimo->count() > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-4 bg-red-50 border-b border-red-200">
                    <h3 class="font-semibold text-red-800">Produtos Abaixo do Estoque Mínimo</h3>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produto</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Categoria</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Estoque</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Mínimo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($produtosAbaixoMinimo as $produto)
                        <tr class="bg-red-50">
                            <td class="px-6 py-3 text-sm font-medium">{{ $produto->nome }}</td>
                            <td class="px-6 py-3 text-sm">{{ $produto->categoria->nome ?? '-' }}</td>
                            <td class="px-6 py-3 text-sm text-right text-red-600 font-bold">{{ $produto->estoque }}</td>
                            <td class="px-6 py-3 text-sm text-right">{{ $produto->estoque_minimo }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 border-b">
                    <h3 class="font-semibold">Todos os Produtos</h3>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produto</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Categoria</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Estoque</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Preço Custo</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Preço Venda</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Valor Estoque</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($produtos as $produto)
                        <tr class="{{ $produto->estoqueAbaixoMinimo() ? 'bg-red-50' : '' }}">
                            <td class="px-6 py-3 text-sm">{{ $produto->nome }}</td>
                            <td class="px-6 py-3 text-sm">{{ $produto->categoria->nome ?? '-' }}</td>
                            <td class="px-6 py-3 text-sm text-right {{ $produto->estoqueAbaixoMinimo() ? 'text-red-600 font-bold' : '' }}">{{ $produto->estoque }} {{ $produto->unidade }}</td>
                            <td class="px-6 py-3 text-sm text-right">R$ {{ number_format($produto->preco_custo, 2, ',', '.') }}</td>
                            <td class="px-6 py-3 text-sm text-right">R$ {{ number_format($produto->preco_venda, 2, ',', '.') }}</td>
                            <td class="px-6 py-3 text-sm text-right font-medium">R$ {{ number_format($produto->estoque * $produto->preco_custo, 2, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
