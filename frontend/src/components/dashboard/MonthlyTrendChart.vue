<template>
  <v-card rounded="lg">
    <v-card-title class="text-subtitle-1 font-weight-bold">Spending Trend</v-card-title>
    <v-card-text>
      <div v-if="data && data.length" :style="{ maxHeight: isMobile ? '220px' : '280px' }">
        <Bar :data="chartData" :options="chartOptions" />
      </div>
      <v-empty-state v-else icon="mdi-chart-bar" text="No data" size="small" />
    </v-card-text>
  </v-card>
</template>

<script>
import { Bar } from 'vue-chartjs'
import { Chart as ChartJS, CategoryScale, LinearScale, BarElement, Tooltip, Legend } from 'chart.js'
import { formatCurrency } from '@/utils/currency'

ChartJS.register(CategoryScale, LinearScale, BarElement, Tooltip, Legend)

export default {
  name: 'MonthlyTrendChart',
  components: { Bar },
  props: {
    data:     { type: Array, default: () => [] },
    currency: { type: String, default: 'USD' },
  },
  computed: {
    isMobile() { return this.$vuetify.display.smAndDown },
    chartData() {
      return {
        labels: this.data.map((d) => d.month),
        datasets: [{
          label: 'Monthly',
          data: this.data.map((d) => d.total),
          backgroundColor: '#5C6BC0',
          borderRadius: 4,
        }],
      }
    },
    chartOptions() {
      const currency = this.currency
      return {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: (ctx) => ` ${formatCurrency(ctx.raw, currency)}`,
            },
          },
        },
        scales: {
          y: { ticks: { callback: (v) => formatCurrency(v, currency) } },
        },
      }
    },
  },
}
</script>
