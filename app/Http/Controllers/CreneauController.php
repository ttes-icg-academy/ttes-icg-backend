<?php

namespace App\Http\Controllers;

use App\Models\Creneau;
use Illuminate\Http\Request;

class CreneauController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $creneaux = Creneau::all();
        return response()->json($creneaux);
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
            'reservation_id' => 'required|exists:reservations,id',
            'jour' => 'required|date',
            'tranche_horaire' => 'required|string',
        ]);

        $creneau = Creneau::create($request->all());

        return response()->json($creneau, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Creneau $creneau)
    {
        return response()->json($creneau);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Creneau $creneau)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Creneau $creneau)
    {
        $request->validate([
            'reservation_id' => 'sometimes|required|exists:reservations,id',
            'jour' => 'sometimes|required|date',
            'tranche_horaire' => 'sometimes|required|string',
        ]);

        $creneau->update($request->all());

        return response()->json($creneau);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Creneau $creneau)
    {
        $creneau->delete();

        return response()->json(null, 204);
    }
}
