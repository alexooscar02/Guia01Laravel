<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Prestamo;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    public function index() { 
        return response()->json(Prestamo::all(), 200); 
    }

    public function store(Request $request) {
        $prestamo = Prestamo::create($request->all());
        return response()->json($prestamo, 201);
    }

    public function show($id) { 
        return response()->json(Prestamo::findOrFail($id), 200); 
    }

    public function update(Request $request, $id) {
        $prestamo = Prestamo::findOrFail($id);
        $prestamo->update($request->all());
        return response()->json($prestamo, 200);
    }

    public function destroy($id) {
        Prestamo::destroy($id);
        return response()->json(['message' => 'Préstamo eliminado con éxito'], 200);
    }
}