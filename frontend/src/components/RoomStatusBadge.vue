<template>
  <span :class="badge.classes" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold capitalize">
    <span class="w-1.5 h-1.5 rounded-full" :class="badge.dot"></span>
    {{ status }}
  </span>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({ status: { type: String, required: true } })

const STATUS_MAP = {
  available:   { classes: 'bg-emerald-100 text-emerald-700', dot: 'bg-emerald-500' },
  booked:      { classes: 'bg-indigo-100 text-indigo-700',   dot: 'bg-indigo-500' },
  occupied:    { classes: 'bg-rose-100 text-rose-700',       dot: 'bg-rose-500' },
  maintenance: { classes: 'bg-amber-100 text-amber-700',     dot: 'bg-amber-500' },
  cleaning:    { classes: 'bg-violet-100 text-violet-700',   dot: 'bg-violet-500' },
}

const badge = computed(() => STATUS_MAP[props.status] ?? { classes: 'bg-slate-100 text-slate-600', dot: 'bg-slate-400' })
</script>
