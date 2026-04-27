<template>
  <div class="-mt-8 -mx-4 sm:-mx-6 lg:-mx-8">

    <!-- ── HERO ─────────────────────────────────────────────────────────── -->
    <section class="relative overflow-hidden min-h-screen flex items-center">
      <!-- Background image — full bleed, sharp -->
      <div class="absolute inset-0 bg-cover bg-center bg-no-repeat scale-105"
        style="background-image: url('/image/hero.jpg')" />

      <!-- Bottom-to-top dark fade so text is readable without killing the image -->
      <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-black/20" />

      <!-- Subtle left-side color tint for depth -->
      <div class="absolute inset-0 bg-gradient-to-r from-indigo-950/50 via-transparent to-transparent" />

      <!-- Soft vignette edges -->
      <div class="absolute inset-0"
        style="background: radial-gradient(ellipse at center, transparent 40%, rgba(0,0,0,0.55) 100%)" />

      <div class="relative w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 pt-48">
        <div class="text-center max-w-4xl mx-auto">

          <!-- Pill badge -->
          <div class="inline-flex items-center gap-2.5 bg-black/30 backdrop-blur-xl border border-white/[0.15] rounded-full px-5 py-2.5 text-sm text-white/80 mb-10 shadow-xl">
            <span class="relative flex h-2 w-2">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75" />
              <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-400 shadow-[0_0_8px_rgba(251,191,36,0.9)]" />
            </span>
            <span class="font-medium">{{ t('home.hero.badge') }}</span>
            <span class="text-white/30">·</span>
            <span class="text-amber-300 font-semibold">{{ t('home.hero.badgeBook') }}</span>
          </div>

          <!-- Headline -->
          <h1 class="text-5xl sm:text-7xl lg:text-8xl font-black text-white mb-6 leading-[1.0] tracking-tight drop-shadow-2xl">
            WELCOME TO
            <br>
            <span class="relative inline-block mt-2">
              <span class="bg-gradient-to-r from-amber-300 via-yellow-200 to-amber-400 bg-clip-text text-transparent">
                ADDIS ROYAL HOTEL
              </span>
              <span class="absolute -bottom-2 left-0 right-0 h-0.5 bg-gradient-to-r from-transparent via-amber-400/80 to-transparent" />
            </span>
          </h1>

          <p class="text-lg sm:text-xl text-white/70 mb-14 max-w-xl mx-auto leading-relaxed font-light drop-shadow-lg">
            Discover handpicked rooms, real-time availability, and seamless booking — all in one place.
          </p>

          <!-- Search card -->
          <div class="relative max-w-2xl mx-auto">
            <div class="absolute -inset-1 bg-gradient-to-r from-indigo-600/30 via-violet-600/30 to-pink-600/20 rounded-[28px] blur-xl opacity-60" />
            <div class="relative bg-white/[0.08] backdrop-blur-2xl border border-white/[0.18] rounded-3xl p-2 shadow-2xl">
              <div class="bg-white rounded-2xl shadow-inner overflow-hidden">
                <!-- Fields row -->
                <div class="flex items-stretch divide-x divide-slate-100">
                  <!-- Check In -->
                  <div class="flex-1 px-5 py-4">
                    <label class="text-[10px] text-slate-400 font-black uppercase tracking-[0.15em] block mb-1.5">{{ t('home.hero.checkIn') }}</label>
                    <input v-model="search.check_in" type="date" :min="today"
                      class="w-full text-slate-800 text-base font-semibold focus:outline-none bg-transparent cursor-pointer" />
                  </div>
                  <!-- Check Out -->
                  <div class="flex-1 px-5 py-4">
                    <label class="text-[10px] text-slate-400 font-black uppercase tracking-[0.15em] block mb-1.5">{{ t('home.hero.checkOut') }}</label>
                    <input v-model="search.check_out" type="date" :min="search.check_in || today"
                      class="w-full text-slate-800 text-base font-semibold focus:outline-none bg-transparent cursor-pointer" />
                  </div>
                  <!-- Guests -->
                  <div class="w-28 px-5 py-4">
                    <label class="text-[10px] text-slate-400 font-black uppercase tracking-[0.15em] block mb-1.5">{{ t('home.hero.guests') }}</label>
                    <input v-model.number="search.adults" type="number" min="1" max="10"
                      class="w-full text-slate-800 text-base font-semibold focus:outline-none bg-transparent" />
                  </div>
                  <!-- Search button inline -->
                  <div class="flex items-center px-3 py-3">
                    <button @click="goSearch"
                      class="relative overflow-hidden bg-gradient-to-r from-indigo-600 to-violet-600 text-white px-7 py-3.5 rounded-xl font-bold text-sm transition-all shadow-lg shadow-indigo-500/40 hover:shadow-indigo-500/60 hover:scale-[1.03] active:scale-[0.97] whitespace-nowrap group h-full flex items-center gap-2">
                      <span class="relative z-10 flex items-center gap-2">
                        {{ t('home.hero.search') }}
                        <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                      </span>
                      <div class="absolute inset-0 bg-gradient-to-r from-indigo-700 to-violet-700 opacity-0 group-hover:opacity-100 transition-opacity rounded-xl" />
                    </button>
                  </div>
                </div>
                <!-- Night count hint -->
                <div v-if="heroNights" class="px-5 pb-3 text-xs text-indigo-500 font-semibold -mt-1">
                  {{ t('home.hero.nights', { n: heroNights }) }}
                </div>
              </div>
            </div>
          </div>

          <!-- Trust badges -->
          <div class="flex items-center justify-center flex-wrap gap-6 mt-10 text-white/35 text-xs font-semibold">
            <span class="flex items-center gap-2">
              <svg class="w-3.5 h-3.5 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
              {{ t('home.hero.freeCancellation') }}
            </span>
            <span class="w-1 h-1 rounded-full bg-white/20" />
            <span class="flex items-center gap-2">
              <svg class="w-3.5 h-3.5 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
              {{ t('home.hero.bestPrice') }}
            </span>
            <span class="w-1 h-1 rounded-full bg-white/20" />
            <span class="flex items-center gap-2">
              <svg class="w-3.5 h-3.5 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
              {{ t('home.hero.support') }}
            </span>
          </div>
        </div>
      </div>

      <!-- Scroll indicator -->
      <div class="absolute bottom-10 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-white/25 animate-bounce">
        <span class="text-[10px] tracking-[0.2em] uppercase font-semibold">{{ t('home.hero.scroll') }}</span>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
      </div>
    </section>

    <!-- ── ABOUT + VIDEO ────────────────────────────────────────────────── -->
    <section class="py-24 px-4 sm:px-6 lg:px-8 relative overflow-hidden transition-colors duration-300"
      :class="theme.dark ? 'bg-[#0d1117]' : 'bg-white'">
      <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-slate-200 to-transparent" />
      <div class="max-w-7xl mx-auto">
        <div class="grid md:grid-cols-2 gap-14 items-center">

          <!-- Left: text -->
          <div class="space-y-6">
            <div class="inline-flex items-center gap-2 bg-amber-50 border border-amber-100 rounded-full px-4 py-1.5 text-xs font-black uppercase tracking-widest text-amber-600">
              {{ t('home.about.badge') }}
            </div>
            <h2 class="text-4xl font-black leading-tight"
              :class="theme.dark ? 'text-white' : 'text-slate-900'">
              <span class="text-amber-500">ADDIS ROYAL</span> HOTEL
            </h2>
            <p class="text-sm font-bold uppercase tracking-widest"
              :class="theme.dark ? 'text-slate-400' : 'text-slate-500'">
              {{ t('home.about.subtitle') }}
            </p>
            <p class="leading-relaxed" :class="theme.dark ? 'text-slate-300' : 'text-slate-600'">
              {{ t('home.about.desc1') }}
            </p>
            <p class="leading-relaxed" :class="theme.dark ? 'text-slate-300' : 'text-slate-600'">
              {{ t('home.about.desc2') }}
            </p>
            <div class="flex flex-wrap gap-4 pt-2">
              <div v-for="badge in aboutBadges" :key="badge.text"
                class="flex items-center gap-2 rounded-xl px-4 py-2.5 border"
                :class="theme.dark ? 'bg-white/5 border-white/10' : 'bg-slate-50 border-slate-100'">
                <span class="text-lg">{{ badge.icon }}</span>
                <span class="text-sm font-bold" :class="theme.dark ? 'text-slate-200' : 'text-slate-700'">{{ badge.text }}</span>
              </div>
            </div>
            <RouterLink to="/about"
              class="inline-flex items-center gap-2 bg-gradient-to-r from-amber-500 to-orange-500 text-white px-6 py-3 rounded-xl font-bold text-sm hover:from-amber-600 hover:to-orange-600 transition-all shadow-lg shadow-amber-500/30 hover:scale-[1.02]">
              {{ t('home.about.learnMore') }}
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </RouterLink>
          </div>

          <!-- Right: Room image gallery slideshow -->
          <div class="relative">
            <div class="absolute -inset-3 bg-gradient-to-r from-amber-400/20 via-orange-400/20 to-amber-400/20 rounded-[28px] blur-xl" />

            <!-- Main large image -->
            <div class="relative rounded-2xl overflow-hidden shadow-2xl shadow-black/30 aspect-[4/3]"
              :class="theme.dark ? 'border border-white/10' : 'border border-slate-200/60'">
              <Transition name="gallery-fade" mode="out-in">
                <img :key="galleryIndex"
                  :src="gallerySlides[galleryIndex].img"
                  :alt="gallerySlides[galleryIndex].label"
                  class="w-full h-full object-cover" />
              </Transition>

              <!-- Overlay label -->
              <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent px-6 py-5">
                <p class="text-white font-black text-xl">{{ gallerySlides[galleryIndex].label }}</p>
                <p class="text-white/60 text-sm mt-0.5">{{ gallerySlides[galleryIndex].desc }}</p>
              </div>

              <!-- Prev / Next arrows -->
              <button @click="prevSlide"
                class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/40 hover:bg-black/70 backdrop-blur-sm flex items-center justify-center text-white transition-all hover:scale-110">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
              </button>
              <button @click="nextSlide"
                class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/40 hover:bg-black/70 backdrop-blur-sm flex items-center justify-center text-white transition-all hover:scale-110">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
              </button>
            </div>

            <!-- Thumbnail strip -->
            <div class="flex gap-2 mt-3">
              <button v-for="(slide, i) in gallerySlides" :key="i"
                @click="galleryIndex = i; resetTimer()"
                class="flex-1 rounded-xl overflow-hidden aspect-video transition-all duration-200"
                :class="i === galleryIndex
                  ? 'ring-2 ring-amber-500 ring-offset-2 opacity-100 scale-[1.04]'
                  : 'opacity-50 hover:opacity-80'">
                <img :src="slide.img" :alt="slide.label" class="w-full h-full object-cover" />
              </button>
            </div>

            <!-- Dot indicators -->
            <div class="flex justify-center gap-1.5 mt-3">
              <button v-for="(_, i) in gallerySlides" :key="i"
                @click="galleryIndex = i; resetTimer()"
                class="rounded-full transition-all duration-300"
                :class="i === galleryIndex ? 'w-5 h-2 bg-amber-500' : 'w-2 h-2 bg-slate-300 hover:bg-slate-400'" />
            </div>

            <!-- Decorative corner badge -->
            <div class="absolute -bottom-4 -left-4 bg-gradient-to-br from-amber-500 to-orange-600 text-white rounded-2xl px-4 py-3 shadow-xl shadow-amber-500/40 z-10">
              <p class="text-xs font-black uppercase tracking-widest opacity-80">Est.</p>
              <p class="text-2xl font-black leading-none">2018</p>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ── FEATURES ──────────────────────────────────────────────────────── -->
    <section class="py-28 px-4 sm:px-6 lg:px-8 relative overflow-hidden transition-colors duration-300"
      :class="theme.dark ? 'bg-[#0d1117]' : 'bg-white'">
      <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-slate-200 to-transparent" />
      <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-indigo-50 rounded-full blur-3xl opacity-60" />

      <div class="max-w-7xl mx-auto relative">
        <div class="text-center mb-16">
          <div class="inline-flex items-center gap-2 bg-indigo-50 border border-indigo-100 rounded-full px-4 py-1.5 text-xs font-black uppercase tracking-widest text-indigo-600 mb-5">
            {{ t('home.features.badge') }}
          </div>
          <h2 class="text-5xl font-black leading-tight"
            :class="theme.dark ? 'text-white' : 'text-slate-900'">{{ t('home.features.title') }}<br>
            <span :class="theme.dark ? 'text-slate-500 font-light' : 'text-slate-400 font-light'">{{ t('home.features.titleLight') }}</span>
          </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
          <div v-for="(f, i) in features" :key="f.title"
            class="group relative rounded-3xl border p-8 hover:border-transparent hover:shadow-2xl transition-all duration-500 overflow-hidden cursor-default"
            :class="[theme.dark ? 'bg-white/5 border-white/10 hover:shadow-slate-900/80' : 'bg-white border-slate-100 hover:shadow-slate-200/80']"
            :style="`transition-delay:${i * 60}ms`">
            <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-3xl"
              :class="f.hoverBg" />
            <div class="absolute top-0 left-8 right-8 h-px opacity-0 group-hover:opacity-100 transition-opacity duration-300"
              :class="f.accent" />
            <div class="relative">
              <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-sm group-hover:scale-110 group-hover:-rotate-3 transition-transform duration-300"
                :class="f.iconBg">{{ f.icon }}</div>
              <h3 class="font-black text-xl mb-3" :class="theme.dark ? 'text-white' : 'text-slate-900'">{{ f.title }}</h3>
              <p class="leading-relaxed text-sm" :class="theme.dark ? 'text-slate-400' : 'text-slate-500'">{{ f.desc }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ── ROOM TYPES ────────────────────────────────────────────────────── -->
    <section class="py-28 px-4 sm:px-6 lg:px-8 relative overflow-hidden transition-colors duration-300"
      :class="theme.dark ? 'bg-[#080d14]' : 'bg-slate-50'">
      <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-slate-200 to-transparent" />
      <div class="max-w-7xl mx-auto">
        <div class="flex items-end justify-between mb-12">
          <div>
            <div class="inline-flex items-center gap-2 bg-violet-50 border border-violet-100 rounded-full px-4 py-1.5 text-xs font-black uppercase tracking-widest text-violet-600 mb-4">
              {{ t('home.roomTypes.badge') }}
            </div>
            <h2 class="text-5xl font-black" :class="theme.dark ? 'text-white' : 'text-slate-900'">{{ t('home.roomTypes.title') }}<br>{{ t('home.roomTypes.titleSub') }}</h2>
          </div>
          <RouterLink to="/rooms"
            class="hidden sm:flex items-center gap-2 text-sm font-bold text-indigo-600 hover:text-indigo-700 transition-colors group bg-indigo-50 hover:bg-indigo-100 px-5 py-2.5 rounded-2xl">
            {{ t('home.roomTypes.viewAll') }}
            <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
          </RouterLink>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
          <RouterLink v-for="room in roomTypes" :key="room.value" :to="`/rooms?type=${room.value}`"
            class="group relative overflow-hidden rounded-3xl aspect-[3/4] flex flex-col justify-end p-6 cursor-pointer">
            <!-- Real room photo -->
            <img :src="room.img" :alt="room.label"
              class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" />
            <!-- Dark overlay always -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-black/10" />
            <!-- Hover color tint -->
            <div class="absolute inset-0 opacity-0 group-hover:opacity-40 transition-opacity duration-500"
              :class="room.tint" />
            <div class="relative z-10">
              <div class="text-3xl mb-2 group-hover:scale-110 group-hover:-rotate-6 transition-transform duration-300 inline-block drop-shadow-lg">{{ room.icon }}</div>
              <p class="font-black text-white text-xl capitalize leading-tight drop-shadow-lg">{{ room.label }}</p>
              <p class="text-white/70 text-xs mt-1">{{ room.sub }}</p>
              <div class="mt-3 inline-flex items-center gap-1.5 text-white/60 text-xs font-bold group-hover:text-white group-hover:gap-2.5 transition-all duration-200">
                {{ t('home.roomTypes.explore') }}
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
              </div>
            </div>
          </RouterLink>
        </div>
      </div>
    </section>

    <!-- ── STATS ─────────────────────────────────────────────────────────── -->
    <section class="relative overflow-hidden py-20 px-4 sm:px-6 lg:px-8">
      <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 via-violet-600 to-purple-700" />
      <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(255,255,255,0.1),transparent_60%)]" />
      <div class="absolute inset-0"
        style="background-image:linear-gradient(rgba(255,255,255,0.03) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.03) 1px,transparent 1px);background-size:40px 40px" />
      <div class="relative max-w-7xl mx-auto grid grid-cols-2 sm:grid-cols-4 gap-8 text-center text-white">
        <div v-for="s in liveStats" :key="s.label" class="group">
          <p class="text-5xl font-black mb-2 group-hover:scale-110 transition-transform duration-200 inline-block">
            {{ s.value }}
          </p>
          <p class="text-white/60 text-sm font-semibold uppercase tracking-widest">{{ s.label }}</p>
        </div>
      </div>
    </section>

    <!-- ── CTA ───────────────────────────────────────────────────────────── -->
    <section v-if="!auth.isLoggedIn" class="relative overflow-hidden py-32 px-4 sm:px-6 lg:px-8">
      <div class="absolute inset-0 bg-[#020817]" />
      <div class="absolute inset-0 bg-gradient-to-br from-indigo-950/60 to-violet-950/40" />
      <div class="absolute inset-0 bg-[radial-gradient(ellipse_60%_60%_at_50%_50%,rgba(99,102,241,0.12),transparent)]" />
      <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-indigo-500/40 to-transparent" />

      <div class="relative max-w-2xl mx-auto text-center">
        <div class="inline-flex items-center gap-2 bg-white/[0.06] border border-white/[0.1] rounded-full px-4 py-1.5 text-xs font-black uppercase tracking-widest text-indigo-400 mb-6">
          {{ t('home.cta.badge') }}
        </div>
        <h2 class="text-6xl font-black text-white mb-5 leading-tight">
          {{ t('home.cta.title') }}<br>
          <span class="bg-gradient-to-r from-indigo-400 to-violet-400 bg-clip-text text-transparent">{{ t('home.cta.titleSpan') }}</span>
        </h2>
        <p class="text-slate-400 mb-12 text-lg font-light">{{ t('home.cta.subtitle') }}</p>
        <div class="flex gap-4 justify-center flex-wrap">
          <RouterLink to="/register"
            class="relative overflow-hidden bg-gradient-to-r from-indigo-600 to-violet-600 text-white px-10 py-4 rounded-2xl font-bold text-base hover:scale-[1.03] active:scale-[0.97] transition-all shadow-xl shadow-indigo-500/30 hover:shadow-indigo-500/50 group">
            <span class="relative z-10">{{ t('home.cta.createAccount') }}</span>
            <div class="absolute inset-0 bg-gradient-to-r from-indigo-700 to-violet-700 opacity-0 group-hover:opacity-100 transition-opacity" />
          </RouterLink>
          <RouterLink to="/login"
            class="border border-white/15 text-white px-10 py-4 rounded-2xl font-bold text-base hover:bg-white/8 hover:border-white/25 transition-all backdrop-blur-sm">
            {{ t('home.cta.signIn') }}
          </RouterLink>
        </div>
      </div>
    </section>

    <section v-if="auth.isStaff" class="relative overflow-hidden py-14 px-4 sm:px-6 lg:px-8 text-center">
      <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-violet-600" />
      <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(255,255,255,0.1),transparent_70%)]" />
      <div class="relative">
        <p class="text-indigo-200 text-sm mb-5 font-medium">{{ t('home.cta.signedInAs') }} <span class="font-bold text-white">{{ auth.role }}</span></p>
        <RouterLink to="/admin/bookings"
          class="inline-flex items-center gap-2.5 bg-white text-indigo-700 px-8 py-3.5 rounded-2xl font-bold hover:bg-indigo-50 transition-all shadow-xl hover:scale-[1.03] active:scale-[0.97]">
          {{ auth.isAdmin ? t('home.cta.openAdmin') : t('home.cta.openStaff') }}
        </RouterLink>
      </div>
    </section>
  </div>
</template>

<script setup>
import { reactive, ref, computed, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { useI18n } from 'vue-i18n'
import { useAuthStore } from '../stores/auth'
import { useThemeStore } from '../stores/theme'
import api from '../api/axios'

const { t } = useI18n()
const router = useRouter()
const auth   = useAuthStore()
const theme  = useThemeStore()
const today  = new Date().toISOString().split('T')[0]
const search = reactive({ check_in: '', check_out: '', adults: 1 })

const heroNights = computed(() => {
  if (!search.check_in || !search.check_out) return null
  const diff = (new Date(search.check_out) - new Date(search.check_in)) / 86400000
  return diff > 0 ? diff : null
})

// ── Gallery slideshow ─────────────────────────────────────────────────────────
const gallerySlides = [
  { img: '/image/room-suite.jpg',   label: 'Luxury Suite',    desc: 'Spacious suite with panoramic city views' },
  { img: '/image/room-deluxe.jpg',  label: 'Deluxe Room',     desc: 'Premium comfort with elegant furnishings' },
  { img: '/image/room-double.jpg',  label: 'Double Room',     desc: 'Perfect for couples and pairs' },
  { img: '/image/room-single.jpg',  label: 'Single Room',     desc: 'Cozy and modern for solo travelers' },
  { img: '/image/room-default.jpg', label: 'Hotel Lobby',     desc: 'Grand entrance and reception area' },
]
const galleryIndex = ref(0)
let galleryTimer = null

function nextSlide() { galleryIndex.value = (galleryIndex.value + 1) % gallerySlides.length }
function prevSlide() { galleryIndex.value = (galleryIndex.value - 1 + gallerySlides.length) % gallerySlides.length }
function resetTimer() {
  clearInterval(galleryTimer)
  galleryTimer = setInterval(nextSlide, 4000)
}

// ── Live stats from backend ───────────────────────────────────────────────────
const rawStats = ref({ guests: 0, rooms: 0, rating: 0, bookings: 0 })

onMounted(async () => {
  resetTimer()
  try {
    const { data } = await api.get('/stats')
    rawStats.value = data
  } catch { /* show zeros if server unreachable */ }
})

onUnmounted(() => clearInterval(galleryTimer))

const liveStats = computed(() => [
  {
    value: rawStats.value.guests > 0 ? rawStats.value.guests + '+' : '—',
    label: t('home.stats.registeredGuests')
  },
  {
    value: rawStats.value.rooms > 0 ? rawStats.value.rooms + '' : '—',
    label: t('home.stats.availableRooms')
  },
  {
    value: rawStats.value.rating > 0 ? rawStats.value.rating + '★' : '—',
    label: t('home.stats.avgRating')
  },
  {
    value: rawStats.value.bookings > 0 ? rawStats.value.bookings + '+' : '—',
    label: t('home.stats.completedBookings')
  },
])

const aboutBadges = computed(() => [
  { icon: '🏆', text: t('home.about.badges.award') },
  { icon: '✈️', text: t('home.about.badges.airport') },
  { icon: '🌟', text: t('home.about.badges.service') },
  { icon: '🍽️', text: t('home.about.badges.dining') },
])

const features = computed(() => [
  {
    icon: '🏨', title: t('home.features.curated'),
    desc: t('home.features.curatedDesc'),
    iconBg: 'bg-indigo-50', hoverBg: 'bg-gradient-to-br from-indigo-50/80 to-white',
    accent: 'bg-gradient-to-r from-transparent via-indigo-400 to-transparent'
  },
  {
    icon: '⚡', title: t('home.features.instant'),
    desc: t('home.features.instantDesc'),
    iconBg: 'bg-violet-50', hoverBg: 'bg-gradient-to-br from-violet-50/80 to-white',
    accent: 'bg-gradient-to-r from-transparent via-violet-400 to-transparent'
  },
  {
    icon: '🔒', title: t('home.features.secure'),
    desc: t('home.features.secureDesc'),
    iconBg: 'bg-emerald-50', hoverBg: 'bg-gradient-to-br from-emerald-50/80 to-white',
    accent: 'bg-gradient-to-r from-transparent via-emerald-400 to-transparent'
  },
])

const roomTypes = computed(() => [
  { value: 'single', label: t('home.roomTypes.single'), icon: '🛏️', sub: t('home.roomTypes.singleSub'), img: '/image/room-single.jpg', tint: 'bg-indigo-600' },
  { value: 'double', label: t('home.roomTypes.double'), icon: '🛏️', sub: t('home.roomTypes.doubleSub'), img: '/image/room-double.jpg', tint: 'bg-violet-600' },
  { value: 'suite',  label: t('home.roomTypes.suite'),  icon: '🌟', sub: t('home.roomTypes.suiteSub'),  img: '/image/room-suite.jpg',  tint: 'bg-pink-600' },
  { value: 'deluxe', label: t('home.roomTypes.deluxe'), icon: '👑', sub: t('home.roomTypes.deluxeSub'), img: '/image/room-deluxe.jpg', tint: 'bg-amber-600' },
])

function goSearch() {
  const q = {}
  if (search.check_in)   q.check_in  = search.check_in
  if (search.check_out)  q.check_out = search.check_out
  if (search.adults > 1) q.adults    = search.adults
  router.push({ name: 'rooms', query: q })
}
</script>


<style scoped>
.gallery-fade-enter-active,
.gallery-fade-leave-active {
  transition: opacity 0.6s ease, transform 0.6s ease;
}
.gallery-fade-enter-from {
  opacity: 0;
  transform: scale(1.04);
}
.gallery-fade-leave-to {
  opacity: 0;
  transform: scale(0.97);
}
</style>
