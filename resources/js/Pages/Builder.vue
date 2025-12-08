<template>
  <div class="container mt-5">
    <h1>Drag-and-Drop Form Builder</h1>
    <div ref="builder" class="border p-3"></div>

    <h2 class="mt-5">Rendered Form</h2>
    <div ref="renderer" class="border p-3"></div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const builder = ref(null)
const renderer = ref(null)

onMounted(async () => {
  // Dynamically load Form.io library from CDN
  const script = document.createElement('script')
  script.src = 'https://cdn.form.io/formiojs/formio.full.min.js'
  script.onload = () => {
    const Formio = window.Formio

    Formio.builder(builder.value, {
      components: []
    }).then((builderInstance) => {
      console.log('Form Builder Ready')

      const renderForm = (schema) => {
        renderer.value.innerHTML = ''
        Formio.createForm(renderer.value, schema).then((form) => {
          form.on('submit', (submission) => {
            console.log('Form Submitted:', submission.data)
          })
        })
      }

      builderInstance.on('change', () => {
        renderForm(builderInstance.schema)
      })
    })
  }
  document.head.appendChild(script)

  // Add Form.io CSS
  const link = document.createElement('link')
  link.rel = 'stylesheet'
  link.href = 'https://cdn.form.io/formiojs/formio.full.min.css'
  document.head.appendChild(link)
})
</script>

<style>
@import "https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css";
</style>
