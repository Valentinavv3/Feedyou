import { useState, useEffect, useRef } from 'react';
import { youbotAPI } from '../services/api';
import { Bot, Send, User, Loader } from 'lucide-react';

export default function YouBot() {
  const [mensajes, setMensajes] = useState([]);
  const [input, setInput] = useState('');
  const [loading, setLoading] = useState(false);
  const [loadingHistorial, setLoadingHistorial] = useState(true);
  const messagesEndRef = useRef(null);

  useEffect(() => {
    loadHistorial();
  }, []);

  useEffect(() => {
    scrollToBottom();
  }, [mensajes]);

  const scrollToBottom = () => {
    messagesEndRef.current?.scrollIntoView({ behavior: 'smooth' });
  };

  const loadHistorial = async () => {
    try {
      const response = await youbotAPI.getHistorial();
      const historial = response.data.data.map(item => [
        { tipo: 'usuario', texto: item.pregunta, fecha: item.fecha },
        { tipo: 'bot', texto: item.respuesta, fecha: item.fecha }
      ]).flat();
      setMensajes(historial);
    } catch (error) {
      console.error('Error al cargar historial:', error);
    } finally {
      setLoadingHistorial(false);
    }
  };

  const handleEnviar = async (e) => {
    e.preventDefault();
    
    if (!input.trim()) return;

    const pregunta = input.trim();
    setInput('');

    // Agregar mensaje del usuario
    const nuevoMensaje = {
      tipo: 'usuario',
      texto: pregunta,
      fecha: new Date().toISOString()
    };
    setMensajes([...mensajes, nuevoMensaje]);

    setLoading(true);

    try {
      const response = await youbotAPI.enviarMensaje(pregunta);
      
      // Agregar respuesta del bot
      const respuestaBot = {
        tipo: 'bot',
        texto: response.data.respuesta,
        fecha: new Date().toISOString()
      };
      setMensajes(prev => [...prev, respuestaBot]);
    } catch (error) {
      console.error('Error al enviar mensaje:', error);
      const errorMsg = {
        tipo: 'bot',
        texto: 'Lo siento, ocurrió un error. Por favor intenta de nuevo.',
        fecha: new Date().toISOString()
      };
      setMensajes(prev => [...prev, errorMsg]);
    } finally {
      setLoading(false);
    }
  };

  const mensajesSugeridos = [
    "¿Qué contenido me recomiendas?",
    "¿Cuáles son las tendencias de hoy?",
    "Ayúdame a encontrar algo nuevo",
    "¿Qué categorías tengo guardadas?"
  ];

  return (
    <div className="h-screen bg-gray-50 flex flex-col">
      {/* Header */}
      <div className="bg-gradient-to-r from-purple-600 to-blue-600 text-white p-4 shadow-lg">
        <div className="max-w-4xl mx-auto flex items-center gap-3">
          <div className="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
            <Bot size={24} />
          </div>
          <div>
            <h1 className="text-xl font-bold">YouBot</h1>
            <p className="text-sm text-purple-100">Tu asistente personalizado</p>
          </div>
        </div>
      </div>

      {/* Mensajes */}
      <div className="flex-1 overflow-y-auto p-4">
        <div className="max-w-4xl mx-auto space-y-4">
          {loadingHistorial ? (
            <div className="flex items-center justify-center py-20">
              <Loader className="animate-spin text-purple-600" size={32} />
            </div>
          ) : mensajes.length === 0 ? (
            <div className="text-center py-12">
              <div className="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <Bot className="text-purple-600" size={40} />
              </div>
              <h3 className="text-xl font-bold text-gray-800 mb-2">
                ¡Hola! Soy YouBot 👋
              </h3>
              <p className="text-gray-600 mb-6">
                Estoy aquí para ayudarte a descubrir contenido increíble
              </p>
              
              {/* Sugerencias */}
              <div className="grid grid-cols-1 md:grid-cols-2 gap-3 max-w-2xl mx-auto">
                {mensajesSugeridos.map((msg, idx) => (
                  <button
                    key={idx}
                    onClick={() => setInput(msg)}
                    className="p-4 bg-white border border-gray-200 rounded-xl hover:border-purple-300 hover:shadow-md transition-all text-left"
                  >
                    <p className="text-sm text-gray-700">{msg}</p>
                  </button>
                ))}
              </div>
            </div>
          ) : (
            mensajes.map((mensaje, idx) => (
              <div
                key={idx}
                className={`flex gap-3 ${mensaje.tipo === 'usuario' ? 'justify-end' : 'justify-start'}`}
              >
                {mensaje.tipo === 'bot' && (
                  <div className="w-8 h-8 bg-purple-600 rounded-full flex items-center justify-center flex-shrink-0">
                    <Bot className="text-white" size={18} />
                  </div>
                )}
                
                <div
                  className={`max-w-[70%] rounded-2xl p-4 ${
                    mensaje.tipo === 'usuario'
                      ? 'bg-purple-600 text-white'
                      : 'bg-white border border-gray-200 text-gray-800'
                  }`}
                >
                  <p className="text-sm leading-relaxed whitespace-pre-wrap">{mensaje.texto}</p>
                  <p className={`text-xs mt-2 ${
                    mensaje.tipo === 'usuario' ? 'text-purple-200' : 'text-gray-400'
                  }`}>
                    {new Date(mensaje.fecha).toLocaleTimeString('es-ES', {
                      hour: '2-digit',
                      minute: '2-digit'
                    })}
                  </p>
                </div>

                {mensaje.tipo === 'usuario' && (
                  <div className="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center flex-shrink-0">
                    <User className="text-gray-600" size={18} />
                  </div>
                )}
              </div>
            ))
          )}

          {loading && (
            <div className="flex gap-3">
              <div className="w-8 h-8 bg-purple-600 rounded-full flex items-center justify-center">
                <Bot className="text-white" size={18} />
              </div>
              <div className="bg-white border border-gray-200 rounded-2xl p-4">
                <div className="flex gap-1">
                  <div className="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                  <div className="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style={{ animationDelay: '0.1s' }}></div>
                  <div className="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style={{ animationDelay: '0.2s' }}></div>
                </div>
              </div>
            </div>
          )}

          <div ref={messagesEndRef} />
        </div>
      </div>

      {/* Input */}
      <div className="bg-white border-t border-gray-200 p-4">
        <div className="max-w-4xl mx-auto">
          <form onSubmit={handleEnviar} className="flex gap-2">
            <input
              type="text"
              value={input}
              onChange={(e) => setInput(e.target.value)}
              placeholder="Escribe tu mensaje..."
              disabled={loading}
              className="flex-1 px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 disabled:bg-gray-100"
            />
            <button
              type="submit"
              disabled={!input.trim() || loading}
              className="px-6 py-3 bg-purple-600 text-white rounded-xl font-semibold hover:bg-purple-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all flex items-center gap-2"
            >
              <Send size={20} />
            </button>
          </form>
        </div>
      </div>
    </div>
  );
}