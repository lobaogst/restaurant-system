<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Novo Pedido - Dom Santê</title>
    <!-- Inclui a estilização que você já tinha -->
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background-color: #f4f4f4; display: flex; flex-direction: column; min-height: 100vh; }
        h1 { color: #333; text-align: center; margin-bottom: 20px; }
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
        .icon-back::before { content: '\2190'; }
        .container {
            flex-grow: 1;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .section {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 20px;
            box-sizing: border-box;
        }
        .product-list-section {
            flex: 2;
            min-width: 300px;
        }
        .order-summary-section {
            flex: 1;
            min-width: 280px;
        }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group select,
        .form-group input[type="number"],
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .btn { padding: 10px 15px; border-radius: 5px; text-decoration: none; color: white; cursor: pointer; border: none; font-weight: bold;}
        .btn-success { background-color: #28a745; }
        .btn-danger { background-color: #dc3545; }
        .btn-info { background-color: #17a2b8; }
        .product-list {
            margin-top: 20px;
        }
        .product-item {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 10px 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: background-color 0.2s, box-shadow 0.2s;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .product-item:hover {
            background-color: #f9f9f9;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        .product-details {
            flex-grow: 1;
        }
        .product-details h3 {
            font-size: 1.1em;
            margin: 0 0 5px 0;
            color: #333;
        }
        .product-details p {
            font-size: 0.85em;
            color: #555;
            margin: 0;
        }
        .product-item .price {
            font-weight: bold;
            color: #007bff;
            font-size: 1.1em;
            margin-left: 15px;
        }
        .order-items-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px dashed #eee;
        }
        .order-item:last-child { border-bottom: none; }
        .order-item-name { font-weight: bold; }
        .order-item-quantity-control { display: flex; align-items: center; gap: 5px; }
        .order-item-quantity-control button {
            background-color: #f0f0f0;
            border: 1px solid #ccc;
            border-radius: 4px;
            padding: 3px 8px;
            cursor: pointer;
            font-weight: bold;
        }
        .order-item-quantity-control button:hover { background-color: #e0e0e0; }
        .order-total {
            text-align: right;
            font-size: 1.2em;
            font-weight: bold;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #eee;
        }
        footer { text-align: center; padding: 10px 0; background-color: #f8f9fa; border-top: 1px solid #dee2e6; margin-top: 20px; }
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            .product-list-section,
            .order-summary-section {
                flex: none;
                width: 100%;
            }
            .top-banner h2 {
                font-size: 1.8em;
            }
            .top-icon-btn {
                font-size: 1.5em;
            }
        }
    </style>
</head>
<body>
    <header class="top-banner">
        <a href="{{ url('/tables') }}" class="top-icon-btn icon-back" title="Voltar para Mesas"></a>
        <h2>Novo Pedido</h2>
        <div></div>
    </header>

    <div class="container">
        <div class="section product-list-section">
            <h2>Cardápio</h2>
            <div class="product-list">
                @forelse($products as $product)
                    <div class="product-item" data-product-id="{{ $product->id }}" data-product-name="{{ $product->name }}" data-product-price="{{ $product->price }}">
                        <div class="product-details">
                            <h3>{{ $product->name }}</h3>
                            <p>{{ $product->description ?? 'Sem descrição.' }}</p>
                        </div>
                        <span class="price">R$ {{ number_format($product->price, 2, ',', '.') }}</span>
                    </div>
                @empty
                    <p>Nenhum produto cadastrado. Adicione produtos ao cardápio primeiro.</p>
                @endforelse
            </div>
        </div>

        <div class="section order-summary-section">
            <h2>Resumo do Pedido</h2>
            <form id="orderForm" action="{{ route('orders.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="table_id">Selecionar Mesa:</label>
                    <select name="table_id" id="table_id" required>
                        <option value="">-- Selecione uma Mesa --</option>
                        @foreach($tables as $table)
                            <option value="{{ $table->id }}" @if(request('table_id') == $table->id) selected @endif>
                                Mesa {{ $table->table_number }} (Capacidade: {{ $table->capacity }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <input type="hidden" name="items" id="order_items_input">

                <div class="form-group">
                    <label for="observations">Observações:</label>
                    <textarea name="observations" id="observations" rows="3" placeholder="Ex: Sem cebola, molho extra..."></textarea>
                </div>

                <h3>Itens Adicionados:</h3>
                <ul id="order-items-list" class="order-items-list">
                    <li id="no-items-message">Nenhum item adicionado ainda.</li>
                </ul>

                <div class="order-total">
                    Total: R$ <span id="order-total-amount">0,00</span>
                </div>

                <button type="submit" class="btn btn-info" style="width: 100%; margin-top: 20px;">Finalizar Pedido</button>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; {{ date('Y') }} Dom Santê - Todos os direitos reservados.</p>
    </footer>

    <!-- Script JavaScript para a nova lógica de impressão -->
    <script>
        const selectedProducts = {};

        document.addEventListener('DOMContentLoaded', function() {
            const productItems = document.querySelectorAll('.product-item');
            const orderItemsList = document.getElementById('order-items-list');
            const orderTotalAmount = document.getElementById('order-total-amount');
            const orderItemsInput = document.getElementById('order_items_input');
            const orderForm = document.getElementById('orderForm');
            const tableSelect = document.getElementById('table_id');
            const observationsInput = document.getElementById('observations');

            const urlParams = new URLSearchParams(window.location.search);
            const initialTableId = urlParams.get('table_id');
            if (initialTableId) {
                tableSelect.value = initialTableId;
            }

            productItems.forEach(item => {
                item.addEventListener('click', function() {
                    const productId = this.dataset.productId;
                    const productName = this.dataset.productName;
                    const productPrice = parseFloat(this.dataset.productPrice);

                    if (selectedProducts[productId]) {
                        selectedProducts[productId].quantity++;
                    } else {
                        selectedProducts[productId] = {
                            name: productName,
                            price: productPrice,
                            quantity: 1
                        };
                    }
                    updateOrderSummary();
                });
            });

            function updateOrderSummary() {
                orderItemsList.innerHTML = '';
                let total = 0;

                if (Object.keys(selectedProducts).length === 0) {
                    orderItemsList.innerHTML = '<li id="no-items-message">Nenhum item adicionado ainda.</li>';
                } else {
                    for (const productId in selectedProducts) {
                        const item = selectedProducts[productId];
                        const itemTotal = item.quantity * item.price;
                        total += itemTotal;

                        const listItem = document.createElement('li');
                        listItem.classList.add('order-item');
                        listItem.innerHTML = `
                            <span class="order-item-name">${item.name} (R$ ${item.price.toFixed(2).replace('.', ',')})</span>
                            <div class="order-item-quantity-control">
                                <button type="button" data-action="decrement" data-product-id="${productId}">-</button>
                                <span>${item.quantity}</span>
                                <button type="button" data-action="increment" data-product-id="${productId}">+</button>
                            </div>
                        `;
                        orderItemsList.appendChild(listItem);
                    }
                }
                orderTotalAmount.textContent = total.toFixed(2).replace('.', ',');
                orderItemsInput.value = JSON.stringify(selectedProducts);
            }

            orderItemsList.addEventListener('click', function(event) {
                const target = event.target;
                if (target.tagName === 'BUTTON') {
                    const action = target.dataset.action;
                    const productId = target.dataset.productId;

                    if (selectedProducts[productId]) {
                        if (action === 'increment') {
                            selectedProducts[productId].quantity++;
                        } else if (action === 'decrement') {
                            selectedProducts[productId].quantity--;
                            if (selectedProducts[productId].quantity <= 0) {
                                delete selectedProducts[productId];
                            }
                        }
                        updateOrderSummary();
                    }
                }
            });

            // Lógica CORRIGIDA para enviar os dados ao Python e depois submeter o formulário
            orderForm.addEventListener('submit', async function(event) {
                event.preventDefault(); // Impede o envio padrão do formulário

                const submitButton = this.querySelector('button[type="submit"]');
                submitButton.disabled = true;
                submitButton.textContent = 'Processando...';

                const tableNumber = tableSelect.options[tableSelect.selectedIndex].text;
                const observations = observationsInput.value;
                const totalAmount = orderTotalAmount.textContent;

                const orderData = {
                    table_number: tableNumber,
                    observations: observations,
                    items: selectedProducts,
                    total: totalAmount
                };

                // Envia os dados para o backend Python (certifique-se de que ele está rodando)
                try {
                    const response = await fetch('http://192.168.0.143:5000/print-order', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(orderData),
                    });

                    if (response.ok) {
                        const result = await response.json();
                        alert('Pedido enviado para impressão com sucesso! Agora será salvo.');
                        
                        // Se o Python retornou sucesso, submete o formulário original para o Laravel
                        orderForm.submit();

                    } else {
                        const error = await response.json();
                        console.error('Erro ao solicitar a impressão:', error.error);
                        alert(`Erro ao enviar pedido para impressão: ${error.error}`);
                    }
                } catch (error) {
                    console.error('Erro de conexão:', error);
                    alert('Erro de conexão com o servidor de impressão. Verifique se o backend Python está rodando.');
                } finally {
                    submitButton.disabled = false;
                    submitButton.textContent = 'Finalizar Pedido';
                }
            });

            updateOrderSummary();
        });
    </script>
</body>
</html>
