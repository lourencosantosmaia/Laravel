<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Produto</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('produtos.update', $produto) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label for="nome" class="block text-sm font-medium text-gray-700">Nome *</label>
                            <input type="text" name="nome" id="nome" value="{{ old('nome', $produto->nome) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('nome') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label for="descricao" class="block text-sm font-medium text-gray-700">Descrição</label>
                            <textarea name="descricao" id="descricao" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('descricao', $produto->descricao) }}</textarea>
                        </div>
                        <div>
                            <label for="codigo_barras" class="block text-sm font-medium text-gray-700">Código de Barras</label>
                            <input type="text" name="codigo_barras" id="codigo_barras" value="{{ old('codigo_barras', $produto->codigo_barras) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('codigo_barras') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="categoria_id" class="block text-sm font-medium text-gray-700">Categoria</label>
                            <select name="categoria_id" id="categoria_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Sem categoria</option>
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}" {{ old('categoria_id', $produto->categoria_id) == $cat->id ? 'selected' : '' }}>{{ $cat->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="preco_custo" class="block text-sm font-medium text-gray-700">Preço de Custo *</label>
                            <input type="number" name="preco_custo" id="preco_custo" value="{{ old('preco_custo', $produto->preco_custo) }}" step="0.01" min="0" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="preco_venda" class="block text-sm font-medium text-gray-700">Preço de Venda *</label>
                            <input type="number" name="preco_venda" id="preco_venda" value="{{ old('preco_venda', $produto->preco_venda) }}" step="0.01" min="0" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="estoque" class="block text-sm font-medium text-gray-700">Estoque *</label>
                            <input type="number" name="estoque" id="estoque" value="{{ old('estoque', $produto->estoque) }}" min="0" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="estoque_minimo" class="block text-sm font-medium text-gray-700">Estoque Mínimo *</label>
                            <input type="number" name="estoque_minimo" id="estoque_minimo" value="{{ old('estoque_minimo', $produto->estoque_minimo) }}" min="0" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="unidade" class="block text-sm font-medium text-gray-700">Unidade *</label>
                            <select name="unidade" id="unidade" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="UN" {{ old('unidade', $produto->unidade) == 'UN' ? 'selected' : '' }}>Unidade (UN)</option>
                                <option value="KG" {{ old('unidade', $produto->unidade) == 'KG' ? 'selected' : '' }}>Quilograma (KG)</option>
                                <option value="LT" {{ old('unidade', $produto->unidade) == 'LT' ? 'selected' : '' }}>Litro (LT)</option>
                                <option value="MT" {{ old('unidade', $produto->unidade) == 'MT' ? 'selected' : '' }}>Metro (MT)</option>
                                <option value="CX" {{ old('unidade', $produto->unidade) == 'CX' ? 'selected' : '' }}>Caixa (CX)</option>
                                <option value="PC" {{ old('unidade', $produto->unidade) == 'PC' ? 'selected' : '' }}>Pacote (PC)</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex gap-2 mt-6">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md">Atualizar</button>
                        <a href="{{ route('produtos.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
