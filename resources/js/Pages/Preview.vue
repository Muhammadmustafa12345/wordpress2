<template>
    <div class="p-6 bg-gray-100 min-h-screen">
      <h2 class="text-2xl font-bold mb-4">Preview Layout</h2>
  
      <div v-if="sections.length">
        <div
          v-for="(section, sIndex) in sections"
          :key="sIndex"
          class="mb-4 border p-4 bg-white rounded"
        >
          <div class="grid gap-4" :class="`grid-cols-${section.columns.length}`">
            <div
              v-for="(col, cIndex) in section.columns"
              :key="cIndex"
              class="p-4 border rounded bg-gray-50"
            >
              <component
                v-for="(comp, i) in col.components"
                :key="i"
                :is="getComponentName(comp.type)"
                v-bind="comp"
              />
            </div>
          </div>
        </div>
      </div>
      <div v-else class="text-gray-600">No layout found. Go back and save a layout first.</div>
    </div>
  </template>
  
  <script setup>
  import { ref, onMounted } from 'vue'
  import Button from '@/components/Button.vue'
  import InputComponent from '@/components/Input.vue'
  import CheckboxComponent from '@/components/Checkbox.vue'
  import RadioComponent from '@/components/Radio.vue'
  
  const sections = ref([])
  
  onMounted(() => {
    const layout = localStorage.getItem('myLayout')
    if (layout) {
      sections.value = JSON.parse(layout)
    }
  })
  
  function getComponentName(type) {
    switch (type) {
      case 'button': return 'Button'
      case 'input': return 'InputComponent'
      case 'checkbox': return 'CheckboxComponent'
      case 'radio': return 'RadioComponent'
      default: return 'div'
    }
  }
  </script>
  