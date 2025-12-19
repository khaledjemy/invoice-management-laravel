<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
    $perPage = 3;
        if(auth()->user()->role=='admin'){
        $clients = Client::orderBy('id', 'desc')->paginate($perPage);
    }else{
        $clients = Client::where('user_id', auth()->user()->id)-> orderBy('id', 'desc')->paginate($perPage);

    }

    if ($request->ajax()) {
        return view('clients_table', compact('clients'))->render();
    }

    return view('clients', compact('clients'));
    }
    public function show(Client $client)
    {

        $client = auth()->user()->clients()->findOrFail($client->id);
        return response()->json( $client);
    }
    public function update(Request $request, Client $client)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
        ]);

        $client->update([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return response()->json(['status' => true, 'client' => $client]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
        ]);

       $client = auth()->user()->clients()->create($request->only('name','email','phone'));

        return response()->json(['status' => true, 'client' => $client]);

    }

    public function destroy(Client $client){
    $client->delete();
    return response()->json(['status' => true]);
    }
}
