<script setup>
import { Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import {
  DocumentTextIcon, CheckCircleIcon, PencilIcon,
  UsersIcon, ChatBubbleLeftIcon, HandThumbUpIcon,
  PlusIcon, ArrowRightIcon, PuzzlePieceIcon,
} from '@heroicons/vue/24/outline'
import { Head } from '@inertiajs/vue3'

const props = defineProps({ stats: Object, recent: Array })

const statCards = [
  { label: 'Total Artikel',  value: props.stats.articles,  icon: DocumentTextIcon, color: 'bg-game-yellow/10 text-game-yellow-dark' },
  { label: 'Published',      value: props.stats.published, icon: CheckCircleIcon,  color: 'bg-game-green/10 text-game-green' },
  { label: 'Draft',          value: props.stats.drafts,    icon: PencilIcon,       color: 'bg-game-muted/10 text-game-muted' },
  { label: 'Total User',     value: props.stats.users,     icon: UsersIcon,        color: 'bg-blue-50 text-blue-500' },
  { label: 'Komentar',       value: props.stats.comments,  icon: ChatBubbleLeftIcon, color: 'bg-purple-50 text-purple-500' },
  { label: 'Likes',          value: props.stats.likes,     icon: HandThumbUpIcon,  color: 'bg-game-danger/10 text-game-danger' },
]
</script>

<template>
  <Head title="Dashboard" />
  <AdminLayout>
    <template #title>Dashboard</template>

    <!-- Welcome -->
    <div class="bg-game-dark rounded-xl p-6 mb-6 relative overflow-hidden">
      <div class="absolute right-0 top-0 w-48 h-full opacity-10"
        style="background: radial-gradient(circle at right, #e8d000 0%, transparent 70%)"></div>
      <div class="relative z-10">
        <p class="text-xs text-game-on-dark-2 mb-1 uppercase tracking-wider font-medium">Admin Panel</p>
        <h2 class="text-xl font-bold text-game-on-dark mb-3">Selamat datang di Gamefy</h2>
        <div class="flex gap-3">
          <Link href="/admin/articles/create"
            class="flex items-center gap-2 bg-game-yellow text-game-dark text-xs font-bold px-3 py-2 rounded-lg hover:bg-game-yellow-dark transition-all active:scale-95">
            <PlusIcon class="w-3.5 h-3.5" />
            Tulis Artikel
          </Link>
          <Link href="/admin/articles"
            class="flex items-center gap-2 bg-white/10 text-game-on-dark text-xs font-medium px-3 py-2 rounded-lg hover:bg-white/20 transition-all border border-white/10">
            Kelola Artikel
            <ArrowRightIcon class="w-3.5 h-3.5" />
          </Link>
        </div>
      </div>
    </div>

    <!-- Stats grid -->
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
      <div v-for="card in statCards" :key="card.label"
        class="bg-white border border-game-border rounded-xl p-4 shadow-sm">
        <div class="flex items-start justify-between mb-3">
          <div :class="card.color" class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0">
            <component :is="card.icon" class="w-4.5 h-4.5" />
          </div>
        </div>
        <p class="text-2xl font-bold text-game-text">{{ card.value.toLocaleString() }}</p>
        <p class="text-xs text-game-muted mt-0.5">{{ card.label }}</p>
      </div>
    </div>

    <!-- Recent articles -->
    <div class="bg-white border border-game-border rounded-xl overflow-hidden shadow-sm">
      <div class="px-5 py-4 border-b border-game-border flex items-center justify-between">
        <div class="flex items-center gap-2">
          <div class="w-1 h-4 bg-game-yellow rounded-full"></div>
          <h3 class="text-sm font-semibold text-game-text">Artikel Terbaru</h3>
        </div>
        <Link href="/admin/articles"
          class="text-xs text-game-yellow-dark hover:underline flex items-center gap-1">
          Lihat semua
          <ArrowRightIcon class="w-3 h-3" />
        </Link>
      </div>
      <div class="divide-y divide-game-border">
        <Link v-for="article in recent" :key="article.id"
          :href="`/admin/articles/${article.id}/edit`"
          class="flex items-center gap-4 px-5 py-3.5 hover:bg-game-light transition-colors group">
          <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
            :style="{ background: article.category?.color + '22' }">
            <PuzzlePieceIcon class="w-4 h-4" :style="{ color: article.category?.color }" />
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-medium text-game-text line-clamp-1 group-hover:text-game-yellow-dark transition-colors">
              {{ article.title }}
            </p>
            <p class="text-xs text-game-muted mt-0.5">
              {{ article.user?.name }} ·
              {{ new Date(article.created_at).toLocaleDateString('id-ID', { day:'numeric', month:'short' }) }}
            </p>
          </div>
          <span :class="article.is_published
              ? 'bg-game-green/10 text-game-green border-game-green/25'
              : 'bg-game-muted/10 text-game-muted border-game-border'"
            class="text-xs px-2 py-0.5 rounded-full border shrink-0">
            {{ article.is_published ? 'Published' : 'Draft' }}
          </span>
        </Link>
        <div v-if="!recent.length" class="px-5 py-10 text-center">
          <DocumentTextIcon class="w-8 h-8 text-game-border mx-auto mb-2" />
          <p class="text-sm text-game-muted">Belum ada artikel.</p>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>