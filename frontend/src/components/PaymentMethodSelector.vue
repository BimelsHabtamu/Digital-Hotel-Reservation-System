<template>
  <div class="border-t pt-4 space-y-4">
    <h2 class="font-semibold text-lg">Choose Payment Method</h2>

    <!-- Method tabs -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
      <button v-for="m in methods" :key="m.value"
        @click="selected = m.value"
        :class="[
          'flex flex-col items-center gap-1 p-3 rounded-xl border-2 text-sm font-medium transition',
          selected === m.value
            ? 'border-blue-600 bg-blue-50 text-blue-700'
            : 'border-gray-200 hover:border-gray-300 text-gray-600'
        ]">
        <span class="text-2xl">{{ m.icon }}</span>
        {{ m.label }}
      </button>
    </div>

    <!-- Credit / Debit Card → Stripe -->
    <div v-if="selected === 'credit_card' || selected === 'debit_card'">
      <StripePaymentForm :booking-id="bookingId" :amount="amount" @paid="onPaid" />
    </div>

    <!-- Chapa -->
    <div v-else-if="selected === 'chapa'" class="space-y-3">
      <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-sm text-green-800">
        <p class="font-bold mb-1">Pay with Chapa 🇪🇹</p>
        <p>You'll be redirected to Chapa's secure checkout to pay <span class="font-bold">ETB {{ amount }}</span> using Telebirr, CBE Birr, or bank card.</p>
      </div>
      <p v-if="error" class="text-red-500 text-sm">{{ error }}</p>
      <button @click="handleChapa" :disabled="processing"
        class="w-full bg-gradient-to-r from-green-600 to-emerald-600 text-white font-bold py-3 rounded-xl hover:from-green-700 hover:to-emerald-700 disabled:opacity-50 transition-all shadow-lg shadow-green-500/30">
        {{ processing ? 'Redirecting to Chapa...' : 'Pay with Chapa' }}
      </button>
    </div>

    <!-- Bank Transfer -->
    <div v-else-if="selected === 'bank_transfer'" class="space-y-3">
      <div v-if="bankDetails" class="bg-gray-50 rounded-lg p-4 text-sm space-y-1">
        <p class="font-semibold text-gray-700 mb-2">Bank Transfer Details</p>
        <p><span class="text-gray-500">Bank:</span> {{ bankDetails.bank_name }}</p>
        <p><span class="text-gray-500">Account:</span> {{ bankDetails.account_number }}</p>
        <p><span class="text-gray-500">SWIFT:</span> {{ bankDetails.swift }}</p>
        <p><span class="text-gray-500">Reference:</span> <span class="font-mono font-bold">{{ bankDetails.reference }}</span></p>
        <p><span class="text-gray-500">Amount:</span> <span class="font-bold">{{ formatETB(bankDetails.amount) }}</span></p>
      </div>
      <input v-model="bankForm.bank_reference" placeholder="Your bank reference / transaction ID" required
        class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
      <input v-model="bankForm.bank_transfer_date" type="date" required
        class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
      <textarea v-model="bankForm.notes" placeholder="Notes (optional)" rows="2"
        class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
      <p v-if="error" class="text-red-500 text-sm">{{ error }}</p>
      <button @click="handleBankTransfer" :disabled="processing"
        class="w-full bg-blue-700 text-white py-2 rounded-lg hover:bg-blue-800 disabled:opacity-50">
        {{ processing ? 'Submitting...' : 'Submit Bank Transfer' }}
      </button>
    </div>

    <!-- Cash at Hotel -->
    <div v-else-if="selected === 'cash'" class="space-y-3">
      <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 text-sm text-amber-800">
        Pay <span class="font-bold">{{ formatETB(amount) }}</span> in cash at the front desk upon arrival.
        Your booking will be confirmed once payment is received.
      </div>
      <textarea v-model="cashNotes" placeholder="Notes (optional)" rows="2"
        class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
      <p v-if="error" class="text-red-500 text-sm">{{ error }}</p>
      <button @click="handleCash" :disabled="processing"
        class="w-full bg-amber-500 text-white py-2 rounded-lg hover:bg-amber-600 disabled:opacity-50">
        {{ processing ? 'Registering...' : 'Register Cash Payment' }}
      </button>
    </div>

    <!-- Success state -->
    <div v-if="success" class="p-3 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm text-center">
      {{ success }}
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import api from '../api/axios'
import StripePaymentForm from './StripePaymentForm.vue'
import { formatETB } from '../utils/currency'

const props = defineProps({
  bookingId: { type: [Number, String], required: true },
  amount:    { type: [Number, String], required: true },
})

const emit = defineEmits(['paid'])

const methods = [
  { value: 'chapa',         label: 'Chapa',         icon: '🇪🇹' },
  { value: 'credit_card',   label: 'Credit Card',   icon: '💳' },
  { value: 'bank_transfer', label: 'Bank Transfer', icon: '🏦' },
  { value: 'cash',          label: 'Cash at Hotel', icon: '💵' },
]

const selected   = ref('chapa')
const processing = ref(false)
const error      = ref('')
const success    = ref('')
const bankDetails = ref(null)

const bankForm = reactive({ bank_reference: '', bank_transfer_date: '', notes: '' })
const cashNotes = ref('')

async function post(extra = {}) {
  error.value = ''
  processing.value = true
  try {
    const { data } = await api.post('/payments', {
      booking_id: props.bookingId,
      method: selected.value,
      ...extra,
    })
    return data
  } catch (e) {
    error.value = e.response?.data?.message || 'Payment failed. Please try again.'
    return null
  } finally {
    processing.value = false
  }
}

async function handleChapa() {
  error.value = ''
  processing.value = true
  try {
    const { data } = await api.post('/payments/chapa/initiate', {
      booking_id: props.bookingId,
    })
    if (data.checkout_url) {
      window.location.href = data.checkout_url
    }
  } catch (e) {
    error.value = e.response?.data?.message || 'Failed to initiate Chapa payment.'
  } finally {
    processing.value = false
  }
}

async function handleBankTransfer() {
  if (!bankForm.bank_reference || !bankForm.bank_transfer_date) {
    error.value = 'Please fill in the bank reference and transfer date.'
    return
  }
  const data = await post({ ...bankForm })
  if (data) {
    bankDetails.value = data.bank_details
    success.value = data.message
    emit('paid', 'bank_transfer')
  }
}

async function handleCash() {
  const data = await post({ notes: cashNotes.value })
  if (data) {
    success.value = data.message
    emit('paid', 'cash')
  }
}

function onPaid(intentId) {
  success.value = 'Payment successful! Your booking is confirmed.'
  emit('paid', intentId)
}
</script>
