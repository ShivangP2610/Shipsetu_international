<template>
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <div class="page-header-inner">
                    <h3 class="fw-bold mb-3">Pincode</h3>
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
                            <a href="#">All Pincode</a>
                        </li>
                        <li class="separator">
                            <i class="icon-arrow-right"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">Pincode</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <a href="#" class="btn btn-primary btn-round" @click="showproductmodel()">Add Pincode</a>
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
                                    table-class-name="customize-table" border-cell :search-value="searchValue"
                                    :buttons-pagination=true>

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
                                    <template #item-status="{ status, id }">
                                        <button :class="status == 'Yes' ? 'btn-success' : 'btn-danger'"
                                            @click="statuschange(id)">{{ status }}</button>
                                    </template>
                                    <template #item-Action="{ id }">
                                        <button @click="getpincodebyid(id)"><i
                                                class="fa-solid fa-pen-to-square"></i></button>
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
                            <h5 class="modal-title">Add Pincode</h5>
                            <button type="button" class="btn-close" @click="showproductmodel()"></button>
                        </div>
                        <div class="modal-body">
                            <!-- Your form or inputs here -->
                            <div class="col-md-12 form-group">
                                <label for="prd_id">Pincode</label>
                                <input type="text" class="form-control" v-model="this.pincode.pincode" />
                                <small class="text-danger" v-if="errors.pincode">{{ errors.pincode }}</small>

                            </div>
                            <div class="col-md-12 form-group">
                                <label for="prd_name">Country</label>
                                <input type="text" class="form-control" v-model="this.pincode.country" placeholder="EX : ZW : ZIMBABWE"/>
                                <small class="text-danger" v-if="errors.country">{{ errors.country }}</small>
                            </div>
                            <div class="col-md-12 form-group">
                                <label for="hsn_code">State</label>
                                <input type="text" class="form-control" v-model="this.pincode.state" />
                                <small class="text-danger" v-if="errors.state">{{ errors.state }}</small>
                            </div>
                            <div class="col-md-12 form-group">
                                <label for="hsn_code">City</label>
                                <input type="text" class="form-control" v-model="this.pincode.city" />
                                <small class="text-danger" v-if="errors.city">{{ errors.city }}</small>
                            </div>

                            <div class="col-md-21 form-group">
                                <label for="status">Status</label>
                                <select class="form-select" v-model="this.pincode.status">
                                    <option disabled value="">Select Status</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                                <small class="text-danger" v-if="errors.status">{{ errors.status }}</small>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" @click="showproductmodel()">Close</button>
                            <button v-if="!this.pincode.id" class="btn btn-primary" @click="savepincodedata()">Save</button>
                            <button v-else class="btn btn-primary" @click="updateproductdata()">Update</button>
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
    name: "AllPincode",
    data() {
        return {
            header: [],
            item: [],
            searchValue: '',
            selectedId: [],
            currentTab: 'pincode',
            showaddmodel: false,
            pincode: {
                pincode: '',
                country: '',
                state: '',
                city: '',
                status: '',
                id:''
            },
            errors: {
                pincode: '',
                country: '',
                state: '',
                city: '',
                status: ''
            },

        }
    },
    mounted() {
        this.getpincode();
    },
    methods: {
        //get product data
        async getpincode() {
            try {
                let result = await axios.get('allpincode');
                this.item = result.data.data;
                this.item = this.item.map((item, index) => {
                    return { ...item, sr_no: index + 1 }
                });

                if (this.item.length > 0) {
                    const importantKeys = [
                        "pincode", "country", "state", "city", "status"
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


                        let estimatedWidth = 120;
                        this.header.push({
                            text: key,
                            value: key,
                            width: estimatedWidth
                        })
                    });

                    this.header.push({
                        text: "Action",
                        value: "Action",
                        width: 80
                    });

                }
            } catch (error) {
                console.log("Error is :", error)
            }
        },
        // seelct all
        toggleselectall(event) {
            if (event.target.checked) {
                this.selectedId = this.item.map(item => item.id)
            }else{
                this.selectedId = []
            }
        },
        // status change
        async statuschange(id) {
            // alert(id);
            try {
                let result = await axios.post(`inter-pincode/${id}/toggle-status`);
                if (result.data.status == true) {
                    this.notify(result.data.message)
                    this.getpincode();
                }
            } catch (error) {
                console.log("Error is", error)
            }
        },
        // show model
        showproductmodel() {
            this.showaddmodel = !this.showaddmodel
            this.pincode = {
                pincode: '',
                country: '',
                state: '',
                city: '',
                status: '',
                id: ''
            };
            this.errors = {
                pincode: '',
                country: '',
                state: '',
                city: '',
                status: '',
            };
        },
        // save
        async savepincodedata() {
            try {
                let formdata = JSON.stringify(this.pincode);
                let result = await axios.post('inter-storepincode', formdata, {
                    headers: {
                        "Content-Type": "application/json"
                    }
                });
                if (result.data.status == true) {
                    this.showaddmodel = false
                    this.notify(result.data.message)
                    this.getpincode()
                }
            } catch (error) {
                if (error.response && error.response.data.status === false) {
                    const mainerror = error.response.data.message;

                    // Reset all errors
                    this.errors = {
                        pincode: '',
                        country: '',
                        state: '',
                        city: '',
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
        // get by id
        async getpincodebyid(id) {
            try {
                let result = await axios.get(`getpincodebyid/${id}`);
                if (result.data.status == true) {
                    this.showaddmodel = true
                    let datamain = result.data.data;
                    this.pincode = {
                        pincode: datamain.pincode,
                        country: datamain.country,
                        state: datamain.state,
                        city: datamain.city,
                        status: datamain.status,
                        id: datamain.id
                    };
                }
            } catch (error) {
                console.log("Errro is ", error)
            }
        },
        // update
        async updateproductdata() {
            let id = this.pincode.id;
            try {
               let formdata = JSON.stringify(this.pincode);
               let result = await axios.post(`inter-update-pincode/${id}`,formdata,{
                  headers:{
                    "Content-Type":"application/json"
                  }
               });
               if(result.data.status == true){
                this.showaddmodel = false
                this.notify(result.data.message)
                this.getpincode()
               }
            } catch (error) {
                if (error.response && error.response.data.status === false) {
                    const mainerror = error.response.data.message;

                    // Reset all errors
                    this.errors = {
                        pincode: '',
                        country: '',
                        state: '',
                        city: '',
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

.modal-content {
    border: 1px solid black !important;
}
</style>
