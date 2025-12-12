<template>
  <div class="p-6 max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">PDF Image Extractor (Frontend Only)</h1>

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
        <p class="text-sm mt-2">Extract all embedded images from your PDF</p>
      </div>
    </div>

    <!-- Selected File Info -->
    <div v-if="pdfFile" class="mb-6 p-4 bg-blue-50 rounded-lg">
      <p class="font-semibold">📄 Selected: {{ pdfFile.name }}</p>
      <p class="text-sm text-gray-600">Size: {{ formatFileSize(pdfFile.size) }}</p>
    </div>

    <!-- Processing Options -->
    <div v-if="pdfFile && !processing" class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
      <div class="p-4 border rounded-lg">
        <label class="block mb-2 font-medium">Image Format</label>
        <select v-model="imageFormat" class="w-full p-2 border rounded">
          <option value="png">PNG (High Quality)</option>
          <option value="jpeg">JPEG (Smaller Size)</option>
        </select>
      </div>

      <div class="p-4 border rounded-lg">
        <label class="block mb-2 font-medium">Image Quality (JPEG only)</label>
        <input
          type="range"
          v-model="imageQuality"
          min="10"
          max="100"
          class="w-full"
          :disabled="imageFormat === 'png'"
        />
        <div class="flex justify-between">
          <span>Low</span>
          <span class="font-medium">{{ imageQuality }}%</span>
          <span>High</span>
        </div>
      </div>

      <div class="p-4 border rounded-lg">
        <label class="block mb-2 font-medium">Scale</label>
        <input type="range" v-model="scale" min="1" max="4" step="0.5" class="w-full" />
        <div class="flex justify-between">
          <span>1x</span>
          <span class="font-medium">{{ scale }}x</span>
          <span>4x</span>
        </div>
      </div>
    </div>

    <!-- Progress Bar -->
    <div v-if="processing" class="mb-6">
      <div class="flex justify-between mb-2">
        <span>Processing...</span>
        <span>{{ currentPage }} / {{ totalPages }} pages</span>
      </div>
      <div class="w-full bg-gray-200 rounded-full h-4">
        <div
          class="bg-blue-600 h-4 rounded-full transition-all duration-300"
          :style="{ width: progress + '%' }"
        ></div>
      </div>
      <p class="text-sm text-gray-600 mt-2">
        Extracted {{ extractedImagesCount }} images so far...
      </p>
    </div>

    <!-- Extract Button -->
    <button
      @click="extractAllImages"
      :disabled="!pdfFile || processing"
      class="w-full py-4 bg-blue-600 text-white text-lg font-semibold rounded-lg hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed transition"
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
        Processing... ({{ progress.toFixed(0) }}%)
      </span>
      <span v-else>Extract All Images & Download ZIP</span>
    </button>

    <!-- Download Button (when ready) -->
    <div v-if="zipUrl && !processing" class="mt-6">
      <a
        :href="zipUrl"
        :download="downloadName"
        class="block w-full py-4 bg-green-600 text-white text-lg font-semibold rounded-lg hover:bg-green-700 text-center transition"
      >
        📥 Download ZIP File ({{ extractedImagesCount }} images)
      </a>
      <p class="text-sm text-gray-600 mt-2 text-center">
        Contains all images extracted from your PDF
      </p>
    </div>

    <!-- Error Message -->
    <div v-if="error" class="mt-6 p-4 bg-red-50 border border-red-200 rounded-lg">
      <p class="text-red-600 font-medium">Error: {{ error }}</p>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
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
const extractedImagesCount = ref(0);
const zipUrl = ref(null);
const downloadName = ref("");
const error = ref("");
const fileInput = ref(null);

// Settings
const imageFormat = ref("png");
const imageQuality = ref(85);
const scale = ref(2);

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
    error.value = "";
  }
};

const onFileChange = (e) => {
  const file = e.target.files[0];
  if (file && file.type === "application/pdf") {
    pdfFile.value = file;
    zipUrl.value = null;
    error.value = "";
  }
};

// Main extraction function
const extractAllImages = async () => {
  if (!pdfFile.value) return;

  processing.value = true;
  progress.value = 0;
  currentPage.value = 0;
  extractedImagesCount.value = 0;
  zipUrl.value = null;
  error.value = "";

  try {
    // Dynamically import pdfjs-dist (Vite compatible)
    pdfjsLib = await import("pdfjs-dist");

    // Load worker
    const pdfjsWorker = await import("pdfjs-dist/build/pdf.worker.mjs?url");
    pdfjsLib.GlobalWorkerOptions.workerSrc = pdfjsWorker.default;

    // Read PDF file
    const arrayBuffer = await pdfFile.value.arrayBuffer();
    const pdf = await pdfjsLib.getDocument({ data: arrayBuffer }).promise;

    totalPages.value = pdf.numPages;
    const zip = new JSZip();

    // Process each page
    for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
      currentPage.value = pageNum;

      const page = await pdf.getPage(pageNum);
      const viewport = page.getViewport({ scale: scale.value });

      // Create canvas for rendering
      const canvas = document.createElement("canvas");
      const context = canvas.getContext("2d");
      canvas.width = viewport.width;
      canvas.height = viewport.height;

      // Render page to canvas
      await page.render({
        canvasContext: context,
        viewport: viewport,
      }).promise;

      // Get image data from canvas
      let imageData;
      if (imageFormat.value === "jpeg") {
        imageData = canvas.toDataURL("image/jpeg", imageQuality.value / 100);
      } else {
        imageData = canvas.toDataURL("image/png");
      }

      // Convert base64 to blob
      const base64Data = imageData.split(",")[1];

      // Add to zip
      zip.file(
        `page-${pageNum}.${imageFormat.value === "jpeg" ? "jpg" : "png"}`,
        base64Data,
        {
          base64: true,
        }
      );

      extractedImagesCount.value++;
      progress.value = (pageNum / pdf.numPages) * 100;
    }

    // Generate ZIP file
    const zipBlob = await zip.generateAsync({ type: "blob" });
    downloadName.value = `extracted-images-${Date.now()}.zip`;

    // Create download link
    const url = URL.createObjectURL(zipBlob);
    zipUrl.value = url;

    // Auto-download after a brief delay
    setTimeout(() => {
      saveAs(zipBlob, downloadName.value);
    }, 500);
  } catch (err) {
    console.error("Extraction error:", err);
    error.value = err.message || "Failed to extract images from PDF";
  } finally {
    processing.value = false;
  }
};
</script>
