import { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { categoriasAPI, preferenciasAPI } from '../services/api';
import { CheckCircle, Circle, Sparkles, ArrowRight } from 'lucide-react';

export default function TestIntereses() {
  const navigate = useNavigate();
  const [categorias, setCategorias] = useState([]);
  const [seleccionadas, setSeleccionadas] = useState([]);
  const [loading, setLoading] = useState(true);
  const [guardando, setGuardando] = useState(false);

  useEffect(() => {
    loadCategorias();
  }, []);

  const loadCategorias = async () => {
    try {
      const response = await categoriasAPI.getAll();
      setCategorias(response.data.data);
    } catch (error) {
      console.error('Error al cargar categorías:', error);
    } finally {
      setLoading(false);
    }
  };

  const toggleSubcategoria = (idCategoria, idSubcategoria) => {
    const key = `${idCategoria}-${idSubcategoria}`;
    
    if (seleccionadas.includes(key)) {
      setSeleccionadas(seleccionadas.filter(item => item !== key));
    } else {
      setSeleccionadas([...seleccionadas, key]);
    }
  };

  const handleGuardar = async () => {
    if (seleccionadas.length === 0) {
      alert('Por favor selecciona al menos un interés');
      return;
    }

    setGuardando(true);

    try {
      const preferencias = seleccionadas.map(key => {
        const [id_categoria, id_subcategoria] = key.split('-');
        return {
          id_categoria: parseInt(id_categoria),
          id_subcategoria: parseInt(id_subcategoria)
        };
      });

      await preferenciasAPI.save(preferencias);
      navigate('/feed');
    } catch (error) {
      console.error('Error al guardar preferencias:', error);
      alert('Error al guardar tus intereses. Intenta de nuevo.');
    } finally {
      setGuardando(false);
    }
  };

  const colors = [
    'from-purple-500 to-pink-500',
    'from-blue-500 to-cyan-500',
    'from-green-500 to-emerald-500',
    'from-orange-500 to-red-500',
    'from-indigo-500 to-purple-500',
  ];

  if (loading) {
    return (
      <div className="min-h-screen bg-gray-50 flex items-center justify-center">
        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-600"></div>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-gradient-to-br from-purple-50 to-pink-50">
      {/* Header */}
      <div className="bg-white border-b border-gray-200">
        <div className="max-w-4xl mx-auto px-4 py-6">
          <div className="flex items-center gap-3 mb-3">
            <div className="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center">
              <Sparkles className="text-white" size={24} />
            </div>
            <div>
              <h1 className="text-2xl font-bold text-gray-800">¡Personaliza tu Feed!</h1>
              <p className="text-sm text-gray-600">Selecciona tus intereses para ver contenido relevante</p>
            </div>
          </div>

          {/* Progreso */}
          <div className="flex items-center justify-between">
            <p className="text-sm font-semibold text-gray-700">
              {seleccionadas.length} intereses seleccionados
            </p>
            <button
              onClick={handleGuardar}
              disabled={seleccionadas.length === 0 || guardando}
              className="px-6 py-2 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-lg font-semibold disabled:opacity-50 disabled:cursor-not-allowed hover:shadow-lg transition-all flex items-center gap-2"
            >
              {guardando ? 'Guardando...' : 'Continuar'}
              <ArrowRight size={18} />
            </button>
          </div>
        </div>
      </div>

      {/* Contenido */}
      <div className="max-w-4xl mx-auto px-4 py-8">
        <div className="space-y-6">
          {categorias.map((categoria, idx) => (
            <div key={categoria.id_categoria} className="bg-white rounded-2xl shadow-sm p-6">
              {/* Título de Categoría */}
              <div className="flex items-center gap-3 mb-4">
                <div className={`w-10 h-10 bg-gradient-to-br ${colors[idx % colors.length]} rounded-lg flex items-center justify-center`}>
                  <span className="text-white text-xl">{categoria.nombre_categoria[0]}</span>
                </div>
                <div>
                  <h3 className="text-lg font-bold text-gray-800">{categoria.nombre_categoria}</h3>
                  <p className="text-xs text-gray-500">{categoria.hashtag_categoria}</p>
                </div>
              </div>

              {/* Subcategorías */}
              <div className="grid grid-cols-2 md:grid-cols-3 gap-3">
                {categoria.subcategorias.map((sub) => {
                  const key = `${categoria.id_categoria}-${sub.id_subcategoria}`;
                  const isSelected = seleccionadas.includes(key);

                  return (
                    <button
                      key={sub.id_subcategoria}
                      onClick={() => toggleSubcategoria(categoria.id_categoria, sub.id_subcategoria)}
                      className={`p-4 rounded-xl border-2 transition-all text-left ${
                        isSelected
                          ? `border-purple-500 bg-purple-50`
                          : 'border-gray-200 hover:border-gray-300 bg-white'
                      }`}
                    >
                      <div className="flex items-start justify-between mb-2">
                        <span className="text-sm font-semibold text-gray-800">
                          {sub.nombre_subcategoria}
                        </span>
                        {isSelected ? (
                          <CheckCircle className="text-purple-600 flex-shrink-0" size={20} />
                        ) : (
                          <Circle className="text-gray-300 flex-shrink-0" size={20} />
                        )}
                      </div>
                      <span className="text-xs text-gray-500">{sub.hashtag_subcategoria}</span>
                    </button>
                  );
                })}
              </div>
            </div>
          ))}
        </div>

        {/* Botón inferior */}
        {seleccionadas.length > 0 && (
          <div className="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 md:hidden">
            <button
              onClick={handleGuardar}
              disabled={guardando}
              className="w-full py-3 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-xl font-bold disabled:opacity-50"
            >
              {guardando ? 'Guardando...' : `Continuar (${seleccionadas.length})`}
            </button>
          </div>
        )}
      </div>
    </div>
  );
}