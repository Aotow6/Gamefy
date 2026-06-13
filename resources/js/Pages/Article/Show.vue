<script setup>
import { useForm, Link, usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { openAuthModal } from '@/modalState.js'
import {
  UserIcon, CalendarDaysIcon, ChatBubbleLeftIcon,
  HandThumbUpIcon, PuzzlePieceIcon, ChevronRightIcon,
  PaperAirplaneIcon, ClockIcon, FireIcon, TagIcon
} from '@heroicons/vue/24/outline'
import { HandThumbUpIcon as HandThumbUpSolid } from '@heroicons/vue/24/solid'
import { Head } from '@inertiajs/vue3'


const props = defineProps({
  article:      Object,
  likedByMe:    Boolean,
  related:      Array,
  latest:       Array,
  sameCategory: Array,
})

const page = usePage()
const user = page.props.auth?.user

const commentForm = useForm({ body: '' })
function submitComment() {
  commentForm.post(`/artikel/${props.article.id}/comments`, {
    preserveScroll: true, 
    only: ['article'],    
    onSuccess: () => commentForm.reset(),
  })
}
const likeForm = useForm({})
function toggleLike() {
  if (!user) return
  likeForm.post(`/artikel/${props.article.id}/like`, {
    preserveScroll: true, 
    only: ['article', 'likedByMe'], 
  })
}
</script>

<template>
  <Head :title="article.title" />
  <AppLayout>

    <div class="bg-gradient-to-b from-game-dark via-game-dark to-transparent pb-6 pt-8">
      <div class="max-w-6xl mx-auto px-5">
        <nav class="flex items-center gap-1.5 text-xs text-game-on-dark-2 mb-4">
          <Link href="/" class="hover:text-game-yellow transition-colors">Home</Link>
          <ChevronRightIcon class="w-3 h-3" />
          <Link :href="`/?category=${article.category?.slug}`"
            :style="{ color: article.category?.color }" class="font-medium hover:underline">
            {{ article.category?.name }}
          </Link>
          <ChevronRightIcon class="w-3 h-3" />
          <span class="text-game-on-dark-2 truncate max-w-xs">{{ article.title }}</span>
        </nav>

        <div class="flex flex-wrap items-center gap-2 mb-4">
          <span class="text-xs font-bold px-2.5 py-1 rounded uppercase tracking-wider"
            :style="{ background: article.category?.color, color: '#1a1b1f' }">
            {{ article.category?.name }}
          </span>
          
          <span v-if="article.game" class="flex items-center gap-1.5 text-xs font-medium text-game-on-dark-2 bg-white/10 border border-white/10 px-2.5 py-1 rounded backdrop-blur-sm">
  <img
    v-if="article.game.cover_image"
    :src="`/storage/${article.game.cover_image}`"
    :alt="article.game.name"
    class="w-12 h-12 rounded object-cover shrink-0" />
  <PuzzlePieceIcon v-else class="w-3.5 h-3.5" />
  {{ article.game.name }}
            <template v-if="article.game.genre">
              <span class="w-px h-3 bg-white/20 mx-0.5"></span>
              <span class="text-game-yellow font-bold uppercase tracking-wider text-[10px]">{{ article.game.genre }}</span>
            </template>
          </span>
          
          <span v-for="tag in article.tags" :key="tag.id"
            class="text-xs text-game-on-dark-2 border border-white/10 px-2.5 py-1 rounded-full bg-white/5">
            #{{ tag.name }}
          </span>
        </div>

        <h1 class="text-2xl md:text-3xl font-bold text-game-on-dark leading-snug mb-4 max-w-3xl">
          {{ article.title }}
        </h1>

        <div class="flex flex-wrap items-center gap-5 text-sm text-game-yellow font-bold drop-shadow-sm">
          <span class="flex items-center gap-1.5">
            <UserIcon class="w-4 h-4" />
            {{ article.user?.name }}
          </span>
          <span class="flex items-center gap-1.5">
            <CalendarDaysIcon class="w-4 h-4" />
            {{ new Date(article.published_at).toLocaleDateString('id-ID', { dateStyle: 'long' }) }}
          </span>
          <span class="flex items-center gap-1.5">
            <ChatBubbleLeftIcon class="w-4 h-4" />
            {{ article.comments?.length }} komentar 
          </span>
        </div>
      </div>
    </div>

    <div class="bg-game-light relative">
      <div class="absolute inset-0 bg-[radial-gradient(#c8c4bf_1px,transparent_1px)] [background-size:20px_20px] opacity-40 pointer-events-none"></div>

      <div class="max-w-6xl mx-auto px-5 py-8 relative z-10">
        <div class="flex flex-col lg:flex-row gap-8 items-start">

          <div class="flex-1 min-w-0 w-full">

            <img v-if="article.thumbnail"
              :src="`/storage/${article.thumbnail}`" :alt="article.title"
              class="w-full rounded-xl object-cover max-h-96 mb-6 border border-game-border shadow-lg" />

            <div class="bg-white border border-game-border rounded-xl p-6 md:p-8 shadow-sm mb-6">
              <div class="prose prose-sm max-w-none
                prose-headings:text-game-text prose-headings:font-bold
                prose-p:text-game-text-2 prose-p:leading-relaxed
                prose-strong:text-game-text
                prose-blockquote:border-l-4 prose-blockquote:border-game-yellow prose-blockquote:bg-game-yellow/5 prose-blockquote:py-1 prose-blockquote:not-italic
                prose-img:rounded-xl prose-img:mx-auto prose-img:my-6 prose-img:border prose-img:border-game-border
                prose-a:text-game-yellow-dark prose-a:no-underline hover:prose-a:underline
                prose-li:text-game-text-2 prose-code:bg-game-light prose-code:rounded prose-code:px-1.5 prose-code:text-game-text"
                v-html="article.content" />
            </div>

            <div class="bg-white border border-game-border rounded-xl px-5 py-4 flex items-center gap-4 mb-6 shadow-sm">
              <button @click="toggleLike"
  :disabled="likeForm.processing"
  :class="[
    likeForm.processing ? 'opacity-50 cursor-wait' : '',
    likedByMe
      ? 'bg-game-orange/10 border-game-orange text-game-orange'
      : 'border-game-border text-game-text-2 hover:border-game-orange/50 hover:text-game-orange'
  ]"
  class="flex items-center gap-2 px-4 py-2 rounded-lg border text-sm font-medium transition-all duration-200 active:scale-95">
  
  <component :is="likedByMe ? HandThumbUpSolid : HandThumbUpIcon" class="w-4 h-4" />
  
  {{ likedByMe ? 'Liked' : 'Like' }}
  
  <span class="bg-game-light border border-game-border text-xs px-1.5 py-0.5 rounded-full">
    {{ article.likes?.length }}
  </span>
</button>

              <p v-if="!user" class="text-xs text-game-muted">
                <button @click="openAuthModal('login')" class="text-game-yellow-dark font-semibold hover:underline">Login</button>
                untuk like & komentar
              </p>
            </div>

            <div class="bg-white border border-game-border rounded-xl p-6 shadow-sm mb-8">
              <h2 class="text-sm font-bold text-game-text mb-5 flex items-center gap-2">
                <ChatBubbleLeftIcon class="w-4 h-4 text-game-muted" />
                Komentar
                <span class="text-game-muted font-normal text-xs bg-game-light border border-game-border px-2 py-0.5 rounded-full">
                  {{ article.comments?.length }}
                </span>
              </h2>

              <form v-if="user" @submit.prevent="submitComment" class="mb-5">
                <textarea v-model="commentForm.body" rows="3" placeholder="Tulis komentar..."
                  class="w-full bg-game-light border border-game-border rounded-xl px-4 py-3 text-sm text-game-text placeholder-game-muted focus:border-game-yellow focus:bg-white outline-none resize-none transition-all mb-2" />
                <button type="submit" :disabled="commentForm.processing || !commentForm.body"
                  class="flex items-center gap-2 bg-game-yellow text-game-dark text-xs font-bold px-4 py-2 rounded-lg hover:bg-game-yellow-dark transition-all duration-200 active:scale-95 disabled:opacity-50">
                  <PaperAirplaneIcon class="w-3.5 h-3.5" />
                  Kirim Komentar
                </button>
              </form>

              <div class="space-y-3">
                <div v-for="comment in article.comments" :key="comment.id"
                  class="bg-game-light border border-game-border rounded-xl px-4 py-3.5">
                  <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-semibold text-game-yellow-dark">{{ comment.user?.name }}</span>
                    <span class="text-xs text-game-muted">
                      {{ new Date(comment.created_at).toLocaleDateString('id-ID', { day:'numeric', month:'short', year:'numeric' }) }}
                    </span>
                  </div>
                  <p class="text-sm text-game-text-2 leading-relaxed">{{ comment.body }}</p>
                </div>
                <div v-if="!article.comments?.length" class="text-center py-6 text-xs text-game-muted">
                  Belum ada komentar. Jadilah yang pertama!
                </div>
              </div>
            </div>

            <div v-if="related?.length" class="bg-white border border-game-border rounded-xl p-5 shadow-sm">
              <h2 class="text-sm font-bold text-game-text mb-4 flex items-center gap-2 uppercase tracking-wide">
                <PuzzlePieceIcon class="w-4 h-4 text-game-muted" />
                Artikel Terkait
                <span v-if="article.game" class="text-[10px] font-bold text-game-yellow bg-game-yellow/10 border border-game-yellow/20 px-2 py-0.5 rounded uppercase ml-1">
                  {{ article.game.name }} & {{ article.game.genre || 'Genre Lain' }}
                </span>
              </h2>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <Link v-for="rel in related" :key="rel.id" :href="`/artikel/${rel.slug}`"
                  class="flex gap-3 p-3 rounded-xl border border-game-border hover:border-game-yellow hover:bg-game-light transition-all duration-200 group">
                  <div class="w-16 h-16 rounded-lg overflow-hidden shrink-0 bg-game-light border border-game-border relative">
                    <img v-if="rel.thumbnail" :src="`/storage/${rel.thumbnail}`" :alt="rel.title"
                      class="w-full h-full object-cover" />
                    <div v-else class="w-full h-full flex items-center justify-center"
                      :style="{ background: rel.category?.color + '18' }">
                      <PuzzlePieceIcon class="w-6 h-6" :style="{ color: rel.category?.color + '80' }" />
                    </div>
                  </div>
                  <div class="flex-1 min-w-0 flex flex-col justify-center">
                    <p class="text-xs font-bold text-game-text line-clamp-2 group-hover:text-game-yellow-dark transition-colors mb-1 leading-snug">
                      {{ rel.title }}
                    </p>
                    <div class="flex items-center gap-1.5">
                      <span class="text-[10px] text-game-muted font-medium bg-white border border-game-border px-1.5 py-0.5 rounded">{{ rel.game?.name || 'Multi-Game' }}</span>
                    </div>
                  </div>
                </Link>
              </div>
            </div>
          </div>

          <aside class="w-full lg:w-72 shrink-0 space-y-4 lg:sticky lg:top-20 self-start">

            <div v-if="sameCategory?.length" class="bg-white border border-game-border rounded-xl overflow-hidden shadow-sm">
              <div class="px-4 py-3 flex items-center gap-2 border-b border-game-border"
                :style="{ background: article.category?.color + '18' }">
                <FireIcon class="w-4 h-4" :style="{ color: article.category?.color }" />
                <h3 class="text-xs font-bold uppercase tracking-wide" :style="{ color: article.category?.color }">
                  {{ article.category?.name }} Lainnya
                </h3>
              </div>
              <div class="divide-y divide-game-border">
                <Link v-for="item in sameCategory" :key="item.id" :href="`/artikel/${item.slug}`"
                  class="flex gap-3 p-3 hover:bg-game-light transition-colors duration-150 group">
                  <div class="flex-1 min-w-0">
                    <p class="text-xs font-semibold text-game-text line-clamp-2 group-hover:text-game-yellow-dark transition-colors leading-snug">
                      {{ item.title }}
                    </p>
                    <p class="text-[10px] text-game-muted mt-1 font-medium">{{ item.user?.name }}</p>
                  </div>
                </Link>
              </div>
            </div>

            <div class="bg-white border border-game-border rounded-xl overflow-hidden shadow-sm">
              <div class="bg-game-dark px-4 py-3 flex items-center gap-2 border-b border-game-border-dark">
                <ClockIcon class="w-4 h-4 text-game-yellow" />
                <h3 class="text-xs font-bold text-game-yellow uppercase tracking-wide">Terbaru di Gamefy</h3>
              </div>
              <div class="divide-y divide-game-border">
                <Link v-for="item in latest" :key="item.id" :href="`/artikel/${item.slug}`"
                  class="flex gap-3 p-3 hover:bg-game-light transition-colors duration-150 group">
                  <div class="flex-1 min-w-0">
                    <p class="text-xs font-semibold text-game-text line-clamp-2 group-hover:text-game-yellow-dark transition-colors leading-snug">
                      {{ item.title }}
                    </p>
                    <div class="flex items-center gap-2 mt-1">
                      <span class="text-[9px] font-bold uppercase tracking-wider px-1.5 py-0.5 rounded" :style="{ color: item.category?.color, border: `1px solid ${item.category?.color}50`, background: `${item.category?.color}10` }">
                        {{ item.category?.name }}
                      </span>
                      <p class="text-[10px] text-game-muted font-medium">
                        {{ new Date(item.published_at).toLocaleDateString('id-ID', { day:'numeric', month:'short' }) }}
                      </p>
                    </div>
                  </div>
                </Link>
              </div>
            </div>

            <div class="bg-white border border-game-border rounded-xl p-4 shadow-sm">
              <h3 class="text-xs font-bold text-game-text uppercase tracking-wide mb-3 flex items-center gap-1.5">
                <TagIcon class="w-4 h-4 text-game-muted" /> Tags Artikel
              </h3>
              <div class="flex flex-wrap gap-1.5">
                <Link v-for="tag in article.tags" :key="tag.id" :href="`/?tag=${tag.slug}`"
                  class="text-xs font-medium text-game-text-2 border border-game-border px-2.5 py-1 rounded-md hover:border-game-yellow hover:text-game-yellow-dark hover:bg-game-yellow/5 transition-all">
                  #{{ tag.name }}
                </Link>
              </div>
            </div>
          </aside>
        </div>
      </div>
    </div>
  </AppLayout>
</template>