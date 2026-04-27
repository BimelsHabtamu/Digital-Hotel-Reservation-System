<template>
  <span :class="badge" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold capitalize">
    {{ status }}
  </span>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({ status: { type: String, required: true } })

const MAP = {
  pending:   'bg-amber-100 text-amber-700',
  confirmed: 'bg-emerald-100 text-emerald-700',
  cancelled: 'bg-rose-100 text-rose-700',
  completed: 'bg-indigo-100 text-indigo-700',
}

const badge = computed(() => MAP[props.status] ?? 'bg-slate-100 text-slate-600')
</script>
