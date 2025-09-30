<template>
    <div class="container" v-if="invoice">
        <div class="page-inner">
            <div class="invoice-container" ref="invoiceContent">
                <!-- Invoice Name -->
                <div class="invoice-name">
                    <h5>INVOICE</h5>
                </div>
                <!-- part 1 -->
                <div class="invoice-detials">
                    <div class="left">
                        <p><strong>INVOICE NO : </strong>{{ invoice.order.invoice_no }}</p>
                        <p><strong>INVOICE DATE : </strong>{{ invoice.order.invoice_date }}</p>
                        <p><strong>TOTAL PIECES : </strong>{{ invoice.order.pcss }}</p>
                        <p><strong>ACTUAL WEIGHT : </strong>{{ invoice.order.actualweight }}</p>
                        <p><strong>VOLUMETRIC WEIGHT : </strong>{{ invoice.order.volumetericweight }}</p>
                    </div>
                    <div class="right rightalign">
                        <p><strong>OTHER REFERENCE :</strong></p>
                        <p>{{ invoice.order.shipper_kyctype }} : {{ invoice.order.shipper_kycnumber }}</p>
                    </div>
                </div>
                <!-- part 2 -->
                <div class="invoice-detials">
                    <div class="left">
                        <p><strong>SHIPPER : </strong></p>
                    </div>
                    <div class="right rightalign">
                        <p><strong>CONSIGNEE :</strong></p>
                    </div>
                </div>
                <!-- part 3 -->
                <div class="invoice-detials">
                    <div class="left">
                        <p><strong>SHIPPER NAME : </strong>{{ invoice.order.shipper_personname }}</p>
                        <p><strong>COMPANY NAME : </strong>{{ invoice.order.shipper_company }}</p>
                        <p><strong>ADDRESS : </strong>{{ invoice.order.shipper_address }}</p>
                        <p><strong>EMAIL : </strong>{{ invoice.order.shipper_emailaddress }}</p>
                        <p><strong>PHONE NUMBER : </strong>{{ invoice.order.shipper_phoneno }}</p>
                    </div>
                    <div class="right rightalign">
                        <p><strong>CONSIGNEE NAME : </strong>{{ invoice.order.consignee_personname }}</p>
                        <p><strong>COMPANY NAME : </strong>{{ invoice.order.consignee_company }}</p>
                        <p><strong>ADDRESS : </strong>{{ invoice.order.consignee_address }}</p>
                        <p><strong>EMAIL : </strong>{{ invoice.order.consignee_email }}</p>
                        <p><strong>PHONE NUMBER : </strong>{{ invoice.order.phoneno }}</p>
                    </div>
                </div>
                <!-- table for data -->
                <div class="invoice-table">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="righthcolumn">SR NO.</th>
                                <th class="righthcolumn">DESCRIPTION</th>
                                <th class="righthcolumn">UNIT</th>
                                <th class="righthcolumn">UNIT WEIGHT</th>
                                <th class="righthcolumn">QUANTITY</th>
                                <th class="righthcolumn">UNIT RATES</th>
                                <th>AMOUNT (DDU)</th>
                            </tr>
                        </thead>
                        <!-- <tbody>
                            <tr v-for="(item) in invoice.dimension" :key="item.box_no">
                                <td colspan="7">
                                    <p>BOX NO: {{ item.box_no }},
                                       DIMENSIONS (CMS): {{ item.l_cm }} x {{ item.b_cm }} x {{ item.h_cm }},
                                       ACTUAL WEIGHT: {{ item.act_weight }} KG</p>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <p>1</p>
                                </td>
                                <td>
                                    <p>eeeee</p>
                                </td>
                                <td>
                                    <p>pcs</p>
                                </td>
                                <td>
                                    <p>40.50</p>
                                </td>
                                <td>
                                    <p>10</p>
                                </td>
                                <td>
                                    <p>10</p>
                                </td>
                                <td>
                                    <p>1000</p>
                                </td>
                            </tr>

                        </tbody> -->
                        <tbody>
                            <template v-for="(box, bIndex) in invoice.dimension" :key="'box-' + bIndex">

                                <!-- First Row: Box Info -->
                                <tr>
                                    <td colspan="7">
                                        <p><strong>BOX NO:</strong> {{ box.box_no }},
                                            <strong>DIMENSIONS (CMS):</strong> {{ box.l_cm }} x {{ box.b_cm }} x {{
                                                box.h_cm }},
                                            <strong>ACTUAL WEIGHT:</strong> {{ box.act_weight }} KG
                                        </p>
                                    </td>
                                </tr>

                                <!-- Next Rows: All products for this box -->
                                <tr v-for="(product, pIndex) in invoice.products.filter(p => p.box_no === box.box_no)"
                                    :key="'product-' + bIndex + '-' + pIndex">
                                    <td class="righthcolumn">
                                        <p>{{ product.sr_no }}</p>
                                    </td>
                                    <td class="righthcolumn">
                                        <p>{{ product.description }}</p>
                                    </td>
                                    <td class="righthcolumn">
                                        <p>{{ product.unit }}</p>
                                    </td>
                                    <td class="righthcolumn">
                                        <p>{{ product.unit_weight }}</p>
                                    </td>
                                    <td class="righthcolumn">
                                        <p>{{ product.quantity }}</p>
                                    </td>
                                    <td class="righthcolumn">
                                        <p>{{ product.unit_rate }}</p>
                                    </td>
                                    <td>
                                        <p>{{ product.amount }}</p>
                                    </td>
                                </tr>

                            </template>
                        </tbody>

                    </table>
                </div>
                <!-- amount part -->
                <div class="invoice-amount">
                    <div class="left1">
                        <p>AMOUNT CHARGEABLE: </p>
                    </div>
                    <div class="middle1">
                        <p>{{ amountinwords }}</p>
                    </div>
                    <div class="right1">
                        <p><strong>TOTAL : {{ totalamount }} INR</strong></p>
                    </div>
                </div>
                <!-- notes and stmap -->
                <div class="nots-stamp">
                    <div class="notesleft">
                        <p><strong>NOTES</strong></p>
                    </div>
                    <div class="notesright">
                        <p><strong>SIGNATURE / STAMP</strong></p>
                    </div>
                </div>
                <div class="nots-stamp">
                    <div class="notesleft">
                        <p>UNSOLICITED GIFT SENT TO MY FRIENDS & FAMILY MEMBERS FOR THEIR
                            PERSONAL USE ONLY</p>
                    </div>
                    <div class="notesright">

                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import invoicedata from '@/utily/invoicedata';
import { toWords } from 'number-to-words';
import html2pdf from 'html2pdf.js/dist/html2pdf.min';
export default {
    name: 'OrderInvoice',
    data() {
        return {
            invoice: null,
            totalamount: '0.00'
        }
    },
    async mounted() {
        const data = await invoicedata.get();
        if (!data) {
            this.$router.push('/orders');
            return;
        }
        this.invoice = data;

        this.totalamount = this.invoice.products.reduce((sum, product) => {
            return sum + parseFloat(product.amount || 0);
        }, 0);

        // auto download
        this.$nextTick(() => {
            setTimeout(() => {
                this.downloadPDF();
            }, 2000); // 2000 ms = 2 seconds
        });
    },
    computed: {
        amountinwords() {
            let amount = parseFloat(this.totalamount);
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
    },
    methods: {
        async downloadPDF() {
            const element = this.$refs.invoiceContent;

            const opt = {
                margin: 0,
                filename: `${this.invoice.order.invoice_no}_invoice.pdf`,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            // html2pdf().from(element).set(opt).save();
            html2pdf().from(element).set(opt).save().then(() => {
                // Redirect after download
                this.$router.push('/orders');
            });
        },
    }
}
</script>
<style scoped>
.invoice-container {
    max-width: 722px;
    margin: 0 auto;
    background-color: #fff;
    box-sizing: border-box;
    border: 1px solid #000 !important;
    margin-top: 15px !important;
}

.invoice-name {
    background-color: lightgrey !important;
}

.invoice-name h5 {
    font-size: 16px;
    font-weight: 900;
    text-align: center;
    margin: 0px;
}

.invoice-detials {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid black;
    height: auto;
}

.left {
    width: 50%;
    border-right: 1px solid black;
    text-align: left;
    padding: 5px;
}

.right {
    width: 50%;
    text-align: left !important;
    padding: 5px;
}

.rightalign {
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.invoice-detials p,
.invoice-amount p,
.nots-stamp p {
    margin: 0px;
    font-size: 11px;
}

.invoice-detials p strong,
.invoice-amount p strong,
.nots-stamp p strong {
    font-weight: 700 !important;

}

.table {
    margin: 0px !important;
}

.table tbody tr td p {
    margin: 0px !important;
    font-size: 11px;
}

.table thead th {
    font-size: 11px !important;
    text-transform: uppercase;
    letter-spacing: 1px;
    padding: 5px !important;
    border-bottom-width: 1px;
    font-weight: 600;
    border-top: 1px solid black !important;
    /* border-right: 1px solid black !important; */
    border-color: #000 !important;
    background-color: lightgray !important;
}

.table tbody td {
    padding: 5px !important;
    /* border-right: 1px solid black !important; */
    text-align: center;
    border-color: #000 !important;

}

.righthcolumn {
    border-right: 1px solid black !important;
}

.invoice-amount {
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: auto;
}

.left1 {
    width: 25%;
    border-right: 1px solid black;
    text-align: left;
    padding: 5px;
}

.middle1 {
    width: 50%;
    border-right: 1px solid black;
    text-align: center;
    padding: 5px;
}

.right1 {
    width: 25%;
    text-align: right !important;
    padding: 5px;
}

.nots-stamp {
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: auto;
    border-top: 1px solid black !important;
}

.notesleft {
    width: 75%;
    border-right: 1px solid black;
    text-align: center;
    padding: 5px;
}

.notesright {
    width: 25%;
    text-align: center !important;
    padding: 5px;
}
</style>
