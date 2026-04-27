<template>
  <div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-black text-slate-900">Rooms</h1>
        <p class="text-sm text-slate-400 mt-0.5 font-medium">{{ rooms.rooms?.length ?? 0 }} properties listed</p>
      </div>
      <button v-if="auth.can('rooms.create')" @click="showForm = !showForm"
        class="relative overflow-hidden flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-violet-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-all shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:scale-[1.02] active:scale-[0.98] group">
        <span class="relative z-10 flex items-center gap-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
          Add Room
        </span>
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-700 to-violet-700 opacity-0 group-hover:opacity-100 transition-opacity" />
      </button>
    </div>

    <!-- Add Room Form -->
    <Transition enter-active-class="transition-all duration-300 ease-out" enter-from-class="opacity-0 -translate-y-3"
      enter-to-class="opacity-100 translate-y-0" leave-active-class="transition-all duration-200 ease-in"
      leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-y-3">
      <div v-if="showForm && auth.can('rooms.create')"
        class="relative overflow-hidden bg-white rounded-3xl border border-slate-200/80 shadow-xl shadow-slate-200/60 p-7">
        <div class="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r from-indigo-500 via-violet-500 to-pink-500" />
        <div class="flex items-center justify-between mb-6">
          <div>
            <h2 class="font-black text-slate-900 text-lg">New Room</h2>
            <p class="text-sm text-slate-400 mt-0.5">Fill in the details to list a new property</p>
          </div>
          <button @click="showForm = false" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>

        <form @submit.prevent="handleCreate" class="grid grid-cols-2 gap-4">
          <div class="space-y-1.5">
            <label class="text-[11px] font-black uppercase tracking-[0.12em] text-slate-400">Room Number</label>
            <input v-model="form.room_number" placeholder="e.g. 101" required
              class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium bg-slate-50 focus:bg-white focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 transition-all placeholder:text-slate-300" />
          </div>
          <div class="space-y-1.5">
            <label class="text-[11px] font-black uppercase tracking-[0.12em] text-slate-400">Room Type</label>
            <select v-model="form.type" required
              class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium bg-slate-50 focus:bg-white focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 transition-all">
              <option value="">Select type</option>
              <option value="single">Single</option>
              <option value="double">Double</option>
              <option value="suite">Suite</option>
              <option value="deluxe">Deluxe</option>
            </select>
          </div>
          <div class="space-y-1.5">
            <label class="text-[11px] font-black uppercase tracking-[0.12em] text-slate-400">Price / Night</label>
            <div class="relative">
              <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">$</span>
              <input v-model="form.price" type="number" placeholder="0.00" required
                class="w-full border-2 border-slate-200 rounded-xl pl-8 pr-4 py-2.5 text-sm font-medium bg-slate-50 focus:bg-white focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 transition-all placeholder:text-slate-300" />
            </div>
          </div>
          <div class="space-y-1.5">
            <label class="text-[11px] font-black uppercase tracking-[0.12em] text-slate-400">Status</label>
            <select v-model="form.status"
              class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium bg-slate-50 focus:bg-white focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 transition-all">
              <option value="available">Available</option>
              <option value="maintenance">Maintenance</option>
            </select>
          </div>
          <div class="col-span-2 space-y-1.5">
            <label class="text-[11px] font-black uppercase tracking-[0.12em] text-slate-400">Description</label>
            <textarea v-model="form.description" placeholder="Describe the room..." rows="3"
              class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium bg-slate-50 focus:bg-white focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 transition-all resize-none placeholder:text-slate-300" />
          </div>

          <!-- Multi-image upload -->
          <div class="col-span-2 space-y-2">
            <label class="text-[11px] font-black uppercase tracking-[0.12em] text-slate-400">
              Room Images <span class="normal-case font-normal text-slate-300">(up to 10, first = primary)</span>
            </label>
            <div class="relative border-2 border-dashed border-slate-200 rounded-xl p-5 hover:border-indigo-300 hover:bg-indigo-50/30 transition-all cursor-pointer group"
              @dragover.prevent @drop.prevent="onDrop">
              <input type="file" accept="image/*" multiple @change="onFilesChange"
                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" />
              <div class="flex flex-col items-center gap-2 text-slate-400 group-hover:text-indigo-500 transition-colors pointer-events-none">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p class="text-sm font-semibold">Click or drag & drop images here</p>
                <p class="text-xs">JPG, PNG, WEBP — max 2MB each</p>
              </div>
            </div>
            <!-- Previews -->
            <div v-if="newImagePreviews.length" class="grid grid-cols-5 gap-2 mt-2">
              <div v-for="(preview, i) in newImagePreviews" :key="i"
                class="relative group rounded-xl overflow-hidden border-2 aspect-square"
                :class="i === 0 ? 'border-indigo-400' : 'border-slate-200'">
                <img :src="preview" class="w-full h-full object-cover" />
                <div v-if="i === 0" class="absolute top-1 left-1 bg-indigo-500 text-white text-[9px] font-black px-1.5 py-0.5 rounded-md">PRIMARY</div>
                <button type="button" @click="removeNewImage(i)"
                  class="absolute top-1 right-1 w-5 h-5 bg-rose-500 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow">
                  <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
              </div>
            </div>
          </div>

          <div v-if="formError" class="col-span-2 flex items-center gap-3 bg-rose-50 border border-rose-200 text-rose-600 px-4 py-3 rounded-xl text-sm font-medium">
            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
            {{ formError }}
          </div>

          <button type="submit" :disabled="creating"
            class="col-span-2 relative overflow-hidden bg-gradient-to-r from-emerald-500 to-teal-600 text-white py-3 rounded-xl font-bold text-sm disabled:opacity-50 transition-all shadow-lg shadow-emerald-500/30 hover:shadow-emerald-500/50 hover:scale-[1.01] active:scale-[0.99] group">
            <span class="relative z-10">{{ creating ? 'Creating...' : 'Create Room' }}</span>
            <div class="absolute inset-0 bg-gradient-to-r from-emerald-600 to-teal-700 opacity-0 group-hover:opacity-100 transition-opacity" />
          </button>
        </form>
      </div>
    </Transition>

    <!-- Rooms Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
      <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <p class="text-sm font-bold text-slate-700">All Rooms</p>
        <div class="flex items-center gap-2">
          <div class="w-2 h-2 rounded-full bg-emerald-400 shadow-[0_0_6px_rgba(52,211,153,0.7)]" />
          <span class="text-xs text-slate-400 font-medium">Live</span>
        </div>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="bg-slate-50/80">
              <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.12em] text-slate-400">Images</th>
              <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.12em] text-slate-400">Room</th>
              <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.12em] text-slate-400">Type</th>
              <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.12em] text-slate-400">Price</th>
              <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.12em] text-slate-400">Status</th>
              <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.12em] text-slate-400">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-50">
            <tr v-if="!rooms.rooms?.length">
              <td colspan="6" class="px-6 py-16 text-center">
                <div class="flex flex-col items-center gap-3 text-slate-400">
                  <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center text-2xl">🏨</div>
                  <p class="font-semibold text-slate-500">No rooms yet</p>
                  <p class="text-sm">Add your first room to get started</p>
                </div>
              </td>
            </tr>
            <tr v-for="room in rooms.rooms" :key="room.id"
              class="hover:bg-slate-50/60 transition-colors duration-100 group">
              <!-- Image stack -->
              <td class="px-6 py-4">
                <div class="flex items-center gap-1">
                  <div class="relative w-16 h-11 rounded-xl overflow-hidden bg-slate-100 shadow-sm shrink-0">
                    <img v-if="room.primary_image_url" :src="room.primary_image_url"
                      class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                    <div v-else class="w-full h-full flex items-center justify-center text-xl">🏨</div>
                  </div>
                  <span v-if="room.images?.length > 1"
                    class="text-[10px] font-black text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded-lg">
                    +{{ room.images.length - 1 }}
                  </span>
                </div>
              </td>
              <td class="px-6 py-4"><span class="font-black text-slate-800 text-sm">{{ room.room_number }}</span></td>
              <td class="px-6 py-4">
                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-bold capitalize">{{ room.type }}</span>
              </td>
              <td class="px-6 py-4">
                <span class="font-black text-transparent bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-sm">{{ formatETB(room.price) }}</span>
                <span class="text-slate-400 text-xs font-medium">/night</span>
              </td>
              <td class="px-6 py-4"><RoomStatusBadge :status="room.status" /></td>
              <td class="px-6 py-4">
                <div class="flex items-center gap-2">
                  <!-- Manage images button -->
                  <button v-if="auth.can('rooms.edit')" @click="openImageManager(room)"
                    class="flex items-center gap-1 text-xs font-bold text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 px-2.5 py-1.5 rounded-lg transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Images
                  </button>
                  <select v-if="auth.can('rooms.status')"
                    @change="(e) => handleStatusChange(room, e.target.value)"
                    class="border-2 border-slate-200 rounded-lg px-2.5 py-1.5 text-xs font-semibold bg-white focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500/10 transition-all cursor-pointer">
                    <option value="">Change status</option>
                    <option v-for="s in STATUSES" :key="s" :value="s" class="capitalize">{{ s }}</option>
                  </select>
                  <button v-if="auth.can('rooms.delete')" @click="handleDelete(room.id)"
                    class="flex items-center gap-1 text-xs font-bold text-slate-400 hover:text-rose-500 hover:bg-rose-50 px-2.5 py-1.5 rounded-lg transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Delete
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Image Manager Modal -->
    <Teleport to="body">
      <Transition enter-active-class="transition-all duration-200" enter-from-class="opacity-0" enter-to-class="opacity-100"
        leave-active-class="transition-all duration-150" leave-from-class="opacity-100" leave-to-class="opacity-0">
        <div v-if="imageModal.open" :key="imageModal.modalKey" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
          @click.self="closeImageManager">
          <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-2xl overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r from-indigo-500 via-violet-500 to-pink-500" />
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
              <div>
                <h3 class="font-black text-slate-900 text-lg">Manage Images</h3>
                <p class="text-sm text-slate-400 mt-0.5">Room {{ imageModal.room?.room_number }}</p>
              </div>
              <button @click="closeImageManager" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
              </button>
            </div>

            <div class="p-6 space-y-5 max-h-[70vh] overflow-y-auto">
              <!-- Existing images -->
              <div v-if="imageModal.existing.length">
                <p class="text-[11px] font-black uppercase tracking-[0.12em] text-slate-400 mb-3">Current Images</p>
                <div class="grid grid-cols-4 gap-3">
                  <div v-for="img in imageModal.existing" :key="img.id"
                    class="relative group rounded-2xl overflow-hidden border-2 aspect-square cursor-pointer transition-all"
                    :class="imageModal.primaryId === img.id ? 'border-indigo-500 shadow-lg shadow-indigo-200' : 'border-slate-200 hover:border-slate-300'"
                    @click="imageModal.primaryId = img.id">
                    <img :src="img.image_url" class="w-full h-full object-cover" />
                    <!-- Primary badge -->
                    <div v-if="imageModal.primaryId === img.id"
                      class="absolute top-1.5 left-1.5 bg-indigo-500 text-white text-[9px] font-black px-1.5 py-0.5 rounded-md shadow">PRIMARY</div>
                    <!-- Delete button -->
                    <button type="button" @click.stop="markForDelete(img.id)"
                      class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full flex items-center justify-center shadow transition-all"
                      :class="imageModal.deleteIds.includes(img.id) ? 'bg-rose-500 text-white opacity-100' : 'bg-white/90 text-slate-500 opacity-0 group-hover:opacity-100'">
                      <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                    <!-- Delete overlay -->
                    <div v-if="imageModal.deleteIds.includes(img.id)"
                      class="absolute inset-0 bg-rose-500/30 flex items-center justify-center">
                      <span class="text-white text-xs font-black bg-rose-500 px-2 py-0.5 rounded-lg">Remove</span>
                    </div>
                  </div>
                </div>
                <p class="text-xs text-slate-400 mt-2">Click an image to set as primary. Click ✕ to mark for removal.</p>
              </div>

              <!-- Upload new images -->
              <div>
                <p class="text-[11px] font-black uppercase tracking-[0.12em] text-slate-400 mb-3">Add More Images</p>
                <label class="relative border-2 border-dashed border-slate-200 rounded-xl p-5 hover:border-indigo-300 hover:bg-indigo-50/30 transition-all cursor-pointer group flex flex-col items-center gap-2"
                  @dragover.prevent @drop.prevent="onModalDrop">
                  <input :key="fileInputKey" type="file" accept=".jpg,.jpeg,.png,.webp" multiple
                    class="hidden" @change="onModalFilesChange" />
                  <svg class="w-7 h-7 text-slate-400 group-hover:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/></svg>
                  <p class="text-sm font-semibold text-slate-400 group-hover:text-indigo-500 transition-colors">Click or drag & drop to add images</p>
                </label>
                <div v-if="imageModal.newPreviews.length" class="grid grid-cols-5 gap-2 mt-3">
                  <div v-for="(p, i) in imageModal.newPreviews" :key="i"
                    class="relative group rounded-xl overflow-hidden border-2 border-slate-200 aspect-square">
                    <img :src="p" class="w-full h-full object-cover" />
                    <button type="button" @click="removeModalNewImage(i)"
                      class="absolute top-1 right-1 w-5 h-5 bg-rose-500 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow">
                      <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                  </div>
                </div>
              </div>

              <div v-if="imageModal.error" class="flex items-center gap-3 bg-rose-50 border border-rose-200 text-rose-600 px-4 py-3 rounded-xl text-sm font-medium">
                {{ imageModal.error }}
              </div>
            </div>

            <div class="p-6 border-t border-slate-100 flex items-center justify-end gap-3">
              <button @click="closeImageManager" class="px-5 py-2.5 rounded-xl border-2 border-slate-200 text-slate-600 text-sm font-bold hover:bg-slate-50 transition-all">Cancel</button>
              <button @click="saveImages" :disabled="imageModal.saving"
                class="relative overflow-hidden px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-violet-600 text-white rounded-xl text-sm font-bold disabled:opacity-50 transition-all shadow-lg shadow-indigo-500/30 hover:scale-[1.02] group">
                <span class="relative z-10">{{ imageModal.saving ? 'Saving...' : 'Save Changes' }}</span>
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-700 to-violet-700 opacity-0 group-hover:opacity-100 transition-opacity" />
              </button>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>

  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useRoomsStore } from '../../stores/rooms'
import { useAuthStore } from '../../stores/auth'
import RoomStatusBadge from '../../components/RoomStatusBadge.vue'
import api from '../../api/axios'
import { formatETB } from '../../utils/currency'

const STATUSES = ['available', 'booked', 'occupied', 'maintenance', 'cleaning']
const rooms    = useRoomsStore()
const auth     = useAuthStore()

// ── Create form ───────────────────────────────────────────────────────────────
const showForm      = ref(false)
const creating      = ref(false)
const formError     = ref('')
const newImageFiles = ref([])
const newImagePreviews = ref([])
const form = ref({ room_number: '', type: '', price: '', description: '', status: 'available' })

onMounted(() => rooms.fetchRooms())

function onFilesChange(e) { addFiles(Array.from(e.target.files)) }
function onDrop(e)        { addFiles(Array.from(e.dataTransfer.files).filter(f => f.type.startsWith('image/'))) }

function addFiles(files) {
  const remaining = 10 - newImageFiles.value.length
  files.slice(0, remaining).forEach(file => {
    newImageFiles.value.push(file)
    const reader = new FileReader()
    reader.onload = e => newImagePreviews.value.push(e.target.result)
    reader.readAsDataURL(file)
  })
}

function removeNewImage(i) {
  newImageFiles.value.splice(i, 1)
  newImagePreviews.value.splice(i, 1)
}

async function handleCreate() {
  formError.value = ''
  creating.value  = true
  try {
    const payload = new FormData()
    Object.entries(form.value).forEach(([k, v]) => {
      if (v !== '' && v !== null && v !== undefined) payload.append(k, v)
    })
    newImageFiles.value.forEach(f => payload.append('images[]', f))
    await rooms.createRoom(payload)
    showForm.value = false
    form.value = { room_number: '', type: '', price: '', description: '', status: 'available' }
    newImageFiles.value = []
    newImagePreviews.value = []
  } catch (e) {
    const data = e.response?.data
    formError.value = data?.errors
      ? Object.values(data.errors).flat().join(' · ')
      : data?.message || `Error ${e.response?.status ?? ''}: Failed to create room`
  } finally {
    creating.value = false
  }
}

// ── Status / Delete ───────────────────────────────────────────────────────────
async function handleStatusChange(room, status) {
  if (!status) return
  try {
    const { data } = await api.patch(`/rooms/${room.id}/status`, { status })
    const idx = rooms.rooms.findIndex(r => r.id === room.id)
    if (idx !== -1) rooms.rooms[idx] = data.room
  } catch (e) {
    alert(e.response?.data?.message || 'Failed to update status')
  }
}

async function handleDelete(id) {
  if (confirm('Delete this room?')) {
    try { await rooms.deleteRoom(id) }
    catch (e) { alert(e.response?.data?.message || 'Failed to delete room') }
  }
}

// ── Image Manager Modal ───────────────────────────────────────────────────────
const fileInputKey = ref(0)
const imageModal = reactive({
  open: false,
  modalKey: 0,
  room: null,
  existing: [],
  primaryId: null,
  deleteIds: [],
  newFiles: [],
  newPreviews: [],
  saving: false,
  error: '',
})

async function openImageManager(room) {
  imageModal.room        = room
  imageModal.existing    = []
  imageModal.primaryId   = null
  imageModal.deleteIds   = []
  imageModal.newFiles    = []
  imageModal.newPreviews = []
  imageModal.error       = ''
  imageModal.saving      = false
  imageModal.modalKey++   // force full DOM re-creation so file input is fresh
  fileInputKey.value++    // also reset the file input element

  // Load full image list for this room
  try {
    const { data } = await api.get(`/rooms/${room.id}/images`)
    imageModal.existing = data
    const primary = data.find(i => i.is_primary) || data[0]
    imageModal.primaryId = primary?.id ?? null
  } catch { imageModal.existing = room.images || [] }

  imageModal.open = true
}

function closeImageManager() { imageModal.open = false }

function markForDelete(id) {
  const idx = imageModal.deleteIds.indexOf(id)
  if (idx === -1) imageModal.deleteIds.push(id)
  else imageModal.deleteIds.splice(idx, 1)
  // If we're deleting the primary, clear primaryId
  if (imageModal.primaryId === id) imageModal.primaryId = null
}

const modalFileInput = ref(null)

function onModalFilesChange(e) {
  const files = Array.from(e.target.files || []).filter(f => f instanceof File && f.size > 0)
  if (files.length) addModalFiles(files)
  // Increment key to destroy/recreate the input — prevents stale file re-fire
  fileInputKey.value++
}
function onModalDrop(e) {
  const files = Array.from(e.dataTransfer.files || []).filter(f => f instanceof File && f.type.startsWith('image/'))
  if (files.length) addModalFiles(files)
}

function addModalFiles(files) {
  const remaining = 10 - (imageModal.existing.length - imageModal.deleteIds.length) - imageModal.newFiles.length
  files.slice(0, Math.max(0, remaining)).forEach(file => {
    imageModal.newFiles.push(file)
    const reader = new FileReader()
    reader.onload = e => imageModal.newPreviews.push(e.target.result)
    reader.readAsDataURL(file)
  })
}

function removeModalNewImage(i) {
  imageModal.newFiles.splice(i, 1)
  imageModal.newPreviews.splice(i, 1)
}

async function saveImages() {
  imageModal.saving = true
  imageModal.error  = ''
  try {
    const payload = new FormData()
    imageModal.deleteIds.forEach(id => payload.append('delete_image_ids[]', id))
    if (imageModal.primaryId) payload.append('primary_image_id', imageModal.primaryId)
    imageModal.newFiles.forEach(f => payload.append('images[]', f))

    const { data } = await api.post(`/rooms/${imageModal.room.id}/images`, payload)

    // Update the room in the store
    const idx = rooms.rooms.findIndex(r => r.id === imageModal.room.id)
    if (idx !== -1) rooms.rooms[idx] = data.room

    closeImageManager()
  } catch (e) {
    const errs = e.response?.data?.errors
    imageModal.error = errs
      ? Object.values(errs).flat().join(' · ')
      : e.response?.data?.message || 'Failed to save images.'
  } finally {
    imageModal.saving = false
    fileInputKey.value++
  }
}
</script>
