<template>
  <div class="min-h-screen relative overflow-hidden">
    <!-- Fixed Background Image with Parallax Effect -->
    <div 
      class="fixed inset-0 bg-center bg-cover bg-no-repeat transform transition-transform duration-1000"
      :style="{ backgroundImage: `url('/images/1.webp')`, transform: `scale(${parallaxScale})` }"
      aria-hidden="true"
    ></div>
    
    <!-- Gradient overlay for better readability - Darker colors -->
    <div class="fixed inset-0 bg-gradient-to-b from-slate-900/85 via-indigo-950/80 to-slate-900/90"></div>
    
    <!-- Animated background particles - Different style -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
      <div 
        v-for="i in 30" 
        :key="i"
        class="absolute rounded-full animate-twinkle"
        :class="i % 3 === 0 ? 'w-2 h-2 bg-purple-400/30' : i % 3 === 1 ? 'w-1 h-1 bg-indigo-400/40' : 'w-1.5 h-1.5 bg-pink-400/30'"
        :style="{
          left: Math.random() * 100 + '%',
          top: Math.random() * 100 + '%',
          animationDelay: Math.random() * 5 + 's',
          animationDuration: (Math.random() * 3 + 2) + 's'
        }"
      ></div>
    </div>
    
    <!-- Animated geometric shapes -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none opacity-10">
      <div class="absolute top-20 left-10 w-32 h-32 border-2 border-purple-500/30 rounded-lg animate-rotate-slow"></div>
      <div class="absolute bottom-32 right-20 w-24 h-24 border-2 border-indigo-500/30 rounded-full animate-pulse-slow"></div>
      <div class="absolute top-1/2 left-1/4 w-16 h-16 border-2 border-pink-500/30 rotate-45 animate-float-slow"></div>
    </div>
    
    <!-- Content Container -->
    <div class="relative z-10">
      <!-- Hero Section -->
      <section class="min-h-screen flex flex-col justify-between px-4 py-8 sm:py-12">
        <!-- Top caption -->
        <div class="text-white animate-slide-down" v-reveal="'slide-down'">
          <div class="inline-block px-6 py-3 bg-slate-800/40 backdrop-blur-md rounded-full border border-slate-600/50 shadow-2xl">
            <div class="leading-tight text-lg sm:text-xl font-light tracking-widest uppercase">
              <div class="font-shatrvan">💐 Հարսանյաց</div>
              <div class="font-shatrvan">հրավեր</div>
            </div>
          </div>
        </div>

        <!-- Center names and date -->
        <div class="flex-1 flex flex-col items-center justify-center text-center text-white px-6">
          <div class="mb-8" v-reveal="'zoom'">
            <div class="text-5xl sm:text-6xl lg:text-7xl font-shatrvan mb-6 font-bold leading-tight">
              <div class="bg-gradient-to-r from-purple-400 via-indigo-400 to-slate-300 bg-clip-text text-transparent animate-gradient-shift">
                Դավիթ
              </div>
              <div class="text-4xl sm:text-5xl my-4 opacity-80 animate-pulse-heart">❤️</div>
              <div class="bg-gradient-to-r from-slate-300 via-indigo-400 to-purple-400 bg-clip-text text-transparent animate-gradient-shift-reverse">
                Սոնա
              </div>
            </div>
            <div class="text-xl sm:text-2xl tracking-wide opacity-90 font-light mt-6">
              <div class="inline-block px-6 py-2 bg-slate-800/50 backdrop-blur-sm rounded-full border border-slate-600/30 shadow-lg">
                15.08.2025
              </div>
            </div>
          </div>

          <!-- Countdown Timer -->
          <div class="mt-8 max-w-2xl w-full">
            <div class="bg-slate-800/40 backdrop-blur-md rounded-3xl p-6 sm:p-10 border border-slate-600/50 shadow-2xl relative overflow-hidden">
              <!-- Animated background gradient -->
              <div class="absolute inset-0 bg-gradient-to-r from-purple-600/10 via-indigo-600/10 to-pink-600/10 animate-gradient-move"></div>
              
              <div class="relative z-10">
                <div class="text-center mb-6">
                  <div class="text-lg sm:text-xl text-slate-300 font-medium mb-2">Մինչ մեր օրը</div>
                  <div class="w-32 h-1 bg-gradient-to-r from-transparent via-purple-400 to-transparent mx-auto rounded-full animate-pulse-line"></div>
                </div>
                <div class="flex items-stretch justify-center gap-4 sm:gap-8 text-white">
                  <div class="flex flex-col items-center flex-1 animate-countdown-pulse" style="animation-delay: 0s">
                    <div class="text-5xl sm:text-6xl lg:text-7xl font-extrabold leading-none text-white mb-2 drop-shadow-lg" style="text-shadow: 0 0 20px rgba(167, 139, 250, 0.5), 0 0 40px rgba(139, 92, 246, 0.3);">
                      {{ days }}
                    </div>
                    <div class="text-xs sm:text-sm text-slate-300 mt-2 font-medium uppercase tracking-wider">օր</div>
                  </div>
                  <div class="w-px bg-gradient-to-b from-transparent via-slate-500/50 to-transparent"></div>
                  <div class="flex flex-col items-center flex-1 animate-countdown-pulse" style="animation-delay: 0.2s">
                    <div class="text-5xl sm:text-6xl lg:text-7xl font-extrabold leading-none text-white mb-2 drop-shadow-lg" style="text-shadow: 0 0 20px rgba(129, 140, 248, 0.5), 0 0 40px rgba(99, 102, 241, 0.3);">
                      {{ hoursPadded }}
                    </div>
                    <div class="text-xs sm:text-sm text-slate-300 mt-2 font-medium uppercase tracking-wider">ժամ</div>
                  </div>
                  <div class="w-px bg-gradient-to-b from-transparent via-slate-500/50 to-transparent"></div>
                  <div class="flex flex-col items-center flex-1 animate-countdown-pulse" style="animation-delay: 0.4s">
                    <div class="text-5xl sm:text-6xl lg:text-7xl font-extrabold leading-none text-white mb-2 drop-shadow-lg" style="text-shadow: 0 0 20px rgba(196, 181, 253, 0.5), 0 0 40px rgba(167, 139, 250, 0.3);">
                      {{ minutesPadded }}
                    </div>
                    <div class="text-xs sm:text-sm text-slate-300 mt-2 font-medium uppercase tracking-wider">րոպե</div>
                  </div>
                  <div class="w-px bg-gradient-to-b from-transparent via-slate-500/50 to-transparent"></div>
                  <div class="flex flex-col items-center flex-1 animate-countdown-pulse" style="animation-delay: 0.6s">
                    <div class="text-5xl sm:text-6xl lg:text-7xl font-extrabold leading-none text-white mb-2 drop-shadow-lg" style="text-shadow: 0 0 20px rgba(192, 132, 252, 0.5), 0 0 40px rgba(168, 85, 247, 0.3);">
                      {{ secondsPadded }}
                    </div>
                    <div class="text-xs sm:text-sm text-slate-300 mt-2 font-medium uppercase tracking-wider">վարկյան</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Down arrow -->
        <button 
          @click="scrollToDetails" 
          type="button" 
          class="mx-auto flex flex-col items-center text-slate-300 hover:text-white transition-all duration-300 group"
          v-reveal="'fade-up'"
        >
          <span class="text-sm mb-2 opacity-70 group-hover:opacity-100 transition-opacity font-medium">Մանրամասներ</span>
          <svg 
            class="w-8 h-8 animate-float-arrow group-hover:scale-125 transition-transform" 
            viewBox="0 0 24 24" 
            fill="none" 
            stroke="currentColor" 
            stroke-width="2" 
            stroke-linecap="round" 
            stroke-linejoin="round"
          >
            <path d="M6 9l6 6 6-6" />
          </svg>
        </button>
      </section>
      
      <!-- Details Section -->
      <section ref="detailsRef" class="px-4 py-20 min-h-screen flex items-center">
        <div class="max-w-2xl mx-auto w-full">
          <div class="bg-slate-800/90 backdrop-blur-xl rounded-3xl p-8 sm:p-12 shadow-2xl border border-slate-600/50" v-reveal="'rotate'">
            <!-- Decorative elements -->
            <div class="flex items-center justify-center mb-10">
              <div class="w-32 h-1 bg-gradient-to-r from-transparent via-purple-500 to-transparent rounded-full animate-pulse-line"></div>
              <div class="mx-6 text-5xl animate-rotate-emoji">💕</div>
              <div class="w-32 h-1 bg-gradient-to-r from-transparent via-purple-500 to-transparent rounded-full animate-pulse-line"></div>
            </div>

            <div class="text-center mb-10">
              <p class="text-slate-200 leading-relaxed text-lg sm:text-xl mb-6 font-medium">
                Սիրելի բարեկամներ և ընկերներ,
              </p>
              <p class="text-slate-300 leading-relaxed text-lg sm:text-xl mb-4">
                Մենք ուրախ ենք, որ կիսում ենք ձեզ հետ մեր կյանքի ամենաթանկ օրը։
              </p>
              <p class="text-slate-200 leading-relaxed text-lg sm:text-xl font-semibold">
                Ձեր ներկայությունը մեր օրը կդարձնի ավելի հատուկ:
              </p>
            </div>

            <div class="bg-gradient-to-br from-slate-700/80 via-indigo-900/60 to-purple-900/60 rounded-2xl p-8 border border-slate-600/50 shadow-xl">
              <div class="text-center">
                <div class="text-purple-400 tracking-widest mb-3 font-semibold text-sm uppercase">ՊԱՍԱԿԴՐՈՒԹՅՈՒՆ</div>
                <div class="text-5xl sm:text-6xl font-extrabold text-slate-100 mb-4 font-shatrvan">16:00</div>
                <div class="text-2xl sm:text-3xl font-bold text-slate-200 mb-2 font-shatrvan">Սուրբ Գրիգոր Լուսավորիչ</div>
                <div class="text-slate-400 mb-6 text-lg">Հասցե՝ ք. Երևան, Հայաստան</div>

                <button 
                  @click="openMaps" 
                  class="inline-flex items-center justify-center px-8 py-4 rounded-full bg-gradient-to-r from-indigo-600 via-purple-600 to-slate-600 text-white font-semibold hover:from-indigo-700 hover:via-purple-700 hover:to-slate-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 hover:rotate-1"
                >
                  <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                  </svg>
                  Ինչպես հասնել
                </button>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Photo Gallery Section -->
      <section class="px-4 py-20">
        <div class="max-w-6xl mx-auto">
          <div class="text-center mb-12 text-white" v-reveal="'fade-up'">
            <h2 class="text-3xl sm:text-4xl font-bold mb-4 font-shatrvan bg-gradient-to-r from-slate-200 via-purple-300 to-indigo-300 bg-clip-text text-transparent">Մեր հիշողությունները</h2>
            <div class="w-32 h-1 bg-gradient-to-r from-transparent via-purple-400 to-transparent mx-auto rounded-full animate-pulse-line"></div>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6" v-reveal="'slide-in'">
            <div class="group relative rounded-2xl overflow-hidden shadow-2xl transform hover:scale-110 hover:rotate-2 transition-all duration-700">
              <div class="absolute inset-0 bg-gradient-to-br from-purple-600/20 to-indigo-600/20 z-10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
              <img 
                src="/images/1.jpg" 
                alt="Couple photo" 
                class="w-full h-64 md:h-80 object-cover transform group-hover:scale-110 transition-transform duration-700"
              />
              <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end justify-center pb-4 z-20">
                <span class="text-white font-semibold transform translate-y-4 group-hover:translate-y-0 transition-all duration-500 text-lg">Սեր</span>
              </div>
            </div>
            <div class="group relative rounded-2xl overflow-hidden shadow-2xl transform hover:scale-110 hover:-rotate-2 transition-all duration-700 md:col-span-2">
              <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/20 to-purple-600/20 z-10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
              <img 
                src="/images/1.webp" 
                alt="Couple photo" 
                class="w-full h-64 md:h-80 object-cover transform group-hover:scale-110 transition-transform duration-700"
              />
              <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end justify-center pb-4 z-20">
                <span class="text-white font-semibold transform translate-y-4 group-hover:translate-y-0 transition-all duration-500 text-lg">Մեր ճանապարհը</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Quote Section -->
      <section class="px-4 py-20">
        <div class="max-w-4xl mx-auto">
          <div class="bg-slate-800/90 backdrop-blur-xl rounded-3xl p-10 sm:p-16 shadow-2xl border border-slate-600/50 text-center relative overflow-hidden" v-reveal="'skew'">
            <div class="absolute inset-0 bg-gradient-to-br from-purple-600/10 via-indigo-600/10 to-slate-600/10 animate-gradient-move"></div>
            <div class="relative z-10">
              <div class="text-6xl mb-6 animate-float-emoji">💐</div>
              <blockquote class="text-2xl sm:text-3xl text-slate-200 leading-relaxed font-shatrvan italic mb-8">
                "Սերը չի մահանում: Այն վերածվում է հիշողությանների, որոնք հավերժական են:"
              </blockquote>
              <div class="text-slate-400 text-lg font-medium">— Դավիթ & Սոնա</div>
              <div class="mt-8 flex items-center justify-center">
                <div class="w-32 h-1 bg-gradient-to-r from-transparent via-purple-400 to-transparent rounded-full animate-pulse-line"></div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- RSVP Section -->
      <section class="px-4 py-20 min-h-screen flex items-center">
        <div class="max-w-2xl mx-auto w-full">
          <div class="bg-slate-800/90 backdrop-blur-xl rounded-3xl p-8 sm:p-12 shadow-2xl border border-slate-600/50 relative overflow-hidden" v-reveal="'flip'">
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-900/20 via-purple-900/20 to-slate-900/20 animate-gradient-move"></div>
            <div class="relative z-10">
              <div class="text-center mb-10">
                <div class="text-5xl mb-6 animate-float-emoji">💌</div>
                <h3 class="text-2xl sm:text-3xl font-bold text-slate-100 leading-tight mb-6 font-shatrvan">
                  Խնդրում ենք հաստատել Ձեր ներկայությունը
                </h3>
                <div class="inline-block px-8 py-4 bg-gradient-to-r from-indigo-700 via-purple-700 to-slate-700 rounded-full shadow-lg border border-slate-600/50">
                  <div class="text-2xl font-extrabold text-white font-shatrvan">05.08.2025</div>
                </div>
              </div>

            <div class="space-y-8">
              <!-- Guest Of Selection -->
              <div>
                <div class="text-slate-200 font-semibold mb-4 text-lg">Ու՞մ կողմից</div>
                <div class="grid grid-cols-2 gap-4">
                  <label 
                    class="flex items-center justify-center gap-3 cursor-pointer select-none p-5 rounded-xl border-2 transition-all duration-300 transform hover:scale-105"
                    :class="rsvp.guestOf === 'groom' 
                      ? 'bg-gradient-to-r from-indigo-600 to-indigo-700 border-indigo-500 text-white shadow-lg' 
                      : 'bg-slate-700/50 border-slate-600 text-slate-300 hover:border-slate-500 hover:bg-slate-700'"
                  >
                    <input 
                      type="radio" 
                      class="h-5 w-5" 
                      value="groom" 
                      v-model="rsvp.guestOf"
                      @change="rsvp.guestOf = 'groom'"
                    />
                    <span class="font-semibold">👔 Փեսայի կողմից</span>
                  </label>
                  <label 
                    class="flex items-center justify-center gap-3 cursor-pointer select-none p-5 rounded-xl border-2 transition-all duration-300 transform hover:scale-105"
                    :class="rsvp.guestOf === 'bride' 
                      ? 'bg-gradient-to-r from-purple-600 to-purple-700 border-purple-500 text-white shadow-lg' 
                      : 'bg-slate-700/50 border-slate-600 text-slate-300 hover:border-slate-500 hover:bg-slate-700'"
                  >
                    <input 
                      type="radio" 
                      class="h-5 w-5" 
                      value="bride" 
                      v-model="rsvp.guestOf"
                      @change="rsvp.guestOf = 'bride'"
                    />
                    <span class="font-semibold">👗 Հարսի կողմից</span>
                  </label>
                </div>
              </div>

              <!-- Name Input -->
              <div>
                <label class="block text-slate-200 font-semibold mb-3 text-lg">Անուն Ազգանուն</label>
                <input 
                  v-model="rsvp.name"
                  type="text"
                  placeholder="Ձեր անունը և ազգանունը"
                  class="w-full h-14 rounded-xl border-2 border-slate-600 bg-slate-700/50 text-slate-100 placeholder-slate-400 px-5 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-300 text-lg"
                />
              </div>

              <!-- Attending Selection -->
              <div>
                <div class="text-slate-200 font-semibold mb-4 text-lg">Ձեր պատասխանը</div>
                <div class="grid grid-cols-2 gap-4">
                  <label 
                    class="flex items-center justify-center gap-3 cursor-pointer select-none p-5 rounded-xl border-2 transition-all duration-300 transform hover:scale-105"
                    :class="rsvp.attending === true 
                      ? 'bg-gradient-to-r from-emerald-600 to-green-600 border-emerald-500 text-white shadow-lg' 
                      : 'bg-slate-700/50 border-slate-600 text-slate-300 hover:border-slate-500 hover:bg-slate-700'"
                  >
                    <input 
                      type="radio" 
                      class="h-5 w-5" 
                      :value="true" 
                      v-model="rsvp.attending"
                      @change="rsvp.attending = true"
                    />
                    <span class="font-semibold">✅ Կգանք</span>
                  </label>
                  <label 
                    class="flex items-center justify-center gap-3 cursor-pointer select-none p-5 rounded-xl border-2 transition-all duration-300 transform hover:scale-105"
                    :class="rsvp.attending === false 
                      ? 'bg-gradient-to-r from-slate-600 to-slate-700 border-slate-500 text-white shadow-lg' 
                      : 'bg-slate-700/50 border-slate-600 text-slate-300 hover:border-slate-500 hover:bg-slate-700'"
                  >
                    <input 
                      type="radio" 
                      class="h-5 w-5" 
                      :value="false" 
                      v-model="rsvp.attending"
                      @change="rsvp.attending = false"
                    />
                    <span class="font-semibold">❌ Չենք կարող գալ</span>
                  </label>
                </div>
              </div>

              <!-- Submit Button -->
              <div class="pt-4">
                <button 
                  @click="submitRsvp"
                  :disabled="!canSubmit"
                  class="w-full h-14 rounded-full bg-gradient-to-r from-indigo-600 via-purple-600 to-slate-600 text-white font-semibold hover:from-indigo-700 hover:via-purple-700 hover:to-slate-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 hover:rotate-1 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none text-lg"
                >
                  <span v-if="!isSubmitting">📤 Ուղարկել պատասխանը</span>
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
          <div class="relative rounded-3xl overflow-hidden shadow-2xl transform hover:scale-[1.02] hover:rotate-1 transition-all duration-700" v-reveal="'zoom-in'">
            <img 
              src="/images/1.jpg" 
              class="w-full h-[500px] md:h-[600px] object-cover" 
              alt="Couple" 
            />
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-indigo-950/70 to-transparent"></div>
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="text-center px-4">
                <div class="text-6xl sm:text-7xl mb-8 animate-float-emoji">💐</div>
                <div class="text-4xl sm:text-5xl md:text-6xl text-white font-bold drop-shadow-lg mb-6 font-shatrvan bg-gradient-to-r from-slate-100 via-purple-200 to-indigo-200 bg-clip-text text-transparent">
                  Սիրով կսպասենք
                </div>
                <div class="text-xl sm:text-2xl text-slate-200 font-shatrvan mb-8">
                  Մեր հատուկ օրը ձեզ հետ կիսելու համար
                </div>
                <div class="flex items-center justify-center space-x-3 text-slate-300">
                  <div class="w-20 h-px bg-gradient-to-r from-transparent to-purple-400/50 animate-pulse-line"></div>
                  <span class="text-lg font-semibold font-shatrvan">15.08.2025</span>
                  <div class="w-20 h-px bg-gradient-to-l from-transparent to-purple-400/50 animate-pulse-line"></div>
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

// Parallax effect
const parallaxScale = ref(1)
const handleScroll = () => {
  const scrolled = window.pageYOffset
  parallaxScale.value = 1 + scrolled * 0.0005
}
onMounted(() => {
  window.addEventListener('scroll', handleScroll)
})
onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll)
})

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
  transform: translateY(30px);
}

.reveal--slide-down {
  transform: translateY(-50px);
}

.reveal--zoom {
  transform: scale(0.8);
}

.reveal--scale {
  transform: scale(0.9);
}

.reveal--rotate {
  transform: rotate(-5deg) scale(0.95);
}

.reveal--skew {
  transform: skewY(-2deg) translateY(30px);
}

.reveal--slide-in {
  transform: translateX(-100px);
}

.reveal--flip {
  transform: rotateY(90deg);
  perspective: 1000px;
}

.reveal--zoom-in {
  transform: scale(0.7);
}

.reveal--fade-up {
  transform: translateY(50px);
}

.reveal-visible { 
  opacity: 1; 
  transform: none !important; 
}

.animate-slide-down {
  animation: slideDown 1s ease-out;
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Twinkling stars animation */
@keyframes twinkle {
  0%, 100% {
    opacity: 0.3;
    transform: scale(1);
  }
  50% {
    opacity: 1;
    transform: scale(1.2);
  }
}

.animate-twinkle {
  animation: twinkle 2s ease-in-out infinite;
}

/* Rotate slow animation */
@keyframes rotateSlow {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

.animate-rotate-slow {
  animation: rotateSlow 20s linear infinite;
}

/* Pulse slow animation */
@keyframes pulseSlow {
  0%, 100% {
    opacity: 0.3;
    transform: scale(1);
  }
  50% {
    opacity: 0.6;
    transform: scale(1.1);
  }
}

.animate-pulse-slow {
  animation: pulseSlow 4s ease-in-out infinite;
}

/* Float slow animation */
@keyframes floatSlow {
  0%, 100% {
    transform: translateY(0) translateX(0);
  }
  33% {
    transform: translateY(-20px) translateX(10px);
  }
  66% {
    transform: translateY(-10px) translateX(-10px);
  }
}

.animate-float-slow {
  animation: floatSlow 6s ease-in-out infinite;
}

/* Gradient shift animation */
@keyframes gradientShift {
  0%, 100% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
}

.animate-gradient-shift {
  background-size: 200% 200%;
  animation: gradientShift 3s ease infinite;
}

.animate-gradient-shift-reverse {
  background-size: 200% 200%;
  animation: gradientShift 3s ease infinite reverse;
}

/* Pulse heart animation */
@keyframes pulseHeart {
  0%, 100% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.2);
  }
}

.animate-pulse-heart {
  animation: pulseHeart 2s ease-in-out infinite;
}

/* Pulse line animation */
@keyframes pulseLine {
  0%, 100% {
    opacity: 0.5;
    transform: scaleX(1);
  }
  50% {
    opacity: 1;
    transform: scaleX(1.2);
  }
}

.animate-pulse-line {
  animation: pulseLine 2s ease-in-out infinite;
}

/* Countdown pulse animation */
@keyframes countdownPulse {
  0%, 100% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.05);
  }
}

.animate-countdown-pulse {
  animation: countdownPulse 2s ease-in-out infinite;
}

/* Float arrow animation */
@keyframes floatArrow {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(10px);
  }
}

.animate-float-arrow {
  animation: floatArrow 2s ease-in-out infinite;
}

/* Float emoji animation */
@keyframes floatEmoji {
  0%, 100% {
    transform: translateY(0) rotate(0deg);
  }
  25% {
    transform: translateY(-10px) rotate(-5deg);
  }
  75% {
    transform: translateY(-5px) rotate(5deg);
  }
}

.animate-float-emoji {
  animation: floatEmoji 3s ease-in-out infinite;
}

/* Rotate emoji animation */
@keyframes rotateEmoji {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

.animate-rotate-emoji {
  animation: rotateEmoji 8s linear infinite;
}

/* Gradient move animation */
@keyframes gradientMove {
  0% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
  100% {
    background-position: 0% 50%;
  }
}

.animate-gradient-move {
  background-size: 200% 200%;
  animation: gradientMove 8s ease infinite;
}

/* Smooth scrolling */
html {
  scroll-behavior: smooth;
}
</style>

