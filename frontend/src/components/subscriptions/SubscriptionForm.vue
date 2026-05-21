<template>
  <v-dialog
    :model-value="modelValue"
    :max-width="isMobile ? undefined : '560'"
    :fullscreen="isMobile"
    :transition="isMobile ? 'dialog-bottom-transition' : 'dialog-transition'"
    @update:model-value="$emit('update:modelValue', $event)"
  >
    <v-card :rounded="isMobile ? 0 : 'lg'">
      <!-- Mobile toolbar -->
      <v-toolbar v-if="isMobile" color="primary">
        <v-btn icon="mdi-close" @click="close" />
        <v-toolbar-title>{{ isEditing ? 'Edit Subscription' : 'Add Subscription' }}</v-toolbar-title>
        <v-spacer />
        <v-btn variant="text" :loading="loading" @click="submit">Save</v-btn>
      </v-toolbar>

      <!-- Desktop title -->
      <v-card-title v-else>{{ isEditing ? 'Edit Subscription' : 'Add Subscription' }}</v-card-title>

      <v-card-text>
        <v-form ref="form" @submit.prevent="submit">
          <v-text-field v-model="form.name" label="Name" :rules="[v => !!v || 'Required']" required />
          <v-row>
            <v-col cols="6">
              <v-text-field v-model.number="form.price" label="Price" type="number" min="0" step="0.01" :rules="[v => v >= 0 || 'Enter a price']" required />
            </v-col>
            <v-col cols="6">
              <v-select v-model="form.billing_period" label="Billing period" :items="periods" item-title="label" item-value="value" :rules="[v => !!v || 'Required']" />
            </v-col>
          </v-row>
          <v-text-field v-model="form.next_billing_date" label="Next billing date" type="date" :rules="[v => !!v || 'Required']" required />
          <v-select
            v-model="form.category_id"
            label="Category"
            :items="categories"
            item-title="name"
            item-value="id"
            clearable
          />
          <v-textarea v-model="form.note" label="Note" rows="2" auto-grow />
          <v-alert v-if="error" type="error" variant="tonal" class="mb-2">{{ error }}</v-alert>
        </v-form>
      </v-card-text>

      <!-- Desktop actions -->
      <v-card-actions v-if="!isMobile">
        <v-spacer />
        <v-btn @click="close">Cancel</v-btn>
        <v-btn color="primary" :loading="loading" @click="submit">Save</v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
export default {
  name: 'SubscriptionForm',
  props: {
    modelValue:   { type: Boolean, default: false },
    subscription: { type: Object, default: null },
  },
  emits: ['update:modelValue', 'saved'],
  data() {
    return {
      form: { name: '', price: '', billing_period: 'monthly', next_billing_date: '', category_id: null, note: '' },
      loading: false,
      error: '',
      periods: [
        { value: 'weekly',  label: 'Weekly' },
        { value: 'monthly', label: 'Monthly' },
        { value: 'yearly',  label: 'Yearly' },
      ],
    }
  },
  computed: {
    isEditing()  { return !!this.subscription },
    categories() { return this.$store.getters['categories/items'] },
    isMobile()   { return this.$vuetify.display.smAndDown },
  },
  watch: {
    modelValue(v) {
      if (v) this.init()
    },
  },
  methods: {
    init() {
      this.error = ''
      if (this.subscription) {
        this.form = {
          name: this.subscription.name,
          price: this.subscription.price,
          billing_period: this.subscription.billing_period,
          next_billing_date: this.subscription.next_billing_date,
          category_id: this.subscription.category_id,
          note: this.subscription.note || '',
        }
      } else {
        this.form = { name: '', price: '', billing_period: 'monthly', next_billing_date: '', category_id: null, note: '' }
      }
    },
    async submit() {
      const { valid } = await this.$refs.form.validate()
      if (!valid) return
      this.loading = true
      this.error = ''
      try {
        if (this.isEditing) {
          await this.$store.dispatch('subscriptions/update', { id: this.subscription.id, payload: this.form })
        } else {
          await this.$store.dispatch('subscriptions/create', this.form)
        }
        this.$emit('saved')
        this.close()
      } catch (e) {
        const errors = e.response?.data?.errors
        this.error = errors ? Object.values(errors).flat().join(' ') : 'Failed to save'
      } finally {
        this.loading = false
      }
    },
    close() { this.$emit('update:modelValue', false) },
  },
}
</script>
