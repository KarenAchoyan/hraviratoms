<template>
  <div class="min-h-screen bg-gradient-to-br from-emerald-50 via-white to-rose-50 relative overflow-hidden">
    <!-- Fixed Background Image -->
    <div 
      class="fixed inset-0 bg-center bg-cover bg-no-repeat"
      style="background-image: url('/images/1.webp');"
      aria-hidden="true"
    ></div>
    
    <!-- Dark transparent overlay -->
    <div class="fixed inset-0 bg-black/60"></div>
    
    <!-- Gradient overlay -->
    <div class="fixed inset-0 bg-gradient-to-br from-emerald-50/70 via-white/60 to-rose-50/70"></div>
    
    <!-- Animated background -->
    <div class="fixed inset-0 bg-gradient-to-br from-emerald-100/20 via-transparent to-rose-100/20 animate-gradient-flow"></div>
    
    <!-- Floating organic shapes -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
      <div 
        v-for="i in 12" 
        :key="i"
        class="absolute rounded-full blur-3xl animate-float-organic"
        :class="i % 3 === 0 ? 'bg-emerald-200/40' : i % 3 === 1 ? 'bg-rose-200/40' : 'bg-amber-200/40'"
        :style="{
          left: Math.random() * 100 + '%',
          top: Math.random() * 100 + '%',
          width: (Math.random() * 200 + 150) + 'px',
          height: (Math.random() * 200 + 150) + 'px',
          animationDelay: Math.random() * 10 + 's',
          animationDuration: (Math.random() * 20 + 25) + 's'
        }"
      ></div>
    </div>

    <!-- Content Container -->
    <div class="relative z-10">
      <!-- Hero Section -->
      <section class="min-h-screen flex items-center justify-center px-4 py-20 relative">
        <!-- Decorative elements -->
        <div class="absolute top-20 left-10 w-2 h-32 bg-gradient-to-b from-emerald-400/30 to-transparent rounded-full hidden lg:block"></div>
        <div class="absolute bottom-20 right-10 w-2 h-32 bg-gradient-to-t from-rose-400/30 to-transparent rounded-full hidden lg:block"></div>
        
        <div class="max-w-6xl mx-auto w-full">
          <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Left: Text Content -->
            <div class="text-center lg:text-left space-y-8" v-reveal="'slide-right'">
              <!-- Top label -->
              <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/20 backdrop-blur-md rounded-full border border-white/30 shadow-sm">
                <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
                <span class="text-xs tracking-[0.3em] uppercase text-white/90 font-medium">Հարսանյաց հրավեր</span>
              </div>

              <!-- Names -->
              <div class="space-y-4">
                <div class="text-6xl sm:text-7xl md:text-8xl font-light text-white leading-tight font-shatrvan drop-shadow-lg">
                  Դավիթ
                </div>
                <div class="flex items-center justify-center lg:justify-start gap-4 my-6">
                  <div class="h-px flex-1 max-w-24 bg-gradient-to-r from-transparent via-emerald-400/50 to-emerald-400/50"></div>
                  <div class="text-4xl animate-heart-float">💚</div>
                  <div class="h-px flex-1 max-w-24 bg-gradient-to-l from-transparent via-rose-400/50 to-rose-400/50"></div>
                </div>
                <div class="text-6xl sm:text-7xl md:text-8xl font-light text-white leading-tight font-shatrvan drop-shadow-lg">
                  Սոնա
                </div>
              </div>

              <!-- Date -->
              <div class="pt-4">
                <div class="inline-block px-6 py-3 bg-white/20 backdrop-blur-md rounded-2xl border border-white/30 shadow-lg">
                  <div class="text-sm text-white/80 uppercase tracking-widest mb-1 font-medium">Ամսաթիվ</div>
                  <div class="text-2xl sm:text-3xl text-white font-light font-shatrvan">15.08.2025</div>
                </div>
              </div>

              <!-- Scroll indicator -->
              <div class="pt-8 lg:pt-12">
                <button 
                  @click="scrollToDetails"
                  class="inline-flex items-center gap-3 px-6 py-3 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white rounded-full shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 group"
                >
                  <span class="text-sm font-medium">Մանրամասներ</span>
                  <svg class="w-4 h-4 transform group-hover:translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                  </svg>
                </button>
              </div>
            </div>

            <!-- Right: Image with elegant frame -->
            <div class="relative" v-reveal="'slide-left'">
              <div class="relative">
                <!-- Main image -->
                <div class="relative aspect-[3/4] rounded-[3rem] overflow-hidden shadow-2xl border-8 border-white/80 bg-white">
                  <img 
                    src="/images/1.jpg" 
                    alt="Couple" 
                    class="w-full h-full object-cover"
                  />
                  <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent"></div>
                </div>
                
                <!-- Decorative elements -->
                <div class="absolute -top-6 -right-6 w-24 h-24 bg-gradient-to-br from-emerald-400/20 to-emerald-600/20 rounded-full blur-2xl animate-pulse-slow"></div>
                <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-gradient-to-br from-rose-400/20 to-rose-600/20 rounded-full blur-2xl animate-pulse-slow" style="animation-delay: 1s"></div>
                
                <!-- Floating badge -->
                <div class="absolute -bottom-4 left-1/2 transform -translate-x-1/2 bg-white/20 backdrop-blur-md rounded-2xl px-6 py-3 shadow-xl border border-white/30">
                  <div class="text-xs text-white/80 uppercase tracking-widest mb-1 font-medium">Մինչ մեր օրը</div>
                  <div class="flex items-center gap-3">
                    <div class="text-center">
                      <div class="text-2xl font-bold text-white font-shatrvan drop-shadow-md">{{ days }}</div>
                      <div class="text-[10px] text-white/70 uppercase">օր</div>
                    </div>
                    <div class="text-white/60">:</div>
                    <div class="text-center">
                      <div class="text-2xl font-bold text-white font-shatrvan drop-shadow-md">{{ hoursPadded }}</div>
                      <div class="text-[10px] text-white/70 uppercase">ժամ</div>
                    </div>
                    <div class="text-white/60">:</div>
                    <div class="text-center">
                      <div class="text-2xl font-bold text-white font-shatrvan drop-shadow-md">{{ minutesPadded }}</div>
                      <div class="text-[10px] text-white/70 uppercase">ր</div>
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
        <div class="max-w-5xl mx-auto w-full">
          <div class="bg-white/20 backdrop-blur-xl rounded-[3rem] p-8 sm:p-12 md:p-16 shadow-2xl border border-white/30 relative overflow-hidden" v-reveal="'fade-up'">
            <!-- Decorative background -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-emerald-400/20 to-transparent rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-gradient-to-tr from-rose-400/20 to-transparent rounded-full blur-3xl"></div>
            
            <div class="relative z-10">
              <!-- Header -->
              <div class="text-center mb-12">
                <div class="inline-block mb-6">
                  <div class="text-5xl animate-bounce-gentle">🌿</div>
                </div>
                <h2 class="text-4xl sm:text-5xl font-light text-white mb-4 font-shatrvan drop-shadow-lg">Մեր մասին</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-transparent via-emerald-400 to-transparent mx-auto rounded-full"></div>
              </div>

              <!-- Message -->
              <div class="text-center mb-12 space-y-4">
                <p class="text-lg text-white/90 leading-relaxed font-light drop-shadow-md">
                  Սիրելի բարեկամներ և ընկերներ,
                </p>
                <p class="text-base text-white/80 leading-relaxed font-light max-w-2xl mx-auto drop-shadow-md">
                  Մեր սերը գտավ իր կատարելությունը, և մենք ուրախ ենք հրավիրել ձեզ մեր հարսանիքին:
                </p>
                <p class="text-base text-white/80 leading-relaxed font-light max-w-2xl mx-auto drop-shadow-md">
                  Ձեր ներկայությունը մեր օրը կդարձնի ավելի հատուկ և անմոռաց:
                </p>
              </div>

              <!-- Details Grid -->
              <div class="grid md:grid-cols-2 gap-6 mb-10">
                <div class="bg-white/20 backdrop-blur-md rounded-2xl p-6 border border-white/30 shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1" v-reveal="'zoom'">
                  <div class="flex items-start gap-4">
                    <div class="text-3xl">📍</div>
                    <div>
                      <div class="text-xs text-white/70 uppercase tracking-widest mb-2 font-medium">Վայր</div>
                      <div class="text-white font-medium text-lg mb-1 drop-shadow-md">Երևանի Հարսանեկան Սրահ</div>
                      <div class="text-white/70 text-sm font-light">Աբովյան 20, Երևան</div>
                    </div>
                  </div>
                </div>

                <div class="bg-white/20 backdrop-blur-md rounded-2xl p-6 border border-white/30 shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1" v-reveal="'zoom'">
                  <div class="flex items-start gap-4">
                    <div class="text-3xl">🕐</div>
                    <div>
                      <div class="text-xs text-white/70 uppercase tracking-widest mb-2 font-medium">Ժամ</div>
                      <div class="text-white font-medium text-lg mb-1 drop-shadow-md">18:00</div>
                      <div class="text-white/70 text-sm font-light">Հավաքույթ - 17:30</div>
                    </div>
                  </div>
                </div>

                <div class="bg-white/20 backdrop-blur-md rounded-2xl p-6 border border-white/30 shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1" v-reveal="'zoom'">
                  <div class="flex items-start gap-4">
                    <div class="text-3xl">🎵</div>
                    <div>
                      <div class="text-xs text-white/70 uppercase tracking-widest mb-2 font-medium">Օրվա ծրագիր</div>
                      <div class="text-white font-medium text-lg drop-shadow-md">Ժամադրություն, Ճաշ, Պար</div>
                    </div>
                  </div>
                </div>

                <div class="bg-white/20 backdrop-blur-md rounded-2xl p-6 border border-white/30 shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1" v-reveal="'zoom'">
                  <div class="flex items-start gap-4">
                    <div class="text-3xl">📞</div>
                    <div>
                      <div class="text-xs text-white/70 uppercase tracking-widest mb-2 font-medium">Կապ</div>
                      <div class="text-white font-medium text-lg drop-shadow-md">+374 12 345 678</div>
                      <div class="text-white/70 text-sm font-light">Հարցերի դեպքում</div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Map button -->
              <div class="text-center">
                <button 
                  @click="openMaps"
                  class="inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white rounded-full shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 font-medium"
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
        </div>
      </section>

      <!-- Photo Gallery Section -->
      <section class="px-4 py-20">
        <div class="max-w-6xl mx-auto">
          <div class="text-center mb-16" v-reveal="'fade-up'">
            <div class="inline-block mb-6">
              <div class="text-5xl animate-bounce-gentle">📸</div>
            </div>
            <h2 class="text-4xl sm:text-5xl font-light text-white mb-4 font-shatrvan drop-shadow-lg">Մեր հիշողությունները</h2>
            <div class="w-24 h-1 bg-gradient-to-r from-transparent via-emerald-400 to-transparent mx-auto rounded-full"></div>
          </div>

          <div class="grid md:grid-cols-2 gap-8">
            <div class="group relative" v-reveal="'zoom'">
              <div class="relative aspect-[4/3] rounded-3xl overflow-hidden shadow-2xl border-4 border-white bg-white transform group-hover:scale-[1.02] transition-all duration-500">
                <img 
                  src="/images/1.jpg" 
                  alt="Memory" 
                  class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-8 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                  <div class="text-white text-xl font-medium mb-2">Մեր սիրո պատմությունը</div>
                  <div class="text-white/80 text-sm font-light">Մեր ճանապարհը միասին</div>
                </div>
              </div>
            </div>

            <div class="group relative" v-reveal="'zoom'">
              <div class="relative aspect-[4/3] rounded-3xl overflow-hidden shadow-2xl border-4 border-white bg-white transform group-hover:scale-[1.02] transition-all duration-500">
                <img 
                  src="/images/1.webp" 
                  alt="Memory" 
                  class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-8 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                  <div class="text-white text-xl font-medium mb-2">Մեր հիշողությունները</div>
                  <div class="text-white/80 text-sm font-light">Մեր ամենագեղեցիկ պահերը</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Quote Section -->
      <section class="px-4 py-20">
        <div class="max-w-4xl mx-auto">
          <div class="bg-white/20 backdrop-blur-md rounded-[3rem] p-12 sm:p-16 border border-white/30 shadow-xl text-center relative overflow-hidden" v-reveal="'fade-up'">
            <!-- Decorative elements -->
            <div class="absolute top-8 left-8 text-6xl text-white/20 font-serif leading-none">"</div>
            <div class="absolute bottom-8 right-8 text-6xl text-white/20 font-serif leading-none">"</div>
            
            <div class="relative z-10">
              <div class="text-2xl sm:text-3xl md:text-4xl font-light text-white/90 leading-relaxed italic mb-6 font-shatrvan drop-shadow-md">
                Սերը միակ բանն է, որ կարող է մեծացնել՝ բաժանվելիս:
              </div>
              <div class="text-white/70 text-sm uppercase tracking-widest font-medium">— Անհայտ</div>
            </div>
          </div>
        </div>
      </section>

      <!-- RSVP Section -->
      <section class="px-4 py-20 min-h-screen flex items-center">
        <div class="max-w-2xl mx-auto w-full">
          <div class="bg-white/20 backdrop-blur-xl rounded-[3rem] p-8 sm:p-12 shadow-2xl border border-white/30 relative overflow-hidden" v-reveal="'fade-up'">
            <!-- Decorative background -->
            <div class="absolute top-0 right-0 w-48 h-48 bg-gradient-to-br from-emerald-400/20 to-transparent rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-gradient-to-tr from-rose-400/20 to-transparent rounded-full blur-3xl"></div>
            
            <div class="relative z-10">
              <div class="text-center mb-10">
                <div class="inline-block mb-6">
                  <div class="text-5xl animate-bounce-gentle">💌</div>
                </div>
                <h3 class="text-3xl sm:text-4xl font-light text-white mb-4 font-shatrvan drop-shadow-lg">
                  Խնդրում ենք հաստատել Ձեր ներկայությունը
                </h3>
                <div class="inline-block px-6 py-2 bg-white/20 rounded-full border border-white/30">
                  <div class="text-sm text-white/90 font-medium">15.08.2025</div>
                </div>
              </div>

              <div class="space-y-6">
                <!-- Guest Of Selection -->
                <div>
                  <div class="text-xs text-white/80 uppercase tracking-widest mb-4 font-medium">Ու՞մ կողմից</div>
                  <div class="grid grid-cols-2 gap-4">
                    <label 
                      class="flex items-center justify-center gap-3 cursor-pointer p-4 rounded-xl border-2 transition-all duration-300 transform hover:scale-105"
                      :class="rsvp.guestOf === 'groom' 
                        ? 'bg-gradient-to-r from-emerald-500 to-emerald-600 border-emerald-500 text-white shadow-lg' 
                        : 'bg-white/20 border-white/30 text-white hover:border-white/50 hover:bg-white/30'"
                    >
                      <input 
                        type="radio" 
                        class="w-4 h-4" 
                        value="groom" 
                        v-model="rsvp.guestOf"
                      />
                      <span class="font-medium text-sm">Փեսայի կողմից</span>
                    </label>
                    <label 
                      class="flex items-center justify-center gap-3 cursor-pointer p-4 rounded-xl border-2 transition-all duration-300 transform hover:scale-105"
                      :class="rsvp.guestOf === 'bride' 
                        ? 'bg-gradient-to-r from-rose-500 to-rose-600 border-rose-500 text-white shadow-lg' 
                        : 'bg-white/20 border-white/30 text-white hover:border-white/50 hover:bg-white/30'"
                    >
                      <input 
                        type="radio" 
                        class="w-4 h-4" 
                        value="bride" 
                        v-model="rsvp.guestOf"
                      />
                      <span class="font-medium text-sm">Հարսի կողմից</span>
                    </label>
                  </div>
                </div>

                <!-- Name Input -->
                <div>
                  <label class="block text-xs text-white/80 uppercase tracking-widest mb-3 font-medium">Անուն Ազգանուն</label>
                  <input 
                    v-model="rsvp.name"
                    type="text"
                    placeholder="Ձեր անունը և ազգանունը"
                    class="w-full px-5 py-4 rounded-xl border-2 border-white/30 bg-white/20 text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 transition-all duration-300"
                  />
                </div>

                <!-- Attending Selection -->
                <div>
                  <div class="text-xs text-white/80 uppercase tracking-widest mb-4 font-medium">Ձեր պատասխանը</div>
                  <div class="grid grid-cols-2 gap-4">
                    <label 
                      class="flex items-center justify-center gap-3 cursor-pointer p-4 rounded-xl border-2 transition-all duration-300 transform hover:scale-105"
                      :class="rsvp.attending === true 
                        ? 'bg-gradient-to-r from-emerald-500 to-emerald-600 border-emerald-500 text-white shadow-lg' 
                        : 'bg-white/20 border-white/30 text-white hover:border-white/50 hover:bg-white/30'"
                    >
                      <input 
                        type="radio" 
                        class="w-4 h-4" 
                        :value="true" 
                        v-model="rsvp.attending"
                      />
                      <span class="font-medium text-sm">✅ Կգանք</span>
                    </label>
                    <label 
                      class="flex items-center justify-center gap-3 cursor-pointer p-4 rounded-xl border-2 transition-all duration-300 transform hover:scale-105"
                      :class="rsvp.attending === false 
                        ? 'bg-gradient-to-r from-rose-500 to-rose-600 border-rose-500 text-white shadow-lg' 
                        : 'bg-white/20 border-white/30 text-white hover:border-white/50 hover:bg-white/30'"
                    >
                      <input 
                        type="radio" 
                        class="w-4 h-4" 
                        :value="false" 
                        v-model="rsvp.attending"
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
                    class="w-full py-4 rounded-xl bg-gradient-to-r from-emerald-500 to-emerald-600 text-white font-medium shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                  >
                    <span v-if="!isSubmitting">💚 Ուղարկել պատասխանը</span>
                    <span v-else class="flex items-center justify-center gap-3">
                      <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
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
      <section class="px-4 py-20">
        <div class="max-w-5xl mx-auto">
          <div class="relative rounded-[3rem] overflow-hidden shadow-2xl border-4 border-white bg-white" v-reveal="'zoom'">
            <img 
              src="/images/1.jpg" 
              alt="Wedding" 
              class="w-full h-[500px] md:h-[600px] object-cover"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="text-center text-white px-4">
                <div class="text-5xl sm:text-6xl md:text-7xl font-light mb-8 font-shatrvan leading-tight">
                  Սիրով<br/>կպասենք ձեզ
                </div>
                <div class="flex items-center justify-center gap-4">
                  <div class="text-4xl animate-bounce-gentle">🌿</div>
                  <div class="h-px w-24 bg-white/40"></div>
                  <div class="text-4xl animate-bounce-gentle" style="animation-delay: 0.3s">💚</div>
                  <div class="h-px w-24 bg-white/40"></div>
                  <div class="text-4xl animate-bounce-gentle" style="animation-delay: 0.6s">🌿</div>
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
  transition: opacity 1s ease, transform 1s ease; 
}

.reveal--fade-up {
  transform: translateY(30px);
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

/* Gradient flow animation */
@keyframes gradientFlow {
  0%, 100% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
}

.animate-gradient-flow {
  background-size: 200% 200%;
  animation: gradientFlow 20s ease infinite;
}

/* Float organic animation */
@keyframes floatOrganic {
  0%, 100% {
    transform: translateY(0) translateX(0) scale(1);
    opacity: 0.3;
  }
  33% {
    transform: translateY(-50px) translateX(30px) scale(1.1);
    opacity: 0.4;
  }
  66% {
    transform: translateY(-100px) translateX(-30px) scale(0.9);
    opacity: 0.35;
  }
}

.animate-float-organic {
  animation: floatOrganic 25s ease-in-out infinite;
}

/* Heart float animation */
@keyframes heartFloat {
  0%, 100% {
    transform: translateY(0) scale(1);
  }
  50% {
    transform: translateY(-10px) scale(1.1);
  }
}

.animate-heart-float {
  animation: heartFloat 3s ease-in-out infinite;
}

/* Pulse slow animation */
@keyframes pulseSlow {
  0%, 100% {
    opacity: 0.2;
    transform: scale(1);
  }
  50% {
    opacity: 0.4;
    transform: scale(1.05);
  }
}

.animate-pulse-slow {
  animation: pulseSlow 4s ease-in-out infinite;
}

/* Bounce gentle animation */
@keyframes bounceGentle {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-8px);
  }
}

.animate-bounce-gentle {
  animation: bounceGentle 2.5s ease-in-out infinite;
}
</style>

