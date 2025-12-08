<template>
  <div class="flex flex-col h-screen">
    <div class="flex items-center gap-3 px-3 py-2 text-[14px] shadow-md border-b-2">
      <div class="border border-gray-300 rounded p-1 w-20">B.</div>

      <div>
        <select v-model="selectedBusinessId" class="border border-gray-300 rounded p-1">
          <option
            class="p-3 border-b"
            v-for="business in responseBusiness"
            :key="business.id"
            :value="business.id"
          >
            {{ business.business }}
          </option>
          <option value="" disabled>Select a BusinessId...</option>
        </select>
      </div>

      <div>
        <select
          v-model="selectedPageId"
          class="border border-gray-300 rounded p-1"
          @change="pageDataReq"
        >
          <option
            class="p-3 border-b"
            v-for="page in response"
            :key="page.slug"
            :value="page.id"
          >
            {{ page.title }}
          </option>
          <option value="" disabled>Select a page...</option>
        </select>
      </div>
    </div>
    <!-- Main Builder Area -->
    <div class="grid grid-cols-12 flex-grow">
      <!-- Toolbox -->
      <div class="col-span-2 text-white bg-gray-800">
        <div class="grid grid-cols-12 flex-grow">
          <!-- icon box select  -->
          <div class="col-span-2 flex flex-col gap-3 border-r-2 text-center mt-3">
            <i
              class="fa-solid fa-pencil cursor-pointer text-xl"
              :class="{ 'text-blue-400': activeTab === 'editor' }"
              @click="activeTab = 'editor'"
              title="Edit"
            ></i>

            <i
              class="fa-solid fa-chart-diagram cursor-pointer text-xl"
              :class="{ 'text-blue-400': activeTab === 'workflow' }"
              @click="activeTab = 'workflow'"
              title="workflow"
            ></i>

            <i
              class="fa-solid fa-database cursor-pointer text-xl"
              :class="{ 'text-blue-400': activeTab === 'database' }"
              @click="activeTab = 'database'"
              title="Database"
            ></i>

            <i
              class="fa-solid fa-folder-tree cursor-pointer text-xl"
              :class="{ 'text-blue-400': activeTab === 'backend' }"
              @click="activeTab = 'backend'"
              title="Back"
            ></i>
          </div>
          <!-- section 2 editor  -->
          <div class="col-span-10 m-3" v-if="activeTab === 'editor'">
            <h2 class="font-bold mb-2">Toolbox</h2>
            <div v-for="tool in toolbox" :key="tool.type" class="mb-2">
              <button
                class="w-full p-2 bg-blue-500 hover:bg-blue-600 rounded"
                @click="addElement(tool)"
              >
                {{ tool.label }}
              </button>
            </div>
          </div>

          <!-- section 2 workflow  -->
          <div class="col-span-10 m-3" v-if="activeTab === 'workflow'">
            <h2 class="font-bold mb-2">Edit Workflow</h2>
            <div v-for="(element, index) in formElements" :key="element.id">
              <div @click="workflowActionActive(element)">
                <div
                  :style="{ color: element.color, background: element.backgroundColor }"
                  class="rounded p-2 mb-2 cursor-pointer"
                  v-if="element.type === 'button' || element.type === 'text'"
                >
                  {{ element.label }}
                </div>
              </div>
            </div>
          </div>
          <!-- section 2 Database -->
          <div class="col-span-10 m-3" v-if="activeTab === 'database'">
            <h2 class="font-bold mb-2">Database</h2>
          </div>

          <!-- section 2 backend  -->
          <div class="col-span-10 m-3" v-if="activeTab === 'backend'">
            <h2 class="font-bold mb-2">Backend</h2>
          </div>
        </div>
      </div>

      <!-- Builder Canvas -->
      <div class="col-span-8 p-3 mx-3" v-if="activeTab === 'editor'">
        <h2 class="font-bold mb-2">Form Builder</h2>
        <div
          class="space-y-3 p-4 bg-white border border-dashed border-gray-400 min-h-[400px]"
        >
          <div
            v-for="(element, index) in formElements"
            :key="element.id"
            class="relative p-3 border rounded cursor-pointer"
            :class="{ 'bg-blue-100': selectedIndex === index }"
            @click="selectElement(index)"
            :style="{
              backgroundColor: element.backgroundColor,
              width: element.width,
            }"
          >
            <div v-if="element.type !== 'button' && element.type !== 'text'">
              <label for="">{{ element.label }}</label>
            </div>

            <!-- Element Controls -->
            <div class="absolute right-2 top-2 flex space-x-1">
              <button
                @click.stop="moveUp(index)"
                :disabled="index === 0"
                class="bg-gray-200 px-1 text-xs rounded hover:bg-gray-300 disabled:opacity-50"
              >
                ⬆
              </button>
              <button
                @click.stop="moveDown(index)"
                :disabled="index === formElements.length - 1"
                class="bg-gray-200 px-1 text-xs rounded hover:bg-gray-300 disabled:opacity-50"
              >
                ⬇
              </button>
              <button
                @click.stop="deleteElement(index)"
                class="bg-red-500 text-white text-xs px-1 rounded hover:bg-red-600"
              >
                🗑️
              </button>
            </div>

            <!-- Element Display -->
            <!-- <label class="block mb-1 font-medium" :style="{ color: element.color }">{{ element.label }}</label> -->
            <!-- inside form builder preview block -->

            <!-- If it's a heading/text block -->
            <template v-if="element.type === 'text' && element.tag">
              <component :is="element.tag" :style="{ color: element.color }">
                {{ element.label }}
              </component>
            </template>

            <!-- If it's a standard button -->
            <template v-else-if="element.type === 'button'">
              <button
                class="rounded px-4 py-2"
                :style="{
                  color: element.color,
                  backgroundColor: element.backgroundColor,
                  width: element.width,
                }"
                disabled
              >
                {{ element.label || "Button" }}
              </button>
            </template>

            <!-- Default input -->
            <template v-else>
              <input
                :type="element.type"
                :placeholder="element.placeholder"
                :required="element.required"
                :style="{ color: element.color }"
                class="w-full border px-2 py-1 rounded"
                disabled
              />
            </template>

            <!-- <template>
              <div>
                <component
                  v-for="(element, index) in formElements"
                  :key="element.id"
                  :is="resolveComponent(element.type)"
                  :element="element"
                />
              </div>
            </template> -->
          </div>
        </div>
      </div>
      <!-- select section with items workflow -->
      <div class="col-span-10" v-if="activeTab === 'workflow'">
        <h2 class="font-bold p-3">
          WORK FLOW :
          <span class="text-[14px] font-medium">{{ saveWorkflowId.label }}</span>
        </h2>
        <div
          v-if="saveWorkflowId.id || selectedWorkflowElementId"
          class="bg-gray-100 h-[700px] w-full"
        >
          <div class="flex justify-center">
            <div
              class="flex justify-between p-2 border border-gray-200 rounded-lg w-[400px] mt-3"
            >
              <div class="flex gap-2">
                <div class="p-2 rounded bg-gray-500 flex justify-center items-center w-8">
                  <i class="fa-solid fa-arrow-pointer text-white"></i>
                </div>
                <div>
                  <p class="text-[10px] text-gray-400">Element Event</p>
                  <p class="text-[12px]">{{ saveWorkflowId.label }}</p>
                </div>
              </div>

              <div class="self-end">
                <i class="fa-solid fa-ellipsis-vertical"></i>
              </div>
            </div>
          </div>

          <div class="relative w-fit m-auto">
            <i
              class="fa-solid fa-plus w-7 h-7 border border-gray-200 rounded-full flex justify-center items-center m-auto mt-3 cursor-pointer"
              @click="addNewAction"
            ></i>
            <div
              class="absolute top-3 left-5 bg-white w-[250px] border flex flex-col gap-2 text-[14px] group"
              v-if="newAction"
            >
              <!-- Item 1 -->
              <div class="relative flex justify-between items-center group/item1">
                <div><i class="fa-regular fa-face-smile pr-2 p-3"></i> Account</div>
                <i class="fa-solid fa-caret-right mr-3"></i>
                <!-- Submenu -->
                <div
                  class="submenu group-hover/item1:block hidden absolute top-0 left-[238px] bg-white p-3 w-[250px] border text-[14px] z-10"
                >
                  <div>Account</div>
                  <div>Navigation</div>
                  <div>Data (Things)</div>
                </div>
              </div>

              <!-- Item 2 -->
              <div class="relative flex justify-between items-center group/item2">
                <div><i class="fa-regular fa-credit-card pr-2 p-3"></i> Navigation</div>
                <i class="fa-solid fa-caret-right p-3"></i>
                <!-- Submenu -->
                <div
                  class="submenu group-hover/item2:block hidden absolute top-0 left-[238px] bg-white p-3 w-[250px] border text-[14px] z-10"
                >
                  <div class="mb-2 cursor-pointer" @click="tapSettingbox('page')">
                    Go to page ...
                  </div>
                  <div class="mb-2 cursor-pointer" @click="tapSettingbox('navigation')">
                    Navigation
                  </div>
                  <div class="mb-2 cursor-pointer" @click="tapSettingbox('data')">
                    Data (Things)
                  </div>
                </div>
              </div>

              <!-- Item 3 -->
              <div class="relative flex justify-between items-center group/item3">
                <div>
                  <i class="fa-regular fa-object-ungroup pr-2 p-3"></i> Data (Things)
                </div>
                <i class="fa-solid fa-caret-right p-3"></i>
                <!-- Submenu -->
                <div
                  class="submenu group-hover/item3:block hidden absolute top-0 left-[238px] bg-white p-3 w-[250px] border text-[14px] z-10"
                >
                  <div>Account</div>
                  <div>Navigation</div>
                  <div>Data (Things)</div>
                </div>
              </div>
            </div>

            <!-- step add more step 1 ,step 3 -->
            <!-- <div class="stepAdd">
                <div class="flex justify-center   ">
                  <div class="flex gap-3 p-2 border border-gray-200 rounded-lg w-[400px] mt-3">
                    <div class="p-2 rounded bg-gray-500 flex justify-center items-center w-8"><i class="fa-solid fa-award text-white"></i></div>
                    <div>
                      <p class="text-[10px] text-gray-400">Element Event</p>
                      <p class="text-[12px]">Button A is clicked</p>
                    </div>
                    <div class=" self-end">
                      <i class="fa-solid fa-ellipsis-vertical"></i>
                    </div>
                  </div>
                </div>
              </div> -->
            <div class="stepAdd">
              <div
                v-for="(step, index) in steps"
                :key="index"
                class="flex justify-center"
              >
                <div
                  class="flex justify-between gap-3 p-2 border border-gray-200 rounded-lg w-[400px] mt-3"
                >
                  <div class="flex gap-2">
                    <div
                      class="p-2 rounded bg-gray-500 flex justify-center items-center w-8"
                    >
                      <i class="fa-solid fa-award text-white"></i>
                    </div>
                    <div>
                      <p class="text-[10px] text-gray-400">{{ step.name }}</p>
                      <p class="text-[12px]">{{ step.description }}</p>
                    </div>
                  </div>

                  <div class="self-end">
                    <i class="fa-solid fa-ellipsis-vertical"></i>
                  </div>
                </div>
              </div>
            </div>
            <!-- step add more step 1 ,step 3 -->

            <!-- navigation settings deferent boxes  ---------===============----------->
            <div
              v-if="activeTabSetting"
              class="relative left-[120%] top-20 mt-4 border bg-gray-700 text-white"
            >
              <template v-if="activeTabSetting === 'page'">
                <p class="bg-gray-800 text-white p-3 rounded-t">
                  You selected: Go to page
                </p>
                <!-- Put page-related inputs/settings here -->
                <input type="text" placeholder="Enter URL..." class="border p-1 w-full" />
              </template>

              <template v-else-if="activeTabSetting === 'navigation'">
                <p class="bg-gray-800 text-white p-3 rounded-t">
                  You selected: Navigation
                </p>
                <!-- Navigation content -->
                <div class="grid grid-cols-5 gap-3 px-3 p-2">
                  <div class="col-span-2">Destination</div>
                  <div class="col-span-3">
                    <select class="border p-1 w-full">
                      <option>Home</option>
                      <option>About</option>
                    </select>
                  </div>
                </div>
                <div class="grid grid-cols-5 gap-3 px-3 p-2">
                  <div class="col-span-2">Data to send</div>
                  <div class="col-span-3">
                    <input type="text" class="border border-white" />
                  </div>
                </div>
                <div class="grid grid-cols-5 gap-3 px-3 p-2">
                  <div class="col-span-2">Open in a new tab</div>
                  <div class="col-span-3">
                    <input type="checkbox" />
                  </div>
                </div>
              </template>

              <template v-else-if="activeTabSetting === 'data'">
                <p class="bg-gray-800 text-white p-3 rounded-t">
                  You selected: Data (Things)
                </p>
                <!-- Data content -->
                <input
                  type="text"
                  placeholder="Enter object name..."
                  class="border p-1 w-full"
                />
              </template>
              <div>
                <button class="m-3 p-3 px-2 rounded bg-blue-500">Save Data</button>
              </div>
            </div>
            <!-- navigation settings deferent boxes  --==================================--------------------------->
            <div
              v-for="(element, index) in formElements"
              :key="element.id"
              :id="element.id"
              class="element-wrapper"
              @click="handleElementClick(element)"
            >
              <!-- Render element here -->
            </div>
          </div>
        </div>

        <!-- Work flow set in workflow page save in db  -->
      </div>
      <!-- select section with items database -->
      <div class="col-span-10 p-3 mx-3" v-if="activeTab === 'database'">
        <h2 class="font-bold mb-2">database</h2>
      </div>
      <!-- select section with items backend -->
      <div class="col-span-10 p-3 mx-3" v-if="activeTab === 'backend'">
        <h2 class="font-bold mb-2">backend</h2>
      </div>

      <!-- Settings Panel -->
      <div class="col-span-2 p-3 text-white bg-gray-800" v-if="activeTab === 'editor'">
        <button
          @click="saveForm"
          class="mb-3 ml-3 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
        >
          💾 Save
        </button>
        <router-link to="/forms">
          <button
            class="mt-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700"
          >
            📄 View Forms
          </button>
        </router-link>

        <!-- setting section in three columns  -->
        <h2 class="font-bold mb-3 mt-4">Settings</h2>
        <div class="flex justify-between">
          <div
            class="text-center w-full r rounded-t-md"
            :class="{ 'bg-gray-700': activeSetting === 'Appearance' }"
            @click="activeSetting = 'Appearance'"
          >
            Appearance
          </div>
          <div
            class="text-center w-full r rounded-t-md"
            :class="{ 'bg-gray-700': activeSetting === 'Layout' }"
            @click="activeSetting = 'Layout'"
          >
            Layout
          </div>
          <div
            class="text-center w-full r rounded-t-md"
            :class="{ 'bg-gray-700': activeSetting === 'Conditional' }"
            @click="activeSetting = 'Conditional'"
          >
            Conditional
          </div>
        </div>

        <div class="grid grid-cols-12">
          <div class="col-span-12" v-if="activeSetting === 'Appearance'">
            <h2>Appearance</h2>

            <div
              v-if="selectedIndex !== null"
              class="space-y-3 text-black bg-white p-3 rounded"
            >
              <!-- If Button and Text visible Button and Text Settings  -->
              <div
                v-if="
                  formElements[selectedIndex]?.type === 'button' ||
                  formElements[selectedIndex]?.type === 'text'
                "
              >
                <label class="block"
                  >Label:
                  <input
                    v-model="formElements[selectedIndex].label"
                    class="w-full p-1 border rounded"
                  />
                </label>
                <label class="block mt-2">
                  <button
                    class="bg-gray-700 rounded text-white text-center p-2"
                    @click="setWorkFlow(formElements[selectedIndex].id)"
                  >
                    WorkFlow
                  </button>
                </label>

                <!-- 🎨 New Style Settings -->
                <label class="block">
                  Text Color:
                  <input
                    type="color"
                    v-model="formElements[selectedIndex].color"
                    class="w-full p-1 border rounded"
                  />
                </label>

                <label class="block">
                  Background Color:
                  <input
                    type="color"
                    v-model="formElements[selectedIndex].backgroundColor"
                    class="w-full p-1 border rounded"
                  />
                </label>

                <label class="block">
                  Width:
                  <select
                    v-model="formElements[selectedIndex].width"
                    class="w-full p-1 border rounded"
                  >
                    <option value="100%">100%</option>
                    <option value="75%">75%</option>
                    <option value="50%">50%</option>
                    <option value="33%">33%</option>
                    <option value="25%">25%</option>
                  </select>
                </label>

                <!-- Tag for heading text -->
                <label class="block" v-if="formElements[selectedIndex]?.type === 'text'">
                  Heading Level:
                  <select
                    v-model="formElements[selectedIndex].tag"
                    class="w-full p-1 border rounded"
                  >
                    <option value="h1">H1</option>
                    <option value="h2">H2</option>
                    <option value="h3">H3</option>
                    <option value="h4">H4</option>
                    <option value="h5">H5</option>
                    <option value="h6">H6</option>
                    <option value="p">Paragraph</option>
                  </select>
                </label>

                <!-- and Other Elements Settings  -->
              </div>
              <!-- If Button and Text visible Button and Text Settings  -->

              <!-- and Other Elements Settings  -->
              <div v-else>
                <label class="block"
                  >Label:
                  <input
                    v-model="formElements[selectedIndex].label"
                    class="w-full p-1 border rounded"
                  />
                </label>

                <label class="block">
                  placeholder:
                  <input
                    v-model="formElements[selectedIndex].placeholder"
                    class="w-full p-1 border rounded"
                  />
                </label>
                <label class="block">
                  Field Type:
                  <select
                    v-model="formElements[selectedIndex].type"
                    class="w-full p-1 border rounded"
                  >
                    <option value="text">Text</option>
                    <option value="email">Email</option>
                    <option value="number">Number</option>
                    <option value="password">Password</option>
                    <option value="date">Date</option>
                    <option value="button">Button</option>
                  </select>
                </label>

                <!-- 🎨 New Style Settings -->
                <label class="block">
                  Text Color:
                  <input
                    type="color"
                    v-model="formElements[selectedIndex].color"
                    class="w-full p-1 border rounded"
                  />
                </label>

                <label class="block">
                  Background Color:
                  <input
                    type="color"
                    v-model="formElements[selectedIndex].backgroundColor"
                    class="w-full p-1 border rounded"
                  />
                </label>

                <label class="block">
                  Width:
                  <select
                    v-model="formElements[selectedIndex].width"
                    class="w-full p-1 border rounded"
                  >
                    <option value="100%">100%</option>
                    <option value="75%">75%</option>
                    <option value="50%">50%</option>
                    <option value="33%">33%</option>
                    <option value="25%">25%</option>
                  </select>
                </label>

                <!-- Tag for heading text -->
                <label class="block" v-if="formElements[selectedIndex]?.type === 'text'">
                  Heading Level:
                  <select
                    v-model="formElements[selectedIndex].tag"
                    class="w-full p-1 border rounded"
                  >
                    <option value="h1">H1</option>
                    <option value="h2">H2</option>
                    <option value="h3">H3</option>
                    <option value="h4">H4</option>
                    <option value="h5">H5</option>
                    <option value="h6">H6</option>
                    <option value="p">Paragraph</option>
                  </select>
                </label>

                <!-- Workflow switch -->

                <!-- and Other Elements Settings  -->
              </div>
            </div>
          </div>
          <div v-else class="text-sm text-white mt-4">Select an element</div>
          <div class="col-span-12" v-if="activeSetting === 'Layout'">
            <h2>Layout</h2>
          </div>
          <div class="col-span-12" v-if="activeSetting === 'Conditional'">
            <h2>Conditional</h2>
          </div>
        </div>
      </div>
    </div>

    <!-- Preview -->
    <div class="bg-gray-100 border-t p-4" v-if="activeTab === 'editor'">
      <h2 class="font-bold mb-2">Preview</h2>
      <form class="space-y-3">
        <div
          v-for="(element, index) in formElements"
          :key="'preview-' + element.id"
          :style="{ backgroundColor: element.backgroundColor, width: element.width }"
          class="p-2 rounded"
        >
          <div v-if="element.type === 'button' || element.type === 'text'"></div>
          <div v-else>
            <label class="block font-medium mb-1" :style="{ color: element.color }">{{
              element.label
            }}</label>
          </div>

          <template v-if="element.type === 'button'">
            <button
              type="button"
              class="px-4 py-2 rounded"
              :style="{
                backgroundColor: element.backgroundColor,
                color: element.color,
                width: element.width,
              }"
            >
              {{ element.label || "Button" }}
            </button>
          </template>
          <template v-else-if="element.type === 'text'">
            <component :is="element.tag" :style="{ color: element.color }">
              {{ element.label }}
            </component>
          </template>
          <template v-else>
            <input
              :type="element.type"
              :placeholder="element.placeholder"
              :required="element.required"
              :style="{ color: element.color }"
              class="w-full border px-2 py-1 rounded"
            />
          </template>
        </div>
      </form>
    </div>

    <!-- JSON Export -->
    <div
      class="col-span-12 mt-6 p-4 bg-white border rounded shadow"
      v-if="activeTab === 'editor'"
    >
      <h2 class="font-bold mb-2">Export Form as JSON</h2>
      <button
        @click="exportForm"
        class="mb-3 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700"
      >
        Export JSON
      </button>
      <pre
        v-if="exportedJSON"
        class="p-3 bg-gray-100 text-sm overflow-auto border rounded max-h-64"
        >{{ exportedJSON }}</pre
      >
    </div>
  </div>
</template>

<script>
import axios from "axios";
import TextField from "@/components/fields/TextField.vue";
import ButtonField from "@/components/fields/ButtonField.vue";
import DividerField from "@/components/fields/DividerField.vue";
import TextDisplayField from "@/components/fields/TextDisplayField.vue";

export default {
  props: ["formElements"],
  components: {
    TextField,
    ButtonField,
    DividerField,
    TextDisplayField,
  },
  data() {
    return {
      // toolbox: [
      //           { type: 'text',setworks: "Workflow" , required: false },
      //           { type: 'radio', label: 'Choose one', options: ['Yes', 'No'], required: false },
      //           { type: 'divider', label: '', required: false },
      //           { type: 'text-display', label: 'Section Title', required: false },
      //           { type: 'button', label: 'Submit', required: false },
      //         ],
      toolbox: [
        {
          type: "text",
          label: "Heading (Text)",
          tagOptions: ["h1", "h2", "h3", "h4", "h5", "h6"], // Optional: allow user to select
          defaultTag: "h2",
          setworks: "workflow", // Workflow allowed
          required: false,
          workflowType: "link", // Will render as anchor if workflow used
        },
        {
          type: "button",
          label: "Button",
          defaultAction: "submit", // Can be submit or redirect
          setworks: "workflow",
          required: false,
          workflowType: "button", // if redirect
        },
        {
          type: "radio",
          label: "Radio Group",
          options: ["Yes", "No"],
          required: false,
          setworks: null,
        },
        {
          type: "divider",
          label: "Divider Line",
          required: false,
          setworks: null,
        },
        {
          type: "text-display",
          label: "Input Text",
          defaultTag: "p",
          required: false,
          setworks: null,
        },
      ],

      formElements: [],
      selectedIndex: null,
      exportedJSON: "",
      activeTab: "editor",
      activeSetting: "Appearance",
      newAction: false,
      activeTabSetting: null,
      steps: [],
      isWorkflowMode: false,
      selectedElementForWorkflow: null, // Element selected for workflow trigger
      workflowActions: [],
      selectedWorkflowElementId: "",

      saveWorkflowId: [],
      workNameId: [],
      // resopnse for pages
      response: [], // for the page list
      selectedPageId: "",
      responseBusiness: [],
      selectedBusinessId: "",

      stepsDataElements: [],
    };
  },
  mounted() {
    this.getAllLinks(); // runs when component loads
    this.getAllBusiness();
  },
  methods: {
    resolveComponent(type) {
      const map = {
        text: "TextField",
        button: "ButtonField",
        divider: "DividerField",
        "text-display": "TextDisplayField",
      };
      return map[type] || "TextField";
    },

    addElement(tool) {
      this.formElements.push({
        id: Date.now(),
        type: tool.type,
        label: tool.label || "Label",
        placeholder: tool.placeholder || "",
        required: tool.required || false,
        options: tool.options || [],
        color: "#000000",
        backgroundColor: "#ffffff",
        width: "20%",
        workflow: tool.setworks === "workflow",
        workflowType: tool.workflowType || null,
        tag: tool.defaultTag || null,
        action: tool.defaultAction || null,
        tag: tool.defaultTag || "p", // for text-display or headings
      });
    },

    selectElement(index) {
      this.selectedIndex = index;
    },
    deleteElement(index) {
      this.formElements.splice(index, 1);
      if (this.selectedIndex === index) {
        this.selectedIndex = null;
      } else if (this.selectedIndex > index) {
        this.selectedIndex--;
      }
    },
    moveUp(index) {
      if (index > 0) {
        const temp = this.formElements[index];
        this.formElements.splice(index, 1);
        this.formElements.splice(index - 1, 0, temp);
        this.selectedIndex = index - 1;
      }
    },
    moveDown(index) {
      if (index < this.formElements.length - 1) {
        const temp = this.formElements[index];
        this.formElements.splice(index, 1);
        this.formElements.splice(index + 1, 0, temp);
        this.selectedIndex = index + 1;
      }
    },
    exportForm() {
      this.exportedJSON = JSON.stringify(this.formElements, null, 2);
    },
    async saveForm() {
      try {
        const response = await axios.post("/api/save-page-element", {
          title: "My Custom Form",
          fields: this.formElements,
          pageId: this.selectedPageId,
          business: this.selectedBusinessId,
        });
        alert("Form saved successfully! ID: " + response.data.id);
        console.log(this.selectedPageId);
      } catch (error) {
        console.error("Save failed:", error);
        alert("Failed to save form.");
      }
    },

    // get id elements for workflow Tab open ---------------- selected elements
    setWorkFlow(elementId) {
      this.activeTab = "workflow";
      // console.log("Open workflow for element:", elementId);
      // this.selectedWorkflowElementId = elementId;
      this.saveWorkflow(elementId);
      this.workflowActionActive(elementId);
    },

    // plus Action like account set new action
    addNewAction() {
      this.newAction = !this.newAction;
    },

    // add more setting like workflow set page is workflow 2nd page
    tapSettingbox(tab) {
      // Toggle logic: if same tab is clicked, hide it
      this.activeTabSetting = this.activeTabSetting === tab ? null : tab;
      this.newAction = false;
      this.stepAdd(tab);
    },
    // step define
    stepAdd(tab) {
      const stepNumber = this.steps.length + 1;
      this.steps.push({
        name: `Step ${stepNumber}`,
        tabType: tab, // optionally track which tab it came from
        description: this.getStepDescription(tab),
      });

      this.updateButtonAction(this.steps);
    },

    async updateButtonAction(step) {
      console.log("Steps", step);
      console.log(this.selectedWorkflowElementId);
      const response = await axios.post("/api/update-action-workflow", {
        steps: step,
        buttonId: this.selectedWorkflowElementId,
      });

      if (response.data.success) {
        console.log("Workflow saved:", response.data);
        // Optional: show a success message to the user
      } else {
        console.warn("Workflow save returned an issue:", response.data.message);
      }
    },
    async getButtonSteps(id) {
      console.log("Selected page ID:", id);
      this.step = "";
      try {
        const res = await axios.get(`/api/get-button-steps/${id}`);
        const parsed = JSON.parse(res.data.data.workflow ?? "[]");

        // Filter out null/undefined values
        this.steps = Array.isArray(parsed) ? parsed.filter((s) => s && s.name) : [];
      } catch (err) {
        console.error("Error fetching steps:", err);
        this.steps = [];
      }

      // You can now make an API call or update state
    },

    getStepDescription(tab) {
      if (tab === "page") return "Page is redirected";
      if (tab === "navigation") return "Navigation menu opened";
      if (tab === "data") return "Data loaded";
      return "Action triggered";
    },

    // Settings Appearance Layout Conditional mode change
    enableWorkflowMode() {
      this.isWorkflowMode = true;
    },

    // send data Button action save in DB [[[[[[[]]]]]]]
    async workflowActionActive(elementId) {
      this.saveWorkflowId = elementId;
      this.selectedWorkflowElementId = elementId.id;
      console.log(this.selectedWorkflowElementId);
      this.getButtonSteps(elementId.id);

      this.stepsDataElements = [];
      this.stepsDataElements.push(elementId);

      const response = await axios.post("/api/button-action-workflow", {
        fulldata: this.stepsDataElements,
        pageId: this.selectedPageId, // the current page
        business: this.selectedBusinessId, // the business context
      });

      if (response.data.success) {
        console.log("Workflow saved:", response.data);
        // Optional: show a success message to the user
      } else {
        console.warn("Workflow save returned an issue:", response.data.message);
      }
    },

    saveWorkflow(elmid) {
      // console.log(elmid);
    },

    // Get all Links or Pages show on top side on the screen
    async getAllLinks() {
      try {
        const res = await axios.get("/api/get-all-links");
        this.response = res.data;
      } catch (err) {
        console.log("Error fetching links:", err);
      }
    },
    // Get all Business name show on the top screen
    async getAllBusiness() {
      try {
        const res = await axios.get("/api/businesses");
        console.log(res);
        this.responseBusiness = res.data;
      } catch (err) {
        console.log("Error fetching links:", err);
      }
    },
    async pageDataReq(event) {
      const selectedPageId = event.target.value;
      console.log("Selected page ID:", selectedPageId);
      this.formElements = "";
      try {
        const res = await axios.get(`/api/get-page-data/${selectedPageId}`);
        console.log(res);
        let parsedFields = res.data.data.fields;

        this.formElements = Array.isArray(parsedFields) ? parsedFields : [];
      } catch (err) {
        console.error("Error fetching links:", err);
        this.formElements = []; // fallback
      }

      // You can now make an API call or update state
    },
  },
};
</script>

<style>
h3 {
  font-size: 30px;
}
</style>
