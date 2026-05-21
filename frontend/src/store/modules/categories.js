import categoriesApi from '@/api/categories'

export default {
  namespaced: true,
  state: () => ({
    items: [],
  }),
  getters: {
    items: (s) => s.items,
    byId: (s) => (id) => s.items.find((c) => c.id === id),
  },
  mutations: {
    SET_ITEMS(state, items) { state.items = items },
    ADD_ITEM(state, item) { state.items.push(item) },
    UPDATE_ITEM(state, item) {
      const i = state.items.findIndex((c) => c.id === item.id)
      if (i !== -1) state.items.splice(i, 1, item)
    },
    REMOVE_ITEM(state, id) {
      state.items = state.items.filter((c) => c.id !== id)
    },
  },
  actions: {
    async fetch({ commit }) {
      const { data } = await categoriesApi.list()
      commit('SET_ITEMS', data.data)
    },
    async create({ commit }, payload) {
      const { data } = await categoriesApi.create(payload)
      commit('ADD_ITEM', data.data)
      return data.data
    },
    async update({ commit }, { id, payload }) {
      const { data } = await categoriesApi.update(id, payload)
      commit('UPDATE_ITEM', data.data)
      return data.data
    },
    async remove({ commit }, id) {
      await categoriesApi.delete(id)
      commit('REMOVE_ITEM', id)
    },
  },
}
