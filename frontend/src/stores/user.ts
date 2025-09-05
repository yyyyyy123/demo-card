import { defineStore } from 'pinia'
import { ref } from 'vue'

export interface User {
  id: number
  username: string
  nickname: string
  avatar?: string
  money: number
}

export const useUserStore = defineStore('user', () => {
  const currentUser = ref<User | null>(null)
  const isAuthenticated = ref(false)

  const setUser = (user: User) => {
    currentUser.value = user
    isAuthenticated.value = true
  }

  const clearUser = () => {
    currentUser.value = null
    isAuthenticated.value = false
  }

  return {
    currentUser,
    isAuthenticated,
    setUser,
    clearUser
  }
})