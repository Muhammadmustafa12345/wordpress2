<template>
    <div>
      <label class="block font-medium mb-1">{{ element.label }}</label>
      <input
        :type="element.type"
        :placeholder="element.placeholder"
        :required="element.required"
        :style="{ color: element.color }"
        class="w-full border px-2 py-1 rounded"
        disabled
      />
    </div>
  </template>
  
  <script>
  export default {
    props: ['element']
  }
  </script>