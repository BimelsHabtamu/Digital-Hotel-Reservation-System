<template>
  <div class="max-w-5xl mx-auto py-12 px-4 space-y-12">

    <!-- Header -->
    <div class="text-center space-y-4">
      <div class="inline-flex items-center gap-2 bg-indigo-50 border border-indigo-100 text-indigo-600 text-xs font-bold uppercase tracking-widest px-4 py-2 rounded-full">
        Get In Touch
      </div>
      <h1 class="text-4xl font-black text-slate-900">Contact <span class="bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">Us</span></h1>
      <p class="text-slate-500 text-lg max-w-xl mx-auto">We're here to help. Reach out for reservations, inquiries, or just to say hello.</p>
    </div>

    <div class="grid md:grid-cols-2 gap-10">

      <!-- Contact info -->
      <div class="space-y-6">
        <div v-for="info in contactInfo" :key="info.label"
          class="flex items-start gap-4 bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
          <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-white text-lg shrink-0 shadow-md shadow-indigo-500/30">
            {{ info.icon }}
          </div>
          <div>
            <div class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-0.5">{{ info.label }}</div>
            <div class="font-semibold text-slate-800">{{ info.value }}</div>
            <div v-if="info.sub" class="text-sm text-slate-400 mt-0.5">{{ info.sub }}</div>
          </div>
        </div>

        <!-- Map placeholder -->
        <div class="bg-gradient-to-br from-indigo-50 to-violet-50 border border-indigo-100 rounded-2xl p-8 text-center">
          <div class="text-4xl mb-3">📍</div>
          <div class="font-bold text-slate-700">Addis Ababa, Ethiopia</div>
          <div class="text-sm text-slate-400 mt-1">Bole Sub-City, Woreda 03</div>
        </div>
      </div>

      <!-- Contact form -->
      <div class="bg-white border border-slate-100 rounded-2xl p-8 shadow-sm">
        <h2 class="text-xl font-black text-slate-900 mb-6">Send a Message</h2>
        <form @submit.prevent="handleSubmit" class="space-y-4">
          <div>
            <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-1.5">Full Name</label>
            <input v-model="form.name" type="text" required placeholder="Your name"
              class="w-full border-2 border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 transition-all bg-slate-50 focus:bg-white" />
          </div>
          <div>
            <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-1.5">Email</label>
            <input v-model="form.email" type="email" required placeholder="you@example.com"
              class="w-full border-2 border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 transition-all bg-slate-50 focus:bg-white" />
          </div>
          <div>
            <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-1.5">Subject</label>
            <select v-model="form.subject"
              class="w-full border-2 border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 transition-all bg-slate-50 focus:bg-white">
              <option value="reservation">Reservation Inquiry</option>
              <option value="support">Guest Support</option>
              <option value="feedback">Feedback</option>
              <option value="other">Other</option>
            </select>
          </div>
          <div>
            <label class="block text-[11px] font-black uppercase tracking-widest text-slate-400 mb-1.5">Message</label>
            <textarea v-model="form.message" required rows="4" placeholder="How can we help you?"
              class="w-full border-2 border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 transition-all bg-slate-50 focus:bg-white resize-none" />
          </div>

          <div v-if="sent" class="flex items-center gap-2 bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm px-4 py-3 rounded-xl">
            ✅ Message sent! We'll get back to you within 24 hours.
          </div>

          <button type="submit" :disabled="sending"
            class="w-full bg-gradient-to-r from-indigo-600 to-violet-600 text-white py-3.5 rounded-xl font-bold text-sm disabled:opacity-60 transition-all shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:scale-[1.02] active:scale-[0.98]">
            {{ sending ? 'Sending...' : 'Send Message' }}
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const form = ref({ name: '', email: '', subject: 'reservation', message: '' })
const sending = ref(false)
const sent = ref(false)

const contactInfo = [
  { icon: '📞', label: 'Phone', value: '+251 929 854 361', sub: 'Mon–Sun, 8am–10pm' },
  { icon: '✉️', label: 'Email', value: 'info@ADDIS ROYAL.com', sub: 'We reply within 24 hours' },
  { icon: '🏨', label: 'Address', value: 'Bole Road, Addis Ababa', sub: 'Ethiopia' },
  { icon: '🕐', label: 'Reception Hours', value: '24 / 7', sub: 'Always here for you' },
]

async function handleSubmit() {
  sending.value = true
  // Simulate send (no backend endpoint for contact form)
  await new Promise(r => setTimeout(r, 1000))
  sent.value = true
  sending.value = false
  form.value = { name: '', email: '', subject: 'reservation', message: '' }
  setTimeout(() => sent.value = false, 5000)
}
</script>

