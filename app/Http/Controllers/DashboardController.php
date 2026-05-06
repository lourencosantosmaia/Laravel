<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Produto;
use App\Models\Venda;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $hoje = Carbon::today();

        $vendasHoje = Venda::whereDate('created_at', $hoje)
            ->where('status', 'finalizada')
            ->sum('total');

        $totalVendasHoje = Venda::whereDate('created_at', $hoje)
            ->where('status', 'finalizada')
            ->count();

        $totalProdutos = Produto::where('ativo', true)->count();
        $totalClientes = Cliente::where('ativo', true)->count();

        $produtosEstoqueBaixo = Produto::where('ativo', true)
            ->whereColumn('estoque', '<=', 'estoque_minimo')
            ->get();

        $ultimasVendas = Venda::with(['cliente', 'user'])
            ->where('status', 'finalizada')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $vendasMes = Venda::where('status', 'finalizada')
            ->whereMonth('created_at', $hoje->month)
            ->whereYear('created_at', $hoje->year)
            ->sum('total');

        return view('dashboard', compact(
            'vendasHoje',
            'totalVendasHoje',
            'totalProdutos',
            'totalClientes',
            'produtosEstoqueBaixo',
            'ultimasVendas',
            'vendasMes'
        ));
    }
}
