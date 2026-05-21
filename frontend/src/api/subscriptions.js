import client from './client'

export default {
  list: (params) => client.get('/subscriptions', { params }),
  get: (id) => client.get(`/subscriptions/${id}`),
  create: (data) => client.post('/subscriptions', data),
  update: (id, data) => client.put(`/subscriptions/${id}`, data),
  delete: (id) => client.delete(`/subscriptions/${id}`),
  cancel: (id) => client.post(`/subscriptions/${id}/cancel`),
}
