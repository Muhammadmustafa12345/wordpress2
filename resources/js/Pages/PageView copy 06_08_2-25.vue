<template>
  <div class="w-[1200px] m-auto">
    <!-- <h1 class="text-3xl font-bold mb-4">{{ page.title }}</h1> -->
    <div v-if="pageSlugView === 'products-view'">
      <div>
        <select v-model="selectedBusinessId" @change="getAllProdect">
          <option value="" disabled selected>Select Product</option>
          <option
            v-for="(business, index) in businessIdgetData"
            :key="business.id"
            :value="business.id"
          >
            {{ business.business }}
          </option>
        </select>
      </div>
      <div v-for="(section, index) in pageSections" :key="section.id">
        <h2 class="text-xl font-bold my-4">{{ section.title }}</h2>

        <div v-for="(elem, index) in section.form_json" :key="elem.id">
          <template v-if="elem.type === 'container'">
            <!-- your rendering logic -->
          </template>
        </div>
      </div>

      <div v-for="(item, indexitem) in pageSections" :key="item.id">
        <div v-for="(elem, index) in formElements" :key="elem.id">
          <template v-if="elem.type === 'container'">
            <div
              class="flex gap-2 p-2 m-auto"
              :style="{
                color: elem.color,
                width: elem.width,
                background: elem.backgroundColor,
              }"
            >
              <div
                v-for="(colIndex, index) in elem.columns"
                :key="index"
                class=""
                :style="{ width: 100 / elem.columns + '%' }"
              >
                <div
                  v-for="(item, idx) in (elem.items || []).filter(
                    (i) => i.column === index
                  )"
                  :key="idx"
                  :class="['    ']"
                  class="relative"
                >
                  <div class="p-2">
                    <!-- Text and Buttons view and settings *************** -->
                    <div
                      v-if="item.type === 'text' || item.type === 'button'"
                      :style="{
                        width: item.width,
                        height: item.height,
                        color: item.color,
                        background: item.backgroundColor || 'transparent',
                        'text-align': item.align,
                        'font-size': item.fontSize + 'px',
                        'border-radius': item.radius + 'px',
                      }"
                    >
                      <h2 v-if="item.type === 'text'" id="main-title">
                        <div v-if="pageSections[indexitem]">
                          <div
                            v-for="(value, key) in JSON.parse(
                              pageSections[indexitem].form_json
                            )"
                            :key="key"
                          >
                            <strong>{{ key }}:</strong> {{ value }}
                            {{ indexitem }}
                          </div>
                        </div>
                      </h2>
                      <div
                        v-if="item.type === 'button'"
                        :style="{
                          height: item.height,
                          'text-align': item.align,
                        }"
                      >
                        <!-- Anchor Button -->
                        <a
                          v-if="item.tag === 'a'"
                          :href="item.href"
                          :target="item.target"
                          :style="{
                            display: 'inline-block',
                            background: item.backgroundColor || 'transparent',
                            color: item.color,
                            padding: '10px 20px',
                            'font-size': item.fontSize + 'px',
                            'border-radius': item.radius + 'px',
                            'text-decoration': 'none',
                            'text-align': item.align,
                            width: item.width,
                          }"
                          class="cursor-pointer"
                        >
                          {{ item.label }}
                        </a>

                        <!-- Regular Button -->
                        <button
                          v-else
                          :type="item.buttonType || 'button'"
                          :style="{
                            background: item.backgroundColor,
                            color: item.color,
                            padding: '10px 20px',
                            'font-size': item.fontSize + 'px',
                            'border-radius': item.radius + 'px',
                            border: 'none',
                            cursor: 'pointer',
                            'text-align': item.align,
                          }"
                          @click="formSubmit"
                        >
                          {{ item.label }}
                        </button>
                      </div>
                    </div>
                    <!-- Text and Buttons  view and settings *************** -->
                    <!-- images view and settings *************** -->
                    <div v-if="item.type === 'image'">
                      <img
                        :src="item.src"
                        :alt="item.label || 'image'"
                        :style="{
                          width: item.width,
                          height: item.height,
                          background: item.backgroundColor || 'transparent',
                          'text-align': item.align,
                          'font-size': item.fontSize + 'px',
                          'border-radius': item.radius + 'px',
                        }"
                        style="object-fit: contain"
                      />
                    </div>
                    <!-- images view and settings *************** -->
                    <!-- Paragraph view and settings *************** -->
                    <div
                      v-if="item.type === 'paragraph'"
                      :style="{
                        width: item.width,
                        height: item.height,
                        background: item.backgroundColor || 'transparent',
                        'text-align': item.align,
                        'font-size': item.fontSize + 'px',
                        'border-radius': item.radius + 'px',
                        color: item.color,
                      }"
                    >
                      <p style="width: 100%; height: 100%">{{ item.content }}</p>
                    </div>
                    <!-- Paragraph view and settings *************** -->
                    <!-- input view and settings *************** -->
                    <div
                      v-if="item.type === 'text-display'"
                      :style="{
                        width: item.width,
                        height: item.height,
                        'text-align': item.align,
                        'font-size': item.fontSize + 'px',
                        color: item.color,
                      }"
                    >
                      <label for="">
                        {{ item.label }}
                        <span v-if="item.required" class="text-red-500">*</span>
                        <input
                          :type="item.inputType"
                          :placeholder="item.placeholder"
                          :required="item.required"
                          v-model="formData[item.label]"
                          :style="{
                            background: item.backgroundColor || 'transparent',
                            'border-radius': item.radius + 'px',
                          }"
                          class="w-full h-full px-2 bg-transparent border p-3 focus:outline-none"
                        />
                        <span
                          v-if="item.required && !formData[item.label]"
                          class="text-red-600 text-sm"
                        >
                          {{ item.label }} is required.
                        </span>
                      </label>
                    </div>
                    <!-- input view and settings *************** -->
                    <!-- divider view and settings *************** -->
                    <div
                      v-if="item.type === 'divider'"
                      :style="{
                        width: item.width,
                        height: item.height,
                      }"
                    >
                      <div
                        :style="{
                          background: item.backgroundColor,
                          width: item.width,
                          height: item.height,
                          float: item.align,
                        }"
                      ></div>
                    </div>
                    <!-- divider view and settings *************** -->
                  </div>
                </div>
              </div>
            </div>
          </template>
          <div v-if="elem.columns"></div>

          <div v-for="(item, index) in elem.items" :key="item.id">
            <div></div>
          </div>
        </div>
      </div>
    </div>
    <div v-else>
      <div v-for="(elem, index) in formElements" :key="elem.id">
        <template v-if="elem.type === 'container'">
          <div
            class="flex gap-2 p-2 m-auto"
            :style="{
              color: elem.color,
              width: elem.width,
              background: elem.backgroundColor,
            }"
          >
            <div
              v-for="(colIndex, index) in elem.columns"
              :key="index"
              class=""
              :style="{ width: 100 / elem.columns + '%' }"
            >
              <div
                v-for="(item, idx) in (elem.items || []).filter(
                  (i) => i.column === index
                )"
                :key="idx"
                :class="['    ']"
                class="relative"
              >
                <div class="p-2">
                  <!-- Text and Buttons view and settings *************** -->
                  <div
                    v-if="item.type === 'text' || item.type === 'button'"
                    :style="{
                      width: item.width,
                      height: item.height,
                      color: item.color,
                      background: item.backgroundColor || 'transparent',
                      'text-align': item.align,
                      'font-size': item.fontSize + 'px',
                      'border-radius': item.radius + 'px',
                    }"
                  >
                    <h2 v-if="item.type === 'text'" id="main-title">
                      {{ item.content || pageSections[0].product }}
                    </h2>
                    <div
                      v-if="item.type === 'button'"
                      :style="{
                        height: item.height,
                        'text-align': item.align,
                      }"
                    >
                      <!-- Anchor Button -->
                      <a
                        v-if="item.tag === 'a'"
                        :href="item.href"
                        :target="item.target"
                        :style="{
                          display: 'inline-block',
                          background: item.backgroundColor || 'transparent',
                          color: item.color,
                          padding: '10px 20px',
                          'font-size': item.fontSize + 'px',
                          'border-radius': item.radius + 'px',
                          'text-decoration': 'none',
                          'text-align': item.align,
                          width: item.width,
                        }"
                        class="cursor-pointer"
                      >
                        {{ item.label }}
                      </a>

                      <!-- Regular Button -->
                      <button
                        v-else
                        :type="item.buttonType || 'button'"
                        :style="{
                          background: item.backgroundColor,
                          color: item.color,
                          padding: '10px 20px',
                          'font-size': item.fontSize + 'px',
                          'border-radius': item.radius + 'px',
                          border: 'none',
                          cursor: 'pointer',
                          'text-align': item.align,
                        }"
                        @click="formSubmit"
                      >
                        {{ item.label }}
                      </button>
                    </div>
                  </div>
                  <!-- Text and Buttons  view and settings *************** -->
                  <!-- images view and settings *************** -->
                  <div v-if="item.type === 'image'">
                    <img
                      :src="item.src"
                      :alt="item.label || 'image'"
                      :style="{
                        width: item.width,
                        height: item.height,
                        background: item.backgroundColor || 'transparent',
                        'text-align': item.align,
                        'font-size': item.fontSize + 'px',
                        'border-radius': item.radius + 'px',
                      }"
                      style="object-fit: contain"
                    />
                  </div>
                  <!-- images view and settings *************** -->
                  <!-- Paragraph view and settings *************** -->
                  <div
                    v-if="item.type === 'paragraph'"
                    :style="{
                      width: item.width,
                      height: item.height,
                      background: item.backgroundColor || 'transparent',
                      'text-align': item.align,
                      'font-size': item.fontSize + 'px',
                      'border-radius': item.radius + 'px',
                      color: item.color,
                    }"
                  >
                    <p style="width: 100%; height: 100%">{{ item.content }}</p>
                  </div>
                  <!-- Paragraph view and settings *************** -->
                  <!-- input view and settings *************** -->
                  <div
                    v-if="item.type === 'text-display'"
                    :style="{
                      width: item.width,
                      height: item.height,
                      'text-align': item.align,
                      'font-size': item.fontSize + 'px',
                      color: item.color,
                    }"
                  >
                    <label for="">
                      {{ item.label }}
                      <span v-if="item.required" class="text-red-500">*</span>
                      <input
                        :type="item.inputType"
                        :placeholder="item.placeholder"
                        :required="item.required"
                        v-model="formData[item.label]"
                        :style="{
                          background: item.backgroundColor || 'transparent',
                          'border-radius': item.radius + 'px',
                        }"
                        class="w-full h-full px-2 bg-transparent border p-3 focus:outline-none"
                      />
                      <span
                        v-if="item.required && !formData[item.label]"
                        class="text-red-600 text-sm"
                      >
                        {{ item.label }} is required.
                      </span>
                    </label>
                  </div>
                  <!-- input view and settings *************** -->
                  <!-- divider view and settings *************** -->
                  <div
                    v-if="item.type === 'divider'"
                    :style="{
                      width: item.width,
                      height: item.height,
                    }"
                  >
                    <div
                      :style="{
                        background: item.backgroundColor,
                        width: item.width,
                        height: item.height,
                        float: item.align,
                      }"
                    ></div>
                  </div>
                  <!-- divider view and settings *************** -->
                </div>
              </div>
            </div>
          </div>
        </template>
        <div v-if="elem.columns"></div>

        <div v-for="(item, index) in elem.items" :key="item.id">
          <div></div>
        </div>
      </div>
    </div>

    <div v-if="actionsButton">
      <a :href="actionsButton.gotopage">{{ actionsButton.gotopage }}</a>
    </div>

    <!-- Render HTML -->
    <!-- <div ref="htmlContainer"></div> -->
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
      actionsButton: [],
      formData: {},
      headingText: "",
      businessId: "",
      businessIdgetData: [],
      selectedBusinessId: null,
      pageSections: [],
      pageSlugView: "",
      indexitem: "",
    };
  },
  async created() {
    const slug = this.$route.params.slug;
    try {
      const res = await axios.get(`/api/pages/${slug}`);
      this.page = res.data;

      // Wait until DOM is ready
      this.$nextTick(() => {
        // this.renderPageContent();
      });
    } catch (err) {
      this.page = {
        title: "Page not found",
        content: "<p>The page you are looking for does not exist.</p>",
      };
    }

    this.pageDataReq();
    this.businessesgetReq();
    const fullUrl = window.location.href;
    console.log("Full URL:", fullUrl);
    const pageSlug = this.$route.params.slug;
    console.log("Slug:", pageSlug);
    this.pageSlugView = pageSlug;
  },
  methods: {
    async pageDataReq(event) {
      const selectedPageId = this.page.id; // Use directly from data
      console.log("page", this.page);
      if (!selectedPageId) return;
      this.formElements = "";
      try {
        const res = await axios.get(`/api/get-page-data/${selectedPageId}`);
        console.log(res.data.data.fields);
        let parsedFields = res.data.data.fields;
        this.businessId = res.data.data.business_id;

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
            console.log("Action for", e.id, "=>", response.data);
            // Do something with the response if needed, e.g., save it:
            this.actionsButton = JSON.parse(response.data.data);
          } catch (error) {
            console.error("Failed to fetch action for ID:", e.id, error);
          }
        }
      }
    },

    // goToSinglePage() {
    //   this.$router.push({
    //     name: "SinglePage",
    //     query: {
    //       data: JSON.stringify(this.formData),
    //       title: headingText,
    //     },
    //   });
    // },

    formSubmit(e) {
      e.preventDefault(); // Prevent the default form submission
      const hasError = this.formElements.some(
        (field) => field.required && !this.formData[field.label]
      );

      if (hasError) {
        alert("Please fill all required fields.");
        return;
      }

      this.$nextTick(() => {
        // Get the heading text after DOM updates
        const headingTextval =
          document.getElementById("main-title")?.textContent.trim() || "";
        this.headingText = headingTextval;

        axios
          .post("/api/submit-form", {
            businessId: this.businessId,
            formData: this.formData,
            pageTitle: this.headingText,
            pageSlug: this.headingText
              .toLowerCase()
              .replace(/\s+/g, "-")
              .replace(/[^a-z\-]/g, ""),
          })
          .then((response) => {
            console.log("Success:", response.data);
          })
          .catch((error) => {
            console.error("Error:", error.response?.data || error.message);
          });
      });
    },
    async businessesgetReq() {
      try {
        const res = await axios.get("/api/businesses");
        this.businessIdgetData = res.data; // correctly assign the response data
      } catch (error) {
        console.error("Error fetching businesses:", error);
      }
    },
    getAllProdect() {
      if (!this.selectedBusinessId) {
        console.warn("No business selected");
        return;
      }

      axios
        .get(`/api/get-prodect/${this.selectedBusinessId}`)
        .then((response) => {
          console.log("Product data:", response.data);
          this.products = response.data; // or however you want to store it
          this.pageSections = response.data;
          console.log(this.pageSections);
        })
        .catch((error) => {
          console.error("Error fetching products:", error);
        });
    },
  },
};
</script>
