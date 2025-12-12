<template>
  <div class="p-6 max-w-6xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Images to PDF Converter (Frontend Only)</h1>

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
        <p class="text-sm mt-2">Supports JPG, PNG, WebP, GIF</p>
      </div>
    </div>

    <!-- Uploaded Images Preview -->
    <div v-if="images.length > 0" class="mb-8">
      <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-semibold">Selected Images ({{ images.length }})</h3>
        <button
          @click="clearAllImages"
          class="px-4 py-2 bg-red-100 text-red-600 rounded hover:bg-red-200"
        >
          Clear All
        </button>
      </div>

      <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
        <div
          v-for="(image, index) in images"
          :key="index"
          class="relative border rounded-lg overflow-hidden group hover:shadow-lg transition"
        >
          <img :src="image.preview" class="w-full h-32 object-cover" />

          <!-- Image controls -->
          <div
            class="absolute inset-0 bg-black bg-opacity-60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2"
          >
            <button
              @click="removeImage(index)"
              class="p-2 bg-red-500 text-white rounded-full hover:bg-red-600"
              title="Remove"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                />
              </svg>
            </button>
            <button
              @click="moveImageUp(index)"
              :disabled="index === 0"
              class="p-2 bg-blue-500 text-white rounded-full hover:bg-blue-600 disabled:opacity-50"
              title="Move Up"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M5 10l7-7m0 0l7 7m-7-7v18"
                />
              </svg>
            </button>
            <button
              @click="moveImageDown(index)"
              :disabled="index === images.length - 1"
              class="p-2 bg-blue-500 text-white rounded-full hover:bg-blue-600 disabled:opacity-50"
              title="Move Down"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 14l-7 7m0 0l-7-7m7 7V3"
                />
              </svg>
            </button>
          </div>

          <!-- Image info -->
          <div class="p-2 bg-white">
            <p class="text-xs font-medium truncate">{{ image.name }}</p>
            <p class="text-xs text-gray-500">{{ formatFileSize(image.size) }}</p>
            <p class="text-xs text-gray-500">#{{ index + 1 }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- PDF Settings -->
    <div v-if="images.length > 0" class="mb-8">
      <h3 class="text-xl font-semibold mb-4">PDF Settings</h3>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Page Size -->
        <div class="p-4 border rounded-lg">
          <label class="block mb-2 font-medium">Page Size</label>
          <select v-model="pageSize" class="w-full p-2 border rounded">
            <option value="A4">A4 (210×297 mm)</option>
            <option value="Letter">Letter (8.5×11 inch)</option>
            <option value="A3">A3 (297×420 mm)</option>
            <option value="A5">A5 (148×210 mm)</option>
            <option value="Legal">Legal (8.5×14 inch)</option>
            <option value="Custom">Custom Size</option>
          </select>
        </div>

        <!-- Custom Size (if selected) -->
        <div v-if="pageSize === 'Custom'" class="p-4 border rounded-lg">
          <label class="block mb-2 font-medium">Custom Size (mm)</label>
          <div class="grid grid-cols-2 gap-2">
            <div>
              <label class="text-sm">Width</label>
              <input
                v-model.number="customWidth"
                type="number"
                min="50"
                max="1000"
                class="w-full p-2 border rounded"
              />
            </div>
            <div>
              <label class="text-sm">Height</label>
              <input
                v-model.number="customHeight"
                type="number"
                min="50"
                max="1000"
                class="w-full p-2 border rounded"
              />
            </div>
          </div>
        </div>

        <!-- Image Layout -->
        <div class="p-4 border rounded-lg">
          <label class="block mb-2 font-medium">Image Layout</label>
          <select v-model="imageLayout" class="w-full p-2 border rounded">
            <option value="fit">Fit to Page (Keep Aspect)</option>
            <option value="stretch">Stretch to Fill Page</option>
            <option value="center">Center (Original Size)</option>
            <option value="grid">Grid (Multiple per page)</option>
          </select>
        </div>

        <!-- Grid Layout Settings -->
        <div v-if="imageLayout === 'grid'" class="p-4 border rounded-lg">
          <label class="block mb-2 font-medium">Images per Page</label>
          <div class="grid grid-cols-2 gap-2">
            <div>
              <label class="text-sm">Columns</label>
              <input
                v-model.number="gridCols"
                type="number"
                min="1"
                max="10"
                class="w-full p-2 border rounded"
              />
            </div>
            <div>
              <label class="text-sm">Rows</label>
              <input
                v-model.number="gridRows"
                type="number"
                min="1"
                max="10"
                class="w-full p-2 border rounded"
              />
            </div>
          </div>
          <p class="text-xs text-gray-500 mt-2">
            {{ gridCols * gridRows }} images per page
          </p>
        </div>

        <!-- Page Margin -->
        <div class="p-4 border rounded-lg">
          <label class="block mb-2 font-medium">Page Margin (mm)</label>
          <input
            v-model.number="pageMargin"
            type="range"
            min="0"
            max="50"
            step="5"
            class="w-full"
          />
          <div class="flex justify-between text-sm">
            <span>0 mm</span>
            <span class="font-medium">{{ pageMargin }} mm</span>
            <span>50 mm</span>
          </div>
        </div>

        <!-- PDF Options -->
        <div class="p-4 border rounded-lg">
          <label class="block mb-2 font-medium">PDF Options</label>
          <div class="space-y-2">
            <label class="flex items-center">
              <input v-model="addPageNumbers" type="checkbox" class="mr-2" />
              <span>Add Page Numbers</span>
            </label>
            <label class="flex items-center">
              <input v-model="addImageNames" type="checkbox" class="mr-2" />
              <span>Add Image Names</span>
            </label>
            <label class="flex items-center">
              <input v-model="compressImages" type="checkbox" class="mr-2" />
              <span>Compress Images</span>
            </label>
          </div>
        </div>

        <!-- PDF Metadata -->
        <div class="p-4 border rounded-lg">
          <label class="block mb-2 font-medium">PDF Metadata</label>
          <div class="space-y-2">
            <input
              v-model="pdfTitle"
              type="text"
              placeholder="Document Title"
              class="w-full p-2 border rounded text-sm"
            />
            <input
              v-model="pdfAuthor"
              type="text"
              placeholder="Author"
              class="w-full p-2 border rounded text-sm"
            />
            <input
              v-model="pdfSubject"
              type="text"
              placeholder="Subject"
              class="w-full p-2 border rounded text-sm"
            />
          </div>
        </div>
      </div>
    </div>

    <!-- Progress Bar -->
    <div v-if="processing" class="mb-6">
      <div class="flex justify-between mb-2">
        <span>Creating PDF...</span>
        <span>{{ progress.toFixed(0) }}%</span>
      </div>
      <div class="w-full bg-gray-200 rounded-full h-4">
        <div
          class="bg-purple-600 h-4 rounded-full transition-all duration-300"
          :style="{ width: progress + '%' }"
        ></div>
      </div>
      <div class="text-sm text-gray-600 mt-2">
        Processing image {{ currentImage }} of {{ images.length }}
      </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex flex-col sm:flex-row gap-4 mb-8">
      <button
        @click="createPDF"
        :disabled="images.length === 0 || processing"
        class="flex-1 py-4 bg-purple-600 text-white text-lg font-semibold rounded-lg hover:bg-purple-700 disabled:bg-gray-400 disabled:cursor-not-allowed transition"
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
          Creating PDF...
        </span>
        <span v-else>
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
              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
          Create PDF Document
        </span>
      </button>

      <button
        @click="downloadPDF"
        :disabled="!pdfBlob"
        class="flex-1 py-4 bg-green-600 text-white text-lg font-semibold rounded-lg hover:bg-green-700 disabled:bg-gray-400 disabled:cursor-not-allowed transition"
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
        Download PDF
      </button>

      <button
        @click="previewPDF"
        :disabled="!pdfBlob"
        class="flex-1 py-4 bg-blue-600 text-white text-lg font-semibold rounded-lg hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed transition"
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
            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
          />
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
          />
        </svg>
        Preview PDF
      </button>
    </div>

    <!-- PDF Preview Modal -->
    <div
      v-if="showPreview"
      class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 p-4"
    >
      <div class="bg-white rounded-xl w-full max-w-6xl h-5/6 flex flex-col">
        <div class="flex justify-between items-center p-4 border-b">
          <h3 class="text-xl font-semibold">PDF Preview</h3>
          <button @click="showPreview = false" class="p-2 hover:bg-gray-100 rounded">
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
        <div class="flex-1 overflow-auto p-4">
          <iframe
            v-if="pdfUrl"
            :src="pdfUrl"
            class="w-full h-full border rounded"
            frameborder="0"
          ></iframe>
          <div v-else class="flex items-center justify-center h-full">
            <p class="text-gray-500">Loading preview...</p>
          </div>
        </div>
        <div class="p-4 border-t flex justify-end gap-4">
          <button
            @click="showPreview = false"
            class="px-6 py-2 border rounded hover:bg-gray-50"
          >
            Close
          </button>
          <button
            @click="downloadPDF"
            class="px-6 py-2 bg-green-600 text-white rounded hover:bg-green-700"
          >
            Download PDF
          </button>
        </div>
      </div>
    </div>

    <!-- PDF Info -->
    <div v-if="pdfInfo" class="mt-8 p-6 bg-green-50 border border-green-200 rounded-lg">
      <div class="flex items-start">
        <div class="text-4xl mr-4">📄</div>
        <div>
          <h3 class="text-2xl font-bold text-green-700 mb-2">
            PDF Created Successfully!
          </h3>
          <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="p-3 bg-white rounded border">
              <p class="text-gray-500">Pages</p>
              <p class="text-xl font-bold">{{ pdfInfo.pages }}</p>
            </div>
            <div class="p-3 bg-white rounded border">
              <p class="text-gray-500">Images</p>
              <p class="text-xl font-bold">{{ pdfInfo.images }}</p>
            </div>
            <div class="p-3 bg-white rounded border">
              <p class="text-gray-500">File Size</p>
              <p class="text-xl font-bold">{{ pdfInfo.fileSize }}</p>
            </div>
            <div class="p-3 bg-white rounded border">
              <p class="text-gray-500">Created</p>
              <p class="text-xl font-bold">{{ pdfInfo.createdAt }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Instructions -->
    <div class="mt-12 p-6 bg-blue-50 border border-blue-200 rounded-lg">
      <h3 class="text-xl font-semibold mb-4">How to Use</h3>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="p-4 bg-white rounded border">
          <div class="text-2xl mb-2">1️⃣</div>
          <h4 class="font-medium mb-2">Upload Images</h4>
          <p class="text-sm text-gray-600">
            Drag & drop or click to upload multiple images. Reorder them as needed.
          </p>
        </div>
        <div class="p-4 bg-white rounded border">
          <div class="text-2xl mb-2">2️⃣</div>
          <h4 class="font-medium mb-2">Configure PDF</h4>
          <p class="text-sm text-gray-600">
            Choose page size, layout, margins, and other PDF settings.
          </p>
        </div>
        <div class="p-4 bg-white rounded border">
          <div class="text-2xl mb-2">3️⃣</div>
          <h4 class="font-medium mb-2">Create & Download</h4>
          <p class="text-sm text-gray-600">
            Click "Create PDF", preview if needed, then download your PDF file.
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from "vue";
import { jsPDF } from "jspdf";
import html2canvas from "html2canvas";

// Reactive state
const images = ref([]);
const processing = ref(false);
const progress = ref(0);
const currentImage = ref(0);
const pdfBlob = ref(null);
const pdfUrl = ref(null);
const showPreview = ref(false);
const pdfInfo = ref(null);
const error = ref("");
const imageInput = ref(null);

// PDF Settings
const pageSize = ref("A4");
const customWidth = ref(210);
const customHeight = ref(297);
const imageLayout = ref("fit");
const gridCols = ref(2);
const gridRows = ref(2);
const pageMargin = ref(10);
const addPageNumbers = ref(true);
const addImageNames = ref(false);
const compressImages = ref(true);
const pdfTitle = ref("Images to PDF");
const pdfAuthor = ref("");
const pdfSubject = ref("");

// Helper function
const formatFileSize = (bytes) => {
  if (bytes === 0) return "0 Bytes";
  const k = 1024;
  const sizes = ["Bytes", "KB", "MB", "GB"];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i];
};

// File handling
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
  e.target.value = null; // Reset input
};

const processImageFiles = async (files) => {
  for (const file of files) {
    const reader = new FileReader();

    await new Promise((resolve) => {
      reader.onload = (e) => {
        images.value.push({
          file: file,
          name: file.name,
          size: file.size,
          preview: e.target.result,
          url: URL.createObjectURL(file),
        });
        resolve();
      };
      reader.readAsDataURL(file);
    });
  }
};

const removeImage = (index) => {
  URL.revokeObjectURL(images.value[index].url);
  images.value.splice(index, 1);
};

const clearAllImages = () => {
  images.value.forEach((img) => URL.revokeObjectURL(img.url));
  images.value = [];
  pdfBlob.value = null;
  pdfUrl.value = null;
  pdfInfo.value = null;
};

const moveImageUp = (index) => {
  if (index > 0) {
    const temp = images.value[index];
    images.value[index] = images.value[index - 1];
    images.value[index - 1] = temp;
  }
};

const moveImageDown = (index) => {
  if (index < images.value.length - 1) {
    const temp = images.value[index];
    images.value[index] = images.value[index + 1];
    images.value[index + 1] = temp;
  }
};

// Create PDF function
const createPDF = async () => {
  if (images.value.length === 0) return;

  processing.value = true;
  progress.value = 0;
  pdfBlob.value = null;
  pdfUrl.value = null;
  pdfInfo.value = null;
  error.value = "";

  try {
    // Calculate page dimensions
    let pageWidth, pageHeight;

    switch (pageSize.value) {
      case "A4":
        pageWidth = 210; // mm
        pageHeight = 297;
        break;
      case "Letter":
        pageWidth = 215.9;
        pageHeight = 279.4;
        break;
      case "A3":
        pageWidth = 297;
        pageHeight = 420;
        break;
      case "A5":
        pageWidth = 148;
        pageHeight = 210;
        break;
      case "Legal":
        pageWidth = 215.9;
        pageHeight = 355.6;
        break;
      case "Custom":
        pageWidth = customWidth.value;
        pageHeight = customHeight.value;
        break;
      default:
        pageWidth = 210;
        pageHeight = 297;
    }

    // Initialize jsPDF
    const doc = new jsPDF({
      orientation: pageWidth > pageHeight ? "landscape" : "portrait",
      unit: "mm",
      format: [pageWidth, pageHeight],
    });

    // Set PDF metadata
    doc.setProperties({
      title: pdfTitle.value || "Images to PDF",
      author: pdfAuthor.value,
      subject: pdfSubject.value,
      creator: "Images to PDF Converter",
      creationDate: new Date(),
    });

    // Calculate usable area with margins
    const usableWidth = pageWidth - pageMargin.value * 2;
    const usableHeight = pageHeight - pageMargin.value * 2;

    if (imageLayout.value === "grid") {
      // Grid layout: multiple images per page
      const imagesPerPage = gridCols.value * gridRows.value;
      const gridCellWidth = usableWidth / gridCols.value;
      const gridCellHeight = usableHeight / gridRows.value;

      let currentPage = 0;
      let currentCol = 0;
      let currentRow = 0;

      for (let i = 0; i < images.value.length; i++) {
        currentImage.value = i + 1;
        progress.value = ((i + 1) / images.value.length) * 100;

        // Add new page if needed
        if (i > 0 && i % imagesPerPage === 0) {
          doc.addPage();
          currentPage++;
          currentCol = 0;
          currentRow = 0;
        }

        // Calculate position for current image
        const x = pageMargin.value + currentCol * gridCellWidth;
        const y = pageMargin.value + currentRow * gridCellHeight;

        // Load image and add to PDF
        const img = await loadImage(images.value[i].preview);
        const imgWidth = img.width;
        const imgHeight = img.height;

        // Calculate dimensions to fit in grid cell while maintaining aspect ratio
        const scale = Math.min(gridCellWidth / imgWidth, gridCellHeight / imgHeight);

        const finalWidth = imgWidth * scale * 0.264583; // Convert pixels to mm
        const finalHeight = imgHeight * scale * 0.264583;

        // Center image in grid cell
        const centeredX = x + (gridCellWidth - finalWidth) / 2;
        const centeredY = y + (gridCellHeight - finalHeight) / 2;

        doc.addImage(
          img,
          "JPEG",
          centeredX,
          centeredY,
          finalWidth,
          finalHeight,
          "",
          compressImages.value ? "MEDIUM" : "NONE"
        );

        // Add image name if enabled
        if (addImageNames.value) {
          doc.setFontSize(8);
          doc.text(images.value[i].name, x + gridCellWidth / 2, y + gridCellHeight + 2, {
            align: "center",
          });
        }

        // Update grid position
        currentCol++;
        if (currentCol >= gridCols.value) {
          currentCol = 0;
          currentRow++;
        }
      }
    } else {
      // Single image per page layouts
      for (let i = 0; i < images.value.length; i++) {
        currentImage.value = i + 1;
        progress.value = ((i + 1) / images.value.length) * 100;

        // Add new page for each image (except first)
        if (i > 0) {
          doc.addPage();
        }

        // Load image
        const img = await loadImage(images.value[i].preview);
        const imgWidth = img.width;
        const imgHeight = img.height;

        let finalWidth, finalHeight, x, y;

        switch (imageLayout.value) {
          case "fit":
            // Fit image to usable area while maintaining aspect ratio
            const scale = Math.min(
              usableWidth / (imgWidth * 0.264583),
              usableHeight / (imgHeight * 0.264583)
            );
            finalWidth = imgWidth * scale * 0.264583;
            finalHeight = imgHeight * scale * 0.264583;
            x = pageMargin.value + (usableWidth - finalWidth) / 2;
            y = pageMargin.value + (usableHeight - finalHeight) / 2;
            break;

          case "stretch":
            // Stretch image to fill usable area
            finalWidth = usableWidth;
            finalHeight = usableHeight;
            x = pageMargin.value;
            y = pageMargin.value;
            break;

          case "center":
            // Center image at original size
            finalWidth = imgWidth * 0.264583;
            finalHeight = imgHeight * 0.264583;
            x = pageMargin.value + (usableWidth - finalWidth) / 2;
            y = pageMargin.value + (usableHeight - finalHeight) / 2;
            break;
        }

        // Add image to PDF
        doc.addImage(
          img,
          "JPEG",
          x,
          y,
          finalWidth,
          finalHeight,
          "",
          compressImages.value ? "MEDIUM" : "NONE"
        );

        // Add image name if enabled
        if (addImageNames.value) {
          doc.setFontSize(10);
          doc.text(
            images.value[i].name,
            pageWidth / 2,
            pageHeight - pageMargin.value + 5,
            { align: "center" }
          );
        }

        // Add page numbers if enabled
        if (addPageNumbers.value) {
          doc.setFontSize(10);
          doc.text(
            `Page ${i + 1} of ${images.value.length}`,
            pageWidth / 2,
            pageHeight - pageMargin.value / 2,
            { align: "center" }
          );
        }
      }
    }

    // Generate PDF blob
    const pdfBlobData = doc.output("blob");
    pdfBlob.value = pdfBlobData;
    pdfUrl.value = URL.createObjectURL(pdfBlobData);

    // Update PDF info
    pdfInfo.value = {
      pages: doc.internal.getNumberOfPages(),
      images: images.value.length,
      fileSize: formatFileSize(pdfBlobData.size),
      createdAt: new Date().toLocaleString(),
      pageSize: pageSize.value,
      layout: imageLayout.value,
    };
  } catch (err) {
    console.error("PDF creation error:", err);
    error.value = err.message || "Failed to create PDF";
  } finally {
    processing.value = false;
  }
};

// Helper function to load image
const loadImage = (src) => {
  return new Promise((resolve, reject) => {
    const img = new Image();
    img.onload = () => resolve(img);
    img.onerror = reject;
    img.src = src;
  });
};

// Download PDF
const downloadPDF = () => {
  if (!pdfBlob.value) return;

  const timestamp = new Date().toISOString().slice(0, 19).replace(/[:]/g, "-");
  const filename = `images-to-pdf-${timestamp}.pdf`;

  const link = document.createElement("a");
  link.href = pdfUrl.value;
  link.download = filename;
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
};

// Preview PDF
const previewPDF = () => {
  if (!pdfUrl.value) return;
  showPreview.value = true;
};

// Install required packages
// npm install jspdf html2canvas
</script>
