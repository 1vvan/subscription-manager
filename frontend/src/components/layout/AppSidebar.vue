<template>
  <v-navigation-drawer permanent>
    <v-list-item
      prepend-icon="mdi-wallet-outline"
      title="Subscription Manager"
      nav
      class="py-4"
    />
    <v-divider />
    <v-list density="compact" nav>
      <v-list-item
        v-for="item in navItems"
        :key="item.to"
        :prepend-icon="item.icon"
        :title="item.title"
        :to="item.to"
        rounded="lg"
      />
    </v-list>
    <template #append>
      <v-divider />
      <v-list density="compact" nav>
        <v-list-item
          prepend-icon="mdi-logout"
          title="Logout"
          rounded="lg"
          @click="logout"
        />
      </v-list>
    </template>
  </v-navigation-drawer>
</template>

<script>
export default {
  name: 'AppSidebar',
  data() {
    return {
      navItems: [
        { title: 'Dashboard',     icon: 'mdi-view-dashboard-outline', to: '/' },
        { title: 'Subscriptions', icon: 'mdi-credit-card-outline',   to: '/subscriptions' },
        { title: 'Categories',    icon: 'mdi-tag-multiple-outline',  to: '/categories' },
        { title: 'Settings',      icon: 'mdi-cog-outline',           to: '/settings' },
      ],
    }
  },
  methods: {
    async logout() {
      await this.$store.dispatch('auth/logout')
      this.$router.push('/login')
    },
  },
}
</script>
