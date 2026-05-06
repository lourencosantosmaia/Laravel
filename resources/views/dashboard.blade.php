<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Vendas Hoje</div>
                    <div class="text-3xl font-bold text-green-600">R$ {{ number_format($vendasHoje, 2, ',', '.') }}</div>
                    <div class="text-sm text-gray-400">{{ $totalVendasHoje }} venda(s)</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Vendas no Mês</div>
                    <div class="text-3xl font-bold text-blue-600">R$ {{ number_format($vendasMes, 2, ',', '.') }}</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Produtos Cadastrados</div>
                    <div class="text-3xl font-bold text-indigo-600">{{ $totalProdutos }}</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Clientes Cadastrados</div>
                    <div class="text-3xl font-bold text-purple-600">{{ $totalClientes }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @if($produtosEstoqueBaixo->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-red-600 mb-4">Produtos com Estoque Baixo</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Produto</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Estoque</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Mínimo</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($produtosEstoqueBaixo as $produto)
                                <tr>
                                    <td class="px-4 py-2 text-sm">{{ $produto->nome }}</td>
                                    <td class="px-4 py-2 text-sm text-red-600 font-bold">{{ $produto->estoque }}</td>
                                    <td class="px-4 py-2 text-sm">{{ $produto->estoque_minimo }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Últimas Vendas</h3>
                    @if($ultimasVendas->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Cliente</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Data</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($ultimasVendas as $venda)
                                <tr>
                                    <td class="px-4 py-2 text-sm">{{ $venda->id }}</td>
                                    <td class="px-4 py-2 text-sm">{{ $venda->cliente->nome ?? 'Consumidor Final' }}</td>
                                    <td class="px-4 py-2 text-sm font-bold">R$ {{ number_format($venda->total, 2, ',', '.') }}</td>
                                    <td class="px-4 py-2 text-sm">{{ $venda->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-gray-500">Nenhuma venda registrada ainda.</p>
                    @endif
                </div>
            </div>

            <div class="mt-6 flex gap-4">
                <a href="{{ route('pdv.index') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg text-lg">
                    Abrir PDV
                </a>
                <a href="{{ route('produtos.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg text-lg">
                    Novo Produto
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
