<template>
  <div class="space-y-5">
    <h1 class="text-xl font-bold text-slate-800">User Management</h1>

    <!-- Search bar -->
    <div class="flex gap-3 items-center">
      <div class="relative flex-1 max-w-sm">
        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">🔍</span>
        <input v-model="search" @input="loadUsers" placeholder="Search by name or email..."
          class="w-full border border-slate-200 rounded-xl pl-9 pr-4 py-2.5 text-sm bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition" />
      </div>
      <span class="text-sm text-slate-400 font-medium">{{ meta.total ?? 0 }} users</span>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
      <div v-if="loading" class="p-12 text-center text-slate-400">
        <svg class="animate-spin h-7 w-7 mx-auto mb-3 text-indigo-400" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
        </svg>
        Loading...
      </div>
      <table v-else class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-100">
          <tr>
            <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-widest text-slate-400">User</th>
            <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-widest text-slate-400">Email</th>
            <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-widest text-slate-400">Phone</th>
            <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-widest text-slate-400">Role</th>
            <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-widest text-slate-400">Joined</th>
            <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-widest text-slate-400">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="user in users" :key="user.id"
            class="border-t border-slate-50 hover:bg-slate-50/70 transition">
            <td class="px-4 py-3.5">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-400 to-violet-500 flex items-center justify-center text-white text-sm font-bold shrink-0">
                  {{ (user.name || 'U')[0].toUpperCase() }}
                </div>
                <span class="font-semibold text-slate-700">{{ user.name }}</span>
              </div>
            </td>
            <td class="px-4 py-3.5 text-slate-500">{{ user.email }}</td>
            <td class="px-4 py-3.5 text-slate-500">{{ user.phone || '—' }}</td>
            <td class="px-4 py-3.5">
              <span :class="roleBadge(user)" class="px-2.5 py-1 rounded-full text-xs font-semibold">
                {{ roleLabel(user) }}
              </span>
            </td>
            <td class="px-4 py-3.5 text-slate-400 text-xs">
              {{ new Date(user.created_at).toLocaleDateString() }}
            </td>
            <td class="px-4 py-3.5">
              <select v-if="user.id !== currentUserId"
                :value="roleValue(user)"
                @change="(e) => changeRole(user, e.target.value)"
                class="border border-slate-200 rounded-lg px-2 py-1.5 text-xs bg-slate-50 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                <option value="customer">Customer</option>
                <option value="receptionist">Receptionist</option>
                <option value="admin">Admin</option>
              </select>
              <span v-else class="text-xs text-slate-400 italic">You</span>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Pagination -->
      <div v-if="meta.last_page > 1" class="flex justify-center gap-2 p-4 border-t border-slate-100">
        <button v-for="p in meta.last_page" :key="p" @click="page = p; loadUsers()"
          :class="['px-3 py-1.5 rounded-lg text-sm font-medium transition',
            page === p ? 'bg-indigo-600 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-600']">
          {{ p }}
        </button>
      </div>
    </div>

    <!-- Toast -->
    <Transition enter-active-class="transition ease-out duration-200" enter-from-class="opacity-0 translate-y-2"
      leave-active-class="transition ease-in duration-150" leave-to-class="opacity-0 translate-y-2">
      <div v-if="toast"
        class="fixed bottom-6 right-6 bg-slate-800 text-white text-sm px-5 py-3 rounded-xl shadow-xl font-medium">
        {{ toast }}
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useAuthStore } from '../../stores/auth'
import api from '../../api/axios'

const auth          = useAuthStore()
const currentUserId = auth.user?.id
const users   = ref([])
const loading = ref(false)
const search  = ref('')
const page    = ref(1)
const meta    = ref({ last_page: 1, total: 0 })
const toast   = ref('')

onMounted(loadUsers)

async function loadUsers() {
  loading.value = true
  try {
    const { data } = await api.get('/admin/users', {
      params: { search: search.value || undefined, page: page.value }
    })
    users.value = data.data; meta.value = data
  } finally { loading.value = false }
}

async function changeRole(user, role) {
  try {
    await api.patch(`/admin/users/${user.id}/role`, { role })
    user.is_admin = role === 'admin'; user.is_receptionist = role === 'receptionist'
    showToast(`${user.name} is now a ${role}`)
  } catch (e) { showToast(e.response?.data?.message || 'Failed to update role') }
}

function roleValue(user) {
  if (user.is_admin) return 'admin'
  if (user.is_receptionist) return 'receptionist'
  return 'customer'
}

function roleLabel(user) {
  if (user.is_admin) return 'Admin'
  if (user.is_receptionist) return 'Receptionist'
  return 'Customer'
}

function roleBadge(user) {
  if (user.is_admin) return 'bg-indigo-100 text-indigo-700'
  if (user.is_receptionist) return 'bg-violet-100 text-violet-700'
  return 'bg-slate-100 text-slate-600'
}

function showToast(msg) { toast.value = msg; setTimeout(() => toast.value = '', 3000) }
</script>
