<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Production;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Production::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'classification' => 'required|string',
            'release_date' => 'required|date',
            'review' => 'required|string',
            'season' => 'nullable|integer'
        ]);

        $production = Production::create($validated);

        return response()->json([
            'message' => 'Producción creada con éxito',
            'data' => $production
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $production = Production::with('characters')->find($id);

        if (!$production) {
            return response()->json(['message' => 'No encontrada'], 404);
        }

        return $production;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
