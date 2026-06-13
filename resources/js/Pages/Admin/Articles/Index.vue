<script setup>
import { ref, watch } from 'vue'
import { router, Link, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import { MagnifyingGlassIcon, PencilSquareIcon, TrashIcon, PlusIcon, EyeIcon } from '@heroicons/vue/24/outline'
import { useDebounceFn } from '@vueuse/core'
import { Head } from '@inertiajs/vue3'


const props = defineProps({ articles: Object, filters: Object })

const search   = ref(props.filters?.q || '')
const doSearch = useDebounceFn(() => {
  router.get('/admin/articles', { q: search.value || undefined }, { preserveState: true, replace: true })
}, 400)
watch(search, doSearch)

// Delete modal
const showModal    = ref(false)
const deleteTarget = ref(null)

function confirmDelete(article) {
  deleteTarget.value = article
  showModal.value    = true
}
function handleDelete() {
  router.delete(`/admin/articles/${deleteTarget.value.id}`, {
    onSuccess: () => { showModal.value = false; deleteTarget.value = null }
  })
}
</script>

<template>
  <Head title="Manajemen Artikel" />
  <AdminLayout>
    <template #title>Manajemen Artikel</template>

    <!-- Toolbar -->
    <div class="flex items-center justify-between gap-4 mb-5">
      <div class="relative">
        <MagnifyingGlassIcon class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-game-muted" />
        <input v-model="search" type="text" placeholder="Cari artikel..."
          class="bg-white border border-game-border rounded-lg pl-10 pr-4 py-2 text-sm text-game-text placeholder-game-muted focus:border-game-yellow focus:ring-0 outline-none transition-colors w-72" />
      </div>
      <Link href="/admin/articles/create"
        class="flex items-center gap-2 bg-game-yellow text-game-dark text-sm font-semibold px-4 py-2 rounded-lg hover:bg-game-yellow-dark transition-all duration-200 active:scale-95">
        <PlusIcon class="w-4 h-4" />
        Artikel Baru
      </Link>
    </div>

    <!-- Table -->
    <div class="bg-white border border-game-border rounded-xl overflow-hidden shadow-sm">
      <table class="w-full text-sm">
        <thead>
          <tr class="border-b border-game-border bg-game-light">
            <th class="px-5 py-3 text-left text-xs font-semibold text-game-muted uppercase tracking-wide">Judul</th>
            <th class="px-4 py-3 text-left text-xs font-semibold text-game-muted uppercase tracking-wide">Kategori</th>
            <th class="px-4 py-3 text-left text-xs font-semibold text-game-muted uppercase tracking-wide">Game</th>
            <th class="px-4 py-3 text-left text-xs font-semibold text-game-muted uppercase tracking-wide">Status</th>
            <th class="px-4 py-3 text-left text-xs font-semibold text-game-muted uppercase tracking-wide">Tanggal</th>
            <th class="px-4 py-3 text-right text-xs font-semibold text-game-muted uppercase tracking-wide">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-game-border">
          <tr v-for="article in articles.data" :key="article.id"
            class="hover:bg-game-light/60 transition-colors duration-150 group">
            <td class="px-5 py-3.5">
              <p class="font-medium text-game-text line-clamp-1 max-w-xs">{{ article.title }}</p>
              <p class="text-xs text-game-muted mt-0.5">{{ article.user?.name }}</p>
            </td>
            <td class="px-4 py-3.5">
              <span class="text-xs font-medium px-2.5 py-1 rounded-full"
                :style="{ background: article.category?.color+'22', color: article.category?.color }">
                {{ article.category?.name }}
              </span>
            </td>
            <td class="px-4 py-3.5 text-sm text-game-text-2">{{ article.game?.name ?? '—' }}</td>
            <td class="px-4 py-3.5">
              <span :class="article.is_published
                  ? 'bg-game-green/10 text-game-green border-game-green/25'
                  : 'bg-game-muted/10 text-game-muted border-game-border'"
                class="text-xs font-medium px-2.5 py-1 rounded-full border">
                {{ article.is_published ? 'Published' : 'Draft' }}
              </span>
            </td>
            <td class="px-4 py-3.5 text-xs text-game-muted">
              {{ article.published_at ? new Date(article.published_at).toLocaleDateString('id-ID') : '—' }}
            </td>
            <td class="px-4 py-3.5">
              <div class="flex items-center justify-end gap-1">
                <Link :href="`/artikel/${article.slug}`" target="_blank"
                  class="p-1.5 rounded-lg text-game-muted hover:bg-game-light hover:text-game-text transition-all duration-150"
                  title="Lihat artikel">
                  <EyeIcon class="w-4 h-4" />
                </Link>
                <Link :href="`/admin/articles/${article.id}/edit`"
                  class="p-1.5 rounded-lg text-game-text-2 hover:bg-game-yellow/10 hover:text-game-yellow-dark transition-all duration-150"
                  title="Edit">
                  <PencilSquareIcon class="w-4 h-4" />
                </Link>
                <button @click="confirmDelete(article)"
                  class="p-1.5 rounded-lg text-game-muted hover:bg-game-danger/10 hover:text-game-danger transition-all duration-150"
                  title="Hapus">
                  <TrashIcon class="w-4 h-4" />
                </button>
              </div>
            </td>
          </tr>
          <tr v-if="!articles.data.length">
            <td colspan="6" class="px-5 py-16 text-center">
              <MagnifyingGlassIcon class="w-8 h-8 text-game-border mx-auto mb-2" />
              <p class="text-sm text-game-muted">Belum ada artikel.</p>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="flex justify-center gap-1.5 mt-6">
      <component v-for="link in articles.links" :key="link.label"
        :is="link.url ? 'a' : 'span'" :href="link.url" v-html="link.label"
        :class="[
          'px-3 py-1.5 text-xs rounded-lg border transition-all duration-150',
          link.active  ? 'bg-game-yellow text-game-dark border-game-yellow font-semibold' : 'bg-white border-game-border text-game-text-2 hover:border-game-yellow/50',
          !link.url    ? 'opacity-40 cursor-default pointer-events-none' : 'cursor-pointer active:scale-95'
        ]"
      />
    </div>

    <!-- Delete modal -->
    <ConfirmModal
      :show="showModal"
      :message="`Hapus artikel &quot;${deleteTarget?.title}&quot;? Data tidak bisa dikembalikan.`"
      @confirm="handleDelete"
      @cancel="showModal = false"
    />
  </AdminLayout>
</template>