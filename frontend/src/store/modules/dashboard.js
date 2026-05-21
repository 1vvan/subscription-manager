import dashboardApi from '@/api/dashboard'

export default {
  namespaced: true,
  state: () => ({
    summary: null,
    trend: [],
    reminders: [],
    reminderDismissed: false,
  }),
  getters: {
    summary: (s) => s.summary,
    trend: (s) => s.trend,
    reminders: (s) => s.reminders,
    hasReminders: (s) => !s.reminderDismissed && s.reminders.length > 0,
  },
  mutations: {
    SET_SUMMARY(state, v) { state.summary = v },
    SET_TREND(state, v) { state.trend = v },
    SET_REMINDERS(state, v) { state.reminders = v },
    DISMISS_REMINDERS(state) { state.reminderDismissed = true },
  },
  actions: {
    async fetchSummary({ commit }) {
      const { data } = await dashboardApi.summary()
      commit('SET_SUMMARY', data)
    },
    async fetchTrend({ commit }, months = 6) {
      const { data } = await dashboardApi.trend(months)
      commit('SET_TREND', data)
    },
    async fetchReminders({ commit }) {
      const { data } = await dashboardApi.reminders()
      commit('SET_REMINDERS', data.data || [])
    },
    dismiss({ commit }) {
      commit('DISMISS_REMINDERS')
    },
  },
}
