<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;


use App\Models\Client;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Client::query();

        if ($request->search) {
            $query->where('nom', 'like', '%'.$request->search.'%')
                ->orWhere('telephone', 'like', '%'.$request->search.'%');
        }

        if ($request->statut) {
            $query->where('statut', $request->statut);
        }

        $clients = $query->paginate(5);

        return view('client.index', compact('clients'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('client.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClientRequest $request)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'telephone' => 'required',
            'email' => 'required|email',
            'localisation' => 'required'
        ]);

        // Enregistrement plus tard avec base de données
        Client::create($request->all());
        return back()->with('success', 'Client enregistré avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
    $client = Client::findOrFail($id);
    return view('client.edit', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClientRequest $request,$id)
    {
        $client = Client::findOrFail($id);

        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'telephone' => 'required',
            'email' => 'required|email',
            'localisation' => 'required'
        ]);

    $client->update($request->all());

    return redirect()->route('client.index')->with('success', 'Client modifié avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        //
    }
}
