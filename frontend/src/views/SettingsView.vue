<template>
  <div>
    <h1 class="text-h4 font-weight-bold mb-6">Settings</h1>
    <v-row>
      <v-col cols="12" md="6">
        <v-card rounded="lg">
          <v-card-title>Profile</v-card-title>
          <v-card-text>
            <v-form ref="form" @submit.prevent="save">
              <v-select
                v-model="form.currency"
                label="Currency"
                :items="currencies"
                item-title="label"
                item-value="code"
              />
              <v-text-field v-model="form.timezone" label="Timezone (IANA)" hint="e.g. Europe/London" />
              <v-text-field
                v-model.number="form.reminder_days"
                label="Remind N days before billing"
                type="number"
                min="0"
                max="30"
              />
              <v-alert v-if="success" type="success" variant="tonal" class="mb-2">Settings saved</v-alert>
              <v-alert v-if="error" type="error" variant="tonal" class="mb-2">{{ error }}</v-alert>
              <v-btn type="submit" color="primary" :loading="loading">Save</v-btn>
            </v-form>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </div>
</template>

<script>
import settingsApi from '@/api/settings'

export default {
  name: 'SettingsView',
  data() {
    const user = this.$store.getters['auth/user']
    return {
      form: {
        currency:      user?.currency || 'USD',
        timezone:      user?.timezone || 'UTC',
        reminder_days: user?.reminder_days ?? 3,
      },
      loading: false,
      success: false,
      error: '',
      currencies: [
        { code: 'USD', label: 'USD — US Dollar' },
        { code: 'EUR', label: 'EUR — Euro' },
        { code: 'UAH', label: 'UAH — Ukrainian Hryvnia' },
        { code: 'RUB', label: 'RUB — Russian Ruble' },
        { code: 'GBP', label: 'GBP — British Pound' },
      ],
    }
  },
  methods: {
    async save() {
      this.loading = true
      this.success = false
      this.error = ''
      try {
        const { data } = await settingsApi.update(this.form)
        this.$store.dispatch('auth/updateUser', data)
        this.success = true
        setTimeout(() => { this.success = false }, 3000)
      } catch (e) {
        this.error = e.response?.data?.message || 'Failed to save'
      } finally {
        this.loading = false
      }
    },
  },
}
</script>
