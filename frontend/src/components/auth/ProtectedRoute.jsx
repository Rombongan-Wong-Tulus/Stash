import { Navigate, useLocation } from 'react-router-dom'
import { useAuth } from '../../auth/AuthContext'
import { LoadingState } from '../ui/States'

export default function ProtectedRoute({ children }) {
  const { user, loading } = useAuth(); const location = useLocation()
  if (loading) return <LoadingState />
  return user ? children : <Navigate to="/login" state={{ from: location }} replace />
}
