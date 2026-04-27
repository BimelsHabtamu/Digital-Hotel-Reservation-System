<template>
  <div class="space-y-6">
    <div class="flex justify-between items-center">
      <h1 class="text-xl font-bold text-slate-800">Analytics & Reports</h1>
      <div class="flex gap-2">
        <button v-for="preset in datePresets" :key="preset.label"
          @click="applyPreset(preset)"
          :class="['px-3 py-2 rounded-xl text-xs font-semibold transition border',
            activePreset === preset.label
              ? 'bg-indigo-600 text-white border-indigo-600'
              : 'bg-white text-slate-500 border-slate-200 hover:border-indigo-300 hover:text-indigo-600']">
          {{ preset.label }}
        </button>
      </div>
    </div>

    <!-- Date range controls -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-wrap gap-4 items-end">
      <div>
        <label class="text-xs font-semibold uppercase tracking-widest text-slate-400 block mb-1.5">From</label>
        <input v-model="filters.from" type="date"
          class="border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition" />
      </div>
      <div>
        <label class="text-xs font-semibold uppercase tracking-widest text-slate-400 block mb-1.5">To</label>
        <input v-model="filters.to" type="date"
          class="border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition" />
      </div>
      <div>
        <label class="text-xs font-semibold uppercase tracking-widest text-slate-400 block mb-1.5">Group By</label>
        <select v-model="filters.group_by"
          class="border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
          <option value="day">Day</option>
          <option value="month">Month</option>
          <option value="year">Year</option>
        </select>
      </div>
      <button @click="loadAll"
        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl text-sm font-semibold transition">
        Apply
      </button>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div v-for="kpi in kpis" :key="kpi.label"
        class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">{{ kpi.label }}</p>
        <p class="text-2xl font-bold mt-1.5" :class="kpi.color">{{ kpi.value }}</p>
        <p class="text-xs text-slate-400 mt-0.5">{{ kpi.sub }}</p>
      </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
      <ChartWidget title="Occupancy Rate" :subtitle="`${filters.from} → ${filters.to}`"
        type="line" :labels="occupancy.labels" :datasets="occupancy.datasets" :loading="loading.occupancy">
        <template #actions>
          <button @click="exportReport('occupancy')" class="text-xs text-indigo-600 hover:underline font-medium">⬇ CSV</button>
        </template>
      </ChartWidget>
      <ChartWidget title="Revenue" :subtitle="`${filters.from} → ${filters.to}`"
        type="line" :labels="revenue.labels" :datasets="revenue.datasets" :loading="loading.revenue">
        <template #actions>
          <button @click="exportReport('revenue')" class="text-xs text-indigo-600 hover:underline font-medium">⬇ CSV</button>
        </template>
      </ChartWidget>
    </div>

    <!-- Charts Row 2 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
      <ChartWidget title="Most Booked Rooms" subtitle="Top 10 by confirmed bookings"
        type="bar" :labels="popularRooms.labels" :datasets="popularRooms.datasets"
        :loading="loading.popularRooms" :options="barOptions">
        <template #actions>
          <button @click="exportReport('popular-rooms')" class="text-xs text-indigo-600 hover:underline font-medium">⬇ CSV</button>
        </template>
      </ChartWidget>
      <ChartWidget title="Cancellation Rate" :subtitle="`${filters.from} → ${filters.to}`"
        type="bar" :labels="cancellations.labels" :datasets="cancellations.datasets"
        :loading="loading.cancellations" :options="dualAxisOptions">
        <template #actions>
          <button @click="exportReport('cancellations')" class="text-xs text-indigo-600 hover:underline font-medium">⬇ CSV</button>
        </template>
      </ChartWidget>
    </div>

    <!-- Revenue by Method + Room Performance -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
      <ChartWidget title="Revenue by Payment Method" type="doughnut"
        :labels="revenueByMethod.labels" :datasets="revenueByMethod.datasets"
        :loading="loading.revenue" :height="200" />

      <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <h3 class="font-semibold text-slate-800 mb-4">Room Performance</h3>
        <div v-if="loading.popularRooms" class="text-center py-8 text-slate-400 text-sm">Loading...</div>
        <table v-else class="w-full text-sm">
          <thead>
            <tr class="text-left text-xs font-semibold uppercase tracking-widest text-slate-400 border-b border-slate-100">
              <th class="pb-3">Room</th>
              <th class="pb-3">Type</th>
              <th class="pb-3 text-right">Bookings</th>
              <th class="pb-3 text-right">Revenue</th>
              <th class="pb-3 text-right">Avg Stay</th>
              <th class="pb-3 text-right">Rating</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="r in popularRooms.rooms" :key="r.id"
              class="border-b border-slate-50 last:border-0 hover:bg-slate-50/70 transition">
              <td class="py-3 font-semibold text-slate-700">{{ r.room_number }}</td>
              <td class="py-3 capitalize text-slate-500">{{ r.type }}</td>
              <td class="py-3 text-right font-medium">{{ r.confirmed_bookings }}</td>
              <td class="py-3 text-right text-emerald-600 font-semibold">{{ formatETB(r.total_revenue) }}</td>
              <td class="py-3 text-right text-slate-500">{{ r.avg_stay_nights }}d</td>
              <td class="py-3 text-right">
                <span v-if="r.avg_rating" class="text-amber-500 font-medium">★ {{ r.avg_rating }}</span>
                <span v-else class="text-slate-300">—</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Booking Status Breakdown -->
    <div v-if="cancellations.summary" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
      <h3 class="font-semibold text-slate-800 mb-4">Booking Status Breakdown</h3>
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="text-center p-4 bg-slate-50 rounded-xl">
          <p class="text-2xl font-bold text-slate-700">{{ cancellations.summary.total_bookings }}</p>
          <p class="text-xs text-slate-400 mt-1 font-medium">Total Bookings</p>
        </div>
        <div class="text-center p-4 bg-emerald-50 rounded-xl">
          <p class="text-2xl font-bold text-emerald-600">{{ cancellations.summary.total_confirmed }}</p>
          <p class="text-xs text-slate-400 mt-1 font-medium">Confirmed</p>
        </div>
        <div class="text-center p-4 bg-indigo-50 rounded-xl">
          <p class="text-2xl font-bold text-indigo-600">{{ cancellations.summary.total_completed }}</p>
          <p class="text-xs text-slate-400 mt-1 font-medium">Completed</p>
        </div>
        <div class="text-center p-4 bg-rose-50 rounded-xl">
          <p class="text-2xl font-bold text-rose-500">{{ cancellations.summary.overall_rate }}%</p>
          <p class="text-xs text-slate-400 mt-1 font-medium">Cancel Rate</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import api from '../../api/axios'
import ChartWidget from '../../components/ChartWidget.vue'
import { formatETB } from '../../utils/currency'

const filters = reactive({
  from:     new Date(new Date().getFullYear(), new Date().getMonth(), 1).toISOString().split('T')[0],
  to:       new Date().toISOString().split('T')[0],
  group_by: 'day',
})

const loading      = reactive({ occupancy: false, revenue: false, popularRooms: false, cancellations: false })
const occupancy    = reactive({ labels: [], datasets: [], summary: null })
const revenue      = reactive({ labels: [], datasets: [], summary: null })
const popularRooms = reactive({ labels: [], datasets: [], rooms: [], summary: null })
const cancellations = reactive({ labels: [], datasets: [], summary: null })
const activePreset = ref('This Month')

const datePresets = [
  { label: 'This Month',   from: () => new Date(new Date().getFullYear(), new Date().getMonth(), 1).toISOString().split('T')[0], to: () => new Date().toISOString().split('T')[0], group_by: 'day' },
  { label: 'Last 3 Months', from: () => new Date(new Date().setMonth(new Date().getMonth() - 3)).toISOString().split('T')[0], to: () => new Date().toISOString().split('T')[0], group_by: 'month' },
  { label: 'This Year',    from: () => `${new Date().getFullYear()}-01-01`, to: () => new Date().toISOString().split('T')[0], group_by: 'month' },
  { label: 'All Time',     from: () => '2020-01-01', to: () => new Date().toISOString().split('T')[0], group_by: 'year' },
]

function applyPreset(preset) {
  activePreset.value = preset.label
  filters.from = preset.from(); filters.to = preset.to(); filters.group_by = preset.group_by
  loadAll()
}

const kpis = computed(() => [
  { label: 'Total Revenue',  value: revenue.summary ? formatETB(revenue.summary.total_revenue) : '—', sub: revenue.summary ? `${revenue.summary.total_transactions} transactions` : '', color: 'text-emerald-600' },
  { label: 'Avg Occupancy',  value: occupancy.summary ? `${occupancy.summary.avg_occupancy}%` : '—', sub: occupancy.summary ? `${occupancy.summary.total_bookings} bookings` : '', color: 'text-indigo-600' },
  { label: 'Cancel Rate',    value: cancellations.summary ? `${cancellations.summary.overall_rate}%` : '—', sub: cancellations.summary ? `${cancellations.summary.total_cancelled} cancelled` : '', color: 'text-rose-500' },
  { label: 'Top Room',       value: popularRooms.summary?.top_room ?? '—', sub: popularRooms.rooms[0] ? `${popularRooms.rooms[0].confirmed_bookings} bookings` : '', color: 'text-violet-600' },
])

const revenueByMethod = computed(() => {
  const methods = revenue.summary?.by_method ?? []
  const palette = ['rgba(99,102,241,0.8)', 'rgba(16,185,129,0.8)', 'rgba(245,158,11,0.8)', 'rgba(239,68,68,0.8)', 'rgba(139,92,246,0.8)', 'rgba(236,72,153,0.8)']
  return {
    labels:   methods.map(m => m.method?.replace('_', ' ') ?? 'unknown'),
    datasets: [{ data: methods.map(m => parseFloat(m.total)), backgroundColor: methods.map((_, i) => palette[i % palette.length]), borderWidth: 0 }],
  }
})

const barOptions = { plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { grid: { color: '#f1f5f9' } } } }
const dualAxisOptions = { scales: { count: { type: 'linear', position: 'left', grid: { color: '#f1f5f9' } }, rate: { type: 'linear', position: 'right', grid: { display: false }, max: 100, ticks: { callback: v => v + '%' } } } }

async function loadOccupancy() {
  loading.occupancy = true
  try { const { data } = await api.get('/admin/reports/occupancy', { params: filters }); occupancy.labels = data.labels; occupancy.datasets = data.datasets; occupancy.summary = data.summary }
  finally { loading.occupancy = false }
}
async function loadRevenue() {
  loading.revenue = true
  try { const { data } = await api.get('/admin/reports/revenue', { params: filters }); revenue.labels = data.labels; revenue.datasets = data.datasets; revenue.summary = data.summary }
  finally { loading.revenue = false }
}
async function loadPopularRooms() {
  loading.popularRooms = true
  try { const { data } = await api.get('/admin/reports/popular-rooms', { params: filters }); popularRooms.labels = data.labels; popularRooms.datasets = data.datasets; popularRooms.rooms = data.rooms ?? []; popularRooms.summary = data.summary }
  finally { loading.popularRooms = false }
}
async function loadCancellations() {
  loading.cancellations = true
  try { const { data } = await api.get('/admin/reports/cancellations', { params: filters }); cancellations.labels = data.labels; cancellations.datasets = data.datasets; cancellations.summary = data.summary }
  finally { loading.cancellations = false }
}

function loadAll() { loadOccupancy(); loadRevenue(); loadPopularRooms(); loadCancellations() }

async function exportReport(type) {
  const params = new URLSearchParams({ ...filters, export: 1 })
  const { data } = await api.get(`/admin/reports/${type}?${params}`, { responseType: 'blob' })
  const url = URL.createObjectURL(new Blob([data]))
  const link = document.createElement('a')
  link.href = url; link.download = `${type}-${filters.from}-${filters.to}.csv`; link.click()
  URL.revokeObjectURL(url)
}

onMounted(loadAll)
</script>
