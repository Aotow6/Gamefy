<script setup>
import { useForm } from '@inertiajs/vue3'
import { isAuthModalOpen, authModalView, closeAuthModal } from '@/modalState.js'
import { XMarkIcon } from '@heroicons/vue/24/outline'

const loginForm = useForm({ email: '', password: '', remember: false })
const registerForm = useForm({ name: '', email: '', password: '', password_confirmation: '' })

function submit() {
  if (authModalView.value === 'login') {
    loginForm.post('/login', { onSuccess: () => closeAuthModal() })
  } else {
    registerForm.post('/register', { onSuccess: () => closeAuthModal() })
  }
}
</script>

<template>
  <Teleport to="body">
    <Transition enter-active-class="transition duration-300 ease-out" enter-from-class="opacity-0" enter-to-class="opacity-100" leave-active-class="transition duration-200 ease-in" leave-from-class="opacity-100" leave-to-class="opacity-0">
      <div v-if="isAuthModalOpen" class="fixed inset-0 z-[100] flex items-center justify-center px-4 sm:px-0">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="closeAuthModal"></div>

        <Transition enter-active-class="transition duration-300 ease-out delay-75" enter-from-class="opacity-0 translate-y-8 scale-95" enter-to-class="opacity-100 translate-y-0 scale-100" leave-active-class="transition duration-200 ease-in" leave-from-class="opacity-100 translate-y-0 scale-100" leave-to-class="opacity-0 translate-y-4 scale-95">
          <div v-if="isAuthModalOpen" class="relative bg-game-dark border border-game-border-dark rounded-2xl w-full max-w-md overflow-hidden shadow-2xl flex flex-col">
            
            <button @click="closeAuthModal" class="absolute top-4 right-4 text-game-on-dark-2 hover:text-game-danger transition-colors z-20">
              <XMarkIcon class="w-6 h-6" />
            </button>

            <div class="flex border-b border-game-border-dark relative z-10 bg-game-dark">
              <button @click="authModalView = 'login'" :class="authModalView === 'login' ? 'text-game-yellow border-b-2 border-game-yellow' : 'text-game-on-dark-2 hover:text-game-on-dark'" class="flex-1 py-4 font-bold uppercase tracking-widest text-sm transition-colors">
                Login
              </button>
              <button @click="authModalView = 'register'" :class="authModalView === 'register' ? 'text-game-yellow border-b-2 border-game-yellow' : 'text-game-on-dark-2 hover:text-game-on-dark'" class="flex-1 py-4 font-bold uppercase tracking-widest text-sm transition-colors">
                Register
              </button>
            </div>

            <div class="p-6 relative">
              <div class="absolute -right-10 -bottom-10 w-32 h-32 bg-game-yellow/10 blur-2xl pointer-events-none"></div>

              <form @submit.prevent="submit" class="space-y-4 relative z-10">
                <div v-if="authModalView === 'register'">
                  <label class="block text-xs font-bold text-game-on-dark-2 uppercase tracking-wide mb-1.5">Username</label>
                  <input v-model="registerForm.name" type="text" class="w-full bg-game-dark-2 border border-game-border-dark rounded-lg px-4 py-2.5 text-sm text-game-on-dark focus:border-game-yellow outline-none transition-colors" required>
                  <p v-if="registerForm.errors.name" class="text-game-danger text-xs mt-1">{{ registerForm.errors.name }}</p>
                </div>

                <div>
                  <label class="block text-xs font-bold text-game-on-dark-2 uppercase tracking-wide mb-1.5">Email</label>
                  <template v-if="authModalView === 'login'">
                    <input v-model="loginForm.email" type="email" class="w-full bg-game-dark-2 border border-game-border-dark rounded-lg px-4 py-2.5 text-sm text-game-on-dark focus:border-game-yellow outline-none transition-colors" required>
                    <p v-if="loginForm.errors.email" class="text-game-danger text-xs mt-1">{{ loginForm.errors.email }}</p>
                  </template>
                  <template v-else>
                    <input v-model="registerForm.email" type="email" class="w-full bg-game-dark-2 border border-game-border-dark rounded-lg px-4 py-2.5 text-sm text-game-on-dark focus:border-game-yellow outline-none transition-colors" required>
                    <p v-if="registerForm.errors.email" class="text-game-danger text-xs mt-1">{{ registerForm.errors.email }}</p>
                  </template>
                </div>

                <div>
                  <label class="block text-xs font-bold text-game-on-dark-2 uppercase tracking-wide mb-1.5">Password</label>
                  <template v-if="authModalView === 'login'">
                    <input v-model="loginForm.password" type="password" class="w-full bg-game-dark-2 border border-game-border-dark rounded-lg px-4 py-2.5 text-sm text-game-on-dark focus:border-game-yellow outline-none transition-colors" required>
                    <p v-if="loginForm.errors.password" class="text-game-danger text-xs mt-1">{{ loginForm.errors.password }}</p>
                  </template>
                  <template v-else>
                    <input v-model="registerForm.password" type="password" class="w-full bg-game-dark-2 border border-game-border-dark rounded-lg px-4 py-2.5 text-sm text-game-on-dark focus:border-game-yellow outline-none transition-colors" required>
                    <p v-if="registerForm.errors.password" class="text-game-danger text-xs mt-1">{{ registerForm.errors.password }}</p>
                  </template>
                </div>

                <div v-if="authModalView === 'register'">
                  <label class="block text-xs font-bold text-game-on-dark-2 uppercase tracking-wide mb-1.5">Confirm Password</label>
                  <input v-model="registerForm.password_confirmation" type="password" class="w-full bg-game-dark-2 border border-game-border-dark rounded-lg px-4 py-2.5 text-sm text-game-on-dark focus:border-game-yellow outline-none transition-colors" required>
                </div>

                <div v-if="authModalView === 'login'" class="flex items-center gap-2">
                  <input v-model="loginForm.remember" type="checkbox" class="rounded border-game-border-dark bg-game-dark-2 text-game-yellow focus:ring-game-yellow">
                  <span class="text-xs text-game-on-dark-2">Remember me</span>
                </div>

                <button type="submit" :disabled="loginForm.processing || registerForm.processing" class="w-full bg-game-yellow text-game-dark font-bold text-sm uppercase tracking-widest py-3 rounded-lg hover:bg-game-yellow-dark transition-all duration-200 active:scale-95 mt-4">
                  {{ authModalView === 'login' ? 'Login ke Terminal' : 'Daftar Sekarang' }}
                </button>
              </form>
            </div>
          </div>
        </Transition>
      </div>
    </Transition>
  </Teleport>
</template>