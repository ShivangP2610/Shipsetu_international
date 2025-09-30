<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\InterCustomer;
use Illuminate\Http\Request;
use App\Helpers\ApiResponse;
use App\Models\InterCurrency;
use App\Models\InterIncoterm;
use App\Models\InterProductList;
use App\Models\InterService;
use App\Models\InterVendor;
use App\Models\InterPincode;

class GetAllDataController extends Controller
{


    public function getCustomer($any)
    {

        try {
            $customers = InterCustomer::where('name', 'LIKE', "%$any%")
                                    ->orWhere('code', 'LIKE', "%$any%")->get();
            if ($customers->isEmpty()) {
                return ApiResponse::error('No customers found.', 404);
            }

            // Modify customers to include only selected fields and 'code_name'
            $filteredCustomers = $customers->map(function ($customer) {
                return [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'company_name' => $customer->company_name,
                    'code' => $customer->code,
                    'origin_hub' => $customer->origin_hub,
                    'origin_code' => $customer->origin_code,
                    'payment_type' => $customer->payment_type,
                    'code_name' => $customer->code . ' - ' . $customer->name,
                    'gst_number' => $customer->gst_number
                ];
            });

            return ApiResponse::success($filteredCustomers, 'Customers fetched successfully.');
        } catch (\Exception $e) {
            return ApiResponse::error('Something went wrong: ' . $e->getMessage(), 500);
        }
    }

    public function getServicedata()
    {
        try {
            // $services = InterService::with('country')->get();
            $services = InterService::select('inter_services.*')
            ->join('inter_country', 'inter_services.country_id', '=', 'inter_country.country_id')
            ->with('country')
            ->orderBy('inter_country.country_name', 'asc')
            ->get();

            if ($services->isEmpty()) {
                return ApiResponse::error('No services found.', 404);
            }

            // Modify services and only return service_name and country_name
            $formattedServices = $services->map(function ($service) {
                return [
                    'service_id'=>$service->service_id,
                    'service_name'=>$service->service_name,
                    'service_country_name' => $service->service_name . ' - ' . ($service->country ? $service->country->country_name : ''),
                ];
            });

            return ApiResponse::success($formattedServices, 'Services fetched successfully.');
        } catch (\Exception $e) {
            return ApiResponse::error('Something went wrong: ' . $e->getMessage(), 500);
        }
    }
    public function getVendordata($search = null)
    {
        try {
            $search = trim($search);
            $query = InterVendor::select('vendor_name');
            if (!empty($search)) {
                $query->where('vendor_name', 'LIKE', "%{$search}%")
                      ->orWhere('vendor_code', 'LIKE', "%{$search}%");
            }
            $vendors = $query->get();

            if ($vendors->isEmpty()) {
                return ApiResponse::error('No vendors found.', 404);
            }
            return ApiResponse::success($vendors, 'Vendors fetched successfully.');
        } catch (\Exception $e) {
            return ApiResponse::error('Something went wrong: ' . $e->getMessage(), 500);
        }
    }


    public function getinterIncotermdata()
    {
        try {
            $incoterms = InterIncoterm::select('incoterms_name')->orderBy('incoterms_name','asc')->get();

            if (count($incoterms) > 0) {
                return ApiResponse::success($incoterms, 'Incoterms fetched successfully.');
            } else {
                return ApiResponse::error('No incoterms found.', 404);
            }
        } catch (\Exception $e) {
            return ApiResponse::error('Something went wrong: ' . $e->getMessage(), 500);
        }
    }


    public function getcurrenciesdata()
    {
        try {
            $currencies = InterCurrency::select('currency_name')->orderBy('currency_name','asc')->get();

            if (count($currencies) > 0) {
                return ApiResponse::success($currencies, 'Currencies fetched successfully.');
            } else {
                return ApiResponse::error('No currencies found.', 404);
            }
        } catch (\Exception $e) {
            return ApiResponse::error('Something went wrong: ' . $e->getMessage(), 500);
        }
    }

    public function getProductListdata($search = null)
    {
            try {
                $search = trim($search);
                $query = InterProductList::select('hsn_code', 'product_name');

                if (!empty($search)) {
                    $query->where('product_name', 'LIKE', "%{$search}%")
                        ->orWhere('hsn_code', 'LIKE', "%{$search}%");
                }
                $products = $query->get();
                if ($products->isEmpty()) {
                    return ApiResponse::error('No products found.', 404);
                }

                return ApiResponse::success($products, 'Products fetched successfully.');
            } catch (\Exception $e) {
                return ApiResponse::error('Something went wrong: ' . $e->getMessage(), 500);
            }
    }

    public function getcountrydata($search = null)
    {
        try {
            $search = trim($search);
            $query = InterPincode::select('country');
            if (!empty($search)) {
                $query->where('country', 'LIKE', "%{$search}%");
                $query->groupBy('country');
            }
            $pincodes = $query->get();
            if ($pincodes->isEmpty()) {
                return ApiResponse::error('No countries found matching the search term.', 404);
            }
            return ApiResponse::success($pincodes, 'Countries fetched successfully.');
        } catch (\Exception $e) {
            return ApiResponse::error('Something went wrong: ' . $e->getMessage(), 500);
        }
    }

    public function getpincodelist($search = null , $any = null){
        try {
            $search = trim($search);
            $query = InterPincode::select('pincode','country','city','state');
            if (!empty($search)) {
                $query->where('pincode', $search);
            }
            if(!empty($any))
            {
                $query->where('country', $any);
            }
            $pincodes = $query->get();
            if ($pincodes->isEmpty()) {
                return ApiResponse::error('No countries found matching the search term.', 404);
            }
            return ApiResponse::success($pincodes, 'Countries fetched successfully.');
        } catch (\Exception $e) {
            return ApiResponse::error('Something went wrong: ' . $e->getMessage(), 500);
        }
    }
}


