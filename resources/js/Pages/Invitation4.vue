<template>
  <div class="min-h-screen relative overflow-hidden">
    <!-- Fixed Background Image with Parallax Effect -->
    <div 
      class="fixed inset-0 bg-center bg-cover bg-no-repeat transform transition-transform duration-1000"
      :style="{ backgroundImage: `url('/images/1.webp')`, transform: `scale(${parallaxScale})` }"
      aria-hidden="true"
    ></div>
    
    <!-- Gradient overlay for better readability -->
    <div class="fixed inset-0 bg-gradient-to-b from-black/70 via-black/50 to-black/80"></div>
    
    <!-- Animated background particles -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
      <div 
        v-for="i in 20" 
        :key="i"
        class="absolute w-1 h-1 bg-white/30 rounded-full"
        :style="{
          left: Math.random() * 100 + '%',
          top: Math.random() * 100 + '%',
          animationDelay: Math.random() * 3 + 's',
          animationDuration: (Math.random() * 3 + 2) + 's'
        }"
      ></div>
    </div>
    
    <!-- Content Container -->
    <div class="relative z-10">
      <!-- Hero Section -->
      <section class="min-h-screen flex flex-col justify-between px-4 py-8 sm:py-12">
        <!-- Top caption -->
        <div class="text-white animate-fade-in" v-reveal>
          <div class="inline-block px-6 py-3 bg-white/10 backdrop-blur-md rounded-full border border-white/20">
            <div class="leading-tight text-lg sm:text-xl font-light tracking-widest uppercase">
              <div class="font-shatrvan">💒 Հարսանյաց</div>
              <div class="font-shatrvan">հրավեր</div>
            </div>
          </div>
        </div>

        <!-- Center names and date -->
        <div class="flex-1 flex flex-col items-center justify-center text-center text-white px-6">
          <div class="mb-6" v-reveal>
            <div class="text-4xl sm:text-5xl lg:text-6xl font-shatrvan mb-4 font-bold">
              Տիգրան
              <span class="text-rose-300 mx-4">&</span>
              Նարինե
            </div>
            <div class="text-xl sm:text-2xl tracking-wide opacity-90 font-light">
              11.07.2025
            </div>
          </div>

          <!-- Countdown Timer -->
          <div class="mt-8 max-w-2xl w-full" v-reveal>
            <div class="bg-white/10 backdrop-blur-md rounded-3xl p-6 sm:p-8 border border-white/20 shadow-2xl">
              <div class="flex items-stretch justify-center gap-4 sm:gap-6 text-white">
                <div class="flex flex-col items-center flex-1">
                  <div class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-none bg-gradient-to-b from-white to-white/80 bg-clip-text text-transparent">
                    {{ days }}
                  </div>
                  <div class="text-xs sm:text-sm opacity-80 mt-2 font-medium">օր</div>
                </div>
                <div class="w-px bg-white/30"></div>
                <div class="flex flex-col items-center flex-1">
                  <div class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-none bg-gradient-to-b from-white to-white/80 bg-clip-text text-transparent">
                    {{ hoursPadded }}
                  </div>
                  <div class="text-xs sm:text-sm opacity-80 mt-2 font-medium">ժամ</div>
                </div>
                <div class="w-px bg-white/30"></div>
                <div class="flex flex-col items-center flex-1">
                  <div class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-none bg-gradient-to-b from-white to-white/80 bg-clip-text text-transparent">
                    {{ minutesPadded }}
                  </div>
                  <div class="text-xs sm:text-sm opacity-80 mt-2 font-medium">րոպե</div>
                </div>
                <div class="w-px bg-white/30"></div>
                <div class="flex flex-col items-center flex-1">
                  <div class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-none bg-gradient-to-b from-white to-white/80 bg-clip-text text-transparent">
                    {{ secondsPadded }}
                  </div>
                  <div class="text-xs sm:text-sm opacity-80 mt-2 font-medium">վարկյան</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Down arrow -->
        <button 
          @click="scrollToDetails" 
          type="button" 
          class="mx-auto flex flex-col items-center text-white/90 hover:text-white transition-all duration-300 group"
          v-reveal
        >
          <span class="text-sm mb-2 opacity-70 group-hover:opacity-100 transition-opacity">Մանրամասներ</span>
          <svg 
            class="w-8 h-8 animate-bounce group-hover:scale-110 transition-transform" 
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
          <div class="bg-white/95 backdrop-blur-xl rounded-3xl p-8 sm:p-12 shadow-2xl border border-white/20" v-reveal>
            <!-- Decorative elements -->
            <div class="flex items-center justify-center mb-8">
              <div class="w-24 h-1 bg-gradient-to-r from-transparent via-rose-400 to-transparent rounded-full"></div>
              <div class="mx-4 text-4xl">💕</div>
              <div class="w-24 h-1 bg-gradient-to-r from-transparent via-rose-400 to-transparent rounded-full"></div>
            </div>

            <div class="text-center mb-10">
              <p class="text-gray-700 leading-relaxed text-lg sm:text-xl mb-6">
                Բարեկամներ,
              </p>
              <p class="text-gray-700 leading-relaxed text-lg sm:text-xl mb-4">
                Սիրով հրավիրում ենք Ձեզ կիսելու մեզ հետ մեր կյանքի կարեւորագույն օրը։
              </p>
              <p class="text-gray-700 leading-relaxed text-lg sm:text-xl font-medium">
                Սպասում ենք Ձեզ մեր հարսանիքին։
              </p>
            </div>

            <div class="bg-gradient-to-br from-rose-50 to-pink-50 rounded-2xl p-8 border border-rose-200/50">
              <div class="text-center">
                <div class="text-rose-600 tracking-widest mb-3 font-semibold text-sm uppercase">ՊԱՍԱԿԴՐՈՒԹՅՈՒՆ</div>
                <div class="text-5xl sm:text-6xl font-extrabold text-gray-900 mb-4 font-shatrvan">13:00</div>
                <div class="text-2xl sm:text-3xl font-bold text-gray-800 mb-2 font-shatrvan">Սուրբ Գրիգոր Լուսավորիչ</div>
                <div class="text-gray-600 mb-6 text-lg">Հասցե՝ ք. Երևան</div>

                <button 
                  @click="openMaps" 
                  class="inline-flex items-center justify-center px-8 py-4 rounded-full bg-gradient-to-r from-rose-500 to-pink-500 text-white font-semibold hover:from-rose-600 hover:to-pink-600 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105"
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
        <div class="max-w-5xl mx-auto">
          <div class="text-center mb-12 text-white" v-reveal>
            <h2 class="text-3xl sm:text-4xl font-bold mb-4 font-shatrvan">Մեր հիշողությունները</h2>
            <div class="w-24 h-1 bg-gradient-to-r from-transparent via-rose-400 to-transparent mx-auto rounded-full"></div>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6" v-reveal>
            <div class="group relative rounded-2xl overflow-hidden shadow-2xl transform hover:scale-105 transition-all duration-500">
              <img 
                :src="props.invitation_data?.ceremony?.image || '/images/1.jpg'" 
                alt="Ceremony" 
                class="w-full h-64 md:h-80 object-cover"
              />
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </div>
            <div class="group relative rounded-2xl overflow-hidden shadow-2xl transform hover:scale-105 transition-all duration-500">
              <img 
                :src="props.invitation_data?.reception?.image || '/images/1.webp'" 
                alt="Reception" 
                class="w-full h-64 md:h-80 object-cover"
              />
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </div>
          </div>
        </div>
      </section>

      <!-- RSVP Section -->
      <section class="px-4 py-20 min-h-screen flex items-center">
        <div class="max-w-2xl mx-auto w-full">
          <div class="bg-white/95 backdrop-blur-xl rounded-3xl p-8 sm:p-12 shadow-2xl border border-white/20" v-reveal>
            <div class="text-center mb-10">
              <div class="text-4xl mb-4">💌</div>
              <h3 class="text-2xl sm:text-3xl font-bold text-gray-900 leading-tight mb-4 font-shatrvan">
                Խնդրում ենք հաստատել Ձեր ներկայությունը
              </h3>
              <div class="inline-block px-6 py-3 bg-gradient-to-r from-rose-500 to-pink-500 rounded-full">
                <div class="text-2xl font-extrabold text-white font-shatrvan">01.08.2025</div>
              </div>
            </div>

            <div class="space-y-8">
              <!-- Guest Of Selection -->
              <div>
                <div class="text-gray-800 font-semibold mb-4 text-lg">Ու՞մ կողմից</div>
                <div class="grid grid-cols-2 gap-4">
                  <label 
                    class="flex items-center justify-center gap-3 cursor-pointer select-none p-4 rounded-xl border-2 transition-all duration-300"
                    :class="rsvp.guestOf === 'groom' 
                      ? 'bg-gradient-to-r from-blue-500 to-blue-600 border-blue-500 text-white' 
                      : 'bg-gray-50 border-gray-200 text-gray-700 hover:border-gray-300'"
                  >
                    <input 
                      type="radio" 
                      class="h-5 w-5" 
                      value="groom" 
                      v-model="rsvp.guestOf"
                      @change="rsvp.guestOf = 'groom'"
                    />
                    <span class="font-medium">Փեսայի կողմից</span>
                  </label>
                  <label 
                    class="flex items-center justify-center gap-3 cursor-pointer select-none p-4 rounded-xl border-2 transition-all duration-300"
                    :class="rsvp.guestOf === 'bride' 
                      ? 'bg-gradient-to-r from-rose-500 to-pink-500 border-rose-500 text-white' 
                      : 'bg-gray-50 border-gray-200 text-gray-700 hover:border-gray-300'"
                  >
                    <input 
                      type="radio" 
                      class="h-5 w-5" 
                      value="bride" 
                      v-model="rsvp.guestOf"
                      @change="rsvp.guestOf = 'bride'"
                    />
                    <span class="font-medium">Հարսի կողմից</span>
                  </label>
                </div>
              </div>

              <!-- Name Input -->
              <div>
                <label class="block text-gray-800 font-semibold mb-3 text-lg">Անուն Ազգանուն</label>
                <input 
                  v-model="rsvp.name"
                  type="text"
                  placeholder="Ձեր անունը"
                  class="w-full h-14 rounded-xl border-2 border-gray-200 bg-white text-gray-900 placeholder-gray-400 px-5 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-all duration-300 text-lg"
                />
              </div>

              <!-- Attending Selection -->
              <div>
                <div class="text-gray-800 font-semibold mb-4 text-lg">Ձեր պատասխանը</div>
                <div class="grid grid-cols-2 gap-4">
                  <label 
                    class="flex items-center justify-center gap-3 cursor-pointer select-none p-4 rounded-xl border-2 transition-all duration-300"
                    :class="rsvp.attending === true 
                      ? 'bg-gradient-to-r from-green-500 to-emerald-500 border-green-500 text-white' 
                      : 'bg-gray-50 border-gray-200 text-gray-700 hover:border-gray-300'"
                  >
                    <input 
                      type="radio" 
                      class="h-5 w-5" 
                      :value="true" 
                      v-model="rsvp.attending"
                      @change="rsvp.attending = true"
                    />
                    <span class="font-medium">✅ Կգանք</span>
                  </label>
                  <label 
                    class="flex items-center justify-center gap-3 cursor-pointer select-none p-4 rounded-xl border-2 transition-all duration-300"
                    :class="rsvp.attending === false 
                      ? 'bg-gradient-to-r from-gray-500 to-gray-600 border-gray-500 text-white' 
                      : 'bg-gray-50 border-gray-200 text-gray-700 hover:border-gray-300'"
                  >
                    <input 
                      type="radio" 
                      class="h-5 w-5" 
                      :value="false" 
                      v-model="rsvp.attending"
                      @change="rsvp.attending = false"
                    />
                    <span class="font-medium">❌ Չենք կարող գալ</span>
                  </label>
                </div>
              </div>

              <!-- Submit Button -->
              <div class="pt-4">
                <button 
                  @click="submitRsvp"
                  :disabled="!canSubmit"
                  class="w-full h-14 rounded-full bg-gradient-to-r from-rose-500 to-pink-500 text-white font-semibold hover:from-rose-600 hover:to-pink-600 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none text-lg"
                >
                  <span v-if="!isSubmitting">📤 Ուղարկել</span>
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
const initialDays = 3
const initialHours = 2
const initialMinutes = 10
const initialSecondsOnly = 20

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
  mounted(el) {
    el.classList.add('reveal')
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
  transform: translateY(30px); 
  transition: opacity 0.8s ease, transform 0.8s ease; 
}

.reveal-visible { 
  opacity: 1; 
  transform: none; 
}

.animate-fade-in {
  animation: fadeIn 1s ease-in-out;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Floating particles animation */
@keyframes float {
  0%, 100% {
    transform: translateY(0) translateX(0);
    opacity: 0;
  }
  10% {
    opacity: 1;
  }
  90% {
    opacity: 1;
  }
  100% {
    transform: translateY(-100vh) translateX(20px);
    opacity: 0;
  }
}

.w-1.h-1.bg-white\/30 {
  animation: float linear infinite;
}

/* Smooth scrolling */
html {
  scroll-behavior: smooth;
}
</style>
