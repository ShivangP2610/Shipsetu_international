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
                            <router-link to="/allinvoice">
                                <a href="#">All Invoice</a>
                            </router-link>

                        </li>
                        <li class="separator">
                            <i class="icon-arrow-right"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">Invoice</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <router-link to="/allinvoice" class="btn btn-primary btn-round">
                        Back
                    </router-link>

                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row rowclass">
                                <div class="col-md-4 col-lg-4 cardalign">
                                    <div class="cardalign1">
                                        <label class="mb-1"><b>Add Invoice</b></label>

                                        <div class="formalign">
                                            <div class="col-md-12 form-group position-relative" style="height: auto;" ref="customerDropdown">
                                                <label for="customer">Customer *</label>
                                                <input type="text" class="form-control" id="customer"
                                                    placeholder="customer" v-model="this.invoice.customer"
                                                    @input="onCustomerInput" />
                                                <!-- <div v-if="showCustomerDropdown" class="dropdown-menu show w-70 " style="max-height: 200px;z-index: 1000;top: 100%; left:0; overflow-y: auto;
                                                      background-color:lightgray; color:black">
                                                    <button class="dropdown-item"
                                                        v-for="(customer, index) in this.customerdata" :key="index"
                                                        @click="selectCustomer(customer)">
                                                        {{ customer.code }} - {{ customer.name }}
                                                    </button>
                                                </div> -->
                                            </div>
                                            <div v-if="showCustomerDropdown" class="dropdown-menu show"
                                                  style="max-height: 200px;width:250px; overflow-y: auto; left:155px;top:70px;
                                                      background-color:lightgray; color:black">
                                                    <button class="dropdown-item"
                                                        v-for="(customer, index) in this.customerdata" :key="index"
                                                        @click="selectCustomer(customer)">
                                                        {{ customer.code }} - {{ customer.name }}
                                                    </button>
                                            </div>
                                        </div>

                                        <div class="formalign formalignmain">
                                            <div class="col-md-12 form-group">
                                                <label for="Billing Company">Billing Company *</label>
                                                <select class="form-select" v-model="this.invoice.billing_company">
                                                    <option value="Akshar Cargo And Courier Services">Akshar Cargo And
                                                        Courier Services</option>
                                                </select>
                                            </div>

                                        </div>
                                        <div class="formalign formalignmain">
                                            <div class="col-md-12 form-group">
                                                <label for="BankDetails">Bank Details</label>
                                                <select class="form-select" v-model="this.invoice.bank_details">
                                                    <option value="HDFC Bank(50200051105206)">HDFC Bank(50200051105206)
                                                    </option>
                                                </select>
                                            </div>

                                        </div>
                                        <div class="formalign formalignmain">
                                            <div class="col-md-12 form-group">
                                                <label for="GSTNumber">GST Number *</label>
                                                <input type="text" class="form-control"
                                                    v-model="this.invoice.gst_number" />
                                            </div>

                                        </div>
                                        <div class="formalign formalignmain">
                                            <div class="col-md-12 form-group">
                                                <label for="InvoiceRange">Invoice Range *</label>
                                                <select class="form-select" v-model="this.invoice.invoice_range">
                                                    <option value="Invoice">Invoice</option>
                                                    <option value="NonGST">NonGST</option>
                                                </select>
                                            </div>

                                        </div>
                                        <div class="formalign formalignmain">
                                            <div class="col-md-12 form-group">
                                                <label for="FromDate">From Date *</label>
                                                <input type="date" class="form-control"
                                                    v-model="this.invoice.from_date" />
                                            </div>

                                        </div>
                                        <div class="formalign formalignmain">
                                            <div class="col-md-12 form-group">
                                                <label for="TillDate">Till Date *</label>
                                                <input type="date" class="form-control"
                                                    v-model="this.invoice.till_date" />
                                            </div>

                                        </div>
                                        <div class="formalign formalignmain">
                                            <div class="col-md-12 form-group">
                                                <label for="Service">Service</label>
                                                <input type="text" class="form-control"
                                                    v-model="this.invoice.service" />
                                            </div>

                                        </div>
                                        <div class="formalign formalignmain">
                                            <div class="col-md-12 form-group">
                                                <label for="Vendor">Vendor</label>
                                                <input type="text" class="form-control" v-model="this.invoice.vendor" />
                                            </div>

                                        </div>
                                        <div class="formalign formalignmain">
                                            <div class="col-md-12 form-group">
                                                <label for="Vendor">Product</label>
                                                <input type="text" class="form-control"
                                                    v-model="this.invoice.product" />
                                            </div>

                                        </div>
                                        <div class="formalign formalignmain">
                                            <div class="col-md-12 form-group">
                                                <button class="btn btn-primary btn-round"
                                                    @click="searchdata()">Search</button>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-8 cardalign">
                                    <div class="cardalign1">
                                        <div class="formalign">
                                            <div class="col-md-6 form-group">
                                                <label for="InvoiceNo">Invoice No</label>
                                                <input type="text" class="form-control invoiceinput"
                                                    v-model="this.invoice.invoice_no"  />
                                                <small v-if="this.invoice.invoice_noer" class="errorclass">{{ this.invoice.invoice_noer }}</small>
                                            </div>
                                        </div>

                                        <div class="formalign">
                                            <div class="col-md-6 form-group">
                                                <label for="InvoiceDate">Invoice Date</label>
                                                <input type="date" class="form-control invoiceinput" v-model="this.invoice.invoice_date" />
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label for="DueDate">Due Date</label>
                                                <input type="date" class="form-control invoiceinput" v-model="this.invoice.due_date"/>
                                            </div>
                                        </div>
                                        <div class="formalign">
                                            <div class="col-md-6 ">
                                               <small v-if="this.invoice.invoice_dateer" class="errorclass">{{ this.invoice.invoice_dateer }}</small>
                                            </div>
                                            <div class="col-md-6">
                                               <small v-if="this.invoice.due_dateer " class="errorclass">{{ this.invoice.due_dateer }}</small>
                                            </div>
                                        </div>

                                        <div class="formalign">
                                            <div class="col-md-6 form-group textareaclass">
                                                <label for="NoteforCustomer">Note for Customer</label>
                                                <textarea name="" id="" class="form-control" rows="3" v-model="this.invoice.note_for_customer"></textarea>
                                            </div>
                                        </div>

                                        <div class="formalign">
                                            <div class="col-md-12 form-group">
                                                <h6>Total No. of AWB: {{ this.invoice.number_of_awb }}</h6>
                                                <button class="btn btn-primary btn-round" @click="saveinvoicedata()">Create Invoice</button>
                                            </div>

                                        </div>


                                        <div class="dimensiontable1">
                                            <div class="col-md-12 form-group">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered tabledataset1">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>
                                                                    <input type="checkbox" style="width:30px"
                                                                        @change="selectall"
                                                                        @checked="selectedid.length === this.rows.length">
                                                                </th>
                                                                <th>AWB Number</th>
                                                                <th>Booking Date</th>
                                                                <th>Forwarding Number</th>
                                                                <th>Forwarding Number2</th>
                                                                <th>Destination</th>
                                                                <th>Product</th>
                                                                <th>PCS</th>
                                                                <th>Chargeable Weight</th>
                                                                <th>Freight Amount</th>
                                                                <th>FSC</th>
                                                                <th>Grand Total</th>
                                                                <th>Action</th>

                                                            </tr>
                                                        </thead>
                                                        <tbody id="dimensionTableBodymain">
                                                            <tr v-for="data in this.rows" :key="data.id">
                                                                <td>
                                                                    <input type="checkbox" style="width:30px !important"
                                                                        :value="data.id" v-model="this.selectedid">
                                                                </td>
                                                                <td>{{ data.awbnumber }}</td>
                                                                <td>{{ data.bookingdate }}</td>
                                                                <td>{{ data.forwardingno }}</td>
                                                                <td>{{ data.forwardingno2 }}</td>
                                                                <td>{{ data.destination }}</td>
                                                                <td>{{ data.product }}</td>
                                                                <td>{{ data.pcss }}</td>
                                                                <td>{{ data.chargeablweight }}</td>
                                                                <td>{{ data.freight }}</td>
                                                                <td>{{ data.fscamount }}</td>
                                                                <td>{{ data.grandTotal }}</td>
                                                                <td><button class="btn btn-danger"
                                                                        @click="removerow(data.id)">Remove</button></td>
                                                            </tr>

                                                        </tbody>


                                                    </table>
                                                </div>

                                                <div>

                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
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
import $ from 'jquery';
export default {
    name: "AddInvoice",
    data() {
        return {
            showCustomerDropdown: false,
            customerdata: [],
            selectedid: [],
            invoice: {
                customer: '',
                billing_company: 'Akshar Cargo And Courier Services',
                bank_details: 'HDFC Bank(50200051105206)',
                gst_number: '',
                invoice_range: '',
                from_date: '',
                till_date: '',
                service: '',
                vendor: '',
                product: '',
                invoice_no: '',
                invoice_date: '',
                due_date: '',
                note_for_customer: '',
                number_of_awb: '',
                invoice_noer:'',
                invoice_dateer:'',
                due_dateer:''

            },
            rows: []



        }
    },
    mounted() {
        this.getinvoiceno();
        document.addEventListener("click", this.handleClickOutside);
    },
    beforeUnmount() {
        document.removeEventListener("click", this.handleClickOutside);
    },
    methods: {
        async getinvoiceno() {
            try {
                let result = await axios.get('inter-invoiceno');
                //   console.log(result.data.data)
                this.invoice.invoice_no = result.data.data;
            } catch (error) {
                console.log("Error is : ", error);
            }
        },
        onCustomerInput() {
            if (this.invoice.customer) {
                this.fetchcustomerdata(this.invoice.customer);
                this.showCustomerDropdown = true;
            }
            else {
                this.showCustomerDropdown = false;
            }
        },
        async fetchcustomerdata(query) {
            try {
                let result = await axios.get(`inter-customers/${query}`);
                this.customerdata = result.data.data || [];
                // console.log(result.data.data)
            }
            catch (error) {
                console.log(error)
            }
        },
        async selectCustomer(customer) {
            this.invoice.customer = customer.code + "-" + customer.name;
            this.invoice.gst_number = customer.gst_number;
            // end this
            this.showCustomerDropdown = false;
        },
        async searchdata() {
            try {
                let c_name = this.invoice.customer;
                let from_date = this.invoice.from_date;
                let till_date = this.invoice.till_date;

                let result = await axios.get(`inter-get-awb-details1/${c_name}/${from_date}/${till_date}`);
                if (result.data.status == true) {
                    this.invoice.number_of_awb = result.data.data.length
                    this.rows = result.data.data;
                }

            } catch (error) {
                console.log("Error is ", error)
            }
        },
        removerow(id) {
            const index = this.rows.findIndex(item => item.id === id);
            if (index !== -1) {
                this.rows.splice(index, 1);
            }
        },
        selectall(event) {
            if (event.target.checked) {
                this.selectedid = this.rows.map(data => data.id)
            }
            else {
                this.selectedid = [];
            }
        },
        async saveinvoicedata(){
            const { invoice_no, invoice_date, due_date } = this.invoice;
            const selectedid = this.selectedid;
            if(  invoice_no !== '' &&
                 invoice_date !== '' &&
                 due_date !== '' &&
                selectedid.length > 0){

                // let selectedid = this.selectedid;
                let selected_rows = this.rows.filter(row => selectedid.includes(row.id));
                let final_invoice = {
                    ...this.invoice,
                    awb_select: selected_rows
                };

                try{
                let result = await axios.post('inter-invoice/save',final_invoice,{
                    headers:{
                        "Content-Type":"application/json"
                    }
                });

                if(result.data.status == true){
                        this.notify(result.data.message)
                        setTimeout(() => {
                            this.$router.push('/allinvoice');
                        }, 1000);
                }
                }catch(error){
                    console.log("Error is ",error)
                }
            }
            else{
                if (invoice_no === '') this.invoice.invoice_noer = 'Invoice No is Required';
                if (invoice_date === '') this.invoice.invoice_dateer = 'Invoice Date is Required';
                if (due_date === '') this.invoice.due_dateer = 'Due Date is Required';
                if (selectedid.length === 0){
                     alert('Please select at least one row');
                }
            }

        },
        // message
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
        handleClickOutside(event) {
            const dropdown = this.$refs.customerDropdown;
            if (dropdown && !dropdown.contains(event.target)) {
                this.showCustomerDropdown = false;
            }

        }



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

input,
select {
    width: 150px
}

.form-group {
    display: flex;
    justify-content: space-between;
    padding: 10px 7px;
}

.form-group label {
    font-size: 12px !important;
    font-weight: 600;
}

.textareaclass {
    display: block !important;
}

.dimensiontable1 {
    width: 100% !important;
    margin-top: 0px !important;
}

.invoiceinput {
    width: 120px;
}

#dimensionTableBodymain td {
    white-space: nowrap;
}
.errorclass{
    color: red;
}
</style>
