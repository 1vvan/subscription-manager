import client from './client'

export default {
  summary: () => client.get('/dashboard/summary'),
  trend: (months = 6) => client.get('/dashboard/trend', { params: { months } }),
  reminders: () => client.get('/dashboard/reminders'),
}
