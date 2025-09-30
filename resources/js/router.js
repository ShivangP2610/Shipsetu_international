import Dashboard from "./views/Dashboard.vue";
import Login from "./views/Login.vue";
import Layout from "./components/AdminPanel/Layout.vue";
import DataTabel from "./views/DataTabel.vue";
import Orders from "./views/Orders.vue";
import Addorder from "./views/Addorder.vue";
import CityComp from "./views/CityComp.vue";
import CountryComp from "./views/CountryComp.vue";
import AllServices from "./views/AllServices.vue";
import AllVendor from "./views/AllVendor.vue";
import AllCustomer from "./views/AllCustomer.vue";
import AllProduct from "./views/AllProduct.vue";
import AllInvoice from "./views/AllInvoice.vue";
import InvoiceDownload from "./views/InvoiceDownload.vue";
import AddInvoice from "./views/AddInvoice.vue";
import OrderInvoice from "./views/OrderInvoice.vue";
import AccountShipperInvoice from "./views/AccountShipperInvoice.vue";
import BoxLabel from "./views/BoxLabel.vue";
import NonDg from "./views/NonDg.vue";
import AuthLetter from "./views/AuthLetter.vue";
import BoxPdfCopy from "./views/BoxPdfCopy.vue";
import AuthLetterExcel from "./views/AuthLetterExcel.vue";
// 05-07-2025
import ServiceRate from "./views/ServiceRate.vue";
import PaidReport from "./views/PaidReport.vue";
import CustomerReport from "./views/CustomerReport.vue";

//21-07-2025
import CustomerAirwayReports from "./views/CustomerAirwayReports.vue";
// 25-07-2025
import KasarVatav from "./views/KasarVatav.vue";
// shivang 08-08-2025
import AllPincode from "./views/AllPincode.vue";
// shivang 18-08-2025
import EcomServices from "./views/EcomServices.vue";
import ServiceEcomRate from "./views/ServiceRateEcom.vue";
// shivang 22-08-2025
import EcomCountry from "./views/EcomCountry.vue";





import { createRouter , createWebHistory } from "vue-router";


const routes = [
    {
        path:"/",
        component:Layout,
        meta:{requiresAuth:true},
        children:[
            {name:"Dashboard",path:"/",component:Dashboard},
            {name:"DataTable",path:"/datatable",component:DataTabel},
            {name:"Orders",path:"/orders",component:Orders},
            {name:"Addorder",path:"/addorder",component:Addorder},
            {name:"CityComp",path:"/city",component:CityComp},
            {name:"CountryComp",path:"/country",component:CountryComp},
            {name:"AllServices",path:"/allservices",component:AllServices},
            {name:"AllVendor",path:"/allvendor",component:AllVendor},
            {name:"AllCustomer",path:"/allcustomer",component:AllCustomer},
            {name:"AllProduct",path:"/allproduct",component:AllProduct},
            {name:"AllInvoice",path:"/allinvoice",component:AllInvoice},
            {name:"InvoiceDownload",path:"/invoice",component:InvoiceDownload}, // full invoice
            {name:"AddInvoice",path:"/addinvoice",component:AddInvoice},
            {name:"OrderInvoice",path:"/orderinvoice",component:OrderInvoice},  // orderinvoice
            {name:"AccountShipperInvoice",path:"/accountshippercopy",component:AccountShipperInvoice}, //acount shippercopy
            {name:"BoxLabel",path:'/boxlabel',component:BoxLabel}, // labelcopy
            {name:"NonDg",path:"/nondg",component:NonDg},  // nondg
            {name:"AuthLetter",path:"/authletter",component:AuthLetter}, //auth lateer
            {name:"BoxPdfCopy",path:"/boxpdfcopy",component:BoxPdfCopy},  // box pdf copy
            {name:"AuthLetterExcel",path:"/authletterexcel",component:AuthLetterExcel},

            // shivang 05-07-2025
            {name:"ServiceRate",path:"/servicerate/:service_id",component:ServiceRate},
            {name:"PaidReport",path:"/reports",component:PaidReport},
            {name:"CustomerReport",path:"/cust_reports",component:CustomerReport},
            {name:"CustomerAirwayReports",path:"/cust_airway",component:CustomerAirwayReports},

            // shivang 25-07-2025 KasarVatav
            {name:"KasarVatav",path:"/kasar_vatav",component:KasarVatav},
            // shivang 08-08-2025
            {name:"AllPincode",path:"/all_pincode",component:AllPincode},
            // bhupendra 18-08-2025
            {name:"EcomServices",path:"/ecom_services",component:EcomServices},
            {name:"ServiceEcomRate",path:"/ecom_services_rate/:ecom_service_id",component:ServiceEcomRate},
            {name:"EcomCountry",path:"/ecom_country",component:EcomCountry},
            
            

        ]
    },
    {
        name:"Login",
        path:"/login",
        component:Login,
        meta:{requiresGuest:true}
    }
];

const router = createRouter({
    history:createWebHistory(),
    routes
});

router.beforeEach((to, from, next) => {
    const userSession = sessionStorage.getItem('fulldata')

    if (to.meta.requiresAuth && !userSession) {
      next('/login')
    } else if (to.meta.requiresGuest && userSession) {
      next('/')
    } else {
      next()
    }
  })

export default router;
