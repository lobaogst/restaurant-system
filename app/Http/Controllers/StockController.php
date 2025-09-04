<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class StockController extends Controller
{
    /**
     * Exibe a lista de produtos com seus estoques atuais.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $products = Product::orderBy('name')->get();
        return view('stock.index', compact('products'));
    }

    /**
     * Atualiza o estoque de um produto específico.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Product $product)
    {
        $validatedData = $request->validate([
            'stock_quantity' => 'required|integer|min:0', // Valida o campo stock_quantity
        ]);

        $product->stock_quantity = $validatedData['stock_quantity']; // Atualiza a propriedade stock_quantity
        $product->save();

        return redirect()->route('stock.index')->with('success', 'Estoque de ' . $product->name . ' atualizado com sucesso!');
    }
}
