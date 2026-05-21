<template>
  <div>
    <div class="d-flex align-center justify-space-between mb-4">
      <h1 :class="isMobile ? 'text-h5 font-weight-bold' : 'text-h4 font-weight-bold'">Categories</h1>
      <v-btn v-if="!isMobile" color="primary" prepend-icon="mdi-plus" @click="openForm()">Create</v-btn>
    </div>

    <v-row>
      <v-col v-for="cat in categories" :key="cat.id" cols="12" sm="6" md="4">
        <v-card rounded="lg">
          <v-card-title class="d-flex align-center">
            <v-avatar :color="cat.color" size="28" class="mr-3" />
            {{ cat.name }}
            <v-spacer />
            <v-btn icon="mdi-pencil-outline" variant="text" size="small" @click="openForm(cat)" />
            <v-btn icon="mdi-delete-outline" variant="text" size="small" color="error" @click="confirmDelete(cat)" />
          </v-card-title>
        </v-card>
      </v-col>
    </v-row>

    <v-empty-state v-if="!categories.length" icon="mdi-tag-off-outline" title="No categories" text="Create your first category" />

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

    <!-- Category form dialog -->
    <v-dialog
      v-model="formDialog"
      :max-width="isMobile ? undefined : '400'"
      :fullscreen="isMobile"
      :transition="isMobile ? 'dialog-bottom-transition' : 'dialog-transition'"
    >
      <v-card :rounded="isMobile ? 0 : 'lg'">
        <v-toolbar v-if="isMobile" color="primary">
          <v-btn icon="mdi-close" @click="formDialog = false" />
          <v-toolbar-title>{{ editingCat ? 'Edit' : 'Create' }} Category</v-toolbar-title>
          <v-spacer />
          <v-btn variant="text" :loading="saving" @click="saveCategory">Save</v-btn>
        </v-toolbar>
        <v-card-title v-else>{{ editingCat ? 'Edit' : 'Create' }} Category</v-card-title>
        <v-card-text>
          <v-form ref="form" @submit.prevent="saveCategory">
            <v-text-field v-model="form.name" label="Name" :rules="[v => !!v || 'Required']" required />
            <div class="d-flex align-center ga-3 mt-2">
              <v-text-field v-model="form.color" label="Color (hex)" :rules="[v => /^#[0-9A-Fa-f]{6}$/.test(v) || 'Format: #RRGGBB']" required />
              <input type="color" v-model="form.color" style="width:40px;height:40px;border:none;cursor:pointer;background:none" />
            </div>
          </v-form>
        </v-card-text>
        <v-card-actions v-if="!isMobile">
          <v-spacer />
          <v-btn @click="formDialog = false">Cancel</v-btn>
          <v-btn color="primary" :loading="saving" @click="saveCategory">Save</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>

    <!-- Delete confirm dialog -->
    <v-dialog
      v-model="deleteDialog"
      :max-width="isMobile ? undefined : '440'"
      :fullscreen="isMobile"
    >
      <v-card :rounded="isMobile ? 0 : 'lg'">
        <v-toolbar v-if="isMobile" color="error">
          <v-btn icon="mdi-close" @click="deleteDialog = false" />
          <v-toolbar-title>Delete category?</v-toolbar-title>
        </v-toolbar>
        <v-card-title v-else>Delete category?</v-card-title>
        <v-card-text>
          "{{ deleteTarget?.name }}" will be deleted.
          <span v-if="impactCount > 0">
            <strong>{{ impactCount }}</strong> subscription(s) will have their category cleared (they will remain in the "Uncategorized" group).
          </span>
        </v-card-text>
        <v-card-actions>
          <v-spacer />
          <v-btn @click="deleteDialog = false">No</v-btn>
          <v-btn color="error" :loading="deleting" @click="doDelete">Delete</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </div>
</template>

<script>
import categoriesApi from '@/api/categories'

export default {
  name: 'CategoriesView',
  data() {
    return {
      formDialog: false, editingCat: null,
      form: { name: '', color: '#6366F1' },
      saving: false,
      deleteDialog: false, deleteTarget: null, impactCount: 0, deleting: false,
    }
  },
  computed: {
    categories() { return this.$store.getters['categories/items'] },
  },
  created() {
    this.$store.dispatch('categories/fetch')
  },
  methods: {
    openForm(cat = null) {
      this.editingCat = cat
      this.form = cat ? { name: cat.name, color: cat.color } : { name: '', color: '#6366F1' }
      this.formDialog = true
    },
    async saveCategory() {
      const { valid } = await this.$refs.form.validate()
      if (!valid) return
      this.saving = true
      try {
        if (this.editingCat) {
          await this.$store.dispatch('categories/update', { id: this.editingCat.id, payload: this.form })
        } else {
          await this.$store.dispatch('categories/create', this.form)
        }
        this.formDialog = false
      } finally { this.saving = false }
    },
    async confirmDelete(cat) {
      this.deleteTarget = cat
      const { data } = await categoriesApi.impact(cat.id)
      this.impactCount = data.affected_subscriptions
      this.deleteDialog = true
    },
    async doDelete() {
      this.deleting = true
      try {
        await this.$store.dispatch('categories/remove', this.deleteTarget.id)
        this.deleteDialog = false
      } finally { this.deleting = false }
    },
  },
}
</script>
