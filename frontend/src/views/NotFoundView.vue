<template>
  <div class="min-h-[80vh] flex items-center justify-center px-4">
    <div class="text-center max-w-md">
      <!-- Icon -->
      <div class="relative inline-block mb-8">
        <div class="w-28 h-28 bg-gradient-to-br from-indigo-500/10 to-violet-500/10 rounded-3xl flex items-center justify-center text-6xl mx-auto border border-indigo-100">
          🏨
        </div>
        <div class="absolute -top-2 -right-2 w-10 h-10 bg-gradient-to-br from-rose-500 to-pink-600 rounded-2xl flex items-center justify-center text-white font-black text-sm shadow-lg shadow-rose-500/30">
          404
        </div>
      </div>

      <h1 class="text-4xl font-black text-slate-900 mb-3">Page Not Found</h1>
      <p class="text-slate-500 text-lg mb-8 leading-relaxed">
        This page doesn't exist or has been moved. Let's get you back on track.
      </p>

      <div class="flex flex-col sm:flex-row gap-3 justify-center">
        <RouterLink to="/"
          class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 to-violet-600 text-white px-7 py-3.5 rounded-2xl font-bold text-sm shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:scale-[1.02] active:scale-[0.98] transition-all">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
          </svg>
          Go Home
        </RouterLink>
        <RouterLink to="/rooms"
          class="inline-flex items-center justify-center gap-2 border-2 border-slate-200 text-slate-600 px-7 py-3.5 rounded-2xl font-bold text-sm hover:border-indigo-300 hover:text-indigo-600 hover:bg-indigo-50/50 transition-all">
          Browse Rooms →
        </RouterLink>
      </div>
    </div>
  </div>
</template>
