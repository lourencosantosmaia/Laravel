<nav x-data="{ open: false }" class="bg-indigo-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-white font-bold text-xl">
                        PDV
                    </a>
                </div>

                <div class="hidden space-x-4 sm:-my-px sm:ms-10 sm:flex">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-3 py-2 text-sm font-medium {{ request()->routeIs('dashboard') ? 'text-white bg-indigo-800 rounded-md' : 'text-indigo-200 hover:text-white' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('pdv.index') }}" class="inline-flex items-center px-3 py-2 text-sm font-medium {{ request()->routeIs('pdv.*') ? 'text-white bg-indigo-800 rounded-md' : 'text-indigo-200 hover:text-white' }}">
                        PDV
                    </a>
                    <a href="{{ route('produtos.index') }}" class="inline-flex items-center px-3 py-2 text-sm font-medium {{ request()->routeIs('produtos.*') ? 'text-white bg-indigo-800 rounded-md' : 'text-indigo-200 hover:text-white' }}">
                        Produtos
                    </a>
                    <a href="{{ route('categorias.index') }}" class="inline-flex items-center px-3 py-2 text-sm font-medium {{ request()->routeIs('categorias.*') ? 'text-white bg-indigo-800 rounded-md' : 'text-indigo-200 hover:text-white' }}">
                        Categorias
                    </a>
                    <a href="{{ route('clientes.index') }}" class="inline-flex items-center px-3 py-2 text-sm font-medium {{ request()->routeIs('clientes.*') ? 'text-white bg-indigo-800 rounded-md' : 'text-indigo-200 hover:text-white' }}">
                        Clientes
                    </a>
                    <a href="{{ route('vendas.index') }}" class="inline-flex items-center px-3 py-2 text-sm font-medium {{ request()->routeIs('vendas.*') ? 'text-white bg-indigo-800 rounded-md' : 'text-indigo-200 hover:text-white' }}">
                        Vendas
                    </a>

                    <div x-data="{ dropOpen: false }" class="relative inline-flex items-center">
                        <button @click="dropOpen = !dropOpen" class="inline-flex items-center px-3 py-2 text-sm font-medium {{ request()->routeIs('relatorios.*') ? 'text-white bg-indigo-800 rounded-md' : 'text-indigo-200 hover:text-white' }}">
                            Relatórios
                            <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                        </button>
                        <div x-show="dropOpen" @click.away="dropOpen = false" class="absolute top-full left-0 mt-1 w-56 bg-white rounded-md shadow-lg z-50">
                            <a href="{{ route('relatorios.vendas') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Relatório de Vendas</a>
                            <a href="{{ route('relatorios.estoque') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Relatório de Estoque</a>
                            <a href="{{ route('relatorios.produtos-mais-vendidos') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Produtos Mais Vendidos</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-indigo-200 hover:text-white focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Perfil
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Sair
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-indigo-200 hover:text-white hover:bg-indigo-600 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-indigo-800">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-indigo-200 hover:text-white">Dashboard</a>
            <a href="{{ route('pdv.index') }}" class="block px-4 py-2 text-sm text-indigo-200 hover:text-white">PDV</a>
            <a href="{{ route('produtos.index') }}" class="block px-4 py-2 text-sm text-indigo-200 hover:text-white">Produtos</a>
            <a href="{{ route('categorias.index') }}" class="block px-4 py-2 text-sm text-indigo-200 hover:text-white">Categorias</a>
            <a href="{{ route('clientes.index') }}" class="block px-4 py-2 text-sm text-indigo-200 hover:text-white">Clientes</a>
            <a href="{{ route('vendas.index') }}" class="block px-4 py-2 text-sm text-indigo-200 hover:text-white">Vendas</a>
            <a href="{{ route('relatorios.vendas') }}" class="block px-4 py-2 text-sm text-indigo-200 hover:text-white">Rel. Vendas</a>
            <a href="{{ route('relatorios.estoque') }}" class="block px-4 py-2 text-sm text-indigo-200 hover:text-white">Rel. Estoque</a>
        </div>
        <div class="pt-4 pb-1 border-t border-indigo-600">
            <div class="px-4">
                <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-indigo-300">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-indigo-200 hover:text-white">Perfil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-indigo-200 hover:text-white">Sair</button>
                </form>
            </div>
        </div>
    </div>
</nav>
