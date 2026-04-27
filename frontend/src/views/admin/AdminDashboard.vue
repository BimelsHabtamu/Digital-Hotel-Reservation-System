<template>
  <div class="flex min-h-screen">

    <!-- ── SIDEBAR ──────────────────────────────────────────────────────── -->
    <aside class="w-64 shrink-0 relative overflow-hidden flex flex-col" style="background:#07080f">
      <!-- Gradient overlays -->
      <div class="absolute inset-0 bg-gradient-to-b from-indigo-950/40 via-transparent to-violet-950/20 pointer-events-none" />
      <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-indigo-500/40 to-transparent" />
      <!-- Subtle orb -->
      <div class="absolute top-32 left-1/2 -translate-x-1/2 w-48 h-48 bg-indigo-600/8 rounded-full blur-3xl pointer-events-none" />

      <div class="relative flex flex-col h-full p-4">

        <!-- Brand -->
        <div class="flex items-center gap-3 px-3 py-5 mb-2">
          <div class="relative w-10 h-10 shrink-0">
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-500 to-violet-600 rounded-2xl shadow-lg shadow-indigo-500/30" />
            <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent rounded-2xl" />
            <span class="absolute inset-0 flex items-center justify-center text-white font-black text-sm">L</span>
          </div>
          <div>
            <p class="text-white font-black text-sm leading-none tracking-tight">ADDIS ROYAL HOTEL</p>
            <p class="text-slate-500 text-[11px] mt-0.5 font-medium">Management Suite</p>
          </div>
        </div>

        <!-- User card -->
        <div class="mx-1 mb-6 p-3.5 rounded-2xl border relative overflow-hidden"
          :class="auth.isAdmin
            ? 'bg-indigo-500/[0.08] border-indigo-500/[0.15]'
            : 'bg-violet-500/[0.08] border-violet-500/[0.15]'">
          <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-xl bg-gradient-to-br flex items-center justify-center text-white text-xs font-black shrink-0 shadow-md"
              :class="auth.isAdmin ? 'from-indigo-500 to-violet-600 shadow-indigo-500/30' : 'from-violet-500 to-purple-600 shadow-violet-500/30'">
              {{ initials }}
            </div>
            <div class="min-w-0">
              <div class="flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full animate-pulse"
                  :class="auth.isAdmin ? 'bg-indigo-400' : 'bg-violet-400'" />
                <span class="text-xs font-bold"
                  :class="auth.isAdmin ? 'text-indigo-300' : 'text-violet-300'">
                  {{ auth.isAdmin ? 'Administrator' : 'Receptionist' }}
                </span>
              </div>
              <p class="text-[11px] text-slate-500 truncate mt-0.5">{{ auth.user?.email }}</p>
            </div>
          </div>
        </div>

        <!-- Nav -->
        <div class="flex-1 space-y-0.5">
          <p class="text-[10px] font-black uppercase tracking-[0.15em] text-slate-600 px-4 mb-2">Operations</p>

          <RouterLink v-for="item in navItems" :key="item.to" :to="item.to"
            class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all duration-150 group relative overflow-hidden"
            :class="isActive(item.to)
              ? 'text-white'
              : 'text-slate-500 hover:text-slate-200 hover:bg-white/[0.05]'">
            <!-- Active bg -->
            <div v-if="isActive(item.to)"
              class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-violet-600 rounded-xl shadow-lg shadow-indigo-500/25" />
            <div v-if="isActive(item.to)"
              class="absolute inset-0 bg-gradient-to-r from-white/10 to-transparent rounded-xl" />
            <span class="relative text-base w-5 text-center shrink-0 transition-transform duration-150"
              :class="isActive(item.to) ? 'scale-110' : 'group-hover:scale-105'">{{ item.icon }}</span>
            <span class="relative">{{ item.label }}</span>
            <span v-if="item.badge"
              class="relative ml-auto bg-rose-500 text-white text-[10px] rounded-full w-5 h-5 flex items-center justify-center font-black shadow-sm">
              {{ item.badge }}
            </span>
          </RouterLink>

          <template v-if="auth.isAdmin">
            <div class="my-4 mx-2 border-t border-white/[0.05]" />
            <p class="text-[10px] font-black uppercase tracking-[0.15em] text-slate-600 px-4 mb-2">Analytics</p>

            <RouterLink v-for="item in adminItems" :key="item.to" :to="item.to"
              class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all duration-150 group relative overflow-hidden"
              :class="isActive(item.to)
                ? 'text-white'
                : 'text-slate-500 hover:text-slate-200 hover:bg-white/[0.05]'">
              <div v-if="isActive(item.to)"
                class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-violet-600 rounded-xl shadow-lg shadow-indigo-500/25" />
              <div v-if="isActive(item.to)"
                class="absolute inset-0 bg-gradient-to-r from-white/10 to-transparent rounded-xl" />
              <span class="relative text-base w-5 text-center shrink-0 transition-transform duration-150"
                :class="isActive(item.to) ? 'scale-110' : 'group-hover:scale-105'">{{ item.icon }}</span>
              <span class="relative">{{ item.label }}</span>
            </RouterLink>
          </template>
        </div>

        <!-- Bottom links -->
        <div class="mt-4 pt-4 border-t border-white/[0.05] space-y-0.5">
          <RouterLink to="/profile"
            class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-500 hover:text-slate-200 hover:bg-white/[0.05] transition-all">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <span>Profile</span>
          </RouterLink>
          <RouterLink to="/"
            class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-500 hover:text-slate-200 hover:bg-white/[0.05] transition-all">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Back to Site</span>
          </RouterLink>
          <button @click="handleLogout"
            class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-500 hover:text-rose-400 hover:bg-rose-500/[0.08] transition-all">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            <span>Logout</span>
          </button>
        </div>
      </div>
    </aside>

    <!-- ── CONTENT ──────────────────────────────────────────────────────── -->
    <div class="flex-1 min-w-0 bg-slate-50/80 overflow-auto flex flex-col">

      <!-- Top bar -->
      <div class="sticky top-0 z-10 bg-white/90 backdrop-blur-2xl border-b border-slate-200/60 px-6 py-3.5 flex items-center justify-between shadow-[0_1px_20px_rgba(0,0,0,0.04)]">
        <div class="flex items-center gap-3">
          <!-- Breadcrumb dot -->
          <div class="w-2 h-2 rounded-full bg-gradient-to-br from-indigo-500 to-violet-600 shadow-sm shadow-indigo-500/50" />
          <div>
            <h2 class="font-black text-slate-900 text-sm leading-none">{{ currentPageTitle }}</h2>
            <p class="text-[11px] text-slate-400 mt-1 font-medium">{{ formattedDate }}</p>
          </div>
        </div>
        <div class="flex items-center gap-3">
          <!-- Avatar dropdown -->
          <div class="relative" ref="dropdownRef">
            <button @click="dropdownOpen = !dropdownOpen"
              class="w-8 h-8 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-white text-xs font-black shadow-md shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:scale-105 transition-all">
              {{ initials }}
            </button>

            <!-- Dropdown menu -->
            <Transition
              enter-active-class="transition-all duration-150 ease-out"
              enter-from-class="opacity-0 scale-95 -translate-y-1"
              enter-to-class="opacity-100 scale-100 translate-y-0"
              leave-active-class="transition-all duration-100 ease-in"
              leave-from-class="opacity-100 scale-100 translate-y-0"
              leave-to-class="opacity-0 scale-95 -translate-y-1">
              <div v-if="dropdownOpen"
                class="absolute right-0 top-10 w-44 bg-white rounded-2xl shadow-xl shadow-slate-200/80 border border-slate-100 overflow-hidden z-50">
                <!-- User info -->
                <div class="px-4 py-3 border-b border-slate-100">
                  <p class="text-xs font-black text-slate-800 truncate">{{ auth.user?.name }}</p>
                  <p class="text-[11px] text-slate-400 truncate mt-0.5">{{ auth.user?.email }}</p>
                </div>
                <div class="p-1.5">
                  <RouterLink to="/profile" @click="dropdownOpen = false"
                    class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Profile
                  </RouterLink>
                  <button @click="handleLogout"
                    class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-rose-50 hover:text-rose-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Logout
                  </button>
                </div>
              </div>
            </Transition>
          </div>
        </div>
      </div>

      <!-- Page content -->
      <div class="flex-1 p-6">
        <RouterView />
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref, onMounted, onUnmounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/auth'

const auth   = useAuthStore()
const route  = useRoute()
const router = useRouter()

const dropdownOpen = ref(false)
const dropdownRef  = ref(null)

function onClickOutside(e) {
  if (dropdownRef.value && !dropdownRef.value.contains(e.target)) {
    dropdownOpen.value = false
  }
}
onMounted(() => document.addEventListener('mousedown', onClickOutside))
onUnmounted(() => document.removeEventListener('mousedown', onClickOutside))

async function handleLogout() {
  dropdownOpen.value = false
  await auth.logout()
  router.push('/login')
}

const navItems = [
  { to: '/admin/rooms',    icon: '🏠', label: 'Rooms' },
  { to: '/admin/bookings', icon: '📅', label: 'Bookings' },
  { to: '/admin/payments', icon: '💳', label: 'Payments' },
  { to: '/admin/reviews',  icon: '⭐', label: 'Reviews' },
  { to: '/admin/checkin',  icon: '📷', label: 'Check-in Scanner' },
]

const adminItems = [
  { to: '/admin/analytics', icon: '📊', label: 'Analytics' },
  { to: '/admin/users',     icon: '👥', label: 'Users' },
]

const PAGE_TITLES = {
  '/admin/rooms':     'Room Management',
  '/admin/bookings':  'Booking Management',
  '/admin/payments':  'Payment Management',
  '/admin/reviews':   'Review Moderation',
  '/admin/analytics': 'Analytics & Reports',
  '/admin/users':     'User Management',
  '/admin/checkin':   'Guest Check-in Scanner',
}

const currentPageTitle = computed(() => PAGE_TITLES[route.path] ?? 'Admin Panel')

const formattedDate = computed(() =>
  new Date().toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })
)

const initials = computed(() =>
  (auth.user?.name || 'A').split(' ').map(w => w[0]).join('').toUpperCase().slice(0, 2)
)

function isActive(path) { return route.path === path || route.path.startsWith(path + '/') }
</script>

