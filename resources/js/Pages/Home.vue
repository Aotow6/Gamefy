<script setup>
import { ref, watch, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import ArticleCard from '@/Components/ArticleCard.vue'
import { MagnifyingGlassIcon, FunnelIcon, FireIcon, TagIcon } from '@heroicons/vue/24/outline'
import { useDebounceFn } from '@vueuse/core'
import { Head } from '@inertiajs/vue3'



const props = defineProps({ articles: Object, categories: Array, tags: Array, filters: Object })

const search = ref(props.filters?.q || '')
const activeCategory = ref(props.filters?.category || '')
const activeTag = ref(props.filters?.tag || '')

const isFiltered = computed(() => search.value || activeCategory.value || activeTag.value)

const doSearch = useDebounceFn(() => {
  router.get('/', {
    q:        search.value || undefined,
    category: activeCategory.value || undefined,
    tag:      activeTag.value || undefined,
  }, { preserveState: true, preserveScroll: true, replace: true })
}, 400)

watch([search, activeCategory, activeTag], doSearch)
function setCategory(slug) { activeCategory.value = activeCategory.value === slug ? '' : slug }
function setTag(slug)      { activeTag.value = activeTag.value === slug ? '' : slug }
</script>

<template>
  <Head title="Home" />
  <AppLayout>

    <!-- Hero (pertahankan yang sudah kamu buat) -->
    <div class="bg-game-dark border-b border-game-border-dark relative overflow-hidden">
      <div class="absolute right-0 top-0 w-1/2 h-full bg-game-yellow/5 blur-[120px] pointer-events-none"></div>
      <div class="max-w-7xl mx-auto px-5 py-16 relative z-10 flex flex-col md:flex-row items-center justify-between gap-10">
        <div class="max-w-2xl w-full shrink-0">
          <div class="flex items-center gap-2.5 mb-4">
            <<svg viewBox="0 0 11 8" class="w-4 h-4 fill-game-yellow animate-pulse drop-shadow-[0_0_5px_rgba(232,208,0,0.5)]" shape-rendering="crispEdges" xmlns="http://www.w3.org/2000/svg">
              <rect x="2" y="0" width="1" height="1"/><rect x="8" y="0" width="1" height="1"/><rect x="3" y="1" width="1" height="1"/><rect x="7" y="1" width="1" height="1"/><rect x="2" y="2" width="7" height="1"/><rect x="1" y="3" width="2" height="1"/><rect x="4" y="3" width="3" height="1"/><rect x="8" y="3" width="2" height="1"/><rect x="0" y="4" width="11" height="1"/><rect x="0" y="5" width="1" height="1"/><rect x="2" y="5" width="7" height="1"/><rect x="10" y="5" width="1" height="1"/><rect x="0" y="6" width="1" height="1"/><rect x="2" y="6" width="1" height="1"/><rect x="8" y="6" width="1" height="1"/><rect x="10" y="6" width="1" height="1"/><rect x="3" y="7" width="2" height="1"/><rect x="6" y="7" width="2" height="1"/>
            </svg>
            <span class="text-xs font-bold text-game-yellow tracking-[0.15em] uppercase">Game News & Reviews</span>
          </div>
          <h1 class="text-4xl md:text-5xl font-bold text-game-on-dark mb-6 leading-tight">
            Semua update game<br>
            <span class="text-game-yellow">dalam satu tempat.</span>
          </h1>
          <div class="relative max-w-md">
            <MagnifyingGlassIcon class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-game-on-dark-2" />
            <input v-model="search" type="text" placeholder="Cari artikel, game, review..."
              class="w-full bg-game-dark-2 border border-game-border-dark rounded-xl pl-12 pr-4 py-3.5 text-sm text-game-on-dark placeholder-game-on-dark-2 focus:border-game-yellow focus:ring-1 focus:ring-game-yellow/30 outline-none transition-all duration-300" />
          </div>
        </div>
        <!-- Pixel art decoration (pertahankan yang sudah kamu buat) -->
        <div class="hidden md:flex relative w-full justify-end items-center pointer-events-none h-80">
          <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff0a_1px,transparent_1px),linear-gradient(to_bottom,#ffffff0a_1px,transparent_1px)] bg-[size:2rem_2rem] [mask-image:radial-gradient(ellipse_80%_80%_at_50%_50%,#000_20%,transparent_100%)]"></div>
          <div class="relative z-10 w-64 h-48 animate-[bounce_4s_ease-in-out_infinite] drop-shadow-[0_15px_25px_rgba(232,208,0,0.25)]">
            <svg viewBox="0 0 20 14" class="w-full h-full" shape-rendering="crispEdges" xmlns="http://www.w3.org/2000/svg">
              <path fill="#e8d000" d="M3 1h14v1h2v6h-1v2h-1v2h-3v1H6v-1H3v-2H2V9H1V2h2V1z"/>
              <path fill="#23252b" d="M3 2h14v6h-1v2h-1v1h-2v-1H7v1H5V9H4V8H3V2z"/>
              <path fill="#a8a5a0" d="M6 4h2v1h1v2H8v1H6V7H5V5h1V4z"/>
              <rect x="13" y="6" width="2" height="2" fill="#e8d000"/>
              <rect x="15" y="4" width="2" height="2" fill="#e04040"/>
              <rect x="9" y="7" width="1" height="1" fill="#a8a5a0"/>
              <rect x="11" y="7" width="1" height="1" fill="#a8a5a0"/>
            </svg>
          </div>
          <div class="absolute top-4 right-8 w-12 h-12 animate-[bounce_3s_ease-in-out_infinite_0.5s] drop-shadow-[0_5px_15px_rgba(224,64,64,0.4)] rotate-12">
            <svg viewBox="0 0 9 8" class="w-full h-full" shape-rendering="crispEdges" xmlns="http://www.w3.org/2000/svg">
              <rect x="1" y="1" width="2" height="1" fill="#e04040"/><rect x="6" y="1" width="2" height="1" fill="#e04040"/><rect x="0" y="2" width="9" height="2" fill="#e04040"/><rect x="1" y="4" width="7" height="1" fill="#e04040"/><rect x="2" y="5" width="5" height="1" fill="#e04040"/><rect x="3" y="6" width="3" height="1" fill="#e04040"/><rect x="4" y="7" width="1" height="1" fill="#e04040"/>
            </svg>
          </div>
          <div class="absolute bottom-6 left-16 w-10 h-10 animate-[bounce_3.5s_ease-in-out_infinite_1s] drop-shadow-[0_5px_15px_rgba(232,208,0,0.4)] -rotate-12">
            <svg viewBox="0 0 7 7" class="w-full h-full" shape-rendering="crispEdges" xmlns="http://www.w3.org/2000/svg">
              <rect x="3" y="0" width="1" height="1" fill="#e8d000"/><rect x="2" y="1" width="3" height="1" fill="#e8d000"/><rect x="1" y="2" width="5" height="1" fill="#e8d000"/><rect x="0" y="3" width="7" height="1" fill="#e8d000"/><rect x="1" y="4" width="5" height="1" fill="#e8d000"/><rect x="2" y="5" width="3" height="1" fill="#e8d000"/><rect x="3" y="6" width="1" height="1" fill="#e8d000"/>
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Stats bar -->
    <div class="bg-game-dark border-b border-game-border-dark">
      <div class="max-w-7xl mx-auto px-5 py-3 flex items-center gap-6 overflow-x-auto">
        <span class="text-xs text-game-on-dark-2 shrink-0">
          <span class="text-game-yellow font-semibold">{{ articles.total }}</span> artikel tersedia
        </span>
        <div class="w-px h-4 bg-game-border-dark shrink-0"></div>
        <div class="flex items-center gap-2 overflow-x-auto">
          <span v-for="cat in categories" :key="cat.id"
            class="text-xs text-game-on-dark-2 shrink-0 flex items-center gap-1">
            <span class="w-2 h-2 rounded-full shrink-0" :style="{ background: cat.color }"></span>
            {{ cat.name }}
          </span>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <!-- Main content — ganti seluruh div ini -->
<div class="relative">
  <!-- Gradient transition dari dark ke light -->
  <div class="h-16 bg-gradient-to-b from-game-dark to-game-light"></div>

  <div class="bg-game-light relative">
    <!-- Pattern background lebih subtle -->
    <div class="absolute inset-0 bg-[radial-gradient(#c8c4bf_1px,transparent_1px)] [background-size:20px_20px] opacity-50 pointer-events-none"></div>

    <!-- Accent blur kanan -->
    <div class="absolute top-0 right-0 w-96 h-96 rounded-full pointer-events-none"
      style="background: radial-gradient(circle, rgba(232,208,0,0.06) 0%, transparent 70%)"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 rounded-full pointer-events-none"
      style="background: radial-gradient(circle, rgba(224,64,64,0.04) 0%, transparent 70%)"></div>

    <div class="max-w-7xl mx-auto px-5 pb-12 relative z-10">

      <!-- Filter bar -->
      <div class="bg-white/90 backdrop-blur-sm border border-game-border rounded-xl px-4 py-3 mb-5 flex flex-wrap items-center gap-3 shadow-sm -translate-y-5">
        <div class="flex items-center gap-2 flex-wrap flex-1">
          <FunnelIcon class="w-4 h-4 text-game-muted shrink-0" />
          <button @click="setCategory('')"
            :class="activeCategory === '' ? 'bg-game-yellow text-game-dark font-semibold shadow-sm' : 'text-game-text-2 hover:bg-game-light'"
            class="text-xs px-3 py-1.5 rounded-lg transition-all duration-200 active:scale-95">
            Semua
          </button>
          <button v-for="cat in categories" :key="cat.id" @click="setCategory(cat.slug)"
            :class="activeCategory === cat.slug ? 'font-semibold shadow-sm' : 'hover:-translate-y-0.5'"
            :style="activeCategory === cat.slug
              ? { background: cat.color, color: '#1a1b1f' }
              : { color: cat.color }"
            class="text-xs px-3 py-1.5 rounded-lg border border-current/20 hover:border-current/50 transition-all duration-200 active:scale-95">
            {{ cat.name }}
          </button>
        </div>
        <button v-if="isFiltered" @click="search=''; activeCategory=''; activeTag=''"
          class="text-xs text-game-muted hover:text-game-danger transition-colors shrink-0">
          Reset ×
        </button>
      </div>

      <!-- Tags -->
      <div class="flex flex-wrap gap-1.5 mb-7">
        <TagIcon class="w-3.5 h-3.5 text-game-muted self-center shrink-0" />
        <button v-for="tag in tags" :key="tag.id" @click="setTag(tag.slug)"
          :class="activeTag === tag.slug
            ? 'bg-game-dark text-game-on-dark border-game-dark font-medium'
            : 'bg-white/80 border-game-border text-game-muted hover:border-game-yellow/50 hover:text-game-text-2'"
          class="text-xs px-2.5 py-1 rounded-full border transition-all duration-200 backdrop-blur-sm">
          #{{ tag.name }}
        </button>
      </div>

      <!-- Section header -->
      <div class="flex items-center justify-between mb-5">
        <div class="flex items-center gap-2">
          <FireIcon class="w-4 h-4 text-game-orange" />
          <h2 class="text-sm font-semibold text-game-text">
            {{ isFiltered ? 'Hasil pencarian' : 'Artikel Terbaru' }}
          </h2>
          <span class="text-xs text-game-muted bg-white border border-game-border px-2 py-0.5 rounded-full shadow-sm">
            {{ articles.total }}
          </span>
        </div>
      </div>

      <!-- Grid -->
      <div v-if="articles.data.length"
        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 animate-slide-up">
        <ArticleCard v-for="article in articles.data" :key="article.id" :article="article" />
      </div>

      <div v-else class="text-center py-24 bg-white/60 backdrop-blur-sm rounded-xl border border-dashed border-game-border">
        <MagnifyingGlassIcon class="w-10 h-10 text-game-border mx-auto mb-3" />
        <p class="text-sm font-medium text-game-muted">Tidak ada artikel ditemukan.</p>
        <button @click="search=''; activeCategory=''; activeTag=''"
          class="mt-4 text-xs text-game-yellow-dark hover:underline">
          Hapus filter
        </button>
      </div>

      <!-- Pagination -->
      <div class="flex justify-center gap-1.5 mt-10">
        <component v-for="link in articles.links" :key="link.label"
          :is="link.url ? 'a' : 'span'" :href="link.url" v-html="link.label"
          :class="[
            'px-3.5 py-1.5 text-xs rounded-lg border transition-all duration-200 bg-white shadow-sm',
            link.active  ? 'bg-game-yellow text-game-dark border-game-yellow font-bold shadow-md' : 'border-game-border text-game-text-2 hover:border-game-yellow/50 hover:-translate-y-0.5',
            !link.url    ? 'opacity-40 cursor-default pointer-events-none' : 'cursor-pointer active:scale-95'
          ]"
        />
      </div>
    </div>
  </div>
</div>
  </AppLayout>
</template>