<template>
    <div class="container">
        <div class="page-inner">
            <!-- <div class="container1" ref="invoiceContent" id="authorization-table">
                <table class="main-table">
                    <thead>
                    <tr>
                        <th colspan="2" class="title">AUTHORIZATION LETTER</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td colspan="2">To whomsoever it may concern</td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            I / we authorize DHL Express (India) Pvt. Ltd. ("DHL"), including its group companies and
                            their customs brokers and agents,
                            to act as our agent for the purpose of arranging customs clearance at various customs
                            locations within India for all our
                            shipments departing from India under the provisions of the various Acts, Rules, regulations,
                            and procedures as laid down
                            under the regulatory environment of India to enable DHL to arrange clearance of Export
                            shipment on my/our behalf. <br><br>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            I/We also authorize DHL to generate, sign, submit, and file on our behalf, in physical form
                            or digitally, the various forms like
                            e-way bill, shipping bill, and other forms as and when required under various statutes for
                            undertaking the carriage,
                            clearance, or delivery of shipment. I / we have been guided to abide by the statutory
                            requirements applicable for our
                            shipments and to keep myself / ourselves updated with all applicable acts and regulations
                            for my shipments. <br><br>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            I/We further declare that our GSTIN / Know Your Customer (“KYC”) are valid and we authorize
                            DHL to use the same while <br>
                            undertaking transportation and clearance of our shipments on our behalf. <br><br>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            This authorization letter shall hold good for all proceedings and can be produced before
                            Customs and/or any statutory
                            authority to confirm the authorization hereby given to DHL. The above authorization
                            supersedes all previous authority
                            letters issued in this behalf and shall remain valid until revoked in writing.
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">Thank You,<br><br>Yours sincerely,</td>
                    </tr>
                    </tbody>
                </table>
                <table class="signature-table">
                    <thead>
                    <tr>
                        <th>Company Details</th>
                        <th>Individual Shipper Details</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>
                            <strong>Company Name:</strong> <br>
                            <strong>GSTIN:</strong> <br>
                            <strong>Signature:</strong> ____________<br>
                            <strong>Name:</strong> ____________<br>
                            <strong>Designation:</strong> ____________<br>
                            <strong>Date:</strong> <br>
                            <strong>Mobile No:</strong> <br>
                            <strong>Company Stamp:</strong> ____________
                        </td>
                        <td>
                            <strong>Individual Shipper Name:</strong> <br>
                            <strong>KYC Document:</strong> ____________<br>
                            <strong>KYC Document No:</strong> ____________<br>
                            <strong>Signature:</strong> ____________<br>
                            <strong>Date:</strong> <br>
                            <strong>Mobile No:</strong>
                        </td>
                    </tr>
                    </tbody>
                </table>
                <div class="footer">Powered by TCPDF (www.tcpdf.org)</div>
            </div> -->
        </div>
    </div>
</template>
<script>
import ExcelJS from 'exceljs';
import { saveAs } from 'file-saver';

export default {
    name: "AuthLetterExcel",
    methods: {
        async downloadExcel() {
            const workbook = new ExcelJS.Workbook();
            const sheet = workbook.addWorksheet("Authorization");

            // Set default column widths
            sheet.columns = [
                { width: 40 },
                { width: 40 }
            ];

            // Title
            sheet.mergeCells('A1:B1');
            sheet.getCell('A1').value = 'AUTHORIZATION LETTER';
            sheet.getCell('A1').alignment = { horizontal: 'center' };
            sheet.getCell('A1').font = { bold: true, underline: true, size: 16 };

            // Content Paragraphs
            const contentRows = [
                'To whomsoever it may concern',
                `I / we authorize DHL Express (India) Pvt. Ltd. ("DHL"), including its group companies and their customs brokers and agents,to act as our agent for the purpose of arranging customs clearance at various customs locations within India for all our shipments departing from India under the provisions of the various Acts, Rules, regulations, and procedures as laid down under the regulatory environment of India to enable DHL to arrange clearance of Export shipment on my/our behalf.`,
                `I/We also authorize DHL to generate, sign, submit, and file on our behalf, in physical form or digitally, the various forms like e-way bill, shipping bill, and other forms as and when required under various statutes for undertaking the carriage,clearance, or delivery of shipment. I / we have been guided to abide by the statutory requirements applicable for our shipments and to keep myself / ourselves updated with all applicable acts and regulations for my shipments.`,
                `I/We further declare that our GSTIN / Know Your Customer (“KYC”) are valid and we authorize DHL to use the same while <br> undertaking transportation and clearance of our shipments on our behalf.`,
                `This authorization letter shall hold good for all proceedings and can be produced before Customs and/or any statutory authority to confirm the authorization hereby given to DHL. The above authorization supersedes all previous authority letters issued in this behalf and shall remain valid until revoked in writing.`,
                `Thank You,Yours sincerely.`
            ];

            let currentRow = 2;
            contentRows.forEach(text => {
                // Replace HTML <br> with newline characters
                text = text.replace(/<br\s*\/?>/gi, '\n').trim();

                // Merge cells A:B for the current row
                sheet.mergeCells(`A${currentRow}:B${currentRow}`);
                const cell = sheet.getCell(`A${currentRow}`);
                cell.value = text;
                cell.alignment = { wrapText: true };

                // Estimate height: count newlines + wrapped lines
                const lines = text.split('\n'); // break by newline
                let totalLines = 0;

                lines.forEach(line => {
                    // estimate wrapped lines per paragraph (roughly 100 chars per line)
                    const wrappedLines = Math.ceil(line.length / 100);
                    totalLines += wrappedLines;
                });

                // Set row height: approx 20-25px per line
                sheet.getRow(currentRow).height = totalLines * 18;

                currentRow++;
            });



            // Add blank row for spacing
            currentRow++;

            // Header for Signature Table
            const headerRow = sheet.getRow(currentRow);
            headerRow.values = ['Company Details', 'Individual Shipper Details'];
            headerRow.font = { bold: true };
            headerRow.eachCell(cell => {
                cell.border = {
                    top: { style: 'thin' },
                    bottom: { style: 'thin' },
                    left: { style: 'thin' },
                    right: { style: 'thin' }
                };
            });
            currentRow++;

            // Signature Row
            const sigRow = sheet.getRow(currentRow);
            sigRow.values = [
                `Company Name:\nGSTIN:\nSignature: ____________\nName: ____________\nDesignation: ____________\nDate:\nMobile No:\nCompany Stamp: ____________`,
                `Individual Shipper Name:\nKYC Document: ____________\nKYC Document No: ____________\nSignature: ____________\nDate:\nMobile No:`
            ];
            sigRow.height = 100;
            sigRow.eachCell(cell => {
                cell.alignment = { wrapText: true };
                cell.border = {
                    top: { style: 'thin' },
                    bottom: { style: 'thin' },
                    left: { style: 'thin' },
                    right: { style: 'thin' }
                };
            });
            currentRow++;

            // Footer row
            currentRow++;
            sheet.mergeCells(`A${currentRow}:B${currentRow}`);
            const footerCell = sheet.getCell(`A${currentRow}`);
            footerCell.value = 'Powered by TCPDF (www.tcpdf.org)';
            footerCell.alignment = { horizontal: 'center' };

            // Save the file
            const buffer = await workbook.xlsx.writeBuffer();
            const blob = new Blob([buffer], { type: "application/octet-stream" });
            saveAs(blob, "authorization_letter.xlsx");

            this.$router.push('/orders');
        }
    },
    mounted() {
        this.$nextTick(() => {
            setTimeout(() => {
                this.downloadExcel();
            }, 2000);
        });
    }
};

</script>
<style scoped>
body {
    font-family: Arial, sans-serif;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th,
td {
    padding: 8px;
    text-align: left;
}

/* No border in the main table */
.title {
    text-align: center;
    font-size: 18px;
    font-weight: bold;
    text-decoration: underline;
}

.content {
    font-size: 14px;
    line-height: 1.5;
    margin-bottom: 20px;
}

.footer {
    text-align: center;
    font-size: 12px;
    margin-top: 30px;
}

.signature-table {
    width: 100%;
    margin-top: 20px;
    border: 1px solid black;
}

/* Borders only in the signature table */
.signature-table td,
.signature-table th {
    border: 1px solid black;
    padding: 8px;
}

.main-table {
    width: 100%;
    margin-top: 20px;
    border: 1px solid black;
}

.spaced {
    padding: 15px;
    /* Adds space inside cells */
    border: 1px solid black;
    background-color: #d68910;
}
</style>
