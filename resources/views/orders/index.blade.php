<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Pedidos - Dom Santê</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background-color: #f4f4f4; display: flex; flex-direction: column; min-height: 100vh; }
        .top-banner {
            background-color: #343a40;
            color: #fff;
            text-align: center;
            padding: 15px 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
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
        .top-icon-btn:hover { color: #ccc; }
        .icon-back::before { content: '\2190'; } /* Seta para a esquerda */
        .icon-add::before { content: '\002B'; } /* Sinal de mais */

        .container {
            flex-grow: 1;
            padding: 20px;
            max-width: 1200px;
            margin: 20px auto;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        h1 { color: #333; text-align: center; margin-bottom: 20px; }
        .alert { padding: 10px; margin-bottom: 20px; border-radius: 5px; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f2f2f2; font-weight: bold; }
        tr:hover { background-color: #f9f9f9; }

        .btn { padding: 8px 12px; border-radius: 5px; text-decoration: none; color: white; cursor: pointer; border: none; font-weight: bold; font-size: 0.9em; }
        .btn-info { background-color: #17a2b8; }
        .btn-danger { background-color: #dc3545; }
        .btn-sm { padding: 5px 10px; font-size: 0.8em; }

        .action-buttons { display: flex; gap: 5px; }

        /* Media Queries para Responsividade */
        @media (max-width: 768px) {
            .top-banner h2 { font-size: 1.8em; }
            .top-icon-btn { font-size: 1.5em; }
            table, thead, tbody, th, td, tr { display: block; }
            thead tr { position: absolute; top: -9999px; left: -9999px; } /* Esconde o cabeçalho original */
            tr { border: 1px solid #ccc; margin-bottom: 10px; }
            td { border-bottom: none; position: relative; padding-left: 50%; text-align: right; }
            td::before {
                position: absolute;
                top: 6px;
                left: 6px;
                width: 45%;
                padding-right: 10px;
                white-space: nowrap;
                text-align: left;
                font-weight: bold;
            }
            /* Adiciona os "rótulos" para cada célula em telas pequenas */
            td:nth-of-type(1)::before { content: "ID:"; }
            td:nth-of-type(2)::before { content: "Mesa:"; }
            td:nth-of-type(3)::before { content: "Status:"; }
            td:nth-of-type(4)::before { content: "Total:"; }
            td:nth-of-type(5)::before { content: "Data:"; }
            td:nth-of-type(6)::before { content: "Ações:"; }
        }

        footer { text-align: center; padding: 10px 0; background-color: #f8f9fa; border-top: 1px solid #dee2e6; margin-top: 20px; }
    </style>
</head>
<body>
    <header class="top-banner">
        <a href="{{ url('/') }}" class="top-icon-btn icon-back" title="Voltar"></a>
        <h2>Pedidos</h2>
        <a href="{{ route('orders.create') }}" class="top-icon-btn icon-add" title="Novo Pedido"></a>
    </header>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($orders->isEmpty()) {{-- O método isEmpty() é seguro aqui porque $orders é uma coleção --}}
            <p style="text-align: center; margin-top: 30px;">Nenhum pedido encontrado. <a href="{{ route('orders.create') }}">Crie um novo pedido agora!</a></p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Mesa</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Data</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>Mesa {{ $order->table->table_number ?? 'N/A' }}</td> {{-- Adiciona ?? 'N/A' para caso a mesa não exista por algum motivo --}}
                            <td>{{ $order->status }}</td>
                            <td>R$ {{ number_format($order->total_amount, 2, ',', '.') }}</td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-info btn-sm">Ver</a>
                                    {{-- Botão de Excluir (requer um formulário para POST/DELETE) --}}
                                    <form action="{{ route('orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este pedido?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <footer>
        <p>&copy; {{ date('Y') }} Dom Santê - Todos os direitos reservados.</p>
    </footer>
</body>
</html>