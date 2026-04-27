import { defineStore } from 'pinia'
import api from '../api/axios'

export const useAuthStore = defineStore('auth', {
  // ── State ───────────────────────────────────────────────────────────────────
  state: () => ({
    user:    JSON.parse(localStorage.getItem('user'))  || null,
    token:   localStorage.getItem('token') || null,
    loading: false,   // true during login / register / fetchUser
    error:   null,    // last auth error message
  }),

  // ── Getters ─────────────────────────────────────────────────────────────────
  getters: {
    isLoggedIn:     (state) => !!state.token,
    isAdmin:        (state) => !!state.user?.is_admin,
    isReceptionist: (state) => !!state.user?.is_receptionist,
    isStaff:        (state) => !!(state.user?.is_admin || state.user?.is_receptionist),

    role: (state) => {
      if (state.user?.is_admin)        return 'admin'
      if (state.user?.is_receptionist) return 'receptionist'
      return 'customer'
    },

    /**
     * Fine-grained permission check — mirrors backend Gates.
     * Usage: auth.can('rooms.delete')
     */
    can: (state) => (permission) => {
      const u = state.user
      if (!u) return false
      const isAdmin = !!u.is_admin
      const isStaff = !!(u.is_admin || u.is_receptionist)
      const map = {
        'rooms.create':          isAdmin,
        'rooms.edit':            isAdmin,
        'rooms.delete':          isAdmin,
        'rooms.status':          isStaff,
        'bookings.viewAll':      isStaff,
        'bookings.updateStatus': isStaff,
        'bookings.delete':       isAdmin,
        'payments.viewAll':      isStaff,
        'payments.confirm':      isStaff,
        'payments.refund':       isAdmin,
        'reviews.moderate':      isStaff,
        'reports.view':          isAdmin,
        'users.manage':          isAdmin,
      }
      return map[permission] ?? false
    },
  },

  // ── Actions ─────────────────────────────────────────────────────────────────
  actions: {
    // ── Internal helpers ──────────────────────────────────────────────────────
    _persist(token, user) {
      this.token = token
      this.user  = user
      localStorage.setItem('token', token)
      localStorage.setItem('user',  JSON.stringify(user))
    },

    _clear() {
      this.token = null
      this.user  = null
      localStorage.removeItem('token')
      localStorage.removeItem('user')
    },

    // ── Auth actions ──────────────────────────────────────────────────────────
    async login(credentials) {
      this.loading = true
      this.error   = null
      try {
        const { data } = await api.post('/login', credentials)
        this._persist(data.token, data.user)
        return data.user
      } catch (err) {
        this.error = err.response?.data?.message || 'Login failed.'
        throw err
      } finally {
        this.loading = false
      }
    },

    async register(payload) {
      this.loading = true
      this.error   = null
      try {
        const { data } = await api.post('/register', payload)
        this._persist(data.token, data.user)
        return data.user
      } catch (err) {
        this.error = err.response?.data?.message || 'Registration failed.'
        throw err
      } finally {
        this.loading = false
      }
    },

    async logout() {
      try { await api.post('/logout') } catch { /* ignore network errors on logout */ }
      this._clear()
      // Hard redirect to ensure all reactive state is reset
      window.location.href = '/login'
    },

    async fetchUser() {
      this.loading = true
      try {
        const { data } = await api.get('/user')
        this.user = data
        localStorage.setItem('user', JSON.stringify(data))
        return data
      } catch (err) {
        // Token is invalid — force logout
        if (err.response?.status === 401) this._clear()
        throw err
      } finally {
        this.loading = false
      }
    },

    async updateProfile(payload) {
      this.loading = true
      this.error   = null
      try {
        const { data } = await api.put('/user/profile', payload)
        this.user = { ...this.user, ...data.user }
        localStorage.setItem('user', JSON.stringify(this.user))
        return data
      } catch (err) {
        this.error = err.response?.data?.message || 'Update failed.'
        throw err
      } finally {
        this.loading = false
      }
    },

    async uploadAvatar(file) {
      const form = new FormData()
      form.append('avatar', file)
      const { data } = await api.post('/user/avatar', form, {
        headers: { 'Content-Type': 'multipart/form-data' },
      })
      this.user = { ...this.user, avatar: data.avatar }
      localStorage.setItem('user', JSON.stringify(this.user))
      return data.avatar
    },
  },
})
