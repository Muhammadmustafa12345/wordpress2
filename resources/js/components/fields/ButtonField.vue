<template>
    <button
      class="rounded px-4 py-2"
      :style="{ color: element.color, backgroundColor: element.backgroundColor, width: element.width }"
      disabled
    >
      {{  }}
    </button>
  </template>
  
  <script>
  export default {
    props: ['element']
  }
  </script>