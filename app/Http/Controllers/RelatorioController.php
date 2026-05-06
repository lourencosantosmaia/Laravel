<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Models\Venda;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RelatorioController extends Controller
{
    public function vendas(Request $request)
    {
        $dataInicio = $request->get('data_inicio', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $dataFim = $request->get('data_fim', Carbon::now()->format('Y-m-d'));

        $vendas = Venda::where('status', 'finalizada')
            ->whereDate('created_at', '>=', $dataInicio)
            ->whereDate('created_at', '<=', $dataFim)
            ->get();

        $totalVendas = $vendas->sum('total');
        $quantidadeVendas = $vendas->count();
        $ticketMedio = $quantidadeVendas > 0 ? $totalVendas / $quantidadeVendas : 0;

        $vendasPorDia = Venda::where('status', 'finalizada')
            ->whereDate('created_at', '>=', $dataInicio)
            ->whereDate('created_at', '<=', $dataFim)
            ->select(DB::raw('DATE(created_at) as data'), DB::raw('SUM(total) as total'), DB::raw('COUNT(*) as quantidade'))
            ->groupBy('data')
            ->orderBy('data')
            ->get();

        $vendasPorPagamento = Venda::where('status', 'finalizada')
            ->whereDate('created_at', '>=', $dataInicio)
            ->whereDate('created_at', '<=', $dataFim)
            ->select('forma_pagamento', DB::raw('SUM(total) as total'), DB::raw('COUNT(*) as quantidade'))
            ->groupBy('forma_pagamento')
            ->get();

        return view('relatorios.vendas', compact(
            'dataInicio', 'dataFim', 'totalVendas', 'quantidadeVendas',
            'ticketMedio', 'vendasPorDia', 'vendasPorPagamento'
        ));
    }

    public function estoque()
    {
        $produtos = Produto::with('categoria')
            ->where('ativo', true)
            ->orderBy('nome')
            ->get();

        $produtosAbaixoMinimo = $produtos->filter(function ($p) {
            return $p->estoque <= $p->estoque_minimo;
        });

        $valorTotalEstoque = $produtos->sum(function ($p) {
            return $p->estoque * $p->preco_custo;
        });

        return view('relatorios.estoque', compact('produtos', 'produtosAbaixoMinimo', 'valorTotalEstoque'));
    }

    public function produtosMaisVendidos(Request $request)
    {
        $dataInicio = $request->get('data_inicio', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $dataFim = $request->get('data_fim', Carbon::now()->format('Y-m-d'));

        $produtos = DB::table('item_vendas')
            ->join('produtos', 'item_vendas.produto_id', '=', 'produtos.id')
            ->join('vendas', 'item_vendas.venda_id', '=', 'vendas.id')
            ->where('vendas.status', 'finalizada')
            ->whereDate('vendas.created_at', '>=', $dataInicio)
            ->whereDate('vendas.created_at', '<=', $dataFim)
            ->select(
                'produtos.nome',
                DB::raw('SUM(item_vendas.quantidade) as total_quantidade'),
                DB::raw('SUM(item_vendas.subtotal) as total_valor')
            )
            ->groupBy('produtos.id', 'produtos.nome')
            ->orderByDesc('total_quantidade')
            ->limit(20)
            ->get();

        return view('relatorios.produtos-mais-vendidos', compact('produtos', 'dataInicio', 'dataFim'));
    }
}
