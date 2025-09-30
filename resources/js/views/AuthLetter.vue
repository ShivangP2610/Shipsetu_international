<template>
    <div class="container">
        <div class="page-inner">
            <div class="container1" ref="invoiceContent">
                <div class="title">AUTHORIZATION LETTER</div>
                <div class="content">
                    <p><strong>To whomsoever it may concern</strong></p>
                    <p>
                        I / we authorize DHL Express (India) Pvt. Ltd. ('DHL'), including its group companies and their
                        customs brokers and agents,
                        to act as our agent for the purpose of arranging customs clearance at various customs locations
                        within India for all our
                        shipments departing from India under the provisions of the various Acts, Rules, regulations, and
                        procedures as laid down under
                        the regulatory environment of India to enable DHL to arrange clearance of Export shipment on
                        my/our behalf.
                    </p>
                    <p>
                        I/We also authorize DHL to generate, sign, submit, and file on our behalf, in physical form or
                        digitally, the various forms like
                        e-way bill, shipping bill, and other forms as and when required under various statutes for
                        undertaking the carriage, clearance,
                        or delivery of shipment. I / we have been guided to abide by the statutory requirements
                        applicable for our shipments and to keep
                        myself / ourselves updated with all applicable acts and regulations for my shipments.
                    </p>
                    <p>
                        I/We further declare that our GSTIN / Know Your Customer (“KYC”) are valid and we authorize DHL
                        to use the same while undertaking
                        transportation and clearance of our shipments on our behalf.
                    </p>
                    <p>
                        This authorization letter shall hold good for all proceedings and can be produced before Customs
                        and/or any statutory authority
                        to confirm the authorization hereby given to DHL. The above authorization supersedes all
                        previous authority letters issued in
                        this behalf and shall remain valid until revoked in writing.
                    </p>
                    <p>
                        Thannk You,
                    </p>
                    <p>
                        Yours sincerely
                    </p>
                </div>
                <div class="signature-row">
                    <!-- First Signature Box -->
                    <div class="signature-box">
                        <div><strong>Company Name:</strong> </div>
                        <div><strong>GSTIN:</strong> </div>
                        <div><strong>Signature:</strong> ____________</div>
                        <div><strong>Name:</strong> ____________</div>
                        <div><strong>Designation:</strong> ____________</div>
                        <div><strong>Date:</strong> </div>
                        <div><strong>Mobile No:</strong> </div>
                        <div><strong>Company Stamp:</strong> ____________</div>
                    </div>

                    <!-- Second Signature Box -->
                    <div class="signature-box">
                        <div><strong>Individual Shipper Name:</strong> </div>
                        <div><strong>KYC Document:</strong> ____________</div>
                        <div><strong>KYC Document No:</strong> ____________</div>
                        <div><strong>Signature:</strong> ____________</div>
                        <div><strong>Date:</strong> </div>
                        <div><strong>Mobile No:</strong> </div>
                    </div>
                </div>

                <div class="footer1">Powered by TCPDF (www.tcpdf.org)</div>
            </div>
        </div>
    </div>
</template>
<script>
import html2pdf from 'html2pdf.js/dist/html2pdf.min';
export default {
    name: "AuthLetter",
    data() {
        return {
            invoice: {
                invoice_no: 'AuthLetter'
            }
        }
    },
    mounted() {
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
                filename: `${this.invoice.invoice_no}.pdf`,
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
.container1 {
    border: 2px solid black;
    padding: 20px;
    width: 100%;
    max-width: 722px;
    margin: 0 auto;
    margin-top: 15px !important;

}

.title {
    text-align: center;
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 20px;
    text-decoration: underline;
}

.content {
    text-align: justify;
    font-size: 12px;
    line-height: 1.6;
}

.signature-row {
    width: 100%;
    display: table;
    margin-top: 20px;
}

.signature-box {
    display: table-cell;
    width: 50%;
    border: 1px solid black;
    padding: 10px;
    font-size: 12px;
    vertical-align: top;
    text-align: left;
}

.footer1 {
    width: 100%;
    text-align: center;
    font-size: 10px;
    margin-top: 30px;
    padding: 10px;
}
</style>
