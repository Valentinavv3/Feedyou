<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Publicacion;
use App\Models\PreferenciaTest;
use Illuminate\Http\Request;

class PublicacionController extends Controller
{
    /**
     * Listar todas las publicaciones aprobadas
     */
    public function index(Request $request)
    {
        $publicaciones = Publicacion::with(['autor', 'categoria', 'subcategoria'])
            ->where('estado', 'aprobado')
            ->orderBy('fecha_publicacion', 'desc')
            ->paginate(20);

        $this->agregarInteraccionesUsuario($publicaciones, $request->user()->correo);

        return response()->json($publicaciones, 200);
    }

    /**
     * Feed basado en preferencias del usuario
     */
    public function feed(Request $request)
    {
        $preferencias = PreferenciaTest::where('correo', $request->user()->correo)->get();
        $subcategorias_ids = $preferencias->pluck('id_subcategoria')->toArray();

        $publicaciones = Publicacion::with(['autor', 'categoria', 'subcategoria'])
            ->where('estado', 'aprobado')
            ->whereIn('id_subcategoria', $subcategorias_ids)
            ->orderBy('fecha_publicacion', 'desc')
            ->paginate(20);

        $this->agregarInteraccionesUsuario($publicaciones, $request->user()->correo);

        return response()->json($publicaciones, 200);
    }

    /**
     * Crear una nueva publicación
     */
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'tipo' => 'required|in:video,imagen,articulo',
            'id_categoria' => 'required|exists:categorias,id_categoria',
            'id_subcategoria' => 'required|exists:subcategorias,id_subcategoria',
            'url_media' => 'nullable|string|max:500',
            'enlace_externo' => 'nullable|string|max:500',
        ]);

        $publicacion = Publicacion::create([
            'correo_autor' => $request->user()->correo,
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'tipo' => $request->tipo,
            'id_categoria' => $request->id_categoria,
            'id_subcategoria' => $request->id_subcategoria,
            'url_media' => $request->url_media,
            'enlace_externo' => $request->enlace_externo,
            'estado' => 'aprobado', // por ahora aprobamos automáticamente
        ]);

        return response()->json([
            'message' => 'Publicación creada exitosamente',
            'publicacion' => $publicacion->load(['autor', 'categoria', 'subcategoria']),
        ], 201);
    }

    /**
     * Mostrar detalle de una publicación
     */
    public function show($id)
    {
        $publicacion = Publicacion::with(['autor', 'categoria', 'subcategoria'])
            ->findOrFail($id);

        return response()->json([
            'publicacion' => $publicacion,
        ], 200);
    }

    /**
     * Listar publicaciones favoritas del usuario
     */
    public function favoritos(Request $request)
    {
        $publicaciones = Publicacion::with(['autor', 'categoria', 'subcategoria'])
            ->whereHas('favoritos', function ($query) use ($request) {
                $query->where('correo', $request->user()->correo);
            })
            ->orderBy('fecha_publicacion', 'desc')
            ->paginate(20);

        $this->agregarInteraccionesUsuario($publicaciones, $request->user()->correo, true);

        return response()->json($publicaciones, 200);
    }

    /**
     * Función privada para agregar interacciones de usuario a cada publicación
     */
    private function agregarInteraccionesUsuario($publicaciones, $correo, $favoritoDefault = false)
    {
        foreach ($publicaciones as $publicacion) {
            $publicacion->liked = $publicacion->interacciones()
                ->where('correo', $correo)
                ->where('tipo_interaccion', 'me_gusta')
                ->exists();

            $publicacion->favorito = $favoritoDefault || $publicacion->interacciones()
                ->where('correo', $correo)
                ->where('tipo_interaccion', 'favorito')
                ->exists();

            $publicacion->total_likes = $publicacion->likes()->count();
            $publicacion->total_comentarios = $publicacion->comentarios()->count();
            $publicacion->total_compartidos = $publicacion->interacciones()
                ->where('tipo_interaccion', 'compartir')
                ->count();
        }
    }
}
