<template>
  <div>
    <!-- Toolbar -->
    <div class="flex flex-wrap gap-3 items-center mb-4">
      <div class="relative flex-1 min-w-48">
        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">🔍</span>
        <input v-model="searchQuery" :placeholder="searchPlaceholder"
          class="w-full border border-slate-200 rounded-xl pl-9 pr-3 py-2.5 text-sm bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition" />
      </div>
      <slot name="filters" />
      <button v-if="exportable" @click="$emit('export')"
        class="flex items-center gap-1.5 border border-slate-200 text-slate-600 px-4 py-2.5 rounded-xl text-sm hover:bg-slate-50 transition font-medium">
        ⬇ Export CSV
      </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
      <div v-if="loading" class="p-12 text-center text-slate-400 text-sm">
        <svg class="animate-spin h-7 w-7 mx-auto mb-3 text-indigo-400" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
        </svg>
        Loading...
      </div>

      <div v-else-if="!filteredRows.length" class="p-14 text-center text-slate-400">
        <p class="text-4xl mb-3">📭</p>
        <p class="text-sm font-medium">{{ emptyMessage }}</p>
        <button v-if="searchQuery" @click="searchQuery = ''"
          class="mt-3 text-indigo-600 text-xs hover:underline font-medium">Clear search</button>
      </div>

      <table v-else class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-100">
          <tr>
            <th v-for="col in columns" :key="col.key"
              class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-widest text-slate-400 whitespace-nowrap"
              :class="[col.sortable ? 'cursor-pointer select-none hover:text-slate-600' : '', col.class ?? '']"
              @click="col.sortable && toggleSort(col.key)">
              {{ col.label }}
              <span v-if="col.sortable" class="ml-1 text-slate-300">
                {{ sortKey === col.key ? (sortDir === 'asc' ? '↑' : '↓') : '↕' }}
              </span>
            </th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(row, i) in paginatedRows" :key="row.id ?? i"
            class="border-t border-slate-50 hover:bg-slate-50/70 transition"
            :class="rowClass?.(row)"
            @click="$emit('row-click', row)">
            <td v-for="col in columns" :key="col.key" class="px-4 py-3.5" :class="col.tdClass ?? ''">
              <slot :name="`cell-${col.key}`" :row="row" :value="getCellValue(row, col)">
                {{ getCellValue(row, col) }}
              </slot>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Pagination footer -->
      <div v-if="!loading && totalPages > 1"
        class="flex items-center justify-between px-5 py-3.5 border-t border-slate-100 text-sm text-slate-500 bg-slate-50/50">
        <span class="text-xs text-slate-400">Showing {{ pageStart }}–{{ pageEnd }} of {{ filteredRows.length }}</span>
        <div class="flex gap-1">
          <button @click="currentPage--" :disabled="currentPage === 1"
            class="px-2.5 py-1.5 rounded-lg border border-slate-200 disabled:opacity-40 hover:bg-white transition text-xs">‹</button>
          <button v-for="p in visiblePages" :key="p" @click="currentPage = p"
            :class="['px-3 py-1.5 rounded-lg border text-xs font-medium transition',
              p === currentPage ? 'bg-indigo-600 text-white border-indigo-600' : 'border-slate-200 hover:bg-white']">
            {{ p }}
          </button>
          <button @click="currentPage++" :disabled="currentPage === totalPages"
            class="px-2.5 py-1.5 rounded-lg border border-slate-200 disabled:opacity-40 hover:bg-white transition text-xs">›</button>
        </div>
      </div>
    </div>

    <p v-if="!loading && filteredRows.length && totalPages <= 1" class="text-xs text-slate-400 mt-2 text-right">
      {{ filteredRows.length }} row{{ filteredRows.length !== 1 ? 's' : '' }}
    </p>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'

const props = defineProps({
  columns:           { type: Array,    required: true },
  rows:              { type: Array,    default: () => [] },
  loading:           { type: Boolean,  default: false },
  perPage:           { type: Number,   default: 15 },
  searchPlaceholder: { type: String,   default: 'Search...' },
  emptyMessage:      { type: String,   default: 'No records found.' },
  exportable:        { type: Boolean,  default: false },
  rowClass:          { type: Function, default: null },
  search:            { type: String,   default: '' },
})

const emit = defineEmits(['export', 'row-click', 'update:search'])

const internalSearch = ref(props.search)
const searchQuery = computed({
  get: () => internalSearch.value,
  set: (v) => { internalSearch.value = v; currentPage.value = 1; emit('update:search', v) },
})
watch(() => props.search, (v) => { internalSearch.value = v })

const sortKey = ref('')
const sortDir = ref('asc')

function toggleSort(key) {
  if (sortKey.value === key) sortDir.value = sortDir.value === 'asc' ? 'desc' : 'asc'
  else { sortKey.value = key; sortDir.value = 'asc' }
  currentPage.value = 1
}

function getCellValue(row, col) {
  const raw = col.key.split('.').reduce((o, k) => o?.[k], row)
  return col.format ? col.format(raw, row) : (raw ?? '—')
}

const searchableCols = computed(() => props.columns.filter((c) => c.searchable !== false))

const filteredRows = computed(() => {
  let rows = [...props.rows]
  const q = searchQuery.value.trim().toLowerCase()
  if (q) rows = rows.filter((row) =>
    searchableCols.value.some((col) => String(getCellValue(row, col)).toLowerCase().includes(q))
  )
  if (sortKey.value) {
    const dir = sortDir.value === 'asc' ? 1 : -1
    rows.sort((a, b) => {
      const av = getCellValue(a, { key: sortKey.value })
      const bv = getCellValue(b, { key: sortKey.value })
      if (av == null) return dir; if (bv == null) return -dir
      return av > bv ? dir : av < bv ? -dir : 0
    })
  }
  return rows
})

const currentPage = ref(1)
const totalPages  = computed(() => props.perPage > 0 ? Math.ceil(filteredRows.value.length / props.perPage) : 1)
const pageStart   = computed(() => (currentPage.value - 1) * props.perPage + 1)
const pageEnd     = computed(() => Math.min(currentPage.value * props.perPage, filteredRows.value.length))
const paginatedRows = computed(() => {
  if (props.perPage <= 0) return filteredRows.value
  return filteredRows.value.slice(pageStart.value - 1, pageEnd.value)
})

const visiblePages = computed(() => {
  const total = totalPages.value, cur = currentPage.value
  if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1)
  const start = Math.max(1, Math.min(cur - 3, total - 6))
  return Array.from({ length: Math.min(7, total) }, (_, i) => start + i)
})

watch(() => props.rows, () => { currentPage.value = 1 })
</script>
