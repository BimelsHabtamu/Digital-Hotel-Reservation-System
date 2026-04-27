<template>
  <div class="min-h-[85vh] flex items-center justify-center -mx-4 sm:-mx-6 lg:-mx-8 px-4 relative overflow-hidden py-12">
    <div class="absolute inset-0 bg-[#020817]" />
    <div class="absolute inset-0 bg-gradient-to-br from-violet-950/60 via-[#020817] to-indigo-950/50" />
    <div class="absolute inset-0"
      style="background-image:linear-gradient(rgba(139,92,246,0.04) 1px,transparent 1px),linear-gradient(90deg,rgba(139,92,246,0.04) 1px,transparent 1px);background-size:60px 60px" />
    <div class="absolute top-1/4 right-1/4 w-[500px] h-[500px] bg-violet-600/10 rounded-full blur-[120px]" />
    <div class="absolute bottom-1/4 left-1/4 w-[400px] h-[400px] bg-indigo-600/10 rounded-full blur-[100px]" />

    <div class="relative w-full max-w-md">
      <div class="absolute -inset-1 bg-gradient-to-r from-violet-600/20 via-indigo-600/20 to-pink-600/10 rounded-[32px] blur-xl opacity-70" />

      <div class="relative bg-white/[0.06] backdrop-blur-2xl border border-white/[0.12] rounded-3xl p-1.5 shadow-2xl shadow-black/50">
        <div class="bg-white rounded-[22px] overflow-hidden">
          <div class="h-0.5 bg-gradient-to-r from-violet-500 via-indigo-500 to-pink-500" />

          <div class="p-8">
            <div class="text-center mb-8">
              <div class="w-16 h-16 bg-gradient-to-br from-indigo-600 to-violet-600 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-xl shadow-indigo-500/40">
                <span class="text-white text-2xl font-black">H</span>
              </div>
              <h1 class="text-2xl font-black text-slate-900">Create account</h1>
              <p class="text-slate-500 text-sm mt-1.5">Join ADDIS ROYAL HOTEL today — it's free</p>
            </div>

            <form @submit.prevent="handleRegister" class="space-y-4">
              <div>
                <label class="block text-[11px] font-black uppercase tracking-[0.12em] text-slate-400 mb-2">Full Name</label>
                <div class="relative">
                  <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                  <input v-model="form.name" type="text" placeholder="John Doe"
                    :class="['w-full border-2 rounded-xl pl-11 pr-4 py-3 text-sm font-medium focus:outline-none focus:ring-4 transition-all bg-slate-50 focus:bg-white placeholder:text-slate-300',
                      errors.name ? 'border-rose-400 focus:border-rose-400 focus:ring-rose-500/10' : 'border-slate-200 focus:border-indigo-400 focus:ring-indigo-500/10']" />
                </div>
                <p v-if="errors.name" class="mt-1.5 text-xs text-rose-500 font-medium">{{ errors.name }}</p>
              </div>

              <div>
                <label class="block text-[11px] font-black uppercase tracking-[0.12em] text-slate-400 mb-2">Email address</label>
                <div class="relative">
                  <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                  <input v-model="form.email" type="email" placeholder="you@example.com"
                    :class="['w-full border-2 rounded-xl pl-11 pr-4 py-3 text-sm font-medium focus:outline-none focus:ring-4 transition-all bg-slate-50 focus:bg-white placeholder:text-slate-300',
                      errors.email ? 'border-rose-400 focus:border-rose-400 focus:ring-rose-500/10' : 'border-slate-200 focus:border-indigo-400 focus:ring-indigo-500/10']" />
                </div>
                <p v-if="errors.email" class="mt-1.5 text-xs text-rose-500 font-medium">{{ errors.email }}</p>
              </div>

              <div>
                <label class="block text-[11px] font-black uppercase tracking-[0.12em] text-slate-400 mb-2">
                  Phone <span class="text-slate-300 normal-case font-normal">(optional)</span>
                </label>
                <div class="relative">
                  <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                  <input v-model="form.phone" type="text" placeholder="+1 234 567 8900"
                    class="w-full border-2 border-slate-200 rounded-xl pl-11 pr-4 py-3 text-sm font-medium focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 transition-all bg-slate-50 focus:bg-white placeholder:text-slate-300" />
                </div>
              </div>

              <div class="grid grid-cols-2 gap-3">
                <div>
                  <label class="block text-[11px] font-black uppercase tracking-[0.12em] text-slate-400 mb-2">Password</label>
                  <input v-model="form.password" type="password" placeholder="••••••••"
                    :class="['w-full border-2 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-4 transition-all bg-slate-50 focus:bg-white placeholder:text-slate-300',
                      errors.password ? 'border-rose-400 focus:border-rose-400 focus:ring-rose-500/10' : 'border-slate-200 focus:border-indigo-400 focus:ring-indigo-500/10']" />
                  <p v-if="errors.password" class="mt-1.5 text-xs text-rose-500 font-medium">{{ errors.password }}</p>
                </div>
                <div>
                  <label class="block text-[11px] font-black uppercase tracking-[0.12em] text-slate-400 mb-2">Confirm</label>
                  <input v-model="form.password_confirmation" type="password" placeholder="••••••••"
                    :class="['w-full border-2 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-4 transition-all bg-slate-50 focus:bg-white placeholder:text-slate-300',
                      errors.password_confirmation ? 'border-rose-400 focus:border-rose-400 focus:ring-rose-500/10' : 'border-slate-200 focus:border-indigo-400 focus:ring-indigo-500/10']" />
                  <p v-if="errors.password_confirmation" class="mt-1.5 text-xs text-rose-500 font-medium">{{ errors.password_confirmation }}</p>
                </div>
              </div>

              <div v-if="apiError"
                class="flex items-center gap-3 bg-rose-50 border-2 border-rose-200 text-rose-700 text-sm px-4 py-3 rounded-xl">
                <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                <span>{{ apiError }}</span>
              </div>

              <button type="submit" :disabled="loading"
                class="w-full relative overflow-hidden bg-gradient-to-r from-indigo-600 to-violet-600 text-white py-3.5 rounded-xl font-bold text-sm disabled:opacity-60 transition-all shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:scale-[1.02] active:scale-[0.98] mt-2 group">
                <span class="relative z-10 flex items-center justify-center gap-2">
                  <svg v-if="loading" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                  </svg>
                  {{ loading ? 'Creating account...' : 'Create Account' }}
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
                <span class="bg-white px-4 text-xs text-slate-400 font-semibold">Already have an account?</span>
              </div>
            </div>

            <RouterLink to="/login"
              class="block w-full text-center border-2 border-slate-200 text-slate-700 py-3 rounded-xl font-bold text-sm hover:border-indigo-300 hover:text-indigo-600 hover:bg-indigo-50/50 transition-all">
              Sign in instead
            </RouterLink>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue'
import { useAuthStore } from '../stores/auth'
import { useRouter } from 'vue-router'

const auth    = useAuthStore()
const router  = useRouter()
const form    = ref({ name: '', email: '', phone: '', password: '', password_confirmation: '' })
const errors  = reactive({ name: '', email: '', password: '', password_confirmation: '' })
const apiError = ref('')
const loading = ref(false)

const googleAuthUrl = computed(() => {
  const base = (import.meta.env.VITE_API_URL || 'http://localhost:8000/api').replace(/\/+$/, '')
  return `${base}/auth/google/redirect`
})

function validate() {
  errors.name = errors.email = errors.password = errors.password_confirmation = ''
  let valid = true

  if (!form.value.name.trim()) {
    errors.name = 'Full name is required.'; valid = false
  }

  const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
  if (!form.value.email.trim()) {
    errors.email = 'Email is required.'; valid = false
  } else if (!emailRe.test(form.value.email)) {
    errors.email = 'Enter a valid email address.'; valid = false
  }

  if (!form.value.password) {
    errors.password = 'Password is required.'; valid = false
  } else if (form.value.password.length < 8) {
    errors.password = 'Password must be at least 8 characters.'; valid = false
  }

  if (!form.value.password_confirmation) {
    errors.password_confirmation = 'Please confirm your password.'; valid = false
  } else if (form.value.password !== form.value.password_confirmation) {
    errors.password_confirmation = 'Passwords do not match.'; valid = false
  }

  return valid
}

async function handleRegister() {
  apiError.value = ''
  if (!validate()) return
  loading.value = true
  try {
    await auth.register(form.value)
    router.push('/')
  } catch (e) {
    const serverErrors = e.response?.data?.errors
    if (serverErrors) {
      if (serverErrors.name)                  errors.name = serverErrors.name[0]
      if (serverErrors.email)                 errors.email = serverErrors.email[0]
      if (serverErrors.password)              errors.password = serverErrors.password[0]
      if (serverErrors.password_confirmation) errors.password_confirmation = serverErrors.password_confirmation[0]
    } else {
      apiError.value = e.response?.data?.message || 'Registration failed.'
    }
  } finally { loading.value = false }
}
</script>

