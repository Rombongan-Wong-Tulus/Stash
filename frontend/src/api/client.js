const defaultApiUrl = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1'
  ? 'http://127.0.0.1:8000'
  : 'https://api.stash.biz.id'
const API_URL = `${import.meta.env.VITE_API_URL || defaultApiUrl}/v1`

export class ApiError extends Error {
  constructor(status, body) {
    super(body?.message || 'Request failed')
    this.name = 'ApiError'
    this.status = status
    this.errors = body?.errors || {}
  }
}

export async function apiFetch(path, options = {}) {
  const token = localStorage.getItem('stash_token')
  const response = await fetch(`${API_URL}${path}`, {
    ...options,
    credentials: 'include',
    headers: {
      Accept: 'application/json',
      ...(options.body ? { 'Content-Type': 'application/json' } : {}),
      ...(token ? { Authorization: `Bearer ${token}` } : {}),
      ...options.headers,
    },
  })
  const body = await response.json().catch(() => null)
  if (!response.ok) throw new ApiError(response.status, body)
  return body
}
