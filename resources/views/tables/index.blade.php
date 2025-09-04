<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mesas - Dom Santê</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background-color: #f4f4f4; display: flex; flex-direction: column; min-height: 100vh; }
        h1 { color: #333; text-align: center; margin-bottom: 20px; } /* Mantido, mas não será usado para "Dom Santê" */

        /* Tarja superior "Mesas" com ícones e efeito de brilho */
        .top-banner {
            background-color: #343a40; /* Cor de fundo escura */
            color: #fff;
            text-align: center;
            padding: 15px 20px; /* Ajustado padding */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden; /* Para o efeito de brilho */
            display: flex; /* Para alinhar itens na tarja */
            align-items: center; /* Alinha verticalmente */
            justify-content: space-between; /* Espaça os elementos */
        }

        .top-banner h2 {
            font-size: 2.5em;
            margin: 0;
            flex-grow: 1; /* Permite que o título ocupe o espaço central */
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        /* Simulação do efeito de brilho */
        .top-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: rgba(255, 255, 255, 0.1);
            transform: rotate(-45deg) translate(-50%, -50%);
            transition: background 0.5s ease-in-out;
        }

        .top-banner:hover::before {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Botões de ícone na tarja */
        .top-icon-btn {
            background: none;
            border: none;
            color: white;
            font-size: 2em; /* Tamanho maior para ícones */
            cursor: pointer;
            padding: 5px;
            text-decoration: none; /* Remover sublinhado de links */
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s;
        }
        .top-icon-btn:hover {
            color: #ccc; /* Cor ao passar o mouse */
        }

        /* Ícones específicos */
        .icon-plus::before { content: '+'; } /* Ícone de mais */
        .icon-back::before { content: '\2190'; } /* Ícone de seta para a esquerda (Unicode) */
        /* Para ícones mais complexos, usar uma biblioteca como Font Awesome (necessitaria de CDN ou instalação) */


        .container {
            flex-grow: 1; /* O container ocupa o espaço restante */
            padding: 20px;
        }

        .btn { padding: 10px 15px; border-radius: 5px; text-decoration: none; color: white; cursor: pointer; border: none; font-weight: bold; }
        .btn-primary { background-color: #007bff; }
        .btn-success { background-color: #28a745; }
        .btn-secondary { background-color: #6c757d; margin-left: 10px; }

        .alert { padding: 10px; margin-bottom: 20px; border-radius: 4px; text-align: center; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        .tables-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(80px, 1fr));
            gap: 15px;
            padding: 15px;
            margin-top: 20px; /* Espaço abaixo da tarja */
        }

        .table-item {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 1.2em;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            color: #333;
            height: 80px;
            border: 2px solid #ccc;
            transition: transform 0.2s;
            position: relative;
        }

        .table-item:hover { transform: scale(1.05); }

        .table-status-livre { background-color: #d4edda; border-color: #28a745; color: #155724; }
        .table-status-ocupada { background-color: #f8d7da; border-color: #dc3545; color: #721c24; }

        .table-actions { position: absolute; top: 5px; right: 5px; display: none; flex-direction: column; gap: 5px; z-index: 10; }
        .table-item:hover .table-actions { display: flex; }
        .table-actions .btn-sm { padding: 5px 8px; font-size: 0.8em; border-radius: 4px; }

        /* Esconder a div top-buttons que não será mais usada */
        .top-buttons { display: none; }

        footer { text-align: center; padding: 10px 0; background-color: #f8f9fa; border-top: 1px solid #dee2e6; }

    </style>
</head>
<body>
    <header class="top-banner">
        <a href="{{ url('/') }}" class="top-icon-btn icon-back" title="Voltar para o Início"></a>
        <h2>Mesas</h2>
        {{-- Botão para criar nova mesa, sem ícone, para manter a proporção com o "voltar" --}}
        <a href="{{ route('tables.create') }}" class="top-icon-btn icon-plus" title="Adicionar Nova Mesa"></a>
    </header>

    <div class="container main-content">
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

        @if($tables->isEmpty())
            <p style="text-align: center;">Nenhuma mesa cadastrada. Adicione uma nova mesa para começar!</p>
        @else
            <div class="tables-grid">
                @foreach($tables as $table)
                    @php
                        // Verifica se há qualquer pedido para esta mesa que NÃO esteja "Pago" ou "Cancelado"
                        $isOccupied = $table->orders->whereNotIn('status', ['Pago', 'Cancelado'])->isNotEmpty();
                        $statusClass = $isOccupied ? 'table-status-ocupada' : 'table-status-livre';
                    @endphp
                    <div class="table-item {{ $statusClass }}" onclick="window.location='{{ route('tables.show', $table->id) }}'">
                        Mesa {{ $table->table_number }}
                        <div class="table-actions">
                            <a href="{{ route('tables.edit', $table->id) }}" class="btn btn-primary btn-sm">Editar</a>
                            {{-- FORMULÁRIO DE EXCLUSÃO: CONFIRMAÇÃO REMOVIDA --}}
                            <form action="{{ route('tables.destroy', $table->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <footer>
        <p>&copy; {{ date('Y') }} Dom Santê - Todos os direitos reservados.</p>
    </footer>
</body>
</html>