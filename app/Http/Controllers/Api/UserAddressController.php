<?php

namespace App\Http\Controllers\Api;

use App\Models\UserAddress;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class UserAddressController extends Controller
{

    public function loadMap(){
        return view('map');   
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       
           
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
    
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data= $request->all();
        $request->validate([
            'address' => 'required|string|max:255',
            'lat' => 'required|string|max:255',
            'lng' => 'required|string|max:255',
           
        ], [
            'address.required' => 'Please enter a Name',
            'lat.required' => 'Please enter a latitude',
            'lng.required' => 'Please enter a longitude',
            
        ]);
        $userAddress = new UserAddress;
        $userAddress->user_id=$data['user_id'];
        $userAddress->address=$data['address'];
        $userAddress->lat=$data['lat'];
        $userAddress->lng=$data['lng'];
        $userAddress->save();
        return response()->json([
            'success' => true,
            'message' => 'User Address saved successfully.',
        ]);                
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Categories  $categories
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request)
    {
        $userAddress = UserAddress::where('user_id',$request->user_id)->orderBy('id','DESC')->first();
        if(is_null($userAddress)){
            return response()->json([
                'success' => true,
                'message' => 'User Address not found',
            ]);    
        }
        return response()->json([
            'success' => true,
            'data' => $userAddress,
            'message' => 'User Address fetched successfully.',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Categories  $categories
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Categories  $categories
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Categories $categories,$id)
    {
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Categories  $categories
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request,$id)
    {
        $userAddress = UserAddress::where('user_id',$request->user_id)->orderBy('id','DESC')->first();
        $userAddress->delete();
        return response()->json([
            'success' => true,
            'message' => 'User Address deleted successfully.',
        ]);
       
    }


}
