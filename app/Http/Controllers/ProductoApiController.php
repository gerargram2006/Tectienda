<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoApiController extends Controller
{
    public function index()
    {
        return Producto::all();
    }

    public function show(string $id)
    {
        return Producto::findOrFail($id);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required',
            'precio' => 'required|numeric',
            'stock' => 'required|integer',
            'categoria_id' => 'required',
        ]);

        $producto = Producto::create($datos);

        return response()->json($producto, 201);
    }
}
