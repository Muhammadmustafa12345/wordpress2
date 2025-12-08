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
        <div class="mx-auto p-6 bg-white rounded-lg">
          <!-- Contact Information -->

          <form>
            <div class="mb-8">
              <h2 class="text-lg font-bold mb-1">Contact information</h2>
              <p class="text-sm text-gray-600 mb-3">
                We'll use this email to send you details and updates about your order.
              </p>
              <input
                type="email"
                placeholder="Email address"
                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black"
                v-model="formDataPayment.contactInformation"
              />
              <p class="text-xs text-gray-500 mt-1">
                You are currently checking out as a guest.
              </p>
            </div>

            <!-- Shipping Address -->
            <div>
              <h2 class="text-lg font-bold mb-1">Shipping address</h2>
              <p class="text-sm text-gray-600 mb-3">
                Enter the address where you want your order delivered.
              </p>

              <!-- Country/Region -->
              <div class="mb-3">
                <label class="block text-xs font-semibold mb-1">Country/Region</label>
                <select
                  class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black"
                  v-model="formDataPayment.country"
                >
                  <option>Pakistan</option>
                  <option>Islamabad</option>
                  <option>Rawalpindi</option>
                </select>
              </div>

              <!-- First and Last Name -->
              <div class="grid grid-cols-2 gap-3 mb-3">
                <input
                  type="text"
                  placeholder="First name"
                  class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black"
                  v-model="formDataPayment.firstName"
                />
                <input
                  type="text"
                  placeholder="Last name"
                  class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black"
                  v-model="formDataPayment.lastName"
                />
              </div>

              <!-- Address -->
              <div class="mb-3">
                <input
                  type="text"
                  placeholder="Address"
                  class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black"
                  v-model="formDataPayment.address"
                />
              </div>

              <!-- Apartment, suite -->
              <div class="mb-3">
                <input
                  type="text"
                  placeholder="+ Add apartment, suite, etc."
                  class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black"
                  v-model="formDataPayment.apartment"
                />
              </div>

              <!-- City, State -->
              <div class="grid grid-cols-2 gap-3 mb-3">
                <input
                  type="text"
                  placeholder="City"
                  class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black"
                  v-model="formDataPayment.city"
                />
                <select
                  class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black"
                  v-model="formDataPayment.citySelect"
                >
                  <option>Kohat</option>
                  <option>Peshawar</option>
                  <option>Blue Town</option>
                </select>
              </div>

              <!-- ZIP Code & Phone -->
              <div class="grid grid-cols-2 gap-3 mb-3">
                <input
                  type="text"
                  placeholder="ZIP Code"
                  class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black"
                  v-model="formDataPayment.zipCode"
                />
                <input
                  type="text"
                  placeholder="Phone (optional)"
                  class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black"
                  v-model="formDataPayment.phoneNumber"
                />
              </div>
            </div>

            <!-- Payment Options -->
            <div class="mb-6">
              <h2 class="text-lg font-bold mb-3">Payment options</h2>
              <label
                class="block border border-gray-300 rounded-md p-4 cursor-pointer hover:border-black"
              >
                <div class="flex items-center justify-between">
                  <div class="flex items-center">
                    <input
                      type="radio"
                      name="payment"
                      value="credit"
                      class="w-4 h-4 text-black border-gray-300 focus:ring-black"
                    />
                    <span class="ml-3 text-sm font-medium">Credit Card</span>
                  </div>
                  <div class="flex gap-1">
                    <img
                      src="https://upload.wikimedia.org/wikipedia/commons/4/41/Visa_Logo.png"
                      alt="Visa"
                      class="h-5"
                    />
                    <img
                      src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg"
                      alt="MasterCard"
                      class="h-5"
                    />
                    <img
                      src="https://upload.wikimedia.org/wikipedia/commons/3/30/American_Express_logo.svg"
                      alt="AmEx"
                      class="h-5"
                    />
                    <img
                      src="https://upload.wikimedia.org/wikipedia/commons/5/5a/Discover_Card_logo.svg"
                      alt="Discover"
                      class="h-5"
                    />
                  </div>
                </div>
                <p class="mt-2 text-xs text-gray-600">
                  Pay securely using your credit card.
                </p>
              </label>
            </div>

            <!-- Add a note -->
            <div class="flex items-center mb-6">
              <input
                type="checkbox"
                id="note"
                class="w-4 h-4 text-black border-gray-300 focus:ring-black"
              />
              <label for="note" class="ml-2 text-sm">Add a note to your order</label>
            </div>

            <hr class="mb-4" />

            <!-- Agreement Text -->
            <p class="text-xs text-gray-600 mb-6">
              By proceeding with your purchase you agree to our
              <a href="#" class="underline">Terms and Conditions</a> and
              <a href="#" class="underline">Privacy Policy</a>.
            </p>

            <!-- Buttons -->
            <div class="flex justify-between items-center">
              <a
                href="http://127.0.0.1:3040/add-to-cart"
                class="text-sm text-pink-600 flex items-center"
              >
                <span class="mr-1">&larr;</span> Return to Cart
              </a>
              <button
                class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-2 rounded-md text-sm font-medium"
                @click="submitPayment"
              >
                Continue to Payment
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Right sidebar -->
      <div class="col-span-4">
        <div class="border p-3">
          <h3>Order summary</h3>
          <div>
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
                      :alt="
                        JSON.parse(product.form_json)['Product Name'] || 'Product Image'
                      "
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
                      class="font-bold"
                    >
                      {{ value }}
                    </h2>
                    <p
                      v-else-if="key.toLowerCase().includes('description')"
                      class="text-gray-600 text-[12px]"
                    >
                      {{ shortText(value, 50) }}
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
            </div>
          </div>

          <div class="flex justify-between">
            <div>Total MRP :</div>
            <div>
              <i class="fa fa-dollar"></i> <span>{{ priceitemMRP }}</span>
            </div>
          </div>
          <hr />
          <div class="flex justify-between my-3 font-bold">
            <div>Total Amount :</div>
            <div>
              <i class="fa fa-dollar"></i> <span>{{ priceitemMRP }}</span>
            </div>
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
      page: {
        title: "",
        content: "",
      },
      formDataPayment: {},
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
    submitPayment(e) {
      e.preventDefault();

      console.log(this.formDataPayment);
    },
  },
};
</script>
