<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Producto;
use App\Http\Resources\ProductoResource;

class ProductoApiController extends Controller
{
   
    public function index()
    {
        return ProductoResource::collection(Producto::paginate(10));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',
        ]);

        $producto = Producto::create($request->all());

        return (new ProductoResource($producto))
                ->response()
                ->setStatusCode(201);
    }

    public function show(Producto $producto)
    {
        return new ProductoResource($producto);
    }

    public function update(Request $request, Producto $producto)
    {
        $producto->update($request->all());
        return new ProductoResource($producto);
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();
        return response()->json([
            'message' => 'Producto eliminado correctamente.'
        ], 200);
    }
}
