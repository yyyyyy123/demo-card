import { defineStore } from 'pinia'
import { ref } from 'vue'

export interface GameState {
  sessionId: string | null
  activityId: number | null
  status: 'playing' | 'continue' | 'finished'
  cornCount: number
  fireCount: number
  remainingCards: number
  canContinue: boolean
  isWin: boolean | null
}

export const useGameStore = defineStore('game', () => {
  const gameState = ref<GameState>({
    sessionId: null,
    activityId: null,
    status: 'finished',
    cornCount: 0,
    fireCount: 0,
    remainingCards: 0,
    canContinue: false,
    isWin: null
  })

  const startGame = (activityId: number, sessionId: string) => {
    gameState.value.activityId = activityId
    gameState.value.sessionId = sessionId
    gameState.value.status = 'playing'
    gameState.value.cornCount = 0
    gameState.value.fireCount = 0
    gameState.value.isWin = null
  }

  const updateGameState = (updates: Partial<GameState>) => {
    Object.assign(gameState.value, updates)
  }

  return {
    gameState,
    startGame,
    updateGameState
  }
})