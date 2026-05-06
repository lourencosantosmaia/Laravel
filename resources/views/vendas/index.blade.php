<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Vendas</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">{{ session('error') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-4">
                <form action="{{ route('vendas.index') }}" method="GET" class="flex flex-wrap gap-4">
                    <div>
                        <label class="block text-xs text-gray-500">Data Início</label>
                        <input type="date" name="data_inicio" value="{{ request('data_inicio') }}" class="rounded-md border-gray-300 shadow-sm text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500">Data Fim</label>
                        <input type="date" name="data_fim" value="{{ request('data_fim') }}" class="rounded-md border-gray-300 shadow-sm text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500">Status</label>
                        <select name="status" class="rounded-md border-gray-300 shadow-sm text-sm">
                            <option value="">Todos</option>
                            <option value="finalizada" {{ request('status') == 'finalizada' ? 'selected' : '' }}>Finalizada</option>
                            <option value="cancelada" {{ request('status') == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                            <option value="pendente" {{ request('status') == 'pendente' ? 'selected' : '' }}>Pendente</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm">Filtrar</button>
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Data</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cliente</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vendedor</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pagamento</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($vendas as $venda)
                        <tr>
                            <td class="px-6 py-4 text-sm">{{ $venda->id }}</td>
                            <td class="px-6 py-4 text-sm">{{ $venda->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 text-sm">{{ $venda->cliente->nome ?? 'Consumidor Final' }}</td>
                            <td class="px-6 py-4 text-sm">{{ $venda->user->name }}</td>
                            <td class="px-6 py-4 text-sm font-bold">R$ {{ number_format($venda->total, 2, ',', '.') }}</td>
                            <td class="px-6 py-4 text-sm">{{ str_replace('_', ' ', ucfirst($venda->forma_pagamento)) }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-2 py-1 rounded-full text-xs font-medium
                                    {{ $venda->status === 'finalizada' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $venda->status === 'cancelada' ? 'bg-red-100 text-red-800' : '' }}
                                    {{ $venda->status === 'pendente' ? 'bg-yellow-100 text-yellow-800' : '' }}">
                                    {{ ucfirst($venda->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm space-x-2">
                                <a href="{{ route('vendas.show', $venda) }}" class="text-indigo-600 hover:text-indigo-900">Ver</a>
                                <a href="{{ route('pdv.recibo', $venda) }}" target="_blank" class="text-green-600 hover:text-green-900">Recibo</a>
                                @if($venda->status === 'finalizada')
                                <form action="{{ route('vendas.cancelar', $venda) }}" method="POST" class="inline" onsubmit="return confirm('Tem certeza que deseja cancelar esta venda?')">
                                    @csrf
                                    <button type="submit" class="text-red-600 hover:text-red-900">Cancelar</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-4 text-center text-gray-500">Nenhuma venda encontrada.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="px-6 py-3">{{ $vendas->appends(request()->query())->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
