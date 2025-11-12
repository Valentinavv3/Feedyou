import { createContext, useState, useContext, useEffect } from 'react';

const AuthContext = createContext();

export const useAuth = () => {
  const context = useContext(AuthContext);
  if (!context) throw new Error('useAuth debe ser usado dentro de un AuthProvider');
  return context;
};

export const AuthProvider = ({ children }) => {
  const [user, setUser] = useState(JSON.parse(localStorage.getItem('user')) || null);
  const [loading, setLoading] = useState(false);

  // login simulado
  const login = async (correo, contrasena) => {
    setLoading(true);
    // Usuarios mock
    const usuarios = [
      { correo: 'ana@feedyou.com', contrasena: 'password123', nombre: 'Ana' },
      { correo: 'juan@feedyou.com', contrasena: '123456', nombre: 'Juan' }
    ];

    const usuario = usuarios.find(u => u.correo === correo && u.contrasena === contrasena);
    if (usuario) {
      localStorage.setItem('user', JSON.stringify(usuario));
      setUser(usuario);
      setLoading(false);
      return { success: true };
    } else {
      setLoading(false);
      return { success: false, message: 'Credenciales incorrectas' };
    }
  };

  // register simulado
  const register = async (nombre, correo, contrasena) => {
    // Validar que no exista en localStorage
    const usuariosGuardados = JSON.parse(localStorage.getItem('usuarios')) || [];
    if (usuariosGuardados.some(u => u.correo === correo)) {
      return { success: false, message: 'Correo ya registrado' };
    }

    const nuevoUsuario = { nombre, correo, contrasena };
    usuariosGuardados.push(nuevoUsuario);
    localStorage.setItem('usuarios', JSON.stringify(usuariosGuardados));
    localStorage.setItem('user', JSON.stringify(nuevoUsuario));
    setUser(nuevoUsuario);

    return { success: true };
  };

  const logout = () => {
    localStorage.removeItem('user');
    setUser(null);
  };

  return (
    <AuthContext.Provider value={{
      user,
      loading,
      login,
      register,
      logout,
      isAuthenticated: !!user
    }}>
      {children}
    </AuthContext.Provider>
  );
};
