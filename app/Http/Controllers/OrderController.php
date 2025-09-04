<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Table;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http; // Importar o Facade HTTP

class OrderController extends Controller
{
    /**
     * Exibe uma lista de pedidos.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Carrega pedidos com as mesas e itens (com seus produtos) para exibição.
        $orders = Order::with(['table', 'orderItems.product'])->orderByDesc('created_at')->get();
        return view('orders.index', compact('orders'));
    }

    /**
     * Mostra o formulário para criar um novo pedido.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Busca todas as mesas e produtos para preencher o formulário de criação.
        $tables = Table::all();
        $products = Product::all();

        return view('orders.create', compact('tables', 'products'));
    }

    /**
     * Armazena um novo pedido no banco de dados.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        Log::info('Início do OrderController@store. Dados da requisição: ' . json_encode($request->all()));

        try {
            // 1. Validação dos dados de entrada.
            $validatedData = $request->validate([
                'table_id' => 'required|exists:tables,id',
                'items' => 'required|json', // Espera uma string JSON com os detalhes dos itens
                'observations' => 'nullable|string|max:500',
            ]);

            Log::info('Dados validados com sucesso.');

            // Decodifica a string JSON dos itens para um array PHP associativo.
            $selectedItems = json_decode($validatedData['items'], true);

            // Verifica se houve algum erro durante a decodificação do JSON.
            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('Erro JSON ao decodificar itens: ' . json_last_error_msg() . ' - Dados recebidos: ' . $validatedData['items']);
                return redirect()->back()->withInput()->with('error', 'Erro interno na leitura dos produtos. Tente novamente.');
            }

            Log::info('Itens decodificados: ' . json_encode($selectedItems));

            // Verifica se o array de itens selecionados está vazio.
            if (empty($selectedItems)) {
                Log::warning('Tentativa de criar pedido sem itens.');
                return redirect()->back()->with('error', 'O pedido deve conter pelo menos um item.');
            }

            // Inicia uma transação de banco de dados.
            DB::beginTransaction();
            Log::info('Transação de BD iniciada.');

            // 2. Criação do Registro do Pedido Principal (Order).
            $order = new Order();
            $order->table_id = $validatedData['table_id'];
            $order->observations = $validatedData['observations'];
            $order->status = 'Pendente'; // Define o status inicial do pedido como "Pendente"
            $order->total_amount = 0;   // Inicializa o valor total, que será calculado após adicionar os itens
            $order->save();             // Salva o pedido no banco de dados para obter o 'id'

            Log::info('Pedido principal criado com ID: ' . $order->id);

            $totalAmount = 0; // Variável para acumular o valor total do pedido
            $orderItemsData = []; // Array para armazenar dados dos itens para o JSON de impressão

            // 3. Adição dos Itens do Pedido (OrderItem) e Baixa de Estoque.
            foreach ($selectedItems as $productId => $itemData) {
                $product = Product::find($productId);

                if (!$product) {
                    Log::warning("Produto com ID {$productId} não encontrado ao criar item para o pedido #{$order->id}.");
                    continue;
                }

                if (!isset($itemData['quantity']) || !is_numeric($itemData['quantity']) || $itemData['quantity'] <= 0) {
                    Log::error("Quantidade inválida ou ausente para o produto ID {$productId} no pedido #{$order->id}. Dados do item: " . json_encode($itemData));
                    continue;
                }

                // Lógica de Estoque: Verificação
                if ($product->stock_quantity < $itemData['quantity']) {
                    DB::rollBack();
                    $productName = $product->name;
                    return redirect()->back()->withInput()->with('error', "Estoque insuficiente para o produto '{$productName}'. Disponível: {$product->stock_quantity}, Solicitado: {$itemData['quantity']}.");
                }

                Log::info("Processando item: Produto ID {$productId}, Nome: {$product->name}, Quantidade: {$itemData['quantity']}");

                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $productId;
                $orderItem->quantity = $itemData['quantity'];
                $orderItem->price = $product->price;
                $orderItem->subtotal = $product->price * $itemData['quantity'];
                $orderItem->save();

                Log::info("OrderItem salvo. Subtotal: {$orderItem->subtotal}, Item ID: {$orderItem->id}");

                $totalAmount += $orderItem->subtotal;
                Log::info("Total acumulado até agora: {$totalAmount}");

                // Adiciona os dados do item para o array de impressão
                $orderItemsData[] = [
                    'product_name' => $product->name,
                    'quantity' => $orderItem->quantity,
                    'price' => $orderItem->price,
                    'subtotal' => $orderItem->subtotal,
                ];

                // Lógica de Estoque: Baixa
                $product->stock_quantity -= $itemData['quantity'];
                $product->save();
                Log::info("Estoque do produto '{$product->name}' (ID: {$product->id}) atualizado para: {$product->stock_quantity}");
            }

            // 4. Atualiza o Total do Pedido Principal.
            $order->total_amount = $totalAmount;
            Log::info("Total final do pedido antes de salvar (Pedido ID {$order->id}): {$order->total_amount}");
            $order->save();

            // 5. Atualizar Status da Mesa.
            $table = Table::find($validatedData['table_id']);
            if ($table) {
                $table->status = 'Ocupada';
                $table->save();
                Log::info("Status da mesa {$table->id} atualizado para 'Ocupada'.");
            }

            // Confirma a transação.
            DB::commit();
            Log::info('Transação de BD confirmada. Pedido salvo com sucesso!');

            // --- NOVO: Enviar Requisição JSON para o Servidor Python de Impressão ---
            try {
                $printData = [
                    'order_id' => $order->id,
                    'table_number' => $table->table_number ?? 'N/A',
                    'created_at' => $order->created_at->format('d/m/Y H:i'),
                    'observations' => $order->observations,
                    'total_amount' => $order->total_amount,
                    'items' => $orderItemsData,
                ];

                // Endereço do servidor Python (assumindo que roda na mesma máquina na porta 5000)
                $printerServerUrl = 'http://127.0.0.1:5000/print-order';

                $response = Http::timeout(5)->post($printerServerUrl, $printData); // Timeout de 5 segundos

                if ($response->successful()) {
                    Log::info('Requisição de impressão enviada com sucesso para o servidor Python.');
                    // Opcional: Você pode adicionar uma mensagem de sucesso específica para a impressão
                } else {
                    Log::error('Erro ao enviar requisição de impressão para o servidor Python: ' . $response->status() . ' - ' . $response->body());
                    // Opcional: Adicionar uma mensagem de erro para o usuário sobre a impressão
                }
            } catch (\Illuminate\Http\Client\ConnectionException $e) {
                Log::error('Não foi possível conectar ao servidor Python de impressão: ' . $e->getMessage());
                // Opcional: Adicionar uma mensagem de erro para o usuário sobre a falha de conexão da impressora
            } catch (\Exception $e) {
                Log::error('Erro inesperado ao tentar imprimir pedido via Python: ' . $e->getMessage());
            }
            // --- FIM NOVO ---

            return redirect()->route('tables.index')->with('success', 'Pedido criado e enviado para impressão!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            Log::error('Erro de validação ao criar pedido: ' . $e->getMessage() . ' - Erros: ' . json_encode($e->errors()));
            return redirect()->back()->withErrors($e->errors())->withInput()->with('error', 'Erro de validação ao criar pedido.');
        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            Log::error('Erro geral ao criar pedido: ' . $e->getMessage() . ' na linha ' . $e->getLine() . ' do arquivo ' . $e->getFile());
            return redirect()->back()->withInput()->with('error', 'Erro ao criar pedido. Tente novamente. Detalhes: ' . $e->getMessage());
        }
    }

    /**
     * Exibe os detalhes de um pedido específico.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\View\View
     */
    public function show(Order $order)
    {
        $order->load(['table', 'orderItems.product']);
        return view('orders.show', compact('order'));
    }

    /**
     * Mostra o formulário para editar um pedido existente.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\View\View
     */
    public function edit(Order $order)
    {
        return view('orders.edit', compact('order'));
    }

    /**
     * Atualiza um pedido existente no banco de dados.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Order $order)
    {
        // Esta é a parte que você precisaria implementar se quiser editar pedidos
        // e, ao editar, recalcular o total. No momento, está um placeholder.
        // Se você tiver uma rota ou funcionalidade para adicionar/remover itens de um pedido
        // existente, a lógica de recalculate total_amount seria semelhante à do `store`.
        return redirect()->route('orders.index')->with('success', 'Pedido atualizado com sucesso!');
    }

    /**
     * Remove um pedido do banco de dados.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Order $order)
    {
        DB::beginTransaction();
        try {
            // Antes de deletar o pedido, vamos devolver o estoque.
            foreach ($order->orderItems as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->stock_quantity += $item->quantity;
                    $product->save();
                    Log::info("Estoque do produto '{$product->name}' (ID: {$product->id}) restaurado em: {$item->quantity}. Novo estoque: {$product->stock_quantity}");
                }
            }

            $order->orderItems()->delete(); // Deleta os itens associados
            $order->delete(); // Deleta o pedido

            // Verifica se a mesa tem outros pedidos ativos para mudar o status
            $table = $order->table;
            if ($table && $table->orders()->whereNotIn('status', ['Pago', 'Cancelado'])->count() === 0) {
                $table->status = 'Livre';
                $table->save();
                Log::info("Status da mesa {$table->id} atualizado para 'Livre' após exclusão do pedido.");
            }

            DB::commit();
            return redirect()->route('tables.index')->with('success', 'Pedido e seus itens excluídos com sucesso!');

        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            Log::error('Erro ao excluir pedido: ' . $e->getMessage() . ' na linha ' . $e->getLine() . ' do arquivo ' . $e->getFile());
            return redirect()->back()->with('error', 'Erro ao excluir pedido. Tente novamente.');
        }
    }

    // O método printReceipt foi removido, pois a impressão agora é via Python
    // public function printReceipt(Order $order)
    // {
    //     $order->load(['orderItems.product', 'table']);
    //     return view('orders.receipt', compact('order'));
    // }
}
