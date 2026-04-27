<template>
  <div class="inline-flex items-center gap-0.5" :title="`${modelValue} out of 5`">
    <button
      v-for="n in 5"
      :key="n"
      type="button"
      @click="interactive && emit('update:modelValue', n)"
      @mouseover="interactive && (hovered = n)"
      @mouseleave="interactive && (hovered = 0)"
      :class="[
        'text-xl leading-none transition-colors',
        interactive ? 'cursor-pointer hover:scale-110' : 'cursor-default',
        starColor(n),
      ]"
      :disabled="!interactive"
    >★</button>

    <span v-if="showLabel" class="ml-2 text-sm text-slate-500">
      {{ displayValue > 0 ? displayValue.toFixed(1) : 'No ratings' }}
      <span v-if="count !== undefined" class="text-slate-400">({{ count }})</span>
    </span>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
  modelValue:  { type: Number,  default: 0 },
  interactive: { type: Boolean, default: false },
  showLabel:   { type: Boolean, default: false },
  count:       { type: Number,  default: undefined },
})

const emit = defineEmits(['update:modelValue'])
const hovered = ref(0)
const displayValue = computed(() => props.modelValue)

function starColor(n) {
  const active = hovered.value || props.modelValue
  if (n <= Math.floor(active)) return 'text-amber-400'
  if (n <= active)              return 'text-amber-300'
  return props.interactive ? 'text-slate-200 hover:text-amber-300' : 'text-slate-200'
}
</script>
