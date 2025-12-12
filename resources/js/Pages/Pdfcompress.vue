<template>
  <div class="p-6 max-w-7xl mx-auto">
    <!-- Header -->
    <div class="text-center mb-10">
      <h1 class="text-4xl font-bold mb-3 text-gray-800">Image Compressor</h1>
      <p class="text-gray-600 max-w-2xl mx-auto">
        Compress PNG, JPEG, and WebP images while preserving quality. Drag & drop images,
        adjust compression settings, and download optimized files.
      </p>
      <div class="flex justify-center items-center mt-4 gap-2">
        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm">PNG</span>
        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm"
          >JPEG</span
        >
        <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm"
          >WebP</span
        >
        <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-sm"
          >SVG</span
        >
      </div>
    </div>

    <!-- Stats Banner -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
      <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-5 rounded-xl shadow-sm">
        <div class="text-2xl font-bold text-blue-700">
          {{ formatFileSize(totalOriginalSize) }}
        </div>
        <div class="text-sm text-blue-600 mt-1">Original Size</div>
      </div>
      <div class="bg-gradient-to-r from-green-50 to-green-100 p-5 rounded-xl shadow-sm">
        <div class="text-2xl font-bold text-green-700">
          {{ formatFileSize(totalCompressedSize) }}
        </div>
        <div class="text-sm text-green-600 mt-1">Compressed Size</div>
      </div>
      <div class="bg-gradient-to-r from-purple-50 to-purple-100 p-5 rounded-xl shadow-sm">
        <div class="text-2xl font-bold text-purple-700">
          {{ compressionStats.saved }}% Saved
        </div>
        <div class="text-sm text-purple-600 mt-1">Space Saved</div>
      </div>
      <div class="bg-gradient-to-r from-orange-50 to-orange-100 p-5 rounded-xl shadow-sm">
        <div class="text-2xl font-bold text-orange-700">
          {{ compressionStats.images }}
        </div>
        <div class="text-sm text-orange-600 mt-1">Images</div>
      </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <!-- Left Column - Upload & Settings -->
      <div class="lg:col-span-1 space-y-8">
        <!-- Upload Area -->
        <div
          class="border-3 border-dashed border-gray-300 rounded-2xl p-8 text-center cursor-pointer hover:border-blue-400 hover:bg-blue-50 transition-all duration-300"
          @dragover.prevent="onDragOver"
          @drop.prevent="onImageDrop"
          @click="openImagePicker"
          :class="{ 'border-blue-400 bg-blue-50': isDragging }"
        >
          <input
            type="file"
            ref="imageInput"
            accept="image/*"
            multiple
            class="hidden"
            @change="onImageChange"
          />

          <div class="text-gray-600">
            <div
              class="w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full flex items-center justify-center"
            >
              <svg
                class="w-10 h-10 text-blue-500"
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
            <p class="text-xl font-medium mb-2">Drop images here</p>
            <p class="text-sm mb-4">or click to browse</p>
            <p class="text-xs text-gray-500">
              Supports PNG, JPG, JPEG, WebP up to 20MB each
            </p>

            <div class="mt-6 flex justify-center gap-2">
              <button
                @click="addSampleImages"
                class="px-4 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-50"
              >
                Try Sample Images
              </button>
            </div>
          </div>
        </div>

        <!-- Compression Settings -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
          <h3 class="text-lg font-semibold mb-6 flex items-center">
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
                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"
              />
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
              />
            </svg>
            Compression Settings
          </h3>

          <div class="space-y-6">
            <!-- Compression Level -->
            <div>
              <div class="flex justify-between mb-2">
                <label class="font-medium">Compression Level</label>
                <span class="text-blue-600 font-semibold">{{
                  compressionLevelLabel
                }}</span>
              </div>
              <input
                v-model.number="compressionLevel"
                type="range"
                min="1"
                max="10"
                step="1"
                class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer"
                :class="{
                  'accent-red-500': compressionLevel <= 3,
                  'accent-yellow-500': compressionLevel > 3 && compressionLevel <= 7,
                  'accent-green-500': compressionLevel > 7,
                }"
              />
              <div class="flex justify-between text-xs text-gray-500 mt-1">
                <span>Lossless</span>
                <span>Balanced</span>
                <span>Maximum</span>
              </div>
            </div>

            <!-- Image Format -->
            <div>
              <label class="block font-medium mb-2">Output Format</label>
              <div class="grid grid-cols-3 gap-2">
                <button
                  v-for="format in formatOptions"
                  :key="format.value"
                  @click="outputFormat = format.value"
                  class="p-3 border rounded-lg text-center transition-all"
                  :class="{
                    'border-blue-500 bg-blue-50 text-blue-700':
                      outputFormat === format.value,
                    'border-gray-200 hover:border-gray-300':
                      outputFormat !== format.value,
                  }"
                >
                  <div class="text-lg font-semibold">{{ format.label }}</div>
                  <div class="text-xs mt-1">{{ format.desc }}</div>
                </button>
              </div>
            </div>

            <!-- JPEG Settings -->
            <div
              v-if="outputFormat === 'jpeg'"
              class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg"
            >
              <label class="block font-medium mb-2">JPEG Quality</label>
              <input
                v-model.number="jpegQuality"
                type="range"
                min="10"
                max="100"
                class="w-full h-2 bg-yellow-200 rounded-lg appearance-none cursor-pointer accent-yellow-500"
              />
              <div class="flex justify-between text-sm text-yellow-700 mt-2">
                <span>Smaller File</span>
                <span class="font-semibold">{{ jpegQuality }}% Quality</span>
                <span>Better Quality</span>
              </div>
            </div>

            <!-- WebP Settings -->
            <div
              v-if="outputFormat === 'webp'"
              class="p-4 bg-purple-50 border border-purple-200 rounded-lg"
            >
              <label class="block font-medium mb-2">WebP Quality</label>
              <input
                v-model.number="webpQuality"
                type="range"
                min="10"
                max="100"
                class="w-full h-2 bg-purple-200 rounded-lg appearance-none cursor-pointer accent-purple-500"
              />
              <div class="flex justify-between text-sm text-purple-700 mt-2">
                <span>Smaller File</span>
                <span class="font-semibold">{{ webpQuality }}% Quality</span>
                <span>Better Quality</span>
              </div>
            </div>

            <!-- Advanced Options -->
            <div class="pt-4 border-t">
              <h4 class="font-medium mb-3">Advanced Options</h4>
              <div class="space-y-3">
                <label class="flex items-center justify-between cursor-pointer">
                  <span>Resize Large Images</span>
                  <input
                    v-model="resizeLargeImages"
                    type="checkbox"
                    class="sr-only peer"
                  />
                  <div
                    class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"
                  ></div>
                </label>

                <div v-if="resizeLargeImages" class="ml-6">
                  <label class="block text-sm mb-1">Max Width (px)</label>
                  <input
                    v-model.number="maxWidth"
                    type="number"
                    min="100"
                    max="5000"
                    class="w-full p-2 border rounded"
                  />
                </div>

                <label class="flex items-center justify-between cursor-pointer">
                  <span>Remove Metadata</span>
                  <input v-model="removeMetadata" type="checkbox" class="sr-only peer" />
                  <div
                    class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"
                  ></div>
                </label>

                <label class="flex items-center justify-between cursor-pointer">
                  <span>Preserve File Names</span>
                  <input
                    v-model="preserveFileNames"
                    type="checkbox"
                    class="sr-only peer"
                  />
                  <div
                    class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"
                  ></div>
                </label>
              </div>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="space-y-4">
          <button
            @click="compressAllImages"
            :disabled="images.length === 0 || processing"
            class="w-full py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white text-lg font-semibold rounded-xl hover:from-blue-700 hover:to-purple-700 disabled:from-gray-400 disabled:to-gray-500 disabled:cursor-not-allowed transition-all shadow-lg hover:shadow-xl"
          >
            <span v-if="processing">
              <svg
                class="animate-spin h-5 w-5 mr-3 inline text-white"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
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
              Compressing... ({{ progress }}%)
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
                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                />
              </svg>
              Compress All Images
            </span>
          </button>

          <button
            @click="downloadAll"
            :disabled="compressedImages.length === 0"
            class="w-full py-4 bg-gradient-to-r from-green-500 to-emerald-600 text-white text-lg font-semibold rounded-xl hover:from-green-600 hover:to-emerald-700 disabled:from-gray-400 disabled:to-gray-500 disabled:cursor-not-allowed transition-all shadow-lg hover:shadow-xl"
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
            Download All ({{ compressedImages.length }})
          </button>

          <button
            @click="downloadZip"
            :disabled="compressedImages.length === 0"
            class="w-full py-4 bg-gradient-to-r from-purple-500 to-pink-600 text-white text-lg font-semibold rounded-xl hover:from-purple-600 hover:to-pink-700 disabled:from-gray-400 disabled:to-gray-500 disabled:cursor-not-allowed transition-all shadow-lg hover:shadow-xl"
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

      <!-- Right Column - Image List -->
      <div class="lg:col-span-2">
        <!-- Tabs -->
        <div class="flex border-b mb-6">
          <button
            @click="activeTab = 'original'"
            class="px-6 py-3 font-medium border-b-2 transition-all"
            :class="
              activeTab === 'original'
                ? 'border-blue-500 text-blue-600'
                : 'border-transparent text-gray-500 hover:text-gray-700'
            "
          >
            Original ({{ images.length }})
          </button>
          <button
            @click="activeTab = 'compressed'"
            class="px-6 py-3 font-medium border-b-2 transition-all"
            :class="
              activeTab === 'compressed'
                ? 'border-green-500 text-green-600'
                : 'border-transparent text-gray-500 hover:text-gray-700'
            "
          >
            Compressed ({{ compressedImages.length }})
          </button>
          <button
            @click="activeTab = 'comparison'"
            class="px-6 py-3 font-medium border-b-2 transition-all"
            :class="
              activeTab === 'comparison'
                ? 'border-purple-500 text-purple-600'
                : 'border-transparent text-gray-500 hover:text-gray-700'
            "
          >
            Comparison
          </button>
        </div>

        <!-- Original Images Tab -->
        <div v-if="activeTab === 'original' && images.length > 0" class="space-y-4">
          <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold">Uploaded Images</h3>
            <button
              @click="removeAllImages"
              class="px-4 py-2 text-sm text-red-600 bg-red-50 rounded-lg hover:bg-red-100"
            >
              Remove All
            </button>
          </div>

          <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            <div
              v-for="(image, index) in images"
              :key="index"
              class="border rounded-xl overflow-hidden hover:shadow-lg transition-all"
            >
              <div class="relative">
                <img :src="image.preview" class="w-full h-48 object-cover" />
                <div
                  class="absolute top-2 right-2 bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded"
                >
                  {{ formatFileSize(image.size) }}
                </div>
              </div>
              <div class="p-4">
                <div class="flex justify-between items-start mb-2">
                  <p class="text-sm font-medium truncate">{{ image.name }}</p>
                  <span class="text-xs px-2 py-1 bg-blue-100 text-blue-700 rounded">{{
                    image.type
                  }}</span>
                </div>
                <div class="text-xs text-gray-500 mb-3">
                  {{ image.width }}×{{ image.height }}px
                </div>
                <div class="flex gap-2">
                  <button
                    @click="compressSingleImage(index)"
                    class="flex-1 px-3 py-2 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600"
                  >
                    Compress
                  </button>
                  <button
                    @click="removeImage(index)"
                    class="px-3 py-2 bg-red-100 text-red-600 text-sm rounded-lg hover:bg-red-200"
                  >
                    Remove
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Compressed Images Tab -->
        <div
          v-if="activeTab === 'compressed' && compressedImages.length > 0"
          class="space-y-4"
        >
          <h3 class="text-lg font-semibold">Compressed Results</h3>

          <div class="grid grid-cols-1 gap-4">
            <div
              v-for="(image, index) in compressedImages"
              :key="index"
              class="border rounded-xl overflow-hidden hover:shadow-lg transition-all"
            >
              <div class="p-4 bg-gradient-to-r from-green-50 to-emerald-50">
                <div class="flex justify-between items-center">
                  <div>
                    <p class="font-medium">{{ image.name }}</p>
                    <div class="flex items-center gap-4 text-sm mt-1">
                      <span class="text-gray-600"
                        >{{ image.width }}×{{ image.height }}px</span
                      >
                      <span class="text-gray-600">{{
                        image.outputFormat.toUpperCase()
                      }}</span>
                    </div>
                  </div>
                  <div class="text-right">
                    <div class="text-lg font-bold text-green-600">
                      {{ image.savings }}% saved
                    </div>
                    <div class="text-sm text-gray-600">
                      {{ formatFileSize(image.compressedSize) }}
                      <span class="text-gray-400"
                        >↓ from {{ formatFileSize(image.originalSize) }}</span
                      >
                    </div>
                  </div>
                </div>
              </div>

              <div class="p-4">
                <div class="flex items-center justify-between mb-4">
                  <div class="flex-1">
                    <div class="flex justify-between text-sm mb-1">
                      <span>Original</span>
                      <span>Compressed</span>
                    </div>
                    <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                      <div
                        class="h-full bg-gradient-to-r from-green-400 to-emerald-500"
                        :style="{ width: 100 - image.savings + '%' }"
                      ></div>
                    </div>
                  </div>
                  <button
                    @click="downloadSingleImage(index)"
                    class="ml-4 px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600"
                  >
                    Download
                  </button>
                </div>

                <div class="grid grid-cols-2 gap-4">
                  <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <div class="text-2xl font-bold text-gray-700">
                      {{ formatFileSize(image.originalSize) }}
                    </div>
                    <div class="text-sm text-gray-500">Original</div>
                  </div>
                  <div class="text-center p-3 bg-green-50 rounded-lg">
                    <div class="text-2xl font-bold text-green-700">
                      {{ formatFileSize(image.compressedSize) }}
                    </div>
                    <div class="text-sm text-green-600">Compressed</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Comparison Tab -->
        <div
          v-if="activeTab === 'comparison' && compressedImages.length > 0"
          class="space-y-6"
        >
          <h3 class="text-lg font-semibold">Before & After Comparison</h3>

          <div
            v-for="(image, index) in compressedImages.slice(0, 3)"
            :key="index"
            class="border rounded-xl overflow-hidden"
          >
            <div class="p-4 bg-gradient-to-r from-blue-50 to-purple-50">
              <div class="flex justify-between items-center">
                <p class="font-medium">{{ image.originalName }}</p>
                <span
                  class="px-3 py-1 bg-gradient-to-r from-green-500 to-emerald-600 text-white text-sm font-semibold rounded-full"
                >
                  {{ image.savings }}% Smaller
                </span>
              </div>
            </div>

            <div class="p-6">
              <div class="grid grid-cols-2 gap-6">
                <!-- Before -->
                <div class="text-center">
                  <div class="mb-2">
                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm"
                      >Before</span
                    >
                  </div>
                  <div class="border rounded-lg p-4 bg-white">
                    <img
                      :src="findOriginalImage(image.originalName)?.preview"
                      class="w-full h-48 object-contain mb-3"
                    />
                    <div class="text-lg font-bold text-gray-700">
                      {{ formatFileSize(image.originalSize) }}
                    </div>
                    <div class="text-sm text-gray-500">Original Size</div>
                  </div>
                </div>

                <!-- After -->
                <div class="text-center">
                  <div class="mb-2">
                    <span
                      class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm"
                      >After</span
                    >
                  </div>
                  <div class="border rounded-lg p-4 bg-white">
                    <img :src="image.dataUrl" class="w-full h-48 object-contain mb-3" />
                    <div class="text-lg font-bold text-green-700">
                      {{ formatFileSize(image.compressedSize) }}
                    </div>
                    <div class="text-sm text-green-500">Compressed Size</div>
                  </div>
                </div>
              </div>

              <!-- Savings Bar -->
              <div class="mt-6">
                <div class="flex justify-between text-sm mb-2">
                  <span class="text-blue-600"
                    >Original: {{ formatFileSize(image.originalSize) }}</span
                  >
                  <span class="text-green-600"
                    >Compressed: {{ formatFileSize(image.compressedSize) }}</span
                  >
                </div>
                <div class="h-4 bg-gray-200 rounded-full overflow-hidden">
                  <div
                    class="h-full bg-gradient-to-r from-blue-400 via-blue-300 to-green-400 relative"
                  >
                    <div
                      class="absolute inset-0 bg-gradient-to-r from-blue-400 to-green-400"
                      :style="{ width: 100 - image.savings + '%' }"
                    ></div>
                    <div class="absolute right-0 top-0 h-full w-0.5 bg-gray-800"></div>
                  </div>
                </div>
                <div class="text-center mt-2 text-sm text-gray-600">
                  Saved
                  {{ formatFileSize(image.originalSize - image.compressedSize) }} ({{
                    image.savings
                  }}%)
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
          <p class="text-gray-500 mb-6">Drop images above or click to browse files</p>
          <button
            @click="addSampleImages"
            class="px-6 py-3 bg-gradient-to-r from-gray-600 to-gray-700 text-white rounded-lg hover:from-gray-700 hover:to-gray-800"
          >
            Try with Sample Images
          </button>
        </div>

        <div
          v-if="
            activeTab === 'compressed' &&
            compressedImages.length === 0 &&
            images.length > 0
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
                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
              />
            </svg>
          </div>
          <h3 class="text-xl font-semibold text-gray-700 mb-2">
            No compressed images yet
          </h3>
          <p class="text-gray-500 mb-6">
            Upload images and click "Compress All Images" to start
          </p>
          <button
            @click="compressAllImages"
            class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:from-blue-700 hover:to-purple-700"
          >
            Compress All Images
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
          <div class="w-20 h-20 mx-auto mb-6">
            <div class="relative">
              <svg class="w-20 h-20 text-blue-500" viewBox="0 0 100 100">
                <circle
                  cx="50"
                  cy="50"
                  r="45"
                  fill="none"
                  stroke="#e5e7eb"
                  stroke-width="10"
                />
                <circle
                  cx="50"
                  cy="50"
                  r="45"
                  fill="none"
                  stroke="#3b82f6"
                  stroke-width="10"
                  stroke-linecap="round"
                  :stroke-dasharray="283"
                  :stroke-dashoffset="283 - (283 * progress) / 100"
                  transform="rotate(-90 50 50)"
                />
              </svg>
              <div class="absolute inset-0 flex items-center justify-center">
                <span class="text-2xl font-bold text-blue-600"
                  >{{ Math.round(progress) }}%</span
                >
              </div>
            </div>
          </div>

          <h3 class="text-xl font-semibold mb-2">Compressing Images</h3>
          <p class="text-gray-600 mb-6">
            Processing {{ currentProcessingIndex + 1 }} of {{ images.length }} images
          </p>

          <div class="space-y-2">
            <div class="flex justify-between text-sm">
              <span class="text-gray-500">Current:</span>
              <span class="font-medium">{{ currentProcessingImageName }}</span>
            </div>
            <div class="flex justify-between text-sm">
              <span class="text-gray-500">Time saved:</span>
              <span class="font-medium text-green-600">{{
                formatFileSize(totalSavedSize)
              }}</span>
            </div>
            <div class="flex justify-between text-sm">
              <span class="text-gray-500">Total savings:</span>
              <span class="font-medium text-green-600"
                >{{ compressionStats.saved }}%</span
              >
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Success Toast -->
    <div v-if="showSuccessToast" class="fixed bottom-4 right-4 z-50">
      <div
        class="bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl shadow-xl p-4 max-w-sm animate-fade-in-up"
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
            <p class="font-semibold">Compression Complete!</p>
            <p class="text-sm opacity-90">
              Saved {{ compressionStats.saved }}% ({{ formatFileSize(totalSavedSize) }})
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
const compressedImages = ref([]);
const processing = ref(false);
const progress = ref(0);
const activeTab = ref("original");
const imageInput = ref(null);
const isDragging = ref(false);
const showSuccessToast = ref(false);
const currentProcessingIndex = ref(0);
const currentProcessingImageName = ref("");

// Settings
const compressionLevel = ref(7); // 1-10
const outputFormat = ref("auto"); // auto, jpeg, png, webp
const jpegQuality = ref(85);
const webpQuality = ref(80);
const resizeLargeImages = ref(true);
const maxWidth = ref(1920);
const removeMetadata = ref(true);
const preserveFileNames = ref(true);

// Format options
const formatOptions = [
  { label: "Auto", value: "auto", desc: "Smart format" },
  { label: "JPEG", value: "jpeg", desc: "Best for photos" },
  { label: "PNG", value: "png", desc: "Lossless quality" },
  { label: "WebP", value: "webp", desc: "Modern format" },
];

// Computed properties
const compressionLevelLabel = computed(() => {
  if (compressionLevel.value <= 3) return "Lossless";
  if (compressionLevel.value <= 7) return "Balanced";
  return "Maximum";
});

const totalOriginalSize = computed(() => {
  return images.value.reduce((sum, img) => sum + img.size, 0);
});

const totalCompressedSize = computed(() => {
  return compressedImages.value.reduce((sum, img) => sum + img.compressedSize, 0);
});

const totalSavedSize = computed(() => {
  return totalOriginalSize.value - totalCompressedSize.value;
});

const compressionStats = computed(() => {
  const saved =
    totalOriginalSize.value > 0
      ? Math.round((totalSavedSize.value / totalOriginalSize.value) * 100)
      : 0;

  return {
    saved: saved,
    images: compressedImages.value.length,
    totalSavings: formatFileSize(totalSavedSize.value),
  };
});

// Helper functions
const formatFileSize = (bytes) => {
  if (bytes === 0) return "0 Bytes";
  const k = 1024;
  const sizes = ["Bytes", "KB", "MB", "GB"];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i];
};

const findOriginalImage = (name) => {
  return images.value.find((img) => img.name === name);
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

  const files = Array.from(e.dataTransfer.files).filter(
    (file) => file.type.startsWith("image/") && file.size <= 20 * 1024 * 1024 // 20MB limit
  );

  await processImageFiles(files);
};

const onImageChange = async (e) => {
  const files = Array.from(e.target.files).filter(
    (file) => file.type.startsWith("image/") && file.size <= 20 * 1024 * 1024 // 20MB limit
  );

  await processImageFiles(files);
  e.target.value = null;
};

const processImageFiles = async (files) => {
  for (const file of files) {
    const img = await createImageBitmap(file);

    images.value.push({
      file: file,
      name: file.name,
      size: file.size,
      type: file.type.split("/")[1].toUpperCase(),
      width: img.width,
      height: img.height,
      preview: URL.createObjectURL(file),
      originalWidth: img.width,
      originalHeight: img.height,
    });

    img.close();
  }

  if (images.value.length > 0 && compressedImages.value.length === 0) {
    activeTab.value = "original";
  }
};

const removeImage = (index) => {
  URL.revokeObjectURL(images.value[index].preview);
  images.value.splice(index, 1);
};

const removeAllImages = () => {
  images.value.forEach((img) => URL.revokeObjectURL(img.preview));
  images.value = [];
  compressedImages.value = [];
};

const addSampleImages = () => {
  // Create sample images using canvas
  const sampleImages = [
    { name: "sample-photo.jpg", width: 1920, height: 1080, size: 1024 * 1024 * 2 }, // 2MB
    { name: "sample-logo.png", width: 800, height: 600, size: 1024 * 512 }, // 512KB
    { name: "sample-graphic.webp", width: 1200, height: 1200, size: 1024 * 768 }, // 768KB
  ];

  sampleImages.forEach((sample) => {
    const canvas = document.createElement("canvas");
    canvas.width = sample.width;
    canvas.height = sample.height;
    const ctx = canvas.getContext("2d");

    // Create gradient background
    const gradient = ctx.createLinearGradient(0, 0, sample.width, sample.height);
    gradient.addColorStop(0, "#3b82f6");
    gradient.addColorStop(1, "#8b5cf6");
    ctx.fillStyle = gradient;
    ctx.fillRect(0, 0, sample.width, sample.height);

    // Add text
    ctx.fillStyle = "white";
    ctx.font = "bold 48px Arial";
    ctx.textAlign = "center";
    ctx.textBaseline = "middle";
    ctx.fillText("Sample Image", sample.width / 2, sample.height / 2);

    // Convert to blob
    canvas.toBlob(
      (blob) => {
        const file = new File([blob], sample.name, {
          type: `image/${sample.name.split(".").pop()}`,
        });

        images.value.push({
          file: file,
          name: sample.name,
          size: sample.size,
          type: sample.name.split(".").pop().toUpperCase(),
          width: sample.width,
          height: sample.height,
          preview: URL.createObjectURL(blob),
          originalWidth: sample.width,
          originalHeight: sample.height,
        });
      },
      `image/${sample.name.split(".").pop()}`,
      0.9
    );
  });
};

// Compression functions
const compressSingleImage = async (index) => {
  const image = images.value[index];
  processing.value = true;
  currentProcessingIndex.value = 0;
  currentProcessingImageName.value = image.name;
  progress.value = 0;

  try {
    const result = await compressImage(image);
    compressedImages.value.push(result);
    progress.value = 100;

    showSuccessToast.value = true;
    setTimeout(() => {
      showSuccessToast.value = false;
    }, 3000);

    activeTab.value = "compressed";
  } catch (error) {
    console.error("Compression error:", error);
  } finally {
    processing.value = false;
  }
};

const compressAllImages = async () => {
  if (images.value.length === 0) return;

  processing.value = true;
  progress.value = 0;
  compressedImages.value = [];

  for (let i = 0; i < images.value.length; i++) {
    currentProcessingIndex.value = i;
    currentProcessingImageName.value = images.value[i].name;

    try {
      const result = await compressImage(images.value[i]);
      compressedImages.value.push(result);

      progress.value = ((i + 1) / images.value.length) * 100;

      // Small delay for UI update
      await new Promise((resolve) => setTimeout(resolve, 50));
    } catch (error) {
      console.error(`Failed to compress ${images.value[i].name}:`, error);
    }
  }

  processing.value = false;
  showSuccessToast.value = true;
  setTimeout(() => {
    showSuccessToast.value = false;
  }, 3000);

  activeTab.value = "compressed";
};

const compressImage = async (imageData) => {
  return new Promise((resolve, reject) => {
    const img = new Image();
    img.onload = () => {
      // Create canvas
      const canvas = document.createElement("canvas");
      const ctx = canvas.getContext("2d");

      // Calculate dimensions
      let width = img.width;
      let height = img.height;

      // Resize if needed
      if (resizeLargeImages.value && width > maxWidth.value) {
        const ratio = maxWidth.value / width;
        width = maxWidth.value;
        height = Math.round(height * ratio);
      }

      canvas.width = width;
      canvas.height = height;

      // Draw image with high quality
      ctx.imageSmoothingEnabled = true;
      ctx.imageSmoothingQuality = "high";
      ctx.drawImage(img, 0, 0, width, height);

      // Determine output format
      let outputFormatValue = outputFormat.value;
      if (outputFormatValue === "auto") {
        // Smart format selection
        if (imageData.type === "PNG" || imageData.type === "GIF") {
          outputFormatValue = "png";
        } else if (imageData.type === "JPEG" || imageData.type === "JPG") {
          outputFormatValue = "jpeg";
        } else {
          outputFormatValue = "webp";
        }
      }

      // Calculate quality based on compression level
      let quality = 1;
      if (outputFormatValue === "jpeg") {
        // Map compression level 1-10 to quality 30-95
        quality = Math.max(
          0.3,
          Math.min(0.95, 0.3 + (compressionLevel.value / 10) * 0.65)
        );
      } else if (outputFormatValue === "webp") {
        quality = Math.max(
          0.3,
          Math.min(0.95, 0.3 + (compressionLevel.value / 10) * 0.65)
        );
      }

      // Convert to blob
      canvas.toBlob(
        (blob) => {
          const reader = new FileReader();
          reader.onload = (e) => {
            const savings = Math.round((1 - blob.size / imageData.size) * 100);

            const result = {
              name: preserveFileNames.value
                ? `${imageData.name.replace(
                    /\.[^/.]+$/,
                    ""
                  )}_compressed.${outputFormatValue}`
                : `compressed_${Date.now()}_${Math.random()
                    .toString(36)
                    .substr(2, 9)}.${outputFormatValue}`,
              originalName: imageData.name,
              dataUrl: e.target.result,
              width: width,
              height: height,
              outputFormat: outputFormatValue,
              originalSize: imageData.size,
              compressedSize: blob.size,
              savings: savings > 0 ? savings : 0,
              blob: blob,
            };

            resolve(result);
          };
          reader.readAsDataURL(blob);
        },
        `image/${outputFormatValue}`,
        quality
      );
    };

    img.onerror = reject;
    img.src = imageData.preview;
  });
};

// Download functions
const downloadSingleImage = (index) => {
  const image = compressedImages.value[index];
  const link = document.createElement("a");
  link.href = image.dataUrl;
  link.download = image.name;
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
};

const downloadAll = () => {
  compressedImages.value.forEach((image, index) => {
    setTimeout(() => {
      const link = document.createElement("a");
      link.href = image.dataUrl;
      link.download = image.name;
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
    }, index * 100); // Stagger downloads
  });
};

const downloadZip = async () => {
  if (compressedImages.value.length === 0) return;

  processing.value = true;

  try {
    const zip = new JSZip();

    for (let i = 0; i < compressedImages.value.length; i++) {
      const image = compressedImages.value[i];
      const base64Data = image.dataUrl.split(",")[1];
      zip.file(image.name, base64Data, { base64: true });

      progress.value = ((i + 1) / compressedImages.value.length) * 100;
    }

    const zipBlob = await zip.generateAsync({ type: "blob" });
    const timestamp = new Date().toISOString().slice(0, 19).replace(/[:]/g, "-");
    const filename = `compressed-images-${timestamp}.zip`;

    saveAs(zipBlob, filename);
  } catch (error) {
    console.error("ZIP creation error:", error);
  } finally {
    processing.value = false;
  }
};

// Watch for changes
watch(images, (newImages) => {
  if (newImages.length > 0 && compressedImages.value.length === 0) {
    activeTab.value = "original";
  }
});

// CSS Animation
const style = document.createElement("style");
style.textContent = `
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
  
  input[type="range"]::-webkit-slider-thumb {
    appearance: none;
    height: 20px;
    width: 20px;
    border-radius: 50%;
    background: white;
    border: 2px solid currentColor;
    cursor: pointer;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }
  
  input[type="range"]::-moz-range-thumb {
    height: 20px;
    width: 20px;
    border-radius: 50%;
    background: white;
    border: 2px solid currentColor;
    cursor: pointer;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }
`;
document.head.appendChild(style);
</script>
