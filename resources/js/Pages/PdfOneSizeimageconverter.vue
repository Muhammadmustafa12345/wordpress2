<template>
  <div class="p-6 max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Batch Image Cropper & Resizer</h1>

    <!-- Upload Area -->
    <div
      class="border-2 border-dashed border-gray-400 rounded-xl p-10 mb-6 text-center cursor-pointer hover:bg-gray-50 transition"
      @dragover.prevent="onDragOver"
      @drop.prevent="onImageDrop"
      @click="openImagePicker"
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
        <svg
          class="w-16 h-16 mx-auto mb-4 text-gray-400"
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
        <p class="text-lg font-medium">Drop images here or click to upload</p>
        <p class="text-sm mt-2">Crop, resize, and export all images to ZIP</p>
      </div>
    </div>

    <!-- Processing Controls -->
    <div v-if="images.length > 0" class="mb-8">
      <div class="flex flex-wrap gap-4 mb-6">
        <button
          @click="selectAllImages"
          class="px-4 py-2 bg-blue-100 text-blue-600 rounded hover:bg-blue-200"
        >
          Select All ({{ images.length }})
        </button>
        <button
          @click="deselectAllImages"
          class="px-4 py-2 bg-gray-100 text-gray-600 rounded hover:bg-gray-200"
        >
          Deselect All
        </button>
        <button
          @click="applyToAllSelected"
          :disabled="selectedImages.length === 0"
          class="px-4 py-2 bg-green-100 text-green-600 rounded hover:bg-green-200 disabled:opacity-50"
        >
          Apply Settings to {{ selectedImages.length }} Selected
        </button>
        <button
          @click="clearAllImages"
          class="px-4 py-2 bg-red-100 text-red-600 rounded hover:bg-red-200"
        >
          Clear All
        </button>
      </div>

      <!-- Target Size Settings -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Target Dimensions -->
        <div class="p-4 border rounded-lg">
          <label class="block mb-2 font-medium">Target Size (px)</label>
          <div class="grid grid-cols-2 gap-2">
            <div>
              <label class="text-sm">Width</label>
              <input
                v-model.number="targetWidth"
                type="number"
                min="1"
                max="10000"
                class="w-full p-2 border rounded"
              />
            </div>
            <div>
              <label class="text-sm">Height</label>
              <input
                v-model.number="targetHeight"
                type="number"
                min="1"
                max="10000"
                class="w-full p-2 border rounded"
              />
            </div>
          </div>
          <div class="flex gap-2 mt-2">
            <button @click="setSize(800, 600)" class="text-xs px-2 py-1 border rounded">
              800×600
            </button>
            <button @click="setSize(1920, 1080)" class="text-xs px-2 py-1 border rounded">
              1920×1080
            </button>
            <button @click="setSize(1080, 1080)" class="text-xs px-2 py-1 border rounded">
              1080×1080
            </button>
          </div>
        </div>

        <!-- Fit Mode -->
        <div class="p-4 border rounded-lg">
          <label class="block mb-2 font-medium">Fit Mode</label>
          <select v-model="fitMode" class="w-full p-2 border rounded">
            <option value="cover">Cover (Crop to fill)</option>
            <option value="contain">Contain (Fit inside)</option>
            <option value="fill">Fill (Stretch)</option>
            <option value="crop">Custom Crop</option>
          </select>
          <div class="mt-2 space-y-1">
            <label class="flex items-center">
              <input v-model="maintainAspectRatio" type="checkbox" class="mr-2" />
              <span class="text-sm">Maintain Aspect Ratio</span>
            </label>
            <label class="flex items-center">
              <input v-model="upscaleSmallImages" type="checkbox" class="mr-2" />
              <span class="text-sm">Upscale Small Images</span>
            </label>
          </div>
        </div>

        <!-- Output Format -->
        <div class="p-4 border rounded-lg">
          <label class="block mb-2 font-medium">Output Format</label>
          <select v-model="outputFormat" class="w-full p-2 border rounded">
            <option value="png">PNG (Lossless)</option>
            <option value="jpeg">JPEG (Compressed)</option>
            <option value="webp">WebP (Modern)</option>
            <option value="original">Original Format</option>
          </select>

          <div v-if="outputFormat === 'jpeg'" class="mt-2">
            <label class="block text-sm mb-1">Quality: {{ jpegQuality }}%</label>
            <input
              v-model.number="jpegQuality"
              type="range"
              min="10"
              max="100"
              class="w-full"
            />
          </div>

          <div v-if="outputFormat === 'webp'" class="mt-2">
            <label class="block text-sm mb-1">Quality: {{ webpQuality }}%</label>
            <input
              v-model.number="webpQuality"
              type="range"
              min="10"
              max="100"
              class="w-full"
            />
          </div>
        </div>

        <!-- Batch Actions -->
        <div class="p-4 border rounded-lg">
          <label class="block mb-2 font-medium">Batch Actions</label>
          <div class="space-y-2">
            <button
              @click="previewAllProcessed"
              :disabled="selectedImages.length === 0"
              class="w-full px-3 py-2 bg-blue-500 text-white text-sm rounded hover:bg-blue-600 disabled:opacity-50"
            >
              Preview All Processed
            </button>
            <button
              @click="processAllSelected"
              :disabled="selectedImages.length === 0 || processing"
              class="w-full px-3 py-2 bg-green-500 text-white text-sm rounded hover:bg-green-600 disabled:opacity-50"
            >
              Process {{ selectedImages.length }} Images
            </button>
            <button
              @click="exportToZip"
              :disabled="processedImages.length === 0 || processing"
              class="w-full px-3 py-2 bg-purple-500 text-white text-sm rounded hover:bg-purple-600 disabled:opacity-50"
            >
              Export {{ processedImages.length }} to ZIP
            </button>
          </div>
        </div>
      </div>

      <!-- Images Grid -->
      <div class="mb-8">
        <h3 class="text-xl font-semibold mb-4">
          Images ({{ images.length }} total, {{ selectedImages.length }} selected)
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
          <div
            v-for="(image, index) in images"
            :key="index"
            class="border rounded-lg overflow-hidden hover:shadow-lg transition"
            :class="{
              'ring-2 ring-blue-500': image.selected,
              'ring-2 ring-green-500': image.processed,
            }"
          >
            <!-- Image Header -->
            <div class="p-3 bg-gray-50 border-b flex justify-between items-center">
              <div class="flex items-center">
                <input type="checkbox" v-model="image.selected" class="mr-2" />
                <span class="font-medium text-sm">#{{ index + 1 }}</span>
              </div>
              <div class="flex gap-1">
                <span class="text-xs px-2 py-1 bg-gray-200 rounded">
                  {{ image.width }}×{{ image.height }}
                </span>
              </div>
            </div>

            <!-- Image Preview -->
            <div class="relative">
              <img
                :src="image.preview"
                class="w-full h-48 object-contain bg-gray-100 cursor-pointer"
                @click="openImageEditor(index)"
              />

              <!-- Original dimensions -->
              <div
                class="absolute bottom-2 left-2 bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded"
              >
                {{ image.width }}×{{ image.height }}
              </div>

              <!-- Processed indicator -->
              <div
                v-if="image.processed"
                class="absolute top-2 right-2 bg-green-500 text-white text-xs px-2 py-1 rounded"
              >
                ✓ Processed
              </div>

              <!-- Crop overlay -->
              <div
                v-if="image.cropArea && image.editing"
                class="absolute inset-0 border-2 border-yellow-400 border-dashed pointer-events-none"
                :style="{
                  left: image.cropArea.x + '%',
                  top: image.cropArea.y + '%',
                  width: image.cropArea.width + '%',
                  height: image.cropArea.height + '%',
                }"
              >
                <div
                  class="absolute -top-1 -left-1 w-3 h-3 bg-yellow-400 rounded-full"
                ></div>
                <div
                  class="absolute -top-1 -right-1 w-3 h-3 bg-yellow-400 rounded-full"
                ></div>
                <div
                  class="absolute -bottom-1 -left-1 w-3 h-3 bg-yellow-400 rounded-full"
                ></div>
                <div
                  class="absolute -bottom-1 -right-1 w-3 h-3 bg-yellow-400 rounded-full"
                ></div>
              </div>
            </div>

            <!-- Image Info -->
            <div class="p-3">
              <p class="text-xs font-medium truncate mb-1">{{ image.name }}</p>
              <div class="flex justify-between text-xs text-gray-500">
                <span>{{ formatFileSize(image.size) }}</span>
                <span>{{ image.type }}</span>
              </div>

              <!-- Quick Actions -->
              <div class="flex gap-1 mt-2">
                <button
                  @click="toggleSelectImage(index)"
                  class="flex-1 px-2 py-1 text-xs border rounded hover:bg-gray-100"
                >
                  {{ image.selected ? "Deselect" : "Select" }}
                </button>
                <button
                  @click="removeImage(index)"
                  class="px-2 py-1 text-xs border rounded hover:bg-red-50 text-red-600"
                >
                  Remove
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Progress Section -->
    <div v-if="processing" class="mb-8 p-6 bg-blue-50 border border-blue-200 rounded-lg">
      <div class="flex justify-between mb-2">
        <span class="font-medium">Processing Images...</span>
        <span>{{ progress }}%</span>
      </div>
      <div class="w-full bg-gray-200 rounded-full h-4 mb-4">
        <div
          class="bg-green-600 h-4 rounded-full transition-all duration-300"
          :style="{ width: progress + '%' }"
        ></div>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
        <div class="p-3 bg-white rounded border">
          <p class="text-gray-500">Total</p>
          <p class="text-xl font-bold">{{ processingStats.total }}</p>
        </div>
        <div class="p-3 bg-white rounded border">
          <p class="text-gray-500">Processed</p>
          <p class="text-xl font-bold">{{ processingStats.processed }}</p>
        </div>
        <div class="p-3 bg-white rounded border">
          <p class="text-gray-500">Remaining</p>
          <p class="text-xl font-bold">{{ processingStats.remaining }}</p>
        </div>
        <div class="p-3 bg-white rounded border">
          <p class="text-gray-500">Current</p>
          <p class="text-xl font-bold">{{ processingStats.currentName }}</p>
        </div>
      </div>
    </div>

    <!-- Processed Images Preview -->
    <div v-if="processedImages.length > 0" class="mb-8">
      <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-semibold">
          Processed Images ({{ processedImages.length }})
        </h3>
        <div class="flex gap-2">
          <button
            @click="clearProcessed"
            class="px-4 py-2 bg-gray-100 text-gray-600 rounded hover:bg-gray-200"
          >
            Clear Processed
          </button>
          <button
            @click="exportToZip"
            :disabled="processing"
            class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700"
          >
            <svg
              class="w-4 h-4 inline mr-2"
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
            Export to ZIP
          </button>
        </div>
      </div>

      <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
        <div
          v-for="(image, index) in processedImages.slice(0, 24)"
          :key="'processed-' + index"
          class="border rounded-lg overflow-hidden hover:shadow-lg transition"
        >
          <img :src="image.dataUrl" class="w-full h-32 object-cover" />
          <div class="p-2">
            <p class="text-xs font-medium truncate">{{ image.name }}</p>
            <div class="flex justify-between text-xs text-gray-500">
              <span>{{ image.width }}×{{ image.height }}</span>
              <span>{{ formatFileSize(image.size) }}</span>
            </div>
          </div>
        </div>
      </div>

      <p v-if="processedImages.length > 24" class="text-center text-gray-500 mt-4">
        + {{ processedImages.length - 24 }} more processed images
      </p>
    </div>

    <!-- Image Editor Modal -->
    <div
      v-if="editingImageIndex !== null"
      class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 p-4"
    >
      <div class="bg-white rounded-xl w-full max-w-6xl h-5/6 flex flex-col">
        <div class="flex justify-between items-center p-4 border-b">
          <h3 class="text-xl font-semibold">Image Editor</h3>
          <button @click="closeImageEditor" class="p-2 hover:bg-gray-100 rounded">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M6 18L18 6M6 6l12 12"
              />
            </svg>
          </button>
        </div>

        <div class="flex-1 flex overflow-hidden">
          <!-- Editor Sidebar -->
          <div class="w-80 border-r p-4 overflow-y-auto">
            <h4 class="font-medium mb-4">Edit Settings</h4>

            <div class="space-y-4">
              <!-- Crop Controls -->
              <div>
                <label class="block text-sm font-medium mb-2">Crop Area</label>
                <div class="grid grid-cols-2 gap-2">
                  <div>
                    <label class="text-xs">X (%)</label>
                    <input
                      v-model.number="cropControls.x"
                      type="range"
                      min="0"
                      max="100"
                      class="w-full"
                    />
                  </div>
                  <div>
                    <label class="text-xs">Y (%)</label>
                    <input
                      v-model.number="cropControls.y"
                      type="range"
                      min="0"
                      max="100"
                      class="w-full"
                    />
                  </div>
                  <div>
                    <label class="text-xs">Width (%)</label>
                    <input
                      v-model.number="cropControls.width"
                      type="range"
                      min="1"
                      max="100"
                      class="w-full"
                    />
                  </div>
                  <div>
                    <label class="text-xs">Height (%)</label>
                    <input
                      v-model.number="cropControls.height"
                      type="range"
                      min="1"
                      max="100"
                      class="w-full"
                    />
                  </div>
                </div>
                <div class="flex gap-2 mt-2">
                  <button @click="resetCrop" class="text-xs px-2 py-1 border rounded">
                    Reset Crop
                  </button>
                  <button
                    @click="cropToSelection"
                    class="text-xs px-2 py-1 border rounded"
                  >
                    Apply Crop
                  </button>
                </div>
              </div>

              <!-- Resize Controls -->
              <div>
                <label class="block text-sm font-medium mb-2">Resize</label>
                <div class="grid grid-cols-2 gap-2">
                  <div>
                    <label class="text-xs">Width</label>
                    <input
                      v-model.number="resizeControls.width"
                      type="number"
                      min="1"
                      class="w-full p-1 border rounded"
                    />
                  </div>
                  <div>
                    <label class="text-xs">Height</label>
                    <input
                      v-model.number="resizeControls.height"
                      type="number"
                      min="1"
                      class="w-full p-1 border rounded"
                    />
                  </div>
                </div>
                <div class="flex gap-2 mt-2">
                  <button
                    @click="resizeToTarget"
                    class="text-xs px-2 py-1 border rounded"
                  >
                    Resize to Target
                  </button>
                  <button @click="resizeToHalf" class="text-xs px-2 py-1 border rounded">
                    Half Size
                  </button>
                </div>
              </div>

              <!-- Rotation -->
              <div>
                <label class="block text-sm font-medium mb-2"
                  >Rotation: {{ rotationControls.angle }}°</label
                >
                <input
                  v-model.number="rotationControls.angle"
                  type="range"
                  min="-180"
                  max="180"
                  class="w-full"
                />
                <div class="flex gap-2 mt-2">
                  <button @click="rotate(-90)" class="text-xs px-2 py-1 border rounded">
                    ↺ -90°
                  </button>
                  <button @click="rotate(90)" class="text-xs px-2 py-1 border rounded">
                    ↻ 90°
                  </button>
                  <button @click="rotate(180)" class="text-xs px-2 py-1 border rounded">
                    180°
                  </button>
                </div>
              </div>

              <!-- Flip -->
              <div>
                <label class="block text-sm font-medium mb-2">Flip</label>
                <div class="flex gap-2">
                  <button
                    @click="flipHorizontal"
                    class="flex-1 px-2 py-1 border rounded text-xs"
                  >
                    Flip Horizontal
                  </button>
                  <button
                    @click="flipVertical"
                    class="flex-1 px-2 py-1 border rounded text-xs"
                  >
                    Flip Vertical
                  </button>
                </div>
              </div>

              <!-- Apply to Current -->
              <div class="pt-4 border-t">
                <button
                  @click="applyToCurrentImage"
                  class="w-full px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700"
                >
                  Apply to Current Image
                </button>
              </div>
            </div>
          </div>

          <!-- Image Preview Area -->
          <div class="flex-1 p-4 overflow-auto">
            <div class="relative inline-block">
              <canvas
                ref="editorCanvas"
                class="max-w-full max-h-[70vh] border rounded"
              ></canvas>

              <!-- Crop overlay -->
              <div
                v-if="cropControls.width > 0 && cropControls.height > 0"
                class="absolute border-2 border-yellow-400 border-dashed pointer-events-none"
                :style="{
                  left: cropControls.x + '%',
                  top: cropControls.y + '%',
                  width: cropControls.width + '%',
                  height: cropControls.height + '%',
                }"
              >
                <div
                  class="absolute -top-1 -left-1 w-3 h-3 bg-yellow-400 rounded-full"
                ></div>
                <div
                  class="absolute -top-1 -right-1 w-3 h-3 bg-yellow-400 rounded-full"
                ></div>
                <div
                  class="absolute -bottom-1 -left-1 w-3 h-3 bg-yellow-400 rounded-full"
                ></div>
                <div
                  class="absolute -bottom-1 -right-1 w-3 h-3 bg-yellow-400 rounded-full"
                ></div>
              </div>

              <!-- Dimensions overlay -->
              <div
                class="absolute bottom-2 left-2 bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded"
              >
                {{ currentImageDimensions.width }} × {{ currentImageDimensions.height }}
              </div>
            </div>
          </div>
        </div>

        <div class="p-4 border-t flex justify-between">
          <div>
            <span class="text-sm text-gray-600">
              Original: {{ images[editingImageIndex].width }}×{{
                images[editingImageIndex].height
              }}
            </span>
          </div>
          <div class="flex gap-2">
            <button
              @click="closeImageEditor"
              class="px-4 py-2 border rounded hover:bg-gray-50"
            >
              Cancel
            </button>
            <button
              @click="saveAndProcessCurrent"
              class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
            >
              Save & Process
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Export Results -->
    <div
      v-if="exportResult"
      class="mt-8 p-6 bg-green-50 border border-green-200 rounded-lg"
    >
      <div class="text-center">
        <div class="text-4xl mb-4">🎉</div>
        <h3 class="text-2xl font-bold text-green-700 mb-2">Export Complete!</h3>
        <p class="text-gray-600 mb-4">
          Successfully exported {{ exportResult.count }} images to ZIP file
        </p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
          <div class="p-3 bg-white rounded border">
            <p class="text-gray-500">Images</p>
            <p class="text-xl font-bold">{{ exportResult.count }}</p>
          </div>
          <div class="p-3 bg-white rounded border">
            <p class="text-gray-500">Total Size</p>
            <p class="text-xl font-bold">{{ exportResult.totalSize }}</p>
          </div>
          <div class="p-3 bg-white rounded border">
            <p class="text-gray-500">Format</p>
            <p class="text-xl font-bold uppercase">{{ exportResult.format }}</p>
          </div>
          <div class="p-3 bg-white rounded border">
            <p class="text-gray-500">Dimensions</p>
            <p class="text-xl font-bold">{{ targetWidth }}×{{ targetHeight }}</p>
          </div>
        </div>
        <a
          :href="exportResult.downloadUrl"
          :download="exportResult.filename"
          class="inline-block px-8 py-3 bg-green-600 text-white text-lg font-semibold rounded-lg hover:bg-green-700 transition shadow-lg"
        >
          📥 Download ZIP File
        </a>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, watch, nextTick } from "vue";
import JSZip from "jszip";
import { saveAs } from "file-saver";

// State
const images = ref([]);
const selectedImages = ref([]);
const processedImages = ref([]);
const processing = ref(false);
const progress = ref(0);
const editingImageIndex = ref(null);
const imageInput = ref(null);
const editorCanvas = ref(null);
const exportResult = ref(null);

// Settings
const targetWidth = ref(800);
const targetHeight = ref(600);
const fitMode = ref("cover");
const maintainAspectRatio = ref(true);
const upscaleSmallImages = ref(false);
const outputFormat = ref("png");
const jpegQuality = ref(85);
const webpQuality = ref(80);

// Editor controls
const cropControls = reactive({
  x: 0,
  y: 0,
  width: 100,
  height: 100,
});

const resizeControls = reactive({
  width: 0,
  height: 0,
});

const rotationControls = reactive({
  angle: 0,
});

const currentImageDimensions = reactive({
  width: 0,
  height: 0,
});

// Stats
const processingStats = reactive({
  total: 0,
  processed: 0,
  remaining: 0,
  currentName: "",
});

// Helper functions
const formatFileSize = (bytes) => {
  if (bytes === 0) return "0 Bytes";
  const k = 1024;
  const sizes = ["Bytes", "KB", "MB", "GB"];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i];
};

// Image handling
const openImagePicker = () => {
  imageInput.value.click();
};

const onDragOver = (e) => {
  e.dataTransfer.dropEffect = "copy";
  e.currentTarget.classList.add("bg-blue-50");
};

const onImageDrop = async (e) => {
  e.currentTarget.classList.remove("bg-blue-50");
  const files = Array.from(e.dataTransfer.files).filter((file) =>
    file.type.startsWith("image/")
  );

  await processImageFiles(files);
};

const onImageChange = async (e) => {
  const files = Array.from(e.target.files).filter((file) =>
    file.type.startsWith("image/")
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
      selected: false,
      processed: false,
      editing: false,
      cropArea: null,
    });

    img.close();
  }
};

const toggleSelectImage = (index) => {
  images.value[index].selected = !images.value[index].selected;
  updateSelectedImages();
};

const selectAllImages = () => {
  images.value.forEach((img) => (img.selected = true));
  updateSelectedImages();
};

const deselectAllImages = () => {
  images.value.forEach((img) => (img.selected = false));
  updateSelectedImages();
};

const updateSelectedImages = () => {
  selectedImages.value = images.value.filter((img) => img.selected);
};

const removeImage = (index) => {
  URL.revokeObjectURL(images.value[index].preview);
  images.value.splice(index, 1);
  updateSelectedImages();
};

const clearAllImages = () => {
  images.value.forEach((img) => URL.revokeObjectURL(img.preview));
  images.value = [];
  processedImages.value = [];
  selectedImages.value = [];
  exportResult.value = null;
};

const clearProcessed = () => {
  processedImages.value = [];
  exportResult.value = null;
  images.value.forEach((img) => (img.processed = false));
};

const setSize = (width, height) => {
  targetWidth.value = width;
  targetHeight.value = height;
};

// Image processing
const processAllSelected = async () => {
  const selected = images.value.filter((img) => img.selected);
  if (selected.length === 0) return;

  processing.value = true;
  progress.value = 0;

  processingStats.total = selected.length;
  processingStats.processed = 0;
  processingStats.remaining = selected.length;

  for (let i = 0; i < selected.length; i++) {
    const image = selected[i];
    processingStats.currentName = image.name;

    try {
      const processed = await processSingleImage(image);
      processedImages.value.push(processed);

      // Mark as processed
      const index = images.value.findIndex(
        (img) => img.name === image.name && img.size === image.size
      );
      if (index !== -1) {
        images.value[index].processed = true;
      }
    } catch (error) {
      console.error(`Failed to process ${image.name}:`, error);
    }

    processingStats.processed = i + 1;
    processingStats.remaining = selected.length - i - 1;
    progress.value = ((i + 1) / selected.length) * 100;
  }

  processing.value = false;
};

const processSingleImage = async (imageData) => {
  return new Promise((resolve, reject) => {
    const img = new Image();
    img.onload = () => {
      // Create canvas
      const canvas = document.createElement("canvas");
      const ctx = canvas.getContext("2d");

      // Calculate dimensions based on fit mode
      let sourceX = 0,
        sourceY = 0,
        sourceWidth = img.width,
        sourceHeight = img.height;
      let destWidth = targetWidth.value,
        destHeight = targetHeight.value;

      // Apply crop if specified
      if (imageData.cropArea) {
        sourceX = (imageData.cropArea.x / 100) * img.width;
        sourceY = (imageData.cropArea.y / 100) * img.height;
        sourceWidth = (imageData.cropArea.width / 100) * img.width;
        sourceHeight = (imageData.cropArea.height / 100) * img.height;
      }

      // Calculate aspect ratios
      const sourceAspect = sourceWidth / sourceHeight;
      const targetAspect = targetWidth.value / targetHeight.value;

      switch (fitMode.value) {
        case "cover":
          // Crop to cover target area
          if (sourceAspect > targetAspect) {
            // Source is wider
            const scale = targetHeight.value / sourceHeight;
            const scaledWidth = sourceWidth * scale;
            const cropWidth = scaledWidth / scale;
            const cropHeight = sourceHeight;
            sourceX += (sourceWidth - cropWidth) / 2;
            sourceWidth = cropWidth;
          } else {
            // Source is taller
            const scale = targetWidth.value / sourceWidth;
            const scaledHeight = sourceHeight * scale;
            const cropHeight = scaledHeight / scale;
            const cropWidth = sourceWidth;
            sourceY += (sourceHeight - cropHeight) / 2;
            sourceHeight = cropHeight;
          }
          break;

        case "contain":
          // Fit inside target area
          if (sourceAspect > targetAspect) {
            // Source is wider
            destHeight = destWidth / sourceAspect;
          } else {
            // Source is taller
            destWidth = destHeight * sourceAspect;
          }
          break;

        case "fill":
          // Stretch to fill
          break;

        case "crop":
          // Use custom crop
          break;
      }

      // Apply upscale setting
      if (!upscaleSmallImages.value) {
        if (destWidth > sourceWidth) destWidth = sourceWidth;
        if (destHeight > sourceHeight) destHeight = sourceHeight;
      }

      // Set canvas dimensions
      canvas.width = destWidth;
      canvas.height = destHeight;

      // Draw image
      ctx.drawImage(
        img,
        sourceX,
        sourceY,
        sourceWidth,
        sourceHeight,
        0,
        0,
        destWidth,
        destHeight
      );

      // Convert to data URL based on format
      let dataUrl, format, mimeType;

      switch (outputFormat.value) {
        case "jpeg":
          format = "jpg";
          mimeType = "image/jpeg";
          dataUrl = canvas.toDataURL(mimeType, jpegQuality.value / 100);
          break;

        case "webp":
          format = "webp";
          mimeType = "image/webp";
          dataUrl = canvas.toDataURL(mimeType, webpQuality.value / 100);
          break;

        case "original":
          format = imageData.type.toLowerCase();
          mimeType = imageData.file.type;
          dataUrl = canvas.toDataURL(mimeType);
          break;

        default:
          // png
          format = "png";
          mimeType = "image/png";
          dataUrl = canvas.toDataURL(mimeType);
      }

      // Create result object
      const result = {
        name: `${imageData.name.replace(
          /\.[^/.]+$/,
          ""
        )}_${destWidth}x${destHeight}.${format}`,
        width: destWidth,
        height: destHeight,
        format: format,
        dataUrl: dataUrl,
        size: Math.round((dataUrl.length * 3) / 4), // Approximate size
        originalName: imageData.name,
      };

      resolve(result);
    };

    img.onerror = reject;
    img.src = imageData.preview;
  });
};

const applyToAllSelected = () => {
  selectedImages.value.forEach((image) => {
    if (fitMode.value === "crop") {
      image.cropArea = { ...cropControls };
    }
  });
};

// Image editor
const openImageEditor = async (index) => {
  editingImageIndex.value = index;
  const image = images.value[index];
  image.editing = true;

  await nextTick();

  if (editorCanvas.value) {
    const canvas = editorCanvas.value;
    const ctx = canvas.getContext("2d");

    const img = new Image();
    img.onload = () => {
      // Set canvas dimensions
      canvas.width = img.width;
      canvas.height = img.height;

      // Draw image
      ctx.drawImage(img, 0, 0);

      // Update dimensions
      currentImageDimensions.width = img.width;
      currentImageDimensions.height = img.height;

      // Set resize controls
      resizeControls.width = img.width;
      resizeControls.height = img.height;

      // Set crop controls from saved crop
      if (image.cropArea) {
        cropControls.x = image.cropArea.x;
        cropControls.y = image.cropArea.y;
        cropControls.width = image.cropArea.width;
        cropControls.height = image.cropArea.height;
      } else {
        resetCrop();
      }
    };
    img.src = image.preview;
  }
};

const closeImageEditor = () => {
  if (editingImageIndex.value !== null) {
    images.value[editingImageIndex.value].editing = false;
    editingImageIndex.value = null;
  }
};

const resetCrop = () => {
  cropControls.x = 0;
  cropControls.y = 0;
  cropControls.width = 100;
  cropControls.height = 100;
};

const cropToSelection = () => {
  if (editingImageIndex.value !== null) {
    images.value[editingImageIndex.value].cropArea = { ...cropControls };
  }
};

const resizeToTarget = () => {
  resizeControls.width = targetWidth.value;
  resizeControls.height = targetHeight.value;
};

const resizeToHalf = () => {
  resizeControls.width = Math.round(currentImageDimensions.width / 2);
  resizeControls.height = Math.round(currentImageDimensions.height / 2);
};

const rotate = (degrees) => {
  rotationControls.angle += degrees;
  if (rotationControls.angle > 180) rotationControls.angle -= 360;
  if (rotationControls.angle < -180) rotationControls.angle += 360;
};

const flipHorizontal = () => {
  // Implementation for flip would go here
};

const flipVertical = () => {
  // Implementation for flip would go here
};

const applyToCurrentImage = async () => {
  if (editingImageIndex.value === null) return;

  const canvas = editorCanvas.value;
  const ctx = canvas.getContext("2d");
  const image = images.value[editingImageIndex.value];

  // Create new image from canvas
  const processedDataUrl = canvas.toDataURL("image/png");

  // Update image preview
  image.preview = processedDataUrl;
  image.width = canvas.width;
  image.height = canvas.height;
  image.cropArea = { ...cropControls };

  closeImageEditor();
};

const saveAndProcessCurrent = async () => {
  if (editingImageIndex.value === null) return;

  await applyToCurrentImage();

  const image = images.value[editingImageIndex.value];
  const processed = await processSingleImage(image);
  processedImages.value.push(processed);
  image.processed = true;

  closeImageEditor();
};

// Export to ZIP
const exportToZip = async () => {
  if (processedImages.value.length === 0) return;

  processing.value = true;

  try {
    const zip = new JSZip();
    let totalSize = 0;

    for (let i = 0; i < processedImages.value.length; i++) {
      const image = processedImages.value[i];
      const base64Data = image.dataUrl.split(",")[1];
      zip.file(image.name, base64Data, { base64: true });
      totalSize += image.size;

      progress.value = ((i + 1) / processedImages.value.length) * 100;
    }

    const zipBlob = await zip.generateAsync({ type: "blob" });
    const timestamp = new Date().toISOString().slice(0, 19).replace(/[:]/g, "-");
    const filename = `cropped-images-${timestamp}.zip`;

    exportResult.value = {
      count: processedImages.value.length,
      totalSize: formatFileSize(totalSize),
      format: outputFormat.value,
      downloadUrl: URL.createObjectURL(zipBlob),
      filename: filename,
    };

    // Auto-download
    setTimeout(() => {
      saveAs(zipBlob, filename);
    }, 500);
  } catch (error) {
    console.error("Export error:", error);
  } finally {
    processing.value = false;
  }
};

const previewAllProcessed = () => {
  // Create a modal to preview all processed images
  alert(`Previewing ${processedImages.value.length} processed images`);
};

// Watch for changes
watch(images, updateSelectedImages, { deep: true });

// Install required packages
// npm install jszip
</script>
