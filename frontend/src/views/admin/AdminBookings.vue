<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-black text-slate-900">Bookings</h1>
        <p class="text-sm text-slate-400 mt-0.5 font-medium">Manage all guest reservations</p>
      </div>
      <button @click="exportCSV" :disabled="exporting"
        class="flex items-center gap-2 border-2 border-slate-200 hover:border-indigo-300 text-slate-600 hover:text-indigo-600 px-4 py-2.5 rounded-xl text-sm font-bold transition-all hover:bg-indigo-50 disabled:opacity-50">
        <svg v-if="!exporting" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
        <svg v-else class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/></svg>
        {{ exporting ? 'Exporting...' : 'Export CSV' }}
      </button>
    </div>

    <!-- Stats -->
    <div v-if="stats" class="grid grid-cols-2 sm:grid-cols-4 gap-4">
      <StatCard label="Total"     :value="stats.totals.total"     color="indigo" icon="📋" />
      <StatCard label="Confirmed" :value="stats.totals.confirmed" color="green"  icon="✅" />
      <StatCard label="Pending"   :value="stats.totals.pending"   color="yellow" icon="⏳" />
      <StatCard label="Cancelled" :value="stats.totals.cancelled" color="red"    icon="❌" />
    </div>

    <DataTable
      :columns="columns"
      :rows="bookings"
      :loading="loading"
      :per-page="15"
      search-placeholder="Search guest or room..."
      empty-message="No bookings found."
    >
      <template #filters>
        <select v-model="filters.status" @change="fetchBookings"
          class="border-2 border-slate-200 rounded-xl px-3 py-2.5 text-sm font-medium bg-slate-50 focus:bg-white focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 transition-all">
          <option value="">All Statuses</option>
          <option value="pending">Pending</option>
          <option value="confirmed">Confirmed</option>
          <option value="cancelled">Cancelled</option>
          <option value="completed">Completed</option>
        </select>
        <input v-model="filters.date_from" @change="fetchBookings" type="date"
          class="border-2 border-slate-200 rounded-xl px-3 py-2.5 text-sm font-medium bg-slate-50 focus:bg-white focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 transition-all" />
        <input v-model="filters.date_to" @change="fetchBookings" type="date"
          class="border-2 border-slate-200 rounded-xl px-3 py-2.5 text-sm font-medium bg-slate-50 focus:bg-white focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 transition-all" />
      </template>

      <template #cell-user.name="{ row }">
        <p class="font-semibold text-slate-700">{{ row.user?.name }}</p>
        <p class="text-xs text-slate-400">{{ row.user?.email }}</p>
      </template>

      <template #cell-room.room_number="{ row }">
        <p class="font-medium">{{ row.room?.room_number }}</p>
        <p class="text-xs text-slate-400 capitalize">{{ row.room?.type }}</p>
      </template>

      <template #cell-check_in="{ row }">
        <p class="font-medium">{{ row.check_in }}</p>
        <p class="text-xs text-slate-400">→ {{ row.check_out }}</p>
      </template>

      <template #cell-payment="{ row }">
        <span v-if="row.payment" :class="paymentClass(row.payment.status)"
          class="text-xs px-2.5 py-1 rounded-full font-semibold capitalize">
          {{ row.payment.method }}
        </span>
        <span v-else class="text-xs text-slate-400">Unpaid</span>
      </template>

      <template #cell-status="{ row }">
        <BookingStatusBadge :status="row.status" />
      </template>

      <template #cell-action="{ row }">
        <select @change="(e) => changeStatus(row, e.target.value)"
          class="border-2 border-slate-200 rounded-xl px-2.5 py-1.5 text-xs font-semibold bg-white focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500/10 transition-all cursor-pointer">
          <option value="">Change</option>
          <option value="confirmed">Confirm</option>
          <option value="cancelled">Cancel</option>
          <option value="completed">Complete</option>
        </select>
      </template>
    </DataTable>

    <!-- Pagination -->
    <div v-if="pagination.last_page > 1" class="flex justify-center gap-2 text-sm">
      <button v-for="p in pagination.last_page" :key="p" @click="goToPage(p)"
        :class="p === pagination.current_page
          ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-500/30'
          : 'bg-white text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 border-2 border-slate-200 hover:border-indigo-300'"
        class="w-10 h-10 rounded-xl font-bold transition-all hover:scale-105">
        {{ p }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import api from '../../api/axios'
import BookingStatusBadge from '../../components/BookingStatusBadge.vue'
import StatCard from '../../components/StatCard.vue'
import DataTable from '../../components/DataTable.vue'
import { formatETB } from '../../utils/currency'

const bookings   = ref([])
const stats      = ref(null)
const loading    = ref(false)
const exporting  = ref(false)
const pagination = reactive({ current_page: 1, last_page: 1, total: 0, per_page: 15 })
const filters    = reactive({ search: '', status: '', date_from: '', date_to: '', page: 1 })

const columns = [
  { key: 'id',               label: '#',       sortable: true,  searchable: false, tdClass: 'text-slate-400 text-xs' },
  { key: 'user.name',        label: 'Guest',   sortable: true  },
  { key: 'room.room_number', label: 'Room',    sortable: true  },
  { key: 'check_in',         label: 'Dates',   sortable: true  },
  { key: 'guests',           label: 'Guests',  sortable: true  },
  { key: 'total_price', label: 'Total', sortable: true, format: (v) => formatETB(v), tdClass: 'font-semibold text-indigo-600' },
  { key: 'payment',          label: 'Payment', searchable: false },
  { key: 'status',           label: 'Status',  sortable: true  },
  { key: 'action',           label: 'Action',  searchable: false },
]

async function fetchBookings() {
  loading.value = true
  try {
    const params = {}
    if (filters.search)    params.search    = filters.search
    if (filters.status)    params.status    = filters.status
    if (filters.date_from) params.date_from = filters.date_from
    if (filters.date_to)   params.date_to   = filters.date_to
    params.page = filters.page; params.per_page = pagination.per_page
    const { data } = await api.get('/admin/bookings', { params })
    bookings.value = data.data
    Object.assign(pagination, data.pagination)
  } finally { loading.value = false }
}

async function fetchStats() {
  const { data } = await api.get('/admin/bookings/stats')
  stats.value = data
}

async function changeStatus(booking, status) {
  if (!status) return
  try {
    await api.put(`/admin/bookings/${booking.id}/status`, { status })
    booking.status = status
  } catch (e) { alert(e.response?.data?.message || 'Failed to update status') }
}

function goToPage(page) { filters.page = page; fetchBookings() }

async function exportCSV() {
  exporting.value = true
  try {
    const params = {}
    if (filters.status)    params.status    = filters.status
    if (filters.date_from) params.date_from = filters.date_from
    if (filters.date_to)   params.date_to   = filters.date_to

    const { data, headers } = await api.get('/admin/bookings/export', {
      params,
      responseType: 'blob',
    })

    // If the response is JSON (error), parse and alert
    const contentType = headers['content-type'] || ''
    if (contentType.includes('application/json')) {
      const text = await data.text()
      const json = JSON.parse(text)
      alert(json.message || 'Export failed')
      return
    }

    const url  = URL.createObjectURL(new Blob([data], { type: 'text/csv' }))
    const link = document.createElement('a')
    link.href  = url
    link.setAttribute('download', `bookings-${new Date().toISOString().slice(0, 10)}.csv`)
    document.body.appendChild(link)
    link.click()
    link.remove()
    URL.revokeObjectURL(url)
  } catch (e) {
    alert('Export failed: ' + (e.response?.data?.message || e.message))
  } finally {
    exporting.value = false
  }
}

function paymentClass(status) {
  return {
    paid:     'bg-emerald-100 text-emerald-700',
    pending:  'bg-amber-100 text-amber-700',
    failed:   'bg-rose-100 text-rose-700',
    refunded: 'bg-slate-100 text-slate-600',
  }[status] || 'bg-slate-100 text-slate-600'
}

onMounted(() => { fetchBookings(); fetchStats() })
</script>
