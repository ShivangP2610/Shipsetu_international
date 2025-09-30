<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InterCity;
use App\Helpers\ApiResponse;
use App\Models\InterCountry;
use App\Models\InterCountryEcom;
use App\Models\InterCountryZone;
use App\Models\InterProductList;
use App\Models\InterService;
use App\Models\InterVendor;
use App\Models\InterCustomer;
use App\Models\InterInvoice;   // shivang 16-05-25
use App\Models\InterInvoiceDetails;   // shivang 16-05-25
use App\Models\InterOrderBook;   // shivang 16-05-25
use App\Models\InterProduct; // shivang 16-05-25
use App\Models\InterOrderDimension;  // shivang 16-05-25
use App\Models\InterSalesBilling;     //bhupendra
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\InterCityAll;
use App\Models\InterServicesEcom;
use App\Models\EcomWeightChargeF2p;
use App\Models\InterCountryWeightEcom;


use Carbon\Carbon;


class InterallServicesController extends Controller
{
    public function getCity()
    {
        // $services = InterCity::all();
        $services = InterCity::orderBy('city_name', 'asc')->get();

        if ($services->isEmpty()) {
            return ApiResponse::error('No services found.', 404);
        }

        return ApiResponse::success($services, 'Services retrieved successfully.');
    }

    public function getCityedit($id)
    {
        // $services = InterCity::all();
        $services = InterCity::where('city_id', $id)->first();

        if (!$services) {
            return ApiResponse::error('No services found.', 404);
        }

        return ApiResponse::success($services, 'Services retrieved successfully.');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cityname' => 'required|string|max:255',
            'citycode' => 'required|string|max:10',
            'status'    => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors(), 422);
        }

        $interCity = new InterCity();
        $interCity->city_name   = $request->cityname;
        $interCity->city_code   = $request->citycode;
        $interCity->status = $request->status;
        $interCity->save();

        return ApiResponse::success([
            'city_id'   => $interCity->city_id ,
            'city_name' => $interCity->city_name,
            'city_code' => $interCity->city_code,
            'status'    => $interCity->status,
        ], 'City added successfully.');
    }

    public function update(Request $request, $id)
    {
        $city = InterCity::find($id);

        if (!$city) {
            return ApiResponse::error('City not found.', 404);
        }

        $validator = Validator::make($request->all(), [
            'cityname'   => 'required|string|max:255',
            'citycode'   => 'required|string|max:10',
            'status' => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors(), 422);
        }

        $city->city_name   = $request->cityname;
        $city->city_code   = $request->citycode;
        // dd($city);
        $city->status = $request->status;
        $city->save();

        return ApiResponse::success([
            'city_id'   => $city->city_id,
            'city_name' => $city->city_name,
            'city_code' => $city->city_code,
            'status'    => $city->status,
        ], 'City updated successfully.');
    }

    public function toggleStatus($id)
    {
        $city = InterCity::find($id);

        if (!$city) {
            return ApiResponse::error('City not found.', 404);
        }

        $city->status = $city->status == '1' ? '0' : '1';
        $city->save();

        return ApiResponse::success([
            'city_id' => $city->id,
            'status'  => $city->status,
        ], 'Status toggled successfully.');
    }


    public function destroy($id)
    {
        $city = InterCity::find($id);

        if (!$city) {
            return ApiResponse::error('City not found.', 404);
        }

        $city->delete();

        return ApiResponse::success(null, 'City deleted successfully.');
    }

    public function getCountries()
    {
        $countries = InterCountry::orderBy('country_name','ASC')->get();
        if ($countries->isEmpty()) {
            return ApiResponse::error('No countries found.', 404);
        }
        return ApiResponse::success($countries, 'Countries retrieved successfully.');
    }

    public function getcountryedit($id)
    {
        $countries = InterCountry::where('country_id',$id)->first();
        if (!$countries) {
            return ApiResponse::error('No countries found.', 404);
        }
        return ApiResponse::success($countries, 'Countries retrieved successfully.');
    }


    public function countriStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'country_name' => 'required|string|max:255',
            'status'    => 'required|in:0,1',
            'dial_code'    => 'required',
            'code'    => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors(), 422);
        }

        $intercountries = new InterCountry();
        $intercountries->country_name = $request->country_name;
        $intercountries->status       = $request->status;
        $intercountries->dial_code       = $request->dial_code;
        $intercountries->code       = $request->code;
        $intercountries->save();

        return ApiResponse::success([
            'country_id'   => $intercountries->country_id,
            'country_name' => $intercountries->country_name,
            'status'       => $intercountries->status,
            'dial_code'       => $intercountries->dial_code,
            'code'       => $intercountries->code,
        ], 'Country created successfully.');
    }

    public function countriUpdate(Request $request, $id)
    {
        $country = InterCountry::find($id);

        if (!$country) {
            return ApiResponse::error('Country not found.', 404);
        }

        $validator = Validator::make($request->all(), [
            'country_name' => 'required|string|max:255',
            'status'       => 'required|in:0,1',
            'dial_code'       => 'required',
            'code'       => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors(), 422);
        }

        $country->country_name = $request->country_name;
        $country->status       = $request->status;
        $country->dial_code       = $request->dial_code;
        $country->code       = $request->code;
        $country->save();

        return ApiResponse::success([
            'country_id'   => $country->country_id,
            'country_name' => $country->country_name,
            'status'       => $country->status,
            'dial_code'       => $country->dial_code,
            'code'       => $country->code,
        ], 'Country updated successfully.');
    }

    public function countritoggleStatus($id) {
        $Country = InterCountry::find($id);

        if (!$Country) {
            return ApiResponse::error('Country not found.', 404);
        }

        $Country->status = $Country->status == '1' ? '0' : '1';
        $Country->save();

        return ApiResponse::success([
            'city_id' => $Country->country_id,
            'status'  => $Country->status,
        ], 'Status toggled successfully.');
    }

    public function countritdestroy($id)
    {
        $city = InterCountry::find($id);

        if (!$city) {
            return ApiResponse::error('Country not found.', 404);
        }

        $city->delete();

        return ApiResponse::success(null, 'Country deleted successfully.');
    }


    public function getVendors()
    {
        $vendors = InterVendor::orderBy('vendor_name','ASC')->get();

        if ($vendors->isEmpty()) {
            return ApiResponse::error('No vendors found.', 404);
        }

        return ApiResponse::success($vendors, 'Vendors retrieved successfully.');
    }

    public function getvendorsedit($id)
    {
        $vendors = InterVendor::where('id',$id)->first();

        if (!$vendors) {
            return ApiResponse::error('No vendors found.', 404);
        }

        return ApiResponse::success($vendors, 'Vendors retrieved successfully.');
    }

    public function storeVendor(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'vendor_name' => 'required|string|max:255',
            'vendor_code' => 'required|string|max:20|unique:inter_vendor,vendor_code',
            'status'      => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors(), 422);
        }

        $vendor = new InterVendor();
        $vendor->vendor_name = $request->vendor_name;
        $vendor->vendor_code = $request->vendor_code;
        $vendor->status      = $request->status;
        $vendor->save();

        return ApiResponse::success([
            'vendor_id'   => $vendor->id,
            'vendor_name' => $vendor->vendor_name,
            'vendor_code' => $vendor->vendor_code,
            'status'      => $vendor->status,
        ], 'Vendor added successfully.');
    }

    public function updateVendor(Request $request, $id)
    {
        $vendor = InterVendor::find($id);

        if (!$vendor) {
            return ApiResponse::error('Vendor not found.', 404);
        }

        $validator = Validator::make($request->all(), [
            'vendor_name' => 'required|string|max:255',
            'vendor_code' => 'required|string|max:20|unique:inter_vendor,vendor_code,' . $id,
            'status'      => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors(), 422);
        }

        $vendor->vendor_name = $request->vendor_name;
        $vendor->vendor_code = $request->vendor_code;
        $vendor->status      = $request->status;
        $vendor->save();

        return ApiResponse::success([
            'vendor_id'   => $vendor->id,
            'vendor_name' => $vendor->vendor_name,
            'vendor_code' => $vendor->vendor_code,
            'status'      => $vendor->status,
        ], 'Vendor updated successfully.');
    }

    public function vendortoggleStatus($id)
    {
        $vendor = InterVendor::find($id);

        if (!$vendor) {
            return ApiResponse::error('Vendor not found.', 404);
        }

        $vendor->status = $vendor->status == 'Active' ? 'InActive' : 'Active';
        $vendor->save();

        return ApiResponse::success([
            'id' => $vendor->id,
            'status'  => $vendor->status,
        ], 'Status toggled successfully.');
    }

    // public function getproduct()
    // {
    //     $product = InterProductList::get();
    //     if ($product->isEmpty()) {
    //         return ApiResponse::error('No product found.', 404);
    //     }
    //     return ApiResponse::success($product, 'product retrieved successfully.');
    // }
    public function InterGetproduct()
    {
       try {
            $product = InterProductList::get();
            return ApiResponse::success($product, 'product get successfully.');
        } catch (\Exception $e) {
            return ApiResponse::error('Failed to retrieve product.', 500, $e->getMessage());
        }
    }

    public function Interstoreproduct(Request $request)
    {
           $validator = Validator::make($request->all(),
        [
            'product_id' => 'required',
            'product_name' => 'required',
            'hsn_code' => 'required',
            'product_desc' => 'required|string',
            'status'       => 'required'
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors(), 422);
        }

            $product = new InterProductList();
            $product->product_id = $request->product_id;
            $product->product_name = $request->product_name;
            $product->hsn_code = $request->hsn_code;
            $product->product_desc = $request->product_desc;
            $product->status = $request->status;
            $product->save();

       return ApiResponse::success($product, 'product created successfully.');

    }

    public function InterEditProduct($id)
    {
         try {
            $product = InterProductList::where('id',$id)->first();
            return ApiResponse::success($product, 'Product retrieved successfully.');
        } catch (\Exception $e) {
            return ApiResponse::error('Failed to retrieve Product.', 500, $e->getMessage());
        }
    }

     public function producttoggleStatus($id)
    {
         $product = InterProductList::find($id);
        if (!$product) {
            return ApiResponse::error('product not found.', 404);
        }
        $product->status =  $product->status == 'Active' ? 'InActive' : 'Active';
        $product->save();

        return ApiResponse::success([
            'id' =>  $product->id,
            'status'  =>  $product->status,
        ], 'Status toggled successfully.');
    }

    public function InterUpdateProduct(Request $request,$id)
    {
            $validator = Validator::make($request->all(),
            [
                'product_id' => 'required',
                'product_name' => 'required',
                'hsn_code' => 'required',
                'product_desc' => 'nullable|string',
            ]);


            if ($validator->fails()) {
                return ApiResponse::error($validator->errors(), 422);
            }


            $product = InterProductList::find($id);
            if (!$product) {
                return ApiResponse::error('Product not found', 404);
            }

                $product->product_id = $request->product_id;
                $product->product_name = $request->product_name;
                $product->hsn_code = $request->hsn_code;
                $product->product_desc = $request->product_desc;
                $product->status = $request->status;
                $product->save();

            return ApiResponse::success($product, 'product updated successfully.');

    }

//   public function getservices()
//   {
//      $service = InterService::with('country_name','country_id')->get();


//      if($service->isEmpty()){
//         return ApiResponse::error('No service found.', 404);
//      }
//      return ApiResponse::success($service, 'service retrieved successfully.');
//   }
    public function getservices()
    {
        $services = InterService::with(['country:country_id,country_name'])->orderBy('country_id','ASC')->get();

        if ($services->isEmpty()) {
            return ApiResponse::error('No service found.', 404);
        }

        $formatted = $services->map(function ($service) {
            return [
                'service_id' => $service->service_id,
                'parent_service_name' => $service->parent_service_name,
                'service_name' => $service->service_name,
                'country_name' => optional($service->country)->country_name,
                'status' => $service->ser_status,
                'ett' => $service->service_ett_capital,
                'weight_to_be' => $service->service_weight_to_be,
                'display_service_name' => $service->display_service_name,
            ];
        });

        return ApiResponse::success($formatted, 'service retrieved successfully.');
    }
    // public function storeservices(Request $request)
    // {

    //     $validator = Validator::make($request->all(), [
    //         'parent_service_name' => 'required',
    //         'service_name' => 'required',
    //         // 'status' => 'required',
    //         'country_id' => 'required',
    //         'ser_status' => 'required',
    //         'service_ett_capital' => 'required',
    //         'service_weight_to_be' => 'required',
    //     ]);

    //     if ($validator->fails()) {
    //         return ApiResponse::error($validator->errors(), 422);
    //     }

    //     $service = new InterService();
    //     $service->parent_service_name = $request->parent_service_name;
    //     $service->service_name = $request->service_name;
    //     $service->country_id = $request->country_id;
    //     $service->ser_status = $request->ser_status;
    //     $service->service_ett_capital = $request->service_ett_capital;
    //     $service->service_weight_to_be = $request->service_weight_to_be;
    //     $service->save();

    //     // $city_all = new InterCityAll();
    //     // $city_all->city_name = 'All';
    //     // $city_all->service_id = $service->service_id;
    //     // $city_all->save();

    //     return ApiResponse::success($service,'Service created successfully');
    // }

    // shivang 12-08-2025
    public function storeservices(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'parent_service_name' => 'required',
            'service_name'        => 'required',
            'country_id'          => 'required',
            'ser_status'          => 'required',
            'service_ett_capital' => 'required',
            'service_weight_to_be'=> 'required',
            'display_service_name'=> 'required'
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors(), 422);
        }

        DB::beginTransaction();
        try {
            // Save service
            $service = new InterService();
            $service->parent_service_name = $request->parent_service_name;
            $service->service_name        = $request->service_name;
            $service->country_id          = $request->country_id;
            $service->ser_status          = $request->ser_status;
            $service->service_ett_capital = $request->service_ett_capital;
            $service->service_weight_to_be= $request->service_weight_to_be;
            $service->display_service_name= $request->display_service_name;
            $service->save();

            // Save city
            $city_all = new InterCityAll();
            $city_all->city_name = 'All';
            $city_all->service_id = $service->service_id; // ✅ use correct ID
            $city_all->save();

            DB::commit();
            return ApiResponse::success($service, 'Service created successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::error($e->getMessage(), 500);
        }
    }

    public function updateservices(Request $request, $id)
    {

        $validator = Validator::make($request->all(), [
            'parent_service_name' => 'required',
            'service_name' => 'required',
            'country_id' => 'required',
            'ser_status' => 'required',
            'service_ett_capital' => 'required',
            'service_weight_to_be' => 'required',
            'display_service_name'=> 'required'
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors(), 422);
        }
        $service = InterService::find($id);
        if (!$service) {
            return ApiResponse::error('Service not found', 404);
        }

        $service->parent_service_name = $request->parent_service_name;
        $service->service_name = $request->service_name;
        $service->country_id = $request->country_id;
        $service->ser_status = $request->ser_status;
        $service->service_ett_capital = $request->service_ett_capital;
        $service->service_weight_to_be = $request->service_weight_to_be;
        $service->display_service_name= $request->display_service_name;
        $service->save();
        return ApiResponse::success($service,'Service updated successfully');
    }


    public function servicestoggleStatus($id) {
        $services = InterService::find($id);

        if (!$services) {
            return ApiResponse::error('services not found.', 404);
        }

        $services->ser_status = $services->ser_status == 'Active' ? 'InActive' : 'Active';
        $services->save();

        return ApiResponse::success([
            'service_id' => $services->service_id,
            'service_name'  => $services->service_name,
        ], 'Status toggled successfully.');
    }

    public function getservicesedit($id){
        $service = InterService::with(['country:country_id,country_name'])->where('service_id',$id)->first();

        if (!$service) {
            return ApiResponse::error('No service found.', 404);
        }

        $formatted = [
            'service_id' => $service->service_id,
            'parent_service_name' => $service->parent_service_name,
            'service_name' => $service->service_name,
            'country_name' => optional($service->country)->country_name,
            'country_id' => optional($service->country)->country_id,
            'status' => $service->ser_status,
            'ett' => $service->service_ett_capital,
            'weight_to_be' => $service->service_weight_to_be,
            'display_service_name'=>$service->display_service_name
        ];

        return ApiResponse::success($formatted, 'service retrieved successfully.');
    }

    // customer
    public function InterGetCustomer()
    {
        try {
            $customer = InterCustomer::orderBy('code','Desc')->get();
            return ApiResponse::success($customer, 'Customers retrieved successfully.');
        } catch (\Exception $e) {
            return ApiResponse::error('Failed to retrieve customers.', 500, $e->getMessage());
        }
    }

    public function getcustomeredit($id){
        try {
            $customer = InterCustomer::where('id',$id)->first();
            return ApiResponse::success($customer, 'Customers retrieved successfully.');
        } catch (\Exception $e) {
            return ApiResponse::error('Failed to retrieve customers.', 500, $e->getMessage());
        }
    }

    public function InterStoreCustomer(Request $request)
    {
        // dd($request->all());

        $validator = Validator::make($request->all(),
        [
            'name' => 'required',
            'company_name' => 'required',
            'code' => 'required',
            'origin_hub' => 'nullable|string',
            'origin_code' => 'nullable|string',
            'email_id' => 'nullable|email',
            'pincode' => 'nullable|string',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'country' => 'nullable|string',
            'contact_no' => 'nullable|string',
            'address' => 'nullable|string',
            'payment_type' => 'nullable|string',
            'gst_number' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors(), 422);
        }


        $customer = new InterCustomer();
        $customer->name = $request->name;
        $customer->company_name = $request->company_name;
        $customer->code = $request->code;
        $customer->origin_hub = $request->origin_hub;
        $customer->origin_code = $request->origin_code;
        $customer->email_id = $request->email_id;
        $customer->pincode = $request->pincode;
        $customer->city = $request->city;
        $customer->state = $request->state;
        $customer->country = $request->country;
        $customer->contact_no = $request->contact_no;
        $customer->address = $request->address;
        $customer->payment_type = $request->payment_type;
        $customer->gst_number = $request->gst_number;
        $customer->status = $request->status;

        $customer->save();

        return ApiResponse::success($customer, 'Customer created successfully.');
    }


    public function InterUpdateCustomer(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'company_name' => 'required',
            'code' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors(), 422);
        }

        $customer = InterCustomer::find($id);
        if (!$customer) {
            return ApiResponse::error('Customer not found', 404);
        }

        $customer->name = $request->name;
        $customer->company_name = $request->company_name;
        $customer->code = $request->code;
        $customer->origin_hub = $request->origin_hub;
        $customer->origin_code = $request->origin_code;
        $customer->email_id = $request->email_id;
        $customer->pincode = $request->pincode;
        $customer->city = $request->city;
        $customer->state = $request->state;
        $customer->country = $request->country;
        $customer->contact_no = $request->contact_no;
        $customer->address = $request->address;
        $customer->payment_type = $request->payment_type;
        $customer->gst_number = $request->gst_number;
        $customer->status = $request->status;
        $customer->save();

        return ApiResponse::success($customer, 'Customer updated successfully.');
    }

    public function InterDeleteCustomer($id)
    {
        $customer = InterCustomer::find($id);
        if (!$customer) {
            return ApiResponse::error('Customer not found', 404);
        }

        $customer->delete();

        return ApiResponse::success(null, 'Customer deleted successfully.');
    }

    public function customertoggleStatus($id) {
        $customer = InterCustomer::find($id);

        if (!$customer) {
            return ApiResponse::error('customer not found.', 404);
        }

        $customer->status = $customer->status == 'Active' ? 'InActive' : 'Active';
        $customer->save();

        return ApiResponse::success([
            'id' => $customer->id,
            'status'  => $customer->status,
        ], 'Status toggled successfully.');
    }

    // shivang 16-05-2025
    public function getinvoice(){
        $invoices = InterInvoice::withSum('invoicedetails', 'grand_total')->orderBy('id','DESC')->get();

        if ($invoices->isEmpty()) {
            return ApiResponse::error('No invoice found.', 404);
        }

        $formatted = $invoices->map(function ($invoice) {
            return [
                'invoice_id' =>$invoice->id,
                'invoice_no' => $invoice->invoice_no,
                'customer' =>$invoice->customer,
                'customer_gst' =>$invoice->gst_number,
                'invoice_date' => Carbon::parse($invoice->invoice_date)->format('d-m-Y'),
                'from_date'    => Carbon::parse($invoice->from_date)->format('d-m-Y'),
                'till_date'    => Carbon::parse($invoice->till_date)->format('d-m-Y'),
                'grand_total' =>$invoice->invoicedetails_sum_grand_total,
            ];
        });

        return ApiResponse::success($formatted, 'service retrieved successfully.');

    }

    public function getinvoicebyid($id)
    {
        $invoices = InterInvoice::with('invoicedetails')->where('id',$id)->first();

        if (!$invoices) {
            return ApiResponse::error('No invoice found.', 404);
        }

        // $formatted = $invoices->map(function ($invoice) {
        //     return [
        //         'invoice_id' =>$invoice->id,
        //         'invoice_no' => $invoice->invoice_no,
        //         'customer' =>$invoice->customer,
        //         'customer_gst' =>$invoice->gst_number,
        //         'invoice_date' => Carbon::parse($invoice->invoice_date)->format('d-m-Y'),
        //         'from_date'    => Carbon::parse($invoice->from_date)->format('d-m-Y'),
        //         'till_date'    => Carbon::parse($invoice->till_date)->format('d-m-Y'),
        //         'grand_total' =>$invoice->invoicedetails_sum_grand_total,
        //     ];
        // });

        return ApiResponse::success($invoices, 'service retrieved successfully.');

    }

    public function getservicebyawb($awb)
    {
        $awb = InterOrderBook::select('service')->where('awbnumber',$awb)->first();
        if (!$awb) {
            return ApiResponse::error('No services found.', 404);
        }
        return ApiResponse::success($awb, 'service retrieved successfully.');
    }

    public function getcustomerbyname($name)
    {
        $code = explode('-', $name)[0];
        $cust_data = InterCustomer::select('address','contact_no')->where('code',$code)->first();
        if (!$cust_data) {
            return ApiResponse::error('No services found.', 404);
        }
        return ApiResponse::success($cust_data, 'customer retrieved successfully.');
    }

    public function getlastinvoiceno(){

        $currentYear = date('Y'); // e.g., 2025
        $currentMonth = (int) date('n');
        $financialYear = '';
        if($currentMonth > 3)
        {
            $currentYear = $currentYear;
            $StartYear = substr($currentYear,-2);
            $nextYear = $StartYear + 1;
            $financialYear = $StartYear . '-' . $nextYear;
        }
        else{
            $currentYear -= 1;
            $StartYear = substr($currentYear,-2);
            $nextYear = $StartYear + 1;
            $financialYear = $StartYear . '-' . $nextYear;
        }


        $invoice_no = InterInvoice::whereYear('invoice_date', $currentYear)->get()->count();

        if(!$invoice_no)
        {
            return ApiResponse::error('No Invoice Found.', 404);
        }
        else{
            $no = $invoice_no + 1;
            $finalinvoiceno = 'ACCS'.'/'.$financialYear.'/'.$no;
            return ApiResponse::success($finalinvoiceno, 'Invoice No retrieved successfully.');

        }
    }

    // 19-05-2025 bhupendra
    public function getAwbDetails1($customer, $startDate, $endDate)
    {
        // dd($startDate);
        $query = InterOrderBook::with('salesBilling')
            ->where('customer', $customer)
            ->where('order_status','booked')
            ->where('created_invoice', 'No');

        if ($startDate && $endDate) {
            $query->whereBetween('bookingdate', [$startDate, $endDate]);
        }

        $results = $query->get();


        if ($results->isEmpty()) {
            return ApiResponse::error('No records found', 404);
        }

        $formattedResults = $results->map(function ($order) {
            return [
                'id'                 => $order->book_id,
                'awbnumber'          => $order->awbnumber,
                'bookingdate'        => date('d-m-Y', strtotime($order->bookingdate)),
                'forwardingno'       => $order->forwardingno,
                'forwardingno2'       => $order->forwardingno2,
                'destination'        => $order->destination,
                'product'            => $order->product,
                'pcss'               => $order->pcss,
                'chargeablweight'    => $order->chargeablweight,
                'freight'            => optional($order->salesBilling)->freight,
                'fscamount'          => optional($order->salesBilling)->fscamount,
                'grandTotal'         => optional($order->salesBilling)->grandTotal,
            ];
        });

        return ApiResponse::success($formattedResults);
    }

    // 19-05-2025 bhupendra
    public function saveInterInvoice(Request $request)
    {

        // dd($request->all());
        DB::beginTransaction();

        try {
            // 1. Create new invoice instance manually (without fillable)
            $invoice = new InterInvoice();
            $invoice->customer         = $request->customer;
            $invoice->billing_company  = $request->billing_company;
            $invoice->bank_details     = $request->bank_details;
            $invoice->gst_number       = $request->gst_number;
            $invoice->invoice_range    = $request->invoice_range;
            $invoice->from_date        = $request->from_date;
            $invoice->till_date        = $request->till_date;
            $invoice->service          = $request->service;
            $invoice->vendor           = $request->vendor;
            $invoice->product          = $request->product;
            $invoice->invoice_no       = $request->invoice_no;
            $invoice->invoice_date     = $request->invoice_date;
            $invoice->due_date         = $request->due_date;
            $invoice->note_for_customer = $request->note_for_customer;
            $invoice->save();
            $lastInsertedId = $invoice->id;
            // 2. Create related invoice details
            if ($request->has('awb_select') && is_array($request->awb_select)) {
                foreach ($request->awb_select as $awb) {
                        $bookingdate = Carbon::parse($awb['bookingdate'])->format('Y-m-d');
                        $invoicedetals = new InterInvoiceDetails();
                        $invoicedetals->invoice_id        = $lastInsertedId;
                        $invoicedetals->awb_number        = $awb['forwardingno2'] ?? null;
                        $invoicedetals->booking_date      = $bookingdate;
                        $invoicedetals->forwarding_number = $awb['forwardingno'] ?? null;
                        $invoicedetals->destination       = $awb['destination'] ?? null;
                        $invoicedetals->awb_product       = $awb['product'] ?? null;
                        $invoicedetals->pcs               = $awb['pcss'] ?? null;
                        $invoicedetals->chargeable_weight = $awb['chargeablweight'] ?? null;
                        $invoicedetals->freight_amount    = $awb['freight'] ?? null;
                        $invoicedetals->fsc               = $awb['fscamount'] ?? null;
                        $invoicedetals->grand_total       = $awb['grandTotal'] ?? null;
                        $invoicedetals->save();

                        InterOrderBook::where('forwardingno2', $awb['forwardingno2'])
                          ->update(['created_invoice' => 'yes']);
                }

                // 3. Update status in inter_order_book
                // $forwardingNos = collect($request->awb_select)->pluck('forwardingno2')->toArray();

                // InterOrderBook::whereIn('forwardingno2', $forwardingNos)
                //     ->update(['created_invoice' => 'yes']);
            }

            DB::commit();

            return ApiResponse::success([
                'invoice_id' => $invoice->id,
                'invoice_no' => $invoice->invoice_no
            ], 'Invoice created successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            return ApiResponse::error('Failed to save invoice data.', 500, [
                'error' => $e->getMessage()
            ]);
        }
    }

    // 20-05-2025  shivang
    public function getorderinvoicedata($id){
        $bookorder = InterOrderBook::where('book_id',$id)->first();
        if (!$bookorder) {
            return ApiResponse::error('Order not found.', 404);
        }

        $formatedorder = [
            "invoice_no"        => $bookorder->invoicenumber,
            "invoice_date"      => $bookorder->invoicedate,
            "pcss"              => $bookorder->pcss,
            "actualweight"      => $bookorder->actualweight,
            "volumetericweight" => $bookorder->volumetericweight,
            "shipper_kyctype"   => $bookorder->shipper_kyctype,
            "shipper_kycnumber"       => $bookorder->shipper_kycnumber,
            "shipper_personname"      => $bookorder->shipper_personname,
            "shipper_company"         => $bookorder->shipper_company,
            "shipper_emailaddress"    => $bookorder->shipper_emailaddress,
            "shipper_phoneno"         => $bookorder->shipper_phoneno,
            "shipper_address"         => $bookorder->shipper_address1 .''.$bookorder->shipper_address2.''.
                                          $bookorder->shipper_address3.''.$bookorder->shipper_city.''.$bookorder->shipper_postzipcode,
            "consignee_personname"    => $bookorder->consignee_personname,
            "consignee_company"       => $bookorder->consignee_company,
            "consignee_email"         => $bookorder->consignee_email,
            "phoneno"                 => $bookorder->phoneno,
            "consignee_address"       => $bookorder->consignee_address1.''.$bookorder->consignee_address2.''.
                                         $bookorder->consignee_address3.''.$bookorder->consignee_city.''.$bookorder->consignee_postzipcode
        ];

        $productIds = explode(',', $bookorder->product_id);

        $productIds = array_map('intval', $productIds);

        $products = InterProduct::whereIn('id', $productIds)->get();

        $formatedproduct = $products->map(function($product){
           return [
               'description' => $product->description,
               'unit'        => $product->unit_type,
               'unit_weight' => $product->unit_weight,
               'quantity'    => $product->quantity,
               'unit_rate'   => $product->unit_rates,
               'amount'      => $product->amount,
               'box_no'      => $product->box_no,
               'sr_no'       => $product->sr_no,
           ];
        });

        $dimensionIds = explode(',', $bookorder->dimension_id);

        $dimensionIds = array_map('intval', $dimensionIds);

        $dimensions = InterOrderDimension::whereIn('dimension_id', $dimensionIds)->get();

        $formatteddimension = $dimensions->map(function($dimension){
           return [
              'box_no' => $dimension->box_no,
              'act_weight' => $dimension->actual_wt,
              'l_cm' => $dimension->l_cm,
              'b_cm' => $dimension->b_cm,
              'h_cm' => $dimension->h_cm,
           ];
        });



        return ApiResponse::success([
            'order'    => $formatedorder,
            'products' => $formatedproduct,
            'dimension' => $formatteddimension
        ]);
    }

    // bhupendra 24-05-2025
    public function getAccountsShipper($bookId)
    {
        Log::debug("Processing book_id: $bookId");

        $order = InterOrderBook::where('book_id', $bookId)->first();

        if (!$order) {
            Log::error("No data found for book_id: $bookId");
            return ApiResponse::error("Book ID $bookId not found.");
        }
    //  dd($order);
        $customerParts = preg_split('/\s*-\s*/', $order->customer, 2);
        // dd($customerParts);
        $customerId = trim($customerParts[0] ?? '');
        $customerName = trim($customerParts[1] ?? '');

        $products = InterProduct::whereIn('id', explode(',', $order->product_id))->get();
        $dimensions = InterOrderDimension::whereIn('dimension_id', explode(',', $order->dimension_id))->get();
        $selling = InterSalesBilling::where('book_id', $bookId)->first();
        $customer = InterCustomer::where('code', $customerId)
            ->orWhere('name', $customerName)
            ->first();

        return ApiResponse::success([
            'book_id'   => $bookId,
            'order'     => $order,
            'products'  => $products,
            'dimensions'=> $dimensions,
            'selling'   => $selling,
            'customer'  => $customer,
        ],"Order fetched successfully for book_id: $bookId");
    }



    public function generateBookingLabel($bookId)
    {
        Log::debug("Processing book_id: " . $bookId);

        $orderData = InterOrderBook::where('book_id', $bookId)->first();

        if ($orderData) {
            Log::debug("Order found: " . print_r($orderData->toArray(), true));

            $productIds = explode(',', $orderData->product_id);
            $products = InterProduct::whereIn('id', $productIds)->get();

            $dimensionIds = explode(',', $orderData->dimension_id);
            $dimensions = InterOrderDimension::whereIn('dimension_id', $dimensionIds)->get();

            $responseData = [
                'order' => $orderData,
                'products' => $products,
                'dimensions' => $dimensions,
            ];

            return ApiResponse::success($responseData);
        } else {
            Log::error("No data found for book_id: " . $bookId);
            return ApiResponse::error("Book ID {$bookId} not found.", 404);
        }
    }

    public function getBookingDetails($id)
    {
            Log::debug("Processing book_id: " . $id);

            $order = InterOrderBook::where('book_id', $id)->first();

            if (!$order) {
                Log::error("No data found for book_id: " . $id);
                return ApiResponse::error("Book ID {$id} not found.", 404);
            }

            $productIds = explode(',', $order->product_id);
            $products = InterProduct::whereIn('id', $productIds)->get();

            $dimensionIds = explode(',', $order->dimension_id);
            $dimensions = InterOrderDimension::whereIn('dimension_id', $dimensionIds)->get();

            $selling = InterSalesBilling::where('book_id', $id)->first();


            return ApiResponse::success([
                'book_id' => $id,
                'order' => $order,
                'products' => $products,
                'dimensions' => $dimensions,
                'selling' => $selling,
            ]);
    }

    public function getSingleBookDetails($id)
    {
        Log::debug("Processing single book_id: $id");

        $order = InterOrderBook::where('book_id', $id)->first();

        if ($order) {
            Log::debug('Order found: ', (array)$order);

            $product_ids = explode(',', $order->product_id ?? '');
            $dimension_ids = explode(',', $order->dimension_id ?? '');

            $products = InterProduct::whereIn('id', $product_ids)->get();
            $dimensions = InterOrderDimension::whereIn('dimension_id', $dimension_ids)->get();
            $selling = InterSalesBilling::where('book_id', $id)->first();

            $response = [
                'book_id'    => $id,
                'order'      => $order,
                'products'   => $products,
                'dimensions' => $dimensions,
                'selling'    => $selling,
            ];

            return ApiResponse::success($response);
        } else {
            Log::error("No data found for book_id: $id");
            return ApiResponse::error("No data found for book_id: $id", 404);
        }
    }


    //12-08-25 bhupendra

    public function getintercity()
    {
        $intercity = InterCity::where('status', 1)->get();

        if ($intercity->isEmpty()) {
            return ApiResponse::error('No services found.', 404);
        }

        return ApiResponse::success($intercity, 'City retrieved successfully.');
    }

    public function getintercountry()
    {
        $intercountry = InterCountry::where('status', 1)->get();

        if ($intercountry->isEmpty()) {
            return ApiResponse::error('No services found.', 404);
        }

        return ApiResponse::success($intercountry, 'Country retrieved successfully.');
    }


     public function getinteronecountry($country_id)
    {
        $intercountry = InterCountry::where('country_id', $country_id)->get();

        if ($intercountry->isEmpty()) {
            return ApiResponse::error('No services found.', 404);
        }

        return ApiResponse::success($intercountry, 'Country retrieved successfully.');
    }


       public function getintercountryoneecom($id)
    {
        $intercountryecom = InterCountryEcom::where('ecom_status', 1)->where('ecom_country_id',$id)->get();

        if ($intercountryecom->isEmpty()) {
            return ApiResponse::error('No services found.', 404);
        }

        return ApiResponse::success($intercountryecom, 'Country Ecom retrieved successfully.');
    }

    public function getintercountryecom()
    {
        $intercountryecom = InterCountryEcom::where('ecom_status', 1)->get();

        if ($intercountryecom->isEmpty()) {
            return ApiResponse::error('No services found.', 404);
        }

        return ApiResponse::success($intercountryecom, 'Country Ecom retrieved successfully.');
    }


     public function getintercountryzone($country_id)
    {
        $intercountryzone = InterCountryZone::where('country_id', $country_id)
            ->orderBy('zone_code', 'asc')
            ->get();

        if ($intercountryzone->isEmpty()) {
            return ApiResponse::error('No zones found for this country.', 404);
        }

        return ApiResponse::success($intercountryzone, 'Zones retrieved successfully.');
    }

    public function getServicesChargeEcom($country_id, $weight)
    {
        $results = DB::table('inter_services_ecom')
            ->join('ecom_weight_charge_f2p', 'ecom_weight_charge_f2p.ecom_service_id', '=', 'inter_services_ecom.ecom_service_id')
            ->join('inter_country_weight_ecom as icw1', 'icw1.ecom_weight_id', '=', 'ecom_weight_charge_f2p.zone_to_id')
            ->where('ecom_weight_charge_f2p.zone_from_id', $country_id)
            ->where('icw1.ecom_weight_gm', $weight)
            ->whereNotIn('ecom_weight_charge_f2p.weight_charge_amount', ['', '0', 'N/A', 'n/A', 'N/a', 'n/a', 'na', 'NA'])
            ->where('inter_services_ecom.ecom_status', 'Active')
            ->select('*')
            ->get();

       return ApiResponse::success($results, 'success.');
    }

    // shivang 13-08-2025
    public function getServicesCharge($country_id, $weight, $zone = null)
    {
        $id = '';

        if ($zone !== null) {
            // Get zone name and service_id
            $zonename = DB::table('inter_country_zone')
                ->select('zone_name', 'service_id')
                ->where('zone_id', $zone)
                ->first();

            // Get city id
            $zoneid = DB::table('inter_city_all')
                ->select('id')
                ->where('city_name', $zonename->zone_name)
                ->where('service_id', $zonename->service_id)
                ->first();

            $id = $zoneid->id ?? '';

            // dd($id);

            $query = DB::table('inter_services')
                ->join('zone_weight_charge_f2p', 'zone_weight_charge_f2p.service_partner_id', '=', 'inter_services.service_id')
                ->join('inter_country_weight as icw1', 'icw1.weight_id', '=', 'zone_weight_charge_f2p.zone_to_id')
                // ->join('inter_country_weight as icw2', 'icw2.service_id', '=', 'inter_services.service_id')
                ->where('inter_services.country_id', $country_id)
                ->where('icw1.weight_kg', $weight)
                // ->where('icw2.weight_kg', $weight)
                ->whereNotIn('zone_weight_charge_f2p.weight_charge_amount', ['', '0', 'N/A', 'n/A', 'N/a', 'n/a', 'na', 'NA'])
                ->where('inter_services.ser_status', 'Active');

            if ($id !== '') {
                $query->where(function ($q) use ($id, $zonename) {
                    $q->where('zone_weight_charge_f2p.zone_from_id', $id)
                      ->orWhere('zone_weight_charge_f2p.service_partner_id', '!=', $zonename->service_id);
                });
            } else {
                $query->where('zone_weight_charge_f2p.zone_from_id', '!=', $id)
                      ->orWhere('zone_weight_charge_f2p.service_partner_id', '=', $zonename->service_id);
            }

            $results = $query->get();
        }
        else {

            // Subquery to get service_ids with duplicates
            $ids = DB::table('inter_city_all')
                ->select('service_id')
                ->groupBy('service_id')
                ->havingRaw('COUNT(service_id) > 1')
                ->pluck('service_id');
            // dd($ids);

            $results = DB::table('inter_services')
                ->join('zone_weight_charge_f2p', 'zone_weight_charge_f2p.service_partner_id', '=', 'inter_services.service_id')
                ->join('inter_country_weight as icw1', 'icw1.weight_id', '=', 'zone_weight_charge_f2p.zone_to_id')
                // ->join('inter_country_weight as icw2', 'icw2.service_id', '=', 'inter_services.service_id')
                ->where('inter_services.country_id', $country_id)
                ->where('icw1.weight_kg', $weight)
                // ->where('icw2.weight_kg', $weight)
                ->whereNotIn('zone_weight_charge_f2p.service_partner_id', $ids)
                ->whereNotIn('zone_weight_charge_f2p.weight_charge_amount', ['', '0', 'N/A', 'n/A', 'N/a', 'n/a', 'na', 'NA'])
                ->where('inter_services.ser_status', 'Active')

                ->get();

        }

        // return response()->json($results);
        return ApiResponse::success($results,'success');
    }

    // bhupendra 18-08-2025
    public function getecomeservices()
    {
        $ecomservices = InterServicesEcom::all();
        //  dd($ecomservices);
        if ($ecomservices->isEmpty()) {
            return ApiResponse::error('No service found.', 404);
        }

        return ApiResponse::success($ecomservices, 'Ecom services retrieved successfully.');
    }

    public function storeecomservices(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ecom_service_name' => 'required',
            'ecom_ett' => 'required',
            'ecom_status' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors(), 422);
        }

        $service = new InterServicesEcom();
        $service->ecom_service_name = $request->ecom_service_name;
        $service->ecom_ett = $request->ecom_ett;
        $service->ecom_status = $request->ecom_status;
        $service->save();

        return ApiResponse::success($service, 'Service created successfully.');
    }

    public function editecomservices($id)
    {
        $serviceecome = InterServicesEcom::where('ecom_service_id', $id)->first();

        if (!$serviceecome) {
            return ApiResponse::error('No service found.', 404);
        }

        $formatted = [
            'ecom_service_id' => $serviceecome->ecom_service_id,
            'ecom_service_name' => $serviceecome->ecom_service_name,
            'ecom_ett' => $serviceecome->ecom_ett,
            'ecom_status' => $serviceecome->ecom_status,


        ];

        return ApiResponse::success($formatted, 'service retrieved successfully.');
    }

    public function updateecomservices(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'ecom_service_name' => 'required',
            'ecom_ett' => 'required',
            'ecom_status' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors(), 422);
        }

        $service = InterServicesEcom::find($id);

        if (!$service) {
            return ApiResponse::error('Service not found.', 404);
        }

        $service->ecom_service_name = $request->ecom_service_name;
        $service->ecom_ett = $request->ecom_ett;
        $service->ecom_status = $request->ecom_status;
        $service->save();

        return ApiResponse::success($service, 'Service updated successfully.');
    }

    public function ecomservicestoggleStatus($id) {
        $services = InterServicesEcom::find($id);

        if (!$services) {
            return ApiResponse::error('services not found.', 404);
        }

        $services->ecom_status = $services->ecom_status == 'Active' ? 'InActive' : 'Active';
        $services->save();

        return ApiResponse::success([
            'ecom_service_id' => $services->ecom_service_id,
            'ecom_service_name'  => $services->ecom_service_name,
        ], 'Status toggled successfully.');
    }

    public function servicenameecom($id)
    {


        $ecomservices = InterServicesEcom::find($id);

        // if ($ecomservices->isEmpty()) {
        //     return ApiResponse::error('No service found.', 404);
        // }

        return ApiResponse::success($ecomservices, 'Ecom services retrieved successfully.');
    }

    public function serviceweightecom()
    {
        $weights = InterCountryWeightEcom::all();

        return response()->json([
            'status' => true,
            'data' => $weights
        ]);
    }

    public function getcountryecom()
    {
        $country = InterCountryEcom::all();
        // dd($country);
        return response()->json([
            'status' => true,
            'data' => $country
        ]);
    }

    public function getecomSavedRates($ecom_service_id)
    {
        // dd('test');
        // dd($ecom_service_id);
        $rates = EcomWeightChargeF2p::where('ecom_service_id', $ecom_service_id)->get();
        //  dd($rates);
        return response()->json([
            'status' => true,
            'data' => $rates
        ]);
    }

    public function ecomservicerate(Request $request, $id)
    {
        $rates = $request->all();
        //   dd($rates);

        foreach ($rates as $rate) {
            EcomWeightChargeF2p::updateOrCreate(
                [
                    'ecom_service_id' => $id,
                    'zone_to_id' => $rate['from_id'],      // zone id
                    'zone_from_id' => $rate['to_id'],  // weight id
                ],
                [
                    'weight_charge_amount' => $rate['rate']
                ]
            );
        }

        return response()->json([
            'status' => true,
            'message' => 'Rates submitted successfully.'
        ]);
    }



    public function uploadecomexcel(Request $request, $id)
    {
        try {
            if (!$request->hasFile('excel')) {
                return response()->json(['message' => 'No Excel file uploaded'], 400);
            }

            $file = $request->file('excel');

            if (!$file->isValid()) {
                return response()->json(['message' => 'Invalid Excel file'], 400);
            }

            $path = $file->store('temp');
            $rows = \Maatwebsite\Excel\Facades\Excel::toCollection(null, storage_path("app/" . $path))->first();

            foreach ($rows as $index => $row) {
                if ($index === 0) continue;

                $from_id = $row[1];
                $to_id = $row[3];
                $rate    = $row[4];

                // dd($rate);

                // Save into your table
                EcomWeightChargeF2p::updateOrCreate(
                    [
                        'ecom_service_id' => $id,
                        'zone_to_id' => $to_id,
                        'zone_from_id' => $from_id,
                    ],
                    [
                        'weight_charge_amount' => $rate
                    ]
                );
            }
            return ApiResponse::success(null, 'Rate Changed successfully.');
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    // bhupendra 22-08-2025
    public function getecomcountry()
    {
        $ecomcountry = InterCountryEcom::all();

        if ($ecomcountry->isEmpty()) {
            return ApiResponse::error('No Country found.', 404);
        }

        return ApiResponse::success($ecomcountry, 'Ecom Country retrieved successfully.');
    }

    public function storeecomcountry(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ecom_country_name' => 'required',
            'ecom_status' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors(), 422);
        }

        $contry = new InterCountryEcom();
        $contry->ecom_country_name = $request->ecom_country_name;
        $contry->ecom_status = $request->ecom_status;
        $contry->save();

        return ApiResponse::success($contry, 'Contry created successfully.');
    }


    public function editecomcountry($id)
    {
        $countryecome = InterCountryEcom::where('ecom_country_id', $id)->first();

        if (!$countryecome) {
            return ApiResponse::error('No service found.', 404);
        }

        $formatted = [
            'ecom_country_id' => $countryecome->ecom_country_id,
            'ecom_country_name' => $countryecome->ecom_country_name,
            'ecom_status' => $countryecome->ecom_status,


        ];

        return ApiResponse::success($formatted, 'Country retrieved successfully.');
    }


    public function updateecomcountry(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'ecom_country_name' => 'required',
            'ecom_status' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors(), 422);
        }

        $service = InterCountryEcom::find($id);

        if (!$service) {
            return ApiResponse::error('Country not found.', 404);
        }

        $service->ecom_country_name = $request->ecom_country_name;
        $service->ecom_status = $request->ecom_status;
        $service->save();

        return ApiResponse::success($service, 'Service updated successfully.');
    }

    public function intercountrytoggleStatus($id)
    {
        $country = InterCountryEcom::find($id);
        if (!$country) {
            return ApiResponse::error('Country not found.', 404);
        }

        // toggle
        $country->ecom_status = $country->ecom_status == "1" ? "0" : "1";
        $country->save();

        return ApiResponse::success([
            'ecom_country_id' => $country->ecom_country_id,
            'ecom_status'     => $country->ecom_status,
            'status_text'     => $country->ecom_status == "1" ? 'Active' : 'Inactive',
        ], 'Status toggled successfully.');
    }

    // bhupendra 22-08-2025
    public function uploadvendor(Request $request)
    {
        try {
            if (!$request->hasFile('excel')) {
                return response()->json(['status' => false, 'message' => 'No Excel file uploaded'], 400);
            }

            $file = $request->file('excel');
            $rows = \Maatwebsite\Excel\Facades\Excel::toCollection(null, $file)->first();

            if ($rows->isEmpty()) {
                return response()->json(['status' => false, 'message' => 'Excel file is empty'], 400);
            }

            // dd($rows);
            foreach ($rows as $index => $row) {
                if ($index === 0) continue; // Skip header row

                $vendorName = $row[1];
                $vendorCode = $row[2];
                $status     = $row[3];

                if (empty($vendorCode)) {
                    continue;
                }

                InterVendor::updateOrCreate(
                    ['vendor_code' => $vendorCode], // if vendor exists, update
                    [
                        'vendor_name' => $vendorName,
                        'status'      => strtoupper($status) === 'ACTIVE' ? 'Active' : 'InActive',
                    ]
                );
            }

            return response()->json([
                'status' => true,
                'message' => 'Vendors uploaded/updated successfully',
                'count' => InterVendor::count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    // public function uploadservicess(Request $request)
    // {
    //     try {
    //         if (!$request->hasFile('excel')) {
    //             return response()->json([
    //                 'status' => false,
    //                 'message' => 'No Excel file uploaded'
    //             ], 400);
    //         }

    //         $file = $request->file('excel');
    //         $rows = \Maatwebsite\Excel\Facades\Excel::toCollection(null, $file)->first();

    //         if ($rows->isEmpty()) {
    //             return response()->json([
    //                 'status' => false,
    //                 'message' => 'Excel file is empty'
    //             ], 400);
    //         }

    //         foreach ($rows as $index => $row) {
    //             if ($index === 0) continue; // Skip header row

    //             $parentServiceName   = $row[1];
    //             $displayServiceName  = $row[2];
    //             $serviceName         = $row[3];  // 👈 use this as unique key
    //             $countryId           = $row[4];
    //             $serStatus           = $row[5];
    //             $serviceEttCapital   = $row[6];
    //             $serviceWeightToBe   = $row[7];

    //             if (empty($serviceName)) {
    //                 continue;
    //             }

    //             // ✅ Update if exists (match by service_name), else insert
    //             InterService::updateOrCreate(
    //                 ['service_name' => $serviceName],
    //                 [
    //                     'parent_service_name'  => $parentServiceName,
    //                     'display_service_name' => $displayServiceName,
    //                     'country_id'           => $countryId,
    //                     'ser_status'           => strtoupper($serStatus) === 'ACTIVE' ? 'Active' : 'InActive',
    //                     'service_ett_capital'  => $serviceEttCapital,
    //                     'service_weight_to_be' => $serviceWeightToBe,
    //                 ]
    //             );
    //         }

    //         return response()->json([
    //             'status' => true,
    //             'message' => 'Services uploaded/updated successfully',
    //             'count' => InterService::count()
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Error: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function uploadservicess(Request $request)
    {
        try {
            if (!$request->hasFile('excel')) {
                return response()->json([
                    'status' => false,
                    'message' => 'No Excel file uploaded'
                ], 400);
            }

            $file = $request->file('excel');
            $rows = \Maatwebsite\Excel\Facades\Excel::toCollection(null, $file)->first();

            if ($rows->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Excel file is empty'
                ], 400);
            }

            foreach ($rows as $index => $row) {
                if ($index === 0) continue; // Skip header row

                $parentServiceName   = $row[1];
                $displayServiceName  = $row[2];
                $serviceName         = $row[3];  // 👈 use this as unique key
                // $countryId           = $row[4];
                $countryName         = trim($row[4]);
                $serStatus           = $row[5];
                $serviceEttCapital   = $row[6];
                $serviceWeightToBe   = $row[7];

                if (empty($serviceName)) {
                    continue;
                }
                // dd($countryName );

               $countryId = \App\Models\InterCountry::where('country_name', $countryName)->value('country_id');
                //  dd($countryId);
                // If country not found, skip OR set null
                if (!$countryId) {
                    continue; // or $countryId = null;
                }

                // dd($countryId);

                // ✅ Update if exists (match by service_name), else insert
                InterService::updateOrCreate(
                    ['service_name' => $serviceName],
                    [
                        'parent_service_name'  => $parentServiceName,
                        'display_service_name' => $displayServiceName,
                        // 'country_id'           => $countryId,
                        'country_id'           => $countryId,
                        'ser_status'           => strtoupper($serStatus) === 'ACTIVE' ? 'Active' : 'InActive',
                        'service_ett_capital'  => $serviceEttCapital,
                        'service_weight_to_be' => $serviceWeightToBe,
                    ]
                );
            }

            return response()->json([
                'status' => true,
                'message' => 'Services uploaded/updated successfully',
                'count' => InterService::count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function uploadcustomeerss(Request $request)
    {
        try {
            if (!$request->hasFile('excel')) {
                return response()->json([
                    'status' => false,
                    'message' => 'No Excel file uploaded'
                ], 400);
            }

            $file = $request->file('excel');
            $rows = \Maatwebsite\Excel\Facades\Excel::toCollection(null, $file)->first();

            if ($rows->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Excel file is empty'
                ], 400);
            }

            $inserted = 0;
            $updated  = 0;

            foreach ($rows as $index => $row) {
                if ($index === 0) continue; // skip header

                $customerCode = $row[3]; // 👈 Unique key (Code)

                if (empty($customerCode)) {
                    continue;
                }

                // check if record exists
                $existing = \App\Models\InterCustomer::where('code', $customerCode)->first();

                if ($existing) {
                    // update
                    $existing->update([
                        'name'         => $row[1],
                        'company_name' => $row[2],
                        'origin_hub'   => $row[4],
                        'origin_code'  => $row[5],
                        'email_id'     => $row[6],
                        'pincode'      => $row[7],
                        'city'         => $row[8],
                        'state'        => $row[9],
                        'country'      => $row[10],
                        'contact_no'   => $row[11],
                        'address'      => $row[12],
                        'payment_type' => $row[13],
                        'gst_number'   => $row[14],
                        'status'       => ucfirst(strtolower($row[15])),
                    ]);
                    $updated++;
                } else {
                    // insert new
                    \App\Models\InterCustomer::create([
                        'code'         => $customerCode,
                        'name'         => $row[1],
                        'company_name' => $row[2],
                        'origin_hub'   => $row[4],
                        'origin_code'  => $row[5],
                        'email_id'     => $row[6],
                        'pincode'      => $row[7],
                        'city'         => $row[8],
                        'state'        => $row[9],
                        'country'      => $row[10],
                        'contact_no'   => $row[11],
                        'address'      => $row[12],
                        'payment_type' => $row[13],
                        'gst_number'   => $row[14],
                        'status'       => ucfirst(strtolower($row[15])),
                    ]);
                    $inserted++;
                }
            }

            return response()->json([
                'status'         => true,
                'message'        => 'Customers uploaded/updated successfully',
                'inserted_count' => $inserted,
                'updated_count'  => $updated,
                'total'          => \App\Models\InterCustomer::count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function uploadCountries(Request $request)
    {
        try {
            if (!$request->hasFile('excel')) {
                return response()->json([
                    'status' => false,
                    'message' => 'No Excel file uploaded'
                ], 400);
            }

            $file = $request->file('excel');
            $rows = \Maatwebsite\Excel\Facades\Excel::toCollection(null, $file)->first();

            if ($rows->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Excel file is empty'
                ], 400);
            }

            $inserted = 0;
            $updated  = 0;

            foreach ($rows as $index => $row) {
                if ($index === 0) continue; // Skip header row

                $countryCode = $row[3]; // 👈 unique key (code column)

                if (empty($countryCode)) {
                    continue;
                }

                $existing = \App\Models\InterCountry::where('code', $countryCode)->first();

                if ($existing) {
                    // update existing record
                    $existing->update([
                        // 'country_id'   => $row[0],
                        'country_name' => $row[1],
                        'status'       => $row[2],
                        'dial_code'    => $row[4],
                    ]);
                    $updated++;
                } else {
                    // insert new record
                    \App\Models\InterCountry::create([
                        // 'country_id'   => $row[0],
                        'country_name' => $row[1],
                        'status'       => $row[2],
                        'code'         => $countryCode,
                        'dial_code'    => $row[4],
                    ]);
                    $inserted++;
                }
            }

            return response()->json([
                'status'         => true,
                'message'        => 'Countries uploaded/updated successfully',
                'inserted_count' => $inserted,
                'updated_count'  => $updated,
                'total'          => \App\Models\InterCountry::count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }




}
