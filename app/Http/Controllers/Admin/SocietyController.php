<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use App\Models\Admin;
use Auth;

class SocietyController extends Controller
{
    public function societylist(Request $request)
    {
         $title = "Home";
         $admin_email=Auth::guard('admin')->user()->email;
    	 $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        
        $city = DB::table('society')
                ->join('city','society.city_id','=','city.city_id')
                // ->paginate(10);
                ->get();
                
        return view('admin.society.societylist', compact('title','city','logo','admin'));    
        
        
    }
    public function fetchStoreFromCity(Request $request) {
        $cityId = $request->get('city_name');
            $data = DB::table('store')
            ->where('admin_approval',1)
            ->where('store_status',1)
            ->where('city_id',$cityId)
            ->pluck('store_name','id')->prepend('Select Store', '')->toArray();
            
       // $data=Category::find($categoryId)->brands()->pluck('brands.brand_name','brands.id')->prepend('Select Brand', '')->toArray();
        return json_encode($data);
    }
    public function society(Request $request)
    {
         $title = "Home";
         $admin_email=Auth::guard('admin')->user()->email;
    	$admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        
        $city = DB::table('city')
                ->get();
            
          $map1 = DB::table('map_api')
             ->first();
         $map = $map1->map_api_key;     
         $mapset = DB::table('map_settings')
                 ->first();
                 
        $mapbox = DB::table('mapbox')
                ->first();
        $store = DB::table('store')
            ->where('admin_approval',1)
            ->where('store_status',1)
            ->select('id','store_name')
            ->get();
        return view('admin.society.societyadd', compact('title','city','admin','logo','map','mapset','mapbox','store'));    
        
        
    }
    public function societyadd(Request $request)
    {
        $title = "Home";
        
        $society = $request->society;
        $city = $request->city;
        $lat = $request->lat;
        $lng = $request->lng;
        $store_id = $request->store;
        
        $area_code = $request->area_code;
        $zone = $request->zone;
        
        $this->validate(
            $request,
                [
                'society'=>'required',
                ],
                [
                'society.required'=>'Society Name Required',
                ]
        );
       $check = DB::table('society')
              ->where('society_name',$society)
              ->first();
        if($check){
            return redirect()->back()->withErrors(trans('Already Added'));
        } 
        
        
        //Get Latitude & Longitude 
        
        $map1 = DB::table('map_api')
        ->first();
        $apiKey = $map1->map_api_key; // Google maps now requires an API key.
        
        // Get lat and long by address         
        $address = $society; // Google HQ
        // Get JSON results from this request
        $geo = file_get_contents('https://maps.googleapis.com/maps/api/geocode/json?address='.urlencode($address).'&sensor=false&key='.$apiKey);
        $geo = json_decode($geo, true); // Convert the JSON to an array
        
        if (isset($geo['status']) && ($geo['status'] == 'OK')) {
        $latitude = $geo['results'][0]['geometry']['location']['lat']; // Latitude
        $longitude = $geo['results'][0]['geometry']['location']['lng']; // Longitude
        }
        
        
        if(!empty($store_id)){
         $flag=1;
        }else
        {
         $flag=0;    
        }
        
    	 $insert = DB::table('society')
                    ->insertGetId([
                        'society_name'=>$society,
                        'city_id'=>$city,
                        'lat'=>$latitude,
                        'lng'=>$longitude,
                        'area_code'=>$area_code,
                        'zone'=>$zone,
                        'flag'=>$flag
                        ]);
        $insertstore =  DB::table('store_society')
                    ->insert([
                        'society_id'=>$insert,
                        'store_id'=>$store_id,
                        ]);
     if($insert){                   
        $store = DB::table('store')
               ->where('city_id',$city)
               ->get();
               
        foreach($store as $stores)
          {
              $serveareas = DB::table('service_area')
                          ->insert(['society_id'=>$insert,
                          'society_name'=>$society,
                          'store_id'=>$stores->id,
                          'city_id'=>$city]);
          }
     }
        return redirect()->back()->withSuccess(trans('keywords.Added Successfully'));

    }
    
    public function societyedit(Request $request)
    {
         $title = "Home";
         $admin_email=Auth::guard('admin')->user()->email;
    	 $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $society_id = $request->society_id;
        
        
        
        $city = DB::table('society')
                ->where('society_id',$society_id)
                ->first();
        $cities = DB::table('city')
               ->where('city_id',$city->city_id)
                ->first();
          $map1 = DB::table('map_api')
             ->first();
         $map = $map1->map_api_key;   
          $mapset = DB::table('map_settings')
                 ->first();
                 
        $mapbox = DB::table('mapbox')
                ->first();
        
         $store = DB::table('store')
            ->where('admin_approval',1)
            ->where('store_status',1)
            ->where('city_id',$city->city_id)
            ->select('id','store_name')
            ->get();
            
            
        $society = DB::table('store_society')
               ->where('society_id',$city->society_id)
               ->select('store_id')
                ->first();
        if($society){
            $store_id = $society->store_id;
        }else{
            $store_id = 0 ;
        }        
        return view('admin.society.societyedit', compact('title','city','cities','admin','logo','map','mapset','mapbox','store','store_id'));    
        
        
    }
    
    public function societyupdate(Request $request)
    {
        $title = "Home";
        $society_id = $request->society_id;
        $society = $request->society;
        $city = $request->city;
        $lat = $request->lat;
        $lng = $request->lng;
        $store_id = $request->store;
        
        $area_code = $request->area_code;
        $zone = $request->zone;
        
         $this->validate(
            $request,
                [
                'society'=>'required',
                ],
                [
                'society.required'=>'Society Name Required',
                ]
        );
        
        
         $check = DB::table('society')
              ->where('society_name',$society)
              ->where('society_id','!=',$society_id)
              ->first();
        if($check){
            return redirect()->back()->withErrors(trans('keywords.Already Added'));
        }   
        
        	 $check = DB::table('society')
    	            ->where('society_id',$society_id)
    	            ->first();
        
        
        //Get Latitude & Longitude 
        
        $map1 = DB::table('map_api')
        ->first();
        $apiKey = $map1->map_api_key; // Google maps now requires an API key.
        
        // Get lat and long by address         
        $address = $society; // Google HQ
        // Get JSON results from this request
        $geo = file_get_contents('https://maps.googleapis.com/maps/api/geocode/json?address='.urlencode($address).'&sensor=false&key='.$apiKey);
        $geo = json_decode($geo, true); // Convert the JSON to an array
        
        if (isset($geo['status']) && ($geo['status'] == 'OK')) {
        $latitude = $geo['results'][0]['geometry']['location']['lat']; // Latitude
        $longitude = $geo['results'][0]['geometry']['location']['lng']; // Longitude
        }

        if(!empty($store_id)){
        $flag=1;
        }else
        {
        $flag=0;    
        }
        
    	 $insert = DB::table('society')
    	            ->where('society_id',$society_id)
                    ->update([
                        'society_name'=>$society,
                        'lat'=>$latitude,
                        'lng'=>$longitude,
                        'area_code'=>$area_code,
                        'zone'=>$zone,
                        'flag'=>$flag
                        ]);    	
        $checkstore = DB::table('store_society')->where('society_id',$society_id)->first();
        if($checkstore){
             $updatestore = DB::table('store_society')
    	            ->where('society_id',$society_id)
                    ->update([
                        'store_id'=>$store_id,
                        ]);
        }else{
                $updatestore =  DB::table('store_society')
                ->insert([
                    'society_id'=>$society_id,
                    'store_id'=>$store_id,
                    ]);        
        }
            
       
     
     
        if($insert || $updatestore){
            
           DB::table('address')
            ->where('society',$check->society_name)
            ->update(['society'=>$society]);
            
         DB::table('service_area')
            ->where('society_name',$check->society_name)
            ->update(['society_name'=>$society]);
            return redirect()->back()->withSuccess(trans('keywords.Updated Successfully'));
        }else{
             return redirect()->back()->withErrors(trans('Already Updated'));
        }
    }
    
    public function societydelete(Request $request)
    {
        
                    $society_id=$request->society_id;
            
                    $city= DB::table('society')
                            ->where('society_id',$society_id)
                            ->first();
                    
                	$delete=DB::table('society')->where('society_id',$request->society_id)->delete();
                    if($delete)
                    {
                      DB::table('address')
                        ->where('society',$city->society_name)
                        ->delete();
                     
                       DB::table('service_area')
                            ->where('society_name',$city->society_name)
                            ->delete();    
                    return redirect()->back()->withSuccess(trans('Deleted successfully'));
            
                    }
                    else
                    {
                       return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong')); 
                    }
    }
}