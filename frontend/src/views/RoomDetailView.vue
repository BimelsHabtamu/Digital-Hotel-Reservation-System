<template>
  <div v-if="rooms.room" class="max-w-3xl mx-auto space-y-6">
    <!-- Main Card -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
      <!-- Image Gallery -->
      <div class="relative">
        <div class="h-72 bg-gradient-to-br from-indigo-100 to-violet-100 overflow-hidden">
          <img v-if="activeImage" :src="activeImage" alt="Room image" class="w-full h-full object-cover" />
          <div v-else class="w-full h-full flex items-center justify-center text-7xl">🏨</div>
        </div>
        <!-- Status badge overlay -->
        <div class="absolute top-4 right-4">
          <RoomStatusBadge :status="rooms.room.status" />
        </div>
      </div>

      <!-- Thumbnails -->
      <div v-if="rooms.room.images?.length > 1" class="flex gap-2 px-6 py-3 overflow-x-auto border-b border-slate-100">
        <img v-for="img in rooms.room.images" :key="img.id" :src="img.image_url"
          @click="activeImage = img.image_url"
          class="h-14 w-20 object-cover rounded-xl cursor-pointer border-2 transition shrink-0"
          :class="activeImage === img.image_url ? 'border-indigo-500' : 'border-transparent opacity-70 hover:opacity-100'" />
      </div>

      <div class="p-6">
        <!-- Header -->
        <div class="flex justify-between items-start mb-3">
          <div>
            <h1 class="text-2xl font-bold text-slate-800">Room {{ rooms.room.room_number }}</h1>
            <p class="text-slate-400 capitalize mt-0.5">{{ rooms.room.type }}</p>
          </div>
          <div class="text-right">
            <span class="text-3xl font-bold bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">
              {{ formatETB(rooms.room.price) }}
            </span>
            <span class="text-slate-400 text-sm">/night</span>
          </div>
        </div>

        <!-- Rating -->
        <div v-if="reviewStats.total" class="flex items-center gap-2 mb-4">
          <StarRating :model-value="reviewStats.average" />
          <span class="text-sm text-slate-500 font-medium">{{ reviewStats.average }}</span>
          <span class="text-sm text-slate-400">({{ reviewStats.total }} reviews)</span>
        </div>

        <p class="text-slate-600 leading-relaxed mb-6">{{ rooms.room.description || 'No description available.' }}</p>

        <!-- Availability Calendar -->
        <div class="border-t border-slate-100 pt-5 mb-5">
          <h2 class="font-semibold text-slate-700 mb-3 flex items-center gap-2">
            <span class="w-6 h-6 bg-indigo-100 rounded-lg flex items-center justify-center text-xs">📅</span>
            Availability
          </h2>
          <RoomAvailabilityCalendar :room-id="rooms.room.id" />
        </div>

        <!-- Booking Form -->
        <div v-if="auth.isLoggedIn && rooms.room.status === 'available'" class="border-t border-slate-100 pt-5">
          <BookingForm :room="rooms.room" @booked="onBooked" />
        </div>
        <div v-else-if="!auth.isLoggedIn" class="border-t border-slate-100 pt-5 text-center">
          <p class="text-slate-500 text-sm mb-3">Sign in to book this room</p>
          <RouterLink to="/login"
            class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl font-semibold text-sm transition">
            Login to Book
          </RouterLink>
        </div>
        <div v-else-if="rooms.room.status !== 'available'" class="border-t border-slate-100 pt-5 text-center">
          <p class="text-slate-400 text-sm">This room is currently not available for booking.</p>
        </div>
      </div>
    </div>

    <!-- Reviews Section -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
      <h2 class="font-bold text-slate-800 text-lg mb-5 flex items-center gap-2">
        <span class="text-xl">⭐</span> Guest Reviews
      </h2>

      <!-- Rating Breakdown -->
      <div v-if="reviewStats.total" class="mb-6 flex gap-8 items-center bg-slate-50 rounded-2xl p-5">
        <div class="text-center shrink-0">
          <p class="text-5xl font-bold bg-gradient-to-br from-indigo-600 to-violet-600 bg-clip-text text-transparent">
            {{ reviewStats.average }}
          </p>
          <StarRating :model-value="reviewStats.average" class="mt-2 justify-center" />
          <p class="text-xs text-slate-400 mt-1">{{ reviewStats.total }} reviews</p>
        </div>
        <div class="flex-1 space-y-2">
          <div v-for="n in [5,4,3,2,1]" :key="n" class="flex items-center gap-2 text-sm">
            <span class="w-3 text-slate-500 text-xs">{{ n }}</span>
            <span class="text-amber-400 text-xs">★</span>
            <div class="flex-1 bg-slate-200 rounded-full h-1.5">
              <div class="bg-amber-400 h-1.5 rounded-full transition-all"
                :style="{ width: reviewStats.total ? (reviewStats.breakdown[n] / reviewStats.total * 100) + '%' : '0%' }" />
            </div>
            <span class="text-slate-400 text-xs w-4">{{ reviewStats.breakdown?.[n] ?? 0 }}</span>
          </div>
        </div>
      </div>

      <!-- Review Form -->
      <div v-if="eligibleBooking" class="mb-6">
        <ReviewForm :booking-id="eligibleBooking.id" @submitted="onReviewSubmitted" />
      </div>

      <!-- Review List -->
      <div v-if="reviewList.length" class="space-y-4">
        <div v-for="review in reviewList" :key="review.id"
          class="border-b border-slate-100 pb-4 last:border-0">
          <div class="flex justify-between items-start">
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-400 to-violet-500 flex items-center justify-center text-white text-sm font-bold shrink-0">
                {{ (review.user?.name || 'G')[0].toUpperCase() }}
              </div>
              <div>
                <span class="font-semibold text-slate-700 text-sm">{{ review.user?.name }}</span>
                <p class="text-xs text-slate-400 mt-0.5">
                  {{ new Date(review.created_at).toLocaleDateString() }}
                  <span v-if="review.booking"> · stayed {{ review.booking.check_in }} – {{ review.booking.check_out }}</span>
                </p>
              </div>
            </div>
            <StarRating :model-value="review.rating" />
          </div>
          <p v-if="review.comment" class="text-slate-600 text-sm mt-3 ml-12">{{ review.comment }}</p>
        </div>
      </div>
      <div v-else class="text-center py-8 text-slate-400">
        <p class="text-3xl mb-2">💬</p>
        <p class="text-sm">No reviews yet. Be the first!</p>
      </div>
    </div>
  </div>

  <div v-else class="flex items-center justify-center py-20">
    <div class="text-center text-slate-400">
      <svg class="animate-spin h-8 w-8 mx-auto mb-3 text-indigo-400" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
      </svg>
      Loading room details...
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useRoomsStore } from '../stores/rooms'
import { useBookingsStore } from '../stores/bookings'
import { useAuthStore } from '../stores/auth'
import api from '../api/axios'
import RoomAvailabilityCalendar from '../components/RoomAvailabilityCalendar.vue'
import StarRating from '../components/StarRating.vue'
import ReviewForm from '../components/ReviewForm.vue'
import BookingForm from '../components/BookingForm.vue'
import RoomStatusBadge from '../components/RoomStatusBadge.vue'
import { formatETB } from '../utils/currency'

const route    = useRoute()
const router   = useRouter()
const rooms    = useRoomsStore()
const bookings = useBookingsStore()
const auth     = useAuthStore()

const activeImage  = ref(null)
const reviewList   = ref([])
const reviewStats  = ref({ total: 0, average: null, breakdown: {} })
const userBookings = ref([])

const eligibleBooking = computed(() => {
  if (!auth.isLoggedIn) return null
  return userBookings.value.find(
    b => b.room_id === rooms.room?.id && b.status === 'completed' && !b.review
  ) ?? null
})

onMounted(async () => {
  await rooms.fetchRoom(route.params.id)
  activeImage.value = rooms.room?.primary_image_url || rooms.room?.images?.[0]?.image_url || null
  await loadReviews()
  if (auth.isLoggedIn) await loadUserBookings()
})

async function loadReviews() {
  const { data } = await api.get(`/rooms/${route.params.id}/reviews`)
  reviewList.value  = data.reviews
  reviewStats.value = data.stats
}

async function loadUserBookings() {
  try {
    const { data } = await api.get('/bookings')
    userBookings.value = data.data ?? data
  } catch {}
}

function onReviewSubmitted() { loadReviews(); loadUserBookings() }
function onBooked(booking)   { router.push(`/bookings/${booking.id}`) }
</script>
