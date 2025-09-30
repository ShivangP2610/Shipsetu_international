<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use App\Helpers\ApiResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

use App\Models\InterPincode;

class PincodeController extends Controller
{
    public function getallpincode(){
       $pincode = InterPincode::get();    // remove limit after work done
        if ($pincode->isEmpty()) {
            return ApiResponse::error('No Pincode found.', 404);
        }
        return ApiResponse::success($pincode, 'Pincode retrieved successfully.');
    }

    public function pincodetoggleStatus($id)
    {
        $pincode = InterPincode::find($id);
        if (!$pincode) {
            return ApiResponse::error('pincode not found.', 404);
        }
        $pincode->status =  $pincode->status == 'Yes' ? 'No' : 'Yes';
        $pincode->save();

        return ApiResponse::success([
            'id' =>  $pincode->id,
            'status'  =>  $pincode->status,
        ], 'Status toggled successfully.');
    }

    public function Interstorepincode(Request $request)
    {
        $validator = Validator::make($request->all(),
        [
            'pincode' => 'required',
            'country' => 'required',
            'city' => 'required',
            // 'state' => 'required|string',
            'status'   => 'required'
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors(), 422);
        }

            $pincode = new InterPincode();
            $pincode->pincode = $request->pincode;
            $pincode->country = $request->country;
            $pincode->state = $request->state;
            $pincode->city = $request->city;
            $pincode->status = $request->status;
            $pincode->save();

       return ApiResponse::success($pincode, 'pincode created successfully.');

    }

    public function getpincodedatabyid($id){
        $pincode = InterPincode::find($id);
        if (!$pincode) {
            return ApiResponse::error('pincode not found.', 404);
        }
        return ApiResponse::success($pincode,'Get Data Successfully');
    }

    public function InterUpdatePincode(Request $request,$id)
    {
            $validator = Validator::make($request->all(),
            [
                'pincode' => 'required',
                'country' => 'required',
                // 'state' => 'required',
                'city' => 'required',
                'status' => 'required',
            ]);


            if ($validator->fails()) {
                return ApiResponse::error($validator->errors(), 422);
            }


            $pincode = InterPincode::find($id);
            if (!$pincode) {
                return ApiResponse::error('Product not found', 404);
            }

                $pincode->pincode = $request->pincode;
                $pincode->country = $request->country;
                $pincode->state = $request->state;
                $pincode->city = $request->city;
                $pincode->status = $request->status;
                $pincode->save();

            return ApiResponse::success($pincode, 'pincode updated successfully.');

    }
}
