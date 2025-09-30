<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::orderBy('full_name')->paginate(10);
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'full_name' => ['required','string','max:100'],
            'phone'     => ['nullable','string','max:25'],
            'email'     => ['nullable','email','max:100','unique:clients,email'],
            'address'   => ['nullable','string','max:255'],
        ]);

        $client = Client::create($data);

        return redirect()
            ->route('clients.show', $client)
            ->with('ok','Cliente creado');
    }

    public function show(Client $client)
    {
        $client->load('devices.brand');
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $r, Client $client)
    {
        $data = $r->validate([
            'full_name' => ['required','string','max:100'],
            'phone'     => ['nullable','string','max:25'],
            'email'     => ['nullable','email','max:100','unique:clients,email,'.$client->id],
            'address'   => ['nullable','string','max:255'],
        ]);

        $client->update($data);

        return redirect()
            ->route('clients.show', $client)
            ->with('ok','Cliente actualizado');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('clients.index')->with('ok','Cliente eliminado');
    }
}
