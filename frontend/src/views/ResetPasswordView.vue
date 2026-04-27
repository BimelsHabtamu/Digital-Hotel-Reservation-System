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
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
              </div>
              <h1 class="text-2xl font-black text-slate-900">Set new password</h1>
              <p class="text-slate-500 text-sm mt-1.5">Must be at least 8 characters</p>
            </div>

            <!-- Success state -->
            <div v-if="done" class="text-center py-4">
              <div class="w-14 h-14 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
              </div>
              <p class="text-slate-700 font-semibold text-sm mb-1">Password reset!</p>
              <p class="text-slate-500 text-sm">You can now sign in with your new password.</p>
              <RouterLink to="/login" class="inline-block mt-6 bg-gradient-to-r from-indigo-600 to-violet-600 text-white px-6 py-2.5 rounded-xl font-bold text-sm shadow-lg shadow-indigo-500/30 hover:scale-[1.02] transition-all">
                Sign in
              </RouterLink>
            </div>

            <form v-else @submit.prevent="handleSubmit" class="space-y-4">
              <div>
                <label class="block text-[11px] font-black uppercase tracking-[0.12em] text-slate-400 mb-2">Email address</label>
                <div class="relative">
                  <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                  <input v-model="form.email" type="email" required placeholder="you@example.com"
                    class="w-full border-2 border-slate-200 rounded-xl pl-11 pr-4 py-3 text-sm font-medium focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 transition-all bg-slate-50 focus:bg-white placeholder:text-slate-300" />
                </div>
              </div>

              <div>
                <label class="block text-[11px] font-black uppercase tracking-[0.12em] text-slate-400 mb-2">New Password</label>
                <div class="relative">
                  <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                  <input v-model="form.password" :type="showPw ? 'text' : 'password'" required placeholder="••••••••"
                    :class="['w-full border-2 rounded-xl pl-11 pr-12 py-3 text-sm font-medium focus:outline-none focus:ring-4 transition-all bg-slate-50 focus:bg-white placeholder:text-slate-300',
                      errors.password ? 'border-rose-400 focus:border-rose-400 focus:ring-rose-500/10' : 'border-slate-200 focus:border-indigo-400 focus:ring-indigo-500/10']" />
                  <button type="button" @click="showPw = !showPw" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors">
                    <svg v-if="showPw" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                    <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                  </button>
                </div>
                <p v-if="errors.password" class="mt-1.5 text-xs text-rose-500 font-medium">{{ errors.password }}</p>
              </div>

              <div>
                <label class="block text-[11px] font-black uppercase tracking-[0.12em] text-slate-400 mb-2">Confirm Password</label>
                <input v-model="form.password_confirmation" type="password" required placeholder="••••••••"
                  :class="['w-full border-2 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-4 transition-all bg-slate-50 focus:bg-white placeholder:text-slate-300',
                    errors.password_confirmation ? 'border-rose-400 focus:border-rose-400 focus:ring-rose-500/10' : 'border-slate-200 focus:border-indigo-400 focus:ring-indigo-500/10']" />
                <p v-if="errors.password_confirmation" class="mt-1.5 text-xs text-rose-500 font-medium">{{ errors.password_confirmation }}</p>
              </div>

              <div v-if="apiError" class="flex items-center gap-3 bg-rose-50 border-2 border-rose-200 text-rose-700 text-sm px-4 py-3 rounded-xl">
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
                  {{ loading ? 'Resetting...' : 'Reset Password' }}
                </span>
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-700 to-violet-700 opacity-0 group-hover:opacity-100 transition-opacity" />
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import axios from '../api/axios'

const route  = useRoute()
const showPw = ref(false)
const done   = ref(false)
const loading = ref(false)
const apiError = ref('')
const errors = reactive({ password: '', password_confirmation: '' })

const form = ref({
  token: '',
  email: '',
  password: '',
  password_confirmation: '',
})

onMounted(() => {
  // Token and email come from the reset link query params
  form.value.token = route.query.token || ''
  form.value.email = route.query.email || ''
})

function validate() {
  errors.password = errors.password_confirmation = ''
  let valid = true
  if (form.value.password.length < 8) {
    errors.password = 'Password must be at least 8 characters.'; valid = false
  }
  if (form.value.password !== form.value.password_confirmation) {
    errors.password_confirmation = 'Passwords do not match.'; valid = false
  }
  return valid
}

async function handleSubmit() {
  apiError.value = ''
  if (!validate()) return
  loading.value = true
  try {
    await axios.post('/reset-password', form.value)
    done.value = true
  } catch (e) {
    apiError.value = e.response?.data?.message || 'Reset failed. The link may have expired.'
  } finally { loading.value = false }
}
</script>
