<template>
  <div class="space-y-5">
    <div>
      <h1 class="text-2xl font-black text-slate-900">Review Moderation</h1>
      <p class="text-sm text-slate-400 mt-0.5 font-medium">Approve, reject, or remove guest reviews</p>
    </div>

    <!-- Tabs -->
    <div class="flex gap-2 bg-slate-100/80 p-1.5 rounded-2xl w-fit">
      <button v-for="tab in ['pending', 'approved', 'rejected']" :key="tab"
        @click="activeTab = tab; loadReviews()"
        :class="['px-5 py-2 rounded-xl text-sm capitalize font-bold transition-all duration-200',
          activeTab === tab
            ? 'bg-white text-slate-900 shadow-sm'
            : 'text-slate-500 hover:text-slate-700']">
        {{ tab }}
        <span v-if="tab === 'pending' && pendingCount"
          class="ml-1.5 bg-rose-500 text-white text-[10px] rounded-full px-1.5 py-0.5 font-black">
          {{ pendingCount }}
        </span>
      </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
      <div v-if="loading" class="p-16 text-center text-slate-400">
        <svg class="animate-spin h-7 w-7 mx-auto mb-3 text-indigo-400" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
        </svg>
        <p class="text-sm font-medium">Loading reviews...</p>
      </div>
      <div v-else-if="!reviews.length" class="p-16 text-center">
        <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-4">💬</div>
        <p class="font-black text-slate-700 text-lg mb-1">No {{ activeTab }} reviews</p>
        <p class="text-sm text-slate-400">Check back later</p>
      </div>
      <table v-else class="w-full text-sm">
        <thead>
          <tr class="bg-slate-50/80 border-b border-slate-100">
            <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.12em] text-slate-400">Guest</th>
            <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.12em] text-slate-400">Room</th>
            <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.12em] text-slate-400">Rating</th>
            <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.12em] text-slate-400">Comment</th>
            <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.12em] text-slate-400">Date</th>
            <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.12em] text-slate-400">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
          <tr v-for="review in reviews" :key="review.id"
            class="hover:bg-slate-50/60 transition-colors duration-100 group">
            <td class="px-6 py-4">
              <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-400 to-violet-500 flex items-center justify-center text-white text-xs font-black shrink-0 shadow-sm shadow-indigo-500/20">
                  {{ (review.user?.name || 'G')[0].toUpperCase() }}
                </div>
                <span class="font-bold text-slate-700 text-sm">{{ review.user?.name }}</span>
              </div>
            </td>
            <td class="px-6 py-4">
              <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-bold">
                {{ review.room?.room_number }}
              </span>
            </td>
            <td class="px-6 py-4"><StarRating :model-value="review.rating" /></td>
            <td class="px-6 py-4 max-w-xs">
              <p class="truncate text-slate-600 text-sm">{{ review.comment || '—' }}</p>
              <p v-if="review.admin_note" class="text-xs text-indigo-500 mt-0.5 font-medium">📝 {{ review.admin_note }}</p>
            </td>
            <td class="px-6 py-4 text-slate-400 whitespace-nowrap text-xs font-medium">
              {{ new Date(review.created_at).toLocaleDateString() }}
            </td>
            <td class="px-6 py-4">
              <div class="flex flex-col gap-1.5">
                <template v-if="activeTab === 'pending'">
                  <button @click="openNoteModal(review, 'approve')"
                    class="flex items-center gap-1 text-xs font-bold text-emerald-600 hover:text-emerald-700 hover:bg-emerald-50 px-2.5 py-1.5 rounded-lg transition-all">
                    ✓ Approve
                  </button>
                  <button @click="openNoteModal(review, 'reject')"
                    class="flex items-center gap-1 text-xs font-bold text-amber-600 hover:text-amber-700 hover:bg-amber-50 px-2.5 py-1.5 rounded-lg transition-all">
                    ✕ Reject
                  </button>
                </template>
                <button @click="deleteReview(review.id)"
                  class="flex items-center gap-1 text-xs font-bold text-slate-400 hover:text-rose-500 hover:bg-rose-50 px-2.5 py-1.5 rounded-lg transition-all">
                  🗑 Delete
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Pagination -->
      <div v-if="meta.last_page > 1" class="flex justify-center gap-2 p-5 border-t border-slate-100">
        <button v-for="p in meta.last_page" :key="p" @click="page = p; loadReviews()"
          :class="['w-10 h-10 rounded-xl text-sm font-bold transition-all hover:scale-105',
            page === p
              ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-500/30'
              : 'bg-slate-100 hover:bg-slate-200 text-slate-600']">
          {{ p }}
        </button>
      </div>
    </div>

    <!-- Admin Note Modal -->
    <div v-if="modal.open" class="fixed inset-0 bg-black/60 backdrop-blur-md flex items-center justify-center z-50 p-4">
      <div class="relative bg-white rounded-3xl shadow-2xl p-7 w-full max-w-md overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-0.5"
          :class="modal.action === 'approve' ? 'bg-gradient-to-r from-emerald-400 to-teal-400' : 'bg-gradient-to-r from-amber-400 to-orange-400'" />
        <h3 class="font-black text-slate-900 text-lg mb-1 capitalize">{{ modal.action }} Review</h3>
        <p class="text-sm text-slate-400 mb-5">Add an optional note for the guest.</p>
        <textarea v-model="modal.note" rows="3" placeholder="Admin note (optional)..."
          class="w-full border-2 border-slate-200 rounded-2xl px-4 py-3 text-sm font-medium bg-slate-50 focus:bg-white focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 resize-none mb-5 transition-all placeholder:text-slate-300" />
        <div class="flex gap-3 justify-end">
          <button @click="modal.open = false"
            class="px-5 py-2.5 text-sm text-slate-600 border-2 border-slate-200 rounded-xl hover:bg-slate-50 font-bold transition-all">
            Cancel
          </button>
          <button @click="confirmAction"
            :class="['px-5 py-2.5 text-sm text-white rounded-xl font-bold transition-all shadow-lg hover:scale-[1.02] active:scale-[0.98]',
              modal.action === 'approve'
                ? 'bg-gradient-to-r from-emerald-500 to-teal-600 shadow-emerald-500/30 hover:shadow-emerald-500/50'
                : 'bg-gradient-to-r from-amber-500 to-orange-500 shadow-amber-500/30 hover:shadow-amber-500/50']">
            Confirm {{ modal.action }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import api from '../../api/axios'
import StarRating from '../../components/StarRating.vue'

const activeTab    = ref('pending')
const reviews      = ref([])
const loading      = ref(false)
const page         = ref(1)
const meta         = ref({ last_page: 1 })
const pendingCount = ref(0)
const modal        = reactive({ open: false, review: null, action: '', note: '' })

onMounted(() => loadReviews())

async function loadReviews() {
  loading.value = true
  try {
    if (activeTab.value === 'pending') {
      const { data } = await api.get('/admin/reviews/pending', { params: { page: page.value } })
      reviews.value = data.data; meta.value = data; pendingCount.value = data.total
    } else {
      const { data } = await api.get('/reviews', { params: { status: activeTab.value, page: page.value } })
      reviews.value = data.data ?? data; meta.value = data
    }
  } finally { loading.value = false }
}

function openNoteModal(review, action) {
  modal.review = review; modal.action = action; modal.note = ''; modal.open = true
}

async function confirmAction() {
  const endpoint = modal.action === 'approve'
    ? `/admin/reviews/${modal.review.id}/approve`
    : `/admin/reviews/${modal.review.id}/reject`
  await api.put(endpoint, { admin_note: modal.note || null })
  modal.open = false; loadReviews()
}

async function deleteReview(id) {
  if (!confirm('Delete this review permanently?')) return
  await api.delete(`/admin/reviews/${id}`); loadReviews()
}
</script>
