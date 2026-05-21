<template>
  <v-alert
    v-if="hasReminders"
    type="warning"
    variant="tonal"
    closable
    class="ma-4"
    @click:close="dismiss"
  >
    <strong>Upcoming charges:</strong>
    <span v-for="(sub, i) in reminders" :key="sub.id">
      {{ sub.name }} ({{ formatDate(sub.next_billing_date) }}){{ i < reminders.length - 1 ? ', ' : '' }}
    </span>
  </v-alert>
</template>

<script>
import { formatDate } from '@/utils/date'

export default {
  name: 'ReminderBanner',
  computed: {
    hasReminders() { return this.$store.getters['dashboard/hasReminders'] },
    reminders()    { return this.$store.getters['dashboard/reminders'] },
  },
  methods: {
    formatDate(d) { return formatDate(d, this.$store.getters['auth/user']?.timezone) },
    dismiss()     { this.$store.dispatch('dashboard/dismiss') },
  },
}
</script>
