<template>
  <div class="bg-white rounded-xl border p-4 select-none">
    <!-- Header -->
    <div class="flex items-center justify-between mb-4">
      <button @click="prevMonth" class="p-1 rounded hover:bg-gray-100 text-gray-600">&#8249;</button>
      <span class="font-semibold text-gray-800">{{ monthName }}</span>
      <button @click="nextMonth" class="p-1 rounded hover:bg-gray-100 text-gray-600">&#8250;</button>
    </div>

    <!-- Weekday headers -->
    <div class="grid grid-cols-7 mb-1">
      <div v-for="d in WEEKDAYS" :key="d" class="text-center text-xs font-medium text-gray-400 py-1">
        {{ d }}
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="py-8 text-center text-gray-400 text-sm">Loading...</div>

    <!-- Days grid -->
    <div v-else class="grid grid-cols-7 gap-1">
      <!-- Empty cells before first day -->
      <div v-for="n in firstWeekday" :key="'e' + n" />

      <!-- Day cells -->
      <div
        v-for="day in days"
        :key="day.date"
        :title="day.date"
        :class="[
          'aspect-square flex items-center justify-center rounded-lg text-sm font-medium transition cursor-default',
          dayClass(day),
        ]"
      >
        {{ day.day }}
      </div>
    </div>

    <!-- Legend -->
    <div class="flex items-center gap-4 mt-4 text-xs text-gray-500">
      <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-sm bg-green-100 inline-block"></span> Available</span>
      <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-sm bg-red-400 inline-block"></span> Booked</span>
      <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-sm bg-gray-300 inline-block"></span> Blocked</span>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import api from '../api/axios'

const props = defineProps({
  roomId: { type: [Number, String], required: true },
})

const WEEKDAYS = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']

const today      = new Date()
const year       = ref(today.getFullYear())
const month      = ref(today.getMonth() + 1) // 1-based
const days       = ref([])
const monthName  = ref('')
const loading    = ref(false)

// Pad month to "YYYY-MM"
const monthParam = computed(() =>
  `${year.value}-${String(month.value).padStart(2, '0')}`
)

// Which weekday does the 1st fall on?
const firstWeekday = computed(() => {
  if (!days.value.length) return 0
  return days.value[0].weekday
})

async function fetchAvailability() {
  loading.value = true
  try {
    const { data } = await api.get(`/rooms/${props.roomId}/availability`, {
      params: { month: monthParam.value },
    })
    days.value      = data.days
    monthName.value = data.month_name
  } catch {
    days.value = []
  } finally {
    loading.value = false
  }
}

function prevMonth() {
  if (month.value === 1) { month.value = 12; year.value-- }
  else month.value--
}

function nextMonth() {
  if (month.value === 12) { month.value = 1; year.value++ }
  else month.value++
}

function dayClass(day) {
  const isToday = day.date === today.toISOString().slice(0, 10)
  const base = isToday ? 'ring-2 ring-blue-400 ' : ''

  if (day.status === 'booked')    return base + 'bg-red-400 text-white cursor-not-allowed'
  if (day.status === 'blocked')   return base + 'bg-gray-200 text-gray-400 cursor-not-allowed'
  return base + 'bg-green-50 text-green-800 hover:bg-green-100'
}

watch(monthParam, fetchAvailability)
onMounted(fetchAvailability)
</script>
