<template>
    <div class="">
        <div class="grid grid-cols-10">
            <!-- components sidebar  -->
            <div class="col-span-1 border border-gray-200 p-4 mr-2 rounded-lg">
                <button @click="handleAddComponent('button')"  class="flex justify-between items-center cursor-pointer border border-gray-200 rounded-lg px-3 py-2 mb-4  hover:shadow">Button +</button>
                <button @click="handleAddComponent('input')"  class="flex justify-between items-center cursor-pointer border border-gray-200 rounded-lg px-3 py-2 mb-4  hover:shadow">Input +</button>
                <button @click="handleAddComponent('checkbox')"  class="flex justify-between items-center cursor-pointer border border-gray-200 rounded-lg px-3 py-2 mb-4  hover:shadow">Checkbox +</button>
                <button @click="handleAddComponent('radio')"  class="flex justify-between items-center cursor-pointer border border-gray-200 rounded-lg px-3 py-2 mb-4  hover:shadow">Radio +</button>
                <button @click="handleAddComponent('section')"  class="flex justify-between items-center cursor-pointer border border-gray-200 rounded-lg px-3 py-2 mb-4  hover:shadow">Section +</button>
            </div>
            <!-- components sidebar  -->


            <div class="col-span-6">
                <!-- Tabs changes section  ------>
                <!-- <div
                    class="flex rounded-lg bg-[#0000000A] p-0.5 text-[#00000099] w-fit"
                >
                    <div class="p-4 py-2">
                        <i class="fa-solid fa-briefcase mr-2"></i> Business Info
                    </div>
                    <div class="p-4 py-2">
                        <i class="fa-solid fa-table-list mr-2"></i> Table Info
                    </div>
                    <div
                        class="text-[#BC6AE2] bg-[#fff] rounded-lg p-4 py-2 shadow-2"
                    >
                        <i class="fa-brands fa-wpforms mr-2"></i> Forms Info
                    </div>
                </div> -->
                <!-- 1st side Basic form  ------>
                <div
                    class="border-2 rounded-lg border-[#0000000A] p-4  relative h-96"
                >
                    <div class="">
                        <h2 class="text-[20px]">Form Information</h2>
                        <div
                            v-for="(comp, index) in components"
                            :key="comp.id"
                            class="mb-2 p-2 border rounded cursor-pointer"
                            @click="selectComponent(index)"
                            >
                            <component
                                :is="componentMap[comp.type]"
                                v-bind="comp.props"
                                v-show="!comp.hidden"
                            />
                            </div>
                    </div>

                        <div class="absolute -bottom-16 -right-4 select-none">
                            <button
                                type="submit"
                                class="bg-black p-2 px-14 text-white rounded-lg cursor-pointer flex justify-center items-center"
                            >
                                Next
                                <i
                                    class="pl-2 fa-solid fa-arrow-right-long"
                                ></i>
                            </button>
                        </div>
         
                    
                </div>
            </div>
           
                
            <div v-if="selectedComponent !== null" class="editor-panel space-y-2 p-4 border rounded bg-white shadow">
  <h2 class="text-lg font-bold mb-2">Edit Component</h2>

  <div>
    <label class="block text-sm font-semibold">Text</label>
    <input v-model="components[selectedComponent].props.text" class="input" />
  </div>

  <div>
    <label class="block text-sm font-semibold">Color</label>
    <input type="color" v-model="components[selectedComponent].props.color" />
  </div>

  <div>
    <label class="block text-sm font-semibold">Font Size</label>
    <input type="number" v-model="components[selectedComponent].props.fontSize" class="input" /> px
  </div>

  <div>
    <label class="block text-sm font-semibold">Font Family</label>
    <select v-model="components[selectedComponent].props.fontFamily" class="input">
      <option>Arial</option>
      <option>Verdana</option>
      <option>Times New Roman</option>
      <option>Courier New</option>
      <option>Georgia</option>
    </select>
  </div>

  <button @click="components[selectedComponent].hidden = !components[selectedComponent].hidden" class="mt-4 bg-gray-200 px-3 py-1 rounded">
    Toggle Visibility
  </button>
</div>




            </div>
        

        <!-- 1st side Basic form  ------->
    </div>
</template>
<script>
export default {
    name: "Form Info",
    layout: "DashboardLayout",
    data() {
        return {};
    },
    mounted() {},
    methods: {},
};
</script>
<script setup>

// single component all code 
// import { ref } from 'vue'
// import Button from '@/components/viewcomponents/Button.vue' // adjust path as needed

// const showButton = ref(false)
// const buttons = ref([])
// // function handleAddComponent() {
// //   showButton.value = true
// // }
// function handleAddComponent() {
//   buttons.value.push({})
// }

import { ref } from 'vue'
import Button from '@/components/viewcomponents/Button.vue'
import InputComponent from '@/components/viewcomponents/Input.vue'
import Checkbox from '../components/viewcomponents/Checkbox.vue';
import Radio from '../components/viewcomponents/Radio.vue';
import Section from '../components/viewcomponents/Section.vue';

const componentMap = {
  button: Button,
  input: InputComponent,
  checkbox: Checkbox,
  radio: Radio,
  section: Section,
}

const components = ref([])
const selectedComponent = ref(null)

function handleAddComponent(type) {
  components.value.push({
    id: Date.now(),
    type,
    props: {
      label: 'Label',
      text: 'Button Text',
      color: '#333333',
      fontSize: '16px',
      fontFamily: 'Arial',
    },
    hidden: false,
  })
}

function selectComponent(index) {
    selectedComponent.value = index
}
</script>

<style>
#select-color {
    padding: 0;
    width: 65px;
    height: 65px;
    margin: -25%;
}
.cp_wrapper {
    overflow: hidden;
    width: 2em;
    height: 2em;
    border-radius: 3px;

    border: 4px solid white;
    padding: 6px;
    width: 200px;
    outline: 1px solid #cbcacaad;
    position: relative;
}
#opacity-color {
    position: absolute;
    top: 0px;
    right: 0px;
    border-left: 2px solid #80808052;
    padding-left: 10px;
    width: 70px;
}
</style>
