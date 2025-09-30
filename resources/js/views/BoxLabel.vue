<template>
    <div class="container" v-if="invoice">
        <div class="page-inner">
            <div class="labelbox" ref="invoiceContent">
                <div v-for="(item, index) in invoice.dimensions" :key="index">
                    <div class="boxlabel">
                        <div class="shipper">
                            <div class="name">
                                <p><strong>Shipper</strong></p>
                            </div>
                            <div class="index">
                                <p><strong>{{ index + 1 }} / {{ invoice.dimensions.length }}</strong></p>
                            </div>
                        </div>
                        <div class="shipper_details">
                            <div class="key">
                                <p><strong>Name : </strong></p>
                                <p><strong>Address : </strong></p>
                                <p><strong>Pincode : </strong></p>
                                <p><strong>City : </strong></p>
                                <p><strong>State : </strong></p>
                                <p><strong>Country : </strong></p>
                                <p><strong>Phone No : </strong></p>
                            </div>
                            <div class="value">
                                <p><strong>{{ invoice.order.shipper_personname }}</strong></p>
                                <p><strong>{{ invoice.order.shipper_address1 }},{{ invoice.order.shipper_address2 }},{{
                                        invoice.order.shipper_address3 }}</strong></p>
                                <p><strong>{{ invoice.order.shipper_postzipcode }}</strong></p>
                                <p><strong>{{ invoice.order.shipper_city }}</strong></p>
                                <p><strong>{{ invoice.order.shipper_statecountry }}</strong></p>
                                <p><strong>{{ invoice.order.shipper_entercountry }}</strong></p>
                                <p><strong>{{ invoice.order.shipper_phoneno }}</strong></p>

                            </div>
                            <div class="extra">
                                <p><strong>{{ invoice.order.forwardingno2 }}</strong></p>
                                <!-- <img src="../assets/accs.png" alt="" height="50" width="100"> -->
                                <img src="" alt="" id="barcode" height="50" width="100">

                            </div>
                        </div>
                    </div>
                    <div class="boxlabel">
                        <div class="shipper">
                            <div class="name">
                                <p><strong>Consignee</strong></p>
                            </div>
                            <div class="index">
                                <p><strong>{{ index + 1 }} / {{ invoice.dimensions.length }}</strong></p>
                            </div>
                        </div>
                        <div class="shipper_details">
                            <div class="key">
                                <p><strong>Name : </strong></p>
                                <p><strong>Address : </strong></p>
                                <p><strong>Pincode : </strong></p>
                                <p><strong>City : </strong></p>
                                <p><strong>State : </strong></p>
                                <p><strong>Country : </strong></p>
                                <p><strong>Phone No : </strong></p>
                            </div>
                            <div class="value">
                                <p><strong>{{ invoice.order.consignee_personname }}</strong></p>
                                <p><strong>Dambher navsari</strong></p>
                                <p><strong>{{ invoice.order.consignee_postzipcode }}</strong></p>
                                <p><strong>{{ invoice.order.consignee_city }}</strong></p>
                                <p><strong>{{ invoice.order.consignee_statecounty }}</strong></p>
                                <p><strong>{{ invoice.order.consignee_country }}</strong></p>
                                <p><strong>{{ invoice.order.phoneno }}</strong></p>

                            </div>
                            <div class="extra">
                                <p><strong>{{ invoice.order.forwardingno2 }}</strong></p>
                                <!-- <img src="../assets/accs.png" alt="" height="50" width="100"> -->
                                <img src="" alt="" id="barcode" height="50" width="100">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</template>
<script>
import html2pdf from 'html2pdf.js/dist/html2pdf.min';
import JsBarcode from 'jsbarcode'
import invoicedata from '@/utily/invoicedata';
export default {
    name: "BoxLabel",
    data() {
        return {
            invoice: null,
            awbNumber: 445566
        }
    },
    async mounted() {
        const data = await invoicedata.get();
        if (!data) {
            this.$router.push('/orders');
            return;
        }
        this.invoice = data;

        setTimeout(() => {
            this.barcode();
        }, 200);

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
        barcode() {
            JsBarcode("#barcode", this.invoice.order.forwardingno2, {
                format: "CODE128",
                lineColor: "#000",
                width: 2,
                height: 70,
                displayValue: false
            });
        }
    }
}
</script>
<style scoped>
.boxlabel {
    max-width: 722px;
    margin: 0 auto;
    background-color: #fff;
    box-sizing: border-box;
    border: 1px solid #000 !important;
    margin-top: 15px !important;
}

.shipper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: auto;
    padding: 10px;
}

.shipper p {
    margin: 0;
    font-size: 15px;
    font-weight: 900;
}

.shipper_details {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: auto;
    padding: 10px;

}

.key {
    width: 25%;
}

.value {
    width: 50%;
}

.extra {
    width: 25%;
    display: flex;
    flex-direction: column;
    align-items: center;
    height: auto;
    padding: 10px;

}

.extra p {
    text-align: center !important;
}

.shipper_details p {
    text-align: left;
    margin: 0;
    font-size: 12px;
}
</style>
