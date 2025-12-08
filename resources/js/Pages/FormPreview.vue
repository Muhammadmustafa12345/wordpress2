<template>
  <div class="p-6">
    <div v-if="loading">Loading form...</div>
    <div v-else-if="!form">Form not found.</div>
    <div v-else>
      <h3 class="text-xl font-semibold mb-4 text-center text-blue-400">
        {{ form.title }}
      </h3>
      <div class="max-w-xl mx-auto bg-white rounded shadow p-6 mt-6">
        <div class="relative group inline-block w-full text-center">
          <h2 class="text-2xl font-bold mb-4 text-gray-700">
            <span id="setValue">{{ selectedKey }}</span>
          </h2>

          <select
            class="absolute top-0 right-0 mt-1 mx-auto hidden group-hover:block bg-white border rounded px-2 py-1"
            @change="selectval"
          >
            <option
              v-for="(value, key) in formdatashow"
              :key="key"
              :value="JSON.stringify({ key, value })"
            >
              {{ key }} : {{ value }}
            </option>
            <option value="" disabled selected>Select Custom</option>
          </select>
        </div>

        <!-- Preview Button -->
        <div class="text-right mb-4">
          <div v-for="(value, key) in formdatashow" :key="key">
            {{ key }} : {{ value }}
          </div>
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
      selectedKey: "", // <-- Add this
    };
  },
  async mounted() {
    const formId = this.$route.params.id;
    try {
      const res = await axios.get(`/api/forms/${formId}`);
      const formData = res.data;
      console.log(res.data);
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
    selectval(e) {
      const selected = JSON.parse(e.target.value);
      console.log("Selected Key:", selected.key);
      console.log("Selected Value:", selected.value);
      const setValue = document.getElementById("setValue");
      if (setValue) {
        setValue.innerHTML = this.formdatashow[selected.key];
      }
    },
  },
};
</script>

<style>
h3 {
  font-size: 30px;
}
</style>
