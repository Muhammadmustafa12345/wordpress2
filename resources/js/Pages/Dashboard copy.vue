<template>
    <div class=" ">
        <div class="grid grid-cols-12 mt-2" >

            <!-- left side bar  ------>
            <div class="col-span-2 border-r-2 border-[#0000001F]">
                <!-- Side Bar ------>
                
            </div>
            <!-- left side bar  ------>

            <!-- main content  ------>
            <div class=" col-span-8 gap-2 border-t-2 border-[#0000001F] ">
                
               <div class="p-4 ">
                <!-- Tabs changes section  ------>
                <div class="flex rounded-lg  bg-[#0000000A] p-0.5 text-[#00000099] w-fit ">
                    <div class="text-[#BC6AE2] bg-[#fff] rounded-lg p-4 py-2 shadow-2"><i class="fa-solid fa-briefcase mr-2"></i> Business Info</div>
                    <div class=" p-4 py-2"><i class="fa-solid fa-table-list mr-2"></i> Table Info</div>
                    <div class=" p-4 py-2"><i class="fa-brands fa-wpforms mr-2"></i> Forms Info</div>
                </div>
                <!-- 1st side Basic form  ------>
                <div class="border-2 rounded-lg border-[#0000000A] p-4 mt-8 w-[800px]">
                    <h2 class="text-[20px]" >Basic Business Information</h2>
                    <form action="" class="mt-4 " >
                        <div class="flex gap-6">
                            <div class="flex flex-col w-2xl">
                                <label for="">Business Name:</label>
                                <input type="text" class="p-2   rounded-lg bg-[#f7f7f7] mt-1">
                            </div>
                            <div class="flex flex-col w-2xl">
                                <label for=" ">Email Address:</label>
                                <input type="text" class="p-2   rounded-lg bg-[#f7f7f7] mt-1">
                            </div>
                        </div>
                        <div class="flex gap-6">
                            <div class="flex flex-col mt-3 w-2xl">
                                <label for=" ">Phone Number:</label>
                                <input type="text" class="p-2  rounded-lg bg-[#f7f7f7] mt-1">
                            </div>
                            <div class="flex flex-col mt-2 w-2xl">
                                <label for=" ">address:</label>
                                <input type="text" class="p-2  rounded-lg bg-[#f7f7f7] mt-1">
                            </div>
                        </div>

                        <div class="flex gap-6">
                            <div class="flex flex-col mt-3 w-2xl">
                                <label for=" ">city:</label>
                                <input type="text" class="p-2  rounded-lg bg-[#f7f7f7] mt-1">
                            </div>
                            <div class="flex flex-col mt-2 w-2xl">
                                <label for=" ">province:</label>
                                <input type="text" class="p-2  rounded-lg bg-[#f7f7f7] mt-1">
                            </div>
                        </div>

                        <div class="flex gap-6">
                            <div class="flex flex-col mt-3 w-2xl">
                                <label for=" ">country:</label>
                                <input type="text" class="p-2  rounded-lg bg-[#f7f7f7] mt-1">
                            </div>
                            <div class="flex flex-col mt-2 w-2xl">
                                <label for=" ">zip_code:</label>
                                <input type="text" class="p-2  rounded-lg bg-[#f7f7f7] mt-1">
                            </div>
                        </div>

                        <div class="flex gap-6">
                            <div class="flex flex-col mt-3 w-2xl">
                                <label for=" ">theme_mode:</label>
                                <input type="text" class="p-2  rounded-lg bg-[#f7f7f7] mt-1">
                            </div>
                            <div class="flex flex-col mt-2 w-2xl">
                                <label for=" ">is_sidebar:</label>
                                <input type="text" class="p-2  rounded-lg bg-[#f7f7f7] mt-1">
                            </div>
                        </div>
                        
                        <div class="flex gap-6 pb-14" >
                            <div class="flex flex-col mt-3 w-2xl">
                                <label for=" ">Upload Your Business Logo:</label>
                                
                                <div class="relative pt-2">
                                    
                                    <button class="flex items-center gap-2 px-4 py-2 bg-blue-50 text-blue-600 rounded-md shadow-sm hover:bg-blue-100 absolute">
                                    <!-- Cloud Upload Icon ------>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M7 16a4 4 0 01-.88-7.88A5 5 0 1116.88 9H17a4 4 0 010 8H7zm5-11v8m0 0l-3-3m3 3l3-3" />
                                    </svg>
                                    Upload From PC
                                    </button>
                                    <input type="file" class="w-[173px] p-2  rounded-lg bg-[#f7f7f7]   absolute opacity-0 cursor-pointer">
                                </div>
                                
                            </div>
                            <div class="mt-2 w-2xl">
                                
                            </div>
                        </div>
                    
                        <div class="flex justify-end relative">
                            <button type="submit" class=" bg-black p-2 px-14 text-white rounded-lg absolute top-8  -right-4 cursor-pointer"  >Next  <i class="fa-solid fa-arrow-right-long"></i></button>
                        </div>
                        
                    </form>
                    
                </div>
                <!-- 1st side Basic form  ------->

               </div>
            </div>
            <!-- main content  ------>

            <!-- Right Side bar  ------>
            <div class="flex col-span-2 gap-2  bg-yellow-200">
               <!-- Tab Settings  ------>
            </div>
            <!-- Right Side bar  ------>

        </div>
    </div>
</template>

<script>


export default {
    name: "Dashboard",
    layout: "DashboardLayout",
    data() {
        return {};
    },

    mounted() {},
    methods: {
        buttonplus() {
      alert('Button clicked!');
    }
    },
};
</script>
