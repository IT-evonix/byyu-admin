<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Carbon\Carbon;
use App\Traits\SendSms;
use App\Traits\SendMail;
use App\Models\User;
use Hash;
use App\Models\Wallet;


class UserController extends Controller
{
    use SendSms;
    use SendMail;

 public function __construct(){
        $storage =  DB::table('image_space')
                    ->first();

        if($storage->aws == 1){
            $this->storage_space = "s3.aws";
        }
        else if($storage->digital_ocean == 1){
            $this->storage_space = "s3.digitalocean";
        }else{
            $this->storage_space ="same_server";
        }

    }

public function social_login(Request $request)
    {
    $logintype = $request->type;
    $device_id = $request->device_id;
    if($logintype == 'google'){
       $user_email = $request->user_email;
       $checkuser = DB::table('users')
                  ->leftJoin('city','users.user_city','=','city.city_id')
                  ->leftJoin('society','users.user_area','=','society.society_id')
                  ->select('users.*','city.city_name','society.society_name')
                  ->where('users.email',$user_email)
                  ->where('users.is_verified','!=',0)
                  ->first();

      
      if($checkuser){
          $updateDeviceId = DB::table('users')
    		              ->where('email',$user_email)
    		              ->update(['device_id'=>$device_id]);
            $user = User::where('email',$user_email)
                    ->first();
              
              $token = $user->createToken('token')->accessToken;   
            
             $user_id= $user->id;           
             $sum = DB::table('store_orders')
            ->where('store_approval',$user_id)
            ->where('order_cart_id', "incart")
            ->select(DB::raw('SUM(store_orders.price) as sum'),DB::raw('COUNT(store_orders.store_order_id) as count'))
            ->first();
            
            if($sum && $user_id != NULL){
                $countp = $sum->count;
            }else{
                $countp = 0;
            }
               $checkuser->cart_count=$countp;
               
                 $message = array('status'=>'1', 'message'=>'Login Successfully','data'=>$checkuser, 'token'=>$token);
                return $message;
      }else{
          $delete = DB::table('users')
                  ->where('email',$user_email)
                  ->where('is_verified', 0)
                  ->delete();
                  
            
             $Userreg = DB::table('users')
                         ->insertGetId(['email'=> $user_email,'name'=>'User','is_verified'=>0]);      
            
             DB::table('notificationby')
    						->insert(['user_id'=> $Userreg,
    						'sms'=> '1',
    						'app'=> '1',
    						'email'=> '1']);      
         $message = array('status'=>'2', 'message'=>'go to register details page', 'data'=>$user_email);
                return $message;
      }
    }
     elseif($logintype == 'apple'){
          $email = $request->user_email;
       $fb_id = $request->apple_id;
        $checkuser = DB::table('users')
                  ->leftJoin('city','users.user_city','=','city.city_id')
                  ->leftJoin('society','users.user_area','=','society.society_id')
                  ->select('users.*','city.city_name','society.society_name')
                  ->where('users.is_verified','!=',0)
                  ->where('users.facebook_id',$fb_id)
                  ->orWhere('users.email', $email)
                  ->first();

      if($checkuser){
          $updateDeviceId = DB::table('users')
    		              ->where('facebook_id',$fb_id)
                          ->orWhere('email', $email)
    		              ->update(['device_id'=>$device_id]);
    		 $user = User::where('facebook_id',$fb_id)
                          ->orWhere('email', $email)
                    ->first();             
            $token = $user->createToken('token')->accessToken; 
             $user_id= $user->id;           
             $sum = DB::table('store_orders')
            ->where('store_approval',$user_id)
            ->where('order_cart_id', "incart")
            ->select(DB::raw('SUM(store_orders.price) as sum'),DB::raw('COUNT(store_orders.store_order_id) as count'))
            ->first();
            
            if($sum && $user_id != NULL){
                $countp = $sum->count;
            }else{
                $countp = 0;
            }
               $checkuser->cart_count=$countp;
            
                 $message = array('status'=>'1', 'message'=>'Login Successfully','data'=>$checkuser, 'token'=>$token);
                return $message;
      }else{
        $delete = DB::table('users')
                   ->where('is_verified','!=',0)
                     ->where('facebook_id',$fb_id)
                    ->orWhere('email', $email)
                  ->delete();
          
           $Userreg = DB::table('users')
                         ->insertGetId(['email'=> $email,'facebook_id'=>$fb_id,'name'=>'User','is_verified'=>0]);
           
           $appsetting=DB::table('notificationby')
    						->insert(['user_id'=> $Userreg,
    						'sms'=> '1',
    						'app'=> '1',
    						'email'=> '1']);        
         $message = array('status'=>'4', 'message'=>'go to register details page', 'apple_id' =>$fb_id);
                return $message;
      }
    }
    else{
     $email = $request->user_email;
       $fb_id= $request->facebook_id;
	   if($fb_id == NULL && $email != NULL){
		   $checkuser = DB::table('users')
                  ->leftJoin('city','users.user_city','=','city.city_id')
                  ->leftJoin('society','users.user_area','=','society.society_id')
                  ->select('users.*','city.city_name','society.society_name')
                  ->where('users.email', $email)
				  ->where('users.is_verified','!=',0)
                  ->first();
	   }elseif($fb_id != NULL){
        $checkuser = DB::table('users')
                  ->leftJoin('city','users.user_city','=','city.city_id')
                  ->leftJoin('society','users.user_area','=','society.society_id')
                  ->select('users.*','city.city_name','society.society_name')
                  ->where('users.facebook_id',$fb_id)
				  ->where('users.is_verified','!=',0)
                  ->first();
	   }else{
		    $message = array('status'=>'3', 'message'=>'go to register details page', 'fb_id' =>NULL);
                return $message;
	   }
      if($checkuser){
          $updateDeviceId = DB::table('users')
    		              ->where('facebook_id',$fb_id)
                          ->orWhere('email', $email)
    		              ->update(['device_id'=>$device_id]);
    		$user = User::where('facebook_id',$fb_id)
                          ->orWhere('email', $email)
                    ->first();             
            $token = $user->createToken('token')->accessToken; 
             $user_id= $user->id;           
             $sum = DB::table('store_orders')
            ->where('store_approval',$user_id)
            ->where('order_cart_id', "incart")
            ->select(DB::raw('SUM(store_orders.price) as sum'),DB::raw('COUNT(store_orders.store_order_id) as count'))
            ->first();
            
            if($sum && $user_id != NULL){
                $countp = $sum->count;
            }else{
                $countp = 0;
            }
               $checkuser->cart_count=$countp;
            
                 $message = array('status'=>'1', 'message'=>'Login Successfully','data'=>$checkuser, 'token'=>$token);
                return $message;
      }else{
        $delete = DB::table('users')
                   ->where('is_verified',0)
                     ->where('facebook_id',$fb_id)
                    ->orWhere('email', $email)
                  ->delete();
                  
         $Userreg = DB::table('users')
                         ->insertGetId(['email'=> $email,'facebook_id'=>$fb_id,'name'=>'User','is_verified'=>0]); 
           
             $appsetting=DB::table('notificationby')
    						->insert(['user_id'=> $Userreg,
    						'sms'=> '1',
    						'app'=> '1',
    						'email'=> '1']);
                         
         $message = array('status'=>'3', 'message'=>'go to register details page', 'fb_id' =>$fb_id);
                return $message;
      }
    }

   }
 public function login(Request $request)
    
     {
        $user_phone = $request->user_phone;
        $device_id = $request->device_id;
        $country_code = $request->country_code;
        $reactivate = $request->reactivate;
        $reg_date=date('Y-m-d');
         
            
        $checkUser = DB::table('users') 
                        ->where('user_phone', $user_phone)
			            ->where('user_type','!=','guest')
                        ->where('is_verified', 1)
                        ->first();
        
        $check_account_activate_deactivate = DB::table('users') 
        ->where('user_phone', $user_phone)
		->where('user_type','!=','guest')
        ->where('activate_deactivate_status', 'deactivate')
        ->get();                
        
        if(count($check_account_activate_deactivate) == 0){ 

        if($checkUser){
                      
                    $Userdetails = DB::table('users')
                        ->where('user_phone', $user_phone)
						->where('user_type','!=','guest')
                        ->first();

                    $updateDeviceId = DB::table('users')
                                    ->where('user_phone', $user_phone)
						            ->where('user_type','!=','guest')
                                    ->update(['device_id'=>$device_id]);
                                    
                $chars = "0123456789";
                $otpval = "";
                for ($i = 0; $i < 6; $i++){
                $otpval .= $chars[mt_rand(0, strlen($chars)-1)];
                }
                
                
                if($user_phone == 898989898)
                {
                 $otpval='123456';
                }
                else
                {
                  $otpval=$otpval;
                }
                
                // $otpval = '123456';
                
             $firebase_st = DB::table('firebase')
                ->first();
            if($firebase_st->status == 0){ 
                  $updateotp = DB::table('users')
                                    ->where('user_phone', $user_phone)
					                ->where('user_type','!=','guest')
                                    ->update(['otp_value'=>$otpval,'login_datetime' => now()]);
            $otpmsg = $this->otpmsg($otpval,$user_phone);
            }
            
            
            
                $message = array('status'=>'1', 'message'=>'Verify OTP for Login', 'data'=>$Userdetails);
                return $message;    
              }
           else{
            $unvuser = DB::table('users')
                        ->where('user_phone', $user_phone)
				       ->where('user_type','!=','guest')
                        ->where('is_verified', 0)
                        ->first();

               if($unvuser){
                 $delete = DB::table('users')
                        ->where('user_phone', $user_phone)
					    ->where('user_type','!=','guest')
                        ->where('is_verified', 0)
                        ->delete();
               }   

               $Userreg = DB::table('users')
                         ->insertGetId(['user_phone'=> $user_phone,'country_code'=>$country_code,'name'=>'User','is_verified'=>0,'reg_date'=>$reg_date]);
    
                $Userdetails = DB::table('users')
                        ->where('user_phone', $user_phone)
					    ->where('user_type','!=','guest')
                        ->first();
                        
                   $appsetting=DB::table('notificationby')
    						->insert(['user_id'=> $Userreg,
    						'sms'=> '1',
    						'app'=> '1',
    						'email'=> '1']);
                          
                                  
                $message = array('status'=>'2', 'message'=>'go to register details page', 'data'=>$user_phone,'user_id'=>$Userreg);
                return $message;
                 
           }
           
        }else{
      
          if(isset($reactivate) && $reactivate == 1){
             if($checkUser){
                      
                $Userdetails = DB::table('users')
                    ->where('user_phone', $user_phone)
					->where('user_type','!=','guest')
                    ->first();

                $updateDeviceId = DB::table('users')
                                ->where('user_phone', $user_phone)
					            ->where('user_type','!=','guest') 
                                ->update(['device_id'=>$device_id]);
                                
                $chars = "0123456789";
                $otpval = "";
                for ($i = 0; $i < 6; $i++){
                $otpval .= $chars[mt_rand(0, strlen($chars)-1)];
                }
                
                
                if($user_phone == 541234567)
                {
                 $otpval='123456';
                }
                else
                {
                  $otpval=$otpval;
                }
                
                // $otpval = '123456';
                
                $firebase_st = DB::table('firebase')
                    ->first();
                if($firebase_st->status == 0){ 
                      $updateotp = DB::table('users')
                                        ->where('user_phone', $user_phone)
						                ->where('user_type','!=','guest') 
                                        ->update(['otp_value'=>$otpval]);
                $otpmsg = $this->otpmsg($otpval,$user_phone);
                }
            
            
            
                $message = array('status'=>'1', 'message'=>'Verify OTP for Login', 'data'=>$Userdetails);
                return $message;    
              }
           else{
               $unvuser = DB::table('users')
                        ->where('user_phone', $user_phone)
				       ->where('user_type','!=','guest')
                        ->where('is_verified', 0)
                        ->first();

               if($unvuser){
                 $delete = DB::table('users')
                        ->where('user_phone', $user_phone)
					    ->where('user_type','!=','guest')
                        ->where('is_verified', 0)
                        ->delete();
               }   

               $Userreg = DB::table('users')
                         ->insertGetId(['user_phone'=> $user_phone,'country_code'=>$country_code,'name'=>'User','is_verified'=>0,'reg_date'=>$reg_date]);
    
                $Userdetails = DB::table('users')
                        ->where('user_phone', $user_phone)
					    ->where('user_type','!=','guest')
                        ->first();
                        
                   $appsetting=DB::table('notificationby')
    						->insert(['user_id'=> $Userreg,
    						'sms'=> '1',
    						'app'=> '1',
    						'email'=> '1']);
                          
                                  
                $message = array('status'=>'2', 'message'=>'go to register details page', 'data'=>$user_phone);
                return $message;
                 
           } 
          }else{
            $message = array('status'=>'3', 'message'=>'Your account is been deactivated, Please verify your mobile number to reactivate it.');
            return $message;        
          }
        
      
       }
    }
    
    
    public function validates(Request $request)
    {
      
            return response()->json(['error' => 'UnAuthorised'], 401);
        
    }
   

   public function verifyotpfirebase(Request $request)
    {
        $phone = $request->user_phone;
        $status = $request->status;
        $device_id = $request->device_id;
        	$checuss = User::first();
        $referral_code = $request->referral_code;
        $smsby = DB::table('smsby') 
              ->first();
         $created_at = Carbon::now();       
        // check for otp verify
        $getUser = DB::table('users')
                  ->where('user_phone', $phone)
                    ->first();
                    
        $user_name =  $getUser->name;
        $user_phone = $getUser->user_phone;
        $user_email = $getUser->email;
        $ver = $getUser->is_verified;
                    
                    
        if($getUser){
            
            if($status == "success" || $status == "Success" || $status == "SUCCESS"){
               

               if($ver==0){
                 if($referral_code != NULL){
                    $getReferredUser1 = DB::table('users')
                                        ->where('referral_code', $referral_code)
                                        ->first();
                     $getuser = DB::table('users')
                            ->where('user_phone', $user_phone)
                            ->first();
                    if($getReferredUser1){
                          
                        $insertReferral = DB::table('tbl_referral')
                                       
                                            ->insert([
                                                'user_id'=>$getuser->id,
                                                'referral_by'=>$getReferredUser1->id,
                                                'created_at'=>$created_at,
                                            ]);
                    $getScratchCard = DB::table('referral_points')
                                ->first();

                   $scratch_card_offers = json_decode($getScratchCard->points);
                   $earning = rand($scratch_card_offers->min, $scratch_card_offers->max);

                   $earn = "You've won ₹ ".$earning;
                   
                   //maruti 10-10-2022
                   /*
                   /////referral by user//////
                    $userupdate = DB::table('users')
                                        ->where('referral_code', $referral_code)
                                        ->update(['wallet'=>$getReferredUser1->wallet + $earning]);
                    //////referral to user /////////
                      $userupdate2 = DB::table('users')
                                        ->where('user_phone', $phone)
                                        ->update(['wallet'=>$earning]);   */                

                    }
                    else{
                        $message = array('status'=>'0', 'message'=>'wrong referral code');
                        return $message;
                    }
                }else{
                     $getReferral = DB::table('tbl_referral')
                                       ->where('user_id',$getUser->id)
                                       ->first();
                 if($getReferral){                  
                     $getScratchCard = DB::table('referral_points')
                                ->first();
           
                   $scratch_card_offers = json_decode($getScratchCard->points);
                   $earning = rand($scratch_card_offers->min, $scratch_card_offers->max);

                   $earn = "You've won ₹ ".$earning;                  
                   
                      //maruti 10-10-2022               
                         /*$userupdate = DB::table('users')
                                        ->where('id', $getReferral->referral_by)
                                        ->update(['wallet'=>$getReferredUser1->wallet + $earning]);*/
                    }                   
                }
               }
                // verify phone
                $getUser2 = User::where('user_phone', $phone)
                            ->update(['is_verified'=>1]);
                 $updateDeviceId = DB::table('users')
    		                        ->where('user_phone', $phone)
    		                        ->update(['device_id'=>$device_id]);
    		   if($ver==0){                      
                //  $welcomemessage = $this->welmsg($user_name,$user_phone,$user_email); 
                 
                //  $welcomemail = $this->welmail($user_name,$user_phone,$user_email);  
    		   }
                 $user = User::where('user_phone', $phone)
                    ->first();
                 $token = $user->createToken('token')->accessToken;
                  $user_id= $user->id;           
             $sum = DB::table('store_orders')
            ->where('store_approval',$user_id)
            ->where('order_cart_id', "incart")
            ->select(DB::raw('SUM(store_orders.price) as sum'),DB::raw('COUNT(store_orders.store_order_id) as count'))
            ->first();
            
            if($sum && $user_id != NULL){
                $countp = $sum->count;
            }else{
                $countp = 0;
            }
            
            $getUser->cart_count=$countp;
               
                $message = array('status'=>'1', 'message'=>"Phone Verified! login successfully", 'data'=> $getUser, 'token'=>$token);
                return $message;
            }
            else{
                $message = array('status'=>'0', 'message'=>"Wrong OTPss");
                return $message;
            }
       
        }
        else{
            $message = array('status'=>'0', 'message'=>"User not registered");
            return $message;
        }
        
    }


  public function register_details(Request $request)
    {
        $user_phone = $request->user_phone;
		$user_email = $request->user_email;
		$password = Hash::make($request->password);
		$fb_id = $request->fb_id;
		$user_city = $request->user_city;
		$user_area = $request->user_area;
		
		$user_gender = $request->user_gender;
		$whatsapp_flag = $request->whatsapp_flag;
		$privacy_policy_flag = $request->privacy_policy_flag;
		$flag_code = $request->flag_code;
		$dob = $request->dob;


        $checkUserMobile = DB::table('users')
        ->where('user_phone', $user_phone)
        ->where('is_verified', 1)
        ->get();
        if (count($checkUserMobile)>0) {
        $message = array('status'=>'0', 'message'=>'This Mobile Number is already registered');
        return $message;  
        }
	
        $checkUserEmail = DB::table('users')
        ->where('email', $user_email)
        ->where('is_verified', 1)
        ->get();
        
         
        
        if(count($checkUserEmail) == 0){
        
	
	
		//dd($user_area);
		
		$fb_id = $request->facebook_id;
		$country_code=$request->country_code;
		$prefix_code=$request->prefix_code;
        $name = $request->name;
        $u_name1 = str_replace(' ', '', $name);
        $u_name2 = str_replace('.', '', $u_name1);
        $u_name3 = str_replace('-', '', $u_name2);
        $u_name = str_replace(',', '', $u_name3);
        $referral_code1 = $request->referral_code;
         $startingg = str_replace(' ', '', $u_name);
         $startingg1 = strtoupper(substr($u_name , 0, 4));

        $emirates=$request->emirates;
        $landmark=$request->landmark;
        $building_villa=$request->building_villa;
        $street=$request->street;
        
        

        // $chars="0123456789";
        // $referral_code = "";
        // for ($i = 0; $i < 10; $i++){
        // $referral_code .= $chars[mt_rand(0, strlen($chars)-1)];
        // }
        // $referralCode=rand(100000,999999);
        // $referral_c =$startingg1.$referralCode;
        
        
        $charcount=strlen($startingg1);
        $count=((4-$charcount)+2);
        $chars="0123456789";
        $referral_code = "";
        for ($i = 0; $i < $count; $i++){
        $referral_code .= $chars[mt_rand(0, strlen($chars)-1)];
        }
        
        $referral_c=$startingg1."".$referral_code;
     
           	$date = date('d-m-Y');	          
    	 if($request->user_image){
            $image = $request->user_image;
            $fileName = $image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);
           

           if($this->storage_space != "same_server"){
                $image_name = $image->getClientOriginalName();
                $image = $request->file('user_image');
                $filePath = '/user/'.$image_name;
                Storage::disk($this->storage_space)->put($filePath, fopen($request->file('user_image'), 'r+'), 'public');
            }
            else{
           
           $image->move('images/user/'.$date.'/', $fileName);
            $filePath = '/images/user/'.$date.'/'.$fileName;
        
            }
        }
          else{
               $filePath = 'N/A';
            }
			
//         if($fb_id == NULL){
//              $check = DB::table('users')
//                 ->where('user_phone', $user_phone)
// 				//->Where('email',$user_email)
//                 ->first();
//         }else{
// 			$check = DB::table('users')
//                 ->where('user_phone', $user_phone)
// 				//->orWhere('email',$user_email)
// 				//->orWhere('facebook_id',$fb_id)
//                 ->first();
// 		}

        $usercheck = DB::table('users')
                 ->where('user_phone', $user_phone)
                 ->first();
        if($usercheck){
            $check = DB::table('users')
                 ->where('user_phone', $user_phone)
                 ->first();
        }else{
            
            $reg_date=date('Y-m-d');
            
            $unvuser = DB::table('users')
                    ->where('user_phone', $user_phone)
                    ->where('is_verified', 0)
                    ->first();

           if($unvuser){
             $delete = DB::table('users')
                    ->where('user_phone', $user_phone)
                    ->where('is_verified', 0)
                    ->delete();
           } 
            
            
            $Userreg = DB::table('users')
                         ->insertGetId(['user_phone'=> $user_phone,'name'=>'User','is_verified'=>0,'reg_date'=>$reg_date]);
            $appsetting=DB::table('notificationby')
					->insert(['user_id'=> $Userreg,
					'sms'=> '1',
					'app'=> '1',
					'email'=> '1']);
			$check = DB::table('users')
                 ->where('user_phone', $user_phone)
                 ->first();
        }
        
       // dd($check);
        
        if($request->user_area == null){
           
		   //$user_area = $request->address;
		   $house_no = $request->building_villa;
		   $state ="";
           $pin ="";
           $emirates=$request->emirates;
           $landmark=$request->landmark;
           $building_villa=$request->building_villa;
           $street=$request->street;
           
           $addressdet = $request->address;
           
              $socitydetexit = DB::table('society')
                ->where('society_name', 'like', '%' . $addressdet . '%')
                ->orderBy('society_id', 'DESC')
                ->first(); 
           // dd($socitydetexit);
            if($socitydetexit){
               // dd(123);
                $society_id = $socitydetexit->society_id;
                $society_name = $socitydetexit->society_name;
                $society_lat = $socitydetexit->lat;
                $society_lng = $socitydetexit->lng;
            }else{
                 $map1 = DB::table('map_api')
                     ->first();
                 $apiKey = $map1->map_api_key; // Google maps now requires an API key.
                // Get lat and long by address         
                $address = $addressdet; // Google HQ
                // Get JSON results from this request
                $geo = file_get_contents('https://maps.googleapis.com/maps/api/geocode/json?address='.urlencode($address).'&sensor=false&key='.$apiKey);
                $geo = json_decode($geo, true); // Convert the JSON to an array
                
                if (isset($geo['status']) && ($geo['status'] == 'OK')) {
                  $latitude = $geo['results'][0]['geometry']['location']['lat']; // Latitude
                  $longitude = $geo['results'][0]['geometry']['location']['lng']; // Longitude
                }
                //dd($geo);
                
                //Duabi all code open 
                if(strpos($addressdet, "Dubai") !== false){
                $flag=1;
                }else
                {
                if(strpos(strtolower($addressdet), "dubai") !== false){
                $flag=1;
                }else
                {
                $flag=0;
                }
                }
                
                
                
                
                $insertsociety = DB::table('society')
                ->insertGetId([
                'society_name'=>$addressdet,
                'city_id'=>$user_city,
                'lat'=>$latitude,
                'lng'=>$longitude,
                'flag'=>$flag
                ]);
                
                 $socitydetnew = DB::table('society')
                ->where('society_id',$insertsociety)
                ->first(); 
                
                $society_id = $socitydetnew->society_id;
                $society_name = $socitydetnew->society_name;
                $society_lat = $socitydetnew->lat;
                $society_lng = $socitydetnew->lng;
            }
           
        if((empty($society_lat) && empty($society_lng)) || ($society_lat==NULL && $society_lng==NULL) ){
        $message = array('status'=>'0', 'message'=>'We are unable to locate the address entered. Kindly selet address with nearest landmark');
        return $message;
        }           
             $citys = DB::table('city')
            ->where('city_id',$user_city)
            ->first();    
         // dd($society_lat); 
		 /* $insertaddress = DB::table('address')
            ->insert([
            'user_id'=>$check->id,
            'receiver_name'=>$name,
            'receiver_phone'=>$user_phone,
            'city'=>$citys->city_name,
            'society'=>$society_name,
            'city_id'=>$user_city,
           // 'society_id'=>$user_area,
            'society_id'=>$society_id,
            'house_no'=>$house_no,
            'landmark'=> $landmark,
            'state'=>$state,
            'pincode'=>$pin,
            'select_status'=>1,
            'lat' => $society_lat,
            'lng' => $society_lng,
            'type'=>"Home",
            'added_at'=>date('Y-m-d H:i:s'),
            'emirates'=>$emirates,
            'building_villa'=>$building_villa,
            'street'=>$street,
            'country_code'=>$country_code,
            'prefix_code'=>$prefix_code
            ]);
		   */
		    $user_area = $society_id;
		     
		}else{
		     $user_area = $request->user_area;
		}   
           
         
        if($check){
            
            
            
            if($check->activate_deactivate_status == 'deactivate'){
            // $message = array('status'=>'0', 'message'=>'User Already Registered with this email or phone number');
            $message = array('status'=>'0', 'message'=>'Your account has been deleted with this phone number.Please enter new contact number.');
            return $message;
            }    
            
            
            if($check->is_verified != 0){
            // $message = array('status'=>'0', 'message'=>'User Already Registered with this email or phone number');
            $message = array('status'=>'0', 'message'=>'User already registered with this phone number');
            return $message;
            }
                    
            $socitydet = DB::table('society')
            ->where('society_id',$user_area)
            ->first();    
            
           // dd($socitydet);
            
            $citys = DB::table('city')
            ->where('city_id',$user_city)
            ->first();    
            
            
            @$society_name = $socitydet->society_name;
            @$house_no = $request->building_villa;
            @$state ="";
            @$pin ="";
            @$lat = $socitydet->lat;
            @$lng = $socitydet->lng;
            
            $emirates=$request->emirates;
            $landmark=$request->landmark;
            $building_villa=$request->building_villa;
            $street=$request->street;
            
        $checkaddress =  DB::table('address')
                        ->where('user_id', $check->id)
                        ->first();
         
        if((empty($lat) && empty($lng) || ($lat==NULL && $lng==NULL) ) ){
        $message = array('status'=>'0', 'message'=>'We are unable to locate the address entered. Kindly selet address with nearest landmark');
        return $message;
        }     
                        
        if(empty($checkaddress)){    
           
           /* $insertaddress = DB::table('address')
            ->insert([
            'user_id'=>$check->id,
            'receiver_name'=>$name,
            'receiver_phone'=>$user_phone,
            'city'=>$citys->city_name,
            'society'=>$society_name,
            'city_id'=>@$user_city,
            'society_id'=>@$user_area,
            'house_no'=>$house_no,
            'landmark'=> $landmark,
            'state'=>$state,
            'pincode'=>$pin,
            'select_status'=>1,
            'lat' => $lat,
            'lng' => $lng,
            'type'=>"Home",
            'added_at'=>date('Y-m-d H:i:s'),
            'emirates'=>$emirates,
            'building_villa'=>$building_villa,
            'street'=>$street,
            'country_code'=>$country_code,
            'prefix_code'=>$prefix_code
            ]);*/
            
        }    
            @$status= 1;
                    
                    
                    if($country_code !='971'){
                    $whatsapp_flag=1;    
                    }else
                    {
                     $whatsapp_flag=$request->whatsapp_flag;
                    }
                    
                    $updateUser = DB::table('users')
                    ->where('id', $check->id)
                    ->update([
                        'name'=>$name,
                        'email'=>$user_email,
                        'user_phone'=>$user_phone, 
                        'user_city'=>$user_city,
                        'user_area'=>$user_area, 
                        'user_image'=>$filePath,
                        'referral_code'=>$referral_c,
                        'password'=>$password,
                        'emirates'=>$emirates,
                        'landmark'=>$landmark,
                        'building_villa'=>$building_villa,
                        'street'=>$street,
                        'actual_device_id'=>@$request->actual_device_id,
                        'user_gender' => $request->user_gender,
		                'whatsapp_flag' =>$whatsapp_flag,
		                'country_code'=>$country_code,
		                'privacy_policy_flag' => $request->privacy_policy_flag,
		                'flag_code'=>$flag_code,
		                'dob'=>$dob
                       ]);
     
                    $download_app_registration_delete= DB::table('tbl_download_app_not_registration_user')
                    ->where('actual_device_id',@$request->actual_device_id)
                    ->delete();  
     
                    
                    $chars = "0123456789";
                    $otpval = "";
                    for ($i = 0; $i < 6; $i++){
                    $otpval .= $chars[mt_rand(0, strlen($chars)-1)];
                    }
                    

                    if($user_phone == 898989898)
                    {
                    $otpval='123456';
                    }
                    else
                    {
                    $otpval=$otpval;
                    }
                    
                    // $otpval='123456';
                    
                    $user = User::where('user_phone', $user_phone)->first();
                    $firebase_st = DB::table('firebase')
                    ->first();
                    if($firebase_st->status == 0){   
                    $updateotp = DB::table('users')
                    ->where('user_phone', $user_phone)
                    ->update(['otp_value'=>$otpval]);
                    $otpmsg = $this->otpmsg($otpval,$user_phone);
                    }
                    // dd($otpval);
                    $created_at=Carbon::now();
                    
                    
                    //Referral Code 
                    
                    if($referral_code1 != NULL){
                        
                    $getReferredUser1 = DB::table('users')
                    ->where('referral_code', $referral_code1)
                    ->first();
                    
                    $getuser = DB::table('users')
                    ->where('user_phone', $user_phone)
                    ->first();
                    
                    if($getReferredUser1){
                     $wallet_amt=$getReferredUser1->referral_amount; 
                     $wallet_amt_referral=$getReferredUser1->referral_return_amount; 
                     $todaysss=date('Ymd');    
                     $duplicate_check = DB::table('tbl_referral')
                    ->where('user_id', $getuser->id)
                    ->where('referral_code',$referral_code1)
                    ->get();
                    if(count($duplicate_check) == 0) { 
                    $insertReferral = DB::table('tbl_referral')
                    ->insert([
                    'user_id'=>$getuser->id,
                    'referral_by'=>$getReferredUser1->id,
                    'referral_code'=>$referral_code1,
                    'referral_amount'=>$wallet_amt,
                    'created_at'=>$created_at,
                    ]);
                    
                    
                    $userupdate2 = DB::table('users')
                    ->where('user_phone', $user_phone)
                    ->update(['wallet'=>$wallet_amt]); 
                    
                    //Wallet Table add reward Wallet amount 
                    
                    $wallet = new Wallet();
                    $wallet->user_id=$getuser->id;
                    $wallet->wallet_amount=$wallet_amt;
                    $wallet->wallet_description="Referral Amount";
                    $wallet->wallet_name="Referral Amount";  
                    $wallet->reward_wallet_id="";
                    $wallet->wallet_expiry_date="";
                    $wallet->wallet_type="Cash Wallet";
                    $wallet->wallet_dis_name="Referral";
                    $wallet->save();
                    
                    //Referral Return Amount
                    // $wallet = new Wallet();
                    // $wallet->user_id=$getReferredUser1->id;
                    // $wallet->wallet_amount=$wallet_amt_referral;
                    // $wallet->wallet_description="Referral Return Amount";
                    // $wallet->wallet_name="Referral Amount";  
                    // $wallet->reward_wallet_id="";
                    // $wallet->wallet_expiry_date="";
                    // $wallet->wallet_type="Cash Wallet";
                    // $wallet->wallet_dis_name="Referral";
                    // $wallet->save();
                    
                    //this will add the wallet amount to the user whose referral id is used
                    // $actual_wallet_amt=$getReferredUser1->wallet;
                    // $actual_wallet_amt=$actual_wallet_amt+$wallet_amt_referral;
                    
                    // $userupdate3 = DB::table('users')
                    // ->where('id', $getReferredUser1->id)
                    // ->update(['wallet'=>$actual_wallet_amt]); 
                    
                    
                    }
                    }
                    else{
                    $message = array('status'=>'0', 'message'=>'wrong referral code');
                    return $message;
                    }
                    }
                    
                    
                    $message = array('status'=>'1', 'message'=>'verify otp', 'data'=>$user);
                    return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'User Not Founds');
            return $message;
        }
        
        }else
        {
        $message = array('status'=>'0', 'message'=>'This email address is already registered');
        return $message;    
        }
    
        
    }
  


  public function myprofile(Request $request)
    {   
        $user_id = $request->user_id;
         $user =  DB::table('users')
               ->leftJoin('city','users.user_city','=','city.city_id')
               ->leftJoin('society','users.user_area','=','society.society_id')
               ->select('users.*','city.city_name','society.society_name')
                ->where('users.id', $user_id )
                ->first();
             $order= DB::table('orders')
            ->join('store','orders.store_id','=','store.id')
            ->join('users','orders.user_id','=','users.id')
             ->join('address','orders.address_id','=','address.address_id')
              ->where('orders.user_id',$user_id)
              ->where('orders.order_status', '!=', 'NULL')
              ->where('orders.payment_method', '!=', NULL)
               ->count();    
   
           $orderspent=DB::table('orders')
              ->where('order_status','!=','Cancelled')
              ->where('order_status','!=',NULL)
              ->where('payment_method','!=',NULL)
              ->where('payment_method','!=','COD')
              ->where('payment_method','!=','cod')
              ->where('user_id', $user_id ) 
              ->sum('total_price');   
              
        $ordersaved=DB::table('orders')
              ->select(DB::raw('SUM(total_products_mrp)- SUM(price_without_delivery)+SUM(coupon_discount) as overalldiscount'))
              ->where('order_status','!=','Cancelled')
              ->where('order_status','!=',NULL)
              ->where('payment_method','!=',NULL)
              ->where('payment_method','!=','COD')
              ->where('payment_method','!=','cod')
              ->where('user_id', $user_id ) 
              ->first();          
                        
    if($user){
        $user = User::where('id', $user_id)
                    ->first();
        $user->total_orders = $order;  
        $user->total_spent = round($orderspent,2); 
        $user->total_save = round($ordersaved->overalldiscount,2);
        $token = $user->createToken('token')->accessToken;
             $sum = DB::table('store_orders')
            ->where('store_approval',$user_id)
            ->where('order_cart_id', "incart")
            ->select(DB::raw('SUM(store_orders.price) as sum'),DB::raw('COUNT(store_orders.store_order_id) as count'))
            ->first();
            
            if($sum && $user_id != NULL){
                $countp = $sum->count;
            }else{
                $countp = 0;
            }
               $user->cart_count=$countp;
               
                $wall = DB::table('users')
                ->select('wallet')
                ->where('id',$user_id)
                ->first();
                
                if($wall){
                $wallet = $wall->wallet;
                }else{
                $wallet = 0;
                }
               
               
                $reserve_amt=DB::select("SELECT subscription_order.cart_id,store_orders.price as prices,subscription_order.store_order_id ,count(subscription_order.store_order_id)as cnt_total
                FROM store_orders join subscription_order on store_orders.store_order_id = subscription_order.store_order_id join orders on orders.cart_id=subscription_order.cart_id  WHERE subscription_order.user_id='$user_id' and (subscription_order.order_status='Pending' OR subscription_order.order_status='Out_For_Delivery' OR subscription_order.order_status='Confirmed') and orders.si_order='no'  GROUP BY store_orders.store_order_id");
                $total_reserve_amt=0;
                foreach($reserve_amt as $totalreserveamt)
                {
                $total_reserve_amt=($total_reserve_amt + ($totalreserveamt->cnt_total * $totalreserveamt->prices));
                }
                
                $total_wallet=round($wallet - $total_reserve_amt,2);
                if($total_wallet > 0)
                {
                 $total_wallet=$total_wallet;    
                }else
                {
                 $total_wallet=0;
                }
                $user->wallet=$total_wallet;
                
                
                $tbl_countryss =  DB::table('users')
               ->leftJoin('tbl_country','tbl_country.phone_code','=','users.country_code')
               ->select('tbl_country.country_code')
                ->where('users.id', $user_id )
                ->first();
                
                
                $user->countrycode=$tbl_countryss->country_code;
               
        	$message = array('status'=>'1', 'message'=>'User Profile', 'data'=>$user, 'token'=>$token);
	        return $message;
              }
    	else{
    		$message = array('status'=>'0', 'message'=>'User not found');
	        return $message;
    	}
        
    }   
    
    public function forgotPassword(Request $request)
    {
        $user_phone = $request->user_phone;
        
        $checkUser = DB::table('users')
                        ->where('user_phone', $user_phone)
                        ->where('is_verified',1)
                        ->first();
                        
        if($checkUser){
                $chars = "0123456789";
                $otpval = "";
                for ($i = 0; $i < 4; $i++){
                    $otpval .= $chars[mt_rand(0, strlen($chars)-1)];
                }
                // $otpval = '123456';
        $firebase_st = DB::table('firebase')
                ->first();        
        if($firebase_st->status == 0){    
             $otpmsg = $this->otpmsg($otpval,$user_phone);
           }
               
    
                $updateOtp = DB::table('users')
                                ->where('user_phone', $user_phone)
                                ->update(['otp_value'=>$otpval]);
                                
            if($updateOtp){
              $checkUser1 = DB::table('users')
            					->where('user_phone', $user_phone)
            					->first();
    		                        
    			$message = array('status'=>'1', 'message'=>'Verify OTP', 'data'=>$checkUser1);
	        	return $message; 
            }
            else{
                $message = array('status'=>'0', 'message'=>'Something wrong');
	        	return $message; 
            }
        }                
        else{
            $message = array('status'=>'0', 'message'=>'User not registered');
	        return $message;
        }
        
    }
    
      public function verifyOtpPass(Request $request)
    {
        $phone = $request->user_phone;
        $otp = $request->otp;
        $checuss = DB::table('users')
                        ->first();
        // check for otp verify
        $getUser = DB::table('users')
                    ->where('user_phone', $phone)
                    ->first();
                    
        if($getUser){
            $getotp = $getUser->otp_value;
            
            if($otp == $getotp){
                $message = array('status'=>'1', 'message'=>"Otp Matched Successfully", 'data'=>$getUser);
                return $message;
            }
            else{
                $message = array('status'=>'0', 'message'=>"Wrong OTP");
                return $message;
            }
        }
        else{
            $message = array('status'=>'0', 'message'=>"User not registered");
            return $message;
        }
    }
    
        public function verifyOtpPassfb(Request $request)
    {
        $phone = $request->user_phone;
        $status = $request->status;
      
        // check for otp verify
        $getUser = DB::table('users')
                    ->where('user_phone', $phone)
                    ->first();
                    
        if($getUser){
            if($status == 'success'){
                $message = array('status'=>'1', 'message'=>"Otp Matched Successfully", 'data'=>$getUser);
                return $message;
            }
            else{
                $message = array('status'=>'0', 'message'=>"Wrong OTP");
                return $message;
            }
        }
        else{
            $message = array('status'=>'0', 'message'=>"User not registered");
            return $message;
        }
    }
    
    public function verifyOtp(Request $request)
    {
        $phone = $request->user_phone;
        $otp = $request->otp;
     
        // check for otp verify
        $getUser = DB::table('users')
                    ->where('user_phone', $phone)
                    ->first();
                        
          $device_id = $request->device_id;
        
        $referral_code = $request->referral_code;
        $smsby = DB::table('smsby') 
              ->first();   
                    
        if($getUser){
              $user_name =  $getUser->name;
        $user_phone = $getUser->user_phone;
        $user_email = $getUser->email;
        $ver = $getUser->is_verified;
          $getotp = $getUser->otp_value;     
            if($otp == $getotp){
                // verify phone
                $getUser2 = User::where('user_phone', $phone)
                            ->update(['is_verified'=>1,
                            ]);

               if($ver==0){
                 if($referral_code != NULL){
                    $getReferredUser1 = DB::table('users')
                                        ->where('referral_code', $referral_code)
                                        ->first();
                     $getuser = DB::table('users')
                            ->where('user_phone', $user_phone)
                            ->first();
                    if($getReferredUser1){
                            $insertReferral = DB::table('tbl_referral')
                            ->insert([
                            'user_id'=>$getuser->id,
                            'referral_by'=>$getReferredUser1->id,
                            'created_at'=>$created_at,
                            ]);
                         $getScratchCard = DB::table('referral_points')
                                ->first();

                   $scratch_card_offers = json_decode($getScratchCard->points);
                   $earning = rand($scratch_card_offers->min, $scratch_card_offers->max);

                   $earn = "You've won ₹ ".$earning;
                  
                  //maruti hide 10-10-2022
                  /*
                   /////referral by user//////
                    $userupdate = DB::table('users')
                                        ->where('referral_code', $referral_code)
                                        ->update(['wallet'=>$getReferredUser1->wallet + $earning]);
                    //////referral to user /////////
                      $userupdate2 = DB::table('users')
                                        ->where('user_phone', $phone)
                                        ->update(['wallet'=>$earning]); 
                    */                    

                    }
                    else{
                        $message = array('status'=>'0', 'message'=>'wrong referral code');
                        return $message;
                    }
                }
               }
                 $updateDeviceId = DB::table('users')
    		                        ->where('user_phone', $phone)
    		                        ->update(['device_id'=>$device_id]);
    		   if($ver==0){    
    		    $user_id=$getUser->id;
                //   $welcomemessage = $this->welmsg($user_name,$user_phone,$user_email); 
                $welcomemail = $this->welmail($user_id);
                
    		   }
                 $user = User::where('user_phone', $phone)
                    ->first();
                 $token = $user->createToken('token')->accessToken;
                $message = array('status'=>'1', 'message'=>"Phone Verified! login successfully", 'data'=> $getUser, 'token'=>$token);
                return $message;
            }
            else{
                $message = array('status'=>'0', 'message'=>"Wrong OTP");
                return $message;
            }
       
        }
        else{
            $message = array('status'=>'0', 'message'=>"User not registered");
            return $message;
        }
        
       
    }
    
    public function changePassword(Request $request)
    {
        $user_phone = $request->user_phone;
        $password = Hash::make($request->user_password);
        
        $getUser = DB::table('users')
                    ->where('user_phone', $user_phone)
                    ->first();
                    
        if($getUser){
            $updateOtp = DB::table('users')
                            ->where('user_phone', $user_phone)
                            ->update(['password'=>$password]);
                                
            if($updateOtp){
              $checkUser1 = DB::table('users')
            					->where('user_phone', $user_phone)
            					->first();
    		                        
    			$message = array('status'=>'1', 'message'=>'Password changed', 'data'=>$checkUser1);
	        	return $message; 
            }
            else{
                $message = array('status'=>'0', 'message'=>'Use Another Password');
	        	return $message; 
            }
        }
        else{
            $message = array('status'=>'0', 'message'=>"User not registered");
            return $message;
        }
    }
    
    
     public function profile_edit(Request $request)
    {
        $user_id = $request->user_id;
        $checuss = DB::table('users')
                        ->first();
    	$user_name = $request->user_name;
    	$user_city = $request->user_city;
    	$user_area = $request->user_area;
    	$user_email = $request->user_email;
    	$user_phone = $request->user_phone;
    	$user_image = $request->user_image;
    	$flag_code = $request->flag_code;
    	
    		$uu = DB::table('users')
    	    ->where('id', $user_id)
    	    ->first();
		 if($uu->user_phone == "9999999999"){
				  $user = User::where('id', $user_id)
                    ->first();
               $token = $user->createToken('token')->accessToken;		
	    		$message = array('status'=>'0', 'message'=>'You can not change the details for demo account');
	        	return $message;
		 }else{
    	$user_password = $uu->password;
           $date=date('d-m-Y');
    	    
    	  if($request->user_image){
    	     $image = $request->user_image;
            $fileName = $image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);
           

           if($this->storage_space != "same_server"){
                $image_name = $image->getClientOriginalName();
                $image = $request->file('user_image');
                $filePath = '/user/'.$image_name;
                Storage::disk($this->storage_space)->put($filePath, fopen($request->file('user_image'), 'r+'), 'public');
            }
            else{
           
           $image->move('images/user/'.$date.'/', $fileName);
            $filePath = '/images/user/'.$date.'/'.$fileName;
        
            }
        }
            else{
                $filePath = $uu->user_image;
            }
        
        
        
    		$insertUser = DB::table('users')
    		            ->where('id', $user_id)
    						->update([
    							'name'=>$user_name,
    				// 			'email'=>$user_email,
    				// 			'user_city'=>$user_city,
    				// 			'user_area'=>$user_area,
    				// 			'user_phone'=>$user_phone,
    				// 			'user_image'=>$filePath,
    				// 			'password'=>$user_password,
    				// 			'flag_code'=>$flag_code
    						]);
    						
            	$Userdetails = DB::table('users')
    					->where('id', $user_id)
    					->first();
    					
    					
    // 		if($insertUser){
    				 $user = User::where('id', $user_id)
                    ->first();
        $token = $user->createToken('token')->accessToken;		
	    		$message = array('status'=>'1', 'message'=>'Profile Updated', 'data'=>$Userdetails,'token'=>$token);
	        	return $message;
	   // 	}
	   // 	else{
	   // 		$message = array('status'=>'0', 'message'=>'Nothing To Update');
	   //     return $message;
	   // 	}  
    	//}
    }
	 }
      public function user_block_check(Request $request)
    {   
        $user_id = $request->user_id;
         $user =  DB::table('users')
                ->select('block')
                ->where('id', $user_id )
                ->first();
                        
    if($user){
        if($user->block==1){
        	$message = array('status'=>'1', 'message'=>'User is Blocked');
	        return $message;
        }else{
            	$message = array('status'=>'2', 'message'=>'User is Active');
	        return $message;
            }
         }
    	else{
    		$message = array('status'=>'0', 'message'=>'User not found');
	        return $message;
    	}
        
    }   
    
    
    public function resendotp(Request $request)
    {
        $user_phone = $request->user_phone;
        $country_code = $request->country_code;
       $chars ="0123456789";
                    $otpval = "";
                    for ($i = 0; $i < 6; $i++){
                       $otpval .= $chars[mt_rand(0, strlen($chars)-1)];
                    }
                    

              if($user_phone == 898989898)
                {
                $otpval='123456';
                }
                else
                {
                $otpval=$otpval;
                }
                
                //  $otpval='123456';
        
        	$checuss = DB::table('users')
                        ->first();
        $smsby = DB::table('smsby')
              ->first();
              
         $firebase = DB::table('firebase')
              ->first();      
    
        // check for otp verify
        $getUser = DB::table('users')
                    ->where('user_phone', $user_phone)
                    ->first();
  
        if($getUser){
            if($firebase->status==1){
              $getUserup = DB::table('users')
                            ->where('user_phone', $user_phone)
                            ->update(['otp_value'=>NULL]);
                            
                $message = array('status'=>'2', 'message'=>'Otp sent via firebase', 'data'=>$getUser);
                return $message;	            
            }
            elseif($smsby->smartvision == 1){
                $getUserup = DB::table('users')
                            ->where('user_phone', $user_phone)
                            ->update(['otp_value'=>$otpval]);
                            
                $otpmsg = $this->otpmsg($otpval,$user_phone);            
                $message = array('status'=>'1', 'message'=>'Otp sent', 'data'=>$getUser);
                return $message;	 
            }else{
                 $message = array('status'=>'0', 'message'=>'Otp Off', 'data'=>$getUser);
                return $message;
            }
         
       
        }
        else{
            $message = array('status'=>'0', 'message'=>"User not found", 'data'=>	$checuss);
            return $message;
        }
        
    }

    
      public function login_with_email(Request $request)
    
     {
    	$user_email = $request->email;
    	$user_password = $request->password;
    	$device_id = $request->device_id;
    	$checkUser = DB::table('users')
    					->where('email', $user_email)
    					->first();
                         
    	if($checkUser){
    	 
    		   $checkUserreg = DB::table('users')
            					->where('email', $user_email)
            					->first();
    
            if(Hash::check($user_password, $checkUserreg->password)){
    		   $updateDeviceId = DB::table('users')
    		                       ->where('email', $user_email)
    		                       ->update(['device_id'=>$device_id]);
    		                       
    		         $user = User::where('email', $user_email)
                    ->first();
                    
                 $user_id= $user->id;           
             $sum = DB::table('store_orders')
            ->where('store_approval',$user_id)
            ->where('order_cart_id', "incart")
            ->select(DB::raw('SUM(store_orders.price) as sum'),DB::raw('COUNT(store_orders.store_order_id) as count'))
            ->first();
            
            if($sum && $user_id != NULL){
                $countp = $sum->count;
            }else{
                $countp = 0;
            }    
                 $user->cart_count=$countp;
                  $token = $user->createToken('token')->accessToken;          
    			$message = array('status'=>'1', 'message'=>'login successfully', 'data'=>$user, 'token'=>$token);
	        	return $message;
                 
    	   }
    	   else{
    		$message = array('status'=>'0', 'message'=>'Wrong Password');
	        return $message;
    	}
    
	}	else{
    		$message = array('status'=>'2', 'message'=>'User not Registered');
	        return $message;
    	}
     }
    
    
    public function verifyPhone(Request $request)
    {
        $phone = $request->user_phone;
        $otp = $request->otp;
        $device_id = $request->device_id;
        $fcm_token = $request->fcm_token;
        
        	$checuss = User::first();
        $referral_code = $request->referral_code;
        $smsby = DB::table('smsby') 
              ->first();
         $created_at = Carbon::now();       
        // check for otp verify
        $getUser = DB::table('users')
                  ->where('user_phone', $phone)
                    ->first();
               
        $user_name =  $getUser->name;
        $user_phone = $getUser->user_phone;
        $user_email = $getUser->email;
        $ver = $getUser->is_verified;
                    
                    
        if($getUser){
            
            $getotp = $getUser->otp_value;
            
            if($otp == $getotp){
               

               if($ver==0){
                 if($referral_code != NULL){
                    $getReferredUser1 = DB::table('users')
                                        ->where('referral_code', $referral_code)
                                        ->first();
                     $getuser = DB::table('users')
                            ->where('user_phone', $user_phone)
                            ->first();
                    if($getReferredUser1){
                        
                        $duplicate_check = DB::table('tbl_referral')
                        ->where('user_id', $getuser->id)
                        ->where('referral_code',$referral_code)
                        ->get();
                        
                        $todaysss=date('Ymd');
                        
                        if(count($duplicate_check) == 0) {
                        
                        $insertReferral = DB::table('tbl_referral')
                        ->insert([
                        'user_id'=>$getuser->id,
                        'referral_by'=>$getReferredUser1->id,
                        'referral_code'=>$referral_code,
                        'created_at'=>$created_at,
                        ]);
                        $getScratchCard = DB::table('referral_points')
                        ->first();
                        }
                        


                   @$scratch_card_offers = json_decode(@$getScratchCard->points);
                   @$earning = rand(@$scratch_card_offers->min, @$scratch_card_offers->max);

                   $earn = "You've won ₹ ".@$earning;
                   
                   //maruti hide 10-10-2022
                   /*
                   /////referral by user//////
                    $userupdate = DB::table('users')
                                        ->where('referral_code', $referral_code)
                                        ->update(['wallet'=>$getReferredUser1->wallet + $earning]);
                    //////referral to user /////////
                      $userupdate2 = DB::table('users')
                                        ->where('user_phone', $phone)
                                        ->update(['wallet'=>$earning]);                   
                    */
                    }
                    else{
                        $message = array('status'=>'0', 'message'=>'wrong referral code');
                        return $message;
                    }
                }else{
                     $getReferral = DB::table('tbl_referral')
                                       ->where('user_id',$getUser->id)
                                       ->first();
                 if($getReferral){                  
                     $getScratchCard = DB::table('referral_points')
                                ->first();
           
                   $scratch_card_offers = json_decode($getScratchCard->points);
                   $earning = rand($scratch_card_offers->min, $scratch_card_offers->max);

                   $earn = "You've won ₹ ".$earning;                  
                       
                       //maruti 10-10-2022
                        /* $userupdate = DB::table('users')
                                        ->where('id', $getReferral->referral_by)
                                        ->update(['wallet'=>$getReferredUser1->wallet + $earning]);*/
                    }                   
                }
               }
              if($getUser->activate_deactivate_status == 'deactivate'){
                  $user_id =  $getUser->id;     
                  $this->accountReactivationMail($user_id);
              }
                //verify phone
                $getUser2 = User::where('user_phone', $phone)
                            ->update(['is_verified'=>1]);
                if($getUser->activate_deactivate_status == 'deactivate'){
                    $updateDeviceId = DB::table('users')
    		                        ->where('user_phone', $phone)
    		                        ->update(['device_id'=>$device_id,'fcm_token'=>$fcm_token,'activate_deactivate_status'=>'activate','deactivate_datetime'=>'','deactivate_by'=>'']);
                }else{
                    $updateDeviceId = DB::table('users')
    		                        ->where('user_phone', $phone)
    		                        ->update(['device_id'=>$device_id,'fcm_token'=>$fcm_token]);
                }            
                 
    		   if($ver==0){                      
                //  $welcomemessage = $this->welmsg($user_name,$user_phone,$user_email); 
               //commented by kaushal
                  $user_id=$getUser->id;
                 $welcomemail = $this->welmail($user_id);  
                 try {
                     $this->sendWelcomeMessage($user_phone, $user_name);
                 } catch (\Exception $e) {
                     \Log::error('Welcome message error: ' . $e->getMessage());
                 }
   		   }
    		   
                 $user = User::where('user_phone', $phone)
                    ->first();
                 $token = $user->createToken('token')->accessToken;
                  $user_id= $user->id;           
             $sum = DB::table('store_orders')
            ->where('store_approval',$user_id)
            ->where('order_cart_id', "incart")
            ->select(DB::raw('SUM(store_orders.price) as sum'),DB::raw('COUNT(store_orders.store_order_id) as count'))
            ->first();
            
            if($sum && $user_id != NULL){
                $countp = $sum->count;
            }else{
                $countp = 0;
            }
            
            $getUser->cart_count=$countp;
               
               
            // $update=DB::table('store_orders')
            // ->where('device_id',$request->device_id)
            // ->where('store_approval',NULL)
            // ->where('order_cart_id',"incart")
            // ->update(['store_approval'=>$user_id,'device_id'=>'']);
            
            $getCartCount = DB::table('store_orders')
            ->where('store_approval',$user_id)
            ->get();
            $totalCartCount=count($getCartCount);
               
               
                $message = array('status'=>'1', 'message'=>"Logged in successfully", 'data'=> $getUser, 'token'=>$token,'cartCount'=>$totalCartCount);
                return $message;
            }
            else{
                $message = array('status'=>'0', 'message'=>"Wrong OTP");
                return $message;
            }
       
        }
        else{
            $message = array('status'=>'0', 'message'=>"User not registered");
            return $message;
        }
        
    }
    
    
    public function profile_image_remove(Request $request)
    {
     $user_id = $request->user_id;
    $insertUser = DB::table('users')
    ->where('id', $user_id)
    ->update([
    'user_image'=>'',
    ]);
    
    $Userdetails = DB::table('users')
    ->where('id', $user_id)
    ->first();
    
    $user = User::where('id', $user_id)
    ->first();
    $token = $user->createToken('token')->accessToken;		
    $message = array('status'=>'1', 'message'=>'Profile image remove successfully', 'data'=>$Userdetails,'token'=>$token);
    return $message;
    }
    
    
    public function user_deactivate(Request $request)
    {
        $activate_deactivate_status = $request->activate_deactivate_status;
        $deactivate_by = $request->deactivate_by;
        $user_id = $request->user_id;
        $deactivate_datetime=date('Y-m-d H:i:s');
        
        $account_deactivate = DB::table('users')
        ->where('id', $user_id)
        ->update([
        'activate_deactivate_status'=>$activate_deactivate_status,   
        'deactivate_datetime'=>$deactivate_datetime,
        'deactivate_by'=>$deactivate_by
        ]);
        
        $this->deleteAccountmail($user_id);
        
        $message = array('status'=>'1', 'message'=>'Account deleted successfully.');
        return $message;
    }
    
    
    //======================================= New SI Code ====================================== 
    //SI Payment Code By MK  
    
    
    public function user_bank_details(Request $request)
    {   
        $user_id = $request->user_id;
        $users_acc_details =  DB::table('tbl_user_bank_details')
        ->select('*')
        ->where('user_id', $user_id)
        ->where('is_delete','!=','1')
        ->get();
        $userscarddetails=array();
        foreach($users_acc_details as $usersaccdetails)
        {
            
            $account_no =$usersaccdetails->card_no;
            $first = substr($account_no, 0, 2);
            $end = substr($account_no, -4);
            $card_no=$first."**********".$end;
            $userscarddetails[]=array(
            'id'=>$usersaccdetails->id,
            'user_id'=>$usersaccdetails->user_id,
            'card_no'=>$card_no,
            'card_name'=>$usersaccdetails->card_name,
            'si_sub_ref_no'=>$usersaccdetails->si_sub_ref_no,
            );  
        }
        
        

        if(count($users_acc_details) == 0)
        {
         $message = array('status'=>'0', 'message'=>'Please add your card detail.');
         return $message;    
        }else
        {
            $message = array('status'=>'1', 'message'=>'Account details fatch successfully.','card_details'=>$userscarddetails);
            return $message;  
        }
    }
    
 //card info send
    
    
  public function card_info(Request $request)
    {   
        
        $years=DB::table('tbl_year')
        ->select('year')
        ->get();   
        
        $months=DB::table('tbl_months')
        ->select('month_code','month_name')
        ->get();
        
        $countrys=DB::table('tbl_country')
        ->select('country_name')
        ->get();
        
        $card_types=DB::table('tbl_card_type')
        ->select('card_type')
        ->get();
        
        
        $message = array('status'=>'1', 'message'=>'Card info','year_list'=>$years,'month_list'=>$months,'country_list'=>$countrys,'card_types'=>$card_types);
        return $message; 
    }
    
    
    public function add_bank_details(Request $request)
    {
        
      $user_id = $request->user_id;    
      $b_address = $request->b_address;
      $b_city = $request->b_city;
      $b_country = $request->b_country;
      
      $s_address = $request->s_address;
      $s_city = $request->s_city;
      $s_country = $request->s_country;
      
      $card_type=$request->card_type;
      $bank_name=$request->bank_name;
      $card_holder_name=$request->holder_name;
      $card_number=$request->card_number;
      $card_expired_date=$request->card_expired_date;
     
      
      
      $card_number_encrypted = Crypt::encrypt($card_number);
      $card_expired_date_encrypted = Crypt::encrypt($card_expired_date);
      
      $today_date=date('d/m/Y');
      
     $bank_details=DB::table('tbl_user_bank_details')
     ->select('*')
     ->where('user_id',$user_id)
     ->get();
     
     foreach($bank_details as $bank_detail)
     {
      $card_no=Crypt::decrypt($bank_detail->card_no);
      if($card_no == $card_number){
        $message = array('status'=>'0', 'message'=>'This card is already linked to your account. Please add another card.');
        return $message;
        break;
      }
     }
     
     $users_details=DB::table('users')
     ->select('email','user_phone')
     ->where('id', $user_id)
     ->first();

        $post = [
        "si_type"=>"ONDEMAND",
        "si_amount"=>1,
        "si_currency"=>"AED",
        "si_start_date"=>$today_date,
        "si_frequency"=> 10,
        "si_frequency_type"=>"month",
        "si_billing_cycle"=>10,
        "si_customer_email"=>$users_details->email,
        "si_customer_mobile_number"=>"0".$users_details->user_phone,
        "si_customer_name" =>$card_holder_name,
        "si_billing_address" =>$b_address,
        "si_billing_city" =>$b_city,
        "si_billing_country" =>$b_country,
        "si_is_card_included" =>"yes",
        "si_card_name"=>"MASTERCARD",
        "si_card_number"=>$card_number,
        "si_card_expired_date"=>$card_expired_date,
        "si_is_setup_amt"=>"N"
        ];

        //Data to encrypt 
        $workingKey="104713A04223AD41706E9F702C695A47";
        $datass=json_encode($post);
        $encrypted_data = $this->encrypt($datass,$workingKey);
        
        
        $ch = curl_init('https://login.ccavenue.ae/apis/servlet/DoWebTrans');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS,"enc_request=$encrypted_data&access_code=AVUA04JE31CA43AUAC&command=createSI&request_type=JSON&response_type=JSON&version=1.1");
        
        // execute!
        $response = curl_exec($ch);
        // close the connection, release resources used
        curl_close($ch);
        // do anything you want with your response
        $datas=explode('&',$response);
        $enc_responses=$datas[1];
        $datas2=explode('=',$enc_responses);
        $encResponses=trim($datas2[1]);
        $rcvdString = $this->decrypt($encResponses,$workingKey);
        
        $si_create_data=json_decode($rcvdString);
        
        //SI save logs
        
        $json_details=DB::table('tbl_si_bank_verfiy_log')->insertGetId([
        'user_id'=>$user_id,
        'si_sub_ref_no'=>$si_create_data->si_sub_ref_no,
        'json_data'=>$rcvdString,
        'created_date'=>date('Y-m-d H:i:s')
        ]);
        
        
        
        if($si_create_data->si_creation_status == 1)
        {
            
            $message = array('status'=>'0', 'message'=>'Your card verification is failed, kindly add different card and try again.');
            return $message;    
        } else
        {
            
            $bank_details_id=DB::table('tbl_user_bank_details')->insertGetId([
            'user_id'=>$user_id,
            'holder_name'=>$card_holder_name,
            'billing_address'=>$b_address,
            'billing_city'=>$b_city,
            'billing_country'=>$b_country,
            'shiping_address'=>$s_address,
            'shiping_city'=>$s_city,
            'shiping_country'=>$s_country,
            'mobile_no'=>$users_details->user_phone,
            'email_id'=>$users_details->email,
            'card_no'=>$card_number_encrypted,
            'card_expired_date'=>$card_expired_date_encrypted,
            'card_name'=>$card_type,
            'bank_name'=>$bank_name,
            'payment_status'=>'verify',
            'added_on'=>date('Y-m-d H:i:s'),
            'updated_date'=>date('Y-m-d H:i:s'),
            ]);
            
            
            $message = array('status'=>'1', 'message'=>'Your card verification is successful.');
            return $message;

        }
    }
    
    
    
    
    function encrypt($plainText,$key)
    {
    $secretKey = $this->hextobin(md5($key));
    $initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
    $encryptedText = openssl_encrypt($plainText, "AES-128-CBC", $secretKey, OPENSSL_RAW_DATA, $initVector);
    $encryptedText = bin2hex($encryptedText);
    return $encryptedText;
    }

    function decrypt($encryptedText,$key)
    {
    $secretKey = $this->hextobin(md5($key));
    $initVector  =  pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
    $encryptedText = $this->hextobin($encryptedText);
    $decryptedText =  openssl_decrypt($encryptedText,"AES-128-CBC", $secretKey, OPENSSL_RAW_DATA, $initVector);
    return $decryptedText;
    }

    protected function hextobin($hexString)
    {
    $length = strlen($hexString);
    $binString="";
    $count=0;
    while($count<$length)
    {
    $subString =substr($hexString,$count,2);
    $packedString = pack("H*",$subString);
    if ($count==0)
    {
    $binString=$packedString;
    }
    
    else
    {
    $binString.=$packedString;
    }
    
    $count+=2;
    }
    return $binString;
    }
    

    
    
  function order_bank_si_creation(Request $request)
  {
    $user_id=$request->user_id;
    $bank_id=$request->bank_id;
    
    if(!empty($user_id) && !empty($bank_id)){
    $users_acc_details =  DB::table('tbl_user_bank_details')
    ->select('*')
    ->where('user_id', $user_id)
    ->where('id',$bank_id)
    ->get();
    if(count($users_acc_details) == 0)
    {
      $message = array('status'=>'0', 'message'=>'Please send correct User Id & Bank Id.');
       return $message;   
    }else
    {
    
    $today_date=date('d/m/Y');
    $users_acc_detail =  DB::table('tbl_user_bank_details')
    ->select('email_id','mobile_no','holder_name','billing_address','billing_city','billing_country','card_no','card_expired_date','card_name','bank_name')
    ->where('user_id', $user_id)
    ->where('id',$bank_id)
    ->first();
    
      $card_number=Crypt::decrypt($users_acc_detail->card_no);
      $card_expired_date=Crypt::decrypt($users_acc_detail->card_expired_date);
      $post = [
        "si_type"=>"ONDEMAND",
        "si_amount"=>1,
        "si_currency"=>"AED",
        "si_start_date"=>$today_date,
        "si_frequency"=> 10,
        "si_frequency_type"=>"month",
        "si_billing_cycle"=>10,
        "si_customer_email"=>$users_acc_detail->email_id,
        "si_customer_mobile_number"=>"0".$users_acc_detail->mobile_no,
        "si_customer_name" =>$users_acc_detail->holder_name,
        "si_billing_address" =>$users_acc_detail->billing_address,
        "si_billing_city" =>$users_acc_detail->billing_city,
        "si_billing_country" =>$users_acc_detail->billing_country,
        "si_is_card_included" =>"yes",
        "si_card_name"=>"MASTERCARD",
        "si_card_number"=>$card_number,
        "si_card_expired_date"=>$card_expired_date,
        "si_is_setup_amt"=>"N"
        ];

        //Data to encrypt 
        $workingKey="104713A04223AD41706E9F702C695A47";
        $datass=json_encode($post);
        $encrypted_data = $this->encrypt($datass,$workingKey);
        
        
        $ch = curl_init('https://login.ccavenue.ae/apis/servlet/DoWebTrans');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS,"enc_request=$encrypted_data&access_code=AVUA04JE31CA43AUAC&command=createSI&request_type=JSON&response_type=JSON&version=1.1");
        
        // execute!
        $response = curl_exec($ch);
        // close the connection, release resources used
        curl_close($ch);
        // do anything you want with your response
        $datas=explode('&',$response);
        $enc_responses=$datas[1];
        $datas2=explode('=',$enc_responses);
        $encResponses=trim($datas2[1]);
        $rcvdString = $this->decrypt($encResponses,$workingKey);
        
        $si_create_data=json_decode($rcvdString);
        
        //SI save logs
        
        $json_details=DB::table('tbl_si_creation_log')->insertGetId([
        'user_id'=>$user_id,
        'bank_id'=>$bank_id,
        'si_sub_ref_no'=>$si_create_data->si_sub_ref_no,
        'json_data'=>$rcvdString,
        'created_date'=>date('Y-m-d H:i:s')
        ]);
    
        if($si_create_data->si_creation_status == 1)
        {
            $message = array('status'=>'0', 'message'=>'Your card verification is failed, Please try again.');
            return $message;    
        } else
        {
            $account_no=$card_number;
            $first = substr($account_no, 0, 2);
            $end = substr($account_no, -2);
            $card_no=$first."************".$end;
            
            $bank_name=$users_acc_detail->bank_name;
            
            $si_sub_ref_no=$si_create_data->si_sub_ref_no; 
            $message = array('status'=>'1', 'message'=>'Your card verification is successful.','si_sub_ref_no'=>$si_sub_ref_no,'bank_id'=>$bank_id,'card_no'=>$card_no,'bank_name'=>$bank_name);
            return $message; 
        }
         
        
    }
    
    }else
    {
     $message = array('status'=>'0', 'message'=>'Please send User Id & Bank Id.');
     return $message; 
    }
      
  }
  
  
  function si_status(Request $request)
  {
        
        $si_sub_ref_no=$request->si_sub_ref_no;
        $user_id=$request->user_id;
        
        $post = [
        'si_sub_ref_no'=>$si_sub_ref_no,
        ];

        //Data to encrypt 
        $workingKey="104713A04223AD41706E9F702C695A47";
        $datass=json_encode($post);
        $encrypted_data = $this->encrypt($datass,$workingKey);
        
        
        $ch = curl_init('https://login.ccavenue.ae/apis/servlet/DoWebTrans');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS,"enc_request=$encrypted_data&access_code=AVUA04JE31CA43AUAC&command=getSIStatus&request_type=JSON&response_type=JSON&version=1.1");
        
        // execute!
        $response = curl_exec($ch);
        // close the connection, release resources used
        curl_close($ch);
       
        // do anything you want with your response
        $datas=explode('&',$response);
        $status=$datas[0];
        $status1=explode('=',$status);
        $status_check=trim($status1[1]);
        
        $enc_responses=$datas[1];
        $datas2=explode('=',$enc_responses);
        $encResponses=trim($datas2[1]);
        
        
        $rcvdString = $this->decrypt($encResponses,$workingKey);
        
        $si_charge_data=json_decode($rcvdString);
        if( !empty($si_charge_data->si_sub_ref_no) && !empty($si_charge_data->si_type) && !empty($si_charge_data->si_card_prefix) && !empty($si_charge_data->si_card_suffix) ){
        $bank_details = DB::table('tbl_user_bank_details')
        ->where('si_sub_ref_no', $si_charge_data->si_sub_ref_no)
        ->get();
        if(count($bank_details) == '0'){
            
        $si_details = DB::table('tbl_si_creation_log')
        ->where('si_sub_ref_no', $si_charge_data->si_sub_ref_no)
        ->first();
        
        $json_details=DB::table('tbl_user_bank_details')->insertGetId([
        'user_id'=>$user_id,
        'si_sub_ref_no'=>$si_charge_data->si_sub_ref_no,
        // 'card_name'=>$si_details->card_name,
        'card_no'=>$si_charge_data->si_card_prefix."******".$si_charge_data->si_card_suffix,
        'added_on'=>date('Y-m-d H:i:s')
        ]);
        
        
        
        $message = array('status'=>'1', 'message'=>'Your card verification is successful.');
        return $message; 
        }else
        {
            
        $si_details = DB::table('tbl_si_creation_log')
        ->where('si_sub_ref_no', $si_charge_data->si_sub_ref_no)
        ->first();    
            
        $userupdate2 = DB::table('tbl_user_bank_details')
        ->where('si_sub_ref_no', $si_charge_data->si_sub_ref_no)
        ->update(['card_no'=>$si_charge_data->si_card_prefix."******".$si_charge_data->si_card_suffix]);  
        $message = array('status'=>'1', 'message'=>'Your card updated is successful.');
        return $message;
        }
    
        }else
        {
        $message = array('status'=>'0', 'message'=>'Your card verification is failed.');
        return $message;  
        }
        

      
  }
    
    
    function order_card_changes(Request $request)
    {
        $si_sub_ref_no=$request->si_sub_ref_no;
        $user_id=$request->user_id;
        $cart_id=$request->cart_id;
        
        if(!empty($si_sub_ref_no) && !empty($user_id) && !empty($cart_id) ){
        
        $si_check = DB::table('tbl_user_bank_details')
        ->where('si_sub_ref_no', $si_sub_ref_no)
        ->where('user_id', $user_id)
        ->get(); 
        if(count($si_check) == 0 ){
            
            $message = array('status'=>'0', 'message'=>'You are wrong card details send.');
            return $message; 
        }
        else
        {
        $userupdate2 = DB::table('orders')
        ->where('cart_id', $cart_id)
        ->update([
            'si_sub_ref_no'=>$si_sub_ref_no
            ]);  
            
        if($userupdate2) {    
        $message = array('status'=>'1', 'message'=>'Your card has been successfully updated for this subscription. Your pending delivery amount will be deducted from updated card.');
        return $message;
        }else
        {
         $message = array('status'=>'1', 'message'=>'Your card has been already updated.');
        return $message;   
        }
        
        }
          
            
        }else
        {
            $message = array('status'=>'0', 'message'=>'Do not send empty values.');
            return $message;  
        }
        
    }
    
    public function whatsupEnquiryDetails(Request $request)
    {
        $mobileNumber = $request->user_phone;
        
        $getDetails = DB::table('users')
                        ->where('user_phone', $mobileNumber)
                        ->select('name','email','user_phone')
                        ->first();
        
        $getDeviceLink = DB::table('app_versioning')
                            ->where('app_name', '=', 'customer')
                            ->select('app_link', 'platform')
                            ->get();
        
        $androidAppLink = $getDeviceLink[0]->app_link;   
        $iosAppLink = $getDeviceLink[1]->app_link;
        
        
        if($getDetails){
            $data = array(
                'name' => $getDetails->name,
                'email' => $getDetails->email,
                'user_phone' => $getDetails->user_phone,
                'androidapplink' => $androidAppLink,
                'iosapplink' => $iosAppLink
            );
            
            $message = array('status'=>'200','found_status'=>'1', 'message'=>'Your mobile number registered', 'data'=>$data);
                        return $message;
        }else{
            $message = array('status'=>'200','found_status'=>'0', 'message'=>'Your mobile number not registered');
                        return $message;
        }
    }
    
    
    
    public function getotp(Request $request)
    {
    
    $mobileNumber = $request->user_phone;
    
    $getDetails = DB::table('users')
    ->where('user_phone', $mobileNumber)
    ->select('name','email','user_phone','otp_value')
    ->first();  
    $datas=array('name'=>$getDetails->name,
    'email'=>$getDetails->email,
    'user_phone'=>$getDetails->user_phone,
    'otp_value'=>$getDetails->otp_value);
    $message =$datas;
    return $message;                
    
    }
    
    
    public function socialmedialogin(Request $request)
    {   
        
		$email = $request->email;
		$fcm_token=$request->fcm_token;
		$device_id=$request->device_id;
		$role=$request->role;
		$name=$request->name;
        
        $checkemail = DB::table('users')
        ->where('email', $email)
        // ->where('role','socialMedia')
        ->get();
        
        if(count($checkemail) == 0){
            
        // $chars="0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        // $referral_code = "";
        // for ($i = 0; $i < 8; $i++){
        // $referral_code .= $chars[mt_rand(0, strlen($chars)-1)];
        // }
        
        $startingg1 = strtoupper(substr($name , 0, 4));
        $charcount=strlen($startingg1);
        $count=((4-$charcount)+2);
        $chars="0123456789";
        $referral_code = "";
        for ($i = 0; $i < $count; $i++){
        $referral_code .= $chars[mt_rand(0, strlen($chars)-1)];
        }
        
        $referral_c=$startingg1."".$referral_code;
            
            $insertid = DB::table('users')
            ->insertGetId([
            'email'=>$email,
            'device_id'=>$device_id,
            'role'=>$role,
            'name'=>$name,
            'fcm_token'=>$fcm_token,
            'status'=>1,
            'wallet'=>0,
            'is_verified'=>1,
            'block'=>2,
            'reg_date'=>date('Y-m-d'),
            'app_update'=>1,
            'referral_code'=>$referral_c,
            'membership'=>0,
            'activate_deactivate_status'=>'activate',
            'whatsapp_flag'=>0,
            'privacy_policy_flag'=>0,
            'role'=>'socialMedia'
            ]);
            
            $appsetting=DB::table('notificationby')
            ->insert(['user_id'=> $insertid,
            'sms'=> '1',
            'app'=> '1',
            'email'=> '1']);
            
            $get_details = DB::table('users')
            ->where('id', '=',$insertid)
            ->get();  
        
        
        $update=DB::table('store_orders')
        ->where('device_id',$request->device_id)
        ->where('order_cart_id',"incart")
        ->update(['store_approval'=>$insertid,'device_id'=>'']);
        $user_id=$insertid;
        $welcomemail = $this->welmail($user_id);
        
        $message = array('status'=>'1', 'message'=>'Logged in successfully','data'=>$get_details);
        return $message;    
        
    }else
    {
    
    $updateUser = DB::table('users')
                    ->where('email', $email)
                    ->update(['role'=>'socialMedia']);
    
     $get_details = DB::table('users')
            ->where('email', $email)
            ->get(); 
            
     $get_detailss = DB::table('users')
            ->where('email', $email)
            ->first();        
            
    
    $update=DB::table('store_orders')
        ->where('device_id',$request->device_id)
        ->where('store_approval',NULL)
        ->where('order_cart_id',"incart")
        ->update(['store_approval'=>$get_detailss->id,'device_id'=>'']);
        
    $message = array('status'=>'1', 'message'=>'Logged in successfully','data'=>$get_details);
    return $message;     
    }
}



  public function emailmobileresendotp(Request $request)
    {
        
        $user_id=$request->user_id; 
        $change_type=$request->change_type;
        $new_info=$request->new_info;
        $country_code=$request->country_code;
        $flag_code=$request->flag_code;
        $lastid=$request->lastid;
        $otpval=rand(111111,999999); 
        // $otpval = '123456';
            
            $update_status = DB::table('tbl_mobile_email_update_info')
            ->where('id',$lastid)
            ->update(['otp'=>$otpval]);     
            if($change_type == 'email'){
             $otpmsg = $this->otpmail($user_id,$otpval,$new_info);   
            $message = array("status"=>"1", "message"=>"OTP send successfully","lastid"=>$lastid,"otp"=>$otpval);   
            }else
            {
            $otpmsg = $this->otpmsg($otpval,$new_info);    
            $message = array("status"=>"1", "message"=>"OTP send successfully","lastid"=>$lastid,"otp"=>$otpval);
            }
            return $message;
        
    }




  public function socialmediaaddmobileno(Request $request)
    {
        $user_id=$request->user_id; 
        $phoneno=$request->phoneno;
        $flag_code = $request->flag_code;
		$country_code=$request->country_code;
	    $otpval=rand(111111,999999); 
        // $otpval = '123456';
        
        $delete = DB::table('users')
        ->where('user_phone', $phoneno)
        ->where('is_verified', 0)
        ->delete();
        
        $checkUserPhone = DB::table('users')
        ->where('user_phone', $phoneno)
        ->where('id','!=',$user_id)
        ->get();
        
        if(count($checkUserPhone) == 0){
        $update_status = DB::table('users')
        ->where('id',$user_id)
        ->update(['flag_code'=>$flag_code,'country_code'=>$country_code,"otp_value"=>$otpval]); 
        $otpmsg = $this->otpmsg_social($otpval,$phoneno,$user_id);
        $message = array("status"=>"1", "message"=>"Mobile no added successfully");   
        }else
        {
        $message = array("status"=>"0", "message"=>"This mobile no is already registered.");
        }
        return $message;
        
    }
    
    
        
    public function verifyOtpphone(Request $request)
    {
        $phoneno = $request->phoneno;
        $otp = $request->otp;
        //$otp = '123456';
        $user_id = $request->user_id;
     
       $checkUserPhone = DB::table('users')
        ->where('user_phone', $phoneno)
        ->where('id','!=',$user_id)
        ->get();
  
        if(count($checkUserPhone) == 0){
            
            $checkUserPhoneOtp = DB::table('users')
            ->where('otp_value', $otp)
            ->where('id','=',$user_id)
            ->get();
          if(count($checkUserPhoneOtp) == 1)
           {
            
            $update_status = DB::table('users')
            ->where('id',$user_id)
            ->update(['user_phone'=>$phoneno]); 
            return $message = array('status'=>'1', 'message'=>"Phone verified successfully");
            
           }
            else{
                $message = array('status'=>'0', 'message'=>"Wrong OTP");
                return $message;
            }
            
            }
            else{
                $message = array('status'=>'0', 'message'=>"This mobile no is already registered.");
                return $message;
            }
       
       
    }
    
    
    
    public function profile_update(Request $request)
    {
        $user_id = $request->user_id;
    	$user_name = $request->name;
    	$user_email = $request->email;
    	$user_phone = $request->user_phone;
    	$referral_code = $request->referral_code;
    	$user_gender = $request->user_gender;
    	$privacy_policy_flag = $request->privacy_policy_flag;
    	$whatsapp_flag = $request->whatsapp_flag;
    	$country_code = $request->country_code;
    	$dob = $request->dob;
    
        $date=date('d-m-Y');

            $insertUser = DB::table('users')
            ->where('id', $user_id)
            ->update([
            'dob'=>$dob,    
            'name'=>$user_name,
            'email'=>$user_email,
            'user_phone'=>$user_phone,
            'user_gender'=>$user_gender,
            'privacy_policy_flag'=>$privacy_policy_flag,
            'whatsapp_flag'=>$whatsapp_flag,
            'country_code'=>$country_code
            ]);
            
            $Userdetails = DB::table('users')
            ->where('id', $user_id)
            ->first();
            
            $message = array('status'=>'1', 'message'=>'Profile Updated', 'data'=>$Userdetails);
            return $message;

	 }
    
    
     public function userrelation(Request $request)
     {   
        $search_relationship=DB::table('tbl_search_relationship')
        ->select('*')
        ->get();   
        
        $message = array('status'=>'1', 'message'=>'Relationship info','data'=>$search_relationship);
        return $message; 
     }  
     
    public function fetchUserById(Request $request)
    {
        $user_id = $request->user_id;

        // Check if user exists
        $user = DB::table('users')->where('id', $user_id)->first();

        if ($user) {
            return response()->json(['user' => $user, 'status' => 1], 200);
        } else {
            return response()->json(['status' => 2], 200);
        }
    }  
    

    public function trackUser(Request $request){
        
        
          $insertuserTracking = DB::table('seo_analytics')
                ->insertGetId([
                    "utm_source"=>$request->utm_source,
                    "utm_campaign"=>$request->utm_campaign,
                    "utm_network"=>$request->utm_network,
                    "utm_medium"=>$request->utm_medium,
                    "utm_keyword"=>$request->utm_keyword,
                    "placement"=>$request->placement,
                    "user_id"=> $request->user_id,
                    "device_id"=> $request->device_id,
                    "fcm_token"=> $request->fcm_token,
                    "platform"=> $request->platform
                ]);
        
        if ($insertuserTracking) {
            $message = array('status'=>'1', 'message'=>'Tracking saved successfully');
            return $message;  
        } else {
            $message = array('status'=>'0', 'message'=>'Tracking could not submitted.');
            return $message;  
        }

    }
	
	public function saveUserAddress(Request $request)
    {
        
        $user_phone = $request->contact_phone;
		$delivery_date = $request->delivery_date;
		$time_slot=$request->time_slot;
        $userType ="guest";
		$device_id = $request->device_id ?? null;

        // 🟢 Step 2: Check if guest user already exists
        $user = DB::table('users')
                    ->where('user_phone', $user_phone)
                    ->where('user_type', 'guest')
                    ->first();

        if ($user) {
            // 🟡 Step 3: Insert only address for existing user
            $addressId = DB::table('address')->insertGetId([
                'user_id' => $user->id,
				'receiver_name'=>$request->receiver_name,
				'receiver_phone'=>$request->receiver_phone,
                'city'    => $request->city,
                'added_at' => now(),
                'updated_at' => now(),
            ]);
			
            if ($device_id) {
            DB::table('store_orders')
            ->where('device_id', $device_id)
            ->whereNull('store_approval') // ✅ Correct way to check NULL
            ->where('order_cart_id', 'incart')
            ->update([
            'store_approval' => $user->id,
            'delivery_date' => $delivery_date,
            'delivery_time' => $time_slot
            ]);		
            }

            return response()->json([
                'status'  => true,
                'message' => 'Address added successfully for existing guest user.',
                'user_id' => $user->id,
                'address_id' => $addressId,
				'delivery_date'=>$delivery_date,
				'time_slot'=>$time_slot,
            ], 200);
        } else {
            // 🔵 Step 4: Create a new guest user first
            $userId = DB::table('users')->insertGetId([
                'name'      => $request->contact_name ?? 'Guest User',
                'user_phone'    => $user_phone,
                'email'     => $request->contact_email ?? null,
                'user_type' => 'guest',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 🟣 Step 5: Then insert address for new user
			$addressId = DB::table('address')->insertGetId([
				'user_id' => $userId,
				'receiver_name'=>$request->receiver_name,
				'receiver_phone'=>$request->receiver_phone,
				'city'    => $request->city,
				'added_at' => now(),
				'updated_at' => now(),
			]);

			if ($device_id) {
				DB::table('store_orders')
					->where('device_id', $device_id)
					->whereNull('store_approval') // ✅ Correct way to check NULL
					->where('order_cart_id','incart')
					->update(['store_approval' => $userId,'delivery_date'=>$delivery_date,'delivery_time'=>$time_slot]);
			}
			
            return response()->json([
                'status'  => true,
                'message' => 'New guest user and address created successfully.',
                'user_id' => $userId,
                'address_id' => $addressId,
				'delivery_date'=>$delivery_date,
				'time_slot'=>$time_slot,
            ], 200);
        }
    }
	
	
	public function updateOrderDates(Request $request)
    {
		$user_id = $request->user_id;
		$delivery_date = $request->delivery_date;
		$time_slot=$request->time_slot;
		DB::table('store_orders')
			->where('store_approval', $user_id)
			->where('order_cart_id','incart')
			->update(['store_approval' => $user_id,'delivery_date'=>$delivery_date,'delivery_time'=>$time_slot]);

		 return response()->json([
                'status'  => true,
                'message' => 'User delivery date & delivery time updates successfully.',
                'user_id' => $user_id,
				'delivery_date'=>$delivery_date,
				'time_slot'=>$time_slot,
            ], 200);

	}
	
public function updateUser(Request $request)
{
    try {
        // ✅ Validate input
        $request->validate([
            'user_phone' => 'required',
            'name' => 'required|string',
            'user_id' => 'required|integer',
        ]);

        $user_phone = $request->user_phone;
        $name = $request->name;
        $user_id = $request->user_id;

        // ✅ Check if another verified user already has this phone number
        $existingUser = DB::table('users')
            ->where('user_type', 'user')
            ->where('is_verified', 1)
            ->where('user_phone', $user_phone)
            ->where('id', '!=', $user_id) // exclude current user
            ->first();

        if ($existingUser) {
            // 🚫 Mobile number already registered by another user
            return response()->json([
                'status' => 0,
                'message' => 'Mobile number already registered.',
            ]);
        }

        // ✅ Update current user's name and phone
        DB::table('users')
            ->where('id', $user_id)
            ->update([
                'name' => $name,
                'user_phone' => $user_phone,
                'updated_at' => now(),
            ]);

        return response()->json([
            'status' => 1,
            'message' => 'User details updated successfully.',
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 0,
            'message' => 'Something went wrong.',
            'error' => $e->getMessage(),
        ], 500);
    }
}

       

    
    
    
    
}
