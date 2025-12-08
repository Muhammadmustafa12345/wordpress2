<template>
  <div class="p-4">
    <h1 class="text-xl font-bold">You submitted:</h1>
    <p class="mt-2">{{ receivedData }}</p>
    <h3 class="font-bold text-green-500 t text-center text-[34px]">
      {{ formData.Name }}
    </h3>
    <div v-for="(value, key) in formData" :key="key">{{ key }} : {{ value }}</div>
  </div>
</template>

<script>
export default {
  mounted() {
    const rawData = this.$route.query.data;
    this.formData = rawData ? JSON.parse(rawData) : {};
    console.log(this.formData);
    const queryData = JSON.parse(this.$route.query.data);
    console.log("Received data:", queryData);
  },
  data() {
    return {
      formData: {},
    };
  },
};
</script>
