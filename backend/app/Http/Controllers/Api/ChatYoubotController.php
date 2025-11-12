<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatYoubot;
use Illuminate\Http\Request;

class ChatYoubotController extends Controller
{
    /**
     * Enviar mensaje al chatbot
     */
    public function enviarMensaje(Request $request)
    {
        $request->validate([
            'pregunta' => 'required|string|max:500',
        ]);

        $pregunta = strip_tags($request->pregunta); // Sanitización básica
        $respuesta = $this->generarRespuesta($pregunta);

        $chat = ChatYoubot::create([
            'correo' => $request->user()->correo,
            'pregunta' => $pregunta,
            'respuesta' => $respuesta,
        ]);

        return response()->json([
            'pregunta' => $chat->pregunta,
            'respuesta' => $chat->respuesta,
        ], 201);
    }

    /**
     * Obtener historial de mensajes del usuario (máximo 50)
     */
    public function historial(Request $request)
    {
        $historial = ChatYoubot::where('correo', $request->user()->correo)
            ->orderBy('fecha', 'desc')
            ->limit(50)
            ->get();

        return response()->json([
            'historial' => $historial,
        ], 200);
    }

    /**
     * Generar respuesta simulada basada en palabras clave
     */
    private function generarRespuesta(string $pregunta): string
    {
        $pregunta_lower = strtolower($pregunta);

        if (strpos($pregunta_lower, 'hola') !== false || strpos($pregunta_lower, 'buenos') !== false) {
            return '¡Hola! 👋 Soy YouBot, tu asistente personal en FeedYou. ¿En qué puedo ayudarte hoy?';
        }

        if (strpos($pregunta_lower, 'recomendar') !== false || strpos($pregunta_lower, 'sugerir') !== false) {
            return 'Basándome en tus preferencias, te recomiendo explorar las publicaciones más recientes en las categorías que te interesan. ¿Hay algún tema específico que quieras descubrir?';
        }

        if (strpos($pregunta_lower, 'cómo') !== false) {
            return 'Para aprovechar al máximo FeedYou, te sugiero: 1) Completar tu test de preferencias, 2) Seguir usuarios con contenido interesante, 3) Interactuar con las publicaciones que te gusten. ¿Necesitas ayuda con algo específico?';
        }

        return 'Entiendo tu pregunta. FeedYou está diseñado para ofrecerte contenido personalizado basado en tus intereses. ¿Hay algo específico sobre la plataforma que quieras saber?';
    }
}
