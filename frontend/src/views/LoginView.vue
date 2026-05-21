<template>
  <v-container class="fill-height" fluid>
    <v-row justify="center" align="center">
      <v-col cols="12" sm="8" md="4">
        <v-card rounded="lg" elevation="4" class="pa-4">
          <v-card-title class="text-h5 font-weight-bold mb-2">Sign In</v-card-title>
          <v-card-text>
            <v-form ref="form" @submit.prevent="submit">
              <v-text-field
                v-model="email"
                label="Email"
                type="email"
                :rules="[v => !!v || 'Required']"
                required
              />
              <v-text-field
                v-model="password"
                label="Password"
                type="password"
                :rules="[v => !!v || 'Required']"
                required
              />
              <v-alert v-if="error" type="error" variant="tonal" class="mb-3">{{ error }}</v-alert>
              <v-btn type="submit" color="primary" block :loading="loading">Sign In</v-btn>
            </v-form>
            <v-btn variant="text" block class="mt-2" to="/register">Don't have an account? Sign up</v-btn>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </v-container>
</template>

<script>
export default {
  name: 'LoginView',
  data() {
    return { email: '', password: '', loading: false, error: '' }
  },
  methods: {
    async submit() {
      const { valid } = await this.$refs.form.validate()
      if (!valid) return
      this.loading = true
      this.error = ''
      try {
        await this.$store.dispatch('auth/login', { email: this.email, password: this.password })
        this.$router.push('/')
      } catch (e) {
        this.error = e.response?.data?.message || 'Invalid credentials'
      } finally {
        this.loading = false
      }
    },
  },
}
</script>
