<?php

namespace App\Http\Controllers;

use App\Models\Pack;
use Illuminate\Http\Request;

class PackController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $packs = Pack::all();
        return response()->json($packs);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'nb_places' => 'required|integer|min:1',
            'prix_total_indicatif' => 'required|numeric|min:0',
        ]);

        $pack = Pack::create($request->all());

        return response()->json($pack, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Pack $pack)
    {
        return response()->json($pack);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pack $pack)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pack $pack)
    {
        $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'nb_places' => 'sometimes|required|integer|min:1',
            'prix_total_indicatif' => 'sometimes|required|numeric|min:0',
        ]);

        $pack->update($request->all());

        return response()->json($pack);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pack $pack)
    {
        $pack->delete();

        return response()->json(null, 204);
    }
}
