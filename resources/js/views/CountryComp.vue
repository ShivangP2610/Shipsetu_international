<template>
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <div class="page-header-inner">
                    <h3 class="fw-bold mb-3">Country</h3>
                    <ul class="breadcrumbs mb-3">
                        <li class="nav-home">
                            <router-link to="/"><i class="icon-home"></i></router-link>
                        </li>
                        <li class="separator">
                            <i class="icon-arrow-right"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">Shipping Country</a>
                        </li>
                        <li class="separator">
                            <i class="icon-arrow-right"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">Country</a>
                        </li>
                    </ul>
                </div>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-primary btn-round" @click="showaddmodel()">Add Country</a>
                    <a href="#" class="btn btn-primary btn-round" v-if="uploadcountry" @click="showModal = true">
                        Upload Country
                    </a>
                </div>
                <div v-if="showModal" class="modal-backdrop d-flex align-items-center justify-content-center">
                    <div class="modal-box p-4 bg-white rounded shadow-lg" style="width:400px;">
                        <h3 class="mb-3">Upload Excel File</h3>

                        <input type="file" @change="handleFileChange" accept=".xlsx, .xls" class="form-control mb-3" />

                        <div class="d-flex justify-content-end gap-2">

                            <button @click="downloadFile" class="btn btn-secondary">Download Format</button>
                            <button @click="uploadcountryy" :disabled="!excelFile" class="btn btn-success">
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
                                    :buttons-pagination=true :search-value=searchValue theme-color="#1d90ff" border-cell
                                    table-class-name="customize-table">
                                    <template #header="header">
                                        {{ header.text.toUpperCase() }}
                                    </template>
                                    <template #header-checkbox>
                                        <input type="checkbox" @change="toggleSelectAll"
                                            :checked="selectedIds.length === item.length" />
                                    </template>
                                    <template #item-checkbox="{ country_id }">
                                        <input type="checkbox" :value="country_id" v-model="selectedIds" />
                                    </template>
                                    <template #item-status="{ status, country_id }">
                                        <button :class="status == 1 ? 'btn-success' : 'btn-danger'"
                                            @click="statuschange(country_id)">
                                            {{ status == 1 ? 'Active' : 'InActive' }}
                                        </button>
                                    </template>
                                    <template #item-Action="{ country_id }">
                                        <button @click="getcountrydataid(country_id)">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                    </template>
                                </EasyDataTable>

                            </div>
                            <!-- Bootstrap modal -->
                            <div class="modal fade" tabindex="-1" :class="{ show: showcountrymodel }"
                                style="display: block;" v-if="showcountrymodel">
                                <div class="modal-dialog modal-md">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Add Country</h5>
                                            <button type="button" class="btn-close" @click="showaddmodel()"></button>
                                        </div>
                                        <div class="modal-body">
                                            <!-- Your form or inputs here -->
                                            <div class="col-md-12 form-group">
                                                <label for="countryname">Country Name</label>
                                                <input type="text" class="form-control"
                                                    v-model="this.country.country_name" />
                                                <small class="text-danger" v-if="errors.country_name">{{
                                                    errors.country_name
                                                    }}</small>
                                            </div>

                                            <div class="col-md-12 form-group">
                                                <label for="countrydialcode">Country Dial_Code</label>
                                                <input type="text" class="form-control"
                                                    v-model="this.country.dial_code" />
                                                <small class="text-danger" v-if="errors.dial_code">{{
                                                    errors.dial_code
                                                    }}</small>
                                            </div>

                                            <div class="col-md-12 form-group">
                                                <label for="countrycode">Country Code</label>
                                                <input type="text" class="form-control"
                                                    v-model="this.country.code" />
                                                <small class="text-danger" v-if="errors.code">{{
                                                    errors.code
                                                    }}</small>
                                            </div>


                                            <div class="col-md-21 form-group">
                                                <label for="status">Status</label>
                                                <select class="form-select" v-model="this.country.status">
                                                    <option value="1">Active</option>
                                                    <option value="0">InActive</option>
                                                </select>
                                                <small class="text-danger" v-if="errors.status">{{ errors.status
                                                    }}</small>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" @click="showaddmodel()">Close</button>
                                            <button v-if="!country.country_id" class="btn btn-primary"
                                                @click="savecountrydata()">Save</button>
                                            <button v-else class="btn btn-primary"
                                                @click="updatecountrydata()">Update</button>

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
    name: "CountryComp",
    data() {
        return {
            header: [],
            item: [],
            searchValue: '',
            currentTab: 'Country',
            selectedIds: [],
            showcountrymodel: false,
            showModal: false,
            uploadcountry: true,
            excelFile: null,
            country: {
                country_name: '',
                status: '',
                country_id: '',
                dial_code:'',
                code:''
            },
            errors: {
                country_name: '',
                status: '',
                dial_code:'',
                code:''
            }
        }
    },
    mounted() {
        this.getcountrydata();
    },
    methods: {
        // get data
        async getcountrydata() {
            try {
                let result = await axios.get("inter-countries");
                this.item = result.data.data;
                this.item = this.item.map((item, index) => {
                    return { ...item, id: index + 1 };
                })
                if (this.item.length > 0) {

                    const importantKeys = [
                        "id", "country_name","dial_code","code", "status"
                    ];

                    this.header = [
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

                        this.header.push({
                            text: key,
                            value: key,
                            width: estimatedWidth
                        })
                    });
                    this.header.push({
                        text: 'Action',
                        value: "Action",
                        width: 50
                    })

                }

            } catch (error) {
                console.log(error)
            }
        },
        // status change
        async statuschange(country_id) {
            try {
                let result = await axios.post(`inter-countries/${country_id}/toggle-status`);
                if (result.data.status == true) {
                    this.notify(result.data.message)
                    this.getcountrydata();
                }
            } catch (error) {
                console.log("Error is :", error)
            }
        },
        //select all
        toggleSelectAll(event) {
            if (event.target.checked) {
                this.selectedIds = this.item.map(items => items.country_id)
            }
            else {
                this.selectedIds = []
            }
        },
        //model open close
        showaddmodel() {
            this.showcountrymodel = !this.showcountrymodel
            this.country.country_name = ''
            this.country.status = ''
            this.country.country_id = ''
            this.country.dial_code = ''

            // Reset all errors
            this.errors = {
                country_name: '',
                status: '',
                dial_code: ''
            };

        },
        //save
        async savecountrydata() {
            try {
                let formdata = JSON.stringify(this.country);
                let result = await axios.post("inter-countries-store", formdata, {
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });
                if (result.data.status == true) {
                    this.showcountrymodel = false
                    this.notify(result.data.message)
                    this.getcountrydata()
                }
            } catch (error) {
                if (error.response && error.response.data.status === false) {
                    const mainerror = error.response.data.message;

                    // Reset all errors
                    this.errors = {
                        country_name: '',
                        status: '',
                        dial_code: '',
                        code:''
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
        //get by id
        async getcountrydataid(country_id) {
            try {
                let result = await axios.get(`inter-countries-edit/${country_id}`);
                if (result.data.status == true) {
                    this.showcountrymodel = true
                    let datamain = result.data.data;
                    this.country.country_name = datamain.country_name
                    this.country.status = datamain.status
                    this.country.country_id = datamain.country_id
                    this.country.dial_code = datamain.dial_code
                    this.country.code = datamain.code
                }
            } catch (error) {
                console.log("Error is :", error)
            }
        },
        // update
        async updatecountrydata() {
            let id = this.country.country_id;
            try {
                let formdata = JSON.stringify(this.country);
                let result = await axios.post(`inter-countries-update/${id}`, formdata, {
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });

                if (result.data.status == true) {
                    this.showcountrymodel = false
                    this.notify(result.data.message)
                    this.getcountrydata()
                }
            } catch (error) {
                if (error.response && error.response.data.status === false) {
                    const mainerror = error.response.data.message;

                    // Reset all errors
                    this.errors = {
                        country_name: '',
                        status: '',
                        dial_code:'',
                        code:''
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
                handleFileChange(event) {
            // alert(event);
            this.excelFile = event.target.files[0];
        },
        async uploadcountryy() {
            //  alert('uplodcountry');

            const formData = new FormData();
            formData.append('excel', this.excelFile);

            try {
                let result = await axios.post(`uploadcountrry`, formData, {
                    'Content-Type': 'multipart/form-data'
                });
                if (result.data.status == true) {

                    this.showModal = false;
                    this.notify(result.data.message);
                    this.getcountrydata();


                }
            } catch (error) {
                console.error('Upload error:', error);
                alert('Upload failed');
            }
        },

        async downloadFile() {
            // alert('eteefgh');
            try {
                const response = await axios.get('/download/intercountry', {
                    responseType: 'arraybuffer'
                });

                const blob = new Blob([response.data], {
                    type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                });

                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'country.xlsx';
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

.modal-content {
    background-color: #f5f7fd;
    border: 1px solid black !important;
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

.easy-table-wrapper {
    margin-top: 10px;
    height: 470px;
    position: relative;
    overflow: visible;
}
</style>
