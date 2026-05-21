<template>
  <div>
    <!-- Header: desktop shows inline button, mobile hides it (FAB below) -->
    <div class="d-flex align-center justify-space-between mb-4">
      <h1 :class="isMobile ? 'text-h5 font-weight-bold' : 'text-h4 font-weight-bold'">Subscriptions</h1>
      <v-btn v-if="!isMobile" color="primary" prepend-icon="mdi-plus" @click="openForm()">Add</v-btn>
    </div>

    <SubscriptionFilters />
    <SubscriptionList @edit="openForm" @cancel="confirmCancel" @delete="confirmDelete" />

    <!-- Mobile FAB -->
    <v-fab
      v-if="isMobile"
      icon="mdi-plus"
      color="primary"
      location="bottom end"
      position="fixed"
      style="bottom: 72px"
      @click="openForm()"
    />

    <SubscriptionForm
      v-model="formDialog"
      :subscription="editingSub"
      @saved="onSaved"
    />

    <v-dialog
      v-model="cancelDialog"
      :max-width="isMobile ? undefined : '400'"
      :fullscreen="isMobile"
    >
      <v-card :rounded="isMobile ? 0 : 'lg'">
        <v-toolbar v-if="isMobile" color="warning">
          <v-btn icon="mdi-close" @click="cancelDialog = false" />
          <v-toolbar-title>Cancel subscription?</v-toolbar-title>
        </v-toolbar>
        <v-card-title v-else>Cancel subscription?</v-card-title>
        <v-card-text>"{{ cancelTarget?.name }}" will be marked as cancelled and excluded from calculations.</v-card-text>
        <v-card-actions>
          <v-spacer />
          <v-btn @click="cancelDialog = false">No</v-btn>
          <v-btn color="warning" :loading="actionLoading" @click="doCancel">Cancel it</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>

    <v-dialog
      v-model="deleteDialog"
      :max-width="isMobile ? undefined : '400'"
      :fullscreen="isMobile"
    >
      <v-card :rounded="isMobile ? 0 : 'lg'">
        <v-toolbar v-if="isMobile" color="error">
          <v-btn icon="mdi-close" @click="deleteDialog = false" />
          <v-toolbar-title>Delete subscription?</v-toolbar-title>
        </v-toolbar>
        <v-card-title v-else>Delete subscription?</v-card-title>
        <v-card-text>"{{ deleteTarget?.name }}" will be permanently deleted.</v-card-text>
        <v-card-actions>
          <v-spacer />
          <v-btn @click="deleteDialog = false">No</v-btn>
          <v-btn color="error" :loading="actionLoading" @click="doDelete">Delete</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </div>
</template>

<script>
import SubscriptionFilters from '@/components/subscriptions/SubscriptionFilters.vue'
import SubscriptionList from '@/components/subscriptions/SubscriptionList.vue'
import SubscriptionForm from '@/components/subscriptions/SubscriptionForm.vue'

export default {
  name: 'SubscriptionsView',
  components: { SubscriptionFilters, SubscriptionList, SubscriptionForm },
  computed: {
    isMobile() { return this.$vuetify.display.smAndDown },
  },
  data() {
    return {
      formDialog: false,
      editingSub: null,
      cancelDialog: false, cancelTarget: null,
      deleteDialog: false, deleteTarget: null,
      actionLoading: false,
    }
  },
  created() {
    this.$store.dispatch('subscriptions/fetch')
    this.$store.dispatch('categories/fetch')
  },
  methods: {
    openForm(sub = null) {
      this.editingSub = sub
      this.formDialog = true
    },
    onSaved() {
      this.$store.dispatch('dashboard/fetchSummary')
    },
    confirmCancel(sub) { this.cancelTarget = sub; this.cancelDialog = true },
    confirmDelete(sub) { this.deleteTarget = sub; this.deleteDialog = true },
    async doCancel() {
      this.actionLoading = true
      try {
        await this.$store.dispatch('subscriptions/cancel', this.cancelTarget.id)
        this.cancelDialog = false
        this.$store.dispatch('dashboard/fetchSummary')
      } finally { this.actionLoading = false }
    },
    async doDelete() {
      this.actionLoading = true
      try {
        await this.$store.dispatch('subscriptions/remove', this.deleteTarget.id)
        this.deleteDialog = false
        this.$store.dispatch('dashboard/fetchSummary')
      } finally { this.actionLoading = false }
    },
  },
}
</script>
