<template>
    <div class="space-y-3">
      <component
        v-for="(element, index) in formElements"
        :key="element.id"
        :is="resolveComponent(element.type)"
        :element="element"
      />
    </div>
  </template>
  
  <script>
  export default {
    props: ['formElements'],
    methods: {
      resolveComponent(type) {
        const map = {
          text: 'TextField',
          button: 'ButtonField',
          divider: 'DividerField',
          'text-display': 'TextDisplayField',
          radio: 'RadioField',
        };
        return map[type] || 'TextField';
      },
    },
  };
  </script>
  