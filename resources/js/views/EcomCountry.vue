<template>
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <div class="page-header-inner">
                    <h3 class="fw-bold mb-3">Ecome Country</h3>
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
                            <a href="#">All Country</a>
                        </li>
                        <li class="separator">
                            <i class="icon-arrow-right"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">Country</a>
                        </li>
                    </ul>
                </div>

                <div>
                    <a href="#" class="btn btn-primary btn-round" @click="showservicemodel()">Add Ecome Country</a>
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
                                    <template #item-checkbox="{ ecom_country_id }">
                                        <input type="checkbox" :value="ecom_country_id" v-model="selectedIds" />
                                    </template>
                                    <!-- <template #item-status="{ status, ecom_country_id }">
                                        <button :class="status == 'Active' ? 'btn-success' : 'btn-danger'"
                                            @click="statuschange(ecom_country_id)">
                                            {{ status }}
                                        </button>
                                    </template> -->
                                    <template #item-ecom_status="{ ecom_status, ecom_country_id }">
                                      <button
                                        :class="ecom_status == 1 ? 'btn btn-success btn-sm' : 'btn btn-danger btn-sm'"
                                        @click="statuschange(ecom_country_id)"
                                      >
                                        {{ ecom_status == 1 ? 'Active' : 'Inactive' }}
                                      </button>
                                    </template>



                                    <template #item-Action="{ ecom_country_id }">
                                        <button @click="getservicedataid(ecom_country_id)"><i
                                                class="fa-solid fa-pen-to-square"></i></button>
                                    </template>
                                    <template #item-Rate="{ecom_country_id}">
                                        <button @click="getecomserviceratedata(ecom_country_id)"><i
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
                            <h5 class="modal-title">Add Country</h5>
                            <button type="button" class="btn-close" @click="showservicemodel()"></button>
                        </div>
                        <div class="modal-body">
                            <!-- Your form or inputs here -->



                         <div class="col-md-12 form-group">
                            <label for="ecom_service_name">Ecom Country Name</label>
                            <input type="text" class="form-control" v-model="service.ecom_country_name" />
                            <small class="text-danger" v-if="errors.ecom_country_name">{{ errors.ecom_country_name }}</small>
                        </div>

                           <div class="col-md-12 form-group">
                            <label for="status">Status</label>
                            <select class="form-select" v-model="service.ecom_status">
                                <option disabled value="">Select Status</option>
                               <option value="1">Active</option>
                              <option value="0">Inactive</option>
                            </select>
                            <small class="text-danger" v-if="errors.ecom_status">{{ errors.ecom_status }}</small>
                        </div>

                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" @click="showservicemodel()">Close</button>
                            <button v-if="!service.ecom_country_id" class="btn btn-primary"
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
    name: "EcomCountry",
    data() {
        return {
            header: [],
            item: [],
            searchValue: '',
            currentTab: 'Ecom_country',
            selectedIds: [],
            showaddmodel: false,
            country: [],
            service: {
                    ecom_country_id: null,
                    ecom_country_name: '',
                    ecom_status: ''
            },
            errors: {
                    ecom_country_name: '',
                    ecom_status: ''
                }
        }
    },
    mounted() {
        this.getservicesdata();

    },
    methods: {

        async getservicesdata() {
            try {
                let result = await axios.get("inter-getecomcountry")
                // console.log(result);
                this.item = result.data.data;
                this.item = this.item.map((item, index) => {
                    return { ...item, id: index + 1, ett: item.ecom_ett + '  (BUSINESS DAYS)' };
                })

                if (this.item.length > 0) {
                    const importantKeys = [
                        "ecom_country_name", "ecom_status"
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
                        const estimatedWidth = 130;

                        this.header.push({
                            text: key,
                            value: key,
                            width: estimatedWidth
                        });


                    })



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
        async statuschange(ecom_country_id) {
            try {
              // alert(ecom_country_id);
                let result = await axios.post(`inter-country/${ecom_country_id}/toggle-status`);
                if (result.data.status == true) {
                  // alert('gggdfgh');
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
            this.service.ecom_country_id = ''
            this.service.ecom_country_name = ''
            this.service.ecom_status = ''

            // Reset all errors
            this.errors = {
                ecom_country_name: '',
                ecom_status: ''
            };
        },
        //save


        async saveservicedata() {
          try {
                let result = await axios.post("inter-ecomcountry-store", this.service)
                if (result.data.status === true) {
                    this.showaddmodel = false
                    this.notify(result.data.message)
                    this.getservicesdata()
                }
          } catch (error) {
                if (error.response && error.response.data.status === false){
                        const mainerror = error.response.data.message;

                        // Reset all errors
                        this.errors = {
                            ecom_country_name: '',
                            ecom_status: '',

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
        async getservicedataid(ecom_country_id) {
            try {
              //  alert(ecom_country_id);
                let result = await axios.get(`inter-ecomcountry-edit/${ecom_country_id}`);
                if (result.data.status == true) {
                  // console.log(result);
                  // alert(ecom_country_id)
                    this.showaddmodel = true
                    let datamain = result.data.data;
                    this.service.ecom_country_name = datamain.ecom_country_name;
                    this.service.ecom_status = datamain.ecom_status;
                    this.service.ecom_country_id = datamain.ecom_country_id;
                }

            } catch (error) {
                console.log("Errro is :", error)
            }
        },
        //update
        async updateservicedata() {
            let id = this.service.ecom_country_id;
            try {
                let formdata = JSON.stringify(this.service);
                let result = await axios.post(`inter-ecomcountry-update/${id}`, formdata, {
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
                        ecom_country_name: '',
                        ecom_status: '',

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
                fields: columns,
                data: rows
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
                .filter(h => h.value !== 'checkbox')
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


        // getecomserviceratedata(ecom_service_id) {
        // // this.$router.push({
        // //     name: 'EcomServiceRate',
        // //     params: { service_id: ecom_service_id }
        // // });
        // this.$router.push({ name: 'ServiceRateEcom', params: { ecom_service_id } });
        // }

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
