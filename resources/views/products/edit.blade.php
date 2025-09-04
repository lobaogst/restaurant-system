<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto</title>
    <style>
        /* Seus estilos CSS básicos */
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        h1 { color: #333; text-align: center; margin-bottom: 30px; }
        .form-container { max-width: 600px; margin: 0 auto; background-color: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); }
        form div { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input[type="text"], input[type="number"], textarea, select {
            width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;
            font-size: 1em;
        }
        input[type="number"] { -moz-appearance: textfield; } /* Remove setas em Firefox */
        input[type="number"]::-webkit-outer-spin-button,
        input[type="number"]::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; } /* Remove setas em Chrome/Safari */

        .btn { padding: 10px 18px; border-radius: 5px; text-decoration: none; color: white; cursor: pointer; border: none; font-weight: bold; transition: background-color 0.3s ease; }
        .btn-primary { background-color: #007bff; }
        .btn-primary:hover { background-color: #0056b3; }
        .btn-secondary { background-color: #6c757d; margin-left: 10px; }
        .btn-secondary:hover { background-color: #5a6268; }
        .error-message { color: #dc3545; font-size: 0.85em; margin-top: 5px; }
        .alert { padding: 15px; border-radius: 5px; margin-bottom: 20px; font-size: 0.95em; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Editar Produto</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.update', $product) }}" method="POST">
            @csrf
            @method('PUT') {{-- Necessário para o método UPDATE --}}

            <div>
                <label for="name">Nome do Produto:</label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                @error('name')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="description">Descrição:</label>
                <textarea id="description" name="description">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="price">Preço:</label>
                <input type="number" id="price" name="price" step="0.01" min="0" value="{{ old('price', $product->price) }}" required>
                @error('price')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            {{-- CAMPO OBRIGATÓRIO: Quantidade em Estoque --}}
            <div>
                <label for="stock_quantity">Quantidade em Estoque:</label>
                <input type="number" id="stock_quantity" name="stock_quantity" min="0" value="{{ old('stock_quantity', $product->stock_quantity) }}" required>
                @error('stock_quantity')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            {{-- CAMPO OBRIGATÓRIO: Categoria --}}
            <div>
                <label for="category">Categoria:</label>
                <input type="text" id="category" name="category" value="{{ old('category', $product->category) }}" required>
                @error('category')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            {{-- CAMPO: Disponível para Venda --}}
            <div>
                <label for="is_available">Disponível para Venda:</label>
                <select id="is_available" name="is_available" required>
                    <option value="1" {{ old('is_available', $product->is_available) == 1 ? 'selected' : '' }}>Sim</option>
                    <option value="0" {{ old('is_available', $product->is_available) == 0 ? 'selected' : '' }}>Não</option>
                </select>
                @error('is_available')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            {{-- Você pode adicionar um campo para upload de imagem aqui mais tarde --}}
            <div>
                <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>
