<template>
  <div class="bg-gradient-to-br from-indigo-50 to-violet-50 rounded-2xl border border-indigo-100 p-5">
    <h3 class="font-semibold text-slate-800 mb-4 flex items-center gap-2">
      <span class="text-lg">✍️</span> Leave a Review
    </h3>

    <div class="mb-4">
      <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-2">Your Rating</p>
      <StarRating v-model="form.rating" :interactive="true" />
    </div>

    <textarea v-model="form.comment" rows="3"
      placeholder="Share your experience (min 10 characters)..."
      class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white resize-none transition" />

    <p v-if="error"   class="text-rose-500 text-sm mt-2 bg-rose-50 px-3 py-2 rounded-lg">{{ error }}</p>
    <p v-if="success" class="text-emerald-600 text-sm mt-2 bg-emerald-50 px-3 py-2 rounded-lg">{{ success }}</p>

    <button @click="submit" :disabled="!form.rating || submitting"
      class="mt-4 w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-xl font-semibold text-sm disabled:opacity-50 transition">
      {{ submitting ? 'Submitting...' : 'Submit Review' }}
    </button>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import api from '../api/axios'
import StarRating from './StarRating.vue'

const props = defineProps({ bookingId: { type: [Number, String], required: true } })
const emit  = defineEmits(['submitted'])

const form       = reactive({ rating: 0, comment: '' })
const submitting = ref(false)
const error      = ref('')
const success    = ref('')

async function submit() {
  error.value = success.value = ''
  if (form.comment && form.comment.length < 10) {
    error.value = 'Comment must be at least 10 characters.'
    return
  }
  submitting.value = true
  try {
    const { data } = await api.post('/reviews', {
      booking_id: props.bookingId,
      rating:     form.rating,
      comment:    form.comment || null,
    })
    success.value = data.message
    form.rating = 0; form.comment = ''
    emit('submitted', data.review)
  } catch (e) {
    error.value = e.response?.data?.message || 'Failed to submit review.'
  } finally {
    submitting.value = false
  }
}
</script>
