<template>
  <div class="min-h-screen bg-gradient-to-br from-rose-50 via-white to-amber-50">
    <!-- Hero Banner -->
    <div class="relative h-screen w-full overflow-hidden">
      <div 
        class="absolute inset-0 bg-center bg-cover bg-no-repeat"
        style="background-image: url('/images/1.webp')"
      ></div>
      <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/40 to-black/80"></div>
      
      <!-- Decorative elements -->
      <div class="absolute top-20 left-10 w-32 h-32 bg-amber-300/10 rounded-full blur-3xl"></div>
      <div class="absolute bottom-20 right-10 w-40 h-40 bg-rose-300/10 rounded-full blur-3xl"></div>
      
      <div class="relative z-10 h-full pb-[140px] flex flex-col items-center justify-end text-center px-4">
        <div class="inline-block px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-white/90 tracking-widest uppercase mb-6 text-sm font-semibold" v-reveal>
          💒 Հրավեր
        </div>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white drop-shadow-lg mb-4 font-arti" v-reveal>
          Արմեն <span class="text-amber-300">&</span> Աննա
        </h1>
        <div class="text-amber-200 font-semibold text-lg sm:text-xl mb-8" v-reveal>
          12.09.2025 • 18:00 • Elite Hall
        </div>
        <div class="flex items-center space-x-3 text-white/80" v-reveal>
          <div class="w-12 h-px bg-amber-300/50"></div>
          <span class="text-sm">Հավերժություն</span>
          <div class="w-12 h-px bg-amber-300/50"></div>
        </div>
      </div>
    </div>

    <!-- Elegant Text Section -->
    <section class="px-4 py-20 bg-gradient-to-b from-white to-rose-50/30">
      <div class="max-w-3xl mx-auto text-center">
        <div class="mb-12" v-reveal>
          <div class="text-4xl sm:text-5xl text-amber-600 mb-2 font-arti">
            Բարեկամներ
          </div>
          <div class="text-4xl sm:text-5xl text-amber-600 font-arti">
            & ընկերներ
          </div>
        </div>
        
        <div class="space-y-6 mb-12">
          <div class="text-lg sm:text-xl text-gray-700 leading-relaxed" v-reveal>
            Մենք գտել ենք մեր հավերժական սերը և ուրախ կլինենք, եթե կիսեք մեզ հետ մեր լուսավոր օրը:
          </div>
          
          <div class="text-lg sm:text-xl text-gray-700 leading-relaxed font-medium" v-reveal>
            Սիրով հրավիրում ենք Ձեզ մեր հարսանիքին:
          </div>
        </div>
        
        <div class="mb-16" v-reveal>
          <div class="inline-block px-8 py-4 bg-gradient-to-r from-amber-500 to-rose-500 rounded-full shadow-xl">
            <div class="text-3xl sm:text-4xl lg:text-5xl text-white font-arti font-bold">
              20.12.2025
            </div>
          </div>
        </div>
        
        <!-- Couple Photos -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto" v-reveal>
          <div class="group">
            <div class="relative rounded-3xl overflow-hidden shadow-2xl transform hover:scale-105 transition-all duration-500 hover:shadow-3xl">
              <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent z-10"></div>
              <img 
                :src="props.invitation_data?.ceremony?.image || '/images/1.jpg'" 
                alt="Ceremony" 
                class="w-full h-96 md:h-[450px] object-cover"
              />
              <div class="absolute bottom-4 left-4 right-4 z-20 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                <div class="text-sm font-semibold">Մեր սերը</div>
              </div>
            </div>
          </div>
          <div class="group">
            <div class="relative rounded-3xl overflow-hidden shadow-2xl transform hover:scale-105 transition-all duration-500 hover:shadow-3xl mt-8 md:mt-0">
              <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent z-10"></div>
              <img 
                :src="props.invitation_data?.reception?.image || '/images/1.webp'" 
                alt="Reception" 
                class="w-full h-96 md:h-[450px] object-cover"
              />
              <div class="absolute bottom-4 left-4 right-4 z-20 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                <div class="text-sm font-semibold">Մեր ճանապարհը</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Timeline/Program Section -->
    <section class="px-4 py-20 bg-white relative overflow-hidden">
      <!-- Decorative background -->
      <div class="absolute top-0 left-0 w-64 h-64 bg-amber-100/30 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
      <div class="absolute bottom-0 right-0 w-64 h-64 bg-rose-100/30 rounded-full blur-3xl translate-x-1/2 translate-y-1/2"></div>
      
      <div class="max-w-4xl mx-auto relative z-10">
        <div class="text-center mb-16" v-reveal>
          <div class="text-5xl mb-4">💒</div>
          <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4 font-arti">Մեր օրվա ծրագիրը</h2>
          <div class="w-24 h-1 bg-gradient-to-r from-amber-500 to-rose-500 mx-auto rounded-full"></div>
        </div>

        <div class="space-y-8">
          <!-- Ceremony -->
          <div class="bg-gradient-to-br from-amber-50 to-rose-50 rounded-3xl p-8 shadow-xl border border-amber-100/50" v-reveal="'left'">
            <div class="flex flex-col md:flex-row items-center gap-6">
              <div class="flex-shrink-0">
                <div class="w-20 h-20 bg-gradient-to-br from-amber-500 to-amber-600 rounded-full flex items-center justify-center shadow-lg">
                  <span class="text-3xl">💍</span>
                </div>
              </div>
              <div class="flex-1 text-center md:text-left">
                <div class="text-2xl font-bold text-gray-900 mb-2">15:00 Պսակադրություն</div>
                <div class="text-gray-600 text-lg">Սուրբ Գրիգոր Լուսավորիչ եկեղեցի</div>
                <div class="mt-2 text-sm text-gray-500">Երևան, Հայաստան</div>
              </div>
            </div>
          </div>

          <!-- Reception -->
          <div class="bg-gradient-to-br from-rose-50 to-amber-50 rounded-3xl p-8 shadow-xl border border-rose-100/50" v-reveal="'right'">
            <div class="flex flex-col md:flex-row items-center gap-6">
              <div class="flex-shrink-0">
                <div class="w-20 h-20 bg-gradient-to-br from-rose-500 to-rose-600 rounded-full flex items-center justify-center shadow-lg">
                  <span class="text-3xl">🎉</span>
                </div>
              </div>
              <div class="flex-1 text-center md:text-left">
                <div class="text-2xl font-bold text-gray-900 mb-2">18:00 Ընդունելություն</div>
                <div class="text-gray-600 text-lg">Elite Hall</div>
                <div class="mt-2 text-sm text-gray-500">Երևան, Հայաստան</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Church Image -->
        <div class="mt-12 rounded-3xl overflow-hidden shadow-2xl transform hover:scale-[1.02] transition-transform duration-500" v-reveal>
          <img 
            src="/images/1.webp" 
            class="w-full h-64 md:h-80 object-cover" 
            alt="Church" 
          />
        </div>
      </div>
    </section>

    <!-- Quote/Message Section -->
    <section class="px-4 py-20 bg-gradient-to-br from-amber-50 via-white to-rose-50">
      <div class="max-w-3xl mx-auto text-center">
        <div class="text-6xl mb-6" v-reveal>💕</div>
        <blockquote class="text-2xl sm:text-3xl text-gray-800 leading-relaxed font-arti italic mb-8" v-reveal>
          "Սերը միակ բանն է, որը կարող է բաժանվել՝ առանց կորստի: Որքան շատ ենք տալիս, այնքան ավելի շատ ունենք:"
        </blockquote>
        <div class="text-gray-600" v-reveal>— Արմեն & Աննա</div>
      </div>
    </section>

    <!-- Closing Section with Beautiful Image -->
    <section class="px-4 py-20 bg-white overflow-hidden relative">
      <div class="max-w-5xl mx-auto">
        <div class="relative rounded-3xl overflow-hidden shadow-2xl transform hover:scale-[1.01] transition-transform duration-700" v-reveal>
          <img 
            src="/images/1.jpg" 
            class="w-full h-[500px] md:h-[600px] object-cover" 
            alt="Couple" 
          />
          <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
          <div class="absolute inset-0 flex items-center justify-center">
            <div class="text-center px-4">
              <div class="text-5xl sm:text-6xl mb-6 animate-bounce-gentle">💒</div>
              <div class="text-3xl sm:text-4xl md:text-5xl text-white font-bold drop-shadow-lg mb-4 font-arti">
                Սիրով կսպասենք
              </div>
              <div class="text-xl sm:text-2xl text-white/90 font-arti">
                Մեր հատուկ օրը ձեզ հետ կիսելու համար
              </div>
              <div class="mt-8 flex items-center justify-center space-x-3 text-white/80">
                <div class="w-16 h-px bg-amber-300/50"></div>
                <span class="text-sm font-semibold">20.12.2025</span>
                <div class="w-16 h-px bg-amber-300/50"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- RSVP Section -->
    <section class="px-4 py-16 bg-gradient-to-br from-amber-100/50 via-white to-rose-100/50">
      <div class="max-w-2xl mx-auto text-center">
        <div class="text-4xl mb-6" v-reveal>💌</div>
        <h3 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4 font-arti" v-reveal>
          Մենք ակնկալում ենք ձեր հաստատումը
        </h3>
        <p class="text-gray-600 mb-8" v-reveal>
          Խնդրում ենք հաստատել ձեր ներկայությունը մինչև 10.12.2025
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center" v-reveal>
          <button class="px-8 py-4 bg-gradient-to-r from-amber-500 to-rose-500 text-white rounded-full font-semibold hover:from-amber-600 hover:to-rose-600 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
            Հաստատել ներկայությունը
          </button>
          <button class="px-8 py-4 bg-white text-gray-700 border-2 border-gray-300 rounded-full font-semibold hover:bg-gray-50 transition-all duration-300 shadow-lg hover:shadow-xl">
            Կապ հաստատել
          </button>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
// Props
const props = defineProps({
  invitation_data: Object,
  invitation_code: String,
  template: Object,
  code: String,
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
  font-family: 'Arti';
  src: url('/arti.otf') format('opentype');
  font-weight: normal;
  font-style: normal;
  font-display: swap;
}

.font-arti { 
  font-family: 'Arti', ui-serif, Georgia, Cambria, 'Times New Roman', Times, serif; 
}

.reveal { 
  opacity: 0; 
  transform: translateY(30px); 
  transition: opacity 0.8s ease, transform 0.8s ease; 
}

.reveal--left { 
  transform: translateX(-50px); 
}

.reveal--right { 
  transform: translateX(50px); 
}

.reveal--fade {
  transform: translateY(30px);
}

.reveal-visible { 
  opacity: 1; 
  transform: none; 
}

@keyframes bounceGentle {
  0%, 100% { 
    transform: translateY(0); 
  }
  50% { 
    transform: translateY(-10px); 
  }
}

.animate-bounce-gentle {
  animation: bounceGentle 3s ease-in-out infinite;
}

/* Smooth image loading */
img {
  image-rendering: -webkit-optimize-contrast;
  image-rendering: crisp-edges;
}
</style>
