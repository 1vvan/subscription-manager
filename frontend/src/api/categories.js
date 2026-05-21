import client from './client'

export default {
  list: () => client.get('/categories'),
  create: (data) => client.post('/categories', data),
  update: (id, data) => client.put(`/categories/${id}`, data),
  delete: (id) => client.delete(`/categories/${id}`),
  impact: (id) => client.get(`/categories/${id}/impact`),
}
