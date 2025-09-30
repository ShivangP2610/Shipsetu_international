<template>
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Orders</h3>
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
                        <!-- <a href="#">Orders</a> -->
                        <router-link to="/orders">Orders</router-link>
                    </li>
                    <li class="separator">
                        <i class="icon-arrow-right"></i>
                    </li>
                    <li class="nav-item">
                        <!-- <a href="#">Add Order</a> -->
                        <router-link to="/addorder">Add Order</router-link>
                    </li>
                </ul>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">

                            <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
                                        href="#pills-home" role="tab" aria-controls="pills-home"
                                        aria-selected="true">Add Awb</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"
                                        href="#pills-profile" role="tab" aria-controls="pills-profile"
                                        aria-selected="false">Sales Billing</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="pills-contact-tab" data-bs-toggle="pill"
                                        href="#pills-contact" role="tab" aria-controls="pills-contact"
                                        aria-selected="false">Purchase Billing</a>
                                </li>
                            </ul>

                        </div>
                        <div class="card-body">
                            <div class="tab-content mt-2 mb-3" id="pills-tabContent">

                                <!-- airway tab -->
                                <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                                    aria-labelledby="pills-home-tab">
                                    <div class="row rowclass">

                                        <div class="col-md-6 col-lg-4 cardalign">
                                            <div class="cardalign1">
                                                <label class="mb-1"><b>Air Waybill Information</b></label>
                                                <div class="formalign">
                                                    <div class="col-md-6 form-group">
                                                        <label for="Awb">Awb Number</label>
                                                        <input type="text" class="form-control" readonly
                                                            v-model="this.airway.awbnumber" />
                                                    </div>
                                                    <div class="col-md-6 form-group position-relative" ref="customerDropdown">
                                                        <label for="customer">Customer</label>
                                                        <input type="text" class="form-control" id="customer"
                                                            placeholder="customer" v-model="this.airway.customer"
                                                            @input="onCustomerInput"
                                                            @keydown.down.prevent="highlightNext"
                                                            @keydown.up.prevent="highlightPrev"
                                                            @keydown.enter.prevent="selectHighlighted"

                                                            />
                                                        <!-- <div v-if="showCustomerDropdown"
                                                            class="dropdown-menu show w-100 "
                                                            style="max-height: 200px; overflow-y: auto;">
                                                            <button class="dropdown-item"
                                                                v-for="(customer, index) in this.customerdata"
                                                                :key="index" @click="selectCustomer(customer)">
                                                                {{ customer.code }} - {{ customer.name }}
                                                            </button>
                                                        </div> -->
                                                    </div>

                                                    <div v-if="showCustomerDropdown"
                                                            class="dropdown-menu show"
                                                            style="max-height: 200px;
                                                                overflow-y: auto;
                                                                width: 200px; left:170px; top:190px">
                                                            <button class="dropdown-item"

                                                                v-for="(customer, index) in this.customerdata"
                                                                :key="index"
                                                                :ref="el => setCustomerRef(el, index)"
                                                                :class="{ active: highlightedIndex === index }"
                                                                 @click="selectCustomer(customer)">
                                                                {{ customer.code }} - {{ customer.name }}
                                                            </button>
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="exampleFormControlSelect1">Company</label>
                                                        <select class="form-select" v-model="this.airway.company">
                                                            <option>{{ this.airway.company }}</option>

                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="exampleFormControlSelect1">Services</label>
                                                        <select class="form-select" v-model="this.airway.service"
                                                            @change="onServiceChange()">
                                                            <option value="">Select Service</option>
                                                            <option v-for="(service, index) in this.allservices"
                                                                :key="index" :value="service.service_name">
                                                                {{ service.service_country_name }}
                                                            </option>
                                                        </select>
                                                        <small class="text-danger" v-if="airway_errors.service">{{
                                                            airway_errors.service }}</small>

                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="Origin">Origin</label>
                                                        <input type="text" class="form-control" id="Origin"
                                                            v-model="this.airway.origin" />
                                                        <small class="text-danger" v-if="airway_errors.origin">{{
                                                            airway_errors.origin }}</small>
                                                    </div>
                                                    <div class="col-md-6 form-group position-relative" ref="destinationDropdown">
                                                        <label for="Destination">Destination</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.airway.destination"
                                                            @input="OnDestinationInput" placeholder="Destination"
                                                            ref="destinationInput"
                                                            @keydown.down.prevent="highlightNextDestination"
                                                            @keydown.up.prevent="highlightPrevDestination"
                                                            @keydown.enter.prevent="selectHighlightedDestination"
                                                            />
                                                        <small class="text-danger" v-if="airway_errors.destination">{{
                                                            airway_errors.destination }}</small>
                                                        <!-- <div v-if="showdestinationDropdown"
                                                            class="dropdown-menu show w-100"
                                                            style="max-height: 200px; overflow-y: auto;">
                                                            <button class="dropdown-item"
                                                                v-for="(destination, index) in this.destinationdata"
                                                                :key="index" @click="selectdestination(destination)">
                                                                {{ destination.country }}
                                                            </button>
                                                        </div> -->
                                                    </div>
                                                    <div v-if="showdestinationDropdown"
                                                            class="dropdown-menu show"
                                                            style="max-height: 200px; overflow-y: auto;
                                                                  width: 200px; left:170px; top:325px">
                                                            <button class="dropdown-item"

                                                                v-for="(destination, index) in this.destinationdata"
                                                                :key="index"
                                                                :ref="el => setDestinationRef(el, index)"
                                                                :class="{ active: highlightedIndex === index }"
                                                                @click="selectdestination(destination)">
                                                                {{ destination.country }}
                                                            </button>
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="prdtype">Product Type</label>
                                                        <select class="form-select" id="prdtype"
                                                            v-model="this.airway.prd_type">
                                                            <option value="">Select Type</option>
                                                            <option value="DOX-DOX">DOX-DOX</option>
                                                            <option value="NONDOX-NONDOX">NONDOX-NONDOX</option>
                                                            <option value="PAK-PAK">PAK-PAK</option>
                                                            <option value="PACKAGE-PACKAGE">PACKAGE-PACKAGE</option>
                                                            <option value="ENVELOPE-ENVELOPE">ENVELOPE-ENVELOPE</option>

                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="shipmenttype">Shipment Type</label>
                                                        <select class="form-select" v-model="this.airway.ship_type">
                                                            <option value="">Select Type</option>
                                                            <option value="DOX">DOX</option>
                                                            <option value="SPX">SPX</option>

                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="bookdate">Booking Date</label>
                                                        <input type="date" class="form-control" id="bookdate"
                                                            v-model="this.airway.bookingdate" />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="booktime">Booking Time</label>
                                                        <input type="time" class="form-control" id="booktime"
                                                            v-model="this.airway.bookingtime" />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group position-relative" ref="vendorDropdown">
                                                        <label for="vendor">Vendor</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.airway.vendor" placeholder="vendor"
                                                            @input="OnVendorInput"
                                                            @keydown.down.prevent="highlightNextVendor"
                                                            @keydown.up.prevent="highlightPrevVendor"
                                                            @keydown.enter.prevent="selectHighlightedVendor"
                                                            />
                                                        <small class="text-danger" v-if="airway_errors.vendor">{{
                                                            airway_errors.vendor }}</small>


                                                        <!-- <div v-if="showVendorDropdown" class="dropdown-menu show w-100"
                                                            style="max-height: 200px; overflow-y: auto;">
                                                            <button class="dropdown-item"
                                                                v-for="(vendor, index) in this.vendordata" :key="index"
                                                                @click="selectVendor(vendor)">
                                                                {{ vendor.vendor_name }}
                                                            </button>
                                                        </div> -->
                                                    </div>
                                                        <div v-if="showVendorDropdown" class="dropdown-menu show"
                                                            style="max-height: 200px; overflow-y: auto;
                                                                   width: 200px; left:15px; top:520px">
                                                            <button class="dropdown-item"
                                                                :class="{ active: highlightedIndex === index }"
                                                                v-for="(vendor, index) in this.vendordata" :key="index"
                                                                @click="selectVendor(vendor)">
                                                                {{ vendor.vendor_name }}
                                                            </button>
                                                        </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="forwardnumber">Forwarding Number</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.airway.forward_num"
                                                            placeholder="forwardnumber" />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="forwardnumber1">Forwarding Number 2</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.airway.forward_num2"
                                                            placeholder="forwardnumber1" />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="shipmentvalue">Shipment Value</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.airway.ship_value" readonly />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="currency">Currency</label>
                                                        <select class="form-select" v-model="this.airway.currency">
                                                            <option value="">select currency</option>
                                                            <option v-for="currency in this.allcurrency" :key="currency"
                                                                :value="currency.currency_name">
                                                                {{ currency.currency_name }}
                                                            </option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="invoicedate">Invoice Date</label>
                                                        <input type="date" class="form-control" id="invoicedate"
                                                            v-model="this.airway.invoicedate" />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="invoiceno">Invoice No</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.airway.invoice_no" placeholder="invoiceno"
                                                            readonly />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="Content">Content</label>
                                                        <textarea class="form-control" v-model="this.airway.content"
                                                            rows="3">
                                                        </textarea>
                                                        <small class="text-danger" v-if="airway_errors.content">{{
                                                            airway_errors.content }}</small>
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="remark">Remark</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.airway.remark" placeholder="remark" />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="paymethod">Payment Method</label>
                                                        <select class="form-select" v-model="this.airway.paymentmethod">
                                                            <option>{{ this.airway.paymentmethod }}</option>

                                                        </select>
                                                        <small class="text-danger" v-if="airway_errors.paymentmethod">{{
                                                            airway_errors.paymentmethod }}</small>
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="Originhub">Origin Hub</label>
                                                        <input type="text" class="form-control" id="Originhub"
                                                            v-model="this.airway.origin_hub" />
                                                        <small class="text-danger" v-if="airway_errors.origin_hub">{{
                                                            airway_errors.origin_hub }}</small>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="Destinationhub">Destination Hub</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.airway.destination_hub"
                                                            placeholder="Destinationhub" readonly />
                                                    </div>
                                                </div>
                                                <div class="formalignmain">
                                                    <div class="form-group">
                                                        <div class="d-flex">

                                                            <div class="col-md-6 form-check">
                                                                <input class="form-check-input" type="radio"
                                                                    name="flexRadioDefault" id="flexRadioDefault1"
                                                                    @click="shipmentowninvoice = true; shipmentinvoice = false" />
                                                                <label class="form-check-label" for="flexRadioDefault1">
                                                                    Own Invoice
                                                                </label>
                                                            </div>
                                                            <div class="col-md-6 form-check"
                                                                @click="shipmentinvoice = true; shipmentowninvoice = false">
                                                                <input class="form-check-input" type="radio"
                                                                    name="flexRadioDefault" id="flexRadioDefault2"
                                                                    checked />
                                                                <label class="form-check-label" for="flexRadioDefault2">
                                                                    Create Invoice
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-lg-4 cardalign">
                                            <div class="cardalign1">
                                                <label class="mb-1"><b>Shipper / Consignor</b></label>
                                                <div class="formalign">
                                                    <!-- <div class="col-md-6 form-group"> -->
                                                    <div class="col-md-6 form-group position-relative" ref="shipperDropdown">
                                                        <label for="shipper_company">Company</label>
                                                        <input type="text" class="form-control" @input="getshipperdata"
                                                            v-model="this.shipper.shipper_company"
                                                            placeholder="shipper_company"
                                                            @keydown.down.prevent="highlightNextShipper"
                                                            @keydown.up.prevent="highlightPrevShipper"
                                                            @keydown.enter.prevent="selectHighlightedShipper"
                                                            />

                                                        <!-- <div v-if="showShipperDropdown" class="dropdown-menu show w-100"
                                                            style="max-height: 200px; overflow-y: auto;">
                                                            <button class="dropdown-item"
                                                                v-for="(shipper, index) in this.shipperdata"
                                                                :key="index" @click="selectshipper(shipper)">
                                                                {{ shipper.shipper_company }}
                                                            </button>
                                                        </div> -->


                                                        <small class="text-danger"
                                                            v-if="shipper_errors.shipper_company">{{
                                                                shipper_errors.shipper_company }}</small>
                                                    </div>
                                                        <div v-if="showShipperDropdown" class="dropdown-menu show"
                                                            style="max-height: 200px; overflow-y: auto;
                                                                   width:200px; left:330px; top:190px">
                                                            <button class="dropdown-item"
                                                                :class="{ active: highlightedIndex === index }"
                                                                v-for="(shipper, index) in this.shipperdata"
                                                                :key="index" @click="selectshipper(shipper)">
                                                                {{ shipper.shipper_company }}
                                                            </button>
                                                        </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="shipper_name">Person Name</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.shipper.shipper_name"
                                                            placeholder="shipper_name" />
                                                        <small class="text-danger" v-if="shipper_errors.shipper_name">{{
                                                            shipper_errors.shipper_name }}</small>
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="shipper_address1">Address 1</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.shipper.shipper_address1"
                                                            placeholder="shipper_address1" />
                                                        <small class="text-danger"
                                                            v-if="shipper_errors.shipper_address1">{{
                                                                shipper_errors.shipper_address1 }}</small>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="shipper_address2">Address 2</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.shipper.shipper_address2"
                                                            placeholder="shipper_address2" />
                                                        <small class="text-danger"
                                                            v-if="shipper_errors.shipper_address2">{{
                                                                shipper_errors.shipper_address2 }}</small>
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="shipper_address3">Address 3</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.shipper.shipper_address3"
                                                            placeholder="shipper_address3" />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="shipper_zipcode">Post Zipcode</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.shipper.shipper_zipcode"
                                                            placeholder="shipper_zipcode" @input="getshipperpincode" />
                                                        <small class="text-danger"
                                                            v-if="shipper_errors.shipper_zipcode">{{
                                                                shipper_errors.shipper_zipcode }}</small>
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="shipper_city">City</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.shipper.shipper_city"
                                                            placeholder="shipper_city" />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="shipper_state">State Country</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.shipper.shipper_state"
                                                            placeholder="shipper_state" />
                                                        <small class="text-danger"
                                                            v-if="shipper_errors.shipper_state">{{
                                                                shipper_errors.shipper_state }}</small>
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="shipper_country">Country</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.shipper.shipper_country"
                                                            placeholder="shipper_country" />
                                                        <small class="text-danger"
                                                            v-if="shipper_errors.shipper_country">{{
                                                                shipper_errors.shipper_country }}</small>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="shipper_phone">Phone No</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.shipper.shipper_phoneno"
                                                            placeholder="shipper_phone" />
                                                        <small class="text-danger"
                                                            v-if="shipper_errors.shipper_phoneno">{{
                                                                shipper_errors.shipper_phoneno }}</small>
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="shipper_email">Email</label>
                                                        <input type="email" class="form-control"
                                                            v-model="this.shipper.shipper_email"
                                                            placeholder="shipper_email" />
                                                        <small class="text-danger"
                                                            v-if="shipper_errors.shipper_email">{{
                                                                shipper_errors.shipper_email }}</small>

                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="shipper_kyctype">KYC Type</label>
                                                        <select class="form-select"
                                                            v-model="this.shipper.shipper_kyctype">
                                                            <option value="">Select Kyc Type</option>
                                                            <option value="PASSPORT NUMBER">PASSPORT NUMBER</option>
                                                            <option value="VOTER ID">VOTER ID</option>
                                                            <option value="PAN NUMBER">PAN NUMBER</option>
                                                            <option value="AADHAAR NUMBER">AADHAAR NUMBER</option>
                                                            <option value="AUTHORIZATION LATTER">AUTHORIZATION LATTER
                                                            </option>
                                                            <option value="IEC CERTIFICATE">IEC CERTIFICATE</option>
                                                            <option value="OTHERS">OTHERS</option>
                                                            <option value="GSTIN(NORMAL)">GSTIN(NORMAL)</option>
                                                            <option value="DRIVING LICENCE">DRIVING LICENCE</option>
                                                        </select>
                                                        <small class="text-danger"
                                                            v-if="shipper_errors.shipper_kyctype">{{
                                                                shipper_errors.shipper_kyctype }}</small>
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="shipper_kycnumber">KYC Number</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.shipper.shipper_kycnumber"
                                                            placeholder="shipper_kycnumber" />
                                                        <small class="text-danger"
                                                            v-if="shipper_errors.shipper_kycnumber">{{
                                                                shipper_errors.shipper_kycnumber }}</small>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="shipper_kyctype">KYC Upload</label>
                                                        <input type="file" @change="shipperkycupload"
                                                            ref="shipper_kycupload">

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="dimensiontable">
                                                <label class="mb-1"><b>Weight And Dimensions</b></label>
                                                <div class="col-md-12 form-group">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered tabledataset">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th>Pcs</th>
                                                                    <th>Actual Weight</th>
                                                                    <th>Volumetric Weight</th>
                                                                    <th>Consigner Weight</th>
                                                                    <!-- <th>ADD Weight</th> -->
                                                                    <th>Chargeable Weight</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="dimensionTableBody">
                                                                <tr>
                                                                    <!--<td><input type="number" class="form-control"-->
                                                                    <!--        name="pcs" placeholder="pcs"-->
                                                                    <!--        v-model="this.dimension.pcsvalue"></td>-->
                                                                    <td>
                                                                                <!--<input type="number" class="form-control"-->
                                                                                <!--    name="pcs" placeholder="pcs"-->
                                                                                <!--    v-model.number="dimension.pcsvalue"-->
                                                                                <!--    min="1">-->
                                                                                 <input v-if="isEditMode" type="number" class="form-control"
                                                                                    name="pcs" placeholder="pcs"
                                                                                    v-model.number="dimension.pcsvalue"
                                                                                    min="1" readonly>

                                                                                <input v-else  type="number" class="form-control"
                                                                                    name="pcs" placeholder="pcs"
                                                                                    v-model.number="dimension.pcsvalue"
                                                                                    min="1">
                                                                    </td>
                                                                    <td><input type="number" class="form-control"
                                                                            name="act_value" :value="totalActualWeight"
                                                                            readonly>
                                                                    </td>
                                                                    <td><input type="number" class="form-control"
                                                                            name="vol_value" :value="totalVolWeight"
                                                                            readonly>
                                                                    </td>
                                                                    <td><input type="number" class="form-control"
                                                                            name="cons_val" placeholder="cons_val"
                                                                            readonly></td>
                                                                    <!-- <td><input type="number" class="form-control"
                                                                            name="add_weight" placeholder="add_weight">
                                                                    </td> -->
                                                                    <td><input type="number" class="form-control"
                                                                            name="charg_value" placeholder="charg_value"
                                                                            :value="totalCharWeight" readonly></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <div>

                                                    </div>
                                                </div>

                                            </div>

                                            <div class="dimensiontable1">
                                                <div class="col-md-12 form-group">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered tabledataset1">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th>Parcel No</th>
                                                                    <th>Box No</th>
                                                                    <th>Actual Weight</th>
                                                                    <th>L (cm)</th>
                                                                    <th>B (cm)</th>
                                                                    <th>H (cm)</th>
                                                                    <th>Volumetric Weight</th>
                                                                    <th>Chargeable Weight</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="dimensionTableBodymain">

                                                                <tr v-for="(item, index) in dimension.rows"
                                                                    :key="index">
                                                                    <td><input type="text" class="form-control"
                                                                            name="parcelno[]"
                                                                            :value="airwaybillno(index)" readonly>
                                                                    </td>
                                                                    <td><input type="number" class="form-control"
                                                                            name="boc_no[]" :value="srnofetch(index)"
                                                                            readonly>
                                                                    </td>
                                                                    <td><input type="number" class="form-control"
                                                                            name="act_weight[]" placeholder="act_weight"
                                                                            v-model="item.actualWeight"
                                                                            @input="syncToVendorRows()">
                                                                    </td>
                                                                    <td><input type="number" class="form-control"
                                                                            name="l_cm[]" placeholder="l_cm"
                                                                            v-model="item.l"
                                                                            @input="syncToVendorRows()"></td>
                                                                    <td><input type="number" class="form-control"
                                                                            name="b_cm[]" placeholder="b_cm"
                                                                            v-model="item.b"
                                                                            @input="syncToVendorRows()">
                                                                    </td>
                                                                    <td><input type="number" class="form-control"
                                                                            name="h_cm[]" placeholder="h_cm"
                                                                            v-model="item.h"
                                                                            @input="syncToVendorRows()">
                                                                    </td>
                                                                    <td><input type="number" class="form-control"
                                                                            name="volumetric[]"
                                                                            :value="calvolumetric(item)" readonly></td>
                                                                    <td><input type="number" class="form-control"
                                                                            name="chargeble[]"
                                                                            :value="calchargble(item)" readonly>
                                                                    </td>
                                                                    <td><button type="button" @click="removeData(index)"
                                                                            style="z-index: 1000; position: relative; background: #f25961; color: white;">
                                                                            Remove
                                                                        </button></td>

                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <button type="button"
                                                                            class="btn btn-primary btn-sm text-start text-nowrap"
                                                                            @click="adddimensionrow()">Add Row</button>
                                                                    </td>
                                                                </tr>



                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <div>

                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-md-6 col-lg-4 cardalign">
                                            <div class="cardalign1">
                                                <label class="mb-1"><b>Consignee / Receiver</b></label>
                                                <div class="formalign position-relative">
                                                   <div class="col-md-6 form-group position-relative" ref="receiverDropdown">
                                                        <label for="consignee_company">Company</label>
                                                        <input type="text" class="form-control" @input="getconsigneedata"
                                                            v-model="this.consignee.consignee_company"
                                                            placeholder="consignee_company"
                                                            @keydown.down.prevent="highlightNextConsignee"
                                                            @keydown.up.prevent="highlightPrevConsignee"
                                                            @keydown.enter.prevent="selectHighlightedConsignee" />
                                                        <small class="text-danger"
                                                            v-if="consignee_errors.consignee_company">{{
                                                                consignee_errors.consignee_company }}</small>
                                                    </div>

                                                     <div v-if="showConsigneeDropdown"
                                                        class="dropdown-menu show"
                                                        style="max-height: 200px; overflow-y: auto;
                                                                   width:200px; left:10px; top:70px">
                                                        <button class="dropdown-item"
                                                                :class="{ active: highlightedIndex === index }"
                                                                v-for="(consignee, index) in this.consigneedata"
                                                                :key="index"
                                                                @click="selectconsignee(consignee)">
                                                            {{ consignee.consignee_company }}
                                                        </button>
                                                    </div>

                                                    <div class="col-md-6 form-group">
                                                        <label for="consignee_name">Person Name</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.consignee.consignee_name"
                                                            placeholder="consignee_name" />
                                                        <small class="text-danger"
                                                            v-if="consignee_errors.consignee_name">{{
                                                                consignee_errors.consignee_name }}</small>
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="consignee_address1">Address 1</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.consignee.consignee_address1"
                                                            placeholder="consignee_address1" />
                                                        <small class="text-danger"
                                                            v-if="consignee_errors.consignee_address1">{{
                                                                consignee_errors.consignee_address1 }}</small>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="consignee_address2">Address 2</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.consignee.consignee_address2"
                                                            placeholder="consignee_address2" />
                                                        <small class="text-danger"
                                                            v-if="consignee_errors.consignee_address2">{{
                                                                consignee_errors.consignee_address2 }}</small>
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="consignee_address3">Address 3</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.consignee.consignee_address3"
                                                            placeholder="consignee_address3" />
                                                        <!--<small class="text-danger"-->
                                                        <!--    v-if="consignee_errors.consignee_address3">{{-->
                                                        <!--        consignee_errors.consignee_address3 }}</small>-->
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="shipper_zipcode">Post Zipcode</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.consignee.consignee_zipcode"
                                                            @input="getconsigneepincode"
                                                            placeholder="consignee_zipcode" />
                                                        <small class="text-danger"
                                                            v-if="consignee_errors.consignee_zipcode">{{
                                                                consignee_errors.consignee_zipcode }}</small>
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="consignee_city">City</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.consignee.consignee_city"
                                                            placeholder="consignee_city" />
                                                        <small class="text-danger"
                                                            v-if="consignee_errors.consignee_city">{{
                                                                consignee_errors.consignee_city }}</small>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="consignee_state">State Country</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.consignee.consignee_state"
                                                            placeholder="consignee_state" />

                                                        <!-- <small class="text-danger"
                                                            v-if="consignee_errors.consignee_state">{{
                                                                consignee_errors.consignee_state }}</small> -->
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="consignee_country">Country</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.consignee.consignee_country"
                                                            placeholder="consignee_country" />
                                                        <small class="text-danger"
                                                            v-if="consignee_errors.consignee_country">{{
                                                                consignee_errors.consignee_country }}</small>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="consignee_phoneno">Phone No</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text" id="basic-addon1">{{
                                                                this.callingnumber }}</span>
                                                            <input type="text" class="form-control"
                                                                placeholder="phone num"
                                                                v-model="this.consignee.consignee_phoneno" />
                                                            <small class="text-danger"
                                                                v-if="consignee_errors.consignee_phoneno">{{
                                                                    consignee_errors.consignee_phoneno }}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="consignee_email">Email</label>
                                                        <input type="email" class="form-control"
                                                            v-model="this.consignee.consignee_email"
                                                            placeholder="consignee_email" />
                                                        <small class="text-danger"
                                                            v-if="consignee_errors.consignee_email">{{
                                                                consignee_errors.consignee_email }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <!-- shipment own invoice -->
                                    <div class="row shipmentinvoice" v-if="shipmentowninvoice">
                                        <label class="mb-1 text-start"><b>Shipment own Invoice Details</b></label>
                                        <div class="col-md-12 col-lg-12 ">

                                        </div>
                                    </div>

                                    <!-- shipment invoic details -->
                                    <div class="row shipmentinvoice" v-if="shipmentinvoice">
                                        <label class="mb-1 text-start"><b>Shipment Invoice Details</b></label>
                                        <div class="shipmentinvoicedetails">

                                            <div class="form-group">
                                                <label for="invoice_Type">Invoice Type</label>
                                                <select class="form-select" id="invoice_Type"
                                                    v-model="this.shipmentinvoiceitemdata.invoice_type">
                                                    <option>Proforma Invoice</option>
                                                    <option>Commercial Invoice</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="invoice_cur">Currency</label>
                                                <select class="form-select"
                                                    v-model="this.shipmentinvoiceitemdata.invoce_currancy">
                                                    <option value="">select currency</option>
                                                    <option v-for="currency in this.allcurrency" :key="currency"
                                                        :value="currency.currency_name">
                                                        {{ currency.currency_name }}
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="invoice_incorterm">Incoterms</label>
                                                <select class="form-select"
                                                    v-model="this.shipmentinvoiceitemdata.incoterms">
                                                    <option>DDU</option>
                                                    <option>DDP</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="invoice_termsof">TermofInovice</label>
                                                <select class="form-select"
                                                    v-model="this.shipmentinvoiceitemdata.termofinvoice">
                                                    <option v-for="incom in this.allincomterms" :key="incom"
                                                        :value="incom.incoterms_name">
                                                        {{ incom.incoterms_name }}
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="invoice_noil">Noil</label>
                                                <select class="form-select" id="invoice_noil"
                                                    v-model="this.shipmentinvoiceitemdata.noil">
                                                    <option>Sales Of Goods</option>
                                                    <option>Personal Effects</option>
                                                    <option>Temporary</option>
                                                    <option>Commercial Sample</option>
                                                    <option>Gift</option>
                                                    <option>Return Shipments</option>
                                                    <option>Repair/Warranty</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- invoiceitem -->
                                        <label class="mb-1 text-start"><b>Shipment Invoice Items</b></label>

                                        <div class="table-responsive">
                                            <table class="table table-bordered tabledataset">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Box No</th>
                                                        <th>Sr No</th>
                                                        <th>Description</th>
                                                        <th>HSN Code</th>
                                                        <th>Unit Type</th>
                                                        <th>Quantity</th>
                                                        <th>Unit Weight</th>
                                                        <th>Unit Rates</th>
                                                        <th>Amount</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="invoiceitemdetails">
                                                    <tr v-for="(row, index) in shipmentinvoiceitem" :key="index">
                                                        <td>
                                                            <select class="form-control" v-model="row.boxno"
                                                                @change="updatesrno()">
                                                                <option value="">Select Box</option>
                                                                <option v-for="n in dimension.pcsvalue" :key="n"
                                                                    :value="'Box' + n">Box {{ n }}</option>
                                                            </select>
                                                        </td>
                                                        <td><input type="text" class="form-control" v-model="row.srno"
                                                                placeholder="srno" readonly></td>
                                                        <td>
                                                            <div class="position-relative" ref="InvoiceItemsDropdown">
                                                                <input type="text" class="form-control"
                                                                    v-model="row.description"
                                                                    @input="OnDescInput(index)"
                                                                    placeholder="descripation"
                                                                    @keydown.down.prevent="highlightNextDesc(index)"
                                                                    @keydown.up.prevent="highlightPrevDesc(index)"
                                                                    @keydown.enter.prevent="selectHighlightedDesc(index)"
                                                                    >
                                                                <div v-if="row.showDropdown"
                                                                    class="dropdown-menu show"
                                                                    style="max-height: 150px; max-width: 400px; overflow-y: auto;">
                                                                    <button class="dropdown-item"
                                                                        v-for="(descripation, dindex) in this.descriptiondata"
                                                                        :key="dindex"
                                                                        :ref="el => setDescRef(el, index, dindex)"
                                                                        :class="{ active: shipmentinvoiceitem[index].highlightedIndex === dindex }"
                                                                        @click="selectDescripation(descripation, index)">
                                                                        {{ descripation.product_name }}
                                                                    </button>
                                                                </div>

                                                            </div>
                                                        </td>
                                                        <td><input type="text" class="form-control"
                                                                v-model="row.hsncode" placeholder="hsncode"></td>
                                                        <td style="width:80px">

                                                            <select class="form-select" v-model="row.unittype">
                                                                <option value="PCS">PCS</option>
                                                                <option value="Bottle">Bottle</option>
                                                                <option value="Box">Box</option>
                                                                <option value="Carats">Carats</option>
                                                                <option value="Container">Container</option>
                                                                <option value="Dozen">Dozen</option>
                                                                <option value="Grams">Grams</option>
                                                                <option value="Gross">Gross</option>
                                                                <option value="KG">KG</option>
                                                                <option value="Nos">Nos</option>
                                                                <option value="Pair">Pair</option>
                                                                <option value="Pc">Pc</option>
                                                                <option value="Pkt">Pkt</option>
                                                                <option value="Sets">Sets</option>
                                                                <option value="Strip">Strip</option>

                                                            </select>

                                                        </td>
                                                        <td><input type="text" class="form-control"
                                                                v-model="row.quantity" placeholder="quantity"></td>
                                                        <td><input type="text" class="form-control"
                                                                v-model="row.unitweight" placeholder="unitweight"></td>
                                                        <td><input type="text" class="form-control"
                                                                v-model="row.unitrate" placeholder="unitrate"></td>
                                                        <td><input type="text" class="form-control"
                                                                :value="calrawamount(row)" placeholder="amount"
                                                                readonly></td>
                                                        <td><button type="button" class="btn btn-danger btn-sm"
                                                                @click="removerow(index)">Remove</button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="5"></td>
                                                        <td class="text-nowrap">Total Weight:</td>
                                                        <td><input type="text" class="form-control"
                                                                :value="invoicetotalweight" placeholder="total weight"
                                                                readonly></td>
                                                        <td class="text-nowrap">Total Amount:</td>
                                                        <td><input type="text" class="form-control"
                                                                :value="invoicetotalamount" placeholder="total amount"
                                                                readonly></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <button type="button"
                                                                class="btn btn-primary btn-sm text-start text-nowrap"
                                                                @click="addrow()">Add Row</button>
                                                        </td>
                                                        <td colspan="9"></td>

                                                    </tr>
                                                </tbody>
                                            </table>


                                        </div>
                                    </div>

                                    <div class="row justify-content-between align-items-center mt-5">

                                        <div class="col-auto">
                                            <button v-if="!this.airway_order_id" class="btn btn-success btn-sm me-2"
                                                @click="submitdata()">Submit</button>
                                            <button v-else class="btn btn-primary btn-sm me-2"
                                                @click="updateairwaydata()">Update</button>
                                            <button class="btn btn-danger btn-sm">Cancel</button>
                                        </div>


                                        <div class="col-auto">
                                            <button class="btn btn-primary btn-sm" @click="createapiorder()">Create Order</button>
                                        </div>
                                    </div>
                                </div>
                                <!-- airway tab end-->

                                <!-- selling tab -->
                                <div class="tab-pane fade " id="pills-profile" role="tabpanel"
                                    aria-labelledby="pills-profile-tab">
                                    <div class="row rowclass">
                                        <div class="col-md-6 col-lg-4 cardalign">
                                            <div class="cardalign1">
                                                <label class="mb-1"><b>Sales Billing</b></label>
                                                <div class="formalign">
                                                    <div class="col-md-6 form-group">
                                                        <label for="fright">Freight</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.salesbilling.salesdetil.fright" />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="frightperkg">Freight per KG</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.salesbilling.salesdetil.frightperkg" />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="searchcharge">Search Charge</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.salesbilling.salesdetil.serchcharge" />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="clearancecharges">Clearance Charges</label>
                                                        <input type="number" class="form-control"
                                                            @input="totalothercharge"
                                                            v-model="this.salesbilling.salesdetil.clrchrge" />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="extracharges">Extra Charges</label>
                                                        <input type="number" class="form-control"
                                                            @input="totalothercharge"
                                                            v-model="this.salesbilling.salesdetil.extracharge" />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="fumigationcertificate">Fumigation
                                                            Certificate</label>
                                                        <input type="number" class="form-control"
                                                            @input="totalothercharge"
                                                            v-model="this.salesbilling.salesdetil.fumichrge" />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="totalothercharges">Total Other Charges</label>
                                                        <input type="number" class="form-control" readonly
                                                            v-model="this.salesbilling.salesdetil.totalcharge" />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="adjustmentamount">Adjustment amount</label>
                                                        <input type="number" class="form-control"
                                                            @input="totalwithadjustamount"
                                                            v-model="this.salesbilling.salesdetil.adjustcharge" />

                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="fscper">FSC %</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.salesbilling.salesdetil.fscper" />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="fscamount">FSC Amount</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.salesbilling.salesdetil.fscamount" readonly />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="nontaxbleamount">Non-Taxable Amount</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.salesbilling.salesdetil.nontex" readonly />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="gst">GST (%) <input type="checkbox"
                                                                v-model="this.salesbilling.salesdetil.gst_checked"
                                                                style="margin-left: 20px;" /></label>
                                                        <input type="number" class="form-control" readonly
                                                            v-model="this.salesbilling.salesdetil.gst" />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="cgst">CGST</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.salesbilling.salesdetil.cgst" readonly />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="sgst">SGST</label>
                                                        <input type="number" class="form-control" readonly
                                                            v-model="this.salesbilling.salesdetil.sgst" />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="taxableamount">Taxable Amount</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.salesbilling.salesdetil.taxbleamount"
                                                            readonly />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="totalamount">Total Amount</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.salesbilling.salesdetil.totalamount"
                                                            readonly />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="discountper">Discount (IN Amount)</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.salesbilling.salesdetil.discountper" />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="discountamount">Discount Amount</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.salesbilling.salesdetil.discountamount"
                                                            readonly />
                                                    </div>
                                                </div>

                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="grandtotal"><b>Grand Total</b></label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.salesbilling.salesdetil.grandtotal"
                                                            readonly />
                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-md-6 col-lg-4 cardalign">
                                            <div class="cardalign1">
                                                <label class="mb-1"><b>Weight Details</b></label>
                                                <div class="formalign">
                                                    <div class="col-md-6 form-group">
                                                        <label for="pcs">Pcs</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.salesbilling.weightdetials.pcs" readonly />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="actualkweight">Actual Weight</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.salesbilling.weightdetials.actualweight"
                                                            readonly />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="volumetricweight">Volumetric Weight</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.salesbilling.weightdetials.volumetricweight"
                                                            readonly />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="consignerweight">Consigner Weight</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.salesbilling.weightdetials.consiweight"
                                                            readonly />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="chargeableweight">Chargeable Weight</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.salesbilling.weightdetials.chargeblweight"
                                                            readonly />
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="cardalign1 mt-3">
                                                <label class="mb-1"><b>Invoice Remarks</b></label>
                                                <div class="formalign">
                                                    <div class="col-md-12 form-group">
                                                        <label for="invoiceremark">Invoice Remark</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.salesbilling.invoiceremark.invoiceremark" />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-12 form-group">
                                                        <label for="invoiceremark1">Invoice Remark1</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.salesbilling.invoiceremark.invoiceremark1"
                                                            readonly />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-12 form-group">
                                                        <label for="invoiceremark2">Invoice Remark2</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.salesbilling.invoiceremark.invoiceremark2"
                                                            readonly />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-12 form-group">
                                                        <label for="invoiceremark3">Invoice Remark3</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.salesbilling.invoiceremark.invoiceremark3"
                                                            readonly />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-lg-4 cardalign">
                                            <div class="cardalign1">
                                                <label class="mb-1"><b>Initial Payment Details</b></label>
                                                <div class="formalign">
                                                    <div class="col-md-6 form-group">
                                                        <label for="paidamount">Paid Amount</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.salesbilling.paymentdetails.paidamount"
                                                            :readonly="isEditMode == !false" />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="balanceamount">Balance Amount</label>
                                                        <input v-if="isEditMode == false" type="number"
                                                            class="form-control"
                                                            v-model="this.salesbilling.paymentdetails.balanceamount" />
                                                        <input v-else type="number" class="form-control"
                                                            v-model="this.salesbilling.paymentdetails.remainamount"
                                                            readonly />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="invoicedate">Invoice Date</label>
                                                        <input type="date" class="form-control"
                                                            v-model="this.salesbilling.paymentdetails.invoicedate"
                                                            readonly />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="invoiceno">Invoice No</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.salesbilling.paymentdetails.invoiceno"
                                                            readonly />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="invoiceremark">Invoice Remark</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.salesbilling.paymentdetails.invoiceremark"
                                                            :readonly="isEditMode == !false" />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="creditdebitnote">Credit/Debit Note</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.salesbilling.paymentdetails.creditdebitnote"
                                                            :readonly="isEditMode == !false" />
                                                    </div>


                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="paymentdate">Payment Date</label>
                                                        <input type="date" class="form-control"
                                                            v-model="this.salesbilling.paymentdetails.paymentdate"
                                                            :readonly="isEditMode == !false" />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="paymode">Pay Mode</label>
                                                        <select class="form-control"
                                                            v-model="salesbilling.paymentdetails.paymode"
                                                            :disabled="isEditMode == !false">
                                                            <option value="">Select Payment Mode</option>
                                                            <option value="Cash">Cash</option>
                                                            <option value="UPI">UPI</option>
                                                            <option value="Cheque">Cheque</option>
                                                            <option value="Bank Transfer">Bank Transfer</option>
                                                        </select>
                                                    </div>

                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-12 form-group">
                                                        <label for="paydetails">Payment Details</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.salesbilling.paymentdetails.paydetails"
                                                            :readonly="isEditMode == !false" />
                                                    </div>

                                                </div>


                                                <div class="mb-2">
                                                    <button class="btn btn-primary btn-sm me-2"
                                                        v-if="isEditMode && this.salespaid.balance_amount != 0"
                                                        @click="openPaymentModal">Add payment</button>
                                                    <button class="btn btn-primary btn-sm me-2" v-if="isEditMode"
                                                        @click="openpaymentdetails">See Payment Details</button>
                                                </div>

                                                <!-- Payment Modal -->
                                                <div class="modal fade" id="paymentModal" tabindex="-1"
                                                    aria-labelledby="paymentModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">

                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="paymentModalLabel">Submit
                                                                    Payment</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>

                                                            <div class="modal-body">
                                                                <div class="formalign">
                                                                    <div class="col-md-6 form-group">
                                                                        <label for="paidamount">Paid Amount</label>
                                                                        <input type="number" class="form-control"
                                                                            v-model="this.salespaid.paid_amount" />
                                                                        <small class="text-danger"
                                                                            v-if="salesspaiderrors.paid_amount">{{
                                                                                salesspaiderrors.paid_amount }}
                                                                        </small>

                                                                    </div>
                                                                    <div class="col-md-6 form-group">
                                                                        <label for="balanceamount">Balance
                                                                            Amount</label>
                                                                        <input type="number" class="form-control"
                                                                            v-model="this.salespaid.balance_amount"
                                                                            readonly />
                                                                    </div>
                                                                </div>
                                                                <div class="formalign formalignmain">
                                                                    <div class="col-md-6 form-group">
                                                                        <label for="invoicedate">Invoice Date</label>
                                                                        <input type="date" class="form-control" readonly
                                                                            v-model="this.salespaid.invoice_date" />
                                                                    </div>
                                                                    <div class="col-md-6 form-group">
                                                                        <label for="invoiceno">Invoice No</label>
                                                                        <input type="text" class="form-control" readonly
                                                                            v-model="this.salespaid.invoice_no" />
                                                                    </div>
                                                                </div>
                                                                <div class="formalign formalignmain">
                                                                    <div class="col-md-6 form-group">
                                                                        <label for="paymentdate">Payment Date</label>
                                                                        <input type="date" class="form-control"
                                                                            v-model="this.salespaid.payment_date" />
                                                                        <small class="text-danger"
                                                                            v-if="salesspaiderrors.payment_date">{{
                                                                                salesspaiderrors.payment_date }}
                                                                        </small>
                                                                    </div>
                                                                    <div class="col-md-6 form-group">
                                                                        <label for="paymode">Pay Mode</label>
                                                                        <select class="form-control"
                                                                            v-model="this.salespaid.payment_mode">
                                                                            <option value="">Select Payment Mode
                                                                            </option>
                                                                            <option value="Cash">Cash</option>
                                                                            <option value="UPI">UPI</option>
                                                                            <option value="Cheque">Cheque</option>
                                                                            <option value="Bank Transfer">Bank Transfer
                                                                            </option>
                                                                        </select>
                                                                        <small class="text-danger"
                                                                            v-if="salesspaiderrors.payment_mode">{{
                                                                                salesspaiderrors.payment_mode }}
                                                                        </small>
                                                                    </div>

                                                                </div>
                                                                <div class="formalign formalignmain">
                                                                    <div class="col-md-12 form-group">
                                                                        <label for="paydetails">Payment Details</label>
                                                                        <input type="text" class="form-control"
                                                                            v-model="this.salespaid.payment_desc" />

                                                                    </div>

                                                                </div>
                                                            </div>

                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-primary"
                                                                    @click="sallingsubmitdata()">Save changes</button>

                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal"
                                                                    aria-label="Close">Close</button>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- payment detials model -->
                                                <div class="modal fade" id="paymentModalDetails" tabindex="-1"
                                                    aria-labelledby="paymentModalDetailsLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content">

                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="paymentModalDetailsLabel">
                                                                    Payment Details
                                                                </h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>

                                                            <div class="modal-body">
                                                                <table
                                                                    class="table table-bordered table-striped table1">
                                                                    <thead>
                                                                                                                                                <tr>
                                                                            <th colspan="6" class="text-end fw-bold">
                                                                                Total Collectible Amount</th>
                                                                            <th class="fw-bold">
                                                                                ₹{{ totalPaidAmount }}
                                                                            </th>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Sr No</th>
                                                                            <th>Invoice No</th>
                                                                            <th>Invoice Date</th>
                                                                            <th>Payment Date</th>
                                                                            <th>Payment Mode</th>
                                                                            <th>Payment Detials</th>
                                                                            <th>Paid Amount</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr v-for="(item, index) in salespaidmain"
                                                                            :key="item.id">
                                                                            <td>{{ index + 1 }}</td>
                                                                            <td>{{ item.invoice_no }}</td>
                                                                            <td>{{ item.invoice_date }}</td>
                                                                            <td>{{ item.payment_date }}</td>
                                                                            <td>{{ item.payment_mode }}</td>
                                                                            <td>{{ item.payment_details }}</td>
                                                                            <td>{{ item.paid_amount }}</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal"
                                                                    aria-label="Close">Close</button>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>

                                            </div>




                                            <div class="mt-5" style="margin-top: 150px !important;">
                                                <button class="btn btn-primary btn-sm me-2"
                                                    @click="submitdatasalling()">Submit Billing</button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <!-- selling tab end -->

                                <!-- purchase billing -->
                                <div class="tab-pane fade" id="pills-contact" role="tabpanel"
                                    aria-labelledby="pills-contact-tab">
                                    <div class="row rowclass">
                                        <div class="col-md-6 col-lg-5 cardalign">
                                            <div class="cardalign1">
                                                <label class="mb-1"><b>Purchase Billing</b></label>
                                                <div class="formalign">
                                                    <div class="col-md-6 form-group">
                                                        <label for="company">Company</label>
                                                        <select class="form-select"
                                                            v-model="this.purchasebilling.purchase.company" disabled>
                                                            <option>{{ this.purchasebilling.purchase.company }}</option>

                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="currency">Currency</label>
                                                        <select class="form-select"
                                                            v-model="this.purchasebilling.purchase.currency" disabled>
                                                            <option>{{ this.purchasebilling.purchase.currency }}
                                                            </option>

                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="gsttype">GST Type</label>
                                                        <select class="form-select"
                                                            v-model="this.purchasebilling.purchase.gsttype" disabled>
                                                            <option>{{ this.purchasebilling.purchase.gsttype }}</option>

                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="gstapplicable">GST Applicable</label><br>
                                                        <input type="checkbox"
                                                            v-model="this.purchasebilling.purchase.gst_checked" />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="fright">Freight</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.purchasebilling.purchase.fright" readonly/>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="frightperkg">Freight per KG</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.purchasebilling.purchase.frightperkg" readonly/>
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="searchcharge">Search Charge</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.purchasebilling.purchase.serchcharge" readonly/>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="clearancecharges">Clearance Charges</label>
                                                        <input type="number" class="form-control"
                                                            @input="totalotherchargepurchase"
                                                            v-model="this.purchasebilling.purchase.clrchrge" readonly/>
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="extracharges">Extra Charges</label>
                                                        <input type="number" class="form-control"
                                                            @input="totalotherchargepurchase"
                                                            v-model="this.purchasebilling.purchase.extracharge" readonly/>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="fumigationcertificate">Fumigation
                                                            Certificate</label>
                                                        <input type="number" class="form-control"
                                                            @input="totalotherchargepurchase"
                                                            v-model="this.purchasebilling.purchase.fumigationcharge" readonly/>
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="totalothercharges">Total Other Charges</label>
                                                        <input type="number" class="form-control" readonly
                                                            v-model="this.purchasebilling.purchase.totalothercharge" />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="adjustmentamount">Adjustment amount</label>
                                                        <input type="number" class="form-control"
                                                            @input="totalotherchargepurchaseadjust"
                                                            v-model="this.purchasebilling.purchase.adjustcharge" readonly/>

                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="fscper">FSC %</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.purchasebilling.purchase.fscper" readonly/>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="fscamount">FSC Amount</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.purchasebilling.purchase.fscamount"
                                                            readonly />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="nontaxbleamount">Non-Taxable Amount</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.purchasebilling.purchase.nontaxable"
                                                            readonly />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="gst">GST (%)</label>
                                                        <input type="number" class="form-control" readonly
                                                            v-model="this.purchasebilling.purchase.gst" />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="cgst">CGST</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.purchasebilling.purchase.cgst" readonly />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="sgst">SGST</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.purchasebilling.purchase.sgst" readonly />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="taxableamount">Taxable Amount</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.purchasebilling.purchase.taxableamount"
                                                            readonly />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="totalamount">Total Amount</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.purchasebilling.purchase.totalamount"
                                                            readonly />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="discountper">Discount (IN %)</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.purchasebilling.purchase.discountper" readonly/>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="discountamount">Discount Amount</label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.purchasebilling.purchase.discountamount"
                                                            readonly />
                                                    </div>
                                                </div>

                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="grandtotal"><b>Grand Total</b></label>
                                                        <input type="number" class="form-control"
                                                            v-model="this.purchasebilling.purchase.grandtotalpurchase"
                                                            readonly />
                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-md-6 col-lg-7 cardalign">
                                            <div class="cardalign1">
                                                <label class="mb-1"><b>Vendor Details</b></label>
                                                <div class="formalign">
                                                    <div class="col-md-6 form-group">
                                                        <label for="product">Product</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.vendor.product" readonly />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="service">Service</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.vendor.services" readonly />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="vendor">Vendor</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.vendor.vendorname" readonly />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="originzone">Origin Zone</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.vendor.originzone" readonly />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="destinationzone">Destination Zone</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.vendor.destinationzone"
                                                            readonly />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="pcs">Pcs</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.vendor.pcs" readonly />
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="cardalign1 mt-3">
                                                <label class="mb-1"><b>Vendor Details</b></label>
                                                <div class="dimensiontable2">
                                                    <div class="col-md-12 form-group">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered tabledataset1">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th>Actual Weight</th>
                                                                        <th>L (cm)</th>
                                                                        <th>B (cm)</th>
                                                                        <th>H (cm)</th>
                                                                        <th>Volumetric Weight</th>
                                                                        <th>Chargeable Weight</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="dimensionTableBodymainpurchase">

                                                                    <tr v-for="(item, index) in purchasebilling.weightdata.rows"
                                                                        :key="index">
                                                                        <td><input type="number" class="form-control"
                                                                                name="act_weight[]"
                                                                                placeholder="act_weight"
                                                                                v-model="item.actualWeight" readonly>
                                                                        </td>
                                                                        <td><input type="number" class="form-control"
                                                                                name="l_cm[]" placeholder="l_cm"
                                                                                v-model="item.l" readonly></td>
                                                                        <td><input type="number" class="form-control"
                                                                                name="b_cm[]" placeholder="b_cm"
                                                                                v-model="item.b" readonly>
                                                                        </td>
                                                                        <td><input type="number" class="form-control"
                                                                                name="h_cm[]" placeholder="h_cm"
                                                                                v-model="item.h" readonly>
                                                                        </td>
                                                                        <td><input type="number" class="form-control"
                                                                                name="volumetric[]"
                                                                                :value="calvolumetric(item)" readonly>
                                                                        </td>
                                                                        <td><input type="number" class="form-control"
                                                                                name="chargeble[]"
                                                                                :value="calchargble(item)" readonly>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div>

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="formalign">
                                                    <div class="col-md-4 form-group">
                                                        <label for="actualweight">Actual Weight</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.weightdata.actualweight"
                                                            readonly />
                                                    </div>
                                                    <div class="col-md-4 form-group">
                                                        <label for="cftid">CFT Id</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.weightdata.cft_id" readonly />
                                                    </div>
                                                    <div class="col-md-4 form-group">
                                                        <label for="cftvalue">CFT Value</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.weightdata.cft_value"
                                                            readonly />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-4 form-group">
                                                        <label for="contractid">Contract Id</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.weightdata.contract_id"
                                                            readonly />
                                                    </div>
                                                    <div class="col-md-4 form-group">
                                                        <label for="tat">Tat</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.weightdata.tat" readonly />
                                                    </div>
                                                    <div class="col-md-4 form-group">
                                                        <label for="volweight">Volumetric Weight</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.weightdata.volumetric_weight"
                                                            readonly />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-4 form-group">
                                                        <label for="chargweight">Chargeable Weight</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.weightdata.chargeble_weight"
                                                            readonly />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="cardalign1 mt-3">
                                                <label class="mb-1"><b>Vendor Invoice</b></label>
                                                <div class="formalign">
                                                    <div class="col-md-6 form-group">
                                                        <label for="vendorremark">Vendor Remark</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.vendorremark.vendorremark" />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="invoiceremark">Invoice Remark</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.vendorremark.invoiceremark" />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="vendorremark1">Vendor Remark1</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.vendorremark.vendorremark1" />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="invoiceremark1">Invoice Remark1</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.vendorremark.invoiceremark1"
                                                            readonly />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="vendorremark2">Vendor Remark2</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.vendorremark.vendorremark2" />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="invoiceremark2">Invoice Remark2</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.vendorremark.invoiceremark2"
                                                            readonly />
                                                    </div>
                                                </div>
                                                <div class="formalign formalignmain">
                                                    <div class="col-md-6 form-group">
                                                        <label for="vendorremark3">Vendor Remark3</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.vendorremark.vendorremark3" />
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="invoiceremark3">Invoice Remark3</label>
                                                        <input type="text" class="form-control"
                                                            v-model="this.purchasebilling.vendorremark.invoiceremark3"
                                                            readonly />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-5">
                                                <button class="btn btn-primary btn-sm me-2"
                                                    @click="submitdatapurchase()">Submit Purchase</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- purchase billing end  -->

                            </div>
                        </div>
                        <!-- <div class="card-action">
                            <button class="btn btn-success" @click="submitdata()">Submit</button>
                            <button class="btn btn-danger">Cancel</button>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';
// import Select2 from 'vue3-select2-component';
import orderdata from '../utily/orderdata';
import salespaiddata from '../utily/salespaiddata';
import getsalespaid from '../utily/getsalespaid';


export default {
    name: "AddorderComp",
    // components: {Select2},
    data() {
        const today = new Date();
        const currentDate = today.toISOString().slice(0, 10);
        const currentTime = today.toTimeString().slice(0, 5);

        return {
            descRefs: {},
            customerRefs: {},
            destinationRefs:{},
            highlightedIndex: -1,   // shivang 05-08-2025
            shipmentowninvoice: false,
            shipmentinvoice: true,
            showCustomerDropdown: false,
            customerdata: [],
            showdestinationDropdown: false,
            destinationdata: [],
            descriptiondata: [],
            showVendorDropdown: false,
            vendordata: [],
            allservices: [],
            allcurrency: [],
            allincomterms: [],
            airway_order_id: '',
            callingnumber: '',
            isEditMode: false,     // for edit
            shipperdata: [],
            showShipperDropdown: false,
            showConsigneeDropdown: false,
            airway: {
                awbnumber: "",
                customer: '',
                company: '',
                service: '',
                origin: '',
                destination: '',
                prd_type: '',
                ship_type: '',
                bookingdate: currentDate,
                bookingtime: currentTime,
                vendor: '',
                forward_num: '',
                forward_num2: '',
                ship_value: '',
                currency: '',
                invoicedate: currentDate,
                invoice_no: '',
                content: '',
                remark: '',
                paymentmethod: '',
                origin_hub: '',
                destination_hub: '',
                pickup_id:''

            },
            dimension: {
                pcsvalue: '',
                actual_weight: '',
                volumetric_weight: '',
                consigner_weight: '',
                chargeble_weight: '',
                rows: []
            },
            shipmentinvoiceitem: [
                { boxno: '', srno: '', description: '', hsncode: '', unittype: 'PCS', quantity: '', unitweight: '', unitrate: '', amount: '', showDropdown: false }
            ],
            shipmentinvoiceitemdata: {
                invoce_currancy: 'INR',
                invoice_type: 'Proforma Invoice',
                incoterms: 'DDU',
                termofinvoice: 'C/F',
                noil: 'Personal Effects',
            },
            shipper: {
                shipper_company: '',
                shipper_name: '',
                shipper_address1: '',
                shipper_address2: '',
                shipper_address3: '',
                shipper_zipcode: '',
                shipper_city: '',
                shipper_state: '',
                shipper_country: '',
                shipper_phoneno: '',
                shipper_email: '',
                shipper_kyctype: '',
                shipper_kycnumber: '',
                shipper_kycupload: {},
            },
            consignee: {
                consignee_company: '',
                consignee_name: '',
                consignee_address1: '',
                consignee_address2: '',
                consignee_address3: '',
                consignee_zipcode: '',
                consignee_city: '',
                consignee_state: '',
                consignee_country: '',
                consignee_phoneno: '',
                consignee_email: '',
            },
            // for sales billing tab
            salesbilling: {
                salesdetil: {
                    fright: '',
                    frightperkg: '',
                    serchcharge: '',
                    clrchrge: '',
                    extracharge: '',
                    fumichrge: '',
                    totalcharge: '',
                    adjustcharge: '',
                    fscper: '',
                    fscamount: '',
                    nontex: '',
                    gst: '18',
                    cgst: '9',
                    sgst: '9',
                    taxbleamount: '',
                    totalamount: '',
                    discountper: '',
                    discountamount: '',
                    grandtotal: '',
                    gst_checked: false

                },
                weightdetials: {
                    pcs: '',
                    actualweight: '',
                    volumetricweight: '',
                    consiweight: '',
                    chargeblweight: ''
                },
                paymentdetails: {
                    paidamount: '',
                    balanceamount: '',
                    invoicedate: '',
                    invoiceno: '',
                    invoiceremark: '',
                    creditdebitnote: '',
                    remainamount: '',
                    paymentdate: '',     // shivang 02-07-2025
                    paymode: '',         // shivang 02-07-2025
                    paydetails: ''   // shivang 02-07-2025
                },
                invoiceremark: {
                    invoiceremark: '',
                    invoiceremark1: '',
                    invoiceremark2: '',
                    invoiceremark3: ''
                }
            },
            // for purchase billing
            purchasebilling: {
                purchase: {
                    company: 'Akshar Cargo',
                    currency: 'INR',
                    gsttype: 'GST',
                    gstapplicable: '',
                    fright: '',
                    frightperkg: '',
                    searchcharge: '',
                    clrchrge: '',
                    extracharge: '',
                    fumigationcharge: '',
                    totalothercharge: '',
                    adjustcharge: '',
                    fscper: '',
                    fscamount: '',
                    nontaxable: '',
                    gst: '18',
                    cgst: '9',
                    sgst: '9',
                    taxableamount: '',
                    totalamount: '',
                    discountper: '',
                    discountamount: '',
                    grandtotalpurchase: '',
                    gst_checked: false

                },
                vendor: {
                    product: '',
                    services: '',
                    vendorname: '',
                    originzone: '',
                    destinationzone: '',
                    pcs: ''
                },
                weightdata: {
                    rows: [],
                    actualweight: '',
                    cft_id: '1',
                    cft_value: '1',
                    contract_id: '',
                    tat: '',
                    volumetric_weight: '',
                    chargeble_weight: ''
                },
                vendorremark: {
                    vendorremark: '',
                    vendorremark1: '',
                    vendorremark2: '',
                    vendorremark3: '',
                    invoiceremark: '',
                    invoiceremark1: '',
                    invoiceremark2: '',
                    invoiceremark3: ''
                }
            },
            //eroors
            //airway errors
            airway_errors: {
                origin: '',
                destination: '',
                paymentmethod: '',
                content: '',
                vendor: '',
                origin_hub: '',
                service: ''

            },
            shipper_errors: {
                shipper_company: '',
                shipper_name: '',
                shipper_address1: '',
                shipper_address2: '',
                shipper_zipcode: '',
                shipper_city: '',
                shipper_state: '',
                shipper_country: '',
                shipper_phoneno: '',
                shipper_email: '',
                shipper_kycnumber: '',
                shipper_kyctype: ''


            },
            consignee_errors: {
                consignee_address1: '',
                consignee_address2: '',
                consignee_city: '',
                consignee_company: '',
                consignee_country: '',
                consignee_email: '',
                consignee_phoneno: '',
                consignee_state: '',
                consignee_zipcode: '',

            },
            // paid salesdata
            salespaid: {
                book_id: '',
                salesbilling_id: '',
                total_amount: 0,
                paid_amount: 0,
                balance_amount: 0,
                invoice_date: '',
                invoice_no: '',
                payment_date: '',
                payment_mode: '',
                payment_desc: '',
                remainamount: ''

            },
            salesspaiderrors: {
                paid_amount: 0,
                payment_date: '',
                payment_mode: '',
            },
            salespaidmain: []


        }
    },
    watch: {
        'dimension.pcsvalue': {

            immediate: true,
            handler(newVal) {
                if (this.isEditMode) { return };
                this.dimension.rows = Array.from({ length: newVal }, () => ({
                    actualWeight: 0,
                    l: 0,
                    b: 0,
                    h: 0,
                    volumetricWeight: 0,
                    chargebleWeight: 0,
                    parcelno: '',
                    boxno: '',
                }));

                // purchase tab
                this.purchasebilling.weightdata.rows = Array.from({ length: newVal }, () => ({
                    actualWeight: 0,
                    l: 0,
                    b: 0,
                    h: 0,
                    volumetricWeight: 0,
                    chargebleWeight: 0,
                }));



                this.salesbilling.weightdetials.pcs = newVal;
                this.purchasebilling.vendor.pcs = newVal;

            }
        },

        invoicetotalamount(newVal) {
            this.airway.ship_value = newVal;
        },
        'shipmentinvoiceitemdata.invoce_currancy': {
            immediate: true,
            handler(newVal) {
                this.airway.currency = newVal;
            }
        },
        'shipmentinvoiceitem': {
            handler(val) {
                this.airway.content = val
                    .map(item => item.description)
                    .filter(desc => desc && desc.trim() !== '')
                    .join(', ');
            },
            deep: true,
            immediate: true
        },
        'airway.service': {
            immediate: true,
            handler(event) {
                this.purchasebilling.vendor.services = event
            }
        },
        'airway.prd_type': {
            immediate: true,
            handler(event) {
                this.purchasebilling.vendor.product = event
            }
        },
        // salling tab
        'salesbilling.salesdetil.fright': {
            immediate: true,
            handler(event) {
                let amount = parseFloat(event) || 0;
                let totlacharge = parseFloat(this.salesbilling.salesdetil.totalcharge) || 0;
                let adjustamount = parseFloat(this.salesbilling.salesdetil.adjustcharge) || 0;
                let fsc = parseFloat(this.salesbilling.salesdetil.fscamount) || 0;

                let nontax = amount + totlacharge + adjustamount + fsc;
                this.salesbilling.salesdetil.nontex = nontax.toFixed(2);

                let taxableamount = parseFloat(this.salesbilling.salesdetil.taxbleamount) || 0;

                let totalamount = taxableamount + nontax;
                this.salesbilling.salesdetil.totalamount = totalamount.toFixed(2);

                let discountamount = parseFloat(this.salesbilling.salesdetil.discountamount) || 0;
                let grandtotal = totalamount - discountamount;

                // shivang 02-07-2025
                grandtotal = Math.ceil(grandtotal);
                this.salesbilling.salesdetil.grandtotal = grandtotal.toFixed(2);
                this.salesbilling.paymentdetails.balanceamount = grandtotal.toFixed(2);
            }
        },
        'salesbilling.salesdetil.fscper': {
            immediate: true,
            handler(event) {
                let amount = parseFloat(event) || 0;
                let freight = parseFloat(this.salesbilling.salesdetil.fright) || 0;
                let totlacharge = parseFloat(this.salesbilling.salesdetil.totalcharge) || 0;
                let adjustamount = parseFloat(this.salesbilling.salesdetil.adjustcharge) || 0;

                let nontax = freight + totlacharge + adjustamount;
                let fscamount = (nontax * amount) / 100;

                this.salesbilling.salesdetil.fscamount = fscamount.toFixed(2);

                let total = nontax + fscamount;
                this.salesbilling.salesdetil.nontex = total.toFixed(2);

                let taxable = parseFloat(this.salesbilling.salesdetil.taxbleamount) || 0;
                let totalamount = total + taxable;
                this.salesbilling.salesdetil.totalamount = totalamount.toFixed(2);

                let discountamount = parseFloat(this.salesbilling.salesdetil.discountamount) || 0;
                let grandtotal = totalamount - discountamount;

                // shivang 02-07-2025
                grandtotal = Math.ceil(grandtotal);
                this.salesbilling.salesdetil.grandtotal = grandtotal.toFixed(2);
                this.salesbilling.paymentdetails.balanceamount = grandtotal.toFixed(2);
            }

        },
        // 'salesbilling.salesdetil.discountper': {
        //     immediate: true,
        //     handler(event) {
        //         let totalamount = parseFloat(this.salesbilling.salesdetil.totalamount) || 0;
        //         let discountamount = (totalamount * event) / 100;
        //         this.salesbilling.salesdetil.discountamount = discountamount.toFixed(2);

        //         let grandtotal = totalamount - discountamount;

        //         // shivang 02-07-2025
        //         grandtotal = Math.ceil(grandtotal);
        //         this.salesbilling.salesdetil.grandtotal = grandtotal.toFixed(2);
        //         this.salesbilling.paymentdetails.balanceamount = grandtotal.toFixed(2);
        //     }
        // },

        //shivang 02-07-2025 percantage to amount
        'salesbilling.salesdetil.discountper': {
            immediate: true,
            handler(event) {
                let totalamount = parseFloat(this.salesbilling.salesdetil.totalamount) || 0;
                let discountamount = event;
                this.salesbilling.salesdetil.discountamount = discountamount;

                let grandtotal = totalamount - discountamount;

                // shivang 02-07-2025
                grandtotal = Math.ceil(grandtotal);
                this.salesbilling.salesdetil.grandtotal = grandtotal.toFixed(2);
                this.salesbilling.paymentdetails.balanceamount = grandtotal.toFixed(2);
            }
        },

        'salesbilling.salesdetil.gst_checked': {
            immediate: true,
            handler(event) {
                if (event == true) {
                    let gst = parseFloat(this.salesbilling.salesdetil.gst) || 0;
                    let nontax = parseFloat(this.salesbilling.salesdetil.nontex) || 0;

                    let amount = (nontax * gst) / 100;
                    this.salesbilling.salesdetil.taxbleamount = amount.toFixed(2);

                    let totalamount = nontax + amount;
                    this.salesbilling.salesdetil.totalamount = totalamount.toFixed(2);

                    let discountamount = this.salesbilling.salesdetil.discountamount;
                    let grandtotal = totalamount - discountamount;

                    // shivang 02-07-2025
                    grandtotal = Math.ceil(grandtotal);
                    this.salesbilling.salesdetil.grandtotal = grandtotal.toFixed(2);
                    this.salesbilling.paymentdetails.balanceamount = grandtotal.toFixed(2);


                } else {
                    let freight = parseFloat(this.salesbilling.salesdetil.fright) || 0;
                    let totalcharge = parseFloat(this.salesbilling.salesdetil.totalcharge) || 0;
                    let adjustamount = parseFloat(this.salesbilling.salesdetil.adjustcharge) || 0;
                    let fscamount = parseFloat(this.salesbilling.salesdetil.fscamount) || 0;

                    let total = freight + totalcharge + adjustamount + fscamount;
                    this.salesbilling.salesdetil.nontex = total.toFixed(2);

                    this.salesbilling.salesdetil.taxbleamount = 0;
                    let taxable = 0;
                    let totalamount = total + taxable;
                    this.salesbilling.salesdetil.totalamount = totalamount.toFixed(2);

                    let discountamount = parseFloat(this.salesbilling.salesdetil.discountamount) || 0;
                    let grandtotal = totalamount - discountamount;

                    // shivang 02-07-2025
                    grandtotal = Math.ceil(grandtotal);
                    this.salesbilling.salesdetil.grandtotal = grandtotal.toFixed(2);
                    this.salesbilling.paymentdetails.balanceamount = grandtotal.toFixed(2);

                }
            }
        },
        // shivang 26-05-2025  change 02-7-2025 shivang
        'salesbilling.paymentdetails.paidamount': {
            immediate: true,
            handler(event) {
                let grandtotal = parseFloat(this.salesbilling.salesdetil.grandtotal) || 0;
                let remainamount = grandtotal - event;
                remainamount = Math.ceil(remainamount);
                this.salesbilling.paymentdetails.remainamount = remainamount.toFixed(2);
                this.salesbilling.paymentdetails.balanceamount = remainamount.toFixed(2); // add 02-07-2025
            }
        },
        // purchase billing
        // add 29-05-2025
        'purchasebilling.purchase.fright': {
            immediate: true,
            handler(event) {
                let amount = parseFloat(event) || 0;
                let totlacharge = parseFloat(this.purchasebilling.purchase.totalothercharge) || 0;
                let adjustamount = parseFloat(this.purchasebilling.purchase.adjustcharge) || 0;

                let nontax = amount + totlacharge + adjustamount;
                this.purchasebilling.purchase.nontaxable = nontax.toFixed(2);

                let taxableamount = parseFloat(this.purchasebilling.purchase.taxableamount) || 0;

                let totalamount = taxableamount + nontax;
                this.purchasebilling.purchase.totalamount = totalamount.toFixed(2);

                let discountamount = parseFloat(this.purchasebilling.purchase.discountamount) || 0;
                let grandtotal = totalamount - discountamount;
                this.purchasebilling.purchase.grandtotalpurchase = grandtotal.toFixed(2);
            }
        },
        'purchasebilling.purchase.fscper': {
            immediate: true,
            handler(event) {
                let freight = parseFloat(this.purchasebilling.purchase.fright) || 0;
                let totalcharge = parseFloat(this.purchasebilling.purchase.totalothercharge) || 0;
                let adjustamount = parseFloat(this.purchasebilling.purchase.adjustcharge) || 0;

                let total = freight + totalcharge + adjustamount;
                let fscamount = (total * event) / 100;
                this.purchasebilling.purchase.fscamount = fscamount.toFixed(2);

                let nontax = total + fscamount;
                // console.log(nontax)
                this.purchasebilling.purchase.nontaxable = nontax.toFixed(2);

                let taxable = parseFloat(this.purchasebilling.purchase.taxableamount) || 0;
                let totalamount = nontax + taxable;
                this.purchasebilling.purchase.totalamount = totalamount.toFixed(2);

                let discountamount = parseFloat(this.purchasebilling.purchase.discountamount) || 0;
                let grandtotal = totalamount - discountamount;
                this.purchasebilling.purchase.grandtotalpurchase = grandtotal.toFixed(2);
            }
        },
        'purchasebilling.purchase.discountper': {
            immediate: true,
            handler(event) {
                let totalamount = parseFloat(this.purchasebilling.purchase.totalamount) || 0;
                let discountamount = (totalamount * event) / 100;
                this.purchasebilling.purchase.discountamount = discountamount.toFixed(2);

                let grandtotal = totalamount - discountamount;
                this.purchasebilling.purchase.grandtotalpurchase = grandtotal.toFixed(2);

            }
        },
        'purchasebilling.purchase.gst_checked': {
            immediate: true,
            handler(event) {
                if (event == true) {
                    let gst = parseFloat(this.purchasebilling.purchase.gst) || 0;
                    let fright = parseFloat(this.purchasebilling.purchase.fright) || 0;
                    let totalothercharge = parseFloat(this.purchasebilling.purchase.totalothercharge) || 0;
                    let fscamount = parseFloat(this.purchasebilling.purchase.fscamount) || 0;
                    let adjustamount = parseFloat(this.purchasebilling.purchase.adjustcharge) || 0;

                    let nontax = fright + totalothercharge + fscamount + adjustamount;
                    let gstamount = (nontax * gst) / 100;
                    this.purchasebilling.purchase.taxableamount = gstamount.toFixed(2);

                    let totalamount = nontax + gstamount;
                    this.purchasebilling.purchase.totalamount = totalamount.toFixed(2);

                    let discountamount = parseFloat(this.purchasebilling.purchase.discountamount) || 0;
                    let grandtotal = totalamount - discountamount;
                    this.purchasebilling.purchase.grandtotalpurchase = grandtotal.toFixed(2)

                } else {
                    let fright = parseFloat(this.purchasebilling.purchase.fright) || 0;
                    let totalothercharge = parseFloat(this.purchasebilling.purchase.totalothercharge) || 0;
                    let fscamount = parseFloat(this.purchasebilling.purchase.fscamount) || 0;
                    let adjustamount = parseFloat(this.purchasebilling.purchase.adjustcharge) || 0;

                    let nontax = fright + totalothercharge + fscamount + adjustamount;
                    this.purchasebilling.purchase.nontaxable = nontax.toFixed(2);

                    let taxable = 0;
                    let totalamount = nontax + taxable;
                    this.purchasebilling.purchase.totalamount = totalamount.toFixed(2);

                    let discountamount = parseFloat(this.purchasebilling.purchase.discountamount) || 0;
                    let grandtotal = totalamount - discountamount;
                    this.purchasebilling.purchase.grandtotalpurchase = grandtotal.toFixed(2);
                }
            }
        },
        'dimension.rows': {
            immediate: true,
            handler(newRows) {
                this.purchasebilling.weightdata.rows = newRows.map(row => ({
                    actualWeight: row.actualWeight,
                    l: row.l,
                    b: row.b,
                    h: row.h,
                    volumetricWeight: row.volumetricWeight,
                    chargebleWeight: row.chargebleWeight
                }));
            }
        },
        'airway.destination': {
            immediate: true,
            handler(event) {
                this.getcallingdata(event);
            }
        },

        // shivang 02-07-2025
        'salesbilling.salesdetil.frightperkg': {
            immediate: true,
            handler(event) {
                let totalweight = this.salesbilling.weightdetials.chargeblweight;
                let finaltotal = totalweight * event;
                this.salesbilling.salesdetil.fright = Math.round(finaltotal);
            }
        },
        'dimension.chargeble_weight': {
            immediate: true,
            handler(event) {
                // console.log(event);
                this.onServiceChange();
            }
        },

        // shivang 08-07-2025
        'salespaid.paid_amount': {
            immediate: true,
            handler(event) {
                let remainamountmain = parseFloat(this.salespaid.remainamount) || 0;
                if (event > 0) {
                    this.salesspaiderrors.paid_amount = '';
                    if (event <= remainamountmain) {
                        let remainamount = remainamountmain - event;
                        let balanceamount = Math.ceil(remainamount);
                        this.salespaid.balance_amount = balanceamount;
                    }
                    else {
                        this.salesspaiderrors.paid_amount = 'Paid amount cannot be greater than balance amount.';
                        this.salespaid.balance_amount = remainamountmain;
                    }


                } else {
                    this.salespaid.balance_amount = remainamountmain;
                }
            }
        },

        'airway.invoicedate':{
            immediate:true,
            handler(event){
                this.salesbilling.paymentdetails.invoicedate = event;
            }
        }


    },
    methods: {

        calvolumetric(item) {
            const value = item.l * item.b * item.h / 5000;
            item.volumetricWeight = isNaN(value) ? 0 : value.toFixed(2);
            return isNaN(value) ? 0 : value.toFixed(2);
        },
        // calchargble(item) {
        //     const vol = item.l * item.b * item.h / 5000;
        //     const actual = item.actualWeight;
        //     item.chargebleWeight = isNaN(actual) ? 0 : Math.max(actual, vol).toFixed(2);
        //     return isNaN(actual) ? 0 : Math.max(actual, vol).toFixed(2);
        // },

        // shivang 02-07-2025
        calchargble(item) {
            const vol = item.l * item.b * item.h / 5000;
            const actual = item.actualWeight;
            let chargeable = isNaN(actual) ? 0 : Math.max(actual, vol).toFixed(2);
            let rounded = isNaN(chargeable) ? 0 : Math.ceil(chargeable);
            item.chargebleWeight = rounded;
            return rounded;
        },

        // add dimension rows
        adddimensionrow() {
            this.dimension.rows.push({
                actualWeight: 0,
                l: 0,
                b: 0,
                h: 0,
                volumetricWeight: 0,
                chargebleWeight: 0,
                parcelno: '',
                boxno: ''
            });
             this.dimension.pcsvalue = this.dimension.rows.length;
        },

        // remove dimension rows
        removeData(index) {
            this.dimension.rows.splice(index, 1)
            // refresh
            this.dimension.rows = this.dimension.rows.map((item, idx) => ({
                ...item,
                parcelno: this.airwaybillno(idx),
                boxno: this.srnofetch(idx)
            }));
            this.dimension.pcsvalue = this.dimension.rows.length;
        },

        // shipment invoice dynamic row
        addrow() {
            this.shipmentinvoiceitem.push(
                { boxno: '', srno: '', description: '', hsncode: '', unittype: '', quantity: '', unitweight: '', unitrate: '', amount: '', showDropdown: false }
            )
        },
        removerow(index) {
            this.shipmentinvoiceitem.splice(index, 1);
        },
        calrawamount(item) {
            const rawamount = item.quantity * item.unitrate;
            item.amount = isNaN(rawamount) ? 0 : rawamount.toFixed(2);
            return isNaN(rawamount) ? 0 : rawamount.toFixed(2);
        },
        updatesrno() {
            const count = {};
            this.shipmentinvoiceitem.forEach(row => {
                if (row.boxno) {
                    if (!count[row.boxno]) {
                        count[row.boxno] = 1
                    }
                    else {
                        count[row.boxno] += 1
                    }

                    row.srno = count[row.boxno]
                }
                else {
                    row.srno = ''
                }
            })
        },

        // this for gert customer
        onCustomerInput() {

            if (this.airway.customer) {
                this.fetchcustomerdata(this.airway.customer);
                this.showCustomerDropdown = true;
                this.highlightedIndex = -1;
            }
            else {
                this.showCustomerDropdown = false;
            }
        },
        // shivang 05-08-2025 start
        highlightNext() {
            if (!this.showCustomerDropdown) return;
            if (this.highlightedIndex < this.customerdata.length - 1) {
             this.highlightedIndex++;
             this.$nextTick(() => {
                const el = this.customerRefs[this.highlightedIndex];
                if (el) {
                    el.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                }
             });
            }
        },
        highlightPrev() {
            if (!this.showCustomerDropdown) return;
            if (this.highlightedIndex > 0) {
                this.highlightedIndex--;
                this.$nextTick(() => {
                    const el = this.customerRefs[this.highlightedIndex];
                    if (el) {
                        el.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                    }
                });
            }
        },
        selectHighlighted() {
            if (this.highlightedIndex >= 0 && this.highlightedIndex < this.customerdata.length) {
            this.selectCustomer(this.customerdata[this.highlightedIndex]);
            }
        },
        setCustomerRef(el, index) {
            if (el) {
                this.customerRefs[index] = el;
            }
        },
        // shivang 5-08-2025 end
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
            this.airway.customer = customer.code + "-" + customer.name;
            // add otherdata through customer
            this.airway.company = customer.company_name
            this.airway.origin = customer.origin_code
            this.airway.origin_hub = customer.origin_hub
            this.airway.paymentmethod = customer.payment_type

            this.purchasebilling.vendor.originzone = customer.origin_hub
            // end this
            this.showCustomerDropdown = false;
            this.highlightedIndex = -1;
        },
        // apidata
        async getservices() {
            try {
                let result = await axios.get("inter-services");
                // console.log(result.data.data);
                this.allservices = result.data.data;
            } catch (error) {
                console.log(error)
            }
        },
        async getcurrency() {
            try {
                let result = await axios.get("inter-currencies");
                this.allcurrency = result.data.data
            } catch (error) {
                console.log(error)
            }
        },
        async getincomterms() {
            try {
                let result = await axios.get('inter-incoterms');
                this.allincomterms = result.data.data
            } catch (error) {
                console.log(error)
            }
        },
        // this for get destination data
        OnDestinationInput() {
            if (this.airway.destination) {
                this.fetchdestination(this.airway.destination)
                this.showdestinationDropdown = true;
                this.highlightedIndex = -1;
            } else {
                this.showdestinationDropdown = false;
            }
        },

        // shivang 05-08-2025 start
        highlightNextDestination() {
            if (!this.showdestinationDropdown) return;
            if (this.highlightedIndex < this.destinationdata.length - 1) {
                this.highlightedIndex++;
                this.$nextTick(() => {
                    const el = this.destinationRefs[this.highlightedIndex];
                    if (el) {
                        el.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                    }
                });
            }
        },
        highlightPrevDestination() {
            if (!this.showdestinationDropdown) return;
            if (this.highlightedIndex > 0) {
                this.highlightedIndex--;
                this.$nextTick(() => {
                    const el = this.destinationRefs[this.highlightedIndex];
                    if (el) {
                        el.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                    }
                });
            }
        },
        selectHighlightedDestination() {
            if (this.highlightedIndex >= 0 && this.highlightedIndex < this.destinationdata.length) {
            this.selectdestination(this.destinationdata[this.highlightedIndex]);
            }
        },
        setDestinationRef(el, index) {
            if (el) {
                this.destinationRefs[index] = el;
            }
        },
        // shivang 05-08-2025 end
        async fetchdestination(query) {
            try {
                let result = await axios.get(`inter-country/${query}`);
                this.destinationdata = result.data.data || [];
            } catch (error) {
                console.log(error)
            }
        },
        selectdestination(destination) {
            this.airway.destination = destination.country
            this.purchasebilling.vendor.destinationzone = destination.country
            this.airway.destination_hub = destination.country
            this.showdestinationDropdown = false;
            this.highlightedIndex = -1; // shivang 05-08-2025
        },
        // this for get product desc
        OnDescInput(index) {
            const item = this.shipmentinvoiceitem[index];
            if (this.shipmentinvoiceitem[index].description) {
                this.fetchdescription(this.shipmentinvoiceitem[index].description)
                this.shipmentinvoiceitem[index].showDropdown = true
                item.highlightedIndex = -1;
            } else {
                this.shipmentinvoiceitem[index].showDropdown = false
            }
        },

        // shivang 05-08-2025 start

        highlightNextDesc(index) {
        const item = this.shipmentinvoiceitem[index];
            if (!item.showDropdown) return;

            if (item.highlightedIndex < this.descriptiondata.length - 1) {
                item.highlightedIndex++;

                this.$nextTick(() => {
                    const el = this.descRefs?.[index]?.[item.highlightedIndex];
                    if (el) {
                        el.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                    }
                });
            }
        },

        highlightPrevDesc(index) {
            const item = this.shipmentinvoiceitem[index];
            if (!item.showDropdown) return;

            if (item.highlightedIndex > 0) {
                item.highlightedIndex--;

                this.$nextTick(() => {
                const el = this.descRefs?.[index]?.[item.highlightedIndex];
                if (el) {
                    el.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                }
                });
            }
        },


        selectHighlightedDesc(index) {
            const item = this.shipmentinvoiceitem[index];
            const i = item.highlightedIndex;

            if (i >= 0 && i < this.descriptiondata.length) {
            this.selectDescripation(this.descriptiondata[i], index);
            }
              else if (item.description) {

                 this.useTypedDescription(item.description, index);
            }
        },

         useTypedDescription(desc, index) {
            const item = this.shipmentinvoiceitem[index];
            item.description = description;
            item.hsncode = "";
            item.showDropdown = false;
            item.highlightedIndex = -1;
        },
        setDescRef(el, rowIndex, descIndex) {
            if (!this.descRefs[rowIndex]) {
            this.descRefs[rowIndex] = {};
            }
            this.descRefs[rowIndex][descIndex] = el;
        },
        // shivang 05-08-2025 end
        async fetchdescription(query) {
            try {
                let result = await axios.get(`inter-products/${query}`);
                this.descriptiondata = result.data.data || [];
            } catch (error) {
                console.log(error)
            }
        },
        selectDescripation(desc, index) {
            this.shipmentinvoiceitem[index].description = desc.product_name
            this.shipmentinvoiceitem[index].hsncode = desc.hsn_code

            this.shipmentinvoiceitem[index].showDropdown = false
            const item = this.shipmentinvoiceitem[index];
            item.highlightedIndex = -1;
        },
        // get vendor data
        OnVendorInput() {
            if (this.airway.vendor) {
                this.fetchvendordata(this.airway.vendor)
                this.showVendorDropdown = true
                this.highlightedIndex = -1;
            } else {
                this.showVendorDropdown = false
            }
        },

        // shivang 05-08-2025 start

        highlightNextVendor() {
            if (!this.showVendorDropdown) return;
            if (this.highlightedIndex < this.vendordata.length - 1) {
            this.highlightedIndex++;
            }
        },
        highlightPrevVendor() {
            if (!this.showVendorDropdown) return;
            if (this.highlightedIndex > 0) {
            this.highlightedIndex--;
            }
        },
        selectHighlightedVendor() {
            if (this.highlightedIndex >= 0 && this.highlightedIndex < this.vendordata.length) {
            this.selectVendor(this.vendordata[this.highlightedIndex]);
            }
        },

        // shivang 05-08-2025 end
        async fetchvendordata(query) {
            try {
                let result = await axios.get(`inter-vendors/${query}`);
                this.vendordata = result.data.data || [];
            } catch (error) {
                console.log(error)
            }
        },
        selectVendor(vendor) {
            this.airway.vendor = vendor.vendor_name
            this.showVendorDropdown = false
            this.purchasebilling.vendor.vendorname = vendor.vendor_name
            this.highlightedIndex = -1; // shivang 05-08-2025
        },
        // parcelno and box no dimension
        airwaybillno(index) {
            const suffix = (index + 1) < 10 ? '0' + (index + 1) : (index + 1);
            // add
            this.dimension.rows[index].parcelno = `${this.airway.awbnumber}-${suffix}`;
            return `${this.airway.awbnumber}-${suffix}`;
        },
        srnofetch(index) {
            const suffix = (index + 1) < 10 ? '0' + (index + 1) : (index + 1);
            this.dimension.rows[index].boxno = `${suffix}`;
            return `${suffix}`;
        },

        // shipper
        async getshipperpincode() {
            if (this.shipper.shipper_zipcode > 5) {
                try {
                    let result = await axios.get(`inter-pincode/${this.shipper.shipper_zipcode}`);
                    let data = result.data.data[0];
                    this.shipper.shipper_zipcode = data.pincode
                    this.shipper.shipper_city = data.city
                    this.shipper.shipper_state = data.state
                    this.shipper.shipper_country = data.country
                    //   console.log(data)
                } catch (error) {
                    console.log(error)
                }
            }
        },
        shipperkycupload(event) {
            this.shipper.shipper_kycupload = event.target.files[0];
            console.log(this.shipper.shipper_kycupload)

        },
        // consignee

        async getconsigneepincode() {
            if (this.airway.destination != '') {
                // if (!isNaN(this.consignee.consignee_zipcode)){
                    this.consignee_errors.consignee_zipcode = '';
                    if (this.consignee.consignee_zipcode) {
                        let zipcode = this.consignee.consignee_zipcode;
                        // console.log(zipcode);
                        let destination = this.airway.destination
                        try {
                            let result = await axios.get(`inter-pincode/${zipcode}/${destination}`);
                            let data = result.data.data[0];

                            this.consignee.consignee_zipcode = data.pincode
                            this.consignee.consignee_city = data.city
                            this.consignee.consignee_state = data.state
                            this.consignee.consignee_country = data.country

                        } catch (error) {
                            console.log(error)
                        }
                    }
                // }
                // else{
                //      this.consignee_errors.consignee_zipcode = 'Pleae Enter Numaric Value';
                // }
            }
            else {
                this.$refs.destinationInput.focus();
                // alert("Destination Must be Required")
            }

        },
        // airway submit
        submitdata() {
            const id = this.$route.query.id;
            if(id){
                this.airway.pickup_id = id;
            }

            const formData = new FormData();

            formData.append('airway', JSON.stringify(this.airway));
            formData.append('shipper_kycupload', this.shipper.shipper_kycupload); // only file
            formData.append('shipper', JSON.stringify({ ...this.shipper, shipper_kycupload: undefined }));
            formData.append('consignee', JSON.stringify(this.consignee));
            formData.append('dimension', JSON.stringify(this.dimension));
            formData.append('shipmentinvoiceitem', JSON.stringify(this.shipmentinvoiceitem));
            formData.append('shipmentinvoiceitemdata', JSON.stringify(this.shipmentinvoiceitemdata));

            // for (let pair of formData.entries()) {
            //     console.log(`${pair[0]}:`, pair[1]);
            // }

            // Send using axios
            axios.post('create-order', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(res => {
                console.log('Uploaded!', res.data);
                if (res.data.status == true) {
                    alert(res.data.message)
                    this.airway_order_id = res.data.order_id;
                    const tabTriggerEl = document.querySelector('#pills-profile-tab');
                    const tab = new bootstrap.Tab(tabTriggerEl);
                    tab.show();
                }
            }).catch(error => {
                if (error.response && error.response.data.status === false) {
                    const mainerror = error.response.data.errors;

                    // Reset all error objects
                    this.airway_errors = {
                        origin: '',
                        destination: '',
                        paymentmethod: '',
                        content: '',
                        vendor: '',
                        origin_hub: '',
                        service: ''
                    };
                    this.shipper_errors = {
                        shipper_company: '',
                        shipper_name: '',
                        shipper_address1: '',
                        shipper_address2: '',
                        shipper_zipcode: '',
                        shipper_city: '',
                        shipper_state: '',
                        shipper_country: '',
                        shipper_phoneno: '',
                        shipper_email: '',
                        shipper_kycnumber: '',
                        shipper_kyctype: ''
                    };
                    this.consignee_errors = {
                        consignee_address1: '',
                        consignee_address2: '',
                        consignee_city: '',
                        consignee_company: '',
                        consignee_country: '',
                        consignee_email: '',
                        consignee_phoneno: '',
                        consignee_state: '',
                        consignee_zipcode: '',
                    };

                    // Loop through mainerror keys and assign to appropriate error group
                    for (let key in mainerror) {
                        if (Object.prototype.hasOwnProperty.call(this.airway_errors, key)) {
                            this.airway_errors[key] = mainerror[key][0];
                        } else if (Object.prototype.hasOwnProperty.call(this.shipper_errors, key)) {
                            this.shipper_errors[key] = mainerror[key][0];
                        } else if (Object.prototype.hasOwnProperty.call(this.consignee_errors, key)) {
                            this.consignee_errors[key] = mainerror[key][0];
                        }
                    }
                }
            });
        },

        // sales billing calculation
        totalothercharge() {
            let clrnccharge = parseFloat(this.salesbilling.salesdetil.clrchrge) || 0;
            let extracharge = parseFloat(this.salesbilling.salesdetil.extracharge) || 0;
            let fumigation = parseFloat(this.salesbilling.salesdetil.fumichrge) || 0;

            let freight = parseFloat(this.salesbilling.salesdetil.fright) || 0;
            let adjustamount = parseFloat(this.salesbilling.salesdetil.adjustcharge) || 0;
            let fscamount = parseFloat(this.salesbilling.salesdetil.fscamount) || 0;

            let total = clrnccharge + extracharge + fumigation;
            this.salesbilling.salesdetil.totalcharge = total.toFixed(2);

            let total1 = total + freight + adjustamount + fscamount;
            this.salesbilling.salesdetil.nontex = total1.toFixed(2);

            let taxable = parseFloat(this.salesbilling.salesdetil.taxbleamount) || 0;
            let totalamount = total1 + taxable;
            this.salesbilling.salesdetil.totalamount = totalamount.toFixed(2);

            let discountamount = parseFloat(this.salesbilling.salesdetil.discountamount) || 0;
            let grandtotal = totalamount - discountamount;
            this.salesbilling.salesdetil.grandtotal = grandtotal.toFixed(2);
            this.salesbilling.paymentdetails.balanceamount = grandtotal.toFixed(2);

        },
        totalwithadjustamount() {
            let freight = parseFloat(this.salesbilling.salesdetil.fright) || 0;
            let totalcharge = parseFloat(this.salesbilling.salesdetil.totalcharge) || 0;
            let adjustamount = parseFloat(this.salesbilling.salesdetil.adjustcharge) || 0;
            let fscamount = parseFloat(this.salesbilling.salesdetil.fscamount) || 0;

            let total = freight + totalcharge + adjustamount + fscamount;
            this.salesbilling.salesdetil.nontex = total.toFixed(2);

            let taxable = parseFloat(this.salesbilling.salesdetil.taxbleamount) || 0;
            let totalamount = total + taxable;
            this.salesbilling.salesdetil.totalamount = totalamount.toFixed(2);

            let discountamount = parseFloat(this.salesbilling.salesdetil.discountamount) || 0;
            let grandtotal = totalamount - discountamount;
            this.salesbilling.salesdetil.grandtotal = grandtotal.toFixed(2);
            this.salesbilling.paymentdetails.balanceamount = grandtotal.toFixed(2);
        },
        async submitdatasalling() {
            // console.log(JSON.stringify(this.salesbilling, null, 2));
            let book_id = this.airway_order_id ? this.airway_order_id : 0;
            const formData = JSON.stringify(this.salesbilling, null, 2);

            try {
                let result = await axios.post(`create-order-sales/${book_id}`, formData, {
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });

                // console.log(result.data)
                if (result.data.status == true) {
                    alert(result.data.message)
                    const tabTriggerEl = document.querySelector('#pills-contact-tab');
                    const tab = new bootstrap.Tab(tabTriggerEl);
                    tab.show();
                }
            } catch (error) {
                console.log("Error is : ", error)
            }
        },

        // purchase billing calculation
        totalotherchargepurchase() {
            let clrcharge = parseFloat(this.purchasebilling.purchase.clrchrge) || 0;
            let extracharge = parseFloat(this.purchasebilling.purchase.extracharge) || 0;
            let fumicharge = parseFloat(this.purchasebilling.purchase.fumigationcharge) || 0;

            let totalothercharge = clrcharge + extracharge + fumicharge;
            this.purchasebilling.purchase.totalothercharge = totalothercharge.toFixed(2);

            let fright = parseFloat(this.purchasebilling.purchase.fright) || 0;
            let adjustamount = parseFloat(this.purchasebilling.purchase.adjustcharge) || 0;
            let fscamount = parseFloat(this.purchasebilling.purchase.fscamount) || 0;

            let totalwithfreight = totalothercharge + fright + adjustamount + fscamount;
            this.purchasebilling.purchase.nontaxable = totalwithfreight.toFixed(2);

            let taxableamount = parseFloat(this.purchasebilling.purchase.taxableamount) || 0;
            let totalamount = totalwithfreight + taxableamount;
            this.purchasebilling.purchase.totalamount = totalamount.toFixed(2);

            let discountamount = parseFloat(this.purchasebilling.purchase.discountamount) || 0;
            let grandtotal = totalamount - discountamount;
            this.purchasebilling.purchase.grandtotalpurchase = grandtotal.toFixed(2);
        },
        totalotherchargepurchaseadjust() {
            let clrcharge = parseFloat(this.purchasebilling.purchase.clrchrge) || 0;
            let extracharge = parseFloat(this.purchasebilling.purchase.extracharge) || 0;
            let fumicharge = parseFloat(this.purchasebilling.purchase.fumigationcharge) || 0;

            let totalothercharge = clrcharge + extracharge + fumicharge;
            this.purchasebilling.purchase.totalothercharge = totalothercharge.toFixed(2);

            let fright = parseFloat(this.purchasebilling.purchase.fright) || 0;
            let adjustamount = parseFloat(this.purchasebilling.purchase.adjustcharge) || 0;
            let fscamount = parseFloat(this.purchasebilling.purchase.fscamount) || 0;

            let totalwithfreight = totalothercharge + fright + adjustamount + fscamount;
            this.purchasebilling.purchase.nontaxable = totalwithfreight.toFixed(2);

            let taxableamount = parseFloat(this.purchasebilling.purchase.taxableamount) || 0;
            let totalamount = totalwithfreight + taxableamount;
            this.purchasebilling.purchase.totalamount = totalamount.toFixed(2);

            let discountamount = parseFloat(this.purchasebilling.purchase.discountamount) || 0;
            let grandtotal = totalamount - discountamount;
            this.purchasebilling.purchase.grandtotalpurchase = grandtotal.toFixed(2);
        },
        syncToVendorRows() {
            this.purchasebilling.weightdata.rows = this.dimension.rows.map(row => ({
                actualWeight: row.actualWeight,
                l: row.l,
                b: row.b,
                h: row.h,
                volumetricWeight: row.volumetricWeight,
                chargebleWeight: row.chargebleWeight
            }));
        },
        async submitdatapurchase() {
            // console.log(JSON.stringify(this.purchasebilling, null, 2));
            let book_id = this.airway_order_id ? this.airway_order_id : 15;
            const formData = JSON.stringify(this.purchasebilling, null, 2);
            try {
                let result = await axios.post(`create-order-purchase/${book_id}`, formData, {
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });

                if (result.data.status == true) {
                    alert(result.data.message);
                    this.$router.push('/orders')
                }
            } catch (error) {
                console.log("Error Is : ", error)
            }
        },
        // fetch awb main number
        async awbnumber() {

            try {
                let result = await axios.get('todayordernumber');
                if (result.data.status == true) {
                    if (this.isEditMode == false) {
                        this.airway.awbnumber = result.data.data;
                        this.airway.invoice_no = result.data.data;
                        this.salesbilling.paymentdetails.invoiceno = result.data.data;
                    }
                }
            } catch (error) {
                console.log("Error is : ", error)
            }

        },
        async getcallingdata(name) {
            let parts = name.split(":");
            let countryName = parts[0]?.trim() || '';
            // let countryName = parts[1]?.trim() || '';  // old before 30-09-2025
            try {
                let result = await axios.get(`getCallingCode/${countryName}`);
                // this.callingnumber = result.data.code  // hide shivang 30-09-2025
                //   console.log(result.data)
                let code = result.data.code;
                if (code && !code.startsWith("+")) {
                    code = "+" + code;
                }

                this.callingnumber = code;
            } catch (error) {
                console.log("Error is :", error)
            }
        },
        // get order data
        async editorderdata() {

          const id = this.$route.query.id;

            if (id) {
                this.isEditMode = false
                // console.warn("No ID found in query, skipping edit mode.");
                return; // Exit early if ID is not present
            }
            const data = await orderdata.get();
            // const salesdata = await salespaiddata.get();

            if (data) {
                this.isEditMode = true;
                this.airway_order_id = data.book_id;
                //airway
                this.airway.awbnumber = data.order.awbnumber;
                this.airway.customer = data.order.customer,
                    this.airway.company = data.order.company,
                    this.airway.service = data.order.service,
                    this.airway.origin = data.order.origin,
                    this.airway.destination = data.order.destination,
                    this.airway.prd_type = data.order.product,
                    this.airway.ship_type = data.order.shipmenttype,
                    this.airway.bookingdate = data.order.bookingdate,
                    this.airway.bookingtime = data.order.bookingtime,
                    this.airway.vendor = data.order.vendor,
                    this.airway.forward_num = data.order.forwardingno,
                    this.airway.forward_num2 = data.order.forwardingno2,
                    this.airway.ship_value = data.order.shipmentvalue,
                    this.airway.currency = data.order.currency,
                    this.airway.invoicedate = data.order.invoicedate,
                    this.airway.invoice_no = data.order.invoicenumber,
                    this.airway.content = data.order.content,
                    this.airway.remark = data.order.remarks,
                    this.airway.paymentmethod = data.order.paymentmethod,
                    this.airway.origin_hub = data.order.originhub,
                    this.airway.destination_hub = data.order.destinationhub,

                    // shipper details
                    this.shipper.shipper_company = data.order.shipper_company,
                    this.shipper.shipper_name = data.order.shipper_personname,
                    this.shipper.shipper_address1 = data.order.shipper_address1,
                    this.shipper.shipper_address2 = data.order.shipper_address2,
                    this.shipper.shipper_address3 = data.order.shipper_address3,
                    this.shipper.shipper_zipcode = data.order.shipper_postzipcode,
                    this.shipper.shipper_city = data.order.shipper_city,
                    this.shipper.shipper_state = data.order.shipper_statecountry,
                    this.shipper.shipper_country = data.order.shipper_entercountry,
                    this.shipper.shipper_phoneno = data.order.shipper_phoneno,
                    this.shipper.shipper_email = data.order.shipper_emailaddress,
                    this.shipper.shipper_kyctype = data.order.shipper_kyctype,
                    this.shipper.shipper_kycnumber = data.order.shipper_kycnumber,
                    this.shipper.shipper_kycupload = data.order.shipper_uplodkyc,    // checkthis

                    // consigner details
                    this.consignee.consignee_company = data.order.consignee_company,
                    this.consignee.consignee_name = data.order.consignee_personname,
                    this.consignee.consignee_address1 = data.order.consignee_address1,
                    this.consignee.consignee_address2 = data.order.consignee_address2,
                    this.consignee.consignee_address3 = data.order.consignee_address3,
                    this.consignee.consignee_zipcode = data.order.consignee_postzipcode,
                    this.consignee.consignee_city = data.order.consignee_city,
                    this.consignee.consignee_state = data.order.consignee_statecounty,
                    this.consignee.consignee_country = data.order.consignee_country,
                    this.consignee.consignee_phoneno = data.order.phoneno,
                    this.consignee.consignee_email = data.order.consignee_email,

                    //dimension
                    this.dimension.pcsvalue = data.count;
                this.dimension.rows = data.dimensions.map(item => ({
                    actualWeight: Number(item.actual_wt) || 0,
                    l: Number(item.l_cm) || 0,
                    b: Number(item.b_cm) || 0,
                    h: Number(item.h_cm) || 0,
                    volumetricWeight: 0,
                    chargebleWeight: 0,
                    parcelno: item.parcel_no || '',
                    boxno: item.box_no || ''

                }));

                //Shipment Invoice Details

                this.shipmentinvoiceitemdata.invoce_currancy = data.products[0].currency,
                    this.shipmentinvoiceitemdata.invoice_type = data.products[0].invoice_type,
                    this.shipmentinvoiceitemdata.incoterms = data.products[0].incoterms,
                    this.shipmentinvoiceitemdata.termofinvoice = data.products[0].termofinvoice,
                    this.shipmentinvoiceitemdata.noil = data.products[0].noil

                // shipment invoice detials
                this.shipmentinvoiceitem = data.products.map(item => ({
                    boxno: item.box_no ? 'Box' + Number(item.box_no) : '',
                    srno: item.sr_no || '',
                    description: item.description || '',
                    hsncode: item.hs_code || '',
                    unittype: item.unit_type || 'PCS',
                    quantity: item.quantity || '',
                    unitweight: item.unit_weight || '',
                    unitrate: item.unit_rates || '',
                    amount: item.amount || '',
                    showDropdown: false
                }));

                //sales details 1
                this.salesbilling.salesdetil.fright = data.selling.freight,
                    this.salesbilling.salesdetil.frightperkg = data.selling.freightPerKg,
                    this.salesbilling.salesdetil.serchcharge = data.selling.searchCharge,
                    this.salesbilling.salesdetil.clrchrge = data.selling.clearancecharge,
                    this.salesbilling.salesdetil.extracharge = data.selling.extracharge,
                    this.salesbilling.salesdetil.fumichrge = data.selling.fumigation_certificate,
                    this.salesbilling.salesdetil.totalcharge = data.selling.totalothercharges,
                    this.salesbilling.salesdetil.adjustcharge = data.selling.adjustmentamount,
                    this.salesbilling.salesdetil.fscper = data.selling.fscpercentage,
                    this.salesbilling.salesdetil.fscamount = data.selling.fscamount,
                    this.salesbilling.salesdetil.nontex = data.selling.nontaxableamount,
                    this.salesbilling.salesdetil.gst = data.selling.gst,
                    this.salesbilling.salesdetil.cgst = data.selling.cgst,
                    this.salesbilling.salesdetil.sgst = data.selling.sgst,
                    this.salesbilling.salesdetil.taxbleamount = data.selling.taxableamount,
                    this.salesbilling.salesdetil.totalamount = data.selling.subtotal,
                    this.salesbilling.salesdetil.discountper = data.selling.discountpercentage,
                    this.salesbilling.salesdetil.discountamount = data.selling.discountamount,
                    this.salesbilling.salesdetil.grandtotal = data.selling.grandTotal,
                    this.salesbilling.salesdetil.gst_checked = data.selling.enableGST ? true : false;

                //sales details 2
                this.salesbilling.weightdetials.pcs = data.selling.bilingpcs,
                    this.salesbilling.weightdetials.actualweight = data.selling.bilingactualweight,
                    this.salesbilling.weightdetials.volumetricweight = data.selling.bilingvolumetricweight,
                    this.salesbilling.weightdetials.consiweight = data.selling.bilingconsignerweight,
                    this.salesbilling.weightdetials.chargeblweight = data.selling.bilingchargeableweight,

                    // sales detils 3
                    this.salesbilling.paymentdetails.paidamount = data.selling.bilingpaidamount,
                    this.salesbilling.paymentdetails.balanceamount = data.selling.bilingbalanceamount,
                    this.salesbilling.paymentdetails.invoicedate = data.selling.bilinginvoicedate,
                    this.salesbilling.paymentdetails.invoiceno = data.selling.bilinginvoicenumber,
                    this.salesbilling.paymentdetails.invoiceremark = data.selling.bilinginvoiceremarks,
                    this.salesbilling.paymentdetails.creditdebitnote = data.selling.bilingcreditdebitnote,
                    this.salesbilling.paymentdetails.paymentdate = data.selling.paymentdate,
                    this.salesbilling.paymentdetails.paymode = data.selling.paymode,
                    this.salesbilling.paymentdetails.paydetails = data.selling.paydetails,
                    this.salesbilling.paymentdetails.remainamount = data.selling.remainamount,

                    //sales details 4
                    this.salesbilling.invoiceremark.invoiceremark = data.selling.invoiceremarks1,
                    this.salesbilling.invoiceremark.invoiceremark1 = data.selling.invoiceremarks2,
                    this.salesbilling.invoiceremark.invoiceremark2 = data.selling.invoiceremarks3,
                    this.salesbilling.invoiceremark.invoiceremark3 = data.selling.invoiceremarks4,

                    //purchase billing
                    this.purchasebilling.purchase.company = data.purchase.purchase_company,
                    this.purchasebilling.purchase.currency = data.purchase.purchase_currency,
                    this.purchasebilling.purchase.gsttype = data.purchase.purchase_gst_type,
                    this.purchasebilling.purchase.fright = data.purchase.purchase_freight,
                    this.purchasebilling.purchase.frightperkg = data.purchase.purchase_freight_perkg,
                    this.purchasebilling.purchase.searchcharge = data.purchase.purchase_searchcharge,
                    this.purchasebilling.purchase.clrchrge = data.purchase.purchase_clearancecharge,
                    this.purchasebilling.purchase.extracharge = data.purchase.purchase_extracharge,
                    this.purchasebilling.purchase.fumigationcharge = data.purchase.purchase_fumigation_certificate,
                    this.purchasebilling.purchase.totalothercharge = data.purchase.purchase_totalothercgarge,
                    this.purchasebilling.purchase.adjustcharge = data.purchase.purchase_adjust_chargees,
                    this.purchasebilling.purchase.fscper = data.purchase.purchase_fscpercentage,
                    this.purchasebilling.purchase.fscamount = data.purchase.purchase_fsc,
                    this.purchasebilling.purchase.nontaxable = data.purchase.purchase_nontaxableamount,
                    this.purchasebilling.purchase.gst = data.purchase.purchase_gst,
                    this.purchasebilling.purchase.cgst = data.purchase.purchase_cgst,
                    this.purchasebilling.purchase.sgst = data.purchase.purchase_sgst,
                    this.purchasebilling.purchase.taxableamount = data.purchase.purchase_taxableamount,
                    this.purchasebilling.purchase.totalamount = data.purchase.purchase_subtotal,
                    this.purchasebilling.purchase.discountper = data.purchase.purchase_discountpercentage,
                    this.purchasebilling.purchase.discountamount = data.purchase.purchase_discountamount,
                    this.purchasebilling.purchase.grandtotalpurchase = data.purchase.purchase_grandTotal,
                    this.purchasebilling.purchase.gst_checked = data.purchase.enableGST ? true : false;

                // vendor
                this.purchasebilling.vendor.product = data.purchase.purchase_product,
                    this.purchasebilling.vendor.services = data.purchase.purchase_service,
                    this.purchasebilling.vendor.vendorname = data.purchase.purchase_vendor,
                    this.purchasebilling.vendor.originzone = data.purchase.purchase_origin_zone,
                    this.purchasebilling.vendor.destinationzone = data.purchase.purchase_destination,
                    this.purchasebilling.vendor.pcs = data.purchase.purchase_pcs,

                    // vendor invoice
                    this.purchasebilling.vendorremark.vendorremark = data.purchase.invoice1,
                    this.purchasebilling.vendorremark.vendorremark1 = data.purchase.invoice2,
                    this.purchasebilling.vendorremark.vendorremark2 = data.purchase.invoice3,
                    this.purchasebilling.vendorremark.vendorremark3 = data.purchase.invoice4,
                    this.purchasebilling.vendorremark.invoiceremark = data.purchase.invoiceremarks1,
                    this.purchasebilling.vendorremark.invoiceremark1 = data.purchase.invoiceremarks2,
                    this.purchasebilling.vendorremark.invoiceremark2 = data.purchase.invoiceremarks3,
                    this.purchasebilling.vendorremark.invoiceremark3 = data.purchase.invoiceremarks4
                // this.invoice = data;

                // sales payment model data
                const salesdata = await getsalespaid.get();
                this.salespaidmain = salesdata;
            }


        },
        async editordersalesdata() {
            const salesdata = await salespaiddata.get();

            const invoice_date = this.salesbilling.paymentdetails.invoicedate;
            const invoice_no = this.salesbilling.paymentdetails.invoiceno;

            if (salesdata) {
                this.isEditMode = true,
                    this.salespaid.book_id = salesdata.book_id,
                    this.salespaid.salesbilling_id = salesdata.salesbilling_id,
                    this.salespaid.balance_amount = salesdata.balance_amount,
                    this.salespaid.invoice_date = invoice_date,
                    this.salespaid.invoice_no = invoice_no,
                    this.salespaid.remainamount = salesdata.balance_amount

            }
        },
        // update airway
        updateairwaydata() {
            let id = this.airway_order_id;
            const formData = new FormData();

            formData.append('airway', JSON.stringify(this.airway));
            formData.append('shipper_kycupload', this.shipper.shipper_kycupload); // only file
            formData.append('shipper', JSON.stringify({ ...this.shipper, shipper_kycupload: undefined }));
            formData.append('consignee', JSON.stringify(this.consignee));
            formData.append('dimension', JSON.stringify(this.dimension));
            formData.append('shipmentinvoiceitem', JSON.stringify(this.shipmentinvoiceitem));
            formData.append('shipmentinvoiceitemdata', JSON.stringify(this.shipmentinvoiceitemdata));

            axios.post(`update-order/${id}`, formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(res => {
                console.log('Uploaded!', res.data);
                if (res.data.status == true) {
                    alert(res.data.message)
                    this.airway_order_id = res.data.order_id;
                    const tabTriggerEl = document.querySelector('#pills-profile-tab');
                    const tab = new bootstrap.Tab(tabTriggerEl);
                    tab.show();
                }
            }).catch(error => {
                if (error.response && error.response.data.status === false) {
                    const mainerror = error.response.data.errors;

                    // Reset all error objects
                    this.airway_errors = {
                        origin: '',
                        destination: '',
                        paymentmethod: '',
                        content: '',
                        vendor: '',
                        origin_hub: '',
                        service: ''
                    };
                    this.shipper_errors = {
                        shipper_company: '',
                        shipper_name: '',
                        shipper_address1: '',
                        shipper_address2: '',
                        shipper_zipcode: '',
                        shipper_city: '',
                        shipper_state: '',
                        shipper_country: '',
                        shipper_phoneno: '',
                        shipper_email: '',
                        shipper_kycnumber: '',
                        shipper_kyctype: ''
                    };
                    this.consignee_errors = {
                        consignee_address1: '',
                        consignee_address2: '',
                        consignee_address3: '',
                        consignee_city: '',
                        consignee_company: '',
                        consignee_country: '',
                        consignee_email: '',
                        consignee_phoneno: '',
                        consignee_state: '',
                        consignee_zipcode: '',
                    };

                    // Loop through mainerror keys and assign to appropriate error group
                    for (let key in mainerror) {
                        if (Object.prototype.hasOwnProperty.call(this.airway_errors, key)) {
                            this.airway_errors[key] = mainerror[key][0];
                        } else if (Object.prototype.hasOwnProperty.call(this.shipper_errors, key)) {
                            this.shipper_errors[key] = mainerror[key][0];
                        } else if (Object.prototype.hasOwnProperty.call(this.consignee_errors, key)) {
                            this.consignee_errors[key] = mainerror[key][0];
                        }
                    }
                }
            });
        },
        async onServiceChange() {

            const selectedService = this.allservices.find(
                (s) => s.service_name === this.airway.service
            );

            // console.log(selectedService);

            let service_id = 0;
            if (selectedService && selectedService.service_id) {
                service_id = selectedService.service_id;
            }


            let weight = this.salesbilling.weightdetials.chargeblweight;

            if (weight >= 1) {
                try {
                    let result = await axios.get(`getservicerateforpurchase/${service_id}/${weight}`);

                    if (result.data.status == true) {

                        let weight = this.purchasebilling.weightdata.chargeble_weight;
                        let rate = result.data.data.weight_charge_amount;
                        this.purchasebilling.purchase.frightperkg = rate;
                        // freight weigh to update
                        let fright = weight * rate;
                        let freightcharge = Math.ceil(fright);
                        this.purchasebilling.purchase.fright = freightcharge.toFixed(2);
                    }
                } catch (error) {
                    console.log("Error is :", error)
                }
            }
        },

        // shivang 07-07-2025
        getshipperdata() {
            if (this.shipper.shipper_company) {
                this.fetchShipperdata(this.shipper.shipper_company)
                this.showShipperDropdown = true
                this.highlightedIndex = -1;
            } else {
                this.showShipperDropdown = false
            }
        },

         // consignee 15-09-25
        getconsigneedata() {
        if (this.consignee.consignee_company) {
            // alert('testt');
            this.fetchConsigneedata(this.consignee.consignee_company)
            this.showConsigneeDropdown = true
            this.highlightedIndex = -1
        } else {
            this.showConsigneeDropdown = false
        }

        },

        // shivang 05-08-2025 start
        highlightNextShipper() {
            if (!this.showShipperDropdown) return;
            if (this.highlightedIndex < this.shipperdata.length - 1) {
            this.highlightedIndex++;
            }
        },
        highlightPrevShipper() {
            if (!this.showShipperDropdown) return;
            if (this.highlightedIndex > 0) {
            this.highlightedIndex--;
            }
        },
        selectHighlightedShipper() {
            if (this.highlightedIndex >= 0 && this.highlightedIndex < this.shipperdata.length) {
            this.selectshipper(this.shipperdata[this.highlightedIndex]);
            }
        },


        //  consignee  15 -9 -25
        highlightNextConsignee() {
        if (!this.showConsigneeDropdown) return;
            if (this.highlightedIndex < this.consigneedata.length - 1) {
                this.highlightedIndex++;
            }
        },
        highlightPrevConsignee() {
            if (!this.showConsigneeDropdown) return;
            if (this.highlightedIndex > 0) {
                this.highlightedIndex--;
            }
        },
        selectHighlightedConsignee() {
            if (this.highlightedIndex >= 0 && this.highlightedIndex < this.consigneedata.length) {
                this.selectconsignee(this.consigneedata[this.highlightedIndex]);
            }
        },

// end consignee

        // shivang 05-08-2025 end

        // async fetchShipperdata(query) {
        //     try {
        //         let result = await axios.get(`getshipperdata/${query}`);
        //         let response = result.data.data;

        //         // Create a map to keep only the first occurrence of each company
        //         const uniqueMap = new Map();
        //         for (const item of response) {
        //             if (!uniqueMap.has(item.shipper_company)) {
        //                 uniqueMap.set(item.shipper_company, item);
        //             }
        //         }

        //         // Convert the map values back to an array
        //         this.shipperdata = Array.from(uniqueMap.values());

        //     } catch (error) {
        //         console.log(error);
        //     }
        // },
          async fetchShipperdata(query) {
            try {
                let result = await axios.get(`getshipperdata/${query}`);
                let response = result.data.data;

                const uniqueMap = new Map();
                for (const item of response) {
                    if (!uniqueMap.has(item.shipper_company)) {
                        uniqueMap.set(item.shipper_company, item);
                    }
                }

                this.shipperdata = Array.from(uniqueMap.values());
            } catch (error) {
                // Clear data on error or no result
                this.shipperdata = [];
                console.log(error);
            }
        },

        selectshipper(shipper) {
            this.showShipperDropdown = false
            this.shipper.shipper_company = shipper.shipper_company;
            this.shipper.shipper_name = shipper.shipper_personname;
            this.shipper.shipper_address1 = shipper.shipper_address1;
            this.shipper.shipper_address2 = shipper.shipper_address2;
            this.shipper.shipper_address3 = shipper.shipper_address3;
            this.shipper.shipper_zipcode = shipper.shipper_postzipcode;
            this.shipper.shipper_city = shipper.shipper_city;
            this.shipper.shipper_state = shipper.shipper_statecountry;
            this.shipper.shipper_country = shipper.shipper_entercountry;
            this.shipper.shipper_phoneno = shipper.shipper_phoneno;
            this.shipper.shipper_email = shipper.shipper_emailaddress;
            this.shipper.shipper_kyctype = shipper.shipper_kyctype;
            this.shipper.shipper_kycnumber = shipper.shipper_kycnumber;
        },

        //   consignee  15-09-15
        async fetchConsigneedata(query) {

        try {
            let result = await axios.get(`getconsigneedata/${query}`);
            let response = result.data.data;

            const uniqueMap = new Map();
            for (const item of response) {
                if (!uniqueMap.has(item.consignee_company)) {
                    uniqueMap.set(item.consignee_company, item);
                }
            }

            this.consigneedata = Array.from(uniqueMap.values());
            } catch (error) {
                // Clear data on error or no result
                this.consigneedata = [];
                console.log(error);
            }
        },

        selectconsignee(consignee) {
            this.showConsigneeDropdown = false;
            this.consignee.consignee_company   = consignee.consignee_company;
            this.consignee.consignee_name      = consignee.consignee_personname;
            this.consignee.consignee_address1  = consignee.consignee_address1;
            this.consignee.consignee_address2  = consignee.consignee_address2;
            this.consignee.consignee_address3  = consignee.consignee_address3;
            this.consignee.consignee_zipcode   = consignee.consignee_postzipcode;
            this.consignee.consignee_city      = consignee.consignee_city;
            this.consignee.consignee_state     = consignee.consignee_statecounty;
            this.consignee.consignee_country   = consignee.consignee_country;
            this.consignee.consignee_phoneno   = consignee.phoneno;
            this.consignee.consignee_email     = consignee.consignee_email;
        },

        // shivang 08-07-2025
        async sallingsubmitdata() {

            const formData = new FormData();
            formData.append('salespaid', JSON.stringify(this.salespaid));

            this.salesspaiderrors = {
                payment_date: '',
                payment_mode: ''
            };

            try {
                let result = await axios.post('savesalespaid', formData, {
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });

                if (result.data.status == true) {
                    alert(result.data.message);
                    const modal = bootstrap.Modal.getInstance(document.getElementById('paymentModal'));
                    modal.hide();
                    // window.location.reload();
                }
            } catch (error) {

                if (error.response && error.response.data && error.response.data.message) {
                    const messages = error.response.data.message;

                    // Assign errors to reactive object
                    this.salesspaiderrors.payment_date = messages.payment_date?.[0] || '';
                    this.salesspaiderrors.payment_mode = messages.payment_mode?.[0] || '';
                } else {
                    console.error("Unexpected error format", error);
                }
            }

        },
        openPaymentModal() {
            const modal = new bootstrap.Modal(document.getElementById('paymentModal'));
            modal.show();
        },
        openpaymentdetails() {
            const modal = new bootstrap.Modal(document.getElementById('paymentModalDetails'));
            modal.show();
        },
        // async getsalespaiddata() {
        //     // this.isEditMode = true;
        //     if(this.isEditMode == true){
        //         const salesdata = await getsalespaid.get();
        //         this.salespaidmain = salesdata;
        //         // this.isEditMode = false;
        //     }

        // },

        handleClickOutside(event) {
            const dropdown = this.$refs.customerDropdown;
            const dest_dropdown = this.$refs.destinationDropdown;
            const vendor_dropdown = this.$refs.vendorDropdown;
            const shipper_dropdown = this.$refs.shipperDropdown;
            const receiver_dropdown = this.$refs.receiverDropdown;
            const dropdowns = Array.isArray(this.$refs.InvoiceItemsDropdown)
                  ? this.$refs.InvoiceItemsDropdown
                  : [this.$refs.InvoiceItemsDropdown];

            if (dropdown && !dropdown.contains(event.target)) {
                this.showCustomerDropdown = false;
            }
            if (dest_dropdown && !dest_dropdown.contains(event.target)) {
                this.showdestinationDropdown = false;
            }
            if (vendor_dropdown && !vendor_dropdown.contains(event.target)) {
                this.showVendorDropdown = false;
            }
            if (shipper_dropdown && !shipper_dropdown.contains(event.target)) {
                this.showShipperDropdown = false;
            }
            if (receiver_dropdown && !receiver_dropdown.contains(event.target)) {
                this.showConsigneeDropdown = false;
            }
            if (!dropdowns.some(el => el.contains(event.target))) {
            this.shipmentinvoiceitem.forEach(row => row.showDropdown = false);
            }
        },

        async getpickupdata(){
            const id = this.$route.query.id;
            if(id){
                try{
                  let result = await axios.get(`getpickupdatabyid/${id}`);
                  if(result.data.status == true){
                      let maindata =  result.data.data;
                    //   console.log(maindata.country);
                      this.airway.service = maindata.service_name;
                    //   this.airway.destination = maindata.country;

                  }
                }catch(error){
                    console.log("Error is : ",error);
                }
            }
        },

        //shivang 23-07-2025
        createapiorder(){
            const id = this.$route.query.id;
            // let airwayid = this.airway_order_id;

            if(id){
                this.airway.pickup_id = id;
            }

            const formData = new FormData();

            formData.append('airway', JSON.stringify(this.airway));
            formData.append('shipper_kycupload', this.shipper.shipper_kycupload); // only file
            formData.append('shipper', JSON.stringify({ ...this.shipper, shipper_kycupload: undefined }));
            formData.append('consignee', JSON.stringify(this.consignee));
            formData.append('dimension', JSON.stringify(this.dimension));
            formData.append('shipmentinvoiceitem', JSON.stringify(this.shipmentinvoiceitem));
            formData.append('shipmentinvoiceitemdata', JSON.stringify(this.shipmentinvoiceitemdata));

            axios.post('create-order-api', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(res => {
                console.log('Uploaded!', res.data);
                if (res.data.status == true) {
                    alert(res.data.message)
                    this.airway_order_id = res.data.order_id;
                    this.airway.forward_num = res.data.forward1;
                    this.airway.forward_num2 = res.data.forward2;
                    const tabTriggerEl = document.querySelector('#pills-profile-tab');
                    const tab = new bootstrap.Tab(tabTriggerEl);
                    tab.show();
                }
            }).catch(error => {
                if (error.response && error.response.data.status === false) {
                    const mainerror = error.response.data.errors;

                    // Reset all error objects
                    this.airway_errors = {
                        origin: '',
                        destination: '',
                        paymentmethod: '',
                        content: '',
                        vendor: '',
                        origin_hub: '',
                        service: ''
                    };
                    this.shipper_errors = {
                        shipper_company: '',
                        shipper_name: '',
                        shipper_address1: '',
                        shipper_address2: '',
                        shipper_zipcode: '',
                        shipper_city: '',
                        shipper_state: '',
                        shipper_country: '',
                        shipper_phoneno: '',
                        shipper_email: '',
                        shipper_kycnumber: '',
                        shipper_kyctype: ''
                    };
                    this.consignee_errors = {
                        consignee_address1: '',
                        consignee_address2: '',
                        consignee_address3: '',
                        consignee_city: '',
                        consignee_company: '',
                        consignee_country: '',
                        consignee_email: '',
                        consignee_phoneno: '',
                        consignee_state: '',
                        consignee_zipcode: '',
                    };

                    // Loop through mainerror keys and assign to appropriate error group
                    for (let key in mainerror) {
                        if (Object.prototype.hasOwnProperty.call(this.airway_errors, key)) {
                            this.airway_errors[key] = mainerror[key][0];
                        } else if (Object.prototype.hasOwnProperty.call(this.shipper_errors, key)) {
                            this.shipper_errors[key] = mainerror[key][0];
                        } else if (Object.prototype.hasOwnProperty.call(this.consignee_errors, key)) {
                            this.consignee_errors[key] = mainerror[key][0];
                        }
                    }
                }
            });

        },
        // getEditMode(){
        //     this.isEditMode = false;
        // }

    },
    computed: {
        totalActualWeight() {
            return this.dimension.rows.reduce(
                (sum, item) => {
                    // add value
                    this.dimension.actual_weight = (sum + (parseFloat(item.actualWeight) || 0)).toFixed(2);
                    this.salesbilling.weightdetials.actualweight = (sum + (parseFloat(item.actualWeight) || 0)).toFixed(2);
                    this.purchasebilling.weightdata.actualweight = (sum + (parseFloat(item.actualWeight) || 0)).toFixed(2);

                    return sum + (parseFloat(item.actualWeight) || 0)
                }, 0).toFixed(2);
        },
        totalVolWeight() {
            return this.dimension.rows.reduce((sum, item) => {
                const vol = item.l * item.b * item.h / 5000;
                // add value
                this.dimension.volumetric_weight = (sum + (isNaN(vol) ? 0 : vol)).toFixed(2)
                this.salesbilling.weightdetials.volumetricweight = (sum + (isNaN(vol) ? 0 : vol)).toFixed(2)
                this.purchasebilling.weightdata.volumetric_weight = (sum + (isNaN(vol) ? 0 : vol)).toFixed(2)

                return sum + (isNaN(vol) ? 0 : vol);
            }, 0).toFixed(2);

        },
        // totalCharWeight() {
        //     return this.dimension.rows.reduce((sum, item) => {
        //         const vol = item.l * item.b * item.h / 5000;
        //         const actvalue = parseFloat(item.actualWeight) || 0;
        //         // add value
        //         this.dimension.chargeble_weight = (sum + Math.max(actvalue, isNaN(vol) ? 0 : vol)).toFixed(2)
        //         this.salesbilling.weightdetials.chargeblweight = (sum + Math.max(actvalue, isNaN(vol) ? 0 : vol)).toFixed(2)
        //         this.purchasebilling.weightdata.chargeble_weight = (sum + Math.max(actvalue, isNaN(vol) ? 0 : vol)).toFixed(2)

        //         return sum + Math.max(actvalue, isNaN(vol) ? 0 : vol)
        //     }, 0).toFixed(2);
        // },

        // shivang 02-07-2025
        totalCharWeight() {
            return this.dimension.rows.reduce((sum, item) => {
                let vol = item.l * item.b * item.h / 5000;
                let actvalue = parseFloat(item.actualWeight) || 0;

                vol = Math.ceil(vol);
                actvalue = Math.ceil(actvalue);
                // add value
                this.dimension.chargeble_weight = (sum + Math.max(actvalue, isNaN(vol) ? 0 : vol)).toFixed(2)
                this.salesbilling.weightdetials.chargeblweight = (sum + Math.max(actvalue, isNaN(vol) ? 0 : vol)).toFixed(2)
                this.purchasebilling.weightdata.chargeble_weight = (sum + Math.max(actvalue, isNaN(vol) ? 0 : vol)).toFixed(2)

                return sum + Math.max(actvalue, isNaN(vol) ? 0 : vol)
            }, 0).toFixed(2);
        },

        // invoicedeta
        invoicetotalweight() {
            return this.shipmentinvoiceitem.reduce((sum, item) => {
                return sum + (parseFloat(item.unitweight) || 0);
            }, 0).toFixed(2);
        },
        invoicetotalamount() {
            return this.shipmentinvoiceitem.reduce((sum, item) => {
                return sum + (parseFloat(item.quantity) || 0) * (parseFloat(item.unitrate) || 0);
            }, 0).toFixed(2);
        },
        totalPaidAmount() {
            return this.salespaidmain.reduce((sum, item) => {
            return sum + parseFloat(item.total_amount || 0);
            }, 0).toFixed(2);
        }

    },
    async mounted() {
       await this.getservices();
        if (this.isEditMode && this.airway.service) {
            this.onServiceChange(); // now it's safe
        }
        this.getcurrency();
        this.getincomterms();
        this.awbnumber();
        this.editorderdata();
        this.editordersalesdata();
        // if(this.isEditMode == true){
        //     this.getsalespaiddata();
        // }

        document.addEventListener("click", this.handleClickOutside);
        this.getpickupdata();
        // this.getEditMode();
    },
    beforeUnmount() {
        document.removeEventListener("click", this.handleClickOutside);

    },


}
</script>

<style scopped>
.main-panel .page-header {
    margin-bottom: 0px !important;
}

.formalign {
    display: flex;
    justify-content: space-between;

}

.formalignmain {
    margin-top: -10px;
}

.card-title {
    text-align: left;
}

.form-group {
    text-align: left;
    overflow: auto;
}

.form-group input,
select {
    margin-top: -6px;

}

.form-group label {
    font-size: 14px !important;
}

.rowclass {
    margin-top: -10px;
}

.cardalign {
    padding: 1px;
    /* border: 1px solid black; */
}

.form-control {
    padding: 5px;
}

.form-check {
    padding: 5px;
}

.form-check .form-check-input {
    margin-left: 0;
    margin-right: 8px;
    margin-top: 3px;

}

.input-group span {
    margin-top: -5px;
}

.dimensiontable {
    width: 622px;
    margin-top: 10px;
}

.tabledataset thead th {
    font-size: 11px;
    text-transform: capitalize;
    padding: 5px !important;
    font-weight: 600;
}

.tabledataset tbody tr td {
    padding: 10px 5px !important;
}

.dimensiontable1 {
    width: 622px;
    margin-top: -30px;
}

.tabledataset1 thead tr th {
    font-size: 11px;
    text-transform: capitalize;
    padding: 5px !important;
    font-weight: 600;
}

.tabledataset1 tbody tr td {
    padding: 10px 5px !important;
}

#dimensionTableBodymain input {
    width: 160px !important;
}

/* card css */
.cardalign1 {
    border: 3px solid #ebedf2;
}

/* shipmen invoice */
.shipmentinvoice {
    border: 3px solid #ebedf2;
    margin-top: 5px !important;
}

.shipmentinvoicedetails {
    padding: 3px;
    display: flex;
    justify-content: space-between;
}

.shipmentinvoicedetails .form-select {
    width: 150px;
}

/* select height */
#dimensionTableBodymainpurchase input {
    width: 70px !important;
}

.vendordetils {
    width: 100%;
    border: 1px solid black;
    margin: 0px;
}

.table1 th,
td {
    font-size: 11px !important;

}
</style>
