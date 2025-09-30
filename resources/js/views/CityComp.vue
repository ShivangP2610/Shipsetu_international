<template>
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <div class="page-header-inner">
                    <h3 class="fw-bold mb-3">City</h3>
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
                            <a href="#">Shipping City</a>
                        </li>
                        <li class="separator">
                            <i class="icon-arrow-right"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">City</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <a href="#" class="btn btn-primary btn-round" @click="showAddModaldata">Add City</a>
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
                                <EasyDataTable :headers="headers" :items="item" :rows-per-page=10
                                    :buttons-pagination=true theme-color="#1d90ff" border-cell
                                    table-class-name="customize-table" :search-value=searchValue>
                                    <template #header="headers">
                                        {{ headers.text.toUpperCase() }}
                                    </template>
                                    <template #header-checkbox>
                                        <input type="checkbox" @change="toggleSelectAll"
                                            :checked="selectedIds.length === item.length" />
                                    </template>
                                    <template #item-checkbox="{ city_id }">
                                        <input type="checkbox" :value="city_id" v-model="selectedIds" />
                                    </template>
                                    <template #item-status="{ status, city_id }">
                                        <button :class="status == 1 ? 'btn-success' : 'btn-danger'"
                                            @click="statuschange(city_id)">
                                            {{ status == 1 ? 'Active' : 'InActive' }}</button>
                                    </template>
                                    <template #item-Action="{ city_id }">
                                        <button @click="getcitydata(city_id)">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>

                                    </template>

                                </EasyDataTable>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Bootstrap modal -->
            <div class="modal fade" tabindex="-1" :class="{ show: showAddModal }" style="display: block;"
                v-if="showAddModal">
                <div class="modal-dialog modal-md">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add City</h5>
                            <button type="button" class="btn-close" @click="showAddModaldata()"></button>

                        </div>
                        <div class="modal-body">
                            <!-- Your form or inputs here -->
                            <div class="col-md-12 form-group">
                                <label for="cityname">City Name</label>
                                <input type="text" class="form-control" v-model="this.city.cityname" />
                                <small class="text-danger" v-if="errors.cityname">{{ errors.cityname }}</small>

                            </div>
                            <div class="col-md-12 form-group">
                                <label for="citycode">City Code</label>
                                <input type="text" class="form-control" v-model="this.city.citycode" />
                                <small class="text-danger" v-if="errors.citycode">{{ errors.citycode }}</small>

                            </div>
                            <div class="col-md-21 form-group">
                                <label for="status">Status</label>
                                <select class="form-select" v-model="this.city.status">
                                    <option value="1">Active</option>
                                    <option value="0">InActive</option>
                                </select>
                                <small class="text-danger" v-if="errors.status">{{ errors.status }}</small>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" @click="showAddModaldata()">Close</button>
                            <button v-if="!city.cityid" class="btn btn-primary" @click="postcitydata()">Save</button>
                            <button v-else class="btn btn-primary" @click="updatecitydata()">Update</button>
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
    name: "CityComp",
    data() {
        return {
            headers: [],
            item: [],
            searchValue: "",
            selectedIds: [],
            currentTab: 'Citi',
            showAddModal: false,
            city: {
                cityname: '',
                citycode: '',
                status: '',
                cityid: ''
            },
            errors: {
                cityname: '',
                citycode: '',
                status: ''
            }
        }
    },
    mounted() {
        this.fetchallcity();
    },
    methods: {
        async fetchallcity() {
            try {
                let result = await axios.get("inter-cities");
                this.item = result.data.data;
                this.item = this.item.map((item, index) => {
                    return { ...item, id: index + 1 };
                })
                if (this.item.length > 0) {
                    const importantKeys = [
                        "id", "city_name", "city_code", "status"
                    ];

                    this.headers = [
                        { text: "Select", value: "checkbox", fixed: true, width: 50 },
                    ];

                    importantKeys.forEach(key => {

                        let maxLength = key.length;
                        this.item.forEach(row => {
                            const valueLength = String(row[key] ?? '').length;
                            if (valueLength > maxLength) {
                                maxLength = valueLength
                            }

                        });

                        const estimatedWidth = maxLength * 15 + 10;

                        this.headers.push({
                            text: key,
                            value: key,
                            width: estimatedWidth
                        });


                    })
                    this.headers.push({
                        text: 'Action',
                        value: "Action",
                        width: 50
                    })

                }
            } catch (error) {
                console.log(error)
            }
        },
        toggleSelectAll(event) {
            if (event.target.checked) {
                this.selectedIds = this.item.map(items => items.city_id)
            }
            else {
                this.selectedIds = []
            }
        },
        // city status change
        async statuschange(city_id) {
            try {
                let result = await axios.post(`inter-cities/${city_id}/toggle-status`);
                if (result.data.status === true) {
                    this.notify(result.data.message)
                    this.fetchallcity();
                }
            } catch (error) {
                console.log("Error toggling status:", error)
            }

        },
        showAddModaldata() {
            this.showAddModal = !this.showAddModal
            this.city.cityname = ''
            this.city.citycode = ''
            this.city.status = ''
            this.city.cityid = ''
            // Reset all errors
            this.errors = {
                cityname: '',
                citycode: '',
                status: ''
            };
        },
        // add city
        async postcitydata() {

            let formdata = JSON.stringify(this.city);
            try {
                let result = await axios.post('inter-cities-store', formdata, {
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });
                if (result.data.status == true) {
                    this.showAddModal = false
                    this.notify(result.data.message)
                    this.fetchallcity();
                }
            } catch (error) {
                if (error.response && error.response.data.status === false) {
                    const mainerror = error.response.data.message;

                    // Reset all errors
                    this.errors = {
                        cityname: '',
                        citycode: '',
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
        // get city
        async getcitydata(city_id) {
            this.city.cityid = '';
            try {

                let result = await axios.get(`inter-cities-edit/${city_id}`);
                if (result.data.status == true) {
                    this.showAddModal = true
                    let datamain = result.data.data;
                    this.city.cityname = datamain.city_name
                    this.city.citycode = datamain.city_code
                    this.city.status = datamain.status
                    this.city.cityid = datamain.city_id

                }
            } catch (error) {
                console.log("Error is ", error)
            }
        },
        // update city
        async updatecitydata() {
            let id = this.city.cityid;
            let formdata = JSON.stringify(this.city);
            try {
                let result = await axios.post(`inter-cities-update/${id}`, formdata, {
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });
                console.log(result.data.data)
                if (result.data.status == true) {
                    this.showAddModal = false
                    this.notify(result.data.message)
                    this.fetchallcity();
                }
            } catch (error) {
                if (error.response && error.response.data.status === false) {
                    const mainerror = error.response.data.message;

                    // Reset all errors
                    this.errors = {
                        cityname: '',
                        citycode: '',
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
        // notify message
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
            const headers = this.headers;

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
            const headers = this.headers;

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
            const headers = this.headers;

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
    }
}
</script>
<style scoped>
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

.page-header {
    display: flex;
    justify-content: space-between;
}

.page-header-inner {
    display: flex;
}

.modal-content {
    background-color: #f5f7fd;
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
