<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Client;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('name')->get();
        return view('products.index', compact('products'));
    }

public function create()
{
    $clients = Client::all();
    $products = Product::all(); // Certifique-se de que esta linha existe!
    return view('products.create', compact('clients', 'products'));
}

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')
                         ->with('status', 'Produto cadastrado com sucesso!');
    }

    public function show(Product $product)
    {
        return redirect()->route('products.index');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')
                         ->with('status', 'Produto atualizado com sucesso!');
    }

    public function destroy(Product $product)
    {

        if ($product->saleItems()->count() > 0) {
            return redirect()->route('products.index')
                             ->withErrors('Não é possível excluir o produto pois ele já foi vendido.');
        }

        $product->delete();

        return redirect()->route('products.index')
                         ->with('status', 'Produto excluído com sucesso!');
    }
  public function search(Request $request)
    {
        $query = $request->input('query');
        $products = Product::where('name', 'like', "%{$query}%")
                           ->orWhere('description', 'like', "%{$query}%")
                           ->limit(10)
                           ->get();

        return response()->json($products);
    }

}