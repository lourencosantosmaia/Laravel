# PDV - Ponto de Venda

Sistema de Ponto de Venda (PDV) completo desenvolvido com PHP/Laravel 10.

## Funcionalidades

- **Dashboard** com resumo de vendas do dia, mês, produtos com estoque baixo e últimas vendas
- **Cadastro de Produtos** com categorias, código de barras, preço de custo/venda e controle de estoque
- **Cadastro de Clientes** com CPF/CNPJ, telefone, endereço
- **Categorias** para organização dos produtos
- **PDV (Ponto de Venda)** com busca de produtos, carrinho, múltiplas formas de pagamento
- **Registro de Vendas** com histórico completo e possibilidade de cancelamento
- **Impressão de Recibo** formatado para impressora térmica
- **Relatórios**:
  - Relatório de Vendas (por período, por dia, por forma de pagamento)
  - Relatório de Estoque (valor total, produtos abaixo do mínimo)
  - Produtos Mais Vendidos
- **Autenticação** completa com Laravel Breeze

## Requisitos

- PHP >= 8.1
- Composer
- MySQL
- Node.js e NPM

## Instalação

```bash
# Clonar o repositório
git clone <repo-url> pdv
cd pdv

# Instalar dependências PHP
composer install

# Instalar dependências Node
npm install

# Copiar arquivo de configuração
cp .env.example .env

# Gerar chave da aplicação
php artisan key:generate

# Configurar banco de dados no .env
# DB_DATABASE=pdv
# DB_USERNAME=seu_usuario
# DB_PASSWORD=sua_senha

# Rodar migrações e seed
php artisan migrate --seed

# Compilar assets
npm run build

# Iniciar servidor
php artisan serve
```

## Acesso

Após rodar o seed, use as credenciais:

- **Email:** admin@pdv.com
- **Senha:** password

## Tecnologias

- Laravel 10
- Tailwind CSS
- Alpine.js
- MySQL
