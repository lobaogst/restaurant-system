<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Estoque - Dom Santê</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background-color: #f4f4f4; }
        .top-banner { background-color: #343a40; color: #fff; text-align: center; padding: 15px 20px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2); display: flex; align-items: center; justify-content: space-between; }
        .top-banner h2 { font-size: 2.5em; margin: 0; flex-grow: 1; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3); }
        .top-icon-btn { background: none; border: none; color: white; font-size: 2em; cursor: pointer; padding: 5px; text-decoration: none; display: flex; align-items: center; justify-content: center; transition: color 0.2s; }
        .top-icon-btn:hover { color: #ccc; }
        .icon-back::before { content: '\2190'; } /* Seta para a esquerda */

        .container { padding: 20px; max-width: 900px; margin: 20px auto; background-color: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { padding: 8px 12px; border-radius: 5px; text-decoration: none; color: white; cursor: pointer; border: none; font-weight: bold;}
        .btn-primary { background-color: #007bff; }
        .btn-success { background-color: #28a745; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border-color: #f5c6cb; padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .form-inline { display: flex; gap: 5px; align-items: center; }
        .form-inline input[type="number"] { width: 80px; padding: 6px; border: 1px solid #ddd; border-radius: 4px; }
        footer { text-align: center; padding: 10px 0; background-color: #f8f9fa; border-top: 1px solid #dee2e6; margin-top: 20px; }

        @media (max-width: 768px) {
            .top-banner h2 { font-size: 1.8em; }
            .top-icon-btn { font-size: 1.5em; }
            .container { padding: 15px; margin: 15px auto; }
            table, th, td { font-size: 0.9em; }
        }
    </style>
</head>
<body>
    <header class="top-banner">
        <a href="{{ url('/dashboard') }}" class="top-icon-btn icon-back" title="Voltar para o Dashboard"></a>
        <h2>Gestão de Estoque</h2>
        <div></div>
    </header>

    <div class="container">
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Preço</th>
                    <th>Estoque Atual</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>R$ {{ number_format($product->price, 2, ',', '.') }}</td>
                        <td>{{ $product->stock_quantity }}</td> {{-- Usando $product->stock_quantity --}}
                        <td>
                            <form action="{{ route('stock.update', $product) }}" method="POST" class="form-inline">
                                @csrf
                                @method('PUT')
                                <input type="number" name="stock_quantity" value="{{ $product->stock_quantity }}" min="0" required> {{-- name="stock_quantity" --}}
                                <button type="submit" class="btn btn-primary">Atualizar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Nenhum produto cadastrado para gerenciar estoque.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <footer>
        <p>&copy; {{ date('Y') }} Dom Santê - Todos os direitos reservados.</p>
    </footer>
</body>
</html>
        