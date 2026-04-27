<template>
  <div class="space-y-5">

    <!-- Scanner area -->
    <div v-if="!result" class="space-y-4">
      <div v-if="!scanning"
        class="border-2 border-dashed border-slate-200 rounded-2xl p-10 text-center space-y-3">
        <div class="w-16 h-16 bg-indigo-50 rounded-2xl flex items-center justify-center text-3xl mx-auto">📷</div>
        <p class="font-semibold text-slate-700">Scan Guest QR Code</p>
        <p class="text-sm text-slate-400">Open camera to scan the booking QR code</p>
        <button @click="startScan"
          class="bg-gradient-to-r from-indigo-600 to-violet-600 text-white px-6 py-2.5 rounded-xl font-bold text-sm shadow-lg shadow-indigo-500/30 hover:scale-[1.02] transition-all">
          Open Camera
        </button>
      </div>

      <!-- Camera view -->
      <div v-else class="space-y-3">
        <div class="relative rounded-2xl overflow-hidden bg-black aspect-square max-w-xs mx-auto">
          <div id="qr-reader" class="w-full h-full" />
          <!-- Scan overlay -->
          <div class="absolute inset-0 pointer-events-none">
            <div class="absolute inset-8 border-2 border-indigo-400 rounded-xl opacity-70" />
            <div class="absolute top-8 left-8 w-6 h-6 border-t-4 border-l-4 border-indigo-400 rounded-tl-lg" />
            <div class="absolute top-8 right-8 w-6 h-6 border-t-4 border-r-4 border-indigo-400 rounded-tr-lg" />
            <div class="absolute bottom-8 left-8 w-6 h-6 border-b-4 border-l-4 border-indigo-400 rounded-bl-lg" />
            <div class="absolute bottom-8 right-8 w-6 h-6 border-b-4 border-r-4 border-indigo-400 rounded-br-lg" />
          </div>
        </div>
        <button @click="stopScan"
          class="w-full border-2 border-slate-200 text-slate-600 py-2.5 rounded-xl font-bold text-sm hover:bg-slate-50 transition-all">
          Cancel
        </button>
      </div>

      <!-- Manual token input fallback -->
      <div class="border-t border-slate-100 pt-4">
        <p class="text-xs text-slate-400 font-semibold mb-2 text-center">Or enter token manually</p>
        <div class="flex gap-2">
          <input v-model="manualToken" placeholder="Paste QR token here..."
            class="flex-1 border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 transition-all" />
          <button @click="processToken(manualToken)" :disabled="!manualToken || processing"
            class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm disabled:opacity-50 hover:bg-indigo-700 transition-all">
            Scan
          </button>
        </div>
      </div>
    </div>

    <!-- Result -->
    <div v-else class="space-y-4">
      <!-- Booking card -->
      <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-4">
          <p class="text-indigo-200 text-xs font-bold uppercase tracking-widest">Booking</p>
          <p class="text-white text-xl font-black">#{{ result.booking.id }}</p>
        </div>
        <div class="p-5 space-y-3">
          <div class="grid grid-cols-2 gap-3">
            <div class="bg-slate-50 rounded-xl p-3">
              <p class="text-xs text-slate-400 font-bold uppercase tracking-widest mb-1">Guest</p>
              <p class="font-semibold text-slate-800 text-sm">{{ result.booking.user?.name }}</p>
            </div>
            <div class="bg-slate-50 rounded-xl p-3">
              <p class="text-xs text-slate-400 font-bold uppercase tracking-widest mb-1">Room</p>
              <p class="font-semibold text-slate-800 text-sm">{{ result.booking.room?.room_number }}</p>
            </div>
            <div class="bg-slate-50 rounded-xl p-3">
              <p class="text-xs text-slate-400 font-bold uppercase tracking-widest mb-1">Check In</p>
              <p class="font-semibold text-slate-800 text-sm">{{ result.booking.check_in }}</p>
            </div>
            <div class="bg-slate-50 rounded-xl p-3">
              <p class="text-xs text-slate-400 font-bold uppercase tracking-widest mb-1">Check Out</p>
              <p class="font-semibold text-slate-800 text-sm">{{ result.booking.check_out }}</p>
            </div>
          </div>

          <!-- Already checked in -->
          <div v-if="result.already_checked_in"
            class="flex items-center gap-3 bg-emerald-50 border border-emerald-100 rounded-xl px-4 py-3">
            <span class="text-xl">✅</span>
            <div>
              <p class="font-bold text-emerald-700 text-sm">Already Checked In</p>
              <p class="text-xs text-emerald-600 mt-0.5">{{ result.checked_in_at }}</p>
            </div>
          </div>

          <!-- Check in button -->
          <button v-else @click="doCheckIn" :disabled="processing"
            class="w-full bg-gradient-to-r from-emerald-500 to-teal-600 text-white py-3.5 rounded-xl font-black text-sm shadow-lg shadow-emerald-500/30 hover:shadow-emerald-500/50 hover:scale-[1.02] active:scale-[0.98] transition-all disabled:opacity-50 flex items-center justify-center gap-2">
            <svg v-if="processing" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
            </svg>
            {{ processing ? 'Checking in...' : '✓ Check In Guest' }}
          </button>

          <p v-if="checkInError" class="text-xs text-rose-500 text-center">{{ checkInError }}</p>
        </div>
      </div>

      <button @click="reset"
        class="w-full border-2 border-slate-200 text-slate-600 py-2.5 rounded-xl font-bold text-sm hover:bg-slate-50 transition-all">
        Scan Another
      </button>
    </div>

    <p v-if="scanError" class="text-xs text-rose-500 text-center bg-rose-50 rounded-xl px-4 py-3">{{ scanError }}</p>
  </div>
</template>

<script setup>
import { ref, onUnmounted } from 'vue'
import api from '../api/axios'

const scanning     = ref(false)
const result       = ref(null)
const scanError    = ref('')
const checkInError = ref('')
const processing   = ref(false)
const manualToken  = ref('')
let html5QrCode    = null

async function startScan() {
  scanError.value = ''
  scanning.value  = true

  // Dynamically load html5-qrcode
  const { Html5Qrcode } = await import('html5-qrcode')
  await new Promise(r => setTimeout(r, 100)) // wait for DOM

  html5QrCode = new Html5Qrcode('qr-reader')
  try {
    await html5QrCode.start(
      { facingMode: 'environment' },
      { fps: 10, qrbox: { width: 220, height: 220 } },
      async (decodedText) => {
        await stopScan()
        await processToken(decodedText)
      },
      () => {} // ignore errors during scan
    )
  } catch (e) {
    scanning.value = false
    scanError.value = 'Camera access denied. Use manual token entry below.'
  }
}

async function stopScan() {
  if (html5QrCode) {
    try { await html5QrCode.stop() } catch {}
    html5QrCode = null
  }
  scanning.value = false
}

async function processToken(token) {
  if (!token?.trim()) return
  scanError.value = ''
  processing.value = true
  try {
    const { data } = await api.post('/qr/scan', { token: token.trim() })
    result.value = data
  } catch (e) {
    scanError.value = e.response?.data?.message || 'Invalid QR code.'
  } finally {
    processing.value = false
  }
}

async function doCheckIn() {
  checkInError.value = ''
  processing.value   = true
  try {
    const { data } = await api.post('/qr/checkin', { token: result.value.booking.qr_token })
    result.value = { ...result.value, already_checked_in: true, checked_in_at: data.checked_in_at }
  } catch (e) {
    checkInError.value = e.response?.data?.message || 'Check-in failed.'
  } finally {
    processing.value = false
  }
}

function reset() {
  result.value       = null
  scanError.value    = ''
  checkInError.value = ''
  manualToken.value  = ''
}

onUnmounted(() => stopScan())
</script>
