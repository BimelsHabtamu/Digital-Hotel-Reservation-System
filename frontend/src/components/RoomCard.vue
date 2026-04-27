<template>
  <div class="group relative bg-white rounded-3xl overflow-hidden border border-slate-200/60 hover:border-transparent hover:shadow-2xl hover:shadow-indigo-500/10 hover:-translate-y-2 transition-all duration-400"
    :class="compact ? 'flex gap-3 p-3' : ''">

    <!-- Image container -->
    <div :class="compact ? 'w-24 h-20 shrink-0 rounded-2xl overflow-hidden bg-slate-100' : 'h-56 bg-slate-100 overflow-hidden relative'">
      <img v-if="room.primary_image_url" :src="room.primary_image_url" :alt="`Room ${room.room_number}`"
        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out" />
      <img v-else :src="defaultImage" :alt="`Room ${room.room_number}`"
        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out" />

      <template v-if="!compact">
        <!-- Gradient overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-black/10 to-transparent" />
        <!-- Hover overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-indigo-900/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-400" />

        <!-- Status badge top-left -->
        <div class="absolute top-3 left-3">
          <RoomStatusBadge :status="room.status" />
        </div>

        <!-- Type badge top-right -->
        <div class="absolute top-3 right-3 bg-black/40 backdrop-blur-sm text-white text-xs font-bold px-2.5 py-1 rounded-lg capitalize">
          {{ room.type }}
        </div>

        <!-- Price badge bottom - slides up on hover -->
        <div class="absolute bottom-3 right-3 bg-white rounded-xl px-3 py-1.5 shadow-lg translate-y-1 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
          <span class="font-black text-transparent bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-sm">{{ formatETB(room.price) }}</span>
          <span class="text-slate-400 text-xs">/night</span>
        </div>
      </template>
    </div>

    <!-- Content -->
    <div :class="compact ? 'flex-1 min-w-0' : 'p-5'">
      <div class="flex justify-between items-start mb-2">
        <div>
          <h3 class="font-black text-slate-900 leading-tight" :class="compact ? 'text-sm' : 'text-lg'">
            Room {{ room.room_number }}
          </h3>
          <p v-if="compact" class="text-xs text-slate-400 capitalize font-semibold mt-0.5">{{ room.type }}</p>
        </div>
        <RoomStatusBadge v-if="compact" :status="room.status" />
      </div>

      <!-- Rating -->
      <div v-if="room.reviews_avg_rating" class="flex items-center gap-1.5 mb-3">
        <StarRating :model-value="parseFloat(room.reviews_avg_rating)" />
        <span class="text-xs text-slate-400 font-semibold">({{ room.reviews_count }})</span>
      </div>

      <!-- Description -->
      <p v-if="!compact" class="text-sm text-slate-500 mb-4 line-clamp-2 leading-relaxed">
        {{ room.description || 'Comfortable room with modern amenities and premium furnishings.' }}
      </p>

      <!-- Amenity chips -->
      <div v-if="!compact && room.amenities?.length" class="flex flex-wrap gap-1.5 mb-4">
        <span v-for="a in room.amenities.slice(0, 3)" :key="a"
          class="text-xs bg-indigo-50 text-indigo-600 px-2.5 py-1 rounded-lg font-bold border border-indigo-100/80">
          {{ amenityLabel(a) }}
        </span>
        <span v-if="room.amenities.length > 3"
          class="text-xs bg-slate-50 text-slate-500 px-2.5 py-1 rounded-lg font-bold border border-slate-100">
          +{{ room.amenities.length - 3 }}
        </span>
      </div>

      <!-- Price + CTA -->
      <div class="flex justify-between items-center">
        <div v-if="!compact">
          <div class="flex items-baseline gap-1">
            <span class="font-black text-2xl text-transparent bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text">{{ formatETB(room.price) }}</span>
            <span class="text-slate-400 text-xs font-medium">/night</span>
          </div>
          <span v-if="nights" class="text-xs text-slate-400 font-semibold">{{ formatETB(room.price * nights) }} total</span>
        </div>
        <div v-else>
          <span class="font-black text-indigo-600 text-sm">{{ formatETB(room.price) }}</span>
          <span class="text-slate-400 text-xs">/night</span>
        </div>

        <RouterLink :to="`/rooms/${room.id}`"
          class="relative overflow-hidden bg-gradient-to-r from-indigo-600 to-violet-600 text-white text-xs px-5 py-2.5 rounded-xl font-bold shadow-md shadow-indigo-500/25 hover:shadow-indigo-500/50 hover:scale-[1.04] active:scale-[0.97] transition-all flex items-center gap-1.5 group/btn">
          <span class="relative z-10 flex items-center gap-1.5">
            View
            <svg class="w-3.5 h-3.5 group-hover/btn:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
          </span>
          <div class="absolute inset-0 bg-gradient-to-r from-indigo-700 to-violet-700 opacity-0 group-hover/btn:opacity-100 transition-opacity" />
        </RouterLink>
      </div>
    </div>
  </div>
</template>

<script setup>
import RoomStatusBadge from './RoomStatusBadge.vue'
import StarRating from './StarRating.vue'
import { formatETB } from '../utils/currency'
import { computed } from 'vue'

const props = defineProps({
  room:    { type: Object,  required: true },
  nights:  { type: Number,  default: null },
  compact: { type: Boolean, default: false },
})

const ROOM_IMAGES = {
  single:  '/image/room-single.jpg',
  double:  '/image/room-double.jpg',
  suite:   '/image/room-suite.jpg',
  deluxe:  '/image/room-deluxe.jpg',
}

const defaultImage = computed(() =>
  ROOM_IMAGES[props.room.type] ?? '/image/room-default.jpg'
)

const AMENITY_LABELS = {
  wifi: '📶 WiFi', pool: '🏊 Pool', breakfast: '🍳 Breakfast',
  parking: '🅿️ Parking', gym: '💪 Gym', spa: '🧖 Spa',
  ac: '❄️ A/C', tv: '📺 TV',
}

function amenityLabel(slug) { return AMENITY_LABELS[slug] ?? slug }
</script>
