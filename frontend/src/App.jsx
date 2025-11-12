import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom';
import { AuthProvider, useAuth } from './context/AuthContext';

// Auth Pages
import Login from './pages/Login';
import Register from './pages/Register';
import TestIntereses from './pages/TestIntereses';

// Main Pages
import Feed from './pages/Feed';
import YouBot from './pages/YouBot';
import Profile from './pages/Profile';

// API Pages (DummyJSON)
import UsersExplore from './pages/UsersExplore';
import ProductsExplore from './pages/ProductsExplore';

// Layout
import Layout from './components/Layout';

// Protected Route Component
function ProtectedRoute({ children }) {
  const { isAuthenticated, loading } = useAuth();

  if (loading) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-600"></div>
      </div>
    );
  }

  return isAuthenticated ? children : <Navigate to="/login" />;
}

// Public Route Component (redirect if authenticated)
function PublicRoute({ children }) {
  const { isAuthenticated, loading } = useAuth();

  if (loading) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-600"></div>
      </div>
    );
  }

  return !isAuthenticated ? children : <Navigate to="/feed" />;
}

function AppRoutes() {
  return (
    <Routes>
      {/* Public Routes */}
      <Route path="/login" element={
        <PublicRoute>
          <Login />
        </PublicRoute>
      } />
      <Route path="/register" element={
        <PublicRoute>
          <Register />
        </PublicRoute>
      } />

      {/* Protected Routes */}
      <Route path="/test-intereses" element={
        <ProtectedRoute>
          <TestIntereses />
        </ProtectedRoute>
      } />

      <Route element={
        <ProtectedRoute>
          <Layout />
        </ProtectedRoute>
      }>
        <Route path="/feed" element={<Feed />} />
        <Route path="/youbot" element={<YouBot />} />
        <Route path="/profile" element={<Profile />} />
        <Route path="/explore/users" element={<UsersExplore />} />
        <Route path="/explore/products" element={<ProductsExplore />} />
      </Route>

      {/* Default Route */}
      <Route path="/" element={<Navigate to="/feed" />} />
      <Route path="*" element={<Navigate to="/feed" />} />
    </Routes>
  );
}

function App() {
  return (
    <BrowserRouter>
      <AuthProvider>
        <AppRoutes />
      </AuthProvider>
    </BrowserRouter>
  );
}

export default App;