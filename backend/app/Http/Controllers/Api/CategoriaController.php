<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::with('subcategorias')->get();

        return response()->json(['categorias' => $categorias], 200);
    }

    public function show($id)
    {
        $categoria = Categoria::with('subcategorias')->findOrFail($id);

        return response()->json(['categoria' => $categoria], 200);
    }
}
