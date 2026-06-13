<script setup>
import { ref, computed } from 'vue'
import { useForm, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import { 
  PuzzlePieceIcon, TrashIcon, PlusIcon, PhotoIcon, 
  PencilSquareIcon, ChevronDownIcon, MagnifyingGlassIcon 
} from '@heroicons/vue/24/outline'
import { Head } from '@inertiajs/vue3'


const props = defineProps({ games: Array })

const form  = useForm({ name: '', genre: '', developer: '', publisher: '', cover_image: null })
const editing = ref(null)
const previewImage = ref(null)

const showModal    = ref(false)
const deleteTarget = ref(null)

// State khusus untuk Custom Dropdown Genre
const isGenreDropdownOpen = ref(false)
const genreSearch = ref('')

// List Genre Lengkap
const availableGenres = [
  'Action', 'Adventure', 'RPG', 'FPS', 'TPS', 'MOBA', 
  'Strategy', 'Battle Royale', 'Simulation', 'Puzzle', 
  'Sports', 'Racing', 'Fighting', 'Platformer', 'Survival', 
  'Horror', 'Sandbox', 'MMORPG', 'Card Game', 'Visual Novel', 'Indie'
].sort()

// Filter Genre berdasarkan pencarian
const filteredGenres = computed(() => {
  if (!genreSearch.value) return availableGenres
  return availableGenres.filter(g => g.toLowerCase().includes(genreSearch.value.toLowerCase()))
})

function selectGenre(genre) {
  form.genre = genre
  isGenreDropdownOpen.value = false
  genreSearch.value = ''
}

function onImageChange(e) {
  const file = e.target.files[0]
  if (!file) return
  form.cover_image = file
  previewImage.value = URL.createObjectURL(file)
}

function submit() {
  if (editing.value) {
    form.transform(data => ({ ...data, _method: 'PUT' }))
        .post(`/admin/games/${editing.value}`, {
      forceFormData: true,
      onSuccess: () => cancelEdit()
    })
  } else {
    form.post('/admin/games', { forceFormData: true, onSuccess: () => cancelEdit() })
  }
}

function startEdit(game) {
  editing.value = game.id
  form.name = game.name
  form.genre = game.genre || ''
  form.developer = game.developer
  form.publisher = game.publisher
  form.cover_image = null
  previewImage.value = game.cover_image ? `/storage/${game.cover_image}` : null
  
  // Reset state dropdown
  isGenreDropdownOpen.value = false
  genreSearch.value = ''
}

function cancelEdit() {
  editing.value = null
  form.reset()
  previewImage.value = null
  isGenreDropdownOpen.value = false
  genreSearch.value = ''
}

function confirmDelete(game) {
  deleteTarget.value = game
  showModal.value    = true
}

function handleDelete() {
  router.delete(`/admin/games/${deleteTarget.value.id}`, {
    onSuccess: () => { showModal.value = false; deleteTarget.value = null }
  })
}
</script>

<template>
    <Head title="Database Master Game" />
    <
  <AdminLayout>
    <template #title>Database Master Game</template>

    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

      <div class="lg:col-span-4 bg-game-dark border border-game-border-dark rounded-2xl p-6 shadow-xl relative overflow-hidden group">
        <div class="flex items-center gap-3 mb-8 relative z-10">
          <div class="w-1.5 h-6 bg-game-yellow rounded-sm shadow-[0_0_10px_rgba(232,208,0,0.5)]"></div>
          <h2 class="text-sm font-black text-game-on-dark uppercase tracking-widest">
             {{ editing ? 'Update Data' : 'Registrasi Game' }}
          </h2>
        </div>

        <form @submit.prevent="submit" class="space-y-6 relative z-10">
          
          <div>
            <label class="block text-xs font-bold text-game-on-dark-2 uppercase tracking-wide mb-2">Cover Image</label>
            <label class="block cursor-pointer group/upload">
              <div v-if="previewImage" class="w-full aspect-video rounded-lg overflow-hidden border border-game-border-dark mb-2 relative">
                <img :src="previewImage" class="w-full h-full object-cover" />
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover/upload:opacity-100 transition-opacity flex items-center justify-center">
                  <PhotoIcon class="w-8 h-8 text-white" />
                </div>
              </div>
              <div v-else class="w-full aspect-video bg-game-dark-2 border-2 border-dashed border-game-border-dark rounded-lg flex flex-col items-center justify-center gap-2 hover:border-game-yellow/50 transition-all">
                <PhotoIcon class="w-8 h-8 text-game-on-dark-2" />
                <span class="text-xs font-bold uppercase tracking-widest text-game-on-dark-2">Upload Cover</span>
              </div>
              <input type="file" accept="image/*" class="hidden" @change="onImageChange" />
            </label>
          </div>

          <div>
            <label class="block text-xs font-bold text-game-on-dark-2 uppercase tracking-wide mb-2">Nama Identifikasi</label>
            <input v-model="form.name" type="text" placeholder="Contoh: Valorant" class="w-full bg-game-dark-2 border border-game-border-dark rounded-lg px-4 py-3 text-sm text-game-on-dark placeholder-game-on-dark-2 focus:border-game-yellow outline-none transition-colors" required />
          </div>
          
          <div class="relative">
            <label class="block text-xs font-bold text-game-on-dark-2 uppercase tracking-wide mb-2">Klasifikasi Genre</label>
            
            <div @click="isGenreDropdownOpen = !isGenreDropdownOpen"
              class="w-full bg-game-dark-2 border border-game-border-dark rounded-lg px-4 py-3 text-sm focus-within:border-game-yellow outline-none transition-colors cursor-pointer flex items-center justify-between"
              :class="isGenreDropdownOpen ? 'border-game-yellow shadow-[0_0_10px_rgba(232,208,0,0.2)]' : ''">
              <span :class="form.genre ? 'text-game-on-dark' : 'text-game-on-dark-2'">
                {{ form.genre || '— Pilih Genre —' }}
              </span>
              <ChevronDownIcon class="w-4 h-4 text-game-on-dark-2 transition-transform duration-200" :class="isGenreDropdownOpen ? 'rotate-180 text-game-yellow' : ''" />
            </div>

            <div v-if="isGenreDropdownOpen" @click="isGenreDropdownOpen = false" class="fixed inset-0 z-40"></div>

            <div v-if="isGenreDropdownOpen" class="absolute z-50 w-full mt-2 bg-game-dark border border-game-border-dark rounded-lg shadow-2xl overflow-hidden animate-slide-up origin-top">
              
              <div class="p-2 border-b border-game-border-dark relative bg-game-dark-2">
                <MagnifyingGlassIcon class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-game-on-dark-2" />
                <input v-model="genreSearch" type="text" placeholder="Cari genre..." 
                  class="w-full bg-game-dark border border-game-border-dark rounded-md py-2.5 pl-9 pr-3 text-xs text-game-on-dark placeholder-game-on-dark-2 focus:border-game-yellow outline-none transition-colors" />
              </div>

              <ul class="max-h-48 overflow-y-auto">
                <li v-for="g in filteredGenres" :key="g" @click="selectGenre(g)"
                  class="px-4 py-2.5 text-sm text-game-on-dark hover:bg-game-yellow/10 hover:text-game-yellow cursor-pointer transition-colors"
                  :class="{ 'bg-game-yellow/20 text-game-yellow font-bold border-l-2 border-game-yellow': form.genre === g }">
                  {{ g }}
                </li>
                <li v-if="filteredGenres.length === 0" class="px-4 py-4 text-xs font-bold uppercase tracking-wider text-game-on-dark-2 text-center">
                  Sistem tidak menemukan genre
                </li>
              </ul>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-game-on-dark-2 uppercase tracking-wide mb-2">Developer</label>
              <input v-model="form.developer" type="text" placeholder="Studio" class="w-full bg-game-dark-2 border border-game-border-dark rounded-lg px-4 py-3 text-sm text-game-on-dark placeholder-game-on-dark-2 focus:border-game-yellow outline-none transition-colors" />
            </div>
            <div>
              <label class="block text-xs font-bold text-game-on-dark-2 uppercase tracking-wide mb-2">Publisher</label>
              <input v-model="form.publisher" type="text" placeholder="Publisher" class="w-full bg-game-dark-2 border border-game-border-dark rounded-lg px-4 py-3 text-sm text-game-on-dark placeholder-game-on-dark-2 focus:border-game-yellow outline-none transition-colors" />
            </div>
          </div>

          <div class="pt-4 space-y-3">
            <button type="submit" :disabled="form.processing"
              class="w-full flex justify-center items-center gap-2 bg-game-yellow text-game-dark text-xs font-black uppercase tracking-widest px-4 py-3.5 rounded-lg hover:bg-game-yellow-dark transition-all duration-200 active:scale-95 shadow-[0_0_15px_rgba(232,208,0,0.2)] disabled:opacity-50">
              <PlusIcon v-if="!editing" class="w-5 h-5" />
              <PencilSquareIcon v-else class="w-5 h-5" />
              {{ editing ? 'Simpan' : 'Registrasi' }}
            </button>
            <button v-if="editing" type="button" @click="cancelEdit"
              class="w-full flex items-center justify-center gap-2 text-xs font-bold text-game-on-dark-2 border border-game-border-dark bg-game-dark-2 px-4 py-3.5 rounded-lg hover:bg-white/5 transition-all uppercase tracking-widest">
              Batal
            </button>
          </div>
        </form>
      </div>

      <div class="lg:col-span-8 bg-white border border-game-border rounded-2xl overflow-hidden shadow-sm flex flex-col h-full max-h-[850px]">
        <div class="px-6 py-5 border-b border-game-border bg-game-light flex items-center justify-between">
          <h2 class="text-xs font-black text-game-text uppercase tracking-widest">
            Indeks Game <span class="text-game-muted ml-1">[{{ games.length }}]</span>
          </h2>
        </div>
        
        <div class="p-6 overflow-y-auto flex-1 bg-[radial-gradient(#d1cfcb_1px,transparent_1px)] [background-size:16px_16px]">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            
            <div v-for="game in games" :key="game.id" class="bg-white border border-game-border rounded-xl p-4 flex gap-5 items-center shadow-sm group hover:-translate-y-1 transition-all duration-300 hover:border-game-yellow/50 hover:shadow-md">
               <div class="w-20 h-28 rounded-lg overflow-hidden shrink-0 bg-game-dark border border-game-border-dark flex items-center justify-center shadow-inner">
                 <img v-if="game.cover_image" :src="`/storage/${game.cover_image}`" class="w-full h-full object-cover" />
                 <PuzzlePieceIcon v-else class="w-8 h-8 text-game-on-dark-2" />
               </div>

               <div class="flex-1 min-w-0">
                  <h3 class="text-base font-bold text-game-text uppercase tracking-wide truncate group-hover:text-game-yellow-dark transition-colors">{{ game.name }}</h3>
                  <div class="flex flex-wrap gap-1 mt-1.5 mb-3">
                     <span class="text-[10px] bg-game-light border border-game-border px-2 py-1 rounded font-bold text-game-muted uppercase">{{ game.genre || 'N/A' }}</span>
                  </div>
                  <p class="text-xs text-game-text-2 font-medium truncate"><span class="text-game-muted">Dev:</span> {{ game.developer || '-' }}</p>
               </div>

               <div class="flex flex-col gap-2 shrink-0">
                  <button @click="startEdit(game)" class="p-2 rounded-lg text-game-text-2 border border-transparent hover:border-game-yellow hover:text-game-yellow-dark bg-game-light transition-all shadow-sm">
                     <PencilSquareIcon class="w-5 h-5" />
                  </button>
                  <button @click="confirmDelete(game)" class="p-2 rounded-lg text-game-muted border border-transparent hover:border-game-danger hover:text-game-danger bg-game-light transition-all shadow-sm">
                     <TrashIcon class="w-5 h-5" />
                  </button>
               </div>
            </div>

          </div>
          
          <div v-if="!games.length" class="py-20 text-center bg-white rounded-xl border border-dashed border-game-border">
            <PuzzlePieceIcon class="w-12 h-12 text-game-border mx-auto mb-4" />
            <p class="text-sm font-bold text-game-muted uppercase tracking-widest">Tidak Ada Data</p>
          </div>
        </div>
      </div>
    </div>

    <ConfirmModal
      :show="showModal"
      :message="`Konfirmasi penghapusan data [${deleteTarget?.name}]?`"
      @confirm="handleDelete"
      @cancel="showModal = false"
    />
  </AdminLayout>
</template>