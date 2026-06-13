<script setup>
import { computed, ref } from 'vue'
import { useForm, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import TipTapEditor from '@/Components/TipTapEditor.vue'
import { PhotoIcon, ArrowLeftIcon } from '@heroicons/vue/24/outline'
import { onBeforeUnmount } from 'vue'
import { router } from '@inertiajs/vue3'
import { Head } from '@inertiajs/vue3'


router.on('before', (event) => {
    if (!isSaving.value && event.detail.visit.url.pathname !== window.location.pathname) {
        navigator.sendBeacon('/admin/discard-uploads', new Blob(
            [JSON.stringify({ _token: document.querySelector('meta[name=csrf-token]')?.content })],
            { type: 'application/json' }
        ))
    }
})

const props = defineProps({
  article:    Object,
  categories: Array,
  games:      Array,
  tags:       Array,
})

const isEdit = computed(() => !!props.article)
const thumbnailPreview = ref(props.article?.thumbnail ? `/storage/${props.article.thumbnail}` : null)

const form = useForm({
  title:        props.article?.title        || '',
  excerpt:      props.article?.excerpt      || '',
  content:      props.article?.content      || '',
  category_id:  props.article?.category_id  || '',
  game_id:      props.article?.game_id      || '',
  thumbnail:    null,
  is_published: props.article?.is_published ?? false,
  tags:         props.article?.tags?.map(t => t.id) || [],
})

function onThumbnailChange(e) {
  const file = e.target.files?.[0]
  if (!file) return
  form.thumbnail = file
  thumbnailPreview.value = URL.createObjectURL(file)
}

function toggleTag(id) {
  const idx = form.tags.indexOf(id)
  if (idx === -1) form.tags.push(id)
  else form.tags.splice(idx, 1)
}

const isSaving = ref(false)

function submit() {
  isSaving.value = true
  if (isEdit.value) {
    form.transform(data => ({ ...data, _method: 'PUT' }))
      .post(`/admin/articles/${props.article.id}`, { forceFormData: true })
  } else {
    form.post('/admin/articles', { forceFormData: true })
  }
}
</script>

<template>
  <Head :title="isEdit ? 'Edit Artikel' : 'Buat Artikel Baru'" />
  <AdminLayout>
    <template #title>{{ isEdit ? 'Edit Artikel' : 'Buat Artikel Baru' }}</template>

    <form @submit.prevent="submit">
      <div class="flex gap-6 items-start">

        <!-- Left: main content -->
        <div class="flex-1 min-w-0 space-y-5">

          <div class="bg-white border border-game-border rounded-xl p-5 shadow-sm space-y-4">
            <!-- Title -->
            <div>
              <label class="block text-xs font-medium text-game-text-2 mb-1.5">Judul Artikel</label>
              <input v-model="form.title" type="text" placeholder="Tulis judul artikel yang menarik..."
                class="w-full bg-game-light border border-game-border rounded-lg px-4 py-2.5 text-sm text-game-text placeholder-game-muted focus:border-game-yellow focus:bg-white outline-none transition-colors" />
              <p v-if="form.errors.title" class="text-game-danger text-xs mt-1">{{ form.errors.title }}</p>
            </div>

            <!-- Excerpt -->
            <div>
              <label class="block text-xs font-medium text-game-text-2 mb-1.5">
                Excerpt
                <span class="text-game-muted font-normal ml-1">— ringkasan singkat (tampil di card)</span>
              </label>
              <textarea v-model="form.excerpt" rows="2"
                placeholder="Ringkasan artikel dalam 1-2 kalimat..."
                class="w-full bg-game-light border border-game-border rounded-lg px-4 py-2.5 text-sm text-game-text placeholder-game-muted focus:border-game-yellow focus:bg-white outline-none resize-none transition-colors" />
            </div>
          </div>

          <!-- Editor -->
          <div class="bg-white border border-game-border rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3 border-b border-game-border bg-game-light">
              <label class="text-xs font-medium text-game-text-2">Konten Artikel</label>
            </div>
            <div class="p-4">
              <TipTapEditor v-model="form.content" />
              <p v-if="form.errors.content" class="text-game-danger text-xs mt-2">{{ form.errors.content }}</p>
            </div>
          </div>
        </div>

        <!-- Right: sidebar -->
        <div class="w-60 shrink-0 space-y-4">

          <!-- Publish -->
          <div class="bg-white border border-game-border rounded-xl p-4 shadow-sm">
            <div class="flex items-center justify-between mb-4">
              <span class="text-xs font-semibold text-game-text">Status</span>
              <span :class="form.is_published ? 'bg-game-green/10 text-game-green' : 'bg-game-muted/10 text-game-muted'"
                class="text-xs px-2 py-0.5 rounded-full font-medium">
                {{ form.is_published ? 'Published' : 'Draft' }}
              </span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-xs text-game-text-2">Publish sekarang</span>
              <button type="button" @click="form.is_published = !form.is_published"
                :class="form.is_published ? 'bg-game-green' : 'bg-game-border'"
                class="relative w-10 h-5 rounded-full transition-colors duration-200">
                <span :class="form.is_published ? 'translate-x-5' : 'translate-x-1'"
                  class="absolute top-0.5 w-4 h-4 bg-white rounded-full transition-transform duration-200 shadow-sm block" />
              </button>
            </div>
            <div class="mt-4 space-y-2">
              <button type="submit" :disabled="form.processing"
                class="w-full bg-game-yellow text-game-dark text-sm font-bold py-2.5 rounded-lg hover:bg-game-yellow-dark transition-all duration-200 active:scale-95 disabled:opacity-50">
                {{ isEdit ? 'Simpan Perubahan' : 'Publish Artikel' }}
              </button>
              <Link href="/admin/articles"
                class="w-full flex items-center justify-center gap-1.5 text-xs text-game-text-2 border border-game-border py-2 rounded-lg hover:bg-game-light transition-all duration-200">
                <ArrowLeftIcon class="w-3.5 h-3.5" />
                Batal
              </Link>
            </div>
          </div>

          <!-- Thumbnail -->
          <div class="bg-white border border-game-border rounded-xl p-4 shadow-sm">
            <label class="block text-xs font-semibold text-game-text mb-3">Thumbnail</label>
            <label class="block cursor-pointer group">
              <div v-if="thumbnailPreview"
                class="w-full aspect-video rounded-lg overflow-hidden border border-game-border mb-2 relative">
                <img :src="thumbnailPreview" class="w-full h-full object-cover" />
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                  <PhotoIcon class="w-6 h-6 text-white" />
                </div>
              </div>
              <div v-else
                class="w-full aspect-video bg-game-light border-2 border-dashed border-game-border rounded-lg flex flex-col items-center justify-center gap-2 hover:border-game-yellow/50 hover:bg-game-yellow/5 transition-all">
                <PhotoIcon class="w-7 h-7 text-game-muted" />
                <span class="text-xs text-game-muted">Klik untuk upload</span>
                <span class="text-[10px] text-game-border">JPG / PNG / WebP</span>
              </div>
              <input type="file" accept="image/*" class="hidden" @change="onThumbnailChange" />
            </label>
          </div>

          <!-- Game -->
          <div class="bg-white border border-game-border rounded-xl p-4 shadow-sm">
            <label class="block text-xs font-semibold text-game-text mb-2">
              Game
              <span class="text-game-muted font-normal ml-1">(opsional)</span>
            </label>
            <select v-model="form.game_id"
              class="w-full bg-game-light border border-game-border rounded-lg px-3 py-2 text-sm text-game-text focus:border-game-yellow outline-none transition-colors">
              <option value="">— Pilih game —</option>
              <option v-for="game in games" :key="game.id" :value="game.id">{{ game.name }}</option>
            </select>
          </div>

          <!-- Category -->
          <div class="bg-white border border-game-border rounded-xl p-4 shadow-sm">
            <label class="block text-xs font-semibold text-game-text mb-2">Kategori</label>
            <select v-model="form.category_id"
              class="w-full bg-game-light border border-game-border rounded-lg px-3 py-2 text-sm text-game-text focus:border-game-yellow outline-none transition-colors">
              <option value="">— Pilih kategori —</option>
              <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
            </select>
            <p v-if="form.errors.category_id" class="text-game-danger text-xs mt-1">{{ form.errors.category_id }}</p>
          </div>

          <!-- Tags -->
          <div class="bg-white border border-game-border rounded-xl p-4 shadow-sm">
            <label class="block text-xs font-semibold text-game-text mb-3">Tags</label>
            <div class="flex flex-wrap gap-1.5">
              <button v-for="tag in tags" :key="tag.id" type="button" @click="toggleTag(tag.id)"
                :class="form.tags.includes(tag.id)
                  ? 'bg-game-yellow/15 border-game-yellow text-game-yellow-dark font-medium'
                  : 'border-game-border text-game-muted hover:border-game-yellow/40 hover:text-game-text-2'"
                class="text-xs px-2.5 py-1 rounded-full border transition-all duration-150">
                #{{ tag.name }}
              </button>
            </div>
          </div>

        </div>
      </div>
    </form>
  </AdminLayout>
</template>