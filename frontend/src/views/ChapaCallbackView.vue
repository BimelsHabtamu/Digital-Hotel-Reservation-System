<template>
  <div class="min-h-[80vh] flex items-center justify-center px-4">
    <div class="w-full max-w-md text-center">

      <!-- Loading -->
      <div v-if="status === 'verifying'" class="space-y-4">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center shadow-xl shadow-green-500/30">
          <svg class="animate-spin w-8 h-8 text-white" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
          </svg>
        </div>
        <h1 class="text-xl font-black text-slate-900">Verifying payment...</h1>
        <p class="text-slate-500 text-sm">Please wait while we confirm your payment with Chapa.</p>
      </div>

      <!-- Success -->
      <div v-else-if="status === 'paid'" class="space-y-5">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center shadow-xl shadow-emerald-500/30">
          <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
        </div>
        <div>
          <h1 class="text-2xl font-black text-slate-900">Payment Confirmed!</h1>
          <p class="text-slate-500 text-sm mt-2">Your booking is confirmed. A confirmation email has been sent.</p>
        </div>
        <RouterLink :to="bookingId ? `/bookings/${bookingId}` : '/bookings'"
          class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-violet-600 text-white px-6 py-3 rounded-xl font-bold text-sm shadow-lg shadow-indigo-500/30 hover:scale-[1.02] transition-all">
          View Booking
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </RouterLink>
      </div>

      <!-- Pending -->
      <div v-else-if="status === 'pending'" class="space-y-5">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center shadow-xl shadow-amber-500/30">
          <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
          <h1 class="text-2xl font-black text-slate-900">Payment Pending</h1>
          <p class="text-slate-500 text-sm mt-2">Your payment is being processed. We'll notify you once confirmed.</p>
        </div>
        <RouterLink to="/bookings"
          class="inline-flex items-center gap-2 bg-gradient-to-r from-amber-500 to-orange-500 text-white px-6 py-3 rounded-xl font-bold text-sm shadow-lg shadow-amber-500/30 hover:scale-[1.02] transition-all">
          My Bookings
        </RouterLink>
      </div>

      <!-- Failed -->
      <div v-else-if="status === 'failed'" class="space-y-5">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-rose-500 to-red-600 flex items-center justify-center shadow-xl shadow-rose-500/30">
          <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </div>
        <div>
          <h1 class="text-2xl font-black text-slate-900">Payment Failed</h1>
          <p class="text-slate-500 text-sm mt-2">{{ errorMsg || 'Something went wrong. Please try again.' }}</p>
        </div>
        <RouterLink to="/bookings"
          class="inline-flex items-center gap-2 bg-gradient-to-r from-rose-600 to-red-600 text-white px-6 py-3 rounded-xl font-bold text-sm shadow-lg shadow-rose-500/30 hover:scale-[1.02] transition-all">
          Try Again
        </RouterLink>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import api from '../api/axios'

const route     = useRoute()
const status    = ref('verifying')
const errorMsg  = ref('')
const bookingId = ref(null)

onMounted(async () => {
  const txRef = route.query.tx_ref
  if (!txRef) { status.value = 'failed'; errorMsg.value = 'Missing transaction reference.'; return }

  try {
    const { data } = await api.post('/payments/chapa/verify', { tx_ref: txRef })
    status.value    = data.status   // 'paid' | 'pending' | 'failed'
    bookingId.value = data.payment?.booking?.id ?? null
  } catch (e) {
    status.value = e.response?.status === 422 ? 'failed' : 'pending'
    errorMsg.value = e.response?.data?.message || 'Verification failed.'
  }
})
</script>
