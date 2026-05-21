<template>
  <v-card rounded="lg" :color="color" variant="tonal">
    <v-card-text>
      <div class="d-flex align-center justify-space-between">
        <div>
          <div class="text-caption text-medium-emphasis mb-1">{{ title }}</div>
          <div class="text-h5 font-weight-bold">
            {{ isCount ? amount : formatCurrency(amount, currency) }}
          </div>
        </div>
        <v-icon :icon="icon" size="36" :color="color" />
      </div>
    </v-card-text>
  </v-card>
</template>

<script>
import { formatCurrency } from '@/utils/currency'

export default {
  name: 'TotalsWidget',
  props: {
    title:    { type: String, required: true },
    amount:   { type: Number, default: 0 },
    currency: { type: String, default: 'USD' },
    icon:     { type: String, default: 'mdi-cash' },
    color:    { type: String, default: 'primary' },
    isCount:  { type: Boolean, default: false },
  },
  methods: { formatCurrency },
}
</script>
