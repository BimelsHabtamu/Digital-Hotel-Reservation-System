<template>
  <div class="max-w-lg mx-auto">
    <div class="mb-8">
      <p class="text-xs font-bold uppercase tracking-widest text-indigo-500 mb-2">Account</p>
      <h1 class="text-4xl font-black text-slate-900">My Profile</h1>
    </div>

    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
      <!-- Profile header -->
      <div class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-indigo-950 to-violet-950 px-6 py-10 text-center">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(99,102,241,0.3),transparent_60%)]" />
        <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-indigo-500/50 to-transparent" />

        <div class="relative">
          <!-- Avatar with upload overlay -->
          <div class="relative inline-block mb-4">
            <label class="cursor-pointer group block" title="Click to change photo">
              <div class="w-24 h-24 rounded-3xl overflow-hidden bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-white text-3xl font-black shadow-2xl shadow-indigo-500/40 border-4 border-white/10 relative">
                <img v-if="auth.user?.avatar" :src="auth.user.avatar" class="w-full h-full object-cover" alt="avatar" />
                <span v-else>{{ initials }}</span>
                <!-- Hover overlay -->
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center rounded-3xl">
                  <svg v-if="!uploading" class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                  </svg>
                  <svg v-else class="w-7 h-7 text-white animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                  </svg>
                </div>
              </div>
              <input type="file" class="hidden" accept="image/*" @change="handleAvatarUpload" />
            </label>
            <div class="absolute -bottom-1 -right-1 w-7 h-7 rounded-xl border-2 border-slate-900 flex items-center justify-center text-xs"
              :class="auth.isAdmin ? 'bg-indigo-500' : auth.isReceptionist ? 'bg-violet-500' : 'bg-emerald-500'">
              {{ auth.isAdmin ? '👑' : auth.isReceptionist ? '🏨' : '✓' }}
            </div>
          </div>

          <p v-if="avatarError" class="text-rose-400 text-xs mb-2">{{ avatarError }}</p>
          <p v-if="avatarSuccess" class="text-emerald-400 text-xs mb-2">{{ avatarSuccess }}</p>

          <h1 class="text-white text-xl font-black">{{ auth.user?.name }}</h1>
          <p class="text-white/50 text-sm mt-1">{{ auth.user?.email }}</p>
          <span class="inline-block mt-3 text-xs px-4 py-1.5 rounded-full font-bold border"
            :class="auth.isAdmin
              ? 'bg-indigo-500/20 text-indigo-300 border-indigo-500/30'
              : auth.isReceptionist
                ? 'bg-violet-500/20 text-violet-300 border-violet-500/30'
                : 'bg-white/10 text-white/70 border-white/20'">
            {{ auth.role }}
          </span>
        </div>
      </div>

      <div class="p-6">
        <!-- View mode -->
        <div v-if="!editing">
          <div class="space-y-1 mb-6">
            <div v-for="field in profileFields" :key="field.label"
              class="flex justify-between items-center py-3.5 border-b border-slate-50 last:border-0">
              <span class="text-xs font-bold uppercase tracking-widest text-slate-400">{{ field.label }}</span>
              <span class="font-semibold text-slate-800 text-sm">{{ field.value }}</span>
            </div>
          </div>

          <div class="flex gap-3">
            <button @click="startEdit"
              class="flex-1 border-2 border-indigo-200 text-indigo-600 py-3 rounded-2xl text-sm font-bold hover:bg-indigo-50 hover:border-indigo-300 transition-all">
              Edit Profile
            </button>
            <RouterLink to="/bookings"
              class="flex-1 bg-gradient-to-r from-indigo-600 to-violet-600 text-white py-3 rounded-2xl text-sm font-bold text-center hover:from-indigo-700 hover:to-violet-700 transition-all shadow-md shadow-indigo-500/30">
              My Bookings
            </RouterLink>
          </div>

          <RouterLink v-if="auth.isStaff" to="/admin/bookings"
            class="block w-full text-center border-2 border-slate-100 text-slate-600 py-3 rounded-2xl text-sm font-bold hover:border-indigo-200 hover:text-indigo-600 hover:bg-indigo-50/50 transition-all mt-3">
            {{ auth.isAdmin ? '🔑 Admin Panel' : '🏨 Staff Panel' }}
          </RouterLink>
        </div>

        <!-- Edit mode -->
        <form v-else @submit.prevent="saveProfile" class="space-y-4">
          <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-2">Full Name</label>
            <div class="relative">
              <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
              </svg>
              <input v-model="editForm.name" type="text" required placeholder="Your full name"
                class="w-full border-2 border-slate-200 rounded-2xl pl-11 pr-4 py-3 text-sm font-medium focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 focus:bg-white transition-all placeholder:text-slate-300" />
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-2">
              Phone <span class="text-slate-300 normal-case font-normal">(optional)</span>
            </label>
            <div class="relative">
              <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
              </svg>
              <input v-model="editForm.phone" type="text" placeholder="+1 234 567 8900"
                class="w-full border-2 border-slate-200 rounded-2xl pl-11 pr-4 py-3 text-sm font-medium focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 focus:bg-white transition-all placeholder:text-slate-300" />
            </div>
          </div>

          <div class="border-t border-slate-100 pt-4">
            <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-3">Change Password <span class="text-slate-300 normal-case font-normal">(optional)</span></p>
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-xs text-slate-400 font-semibold mb-1.5">New Password</label>
                <input v-model="editForm.password" type="password" placeholder="••••••••" autocomplete="new-password"
                  class="w-full border-2 border-slate-200 rounded-2xl px-4 py-3 text-sm font-medium focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 focus:bg-white transition-all placeholder:text-slate-300" />
              </div>
              <div>
                <label class="block text-xs text-slate-400 font-semibold mb-1.5">Confirm</label>
                <input v-model="editForm.password_confirmation" type="password" placeholder="••••••••"
                  class="w-full border-2 border-slate-200 rounded-2xl px-4 py-3 text-sm font-medium focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 focus:bg-white transition-all placeholder:text-slate-300" />
              </div>
            </div>
          </div>

          <div v-if="saveError" class="flex items-center gap-3 bg-rose-50 border-2 border-rose-200 text-rose-700 text-sm px-4 py-3 rounded-2xl">
            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
            {{ saveError }}
          </div>
          <div v-if="saveSuccess" class="flex items-center gap-3 bg-emerald-50 border-2 border-emerald-200 text-emerald-700 text-sm px-4 py-3 rounded-2xl">
            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            {{ saveSuccess }}
          </div>

          <div class="flex gap-3 pt-2">
            <button type="button" @click="editing = false"
              class="flex-1 border-2 border-slate-200 text-slate-600 py-3 rounded-2xl text-sm font-bold hover:bg-slate-50 transition-all">
              Cancel
            </button>
            <button type="submit" :disabled="saving"
              class="flex-1 relative overflow-hidden bg-gradient-to-r from-indigo-600 to-violet-600 text-white py-3 rounded-2xl text-sm font-bold disabled:opacity-50 transition-all shadow-md shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:scale-[1.02] active:scale-[0.98]">
              <span class="flex items-center justify-center gap-2">
                <svg v-if="saving" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                </svg>
                {{ saving ? 'Saving...' : 'Save Changes' }}
              </span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, reactive } from 'vue'
import { useAuthStore } from '../stores/auth'

const auth        = useAuthStore()
const editing     = ref(false)
const saving      = ref(false)
const uploading   = ref(false)
const saveError   = ref('')
const saveSuccess = ref('')
const avatarError   = ref('')
const avatarSuccess = ref('')
const editForm    = reactive({ name: '', phone: '', password: '', password_confirmation: '' })

const initials = computed(() =>
  (auth.user?.name || 'U').split(' ').map(w => w[0]).join('').toUpperCase().slice(0, 2)
)

const joinDate = computed(() => {
  if (!auth.user?.created_at) return '—'
  return new Date(auth.user.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'long' })
})

const profileFields = computed(() => [
  { label: 'Name',         value: auth.user?.name  || '—' },
  { label: 'Email',        value: auth.user?.email || '—' },
  { label: 'Phone',        value: auth.user?.phone || '—' },
  { label: 'Member Since', value: joinDate.value },
])

function startEdit() {
  editForm.name = auth.user?.name || ''
  editForm.phone = auth.user?.phone || ''
  editForm.password = editForm.password_confirmation = ''
  saveError.value = saveSuccess.value = ''
  editing.value = true
}

async function saveProfile() {
  saveError.value = saveSuccess.value = ''
  saving.value = true
  try {
    const payload = { name: editForm.name, phone: editForm.phone }
    if (editForm.password) {
      payload.password = editForm.password
      payload.password_confirmation = editForm.password_confirmation
    }
    await auth.updateProfile(payload)
    saveSuccess.value = 'Profile updated successfully.'
    editing.value = false
  } catch (e) {
    const errors = e.response?.data?.errors
    saveError.value = errors ? Object.values(errors).flat().join(', ') : (e.response?.data?.message || 'Failed to save.')
  } finally { saving.value = false }
}

async function handleAvatarUpload(e) {
  const file = e.target.files?.[0]
  if (!file) return
  avatarError.value = avatarSuccess.value = ''
  uploading.value = true
  try {
    await auth.uploadAvatar(file)
    avatarSuccess.value = 'Photo updated.'
    setTimeout(() => { avatarSuccess.value = '' }, 3000)
  } catch {
    avatarError.value = 'Upload failed. Try again.'
  } finally {
    uploading.value = false
    e.target.value = ''
  }
}
</script>
