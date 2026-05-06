<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ponto de Venda</h2>
    </x-slot>

    <div class="py-6" x-data="pdvApp()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Busca e lista de produtos --}}
                <div class="lg:col-span-2">
                    <div class="bg-white shadow-sm sm:rounded-lg p-6">
                        <div class="mb-4">
                            <input type="text" x-model="busca" @input.debounce.300ms="buscarProdutos()" placeholder="Buscar produto por nome ou código de barras..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-lg" autofocus>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 max-h-96 overflow-y-auto">
                            <template x-for="produto in produtosFiltrados" :key="produto.id">
                                <button @click="adicionarItem(produto)" class="border rounded-lg p-3 hover:bg-indigo-50 hover:border-indigo-300 transition text-left">
                                    <div class="font-medium text-sm truncate" x-text="produto.nome"></div>
                                    <div class="text-xs text-gray-500" x-text="'Estoque: ' + produto.estoque"></div>
                                    <div class="text-lg font-bold text-green-600" x-text="'R$ ' + parseFloat(produto.preco_venda).toFixed(2).replace('.', ',')"></div>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- Carrinho --}}
                <div class="lg:col-span-1">
                    <div class="bg-white shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-bold mb-4">Carrinho</h3>

                        <div class="space-y-2 max-h-64 overflow-y-auto mb-4">
                            <template x-if="carrinho.length === 0">
                                <p class="text-gray-400 text-center py-4">Carrinho vazio</p>
                            </template>
                            <template x-for="(item, index) in carrinho" :key="index">
                                <div class="flex items-center justify-between border-b pb-2">
                                    <div class="flex-1">
                                        <div class="text-sm font-medium" x-text="item.nome"></div>
                                        <div class="text-xs text-gray-500" x-text="'R$ ' + parseFloat(item.preco_venda).toFixed(2).replace('.', ',') + ' x ' + item.qtd"></div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button @click="diminuirQtd(index)" class="w-6 h-6 bg-gray-200 rounded text-center leading-6 hover:bg-gray-300">-</button>
                                        <span class="text-sm font-bold w-6 text-center" x-text="item.qtd"></span>
                                        <button @click="aumentarQtd(index)" class="w-6 h-6 bg-gray-200 rounded text-center leading-6 hover:bg-gray-300">+</button>
                                        <button @click="removerItem(index)" class="text-red-500 hover:text-red-700 ml-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="border-t pt-4 space-y-2">
                            <div class="flex justify-between text-sm">
                                <span>Subtotal:</span>
                                <span x-text="'R$ ' + subtotal.toFixed(2).replace('.', ',')"></span>
                            </div>
                            <div class="flex justify-between text-sm items-center">
                                <span>Desconto:</span>
                                <input type="number" x-model.number="desconto" min="0" step="0.01" class="w-24 text-right rounded-md border-gray-300 shadow-sm text-sm">
                            </div>
                            <div class="flex justify-between text-xl font-bold text-green-700 border-t pt-2">
                                <span>Total:</span>
                                <span x-text="'R$ ' + total.toFixed(2).replace('.', ',')"></span>
                            </div>
                        </div>

                        <div class="mt-4 space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Cliente</label>
                                <select x-model="clienteId" class="w-full rounded-md border-gray-300 shadow-sm text-sm">
                                    <option value="">Consumidor Final</option>
                                    @foreach($clientes as $cliente)
                                        <option value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Forma de Pagamento</label>
                                <select x-model="formaPagamento" class="w-full rounded-md border-gray-300 shadow-sm text-sm">
                                    <option value="dinheiro">Dinheiro</option>
                                    <option value="cartao_credito">Cartão de Crédito</option>
                                    <option value="cartao_debito">Cartão de Débito</option>
                                    <option value="pix">PIX</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Observação</label>
                                <textarea x-model="observacao" rows="2" class="w-full rounded-md border-gray-300 shadow-sm text-sm"></textarea>
                            </div>

                            <button @click="finalizarVenda()" :disabled="carrinho.length === 0 || processando" class="w-full bg-green-600 hover:bg-green-700 disabled:bg-gray-400 text-white font-bold py-3 px-4 rounded-lg text-lg transition">
                                <span x-show="!processando">Finalizar Venda</span>
                                <span x-show="processando">Processando...</span>
                            </button>
                        </div>

                        <div x-show="mensagem" x-transition class="mt-4 p-3 rounded-md text-sm" :class="mensagemTipo === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'" x-text="mensagem"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    function pdvApp() {
        return {
            busca: '',
            produtos: @json($produtos),
            produtosFiltrados: @json($produtos),
            carrinho: [],
            desconto: 0,
            clienteId: '',
            formaPagamento: 'dinheiro',
            observacao: '',
            processando: false,
            mensagem: '',
            mensagemTipo: '',

            get subtotal() {
                return this.carrinho.reduce((sum, item) => sum + (parseFloat(item.preco_venda) * item.qtd), 0);
            },

            get total() {
                return Math.max(0, this.subtotal - this.desconto);
            },

            buscarProdutos() {
                if (this.busca.length === 0) {
                    this.produtosFiltrados = this.produtos;
                    return;
                }
                const termo = this.busca.toLowerCase();
                this.produtosFiltrados = this.produtos.filter(p =>
                    p.nome.toLowerCase().includes(termo) ||
                    (p.codigo_barras && p.codigo_barras.toLowerCase().includes(termo))
                );
            },

            adicionarItem(produto) {
                const existing = this.carrinho.find(i => i.id === produto.id);
                if (existing) {
                    if (existing.qtd < produto.estoque) {
                        existing.qtd++;
                    } else {
                        this.showMessage('Estoque insuficiente!', 'error');
                    }
                } else {
                    this.carrinho.push({
                        id: produto.id,
                        nome: produto.nome,
                        preco_venda: produto.preco_venda,
                        estoque: produto.estoque,
                        qtd: 1
                    });
                }
            },

            aumentarQtd(index) {
                const item = this.carrinho[index];
                if (item.qtd < item.estoque) {
                    item.qtd++;
                } else {
                    this.showMessage('Estoque insuficiente!', 'error');
                }
            },

            diminuirQtd(index) {
                if (this.carrinho[index].qtd > 1) {
                    this.carrinho[index].qtd--;
                } else {
                    this.removerItem(index);
                }
            },

            removerItem(index) {
                this.carrinho.splice(index, 1);
            },

            async finalizarVenda() {
                if (this.carrinho.length === 0) return;

                this.processando = true;
                this.mensagem = '';

                try {
                    const response = await fetch('{{ route("pdv.finalizar") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            itens: this.carrinho.map(item => ({
                                produto_id: item.id,
                                quantidade: item.qtd
                            })),
                            forma_pagamento: this.formaPagamento,
                            cliente_id: this.clienteId || null,
                            desconto: this.desconto,
                            observacao: this.observacao
                        })
                    });

                    const data = await response.json();

                    if (response.ok) {
                        this.showMessage('Venda finalizada com sucesso!', 'success');
                        this.carrinho = [];
                        this.desconto = 0;
                        this.observacao = '';
                        this.clienteId = '';

                        if (data.venda_id) {
                            window.open(`/pdv/recibo/${data.venda_id}`, '_blank');
                        }

                        // Reload products to update stock
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        this.showMessage(data.error || 'Erro ao finalizar venda', 'error');
                    }
                } catch (err) {
                    this.showMessage('Erro de conexão', 'error');
                }

                this.processando = false;
            },

            showMessage(msg, type) {
                this.mensagem = msg;
                this.mensagemTipo = type;
                setTimeout(() => this.mensagem = '', 5000);
            }
        }
    }
    </script>
</x-app-layout>
