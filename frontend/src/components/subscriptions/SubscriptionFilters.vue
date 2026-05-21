<template>
  <v-row class="mb-4">
    <v-col cols="12" sm="4">
      <v-btn-toggle v-model="statusFilter" mandatory density="compact" color="primary" variant="outlined">
        <v-btn value="active">Active</v-btn>
        <v-btn value="cancelled">Cancelled</v-btn>
        <v-btn value="">All</v-btn>
      </v-btn-toggle>
    </v-col>
    <v-col cols="12" sm="4">
      <v-select
        v-model="categoryFilter"
        :items="categoryOptions"
        item-title="name"
        item-value="id"
        label="Category"
        clearable
        density="compact"
        hide-details
      />
    </v-col>
  </v-row>
</template>

<script>
export default {
  name: 'SubscriptionFilters',
  computed: {
    statusFilter: {
      get() { return this.$store.getters['subscriptions/filters'].status },
      set(v) { this.$store.dispatch('subscriptions/setFilter', { key: 'status', value: v }) },
    },
    categoryFilter: {
      get() { return this.$store.getters['subscriptions/filters'].category_id },
      set(v) { this.$store.dispatch('subscriptions/setFilter', { key: 'category_id', value: v }) },
    },
    categoryOptions() {
      return [{ id: null, name: 'All categories' }, ...this.$store.getters['categories/items']]
    },
  },
}
</script>
