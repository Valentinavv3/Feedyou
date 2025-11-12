import { useState, useEffect } from 'react';
import { useAuth } from '../context/AuthContext';
import { preferenciasAPI, publicacionesAPI } from '../services/api';
import { User, Mail, Calendar, Heart, MessageCircle, Bookmark, Settings } from 'lucide-react';

export default function Profile() {
  const { user } = useAuth();
  const [preferencias, setPreferencias] = useState([]);
  const [stats, setStats] = useState({
    publicaciones: 0,
    likes: 0,
    comentarios: 0,
    favoritos: 0
  });
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    loadData();
  }, []);

  const loadData = async () => {
    try {
      setLoading(true);
      
      // Cargar preferencias
      const prefRes = await preferenciasAPI.get();
      setPreferencias(prefRes.data.data);

      // Cargar publicaciones para stats
      const pubRes = await publicacionesAPI.getAll();
      const userPubs = pubRes.data.data.filter(p => p.email_autor === user?.correo);
      
      // Calcular estadísticas
      const likes = userPubs.reduce((sum, p) => sum + (p.likes_count || 0), 0);
      const comentarios = userPubs.reduce((sum, p) => sum + (p.comentarios_count || 0), 0);
      
      // Cargar favoritos
      const favRes = await publicacionesAPI.getFavoritos();
      
      setStats({
        publicaciones: userPubs.length,
        likes: likes,
        comentarios: comentarios,
        favoritos: favRes.data.data.length
      });
    } catch (error) {
      console.error('Error al cargar datos del perfil:', error);
    } finally {
      setLoading(false);
    }
  };

  if (loading) {
    return (
      <div className="min-h-screen bg-gray-50 flex items-center justify-center">
        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-600"></div>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-gray-50 py-8">
      <div className="max-w-4xl mx-auto px-4">
        {/* Header */}
        <div className="bg-white rounded-3xl shadow-sm p-8 mb-6">
          <div className="flex items-start justify-between mb-6">
            <div className="flex items-center gap-4">
              {/* Avatar */}
              <div className="w-24 h-24 bg-gradient-to-br from-purple-600 to-pink-600 rounded-full flex items-center justify-center">
                <span className="text-white font-bold text-3xl">
                  {user?.nombre?.[0]?.toUpperCase()}
                </span>
              </div>

              {/* Info */}
              <div>
                <h1 className="text-3xl font-bold text-gray-800 mb-2">
                  {user?.nombre}
                </h1>
                <div className="space-y-1">
                  <div className="flex items-center gap-2 text-gray-600">
                    <Mail size={16} />
                    <span className="text-sm">{user?.correo}</span>
                  </div>
                  <div className="flex items-center gap-2 text-gray-600">
                    <Calendar size={16} />
                    <span className="text-sm">
                      Miembro desde {new Date(user?.fecha_registro).toLocaleDateString('es-ES')}
                    </span>
                  </div>
                </div>
              </div>
            </div>

            {/* Settings Button */}
            <button className="p-3 text-gray-600 hover:bg-gray-100 rounded-xl transition-all">
              <Settings size={24} />
            </button>
          </div>

          {/* Stats */}
          <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div className="bg-purple-50 p-4 rounded-xl text-center">
              <div className="flex items-center justify-center mb-2">
                <MessageCircle className="text-purple-600" size={24} />
              </div>
              <p className="text-2xl font-bold text-gray-800">{stats.publicaciones}</p>
              <p className="text-sm text-gray-600">Publicaciones</p>
            </div>

            <div className="bg-red-50 p-4 rounded-xl text-center">
              <div className="flex items-center justify-center mb-2">
                <Heart className="text-red-600" size={24} />
              </div>
              <p className="text-2xl font-bold text-gray-800">{stats.likes}</p>
              <p className="text-sm text-gray-600">Me gusta</p>
            </div>

            <div className="bg-blue-50 p-4 rounded-xl text-center">
              <div className="flex items-center justify-center mb-2">
                <MessageCircle className="text-blue-600" size={24} />
              </div>
              <p className="text-2xl font-bold text-gray-800">{stats.comentarios}</p>
              <p className="text-sm text-gray-600">Comentarios</p>
            </div>

            <div className="bg-yellow-50 p-4 rounded-xl text-center">
              <div className="flex items-center justify-center mb-2">
                <Bookmark className="text-yellow-600" size={24} />
              </div>
              <p className="text-2xl font-bold text-gray-800">{stats.favoritos}</p>
              <p className="text-sm text-gray-600">Favoritos</p>
            </div>
          </div>
        </div>

        {/* Preferencias */}
        <div className="bg-white rounded-3xl shadow-sm p-8">
          <h2 className="text-2xl font-bold text-gray-800 mb-6">Mis Intereses</h2>
          
          {preferencias.length === 0 ? (
            <div className="text-center py-12">
              <p className="text-gray-600 mb-4">Aún no has seleccionado tus intereses</p>
              <button className="px-6 py-3 bg-purple-600 text-white rounded-xl font-semibold hover:bg-purple-700 transition-all">
                Completar Test de Intereses
              </button>
            </div>
          ) : (
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
              {preferencias.map((pref, idx) => (
                <div
                  key={idx}
                  className="p-4 border-2 border-purple-200 bg-purple-50 rounded-xl"
                >
                  <div className="flex items-center gap-3">
                    <div className="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center">
                      <span className="text-white font-bold">
                        {pref.categoria?.nombre_categoria?.[0]}
                      </span>
                    </div>
                    <div>
                      <h3 className="font-bold text-gray-800">
                        {pref.categoria?.nombre_categoria}
                      </h3>
                      <p className="text-sm text-gray-600">
                        {pref.subcategoria?.nombre_subcategoria}
                      </p>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          )}
        </div>
      </div>
    </div>
  );
}