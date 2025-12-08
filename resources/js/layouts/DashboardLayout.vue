<template>
    <div>
        
        <div class="grid grid-cols-8 ">
                <!-- left side bar  ------>
                <div class="col-span-1 border-r-2 border-[#0000001F]">
                    
                    <div class="">
                        
                        <div class="mt-5"><SidebarEditor /></div>
                        
                    </div>
                </div>

                <!-- left side bar  ------>

                <!-- main content  ------>
                <div class=" col-span-7 gap-2 ">
                    <div class="">
                        <Header />
                    </div>
                        
                    <div class="grid grid-cols-12 ">
           
                    </div>
                    <!-- main content  ------>
                    <main>
                        <slot />
                    </main>
                </div>
                
            </div>
        
        <!-- <footer>My App Footer</footer> -->

     
    </div>
</template>

<script>
import Header from '../components/Header.vue';
import Sidebar from '../components/Sidebar.vue';
import SidebarEditor from '../components/SidebarEditor.vue';



export default {
    components: {
        Header,
        Sidebar,
        SidebarEditor,
    },
    data() {
        return {};
    },
};
</script>
