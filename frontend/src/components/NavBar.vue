<template>
  <nav class="sticky top-0 z-50 transition-all duration-300"
    :class="theme.dark
      ? 'bg-[#0d1117]/95 backdrop-blur-2xl border-b border-white/10 shadow-[0_1px_40px_rgba(0,0,0,0.3)]'
      : 'bg-white/[0.97] backdrop-blur-2xl border-b border-slate-200/70 shadow-[0_1px_40px_rgba(0,0,0,0.06)]'">
    <div class="container mx-auto px-4 max-w-7xl">
      <div class="flex items-center justify-between h-16">

        <!-- Logo -->
        <RouterLink to="/" class="flex items-center gap-2.5 group">
          <div class="relative w-9 h-9 shrink-0">
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-600 to-violet-600 rounded-xl shadow-lg shadow-indigo-500/30 group-hover:shadow-indigo-500/50 group-hover:scale-105 transition-all duration-200" />
            <span class="absolute inset-0 flex items-center justify-center text-white text-sm font-black">H</span>
          </div>
          <span class="font-black text-lg tracking-tight" :class="theme.dark ? 'text-white' : 'text-slate-900'">
            ADDIS ROYAL HOTEL
          </span>
        </RouterLink>

        <!-- Center nav links -->
        <div class="hidden md:flex items-center gap-1">
          <RouterLink v-for="link in navLinks" :key="link.to" :to="link.to"
            class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200"
            :class="theme.dark ? 'text-slate-300 hover:text-indigo-400 hover:bg-white/10' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/80'"
            active-class="!text-indigo-500 !bg-indigo-50/80">
            {{ link.label }}
          </RouterLink>
          <template v-if="auth.isLoggedIn">
            <RouterLink to="/bookings"
              class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200"
              :class="theme.dark ? 'text-slate-300 hover:text-indigo-400 hover:bg-white/10' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/80'"
              active-class="!text-indigo-500 !bg-indigo-50/80">
              {{ t('nav.myBookings') }}
            </RouterLink>
            <RouterLink v-if="auth.isStaff" to="/admin/bookings"
              class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200"
              :class="theme.dark ? 'text-slate-300 hover:text-indigo-400 hover:bg-white/10' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/80'"
              active-class="!text-indigo-500 !bg-indigo-50/80">
              {{ auth.isAdmin ? t('nav.admin') : t('nav.staff') }}
            </RouterLink>
          </template>
        </div>

        <!-- Right side -->
        <div class="flex items-center gap-2">

          <!-- Language switcher -->
          <LanguageSwitcher :dark="theme.dark" />

          <!-- Theme toggle -->
          <button @click="theme.toggle()"
            class="w-9 h-9 rounded-xl flex items-center justify-center transition-all"
            :class="theme.dark ? 'text-yellow-400 hover:bg-white/10' : 'text-slate-500 hover:text-indigo-600 hover:bg-indigo-50'"
            :title="theme.dark ? 'Light mode' : 'Dark mode'">
            <svg v-if="theme.dark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
            </svg>
            <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 
24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
            </svg>
          </button>

          <!-- Logged in: avatar dropdown -->
          <template v-if="auth.isLoggedIn">
            <div class="relative" ref="dropdownRef">
              <button @click="dropdownOpen = !dropdownOpen"
                class="flex items-center gap-2 rounded-xl p-1 transition-all"
                :class="theme.dark ? 'hover:bg-white/10' : 'hover:bg-slate-100'">
                <div class="w-9 h-9 rounded-xl overflow-hidden bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-white text-xs font-black shadow-md shadow-indigo-500/30 shrink-0">
                  <img v-if="auth.user?.avatar" :src="auth.user.avatar" class="w-full h-full object-cover" alt="avatar" />
                  <span v-else>{{ initials }}</span>
                </div>
                <span class="hidden sm:block text-sm font-semibold max-w-[100px] truncate"
                  :class="theme.dark ? 'text-slate-200' : 'text-slate-700'">
                  {{ auth.user?.name?.split(' ')[0] }}
                </span>
                <svg class="w-3.5 h-3.5 transition-transform duration-200 shrink-0"
                  :class="[dropdownOpen ? 'rotate-180' : '', theme.dark ? 'text-slate-500' : 'text-slate-400']"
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
                <div v-if="dropdownOpen"
                  class="absolute right-0 top-full mt-2 w-56 bg-[#0d1117] border border-white/10 rounded-2xl shadow-2xl shadow-black/50 overflow-hidden z-50">
                  <div class="px-4 py-3 border-b border-white/10">
                    <p class="text-white text-sm font-bold truncate">{{ auth.user?.name }}</p>
                    <p class="text-white/40 text-xs truncate mt-0.5">{{ auth.user?.email }}</p>
                    <span class="inline-block mt-2 text-[10px] px-2.5 py-0.5 rounded-full font-bold"
                      :class="auth.isAdmin ? 'bg-indigo-500/20 text-indigo-400 border border-indigo-500/30'
                        : auth.isReceptionist ? 'bg-violet-500/20 text-violet-400 border border-violet-500/30'
                        : 'bg-white/10 text-white/50 border border-white/10'">
                      {{ auth.role }}
                    </span>
                  </div>
                  <div class="py-1">
                    <RouterLink to="/profile" @click="dropdownOpen = false"
                      class="flex items-center gap-3 px-4 py-2.5 text-sm text-white/80 hover:text-white hover:bg-white/8 transition-colors">
                      <svg class="w-4 h-4 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                      {{ t('nav.profile') }}
                    </RouterLink>
                    <RouterLink to="/bookings" @click="dropdownOpen = false"
                      class="flex items-center gap-3 px-4 py-2.5 text-sm text-white/80 hover:text-white hover:bg-white/8 transition-colors">
                      <svg class="w-4 h-4 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                      {{ t('nav.myBookings') }}
                    </RouterLink>
                    <RouterLink v-if="auth.isStaff" to="/admin/bookings" @click="dropdownOpen = false"
                      class="flex items-center gap-3 px-4 py-2.5 text-sm text-white/80 hover:text-white hover:bg-white/8 transition-colors">
                      <svg class="w-4 h-4 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                      {{ auth.isAdmin ? t('nav.admin') : t('nav.staff') }}
                    </RouterLink>
                  </div>
                  <div class="border-t border-white/10 py-1">
                    <label class="flex items-center gap-3 px-4 py-2.5 text-sm text-white/80 hover:text-white hover:bg-white/8 transition-colors cursor-pointer">
                      <svg v-if="!uploading" class="w-4 h-4 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                      <svg v-else class="w-4 h-4 text-white/40 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/></svg>
                      {{ uploading ? t('nav.uploading') : t('nav.changePhoto') }}
                      <input type="file" class="hidden" accept="image/*" @change="handleAvatarUpload" />
                    </label>
                  </div>
                  <div class="border-t border-white/10 py-1">
                    <button @click="handleLogout"
                      class="flex items-center gap-3 w-full px-4 py-2.5 text-sm text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 transition-colors">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                      {{ t('nav.signOut') }}
                    </button>
                  </div>
                </div>
              </Transition>
            </div>
          </template>

          <!-- Guest: login + register -->
          <template v-else>
            <RouterLink to="/login"
              class="px-4 py-2 rounded-xl text-sm font-semibold transition-all"
              :class="theme.dark ? 'text-slate-300 hover:text-indigo-400 hover:bg-white/10' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50'">
              {{ t('nav.login') }}
            </RouterLink>
            <RouterLink to="/register"
              class="px-5 py-2 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 shadow-lg shadow-indigo-500/30 hover:scale-[1.03] active:scale-[0.97] transition-all">
              {{ t('nav.register') }}
            </RouterLink>
          </template>

        </div>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useAuthStore } from '../stores/auth'
import { useRouter } from 'vue-router'
import { useThemeStore } from '../stores/theme'
import { useI18n } from 'vue-i18n'
import LanguageSwitcher from './LanguageSwitcher.vue'

const auth   = useAuthStore()
const theme  = useThemeStore()
const router = useRouter()
const { t }  = useI18n()

const uploading    = ref(false)
const dropdownOpen = ref(false)
const dropdownRef  = ref(null)

const navLinks = computed(() => [
  { to: '/',        label: t('nav.home') },
  { to: '/rooms',   label: t('nav.rooms') },
  { to: '/about',   label: t('nav.about') },
  { to: '/contact', label: t('nav.contact') },
])

const initials = computed(() =>
  (auth.user?.name || 'U').split(' ').map(w => w[0]).join('').toUpperCase().slice(0, 2)
)

function onClickOutside(e) {
  if (dropdownRef.value && !dropdownRef.value.contains(e.target)) {
    dropdownOpen.value = false
  }
}

onMounted(() => document.addEventListener('mousedown', onClickOutside))
onUnmounted(() => document.removeEventListener('mousedown', onClickOutside))

async function handleAvatarUpload(e) {
  const file = e.target.files?.[0]
  if (!file) return
  uploading.value = true
  try { await auth.uploadAvatar(file) } catch { /* silent */ }
  finally { uploading.value = false; e.target.value = ''; dropdownOpen.value = false }
}

async function handleLogout() {
  dropdownOpen.value = false
  try { await auth.logout() } catch { auth._clear() }
  router.push('/login')
}
</script>

