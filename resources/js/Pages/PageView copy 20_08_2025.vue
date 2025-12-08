<template>
  <div class="w-[1200px] m-auto">
    <!-- <h1 class="text-3xl font-bold mb-4">{{ page.title }}</h1> -->
    {{ formElements }}
    <div>
      <div class="flex justify-between col-span-full">
        <div></div>
        <div class="flex justify-between gap-4 py-4">
          <div class="relative">
            <i class="fa-regular fa-bell"></i>
            <!-- <span
              class="absolute -top-3 -right-3 bg-red-500 text-white text-[10px] w-5 h-5 rounded-full flex justify-center items-center cart-shoping"
              >0</span
            > -->
          </div>
          <div class="relative">
            <i class="fa-regular fa-envelope"></i>
            <!-- <span
              class="absolute -top-3 -right-3 bg-red-500 text-white text-[10px] w-5 h-5 rounded-full flex justify-center items-center cart-shoping"
              >0</span
            > -->
          </div>
          <div class="relative">
            <a href="http://127.0.0.1:3040/add-to-cart">
              <i class="fa-solid fa-cart-arrow-down"></i
              ><span
                v-if="cartItems != 0"
                class="absolute -top-3 -right-3 bg-red-500 text-white text-[10px] w-5 h-5 rounded-full flex justify-center items-center cart-shoping"
                >{{ cartItems }}</span
              >
            </a>
          </div>
        </div>
      </div>
      <!-- <div>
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
      </div> -->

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
                            <strong></strong> {{ key }}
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
                        <div v-else>
                          <input
                            v-if="item.buttonType === 'submit'"
                            :type="item.inputType"
                            @click="formSubmit"
                            style="background: red"
                          />
                          <button
                            v-else-if="item.buttonType === 'addtocart'"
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
                            @click="addToCart(pageSections[indexitem].id)"
                          >
                            {{ item.label }}
                          </button>
                        </div>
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
                    <!-- ✅ Preview rendering for viewitemsloop -->
                    <div
                      v-if="item.type === 'viewitemsloop'"
                      class="grid gap-2"
                      :class="item.classes || ''"
                      :style="{
                        width: item.width,
                        height: item.height,
                        background: item.backgroundColor,
                        padding: item.padding,
                        margin: item.margin,
                        'border-radius': item.radius,
                      }"
                    >
                      <!-- Loop through child loop items -->
                      <div
                        v-for="(loopItem, loopIdx) in item.loopsitems || []"
                        :key="loopItem.id || loopIdx"
                        :class="item.classesChild || ''"
                      >
                        <!-- Resolve data from DB JSON -->
                        <template v-if="pageSections[indexitem]">
                          <template v-if="JSON.parse(pageSections[indexitem].form_json)">
                            <!-- TEXT (viewtitle) -->
                            <component
                              v-if="loopItem.type === 'viewtitle'"
                              :is="loopItem.defaultTag || 'div'"
                              :style="{
                                color: loopItem.color,
                                background: loopItem.backgroundColor,
                                'font-size': loopItem.fontSize,
                                padding: loopItem.padding,
                                margin: loopItem.margin,
                                'border-radius': loopItem.radius,
                                'text-align': loopItem.align,
                              }"
                            >
                              {{
                                JSON.parse(pageSections[indexitem].form_json)[
                                  loopItem.setvalue
                                ] || loopItem.content
                              }}
                            </component>

                            <!-- IMAGE -->
                            <img
                              v-else-if="loopItem.type === 'viewimage'"
                              :src="
                                JSON.parse(pageSections[indexitem].form_json)[
                                  loopItem.setvalue
                                ]
                              "
                              :alt="loopItem.label || 'Image'"
                              :style="{
                                width: loopItem.width,
                                height: loopItem.height,
                                padding: loopItem.padding,
                                margin: loopItem.margin,
                                'border-radius': loopItem.radius,
                              }"
                            />

                            <!-- BUTTON -->
                            <button
                              v-else-if="loopItem.type === 'button'"
                              :style="{
                                background: loopItem.backgroundColor,
                                color: loopItem.color,
                                padding: loopItem.padding,
                                margin: loopItem.margin,
                                'font-size': loopItem.fontSize,
                                'border-radius': loopItem.radius,
                                cursor: 'pointer',
                              }"
                            >
                              {{ loopItem.label }}
                            </button>

                            <!-- FALLBACK -->
                            <div v-else>{{ loopItem.type }} not supported</div>
                          </template>
                        </template>
                      </div>
                    </div>

                    <!-- view title view and settings *************** -->
                    <!-- <div
                      v-if="item.type === 'viewtitle'"
                      :style="{
                        width: item.width,
                        height: item.height,
                      }"
                    >
                      <h2 v-if="item.type === 'viewtitle'">
                        <div v-if="pageSections[indexitem]">
                          <div v-if="JSON.parse(pageSections[indexitem].form_json)">
                            {{
                              JSON.parse(pageSections[indexitem].form_json)[item.setvalue]
                            }}
                          </div>
                        </div>
                      </h2>
                    </div> -->
                    <!-- view title view and settings *************** -->
                    <!-- view Image view and settings *************** -->
                    <!-- <div
                      v-if="item.type === 'viewimage'"
                      :style="{ width: item.width, height: item.height }"
                    >
                      <img
                        v-if="
                          pageSections[indexitem] &&
                          JSON.parse(pageSections[indexitem].form_json)
                        "
                        :src="
                          JSON.parse(pageSections[indexitem].form_json)[item.setvalue]
                        "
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
                    </div> -->

                    <!-- view Image view and settings *************** -->
                  </div>
                </div>
              </div>
            </div>
          </template>

          <div v-for="(item, index) in elem.items" :key="item.id">
            <div></div>
          </div>
        </div>
      </div>
    </div>
    <div>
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
                  <!-- Loops view and settings *************** -->
                  <div
                    v-if="item.type === 'viewitemsloop'"
                    :style="{
                      width: item.width,
                      height: item.height,
                    }"
                    class="border p-2 bg-gray-100"
                    @dragover.prevent
                    @drop="onDropLoop($event, index, item)"
                  >
                    <div
                      v-for="(loopItem, loopIdx) in item.loopsitems || []"
                      :key="loopItem.id || loopIdx"
                      :class="[
                        'bg-white p-2 my-1 border rounded cursor-move',
                        selectedIndex !== null &&
                        selectedItemIndex !== null &&
                        formElements[selectedIndex]?.loopsitems?.[selectedItemIndex]
                          ?.id === loopItem.id
                          ? 'ring-2 ring-blue-500'
                          : '',
                      ]"
                      @click="selectLoopItem(index, itemIdx, loopIdx, loopItem)"
                    >
                      <!-- Now reuse your normal element rendering -->
                      <component
                        :is="'div'"
                        v-if="loopItem.type === 'viewtitle'"
                        :style="{
                          width: loopItem.width,
                          height: loopItem.height,
                          color: loopItem.color,
                          background: loopItem.backgroundColor,
                          'font-size': loopItem.fontSize + 'px',
                        }"
                      >
                        {{ loopItem.content }}
                      </component>

                      <div v-else-if="loopItem.type === 'viewimage'">
                        <img src="" alt="ddd" />
                        {{ loopItem.content }}
                      </div>
                      <div v-else-if="loopItem.type === 'button'">
                        {{ loopItem.type }}
                      </div>

                      <!-- Add more child-type renderers here just like your main container -->
                    </div>
                  </div>
                  <!-- Loops view and settings *************** -->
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
import { toast } from "vue3-toastify";
import "vue3-toastify/dist/index.css";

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
      addToCartArr: [],
      cartItems: 0,
    };
  },
  async created() {
    const business = this.$route.params.business;
    const slug = this.$route.params.slug;

    try {
      const response = await axios.get(`/api/inno/${business}/${slug}`);
      const data = response.data.data;

      if (!data) throw new Error("Invalid data");

      // Save business + page IDs
      this.businessId = data.business_id;
      this.pageId = data.page_id;

      // Parse fields JSON safely
      this.formElements = Array.isArray(data.fields)
        ? data.fields
        : JSON.parse(data.fields ?? "[]");

      this.getstepsActions(this.formElements); // <-- your logic

      console.log("Loaded formElements:", this.formElements);
    } catch (error) {
      console.error("Failed to load business page data:", error);
      this.formElements = [];
      this.page = {
        title: "Page not found",
        content: "<p>The page you are looking for does not exist.</p>",
      };
    }

    const fullUrl = window.location.href;
    console.log("Full URL:", fullUrl);
    const pageSlug = this.$route.params.slug;
    this.pageSlugView = pageSlug;

    const savedItems = JSON.parse(localStorage.getItem("cartItems")) || [];
    this.addToCartArr = savedItems;
    this.cartItems = savedItems.length;

    this.businessesgetReq(business);
  },
  methods: {
    async pageDataReq(event) {
      const selectedPageId = this.page.id; // Use directly from data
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
      // Validate required fields
      const missingFields = this.formElements[0].items.filter(
        (field) => field.required && !this.formData[field.label]
      );

      if (missingFields.length > 0) {
        toast.error(`Please fill all required fields.`);
        return; // ⛔ Stop submission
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
            toast.success(response.data.message);
            this.formData = {};
          })
          .catch((error) => {
            console.error("Error:", error.response?.data || error.message);
          });
      });
    },
    async businessesgetReq(business_slug) {
      try {
        const res = await axios.get(`/api/businesses/${business_slug}`);
        this.businessIdgetData = res.data; // correctly assign the response data
        console.log(res.data[0].id);
        this.getAllProdect(res.data[0].id);
      } catch (error) {
        console.error("Error fetching businesses:", error);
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
          console.log(this.pageSections);
        })
        .catch((error) => {
          console.error("Error fetching products:", error);
        });
    },

    addToCart(itemId) {
      if (!this.addToCartArr.includes(itemId)) {
        this.addToCartArr.push(itemId);
        localStorage.setItem("cartItems", JSON.stringify(this.addToCartArr)); // ✅ store array
      }
      console.log(this.addToCartArr);
      this.cartItems = this.addToCartArr.length;
    },
  },
};
</script>
