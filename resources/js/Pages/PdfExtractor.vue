<script setup>
import { ref } from "vue";
import JSZip from "jszip";
import { saveAs } from "file-saver";
import * as pdfjsLib from "pdfjs-dist";
import pdfWorker from "pdfjs-dist/build/pdf.worker.mjs?url";

pdfjsLib.GlobalWorkerOptions.workerSrc = pdfWorker;

const pdfFile = ref(null);
const processing = ref(false);

const handleFile = (e) => {
  pdfFile.value = e.target.files[0] || null;
};

const extractImages = async () => {
  if (!pdfFile.value) {
    alert("Please upload a PDF first");
    return;
  }

  processing.value = true;

  const arrayBuffer = await pdfFile.value.arrayBuffer();
  const pdf = await pdfjsLib.getDocument({ data: arrayBuffer }).promise;

  const zip = new JSZip();

  for (let i = 1; i <= pdf.numPages; i++) {
    const page = await pdf.getPage(i);

    const viewport = page.getViewport({ scale: 2 });
    const canvas = document.createElement("canvas");
    const context = canvas.getContext("2d");

    canvas.width = viewport.width;
    canvas.height = viewport.height;

    await page.render({
      canvasContext: context,
      viewport: viewport,
    }).promise;

    const image = canvas.toDataURL("image/png");

    zip.file(`page-${i}.png`, image.split(",")[1], { base64: true });
  }

  const zipBlob = await zip.generateAsync({ type: "blob" });

  saveAs(zipBlob, "extracted-pages.zip");

  processing.value = false;
};
</script>

<template>
  <div class="p-6 max-w-xl mx-auto">
    <h1 class="text-3xl font-bold mb-4">PDF → Images Extractor (Frontend Only)</h1>

    <input
      type="file"
      accept="application/pdf"
      @change="handleFile"
      class="border p-3 rounded w-full"
    />

    <button
      @click="extractImages"
      class="mt-5 px-4 py-2 bg-blue-600 text-white rounded"
      :disabled="processing"
    >
      <span v-if="processing">Processing...</span>
      <span v-else>Extract Images & Download ZIP</span>
    </button>
  </div>
</template>
