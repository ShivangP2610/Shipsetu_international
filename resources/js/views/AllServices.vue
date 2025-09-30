<template>
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <div class="page-header-inner">
                    <h3 class="fw-bold mb-3">Services</h3>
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
                            <a href="#">All Services</a>
                        </li>
                        <li class="separator">
                            <i class="icon-arrow-right"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">Services</a>
                        </li>
                    </ul>
                </div>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-primary btn-round" @click="showservicemodel()">Add Service</a>
                    <a href="#" class="btn btn-primary btn-round" v-if="uploadservice" @click="showModal = true">
                            Upload Services
                    </a>
                </div>

                <div v-if="showModal" class="modal-backdrop d-flex align-items-center justify-content-center">
                    <div class="modal-box p-4 bg-white rounded shadow-lg" style="width:400px;">
                        <h3 class="mb-3">Upload Excel File</h3>

                        <input type="file" @change="handleFileChange" accept=".xlsx, .xls" class="form-control mb-3" />

                        <div class="d-flex justify-content-end gap-2">

                            <button @click="downloadFile" class="btn btn-secondary">Download Format</button>
                            <button @click="uploadservices" :disabled="!excelFile" class="btn btn-success">
                                Upload
                            </button>
                            <button @click="showModal = false" class="btn btn-secondary">
                                Cancel
                            </button>

                            <!-- <a href="#" class="btn btn-success btn-round" @click="downloadExcel"> Download Excel</a>  -->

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
                                <EasyDataTable :headers="header" :items="item" :rows-per-page=10 theme-color="#1d90ff"
                                    :buttons-pagination=true :search-value=searchValue border-cell
                                    table-class-name="customize-table">
                                    <template #header="header">
                                        {{ header.text.toUpperCase() }}
                                    </template>
                                    <template #header-checkbox>
                                        <input type="checkbox" @change="toggleselectall"
                                            :checked="selectedIds.length === item.length" />
                                    </template>
                                    <template #item-checkbox="{ service_id }">
                                        <input type="checkbox" :value="service_id" v-model="selectedIds" />
                                    </template>
                                    <template #item-status="{ status, service_id }">
                                        <button :class="status == 'Active' ? 'btn-success' : 'btn-danger'"
                                            @click="statuschange(service_id)">
                                            {{ status }}
                                        </button>
                                    </template>
                                    <template #item-Action="{ service_id }">
                                        <button @click="getservicedataid(service_id)"><i
                                                class="fa-solid fa-pen-to-square"></i></button>
                                    </template>
                                    <template #item-Rate="{service_id}">
                                        <button @click="getserviceratedata(service_id)"><i
                                                class="fa-regular fa-money-bill-1"></i></button>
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
                            <h5 class="modal-title">Add Service</h5>
                            <button type="button" class="btn-close" @click="showservicemodel()"></button>
                        </div>
                        <div class="modal-body">
                            <!-- Your form or inputs here -->
                            <div class="col-md-12 form-group">
                                <label for="cityname">Parent Service Name</label>
                                <input type="text" class="form-control" v-model="this.service.parent_service_name" />
                                <small class="text-danger" v-if="errors.parent_service_name">{{
                                    errors.parent_service_name
                                    }}</small>

                            </div>
                            <div class="col-md-12 form-group">
                                <label for="citycode">Service Name</label>
                                <input type="text" class="form-control" v-model="this.service.service_name" />
                                <small class="text-danger" v-if="errors.service_name">{{ errors.service_name }}</small>

                            </div>

                            <div class="col-md-12 form-group">
                                <label for="citycode">Display Service Name</label>
                                <input type="text" class="form-control" v-model="this.service.display_service_name" />
                                <small class="text-danger" v-if="errors.display_service_name">{{ errors.display_service_name }}</small>

                            </div>

                            <div class="col-md-12 form-group">
                                <label for="citycode">Country</label>
                                <select class="form-select" v-model="this.service.country_id">
                                    <option disabled value="">Select a country</option>
                                    <option v-for="country in this.country" :key="country.country_id"
                                        :value="country.country_id">{{
                                            country.country_name }}</option>
                                </select>
                                <small class="text-danger" v-if="errors.country_id">{{ errors.country_id }}</small>
                            </div>
                            <div class="col-md-12 form-group">
                                <label for="status">Status</label>
                                <select class="form-select" v-model="this.service.ser_status">
                                    <option disabled value="">Select Status</option>
                                    <option value="Active">Active</option>
                                    <option value="InActive">InActive</option>
                                </select>
                                <small class="text-danger" v-if="errors.ser_status">{{ errors.ser_status }}</small>
                            </div>
                            <div class="col-md-12 form-group">
                                <label for="citycode">ETT Capital</label>
                                <input type="text" class="form-control" v-model="this.service.service_ett_capital" />
                                <small class="text-danger" v-if="errors.service_ett_capital">{{
                                    errors.service_ett_capital
                                    }}</small>
                            </div>
                            <div class="col-md-12 form-group">
                                <label for="citycode">Max Weight</label>
                                <input type="text" class="form-control" v-model="this.service.service_weight_to_be" />
                                <small class="text-danger" v-if="errors.service_weight_to_be">{{
                                    errors.service_weight_to_be
                                    }}</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" @click="showservicemodel()">Close</button>
                            <button v-if="!service.service_id" class="btn btn-primary"
                                @click="saveservicedata()">Save</button>
                            <button v-else class="btn btn-primary" @click="updateservicedata()">Update</button>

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
    name: "AllServices",
    data() {
        return {
            header: [],
            item: [],
            searchValue: '',
            currentTab: 'Service',
            selectedIds: [],
            showaddmodel: false,
            showModal: false,
            uploadservice: true,
            excelFile: null,
            country: [],
            service: {
                parent_service_name: '',
                service_name: '',
                country_id: '',
                ser_status: '',
                service_ett_capital: '',
                service_weight_to_be: '',
                service_id: '',
                display_service_name:''
            },
            errors: {
                parent_service_name: '',
                service_name: '',
                country_id: '',
                ser_status: '',
                service_ett_capital: '',
                service_weight_to_be: '',
                display_service_name:''
            }
        }
    },
    mounted() {
        this.getservicesdata();
        this.getcountry();
    },
    methods: {
        //get country
        async getcountry() {
            try {
                let result = await axios.get('inter-countries');
                if (result.data.status == true) {
                    this.country = result.data.data
                }
            } catch (error) {
                console.log("Error is:", error)
            }
        },
        // get serivces
        async getservicesdata() {
            try {
                let result = await axios.get("inter-getservices")
                this.item = result.data.data;
                this.item = this.item.map((item, index) => {
                    return { ...item, id: index + 1, ett: item.ett + '  (BUSINESS DAYS)' };
                })

                if (this.item.length > 0) {
                    const importantKeys = [
                        "parent_service_name", "service_name","display_service_name", "country_name", "ett", "status"
                    ];
                    this.header = [
                        { text: "Select", value: "checkbox", fixed: true, width: 80 },
                        { text: "id", value: "id", fixed: true, width: 80 },
                    ];

                    importantKeys.forEach(key => {

                        let maxLength = key.length;
                        this.item.forEach(row => {
                            const valueLength = String(row[key] ?? '').length;
                            if (valueLength > maxLength) {
                                maxLength = valueLength
                            }

                        });

                        // const estimatedWidth = maxLength * 15 + 10;
                        const estimatedWidth = 180;

                        this.header.push({
                            text: key,
                            value: key,
                            width: estimatedWidth
                        });


                    })

                    // shivang 04-07-2025
                    this.header.push({
                        text: "Rate",
                        value: "Rate",
                        width: 50
                    });

                    this.header.push({
                        text: "Action",
                        value: "Action",
                        width: 70
                    });



                }
            } catch (error) {
                console.log("Error is :", error)
            }
        },
        //status change
        async statuschange(service_id) {
            try {
                let result = await axios.post(`inter-services/${service_id}/toggle-status`);
                if (result.data.status == true) {
                    this.notify(result.data.message)
                    this.getservicesdata()
                }
            } catch (error) {
                console.log("Error is :", error)
            }
        },
        //select all
        toggleselectall(event) {
            if (event.target.checked) {
                this.selectedIds = this.item.map(items => items.service_id)
            }
            else {
                this.selectedIds = [];
            }
        },
        //moel show
        showservicemodel() {
            this.showaddmodel = !this.showaddmodel
            this.service.parent_service_name = ''
            this.service.service_name = ''
            this.service.ser_status = ''
            this.service.country_id = ''
            this.service.service_ett_capital = ''
            this.service.service_weight_to_be = ''
            this.service.service_id = ''
            this.service.display_service_name = ''

            // Reset all errors
            this.errors = {
                parent_service_name: '',
                service_name: '',
                country_id: '',
                ser_status: '',
                service_ett_capital: '',
                service_weight_to_be: '',
                display_service_name:''
            };
        },
        //save
        async saveservicedata() {
            const formdata = JSON.stringify(this.service)
            try {
                let result = await axios.post("inter-services-store", formdata, {
                    headers: {
                        'Content-Type': 'application/json'
                    }
                })
                if (result.data.status == true) {
                    this.showaddmodel = false
                    this.notify(result.data.message)
                    this.getservicesdata()
                }
            } catch (error) {
                if (error.response && error.response.data.status === false) {
                    const mainerror = error.response.data.message;

                    // Reset all errors
                    this.errors = {
                        parent_service_name: '',
                        service_name: '',
                        country_id: '',
                        ser_status: '',
                        service_ett_capital: '',
                        service_weight_to_be: '',
                        display_service_name:''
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
        //get
        async getservicedataid(service_id) {
            try {
                let result = await axios.get(`inter-services-edit/${service_id}`);
                if (result.data.status == true) {
                    this.showaddmodel = true
                    let datamain = result.data.data;
                    this.service.parent_service_name = datamain.parent_service_name
                    this.service.service_name = datamain.service_name
                    this.service.ser_status = datamain.status
                    this.service.country_id = datamain.country_id
                    this.service.service_ett_capital = datamain.ett
                    this.service.service_weight_to_be = datamain.weight_to_be
                    this.service.service_id = datamain.service_id
                    this.service.display_service_name = datamain.display_service_name
                }

            } catch (error) {
                console.log("Errro is :", error)
            }
        },
        //update
        async updateservicedata() {
            let id = this.service.service_id;
            try {
                let formdata = JSON.stringify(this.service);
                let result = await axios.post(`inter-services-update/${id}`, formdata, {
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });
                if (result.data.status == true) {
                    this.showaddmodel = false
                    this.notify(result.data.message)
                    this.getservicesdata()
                }
            } catch (error) {
                if (error.response && error.response.data.status === false) {
                    const mainerror = error.response.data.message;

                    // Reset all errors
                    this.errors = {
                        parent_service_name: '',
                        service_name: '',
                        country_id: '',
                        ser_status: '',
                        service_ett_capital: '',
                        service_weight_to_be: '',
                        display_service_name:''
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
        // message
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

        // shivang 04-07-2025
        getserviceratedata(service_id){
            this.$router.push({ name: 'ServiceRate', params: { service_id } });
        },
        handleFileChange(event) {
            // alert(event);
            this.excelFile = event.target.files[0];
        },
        async uploadservices() {
            //  alert('dgdg');

            const formData = new FormData();
            formData.append('excel', this.excelFile);

            try {
                let result = await axios.post(`uploadservicess`, formData, {
                    'Content-Type': 'multipart/form-data'
                });
                if (result.data.status == true) {

                    this.showModal = false;
                    this.notify(result.data.message);
                    this.getservicesdata();

                }
            } catch (error) {
                console.error('Upload error:', error);
                alert('Upload failed');
            }
        },
        async downloadFile() {

            try {
                const response = await axios.get('/download/interservices', {
                    responseType: 'arraybuffer'
                });

                const blob = new Blob([response.data], {
                    type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                });

                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'services.xlsx';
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
