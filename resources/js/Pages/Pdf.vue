<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 p-4 md:p-6">
    <!-- Header -->
    <div class="max-w-7xl mx-auto mb-8 text-center">
      <h1
        class="text-4xl md:text-5xl font-bold mb-4 bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent"
      >
        AI Image Studio
      </h1>
      <p class="text-gray-600 max-w-3xl mx-auto">
        Extract text from images (OCR) and generate images from text with shapes. All in
        your browser!
      </p>
    </div>

    <!-- Main Grid -->
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8">
      <!-- Left Panel - Image to Text (OCR) -->
      <div class="space-y-6">
        <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-200">
          <div class="flex items-center mb-6">
            <div
              class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center mr-4"
            >
              <svg
                class="w-6 h-6 text-blue-600"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                />
              </svg>
            </div>
            <div>
              <h2 class="text-2xl font-bold text-gray-800">Image to Text (OCR)</h2>
              <p class="text-gray-600">
                Extract text from images, screenshots, documents
              </p>
            </div>
          </div>

          <!-- Upload Area -->
          <div
            class="border-3 border-dashed border-gray-300 rounded-xl p-8 text-center cursor-pointer transition-all hover:border-blue-400 hover:bg-blue-50 mb-6"
            @dragover.prevent="onDragOver"
            @drop.prevent="onOcrImageDrop"
            @click="openOcrImagePicker"
            :class="{ 'border-blue-400 bg-blue-50': isDragging }"
          >
            <input
              type="file"
              ref="ocrImageInput"
              accept="image/*,.pdf"
              class="hidden"
              @change="onOcrImageChange"
            />

            <div class="text-gray-600">
              <div
                class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full flex items-center justify-center"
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
              <p class="font-medium mb-1">Drop image or PDF here</p>
              <p class="text-sm text-gray-500">or click to browse</p>
              <p class="text-xs text-gray-400 mt-2">Supports PNG, JPG, PDF up to 10MB</p>
            </div>
          </div>

          <!-- Image Preview -->
          <div v-if="ocrImage" class="mb-6">
            <div class="flex justify-between items-center mb-3">
              <h3 class="font-semibold">Uploaded Image</h3>
              <button
                @click="clearOcrImage"
                class="text-sm text-red-600 hover:text-red-700"
              >
                Remove
              </button>
            </div>
            <div class="border rounded-xl overflow-hidden">
              <img
                :src="ocrImage.preview"
                class="w-full max-h-64 object-contain bg-gray-100"
              />
              <div class="p-3 bg-gray-50 border-t">
                <div class="flex justify-between text-sm">
                  <span class="font-medium">{{ ocrImage.name }}</span>
                  <span class="text-gray-500">{{ formatFileSize(ocrImage.size) }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- OCR Settings -->
          <div class="mb-6">
            <h3 class="font-semibold mb-3">OCR Settings</h3>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium mb-2">Language</label>
                <select v-model="ocrLanguage" class="w-full p-2 border rounded-lg">
                  <option value="eng">English</option>
                  <option value="ara">Arabic</option>
                  <option value="chi_sim">Chinese</option>
                  <option value="fra">French</option>
                  <option value="deu">German</option>
                  <option value="hin">Hindi</option>
                  <option value="spa">Spanish</option>
                  <option value="urd">Urdu</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-medium mb-2">Accuracy</label>
                <select v-model="ocrAccuracy" class="w-full p-2 border rounded-lg">
                  <option value="fast">Fast (Low Accuracy)</option>
                  <option value="balanced">Balanced</option>
                  <option value="best">Best (High Accuracy)</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="flex gap-3">
            <button
              @click="extractText"
              :disabled="!ocrImage || ocrProcessing"
              class="flex-1 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-purple-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all"
            >
              <span v-if="ocrProcessing">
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
                Processing...
              </span>
              <span v-else>Extract Text</span>
            </button>

            <button
              @click="copyOcrText"
              :disabled="!extractedText"
              class="px-4 py-3 bg-gray-100 text-gray-700 font-medium rounded-xl hover:bg-gray-200 disabled:opacity-50 transition-all"
            >
              Copy Text
            </button>
          </div>
        </div>

        <!-- Extracted Text Results -->
        <div
          v-if="extractedText"
          class="bg-white rounded-2xl shadow-xl p-6 border border-gray-200"
        >
          <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Extracted Text</h3>
            <div class="flex gap-2">
              <button
                @click="downloadText"
                class="px-3 py-1 text-sm bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200"
              >
                Download
              </button>
              <button
                @click="clearExtractedText"
                class="px-3 py-1 text-sm bg-red-100 text-red-600 rounded-lg hover:bg-red-200"
              >
                Clear
              </button>
            </div>
          </div>

          <div class="mb-4">
            <div class="flex items-center gap-2 text-sm text-gray-600 mb-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                />
              </svg>
              <span>{{ extractedText.split(" ").length }} words</span>
              <span>•</span>
              <span>{{ extractedText.length }} characters</span>
              <span>•</span>
              <span>{{ extractedText.split("\n").length }} lines</span>
            </div>
          </div>

          <div class="border rounded-xl p-4 bg-gray-50 max-h-96 overflow-y-auto">
            <pre class="whitespace-pre-wrap font-mono text-sm text-gray-800">{{
              extractedText
            }}</pre>
          </div>

          <div
            v-if="ocrConfidence"
            class="mt-4 p-3 bg-green-50 border border-green-200 rounded-lg"
          >
            <div class="flex items-center">
              <svg
                class="w-5 h-5 text-green-600 mr-2"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
              <span class="text-green-700 font-medium"
                >Confidence: {{ ocrConfidence }}%</span
              >
            </div>
          </div>
        </div>
      </div>

      <!-- Right Panel - Text to Image Generator -->
      <div class="space-y-6">
        <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-200">
          <div class="flex items-center mb-6">
            <div
              class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center mr-4"
            >
              <svg
                class="w-6 h-6 text-purple-600"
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
            <div>
              <h2 class="text-2xl font-bold text-gray-800">Text to Image Generator</h2>
              <p class="text-gray-600">Create images from text with shapes and styles</p>
            </div>
          </div>

          <!-- Text Input -->
          <div class="mb-6">
            <label class="block text-sm font-medium mb-2">Text to Generate</label>
            <textarea
              v-model="textToGenerate"
              placeholder="Enter text to create image (e.g., 'Welcome', 'Logo', 'Quote')"
              rows="3"
              class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            ></textarea>
          </div>

          <!-- Generation Settings -->
          <div class="space-y-6">
            <!-- Image Size -->
            <div>
              <h3 class="font-semibold mb-3">Image Settings</h3>
              <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                  <label class="block text-sm font-medium mb-2">Width</label>
                  <select v-model="imageWidth" class="w-full p-2 border rounded-lg">
                    <option value="512">512px</option>
                    <option value="768">768px</option>
                    <option value="1024">1024px</option>
                    <option value="1920">1920px (HD)</option>
                    <option value="3840">3840px (4K)</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium mb-2">Height</label>
                  <select v-model="imageHeight" class="w-full p-2 border rounded-lg">
                    <option value="512">512px</option>
                    <option value="768">768px</option>
                    <option value="1024">1024px</option>
                    <option value="1080">1080px (HD)</option>
                    <option value="2160">2160px (4K)</option>
                  </select>
                </div>
              </div>
            </div>

            <!-- Output Format -->
            <div>
              <label class="block text-sm font-medium mb-2">Output Format</label>
              <div class="grid grid-cols-4 gap-2">
                <button
                  v-for="format in outputFormats"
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
                  <div class="font-semibold text-sm">{{ format.label }}</div>
                  <div class="text-xs text-gray-600 mt-1">{{ format.desc }}</div>
                </button>
              </div>
            </div>

            <!-- Style & Shape Selection -->
            <div>
              <h3 class="font-semibold mb-3">Style & Shapes</h3>
              <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                  <label class="block text-sm font-medium mb-2">Style</label>
                  <select v-model="selectedStyle" class="w-full p-2 border rounded-lg">
                    <option value="gradient">Gradient Background</option>
                    <option value="solid">Solid Color</option>
                    <option value="pattern">Pattern</option>
                    <option value="minimal">Minimal</option>
                    <option value="modern">Modern</option>
                    <option value="vintage">Vintage</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium mb-2">Shape</label>
                  <select v-model="selectedShape" class="w-full p-2 border rounded-lg">
                    <option value="rectangle">Rectangle</option>
                    <option value="circle">Circle</option>
                    <option value="rounded">Rounded Corners</option>
                    <option value="triangle">Triangle</option>
                    <option value="hexagon">Hexagon</option>
                    <option value="star">Star</option>
                  </select>
                </div>
              </div>

              <!-- Shape Preview -->
              <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Shape Preview</label>
                <div class="flex flex-wrap gap-3">
                  <button
                    v-for="shape in shapes"
                    :key="shape.id"
                    @click="selectedShape = shape.id"
                    class="w-16 h-16 border-2 rounded-lg flex items-center justify-center transition-all"
                    :class="
                      selectedShape === shape.id
                        ? 'border-blue-500 bg-blue-50'
                        : 'border-gray-200 hover:border-gray-300'
                    "
                  >
                    <div :class="shape.class" class="w-12 h-12"></div>
                  </button>
                </div>
              </div>

              <!-- Color Palette -->
              <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Color Palette</label>
                <div class="flex flex-wrap gap-2">
                  <button
                    v-for="color in colorPalette"
                    :key="color.name"
                    @click="selectedColor = color.value"
                    class="w-10 h-10 rounded-full border-2 transition-transform hover:scale-110"
                    :class="[
                      `bg-${color.value}`,
                      selectedColor === color.value
                        ? 'border-blue-500 ring-2 ring-blue-200'
                        : 'border-gray-300',
                    ]"
                    :title="color.name"
                  ></button>
                </div>
              </div>

              <!-- Font Selection -->
              <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Font Style</label>
                <div class="grid grid-cols-3 gap-2">
                  <button
                    v-for="font in fonts"
                    :key="font.id"
                    @click="selectedFont = font.id"
                    class="p-2 border rounded-lg text-center transition-all"
                    :class="{
                      'border-blue-500 bg-blue-50': selectedFont === font.id,
                      'border-gray-200 hover:border-gray-300': selectedFont !== font.id,
                    }"
                    :style="{ fontFamily: font.family }"
                  >
                    <span class="text-sm">{{ font.name }}</span>
                  </button>
                </div>
              </div>

              <!-- Effects -->
              <div>
                <label class="block text-sm font-medium mb-2">Effects</label>
                <div class="grid grid-cols-2 gap-3">
                  <label
                    class="flex items-center p-2 border rounded-lg cursor-pointer hover:bg-gray-50"
                  >
                    <input v-model="addShadow" type="checkbox" class="mr-2" />
                    <span class="text-sm">Text Shadow</span>
                  </label>
                  <label
                    class="flex items-center p-2 border rounded-lg cursor-pointer hover:bg-gray-50"
                  >
                    <input v-model="addGlow" type="checkbox" class="mr-2" />
                    <span class="text-sm">Glow Effect</span>
                  </label>
                  <label
                    class="flex items-center p-2 border rounded-lg cursor-pointer hover:bg-gray-50"
                  >
                    <input v-model="addBorder" type="checkbox" class="mr-2" />
                    <span class="text-sm">Border</span>
                  </label>
                  <label
                    class="flex items-center p-2 border rounded-lg cursor-pointer hover:bg-gray-50"
                  >
                    <input v-model="transparentBg" type="checkbox" class="mr-2" />
                    <span class="text-sm">Transparent BG</span>
                  </label>
                </div>
              </div>
            </div>
          </div>

          <!-- Generate Button -->
          <button
            @click="generateImageFromText"
            :disabled="!textToGenerate || generating"
            class="w-full mt-6 py-4 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold rounded-xl hover:from-purple-700 hover:to-pink-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all shadow-lg"
          >
            <span v-if="generating">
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
              Generating Image...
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
                  d="M12 6v6m0 0v6m0-6h6m-6 0H6"
                />
              </svg>
              Generate Image
            </span>
          </button>
        </div>

        <!-- Generated Image Preview -->
        <div
          v-if="generatedImage"
          class="bg-white rounded-2xl shadow-xl p-6 border border-gray-200"
        >
          <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Generated Image</h3>
            <div class="flex gap-2">
              <button
                @click="downloadGeneratedImage"
                class="px-3 py-1 text-sm bg-green-100 text-green-700 rounded-lg hover:bg-green-200"
              >
                Download
              </button>
              <button
                @click="copyImageToClipboard"
                class="px-3 py-1 text-sm bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200"
              >
                Copy
              </button>
              <button
                @click="clearGeneratedImage"
                class="px-3 py-1 text-sm bg-red-100 text-red-600 rounded-lg hover:bg-red-200"
              >
                Clear
              </button>
            </div>
          </div>

          <!-- Image Preview -->
          <div class="border rounded-xl overflow-hidden mb-4">
            <div class="relative">
              <div v-if="transparentBg" class="absolute inset-0 bg-checkerboard"></div>
              <img
                :src="generatedImage.dataUrl"
                class="w-full h-auto object-contain relative z-10"
                :style="{
                  maxHeight: '400px',
                  borderRadius:
                    selectedShape === 'circle'
                      ? '50%'
                      : selectedShape === 'rounded'
                      ? '20px'
                      : selectedShape === 'triangle'
                      ? '0'
                      : '0',
                }"
              />
            </div>
            <div class="p-3 bg-gray-50 border-t">
              <div class="flex justify-between text-sm">
                <div>
                  <span class="font-medium">{{ generatedImage.name }}</span>
                  <span class="text-gray-500 ml-2"
                    >{{ imageWidth }}×{{ imageHeight }}px</span
                  >
                </div>
                <div class="text-gray-500">
                  {{ formatFileSize(generatedImage.size) }}
                </div>
              </div>
            </div>
          </div>

          <!-- Quick Actions -->
          <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <button
              @click="regenerateWithStyle('gradient')"
              class="p-2 bg-gradient-to-r from-blue-100 to-purple-100 text-blue-700 rounded-lg hover:opacity-90"
            >
              <div class="text-xs font-medium">Gradient</div>
            </button>
            <button
              @click="regenerateWithStyle('solid')"
              class="p-2 bg-red-100 text-red-700 rounded-lg hover:opacity-90"
            >
              <div class="text-xs font-medium">Solid Color</div>
            </button>
            <button
              @click="regenerateWithStyle('minimal')"
              class="p-2 bg-gray-100 text-gray-700 rounded-lg hover:opacity-90"
            >
              <div class="text-xs font-medium">Minimal</div>
            </button>
            <button
              @click="regenerateWithStyle('modern')"
              class="p-2 bg-green-100 text-green-700 rounded-lg hover:opacity-90"
            >
              <div class="text-xs font-medium">Modern</div>
            </button>
          </div>
        </div>

        <!-- Image Gallery -->
        <div
          v-if="generatedImages.length > 0"
          class="bg-white rounded-2xl shadow-xl p-6 border border-gray-200"
        >
          <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Image Gallery</h3>
            <button @click="clearGallery" class="text-sm text-red-600 hover:text-red-700">
              Clear All
            </button>
          </div>

          <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
            <div
              v-for="(image, index) in generatedImages.slice(-6)"
              :key="index"
              class="border rounded-lg overflow-hidden hover:shadow-md transition-all cursor-pointer"
              @click="setAsCurrentImage(image)"
            >
              <img :src="image.dataUrl" class="w-full h-24 object-cover" />
              <div class="p-2 bg-gray-50">
                <div class="text-xs font-medium truncate">{{ image.name }}</div>
                <div class="text-xs text-gray-500">{{ formatFileSize(image.size) }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Processing Modal -->
    <div
      v-if="ocrProcessing || generating"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4"
    >
      <div class="bg-white rounded-2xl p-8 max-w-md w-full">
        <div class="text-center">
          <div class="w-20 h-20 mx-auto mb-6 relative">
            <div class="absolute inset-0 animate-spin">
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
                  stroke-dashoffset="70"
                />
              </svg>
            </div>
            <div class="absolute inset-0 flex items-center justify-center">
              <span class="text-2xl">✨</span>
            </div>
          </div>

          <h3 class="text-xl font-semibold mb-2">
            {{ ocrProcessing ? "Extracting Text..." : "Generating Image..." }}
          </h3>
          <p class="text-gray-600">
            {{
              ocrProcessing
                ? "Analyzing image for text content"
                : "Creating beautiful image from text"
            }}
          </p>
        </div>
      </div>
    </div>

    <!-- Success Toast -->
    <div v-if="showToast" class="fixed bottom-4 right-4 z-50 animate-fade-in-up">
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
            <p class="font-semibold">{{ toastMessage }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed } from "vue";
import Tesseract from "tesseract.js";

// OCR State
const ocrImage = ref(null);
const ocrImageInput = ref(null);
const ocrProcessing = ref(false);
const extractedText = ref("");
const ocrConfidence = ref(null);
const ocrLanguage = ref("eng");
const ocrAccuracy = ref("balanced");
const isDragging = ref(false);

// Text to Image State
const textToGenerate = ref("Hello World!");
const generating = ref(false);
const generatedImage = ref(null);
const generatedImages = ref([]);
const outputFormat = ref("png");
const imageWidth = ref(1024);
const imageHeight = ref(1024);
const selectedStyle = ref("gradient");
const selectedShape = ref("rectangle");
const selectedColor = ref("blue-500");
const selectedFont = ref("sans");
const addShadow = ref(true);
const addGlow = ref(false);
const addBorder = ref(false);
const transparentBg = ref(false);

// Toast
const showToast = ref(false);
const toastMessage = ref("");

// Formats
const outputFormats = [
  { label: "PNG", value: "png", desc: "Lossless" },
  { label: "JPEG", value: "jpeg", desc: "Compressed" },
  { label: "WebP", value: "webp", desc: "Modern" },
  { label: "SVG", value: "svg", desc: "Vector" },
];

// Shapes
const shapes = [
  { id: "rectangle", name: "Rectangle", class: "bg-blue-500" },
  { id: "circle", name: "Circle", class: "bg-blue-500 rounded-full" },
  { id: "rounded", name: "Rounded", class: "bg-blue-500 rounded-xl" },
  {
    id: "triangle",
    name: "Triangle",
    class:
      "w-0 h-0 border-l-8 border-r-8 border-b-12 border-transparent border-b-blue-500",
  },
  { id: "hexagon", name: "Hexagon", class: "bg-blue-500 clip-hexagon" },
  { id: "star", name: "Star", class: "bg-blue-500 clip-star" },
];

// Color Palette
const colorPalette = [
  { name: "Blue", value: "blue-500" },
  { name: "Purple", value: "purple-500" },
  { name: "Pink", value: "pink-500" },
  { name: "Red", value: "red-500" },
  { name: "Orange", value: "orange-500" },
  { name: "Yellow", value: "yellow-500" },
  { name: "Green", value: "green-500" },
  { name: "Teal", value: "teal-500" },
  { name: "Gray", value: "gray-500" },
  { name: "Black", value: "black" },
];

// Fonts
const fonts = [
  { id: "sans", name: "Sans", family: "system-ui, sans-serif" },
  { id: "serif", name: "Serif", family: "Georgia, serif" },
  { id: "mono", name: "Mono", family: "monospace" },
  { id: "cursive", name: "Cursive", family: "cursive" },
  { id: "fantasy", name: "Fantasy", family: "fantasy" },
  { id: "bold", name: "Bold", family: "Arial Black, sans-serif" },
];

// Helper Functions
const formatFileSize = (bytes) => {
  if (!bytes || bytes === 0) return "0 Bytes";
  const k = 1024;
  const sizes = ["Bytes", "KB", "MB", "GB"];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i];
};

const showToastMessage = (message) => {
  toastMessage.value = message;
  showToast.value = true;
  setTimeout(() => {
    showToast.value = false;
  }, 3000);
};

// OCR Functions
const openOcrImagePicker = () => {
  ocrImageInput.value.click();
};

const onDragOver = (e) => {
  e.preventDefault();
  isDragging.value = true;
  e.dataTransfer.dropEffect = "copy";
};

const onOcrImageDrop = async (e) => {
  e.preventDefault();
  isDragging.value = false;

  const files = Array.from(e.dataTransfer.files).filter(
    (file) => file.type.startsWith("image/") || file.type === "application/pdf"
  );

  if (files.length > 0) {
    await processOcrImage(files[0]);
  }
};

const onOcrImageChange = async (e) => {
  const files = Array.from(e.target.files).filter(
    (file) => file.type.startsWith("image/") || file.type === "application/pdf"
  );

  if (files.length > 0) {
    await processOcrImage(files[0]);
  }
  e.target.value = null;
};

const processOcrImage = async (file) => {
  ocrImage.value = {
    file: file,
    name: file.name,
    size: file.size,
    preview: URL.createObjectURL(file),
    type: file.type,
  };
  extractedText.value = "";
  ocrConfidence.value = null;
};

const clearOcrImage = () => {
  if (ocrImage.value) {
    URL.revokeObjectURL(ocrImage.value.preview);
  }
  ocrImage.value = null;
  extractedText.value = "";
  ocrConfidence.value = null;
};

const extractText = async () => {
  if (!ocrImage.value) return;

  ocrProcessing.value = true;
  extractedText.value = "";

  try {
    // For PDF files, we'd need to convert to images first
    // For now, we'll handle only images
    if (ocrImage.value.type === "application/pdf") {
      extractedText.value =
        "PDF OCR requires additional processing. Please use an image file.";
      ocrProcessing.value = false;
      return;
    }

    // Configure Tesseract options
    const options = {
      logger: (m) => console.log(m),
      lang: ocrLanguage.value,
    };

    // Adjust based on accuracy setting
    if (ocrAccuracy.value === "fast") {
      options.workerParameters = {
        tessedit_pageseg_mode: Tesseract.PSM.SINGLE_BLOCK,
      };
    } else if (ocrAccuracy.value === "best") {
      options.workerParameters = {
        tessedit_pageseg_mode: Tesseract.PSM.AUTO,
        tessedit_char_whitelist:
          "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789.,!?@#$%&*()-_=+[]{};:'\"|\\/<> ",
      };
    }

    const result = await Tesseract.recognize(
      ocrImage.value.preview,
      ocrLanguage.value,
      options
    );

    extractedText.value = result.data.text;
    ocrConfidence.value = Math.round(result.data.confidence);

    showToastMessage(`Text extracted with ${ocrConfidence.value}% confidence`);
  } catch (error) {
    console.error("OCR Error:", error);
    extractedText.value = "Error extracting text. Please try again with a clearer image.";
    showToastMessage("Error extracting text");
  } finally {
    ocrProcessing.value = false;
  }
};

const copyOcrText = async () => {
  if (!extractedText.value) return;

  try {
    await navigator.clipboard.writeText(extractedText.value);
    showToastMessage("Text copied to clipboard!");
  } catch (err) {
    // Fallback for older browsers
    const textArea = document.createElement("textarea");
    textArea.value = extractedText.value;
    document.body.appendChild(textArea);
    textArea.select();
    document.execCommand("copy");
    document.body.removeChild(textArea);
    showToastMessage("Text copied to clipboard!");
  }
};

const downloadText = () => {
  if (!extractedText.value) return;

  const blob = new Blob([extractedText.value], { type: "text/plain" });
  const url = URL.createObjectURL(blob);
  const a = document.createElement("a");
  a.href = url;
  a.download = `extracted-text-${Date.now()}.txt`;
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  URL.revokeObjectURL(url);

  showToastMessage("Text downloaded!");
};

const clearExtractedText = () => {
  extractedText.value = "";
  ocrConfidence.value = null;
};

// Text to Image Functions
const generateImageFromText = async () => {
  if (!textToGenerate.value.trim()) return;

  generating.value = true;

  try {
    // Create canvas
    const canvas = document.createElement("canvas");
    const ctx = canvas.getContext("2d");

    // Set canvas dimensions
    canvas.width = parseInt(imageWidth.value);
    canvas.height = parseInt(imageHeight.value);

    // Clear canvas
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    // Apply background based on style
    await applyBackground(ctx, canvas);

    // Apply shape mask if needed
    if (selectedShape.value !== "rectangle") {
      applyShapeMask(ctx, canvas);
    }

    // Draw text
    drawText(ctx, canvas);

    // Apply effects
    if (addBorder.value) {
      applyBorder(ctx, canvas);
    }

    // Convert to desired format
    let mimeType, quality;

    switch (outputFormat.value) {
      case "jpeg":
        mimeType = "image/jpeg";
        quality = 0.9;
        break;
      case "webp":
        mimeType = "image/webp";
        quality = 0.8;
        break;
      case "svg":
        // For SVG, we'll create a different output
        generateSVGImage(canvas);
        return;
      default:
        // png
        mimeType = "image/png";
        quality = 1;
    }

    // Convert canvas to blob
    canvas.toBlob(
      async (blob) => {
        const reader = new FileReader();
        reader.onload = (e) => {
          const imageName = `generated-${Date.now()}.${outputFormat.value}`;

          generatedImage.value = {
            name: imageName,
            dataUrl: e.target.result,
            size: blob.size,
            width: canvas.width,
            height: canvas.height,
            format: outputFormat.value,
            blob: blob,
          };

          // Add to gallery
          generatedImages.value.push({ ...generatedImage.value });

          showToastMessage("Image generated successfully!");
          generating.value = false;
        };
        reader.readAsDataURL(blob);
      },
      mimeType,
      quality
    );
  } catch (error) {
    console.error("Image generation error:", error);
    showToastMessage("Error generating image");
    generating.value = false;
  }
};

const applyBackground = (ctx, canvas) => {
  const width = canvas.width;
  const height = canvas.height;

  // For transparent background
  if (transparentBg.value) {
    // Create checkerboard pattern for transparency preview
    const patternSize = 20;
    const patternCanvas = document.createElement("canvas");
    const patternCtx = patternCanvas.getContext("2d");
    patternCanvas.width = patternSize * 2;
    patternCanvas.height = patternSize * 2;

    patternCtx.fillStyle = "#e5e7eb";
    patternCtx.fillRect(0, 0, patternSize * 2, patternSize * 2);
    patternCtx.fillStyle = "#d1d5db";
    patternCtx.fillRect(0, 0, patternSize, patternSize);
    patternCtx.fillRect(patternSize, patternSize, patternSize, patternSize);

    const pattern = ctx.createPattern(patternCanvas, "repeat");
    ctx.fillStyle = pattern;
    ctx.fillRect(0, 0, width, height);
    return;
  }

  // Apply selected style
  switch (selectedStyle.value) {
    case "gradient":
      // Create gradient
      const gradient = ctx.createLinearGradient(0, 0, width, height);
      const colors = getGradientColors(selectedColor.value);
      gradient.addColorStop(0, colors[0]);
      gradient.addColorStop(1, colors[1]);
      ctx.fillStyle = gradient;
      ctx.fillRect(0, 0, width, height);
      break;

    case "solid":
      ctx.fillStyle = getColorValue(selectedColor.value);
      ctx.fillRect(0, 0, width, height);
      break;

    case "pattern":
      // Create pattern
      ctx.fillStyle = "#ffffff";
      ctx.fillRect(0, 0, width, height);

      // Draw pattern
      const patternSize = 40;
      ctx.fillStyle = getColorValue(selectedColor.value);
      for (let x = 0; x < width; x += patternSize * 2) {
        for (let y = 0; y < height; y += patternSize * 2) {
          ctx.beginPath();
          ctx.arc(x, y, patternSize / 4, 0, Math.PI * 2);
          ctx.fill();
          ctx.beginPath();
          ctx.arc(x + patternSize, y + patternSize, patternSize / 4, 0, Math.PI * 2);
          ctx.fill();
        }
      }
      break;

    case "minimal":
      ctx.fillStyle = "#ffffff";
      ctx.fillRect(0, 0, width, height);
      ctx.strokeStyle = getColorValue(selectedColor.value);
      ctx.lineWidth = 2;
      ctx.strokeRect(20, 20, width - 40, height - 40);
      break;

    case "modern":
      // Modern gradient with multiple stops
      const modernGradient = ctx.createLinearGradient(0, 0, width, 0);
      modernGradient.addColorStop(0, "#667eea");
      modernGradient.addColorStop(0.5, "#764ba2");
      modernGradient.addColorStop(1, "#f093fb");
      ctx.fillStyle = modernGradient;
      ctx.fillRect(0, 0, width, height);
      break;

    case "vintage":
      ctx.fillStyle = "#f3e5d8";
      ctx.fillRect(0, 0, width, height);

      // Add vintage texture
      ctx.globalAlpha = 0.1;
      for (let i = 0; i < 1000; i++) {
        const x = Math.random() * width;
        const y = Math.random() * height;
        const radius = Math.random() * 3;
        ctx.beginPath();
        ctx.arc(x, y, radius, 0, Math.PI * 2);
        ctx.fillStyle = "#8b4513";
        ctx.fill();
      }
      ctx.globalAlpha = 1;
      break;
  }
};

const getGradientColors = (color) => {
  const colorMap = {
    "blue-500": ["#3b82f6", "#1d4ed8"],
    "purple-500": ["#8b5cf6", "#7c3aed"],
    "pink-500": ["#ec4899", "#db2777"],
    "red-500": ["#ef4444", "#dc2626"],
    "orange-500": ["#f97316", "#ea580c"],
    "yellow-500": ["#eab308", "#ca8a04"],
    "green-500": ["#22c55e", "#16a34a"],
    "teal-500": ["#14b8a6", "#0d9488"],
    "gray-500": ["#6b7280", "#4b5563"],
    black: ["#000000", "#1f2937"],
  };
  return colorMap[color] || ["#3b82f6", "#1d4ed8"];
};

const getColorValue = (color) => {
  const colorMap = {
    "blue-500": "#3b82f6",
    "purple-500": "#8b5cf6",
    "pink-500": "#ec4899",
    "red-500": "#ef4444",
    "orange-500": "#f97316",
    "yellow-500": "#eab308",
    "green-500": "#22c55e",
    "teal-500": "#14b8a6",
    "gray-500": "#6b7280",
    black: "#000000",
  };
  return colorMap[color] || "#3b82f6";
};

const applyShapeMask = (ctx, canvas) => {
  const width = canvas.width;
  const height = canvas.height;

  ctx.save();
  ctx.beginPath();

  switch (selectedShape.value) {
    case "circle":
      ctx.arc(width / 2, height / 2, Math.min(width, height) / 2, 0, Math.PI * 2);
      break;

    case "rounded":
      const radius = 40;
      ctx.moveTo(radius, 0);
      ctx.lineTo(width - radius, 0);
      ctx.quadraticCurveTo(width, 0, width, radius);
      ctx.lineTo(width, height - radius);
      ctx.quadraticCurveTo(width, height, width - radius, height);
      ctx.lineTo(radius, height);
      ctx.quadraticCurveTo(0, height, 0, height - radius);
      ctx.lineTo(0, radius);
      ctx.quadraticCurveTo(0, 0, radius, 0);
      break;

    case "triangle":
      ctx.moveTo(width / 2, 0);
      ctx.lineTo(width, height);
      ctx.lineTo(0, height);
      ctx.closePath();
      break;

    case "hexagon":
      const sideLength = Math.min(width, height) / 2;
      const centerX = width / 2;
      const centerY = height / 2;

      for (let i = 0; i < 6; i++) {
        const angle = (Math.PI / 3) * i;
        const x = centerX + sideLength * Math.cos(angle);
        const y = centerY + sideLength * Math.sin(angle);

        if (i === 0) {
          ctx.moveTo(x, y);
        } else {
          ctx.lineTo(x, y);
        }
      }
      ctx.closePath();
      break;

    case "star":
      const spikes = 5;
      const outerRadius = Math.min(width, height) / 2;
      const innerRadius = outerRadius / 2;
      const starCenterX = width / 2;
      const starCenterY = height / 2;

      for (let i = 0; i < spikes * 2; i++) {
        const radius = i % 2 === 0 ? outerRadius : innerRadius;
        const angle = (Math.PI / spikes) * i;
        const x = starCenterX + radius * Math.sin(angle);
        const y = starCenterY + radius * Math.cos(angle);

        if (i === 0) {
          ctx.moveTo(x, y);
        } else {
          ctx.lineTo(x, y);
        }
      }
      ctx.closePath();
      break;
  }

  ctx.clip();

  // Redraw background within clip
  applyBackground(ctx, canvas);

  ctx.restore();
};

const drawText = (ctx, canvas) => {
  const width = canvas.width;
  const height = canvas.height;
  const text = textToGenerate.value;

  // Configure font
  const fontSize = Math.min(width, height) / 10;
  let fontFamily = "Arial, sans-serif";

  switch (selectedFont.value) {
    case "serif":
      fontFamily = "Georgia, serif";
      break;
    case "mono":
      fontFamily = "monospace";
      break;
    case "cursive":
      fontFamily = "cursive";
      break;
    case "fantasy":
      fontFamily = "fantasy";
      break;
    case "bold":
      fontFamily = "Arial Black, sans-serif";
      break;
  }

  ctx.font = `${fontSize}px ${fontFamily}`;
  ctx.textAlign = "center";
  ctx.textBaseline = "middle";

  // Calculate text position
  const lines = text.split("\n");
  const lineHeight = fontSize * 1.2;
  const totalHeight = lines.length * lineHeight;
  const startY = (height - totalHeight) / 2 + fontSize / 2;

  // Apply text effects
  if (addShadow.value) {
    ctx.shadowColor = "rgba(0, 0, 0, 0.3)";
    ctx.shadowBlur = 10;
    ctx.shadowOffsetX = 2;
    ctx.shadowOffsetY = 2;
  }

  if (addGlow.value) {
    ctx.shadowColor = getColorValue(selectedColor.value);
    ctx.shadowBlur = 20;
  }

  // Draw each line
  lines.forEach((line, index) => {
    const y = startY + index * lineHeight;

    // Draw text outline if border is enabled
    if (addBorder.value) {
      ctx.strokeStyle = "#ffffff";
      ctx.lineWidth = 4;
      ctx.strokeText(line, width / 2, y);
    }

    // Draw main text
    ctx.fillStyle =
      selectedStyle.value === "minimal" || selectedStyle.value === "pattern"
        ? getColorValue(selectedColor.value)
        : "#ffffff";

    ctx.fillText(line, width / 2, y);

    // Reset shadow for next operations
    ctx.shadowColor = "transparent";
    ctx.shadowBlur = 0;
    ctx.shadowOffsetX = 0;
    ctx.shadowOffsetY = 0;
  });
};

const applyBorder = (ctx, canvas) => {
  const width = canvas.width;
  const height = canvas.height;

  ctx.strokeStyle = getColorValue(selectedColor.value);
  ctx.lineWidth = 10;

  if (selectedShape.value === "circle") {
    ctx.beginPath();
    ctx.arc(width / 2, height / 2, Math.min(width, height) / 2 - 5, 0, Math.PI * 2);
    ctx.stroke();
  } else if (selectedShape.value === "rounded") {
    const radius = 35;
    ctx.beginPath();
    ctx.moveTo(radius + 5, 5);
    ctx.lineTo(width - radius - 5, 5);
    ctx.quadraticCurveTo(width - 5, 5, width - 5, radius + 5);
    ctx.lineTo(width - 5, height - radius - 5);
    ctx.quadraticCurveTo(width - 5, height - 5, width - radius - 5, height - 5);
    ctx.lineTo(radius + 5, height - 5);
    ctx.quadraticCurveTo(5, height - 5, 5, height - radius - 5);
    ctx.lineTo(5, radius + 5);
    ctx.quadraticCurveTo(5, 5, radius + 5, 5);
    ctx.closePath();
    ctx.stroke();
  } else {
    ctx.strokeRect(5, 5, width - 10, height - 10);
  }
};

const generateSVGImage = (canvas) => {
  const width = canvas.width;
  const height = canvas.height;
  const text = textToGenerate.value;

  // Create SVG string
  let svgContent = `<?xml version="1.0" encoding="UTF-8"?>
<svg width="${width}" height="${height}" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" style="stop-color:#3b82f6;stop-opacity:1" />
      <stop offset="100%" style="stop-color:#1d4ed8;stop-opacity:1" />
    </linearGradient>
  </defs>`;

  // Add background
  if (transparentBg.value) {
    svgContent += `<rect width="100%" height="100%" fill="url(#pattern)" />`;
  } else if (selectedStyle.value === "gradient") {
    svgContent += `<rect width="100%" height="100%" fill="url(#gradient)" />`;
  } else {
    svgContent += `<rect width="100%" height="100%" fill="${getColorValue(
      selectedColor.value
    )}" />`;
  }

  // Add text
  const fontSize = Math.min(width, height) / 10;
  svgContent += `
  <text x="50%" y="50%" 
        font-family="Arial" 
        font-size="${fontSize}" 
        fill="#ffffff" 
        text-anchor="middle" 
        dominant-baseline="middle">
    ${text}
  </text>
</svg>`;

  const blob = new Blob([svgContent], { type: "image/svg+xml" });
  const reader = new FileReader();
  reader.onload = (e) => {
    const imageName = `generated-${Date.now()}.svg`;

    generatedImage.value = {
      name: imageName,
      dataUrl: e.target.result,
      size: blob.size,
      width: width,
      height: height,
      format: "svg",
      blob: blob,
    };

    generatedImages.value.push({ ...generatedImage.value });
    showToastMessage("SVG image generated!");
    generating.value = false;
  };
  reader.readAsDataURL(blob);
};

const downloadGeneratedImage = () => {
  if (!generatedImage.value) return;

  const url = generatedImage.value.dataUrl;
  const a = document.createElement("a");
  a.href = url;
  a.download = generatedImage.value.name;
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);

  showToastMessage("Image downloaded!");
};

const copyImageToClipboard = async () => {
  if (!generatedImage.value) return;

  try {
    // Convert data URL to blob
    const response = await fetch(generatedImage.value.dataUrl);
    const blob = await response.blob();

    await navigator.clipboard.write([
      new ClipboardItem({
        [blob.type]: blob,
      }),
    ]);

    showToastMessage("Image copied to clipboard!");
  } catch (err) {
    console.error("Failed to copy image:", err);
    showToastMessage("Copy failed. Try downloading instead.");
  }
};

const clearGeneratedImage = () => {
  generatedImage.value = null;
};

const setAsCurrentImage = (image) => {
  generatedImage.value = image;
};

const clearGallery = () => {
  generatedImages.value = [];
};

const regenerateWithStyle = (style) => {
  selectedStyle.value = style;
  setTimeout(() => {
    generateImageFromText();
  }, 100);
};

// Install required packages
// npm install tesseract.js
</script>

<style>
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

.bg-checkerboard {
  background-image: linear-gradient(45deg, #e5e7eb 25%, transparent 25%),
    linear-gradient(-45deg, #e5e7eb 25%, transparent 25%),
    linear-gradient(45deg, transparent 75%, #e5e7eb 75%),
    linear-gradient(-45deg, transparent 75%, #e5e7eb 75%);
  background-size: 20px 20px;
  background-position: 0 0, 0 10px, 10px -10px, -10px 0px;
}

.clip-hexagon {
  clip-path: polygon(25% 0%, 75% 0%, 100% 50%, 75% 100%, 25% 100%, 0% 50%);
}

.clip-star {
  clip-path: polygon(
    50% 0%,
    61% 35%,
    98% 35%,
    68% 57%,
    79% 91%,
    50% 70%,
    21% 91%,
    32% 57%,
    2% 35%,
    39% 35%
  );
}

/* Color classes for Tailwind */
.bg-blue-500 {
  background-color: #3b82f6;
}
.bg-purple-500 {
  background-color: #8b5cf6;
}
.bg-pink-500 {
  background-color: #ec4899;
}
.bg-red-500 {
  background-color: #ef4444;
}
.bg-orange-500 {
  background-color: #f97316;
}
.bg-yellow-500 {
  background-color: #eab308;
}
.bg-green-500 {
  background-color: #22c55e;
}
.bg-teal-500 {
  background-color: #14b8a6;
}
.bg-gray-500 {
  background-color: #6b7280;
}
.bg-black {
  background-color: #000000;
}
</style>
