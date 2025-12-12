<template>
  <div class="p-6 max-w-6xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">PDF Grid Image Extractor</h1>

    <!-- File Upload Area -->
    <div
      class="border-2 border-dashed border-gray-400 rounded-xl p-10 mb-6 text-center cursor-pointer hover:bg-gray-50 transition"
      @dragover.prevent="onDragOver"
      @drop.prevent="onDrop"
      @click="openFilePicker"
    >
      <input
        type="file"
        ref="fileInput"
        accept="application/pdf"
        class="hidden"
        @change="onFileChange"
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
            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"
          />
        </svg>
        <p class="text-lg font-medium">Drop PDF here or click to upload</p>
        <p class="text-sm mt-2">Extract individual images from grid layout</p>
      </div>
    </div>

    <!-- Selected File Info -->
    <div v-if="pdfFile" class="mb-6 p-4 bg-blue-50 rounded-lg">
      <p class="font-semibold">📄 Selected: {{ pdfFile.name }}</p>
      <p class="text-sm text-gray-600">Size: {{ formatFileSize(pdfFile.size) }}</p>
    </div>

    <!-- Grid Configuration -->
    <div v-if="pdfFile && !processing" class="mb-8">
      <h3 class="text-xl font-semibold mb-4">Grid Configuration</h3>
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="p-4 border rounded-lg">
          <label class="block mb-2 font-medium">Columns per page</label>
          <input
            v-model.number="gridColumns"
            type="number"
            min="1"
            max="10"
            class="w-full p-2 border rounded"
          />
          <p class="text-xs text-gray-500 mt-1">Number of images per row</p>
        </div>

        <div class="p-4 border rounded-lg">
          <label class="block mb-2 font-medium">Rows per page</label>
          <input
            v-model.number="gridRows"
            type="number"
            min="1"
            max="20"
            class="w-full p-2 border rounded"
          />
          <p class="text-xs text-gray-500 mt-1">Number of images per column</p>
        </div>

        <div class="p-4 border rounded-lg">
          <label class="block mb-2 font-medium">Image Format</label>
          <select v-model="imageFormat" class="w-full p-2 border rounded">
            <option value="png">PNG</option>
            <option value="jpeg">JPEG</option>
            <option value="webp">WebP</option>
          </select>
        </div>

        <div class="p-4 border rounded-lg">
          <label class="block mb-2 font-medium">Scale Factor</label>
          <input
            v-model.number="scale"
            type="range"
            min="0.5"
            max="3"
            step="0.5"
            class="w-full"
          />
          <div class="flex justify-between text-sm">
            <span>0.5x</span>
            <span class="font-medium">{{ scale }}x</span>
            <span>3x</span>
          </div>
        </div>
      </div>

      <!-- Preview of grid layout -->
      <div class="mt-6 p-4 border rounded-lg bg-gray-50">
        <h4 class="font-medium mb-2">Grid Preview</h4>
        <div class="text-sm text-gray-600">
          <p>
            Each page contains: {{ gridColumns }} × {{ gridRows }} =
            {{ gridColumns * gridRows }} images
          </p>
          <p>
            Images will be named: <code>page-01-image-01.png</code>,
            <code>page-01-image-02.png</code>, etc.
          </p>
        </div>
      </div>
    </div>

    <!-- Progress Bar -->
    <div v-if="processing" class="mb-6">
      <div class="flex justify-between mb-2">
        <span>Extracting individual images...</span>
        <span>{{ progress.toFixed(0) }}%</span>
      </div>
      <div class="w-full bg-gray-200 rounded-full h-4">
        <div
          class="bg-green-600 h-4 rounded-full transition-all duration-300"
          :style="{ width: progress + '%' }"
        ></div>
      </div>
      <div class="flex justify-between text-sm text-gray-600 mt-2">
        <span>Page {{ currentPage }} of {{ totalPages }}</span>
        <span>Image {{ currentImage }} of {{ totalImages }}</span>
      </div>
    </div>

    <!-- Extract Button -->
    <button
      @click="extractGridImages"
      :disabled="!pdfFile || processing"
      class="w-full py-4 bg-green-600 text-white text-lg font-semibold rounded-lg hover:bg-green-700 disabled:bg-gray-400 disabled:cursor-not-allowed transition mb-6"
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
        Extracting {{ totalImages }} images...
      </span>
      <span v-else>Extract {{ gridColumns * gridRows }} Images Per Page</span>
    </button>

    <!-- Image Preview -->
    <div v-if="extractedPreviews.length > 0" class="mb-6">
      <h3 class="text-xl font-semibold mb-4">Extracted Images Preview</h3>
      <div class="grid grid-cols-4 md:grid-cols-6 gap-4">
        <div
          v-for="(preview, index) in extractedPreviews.slice(0, 12)"
          :key="index"
          class="border rounded p-2 bg-white"
        >
          <img :src="preview" class="w-full h-20 object-contain" />
          <p class="text-xs text-center mt-1">#{{ index + 1 }}</p>
        </div>
      </div>
      <p v-if="extractedPreviews.length > 12" class="text-sm text-gray-600 mt-2">
        + {{ extractedPreviews.length - 12 }} more images...
      </p>
    </div>

    <!-- Download Button -->
    <div
      v-if="zipUrl && !processing"
      class="mt-8 p-6 bg-green-50 border border-green-200 rounded-lg"
    >
      <div class="text-center">
        <div class="text-4xl mb-4">🎉</div>
        <h3 class="text-2xl font-bold text-green-700 mb-2">Extraction Complete!</h3>
        <p class="text-gray-600 mb-6">
          Successfully extracted {{ extractedImagesCount }} individual images from
          {{ totalPages }} pages
        </p>
        <a
          :href="zipUrl"
          :download="downloadName"
          class="inline-block px-8 py-3 bg-green-600 text-white text-lg font-semibold rounded-lg hover:bg-green-700 transition shadow-lg"
        >
          📥 Download ZIP ({{ extractedImagesCount }} images)
        </a>
        <p class="text-sm text-gray-500 mt-3">
          File will be saved as: {{ downloadName }}
        </p>
      </div>
    </div>

    <!-- Error Message -->
    <div v-if="error" class="mt-6 p-4 bg-red-50 border border-red-200 rounded-lg">
      <p class="text-red-600 font-medium">Error: {{ error }}</p>
    </div>

    <!-- Statistics -->
    <div v-if="statistics.totalImages > 0" class="mt-8 p-4 bg-gray-50 rounded-lg">
      <h3 class="text-lg font-semibold mb-3">Extraction Statistics</h3>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
        <div class="p-3 bg-white rounded border">
          <p class="text-gray-500">Total Pages</p>
          <p class="text-xl font-bold">{{ statistics.totalPages }}</p>
        </div>
        <div class="p-3 bg-white rounded border">
          <p class="text-gray-500">Images per Page</p>
          <p class="text-xl font-bold">{{ gridColumns * gridRows }}</p>
        </div>
        <div class="p-3 bg-white rounded border">
          <p class="text-gray-500">Total Images</p>
          <p class="text-xl font-bold">{{ statistics.totalImages }}</p>
        </div>
        <div class="p-3 bg-white rounded border">
          <p class="text-gray-500">File Format</p>
          <p class="text-xl font-bold uppercase">{{ imageFormat }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from "vue";
import JSZip from "jszip";
import { saveAs } from "file-saver";

// Dynamically import pdfjs to avoid Vite issues
let pdfjsLib = null;

// Reactive state
const pdfFile = ref(null);
const processing = ref(false);
const progress = ref(0);
const currentPage = ref(0);
const totalPages = ref(0);
const currentImage = ref(0);
const totalImages = ref(0);
const extractedImagesCount = ref(0);
const extractedPreviews = ref([]);
const zipUrl = ref(null);
const downloadName = ref("");
const error = ref("");
const fileInput = ref(null);

// Grid configuration (from your example: 4 columns x 3 rows)
const gridColumns = ref(4);
const gridRows = ref(3);
const imageFormat = ref("png");
const imageQuality = ref(90);
const scale = ref(2);

const statistics = computed(() => {
  const imagesPerPage = gridColumns.value * gridRows.value;
  const totalImages = totalPages.value * imagesPerPage;
  return {
    totalPages: totalPages.value,
    imagesPerPage: imagesPerPage,
    totalImages: totalImages,
  };
});

// Format file size
const formatFileSize = (bytes) => {
  if (bytes === 0) return "0 Bytes";
  const k = 1024;
  const sizes = ["Bytes", "KB", "MB", "GB"];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i];
};

// File handling
const openFilePicker = () => {
  fileInput.value.click();
};

const onDragOver = (e) => {
  e.dataTransfer.dropEffect = "copy";
  e.currentTarget.classList.add("bg-blue-50");
};

const onDrop = (e) => {
  e.currentTarget.classList.remove("bg-blue-50");
  const file = e.dataTransfer.files[0];
  if (file && file.type === "application/pdf") {
    pdfFile.value = file;
    zipUrl.value = null;
    extractedPreviews.value = [];
    error.value = "";
  }
};

const onFileChange = (e) => {
  const file = e.target.files[0];
  if (file && file.type === "application/pdf") {
    pdfFile.value = file;
    zipUrl.value = null;
    extractedPreviews.value = [];
    error.value = "";
  }
};

// Function to extract individual images from grid
const extractGridImages = async () => {
  if (!pdfFile.value) return;

  processing.value = true;
  progress.value = 0;
  currentPage.value = 0;
  currentImage.value = 0;
  extractedImagesCount.value = 0;
  extractedPreviews.value = [];
  zipUrl.value = null;
  error.value = "";

  try {
    // Dynamically import pdfjs-dist
    pdfjsLib = await import("pdfjs-dist");

    // Load worker
    const pdfjsWorker = await import("pdfjs-dist/build/pdf.worker.mjs?url");
    pdfjsLib.GlobalWorkerOptions.workerSrc = pdfjsWorker.default;

    // Read PDF file
    const arrayBuffer = await pdfFile.value.arrayBuffer();
    const pdf = await pdfjsLib.getDocument({ data: arrayBuffer }).promise;

    totalPages.value = pdf.numPages;
    const zip = new JSZip();

    // Calculate total number of images for progress tracking
    const imagesPerPage = gridColumns.value * gridRows.value;
    totalImages.value = pdf.numPages * imagesPerPage;

    let imageIndex = 0;

    // Process each page
    for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
      currentPage.value = pageNum;

      const page = await pdf.getPage(pageNum);
      const viewport = page.getViewport({ scale: scale.value });

      // Create canvas for the entire page
      const canvas = document.createElement("canvas");
      const context = canvas.getContext("2d");
      canvas.width = viewport.width;
      canvas.height = viewport.height;

      // Render the entire page
      await page.render({
        canvasContext: context,
        viewport: viewport,
      }).promise;

      // Calculate dimensions for each individual image
      const imageWidth = canvas.width / gridColumns.value;
      const imageHeight = canvas.height / gridRows.value;

      // Extract each individual image from the grid
      for (let row = 0; row < gridRows.value; row++) {
        for (let col = 0; col < gridColumns.value; col++) {
          imageIndex++;
          currentImage.value = imageIndex;

          // Calculate position of this image in the grid
          const x = col * imageWidth;
          const y = row * imageHeight;

          // Create a new canvas for this individual image
          const imageCanvas = document.createElement("canvas");
          const imageContext = imageCanvas.getContext("2d");
          imageCanvas.width = imageWidth;
          imageCanvas.height = imageHeight;

          // Draw only this image's portion from the main canvas
          imageContext.drawImage(
            canvas,
            x,
            y,
            imageWidth,
            imageHeight, // Source: position and size on main canvas
            0,
            0,
            imageWidth,
            imageHeight // Destination: entire new canvas
          );

          // Convert to image data
          let imageData;
          const format = imageFormat.value;

          if (format === "jpeg") {
            imageData = imageCanvas.toDataURL("image/jpeg", imageQuality.value / 100);
          } else if (format === "webp") {
            imageData = imageCanvas.toDataURL("image/webp", imageQuality.value / 100);
          } else {
            imageData = imageCanvas.toDataURL("image/png");
          }

          // Convert base64 to blob data
          const base64Data = imageData.split(",")[1];

          // Create filename with zero-padding for proper sorting
          const pageNumPadded = pageNum.toString().padStart(3, "0");
          const imageNum = (row * gridColumns.value + col + 1)
            .toString()
            .padStart(3, "0");
          const extension = format === "jpeg" ? "jpg" : format;
          const filename = `page-${pageNumPadded}-image-${imageNum}.${extension}`;

          // Add to zip
          zip.file(filename, base64Data, {
            base64: true,
          });

          // Store preview for first few images
          if (extractedPreviews.value.length < 20) {
            extractedPreviews.value.push(imageData);
          }

          extractedImagesCount.value++;

          // Update progress
          progress.value = (imageIndex / totalImages.value) * 100;
        }
      }
    }

    // Generate ZIP file
    const zipBlob = await zip.generateAsync({ type: "blob" });
    const timestamp = new Date().toISOString().slice(0, 19).replace(/[:]/g, "-");
    downloadName.value = `extracted-images-${timestamp}.zip`;

    // Create download link
    const url = URL.createObjectURL(zipBlob);
    zipUrl.value = url;

    // Auto-download
    setTimeout(() => {
      saveAs(zipBlob, downloadName.value);
    }, 1000);
  } catch (err) {
    console.error("Extraction error:", err);
    error.value = err.message || "Failed to extract images from PDF";
  } finally {
    processing.value = false;
  }
};

// Watch for grid changes to update statistics
watch([gridColumns, gridRows], () => {
  if (pdfFile.value && totalPages.value > 0) {
    // Recalculate statistics
  }
});
</script>
