import { defineStore } from 'pinia'
import api from '../api/axios'

export const useBookingsStore = defineStore('bookings', {
  // ── State ───────────────────────────────────────────────────────────────────
  state: () => ({
    bookings:    [],
    booking:     null,
    loading:     false,
    saving:      false,   // true during create / status update / cancel
    error:       null,
    meta:        null,    // pagination meta for admin booking list
  }),

  // ── Getters ─────────────────────────────────────────────────────────────────
  getters: {
    pendingBookings:   (state) => state.bookings.filter((b) => b.status === 'pending'),
    confirmedBookings: (state) => state.bookings.filter((b) => b.status === 'confirmed'),
    completedBookings: (state) => state.bookings.filter((b) => b.status === 'completed'),
    cancelledBookings: (state) => state.bookings.filter((b) => b.status === 'cancelled'),
    bookingById:       (state) => (id) => state.bookings.find((b) => b.id === id) ?? null,
    totalSpent:        (state) => state.bookings
      .filter((b) => b.status !== 'cancelled')
      .reduce((sum, b) => sum + parseFloat(b.total_price || 0), 0),
  },

  // ── Actions ─────────────────────────────────────────────────────────────────
  actions: {
    // ── Guest: own bookings ───────────────────────────────────────────────────
    async fetchBookings() {
      this.loading = true
      this.error   = null
      try {
        const { data } = await api.get('/bookings')
        // API may return paginated or plain array
        this.bookings = data.data ?? data
        this.meta     = data.meta ?? null
        return this.bookings
      } catch (err) {
        this.error = err.response?.data?.message || 'Failed to load bookings.'
        throw err
      } finally {
        this.loading = false
      }
    },

    async fetchBooking(id) {
      this.loading = true
      this.error   = null
      try {
        const { data } = await api.get(`/bookings/${id}`)
        this.booking = data
        return data
      } catch (err) {
        this.error = err.response?.data?.message || 'Booking not found.'
        throw err
      } finally {
        this.loading = false
      }
    },

    async createBooking(payload) {
      this.saving = true
      this.error  = null
      try {
        const { data } = await api.post('/bookings', payload)
        const booking = data.booking ?? data
        this.bookings.unshift(booking)
        return booking
      } catch (err) {
        this.error = err.response?.data?.message || 'Failed to create booking.'
        throw err
      } finally {
        this.saving = false
      }
    },

    async cancelBooking(id) {
      this.saving = true
      this.error  = null
      try {
        const { data } = await api.patch(`/bookings/${id}/status`, { status: 'cancelled' })
        this._replaceInList(data.booking ?? data)
        if (this.booking?.id === id) this.booking = data.booking ?? data
      } catch (err) {
        this.error = err.response?.data?.message || 'Failed to cancel booking.'
        throw err
      } finally {
        this.saving = false
      }
    },

    // ── Admin / Staff ─────────────────────────────────────────────────────────
    async fetchAdminBookings(params = {}) {
      this.loading = true
      this.error   = null
      try {
        const { data } = await api.get('/admin/bookings', { params })
        this.bookings = data.data ?? data
        this.meta     = data.meta ?? { current_page: 1, last_page: 1, total: this.bookings.length }
        return data
      } catch (err) {
        this.error = err.response?.data?.message || 'Failed to load bookings.'
        throw err
      } finally {
        this.loading = false
      }
    },

    async updateStatus(id, status) {
      this.saving = true
      this.error  = null
      try {
        const { data } = await api.put(`/admin/bookings/${id}/status`, { status })
        const updated = data.booking ?? data
        this._replaceInList(updated)
        if (this.booking?.id === id) this.booking = updated
        return updated
      } catch (err) {
        this.error = err.response?.data?.message || 'Failed to update status.'
        throw err
      } finally {
        this.saving = false
      }
    },

    async deleteBooking(id) {
      this.saving = true
      this.error  = null
      try {
        await api.delete(`/bookings/${id}`)
        this.bookings = this.bookings.filter((b) => b.id !== id)
        if (this.booking?.id === id) this.booking = null
      } catch (err) {
        this.error = err.response?.data?.message || 'Failed to delete booking.'
        throw err
      } finally {
        this.saving = false
      }
    },

    // ── Internal ──────────────────────────────────────────────────────────────
    _replaceInList(booking) {
      const idx = this.bookings.findIndex((b) => b.id === booking.id)
      if (idx !== -1) this.bookings[idx] = booking
    },

    clearCurrent() {
      this.booking = null
      this.error   = null
    },
  },
})
