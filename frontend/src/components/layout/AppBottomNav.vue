<template>
  <v-bottom-navigation :model-value="activeRoute" color="primary" grow>
    <v-btn
      v-for="item in navItems"
      :key="item.to"
      :value="item.to"
      :to="item.to"
    >
      <v-icon :icon="item.icon" />
      <span class="text-caption">{{ item.title }}</span>
    </v-btn>
  </v-bottom-navigation>
</template>

<script>
export default {
  name: 'AppBottomNav',
  data() {
    return {
      navItems: [
        { title: 'Dashboard',     icon: 'mdi-view-dashboard-outline', to: '/' },
        { title: 'Subscriptions', icon: 'mdi-credit-card-outline',    to: '/subscriptions' },
        { title: 'Categories',    icon: 'mdi-tag-multiple-outline',   to: '/categories' },
        { title: 'Settings',      icon: 'mdi-cog-outline',            to: '/settings' },
      ],
    }
  },
  computed: {
    activeRoute() {
      const path = this.$route.path
      if (path === '/') return '/'
      const match = ['/subscriptions', '/categories', '/settings']
        .find(p => path.startsWith(p))
      return match || '/'
    },
  },
}
</script>
