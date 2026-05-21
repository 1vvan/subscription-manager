import subsApi from '@/api/subscriptions'

export default {
  namespaced: true,
  state: () => ({
    items: [],
    filters: { status: 'active', category_id: null },
    loading: false,
  }),
  getters: {
    items: (s) => s.items,
    filters: (s) => s.filters,
    loading: (s) => s.loading,
  },
  mutations: {
    SET_ITEMS(state, items) { state.items = items },
    SET_LOADING(state, v) { state.loading = v },
    SET_FILTER(state, { key, value }) { state.filters[key] = value },
    ADD_ITEM(state, item) { state.items.unshift(item) },
    UPDATE_ITEM(state, item) {
      const i = state.items.findIndex((s) => s.id === item.id)
      if (i !== -1) state.items.splice(i, 1, item)
    },
    REMOVE_ITEM(state, id) {
      state.items = state.items.filter((s) => s.id !== id)
    },
  },
  actions: {
    async fetch({ commit, state }) {
      commit('SET_LOADING', true)
      try {
        const params = {}
        if (state.filters.status) params.status = state.filters.status
        if (state.filters.category_id) params.category_id = state.filters.category_id
        const { data } = await subsApi.list(params)
        commit('SET_ITEMS', data.data)
      } finally {
        commit('SET_LOADING', false)
      }
    },
    async create({ commit }, payload) {
      const { data } = await subsApi.create(payload)
      commit('ADD_ITEM', data.data)
      return data.data
    },
    async update({ commit }, { id, payload }) {
      const { data } = await subsApi.update(id, payload)
      commit('UPDATE_ITEM', data.data)
      return data.data
    },
    async remove({ commit }, id) {
      await subsApi.delete(id)
      commit('REMOVE_ITEM', id)
    },
    async cancel({ commit }, id) {
      const { data } = await subsApi.cancel(id)
      commit('UPDATE_ITEM', data.data)
      return data.data
    },
    setFilter({ commit, dispatch }, { key, value }) {
      commit('SET_FILTER', { key, value })
      dispatch('fetch')
    },
  },
}
