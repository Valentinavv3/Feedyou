<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PreferenciaTest;
use Illuminate\Http\Request;

class PreferenciaController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'preferencias' => 'required|array|min:3',
            'preferencias.*.id_categoria' => 'required|exists:categorias,id_categoria',
            'preferencias.*.id_subcategoria' => 'required|exists:subcategorias,id_subcategoria',
        ]);

        $correo = $request->user()->correo;

        PreferenciaTest::where('correo', $correo)->delete();

        $preferencias = collect($request->preferencias)->map(function ($pref) use ($correo) {
            return PreferenciaTest::create([
                'correo' => $correo,
                'id_categoria' => $pref['id_categoria'],
                'id_subcategoria' => $pref['id_subcategoria'],
            ]);
        });

        return response()->json([
            'message' => 'Preferencias guardadas exitosamente',
            'preferencias' => $preferencias,
        ], 201);
    }

    public function index(Request $request)
    {
        $preferencias = PreferenciaTest::where('correo', $request->user()->correo)
            ->with(['categoria', 'subcategoria'])
            ->get();

        return response()->json(['preferencias' => $preferencias], 200);
    }
}
