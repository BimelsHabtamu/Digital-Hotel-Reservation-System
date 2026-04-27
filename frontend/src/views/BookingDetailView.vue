<template>
  <div v-if="bookings.booking" class="max-w-2xl mx-auto space-y-5">
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
      <div class="bg-gradient-to-r from-indigo-600 to-violet-600 px-6 py-5">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-indigo-200 text-xs font-semibold uppercase tracking-widest">Booking</p>
            <h1 class="text-white text-2xl font-bold mt-0.5">#{{ bookings.booking.id }}</h1>
          </div>
          <BookingStatusBadge :status="bookings.booking.status" />
        </div>
      </div>

      <div class="p-6">
        <div class="grid grid-cols-2 gap-4 mb-6">
          <div class="bg-slate-50 rounded-xl p-4">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Room</p>
            <p class="font-semibold text-slate-800">{{ bookings.booking.room?.room_number }}</p>
            <p class="text-sm text-slate-500 capitalize">{{ bookings.booking.room?.type }}</p>
          </div>
          <div class="bg-slate-50 rounded-xl p-4">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Total</p>
            <p class="font-bold text-2xl text-indigo-600">{{ formatETB(bookings.booking.total_price) }}</p>
          </div>
          <div class="bg-slate-50 rounded-xl p-4">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Check In</p>
            <p class="font-semibold text-slate-800">{{ bookings.booking.check_in }}</p>
          </div>
          <div class="bg-slate-50 rounded-xl p-4">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Check Out</p>
            <p class="font-semibold text-slate-800">{{ bookings.booking.check_out }}</p>
          </div>
          <div class="bg-slate-50 rounded-xl p-4 col-span-2">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Guests</p>
            <p class="font-semibold text-slate-800">{{ bookings.booking.guests }} guest(s)</p>
          </div>
        </div>

        <div v-if="!bookings.booking.payment && bookings.booking.status === 'pending'"
          class="border-t border-slate-100 pt-5">
          <h2 class="font-semibold text-slate-700 mb-4">Complete Payment</h2>
          <PaymentMethodSelector
            :booking-id="bookings.booking.id"
            :amount="bookings.booking.total_price"
            @paid="onPaid"
          />
        </div>

        <div v-else-if="bookings.booking.payment" class="border-t border-slate-100 pt-5">
          <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-100 rounded-xl px-4 py-3">
            <span class="text-2xl">✅</span>
            <div>
              <p class="font-semibold text-emerald-700 text-sm">Payment Confirmed</p>
              <p class="text-xs text-emerald-600 mt-0.5 capitalize">
                {{ bookings.booking.payment.method?.replace('_', ' ') }}
                <span v-if="bookings.booking.payment.transaction_id">
                  · {{ bookings.booking.payment.transaction_id }}
                </span>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- QR Code — shown when booking is confirmed or occupied -->
    <div v-if="['confirmed','occupied'].includes(bookings.booking.status)"
      class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
      <h2 class="font-semibold text-slate-700 mb-4">Check-in QR Code</h2>
      <BookingQrCode :booking-id="bookings.booking.id" />
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
      <h2 class="font-semibold text-slate-700 mb-4">Invoice</h2>
      <div class="flex flex-wrap gap-3">
        <button @click="downloadPdf" :disabled="downloading"
          class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-4 py-2.5 rounded-xl font-medium disabled:opacity-50 transition">
          <svg v-if="downloading" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/></svg>
          {{ downloading ? 'Preparing...' : '⬇ Download PDF' }}
        </button>
        <button @click="viewPdf" :disabled="viewing"
          class="flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm px-4 py-2.5 rounded-xl font-medium disabled:opacity-50 transition">
          <svg v-if="viewing" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/></svg>
          {{ viewing ? 'Loading...' : '👁 View Invoice' }}
        </button>
        <button @click="emailInvoice" :disabled="emailing"
          class="flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm px-4 py-2.5 rounded-xl font-medium disabled:opacity-50 transition">
          {{ emailing ? 'Sending...' : '✉ Email Invoice' }}
        </button>
      </div>
      <p v-if="emailMsg" class="text-xs mt-3 px-3 py-2 rounded-lg"
        :class="emailError ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600'">
        {{ emailMsg }}
      </p>
    </div>
  </div>

  <div v-else class="flex items-center justify-center py-20">
    <div class="text-center text-slate-400">
      <svg class="animate-spin h-8 w-8 mx-auto mb-3 text-indigo-400" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
      </svg>
      Loading booking...
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { useBookingsStore } from '../stores/bookings'
import PaymentMethodSelector from '../components/PaymentMethodSelector.vue'
import BookingStatusBadge from '../components/BookingStatusBadge.vue'
import BookingQrCode from '../components/BookingQrCode.vue'
import api from '../api/axios'
import { formatETB } from '../utils/currency'

const route    = useRoute()
const bookings = useBookingsStore()
const emailing   = ref(false)
const downloading = ref(false)
const viewing     = ref(false)
const emailMsg   = ref('')
const emailError = ref(false)

onMounted(() => bookings.fetchBooking(route.params.id))
async function onPaid() { await bookings.fetchBooking(route.params.id) }

async function fetchPdfBlob(endpoint) {
  const { data } = await api.get(endpoint, { responseType: 'blob' })
  return URL.createObjectURL(new Blob([data], { type: 'application/pdf' }))
}

async function downloadPdf() {
  downloading.value = true
  try {
    const url  = await fetchPdfBlob(`/invoices/${bookings.booking.id}/download`)
    const link = document.createElement('a')
    link.href  = url
    link.download = `invoice-${bookings.booking.id}.pdf`
    document.body.appendChild(link)
    link.click()
    link.remove()
    setTimeout(() => URL.revokeObjectURL(url), 5000)
  } catch (e) {
    alert('Failed to download: ' + (e.response?.data?.message || e.message))
  } finally { downloading.value = false }
}

async function viewPdf() {
  viewing.value = true
  try {
    const url = await fetchPdfBlob(`/invoices/${bookings.booking.id}/stream`)
    window.open(url, '_blank')
    setTimeout(() => URL.revokeObjectURL(url), 30000)
  } catch (e) {
    alert('Failed to open: ' + (e.response?.data?.message || e.message))
  } finally { viewing.value = false }
}

async function emailInvoice() {
  emailing.value = true; emailMsg.value = ''; emailError.value = false
  try {
    const { data } = await api.post(`/invoices/${bookings.booking.id}/email`)
    emailMsg.value = data.message
  } catch (e) {
    emailError.value = true
    emailMsg.value   = e.response?.data?.message || 'Failed to send invoice.'
  } finally { emailing.value = false }
}
</script>
