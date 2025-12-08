<template>
    <div
      class="m-20 border border-gray-200 h-[80vh] relative bg-white"
      @dragover.prevent
      @drop="handleDrop"
      ref="dropArea"
    >
      <div v-if="droppedItems.length === 0" class="text-gray-400 absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 select-none">
        Drop your items here anywhere
      </div>
  
      <div
        v-for="(item, index) in droppedItems"
        :key="item.id"
        :style="{
          position: 'absolute',
          top: item.y + 'px',
          left: item.x + 'px',
          width: item.width + 'px',
          height: item.height + 'px',
          cursor: 'move',
          padding: '8px',
          border: '1px solid #ccc',
          backgroundColor: 'white',
          userSelect: 'none',
        }"
        draggable="true"
        @dragstart="dragStartItem($event, index)"
        @dragend="dragEndItem"
      >
        {{ item.type }}
        
        <!-- Resize handle -->
        <div 
          class="absolute right-0 bottom-0 w-3 h-3 bg-blue-500 cursor-se-resize"
          @mousedown="startResize($event, index)"
        ></div>
      </div>
    </div>
  </template>
  
  <script>
  export default {
    layout: "DashboardLayout",
    data() {
      return {
        droppedItems: [],
        dragItemIndex: null,
        offsetX: 0,
        offsetY: 0,
        isResizing: false,
        resizingItemIndex: null,
        startWidth: 0,
        startHeight: 0,
        startX: 0,
        startY: 0,
      };
    },
    methods: {
      handleDrop(event) {
        const itemType = event.dataTransfer.getData("text/plain");
        if (!itemType) return;
  
        const dropAreaRect = this.$refs.dropArea.getBoundingClientRect();
  
        const x = event.clientX - dropAreaRect.left;
        const y = event.clientY - dropAreaRect.top;
  
        this.droppedItems.push({
          id: Date.now() + Math.random(),
          type: itemType,
          x,
          y,
          width: 100, // Default width
          height: 50, // Default height
        });
      },
      dragStartItem(event, index) {
        if (this.isResizing) return; // Don't drag if we're resizing
        
        this.dragItemIndex = index;
  
        const elRect = event.target.getBoundingClientRect();
        this.offsetX = event.clientX - elRect.left;
        this.offsetY = event.clientY - elRect.top;
  
        const img = new Image();
        img.src = "data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMSIgaGVpZ2h0PSIxIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjwvc3ZnPg==";
        event.dataTransfer.setDragImage(img, 0, 0);
      },
      dragEndItem(event) {
        if (this.dragItemIndex === null) return;
  
        const dropAreaRect = this.$refs.dropArea.getBoundingClientRect();
  
        let newX = event.clientX - dropAreaRect.left - this.offsetX;
        let newY = event.clientY - dropAreaRect.top - this.offsetY;
  
        // Clamp to container bounds
        newX = Math.max(0, Math.min(newX, dropAreaRect.width - this.droppedItems[this.dragItemIndex].width));
        newY = Math.max(0, Math.min(newY, dropAreaRect.height - this.droppedItems[this.dragItemIndex].height));
  
        this.droppedItems[this.dragItemIndex].x = newX;
        this.droppedItems[this.dragItemIndex].y = newY;
  
        this.dragItemIndex = null;
      },
      startResize(event, index) {
        event.stopPropagation();
        this.isResizing = true;
        this.resizingItemIndex = index;
        
        const item = this.droppedItems[index];
        this.startWidth = item.width;
        this.startHeight = item.height;
        this.startX = event.clientX;
        this.startY = event.clientY;
  
        document.addEventListener('mousemove', this.handleResize);
        document.addEventListener('mouseup', this.stopResize);
      },
      handleResize(event) {
        if (!this.isResizing) return;
        
        const item = this.droppedItems[this.resizingItemIndex];
        const deltaX = event.clientX - this.startX;
        const deltaY = event.clientY - this.startY;
        
        // Calculate new dimensions (minimum 50px)
        const newWidth = Math.max(50, this.startWidth + deltaX);
        const newHeight = Math.max(30, this.startHeight + deltaY);
        
        // Update item dimensions
        item.width = newWidth;
        item.height = newHeight;
      },
      stopResize() {
        this.isResizing = false;
        this.resizingItemIndex = null;
        
        document.removeEventListener('mousemove', this.handleResize);
        document.removeEventListener('mouseup', this.stopResize);
      }
    },
    beforeDestroy() {
      // Clean up event listeners
      document.removeEventListener('mousemove', this.handleResize);
      document.removeEventListener('mouseup', this.stopResize);
    }
  };
  </script>