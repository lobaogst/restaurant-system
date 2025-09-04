<!DOCTYPE html>
 <html lang="pt-br">
 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Relatório de Vendas - Dom Santê</title>
     <style>
         /* Estilos básicos para a página */
         body {
             font-family: Arial, sans-serif;
             margin: 0;
             background-color: #f4f4f4;
         }
         .top-banner {
             background-color: #343a40;
             color: #fff;
             text-align: center;
             padding: 15px 20px;
             box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
             display: flex;
             align-items: center;
             justify-content: space-between;
         }
         .top-banner h2 {
             font-size: 2.5em;
             margin: 0;
             flex-grow: 1;
             text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
         }
         .top-icon-btn {
             background: none;
             border: none;
             color: white;
             font-size: 2em;
             cursor: pointer;
             padding: 5px;
             text-decoration: none;
             display: flex;
             align-items: center;
             justify-content: center;
             transition: color 0.2s;
         }
         .top-icon-btn:hover {
             color: #ccc;
         }
         .icon-back::before {
             content: '\2190'; /* Seta para a esquerda */
         }

         .container {
             padding: 20px;
             max-width: 1000px;
             margin: 20px auto;
             background-color: #fff;
             border-radius: 8px;
             box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
         }
         .filter-form {
             display: flex;
             gap: 10px;
             margin-bottom: 20px;
             flex-wrap: wrap;
             align-items: flex-end;
         }
         .filter-form label {
             font-weight: bold;
             margin-bottom: 5px;
             display: block;
         }
         .filter-form input type="date"],
         .filter-form button {
             padding: 8px;
             border: 1px solid #ddd;
             border-radius: 4px;
         }
         .filter-form button {
             background-color: #007bff;
             color: white;
             cursor: pointer;
         }
         .filter-form button:hover {
             background-color: #0056b3;
         }

         .sales-summary {
             text-align: right;
             font-size: 1.4em;
             font-weight: bold;
             margin-top: 20px;
             padding-top: 10px;
             border-top: 1px solid #eee;
         }

         /* Estilos para os containers dos gráficos */
         .chart-container-flex {
             display: flex;
             flex-wrap: wrap;
             justify-content: space-around;
             margin-top: 30px;
         }
         .chart-item {
             width: 45%; /* Aproximadamente metade da largura */
             min-width: 300px; /* Garante que não fique muito pequeno em telas menores */
             margin-bottom: 20px;
             background-color: #fff; /* Fundo branco para os gráficos */
             padding: 15px;
             border-radius: 8px;
             box-shadow: 0 2px 4px rgba(0,0,0,0.05); /* Sombra leve */
         }
         .chart-item h3 {
             text-align: center;
             margin-top: 0;
             color: #555;
             font-size: 1.2em;
             border-bottom: 1px solid #eee;
             padding-bottom: 10px;
             margin-bottom: 15px;
         }

         /* ESTILO CRÍTICO PARA O CANVAS DENTRO DO CONTAINER */
         /* Reduzindo a altura dos gráficos pela metade */
         .chart-item canvas {
             display: block;
             width: 100% !important; /* Importante para sobrescrever estilos internos do Chart.js */
             height: 200px; /* Altura reduzida pela metade */
             max-height: 300px; /* Limite máximo ajustado */
         }

         /* Estilo para o terceiro gráfico ocupar a largura total */
         .chart-item.full-width {
             width: 95%; /* Quase largura total para o gráfico de linhas */
         }

         .order-card {
             background-color: #f9f9f9;
             border: 1px solid #eee;
             border-radius: 8px;
             padding: 15px;
             margin-bottom: 15px;
         }
         .order-card h3 {
             margin-top: 0;
             color: #333;
         }
         .order-card p {
             margin: 5px 0;
             font-size: 0.9em;
         }
         .order-card ul {
             list-style: none;
             padding: 0;
             margin-top: 10px;
             border-top: 1px dashed #eee;
             padding-top: 10px;
         }
         .order-card ul li {
             margin-bottom: 5px;
         }
         .order-card .total {
             text-align: right;
             font-weight: bold;
             font-size: 1.1em;
             margin-top: 10px;
         }

         footer {
             text-align: center;
             padding: 10px 0;
             background-color: #f8f9fa;
             border-top: 1px solid #dee2e6;
             margin-top: 20px;
         }

         /* Media Queries para Responsividade */
         @media (max-width: 768px) {
             .filter-form {
                 flex-direction: column;
                 align-items: stretch;
             }
             .filter-form > div {
                 width: 100%;
             }
             .chart-item {
                 width: 95%; /* Em telas menores, todos os gráficos ocupam a largura total */
             }
             .chart-item.full-width {
                 width: 95%;
             }
             .chart-item canvas {
                 height: 150px; /* Altura ainda menor para telas de celular */
             }
         }
     </style>
 </head>
 <body>
     <header class="top-banner">
         <a href="{{ url('/tables') }}" class="top-icon-btn icon-back" title="Voltar para Mesas"></a>
         <h2>Relatório de Vendas</h2>
         <div></div>
     </header>

     <div class="container">
         <form action="{{ route('reports.sales') }}" method="GET" class="filter-form">
             <div>
                 <label for="start_date">Data Inicial:</label>
                 <input type="date" id="start_date" name="start_date" value="{{ $startDate ?? '' }}">
             </div>
             <div>
                 <label for="end_date">Data Final:</label>
                 <input type="date" id="end_date" name="end_date" value="{{ $endDate ?? '' }}">
             </div>
             <button type="submit" class="btn btn-primary">Filtrar</button>
             <a href="{{ route('reports.sales') }}" class="btn" style="background-color: #6c757d; color: white;">Limpar Filtros</a>
         </form>

         <div class="sales-summary">
             Total de Vendas no Período: R$ {{ number_format($totalSales, 2, ',', '.') }}
         </div>

         <div class="chart-container-flex">
             <div class="chart-item">
                 <h3>Produtos Mais Vendidos (Quantidade)</h3>
                 <canvas id="topProductsChart"></canvas>
             </div>
             <div class="chart-item">
                 <h3>Proporção de Vendas por Produto</h3>
                 <canvas id="productProportionChart"></canvas>
             </div>
             <div class="chart-item full-width">
                 <h3>Receita por Produto</h3>
                 <canvas id="revenueByProductChart"></canvas>
             </div>
         </div>
         @forelse($orders as $order)
             <div class="order-card">
                 <h3>Pedido #{{ $order->id }} - Mesa {{ $order->table->table_number ?? 'N/A' }}</h3>
                 <p>Status: {{ $order->status }}</p>
                 <p>Data: {{ $order->created_at->format('d/m/Y H:i') }}</p>
                 <p>Observações: {{ $order->observations ?? 'Nenhuma.' }}</p>
                 <h4>Itens:</h4>
                 <ul>
                     @forelse($order->orderItems as $item)
                         <li>
                             {{ $item->quantity }}x {{ $item->product->name ?? 'Produto Desconhecido' }}
                             (R$ {{ number_format($item->price, 2, ',', '.') }}) - Subtotal: R$ {{ number_format($item->subtotal, 2, ',', '.') }}
                         </li>
                     @empty
                         <li>Nenhum item registrado para este pedido.</li>
                     @endforelse
                 </ul>
                 <div class="total">Total do Pedido: R$ {{ number_format($order->total_amount, 2, ',', '.') }}</div>
             </div>
         @empty
             <p>Nenhuma venda encontrada para o período selecionado.</p>
         @endforelse
     </div>

     <footer>
         <p>&copy; {{ date('Y') }} Dom Santê - Todos os direitos reservados.</p>
     </footer>

     <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
     <script>
         // Dados passados pelo Laravel (convertidos para números no JavaScript)
         const productNames = @json($productNames);
         const rawQuantitiesSold = @json($quantitiesSold);
         const rawRevenueByProduct = @json($revenueByProduct);

         // Garante que os valores numéricos sejam convertidos de string para float
         const quantitiesSold = rawQuantitiesSold.map(value => parseFloat(value));
         const revenueByProduct = rawRevenueByProduct.map(value => parseFloat(value));

         // Função para gerar cores dinamicamente para os gráficos
         function generateColors(numColors) {
             const colors = [];
             for (let i = 0; i < numColors; i++) {
                 const hue = (i * (360 / numColors)) % 360;
                 colors.push(`hsl(${hue}, 70%, 60%)`);
             }
             return colors;
         }
         const backgroundColors = generateColors(productNames.length);
         const borderColors = backgroundColors.map(color => color.replace('60%)', '40%)'));

         // --- Gráfico de BARRAS HORIZONTAL: Produtos Mais Vendidos por Quantidade ---
         if (document.getElementById('topProductsChart')) {
             const topProductsCtx = document.getElementById('topProductsChart').getContext('2d');
             new Chart(topProductsCtx, {
                 type: 'bar',
                 data: {
                     labels: productNames,
                     datasets: [{
                         label: 'Quantidade Vendida',
                         data: quantitiesSold,
                         backgroundColor: backgroundColors,
                         borderColor: borderColors,
                         borderWidth: 1,
                         barThickness: 10, // Reduzindo a largura da barra (ajuste conforme necessário)
                         maxBarThickness: 15, // Opcional: define uma largura máxima para evitar barras muito largas
                     }]
                 },
                 options: {
                     indexAxis: 'y', // Define o gráfico como barras horizontais
                     responsive: true,
                     maintainAspectRatio: false, // Permite que o gráfico se ajuste ao tamanho do container CSS
                     scales: {
                         x: { // Eixo X agora é a quantidade
                             beginAtZero: true,
                             title: {
                                 display: true,
                                 text: 'Quantidade'
                             }
                         },
                         y: { // Eixo Y agora são os produtos
                             title: {
                                 display: true,
                                 text: 'Produto'
                             }
                         }
                     },
                     plugins: {
                         legend: {
                             display: false
                         },
                         tooltip: {
                             callbacks: {
                                 label: function(context) {
                                     let label = context.dataset.label || '';
                                     if (label) {
                                         label += ': ';
                                     }
                                     label += context.raw + ' unidades';
                                     return label;
                                 }
                             }
                         }
                     }
                 }
             });
         }

         // --- Gráfico de Pizza/Donut: Proporção de Vendas por Produto ---
         if (document.getElementById('productProportionChart')) {
             const proportionCtx = document.getElementById('productProportionChart').getContext('2d');
             new Chart(proportionCtx, {
                 type: 'doughnut',
                 data: {
                     labels: productNames,
                     datasets: [{
                         label: 'Quantidade Vendida',
                         data: quantitiesSold,
                         backgroundColor: backgroundColors,
                         borderColor: borderColors,
                         borderWidth: 1
                     }]
                 },
                 options: {
                     responsive: true,
                     maintainAspectRatio: false,
                     plugins: {
                         legend: {
                             position: 'right',
                         },
                         tooltip: {
                             callbacks: {
                                 label: function(context) {
                                     const label = context.label || '';
                                     const value = context.raw;
                                     const total = context.dataset.data.reduce((acc, current) => acc + current, 0);
                                     const percentage = ((value / total) * 100).toFixed(2);
                                     return `${label}: ${value} unidades (${percentage}%)`;
                                 }
                             }
                         }
                     }
                 }
             });
         }

         // --- Gráfico de Linhas: Receita por Produto ---
         if (document.getElementById('revenueByProductChart')) {
             const revenueCtx = document.getElementById('revenueByProductChart').getContext('2d');
             new Chart(revenueCtx, {
                 type: 'line',
                 data: {
                     labels: productNames,
                     datasets: [{
                         label: 'Receita Gerada (R$)',
                         data: revenueByProduct,
                         borderColor: 'rgb(75, 192, 192)',
                         tension: 0.1,
                         fill: false
                     }]
                 },
                 options: {
                     responsive: true,
                     maintainAspectRatio: false,
                     scales: {
                         y: {
                             beginAtZero: true,
                             title: {
                                 display: true,
                                 text: 'Receita (R$)'
                             }
                         },
                         x: {
                             title: {
                                 display: true,
                                 text: 'Produto'
                             }
                         }
                     },
                     plugins: {
                         legend: {
                             display: true,
                             position: 'top',
                         },
                         tooltip: {
                             callbacks: {
                                 label: function(context) {
                                     let label = context.dataset.label || '';
                                     if (label) {
                                         label += ': ';
                                     }
                                     label += 'R$ ' + context.raw.toFixed(2).replace('.', ',');
                                     return label;
                                 }
                             }
                         }
                     }
                 }
             });
         }
     </script>
 </body>
 </html>