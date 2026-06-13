<script setup>
import { ref, computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import { CalendarDaysIcon, UserIcon, ChatBubbleLeftIcon, PuzzlePieceIcon } from '@heroicons/vue/24/outline'

const props = defineProps({ article: Object })

const imgError = ref(false)

const coverSrc = computed(() => {
  if (props.article.thumbnail) return `/storage/${props.article.thumbnail}`
  if (props.article.game?.cover_image) return `/storage/${props.article.game.cover_image}`
  return null
})
</script>

<template>
  <Link :href="`/artikel/${article.slug}`"
    class="group block bg-white border border-game-border rounded-xl overflow-hidden hover:-translate-y-1.5 hover:shadow-xl hover:shadow-black/10 hover:border-game-yellow/50 transition-all duration-300">

    <div class="aspect-video overflow-hidden relative">
      <img
        v-if="coverSrc && !imgError"
        :src="coverSrc"
        :alt="article.title"
        @error="imgError = true"
        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />

      <div v-else class="w-full h-full flex flex-col items-center justify-center relative overflow-hidden"
        :style="{ background: `linear-gradient(135deg, ${article.category?.color}18 0%, ${article.category?.color}08 100%)` }">
        <div class="absolute inset-0 bg-[radial-gradient(#00000008_1px,transparent_1px)] [background-size:16px_16px]"></div>
        <PuzzlePieceIcon class="w-8 h-8 relative z-10 transition-transform duration-300 group-hover:scale-110"
          :style="{ color: article.category?.color + '60' }" />
        <span class="text-xs mt-2 relative z-10 font-medium"
          :style="{ color: article.category?.color + '80' }">
          {{ article.game?.name ?? 'No image' }}
        </span>
      </div>

      <div class="absolute top-3 left-3 z-10">
        <span class="text-xs font-bold px-2.5 py-1 rounded uppercase tracking-wider backdrop-blur-sm"
          :style="{ background: article.category?.color + 'dd', color: '#1a1b1f' }">
          {{ article.category?.name }}
        </span>
      </div>
    </div>

    <div class="p-4">
      <div v-if="article.game" class="flex items-center gap-2 text-xs text-game-text-2 mb-3">
  <img
    v-if="article.game.cover_image"
    :src="`/storage/${article.game.cover_image}`"
    :alt="article.game.name"
    class="w-12 h-12 rounded-lg object-cover shrink-0 border border-game-border shadow-sm" />
  <PuzzlePieceIcon v-else class="w-12 h-12 shrink-0 text-game-muted" />
  <div class="flex flex-col gap-0.5 min-w-0">
    <span class="font-semibold text-game-text truncate">{{ article.game.name }}</span>
    <span v-if="article.game.genre" class="text-[10px] font-bold uppercase tracking-wider text-game-yellow">
      {{ article.game.genre }}
    </span>
  </div>
</div>

      <h3 class="font-semibold text-game-text text-sm leading-snug mb-2 line-clamp-2 group-hover:text-game-yellow-dark transition-colors duration-200">
        {{ article.title }}
      </h3>

      <p class="text-xs text-game-muted line-clamp-2 mb-4 leading-relaxed">{{ article.excerpt }}</p>

      <div class="flex items-center justify-between text-xs text-game-muted border-t border-game-border pt-3">
        <span class="flex items-center gap-1">
          <UserIcon class="w-3.5 h-3.5" />
          {{ article.user?.name }}
        </span>
        <div class="flex items-center gap-3">
          <span class="flex items-center gap-1">
            <CalendarDaysIcon class="w-3.5 h-3.5" />
            {{ new Date(article.published_at).toLocaleDateString('id-ID', { day:'numeric', month:'short' }) }}
          </span>
          <span class="flex items-center gap-1">
            <ChatBubbleLeftIcon class="w-3.5 h-3.5" />
            {{ article.comments_count ?? 0 }}
          </span>
        </div>
      </div>
    </div>
  </Link>
</template>