<script setup>
import AuthModal from '@/Components/AuthModal.vue'
import { openAuthModal } from '@/modalState.js'
import { computed, ref, onMounted, onUnmounted } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import {
  ArrowRightOnRectangleIcon,
  ShieldCheckIcon,
  UserCircleIcon,
} from '@heroicons/vue/24/outline'

const page       = usePage()
const user       = computed(() => page.props.auth?.user)
const categories = computed(() => page.props.categories ?? [])
const currentUrl = computed(() => page.url)

function isActive(href) {
  if (href === '/') return currentUrl.value === '/' || currentUrl.value.startsWith('/?')
  return currentUrl.value.startsWith(href)
}

const dropdownOpen = ref(false)

function handleClickOutside(e) {
  if (!e.target.closest('.user-dropdown')) dropdownOpen.value = false
}
onMounted(() => document.addEventListener('click', handleClickOutside))
onUnmounted(() => document.removeEventListener('click', handleClickOutside))
</script>

<template>
  <div class="min-h-screen bg-game-light text-game-text font-sans selection:bg-game-yellow selection:text-game-dark">

    <header class="bg-game-dark sticky top-0 z-50 border-b border-game-border-dark">
      <div class="max-w-7xl mx-auto px-5 flex items-center h-14 gap-6">

        <!-- Logo -->
        <Link href="/" class="flex items-center gap-2 shrink-0 group">
          <svg viewBox="0 0 20 14" class="w-7 h-5 transition-transform duration-300 group-hover:scale-110" shape-rendering="crispEdges" xmlns="http://www.w3.org/2000/svg">
            <path fill="#e8d000" d="M3 1h14v1h2v6h-1v2h-1v2h-3v1H6v-1H3v-2H2V9H1V2h2V1z"/>
            <path fill="#23252b" d="M3 2h14v6h-1v2h-1v1h-2v-1H7v1H5V9H4V8H3V2z"/>
            <path fill="#a8a5a0" d="M6 4h2v1h1v2H8v1H6V7H5V5h1V4z"/>
            <rect x="13" y="6" width="2" height="2" fill="#e8d000"/>
            <rect x="15" y="4" width="2" height="2" fill="#e04040"/>
          </svg>
          <span class="text-game-yellow font-bold tracking-[0.12em] text-sm uppercase">Gamefy</span>
        </Link>

        <!-- Nav -->
        <nav class="hidden md:flex items-center gap-1">
          <Link href="/"
            :class="isActive('/') ? 'text-game-yellow bg-white/5' : 'text-game-on-dark-2 hover:text-game-on-dark hover:bg-white/5'"
            class="text-xs font-medium px-3 py-2 rounded transition-all duration-150">
            Home
          </Link>
          <Link v-for="cat in categories" :key="cat.id"
            :href="`/?category=${cat.slug}`"
            :class="currentUrl.includes(`category=${cat.slug}`) ? 'bg-white/5' : 'text-game-on-dark-2 hover:text-game-on-dark hover:bg-white/5'"
            :style="currentUrl.includes(`category=${cat.slug}`) ? { color: cat.color } : {}"
            class="text-xs font-medium px-3 py-2 rounded transition-all duration-150">
            {{ cat.name }}
          </Link>
        </nav>

        <div class="ml-auto flex items-center gap-2">

          <!-- User dropdown -->
          <template v-if="user">
            <div class="relative user-dropdown">
              <button @click="dropdownOpen = !dropdownOpen"
                class="flex items-center gap-2 px-3 py-1.5 rounded-lg hover:bg-white/5 transition-all duration-150">
                <div class="w-7 h-7 rounded-full bg-game-yellow/20 border border-game-yellow/30 flex items-center justify-center shrink-0">
                  <UserCircleIcon class="w-4 h-4 text-game-yellow" />
                </div>
                <span class="text-xs font-medium text-game-on-dark hidden sm:block">{{ user.name }}</span>
              </button>

              <div v-if="dropdownOpen"
                class="absolute right-0 top-full mt-1 w-48 bg-game-dark border border-game-border-dark rounded-xl shadow-xl z-50 overflow-hidden animate-slide-up">
                <div class="px-4 py-3 border-b border-game-border-dark">
                  <p class="text-xs font-bold text-game-on-dark truncate">{{ user.name }}</p>
                  <p class="text-[10px] text-game-on-dark-2 uppercase tracking-wider mt-0.5 flex items-center gap-1">
                    <ShieldCheckIcon v-if="user.role === 'admin'" class="w-3 h-3 text-game-yellow" />
                    {{ user.role === 'admin' ? 'Admin' : 'Member' }}
                  </p>
                </div>

                <Link v-if="user.role === 'admin'" href="/admin"
                  class="flex items-center gap-2.5 px-4 py-2.5 text-xs text-game-on-dark-2 hover:text-game-yellow hover:bg-white/5 transition-all">
                  <ShieldCheckIcon class="w-4 h-4" />
                  Admin Panel
                </Link>

                <Link href="/logout" method="post" as="button"
                  class="w-full flex items-center gap-2.5 px-4 py-2.5 text-xs text-game-on-dark-2 hover:text-game-danger hover:bg-white/5 transition-all">
                  <ArrowRightOnRectangleIcon class="w-4 h-4" />
                  Logout
                </Link>
              </div>
            </div>
          </template>

          <!-- Guest -->
          <template v-else>
            <button @click="openAuthModal('login')" class="text-xs text-game-on-dark-2 hover:text-game-on-dark px-3 py-1.5 rounded-lg hover:bg-white/5 transition-all duration-150">
              Login
            </button>
            <button @click="openAuthModal('register')" class="text-xs bg-game-yellow text-game-dark font-bold px-4 py-1.5 rounded-lg hover:bg-game-yellow-dark transition-all duration-200 active:scale-95">
              Register
            </button>
          </template>

        </div>
      </div>
    </header>

    <main class="animate-fade-in"><slot /></main>

    <footer class="bg-game-dark border-t border-game-border-dark mt-20 py-10">
      <div class="max-w-7xl mx-auto px-5 flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2">
          <svg viewBox="0 0 20 14" class="w-6 h-4" shape-rendering="crispEdges" xmlns="http://www.w3.org/2000/svg">
            <path fill="#e8d000" d="M3 1h14v1h2v6h-1v2h-1v2h-3v1H6v-1H3v-2H2V9H1V2h2V1z"/>
            <path fill="#23252b" d="M3 2h14v6h-1v2h-1v1h-2v-1H7v1H5V9H4V8H3V2z"/>
            <path fill="#a8a5a0" d="M6 4h2v1h1v2H8v1H6V7H5V5h1V4z"/>
            <rect x="13" y="6" width="2" height="2" fill="#e8d000"/>
            <rect x="15" y="4" width="2" height="2" fill="#e04040"/>
          </svg>
          <span class="text-game-yellow font-bold tracking-widest text-sm uppercase">Gamefy</span>
        </div>
        <div class="flex items-center gap-6">
          <Link v-for="cat in categories" :key="cat.id" :href="`/?category=${cat.slug}`"
            class="text-xs text-game-on-dark-2 hover:text-game-on-dark transition-colors">
            {{ cat.name }}
          </Link>
        </div>
        <p class="text-xs text-game-on-dark-2">© 2026 Gamefy</p>
      </div>
    </footer>

    <AuthModal />
  </div>
</template>