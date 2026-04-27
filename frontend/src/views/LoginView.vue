<template>
  <div class="min-h-[85vh] flex items-center justify-center -mx-4 sm:-mx-6 lg:-mx-8 px-4 relative overflow-hidden">
    <!-- Background -->
    <div class="absolute inset-0 bg-[#020817]" />
    <div class="absolute inset-0 bg-gradient-to-br from-indigo-950/70 via-[#020817] to-violet-950/50" />
    <div class="absolute inset-0"
      style="background-image:linear-gradient(rgba(99,102,241,0.04) 1px,transparent 1px),linear-gradient(90deg,rgba(99,102,241,0.04) 1px,transparent 1px);background-size:60px 60px" />
    <div class="absolute top-1/4 left-1/4 w-[500px] h-[500px] bg-indigo-600/10 rounded-full blur-[120px]" />
    <div class="absolute bottom-1/4 right-1/4 w-[400px] h-[400px] bg-violet-600/10 rounded-full blur-[100px]" />

    <div class="relative w-full max-w-md">
      <!-- Outer glow ring -->
      <div class="absolute -inset-1 bg-gradient-to-r from-indigo-600/20 via-violet-600/20 to-pink-600/10 rounded-[32px] blur-xl opacity-70" />

      <!-- Glassmorphism card -->
      <div class="relative bg-white/[0.06] backdrop-blur-2xl border border-white/[0.12] rounded-3xl p-1.5 shadow-2xl shadow-black/50">
        <div class="bg-white rounded-[22px] overflow-hidden">
          <!-- Gradient top bar -->
          <div class="h-0.5 bg-gradient-to-r from-indigo-500 via-violet-500 to-pink-500" />

          <div class="p-8">
            <div class="text-center mb-8">
              <div class="relative inline-block mb-5">
                <div class="w-16 h-16 bg-gradient-to-br from-indigo-600 to-violet-600 rounded-2xl flex items-center justify-center shadow-xl shadow-indigo-500/40">
                  <span class="text-white text-2xl font-black">H</span>
                </div>
                <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-emerald-400 rounded-full border-2 border-white shadow-sm flex items-center justify-center">
                  <svg class="w-2.5 h-2.5 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                </div>
              </div>
              <h1 class="text-2xl font-black text-slate-900">Welcome back</h1>
              <p class="text-slate-500 text-sm mt-1.5">Sign in to your ADDIS ROYAL HOTEL account</p>
            </div>

            <form @submit.prevent="handleLogin" class="space-y-4">
              <div>
                <label class="block text-[11px] font-black uppercase tracking-[0.12em] text-slate-400 mb-2">Email address</label>
                <div class="relative">
                  <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                  <input v-model="form.email" type="email" required autocomplete="email"
                    placeholder="you@example.com"
                    class="w-full border-2 border-slate-200 rounded-xl pl-11 pr-4 py-3 text-sm font-medium focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 transition-all bg-slate-50 focus:bg-white placeholder:text-slate-300" />
                </div>
              </div>

              <div>
                <div class="flex items-center justify-between mb-2">
                  <label class="block text-[11px] font-black uppercase tracking-[0.12em] text-slate-400">Password</label>
                  <RouterLink to="/forgot-password" class="text-xs text-indigo-500 hover:text-indigo-700 font-semibold transition-colors">Forgot password?</RouterLink>
                </div>
                <div class="relative">
                  <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                  <input v-model="form.password" :type="showPw ? 'text' : 'password'" required
                    autocomplete="current-password" placeholder="••••••••"
                    class="w-full border-2 border-slate-200 rounded-xl pl-11 pr-12 py-3 text-sm font-medium focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 transition-all bg-slate-50 focus:bg-white placeholder:text-slate-300" />
                  <button type="button" @click="showPw = !showPw"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors">
                    <svg v-if="showPw" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                    <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                  </button>
                </div>
              </div>

              <div v-if="error"
                class="flex items-start gap-3 bg-rose-50 border-2 border-rose-200 text-rose-700 text-sm px-4 py-3 rounded-xl">
                <svg class="w-4 h-4 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                <div>
                  <span>{{ error }}</span>
                  <RouterLink v-if="error.toLowerCase().includes('incorrect') || error.toLowerCase().includes('credentials')"
                    to="/forgot-password"
                    class="block mt-1 text-rose-600 underline font-semibold hover:text-rose-800">
                    Forgot your password? Reset it here →
                  </RouterLink>
                </div>
              </div>

              <button type="submit" :disabled="loading"
                class="w-full relative overflow-hidden bg-gradient-to-r from-indigo-600 to-violet-600 text-white py-3.5 rounded-xl font-bold text-sm disabled:opacity-60 transition-all shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:scale-[1.02] active:scale-[0.98] mt-2 group">
                <span class="relative z-10 flex items-center justify-center gap-2">
                  <svg v-if="loading" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                  </svg>
                  {{ loading ? 'Signing in...' : 'Sign In' }}
                  <svg v-if="!loading" class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </span>
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-700 to-violet-700 opacity-0 group-hover:opacity-100 transition-opacity" />
              </button>
            </form>

            <div class="relative my-6">
              <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-slate-100" />
              </div>
              <div class="relative flex justify-center">
                <span class="bg-white px-4 text-xs text-slate-400 font-semibold">or continue with</span>
              </div>
            </div>

            <!-- Google OAuth -->
            <a :href="googleAuthUrl"
              class="flex items-center justify-center gap-3 w-full border-2 border-slate-200 text-slate-700 py-3 rounded-xl font-bold text-sm hover:border-slate-300 hover:bg-slate-50 transition-all mb-4">
              <svg class="w-4 h-4" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
              </svg>
              Continue with Google
            </a>

            <div class="relative mb-6">
              <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-slate-100" />
              </div>
              <div class="relative flex justify-center">
                <span class="bg-white px-4 text-xs text-slate-400 font-semibold">New to ADDIS ROYAL HOTEL?</span>
              </div>
            </div>

            <RouterLink to="/register"
              class="block w-full text-center border-2 border-slate-200 text-slate-700 py-3 rounded-xl font-bold text-sm hover:border-indigo-300 hover:text-indigo-600 hover:bg-indigo-50/50 transition-all">
              Create an account
            </RouterLink>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useAuthStore } from '../stores/auth'
import { useRouter, useRoute } from 'vue-router'

const auth    = useAuthStore()
const router  = useRouter()
const route   = useRoute()
const form    = ref({ email: '', password: '' })
const error   = ref('')
const loading = ref(false)
const showPw  = ref(false)

const googleAuthUrl = computed(() => {
  const base = (import.meta.env.VITE_API_URL || 'http://localhost:8000/api').replace(/\/+$/, '')
  // base already ends with /api, so just append the path
  return `${base}/auth/google/redirect`
})

async function handleLogin() {
  error.value = ''; loading.value = true
  try {
    await auth.login(form.value)
    const redirect = route.query.redirect
    router.push(redirect && redirect !== '/login' ? redirect : '/')
  } catch (e) {
    error.value = e.response?.data?.message || 'Invalid credentials.'
  } finally { loading.value = false }
}
</script>

