<template>
  <div>
    <!-- Page header -->
    <div class="mb-10">
      <div class="inline-flex items-center gap-2 bg-indigo-50 border border-indigo-100 rounded-full px-4 py-1.5 text-xs font-black uppercase tracking-widest text-indigo-600 mb-4">
        Accommodations
      </div>
      <h1 class="text-5xl font-black text-slate-900 leading-tight">Find Your<br>
        <span class="bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">Perfect Room</span>
      </h1>
      <p class="text-slate-500 mt-3 text-lg font-light">Browse and filter our available properties</p>
    </div>

    <!-- Search Panel -->
    <div class="relative bg-white rounded-3xl border border-slate-200/80 shadow-xl shadow-slate-200/40 p-7 mb-6 overflow-hidden">
      <!-- Accent top border -->
      <div class="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r from-indigo-500 via-violet-500 to-pink-500" />

      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-5">
        <div v-for="field in dateFields" :key="field.key" class="space-y-1.5">
          <label class="text-[11px] font-black uppercase tracking-[0.12em] text-slate-400 block">{{ field.label }}</label>
          <input v-model="filters[field.key]" :type="field.type" :min="field.min" :max="field.max" :placeholder="field.placeholder"
            class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 focus:bg-white transition-all placeholder:text-slate-300" />
        </div>
      </div>

      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-5">
        <div class="space-y-1.5">
          <label class="text-[11px] font-black uppercase tracking-[0.12em] text-slate-400 block">Room Type</label>
          <select v-model="filters.type"
            class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 focus:bg-white transition-all">
            <option value="">All Types</option>
            <option value="single">Single</option>
            <option value="double">Double</option>
            <option value="suite">Suite</option>
            <option value="deluxe">Deluxe</option>
          </select>
        </div>
        <div class="space-y-1.5">
          <label class="text-[11px] font-black uppercase tracking-[0.12em] text-slate-400 block">Min Price</label>
          <div class="relative">
            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">$</span>
            <input v-model.number="filters.price_min" type="number" min="0" placeholder="0"
              class="w-full border-2 border-slate-200 rounded-xl pl-8 pr-4 py-2.5 text-sm font-medium focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 focus:bg-white transition-all placeholder:text-slate-300" />
          </div>
        </div>
        <div class="space-y-1.5">
          <label class="text-[11px] font-black uppercase tracking-[0.12em] text-slate-400 block">Max Price</label>
          <div class="relative">
            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">$</span>
            <input v-model.number="filters.price_max" type="number" min="0" placeholder="Any"
              class="w-full border-2 border-slate-200 rounded-xl pl-8 pr-4 py-2.5 text-sm font-medium focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 focus:bg-white transition-all placeholder:text-slate-300" />
          </div>
        </div>
        <div class="space-y-1.5">
          <label class="text-[11px] font-black uppercase tracking-[0.12em] text-slate-400 block">Min Rating</label>
          <select v-model="filters.rating"
            class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 focus:bg-white transition-all">
            <option value="">Any Rating</option>
            <option value="4">4+ ★★★★</option>
            <option value="3">3+ ★★★</option>
            <option value="2">2+ ★★</option>
          </select>
        </div>
      </div>

      <!-- Amenities -->
      <div class="mb-5">
        <label class="text-[11px] font-black uppercase tracking-[0.12em] text-slate-400 block mb-3">Amenities</label>
        <div class="flex flex-wrap gap-2">
          <button v-for="a in amenityOptions" :key="a.value" type="button"
            @click="toggleAmenity(a.value)"
            :class="['px-4 py-2 rounded-xl text-xs font-bold border-2 transition-all duration-150 hover:scale-[1.03] active:scale-[0.97]',
              selectedAmenities.includes(a.value)
                ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white border-transparent shadow-md shadow-indigo-500/25'
                : 'bg-white text-slate-600 border-slate-200 hover:border-indigo-300 hover:text-indigo-600 hover:bg-indigo-50/50']">
            {{ a.icon }} {{ a.label }}
          </button>
        </div>
      </div>

      <!-- Sort + Actions -->
      <div class="flex flex-wrap items-center gap-3 pt-5 border-t border-slate-100">
        <div class="flex items-center gap-2.5">
          <label class="text-[11px] font-black uppercase tracking-[0.12em] text-slate-400">Sort by</label>
          <select v-model="filters.sort"
            class="border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium focus:outline-none focus:border-indigo-400 bg-slate-50 focus:bg-white transition-all">
            <option value="newest">Newest</option>
            <option value="price_asc">Price: Low → High</option>
            <option value="price_desc">Price: High → Low</option>
            <option value="rating_desc">Highest Rated</option>
          </select>
        </div>
        <div class="ml-auto flex gap-3">
          <button @click="resetFilters"
            class="px-5 py-2.5 rounded-xl text-sm font-bold text-slate-500 hover:text-slate-700 hover:bg-slate-100 transition-all border-2 border-slate-200 hover:border-slate-300">
            Reset
          </button>
          <button @click="runSearch(1)"
            class="relative overflow-hidden bg-gradient-to-r from-indigo-600 to-violet-600 text-white px-8 py-2.5 rounded-xl text-sm font-bold transition-all shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:scale-[1.02] active:scale-[0.98] group">
            <span class="relative z-10 flex items-center gap-2">
              Search Rooms
              <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </span>
            <div class="absolute inset-0 bg-gradient-to-r from-indigo-700 to-violet-700 opacity-0 group-hover:opacity-100 transition-opacity" />
          </button>
        </div>
      </div>
    </div>

    <!-- Active filter chips -->
    <div v-if="activeChips.length" class="flex flex-wrap gap-2 mb-5">
      <span v-for="chip in activeChips" :key="chip.key"
        class="flex items-center gap-1.5 bg-indigo-50 text-indigo-700 text-xs px-3 py-2 rounded-xl border border-indigo-200 font-bold">
        {{ chip.label }}
        <button @click="removeChip(chip.key)" class="hover:text-rose-500 transition-colors ml-0.5">✕</button>
      </span>
    </div>

    <!-- Results header -->
    <div class="flex justify-between items-center mb-5">
      <p class="text-sm text-slate-500 font-medium">
        <span class="font-black text-slate-900 text-base">
          {{ rooms.searchMeta?.total ?? rooms.rooms.length }}
        </span>
        rooms found
        <span v-if="nightCount" class="text-slate-400"> · {{ nightCount }} night{{ nightCount > 1 ? 's' : '' }}</span>
      </p>
    </div>

    <!-- Skeleton loading -->
    <div v-if="rooms.loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="i in 6" :key="i" class="bg-white rounded-3xl border border-slate-100 overflow-hidden animate-pulse">
        <div class="h-52 bg-gradient-to-br from-slate-100 to-slate-200" />
        <div class="p-5 space-y-3">
          <div class="h-4 bg-slate-100 rounded-xl w-1/2" />
          <div class="h-3 bg-slate-100 rounded-xl w-1/3" />
          <div class="h-3 bg-slate-100 rounded-xl w-3/4" />
          <div class="flex gap-2 mt-4">
            <div class="h-6 bg-slate-100 rounded-full w-16" />
            <div class="h-6 bg-slate-100 rounded-full w-16" />
          </div>
        </div>
      </div>
    </div>

    <!-- Empty state -->
    <div v-else-if="!rooms.rooms.length"
      class="text-center py-24 bg-white rounded-3xl border border-slate-100 shadow-sm">
      <div class="w-20 h-20 bg-slate-100 rounded-3xl flex items-center justify-center text-4xl mx-auto mb-5">🔍</div>
      <p class="font-black text-slate-800 text-xl mb-2">No rooms match your filters</p>
      <p class="text-slate-400 mb-6">Try adjusting your search criteria</p>
      <button @click="resetFilters"
        class="bg-gradient-to-r from-indigo-600 to-violet-600 text-white px-6 py-3 rounded-2xl font-bold text-sm hover:from-indigo-700 hover:to-violet-700 transition-all shadow-lg shadow-indigo-500/30 hover:scale-105 active:scale-95">
        Clear all filters
      </button>
    </div>

    <!-- Room grid -->
    <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <RoomCard v-for="room in rooms.rooms" :key="room.id" :room="room" :nights="nightCount" />
    </div>

    <!-- Pagination -->
    <div v-if="rooms.searchMeta && rooms.searchMeta.last_page > 1"
      class="flex justify-center gap-2 mt-10">
      <button v-for="p in rooms.searchMeta.last_page" :key="p"
        @click="runSearch(p)"
        :class="['w-10 h-10 rounded-2xl text-sm font-bold transition-all',
          p === rooms.searchMeta.current_page
            ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-500/30'
            : 'bg-white border-2 border-slate-100 text-slate-600 hover:border-indigo-300 hover:text-indigo-600 hover:scale-105']">
        {{ p }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoomsStore } from '../stores/rooms'
import RoomCard from '../components/RoomCard.vue'

const rooms = useRoomsStore()
const today = new Date().toISOString().split('T')[0]

const amenityOptions = [
  { value: 'wifi',      label: 'WiFi',      icon: '📶' },
  { value: 'pool',      label: 'Pool',      icon: '🏊' },
  { value: 'breakfast', label: 'Breakfast', icon: '🍳' },
  { value: 'parking',   label: 'Parking',   icon: '🅿️' },
  { value: 'gym',       label: 'Gym',       icon: '💪' },
  { value: 'spa',       label: 'Spa',       icon: '🧖' },
  { value: 'ac',        label: 'A/C',       icon: '❄️' },
  { value: 'tv',        label: 'TV',        icon: '📺' },
]

const dateFields = computed(() => [
  { key: 'check_in',  label: 'Check In',  type: 'date',   min: today },
  { key: 'check_out', label: 'Check Out', type: 'date',   min: filters.value.check_in || today },
  { key: 'adults',    label: 'Adults',    type: 'number', min: '1', max: '10', placeholder: '1' },
  { key: 'children',  label: 'Children',  type: 'number', min: '0', max: '10', placeholder: '0' },
])

const defaultFilters = () => ({
  check_in: '', check_out: '', adults: '', children: '',
  type: '', price_min: '', price_max: '', rating: '', sort: 'newest',
})

const filters           = ref(defaultFilters())
const selectedAmenities = ref([])

const nightCount = computed(() => {
  if (!filters.value.check_in || !filters.value.check_out) return null
  const diff = (new Date(filters.value.check_out) - new Date(filters.value.check_in)) / 86400000
  return diff > 0 ? diff : null
})

const activeChips = computed(() => {
  const chips = []
  if (filters.value.check_in)  chips.push({ key: 'check_in',  label: `In: ${filters.value.check_in}` })
  if (filters.value.check_out) chips.push({ key: 'check_out', label: `Out: ${filters.value.check_out}` })
  if (filters.value.type)      chips.push({ key: 'type',      label: `Type: ${filters.value.type}` })
  if (filters.value.adults)    chips.push({ key: 'adults',    label: `Adults: ${filters.value.adults}` })
  if (filters.value.price_min) chips.push({ key: 'price_min', label: `Min ETB ${filters.value.price_min}` })
  if (filters.value.price_max) chips.push({ key: 'price_max', label: `Max ETB ${filters.value.price_max}` })
  if (filters.value.rating)    chips.push({ key: 'rating',    label: `${filters.value.rating}+ ★` })
  selectedAmenities.value.forEach(a => {
    const opt = amenityOptions.find(o => o.value === a)
    if (opt) chips.push({ key: `amenity_${a}`, label: `${opt.icon} ${opt.label}` })
  })
  return chips
})

function toggleAmenity(val) {
  const idx = selectedAmenities.value.indexOf(val)
  idx === -1 ? selectedAmenities.value.push(val) : selectedAmenities.value.splice(idx, 1)
}

function removeChip(key) {
  if (key.startsWith('amenity_')) {
    selectedAmenities.value = selectedAmenities.value.filter(a => a !== key.replace('amenity_', ''))
  } else { filters.value[key] = '' }
  runSearch(1)
}

function resetFilters() {
  filters.value = defaultFilters()
  selectedAmenities.value = []
  rooms.fetchRooms()
}

function runSearch(page = 1) {
  const params = { ...filters.value, page }
  if (selectedAmenities.value.length) params.amenities = selectedAmenities.value.join(',')
  rooms.searchRooms(params)
}

onMounted(() => rooms.fetchRooms())
</script>
