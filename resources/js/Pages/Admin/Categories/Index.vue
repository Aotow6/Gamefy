<script setup>
import { ref } from 'vue'
import { useForm, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import { PencilSquareIcon, TrashIcon, PlusIcon, XMarkIcon, TagIcon } from '@heroicons/vue/24/outline'
import { Head } from '@inertiajs/vue3'


const props = defineProps({ categories: Array })

const form    = useForm({ name: '', color: '#e8d000', icon: '' })
const editing = ref(null)

const showModal    = ref(false)
const deleteTarget = ref(null)

function submit() {
  if (editing.value) {
    form.put(`/admin/categories/${editing.value}`, {
      onSuccess: () => { editing.value = null; form.reset() }
    })
  } else {
    form.post('/admin/categories', { onSuccess: () => form.reset() })
  }
}

function startEdit(cat) {
  editing.value = cat.id
  form.name  = cat.name
  form.color = cat.color
  form.icon  = cat.icon || 'tag'
}

function cancelEdit() {
  editing.value = null
  form.reset()
  form.color = '#e8d000'
}

function confirmDelete(cat) {
  deleteTarget.value = cat
  showModal.value    = true
}

function handleDelete() {
  router.delete(`/admin/categories/${deleteTarget.value.id}`, {
    onSuccess: () => { showModal.value = false; deleteTarget.value = null }
  })
}
</script>

<template>
  <Head title="Database Kategori" />
  <AdminLayout>
    <template #title>Database Kategori</template>

    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">

      <div class="bg-game-dark border border-game-border-dark rounded-2xl p-6 md:p-8 shadow-xl relative overflow-hidden group">
        <div class="absolute -right-20 -bottom-20 w-48 h-48 bg-game-yellow/10 blur-[80px] pointer-events-none transition-all duration-700"></div>
        
        <div class="flex items-center gap-3 mb-8 relative z-10">
          <div class="w-1.5 h-6 bg-game-yellow rounded-sm shadow-[0_0_10px_rgba(232,208,0,0.5)]"></div>
          <h2 class="text-sm font-black text-game-on-dark uppercase tracking-widest">
            {{ editing ? 'Edit Kategori' : 'Kategori Baru' }}
          </h2>
        </div>

        <form @submit.prevent="submit" class="space-y-6 relative z-10">
          <div>
            <label class="block text-xs font-bold text-game-on-dark-2 uppercase tracking-wide mb-2">Nama Kategori</label>
            <input v-model="form.name" type="text" placeholder="Contoh: RPG, MOBA..."
              class="w-full bg-game-dark-2 border border-game-border-dark rounded-lg px-4 py-3 text-sm text-game-on-dark placeholder-game-on-dark-2 focus:border-game-yellow outline-none transition-colors" />
            <p v-if="form.errors.name" class="text-game-danger text-xs mt-1">{{ form.errors.name }}</p>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-game-on-dark-2 uppercase tracking-wide mb-2">Warna Tanda</label>
              <div class="flex items-center gap-3 bg-game-dark-2 border border-game-border-dark rounded-lg px-4 py-2">
                <input v-model="form.color" type="color" class="w-7 h-7 rounded cursor-pointer border-0 bg-transparent p-0" />
                <span class="text-xs text-game-on-dark font-mono uppercase">{{ form.color }}</span>
              </div>
            </div>
            
            <div>
              <label class="block text-xs font-bold text-game-on-dark-2 uppercase tracking-wide mb-2">Nama Icon</label>
              <input v-model="form.icon" type="text" placeholder="Contoh: fire, star"
                class="w-full bg-game-dark-2 border border-game-border-dark rounded-lg px-4 py-3 text-sm text-game-on-dark placeholder-game-on-dark-2 focus:border-game-yellow outline-none transition-colors" />
            </div>
          </div>

          <div class="pt-2 pb-2">
             <label class="block text-xs font-bold text-game-on-dark-2 uppercase tracking-wide mb-3">Pratinjau Badge</label>
             <span class="text-xs font-bold px-4 py-2 rounded uppercase tracking-widest border"
                :style="{ background: form.color + '22', color: form.color, borderColor: form.color + '50' }">
                <TagIcon class="w-4 h-4 inline-block mr-1.5" />
                {{ form.name || 'NAMA KATEGORI' }}
             </span>
          </div>

          <div class="flex gap-3 pt-4">
            <button type="submit" :disabled="form.processing"
              class="flex-1 flex justify-center items-center gap-2 bg-game-yellow text-game-dark text-xs font-black uppercase tracking-widest px-4 py-3.5 rounded-lg hover:bg-game-yellow-dark transition-all duration-200 active:scale-95 shadow-[0_0_15px_rgba(232,208,0,0.2)] disabled:opacity-50">
              <PlusIcon v-if="!editing" class="w-5 h-5" />
              <PencilSquareIcon v-else class="w-5 h-5" />
              {{ editing ? 'Simpan' : 'Tambahkan' }}
            </button>
            <button v-if="editing" type="button" @click="cancelEdit"
              class="flex items-center gap-2 text-xs font-bold text-game-on-dark-2 border border-game-border-dark bg-game-dark-2 px-5 py-3.5 rounded-lg hover:bg-white/5 transition-all duration-200 uppercase tracking-widest">
              <XMarkIcon class="w-5 h-5" /> Batal
            </button>
          </div>
        </form>
      </div>

      <div class="bg-white border border-game-border rounded-2xl overflow-hidden shadow-sm flex flex-col h-full max-h-[650px]">
        <div class="px-6 py-5 border-b border-game-border bg-game-light flex items-center justify-between">
          <h2 class="text-xs font-black text-game-text uppercase tracking-widest">
            Daftar Kategori <span class="text-game-muted ml-1">[{{ categories.length }}]</span>
          </h2>
        </div>
        
        <div class="divide-y divide-game-border overflow-y-auto flex-1">
          <div v-for="cat in categories" :key="cat.id"
            class="flex items-center justify-between px-6 py-5 hover:bg-game-light/60 transition-colors duration-150 group">
            
            <div class="flex items-center gap-4">
              <div class="w-12 h-12 rounded-xl flex items-center justify-center border border-game-border shrink-0 shadow-inner"
                :style="{ background: cat.color + '15' }">
                <TagIcon class="w-6 h-6" :style="{ color: cat.color }" />
              </div>
              <div>
                <p class="text-sm font-bold text-game-text uppercase tracking-wide">{{ cat.name }}</p>
                <p class="text-xs font-bold text-game-muted uppercase tracking-widest mt-1">{{ cat.articles_count }} Artikel</p>
              </div>
            </div>
            
            <div class="flex items-center gap-2">
              <button @click="startEdit(cat)" class="p-2.5 rounded-lg bg-white border border-game-border text-game-muted hover:text-game-yellow-dark hover:border-game-yellow transition-all shadow-sm" title="Edit">
                <PencilSquareIcon class="w-5 h-5" />
              </button>
              <button @click="confirmDelete(cat)" class="p-2.5 rounded-lg bg-white border border-game-border text-game-muted hover:text-game-danger hover:border-game-danger/50 hover:bg-game-danger/5 transition-all shadow-sm" title="Hapus">
                <TrashIcon class="w-5 h-5" />
              </button>
            </div>
          </div>
          
          <div v-if="!categories.length" class="px-5 py-20 text-center">
            <TagIcon class="w-12 h-12 text-game-border mx-auto mb-4" />
            <p class="text-sm font-bold text-game-muted uppercase tracking-widest">Database Kosong</p>
          </div>
        </div>
      </div>
    </div>

    <ConfirmModal
      :show="showModal"
      :message="`Konfirmasi penghapusan kategori [${deleteTarget?.name}]? Artikel terkait akan tetap aman.`"
      @confirm="handleDelete"
      @cancel="showModal = false"
    />
  </AdminLayout>
</template>