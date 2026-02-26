<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\Redirect;
use DB;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Contracts\Filesystem\Filesystem;
use Mail;
use AWS;
use Session;
use Softon\Indipay\Facades\Indipay; 
use Carbon\Carbon;

use App\Traits\SendMail;
use App\Traits\SendSms;

class Payment extends BaseController
{

  use SendSms;
  use SendMail;
  use AuthorizesRequests, DispatchesJobs, ValidatesRequests;


    /**
     * Password Decryption
     *
     * @param encrypted password string
     *
     * @return String
     */

    public function _construct(){
      $this->middleware('CORS');
    }


    function pay($user_id,$amount)
    {
        $trans_id = round(microtime(true) * 1000);
        $user = DB::table('users')->where('id',$user_id)->first();
        
        $addresss = DB::table('address')
        ->where('user_id',$user_id)
        ->where('type','Home')
        ->first();
        
        $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $val = "";
        for ($i = 0; $i < 4; $i++){
        $val .= $chars[mt_rand(0, strlen($chars)-1)];
        }
        $chars2 = "0123456789";
        $val2 = "";
        for ($i = 0; $i < 2; $i++){
        $val2 .= $chars2[mt_rand(0, strlen($chars2)-1)];
        }    

        $cr  = substr(md5(microtime()),rand(0,26),2);
        $si_mer_ref_no = $val.$val2.$cr;
      
      
      $parameters = [
        'transaction_no' =>$trans_id,
        'amount' =>$amount,
        'billing_name'=>$user->name,
        'billing_email'=>$user->email,
        'billing_tel'=>$user->user_phone,
        'billing_address'=> $addresss->building_villa.",".$addresss->society,
        'billing_city'=>$addresss->city,
        'billing_country'=>'United Arab Emirates',
        'name' =>$user->name,
        'email' =>$user->email,
        'merchant_param1' => "We will verify your card by deducting a refundable AED 1",
        'merchant_param2' => $user_id,
        'customer_identifier' =>$user->user_phone,
        'order_id'=>$trans_id,
        'si_type'=>"ONDEMAND",
        'si_mer_ref_no'=>$si_mer_ref_no,
        'si_is_setup_amt'=>"N",
        'si_start_date'=>date('d-m-Y')
      ];

      $order = Indipay::prepare($parameters);
      //print_r($order);exit;
      return Indipay::process($order);
      
    }


function response(Request $request)
{
    $response = Indipay::response($request);

    $order_status=$response['order_status'];
    $payment_mode=$response['payment_mode'];
    $card_name=$response['card_name'];
    $currency=$response['currency'];
    $add_to_wallet=$response['amount'];
    $billing_country=$response['billing_country'];
    $user_id=$response['merchant_param2'];
    $tracking_id=$response['tracking_id'];
    $si_created=$response['si_created'];
    if($si_created == 'Y'){
    $si_ref_no=$response['si_ref_no'];
    }else
    {
     $si_ref_no='';  
    }


    $json_details=DB::table('tbl_si_creation_log')->insertGetId([
    'user_id'=>$user_id,
    'si_sub_ref_no'=>$si_ref_no,
    'card_name'=>$card_name,
    'json_data'=>json_encode($response),
    'created_date'=>date('Y-m-d H:i:s')
    ]);


   $date_of_recharge= carbon::now();   
   if($order_status == 'Success'){

    $user_det = DB::table('users')
    ->select('wallet','name','email','user_phone')
    ->where('id', $user_id)
    ->first();

    $amount = $user_det->wallet;
    $added = $add_to_wallet + $amount;
    
    // $wallet_amt = DB::table('users')
    // ->where('id', $user_id)
    // ->update(['wallet'=>$added]);
   
   $order_status='success';
   $insert=  DB::table('wallet_recharge_history')
         ->insert(['user_id'=>$user_id,
         'amount'=>$add_to_wallet,
         'date_of_recharge'=>$date_of_recharge,
         'recharge_status'=> $order_status,
         'payment_gateway'=>'CCAvenue']);

         //return redirect('success');

        $user_id=$user_id;
        $user_name=$user_det->name;
        $user_email=$user_det->email;
        $user_phone=$user_det->user_phone;
        $add_to_wallet=$add_to_wallet;
        //$this->rechargeMail($user_id,$user_name, $user_email,$user_phone,$add_to_wallet); 

    return Redirect::to('https://quickart.ae/admin/success/'.$si_ref_no);
}
else
{
  return Redirect::to('https://quickart.ae/admin/failed');
}

}


function success()
{
//   echo "<span style='font-size:25px;color:green;top: 30%;float: left;width: 100%;position: relative;'><center><h1>Your payment is successful. Please click on Close button to continue<h1></center></span>";
return Redirect::to('https://www.byyu.com/success');
}


function failed()
{
//   echo "<span style='font-size:25px;color:red;top: 30%;float: left;width: 100%;position: relative;'><center><h1>Your payment is failed please click on Close button to continue<h1></center></span>"; 
return Redirect::to('https://byyu.com/failed');
}

   
}