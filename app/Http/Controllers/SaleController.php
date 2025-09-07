<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\Auth;
use App\Models\Client;
use App\Models\Product;
use App\Models\Installment;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */

 public function index(Request $request)
    {

        $clients = Client::orderBy('name')->get();

        $query = Sale::with(['client', 'user'])
                    ->where('user_id', Auth::id())
                    ->latest();


        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $sales = $query->get();

        return view('sales.index', compact('sales', 'clients'));
    }

    /**
     * Show the form for creating a new resource.
     */
public function create()
{
    $clients = Client::orderBy('name')->get();
    $products = Product::orderBy('name')->get();

    return view('sales.create', compact('clients', 'products'));
}

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{

    $request->validate([
        'client_id' => 'nullable|exists:clients,id',
        'payment_method' => 'required|string',
        'total_amount' => 'required|numeric|min:0',
        'items' => 'required|array',
        'items.*.product_id' => 'required|exists:products,id',
        'items.*.quantity' => 'required|integer|min:1',
        'items.*.price' => 'required|numeric|min:0',
    ]);

    DB::beginTransaction();

    try {

        $sale = Sale::create([
            'user_id' => Auth::id(), 
            'client_id' => $request->client_id,
            'payment_method' => $request->payment_method,
            'total_amount' => $request->total_amount,
        ]);

        // 4. Salvar os Itens da Venda
        foreach ($request->items as $itemData) {
            SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $itemData['product_id'],
                'quantity' => $itemData['quantity'],
                'price' => $itemData['price'],
            ]);
        }

        // 5. Salvar as Parcelas, se a forma de pagamento for "Parcelado"
        if ($request->payment_method === 'parcelado' && $request->has('installments')) {
            foreach ($request->installments as $installmentData) {
                Installment::create([
                    'sale_id' => $sale->id,
                    'amount' => $installmentData['amount'],
                    'due_date' => $installmentData['due_date'],
                    'status' => 'pending',
                ]);
            }
        }


        DB::commit();


        return redirect()->route('sales.index')
                         ->with('status', 'Venda criada com sucesso!');

    } catch (\Exception $e) {

        DB::rollBack();



        return redirect()->back()
                         ->withInput()
                         ->withErrors('Erro ao criar a venda. Tente novamente.');
    }
}
    /**
     * Display the specified resource.
     */
   public function show(Sale $sale)
{

    if ($sale->user_id !== Auth::id()) {
        abort(403);
    }


    $sale->load('client', 'user', 'items.product', 'installments');

    return view('sales.show', compact('sale'));
}

public function edit(Sale $sale)
{

    if ($sale->user_id !== Auth::id()) {
        abort(403);
    }

    $clients = Client::orderBy('name')->get();
    $products = Product::orderBy('name')->get();

    $sale->load('items.product', 'installments');

    return view('sales.edit', compact('sale', 'clients', 'products'));
}

public function update(Request $request, Sale $sale)
{

    if ($sale->user_id !== Auth::id()) {
        abort(403);
    }

    $request->validate([
        'client_id' => 'nullable|exists:clients,id',
        'payment_method' => 'required|string',
        'total_amount' => 'required|numeric|min:0',
        'items' => 'required|array',
        'items.*.product_id' => 'required|exists:products,id',
        'items.*.quantity' => 'required|integer|min:1',
        'items.*.price' => 'required|numeric|min:0',
    ]);

    DB::beginTransaction();
    try {

        $sale->update([
            'client_id' => $request->client_id,
            'payment_method' => $request->payment_method,
            'total_amount' => $request->total_amount,
        ]);

        $sale->items()->delete();
        $sale->installments()->delete();


        foreach ($request->items as $itemData) {
            $sale->items()->create([
                'product_id' => $itemData['product_id'],
                'quantity' => $itemData['quantity'],
                'price' => $itemData['price'],
            ]);
        }

        if ($request->payment_method === 'parcelado' && $request->has('installments')) {
            foreach ($request->installments as $installmentData) {
                $sale->installments()->create([
                    'amount' => $installmentData['amount'],
                    'due_date' => $installmentData['due_date'],
                    'status' => 'pending',
                ]);
            }
        }

        DB::commit();

        return redirect()->route('sales.index')
                         ->with('status', 'Venda atualizada com sucesso!');

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->withInput()->withErrors('Erro ao atualizar a venda.');
    }
}

public function destroy(Sale $sale)
{

    if ($sale->user_id !== Auth::id()) {
        abort(403);
    }

    $sale->delete(); 

    return redirect()->route('sales.index')
                     ->with('status', 'Venda excluída com sucesso!');
}
public function generatePdf(Sale $sale)
{
    if ($sale->user_id !== Auth::id()) {
        abort(403);
    }

    $sale->load('client', 'user', 'items.product', 'installments');

    $pdf = Pdf::loadView('pdf.sale_summary', compact('sale'));

    return $pdf->download('resumo_venda_' . $sale->id . '.pdf');
}
}
