import { createRouter, createWebHistory } from 'vue-router'
import store from '@/store'

const routes = [
  { path: '/login',    name: 'Login',    component: () => import('@/views/LoginView.vue'),    meta: { public: true } },
  { path: '/register', name: 'Register', component: () => import('@/views/RegisterView.vue'), meta: { public: true } },
  {
    path: '/',
    component: () => import('@/components/layout/AppLayout.vue'),
    children: [
      { path: '',              name: 'Dashboard',    component: () => import('@/views/DashboardView.vue') },
      { path: 'subscriptions', name: 'Subscriptions', component: () => import('@/views/SubscriptionsView.vue') },
      { path: 'categories',    name: 'Categories',    component: () => import('@/views/CategoriesView.vue') },
      { path: 'settings',      name: 'Settings',      component: () => import('@/views/SettingsView.vue') },
    ],
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach((to) => {
  const isAuth = store.getters['auth/isAuthenticated']
  if (!to.meta.public && !isAuth) return '/login'
  if (to.meta.public && isAuth) return '/'
})

export default router
