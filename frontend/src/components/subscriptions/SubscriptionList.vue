<template>
  <div>
    <v-progress-linear v-if="loading" indeterminate color="primary" class="mb-2" />

    <template v-if="items.length">
      <!-- ── Desktop table (md+) ── -->
      <v-card v-if="!isMobile" rounded="lg">
        <v-table>
          <thead>
            <tr>
              <th>Name</th>
              <th>Price</th>
              <th>Billing Period</th>
              <th>Next Billing Date</th>
              <th>Category</th>
              <th>Status</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="sub in items" :key="sub.id">
              <td class="font-weight-medium">{{ sub.name }}</td>
              <td>{{ formatCurrency(sub.price, currency) }}</td>
              <td>{{ periodLabel(sub.billing_period) }}</td>
              <td>{{ formatDate(sub.next_billing_date) }}</td>
              <td>
                <v-chip v-if="sub.category" :color="sub.category.color" size="small" variant="tonal">
                  {{ sub.category.name }}
                </v-chip>
                <span v-else class="text-medium-emphasis">—</span>
              </td>
              <td>
                <v-chip :color="sub.status === 'active' ? 'success' : 'default'" size="small">
                  {{ sub.status === 'active' ? 'Active' : 'Cancelled' }}
                </v-chip>
              </td>
              <td>
                <ActionMenu :sub="sub" @edit="$emit('edit', sub)" @cancel="$emit('cancel', sub)" @delete="$emit('delete', sub)" />
              </td>
            </tr>
          </tbody>
        </v-table>
      </v-card>

      <!-- ── Mobile cards (smAndDown) ── -->
      <div v-else class="d-flex flex-column ga-3">
        <v-card
          v-for="sub in items"
          :key="sub.id"
          rounded="lg"
          :opacity="sub.status === 'cancelled' ? 0.6 : 1"
        >
          <v-card-text class="pb-2">
            <div class="d-flex align-start justify-space-between">
              <div class="flex-grow-1 mr-2">
                <div class="d-flex align-center ga-2 mb-1">
                  <span class="font-weight-bold text-body-1">{{ sub.name }}</span>
                  <v-chip :color="sub.status === 'active' ? 'success' : 'default'" size="x-small">
                    {{ sub.status === 'active' ? 'Active' : 'Cancelled' }}
                  </v-chip>
                </div>
                <div class="text-h6 font-weight-bold text-primary mb-1">
                  {{ formatCurrency(sub.price, currency) }}
                  <span class="text-caption text-medium-emphasis font-weight-regular">/ {{ periodLabel(sub.billing_period) }}</span>
                </div>
                <div class="d-flex align-center ga-2 text-caption text-medium-emphasis">
                  <v-icon icon="mdi-calendar-outline" size="14" />
                  {{ formatDate(sub.next_billing_date) }}
                  <template v-if="sub.category">
                    <v-icon icon="mdi-circle" :color="sub.category.color" size="10" />
                    {{ sub.category.name }}
                  </template>
                </div>
              </div>
              <ActionMenu :sub="sub" @edit="$emit('edit', sub)" @cancel="$emit('cancel', sub)" @delete="$emit('delete', sub)" />
            </div>
          </v-card-text>
        </v-card>
      </div>
    </template>

    <v-empty-state v-if="!loading && !items.length" icon="mdi-credit-card-off-outline" title="No subscriptions" text="Add your first subscription" />
  </div>
</template>

<script>
import { formatCurrency } from '@/utils/currency'
import { formatDate } from '@/utils/date'

// Inline sub-component to avoid repetition
const ActionMenu = {
  name: 'ActionMenu',
  props: { sub: Object },
  emits: ['edit', 'cancel', 'delete'],
  template: `
    <v-menu>
      <template #activator="{ props }">
        <v-btn v-bind="props" icon="mdi-dots-vertical" variant="text" size="small" />
      </template>
      <v-list density="compact">
        <v-list-item prepend-icon="mdi-pencil-outline" title="Edit" @click="$emit('edit')" />
        <v-list-item v-if="sub.status === 'active'" prepend-icon="mdi-cancel" title="Cancel" @click="$emit('cancel')" />
        <v-list-item prepend-icon="mdi-delete-outline" title="Delete" @click="$emit('delete')" />
      </v-list>
    </v-menu>
  `,
}

export default {
  name: 'SubscriptionList',
  components: { ActionMenu },
  emits: ['edit', 'cancel', 'delete'],
  computed: {
    items()    { return this.$store.getters['subscriptions/items'] },
    loading()  { return this.$store.getters['subscriptions/loading'] },
    currency() { return this.$store.getters['auth/user']?.currency || 'USD' },
    timezone() { return this.$store.getters['auth/user']?.timezone || 'UTC' },
    isMobile() { return this.$vuetify.display.smAndDown },
  },
  methods: {
    formatCurrency,
    formatDate(d) { return formatDate(d, this.timezone) },
    periodLabel(p) { return { weekly: 'Weekly', monthly: 'Monthly', yearly: 'Yearly' }[p] || p },
  },
}
</script>
