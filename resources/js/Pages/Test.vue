<template>
  <div class="bg-gray-900 text-gray-200 min-h-screen">
    <div class="container mx-auto px-4 py-8">
      <h1 class="text-3xl font-bold mb-8 text-center text-blue-400">
        Web Development Dashboard
      </h1>

      <div class="flex flex-col lg:flex-row gap-6">
        <!-- Editor Box -->
        <div
          class="resizable bg-gray-800 rounded-lg p-4 flex-1 box-shadow-custom"
          data-aos="fade-right"
        >
          <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-blue-300">Editor</h2>
            <div class="flex space-x-2">
              <select
                v-model="language"
                class="bg-gray-700 text-gray-200 rounded px-3 py-1 text-sm"
              >
                <option>JavaScript</option>
                <option>Python</option>
                <option>HTML</option>
                <option>CSS</option>
                <option>PHP</option>
              </select>
              <button
                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm flex items-center"
              >
                <i data-feather="save" class="w-4 h-4 mr-1"></i> Save
              </button>
            </div>
          </div>
          <div id="editor">function hello() { console.log("Hello, world!"); }</div>

          <div class="flex space-x-2 mt-3">
            <button
              class="bg-gray-700 hover:bg-gray-600 text-gray-200 px-3 py-1 rounded text-sm flex items-center"
            >
              <i data-feather="rotate-ccw" class="w-4 h-4 mr-1"></i> Undo
            </button>
            <button
              class="bg-gray-700 hover:bg-gray-600 text-gray-200 px-3 py-1 rounded text-sm flex items-center"
            >
              <i data-feather="rotate-cw" class="w-4 h-4 mr-1"></i> Redo
            </button>
            <button
              class="bg-gray-700 hover:bg-gray-600 text-gray-200 px-3 py-1 rounded text-sm flex items-center"
            >
              <i data-feather="zap" class="w-4 h-4 mr-1"></i> Run
            </button>
          </div>
        </div>

        <!-- Backend Pages Box -->
        <div
          class="resizable bg-gray-800 rounded-lg p-4 flex-1 box-shadow-custom"
          data-aos="fade-up"
        >
          <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-green-300">Backend Pages</h2>
            <button
              class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm flex items-center"
            >
              <i data-feather="plus" class="w-4 h-4 mr-1"></i> New
            </button>
          </div>
          <div class="mb-4">
            <input
              type="text"
              placeholder="Search endpoints..."
              v-model="searchApi"
              class="w-full bg-gray-700 text-gray-200 rounded px-3 py-2 text-sm"
            />
          </div>
          <div class="space-y-3 max-h-96 overflow-y-auto">
            <div
              v-for="api in filteredApis"
              :key="api.endpoint"
              class="bg-gray-700 p-3 rounded hover-scale hover:bg-gray-600 cursor-pointer"
            >
              <div class="flex justify-between items-center">
                <span class="font-medium">{{ api.endpoint }}</span>
                <span
                  class="text-white text-xs px-2 py-1 rounded"
                  :class="api.methodColor"
                >
                  {{ api.method }}
                </span>
              </div>
              <div class="flex justify-between text-sm text-gray-400 mt-1">
                <span>{{ api.desc }}</span>
                <span :class="api.statusColor">{{ api.status }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Frontend Pages Box -->
        <div
          class="resizable bg-gray-800 rounded-lg p-4 flex-1 box-shadow-custom"
          data-aos="fade-left"
        >
          <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-purple-300">Frontend Pages</h2>
            <button
              class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-1 rounded text-sm flex items-center"
            >
              <i data-feather="plus" class="w-4 h-4 mr-1"></i> New
            </button>
          </div>
          <div class="mb-4 flex space-x-2">
            <select
              v-model="pageFilter"
              class="bg-gray-700 text-gray-200 rounded px-3 py-1 text-sm"
            >
              <option>All Status</option>
              <option>Published</option>
              <option>Draft</option>
            </select>
            <input
              type="text"
              placeholder="Search pages..."
              v-model="searchPage"
              class="flex-1 bg-gray-700 text-gray-200 rounded px-3 py-1 text-sm"
            />
          </div>
          <div class="space-y-3 max-h-96 overflow-y-auto">
            <div
              v-for="page in filteredPages"
              :key="page.title"
              class="bg-gray-700 p-3 rounded hover-scale hover:bg-gray-600 cursor-pointer"
            >
              <div class="flex justify-between items-center">
                <span class="font-medium">{{ page.title }}</span>
                <span
                  class="text-white text-xs px-2 py-1 rounded"
                  :class="page.statusColor"
                >
                  {{ page.status }}
                </span>
              </div>
              <div class="text-sm text-gray-400 mt-1">
                Last modified: {{ page.modified }}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, reactive, computed } from "vue";

// state
const state = reactive({
  language: "JavaScript",
  searchApi: "",
  searchPage: "",
  pageFilter: "All Status",
  apis: [
    {
      endpoint: "/api/users",
      method: "GET",
      methodColor: "bg-blue-500",
      desc: "User management",
      status: "Active",
      statusColor: "text-green-400",
    },
    {
      endpoint: "/api/posts",
      method: "POST",
      methodColor: "bg-green-500",
      desc: "Blog posts",
      status: "Active",
      statusColor: "text-green-400",
    },
    {
      endpoint: "/api/auth",
      method: "PUT",
      methodColor: "bg-purple-500",
      desc: "Authentication",
      status: "Inactive",
      statusColor: "text-yellow-400",
    },
    {
      endpoint: "/api/products",
      method: "DELETE",
      methodColor: "bg-red-500",
      desc: "Product catalog",
      status: "Active",
      statusColor: "text-green-400",
    },
  ],
  pages: [
    {
      title: "Homepage",
      status: "Published",
      statusColor: "bg-green-500",
      modified: "2023-05-15",
    },
    {
      title: "User Dashboard",
      status: "Draft",
      statusColor: "bg-yellow-500",
      modified: "2023-05-18",
    },
    {
      title: "Contact Form",
      status: "Published",
      statusColor: "bg-green-500",
      modified: "2023-05-10",
    },
    {
      title: "About Us",
      status: "Draft",
      statusColor: "bg-yellow-500",
      modified: "2023-05-20",
    },
  ],
});

// computed
const filteredApis = computed(() => {
  if (!state.searchApi) return state.apis;
  return state.apis.filter((a) =>
    a.endpoint.toLowerCase().includes(state.searchApi.toLowerCase())
  );
});

const filteredPages = computed(() => {
  let results = state.pages;

  if (state.pageFilter !== "All Status") {
    results = results.filter((p) => p.status === state.pageFilter);
  }

  if (state.searchPage) {
    results = results.filter((p) =>
      p.title.toLowerCase().includes(state.searchPage.toLowerCase())
    );
  }

  return results;
});

// lifecycle
onMounted(() => {
  AOS.init();
  feather.replace();

  // init ace editor
  const editor = window.ace.edit("editor");
  editor.setTheme("ace/theme/twilight");
  editor.session.setMode("ace/mode/javascript");
  editor.setOptions({
    enableBasicAutocompletion: true,
    enableLiveAutocompletion: true,
    showLineNumbers: true,
    tabSize: 2,
  });
});
</script>

<style>
.resizable {
  resize: horizontal;
  overflow: auto;
  min-width: 300px;
  max-width: 600px;
}
#editor {
  height: 400px;
  width: 100%;
}
.box-shadow-custom {
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}
.hover-scale {
  transition: transform 0.2s ease-in-out;
}
.hover-scale:hover {
  transform: translateY(-2px);
}
</style>
