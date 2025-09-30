<template>
    <div class="container" v-if="invoice">
        <div class="page-inner">

            <div class="invoice-box" ref="invoiceContent">
                <div class="top-header">
                    <div class="logo-container">
                        <img :src="logoImage" alt="Logo" class="logo-img">
                    </div>
                    <div class="header-content">
                        <h6 class="title">TAX INVOICE</h6>
                        <h6 class="company-name">AKSHAR CARGO AND COURIER SERVICE</h6>
                        <p>
                            PLOT NO 32/B, SHOP NO 12, Indraprashth Apartment,<br>
                            OPP. NAGINWADI SUMUL DAIRY ROAD, KATARGAM, SURAT 395004 GUJARAT INDIA <br>
                            Website: www.accstrack.in<br>
                            Email:info.accs2018@gmail.com
                        </p>
                    </div>
                </div>
                <!--header layout done-->

                <!--only this sectin has issue -->
                <div class="info-section">
                    <div class="left-info">
                        <p><strong>To,</strong></p>
                        <p>
                            {{ invoice.customer }}
                        </p>
                        <p>
                            {{ this.customeraddress }}
                        </p>
                        <p><strong>Phone:</strong> {{ this.customercontect }}</p>
                        <p><strong>GST No:</strong>
                            {{ invoice.gst_number }}
                        </p>
                        <p><strong>Tax is Payable on Reverse Charge:</strong> NO</p>
                    </div>

                    <div class="right-info">
                        <p class="invoicenomain"><strong>Invoice No:</strong>
                            {{ invoice.invoice_no }}
                        </p>
                        <p><strong>Invoice Date:</strong>
                            {{ new Date(invoice.invoice_date).toLocaleDateString('en-GB') }}
                        </p>
                        <p><strong>Period From:</strong>
                            {{ new Date(invoice.from_date).toLocaleDateString('en-GB') }}
                        </p>
                        <p><strong>Period To:</strong>
                            {{ new Date(invoice.till_date).toLocaleDateString('en-GB') }}
                        </p>
                        <p><strong>Due Date:</strong>
                            {{ new Date(invoice.due_date).toLocaleDateString('en-GB') }}
                        </p>
                    </div>
                </div>

                <div class="multidataclass">
                    <table class="multipledata">
                        <thead>
                            <tr>
                                <th>SR. NO.</th>
                                <th>BOOKING DATE</th>
                                <th>AWB NO.</th>
                                <th>CONSIGNEE NAME</th>
                                <th>DESTINATION NAME</th>
                                <th>SERVICE</th>
                                <th>PRODUCT</th>
                                <th>PCS</th>
                                <th>WEIGHT</th>
                                <th>NET CHARGE</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="10" class="titleawbs">International AWB's</td>
                            </tr>
                            <tr v-for="(data, index) in invoice.invoicedetails" :key="data.id">

                                <td>
                                    {{ index + 1 }}
                                </td>

                                <td>
                                    {{ new Date(data.booking_date).toLocaleDateString('en-GB') }}
                                </td>
                                <td>
                                    {{ data.awb_number }}
                                </td>
                                <td>
                                    {{ invoice.customer }}
                                </td>
                                <td>
                                    {{ data.destination }}
                                </td>
                                <td>
                                    {{ serviceNames[data.awb_number] || 'Loading...' }}
                                </td>

                                <td>
                                    {{ data.awb_product }}
                                </td>
                                <td>
                                    {{ data.pcs }}
                                </td>
                                <td>
                                    {{ data.chargeable_weight }}
                                </td>
                                <td>
                                    {{ Number(data.freight_amount).toFixed(2) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="summary-section">
                    <table class="totals">
                        <tbody>
                            <tr>
                                <td colspan="8" class="no-border"></td>
                                <td><strong>Total Other Charges:</strong></td>
                                <td>0.00</td>
                            </tr>
                            <tr>
                                <td colspan="8" class="no-border"></td>
                                <td><strong>Sub Total:</strong></td>
                                <td><strong>{{ totalFreightAmount }}</strong></td>
                            </tr>
                            <tr>
                                <td colspan="8" class="no-border"></td>
                                <td><strong>Non Taxable Amount:</strong></td>
                                <td>0.00</td>
                            </tr>
                            <tr>
                                <td colspan="8" class="no-border"></td>
                                <td><strong>Taxable Amount:</strong></td>
                                <td><strong>{{ totalFreightAmount }}</strong></td>
                            </tr>
                            <tr>
                                <td colspan="8" class="no-border"></td>
                                <td><strong>IGST:</strong></td>
                                <td>{{ igstamount }}</td>
                            </tr>
                            <tr>
                                <td colspan="8" class="no-border"></td>
                                <td><strong>SGST:</strong></td>
                                <td>{{ cgstamount }}</td>
                            </tr>
                            <tr>
                                <td colspan="8" class="no-border"></td>
                                <td><strong>CGST:</strong></td>
                                <td>{{ sgstamount }}</td>
                            </tr>
                            <tr>
                                <td colspan="8" class="no-border"></td>
                                <td><strong>Grand Total:</strong></td>
                                <td><strong>{{ grandtotal }}</strong></td>
                            </tr>
                        </tbody>
                    </table>
                    <p class="amount-in-words">
                        <strong>Amount in words : {{ amountinwords }}</strong>

                    </p>

                    <table class="tax-table">
                        <thead>
                            <tr>
                                <th rowspan="2">SAC</th>
                                <th rowspan="2">Taxable Value</th>
                                <th colspan="2">IGST</th>
                                <th colspan="2">CGST</th>
                                <th colspan="2">SGST</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td></td>
                                <td></td>
                                <td>Rate</td>
                                <td>Amount</td>
                                <td>Rate</td>
                                <td>Amount</td>
                                <td>Rate</td>
                                <td>Amount</td>
                            </tr>
                            <tr>
                                <td>996812</td>
                                <td>
                                    {{ totalFreightAmount }}
                                </td>
                                <td>
                                    {{ igstrate }}
                                </td>
                                <td>
                                    {{ igstamount }}
                                </td>
                                <td>
                                    {{ cgstrate }}
                                </td>
                                <td>
                                    {{ cgstamount }}
                                </td>
                                <td>
                                    {{ sgstrate }}
                                </td>
                                <td>
                                    {{ sgstamount }}
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="bank-details">

                        <p><strong>Bank Details</strong><br>
                            Bank Name: ICICI BANK<br>
                            Bank Branch : PAL Branch shop No -14 Ground and 1st Floor <br>RIO Empire , Opposite - Pal
                            RTO Adajan
                            Surat-395009<br>
                            A/C No : 454005500215<br>
                            IFSC Code : ICIC0004540<br>
                            <!--SWIFT ID : HDFCINBBXXX<br>-->
                        </p>

                        <p><strong>Term and Condition :</strong><br>

                            1. Cheque/DD should be made out to Akshar Cargo And Courier Service A/C payee.<br>
                            2. Disputes relating to this invoice must be submitted in writing within 7 days from receipt
                            of
                            same.<br>
                            3. The company reserves the right to charge interest @ 24% per annum for non-payment before
                            the due
                            date.<br>
                            4. PAN NO: GST NO: 24AALHD4314D1ZT <br>
                            5. ANY CHEQUE DISHONOUR WILL ATTRACT MINIMUM Rs. 500 PENALTY <br>
                            6. Other Terms & Conditions applicable as per agreement.. <br>
                            7. All Disputes are Subject to SURAT Jurisdiction. <br>
                            8. Terms and condition are subject to change without notice at the discretion of the
                            company.<br>
                        </p>
                    </div>
                    <!-- <div class="footer12">
                        <p>Page 1/1</p>
                    </div> -->
                </div>


            </div>
        </div>
    </div>

</template>
<script>
import invoicedata from '@/utily/invoicedata';
import { toWords } from 'number-to-words';
import html2pdf from 'html2pdf.js/dist/html2pdf.min';
import axios from 'axios';

export default {
    name: "InvoiceDownload",
    data() {
        return {
            invoice: null,
            serviceNames: {},
            customeraddress: '',
            customercontect: '',
            logoImage: '/assets/img/accs.png',

        }
    },
    computed: {
        totalFreightAmount() {
            return this.invoice.invoicedetails.reduce((total, item) => {
                return total + (parseFloat(item.freight_amount) || 0)
            }, 0).toFixed(2);
        },
        igstamount() {
            if (this.invoice && this.invoice.gst_number) {
                let gst_number = this.invoice.gst_number;
                let stateCode = gst_number.substring(0, 2);

                if (stateCode != 24) {
                    let totalmaount = this.totalFreightAmount;
                    let igst = totalmaount * 18 / 100;
                    return igst.toFixed(2);
                }
            }
            return '0.00';
        },
        cgstamount() {
            if (this.invoice && this.invoice.gst_number) {
                let gst_number = this.invoice.gst_number;
                let stateCode = gst_number.substring(0, 2);

                if (stateCode == 24) {
                    let totalamount = this.totalFreightAmount;
                    let cgst = totalamount * 9 / 100;
                    return cgst.toFixed(2);
                }
            }
            return '0.00';
        },
        sgstamount() {
            if (this.invoice && this.invoice.gst_number) {
                let gst_number = this.invoice.gst_number;
                let stateCode = gst_number.substring(0, 2);

                if (stateCode == 24) {
                    let totalamount = this.totalFreightAmount;
                    let sgst = totalamount * 9 / 100;
                    return sgst.toFixed(2);
                }
            }
            return '0.00';
        },
        grandtotal() {
            let totalamount = parseFloat(this.totalFreightAmount) || 0;
            let igst = parseFloat(this.igstamount) || 0;
            let cgst = parseFloat(this.cgstamount) || 0;
            let sgst = parseFloat(this.sgstamount) || 0;

            let grand_total = totalamount + igst + cgst + sgst;
            return grand_total.toFixed(2);
        },
        amountinwords() {
            let amount = parseFloat(this.grandtotal);
            let rupees = Math.floor(amount);
            let paise = Math.round((amount - rupees) * 100);

            let rupeesWords = toWords(rupees).toUpperCase();
            let paiseWords = paise > 0 ? toWords(paise).toUpperCase() : '';

            if (paiseWords) {
                return `${rupeesWords} RUPEES AND ${paiseWords} PAISE ONLY`;
            } else {
                return `${rupeesWords} RUPEES ONLY`;
            }
        },
        igstrate() {
            if (this.invoice && this.invoice.gst_number) {
                let gst_number = this.invoice.gst_number;
                let gst_code = gst_number.substring(0, 2);
                if (gst_code != 24) {
                    return '18'
                }
            }
            return '0'
        },
        cgstrate() {
            if (this.invoice && this.invoice.gst_number) {
                let gst_number = this.invoice.gst_number;
                let gst_code = gst_number.substring(0, 2);
                if (gst_code == 24) {
                    return '9'
                }
            }
            return '0'
        },
        sgstrate() {
            if (this.invoice && this.invoice.gst_number) {
                let gst_number = this.invoice.gst_number;
                let gst_code = gst_number.substring(0, 2);
                if (gst_code == 24) {
                    return '9'
                }
            }
            return '0'
        },

    },
    async mounted() {
        const data = await invoicedata.get();
        if (!data) {
            this.$router.push('/allinvoice');
            return;
        }
        this.invoice = data;

        await this.preloadServiceNames();

        await this.getcustomer()

        this.$nextTick(() => {
            setTimeout(() => {
                this.downloadPDF();
            }, 2000); // 2000 ms = 2 seconds
        });
    },
    methods: {
        async fetchServiceName(awbNumber) {
            try {
                let result = await axios.get(`inter-getservicename/${awbNumber}`);
                return result.data.data.service || "Unknown";
            } catch (error) {
                console.log("Error is", error);
                return "Unknown";
            }
        },

        async preloadServiceNames() {
            const map = {};
            const awbs = this.invoice.invoicedetails.map(i => i.awb_number);
            for (const awb of awbs) {
                map[awb] = await this.fetchServiceName(awb);
            }
            this.serviceNames = map;
        },

        async downloadPDF() {
            const element = this.$refs.invoiceContent;

            const opt = {
                margin: 0,
                filename: `${this.invoice.invoice_no}_invoice.pdf`,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            html2pdf().from(element).set(opt).save().then( () => {
                this.$router.push('/allinvoice');
            });
        },
        async getcustomer() {
            try {
                if (this.invoice && this.invoice.customer) {
                    let name = this.invoice.customer;
                    let result = await axios.get(`inter-getcustomer/${name}`);
                    this.customeraddress = result.data.data.address;
                    this.customercontect = result.data.data.contact_no;
                }
            } catch (error) {
                console.log("Error Is :", error);
            }
        }

    }

}
</script>
<style scoped>
.invoice-box {
    max-width: 720px;
    margin: auto;
    border: 1px solid #000;
    padding: 20px;
    margin-bottom: 10px;
    margin-top: 10px;

}

.top-header {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    border-bottom: 1px solid #000;
    padding-bottom: 10px;
}

.logo-container {
    width: 60px;
}

.logo-img {
    width: 100px;
    height: 100px;
}

.header-content {
    flex: 1;
    text-align: center;
}

.title {
    font-size: 14px;
    font-weight: bold;
    margin: 0;
}

.company-name {
    font-size: 12px;
    font-weight: bold;
    margin: 5px 0;
}

.header-content p {
    margin: 2px 0;
    font-size: 10px;
}

/* ✅ This is the important fix */
.info-section {
    display: table;
    width: 100%;
    font-size: 11px;
}

.left-info,
.right-info {
    display: table-cell;
    vertical-align: top;
    padding: 5px;
}

.left-info {
    width: 60%;
    text-align: left;
    line-height: 1.5;
}

.info-section p {
    padding: 0px;
    margin: 0px;
    font-size: 10px;
}

.right-info {
    width: 40%;
    text-align: right;
    line-height: 1.5;
}


table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table th,
table td {
    border: 1px solid #000;
    padding: 1px;
    text-align: center;
    font-size: 9px;
}

table th {
    background-color: #000;
    color: #fff;
    font-size: 9px;
}

.totals td {
    text-align: right;
    padding: 1px;
    font-size: 9px;
}

.amount-in-words {
    font-weight: bold;
    margin-top: 5px;
    text-align: left;
    font-size: 12px;
}

.bank-details {
    margin-top: 10px;
    font-size: 11px;
    line-height: 1.6;
    text-align: left;
}

.bank-details p {
    font-size: 10px;
}

.footer {
    text-align: right;
    font-size: 10px;
    margin-top: 10px;
}

.footer12 {
    text-align: right;
    margin-bottom: -15px;
}

.invoicenomain {
    font-size: 15px;
    font-weight: 900;
    text-transform: capitalize;
}

.multidataclass {
    min-height: 230px;
    max-height: none;
    height: auto;
    margin-top: -20px;
}

.tax-table {
    margin-top: -10px;
}
.titleawbs{
    background-color: #000;
    color: white;
    text-align: left;
    font-size: 12px;
    font-weight: 700;
}
.multipledata th{
 background-color: white;
 color: black;
 font-size: 9px;
}

</style>
