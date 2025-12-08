<template>
    <div class="p-4 flex">
      <!-- Sidebar for elements -->
      <div class="w-1/4 border p-2">
        <h2 class="font-bold mb-2">Elements</h2>
        <div v-for="(el, index) in elements" :key="index" class="p-2 bg-gray-100 mb-2 cursor-pointer" @dragstart="onDragStart(el)" draggable="true">
          {{ el.name }}
        </div>
      </div>
  
      <!-- Canvas Area -->
      <div class="w-2/4 border mx-2 p-2 min-h-[400px]" @drop="onDrop" @dragover.prevent>
        <h2 class="font-bold mb-2">Canvas</h2>
        <div v-for="(el, index) in canvas" :key="index" class="border p-2 mb-2" @click="selectElement(index)">
          <component :is="el.tag" v-bind="el.props"></component>
        </div>
      </div>
  
      <!-- Settings Panel -->
      <div class="w-1/4 border p-2">
        <h2 class="font-bold mb-2">Settings</h2>
        <div v-if="selectedElement !== null">
          <div v-if="canvas[selectedElement].tag === 'input'">
            <label>Placeholder:</label>
            <input v-model="canvas[selectedElement].props.placeholder" class="border w-full p-1" />
          </div>
          <div v-if="canvas[selectedElement].tag === 'button'">
            <label>Text:</label>
            <input v-model="canvas[selectedElement].props.innerText" class="border w-full p-1" />
          </div>
        </div>
      </div>
    </div>
  </template>
  
  <script>
  export default {
    data() {
      return {
        elements: [
          { name: 'Column 1', tag: 'div', props: { innerText: 'Column 1' } },
          { name: 'Column 2', tag: 'div', props: { innerText: 'Column 2' } },
          { name: 'Column 3', tag: 'div', props: { innerText: 'Column 3' } },
          { name: 'Input', tag: 'input', props: { placeholder: 'Enter text' } },
          { name: 'Button', tag: 'button', props: { innerText: 'Click Me' } },
        ],
        canvas: [],
        selectedElement: null,
      };
    },
    methods: {
      onDragStart(el) {
        event.dataTransfer.setData('element', JSON.stringify(el));
      },
      onDrop(event) {
        const data = event.dataTransfer.getData('element');
        this.canvas.push(JSON.parse(data));
      },
      selectElement(index) {
        this.selectedElement = index;
      },
    },
    mounted() {
      // Allow dynamic innerText setting
      this.$nextTick(() => {
        setInterval(() => {
          this.canvas.forEach((el, i) => {
            if (el.tag === 'button' || el.tag === 'div') {
              const elDom = this.$el.querySelectorAll('.canvas')[i];
              if (elDom) elDom.innerText = el.props.innerText;
            }
          });
        }, 500);
      });
    },
  };
  </script>
  
  <style scoped>
  .canvas {
    min-height: 200px;
  }
  </style>
  