<?php
namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Carbon\Carbon;

class AddressController extends Controller
{
 public function address(Request $request)
{
    $user_id = $request->user_id;

    // Optional: reset other addresses to unselected
    // DB::table('address')->where('user_id', $user_id)->update(['select_status' => 0]);

    $type            = $request->type;
    $receiver_name   = $request->receiver_name;
    $receiver_phone  = $request->receiver_phone;
    $city            = $request->city_name;
    $society         = $request->society_name;
    $house_no        = $request->house_no;
    $landmark        = $request->landmark;
    $state           = $request->state;
    $pin             = $request->pin;
    $lat             = $request->lat;
    $lng             = $request->lng;
    $flag_code       = $request->flag_code;
    $emirates        = $request->emirates;
    $building_villa  = $request->building_villa;
    $street          = $request->street;
    $country_code    = $request->country_code;
    $prefix_code     = $request->prefix_code;
    $to_name         = $request->to_name;
    $cityname        = $request->cityname;
    $whom            = $request->whom;

    // 🕒 Set Dubai timezone
    $added_at = \Carbon\Carbon::now('Asia/Dubai');

    // Get city and society IDs
    $citydet = DB::table('city')->where('city_name', $city)->first();
    $city_id = $citydet->city_id ?? null;

    $socitydet = DB::table('society')->where('society_name', $society)->first();
    $society_id = $socitydet->society_id ?? null;

    // If lat/lng not provided, leave them empty
    if (empty($lat) || empty($lng)) {
        $lat = '';
        $lng = '';
    }

    // Prepare address data array
    $addressData = [
        'user_id'        => $user_id,
        'receiver_name'  => $receiver_name,
        'receiver_phone' => $receiver_phone,
        'city'           => $city,
        'society'        => $society,
        'city_id'        => $city_id,
        'society_id'     => $society_id,
        'house_no'       => $house_no,
        'landmark'       => $landmark,
        'state'          => $state,
        'pincode'        => $pin,
        'select_status'  => 1,
        'lat'            => $lat,
        'lng'            => $lng,
        'type'           => $type,
        'added_at'       => $added_at,
        'emirates'       => $emirates,
        'building_villa' => $building_villa,
        'street'         => $street,
        'prefix_code'    => $prefix_code,
        'country_code'   => $country_code,
        'to_name'        => $to_name,
        'flag_code'      => $flag_code,
        'cityname'       => $cityname,
        'whom'           => $whom,
    ];

    try {
        if ($type === "Others") {
            // Insert new address directly
            // DB::table('address')->insert($addressData);
             $address_id = DB::table('address')->insertGetId($addressData);
        } else {
            // Check if address of this type exists
            $existingAddress = DB::table('address')
                ->where('user_id', $user_id)
                ->where('type', $type)
                ->first();

            if ($existingAddress) {
                // Update existing address
                DB::table('address')
                    ->where('user_id', $user_id)
                    ->where('type', $type)
                    ->update($addressData);
               //kaushal     
                     $address_id = $existingAddress->address_id;
            } else {
                // Insert new address if not found
                //kaushal
                // DB::table('address')->insert($addressData);
                //end
                  $address_id = DB::table('address')->insertGetId($addressData);
            }
        }

        return [
            'status'  => '1',
            'message' => 'Address Saved Successfully',
            'address_id' => $address_id,
        ];

    } catch (\Exception $e) {
        return [
            'status'  => '0',
            'message' => 'Something went wrong: ' . $e->getMessage(),
        ];
    }
}

      
    public function city(Request $request)
    {
    $city= DB::table('city')
         ->join('society','city.city_id','=','society.city_id')
         ->where('city.status',1)
         ->select('city.city_id','city.city_name')
         ->groupBy('city.city_id','city.city_name')
         ->get();
         
       if(count($city)>0){
                $message = array('status'=>'1', 'message'=>'city list','data'=>$city);
                return $message;
                            }		
          else{
                 $message = array('status'=>'0', 'message'=>'city not found');
	            return $message;
    	}    
    }
    
    public function society(Request $request)
    {
  
    $city_id = $request->city_id;
   
    
        $society= DB::table('society')
        ->join('city', 'society.city_id','=','city.city_id')
        ->join('store_society','store_society.society_id','=','society.society_id')
        ->where('city.city_id',$city_id)
        ->get();

    
         
       if(count($society)>0){
                $message = array('status'=>'1', 'message'=>'Society list','data'=>$society);
                return $message;
                            }		
          else{
                 $message = array('status'=>'0', 'message'=>'Society not found');
	            return $message;
    	}    
     }
     
     
   public function show_address(Request $request)
    {
    $user_id = $request->user_id;
    $store_id = $request->store_id;
     $store = DB::table('store')
    //   ->where('id', $store_id)
       ->first();

    
      $store1 = DB::table('store')
    //   ->where('id', $store_id)
       ->first();
    /*$addresss = DB::table('address')
         ->where('user_id',$user_id)
         ->where('select_status','!=',2)
         ->select('*',DB::raw("6371 * acos(cos(radians(".$store->lat . ")) 
                    * cos(radians(lat)) 
                    * cos(radians(lng) - radians(" . $store->lng . ")) 
                    + sin(radians(" .$store->lat. ")) 
                    * sin(radians(address.lat))) AS distancee"))
                    ->groupBy('type','address_id','lat','lng','receiver_name','receiver_phone','user_id',
                    'city','society','house_no','landmark','state','pincode','select_status','added_at','address_id','updated_at','city_id','society_id')  
                    ->Having('distancee','<=',$store->del_range)
                    ->orderBy('distancee')
                    ->get();*/
        //   $addresss = DB::table('address')
        //   ->where('user_id',$user_id)
        //   ->where('select_status','!=',2)  
        //   ->get();          
          
        //   $addresss = DB::table('address')
        //   ->join('store_society','store_society.society_id','=','address.society_id')
        //   ->where('address.user_id',$user_id)
        //   ->where('address.select_status','!=',2)  
        //   ->get();
        
        
        // $addresss = DB::table('address')
        //  // ->join('store_society','store_society.society_id','=','address.society_id')
        //  ->select('address.address_id','address.type','address.user_id','address.receiver_name','address.receiver_phone','address.city','address.society','address.city_id','address.society_id','address.house_no',
        //  'address.landmark','address.state','address.pincode','address.lat','address.lng','address.select_status','address.added_at','address.updated_at','address.emirates',
        //  'address.building_villa','address.street','address.country_code','address.prefix_code','address.to_name')
        // //   ->join('society','society.society_id','=','address.society_id')
        //   ->where('user_id',$user_id)
        //   ->where('select_status','!=',2)  
        //   ->get(); 
          
          
        $addresss = DB::table('address')
        ->where('user_id', $user_id)
        ->where('select_status','!=',2) 
        ->orderByRaw("CASE WHEN type = 'Home' THEN 1 WHEN type = 'Office' THEN 2 ELSE 3 END")
        ->get();
        
         // dd($addresss);

         $address = NULL;
        foreach($addresss as $store)
        {
            
                $address[] = $store; 
            
        }     
         if($address != NULL){     
              $message = array('status'=>'1', 'message'=>'Address list','data'=>$address);
                return $message;
          }else{
             $message = array('status'=>'0', 'message'=>'No addresses found! please Add');
                return $message;
          }
                    
     
     }
     
     
public function select_address(Request $request)
    {
    $address_id = $request->address_id;
    $user = DB::table('address')
         ->where('address_id',$address_id)
         ->first();
    $checkuser = $user->user_id;  
    $select1 = DB::table('address')
         ->where('user_id',$checkuser)
         ->update(['select_status'=> 0]);
    $select = DB::table('address')
         ->where('address_id',$address_id)
         ->update(['select_status'=> 1]);
         if($select){
                $message = array('status'=>'1', 'message'=>'Address Selected');
                return $message;
                            }		
          else{
                 $message = array('status'=>'0', 'message'=>'cannot select please try again later');
	            return $message;
    	}    
     }     
     
public function rem_user_address(Request $request)
    {
    $address_id = $request->address_id;
    $checkcart = DB::table('orders')
               ->where('address_id', $address_id)
               ->get();
    if(count($checkcart)==0) {
        $deladdress= DB::table('address')
         ->where('address_id',$address_id)
         ->update(['select_status'=>2]);
        
    }  
    else{
    $deladdress= DB::table('address')
         ->where('address_id',$address_id)
         ->update(['select_status'=>2]);
    }
  
       if($deladdress){
         
                $message = array('status'=>'1', 'message'=>'Address Removed');
                return $message;
                            }		
          else{
                 $message = array('status'=>'0', 'message'=>'Try Again Later');
	            return $message;
    	}    
     }     
          
     
      
public function edit_add(Request $request)
    {
           $address_id = $request->address_id;
           $lat= $request->lat;
           $lng = $request->lng;
           $user_id = $request->user_id;
            $unselect= DB::table('address')
                     ->where('user_id' ,$user_id)
                     ->get();
                     
            if(count($unselect)>0){
            // $unselect= DB::table('address')
            //          ->where('user_id' ,$user_id)
            //          ->update(['select_status'=> 0]);
            }
            
            $receiver_name = $request->receiver_name;
            $receiver_phone = $request->receiver_phone;
           
             $city = $request->city_name;
            $citydet = DB::table('city')
                      ->where('city_name',$city)
                      ->first();
            if(!empty($citydet->city_id))
            {
            @$city_id = @$citydet->city_id;
            }else{
            $city_id="-";
            }
            
            $society = $request->society_name;
           $socitydet = DB::table('society')
                      ->where('society_name',$society)
                      ->first();
            @$society_id = @$socitydet->society_id;
            $house_no = $request->house_no;
            $landmark = (!empty($request->landmark)) ? ($request->landmark) : ('');
            $state = (!empty($request->state)) ? ($request->state) : ('');
            $pin = (!empty($request->pin)) ? ($request->pin) : ('');
            $emirates=(!empty($request->emirates)) ? ($request->emirates) : ('');
            $building_villa=(!empty($request->building_villa)) ? ($request->building_villa) : ('');
            $street=(!empty($request->street)) ? ($request->street) : ('');
            $prefix_code=(!empty($request->prefix_code)) ? ($request->prefix_code) : ('');
            $country_code=(!empty($request->country_code)) ? ($request->country_code) : ('');
            
            $to_name=(!empty($request->to_name)) ? ($request->to_name) : ('');
            $flag_code=(!empty($request->flag_code)) ? ($request->flag_code) : ('');
            $cityname=(!empty($request->cityname)) ? ($request->cityname) : ('');
            $whom=(!empty($request->whom)) ? ($request->whom) : ('');
             
            
            if(empty($lat) && empty($lng)){
            $map1 = DB::table('map_api')
            ->first();
            $apiKey = $map1->map_api_key; // Google maps now requires an API key.
            // Get lat and long by address         
            $address = $city; // Google HQ
            // Get JSON results from this request
            $geo = file_get_contents('https://maps.googleapis.com/maps/api/geocode/json?address='.urlencode($address).'&sensor=false&key='.$apiKey);
            $geo = json_decode($geo, true); // Convert the JSON to an array
            
            if (isset($geo['status']) && ($geo['status'] == 'OK')) {
            $lat = $geo['results'][0]['geometry']['location']['lat']; // Latitude
            $lng = $geo['results'][0]['geometry']['location']['lng']; // Longitude
            }
            } 
            
            if(empty($country_code) || $country_code == ''){
            $country_codes=$request->country_codes;
            }else
            {
            $country_codes=$country_code;   
            }
            
            $status= 1;
         
            $added_at= Carbon::Now();
            $type = $request->type;
      
    	    
                $insertaddress = DB::table('address')
                ->where('address_id', $address_id)
                ->update([
                'receiver_name'=>$receiver_name,
                'receiver_phone'=>$receiver_phone,
                'city'=>$city,
                'society'=>$society,
                'house_no'=>$house_no,
                'landmark'=> $landmark,
                'state'=>$state,
                'lat' => $lat,
                'lng' => $lng,
                'type'=>$type,
                'updated_at'=>$added_at,
                'to_name'=>$to_name,
                'building_villa'=>$building_villa,
                'prefix_code'=>$prefix_code,
                'street'=>$street,
                'flag_code'=>$flag_code,
                'country_code'=>$country_codes,
                'cityname'=>$cityname,
                'whom'=>$whom,
                ]);
                            
          if($insertaddress){
                $message = array('status'=>'1', 'message'=>'Address Saved');
                return $message;
                            }		
          else{
                 $message = array('status'=>'0', 'message'=>'Already updated');
	            return $message;
    	}  
     }  
      
      
  public function show_all_address(Request $request)
    {
    $user_id = $request->user_id;

    $types = DB::table('address')
         ->where('user_id',$user_id)
         ->where('select_status','!=',2)
         ->select('type','address_id')
         ->get();
         
         
    if(count($types)>0){     
       $typess = $types->unique('type');        
          
           $type = NULL;
        foreach($typess as $store)
        {
           
                $type[] = $store; 
            
        }   
    }
    else{
        $home[]=array('data'=>'No Address Found');
        return $home;
    }
      if(count($type)>0){
		   foreach($type as $addresses)
		   {
			   $address_id[]=$addresses->address_id;
		   }
		    $check = DB::table('address')
             ->WhereIn('address_id',$address_id)
		     ->where('select_status',1)
		     ->get();
    if(count($check)==0){
		   $selected =   DB::table('address')
         ->where('user_id',$user_id)
         ->where('select_status',1)
	     ->update(['select_status'=>0]);
	}
      
         
    $address = NULL;
     foreach($type as $types){  
    $addresss = DB::table('address')
         ->where('user_id',$user_id)
         ->where('select_status','!=',2)
         ->where('type', $types->type)
         ->get();
         $address = NULL;
        foreach($addresss as $store)
        {
            
                $address[] = $store; 
            
        }     
         if($address != NULL){     
            $home[]=array('type'=>$types->type, 'data'=>$address);
          }else{
           $home[]=array('data'=>'No Address Found');  
          }
                    
     }
      }
        else{
            $home[]=array('data'=>'No Address Found');
        }
        return $home;
     }      
     
     
    
    
    public function societyforadd(Request $request)
    {
  
    $store_id = $request->store_id;
   
    
    $society= DB::table('service_area')
        ->select('society_name','society_id')
        //  ->where('store_id',$store_id)
         ->get();
         
    
         
       if(count($society)>0){
                $message = array('status'=>'1', 'message'=>'Society list','data'=>$society);
                return $message;
                            }		
          else{
                 $message = array('status'=>'0', 'message'=>'Society not found');
	            return $message;
    	}    
     }
     
     
     
    public function callbacktype(Request $request)
    {

        $callback_type= DB::table('tbl_callback_type')
        ->select('*')
        ->get();
        
        if(count($callback_type)>0){
        $message = array('status'=>'1', 'message'=>'Callback Type','data'=>$callback_type);
        return $message;
        }		
        else{
        $message = array('status'=>'0', 'message'=>'Callback Type not found');
        return $message;
        }    
        }
        
        
        
  public function show_address_edit(Request $request)
    {
  
            $address_id = $request->address_id;
            
            $address= DB::table('address')
            ->select('*')
            ->where('address_id',$address_id)
            ->first();
            
            $country_code=str_replace("+","",$address->country_code);
            
            
             $countrycode= DB::table('tbl_country')
            ->select('*')
            ->where('phone_code',$country_code)
            ->first();
            if(@$countrycode->country_code){
                $countryCode=$countrycode->country_code;
            }else
            {
                $countryCode='ae';
            }
            
            $data=array(
                'receiver_name'=>$address->receiver_name,
                'receiver_phone'=>$address->receiver_phone,
                'society'=>$address->society,
                'building_villa'=>$address->building_villa,
                'house_no'=>$address->house_no,
                'landmark'=>$address->landmark,
                'address_id'=>$address->address_id,
                'type'=>$address->type,
                'city'=>$address->city,
                'receiver_name'=>$address->receiver_name,
                'countrycode'=>$address->country_code,
                'cityname'=>$address->cityname,
                'whom'=>$address->whom,
                'lat'=>$address->lat,
                'lng'=>$address->lng,
                );
            
           return json_encode($data);
     }
     
     public function fetchuser_addresses(Request $request)
     {
          $user_id = $request->user_id;

          $user_addresses = DB::table('user_addresses')
          ->where('user_id', $user_id)
          ->orderBy('created_at', 'desc')
          ->first();
          
          $Homeaddresses = DB::table('address')
          ->where('user_id', $user_id)
          ->where('type','Home')
          ->where('select_status','!=','2')
          ->get();
          
          $Officeaddresses = DB::table('address')
          ->where('user_id', $user_id)
          ->where('type','Office')
          ->where('select_status','!=','2')
          ->get();
          
          if ($Homeaddresses || $user_addresses || $Officeaddresses) {
               $message = array('status'=>'1', 'message'=>' data found','data'=>$user_addresses,'home'=>$Homeaddresses,'office'=>$Officeaddresses);
          } else {
               $message = array('status'=>'0', 'message'=>'data not found');
          }
           return $message;

     }
      
}