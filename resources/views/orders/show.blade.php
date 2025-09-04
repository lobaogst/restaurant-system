<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do Pedido #{{ $order->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background-color: #f4f4f4; display: flex; flex-direction: column; min-height: 100vh; }
        .top-banner { /* Seus estilos de banner */ }
        .top-icon-btn { /* Seus estilos de botão */ }
        .container {
            flex-grow: 1;
            padding: 20px;
            max-width: 800px;
            margin: 20px auto;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        h1, h2, h3 { color: #333; }
        p { margin-bottom: 10px; }
        .order-items-list { list-style: none; padding: 0; }
        .order-item { border-bottom: 1px dashed #eee; padding: 8px 0; display: flex; justify-content: space-between; }
        .order-total { text-align: right; font-size: 1.3em; font-weight: bold; margin-top: 20px; padding-top: 10px; border-top: 1px solid #eee; }
        .btn-back { display: inline-block; margin-top: 20px; padding: 10px 15px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 5px; }
        .btn-back:hover { background-color: #5a6268; }
        .status-badge {
            display: inline-block;
            padding: .25em .4em;
            font-size: 75%;
            font-weight: 700;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: .25rem;
            color: #fff;
            background-color: #007bff; /* Padrão */
        }
        .status-Pendente { background-color: #ffc107; color: #343a40; }
        .status-EmPreparacao { background-color: #17a2b8; }
        .status-Pronto { background-color: #28a745; }
        .status-Entregue { background-color: #6f42c1; }
        .status-Pago { background-color: #20c997; }
        .status-Cancelado { background-color: #dc3545; }
    </style>
</head>
<body>
    <header class="top-banner">
        <a href="{{ url('/orders') }}" class="top-icon-btn icon-back" title="Voltar para Pedidos"></a>
        <h2>Detalhes do Pedido</h2>
        <div></div>
    </header>

    <div class="container">
        <h1>Pedido #{{ $order->id }}</h1>

        <p><strong>Mesa:</strong> {{ $order->table->table_number }}</p>
        <p><strong>Status:</strong> <span class="status-badge status-{{ str_replace(' ', '', $order->status) }}">{{ $order->status }}</span></p>
        <p><strong>Observações:</strong> {{ $order->observations ?? 'Nenhuma.' }}</p>
        <p><strong>Criado em:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
        <p><strong>Última atualização:</strong> {{ $order->updated_at->format('d/m/Y H:i') }}</p>

        <h3>Itens do Pedido:</h3>
        @if($order->orderItems->isEmpty())
            <p>Nenhum item neste pedido.</p>
        @else
            <ul class="order-items-list">
                @foreach($order->orderItems as $item)
                    <li class="order-item">
                        <span>{{ $item->quantity }}x {{ $item->product->name }}</span>
                        <span>R$ {{ number_format($item->subtotal, 2, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
        @endif

        <div class="order-total">
            Total do Pedido: R$ {{ number_format($order->total_amount, 2, ',', '.') }}
        </div>

        <a href="{{ route('orders.index') }}" class="btn-back">Voltar para a lista de Pedidos</a>
    </div>

    <footer>
        <p>&copy; {{ date('Y') }} Dom Santê - Todos os direitos reservados.</p>
    </footer>
</body>
</html>