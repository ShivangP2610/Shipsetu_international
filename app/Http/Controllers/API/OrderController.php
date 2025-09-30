<?php

namespace App\Http\Controllers\API;


use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\InterOrderBook;
use App\Models\InterProduct;
use App\Models\InterOrderDimension;
use App\Models\InterOrderCancel;
use App\Models\InterSalesBilling;
use App\Models\InterPurchaseBilling;
use App\Models\InterSalesBillingPaid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

use App\Models\ServiceWeight;
use App\Models\InterService;
use App\Models\InterCityAll;
use App\Models\InterCountry;
use App\Models\ZoneWeightChargeF2p;
use App\Models\InterPickup;
use App\Models\InterPincode;

class OrderController extends Controller
{
    public function index()
    {
        // $orders = InterOrderBook::all()->makeHidden(['content','origin','destination','product',
        //                                              'shipmenttype']);

        $orders = InterOrderBook::where('order_status', 'booked')->orderBy('book_id', 'desc')->get()->makeHidden([
            'content',
            'origin',
            'destination',
            'product',
            'shipmenttype',
            'currency',
            'invoicedate',
            'invoicenumber',
            'remarks',
            'paymentmethod',
            'originhub',
            'destinationhub',
            'booking_invoice_type',
            'invoiceOption',
            'note',
            'actualweight',
            'volumetericweight',
            'consignerweight',
            'addweight',
            'chargeablweight',
            'pickupid',
            'product_id',
            'book_charge_main',
            'invoicefile',
            'shipper_uplodkyc',
            'total_final_amount',
            'created_invoice',
            'created_at',
            'updated_at'
        ]);
        foreach ($orders as $order) {
            $dimensionIds = explode(',', $order->dimension_id);
            $dimensions = InterOrderDimension::whereIn('dimension_id', $dimensionIds)->get()->makeHidden([
                'volumrtric_kg',
                'amount',
                'pickup_id',
                'created_at',
                'updated_at'
            ]);
            $order->dimensions = $dimensions;
        }

        return ApiResponse::success($orders, 'Orders fetched successfully');
    }

    public function inter_cancel_order()
    {

        $orders = InterOrderBook::where('order_status', 'cancel')->orderBy('book_id', 'desc')->get()->makeHidden([
            'content',
            'origin',
            'destination',
            'product',
            'shipmenttype',
            'currency',
            'invoicedate',
            'invoicenumber',
            'remarks',
            'paymentmethod',
            'originhub',
            'destinationhub',
            'booking_invoice_type',
            'invoiceOption',
            'note',
            'actualweight',
            'volumetericweight',
            'consignerweight',
            'addweight',
            'chargeablweight',
            'pickupid',
            'product_id',
            'book_charge_main',
            'invoicefile',
            'shipper_uplodkyc',
            'total_final_amount',
            'created_invoice',
            'created_at',
            'updated_at'
        ]);
        foreach ($orders as $order) {
            $dimensionIds = explode(',', $order->dimension_id);
            $dimensions = InterOrderDimension::whereIn('dimension_id', $dimensionIds)->get()->makeHidden([
                'volumrtric_kg',
                'amount',
                'pickup_id',
                'created_at',
                'updated_at'
            ]);
            $order->dimensions = $dimensions;
        }

        return ApiResponse::success($orders, 'Orders fetched successfully');
    }

    public function intercancelorder($id)
    {
        $order = InterOrderBook::where('book_id', $id)->first();

        if ($order) {

            $order->order_status = 'cancel';
            $order->save();
            return ApiResponse::success($order, 'Order Cancelled Successfully');
        } else {
            return ApiResponse::error('Order not found');
        }
    }

    // public function saveInterOrder(Request $request)
    // {


    //     $airway = json_decode($request->input('airway'), true);
    //     $shipper = json_decode($request->input('shipper'), true);
    //     $consignee = json_decode($request->input('consignee'), true);
    //     $dimension = json_decode($request->input('dimension'), true);
    //     $shipmentinvoiceitem = json_decode($request->input('shipmentinvoiceitem'), true);
    //     $shipmentinvoiceitemdata = json_decode($request->input('shipmentinvoiceitemdata'), true);
    //     $shipper_kycupload = $request->file('shipper_kycupload');

    //     $data = array_merge(
    //         $airway ?? [],
    //         $shipper ?? [],
    //         $consignee ?? [],
    //         [ 'shipper_kycupload' => $shipper_kycupload]
    //     );

    //     $validator = Validator::make($data, [
    //         'awbnumber' => 'required',
    //         'service' => 'required',
    //         'origin' => 'required',
    //         'destination' => 'required',
    //         'bookingdate' => 'required|date',
    //         'bookingtime' => 'required',
    //         'vendor' => 'required',
    //         'content' => 'required',
    //         'remarks' => 'required',
    //         'paymentmethod' => 'required',
    //         'originhub' => 'required',
    //         'destinationhub' => 'required',

    //         // Shipper fields
    //         'shipper_company' => 'required',
    //         'shipper_personname' => 'required',
    //         'shipper_address1' => 'required',
    //         'shipper_address2' => 'required',
    //         'shipper_address3' => 'required',
    //         'shipper_postzipcode' => 'required',
    //         'shipper_city' => 'required',
    //         'shipper_statecountry' => 'required',
    //         'shipper_entercountry' => 'required',
    //         'shipper_phoneno' => 'required',
    //         'shipper_emailaddress' => 'required|email',
    //         'shipper_kyctype' => 'required',
    //         'shipper_kycnumber' => 'required',

    //         // Consignee fields
    //         'consignee_company' => 'required',
    //         'consignee_personname' => 'required',
    //         'consignee_address1' => 'required',
    //         'consignee_address2' => 'required',
    //         'consignee_address3' => 'required',
    //         'consignee_postzipcode' => 'required',
    //         'consignee_city' => 'required',
    //         'consignee_statecounty' => 'required',
    //         'consignee_country' => 'required',

    //         'phoneno' => 'required',
    //         'pickupid' => 'nullable|numeric',
    //         'ricivremail' => 'required|email',

    //         // File upload
    //         'shipper_kycupload' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
    //         // 'shipper_kycupload' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',

    //     ]);

    //     // if ($validator->fails()) {
    //     //     return response()->json([
    //     //         'status' => false,
    //     //         'errors' => $validator->errors(),
    //     //         'message' => 'Validation failed'
    //     //     ], 422);
    //     // }

    //     // shivang add this
    //     if ($validator->fails()) {
    //         return ApiResponse::error($validator->errors(), 422);
    //     }
    //     // $validator = Validator::make($request->all(), [
    //     //     'airway.awbNumber' => 'required',
    //     //     'service' => 'required',
    //     //     'origin' => 'required',
    //     //     'destination' => 'required',
    //     //     'bookingdate' => 'required|date',
    //     //     'bookingtime' => 'required',
    //     //     'vendor' => 'required',
    //     //     'content' => 'required',
    //     //     'remarks' => 'required',
    //     //     'paymentmethod' => 'required',
    //     //     'originhub' => 'required',
    //     //     'destinationhub' => 'required',
    //     //     'shipper_company' => 'required',
    //     //     'shipper_personname' => 'required',
    //     //     'shipper_address1' => 'required',
    //     //     'shipper_address2' => 'required',
    //     //     'shipper_postzipcode' => 'required',
    //     //     'shipper_city' => 'required',
    //     //     'shipper_statecountry' => 'required',
    //     //     'shipper_entercountry' => 'required',
    //     //     'shipper_phoneno' => 'required',
    //     //     'shipper_emailaddress' => 'required|email',
    //     //     'shipper_kyctype' => 'required',
    //     //     'shipper_kycnumber' => 'required',
    //     //     'consignee_company' => 'required',
    //     //     'consignee_personname' => 'required',
    //     //     'consignee_address1' => 'required',
    //     //     'consignee_address2' => 'required',
    //     //     'consignee_postzipcode' => 'required',
    //     //     'consignee_city' => 'required',
    //     //     'consignee_statecounty' => 'required',
    //     //     'consignee_country' => 'required',
    //     //     'phoneno' => 'required',
    //     //     'pickupid' => 'required|numeric',
    //     //     'ricivremail' => 'required|email',
    //     //     'consignee_address3' => 'required',
    //     //     'shipper_address3' => 'required',
    //     //     // Other file validations
    //     //     'shipper_uplodkyc' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
    //     // ]);

    //     // if ($validator->fails()) {
    //     //     return ApiResponse::error($validator->errors(), 'Validation errors', 422);
    //     // }

    //     // DB::beginTransaction();

    //     // try {
    //     //     $data = $request->all();
    //     //     // 2. Handle file upload
    //     //     $shipperKycFilePath = null;
    //     //     if ($request->hasFile('shipper_uplodkyc')) {
    //     //         $file = $request->file('shipper_uplodkyc');
    //     //         $filename = 'kyc_' . time() . '.' . $file->getClientOriginalExtension();
    //     //         $file->move(public_path('assets/booking_upload/kyc/'), $filename);
    //     //         $shipperKycFilePath = 'assets/booking_upload/kyc/' . $filename;
    //     //     }

    //     //     // 3. Insert into inter_order_dimension
    //     //     $dimensionIds = [];

    //     //     if (!is_array($request->parcelno)) {
    //     //         throw new \Exception('Invalid dimension data');
    //     //     }

    //     //     foreach ($request->parcelno as $index => $parcelNo) {
    //     //         $dimension = InterOrderDimension::create([
    //     //             'parcel_no' => $parcelNo,
    //     //             'box_no' => $request->boxno[$index],
    //     //             'actual_wt' => $request->actualwt[$index],
    //     //             'l_cm' => $request->lcm[$index],
    //     //             'b_cm' => $request->bcm[$index],
    //     //             'h_cm' => $request->hcm[$index],
    //     //             'volumrtric_kg' => $request->volumetric_weight[$index],
    //     //             'chargeable_kg' => $request->chargeable_weight[$index],
    //     //             'pickup_id' => $data['pickupid'] ?? 0
    //     //         ]);

    //     //         $dimensionIds[] = $dimension->id;
    //     //     }

    //     //     // 4. Insert into inter_product
    //     //     $productIds = [];

    //     //     if (!is_array($request->box_no)) {
    //     //         throw new \Exception('Invalid product data');
    //     //     }

    //     //     foreach ($request->box_no as $index => $boxNo) {
    //     //         $product = InterProduct::create([
    //     //             'invoice_type' => $request->invoice_type_select,
    //     //             'currency' => $request->invoicecurrency,
    //     //             'incoterms' => $request->incoterms,
    //     //             'noil' => $request->noil,
    //     //             'box_no' => $boxNo,
    //     //             'sr_no' => $request->sr_no[$index],
    //     //             'description' => $request->description[$index],
    //     //             'hs_code' => $request->hs_code[$index],
    //     //             'unit_type' => $request->unit_type[$index],
    //     //             'quantity' => $request->quantity[$index],
    //     //             'unit_weight' => $request->unit_weight[$index],
    //     //             'igst' => $request->igst[$index],
    //     //             'unit_rates' => $request->unit_rates[$index],
    //     //             'amount' => $request->amount[$index],
    //     //             'booking_id' => $data['pickupid'] ?? 0
    //     //         ]);

    //     //         $productIds[] = $product->id;
    //     //     }

    //     //     // 5. Insert into inter_order_book
    //     //     $order = InterOrderBook::create([
    //     //         'awbnumber' => $data['awbNumber'],
    //     //         'customer' => $data['customer'] ?? null,
    //     //         'company' => $data['company'] ?? null,
    //     //         'product' => $data['product'] ?? null,
    //     //         'origin' => $data['origin'],
    //     //         'destination' => $data['destination'],
    //     //         'bookingdate' => $data['bookingdate'],
    //     //         'bookingtime' => $data['bookingtime'],
    //     //         'service' => $data['service'],
    //     //         'vendor' => $data['vendor'],
    //     //         'forwardingno' => $data['forwardingno'] ?? null,
    //     //         'forwardingno2' => $data['forwardingno2'] ?? null,
    //     //         'shipmentvalue' => $data['shipmentvalue'] ?? null,
    //     //         'currency' => $data['currency'] ?? null,
    //     //         'invoicedate' => $data['invoicedate'] ?? null,
    //     //         'invoicenumber' => $data['invoicenumber'] ?? null,
    //     //         'content' => $data['content'],
    //     //         'remarks' => $data['remarks'],
    //     //         'paymentmethod' => $data['paymentmethod'],
    //     //         'originhub' => $data['originhub'],
    //     //         'destinationhub' => $data['destinationhub'],
    //     //         'shipper_company' => $data['shipper_company'],
    //     //         'shipper_personname' => $data['shipper_personname'],
    //     //         'shipper_address1' => $data['shipper_address1'],
    //     //         'shipper_address2' => $data['shipper_address2'],
    //     //         'shipper_postzipcode' => $data['shipper_postzipcode'],
    //     //         'shipper_city' => $data['shipper_city'],
    //     //         'shipper_statecountry' => $data['shipper_statecountry'],
    //     //         'shipper_entercountry' => $data['shipper_entercountry'],
    //     //         'shipper_phoneno' => $data['shipper_phoneno'],
    //     //         'shipper_emailaddress' => $data['shipper_emailaddress'],
    //     //         'shipper_kyctype' => $data['shipper_kyctype'],
    //     //         'shipper_kycnumber' => $data['shipper_kycnumber'],
    //     //         'dimension_id' => implode(',', $dimensionIds),
    //     //         'product_id' => implode(',', $productIds),
    //     //         'pickupid' => $data['pickupid'],
    //     //     ]);

    //     //     // 6. Update pickup status
    //     //     DB::table('international_pickup')
    //     //         ->where('id', $data['pickupid'])
    //     //         ->update(['order_status' => 'booked']);

    //     //     DB::commit();

    //     //     return ApiResponse::success([
    //     //         'order_id' => $order->id
    //     //     ], 'Order saved successfully');
    //     // } catch (\Exception $e) {
    //     //     DB::rollBack();

    //     //     return ApiResponse::error([], $e->getMessage(), 500);
    //     // }
    // }

    public function saveInterOrder(Request $request)
    {

        // 1. Decode inputs
        $airway = json_decode($request->input('airway'), true);
        $shipper = json_decode($request->input('shipper'), true);
        $consignee = json_decode($request->input('consignee'), true);
        $dimension = json_decode($request->input('dimension'), true);
        $shipmentItems = json_decode($request->input('shipmentinvoiceitem'), true);
        $shipmentData = json_decode($request->input('shipmentinvoiceitemdata'), true);
        $kycFile = $request->file('shipper_kycupload');


        // 2. Merge inputs
        $data = array_merge(
            $airway ?? [],
            $shipper ?? [],
            $consignee ?? [],
            $dimension ?? [],
            $shipmentItems ?? [],
            $shipmentData ?? [],
            ['shipper_kycupload' => $kycFile]
        );

        // dd($data);
        // 3. Validate merged data
        $validator = Validator::make($data, [
            'awbnumber' => 'required|string',
            'service' => 'required|string',
            'origin' => 'required|string',
            'destination' => 'required|string',
            'bookingdate' => 'required|date',
            'bookingtime' => 'required',
            'vendor' => 'required|string',
            'content' => 'required|string',
            'paymentmethod' => 'required|string',
            'origin_hub' => 'required|string',
            'destination_hub' => 'required|string',

            // Shipper
            'shipper_company' => 'required|string',
            'shipper_name' => 'required|string',
            'shipper_address1' => 'required|string',
            'shipper_address2' => 'required|string',
            // 'shipper_address3' => 'required|string',
            'shipper_zipcode' => 'required',
            'shipper_city' => 'required',
            'shipper_state' => 'required',
            'shipper_country' => 'required',
            'shipper_phoneno' => 'required',
            'shipper_email' => 'required|email',
            'shipper_kyctype' => 'required|string',
            'shipper_kycnumber' => 'required|string',

            // Consignee
            'consignee_company' => 'required|string',
            'consignee_address1' => 'required|string',
            'consignee_address2' => 'required|string',
            // 'consignee_address3' => 'required|string',
            'consignee_zipcode' => 'required',
            'consignee_city' => 'required',
            'consignee_country' => 'required',
            'consignee_phoneno' => 'required',
            'consignee_email' => 'required|email',

            // File
            'shipper_kycupload' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
                'message' => 'Validation failed',
            ], 422);
        }

        DB::beginTransaction();

        try {

            $kycPath = null;
            if ($request->hasFile('shipper_kycupload')) {
                $file = $request->file('shipper_kycupload');
                $filename = 'kyc_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('assets/booking_upload/kyc/'), $filename);
                $kycPath = 'assets/booking_upload/kyc/' . $filename;
            }
            // 5. Save dimensions
            $dimensionIds = [];
            foreach ($data['rows'] ?? [] as $row) {
                $dim = InterOrderDimension::create([
                    'parcel_no' => $row['parcelno'],
                    'box_no' => $row['boxno'],
                    'actual_wt' => $row['actualWeight'],
                    'l_cm' => $row['l'],
                    'b_cm' => $row['b'],
                    'h_cm' => $row['h'],
                    'volumrtric_kg' => $row['volumetricWeight'],
                    'chargeable_kg' => $row['chargebleWeight'],

                ]);

                if (!$dim) {
                    throw new \Exception("Failed to insert dimension row");
                }

                $dimensionIds[] = $dim->dimension_id;
            }

            $productIds = [];

            // dd(['dimensionIds' => $dimensionIds]);

            foreach ($data as $key => $item) {
                if (is_array($item) && isset($item['boxno'], $item['description'], $item['hsncode'])) {
                    $number = (int) str_replace('Box', '', $item['boxno']);
                    $number1 = str_pad($number, 2, '0', STR_PAD_LEFT);

                    $product = InterProduct::create([
                        'invoice_type' => $data['invoice_type'] ?? null,
                        'currency' => $data['invoce_currancy'] ?? null,
                        'incoterms' => $data['incoterms'] ?? null,
                        'termofinvoice' => $data['termofinvoice'] ?? null,
                        'noil' => $data['noil'] ?? null,
                        'box_no' => $number1,
                        'sr_no' => $item['srno'],
                        'description' => $item['description'],
                        'hs_code' => $item['hsncode'],
                        'unit_type' => $item['unittype'],
                        'quantity' => $item['quantity'],
                        'unit_weight' => $item['unitweight'],
                        'unit_rates' => $item['unitrate'],
                        'amount' => $item['amount'],
                        'booking_id' => $data['pickupid'] ?? 0
                    ]);

                    if (!$product) {
                        throw new \Exception("Failed to insert product row");
                    }
                    $productIds[] = $product->id;
                }
            }


            // 7. Save order booking
            $order = InterOrderBook::create([
                'awbnumber' => $data['awbnumber'],
                'customer' => $data['customer'] ?? null,
                'company' => $data['company'] ?? null,
                'service' => $data['service'],
                'origin' => $data['origin'],
                'destination' => $data['destination'],
                'bookingdate' => $data['bookingdate'],
                'bookingtime' => $data['bookingtime'],
                'vendor' => $data['vendor'],
                'forwardingno' => $data['forward_num'] ?? null,
                'forwardingno2' => $data['forward_num2'] ?? null,
                'shipmentvalue' => $data['ship_value'] ?? null,
                'currency' => $data['currency'] ?? null,
                'invoicedate' => $data['invoicedate'] ?? null,
                'invoicenumber' => $data['invoice_no'] ?? null,
                'content' => $data['content'],
                'remarks' => $data['remark'],
                'paymentmethod' => $data['paymentmethod'],
                'originhub' => $data['origin_hub'],
                'destinationhub' => $data['destination_hub'],
                // shivang 27-05-2025
                'product'        => $data['prd_type'],
                'shipmenttype'        => $data['ship_type'],
                'pcss'            => $data['pcsvalue'],
                'actualweight'        => $data['actual_weight'],
                'volumetericweight'        => $data['volumetric_weight'],
                'consignerweight'        => $data['consigner_weight'],
                'chargeablweight'        => $data['chargeble_weight'],

                // Shipper
                'shipper_company' => $data['shipper_company'],
                'shipper_personname' => $data['shipper_name'],
                'shipper_address1' => $data['shipper_address1'],
                'shipper_address2' => $data['shipper_address2'],
                'shipper_address3' => $data['shipper_address3'],
                'shipper_postzipcode' => $data['shipper_zipcode'],
                'shipper_city' => $data['shipper_city'],
                'shipper_statecountry' => $data['shipper_state'],
                'shipper_entercountry' => $data['shipper_country'],
                'shipper_phoneno' => $data['shipper_phoneno'],
                'shipper_emailaddress' => $data['shipper_email'],
                'shipper_kyctype' => $data['shipper_kyctype'],
                'shipper_kycnumber' => $data['shipper_kycnumber'],
                'shipper_uplodkyc' => $kycPath,

                // Consignee
                'consignee_company' => $data['consignee_company'],
                'consignee_personname' => $data['consignee_name'],
                'consignee_address1' => $data['consignee_address1'],
                'consignee_address2' => $data['consignee_address2'],
                'consignee_address3' => $data['consignee_address3'],
                'consignee_postzipcode' => $data['consignee_zipcode'],
                'consignee_city' => $data['consignee_city'],
                'consignee_statecounty' => $data['consignee_state'],
                'consignee_country' => $data['consignee_country'],
                'phoneno' => $data['consignee_phoneno'],
                'consignee_email' => $data['consignee_email'],
                'dimension_id' => implode(',', $dimensionIds),
                'product_id' => implode(',', $productIds),
                'pickupid' => $data['pickupid'] ?? 0,
            ]);

            if (!empty($data['pickup_id'])) {
                InterPickup::where('id', $data['pickup_id'])->update([
                    'order_status' => 'booked'
                ]);
            }
            // dd($order);

            if (!$order) {
                throw new \Exception("Failed to insert order");
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'order_id' => $order->book_id,
                'message' => 'Order saved successfully',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Order failed: ' . $e->getMessage()
            ], 500);
        }
    }

    // shivang 27-05-2025
    public function SaveInterOrderSalesdata(Request $request, $id)
    {

        $salesorder = InterSalesBilling::where('book_id', $id)->first();

        if (!$salesorder) {
            $salesdata = new InterSalesBilling();
            $salesdata->book_id = $id;
            $salesdata->freight = $request->salesdetil['fright'];
            $salesdata->freightPerKg = $request->salesdetil['frightperkg'];
            $salesdata->searchCharge = $request->salesdetil['serchcharge'];
            $salesdata->clearancecharge = $request->salesdetil['clrchrge'];
            $salesdata->extracharge = $request->salesdetil['extracharge'];
            $salesdata->fumigation_certificate = $request->salesdetil['fumichrge'];
            $salesdata->totalothercharges = $request->salesdetil['totalcharge'];
            $salesdata->adjustmentamount = $request->salesdetil['adjustcharge'];
            $salesdata->fscpercentage = $request->salesdetil['fscper'];
            $salesdata->fscamount = $request->salesdetil['fscamount'];
            $salesdata->nontaxableamount = $request->salesdetil['nontex'];
            $salesdata->gst = $request->salesdetil['gst'];
            $salesdata->cgst = $request->salesdetil['cgst'];
            $salesdata->sgst = $request->salesdetil['sgst'];
            $salesdata->taxableamount = $request->salesdetil['taxbleamount'];
            $salesdata->subtotal = $request->salesdetil['totalamount'];
            $salesdata->discountpercentage = $request->salesdetil['discountper'];
            $salesdata->discountamount = $request->salesdetil['discountamount'];
            $salesdata->grandTotal = $request->salesdetil['grandtotal'];
            $salesdata->enableGST = $request->salesdetil['gst_checked'] == true ? 'yes' : '';

            //billingdata weight
            $salesdata->bilingpcs = $request->weightdetials['pcs'];
            $salesdata->bilingactualweight = $request->weightdetials['actualweight'];
            $salesdata->bilingvolumetricweight = $request->weightdetials['volumetricweight'];
            $salesdata->bilingconsignerweight = $request->weightdetials['consiweight'];
            $salesdata->bilingchargeableweight = $request->weightdetials['chargeblweight'];

            //paydetils
            $salesdata->bilingpaidamount = $request->paymentdetails['paidamount'];
            $salesdata->bilingbalanceamount = $request->paymentdetails['balanceamount'];
            $salesdata->remainamount = $request->paymentdetails['remainamount'];
            $salesdata->bilinginvoicedate = $request->paymentdetails['invoicedate'];
            $salesdata->bilinginvoicenumber = $request->paymentdetails['invoiceno'];
            $salesdata->bilinginvoiceremarks     = $request->paymentdetails['invoiceremark'];
            $salesdata->bilingcreditdebitnote = $request->paymentdetails['creditdebitnote'];

            //02-07-2025 shivang
            $salesdata->paymentdate = $request->paymentdetails['paymentdate'];
            $salesdata->paymode = $request->paymentdetails['paymode'];
            $salesdata->paydetails = $request->paymentdetails['paydetails'];

            // remark data
            $salesdata->invoiceremarks1 = $request->invoiceremark['invoiceremark'];
            $salesdata->invoiceremarks2 = $request->invoiceremark['invoiceremark1'];
            $salesdata->invoiceremarks3 = $request->invoiceremark['invoiceremark2'];
            $salesdata->invoiceremarks4 = $request->invoiceremark['invoiceremark3'];


            $salesdata->save();

            // 03-07-2025 shivang add this to add data into inter_salesbilling_paid
            $salesdatabilling = new InterSalesBillingPaid();
            $salesdatabilling->book_id = $id;
            $salesdatabilling->salesbilling_id = $salesdata->salesbilling_id;
            $salesdatabilling->total_amount = $request->salesdetil['grandtotal'];
            $salesdatabilling->paid_amount = $request->paymentdetails['paidamount'];
            $salesdatabilling->balance_amount = $request->paymentdetails['balanceamount'];
            $salesdatabilling->invoice_date = $request->paymentdetails['invoicedate'];
            $salesdatabilling->invoice_no = $request->paymentdetails['invoiceno'];
            $salesdatabilling->payment_date = $request->paymentdetails['paymentdate'];
            $salesdatabilling->payment_mode = $request->paymentdetails['paymode'];
            $salesdatabilling->payment_details = $request->paymentdetails['paydetails'];
            $salesdatabilling->save();

            return ApiResponse::success($salesdata, 'Salesdata created successfully.');
        } else {

            // dd($request->all());
            $salesorder->update([
                'book_id' => $id,
                'freight' => $request->salesdetil['fright'],
                'freightPerKg' => $request->salesdetil['frightperkg'],
                'searchCharge' => $request->salesdetil['serchcharge'],
                'clearancecharge' => $request->salesdetil['clrchrge'],
                'extracharge' => $request->salesdetil['extracharge'],
                'fumigation_certificate' => $request->salesdetil['fumichrge'],
                'totalothercharges' => $request->salesdetil['totalcharge'],
                'adjustmentamount' => $request->salesdetil['adjustcharge'],
                'fscpercentage' => $request->salesdetil['fscper'],
                'fscamount' => $request->salesdetil['fscamount'],
                'nontaxableamount' => $request->salesdetil['nontex'],
                'gst' => $request->salesdetil['gst'],
                'cgst' => $request->salesdetil['cgst'],
                'sgst' => $request->salesdetil['sgst'],
                'taxableamount' => $request->salesdetil['taxbleamount'],
                'subtotal' => $request->salesdetil['totalamount'],
                'discountpercentage' => $request->salesdetil['discountper'],
                'discountamount' => $request->salesdetil['discountamount'],
                'grandTotal' => $request->salesdetil['grandtotal'],
                'enableGST' => $request->salesdetil['gst_checked'] == true ? 'yes' : '',

                // Weight details
                'bilingpcs' => $request->weightdetials['pcs'],
                'bilingactualweight' => $request->weightdetials['actualweight'],
                'bilingvolumetricweight' => $request->weightdetials['volumetricweight'],
                'bilingconsignerweight' => $request->weightdetials['consiweight'],
                'bilingchargeableweight' => $request->weightdetials['chargeblweight'],

                // Payment details
                'bilingpaidamount' => $request->paymentdetails['paidamount'],
                'bilingbalanceamount' => $request->paymentdetails['balanceamount'],
                'remainamount' => $request->paymentdetails['remainamount'],
                'bilinginvoicedate' => $request->paymentdetails['invoicedate'],
                'bilinginvoicenumber' => $request->paymentdetails['invoiceno'],
                'bilinginvoiceremarks' => $request->paymentdetails['invoiceremark'],
                'bilingcreditdebitnote' => $request->paymentdetails['creditdebitnote'],

                'paymentdate' => $request->paymentdetails['paymentdate'],
                'paymode' => $request->paymentdetails['paymode'],
                'paydetails' => $request->paymentdetails['paydetails'],

                // Remarks
                'invoiceremarks1' => $request->invoiceremark['invoiceremark'],
                'invoiceremarks2' => $request->invoiceremark['invoiceremark1'],
                'invoiceremarks3' => $request->invoiceremark['invoiceremark2'],
                'invoiceremarks4' => $request->invoiceremark['invoiceremark3'],
            ]);
            return response()->json([
                'status' => true,
                'order_id' => $id,
                'message' => 'Order Sales Update successfully',
            ]);
        }
    }

    // shivang 27-05-2025
    public function SaveInterOrderpurchasedata(Request $request, $id)
    {

        $dimension = InterOrderBook::select('dimension_id')->where('book_id', $id)->first();
        $dimensionId = null;
        if ($dimension) {
            $dimensionId = $dimension->dimension_id;
        }

        $purchaseorder = InterPurchaseBilling::where('book_id', $id)->first();
        if (!$purchaseorder) {
            $purchasedata = new InterPurchaseBilling();
            $purchasedata->book_id = $id;
            $purchasedata->purchase_company = $request->purchase['company'];
            $purchasedata->dimension_id = $dimensionId;
            $purchasedata->purchase_currency = $request->purchase['currency'];
            $purchasedata->purchase_gst_type = $request->purchase['gsttype'];
            $purchasedata->purchase_gst_applicable = $request->purchase['gst_checked'] ? 'on' : '';
            $purchasedata->purchase_freight = $request->purchase['fright'];
            $purchasedata->purchase_freight_perkg = $request->purchase['frightperkg'];
            $purchasedata->purchase_searchcharge = $request->purchase['searchcharge'];
            $purchasedata->purchase_clearancecharge = $request->purchase['clrchrge'];
            $purchasedata->purchase_extracharge = $request->purchase['extracharge'];
            $purchasedata->purchase_fumigation_certificate = $request->purchase['fumigationcharge'];
            $purchasedata->purchase_totalothercgarge = $request->purchase['totalothercharge'];
            $purchasedata->purchase_adjust_chargees = $request->purchase['adjustcharge'];
            $purchasedata->purchase_fscpercentage = $request->purchase['fscper'];
            $purchasedata->purchase_fsc = $request->purchase['fscamount'];
            $purchasedata->purchase_nontaxableamount = $request->purchase['nontaxable'];
            $purchasedata->purchase_gst = $request->purchase['gst'];
            $purchasedata->purchase_cgst = $request->purchase['cgst'];
            $purchasedata->purchase_sgst = $request->purchase['sgst'];
            $purchasedata->purchase_taxableamount = $request->purchase['taxableamount'];
            $purchasedata->purchase_subtotal = $request->purchase['totalamount'];
            $purchasedata->purchase_discountpercentage = $request->purchase['discountper'];
            $purchasedata->purchase_discountamount = $request->purchase['discountamount'];
            $purchasedata->purchase_grandTotal = $request->purchase['grandtotalpurchase'];
            $purchasedata->enableGST = $request->purchase['gst_checked'] == true ? 'yes' : 'no';

            // vendor details 1
            $purchasedata->purchase_product = $request->vendor['product'];
            $purchasedata->purchase_service = $request->vendor['services'];
            $purchasedata->purchase_vendor = $request->vendor['vendorname'];
            $purchasedata->purchase_origin_zone = $request->vendor['originzone'];
            $purchasedata->purchase_destination = $request->vendor['destinationzone'];
            $purchasedata->purchase_pcs = $request->vendor['pcs'];

            // vendor details 2
            $purchasedata->purchase_actual_weight = $request->weightdata['actualweight'];
            $purchasedata->purchase_cft_id = $request->weightdata['cft_id'];
            $purchasedata->purchase_cft_value = $request->weightdata['cft_value'];
            $purchasedata->purchase_cft_contract = $request->weightdata['contract_id'];
            $purchasedata->purchase_tat = $request->weightdata['tat'];
            $purchasedata->purchase_volume_weight = $request->weightdata['volumetric_weight'];
            $purchasedata->purchase_chargeable_weight = $request->weightdata['chargeble_weight'];

            // invoice remarks
            $purchasedata->invoice1 = $request->vendorremark['vendorremark'];
            $purchasedata->invoiceremarks1 = $request->vendorremark['invoiceremark'];
            $purchasedata->invoice2 = $request->vendorremark['vendorremark1'];
            $purchasedata->invoiceremarks2 = $request->vendorremark['invoiceremark1'];
            $purchasedata->invoice3 = $request->vendorremark['vendorremark2'];
            $purchasedata->invoiceremarks3 = $request->vendorremark['invoiceremark2'];
            $purchasedata->invoice4 = $request->vendorremark['vendorremark3'];
            $purchasedata->invoiceremarks4 = $request->vendorremark['invoiceremark3'];

            $purchasedata->save();

            return ApiResponse::success($purchasedata, 'Purchasedata created successfully.');
        } else {
            $purchaseorder->update([
                'book_id' => $id,
                'purchase_company' => $request->purchase['company'],
                'dimension_id' => $dimensionId,
                'purchase_currency' => $request->purchase['currency'],
                'purchase_gst_type' => $request->purchase['gsttype'],
                'purchase_gst_applicable' => $request->purchase['gst_checked'] ? 'on' : '',
                'purchase_freight' => $request->purchase['fright'],
                'purchase_freight_perkg' => $request->purchase['frightperkg'],
                'purchase_searchcharge' => $request->purchase['searchcharge'],
                'purchase_clearancecharge' => $request->purchase['clrchrge'],
                'purchase_extracharge' => $request->purchase['extracharge'],
                'purchase_fumigation_certificate' => $request->purchase['fumigationcharge'],
                'purchase_totalothercgarge' => $request->purchase['totalothercharge'],
                'purchase_adjust_chargees' => $request->purchase['adjustcharge'],
                'purchase_fscpercentage' => $request->purchase['fscper'],
                'purchase_fsc' => $request->purchase['fscamount'],
                'purchase_nontaxableamount' => $request->purchase['nontaxable'],
                'purchase_gst' => $request->purchase['gst'],
                'purchase_cgst' => $request->purchase['cgst'],
                'purchase_sgst' => $request->purchase['sgst'],
                'purchase_taxableamount' => $request->purchase['taxableamount'],
                'purchase_subtotal' => $request->purchase['totalamount'],
                'purchase_discountpercentage' => $request->purchase['discountper'],
                'purchase_discountamount' => $request->purchase['discountamount'],
                'purchase_grandTotal' => $request->purchase['grandtotalpurchase'],
                'enableGST' => $request->purchase['gst_checked'] == true ? 'yes' : 'no',

                // vendor details 1
                'purchase_product' => $request->vendor['product'],
                'purchase_service' => $request->vendor['services'],
                'purchase_vendor' => $request->vendor['vendorname'],
                'purchase_origin_zone' => $request->vendor['originzone'],
                'purchase_destination' => $request->vendor['destinationzone'],
                'purchase_pcs' => $request->vendor['pcs'],

                // vendor details 2
                'purchase_actual_weight' => $request->weightdata['actualweight'],
                'purchase_cft_id' => $request->weightdata['cft_id'],
                'purchase_cft_value' => $request->weightdata['cft_value'],
                'purchase_cft_contract' => $request->weightdata['contract_id'],
                'purchase_tat' => $request->weightdata['tat'],
                'purchase_volume_weight' => $request->weightdata['volumetric_weight'],
                'purchase_chargeable_weight' => $request->weightdata['chargeble_weight'],

                // invoice remarks
                'invoice1' => $request->vendorremark['vendorremark'],
                'invoiceremarks1' => $request->vendorremark['invoiceremark'],
                'invoice2' => $request->vendorremark['vendorremark1'],
                'invoiceremarks2' => $request->vendorremark['invoiceremark1'],
                'invoice3' => $request->vendorremark['vendorremark2'],
                'invoiceremarks3' => $request->vendorremark['invoiceremark2'],
                'invoice4' => $request->vendorremark['vendorremark3'],
                'invoiceremarks4' => $request->vendorremark['invoiceremark3'],
            ]);
            return response()->json([
                'status' => true,
                'order_id' => $id,
                'message' => 'Order Purchase Update successfully',
            ]);
        }
    }

    // shivang 27-05-2025
    public function gettodaylastawb()
    {
        $today = now()->format('Y-m-d');
        $data = InterOrderBook::whereDate('created_at', $today)->count();
        $awb_number = '';
        if ($data != 0) {
            $today1 = now()->format('dmY');
            $count = $data + 1;
            // $count1 = str_pad($count, 2, '0', STR_PAD_LEFT);
            $awb_number = "ACCS{$count}{$today1}";
        } else {
            $today1 = now()->format('dmY');
            $count = $data + 1;
            // $count1 = str_pad($count, 2, '0', STR_PAD_LEFT);
            $awb_number = "ACCS{$count}{$today1}";
        }

        return ApiResponse::success($awb_number, 'Data fetched successfully.');
    }

    // shivang 27-05-2025
    public function getCallingCode($country)
    {
        if ($country == 'UNITED KINGDOD') {
            $country = 'UNITED KINGDOM';
        }
        $response = Http::get("https://restcountries.com/v3.1/name/{$country}");

        if ($response->successful()) {
            $data = $response->json();
            $root = $data[0]['idd']['root'] ?? '';
            $suffix = $data[0]['idd']['suffixes'][0] ?? '';
            $code = $root . $suffix;

            return response()->json(['code' => $code]);
        } else {
            return response()->json(['error' => 'Failed to fetch calling code'], 500);
        }
    }

    // shivang 30-09-2025

    public function getCallingCodemain($country)
    {
        // Normalize country name if needed
        // if ($country == 'UNITED KINGDOD') {
        //     $country = 'UNITED KINGDOM';
        // }

        // Fetch from your model instead of API
        $countryData = InterCountry::where('code',$country)
            ->first();

        if ($countryData) {
            return response()->json([
                'code' => $countryData->dial_code, // assuming your table has this column
                'country' => $countryData->country_name,
            ]);
        }

        return response()->json([
            'error' => 'Country not found in database'
        ], 404);
    }

    // shivang 27-05-2025
    public function geteditorderdata($id)
    {
        $order = InterOrderBook::where('book_id', $id)->first();
        if (!$order) {
            Log::error("No data found for book_id: " . $id);
            return ApiResponse::error("Book ID {$id} not found.", 404);
        }
        $productIds = explode(',', $order->product_id);
        $products = InterProduct::whereIn('id', $productIds)->get();

        $dimensionIds = explode(',', $order->dimension_id);
        $dimensions = InterOrderDimension::whereIn('dimension_id', $dimensionIds)->get();
        $dimensionscount = InterOrderDimension::whereIn('dimension_id', $dimensionIds)->count();

        $selling = InterSalesBilling::where('book_id', $id)->first();
        $purchase = InterPurchaseBilling::where('book_id', $id)->first();

        return ApiResponse::success([
            'book_id' => $id,
            'order' => $order,
            'products' => $products,
            'dimensions' => $dimensions,
            'selling' => $selling,
            'purchase' => $purchase,
            'count'    => $dimensionscount
        ]);
    }

    // shivang 29-05-2025
    public function updatebookingorder(Request $request, $id)
    {

        $order = InterOrderBook::where('book_id', $id)->first();
        $book_id     = $order->book_id;
        $maindimensionIds = explode(',', $order->dimension_id);
        $mainproductIds  = explode(',', $order->product_id);

        // 1. Decode inputs
        $airway = json_decode($request->input('airway'), true);
        $shipper = json_decode($request->input('shipper'), true);
        $consignee = json_decode($request->input('consignee'), true);
        $dimension = json_decode($request->input('dimension'), true);
        $shipmentItems = json_decode($request->input('shipmentinvoiceitem'), true);
        $shipmentData = json_decode($request->input('shipmentinvoiceitemdata'), true);
        $kycFile = $request->file('shipper_kycupload');


        // 2. Merge inputs
        $data = array_merge(
            $airway ?? [],
            $shipper ?? [],
            $consignee ?? [],
            $dimension ?? [],
            $shipmentItems ?? [],
            $shipmentData ?? [],
            ['shipper_kycupload' => $kycFile]
        );
        // 3. Validate merged data
        $validator = Validator::make($data, [
            'awbnumber' => 'required|string',
            'service' => 'required|string',
            'origin' => 'required|string',
            'destination' => 'required|string',
            'bookingdate' => 'required|date',
            'bookingtime' => 'required',
            'vendor' => 'required|string',
            'content' => 'required|string',
            'paymentmethod' => 'required|string',
            'origin_hub' => 'required|string',
            'destination_hub' => 'required|string',

            // Shipper
            'shipper_company' => 'required|string',
            'shipper_name' => 'required|string',
            'shipper_address1' => 'required|string',
            'shipper_address2' => 'required|string',
            'shipper_address3' => 'required|string',
            'shipper_zipcode' => 'required',
            'shipper_city' => 'required',
            'shipper_state' => 'required',
            'shipper_country' => 'required',
            'shipper_phoneno' => 'required',
            'shipper_email' => 'required|email',
            'shipper_kyctype' => 'required|string',
            'shipper_kycnumber' => 'required|string',

            // Consignee
            'consignee_company' => 'required|string',
            'consignee_address1' => 'required|string',
            'consignee_address2' => 'required|string',
            'consignee_address3' => 'required|string',
            'consignee_zipcode' => 'required',
            'consignee_city' => 'required',
            'consignee_country' => 'required',
            'consignee_phoneno' => 'required',
            'consignee_email' => 'required|email',

            // File
            'shipper_kycupload' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
                'message' => 'Validation failed',
            ], 422);
        }

        DB::beginTransaction();

        try {

            $kycPath = null;
            if ($request->hasFile('shipper_kycupload')) {
                $file = $request->file('shipper_kycupload');
                $filename = 'kyc_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('assets/booking_upload/kyc/'), $filename);
                $kycPath = 'assets/booking_upload/kyc/' . $filename;
            }
            // 5. Save dimensions
            $dimensionIds = [];

            foreach ($data['rows'] ?? [] as $index => $row) {
                $dim = null;

                if (isset($maindimensionIds[$index])) {
                    $dimId = $maindimensionIds[$index];
                    $dim = InterOrderDimension::where('dimension_id', $dimId)->first();
                } else {
                    $dim = InterOrderDimension::where('parcel_no', $row['parcelno'])
                        ->where('box_no', $row['boxno'])->first();
                }

                if ($dim) {
                    $dim->update([
                        'parcel_no'       => $row['parcelno'],
                        'box_no'          => $row['boxno'],
                        'actual_wt'       => $row['actualWeight'],
                        'l_cm'            => $row['l'],
                        'b_cm'            => $row['b'],
                        'h_cm'            => $row['h'],
                        'volumrtric_kg'   => $row['volumetricWeight'],
                        'chargeable_kg'   => $row['chargebleWeight'],
                    ]);
                } else {
                    $dim = InterOrderDimension::create([
                        'parcel_no'       => $row['parcelno'],
                        'box_no'          => $row['boxno'],
                        'actual_wt'       => $row['actualWeight'],
                        'l_cm'            => $row['l'],
                        'b_cm'            => $row['b'],
                        'h_cm'            => $row['h'],
                        'volumrtric_kg'   => $row['volumetricWeight'],
                        'chargeable_kg'   => $row['chargebleWeight'],
                    ]);
                }

                if ($dim) {
                    $dimensionIds[] = $dim->dimension_id;
                }
            }

            $productIds = [];

            foreach ($data as $key => $item) {
                if (is_array($item) && isset($item['boxno'], $item['description'], $item['hsncode'])) {
                    $product = null;

                    if (isset($mainproductIds[$key])) {
                        $product = InterProduct::find($mainproductIds[$key]);
                        if ($product) {
                            $product->update([
                                'invoice_type'    => $data['invoice_type'] ?? null,
                                'currency'        => $data['invoce_currancy'] ?? null,
                                'incoterms'       => $data['incoterms'] ?? null,
                                'termofinvoice'   => $data['termofinvoice'] ?? null,
                                'noil'            => $data['noil'] ?? null,
                                'box_no'          => str_pad((int) str_replace('Box', '', $item['boxno']), 2, '0', STR_PAD_LEFT),
                                'sr_no'           => $item['srno'],
                                'description'     => $item['description'],
                                'hs_code'         => $item['hsncode'],
                                'unit_type'       => $item['unittype'],
                                'quantity'        => $item['quantity'],
                                'unit_weight'     => $item['unitweight'],
                                'unit_rates'      => $item['unitrate'],
                                'amount'          => $item['amount'],
                                'booking_id'      => $data['pickupid'] ?? 0
                            ]);
                        }
                    }

                    if (!$product) {
                        $product = InterProduct::create([
                            'invoice_type'    => $data['invoice_type'] ?? null,
                            'currency'        => $data['invoce_currancy'] ?? null,
                            'incoterms'       => $data['incoterms'] ?? null,
                            'termofinvoice'   => $data['termofinvoice'] ?? null,
                            'noil'            => $data['noil'] ?? null,
                            'box_no'          => str_pad((int) str_replace('Box', '', $item['boxno']), 2, '0', STR_PAD_LEFT),
                            'sr_no'           => $item['srno'],
                            'description'     => $item['description'],
                            'hs_code'         => $item['hsncode'],
                            'unit_type'       => $item['unittype'],
                            'quantity'        => $item['quantity'],
                            'unit_weight'     => $item['unitweight'],
                            'unit_rates'      => $item['unitrate'],
                            'amount'          => $item['amount'],
                            'booking_id'      => $data['pickupid'] ?? 0
                        ]);
                    }

                    if ($product) {
                        $productIds[] = $product->id;
                    }
                }
            }


            // 7. Save order booking
            $order = InterOrderBook::where('book_id', $id)->first();
            if (!$order) {
                return response()->json([
                    'status' => false,
                    'message' => 'Order failed: ' . $id
                ], 500);
            }
            $order->update([
                'awbnumber' => $data['awbnumber'],
                'customer' => $data['customer'] ?? null,
                'company' => $data['company'] ?? null,
                'service' => $data['service'],
                'origin' => $data['origin'],
                'destination' => $data['destination'],
                'bookingdate' => $data['bookingdate'],
                'bookingtime' => $data['bookingtime'],
                'vendor' => $data['vendor'],
                'forwardingno' => $data['forward_num'] ?? null,
                'forwardingno2' => $data['forward_num2'] ?? null,
                'shipmentvalue' => $data['ship_value'] ?? null,
                'currency' => $data['currency'] ?? null,
                'invoicedate' => $data['invoicedate'] ?? null,
                'invoicenumber' => $data['invoice_no'] ?? null,
                'content' => $data['content'],
                'remarks' => $data['remark'],
                'paymentmethod' => $data['paymentmethod'],
                'originhub' => $data['origin_hub'],
                'destinationhub' => $data['destination_hub'],
                // shivang 27-05-2025
                'product'        => $data['prd_type'],
                'shipmenttype'        => $data['ship_type'],
                'pcss'            => $data['pcsvalue'],
                'actualweight'        => $data['actual_weight'],
                'volumetericweight'        => $data['volumetric_weight'],
                'consignerweight'        => $data['consigner_weight'],
                'chargeablweight'        => $data['chargeble_weight'],

                // Shipper
                'shipper_company' => $data['shipper_company'],
                'shipper_personname' => $data['shipper_name'],
                'shipper_address1' => $data['shipper_address1'],
                'shipper_address2' => $data['shipper_address2'],
                'shipper_address3' => $data['shipper_address3'],
                'shipper_postzipcode' => $data['shipper_zipcode'],
                'shipper_city' => $data['shipper_city'],
                'shipper_statecountry' => $data['shipper_state'],
                'shipper_entercountry' => $data['shipper_country'],
                'shipper_phoneno' => $data['shipper_phoneno'],
                'shipper_emailaddress' => $data['shipper_email'],
                'shipper_kyctype' => $data['shipper_kyctype'],
                'shipper_kycnumber' => $data['shipper_kycnumber'],
                'shipper_uplodkyc' => $kycPath ?? $order->shipper_kycupload,

                // Consignee
                'consignee_company' => $data['consignee_company'],
                'consignee_personname' => $data['consignee_name'],
                'consignee_address1' => $data['consignee_address1'],
                'consignee_address2' => $data['consignee_address2'],
                'consignee_address3' => $data['consignee_address3'],
                'consignee_postzipcode' => $data['consignee_zipcode'],
                'consignee_city' => $data['consignee_city'],
                'consignee_statecounty' => $data['consignee_state'],
                'consignee_country' => $data['consignee_country'],
                'phoneno' => $data['consignee_phoneno'],
                'consignee_email' => $data['consignee_email'],
                'dimension_id' => implode(',', $dimensionIds),
                'product_id' => implode(',', $productIds),
                'pickupid' => $data['pickupid'] ?? 0,
            ]);
            // dd($order);

            DB::commit();

            return response()->json([
                'status' => true,
                'order_id' => $order->book_id,
                'message' => 'Order Update successfully',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Order failed: ' . $e->getMessage()
            ], 500);
        }
    }

    //shivang 29-05-2025
    public function updateordersalesdata(Request $request, $id)
    {

        $salesorder = InterSalesBilling::where('book_id', $id)->first();
        if (!$salesorder) {
            return response()->json([
                'status' => false,
                'message' => 'Sales Order not found with Order ID: ' . $id
            ], 500);
        }

        $salesorder->update([
            $salesorder->book_id => $id,
            $salesorder->freight => $request->salesdetil['fright'],
            $salesorder->freightPerKg => $request->salesdetil['frightperkg'],
            $salesorder->searchCharge => $request->salesdetil['serchcharge'],
            $salesorder->clearancecharge => $request->salesdetil['clrchrge'],
            $salesorder->extracharge => $request->salesdetil['extracharge'],
            $salesorder->fumigation_certificate => $request->salesdetil['fumichrge'],
            $salesorder->totalothercharges => $request->salesdetil['totalcharge'],
            $salesorder->adjustmentamount => $request->salesdetil['adjustcharge'],
            $salesorder->fscpercentage => $request->salesdetil['fscper'],
            $salesorder->fscamount => $request->salesdetil['fscamount'],
            $salesorder->nontaxableamount => $request->salesdetil['nontex'],
            $salesorder->gst => $request->salesdetil['gst'],
            $salesorder->cgst => $request->salesdetil['cgst'],
            $salesorder->sgst => $request->salesdetil['sgst'],
            $salesorder->taxableamount => $request->salesdetil['taxbleamount'],
            $salesorder->subtotal => $request->salesdetil['totalamount'],
            $salesorder->discountpercentage => $request->salesdetil['discountper'],
            $salesorder->discountamount => $request->salesdetil['discountamount'],
            $salesorder->grandTotal => $request->salesdetil['grandtotal'],
            $salesorder->enableGST => $request->salesdetil['gst_checked'] == true ? 'yes' : '',

            //billingdata weight
            $salesorder->bilingpcs => $request->weightdetials['pcs'],
            $salesorder->bilingactualweight => $request->weightdetials['actualweight'],
            $salesorder->bilingvolumetricweight => $request->weightdetials['volumetricweight'],
            $salesorder->bilingconsignerweight => $request->weightdetials['consiweight'],
            $salesorder->bilingchargeableweight => $request->weightdetials['chargeblweight'],

            //paydetils
            $salesorder->bilingpaidamount => $request->paymentdetails['paidamount'],
            $salesorder->bilingbalanceamount => $request->paymentdetails['balanceamount'],
            $salesorder->remainamount => $request->paymentdetails['remainamount'],
            $salesorder->bilinginvoicedate => $request->paymentdetails['invoicedate'],
            $salesorder->bilinginvoicenumber => $request->paymentdetails['invoiceno'],
            $salesorder->bilinginvoiceremarks     => $request->paymentdetails['invoiceremark'],
            $salesorder->bilingcreditdebitnote => $request->paymentdetails['creditdebitnote'],

            $salesorder->paymentdate => $request->paymentdetails['paymentdate'],
            $salesorder->paymode => $request->paymentdetails['paymode'],
            $salesorder->paydetails => $request->paymentdetails['paydetails'],
            // remark data
            $salesorder->invoiceremarks1 => $request->invoiceremark['invoiceremark'],
            $salesorder->invoiceremarks2 => $request->invoiceremark['invoiceremark1'],
            $salesorder->invoiceremarks3 => $request->invoiceremark['invoiceremark2'],
            $salesorder->invoiceremarks4 => $request->invoiceremark['invoiceremark3'],
        ]);

        return response()->json([
            'status' => true,
            'order_id' => $id,
            'message' => 'Order Sales Update successfully',
        ]);
    }

    public function ordercount()
    {
        $allorder = InterOrderBook::count();
        $booked = InterOrderBook::where('order_status', 'booked')->count();
        $canceled = InterOrderBook::where('order_status', 'cancel')->count();

        $today     = InterOrderBook::whereDate('created_at', now()->toDateString())->count();
        $todayper = $allorder > 0 ? round(($today / $allorder) * 100, 2) : 0;

        $bookper = $allorder > 0 ? round(($booked / $allorder) * 100, 2) : 0;
        $cancelper = $allorder > 0 ? round(($canceled / $allorder) * 100, 2) : 0;


        return ApiResponse::success([
            'today'      => $today,
            'todayper'   => $todayper,
            'allorder'   => $allorder,
            'booked'     => $booked,
            'canceled'   => $canceled,
            'bookper'    => $bookper,
            'cancelper'  => $cancelper,
        ]);
    }

    public function monthordercount()
    {
        // Get the start and end of the current financial year
        $today = Carbon::now();
        $startYear = $today->month >= 4 ? $today->year : $today->year - 1;

        $startDate = Carbon::create($startYear, 4, 1)->startOfDay();     // April 1st
        $endDate   = Carbon::create($startYear + 1, 3, 31)->endOfDay();  // March 31st next year

        $finalcialyear = $startYear . '-' . ($startYear + 1);

        $monthlyOrders = InterOrderBook::select(
            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
            DB::raw("COUNT(*) as total")
        )
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m')"))
            ->orderBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m')"), 'asc')
            ->get();

        $apr = 0;
        $may = 0;
        $jun = 0;
        $jul = 0;
        $aug = 0;
        $sep = 0;
        $oct = 0;
        $nov = 0;
        $dec = 0;
        $jan = 0;
        $feb = 0;
        $mar = 0;

        foreach ($monthlyOrders as $monthorder) {
            if ($monthorder->month == $startYear . '-04') {
                $apr = $monthorder->total;
            }
            if ($monthorder->month == $startYear . '-05') {
                $may = $monthorder->total;
            }
            if ($monthorder->month == $startYear . '-06') {
                $jun = $monthorder->total;
            }
            if ($monthorder->month == $startYear . '-07') {
                $jul = $monthorder->total;
            }
            if ($monthorder->month == $startYear . '-08') {
                $aug = $monthorder->total;
            }
            if ($monthorder->month == $startYear . '-09') {
                $sep = $monthorder->total;
            }
            if ($monthorder->month == $startYear . '-10') {
                $oct = $monthorder->total;
            }
            if ($monthorder->month == $startYear . '-11') {
                $nov = $monthorder->total;
            }
            if ($monthorder->month == $startYear . '-12') {
                $dec = $monthorder->total;
            }
            if ($monthorder->month == $startYear . '-01') {
                $jan = $monthorder->total;
            }
            if ($monthorder->month == $startYear . '-02') {
                $feb = $monthorder->total;
            }
            if ($monthorder->month == $startYear . '-03') {
                $mar = $monthorder->total;
            }
        }

        return ApiResponse::success([
            'apr'      => $apr,
            'may'      => $may,
            'jun'      => $jun,
            'jul'      => $jul,
            'aug'      => $aug,
            'sep'      => $sep,
            'oct'      => $oct,
            'nov'      => $nov,
            'dec'      => $dec,
            'jan'      => $jan,
            'feb'      => $feb,
            'mar'      => $mar,
            'finalcialyear' => $finalcialyear

        ]);
    }

    // shivang 05-07-2025
    public function serviceweight()
    {
        $weights = ServiceWeight::whereBetween('weight_id', [1, 105])->get();

        return response()->json([
            'status' => true,
            'data' => $weights
        ]);
    }

    public function servicename($id)
    {
        $servicename = InterService::find($id);

        // dd($servicename->service_name);

        return response()->json([
            'status' => true,
            'data' => $servicename->service_name
        ]);
    }

    public function servicezonename($id)
    {
        $zone = InterCityAll::where('service_id', $id)->get();

        return response()->json([
            'status' => true,
            'data' => $zone
        ]);
    }

    // public function servicerate(Request $request, $serviceId){
    //      $result = new ZoneWeightChargeF2p;
    // }

    public function servicerate(Request $request, $serviceId)
    {
        $rates = $request->all();

        // dd($rates);

        foreach ($rates as $rate) {
            ZoneWeightChargeF2p::updateOrCreate(
                [
                    'service_partner_id' => $serviceId,
                    'zone_to_id' => $rate['to_id'],      // zone id
                    'zone_from_id' => $rate['from_id'],  // weight id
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

    public function getSavedRates($serviceId)
    {
        $rates = ZoneWeightChargeF2p::where('service_partner_id', $serviceId)->get();

        return response()->json([
            'status' => true,
            'data' => $rates
        ]);
    }

    public function getSavedRatesforpurchase($serviceId, $weight)
    {

        $cleanWeight = (int) $weight;

        $weightid = ServiceWeight::where('weight_kg', $cleanWeight)->first();
        $fromid = $weightid->weight_id;

        $rates1 = ZoneWeightChargeF2p::where('service_partner_id', $serviceId)
            ->where('zone_from_id', $fromid)
            ->first();

        return response()->json([
            'status' => true,
            'data' => $rates1
        ]);
    }

    // 07-7-2025 shivang
    public function getshipperdata($search = null)
    {
        try {
            $search = trim($search);
            $query = InterOrderBook::select(
                'shipper_company',
                'shipper_personname',
                'shipper_address1',
                'shipper_address2',
                'shipper_address3',
                'shipper_postzipcode',
                'shipper_city',
                'shipper_statecountry',
                'shipper_entercountry',
                'shipper_phoneno',
                'shipper_emailaddress',
                'shipper_kyctype',
                'shipper_kycnumber'
            );
            if (!empty($search)) {
                $query->where('shipper_company', 'LIKE', "%{$search}%");
            }
            $shipper = $query->get();

            if ($shipper->isEmpty()) {
                return ApiResponse::error('No vendors found.', 404);
            }
            return ApiResponse::success($shipper, 'shipper fetched successfully.');
        } catch (\Exception $e) {
            return ApiResponse::error('Something went wrong: ' . $e->getMessage(), 500);
        }
    }

    // consignee 15-9-25
    public function getconsigneedata($search = null)
    {
        try {
            $search = trim($search);

            $query = InterOrderBook::select(
                'consignee_company',
                'consignee_personname',
                'consignee_address1',
                'consignee_address2',
                'consignee_address3',
                'consignee_postzipcode',
                'consignee_city',
                'consignee_statecounty',
                'consignee_country',
                'phoneno',
                'consignee_email',
            );

            if (!empty($search)) {
                $query->where('consignee_company', 'LIKE', "%{$search}%");
            }

            $consignee = $query->get();

            if ($consignee->isEmpty()) {
                return ApiResponse::error('No consignee found.', 404);
            }

            return ApiResponse::success($consignee, 'Consignee fetched successfully.');
        } catch (\Exception $e) {
            return ApiResponse::error('Something went wrong: ' . $e->getMessage(), 500);
        }
    }

    // shivang 07-07-2025
    // public function uploadexcel(Request $request, $id)
    // {
    //     try {
    //         if (!$request->hasFile('excel')) {
    //             return response()->json(['message' => 'No Excel file uploaded'], 400);
    //         }

    //         $file = $request->file('excel');

    //         if (!$file->isValid()) {
    //             return response()->json(['message' => 'Invalid Excel file'], 400);
    //         }

    //         // Get zone ID from DB
    //         $zone = InterCityAll::where('service_id', $id)->first();
    //         if (!$zone) {
    //             return response()->json(['message' => 'Zone not found for this service ID'], 404);
    //         }

    //         $to_id = $zone->id;

    //         $path = $file->store('temp');
    //         $rows = \Maatwebsite\Excel\Facades\Excel::toCollection(null, storage_path("app/" . $path))->first();

    //         foreach ($rows as $index => $row) {
    //             if ($index === 0) continue; // Skip header row

    //             $from_id = $row[0];
    //             $rate    = $row[2];

    //             // Save into your table
    //             ZoneWeightChargeF2p::updateOrCreate(
    //                 [
    //                     'service_partner_id' => $id,
    //                     'zone_to_id' => $to_id,
    //                     'zone_from_id' => $from_id,
    //                 ],
    //                 [
    //                     'weight_charge_amount' => $rate
    //                 ]
    //             );
    //         }
    //         return ApiResponse::success(null, 'Rate Changed successfully.');
    //     } catch (\Exception $e) {
    //         return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
    //     }
    // }

    // shivang new 13-08-2025
    public function uploadexcel(Request $request, $id)
    {
        try {
            if (!$request->hasFile('excel')) {
                return response()->json(['message' => 'No Excel file uploaded'], 400);
            }

            $file = $request->file('excel');

            if (!$file->isValid()) {
                return response()->json(['message' => 'Invalid Excel file'], 400);
            }

            // Get zone ID from DB
            $zone = InterCityAll::where('service_id', $id)->first();
            if (!$zone) {
                return response()->json(['message' => 'Zone not found for this service ID'], 404);
            }

            $from_id = $zone->id;

            $path = $file->store('temp');
            $rows = \Maatwebsite\Excel\Facades\Excel::toCollection(null, storage_path("app/" . $path))->first();

            foreach ($rows as $index => $row) {
                if ($index === 0) continue; // Skip header row

                $to_id = $row[1];
                $rate    = $row[2];

                $weightid = ServiceWeight::where('weight_kg',$to_id)->first();
                $to_id1 = $weightid->weight_id;

                // dd($to_id1);
                // Save into your table
                ZoneWeightChargeF2p::updateOrCreate(
                    [
                        'service_partner_id' => $id,
                        'zone_to_id' => $to_id1,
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

    // shivang 08-07-2025
    public function getsalespaiddata($book_id)
    {
        // dd($book_id);
        $salesdata = InterSalesBillingPaid::select('salesbilling_id')->where('book_id', $book_id)->first();

        $sales_id = $salesdata->salesbilling_id;

        $final_salesdata = InterSalesBillingPaid::where('salesbilling_id', $sales_id)->get();

        $totalAmount = $final_salesdata->sum(function ($item) {
            return (float) $item->total_amount;
        });

        $paidAmount = $final_salesdata->sum(function ($item) {
            return (float) $item->paid_amount;
        });

        $balance_amount = $totalAmount - $paidAmount;


        return response()->json([
            'status' => true,
            'data' => [
                'book_id' => $book_id,
                'salesbilling_id' => $sales_id,
                'balance_amount' => number_format($balance_amount, 2, '.', '')
            ]
        ]);
    }

    public function savesalespaiddata(Request $request)
    {

        $salespaiddata = json_decode($request->input('salespaid'), true);

        $validator = Validator::make($salespaiddata, [
            'payment_date'    => 'required|date',
            'payment_mode'    => 'required|string',
            'paid_amount'     => 'required|numeric',
            'balance_amount'  => 'required|numeric',
        ]);

        // Collect errors
        $errors = $validator->errors()->toArray();

        // If any errors exist, return them
        if (!empty($errors)) {
            return response()->json([
                'status' => false,
                'message' => $errors
            ], 422);
        }

        $salespaid = new InterSalesBillingPaid;
        $salespaid->book_id = $salespaiddata['book_id'];
        $salespaid->salesbilling_id = $salespaiddata['salesbilling_id'];
        $salespaid->total_amount = $salespaiddata['total_amount'];
        $salespaid->paid_amount = $salespaiddata['paid_amount'];
        $salespaid->balance_amount = $salespaiddata['balance_amount'];
        $salespaid->invoice_date = $salespaiddata['invoice_date'];
        $salespaid->invoice_no = $salespaiddata['invoice_no'];
        $salespaid->payment_date = $salespaiddata['payment_date'];
        $salespaid->payment_mode = $salespaiddata['payment_mode'];
        $salespaid->payment_details = $salespaiddata['payment_desc'];
        $salespaid->save();


        return ApiResponse::success($salespaid, 'Sales billing payment saved successfully.');
    }

    // shivang 09-07-2025
    public function getpaidsalesdata($book_id)
    {


        $salesdata = InterSalesBillingPaid::select('salesbilling_id')->where('book_id', $book_id)->first();

        $sales_id = $salesdata->salesbilling_id;

        $final_salesdata = InterSalesBillingPaid::where('salesbilling_id', $sales_id)->get();

        // $totalAmount = $final_salesdata->sum(function ($item) {
        //     return (float) $item->total_amount;
        // });

        // $response = [
        //     'data' => $final_salesdata,
        //     'total_amount' => $totalAmount
        // ];

        return ApiResponse::success($final_salesdata, 'Sales billing payment fetched successfully.');
    }

    public function getpaiddatareports()
    {

        $allPaidRecords = InterSalesBillingPaid::with('orderbooknew')->get();
        $grouped = $allPaidRecords->groupBy('book_id');
        $report = [];
        foreach ($grouped as $group) {

            $firstRecord = $group->first();
             $order = $firstRecord->orderbooknew;
            if (!$order) {
                continue;
            }
            $invoice_no = $firstRecord->invoice_no;
            $invoice_date = $firstRecord->invoice_date;

            $totalamount = $group->sum('total_amount');
            $paidAmount  = $group->sum('paid_amount');
            $status = ($totalamount - $paidAmount) == 0 ? 'Paid' : 'Unpaid';
            $balance_amount = $totalamount - $paidAmount;

            $order = $group->first()->orderbook;

            $report[] = [
                'book_id'  => $firstRecord->book_id,
                'sales_id' => $firstRecord->salesbilling_id,
                'awbnumber' => $order->awbnumber ?? null,
                'customer' => $order->customer ?? null,
                'company' => $order->company ?? null,
                'destination' => $order->destinationhub ?? null,
                'origin'     => $order->originhub ?? null,
                'service'    => $order->service ?? null,
                'forward_no' => $order->forwardingno ?? null,
                'forward_no2' => $order->forwardingno2 ?? null,
                'invoice_no' => $invoice_no,
                'invoice_date' => $invoice_date,
                'total_amount' => $totalamount,
                'paid_amount' => $paidAmount,
                'balance_amount' => $balance_amount,
                'status' => $status,
            ];
        }




        return ApiResponse::success($report, "Data Fetch Successfully", 200);
    }

    public function getsaledetailsdata($book_id, $sale_id)
    {

        $result = InterSalesBillingPaid::where('book_id', $book_id)->orWhere('salesbilling_id', $sale_id)->get();

        return ApiResponse::success($result, 'Sales billing payment fetched successfully.');
    }

    // 12-07-2025
    public function getCustomerDetailsPaid()
    {

        $ordersGrouped = InterOrderBook::all()->where('order_status', 'booked')->groupBy('customer');

        $finalReport = [];

        foreach ($ordersGrouped as $customer => $orders) {

            $totalAmount = 0;
            $totalPaid = 0;

            foreach ($orders as $order) {
                $payments = InterSalesBillingPaid::where('book_id', $order->book_id)->get();

                foreach ($payments as $payment) {
                    $totalAmount += floatval($payment->total_amount);
                    $totalPaid += floatval($payment->paid_amount);
                }
            }

            $finalReport[] = [
                'customer' => $customer,
                'total_amount' => number_format($totalAmount, 2),
                'total_paid' => number_format($totalPaid, 2),
                'total_remaining' => number_format($totalAmount - $totalPaid, 2),
            ];
        }

        // dd($finalReport);
        return ApiResponse::success($finalReport, 'Customer Data Fetch');
        // return response()->json($finalReport);
    }

    public function getcustomerwisedetails($customer)
    {
        $customer = trim($customer);

        $results = InterOrderBook::where('customer', $customer)->where('order_status', 'booked')->get();

        $records = [];
        foreach ($results as $result) {
            $book_id = $result->book_id;

            $paiddata = InterSalesBillingPaid::where('book_id', $book_id)->first();

            $totalamount = InterSalesBillingPaid::where('book_id', $book_id)->sum('total_amount');
            $totalpaid   = InterSalesBillingPaid::where('book_id', $book_id)->sum('paid_amount');


            $balance_amount = $totalamount - $totalpaid;

            if ($balance_amount > 0) {
                $records[] = [
                    'book_id'      => $paiddata->book_id,
                    'sales_id'     => $paiddata->salesbilling_id,
                    'invoice_date' => $paiddata->invoice_date,
                    'invoice_no'   => $paiddata->invoice_no,
                    'total_amount' => $totalamount,
                    'paid_amount'  => $totalpaid,
                    'balance_amount' => $balance_amount
                ];
            }
        }

        return ApiResponse::success($records, "Customer Wise Unpaid Data Fetch");
    }

    public function customerpaiddata(Request $request)
    {

        $request->validate([
            'paid_date' => 'required|date',
            'paid_mode' => 'required|string',
            'paid_details' => 'required|string'
        ]);

        $createdRecords = [];

        foreach ($request->selected_ids as $id) {
            $orders = InterSalesBillingPaid::where('book_id', $id)->get();
            $totalAmount = 0;
            $totalPaid = 0;
            $book_id   = null;
            $sales_id  = null;
            $totalmainamount = 0;
            $totalbalance    = 0;
            $invoice_date = null;
            $invoice_no   = null;

            foreach ($orders as $order) {
                $book_id = $order->book_id;
                $sales_id = $order->salesbilling_id;
                $invoice_date = $order->invoice_date;
                $invoice_no = $order->invoice_no;
                $totalAmount += floatval($order->total_amount);
                $totalPaid += floatval($order->paid_amount);
            }

            $totalpaid1 = $totalAmount - $totalPaid;
            $pay_date   = $request->paid_date;
            $pay_mode   = $request->paid_mode;
            $paid_details   = $request->paid_details;

            $paiddata = new InterSalesBillingPaid();
            $paiddata->book_id = $book_id;
            $paiddata->salesbilling_id = $sales_id;
            $paiddata->total_amount = $totalmainamount;
            $paiddata->paid_amount = $totalpaid1;
            $paiddata->balance_amount = $totalbalance;
            $paiddata->invoice_date = $invoice_date;
            $paiddata->invoice_no = $invoice_no;
            $paiddata->payment_date = $pay_date;
            $paiddata->payment_mode = $pay_mode;
            $paiddata->payment_details = $paid_details;
            $paiddata->save();

            $createdRecords[] = $paiddata;
        }

        return ApiResponse::success($createdRecords, 'Paid Data Saved');
    }

    // 21-07-2025
    public function getcustomerairwaydetails()
    {

        $customersorder = InterOrderBook::with('salesBilling')->where('order_status', 'booked')->get()->groupBy('customer');

        $finalReport = [];

        foreach ($customersorder as $customer => $orders) {

            $totalorder = count($orders);

            $finalReport[] = [
                'customer' => $customer,
                'totalorder' => $totalorder
            ];
        }

        return ApiResponse::success($finalReport, 'Customer Wise Order Fetch SuccessFully');
    }

    public function getcustomerwiseairwaydetails($customer)
    {

        $customer = trim($customer);

        $results = InterOrderBook::with('salesBilling')->where('customer', $customer)->where('order_status', 'booked')->get();

        $orderdata = [];

        foreach ($results as $result) {
            // dd($result);
            $orderdata[] = [
                'awbnumber' => $result->awbnumber,
                'invoicedate' => $result->invoicedate,
                'invoicenumber' => $result->invoicenumber,
                'forwardingno' => $result->forwardingno,
                'forwardingno2' => $result->forwardingno2,
                'destination' => $result->destination,
                'service' => $result->service,
                'total_amount' => optional($result->salesBilling)->grandTotal
            ];
        }

        return ApiResponse::success($orderdata, 'Fetch Data Successfully');
    }

    // 22-07-2025
    public function getpickuporders()
    {

        $response = Http::get('https://shipsetu.com/Api/getpickupdata');

        if ($response->successful()) {
            $orders = $response->json();

            // foreach($orders as $order){
            //     $pickuporder = new InterPickup();
            //     $pickuporder->name  = $order['name'] ?? null;
            //     $pickuporder->mobileno  = $order['mobileno'] ?? null;
            //     $pickuporder->email  = $order['email'] ?? null;
            //     $pickuporder->pickupcity  = $order['pickupcity'] ?? null;
            //     $pickuporder->pickupaddress  = $order['pickupaddress'] ?? null;
            //     $pickuporder->country  = $order['country'] ?? null;
            //     $pickuporder->weight  = $order['weight'] ?? null;
            //     $pickuporder->message  = $order['message'] ?? null;
            //     $pickuporder->ref_num  = $order['ref_num'] ?? null;
            //     $pickuporder->service_id  = $order['service_id'] ?? null;
            //     $pickuporder->service_name  = $order['service_name'] ?? null;
            //     $pickuporder->ecom_country  = $order['ecom_country'] ?? null;
            //     $pickuporder->ecom_service_id  = $order['ecom_service_id'] ?? null;
            //     $pickuporder->service_charge_main  = $order['service_charge_main'] ?? null;
            //     $pickuporder->service_kgcharge_main  = $order['service_kgcharge_main'] ?? null;
            //     $pickuporder->order_status  = $order['order_status'] ?? null;

            //     $pickuporder->save();
            // }

            foreach ($orders as $order) {
                InterPickup::updateOrCreate(
                    [
                        'ref_num'               => $order['ref_num'] ?? null,
                        'name'                  => $order['name'] ?? null,
                        'mobileno'              => $order['mobileno'] ?? null,
                        'email'                 => $order['email'] ?? null,
                        'pickupcity'            => $order['pickupcity'] ?? null,
                        'pickupaddress'         => $order['pickupaddress'] ?? null,
                        'country'               => $order['country'] ?? null,
                        'weight'                => $order['weight'] ?? null,
                        'message'               => $order['message'] ?? null,
                        'service_id'            => $order['service_id'] ?? null,
                        'service_name'          => $order['service_name'] ?? null,
                        'ecom_country'          => $order['ecom_country'] ?? null,
                        'ecom_service_id'       => $order['ecom_service_id'] ?? null,
                        'service_charge_main'   => $order['service_charge_main'] ?? null,
                        'service_kgcharge_main' => $order['service_kgcharge_main'] ?? null,
                        // 'order_status'          => $order['order_status'] ?? null,
                    ]
                );
            }
            return response()->json(['message' => 'Orders created using `new` keyword']);
        } else {

            return response()->json(['error' => 'Failed to fetch data'], 500);
        }
    }

    public function getpickupordersdata()
    {

        $data = InterPickup::where('order_status', 'pickup')->orderBy('id', 'desc')->get();

        return ApiResponse::success($data, 'Pickup Data Fetch Successfully', 200);
    }

    public function getpickupdatabyid($id)
    {

        $data = InterPickup::where('id', $id)->first();

        return ApiResponse::success($data, "Record Fetch Successfully", 200);
    }

    public function interpickuptocancelorder($id)
    {
        $order = InterPickup::where('id', $id)->first();

        if ($order) {
            $order->order_status = 'canceled';
            $order->save();
            return ApiResponse::success($order, 'Order Cancelled Successfully');
        } else {
            return ApiResponse::error('Order not found');
        }
    }

    // 23-07-2025
    public function SaveInterOrderapicall(Request $request)
    {

        // 1. Decode inputs
        $airway = json_decode($request->input('airway'), true);
        $shipper = json_decode($request->input('shipper'), true);
        $consignee = json_decode($request->input('consignee'), true);
        $dimension = json_decode($request->input('dimension'), true);
        $shipmentItems = json_decode($request->input('shipmentinvoiceitem'), true);
        $shipmentData = json_decode($request->input('shipmentinvoiceitemdata'), true);
        $kycFile = $request->file('shipper_kycupload');

        // 2. Merge inputs
        $data = array_merge(
            $airway ?? [],
            $shipper ?? [],
            $consignee ?? [],
            $dimension ?? [],
            $shipmentItems ?? [],
            $shipmentData ?? [],
            ['shipper_kycupload' => $kycFile]
        );

        // 3. Validate merged data  // uncomment after work done
        // $validator = Validator::make($data, [
        //     'awbnumber' => 'required|string',
        //     'service' => 'required|string',
        //     'origin' => 'required|string',
        //     'destination' => 'required|string',
        //     'bookingdate' => 'required|date',
        //     'bookingtime' => 'required',
        //     'vendor' => 'required|string',
        //     'content' => 'required|string',
        //     'paymentmethod' => 'required|string',
        //     'origin_hub' => 'required|string',
        //     'destination_hub' => 'required|string',

        //     // Shipper
        //     'shipper_company' => 'required|string',
        //     'shipper_name' => 'required|string',
        //     'shipper_address1' => 'required|string',
        //     'shipper_address2' => 'required|string',
        //     'shipper_address3' => 'required|string',
        //     'shipper_zipcode' => 'required',
        //     'shipper_city' => 'required',
        //     'shipper_state' => 'required',
        //     'shipper_country' => 'required',
        //     'shipper_phoneno' => 'required',
        //     'shipper_email' => 'required|email',
        //     'shipper_kyctype' => 'required|string',
        //     'shipper_kycnumber' => 'required|string',

        //     // Consignee
        //     'consignee_company' => 'required|string',
        //     'consignee_address1' => 'required|string',
        //     'consignee_address2' => 'required|string',
        //     'consignee_address3' => 'required|string',
        //     'consignee_zipcode' => 'required',
        //     'consignee_city' => 'required',
        //     'consignee_country' => 'required',
        //     'consignee_phoneno' => 'required',
        //     'consignee_email' => 'required|email',

        //     // File
        //     'shipper_kycupload' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        // ]);

        // if ($validator->fails()) {
        //     return response()->json([
        //         'status' => false,
        //         'errors' => $validator->errors(),
        //         'message' => 'Validation failed',
        //     ], 422);
        // }

        DB::beginTransaction();

        try {

            $kycPath = null;
            if ($request->hasFile('shipper_kycupload')) {
                $file = $request->file('shipper_kycupload');
                $filename = 'kyc_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('assets/booking_upload/kyc/'), $filename);
                $kycPath = 'assets/booking_upload/kyc/' . $filename;
            }
            // 5. Save dimensions
            $dimensionIds = [];
            $weights_data_array = [];
            foreach ($data['rows'] ?? [] as $row) {
                $dim = InterOrderDimension::create([
                    'parcel_no' => $row['parcelno'],
                    'box_no' => $row['boxno'],
                    'actual_wt' => $row['actualWeight'],
                    'l_cm' => $row['l'],
                    'b_cm' => $row['b'],
                    'h_cm' => $row['h'],
                    'volumrtric_kg' => $row['volumetricWeight'],
                    'chargeable_kg' => $row['chargebleWeight'],

                ]);

                if (!$dim) {
                    throw new \Exception("Failed to insert dimension row");
                }

                $dimensionIds[] = $dim->dimension_id;
                $weights_data_array[] = $dim;
            }

            $productIds = [];
            $product_data_array = [];
            // dd(['dimensionIds' => $dimensionIds]);
            foreach ($data as $key => $item) {
                if (is_array($item) && isset($item['boxno'], $item['description'], $item['hsncode'])) {
                    $number = (int) str_replace('Box', '', $item['boxno']);
                    $number1 = str_pad($number, 2, '0', STR_PAD_LEFT);

                    $product = InterProduct::create([
                        'invoice_type' => $data['invoice_type'] ?? null,
                        'currency' => $data['invoce_currancy'] ?? null,
                        'incoterms' => $data['incoterms'] ?? null,
                        'termofinvoice' => $data['termofinvoice'] ?? null,
                        'noil' => $data['noil'] ?? null,
                        'box_no' => $number1,
                        'sr_no' => $item['srno'],
                        'description' => $item['description'],
                        'hs_code' => $item['hsncode'],
                        'unit_type' => $item['unittype'],
                        'quantity' => $item['quantity'],
                        'unit_weight' => $item['unitweight'],
                        'unit_rates' => $item['unitrate'],
                        'amount' => $item['amount'],
                        'booking_id' => $data['pickupid'] ?? 0
                    ]);



                    if (!$product) {
                        throw new \Exception("Failed to insert product row");
                    }
                    $productIds[] = $product->id;
                    $product_data_array[] = $product;
                }
            }

            // data to store into array
            $orderdata = [
                'awbnumber' => $data['awbnumber'],
                'customer' => $data['customer'] ?? null,
                'company' => $data['company'] ?? null,
                'service' => $data['service'],
                'origin' => $data['origin'],
                'destination' => $data['destination'],
                'bookingdate' => $data['bookingdate'],
                'bookingtime' => $data['bookingtime'],
                'vendor' => $data['vendor'],
                'forwardingno' => $data['forward_num'] ?? null,
                'forwardingno2' => $data['forward_num2'] ?? null,
                'shipmentvalue' => $data['ship_value'] ?? null,
                'currency' => $data['currency'] ?? null,
                'invoicedate' => $data['invoicedate'] ?? null,
                'invoicenumber' => $data['invoice_no'] ?? null,
                'content' => $data['content'],
                'remarks' => $data['remark'],
                'paymentmethod' => $data['paymentmethod'],
                'originhub' => $data['origin_hub'],
                'destinationhub' => $data['destination_hub'],
                // shivang 27-05-2025
                'product'        => $data['prd_type'],
                'shipmenttype'        => $data['ship_type'],
                'pcss'            => $data['pcsvalue'],
                'actualweight'        => $data['actual_weight'],
                'volumetericweight'        => $data['volumetric_weight'],
                'consignerweight'        => $data['consigner_weight'],
                'chargeablweight'        => $data['chargeble_weight'],

                // Shipper
                'shipper_company' => $data['shipper_company'],
                'shipper_personname' => $data['shipper_name'],
                'shipper_address1' => $data['shipper_address1'],
                'shipper_address2' => $data['shipper_address2'],
                'shipper_address3' => $data['shipper_address3'],
                'shipper_postzipcode' => $data['shipper_zipcode'],
                'shipper_city' => $data['shipper_city'],
                'shipper_statecountry' => $data['shipper_state'],
                'shipper_entercountry' => $data['shipper_country'],
                'shipper_phoneno' => $data['shipper_phoneno'],
                'shipper_emailaddress' => $data['shipper_email'],
                'shipper_kyctype' => $data['shipper_kyctype'],
                'shipper_kycnumber' => $data['shipper_kycnumber'],
                'shipper_uplodkyc' => $kycPath,

                // Consignee
                'consignee_company' => $data['consignee_company'],
                'consignee_personname' => $data['consignee_name'],
                'consignee_address1' => $data['consignee_address1'],
                'consignee_address2' => $data['consignee_address2'],
                'consignee_address3' => $data['consignee_address3'],
                'consignee_postzipcode' => $data['consignee_zipcode'],
                'consignee_city' => $data['consignee_city'],
                'consignee_statecounty' => $data['consignee_state'],
                'consignee_country' => $data['consignee_country'],
                'phoneno' => $data['consignee_phoneno'],
                'consignee_email' => $data['consignee_email'],
                'dimension_id' => implode(',', $dimensionIds),
                'product_id' => implode(',', $productIds),
                'pickupid' => $data['pickupid'] ?? 0,
            ];

            dd($orderdata);
            // call api
            $servicedata = InterService::select('parent_service_name')->where('service_name', $data['service'])->first();
            $parent_service_name = $servicedata->parent_service_name;

            $apiResponse = $this->international_orderbooking_api($orderdata, $weights_data_array, $product_data_array, $parent_service_name);
            // call api end
            dd($apiResponse);

            $mainawb      = $apiResponse['AWBNo'];
            $ForwardingNo = $apiResponse['ForwardingNo'];
            $SkynetAWB    = $apiResponse['SkynetAWB'];
            $lebalurl     = $apiResponse['LabelURL'];

            $orderdata['forwardingno'] = $ForwardingNo;
            $orderdata['forwardingno2'] = $mainawb;
            $orderdata['lebelurl'] = $lebalurl;
            // $orderData['invoicenumber'] = $mainawb;

            // 7. Save order booking
            // shivang 23-07-2025
            $order = InterOrderBook::create($orderdata);

            if (!empty($data['pickup_id'])) {
                InterPickup::where('id', $data['pickup_id'])->update([
                    'order_status' => 'booked'
                ]);
            }
            // dd($order);

            if (!$order) {
                throw new \Exception("Failed to insert order");
            }

            DB::commit();

            // return response()->json([
            //     'status' => true,
            //     'order_id' => $order->book_id,
            //     'message' => 'Order saved successfully',
            // ]);

            return response()->json([
                'status' => true,
                'order_id' => $order->book_id,
                'forward1' => $order->forwardingno,     //   $ForwardingNo
                'forward2' => $order->forwardingno2,  // ; $mainawb
                'message' => 'Order saved successfully',
            ]);


        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Order failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function international_orderbooking_api($orderdata, $weights_data_array, $product_data_array, $parent_service_name)
    {
        $servicename = trim($orderdata['service']);
        $uniqueRefNo = time();

        if ($parent_service_name == 'Skynet') {

            $formattedBookingDate = strtoupper(date('d-M-Y', strtotime($orderdata['bookingdate'])));
            $invoiceDate = strtoupper(date('d-M-Y', strtotime($orderdata['invoicedate'])));

            $destinationcountry = $orderdata['consignee_country'];
            $destinationcountry = explode(" : ", $destinationcountry)[0];

            $shippercountry = $orderdata['shipper_entercountry'];
            $shippercountry = explode(" : ", $shippercountry)[0];

            $shipperstate = $orderdata['shipper_statecountry'];
            $shipperstate = explode(" : ", $shipperstate)[0];

            $shipperPhone = preg_replace('/\D/', '', $orderdata['shipper_phoneno']);
            $shipperPhone = substr($shipperPhone, -10);

            $shipperemail = trim($orderdata['shipper_emailaddress']);
            $reciveremail = trim($orderdata['consignee_email']);


            $receiverstate = $orderdata['consignee_statecounty'];
            $receiverstate = explode(" : ", $receiverstate)[0];

            $weightDetailsArray = [];
            foreach ($weights_data_array as $dimension) {
                $boxNo = $dimension['box_no']; // Get box number

                // Step 2: Create weight details
                $weightDetail = [
                    "Weight" => $dimension['actual_wt'],
                    "Length" => $dimension['l_cm'],
                    "Breadth" => $dimension['b_cm'],
                    "Height" => $dimension['h_cm'],
                    "ItemDescriptionDetails" => [] // Empty initially
                ];

                // Step 3: Find all matching products for this box
                foreach ($product_data_array as $product) {
                    if ($product['box_no'] == $boxNo) { // Match box_no
                        $itemDetails = [
                            "Description" => $product['description'],
                            "HSNNo" => $product['hs_code'],
                            "UOM" => $product['unit_type'],
                            "Unit" => $product['quantity'],
                            "UnitValue" => $product['unit_rates']
                        ];
                        $weightDetail['ItemDescriptionDetails'][] = $itemDetails; // Add product
                    }
                }

                $weightDetailsArray[] = $weightDetail; // Store in final array
            }



            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://api.skynetww.com/api/Client/PacketBooking',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => '{
                "Token": "B25D6198-6885-40CD-9703-9D0FBFB6841F",
                "UserID": "A1013",
                "Password": "Skynet@123",
                "Client": "A1013",
                "RefNo": "' . $uniqueRefNo . '",
                "BookingDate": "' . $formattedBookingDate . '",
                "DestinationCountry": "' . $destinationcountry . '",
                "BillingService": "' . $servicename . '",
                "ShipperName": "' . $orderdata['shipper_personname'] . '",
                "ShipperAddress1": "' . $orderdata['shipper_address1'] . '",
                "ShipperAddress2": "' . $orderdata['shipper_address2'] . '",
                "ShipperAddress3": "' . $orderdata['consignee_address3'] . '",
                "ShipperCountry": "' . $shippercountry . '",
                "ShipperPinCode": "' . $orderdata['shipper_postzipcode'] . '",
                "ShipperState": "' . $shipperstate . '",
                "ShipperCity": "' . $orderdata['shipper_city'] . '",
                "ShipperPhoneNo": "' . $shipperPhone . '",
                "ShipperEmailID": "' . $shipperemail . '",
                "ShipperIEC": "",
                "ShipperGSTIN": "",
                "ShipperPan": "",
                "KycDocumentType": "' . $orderdata['shipper_kyctype'] . '",
                "DocumentNo": "' . $orderdata['shipper_kycnumber'] . '",
                "BankADCode": "",
                "BankAccount": "",
                "BankIFSC": "",
                "RecipientName": "' . $orderdata['consignee_personname'] . '",
                "RecipientAddress1": "' . $orderdata['consignee_address1'] . '",
                "RecipientAddress2": "' . $orderdata['consignee_address2'] . '",
                "RecipientAddress3": "' . $orderdata['consignee_address3'] . '",
                "RecipientPinCode": "' . $orderdata['consignee_postzipcode'] . '",
                "RecipientState": "' . $receiverstate . '",
                "RecipientCity": "' . $orderdata['consignee_city'] . '",
                "RecipientPhoneNo": "' . $orderdata['phoneno'] . '",
                "RecipientEmailID": "' . $reciveremail . '",
                "RecipientContactPerson": "",
                "CSBType": "CSB-4",
                "ShipmentType": "' . $orderdata['shipmenttype'] . '",
                "ReasonforExport": "' . $product_data_array[0]['noil'] . '",
                "Incoterms": "' . $product_data_array[0]['incoterms'] . '",
                "TermofInovice": "' . $product_data_array[0]['termofinvoice'] . '",
                "InvoiceNo": "' . $orderdata['awbnumber'] . '",
                "InvoiceDate": "' . $invoiceDate . '",
                "WhetherunderMEISscheme": "NO",
                "TotalIGSTpaidIfAny": "",
                "WhetherAgainstBondorLUT": "NO",
                "LUTNumber": "",
                "LUTIssueDate": "",
                "LUTTillDate": "",
                "NotPlIndicate": "NO",
                "PCS": "' . $orderdata['pcss'] . '",
                "ActualWeight": "' . $orderdata['actualweight'] . '",
                "InvoiceValue": "' . $orderdata['shipmentvalue'] . '",
                "InvoiceCurrency": "' . $orderdata['currency'] . '",
                "Description": "' . $orderdata['content'] . '",
                "WeightDetails": ' . json_encode($weightDetailsArray, JSON_UNESCAPED_SLASHES) . '
            }
            ',
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json'
                ),
            ));

            $response = curl_exec($curl);

            curl_close($curl);

            $data = json_decode($response, true);

            if ($data && isset($data['Status']) && $data['Status'] == "1") {
                // Extract required details
                $awbNo = $data['AWBNo'] ?? null;
                $skynetAWB = $data['SkynetAWB'] ?? null;
                $labelUrl = $data['LabelURL'] ?? null;

                // Check if ThirdPartyLabel exists
                $forwardingNo = null;
                if (!empty($data['ThirdPartyLabel']) && is_array($data['ThirdPartyLabel'])) {
                    $forwardingNo = $data['ThirdPartyLabel'][0]['ForwardingNo'] ?? null;
                }

                // Prepare return array
                $result = [
                    "AWBNo" => $awbNo,
                    "SkynetAWB" => $skynetAWB,
                    "LabelURL" => $labelUrl,
                    "ForwardingNo" => $forwardingNo
                ];

                return $result;
                // echo json_encode($result, JSON_PRETTY_PRINT);
            } else {
                echo json_encode(["error" => "Failed to fetch data or response is not successful."]);
            }
        }
        // else if ($parent_service_name == 'ACX')    // call acx api
        // {

        //     $curl = curl_init();

        //     curl_setopt_array($curl, array(
        //         CURLOPT_URL => 'http://admin.acxintl.in/docket_api/get_token',
        //         CURLOPT_RETURNTRANSFER => true,
        //         CURLOPT_ENCODING => '',
        //         CURLOPT_MAXREDIRS => 10,
        //         CURLOPT_TIMEOUT => 0,
        //         CURLOPT_FOLLOWLOCATION => true,
        //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //         CURLOPT_CUSTOMREQUEST => 'POST',
        //         CURLOPT_POSTFIELDS => '{
        //             "company_id": 16,
        //             "email": "DOLLARINTL@GMAIL.COM",
        //             "password": "dol@123"
        //         }',
        //         CURLOPT_HTTPHEADER => array(
        //             'Content-Type: application/json',
        //             'Cookie: ci_sessions=5k0dv8vma54de86bla3iubk97ocjgn8e'
        //         ),
        //     ));

        //     $response = curl_exec($curl);

        //     curl_close($curl);
        //     // echo json_decode($response,true);
        //     $data = json_decode($response, true);


        //     if (isset($data) && isset($data['success']) && $data['success'] == '1') {

        //         if (!empty($data['data'])) {

        //             $logintokan = $data['data']['token'];
        //             $customer_id = $data['data']['customer_id'];


        //             $formattedBookingDate = strtoupper(date('Y-m-d', strtotime($orderdata['bookingdate'])));
        //             $invoiceDate = strtoupper(date('Y-m-d', strtotime($orderdata['invoicedate'])));

        //             $destinationcountry = $orderdata['consignee_country'];
        //             $destinationcountry = explode(" : ", $destinationcountry)[0];

        //             $shippercountry = $orderdata['shipper_entercountry'];
        //             $shippercountry = explode(" : ", $shippercountry)[0];

        //             $shipperstate = $orderdata['shipper_statecountry'];
        //             $shipperstate = explode(" : ", $shipperstate)[0];

        //             $product_code = $orderdata['product'];
        //             $product_code = explode(" - ", $product_code)[0];

        //             $booking_time = $orderdata['bookingtime'];
        //             $booking_time = date('H:i:s', strtotime($booking_time));

        //             $shipperPhone = preg_replace('/\D/', '', $orderdata['shipper_phoneno']);
        //             $shipperPhone = substr($shipperPhone, -10);

        //             $shipperemail = trim($orderdata['shipper_emailaddress']);
        //             $reciveremail = trim($orderdata['consignee_email']);

        //             $receivercountry = $orderdata['consignee_country'];
        //             $receivercountry = explode(" : ", $receivercountry)[0];


        //             $doketitem = [];
        //             foreach ($weights_data_array as $dimension) {
        //                 $weightDetail = [
        //                     "actual_weight" => $dimension['actual_wt'],
        //                     "length" => $dimension['l_cm'],
        //                     "width" => $dimension['b_cm'],
        //                     "height" => $dimension['h_cm'],
        //                     "number_of_boxes" => $dimension['box_no'],

        //                 ];
        //                 $doketitem[] = $weightDetail;
        //             }
        //             // print_r(json_encode($doketitem, JSON_UNESCAPED_SLASHES));

        //             $free_form_line_items = [];
        //             foreach ($product_data_array as $product) {

        //                 $itemDetails = [
        //                     "total" => $product['amount'],
        //                     "no_of_packages" => $product['sr_no'],
        //                     "box_no" => $product['box_no'],
        //                     "rate" => $product['unit_rates'],
        //                     "hscode" => $product['hs_code'],
        //                     "description" => $product['description'],
        //                     "unit_of_measurement" => $product['unit_type'],
        //                     "unit_weight" => $product['unit_weight'],
        //                     "igst_amount" => $product['igst'] ? $product['igst'] : "0.00"
        //                 ];

        //                 $free_form_line_items[] = $itemDetails;
        //             }

        //             $new_docket_free_form_invoice = ($product_code === 'NonDox') ? '0' : '';

        //             $shipper_city = trim($orderdata['shipper_city']);
        //             $shipper_city = ucfirst(strtolower($shipper_city));


        //             // call  book order api

        //             $curl = curl_init();

        //             curl_setopt_array($curl, array(
        //                 CURLOPT_URL => 'http://admin.acxintl.in/docket_api/create_docket',
        //                 CURLOPT_RETURNTRANSFER => true,
        //                 CURLOPT_ENCODING => '',
        //                 CURLOPT_MAXREDIRS => 10,
        //                 CURLOPT_TIMEOUT => 0,
        //                 CURLOPT_FOLLOWLOCATION => true,
        //                 CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //                 CURLOPT_CUSTOMREQUEST => 'POST',
        //                 CURLOPT_POSTFIELDS => '{
        //                             "tracking_no": "' . $orderdata['awbnumber'] . '",
        //                             "customer_id": "' . $customer_id . '",
        //                             "origin_code": "' . $shippercountry . '",
        //                             "product_code": "' . $product_code . '",
        //                             "destination_code": "' . $destinationcountry . '",
        //                             "booking_date": "' . $formattedBookingDate . '",
        //                             "booking_time": "' . $booking_time . '",
        //                             "pcs": "' . $orderdata['pcss'] . '",
        //                             "shipment_value": "' . $orderdata['shipmentvalue'] . '",
        //                             "shipment_value_currency": "' . $orderdata['currency'] . '",
        //                             "actual_weight": "' . $orderdata['actualweight'] . '",
        //                             "shipment_invoice_no": "' . $orderdata['invoicenumber'] . '",
        //                             "shipment_invoice_date": "' . $invoiceDate . '",
        //                             "shipment_content": "' . $orderdata['content'] . '",
        //                             "remark": "",
        //                             "new_docket_free_form_invoice": "' . $new_docket_free_form_invoice . '",
        //                             "free_form_invoice_type_id": "",
        //                             "free_form_currency": "",
        //                             "terms_of_trade": "",
        //                             "free_form_note_master_code": "",
        //                             "entry_type": 2,
        //                             "api_service_code": "' . $servicename . '",
        //                             "shipper_name": "' . $orderdata['shipper_personname'] . '",
        //                             "shipper_company_name": "' . $orderdata['shipper_company'] . '",
        //                             "shipper_contact_no": "' . $shipperPhone . '",
        //                             "shipper_email": "' . $shipperemail . '",
        //                             "shipper_address_line_1": "' . $orderdata['shipper_address1'] . '",
        //                             "shipper_address_line_2": "' . $orderdata['shipper_address2'] . '",
        //                             "shipper_address_line_3": "' . $orderdata['shipper_address3'] . '",
        //                             "shipper_city": "' . $shipper_city . '",
        //                             "shipper_state": "' . $shipperstate . '",
        //                             "shipper_country": "' . $shippercountry . '",
        //                             "shipper_zip_code": "' . $orderdata['shipper_postzipcode'] . '",
        //                             "shipper_gstin_type": "' . $orderdata['shipper_kyctype'] . '",
        //                             "shipper_gstin_no": "' . $orderdata['shipper_kycnumber'] . '",
        //                             "consignee_name": "' . $orderdata['consignee_personname'] . '",
        //                             "consignee_company_name": "' . $orderdata['consignee_company'] . '",
        //                             "consignee_contact_no": "' . $orderdata['phoneno'] . '",
        //                             "consignee_email": "' . $reciveremail . '",
        //                             "consignee_address_line_1": "' . $orderdata['consignee_address1'] . '",
        //                             "consignee_address_line_2": "' . $orderdata['consignee_address2'] . '",
        //                             "consignee_address_line_3": "' . $orderdata['consignee_address3'] . '",
        //                             "consignee_city": "' . $orderdata['consignee_city'] . '",
        //                             "consignee_state": "",
        //                             "consignee_country": "' . $receivercountry . '",
        //                             "consignee_zip_code": "' . $orderdata['consignee_postzipcode'] . '",
        //                             "consignee_gstin_type": "",
        //                             "consignee_gstin_no": "",
        //                             "dhl_otp":"",
        //                             "docket_items": ' . json_encode($doketitem, JSON_UNESCAPED_SLASHES) . ',
        //                             "free_form_line_items": ' . json_encode($free_form_line_items, JSON_UNESCAPED_SLASHES) . ',
        //                             "kyc_details": [],
        //                             "multiple_invoice" : []
        //                         }',
        //                 CURLOPT_HTTPHEADER => array(
        //                     'Authorization: Bearer ' . $logintokan,
        //                     'Content-Type: application/json'
        //                 ),
        //             ));

        //             $response = curl_exec($curl);

        //             curl_close($curl);

        //             $responseData = json_decode($response, true);

        //             // echo "<pre>";
        //             // print_r($responseData);
        //             // echo "</pre>";


        //             if (!empty($responseData['success']) && $responseData['success'] === true) {

        //                 // Extract fields
        //                 $docket_id = $responseData['data']['docket_id'] ?? null;
        //                 $awb_no    = $responseData['data']['awb_no'] ?? null;
        //                 $label     = $responseData['labels'][0]['label'] ?? null; // base64 string


        //                 $labelUrl = null;

        //                 if ($label) {
        //                     // Define file name and path
        //                     $filename = 'label_' . $awb_no . '.pdf';
        //                     $directory = public_path('assets/api_label'); // Correct folder
        //                     $filePath = $directory . '/' . $filename;

        //                     // Ensure the folder exists
        //                     if (!file_exists($directory)) {
        //                         mkdir($directory, 0755, true);
        //                     }

        //                     // Save decoded base64 string to PDF
        //                     file_put_contents($filePath, base64_decode($label));

        //                     // Public URL
        //                     $labelUrl = url('assets/api_label/' . $filename); // Correct URL
        //                 }

        //                 $result = [
        //                     "AWBNo" => $awb_no,
        //                     "SkynetAWB" => $docket_id,
        //                     "LabelURL" => $labelUrl,
        //                     "ForwardingNo" => ''
        //                 ];

        //                 // echo "<pre>";
        //                 // print_r($result);
        //                 // echo "</pre>";
        //                 // exit();

        //                 return $result;
        //             }
        //         }
        //     }
        // }
        // else if($parentName == 'Star Door-To-Door'){


        //     $curl = curl_init();

        //     curl_setopt_array($curl, array(
        //       CURLOPT_URL => 'http://admin.stardoortodoor.com/docket_api/get_token',
        //       CURLOPT_RETURNTRANSFER => true,
        //       CURLOPT_ENCODING => '',
        //       CURLOPT_MAXREDIRS => 10,
        //       CURLOPT_TIMEOUT => 0,
        //       CURLOPT_FOLLOWLOCATION => true,
        //       CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //       CURLOPT_CUSTOMREQUEST => 'POST',
        //       CURLOPT_POSTFIELDS =>'{
        //         "company_id": 35,
        //         "email": "accs_surat@gmail.com",
        //         "password": "accs_surat@gmail.com"
        //     }',
        //       CURLOPT_HTTPHEADER => array(
        //         'Content-Type: application/json',
        //         'Cookie: ci_sessions=u0himap1hqm0gasq47p3etsjudkkm7bp'
        //       ),
        //     ));

        //     $response = curl_exec($curl);

        //     curl_close($curl);
        //     $data = json_decode($response,true);

        //     if(isset($data) && isset($data['success']) && $data['success'] == '1')
        //     {
        //         if(!empty($data['data'])){
        //             $logintokan = $data['data']['token'];
        //             $customer_id = $data['data']['customer_id'];


        //             $formattedBookingDate = strtoupper(date('Y-m-d', strtotime($orderData['bookingdate'])));
        //             $invoiceDate = strtoupper(date('Y-m-d', strtotime($orderData['invoicedate'])));

        //             $destinationcountry = $orderData['consignee_country'];
        //             $destinationcountry = explode(" : ", $destinationcountry)[0];

        //             $shippercountry = $orderData['shipper_entercountry'];
        //             $shippercountry = explode(" : ", $shippercountry)[0];

        //             $shipperstate = $orderData['shipper_statecountry'];
        //             $shipperstate = explode(" : ", $shipperstate)[0];

        //             $product_code = $orderData['product'];
        //             $product_code = explode(" - ", $product_code)[0];

        //             $booking_time = $orderData['bookingtime'];
        //             $booking_time = date('H:i:s', strtotime($booking_time));

        //             $shipperPhone = preg_replace('/\D/', '', $orderData['shipper_phoneno']);
        //             $shipperPhone = substr($shipperPhone, -10);

        //             $shipperemail = trim($orderData['shipper_emailaddress']);
        //             $reciveremail = trim($orderData['consignee_email']);

        //             $receivercountry = $orderData['consignee_country'];
        //             $receivercountry = explode(" : ",$receivercountry)[0];


        //             $doketitem = [];
        //             foreach($weights_data_array as $dimension)
        //             {
        //                 $weightDetail = [
        //                     "actual_weight" => $dimension['actual_wt'],
        //                     "length" => $dimension['l_cm'],
        //                     "width" => $dimension['b_cm'],
        //                     "height" => $dimension['h_cm'],
        //                     "number_of_boxes" => $dimension['box_no'],

        //                 ];
        //                 $doketitem[] = $weightDetail;

        //             }
        //             // print_r(json_encode($doketitem, JSON_UNESCAPED_SLASHES));

        //             $free_form_line_items = [];
        //             foreach ($product_data_array as $product)
        //             {

        //                 $itemDetails = [
        //                     "total" => $product['amount'],
        //                     "no_of_packages" => $product['sr_no'],
        //                     "box_no" => $product['box_no'],
        //                     "rate" => $product['unit_rates'],
        //                     "hscode" => $product['hs_code'],
        //                     "description" => $product['description'],
        //                     "unit_of_measurement" => $product['unit_type'],
        //                     "unit_weight" => $product['unit_weight'],
        //                     "igst_amount" => $product['igst'] ? $product['igst'] : "0.00"
        //                 ];

        //                 $free_form_line_items[] = $itemDetails;

        //             }

        //             $new_docket_free_form_invoice = ($product_code === 'NonDox') ? '0' : '';

        //             $shipper_city = trim($orderData['shipper_city']);
        //             $shipper_city = ucfirst(strtolower($shipper_city));

        //             // here call star booking api

        //             $curl = curl_init();

        //             curl_setopt_array($curl, array(
        //               CURLOPT_URL => 'http://admin.stardoortodoor.com/docket_api/create_docket',
        //               CURLOPT_RETURNTRANSFER => true,
        //               CURLOPT_ENCODING => '',
        //               CURLOPT_MAXREDIRS => 10,
        //               CURLOPT_TIMEOUT => 0,
        //               CURLOPT_FOLLOWLOCATION => true,
        //               CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //               CURLOPT_CUSTOMREQUEST => 'POST',
        //               CURLOPT_POSTFIELDS =>'{
        //                             "tracking_no": "'.$orderData['awbnumber'].'",
        //                             "customer_id": "'.$customer_id.'",
        //                             "origin_code": "'.$shippercountry.'",
        //                             "product_code": "'.$product_code.'",
        //                             "destination_code": "'.$destinationcountry.'",
        //                             "booking_date": "'.$formattedBookingDate.'",
        //                             "booking_time": "'.$booking_time.'",
        //                             "pcs": "'.$orderData['pcss'].'",
        //                             "shipment_value": "'.$orderData['shipmentvalue'].'",
        //                             "shipment_value_currency": "'.$orderData['currency'].'",
        //                             "actual_weight": "'.$orderData['actualweight'].'",
        //                             "shipment_invoice_no": "'.$orderData['invoicenumber'].'",
        //                             "shipment_invoice_date": "'.$invoiceDate.'",
        //                             "shipment_content": "'.$orderData['content'].'",
        //                             "remark": "",
        //                             "new_docket_free_form_invoice": "'.$new_docket_free_form_invoice.'",
        //                             "free_form_invoice_type_id": "",
        //                             "free_form_currency": "",
        //                             "terms_of_trade": "",
        //                             "free_form_note_master_code": "",
        //                             "entry_type": 2,
        //                             "api_service_code": "'.$servicename.'",
        //                             "shipper_name": "'.$orderData['shipper_personname'].'",
        //                             "shipper_company_name": "'.$orderData['shipper_company'].'",
        //                             "shipper_contact_no": "'.$shipperPhone.'",
        //                             "shipper_email": "'.$shipperemail.'",
        //                             "shipper_address_line_1": "'.$orderData['shipper_address1'].'",
        //                             "shipper_address_line_2": "'.$orderData['shipper_address2'].'",
        //                             "shipper_address_line_3": "'.$orderData['shipper_address3'].'",
        //                             "shipper_city": "'.$shipper_city.'",
        //                             "shipper_state": "'.$shipperstate.'",
        //                             "shipper_country": "'.$shippercountry.'",
        //                             "shipper_zip_code": "'.$orderData['shipper_postzipcode'].'",
        //                             "shipper_gstin_type": "'.$orderData['shipper_kyctype'].'",
        //                             "shipper_gstin_no": "'.$orderData['shipper_kycnumber'].'",
        //                             "consignee_name": "'.$orderData['consignee_personname'].'",
        //                             "consignee_company_name": "'.$orderData['consignee_company'].'",
        //                             "consignee_contact_no": "'.$orderData['phoneno'].'",
        //                             "consignee_email": "'.$reciveremail.'",
        //                             "consignee_address_line_1": "'.$orderData['consignee_address1'].'",
        //                             "consignee_address_line_2": "'.$orderData['consignee_address2'].'",
        //                             "consignee_address_line_3": "'.$orderData['consignee_address3'].'",
        //                             "consignee_city": "'.$orderData['consignee_city'].'",
        //                             "consignee_state": "",
        //                             "consignee_country": "'.$receivercountry.'",
        //                             "consignee_zip_code": "'.$orderData['consignee_postzipcode'].'",
        //                             "consignee_gstin_type": "",
        //                             "consignee_gstin_no": "",
        //                             "dhl_otp":"",
        //                             "docket_items": ' . json_encode($doketitem, JSON_UNESCAPED_SLASHES) . ',
        //                             "free_form_line_items": ' . json_encode($free_form_line_items, JSON_UNESCAPED_SLASHES) . ',
        //                             "kyc_details": [],
        //                             "multiple_invoice" : []
        //                         }',
        //               CURLOPT_HTTPHEADER => array(
        //                 'Authorization: Bearer ' . $logintokan,
        //                 'Content-Type: application/json',
        //                 'Cookie: ci_sessions=u0himap1hqm0gasq47p3etsjudkkm7bp'
        //               ),
        //             ));

        //             $response = curl_exec($curl);

        //             curl_close($curl);

        //             $responseData = json_decode($response,true);

        //             // echo "<pre>";
        //             // print_r($responseData);
        //             // echo "</pre>";
        //             // exit();
        //             if (!empty($responseData['success']) && $responseData['success'] === true) {

        //                 // Extract fields
        //                 $docket_id = $responseData['data']['docket_id'] ?? null;
        //                 $awb_no    = $responseData['data']['awb_no'] ?? null;
        //                 $label     = $responseData['labels'][1]['label'] ?? null; // base64 string


        //                 $labelUrl = null;

        //                 if ($label) {
        //                     // Define file name and path
        //                     $filename = 'label_' . $awb_no . '.pdf';
        //                     $directory = FCPATH . 'assets/ASX_Lable/'; // make sure this exists and is writable
        //                     $filePath = $directory . $filename;

        //                     // Save decoded base64 string to PDF
        //                     file_put_contents($filePath, base64_decode($label));

        //                     // Public URL
        //                     $labelUrl = base_url('assets/ASX_Lable/' . $filename);
        //                 }

        //                 $result = [
        //                     "AWBNo" => $awb_no,
        //                     "SkynetAWB" => $docket_id,
        //                     "LabelURL" => $labelUrl,
        //                     "ForwardingNo" => ''
        //                 ];


        //                 return $result;
        //             }

        //         }
        //     }
        // }
    }

    //25-07-2025
    public function kasarvatav(){

        $results = InterSalesBillingPaid::with('orderbook')->where('payment_mode','kasar vatav')->get();

        $data= [];

        foreach ($results as $result) {
            // $result1 = InterSalesBillingPaid::where('book_id',$result->book_id)
            //         ->selectRaw('SUM(total_amount) as total_sum')
            //         ->first();
            // dd($result1);
            $data[] = [
                'customer'      => $result->orderbook->customer ?? null,
                'invoice_no'    => $result->invoice_no,
                'invoice_date'  => $result->invoice_date,
                'payment_date'  => $result->payment_date,
                'payment_mode'  => $result->payment_mode,
                'paid_amount'   => $result->paid_amount,
            ];
        }

        return ApiResponse::success($data,'Kasar Vatav Data Fetch Successfully','200');
    }


}
