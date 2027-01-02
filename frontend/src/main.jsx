import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import { lazy, Suspense } from 'react'
import { BrowserRouter } from 'react-router-dom'
import './i18n'
import './index.css'
import { AuthProvider } from './auth/AuthContext'
import App from './App.jsx'

const Loading = () => <p style={{ padding: 24 }}>Loading…</p>
const AppWithLoading = lazy(() => Promise.resolve({ default: App }))

createRoot(document.getElementById('root')).render(
  <StrictMode>
    <BrowserRouter>
      <AuthProvider><Suspense fallback={<Loading />}><AppWithLoading /></Suspense></AuthProvider>
    </BrowserRouter>
  </StrictMode>,
)
