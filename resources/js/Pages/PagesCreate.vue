<!-- views/AdminPageCreate.vue -->
<template>
  <div class="p-6 max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold mb-4">Create New Page</h2>
    <form @submit.prevent="submitPage">
      <input v-model="form.title" placeholder="Title" class="input mb-2 w-full" />
      <input
        v-model="form.slug"
        placeholder="Slug (e.g., about-us)"
        class="input mb-2 w-full"
      />
      <textarea
        v-model="form.content"
        placeholder="Page content (HTML)"
        class="input mb-2 w-full h-32"
      ></textarea>
      <input
        v-model="form.meta_title"
        placeholder="Meta Title"
        class="input mb-2 w-full"
      />
      <textarea
        v-model="form.meta_description"
        placeholder="Meta Description"
        class="input mb-2 w-full h-24"
      ></textarea>

      <button type="submit" class="btn bg-blue-600 text-white px-4 py-2 mt-4">
        Create Page
      </button>
    </form>
    <p v-if="success" class="text-green-600 mt-2">Page created successfully!</p>

    <div class="w-full bg-amber-300 rounded p-3">Page List</div>

    <div class="p-3 border-b" v-for="res in response" :key="res.slug">
      <a v-if="res.business" :href="`/${res.business.business_slug}/${res.slug}`">{{
        res.title
      }}</a>
      <span v-else>{{ res.title }}</span>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      response: [], // for the page list
      form: {
        title: "",
        slug: "",
        content: "",
        meta_title: "",
        meta_description: "",
      },
      success: false,
    };
  },
  mounted() {
    this.getAllLinks(); // runs when component loads
  },
  methods: {
    async getAllLinks() {
      try {
        const res = await axios.get("/api/get-all-links");
        this.response = res.data;
        console.log(res);
      } catch (err) {
        console.log("Error fetching links:", err);
      }
    },

    async submitPage() {
      try {
        await axios.post("/api/pages", this.form);
        this.success = true;

        // Clear the form
        this.form = {
          title: "",
          slug: "",
          content: "",
          meta_title: "",
          meta_description: "",
        };

        // Refresh list
        this.getAllLinks();
      } catch (e) {
        alert("Error creating page: " + e.response.data.message);
      }
    },
  },
};
</script>

<!-- <script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const response = ref([]);
const form = ref({
  title: '',
  slug: '',
  content: '',
  meta_title: '',
  meta_description: ''
});
const success = ref(false);

const getAllLinks = async () => {
  try {
    const res = await axios.get('/api/get-all-links');
    response.value = res.data;
  } catch (err) {
    console.log(err);
  }
};

const submitPage = async () => {
  try {
    await axios.post('/api/pages', form.value);
    success.value = true;
    form.value = {
      title: '',
      slug: '',
      content: '',
      meta_title: '',
      meta_description: ''
    };
    getAllLinks();
  } catch (e) {
    alert('Error creating page: ' + e.response.data.message);
  }
};  onMounted(() => {
  getAllLinks();
});
</script> -->

<style scoped>
.input {
  border: 1px solid #ddd;
  border-radius: 6px;
  padding: 0.5rem;
}
</style>
