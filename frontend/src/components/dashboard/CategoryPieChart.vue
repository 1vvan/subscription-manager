<template>
  <v-card rounded="lg">
    <v-card-title class="text-subtitle-1 font-weight-bold">By Category</v-card-title>
    <v-card-text>
      <div v-if="data && data.length" :style="{ maxHeight: isMobile ? '220px' : '280px' }">
        <Doughnut :data="chartData" :options="chartOptions" />
      </div>
      <v-empty-state v-else icon="mdi-chart-pie" text="No data" size="small" />
    </v-card-text>
  </v-card>
</template>

<script>
import { Doughnut } from 'vue-chartjs'
import { Chart as ChartJS, ArcElement, Tooltip, Legend } from 'chart.js'
import { formatCurrency } from '@/utils/currency'

ChartJS.register(ArcElement, Tooltip, Legend)

export default {
  name: 'CategoryPieChart',
  components: { Doughnut },
  props: {
    data:     { type: Array, default: () => [] },
    currency: { type: String, default: 'USD' },
  },
  computed: {
    isMobile() { return this.$vuetify.display.smAndDown },
    chartData() {
      return {
        labels: this.data.map((c) => c.category_name),
        datasets: [{
          data: this.data.map((c) => c.monthly_total),
          backgroundColor: this.data.map((c) => c.color),
          borderWidth: 2,
        }],
      }
    },
    chartOptions() {
      const currency = this.currency
      return {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
          legend: { position: 'bottom' },
          tooltip: {
            callbacks: {
              label: (ctx) => ` ${formatCurrency(ctx.raw, currency)}/mo`,
            },
          },
        },
      }
    },
  },
}
</script>
