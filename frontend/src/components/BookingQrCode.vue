<template>
  <div class="text-center">
    <div v-if="loading" class="py-8">
      <svg class="animate-spin h-8 w-8 mx-auto text-indigo-400" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
      </svg>
    </div>

    <div v-else-if="qrDataUri" class="space-y-3">
      <p class="text-xs font-black uppercase tracking-widest text-slate-400">Check-in QR Code</p>
      <div class="inline-block p-3 bg-white rounded-2xl border-2 border-indigo-100 shadow-lg shadow-indigo-500/10">
        <img :src="qrDataUri" alt="Check-in QR Code" class="w-44 h-44 rounded-xl" />
      </div>
      <p class="text-xs text-slate-400">Show this at the front desk for instant check-in</p>
      <button @click="download"
        class="inline-flex items-center gap-2 text-xs font-bold text-indigo-600 hover:text-indigo-700 transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
        </svg>
        Download QR
      </button>
    </div>

    <div v-else-if="error" class="text-xs text-rose-500 py-4">{{ error }}</div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../api/axios'

const props = defineProps({
  bookingId: { type: [Number, String], required: true },
})

const qrDataUri = ref('')
const loading   = ref(true)
const error     = ref('')

onMounted(async () => {
  try {
    const { data } = await api.get(`/bookings/${props.bookingId}/qr`)
    qrDataUri.value = data.qr_data_uri
  } catch (e) {
    error.value = e.response?.data?.message || 'Failed to load QR code.'
  } finally {
    loading.value = false
  }
})

function download() {
  const a = document.createElement('a')
  a.href = qrDataUri.value
  a.download = `booking-${props.bookingId}-qr.png`
  a.click()
}
</script>
