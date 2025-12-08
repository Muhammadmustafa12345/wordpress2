<template>
  <div>
    <div class="flex justify-between items-center">
      <!-- <h2>{{ pageType }}</h2> -->
      <div></div>
      <button @click="$emit('close')">
        <i data-feather="x-circle" class="w-4 h-4"></i>
      </button>
    </div>

    <div>
      <!-- Loop through form elements -->
      <div v-for="(elem, index) in formElements" :key="elem.id">
        <template v-if="elem.type === 'container'">
          <div
            class="flex gap-2 m-auto"
            :style="{
              color: elem.color,
              width: elem.width,
              background: elem.backgroundColor,
            }"
          >
            <div
              v-for="(colIndex, index) in elem.columns"
              :key="index"
              :style="{ width: 100 / elem.columns + '%', background: elem.boxbg }"
            >
              <div
                v-for="(item, idx) in (elem.items || []).filter(
                  (i) => i.column === index
                )"
                :key="idx"
                class="relative"
              >
                <div>
                  <!-- Text and Buttons *************** -->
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
                      {{ item.content || pageSections[0]?.product }}
                    </h2>

                    <div v-if="item.type === 'button'">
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

                      <!-- Regular Buttons -->
                      <button v-else-if="item.buttonType == 'submit'" @click="formSubmit">
                        {{ item.buttonType }}
                      </button>
                      <button
                        v-else-if="item.buttonType == 'paymentsubmit'"
                        @click="paymentSubmit"
                      >
                        {{ item.label }}
                      </button>
                      <button
                        v-else-if="item.buttonType == 'addgeneral'"
                        @click="addGeneral"
                      >
                        {{ item.label }}
                      </button>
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
                      >
                        {{ item.label }}
                      </button>
                    </div>
                  </div>

                  <!-- Input *************** -->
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
                    <label>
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

                  <!-- Category *************** -->
                  <div
                    v-if="item.type === 'category'"
                    :style="{ width: item.width, height: item.height }"
                  >
                    {{ item.label }}
                    <select
                      class="border p-1 py-3 w-full text-sm text-gray-700 dark:text-gray-200"
                      v-model="formData[item.label + '_' + idx]"
                    >
                      <option
                        v-for="(value, ind) in categoriesByTitle(item.valueCategory)"
                        :key="ind"
                        :value="JSON.parse(value.form_json)[item.dynamicdata]"
                        class="truncate w-60"
                      >
                        {{ JSON.parse(value.form_json)[item.dynamicdata] }}
                      </option>
                    </select>
                  </div>
                  <!-- Category *************** -->
                </div>
              </div>
            </div>
          </div>
        </template>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  name: "DynamicPage",
  props: {
    userSelectBusinss: {
      type: [String, Number, Object],
      required: true,
    },
    pageType: {
      type: String,
    },
  },
  data() {
    return {
      responseBusiness: null,
      userBusinss: null,
      formData: {},
      formElements: [],
      page: {},
      pageSections: [],
    };
  },
  computed: {
    // ✅ Safe computed for categories
    categoriesByTitle() {
      return (title) => this.pageSections.filter((section) => section.title === title);
    },
  },
  mounted() {
    this.getAllBusiness();
  },
  methods: {
    async getAllBusiness() {
      try {
        const res = await axios.get("/api/businesses");
        this.responseBusiness = res.data;

        if (this.responseBusiness.length > 0) {
          const selectedBusiness = this.responseBusiness.find(
            (biz) => biz.id === this.userSelectBusinss
          );

          if (selectedBusiness) {
            this.userBusinss = selectedBusiness.business_slug;

            // Load form
            await this.loadBusinessPage(this.pageType);

            // Load products
            this.getAllProdect(selectedBusiness.id);
          } else {
            console.warn(
              "No business matched userSelectBusinss:",
              this.userSelectBusinss
            );
          }
        }
      } catch (err) {
        console.error("Error fetching businesses:", err);
      }
    },

    async loadBusinessPage(slug) {
      const business = this.userBusinss;
      const token = localStorage.getItem("token");

      try {
        const response = await axios.get(`/api/inno/${business}/${slug}`, {
          headers: { Authorization: `Bearer ${token}` },
        });

        const data = response.data.data;
        this.formElements = Array.isArray(data.fields)
          ? data.fields
          : JSON.parse(data.fields ?? "[]");
      } catch (error) {
        console.error("Failed to load business page data:", error);
        this.formElements = [];
        this.page = {
          title: "Page not found",
          content: "<p>The page you are looking for does not exist.</p>",
        };
      }
    },

    getAllProdect(business_id) {
      axios
        .get(`/api/get-prodect/${business_id}`)
        .then((response) => {
          this.pageSections = response.data;
        })
        .catch((error) => {
          console.error("Error fetching products:", error);
        });
    },
  },
};
</script>
