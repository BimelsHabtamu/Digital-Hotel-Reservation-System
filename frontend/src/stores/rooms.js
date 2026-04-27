import { defineStore } from 'pinia'
import api from '../api/axios'

export const useRoomsStore = defineStore('rooms', {
  // ── State ───────────────────────────────────────────────────────────────────
  state: () => ({
    rooms:      [],
    room:       null,
    loading:    false,
    saving:     false,   // true during create / update / delete
    error:      null,
    searchMeta: null,    // pagination meta returned by /rooms/search

    // Active filter state — kept here so RoomsView can restore on back-navigation
    filters: {
      check_in:  '',
      check_out: '',
      adults:    '',
      children:  '',
      type:      '',
      price_min: '',
      price_max: '',
      rating:    '',
      amenities: [],
      sort:      'newest',
    },
  }),

  // ── Getters ─────────────────────────────────────────────────────────────────
  getters: {
    availableRooms: (state) => state.rooms.filter((r) => r.status === 'available'),
    roomById:       (state) => (id) => state.rooms.find((r) => r.id === id) ?? null,
    hasResults:     (state) => state.rooms.length > 0,
    nightCount:     (state) => {
      if (!state.filters.check_in || !state.filters.check_out) return null
      const diff = (new Date(state.filters.check_out) - new Date(state.filters.check_in)) / 86400000
      return diff > 0 ? diff : null
    },
  },

  // ── Actions ─────────────────────────────────────────────────────────────────
  actions: {
    // ── List / Search ─────────────────────────────────────────────────────────
    async fetchRooms(params = {}) {
      this.loading = true
      this.error   = null
      try {
        const { data } = await api.get('/rooms', { params })
        // Backend returns { data: [...], meta: {...} }
        this.rooms      = Array.isArray(data) ? data : (data.data ?? [])
        this.searchMeta = data.meta ?? null
      } catch (err) {
        this.error = err.response?.data?.message || 'Failed to load rooms.'
        throw err
      } finally {
        this.loading = false
      }
    },

    async searchRooms(params = {}, page = 1) {
      this.loading = true
      this.error   = null
      try {
        // Strip blank values before sending
        const clean = Object.fromEntries(
          Object.entries({ ...params, page }).filter(([, v]) =>
            v !== '' && v !== null && v !== undefined &&
            !(Array.isArray(v) && v.length === 0)
          )
        )
        // Amenities array → comma string
        if (Array.isArray(clean.amenities)) {
          clean.amenities = clean.amenities.join(',') || undefined
        }

        const { data } = await api.get('/rooms/search', { params: clean })
        this.rooms      = data.data
        this.searchMeta = data.meta
        return data
      } catch (err) {
        this.error = err.response?.data?.message || 'Search failed.'
        throw err
      } finally {
        this.loading = false
      }
    },

    // ── Single room ───────────────────────────────────────────────────────────
    async fetchRoom(id) {
      this.loading = true
      this.error   = null
      try {
        const { data } = await api.get(`/rooms/${id}`)
        this.room = data
        return data
      } catch (err) {
        this.error = err.response?.data?.message || 'Room not found.'
        throw err
      } finally {
        this.loading = false
      }
    },

    // ── CRUD (admin / staff) ──────────────────────────────────────────────────
    async createRoom(payload) {
      this.saving = true
      this.error  = null
      try {
        const { data } = await api.post('/rooms', payload, {
          headers: payload instanceof FormData ? { 'Content-Type': 'multipart/form-data' } : {},
        })
        this.rooms.unshift(data.room)
        return data.room
      } catch (err) {
        this.error = err.response?.data?.message || 'Failed to create room.'
        throw err
      } finally {
        this.saving = false
      }
    },

    async updateRoom(id, payload) {
      this.saving = true
      this.error  = null
      try {
        const { data } = await api.post(`/rooms/${id}?_method=PUT`, payload, {
          headers: payload instanceof FormData ? { 'Content-Type': 'multipart/form-data' } : {},
        })
        this._replaceInList(data.room)
        if (this.room?.id === id) this.room = data.room
        return data.room
      } catch (err) {
        this.error = err.response?.data?.message || 'Failed to update room.'
        throw err
      } finally {
        this.saving = false
      }
    },

    async updateRoomStatus(id, status) {
      this.saving = true
      this.error  = null
      try {
        const { data } = await api.patch(`/rooms/${id}/status`, { status })
        this._replaceInList(data.room)
        if (this.room?.id === id) this.room = data.room
        return data.room
      } catch (err) {
        this.error = err.response?.data?.message || 'Failed to update status.'
        throw err
      } finally {
        this.saving = false
      }
    },

    async deleteRoom(id) {
      this.saving = true
      this.error  = null
      try {
        await api.delete(`/rooms/${id}`)
        this.rooms = this.rooms.filter((r) => r.id !== id)
        if (this.room?.id === id) this.room = null
      } catch (err) {
        this.error = err.response?.data?.message || 'Failed to delete room.'
        throw err
      } finally {
        this.saving = false
      }
    },

    // ── Filter helpers ────────────────────────────────────────────────────────
    setFilter(key, value) {
      this.filters[key] = value
    },

    resetFilters() {
      this.filters = {
        check_in: '', check_out: '', adults: '', children: '',
        type: '', price_min: '', price_max: '', rating: '',
        amenities: [], sort: 'newest',
      }
    },

    // ── Internal ──────────────────────────────────────────────────────────────
    _replaceInList(room) {
      const idx = this.rooms.findIndex((r) => r.id === room.id)
      if (idx !== -1) this.rooms[idx] = room
    },
  },
})
