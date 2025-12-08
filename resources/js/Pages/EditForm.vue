<template>
  <div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Edit Form</h2>

    <!-- Show form when loaded -->
    <div v-if="formFieldsUpdate">
      <div v-for="(val, key) in formFieldsUpdate" :key="key" class="mb-3">
        <label class="block font-semibold mb-1">{{ key }}</label>
        <input
          type="text"
          class="border p-2 w-full rounded-md"
          v-model="formFieldsUpdate[key]"
        />
      </div>

      <button class="p-2 px-4 rounded bg-blue-500 text-white" @click="updateFormDataFun">
        Update
      </button>
    </div>

    <!-- Loading state -->
    <div v-else>
      <p>Loading form data...</p>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  name: "EditForm",
  data() {
    return {
      updateFormData: null, // raw form data
      formFieldsUpdate: null, // parsed form_json
    };
  },
  mounted() {
    this.getFormData();
  },
  methods: {
    async getFormData() {
      try {
        const { id } = this.$route.params; // from URL /form/edit/:id
        const res = await axios.get(`/api/update-form-show/${id}`);
        this.updateFormData = res.data.forms;

        if (this.updateFormData?.form_json) {
          this.formFieldsUpdate = JSON.parse(this.updateFormData.form_json);
        }
      } catch (error) {
        console.error("Error fetching form:", error);
      }
    },
    async updateFormDataFun() {
      try {
        const { id } = this.$route.params;
        await axios.put(`/api/update-form/${id}`, {
          formData: this.formFieldsUpdate,
        });
        alert("Form updated successfully ✅");
        this.$router.push("/page/singlepage"); // redirect back after update
      } catch (error) {
        console.error("Update error:", error);
        alert("Something went wrong ❌");
      }
    },
  },
};
</script>
