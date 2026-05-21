import authApi from '@/api/auth'

export default {
  namespaced: true,
  state: () => ({
    user: null,
    token: localStorage.getItem('token') || null,
  }),
  getters: {
    isAuthenticated: (s) => !!s.token,
    user: (s) => s.user,
  },
  mutations: {
    SET_TOKEN(state, token) {
      state.token = token
      if (token) localStorage.setItem('token', token)
      else localStorage.removeItem('token')
    },
    SET_USER(state, user) {
      state.user = user
    },
  },
  actions: {
    async register({ commit }, payload) {
      const { data } = await authApi.register(payload)
      commit('SET_TOKEN', data.token)
      commit('SET_USER', data.user)
    },
    async login({ commit }, payload) {
      const { data } = await authApi.login(payload)
      commit('SET_TOKEN', data.token)
      commit('SET_USER', data.user)
    },
    async logout({ commit }) {
      try { await authApi.logout() } catch {}
      commit('SET_TOKEN', null)
      commit('SET_USER', null)
    },
    async fetchMe({ commit }) {
      const { data } = await authApi.me()
      commit('SET_USER', data)
    },
    updateUser({ commit }, user) {
      commit('SET_USER', user)
    },
  },
}
