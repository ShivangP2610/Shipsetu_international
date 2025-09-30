<template>
    <div class="container" v-if="invoice">
        <div class="page-inner">
            <div class="certificate-container" ref="invoiceContent">
                <div class="header">Shipper's Certification for Non - Hazardous Cargo</div>

                <table>
                    <tbody>
                        <tr>
                            <td class="bold">DHL/AWB No.</td>
                            <td class="bold">Airport of Dep.</td>
                            <td class="bold">Airport of Dest.</td>
                        </tr>
                        <tr>
                            <td class="bold"></td>
                            <td></td>
                            <td class="bold">
                                {{ invoice.order.destination }}
                            </td>
                        </tr>
                        <tr>
                            <td class="bold">MAWB No.</td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="center bold">This is to certify that the articles/substances of this
                                shipment are properly described by name</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="center bold underline">That they are not listed in the current
                                edition of
                                IATA / Dangerous Goods Regulations (DGR).</td>
                        </tr>
                        <tr>
                            <td colspan="3">Alphabetical list of Dangerous Goods and they correspond to any of the
                                hazard
                                classes appearing in the DGR. If substances considered non-hazardous, then the same
                                cannot
                                be so dangerous for air transport.</td>
                        </tr>
                        <tr>
                            <td colspan="3">Furthermore, the shipper affirms that the goods are in proper condition for
                                transportation as passenger carrying aircraft (DGR, 8.1.2.3) of International Air
                                Transport
                                Association (IATA).</td>
                        </tr>
                        <tr>
                            <td class="bold">Marks and Number of Packages</td>
                            <td class="bold">Proper description of goods (give technical name)</td>
                            <td class="bold">Net Quantity Per Package</td>
                        </tr>
                        <tr>
                            <td class="bold">Shipper & Consignee</td>
                            <td class="bold"></td>
                            <td class="bold">Net Weight</td>
                        </tr>
                        <tr>
                            <td class="bold"></td>
                            <td class="bold"></td>
                            <td class="bold">GROSS WEIGHT</td>
                        </tr>
                        <tr>
                            <td>PACKAGES 1</td>
                            <td><strong>
                                    {{ invoice.order.consignee_personname }} <br>
                                    {{ invoice.order.consignee_address1 }},{{ invoice.order.consignee_address2 }},{{
                                    invoice.order.consignee_address3 }}<br>
                                    {{ invoice.order.consignee_city }},{{ invoice.order.consignee_statecounty }},{{
                                    invoice.order.consignee_country }}<br>
                                    {{ invoice.order.phoneno }}
                                </strong>
                            </td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>

                <table>
                    <tbody>
                        <tr>
                            <td class="bold">Name & Address of Shipper</td>
                            <td class="bold">Full Name</td>
                        </tr>
                        <tr>
                            <td>
                                <strong>
                                    {{ invoice.order.shipper_personname }} <br>
                                    {{ invoice.order.shipper_address1 }},{{ invoice.order.shipper_address2 }},{{
                                    invoice.order.shipper_address3 }} <br>
                                    {{ invoice.order.shipper_city }},{{ invoice.order.shipper_statecountry }},{{
                                    invoice.order.shipper_entercountry }} <br>

                                </strong> <br>

                                <strong>TEL:{{ invoice.order.shipper_phoneno }}</strong>

                            </td>
                            <td>
                                <strong>
                                    {{ invoice.order.shipper_personname }}
                                </strong>
                            </td>
                        </tr>
                        <tr>
                            <td class="country-id">
                                <strong class="country-name">
                                    {{ invoice.order.shipper_entercountry }}
                                </strong>
                                <span class="id-number"><strong>
                                        {{ invoice.order.shipper_kyctype }} - {{ invoice.order.shipper_kycnumber }}
                                    </strong></span>
                            </td>

                            <td class="designation">
                                <strong>DESIGNATION:</strong>
                            </td>
                        </tr>
                        <tr>
                            <td class="phone">M:

                            </td>
                            <td class="signature">
                                <strong>SIGNATURE & COMPANY STAMP</strong>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <table>
                    <tbody>
                        <tr>
                            <td colspan="3"><strong>To be completed in duplicate duly signed & stamped by
                                    shipper</strong>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3"><strong>ONE COPY to be filed with the AWB copy at ORIGIN & ONE COPY to
                                    accompany
                                    DEST: AWB</strong></td>
                        </tr>
                        <tr>
                            <td colspan="3"><strong>Attach Lab Analysis Report, Material Safety Data Sheet for
                                    Bulk-Drugs/
                                    medicines/ Chemicals/ Cosmetics.</strong></td>
                        </tr>
                        <tr>
                            <td colspan="3"><strong>Pls certify that no hidden dangerous goods are stored or filled in
                                    any
                                    components or spare-parts.</strong></td>
                        </tr>
                        <tr>
                            <td colspan="3"><strong>e.g. Plastic components / Transformer Spares / Elect & Electronic
                                    Appliances / for Plastic & Rubber (specify)</strong></td>
                        </tr>
                        <tr>
                            <td colspan="3"><strong>PVC / etc</strong></td>
                        </tr>
                        <tr>
                            <td colspan="3"><strong>Films (non-nitro-cellulose base) / Please note that MSDS is
                                    available at
                                    www.msdssearch.com</strong></td>
                        </tr>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</template>
<script>
import html2pdf from 'html2pdf.js/dist/html2pdf.min';
import invoicedata from '@/utily/invoicedata';
export default {
    name: "NonDg",
    data() {
        return {
            invoice: null
        }
    },
    mounted() {
        const data = invoicedata.get();
        console.log(data)
        if (!data) {
            this.$router.push('/orders');
            return;
        }
        this.invoice = data;
        this.$nextTick(() => {
            setTimeout(() => {
                this.downloadPDF();
            }, 2000); // 2000 ms = 2 seconds
        });
    },
    methods: {
        async downloadPDF() {
            const element = this.$refs.invoiceContent;

            const opt = {
                margin: 0,
                filename: `${this.invoice.order.forwardingno2}_invoice.pdf`,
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
.certificate-container {
    width: 100%;
    max-width: 800px;
    border: 2px solid black;
    padding: 15px;
    background: white;
    margin: 0 auto;
    margin-top: 15px !important;
}

.header {
    text-align: center;
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 10px;
    border-bottom: 2px solid black;
    padding-bottom: 5px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 10px;
}

th,
td {
    border: 1px solid black;
    padding: 6px;
    text-align: left;
    vertical-align: top;
    font-size: 12px;
}

.bold {
    font-weight: bold;
}

.center {
    text-align: center;
}

.underline {
    text-decoration: underline;
}

.no-border {
    border: none !important;
}

.spaced-table td {
    padding: 10px;
}

/* Fix for overlapping borders */
table tr td:first-child {
    padding-left: 5px;
}

.signature {
    text-align: center;
    font-weight: bold;
    margin-top: 20px;
    padding-top: 20px;
}

/* Ensure correct margins in PDF */
@page {
    size: A4;
    margin: 15mm;
}

.country-name {
    margin-right: 15px;
    /* Adjust spacing as needed */
}
</style>
