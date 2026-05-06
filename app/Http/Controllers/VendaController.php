<?php

namespace App\Http\Controllers;

use App\Models\Venda;
use Illuminate\Http\Request;

class VendaController extends Controller
{
    public function index(Request $request)
    {
        $query = Venda::with(['cliente', 'user']);

        if ($request->filled('data_inicio')) {
            $query->whereDate('created_at', '>=', $request->data_inicio);
        }

        if ($request->filled('data_fim')) {
            $query->whereDate('created_at', '<=', $request->data_fim);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $vendas = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('vendas.index', compact('vendas'));
    }

    public function show(Venda $venda)
    {
        $venda->load(['itens.produto', 'cliente', 'user']);
        return view('vendas.show', compact('venda'));
    }

    public function cancelar(Venda $venda)
    {
        if ($venda->status !== 'finalizada') {
            return redirect()->back()->with('error', 'Somente vendas finalizadas podem ser canceladas.');
        }

        foreach ($venda->itens as $item) {
            $item->produto->increment('estoque', $item->quantidade);
        }

        $venda->update(['status' => 'cancelada']);

        return redirect()->route('vendas.index')
            ->with('success', 'Venda cancelada com sucesso! Estoque restaurado.');
    }
}
