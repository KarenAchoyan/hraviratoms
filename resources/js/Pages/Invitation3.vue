<template>
  <div class="min-h-screen bg-white">
    <!-- Elegant Header Section -->
    <section class="px-4 py-20 bg-gradient-to-br from-rose-50 via-white to-amber-50">
      <div class="max-w-4xl mx-auto text-center">
        <!-- Top Name -->
        <div class="text-6xl sm:text-7xl font-bold text-gray-800 mb-12 font-shatrvan tracking-wide" v-reveal>
          ԷՐԻԿ
        </div>
        
        <!-- Two Long Photos -->
        <div class="relative mb-12" v-reveal>
          <div class="flex items-center justify-center gap-4">
            <!-- Left Image - Couple's hands -->
            <div class="relative transform rotate-1 hover:rotate-0 transition-transform duration-300">
              <div class="rounded-3xl overflow-hidden shadow-2xl w-80 h-64 border-4 border-white">
                <img 
                  :src="props.invitation_data?.background_image || 'https://vipseliz.ge/storage/app/public/compressed/1759266034_68dc44f2bffe4.jpeg'" 
                  alt="Couple's hands" 
                  class="w-full h-full object-cover object-top"
                />
              </div>
            </div>
            
            <!-- Right Image - Wedding bouquet -->
            <div class="relative transform -rotate-1 hover:rotate-0 transition-transform duration-300">
              <div class="rounded-3xl overflow-hidden shadow-2xl w-80 h-64 border-4 border-white">
                <img 
                  :src="props.invitation_data?.closing_image || 'https://vipseliz.ge/storage/app/public/compressed/1759266047_68dc44ffe70fd.jpeg'" 
                  alt="Wedding bouquet" 
                  class="w-full h-full object-cover"
                />
              </div>
            </div>
          </div>
        </div>
        
        <!-- Bottom Name -->
        <div class="text-6xl sm:text-7xl font-bold text-gray-800 mb-8 font-shatrvan tracking-wide" v-reveal>
          ԼԻԱՆԱ
        </div>
        
        <!-- Elegant Separator -->
        <div class="flex items-center justify-center mb-10" v-reveal>
          <div class="w-20 h-px bg-gradient-to-r from-transparent via-rose-300 to-transparent"></div>
          <div class="mx-4 text-2xl text-rose-400">❦</div>
          <div class="w-20 h-px bg-gradient-to-r from-transparent via-rose-300 to-transparent"></div>
        </div>
        
        <!-- Invitation Text -->
        <div class="max-w-2xl mx-auto" v-reveal>
          <div class="text-xl text-gray-700 leading-relaxed space-y-3 font-light">
            <div class="text-2xl text-rose-600 font-medium">Հարգելի բարեկամներ և հարազատներ,</div>
            <div class="text-lg text-gray-600">Մենք ուզում ենք կիսվել ձեզ հետ</div>
            <div class="text-lg text-gray-600">մեր կյանքի լուսավոր և</div>
            <div class="text-lg text-gray-600">հիշարժան օրը</div>
          </div>
        </div>
      </div>
    </section>

    <!-- Day Program Section -->
    <section class="px-4 py-12 bg-white overflow-hidden" v-reveal>
      <div class="max-w-xl mx-auto text-center">
        <h2 class="text-3xl font-semibold tracking-wider text-gray-900 mb-6 font-shatrvan" v-reveal>ՕՐՎԱ ԾՐԱԳԻՐԸ</h2>

        <div class="text-4xl mb-6">
          <img :src="'/detalner/mataniner/3.png'" class="w-[150px] mx-auto" alt="">
        </div>

        <div class="text-3xl sm:text-4xl font-extrabold text-gray-800 mb-2" v-reveal="'left'">13:00</div>
        <div class="text-lg font-bold text-gray-900 mb-1" v-reveal="'right'">Պսակադրություն</div>
        <div class="text-gray-600 mb-6" v-reveal>Սուրբ Սարգիս եկեղեցի</div>

        <div class="rounded-2xl overflow-hidden shadow-lg mb-6" v-reveal>
          <img 
            src="https://upload.wikimedia.org/wikipedia/commons/e/e2/Surb_Sargis_Church_Nor_Nork_03.JPG" 
            alt="Սուրբ Սարգիս եկեղեցի" 
            class="w-full h-64 object-cover"
          />
        </div>

        <div class="text-gray-700 mb-6" v-reveal>Հասցե՝ ք. Երևան, Խրիմյան Հայրիկ 21</div>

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
        <div class="text-4xl mb-6" v-reveal>
          <img :src="'/detalner/bajakner/3.png'" class="w-[120px] mx-auto" alt="">
        </div>  

        <div class="text-3xl sm:text-4xl font-extrabold text-gray-800 mb-2" v-reveal="'left'">17:00</div>
        <div class="text-lg font-bold text-gray-900 mb-1" v-reveal="'right'">Հարսանյաց հանդիսություն</div>
        <div class="text-gray-600 mb-6" v-reveal>Էլեգանտ հանդիսասրահ</div>

        <div class="rounded-2xl overflow-hidden shadow-lg mb-6" v-reveal>
          <img 
            src="https://images.unsplash.com/photo-1528605248644-14dd04022da1?q=80&w=1200&auto=format&fit=crop" 
            alt="Reception hall" 
            class="w-full h-64 object-cover"
          />
        </div>

        <div class="text-gray-700 mb-6" v-reveal>Հասցե՝ ք. Երևան, Նալբանդյան 25/5</div>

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
          <div class="mt-2 text-2xl font-extrabold text-gray-800" v-reveal>01.12.2025</div>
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
            src="https://vipseliz.ge/storage/app/public/compressed/1759266715_68dc479b92a2a.jpeg"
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
  </div>
</template>

<script setup>
import { reactive } from 'vue'

// Props
const props = defineProps({
  invitation_data: Object,
  invitation_code: String,
  template: Object,
  code: String,
})

// Open Google Maps to the test location (Սուրբ Սարգիս)
const openSurbSarkisInMaps = () => {
  // Coordinates for St. Sarkis Church, Yerevan
  window.open('https://maps.google.com/?q=40.1806,44.5108', '_blank')
}

// Open Google Maps for the reception test location
const openReceptionInMaps = () => {
  window.open('https://maps.google.com/?q=40.1809,44.5200', '_blank')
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
.reveal--fade {}
.reveal-visible { opacity: 1; transform: none; }
</style>
