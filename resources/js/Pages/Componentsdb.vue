<template>
    <div class="mt-6">
      <div>
        <label class="block font-bold mb-1">Add Component:</label>
        <select v-model="newType" class="border p-2 rounded">
          <option value="text">Text</option>
          <option value="input">Input</option>
          <option value="button">Button</option>
        </select>
        <button @click="addComponent" class="ml-2 px-4 py-1 bg-blue-600 text-white rounded">
          Add
        </button>
      </div>
    </div>
  </template>
  
  <script setup>
  import { ref } from 'vue';
  import axios from 'axios';
  
  const newType = ref('text');
  const projectId = 1; // Replace with dynamic ID if needed
  
  const addComponent = async () => {
    try {
      const res = await axios.post(`/api/projects/${projectId}/components`, {
        type: newType.value,
        config: {} // You can extend with label, color, etc.
      });
      console.log('Component added:', res.data);
      // Reload the component list if needed
    } catch (error) {
      console.error('Error adding component:', error);
    }
  };
  </script>
  