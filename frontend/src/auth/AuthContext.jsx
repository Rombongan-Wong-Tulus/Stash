import { createContext, useContext, useEffect, useState } from 'react'
import { apiFetch } from '../api/client'

const AuthContext = createContext(null)

export function AuthProvider({ children }) {
  const [user, setUser] = useState(null)
  const [loading, setLoading] = useState(Boolean(localStorage.getItem('stash_token')))

  useEffect(() => {
    if (!localStorage.getItem('stash_token')) return
    apiFetch('/me').then((body) => setUser(body.data ?? body)).catch(() => localStorage.removeItem('stash_token')).finally(() => setLoading(false))
  }, [])

  async function login(email, password) {
    const body = await apiFetch('/login', { method: 'POST', body: JSON.stringify({ email, password }) })
    localStorage.setItem('stash_token', body.token)
    setUser(body.user)
    return body.user
  }

  async function logout() {
    try { await apiFetch('/logout', { method: 'POST' }) } finally { localStorage.removeItem('stash_token'); setUser(null) }
  }

  return <AuthContext.Provider value={{ user, loading, login, logout }}>{children}</AuthContext.Provider>
}

export function useAuth() { return useContext(AuthContext) }
