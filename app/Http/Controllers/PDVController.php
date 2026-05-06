<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\ItemVenda;
use App\Models\Produto;
use App\Models\Venda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PDVController extends Controller
{
    public function index()
    {
        $produtos = Produto::where('ativo', true)
            ->where('estoque', '>', 0)
            ->orderBy('nome')
            ->get();

        $clientes = Cliente::where('ativo', true)->orderBy('nome')->get();

        return view('pdv.index', compact('produtos', 'clientes'));
    }

    public function buscarProduto(Request $request)
    {
        $termo = $request->get('termo', '');

        $produtos = Produto::where('ativo', true)
            ->where('estoque', '>', 0)
            ->where(function ($q) use ($termo) {
                $q->where('nome', 'like', "%{$termo}%")
                  ->orWhere('codigo_barras', 'like', "%{$termo}%");
            })
            ->limit(20)
            ->get();

        return response()->json($produtos);
    }

    public function finalizarVenda(Request $request)
    {
        $request->validate([
            'itens' => 'required|array|min:1',
            'itens.*.produto_id' => 'required|exists:produtos,id',
            'itens.*.quantidade' => 'required|integer|min:1',
            'forma_pagamento' => 'required|in:dinheiro,cartao_credito,cartao_debito,pix',
            'cliente_id' => 'nullable|exists:clientes,id',
            'desconto' => 'nullable|numeric|min:0',
            'observacao' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $subtotal = 0;
            $itensData = [];

            foreach ($request->itens as $item) {
                $produto = Produto::findOrFail($item['produto_id']);

                if ($produto->estoque < $item['quantidade']) {
                    return response()->json([
                        'error' => "Estoque insuficiente para {$produto->nome}. Disponível: {$produto->estoque}"
                    ], 422);
                }

                $itemSubtotal = $produto->preco_venda * $item['quantidade'];
                $subtotal += $itemSubtotal;

                $itensData[] = [
                    'produto_id' => $produto->id,
                    'quantidade' => $item['quantidade'],
                    'preco_unitario' => $produto->preco_venda,
                    'subtotal' => $itemSubtotal,
                ];
            }

            $desconto = $request->get('desconto', 0);
            $total = $subtotal - $desconto;

            $venda = Venda::create([
                'user_id' => auth()->id(),
                'cliente_id' => $request->cliente_id,
                'subtotal' => $subtotal,
                'desconto' => $desconto,
                'total' => $total,
                'forma_pagamento' => $request->forma_pagamento,
                'status' => 'finalizada',
                'observacao' => $request->observacao,
            ]);

            foreach ($itensData as $itemData) {
                $venda->itens()->create($itemData);

                $produto = Produto::find($itemData['produto_id']);
                $produto->decrement('estoque', $itemData['quantidade']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'venda_id' => $venda->id,
                'message' => 'Venda finalizada com sucesso!',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Erro ao finalizar venda: ' . $e->getMessage()], 500);
        }
    }

    public function recibo(Venda $venda)
    {
        $venda->load(['itens.produto', 'cliente', 'user']);
        return view('pdv.recibo', compact('venda'));
    }
}
