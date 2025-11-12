import axios from 'axios';

// ============================================
// API LARAVEL (TU BACKEND)
// ============================================
const API_URL = 'http://localhost:8000/api';

const api = axios.create({
  baseURL: API_URL,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
});

// Interceptor para agregar el token
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('token');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => Promise.reject(error)
);

// ============================================
// API EXTERNA - DUMMYJSON
// ============================================
const DUMMY_API_URL = 'https://dummyjson.com';

const dummyAPI = axios.create({
  baseURL: DUMMY_API_URL,
  headers: {
    'Content-Type': 'application/json',
  },
});

// ============================================
// AUTENTICACIÓN (Laravel) - USA CORREO
// ============================================
export const authAPI = {
  register: (data) => api.post('/register', data),
  login: (data) => api.post('/login', data),
  logout: () => api.post('/logout'),
  me: () => api.get('/me'),
};

// ============================================
// CATEGORÍAS (Laravel)
// ============================================
export const categoriasAPI = {
  getAll: () => api.get('/categorias'),
  getById: (id) => api.get(`/categorias/${id}`),
};

// ============================================
// PREFERENCIAS (Laravel)
// ============================================
export const preferenciasAPI = {
  get: () => api.get('/preferencias'),
  save: (preferencias) => api.post('/preferencias', { preferencias }),
};

// ============================================
// PUBLICACIONES (Laravel)
// ============================================
export const publicacionesAPI = {
  getAll: () => api.get('/publicaciones'),
  getFeed: () => api.get('/publicaciones/feed'),
  getFavoritos: () => api.get('/publicaciones/favoritos'),
  create: (data) => api.post('/publicaciones', data),
  getById: (id) => api.get(`/publicaciones/${id}`),
};

// ============================================
// INTERACCIONES (Laravel)
// ============================================
export const interaccionesAPI = {
  toggle: (data) => api.post('/interacciones/toggle', data),
  comentar: (data) => api.post('/interacciones/comentar', data),
  getComentarios: (id_publicacion) => api.get(`/interacciones/comentarios/${id_publicacion}`),
};

// ============================================
// YOUBOT (Laravel)
// ============================================
export const youbotAPI = {
  enviarMensaje: (pregunta) => api.post('/youbot/mensaje', { pregunta }),
  getHistorial: () => api.get('/youbot/historial'),
};

// ============================================
// USUARIOS - DUMMY API (Exploración)
// ============================================
export const usersAPI = {
  getAll: (params = {}) => {
    const { limit = 30, skip = 0 } = params;
    return dummyAPI.get(`/users?limit=${limit}&skip=${skip}`);
  },
  getById: (id) => dummyAPI.get(`/users/${id}`),
  search: (query) => dummyAPI.get(`/users/search?q=${query}`),
};

// ============================================
// PRODUCTOS - DUMMY API (Exploración)
// ============================================
export const productsAPI = {
  getAll: (params = {}) => {
    const { limit = 30, skip = 0 } = params;
    return dummyAPI.get(`/products?limit=${limit}&skip=${skip}`);
  },
  getById: (id) => dummyAPI.get(`/products/${id}`),
  getCategories: () => dummyAPI.get('/products/categories'),
  getByCategory: (category) => dummyAPI.get(`/products/category/${category}`),
  search: (query) => dummyAPI.get(`/products/search?q=${query}`),
};

export default api;