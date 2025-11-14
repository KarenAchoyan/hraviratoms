<template>
  <div class="min-h-screen bg-gradient-to-br from-rose-50 via-amber-50/30 via-white to-rose-50 relative overflow-hidden">
    <!-- Animated background gradient -->
    <div class="fixed inset-0 bg-gradient-to-br from-rose-100/20 via-amber-100/10 to-rose-100/20 animate-gradient-shift-bg"></div>
    
    <!-- Floating decorative elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
      <!-- Floating flowers -->
      <div 
        v-for="i in 20" 
        :key="i"
        class="absolute animate-float-flower"
        :style="{
          left: Math.random() * 100 + '%',
          top: Math.random() * 100 + '%',
          animationDelay: Math.random() * 10 + 's',
          animationDuration: (Math.random() * 10 + 15) + 's'
        }"
      >
        <svg :width="Math.random() * 30 + 20" :height="Math.random() * 30 + 20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="opacity-25">
          <path d="M12 2L13.5 8.5L20 10L13.5 11.5L12 18L10.5 11.5L4 10L10.5 8.5L12 2Z" fill="currentColor" class="text-rose-300"/>
          <circle cx="12" cy="10" r="2" fill="currentColor" class="text-amber-200"/>
        </svg>
      </div>
      
      <!-- Floating leaves -->
      <div 
        v-for="i in 12" 
        :key="'leaf-' + i"
        class="absolute animate-float-leaf"
        :style="{
          left: Math.random() * 100 + '%',
          top: Math.random() * 100 + '%',
          animationDelay: Math.random() * 8 + 's',
          animationDuration: (Math.random() * 8 + 12) + 's',
          transform: `rotate(${Math.random() * 360}deg)`
        }"
      >
        <svg :width="Math.random() * 25 + 15" :height="Math.random() * 25 + 15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="opacity-20">
          <path d="M12 2C8 2 5 5 5 9C5 13 8 16 12 18C16 16 19 13 19 9C19 5 16 2 12 2Z" fill="currentColor" class="text-emerald-300"/>
        </svg>
      </div>
      
      <!-- Floating sparkles -->
      <div 
        v-for="i in 8" 
        :key="'sparkle-' + i"
        class="absolute animate-sparkle"
        :style="{
          left: Math.random() * 100 + '%',
          top: Math.random() * 100 + '%',
          animationDelay: Math.random() * 5 + 's',
          animationDuration: (Math.random() * 3 + 2) + 's'
        }"
      >
        <div class="w-1 h-1 bg-amber-300 rounded-full blur-sm"></div>
      </div>
    </div>

    <!-- Content Container -->
    <div class="relative z-10">
      <!-- Hero Section -->
      <section class="min-h-screen flex flex-col items-center justify-center px-4 py-12 relative">
        <!-- Decorative top border -->
        <div class="absolute top-0 left-0 right-0 h-40 bg-gradient-to-b from-rose-100/60 to-transparent"></div>

        <!-- Floating ribbons -->
        <div class="absolute top-16 left-10 hidden lg:block">
          <div class="w-44 h-44 rounded-full border border-rose-200/60" :class="['hero-orb']"></div>
        </div>
        <div class="absolute top-32 right-24 hidden xl:block">
          <div class="w-24 h-64 rounded-full bg-gradient-to-b from-rose-200/30 via-amber-200/30 to-transparent blur-2xl hero-ribbon"></div>
        </div>

        <!-- Main invitation card -->
        <div class="max-w-5xl w-full relative mt-[20px]">
          <div class="grid lg:grid-cols-[1.2fr_0.8fr] gap-10 items-center">
            <!-- Card background with shadow -->
            <div class="bg-white/95 backdrop-blur-md rounded-[3rem] shadow-2xl p-8 sm:p-12 md:p-16 border border-rose-200/60 relative overflow-hidden transform hover:scale-[1.01] transition-all duration-500">
              <!-- Animated gradient overlay -->
              <div class="absolute inset-0 bg-gradient-to-br from-rose-50/40 via-amber-50/30 to-rose-50/40 animate-gradient-shift-subtle opacity-60"></div>

              <!-- Decorative corner elements -->
              <div class="absolute top-0 left-0 w-36 h-36 opacity-15">
                <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-rose-400">
                  <path d="M0 0 L100 0 L0 100 Z" fill="currentColor"/>
                </svg>
              </div>
              <div class="absolute bottom-0 right-0 w-36 h-36 opacity-15 rotate-180">
                <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-rose-400">
                  <path d="M0 0 L100 0 L0 100 Z" fill="currentColor"/>
                </svg>
              </div>

              <!-- Decorative corner flowers -->
              <div class="absolute top-4 right-4 text-2xl opacity-25 animate-bloom">🌸</div>
              <div class="absolute bottom-4 left-4 text-2xl opacity-25 animate-bloom" style="animation-delay: 1s">🌺</div>

              <!-- Top decorative line -->
              <div class="flex items-center justify-center mb-8" v-reveal="'fade'">
                <div class="flex-1 h-px bg-gradient-to-r from-transparent via-rose-300 to-transparent"></div>
                <div class="mx-4 text-4xl animate-bloom">🌸</div>
                <div class="flex-1 h-px bg-gradient-to-r from-transparent via-rose-300 to-transparent"></div>
              </div>

              <!-- Invitation text -->
              <div class="text-center mb-8" v-reveal="'fade-up'">
                <div class="inline-flex items-center gap-3 px-5 py-2 rounded-full border border-rose-200/60 bg-white/70 shadow-sm">
                  <span class="w-2 h-2 rounded-full bg-rose-400 animate-pulse"></span>
                  <span class="text-xs sm:text-sm text-rose-500 tracking-[0.4em] uppercase font-medium">Հարսանյաց հրավեր</span>
                  <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse" style="animation-delay: 0.4s"></span>
                </div>
                <div class="text-xs sm:text-sm text-amber-600/70 font-light mt-4">
                  Սիրով հրավիրում ենք ձեր ներկայությունը մեր մեծ օրվա համար
                </div>
              </div>

              <!-- Names -->
              <div class="text-center mb-12 relative z-10" v-reveal="'zoom'">
                <div class="text-5xl sm:text-6xl md:text-7xl font-bold mb-4 font-shatrvan leading-tight">
                  <div class="inline-block bg-gradient-to-r from-rose-500 via-rose-400 to-rose-600 bg-clip-text text-transparent animate-name-glow drop-shadow-sm">
                    Դավիթ
                  </div>
                </div>
                <div class="flex items-center justify-center gap-4 mb-4">
                  <div class="flex-1 h-[1px] bg-gradient-to-r from-transparent via-amber-300/60 to-rose-300/60"></div>
                  <div class="relative text-3xl sm:text-4xl animate-heart-beat drop-shadow-sm">
                    <span class="absolute inset-0 blur-md opacity-50 text-amber-200">💕</span>
                    <span class="relative">💕</span>
                  </div>
                  <div class="flex-1 h-[1px] bg-gradient-to-r from-rose-300/60 via-amber-300/60 to-transparent"></div>
                </div>
                <div class="text-5xl sm:text-6xl md:text-7xl font-bold mb-6 font-shatrvan leading-tight">
                  <div class="inline-block bg-gradient-to-r from-amber-500 via-amber-400 to-amber-600 bg-clip-text text-transparent animate-name-glow-reverse drop-shadow-sm">
                    Սոնա
                  </div>
                </div>
              </div>

              <!-- Date & CTA -->
              <div class="flex flex-col items-center gap-6 mb-10 relative z-10" v-reveal="'scale'">
                <div class="flex flex-wrap items-center justify-center gap-3">
                  <div class="inline-flex items-center gap-3 px-6 py-3 bg-gradient-to-r from-rose-100/80 via-amber-100/80 to-rose-100/80 rounded-full border border-rose-200/60 shadow-lg backdrop-blur-sm">
                    <span class="text-xl">📅</span>
                    <div>
                      <div class="text-sm text-rose-500 uppercase tracking-[0.25em]">Ամսաթիվ</div>
                      <div class="text-lg sm:text-xl text-rose-700 font-semibold font-shatrvan">15.08.2025</div>
                    </div>
                  </div>
                  <div class="inline-flex items-center gap-3 px-6 py-3 bg-gradient-to-r from-amber-100/80 via-rose-100/80 to-amber-100/80 rounded-full border border-amber-200/60 shadow-lg backdrop-blur-sm">
                    <span class="text-xl">📍</span>
                    <div>
                      <div class="text-sm text-amber-500 uppercase tracking-[0.25em]">Վայր</div>
                      <div class="text-lg text-amber-700 font-semibold font-shatrvan">Երևան, Աբովյան 20</div>
                    </div>
                  </div>
                </div>
                <button
                  @click="scrollToDetails"
                  class="inline-flex items-center gap-3 px-7 py-3 rounded-full bg-gradient-to-r from-rose-400 via-amber-400 to-rose-400 text-white shadow-lg hover:shadow-xl font-medium transition-all duration-300 hover:scale-105">
                  <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-white"></span>
                  </span>
                  Մանրամասներ
                </button>
              </div>

              <!-- Countdown Timer -->
              <div class="mb-8 relative z-10" v-reveal="'rise'">
                <div class="text-center mb-6">
                  <div class="text-xs sm:text-sm text-rose-400/80 font-light tracking-wider uppercase mb-3">
                    Մինչ մեր օրը
                  </div>
                  <div class="w-32 h-[1px] bg-gradient-to-r from-transparent via-rose-300/60 to-transparent mx-auto"></div>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-5 max-w-xl mx-auto">
                  <div class="hero-countdown-card">
                    <div class="hero-countdown-inner">
                      <div class="hero-countdown-number">
                        {{ days }}
                      </div>
                      <div class="hero-countdown-label">օր</div>
                    </div>
                  </div>
                  <div class="hero-countdown-card" style="animation-delay: 0.1s">
                    <div class="hero-countdown-inner">
                      <div class="hero-countdown-number">
                        {{ hoursPadded }}
                      </div>
                      <div class="hero-countdown-label">ժամ</div>
                    </div>
                  </div>
                  <div class="hero-countdown-card" style="animation-delay: 0.2s">
                    <div class="hero-countdown-inner">
                      <div class="hero-countdown-number">
                        {{ minutesPadded }}
                      </div>
                      <div class="hero-countdown-label">րոպե</div>
                    </div>
                  </div>
                  <div class="hero-countdown-card" style="animation-delay: 0.3s">
                    <div class="hero-countdown-inner">
                      <div class="hero-countdown-number">
                        {{ secondsPadded }}
                      </div>
                      <div class="hero-countdown-label">վրկ</div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Bottom decorative line -->
              <div class="flex items-center justify-center mt-8" v-reveal="'fade'">
                <div class="flex-1 h-px bg-gradient-to-r from-transparent via-amber-300 to-transparent"></div>
                <div class="mx-4 text-4xl animate-bloom" style="animation-delay: 0.5s">🌺</div>
                <div class="flex-1 h-px bg-gradient-to-r from-transparent via-amber-300 to-transparent"></div>
              </div>
            </div>

            <!-- Side highlight -->
            <div class="relative hidden lg:flex items-center justify-center">
              <div class="relative w-full max-w-sm">
                <div class="absolute -top-12 -left-10 w-32 h-32 rounded-full bg-rose-200/30 blur-2xl"></div>
                <div class="absolute -bottom-16 -right-12 w-40 h-40 rounded-full bg-amber-200/30 blur-2xl"></div>
                <div class="relative rounded-[2.5rem] overflow-hidden shadow-2xl border border-white/40 bg-white/60 backdrop-blur-xl hero-gallery">
                  <img :src="props.invitation_data?.background_image || '/images/1.jpg'" alt="Couple portrait" class="w-full h-[460px] object-cover">
                  <div class="absolute inset-0 bg-gradient-to-t from-rose-900/60 via-transparent to-transparent"></div>
                  <div class="absolute bottom-0 left-0 right-0 p-6">
                    <div class="bg-white/70 backdrop-blur-lg rounded-2xl p-4 border border-white/50 shadow-lg">
                      <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl overflow-hidden border border-rose-200 shadow-md">
                          <img :src="props.invitation_data?.closing_image || '/images/1.webp'" alt="Detail" class="w-full h-full object-cover">
                        </div>
                        <div>
                          <div class="text-sm text-rose-500 uppercase tracking-[0.25em]">Մենք միասին</div>
                          <div class="text-base font-medium text-rose-700">14 տարիներ սիրո ու բարության մեջ</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Details Section -->
      <section ref="detailsRef" class="px-4 py-20 min-h-screen flex items-center">
        <div class="max-w-3xl mx-auto w-full">
          <div class="bg-white/90 backdrop-blur-md rounded-[2rem] p-8 sm:p-12 shadow-2xl border border-rose-200/60 relative overflow-hidden" v-reveal="'fade-up'">
            <!-- Decorative background -->
            <div class="absolute inset-0 bg-gradient-to-br from-rose-50/40 via-amber-50/30 to-rose-50/40"></div>
            <!-- Decorative header -->
            <div class="text-center mb-10 relative z-10">
              <div class="inline-block mb-4">
                <div class="text-5xl animate-bloom">💐</div>
              </div>
              <div class="flex items-center justify-center gap-4 mb-6">
                <div class="flex-1 h-[1px] bg-gradient-to-r from-transparent via-rose-300/60 to-amber-300/60"></div>
                <div class="text-2xl sm:text-3xl font-bold text-rose-600 font-shatrvan">Մեր մասին</div>
                <div class="flex-1 h-[1px] bg-gradient-to-r from-amber-300/60 via-rose-300/60 to-transparent"></div>
              </div>
            </div>

            <!-- Message -->
            <div class="text-center mb-12 relative z-10">
              <p class="text-rose-700/80 leading-relaxed text-base sm:text-lg mb-6 font-light">
                Սիրելի բարեկամներ և ընկերներ,
              </p>
              <p class="text-rose-600/70 leading-relaxed text-sm sm:text-base mb-4 font-light">
                Մեր սերը գտավ իր կատարելությունը, և մենք ուրախ ենք հրավիրել ձեզ մեր հարսանիքին:
              </p>
              <p class="text-rose-600/70 leading-relaxed text-sm sm:text-base font-light">
                Ձեր ներկայությունը մեր օրը կդարձնի ավելի հատուկ և անմոռաց:
              </p>
            </div>

            <!-- Details Grid -->
            <div class="grid md:grid-cols-2 gap-6 mb-10 relative z-10">
              <div class="bg-gradient-to-br from-rose-50 to-amber-50 rounded-2xl p-6 border border-rose-100/50 shadow-md transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl" v-reveal="'slide-right'">
                <div class="flex items-start gap-4">
                  <div class="text-3xl animate-bounce-gentle">📍</div>
                  <div>
                    <div class="text-sm text-rose-400/70 font-light uppercase tracking-wider mb-2">Վայր</div>
                    <div class="text-rose-700 font-medium text-base">
                      Երևանի Հարսանեկան Սրահ
                    </div>
                    <div class="text-rose-600/60 text-sm mt-1 font-light">
                      Աբովյան 20, Երևան
                    </div>
                  </div>
                </div>
              </div>

              <div class="bg-gradient-to-br from-amber-50 to-rose-50 rounded-2xl p-6 border border-amber-100/50 shadow-md transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl" v-reveal="'slide-left'">
                <div class="flex items-start gap-4">
                  <div class="text-3xl animate-bounce-gentle" style="animation-delay: 0.2s">🕐</div>
                  <div>
                    <div class="text-sm text-amber-400/70 font-light uppercase tracking-wider mb-2">Ժամ</div>
                    <div class="text-amber-700 font-medium text-base">
                      18:00
                    </div>
                    <div class="text-amber-600/60 text-sm mt-1 font-light">
                      Հավաքույթ - 17:30
                    </div>
                  </div>
                </div>
              </div>

              <div class="bg-gradient-to-br from-rose-50 to-amber-50 rounded-2xl p-6 border border-rose-100/50 shadow-md transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl" v-reveal="'slide-right'">
                <div class="flex items-start gap-4">
                  <div class="text-3xl animate-bounce-gentle" style="animation-delay: 0.4s">🎵</div>
                  <div>
                    <div class="text-sm text-rose-400/70 font-light uppercase tracking-wider mb-2">Օրվա ծրագիր</div>
                    <div class="text-rose-700 font-medium text-base">
                      Ժամադրություն, Ճաշ, Պար
                    </div>
                  </div>
                </div>
              </div>

              <div class="bg-gradient-to-br from-amber-50 to-rose-50 rounded-2xl p-6 border border-amber-100/50 shadow-md transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl" v-reveal="'slide-left'">
                <div class="flex items-start gap-4">
                  <div class="text-3xl animate-bounce-gentle" style="animation-delay: 0.6s">📞</div>
                  <div>
                    <div class="text-sm text-amber-400/70 font-light uppercase tracking-wider mb-2">Կապ</div>
                    <div class="text-amber-700 font-medium text-base">
                      +374 12 345 678
                    </div>
                    <div class="text-amber-600/60 text-sm mt-1 font-light">
                      Հարցերի դեպքում
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Map button -->
            <div class="text-center relative z-10">
              <button 
                @click="openMaps"
                class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-rose-400 to-amber-400 text-white rounded-full font-medium hover:from-rose-500 hover:to-amber-500 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105"
                v-reveal="'zoom'"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Բացել քարտեզում
              </button>
            </div>
          </div>
        </div>
      </section>

      <!-- Photo Gallery Section -->
      <section class="px-4 py-20">
        <div class="max-w-6xl mx-auto">
          <div class="text-center mb-12" v-reveal="'fade-up'">
            <div class="inline-block mb-4">
              <div class="text-5xl animate-bloom">📸</div>
            </div>
            <div class="flex items-center justify-center gap-4 mb-4">
              <div class="flex-1 h-px bg-gradient-to-r from-transparent via-rose-300 to-amber-300"></div>
              <div class="text-2xl sm:text-3xl font-bold text-rose-600 font-shatrvan">Մեր հիշողությունները</div>
              <div class="flex-1 h-px bg-gradient-to-r from-amber-300 via-rose-300 to-transparent"></div>
            </div>
          </div>

          <div class="grid md:grid-cols-2 gap-6">
            <div class="relative group" v-reveal="'zoom'">
              <div class="relative rounded-3xl overflow-hidden shadow-2xl transform hover:scale-[1.03] hover:shadow-3xl transition-all duration-700 border-2 border-white/50">
                <div class="absolute inset-0 bg-gradient-to-t from-rose-900/50 via-transparent to-transparent z-10 group-hover:from-rose-900/60 transition-all duration-500"></div>
                <img 
                  :src="props.invitation_data?.ceremony?.image || '/images/1.jpg'" 
                  alt="Ceremony" 
                  class="w-full h-[400px] md:h-[500px] object-cover transform group-hover:scale-110 transition-transform duration-700"
                />
                <div class="absolute bottom-0 left-0 right-0 p-6 z-20 transform translate-y-2 group-hover:translate-y-0 transition-all duration-500">
                  <div class="text-white opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                    <div class="text-base font-medium mb-1">Մեր սիրո պատմությունը</div>
                    <div class="text-xs font-light text-white/80">Մեր ճանապարհը միասին</div>
                  </div>
                </div>
              </div>
            </div>

            <div class="relative group" v-reveal="'zoom'">
              <div class="relative rounded-3xl overflow-hidden shadow-2xl transform hover:scale-[1.03] hover:shadow-3xl transition-all duration-700 border-2 border-white/50">
                <div class="absolute inset-0 bg-gradient-to-t from-amber-900/50 via-transparent to-transparent z-10 group-hover:from-amber-900/60 transition-all duration-500"></div>
                <img 
                  :src="props.invitation_data?.reception?.image || '/images/1.webp'" 
                  alt="Reception" 
                  class="w-full h-[400px] md:h-[500px] object-cover transform group-hover:scale-110 transition-transform duration-700"
                />
                <div class="absolute bottom-0 left-0 right-0 p-6 z-20 transform translate-y-2 group-hover:translate-y-0 transition-all duration-500">
                  <div class="text-white opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                    <div class="text-base font-medium mb-1">Մեր ճանապարհը</div>
                    <div class="text-xs font-light text-white/80">Մեր հիշողությունները</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Quote Section -->
      <section class="px-4 py-20">
        <div class="max-w-4xl mx-auto">
          <div class="bg-gradient-to-br from-rose-100/60 via-amber-100/40 to-rose-100/60 rounded-[2rem] p-8 sm:p-12 border-2 border-rose-200/60 text-center relative overflow-hidden shadow-xl backdrop-blur-sm transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl" v-reveal="'fade-up'">
            <!-- Decorative quotes -->
            <div class="absolute top-4 left-6 text-7xl text-rose-300/25 font-serif leading-none">"</div>
            <div class="absolute bottom-4 right-6 text-7xl text-rose-300/25 font-serif leading-none">"</div>
            
            <!-- Decorative flowers -->
            <div class="absolute top-6 right-8 text-2xl opacity-20 animate-bloom">🌸</div>
            <div class="absolute bottom-6 left-8 text-2xl opacity-20 animate-bloom" style="animation-delay: 1s">🌺</div>
            
            <div class="relative z-10">
              <div class="text-2xl sm:text-3xl md:text-4xl font-light text-rose-700/90 leading-relaxed mb-6 italic drop-shadow-sm">
                Սերը միակ բանն է, որ կարող է մեծացնել՝ բաժանվելիս:
              </div>
              <div class="text-rose-600/70 text-sm font-light">
                - Անհայտ
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- RSVP Section -->
      <section class="px-4 py-20 min-h-screen flex items-center">
        <div class="max-w-2xl mx-auto w-full">
          <div class="bg-white/95 backdrop-blur-md rounded-[2rem] p-8 sm:p-12 shadow-2xl border border-rose-200/60 relative overflow-hidden" v-reveal="'flip'">
            <!-- Decorative background -->
            <div class="absolute inset-0 bg-gradient-to-br from-rose-50/40 via-amber-50/30 to-rose-50/40"></div>
            
            <!-- Decorative corner flowers -->
            <div class="absolute top-4 right-4 text-2xl opacity-15 animate-bloom">💌</div>
            <div class="absolute bottom-4 left-4 text-2xl opacity-15 animate-bloom" style="animation-delay: 0.5s">💐</div>
            
            <div class="relative z-10">
              <div class="text-center mb-10">
                <div class="text-5xl mb-6 animate-bloom">💌</div>
                <h3 class="text-2xl sm:text-3xl font-bold text-rose-600 leading-tight mb-6 font-shatrvan">
                  Խնդրում ենք հաստատել Ձեր ներկայությունը
                </h3>
                <div class="inline-block px-6 py-3 bg-gradient-to-r from-rose-200 to-amber-200 rounded-full border border-rose-300/50">
                  <div class="text-lg font-medium text-rose-700 font-shatrvan">15.08.2025</div>
                </div>
              </div>

              <div class="space-y-6 relative z-10">
                <!-- Guest Of Selection -->
                <div>
                  <div class="text-rose-600 font-medium mb-3 text-sm uppercase tracking-wider">Ու՞մ կողմից</div>
                  <div class="grid grid-cols-2 gap-3">
                    <label 
                      class="flex items-center justify-center gap-2 cursor-pointer select-none p-4 rounded-xl border-2 transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                      :class="rsvp.guestOf === 'groom' 
                        ? 'bg-gradient-to-r from-rose-400 to-rose-500 border-rose-400 text-white shadow-lg' 
                        : 'bg-white/80 border-rose-200 text-rose-600 hover:border-rose-300 hover:bg-rose-50/80'"
                    >
                      <input 
                        type="radio" 
                        class="h-4 w-4" 
                        value="groom" 
                        v-model="rsvp.guestOf"
                        @change="rsvp.guestOf = 'groom'"
                      />
                      <span class="font-medium text-sm">👔 Փեսայի կողմից</span>
                    </label>
                    <label 
                      class="flex items-center justify-center gap-2 cursor-pointer select-none p-4 rounded-xl border-2 transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                      :class="rsvp.guestOf === 'bride' 
                        ? 'bg-gradient-to-r from-amber-400 to-amber-500 border-amber-400 text-white shadow-lg' 
                        : 'bg-white/80 border-amber-200 text-amber-600 hover:border-amber-300 hover:bg-amber-50/80'"
                    >
                      <input 
                        type="radio" 
                        class="h-4 w-4" 
                        value="bride" 
                        v-model="rsvp.guestOf"
                        @change="rsvp.guestOf = 'bride'"
                      />
                      <span class="font-medium text-sm">👗 Հարսի կողմից</span>
                    </label>
                  </div>
                </div>

                <!-- Name Input -->
                <div>
                  <label class="block text-rose-600 font-medium mb-2 text-sm uppercase tracking-wider">Անուն Ազգանուն</label>
                  <input 
                    v-model="rsvp.name"
                    type="text"
                    placeholder="Ձեր անունը և ազգանունը"
                    class="w-full h-12 rounded-xl border-2 border-rose-200 bg-white/80 text-rose-700 placeholder-rose-300 px-4 focus:outline-none focus:ring-2 focus:ring-rose-400 focus:border-rose-400 transition-all duration-300 shadow-md focus:shadow-lg"
                  />
                </div>

                <!-- Attending Selection -->
                <div>
                  <div class="text-rose-600 font-medium mb-3 text-sm uppercase tracking-wider">Ձեր պատասխանը</div>
                  <div class="grid grid-cols-2 gap-3">
                    <label 
                      class="flex items-center justify-center gap-2 cursor-pointer select-none p-4 rounded-xl border-2 transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                      :class="rsvp.attending === true 
                        ? 'bg-gradient-to-r from-emerald-400 to-emerald-500 border-emerald-400 text-white shadow-lg' 
                        : 'bg-white/80 border-emerald-200 text-emerald-600 hover:border-emerald-300 hover:bg-emerald-50/80'"
                    >
                      <input 
                        type="radio" 
                        class="h-4 w-4" 
                        :value="true" 
                        v-model="rsvp.attending"
                        @change="rsvp.attending = true"
                      />
                      <span class="font-medium text-sm">✅ Կգանք</span>
                    </label>
                    <label 
                      class="flex items-center justify-center gap-2 cursor-pointer select-none p-4 rounded-xl border-2 transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                      :class="rsvp.attending === false 
                        ? 'bg-gradient-to-r from-rose-300 to-rose-400 border-rose-300 text-white shadow-lg' 
                        : 'bg-white/80 border-rose-200 text-rose-600 hover:border-rose-300 hover:bg-rose-50/80'"
                    >
                      <input 
                        type="radio" 
                        class="h-4 w-4" 
                        :value="false" 
                        v-model="rsvp.attending"
                        @change="rsvp.attending = false"
                      />
                      <span class="font-medium text-sm">❌ Չենք կարող գալ</span>
                    </label>
                  </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-4">
                  <button 
                    @click="submitRsvp"
                    :disabled="!canSubmit"
                    class="w-full h-12 rounded-full bg-gradient-to-r from-rose-400 via-amber-400 to-rose-400 text-white font-medium hover:from-rose-500 hover:via-amber-500 hover:to-rose-500 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                  >
                    <span v-if="!isSubmitting">💐 Ուղարկել պատասխանը</span>
                    <span v-else class="flex items-center justify-center">
                      <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                      </svg>
                      Ուղարկվում է...
                    </span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Closing Section -->
      <section class="px-4 py-20 relative">
        <div class="max-w-5xl mx-auto">
          <div class="relative rounded-[2rem] overflow-hidden shadow-2xl transform hover:scale-[1.01] transition-all duration-700" v-reveal="'zoom-in'">
            <img 
              :src="props.invitation_data?.closing_image || '/images/1.jpg'" 
              alt="Closing" 
              class="w-full h-[500px] md:h-[600px] object-cover"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-rose-900/80 via-rose-800/50 to-transparent"></div>
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="text-center text-white px-4">
                <div class="text-4xl sm:text-5xl md:text-6xl font-bold mb-6 font-shatrvan">
                  Սիրով<br/>կպասենք ձեզ
                </div>
                <div class="flex items-center justify-center gap-3">
                  <div class="text-3xl animate-bloom">🌹</div>
                  <div class="text-3xl animate-bloom" style="animation-delay: 0.3s">💕</div>
                  <div class="text-3xl animate-bloom" style="animation-delay: 0.6s">🌹</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'

// Props
const props = defineProps({
  invitation_data: Object,
  invitation_code: String,
  template: Object,
  code: String,
})

// Scroll to details
const detailsRef = ref(null)
const scrollToDetails = () => {
  if (detailsRef.value) {
    detailsRef.value.scrollIntoView({ behavior: 'smooth', block: 'start' })
  }
}

// Maps
const openMaps = () => {
  window.open('https://maps.google.com/?q=40.1806,44.5108', '_blank')
}

// RSVP logic
const rsvp = ref({
  guestOf: '',
  name: '',
  attending: null
})

const isSubmitting = ref(false)

const canSubmit = computed(() => {
  return rsvp.value.guestOf && rsvp.value.name.trim() && rsvp.value.attending !== null
})

const submitRsvp = () => {
  if (!rsvp.value.guestOf) {
    alert('Խնդրում ենք ընտրել՝ հարսի թե փեսայի կողմից եք')
    return
  }
  if (!rsvp.value.name.trim()) {
    alert('Խնդրում ենք գրել Ձեր անունը')
    return
  }
  if (rsvp.value.attending === null) {
    alert('Խնդրում ենք նշել՝ կգա՞ք, թե ոչ')
    return
  }

  isSubmitting.value = true
  
  setTimeout(() => {
    console.log('RSVP:', JSON.parse(JSON.stringify(rsvp.value)))
    alert('Շնորհակալություն պատասխանի համար! Մենք կապ կհաստատենք ձեզ հետ շուտով։')
    rsvp.value = { guestOf: '', name: '', attending: null }
    isSubmitting.value = false
  }, 1000)
}

// Countdown timer logic
const initialDays = 5
const initialHours = 3
const initialMinutes = 15
const initialSecondsOnly = 30

const totalInitialSeconds =
  initialDays * 24 * 60 * 60 +
  initialHours * 60 * 60 +
  initialMinutes * 60 +
  initialSecondsOnly

const remainingSeconds = ref(totalInitialSeconds)
let timerId = null

const days = computed(() => Math.floor(remainingSeconds.value / (24 * 60 * 60)))
const hours = computed(() => Math.floor((remainingSeconds.value % (24 * 60 * 60)) / (60 * 60)))
const minutes = computed(() => Math.floor((remainingSeconds.value % (60 * 60)) / 60))
const seconds = computed(() => remainingSeconds.value % 60)

const pad2 = (n) => String(n).padStart(2, '0')
const hoursPadded = computed(() => pad2(hours.value))
const minutesPadded = computed(() => pad2(minutes.value))
const secondsPadded = computed(() => pad2(seconds.value))

onMounted(() => {
  timerId = setInterval(() => {
    if (remainingSeconds.value > 0) {
      remainingSeconds.value -= 1
    } else {
      clearInterval(timerId)
      timerId = null
    }
  }, 1000)
})

onUnmounted(() => {
  if (timerId) clearInterval(timerId)
})

// Reveal directive for scroll animations
let revealObserver
const ensureRevealObserver = () => {
  if (revealObserver) return revealObserver
  revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      const el = entry.target
      if (entry.isIntersecting) {
        el.classList.add('reveal-visible')
      } else {
        el.classList.remove('reveal-visible')
      }
    })
  }, { threshold: 0.1 })
  return revealObserver
}

const vReveal = {
  mounted(el, binding) {
    const variant = binding?.value || 'fade'
    el.classList.add('reveal')
    el.classList.add(`reveal--${variant}`)
    ensureRevealObserver().observe(el)
  },
  unmounted(el) { 
    if (revealObserver) revealObserver.unobserve(el) 
  }
}
</script>

<style>
@font-face {
  font-family: 'Shatrvan';
  src: url('/Shatrvan.ttf') format('truetype');
  font-weight: normal;
  font-style: normal;
  font-display: swap;
}

.font-shatrvan { 
  font-family: 'Shatrvan', ui-serif, Georgia, Cambria, 'Times New Roman', Times, serif; 
}

.reveal { 
  opacity: 0; 
  transition: opacity 1s ease, transform 1s ease; 
}

.reveal--fade {
  transform: translateY(20px);
}

.reveal--fade-up {
  transform: translateY(30px);
}

.reveal--zoom {
  transform: scale(0.9);
}

.reveal--scale {
  transform: scale(0.95);
}

.reveal--rise {
  transform: translateY(40px) scale(0.97);
}

.reveal--slide-right {
  transform: translateX(-30px);
}

.reveal--slide-left {
  transform: translateX(30px);
}

.reveal--flip {
  transform: rotateY(90deg);
  perspective: 1000px;
}

.reveal--zoom-in {
  transform: scale(0.8);
}

.reveal-visible { 
  opacity: 1; 
  transform: none !important; 
}

/* Floating flower animation */
@keyframes floatFlower {
  0%, 100% {
    transform: translateY(0) translateX(0) rotate(0deg);
    opacity: 0.2;
  }
  25% {
    transform: translateY(-20px) translateX(10px) rotate(5deg);
    opacity: 0.3;
  }
  50% {
    transform: translateY(-40px) translateX(-10px) rotate(-5deg);
    opacity: 0.25;
  }
  75% {
    transform: translateY(-20px) translateX(5px) rotate(3deg);
    opacity: 0.3;
  }
}

.animate-float-flower {
  animation: floatFlower 20s ease-in-out infinite;
}

/* Floating leaf animation */
@keyframes floatLeaf {
  0%, 100% {
    transform: translateY(0) translateX(0) rotate(0deg);
    opacity: 0.15;
  }
  50% {
    transform: translateY(-30px) translateX(15px) rotate(180deg);
    opacity: 0.2;
  }
}

.animate-float-leaf {
  animation: floatLeaf 15s ease-in-out infinite;
}

/* Bloom animation */
@keyframes bloom {
  0%, 100% {
    transform: scale(1) rotate(0deg);
    opacity: 0.8;
  }
  50% {
    transform: scale(1.1) rotate(5deg);
    opacity: 1;
  }
}

.animate-bloom {
  animation: bloom 3s ease-in-out infinite;
}

/* Name glow animation */
@keyframes nameGlow {
  0%, 100% {
    text-shadow: 0 0 10px rgba(225, 29, 72, 0.3);
  }
  50% {
    text-shadow: 0 0 20px rgba(225, 29, 72, 0.5), 0 0 30px rgba(225, 29, 72, 0.3);
  }
}

.animate-name-glow {
  animation: nameGlow 3s ease-in-out infinite;
}

.animate-name-glow-reverse {
  animation: nameGlow 3s ease-in-out infinite reverse;
}

/* Heart beat animation */
@keyframes heartBeat {
  0%, 100% {
    transform: scale(1);
  }
  10%, 30% {
    transform: scale(1.1);
  }
  20%, 40% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.15);
  }
}

.animate-heart-beat {
  animation: heartBeat 2s ease-in-out infinite;
}

/* Countdown number animation */
@keyframes countdownNum {
  0%, 100% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.05);
  }
}

.animate-countdown-num {
  animation: countdownNum 2s ease-in-out infinite;
}

/* Bounce gentle animation */
@keyframes bounceGentle {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-10px);
  }
}

.animate-bounce-gentle {
  animation: bounceGentle 2s ease-in-out infinite;
}

/* Gradient shift background animation */
@keyframes gradientShiftBg {
  0%, 100% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
}

.animate-gradient-shift-bg {
  background-size: 200% 200%;
  animation: gradientShiftBg 15s ease infinite;
}

/* Gradient shift subtle animation */
@keyframes gradientShiftSubtle {
  0%, 100% {
    opacity: 0.5;
    transform: translateX(0) translateY(0);
  }
  50% {
    opacity: 0.6;
    transform: translateX(5px) translateY(-5px);
  }
}

.animate-gradient-shift-subtle {
  animation: gradientShiftSubtle 8s ease-in-out infinite;
}

/* Sparkle animation */
@keyframes sparkle {
  0%, 100% {
    opacity: 0;
    transform: scale(0) rotate(0deg);
  }
  50% {
    opacity: 1;
    transform: scale(1) rotate(180deg);
  }
}

.animate-sparkle {
  animation: sparkle 3s ease-in-out infinite;
}

/* Hero enhancements */
.hero-countdown-card {
  position: relative;
  border-radius: 1.5rem;
  padding: 2px;
  background: linear-gradient(135deg, rgba(251, 191, 188, 0.9), rgba(249, 168, 212, 0.4), rgba(252, 211, 77, 0.9));
  box-shadow: 0 15px 30px -15px rgba(244, 63, 94, 0.35);
  animation: heroCardGlow 6s ease-in-out infinite;
}

.hero-countdown-inner {
  border-radius: 1.4rem;
  background: linear-gradient(145deg, rgba(255, 255, 255, 0.92), rgba(255, 250, 248, 0.9));
  backdrop-filter: blur(8px);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 1.25rem 0.75rem;
  border: 1px solid rgba(244, 114, 182, 0.2);
  transition: transform 0.4s ease, box-shadow 0.4s ease;
}

.hero-countdown-card:hover .hero-countdown-inner {
  transform: translateY(-4px);
  box-shadow: 0 18px 35px -18px rgba(236, 72, 153, 0.45);
}

.hero-countdown-number {
  font-size: clamp(1.75rem, 3vw, 2.75rem);
  font-family: 'Shatrvan', ui-serif, Georgia, Cambria, 'Times New Roman', Times, serif;
  font-weight: 700;
  background: linear-gradient(180deg, #f43f5e 0%, #fb7185 50%, #f97316 100%);
  background-clip: text;
  -webkit-background-clip: text;
  color: transparent;
  animation: countdownNum 2s ease-in-out infinite;
}

.hero-countdown-label {
  font-size: 0.75rem;
  letter-spacing: 0.4em;
  text-transform: uppercase;
  color: rgba(225, 29, 72, 0.6);
  margin-top: 0.35rem;
}

.hero-orb {
  animation: heroOrbPulse 10s ease-in-out infinite;
  background: radial-gradient(circle at 20% 20%, rgba(251, 182, 206, 0.4), transparent 65%);
  backdrop-filter: blur(12px);
}

.hero-ribbon {
  animation: heroRibbonFlow 12s ease-in-out infinite;
}

.hero-gallery {
  animation: heroGalleryFloat 12s ease-in-out infinite;
}

@keyframes heroCardGlow {
  0%, 100% {
    filter: hue-rotate(0deg);
  }
  50% {
    filter: hue-rotate(15deg);
  }
}

@keyframes heroOrbPulse {
  0%, 100% {
    transform: scale(0.95) translateY(0px);
    opacity: 0.5;
  }
  50% {
    transform: scale(1.05) translateY(-8px);
    opacity: 0.8;
  }
}

@keyframes heroRibbonFlow {
  0%, 100% {
    transform: rotate(10deg) translateX(0);
  }
  50% {
    transform: rotate(8deg) translateX(16px);
  }
}

@keyframes heroGalleryFloat {
  0%, 100% {
    transform: translateY(0px) scale(0.995);
    box-shadow: 0 40px 60px -35px rgba(225, 29, 72, 0.35);
  }
  50% {
    transform: translateY(-10px) scale(1.01);
    box-shadow: 0 45px 70px -40px rgba(244, 63, 94, 0.4);
  }
}
</style>

