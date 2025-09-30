<?php

use App\Models\InterOrderBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\OrderController;
use App\Http\Controllers\API\LoginController;
use App\Http\Controllers\API\GetAllDataController;
use App\Http\Controllers\API\InterallServicesController;
use App\Http\Controllers\API\PincodeController;



/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
// login api
Route::post('/login', [LoginController::class, 'login']); //done
// orderfetchapi
Route::get('inter-order-books', [OrderController::class, 'index']); //done
Route::get('inter-order-cancel', [OrderController::class, 'inter_cancel_order']);//done
Route::post('intercancelorder/{id}', [OrderController::class, 'intercancelorder']);//done

// 28-04-2025
Route::get('/inter-customers/{any}', [GetAllDataController::class, 'getCustomer']); //done
Route::get('/inter-services', [GetAllDataController::class, 'getServicedata']); //done
Route::get('/inter-vendors/{search?}', [GetAllDataController::class, 'getVendordata']); //done
Route::get('/inter-incoterms', [GetAllDataController::class, 'getinterIncotermdata']); //done
Route::get('/inter-currencies', [GetAllDataController::class, 'getcurrenciesdata']); //done

Route::get('/inter-products/{search?}', [GetAllDataController::class, 'getProductListdata']); //done
Route::get('/inter-country/{search?}', [GetAllDataController::class, 'getcountrydata']); // done

// 29-04-2025
Route::get('inter-pincode/{search?}/{any?}',[GetAllDataController::class,'getpincodelist']);// done

// 10-05-2025
Route::get('/inter-cities', [InterallServicesController::class, 'getCity']);   //done
Route::post('/inter-cities-store', [InterallServicesController::class, 'store']); //done
Route::get('/inter-cities-edit/{id}', [InterallServicesController::class, 'getCityedit']);  //done   //by shivang
Route::post('/inter-cities-update/{id}', [InterallServicesController::class, 'update']);  //done
Route::post('/inter-cities/{id}/toggle-status', [InterallServicesController::class, 'toggleStatus']); //done
Route::delete('/inter-cities-destroy/{id}', [InterallServicesController::class, 'destroy']);

Route::get('/inter-countries', [InterallServicesController::class, 'getCountries']);   //done
Route::post('/inter-countries-store', [InterallServicesController::class, 'countriStore']); //done
Route::get('/inter-countries-edit/{id}', [InterallServicesController::class, 'getcountryedit']); //done //by shivang
Route::post('/inter-countries-update/{id}', [InterallServicesController::class, 'countriUpdate']); //done
Route::post('/inter-countries/{id}/toggle-status', [InterallServicesController::class, 'countritoggleStatus']); //done
Route::delete('/inter-countries-destroy/{id}', [InterallServicesController::class, 'countritdestroy']);

Route::get('/inter-getvendors', [InterallServicesController::class, 'getVendors']);  //done
Route::post('/inter-vendors-store', [InterallServicesController::class, 'storeVendor']);  // done
Route::get('/inter-vendors-edit/{id}', [InterallServicesController::class, 'getvendorsedit']); //done //by shivang
Route::post('/inter-vendors-update/{id}', [InterallServicesController::class, 'updateVendor']); //done
Route::post('/inter-vendors/{id}/toggle-status', [InterallServicesController::class, 'vendortoggleStatus']);//done

Route::get('inter-product-lists', [InterallServicesController::class,'getproduct']);

Route::get('inter-getservices', [InterallServicesController::class,'getservices']);   //done
Route::post('inter-services-store', [InterallServicesController::class,'storeservices']); // done
Route::get('/inter-services-edit/{id}', [InterallServicesController::class, 'getservicesedit']); //done //by shivang
Route::post('/inter-services-update/{id}', [InterallServicesController::class, 'updateservices']); //done
Route::post('/inter-services/{id}/toggle-status', [InterallServicesController::class, 'servicestoggleStatus']); //done

// 14-05-2025
Route::get('/inter-getcustomers', [InterallServicesController::class, 'InterGetCustomer']); // done
Route::post('/inter-storCustomer',[InterallServicesController::class,'InterStoreCustomer']); //done
Route::get('/inter-customer-edit/{id}', [InterallServicesController::class, 'getcustomeredit']);  //by shivang
Route::post('/inter-update-customer/{id}', [InterallServicesController::class, 'InterUpdateCustomer']); // done
Route::delete('/inter-delete-customer/{id}', [InterallServicesController::class, 'InterDeleteCustomer']);
Route::post('/inter-customer/{id}/toggle-status', [InterallServicesController::class, 'customertoggleStatus']); //done

// 15-05-2025
Route::get('/inter-getproduct',[InterallServicesController::class,'InterGetproduct']);  // done
Route::post('/inter-storeproduct',[InterallServicesController::class,'Interstoreproduct']); //done
Route::get('/inter-edit-product/{id}', [InterallServicesController::class, 'InterEditProduct']); //done
Route::post('/inter-product/{id}/toggle-status', [InterallServicesController::class, 'producttoggleStatus']); //done
Route::post('/inter-update-product/{id}', [InterallServicesController::class, 'InterUpdateProduct']);//done

// 16-05-2025 // shivang
Route::get('/inter-getinvoice',[InterallServicesController::class,'getinvoice']);   //done
Route::get('/inter-getinvoice/{id}',[InterallServicesController::class,'getinvoicebyid']);  //done
Route::get('/inter-getservicename/{awbnumber}',[InterallServicesController::class,'getservicebyawb']);  //done
Route::get('/inter-getcustomer/{cust_id}',[InterallServicesController::class,'getcustomerbyname']);  //done
Route::get('/inter-invoiceno',[InterallServicesController::class,'getlastinvoiceno']); //done

// 19-05-2025 bhupendra
Route::get('inter-get-awb-details1/{customer}/{s_date}/{e_date}', [InterallServicesController::class, 'getAwbDetails1']); //done
Route::post('/inter-invoice/save', [InterallServicesController::class, 'saveInterInvoice']);  //done

// 20-05-2025 shivang
Route::get('inter-order-invoice/{id}',[InterallServicesController::class,'getorderinvoicedata']); // done

// 24-05-2025
Route::get('/orders/accounts-shipper/{bookId}', [InterallServicesController::class, 'getAccountsShipper']);  //done
Route::get('/generate-booking-label/{bookId}', [InterallServicesController::class, 'generateBookingLabel']); //done
Route::get('/generate-nondgcopy/{bookId}', [InterallServicesController::class, 'getBookingDetails']);    ///done

Route::get('/book-details/{bookid}', [InterallServicesController::class, 'getSingleBookDetails']);

// 28-04-2025
Route::post('/create-order', [OrderController::class, 'SaveInterOrder']);   //done only airway data

// 27-05-2025 shivang
Route::post('/create-order-sales/{bookid}',[OrderController::class, 'SaveInterOrderSalesdata']);  //done
Route::post('/create-order-purchase/{bookid}',[OrderController::class, 'SaveInterOrderpurchasedata']); //done
Route::get('/todayordernumber',[OrderController::class,'gettodaylastawb']);  // done
Route::get('/getCallingCode/{country}',[OrderController::class,'getCallingCodemain']); // done
Route::get('/edit-order/{book_id}',[OrderController::class,'geteditorderdata']);   //done
Route::post('update-order/{book_id}',[OrderController::class,'updatebookingorder']); // done
Route::post('update-order-sales/{bookid}',[OrderController::class,'updateordersalesdata']); //done
Route::get('order-count',[OrderController::class,'ordercount']);
Route::get('order-count-month',[OrderController::class,'monthordercount']);

// 05-07-2025 shivang
Route::get('getweight',[OrderController::class,'serviceweight']);  //done
Route::get('servicename/{service_id}',[OrderController::class,'servicename']);   //done
Route::get('getservicezone/{service_id}',[OrderController::class,'servicezonename']);  //done
Route::post('submit_rates/{service_id}',[OrderController::class,'servicerate']);    //done
Route::get('getservicerate/{service_id}',[OrderController::class,'getSavedRates']);  //done
Route::get('getservicerateforpurchase/{service_id}/{weight}',[OrderController::class,'getSavedRatesforpurchase']); //done

// 07-07-2025 shivang
Route::get('getshipperdata/{search?}',[OrderController::class,'getshipperdata']);  //done
Route::get('getconsigneedata/{search?}', [OrderController::class, 'getconsigneedata']);
Route::post('uploadexcel/{service_id}',[OrderController::class,'uploadexcel']);  //done

// 08-07-2025 shivang
Route::get('getsalespaid/{book_id}',[OrderController::class,'getsalespaiddata']);  // done
Route::post('savesalespaid',[OrderController::class,'savesalespaiddata']);         // done
Route::get('getpaidsales/{book_id}',[OrderController::class,'getpaidsalesdata']);  // done

// 09-07-2025 shivang
Route::get('getpaiddata',[OrderController::class,'getpaiddatareports']);  //done

// 11-07-2025 shivang
Route::get('getsaledetails/{book_id}/{sale_id}',[OrderController::class,'getsaledetailsdata']);  //done
Route::get('getcustomerdetailspaid',[OrderController::class,'getcustomerdetailspaid']);  //done
Route::get('getcustomerwisedetails/{customer}',[OrderController::class,'getcustomerwisedetails']); //done

// 14-07-2025 shivang
Route::post('customerpaiddata',[OrderController::class,'customerpaiddata']);  //done

// 21-07-2025 shivang
Route::get('getcustomerairwaydetails',[OrderController::class,'getcustomerairwaydetails']);  // done
Route::get('getcustomerairwaydetails/{customer}',[OrderController::class,'getcustomerwiseairwaydetails']); //done

// 22*-07-2025 shivang
Route::get('getpickuporders',[OrderController::class,'getpickuporders']);  //done this for shipsetu main
Route::get('inter-order-pickup',[OrderController::class,'getpickupordersdata']); //done
Route::get('getpickupdatabyid/{id}',[OrderController::class,'getpickupdatabyid']);  // done
Route::post('interpickuptocancelorder/{id}', [OrderController::class, 'interpickuptocancelorder']);//done

// 23-07-2025 shivang
Route::post('/create-order-api', [OrderController::class, 'SaveInterOrderapicall']);

// 25-07-2025 shivnag
Route::get('getkasarvatav',[OrderController::class,'kasarvatav']);

// shivang 11-08-2025

Route::get('/download/interrate', function () {


    $filePath = storage_path('app/public/Interrate.xls'); // Correct folder


    if (!file_exists($filePath)) {
        abort(404, 'File not found');
    }

    return response()->streamDownload(function () use ($filePath) {
        readfile($filePath);
    }, 'Interrate.xls', [
        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'Content-Disposition' => 'attachment; filename="Interrate.xls"',
    ]);
});

// shivang 12-08-2025
Route::get('allpincode',[PincodeController::class,'getallpincode']); // done
Route::post('/inter-pincode/{id}/toggle-status', [PincodeController::class, 'pincodetoggleStatus']); //done
Route::post('/inter-storepincode',[PincodeController::class,'Interstorepincode']);  //done
Route::get('getpincodebyid/{id}',[PincodeController::class,'getpincodedatabyid']);  // done
Route::post('/inter-update-pincode/{id}', [PincodeController::class, 'InterUpdatePincode']);

//12-08-2025
Route::get('get-city',[InterallServicesController::class,'getintercity']);
Route::get('get-country',[InterallServicesController::class,'getintercountry']);
Route::get('get-country/{country_id}',[InterallServicesController::class,'getinteronecountry']);
Route::get('get-country-ecom',[InterallServicesController::class,'getintercountryecom']);
Route::get('get-country-ecom/{id}',[InterallServicesController::class,'getintercountryoneecom']);
Route::get('get-country-zone/{country_id}', [InterallServicesController::class, 'getintercountryzone']);
Route::get('getserviceschargeecom/{c_ic}/{weight}', [InterallServicesController::class, 'getServicesChargeEcom']);

// shivang 13-08-2025
Route::get('getservicescharge/{country_id}/{weight}/{zone?}', [InterallServicesController::class, 'getServicesCharge']);
// bhupendra 18-08-2025   ecom services
Route::get('inter-getecomservices', [InterallServicesController::class,'getecomeservices']);
Route::post('inter-ecomservices-store', [InterallServicesController::class,'storeecomservices']);
Route::get('inter-ecomservices-edit/{id}', [InterallServicesController::class, 'editecomservices']);
Route::post('inter-ecomservices-update/{id}', [InterallServicesController::class, 'updateecomservices']);
Route::post('/inter-ecomservices/{id}/toggle-status', [InterallServicesController::class, 'ecomservicestoggleStatus']); //done

// ecom rate
Route::get('servicenameecom/{id}', [InterallServicesController::class,'servicenameecom']);    //done
Route::get('getweightecom',[InterallServicesController::class,'serviceweightecom']);  //done
Route::get('getcountryecom', [InterallServicesController::class,'getcountryecom']);
Route::get('getecomservicerate/{ecom_service_id}',[InterallServicesController::class,'getecomSavedRates']);
Route::post('submitecom_rates/{service_id}',[InterallServicesController::class,'ecomservicerate']);
Route::post('uploadecomexcel/{service_id}',[InterallServicesController::class,'uploadecomexcel']);

Route::get('/download/interrateecom', function () {


    $filePath = storage_path('app/public/Interrateecom.xlsx'); // Correct folder


    if (!file_exists($filePath)) {
        abort(404, 'File not found');
    }

    return response()->streamDownload(function () use ($filePath) {
        readfile($filePath);
    }, 'Interrateecom.xls', [
        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'Content-Disposition' => 'attachment; filename="Interrateecom.xls"',
    ]);
});

// ecom country
Route::get('inter-getecomcountry', [InterallServicesController::class,'getecomcountry']);
Route::post('inter-ecomcountry-store', [InterallServicesController::class,'storeecomcountry']);
Route::get('inter-ecomcountry-edit/{id}', [InterallServicesController::class, 'editecomcountry']);
Route::post('inter-ecomcountry-update/{id}', [InterallServicesController::class, 'updateecomcountry']);
Route::post('/inter-country/{ecom_country_id}/toggle-status', [InterallServicesController::class, 'intercountrytoggleStatus']);

// bhupendra 22-08-2025
Route::post('uploadvendors',[InterallServicesController::class,'uploadvendor']);
Route::post('uploadservicess',[InterallServicesController::class,'uploadservicess']);
Route::post('uploadcustomeerss',[InterallServicesController::class,'uploadcustomeerss']);
Route::post('uploadcountrry',[InterallServicesController::class,'uploadCountries']);

 // services
Route::get('/download/interservices', function () {
    $filePath = storage_path('app/public/service.xlsx');
    if (!file_exists($filePath)) {
        abort(404, 'File not found');
    }
    return response()->streamDownload(function () use ($filePath) {
        readfile($filePath);
    }, 'service.xls', [
        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'Content-Disposition' => 'attachment; filename="service.xls"',
    ]);
});

//vendor
Route::get('/download/intervendor', function () {
    $filePath = storage_path('app/public/vendorr.xlsx');

    if (!file_exists($filePath)) {
        abort(404, 'File not found');
    }
    return response()->streamDownload(function () use ($filePath) {
        readfile($filePath);
    }, 'vendorr.xls', [
        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'Content-Disposition' => 'attachment; filename="vendorr.xls"',
    ]);
});

// customer
 Route::get('/download/intercustomer', function () {

    $filePath = storage_path('app/public/customer.xlsx');

    if (!file_exists($filePath)) {
        abort(404, 'File not found');
    }
    return response()->streamDownload(function () use ($filePath) {
        readfile($filePath);
    }, 'customer.xls', [
        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'Content-Disposition' => 'attachment; filename="customer.xls"',
    ]);
});

 //country
 Route::get('/download/intercountry', function () {

    $filePath = storage_path('app/public/country.xlsx');

    if (!file_exists($filePath)) {
        abort(404, 'File not found');
    }
    return response()->streamDownload(function () use ($filePath) {
        readfile($filePath);
    }, 'country.xls', [
        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'Content-Disposition' => 'attachment; filename="country.xls"',
    ]);
});








