<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Venda #{{ $venda->id }}</h2>
            <a href="{{ route('vendas.index') }}" class="text-indigo-600 hover:text-indigo-900 text-sm">Voltar</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                    <div>
                        <div class="text-xs text-gray-500">Data</div>
                        <div class="font-medium">{{ $venda->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Vendedor</div>
                        <div class="font-medium">{{ $venda->user->name }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Cliente</div>
                        <div class="font-medium">{{ $venda->cliente->nome ?? 'Consumidor Final' }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Status</div>
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            {{ $venda->status === 'finalizada' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $venda->status === 'cancelada' ? 'bg-red-100 text-red-800' : '' }}
                            {{ $venda->status === 'pendente' ? 'bg-yellow-100 text-yellow-800' : '' }}">
                            {{ ucfirst($venda->status) }}
                        </span>
                    </div>
                </div>

                <table class="min-w-full divide-y divide-gray-200 mb-6">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produto</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Quantidade</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Preço Unit.</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($venda->itens as $item)
                        <tr>
                            <td class="px-6 py-4 text-sm">{{ $item->produto->nome }}</td>
                            <td class="px-6 py-4 text-sm text-right">{{ $item->quantidade }}</td>
                            <td class="px-6 py-4 text-sm text-right">R$ {{ number_format($item->preco_unitario, 2, ',', '.') }}</td>
                            <td class="px-6 py-4 text-sm text-right font-medium">R$ {{ number_format($item->subtotal, 2, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="flex justify-end">
                    <div class="w-64 space-y-1">
                        <div class="flex justify-between"><span>Subtotal:</span><span>R$ {{ number_format($venda->subtotal, 2, ',', '.') }}</span></div>
                        @if($venda->desconto > 0)
                        <div class="flex justify-between text-red-600"><span>Desconto:</span><span>- R$ {{ number_format($venda->desconto, 2, ',', '.') }}</span></div>
                        @endif
                        <div class="flex justify-between text-xl font-bold border-t pt-2"><span>Total:</span><span>R$ {{ number_format($venda->total, 2, ',', '.') }}</span></div>
                        <div class="flex justify-between text-sm text-gray-500"><span>Pagamento:</span><span>{{ str_replace('_', ' ', ucfirst($venda->forma_pagamento)) }}</span></div>
                    </div>
                </div>

                @if($venda->observacao)
                <div class="mt-4 p-3 bg-gray-50 rounded">
                    <span class="text-sm text-gray-500">Observação:</span> {{ $venda->observacao }}
                </div>
                @endif

                <div class="mt-6 flex gap-2">
                    <a href="{{ route('pdv.recibo', $venda) }}" target="_blank" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm">Imprimir Recibo</a>
                    @if($venda->status === 'finalizada')
                    <form action="{{ route('vendas.cancelar', $venda) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja cancelar esta venda?')">
                        @csrf
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm">Cancelar Venda</button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
