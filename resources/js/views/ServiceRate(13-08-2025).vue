<template>
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <div class="page-header-inner">
                    <h3 class="fw-bold mb-3">Rate</h3>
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
                            <!-- <a href="#">All Services</a> -->
                            <router-link to='/allservices'>All Services</router-link>
                        </li>
                        <li class="separator">
                            <i class="icon-arrow-right"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">{{ this.service_name }} (Rate)</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <a href="#" @click="showModal = true" class="btn btn-primary btn-round" v-if="uploadrate">Upload
                        Rate</a>
                    <div v-if="showModal" class="modal-backdrop">
                        <div class="modal-box">
                            <h3>Upload Excel File</h3>
                            <input type="file" @change="handleFileChange" accept=".xlsx, .xls" />

                            <div class="modal-actions">
                                <button @click="uploadExcel" :disabled="!excelFile"
                                    class="btn btn-success">Upload</button>
                                <button @click="downloadFile" class="btn btn-secondary">Download Format</button>
                                <button @click="showModal = false" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="weight-inputs">
                                <div class="weights-row">
                                    <table class="rate-table">
                                        <!-- Header row: weights -->
                                        <thead>
                                            <tr>
                                                <th>Zone / Weight</th>
                                                <th v-for="(weight, wIndex) in header" :key="'header-' + wIndex">
                                                    ({{ weight.weight_kg }} kg)
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(zoneItem, zIndex) in zone" :key="'zone-' + zIndex">
                                                <td>{{ zoneItem.city_name }}</td>
                                                <td v-for="(weight, wIndex) in header"
                                                    :key="'cell-' + zIndex + '-' + wIndex">
                                                    <input type="text" v-model="rates[zIndex][wIndex]"
                                                        class="weight-input" />
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <button class="submit-button" @click="submitRates()">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</template>
<script>
import axios from 'axios';
export default {
    name: "ServiceRate",
    data() {
        return {
            uploadrate: true,
            header: [],
            zone: [],
            rates: [],
            serviceId: '',
            service_name: '',
            showModal: false,
            excelFile: null
        }
    },
    async mounted() {
        this.serviceId = this.$route.params.service_id;
        await this.getweightdata();
        this.getservicename();
        await this.getservicezone();
        await this.fetchSavedRates();
    },
    methods: {
        async getservicename() {
            try {
                let result = await axios.get(`servicename/${this.serviceId}`);
                // console.log(result);
                if (result.data.status == true) {
                    this.service_name = result.data.data;
                }
            } catch (error) {
                console.log("Error is:", error)
            }
        },
        async getweightdata() {
            try {
                let result = await axios.get('getweight');
                if (result.data.status == true) {
                    // console.log(result.data.data);
                    this.header = result.data.data;
                    this.initializeRates();
                }
            } catch (error) {
                console.log("Error is:", error)
            }
        },
        async getservicezone() {
            try {
                let result = await axios.get(`getservicezone/${this.serviceId}`);
                if (result.data.status == true) {
                    this.zone = result.data.data;
                    // console.log('Zone length:', this.zone.length);
                    if (this.zone.length > 1) {
                        this.uploadrate = false
                    }
                    this.initializeRates();
                }
            } catch (error) {
                console.log("Error is:", error)
            }
        },
        initializeRates() {
            // Only initialize if both zone and header data are available
            if (this.zone.length > 0 && this.header.length > 0) {
                this.rates = this.zone.map(() => this.header.map(() => ''));
            }
        },

        async submitRates() {
            const payload = [];

            this.zone.forEach((zoneItem, zIndex) => {
                this.header.forEach((weightItem, wIndex) => {
                    payload.push({
                        to_id: zoneItem.id,       // Zone's primary key
                        from_id: weightItem.weight_id,   // Weight's primary key
                        rate: this.rates[zIndex][wIndex] || '0'
                    });
                });
            });

            // console.log('Payload:', payload); // For debugging

            try {
                let result = await axios.post(`submit_rates/${this.serviceId}`, payload, {
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });

                if (result.data.status == true) {
                    this.notify(result.data.message);
                    this.fetchSavedRates();
                }
            } catch (error) {
                console.log("Error is:", error)
            }
        }
        ,
        async fetchSavedRates() {
            try {
                let res = await axios.get(`getservicerate/${this.serviceId}`);
                if (res.data.status === true) {
                    const savedRates = res.data.data;

                    // console.log(savedRates);
                    // Initialize the matrix
                    this.rates = this.zone.map(() =>
                        this.header.map(() => "")
                    );

                    savedRates.forEach(rate => {
                        const zIndex = this.zone.findIndex(z => z.id === rate.zone_to_id);
                        const wIndex = this.header.findIndex(w => w.weight_id === rate.zone_from_id);

                        if (zIndex !== -1 && wIndex !== -1) {
                            this.rates[zIndex][wIndex] = rate.weight_charge_amount;
                        }
                    });
                }
            } catch (error) {
                console.log("Error fetching saved rates:", error);
            }
        },

        // notify message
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

        // upload rate
        handleFileChange(event) {
            this.excelFile = event.target.files[0];
        },
        async uploadExcel() {

            let id = this.serviceId;
            const formData = new FormData();
            formData.append('excel', this.excelFile);

            try {
                let result =await axios.post(`uploadexcel/${id}`,formData,{
                    'Content-Type': 'multipart/form-data'
                });
                if(result.data.status == true){
                    this.showModal = false;
                    this.notify(result.data.message);
                    this.fetchSavedRates();
                }
            } catch (error) {
                console.error('Upload error:', error);
                alert('Upload failed');
            }
        },
        async downloadFile() {
            
            try {
                const response = await axios.get('/download/interrate', {
                    responseType: 'arraybuffer'
                });
        
                const blob = new Blob([response.data], {
                    type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                });
                
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'Interrate.xlsx';
                document.body.appendChild(a);
                a.click();
                a.remove();
                window.URL.revokeObjectURL(url);
            } catch (err) {
                console.error('Download error:', err);
            }
        }



    }

}
</script>
<style>
.page-header {
    display: flex;
    justify-content: space-between;
}

.page-header-inner {
    display: flex;
}

.weight-inputs {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    overflow-x: auto;
}

.weights-row {
    display: flex;
    flex-wrap: nowrap;
    gap: 10px;
    overflow-x: auto;
}

.weight-block {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.label {
    font-weight: bold;
    margin-bottom: 5px;
}

.weight-input {
    width: 60px;
    padding: 4px;
    text-align: center;
}

.submit-button {
    margin-top: 20px;
    margin-bottom: 20px;
    padding: 8px 20px;
    background-color: #00bfff;
    color: white;
    border: none;
    border-radius: 4px;
}

.rate-table {
    border-collapse: collapse;
    min-width: max-content;
}

.rate-table th,
.rate-table td {
    border: 1px solid #ccc;
    padding: 8px;
    text-align: center;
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

.modal-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
}

.modal-box {
    background: white;
    padding: 20px;
    border-radius: 8px;
}

.modal-actions {
    margin-top: 15px;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}
</style>
