<template>

    <div class="container" v-if="invoice">
        <div class="page-inner">
            <div class="acoountcopy" ref="invoiceContent">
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
                </div>
                <!-- account name  -->
                <div class="orderdetails">
                    <div class="name">
                        <p><strong>ACCOUNT NUMBER - NAME</strong></p>
                    </div>
                    <div class="passdata">
                        <div class="origin">
                            <p><strong>ORIGIN</strong></p>
                        </div>
                        <div class="destination">
                            <p><strong>DESTINATION</strong></p>
                        </div>
                        <div class="chargable">
                            <p><strong>CHARGABLE WT</strong></p>
                        </div>

                    </div>

                    <div class="weightdata">
                        <div class="actweight">
                            <p><strong>Act. Wt - </strong>{{ invoice.order.actualweight }}</p>
                        </div>
                        <div class="pcs">
                            <p><strong>PCS - </strong>{{ invoice.order.pcss }}</p>
                        </div>
                    </div>

                </div>
                <div class="orderdetails">
                    <div class="name">
                        <p>{{ invoice.customer.code }} - {{ invoice.customer.name }}</p>
                    </div>
                    <div class="passdata">
                        <div class="origin">
                            <p>{{ invoice.order.origin }}</p>
                        </div>
                        <div class="destination">
                            <p>{{ invoice.order.destination }}</p>
                        </div>
                        <div class="chargable">
                            <p>{{ invoice.order.chargeablweight }}</p>
                        </div>

                    </div>

                    <div class="weightdata1">
                        <div class="actweight1">
                            <p><strong>Volumetric Wt - </strong>{{ invoice.order.volumetericweight }}</p>
                        </div>
                    </div>

                </div>
                <!-- sender data -->
                <div class="pickuprecive">
                    <div class="sender">
                        <p><strong>Sendor's Company - </strong>{{ invoice.order.shipper_company }}</p>
                    </div>
                    <div class="reciever">
                        <p><strong>Recipient's Company - </strong>{{ invoice.order.consignee_company }}</p>
                    </div>
                    <div class="dimension" v-if="invoice.dimensions">
                        <div class="dimensiondata" v-if="invoice.dimensions[0]">
                            <p>{{ invoice.dimensions[0].l_cm }}*{{ invoice.dimensions[0].b_cm }}*{{
                                invoice.dimensions[0].h_cm }}</p>
                        </div>
                        <div class="dimensiondata1" v-if="invoice.dimensions[1]">
                            <p>{{ invoice.dimensions[1].l_cm }}*{{ invoice.dimensions[1].b_cm }}*{{
                                invoice.dimensions[1].h_cm }}</p>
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
                    <div class="dimension" v-if="invoice.dimensions">
                        <div class="dimensiondata" v-if="invoice.dimensions[2]">
                            <p>{{ invoice.dimensions[2].l_cm }}*{{ invoice.dimensions[2].b_cm }}*{{
                                invoice.dimensions[2].h_cm }}</p>
                        </div>
                        <div class="dimensiondata1" v-if="invoice.dimensions[3]">
                            <p>{{ invoice.dimensions[3].l_cm }}*{{ invoice.dimensions[3].b_cm }}*{{
                                invoice.dimensions[3].h_cm }}</p>
                        </div>
                    </div>
                </div>
                <div class="pickuprecive">
                    <div class="sender">
                        <p><strong>Address - </strong>{{ invoice.order.shipper_address1 }},{{
                            invoice.order.shipper_address2 }},{{ invoice.order.shipper_address3 }}</p>
                    </div>
                    <div class="reciever">
                        <p><strong>Address - </strong>{{ invoice.order.consignee_address1 }},{{
                            invoice.order.consignee_address2 }},{{ invoice.order.consignee_address3 }}</p>
                    </div>
                    <div class="dimension" v-if="invoice.dimensions">
                        <div class="dimensiondata" v-if="invoice.dimensions[4]">
                            <p>{{ invoice.dimensions[4].l_cm }}*{{ invoice.dimensions[4].b_cm }}*{{
                                invoice.dimensions[4].h_cm }}</p>
                        </div>
                        <div class="dimensiondata1" v-if="invoice.dimensions[5]">
                            <p>{{ invoice.dimensions[5].l_cm }}*{{ invoice.dimensions[5].b_cm }}*{{
                                invoice.dimensions[5].h_cm }}</p>
                        </div>
                    </div>
                </div>
                <div class="pickuprecive">
                    <div class="sender">
                        <p><strong>Address - </strong>{{ invoice.order.shipper_city }},{{
                            invoice.order.shipper_statecountry }},{{ invoice.order.consignee_country }}</p>
                    </div>
                    <div class="reciever">
                        <p><strong>Address - </strong>{{ invoice.order.consignee_city }},{{
                            invoice.order.consignee_statecounty }},{{ invoice.order.shipper_entercountry }}</p>
                    </div>
                    <div class="dimension" v-if="invoice.dimensions">
                        <div class="dimensiondata" v-if="invoice.dimensions[6]">
                            <p>{{ invoice.dimensions[6].l_cm }}*{{ invoice.dimensions[6].b_cm }}*{{
                                invoice.dimensions[6].h_cm }}</p>
                        </div>
                        <div class="dimensiondata1" v-if="invoice.dimensions[7]">
                            <p>{{ invoice.dimensions[7].l_cm }}*{{ invoice.dimensions[7].b_cm }}*{{
                                invoice.dimensions[7].h_cm }}</p>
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
                    <div class="dimension" v-if="invoice.dimensions">
                        <div class="dimensiondata" v-if="invoice.dimensions[8]">
                            <p>{{ invoice.dimensions[8].l_cm }}*{{ invoice.dimensions[8].b_cm }}*{{
                                invoice.dimensions[8].h_cm }}</p>
                        </div>
                        <div class="dimensiondata1" v-if="invoice.dimensions[9]">
                            <p>{{ invoice.dimensions[9].l_cm }}*{{ invoice.dimensions[9].b_cm }}*{{
                                invoice.dimensions[9].h_cm }}</p>
                        </div>
                    </div>
                </div>

                <!-- bookingdata -->
                <div class="bookingdata">
                    <div class="bookdate">
                        <p><strong>Booking Date</strong></p>
                        <p class="borderalign">{{ invoice.order.bookingdate }}</p>
                    </div>
                    <div class="desc_goods">
                        <p><strong>Description Of Goods</strong></p>
                        <p>{{ invoice.order.content }}
                        </p>
                    </div>
                    <div class="shipvalue">
                        <div class="valueship">
                            <p><strong>ShipValue</strong></p>
                            <p class="borderalign">{{ invoice.order.shipmentvalue }}</p>
                        </div>
                        <div class="international">
                            <p><strong>International</strong></p>
                            <p class="borderalign">{{ invoice.order.product }}</p>
                        </div>
                    </div>
                    <div class="charges">
                        <div class="maincharges">
                            <p>-</p>
                            <p class="borderalign"><strong>Freight : </strong>{{ invoice.selling &&
                                invoice.selling.freight !== '' ? invoice.selling.freight : 0.00 }}</p>
                        </div>

                    </div>
                </div>
                <div class="bookingdata">
                    <div class="bookdate">
                        <p><strong>Shipper</strong></p>
                        <p><strong>Agreement</strong></p>
                    </div>
                    <div class="desc_goodsdata">
                        <div class="services">
                            <p><strong>Service</strong></p>
                            <p class="borderalign">{{ invoice.order.service }}</p>
                        </div>
                        <div class="forwarno">
                            <p><strong>Forwarding No</strong></p>
                            <p class="borderalign">{{ invoice.order.forwardingno }}</p>
                        </div>
                    </div>
                    <div class="shipvalue">
                        <div class="valueship">
                            <p><strong>Ref Name</strong></p>
                            <p class="borderalign"></p>
                        </div>
                        <div class="international">
                            <p><strong>Ref No</strong></p>
                            <p class="borderalign"></p>
                        </div>
                    </div>
                    <div class="charges">
                        <div class="maincharges">
                            <p><strong>Other Charges : </strong>{{ invoice.selling && invoice.selling.totalothercharges
                                !== '' ? invoice.selling.totalothercharges : '0.00' }}</p>
                            <p class="borderalign"><strong>FSC : </strong>{{ invoice.selling &&
                                invoice.selling.fscamount !== '' ? invoice.selling.fscamount : '0.00' }}</p>
                        </div>

                    </div>
                </div>
                <div class="bookingdata">
                    <div class="bookdate">
                        <p style="text-align: left !important;padding: 0px 5px;">Shipper Agrees to <strong>AKSHAR CARGO
                                AND COURIER SERVICS</strong>
                            standard terms and condition of carriage</p>
                        <p style="text-align: left !important;padding: 0px 5px;"><strong>SHIPPER SIGN</strong> </p>
                        <p style="margin-top: 20px;text-align: left !important;padding: 0px 5px;"><strong>DATE</strong>
                        </p>
                    </div>
                    <div class="desc_goodsdata1">
                        <div class="services1">
                            <p style="padding: 0px 5px;"><strong>Received in good order & condition</strong></p>
                            <p style="margin-top: 20px !important;padding: 0px 5px;"><strong>NAME</strong></p>
                            <p style="margin-top: 20px !important;padding: 0px 5px;"><strong>SIGN</strong></p>

                        </div>
                    </div>
                    <div class="shipvalue1">
                        <div class="valueship1" style="margin-top: 3px;">
                            <p><strong>GSTIN - </strong></p>
                            <p>All Cheques/DD Should be drawn in favour of
                                <strong>AKSHAR CARGO AND COURIER SERVICES</strong>
                            </p>
                            <p class="borderalign" style="text-align: left !important;"><strong>Invoice No -
                                </strong></p>
                            <p class="borderalign" style="text-align: left !important;"><strong>Eway Bill No -
                                </strong></p>
                        </div>

                    </div>
                    <div class="charges">
                        <div class="maincharges">
                            <p><strong>CGST : </strong>{{ invoice.selling && invoice.selling.taxableamount !== '' ?
                                (invoice.selling.taxableamount)/2 : '0.00' }}</p>
                            <p class="borderalign"><strong>SGST : </strong>{{ invoice.selling &&
                                invoice.selling.taxableamount !== '' ? (invoice.selling.taxableamount)/2 : '0.00' }}</p>
                            <p class="borderalign"><strong>IGST : </strong>0.00</p>
                            <p class="borderalign"><strong>TOTAL : </strong>{{ invoice.selling &&
                                invoice.selling.grandTotal !== '' ? invoice.selling.grandTotal : '0.00' }}</p>
                            <p class="borderalign"><strong>Account Copy</strong></p>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</template>
<script>
import html2pdf from 'html2pdf.js/dist/html2pdf.min';
import JsBarcode from 'jsbarcode';
import invoicedata from '@/utily/invoicedata';


export default {
    name: "AccountshipperInvoice",
    data() {
        return {
            invoice: null,
            logoImage: '/assets/img/accs.png',
        }
    },
    async mounted() {
        const data = await invoicedata.get();
        console.log(data)
        if (!data) {
            this.$router.push('/orders');
            return;
        }
        this.invoice = data;

        setTimeout(() => {
            this.barcode()
        }, 200);

        this.$nextTick(() => {
            setTimeout(() => {
                this.downloadPDF();
            }, 3000); // 2000 ms = 2 seconds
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
.acoountcopy {
    width: 750px;
    margin: 0 auto;
    background-color: #fff;
    box-sizing: border-box;
    border: 1px solid #000 !important;
    margin-top: 15px !important;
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
    width: 60%;
    border-right: 1px solid black;
    padding: 10px;
    text-align: left !important;
}

.awb-details {
    width: 20%;
    padding: 5px;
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

.weightdata {
    width: 20%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: auto;
    padding: 0px;
    margin: 0;
}

.actweight {
    width: 50%;
    text-align: center;
    border-right: 1px solid black;
}

.pcs {
    width: 50%;
    text-align: center;
}

.passdata {
    width: 60%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: auto;
    padding: 0px;
    margin: 0;
}

.destination,
.chargable,
.origin {
    border-right: 1px solid black !important;
    padding: 5px;
}

.origin {
    width: 25%;
}

.destination {
    width: 50%;
}

.chargable {
    width: 25%
}

.weightdata1 {
    width: 20%;
    align-items: center;
    height: auto;
    padding: 0px;
    margin: 0;
}

.actweight1 {
    width: 100%;
    text-align: center;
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
    width: 35%;
    border-right: 1px solid black;
    padding: 5px;
    text-align: left !important;
}

.reciever {
    width: 45%;
    border-right: 1px solid black;
    padding: 5px;
    text-align: left !important;
}

.dimension {
    width: 20%;
    display: flex;
    justify-content: space-between;
    text-align: center;
    height: auto;
    padding: 5px;
}

.pickuprecive p,
.pickuppin p,
.receiverpin p {
    margin: 0px;
    font-size: 10px;
}

.dimensiondata {
    width: 50%;
    border-right: 1px solid black;
    text-align: center !important;
}

.dimensiondata1 {
    width: 50%;
    text-align: center !important;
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
    width: 35%;
    display: flex;
    justify-content: space-between;
    height: auto;
    border-right: 1px solid black !important;
    padding: 5px;
}

.receiverpin {
    width: 45%;
    display: flex;
    justify-content: space-between;
    height: auto;
    border-right: 1px solid black !important;
    padding: 5px;
}

.pin {
    width: 40%;
    border-right: 1px solid black !important;
    text-align: left !important;

}

.mobile {
    width: 60%;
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
    width: 14%;
    border-right: 1px solid black !important;
    /* padding: 5px; */
    text-align: center;
    height: auto;
}


.desc_goods {
    width: 39%;
    border-right: 1px solid black !important;
    padding: 5px;
    text-align: center;
    height: auto;
}

.shipvalue {
    width: 27%;
    display: flex;
    justify-content: space-between;
    text-align: center;
    height: auto;
    border-right: 1px solid black !important;
}

.valueship {
    width: 50%;
    border-right: 1px solid black !important;
    text-align: center;
    height: auto;
}

.international {
    width: 50%;
    text-align: center;
    height: auto;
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
</style>
