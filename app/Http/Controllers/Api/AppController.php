<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use App\Traits\SendMail;
use App\Traits\SendSms;
use App\Traits\SendInapp;

class AppController extends Controller
{
    
   use SendMail; 
   use SendSms;
   use SendInapp;
   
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
 
    public function app(Request $request)
    {
         if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/').'/';
        }      
        
        $server_keys = DB::table('fcm')
                     ->first();
        if($server_keys){
            $user_server_key =$server_keys->server_key;
            $store_server_key = $server_keys->store_server_key;
            $driver_server_key = $server_keys->driver_server_key;
        }else{
             $user_server_key ="fhkjsdhskjdhksjdklsafasf";
            $store_server_key = "jadghhjasdjasgdhjagsdhjas";
            $driver_server_key = "hjdgfjsdgjsfjsafjasf";
        }   
           
            $user_id = $request->user_id;
            $store_id = $request->store_id;
            $fcm_token = @$request->fcm_token;
           
            if($user_id){
            $wall = DB::table('users')
            ->select('wallet','activate_deactivate_status','referral_amount','referral_return_amount')
            ->where('id',$user_id)
            ->first();
            
            $referral_amount=$wall->referral_amount;
            $referral_return_amount=$wall->referral_return_amount;
            if($wall){
            $wallet = $wall->wallet;
            $activate_deactivate_status = $wall->activate_deactivate_status;
            }else{
            $wallet = 0;
            $activate_deactivate_status="";
            }
            }
            else
            {
             $wallet = 0;
            $activate_deactivate_status="";  
            $referral_amount=0;
            $referral_return_amount=0;
            }
            //Update FCM Token
            $update = DB::table('users')
            ->where('id', $user_id)
            ->update(['fcm_token'=>$fcm_token]);

            /*Wallet Code */
            
            //olds wallet amount
            
            $reserve_amt=DB::select("SELECT subscription_order.cart_id,store_orders.price as prices,subscription_order.store_order_id ,count(subscription_order.store_order_id)as cnt_total
                    FROM store_orders join subscription_order on store_orders.store_order_id = subscription_order.store_order_id join orders on orders.cart_id=subscription_order.cart_id  WHERE subscription_order.user_id='$user_id' and (subscription_order.order_status='Pending' OR subscription_order.order_status='Out_For_Delivery' OR subscription_order.order_status='Confirmed') and orders.si_order='no'  GROUP BY store_orders.store_order_id");
            $total_reserve_amt=0;
            foreach($reserve_amt as $totalreserveamt)
            {
            $total_reserve_amt=($total_reserve_amt + ($totalreserveamt->cnt_total * $totalreserveamt->prices));
            }
            
            $total_wallet=round($wallet - $total_reserve_amt,2);
                 
                
         
        if($store_id != NULL){
         $wishlist_items = DB::table('wishlist')
                    ->where('user_id',$user_id)
                    // ->where('store_id', $store_id)
                    ->count();
         
                    
        }else{
           $wishlist_items = DB::table('wishlist')
                    ->where('user_id',$user_id)
                    ->count(); 
            
        }
          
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
            
            $app_link = DB::table('app_link')
                 ->first();
                 
            $android = $app_link->android_app_link;
            $ios = $app_link->ios_app_link;
          
          
          
          $app = DB::table('tbl_web_setting')
                      ->first();
                      
          $firebase_st = DB::table('firebase')
                ->first();
                
        $getScratchCard = DB::table('referral_points')
                                ->first();

         $scratch_card_offers = json_decode($getScratchCard->points);
           $min = $scratch_card_offers->min;
           $max = $scratch_card_offers->max;
          $refertext = "Refer and Earn Wallet Amount Upto from ".$min." to ".$max;         
                   
        if($firebase_st->status == '0'){
            $firebase_st = 'off';
            
        }else{
            $firebase_st = 'on';
        }      
            $currency = DB::table('currency')
                ->first();    
            $countrycode = DB::table('country_code')
                ->first();
             $code = $countrycode->country_code;    
            $isocode= DB::table('firebase_iso')
                ->first();    
                   
            $check= DB::table('smsby')
                   ->first();  
                   
            if($check->status == 1){
                $sms = 'on';
            }else{
                $sms = 'off';
            }
                
            $app_email='contact@byyu.com';
            $app_phone="800 byyu";
            $whatsapp=" +971 52 348 7661 ";
            
            
            $user_list = DB::table('address')
            ->where('user_id',$user_id)
            ->first();
            if($user_list){
             $prefix_code = $user_list->prefix_code;
             $country_code = $user_list->country_code;
            }else{
                 $prefix_code = '';
                $country_code = '';
            } 
            
            
        $app_versioning = DB::table('app_versioning')
        ->where('platform',$request->platform)
        ->where('app_name',$request->app_name)
        ->first();
        
        $users_registraions = DB::table('users')
        ->where('actual_device_id',@$request->actual_device_id)
        ->get();
        
        if(count($users_registraions) == 0){  
            
         $users_app_install = DB::table('tbl_download_app_not_registration_user')
        ->where('actual_device_id',@$request->actual_device_id)
        ->get();
        if(count($users_app_install) == 0){
         
         $insert_app_open=DB::table('tbl_download_app_not_registration_user')
    						->insert([
    							'actual_device_id'=>@$request->actual_device_id,
    							'device_id'=>@$request->device_id,
    							'app_type'=>@$request->platform,
    							'created_date'=>date('Y-m-d H:i:s')
    							 ]);
        }else
        {
         $update_app_open = DB::table('tbl_download_app_not_registration_user')
         ->where('actual_device_id',@$request->actual_device_id)
         ->update(['device_id'=>@$request->device_id,
                   'app_type'=>@$request->platform,]);   
        }
            
        }
           
    
    $cureent_datetime=date('H:i');
    //$cureent_datetime="18:01";
    if($cureent_datetime > "18:00")
    {
    $calendar_t_value=2;    
    }else
    {
    $calendar_t_value=1; 
    }    
    
    
    
    
    
     
    // check app version
    
        $app_versioning = DB::table('app_versioning')
        ->where('platform',$request->platform)
        ->where('app_name',$request->app_name)
        ->first();

        $app_db_version=str_replace(".","",@$app_versioning->version);
        $app_cur_version=str_replace(".","",@$request->app_cur_version);
        $forcefully_update=@$app_versioning->forcefully_update;
        
        if( $app_db_version <= $app_cur_version)
        {
        $app_version_status=100;
        $app_version_messgae="Already updated version";
        }else
        {
        
        if( ($app_db_version-1) ==  $app_cur_version){
        
        if($forcefully_update == 1){
        $app_version_status=300;
        $app_version_messgae="Please update to the latest version for new features. Thank you!";
        }else
        {
        $app_version_status=200;
        $app_version_messgae="Please update to the latest version for new features. Thank you!";
        }
        
        }else
        {
        $app_version_status=300;
        $app_version_messgae="Please update to the latest version for new features. Thank you!";
        }
        
        }

        //$popupdata=$_ENV['APP_URL']."ra.gif"; 
        $popupdata="";
        
        
        $referral_details = DB::table('tbl_referral')
        ->select('*')
        ->where('referral_by',$user_id)
        ->get();
        
        $sum = DB::table('tbl_referral')
        ->where('referral_by', $user_id)
        ->sum('referral_return_amount');
            
            
        
        if(count($referral_details) > 0){    
        $referral_count=count($referral_details);
        $referral_earned=$sum;
        }else
        {
        $referral_count=0;
        $referral_earned=0;   
        }
        
        $actual_device_id=$request->actual_device_id;
        if(!empty($user_id)){
        $Usersdetails = DB::table('users')
        ->select('*')
        ->where('id',$user_id)
        ->first();
        $referral_code=$Usersdetails->referral_code;
        $customerid=$Usersdetails->tapcustomer_id;
        $cartOrders = DB::table('store_orders')
        ->select('*')
        ->where('store_approval',$user_id)
        ->get();
        $totalCart=count($cartOrders);
        }else
        {
        if($actual_device_id){    
        $referral_code=""; 
        $customerid=NULL;
        $cartOrders = DB::table('store_orders')
        ->select('*')
        ->where('device_id',$actual_device_id)
        ->get();
        $totalCart=count($cartOrders);
        }else
        {
        $totalCart=0;  
        $referral_code=""; 
        $customerid=NULL;
        }
        }
        
        
        if($app)   { 
                $message = array('country_code'=>$country_code,
                'prefix_code'=>$prefix_code,
                'status'=>'1', 
                'message'=>'App Name & Logo',
                'last_loc'=>$app->last_loc,
                'phone_number_length'=>$app->number_limit, 
                'app_name'=>$app->name,
                'app_logo'=>$app->icon, 
                'firebase'=>$firebase_st,
                'country_code'=>$code,
                'firebase_iso'=>$isocode->iso_code,
                'sms'=>$sms ,
                'currency_sign' => $currency->currency_sign,
                'refertext' =>$refertext,
                'total_items'=>$countp,
                'android_app_link'=>$android,
                'payment_currency' => $currency->currency_name,
                'ios_app_link'=>$ios,
                "image_url"=>$url_aws,
                'wishlist_count'=>$wishlist_items,
                'userwallet'=>round($total_wallet,2),
                'referral_return_amount'=>$referral_return_amount,
                'referral_amount'=>$referral_amount,
                'live_chat'=>$app->live_chat,
                'user_server_key'=>$user_server_key,
                'store_server_key'=>$store_server_key,
                'driver_server_key'=>$driver_server_key,
                'phone'=>$app_phone,
                'email'=>$app_email,
                'whatsapp'=>$whatsapp,
                'calendar_t_value'=>$calendar_t_value,
                'app_link'=>$app_versioning->app_link,
                'version'=>$app_versioning->version,
                'platform'=>$app_versioning->platform,
                'app_name'=>$app_versioning->app_name,
                'forcefully_update'=>$app_versioning->forcefully_update,
                'app_version_status'=>$app_version_status,
                'app_version_messgae'=>$app_version_messgae,
                'repeated_order_message'=>'Do you want to replace or update this order?',
                'popupdata_home'=>$popupdata,
                'whatsapp_link'=>'97142390322',
                'activate_deactivate_status'=>$activate_deactivate_status,
                'wallet_enabled'=>1,
                'cod_enabled'=>0,//set 0 for disable cod on mobile app
                'card_enabled'=>1,
                'referral_count'=>$referral_count,
                'referral_earned'=>$referral_earned,
                'referral_code'=>$referral_code,
                'cartitem'=>$totalCart,
                'tapcustomer_id'=>$customerid,
                'referralScreenImageUrl'=>"referral/BYYU_REFERAL.png"
                );
                return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'data not found', "image_url"=>$url_aws);
            return $message;
        }

        return $message;
    }
     public function cod_status(Request $request)
    {
        $cod_settings = DB::table('cod_settings')->first();
        $cod_status = $cod_settings ? $cod_settings->cod_status : 'Yes';

        return response()->json([
            'status' => '1',
            'message' => 'COD Status',
            'cod_status' => $cod_status
        ]);
    }
    
    public function couponlist(Request $request)
    {   
        $store_id = $request->store_id;
        $user_id = $request->user_id;
     
          $coupon = DB::table('coupon')
                    //  ->where('store_id', $store_id)
                      ->get();
               
        if(count($coupon)>0)   { 
        foreach($coupon as $coupons){
         if($user_id != NULL){
             $check2 = DB::table('orders')
               ->where('coupon_id',$coupons->coupon_id)
               ->where('user_id',$user_id)
               ->where('order_status','!=','Cancelled')
               ->count();
              $coupons->user_uses=$check2; 
        }else{
             $coupons->user_uses=0;
        }
           
           $couponss[]=$coupons;
        
           }     
            $message = array('status'=>'1', 'message'=>'coupon list', 'data'=>$couponss);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'data not found');
            return $message;
        }

        return $message;
    } 
    
    public function delivery_info(Request $request)
    {
          $del_fee = DB::table('freedeliverycart')
                      ->first();
                      
        if($del_fee)   { 
            $message = array('status'=>'1', 'message'=>'Delivery fee and cart value', 'data'=>$del_fee);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'data not found');
            return $message;
        }

        return $message;
    }




      public function storebanner(Request $request)
    {  
        $store_id = $request->store_id;
        $banner = DB::table('store_banner')
                ->join('categories', 'store_banner.cat_id', '=','categories.cat_id')
                ->select('store_banner.*', 'categories.title')
                // ->where('store_id',$store_id)
                ->get();
        
         if(count($banner)>0){
            $message = array('status'=>'1', 'message'=>'Banner List', 'data'=>$banner);
            return $message;
            }
        else{
            $message = array('status'=>'0', 'message'=>'No Banner Found');
            return $message;
        }
    }



    public function call(Request $request)
    {
        
          $user_id = $request->user_id;
          $date = date('Y-m-d');
          $store_id = $request->store_id;
          $check = DB::table('callback_req')
                 ->where('user_id',$user_id)
                 ->where('processed',0)
                ->first();
                
          $user = DB::table('users')
                ->where('id',$user_id)
                ->first();
                
                
          if($check){ 
              
         $app1 = DB::table('callback_req')
                   ->where('user_id',$user_id)
                 ->where('processed',0)
                 ->delete();
        if($store_id != NULL){         
          $app = DB::table('callback_req')
                ->insert(['user_id'=> $user_id,
                'user_name'=>$user->name,
                'user_phone'=>$user->user_phone,
                'date'=>$date,
                'store_id'=>$store_id,
                'processed'=>0]);
                
              }else{
                  $app = DB::table('callback_req')
                ->insert(['user_id'=> $user_id,
                'user_name'=>$user->name,
                'user_phone'=>$user->user_phone,
                    'date'=>$date,
                'store_id'=>0,
                'processed'=>0]);
              }
          }    
          else{
               if($store_id != NULL){ 
              $app = DB::table('callback_req')
                ->insert(['user_id'=> $user_id,
                'user_name'=>$user->name,
                'user_phone'=>$user->user_phone,
                'date'=>$date,
                'store_id'=>$store_id,
                'processed'=>0]);
               }else{
                   $app = DB::table('callback_req')
                ->insert(['user_id'=> $user_id,
                'user_name'=>$user->name,
                'user_phone'=>$user->user_phone,
                'date'=>$date,
                'store_id'=>0,
                'processed'=>0]);
               }
          }
        if($app)   { 
            $message = array('status'=>'1', 'message'=>'Callback requested successfully');
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'Try again later');
            return $message;
        }

        return $message;
    }



    public function minmax(Request $request)
    {  
        $store_id = $request->store_id;
        $minmax = DB::table('minimum_maximum_order_value')
                // ->where('store_id', $store_id)
                ->first();
        
         if($minmax){
            $message = array('status'=>'1', 'message'=>'Min/Max Cart Value', 'data'=>$minmax);
            return $message;
            }
        else{
            $message = array('status'=>'0', 'message'=>'Min/Max Cart Value not found');
            return $message;
        }
    }
       public function payment(Request $request)
    {
    	return view('admin.payment');
    }
       public function success(Request $request)
    {
    	return view('admin.success');
    }
      public function failed(Request $request)
    {
    	return view('admin.failed');
    }
     public function membership_plan(Request $request)
    {
          $del_fees = DB::table('membership_plan')
                      ->paginate(10);
                      
       foreach($del_fees as $del){               
            $del_fee[]=$del; 
       }
                      
        if($del_fee)   { 
            $message = array('status'=>'1', 'message'=>'Membership plan', 'data'=>$del_fee);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'data not found');
            return $message;
        }

        return $message;
    }
    
    
   public function membership_status(Request $request)
    { 
        $user_id = $request->user_id;
        $datee=date('Y-m-d');
     $checkmem = DB::table('users')
               ->where('id',$user_id)
               ->whereDate('mem_plan_expiry','>=',$datee)
               ->where('mem_plan_expiry','!=',NULL)
               ->first();
    if($checkmem){           
           $plan = DB::table('membership_plan')
                 ->where('plan_id',$checkmem->membership)
                 ->first();
                 
             $running = array('membership_status'=>$plan, 'status'=>'running');
             $message = array('status'=>'1', 'message'=>'Membership plan details', 'data'=>$running);
            return $message;
    }else{
        $checkmem1 = DB::table('users')
               ->where('id',$user_id)
               ->whereDate('mem_plan_expiry','<',$datee)
               ->where('mem_plan_expiry','!=',NULL)
               ->first();
         if($checkmem1){           
           $plan = DB::table('membership_plan')
                 ->where('plan_id',$checkmem->membership)
                 ->first();
                 
             $running = array('membership_status'=>$plan, 'status'=>'expired');
             $message = array('status'=>'1', 'message'=>'Membership plan details', 'data'=>$running);
            return $message;
    }else{
        
        
         $message = array('status'=>'0', 'message'=>'no plan bought yet');
            return $message;
    }
    }
          
    }  
    
     public function buymember(Request $request)
 {   
     $user_id= $request->user_id;
     $plan_id = $request->plan_id;
     $recharge_method = $request->buy_status;
     $payment_gateway = $request->payment_gateway;
     $transaction_id = $request->transaction_id;
     $plan = DB::table('membership_plan')
            ->where('plan_id',$plan_id)
            ->first();
    $mem_price =  $plan->price;       
    $currentDate = date('Y-m-d');        
     $days = $plan->days;
     
     $ch = DB::table('membership_bought')
         ->where('user_id',$user_id)
         ->first();
     if($ch){    
    if(strtotime($ch->mem_end_date) == strtotime($currentDate)){
        $days=1;
        $currentDate = date('Y-m-d', strtotime($currentDate.' + '.$days.' days'));
    } 
     if(strtotime($ch->mem_end_date) > strtotime($currentDate)){
          $message = array('status'=>'5', 'message'=>'Your have an ongoing membership you cannot buy another till its expiry');
        return $message;  
     }
     }
    
     $end = date('Y-m-d', strtotime($currentDate.' + '.$days.' days'));
     $wallet_amt = DB::table('users')
                    ->select('wallet')
                    ->where('id', $user_id)
                    ->first();
         if($recharge_method=="wallet"){
             $amount = $wallet_amt->wallet;
             if($amount >= $mem_price){
                $f_am = $amount-$mem_price;
                $update = DB::table('users')
                        ->where('id', $user_id)
                        ->update(['wallet'=>$f_am,'membership'=>$plan_id,'mem_plan_start'=>$currentDate,'mem_plan_expiry'=>$end]);
                if($update){
                    DB::table('membership_bought')
                        ->insert(['user_id'=>$user_id,'mem_id'=>$plan_id,'mem_start_date'=>$currentDate,'mem_end_date'=>$end,'price'=>$mem_price,'buy_date'=>$currentDate,'paid_by'=>$recharge_method,'transaction_id'=>$transaction_id,'payment_gateway'=>$payment_gateway,'payment_status'=>$recharge_method]);
                        DB::table('plan_buy_history')
                            ->insert(['user_id'=>$user_id,'type'=>'Membership Bought','amount'=>$mem_price,'before_recharge'=>$wallet_amt->wallet,'after_recharge'=>$f_am,'created_at'=>$currentDate]);
                        
                    	$message = array('status'=>'1', 'message'=>'membership bought successfully.');
                    	return $message;    
                }else{
                   DB::table('membership_bought')
                        ->insert(['user_id'=>$user_id,'mem_id'=>$plan_id,'mem_start_date'=>$currentDate,'mem_end_date'=>$end,'price'=>$mem_price,'buy_date'=>$currentDate,'paid_by'=>$recharge_method,'transaction_id'=>$transaction_id,'payment_gateway'=>$payment_gateway,'payment_status'=>$recharge_method]); 
                        
                        $message = array('status'=>'0', 'message'=>'something went wrong.');
                    	return $message;  
                }        
             }else{
                  $message = array('status'=>'2', 'message'=>'Your wallet balance is low! Please Recharge');
                    	return $message;  
             }
         }else{
             if($recharge_method == 'success'){
                  $update = DB::table('users')
                        ->where('id', $user_id)
                         ->update(['membership'=>$plan_id,'mem_plan_start'=>$currentDate,'mem_plan_expiry'=>$end]);
                if($update){
                    DB::table('membership_bought')
                        ->insert(['user_id'=>$user_id,'mem_id'=>$plan_id,'mem_start_date'=>$currentDate,'mem_end_date'=>$end,'price'=>$mem_price,'buy_date'=>$currentDate,'paid_by'=>$recharge_method,'transaction_id'=>$transaction_id,'payment_gateway'=>$payment_gateway,'payment_status'=>$recharge_method]);
                        
                    	$message = array('status'=>'1', 'message'=>'membership bought successfully.');
                    	return $message;    
                }else{
                         DB::table('membership_bought')
                        ->insert(['user_id'=>$user_id,'mem_id'=>$plan_id,'mem_start_date'=>$currentDate,'mem_end_date'=>$end,'price'=>$mem_price,'buy_date'=>$currentDate,'paid_by'=>$recharge_method,'transaction_id'=>$transaction_id,'payment_gateway'=>$payment_gateway,'payment_status'=>$recharge_method]);       
                        $message = array('status'=>'0', 'message'=>'something went wrong.');
                    	return $message;  
                }        
             }else{
                  DB::table('membership_bought')
                        ->insert(['user_id'=>$user_id,'mem_id'=>$plan_id,'mem_start_date'=>$currentDate,'mem_end_date'=>$end,'price'=>$mem_price,'buy_date'=>$currentDate,'paid'=>'failed','paid_by'=>$recharge_method,'transaction_id'=>$transaction_id,'payment_gateway'=>$payment_gateway,'payment_status'=>$recharge_method]); 
                     $message = array('status'=>'3', 'message'=>'Payment failed! Try again later.');
                    	return $message;          
             }
         }           
        
      
    
 }   
   public function genhash(Request $request)
    {
    	$merchant_secret = $request->merchant_secret;
    	$ord_mercID  = $request->ord_mercID;
    	$ord_mercref  = $request->ord_mercref;
    	$amount = $request->amount;
    	$allinone=$merchant_secret . $ord_mercID . $ord_mercref . $amount;
        $generate = hash('sha256', $allinone);
        
       
            $message = array('status'=>'1', 'message'=>'sha1 generated', 'data'=>$generate);
            return $message;
        
    }
    
    
public function delete_users(Request $request)
    {
          $del_fee = DB::table('users')
                      ->delete();
                      
        if($del_fee){
            $orders=DB::table('orders')
                   ->delete();
            $cart=DB::table('store_orders')
                   ->delete();  
           $wallet =DB::table('cart_payments')
                   ->delete();  
             $wallet =DB::table('cart_rewards')
                   ->delete();
            $wallet =DB::table('cart_status')
                   ->delete();
            $wallet =DB::table('user_notification')
                   ->delete();
            $wallet =DB::table('wallet_recharge_history')
                   ->delete();
            $message = array('status'=>'1', 'message'=>'Deleted');
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'No user found');
            return $message;
        }

    }
    
      public function trackorder(Request $request)
    {
        $cart_id=$request->cart_id;
        
          $order = DB::table('orders')
                 ->join('address','orders.address_id','=','address.address_id')
                 ->join('store','orders.store_id','=','store.id')
                 ->leftJoin('cart_status','orders.cart_id','=','cart_status.cart_id')
                 ->leftJoin('delivery_boy','orders.dboy_id','=','delivery_boy.dboy_id')
                 ->select('store.lat as store_lat','store.lng as store_lng','delivery_boy.boy_name as dboy_name','delivery_boy.boy_phone as dboy_phone','delivery_boy.current_lat','delivery_boy.current_lng','store.store_name','store.phone_number','orders.*','cart_status.pending as placing_time','cart_status.confirm as confirm_time','cart_status.out_for_delivery as out_for_delivery_time','cart_status.completed as completed_time','cart_status.cancelled as cancelled_time','address.lat as user_lat', 'address.lng as user_lng')
                  ->where('orders.cart_id',$cart_id)
                  ->first();
      
                      
        if($order){ 
             $ongoings=DB::table('address')
                ->where('address_id',$order->address_id)
                ->first();
                
        $address= $ongoings->house_no.','.$ongoings->society.','.$ongoings->city.','.$ongoings->landmark.','.$ongoings->state.','.$ongoings->pincode;
             $order->delivery_address=$address;
            if($order->order_status== "Pending" || $order->order_status== "Pending"){
                $order->pending="true";
                $order->confirm="false";
                $order->out_for_delivery="false";
                $order->completed="false";
                $order->cancelled="false";
                $order->estimated_time=NULL;
            }elseif($order->order_status== "Confirmed" || $order->order_status== "confirmed"){
                $order->pending="true";
                $order->confirm="true";
                $order->out_for_delivery="false";
                $order->completed="false";
                $order->cancelled="false";
                $order->estimated_time=NULL;
            }elseif($order->order_status== "Out_For_Delivery" || $order->order_status== "out_for_delivery"){
                 $nearbystore = DB::table('delivery_boy')
                    ->select(DB::raw("6371 * acos(cos(radians(".$ongoings->lat . ")) 
                    * cos(radians(current_lat)) 
                    * cos(radians(current_lng) - radians(" . $ongoings->lng . ")) 
                    + sin(radians(" .$ongoings->lat. ")) 
                    * sin(radians(current_lat))) AS distance"))
                  ->first();
                  $time = ($nearbystore->distance*1000)/40000;
                  $est_time = $time/60;
                  if($est_time <= 1){
                     $est_time= 1; 
                  }else{
                      $est_time= round($est_time,0);
                  }
                $order->pending="true";
                $order->confirm="true";
                $order->out_for_delivery="true";
                $order->completed="false";
                $order->cancelled="false";
                $order->estimated_time=$est_time." minutes";
            }elseif($order->order_status== "Completed" || $order->order_status== "completed"){
                $order->pending="true";
                $order->confirm="true";
                $order->out_for_delivery="true";
                $order->completed="true";
                $order->cancelled="false";
                $order->estimated_time=NULL;
            }else{
                 $order->pending="true";
                $order->confirm="false";
                $order->out_for_delivery="false";
                $order->completed="false";
                $order->cancelled="true";
                $order->estimated_time=NULL;
            }
            
            $message = array('status'=>'1', 'message'=>'track order details','data'=>$order);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'No user found');
            return $message;
        }

        return $message;
    }



    public function update_fcm_token(Request $request)
    {
        $user_id=$request->user_id;
        $device_id=$request->device_id;
        // $type=$request->type;
        
        $update = DB::table('users')
        ->where('id', $user_id)
        ->update(['fcm_token'=>$device_id]);
        $message = array('status'=>'1', 'message'=>'FCM token update successfully');
        return $message;
    }
    
    

        public function country_code_list(Request $request)
        {  
            
        $country_codes = DB::table('country_code')
        ->select('country_code')
         ->where('hide','0')    
        ->get();
        
        if(count($country_codes)>0){
        $message = array('status'=>'1', 'message'=>'Country Code list', 'data'=>$country_codes);
        return $message;
        }
        else{
        $message = array('status'=>'0', 'message'=>'No Country Code Found');
        return $message;
        }
        
        }
        
        
        
        public function prefix_code_list(Request $request)
        {  
            
        $prefix_codes = DB::table('tbl_prefix_code')
        ->select('prefix_code')
        ->get();
        
        if(count($prefix_codes)>0){
        $message = array('status'=>'1', 'message'=>'Prefix Code list', 'data'=>$prefix_codes);
        return $message;
        }
        else{
        $message = array('status'=>'0', 'message'=>'No Prefix Code Found');
        return $message;
        }
        
        }
        
    public function bank_card_delete(Request $request)
        {
        
        $si_sub_ref_no=$request->si_sub_ref_no;
        $today_date=date('Y-m-d');
        
        $total_si=DB::table('orders')
        ->select('*')
        ->join('subscription_order','orders.cart_id','=','subscription_order.cart_id')
        ->where('orders.si_sub_ref_no','=',$si_sub_ref_no)
        ->where('subscription_order.delivery_date','>=',$today_date)
        ->where('subscription_order.order_status','=','Pending')
        ->groupBy('subscription_order.cart_id')
        ->get();
        if( count($total_si) == 0 ){
            
        $update = DB::table('tbl_user_bank_details')
        ->where('si_sub_ref_no', $si_sub_ref_no)
        ->update(['is_delete'=>'1',
                  'deleted_at'=>date('Y-m-d H:i:s')]); 
        
        $message = array('status'=>'1', 'message'=>'Card deleted successfully');
        return $message;  
        }else
        {
        $total_si=DB::table('orders')
        ->select('*')
        ->join('subscription_order','orders.cart_id','=','subscription_order.cart_id')
        ->where('orders.si_sub_ref_no','=',$si_sub_ref_no)
        ->where('subscription_order.delivery_date','>=',$today_date)
        ->where('subscription_order.order_status','=','Pending')
        ->groupBy('subscription_order.cart_id')
        ->get();
        $cart_data=array();
        foreach($total_si as $totalsi)
        {
          $cart_data[]=$totalsi->cart_id;  
        }
        $cart_ids=implode(',',$cart_data);
        $message = array("status"=>"0", "message"=>"This card is already used for Order's - ".$cart_ids.". Kindly change card for these order(s) first and then Delete card.");
        return $message;     
        }
            
        }
        
        
         
        function send_otp(Request $request)
        {
            
            $user_id=$request->user_id; 
            $change_type=$request->change_type;
            $new_info=$request->new_info;
            $country_code=$request->country_code;
            $flag_code=$request->flag_code;
            
            $chars = "0123456789";
            $otpval = "";
            for ($i = 0; $i < 6; $i++){
            $otpval .= $chars[mt_rand(0, strlen($chars)-1)];
            }
            
            $delete_data = DB::table('tbl_mobile_email_update_info')
            ->where('user_id',$user_id)
            ->where('change_type',$change_type)
            ->where('status','pending')
            ->delete();

            $user_details = DB::table('users')
            ->select('*')
            ->where('id',$user_id)
            ->first();
            
            $user_detail = DB::table('users')
            ->select('*')
            ->where('email',$new_info)
            ->get(); 
            
          if($change_type == 'email'){
           if(count($user_detail) == 0){
            //$this->otpupdateemail($otpval,$new_info);
            
            $insert_id=DB::table('tbl_mobile_email_update_info')
            ->insertGetId([
            'user_id'=>@$user_id,
            'change_type'=>@$change_type,
            'old_info'=>@$user_details->email,
            'new_info'=>@$new_info,
            'otp'=>@$otpval,
            'country_code'=>@$country_code,
            'flag_code'=>@$flag_code,
            'status'=>'pending',
            'created_date'=>date('Y-m-d H:i:s')
            ]);
            $data=array('lastid'=>$insert_id,'otp'=>@$otpval);
            $otpmsg = $this->otpmail($user_id,$otpval,$new_info);  
            $message = array("status"=>"1", "message"=>"OTP send successfully","lastid"=>$insert_id,"otp"=>$otpval,"whatsapp_flag"=>$user_details->whatsapp_flag);
            return $message; 
            }else
            {
            $message = array("status"=>"0", "message"=>"Email address already exists.");
            return $message; 
            }
            
            
            }else
            {
            
            
            $user_detail = DB::table('users')
            ->select('*')
            ->where('user_phone',$new_info)
            ->get(); 
            
            if(count($user_detail) == 0){    
            //$this->otpupdatemobileno($otpval,$new_info); 
            
            $insert_id=DB::table('tbl_mobile_email_update_info')
            ->insertGetId([
            'user_id'=>@$user_id,
            'change_type'=>@$change_type,
            'old_info'=>@$user_details->user_phone,
            'new_info'=>@$new_info,
            'otp'=>@$otpval,
            'country_code'=>@$country_code,
            'flag_code'=>@$flag_code,
            'status'=>'pending',
            'created_date'=>date('Y-m-d H:i:s')
            ]);
            $data=array('lastid'=>$insert_id,'otp'=>@$otpval);
            $otpmsg = $this->otpmsgs($otpval,$new_info,$user_details->user_phone,$country_code);    
            $message = array("status"=>"1", "message"=>"OTP send successfully","lastid"=>$insert_id,"otp"=>$otpval,"whatsapp_flag"=>$user_details->whatsapp_flag);
            return $message;
            }else
            {
            $message = array("status"=>"0", "message"=>"Mobile No already exists.");
            return $message;  
            }
            
            }
            
        }
    
    
    function verify_otp_update(Request $request)
    {
      $lastid=$request->lastid;
      $otp=$request->otp;
      
        $user_detail = DB::table('tbl_mobile_email_update_info')
        ->select('*')
        ->where('id',$lastid)
        ->where('otp',$otp)
        ->get();
        
        $user_details = DB::table('tbl_mobile_email_update_info')
        ->select('*')
        ->where('id',$lastid)
        ->first();
        
        if(count($user_detail) == 0)
        {
        $message = array("status"=>"0", "message"=>"OTP is invalid.");
        return $message;
        } else {
            
        if($user_details->change_type == 'email'){    
        $update_user = DB::table('users')
        ->where('id',$user_details->user_id)
        ->update(['email'=>$user_details->new_info,'is_email_verified'=>1]);
        
        $update_status = DB::table('tbl_mobile_email_update_info')
        ->where('id',$lastid)
        ->update(['status'=>'completed']);
        
        $message = array("status"=>"1", "message"=>"Email updated successfully.");
        return $message; 
        }else
        {
         $update = DB::table('users')
        ->where('id',$user_details->user_id)
        ->update(['user_phone'=>$user_details->new_info,'flag_code'=>$user_details->flag_code,'country_code'=>$user_details->country_code,'is_verified'=>1]);
        
        $update_status = DB::table('tbl_mobile_email_update_info')
        ->where('id',$lastid)
        ->update(['status'=>'completed']);
        
        $message = array("status"=>"1", "message"=>"Mobile no updated successfully.");
        return $message; 
        }
        
        }      
      
    }
    

    function test_notification(){
        return $this->celebration3daysNoti(2,153);
    }
    
    
    
    
    

    
    
    
    



}
