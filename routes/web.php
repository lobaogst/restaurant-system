<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockController; // Importe o novo StockController
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Rota raiz: Redireciona para o dashboard se logado, ou para a página de boas-vindas/login
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});


// Grupo de rotas que exigem autenticação (usuário logado)
Route::middleware('auth')->group(function () {

    // Rota do Dashboard (página inicial após o login)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Rotas do Perfil de Usuário (geradas pelo Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Suas Rotas de Aplicação (Mesas, Produtos, Pedidos, Relatórios)

    // Rotas para Mesas
    Route::resource('tables', TableController::class);
    Route::post('tables/{table}/close-account', [TableController::class, 'closeAccount'])->name('tables.close_account');

    // Rotas para Produtos (gerenciamento CRUD completo de produtos)
    Route::resource('products', ProductController::class);

    // Rotas para Pedidos
    Route::resource('orders', OrderController::class);

    // Rotas para Relatórios (vendas e estoque)
    Route::get('reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    // A rota de relatório de estoque ainda pode existir, mas agora apontará para a view que lista os produtos
    // Note que se você quer gerenciar o estoque, a rota abaixo será mais para visualização.
    // A gestão de estoque (atualização) será feita via StockController.
    Route::get('reports/stock', [ReportController::class, 'stock'])->name('reports.stock');

    // NOVAS ROTAS PARA O STOCKCONTROLLER
    // Usamos Route::resource com 'only' para incluir apenas os métodos index e update
    Route::resource('stock', StockController::class)->only(['index', 'update']);

});

// Inclui as rotas de autenticação do Laravel Breeze
require __DIR__.'/auth.php';

