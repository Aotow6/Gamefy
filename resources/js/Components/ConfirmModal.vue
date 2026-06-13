<script setup>
import { ExclamationTriangleIcon } from '@heroicons/vue/24/outline'
defineProps({
  show:    { type: Boolean, default: false },
  title:   { type: String,  default: 'Konfirmasi Hapus' },
  message: { type: String,  default: 'Data yang dihapus tidak bisa dikembalikan.' },
})
defineEmits(['confirm', 'cancel'])
</script>

<template>
  <Teleport to="body">
    <Transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0">
      <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40" @click="$emit('cancel')" />
        <Transition
          enter-active-class="transition duration-200 ease-out"
          enter-from-class="opacity-0 scale-95 translate-y-2"
          enter-to-class="opacity-100 scale-100 translate-y-0">
          <div v-if="show"
            class="relative bg-white rounded-xl border border-game-border shadow-2xl w-full max-w-sm p-6">
            <div class="flex items-start gap-4 mb-6">
              <div class="w-10 h-10 bg-game-danger/10 rounded-full flex items-center justify-center shrink-0">
                <ExclamationTriangleIcon class="w-5 h-5 text-game-danger" />
              </div>
              <div>
                <h3 class="font-semibold text-game-text text-base">{{ title }}</h3>
                <p class="text-sm text-game-text-2 mt-1 leading-relaxed">{{ message }}</p>
              </div>
            </div>
            <div class="flex gap-2 justify-end">
              <button @click="$emit('cancel')"
                class="px-4 py-2 text-sm text-game-text-2 border border-game-border rounded-lg hover:bg-game-light transition-colors duration-150">
                Batal
              </button>
              <button @click="$emit('confirm')"
                class="px-4 py-2 text-sm bg-game-danger text-white font-medium rounded-lg hover:bg-red-600 transition-all duration-150 active:scale-95">
                Ya, Hapus
              </button>
            </div>
          </div>
        </Transition>
      </div>
    </Transition>
  </Teleport>
</template>