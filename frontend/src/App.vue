<template>
  <div class="min-h-screen transition-colors duration-300"
    :class="theme.dark ? 'bg-[#0a0f1e] text-slate-100' : 'bg-slate-50 text-slate-900'">
    <NavBar v-if="!isAdminRoute" />
    <main
      :class="isAdminRoute
        ? ''
        : 'container mx-auto px-4 sm:px-6 lg:px-8 py-8 max-w-7xl'">
      <RouterView />
    </main>
    <ToastContainer />
    <AiChatbot />
  </div>
</template>

<script setup>
import { computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import NavBar from './components/NavBar.vue'
import ToastContainer from './components/ToastContainer.vue'
import AiChatbot from './components/AiChatbot.vue'
import { useAuthStore } from './stores/auth'
import { useThemeStore } from './stores/theme'

const auth  = useAuthStore()
const theme = useThemeStore()
const route = useRoute()

const isAdminRoute = computed(() => route.path.startsWith('/admin'))

onMounted(async () => {
  if (auth.token) {
    try { await auth.fetchUser() } catch {}
  }
})
</script>
