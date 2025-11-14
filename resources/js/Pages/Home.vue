<template>
  <div class="min-h-screen bg-white">
    <!-- Modern Header -->
    <header class="bg-white/95 backdrop-blur-md shadow-sm sticky top-0 z-50 border-b border-gray-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-4">
          <div class="flex items-center space-x-2">
            <div class="w-10 h-10 bg-gradient-to-br from-pink-500 to-purple-600 rounded-lg flex items-center justify-center">
              <span class="text-white text-xl font-bold">Հ</span>
            </div>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">Հրավեր</h1>
          </div>
          <div class="hidden md:flex items-center space-x-6">
            <a href="#categories" class="text-gray-700 hover:text-pink-600 transition-colors font-medium">Կատեգորիաներ</a>
            <a href="#templates" class="text-gray-700 hover:text-pink-600 transition-colors font-medium">Տեմպլեյթներ</a>
            <a href="#about" class="text-gray-700 hover:text-pink-600 transition-colors font-medium">Մեր մասին</a>
            <button class="text-gray-600 hover:text-pink-600 transition-colors font-medium">Գործընկեր</button>
            <Link
              :href="route('login')"
              class="bg-gradient-to-r from-pink-600 to-purple-600 text-white px-6 py-2 rounded-lg hover:from-pink-700 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl"
            >
              Մուտք
            </Link>
          </div>
          <div class="md:hidden">
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-600 hover:text-pink-600 transition-colors">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
              </svg>
            </button>
          </div>
        </div>
      </div>
    </header>

    <!-- Hero Slider Banner -->
    <section class="relative h-[600px] sm:h-[700px] lg:h-[800px] overflow-hidden">
      <div class="relative h-full w-full">
        <!-- Slide 1 -->
        <div 
          v-show="currentSlide === 0"
          class="absolute inset-0 transition-opacity duration-1000 ease-in-out"
          :class="currentSlide === 0 ? 'opacity-100' : 'opacity-0'"
        >
          <div class="absolute inset-0 bg-gradient-to-br from-pink-500/90 via-purple-600/90 to-pink-400/90"></div>
          <div class="absolute inset-0 bg-[url('/images/1.webp')] bg-cover bg-center mix-blend-overlay opacity-30"></div>
          <div class="relative z-10 h-full flex items-center justify-center text-center px-4">
            <div class="max-w-4xl mx-auto animate-fade-in">
              <div class="inline-block px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-white text-sm font-semibold mb-6">
                💒 Հարսանեկան հրավիրատոմսեր
              </div>
              <h2 class="text-4xl sm:text-5xl lg:text-7xl font-extrabold text-white mb-6 leading-tight">
                1 հրավեր
                <span class="block text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-pink-300">
                  1000 զանգի
                </span>
                փոխարեն
              </h2>
              <p class="text-lg sm:text-xl text-white/90 mb-8 max-w-2xl mx-auto">
                Վեբ հրավիրատոմսեր, հրավեր, Օնլայն հրավիրատոմսեր, հրավիրատոմս, կայքեր
              </p>
              <button 
                @click="selectCategory('wedding')"
                class="bg-white text-pink-600 px-8 py-4 rounded-full font-bold text-lg hover:bg-pink-50 transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:scale-105"
              >
                Ընտրել հրավեր →
              </button>
            </div>
          </div>
        </div>

        <!-- Slide 2 -->
        <div 
          v-show="currentSlide === 1"
          class="absolute inset-0 transition-opacity duration-1000 ease-in-out"
          :class="currentSlide === 1 ? 'opacity-100' : 'opacity-0'"
        >
          <div class="absolute inset-0 bg-gradient-to-br from-blue-500/90 via-cyan-600/90 to-blue-400/90"></div>
          <div class="absolute inset-0 bg-[url('/images/1.webp')] bg-cover bg-center mix-blend-overlay opacity-30"></div>
          <div class="relative z-10 h-full flex items-center justify-center text-center px-4">
            <div class="max-w-4xl mx-auto animate-fade-in">
              <div class="inline-block px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-white text-sm font-semibold mb-6">
                ⛪ Մկրտության հրավիրատոմսեր
              </div>
              <h2 class="text-4xl sm:text-5xl lg:text-7xl font-extrabold text-white mb-6 leading-tight">
                Հիշատակի
                <span class="block text-transparent bg-clip-text bg-gradient-to-r from-blue-300 to-cyan-300">
                  հրավեր
                </span>
              </h2>
              <p class="text-lg sm:text-xl text-white/90 mb-8 max-w-2xl mx-auto">
                Ուղարկիր հրավեր, որը չի մոռացվի
              </p>
              <button 
                @click="selectCategory('baptism')"
                class="bg-white text-blue-600 px-8 py-4 rounded-full font-bold text-lg hover:bg-blue-50 transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:scale-105"
              >
                Ընտրել հրավեր →
              </button>
            </div>
          </div>
        </div>

        <!-- Slide 3 -->
        <div 
          v-show="currentSlide === 2"
          class="absolute inset-0 transition-opacity duration-1000 ease-in-out"
          :class="currentSlide === 2 ? 'opacity-100' : 'opacity-0'"
        >
          <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/90 via-orange-600/90 to-yellow-400/90"></div>
          <div class="absolute inset-0 bg-[url('/images/1.webp')] bg-cover bg-center mix-blend-overlay opacity-30"></div>
          <div class="relative z-10 h-full flex items-center justify-center text-center px-4">
            <div class="max-w-4xl mx-auto animate-fade-in">
              <div class="inline-block px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-white text-sm font-semibold mb-6">
                🎂 Ծննդյան հրավիրատոմսեր
              </div>
              <h2 class="text-4xl sm:text-5xl lg:text-7xl font-extrabold text-white mb-6 leading-tight">
                Տարբերվիր
                <span class="block text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-orange-300">
                  բոլորից
                </span>
              </h2>
              <p class="text-lg sm:text-xl text-white/90 mb-8 max-w-2xl mx-auto">
                Գունեղ և ուրախ ծննդյան հրավիրատոմսեր
              </p>
              <button 
                @click="selectCategory('birthday')"
                class="bg-white text-orange-600 px-8 py-4 rounded-full font-bold text-lg hover:bg-orange-50 transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:scale-105"
              >
                Ընտրել հրավեր →
              </button>
            </div>
          </div>
        </div>

        <!-- Slider Controls -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-20 flex space-x-3">
          <button
            v-for="(slide, index) in slides"
            :key="index"
            @click="currentSlide = index"
            class="w-3 h-3 rounded-full transition-all duration-300"
            :class="currentSlide === index ? 'bg-white w-8' : 'bg-white/50 hover:bg-white/75'"
          ></button>
        </div>

        <!-- Navigation Arrows -->
        <button
          @click="previousSlide"
          class="absolute left-4 top-1/2 transform -translate-y-1/2 z-20 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-full p-3 transition-all duration-300"
        >
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
          </svg>
        </button>
        <button
          @click="nextSlide"
          class="absolute right-4 top-1/2 transform -translate-y-1/2 z-20 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-full p-3 transition-all duration-300"
        >
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
          </svg>
        </button>
      </div>
    </section>

    <!-- Features/Stats Section -->
    <section class="py-16 bg-gradient-to-br from-pink-50 via-white to-purple-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
          <div class="text-center p-6 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
            <div class="text-4xl mb-3">🎨</div>
            <div class="text-3xl font-bold text-pink-600 mb-2">100+</div>
            <div class="text-gray-600 text-sm">Դիզայններ</div>
          </div>
          <div class="text-center p-6 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
            <div class="text-4xl mb-3">⚡</div>
            <div class="text-3xl font-bold text-purple-600 mb-2">5 ր</div>
            <div class="text-gray-600 text-sm">Ստեղծում</div>
          </div>
          <div class="text-center p-6 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
            <div class="text-4xl mb-3">💎</div>
            <div class="text-3xl font-bold text-blue-600 mb-2">100%</div>
            <div class="text-gray-600 text-sm">Պրեմիում</div>
          </div>
          <div class="text-center p-6 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
            <div class="text-4xl mb-3">⭐</div>
            <div class="text-3xl font-bold text-yellow-600 mb-2">5.0</div>
            <div class="text-gray-600 text-sm">Վարկանիշ</div>
          </div>
        </div>
      </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="py-20 px-4 bg-white">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16">
          <h2 class="text-4xl sm:text-5xl font-bold text-gray-900 mb-4">
            Ընտրեք ձեր <span class="bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">հրավիրատոմսի</span> տեսակը
          </h2>
          <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Ամենատարբեր հրավիրատոմսեր բոլոր առիթների համար
          </p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
          <!-- Wedding Category -->
          <div class="group cursor-pointer" @click="selectCategory('wedding')">
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-4 hover:scale-105 border border-gray-100">
              <div class="h-64 bg-gradient-to-br from-pink-100 via-rose-100 to-pink-200 flex items-center justify-center relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-pink-200/40 to-rose-300/40 group-hover:opacity-0 transition-opacity duration-500"></div>
                <div class="text-center relative z-10 transform group-hover:scale-110 transition-transform duration-500">
                  <div class="text-7xl mb-4 animate-bounce-gentle">💒</div>
                  <h4 class="text-xl font-bold text-gray-800">Հարսանեկան</h4>
                </div>
              </div>
              <div class="p-6 bg-gradient-to-br from-pink-50 to-white">
                <p class="text-gray-600 mb-4 text-sm">Ամենաթանկ ակնթարթները սկսվում են հրավերից</p>
                <button class="w-full bg-gradient-to-r from-pink-600 to-rose-600 text-white py-3 rounded-xl hover:from-pink-700 hover:to-rose-700 transition-all duration-300 shadow-lg hover:shadow-xl font-semibold transform group-hover:scale-105">
                  Ընտրել →
                </button>
              </div>
            </div>
          </div>

          <!-- Baptism Category -->
          <div class="group cursor-pointer" @click="selectCategory('baptism')">
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-4 hover:scale-105 border border-gray-100">
              <div class="h-64 bg-gradient-to-br from-blue-100 via-cyan-100 to-blue-200 flex items-center justify-center relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-200/40 to-cyan-300/40 group-hover:opacity-0 transition-opacity duration-500"></div>
                <div class="text-center relative z-10 transform group-hover:scale-110 transition-transform duration-500">
                  <div class="text-7xl mb-4 animate-bounce-gentle" style="animation-delay: 0.5s;">⛪</div>
                  <h4 class="text-xl font-bold text-gray-800">Մկրտության</h4>
                </div>
              </div>
              <div class="p-6 bg-gradient-to-br from-blue-50 to-white">
                <p class="text-gray-600 mb-4 text-sm">Ուղարկիր հրավեր, որը չի մոռացվի</p>
                <button class="w-full bg-gradient-to-r from-blue-600 to-cyan-600 text-white py-3 rounded-xl hover:from-blue-700 hover:to-cyan-700 transition-all duration-300 shadow-lg hover:shadow-xl font-semibold transform group-hover:scale-105">
                  Ընտրել →
                </button>
              </div>
            </div>
          </div>

          <!-- Birthday Category -->
          <div class="group cursor-pointer" @click="selectCategory('birthday')">
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-4 hover:scale-105 border border-gray-100">
              <div class="h-64 bg-gradient-to-br from-yellow-100 via-orange-100 to-yellow-200 flex items-center justify-center relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-yellow-200/40 to-orange-300/40 group-hover:opacity-0 transition-opacity duration-500"></div>
                <div class="text-center relative z-10 transform group-hover:scale-110 transition-transform duration-500">
                  <div class="text-7xl mb-4 animate-bounce-gentle" style="animation-delay: 1s;">🎂</div>
                  <h4 class="text-xl font-bold text-gray-800">Ծննդյան</h4>
                </div>
              </div>
              <div class="p-6 bg-gradient-to-br from-yellow-50 to-white">
                <p class="text-gray-600 mb-4 text-sm">Տարբերվիր բոլորից</p>
                <button class="w-full bg-gradient-to-r from-yellow-600 to-orange-600 text-white py-3 rounded-xl hover:from-yellow-700 hover:to-orange-700 transition-all duration-300 shadow-lg hover:shadow-xl font-semibold transform group-hover:scale-105">
                  Ընտրել →
                </button>
              </div>
            </div>
          </div>

          <!-- Corporate Category -->
          <div class="group cursor-pointer" @click="selectCategory('corporate')">
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-4 hover:scale-105 border border-gray-100">
              <div class="h-64 bg-gradient-to-br from-green-100 via-emerald-100 to-green-200 flex items-center justify-center relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-green-200/40 to-emerald-300/40 group-hover:opacity-0 transition-opacity duration-500"></div>
                <div class="text-center relative z-10 transform group-hover:scale-110 transition-transform duration-500">
                  <div class="text-7xl mb-4 animate-bounce-gentle" style="animation-delay: 1.5s;">🏢</div>
                  <h4 class="text-xl font-bold text-gray-800">Կորպորատիվ</h4>
                </div>
              </div>
              <div class="p-6 bg-gradient-to-br from-green-50 to-white">
                <p class="text-gray-600 mb-4 text-sm">Խնայիր ժամանակդ</p>
                <button class="w-full bg-gradient-to-r from-green-600 to-emerald-600 text-white py-3 rounded-xl hover:from-green-700 hover:to-emerald-700 transition-all duration-300 shadow-lg hover:shadow-xl font-semibold transform group-hover:scale-105">
                  Ընտրել →
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Design Templates Section -->
    <section v-if="selectedCategory || showAllTemplates" id="templates" class="py-20 px-4 bg-gradient-to-br from-gray-50 via-white to-pink-50">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16">
          <h2 class="text-4xl sm:text-5xl font-bold text-gray-900 mb-4">
            Ընտրեք ձեր <span class="bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">սիրած դիզայնը</span>
          </h2>
          <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            {{ selectedCategory ? 'Ընտրված կատեգորիայի տեմպլեյթներ' : 'Բոլոր հասանելի տեմպլեյթներ' }}
          </p>
        </div>
        
        <div v-if="loading" class="text-center py-20">
          <div class="inline-block animate-spin rounded-full h-16 w-16 border-4 border-pink-600 border-t-transparent"></div>
          <p class="mt-6 text-gray-600 text-lg">Բեռնվում է...</p>
        </div>
        <div v-else-if="templates.length === 0" class="text-center py-20">
          <div class="text-6xl mb-4">🔍</div>
          <p class="text-gray-600 text-lg">Տեմպլեյթներ չեն գտնվել</p>
        </div>
        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 lg:gap-8">
          <div 
            v-for="(template, index) in templates" 
            :key="template.id" 
            class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-500 cursor-pointer transform hover:-translate-y-3 hover:scale-105 border border-gray-100 group"
            @click="selectTemplate(template)"
            :style="{ animationDelay: `${index * 0.1}s` }"
          >
            <div class="h-64 bg-gradient-to-br from-pink-200 via-purple-200 to-pink-300 flex items-center justify-center relative overflow-hidden">
              <img v-if="template.image_url" :src="template.image_url" :alt="template.name" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
              <div class="absolute inset-0 bg-gradient-to-br from-pink-300/30 to-purple-400/30 group-hover:opacity-0 transition-opacity duration-500"></div>
              <div class="text-center relative z-10 transform group-hover:scale-110 transition-transform duration-500">
                <div v-if="template.icon && !template.image_url" class="text-5xl mb-3 animate-bounce-gentle">{{ template.icon }}</div>
                <h4 class="text-lg font-bold text-white drop-shadow-lg">{{ template.name }}</h4>
              </div>
              <!-- Overlay on hover -->
              <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-500 flex items-center justify-center">
                <span class="text-white font-bold text-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform translate-y-4 group-hover:translate-y-0">
                  Ընտրել →
                </span>
              </div>
            </div>
            <div class="p-5 bg-gradient-to-br from-white to-gray-50">
              <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ template.description }}</p>
              <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                <span class="text-xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                  {{ formatPrice(template.price) }}
                </span>
                <span class="text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded-full">Մեկ հրավեր</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Order Form Modal -->
    <div v-if="showOrderForm" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4 animate-fade-in" @click.self="closeOrderForm">
      <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[95vh] overflow-y-auto shadow-2xl animate-slide-up border border-gray-100">
        <div class="p-6 sm:p-8">
          <div class="flex justify-between items-center mb-6">
            <h3 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
              Պատվիրել հրավիրատոմս
            </h3>
            <button @click="closeOrderForm" class="text-gray-400 hover:text-gray-600 transition-colors p-2 hover:bg-gray-100 rounded-full">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>

          <form @submit.prevent="submitOrder" class="space-y-5">
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Անուն *</label>
              <input 
                v-model="orderForm.name"
                type="text" 
                required
                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all duration-300"
                placeholder="Ձեր անունը"
              >
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Հեռախոսահամար *</label>
              <input 
                v-model="orderForm.phone"
                type="tel" 
                required
                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all duration-300"
                placeholder="+374 XX XXX XXX"
              >
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Էլ. հասցե *</label>
              <input 
                v-model="orderForm.email"
                type="email" 
                required
                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all duration-300"
                placeholder="example@email.com"
              >
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Իրադարձության ամսաթիվ</label>
              <input 
                v-model="orderForm.eventDate"
                type="date" 
                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all duration-300"
              >
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Լրացուցիչ մանրամասներ</label>
              <textarea 
                v-model="orderForm.details"
                rows="4"
                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all duration-300"
                placeholder="Լրացուցիչ մանրամասներ ձեր հրավիրատոմսի մասին..."
              ></textarea>
            </div>

            <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4 pt-4">
              <button 
                type="button" 
                @click="closeOrderForm"
                class="flex-1 px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-all duration-300 font-semibold"
              >
                Չեղարկել
              </button>
              <button 
                type="submit"
                :disabled="isSubmitting"
                class="flex-1 px-6 py-3 bg-gradient-to-r from-pink-600 to-purple-600 text-white rounded-xl hover:from-pink-700 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none font-semibold"
              >
                <span v-if="!isSubmitting">Պատվիրել</span>
                <span v-else class="flex items-center justify-center">
                  <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  Ուղարկվում է...
                </span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Success Notification -->
    <div v-if="showSuccessMessage" class="fixed top-4 right-4 sm:right-8 max-w-md z-50 animate-slide-up">
      <div class="bg-gradient-to-r from-green-500 to-emerald-500 text-white px-6 py-4 rounded-2xl shadow-2xl border border-green-400">
        <div class="flex items-center justify-between">
          <div class="flex items-center">
            <div class="text-3xl mr-4">✅</div>
            <div>
              <h4 class="font-bold text-base" v-if="successMessage && successMessage.includes('Պատվերը')">Պատվերը հաջողությամբ ուղարկվել է!</h4>
              <h4 class="font-bold text-base" v-else>Շնորհակալություն գրանցման համար!</h4>
              <p class="text-sm opacity-90 mt-1" v-if="successMessage && successMessage.includes('Պատվերը')">Մենք կապ կհաստատենք ձեզ հետ շուտով</p>
              <p class="text-sm opacity-90 mt-1" v-else>Դուք հիմա արդեն կարող եք իրականացնել պատվերներ</p>
            </div>
          </div>
          <button @click="showSuccessMessage = false" class="ml-4 text-white hover:text-green-200 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer id="about" class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-white py-12 sm:py-16 relative overflow-hidden">
      <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-20 -right-20 w-60 h-60 bg-pink-500 rounded-full opacity-10 animate-bounce-gentle blur-3xl"></div>
        <div class="absolute -bottom-20 -left-20 w-60 h-60 bg-purple-500 rounded-full opacity-10 animate-bounce-gentle blur-3xl" style="animation-delay: 1s;"></div>
      </div>
      
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
          <div>
            <div class="flex items-center space-x-2 mb-6">
              <div class="w-10 h-10 bg-gradient-to-br from-pink-500 to-purple-600 rounded-lg flex items-center justify-center">
                <span class="text-white text-xl font-bold">Հ</span>
              </div>
              <h4 class="text-xl font-bold bg-gradient-to-r from-pink-400 to-purple-400 bg-clip-text text-transparent">Հրավեր</h4>
            </div>
            <p class="text-gray-300 text-sm leading-relaxed">Օնլայն հրավիրատոմսերի լավագույն ընտրություն</p>
          </div>
          <div>
            <h4 class="text-lg font-semibold mb-4 text-pink-400">Կապ</h4>
            <ul class="space-y-3 text-sm text-gray-300">
              <li class="flex items-center space-x-2 hover:text-pink-400 transition-colors cursor-pointer">
                <span>📞</span>
                <span>+374 77 805 607</span>
              </li>
              <li class="flex items-center space-x-2 hover:text-pink-400 transition-colors cursor-pointer">
                <span>✉️</span>
                <span>info@hraver.am</span>
              </li>
            </ul>
          </div>
          <div>
            <h4 class="text-lg font-semibold mb-4 text-pink-400">Ծառայություններ</h4>
            <ul class="space-y-2 text-sm text-gray-300">
              <li class="hover:text-pink-400 transition-colors cursor-pointer">💒 Հարսանեկան հրավիրատոմսեր</li>
              <li class="hover:text-pink-400 transition-colors cursor-pointer">⛪ Մկրտության հրավիրատոմսեր</li>
              <li class="hover:text-pink-400 transition-colors cursor-pointer">🎂 Ծննդյան հրավիրատոմսեր</li>
              <li class="hover:text-pink-400 transition-colors cursor-pointer">🏢 Կորպորատիվ հրավիրատոմսեր</li>
            </ul>
          </div>
          <div>
            <h4 class="text-lg font-semibold mb-4 text-pink-400">Մեր մասին</h4>
            <p class="text-gray-300 text-sm leading-relaxed mb-4">
              Մենք ստեղծում ենք գեղեցիկ և անձնավորված հրավիրատոմսեր ձեր հատուկ օրերի համար
            </p>
          </div>
        </div>
        <div class="border-t border-gray-700 mt-10 pt-8 text-center">
          <p class="text-gray-400 text-sm">&copy; 2024 Հրավեր. Բոլոր իրավունքները պաշտպանված են:</p>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted, watch, onUnmounted } from 'vue'
import axios from 'axios'
import { Link, usePage, router } from '@inertiajs/vue3'

const page = usePage()
const isAuthenticated = ref(page.props.auth?.user !== null)
const registrationSuccess = ref(page.props.flash?.registrationSuccess || false)

const selectedCategory = ref(null)
const selectedTemplate = ref(null)
const showOrderForm = ref(false)
const showSuccessMessage = ref(false)
const successMessage = ref('')
const isSubmitting = ref(false)
const loading = ref(false)
const showAllTemplates = ref(false)
const mobileMenuOpen = ref(false)
const currentSlide = ref(0)
const slides = ref([0, 1, 2])
let slideInterval = null

const orderForm = reactive({
  name: '',
  phone: '',
  email: '',
  eventDate: '',
  details: ''
})

const templates = ref([])

// Format price for display
const formatPrice = (price) => {
  return new Intl.NumberFormat('hy-AM', {
    style: 'currency',
    currency: 'AMD',
    minimumFractionDigits: 0
  }).format(price)
}

// Slider functions
const nextSlide = () => {
  currentSlide.value = (currentSlide.value + 1) % slides.value.length
  resetSlideInterval()
}

const previousSlide = () => {
  currentSlide.value = (currentSlide.value - 1 + slides.value.length) % slides.value.length
  resetSlideInterval()
}

const resetSlideInterval = () => {
  if (slideInterval) {
    clearInterval(slideInterval)
  }
  slideInterval = setInterval(() => {
    nextSlide()
  }, 5000)
}

// Fetch templates from API
const fetchTemplates = async (category = null) => {
  loading.value = true
  try {
    const url = category 
      ? `/api/templates?category=${category}`
      : '/api/templates'
    const response = await axios.get(url)
    templates.value = response.data
  } catch (error) {
    console.error('Error fetching templates:', error)
    alert('Սխալ է տեղի ունեցել տեմպլեյթները բեռնելիս')
  } finally {
    loading.value = false
  }
}

// Load templates when component mounts
onMounted(() => {
  fetchTemplates()
  resetSlideInterval()
  
  // Check if user just registered
  if (registrationSuccess.value) {
    // Show registration success message
    successMessage.value = 'Շնորհակալություն գրանցման համար! Դուք հիմա արդեն կարող եք իրականացնել պատվերներ։'
    showSuccessMessage.value = true
    
    // Restore pending template and form data if exists
    const pendingTemplate = sessionStorage.getItem('pendingTemplate')
    const pendingOrderForm = sessionStorage.getItem('pendingOrderForm')
    
    if (pendingTemplate) {
      selectedTemplate.value = JSON.parse(pendingTemplate)
      showOrderForm.value = true
      sessionStorage.removeItem('pendingTemplate')
    }
    
    if (pendingOrderForm) {
      const formData = JSON.parse(pendingOrderForm)
      Object.assign(orderForm, formData)
      sessionStorage.removeItem('pendingOrderForm')
    }
    
    // Auto hide after 5 seconds
    setTimeout(() => {
      showSuccessMessage.value = false
    }, 5000)
  }
  
  // Update authentication status
  isAuthenticated.value = page.props.auth?.user !== null
})

onUnmounted(() => {
  if (slideInterval) {
    clearInterval(slideInterval)
  }
})

// Watch for category changes
watch(selectedCategory, (newCategory) => {
  if (newCategory) {
    fetchTemplates(newCategory)
    showAllTemplates.value = false
  }
})

// Watch for authentication status changes
watch(() => page.props.auth?.user, (user) => {
  isAuthenticated.value = user !== null
}, { immediate: true })

const selectCategory = (category) => {
  selectedCategory.value = category
  showAllTemplates.value = true
  // Smooth scroll to templates section
  setTimeout(() => {
    const templatesSection = document.querySelector('#templates')
    if (templatesSection) {
      templatesSection.scrollIntoView({ behavior: 'smooth', block: 'start' })
    }
  }, 100)
}

const selectTemplate = (template) => {
  selectedTemplate.value = template
  
  // Check if user is authenticated
  if (!isAuthenticated.value) {
    // Store selected template in sessionStorage to restore after registration
    sessionStorage.setItem('pendingTemplate', JSON.stringify(template))
    sessionStorage.setItem('pendingOrderForm', JSON.stringify({
      name: orderForm.name,
      phone: orderForm.phone,
      email: orderForm.email,
      eventDate: orderForm.eventDate,
      details: orderForm.details
    }))
    
    // Redirect to register with return URL
    router.visit(route('register'), {
      data: { return_url: window.location.href }
    })
    return
  }
  
  showOrderForm.value = true
}

const closeOrderForm = () => {
  showOrderForm.value = false
  selectedTemplate.value = null
}

const submitOrder = async () => {
  // Check if user is authenticated
  if (!isAuthenticated.value) {
    // Store form data and redirect to register
    sessionStorage.setItem('pendingTemplate', JSON.stringify(selectedTemplate.value))
    sessionStorage.setItem('pendingOrderForm', JSON.stringify({
      name: orderForm.name,
      phone: orderForm.phone,
      email: orderForm.email,
      eventDate: orderForm.eventDate,
      details: orderForm.details
    }))
    
    router.visit(route('register'), {
      data: { return_url: window.location.href }
    })
    return
  }
  
  // Validate form
  if (!orderForm.name.trim()) {
    alert('Խնդրում ենք մուտքագրել ձեր անունը')
    return
  }
  
  if (!orderForm.phone.trim()) {
    alert('Խնդրում ենք մուտքագրել հեռախոսահամարը')
    return
  }
  
  if (!orderForm.email.trim()) {
    alert('Խնդրում ենք մուտքագրել էլ. հասցեն')
    return
  }
  
  // Basic email validation
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
  if (!emailRegex.test(orderForm.email)) {
    alert('Խնդրում ենք մուտքագրել վավեր էլ. հասցե')
    return
  }

  if (!selectedTemplate.value) {
    alert('Խնդրում ենք ընտրել տեմպլեյթ')
    return
  }

  isSubmitting.value = true

  try {
    const response = await axios.post('/api/orders', {
      template_id: selectedTemplate.value.id,
      name: orderForm.name,
      phone: orderForm.phone,
      email: orderForm.email,
      event_date: orderForm.eventDate || null,
      details: orderForm.details || null
    })
    
    // Reset form
    Object.keys(orderForm).forEach(key => {
      orderForm[key] = ''
    })
    
    closeOrderForm()
    
    // Show success message
    successMessage.value = `Շնորհակալություն! Ձեր պատվերը հաջողությամբ ուղարկվել է:\n\nԸնտրված տեմպլեյթ: ${selectedTemplate.value.name}\nԳին: ${formatPrice(selectedTemplate.value.price)}\n\nՄենք կապ կհաստատենք ձեզ հետ 24 ժամվա ընթացքում:`
    showSuccessMessage.value = true
    
    // Auto hide after 5 seconds
    setTimeout(() => {
      showSuccessMessage.value = false
    }, 5000)
  } catch (error) {
    console.error('Error submitting order:', error)
    
    // If 401 Unauthorized, redirect to register
    if (error.response?.status === 401) {
      sessionStorage.setItem('pendingTemplate', JSON.stringify(selectedTemplate.value))
      sessionStorage.setItem('pendingOrderForm', JSON.stringify({
        name: orderForm.name,
        phone: orderForm.phone,
        email: orderForm.email,
        eventDate: orderForm.eventDate,
        details: orderForm.details
      }))
      
      router.visit(route('register'), {
        data: { return_url: window.location.href }
      })
      return
    }
    
    if (error.response?.data?.errors) {
      const errors = Object.values(error.response.data.errors).flat()
      alert('Սխալ: ' + errors.join(', '))
    } else {
      alert('Սխալ է տեղի ունեցել: Խնդրում ենք փորձել կրկին')
    }
  } finally {
    isSubmitting.value = false
  }
}
</script>
