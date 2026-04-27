<template>
  <div class="relative" ref="el">
    <button @click="open = !open"
      class="flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold transition-all"
      :class="dark
        ? 'text-slate-300 hover:text-white hover:bg-white/10'
        : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50'">
      <span class="text-base leading-none">{{ current.flag }}</span>
      <span class="hidden sm:block">{{ current.label }}</span>
      <svg class="w-3 h-3 transition-transform" :class="open ? 'rotate-180' : ''"
        fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
      </svg>
    </button>

    <Transition
      enter-active-class="transition duration-150 ease-out"
      enter-from-class="opacity-0 scale-95 -translate-y-1"
      enter-to-class="opacity-100 scale-100 translate-y-0"
      leave-active-class="transition duration-100 ease-in"
      leave-from-class="opacity-100 scale-100 translate-y-0"
      leave-to-class="opacity-0 scale-95 -translate-y-1">
      <div v-if="open"
        class="absolute right-0 top-full mt-2 w-44 rounded-2xl shadow-xl overflow-hidden z-50 border"
        :class="dark
          ? 'bg-[#0d1117] border-white/10 shadow-black/50'
          : 'bg-white border-slate-100 shadow-slate-200/80'">
        <button v-for="lang in langs" :key="lang.code"
          @click="select(lang.code)"
          class="flex items-center gap-3 w-full px-4 py-2.5 text-sm font-semibold transition-colors"
          :class="[
            locale === lang.code
              ? (dark ? 'text-indigo-400 bg-indigo-500/10' : 'text-indigo-600 bg-indigo-50')
              : (dark ? 'text-slate-300 hover:text-white hover:bg-white/8' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50')
          ]">
          <span class="text-base">{{ lang.flag }}</span>
          {{ lang.label }}
          <svg v-if="locale === lang.code" class="w-3.5 h-3.5 ml-auto text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
          </svg>
        </button>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useI18n } from 'vue-i18n'

const props = defineProps({
  dark: { type: Boolean, default: false },
})

const { locale } = useI18n()
const open = ref(false)
const el   = ref(null)

const langs = [
  { code: 'en', label: 'English',      flag: '🇬🇧' },
  { code: 'am', label: 'አማርኛ',         flag: '🇪🇹' },
  { code: 'om', label: 'Afaan Oromo',  flag: '🇪🇹' },
]

const current = computed(() => langs.find(l => l.code === locale.value) ?? langs[0])

function select(code) {
  locale.value = code
  localStorage.setItem('lang', code)
  open.value = false
}

function onClickOutside(e) {
  if (el.value && !el.value.contains(e.target)) open.value = false
}

onMounted(() => document.addEventListener('mousedown', onClickOutside))
onUnmounted(() => document.removeEventListener('mousedown', onClickOutside))
</script>
