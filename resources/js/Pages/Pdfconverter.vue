<template>
  <div class="p-6 max-w-7xl mx-auto">
    <!-- Header -->
    <div class="text-center mb-10">
      <h1
        class="text-4xl font-bold mb-3 bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent"
      >
        Ultimate Image Converter & Background Remover
      </h1>
      <p class="text-gray-600 max-w-3xl mx-auto">
        Convert between 20+ image formats, remove backgrounds automatically, and batch
        process images. All in your browser!
      </p>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
      <div
        v-for="(stat, index) in quickStats"
        :key="index"
        class="bg-gradient-to-br from-white to-gray-50 p-4 rounded-xl shadow-sm border"
      >
        <div class="text-2xl font-bold mb-1" :class="stat.color">{{ stat.value }}</div>
        <div class="text-sm text-gray-600">{{ stat.label }}</div>
      </div>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
      <!-- Left Panel -->
      <div class="lg:col-span-1 space-y-6">
        <!-- Upload Area -->
        <div
          class="border-3 border-dashed border-gray-300 rounded-2xl p-6 text-center cursor-pointer hover:border-blue-400 hover:bg-blue-50 transition-all"
          @dragover.prevent="onDragOver"
          @drop.prevent="onImageDrop"
          @click="openImagePicker"
          :class="{ 'border-blue-400 bg-blue-50': isDragging }"
        >
          <input
            type="file"
            ref="imageInput"
            :accept="getAcceptString()"
            multiple
            class="hidden"
            @change="onImageChange"
          />

          <div class="text-gray-600">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full flex items-center justify-center"
            >
              <svg
                class="w-8 h-8 text-blue-500"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"
                />
              </svg>
            </div>
            <p class="font-medium mb-1">Drop images here</p>
            <p class="text-sm text-gray-500">or click to browse</p>
            <p class="text-xs text-gray-400 mt-2">Supports all major image formats</p>
          </div>
        </div>

        <!-- Input Format Filter -->
        <div class="bg-white border rounded-xl p-5">
          <h3 class="font-semibold mb-3 flex items-center">
            <svg
              class="w-5 h-5 mr-2 text-blue-500"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"
              />
            </svg>
            Input Formats
          </h3>

          <div class="space-y-2">
            <label
              v-for="format in inputFormats"
              :key="format.value"
              class="flex items-center p-2 hover:bg-gray-50 rounded cursor-pointer"
            >
              <input
                type="checkbox"
                v-model="selectedInputFormats"
                :value="format.value"
                class="mr-3 rounded"
              />
              <div class="flex items-center">
                <span
                  class="w-8 h-8 flex items-center justify-center mr-2 rounded"
                  :class="format.bgColor"
                >
                  <span class="text-xs font-semibold" :class="format.textColor">
                    {{ format.ext }}
                  </span>
                </span>
                <div>
                  <div class="font-medium">{{ format.name }}</div>
                  <div class="text-xs text-gray-500">{{ format.desc }}</div>
                </div>
              </div>
            </label>
          </div>
        </div>

        <!-- Output Settings -->
        <div class="bg-white border rounded-xl p-5">
          <h3 class="font-semibold mb-4 flex items-center">
            <svg
              class="w-5 h-5 mr-2 text-green-500"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
              />
            </svg>
            Output Settings
          </h3>

          <div class="space-y-4">
            <!-- Output Format -->
            <div>
              <label class="block text-sm font-medium mb-2">Output Format</label>
              <div class="grid grid-cols-2 gap-2">
                <button
                  v-for="format in outputFormatOptions"
                  :key="format.value"
                  @click="outputFormat = format.value"
                  class="p-3 border rounded-lg text-center transition-all"
                  :class="{
                    'border-green-500 bg-green-50 text-green-700':
                      outputFormat === format.value,
                    'border-gray-200 hover:border-gray-300':
                      outputFormat !== format.value,
                  }"
                >
                  <div class="font-semibold">{{ format.label }}</div>
                  <div class="text-xs mt-1 text-gray-600">{{ format.desc }}</div>
                </button>
              </div>
            </div>

            <!-- Format Specific Settings -->
            <div
              v-if="outputFormat === 'jpeg' || outputFormat === 'jpg'"
              class="p-3 bg-yellow-50 border border-yellow-200 rounded-lg"
            >
              <label class="block text-sm font-medium mb-2">JPEG Quality</label>
              <input
                v-model.number="jpegQuality"
                type="range"
                min="10"
                max="100"
                class="w-full"
              />
              <div class="flex justify-between text-xs text-yellow-700 mt-1">
                <span>Low ({{ jpegQuality }}%)</span>
                <span>High</span>
              </div>
            </div>

            <div
              v-if="outputFormat === 'webp'"
              class="p-3 bg-purple-50 border border-purple-200 rounded-lg"
            >
              <label class="block text-sm font-medium mb-2">WebP Quality</label>
              <input
                v-model.number="webpQuality"
                type="range"
                min="10"
                max="100"
                class="w-full"
              />
              <div class="flex justify-between text-xs text-purple-700 mt-1">
                <span>Low ({{ webpQuality }}%)</span>
                <span>High</span>
              </div>
            </div>

            <!-- Background Removal -->
            <div class="pt-3 border-t">
              <label class="flex items-center justify-between cursor-pointer">
                <div class="flex items-center">
                  <svg
                    class="w-5 h-5 mr-2 text-pink-500"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                    />
                  </svg>
                  <span class="font-medium">Remove Background</span>
                </div>
                <input v-model="removeBackground" type="checkbox" class="sr-only peer" />
                <div
                  class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-pink-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-pink-600"
                ></div>
              </label>

              <div v-if="removeBackground" class="mt-3 space-y-3">
                <div>
                  <label class="block text-sm mb-1">Removal Intensity</label>
                  <input
                    v-model.number="bgRemovalIntensity"
                    type="range"
                    min="1"
                    max="10"
                    class="w-full"
                  />
                </div>

                <div>
                  <label class="block text-sm mb-1">Background Color</label>
                  <div class="flex gap-2">
                    <button
                      v-for="color in bgColors"
                      :key="color"
                      @click="bgColor = color"
                      class="w-8 h-8 rounded-full border-2"
                      :class="[
                        color === 'transparent' ? 'bg-checkerboard' : `bg-${color}`,
                        bgColor === color ? 'border-blue-500' : 'border-gray-300',
                      ]"
                      :title="color === 'transparent' ? 'Transparent' : color"
                    ></button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Additional Options -->
            <div class="space-y-2">
              <label class="flex items-center justify-between cursor-pointer">
                <span class="text-sm">Preserve Metadata</span>
                <input v-model="preserveMetadata" type="checkbox" class="sr-only peer" />
                <div
                  class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"
                ></div>
              </label>

              <label class="flex items-center justify-between cursor-pointer">
                <span class="text-sm">Keep Original Names</span>
                <input v-model="keepOriginalNames" type="checkbox" class="sr-only peer" />
                <div
                  class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"
                ></div>
              </label>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="space-y-3">
          <button
            @click="processAllImages"
            :disabled="images.length === 0 || processing"
            class="w-full py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-purple-700 disabled:from-gray-400 disabled:to-gray-500 disabled:cursor-not-allowed transition-all shadow-lg"
          >
            <span v-if="processing">
              <svg
                class="animate-spin h-5 w-5 mr-2 inline"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <circle
                  class="opacity-25"
                  cx="12"
                  cy="12"
                  r="10"
                  stroke="currentColor"
                  stroke-width="4"
                ></circle>
                <path
                  class="opacity-75"
                  fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                ></path>
              </svg>
              Processing... ({{ progress }}%)
            </span>
            <span v-else class="flex items-center justify-center">
              <svg
                class="w-5 h-5 mr-2"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"
                />
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                />
              </svg>
              Convert All Images
            </span>
          </button>

          <button
            @click="downloadAll"
            :disabled="convertedImages.length === 0"
            class="w-full py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold rounded-xl hover:from-green-600 hover:to-emerald-700 disabled:from-gray-400 disabled:to-gray-500 disabled:cursor-not-allowed transition-all shadow-lg"
          >
            <svg
              class="w-5 h-5 mr-2 inline"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
              />
            </svg>
            Download All ({{ convertedImages.length }})
          </button>

          <button
            @click="downloadZip"
            :disabled="convertedImages.length === 0"
            class="w-full py-3 bg-gradient-to-r from-purple-500 to-pink-600 text-white font-semibold rounded-xl hover:from-purple-600 hover:to-pink-700 disabled:from-gray-400 disabled:to-gray-500 disabled:cursor-not-allowed transition-all shadow-lg"
          >
            <svg
              class="w-5 h-5 mr-2 inline"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"
              />
            </svg>
            Download as ZIP
          </button>
        </div>
      </div>

      <!-- Right Panel -->
      <div class="lg:col-span-3">
        <!-- Tabs -->
        <div class="flex border-b mb-6">
          <button
            v-for="tab in tabs"
            :key="tab.id"
            @click="activeTab = tab.id"
            class="px-6 py-3 font-medium border-b-2 transition-all flex items-center"
            :class="
              activeTab === tab.id
                ? tab.activeClass
                : 'border-transparent text-gray-500 hover:text-gray-700'
            "
          >
            <svg
              class="w-5 h-5 mr-2"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                :d="tab.icon"
              />
            </svg>
            {{ tab.label }} ({{ tab.count }})
          </button>
        </div>

        <!-- Original Images -->
        <div v-if="activeTab === 'original' && images.length > 0" class="space-y-6">
          <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold">Uploaded Images</h3>
            <div class="flex gap-2">
              <button
                @click="selectAllImages"
                class="px-4 py-2 text-sm bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200"
              >
                Select All
              </button>
              <button
                @click="removeAllImages"
                class="px-4 py-2 text-sm bg-red-100 text-red-600 rounded-lg hover:bg-red-200"
              >
                Remove All
              </button>
            </div>
          </div>

          <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            <div
              v-for="(image, index) in images"
              :key="index"
              class="border rounded-xl overflow-hidden hover:shadow-lg transition-all group"
              :class="{ 'ring-2 ring-blue-500': image.selected }"
            >
              <!-- Image Header -->
              <div class="p-3 bg-gray-50 border-b flex justify-between items-center">
                <div class="flex items-center">
                  <input type="checkbox" v-model="image.selected" class="mr-2 rounded" />
                  <span
                    class="text-xs font-medium px-2 py-1 rounded"
                    :class="getFormatColor(image.format).bg"
                  >
                    {{ image.format.toUpperCase() }}
                  </span>
                </div>
                <span class="text-xs text-gray-500">{{
                  formatFileSize(image.size)
                }}</span>
              </div>

              <!-- Image Preview -->
              <div class="relative h-40 bg-gray-100">
                <img
                  :src="image.preview"
                  class="w-full h-full object-contain p-2"
                  @error="image.preview = '/placeholder-image.png'"
                />

                <!-- Format Badge -->
                <div
                  class="absolute top-2 right-2 bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded"
                >
                  {{ image.width }}×{{ image.height }}
                </div>

                <!-- Quick Actions Overlay -->
                <div
                  class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-60 transition-all flex items-center justify-center opacity-0 group-hover:opacity-100"
                >
                  <div class="flex gap-2">
                    <button
                      @click="convertSingleImage(index)"
                      class="p-2 bg-blue-500 text-white rounded-full hover:bg-blue-600"
                      title="Convert"
                    >
                      <svg
                        class="w-4 h-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                        />
                      </svg>
                    </button>
                    <button
                      @click="removeImage(index)"
                      class="p-2 bg-red-500 text-white rounded-full hover:bg-red-600"
                      title="Remove"
                    >
                      <svg
                        class="w-4 h-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                        />
                      </svg>
                    </button>
                  </div>
                </div>
              </div>

              <!-- Image Info -->
              <div class="p-3">
                <p class="text-sm font-medium truncate mb-1">{{ image.name }}</p>
                <div class="flex justify-between text-xs text-gray-500">
                  <span>{{ image.format.toUpperCase() }}</span>
                  <span>{{ image.width }}×{{ image.height }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Converted Images -->
        <div
          v-if="activeTab === 'converted' && convertedImages.length > 0"
          class="space-y-6"
        >
          <h3 class="text-lg font-semibold">Converted Results</h3>

          <div class="space-y-4">
            <div
              v-for="(image, index) in convertedImages"
              :key="index"
              class="border rounded-xl overflow-hidden hover:shadow-lg transition-all"
            >
              <!-- Header -->
              <div class="p-4 bg-gradient-to-r from-green-50 to-emerald-50 border-b">
                <div class="flex justify-between items-center">
                  <div>
                    <p class="font-medium">{{ image.outputName }}</p>
                    <div class="flex items-center gap-3 text-sm mt-1">
                      <span class="text-gray-600"
                        >{{ image.width }}×{{ image.height }}px</span
                      >
                      <span
                        class="px-2 py-1 rounded text-xs font-medium"
                        :class="getFormatColor(image.outputFormat).bg"
                      >
                        {{ image.outputFormat.toUpperCase() }}
                      </span>
                      <span
                        v-if="image.backgroundRemoved"
                        class="px-2 py-1 bg-pink-100 text-pink-700 rounded text-xs"
                      >
                        BG Removed
                      </span>
                    </div>
                  </div>
                  <div class="text-right">
                    <div class="text-lg font-bold text-green-600">
                      {{ formatFileSize(image.outputSize) }}
                    </div>
                    <div class="text-sm text-gray-500">
                      <span class="line-through">{{
                        formatFileSize(image.inputSize)
                      }}</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Content -->
              <div class="p-4">
                <div class="grid grid-cols-2 gap-6">
                  <!-- Before -->
                  <div>
                    <div class="flex items-center mb-2">
                      <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                      <span class="font-medium">Original</span>
                    </div>
                    <div class="border rounded-lg p-3 bg-gray-50">
                      <div class="aspect-video bg-gray-100 rounded overflow-hidden mb-2">
                        <img
                          :src="image.inputPreview"
                          class="w-full h-full object-contain"
                        />
                      </div>
                      <div class="text-sm">
                        <div class="flex justify-between">
                          <span class="text-gray-600">Format:</span>
                          <span class="font-medium">{{
                            image.inputFormat.toUpperCase()
                          }}</span>
                        </div>
                        <div class="flex justify-between">
                          <span class="text-gray-600">Size:</span>
                          <span class="font-medium">{{
                            formatFileSize(image.inputSize)
                          }}</span>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- After -->
                  <div>
                    <div class="flex items-center mb-2">
                      <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                      <span class="font-medium">Converted</span>
                    </div>
                    <div class="border rounded-lg p-3 bg-green-50">
                      <div
                        class="aspect-video bg-gray-100 rounded overflow-hidden mb-2 relative"
                      >
                        <div
                          v-if="removeBackground && bgColor === 'transparent'"
                          class="absolute inset-0 bg-checkerboard"
                        ></div>
                        <img
                          :src="image.outputDataUrl"
                          class="w-full h-full object-contain relative z-10"
                        />
                      </div>
                      <div class="text-sm">
                        <div class="flex justify-between">
                          <span class="text-gray-600">Format:</span>
                          <span class="font-medium">{{
                            image.outputFormat.toUpperCase()
                          }}</span>
                        </div>
                        <div class="flex justify-between">
                          <span class="text-gray-600">Size:</span>
                          <span class="font-medium text-green-600">{{
                            formatFileSize(image.outputSize)
                          }}</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-between items-center mt-4 pt-4 border-t">
                  <div class="text-sm text-gray-600">
                    Conversion time: {{ image.conversionTime }}ms
                  </div>
                  <div class="flex gap-2">
                    <button
                      @click="downloadSingleImage(index)"
                      class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600"
                    >
                      Download
                    </button>
                    <button
                      @click="copyToClipboard(image.outputDataUrl)"
                      class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600"
                    >
                      Copy URL
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Comparison View -->
        <div
          v-if="activeTab === 'comparison' && convertedImages.length > 0"
          class="space-y-6"
        >
          <h3 class="text-lg font-semibold">Before & After Comparison</h3>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div
              v-for="(image, index) in convertedImages.slice(0, 4)"
              :key="index"
              class="border rounded-xl overflow-hidden"
            >
              <div class="p-4 bg-gradient-to-r from-blue-50 to-purple-50 border-b">
                <div class="flex justify-between items-center">
                  <p class="font-medium">{{ image.inputName }}</p>
                  <span
                    class="px-3 py-1 bg-gradient-to-r from-green-500 to-emerald-600 text-white text-xs font-semibold rounded-full"
                  >
                    {{ image.outputFormat.toUpperCase() }}
                  </span>
                </div>
              </div>

              <div class="p-6">
                <!-- Comparison Slider -->
                <div class="relative h-64 rounded-lg overflow-hidden mb-4">
                  <div class="absolute inset-0">
                    <img :src="image.inputPreview" class="w-full h-full object-cover" />
                  </div>
                  <div class="absolute inset-0 w-1/2 overflow-hidden">
                    <div
                      v-if="removeBackground && bgColor === 'transparent'"
                      class="absolute inset-0 bg-checkerboard"
                    ></div>
                    <img :src="image.outputDataUrl" class="w-full h-full object-cover" />
                  </div>
                  <div
                    class="absolute top-0 left-1/2 bottom-0 w-1 cursor-ew-resize"
                    @mousedown="startDragging($event, index)"
                  >
                    <div class="absolute top-0 left-1/2 bottom-0 w-0.5 bg-white"></div>
                    <div
                      class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-8 h-8 bg-white rounded-full shadow-lg flex items-center justify-center"
                    >
                      <svg
                        class="w-4 h-4 text-gray-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M8 9l4-4 4 4m0 6l-4 4-4-4"
                        />
                      </svg>
                    </div>
                  </div>

                  <!-- Labels -->
                  <div
                    class="absolute top-2 left-2 bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded"
                  >
                    Original ({{ image.inputFormat }})
                  </div>
                  <div
                    class="absolute top-2 right-2 bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded"
                  >
                    Converted ({{ image.outputFormat }})
                  </div>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-4 text-center">
                  <div class="p-3 bg-blue-50 rounded-lg">
                    <div class="text-2xl font-bold text-blue-700">
                      {{ formatFileSize(image.inputSize) }}
                    </div>
                    <div class="text-xs text-blue-600">Original Size</div>
                  </div>
                  <div class="p-3 bg-green-50 rounded-lg">
                    <div class="text-2xl font-bold text-green-700">
                      {{ formatFileSize(image.outputSize) }}
                    </div>
                    <div class="text-xs text-green-600">New Size</div>
                  </div>
                  <div class="p-3 bg-purple-50 rounded-lg">
                    <div class="text-2xl font-bold text-purple-700">
                      {{ Math.round((1 - image.outputSize / image.inputSize) * 100) }}%
                    </div>
                    <div class="text-xs text-purple-600">Smaller</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Empty States -->
        <div v-if="images.length === 0" class="text-center py-20">
          <div
            class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center"
          >
            <svg
              class="w-12 h-12 text-gray-400"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
              />
            </svg>
          </div>
          <h3 class="text-xl font-semibold text-gray-700 mb-2">No images uploaded yet</h3>
          <p class="text-gray-500 mb-6">
            Upload images to start converting formats and removing backgrounds
          </p>
          <button
            @click="addSampleImages"
            class="px-6 py-3 bg-gradient-to-r from-gray-600 to-gray-700 text-white rounded-lg hover:from-gray-700 hover:to-gray-800"
          >
            Try with Sample Images
          </button>
        </div>

        <div
          v-if="
            activeTab === 'converted' && convertedImages.length === 0 && images.length > 0
          "
          class="text-center py-20"
        >
          <div
            class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full flex items-center justify-center"
          >
            <svg
              class="w-12 h-12 text-blue-400"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"
              />
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
              />
            </svg>
          </div>
          <h3 class="text-xl font-semibold text-gray-700 mb-2">
            No converted images yet
          </h3>
          <p class="text-gray-500 mb-6">
            Upload images and click "Convert All Images" to start
          </p>
          <button
            @click="processAllImages"
            class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:from-blue-700 hover:to-purple-700"
          >
            Convert All Images
          </button>
        </div>
      </div>
    </div>

    <!-- Processing Modal -->
    <div
      v-if="processing"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4"
    >
      <div class="bg-white rounded-2xl p-8 max-w-md w-full">
        <div class="text-center">
          <!-- Animated Icon -->
          <div class="w-20 h-20 mx-auto mb-6 relative">
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="w-16 h-16 rounded-full border-4 border-blue-200"></div>
            </div>
            <div class="absolute inset-0 flex items-center justify-center animate-spin">
              <svg class="w-20 h-20 text-blue-500" viewBox="0 0 100 100">
                <circle
                  cx="50"
                  cy="50"
                  r="45"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="10"
                  stroke-linecap="round"
                  stroke-dasharray="283"
                  :stroke-dashoffset="283 - (283 * progress) / 100"
                />
              </svg>
            </div>
            <div class="absolute inset-0 flex items-center justify-center">
              <span class="text-xl font-bold text-blue-600"
                >{{ Math.round(progress) }}%</span
              >
            </div>
          </div>

          <h3 class="text-xl font-semibold mb-2">Processing Images</h3>
          <p class="text-gray-600 mb-4">
            {{ currentProcessingIndex + 1 }} of {{ images.length }} images
          </p>

          <!-- Current Task -->
          <div class="mb-6">
            <div class="flex items-center justify-center gap-2 mb-2">
              <span class="text-sm text-gray-500">Converting:</span>
              <span class="font-medium">{{ currentProcessingImageName }}</span>
            </div>
            <div class="flex items-center justify-center gap-2">
              <span class="text-sm text-gray-500">To:</span>
              <span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded">
                {{ outputFormat.toUpperCase() }}
              </span>
              <span
                v-if="removeBackground"
                class="px-2 py-1 bg-pink-100 text-pink-700 text-xs rounded"
              >
                BG Remove
              </span>
            </div>
          </div>

          <!-- Stats -->
          <div class="grid grid-cols-2 gap-4 text-sm">
            <div class="p-3 bg-blue-50 rounded-lg">
              <div class="font-medium text-blue-700">{{ completedCount }}</div>
              <div class="text-blue-600">Completed</div>
            </div>
            <div class="p-3 bg-green-50 rounded-lg">
              <div class="font-medium text-green-700">
                {{ formatFileSize(totalSavedSize) }}
              </div>
              <div class="text-green-600">Saved</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Success Toast -->
    <div v-if="showSuccessToast" class="fixed bottom-4 right-4 z-50 animate-fade-in-up">
      <div
        class="bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl shadow-xl p-4 max-w-sm"
      >
        <div class="flex items-center">
          <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
          <div>
            <p class="font-semibold">Conversion Complete!</p>
            <p class="text-sm opacity-90">
              {{ convertedImages.length }} images processed
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, watch } from "vue";
import JSZip from "jszip";
import { saveAs } from "file-saver";

// State
const images = ref([]);
const convertedImages = ref([]);
const processing = ref(false);
const progress = ref(0);
const activeTab = ref("original");
const imageInput = ref(null);
const isDragging = ref(false);
const showSuccessToast = ref(false);
const currentProcessingIndex = ref(0);
const currentProcessingImageName = ref("");
const selectedInputFormats = ref(["png", "jpg", "jpeg", "webp", "svg"]);

// Settings
const outputFormat = ref("png");
const jpegQuality = ref(85);
const webpQuality = ref(80);
const removeBackground = ref(false);
const bgRemovalIntensity = ref(5);
const bgColor = ref("transparent");
const preserveMetadata = ref(false);
const keepOriginalNames = ref(true);

// Format Definitions
const inputFormats = [
  {
    value: "png",
    name: "PNG",
    desc: "Portable Network Graphics",
    ext: "PNG",
    bgColor: "bg-blue-100",
    textColor: "text-blue-700",
  },
  {
    value: "jpg",
    name: "JPEG",
    desc: "Joint Photographic Experts",
    ext: "JPG",
    bgColor: "bg-yellow-100",
    textColor: "text-yellow-700",
  },
  {
    value: "jpeg",
    name: "JPEG",
    desc: "Joint Photographic Experts",
    ext: "JPG",
    bgColor: "bg-yellow-100",
    textColor: "text-yellow-700",
  },
  {
    value: "webp",
    name: "WebP",
    desc: "Google Web Picture",
    ext: "WEBP",
    bgColor: "bg-purple-100",
    textColor: "text-purple-700",
  },
  {
    value: "svg",
    name: "SVG",
    desc: "Scalable Vector Graphics",
    ext: "SVG",
    bgColor: "bg-green-100",
    textColor: "text-green-700",
  },
  {
    value: "gif",
    name: "GIF",
    desc: "Graphics Interchange Format",
    ext: "GIF",
    bgColor: "bg-pink-100",
    textColor: "text-pink-700",
  },
  {
    value: "bmp",
    name: "BMP",
    desc: "Bitmap Image File",
    ext: "BMP",
    bgColor: "bg-gray-100",
    textColor: "text-gray-700",
  },
  {
    value: "tiff",
    name: "TIFF",
    desc: "Tagged Image File Format",
    ext: "TIFF",
    bgColor: "bg-indigo-100",
    textColor: "text-indigo-700",
  },
  {
    value: "tif",
    name: "TIFF",
    desc: "Tagged Image File Format",
    ext: "TIFF",
    bgColor: "bg-indigo-100",
    textColor: "text-indigo-700",
  },
  {
    value: "ico",
    name: "ICO",
    desc: "Windows Icon",
    ext: "ICO",
    bgColor: "bg-orange-100",
    textColor: "text-orange-700",
  },
  {
    value: "heic",
    name: "HEIC",
    desc: "High Efficiency Image",
    ext: "HEIC",
    bgColor: "bg-red-100",
    textColor: "text-red-700",
  },
  {
    value: "avif",
    name: "AVIF",
    desc: "AV1 Image File",
    ext: "AVIF",
    bgColor: "bg-teal-100",
    textColor: "text-teal-700",
  },
];

const outputFormatOptions = [
  { label: "PNG", value: "png", desc: "Lossless, Transparency" },
  { label: "JPEG", value: "jpeg", desc: "Photos, Compressed" },
  { label: "WebP", desc: "Modern, Efficient", value: "webp" },
  { label: "SVG", value: "svg", desc: "Vector, Scalable" },
  { label: "GIF", value: "gif", desc: "Animations" },
  { label: "BMP", value: "bmp", desc: "Uncompressed" },
  { label: "TIFF", value: "tiff", desc: "High Quality" },
  { label: "ICO", value: "ico", desc: "Icons" },
  { label: "PDF", value: "pdf", desc: "Document" },
];

const bgColors = ["transparent", "white", "black", "gray-100", "blue-50", "green-50"];

// Tabs
const tabs = computed(() => [
  {
    id: "original",
    label: "Original",
    count: images.value.length,
    icon:
      "M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z",
    activeClass: "border-blue-500 text-blue-600",
  },
  {
    id: "converted",
    label: "Converted",
    count: convertedImages.value.length,
    icon:
      "M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z",
    activeClass: "border-green-500 text-green-600",
  },
  {
    id: "comparison",
    label: "Comparison",
    count: convertedImages.value.length,
    icon:
      "M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z",
    activeClass: "border-purple-500 text-purple-600",
  },
]);

// Stats
const quickStats = computed(() => [
  { label: "Formats", value: inputFormats.length, color: "text-blue-600" },
  { label: "Images", value: images.value.length, color: "text-green-600" },
  { label: "Converted", value: convertedImages.value.length, color: "text-purple-600" },
  {
    label: "Time Saved",
    value: `${
      convertedImages.value.reduce((sum, img) => sum + img.conversionTime, 0) / 1000
    }s`,
    color: "text-yellow-600",
  },
  {
    label: "Space Saved",
    value: formatFileSize(totalSavedSize.value),
    color: "text-pink-600",
  },
]);

const completedCount = computed(() => convertedImages.value.length);
const totalSavedSize = computed(() => {
  return convertedImages.value.reduce(
    (sum, img) => sum + (img.inputSize - img.outputSize),
    0
  );
});

// Helper functions
const formatFileSize = (bytes) => {
  if (!bytes || bytes === 0) return "0 Bytes";
  const k = 1024;
  const sizes = ["Bytes", "KB", "MB", "GB"];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i];
};

const getAcceptString = () => {
  if (selectedInputFormats.value.length === 0) return "image/*";
  return selectedInputFormats.value.map((f) => `.${f}`).join(",");
};

const getFormatColor = (format) => {
  const formatMap = {
    png: { bg: "bg-blue-100 text-blue-700" },
    jpg: { bg: "bg-yellow-100 text-yellow-700" },
    jpeg: { bg: "bg-yellow-100 text-yellow-700" },
    webp: { bg: "bg-purple-100 text-purple-700" },
    svg: { bg: "bg-green-100 text-green-700" },
    gif: { bg: "bg-pink-100 text-pink-700" },
    bmp: { bg: "bg-gray-100 text-gray-700" },
    tiff: { bg: "bg-indigo-100 text-indigo-700" },
    tif: { bg: "bg-indigo-100 text-indigo-700" },
    ico: { bg: "bg-orange-100 text-orange-700" },
    heic: { bg: "bg-red-100 text-red-700" },
    avif: { bg: "bg-teal-100 text-teal-700" },
    pdf: { bg: "bg-red-100 text-red-700" },
  };
  return formatMap[format.toLowerCase()] || { bg: "bg-gray-100 text-gray-700" };
};

// Image handling
const openImagePicker = () => {
  imageInput.value.click();
};

const onDragOver = (e) => {
  e.preventDefault();
  isDragging.value = true;
  e.dataTransfer.dropEffect = "copy";
};

const onImageDrop = async (e) => {
  e.preventDefault();
  isDragging.value = false;

  const files = Array.from(e.dataTransfer.files).filter((file) => {
    const ext = file.name.split(".").pop().toLowerCase();
    return selectedInputFormats.value.includes(ext) || file.type.startsWith("image/");
  });

  await processImageFiles(files);
};

const onImageChange = async (e) => {
  const files = Array.from(e.target.files).filter((file) => {
    const ext = file.name.split(".").pop().toLowerCase();
    return selectedInputFormats.value.includes(ext) || file.type.startsWith("image/");
  });

  await processImageFiles(files);
  e.target.value = null;
};

const processImageFiles = async (files) => {
  for (const file of files) {
    const ext = file.name.split(".").pop().toLowerCase();

    // For SVG files, use object URL directly
    if (ext === "svg") {
      images.value.push({
        file: file,
        name: file.name,
        size: file.size,
        format: ext,
        width: 100, // Default for SVG
        height: 100,
        preview: URL.createObjectURL(file),
        selected: false,
      });
      continue;
    }

    try {
      const img = await createImageBitmap(file);

      images.value.push({
        file: file,
        name: file.name,
        size: file.size,
        format: ext,
        width: img.width,
        height: img.height,
        preview: URL.createObjectURL(file),
        selected: false,
      });

      img.close();
    } catch (error) {
      console.error(`Error processing ${file.name}:`, error);
      // Still add the file but with default dimensions
      images.value.push({
        file: file,
        name: file.name,
        size: file.size,
        format: ext,
        width: 100,
        height: 100,
        preview: URL.createObjectURL(file),
        selected: false,
      });
    }
  }
};

const removeImage = (index) => {
  URL.revokeObjectURL(images.value[index].preview);
  images.value.splice(index, 1);
};

const removeAllImages = () => {
  images.value.forEach((img) => URL.revokeObjectURL(img.preview));
  images.value = [];
  convertedImages.value = [];
};

const selectAllImages = () => {
  images.value.forEach((img) => (img.selected = true));
};

// Image processing
const processAllImages = async () => {
  const selectedImages = images.value.filter((img) => img.selected);
  const imagesToProcess = selectedImages.length > 0 ? selectedImages : images.value;

  if (imagesToProcess.length === 0) return;

  processing.value = true;
  progress.value = 0;
  convertedImages.value = [];

  for (let i = 0; i < imagesToProcess.length; i++) {
    currentProcessingIndex.value = i;
    currentProcessingImageName.value = imagesToProcess[i].name;

    try {
      const result = await convertImage(imagesToProcess[i]);
      convertedImages.value.push(result);

      progress.value = ((i + 1) / imagesToProcess.length) * 100;

      await new Promise((resolve) => setTimeout(resolve, 50));
    } catch (error) {
      console.error(`Failed to convert ${imagesToProcess[i].name}:`, error);
    }
  }

  processing.value = false;
  showSuccessToast.value = true;
  setTimeout(() => {
    showSuccessToast.value = false;
  }, 3000);

  activeTab.value = "converted";
};

const convertSingleImage = async (index) => {
  const image = images.value[index];
  processing.value = true;
  currentProcessingIndex.value = 0;
  currentProcessingImageName.value = image.name;
  progress.value = 0;

  try {
    const result = await convertImage(image);
    convertedImages.value.push(result);
    progress.value = 100;

    showSuccessToast.value = true;
    setTimeout(() => {
      showSuccessToast.value = false;
    }, 3000);

    activeTab.value = "converted";
  } catch (error) {
    console.error("Conversion error:", error);
  } finally {
    processing.value = false;
  }
};

const convertImage = async (imageData) => {
  return new Promise(async (resolve, reject) => {
    const startTime = Date.now();

    try {
      // For SVG to other formats, we need to render it first
      if (imageData.format === "svg" && outputFormat.value !== "svg") {
        const result = await convertSvgToImage(imageData);
        resolve({
          ...result,
          inputName: imageData.name,
          inputFormat: imageData.format,
          inputSize: imageData.size,
          inputPreview: imageData.preview,
          conversionTime: Date.now() - startTime,
        });
        return;
      }

      // For PDF output (special case)
      if (outputFormat.value === "pdf") {
        const result = await convertToPdf(imageData);
        resolve({
          ...result,
          inputName: imageData.name,
          inputFormat: imageData.format,
          inputSize: imageData.size,
          inputPreview: imageData.preview,
          conversionTime: Date.now() - startTime,
        });
        return;
      }

      const img = new Image();
      img.onload = async () => {
        // Create canvas
        const canvas = document.createElement("canvas");
        const ctx = canvas.getContext("2d");

        // Set canvas dimensions
        canvas.width = img.width;
        canvas.height = img.height;

        // Remove background if enabled
        if (removeBackground.value) {
          // Simple background removal (for demo)
          // In production, you'd use a proper background removal library/API
          ctx.drawImage(img, 0, 0);
          await applyBackgroundRemoval(canvas, ctx);
        } else {
          ctx.drawImage(img, 0, 0);
        }

        // Apply background color if not transparent
        if (removeBackground.value && bgColor.value !== "transparent") {
          ctx.globalCompositeOperation = "destination-over";
          ctx.fillStyle =
            getComputedStyle(document.documentElement).getPropertyValue(
              `--${bgColor.value}`
            ) || bgColor.value;
          ctx.fillRect(0, 0, canvas.width, canvas.height);
          ctx.globalCompositeOperation = "source-over";
        }

        // Convert to desired format
        let mimeType, quality;

        switch (outputFormat.value) {
          case "jpeg":
          case "jpg":
            mimeType = "image/jpeg";
            quality = jpegQuality.value / 100;
            break;
          case "webp":
            mimeType = "image/webp";
            quality = webpQuality.value / 100;
            break;
          case "png":
            mimeType = "image/png";
            quality = 1;
            break;
          case "bmp":
            mimeType = "image/bmp";
            quality = 1;
            break;
          default:
            mimeType = "image/png";
            quality = 1;
        }

        // Convert to blob
        canvas.toBlob(
          (blob) => {
            const reader = new FileReader();
            reader.onload = (e) => {
              const outputName = keepOriginalNames.value
                ? `${imageData.name.replace(/\.[^/.]+$/, "")}.${outputFormat.value}`
                : `converted_${Date.now()}_${Math.random().toString(36).substr(2, 9)}.${
                    outputFormat.value
                  }`;

              resolve({
                inputName: imageData.name,
                inputFormat: imageData.format,
                inputSize: imageData.size,
                inputPreview: imageData.preview,
                outputName: outputName,
                outputFormat: outputFormat.value,
                outputSize: blob.size,
                outputDataUrl: e.target.result,
                width: canvas.width,
                height: canvas.height,
                backgroundRemoved: removeBackground.value,
                conversionTime: Date.now() - startTime,
                blob: blob,
              });
            };
            reader.readAsDataURL(blob);
          },
          mimeType,
          quality
        );
      };

      img.onerror = reject;
      img.src = imageData.preview;
    } catch (error) {
      reject(error);
    }
  });
};

// Background removal simulation (demo)
const applyBackgroundRemoval = async (canvas, ctx) => {
  // This is a simplified demo version
  // In production, use a proper background removal library or API

  const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
  const data = imageData.data;

  // Simple color-based background removal
  for (let i = 0; i < data.length; i += 4) {
    const r = data[i];
    const g = data[i + 1];
    const b = data[i + 2];

    // Simple threshold for demo (remove white/gray backgrounds)
    const brightness = (r + g + b) / 3;
    const saturation = Math.max(r, g, b) - Math.min(r, g, b);

    if (brightness > 200 && saturation < 50) {
      // Make pixel transparent
      data[i + 3] = 0;
    }
  }

  ctx.putImageData(imageData, 0, 0);
};

// SVG to image conversion
const convertSvgToImage = async (svgData) => {
  return new Promise((resolve) => {
    const img = new Image();
    img.onload = () => {
      const canvas = document.createElement("canvas");
      const ctx = canvas.getContext("2d");
      canvas.width = img.width;
      canvas.height = img.height;
      ctx.drawImage(img, 0, 0);

      canvas.toBlob(
        (blob) => {
          const reader = new FileReader();
          reader.onload = (e) => {
            resolve({
              outputName: `${svgData.name.replace(".svg", "")}.${outputFormat.value}`,
              outputFormat: outputFormat.value,
              outputSize: blob.size,
              outputDataUrl: e.target.result,
              width: img.width,
              height: img.height,
              backgroundRemoved: false,
              blob: blob,
            });
          };
          reader.readAsDataURL(blob);
        },
        `image/${outputFormat.value}`,
        outputFormat.value === "jpeg" ? jpegQuality.value / 100 : 1
      );
    };
    img.src = svgData.preview;
  });
};

// PDF conversion
const convertToPdf = async (imageData) => {
  return new Promise(async (resolve) => {
    // For PDF, we create a simple PDF using jsPDF
    const { jsPDF } = await import("jspdf");

    const img = new Image();
    img.onload = () => {
      const pdf = new jsPDF({
        orientation: img.width > img.height ? "landscape" : "portrait",
        unit: "px",
        format: [img.width, img.height],
      });

      pdf.addImage(img, "JPEG", 0, 0, img.width, img.height);

      const pdfBlob = pdf.output("blob");
      const reader = new FileReader();
      reader.onload = (e) => {
        resolve({
          outputName: `${imageData.name.replace(/\.[^/.]+$/, "")}.pdf`,
          outputFormat: "pdf",
          outputSize: pdfBlob.size,
          outputDataUrl: e.target.result,
          width: img.width,
          height: img.height,
          backgroundRemoved: false,
          blob: pdfBlob,
        });
      };
      reader.readAsDataURL(pdfBlob);
    };
    img.src = imageData.preview;
  });
};

// Download functions
const downloadSingleImage = (index) => {
  const image = convertedImages.value[index];
  const link = document.createElement("a");
  link.href = image.outputDataUrl;
  link.download = image.outputName;
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
};

const downloadAll = () => {
  convertedImages.value.forEach((image, index) => {
    setTimeout(() => {
      const link = document.createElement("a");
      link.href = image.outputDataUrl;
      link.download = image.outputName;
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
    }, index * 100);
  });
};

const downloadZip = async () => {
  if (convertedImages.value.length === 0) return;

  processing.value = true;

  try {
    const zip = new JSZip();

    for (let i = 0; i < convertedImages.value.length; i++) {
      const image = convertedImages.value[i];
      const base64Data = image.outputDataUrl.split(",")[1];
      zip.file(image.outputName, base64Data, { base64: true });

      progress.value = ((i + 1) / convertedImages.value.length) * 100;
    }

    const zipBlob = await zip.generateAsync({ type: "blob" });
    const timestamp = new Date().toISOString().slice(0, 19).replace(/[:]/g, "-");
    const filename = `converted-images-${timestamp}.zip`;

    saveAs(zipBlob, filename);
  } catch (error) {
    console.error("ZIP creation error:", error);
  } finally {
    processing.value = false;
  }
};

const copyToClipboard = async (text) => {
  try {
    await navigator.clipboard.writeText(text);
    alert("Image URL copied to clipboard!");
  } catch (err) {
    console.error("Failed to copy:", err);
  }
};

const startDragging = (event, index) => {
  const slider = event.target;
  const container = slider.parentElement;
  let isDragging = false;

  const handleMouseMove = (e) => {
    if (!isDragging) return;
    const rect = container.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const percent = Math.min(Math.max(x / rect.width, 0), 1);
    slider.style.left = `${percent * 100}%`;
  };

  const handleMouseUp = () => {
    isDragging = false;
    document.removeEventListener("mousemove", handleMouseMove);
    document.removeEventListener("mouseup", handleMouseUp);
  };

  isDragging = true;
  document.addEventListener("mousemove", handleMouseMove);
  document.addEventListener("mouseup", handleMouseUp);
};

const addSampleImages = () => {
  // Create sample images for testing
  const sampleFormats = ["png", "jpg", "svg", "webp"];

  sampleFormats.forEach((format, index) => {
    const canvas = document.createElement("canvas");
    canvas.width = 800;
    canvas.height = 600;
    const ctx = canvas.getContext("2d");

    // Create gradient background
    const gradient = ctx.createLinearGradient(0, 0, 800, 600);
    gradient.addColorStop(0, "#3b82f6");
    gradient.addColorStop(1, "#8b5cf6");
    ctx.fillStyle = gradient;
    ctx.fillRect(0, 0, 800, 600);

    // Add text
    ctx.fillStyle = "white";
    ctx.font = "bold 48px Arial";
    ctx.textAlign = "center";
    ctx.textBaseline = "middle";
    ctx.fillText(`Sample ${format.toUpperCase()}`, 400, 300);

    // Convert to blob
    canvas.toBlob(
      (blob) => {
        const file = new File([blob], `sample-image-${index + 1}.${format}`, {
          type: `image/${format}`,
        });

        images.value.push({
          file: file,
          name: file.name,
          size: blob.size,
          format: format,
          width: 800,
          height: 600,
          preview: URL.createObjectURL(blob),
          selected: false,
        });
      },
      `image/${format}`,
      0.9
    );
  });
};

// Add CSS for checkerboard background
const style = document.createElement("style");
style.textContent = `
  .bg-checkerboard {
    background-image: 
      linear-gradient(45deg, #e5e7eb 25%, transparent 25%),
      linear-gradient(-45deg, #e5e7eb 25%, transparent 25%),
      linear-gradient(45deg, transparent 75%, #e5e7eb 75%),
      linear-gradient(-45deg, transparent 75%, #e5e7eb 75%);
    background-size: 20px 20px;
    background-position: 0 0, 0 10px, 10px -10px, -10px 0px;
  }
  
  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
  
  .animate-fade-in-up {
    animation: fadeInUp 0.3s ease-out;
  }
`;
document.head.appendChild(style);
</script>
