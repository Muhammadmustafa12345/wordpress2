<template>
  <div class="p-4">
    <!-- Tabs changes section -->
    <div class="flex rounded-lg bg-[#0000000A] p-0.5 text-[#00000099] w-fit">
      <div class="text-[#BC6AE2] bg-[#fff] rounded-lg p-4 py-2 shadow-2">
        <i class="fa-solid fa-table-list mr-2"></i> Table Info
      </div>
    </div>

    <!-- Table Info -->
    <div class="border-2 rounded-lg border-[#0000000A] p-4 mt-8 relative">
      <div class="flex justify-between items-center">
        <h2 class="text-[20px]">Table Information</h2>
        <div class="flex gap-5">
          <div
            class="w-10 h-10 bg-gray-100 rounded-full flex justify-center items-center cursor-pointer select-none"
          >
            <i class="fa-regular fa-trash-can"></i>
          </div>
          <div
            class="w-10 h-10 bg-gray-100 rounded-full flex justify-center items-center cursor-pointer select-none"
            @click="addRow"
          >
            +
          </div>
        </div>
      </div>

      <div class="grid grid-cols-10 px-2">
        <div class="mr-2 py-2 col-span-3">Full Name</div>
        <div class="mr-2 pl-1 py-2 col-span-2">Business Type</div>
        <div class="mr-2 pl-1 py-2 col-span-1">Length</div>
        <div class="mr-2 pl-2 py-2 col-span-1">Checkbox</div>
        <div class="mr-2 pl-2 py-2 col-span-2">Timestamp</div>
        <div class="py-2 pl-2 col-span-1">Action</div>
      </div>

      <form @submit.prevent="submitForm" class="relative">
        <div
          v-for="(row, index) in rows"
          :key="index"
          class="grid grid-cols-10 rounded-xl border-1 p-1 border-[#e9e9e9] text-[14px] mt-2"
        >
          <input
            type="text"
            v-model="row.fullName"
            class="mr-2 p-1 rounded-lg border-1 border-[#e9e9e9] bg-[#f3f3f3] col-span-3"
            placeholder="Full Name ..."
          />

          <select
            v-model="row.businessType"
            class="mr-2 p-1 rounded-lg border-1 border-[#e9e9e9] col-span-2"
          >
            <option value="" disabled selected>Business Type ...</option>
            <option value="1">1</option>
            <option value="2">2</option>
          </select>

          <input
            type="text"
            v-model="row.length"
            class="mr-2 p-1 rounded-lg border-1 border-[#e9e9e9] col-span-1"
            placeholder="Length"
          />

          <div class="mr-2 p-1 col-span-1 text-center">
            <input
              type="checkbox"
              v-model="row.checkbox"
              class="w-5 h-5 border-2 border-[#f7f7f7]"
            />
          </div>

          <select
            v-model="row.timestamp"
            class="mr-2 p-1 rounded-lg border-1 border-[#e9e9e9] col-span-2 bg-[#f3f3f3]"
          >
            <option value="" disabled selected>Timestamp</option>
            <option value="1">1</option>
            <option value="2">2</option>
          </select>

          <div class="p-1 text-2xl col-span-1">
            <div
              class="w-7 h-7 bg-gray-100 rounded-full flex justify-center items-center cursor-pointer select-none"
              @click="removeRow(index)"
            >
              -
            </div>
          </div>
        </div>

        <div class="absolute -bottom-20 -right-4 select-none">
          <button
            type="submit"
            class="bg-black p-2 px-14 text-white rounded-lg cursor-pointer flex justify-center items-center"
          >
            ADD
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRoute } from 'vue-router';



const route = useRoute();
const table_id = route.params.table_id;

const rows = ref([
  {
    fullName: '',
    businessType: '',
    length: '',
    checkbox: false,
    timestamp: '',
  },
]);

const addRow = () => {
  rows.value.push({
    fullName: '',
    businessType: '',
    length: '',
    checkbox: false,
    timestamp: '',
  });
};

const removeRow = (index) => {
  rows.value.splice(index, 1);
};

const submitForm = () => {
  console.log('Form Submitted:', rows.value);
  // Handle API or state logic here
};
</script>
