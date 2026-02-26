<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use Carbon\Carbon;

class CronjobController extends Controller
 {
    
    // Six Hours before call api 
    
    public function si_dudection_cron_job_six(Request $request)
     {
        $time_slots = DB::table('tbl_time_slots')
        ->select('*')
        ->get();
        $current_time=date('H:i:s');
        //$current_time="18:00:00";
        $today_date=date('Y-m-d');
            
        foreach($time_slots as $time_slt)
        {
         $cron_start_date=$time_slt->cron_start_date;
         $cron_end_date=$time_slt->cron_end_date;
         $time_slots=$time_slt->time_slots;
         
         if($time_slots == '06:00 am - 10:00 am')
         {
          $today_date=date('Y-m-d', strtotime(' +1 day')); 
             
         } else { 
          $today_date=date('Y-m-d');  
         }


        if(strtotime($current_time) >= strtotime($cron_start_date) && strtotime($current_time) <= strtotime($cron_end_date))
        {
            $order_list=DB::table('subscription_order')
            ->select('subscription_order.cart_id')
            ->join('orders','subscription_order.cart_id','=','orders.cart_id')
            ->where('subscription_order.time_slot','=',$time_slots)
            ->where('subscription_order.delivery_date','=',$today_date)
            ->where('subscription_order.si_payment_flag','=','no')
            ->where('subscription_order.order_status','=','Pending')
            ->where('orders.si_order','=','yes')
            ->where('subscription_order.payment_status','=','1')
            ->groupBy('subscription_order.cart_id')
            ->get();
          
            foreach($order_list as $orderlist)
              {
                $cart_id=$orderlist->cart_id;  

                $coupan_discount=DB::table('orders')
                ->select('amount','si_sub_ref_no','bank_id','user_id')
                ->leftjoin('coupon','orders.coupon_code','=','coupon.coupon_code')
                ->where('orders.cart_id','=',$cart_id)
                ->first();
                $coupan_dis=@$coupan_discount->amount;
                $si_sub_ref_no=@$coupan_discount->si_sub_ref_no;
                $bank_id=@$coupan_discount->bank_id;
                $user_id=@$coupan_discount->user_id;
                
                $order_listss=DB::table('subscription_order')
                ->select('cart_id', 'subscription_order.store_order_id', 'delivery_date', 'time_slot', 'order_status', 'quantity', 'varient_id', 'qty', 'price')
                ->join('store_orders','subscription_order.store_order_id','=','store_orders.store_order_id')
                ->where('subscription_order.cart_id','=',$cart_id)
                ->where('subscription_order.time_slot','=',$time_slots)
                ->where('subscription_order.delivery_date','=',$today_date)
                ->where('subscription_order.order_status','=','Pending')
                ->where('subscription_order.si_payment_flag','=','no')
                ->get(); 
                 $today_cart_amt=0;
                 foreach($order_listss as $orderlistss)
                 {
                    $today_cart_amt=$today_cart_amt+$orderlistss->price;
                 }
                 
                 if(!empty($coupan_dis))
                 {
                  $total_deduction_amt=($today_cart_amt-(($today_cart_amt*$coupan_dis)/100));
                 }else
                 {
                  $total_deduction_amt=$today_cart_amt;
                 }
                 
                 
                // get wallet amounts  
                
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
                
                //$total_wallet=round($wallet - $total_reserve_amt,2);
                
                $total_wallet1=round($wallet - $total_reserve_amt,2);
                
                if($total_wallet1 > 0)
                {
                $total_wallet=$total_wallet1;
                }else
                {
                $total_wallet=0;
                }
                
                $wallet_amt=$total_wallet;
                $orders_amt=$total_deduction_amt;
                $deduction_amt=($wallet_amt-$orders_amt);
                
                $todaydate=date('d-m-Y H:i:s');
                $str_date=strtotime($todaydate);
                $si_mer_charge_ref_no=$cart_id."".$str_date;
            
            //Wallet amount available or not checking 
            if($deduction_amt < 0 )
             { 
                 
                $total_deduction_amt=abs($deduction_amt); 
                 
                //SI Payment 
                
                
                $post = [
                "si_sub_ref_no"=>trim($si_sub_ref_no),
                "si_mer_charge_ref_no"=>trim($si_mer_charge_ref_no),
                "si_amount"=>trim($total_deduction_amt),
                "si_currency"=>"AED",
                // "si_merchant_mid"=>"B3876F1C2146890512113ACCFEE8CAB1"
                ];
                

                $workingKey="104713A04223AD41706E9F702C695A47";
                $datass=json_encode($post);
                $encrypted_data = $this->encrypt($datass,$workingKey);
                
                
                $ch = curl_init('https://login.ccavenue.ae/apis/servlet/DoWebTrans');
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS,"enc_request=$encrypted_data&access_code=AVUA04JE31CA43AUAC&command=chargeSI&request_type=JSON&response_type=JSON&version=1.1");
                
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
                 
            
                $json_details=DB::table('tbl_si_deduction_log')->insertGetId([
                'user_id'=>$user_id,
                'bank_id'=>$bank_id,
                'card_id'=>$cart_id,
                'si_mer_charge_ref_no'=>trim($si_mer_charge_ref_no),
                'amount'=>trim($total_deduction_amt),
                'payment_method'=>'SI',
                'si_sub_ref_no'=>trim($si_sub_ref_no),
                'payment_status'=>@$si_create_data->si_charge_status,
                'reference_no'=>trim(@$si_create_data->reference_no),
                // 'bank_ref_no'=>trim(@$si_create_data->bank_ref_no),
                'receipt_no'=>trim(@$si_create_data->receipt_no),
                'json_data'=>$rcvdString,
                'created_date'=>date('Y-m-d H:i:s')
                ]);
            
                 
                 if( $si_create_data->si_charge_status == 0 && $si_create_data->si_error_desc != 'INSUFFICIENT_FUNDS' && empty($si_create_data->si_error_desc) ) {
                    
                    
                    $wallet_deduction_amt=$orders_amt-$total_deduction_amt;

                    if($wallet_deduction_amt > 0)
                    {
                   
                       $actual_wallet_amt=$wallet-$wallet_deduction_amt;
                        
                        if($actual_wallet_amt > 0)
                        {
                        $actual_wallet_amt=$actual_wallet_amt;
                        }else
                        {
                        $actual_wallet_amt=0;
                        }
                       
                        $json_details=DB::table('tbl_si_deduction_log')->insertGetId([
                        'user_id'=>$user_id,
                        'bank_id'=>$bank_id,
                        'card_id'=>$cart_id,
                        'si_mer_charge_ref_no'=>trim($si_mer_charge_ref_no),
                        'amount'=>trim($wallet_deduction_amt),
                        'payment_method'=>'Wallet',
                        'si_sub_ref_no'=>trim($si_sub_ref_no),
                        'payment_status'=>'',
                        'reference_no'=>'',
                        'receipt_no'=>'',
                        'json_data'=>'',
                        'created_date'=>date('Y-m-d H:i:s')
                        ]);
                        
                        
                    $update_user_wallet=DB::table('users')
                    ->where('id',$user_id)
                    ->update(['wallet'=>round($actual_wallet_amt,2)]);
                    
                    }
                    
                    
                    
                     
                  $update_ = DB::table('subscription_order')
                    ->where('subscription_order.cart_id','=',$cart_id)
                    ->where('subscription_order.time_slot','=',$time_slots)
                    ->where('subscription_order.delivery_date','=',$today_date)
                    ->where('subscription_order.order_status','=','Pending')
                    ->update([
                    'si_payment_flag'=>'yes',
                    'si_sub_ref_no'=>trim($si_sub_ref_no),
                    'si_mer_charge_ref_no'=>trim($si_mer_charge_ref_no),
                    'reference_no'=>trim($si_create_data->reference_no),
                    'bank_ref_no'=>trim($si_create_data->bank_ref_no),
                    'deduction_amt'=>'',
                    'deduction_date'=>date('Y-m-d H:i:s')
                    ]);
                    
                    
                    //Sucess SMS & Mail
                    
                    $user_details=DB::table('users')
                    ->select('email','user_phone','name')
                    ->where('id','=',$user_id)
                    ->first();
                    
                    $user_name=$user_details->name;
                    
                    //SMS
                    
                    //$key="1ZvL1hbH1WAKX";
                    //$SenderId="Quickart";
                    $order_ids=$cart_id;
                    
                    if($wallet_deduction_amt > 0)
                    {
                    //$message="Your payment of ".$total_deduction_amt." AED for Order ID ".$order_ids." is successful. You will receive delivery as per your chosen schedule."; 
                    $message="Your payment of ".$orders_amt." AED for Order ID #".$order_ids." is successful. You will receive delivery as per your chosen schedule. Amount deducted from your wallet is ".$wallet_deduction_amt." AED and amount deducted from your card is ".$total_deduction_amt." AED";
                    }else
                    {
                    //$message="Your payment of ".$total_deduction_amt." AED for Order ID ".$order_ids." is successful. You will receive delivery as per your chosen schedule."; 
                    $message="Your payment of ".$total_deduction_amt." AED for Order ID #".$order_ids." is successful. You will receive delivery as per your chosen schedule.Amount deducted from your card is ".$total_deduction_amt." AED";
                    }
                    
                    
                    /*
                    $Contacts="971".$user_details->user_phone;
                    $url="https://smsapp.smartvision.ae/api/Service/SendSMS?Key=".$key."&SenderId=".$SenderId."&Msg=".urlencode($message)."&Contacts=".$Contacts;
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $curl_scraped_page = curl_exec($ch);
                    curl_close($ch);*/
                    
                    $user_names="4587-quickart";
                    $password="Quick@12";
                    $Contacts="971".$user_details->user_phone;
                    $SenderId="Quickart";
                    $message=$message;
                    $url="http://rslr.connectbind.com/bulksms/bulksms?username=".$user_names."&password=".$password."&type=0&dlr=1&destination=".$Contacts."&source=".$SenderId."&message=".urlencode($message);
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $response = curl_exec($ch);
                    curl_close($ch);
                    
                     
                    //Notification
                    
                    $notification_title="Hey ".$user_name.", your payment is successful.";
                    if($wallet_deduction_amt > 0)
                    {
                    //$notification_text="Your payment of ".$total_deduction_amt." AED for Order ID ".$order_ids." is successful. You will receive delivery as per your chosen schedule.";
                    $notification_text="Your payment of ".$orders_amt." AED for Order ID #".$order_ids." is successful. You will receive delivery as per your chosen schedule. Amount deducted from your wallet is ".$wallet_deduction_amt." AED and amount deducted from your card is ".$total_deduction_amt." AED";
                    }else
                    {
                    //$notification_text="Your payment of ".$total_deduction_amt." AED for Order ID ".$order_ids." is successful. You will receive delivery as per your chosen schedule.";
                    $notification_text="Your payment of ".$total_deduction_amt." AED for Order ID #".$order_ids." is successful. You will receive delivery as per your chosen schedule.Amount deducted from your card is ".$total_deduction_amt." AED";
                    }
                    $date = date('d-m-Y');
                    
                    $getDevice = DB::table('users')
                    ->where('id', $user_id)
                    ->select('device_id')
                    ->first();
                    
                    $created_at = Carbon::now();
                    
                    if($getDevice){
            
                    $getFcm = DB::table('fcm')
                    ->first();
                    $getFcmKey = $getFcm->server_key;
                    $fcmUrl = 'https://fcm.googleapis.com/fcm/send';
                    $token = $getDevice->device_id;
                    
                    $notification = [
                    'title' => $notification_title,
                    'body' => $notification_text,
                    'sound' => true,
                    ];
                    
                    $extraNotificationData = ["message" => $notification];
                    
                    $fcmNotification = [
                    'to'        => $token,
                    'notification' => $notification,
                    'data' => $extraNotificationData,
                    ];
                    
                    $headers = [
                    'Authorization: key='.$getFcmKey,
                    'Content-Type: application/json'
                    ];
                    
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL,$fcmUrl);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
                    $result = curl_exec($ch);
                    curl_close($ch);
                    
                    $dater=Carbon::now();
                    $dd = DB::table('payment_notification')
                    ->insert(['user_id'=>$user_id,
                    'noti_title'=>$notification_title,
                    'noti_message'=>$notification_text,
                    'created_at'=> $dater]);
                    
                    $results = json_decode($result);
                    }
                    
                   
                $update_payment_noti=DB::table('subscription_order')
                ->where('subscription_order.cart_id','=',$cart_id)
                ->where('subscription_order.time_slot','=',$time_slots)
                ->where('subscription_order.delivery_date','=',$today_date)
                ->where('subscription_order.order_status','=','Pending')
                ->update([
                'payment_status'=>'2',
                ]);    
                    
                 }
                 else
                 {
                    
                    //Failed SMS & Mail
                    
                   
                    $user_details=DB::table('users')
                    ->select('email','user_phone','name')
                    ->where('id','=',$user_id)
                    ->first();
                    
                    $user_name=$user_details->name;
                    
                    //SMS
                    
                    //$key="1ZvL1hbH1WAKX";
                    //$SenderId="Quickart";
                    $order_ids=$cart_id;
                    $message="Payment failed for Subscription ID ".$order_ids.", please make sure sufficient fund available"; 
                    $Contacts="971".$user_details->user_phone;
                    /*$url="https://smsapp.smartvision.ae/api/Service/SendSMS?Key=".$key."&SenderId=".$SenderId."&Msg=".urlencode($message)."&Contacts=".$Contacts;
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $curl_scraped_page = curl_exec($ch);
                    curl_close($ch);*/
                    
                    $user_names="4587-quickart";
                    $password="Quick@12";
                    $Contacts="971".$user_details->user_phone;
                    $SenderId="Quickart";
                    $message=$message;
                    $url="http://rslr.connectbind.com/bulksms/bulksms?username=".$user_names."&password=".$password."&type=0&dlr=1&destination=".$Contacts."&source=".$SenderId."&message=".urlencode($message);
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $response = curl_exec($ch);
                    curl_close($ch);
                    
                    
                    
                    
                    //Notification
                    
                    $notification_title="Hey ".$user_name.", your payment failed";
                    $notification_text="Payment failed for Subscription ID ".$order_ids.", please make sure sufficient fund available";
                    $date = date('d-m-Y');
                    
                    $getDevice = DB::table('users')
                    ->where('id', $user_id)
                    ->select('device_id')
                    ->first();
                    
                    $created_at = Carbon::now();
                    
                    if($getDevice){
            
                    $getFcm = DB::table('fcm')
                    ->first();
                    $getFcmKey = $getFcm->server_key;
                    $fcmUrl = 'https://fcm.googleapis.com/fcm/send';
                    $token = $getDevice->device_id;
                    
                    $notification = [
                    'title' => $notification_title,
                    'body' => $notification_text,
                    'sound' => true,
                    ];
                    
                    $extraNotificationData = ["message" => $notification];
                    
                    $fcmNotification = [
                    'to'        => $token,
                    'notification' => $notification,
                    'data' => $extraNotificationData,
                    ];
                    
                    $headers = [
                    'Authorization: key='.$getFcmKey,
                    'Content-Type: application/json'
                    ];
                    
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL,$fcmUrl);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
                    $result = curl_exec($ch);
                    curl_close($ch);
                    
                    $dater=Carbon::now();
                    $dd = DB::table('payment_notification')
                    ->insert(['user_id'=>$user_id,
                    'noti_title'=>$notification_title,
                    'noti_message'=>$notification_text,
                    'created_at'=> $dater]);
                    
                    $results = json_decode($result);
                    }
                    
    
                $update_payment_noti=DB::table('subscription_order')
                ->where('subscription_order.cart_id','=',$cart_id)
                ->where('subscription_order.time_slot','=',$time_slots)
                ->where('subscription_order.delivery_date','=',$today_date)
                ->where('subscription_order.order_status','=','Pending')
                ->update([
                'payment_status'=>'2',
                ]); 
                    
                        
                 }
                 
            }else
            {
                // All amount deductions in wallet  for order
                
                $json_details=DB::table('tbl_si_deduction_log')->insertGetId([
                'user_id'=>$user_id,
                'bank_id'=>$bank_id,
                'card_id'=>$cart_id,
                'si_mer_charge_ref_no'=>trim($si_mer_charge_ref_no),
                'amount'=>trim($orders_amt),
                'payment_method'=>'Wallet',
                'si_sub_ref_no'=>trim($si_sub_ref_no),
                'payment_status'=>'',
                'reference_no'=>'',
                'receipt_no'=>'',
                'json_data'=>'',
                'created_date'=>date('Y-m-d H:i:s')
                ]);
                
                $deduction_after_amt=$wallet-$orders_amt;
                
                if($deduction_after_amt > 0)
                {
                $deduction_after_amt=$deduction_after_amt;
                }else
                {
                $deduction_after_amt=0;
                }
                
                $update_user_wallet=DB::table('users')
                ->where('id',$user_id)
                ->update(['wallet'=>round($deduction_after_amt,2)]);
                
                
                 $update_ = DB::table('subscription_order')
                    ->where('subscription_order.cart_id','=',$cart_id)
                    ->where('subscription_order.time_slot','=',$time_slots)
                    ->where('subscription_order.delivery_date','=',$today_date)
                    ->where('subscription_order.order_status','=','Pending')
                    ->update([
                    'si_payment_flag'=>'yes',
                    'si_sub_ref_no'=>trim($si_sub_ref_no),
                    'si_mer_charge_ref_no'=>trim($si_mer_charge_ref_no),
                    'reference_no'=>'',
                    'bank_ref_no'=>'',
                    'deduction_amt'=>'',
                    'deduction_date'=>date('Y-m-d H:i:s')
                    ]);
                    
                    
                    
                   //Sucess SMS & Mail
                    
                    $user_details=DB::table('users')
                    ->select('email','user_phone','name')
                    ->where('id','=',$user_id)
                    ->first();
                    
                    $user_name=$user_details->name;
                    
                    //SMS
                    
                    //$key="1ZvL1hbH1WAKX";
                    //$SenderId="Quickart";
                    $order_ids=$cart_id;
                    $total_deduction_amt=$orders_amt;
                    
                    //$message="Your payment of ".$total_deduction_amt." AED for Order ID ".$order_ids." is successful. You will receive delivery as per your chosen schedule."; 
                    $message="Your payment of ".$total_deduction_amt." AED for Order ID #".$order_ids." is successful. You will receive delivery as per your chosen schedule. Amount deducted from your wallet is ".$total_deduction_amt." AED";
                    /*$Contacts="971".$user_details->user_phone;
                    $url="https://smsapp.smartvision.ae/api/Service/SendSMS?Key=".$key."&SenderId=".$SenderId."&Msg=".urlencode($message)."&Contacts=".$Contacts;
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $curl_scraped_page = curl_exec($ch);
                    curl_close($ch);*/
                    
                    $user_names="4587-quickart";
                    $password="Quick@12";
                    $Contacts="971".$user_details->user_phone;
                    $SenderId="Quickart";
                    $message=$message;
                    $url="http://rslr.connectbind.com/bulksms/bulksms?username=".$user_names."&password=".$password."&type=0&dlr=1&destination=".$Contacts."&source=".$SenderId."&message=".urlencode($message);
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $response = curl_exec($ch);
                    curl_close($ch);
                    
                     
                    //Notification
                    
                    $notification_title="Hey ".$user_name.", your payment is successful.";
                    //$notification_text="Your payment of ".$total_deduction_amt." AED for Order ID ".$order_ids." is successful. You will receive delivery as per your chosen schedule.";
                    $notification_text="Your payment of ".$total_deduction_amt." AED for Order ID #".$order_ids." is successful. You will receive delivery as per your chosen schedule. Amount deducted from your wallet is ".$total_deduction_amt." AED";
                    $date = date('d-m-Y');
                    
                    $getDevice = DB::table('users')
                    ->where('id', $user_id)
                    ->select('device_id')
                    ->first();
                    
                    $created_at = Carbon::now();
                    
                    if($getDevice){
            
                    $getFcm = DB::table('fcm')
                    ->first();
                    $getFcmKey = $getFcm->server_key;
                    $fcmUrl = 'https://fcm.googleapis.com/fcm/send';
                    $token = $getDevice->device_id;
                    
                    $notification = [
                    'title' => $notification_title,
                    'body' => $notification_text,
                    'sound' => true,
                    ];
                    
                    $extraNotificationData = ["message" => $notification];
                    
                    $fcmNotification = [
                    'to'        => $token,
                    'notification' => $notification,
                    'data' => $extraNotificationData,
                    ];
                    
                    $headers = [
                    'Authorization: key='.$getFcmKey,
                    'Content-Type: application/json'
                    ];
                    
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL,$fcmUrl);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
                    $result = curl_exec($ch);
                    curl_close($ch);
                    
                    $dater=Carbon::now();
                    $dd = DB::table('payment_notification')
                    ->insert(['user_id'=>$user_id,
                    'noti_title'=>$notification_title,
                    'noti_message'=>$notification_text,
                    'created_at'=> $dater]);
                    
                    $results = json_decode($result);
                    }
    
                    
                
                
                $update_payment_noti=DB::table('subscription_order')
                ->where('subscription_order.cart_id','=',$cart_id)
                ->where('subscription_order.time_slot','=',$time_slots)
                ->where('subscription_order.delivery_date','=',$today_date)
                ->where('subscription_order.order_status','=','Pending')
                ->update([
                'payment_status'=>'2',
                ]);
                
              }
                
                
                
                
              }
        
          }
        
        }
        
        
     } //cron job end function
     
     
     
     
     // Three Hours before call api
     
     
 public function si_dudection_cron_job_three(Request $request)
     {
        $time_slots = DB::table('tbl_time_slots')
        ->select('*')
        ->get();
        $current_time=date('H:i:s');
        //$current_time="14:00:00";
        $today_date=date('Y-m-d');
            
        foreach($time_slots as $time_slt)
        {
         $cron_start_date=$time_slt->cron_three_start_date;
         $cron_end_date=$time_slt->cron_three_end_date;
         $time_slots=$time_slt->time_slots;
         
         
         if($time_slots == '06:00 am - 10:00 am')
         {
          $today_date=date('Y-m-d', strtotime(' +1 day')); 
             
         } else { 
          $today_date=date('Y-m-d');  
         }
         
         
        if(strtotime($current_time) >= strtotime($cron_start_date) && strtotime($current_time) <= strtotime($cron_end_date) )
        {
            
             $order_list=DB::table('subscription_order')
            ->select('subscription_order.cart_id')
            ->join('orders','subscription_order.cart_id','=','orders.cart_id')
            ->where('subscription_order.time_slot','=',$time_slots)
            ->where('subscription_order.delivery_date','=',$today_date)
            ->where('subscription_order.si_payment_flag','=','no')
            ->where('subscription_order.order_status','=','Pending')
            ->where('subscription_order.payment_status','=','2')
            ->where('orders.si_order','=','yes')
            ->groupBy('subscription_order.cart_id')
            ->get();
          
            foreach($order_list as $orderlist)
              {
                $cart_id=$orderlist->cart_id;  

                $coupan_discount=DB::table('orders')
                ->select('amount','si_sub_ref_no','bank_id','user_id')
                ->leftjoin('coupon','orders.coupon_code','=','coupon.coupon_code')
                ->where('orders.cart_id','=',$cart_id)
                ->first();
                $coupan_dis=@$coupan_discount->amount;
                $si_sub_ref_no=@$coupan_discount->si_sub_ref_no;
                $bank_id=@$coupan_discount->bank_id;
                $user_id=@$coupan_discount->user_id;
                
                $order_listss=DB::table('subscription_order')
                ->select('cart_id', 'subscription_order.store_order_id', 'delivery_date', 'time_slot', 'order_status', 'quantity', 'varient_id', 'qty', 'price')
                ->join('store_orders','subscription_order.store_order_id','=','store_orders.store_order_id')
                ->where('subscription_order.cart_id','=',$cart_id)
                ->where('subscription_order.time_slot','=',$time_slots)
                ->where('subscription_order.delivery_date','=',$today_date)
                ->where('subscription_order.order_status','=','Pending')
                ->where('subscription_order.si_payment_flag','=','no')
                ->get(); 
                 $today_cart_amt=0;
                 foreach($order_listss as $orderlistss)
                 {
                    $today_cart_amt=$today_cart_amt+$orderlistss->price;
                 }
                 
                 if(!empty($coupan_dis))
                 {
                  $total_deduction_amt=($today_cart_amt-(($today_cart_amt*$coupan_dis)/100));
                 }else
                 {
                  $total_deduction_amt=$today_cart_amt;
                 }
                 
                 
                 
               // get wallet amounts  
                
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
                
                //$total_wallet=round($wallet - $total_reserve_amt,2);
                
                $total_wallet1=round($wallet - $total_reserve_amt,2);
                
                if($total_wallet1 > 0)
                {
                $total_wallet=$total_wallet1;
                }else
                {
                $total_wallet=0;
                }
                
                
                $wallet_amt=$total_wallet;
                $orders_amt=$total_deduction_amt;
                $deduction_amt=($wallet_amt-$orders_amt);
                
                $todaydate=date('d-m-Y H:i:s');
                $str_date=strtotime($todaydate);
                $si_mer_charge_ref_no=$cart_id."".$str_date;

            //Wallet amount available or not checking 
            if($deduction_amt < 0 )
              { 
                 
                $total_deduction_amt=abs($deduction_amt); 

                 
                //SI Payment 
                
                
                $post = [
                "si_sub_ref_no"=>trim($si_sub_ref_no),
                "si_mer_charge_ref_no"=>trim($si_mer_charge_ref_no),
                "si_amount"=>trim($total_deduction_amt),
                "si_currency"=>"AED",
                // "si_merchant_mid"=>"B3876F1C2146890512113ACCFEE8CAB1"
                ];
                
                // print_r($post);die;
                
                $workingKey="104713A04223AD41706E9F702C695A47";
                $datass=json_encode($post);
                $encrypted_data = $this->encrypt($datass,$workingKey);
                
                
                $ch = curl_init('https://login.ccavenue.ae/apis/servlet/DoWebTrans');
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS,"enc_request=$encrypted_data&access_code=AVUA04JE31CA43AUAC&command=chargeSI&request_type=JSON&response_type=JSON&version=1.1");
                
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
                 
                // echo "<pre>";
               
               // print_r($si_create_data);
                
                $json_details=DB::table('tbl_si_deduction_log')->insertGetId([
                'user_id'=>$user_id,
                'bank_id'=>$bank_id,
                'card_id'=>$cart_id,
                'si_mer_charge_ref_no'=>trim($si_mer_charge_ref_no),
                'amount'=>trim($total_deduction_amt),
                'payment_method'=>'SI',
                'si_sub_ref_no'=>trim($si_sub_ref_no),
                'payment_status'=>trim(@$si_create_data->si_charge_status),
                'reference_no'=>trim(@$si_create_data->reference_no),
                // 'bank_ref_no'=>trim($si_create_data->bank_ref_no),
                'receipt_no'=>trim(@$si_create_data->receipt_no),
                'json_data'=>$rcvdString,
                'created_date'=>date('Y-m-d H:i:s')
                ]);
                 
                 if( $si_create_data->si_charge_status == 0 && $si_create_data->si_error_desc != 'INSUFFICIENT_FUNDS' && empty($si_create_data->si_error_desc)) {
                
                
                   $wallet_deduction_amt=$orders_amt-$total_deduction_amt;
                   
                   if($wallet_deduction_amt > 0)
                    {
                   
                       $actual_wallet_amt=$wallet-$wallet_deduction_amt;
                        
                        if($actual_wallet_amt > 0)
                        {
                        $actual_wallet_amt=$actual_wallet_amt;
                        }else
                        {
                        $actual_wallet_amt=0;
                        }
                       
                        $json_details=DB::table('tbl_si_deduction_log')->insertGetId([
                        'user_id'=>$user_id,
                        'bank_id'=>$bank_id,
                        'card_id'=>$cart_id,
                        'si_mer_charge_ref_no'=>trim($si_mer_charge_ref_no),
                        'amount'=>trim($wallet_deduction_amt),
                        'payment_method'=>'Wallet',
                        'si_sub_ref_no'=>trim($si_sub_ref_no),
                        'payment_status'=>'',
                        'reference_no'=>'',
                        'receipt_no'=>'',
                        'json_data'=>'',
                        'created_date'=>date('Y-m-d H:i:s')
                        ]);
                        
                        
                    $update_user_wallet=DB::table('users')
                    ->where('id',$user_id)
                    ->update(['wallet'=>round($actual_wallet_amt,2)]);
                    
                    }
                    
                   
                   
                  $update_ = DB::table('subscription_order')
                    ->where('subscription_order.cart_id','=',$cart_id)
                    ->where('subscription_order.time_slot','=',$time_slots)
                    ->where('subscription_order.delivery_date','=',$today_date)
                    ->where('subscription_order.order_status','=','Pending')
                    ->update([
                    'si_payment_flag'=>'yes',
                    'si_sub_ref_no'=>trim($si_sub_ref_no),
                    'si_mer_charge_ref_no'=>trim($si_mer_charge_ref_no),
                    'reference_no'=>trim($si_create_data->reference_no),
                    'bank_ref_no'=>trim($si_create_data->bank_ref_no),
                    'deduction_amt'=>trim($total_deduction_amt),
                    'deduction_date'=>date('Y-m-d H:i:s')
                    ]);
                    
                    
                    //Sucess SMS & Mail
                    
                    $user_details=DB::table('users')
                    ->select('email','user_phone','name')
                    ->where('id','=',$user_id)
                    ->first();
                    
                    $user_name=$user_details->name;
                    
                    //SMS
                    
                    //$key="1ZvL1hbH1WAKX";
                    //$SenderId="Quickart";
                    $order_ids=$cart_id;
                    
                    
                    if($wallet_deduction_amt > 0)
                    {
                    //$message="Your payment of ".$total_deduction_amt." AED for Order ID ".$order_ids." is successful. You will receive delivery as per your chosen schedule."; 
                    $message="Your payment of ".$orders_amt." AED for Order ID #".$order_ids." is successful. You will receive delivery as per your chosen schedule. Amount deducted from your wallet is ".$wallet_deduction_amt." AED and amount deducted from your card is ".$total_deduction_amt." AED";
                    }else
                    {
                    //$message="Your payment of ".$total_deduction_amt." AED for Order ID ".$order_ids." is successful. You will receive delivery as per your chosen schedule."; 
                    $message="Your payment of ".$total_deduction_amt." AED for Order ID #".$order_ids." is successful. You will receive delivery as per your chosen schedule.Amount deducted from your card is ".$total_deduction_amt." AED";
                    }
                    
                    /*$Contacts="971".$user_details->user_phone;
                    $url="https://smsapp.smartvision.ae/api/Service/SendSMS?Key=".$key."&SenderId=".$SenderId."&Msg=".urlencode($message)."&Contacts=".$Contacts;
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $curl_scraped_page = curl_exec($ch);
                    curl_close($ch);*/
                    
                    $user_names="4587-quickart";
                    $password="Quick@12";
                    $Contacts="971".$user_details->user_phone;
                    $SenderId="Quickart";
                    $message=$message;
                    $url="http://rslr.connectbind.com/bulksms/bulksms?username=".$user_names."&password=".$password."&type=0&dlr=1&destination=".$Contacts."&source=".$SenderId."&message=".urlencode($message);
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $response = curl_exec($ch);
                    curl_close($ch);
                    
                     
                    //Notification
                    
                    $notification_title="Hey ".$user_name.", your payment is successful.";
                    if($wallet_deduction_amt > 0)
                    {
                    //$notification_text="Your payment of ".$total_deduction_amt." AED for Order ID ".$order_ids." is successful. You will receive delivery as per your chosen schedule.";
                    $notification_text="Your payment of ".$orders_amt." AED for Order ID #".$order_ids." is successful. You will receive delivery as per your chosen schedule. Amount deducted from your wallet is ".$wallet_deduction_amt." AED and amount deducted from your card is ".$total_deduction_amt." AED";
                    }else
                    {
                    //$notification_text="Your payment of ".$total_deduction_amt." AED for Order ID ".$order_ids." is successful. You will receive delivery as per your chosen schedule.";
                    $notification_text="Your payment of ".$total_deduction_amt." AED for Order ID #".$order_ids." is successful. You will receive delivery as per your chosen schedule.Amount deducted from your card is ".$total_deduction_amt." AED";
                    }
                    $date = date('d-m-Y');
                    
                    $getDevice = DB::table('users')
                    ->where('id', $user_id)
                    ->select('device_id')
                    ->first();
                    
                    $created_at = Carbon::now();
                    
                    if($getDevice){
            
                    $getFcm = DB::table('fcm')
                    ->first();
                    $getFcmKey = $getFcm->server_key;
                    $fcmUrl = 'https://fcm.googleapis.com/fcm/send';
                    $token = $getDevice->device_id;
                    
                    $notification = [
                    'title' => $notification_title,
                    'body' => $notification_text,
                    'sound' => true,
                    ];
                    
                    $extraNotificationData = ["message" => $notification];
                    
                    $fcmNotification = [
                    'to'        => $token,
                    'notification' => $notification,
                    'data' => $extraNotificationData,
                    ];
                    
                    $headers = [
                    'Authorization: key='.$getFcmKey,
                    'Content-Type: application/json'
                    ];
                    
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL,$fcmUrl);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
                    $result = curl_exec($ch);
                    curl_close($ch);
                    
                    $dater=Carbon::now();
                    $dd = DB::table('payment_notification')
                    ->insert(['user_id'=>$user_id,
                    'noti_title'=>$notification_title,
                    'noti_message'=>$notification_text,
                    'created_at'=> $dater]);
                    
                    $results = json_decode($result);
                    }
                    
                $update_payment_noti=DB::table('subscription_order')
                ->where('subscription_order.cart_id','=',$cart_id)
                ->where('subscription_order.time_slot','=',$time_slots)
                ->where('subscription_order.delivery_date','=',$today_date)
                ->where('subscription_order.order_status','=','Pending')
                ->update([
                'payment_status'=>'3',
                ]); 
                    
                    
                    
                 }
                 else
                 {
                    
                    //Failed SMS & Mail
                    
                    
                    $user_details=DB::table('users')
                    ->select('email','user_phone','name')
                    ->where('id','=',$user_id)
                    ->first();
                    
                    $user_name=$user_details->name;
                    
                    //SMS
                    
                    //$key="1ZvL1hbH1WAKX";
                    //$SenderId="Quickart";
                    $order_ids=$cart_id;
                    $message="Payment failed for Subscription ID ".$order_ids.", please make sure sufficient fund available"; 
                    /*$Contacts="971".$user_details->user_phone;
                    $url="https://smsapp.smartvision.ae/api/Service/SendSMS?Key=".$key."&SenderId=".$SenderId."&Msg=".urlencode($message)."&Contacts=".$Contacts;
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $curl_scraped_page = curl_exec($ch);
                    curl_close($ch);*/
                    
                    $user_names="4587-quickart";
                    $password="Quick@12";
                    $Contacts="971".$user_details->user_phone;
                    $SenderId="Quickart";
                    $message=$message;
                    $url="http://rslr.connectbind.com/bulksms/bulksms?username=".$user_names."&password=".$password."&type=0&dlr=1&destination=".$Contacts."&source=".$SenderId."&message=".urlencode($message);
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $response = curl_exec($ch);
                    curl_close($ch);
                    
                    
                    //Notification
                    
                    $notification_title="Hey ".$user_name.", your payment failed";
                    $notification_text="Payment failed for Subscription ID ".$order_ids.", please make sure sufficient fund available";
                    $date = date('d-m-Y');
                    
                    $getDevice = DB::table('users')
                    ->where('id', $user_id)
                    ->select('device_id')
                    ->first();
                    
                    $created_at = Carbon::now();
                    
                    if($getDevice){
            
                    $getFcm = DB::table('fcm')
                    ->first();
                    $getFcmKey = $getFcm->server_key;
                    $fcmUrl = 'https://fcm.googleapis.com/fcm/send';
                    $token = $getDevice->device_id;
                    
                    $notification = [
                    'title' => $notification_title,
                    'body' => $notification_text,
                    'sound' => true,
                    ];
                    
                    $extraNotificationData = ["message" => $notification];
                    
                    $fcmNotification = [
                    'to'        => $token,
                    'notification' => $notification,
                    'data' => $extraNotificationData,
                    ];
                    
                    $headers = [
                    'Authorization: key='.$getFcmKey,
                    'Content-Type: application/json'
                    ];
                    
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL,$fcmUrl);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
                    $result = curl_exec($ch);
                    curl_close($ch);
                    
                    $dater=Carbon::now();
                    $dd = DB::table('payment_notification')
                    ->insert(['user_id'=>$user_id,
                    'noti_title'=>$notification_title,
                    'noti_message'=>$notification_text,
                    'created_at'=> $dater]);
                    
                    $results = json_decode($result);
                    }
                   
                    $update_payment_noti=DB::table('subscription_order')
                    ->where('subscription_order.cart_id','=',$cart_id)
                    ->where('subscription_order.time_slot','=',$time_slots)
                    ->where('subscription_order.delivery_date','=',$today_date)
                    ->where('subscription_order.order_status','=','Pending')
                    ->update([
                    'payment_status'=>'3',
                    ]); 
                    
                    
                        
                 }
                
                
                
              }else
               {
                   
                // All amount deductions in wallet  for order
                
                $json_details=DB::table('tbl_si_deduction_log')->insertGetId([
                'user_id'=>$user_id,
                'bank_id'=>$bank_id,
                'card_id'=>$cart_id,
                'si_mer_charge_ref_no'=>trim($si_mer_charge_ref_no),
                'amount'=>trim($orders_amt),
                'payment_method'=>'Wallet',
                'si_sub_ref_no'=>trim($si_sub_ref_no),
                'payment_status'=>'',
                'reference_no'=>'',
                'receipt_no'=>'',
                'json_data'=>'',
                'created_date'=>date('Y-m-d H:i:s')
                ]);
                
                $deduction_after_amt=$wallet-$orders_amt;
                
                if($deduction_after_amt > 0)
                {
                $deduction_after_amt=$deduction_after_amt;
                }else
                {
                $deduction_after_amt=0;
                }
                
                $update_user_wallet=DB::table('users')
                ->where('id',$user_id)
                ->update(['wallet'=>round($deduction_after_amt,2)]);
                
                
                 $update_ = DB::table('subscription_order')
                    ->where('subscription_order.cart_id','=',$cart_id)
                    ->where('subscription_order.time_slot','=',$time_slots)
                    ->where('subscription_order.delivery_date','=',$today_date)
                    ->where('subscription_order.order_status','=','Pending')
                    ->update([
                    'si_payment_flag'=>'yes',
                    'si_sub_ref_no'=>trim($si_sub_ref_no),
                    'si_mer_charge_ref_no'=>trim($si_mer_charge_ref_no),
                    'reference_no'=>'',
                    'bank_ref_no'=>'',
                    'deduction_amt'=>'',
                    'deduction_date'=>date('Y-m-d H:i:s')
                    ]);
                    
                    
                    
                   //Sucess SMS & Mail
                    
                    $user_details=DB::table('users')
                    ->select('email','user_phone','name')
                    ->where('id','=',$user_id)
                    ->first();
                    
                    $user_name=$user_details->name;
                    
                    //SMS
                    
                    //$key="1ZvL1hbH1WAKX";
                    //$SenderId="Quickart";
                    $order_ids=$cart_id;
                    $total_deduction_amt=$orders_amt;
                    
                    //$message="Your payment of ".$total_deduction_amt." AED for Order ID ".$order_ids." is successful. You will receive delivery as per your chosen schedule."; 
                    $message="Your payment of ".$total_deduction_amt." AED for Order ID #".$order_ids." is successful. You will receive delivery as per your chosen schedule. Amount deducted from your wallet is ".$total_deduction_amt." AED";
                    
                    /*$Contacts="971".$user_details->user_phone;
                    $url="https://smsapp.smartvision.ae/api/Service/SendSMS?Key=".$key."&SenderId=".$SenderId."&Msg=".urlencode($message)."&Contacts=".$Contacts;
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $curl_scraped_page = curl_exec($ch);
                    curl_close($ch);*/
                    
                    $user_names="4587-quickart";
                    $password="Quick@12";
                    $Contacts="971".$user_details->user_phone;
                    $SenderId="Quickart";
                    $message=$message;
                    $url="http://rslr.connectbind.com/bulksms/bulksms?username=".$user_names."&password=".$password."&type=0&dlr=1&destination=".$Contacts."&source=".$SenderId."&message=".urlencode($message);
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $response = curl_exec($ch);
                    curl_close($ch);
                    
                     
                    //Notification
                    
                    $notification_title="Hey ".$user_name.", your payment is successful.";
                    //$notification_text="Your payment of ".$total_deduction_amt." AED for Order ID ".$order_ids." is successful. You will receive delivery as per your chosen schedule.";
                    $notification_text="Your payment of ".$total_deduction_amt." AED for Order ID #".$order_ids." is successful. You will receive delivery as per your chosen schedule. Amount deducted from your wallet is ".$total_deduction_amt." AED";
                    $date = date('d-m-Y');
                    
                    $getDevice = DB::table('users')
                    ->where('id', $user_id)
                    ->select('device_id')
                    ->first();
                    
                    $created_at = Carbon::now();
                    
                    if($getDevice){
            
                    $getFcm = DB::table('fcm')
                    ->first();
                    $getFcmKey = $getFcm->server_key;
                    $fcmUrl = 'https://fcm.googleapis.com/fcm/send';
                    $token = $getDevice->device_id;
                    
                    $notification = [
                    'title' => $notification_title,
                    'body' => $notification_text,
                    'sound' => true,
                    ];
                    
                    $extraNotificationData = ["message" => $notification];
                    
                    $fcmNotification = [
                    'to'        => $token,
                    'notification' => $notification,
                    'data' => $extraNotificationData,
                    ];
                    
                    $headers = [
                    'Authorization: key='.$getFcmKey,
                    'Content-Type: application/json'
                    ];
                    
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL,$fcmUrl);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
                    $result = curl_exec($ch);
                    curl_close($ch);
                    
                    $dater=Carbon::now();
                    $dd = DB::table('payment_notification')
                    ->insert(['user_id'=>$user_id,
                    'noti_title'=>$notification_title,
                    'noti_message'=>$notification_text,
                    'created_at'=> $dater]);
                    
                    $results = json_decode($result);
                    }
    
                    
                
                
                $update_payment_noti=DB::table('subscription_order')
                ->where('subscription_order.cart_id','=',$cart_id)
                ->where('subscription_order.time_slot','=',$time_slots)
                ->where('subscription_order.delivery_date','=',$today_date)
                ->where('subscription_order.order_status','=','Pending')
                ->update([
                'payment_status'=>'3',
                ]);
                
                
                
                
                
                
               } 
                
                
              }
        
          }
        
        }
        
        
     } //cron job end function
     
     
     
     
     


    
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
    
    
    
    
    public function si_noti_cron_job_eighteen(Request $request)
    {
        
        $time_slots = DB::table('tbl_time_slots')
        ->select('*')
        ->get();
        
        $current_time=date('H:i:s');
        //$current_time="00:00:00";
        $next_date=date('Y-m-d', strtotime(' +1 day'));
        foreach($time_slots as $time_slt)
        {
         $cron_start_date=$time_slt->start_date;
         $cron_end_date=$time_slt->end_date;
         $time_slots=$time_slt->time_slots;
         
        if(strtotime($current_time) >= strtotime($cron_start_date) && strtotime($current_time) <= strtotime($cron_end_date))
        {
          $order_list=DB::table('subscription_order')
            ->select('subscription_order.cart_id')
            ->join('orders','subscription_order.cart_id','=','orders.cart_id')
            ->where('subscription_order.time_slot','=',$time_slots)
            ->where('subscription_order.delivery_date','=',$next_date)
            ->where('subscription_order.si_payment_flag','=','no')
            ->where('subscription_order.order_status','=','Pending')
            ->where('subscription_order.notify_flag',1)
            ->where('orders.si_order','=','yes')
            ->groupBy('subscription_order.cart_id')
            ->get();
          
            foreach($order_list as $orderlist)
              {
                  
                $cart_id=$orderlist->cart_id;  
                
                $coupan_discount=DB::table('orders')
                ->select('amount','si_sub_ref_no','bank_id','user_id')
                ->leftjoin('coupon','orders.coupon_code','=','coupon.coupon_code')
                ->where('orders.cart_id','=',$cart_id)
                ->first();
                $coupan_dis=@$coupan_discount->amount;
                $si_sub_ref_no=@$coupan_discount->si_sub_ref_no;
                $bank_id=@$coupan_discount->bank_id;
                $user_id=@$coupan_discount->user_id;
                
                $order_listss=DB::table('subscription_order')
                ->select('cart_id', 'subscription_order.store_order_id', 'delivery_date', 'time_slot', 'order_status', 'quantity', 'varient_id', 'qty', 'price')
                ->join('store_orders','subscription_order.store_order_id','=','store_orders.store_order_id')
                ->where('subscription_order.cart_id','=',$cart_id)
                ->where('subscription_order.time_slot','=',$time_slots)
                ->where('subscription_order.delivery_date','=',$next_date)
                ->where('subscription_order.order_status','=','Pending')
                ->where('subscription_order.si_payment_flag','=','no')
                ->where('subscription_order.notify_flag',1)
                ->get(); 
                 $today_cart_amt=0;
                 foreach($order_listss as $orderlistss)
                 {
                    $today_cart_amt=$today_cart_amt+$orderlistss->price;
                 }
                 
                 if(!empty($coupan_dis))
                 {
                  $total_deduction_amt=($today_cart_amt-(($today_cart_amt*$coupan_dis)/100));
                 }else
                 {
                  $total_deduction_amt=$today_cart_amt;
                 }  
                 
                //Sucess SMS & Mail
                
                    $user_details=DB::table('users')
                    ->select('email','user_phone','name')
                    ->where('id','=',$user_id)
                    ->first();
                
                   $user_name=$user_details->name;
                
                
                    //$key="1ZvL1hbH1WAKX";
                    //$SenderId="Quickart";
                    $order_ids=$cart_id;
                    $message="Your Order ID ".$order_ids." is gettting ready, ".$total_deduction_amt." AED will be deducted from your assigned card soon"; 
                    
                    /*$Contacts="971".$user_details->user_phone;
                    $url="https://smsapp.smartvision.ae/api/Service/SendSMS?Key=".$key."&SenderId=".$SenderId."&Msg=".urlencode($message)."&Contacts=".$Contacts;
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $curl_scraped_page = curl_exec($ch);
                    curl_close($ch);*/
                    
                    $user_names="4587-quickart";
                    $password="Quick@12";
                    $Contacts="971".$user_details->user_phone;
                    $SenderId="Quickart";
                    $message=$message;
                    $url="http://rslr.connectbind.com/bulksms/bulksms?username=".$user_names."&password=".$password."&type=0&dlr=1&destination=".$Contacts."&source=".$SenderId."&message=".urlencode($message);
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $response = curl_exec($ch);
                    curl_close($ch);
                    
                     
                    //Notification
                    
                    $notification_title="Hey ".$user_name.", your amount will deduct after 18 hours";
                    $notification_text="Your Order ID ".$order_ids." is gettting ready, ".$total_deduction_amt." AED will be deducted from your assigned card soon";
                    $date = date('d-m-Y');
                    
                    $getDevice = DB::table('users')
                    ->where('id', $user_id)
                    ->select('device_id')
                    ->first();
                    
                    $created_at = Carbon::now();
                    
                    if($getDevice){
            
                    $getFcm = DB::table('fcm')
                    ->first();
                    $getFcmKey = $getFcm->server_key;
                    $fcmUrl = 'https://fcm.googleapis.com/fcm/send';
                    $token = $getDevice->device_id;
                    
                    $notification = [
                    'title' => $notification_title,
                    'body' => $notification_text,
                    'sound' => true,
                    ];
                    
                    $extraNotificationData = ["message" => $notification];
                    
                    $fcmNotification = [
                    'to'        => $token,
                    'notification' => $notification,
                    'data' => $extraNotificationData,
                    ];
                    
                    $headers = [
                    'Authorization: key='.$getFcmKey,
                    'Content-Type: application/json'
                    ];
                    
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL,$fcmUrl);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
                    $result = curl_exec($ch);
                    curl_close($ch);
                    
                    $dater=Carbon::now();
                    $dd = DB::table('payment_notification')
                    ->insert(['user_id'=>$user_id,
                    'noti_title'=>$notification_title,
                    'noti_message'=>$notification_text,
                    'created_at'=> $dater]);
                    
                    $results = json_decode($result);
                    
                    $update_ = DB::table('subscription_order')
                    ->where('subscription_order.cart_id','=',$cart_id)
                    ->where('subscription_order.time_slot','=',$time_slots)
                    ->where('subscription_order.delivery_date','=',$next_date)
                    ->update([
                    'notify_flag'=>2]);
                    
                    
                    }

                  
              }
            
         }

        }
      
         
    }
    
    

 }