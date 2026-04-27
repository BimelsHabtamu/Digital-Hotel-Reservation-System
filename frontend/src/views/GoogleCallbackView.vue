<template>
  <div class="min-h-[85vh] flex items-center justify-center bg-[#020817]">
    <div class="text-center">
      <div v-if="error" class="bg-white rounded-2xl p-8 max-w-sm mx-auto shadow-2xl">
        <div class="w-14 h-14 bg-rose-100 rounded-full flex items-center justify-center mx-auto mb-4">
          <svg class="w-7 h-7 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </div>
        <h2 class="text-lg font-bold text-slate-900 mb-2">Google sign-in failed</h2>
        <p class="text-slate-500 text-sm mb-6">{{ error }}</p>
        <RouterLink to="/login"
          class="inline-block bg-gradient-to-r from-indigo-600 to-violet-600 text-white px-6 py-2.5 rounded-xl font-semibold text-sm">
          Back to Login
        </RouterLink>
      </div>
      <div v-else class="flex flex-col items-center gap-4">
        <div class="w-14 h-14 bg-gradient-to-br from-indigo-600 to-violet-600 rounded-2xl flex items-center justify-center shadow-xl shadow-indigo-500/40">
          <svg class="animate-spin w-6 h-6 text-white" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
          </svg>
        </div>
        <p class="text-white/70 text-sm font-medium">Signing you in with Google...</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router = useRouter()
const auth   = useAuthStore()
const error  = ref('')

onMounted(() => {
  const params = new URLSearchParams(window.location.search)
  const token  = params.get('token')
  const userRaw = params.get('user')
  const err    = params.get('error')

  if (err || !token || !userRaw) {
    error.value = 'Google authentication was cancelled or failed. Please try again.'
    return
  }

  try {
    const user = JSON.parse(decodeURIComponent(userRaw))
    auth._persist(token, user)

    // Redirect based on role
    if (user.is_admin || user.is_receptionist) {
      router.replace('/admin/bookings')
    } else {
      router.replace('/')
    }
  } catch {
    error.value = 'Failed to process authentication response.'
  }
})
</script>
