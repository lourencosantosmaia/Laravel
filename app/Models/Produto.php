<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'descricao',
        'codigo_barras',
        'preco_custo',
        'preco_venda',
        'estoque',
        'estoque_minimo',
        'unidade',
        'categoria_id',
        'ativo',
    ];

    protected $casts = [
        'preco_custo' => 'decimal:2',
        'preco_venda' => 'decimal:2',
        'ativo' => 'boolean',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function itensVenda()
    {
        return $this->hasMany(ItemVenda::class);
    }

    public function estoqueAbaixoMinimo(): bool
    {
        return $this->estoque <= $this->estoque_minimo;
    }
}
