<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Address;


class AddressController extends Controller
{
    use ApiResponse;

    public function addAddress(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(),[
            'address_type'=> 'required|string',
            'country'     => 'required|string',
            'street'      => 'required|string',
            'city'        => 'required|string',
            'state'       => 'required|string',
            'postal_code' => 'required|string',
        ]);

        if($validator->fails()){
            return $this->error($validator->errors(),$validator->errors()->first(),422);
        }

        $address = Address::create([
            'user_id'     =>$user->id,
            'address_type'=>$request->address_type,
            'country'     =>$request->country,
            'street'      =>$request->street,
            'city'        =>$request->city,
            'state'       =>$request->state,
            'postal_code' =>$request->postal_code
        ]);

        if(!$address){
            return $this->error([],'Fails to add address',404);
        }

        return $this->success($address,'Address added successfully',201);
    }

    public function updateAddress(Request $request)
    {
        $user = Auth::user();
       
        $validator = Validator::make($request->all(),[
            'address_id'  => 'required|exists:addresses,id',
            'address_type'=> 'nullable|string',
            'country'     => 'nullable|string',
            'street'      => 'nullable|string',
            'city'        => 'nullable|string',
            'state'       => 'nullable|string',
            'postal_code' => 'nullable|string',
        ]);

        if($validator->fails()){
            return $this->error($validator->errors(),$validator->errors()->first(),422);
        }

        $address = Address::where('id',$request->address_id)->first();

        if(!$address){
            return $this->error([],'Address not found',404);
        } 

        try{
            $address->update([
                'address_type'=>$request->address_type ?? $address->address_type,
                'country'     =>$request->country ?? $address->country,
                'street'      =>$request->street ?? $address->street,
                'city'        =>$request->city ?? $address->city,
                'state'       =>$request->state ?? $address->state,
                'postal_code' =>$request->postal_code ?? $address->postal_code
            ]);   
        }catch(\Exception $e){
            return $this->error([],'Fails to update address',404);
        }


        // $address = Address::where('id',$request->address_id)->update([
        //     'address_type'=>$request->address_type,
        //     'country'     =>$request->country,
        //     'street'      =>$request->street,
        //     'city'        =>$request->city,
        //     'state'       =>$request->state,
        //     'postal_code' =>$request->postal_code
        // ]);

        // if(!$address){
        //     return $this->error([],'Fails to update address',404);
        // } 

        return $this->success($address,'Address updated successfully',200);
    }

    public function listAddresses(Request $request)
    {
        $user = Auth::user();

        $addresses = Address::where('user_id',$user->id)->get();

        if(!$addresses){
            return $this->error([],'No addresses found',404);
        }

        return $this->success($addresses,'Addresses fetched successfully',200);
    }
}
