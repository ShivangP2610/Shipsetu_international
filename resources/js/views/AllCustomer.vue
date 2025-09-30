<template>
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <div class="page-header-inner">
                    <h3 class="fw-bold mb-3">Customer</h3>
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
                            <a href="#">All Customer</a>
                        </li>
                        <li class="separator">
                            <i class="icon-arrow-right"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">Customer</a>
                        </li>
                    </ul>
                </div>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-primary btn-round" @click="showaddcustomermodel()">Add Customer</a>
                    <a href="#" class="btn btn-primary btn-round" v-if="uploadcustomer" @click="showModal = true">
                        Upload Customer
                    </a>
                </div>

                <div v-if="showModal" class="modal-backdrop d-flex align-items-center justify-content-center">
                    <div class="modal-box p-4 bg-white rounded shadow-lg" style="width:400px;">
                        <h3 class="mb-3">Upload Excel File</h3>

                        <input type="file" @change="handleFileChange" accept=".xlsx, .xls" class="form-control mb-3" />

                        <div class="d-flex justify-content-end gap-2">

                            <button @click="downloadFile" class="btn btn-secondary">Download Format</button>
                            <button @click="uploadcustomeers" :disabled="!excelFile" class="btn btn-success">
                                Upload
                            </button>
                            <button @click="showModal = false" class="btn btn-secondary">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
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
                            <div class="easy-table-wrapper">
                                <EasyDataTable :headers="header" :items="item" :rows-per-page=10
                                    :buttons-pagination=true theme-color="#1d90ff" border-cell
                                    table-class-name="customize-table" :search-value="searchValue">
                                    <template #header="header">
                                        {{ header.text.toUpperCase() }}
                                    </template>
                                    <template #header-checkbox>
                                        <input type="checkbox" @change="toggleselectall"
                                            :checked="selectedId.length === item.length" />
                                    </template>
                                    <template #item-checkbox="{ id }">
                                        <input type="checkbox" :value="id" v-model="this.selectedId" />
                                    </template>
                                    <template #item-Action="{ id }">
                                        <button @click="getcustomerbyid(id)">
                                            <i class="fa-solid fa-pen-to-square"></i></button>
                                    </template>
                                    <template #item-status="{ status, id }">
                                        <button :class="status == 'Active' ? 'btn-success' : 'btn-danger'"
                                            @click="statuschange(id)">{{ status }}</button>
                                    </template>
                                </EasyDataTable>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bootstrap modal -->
            <div class="modal fade" :class="{ show: showaddmodel }" tabindex="-1" style="display: block;"
                v-if="showaddmodel">
                <div class="modal-dialog modal-md">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Customer</h5>
                            <button type="button" class="btn-close" @click="showaddcustomermodel()"></button>
                        </div>
                        <div class="modal-body">
                            <!-- Your form or inputs here -->
                            <div class="cardalign">
                                <div class="col-md-6 form-group">
                                    <label for="cust_code">Customer Code</label>
                                    <input type="number" class="form-control" v-model="this.customer.code" />
                                    <small class="text-danger" v-if="errors.code">{{ errors.code }}</small>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="cust_name">Customer Name</label>
                                    <input type="text" class="form-control" v-model="this.customer.name" />
                                    <small class="text-danger" v-if="errors.name">{{ errors.name }}</small>
                                </div>
                            </div>
                            <div class="cardalign">
                                <div class="col-md-6 form-group">
                                    <label for="company_name">Company Name</label>
                                    <input type="text" class="form-control" v-model="this.customer.company_name" />
                                    <small class="text-danger" v-if="errors.company_name">{{ errors.company_name
                                    }}</small>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="origin_hub">Origin Hub</label>
                                    <input type="text" class="form-control" v-model="this.customer.origin_hub" />
                                </div>
                            </div>
                            <div class="cardalign">
                                <div class="col-md-6 form-group">
                                    <label for="origin_code">Origin Code</label>
                                    <input type="text" class="form-control" v-model="this.customer.origin_code" />
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="number">Pincode</label>
                                    <input type="text" class="form-control" v-model="this.customer.pincode" />
                                </div>
                            </div>
                            <div class="cardalign">
                                <div class="col-md-6 form-group">
                                    <label for="city">City</label>
                                    <input type="text" class="form-control" v-model="this.customer.city" />
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="state">State</label>
                                    <input type="text" class="form-control" v-model="this.customer.state" />
                                </div>
                            </div>
                            <div class="cardalign">
                                <div class="col-md-6 form-group">
                                    <label for="country">Country</label>
                                    <input type="text" class="form-control" v-model="this.customer.country" />
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="contect_no">Contect No</label>
                                    <input type="text" class="form-control" v-model="this.customer.contact_no" />
                                </div>
                            </div>
                            <div class="cardalign">
                                <div class="col-md-6 form-group">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control" v-model="this.customer.email_id" />
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="address">Address</label>
                                    <textarea class="form-control" rows="2" v-model="this.customer.address"></textarea>
                                </div>
                            </div>

                            <div class="cardalign">
                                <div class="col-md-6 form-group">
                                    <label for="paymenttype">Payment Type</label>
                                    <input type="text" class="form-control" v-model="this.customer.payment_type" />
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="gst_no">GST Number</label>
                                    <input type="text" class="form-control" v-model="this.customer.gst_number" />
                                </div>
                            </div>

                            <div class="col-md-12 form-group">
                                <label for="status">Status</label>
                                <select class="form-select" v-model="this.customer.status">
                                    <option disabled value="">Select Status</option>
                                    <option value="Active">Active</option>
                                    <option value="InActive">InActive</option>
                                </select>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" @click="showaddcustomermodel()">Close</button>
                            <button v-if="!customer.cust_id" class="btn btn-primary"
                                @click="savecustomerdata()">Save</button>
                            <button v-else class="btn btn-primary" @click="updatecustomerdata()">Update</button>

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
import axios from 'axios';

import $ from 'jquery';

export default {
    name: "AllCustomer",
    data() {
        return {
            header: [],
            item: [],
            searchValue: '',
            selectedId: [],
            showaddmodel: false,
            currentTab: 'Customer',
            showModal: false,
            uploadcustomer: true,
            excelFile: null,
            customer: {
                code: '',
                name: '',
                company_name: '',
                origin_hub: '',
                origin_code: '',
                pincode: '',
                city: '',
                state: '',
                country: '',
                contact_no: '',
                address: '',
                payment_type: '',
                gst_number: '',
                email_id: '',
                status: '',
                cust_id: ''

            },
            errors: {
                code: '',
                name: '',
                company_name: ''
            }

        }
    },
    mounted() {
        this.getcustomer();
    },
    methods: {
        async getcustomer() {
            try {
                let result = await axios.get('inter-getcustomers');
                this.item = result.data.data;
                this.item = this.item.map((item, index) => {
                    return { ...item, sr_no: index + 1 }
                });

                if (this.item.length > 0) {

                    const importantKeys = [
                        "code", "name", "company_name", "origin_hub", "origin_code", "pincode", "city", "state",
                        "country", "contact_no", "address", "payment_type", "gst_number", "status"
                    ];

                    this.header = [
                        { text: "select", value: "checkbox", fixed: true, width: 80 },
                        { text: "sr_no", value: "sr_no", fixed: true, width: 80 }
                    ];

                    importantKeys.forEach(key => {
                        let maxLength = key.length;
                        this.item.forEach(row => {
                            let valueLength = String(row[key] ?? '').length;
                            if (valueLength > maxLength) {
                                maxLength = valueLength
                            }
                        });

                        const estimatedWidth = maxLength * 7 + 30;

                        this.header.push({
                            text: key,
                            value: key,
                            width: estimatedWidth
                        })
                    })

                    this.header.push({
                        text: "Action",
                        value: "Action",
                        width: 80
                    })

                }


            } catch (error) {
                console.log("Error is", error)
            }
        },
        toggleselectall(event) {
            if (event.target.checked) {
                this.selectedId = this.item.map(item => item.id)
            }
        },
        showaddcustomermodel() {
            this.showaddmodel = !this.showaddmodel
            this.customer.code = ''
            this.customer.name = ''
            this.customer.company_name = ''
            this.customer.origin_hub = ''
            this.customer.origin_code = ''
            this.customer.pincode = ''
            this.customer.city = ''
            this.customer.state = ''
            this.customer.country = ''
            this.customer.contact_no = ''
            this.customer.address = ''
            this.customer.payment_type = ''
            this.customer.gst_number = ''
            this.customer.email_id = ''
            this.customer.status = ''
            this.customer.cust_id = ''

            // Reset all errors
            this.errors = {
                code: '',
                name: '',
                company_name: ''
            };
        },
        async savecustomerdata() {
            try {
                let formdata = JSON.stringify(this.customer);
                let result = await axios.post('inter-storCustomer', formdata, {
                    headers: {
                        "Content-Type": "application/json"
                    }
                });

                if (result.data.status == true) {
                    this.showaddmodel = false
                    this.notify(result.data.message)
                    this.getcustomer()
                }

            } catch (error) {

                if (error.response && error.response.data.status === false) {
                    const mainerror = error.response.data.message;

                    // Reset all errors
                    this.errors = {
                        code: '',
                        name: '',
                        company_name: ''
                    };

                    // Loop through the error object and assign messages
                    for (let key in mainerror) {
                        if (Object.prototype.hasOwnProperty.call(this.errors, key)) {
                            this.errors[key] = mainerror[key][0];
                        }
                    }

                }
            }

        },
        async getcustomerbyid(id) {

            try {
                let result = await axios.get(`inter-customer-edit/${id}`);
                if (result.data.status == true) {
                    this.showaddmodel = true;
                    let datamain = result.data.data;
                    //  console.log(datamain)
                    this.customer.code = datamain.code
                    this.customer.name = datamain.name
                    this.customer.company_name = datamain.company_name
                    this.customer.origin_hub = datamain.origin_hub
                    this.customer.origin_code = datamain.origin_code
                    this.customer.pincode = datamain.pincode
                    this.customer.city = datamain.city
                    this.customer.state = datamain.state
                    this.customer.country = datamain.country
                    this.customer.contact_no = datamain.contact_no
                    this.customer.address = datamain.address
                    this.customer.payment_type = datamain.payment_type
                    this.customer.gst_number = datamain.gst_number
                    this.customer.email_id = datamain.email_id
                    this.customer.status = datamain.status
                    this.customer.cust_id = datamain.id

                }
            } catch (error) {
                console.log("Error is :", error)
            }
        },
        async updatecustomerdata() {
            let id = this.customer.cust_id;
            try {
                let formdata = JSON.stringify(this.customer);
                let result = await axios.post(`inter-update-customer/${id}`, formdata, {
                    headers: {
                        "Content-Type": "application/json"
                    }
                });
                if (result.data.status == true) {
                    this.showaddmodel = false
                    this.notify(result.data.message)
                    this.getcustomer()
                }
            } catch (error) {
                if (error.response && error.response.data.status === false) {
                    const mainerror = error.response.data.message;

                    // Reset all errors
                    this.errors = {
                        code: '',
                        name: '',
                        company_name: ''
                    };

                    // Loop through the error object and assign messages
                    for (let key in mainerror) {
                        if (Object.prototype.hasOwnProperty.call(this.errors, key)) {
                            this.errors[key] = mainerror[key][0];
                        }
                    }

                }
            }
        },
        async statuschange(id) {
            try {
                let result = await axios.post(`inter-customer/${id}/toggle-status`);
                if (result.data.status == true) {
                    this.notify(result.data.message)
                    this.getcustomer()
                }
            } catch (error) {
                console.log("Errro is", error)
            }
        },
        notify(message) {
            $.notify({
                message: message
            }, {
                type: 'minimal',
                placement: {
                    from: 'top',
                    align: 'center'
                },
                delay: 3000,
                template: `
                <div data-notify="container" class="col-xs-11 col-sm-3 alert custom-notify" role="alert">
                    <span data-notify="message">{2}</span>
                </div>
                `
            })
        },
        // pdf
        exportToPDF() {

            const data = this.item;
            const headers = this.header;

            const doc = new jsPDF()

            const columns = headers
                .filter(h => h.value !== 'checkbox')
                .map(h => h.text);

            const rows = data.map(item => columns.map(c => item[c.toLowerCase()] ?? ''));

            autoTable(doc,{
                head: [columns],
                body: rows
            })

            doc.save(`${this.currentTab}.pdf`);
        },
        //csv
        exportToCSV() {

            const data = this.item;
            const headers = this.header;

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
            saveAs(blob, `${this.currentTab}.csv`);
        },
        // excel
        exportToExcel() {

            const data = this.item;
            const headers = this.header;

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
            XLSX.writeFile(wb, `${this.currentTab}.xlsx`);
        },
                // bhupendra 22-08-2025
        handleFileChange(event) {
            // alert(event);
        this.excelFile = event.target.files[0];
        },
        async uploadcustomeers() {
        //  alert('uplodcustomer');

            const formData = new FormData();
            formData.append('excel', this.excelFile);

            try {
                let result =await axios.post(`uploadcustomeerss`,formData,{
                    'Content-Type': 'multipart/form-data'
                });
                if(result.data.status == true){

                    this.showModal = false;
                    this.notify(result.data.message);
                    this.getcustomer();

                }
            } catch (error) {
                console.error('Upload error:', error);
                alert('Upload failed');
            }
        },

        async downloadFile() {
            // alert('eteefgh');
            try {
                const response = await axios.get('/download/intercustomer', {
                    responseType: 'arraybuffer'
                });

                const blob = new Blob([response.data], {
                    type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                });

                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'customer.xlsx';
                document.body.appendChild(a);
                a.click();
                a.remove();
                window.URL.revokeObjectURL(url);
            } catch (err) {
                console.error('Download error:', err);
            }
        },
    }
}
</script>
<style scoped>
.page-header {
    display: flex;
    justify-content: space-between;
}

.page-header-inner {
    display: flex;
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

.cardalign {
    display: flex;
    justify-content: space-between;
}

.form-check,
.form-group {
    margin-bottom: 0;
    padding: 5px !important;
}

.modal-content {
    border: 1px solid black !important;
}

.custom-notify {
    background-color: #2d3a4f !important;
    /* Bootstrap success green */
    color: #fff !important;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    padding: 15px;
    font-size: 20px;
    font-weight: 600;
}

.custom-notify span[data-notify="message"] {
    color: #fff !important;
    /* force text color */
}
</style>
