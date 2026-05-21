<template>
  <v-container class="fill-height" fluid>
    <v-row justify="center" align="center">
      <v-col cols="12" sm="8" md="5">
        <v-card rounded="lg" elevation="4" class="pa-4">
          <v-card-title class="text-h5 font-weight-bold mb-2">Sign Up</v-card-title>
          <v-card-text>
            <v-form ref="form" @submit.prevent="submit">
              <v-text-field v-model="form.name" label="Name" :rules="[v => !!v || 'Required']" required />
              <v-text-field v-model="form.email" label="Email" type="email" :rules="[v => !!v || 'Required']" required />
              <v-text-field v-model="form.password" label="Password" type="password" :rules="[v => v.length >= 8 || 'At least 8 characters']" required />
              <v-text-field v-model="form.password_confirmation" label="Confirm password" type="password" :rules="[v => v === form.password || 'Passwords do not match']" required />
              <v-select
                v-model="form.currency"
                label="Currency"
                :items="currencies"
                item-title="label"
                item-value="code"
                :rules="[v => !!v || 'Required']"
                required
              />
              <v-alert v-if="error" type="error" variant="tonal" class="mb-3">{{ error }}</v-alert>
              <v-btn type="submit" color="primary" block :loading="loading">Sign Up</v-btn>
            </v-form>
            <v-btn variant="text" block class="mt-2" to="/login">Already have an account? Sign in</v-btn>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </v-container>
</template>

<script>
export default {
  name: 'RegisterView',
  data() {
    const timezone = Intl.DateTimeFormat().resolvedOptions().timeZone
    return {
      form: { name: '', email: '', password: '', password_confirmation: '', currency: 'USD' },
      timezone,
      loading: false,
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
    async submit() {
      const { valid } = await this.$refs.form.validate()
      if (!valid) return
      this.loading = true
      this.error = ''
      try {
        await this.$store.dispatch('auth/register', { ...this.form, timezone: this.timezone })
        this.$router.push('/')
      } catch (e) {
        const errors = e.response?.data?.errors
        this.error = errors ? Object.values(errors).flat().join(' ') : 'Registration failed'
      } finally {
        this.loading = false
      }
    },
  },
}
</script>
