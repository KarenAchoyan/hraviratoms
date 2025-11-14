<template>
  <div class="min-h-screen bg-gradient-to-br from-pink-50 via-white to-purple-50">
    <!-- Banner -->
    <div class="relative h-screen w-full overflow-hidden">
      <!-- Background Image -->
      <div 
        class="absolute inset-0 bg-center bg-cover"
        :style="`background-image: url('${backgroundImage}')`"
            ></div>
      
            <!-- Overlay -->
            <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-black/40 to-black/90"></div>

            <!-- Content -->
      <div class="relative z-10 h-full pb-[150px] flex flex-col items-center justify-end text-center px-4">
              <div class="flex items-center gap-2 text-white/90 text-xs sm:text-sm tracking-widest uppercase mb-3">
                <span>Հրավեր</span>
                <span class="opacity-60">•</span>
                <span>Սեր</span>
                <span class="opacity-60">•</span>
                <span>Միջոցառում</span>
              </div>
              <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white drop-shadow mb-4">
          {{ (props.invitation_data?.groom_name || 'Փեսայի Անուն') }} <span class="text-rose-300">&</span> {{ (props.invitation_data?.bride_name || 'Հարսի Անուն') }}
              </h1>
              <div class="flex flex-wrap items-center justify-center gap-4 text-amber-300 font-semibold">
                <div class="inline-flex items-center gap-2">
                  <span class="h-px w-8 bg-amber-300/60 hidden sm:inline"></span>
            <span class="text-lg sm:text-2xl">{{ formatEventDate(props.invitation_data?.event_date) }}</span>
                  <span class="h-px w-8 bg-amber-300/60 hidden sm:inline"></span>
                </div>
                <div class="text-white/80 text-sm sm:text-base inline-flex items-center gap-2">
                  <span>⏰</span>
            <span>{{ props.invitation_data?.event_time || '17:00' }}</span>
                </div>
                <div class="text-white/80 text-sm sm:text-base inline-flex items-center gap-2">
                  <span>📍</span>
            <span>{{ props.invitation_data?.reception?.location || 'Latar Hall' }}</span>
                </div>
              </div>

        <!-- Countdown -->
              <div class="mt-8">
          <div class="flex items-stretch justify-center gap-4 text-white/90">
            <div class="flex flex-col items-center">
              <div class="text-4xl sm:text-5xl font-extrabold leading-none">{{ days }}</div>
              <div class="text-xs sm:text-sm opacity-80 mt-1">օր</div>
            </div>
            <div class="w-px bg-white/40"></div>
            <div class="flex flex-col items-center">
              <div class="text-4xl sm:text-5xl font-extrabold leading-none">{{ hoursPadded }}</div>
              <div class="text-xs sm:text-sm opacity-80 mt-1">ժամ</div>
            </div>
            <div class="w-px bg-white/40"></div>
            <div class="flex flex-col items-center">
              <div class="text-4xl sm:text-5xl font-extrabold leading-none">{{ minutesPadded }}</div>
              <div class="text-xs sm:text-sm opacity-80 mt-1">րոպե</div>
            </div>
            <div class="w-px bg-white/40"></div>
            <div class="flex flex-col items-center">
              <div class="text-4xl sm:text-5xl font-extrabold leading-none">{{ secondsPadded }}</div>
              <div class="text-xs sm:text-sm opacity-80 mt-1">վարկյան</div>
            </div>
                  </div>
                </div>
                </div>
                  </div>
                </div>

  <!-- Day Program Section -->
  <section class="px-4 py-12 bg-white overflow-hidden" v-reveal>
    <div class="max-w-xl mx-auto text-center">
      <h2 class="text-3xl font-semibold tracking-wider text-gray-900 mb-6" v-reveal>ՕՐՎԱ ԾՐԱԳԻՐԸ</h2>

      <div class="text-4xl mb-6">
        <img :src="'/detalner/mataniner/1.png'" class="w-[150px] mx-auto" alt="">
      </div>

      <div class="text-3xl sm:text-4xl font-extrabold text-gray-800 mb-2" v-reveal="'left'">{{ props.invitation_data?.ceremony?.time || '13:00' }}</div>
      <div class="text-lg font-bold text-gray-900 mb-1" v-reveal="'right'">Պսակադրություն</div>
      <div class="text-gray-600 mb-6" v-reveal>{{ props.invitation_data?.ceremony?.location || 'Սուրբ Սարգիս եկեղեցի' }}</div>

      <div v-if="ceremonyImage" class="rounded-2xl overflow-hidden mb-6" v-reveal>
        <img 
          :key="ceremonyImage"
          :src="ceremonyImage" 
          :alt="props.invitation_data?.ceremony?.location || 'Պսակադրություն'" 
          class="w-[50%] mx-auto object-cover"
        />
      </div>
      <div v-else class="rounded-2xl overflow-hidden mb-6" v-reveal>
        <img 
          src="/detalner/ekexeciner/1.png" 
          alt="Պսակադրություն" 
          class="w-[50%] mx-auto object-cover"
        />
      </div>

      <div class="text-gray-700 mb-6" v-reveal>Հասցե՝ {{ props.invitation_data?.ceremony?.address || 'ք. Երևան, Խրիմյան Հայրիկ 21' }}</div>

      <button 
        @click="() => openMaps(props.invitation_data?.ceremony?.map_coords || '40.1806,44.5108')" 
        class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-gray-900 text-white hover:bg-gray-800 transition-colors" v-reveal>
        Ի՞նչպես հասնել
                  </button>
                </div>
  </section>

  <!-- Reception Section -->
  <section class="px-4 py-12 bg-white overflow-hidden" v-reveal>
    <div class="max-w-xl mx-auto text-center">
      <div class="text-4xl mb-6" v-reveal>
        <img :src="'/detalner/bajakner/1.png'" class="w-[60px] mx-auto" alt="">
      </div>

      <div class="text-3xl sm:text-4xl font-extrabold text-gray-800 mb-2" v-reveal="'left'">{{ props.invitation_data?.reception?.time || '17:00' }}</div>
      <div class="text-lg font-bold text-gray-900 mb-1" v-reveal="'right'">Հարսանյաց հանդիսություն</div>
      <div class="text-gray-600 mb-6" v-reveal>{{ props.invitation_data?.reception?.location || 'Էլեգանտ հանդիսասրահ' }}</div>

      <div v-if="receptionImage" class="rounded-2xl overflow-hidden mb-6" v-reveal>
        <img 
          :key="receptionImage"
          :src="receptionImage" 
          :alt="props.invitation_data?.reception?.location || 'Հարսանյաց հանդիսություն'" 
          class="w-[70%] mx-auto object-cover"
        />
      </div>
      <div v-else class="rounded-2xl overflow-hidden mb-6" v-reveal>
        <img 
          src="/detalner/restoran/1.png" 
          alt="Հարսանյաց հանդիսություն" 
          class="w-[70%] mx-auto object-cover"
        />
      </div>

      <div class="text-gray-700 mb-6" v-reveal>Հասցե՝ {{ props.invitation_data?.reception?.address || 'ք. Երևան, Նալբանդյան 25/5' }}</div>

      <button 
        @click="() => openRestaurantMaps(props.invitation_data?.reception?.map_coords || '40.1809,44.5200')" 
        class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-gray-900 text-white hover:bg-gray-800 transition-colors" v-reveal>
        Ի՞նչպես հասնել
                  </button>
                </div>
  </section>

  <!-- RSVP Section -->
  <section class="px-4 py-12 bg-white overflow-hidden" v-reveal>
    <div class="max-w-xl mx-auto">
      <div class="text-center mb-8">
        <h3 class="text-2xl font-bold text-gray-900 leading-tight" v-reveal>Խնդրում ենք հաստատել Ձեր ներկայությունը մինչեւ</h3>
        <div class="mt-2 text-2xl font-extrabold text-gray-800" v-reveal>{{ formatEventDate(props.invitation_data?.rsvp_deadline) || '01.12.2025' }}</div>
                </div>

      <!-- Guest of -->
      <div class="mb-6" v-reveal>
        <div class="text-gray-800 font-medium mb-3">Ու՞մ կողմից</div>
        <div class="space-y-3">
          <label class="flex items-center gap-3 cursor-pointer select-none">
            <input type="radio" class="h-4 w-4" value="groom" v-model="rsvp.guestOf" />
            <span class="text-gray-700">Փեսայի կողմից</span>
          </label>
          <label class="flex items-center gap-3 cursor-pointer select-none">
            <input type="radio" class="h-4 w-4" value="bride" v-model="rsvp.guestOf" />
            <span class="text-gray-700">Հարսի կողմից</span>
          </label>
        </div>
      </div>

      <!-- Name -->
      <div class="mb-8" v-reveal>
        <div class="text-gray-400 font-semibold mb-2">Անուն Ազգանուն</div>
        <input 
          v-model="rsvp.name"
          type="text"
          placeholder="Ձեր անունը"
          class="w-full h-12 rounded-xl border border-gray-300 px-4 focus:outline-none focus:ring-2 focus:ring-gray-900"
        />
      </div>

      <!-- Attending -->
      <div class="mb-8" v-reveal>
        <div class="text-gray-400 font-semibold mb-3">Ձեր պատասխանը</div>
        <div class="space-y-3">
          <label class="flex items-center gap-3 cursor-pointer select-none">
            <input type="radio" class="h-4 w-4" :value="true" v-model="rsvp.attending" />
            <span class="text-gray-700">Կգանք</span>
          </label>
          <label class="flex items-center gap-3 cursor-pointer select-none">
            <input type="radio" class="h-4 w-4" :value="false" v-model="rsvp.attending" />
            <span class="text-gray-700">Չենք կարող գալ</span>
          </label>
      </div>
    </div>

      <div class="pt-2" v-reveal>
        <button 
          @click="submitRsvp"
          class="w-full h-12 rounded-full bg-gray-900 text-white font-semibold hover:bg-gray-800 transition-colors">
          Ուղարկել
              </button>
      </div>
    </div>
  </section>

  <!-- Closing Image Section -->
  <section class="px-4 py-12 bg-white overflow-hidden mb-[50px]" v-reveal>
    <div class="max-w-5xl mx-auto">
      <div class="relative rounded-2xl overflow-hidden shadow-xl">
        <img 
          :key="closingImage"
          :src="closingImage"
          alt="Wedding"
          class="w-full h-[520px] object-cover"
        />
        <div class="absolute inset-0 bg-black/20"></div>
        <div class="absolute inset-0 flex items-center justify-center">
          <div class="text-white text-4xl sm:text-5xl font-semibold tracking-wide drop-shadow-xl text-center">
            Սիրով<br/>կպասենք ձեզ
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, reactive, computed, onMounted, onUnmounted, watch } from 'vue'
import axios from 'axios'
import { router } from '@inertiajs/vue3'

const props = defineProps({
  code: String,
  template: Object,
  invitation_code: String,
  invitation_data: Object,
  invitation_updated_at: {
    type: Number,
    default: null
  }
})

// Create a unique cache version based on invitation data and updated_at timestamp
// This ensures images refresh when ANY data changes
const cacheVersion = computed(() => {
  // Use updated_at timestamp if available
  if (props.invitation_updated_at) {
    return props.invitation_updated_at
  }
  
  // Fallback: create hash from invitation data
  const dataStr = JSON.stringify(props.invitation_data || {})
  let hash = 0
  for (let i = 0; i < dataStr.length; i++) {
    const char = dataStr.charCodeAt(i)
    hash = ((hash << 5) - hash) + char
    hash = hash & hash
  }
  return Math.abs(hash)
})

// Helper function to add cache-busting to image URLs
// Uses cacheVersion which changes when invitation data is updated
const addCacheBuster = (url) => {
  if (!url) return url
  
  // Skip cache-busting for external URLs that aren't our storage
  if (url.startsWith('http://') || url.startsWith('https://')) {
    // For external URLs, only add cache-buster if it's our storage URL
    if (!url.includes('/storage/')) {
      return url
    }
  }
  
  // Use cacheVersion which updates when invitation data changes
  // This ensures images refresh when data is updated, even if URL stays the same
  const separator = url.includes('?') ? '&' : '?'
  // Use cacheVersion to force refresh when invitation is updated
  return `${url}${separator}v=${cacheVersion.value}`
}

// Computed properties for images with cache-busting
// These computed properties will automatically update when props.invitation_data changes
const backgroundImage = computed(() => {
  const url = props.invitation_data?.background_image || '/images/1.webp'
  return addCacheBuster(url)
})

const ceremonyImage = computed(() => {
  return props.invitation_data?.ceremony?.image ? addCacheBuster(props.invitation_data.ceremony.image) : null
})

const receptionImage = computed(() => {
  return props.invitation_data?.reception?.image ? addCacheBuster(props.invitation_data.reception.image) : null
})

const closingImage = computed(() => {
  const url = props.invitation_data?.closing_image || 'https://vipseliz.ge/storage/app/public/compressed/1759266715_68dc479b92a2a.jpeg'
  return addCacheBuster(url)
})

// Calculate countdown from event date
const calculateCountdown = () => {
  if (props.invitation_data?.event_date) {
    const eventDate = new Date(props.invitation_data.event_date)
    const now = new Date()
    const diff = eventDate - now
    
    if (diff > 0) {
      return Math.floor(diff / 1000)
    }
  }
  
  // Default countdown (3 days, 2 hours, 10 minutes, 20 seconds)
  return 3 * 24 * 60 * 60 + 2 * 60 * 60 + 10 * 60 + 20
}

const remainingSeconds = ref(calculateCountdown())
let timerId = null

const days = computed(() => Math.floor(remainingSeconds.value / (24 * 60 * 60)))
const hours = computed(() => Math.floor((remainingSeconds.value % (24 * 60 * 60)) / (60 * 60)))
const minutes = computed(() => Math.floor((remainingSeconds.value % (60 * 60)) / 60))
const seconds = computed(() => remainingSeconds.value % 60)

const pad2 = (n) => String(n).padStart(2, '0')
const hoursPadded = computed(() => pad2(hours.value))
const minutesPadded = computed(() => pad2(minutes.value))
const secondsPadded = computed(() => pad2(seconds.value))

// Auto-refresh mechanism to check for data updates
let refreshInterval = null
const lastUpdatedAt = ref(props.invitation_updated_at)

// Watch for changes in invitation_updated_at
watch(() => props.invitation_updated_at, (newValue) => {
  if (newValue && newValue !== lastUpdatedAt.value) {
    // Data has been updated, reload the page to get fresh data
    lastUpdatedAt.value = newValue
    router.reload({
      only: ['invitation_data', 'invitation_updated_at'],
      preserveScroll: true,
      preserveState: false,
    })
  }
})

onMounted(() => {
  timerId = setInterval(() => {
    if (remainingSeconds.value > 0) {
      remainingSeconds.value -= 1
    } else {
      clearInterval(timerId)
      timerId = null
    }
  }, 1000)
  
  // Check for data updates every 5 seconds (only if invitation_code exists)
  if (props.invitation_code) {
    refreshInterval = setInterval(() => {
      // Check if data has been updated on server
      axios.get(`/api/invitation-check/${props.invitation_code}`)
        .then(response => {
          if (response.data.updated_at && response.data.updated_at !== lastUpdatedAt.value) {
            // Data has been updated, reload
            lastUpdatedAt.value = response.data.updated_at
            router.reload({
              only: ['invitation_data', 'invitation_updated_at'],
              preserveScroll: true,
              preserveState: false,
            })
          }
        })
        .catch(() => {
          // Silently fail - don't spam errors
        })
    }, 5000) // Check every 5 seconds
  }
})

onUnmounted(() => {
  if (timerId) clearInterval(timerId)
  if (refreshInterval) clearInterval(refreshInterval)
})

// Open Google Maps
const openMaps = (coords = '40.1806,44.5108') => {
  window.open(`https://maps.google.com/?q=${coords}`, '_blank')
}

// Open Google Maps for restaurant
const openRestaurantMaps = (coords = '40.1809,44.5200') => {
  window.open(`https://maps.google.com/?q=${coords}`, '_blank')
}

const formatEventDate = (dateString) => {
  if (!dateString) return ''
  const date = new Date(dateString)
  const day = String(date.getDate()).padStart(2, '0')
  const month = String(date.getMonth() + 1).padStart(2, '0')
  const year = date.getFullYear()
  return `${day}.${month}.${year}`
}

// RSVP logic (simple client-side demo)
const rsvp = reactive({
  guestOf: '',
  name: '',
  attending: null
})

const submitRsvp = () => {
  if (!rsvp.guestOf) {
    alert('Խնդրում ենք ընտրել՝ հարսի թե փեսայի կողմից եք')
    return
  }
  if (!rsvp.name.trim()) {
    alert('Խնդրում ենք գրել Ձեր անունը')
    return
  }
  if (rsvp.attending === null) {
    alert('Խնդրում ենք նշել՝ կգա՞ք, թե ոչ')
    return
  }

  // Demo submit
  console.log('RSVP:', JSON.parse(JSON.stringify(rsvp)))
  alert('Շնորհակալություն պատասխանի համար!')
    
    // Reset form
  rsvp.guestOf = ''
  rsvp.name = ''
  rsvp.attending = null
}

// Scroll reveal directive: fade, left, right; fades out when leaving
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
    if (variant === 'left') el.classList.add('reveal--left')
    else if (variant === 'right') el.classList.add('reveal--right')
    else el.classList.add('reveal--fade')
    ensureRevealObserver().observe(el)
  },
  unmounted(el) {
    if (revealObserver) revealObserver.unobserve(el)
  }
}
</script>

<style>
.reveal {
  opacity: 0;
  transform: translateY(16px);
  transition: opacity 700ms ease, transform 700ms ease;
}
.reveal--left { transform: translateX(-40px); }
.reveal--right { transform: translateX(40px); }
.reveal--fade {}
.reveal-visible { opacity: 1; transform: none; }
</style>


