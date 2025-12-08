<template>
  <div class="w-[1200px] m-auto">
    <!-- <h1 class="text-3xl font-bold mb-4">{{ page.title }}</h1> -->

    <div class="flex justify-between">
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
    <div class="grid grid-cols-12 gap-3">
      <!-- Left content -->
      <div class="col-span-8 space-y-3 gap-3 border p-3">
        <!-- <div class="grid grid-cols-6" v-for="(item, index) in newitemsArr">
          {{ item }}
          <div class="col-span-2">
            <img
              src="https://via.placeholder.com/600x400"
              alt="Product Image"
              class="w-full rounded"
            />
          </div>
          <div class="col-span-4 relative">
            <h2 class="text-2xl font-bold">{{}}</h2>
            <p class="text-gray-600">
              {{ index }}
            </p>
            <span class="absolute top-0 right-0 cursor-pointer hover:text-[18px]">X</span>
          </div>
        </div> -->
        <div
          v-for="product in newitemsArr"
          :key="product.id"
          class="border rounded p-4 mb-4 relative"
        >
          <!-- Parse the JSON -->
          <div v-if="product.form_json">
            <div v-for="(value, key) in JSON.parse(product.form_json)" :key="key">
              <!-- Image first -->
              <div v-if="key.toLowerCase().includes('image')" class="mb-3">
                <img
                  :src="value"
                  :alt="JSON.parse(product.form_json)['Product Name'] || 'Product Image'"
                  class="w-34 rounded object-contain"
                />
              </div>
            </div>

            <!-- Then other fields -->
            <div
              v-for="(value, key) in JSON.parse(product.form_json)"
              :key="'text-' + key"
            >
              <template v-if="!key.toLowerCase().includes('image')">
                <h2
                  v-if="
                    key.toLowerCase().includes('name') ||
                    key.toLowerCase().includes('title')
                  "
                  class="text-[18px] font-bold"
                >
                  {{ value }}
                </h2>
                <p
                  v-else-if="key.toLowerCase().includes('description')"
                  class="text-gray-600"
                >
                  {{ shortText(value, 80) }}
                </p>
                <p
                  v-else-if="key.toLowerCase().includes('price')"
                  class="text-lg font-semibold text-green-600"
                >
                  ${{ value }}
                </p>
                <p v-else>{{ key }}: {{ value }}</p>
              </template>
            </div>
          </div>
          <div
            class="absolute top-2 right-3 cursor-pointer"
            @click="removeCartitem(product.id)"
          >
            X
          </div>
        </div>
      </div>

      <!-- Right sidebar -->
      <div class="col-span-4">
        <div class="border p-3">
          <div>
            Price Details ( <span>{{ cartItems }}</span> item )
          </div>
          <div class="flex justify-between">
            <div>Total MRP :</div>
            <div>
              <i class="fa fa-dollar"></i> <span>{{ priceitemMRP }}</span>
            </div>
          </div>
          <hr />
          <div class="flex justify-between my-3">
            <div>Total Amount :</div>
            <div>
              <i class="fa fa-dollar"></i> <span>{{ priceitemMRP }}</span>
            </div>
          </div>
          <a
            href="http://127.0.0.1:3040/Checkout"
            class="p-2 w-full bg-blue-500 text-center text-white"
          >
            Place Order
          </a>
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
      page: {
        title: "",
        content: "",
      },

      addToCartArr: [],
      cartItems: 0,
      formsAllData: [],
      newitemsArr: [],
      priceitemMRP: 0,

      totalAmount: 0,
    };
  },
  mounted() {
    const savedItems = JSON.parse(localStorage.getItem("cartItems")) || [];
    this.addToCartArr = savedItems;

    this.cartItems = savedItems.length;
    console.log("add", this.addToCartArr);

    this.getItemDBMatchCart();
  },
  methods: {
    getItemDBMatchCart() {
      axios
        .get(`/api/get-item-Cart`)
        .then((res) => {
          // Response from API
          console.log(res.data.forms);
          this.formsAllData = res.data.forms;
          //   this.formsAllData = res.data.forms.map((item) => ({
          //     ...item,
          //     parsedForm: JSON.parse(item.form_json), // store parsed JSON
          //   }));
          this.newitemsArr = this.formsAllData.filter((product) =>
            this.addToCartArr.includes(product.id)
          );
          console.log("new", this.newitemsArr);
          this.cartSummaryPayment();
        })
        .catch((error) => {
          console.error("Error fetching cart items:", error);
        });
    },
    updateCartItems() {
      // Read from localStorage (if persisted)
      const savedItems = JSON.parse(localStorage.getItem("cartItems")) || [];

      // Keep reactive state updated
      this.addToCartArr = savedItems;
      this.cartItems = savedItems.length;
    },
    removeCartitem(itemId) {
      // Remove from the displayed cart list
      this.newitemsArr = this.newitemsArr.filter((item) => item.id !== itemId);

      // Remove from the cart ID list
      this.addToCartArr = this.addToCartArr.filter((id) => id !== itemId);

      // Save updated cart to localStorage
      localStorage.setItem("cartItems", JSON.stringify(this.addToCartArr));
      this.updateCartItems();
      this.cartSummaryPayment();
    },
    cartSummaryPayment() {
      this.priceitemMRP = 0;

      this.newitemsArr.forEach((item) => {
        // Parse the form JSON
        const formData = JSON.parse(item.form_json || "{}");

        // Get the price field (handle both "Price" or lowercase "price")
        let price = formData["Price"] || formData["price"];

        // Remove commas or currency symbols, convert to number
        price = parseFloat((price || "0").toString().replace(/[^0-9.]/g, ""));

        // Add to total
        this.priceitemMRP += price;
      });
    },
    shortText(text, length = 100) {
      if (!text) return "";
      return text.length > length ? text.substring(0, length) + "..." : text;
    },
  },
};
</script>
