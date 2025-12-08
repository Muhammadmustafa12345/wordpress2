<template>
  <div class="p-6">
    <div v-if="loading">Loading form...</div>
    <div v-else-if="!form">Form not found.</div>
    <div v-else>
      <h3 class="text-xl font-semibold mb-4 text-center text-blue-400">
        {{ form.title }}
      </h3>
      <div class="max-w-xl mx-auto bg-white rounded shadow p-6 mt-6">
        <h2 class="text-2xl font-bold mb-4 text-center text-gray-700">
          📝 Submitted Form
        </h2>
        <select>
          <option
            v-for="(value, key) in formdatashow"
            :key="key"
            :value="value"
            class="mb-4 border-b pb-2"
          >
            {{ key }} : {{ value }}
          </option>
          <option value="" disabled selected>Select Custom</option>
        </select>

        <div v-for="(value, key) in formdatashow" :key="key" class="mb-4 border-b pb-2">
          <div class="text-gray-500 text-sm uppercase tracking-wide">{{ key }}</div>
          <div class="text-lg text-gray-800 font-medium">{{ value }}</div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      form: null,
      loading: true,
      formdatashow: null,
    };
  },
  async mounted() {
    const formId = this.$route.params.id;
    try {
      const res = await axios.get(`/api/forms/${formId}`);
      const formData = res.data;
      this.formdatashow = JSON.parse(res.data.form_json);

      // ✅ Parse fields JSON if it's a string
      if (typeof formData.fields === "string") {
        formData.fields = JSON.parse(formData.fields);
      }

      this.form = formData;
    } catch (error) {
      console.error("Error loading form:", error);
    } finally {
      this.loading = false;
    }
  },

  methods: {
    handleRefresh() {
      window.location.reload();
    },
    handleAlert(message) {
      alert(message || "This is an alert!");
    },
  },
};
</script>

<style>
h3 {
  font-size: 30px;
}
</style>
