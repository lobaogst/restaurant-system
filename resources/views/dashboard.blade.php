<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Dom Sistemas</title> {{-- ALTERADO: Título para "Dom Sistemas" --}}
    <!-- Inclui o CDN do Tailwind CSS para estilização -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Define a fonte Inter para todo o corpo do documento */
        body {
            font-family: 'Inter', sans-serif;
        }
        /* Estilo base para garantir que o link preencha todo o cartão */
        .card-link {
            display: flex;
            flex-direction: column;
            justify-content: center; /* Centraliza o conteúdo verticalmente */
            align-items: center; /* Centraliza o conteúdo horizontalmente */
            height: 100%; /* Garante que o link ocupe toda a altura do div pai */
            padding: 1.5rem; /* Reaplicar o padding que estava no div */
            box-sizing: border-box; /* Inclui padding e borda no cálculo do tamanho total */
            text-decoration: none; /* Remove sublinhado padrão do link */
            color: inherit; /* Garante que a cor do texto seja herdada */
        }
        /* Classe para cartões que devem ser quadrados */
        .card-square {
            aspect-ratio: 1 / 1; /* Define a proporção de aspecto para 1:1 (quadrado) */
        }
        /* Ajuste de fonte para telas menores, se necessário, para evitar estouro */
        @media (max-width: 640px) { /* Para telas pequenas */
            .card-link h4 {
                font-size: 1.125rem; /* text-lg */
            }
        }
    </style>
</head>
<body>
    <!-- Novo Cabeçalho com Logo Centralizada e Texto "Dom Sistemas" -->
    <header class="bg-white shadow py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-center">
            <span class="text-3xl font-bold text-gray-800">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Don</span> {{-- Adicionado 5 espaços em branco antes de "Dom" --}}
            <img src="{{ asset('images/logo.png') }}" alt="Logo Dom Sistemas" class="h-20 w-auto object-contain mx-2 sm:mx-4"> {{-- Adicionado mx-2 sm:mx-4 para espaçamento --}}
            <span class="text-3xl font-bold text-gray-800">Sistemas</span> {{-- Adicionado de volta o texto "Sistemas" --}}
        </div>
    </header>

    <!-- Conteúdo principal da página -->
    <div class="pt-6"> {{-- ALTERADO: de py-12 para pt-6 para reduzir o espaço superior --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="text-gray-900">
                    {{-- A logo e o nome foram movidos para o cabeçalho --}}

                    <!-- Grid responsivo para os cartões de funcionalidade -->
                    <!-- Agora, sempre 2 colunas em todas as telas (grid-cols-2) -->
                    <div class="grid grid-cols-2 gap-6">

                        {{-- NOVO CARTÃO: Criar Novo Pedido (Verde, mais fino e centralizado) --}}
                        <div class="flex justify-center col-span-2 md:col-span-1"> {{-- col-span-2 para ocupar a linha inteira em telas pequenas, md:col-span-1 para 1 coluna em telas médias --}}
                            <div class="bg-green-100 border border-green-300 rounded-lg shadow-md hover:shadow-lg transition duration-300 ease-in-out transform hover:-translate-y-1
                                        w-full sm:w-3/4 md:w-full lg:w-4/5 xl:w-3/4"> {{-- Controla a largura do cartão dentro da coluna --}}
                                <a href="{{ route('orders.create') }}" class="card-link py-6 px-4"> {{-- Ajuste de padding para torná-lo mais retangular --}}
                                    <div class="flex items-center justify-center mb-4">
                                        <!-- Ícone de Novo Pedido (Clipboard Plus) -->
                                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clipboard-plus text-green-600">
                                            <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                            <path d="M9 11h6"/>
                                            <path d="M12 8v6"/>
                                        </svg>
                                    </div>
                                    <h4 class="text-xl font-semibold text-green-800 text-center">Criar Novo Pedido</h4>
                                </a>
                            </div>
                        </div>

                        <!-- Cartão para Gerenciar Mesas -->
                        <div class="bg-blue-100 border border-blue-300 rounded-lg shadow-md hover:shadow-lg transition duration-300 ease-in-out transform hover:-translate-y-1 card-square">
                            <!-- Link para a página de Gerenciar Mesas -->
                            <a href="/tables" class="card-link"> <!-- Substitua "/tables" pela sua rota Laravel: {{ route('tables.index') }} -->
                                <div class="flex items-center justify-center mb-4">
                                    <!-- Ícone de Mesa (Table2) - NOVO ÍCONE -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-table-2 text-blue-600">
                                        <path d="M9 3H5a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2Z"/>
                                        <path d="M19 3h-4a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2Z"/>
                                        <path d="M9 13H5a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2v-4a2 2 0 0 0-2-2Z"/>
                                        <path d="M19 13h-4a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2v-4a2 2 0 0 0-2-2Z"/>
                                    </svg>
                                </div>
                                <h4 class="text-xl font-semibold text-blue-800 text-center">Gerenciar Mesas</h4>
                                <!-- Descrição removida -->
                            </a>
                        </div>

                        <!-- Cartão para Gerenciar Produtos -->
                        <div class="bg-green-100 border border-green-300 rounded-lg shadow-md hover:shadow-lg transition duration-300 ease-in-out transform hover:-translate-y-1 card-square">
                            <!-- Link para a página de Gerenciar Produtos -->
                            <a href="/products" class="card-link"> <!-- Substitua "/products" pela sua rota Laravel: {{ route('products.index') }} -->
                                <div class="flex items-center justify-center mb-4">
                                    <!-- Ícone de Produto (Shopping Bag) - NOVO ÍCONE -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-bag text-green-600">
                                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                                        <path d="M3 6h18"/>
                                        <path d="M16 10a4 4 0 0 1-8 0"/>
                                    </svg>
                                </div>
                                <h4 class="text-xl font-semibold text-green-800 text-center">Gerenciar Produtos</h4>
                                <!-- Descrição removida -->
                            </a>
                        </div>

                        <!-- Cartão para Gerenciar Pedidos -->
                        <div class="bg-purple-100 border border-purple-300 rounded-lg shadow-md hover:shadow-lg transition duration-300 ease-in-out transform hover:-translate-y-1 card-square">
                            <!-- Link para a página de Gerenciar Pedidos -->
                            <a href="/orders" class="card-link"> <!-- Substitua "/orders" pela sua rota Laravel: {{ route('orders.index') }} -->
                                <div class="flex items-center justify-center mb-4">
                                    <!-- Ícone de Pedido (Clipboard List) -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clipboard-list text-purple-600">
                                        <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                                        <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                        <path d="M12 11h4"/>
                                        <path d="M12 16h4"/>
                                        <path d="M8 11h.01"/>
                                        <path d="M8 16h.01"/>
                                    </svg>
                                </div>
                                <h4 class="text-xl font-semibold text-purple-800 text-center">Gerenciar Pedidos</h4>
                                <!-- Descrição removida -->
                            </a>
                        </div>

                        <!-- Cartão para Relatórios de Vendas -->
                        <div class="bg-yellow-100 border border-yellow-300 rounded-lg shadow-md hover:shadow-lg transition duration-300 ease-in-out transform hover:-translate-y-1 card-square">
                            <!-- Link para a página de Relatórios de Vendas -->
                            <a href="/reports/sales" class="card-link"> <!-- Substitua "/reports/sales" pela sua rota Laravel: {{ route('reports.sales') }} -->
                                <div class="flex items-center justify-center mb-4">
                                    <!-- Ícone de Relatório (Bar Chart) -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bar-chart text-yellow-600">
                                        <line x1="12" x2="12" y1="20" y2="10"/>
                                        <line x1="18" x2="18" y1="20" y2="4"/>
                                        <line x1="6" x2="6" y1="20" y2="16"/>
                                        <line x1="3" x2="21" y1="20" y2="20"/>
                                    </svg>
                                </div>
                                <h4 class="text-xl font-semibold text-yellow-800 text-center">Relatórios de Vendas</h4>
                                <!-- Descrição removida -->
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
