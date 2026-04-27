<template>
  <!-- Floating button -->
  <div class="fixed bottom-6 right-6 z-50 flex flex-col items-end gap-3">

    <!-- Chat window -->
    <Transition
      enter-active-class="transition-all duration-300 ease-out"
      enter-from-class="opacity-0 scale-90 translate-y-4"
      enter-to-class="opacity-100 scale-100 translate-y-0"
      leave-active-class="transition-all duration-200 ease-in"
      leave-from-class="opacity-100 scale-100 translate-y-0"
      leave-to-class="opacity-0 scale-90 translate-y-4">
      <div v-if="open"
        class="w-[360px] max-h-[560px] flex flex-col rounded-3xl shadow-2xl shadow-black/30 overflow-hidden border"
        :class="theme.dark
          ? 'bg-[#0d1117] border-white/10'
          : 'bg-white border-slate-200'">

        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-4 flex items-center justify-between shrink-0">
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-2xl bg-white/20 flex items-center justify-center text-lg">🤖</div>
            <div>
              <p class="text-white font-bold text-sm leading-none">ADDIS ROYAL AI</p>
              <div class="flex items-center gap-1.5 mt-1">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse" />
                <span class="text-indigo-200 text-xs">Online — Ask me anything</span>
              </div>
            </div>
          </div>
          <button @click="open = false"
            class="w-7 h-7 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
            </svg>
          </button>
        </div>

        <!-- Messages -->
        <div ref="messagesEl"
          class="flex-1 overflow-y-auto px-4 py-4 space-y-3 min-h-0"
          :class="theme.dark ? 'bg-[#0d1117]' : 'bg-slate-50/80'">

          <!-- Welcome message -->
          <div class="flex items-start gap-2.5">
            <div class="w-7 h-7 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-sm shrink-0 mt-0.5">🤖</div>
            <div class="max-w-[80%] rounded-2xl rounded-tl-sm px-4 py-3 text-sm leading-relaxed"
              :class="theme.dark ? 'bg-white/8 text-slate-200' : 'bg-white text-slate-700 shadow-sm border border-slate-100'">
              Hello! I'm ADDIS AI — your assistant here at ADDIS ROYAL HOTEL. I can answer questions about the hotel, rooms, and pricing — or anything else you'd like to know. How can I help?
            </div>
          </div>

          <!-- Conversation -->
          <template v-for="(msg, i) in messages" :key="i">
            <!-- User -->
            <div v-if="msg.role === 'user'" class="flex justify-end">
              <div class="max-w-[80%] rounded-2xl rounded-tr-sm px-4 py-3 text-sm leading-relaxed bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-500/20">
                {{ msg.content }}
              </div>
            </div>
            <!-- Assistant -->
            <div v-else class="flex items-start gap-2.5">
              <div class="w-7 h-7 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-sm shrink-0 mt-0.5">🤖</div>
              <div class="max-w-[80%] rounded-2xl rounded-tl-sm px-4 py-3 text-sm leading-relaxed"
                :class="theme.dark ? 'bg-white/8 text-slate-200' : 'bg-white text-slate-700 shadow-sm border border-slate-100'">
                {{ msg.content }}
              </div>
            </div>
          </template>

          <!-- Typing indicator -->
          <div v-if="typing" class="flex items-start gap-2.5">
            <div class="w-7 h-7 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-sm shrink-0">🤖</div>
            <div class="rounded-2xl rounded-tl-sm px-4 py-3"
              :class="theme.dark ? 'bg-white/8' : 'bg-white shadow-sm border border-slate-100'">
              <div class="flex items-center gap-1">
                <span class="w-2 h-2 rounded-full bg-indigo-400 animate-bounce" style="animation-delay:0ms" />
                <span class="w-2 h-2 rounded-full bg-indigo-400 animate-bounce" style="animation-delay:150ms" />
                <span class="w-2 h-2 rounded-full bg-indigo-400 animate-bounce" style="animation-delay:300ms" />
              </div>
            </div>
          </div>
        </div>

        <!-- Quick suggestions (shown when no messages yet) -->
        <div v-if="messages.length === 0 && !typing"
          class="px-4 pb-3 flex flex-wrap gap-2 shrink-0"
          :class="theme.dark ? 'bg-[#0d1117]' : 'bg-slate-50/80'">
          <button v-for="s in suggestions" :key="s"
            @click="sendSuggestion(s)"
            class="text-xs px-3 py-1.5 rounded-full border font-medium transition-all hover:scale-[1.02]"
            :class="theme.dark
              ? 'border-white/10 text-slate-400 hover:border-indigo-500/50 hover:text-indigo-400 hover:bg-indigo-500/10'
              : 'border-slate-200 text-slate-500 hover:border-indigo-300 hover:text-indigo-600 hover:bg-indigo-50'">
            {{ s }}
          </button>
        </div>

        <!-- Input -->
        <div class="px-4 py-3 border-t shrink-0"
          :class="theme.dark ? 'border-white/10 bg-[#0d1117]' : 'border-slate-100 bg-white'">
          <div class="flex items-end gap-2">
            <textarea
              v-model="input"
              @keydown.enter.exact.prevent="send"
              placeholder="Ask me anything..."
              rows="1"
              class="flex-1 resize-none rounded-2xl px-4 py-2.5 text-sm outline-none transition-all max-h-24 leading-relaxed"
              :class="theme.dark
                ? 'bg-white/8 text-slate-200 placeholder-slate-600 border border-white/10 focus:border-indigo-500/50 focus:bg-white/10'
                : 'bg-slate-100 text-slate-800 placeholder-slate-400 border border-transparent focus:border-indigo-300 focus:bg-white focus:ring-2 focus:ring-indigo-500/10'"
              :disabled="typing"
              @input="autoResize"
              ref="inputEl" />
            <button @click="send" :disabled="!input.trim() || typing"
              class="w-10 h-10 rounded-2xl flex items-center justify-center shrink-0 transition-all disabled:opacity-40 disabled:cursor-not-allowed"
              :class="input.trim() && !typing
                ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-500/30 hover:scale-105 active:scale-95'
                : (theme.dark ? 'bg-white/8 text-slate-600' : 'bg-slate-100 text-slate-400')">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
              </svg>
            </button>
          </div>
          <p class="text-[10px] text-center mt-2"
            :class="theme.dark ? 'text-slate-700' : 'text-slate-400'">
            Powered by OpenAI · Press Enter to send
          </p>
        </div>
      </div>
    </Transition>

    <!-- Toggle button -->
    <button @click="open = !open"
      class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-600 text-white shadow-2xl shadow-indigo-500/40 hover:shadow-indigo-500/60 hover:scale-110 active:scale-95 transition-all flex items-center justify-center relative">
      <Transition
        enter-active-class="transition duration-200"
        enter-from-class="opacity-0 rotate-90 scale-50"
        enter-to-class="opacity-100 rotate-0 scale-100"
        leave-active-class="transition duration-150"
        leave-from-class="opacity-100 rotate-0 scale-100"
        leave-to-class="opacity-0 -rotate-90 scale-50"
        mode="out-in">
        <svg v-if="open" key="close" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        <svg v-else key="chat" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
        </svg>
      </Transition>
      <!-- Unread dot -->
      <span v-if="!open && unread"
        class="absolute -top-1 -right-1 w-4 h-4 bg-rose-500 rounded-full border-2 border-white text-[9px] font-black text-white flex items-center justify-center">
        {{ unread }}
      </span>
    </button>
  </div>
</template>

<script setup>
import { ref, nextTick, watch } from 'vue'
import { useThemeStore } from '../stores/theme'
import { useI18n } from 'vue-i18n'
import api from '../api/axios'

const theme = useThemeStore()
const { locale } = useI18n()

const open       = ref(false)
const input      = ref('')
const messages   = ref([])   // { role: 'user'|'assistant', content: string }
const typing     = ref(false)
const unread     = ref(0)
const messagesEl = ref(null)
const inputEl    = ref(null)

const suggestions = [
  'Do you have rooms available?',
  'What\'s the check-in time?',
  'What to do in Addis Ababa?',
  'Translate "hello" to Amharic',
]

// Clear unread when opened
watch(open, (val) => {
  if (val) unread.value = 0
})

async function send() {
  const text = input.value.trim()
  if (!text || typing.value) return

  input.value = ''
  resetTextarea()

  messages.value.push({ role: 'user', content: text })
  typing.value = true
  await scrollToBottom()

  try {
    const { data } = await api.post('/chat', {
      message: text,
      history: messages.value.slice(0, -1),
      locale:  locale.value,   // send selected UI language as a hint
    })

    messages.value.push({ role: 'assistant', content: data.reply })

    if (!open.value) unread.value++
  } catch (e) {
    const errMsg = e.response?.status === 429
      ? 'Too many messages. Please wait a moment.'
      : 'Sorry, I\'m having trouble right now. Please try again.'
    messages.value.push({ role: 'assistant', content: errMsg })
  } finally {
    typing.value = false
    await scrollToBottom()
  }
}

function sendSuggestion(text) {
  input.value = text
  send()
}

async function scrollToBottom() {
  await nextTick()
  if (messagesEl.value) {
    messagesEl.value.scrollTop = messagesEl.value.scrollHeight
  }
}

function autoResize(e) {
  const el = e.target
  el.style.height = 'auto'
  el.style.height = Math.min(el.scrollHeight, 96) + 'px'
}

function resetTextarea() {
  if (inputEl.value) {
    inputEl.value.style.height = 'auto'
  }
}
</script>
