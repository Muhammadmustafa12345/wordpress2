<template>
    <div class="p-6">
      <h2 class="text-2xl font-bold mb-4">📄 Saved Forms</h2>
      <div v-if="loading">Loading...</div>
      <div v-else-if="forms.length === 0">No forms saved yet.</div>
      <ul v-else class="space-y-3">
        <li
          v-for="form in forms"
          :key="form.id"
          class="p-4 border rounded hover:bg-gray-50 flex justify-between items-center"
        >
          <div>
            <p class="font-semibold">{{ form.title }}</p>
            <p class="text-xs text-gray-500">Saved at {{ formatDate(form.created_at) }}</p>
          </div>
          <router-link :to="`/forms/${form.id}`" class="text-blue-600 hover:underline">View</router-link>
        </li>
      </ul>
    </div>
  </template>
  
  <script>
  import axios from "axios";
  
  export default {
    data() {
      return {
        forms: [],
        loading: true,
      };
    },
    methods: {
      async fetchForms() {
        try {
          const res = await axios.get("/api/forms");
          console.log(res.data)
          this.forms = res.data;

        } catch (error) {
          console.error("Error loading forms:", error);
        } finally {
          this.loading = false;
        }
      },
      formatDate(datetime) {
        return new Date(datetime).toLocaleString();
      },
    },
    mounted() {
      this.fetchForms();
    },
  };
  </script>
  