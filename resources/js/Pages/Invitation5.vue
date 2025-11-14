<template>
  <div class="min-h-screen relative">
    <!-- Fixed Background Image -->
    <div 
      class="fixed inset-0 bg-center bg-cover bg-no-repeat"
      style="background-image: url('/goq/2.jpg')"
      aria-hidden="true"
    ></div>
    
    <!-- Dark overlay for readability -->
    <div class="fixed inset-0 bg-black/70"></div>
    
    <!-- Content Container -->
    <div class="relative z-10">
      <!-- Hero Section -->
      <section class="h-screen w-full overflow-hidden">

        <!-- Content -->
        <div class="h-full flex flex-col items-center justify-center text-center px-6 py-20">
          


          <!-- Title
          <div class="text-white/95 text-lg tracking-widest uppercase mb-20 font-light px-4">
            <div>ՀԱՐՍԱՆՅԱՑ</div>
            <div>ՀՐԱՎԻՐԱՏՈՄՍ</div>
          </div> -->

          <!-- Couple Names with Elegant Wreath -->
          <div class="relative mb-24 px-4">
            <!-- Decorative Wreath -->
            <div class="absolute inset-0 flex items-center justify-center">
              <svg class="w-80 h-80 text-amber-300/80" viewBox="0 0 320 320" fill="none">
                <!-- Elegant wreath design -->
                <path d="M160 20 Q200 40, 220 80 Q240 120, 240 160 Q240 200, 220 240 Q200 280, 160 300 Q120 280, 100 240 Q80 200, 80 160 Q80 120, 100 80 Q120 40, 160 20 Z" 
                      stroke="currentColor" stroke-width="2" fill="none"/>
                <!-- Leaf details -->
                <path d="M140 60 Q150 50, 160 60 Q170 50, 180 60" stroke="currentColor" stroke-width="1.5" fill="none"/>
                <path d="M140 260 Q150 270, 160 260 Q170 270, 180 260" stroke="currentColor" stroke-width="1.5" fill="none"/>
                <path d="M60 140 Q50 150, 60 160 Q50 170, 60 180" stroke="currentColor" stroke-width="1.5" fill="none"/>
                <path d="M260 140 Q270 150, 260 160 Q270 170, 260 180" stroke="currentColor" stroke-width="1.5" fill="none"/>
                <!-- Small decorative circles -->
                <circle cx="160" cy="40" r="2" fill="currentColor"/>
                <circle cx="160" cy="280" r="2" fill="currentColor"/>
                <circle cx="40" cy="160" r="2" fill="currentColor"/>
                <circle cx="280" cy="160" r="2" fill="currentColor"/>
              </svg>
            </div>
            
            <!-- Names -->
            <div class="relative z-10 text-5xl sm:text-6xl font-serif text-amber-200 drop-shadow-2xl">
              <div class="mb-2">Григор</div>
              <div class="text-4xl">&</div>
              <div class="mt-2">Эрна</div>
            </div>
          </div>

          <!-- Countdown Timer -->
          <div class="mb-16 px-4">
            <div class="text-white/90 text-lg mb-8 font-light">До свадьбы осталось</div>
            <div class="flex items-stretch justify-center gap-6 text-white">
              <div class="flex flex-col items-center">
                <div class="text-5xl sm:text-6xl font-extrabold leading-none drop-shadow-2xl">{{ days }}</div>
                <div class="text-sm opacity-90 mt-2 font-light">дней</div>
              </div>
              <div class="w-px bg-white/50"></div>
              <div class="flex flex-col items-center">
                <div class="text-5xl sm:text-6xl font-extrabold leading-none drop-shadow-2xl">{{ hoursPadded }}</div>
                <div class="text-sm opacity-90 mt-2 font-light">часов</div>
              </div>
              <div class="w-px bg-white/50"></div>
              <div class="flex flex-col items-center">
                <div class="text-5xl sm:text-6xl font-extrabold leading-none drop-shadow-2xl">{{ minutesPadded }}</div>
                <div class="text-sm opacity-90 mt-2 font-light">минут</div>
              </div>
              <div class="w-px bg-white/50"></div>
              <div class="flex flex-col items-center">
                <div class="text-5xl sm:text-6xl font-extrabold leading-none drop-shadow-2xl">{{ secondsPadded }}</div>
                <div class="text-sm opacity-90 mt-2 font-light">секунд</div>
              </div>
            </div>
          </div>

          <!-- Down Arrow -->
          <div class="mt-4">
            <button @click="scrollToDetails" class="text-white/70 hover:text-white hover:scale-110 transition-all duration-300 p-2">
              <svg class="w-10 h-10 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
              </svg>
            </button>
          </div>
        </div>
      </section>

      <!-- Church Section -->
      <section ref="detailsRef" class="px-6 py-24">
        <div class="max-w-3xl mx-auto text-center">
          <div class="bg-gradient-to-br from-white/15 to-white/5 backdrop-blur-xl rounded-3xl p-16 px-3 shadow-2xl">
            <div class="text-6xl mb-8 drop-shadow-lg">
              <img src="/detalner/mataniner/3.png" class="w-[150px] mx-auto" alt="">
            </div>

            <div class="text-amber-300 tracking-widest mb-8 font-light text-2xl">ЦЕРКОВЬ</div>
            <div class="text-4xl font-extrabold text-white mb-10 drop-shadow-2xl">13:00</div>
            <div class="text-4xl font-bold text-white mb-6">Святая Богородица</div>
            <div class="text-white/80 mb-12 text-2xl">Адрес: с. Картикам</div>

            <div class="rounded-3xl overflow-hidden shadow-2xl mb-12">
              <img 
                src="/goq/3.jpg" 
                alt="Церковь Святой Богородицы" 
                class="w-full h-[300px] object-cover"
              />
            </div>
            <button 
              @click="openMaps" 
              class="inline-flex items-center justify-center px-12 py-6 rounded-full bg-transparent border-2 border-yellow-400 text-white hover:scale-105 transition-all duration-300 text-xl font-semibold shadow-xl"
            >
              Как добраться
            </button>
        </div>
      </div>
    </section>

      <!-- Restaurant Section -->
      <section class="px-6 py-24">
        <div class="max-w-3xl mx-auto text-center">
          <div class="bg-gradient-to-br from-white/15 to-white/5 backdrop-blur-xl rounded-3xl p-16 px-4 shadow-2xl">
            <div class="text-6xl mb-8 drop-shadow-lg">
              <img src="/detalner/bajakner/3.png" class="w-[120px] mx-auto" alt="">
            </div>

            <div class="text-4xl font-extrabold text-white mb-8 drop-shadow-2xl">17:00</div>
            <div class="text-3xl font-bold text-white mb-6">Свадебное торжество</div>
            <div class="text-2xl font-bold text-white mb-6">Банкетный зал Kolizey</div>

            <div class="rounded-3xl overflow-hidden shadow-2xl mb-12">
              <img 
                src="/goq/4.jpg" 
                alt="Restaurant reception hall" 
                class="w-full h-[250px] object-cover"
              />
            </div>

            <div class="text-white/80 mb-12 text-2xl">Адрес: г. Ахалкалаки</div>

            <button
              @click="openRestaurantMaps"
              class="inline-flex items-center justify-center px-8 py-6 rounded-full bg-transparent border-2 border-amber-400 text-white hover:scale-105 transition-all duration-300 text-xl font-semibold shadow-xl"
            >
              Как добраться
            </button>
          </div>
        </div>
      </section>

      <!-- RSVP Section -->
      <section class="px-6 py-24">
        <div class="max-w-2xl mx-auto">
          <div class="bg-gradient-to-br from-white/20 to-white/10 backdrop-blur-xl rounded-3xl p-12 shadow-2xl border border-white/20">
            
            <div class="text-center mb-6">
              <h3 class="text-3xl font-bold text-white leading-tight mb-4">Пожалуйста, подтвердите ваше присутствие</h3>
              <div class="text-white/90 text-lg">Ждем вашего ответа до 25 июля</div>
            </div>

            <!-- Guest Affiliation -->
            <div class="mb-8">
              <div class="space-y-4">
                <label class="flex items-center gap-4 cursor-pointer select-none">
                  <input type="radio" class="h-5 w-5 border-2 border-amber-400 rounded-full bg-transparent" value="bride" v-model="rsvp.guestOf" />
                  <span class="text-white text-lg">Сторона невесты</span>
                </label>
                <label class="flex items-center gap-4 cursor-pointer select-none">
                  <input type="radio" class="h-5 w-5 border-2 border-amber-400 rounded-full bg-transparent" value="groom" v-model="rsvp.guestOf" />
                  <span class="text-white text-lg">Сторона жениха</span>
                </label>
              </div>
            </div>

            <!-- Name Input -->
            <div class="mb-8">
              <div class="text-white text-lg mb-3">Имя Фамилия</div>
              <div class="border-b-2 border-amber-400 pb-2">
                <input 
                  v-model="rsvp.name"
                  type="text"
                  placeholder=""
                  class="w-full bg-transparent text-white placeholder-white/60 text-lg focus:outline-none border-none"
                  style="border:none;"
                />
              </div>
            </div>

            <!-- Attendance Confirmation -->
            <div class="mb-8">
              <div class="space-y-4">
                <label class="flex items-center gap-4 cursor-pointer select-none">
                  <input type="radio" class="h-5 w-5 border-2 border-amber-400 rounded-full bg-transparent" :value="true" v-model="rsvp.attending" />
                  <span class="text-white text-lg">Мы придем</span>
                </label>
                <label class="flex items-center gap-4 cursor-pointer select-none">
                  <input type="radio" class="h-5 w-5 border-2 border-amber-400 rounded-full bg-transparent" :value="false" v-model="rsvp.attending" />
                  <span class="text-white text-lg">Не сможем прийти :(</span>
                </label>
              </div>
            </div>

            <!-- Number of Guests -->
            <div class="mb-10">
              <div class="text-white text-lg mb-3">Количество гостей</div>
              <div class="border-b-2 border-amber-400 pb-2">
                <input 
                  v-model="rsvp.guestCount"
                  type="text"
                  placeholder=""
                  class="w-full bg-transparent text-white placeholder-white/60 text-lg focus:outline-none border-none"
                  style="border:none;"
                />
              </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-center mb-8">
              <button 
                @click="submitRsvp"
                :disabled="isSubmitting"
                class="bg-transparent border-2 border-amber-400 text-white px-12 py-4 rounded-full text-lg font-medium hover:bg-amber-400 hover:text-gray-900 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed">
                <span v-if="isSubmitting">Отправляется...</span>
                <span v-else>Отправить</span>
              </button>
            </div>

            <!-- Decorative Hearts -->
            <div class="flex justify-center">
              <svg class="w-16 h-8 text-amber-300" viewBox="0 0 64 32" fill="none">
                <path d="M16 8 C16 4, 20 2, 24 8 C28 2, 32 4, 32 8 C32 12, 24 20, 24 20 C24 20, 16 12, 16 8 Z" fill="currentColor"/>
                <path d="M40 8 C40 4, 44 2, 48 8 C52 2, 56 4, 56 8 C56 12, 48 20, 48 20 C48 20, 40 12, 40 8 Z" fill="currentColor"/>
                <path d="M28 12 C30 10, 34 10, 36 12 C38 10, 42 10, 44 12 C44 14, 36 20, 36 20 C36 20, 28 14, 28 12 Z" fill="currentColor"/>
              </svg>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import axios from 'axios'

const props = defineProps({
  code: String,
  template: Object,
  invitation_code: String,
})

// Get invitation_code from URL if not provided in props
const getInvitationCode = () => {
  if (props.invitation_code) {
    return props.invitation_code
  }
  
  // Extract from URL: /invite/5 -> 5
  const pathname = window.location.pathname
  const match = pathname.match(/\/invite\/([^\/]+)/)
  if (match && match[1]) {
    return match[1]
  }
  
  return null
}

const invitationCode = computed(() => getInvitationCode())

// Countdown timer logic - counting down to December 10th
const calculateRemainingSeconds = () => {
  const now = new Date()
  const currentYear = now.getFullYear()
  
  // Create target date: December 10th
  let targetDate = new Date(currentYear, 11, 10) // Month is 0-indexed, so 11 = December
  
  // If December 10th has already passed this year, use next year
  if (now > targetDate) {
    targetDate = new Date(currentYear + 1, 11, 10)
  }
  
  const diff = targetDate.getTime() - now.getTime()
  return Math.max(0, Math.floor(diff / 1000))
}

const remainingSeconds = ref(calculateRemainingSeconds())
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
  // Update remaining seconds on mount
  remainingSeconds.value = calculateRemainingSeconds()
  
  timerId = setInterval(() => {
    const newRemaining = calculateRemainingSeconds()
    if (newRemaining > 0) {
      remainingSeconds.value = newRemaining
    } else {
      remainingSeconds.value = 0
      clearInterval(timerId)
      timerId = null
    }
  }, 1000)
})

onUnmounted(() => {
  if (timerId) clearInterval(timerId)
})

const detailsRef = ref(null)
const scrollToDetails = () => {
  if (detailsRef.value) {
    detailsRef.value.scrollIntoView({ behavior: 'smooth', block: 'start' })
  }
}

const openMaps = () => {
  window.open('https://maps.google.com/?q=40.1806,44.5108', '_blank')
}

const openRestaurantMaps = () => {
  window.open('https://maps.google.com/?q=40.1809,44.5200', '_blank')
}

// RSVP logic
const rsvp = ref({
  guestOf: '',
  name: '',
  attending: null,
  guestCount: ''
})

const isSubmitting = ref(false)

const submitRsvp = async () => {
  if (!rsvp.value.guestOf) {
    alert('Пожалуйста, выберите, со стороны невесты или жениха')
    return
  }
  if (!rsvp.value.name.trim()) {
    alert('Пожалуйста, напишите ваше имя')
    return
  }
  if (rsvp.value.attending === null) {
    alert('Пожалуйста, укажите, придете ли вы или нет')
    return
  }

  if (!invitationCode.value) {
    alert('Ошибка: Отсутствует код приглашения. Пожалуйста, используйте правильную ссылку приглашения.')
    return
  }

  isSubmitting.value = true

  try {
    const response = await axios.post('/api/rsvps', {
      invitation_code: invitationCode.value,
      guest_of: rsvp.value.guestOf,
      name: rsvp.value.name.trim(),
      attending: rsvp.value.attending,
      guest_count: rsvp.value.guestCount ? parseInt(rsvp.value.guestCount) : 1,
    })

    if (response.data.success) {
      alert(response.data.message || 'Спасибо за ответ!')
      rsvp.value = { guestOf: '', name: '', attending: null, guestCount: '' }
    }
  } catch (error) {
    console.error('RSVP submission error:', error)
    if (error.response?.data?.errors) {
      const errors = Object.values(error.response.data.errors).flat()
      alert('Ошибка: ' + errors.join(', '))
    } else {
      alert('Ошибка при отправке ответа: ' + (error.response?.data?.message || error.message))
    }
  } finally {
    isSubmitting.value = false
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
.font-shatrvan { font-family: 'Shatrvan', ui-serif, Georgia, Cambria, 'Times New Roman', Times, serif; }
</style>
