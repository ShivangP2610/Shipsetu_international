<template>
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Orders</h3>
                <ul class="breadcrumbs mb-3">
                    <li class="nav-home">
                        <!-- <a href="#">
                            <i class="icon-home"></i>
                        </a> -->
                        <router-link to="/"><i class="icon-home"></i></router-link>
                    </li>
                    <li class="separator">
                        <i class="icon-arrow-right"></i>
                    </li>
                    <li class="nav-item">
                        <a href="#">Orders</a>
                    </li>
                    <li class="separator">
                        <i class="icon-arrow-right"></i>
                    </li>
                    <li class="nav-item">
                        <!-- <a href="#">{{ this.currentTab }} Orders</a> -->
                        <a href="#">{{ currentTab.charAt(0).toUpperCase() + currentTab.slice(1) }} Orders</a>
                    </li>
                </ul>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link" id="pills-home-tab" data-bs-toggle="pill"
                                        href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true"
                                        @click="currentTab = 'pickup'">Pickup<span>{{ this.pickupcount
                                            }}</span></a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link active" id="pills-profile-tab" data-bs-toggle="pill"
                                        href="#pills-profile" role="tab" aria-controls="pills-profile"
                                        aria-selected="false" @click="currentTab = 'booking'">Booking<span>{{
                                            this.bookingcount }}</span></a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="pills-contact-tab" data-bs-toggle="pill"
                                        href="#pills-contact" role="tab" aria-controls="pills-contact"
                                        aria-selected="false" @click="currentTab = 'cancel'">Cancel<span>{{
                                            this.cancelcount }}</span></a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="hedarecom">
                                <div class="exportbutton">
                                    <button @click="exportToCSV">CSV</button>
                                    <button @click="exportToExcel" class="buttonmain">Excel</button>
                                    <button @click="exportToPDF" class="buttonmain">PDF</button>
                                </div>
                                <div>
                                    <input v-model="searchValue" type="text" placeholder="Search here..."
                                        style="margin-bottom: 10px; padding: 6px 12px; border: 1px solid #ccc; border-radius: 4px;" />
                                </div>

                            </div>
                            <div class="tab-content mt-2 mb-3" id="pills-tabContent">
                                <!-- pickup -->
                                <div class="tab-pane fade" id="pills-home" role="tabpanel"
                                    aria-labelledby="pills-home-tab">

                                    <div class="easy-table-wrapper">
                                        <EasyDataTable
                                        border-cell
                                         table-class-name="customize-table"
                                         :headers="headers"
                                         :items="pickuporder"
                                         :rows-per-page=10
                                        :buttons-pagination=true
                                        theme-color="#1d90ff"
                                        :search-value="searchValue"
                                        :search-field="searchField">
                                            <template #header="header">
                                                {{ header.text.toUpperCase() }}
                                            </template>
                                            <template #header-checkbox="{ id }">
                                                <input type="checkbox" :value="id" />
                                            </template>
                                            <template #item-checkbox="{ id }">
                                                <input type="checkbox" :value="id" />
                                            </template>
                                            <template #item-created_at="{ created_at }">
                                            {{
                                                new Date(created_at).toLocaleString('en-GB', {
                                                day: '2-digit',
                                                month: '2-digit',
                                                year: 'numeric',
                                                hour: '2-digit',
                                                minute: '2-digit',
                                                hour12: true
                                                })
                                            }}
                                            </template>

                                            <template #item-Action="{ id }">
                                            <div class="actionbutton">
                                                <button @click="bookNow(id)"
                                                class="text-black px-4 py-2 rounded bg-white"
                                                >Book Now</button>

                                                <div class="closebutton1">
                                                    <button @click="showSweetAlertpickup(id)"><i class="fas fa-window-close"></i></button>
                                                </div>
                                            </div>
                                            </template>

                                        </EasyDataTable>
                                    </div>
                                </div>

                                <!-- booking -->
                                <div class="tab-pane fade show active" id="pills-profile" role="tabpanel"
                                    aria-labelledby="pills-profile-tab">

                                    <div class="easy-table-wrapper">
                                        <EasyDataTable
                                            border-cell
                                            :buttons-pagination="true"
                                            :headers="bookheader"
                                            :items="bookingorder"
                                            :rows-per-page=10
                                            theme-color="#1d90ff"
                                            table-class-name="customize-table"
                                            :search-value="searchValue"
                                            :show-expand="true"
                                            >
                                            <template #header="bookheader">
                                                {{ bookheader.text.toUpperCase() }}
                                            </template>

                                            <template #header-checkbox>
                                                <input
                                                    type="checkbox"
                                                    @change="toggleSelectAll"
                                                    :checked="pickupselectedIds.length === bookingorder.length"
                                                />
                                            </template>
                                            <template #item-checkbox="{ book_id }">
                                                <input type="checkbox" :value="book_id" v-model="pickupselectedIds">
                                            </template>
                                            <template #expand="bookingorder">
                                                <div style="padding: 5px">

                                                    <table class="table table-bordered mt-2 ">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col">Shipper Details</th>
                                                                <th scope="col">Consignee Details</th>
                                                                <th scope="col">Dimension</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>

                                                                <td><strong>Name : </strong>{{ bookingorder.shipper_personname }}</td>
                                                                <td><strong>Name : </strong>{{ bookingorder.consignee_personname }}</td>
                                                                <td rowspan="5" >
                                                                    <div v-for="(dim, index) in bookingorder.dimensions" :key="index" style="margin-bottom: 15px;" class="dimensiondata">
                                                                        <p><strong>Box No :</strong> {{ dim.box_no }}</p>
                                                                        <!-- <p><strong>Pcs :</strong> {{ index += 1  }}</p> -->
                                                                        <p><strong>Parcel No :</strong> {{ dim.parcel_no }}</p>
                                                                        <p><strong>Dimensions :</strong> {{ dim.l_cm }} × {{ dim.b_cm }} × {{ dim.h_cm }}</p>
                                                                        <p><strong>Actual Weight :</strong> {{ dim.actual_wt }}</p>
                                                                        <p><strong>Chargeable Weight :</strong> {{ dim.chargeable_kg }}</p>
                                                                        <hr v-if="index !== bookingorder.dimensions.length + 1" />
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Address : </strong>{{ bookingorder.shipper_address1 }}</td>
                                                                <td><strong>Address : </strong>{{ bookingorder.consignee_address1 }}</td>

                                                            </tr>
                                                            <tr>
                                                                <td><strong>City : </strong>{{ bookingorder.shipper_city }}</td>
                                                                <td><strong>City : </strong>{{ bookingorder.consignee_city }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Country : </strong>{{ bookingorder.shipper_entercountry }}</td>
                                                                <td><strong>Country : </strong>{{ bookingorder.consignee_country }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Phone No : </strong>{{ bookingorder.shipper_phoneno }}</td>
                                                                <td><strong>Phone No : </strong>{{ bookingorder.phoneno }}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </template>
                                            <!-- action button -->
                                            <template #item-Action="{book_id , lebelurl}">
                                                <div class="actionbutton">

                                                    <div class="dropdown">
                                                        <button
                                                            class="btn btn-icon btn-clean"
                                                            type="button"
                                                            id="dropdownMenuButton"
                                                            data-bs-toggle="dropdown"
                                                            aria-haspopup="true"
                                                            aria-expanded="false"
                                                        >
                                                            <i class="fas fa-ellipsis-h iconcolor"></i>
                                                        </button>
                                                        <div
                                                            class="dropdown-menu"
                                                            aria-labelledby="dropdownMenuButton"
                                                        >
                                                            <a class="dropdown-item btn btn-primary"  @click="InvoiceDownload(book_id)">Invoice</a>
                                                            <a class="dropdown-item btn btn-primary" @click="accountcopyDownload(book_id)">A&S Copy</a>
                                                            <a class="dropdown-item btn btn-primary" @click="boxlabelDownload(book_id)">Labels</a>
                                                            <a class="dropdown-item btn btn-primary" @click="nondgDownload(book_id)">NONDG</a>
                                                            <a class="dropdown-item btn btn-primary" @click="pdfDownload(book_id)">PDF</a>
                                                            <!-- <a class="dropdown-item btn btn-primary" @click="authletterDownload(book_id)">AuthLaters</a> -->
                                                            <a class="dropdown-item btn btn-primary" @click="authletterexcelDownload(book_id)">AuthLaters Excel</a>
                                                            <a class="dropdown-item btn btn-primary" :href="lebelurl" target="_blank">Skynet Labels</a>
                                                        </div>
                                                    </div>
                                                    <div class="closebutton">
                                                        <button @click="showSweetAlert(book_id)"><i class="fas fa-window-close"></i></button>
                                                    </div>
                                                    <div class="closebutton">
                                                         <button @click="editdata(book_id)"><i class="fa-solid fa-pen-to-square"></i></button>
                                                    </div>
                                                </div>
                                            </template>
                                        </EasyDataTable>
                                    </div>

                                </div>

                                <!-- cancel -->
                                <div class="tab-pane fade" id="pills-contact" role="tabpanel"
                                    aria-labelledby="pills-contact-tab">

                                    <div class="easy-table-wrapper">
                                      <EasyDataTable
                                        :headers="cancelheader"
                                        :items="cancelorder"
                                        border-cell
                                        table-class-name="customize-table"
                                        :search-value="searchValue"
                                        :search-field="searchField"
                                        :rows-per-page=10
                                        :buttons-pagination=true
                                        theme-color="#1d90ff"
                                        :show-expand="true"
                                      >
                                        <template #header="cancelheader">
                                            {{ cancelheader.text.toUpperCase() }}
                                        </template>
                                        <template #header-checkbox>
                                            <input
                                                type="checkbox"
                                                @change="toggleSelectAllcancel"
                                                :checked="cancelselectedIds.length === cancelorder.length"
                                            />
                                        </template>
                                        <template #item-checkbox="{book_id}">
                                         <input type="checkbox" :value="book_id" v-model="cancelselectedIds">
                                        </template>
                                        <template #expand="cancelorder">
                                            <div style="padding: 5px">

                                                    <table class="table table-bordered mt-2 ">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col">Shipper Details</th>
                                                                <th scope="col">Consignee Details</th>
                                                                <th scope="col">Dimension</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>

                                                                <td><strong>Name : </strong>{{ cancelorder.shipper_personname }}</td>
                                                                <td><strong>Name : </strong>{{ cancelorder.consignee_personname }}</td>
                                                                <td rowspan="5" >
                                                                    <div v-for="(dim, index) in cancelorder.dimensions" :key="index" style="margin-bottom: 15px;" class="dimensiondata">
                                                                        <p><strong>Box No :</strong> {{ dim.box_no }}</p>
                                                                        <!-- <p><strong>Pcs :</strong> {{ index += 1  }}</p> -->
                                                                        <p><strong>Parcel No :</strong> {{ dim.parcel_no }}</p>
                                                                        <p><strong>Dimensions :</strong> {{ dim.l_cm }} × {{ dim.b_cm }} × {{ dim.h_cm }}</p>
                                                                        <p><strong>Actual Weight :</strong> {{ dim.actual_wt }}</p>
                                                                        <p><strong>Chargeable Weight :</strong> {{ dim.chargeable_kg }}</p>
                                                                        <hr v-if="index !== cancelorder.dimensions.length + 1" />
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Address : </strong>{{ cancelorder.shipper_address1 }}</td>
                                                                <td><strong>Address : </strong>{{ cancelorder.consignee_address1 }}</td>

                                                            </tr>
                                                            <tr>
                                                                <td><strong>City : </strong>{{ cancelorder.shipper_city }}</td>
                                                                <td><strong>City : </strong>{{ cancelorder.consignee_city }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Country : </strong>{{ cancelorder.shipper_entercountry }}</td>
                                                                <td><strong>Country : </strong>{{ cancelorder.consignee_country }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Phone No : </strong>{{ cancelorder.shipper_phoneno }}</td>
                                                                <td><strong>Phone No : </strong>{{ cancelorder.phoneno }}</td>
                                                            </tr>
                                                        </tbody>
                                                        </table>
                                            </div>
                                        </template>

                                      </EasyDataTable>
                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
//pdf
import { jsPDF } from 'jspdf'
import { autoTable } from 'jspdf-autotable'
// csv
import Papa from 'papaparse' // For CSV export
import { saveAs } from 'file-saver' // For saving CSV file
// excel
import * as XLSX from 'xlsx'  // For Excel export

// for api call
import axios from 'axios';

import invoicedata from '@/utily/invoicedata';
import orderdata from '../utily/orderdata';
import salespaiddata from '../utily/salespaiddata';
import getsalespaid from '../utily/getsalespaid'
// require('bootstrap-notify')



export default {
    /* global swal */
    name: "OrdersComp",
    data() {
        return {
            pickupselectedIds: [],
            cancelselectedIds: [],
            currentTab: 'booking',
            searchField: ["name", "password"],
            searchValue: "",
            pickupcount: 0,
            bookingcount: 0,
            cancelcount: 0,
            headers: [],
            pickuporder: [],
            bookheader:[],
            bookingorder: [],
            cancelheader:[],
            cancelorder:[]
        }
    },
    mounted() {
        this.fetchpickuporder();
        this.fetchbookingorder();
        this.fetchcancelorder();
        this.addpickupdata();
    },
    methods: {
        //toglling
        toggleSelectAll(event) {

            if (event.target.checked) {
            this.pickupselectedIds = this.bookingorder.map(item => item.book_id);
            } else {
            this.pickupselectedIds = [];
            }
        },
        // cancel
        toggleSelectAllcancel(event) {

           if (event.target.checked) {
           this.cancelselectedIds = this.cancelorder.map(item => item.book_id);
           } else {
           this.cancelselectedIds = [];
           }
       },
        // for pickup
        async addpickupdata(){
           try{
               let result = await axios.get('getpickuporders');
           }catch(error){
            console.log("Error is ", error);
           }
        },
        async fetchpickuporder() {

           try{
             let result = await axios.get("inter-order-pickup");
             if(result.data.status == true){
                this.pickuporder = result.data.data;
                this.pickupcount = this.pickuporder.length;

                this.pickuporder = this.pickuporder.map((item,index)=>{
                     return { ...item, srno: index + 1};
                });

                if(this.pickuporder.length > 0){
                    const importantKeys = ['srno','created_at','ref_num','service_name','country','pickupcity',
                         'weight','name','mobileno','email','pickupaddress','service_charge_main'
                    ];

                    this.headers = [
                        { text: "Select", value: "checkbox", fixed: true,width:50 },
                    ];

                    importantKeys.forEach(key => {

                        let maxLength = key.length;

                        this.pickuporder.forEach(row => {
                            const valueLength = String(row[key] ?? '').length;
                            if (valueLength > maxLength) {
                                maxLength = valueLength;
                            }
                        });

                        const estimatedWidth = maxLength * 10 + 10;

                        this.headers.push({
                            text: key,
                            value: key,
                            width: estimatedWidth
                        });
                    });
                    this.headers.push({
                        text: "Action",
                        value: "Action",
                        width: 120
                    });

                }
             }
           }catch(error){
            console.log("Error is ", error);
           }
        },
        // here for booking order
        async fetchbookingorder() {
            try{
               let result = await axios.get("inter-order-books");
            //    console.log(result.data.data)
               this.bookingorder = result.data.data;
               this.bookingcount = this.bookingorder.length;

                this.bookingorder = this.bookingorder.map((item, index) => {
                    return { ...item, id: index + 1 };
                });

               if (this.bookingorder.length > 0) {
                    // const keys = Object.keys(this.bookingorder[0]);
                    // console.log(keys)
                    const importantKeys = ['id','awbnumber', 'forwardingno','forwardingno2','customer'
                                          ,'company','bookingdate','bookingtime','service','vendor','shipmentvalue'
                                          ,'shipper_company'
                    ];
                    // Start with a checkbox column
                    this.bookheader = [
                        { text: "Select", value: "checkbox", fixed: true },
                    ];

                    // Add dynamic columns
                    importantKeys.forEach(key => {

                        let maxLength = key.length;

                        this.bookingorder.forEach(row => {
                            const valueLength = String(row[key] ?? '').length;
                            if (valueLength > maxLength) {
                                maxLength = valueLength;
                            }
                        });

                        const estimatedWidth = maxLength * 15 + 10;

                        this.bookheader.push({
                            text: key,
                            value: key,
                            width: estimatedWidth
                        });
                    });
                    this.bookheader.push({
                        text: "Action",
                        value: "Action",
                        width: 120
                    });

                }
            }
            catch(error)
            {
                console.log(error.response)
                this.error = "";
            }

        },
        // here for cancel order
        async fetchcancelorder() {
            try{
                let result = await axios.get("inter-order-cancel")
                // console.log(result.data.data)
                this.cancelorder = result.data.data;
                this.cancelcount = this.cancelorder.length

                this.cancelorder = this.cancelorder.map((item, index) => {
                    return { ...item, id: index + 1 };
                });

                if(this.cancelorder.length > 0)
                {
                    // const keys = Object.keys(this.cancelorder[0]);
                    // console.log(keys)

                    const importantKeys = ['id','awbnumber', 'forwardingno','forwardingno2','customer'
                                          ,'company','bookingdate','bookingtime','service','vendor','shipmentvalue'
                                          ,'shipper_company'
                    ];

                    this.cancelheader = [
                        { text: "Select", value: "checkbox", fixed: true },
                    ];

                    importantKeys.forEach(key=>{
                        let maxLength = key.length;

                        this.cancelorder.forEach(row => {
                            const valueLength = String(row[key] ?? '').length;
                            if (valueLength > maxLength) {
                                maxLength = valueLength;
                            }
                        });

                        let estimatedWidth = maxLength * 15 + 10

                        this.cancelheader.push({
                            text:key,
                            value:key,
                            width:estimatedWidth
                        })
                    });
                }
            }
            catch(error)
            {
                console.log(error)
            }
        },
        // exportdata useing currenttab
        getactivebdata() {
            if (this.currentTab == 'pickup') {
                return {
                    data: this.pickuporder,
                    headers: this.headers
                }
            }
            else if (this.currentTab == 'booking') {
                return {
                    data: this.bookingorder,
                    headers: this.bookheader
                }
            }
            else if(this.currentTab == 'cancel')
            {
                return {
                    data: this.cancelorder,
                    headers: this.cancelheader
                }
            }
            else {
                return {
                    data: [],
                    headers: []
                }
            }
        },
        //pdf
        exportToPDF() {

            const { data, headers } = this.getactivebdata();
            const doc = new jsPDF()

            const columns = headers
                .filter(h => h.value !== 'checkbox')
                .map(h => h.text);

            const rows = data.map(item => columns.map(c => item[c.toLowerCase()] ?? ''));

            autoTable(doc,{
                head: [columns],
                body: rows
            })

            doc.save(`${this.currentTab}_orders.pdf`);
        },
        //csv
        exportToCSV() {

            const { data, headers } = this.getactivebdata();

            const columns = headers
                .filter(h => h.value !== 'checkbox')
                .map(h => h.text);

            const rows = data.map(item =>
                headers
                    .filter(h => h.value !== 'checkbox')
                    .map(h => item[h.value] ?? '')
            );

            // Convert to CSV using PapaParse
            const csv = Papa.unparse({
                fields: columns,  // Column names
                data: rows        // Rows
            });

            // Save CSV using FileSaver
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            saveAs(blob, `${this.currentTab}_orders.csv`);
        },
        // excel
        exportToExcel() {
            const { data, headers } = this.getactivebdata();
            const columns = headers
                .filter(h => h.value !== 'checkbox')  // Exclude the "Select" column
                .map(h => h.text);

            const rows = data.map(item =>
                headers
                    .filter(h => h.value !== 'checkbox')
                    .map(h => item[h.value] ?? '')
            );

            // Create a worksheet and a workbook using xlsx library
            const ws = XLSX.utils.aoa_to_sheet([columns, ...rows]);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Orders');

            // Export the Excel file
            XLSX.writeFile(wb, `${this.currentTab}_orders.xlsx`);
        },

        //conform popup
        showSweetAlert(book_id){
            swal({
              title: "Are you sure?",
              text: "You Want To Cancel This Order??",
              icon: "warning",
              buttons: {
                confirm: {
                  text: "Yes",
                  className: "btn btn-success",
                },
                cancel: {
                  text:"No",
                  visible: true,
                  className: "btn btn-danger",
                },
              },
            }).then(async (Delete) => {
              if (Delete) {

                // call post api here
                let result = await axios.post(`intercancelorder/${book_id}`);
                console.log(result.data)

                swal({
                  title: "Cancelled!",
                  text: result.data.message,
                  icon: "success",
                  buttons: {
                    confirm: {
                      className: "btn btn-success",
                    },
                  },
                }).then( ()=> {
                    // window.location.reload();
                    this.fetchbookingorder();
                    this.fetchcancelorder();
                    this.fetchpickuporder();
                });
              } else {
                swal.close();
              }
            });
        },

        // invoice dwnload
        async InvoiceDownload(book_id){
            // alert(book_id)
          try{
            let result = await axios.get(`inter-order-invoice/${book_id}`);
            if(result.data.status == true){
                    let datamain = result.data.data;
                    invoicedata.set(datamain);
                    this.$router.push({ name: 'OrderInvoice'});
            }

          }catch(error){
            console.log("Error is : ",error)
          }
        },
        // accopy download
        async accountcopyDownload(book_id){
            try{
              let result = await axios.get(`orders/accounts-shipper/${book_id}`);
              if(result.data.status == true){
                let datamain = result.data.data;
                invoicedata.set(datamain);
                this.$router.push({ name: 'AccountShipperInvoice'});
              }
            }catch(error){
                console.log("Error is : ",error)
            }
        },
        // boxlabel
        async boxlabelDownload(book_id){
            try{
              let result = await axios.get(`generate-booking-label/${book_id}`);
              if(result.data.status == true){
                let datamain = result.data.data;
                invoicedata.set(datamain);
                this.$router.push({name:'BoxLabel'})
              }
            }catch(error){
                console.log("Error is : ",error)
            }
        },
        //nondg
        async nondgDownload(book_id){
            try{
             let result = await axios.get(`generate-nondgcopy/${book_id}`);
             if(result.data.status == true){
                let datamain =  result.data.data;
                invoicedata.set(datamain);
                this.$router.push({name:"NonDg"})
             }
            }catch(error){
                console.log("Error is :",error);
            }
        },
        // pdf download
        async pdfDownload(book_id){
           try{
              let result = await axios.get(`book-details/${book_id}`);
              if(result.data.status == true){
                let datamain = result.data.data;
                invoicedata.set(datamain);
                this.$router.push({name:"BoxPdfCopy"})
              }
           }catch(error){
            console.log("Error is",error)
           }
        },
        // authletter download
        authletterDownload(book_id){
          if(book_id){
            this.$router.push({name:'AuthLetter'})
          }else{
            this.$router.push('/orders')
          }
        },
        // authletter excel download
        authletterexcelDownload(book_id){
          if(book_id){
            this.$router.push({name:'AuthLetterExcel'})
          }else{
            this.$router.push('/orders')
          }
        },
        // edit data
        
        //7-8-25   
          async editdata(book_id){
            try{
              let result = await axios.get(`/edit-order/${book_id}`);
              if(result.data.status == true){
                let datamain = result.data.data; 
                let selingdata = datamain.selling;
                orderdata.set(datamain); 

                // shivang 08-07-2025
                if(selingdata != null){
                    let extraData = await axios.get(`/getsalespaid/${book_id}`);
                    if(extraData.data.status == true){
                        let salesdatamain = extraData.data.data;

                        salespaiddata.set(salesdatamain);
                    }
                    
                    // bhupo 09-07-2025 
                    let paiddatasales =await axios.get(`getpaidsales/${book_id}`);
                    if(paiddatasales.data.status == true){
                      let data = paiddatasales.data.data;
                      //  console.log(data);
                      getsalespaid.set(data);
                    }
                }
                this.$router.push('/addorder');
              }
            }catch(error)
            {
                console.log("Error is : ",error)
            }

        },

        // book now 22-07-2025
        bookNow(id) {
           this.$router.push({ name: 'Addorder', query: { id } });
        },
        showSweetAlertpickup(id){
            swal({
              title: "Are you sure?",
              text: "You Want To Cancel This Order??",
              icon: "warning",
              buttons: {
                confirm: {
                  text: "Yes",
                  className: "btn btn-success",
                },
                cancel: {
                  text:"No",
                  visible: true,
                  className: "btn btn-danger",
                },
              },
            }).then(async (Delete) => {
              if (Delete) {

                // call post api here
                let result = await axios.post(`interpickuptocancelorder/${id}`);
                console.log(result.data)

                swal({
                  title: "Cancelled!",
                  text: result.data.message,
                  icon: "success",
                  buttons: {
                    confirm: {
                      className: "btn btn-success",
                    },
                  },
                }).then( ()=> {
                    // window.location.reload();
                    this.fetchbookingorder();
                    this.fetchcancelorder();
                    this.fetchpickuporder();
                });
              } else {
                swal.close();
              }
            });
        },


    }


}

</script>
<style scoped>
.nav-item span {
    margin-left: 8px;
    padding: 2px 6px;
    min-width: 20px;
    height: 20px;
    background-color: red;
    color: white;
    font-size: 12px;
    font-weight: bold;
    text-align: center;
    border-radius: 50%;
    display: inline-block;
    line-height: 16px;
}

.main-panel .page-header {
    margin-bottom: 0px !important;
}

.hedarecom {
    display: flex;
    justify-content: space-between;
}

.exportbutton {
    padding: 8px 0px;
}

.exportbutton button {
    border: 1px solid #ccc;
    background: #f5f5f5;
    cursor: pointer;
}

.buttonmain {
    margin-left: 10px;
}

.easy-table-wrapper {
    margin-top: 10px;
    height: 470px;
    position: relative;
    overflow: visible;
}

.customize-table {
    height: 100%;
    display: flex;
    flex-direction: column;
    --easy-table-header-font-color: #c1cad4;
    --easy-table-header-background-color: #2d3a4f;
    --easy-table-body-row-background-color: #2d3a4f;
    --easy-table-body-row-font-color: #c0c7d2;
    --easy-table-body-even-row-background-color: #4c5d7a;
    --easy-table-body-even-row-font-color: #fff;
    --easy-table-body-row-font-size: 13px;
}
/* .expendraw
{
    display: flex;
    justify-content:end;
    gap: 100px;
} */
.table
{
    width:600px;
    float:left;
}
.table thead th {
    padding: 10px !important;
    font-size: 12px;
}
.table tbody td {
    padding: 10px !important;
    text-align: left;
    font-size: 12px;
}
.iconcolor
{
   color:#c0c7d2;
}
.dimensiondata p{
    font-size: 12px;
    padding: 2px;
    margin: 0px;
}
.actionbutton
{
    display: flex;
    justify-content: left;
    gap:10px;
}
.closebutton
{
    margin-top: 5px;
}
.closebutton1
{
    margin-top: 15px;
}

</style>
