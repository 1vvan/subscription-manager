<template>
  <div>
    <h1 :class="isMobile ? 'text-h5 font-weight-bold mb-4' : 'text-h4 font-weight-bold mb-6'">Dashboard</h1>

    <v-row v-if="loading" justify="center" class="py-8">
      <v-progress-circular indeterminate color="primary" />
    </v-row>

    <template v-else-if="summary">
      <v-row class="mb-4">
        <v-col cols="12" sm="4">
          <TotalsWidget title="Per month" :amount="summary.monthly_total" :currency="currency" icon="mdi-calendar-month" color="primary" />
        </v-col>
        <v-col cols="12" sm="4">
          <TotalsWidget title="Per year" :amount="summary.yearly_total" :currency="currency" icon="mdi-calendar-year" color="secondary" />
        </v-col>
        <v-col cols="12" sm="4">
          <TotalsWidget title="Active subscriptions" :amount="activeCount" icon="mdi-check-circle-outline" color="success" :is-count="true" />
        </v-col>
      </v-row>

      <v-row>
        <v-col cols="12" md="5">
          <CategoryPieChart :data="summary.by_category" :currency="currency" />
        </v-col>
        <v-col cols="12" md="7">
          <MonthlyTrendChart :data="trend" :currency="currency" />
        </v-col>
      </v-row>

      <v-row class="mt-2">
        <v-col cols="12">
          <UpcomingChargesList :items="summary.upcoming" :currency="currency" :timezone="timezone" />
        </v-col>
      </v-row>
    </template>

    <v-empty-state v-else icon="mdi-plus-circle-outline" title="No data" text="Add your first subscription to see statistics">
      <template #actions>
        <v-btn color="primary" to="/subscriptions">Add subscription</v-btn>
      </template>
    </v-empty-state>
  </div>
</template>

<script>
import TotalsWidget from '@/components/dashboard/TotalsWidget.vue'
import CategoryPieChart from '@/components/dashboard/CategoryPieChart.vue'
import MonthlyTrendChart from '@/components/dashboard/MonthlyTrendChart.vue'
import UpcomingChargesList from '@/components/dashboard/UpcomingChargesList.vue'

export default {
  name: 'DashboardView',
  components: { TotalsWidget, CategoryPieChart, MonthlyTrendChart, UpcomingChargesList },
  data() { return { loading: false } },
  computed: {
    summary()     { return this.$store.getters['dashboard/summary'] },
    trend()       { return this.$store.getters['dashboard/trend'] },
    currency()    { return this.$store.getters['auth/user']?.currency || 'USD' },
    timezone()    { return this.$store.getters['auth/user']?.timezone || 'UTC' },
    activeCount() { return this.summary?.upcoming?.length !== undefined ? (this.summary?.by_category?.length || 0) : 0 },
    isMobile()    { return this.$vuetify.display.smAndDown },
  },
  async created() {
    this.loading = true
    try {
      await Promise.all([
        this.$store.dispatch('dashboard/fetchSummary'),
        this.$store.dispatch('dashboard/fetchTrend', 6),
      ])
    } finally {
      this.loading = false
    }
  },
}
</script>
