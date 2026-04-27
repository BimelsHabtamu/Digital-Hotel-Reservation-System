<template>
  <div class="max-w-4xl mx-auto py-12 px-4 space-y-16">

    <!-- Hero -->
    <div class="text-center space-y-4">
      <div class="inline-flex items-center gap-2 bg-indigo-50 border border-indigo-100 text-indigo-600 text-xs font-bold uppercase tracking-widest px-4 py-2 rounded-full">
        {{ t('about.badge') }}
      </div>
      <h1 class="text-4xl font-black text-slate-900">{{ t('about.title') }} <span class="bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">{{ t('about.hotelName') }}</span></h1>
      <p class="text-slate-500 text-lg max-w-2xl mx-auto leading-relaxed">
        {{ t('about.desc') }}
      </p>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
      <div v-for="stat in stats" :key="stat.label"
        class="bg-white border border-slate-100 rounded-2xl p-6 text-center shadow-sm hover:shadow-md transition-shadow">
        <div class="text-3xl font-black bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">{{ stat.value }}</div>
        <div class="text-sm text-slate-500 font-medium mt-1">{{ stat.label }}</div>
      </div>
    </div>

    <!-- Mission -->
    <div class="grid md:grid-cols-2 gap-10 items-center">
      <div class="space-y-4">
        <h2 class="text-2xl font-black text-slate-900">{{ t('about.mission.title') }}</h2>
        <p class="text-slate-500 leading-relaxed">{{ t('about.mission.p1') }}</p>
        <p class="text-slate-500 leading-relaxed">{{ t('about.mission.p2') }}</p>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div v-for="value in values" :key="value.title"
          class="bg-gradient-to-br from-indigo-50 to-violet-50 border border-indigo-100/50 rounded-2xl p-5">
          <div class="text-2xl mb-2">{{ value.icon }}</div>
          <div class="font-bold text-slate-800 text-sm">{{ value.title }}</div>
          <div class="text-xs text-slate-500 mt-1">{{ value.desc }}</div>
        </div>
      </div>
    </div>

    <!-- Team -->
    <div class="space-y-8">
      <h2 class="text-2xl font-black text-slate-900 text-center">{{ t('about.team.title') }}</h2>
      <div class="grid md:grid-cols-3 gap-6">
        <div v-for="member in team" :key="member.name"
          class="bg-white border border-slate-100 rounded-2xl p-6 text-center shadow-sm hover:shadow-md transition-all hover:-translate-y-0.5">
          <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-white text-xl font-black mx-auto mb-4 shadow-lg shadow-indigo-500/30">
            {{ member.name[0] }}
          </div>
          <div class="font-bold text-slate-900">{{ member.name }}</div>
          <div class="text-sm text-indigo-600 font-semibold mt-0.5">{{ member.role }}</div>
          <div class="text-xs text-slate-400 mt-2 leading-relaxed">{{ member.bio }}</div>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useI18n } from 'vue-i18n'
import api from '../api/axios'

const { t } = useI18n()
const raw = ref({ guests: 0, rooms: 0, rating: 0, bookings: 0 })

onMounted(async () => {
  try {
    const { data } = await api.get('/stats')
    raw.value = data
  } catch {}
})

const stats = computed(() => [
  { value: raw.value.rooms    > 0 ? raw.value.rooms + ''       : '—', label: t('about.stats.luxuryRooms')   },
  { value: raw.value.guests   > 0 ? raw.value.guests + '+'     : '—', label: t('about.stats.happyGuests')   },
  { value: raw.value.bookings > 0 ? raw.value.bookings + '+'   : '—', label: t('about.stats.totalBookings') },
  { value: raw.value.rating   > 0 ? raw.value.rating + '★'     : '—', label: t('about.stats.avgRating')     },
])

const values = computed(() => [
  { icon: '🏆', title: t('about.values.excellence'),  desc: t('about.values.excellenceDesc')  },
  { icon: '🤝', title: t('about.values.hospitality'), desc: t('about.values.hospitalityDesc') },
  { icon: '🌿', title: t('about.values.comfort'),     desc: t('about.values.comfortDesc')     },
  { icon: '🔒', title: t('about.values.trust'),       desc: t('about.values.trustDesc')       },
])

const team = computed(() => [
  { name: 'Bimels Habtamu', role: t('about.team.roles.gm'),    bio: t('about.team.bios.bimels') },
  { name: 'Semre Demssie',  role: t('about.team.roles.ops'),   bio: t('about.team.bios.semre')  },
  { name: 'Yonas Bekele',   role: t('about.team.roles.guest'), bio: t('about.team.bios.yonas')  },
])
</script>
