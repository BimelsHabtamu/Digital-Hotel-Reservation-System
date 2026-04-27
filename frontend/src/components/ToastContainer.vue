<template>
  <Teleport to="body">
    <div class="fixed bottom-6 right-6 z-[9999] flex flex-col gap-3 pointer-events-none" aria-live="polite">
      <TransitionGroup name="toast">
        <div v-for="toast in notifications.toasts" :key="toast.id"
          class="flex items-start gap-3 px-5 py-4 rounded-2xl shadow-2xl text-sm max-w-sm pointer-events-auto cursor-pointer border backdrop-blur-xl"
          :class="toastClass(toast.type)"
          @click="notifications.dismiss(toast.id)"
          role="alert">
          <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 text-base"
            :class="iconBg(toast.type)">
            {{ toastIcon(toast.type) }}
          </div>
          <div class="flex-1 min-w-0 pt-0.5">
            <p class="font-bold text-xs uppercase tracking-widest mb-0.5 opacity-70">{{ toast.type }}</p>
            <p class="leading-snug font-medium">{{ toast.message }}</p>
          </div>
          <button @click.stop="notifications.dismiss(toast.id)"
            class="shrink-0 opacity-40 hover:opacity-100 text-xs mt-0.5 transition-opacity"
            aria-label="Dismiss">✕</button>
        </div>
      </TransitionGroup>
    </div>
  </Teleport>
</template>

<script setup>
import { useNotificationStore } from '../stores/notifications'
const notifications = useNotificationStore()

function toastClass(type) {
  return {
    success: 'bg-white/95 text-slate-800 border-emerald-200 shadow-emerald-500/10',
    error:   'bg-white/95 text-slate-800 border-rose-200 shadow-rose-500/10',
    warn:    'bg-white/95 text-slate-800 border-amber-200 shadow-amber-500/10',
    info:    'bg-white/95 text-slate-800 border-indigo-200 shadow-indigo-500/10',
  }[type] ?? 'bg-white/95 text-slate-800 border-slate-200'
}

function iconBg(type) {
  return {
    success: 'bg-emerald-100 text-emerald-600',
    error:   'bg-rose-100 text-rose-600',
    warn:    'bg-amber-100 text-amber-600',
    info:    'bg-indigo-100 text-indigo-600',
  }[type] ?? 'bg-slate-100 text-slate-600'
}

function toastIcon(type) {
  return { success: '✓', error: '✕', warn: '⚠', info: 'ℹ' }[type] ?? '•'
}
</script>

<style scoped>
.toast-enter-active  { transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1); }
.toast-leave-active  { transition: all 0.2s ease; }
.toast-enter-from    { opacity: 0; transform: translateX(100%) scale(0.9); }
.toast-leave-to      { opacity: 0; transform: translateX(100%) scale(0.9); }
.toast-move          { transition: transform 0.3s ease; }
</style>
