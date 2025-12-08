<template>
  <div class="relative">
    <div class="grid grid-cols-2 gap-2">
      <div class="py-20 px-60">
        <h2 class="text-3xl font-semibold text-gray-900 mb-2">Business Information</h2>

        <form @submit.prevent="handleSubmit" class="space-y-5">
          <!-- Business Name -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1"
              >Business Name*</label
            >
            <input
              v-model="business.business"
              type="text"
              class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
              required
            />
          </div>

          <!-- Business Type + Founding Date -->
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1"
                >Business Type*</label
              >
              <select
                v-model="business.business_type"
                class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
              >
                <option disabled value="">Select type</option>
                <option>Private</option>
                <option>Public</option>
                <option>Startup</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1"
                >Founding Date</label
              >
              <input
                v-model="business.founding_date"
                type="date"
                class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
              />
            </div>
          </div>

          <!-- Address -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1"
              >Business Address</label
            >
            <input
              v-model="business.business_address"
              type="text"
              class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
            />
          </div>

          <!-- Phone + Email -->
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1"
                >Contact Phone*</label
              >
              <input
                v-model="business.contact_phone"
                type="text"
                class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1"
                >Business Email</label
              >
              <input
                v-model="business.business_email"
                type="email"
                class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
              />
            </div>
          </div>

          <!-- Category -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1"
              >Business Category*</label
            >
            <select
              v-model="business.business_category"
              class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
            >
              <option disabled value="">Select a category</option>
              <option>Technology</option>
              <option>Healthcare</option>
              <option>Retail</option>
              <option>Finance</option>
            </select>
          </div>

          <!-- Description -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1"
              >Business Description</label
            >
            <textarea
              v-model="business.business_description"
              rows="3"
              class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
            ></textarea>
          </div>

          <!-- Logo Upload -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1"
              >Business Logo</label
            >
            <input
              type="file"
              @change="handleFileUpload"
              class="w-full border px-4 py-2 rounded-lg"
            />
            <div v-if="business.business_logo" class="mt-2">
              <img
                :src="business.business_logo"
                alt="Business Logo"
                class="h-16 rounded"
              />
            </div>
          </div>

          <!-- Buttons -->
          <div class="flex justify-between">
            <button
              type="button"
              class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300"
            >
              Back
            </button>
            <button
              type="submit"
              class="px-6 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700"
            >
              Continue →
            </button>
          </div>
        </form>
        <footer class="text-xs text-gray-400 text-center mt-10">
          © 2025 InnoCode, All rights reserved
        </footer>
      </div>
      <div class="hidden md:flex items-center justify-center bg-blue-600 rounded-2xl">
        <img
          class="w-[500px]"
          src="https://ivoryia.com/wp-content/uploads/2022/01/4040105.png"
          alt="illustration"
        />
      </div>
    </div>
    <div
      class="w-full bg-white h-full absolute top-0 flex flex-col justify-center items-center"
      v-if="welcome"
    >
      <h1 class="text-[58px] flex gap-4 animate-fade z-10">
        <img
          src="/public/im/200.gif"
          alt="Celebration"
          class="w-24 h-24 -mt-6"
          style="transform: rotate(280deg)"
        />
        Welcome <span>{{ userInformation || "User" }} </span>
        <img src="/public/im/200.gif" alt="Celebration" class="w-24 h-24 -mt-6" />
      </h1>

      <h3 class="text-[24px] animate-fade z-10" style="animation-delay: 0.4s">
        Your Business : <span>{{ business.business || "Business Name" }}</span>
      </h3>
      <div class="absolute w-full">
        <img
          src="/public/im/confetti-gif-6.gif"
          class="w-full"
          style="filter: invert(1) opacity(0.5)"
          alt=""
        />
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      business: {
        business: "",
        business_type: "",
        founding_date: "",
        business_address: "",
        contact_phone: "",
        business_email: "",
        business_category: "",
        business_description: "",
        business_logo: "",
      },
      welcome: false,
      userInformation: "",
    };
  },
  async created() {
    axios
      .get("/api/user-name")
      .then((res) => {
        this.userInformation = res.data.name;
      })
      .catch((error) => {
        console.log(error);
      });
  },
  methods: {
    handleFileUpload(event) {
      const file = event.target.files[0];
      if (file) {
        this.business.business_logo = file; // keep the File object
      }
    },

    handleSubmit() {
      console.log("Submitting business data:", this.business);

      const formData = new FormData();

      // Append fields to FormData
      Object.keys(this.business).forEach((key) => {
        formData.append(key, this.business[key]);
      });

      // Axios POST request
      axios
        .post(`/api/businesses`, formData, {
          headers: {
            "Content-Type": "multipart/form-data",
          },
        })
        .then((res) => {
          console.log("Business created successfully:", res.data);
          if (res.data.homePageId) {
            localStorage.setItem("lastSelectedPage", res.data.homePageId);
          }
          this.welcome = true; // Show welcome screen
          setTimeout(() => {
            this.$router.push("/dashboard"); // if using Vue Router
          }, 7000);
        })
        .catch((error) => {
          console.error("Error creating business:", error.response?.data || error);
        });
    },
  },
};
</script>

<style>
@keyframes fade {
  0% {
    opacity: 0;
    transform: translateY(10px);
  }
  100% {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade {
  animation: fade 0.8s ease-in-out forwards;
}
</style>
