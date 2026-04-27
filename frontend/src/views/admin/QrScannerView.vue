<template>
  <div class="max-w-md mx-auto">
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
      <div class="bg-gradient-to-r from-indigo-600 to-violet-600 px-6 py-5">
        <p class="text-indigo-200 text-xs font-bold uppercase tracking-widest">Reception</p>
        <h1 class="text-white text-2xl font-black mt-0.5">Guest Check-in</h1>
        <p class="text-indigo-200 text-sm mt-1">Scan or enter a booking QR token</p>
      </div>
      <div class="p-6">
        <QrScanner />
      </div>
    </div>
  </div>
</template>

<script setup>
import QrScanner from '../../components/QrScanner.vue'
</script>
