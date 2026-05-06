<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@pdv.com',
            'password' => Hash::make('password'),
        ]);

        $categorias = [
            ['nome' => 'Bebidas', 'descricao' => 'Refrigerantes, sucos, águas'],
            ['nome' => 'Alimentos', 'descricao' => 'Snacks, biscoitos, doces'],
            ['nome' => 'Limpeza', 'descricao' => 'Produtos de limpeza em geral'],
            ['nome' => 'Higiene', 'descricao' => 'Produtos de higiene pessoal'],
            ['nome' => 'Papelaria', 'descricao' => 'Material de escritório e papelaria'],
        ];

        foreach ($categorias as $cat) {
            Categoria::create($cat);
        }

        $produtos = [
            ['nome' => 'Coca-Cola 2L', 'preco_custo' => 5.50, 'preco_venda' => 8.99, 'estoque' => 50, 'categoria_id' => 1, 'codigo_barras' => '7891000100103'],
            ['nome' => 'Guaraná Antarctica 2L', 'preco_custo' => 4.80, 'preco_venda' => 7.99, 'estoque' => 40, 'categoria_id' => 1, 'codigo_barras' => '7891991000963'],
            ['nome' => 'Água Mineral 500ml', 'preco_custo' => 0.80, 'preco_venda' => 2.50, 'estoque' => 100, 'categoria_id' => 1, 'codigo_barras' => '7896065880014'],
            ['nome' => 'Suco Del Valle 1L', 'preco_custo' => 3.50, 'preco_venda' => 6.99, 'estoque' => 30, 'categoria_id' => 1],
            ['nome' => 'Biscoito Oreo', 'preco_custo' => 3.00, 'preco_venda' => 5.49, 'estoque' => 25, 'categoria_id' => 2, 'codigo_barras' => '7622210592101'],
            ['nome' => 'Chocolate Lacta ao Leite', 'preco_custo' => 4.50, 'preco_venda' => 7.99, 'estoque' => 20, 'categoria_id' => 2],
            ['nome' => 'Salgadinho Doritos', 'preco_custo' => 3.80, 'preco_venda' => 6.49, 'estoque' => 35, 'categoria_id' => 2],
            ['nome' => 'Bala Fini', 'preco_custo' => 2.00, 'preco_venda' => 3.99, 'estoque' => 60, 'categoria_id' => 2],
            ['nome' => 'Detergente Ypê 500ml', 'preco_custo' => 1.80, 'preco_venda' => 2.99, 'estoque' => 45, 'categoria_id' => 3],
            ['nome' => 'Sabão em Pó OMO 1kg', 'preco_custo' => 8.00, 'preco_venda' => 13.99, 'estoque' => 15, 'categoria_id' => 3],
            ['nome' => 'Desinfetante Pinho Sol 1L', 'preco_custo' => 4.50, 'preco_venda' => 7.49, 'estoque' => 3, 'estoque_minimo' => 5, 'categoria_id' => 3],
            ['nome' => 'Sabonete Dove', 'preco_custo' => 2.50, 'preco_venda' => 4.99, 'estoque' => 30, 'categoria_id' => 4],
            ['nome' => 'Shampoo Pantene 400ml', 'preco_custo' => 10.00, 'preco_venda' => 18.99, 'estoque' => 2, 'estoque_minimo' => 5, 'categoria_id' => 4],
            ['nome' => 'Pasta de Dente Colgate 90g', 'preco_custo' => 3.00, 'preco_venda' => 5.99, 'estoque' => 25, 'categoria_id' => 4],
            ['nome' => 'Caderno Espiral 96 folhas', 'preco_custo' => 6.00, 'preco_venda' => 12.99, 'estoque' => 20, 'categoria_id' => 5],
            ['nome' => 'Caneta BIC Azul', 'preco_custo' => 1.00, 'preco_venda' => 2.49, 'estoque' => 100, 'categoria_id' => 5],
        ];

        foreach ($produtos as $prod) {
            Produto::create($prod);
        }

        $clientes = [
            ['nome' => 'João Silva', 'cpf_cnpj' => '123.456.789-00', 'telefone' => '(11) 99999-1234', 'email' => 'joao@email.com', 'cidade' => 'São Paulo', 'estado' => 'SP'],
            ['nome' => 'Maria Santos', 'cpf_cnpj' => '987.654.321-00', 'telefone' => '(11) 98888-5678', 'email' => 'maria@email.com', 'cidade' => 'São Paulo', 'estado' => 'SP'],
            ['nome' => 'Pedro Oliveira', 'cpf_cnpj' => '456.789.123-00', 'telefone' => '(21) 97777-4321', 'cidade' => 'Rio de Janeiro', 'estado' => 'RJ'],
        ];

        foreach ($clientes as $cli) {
            Cliente::create($cli);
        }
    }
}
