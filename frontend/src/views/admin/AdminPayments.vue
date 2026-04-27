<template>
  <div class="space-y-6">
    <div>
      <h1 class="text-2xl font-black text-slate-900">Payments</h1>
      <p class="text-sm text-slate-400 mt-0.5 font-medium">Track and manage all transactions</p>
    </div>

    <!-- Pending confirmations -->
    <div v-if="pending.length" class="relative overflow-hidden bg-amber-50 border-2 border-amber-200 rounded-3xl p-6">
      <div class="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r from-amber-400 via-orange-400 to-amber-400" />
      <h2 class="font-black text-amber-800 mb-4 flex items-center gap-2.5 text-sm">
        <span class="w-7 h-7 bg-amber-200 rounded-xl flex items-center justify-center text-sm">⏳</span>
        Awaiting Confirmation
        <span class="ml-1 bg-amber-500 text-white text-xs rounded-full px-2 py-0.5 font-black">{{ pending.length }}</span>
      </h2>
      <div class="space-y-3">
        <div v-for="p in pending" :key="p.id"
          class="bg-white rounded-2xl p-4 flex justify-between items-center shadow-sm border border-amber-100 hover:border-amber-200 transition-colors">
          <div>
            <p class="font-bold text-slate-700 text-sm">{{ p.booking?.user?.name }} — Booking #{{ p.booking_id }}</p>
            <p class="text-slate-500 text-xs capitalize mt-0.5 flex items-center gap-1.5">
              <span>{{ methodIcon(p.method) }}</span>
              {{ p.method?.replace('_', ' ') }} · <span class="font-bold text-slate-700">{{ formatETB(p.amount) }}</span>
            </p>
            <p v-if="p.bank_reference" class="text-xs text-slate-400 mt-0.5 font-mono">Ref: {{ p.bank_reference }}</p>
          </div>
          <button @click="confirmPayment(p)"
            class="relative overflow-hidden bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-xs px-5 py-2.5 rounded-xl font-bold transition-all shadow-md shadow-emerald-500/30 hover:shadow-emerald-500/50 hover:scale-[1.02] active:scale-[0.98] group">
            <span class="relative z-10">Confirm</span>
            <div class="absolute inset-0 bg-gradient-to-r from-emerald-600 to-teal-700 opacity-0 group-hover:opacity-100 transition-opacity" />
          </button>
        </div>
      </div>
    </div>

    <!-- All payments table -->
    <DataTable
      :columns="columns"
      :rows="payments"
      :loading="loading"
      :per-page="20"
      search-placeholder="Search guest or room..."
      empty-message="No payments yet."
    >
      <template #cell-method="{ row }">
        <span class="flex items-center gap-1.5 capitalize text-slate-600">
          {{ methodIcon(row.method) }} {{ row.method?.replace('_', ' ') }}
        </span>
      </template>

      <template #cell-status="{ row }">
        <span :class="statusClass(row.status)"
          class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize">
          {{ row.status }}
        </span>
      </template>

      <template #cell-paid_at="{ row }">
        <span class="text-slate-500">{{ row.paid_at ? row.paid_at.slice(0, 10) : '—' }}</span>
      </template>

      <template #cell-actions="{ row }">
        <button v-if="row.status === 'paid'" @click="refundPayment(row)"
          class="text-rose-500 hover:text-rose-700 text-xs font-medium transition">Refund</button>
      </template>
    </DataTable>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '../../api/axios'
import DataTable from '../../components/DataTable.vue'
import { formatETB } from '../../utils/currency'

const payments = ref([])
const loading  = ref(false)

const pending = computed(() =>
  payments.value.filter((p) => p.status === 'pending' && ['cash', 'bank_transfer'].includes(p.method))
)

const columns = [
  { key: 'id',                       label: '#',       sortable: true,  searchable: false, tdClass: 'text-slate-400 text-xs' },
  { key: 'booking.user.name',        label: 'Guest',   sortable: true  },
  { key: 'booking.room.room_number', label: 'Room',    sortable: true  },
  { key: 'amount', label: 'Amount', sortable: true, format: (v) => formatETB(v), tdClass: 'font-semibold text-indigo-600' },
  { key: 'method',                   label: 'Method',  sortable: true  },
  { key: 'status',                   label: 'Status',  sortable: true  },
  { key: 'paid_at',                  label: 'Paid At', sortable: true,  searchable: false },
  { key: 'actions',                  label: 'Actions', searchable: false },
]

onMounted(async () => {
  loading.value = true
  try {
    const { data } = await api.get('/payments')
    payments.value = data
  } finally { loading.value = false }
})

async function confirmPayment(payment) {
  try {
    await api.post(`/payments/${payment.id}/confirm`)
    payment.status = 'paid'; payment.paid_at = new Date().toISOString()
  } catch (e) { alert(e.response?.data?.message || 'Failed to confirm') }
}

async function refundPayment(payment) {
  if (!confirm('Refund this payment and cancel the booking?')) return
  try {
    await api.post(`/payments/${payment.id}/refund`)
    payment.status = 'refunded'
  } catch (e) { alert(e.response?.data?.message || 'Failed to refund') }
}

function methodIcon(method) {
  return { credit_card: '💳', debit_card: '💳', paypal: '🅿️', bank_transfer: '🏦', cash: '💵', online: '🌐' }[method] ?? '💰'
}

function statusClass(status) {
  return {
    paid:      'bg-emerald-100 text-emerald-700',
    pending:   'bg-amber-100 text-amber-700',
    failed:    'bg-rose-100 text-rose-700',
    refunded:  'bg-slate-100 text-slate-600',
    cancelled: 'bg-rose-100 text-rose-600',
  }[status] ?? 'bg-slate-100 text-slate-600'
}
</script>
