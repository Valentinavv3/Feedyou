<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Interaccion;
use Illuminate\Http\Request;

class InteraccionController extends Controller
{
    /**
     * Registrar o eliminar interacciones (me_gusta, favorito, compartir)
     */
    public function toggle(Request $request)
    {
        $request->validate([
            'id_publicacion' => 'required|exists:publicaciones,id_publicacion',
            'tipo_interaccion' => 'required|in:me_gusta,favorito,compartir',
        ]);

        $interaccion = Interaccion::where('correo', $request->user()->correo)
            ->where('id_publicacion', $request->id_publicacion)
            ->where('tipo_interaccion', $request->tipo_interaccion)
            ->first();

        if ($interaccion) {
            $interaccion->delete();
            return response()->json([
                'message' => 'Interacción eliminada',
                'status' => false,
            ], 200);
        } else {
            $nuevaInteraccion = Interaccion::create([
                'correo' => $request->user()->correo,
                'id_publicacion' => $request->id_publicacion,
                'tipo_interaccion' => $request->tipo_interaccion,
            ]);

            return response()->json([
                'message' => 'Interacción registrada',
                'status' => true,
                'interaccion' => $nuevaInteraccion,
            ], 201);
        }
    }

    /**
     * Registrar comentarios en publicaciones
     */
    public function comentar(Request $request)
    {
        $request->validate([
            'id_publicacion' => 'required|exists:publicaciones,id_publicacion',
            'comentario' => 'required|string|max:1000',
        ]);

        $comentario = Interaccion::create([
            'correo' => $request->user()->correo,
            'id_publicacion' => $request->id_publicacion,
            'tipo_interaccion' => 'comentario',
            'comentario' => strip_tags($request->comentario), // sanitización básica
        ]);

        return response()->json([
            'message' => 'Comentario registrado',
            'interaccion' => $comentario->load('usuario'),
        ], 201);
    }

    /**
     * Obtener todos los comentarios de una publicación
     */
    public function comentarios($id_publicacion)
    {
        $comentarios = Interaccion::where('id_publicacion', $id_publicacion)
            ->where('tipo_interaccion', 'comentario')
            ->with('usuario')
            ->orderBy('fecha_interaccion', 'desc')
            ->get();

        return response()->json([
            'comentarios' => $comentarios,
        ], 200);
    }
}
