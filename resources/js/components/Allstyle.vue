<template>
    <div class="p-4 ">
       <!-- Tabs changes section  ------>
       <div class="flex rounded-lg  bg-[#0000000A] p-0.5 text-[#00000099] w-fit ">
           <div class=" p-4 py-2"><i class="fa-solid fa-briefcase mr-2"></i> Business Info</div>
           <div class=" text-[#BC6AE2] bg-[#fff] rounded-lg p-4 py-2 shadow-2"><i class="fa-solid fa-table-list mr-2"></i> Table Info</div>
           <div class=" p-4 py-2"><i class="fa-brands fa-wpforms mr-2"></i> Forms Info</div>
       </div>
       <!-- 1st side Basic form  ------>
       <div class="border-2 rounded-lg border-[#0000000A] p-4 mt-8 relative">
            <div class="flex justify-between align-middle">
                <h2 class="text-[20px]" >Table Information</h2>
                <div class="flex gap-5">
                    <div class="w-10 h-10 bg-gray-100 rounded-full flex justify-center items-center cursor-pointer select-none"><i class="fa-regular fa-trash-can"></i></div>
                    <div class="w-10 h-10 bg-gray-100 rounded-full flex justify-center items-center cursor-pointer select-none" @click="addRow">+</div>
                </div>
            </div>
           
           
            <div class="grid grid-cols-10 px-2">
                <div class="mr-2  py-2 col-span-3">Full Name</div>
                <div class="mr-2 pl-1 py-2 col-span-2">Business Type</div>
                <div class="mr-2 pl-1 py-2 col-span-1">Length</div>
                <div class="mr-2 pl-2 py-2 col-span-1">Checkbox</div>
                <div class="mr-2 pl-2 py-2 col-span-2">Timestamp</div>
                <div class="py-2 pl-2 col-span-1">Action</div>
            </div>
                
            
           
           <form action="" class=" relative " id="addRows" >
            
            <div class="grid grid-cols-10 rounded-xl border-1 p-1  border-[#e9e9e9] text-[14px]">
                <input type="text" class="mr-2  p-1  rounded-lg border-1  border-[#e9e9e9] bg-[#f3f3f3] col-span-3 " placeholder="Full Name ..." >
                <select name="" id="" class="mr-2 p-1  rounded-lg border-1  border-[#e9e9e9]  col-span-2">
                    <option value="" disabled selected>Business Type  ...</option>
                    <option value="">1</option>
                    <option value="">2</option>
                </select>
                <input type="text" class="mr-2 p-1  rounded-lg border-1  border-[#e9e9e9]  col-span-1 " placeholder="Length">
                <div class="mr-2 p-1  rounded-l col-span-1 text-center"><input type="checkbox" class="w-5 h-5 border-2  border-[#f7f7f7]  "></div>
                <select name="" id="" class="mr-2 p-1  rounded-lg border-1  border-[#e9e9e9]  col-span-2 bg-[#f3f3f3]">
                    <option value="" disabled selected>Timestamp</option>
                    <option value="">1</option>
                    <option value="">2</option>
                </select>
                <div  class="p-1 text-2xl  col-span-1 select-none"><div class="w-7 h-7 bg-gray-100 rounded-full flex justify-center items-center cursor-pointer">-</div></div>
            </div>
               


            
           
               <div class="absolute -bottom-20 -right-4 select-none">
                   <button type="submit" class=" bg-black p-2 px-14 text-white rounded-lg   cursor-pointer flex justify-center items-center"  >Next  <i class="pl-2 fa-solid fa-arrow-right-long"></i></button>
               </div>
               
           </form>
           <div class=" absolute -bottom-6 select-none">
                   <button  class="border-1 flex justify-center items-center gap-3 border-[#e9e9e9]  p-2 px-14  rounded-lg absolute   -left-4 cursor-pointer"  ><i class="fa-solid fa-arrow-left-long"></i> Previous</button>
            </div>
  
           
       </div>
       <!-- 1st side Basic form  ------->

   </div>
</template>
<script>
export default {
   name: "Maincontant",

   data() {
       return {
        
       };
   },

   mounted() {},
   methods: {
  addRow() {
    const rows = document.querySelector('#addRows');

    const rowHtml = `
      <div class="grid grid-cols-10 rounded-xl border p-1 border-[#e9e9e9] text-[14px] mt-2">
        <input type="text" class="mr-2 p-1 rounded-lg border border-[#e9e9e9] bg-[#f3f3f3] col-span-3" placeholder="Full Name ..." >
        <select class="mr-2 p-1 rounded-lg border border-[#e9e9e9] col-span-2">
          <option value="" disabled selected>Business Type ...</option>
          <option value="">1</option>
          <option value="">2</option>
        </select>
        <input type="text" class="mr-2 p-1 rounded-lg border border-[#e9e9e9] col-span-1" placeholder="Length">
        <div class="mr-2 p-1 col-span-1 text-center">
          <input type="checkbox" class="w-5 h-5 border-2 border-[#f7f7f7]">
        </div>
        <select class="mr-2 p-1 rounded-lg border border-[#e9e9e9] col-span-2 bg-[#f3f3f3]">
          <option value="" disabled selected>Timestamp</option>
          <option value="">1</option>
          <option value="">2</option>
        </select>
        <div class="p-1 text-2xl col-span-1">
          <div class="w-7 h-7 bg-gray-100 rounded-full flex justify-center items-center cursor-pointer select-none" onclick="this.closest('.grid').remove()">-</div>
        </div>
      </div>
    `;

    const temp = document.createElement('div');
    temp.innerHTML = rowHtml.trim(); // Turn string into DOM nodes

    const newRow = temp.firstChild;
    rows.appendChild(newRow); // Add to the page
  }
},

};
</script>