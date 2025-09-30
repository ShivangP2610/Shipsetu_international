<template>
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Reports</h3>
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
                        <a href="#">Reports</a>
                    </li>
                    <li class="separator">
                        <i class="icon-arrow-right"></i>
                    </li>
                    <li class="nav-item">
                        <a href="#">{{ this.currentTab }} Reports</a>
                    </li>
                </ul>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="pills-Unpaid-tab" data-bs-toggle="pill"
                                        href="#pills-Unpaid" role="tab" aria-controls="pills-Unpaid"
                                        aria-selected="false" @click="currentTab = 'Unpaid'">UnPaid<span>{{
                                            this.unpaidcount }}</span></a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="pills-paid-tab" data-bs-toggle="pill" href="#pills-paid"
                                        role="tab" aria-controls="pills-paid" aria-selected="false"
                                        @click="currentTab = 'Paid'">Paid<span>{{
                                            this.paidcount }}</span></a>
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
                                <div class="tab-pane fade show active" id="pills-Unpaid" role="tabpanel"
                                    aria-labelledby="pills-Unpaid-tab">
                                    <div class="easy-table-wrapper">
                                        <EasyDataTable
                                        :headers="unpaidheader"
                                        :items="unpaidorder"
                                        border-cell
                                        :buttons-pagination="true"
                                        :rows-per-page=10
                                        theme-color="#1d90ff"
                                        table-class-name="customize-table"
                                        :search-value="searchValue"
                                        :show-expand="true"
                                        @expand-row="onRowExpandunpaid"
                                        :row-key="item => item.book_id"
                                        >
                                        <template #header="unpaidheader">
                                            {{ unpaidheader.text.toUpperCase() }}
                                        </template>
                                        <template #header-checkbox>
                                                <input type="checkbox"   />
                                        </template>
                                        <template #item-checkbox="{book_id}">
                                            <input type="checkbox" :value="book_id" >
                                        </template>

                                        <template #expand="row">
                                            <div style="padding: 5px">
                                            <div class="mb-2">
                                                <button @click="exportToCSV1(row.book_id)" class="btn btn-sm btn-primary me-1">
                                                    Download CSV
                                                </button>
                                                <button @click="exportToExcel1(row.book_id)" class="btn btn-sm btn-success me-1">
                                                    Download Excel
                                                </button>
                                                <button @click="exportToPDF1(row.book_id)" class="btn btn-sm btn-danger">
                                                    Download PDF
                                                </button>
                                            </div>
                                                <table class="table table-bordered mt-2">
                                                <thead>

                                                    <tr>
                                                    <th>Invoice No.</th>
                                                    <th>Invoice Date</th>
                                                    <th>Payment Date</th>
                                                    <th>Payment Mode</th>
                                                    <th>Payment Details</th>
                                                    <th>Paid Amount</th>
                                                    <th>Remaining Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(item, index) in expenddetails[row.book_id]" :key="index">
                                                    <td>{{ item.invoice_no }}</td>
                                                    <td>{{ item.invoice_date }}</td>
                                                    <td>{{ item.payment_date }}</td>
                                                    <td>{{ item.payment_mode }}</td>
                                                    <td>{{ item.payment_details }}</td>
                                                    <td>{{ item.paid_amount }}</td>
                                                    <td>{{ item.balance_amount }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2" class="finaldata">Total Amount(Rupees) is : {{getTotalAmount(row.book_id)}}</td>
                                                        <td colspan="3" class="finaldata">Total Paid(Rupees) : {{ getTotalPaid(row.book_id) }} </td>
                                                        <td colspan="2" class="finaldata">Total Remaining(Rupees) : {{ totalbalance(row.book_id) }} </td>
                                                    </tr>
                                                </tbody>
                                                </table>
                                            </div>
                                        </template>
                                        </EasyDataTable>
                                    </div>

                                </div>

                                <div class="tab-pane fade" id="pills-paid" role="tabpanel"
                                    aria-labelledby="pills-paid-tab">
                                     <div class="easy-table-wrapper">
                                        <EasyDataTable
                                        :headers="paidheader"
                                        :items="paidorder"

                                        border-cell
                                        :buttons-pagination="true"
                                        :rows-per-page=10
                                        theme-color="#1d90ff"
                                        table-class-name="customize-table"
                                        :search-value="searchValue"
                                        :show-expand="true"
                                        @expand-row="onRowExpand"
                                        :row-key="item => item.book_id"
                                        >
                                        <template #header="paidheader">
                                            {{ paidheader.text.toUpperCase() }}
                                        </template>
                                        <template #header-checkbox>
                                                <input type="checkbox"   />
                                        </template>
                                        <template #item-checkbox="{book_id}">
                                            <input type="checkbox" :value="book_id" @change="handleCheckboxChange(book_id)">
                                        </template>

                                        <template #expand="row">
                                            <div style="padding: 5px">

                                                                                            <div class="mb-2">
                                                <button @click="exportToCSV1(row.book_id)" class="btn btn-sm btn-primary me-1">
                                                    Download CSV
                                                </button>
                                                <button @click="exportToExcel1(row.book_id)" class="btn btn-sm btn-success me-1">
                                                    Download Excel
                                                </button>
                                                <button @click="exportToPDF1(row.book_id)" class="btn btn-sm btn-danger">
                                                    Download PDF
                                                </button>
                                            </div>

                                                <table class="table table-bordered mt-2">
                                                <thead>

                                                    <tr>
                                                    <th>Invoice No.</th>
                                                    <th>Invoice Date</th>
                                                    <th>Payment Date</th>
                                                    <th>Payment Mode</th>
                                                    <th>Payment Details</th>
                                                    <th>Paid Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(item, index) in expenddetails[row.book_id]" :key="index">
                                                    <td>{{ item.invoice_no }}</td>
                                                    <td>{{ item.invoice_date }}</td>
                                                    <td>{{ item.payment_date }}</td>
                                                    <td>{{ item.payment_mode }}</td>
                                                    <td>{{ item.payment_details }}</td>
                                                    <td>{{ item.paid_amount }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="3" class="finaldata">Total Amount(Rupees) is : {{getTotalAmount(row.book_id)}}</td>
                                                        <td colspan="3" class="finaldata">Total Paid(Rupees) : {{ getTotalPaid(row.book_id) }} </td>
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
import { jsPDF } from 'jspdf'
import { autoTable } from 'jspdf-autotable'
// csv
import Papa from 'papaparse' // For CSV export
import { saveAs } from 'file-saver' // For saving CSV file
// excel
import * as XLSX from 'xlsx'  // For Excel export

import axios from 'axios';
export default {
    name: "PaidReport",
    data() {
        return {
            searchValue: "",
            unpaidcount: 0,
            paidcount: 0,
            unpaidheader:[],
            unpaidorder:[],
            paidheader:[],
            paidorder:[],
            allorder:[],
            currentTab:'Unpaid',
            expenddetails: {},
        }
    },
    mounted() {
        this.fetchsalespaiddata();
    },
    methods: {
        async fetchsalespaiddata() {
            let result = await axios.get('getpaiddata');
            if (result.data.status == true) {

                this.allorder = result.data.data;

                //paid order
                this.paidorder = this.allorder.filter(order=>order.status === 'Paid');
                this.paidcount = this.paidorder.length;

                this.paidorder =  this.paidorder.map((item,index)=>{
                    return { ...item, id: index + 1 };
                });

                if(this.paidorder.length > 0 ){
                    const importantKeys = ['id','awbnumber', 'invoice_no','invoice_date','origin'
                                          ,'destination','service','customer','company','total_amount',
                                          'paid_amount','balance_amount'

                    ];

                    this.paidheader = [
                        {text:"Select",value:"checkbox",fixed:true,width:60}
                    ];

                    importantKeys.forEach(key=>{
                       let maxLength = key.length;

                       this.paidorder.forEach(row => {
                            const valueLength = String(row[key] ?? '').length;
                            if (valueLength > maxLength) {
                                maxLength = valueLength;
                            }
                       });
                       const estimatedWidth = maxLength * 8 + 10;

                        this.paidheader.push({
                            text: key,
                            value: key,
                            width: estimatedWidth
                        });
                    });
                }

                //unpaid order
                this.unpaidorder = this.allorder.filter(order=>order.status === 'Unpaid');
                this.unpaidcount = this.unpaidorder.length;
                this.unpaidorder = this.unpaidorder.map((item,index)=>{
                    return { ...item , id: index + 1};
                });

                if(this.unpaidorder.length > 0){
                    const importantKeys = ['id','awbnumber', 'invoice_no','invoice_date','origin'
                                          ,'destination','service','customer','company','total_amount',
                                          'paid_amount','balance_amount'

                    ];

                    this.unpaidheader = [
                        { text: "Select", value: "checkbox", fixed: true , width:70 },
                    ];

                    importantKeys.forEach(key => {

                        let maxLength = key.length;

                        this.unpaidorder.forEach(row => {
                            const valueLength = String(row[key] ?? '').length;
                            if (valueLength > maxLength) {
                                maxLength = valueLength;
                            }
                        });

                        const estimatedWidth = maxLength * 8 + 10;

                        this.unpaidheader.push({
                            text: key,
                            value: key,
                            width: estimatedWidth
                        });
                    });
                }



            }
        },
                // exportdata useing currenttab
        getactivebdata() {
            if (this.currentTab == 'Unpaid') {
                return {
                    data: this.unpaidorder,
                    headers: this.unpaidheader
                }
            }
            else if (this.currentTab == 'Paid') {
                return {
                    data: this.paidorder,
                    headers: this.paidheader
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

        // row wise data
        async onRowExpand(index) {
            const row = this.paidorder[index];
            let book_id = row.book_id;
            let sale_id = row.sales_id;

            try{
                 let result = await  axios.get(`getsaledetails/${book_id}/${sale_id}`);
                 if(result.data.status == true){
                    this.expenddetails[book_id] = result.data.data;
                 }
            }catch(error){
                console.log("Error is : ",error)
            }
        },
        getTotalAmount(book_id) {
            if (!this.expenddetails[book_id]) return '0.00';
            const total = this.expenddetails[book_id].reduce(
                (sum, item) => sum + parseFloat(item.total_amount || 0),
                0
            );
            return total.toFixed(2); // Ensures two decimal places
        },
        getTotalPaid(book_id) {
            if (!this.expenddetails[book_id]) return '0.00';
            const total = this.expenddetails[book_id].reduce(
                (sum, item) => sum + parseFloat(item.paid_amount || 0),
                0
            );
            return total.toFixed(2);
        },

        //unpaid
        async onRowExpandunpaid(index) {
            const row = this.unpaidorder[index];
            let book_id = row.book_id;
            let sale_id = row.sales_id;

            try{
                 let result = await  axios.get(`getsaledetails/${book_id}/${sale_id}`);
                 if(result.data.status == true){
                    this.expenddetails[book_id] = result.data.data;
                 }
            }catch(error){
                console.log("Error is : ",error)
            }
        },
        totalbalance(book_id){
            if (!this.expenddetails[book_id]) return '0.00';
            const total = this.expenddetails[book_id].reduce(
                (sum, item) => sum + parseFloat(item.total_amount || 0),
                0
            );

            const paid = this.expenddetails[book_id].reduce(
                (sum, item) => sum + parseFloat(item.paid_amount || 0),
                0
            );

            let remain = total - paid;

            return remain.toFixed(2);
        },

        exportToCSV1(bookId) {
            const data = this.expenddetails[bookId].map(item => ({
                'Invoice No.': item.invoice_no,
                'Invoice Date': item.invoice_date,
                'Payment Date': item.payment_date,
                'Payment Mode': item.payment_mode,
                'Payment Details': item.payment_details,
                'Paid Amount': item.paid_amount,
                'Remaining Amount': item.balance_amount,
            }));

            const ws = XLSX.utils.json_to_sheet(data);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Payments");
            XLSX.writeFile(wb, `Payment_Details_${bookId}.csv`);
        },

        exportToExcel1(bookId) {
        const data = this.expenddetails[bookId].map(item => ({
            'Invoice No.': item.invoice_no,
            'Invoice Date': item.invoice_date,
            'Payment Date': item.payment_date,
            'Payment Mode': item.payment_mode,
            'Payment Details': item.payment_details,
            'Paid Amount': item.paid_amount,
            'Remaining Amount': item.balance_amount,
        }));

        const ws = XLSX.utils.json_to_sheet(data);
        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, "Payments");
        XLSX.writeFile(wb, `Payment_Details_${bookId}.xlsx`);
        },

        exportToPDF1(bookId) {
        const doc = new jsPDF();
        const data = this.expenddetails[bookId].map(item => [
            item.invoice_no,
            item.invoice_date,
            item.payment_date,
            item.payment_mode,
            item.payment_details,
            item.paid_amount,
            item.balance_amount
        ]);

        autoTable(doc, {
            head: [[
            'Invoice No.', 'Invoice Date', 'Payment Date',
            'Payment Mode', 'Payment Details', 'Paid Amount', 'Remaining Amount'
            ]],
            body: data,
            styles: { fontSize: 8 },
            margin: { top: 20 }
        });

        const totalPaid = this.getTotalPaid(bookId);
        const totalRemain = this.totalbalance(bookId);
        const totalAmount = this.getTotalAmount(bookId);

        doc.text(`Total Amount (Rs): ${totalAmount}`, 14, doc.autoTable.previous.finalY + 10);
        doc.text(`Total Paid (Rs): ${totalPaid}`, 14, doc.autoTable.previous.finalY + 16);
        doc.text(`Total Remaining (Rs): ${totalRemain}`, 14, doc.autoTable.previous.finalY + 22);

        doc.save(`Payment_Details_${bookId}.pdf`);
        }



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

.table
{
    width:600px;
    float:left;
}
.table th {
    padding: 10px !important;
    font-size: 11px !important;
    font-weight: 700;
    white-space: nowrap !important;
}
.table tbody td {
    padding: 10px !important;
    text-align: left;
    font-size: 12px;
}
.finaldata{
    text-align: right !important;
    font-size: 14px;
    font-weight: 600;
}
</style>
