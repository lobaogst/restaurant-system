<?php

namespace App\Http\Controllers;

use App\Models\Table;
use App\Models\Order; // Certifique-se de importar o modelo Order
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Para transações de banco de dados
use Exception; // Importe a classe Exception para capturar erros

class TableController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Carrega todas as mesas, ordenadas pelo número da mesa
        // Corrigido: 'items.product' para 'orderItems.product' para corresponder ao modelo Order
        $tables = Table::with(['orders' => function($query) {
            $query->whereNotIn('status', ['Pago', 'Cancelado'])->with('orderItems.product'); // <-- CORRIGIDO AQUI!
        }])->orderBy('table_number')->get();

        return view('tables.index', compact('tables'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tables.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'table_number' => 'required|integer|min:1|unique:tables,table_number',
            'capacity' => 'required|integer|min:1',
        ]);

        Table::create($request->all());

        return redirect()->route('tables.index')
                         ->with('success', 'Mesa criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Table $table)
    {
        // Carrega os pedidos ativos da mesa (aqueles que não estão com status 'Pago' ou 'Cancelado')
        // e os itens de cada pedido com seus respectivos produtos.
        // Corrigido: 'items.product' para 'orderItems.product' para corresponder ao modelo Order
        $table->load(['orders' => function($query) {
            $query->whereNotIn('status', ['Pago', 'Cancelado'])->with('orderItems.product'); // <-- CORRIGIDO AQUI!
        }]);

        $totalAmount = 0;

        foreach ($table->orders as $order) {
            // Soma o total de cada pedido ativo.
            $totalAmount += $order->total_amount;
        }

        return view('tables.show', compact('table', 'totalAmount'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Table $table)
    {
        return view('tables.edit', compact('table'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Table $table)
    {
        $request->validate([
            'table_number' => 'required|integer|min:1|unique:tables,table_number,' . $table->id,
            'capacity' => 'required|integer|min:1',
        ]);

        $table->update($request->all());

        return redirect()->route('tables.index')
                         ->with('success', 'Mesa atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Table $table)
    {
        $activeOrdersCount = $table->orders()->whereNotIn('status', ['Pago', 'Cancelado'])->count();

        if ($activeOrdersCount > 0) {
            return redirect()->back()->with('error', 'Não é possível excluir a mesa porque há pedidos ativos associados a ela. Feche a conta ou cancele os pedidos primeiro.');
        }

        $table->delete();

        return redirect()->route('tables.index')
                         ->with('success', 'Mesa excluída com sucesso!');
    }

    /**
     * Marks all active orders for a specific table as 'Pago' (Paid).
     */
    public function closeAccount(Table $table)
    {
        DB::beginTransaction();

        try {
            $activeOrders = $table->orders()->whereNotIn('status', ['Pago', 'Cancelado'])->get();

            foreach ($activeOrders as $order) {
                $order->update(['status' => 'Pago']);
            }

            DB::commit();

            return redirect()->route('tables.show', $table->id)
                             ->with('success', 'Conta da mesa ' . $table->table_number . ' fechada com sucesso! Todos os pedidos ativos foram marcados como pagos.');

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao fechar a conta da mesa: ' . $e->getMessage());
        }
    }
}