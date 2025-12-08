<template>
  <div class="p-6">
    <h1 class="text-3xl font-bold mb-4">{{ page.title }}</h1>

    <div v-for="(field, index) in formElements" :key="field.id">
      <!-- Use form fields here -->
      <div v-if="field.type === 'button' || field.type === 'text'"></div>
      <div v-else>
        <label
          class="block font-medium mb-1"
          :style="{
            color: field.color,
            width: field.width,
            padding: field.padding,
            margin: field.margin,
          }"
          >{{ field.label }}</label
        >
      </div>
      <template v-if="actionsButton.length != '0'">
        <a
          class="px-4 py-2 rounded"
          :style="{
            backgroundColor: field.backgroundColor,
            color: field.color,
            width: field.width,
          }"
          :href="actionsButton.gotopage"
        >
          {{
            actionsButton.gotopage ||
            actionsButton.navigation.data ||
            actionsButton.datathing
          }}
        </a>
      </template>
      <template v-if="field.type === 'button'">
        <button
          type="submit"
          class="px-4 py-2 rounded"
          :style="{
            backgroundColor: field.backgroundColor,
            color: field.color,
            width: field.width,
          }"
        >
          {{ field.label || "Button" }}
        </button>
      </template>
      <template v-else-if="field.type === 'text'">
        <component :is="field.tag" :style="{ color: field.color, width: field.width }">
          {{ field.label }}
        </component>
      </template>
      <template v-else>
        <input
          :type="field.type"
          :placeholder="field.placeholder"
          :required="field.required"
          :style="{ color: field.color, width: field.width }"
          class="w-full border px-2 py-1 rounded"
        />
      </template>
    </div>

    <!-- Render HTML -->
    <div ref="htmlContainer"></div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      page: {
        title: "",
        content: "",
      },
      formElements: [],
      actionsButton: "",
    };
  },
  async created() {
    const business = this.$route.params.business; // 'my-business'
    const slug = this.$route.params.slug;
    try {
      const res = await axios.get(`/api/${business}/${slug}`);
      this.page = res.data;

      // Wait until DOM is ready
      this.$nextTick(() => {
        this.renderPageContent();
      });
    } catch (err) {
      this.page = {
        title: "Page not found",
        content: "<p>The page you are looking for does not exist.</p>",
      };
    }

    this.pageDataReq();
  },
  methods: {
    renderPageContent() {
      const container = this.$refs.htmlContainer;

      // Inject HTML
      container.innerHTML = this.page.content;

      // Extract and run <script> tags manually
      const scripts = container.querySelectorAll("script");
      scripts.forEach((script) => {
        const newScript = document.createElement("script");
        if (script.src) {
          newScript.src = script.src;
        } else {
          newScript.textContent = script.textContent;
        }
        document.body.appendChild(newScript);
        script.remove(); // clean up
      });
    },

    async pageDataReq(event) {
      const selectedPageId = this.page.id; // Use directly from data
      if (!selectedPageId) return;
      this.formElements = "";
      try {
        const res = await axios.get(`/api/get-page-data/${selectedPageId}`);
        console.log(res.data.data.fields);
        let parsedFields = res.data.data.fields;

        this.formElements = Array.isArray(parsedFields) ? parsedFields : [];
        this.getstepsActions(this.formElements);
      } catch (err) {
        console.error("Error fetching links:", err);
        this.formElements = []; // fallback
      }

      // You can now make an API call or update state
    },
    async getstepsActions(elem) {
      for (const e of elem) {
        if (e.type === "button" || e.type === "text") {
          console.log("Fetching for ID:", e.id);
          try {
            const response = await axios.get(`/api/get-steps-action/${e.id}`);
            // console.log("Action for", e.id, "=>", response.data);
            // Do something with the response if needed, e.g., save it:
            this.actionsButton = JSON.parse(response.data.data);
            console.log(this.actionsButton.gotopage);
          } catch (error) {
            console.error("Failed to fetch action for ID:", e.id, error);
          }
        }
      }
    },
  },
};
</script>
