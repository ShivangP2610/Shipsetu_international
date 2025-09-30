<template>
    <div class="wrapper">
        <Sidebar />
        <div class="main-panel">
            <Header />
            <router-view />
            <Footer />
        </div>
    </div>
</template>
<script>
import Sidebar from './Sidebar.vue';
import Header from './Header.vue';
import Footer from './Footer.vue';
export default {
    name: "LayoutComp",
    components:{
        Sidebar , Header , Footer
    },
}
</script>
<style>

</style>