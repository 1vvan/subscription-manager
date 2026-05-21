import { createStore } from 'vuex'
import auth from './modules/auth'
import subscriptions from './modules/subscriptions'
import categories from './modules/categories'
import dashboard from './modules/dashboard'

export default createStore({
  modules: { auth, subscriptions, categories, dashboard },
})
