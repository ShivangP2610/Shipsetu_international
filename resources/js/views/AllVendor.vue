<template>
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <div class="page-header-inner">
                    <h3 class="fw-bold mb-3">Vendor</h3>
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
                            <a href="#">All Vendor</a>
                        </li>
                        <li class="separator">
                            <i class="icon-arrow-right"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">Vendor</a>
                        </li>
                    </ul>
                </div>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-primary btn-round" @click="showvendormodel()">Add Vendor</a>
                    <a href="#" class="btn btn-primary btn-round" v-if="uploadvendor" @click="showModal = true">
                        Upload Vendor
                    </a>
                </div>

                <div v-if="showModal" class="modal-backdrop d-flex align-items-center justify-content-center">
                    <div class="modal-box p-4 bg-white rounded shadow-lg" style="width:400px;">
                        <h3 class="mb-3">Upload Excel File</h3>

                        <input type="file" @change="handleFileChange" accept=".xlsx, .xls" class="form-control mb-3" />

                        <div class="d-flex justify-content-end gap-2">
                            <button @click="downloadFile" class="btn btn-secondary">Download Format</button>
                            <button @click="uploadvendors" :disabled="!excelFile" class="btn btn-success">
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
                                <EasyDataTable :headers="header" :items="item" :rows-per-page=10 border-cell
                                    :buttons-pagination=true theme-color="#1d90ff" :search-value="searchValue"
                                    table-class-name="customize-table">
                                    <template #header="header">
                                        {{ header.text.toUpperCase() }}
                                    </template>
                                    <template #header-checkbox>
                                        <input type="checkbox" @change="toggleselectall"
                                            :checked="selectedId.length === item.length">
                                    </template>
                                    <template #item-checkbox="{ id }">
                                        <input type="checkbox" :value="id" v-model="this.selectedId">
                                    </template>
                                    <template #item-status="{ status, id }">
                                        <button :class="status == 'Active' ? 'btn-success' : 'btn-danger'"
                                            @click="statuschange(id)">{{ status }}</button>
                                    </template>
                                    <template #item-Action="{ id }">
                                        <button @click="getvendordataid(id)"><i
                                                class="fa-solid fa-pen-to-square"></i></button>
                                    </template>
                                </EasyDataTable>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bootstrap modal -->
            <div class="modal fade" tabindex="-1" :class="{ show: showaddmodel }" style="display: block;"
                v-if="showaddmodel">
                <div class="modal-dialog modal-md">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Vendor</h5>
                            <button type="button" class="btn-close" @click="showvendormodel()"></button>
                        </div>
                        <div class="modal-body">
                            <!-- Your form or inputs here -->
                            <div class="col-md-12 form-group">
                                <label for="vendorname">Vendor Name</label>
                                <input type="text" class="form-control" v-model="this.vendor.vendor_name" />
                                <small class="text-danger" v-if="errors.vendor_name">{{ errors.vendor_name }}</small>

                            </div>
                            <div class="col-md-12 form-group">
                                <label for="vendorcode">Vendor Code</label>
                                <input type="text" class="form-control" v-model="this.vendor.vendor_code" />
                                <small class="text-danger" v-if="errors.vendor_code">{{ errors.vendor_code }}</small>

                            </div>

                            <div class="col-md-21 form-group">
                                <label for="status">Status</label>
                                <select class="form-select" v-model="this.vendor.status">
                                    <option disabled value="">Select Status</option>
                                    <option value="Active">Active</option>
                                    <option value="InActive">InActive</option>
                                </select>
                                <small class="text-danger" v-if="errors.status">{{ errors.status }}</small>

                            </div>

                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" @click="showvendormodel()">Close</button>
                            <button v-if="!vendor.vendor_id" class="btn btn-primary"
                                @click="savevendordata()">Save</button>
                            <button v-else class="btn btn-primary" @click="updatevendordata()">Update</button>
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
    name: "AllVendor",
    data() {
        return {
            header: [],
            item: [],
            searchValue: '',
            showaddmodel: false,
            selectedId: [],
            currentTab: 'Vendor',
            showModal: false,
            uploadvendor: true,
            excelFile: null,
            vendor: {
                vendor_name: '',
                vendor_code: '',
                status: '',
                vendor_id: ''
            },
            errors: {
                vendor_name: '',
                vendor_code: '',
                status: ''
            }
        }
    },
    mounted() {
        this.getvendordata()
    },
    methods: {
        //get all
        async getvendordata() {
            try {
                let result = await axios.get('inter-getvendors');
                this.item = result.data.data;
                this.item = this.item.map((item, index) => {
                    return { ...item, sr_no: index + 1 }
                });

                if (this.item.length > 0) {
                    const importantKeys = [
                        "vendor_name", "vendor_code", "status"
                    ];

                    this.header = [
                        { text: "select", value: "checkbox", width: 80, fixed: true },
                        { text: "sr_no", value: "sr_no", width: 80, fixed: true }
                    ];

                    importantKeys.forEach(key => {
                        let maxLength = key.length;
                        this.item.forEach(row => {
                            let valueLength = String(row[key] ?? '').length;
                            if (valueLength > maxLength) {
                                maxLength = valueLength
                            }
                        })
                        // const estimatedWidth = maxLength * 15 + 10;
                        const estimatedWidth = 150;

                        this.header.push({
                            text: key,
                            value: key,
                            width: estimatedWidth
                        });
                    });

                    this.header.push({
                        text: "Action",
                        value: "Action",
                        width: 80
                    });
                }


            } catch (error) {
                console.log("Error is", error)
            }
        },
        // status cahnge
        async statuschange(id) {
            try {
                let result = await axios.post(`inter-vendors/${id}/toggle-status`);
                console.log(result.data)
                if (result.data.status == true) {
                    this.notify(result.data.message)
                    this.getvendordata();
                }
            } catch (error) {
                console.log("Error is ", error)
            }
        },
        // model show hide
        showvendormodel() {
            this.showaddmodel = !this.showaddmodel
            this.vendor.vendor_name = '',
                this.vendor.vendor_code = '',
                this.vendor.status = '',
                this.vendor.vendor_id = ''

            // Reset all errors
            this.errors = {
                vendor_name: '',
                vendor_code: '',
                status: ''
            };

        },
        //save
        async savevendordata() {
            try {
                let formdata = JSON.stringify(this.vendor);
                let result = await axios.post('inter-vendors-store', formdata, {
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });
                if (result.data.status == true) {
                    this.showaddmodel = false;
                    this.notify(result.data.message)
                    this.getvendordata()
                }
            } catch (error) {
                if (error.response && error.response.data.status === false) {
                    const mainerror = error.response.data.message;

                    // Reset all errors
                    this.errors = {
                        vendor_name: '',
                        vendor_code: '',
                        status: ''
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
        // select all
        toggleselectall(event) {
            if (event.target.checked) {
                this.selectedId = this.item.map(item => item.id)
            }
            else {
                this.selectedId = [];
            }
        },
        //get by id
        async getvendordataid(id) {
            try {
                let result = await axios.get(`inter-vendors-edit/${id}`);
                if (result.data.status == true) {
                    this.showaddmodel = true
                    let datamain = result.data.data;
                    this.vendor.vendor_name = datamain.vendor_name
                    this.vendor.vendor_code = datamain.vendor_code
                    this.vendor.status = datamain.status
                    this.vendor.vendor_id = datamain.id
                }
            } catch (error) {
                console.log("Error is", error)
            }
        },
        //update
        async updatevendordata() {
            let id = this.vendor.vendor_id;
            try {
                let formdata = JSON.stringify(this.vendor);
                let result = await axios.post(`inter-vendors-update/${id}`, formdata, {
                    headers: {
                        "Content-Type": "application/json"
                    }
                });
                if (result.data.status == true) {
                    this.showaddmodel = false;
                    this.notify(result.data.message)
                    this.getvendordata()
                }
            } catch (error) {
                if (error.response && error.response.data.status === false) {
                    const mainerror = error.response.data.message;

                    // Reset all errors
                    this.errors = {
                        vendor_name: '',
                        vendor_code: '',
                        status: ''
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
        //message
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
                async downloadFile() {
            // alert('testchemarabhai');

            try {
                const response = await axios.get('/download/intervendor', {
                    responseType: 'arraybuffer'
                });

                const blob = new Blob([response.data], {
                    type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                });

                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'vendor.xlsx';
                document.body.appendChild(a);
                a.click();
                a.remove();
                window.URL.revokeObjectURL(url);
            } catch (err) {
                console.error('Download error:', err);
            }
        },
        handleFileChange(event) {
            // alert(event);
            this.excelFile = event.target.files[0];
        },
        async uploadvendors() {
        //  alert('dgdg');

            const formData = new FormData();
            formData.append('excel', this.excelFile);

            try {
                let result =await axios.post(`uploadvendors`,formData,{
                    'Content-Type': 'multipart/form-data'
                });
                if(result.data.status == true){

                    this.showModal = false;
                    this.notify(result.data.message);
                    this.getvendordata();

                }
            } catch (error) {
                console.error('Upload error:', error);
                alert('Upload failed');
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
