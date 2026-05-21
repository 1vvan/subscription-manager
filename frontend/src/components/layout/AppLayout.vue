<template>
  <v-layout>
    <!-- Desktop/tablet sidebar (md and up) -->
    <AppSidebar v-if="!isMobile" />

    <!-- Mobile top app bar -->
    <v-app-bar v-if="isMobile" flat border="b" density="comfortable">
      <v-icon icon="mdi-wallet-outline" class="ml-3 mr-2" color="primary" />
      <v-app-bar-title class="font-weight-bold">Subscription Manager</v-app-bar-title>
    </v-app-bar>

    <v-main>
      <ReminderBanner />
      <v-container fluid :class="isMobile ? 'pa-3' : 'pa-6'">
        <router-view />
      </v-container>
    </v-main>

    <!-- Mobile bottom navigation -->
    <AppBottomNav v-if="isMobile" />
  </v-layout>
</template>

<script>
import AppSidebar from './AppSidebar.vue'
import AppBottomNav from './AppBottomNav.vue'
import ReminderBanner from './ReminderBanner.vue'

export default {
  name: 'AppLayout',
  components: { AppSidebar, AppBottomNav, ReminderBanner },
  computed: {
    isMobile() { return this.$vuetify.display.smAndDown },
  },
  created() {
    this.$store.dispatch('dashboard/fetchReminders')
  },
}
</script>
