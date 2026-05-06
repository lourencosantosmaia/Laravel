<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Recibo - Venda #{{ $venda->id }}</title>
    <style>
        body { font-family: 'Courier New', monospace; max-width: 300px; margin: 0 auto; padding: 20px; font-size: 12px; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .line { border-top: 1px dashed #000; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 2px 0; }
        .right { text-align: right; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="center bold" style="font-size: 16px;">PDV - Ponto de Venda</div>
    <div class="center">Recibo de Venda</div>
    <div class="line"></div>

    <div>
        <strong>Venda #{{ $venda->id }}</strong><br>
        Data: {{ $venda->created_at->format('d/m/Y H:i:s') }}<br>
        Vendedor: {{ $venda->user->name }}<br>
        Cliente: {{ $venda->cliente->nome ?? 'Consumidor Final' }}
    </div>

    <div class="line"></div>

    <table>
        <tr class="bold">
            <td>Produto</td>
            <td class="right">Qtd</td>
            <td class="right">Unit.</td>
            <td class="right">Total</td>
        </tr>
        @foreach($venda->itens as $item)
        <tr>
            <td>{{ $item->produto->nome }}</td>
            <td class="right">{{ $item->quantidade }}</td>
            <td class="right">{{ number_format($item->preco_unitario, 2, ',', '.') }}</td>
            <td class="right">{{ number_format($item->subtotal, 2, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>

    <div class="line"></div>

    <table>
        <tr>
            <td>Subtotal:</td>
            <td class="right">R$ {{ number_format($venda->subtotal, 2, ',', '.') }}</td>
        </tr>
        @if($venda->desconto > 0)
        <tr>
            <td>Desconto:</td>
            <td class="right">- R$ {{ number_format($venda->desconto, 2, ',', '.') }}</td>
        </tr>
        @endif
        <tr class="bold" style="font-size: 14px;">
            <td>TOTAL:</td>
            <td class="right">R$ {{ number_format($venda->total, 2, ',', '.') }}</td>
        </tr>
    </table>

    <div class="line"></div>

    <div>
        Pagamento: {{ str_replace('_', ' ', ucfirst($venda->forma_pagamento)) }}
    </div>

    @if($venda->observacao)
    <div>Obs: {{ $venda->observacao }}</div>
    @endif

    <div class="line"></div>
    <div class="center" style="font-size: 10px;">
        Obrigado pela preferência!<br>
        {{ now()->format('d/m/Y H:i') }}
    </div>

    <div class="center no-print" style="margin-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 14px; cursor: pointer;">Imprimir Recibo</button>
    </div>
</body>
</html>
