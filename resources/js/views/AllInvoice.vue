<template>
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <div class="page-header-inner">
                    <h3 class="fw-bold mb-3">Invoice</h3>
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
                            <a href="#">All Invoice</a>
                        </li>
                        <!-- <li class="separator">
                            <i class="icon-arrow-right"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">Invoice</a>
                        </li> -->
                    </ul>
                </div>
                <div>
                    <router-link to="/addinvoice" class="btn btn-primary btn-round">
                        Add Invoice
                    </router-link>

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
                                <EasyDataTable :headers="header" :items="item" :buttons-pagination="true" border-cell
                                    :search-value="searchValue" :rows-per-page="10" table-class-name="customize-table"
                                    theme-color="#1d90ff">
                                    <template #header="header">
                                        {{ header.text.toUpperCase() }}
                                    </template>
                                    <template #header-checkbox>
                                        <input type="checkbox" @change="selectalldata"
                                            :checked="selectedIds.length === item.length">
                                    </template>
                                    <template #item-checkbox="{ invoice_id }">
                                        <input type="checkbox" :value="invoice_id" v-model="this.selectedIds">
                                    </template>
                                    <template #item-download="{ invoice_id }">
                                        <button class="btn btn-primary stylebutton"
                                            @click="invoicedownload(invoice_id)">Download</button>
                                    </template>

                                </EasyDataTable>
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

import invoicedata from '@/utily/invoicedata'

export default {
    name: "AllInvoice",
    data() {
        return {
            header: [],
            item: [],
            searchValue: '',
            selectedIds: [],
            currentTab: 'Invoice'
        }
    },
    mounted() {
        this.getinvoicedata()
    },
    methods: {
        // get invoice data
        async getinvoicedata() {
            try {
                let result = await axios.get("inter-getinvoice");
                this.item = result.data.data;
                this.item = this.item.map((item, index) => {
                    return { ...item, sr_no: index + 1 }
                });

                if (this.item.length > 0) {

                    const importantKeys = [
                        "invoice_no", "customer", "customer_gst", "invoice_date", "from_date", "till_date", "grand_total"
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

                        const estimatedWidth = maxLength * 10 + 10;

                        this.header.push({
                            text: key,
                            value: key,
                            width: estimatedWidth
                        });
                    });

                    this.header.push({
                        text: "download",
                        value: "download",
                        width: 130
                    });

                }
            } catch (error) {
                console.log("Error is:", error)
            }
        },
        // select all
        selectalldata(event) {
            if (event.target.checked) {
                this.selectedIds = this.item.map(items => items.invoice_id)
            }
            else {
                this.selectedIds = [];
            }
        },
        // invoicedownlaod
        async invoicedownload(invoice_id) {
            try {
                let result = await axios.get(`inter-getinvoice/${invoice_id}`);
                let datamain = result.data.data;

                invoicedata.set(datamain);
                this.$router.push({ name: 'InvoiceDownload'});

            } catch (error) {
                console.log("Error is ", error)
            }
        },
        // pdf
        exportToPDF() {

            const data = this.item;
            const headers = this.header;

            const doc = new jsPDF()

            const columns = headers
                .filter(h => h.value !== 'checkbox' && h.text.toLowerCase() !== 'download')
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
                .filter(h => h.value !== 'checkbox' && h.text.toLowerCase() !== 'download')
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
                .filter(h => h.value !== 'checkbox' && h.text.toLowerCase() !== 'download')  // Exclude the "Select" column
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

.stylebutton {
    padding: 5px 15px;
    margin: 5px 0px;
}
</style>
