<template>
    <div class="container" v-if="invoice">
        <div class="page-inner">
            <div class="acoountcopy" ref="invoiceContent">
                <div v-for="(item, index) in invoice.dimensions" :key="index" class="invoice-page">

                    <!-- headre part -->
                    <div class="header">
                        <div class="comapny-logo">
                            <img :src="logoImage" alt="" height="140px" width="120px">
                        </div>
                        <div class="company-details">
                            <h5>AKSHAR CARGO AND COURIER SERVICES</h5>
                            <p>SHOP NO.21,22, INDRAPRASTH COMPLEX ,OPP. NAGINAWADI,</p>
                            <p>NEAR KIRAN HOSPITAL, KATARGAM, SURAT ,395005</p>
                            <p><strong>Phone : </strong>7096071988 , 7383699299</p>
                            <p><strong>Email : </strong>info.accs2018@gmail.com</p>
                            <p><strong>Website : </strong>https://accstrack.in/</p>
                        </div>
                        <div class="awb-details">
                            <h5 style="text-align: center;">AWB NUMBER</h5>
                            <p><strong>{{ invoice.order.forwardingno2 }}</strong></p>
                            <!-- <img src="../assets/accs.png" alt="" height="70px" width="100px"> -->
                            <img src="" alt="" id="barcode" height="70px" width="100px">
                        </div>
                        <div class="page-details">
                            <h5>{{ index + 1 }} / {{ invoice.dimensions.length }}</h5>
                        </div>
                    </div>
                    <!-- account name  -->
                    <div class="orderdetails">
                        <div class="name">
                            <p><strong>ACCOUNT NUMBER - NAME</strong></p>
                        </div>
                        <div class="passdata">
                            <div class="services">
                                <p><strong>Service</strong></p>
                            </div>
                            <div class="origin">
                                <p><strong>Origin</strong></p>
                            </div>
                            <div class="destination">
                                <p><strong>Destination</strong></p>
                            </div>
                        </div>

                        <div class="forwardnumber">
                            <div class="actweight1">
                                <p><strong>Forwarding No</strong></p>
                            </div>
                        </div>
                        <div class="boxweight">
                            <div class="actweight2">
                                <p><strong>Box Weight </strong></p>
                            </div>
                        </div>

                    </div>
                    <div class="orderdetails">
                        <div class="name">
                            <p>{{ invoice.order.customer }}</p>
                        </div>
                        <div class="passdata">
                            <div class="services">
                                <p>{{ invoice.order.service }}</p>
                            </div>
                            <div class="origin">
                                <p>{{ invoice.order.origin }}</p>
                            </div>
                            <div class="destination">
                                <p>{{ invoice.order.destination }}</p>
                            </div>
                        </div>

                        <div class="forwardnumber">
                            <div class="actweight1">
                                <p>{{ invoice.order.forwardingno2 }}</p>
                            </div>
                        </div>
                        <div class="boxweight">
                            <div class="actweight2">
                                <p>{{ invoice.order.chargeablweight }}</p>
                            </div>
                        </div>

                    </div>
                    <!-- sender data -->
                    <div class="pickuprecive">
                        <div class="sender">
                            <p><strong>Sendor's Company - </strong>{{ invoice.order.shipper_company }}</p>
                        </div>
                        <div class="reciever">
                            <p><strong>Recipient's Company - </strong> {{ invoice.order.consignee_company }}</p>
                        </div>
                        <div class="dimension">
                            <div class="dimensiondata12">
                                <p><strong>DIMS IN CM</strong><br>{{ item.l_cm }} * {{ item.b_cm }} * {{ item.h_cm }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="pickuprecive">
                        <div class="sender">
                            <p><strong>Sendor's Name - </strong>{{ invoice.order.shipper_personname }}</p>
                        </div>
                        <div class="reciever">
                            <p><strong>Recipient's Name - </strong>{{ invoice.order.consignee_personname }}</p>
                        </div>
                        <div class="dimension">
                            <div class="dimensiondata12">
                                <p><strong>BOX VOL WT</strong><br>{{ item.volumrtric_kg }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="pickuprecive">
                        <div class="sender">
                            <p><strong>Address - </strong>{{ invoice.order.shipper_address1 }},{{
                                invoice.order.shipper_address2 }}, {{ invoice.order.shipper_address3 }}</p>
                        </div>
                        <div class="reciever">
                            <p><strong>Address - </strong>{{ invoice.order.consignee_address1 }},{{
                                invoice.order.consignee_address2 }}, {{ invoice.order.consignee_address3 }}</p>
                        </div>
                        <div class="dimension">
                            <div class="dimensiondata12">
                                <p><strong>ACTUAL WT</strong><br>{{ item.actual_wt }}</p>
                            </div>

                        </div>
                    </div>
                    <div class="pickuprecive">
                        <div class="sender">
                            <p><strong>Address - </strong>{{ invoice.order.shipper_city }},{{
                                invoice.order.shipper_statecountry }}, {{ invoice.order.shipper_entercountry }}</p>
                        </div>
                        <div class="reciever">
                            <p><strong>Address - </strong>{{ invoice.order.consignee_city }},{{
                                invoice.order.consignee_statecounty }}, {{ invoice.order.consignee_country }}</p>
                        </div>
                        <div class="dimension">
                            <div class="dimensiondata12">
                                <p><strong>CHARGE WT.</strong><br>{{ item.chargeable_kg }}</p>
                            </div>
                        </div>
                    </div>
                    <!-- pincode -->
                    <div class="pincodeandphone">
                        <div class="pickuppin">
                            <div class="pin">
                                <p><strong>PIN - </strong>{{ invoice.order.shipper_postzipcode }}</p>
                            </div>
                            <div class="mobile">
                                <p><strong>TEL NO - </strong>{{ invoice.order.shipper_phoneno }}</p>
                            </div>
                        </div>
                        <div class="receiverpin">
                            <div class="pin">
                                <p><strong>PIN - </strong>{{ invoice.order.consignee_postzipcode }}</p>
                            </div>
                            <div class="mobile">
                                <p><strong>TEL NO - </strong>{{ invoice.order.phoneno }}</p>
                            </div>
                        </div>
                        <div class="dimension">
                            <div class="dimensiondata12">
                                <p><strong>Pay Method</strong><br>{{ invoice.order.paymentmethod }}</p>
                            </div>
                        </div>
                    </div>


                    <!-- bookingdata -->
                    <div class="bookingdata">
                        <div class="desc_goods">
                            <p><strong>Description Of Goods</strong></p>
                            <p>{{ invoice.order.content }}
                            </p>
                        </div>
                        <div class="shipvalue">
                            <div class="valueship">
                                <p><strong>PCS : </strong>{{ invoice.order.pcss }}</p>
                                <p class="borderalign">{{ invoice.order.product }}</p>
                            </div>
                            <div class="bookdate">
                                <p><strong>Booking Date</strong></p>
                                <p class="borderalign">{{ invoice.order.bookingdate }}</p>
                            </div>
                            <div class="international">
                                <p><strong>Insurance</strong></p>
                                <input type="checkbox"><label style="margin-left: 5px;">Yes</label>
                                <input type="checkbox" style="margin-left: 15px;"><label
                                    style="margin-left: 5px;">No</label>
                            </div>
                        </div>
                        <div class="dimension">
                            <div class="maincharges">
                                <p><strong>Freight : </strong>{{ invoice.selling && invoice.selling.freight !== '' ?
                                    invoice.selling.freight : 0.00 }}</p>
                            </div>

                        </div>
                    </div>

                    <!-- last part -->
                    <div class="header header1">
                        <div class="comapny-logo1">
                            <p style="margin-top: 70px !important;"><strong>SHIPPER'S SIGNATURE</strong></p>
                            <p><strong>DATE</strong></p>
                            <p><strong>BOOKING DATE</strong><br>{{ invoice.order.bookingdate }}</p>
                        </div>
                        <div class="awb-details1">
                            <h5 style="text-align: center; margin-top: 70px !important;">AWB NUMBER</h5>
                            <p><strong>{{ invoice.order.forwardingno2 }}</strong></p>
                            <!-- <img src="../assets/accs.png" alt="" height="70px" width="100px"> -->
                            <img src="" alt="" id="barcode" height="70px" width="100px">
                        </div>
                        <div class="comapny-logo2">
                            <p style="margin-top: 70px !important;"><strong>Received in good condition</strong></p>
                            <p><strong>NAME</strong></p>
                            <p><strong>SIGN</strong></p>
                        </div>
                        <div class="page-details1">
                            <p><strong>Other:</strong>{{ invoice.selling && invoice.selling.totalothercharges !== '' ?
                                invoice.selling.totalothercharges : '0.00' }}</p>
                            <p class="borderalign"><strong>CGST@9% : </strong>{{ invoice.selling &&
                                invoice.selling.taxableamount !== '' ? (invoice.selling.taxableamount)/2 : '0.00' }}</p>
                            <p class="borderalign"><strong>SGST@9% : </strong>{{ invoice.selling &&
                                invoice.selling.taxableamount !== '' ? (invoice.selling.taxableamount)/2 : '0.00' }}</p>
                            <p class="borderalign"><strong>IGST@18% : </strong>0.00</p>
                            <p class="borderalign"><strong>TOTAL : </strong>{{ invoice.selling &&
                                invoice.selling.grandTotal !== '' ? invoice.selling.grandTotal : '0.00' }}</p>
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
    name: "BoxPdfCopy",
    data() {
        return {
            invoice: null,
            logoImage: '/assets/img/accs.png',
        }
    },
    mounted() {

        const data = invoicedata.get();
        console.log(data);
        if (!data) {
            this.$router.push('/orders');
            return;
        }

        this.invoice = data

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
.invoice-page {
    page-break-after: always;
    break-after: page;
    /* padding: 10px; */
    background-color: white;
}

/* @media print {
    .invoice-page {
        page-break-after: always;
    } */
.acoountcopy {
    width: 750px;
    margin: 0 auto;
    background-color: #fff;
    box-sizing: border-box;
    border: 1px solid #000 !important;
    margin-top: 15px !important;
    min-height: 400px;
    overflow-y: auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: auto;
}

.comapny-logo {
    width: 20%;
    border-right: 1px solid black;
    padding: 5px;
}

.company-details {
    width: 50%;
    border-right: 1px solid black;
    padding: 10px;
    text-align: left !important;
}

.awb-details {
    width: 20%;
    padding: 22px 10px;
    text-align: center !important;
    border-right: 1px solid black;
}

.page-details {
    width: 10%;
    text-align: center !important;
}

.company-details h5 {
    font-size: 16px;
    font-weight: 900;
    margin: 0px;
}

.company-details p {
    margin: 0px;
    font-size: 11px;
    text-align: left !important;
}

.awb-details h5 {
    font-size: 12px;
    font-weight: 900;
    margin: 0px;
}

.orderdetails {
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: auto;
    border-top: 1px solid black !important;
    padding: 0;
    margin: 0;
}

.orderdetails p,
.awb-details p,
.bookingdata p {
    margin: 0px;
    font-size: 10px;
    text-align: center !important;
}

.name {
    width: 20%;
    border-right: 1px solid black;
    padding: 5px;
    text-align: left !important;
}

.passdata {
    width: 50%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: auto;
    padding: 0px;
    margin: 0;
}

.forwardnumber {
    width: 20%;
    align-items: center;
    height: auto;
    padding: 0px;
    margin: 0;
}

.boxweight {
    width: 10%;
    align-items: center;
    height: auto;
    padding: 0px;
    margin: 0;
}

.destination,
.services,
.origin,
.actweight1 {
    border-right: 1px solid black !important;
    padding: 5px;
    text-align: center !important;
}

.services {
    width: 40%
}

.origin {
    width: 30%;
}

.destination {
    width: 30%;
}


.pickuprecive {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: auto;
    padding: 0px;
    margin: 0;
    border-top: 1px solid black !important;
}

.sender {
    width: 43%;
    border-right: 1px solid black;
    padding: 5px;
    text-align: left !important;
}

.reciever {
    width: 47%;
    border-right: 1px solid black;
    padding: 5px;
    text-align: left !important;
}

.dimension {
    width: 10%;
    /* display: flex;
    justify-content: space-between;
    text-align: center; */
    height: auto;
    padding: 5px;
}

.pickuprecive p,
.pickuppin p,
.receiverpin p,
.pincodeandphone p {
    margin: 0px;
    font-size: 10px;
    min-height: 35px;
}


.pincodeandphone {
    width: 100%;
    display: flex;
    justify-content: space-between;
    text-align: center;
    height: auto;
    border-top: 1px solid black;
}

.pickuppin {
    width: 43%;
    display: flex;
    justify-content: space-between;
    height: auto;
    border-right: 1px solid black !important;
    padding: 5px;
}

.receiverpin {
    width: 47%;
    display: flex;
    justify-content: space-between;
    height: auto;
    border-right: 1px solid black !important;
    padding: 5px;
}

.pin {
    width: 50%;
    border-right: 1px solid black !important;
    text-align: left !important;

}

.mobile {
    width: 50%;
    text-align: center;

}

.bookingdata {
    width: 100%;
    display: flex;
    justify-content: space-between;
    text-align: center;
    height: auto;
    border-top: 1px solid black;
}

.bookdate {
    width: 40%;
    border-right: 1px solid black !important;
    text-align: center;
    height: auto;
}


.desc_goods {
    width: 43%;
    border-right: 1px solid black !important;
    padding: 5px;
    text-align: center;
    height: auto;
}

.shipvalue {
    width: 47%;
    display: flex;
    justify-content: space-between;
    text-align: center;
    height: auto;
    border-right: 1px solid black !important;
}

.valueship {
    width: 30%;
    border-right: 1px solid black !important;
    text-align: center;
    height: auto;
}

.international {
    width: 30%;
    text-align: center;
    height: auto;
}

.international label {
    font-size: 11px !important;
}

.borderalign {
    border-top: 1px solid black !important;
    text-align: center !important;
    height: auto;
    padding: 5px;
}

.charges {
    width: 20%;
}

.charges p {
    text-align: left !important;
    padding: 0px 5px !important;

}

.desc_goodsdata {
    width: 39%;
    border-right: 1px solid black !important;
    text-align: center;
    height: auto;
    display: flex;
    justify-content: space-between;
}

.desc_goodsdata1 {
    width: 39%;
    border-right: 1px solid black !important;
    text-align: left !important;
}

.services1 {
    width: 100%;
}

.services1 P {
    text-align: left !important;
}

.services {
    width: 50%;
    border-right: 1px solid black !important;
}

.forwarno {
    width: 50%
}

.shipvalue1 {
    width: 27%;
    display: flex;
    justify-content: space-between;
    text-align: center;
    height: auto;
    border-right: 1px solid black !important;
}

.valueship1 {
    width: 100%;
    text-align: center;
    height: auto;
}

.header1 {
    border-top: 1px solid black !important;
    border-bottom: 1px solid black !important;
}

.comapny-logo1 {
    width: 20%;
    border-right: 1px solid black;
    min-height: 230px !important;
}

.comapny-logo1 p {
    font-size: 10px;
    text-align: left;
    padding: 5px;

}

.awb-details1 {
    width: 35%;
    padding: 22px 10px;
    text-align: center !important;
    border-right: 1px solid black;
    min-height: 230px !important;
}

.awb-details1 p {
    margin: 0px;
    font-size: 10px;
    text-align: center !important;

}

.awb-details1 h5 {
    font-size: 12px;
    font-weight: 900;
    margin: 0px;
}

.comapny-logo2 {
    width: 35%;
    border-right: 1px solid black;
    min-height: 230px !important;
}

.comapny-logo2 p {
    margin: 0px;
    font-size: 10px;
    text-align: left;
    padding: 5px;

}

.page-details1 {
    width: 10%;
}

.page-details1 p {
    padding: 5px;
    margin: 0px;
    font-size: 11px;
}
</style>
