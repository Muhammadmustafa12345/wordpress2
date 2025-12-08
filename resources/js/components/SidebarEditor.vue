<template>

<div class="grid grid-cols-5">
  <!-- Sidebar Buttons -->
  <div class="col-span-1">
    <div class="flex flex-col space-y-2">
      <div  class="flex items-center justify-center p-2 text-gray-500 hover:border hover:border-[#3473FA] hover:text-[#3473FA] hover:bg-[#3473FA14] rounded section-show">
        <i class="fa-solid fa-pencil"></i>
      </div>
      <div  class="flex items-center justify-center p-2 text-gray-500 hover:border hover:border-[#3473FA] hover:text-[#3473FA] hover:bg-[#3473FA14] rounded section-show">
        <i class="fa-solid fa-pen-ruler text-[12px]"></i>
      </div>
      <div  class="flex items-center justify-center p-2 text-gray-500 hover:border hover:border-[#3473FA] hover:text-[#3473FA] hover:bg-[#3473FA14] rounded">
        <i class="fa-solid fa-database text-[12px]"></i>
      </div>
      <div class="flex items-center justify-center p-2 text-gray-500 hover:border hover:border-[#3473FA] hover:text-[#3473FA] hover:bg-[#3473FA14] rounded">
        <i class="fa-solid fa-gear text-[12px]"></i>
      </div>
    </div>
  </div>

  <!-- Content Area -->
  <div class="col-span-4">
    <!-- Tab: Builder -->
    <div >
      <h2 class="text-lg font-semibold mb-2">UI Builder</h2>
      <details  class="border border-gray-300 rounded " @mouseenter="buttonplus" >
        <ul class="border-t border-gray-300 p-2 space-y-1">
          <li class="cursor-pointer" draggable="true" @dragstart="event.dataTransfer.setData('text/plain', 'Text')">
            <i class="fa-solid fa-font"></i> Text
          </li>
          <li class="cursor-pointer" draggable="true" @dragstart="event.dataTransfer.setData('text/plain', 'Button')">
            <i class="fa-brands fa-bitbucket"></i> Button
          </li>
          <li class="cursor-pointer" draggable="true" @dragstart="event.dataTransfer.setData('text/plain', 'Link')">
            <i class="fa-solid fa-link"></i> Link
          </li>
        </ul>
      </details>
    </div>

    <!-- Tab: Workflow -->
    <div >
      <h2 class="text-lg font-semibold mb-2">Workflow</h2>
      <details open class="border border-gray-300 rounded">
        <ul class="border-t border-gray-300 p-2 space-y-1">
          <li class="cursor-pointer" draggable="true" @dragstart="event.dataTransfer.setData('text/plain', 'Text')">
            <i class="fa-solid fa-font"></i> Text
          </li>
          <li class="cursor-pointer" draggable="true" @dragstart="event.dataTransfer.setData('text/plain', 'Button')">
            <i class="fa-brands fa-bitbucket"></i> Button
          </li>
          <li class="cursor-pointer" draggable="true" @dragstart="event.dataTransfer.setData('text/plain', 'Link')">
            <i class="fa-solid fa-link"></i> Link
          </li>
        </ul>
      </details>
    </div>

    
  </div>
</div>


    
  </template>
  
  <script>
  export default {
      data() {
          return {};
      },

      mounted() {},
      methods: {
          buttonplus(e) {
            console.log(e)
        }
      },
    };

    
    
  </script>
  