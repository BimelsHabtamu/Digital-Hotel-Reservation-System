<template>
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
    <h3 class="font-bold text-slate-800 text-lg mb-5 flex items-center gap-2">
      <span class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600 text-sm">📅</span>
      Book This Room
    </h3>

    <!-- Price summary bar -->
    <div v-if="nightCount" class="flex justify-between items-center bg-indigo-50 border border-indigo-100 rounded-xl px-4 py-3 mb-5 text-sm">
      <span class="text-slate-600">{{ nightCount }} night{{ nightCount > 1 ? 's' : '' }} × {{ formatETB(room.price) }}</span>
      <span class="font-bold text-indigo-600 text-base">{{ formatETB(totalPrice) }}</span>
    </div>

    <form @submit.prevent="submit" class="space-y-4">
      <!-- Dates -->
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="text-xs font-semibold uppercase tracking-widest text-slate-400 block mb-1.5">Check In</label>
          <input v-model="form.check_in" type="date" :min="today" required @change="validateDates"
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
            :class="{ 'border-rose-400 bg-rose-50': errors.check_in }" />
          <p v-if="errors.check_in" class="text-rose-500 text-xs mt-1">{{ errors.check_in }}</p>
        </div>
        <div>
          <label class="text-xs font-semibold uppercase tracking-widest text-slate-400 block mb-1.5">Check Out</label>
          <input v-model="form.check_out" type="date" :min="minCheckOut" required @change="validateDates"
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
            :class="{ 'border-rose-400 bg-rose-50': errors.check_out }" />
          <p v-if="errors.check_out" class="text-rose-500 text-xs mt-1">{{ errors.check_out }}</p>
        </div>
      </div>

      <!-- Guests -->
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="text-xs font-semibold uppercase tracking-widest text-slate-400 block mb-1.5">Adults</label>
          <input v-model.number="form.adults" type="number" min="1" :max="room.max_adults || 10" required
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition" />
        </div>
        <div>
          <label class="text-xs font-semibold uppercase tracking-widest text-slate-400 block mb-1.5">Children</label>
          <input v-model.number="form.children" type="number" min="0" :max="room.max_children || 10"
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition" />
        </div>
      </div>

      <!-- Special requests -->
      <div>
        <label class="text-xs font-semibold uppercase tracking-widest text-slate-400 block mb-1.5">
          Special Requests <span class="text-slate-300 normal-case font-normal">(optional)</span>
        </label>
        <textarea v-model="form.notes" rows="2" placeholder="Early check-in, extra pillows, etc."
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none transition" />
      </div>

      <div v-if="availabilityError" class="bg-rose-50 border border-rose-200 rounded-xl px-4 py-3 text-rose-600 text-sm">
        {{ availabilityError }}
      </div>
      <p v-if="submitError" class="text-rose-500 text-sm">{{ submitError }}</p>

      <button type="submit" :disabled="loading || !isValid"
        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl font-semibold text-sm disabled:opacity-50 transition shadow-sm">
        {{ loading ? 'Booking...' : `Book for ${formatETB(totalPrice)}` }}
      </button>
    </form>
  </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue'
import { useBookingsStore } from '../stores/bookings'
import { useNotificationStore } from '../stores/notifications'
import { formatETB } from '../utils/currency'

const props = defineProps({
  room:            { type: Object, required: true },
  initialCheckIn:  { type: String, default: '' },
  initialCheckOut: { type: String, default: '' },
})
const emit = defineEmits(['booked'])

const bookings = useBookingsStore()
const notify   = useNotificationStore()
const today    = new Date().toISOString().split('T')[0]

const form = reactive({
  check_in:  props.initialCheckIn  || '',
  check_out: props.initialCheckOut || '',
  adults: 1, children: 0, notes: '',
})

const errors            = reactive({ check_in: '', check_out: '' })
const submitError       = ref('')
const availabilityError = ref('')
const loading           = ref(false)

const minCheckOut = computed(() => {
  if (!form.check_in) return today
  const d = new Date(form.check_in); d.setDate(d.getDate() + 1)
  return d.toISOString().split('T')[0]
})

const nightCount = computed(() => {
  if (!form.check_in || !form.check_out) return 0
  const diff = (new Date(form.check_out) - new Date(form.check_in)) / 86400000
  return diff > 0 ? diff : 0
})

const totalPrice = computed(() =>
  nightCount.value ? (props.room.price * nightCount.value).toFixed(2) : '0.00'
)

const isValid = computed(() =>
  form.check_in && form.check_out && nightCount.value > 0 && !errors.check_in && !errors.check_out
)

function validateDates() {
  errors.check_in = errors.check_out = ''
  availabilityError.value = ''
  if (form.check_in && form.check_in < today) errors.check_in = 'Check-in cannot be in the past.'
  if (form.check_in && form.check_out && form.check_out <= form.check_in)
    errors.check_out = 'Check-out must be after check-in.'
}

async function submit() {
  validateDates()
  if (!isValid.value) return
  submitError.value = ''
  loading.value = true
  try {
    const booking = await bookings.createBooking({
      room_id: props.room.id, check_in: form.check_in, check_out: form.check_out,
      guests: form.adults + form.children, notes: form.notes || undefined,
    })
    notify.success('Booking created! Proceed to payment.')
    emit('booked', booking)
  } catch (err) {
    const msg = err.response?.data?.message || 'Booking failed.'
    if (msg.toLowerCase().includes('availab')) availabilityError.value = msg
    else submitError.value = msg
  } finally {
    loading.value = false
  }
}
</script>
