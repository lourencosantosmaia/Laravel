<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Relatório de Vendas</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <form action="{{ route('relatorios.vendas') }}" method="GET" class="flex gap-4 items-end">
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

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total de Vendas</div>
                    <div class="text-3xl font-bold text-green-600">R$ {{ number_format($totalVendas, 2, ',', '.') }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Quantidade de Vendas</div>
                    <div class="text-3xl font-bold text-blue-600">{{ $quantidadeVendas }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Ticket Médio</div>
                    <div class="text-3xl font-bold text-purple-600">R$ {{ number_format($ticketMedio, 2, ',', '.') }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Vendas por Dia</h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead><tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Data</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Qtd</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                        </tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($vendasPorDia as $dia)
                            <tr>
                                <td class="px-4 py-2 text-sm">{{ \Carbon\Carbon::parse($dia->data)->format('d/m/Y') }}</td>
                                <td class="px-4 py-2 text-sm text-right">{{ $dia->quantidade }}</td>
                                <td class="px-4 py-2 text-sm text-right font-bold">R$ {{ number_format($dia->total, 2, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Vendas por Forma de Pagamento</h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead><tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Forma</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Qtd</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                        </tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($vendasPorPagamento as $pag)
                            <tr>
                                <td class="px-4 py-2 text-sm">{{ str_replace('_', ' ', ucfirst($pag->forma_pagamento)) }}</td>
                                <td class="px-4 py-2 text-sm text-right">{{ $pag->quantidade }}</td>
                                <td class="px-4 py-2 text-sm text-right font-bold">R$ {{ number_format($pag->total, 2, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
