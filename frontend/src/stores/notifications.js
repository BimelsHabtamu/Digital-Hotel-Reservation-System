import { defineStore } from 'pinia'

let _nextId = 1

/**
 * Notification store — global toast system.
 *
 * Usage anywhere:
 *   const notify = useNotificationStore()
 *   notify.success('Booking confirmed!')
 *   notify.error('Payment failed.')
 *   notify.info('Check-in reminder sent.')
 *   notify.warn('Session expiring soon.')
 */
export const useNotificationStore = defineStore('notifications', {
  state: () => ({
    /** @type {{ id: number, type: 'success'|'error'|'info'|'warn', message: string, duration: number }[]} */
    toasts: [],
  }),

  getters: {
    hasToasts: (state) => state.toasts.length > 0,
  },

  actions: {
    // ── Core push ─────────────────────────────────────────────────────────────
    push(type, message, duration = 4000) {
      const id = _nextId++
      this.toasts.push({ id, type, message, duration })

      if (duration > 0) {
        setTimeout(() => this.dismiss(id), duration)
      }

      return id
    },

    dismiss(id) {
      this.toasts = this.toasts.filter((t) => t.id !== id)
    },

    clear() {
      this.toasts = []
    },

    // ── Convenience helpers ───────────────────────────────────────────────────
    success(message, duration)  { return this.push('success', message, duration) },
    error(message, duration)    { return this.push('error',   message, duration ?? 6000) },
    info(message, duration)     { return this.push('info',    message, duration) },
    warn(message, duration)     { return this.push('warn',    message, duration) },

    // ── Parse Laravel validation errors into a single toast ───────────────────
    apiError(err, fallback = 'Something went wrong.') {
      const data = err?.response?.data
      if (data?.errors) {
        const messages = Object.values(data.errors).flat().join(' ')
        return this.error(messages)
      }
      return this.error(data?.message || fallback)
    },
  },
})
