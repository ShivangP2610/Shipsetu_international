<template>
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Customer Billing Reports</h3>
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
                        <a href="#">Customer Billing Reports</a>
                    </li>
                </ul>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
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
                        </div>
                        <div class="card-body">
                            <div class="easy-table-wrapper">
                                <EasyDataTable :headers="orderheader" :items="allorder" border-cell
                                    :buttons-pagination="true" :rows-per-page=10 theme-color="#1d90ff"
                                    table-class-name="customize-table" :search-value="searchValue">
                                    <template #header="unpaidheader">
                                        {{ unpaidheader.text.toUpperCase() }}
                                    </template>
                                    <template #header-checkbox>
                                        <input type="checkbox" />
                                    </template>
                                    <template #item-checkbox>
                                        <input type="checkbox">
                                    </template>
                                    <template #item-Action="{ customer }">
                                        <button class="btn btn-sm btn-primary" @click="viewCustomer(customer)">
                                            <i class="fas fa-eye me-1"></i>
                                        </button>
                                    </template>
                                </EasyDataTable>
                            </div>

                            <!-- Payment Modal -->
                            <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content">

                                        <div class="modal-header">
                                            <h5 class="modal-title" id="paymentModalLabel">Submit
                                                Payment</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="easy-table-wrapper">
                                                <EasyDataTable :headers="customerdataheader" :items="customerdata"
                                                    border-cell :buttons-pagination="true" :rows-per-page=10
                                                    theme-color="#1d90ff" table-class-name="customize-table">
                                                    <template #header="customerdataheader">
                                                        {{ customerdataheader.text.toUpperCase() }}
                                                    </template>

                                                    <template #header-checkbox>
                                                        <input type="checkbox" @change="toggleSelectAll"
                                                            :checked="selectedIds.length === customerdataheader.length">
                                                    </template>

                                                    <template #item-checkbox="{ book_id }">
                                                        <input type="checkbox" :value="book_id"
                                                            v-model="this.selectedIds">
                                                    </template>
                                                </EasyDataTable>

                                            </div>

                                            <div class="row mt-3">
                                                <!-- <div class="col-2">
                                                    <label for="paid_amount" class="form-label">Paid Amount</label>
                                                    <input type="number" class="form-control" id="paid_amount"
                                                         placeholder="Enter amount" v-model="this.paiddata.paidamount" >
                                                </div> -->
                                                <div class="col-3">
                                                    <label for="balance_amount" class="form-label">Balance
                                                        Amount</label>
                                                    <input type="number" class="form-control" id="balance_amount"
                                                         placeholder="Enter balance" :value="selectedtotals" readonly>
                                                </div>
                                                <div class="col-3">
                                                    <label for="paid_date" class="form-label">Paid Date</label>
                                                    <input type="date" class="form-control" id="paid_date"
                                                      v-model="this.paiddata.paid_date"
                                                        >
                                                    <small class="text-danger"
                                                            v-if="paiddataerror.paid_date_error">{{
                                                            paiddataerror.paid_date_error }}</small>
                                                </div>
                                                <div class="col-3">
                                                    <label for="paid_mode" class="form-label mb-3">Paid Mode</label>
                                                    <select class="form-control" id="paid_mode" v-model="this.paiddata.paid_mode">
                                                        <option value="">Select Mode</option>
                                                        <option value="Cash">Cash</option>
                                                        <option value="UPI">UPI</option>
                                                        <option value="Bank Transfer">Bank Transfer</option>
                                                        <option value="Cheque">Cheque</option>
                                                        <option value="kasar vatav">kasar vatav</option>
                                                    </select>
                                                    <small class="text-danger"
                                                            v-if="paiddataerror.paid_mode_error">{{
                                                            paiddataerror.paid_mode_error }}</small>
                                                </div>
                                                <div class="col-3">
                                                    <label for="paid_details" class="form-label">Paid Details</label>
                                                    <input type="text" class="form-control" id="paid_details"
                                                        placeholder="Details (e.g. UPI ref)" v-model="this.paiddata.paid_details">
                                                    <small class="text-danger"
                                                        v-if="this.paiddataerror.paid_details_error">{{
                                                        this.paiddataerror.paid_details_error }}</small>
                                                </div>
                                            </div>


                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-primary"
                                                @click="sallingsubmitdata()">Save changes</button>

                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                                                aria-label="Close">Close</button>
                                        </div>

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
    name: "CustomerReport",
    data() {
        return {
            allorder: [],
            orderheader: [],
            searchValue: "",
            currentTab: 'Customer_Reports',
            customerdata: [],
            customerdataheader: [],
            selectedIds: [],
            paiddata:{
                balanceamount:'',
                paid_date:'',
                paid_mode:'',
                paid_details:''
            },
            paiddataerror:{
                paid_date_error:'',
                paid_mode_error:'',
                paid_details_error:''
            }


        }
    },
    mounted() {
        this.getdetails();
    },
    methods: {
        async getdetails() {
            try {
                let result = await axios.get(`getcustomerdetailspaid`);
                if (result.data.status == true) {
                    this.allorder = result.data.data;

                    this.allorder = this.allorder.map((item, index) => {
                        return { ...item, id: index + 1 }
                    });

                    if (this.allorder.length > 0) {

                        const importantKeys = ['id', 'customer', 'total_amount', 'total_paid', 'total_remaining'];

                        this.orderheader = [
                            { Text: "Select", value: "checkbox", fixed: true, width: 60 }
                        ]

                        importantKeys.forEach(key => {
                            let maxLength = key.length;

                            this.allorder.forEach(row => {
                                const valueLength = String(row[key] ?? '').length;
                                if (valueLength > maxLength) {
                                    maxLength = valueLength;
                                }
                            });
                            const estimatedWidth = maxLength * 8 + 10;

                            this.orderheader.push({
                                text: key,
                                value: key,
                                width: estimatedWidth
                            });

                        })

                        this.orderheader.push({
                            text: "Action",
                            value: "Action",
                            width: 60
                        });
                    }

                }
            } catch (error) {
                console.log("Error Is ", error);
            }
        },
        getactivebdata() {
            if (this.currentTab == 'Customer_Reports') {
                return {
                    data: this.allorder,
                    headers: this.orderheader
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

            autoTable(doc, {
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
        async viewCustomer(customer) {
            try {
                let result = await axios.get(`getcustomerwisedetails/${customer}`);
                if (result.data.status == true) {

                    // console.log(result.data.data);
                    const modal = new bootstrap.Modal(document.getElementById('paymentModal'));
                    modal.show();
                    this.customerdata = result.data.data;

                    this.customerdata = this.customerdata.map((item, index) => {
                        return { ...item, id: index + 1 }
                    });

                    if (this.customerdata.length > 0) {
                        let importantKeys = ['id', 'invoice_date', 'invoice_no', 'total_amount', 'paid_amount', 'balance_amount'];

                        this.customerdataheader = [
                            { text: 'Select', value: 'checkbox', fixed: true, width: 60 }
                        ];

                        importantKeys.forEach(key => {
                            let maxLength = key.length;

                            this.customerdata.forEach(row => {
                                const valueLength = String(row[key] ?? '').length;

                                if (valueLength > maxLength) {
                                    maxLength = valueLength;
                                }
                            });

                            const estimatedWidth = maxLength * 8 + 10;

                            this.customerdataheader.push({
                                text: key,
                                value: key,
                                width: estimatedWidth
                            });


                        });
                    }
                }
            } catch (error) {
                console.log("Error Is : ", error);
            }
        },
        toggleSelectAll(event) {
            if (event.target.checked) {
                this.selectedIds = this.customerdata.map(item => item.book_id);
            } else {
                this.selectedIds = [];
            }
        },
        async sallingsubmitdata(){
            let selected_ids = this.selectedIds.length;
            if(selected_ids > 0){
                const payload = {
                    paid_date: this.paiddata.paid_date,
                    paid_mode: this.paiddata.paid_mode,
                    paid_details: this.paiddata.paid_details,
                    selected_ids: [...this.selectedIds]
                };

                console.log(payload);

                try{
                    let result =await axios.post('customerpaiddata', payload, {
                        headers: {
                            'Content-Type': 'application/json'
                        }
                    });

                    if(result.data.status == true){
                        const modal = bootstrap.Modal.getInstance(document.getElementById('paymentModal'));
                        modal.hide();
                        this.getdetails();
                    }

                }catch(error){
                    console.log("Error Is :",error);
                    if (error.response && error.response.status === 422) {
                        // Validation errors from Laravel
                        console.log("Validation Errors:", error.response.data.errors);

                        // You can also show them to the user:
                        let errors = error.response.data.errors;

                        this.paiddataerror.paid_date_error   = errors.paid_date ? errors.paid_date[0] : '';
                        this.paiddataerror.paid_mode_error   = errors.paid_mode ? errors.paid_mode[0] : '';
                        this.paiddataerror.paid_details_error = errors.paid_details ? errors.paid_details[0] : '';
                    } else {
                        console.log("Other Error:", error);
                    }
                }
            }
            else{
                alert("select atleast one record");
            }

        }
    },
    computed: {
        selectedtotals() {
            let balanceAmount = 0;
            this.customerdata.forEach(item => {
                if (this.selectedIds.includes(item.book_id)) {
                    balanceAmount += parseFloat(item.balance_amount || 0);
                }
            });
            return balanceAmount.toFixed(2);

        }
    }
}
</script>
<style scoped>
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
</style>
