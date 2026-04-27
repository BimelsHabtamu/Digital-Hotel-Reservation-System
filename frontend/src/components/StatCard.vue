<template>
  <div class="relative overflow-hidden bg-white rounded-3xl border border-slate-100 shadow-sm hover:shadow-lg hover:shadow-indigo-500/5 hover:-translate-y-0.5 transition-all duration-300 p-6">
    <!-- Background gradient accent -->
    <div class="absolute top-0 right-0 w-24 h-24 rounded-full blur-2xl opacity-20 -translate-y-1/2 translate-x-1/2"
      :class="accentColor" />

    <div class="relative flex items-start justify-between">
      <div>
        <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-3">{{ label }}</p>
        <p class="text-3xl font-black" :class="valueClass">{{ value ?? 0 }}</p>
        <p v-if="sub" class="text-xs text-slate-400 mt-1 font-medium">{{ sub }}</p>
      </div>
      <div v-if="icon" class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl shrink-0"
        :class="iconBg">{{ icon }}</div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  label: String,
  value: [Number, String],
  sub:   String,
  color: { type: String, default: 'indigo' },
  icon:  { type: String, default: '' },
})

const COLOR_MAP = {
  indigo: { value: 'text-indigo-600',  icon: 'bg-indigo-50',  accent: 'bg-indigo-400' },
  blue:   { value: 'text-indigo-600',  icon: 'bg-indigo-50',  accent: 'bg-indigo-400' },
  green:  { value: 'text-emerald-600', icon: 'bg-emerald-50', accent: 'bg-emerald-400' },
  yellow: { value: 'text-amber-600',   icon: 'bg-amber-50',   accent: 'bg-amber-400' },
  red:    { value: 'text-rose-600',    icon: 'bg-rose-50',    accent: 'bg-rose-400' },
  purple: { value: 'text-violet-600',  icon: 'bg-violet-50',  accent: 'bg-violet-400' },
}

const c = computed(() => COLOR_MAP[props.color] ?? COLOR_MAP.indigo)
const valueClass  = computed(() => c.value.value)
const iconBg      = computed(() => c.value.icon)
const accentColor = computed(() => c.value.accent)
</script>
