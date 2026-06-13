import { ref } from 'vue'

export const isAuthModalOpen = ref(false)
export const authModalView = ref('login') // 'login' atau 'register'

export function openAuthModal(view = 'login') {
  authModalView.value = view
  isAuthModalOpen.value = true
}

export function closeAuthModal() {
  isAuthModalOpen.value = false
}