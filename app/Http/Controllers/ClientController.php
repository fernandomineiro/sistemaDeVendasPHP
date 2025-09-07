<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::orderBy('name')->get();
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:clients,email',
            'phone' => 'nullable|string|max:20',
        ]);

        Client::create($request->all());

        return redirect()->route('clients.index')
                         ->with('status', 'Cliente cadastrado com sucesso!');
    }

    public function show(Client $client)
    {

        return redirect()->route('clients.index');
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:clients,email,' . $client->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $client->update($request->all());

        return redirect()->route('clients.index')
                         ->with('status', 'Cliente atualizado com sucesso!');
    }

    public function destroy(Client $client)
    {

        if ($client->sales()->count() > 0) {
            return redirect()->route('clients.index')
                             ->withErrors('Não é possível excluir o cliente pois ele possui vendas vinculadas.');
        }

        $client->delete();

        return redirect()->route('clients.index')
                         ->with('status', 'Cliente excluído com sucesso!');
    }
}