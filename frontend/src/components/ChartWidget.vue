<template>
  <div class="bg-white rounded-xl shadow p-5">
    <div class="flex justify-between items-start mb-4">
      <div>
        <h3 class="font-semibold text-gray-800">{{ title }}</h3>
        <p v-if="subtitle" class="text-xs text-gray-400 mt-0.5">{{ subtitle }}</p>
      </div>
      <slot name="actions" />
    </div>

    <div v-if="loading" class="flex items-center justify-center h-48 text-gray-300">
      <svg class="animate-spin h-8 w-8" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
      </svg>
    </div>
    <div v-else-if="!hasData" class="flex items-center justify-center h-48 text-gray-300 text-sm">
      No data for this period
    </div>
    <canvas v-else ref="canvas" :style="{ height: height + 'px' }" />
  </div>
</template>

<script setup>
import { ref, watch, onMounted, onBeforeUnmount, computed } from 'vue'
import { Chart, registerables } from 'chart.js'

Chart.register(...registerables)

const props = defineProps({
  title:    { type: String, required: true },
  subtitle: { type: String, default: '' },
  type:     { type: String, default: 'line' },   // line | bar | doughnut
  labels:   { type: Array,  default: () => [] },
  datasets: { type: Array,  default: () => [] },
  options:  { type: Object, default: () => ({}) },
  loading:  { type: Boolean, default: false },
  height:   { type: Number, default: 220 },
})

const canvas  = ref(null)
let chartInst = null

const hasData = computed(() =>
  props.labels.length > 0 && props.datasets.some(d => d.data?.length > 0)
)

const defaultOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } },
    tooltip: { mode: 'index', intersect: false },
  },
  scales: props.type !== 'doughnut' ? {
    x: { grid: { display: false }, ticks: { font: { size: 11 } } },
    y: { grid: { color: '#f1f5f9' }, ticks: { font: { size: 11 } } },
  } : undefined,
}

function buildChart() {
  if (!canvas.value || !hasData.value) return
  if (chartInst) chartInst.destroy()
  chartInst = new Chart(canvas.value, {
    type: props.type,
    data: { labels: props.labels, datasets: props.datasets },
    options: { ...defaultOptions, ...props.options },
  })
}

watch([() => props.labels, () => props.datasets, () => props.loading], () => {
  if (!props.loading) setTimeout(buildChart, 0)
}, { deep: true })

onMounted(() => { if (!props.loading) buildChart() })
onBeforeUnmount(() => chartInst?.destroy())
</script>
