<template>
  <div class="border-t pt-4">
    <h2 class="font-semibold text-lg mb-1">Pay with Card</h2>
    <p class="text-sm text-gray-500 mb-4">Amount: <span class="font-bold text-blue-700">{{ formatETB(amount) }}</span></p>

    <!-- Stripe Payment Element mounts here -->
    <div id="stripe-payment-element" class="border rounded-lg p-3 bg-white min-h-[60px]"></div>

    <p v-if="errorMsg" class="text-red-500 text-sm mt-2">{{ errorMsg }}</p>

    <button @click="handlePay" :disabled="!ready || processing"
      class="mt-4 w-full bg-blue-700 text-white py-2 rounded-lg hover:bg-blue-800 disabled:opacity-50 transition">
      {{ processing ? 'Processing...' : `Pay ${formatETB(amount)}` }}
    </button>

    <!-- Success -->
    <div v-if="succeeded" class="mt-4 p-3 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm text-center">
      Payment successful! Your booking is confirmed.
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue'
import { loadStripe } from '@stripe/stripe-js'
import api from '../api/axios'
import { formatETB } from '../utils/currency'

const props = defineProps({
  bookingId: { type: [Number, String], required: true },
  amount:    { type: [Number, String], required: true },
})

const emit = defineEmits(['paid'])

const STRIPE_KEY = import.meta.env.VITE_STRIPE_KEY

const stripe     = ref(null)
const elements   = ref(null)
const ready      = ref(false)
const processing = ref(false)
const succeeded  = ref(false)
const errorMsg   = ref('')

onMounted(async () => {
  try {
    // 1. Create PaymentIntent on the backend
    const { data } = await api.post('/payments/stripe/intent', {
      booking_id: props.bookingId,
    })

    // 2. Load Stripe.js and mount the Payment Element
    stripe.value = await loadStripe(STRIPE_KEY)

    elements.value = stripe.value.elements({
      clientSecret: data.client_secret,
      appearance: { theme: 'stripe' },
    })

    const paymentElement = elements.value.create('payment')
    paymentElement.mount('#stripe-payment-element')
    paymentElement.on('ready', () => { ready.value = true })

  } catch (e) {
    errorMsg.value = e.response?.data?.message || 'Failed to initialize payment.'
  }
})

onBeforeUnmount(() => {
  elements.value?.getElement('payment')?.unmount()
})

async function handlePay() {
  if (!stripe.value || !elements.value) return

  errorMsg.value = ''
  processing.value = true

  try {
    // 3. Confirm the payment with Stripe.js (handles 3DS, etc.)
    const { error, paymentIntent } = await stripe.value.confirmPayment({
      elements: elements.value,
      redirect: 'if_required',
    })

    if (error) {
      errorMsg.value = error.message
      return
    }

    if (paymentIntent.status === 'succeeded') {
      // 4. Tell our backend to confirm and update the booking
      await api.post('/payments/stripe/confirm', {
        payment_intent_id: paymentIntent.id,
      })

      succeeded.value = true
      emit('paid', paymentIntent.id)
    }

  } catch (e) {
    errorMsg.value = e.response?.data?.message || 'Payment failed. Please try again.'
  } finally {
    processing.value = false
  }
}
</script>
