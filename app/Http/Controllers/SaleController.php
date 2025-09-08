<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Client;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SaleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $sales = Sale::with('client')->paginate(10);
        return view('sales.index', compact('sales'));
    }

public function create(Request $request)
{
    $clients = Client::all();
    $products = Product::all();
    
    // Acessa os itens de venda na sessão, inicializando com um array vazio se não existir
    $saleItems = $request->session()->get('sale_items', []);

    return view('sales.create', compact('clients', 'products', 'saleItems'));
}

    public function store(Request $request)
    {
        $saleItems = $request->session()->get('sale_items', []);

        if (empty($saleItems)) {
            return redirect()->back()->with('error', 'A venda não pode ser salva sem itens.');
        }

        $request->validate([
            'total_amount' => 'required|numeric',
            'payment_method' => 'required|string',
            'client_id' => 'nullable|exists:clients,id',
        ]);

        $sale = Sale::create([
            'user_id' => auth()->id(),
            'client_id' => $request->input('client_id'),
            'total_amount' => $request->input('total_amount'),
            'payment_method' => $request->input('payment_method'),
        ]);

        foreach ($saleItems as $item) {
            $sale->saleItems()->create([
                'product_id' => $item['id'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
            ]);
        }

        $request->session()->forget('sale_items');

        return redirect()->route('sales.index')->with('success', 'Venda realizada com sucesso!');
    }

    public function addItem(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::find($request->input('product_id'));
        $quantity = $request->input('quantity');

        $saleItem = [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => $quantity,
        ];

        $request->session()->push('sale_items', $saleItem);

        return redirect()->route('sales.create')->with('success', 'Produto adicionado à venda!');
    }

    public function removeItem(Request $request, $index)
    {
        $saleItems = $request->session()->get('sale_items', []);
        
        if (isset($saleItems[$index])) {
            unset($saleItems[$index]);
            $request->session()->put('sale_items', $saleItems);
        }

        return redirect()->route('sales.create')->with('success', 'Produto removido da venda!');
    }
    
    public function show(Sale $sale)
    {
        $sale->load('client', 'user', 'saleItems.product');
        return view('sales.show', compact('sale'));
    }

    public function generatePdf(Sale $sale)
    {
        $sale->load('client', 'saleItems.product');
        $pdf = Pdf::loadView('sales.pdf', compact('sale'));
        return $pdf->download('venda-' . $sale->id . '.pdf');
    }
}