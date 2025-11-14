<template>
  <div class="min-h-screen bg-gradient-to-br from-pink-50 via-white to-purple-50">
    <!-- Banner -->
    <div class="relative h-screen w-full overflow-hidden">
      <!-- Background Image -->
      <div 
        class="absolute inset-0 bg-center bg-cover"
        :style="{ backgroundImage: `url('${backgroundImage}')` }"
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
              <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white drop-shadow mb-4 font-shatrvan">
          {{ groomName }} <span class="text-rose-300">&</span> {{ brideName }}
              </h1>
              <div class="flex flex-wrap items-center justify-center gap-4 text-amber-300 font-semibold">
                <div class="inline-flex items-center gap-2">
                  <span class="h-px w-8 bg-amber-300/60 hidden sm:inline"></span>
            <span class="text-lg sm:text-2xl">{{ eventDate }}</span>
                  <span class="h-px w-8 bg-amber-300/60 hidden sm:inline"></span>
                </div>
                <div class="text-white/80 text-sm sm:text-base inline-flex items-center gap-2">
                  <span>⏰</span>
            <span>{{ eventTime }}</span>
                </div>
                <div class="text-white/80 text-sm sm:text-base inline-flex items-center gap-2">
                  <span>📍</span>
            <span>{{ receptionLocation }}</span>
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
      <h2 class="text-3xl font-semibold tracking-wider text-gray-900 mb-6 font-shatrvan" v-reveal>ՕՐՎԱ ԾՐԱԳԻՐԸ</h2>

      <div class="text-4xl mb-6">💍</div>

      <div class="text-3xl sm:text-4xl font-extrabold text-gray-800 mb-2" v-reveal="'left'">{{ ceremonyTime }}</div>
      <div class="text-lg font-bold text-gray-900 mb-1" v-reveal="'right'">Պսակադրություն</div>
      <div class="text-gray-600 mb-6" v-reveal>{{ ceremonyLocation }}</div>

      <div class="rounded-2xl overflow-hidden shadow-lg mb-6" v-reveal>
        <img 
          :key="ceremonyImage"
          :src="ceremonyImage" 
          :alt="ceremonyLocation" 
          class="w-full h-64 object-cover"
        />
                </div>

      <div class="text-gray-700 mb-6" v-reveal>Հասցե՝ {{ ceremonyAddress }}</div>

      <button 
        @click="openSurbSarkisInMaps" 
        class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-gray-900 text-white hover:bg-gray-800 transition-colors" v-reveal>
        Ի՞նչպես հասնել
                  </button>
                </div>
  </section>

  <!-- Reception Section -->
  <section class="px-4 py-12 bg-white overflow-hidden" v-reveal>
    <div class="max-w-xl mx-auto text-center">
      <div class="text-4xl mb-6" v-reveal>🥂</div>

      <div class="text-3xl sm:text-4xl font-extrabold text-gray-800 mb-2" v-reveal="'left'">{{ receptionTime }}</div>
      <div class="text-lg font-bold text-gray-900 mb-1" v-reveal="'right'">Հարսանյաց հանդիսություն</div>
      <div class="text-gray-600 mb-6" v-reveal>{{ receptionLocation }}</div>

      <div class="rounded-2xl overflow-hidden shadow-lg mb-6" v-reveal>
        <img 
          :key="receptionImage"
          :src="receptionImage" 
          alt="Reception hall" 
          class="w-full h-64 object-cover"
        />
            </div>

      <div class="text-gray-700 mb-6" v-reveal>Հասցե՝ {{ receptionAddress }}</div>

      <button 
        @click="openReceptionInMaps" 
        class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-gray-900 text-white hover:bg-gray-800 transition-colors" v-reveal>
        Ի՞նչպես հասնել
                  </button>
                </div>
  </section>

  <!-- RSVP Section -->
  <section class="px-4 py-12 bg-white overflow-hidden" v-reveal>
    <div class="max-w-xl mx-auto">
      <div class="text-center mb-8">
        <h3 class="text-2xl font-bold text-gray-900 leading-tight font-shatrvan" v-reveal>Խնդրում ենք հաստատել Ձեր ներկայությունը մինչեւ</h3>
        <div class="mt-2 text-2xl font-extrabold text-gray-800" v-reveal>{{ rsvpDeadline }}</div>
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
          :disabled="isSubmitting"
          class="w-full h-12 rounded-full bg-gray-900 text-white font-semibold hover:bg-gray-800 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
          <span v-if="isSubmitting">Ուղարկվում է...</span>
          <span v-else>Ուղարկել</span>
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
            <div class="text-white text-4xl sm:text-5xl font-semibold tracking-wide drop-shadow-xl text-center font-shatrvan">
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
  invitation_data: {
    type: Object,
    default: null
  },
  invitation_code: {
    type: String,
    default: null
  },
  invitation_updated_at: {
    type: Number,
    default: null
  }
})

// Get data from props with fallbacks
const data = computed(() => props.invitation_data || {})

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

// Helper to format date from YYYY-MM-DD to DD.MM.YYYY
const formatDate = (dateString) => {
  if (!dateString) return ''
  const date = new Date(dateString)
  const day = String(date.getDate()).padStart(2, '0')
  const month = String(date.getMonth() + 1).padStart(2, '0')
  const year = date.getFullYear()
  return `${day}.${month}.${year}`
}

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
  return `${url}${separator}v=${cacheVersion.value}&t=${Date.now()}`
}

// Get images with fallbacks and cache-busting
// These computed properties will automatically update when data.value changes
const backgroundImage = computed(() => {
  const url = data.value.background_image || 'https://vipseliz.ge/storage/app/public/compressed/1759266511_68dc46cf2fd08.jpeg'
  return addCacheBuster(url)
})

const ceremonyImage = computed(() => {
  const url = data.value.ceremony?.image || 'https://upload.wikimedia.org/wikipedia/commons/e/e2/Surb_Sargis_Church_Nor_Nork_03.JPG'
  return addCacheBuster(url)
})

const receptionImage = computed(() => {
  const url = data.value.reception?.image || 'https://images.unsplash.com/photo-1528605248644-14dd04022da1?q=80&w=1200&auto=format&fit=crop'
  return addCacheBuster(url)
})

const closingImage = computed(() => {
  const url = data.value.closing_image || 'https://vipseliz.ge/storage/app/public/compressed/1759266715_68dc479b92a2a.jpeg'
  return addCacheBuster(url)
})

// Get text data with fallbacks
const groomName = computed(() => data.value.groom_name || 'Հովհաննես')
const brideName = computed(() => data.value.bride_name || 'Դիանա')
const eventDate = computed(() => formatDate(data.value.event_date) || '20.05.2025')
const eventTime = computed(() => data.value.event_time || '17:00')
const receptionLocation = computed(() => data.value.reception?.location || 'Latar Hall')
const ceremonyTime = computed(() => data.value.ceremony?.time || '13:00')
const ceremonyLocation = computed(() => data.value.ceremony?.location || 'Սուրբ Սարգիս եկեղեցի')
const ceremonyAddress = computed(() => data.value.ceremony?.address || 'ք. Երևան, Խրիմյան Հայրիկ 21')
const receptionTime = computed(() => data.value.reception?.time || '17:00')
const receptionAddress = computed(() => data.value.reception?.address || 'ք. Երևան, Նալբանդյան 25/5')
const rsvpDeadline = computed(() => formatDate(data.value.rsvp_deadline) || '01.12.2025')

// Countdown calculation based on event date
const remainingSeconds = ref(0)
let timerId = null

const calculateRemainingSeconds = () => {
  if (!data.value.event_date) {
    // Fallback: 3 days from now
    const futureDate = new Date()
    futureDate.setDate(futureDate.getDate() + 3)
    const now = new Date()
    return Math.max(0, Math.floor((futureDate - now) / 1000))
  }
  
  const eventDate = new Date(data.value.event_date)
  // If event_time is provided, add it to the date
  if (data.value.event_time) {
    const [hours, minutes] = data.value.event_time.split(':').map(Number)
    eventDate.setHours(hours || 17, minutes || 0, 0, 0)
  } else {
    eventDate.setHours(17, 0, 0, 0)
  }
  
  const now = new Date()
  return Math.max(0, Math.floor((eventDate - now) / 1000))
}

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
  remainingSeconds.value = calculateRemainingSeconds()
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

// Open Google Maps with coordinates from database
const openSurbSarkisInMaps = () => {
  const coords = data.value.ceremony?.map_coords || '40.1806,44.5108'
  window.open(`https://maps.google.com/?q=${coords}`, '_blank')
}

const openReceptionInMaps = () => {
  const coords = data.value.reception?.map_coords || '40.1809,44.5200'
  window.open(`https://maps.google.com/?q=${coords}`, '_blank')
}

// RSVP logic
const rsvp = reactive({
  guestOf: '',
  name: '',
  attending: null
})

const isSubmitting = ref(false)

const submitRsvp = async () => {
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

  // If no invitation_code, just show alert (demo mode)
  if (!props.invitation_code) {
    console.log('RSVP:', JSON.parse(JSON.stringify(rsvp)))
    alert('Շնորհակալություն պատասխանի համար! (Demo mode - no invitation code)')
    rsvp.guestOf = ''
    rsvp.name = ''
    rsvp.attending = null
    return
  }

  isSubmitting.value = true

  try {
    const response = await axios.post('/api/rsvps', {
      invitation_code: props.invitation_code,
      guest_of: rsvp.guestOf,
      name: rsvp.name.trim(),
      attending: rsvp.attending,
      guest_count: 1,
    })

    if (response.data.success) {
      alert(response.data.message || 'Շնորհակալություն պատասխանի համար!')
      rsvp.guestOf = ''
      rsvp.name = ''
      rsvp.attending = null
    }
  } catch (error) {
    console.error('RSVP submission error:', error)
    if (error.response?.data?.errors) {
      const errors = Object.values(error.response.data.errors).flat()
      alert('Սխալ: ' + errors.join(', '))
    } else {
      alert('Սխալ պատասխան ուղարկելիս: ' + (error.response?.data?.message || error.message))
    }
  } finally {
    isSubmitting.value = false
  }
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
@font-face {
  font-family: 'Shatrvan';
  src: url('/Shatrvan.ttf') format('truetype');
  font-weight: normal;
  font-style: normal;
  font-display: swap;
}
.font-shatrvan { font-family: 'Shatrvan', ui-serif, Georgia, Cambria, 'Times New Roman', Times, serif; }
.reveal {
  opacity: 0;
  transform: translateY(16px);
  transition: opacity 700ms ease, transform 700ms ease;
}
.reveal--left { transform: translateX(-40px); }
.reveal--right { transform: translateX(40px); }
.reveal-visible { opacity: 1; transform: none; }
</style>
