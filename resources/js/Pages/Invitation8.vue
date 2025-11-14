<template>
  <div class="min-h-screen bg-black text-white relative overflow-hidden">
    <!-- Animated background gradient -->
    <div class="fixed inset-0 bg-gradient-to-br from-black via-zinc-900 to-black"></div>
    
    <!-- Subtle animated grid pattern -->
    <div class="fixed inset-0 opacity-[0.03]">
      <div class="absolute inset-0" style="background-image: linear-gradient(rgba(255,215,0,0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,215,0,0.1) 1px, transparent 1px); background-size: 50px 50px;"></div>
    </div>
    
    <!-- Floating golden particles -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
      <div 
        v-for="i in 15" 
        :key="i"
        class="absolute animate-golden-float"
        :style="{
          left: Math.random() * 100 + '%',
          top: Math.random() * 100 + '%',
          animationDelay: Math.random() * 8 + 's',
          animationDuration: (Math.random() * 15 + 20) + 's',
          width: (Math.random() * 4 + 2) + 'px',
          height: (Math.random() * 4 + 2) + 'px'
        }"
      >
        <div class="w-full h-full bg-gradient-to-br from-amber-400 to-yellow-600 rounded-full blur-[1px] opacity-40"></div>
      </div>
    </div>

    <!-- Content Container -->
    <div class="relative z-10">
      <!-- Hero Section - Full Screen -->
      <section class="min-h-screen flex flex-col items-center justify-center px-4 py-20 relative">
        <!-- Decorative corner elements -->
        <div class="absolute top-10 left-10 w-32 h-32 border border-amber-500/20 rotate-45 animate-slow-rotate"></div>
        <div class="absolute bottom-10 right-10 w-24 h-24 border border-amber-500/20 rounded-full animate-slow-pulse"></div>
        
        <!-- Main content -->
        <div class="max-w-4xl mx-auto text-center relative z-10">
          <!-- Top label -->
          <div class="mb-12" v-reveal="'fade-down'">
            <div class="inline-flex items-center gap-3 px-6 py-2 border border-amber-500/30 bg-black/40 backdrop-blur-sm">
              <div class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></div>
              <span class="text-xs tracking-[0.5em] uppercase text-amber-400/80 font-light">Հարսանյաց հրավեր</span>
              <div class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse" style="animation-delay: 0.5s"></div>
            </div>
          </div>

          <!-- Names -->
          <div class="mb-16" v-reveal="'scale-up'">
            <div class="text-7xl sm:text-8xl md:text-9xl font-light tracking-tight mb-6 font-shatrvan">
              <div class="text-white/95 leading-none mb-4">Դավիթ</div>
              <div class="flex items-center justify-center gap-6 my-8">
                <div class="h-px w-24 bg-gradient-to-r from-transparent via-amber-500/50 to-transparent"></div>
                <div class="text-amber-500/60 text-5xl animate-gentle-pulse">✦</div>
                <div class="h-px w-24 bg-gradient-to-r from-transparent via-amber-500/50 to-transparent"></div>
              </div>
              <div class="text-white/95 leading-none">Սոնա</div>
            </div>
          </div>

          <!-- Date -->
          <div class="mb-20" v-reveal="'fade-up'">
            <div class="inline-block">
              <div class="text-2xl sm:text-3xl text-amber-400/70 font-light tracking-widest mb-4">15.08.2025</div>
              <div class="h-px w-full bg-gradient-to-r from-transparent via-amber-500/40 to-transparent"></div>
            </div>
          </div>

          <!-- Countdown Timer -->
          <div class="mb-16" v-reveal="'fade-up'">
            <div class="text-xs uppercase tracking-[0.3em] text-amber-400/60 mb-8 font-light">Մինչ մեր օրը</div>
            <div class="grid grid-cols-4 gap-6 sm:gap-8 max-w-2xl mx-auto">
              <div class="flex flex-col items-center">
                <div class="text-5xl sm:text-6xl md:text-7xl font-light text-white/90 mb-2 font-shatrvan animate-countdown-glow">
                  {{ days }}
                </div>
                <div class="text-xs uppercase tracking-widest text-amber-400/50 font-light">օր</div>
              </div>
              <div class="flex flex-col items-center">
                <div class="text-5xl sm:text-6xl md:text-7xl font-light text-white/90 mb-2 font-shatrvan animate-countdown-glow" style="animation-delay: 0.1s">
                  {{ hoursPadded }}
                </div>
                <div class="text-xs uppercase tracking-widest text-amber-400/50 font-light">ժամ</div>
              </div>
              <div class="flex flex-col items-center">
                <div class="text-5xl sm:text-6xl md:text-7xl font-light text-white/90 mb-2 font-shatrvan animate-countdown-glow" style="animation-delay: 0.2s">
                  {{ minutesPadded }}
                </div>
                <div class="text-xs uppercase tracking-widest text-amber-400/50 font-light">րոպե</div>
              </div>
              <div class="flex flex-col items-center">
                <div class="text-5xl sm:text-6xl md:text-7xl font-light text-white/90 mb-2 font-shatrvan animate-countdown-glow" style="animation-delay: 0.3s">
                  {{ secondsPadded }}
                </div>
                <div class="text-xs uppercase tracking-widest text-amber-400/50 font-light">վրկ</div>
              </div>
            </div>
          </div>

          <!-- Scroll indicator -->
          <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce-subtle" v-reveal="'fade-up'">
            <div class="flex flex-col items-center gap-2 text-amber-400/40">
              <span class="text-xs tracking-widest uppercase font-light">Մանրամասներ</span>
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
              </svg>
            </div>
          </div>
        </div>
      </section>

      <!-- Details Section -->
      <section ref="detailsRef" class="min-h-screen flex items-center px-4 py-20 relative">
        <div class="max-w-5xl mx-auto w-full">
          <div class="grid md:grid-cols-2 gap-12 items-center">
            <!-- Left: Text content -->
            <div class="space-y-8" v-reveal="'slide-right'">
              <div>
                <div class="text-xs uppercase tracking-[0.4em] text-amber-400/60 mb-6 font-light">Մեր մասին</div>
                <h2 class="text-4xl sm:text-5xl font-light text-white/95 mb-6 font-shatrvan leading-tight">
                  Սիրով հրավիրում ենք
                </h2>
                <div class="space-y-4 text-white/70 leading-relaxed font-light">
                  <p>
                    Սիրելի բարեկամներ և ընկերներ,
                  </p>
                  <p>
                    Մեր սերը գտավ իր կատարելությունը, և մենք ուրախ ենք հրավիրել ձեզ մեր հարսանիքին:
                  </p>
                  <p>
                    Ձեր ներկայությունը մեր օրը կդարձնի ավելի հատուկ և անմոռաց:
                  </p>
                </div>
              </div>

              <!-- Details grid -->
              <div class="grid grid-cols-1 gap-6 pt-8 border-t border-amber-500/20">
                <div class="flex items-start gap-4">
                  <div class="text-amber-500/60 text-2xl mt-1">📍</div>
                  <div>
                    <div class="text-xs uppercase tracking-widest text-amber-400/50 mb-2 font-light">Վայր</div>
                    <div class="text-white/90 font-light">Երևանի Հարսանեկան Սրահ</div>
                    <div class="text-white/50 text-sm mt-1 font-light">Աբովյան 20, Երևան</div>
                  </div>
                </div>
                <div class="flex items-start gap-4">
                  <div class="text-amber-500/60 text-2xl mt-1">🕐</div>
                  <div>
                    <div class="text-xs uppercase tracking-widest text-amber-400/50 mb-2 font-light">Ժամ</div>
                    <div class="text-white/90 font-light">18:00</div>
                    <div class="text-white/50 text-sm mt-1 font-light">Հավաքույթ - 17:30</div>
                  </div>
                </div>
                <div class="flex items-start gap-4">
                  <div class="text-amber-500/60 text-2xl mt-1">📞</div>
                  <div>
                    <div class="text-xs uppercase tracking-widest text-amber-400/50 mb-2 font-light">Կապ</div>
                    <div class="text-white/90 font-light">+374 12 345 678</div>
                    <div class="text-white/50 text-sm mt-1 font-light">Հարցերի դեպքում</div>
                  </div>
                </div>
              </div>

              <button 
                @click="openMaps"
                class="inline-flex items-center gap-3 px-6 py-3 border border-amber-500/30 bg-black/40 backdrop-blur-sm hover:bg-amber-500/10 hover:border-amber-500/50 transition-all duration-300 group"
              >
                <svg class="w-5 h-5 text-amber-500/60 group-hover:text-amber-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span class="text-sm uppercase tracking-widest text-amber-400/70 group-hover:text-amber-400 font-light">Բացել քարտեզում</span>
              </button>
            </div>

            <!-- Right: Image -->
            <div class="relative" v-reveal="'slide-left'">
              <div class="relative aspect-[3/4] overflow-hidden border border-amber-500/20 bg-black/40">
                <img 
                  src="/images/1.jpg" 
                  alt="Couple" 
                  class="w-full h-full object-cover opacity-90 hover:opacity-100 transition-opacity duration-700"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                <!-- Decorative frame -->
                <div class="absolute inset-0 border-2 border-amber-500/10 m-4"></div>
              </div>
              <!-- Decorative corner -->
              <div class="absolute -top-6 -right-6 w-24 h-24 border border-amber-500/20 rotate-45"></div>
              <div class="absolute -bottom-6 -left-6 w-16 h-16 border border-amber-500/20 rounded-full"></div>
            </div>
          </div>
        </div>
      </section>

      <!-- Photo Gallery Section -->
      <section class="min-h-screen flex items-center px-4 py-20 relative">
        <div class="max-w-6xl mx-auto w-full">
          <div class="text-center mb-16" v-reveal="'fade-up'">
            <div class="text-xs uppercase tracking-[0.4em] text-amber-400/60 mb-4 font-light">Մեր հիշողությունները</div>
            <h2 class="text-4xl sm:text-5xl font-light text-white/95 font-shatrvan">Մեր ճանապարհը</h2>
            <div class="flex items-center justify-center gap-4 mt-6">
              <div class="h-px w-16 bg-gradient-to-r from-transparent to-amber-500/30"></div>
              <div class="text-amber-500/40 text-xl">✦</div>
              <div class="h-px w-16 bg-gradient-to-l from-transparent to-amber-500/30"></div>
            </div>
          </div>

          <div class="grid md:grid-cols-2 gap-8">
            <div class="relative group" v-reveal="'zoom'">
              <div class="relative aspect-[4/3] overflow-hidden border border-amber-500/20 bg-black/40">
                <img 
                  src="/images/1.jpg" 
                  alt="Memory" 
                  class="w-full h-full object-cover opacity-90 group-hover:opacity-100 group-hover:scale-110 transition-all duration-700"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                  <div class="text-white/90 font-light text-lg">Մեր սիրո պատմությունը</div>
                  <div class="text-white/50 text-sm mt-1 font-light">Մեր ճանապարհը միասին</div>
                </div>
              </div>
            </div>

            <div class="relative group" v-reveal="'zoom'">
              <div class="relative aspect-[4/3] overflow-hidden border border-amber-500/20 bg-black/40">
                <img 
                  src="/images/1.webp" 
                  alt="Memory" 
                  class="w-full h-full object-cover opacity-90 group-hover:opacity-100 group-hover:scale-110 transition-all duration-700"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                  <div class="text-white/90 font-light text-lg">Մեր հիշողությունները</div>
                  <div class="text-white/50 text-sm mt-1 font-light">Մեր ամենագեղեցիկ պահերը</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Quote Section -->
      <section class="min-h-screen flex items-center px-4 py-20 relative">
        <div class="max-w-4xl mx-auto w-full text-center">
          <div class="relative border border-amber-500/20 bg-black/40 backdrop-blur-sm p-12 sm:p-16" v-reveal="'fade-up'">
            <!-- Decorative corners -->
            <div class="absolute top-0 left-0 w-16 h-16 border-t border-l border-amber-500/30"></div>
            <div class="absolute top-0 right-0 w-16 h-16 border-t border-r border-amber-500/30"></div>
            <div class="absolute bottom-0 left-0 w-16 h-16 border-b border-l border-amber-500/30"></div>
            <div class="absolute bottom-0 right-0 w-16 h-16 border-b border-r border-amber-500/30"></div>
            
            <div class="text-amber-500/20 text-7xl absolute top-4 left-8 font-serif leading-none">"</div>
            <div class="text-amber-500/20 text-7xl absolute bottom-4 right-8 font-serif leading-none">"</div>
            
            <div class="relative z-10">
              <div class="text-2xl sm:text-3xl md:text-4xl font-light text-white/80 leading-relaxed italic mb-8 font-shatrvan">
                Սերը միակ բանն է, որ կարող է մեծացնել՝ բաժանվելիս:
              </div>
              <div class="text-amber-400/50 text-sm uppercase tracking-widest font-light">— Անհայտ</div>
            </div>
          </div>
        </div>
      </section>

      <!-- RSVP Section -->
      <section class="min-h-screen flex items-center px-4 py-20 relative">
        <div class="max-w-2xl mx-auto w-full">
          <div class="text-center mb-12" v-reveal="'fade-up'">
            <div class="text-xs uppercase tracking-[0.4em] text-amber-400/60 mb-4 font-light">Պատասխան</div>
            <h2 class="text-4xl sm:text-5xl font-light text-white/95 mb-6 font-shatrvan">
              Խնդրում ենք հաստատել Ձեր ներկայությունը
            </h2>
            <div class="inline-block px-6 py-2 border border-amber-500/30 bg-black/40 backdrop-blur-sm">
              <div class="text-sm text-amber-400/70 font-light">15.08.2025</div>
            </div>
          </div>

          <div class="border border-amber-500/20 bg-black/40 backdrop-blur-sm p-8 sm:p-12" v-reveal="'fade-up'">
            <div class="space-y-8">
              <!-- Guest Of Selection -->
              <div>
                <div class="text-xs uppercase tracking-widest text-amber-400/50 mb-4 font-light">Ու՞մ կողմից</div>
                <div class="grid grid-cols-2 gap-4">
                  <label 
                    class="flex items-center justify-center gap-3 cursor-pointer p-4 border transition-all duration-300 group"
                    :class="rsvp.guestOf === 'groom' 
                      ? 'border-amber-500/50 bg-amber-500/10' 
                      : 'border-amber-500/20 bg-black/20 hover:border-amber-500/30 hover:bg-black/40'"
                  >
                    <input 
                      type="radio" 
                      class="w-4 h-4 border-amber-500/50 text-amber-500 focus:ring-amber-500/50" 
                      value="groom" 
                      v-model="rsvp.guestOf"
                    />
                    <span class="text-sm uppercase tracking-widest text-white/70 group-hover:text-white/90 font-light">Փեսայի կողմից</span>
                  </label>
                  <label 
                    class="flex items-center justify-center gap-3 cursor-pointer p-4 border transition-all duration-300 group"
                    :class="rsvp.guestOf === 'bride' 
                      ? 'border-amber-500/50 bg-amber-500/10' 
                      : 'border-amber-500/20 bg-black/20 hover:border-amber-500/30 hover:bg-black/40'"
                  >
                    <input 
                      type="radio" 
                      class="w-4 h-4 border-amber-500/50 text-amber-500 focus:ring-amber-500/50" 
                      value="bride" 
                      v-model="rsvp.guestOf"
                    />
                    <span class="text-sm uppercase tracking-widest text-white/70 group-hover:text-white/90 font-light">Հարսի կողմից</span>
                  </label>
                </div>
              </div>

              <!-- Name Input -->
              <div>
                <label class="block text-xs uppercase tracking-widest text-amber-400/50 mb-3 font-light">Անուն Ազգանուն</label>
                <input 
                  v-model="rsvp.name"
                  type="text"
                  placeholder="Ձեր անունը և ազգանունը"
                  class="w-full px-4 py-3 bg-black/40 border border-amber-500/20 text-white/90 placeholder-white/30 focus:outline-none focus:border-amber-500/50 focus:bg-black/60 transition-all duration-300 font-light"
                />
              </div>

              <!-- Attending Selection -->
              <div>
                <div class="text-xs uppercase tracking-widest text-amber-400/50 mb-4 font-light">Ձեր պատասխանը</div>
                <div class="grid grid-cols-2 gap-4">
                  <label 
                    class="flex items-center justify-center gap-3 cursor-pointer p-4 border transition-all duration-300 group"
                    :class="rsvp.attending === true 
                      ? 'border-amber-500/50 bg-amber-500/10' 
                      : 'border-amber-500/20 bg-black/20 hover:border-amber-500/30 hover:bg-black/40'"
                  >
                    <input 
                      type="radio" 
                      class="w-4 h-4 border-amber-500/50 text-amber-500 focus:ring-amber-500/50" 
                      :value="true" 
                      v-model="rsvp.attending"
                    />
                    <span class="text-sm uppercase tracking-widest text-white/70 group-hover:text-white/90 font-light">Կգանք</span>
                  </label>
                  <label 
                    class="flex items-center justify-center gap-3 cursor-pointer p-4 border transition-all duration-300 group"
                    :class="rsvp.attending === false 
                      ? 'border-amber-500/50 bg-amber-500/10' 
                      : 'border-amber-500/20 bg-black/20 hover:border-amber-500/30 hover:bg-black/40'"
                  >
                    <input 
                      type="radio" 
                      class="w-4 h-4 border-amber-500/50 text-amber-500 focus:ring-amber-500/50" 
                      :value="false" 
                      v-model="rsvp.attending"
                    />
                    <span class="text-sm uppercase tracking-widest text-white/70 group-hover:text-white/90 font-light">Չենք կարող գալ</span>
                  </label>
                </div>
              </div>

              <!-- Submit Button -->
              <div class="pt-4">
                <button 
                  @click="submitRsvp"
                  :disabled="!canSubmit"
                  class="w-full py-4 border border-amber-500/30 bg-black/40 backdrop-blur-sm hover:bg-amber-500/10 hover:border-amber-500/50 transition-all duration-300 disabled:opacity-30 disabled:cursor-not-allowed group"
                >
                  <span v-if="!isSubmitting" class="text-sm uppercase tracking-widest text-amber-400/70 group-hover:text-amber-400 font-light">
                    Ուղարկել պատասխանը
                  </span>
                  <span v-else class="flex items-center justify-center gap-3 text-sm uppercase tracking-widest text-amber-400/70 font-light">
                    <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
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
      </section>

      <!-- Closing Section -->
      <section class="min-h-screen flex items-center px-4 py-20 relative">
        <div class="max-w-5xl mx-auto w-full text-center">
          <div class="relative" v-reveal="'fade-up'">
            <div class="relative aspect-[16/9] overflow-hidden border border-amber-500/20 bg-black/40">
              <img 
                src="/images/1.jpg" 
                alt="Wedding" 
                class="w-full h-full object-cover opacity-80"
              />
              <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/50 to-transparent"></div>
              <div class="absolute inset-0 flex items-center justify-center">
                <div class="text-center px-4">
                  <div class="text-5xl sm:text-6xl md:text-7xl font-light text-white/95 mb-8 font-shatrvan leading-tight">
                    Սիրով<br/>կպասենք ձեզ
                  </div>
                  <div class="flex items-center justify-center gap-4">
                    <div class="text-amber-500/60 text-3xl animate-gentle-pulse">✦</div>
                    <div class="h-px w-24 bg-gradient-to-r from-transparent via-amber-500/40 to-transparent"></div>
                    <div class="text-amber-500/60 text-3xl animate-gentle-pulse" style="animation-delay: 0.5s">✦</div>
                  </div>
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
  transition: opacity 1.2s ease, transform 1.2s ease; 
}

.reveal--fade-down {
  transform: translateY(-30px);
}

.reveal--fade-up {
  transform: translateY(30px);
}

.reveal--scale-up {
  transform: scale(0.95);
}

.reveal--slide-right {
  transform: translateX(-50px);
}

.reveal--slide-left {
  transform: translateX(50px);
}

.reveal--zoom {
  transform: scale(0.9);
}

.reveal-visible { 
  opacity: 1; 
  transform: none !important; 
}

/* Golden float animation */
@keyframes goldenFloat {
  0%, 100% {
    transform: translateY(0) translateX(0) rotate(0deg);
    opacity: 0.3;
  }
  25% {
    transform: translateY(-30px) translateX(15px) rotate(90deg);
    opacity: 0.5;
  }
  50% {
    transform: translateY(-60px) translateX(-15px) rotate(180deg);
    opacity: 0.4;
  }
  75% {
    transform: translateY(-30px) translateX(10px) rotate(270deg);
    opacity: 0.5;
  }
}

.animate-golden-float {
  animation: goldenFloat 20s ease-in-out infinite;
}

/* Slow rotate animation */
@keyframes slowRotate {
  0% {
    transform: rotate(45deg);
  }
  100% {
    transform: rotate(405deg);
  }
}

.animate-slow-rotate {
  animation: slowRotate 30s linear infinite;
}

/* Slow pulse animation */
@keyframes slowPulse {
  0%, 100% {
    opacity: 0.2;
    transform: scale(1);
  }
  50% {
    opacity: 0.4;
    transform: scale(1.1);
  }
}

.animate-slow-pulse {
  animation: slowPulse 4s ease-in-out infinite;
}

/* Gentle pulse animation */
@keyframes gentlePulse {
  0%, 100% {
    opacity: 0.5;
    transform: scale(1);
  }
  50% {
    opacity: 0.8;
    transform: scale(1.1);
  }
}

.animate-gentle-pulse {
  animation: gentlePulse 3s ease-in-out infinite;
}

/* Countdown glow animation */
@keyframes countdownGlow {
  0%, 100% {
    text-shadow: 0 0 10px rgba(255, 215, 0, 0.2);
  }
  50% {
    text-shadow: 0 0 20px rgba(255, 215, 0, 0.4), 0 0 30px rgba(255, 215, 0, 0.2);
  }
}

.animate-countdown-glow {
  animation: countdownGlow 3s ease-in-out infinite;
}

/* Bounce subtle animation */
@keyframes bounceSubtle {
  0%, 100% {
    transform: translateY(0) translateX(-50%);
  }
  50% {
    transform: translateY(-8px) translateX(-50%);
  }
}

.animate-bounce-subtle {
  animation: bounceSubtle 3s ease-in-out infinite;
}
</style>

