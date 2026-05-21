import client from './client'

export default {
  update: (data) => client.put('/settings', data),
}
