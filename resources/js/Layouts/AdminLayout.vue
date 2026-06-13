<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import {
  DocumentTextIcon, TagIcon, PuzzlePieceIcon, ChartBarIcon,
  ArrowLeftOnRectangleIcon, ArrowTopRightOnSquareIcon,
} from '@heroicons/vue/24/outline'

const page    = usePage()
const flash   = computed(() => page.props.flash)
const current = computed(() => page.url)

function isActive(href) {
  if (href === '/admin') return current.value === '/admin'
  return current.value.startsWith(href)
}

const nav = [
  { label: 'Dashboard', href: '/admin',            icon: ChartBarIcon },
  { label: 'Artikel',   href: '/admin/articles',   icon: DocumentTextIcon },
  { label: 'Kategori',  href: '/admin/categories', icon: TagIcon },
  { label: 'Game',      href: '/admin/games',       icon: PuzzlePieceIcon },
]
</script>

<template>
  <div class="min-h-screen bg-game-light flex font-sans">

    <!-- Sidebar -->
    <aside class="w-52 bg-game-dark flex flex-col shrink-0 fixed top-0 left-0 h-screen z-40">

      <!-- Logo -->
      <div class="h-12 flex items-center px-4 border-b border-game-border-dark shrink-0">
        <Link href="/admin" class="flex items-center gap-2">
          <svg viewBox="0 0 20 14" class="w-6 h-4 shrink-0" shape-rendering="crispEdges" xmlns="http://www.w3.org/2000/svg">
            <path fill="#e8d000" d="M3 1h14v1h2v6h-1v2h-1v2h-3v1H6v-1H3v-2H2V9H1V2h2V1z"/>
            <path fill="#23252b" d="M3 2h14v6h-1v2h-1v1h-2v-1H7v1H5V9H4V8H3V2z"/>
            <path fill="#a8a5a0" d="M6 4h2v1h1v2H8v1H6V7H5V5h1V4z"/>
            <rect x="13" y="6" width="2" height="2" fill="#e8d000"/>
            <rect x="15" y="4" width="2" height="2" fill="#e04040"/>
          </svg>
          <span class="text-game-yellow font-bold tracking-widest text-xs uppercase">Gamefy</span>
        </Link>
        <span class="ml-auto text-[9px] text-game-on-dark-2 border border-game-border-dark px-1.5 py-0.5 rounded bg-game-dark-2 uppercase tracking-wider">Admin</span>
      </div>

      <!-- Nav -->
      <nav class="flex-1 p-2 space-y-0.5 overflow-hidden">
        <p class="text-[9px] font-bold text-game-on-dark-2/50 uppercase tracking-widest px-2 py-1.5">Menu</p>
        <Link v-for="item in nav" :key="item.href" :href="item.href"
          :class="isActive(item.href)
            ? 'bg-game-yellow text-game-dark'
            : 'text-game-on-dark-2 hover:bg-white/5 hover:text-game-on-dark'"
          class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium transition-all duration-150 group">
          <component :is="item.icon"
            :class="isActive(item.href) ? 'text-game-dark' : 'text-game-on-dark-2 group-hover:text-game-yellow'"
            class="w-3.5 h-3.5 shrink-0 transition-colors" />
          {{ item.label }}
        </Link>
      </nav>

      <!-- Bottom -->
      <div class="p-2 border-t border-game-border-dark space-y-0.5 shrink-0">
        <Link href="/" target="_blank"
          class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs text-game-on-dark-2 hover:bg-white/5 hover:text-game-on-dark transition-all duration-150">
          <ArrowTopRightOnSquareIcon class="w-3.5 h-3.5 shrink-0" />
          Lihat Website
        </Link>
        <Link href="/logout" method="post" as="button"
          class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs text-game-on-dark-2 hover:bg-game-danger/10 hover:text-game-danger transition-all duration-150">
          <ArrowLeftOnRectangleIcon class="w-3.5 h-3.5 shrink-0" />
          Logout
        </Link>
      </div>
    </aside>

    <!-- Main content — offset sidebar -->
    <div class="flex-1 flex flex-col min-w-0 ml-52">
      <header class="h-12 bg-white border-b border-game-border flex items-center px-5 gap-3 shrink-0 sticky top-0 z-30">
        <div class="w-1 h-4 bg-game-yellow rounded-full shrink-0"></div>
        <h1 class="text-sm font-semibold text-game-text"><slot name="title">Dashboard</slot></h1>
      </header>

      <div v-if="flash?.success"
        class="mx-5 mt-4 flex items-center gap-3 px-4 py-2.5 bg-game-green/10 border border-game-green/30 rounded-lg text-xs text-game-green animate-slide-up shrink-0">
        <span class="w-1.5 h-1.5 bg-game-green rounded-full shrink-0"></span>
        {{ flash.success }}
      </div>

      <main class="flex-1 p-5 animate-fade-in"><slot /></main>
    </div>
  </div>
</template>