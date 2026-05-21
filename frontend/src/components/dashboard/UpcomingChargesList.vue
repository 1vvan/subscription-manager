<template>
  <v-card rounded="lg">
    <v-card-title class="text-subtitle-1 font-weight-bold">Upcoming Charges</v-card-title>
    <v-list v-if="items && items.length" lines="two">
      <v-list-item
        v-for="sub in items"
        :key="sub.id"
        :subtitle="formatDate(sub.next_billing_date)"
      >
        <template #prepend>
          <v-avatar :color="sub.category?.color || '#9E9E9E'" size="36">
            <v-icon icon="mdi-credit-card-outline" color="white" size="18" />
          </v-avatar>
        </template>
        <template #title>
          <span class="font-weight-medium">{{ sub.name }}</span>
        </template>
        <template #append>
          <span class="text-subtitle-2 font-weight-bold">{{ formatCurrency(sub.price, currency) }}</span>
        </template>
      </v-list-item>
    </v-list>
    <v-card-text v-else class="text-center text-medium-emphasis">No upcoming charges</v-card-text>
  </v-card>
</template>

<script>
import { formatCurrency } from '@/utils/currency'
import { formatDate } from '@/utils/date'

export default {
  name: 'UpcomingChargesList',
  props: {
    items:    { type: Array, default: () => [] },
    currency: { type: String, default: 'USD' },
    timezone: { type: String, default: 'UTC' },
  },
  methods: {
    formatCurrency,
    formatDate(d) { return formatDate(d, this.timezone) },
  },
}
</script>
