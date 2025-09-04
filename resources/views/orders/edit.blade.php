<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pedido #{{ $order->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        form div { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        select, input[type="number"] {
            width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;
        }
        .btn { padding: 8px 12px; border-radius: 4px; text-decoration: none; color: white; cursor: pointer; border: none;}
        .btn-primary { background-color: #007bff; }
        .btn-secondary { background-color: #6c757d; margin-left: 10px; }
        .error-message { color: red; font-size: 0.9em; margin-top: 5px; }
        .product-item { display: flex; align-items: center; margin-bottom: 10px; }
        .product-item select { flex: 2; margin-right: 10px; }
        .product-item input { flex: 1; margin-right: 10px; }
        .remove-product-btn { background-color: #dc3545; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 4px; }
        .add-product-btn { background-color: #28a745; margin-top: 10px; }
        .alert { padding: 10px; margin-bottom: 20px; border-radius: 4px; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <h1>Editar Pedido #{{ $order->id }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('orders.update', $order->id) }}" method="POST">
        @csrf
        @method('PUT') {{-- Indica que é um método PUT/PATCH para atualização --}}

        <div>
            <label for="table_id">Mesa:</label>
            <select id="table_id" name="table_id" required>
                <option value="">Selecione uma mesa</option>
                @foreach($tables as $table)
                    <option value="{{ $table->id }}" {{ ($order->table_id == $table->id || old('table_id') == $table->id) ? 'selected' : '' }}>
                        Mesa {{ $table->table_number }} (Capacidade: {{ $table->capacity }})
                    </option>
                @endforeach
            </select>
            @error('table_id')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="status">Status do Pedido:</label>
            <select id="status" name="status" required>
                <option value="Pendente" {{ ($order->status == 'Pendente' || old('status') == 'Pendente') ? 'selected' : '' }}>Pendente</option>
                <option value="Em Preparo" {{ ($order->status == 'Em Preparo' || old('status') == 'Em Preparo') ? 'selected' : '' }}>Em Preparo</option>
                <option value="Pronto" {{ ($order->status == 'Pronto' || old('status') == 'Pronto') ? 'selected' : '' }}>Pronto</option>
                <option value="Entregue" {{ ($order->status == 'Entregue' || old('status') == 'Entregue') ? 'selected' : '' }}>Entregue</option>
                <option value="Pago" {{ ($order->status == 'Pago' || old('status') == 'Pago') ? 'selected' : '' }}>Pago</option>
                <option value="Cancelado" {{ ($order->status == 'Cancelado' || old('status') == 'Cancelado') ? 'selected' : '' }}>Cancelado</option>
            </select>
            @error('status')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <h3>Itens do Pedido:</h3>
        <div id="product-items-container">
            @foreach($order->items as $index => $item)
                <div class="product-item">
                    <select name="products[{{ $index }}][id]" required>
                        <option value="">Selecione um produto</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ ($item->product_id == $product->id || old("products.{$index}.id") == $product->id) ? 'selected' : '' }}>
                                {{ $product->name }} - R$ {{ number_format($product->price, 2, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                    <input type="number" name="products[{{ $index }}][quantity]" placeholder="Qtd" min="1" value="{{ old("products.{$index}.quantity", $item->quantity) }}" required>
                    <button type="button" class="remove-product-btn" onclick="removeProductItem(this)">Remover</button>
                </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-success add-product-btn" onclick="addProductItem()">Adicionar Produto</button>

        <div>
            <button type="submit" class="btn btn-primary">Atualizar Pedido</button>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>

    <script>
        // Inicializa o productItemIndex com o maior índice existente ou 0
        let productItemIndex = {{ count($order->items) > 0 ? count($order->items) -1 : 0 }};
        if (productItemIndex < 0) productItemIndex = 0; // Garante que comece do 0 se não houver itens

        function addProductItem() {
            productItemIndex++;

            const container = document.getElementById('product-items-container');
            const newItem = document.createElement('div');
            newItem.classList.add('product-item');
            newItem.innerHTML = `
                <select name="products[${productItemIndex}][id]" required>
                    <option value="">Selecione um produto</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }} - R$ {{ number_format($product->price, 2, ',', '.') }}</option>
                    @endforeach
                </select>
                <input type="number" name="products[${productItemIndex}][quantity]" placeholder="Qtd" min="1" value="1" required>
                <button type="button" class="remove-product-btn" onclick="removeProductItem(this)">Remover</button>
            `;
            container.appendChild(newItem);
        }

        function removeProductItem(button) {
            const itemToRemove = button.closest('.product-item');
            if (itemToRemove) {
                itemToRemove.remove();
            }
        }

        // Garante que pelo menos um item é adicionado ao carregar se não houver nenhum
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('product-items-container');
            if (container.children.length === 0) {
                addProductItem();
            }
        });
    </script>
</body>
</html>