<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Exibe o relatório de vendas, com opções de filtro por data e dados para gráficos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function sales(Request $request)
    {
        // 1. Consulta principal de pedidos filtrados por status e data
        $query = Order::with(['table', 'orderItems.product'])
                      ->where('status', 'Pago');

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        if ($startDate) {
            $query->where('created_at', '>=', Carbon::parse($startDate)->startOfDay());
        }

        if ($endDate) {
            $query->where('created_at', '<=', Carbon::parse($endDate)->endOfDay());
        }

        $orders = $query->orderByDesc('created_at')->get();

        // 2. Cálculo do total de vendas
        $totalSales = $orders->sum('total_amount');

        // 3. Lógica para coletar dados para os gráficos
        // Esta consulta busca os produtos vendidos, somando quantidades e subtotais,
        // aplicando os mesmos filtros de status e data dos pedidos.
        $topProductsData = DB::table('order_items')
            ->select(
                'products.name as product_name',
                DB::raw('SUM(order_items.quantity) as total_quantity_sold'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'Pago'); // Apenas pedidos pagos

        // Aplicar os mesmos filtros de data usados para os pedidos
        if ($startDate) {
            $topProductsData->where('orders.created_at', '>=', Carbon::parse($startDate)->startOfDay());
        }
        if ($endDate) {
            $topProductsData->where('orders.created_at', '<=', Carbon::parse($endDate)->endOfDay());
        }

        $topProductsData = $topProductsData
            ->groupBy('products.name')
            ->orderByDesc('total_quantity_sold')
            ->get();

        // 4. Preparar os arrays para os gráficos (nomes, quantidades e receita)
        // Convertendo os valores para float para garantir o tipo correto no JavaScript/Chart.js
        $productNames = $topProductsData->pluck('product_name')->toArray();
        $quantitiesSold = $topProductsData->pluck('total_quantity_sold')->map(fn($value) => (float)$value)->toArray();
        $revenueByProduct = $topProductsData->pluck('total_revenue')->map(fn($value) => (float)$value)->toArray();

        // 5. Retorna a view com todos os dados necessários
        return view('reports.sales', compact(
            'orders',
            'totalSales',
            'startDate',
            'endDate',
            'productNames',
            'quantitiesSold',
            'revenueByProduct'
        ));
    }
}