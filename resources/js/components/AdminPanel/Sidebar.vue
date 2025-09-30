<template>
    <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="dark">
                <router-link to="/" class="logo">
                    <img :src="logo" alt="navbar brand" class="navbar-brand" height="20" />
                </router-link>

                <div class="nav-toggle">
                    <button class="btn btn-toggle toggle-sidebar">
                        <i class="gg-menu-right"></i>
                    </button>
                    <button class="btn btn-toggle sidenav-toggler">
                        <i class="gg-menu-left"></i>
                    </button>
                </div>
                <button class="topbar-toggler more">
                    <i class="gg-more-vertical-alt"></i>
                </button>
            </div>
            <!-- End Logo Header -->
        </div>
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
            <div class="sidebar-content">
                <ul class="nav nav-secondary">
                    <!-- <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="fa fa-ellipsis-h"></i>
                        </span>
                        <h4 class="text-section">Components</h4>
                    </li> -->

                    <!-- shivang start -->
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#orders">
                            <i class="fas fa-pen-square"></i>
                            <p>Orders</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="orders">
                            <ul class="nav nav-collapse">
                                <li>
                                <router-link
                                    to="/addorder"
                                    @click="handleAddOrderClick"
                                >
                                    <span class="sub-item">Add Orders</span>
                                </router-link>
                                </li>
                                <li>
                                    <router-link to="/orders" >
                                      <span class="sub-item">International Orders</span>
                                    </router-link>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#master">
                            <i class="fas fa-layer-group"></i>
                            <p>Master</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="master">
                            <ul class="nav nav-collapse">
                                <li>
                                    <router-link to="/city">
                                        <span class="sub-item">Shipping City</span>
                                    </router-link>
                                    <router-link to="/country">
                                        <span class="sub-item">Shipping Country</span>
                                    </router-link>
                                    <router-link to="/allservices">
                                        <span class="sub-item">All Services</span>
                                    </router-link>

                                    <router-link to="/allvendor">
                                        <span class="sub-item">All Vendor</span>
                                    </router-link>

                                    <router-link to="/allcustomer">
                                        <span class="sub-item">All Customer</span>
                                    </router-link>

                                    <router-link to="/allproduct">
                                        <span class="sub-item">All Product</span>
                                    </router-link>
                                    
                                    <router-link to="/all_pincode">
                                        <span class="sub-item">All Pincode</span>
                                    </router-link>

                                    <!-- <a href="forms/forms.html">
                                        <span class="sub-item">International Ecom</span>
                                    </a>
                                    <a href="forms/forms.html">
                                        <span class="sub-item">Terms && Condition</span>
                                    </a> -->
                                </li>
                            </ul>
                        </div>
                    </li>
                    
                    <!-- shivnag 18-08-2025 -->
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#ecommaster">
                            <i class="fas fa-layer-group"></i>
                            <p>Ecom Master</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="ecommaster">
                            <ul class="nav nav-collapse">
                                <li>
                                    <router-link to="/ecom_services">
                                        <span class="sub-item">Ecom Services</span>
                                    </router-link>
                                    <router-link to="/ecom_country">
                                        <span class="sub-item">Ecom Country</span>
                                    </router-link>


                                </li>
                            </ul>
                        </div>
                    </li>

                    <!-- shivang end  -->
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#invoice">
                            <i class="fas fa-layer-group"></i>
                            <p>All Invoice</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="invoice">
                            <ul class="nav nav-collapse">
                                <li>
                                    <router-link to="/allinvoice">
                                        <span class="sub-item">All Invoice</span>
                                    </router-link>
                                </li>

                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#reports">
                            <i class="fas fa-layer-group"></i>
                            <p>Reports</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="reports">
                            <ul class="nav nav-collapse">
                                <li>
                                    <router-link to="/reports">
                                        <span class="sub-item">Reports</span>
                                    </router-link>
                                </li>
                                <li>
                                    <router-link to="/cust_reports">
                                        <span class="sub-item"> Customer Billing</span>
                                    </router-link>
                                </li>

                                <li>
                                    <router-link to="/cust_airway">
                                        <span class="sub-item"> Customer Airway</span>
                                    </router-link>
                                </li>

                                <li>
                                    <router-link to="/kasar_vatav">
                                        <span class="sub-item"> Kasar Vatav Reports</span>
                                    </router-link>
                                </li>

                            </ul>
                        </div>
                    </li>

                </ul>
            </div>
        </div>
    </div>
</template>
<script>
import logo from '@/assets/img/kaiadmin/logo_light.svg';
// import logo from '@/assets/Ships';
export default {
    name: "SidebarComp",
    data(){
        return{
            logo
        }
    },
    methods: {
        handleAddOrderClick() {
        const isOnAddOrderWithQuery = this.$route.name === 'Addorder' && this.$route.query.id;

        if (isOnAddOrderWithQuery) {
            // Navigate to the same route but without query
            this.$router.push({ name: 'Addorder', query: {} });
        } else if (this.$route.name !== 'Addorder') {
            // Navigate to Addorder route normally
            this.$router.push({ name: 'Addorder' });
        } else {
            // Already on Addorder without query — just reload
            window.location.reload();
        }
        // window.location.reload();
        }

    }

}
</script>
<style>

</style>
