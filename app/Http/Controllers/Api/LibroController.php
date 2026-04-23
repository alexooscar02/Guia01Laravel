<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function index() { 
        return response()->json(Libro::with('categoria')->get(), 200); 
    }

    public function store(Request $request) {
        $libro = Libro::create($request->all());
        return response()->json($libro, 201);
    }

    public function show($id) { 
        return response()->json(Libro::with('categoria')->findOrFail($id), 200); 
    }

    public function update(Request $request, $id) {
        $libro = Libro::findOrFail($id);
        $libro->update($request->all());
        return response()->json($libro, 200);
    }

    public function destroy($id) {
        Libro::destroy($id);
        return response()->json(['message' => 'Libro eliminado con éxito'], 200);
    }
}