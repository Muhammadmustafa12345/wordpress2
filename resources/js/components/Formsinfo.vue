<template>
    <div class="p-4 mt-20">
        <div class="grid grid-cols-12">
            <div class="col-span-10">
                 <!-- Tabs changes section  ------>
            <div class="flex rounded-lg  bg-[#0000000A] p-0.5 text-[#00000099] w-fit ">
                <div class=" p-4 py-2"><i class="fa-solid fa-briefcase mr-2"></i> Business Info</div>
                <div class=" p-4 py-2"><i class="fa-solid fa-table-list mr-2"></i> Table Info</div>
                <div class="  text-[#BC6AE2] bg-[#fff] rounded-lg p-4 py-2 shadow-2"><i class="fa-brands fa-wpforms mr-2"></i> Forms Info</div>
            </div>
            <!-- 1st side Basic form  ------>
            <div class="border-2 rounded-lg border-[#0000000A] p-4 mt-8 relative h-96">
                    <div class="">
                        <h2 class="text-[20px]" >Form Information</h2>
                        
                    </div>
                
                <form action="" class="  " id="addRows" >
                    
                    

                    
                
                    <div class="absolute -bottom-16 -right-4 select-none">
                        <button type="submit" class=" bg-black p-2 px-14 text-white rounded-lg   cursor-pointer flex justify-center items-center"  >Next  <i class="pl-2 fa-solid fa-arrow-right-long"></i></button>
                    </div>
                    
                </form>
                <div class=" absolute -bottom-6 select-none">
                        <button  class="border-1 flex justify-center items-center gap-3 border-[#e9e9e9]  p-2 px-14  rounded-lg absolute   -left-4 cursor-pointer"  ><i class="fa-solid fa-arrow-left-long"></i> Previous</button>
                    </div>
        
                
            </div>
            </div>
            <div class="col-span-2 px-4">
                <div class="flex items-center text-center">
                    <div class="text-center w-2xl p-2"><p>Style</p></div>
                    <div class="bg-gray-100 w-2xl p-2"><p>Interactions</p></div>
                </div>
                <form action="" class="mt-5">
                    <div>
                        <label for="">Edit Text:</label><br />
                        <input type="text" class="bg-gray-100 rounded-lg p-1 mt-2">
                    </div>
                    <div class="mt-5">
                        <label for="">Edit Color:</label><br />
                        
                        <div class="cp_wrapper mt-2">
                        <input type="color" name="cp_1" value="#ff8888"  id="select-color"/>
                        <input type="number" id="opacity-color" placeholder="100%">
                        </div>
                    </div>
                </form>
                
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
 
},

};
</script>

<style>
#select-color {
    padding: 0;
    width: 65px;
    height: 65px;
    margin: -25%;
}
.cp_wrapper {
    overflow: hidden;
    width: 2em;
    height: 2em;
    border-radius: 3px;

    border: 4px solid white;
    padding: 6px;
    width: 200px;
    outline: 1px solid #cbcacaad;
    position: relative;

}
#opacity-color{
    position: absolute;
    top: 0px;
    right: 0px;
    border-left: 2px solid #80808052;
    padding-left: 10px;
    width: 70px;
}
</style>