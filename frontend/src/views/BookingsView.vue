<template>
  <div class="max-w-3xl mx-auto">
    <div class="mb-8">
      <p class="text-xs font-bold uppercase tracking-widest text-indigo-500 mb-2">Account</p>
      <h1 class="text-4xl font-black text-slate-900">My Bookings</h1>
    </div>

    <!-- Loading skeleton -->
    <div v-if="bookings.loading" class="space-y-4">
      <div v-for="i in 3" :key="i" class="bg-white rounded-3xl border border-slate-100 p-6 animate-pulse">
        <div class="flex justify-between">
          <div class="flex gap-4">
            <div class="w-12 h-12 bg-slate-100 rounded-2xl" />
            <div class="space-y-2 pt-1">
              <div class="h-4 bg-slate-100 rounded-xl w-40" />
              <div class="h-3 bg-slate-100 rounded-xl w-28" />
            </div>
          </div>
          <div class="h-6 bg-slate-100 rounded-full w-20" />
        </div>
      </div>
    </div>

    <!-- Empty state -->
    <div v-else-if="bookings.bookings.length === 0"
      class="bg-white rounded-3xl border border-slate-100 shadow-sm p-20 text-center">
      <div class="w-20 h-20 bg-gradient-to-br from-indigo-50 to-violet-50 rounded-3xl flex items-center justify-center text-4xl mx-auto mb-6">🏨</div>
      <p class="font-black text-slate-900 text-xl mb-2">No bookings yet</p>
      <p class="text-slate-400 mb-8">Start exploring our rooms and make your first booking.</p>
      <RouterLink to="/rooms"
        class="inline-block bg-gradient-to-r from-indigo-600 to-violet-600 text-white px-8 py-3.5 rounded-2xl font-bold hover:from-indigo-700 hover:to-violet-700 transition-all shadow-lg shadow-indigo-500/30 hover:scale-105 active:scale-95">
        Browse Rooms →
      </RouterLink>
    </div>

    <!-- Booking list -->
    <div v-else class="space-y-4">
      <RouterLink v-for="booking in bookings.bookings" :key="booking.id"
        :to="`/bookings/${booking.id}`"
        class="group block bg-white rounded-3xl border border-slate-100 shadow-sm p-6 hover:shadow-xl hover:shadow-indigo-500/10 hover:-translate-y-1 transition-all duration-300">
        <div class="flex justify-between items-start">
          <div class="flex gap-4 items-start">
            <div class="w-12 h-12 bg-gradient-to-br from-indigo-50 to-violet-50 rounded-2xl flex items-center justify-center text-xl shrink-0 group-hover:from-indigo-100 group-hover:to-violet-100 transition-all">
              🏠
            </div>
            <div>
              <p class="font-black text-slate-900 group-hover:text-indigo-600 transition-colors">
                Room {{ booking.room?.room_number }}
                <span class="text-slate-400 font-semibold capitalize"> · {{ booking.room?.type }}</span>
              </p>
              <p class="text-sm text-slate-500 mt-1 font-medium">
                {{ booking.check_in }} → {{ booking.check_out }}
              </p>
              <p class="text-xs text-slate-400 mt-0.5">{{ booking.guests }} guest(s)</p>
            </div>
          </div>
          <div class="text-right shrink-0 ml-4">
            <p class="font-black text-2xl bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">
              {{ formatETB(booking.total_price) }}
            </p>
            <BookingStatusBadge :status="booking.status" class="mt-2" />
          </div>
        </div>

        <!-- Bottom bar -->
        <div class="mt-4 pt-4 border-t border-slate-50 flex items-center justify-between">
          <span class="text-xs text-slate-400 font-medium">Booking #{{ booking.id }}</span>
          <span class="text-xs font-bold text-indigo-500 group-hover:text-indigo-600 transition-colors flex items-center gap-1">
            View details
            <span class="group-hover:translate-x-0.5 transition-transform inline-block">→</span>
          </span>
        </div>
      </RouterLink>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { useBookingsStore } from '../stores/bookings'
import BookingStatusBadge from '../components/BookingStatusBadge.vue'
import { formatETB } from '../utils/currency'

const bookings = useBookingsStore()
onMounted(() => bookings.fetchBookings())
</script>
