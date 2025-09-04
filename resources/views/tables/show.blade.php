<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes da Mesa {{ $table->table_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        .details-grid {
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 10px;
            margin-bottom: 20px;
        }
        .details-grid strong { grid-column: 1; }
        .details-grid span { grid-column: 2; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { padding: 8px 12px; border-radius: 4px; text-decoration: none; color: white; cursor: pointer; border: none;}
        .btn-primary { background-color: #007bff; }
        .btn-secondary { background-color: #6c757d; margin-left: 10px; }
        .btn-success { background-color: #28a745; }
        .btn-danger { background-color: #dc3545; }
        .total-conta {
            margin-top: 30px;
            padding: 15px;
            border: 1px solid #007bff;
            background-color: #e7f0ff;
            border-radius: 5px;
            font-size: 1.2em;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .alert {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <h1>Detalhes da Mesa {{ $table->table_number }}</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="details-grid">
        <strong>Número da Mesa:</strong> <span>{{ $table->table_number }}</span>
        <strong>Capacidade:</strong> <span>{{ $table->capacity }}</span>
    </div>

    <h2>Pedidos Ativos para esta Mesa:</h2>
    @if($table->orders->isEmpty())
        <p>Não há pedidos ativos para esta mesa.</p>
    @else
        @foreach($table->orders as $order)
            <div style="border: 1px solid #ccc; padding: 10px; margin-bottom: 15px; border-radius: 5px;">
                <h3>Pedido #{{ $order->id }} - Status: {{ $order->status }}</h3>
                <p>Total do Pedido: R$ {{ number_format($order->total_amount, 2, ',', '.') }}</p>
                <h4>Itens:</h4>
                {{-- CORRIGIDO AQUI: de $order->items para $order->orderItems --}}
                @if($order->orderItems->isEmpty())
                    <p>Este pedido não possui itens.</p>
                @else
                    <ul>
                        {{-- CORRIGIDO AQUI: de $order->items para $order->orderItems --}}
                        @foreach($order->orderItems as $item)
                            <li>
                                {{ $item->product->name ?? 'Produto Removido' }} -
                                {{ $item->quantity }}x
                                (R$ {{ number_format($item->price, 2, ',', '.') }} cada) =
                                R$ {{ number_format($item->quantity * $item->price, 2, ',', '.') }}
                            </li>
                        @endforeach
                    </ul>
                @endif
                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-secondary">Ver Detalhes do Pedido</a>
            </div>
        @endforeach
    @endif

    ---

    <div class="total-conta">
        <span>Total da Conta da Mesa:</span>
        <span>R$ {{ number_format($totalAmount, 2, ',', '.') }}</span>
    </div>

    {{-- Formulário para fechar a conta da mesa --}}
    <form action="{{ route('tables.close_account', $table->id) }}" method="POST" style="margin-top: 20px;">
        @csrf
        <button type="submit" class="btn btn-success">Fechar Conta da Mesa</button>
    </form>

    <a href="{{ route('tables.index') }}" class="btn btn-secondary" style="margin-top: 20px;">Voltar para Mesas</a>
</body>
</html>