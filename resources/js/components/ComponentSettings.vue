<template>
    <div class="w-[300px] bg-gray-800 text-white rounded shadow-lg text-sm p-4">
      <!-- Header -->
      <div class="flex justify-between items-center mb-2">
        <div class="font-bold text-lg">{{ element.type }} {{ element.label }}</div>
        <div class="space-x-2">
          <i class="fas fa-play-circle"></i>
          <i class="fas fa-info-circle"></i>
          <i class="fas fa-comments"></i>
        </div>
      </div>
  
      <!-- Tabs -->
      <div class="flex border-b border-gray-700 mb-3">
        <button
          v-for="tab in tabs"
          :key="tab"
          @click="activeTab = tab"
          class="px-2 py-1 mr-2"
          :class="activeTab === tab ? 'border-b-2 border-white font-semibold' : 'text-gray-400'"
        >
          {{ tab }}
        </button>
      </div>
  
      <!-- Tab Content -->
      <div v-if="activeTab === 'Appearance'" class="space-y-3">
        <div>
          <label class="text-gray-300">Button type</label>
          <select v-model="element.buttonType" class="w-full text-black rounded p-1 mt-1">
            <option value="Label">Label</option>
            <option value="Submit">Submit</option>
            <option value="Reset">Reset</option>
          </select>
        </div>
  
        <div>
          <label class="text-gray-300">Label</label>
          <input v-model="element.label" class="w-full rounded p-1 text-black mt-1" />
        </div>
  
        <div class="flex items-center space-x-2">
          <input type="checkbox" v-model="element.clickable" />
          <label>This element isn't clickable</label>
        </div>
  
        <button class="bg-gray-700 w-full py-1 text-center rounded">Edit workflow</button>
  
        <div>
          <label class="text-gray-300">Style</label>
          <select v-model="element.stylePreset" class="w-full text-black rounded p-1 mt-1">
            <option value="Filled Light Primary">Filled Light Primary</option>
            <option value="Outline">Outline</option>
          </select>
        </div>
  
        <div class="flex justify-between">
          <button class="text-blue-400 text-xs underline">Edit style</button>
          <button class="text-blue-400 text-xs underline">Detach style</button>
        </div>
  
        <!-- Appearance Settings -->
        <div>
          <label class="text-gray-300">Opacity</label>
          <input type="range" min="0" max="100" v-model="element.opacity" class="w-full mt-1" />
          <div>{{ element.opacity }}%</div>
        </div>
  
        <div>
          <label class="text-gray-300">Font</label>
          <div class="flex space-x-2 mt-1">
            <select v-model="element.fontFamily" class="text-black rounded p-1 w-full">
              <option value="Inter">Inter</option>
              <option value="Arial">Arial</option>
            </select>
            <select v-model="element.fontWeight" class="text-black rounded p-1 w-20">
              <option value="400">400</option>
              <option value="600">600</option>
              <option value="700">700</option>
            </select>
          </div>
        </div>
  
        <div class="flex justify-between space-x-1">
          <input type="number" v-model="element.fontSize" class="w-1/2 text-black rounded p-1" placeholder="Size (px)" />
          <div class="flex space-x-1">
            <button class="px-1 rounded border">L</button>
            <button class="px-1 rounded border font-bold">B</button>
            <button class="px-1 rounded border italic">I</button>
            <button class="px-1 rounded border underline">U</button>
          </div>
        </div>
  
        <!-- Colors -->
        <div>
          <label class="text-gray-300">Font color</label>
          <input type="color" v-model="element.fontColor" class="w-full" />
        </div>
        <div>
          <label class="text-gray-300">Background color</label>
          <input type="color" v-model="element.backgroundColor" class="w-full" />
        </div>
  
        <!-- Border and radius -->
        <div>
          <label class="text-gray-300">Border Radius</label>
          <input type="number" v-model="element.borderRadius" class="w-full text-black rounded p-1" />
        </div>
      </div>
  
      <!-- Other tabs -->
      <div v-if="activeTab !== 'Appearance'" class="text-gray-400">Coming soon...</div>
    </div>
  </template>
  
  <script>
  export default {
    props: ['element'],
    data() {
      return {
        activeTab: 'Appearance',
        tabs: ['Appearance', 'Layout', 'Conditional'],
      };
    },
  };
  </script>
  