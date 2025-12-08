<template>
  <div class="">
    <div class="flex justify-between items-center">
      <h2>Add Income</h2>
      <button @click="$emit('close')">
        <i data-feather="x-circle" class="w-4 h-4"></i>
      </button>
    </div>
    <div>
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
              class=""
              :style="{ width: 100 / elem.columns + '%', background: elem.boxbg }"
            >
              <div
                v-for="(item, idx) in (elem.items || []).filter(
                  (i) => i.column === index
                )"
                :key="idx"
                :class="['    ']"
                class="relative"
              >
                <div class="">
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
                      <button v-else-if="item.buttonType == 'submit'" @click="formSubmit">
                        {{ item.buttonType }}
                      </button>
                      <!-- PaymentSubmit Button  -->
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
                        name="radio"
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
                  <!-- category view and settings *************** -->
                  <div
                    v-if="item.type === 'category'"
                    :style="{
                      width: item.width,
                      height: item.height,
                    }"
                  >
                    {{ item.label }}
                    <!-- {{ item.dynamicdata }}
                        {{ item.valueCategory }} -->
                    <div>
                      {{ getAllCategory(item.valueCategory) }}
                    </div>

                    <select
                      class="border p-1 py-3 w-full text-sm text-gray-700 dark:text-gray-200"
                      v-model="formData[item.label + '_' + idx]"
                    >
                      <option
                        v-for="(value, ind) in filteredCategory"
                        :value="JSON.parse(value.form_json)[item.dynamicdata]"
                        class="truncate w-60"
                      >
                        {{ JSON.parse(value.form_json)[item.dynamicdata] }}
                      </option>
                    </select>
                  </div>
                  <!-- category view and settings *************** -->
                </div>
              </div>
            </div>
          </div></template
        >
      </div>
    </div>
  </div>
</template>
<script>
import axios from "axios";
export default {
  name: "IncomeCategory",
  props: {
    userSelectBusinss: {
      type: String,
      required: true,
    },
  },
  data() {
    return {
      responseBusiness: null,
      userBusinss: [],
      formData: {},
      formElements: [],
      page: {},
      filteredCategory: [],
      pageSections: [],
    };
  },
  async created() {
    // const business = this.userBusinss;
    // this.businessSlugPayments = business;
    // const slug = "income-form";
    // this.slugPayments = slug;
    // const token = localStorage.getItem("token");
    // try {
    //   const response = await axios.get(`/api/inno/${business}/${slug}`, {
    //     headers: { Authorization: `Bearer ${token}` },
    //   });
    //   console.log(response);
    // } catch (error) {
    //   console.error("Failed to load business page data:", error);
    //   this.formElements = [];
    //   this.page = {
    //     title: "Page not found",
    //     content: "<p>The page you are looking for does not exist.</p>",
    //   };
    // }
  },

  mounted() {
    this.getAllBusiness();
  },
  methods: {
    async getAllBusiness() {
      try {
        const res = await axios.get("/api/businesses");
        this.responseBusiness = res.data;
        console.log("Businesses:", res.data, "Selected:", this.userSelectBusinss);

        if (this.responseBusiness.length > 0) {
          // 🔹 Find the business that matches userSelectBusinss
          const selectedBusiness = this.responseBusiness.find(
            (biz) => biz.id === this.userSelectBusinss
          );

          if (selectedBusiness) {
            this.userBusinss = selectedBusiness.business_slug;
            console.log("Matched business slug:", this.userBusinss);

            // ✅ Now fetch data with slug
            this.loadBusinessPage("income-category");

            // ✅ Also fetch products for this business ID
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

        console.log("Income form response:", response.data);
        this.formElements = Array.isArray(data.fields)
          ? data.fields
          : JSON.parse(data.fields ?? "[]");
        console.log(this.formElements);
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
      console.log(business_id);
      // if (!this.selectedBusinessId) {
      //   console.warn("No business selected");
      //   return;
      // }

      axios
        .get(`/api/get-prodect/${business_id}`)
        .then((response) => {
          console.log("Product data:", response.data);
          this.products = response.data; // or however you want to store it
          this.pageSections = response.data;
          console.log(this.userSelectBusinss);

          this.newitemsArr = this.pageSections.filter((product) =>
            this.addToCartArr.includes(product.id)
          );
          this.getAllSelectedCarts();
          console.log("addtocart", this.newitemsArr);
        })
        .catch((error) => {
          console.error("Error fetching products:", error);
        });
    },
    getAllCategory(title) {
      this.filteredCategory = this.pageSections.filter(
        (section) => section.title === title
      );
    },
  },
};
</script>
