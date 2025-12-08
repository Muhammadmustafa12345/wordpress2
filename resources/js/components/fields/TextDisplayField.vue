<template>
    <div class="text-gray-700" :style="{ color: element.color }">
      {{ element.label }}
    </div>
  </template>
  
  <script>
  export default {
    props: ['element']
  }
  </script>
  