<template>
  <div class="min-h-[85vh] flex items-center justify-center -mx-4 sm:-mx-6 lg:-mx-8 px-4 relative overflow-hidden">
    <div class="absolute inset-0 bg-[#020817]" />
    <div class="absolute inset-0 bg-gradient-to-br from-indigo-950/70 via-[#020817] to-violet-950/50" />
    <div class="absolute inset-0"
      style="background-image:linear-gradient(rgba(99,102,241,0.04) 1px,transparent 1px),linear-gradient(90deg,rgba(99,102,241,0.04) 1px,transparent 1px);background-size:60px 60px" />
    <div class="absolute top-1/4 left-1/4 w-[500px] h-[500px] bg-indigo-600/10 rounded-full blur-[120px]" />
    <div class="absolute bottom-1/4 right-1/4 w-[400px] h-[400px] bg-violet-600/10 rounded-full blur-[100px]" />

    <div class="relative w-full max-w-md">
      <div class="absolute -inset-1 bg-gradient-to-r from-indigo-600/20 via-violet-600/20 to-pink-600/10 rounded-[32px] blur-xl opacity-70" />
      <div class="relative bg-white/[0.06] backdrop-blur-2xl border border-white/[0.12] rounded-3xl p-1.5 shadow-2xl shadow-black/50">
        <div class="bg-white rounded-[22px] overflow-hidden">
          <div class="h-0.5 bg-gradient-to-r from-indigo-500 via-violet-500 to-pink-500" />
          <div class="p-8">
            <div class="text-center mb-8">
              <div class="w-16 h-16 bg-gradient-to-br from-indigo-600 to-violet-600 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-xl shadow-indigo-500/40">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
              </div>
              <h1 class="text-2xl font-black text-slate-900">Forgot password?</h1>
              <p class="text-slate-500 text-sm mt-1.5">Enter your email and we'll send a reset link</p>
            </div>

            <!-- Success state -->
            <div v-if="sent" class="text-center py-4">
              <div class="w-14 h-14 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
              </div>
              <p class="text-slate-700 font-semibold text-sm mb-1">Check your inbox</p>
              <p class="text-slate-500 text-sm">If that email exists, a reset link has been sent.</p>
              <RouterLink to="/login" class="inline-block mt-6 text-indigo-600 hover:text-indigo-800 text-sm font-bold transition-colors">
                ← Back to sign in
              </RouterLink>
            </div>

            <form v-else @submit.prevent="handleSubmit" class="space-y-4">
              <div>
                <label class="block text-[11px] font-black uppercase tracking-[0.12em] text-slate-400 mb-2">Email address</label>
                <div class="relative">
                  <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                  <input v-model="email" type="email" required placeholder="you@example.com"
                    class="w-full border-2 border-slate-200 rounded-xl pl-11 pr-4 py-3 text-sm font-medium focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 transition-all bg-slate-50 focus:bg-white placeholder:text-slate-300" />
                </div>
              </div>

              <div v-if="error" class="flex items-center gap-3 bg-rose-50 border-2 border-rose-200 text-rose-700 text-sm px-4 py-3 rounded-xl">
                <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                <span>{{ error }}</span>
              </div>

              <button type="submit" :disabled="loading"
                class="w-full relative overflow-hidden bg-gradient-to-r from-indigo-600 to-violet-600 text-white py-3.5 rounded-xl font-bold text-sm disabled:opacity-60 transition-all shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:scale-[1.02] active:scale-[0.98] mt-2 group">
                <span class="relative z-10 flex items-center justify-center gap-2">
                  <svg v-if="loading" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                  </svg>
                  {{ loading ? 'Sending...' : 'Send Reset Link' }}
                </span>
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-700 to-violet-700 opacity-0 group-hover:opacity-100 transition-opacity" />
              </button>

              <RouterLink to="/login" class="block text-center text-sm text-slate-500 hover:text-indigo-600 font-semibold transition-colors mt-2">
                ← Back to sign in
              </RouterLink>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from '../api/axios'

const email   = ref('')
const error   = ref('')
const loading = ref(false)
const sent    = ref(false)

async function handleSubmit() {
  error.value = ''; loading.value = true
  try {
    await axios.post('/forgot-password', { email: email.value })
    sent.value = true
  } catch (e) {
    error.value = e.response?.data?.message || 'Something went wrong. Please try again.'
  } finally { loading.value = false }
}
</script>
