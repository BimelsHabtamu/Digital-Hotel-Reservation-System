import axios from 'axios'

const api = axios.create({
  baseURL: (import.meta.env.VITE_API_URL ?? 'http://localhost:8000/api').replace(/\/+$/, ''),
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
})

// ── Request: attach Bearer token ─────────────────────────────────────────────
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

// ── Response: global error handling ──────────────────────────────────────────
api.interceptors.response.use(
  (res) => res,
  async (err) => {
    const status = err.response?.status

    // If response is a blob (e.g. file download that errored), parse it to get the real message
    let message = err.response?.data?.message
    if (err.response?.data instanceof Blob && err.response.data.type?.includes('json')) {
      try {
        const text = await err.response.data.text()
        message = JSON.parse(text)?.message
      } catch { /* ignore */ }
    }

    // 401 — token expired or invalid, force logout
    // But don't redirect if we're already on an auth page or if this IS the login request
    if (status === 401) {
      const isAuthRoute = window.location.pathname.includes('/login')
        || window.location.pathname.includes('/register')
        || window.location.pathname.includes('/forgot-password')
        || window.location.pathname.includes('/reset-password')
      const isLoginRequest = err.config?.url?.includes('/login')
        || err.config?.url?.includes('/register')

      if (!isAuthRoute && !isLoginRequest) {
        localStorage.removeItem('token')
        localStorage.removeItem('user')
        window.location.href = '/login'
      }
      return Promise.reject(err)
    }

    // 403 — show a toast via the notification store
    if (status === 403) {
      _notify('error', message || 'You do not have permission to do that.')
      return Promise.reject(err)
    }

    // 422 — validation errors are handled per-form, don't auto-toast
    if (status === 422) {
      return Promise.reject(err)
    }

    // 500+ — generic server error toast
    if (status >= 500) {
      _notify('error', 'Server error. Please try again later.')
    }

    return Promise.reject(err)
  }
)

/**
 * Lazy-load the notification store to avoid circular dependency
 * (stores import api, api would import store — break the cycle with lazy eval).
 */
function _notify(type, message) {
  try {
    // Dynamic import at call-time — Pinia must already be initialised
    import('../stores/notifications').then(({ useNotificationStore }) => {
      useNotificationStore()[type]?.(message)
    })
  } catch { /* Pinia not ready yet — silently ignore */ }
}

export default api
