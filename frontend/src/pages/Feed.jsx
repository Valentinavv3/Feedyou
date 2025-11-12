import { useState, useEffect } from 'react';
import { useAuth } from '../context/AuthContext';
import { publicacionesAPI, interaccionesAPI } from '../services/api';
import { Heart, MessageCircle, Share2, Bookmark, MoreVertical, Play } from 'lucide-react';

export default function Feed() {
  const { user } = useAuth();
  const [publicaciones, setPublicaciones] = useState([]);
  const [loading, setLoading] = useState(true);
  const [tab, setTab] = useState('para-ti'); // para-ti, favoritos

  useEffect(() => {
    loadPublicaciones();
  }, [tab]);

  const loadPublicaciones = async () => {
    try {
      setLoading(true);
      const response = tab === 'favoritos' 
        ? await publicacionesAPI.getFavoritos()
        : await publicacionesAPI.getFeed();
      
      setPublicaciones(response.data.data);
    } catch (error) {
      console.error('Error al cargar publicaciones:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleInteraccion = async (idPublicacion, tipo) => {
    try {
      await interaccionesAPI.toggle({
        id_publicacion: idPublicacion,
        tipo_interaccion: tipo
      });
      
      // Actualizar estado local
      setPublicaciones(publicaciones.map(pub => {
        if (pub.id_publicacion === idPublicacion) {
          const field = tipo === 'me_gusta' ? 'likes_count' : 
                       tipo === 'favorito' ? 'favoritos_count' : 'compartidos_count';
          return {
            ...pub,
            [field]: pub[field] + (pub[`user_${tipo}`] ? -1 : 1),
            [`user_${tipo}`]: !pub[`user_${tipo}`]
          };
        }
        return pub;
      }));
    } catch (error) {
      console.error('Error al registrar interacción:', error);
    }
  };

  const getMediaIcon = (tipo) => {
    switch(tipo) {
      case 'video':
        return <Play className="text-white" size={48} />;
      default:
        return null;
    }
  };

  return (
    <div className="min-h-screen bg-gray-50 pb-20">
      {/* Header */}
      <div className="bg-white border-b border-gray-200 sticky top-0 z-10">
        <div className="max-w-2xl mx-auto px-4 py-4">
          <h1 className="text-2xl font-bold text-gray-800 mb-4">FeedYou</h1>
          
          {/* Tabs */}
          <div className="flex gap-2">
            <button
              onClick={() => setTab('para-ti')}
              className={`flex-1 py-2 rounded-lg font-semibold transition-all ${
                tab === 'para-ti'
                  ? 'bg-purple-600 text-white'
                  : 'bg-gray-100 text-gray-600 hover:bg-gray-200'
              }`}
            >
              Para Ti
            </button>
            <button
              onClick={() => setTab('favoritos')}
              className={`flex-1 py-2 rounded-lg font-semibold transition-all ${
                tab === 'favoritos'
                  ? 'bg-purple-600 text-white'
                  : 'bg-gray-100 text-gray-600 hover:bg-gray-200'
              }`}
            >
              Favoritos
            </button>
          </div>
        </div>
      </div>

      {/* Feed */}
      <div className="max-w-2xl mx-auto px-4 py-6">
        {loading ? (
          <div className="flex items-center justify-center py-20">
            <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-600"></div>
          </div>
        ) : publicaciones.length === 0 ? (
          <div className="text-center py-20">
            <p className="text-gray-600 text-lg">
              {tab === 'favoritos' 
                ? 'Aún no tienes publicaciones favoritas' 
                : 'No hay publicaciones disponibles'}
            </p>
            <p className="text-gray-500 text-sm mt-2">
              {tab === 'favoritos' 
                ? 'Marca publicaciones como favoritas para verlas aquí' 
                : 'Completa el test de intereses para ver contenido personalizado'}
            </p>
          </div>
        ) : (
          <div className="space-y-4">
            {publicaciones.map((pub) => (
              <article key={pub.id_publicacion} className="bg-white rounded-2xl shadow-sm overflow-hidden">
                {/* Header */}
                <div className="p-4 flex items-center justify-between">
                  <div className="flex items-center gap-3">
                    <div className="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                      <span className="text-white font-bold">
                        {pub.autor?.nombre?.[0] || 'U'}
                      </span>
                    </div>
                    <div>
                      <p className="font-semibold text-gray-800">{pub.autor?.nombre || 'Usuario'}</p>
                      <p className="text-xs text-gray-500">
                        {new Date(pub.fecha_publicacion).toLocaleDateString('es-ES')}
                      </p>
                    </div>
                  </div>
                  <button className="text-gray-400 hover:text-gray-600">
                    <MoreVertical size={20} />
                  </button>
                </div>

                {/* Contenido */}
                <div className="px-4 pb-3">
                  <h3 className="font-bold text-gray-800 mb-2">{pub.titulo}</h3>
                  <p className="text-gray-600 text-sm">{pub.descripcion}</p>
                  
                  {/* Categoría */}
                  <div className="mt-2 flex items-center gap-2">
                    <span className="px-2 py-1 bg-purple-100 text-purple-600 text-xs font-semibold rounded-full">
                      {pub.categoria?.nombre_categoria}
                    </span>
                    <span className="px-2 py-1 bg-blue-100 text-blue-600 text-xs font-semibold rounded-full">
                      {pub.subcategoria?.nombre_subcategoria}
                    </span>
                  </div>
                </div>

                {/* Media */}
                {pub.url_media && (
                  <div className="relative bg-gray-100 aspect-video">
                    {pub.tipo === 'video' ? (
                      <div className="absolute inset-0 flex items-center justify-center bg-black bg-opacity-50">
                        {getMediaIcon(pub.tipo)}
                      </div>
                    ) : (
                      <img 
                        src={pub.url_media} 
                        alt={pub.titulo}
                        className="w-full h-full object-cover"
                      />
                    )}
                  </div>
                )}

                {/* Acciones */}
                <div className="p-4 flex items-center justify-between border-t border-gray-100">
                  <button
                    onClick={() => handleInteraccion(pub.id_publicacion, 'me_gusta')}
                    className="flex items-center gap-2 group"
                  >
                    <Heart
                      className={`transition-all ${
                        pub.user_me_gusta
                          ? 'text-red-500 fill-red-500'
                          : 'text-gray-400 group-hover:text-red-500'
                      }`}
                      size={22}
                    />
                    <span className="text-sm font-semibold text-gray-600">
                      {pub.likes_count || 0}
                    </span>
                  </button>

                  <button className="flex items-center gap-2 group">
                    <MessageCircle className="text-gray-400 group-hover:text-blue-500 transition-all" size={22} />
                    <span className="text-sm font-semibold text-gray-600">
                      {pub.comentarios_count || 0}
                    </span>
                  </button>

                  <button
                    onClick={() => handleInteraccion(pub.id_publicacion, 'compartir')}
                    className="flex items-center gap-2 group"
                  >
                    <Share2 className="text-gray-400 group-hover:text-green-500 transition-all" size={22} />
                    <span className="text-sm font-semibold text-gray-600">
                      {pub.compartidos_count || 0}
                    </span>
                  </button>

                  <button
                    onClick={() => handleInteraccion(pub.id_publicacion, 'favorito')}
                    className="group"
                  >
                    <Bookmark
                      className={`transition-all ${
                        pub.user_favorito
                          ? 'text-yellow-500 fill-yellow-500'
                          : 'text-gray-400 group-hover:text-yellow-500'
                      }`}
                      size={22}
                    />
                  </button>
                </div>
              </article>
            ))}
          </div>
        )}
      </div>
    </div>
  );
}