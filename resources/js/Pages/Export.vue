<template>
  <div class="flex flex-col h-screen">
    <div
      class="flex items-center justify-between gap-3 px-3 py-2 text-[14px] shadow-md border-b-2"
    >
      <div class="flex items-center gap-3 h-10">
        <div>
          <h1 class="text-xl font-bold text-blue-600 flex items-center">
            <a href="/dashboard" class="flex items-center text-black"
              ><img
                src="/public/im/innovative.svg"
                alt="innovative designers"
                class="w-10"
              />
            </a>
          </h1>
        </div>

        <div>
          <select
            v-model="selectedBusinessId"
            @change="selectedBusinessIdByUser(selectedBusinessId)"
            class="border border-gray-300 rounded p-1"
          >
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
        <div class="flex">
          <div @click="toOpenSearch" class="relative h-7 w-[250px]">
            <select
              v-model="selectedPageId"
              class="border border-gray-300 rounded top-0 left-0 p-1 absolute"
              @change="pageDataReq"
              v-if="openPagesSearch"
            >
              <option
                class="p-3 border-b"
                v-for="page in responsePages"
                :key="page.id"
                :value="page.id"
              >
                {{ page.title }}
              </option>
              <option value="" disabled>Select a page...</option>
            </select>
            <div class="relative" v-if="!openPagesSearch">
              <input
                type="text"
                v-model="pageSearch"
                class="border p-1 rounded w-60 absolute indent-6"
              />
              <i class="fa-solid fa-magnifying-glass absolute top-2 left-2"></i>
            </div>
          </div>
          <div
            @click="toOpenpageadds"
            class="border rounded p-1 px-2"
            v-if="!openPagesSearch"
          >
            <i class="fa-solid fa-angle-left"></i>
          </div>
        </div>
      </div>

      <div>
        <div v-for="res in responsePages" :key="res.id">
          <a
            v-if="res.id == lastSelectedPageId"
            :href="`/${res.business.business_slug}/${res.slug}`"
            target="_blank"
            class="text-blue-600 hover:underline"
          >
            {{ res.title }} Preview <i class="fa-solid fa-play"></i>
          </a>
        </div>
      </div>
    </div>
    <!-- Main Builder Area -->
    <div class="grid grid-cols-12 flex-grow">
      <!-- Toolbox -->
      <div class="col-span-2 text-white bg-gray-800">
        <div class="sticky top-0 z-50">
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
              <div class="relative">
                <h2 class="font-bold mb-2">Toolbox</h2>
                <!-- <div v-for="tool in toolbox" :key="tool.type" class="mb-2">
                <button
                  class="w-full p-2 bg-blue-500 hover:bg-blue-600 rounded"
                  @click="addElement(tool)"
                  @dragstart="onToolDragStart(tool)"
                  draggable="true"
                >
                  {{ tool.label }}
                </button>
                </div> -->
                <div>
                  <h3>Main Elements</h3>
                  <div v-for="tool in toolbox" :key="tool.label" class="mb-2">
                    <button
                      class="w-full p-2 bg-blue-500 hover:bg-blue-600 rounded"
                      @click="addElement(tool)"
                      @dragstart="onToolDragStart(tool)"
                      draggable="true"
                    >
                      {{ tool.label }}
                    </button>
                  </div>
                </div>
                <div
                  class="absolute -top-3 -left-3 w-96 p-3 bg-gray-100 text-black"
                  v-if="fullSectionNewPageCreate"
                >
                  <!-- add New Page save -->
                  <div>
                    <div class="flex justify-between">
                      <h2>Create New Page</h2>
                      <button
                        @click="showNewPagetrue"
                        class="px-3 py-1 bg-blue-500 rounded text-white"
                      >
                        New Page
                      </button>
                    </div>
                    <hr class="my-2" />
                    <div class="grid grid-cols-2 gap-1">
                      <div
                        class="col-span-1 p-2 bg-blue-100"
                        v-for="page in filteredPages"
                        :key="page.id"
                        :value="page.id"
                        @click="selectedPageShowSave(page.id)"
                      >
                        {{ page.title }}
                      </div>
                    </div>
                  </div>
                  <div class="" v-if="createNewPageShow">
                    <h2 class="text-2xl font-bold mb-4">Create New Page</h2>
                    <form @submit.prevent="submitPage" class="">
                      <input
                        v-model="formPage.title"
                        placeholder="Title"
                        class="input mb-2 w-full border p-2 rounded"
                      />
                      <input
                        v-model="formPage.slug"
                        placeholder="Slug (e.g., about-us)"
                        class="input mb-2 w-full border p-2 rounded"
                      />
                      <textarea
                        v-model="formPage.content"
                        placeholder="Page content (HTML)"
                        class="input mb-2 w-full h-32 border p-2 rounded"
                      ></textarea>
                      <input
                        v-model="formPage.meta_title"
                        placeholder="Meta Title"
                        class="input mb-2 w-full border p-2 rounded"
                      />
                      <textarea
                        v-model="formPage.meta_description"
                        placeholder="Meta Description"
                        class="input mb-2 w-full h-24 border p-2 rounded"
                      ></textarea>
                      <select
                        v-model="formPage.business_id"
                        class="border border-gray-300 rounded p-1"
                      >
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
                      <select
                        v-model="formPage.page_type"
                        class="border rounded block p-2"
                      >
                        <option :value="0">FrontEnd</option>
                        <option :value="1">BackEnd</option>
                      </select>
                      <button
                        type="submit"
                        class="btn bg-blue-600 text-white px-4 py-2 mt-4 rounded"
                      >
                        Create Page
                      </button>
                    </form>
                    <p v-if="success" class="text-green-600 mt-2 rounded">
                      Page created successfully!
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <!-- section 2 workflow  -->
            <div class="col-span-10 m-3" v-if="activeTab === 'workflow'">
              <h2 class="font-bold mb-2">Edit Workflow</h2>
              <div v-for="(element, index) in formElements" :key="element.id">
                <div @click="workflowActionActive(element)">
                  <!-- Render Container -->
                  <div
                    v-if="element.type === 'container'"
                    :style="{ color: element.color, background: element.backgroundColor }"
                    class="rounded p-2 mb-2 cursor-pointer"
                  >
                    <div v-for="(child, cIndex) in element.items" :key="child.id">
                      <div
                        v-if="child.type === 'text' || child.type === 'button'"
                        :style="{ color: child.color, background: child.backgroundColor }"
                        class="rounded p-2 mb-2 cursor-pointer"
                      >
                        {{ child.label }}
                      </div>
                    </div>
                  </div>

                  <!-- Render other types (outside of container) -->
                  <div
                    v-else-if="element.type === 'text' || element.type === 'button'"
                    :style="{ color: element.color, background: element.backgroundColor }"
                    class="rounded p-2 mb-2 cursor-pointer"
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
      </div>

      <!-- Builder Canvas ------------------------------------------------------------------>
      <div class="col-span-8 p-3 mx-3" v-if="activeTab === 'editor'">
        <h2 class="font-bold mb-2">Form Builder</h2>
        <div
          class="space-y-3 p-4 bg-white border border-dashed border-gray-400 min-h-[400px]"
        >
          <div
            v-for="(element, index) in formElements"
            :key="element.id"
            class="relative p-3 border rounded cursor-pointer"
            @click="selectElement(index)"
            :style="{
              backgroundColor: element.backgroundColor,
              width: element.width,
              padding: element.padding,
              margin: element.margin,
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
                @click.stop="copyElement(index)"
                class="bg-blue-500 text-white text-xs px-1 rounded hover:bg-blue-600"
              >
                📄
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

            <!-- If it's a standard container -->

            <template v-else-if="element.type === 'container'">
              <div
                class="flex gap-2 border p-2"
                :style="{ color: element.color, width: element.width }"
              >
                <div
                  v-for="(colIndex, index) in element.columns"
                  :key="index"
                  class="border p-2 bg-gray-300"
                  :style="{
                    width: 100 / element.columns + '%',
                    background: element.boxbg,
                  }"
                  @dragover.prevent
                  @drop="onDrop($event, index, element)"
                >
                  <div
                    v-for="(item, idx) in (element.items || []).filter(
                      (i) => i.column === index
                    )"
                    :key="idx"
                    :class="[
                      'bg-white p-2 my-1 border rounded cursor-move',
                      selectedIndex !== null && selectedItemIndex !== null,
                    ]"
                    draggable="true"
                    @dragstart="onDragStartMove($event, item, element)"
                    @click="selectItem(element, item)"
                    class="bg-white p-2 my-1 border rounded cursor-move relative"
                  >
                    <div class="border p-2">
                      <!-- Text and Buttons  view and settings *************** -->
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
                        <h2 v-if="item.type === 'text'">{{ item.content }}</h2>
                        <div
                          v-if="item.type === 'button'"
                          :style="{
                            height: item.height,
                            'text-align': item.align,
                          }"
                        >
                          <!-- Anchor Button -->
                          <a
                            style="pointer-events: none"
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
                          :src="getImageUrl(item.src)"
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
                          <input
                            disabled
                            :type="item.inputType"
                            :placeholder="item.placeholder"
                            :required="item.required"
                            :style="{
                              background: item.backgroundColor || 'transparent',
                              'border-radius': item.radius + 'px',
                            }"
                            class="w-full h-full px-2 bg-transparent border p-3 focus:outline-none"
                          />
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
                      <!-- divider view and settings *************** -->
                      <div v-if="item.type === 'menu'">
                        <div
                          class="p-3 border-b"
                          v-for="res in responsePages"
                          :key="res.slug"
                        >
                          <div
                            v-if="res.business"
                            :href="`/${res.business.business_slug}/${res.slug}`"
                          >
                            {{ res.title }}
                          </div>
                          <span v-else>{{ res.title }}</span>
                        </div>
                      </div>
                      <!-- divider view and settings *************** -->
                      <!-- category view and settings *************** -->
                      <div
                        v-if="item.type === 'category'"
                        :style="{
                          width: item.width,
                          height: item.height,
                          'text-align': item.align,
                          'font-size': item.fontSize + 'px',
                          color: item.color,
                        }"
                      >
                        {{ item.content }}
                        <div v-if="filteredDynamicData && filteredDynamicData.length">
                          <!-- <p class="mt-2">Selected: {{ selectedField }} →</p> -->

                          <!-- <div v-for="(value, ind) in filteredDynamicData" :key="ind">
                            <div
                              v-for="(val, key, index) in JSON.parse(value.form_json)"
                              :key="index"
                            >
                              
                              <div v-if="key === selectedField">
                                <span class="bg-blue-200 mb-2">
                                  {{ val }}
                                </span>
                              </div>
                            </div>
                          </div> -->
                        </div>
                      </div>
                      <!-- category view and settings *************** -->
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
                            'bg-white p-2 my-1 border rounded relative',
                            selectedIndex !== null &&
                            selectedItemIndex !== null &&
                            formElements[selectedIndex]?.loopsitems?.[selectedItemIndex]
                              ?.id === loopItem.id
                              ? 'ring-2 ring-blue-500'
                              : '',
                          ]"
                          @click="selectLoopItem(index, itemIdx, loopIdx, loopItem)"
                          draggable="false"
                        >
                          <!-- Control buttons -->
                          <div class="absolute top-1 right-1 flex gap-1">
                            <button
                              class="bg-gray-200 text-xs px-1 rounded"
                              @click.stop="moveUploop(item.loopsitems, loopIdx)"
                              :disabled="loopIdx === 0"
                            >
                              ↑
                            </button>
                            <button
                              class="bg-gray-200 text-xs px-1 rounded"
                              @click.stop="moveDownloop(item.loopsitems, loopIdx)"
                              :disabled="loopIdx === item.loopsitems.length - 1"
                            >
                              ↓
                            </button>
                            <button
                              class="bg-red-400 text-xs px-1 rounded text-white"
                              @click.stop="deleteItemloop(item.loopsitems, loopIdx)"
                            >
                              ✕
                            </button>
                          </div>

                          <!-- Render content -->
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
                        </div>
                      </div>

                      <!-- Loops view and settings *************** -->

                      <!-- Cart loop items container view and settings *************** ^^^^^^^^^^^^^^-->
                      <div
                        v-if="item.type === 'cartitemsloop'"
                        :style="{
                          width: item.width,
                          height: item.height,
                        }"
                        class="border p-2 bg-gray-100"
                        @dragover.prevent
                        @drop="onDropCart($event, index, item)"
                      >
                        <div
                          v-for="(cartItem, cartIdx) in item.cartitems || []"
                          :key="cartItem.id || cartIdx"
                          :class="[
                            'bg-white p-2 my-1 border rounded relative',
                            selectedIndex !== null &&
                            selectedItemIndex !== null &&
                            formElements[selectedIndex]?.cartitems?.[selectedItemIndex]
                              ?.id === cartItem.id
                              ? 'ring-2 ring-blue-500'
                              : '',
                          ]"
                          @click="selectcartItem(index, itemIdx, cartIdx, cartItem)"
                          draggable="false"
                        >
                          <!-- Control buttons -->
                          <div class="absolute top-1 right-1 flex gap-1">
                            <button
                              class="bg-gray-200 text-xs px-1 rounded"
                              @click.stop="cartUpMove(item.cartitems, cartIdx)"
                              :disabled="cartIdx === 0"
                            >
                              ↑
                            </button>
                            <button
                              class="bg-gray-200 text-xs px-1 rounded"
                              @click.stop="cartDownMove(item.cartitems, cartIdx)"
                              :disabled="cartIdx === item.cartitems.length - 1"
                            >
                              ↓
                            </button>
                            <button
                              class="bg-red-400 text-xs px-1 rounded text-white"
                              @click.stop="cartDeleteMove(item.cartitems, cartIdx)"
                            >
                              ✕
                            </button>
                          </div>

                          <!-- Render content -->
                          <component
                            :is="'div'"
                            v-if="cartItem.type === 'viewtitle'"
                            :style="{
                              width: cartItem.width,
                              height: cartItem.height,
                              color: cartItem.color,
                              background: cartItem.backgroundColor,
                              'font-size': cartItem.fontSize + 'px',
                            }"
                          >
                            {{ cartItem.content }}
                          </component>
                          <div
                            v-if="cartItem.type === 'quantity'"
                            class="flex items-center justify-between space-x-2"
                          >
                            <div class="flex gap-2 items-center">
                              <span class="font-medium">{{ cartItem.content }}</span>

                              <!-- Decrease -->
                              <button
                                class="w-6 h-6 flex items-center justify-center bg-gray-200 rounded hover:bg-gray-300"
                              >
                                –
                              </button>

                              <!-- Input field -->
                              <input
                                type="number"
                                v-model.number="cartItem.value"
                                min="1"
                                class="w-16 text-center border rounded"
                                disabled
                              />

                              <!-- Increase -->
                              <button
                                class="w-6 h-6 flex items-center justify-center bg-gray-200 rounded hover:bg-gray-300"
                              >
                                +
                              </button>
                            </div>
                            <div><input type="text" class="border rounded" /></div>
                          </div>

                          <componentd
                            v-if="cartItem.type === 'totalprice'"
                            :style="{
                              width: cartItem.width,
                              height: cartItem.height,
                              color: cartItem.color,
                              background: cartItem.backgroundColor,
                              'font-size': cartItem.fontSize + 'px',
                            }"
                          >
                            {{ cartItem.content }}
                          </componentd>

                          <div v-else-if="cartItem.type === 'viewimage'">
                            <img
                              src="https://images.pexels.com/photos/319922/pexels-photo-319922.jpeg"
                              alt="image dummy"
                            />
                            {{ cartItem.content }}
                          </div>

                          <div v-else-if="cartItem.type === 'button'">
                            {{ cartItem.type }}
                          </div>
                        </div>
                      </div>

                      <!-- Cart loop items container view and settings *************** -->

                      <!-- view title view and settings *************** -->
                      <div
                        v-if="item.type === 'viewtitle'"
                        :style="{
                          width: item.width,
                          height: item.height,
                        }"
                      >
                        <h2
                          v-if="item.type === 'viewtitle'"
                          :style="{
                            'font-size': item.fontSize + 'px',
                            color: item.color,
                            background: item.backgroundColor,
                          }"
                        >
                          {{ item.content }}
                        </h2>
                      </div>
                      <!-- view title view and settings *************** -->
                      <!-- view Image view and settings *************** -->
                      <div
                        v-if="item.type === 'viewimage'"
                        :style="{
                          width: item.width,
                          height: item.height,
                        }"
                      >
                        <img
                          :src="getImageUrl(item.src)"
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
                      <!-- view Image view and settings *************** -->
                      <!-- column view and  -->
                      <div
                        v-if="item.type === 'column'"
                        :class="[item.display, item.justifyContent, item.flexDirection]"
                        @dragover.prevent
                        @drop="onDropCols($event, index, item)"
                      >
                        <!-- 🔹 Placeholder only if column is empty -->
                        <div
                          v-if="!item.colitems || item.colitems.length === 0"
                          class="text-gray-400 text-sm italic p-2 border border-dashed rounded"
                        >
                          Drop here
                        </div>

                        <!-- 🔹 Render column items -->
                        <div
                          v-for="(colItem, colIdx) in item.colitems || []"
                          :key="colItem.id || colIdx"
                          :class="[
                            'bg-white p-2 my-1 border rounded relative',
                            selectedcolIndex !== null &&
                            selectedcolItemIndex !== null &&
                            formElements[selectedcolIndex]?.colitems?.[
                              selectedcolItemIndex
                            ]?.id === colItem.id
                              ? 'ring-2 ring-blue-500'
                              : '',
                          ]"
                          @click="selectcolItem(index, itemIdx, colIdx, colItem)"
                          draggable="false"
                        >
                          <!-- 🔹 Actions (move up, down, delete) -->
                          <div class="absolute top-1 right-1 flex gap-1">
                            <button
                              class="bg-gray-200 hover:bg-gray-500 text-xs px-1 rounded"
                              @click.stop="moveupcol(item, colIdx)"
                            >
                              &#8592;
                            </button>
                            <button
                              class="bg-gray-200 hover:bg-gray-500 text-xs px-1 rounded"
                              @click.stop="movedowncol(item, colIdx)"
                            >
                              &#8594;
                            </button>
                            <button
                              class="bg-red-200 hover:bg-red-300 text-xs px-1 rounded text-red-700"
                              @click.stop="deletecol(item, colIdx)"
                            >
                              ✖
                            </button>
                          </div>

                          <!-- 🔹 Render colItem -->
                          <component
                            :is="'div'"
                            v-if="colItem.type === 'viewtitle'"
                            :style="{
                              width: colItem.width,
                              height: colItem.height,
                              color: colItem.color,
                              background: colItem.backgroundColor,
                              'font-size': colItem.fontSize + 'px',
                            }"
                          >
                            {{ colItem.content }}
                          </component>
                          <component :is="'div'" v-if="colItem.type === 'menu'">
                            <ul>
                              <li v-for="page in responsePages" :key="page.id">
                                {{ page }} dsfsdf
                              </li>
                            </ul>
                          </component>
                          <component
                            :is="'div'"
                            v-if="colItem.type === 'totalprice'"
                            :style="{
                              width: colItem.width,
                              height: colItem.height,
                              color: colItem.color,
                              background: colItem.backgroundColor,
                              'font-size': colItem.fontSize + 'px',
                            }"
                          >
                            {{ colItem.content }}
                          </component>

                          <component
                            :is="'div'"
                            v-if="colItem.type === 'text'"
                            :style="{
                              width: colItem.width,
                              height: colItem.height,
                              color: colItem.color,
                              background: colItem.backgroundColor,
                              'font-size': colItem.fontSize + 'px',
                            }"
                          >
                            {{ colItem.content }}
                          </component>
                          <component
                            :is="'div'"
                            v-if="colItem.type === 'image'"
                            :style="{
                              width: colItem.width,
                              height: colItem.height,
                            }"
                          >
                            <img
                              :src="getImageUrl(colItem.src)"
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
                          </component>
                        </div>
                      </div>

                      <!-- column view and  -->
                    </div>
                    <div class="absolute top-1 right-1 flex gap-1">
                      <!-- Copy Button -->
                      <button
                        class="text-blue-500"
                        @click.stop="copyElementInner(element, item)"
                      >
                        📄
                      </button>

                      <!-- Move Up Button -->
                      <button
                        class="text-green-500"
                        @click.stop="moveUpLoop(element, item)"
                      >
                        ⬆️
                      </button>

                      <!-- Move Down Button -->
                      <button
                        class="text-green-500"
                        @click.stop="moveDownLoop(element, item)"
                      >
                        ⬇️
                      </button>

                      <!-- Delete Button -->
                      <button
                        class="text-red-500"
                        @click.stop="deleteElementInner(element, item)"
                      >
                        ❌
                      </button>
                    </div>
                  </div>
                </div>
              </div>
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
                    <div @click="availableDataShowSteps(step)">
                      <p class="text-[10px] text-gray-400">{{ step.name }}</p>
                      <p class="text-[12px]">{{ step.description }}</p>
                    </div>
                  </div>

                  <div class="relative self-end group">
                    <!-- Trigger icon -->
                    <i class="fa-solid fa-ellipsis-vertical cursor-pointer"></i>

                    <!-- Dropdown -->
                    <ul
                      class="absolute right-0 top-0 mt-2 w-36 bg-white shadow-md rounded-md hidden group-hover:block z-10"
                    >
                      <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer">
                        Delete item
                      </li>
                      <!-- Add more items if needed -->
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <!-- step add more step 1 ,step 3 -->

            <!-- navigation settings deferent boxes  ---------===============----------->
            <div
              class="fixed w w-[350px] right-20 top-36 mt-4 border bg-gray-700 text-white"
            >
              <template
                v-if="activeTabSetting === 'page' || activeTabSetting?.tabType === 'page'"
              >
                <p class="bg-gray-800 text-white p-3 rounded-t">
                  You selected: Go to page
                </p>
                <!-- Put page-related inputs/settings here -->
                <div class="p-3">
                  <input
                    type="url"
                    placeholder="Enter URL..."
                    class="border p-1 w-full"
                    v-model="form.gotopage"
                  />
                </div>
              </template>

              <template
                v-else-if="
                  activeTabSetting === 'navigation' ||
                  activeTabSetting?.tabType === 'navigation'
                "
              >
                <p class="bg-gray-800 text-white p-3 rounded-t">
                  You selected: Navigation
                </p>

                <!-- Destination -->
                <div class="grid grid-cols-5 gap-3 px-3 p-2">
                  <div class="col-span-2">Destination</div>
                  <div class="col-span-3">
                    <select
                      v-model="form.navigation.destination"
                      class="border border-gray-300 rounded p-1"
                    >
                      <option
                        class="p-3 border-b text-black"
                        v-for="page in responsePages"
                        :key="page.slug"
                        :value="page.id"
                      >
                        {{ page.title }}
                      </option>
                      <option value="" disabled>Select a page...</option>
                    </select>
                  </div>
                </div>

                <!-- Data to send -->
                <div class="grid grid-cols-5 gap-3 px-3 p-2">
                  <div class="col-span-2">Data to send</div>
                  <div class="col-span-3">
                    <input
                      type="text"
                      class="border border-gray-300 rounded p-1 w-full"
                      v-model="form.navigation.data"
                      placeholder="Enter data to send"
                    />
                  </div>
                </div>

                <!-- Open in a new tab -->
                <div class="grid grid-cols-5 gap-3 px-3 p-2">
                  <div class="col-span-2">Open in a new tab</div>
                  <div class="col-span-3">
                    <input type="checkbox" v-model="form.navigation.newTab" />
                  </div>
                </div>
              </template>

              <template
                v-else-if="
                  activeTabSetting === 'data' || activeTabSetting?.tabType === 'data'
                "
              >
                <p class="bg-gray-800 text-white p-3 rounded-t">
                  You selected: Data Send
                  <!-- {{ activeTabSetting.label }}{{ activeTabSetting?.description }} -->
                </p>
                <!-- Data content -->

                <div class="p-3">
                  <input
                    type="text"
                    placeholder="Enter object name..."
                    class="border p-1 w-full"
                  />
                </div>
              </template>
              <template v-else-if="activeTabSetting.label === 'Button'">
                <p class="bg-gray-800 text-white p-3 rounded-t">
                  You selected: {{ activeTabSetting.label }}
                </p>
                <!-- Data content -->
                <div class="p-3">Welcome ❤</div>
              </template>
              <template v-else-if="activeTabSetting.label === 'Heading (Text)'">
                <p class="bg-gray-800 text-white p-3 rounded-t">
                  You selected: {{ activeTabSetting.label }}
                </p>
                <div class="p-3">Welcome 😍</div>
                <!-- Data content -->
              </template>
              <div>
                <button
                  class="m-3 p-3 px-2 rounded bg-blue-500"
                  @click="saveActioninDB()"
                >
                  Save Data
                </button>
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
        <h2 class="font-bold mb-2">databaseddd</h2>
        <div class="flex">
          <div class="p-2 border cursor-pointer">Data types</div>
          <div class="p-2 border cursor-pointer">Privacy</div>
          <div class="p-2 border cursor-pointer">App data</div>
        </div>
        <div class="flex">
          <div class="w-[300px] py-3">
            Data types
            <hr />
            <div class="flex justify-between items-center py-3">
              <div>newData</div>
              <div>Publicly visible</div>
            </div>

            <div class="border p-3">
              <form action="">
                <div class="flex justify-between items-center">
                  <div>New type</div>
                  <div><input type="text" class="border" /></div>
                </div>
                <div class="flex justify-between items-center">
                  <div>
                    Make this data type private by default Things are visible to everyone
                  </div>
                  <div><input type="checkbox" class="border" /></div>
                </div>
                <div class="flex justify-between items-center">
                  <div></div>
                  <div><input type="submit" class="border p-2" /></div>
                </div>
              </form>
            </div>
          </div>
          <div></div>
        </div>

        <div class="relative">
          <h2 class="text-lg font-bold mb-4">Form Data</h2>
          <table class="table-auto border-collapse border border-gray-300 w-full">
            <thead>
              <tr class="bg-gray-100">
                <th class="border border-gray-300 p-2">ID</th>
                <th class="border border-gray-300 p-2">Page</th>
                <th class="border border-gray-300 p-2">Business</th>
                <th class="border border-gray-300 p-2">Slug</th>
                <th class="border border-gray-300 p-2">Product</th>
                <th class="border border-gray-300 p-2">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="form in formsSubmitedData" :key="form.id">
                <td class="border border-gray-300 p-2">{{ form.id }}</td>
                <td class="border border-gray-300 p-2">
                  {{ form.title }}
                </td>

                <td class="border border-gray-300 p-2">
                  {{ form.business.business }}
                </td>
                <td class="border border-gray-300 p-2">
                  {{ form.page_slug }}
                </td>
                <td class="border border-gray-300 p-2">
                  <strong class="flex" v-for="(key, value) in JSON.parse(form.form_json)">
                    <!-- {{ value }} : {{ key }} &nbsp; || &nbsp; -->
                    <label for="" class="w-[20%]">{{ value }} : &nbsp;</label>
                    <p class="text-[12px] w-[100%] mb-3">{{ key }}</p>
                  </strong>
                </td>
                <td class="border border-gray-300 p-2 w-44">
                  <button
                    @click="deleteForm(form.id)"
                    class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600"
                  >
                    Delete
                  </button>
                  <button
                    @click="updateForm(form.id)"
                    class="bg-green-500 text-white px-3 ml-2 py-1 rounded hover:bg-green-600"
                  >
                    Update
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
          <!-- Update model Box  -->
          <div
            v-if="updatemodelbox"
            class="fixed z-50 top-0 right-0 w-[70%] bg-white border shadow-md rounded overflow-y-auto"
          >
            <div class="flex justify-between p-3 border cursor-pointer bg-gray-300">
              <h2>Update Form</h2>
              <div @click="updateModelBoxHide">X</div>
            </div>
            <div class="p-3">
              <div v-if="formFieldsUpdate">
                <div v-for="(val, key) in formFieldsUpdate" :key="key" class="mb-3">
                  <label for=""> {{ key }}</label>
                  <input
                    type="text"
                    class="border p-2 w-full rounded-md"
                    v-model="formFieldsUpdate[key]"
                  />
                </div>
                <button
                  class="p-2 px-4 rounded bg-blue-500 text-white"
                  @click="updateFormDataFun(updateFormData.id)"
                >
                  Update
                </button>
              </div>
            </div>
          </div>
          <!-- Update model Box  -->
        </div>
      </div>
      <!-- select section with items backend -->
      <div class="col-span-10 p-3 mx-3" v-if="activeTab === 'backend'">
        <h2 class="font-bold mb-2">backend</h2>

        <div>
          <h2 class="text-lg font-bold mb-4">Form Data</h2>
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th
                  scope="col"
                  class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                >
                  Order ID
                </th>

                <th
                  scope="col"
                  class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                >
                  Customer
                </th>
                <th
                  scope="col"
                  class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                >
                  Quantity
                </th>
                <th
                  scope="col"
                  class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                >
                  Date
                </th>
                <th
                  scope="col"
                  class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                >
                  Amount
                </th>
                <th
                  scope="col"
                  class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                >
                  Status
                </th>
                <th
                  scope="col"
                  class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                >
                  Action
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="form in SubmitedPayments" :key="form.id">
                <!-- <td class="border border-gray-300 p-2">{{ form.id }}</td> -->
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                  {{ form.payment_products }}
                </td>

                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  <strong
                    class="flex"
                    v-for="(key, value) in JSON.parse(form.payment_user)"
                  >
                    <!-- {{ value }} : {{ key }} &nbsp; || &nbsp; -->
                    <label for="" class="">{{ value }} : &nbsp;</label>
                    <p class="font-light text-blue-600">{{ key }}</p>
                  </strong>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                  {{ form.quantity }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ formatDate(form.created_at) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  Rs :{{ form.payment_price }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span
                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800"
                    >Completed</span
                  >
                </td>

                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  <button @click="deletePayment(form.id)">
                    <i class="hover:text-red-500 fa-solid fa-trash"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Settings Panel -->
      <div class="col-span-2 p-3 text-white bg-gray-800" v-if="activeTab === 'editor'">
        <div class="sticky top-0 z-50">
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
              <div v-if="selectedIndex !== null && selectedItemIndex !== null">
                <!-- images view and settings *************** -->
                <div
                  v-if="
                    selectedIndex !== null &&
                    selectedItemIndex !== null &&
                    formElements[selectedIndex] &&
                    formElements[selectedIndex].items &&
                    formElements[selectedIndex].items[selectedItemIndex] &&
                    [
                      'button',
                      'text',
                      'paragraph',
                      'image',
                      'text-display',
                      'divider',
                      'viewtitle',
                      'viewimage',
                    ].includes(formElements[selectedIndex].items[selectedItemIndex].type)
                  "
                >
                  <label class="block">
                    Label:
                    <input
                      v-model="formElements[selectedIndex].items[selectedItemIndex].label"
                      class="w-full p-1 border rounded"
                    />
                  </label>

                  <label
                    class="block"
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].type ===
                        'viewtitle' ||
                      formElements[selectedIndex].items[selectedItemIndex].type ===
                        'viewimage'
                    "
                  >
                    Classes :
                    <input
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].classes
                      "
                      class="w-full p-1 border rounded"
                    />
                  </label>

                  <label
                    class="block relative"
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].type ===
                        'viewtitle' ||
                      formElements[selectedIndex].items[selectedItemIndex].type ===
                        'viewimage'
                    "
                  >
                    Set Value Title :
                    <input
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].content
                      "
                      class="w-full p-1 border rounded"
                    />
                    <div class="absolute top-7 right-3" @click="openSettingtitle">
                      <i class="fa-solid fa-gear"></i>
                    </div>
                    <div
                      v-if="boxTitleSet"
                      class="absolute bg-white text-black p-3 w-[280px]"
                    >
                      <div class="flex justify-between items-center">
                        <div>Set title</div>
                        <div class="w-32">
                          <select
                            class="w-full border p-1"
                            @change="getAllSubmitedForms($event)"
                          >
                            <option value="">Select Business</option>
                            <option
                              v-for="(business, inx) in responseBusiness"
                              :key="business.id"
                              :value="business.id"
                            >
                              {{ business.business }}
                            </option>
                          </select>

                          <div
                            v-for="(page, inx) in pageSections"
                            :key="page.id"
                            class="mb-2 border p-2"
                          >
                            <div v-if="page.form_json">
                              <select
                                name=""
                                id=""
                                v-model="
                                  formElements[selectedIndex].items[selectedItemIndex]
                                    .setvalue
                                "
                              >
                                <option value="">Select</option>
                                <option
                                  v-for="(value, key) in JSON.parse(page.form_json)"
                                  :key="key"
                                  :value="key"
                                >
                                  {{ key }}
                                </option>
                              </select>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </label>
                  <div
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].type ===
                      'text-display'
                    "
                    class="block"
                  >
                    <label class="block">
                      Placeholder:
                      <input
                        v-model="
                          formElements[selectedIndex].items[selectedItemIndex].placeholder
                        "
                        class="w-full p-1 border rounded"
                      />
                    </label>
                    <label class="block my-3">
                      Select type:
                      <!-- Inside the component's settings panel -->
                      <select
                        v-model="
                          formElements[selectedIndex].items[selectedItemIndex].inputType
                        "
                        class="border p-1 rounded"
                      >
                        <option value="text">Text</option>
                        <option value="email">Email</option>
                        <option value="number">Number</option>
                        <option value="password">Password</option>
                        <option value="date">Date</option>
                        <option value="url">URL</option>
                        <option value="checkbox">Checkbox</option>
                        <option value="radio">Radio</option>
                      </select>
                    </label>
                    <label>
                      Is Required:
                      <!-- Inside the component's settings panel -->
                      <input
                        type="checkbox"
                        v-model="
                          formElements[selectedIndex].items[selectedItemIndex].required
                        "
                      />
                    </label>
                  </div>

                  <label
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].type === 'text'
                    "
                    class="block"
                  >
                    Edit Text:
                    <input
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].content
                      "
                      class="w-full p-1 border rounded"
                    />
                  </label>
                  <label
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].type ===
                      'paragraph'
                    "
                    class="block"
                  >
                    Content :
                    <textarea
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].content
                      "
                      class="w-full p-1 border rounded"
                      placeholder="add multiple lines"
                    ></textarea>
                  </label>

                  <label class="block mt-2">
                    <button
                      class="bg-gray-700 rounded text-white text-center p-2"
                      @click="
                        setWorkFlow(formElements[selectedIndex].items[selectedItemIndex])
                      "
                    >
                      WorkFlow
                    </button>
                  </label>

                  <label
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].type !=
                        'image' &&
                      formElements[selectedIndex].items[selectedItemIndex].type !=
                        'divider'
                    "
                    class="block"
                  >
                    Text Color:
                    <input
                      type="color"
                      v-model="formElements[selectedIndex].items[selectedItemIndex].color"
                      class="w-full p-1 border rounded"
                    />
                  </label>
                  <label
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].type ===
                      'image'
                    "
                    class="block"
                  >
                    Image URL:
                    <input
                      type="url"
                      v-model="formElements[selectedIndex].items[selectedItemIndex].src"
                      class="w-full p-1 border rounded"
                    />
                  </label>

                  <label class="block">
                    Background Color:
                    <input
                      type="color"
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex]
                          .backgroundColor
                      "
                      class="w-full p-1 border rounded"
                    />
                    <select
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex]
                          .backgroundColor
                      "
                    >
                      <option value="red">Red</option>
                      <option value="green">Green</option>
                      <option value="blue">Blue</option>
                      <option value="yellow">Yellow</option>
                      <option value="transparent">Transparent</option>
                    </select>
                  </label>
                  <label class="block">
                    Font Size:
                    <input
                      type="number"
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].fontSize
                      "
                      min="10"
                      max="50"
                      class="w-full p-1 border rounded"
                    />
                  </label>
                  <label
                    class="block"
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].type !=
                      'divider'
                    "
                  >
                    Border Radius:
                    <input
                      type="number"
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].radius
                      "
                      min="1"
                      max="50"
                      class="w-full p-1 border rounded"
                    />
                  </label>

                  <label class="block">
                    Width:
                    <div class="flex gap-3">
                      <select
                        v-model="
                          formElements[selectedIndex].items[selectedItemIndex].width
                        "
                        class="w-full p-1 border rounded"
                      >
                        <option value="100%">Full Width</option>
                        <option value="50%">Half Widht</option>
                        <option value="fit-content">fit</option>
                      </select>
                      <input
                        type="text"
                        class="border border-gray-50 rounded"
                        v-model="
                          formElements[selectedIndex].items[selectedItemIndex].width
                        "
                        placeholder="10px"
                      />
                    </div>
                  </label>
                  <label class="block">
                    Height:
                    <div class="flex gap-3">
                      <select
                        v-model="
                          formElements[selectedIndex].items[selectedItemIndex].height
                        "
                        class="w-full p-1 border rounded"
                      >
                        <option value="10vh">10vh</option>
                        <option value="7vh">7vh</option>
                        <option value="6vh">6vh</option>
                        <option value="5vh">5vh</option>
                        <option value="4vh">4vh</option>
                        <option value="fit-content">fit-content</option>
                      </select>
                      <input
                        type="text"
                        class="border border-gray-50 rounded"
                        v-model="
                          formElements[selectedIndex].items[selectedItemIndex].height
                        "
                        placeholder="10px"
                      />
                    </div>
                  </label>
                  <label class="block">
                    Align:
                    <select
                      v-model="formElements[selectedIndex].items[selectedItemIndex].align"
                      class="w-full p-1 border rounded"
                    >
                      <option value="left">Left</option>
                      <option value="center">Center</option>
                      <option value="right">Right</option>
                    </select>
                  </label>

                  <label
                    class="block"
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].type === 'text'
                    "
                  >
                    Heading Level:
                    <select
                      v-model="formElements[selectedIndex].items[selectedItemIndex].tag"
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

                  <label
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].type ===
                      'button'
                    "
                    class="block"
                  >
                    Tag Type:
                    <select
                      v-model="formElements[selectedIndex].items[selectedItemIndex].tag"
                      class="w-full p-1 border rounded"
                    >
                      <option value="button">Button</option>
                      <option value="a">Anchor Link</option>
                    </select>
                  </label>

                  <!-- Conditional -->
                  <label
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].tag === 'a'
                    "
                    class="block"
                  >
                    Href:
                    <input
                      v-model="formElements[selectedIndex].items[selectedItemIndex].href"
                      type="text"
                      class="w-full p-1 border rounded"
                    />
                  </label>

                  <label
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].tag === 'a'
                    "
                    class="block"
                  >
                    Target:
                    <select
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].target
                      "
                      class="w-full p-1 border rounded"
                    >
                      <option value="_self">Same Tab</option>
                      <option value="_blank">New Tab</option>
                    </select>
                  </label>

                  <label
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].tag ===
                      'button'
                    "
                    class="block"
                  >
                    Button Type:
                    <select
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].buttonType
                      "
                      class="w-full p-1 border rounded"
                    >
                      <option value="button">Button</option>
                      <option value="addtocart">Add To cart Button</option>
                      <option value="placeorder">Place Order</option>
                      <option value="submit">Submit</option>
                      <option value="addgeneral">Add General</option>

                      <option value="paymentsubmit">PaymentSubmit</option>
                      <option value="reset">Reset</option>
                    </select>
                  </label>
                </div>
                <div
                  v-if-else="
                    selectedIndex !== null &&
                    selectedItemIndex !== null &&
                    formElements[selectedIndex] &&
                    formElements[selectedIndex].items &&
                    formElements[selectedIndex].items[selectedItemIndex] &&
                    ['category'].includes(
                      formElements[selectedIndex].items[selectedItemIndex].type
                    )
                  "
                >
                  <label
                    class="block"
                    v-if="
                      formElements[selectedIndex] &&
                      formElements[selectedIndex].items[selectedItemIndex]
                    "
                  >
                    <select
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].valueCategory
                      "
                      class="border rounded p-1"
                      @change="
                        showJsonData(
                          formElements[selectedIndex].items[selectedItemIndex]
                            .valueCategory
                        )
                      "
                    >
                      <option
                        v-for="(value, idx) in pageSectionsCategory"
                        :key="idx"
                        :value="value.title"
                      >
                        {{ value.title }}
                      </option>
                    </select>
                    <div v-if="filteredDynamicData && filteredDynamicData.length">
                      <select
                        v-model="
                          formElements[selectedIndex].items[selectedItemIndex].dynamicdata
                        "
                        class="border rounded p-1 w-60 overflow-hidden my-2"
                      >
                        <option
                          class="w-60 overflow-hidden"
                          v-for="(value, key, idx) in JSON.parse(
                            filteredDynamicData[0].form_json
                          )"
                          :key="idx"
                          :value="key"
                        >
                          {{ key }}
                        </option>
                      </select>
                    </div>

                    <!-- Show selected category -->
                    <!-- <div>
                      You Selected :
                      <span class="text-[12px] text-red-500">
                        {{
                          formElements[selectedIndex].items[selectedItemIndex]
                            .valueCategory || "No category selected"
                        }}
                      </span>
                    </div> -->
                  </label>
                </div>
                <!-- loopContainer setting box show loops  ------------------------------>
                <div
                  v-if="
                    selectedIndex !== null &&
                    selectedItemIndex !== null &&
                    selectedLoopItemIndex !== null &&
                    formElements[selectedIndex]?.items?.[selectedItemIndex]?.loopsitems?.[
                      selectedLoopItemIndex
                    ]
                  "
                >
                  <!-- Example: edit title / image content -->
                  <label
                    v-if="
                      ['viewtitle', 'viewimage'].includes(
                        formElements[selectedIndex].items[selectedItemIndex].loopsitems[
                          selectedLoopItemIndex
                        ].type
                      )
                    "
                  >
                    Text :
                    <input
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].loopsitems[
                          selectedLoopItemIndex
                        ].tailwindClasses
                      "
                      class="w-full p-1 border rounded"
                    />
                  </label>

                  <label
                    v-if="
                      ['button'].includes(
                        formElements[selectedIndex].items[selectedItemIndex].loopsitems[
                          selectedLoopItemIndex
                        ].type
                      )
                    "
                  >
                  </label>
                  <label
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].loopsitems[
                        selectedLoopItemIndex
                      ].type === 'button'
                    "
                    class="block"
                  >
                    <input
                      type="text"
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].loopsitems[
                          selectedLoopItemIndex
                        ].tailwindClasses
                      "
                      class="w-full p-1 border rounded"
                    />
                    <br />
                    Tag Type:
                    <select
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].loopsitems[
                          selectedLoopItemIndex
                        ].tag
                      "
                      class="w-full p-1 border rounded"
                    >
                      <option value="button">Button</option>
                      <option value="a">Anchor Link</option>
                    </select>
                  </label>
                  <!-- Conditional -->
                  <label
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].loopsitems[
                        selectedLoopItemIndex
                      ].tag === 'a'
                    "
                    class="block"
                  >
                    Href:
                    <input
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].loopsitems[
                          selectedLoopItemIndex
                        ].href
                      "
                      type="text"
                      class="w-full p-1 border rounded"
                    />
                  </label>

                  <label
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].loopsitems[
                        selectedLoopItemIndex
                      ].tag === 'a'
                    "
                    class="block"
                  >
                    Target:
                    <select
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].loopsitems[
                          selectedLoopItemIndex
                        ].target
                      "
                      class="w-full p-1 border rounded"
                    >
                      <option value="_self">Same Tab</option>
                      <option value="_blank">New Tab</option>
                    </select>
                  </label>

                  <label
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].loopsitems[
                        selectedLoopItemIndex
                      ].tag === 'button'
                    "
                    class="block"
                  >
                    Button Type:
                    <select
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].loopsitems[
                          selectedLoopItemIndex
                        ].buttonType
                      "
                      class="w-full p-1 border rounded"
                    >
                      <option value="button">Button</option>
                      <option value="addtocart">Add To cart Button</option>
                      <option value="placeorder">Place Order</option>
                      <option value="submit">Submit</option>
                      <option value="reset">Reset</option>
                    </select>
                  </label>

                  <!-- Settings with gear icon -->
                  <label
                    class="block relative"
                    v-if="
                      ['viewtitle', 'viewimage'].includes(
                        formElements[selectedIndex].items[selectedItemIndex].loopsitems[
                          selectedLoopItemIndex
                        ].type
                      )
                    "
                  >
                    Set Value Title :
                    <input
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].loopsitems[
                          selectedLoopItemIndex
                        ].content
                      "
                      class="w-full p-1 border rounded"
                    />
                    <div class="absolute top-7 right-3" @click="openSettingtitle">
                      <i class="fa-solid fa-gear"></i>
                    </div>

                    <!-- Dropdown box -->
                    <div
                      v-if="boxTitleSet"
                      class="absolute bg-white text-black p-3 w-[280px]"
                    >
                      <div class="flex justify-between items-center">
                        <div>Set title</div>
                        <div class="w-32">
                          <select
                            class="w-full border p-1"
                            @change="getAllSubmitedForms($event)"
                          >
                            <option value="">Select Business</option>
                            <option
                              v-for="(business, inx) in responseBusiness"
                              :key="business.id"
                              :value="business.id"
                            >
                              {{ business.business }}
                            </option>
                          </select>

                          <div
                            v-for="(page, inx) in pageSections"
                            :key="page.id"
                            class="mb-2 border p-2"
                          >
                            <div v-if="page.form_json">
                              <select
                                v-model="
                                  formElements[selectedIndex].items[selectedItemIndex]
                                    .loopsitems[selectedLoopItemIndex].setvalue
                                "
                                class="w-full border p-1"
                              >
                                <option value="">Select</option>
                                <option
                                  v-for="(value, key) in JSON.parse(page.form_json)"
                                  :key="key"
                                  :value="key"
                                >
                                  {{ key }}
                                </option>
                              </select>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </label>
                </div>
                <!-- loop items Container settings and box shows cols ----------------------------->

                <!-- Cart items Add to Cart page design '''''''''''''''''''''''''''''''''''''''''''''''''''''' -->
                <div
                  v-if="
                    selectedIndex !== null &&
                    selectedItemIndex !== null &&
                    selectedcartItemIndex !== null &&
                    formElements[selectedIndex]?.items?.[selectedItemIndex]?.cartitems?.[
                      selectedcartItemIndex
                    ]
                  "
                >
                  <!-- Example: edit title / image content -->
                  <label
                    v-if="
                      ['viewtitle', 'viewimage', 'totalprice'].includes(
                        formElements[selectedIndex].items[selectedItemIndex].cartitems[
                          selectedcartItemIndex
                        ].type
                      )
                    "
                  >
                    Text :
                    <input
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].cartitems[
                          selectedcartItemIndex
                        ].tailwindClasses
                      "
                      class="w-full p-1 border rounded"
                    />
                  </label>

                  <label
                    v-if="
                      ['button'].includes(
                        formElements[selectedIndex].items[selectedItemIndex].cartitems[
                          selectedcartItemIndex
                        ].type
                      )
                    "
                  >
                  </label>
                  <label
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].cartitems[
                        selectedcartItemIndex
                      ].type === 'button'
                    "
                    class="block"
                  >
                    <input
                      type="text"
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].cartitems[
                          selectedcartItemIndex
                        ].tailwindClasses
                      "
                      class="w-full p-1 border rounded"
                    />
                    <br />
                    Tag Type:
                    <select
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].cartitems[
                          selectedcartItemIndex
                        ].tag
                      "
                      class="w-full p-1 border rounded"
                    >
                      <option value="button">Button</option>
                      <option value="a">Anchor Link</option>
                    </select>
                  </label>
                  <!-- Conditional -->
                  <label
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].cartitems[
                        selectedcartItemIndex
                      ].tag === 'a'
                    "
                    class="block"
                  >
                    Href:
                    <input
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].cartitems[
                          selectedcartItemIndex
                        ].href
                      "
                      type="text"
                      class="w-full p-1 border rounded"
                    />
                  </label>

                  <label
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].cartitems[
                        selectedcartItemIndex
                      ].tag === 'a'
                    "
                    class="block"
                  >
                    Target:
                    <select
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].cartitems[
                          selectedcartItemIndex
                        ].target
                      "
                      class="w-full p-1 border rounded"
                    >
                      <option value="_self">Same Tab</option>
                      <option value="_blank">New Tab</option>
                    </select>
                  </label>

                  <label
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].cartitems[
                        selectedcartItemIndex
                      ].tag === 'button'
                    "
                    class="block"
                  >
                    Button Type:
                    <select
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].cartitems[
                          selectedcartItemIndex
                        ].buttonType
                      "
                      class="w-full p-1 border rounded"
                    >
                      <option value="button">Button</option>
                      <option value="addtocart">Add To cart Button</option>
                      <option value="placeorder">Place Order</option>
                      <option value="submit">Submit</option>
                      <option value="reset">Reset</option>
                    </select>
                  </label>

                  <!-- Settings with gear icon -->
                  <label
                    class="block relative"
                    v-if="
                      ['viewtitle', 'viewimage', 'totalprice', 'quantity'].includes(
                        formElements[selectedIndex].items[selectedItemIndex].cartitems[
                          selectedcartItemIndex
                        ].type
                      )
                    "
                  >
                    Set Value Title :
                    <input
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].cartitems[
                          selectedcartItemIndex
                        ].content
                      "
                      class="w-full p-1 border rounded"
                    />
                    <div class="absolute top-7 right-3" @click="openSettingtitle">
                      <i class="fa-solid fa-gear"></i>
                    </div>

                    <!-- Dropdown box -->
                    <div
                      v-if="boxTitleSet"
                      class="absolute bg-white text-black p-3 w-[280px]"
                    >
                      <div class="flex justify-between items-center">
                        <div>Set title</div>
                        <div class="w-32">
                          <select
                            class="w-full border p-1"
                            @change="getAllSubmitedForms($event)"
                          >
                            <option value="">Select Business</option>
                            <option
                              v-for="(business, inx) in responseBusiness"
                              :key="business.id"
                              :value="business.id"
                            >
                              {{ business.business }}
                            </option>
                          </select>

                          <div
                            v-for="(page, inx) in pageSections"
                            :key="page.id"
                            class="mb-2 border p-2"
                          >
                            <div v-if="page.form_json">
                              <select
                                v-model="
                                  formElements[selectedIndex].items[selectedItemIndex]
                                    .cartitems[selectedcartItemIndex].setvalue
                                "
                                class="w-full border p-1"
                              >
                                <option value="">Select</option>
                                <option
                                  v-for="(value, key) in JSON.parse(page.form_json)"
                                  :key="key"
                                  :value="key"
                                >
                                  {{ key }}
                                </option>
                              </select>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </label>
                </div>

                <!-- Cart items Add to Cart page design '''''''''''''''''''''''''''''''''''''''''''''''''''''' -->

                <!-- columns Container settings and box shows cols ----------------------------->
                <div
                  v-if="
                    selectedIndex !== null &&
                    selectedItemIndex !== null &&
                    selectedcolItemIndex !== null &&
                    formElements[selectedIndex]?.items?.[selectedItemIndex]?.colitems?.[
                      selectedcolItemIndex
                    ]
                  "
                >
                  <!-- Example: edit title / image content -->
                  <label
                    v-if="
                      ['viewtitle', 'viewimage', 'text', 'totalprice'].includes(
                        formElements[selectedIndex].items[selectedItemIndex].colitems[
                          selectedcolItemIndex
                        ].type
                      )
                    "
                  >
                    Title:
                    <input
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].colitems[
                          selectedcolItemIndex
                        ].content
                      "
                      class="w-full p-1 border rounded"
                    />

                    Font Size:
                    <input
                      type="text"
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].colitems[
                          selectedcolItemIndex
                        ].fontSize
                      "
                      class="w-full p-1 border rounded"
                    />
                    Title:
                    <input
                      type="color"
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].colitems[
                          selectedcolItemIndex
                        ].color
                      "
                      class="w-full p-1 border rounded"
                    />
                  </label>
                  <label
                    v-if="
                      ['image'].includes(
                        formElements[selectedIndex].items[selectedItemIndex].colitems[
                          selectedcolItemIndex
                        ].type
                      )
                    "
                  >
                    src :
                    <input
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].colitems[
                          selectedcolItemIndex
                        ].src
                      "
                      class="w-full p-1 border rounded"
                    />
                    Button :
                    <input
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].colitems[
                          selectedcolItemIndex
                        ].width
                      "
                      class="w-full p-1 border rounded"
                    />
                    Link Go to :
                    <input
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].colitems[
                          selectedcolItemIndex
                        ].href
                      "
                      class="w-full p-1 border rounded"
                    />
                  </label>
                  <label
                    v-if="
                      ['viewtitle', 'viewimage', 'totalprice'].includes(
                        formElements[selectedIndex].items[selectedItemIndex].colitems[
                          selectedcolItemIndex
                        ].type
                      )
                    "
                  >
                    Set Value Title:
                    <input
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].colitems[
                          selectedcolItemIndex
                        ].content
                      "
                      class="w-full p-1 border rounded"
                    />
                  </label>

                  <label
                    v-if="
                      ['button'].includes(
                        formElements[selectedIndex].items[selectedItemIndex].colitems[
                          selectedcolItemIndex
                        ].type
                      )
                    "
                  >
                  </label>
                  <label
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].colitems[
                        selectedcolItemIndex
                      ].type === 'button'
                    "
                    class="block"
                  >
                    Tag Type:
                    <select
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].colitems[
                          selectedcolItemIndex
                        ].tag
                      "
                      class="w-full p-1 border rounded"
                    >
                      <option value="button">Button</option>
                      <option value="a">Anchor Link</option>
                    </select>
                  </label>
                  <!-- Conditional -->
                  <label
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].colitems[
                        selectedcolItemIndex
                      ].tag === 'a'
                    "
                    class="block"
                  >
                    Href:
                    <input
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].colitems[
                          selectedcolItemIndex
                        ].href
                      "
                      type="text"
                      class="w-full p-1 border rounded"
                    />
                  </label>

                  <label
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].colitems[
                        selectedcolItemIndex
                      ].tag === 'a'
                    "
                    class="block"
                  >
                    Target:
                    <select
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].colitems[
                          selectedcolItemIndex
                        ].target
                      "
                      class="w-full p-1 border rounded"
                    >
                      <option value="_self">Same Tab</option>
                      <option value="_blank">New Tab</option>
                    </select>
                  </label>

                  <label
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].colitems[
                        selectedcolItemIndex
                      ].tag === 'button'
                    "
                    class="block"
                  >
                    Button Type:
                    <select
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].colitems[
                          selectedcolItemIndex
                        ].buttonType
                      "
                      class="w-full p-1 border rounded"
                    >
                      <option value="button">Button</option>
                      <option value="addtocart">Add To cart Button</option>
                      <option value="placeorder">Place Order</option>
                      <option value="submit">Submit</option>
                      <option value="reset">Reset</option>
                    </select>
                  </label>

                  <!-- Settings with gear icon -->
                  <label
                    class="block relative"
                    v-if="
                      ['viewtitle', 'viewimage', 'totalprice'].includes(
                        formElements[selectedIndex].items[selectedItemIndex].colitems[
                          selectedcolItemIndex
                        ].type
                      )
                    "
                  >
                    Set Value Title :
                    <input
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].colitems[
                          selectedcolItemIndex
                        ].content
                      "
                      class="w-full p-1 border rounded"
                    />
                    <div class="absolute top-7 right-3" @click="openSettingtitle">
                      <i class="fa-solid fa-gear"></i>
                    </div>

                    <!-- Dropdown box -->
                    <div
                      v-if="boxTitleSet"
                      class="absolute bg-white text-black p-3 w-[280px]"
                    >
                      <div class="flex justify-between items-center">
                        <div>Set title</div>
                        <div class="w-32">
                          <select
                            class="w-full border p-1"
                            @change="getAllSubmitedForms($event)"
                          >
                            <option value="">Select Business</option>
                            <option
                              v-for="(business, inx) in responseBusiness"
                              :key="business.id"
                              :value="business.id"
                            >
                              {{ business.business }}
                            </option>
                          </select>

                          <div
                            v-for="(page, inx) in pageSections"
                            :key="page.id"
                            class="mb-2 border p-2"
                          >
                            <div v-if="page.form_json">
                              <select
                                v-model="
                                  formElements[selectedIndex].items[selectedItemIndex]
                                    .colitems[selectedcolItemIndex].setvalue
                                "
                                class="w-full border p-1"
                              >
                                <option value="">Select</option>
                                <option
                                  v-for="(value, key) in JSON.parse(page.form_json)"
                                  :key="key"
                                  :value="key"
                                >
                                  {{ key }}
                                </option>
                              </select>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </label>
                </div>
                <!-- columns Container settings and box shows cols ----------------------------->
              </div>
              <!-- 'button', 'text' view and settings *************** -->

              <div
                v-if="selectedIndex !== null"
                class="space-y-3 text-black bg-white p-3 rounded"
              >
                <!-- If Button and Text visible Button and Text Settings  -->

                <div v-if="formElements[selectedIndex]?.type === 'container'">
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
                    <input type="text" v-model="formElements[selectedIndex].width" />
                  </label>
                  <label class="block">
                    Width:
                    <input
                      v-model.number="formElements[selectedIndex].columns"
                      type="number"
                      min="1"
                      max="6"
                      class="border p-1"
                    />
                    <p>Columns: {{ formElements[selectedIndex].columns }}</p>
                  </label>
                  <label class="block">
                    Box Background:
                    <input
                      v-model="formElements[selectedIndex].boxbg"
                      type="color"
                      class="border p-1"
                    />
                  </label>
                  <!-- <div
                    v-if="
                      formElements[selectedIndex].items[selectedItemIndex].type ===
                      'column'
                    "
                  >
                    Display:

                    <select
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex]
                          .justifyContent
                      "
                      class="w-full p-1 border rounded"
                    >
                      <option value=" justify-between">Space Between</option>
                      <option value=" justify-evenly">Space Evenly</option>
                      <option value=" justify-around">Space Around</option>
                      <option value=" center">Center</option>
                    </select>
                    Flex :
                    <select
                      v-model="
                        formElements[selectedIndex].items[selectedItemIndex].flexDirection
                      "
                      class="w-full p-1 border rounded"
                    >
                      <option value=" flex-col">&darr;</option>
                      <option value=" flex-col-reverse">&uarr;</option>
                      <option value=" flex-row">&rarr;</option>
                      <option value=" flex-row-reverse">&larr;</option>
                    </select>
                  </div> -->
                </div>

                <div v-if="formElements[selectedIndex]?.type === 'viewitemsloop'">
                  <label class="block">
                    Add classes Parent:
                    <input
                      v-model="formElements[selectedIndex].classes"
                      type="text"
                      class="border p-1"
                    />
                  </label>
                </div>
                <div v-if="formElements[selectedIndex]?.type === 'viewitemsloop'">
                  <label class="block">
                    Add classes Child:
                    <input
                      v-model="formElements[selectedIndex].classesChild"
                      type="text"
                      class="border p-1"
                    />
                  </label>
                </div>
                <!-- If Button and Text visible Button and Text Settings  -->
              </div>
            </div>

            <div class="col-span-12" v-if="activeSetting === 'Layout'">
              <h2>Layout</h2>
              <div v-if="formElements && formElements.length">
                <label class="block"
                  >Padding:
                  <input
                    v-model="formElements[selectedIndex].padding"
                    class="w-full p-1 border rounded"
                  />
                </label>
                <label class="block"
                  >Margin:
                  <input
                    v-model="formElements[selectedIndex].margin"
                    class="w-full p-1 border rounded"
                  />
                </label>
                <label class="block"
                  >Border-Radius:
                  <input
                    v-model="formElements[selectedIndex].radius"
                    class="w-full p-1 border rounded"
                  />
                </label>
              </div>
            </div>
            <div class="col-span-12" v-if="activeSetting === 'Conditional'">
              <h2>Conditional</h2>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Preview -->
    <!-- <div class="bg-gray-100 border-t p-4" v-if="activeTab === 'editor'">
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
    </div> -->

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
import axios, { toFormData } from "axios";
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
      toolbox: [
        {
          type: "container",
          label: "Container",
          width: "100%",
          color: "#222",
          boxbg: "red",
          columns: 1,
          items: [],
        },
        {
          type: "text",
          label: "Heading (Text)",
          content: "Heading Text Here",
          color: "#000000",
          fontSize: "16" + "px",
          tagOptions: ["h1", "h2", "h3", "h4", "h5", "h6"], // Optional: allow user to select
          defaultTag: "h2",
          tailwindClasses: "",
          setworks: "workflow", // Workflow allowed
          required: false,
          workflowType: "link", // Will render as anchor if workflow used
        },

        {
          type: "paragraph",
          label: "Paragraph",
          content:
            "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry",
          defaultTag: "p",
          color: "#000000",
          fontSize: "16px",
        },
        {
          type: "button",
          label: "Button",
          tag: "button", // could be "button" or "a"
          buttonType: "submit", // or "button", "reset", only used if tag === 'button'
          href: "https://", // only used if tag === 'a'
          target: "_self", // for <a>: _blank, _self, _parent, etc.
          width: "150px",
          height: "50px",
          backgroundColor: "",
          color: "#000",
          fontSize: 16,
          radius: 6,
          align: "center",
          tailwindClasses: "",
        },
        {
          type: "image",
          label: "Image",
          defaultTag: "img",
          src: "https://images.pexels.com/photos/22632047/pexels-photo-22632047.jpeg",
          attr: "",
          tailwindClasses: "",
          href: "",
        },
        // {
        //   type: "radio",
        //   color: "#000000",
        //   fontSize: "16px",
        //   label: "Radio Group",
        //   options: ["Yes", "No"],
        //   required: false,
        //   setworks: null,
        // },
        {
          type: "divider",
          label: "Divider Line",
          height: "3px",
          width: "100%",
        },
        {
          type: "text-display",
          label: "Input Text",
          fontSize: "16px",
          color: "#000000",
          defaultTag: "input",
          placeholder: "Enter Name",
          inputType: "text",
          required: true,
          setworks: null,
        },
        {
          type: "column",
          label: "Column",
          width: "100%",
          color: "#222",
          display: "flex",
          flexDirection: "",
          justifyContent: "justify-between",
          flexAlignContent: "center",
          flexAlignItems: "center",

          colitems: [],
        },
        {
          type: "viewitemsloop",
          label: "ViewItemsloop",
          width: "100%",
          color: "#222",
          classes: "grid grid-cols-12 gap-2",
          classesChild: "col-span-4",
          loopitem: "",
          boxbg: "red",

          loopsitems: [],
        },
        {
          type: "viewtitle",
          label: "Viewtitle",
          content: "Product title ",
          color: "#000000",
          fontSize: "16" + "px",
          tagOptions: ["h1", "h2", "h3", "h4", "h5", "h6", "p"], // Optional: allow user to select
          defaultTag: "h2",
          setworks: "workflow", // Workflow allowed
          setvalue: "",

          required: false,
          workflowType: "link", // Will render as anchor if workflow used
        },
        {
          type: "viewimage",
          label: "Viewimage",
          content: "Product image ",
          setvalue: "",
        },

        {
          type: "cartitemsloop",
          label: "CartItemsloop",
          width: "100%",
          color: "#222",
          classes: "flex flex-col gap-2 border p-2",
          classesChild: " border p-2",
          loopitem: "",
          boxbg: "red",

          cartitems: [],
        },
        {
          type: "totalprice",
          label: "TotalPrice",
          content: "Total Price",
          setvalue: "",
        },
        {
          type: "menu",
          label: "Menu",
          content: "menu",
          menuitems: [],
        },
        {
          type: "quantity",
          label: "Quantity",
          content: "quantity",
          value: 1, // 👈 important!
          setvalue: "",
        },
        {
          type: "category",
          label: "Dynamic Data",
          content: "category",
          valueCategory: "",
          dynamicdata: "",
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
      workflowActions: [],
      selectedWorkflowElementId: "",

      saveWorkflowId: [],
      workNameId: [],
      // resopnse for pages
      responsePages: [], // for the page list
      selectedPageId: "",
      responseBusiness: [],
      selectedBusinessId: null,

      stepsDataElements: [],
      workflowpageboxshow: [],

      addStepsDataSave: [],
      form: {
        gotopage: "",
        navigation: {
          destination: "", // page ID
          data: "", // optional data
          newTab: false, // checkbox
        },
        datathing: "",
      },
      responsePagesPreview: "",
      draggedItem: null,
      pasteItem: "",
      selectedIndex: null, // container index
      selectedItemIndex: null, // inner item index
      draggedItemMove: [],
      responsePage: [], // for the page list
      responsePages: [], // all pages
      pageSearch: "", // search input
      openPagesSearch: true,
      createNewPageShow: false,
      fullSectionNewPageCreate: false,
      formPage: {
        title: "",
        slug: "",
        content: "",
        meta_title: "",
        meta_description: "",
        page_type: "0",
        business_id: "",
      },
      success: false,
      pageIdFillBusiness: "",
      boxTitleSet: false,
      pageSections: [],
      selectedBusinessIdrun: "",
      // product CRUD Opration like Save Update Delete and model box show hide box
      formsSubmitedData: [],
      updateFormData: [],
      updatemodelbox: false,

      formFieldsUpdate: [],

      // product CRUD Opration like Save Update Delete and model box show hide box
      SubmitedPayments: [],
      selectedLoopIndex: null, // loop container index inside items[]
      selectedLoopItemIndex: null, // loop child index inside loopsitems[]

      selectedcolIndex: null, // col container index inside items[]
      selectedcolItemIndex: null, // col child index inside colsitems[]

      selectedcartIndex: null,
      selectedcartItemIndex: null,

      lastSelectedPageId: null,

      pageSectionsCategory: [],

      filteredDynamicData: [],
      selectedField: null,
      selectedValue: null,

      userSelectBusinss: null,
    };
  },
  computed: {
    filteredPages() {
      if (!this.pageSearch) return this.responsePages;
      return this.responsePages.filter((page) =>
        page.title.toLowerCase().includes(this.pageSearch.toLowerCase())
      );
    },
  },

  mounted() {
    this.getAllLinks(); // runs when component loads
    this.getAllBusiness();
    this.showFormsData();
    this.showPayments();

    // load from localStorage if exists
    const savedPageId = localStorage.getItem("lastSelectedPage");
    this.lastSelectedPageId = localStorage.getItem("lastSelectedPage");

    if (savedPageId) {
      this.selectedPageId = savedPageId;
      // call pageDataReq directly with id
      this.pageDataReq(null, savedPageId);
    }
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
      if (tool.type === "container") {
        this.formElements.push({
          id: Date.now(),
          type: tool.type,
          label: tool.label || "Label",
          color: "#000000",
          backgroundColor: "",
          width: "100%",
          height: "fit-content",
          padding: "10px",
          margin: "0px",
          radius: "5px",

          columns: tool.columns || 1,
          items: [],
        });
      } else {
        alert("Please Select first Container and Darg in Container");
      }
    },

    selectElement(index) {
      this.selectedIndex = index;
      console.log("Selected:", index);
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
    copyElement(index) {
      const element = this.formElements[index];
      const copy = JSON.parse(JSON.stringify(element)); // deep clone
      this.formElements.splice(index + 1, 0, copy); // insert right below original
      this.selectedIndex = index + 1;
    },
    exportForm() {
      this.exportedJSON = JSON.stringify(this.formElements, null, 2);
    },
    async saveForm() {
      if (!this.selectedBusinessId) {
        alert("Please Select Buisiness Id First!");
      }
      try {
        const response = await axios.post("/api/save-page-element", {
          title: "My Custom Form",
          fields: this.formElements,
          pageId: this.selectedPageId,
          business: this.selectedBusinessId,
        });
        alert("Form saved successfully! ID: ");
        console.log(this.selectedPageId);
      } catch (error) {
        console.error("Save failed:", error);
        alert("Failed to save form.");
      }
    },

    // get id elements for workflow Tab open ---------------- selected elements
    setWorkFlow(elementId) {
      this.activeTab = "workflow";
      console.log("Open workflow for element:", elementId);
      this.selectedWorkflowElementId = elementId;

      this.workflowActionActive(elementId);

      this.activeTabSetting = elementId;
      console.log(" data workflow", this.activeTabSetting);
    },

    // plus Action like account set new action
    addNewAction() {
      this.newAction = !this.newAction;
    },

    // add more setting like workflow set page is workflow 2nd page
    tapSettingbox(tab) {
      // Toggle logic: if same tab is clicked, hide it
      console.log(tab);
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
      console.log(this.steps);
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

      this.stepsDataElements = [];
      this.stepsDataElements.push(elementId);
      this.activeTabSetting = elementId;
      this.getStepDateDB(this.selectedWorkflowElementId);
      this.steps = [];
    },
    availableDataShowSteps(step) {
      console.log("Clicked step:", step);
      // You can now show data or perform actions here
      this.activeTabSetting = step;
    },
    // Get all Links or Pages show on top side on the screen

    // add page with page type
    async submitPage(e) {
      e.preventDefault();

      try {
        await axios.post("/api/pages", this.formPage);
        this.success = true;

        // Clear the form
        this.formPage = {
          title: "",
          slug: "",
          content: "",
          meta_title: "",
          meta_description: "",
          page_type: "",
          business_id: "",
        };

        // Refresh list
        this.getAllLinks();
      } catch (e) {
        alert("Error creating page: " + e.response.data.message);
      }
    },
    // Get all Business name show on the top screen
    async getAllBusiness() {
      try {
        const res = await axios.get("/api/businesses");
        // console.log(res);
        this.responseBusiness = res.data;

        if (this.responseBusiness.length > 0) {
          this.userSelectBusinss = this.responseBusiness[0].id;
          console.log(this.userSelectBusinss);
        }

        console.log(this.responseBusiness);
      } catch (err) {
        console.log("Error fetching links:", err);
      }
    },
    async getAllLinks() {
      try {
        const res = await axios.get(`/api/get-all-links/${this.userSelectBusinss || ""}`);
        this.responsePages = res.data;
        console.log("page", this.responsePages);

        const menuItem = this.toolbox.find((el) => el.type === "menu");
        if (menuItem) {
          menuItem.menuitems = this.responsePages; // ✅ save links into builder schema
        }

        console.log("Menu updated:", menuItem.menuitems);
      } catch (err) {
        console.log("Error fetching links:", err);
      }
    },
    // Get all pages show data like elements and section
    async pageDataReq(event, id) {
      let selected = "";

      if (event) {
        selected = event.target.value;
      } else {
        selected = id;
      }

      // save selection in localStorage
      localStorage.setItem("lastSelectedPage", selected);
      this.formElements = "";
      try {
        const res = await axios.get(`/api/get-page-data/${selected}`);
        // console.log(res);
        let parsedFields = res.data.data.fields;
        this.selectedBusinessId = res.data.data.business_id; // this line paste in businesses drop down pass in business id
        this.getAllProdect(this.selectedBusinessId);
        this.formElements = Array.isArray(parsedFields) ? parsedFields : [];
      } catch (err) {
        console.error("Error fetching links:", err);
        this.formElements = []; // fallback
      }

      // You can now make an API call or update state
    },
    toOpenpageadds() {
      this.openPagesSearch = true;
      this.fullSectionNewPageCreate = false;
      this.createNewPageShow = true;
    },
    toOpenSearch() {
      this.openPagesSearch = false;
      this.fullSectionNewPageCreate = true;
      this.createNewPageShow = false;
    },
    async selectedPageShowSave(pageId) {
      this.fullSectionNewPageCreate = false; //hide page new create page section
      this.openPagesSearch = true;
      this.selectedPageId = pageId; // this line for page id pass in for select page id
      this.pageSearch = ""; // this pagesearch box empty as wish

      localStorage.setItem("lastSelectedPage", this.selectedPageId);
      this.lastSelectedPageId = localStorage.getItem("lastSelectedPage");
      this.formElements = "";
      try {
        const res = await axios.get(`/api/get-page-data/${pageId}`);
        // console.log(res);
        let parsedFields = res.data.data.fields;
        this.selectedBusinessId = res.data.data.business_id; // this line paste in businesses drop down pass in business id
        this.getAllProdect(this.selectedBusinessId);

        this.formElements = Array.isArray(parsedFields) ? parsedFields : [];
      } catch (err) {
        console.error("Error fetching links:", err);
        this.formElements = []; // fallback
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

          this.pageSectionsCategory = response.data;
        })
        .catch((error) => {
          console.error("Error fetching products:", error);
        });
    },
    showNewPagetrue() {
      this.createNewPageShow = !this.createNewPageShow;
    },
    showJsonData(selectedValue) {
      this.filteredDynamicData = this.pageSectionsCategory.filter(
        (section) => section.title === selectedValue
      );
    },

    // Get all pages show data like elements and section
    saveActioninDB() {
      // console.table("Steps : ", this.steps);
      // console.log(this.selectedWorkflowElementId);
      // console.log(this.form);

      const responsestepsave = axios.post(`/api/button-action-workflow/`, {
        steps: this.steps,
        buttonId: this.selectedWorkflowElementId,
        form: this.form,
        fields: this.formElements,
        pageId: this.selectedPageId,
      });
      console.log(responsestepsave);
    },
    async getStepDateDB(id) {
      try {
        this.steps = [];
        const res = await axios.get(`/api/get-steps-data/${id}`);
        const workflow = res.data.workflow;

        // Now you can access:
        const steps = workflow.steps; // This is an array
        const form = workflow.form; // This is an object

        // Example: parse JSON if fields are stored as JSON strings (optional, only if needed)
        const parsedSteps = Array.isArray(steps) ? steps : JSON.parse(steps);
        const parsedForm = typeof form === "object" ? form : JSON.parse(form);

        this.steps = parsedSteps;
        this.form = parsedForm;
      } catch (error) {
        console.error("Error fetching step data:", error);
      }
    },
    onDragStartMove(event, item, elem) {
      this.draggedItem = item; // just assign the item
    },
    onDragStartMove(event, item, elem) {
      this.draggedItem = item;
      this.draggedFrom = elem;
    },

    onDrop(event, columnIndex, targetContainer) {
      console.log("%", targetContainer, "%");
      if (!this.draggedItem) return;

      // remove from old
      const src = this.formElements.find((c) =>
        c.items?.some((i) => i.id === this.draggedItem.id)
      );
      if (src) {
        const i = src.items.findIndex((i) => i.id === this.draggedItem.id);
        if (i !== -1) src.items.splice(i, 1);
      }

      // add to new
      this.draggedItem.column = columnIndex;
      targetContainer.items.push(this.draggedItem);

      // 🔧 update selection to the moved item’s new position
      const movedId = this.draggedItem.id;
      this.selectedIndex = this.formElements.findIndex(
        (c) => c.id === targetContainer.id
      );
      this.selectedItemIndex = targetContainer.items.findIndex((i) => i.id === movedId);

      // clear drag state
      this.draggedItem = null;
      this.draggedFrom = null;
    },
    onDropLoop(e, columnIndex, loopContainer) {
      console.log(e, columnIndex, loopContainer);
      if (!this.draggedItem) return;

      // Find old parent (column or loop)
      const srcParent = this.formElements.find(
        (c) =>
          c.items?.some((i) => i.id === this.draggedItem.id) ||
          c.items?.some((i) => i.loopsitems?.some((li) => li.id === this.draggedItem.id))
      );

      if (srcParent) {
        // Remove from column items
        srcParent.items = srcParent.items.filter((i) => i.id !== this.draggedItem.id);

        // Remove from nested loop items
        srcParent.items.forEach((i) => {
          if (i.loopsitems) {
            i.loopsitems = i.loopsitems.filter((li) => li.id !== this.draggedItem.id);
          }
        });
      }

      // Add to new loop
      loopContainer.loopsitems.push({ ...this.draggedItem });

      // Update selection
      this.selectedIndex = this.formElements.findIndex((c) => c.id === loopContainer.id);
      this.selectedItemIndex = loopContainer.loopsitems.length - 1;

      // Clear drag state
      this.draggedItem = null;
      this.draggedFrom = null;
    },
    // loop in cart like add to cart page design
    onDropCart(e, columnIndex, loopContainer) {
      console.log(e, columnIndex, loopContainer);
      if (!this.draggedItem) return;

      // Find old parent (column or loop)
      const srcParent = this.formElements.find(
        (c) =>
          c.items?.some((i) => i.id === this.draggedItem.id) ||
          c.items?.some((i) => i.cartitems?.some((li) => li.id === this.draggedItem.id))
      );

      if (srcParent) {
        // Remove from column items
        srcParent.items = srcParent.items.filter((i) => i.id !== this.draggedItem.id);

        // Remove from nested loop items
        srcParent.items.forEach((i) => {
          if (i.cartitems) {
            i.cartitems = i.cartitems.filter((li) => li.id !== this.draggedItem.id);
          }
        });
      }

      // Add to new loop
      loopContainer.cartitems.push({ ...this.draggedItem });

      // Update selection
      this.selectedIndex = this.formElements.findIndex((c) => c.id === loopContainer.id);
      this.selectedItemIndex = loopContainer.cartitems.length - 1;

      // Clear drag state
      this.draggedItem = null;
      this.draggedFrom = null;
    },
    // add in columns
    onDropCols(e, columnIndex, loopContainer) {
      console.log(e, columnIndex, loopContainer, ";;;;;;;;;;;;;;;;;;;;;");
      if (!this.draggedItem) return;

      // Find old parent (column or loop)
      const srcParent = this.formElements.find(
        (c) =>
          c.items?.some((i) => i.id === this.draggedItem.id) ||
          c.items?.some((i) => i.colitems?.some((li) => li.id === this.draggedItem.id))
      );

      if (srcParent) {
        // Remove from column items
        srcParent.items = srcParent.items.filter((i) => i.id !== this.draggedItem.id);

        // Remove from nested loop items
        srcParent.items.forEach((i) => {
          if (i.colitems) {
            i.colitems = i.colitems.filter((li) => li.id !== this.draggedItem.id);
          }
        });
      }

      // Add to new loop
      loopContainer.colitems.push({ ...this.draggedItem });

      // Update selection
      this.selectedIndex = this.formElements.findIndex((c) => c.id === loopContainer.id);
      this.selectedItemIndex = loopContainer.colitems.length - 1;

      // Clear drag state
      this.draggedItem = null;
      this.draggedFrom = null;
    },
    // inner in the container box Delete and copy Element ,,,,,,,,,,,,,,,,,,,,,,,,,,>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>
    deleteElementInner(container, item) {
      console.log("Delete : ", container, item);
      const index = container.items.findIndex((el) => el.id === item.id);
      console.log(index);
      if (index !== -1) {
        container.items.splice(index, 1);
      }
    },
    moveUpLoop(container, item) {
      const index = container.items.findIndex((el) => el.id === item.id);
      if (index > 0) {
        const temp = container.items[index - 1];
        container.items[index - 1] = container.items[index];
        container.items[index] = temp;
      }
    },

    moveDownLoop(container, item) {
      const index = container.items.findIndex((el) => el.id === item.id);
      if (index !== -1 && index < container.items.length - 1) {
        const temp = container.items[index + 1];
        container.items[index + 1] = container.items[index];
        container.items[index] = temp;
      }
    },
    copyElementInner(container, item) {
      console.log("Copy : ", container, item);

      // Create a deep clone of the item
      const newItem = JSON.parse(JSON.stringify(item));

      // Give it a new unique ID (so Vue re-renders it as a new element)
      newItem.id = Date.now();

      // Push into the same container
      container.items.push(newItem);
    },
    // inner in the container box Delete and copy Element ,,,,,,,,,,,,,,,,,,,,,,,,,,>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>
    onToolDragStart(tool) {
      if (tool.type === "viewitemsloop") {
        this.draggedItem = {
          ...tool,
          id: Date.now(),

          backgroundColor: "#fffff3",
          width: "100%",
          height: "fit-content",
          padding: "10px",
          margin: "0px",
          radius: "1px",
          fontSize: "16px",

          align: "left",
          loopsitems: [],
        };
      } else if (tool.type === "column") {
        this.draggedItem = {
          ...tool,
          id: Date.now(),

          backgroundColor: "#fffff3",
          width: "100%",
          height: "fit-content",
          padding: "10px",
          margin: "0px",
          radius: "1px",
          fontSize: "16px",

          align: "left",
          colitems: [],
        };
      } else if (tool.type === "cartitemsloop") {
        this.draggedItem = {
          ...tool,
          id: Date.now(),

          backgroundColor: "#fffff3",
          width: "100%",
          height: "fit-content",
          padding: "10px",
          margin: "0px",
          radius: "1px",
          fontSize: "16px",

          align: "left",
          cartitems: [],
        };
      } else {
        this.draggedItem = {
          ...tool,
          id: Date.now(),

          backgroundColor: "#fffff3",
          width: "100%",
          height: "fit-content",
          padding: "10px",
          margin: "0px",
          radius: "1px",
          fontSize: "16px",

          align: "left",
        };
      }
    },
    selectLoopItem(containerIndex, itemIndex, loopItemIndex, loopItem) {
      this.selectedIndex = containerIndex; // parent container
      this.selectedItemIndex = itemIndex; // which viewitemsloop inside items[]
      this.selectedLoopItemIndex = loopItemIndex; // which element inside loopsitems[]
      this.selectedLoopIndex = null; // optional, can drop if unused
    },
    selectcartItem(containerIndex, itemIndex, loopItemIndex, loopItem) {
      this.selectedIndex = containerIndex; // parent container
      this.selectedItemIndex = itemIndex; // which viewitemsloop inside items[]
      this.selectedcartItemIndex = loopItemIndex; // which element inside loopsitems[]
      this.selectedcartIndex = null; // optional, can drop if unused
    },
    selectcolItem(containerIndex, itemIndex, loopItemIndex, loopItem) {
      this.selectedIndex = containerIndex; // parent container
      this.selectedItemIndex = itemIndex; // which viewitemsloop inside items[]
      this.selectedcolItemIndex = loopItemIndex; // which element inside loopsitems[]
      this.selectedcolIndex = null; // optional, can drop if unused
    },

    selectItem(container, item) {
      const containerIndex = this.formElements.findIndex((el) => el.id === container.id);
      const itemIndex = container.items.findIndex((i) => i.id === item.id);

      if (containerIndex !== -1 && itemIndex !== -1) {
        this.selectedIndex = containerIndex;
        this.selectedItemIndex = itemIndex;
      }
    },

    // image show in src or https
    getImageUrl(src) {
      if (!src) return "";
      if (src.startsWith("http") || src.startsWith("/")) {
        return src; // Absolute or external
      }
      return "/" + src; // Relative to public folder
    },
    openSettingtitle() {
      this.boxTitleSet = !this.boxTitleSet;
    },
    // product CRUD Opration like Save Update Delete and model box show hide box
    getAllSubmitedForms(event) {
      console.log(event.target.value);
      this.selectedBusinessIdrun = event.target.value;
      if (!this.selectedBusinessIdrun) {
        console.warn("No business selected");
        return;
      }

      axios
        .get(`/api/get-prodect/${this.selectedBusinessIdrun}`)
        .then((response) => {
          // console.log("Product data:", response.data);

          // this.pageSections = response.data;
          // console.log(this.pageSections[0].form_json);
          // Filter unique by name (assuming name is 'form_name' or similar)

          // Remove duplicates based on `title`
          const seen = new Set();
          const uniqueData = response.data.filter((item) => {
            if (!seen.has(item.title)) {
              seen.add(item.title);
              return true;
            }
            return false;
          });

          this.pageSections = uniqueData;
          console.log("Unique product list:", this.pageSections);
        })
        .catch((error) => {
          console.error("Error fetching products:", error);
        });
    },
    selectedBusinessIdByUser(selectedBusinessId) {
      // this.getAllLinks(selectedBusinessId);
      if (selectedBusinessId) {
        this.userSelectBusinss = selectedBusinessId;
        this.getAllLinks(selectedBusinessId);
      }
      console.log(selectedBusinessId);
    },
    showFormsData() {
      axios
        .get("/api/show-forms-data")
        .then((res) => {
          console.log("Form data:", res.data); // debugging
          this.formsSubmitedData = res.data.forms; // store in data
        })
        .catch((error) => {
          console.error("error:", error);
        });
    },
    deleteForm(id) {
      if (!confirm("Are you sure you want to delete this form?")) return;

      axios
        .delete(`/api/delete-form/${id}`)
        .then(() => {
          this.showFormsData();
          // this.forms = this.forms.filter((f) => f.id !== id);
        })
        .catch((error) => {
          console.error("Delete error:", error);
        });
    },
    // updateForm product update code
    updateForm(id) {
      axios
        .get(`/api/update-form-show/${id}`)
        .then((res) => {
          // API returns { forms: {...} }
          this.updateFormData = res.data.forms;
          console.log(this.updateFormData);

          // parse once into a separate object for looping
          if (this.updateFormData?.form_json) {
            this.formFieldsUpdate = JSON.parse(this.updateFormData.form_json);
          }
          this.updatemodelbox = true;
        })
        .catch((error) => {
          console.error("Update form error:", error);
        });
    },
    updateModelBoxHide() {
      this.updatemodelbox = false;
    },
    async updateFormDataFun(id) {
      try {
        await axios.put(`/api/update-form/${id}`, {
          formData: this.formFieldsUpdate,
        });
        alert("Form updated successfully ✅");
        this.showFormsData();
        this.updateModelBoxHide();
      } catch (error) {
        console.error("Update error:", error);
        alert("Something went wrong ❌");
      }
    },

    // product CRUD Opration like Save Update Delete and model box show hide box
    // payment show and delete
    showPayments() {
      axios
        .get("/api/payments")
        .then((res) => {
          console.log("Form data:", res.data); // debugging
          this.SubmitedPayments = res.data.forms; // store in data
        })
        .catch((error) => {
          console.error("error:", error);
        });
    },
    deletePayment(id) {
      if (!confirm("Are you sure you want to delete this form?")) return;
      axios
        .delete(`/api/payment-delete/${id}`)
        .then((res) => {
          console.log(res);
          this.showPayments();
        })
        .catch((error) => {
          console.error("error:", error);
        });
    },
    formatDate(dateString) {
      if (!dateString) return "-";
      const options = {
        year: "numeric",
        month: "short",
        day: "numeric",
        hour: "2-digit",
        minute: "2-digit",
      };
      return new Date(dateString).toLocaleDateString("en-US", options);
    },
    // payment show and delete

    moveUploop(arr, index) {
      if (index > 0) {
        const temp = arr[index];
        arr.splice(index, 1);
        arr.splice(index - 1, 0, temp);
      }
    },
    moveDownloop(arr, index) {
      if (index < arr.length - 1) {
        const temp = arr[index];
        arr.splice(index, 1);
        arr.splice(index + 1, 0, temp);
      }
    },
    deleteItemloop(arr, index) {
      arr.splice(index, 1);
    },

    // columns up down adn delete expration
    moveupcol(loopContainer, colIndex) {
      if (colIndex > 0) {
        const temp = loopContainer.colitems[colIndex];
        loopContainer.colitems.splice(colIndex, 1);
        loopContainer.colitems.splice(colIndex - 1, 0, temp);

        // 🔹 Update selection
        this.selectedcolIndex = this.formElements.findIndex(
          (c) => c.id === loopContainer.id
        );
        this.selectedcolItemIndex = colIndex - 1;
      }
    },

    movedowncol(loopContainer, colIndex) {
      if (colIndex < loopContainer.colitems.length - 1) {
        const temp = loopContainer.colitems[colIndex];
        loopContainer.colitems.splice(colIndex, 1);
        loopContainer.colitems.splice(colIndex + 1, 0, temp);

        // 🔹 Update selection
        this.selectedcolIndex = this.formElements.findIndex(
          (c) => c.id === loopContainer.id
        );
        this.selectedcolItemIndex = colIndex + 1;
      }
    },

    deletecol(loopContainer, colIndex) {
      loopContainer.colitems.splice(colIndex, 1);

      // 🔹 Reset or shift selection
      this.selectedcolIndex = this.formElements.findIndex(
        (c) => c.id === loopContainer.id
      );
      if (loopContainer.colitems.length > 0) {
        this.selectedcolItemIndex = Math.min(colIndex, loopContainer.colitems.length - 1);
      } else {
        this.selectedcolItemIndex = null;
      }
    },
    cartUpMove(items, index) {
      if (index > 0) {
        const temp = items[index];
        items.splice(index, 1);
        items.splice(index - 1, 0, temp);
      }
    },
    cartDownMove(items, index) {
      if (index < items.length - 1) {
        const temp = items[index];
        items.splice(index, 1);
        items.splice(index + 1, 0, temp);
      }
    },
    cartDeleteMove(items, index) {
      items.splice(index, 1);
    },
  },
};
</script>

<style>
h3 {
  font-size: 30px;
}
select option {
  color: black;
}
</style>
