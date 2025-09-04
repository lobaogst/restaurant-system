<?php

namespace App\Http\Controllers;

use App\Models\Product; // Importe o modelo Product
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Exibe uma lista de todos os produtos.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $products = Product::orderBy('name')->get();
        return view('products.index', compact('products'));
    }

    /**
     * Exibe o formulário para criar um novo produto.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Armazena um novo produto no banco de dados.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validação dos dados do formulário
        $request->validate([
            'name' => 'required|string|max:255|unique:products',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0', // Usando 'stock_quantity'
            'category' => 'required|string|max:255',
            'is_available' => 'required|boolean',
        ]);

        Product::create($request->all()); // Cria o produto usando os dados da requisição

        return redirect()->route('products.index')
                         ->with('success', 'Produto cadastrado com sucesso!');
    }

    /**
     * Exibe o formulário para editar um produto existente.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\View\View
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Atualiza um produto existente no banco de dados.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:products,name,' . $product->id,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0', // Usando 'stock_quantity'
            'category' => 'required|string|max:255',
            'is_available' => 'required|boolean',
        ]);

        $product->update($request->all()); // Atualiza o produto

        return redirect()->route('products.index')
                         ->with('success', 'Produto atualizado com sucesso!');
    }

    /**
     * Remove um produto do banco de dados.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')
                         ->with('success', 'Produto excluído com sucesso!');
    }
}
