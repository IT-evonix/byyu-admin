<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Carbon\Carbon;
use App\Traits\SendMail;
use App\Traits\SendSms;
use App\Traits\SendInapp;
use App\Setting;
use Razorpay\Api\Api;
use PayPal\Api\Amount;
use PayPal\Api\Refund;
use PayPal\Api\RefundRequest;
use PayPal\Api\Sale;
use App\Models\Wallet;
use GuzzleHttp\Client;
use DateTime;
use DateTimeZone;


class OrderController extends Controller
{
   use SendMail; 
   use SendSms;
   use SendInapp;
   
  public function razorpay_order(Request $request)
    { 
    $cart_id=$request->cart_id;
	 $db= DB::table('orders')
		 ->join('users','orders.user_id','=','users.id')
         ->where('orders.cart_id',$cart_id)
		 ->first();
	 $secret =Setting::where('name', 'razorpay_secret_key')->select('value')->first(); 
	 $key_id =Setting::where('name', 'razorpay_key_id')->select('value')->first(); 	 
		$api = new Api($key_id->value, $secret->value);
		$order = $api->order->create(array('amount'=>$db->rem_price*100, 'currency'=>'INR', 'notes'=>array('userId'=> $db->id,'userName'=>$db->name,'userEmail'=>$db->email,'userContact'=>$db->user_phone,'cartId'=>$db->cart_id,'orderDate'=>$db->order_date)));
$data=array( "id" => $order->id,
    "entity" => "order",
    "amount" => $order->amount,
    "amount_paid" => 0,
    "amount_due" => $order->amount_due,
    "currency" => "INR",
    "receipt" => null,
    "offer_id" => null,
    "status" => "created",
    "attempts" => 0,
    "notes" =>array(
        "userId" => $order->notes->userId,
        "userName" => $order->notes->userName,
        "userEmail" => $order->notes->userEmail,
        "userContact" =>$order->notes->userContact,
        "cartId" => $order->notes->cartId,
        "orderDate" => $order->notes->orderDate,
      ),
    "created_at" => $order->created_at
			);
return $data;


				 }	
public function checkout(Request $request)
    { 
        $cart_id=$request->cart_id;
        $payment_method= $request->payment_method;
        $payment_status = $request->payment_status;
        $wallet = $request->wallet;
        
        $coupon_id = $request->coupon_id;
        $coupon_code = $request->coupon_code;
        $discount_amount = $request->discount_amount;
        
        $payment_id = $request->payment_id;
        $payment_gateway = $request->payment_gateway;
        
        $si_sub_ref_no=(!empty(@$request->si_sub_ref_no)) ? (@$request->si_sub_ref_no) : ('');
        $bank_id=(!empty(@$request->bank_id)) ? (@$request->bank_id) : ('');

        if($request->payment_gateway == NULL || $request->payment_method == "Wallet" || $request->payment_method == "wallet" || $request->payment_method == "WALLET"  ){
        $payment_id = "WALLETORCOD";
        $payment_gateway = "WALLETORCOD";
        }else{  
        $payment_id = $request->payment_id;
        $payment_gateway = $request->payment_gateway;
        }
        
        
        if($payment_method==NULL){
        $payment_method = 'COD'; 
        }
        
        
        $orderr = DB::table('orders')
        ->where('cart_id', $cart_id)
        ->first(); 
        $cart_id=$request->cart_id; 
        $cart =  DB::table('orders')
        ->where('cart_id', $cart_id)
        ->first();   
        $store_id = $cart->store_id;  
        
        $is_subscription = $cart->is_subscription;  
        
        
        $getD = DB::table('store')
        // ->where('id', $store_id)
        ->first();
        
        $store_n = $getD->store_name; 
        $user_id= $orderr->user_id;   
        $delivery_date = $orderr->delivery_date;
        $time_slot= $orderr->time_slot;
        
        $var= DB::table('store_orders')
        ->where('order_cart_id', $cart_id)
        ->get();
        $price2 = $orderr->rem_price;
        $ph = DB::table('users')
        ->select('name','user_phone','wallet')
        ->where('id',$user_id)
        ->first();
        $user_phone = $ph->user_phone;  
        $user_name = $ph->name;
        $rem_priceeer=0;
        
        
            foreach ($var as $h){
            $varient_id = $h->varient_id;
            $p = DB::table('store_orders')
            ->where('order_cart_id',$cart_id)
            ->where('varient_id',$varient_id)
            ->first();
            $price = $p->price;   
            $order_qty = $h->qty;
            $unit[] = $p->unit;
            $qty[]= $p->quantity;
            $p_name[] = $p->product_name."(".$p->quantity.$p->unit.")*".$order_qty;
            $prod_name = implode(',',$p_name);
            $rem_priceeer+=$price;
            }
            
            
        
        
        $charge = 0;
        $prii = $price2;
        
    if ($payment_method == 'COD' || $payment_method =='cod')
    {
        $walletamt = 0;    
        
        $payment_status="COD";
        if($wallet == 'yes' || $wallet == 'Yes' || $wallet == 'YES')
        {
         if($ph->wallet >= $prii)
         {
        
                $rem_amount = 0; 
                $walletamt = $prii; 
                $rem_wallet = $ph->wallet-$prii;
                
                if($is_subscription != '1')
                {
                $walupdate = DB::table('users')
                ->where('id',$user_id)
                ->update(['wallet'=>$rem_wallet]);
                }
                
                $payment_status="success";           
                $payment_method = "wallet";   
                $payment_id = $cart_id;
                $payment_gateway = "wallet";
                }
                else{
                $rem_amount= $prii - $ph->wallet;
                $walletamt = $ph->wallet;
                $rem_wallet = 0;
                
                if($is_subscription != '1')
                {
                $walupdate = DB::table('users')
                ->where('id',$user_id)
                ->update(['wallet'=>$rem_wallet]);
                }
                
                }
          }
        
        else{
            
            
        $rem_amount=  $prii;
        $walletamt= 0;
        }
        
       
        $oo = DB::table('orders')
        ->where('cart_id',$cart_id)
        ->update([
        'paid_by_wallet'=>$walletamt,
        'rem_price'=>$rem_amount,
        'payment_status'=>$payment_status,
        'payment_method'=>$payment_method
        ]); 
        
        $sms = DB::table('notificationby')
        ->select('sms')
        ->where('user_id',$user_id)
        ->first();
        $sms_status = $sms->sms;
        
        if($sms_status == 1){
        //$orderplacedmsg = $this->ordersuccessfull($cart_id,$prod_name,$price2,$delivery_date,$time_slot,$user_phone);
        
        
        }
                
                
                
                
                
        /////send mail
        $email = DB::table('notificationby')
        ->select('email','app')
        ->where('user_id',$user_id)
        ->first();
        $q = DB::table('users')
        ->select('email','name','device_id')
        ->where('id',$user_id)
        ->first();
        $user_email = $q->email;             
        $device_id = $q->device_id;     
        $user_name = $q->name;       
        $email_status = $email->email;       
        if($email_status == 1){
        //$codorderplaced = $this->codorderplacedMail($cart_id,$prod_name,$price2,$delivery_date,$time_slot,$user_email,$user_name);
        }
               
    
               
        ///////send notification to User//////
        if($email->app ==1){
        $codorderplaced = $this->codorderplacedinapp($cart_id,$prod_name,$price2,$delivery_date,$time_slot,$user_email,$user_name,$user_id,$device_id);
        }  
        $orderr1 = DB::table('orders')
        ->where('cart_id', $cart_id)
        ->first();   
        
        ///////send notification to store//////
        $getD = DB::table('store')
        // ->where('id', $store_id)
        ->first();
        
        $store_n = $getD->store_name; 
        if($getD){
        
        $store_phone = $getD->phone_number;
        $store_email = $getD->email;
        $orderplacedmsgstore = $this->ordersuccessfullstore($cart_id,$prod_name,$price2,$delivery_date,$time_slot,$store_phone);
        $codorderplacedstore = $this->codorderplacedMailstore($cart_id,$prod_name,$price2,$delivery_date,$time_slot,$user_email,$user_name, $store_n,$store_email);
        $codorderplacedstore = $this->codorderplacedinappstore($cart_id,$prod_name,$price2,$delivery_date,$time_slot,$user_email,$user_name,$store_n,$store_id);
        
            
        }
        
        
        if($email_status == 1){      
        $admin = DB::table('admin')
        ->first();
        $admin_email = $admin->email;
        $admin_name = $admin->name;
        //$codorderplacedadmin = $this->codorderplacedMailadmin($cart_id,$prod_name,$price2,$delivery_date,$time_slot,$user_email,$user_name,$store_n,$admin_email,$admin_name); 
        }
                               
        $delete = DB::table('store_orders')
        ->where('store_approval',$user_id)
        ->where('order_cart_id', 'incart')
        ->delete();
        
        
        $cart_status=DB::table('cart_status')
        ->insert(['pending'=>Carbon::now(),
        'cart_id'=>$cart_id]);
        $orderr1->order_id=$cart_id;
        
        $v = DB::table('store_orders')
        ->where('order_cart_id',$cart_id)
        ->get();   
        foreach($v as $vs){
        $qt = $vs->qty;
        $pr = DB::table('store_products')
        ->join('product_varient','store_products.varient_id','=','product_varient.varient_id') 
        ->join('product','product_varient.product_id','=','product.product_id')
        ->where('store_products.varient_id',$vs->varient_id)
        // ->where('store_products.store_id',$store_id)
        ->first();
        
        $stoc = DB::table('store_products')
        ->where('varient_id',$vs->varient_id)
        ->where('store_id',$store_id) 
        ->first();
        if($stoc){     
        $newstock = $stoc->stock - $qt;     
        $st = DB::table('store_products')
        ->where('varient_id',$vs->varient_id)
        // ->where('store_id',$store_id)
        ->update(['stock'=>$newstock]);
        }
        
        }
        
        
            $order_updates = DB::table('orders')
            ->where('cart_id',$cart_id)
            ->update([
            'si_sub_ref_no'=>$si_sub_ref_no,
            'bank_id'=>$bank_id,
            'si_order'=>'yes'
            ]);
            
            
            $message = array('status'=>'1', 'message'=>'Order Placed successfully', 'data'=>$orderr1 );
            return $message;   
        }
       
        else{
            
            
            
        
        $walletamt = 0;    
        $prii = $price2 + $charge;
        if($request->wallet == 'yes' || $request->wallet == 'Yes' || $request->wallet == 'YES'){
        if($ph->wallet >= $prii){
        $rem_amount = 0; 
        $walletamt = $prii; 
       $rem_wallet = $ph->wallet - $prii;
       
       if($is_subscription != '1')
        {
        $walupdate = DB::table('users')
        ->where('id',$user_id)
        ->update(['wallet'=>$rem_wallet]);
        }
        
        $payment_status="success";           
        $payment_method = "wallet";
        $payment_id =$cart_id;
        $payment_gateway = "wallet";
        
        }
        else{
        $rem_amount=  $prii-$ph->wallet;
        $walletamt = $ph->wallet;
        $rem_wallet =0;
        
        if($is_subscription != '1')
        {
        $walupdate = DB::table('users')
        ->where('id',$user_id)
        ->update(['wallet'=>$rem_wallet]);
        }
        
            
        }
        }
        else{
        $rem_amount=  $prii;
        $walletamt = 0;
        }
          
       $total_delivery = $request->total_delivery;
       if($payment_status=='success'){
           
           // by nk  
            /*if($is_subscription == 1){
                
            
            $product_duplicate_check=DB::table('store_orders')
            ->select('product_name')
            ->where('order_cart_id','=',$request->cart_id)
            ->groupBy('order_cart_id','product_name')
            ->get();
            foreach($product_duplicate_check as $productduplicatecheck)
            {
            $product_name=$productduplicatecheck->product_name;
            
            $productduplicatechecks=DB::table('store_orders')
            ->select('product_name')
            ->where('order_cart_id','=',$request->cart_id)
            ->where('product_name','=',$product_name)
            ->get();
            
            if(count($productduplicatechecks) > 1){
            $duplicate_records=count($productduplicatechecks) - 1;
            $ordelete = DB::table('store_orders')
            ->where('order_cart_id',$request->cart_id)
            ->where('product_name','=',$product_name)
            ->limit($duplicate_records)
            ->orderBy('store_order_id','DESC')
            ->delete();
            }
            }
            
                
            $store_orders = DB::table('store_orders')
            ->select('store_orders.repeat_orders','store_orders.store_order_id')
            ->where('order_cart_id',$request->cart_id)
            ->get();    

            foreach($store_orders as $storeorders)
            {
                
            $k=0;
            $repeat_orderss=explode(",",trim($storeorders->repeat_orders));
            $total_delivery_week=count($repeat_orderss)*$total_delivery;
            
            for($i=0;$i<1000;$i++)  
            {
            $date = strtotime("+".$i." day", strtotime($request->delivery_date));
            $delivery_dates=date("Y-m-d", $date);
            
            $repeat_orderss=explode(",",trim($storeorders->repeat_orders));
            for($j=0;$j<count($repeat_orderss);$j++){
            $timestamp = strtotime($delivery_dates);
            $day=date('D', $timestamp);
            $days_name=trim($repeat_orderss[$j]);
            
            if(strtolower($days_name) == strtolower($day)){
            
            
            $gttt_sub =DB::table('subscription_order')
            ->select('id')
            ->orderBy('id','DESC')
            ->first();
            @$subscription_id=@$gttt_sub->id;
            $subscription_id=@$subscription_id+1;
            
            $subscription_id = DB::table('subscription_order')
            ->insertGetId([
            'store_order_id'=>$storeorders->store_order_id,
            'cart_id'=>$request->cart_id,
            'user_id'=>$request->user_id,
            'order_id'=>$request->order_id,
            'store_id'=>$request->store_id,
            'delivery_date'=>$delivery_dates,
            'time_slot'=>$request->time_slot,
            'created_date'=> $request->order_date,
            'order_status'=>'Pending',
            // 'subscription_id'=>$subscription_id
            ]);
            
            $subcription_data = DB::table('subscription_order')
            ->where('id', $subscription_id)
            ->update(['subscription_id'=>$subscription_id]);
            
            
            
            $k++;
            }
            }
            
            if($k == $total_delivery_week)
            {
            break;
            }
            
            }//endforeach store orders
            
            }
            }
            // by nk
           */
           
           
           $store_orderss = DB::table('store_orders')
            ->select('store_orders.repeat_orders','store_orders.price')
            ->where('order_cart_id',$request->cart_id)
            ->get();
            $total_paid_price=0;
           foreach($store_orderss as $storeorderss)
           {
              $total_price=$storeorderss->price;
              $repeat_orderss=explode(",",trim($storeorderss->repeat_orders));
              $total_repeat=count($repeat_orderss);
              $total_paid_price=$total_paid_price+(($total_price*$total_repeat)*$total_delivery);
              
           }
           
            $oo = DB::table('orders')
           ->where('cart_id',$cart_id)
            ->update([
            'paid_by_wallet'=>$total_paid_price, //need to change
            'rem_price'=>$rem_amount,
            'payment_method'=>$payment_method,
            'coupon_id' => $coupon_id,
            'coupon_code' => $coupon_code,
            'coupon_discount' => $discount_amount,
            'payment_status'=>'success'
            ]); 
            
            
            //by mk
            
            $user_det = DB::table('users')
            ->select('wallet')
            ->where('id',$user_id)
            ->first();
            
            $amount = $user_det->wallet;
            $added = $discount_amount + $amount;
            
            // $wallet_amt = DB::table('users')
            // ->where('id', $user_id)
            // ->update(['wallet'=>$added]);
            
         $payments = DB::table('cart_payments')
            ->insert([
            'cart_id'=>$cart_id,
            'amount'=>$rem_amount,
            'payment_gateway'=>$payment_gateway,
            'payment_id'=>$payment_id,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now()
            ]); 
            
            $sms = DB::table('notificationby')
                       ->select('sms')
                       ->where('user_id',$user_id)
                       ->first();
            $sms_status = $sms->sms;
                if($sms_status == 1){
                /////send sms/////    
                //$codorderplaced = $this->ordersuccessfull($cart_id,$prod_name,$price2,$delivery_date,$time_slot,$user_phone);
                }
            /////send mail
            $email = DB::table('notificationby')
                   ->select('email','app')
                   ->where('user_id',$user_id)
                   ->first();
            $email_status = $email->email;
             $q = DB::table('users')
                  ->select('email','name')
                  ->where('id',$user_id)
                  ->first();
            $user_email = $q->email;     
            $user_name = $q->name;
            
             if($email_status == 1){
                     ///sending mails//    
                    // $orderplaced = $this->orderplacedMail($cart_id,$prod_name,$price2,$delivery_date,$time_slot,$user_email,$user_name);
               }

            if($email->app == 1){
                 ///////send notification to User//////
                $codorderplaced = $this->codorderplacedinapp($cart_id,$prod_name,$price2,$delivery_date,$time_slot,$user_email,$user_name,$user_id);
                } 
            $orderr1 = DB::table('orders')
           ->where('cart_id', $cart_id)
           ->first();
              ///////send notification to store//////
                $getD = DB::table('store')
                        //  ->where('id', $store_id)
                        ->first();
                $store_n = $getD->store_name;   
                
                
               
                                
            $delete = DB::table('store_orders')
                           ->where('store_approval',$user_id)
                           ->where('order_cart_id', 'incart')
                           ->delete();
    
    
            if($getD){
            
            $store_phone = $getD->phone_number;
            $store_email = $getD->email;
            $orderplacedmsgstore = $this->ordersuccessfullstore($cart_id,$prod_name,$price2,$delivery_date,$time_slot,$store_phone);
            $codorderplacedstore = $this->codorderplacedMailstore($cart_id,$prod_name,$price2,$delivery_date,$time_slot,$user_email,$user_name, $store_n,$store_email);
            $codorderplacedstore = $this->codorderplacedinappstore($cart_id,$prod_name,$price2,$delivery_date,$time_slot,$user_email,$user_name,$store_n,$store_id);
            }

            if($email_status == 1){                  
            $admin = DB::table('admin')
            ->first();
            $admin_email = $admin->email;
            $admin_name = $admin->name;
            //$codorderplacedadmin = $this->codorderplacedMailadmin($cart_id,$prod_name,$price2,$delivery_date,$time_slot,$user_email,$user_name,$store_n,$admin_email,$admin_name); 
            }     
            
             $cart_status=DB::table('cart_status')
                        ->insert(['pending'=>Carbon::now(),
                        'cart_id'=>$cart_id]);
             $orderr1->order_id=$cart_id;
             
             $v = DB::table('store_orders')
 		     ->where('order_cart_id',$cart_id)
 		     ->get();   
            
            foreach($v as $vs){
            $qt = $vs->qty;
            $pr = DB::table('store_products')
            ->join('product_varient','store_products.varient_id','=','product_varient.varient_id') 
            ->join('product','product_varient.product_id','=','product.product_id')
            ->where('store_products.varient_id',$vs->varient_id)
            // ->where('store_products.store_id',$store_id)
            ->first();
            
            $stoc = DB::table('store_products')
            ->where('varient_id',$vs->varient_id)
            // ->where('store_id',$store_id) 
            ->first();
            if($stoc){     
            $newstock = $stoc->stock - $qt;     
            $st = DB::table('store_products')
            ->where('varient_id',$vs->varient_id)
            // ->where('store_id',$store_id)
            ->update(['stock'=>$newstock]);
            }
            }
            
            
            
            $order_updates = DB::table('orders')
            ->where('cart_id',$cart_id)
            ->update([
            'si_sub_ref_no'=>$si_sub_ref_no,
            'bank_id'=>$bank_id,
            'si_order'=>'yes'
            ]);
            
            $message = array('status'=>'1', 'message'=>'Order Placed successfully', 'data'=>$orderr1 );
            return $message; 
         }
         else{
              $oo = DB::table('orders')
           ->where('cart_id',$cart_id)
            ->update([
            'paid_by_wallet'=>0,
            'rem_price'=>$rem_amount,
            'payment_method'=>NULL,
            'payment_status'=>'failed'
            ]);  
            $message = array('status'=>'0', 'message'=>'Payment Failed');
            return $message;
         }
      }
    }       
           






     
 
  public function ongoing(Request $request)
    {
      $user_id = $request->user_id;
      $ongoing = DB::table('orders')
          //  ->join('store','orders.store_id','=','store.id')
            ->join('users','orders.user_id','=','users.id')
             ->join('address','orders.address_id','=','address.address_id')
             ->leftJoin('delivery_boy', 'orders.dboy_id', '=', 'delivery_boy.dboy_id')
              ->where('orders.user_id',$user_id)
              ->where('orders.order_status', '!=', 'NULL')
              ->where('orders.payment_method', '!=', NULL)
              ->orderBy('orders.order_id', 'DESC')
               ->paginate(50);
    //dd($ongoing); 
      if(count($ongoing)>0){
      foreach($ongoing as $ongoings){
      $order = DB::table('store_orders')
            ->where('order_cart_id',$ongoings->cart_id)
            ->get();
            
    //   $order_subscription = DB::table('subscription_order')
    //         ->where('cart_id',$ongoings->cart_id)
    //         ->get();    
         $order = DB::select("SELECT `store_order_id`, `product_name`, `varient_image`, `quantity`, `unit`, `varient_id`, `qty`, (price/qty) as price, `total_mrp`, `order_cart_id`, `order_date`, `repeat_orders`, `store_approval`, `store_id`, `description`, `tx_per`, `price_without_tax`, `tx_price`, `tx_name`, `type` FROM `store_orders` WHERE order_cart_id='$ongoings->cart_id'");
       
       $ongoings->discountonmrp=$ongoings->total_products_mrp - $ongoings->price_without_delivery; 
       $ongoings->total_items=count($order);
       foreach($order as $orderssss){
           $checkstore= DB::Table('orders')
                 ->where('cart_id',$ongoings->cart_id)
                 ->first();
           $getrating = DB::table('product_rating')
                          ->where('varient_id',$orderssss->varient_id)
                          ->where('user_id',$user_id)
                        //   ->where('store_id',$checkstore->store_id)
                          ->first(); 
                   if($getrating) {
                      
                    $orderssss->rating=$getrating->rating; 
                     $orderssss->rating_description=$getrating->description;
                 } 
                 else{
                      $orderssss->rating=NULL; 
                     $orderssss->rating_description=NULL;
                 }     
         
       }           
        
        
        $ordersss = DB::table('store_orders')
        ->where('order_cart_id',$ongoings->cart_id)
        ->get();
        $total_price=0;
        foreach($ordersss as $stores)
        {
        $repeat_orderss=explode(",",trim($stores->repeat_orders));
        $total_delivery_week=count($repeat_orderss)*$ongoings->total_delivery;
        $total_price=$total_price+($stores->price*$total_delivery_week);
        }
            
        if($ongoings->si_order == 'no'){
        $payment_method='Wallet';  
        }else
        {
          $payment_method="Card Payment";
        }
        
        
      $orders_data=array();
       foreach($order as $order_ss)
       {
        $date_today=date('Y-m-d');   
        $subscription_order_o = DB::table('subscription_order')
        ->where('store_order_id',$order_ss->store_order_id)
        ->where('delivery_date','>=',$date_today)
        ->where('order_status','Pending')
        ->first();
        $next_delivery_date=@$subscription_order_o->delivery_date;
        if(!empty($next_delivery_date)){
        $order_status_delivery="Active";
        }else
        {
            $subscription_order_completed = DB::table('subscription_order')
            ->where('store_order_id',$order_ss->store_order_id)
            ->where('order_status','Completed')
            ->get();
            $subscription_order_pending = DB::table('subscription_order')
            ->where('store_order_id',$order_ss->store_order_id)
            ->where('order_status','Pending')
            ->get();
            if(count($subscription_order_completed) > 0 || count($subscription_order_pending) > 0)
            {
            $order_status_delivery="Completed";
            }else
            {
            $order_status_delivery="Cancelled";   
            }
        }
        
        $order_status_delivery=$ongoings->order_status;
        
            $dataasss=DB::table('product_varient')
            ->select('*')
            ->join('product','product.product_id','=','product_varient.product_id')
            ->where('product_varient.varient_id','=',$order_ss->varient_id)
            ->first();
          
                // Get the client's IP address from the request object
                $ipAddress = $request->ip();
                // Make a GET request to the ip-api.com API to get timezone information
                $client = new Client();
                $response = $client->get("http://ip-api.com/json/{$ipAddress}");
                
                // Check if the request was successful
                if($response->getStatusCode() == 200){
                $data_ss = json_decode($response->getBody());
                $timezone = $data_ss->timezone;
                }else
                {
                $timezone="";   
                }

                $OrderDate=$order_ss->order_date;
                $date = new DateTime($OrderDate);
                $date->setTimezone(new DateTimeZone($timezone)); 
                $OrderDates=$date->format('Y-m-d H:i:s');

          
          
          
          
          $orders_data[]=array(
                "store_order_id"=>$order_ss->store_order_id,
                "product_name"=>$order_ss->product_name,
                "varient_image"=>$order_ss->varient_image,
                "thumbnail"=>@$dataasss->thumbnail,
                "quantity"=>$order_ss->quantity,
                "unit"=>$order_ss->unit,
                "varient_id"=>$order_ss->varient_id,
                "qty"=>$order_ss->qty,
                "price"=>$order_ss->price,
                "total_mrp"=>$order_ss->total_mrp,
                "order_cart_id"=>$order_ss->order_cart_id,
                "order_date"=>$order_ss->order_date,
                "timezone_order_date"=>$OrderDates,
                "repeat_orders"=>$order_ss->repeat_orders,
                "store_approval"=>$order_ss->store_approval,
                "store_id"=>$order_ss->store_id,
                "description"=>$order_ss->description,
                "tx_per"=>$order_ss->tx_per,
                "price_without_tax"=>$order_ss->price_without_tax,
                "tx_price"=>$order_ss->tx_price,
                "tx_name"=>$order_ss->tx_name,
                "type"=>$order_ss->type,
                "rating"=>$order_ss->rating,
                "rating_description"=>$order_ss->rating_description,
                "next_delivery_date"=>$next_delivery_date,
                "order_status_delivery"=>$order_status_delivery,
                
              ); 
       }
        
        
        
        
        
            
        $data[]=array(
            'user_name'=>$ongoings->receiver_name,
            'to_name'=>$ongoings->to_name,
            'delivery_address'=>$ongoings->house_no.','.$ongoings->society.','.$ongoings->city.','.$ongoings->landmark.','.$ongoings->state,
            //'store_name'=>$ongoings->store_name,
           // 'store_owner'=>$ongoings->employee_name, 
          //  'store_phone'=>$ongoings->phone_number, 
          //  'store_email'=>$ongoings->email, 
           // 'store_address'=>$ongoings->address ,
            'order_status'=>$ongoings->order_status, 
            'delivery_date'=>$ongoings->delivery_date, 
            'time_slot'=>$ongoings->time_slot,
            // 'payment_method'=>$ongoings->payment_method,
            'payment_method'=>$payment_method,
            'payment_status'=>$ongoings->payment_status,
            'paid_by_wallet'=>$ongoings->paid_by_wallet, 
            'cart_id'=>$ongoings->cart_id ,
            //'total_price'=>($ongoings->total_price),
            'total_price'=>round($total_price,2),
            'delivery_charge'=>$ongoings->delivery_charge,
            'rem_price'=>$ongoings->rem_price,
            'coupon_discount'=>$ongoings->coupon_discount,
            'dboy_name'=>$ongoings->boy_name,
            'dboy_phone'=>$ongoings->boy_phone,
            'price_without_delivery'=>round($total_price,2),
            'avg_tax_per'=>$ongoings->avg_tax_per,
            'total_tax_price'=>$ongoings->total_tax_price,
            'user_id'=>$ongoings->user_id,
            'total_products_mrp'=>round($total_price,2),
            'discountonmrp'=> $ongoings->discountonmrp,
            'cancelling_reason'=>$ongoings->cancelling_reason,
            'order_date'=>$ongoings->order_date,
            'dboy_id'=>$ongoings->dboy_id,
            'user_signature'=>$ongoings->user_signature,
            'coupon_id'=>$ongoings->coupon_id,
            'dboy_incentive'=>$ongoings->dboy_incentive,
            'total_items'=>$ongoings->total_items,
            'is_subscription'=>$ongoings->is_subscription,
            'total_delivery'=>$ongoings->total_delivery,
            'repeat_orders'=>$ongoings->repeat_orders,
            'si_sub_ref_no'=>$ongoings->si_sub_ref_no,
            'si_order'=>$ongoings->si_order,
            'bank_id'=>$ongoings->bank_id,
            'group_cart_id'=>$ongoings->group_cart_id,
            'data'=>$orders_data); 
        }
        $message = array('status'=>'1', 'message'=>'My All orders', 'data'=>$data);
            return $message;
        }
        else{
            $message = array('status'=>'1', 'message'=>'No Orders Yet' , 'data'=>[]);
            return $message;
        }
                  
                  
  }     
  
  
   public function pen_con_out(Request $request)
    {
      $user_id = $request->user_id;
      
      $ongoing = DB::table('orders')
            ->join('store','orders.store_id','=','store.id')
            ->join('users','orders.user_id','=','users.id')
             ->join('address','orders.address_id','=','address.address_id')
             ->leftJoin('delivery_boy', 'orders.dboy_id', '=', 'delivery_boy.dboy_id')
              ->where('orders.user_id',$user_id)
              ->where('orders.order_status', '!=', 'NULL')
              ->where('orders.order_status', '!=', 'Cancelled')
              ->where('orders.order_status', '!=', 'Completed')
              ->where('orders.order_status', '!=', 'cancelled')
              ->where('orders.order_status', '!=', 'completed')
              ->where('orders.payment_method', '!=', NULL)
              ->orderBy('orders.order_id', 'DESC')
               ->paginate(10);
      
      if(count($ongoing)>0){
      foreach($ongoing as $ongoings){
      $order = DB::table('store_orders')
            ->where('order_cart_id',$ongoings->cart_id)
            ->get();
       $ongoings->discountonmrp=$ongoings->total_products_mrp - $ongoings->price_without_delivery; 
       $ongoings->total_items=count($order);
       foreach($order as $orderssss){
           $checkstore= DB::Table('orders')
                 ->where('cart_id',$ongoings->cart_id)
                 ->first();
           $getrating = DB::table('product_rating')
                          ->where('varient_id',$orderssss->varient_id)
                          ->where('user_id',$user_id)
                        //   ->where('store_id',$checkstore->store_id)
                          ->first(); 
                   if($getrating) {
                      
                    $orderssss->rating=$getrating->rating; 
                     $orderssss->rating_description=$getrating->description;
                 } 
                 else{
                      $orderssss->rating=NULL; 
                     $orderssss->rating_description=NULL;
                 }     
         $orderssss->cart_qty = $orderssss->qty;
         $orddet[]=$orderssss;
       }           
        
        $data[]=array('user_name'=>$ongoings->receiver_name,'to_name'=>$ongoings->to_name,'delivery_address'=>$ongoings->house_no.','.$ongoings->society.','.$ongoings->city.','.$ongoings->landmark.','.$ongoings->state,'store_name'=>$ongoings->store_name,'store_owner'=>$ongoings->employee_name, 'store_phone'=>$ongoings->phone_number, 'store_email'=>$ongoings->email, 'store_address'=>$ongoings->address ,'order_status'=>$ongoings->order_status, 'delivery_date'=>$ongoings->delivery_date, 'time_slot'=>$ongoings->time_slot,'payment_method'=>$ongoings->payment_method,'payment_status'=>$ongoings->payment_status,'paid_by_wallet'=>$ongoings->paid_by_wallet, 'cart_id'=>$ongoings->cart_id ,'total_price'=>$ongoings->total_price,'delivery_charge'=>$ongoings->delivery_charge,'rem_price'=>$ongoings->rem_price,'coupon_discount'=>$ongoings->coupon_discount,'dboy_name'=>$ongoings->boy_name,'dboy_phone'=>$ongoings->boy_phone,'price_without_delivery'=>$ongoings->price_without_delivery,'avg_tax_per'=>$ongoings->avg_tax_per,'total_tax_price'=>$ongoings->total_tax_price,'user_id'=>$ongoings->user_id,'total_products_mrp'=>$ongoings->total_products_mrp,'discountonmrp'=> $ongoings->discountonmrp,'cancelling_reason'=>$ongoings->cancelling_reason,'order_date'=>$ongoings->order_date,'dboy_id'=>$ongoings->dboy_id,'user_signature'=>$ongoings->user_signature,'coupon_id'=>$ongoings->coupon_id,'dboy_incentive'=>$ongoings->dboy_incentive,'total_items'=>$ongoings->total_items,'data'=>$order); 
        }
        $message = array('status'=>'1', 'message'=>'My All orders', 'data'=>$data);
            return $message;
        }
        else{
            $message = array('status'=>'1', 'message'=>'No Orders Yet' , 'data'=>[]);
            return $message;
        }
                   
                  
  }     
 
  
  public function cancel_for(Request $request)
    { 
   $cancelfor = DB::table('cancel_for')
                  ->get();
      
       if($cancelfor){
            $message = array('status'=>'1', 'message'=>'Cancelling reason list', 'data'=>$cancelfor);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'no list found', 'data'=>[]);
            return $message;
        }
  }
  
  
  public function delete_order(Request $request)
  {
      $cart_id = $request->cart_id;
       $user = DB::table('orders')
              ->where('cart_id',$cart_id)
              ->first();
              
        if($user->order_status == 'Completed' || $user->order_status == 'completed' || $user->order_status == 'COMPLETED'){
            
              $message = array('status'=>'0', 'message'=>'You can not cancel this order as this order has been completed');
              return $message;
            
        }else{      
        
        $date_of_recharge= carbon::now();  
        $var= DB::table('store_orders')
        ->where('order_cart_id', $cart_id)
        ->get();
        $store_id =$user->store_id; 
        $price2=0;
        
        $ph = DB::table('users')
                  ->select('user_phone','wallet','name','id')
                  ->where('id',$user->user_id)
                  ->first();
        $user_id = $ph->id;          
        $user_phone = $ph->user_phone;   
        $user_name = $ph->name;
        foreach ($var as $h){
        $varient_id = $h->varient_id;
        $p = DB::table('store_products')
            ->join('product_varient','store_products.varient_id','=','product_varient.varient_id') 
            ->join('product','product_varient.product_id','=','product.product_id')
           ->where('product_varient.varient_id',$varient_id)
        //   ->where('store_products.store_id',$store_id)
           ->first();
        $price = $p->price;   
        $order_qty = $h->qty;
        $price2+= $price*$order_qty;
        $unit[] = $p->unit;
        $qty[]= $p->quantity;
        $p_name[] = $p->product_name."(".$p->quantity.$p->unit.")*".$order_qty;
        $prod_name = implode(',',$p_name);
        }  
        
        $c_pmnt = DB::table('cart_payments')
        ->where('cart_id',$cart_id)
        ->first();      
        $user_id1 = $user->user_id;
        $userwa1 = DB::table('users')
        ->where('id',$user_id1)
        ->first();
        $reason = $request->reason;
        
        if($reason ==NULL){
        $message = array('status'=>'0', 'message'=>'Select a Cancelling Reason First');
        return $message;
        }
        $order_status = 'Cancelled';
        $updated_at = Carbon::now();
        $order = DB::table('orders')
        ->where('cart_id', $cart_id)
        ->update([
        'cancelling_reason'=>$reason,
        'order_status'=>$order_status,
        'updated_at'=>$updated_at]);
      
        if($order){
        $cart_status=DB::table('cart_status')
        ->where('cart_id',$cart_id)
        ->first();
        if($cart_status){             
        $cart_status=DB::table('cart_status')
        ->where('cart_id',$cart_id)
        ->update(['cancelled'=>Carbon::now()]);
        }  
        
                if($user->payment_method == 'COD' || $user->payment_method == 'Cod' || $user->payment_method == 'cod'){
                $newbal1 = $userwa1->wallet + $user->paid_by_wallet;  
                $userwalletupdate = DB::table('users')
                ->where('id',$user_id1)
                ->update(['wallet'=>$newbal1]);  
                
                if($user->paid_by_wallet >0){  
                $his = DB::table('wallet_recharge_history')
                ->insert(['user_id'=>$user_id,
                'amount'=>$user->paid_by_wallet,
                'date_of_recharge'=>$date_of_recharge,
                'recharge_status'=> 'refunded',
                'payment_gateway'=>"Order ID (".$cart_id." )"]);
                }               
                }
                elseif($user->payment_method == 'Wallet' || $user->payment_method == 'wallet' || $user->payment_method == 'WALLET'){
                $newbal1 = $userwa1->wallet + $user->paid_by_wallet;  
                $userwalletupdate = DB::table('users')
                ->where('id',$user_id1)
                ->update(['wallet'=>$newbal1]);  
                if($user->paid_by_wallet >0){  
                $his = DB::table('wallet_recharge_history')
                ->insert(['user_id'=>$user_id,
                'amount'=>$user->paid_by_wallet,
                'date_of_recharge'=>$date_of_recharge,
                'recharge_status'=> 'refunded',
                'payment_gateway'=>"Order ID (".$cart_id." )"]);
                }            
                }
                else{
                
                if($user->payment_status=='success' && $c_pmnt && $c_pmnt->payment_gateway != NULL){
                
                if($c_pmnt->payment_gateway == "sslcommerz" || $c_pmnt->payment_gateway == "Sslcommerz" || $c_pmnt->payment_gateway == "SSLCOMMERZ"){
                $newbal1 = $userwa1->wallet + $user->paid_by_wallet;  
                $userwalletupdate = DB::table('users')
                ->where('id',$user_id1)
                ->update(['wallet'=>$newbal1]); 
                if($user->paid_by_wallet >0){  
                $his = DB::table('wallet_recharge_history')
                ->insert(['user_id'=>$user_id,
                'amount'=>$user->paid_by_wallet,
                'date_of_recharge'=>$date_of_recharge,
                'recharge_status'=> 'refunded',
                'payment_gateway'=>"Order ID (".$cart_id." )"]);
                }            
                
                }elseif($c_pmnt->payment_gateway == "stripe" || $c_pmnt->payment_gateway == "Stripe" || $c_pmnt->payment_gateway == "STRIPE"){
                $stripe_secret =Setting::where('name', 'stripe_secret_key')->select('value')->first(); 
                $stripe_publishable_key =Setting::where('name', 'stripe_publishable_key')->select('value')->first(); 
                $stripe = new \Stripe\StripeClient(
                $stripe_secret->value
                );
                $stripe->refunds->create([
                'charge' => $c_pmnt->payment_id,
                ]);
                $newbal1 = $userwa1->wallet + $user->paid_by_wallet;  
                $userwalletupdate = DB::table('users')
                ->where('id',$user_id1)
                ->update(['wallet'=>$newbal1]);  
                if($user->paid_by_wallet >0){  
                $his = DB::table('wallet_recharge_history')
                ->insert(['user_id'=>$user_id,
                'amount'=>$user->paid_by_wallet,
                'date_of_recharge'=>$date_of_recharge,
                'recharge_status'=> 'refunded',
                'payment_gateway'=>"Order ID (".$cart_id." )"]);
                }            
                
                }elseif($c_pmnt->payment_gateway == "paystack" || $c_pmnt->payment_gateway == "Paystack" || $c_pmnt->payment_gateway == "PAYSTACK"){
                $paystack_public_key =Setting::where('name', 'paystack_public_key')->select('value')->first(); 
                $paystack_secret_key =Setting::where('name', 'paystack_secret_key')->select('value')->first(); 
                
                $url = "https://api.paystack.co/refund";
                $fields = [
                'transaction' =>  $c_pmnt->payment_id
                ];
                $fields_string = http_build_query($fields);
                $ch = curl_init();
                curl_setopt($ch,CURLOPT_URL, $url);
                curl_setopt($ch,CURLOPT_POST, true);
                curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);
                curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                "Authorization: Bearer ".$paystack_secret_key,
                "Cache-Control: no-cache",
                ));
                
                curl_setopt($ch,CURLOPT_RETURNTRANSFER, true); 
                $result = curl_exec($ch);
                $newbal1 = $userwa1->wallet + $user->paid_by_wallet;  
                $userwalletupdate = DB::table('users')
                ->where('id',$user_id1)
                ->update(['wallet'=>$newbal1]);  
                if($user->paid_by_wallet >0){  
                $his = DB::table('wallet_recharge_history')
                ->insert(['user_id'=>$user_id,
                'amount'=>$user->paid_by_wallet,
                'date_of_recharge'=>$date_of_recharge,
                'recharge_status'=> 'refunded',
                'payment_gateway'=>"Order ID (".$cart_id." )"]);
                }            
                
                }else{
                
                $newbal1 = $userwa1->wallet + $user->paid_by_wallet + $user->rem_price; 
                $userwalletupdate = DB::table('users')
                ->where('id',$user_id1)
                ->update(['wallet'=>$newbal1]);  
                
                
                $his = DB::table('wallet_recharge_history')
                ->insert(['user_id'=>$user_id,
                'amount'=>$user->paid_by_wallet+$user->rem_price,
                'date_of_recharge'=>$date_of_recharge,
                'recharge_status'=> 'refunded',
                'payment_gateway'=>"Order ID (".$cart_id." )"]);
                
                }
                }
                else{
                $newbal1 = $userwa1->wallet+$user->paid_by_wallet;   
                $userwalletupdate = DB::table('users')
                ->where('id',$user_id1)
                ->update(['wallet'=>$newbal1]);  
                
                if($user->paid_by_wallet >0){  
                $his = DB::table('wallet_recharge_history')
                ->insert(['user_id'=>$user_id,
                'amount'=>$user->paid_by_wallet,
                'date_of_recharge'=>$date_of_recharge,
                'recharge_status'=> 'refunded',
                'payment_gateway'=>"Order ID (".$cart_id." )"]);
                }           
                }
                }      
             
              $sms = DB::table('notificationby')
                       ->select('sms')
                       ->where('user_id',$user_id1)
                       ->first();
                       
                       
                $orders_s=DB::table('orders')
                ->where('cart_id',$cart_id)
                ->first(); 
                if($orders_s->is_subscription == '1')
                {
                $pending_orders = DB::table('subscription_order')
                ->where('cart_id',$cart_id)
                ->where('order_status','!=','Pause')
                ->where('order_status','!=','Completed')
                ->get();  
                $total_delivery=count($pending_orders); 
                }else
                {
                $total_delivery=1;  
                }
                         
            $price32=$total_delivery*$price2;         
            $sms_status = $sms->sms;
            $user_phone = $userwa1->user_phone;
            $user_name = $userwa1->name;
            $device_id = $userwa1->device_id;
            $user_email = $userwa1->email;
            $store = DB::table('store')
                //   ->where('id', $user->store_id)
                   ->first();
                if($sms_status == 1){
                    //$ordercancelled = $this->ordercancelled($cart_id,$user_phone,$user_name,$prod_name, $price32);
                 }
                 
                
                    
                      /////send mail
            $email = DB::table('notificationby')
                   ->select('email','app')
                   ->where('user_id',$user_id1)
                   ->first();
             $q = DB::table('users')
                  ->select('email','name','device_id')
                  ->where('id',$user_id)
                  ->first();
            $user_email = $q->email;             
            $device_id = $q->device_id;     
            $user_name = $q->name;       
            $email_status = $email->email;       
           
            if($email_status == 1){
            //$codordercancel = $this->ordercancelMail($cart_id,$user_phone,$user_name,$user_email,$prod_name, $price32);
            }
  
          
           if($store){
                   $store_phone = $store->phone_number;
                   $store_email = $store->email;
                   $store_n = $store->store_name;
                 //  $ordercancelledstore = $this->ordercancelledstore($cart_id,$user_phone,$store_phone,$user_name,$prod_name, $price32);
                  // $codorderplacedstore = $this->ordercancelMailstore($cart_id,$user_phone,$user_name,$store_email,$store_n,$prod_name, $price32);
                 }
                 
            $admin = DB::table('admin')
            ->first();
            $admin_email = $admin->email;
            $admin_name = $admin->name;
            //$codorderplacedadmin = $this->ordercancelMailadmin($cart_id,$user_phone,$user_name,$admin_email,$admin_name,$prod_name, $price32);     
            $v = DB::table('store_orders')
            ->where('order_cart_id',$cart_id)
            ->get();   
 		 foreach($v as $vs){
                $qt = $vs->qty;
               $pr = DB::table('store_products')
            ->join('product_varient','store_products.varient_id','=','product_varient.varient_id') 
            ->join('product','product_varient.product_id','=','product.product_id')
           ->where('store_products.varient_id',$vs->varient_id)
        //   ->where('store_products.store_id',$user->store_id)
           ->first();
           
            $stoc = DB::table('store_products')
                    ->where('varient_id',$vs->varient_id)
                    // ->where('store_id',$store_id) 
                    ->first();
              if($stoc){     
                $newstock = $stoc->stock + $qt;     
                $st = DB::table('store_products')
                    ->where('varient_id',$vs->varient_id)
                    // ->where('store_id',$user->store_id)
                    ->update(['stock'=>$newstock]);
              }
           
             }
            $message = array('status'=>'1', 'message'=>'order cancelled', 'data'=>$order);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'something went wrong');
            return $message;
        }
        }
      
  }   
  
  
  
  
    public function whatsnew(Request $request){
        $current = Carbon::now(); 
       $store_id = $request->store_id;
         $filter1 = $request->byname;
    $price1 = DB::table('store_products')
                ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                ->Leftjoin ('store_orders', 'store_products.varient_id', '=', 'store_orders.varient_id') 
                ->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id') 
                ->Leftjoin ('orders', 'store_orders.order_cart_id', '=', 'orders.cart_id')
                ->Leftjoin ('deal_product', 'product_varient.varient_id', '=', 'deal_product.varient_id')
                  ->select('store_products.price','store_products.stock')
                  ->groupBy('store_products.price','store_products.stock')
                //   ->where('store_products.store_id', $store_id)
                  ->where('deal_product.deal_price', NULL)
                  ->where('store_products.price','!=',NULL)
                  ->where('product.hide',0)
                  ->orderBy('store_products.price','desc')
                  ->first();
    
    if($price1){
    $price = $price1->price;
    }else{
            $message = array('status'=>'0', 'message'=>'Products not found');
            return $message;
        }  
    
    $min_rating= $request->min_rating;
    if($min_rating == NULL){
      $min_rating=0;  
    }
    $max_rating= $request->max_rating;
    if($max_rating == NULL){
        $max_rating =5;
    }
     $min_price= $request->min_price;
     if($min_price == NULL){
      $min_price=0;  
    }
    $max_price= $request->max_price;
    if($max_price == NULL){
      $max_price=$price;  
    }
    $stock = $request->stock;
    if($stock == 'out'){
        $stock="<";
        $by=1;
       
    }elseif($stock == 'all' || $stock == NULL){
         $stock="!=";
         $by=NULL;
    }else{
      $stock=">"; 
      $by=0;
    }    
      $min_discount= $request->min_discount;
     if($min_discount == NULL){
      $min_discount=0;  
    }
    $max_discount= $request->max_discount;
       if($max_discount == NULL){
      $max_discount=100;  
    }
	if($filter1 != NULL){
       $news = DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                  ->Leftjoin ('store_orders', 'store_products.varient_id', '=', 'store_orders.varient_id') 
                  ->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id') 
                  ->Leftjoin ('orders', 'store_orders.order_cart_id', '=', 'orders.cart_id')
                  ->Leftjoin ('deal_product', 'product_varient.varient_id', '=', 'deal_product.varient_id')
                  ->select('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type',DB::raw('count(store_orders.varient_id) as count'),DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'))
                  ->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating')
                //   ->where('store_products.store_id', $store_id)
                  ->where('deal_product.deal_price', NULL)
                  ->where('store_products.price','!=',NULL)
                  ->where('product.hide',0)
                  ->whereBetween('store_products.price',[$min_price, $max_price])
                   ->havingBetween('avgrating',[$min_rating, $max_rating])
                  ->havingBetween('discountper',[$min_discount, $max_discount])
                  ->where('store_products.stock',$stock,$by)
                  ->orderBy('product.product_name',$filter1)
                  ->orderBy('count','desc')
                  ->paginate(30);
    }else{
       $news = DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                  ->Leftjoin('store_orders', 'store_products.varient_id', '=', 'store_orders.varient_id') 
                  ->Leftjoin('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id') 
                  ->Leftjoin('orders', 'store_orders.order_cart_id', '=', 'orders.cart_id')
                  ->Leftjoin('deal_product', 'product_varient.varient_id', '=', 'deal_product.varient_id')
                  ->select('store_products.store_id','store_products.stock','store_products.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type',DB::raw('count(store_orders.varient_id) as count'),DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'))
                  ->groupBy('store_products.store_id','store_products.stock','store_products.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating')
                //   ->where('store_products.store_id', $store_id)
                  ->where('deal_product.deal_price', NULL)
                  ->where('store_products.price','!=',NULL)
                  ->where('product.hide',0)
                  ->where('product.cat_id',37) //added by swapnil
                  ->whereBetween('store_products.price',[$min_price, $max_price])
                  ->havingBetween('avgrating',[$min_rating, $max_rating])
                  ->havingBetween('discountper',[$min_discount, $max_discount])
                  ->where('store_products.stock',$stock,$by)
                  ->orderBy('product.product_name','ASC')
                  ->paginate(30);
          }
     
            $prodsd = $news->unique('product_id'); 
        
        
         $new = NULL;
        foreach($prodsd as $store)
        {
           
                $new[] = $store; 
            
        }      
     if($new != NULL){
            $result =array();
            $j = 0;
            $k= 0;
            $l=0;
            $m=0;
            foreach ($new as $prods) {
                
            $a=0;
                $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
           ->where('varient_id',$prods->varient_id)
        //   ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
           ->where('deal_product.valid_to','>',$d->toDateString())
           ->first();  
           
           if($deal){
              $prods->price= round($deal->deal_price,2);
              
           }else{
               $sp = DB::table('store_products')
           ->where('varient_id',$prods->varient_id)
        //   ->where('store_id',$store_id)
           ->first();   
               $prods->price= round($sp->price,2);
            
           } 
                
              if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$prods->varient_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                $cart = DB::table('store_orders')
                          ->where('varient_id',$prods->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                        //   ->where('store_id',$store_id)
                          ->first(); 
               
                          
                 if($wishlist) {
                   $prods->isFavourite='true';  
                 } 
                 else{
                    $prods->isFavourite='false'; 
                 }
                 if($cart) {
                    $prods->cart_qty=$cart->qty;  
                 } 
                 else{
                    $prods->cart_qty=0; 
                 }
                 
                }else{
                $prods->isFavourite='false'; 
                 $prods->cart_qty=0;
                }
                 $getrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $prods->avgrating=round($rating,2); 
                    $prods->countrating=$countrating;
                 } 
                 else{
                     $prods->avgrating=0; 
                    $prods->countrating=0;
                 }         
                 
                if($prods->mrp != 0){
                $discountper=100-(($prods->price*100)/$prods->mrp);
                //$prods->discountper=round($discountper,2);
                $prods->discountper=round($discountper,0);
                }else{
                   $prods->discountper=0;   
                }
                $prods->maxprice=$price;
                array_push($result, $prods);
                 $c = array($prods->product_id);
                    $app1 =DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                 ->Leftjoin('deal_product','product_varient.varient_id','=','deal_product.varient_id')
                         ->select('store_products.store_id','store_products.stock','product_varient.varient_id', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','deal_product.deal_price', 'deal_product.valid_from', 'deal_product.valid_to')
                        //  ->where('store_products.store_id', $store_id)
                        ->whereIn('product_varient.product_id', $c)
                        ->where('store_products.price','!=',NULL)
                         ->where('product_varient.approved',1)
                         ->get();
                         
                      foreach($app1 as $aa){   
            
		      $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
           ->where('varient_id',$aa->varient_id)
        //   ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
           ->where('deal_product.valid_to','>',$d->toDateString())
           ->first();  
           
           if($deal){
              $app1[$a]->price= round($deal->deal_price,2);
              
           }else{
               $sp = DB::table('store_products')
           ->where('varient_id',$aa->varient_id)
        //   ->where('store_id',$store_id)
           ->first();   
               $app1[$a]->price= round($sp->price,2);
            
           }
              if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$aa->varient_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                $cart = DB::table('store_orders')
                          ->where('varient_id',$aa->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                        //   ->where('store_id',$store_id)
                          ->first(); 
               
                          
                 if($wishlist) {
                    $app1[$a]->isFavourite='true';  
                 } 
                 else{
                    $app1[$a]->isFavourite='false'; 
                 }
                 if($cart) {
                    $app1[$a]->cart_qty=$cart->qty;  
                 } 
                 else{
                    $app1[$a]->cart_qty=0; 
                 }
                 
                }else{
                 $app1[$a]->isFavourite='false'; 
                  $app1[$a]->cart_qty=0;
                }
                
                 $getrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $app1[$a]->avgrating=round($rating,2); 
                    $app1[$a]->countrating=$countrating;
                 } 
                 else{
                     $app1[$a]->avgrating=0; 
                    $app1[$a]->countrating=0;
                 }         
                 
              if($aa->mrp != 0){
               $discountper=100-(($aa->price*100)/$aa->mrp);
               //$app1[$a]->discountper=round($discountper,2);
               $app1[$a]->discountper=round($discountper,0);
                }else{
                    $app1[$a]->discountper=0;   
                }
                $app1[$a]->maxprice=$price;
            $a++;
            }  
                 $result[$k]->varients = $app1;
                 $k++;
                    $l++; 
                $app = json_decode($prods->product_id);
                $apps = array($app);
                $images = DB::table('product_images')
                ->select('image')
                 ->whereIn('product_id', $apps)
                 ->get();
                if(count($images)>0){
                    $result[$m]->images = $images;
                    $m++; 
                }else{
                    $images = DB::table('product')
                 ->select('product_image as image')    
                 ->whereIn('product_id', $apps)
                 ->get();
                 
                  $result[$m]->images = $images;
                    $m++; 
                    
                }
                $tag = DB::table('tags')
                 ->whereIn('product_id', $apps)
                ->get();
                $result[$j]->tags = $tag;  
                $j++;
               
             
            }

            $message = array('status'=>'1', 'message'=>'New in Store', 'data'=>$new);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'nothing in new');
            return $message;
        }      
           
                  
         
        

  }    
  
  

  

  
  
   public function completed_orders(Request $request)
    {
      $user_id = $request->user_id;
      
      
      $ongoing = DB::table('orders')
            ->join('store','orders.store_id','=','store.id')
            ->join('users','orders.user_id','=','users.id')
             ->join('address','orders.address_id','=','address.address_id')
             ->leftJoin('delivery_boy', 'orders.dboy_id', '=', 'delivery_boy.dboy_id')
              ->where('orders.user_id',$user_id)
              ->where('orders.order_status', '!=', 'NULL')
              ->where('orders.payment_method', '!=', NULL)
               ->where('orders.order_status', 'Completed')
              ->orderBy('orders.order_id', 'DESC')
               ->paginate(10);
      
       if(count($ongoing)>0){
      foreach($ongoing as $ongoings){
      $order = DB::table('store_orders')
            ->where('order_cart_id',$ongoings->cart_id)
            ->get();
       $ongoings->discountonmrp=$ongoings->total_products_mrp - $ongoings->price_without_delivery; 
       $ongoings->total_items=count($order);
       foreach($order as $orderssss){
           $checkstore= DB::Table('orders')
                 ->where('cart_id',$ongoings->cart_id)
                 ->first();
           $getrating = DB::table('product_rating')
                          ->where('varient_id',$orderssss->varient_id)
                          ->where('user_id',$user_id)
                        //   ->where('store_id',$checkstore->store_id)
                          ->first(); 
                   if($getrating) {
                      
                    $orderssss->rating=$getrating->rating; 
                     $orderssss->rating_description=$getrating->description;
                 } 
                 else{
                      $orderssss->rating=NULL; 
                     $orderssss->rating_description=NULL;
                 }     
         $orderssss->cart_qty = $orderssss->qty;
         $orddet[]=$orderssss;
       }           
        
        $data[]=array('user_name'=>$ongoings->receiver_name,'to_name'=>$ongoings->to_name,'delivery_address'=>$ongoings->house_no.','.$ongoings->society.','.$ongoings->city.','.$ongoings->landmark.','.$ongoings->state,'store_name'=>$ongoings->store_name,'store_owner'=>$ongoings->employee_name, 'store_phone'=>$ongoings->phone_number, 'store_email'=>$ongoings->email, 'store_address'=>$ongoings->address ,'order_status'=>$ongoings->order_status, 'delivery_date'=>$ongoings->delivery_date, 'time_slot'=>$ongoings->time_slot,'payment_method'=>$ongoings->payment_method,'payment_status'=>$ongoings->payment_status,'paid_by_wallet'=>$ongoings->paid_by_wallet, 'cart_id'=>$ongoings->cart_id ,'total_price'=>$ongoings->total_price,'delivery_charge'=>$ongoings->delivery_charge,'rem_price'=>$ongoings->rem_price,'coupon_discount'=>$ongoings->coupon_discount,'dboy_name'=>$ongoings->boy_name,'dboy_phone'=>$ongoings->boy_phone,'price_without_delivery'=>$ongoings->price_without_delivery,'avg_tax_per'=>$ongoings->avg_tax_per,'total_tax_price'=>$ongoings->total_tax_price,'user_id'=>$ongoings->user_id,'total_products_mrp'=>$ongoings->total_products_mrp,'discountonmrp'=> $ongoings->discountonmrp,'cancelling_reason'=>$ongoings->cancelling_reason,'order_date'=>$ongoings->order_date,'dboy_id'=>$ongoings->dboy_id,'user_signature'=>$ongoings->user_signature,'coupon_id'=>$ongoings->coupon_id,'dboy_incentive'=>$ongoings->dboy_incentive,'total_items'=>$ongoings->total_items,'data'=>$order); 
        }
        $message = array('status'=>'1', 'message'=>'My All orders', 'data'=>$data);
            return $message;
        }
        else{
            $message = array('status'=>'1', 'message'=>'No Orders Yet' , 'data'=>[]);
            return $message;
        }
                  
                  
  }     
  
  
  
  
   public function can_orders(Request $request)
    {
      $user_id = $request->user_id;
       $ongoing = DB::table('orders')
            ->join('store','orders.store_id','=','store.id')
            ->join('users','orders.user_id','=','users.id')
             ->join('address','orders.address_id','=','address.address_id')
             ->leftJoin('delivery_boy', 'orders.dboy_id', '=', 'delivery_boy.dboy_id')
              ->where('orders.user_id',$user_id)
              ->where('orders.order_status', '!=', 'NULL')
              ->where('orders.payment_method', '!=', NULL)
               ->where('orders.order_status', 'Cancelled')
              ->orderBy('orders.order_id', 'DESC')
               ->paginate(10);
      
      if(count($ongoing)>0){
      foreach($ongoing as $ongoings){
      $order = DB::table('store_orders')
            ->where('order_cart_id',$ongoings->cart_id)
            ->get();
                  
        
         $data[]=array('user_name'=>$ongoings->receiver_name,'to_name'=>$ongoings->to_name,'delivery_address'=>$ongoings->house_no.','.$ongoings->society.','.$ongoings->city.','.$ongoings->landmark.','.$ongoings->state,'store_name'=>$ongoings->store_name,'store_owner'=>$ongoings->employee_name, 'store_phone'=>$ongoings->phone_number, 'store_email'=>$ongoings->email, 'store_address'=>$ongoings->address ,'order_status'=>$ongoings->order_status, 'delivery_date'=>$ongoings->delivery_date, 'time_slot'=>$ongoings->time_slot,'payment_method'=>$ongoings->payment_method,'payment_status'=>$ongoings->payment_status,'paid_by_wallet'=>$ongoings->paid_by_wallet, 'cart_id'=>$ongoings->cart_id ,'price'=>$ongoings->total_price,'delivery_charge'=>$ongoings->delivery_charge,'rem_price'=>$ongoings->rem_price,'coupon_discount'=>$ongoings->coupon_discount,'dboy_name'=>$ongoings->boy_name,'dboy_phone'=>$ongoings->boy_phone,'sub_total'=>$ongoings->price_without_delivery,'avg_tax_per'=>$ongoings->avg_tax_per,'total_tax_price'=>$ongoings->total_tax_price, 'data'=>$order); 
         
        }
         $message = array('status'=>'1', 'message'=>'Cancelled orders', 'data'=>$data);
            return $message;
        }
        else{
             $message = array('status'=>'1', 'message'=>'No Orders Cancelled Yet','data'=>[]);
            return $message;
        }
                  
                  
  }     
  
  
  
   public function top_selling(Request $request){
      
       $current = Carbon::now();
       $store_id = $request->store_id;
    $price1 = DB::table('store_products')
                ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                ->Leftjoin ('store_orders', 'store_products.varient_id', '=', 'store_orders.varient_id') 
                ->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id') 
                ->Leftjoin ('orders', 'store_orders.order_cart_id', '=', 'orders.cart_id')
                ->Leftjoin ('deal_product', 'product_varient.varient_id', '=', 'deal_product.varient_id')
                  ->select('store_products.price','store_products.stock')
                  ->groupBy('store_products.price','store_products.stock')
                //   ->where('store_products.store_id', $store_id)
                  ->where('deal_product.deal_price', NULL)
                  ->where('store_products.price','!=',NULL)
                  ->where('product.hide',0)
                  ->orderBy('store_products.price','desc')
                  ->first();
    
   if($price1){
    $price = $price1->price;
    }else{
            $message = array('status'=>'0', 'message'=>'Products not found');
            return $message;
        }  
    
    $min_rating= $request->min_rating;
    if($min_rating == NULL){
      $min_rating=0;  
    }
    $max_rating= $request->max_rating;
    if($max_rating == NULL){
        $max_rating =5;
    }
     $min_price= $request->min_price;
     if($min_price == NULL){
      $min_price=0;  
    }
    $max_price= $request->max_price;
    if($max_price == NULL){
      $max_price=$price;  
    }
    $stock = $request->stock;
    if($stock == 'out'){
        $stock="<";
        $by=1;
       
    }elseif($stock == 'all' || $stock == NULL){
         $stock="!=";
         $by=NULL;
    }else{
      $stock=">"; 
      $by=0;
    }
    
    $min_discount= $request->min_discount;
     if($min_discount == NULL){
      $min_discount=0;  
    }
    $max_discount= $request->max_discount;
       if($max_discount == NULL){
      $max_discount=100;  
    }
    
    
         $filter1 = $request->byname;
    if($filter1 != NULL){
       $topsellings = DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                  ->Leftjoin ('store_orders', 'store_products.varient_id', '=', 'store_orders.varient_id') 
                  ->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id') 
                  ->Leftjoin ('orders', 'store_orders.order_cart_id', '=', 'orders.cart_id')
                  ->Leftjoin ('deal_product', 'product_varient.varient_id', '=', 'deal_product.varient_id')
                  ->select('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail','product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type',DB::raw('count(store_orders.varient_id) as count'),DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'))
                  ->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating')
                //   ->where('store_products.store_id', $store_id)
                  ->where('deal_product.deal_price', NULL)
                  ->where('store_products.price','!=',NULL)
                  ->where('product.hide',0)
                  ->whereBetween('store_products.price',[$min_price, $max_price])
                   ->havingBetween('avgrating',[$min_rating, $max_rating])
                  ->havingBetween('discountper',[$min_discount, $max_discount])
                  ->where('store_products.stock',$stock,$by)
                  ->orderBy('product.product_name',$filter1)
                  ->orderBy('count','desc')
                  ->paginate(30);
    }else{
       $topsellings = DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                  ->Leftjoin('store_orders', 'store_products.varient_id', '=', 'store_orders.varient_id') 
                  ->Leftjoin('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id') 
                  ->Leftjoin('orders', 'store_orders.order_cart_id', '=', 'orders.cart_id')
                  ->Leftjoin('deal_product', 'product_varient.varient_id', '=', 'deal_product.varient_id')
                  ->select('store_products.store_id','store_products.stock','store_products.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail','product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type',DB::raw('count(store_orders.varient_id) as count'),DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'))
                  ->groupBy('store_products.store_id','store_products.stock','store_products.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating')
                //   ->where('store_products.store_id', $store_id)
                  ->where('deal_product.deal_price', NULL)
                  ->where('store_products.price','!=',NULL)
                  ->where('product.hide',0)
                  ->whereBetween('store_products.price',[$min_price, $max_price])
                  ->havingBetween('avgrating',[$min_rating, $max_rating])
                  ->havingBetween('discountper',[$min_discount, $max_discount])
                  ->where('store_products.stock',$stock,$by)
                  ->orderBy('count','desc')
                  ->paginate(30);
          }
    
             $prodsd = $topsellings->unique('product_id'); 
        
        
         $topselling = NULL;
        foreach($prodsd as $store)
        { 
          
                $topselling[] = $store; 
            
        }      
         if($topselling != NULL){
              $result =array();
            $j = 0;
            $l=0;
            $k=0;
            $m=0;
            foreach ($topselling as $prods) {
              $a=0;
              
             $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
           ->where('varient_id',$prods->varient_id)
        //   ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
           ->where('deal_product.valid_to','>',$d->toDateString())
           ->first();  
           
           if($deal){
              $prods->price= round($deal->deal_price,2);
              
           }else{
               $sp = DB::table('store_products')
           ->where('varient_id',$prods->varient_id)
        //   ->where('store_id',$store_id)
           ->first();   
               $prods->price= round($sp->price,2);
            
           }
              
              
              if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$prods->varient_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                $cart = DB::table('store_orders')
                          ->where('varient_id',$prods->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                        //   ->where('store_id',$store_id)
                          ->first(); 
                
                 
                          
                 if($wishlist) {
                   $prods->isFavourite='true';  
                 } 
                 else{
                    $prods->isFavourite='false'; 
                 }
                 if($cart) {
                    $prods->cart_qty=$cart->qty;  
                 } 
                 else{
                    $prods->cart_qty=0; 
                 }
                 
                }else{
                $prods->isFavourite='false'; 
                 $prods->cart_qty=0;
                }
                
                  $getrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $prods->avgrating=round($rating,2); 
                    $prods->countrating=$countrating;
                 } 
                 else{
                     $prods->avgrating=0; 
                    $prods->countrating=0;
                 }         
                if($prods->mrp != 0){
                $discountper=100-(($prods->price*100)/$prods->mrp);
                //$prods->discountper=round($discountper,2);
                $prods->discountper=round($discountper,0);
                }else{
                   $prods->discountper=0;   
                }
            $prods->maxprice=$price;       
                array_push($result, $prods);
                $c = array($prods->product_id);
                    $app1 =DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                 ->Leftjoin('deal_product','product_varient.varient_id','=','deal_product.varient_id')
                         ->select('store_products.store_id','store_products.stock','product_varient.varient_id', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','deal_product.deal_price', 'deal_product.valid_from', 'deal_product.valid_to')
                        //  ->where('store_products.store_id', $store_id)
                        ->whereIn('product_varient.product_id', $c)
                        ->where('store_products.price','!=',NULL)
                         ->where('product_varient.approved',1)
                         ->get();
                      foreach($app1 as $aa){   
            
		      $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
           ->where('varient_id',$aa->varient_id)
        //   ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
           ->where('deal_product.valid_to','>',$d->toDateString())
           ->first();  
           
           if($deal){
              $app1[$a]->price= round($deal->deal_price,2);
              
           }else{
               $sp = DB::table('store_products')
           ->where('varient_id',$aa->varient_id)
        //   ->where('store_id',$store_id)
           ->first();   
               $app1[$a]->price= round($sp->price,2);
            
           }
              if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$aa->varient_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                $cart = DB::table('store_orders')
                          ->where('varient_id',$aa->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                        //   ->where('store_id',$store_id)
                          ->first(); 
               
                          
                 if($wishlist) {
                    $app1[$a]->isFavourite='true';  
                 } 
                 else{
                    $app1[$a]->isFavourite='false'; 
                 }
                 if($cart) {
                    $app1[$a]->cart_qty=$cart->qty;  
                 } 
                 else{
                    $app1[$a]->cart_qty=0; 
                 }
                 
                }else{
                 $app1[$a]->isFavourite='false'; 
                  $app1[$a]->cart_qty=0;
                }
                
                 $getrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $app1[$a]->avgrating=round($rating,2); 
                    $app1[$a]->countrating=$countrating;
                 } 
                 else{
                     $app1[$a]->avgrating=0; 
                    $app1[$a]->countrating=0;
                 }         
                 
              if($aa->mrp != 0){
               $discountper=100-(($aa->price*100)/$aa->mrp);
               //$app1[$a]->discountper=round($discountper,2);
               $app1[$a]->discountper=round($discountper,0);
                }else{
                    $app1[$a]->discountper=0;   
                }
                 $app1[$a]->maxprice=$price;  
            $a++;
            }           
                 $result[$k]->varients = $app1;
                 $k++;
                    $l++; 
                $app = json_decode($prods->product_id);
                $apps = array($app);
              $images = DB::table('product_images')
                ->select('image')
                 ->whereIn('product_id', $apps)
                 ->get();
                if(count($images)>0){
                    $result[$m]->images = $images;
                    $m++; 
                }else{
                    $images = DB::table('product')
                 ->select('product_image as image')    
                 ->whereIn('product_id', $apps)
                 ->get();
                 
                  $result[$m]->images = $images;
                    $m++; 
                    
                }
                $tag = DB::table('tags')
                 ->whereIn('product_id', $apps)
                ->get();
                $result[$j]->tags = $tag;  
                $j++;
               
             
            }
            $message = array('status'=>'1', 'message'=>'top selling products', 'data'=>$topselling);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'nothing in top');
            return $message;
        }      
     
  }    
      
     public function spotlight(Request $request){
        $current = Carbon::now();    
          $store_id = $request->store_id;
         $filter1 = $request->byname;
    $price1 = DB::table('spotlight')
                ->join ('store_products', 'spotlight.p_id', '=', 'store_products.p_id')
                ->join ('product_varient', 'spotlight.p_id', '=', 'product_varient.varient_id')
                ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                ->Leftjoin ('store_orders', 'store_products.varient_id', '=', 'store_orders.varient_id') 
                ->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id') 
                ->Leftjoin ('orders', 'store_orders.order_cart_id', '=', 'orders.cart_id')
                ->Leftjoin ('deal_product', 'product_varient.varient_id', '=', 'deal_product.varient_id')
                  ->select('store_products.price','store_products.stock')
                  ->groupBy('store_products.price','store_products.stock')
                //   ->where('spotlight.store_id', $store_id)
                  ->where('store_products.price','!=',NULL)
                  ->where('product.hide',0)
                  ->orderBy('store_products.price','desc')
                  ->first();
    
    if($price1){
    $price = $price1->price;
    }else{
            $message = array('status'=>'0', 'message'=>'Products not found');
            return $message;
        }  
    
    $min_rating= $request->min_rating;
    if($min_rating == NULL){
      $min_rating=0;  
    }
    $max_rating= $request->max_rating;
    if($max_rating == NULL){
        $max_rating =5;
    }
     $min_price= $request->min_price;
     if($min_price == NULL){
      $min_price=0;  
    }
    $max_price= $request->max_price;
    if($max_price == NULL){
      $max_price=$price;  
    }
    $stock = $request->stock;
    if($stock == 'out'){
        $stock="<";
        $by=1;
       
    }elseif($stock == 'all' || $stock == NULL){
         $stock="!=";
         $by=NULL;
    }else{
      $stock=">"; 
      $by=0;
    }    
      $min_discount= $request->min_discount;
     if($min_discount == NULL){
      $min_discount=0;  
    }
    $max_discount= $request->max_discount;
       if($max_discount == NULL){
      $max_discount=100;  
    }
    if($filter1 != NULL){
       $recentsellings = DB::table('spotlight')
                ->join ('store_products', 'spotlight.p_id', '=', 'store_products.p_id')
                 ->join ('product_varient', 'spotlight.p_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                  ->Leftjoin ('store_orders', 'store_products.varient_id', '=', 'store_orders.varient_id') 
                  ->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id') 
                  ->Leftjoin ('orders', 'store_orders.order_cart_id', '=', 'orders.cart_id')
                  ->Leftjoin ('deal_product', 'product_varient.varient_id', '=', 'deal_product.varient_id')
                  ->select('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type',DB::raw('count(store_orders.varient_id) as count'),DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'))
                  ->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating')
                //   ->where('spotlight.store_id', $store_id)
                  ->where('store_products.price','!=',NULL)
                  ->where('product.hide',0)
                  ->whereBetween('store_products.price',[$min_price, $max_price])
                   ->havingBetween('avgrating',[$min_rating, $max_rating])
                  ->havingBetween('discountper',[$min_discount, $max_discount])
                  ->where('store_products.stock',$stock,$by)
                  ->orderBy('product.product_name',$filter1)
                  ->paginate(10);
    }else{
       $recentsellings =DB::table('spotlight')
                ->join ('store_products', 'spotlight.p_id', '=', 'store_products.p_id')
                 ->join ('product_varient', 'spotlight.p_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                  ->Leftjoin('store_orders', 'store_products.varient_id', '=', 'store_orders.varient_id') 
                  ->Leftjoin('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id') 
                  ->Leftjoin('orders', 'store_orders.order_cart_id', '=', 'orders.cart_id')
                  ->Leftjoin('deal_product', 'product_varient.varient_id', '=', 'deal_product.varient_id')
                  ->select('store_products.store_id','store_products.stock','store_products.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type',DB::raw('count(store_orders.varient_id) as count'),DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'))
                  ->groupBy('store_products.store_id','store_products.stock','store_products.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating')
                //   ->where('spotlight.store_id', $store_id)
                
                  ->where('store_products.price','!=',NULL)
                  ->where('product.hide',0)
                  ->whereBetween('store_products.price',[$min_price, $max_price])
                  ->havingBetween('avgrating',[$min_rating, $max_rating])
                  ->havingBetween('discountper',[$min_discount, $max_discount])
                  ->where('store_products.stock',$stock,$by)
                  ->orderByRaw('RAND()')
                  ->paginate(10);
          }
    
       
           
         $prodsd = $recentsellings->unique('product_id'); 
        
        
         $recentselling = NULL;
        foreach($prodsd as $store)
        {
           
                $recentselling[] = $store; 
            
        }      
                  
         if($recentselling != NULL){
             
         $result =array();
            $j = 0;
            $l=0;
            $k=0;
            $m=0;
            foreach ($recentselling as $prods) {
                
              $a=0;
               $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
           ->where('varient_id',$prods->varient_id)
        //   ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
           ->where('deal_product.valid_to','>',$d->toDateString())
           ->first();  
           
           if($deal){
              $prods->price= round($deal->deal_price,2);
              
           }else{
               $sp = DB::table('store_products')
           ->where('varient_id',$prods->varient_id)
        //   ->where('store_id',$store_id)
           ->first();   
               $prods->price= round($sp->price,2);
            
           }
              if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$prods->varient_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                $cart = DB::table('store_orders')
                          ->where('varient_id',$prods->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                        //   ->where('store_id',$store_id)
                          ->first(); 
              
                          
                 if($wishlist) {
                   $prods->isFavourite='true';  
                 } 
                 else{
                    $prods->isFavourite='false'; 
                 }
                 if($cart) {
                    $prods->cart_qty=$cart->qty;  
                 } 
                 else{
                    $prods->cart_qty=0; 
                 }
                 
                }else{
                $prods->isFavourite='false'; 
                 $prods->cart_qty=0;
                }
                  $getrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $prods->avgrating=round($rating,2); 
                    $prods->countrating=$countrating;
                 } 
                 else{
                     $prods->avgrating=0; 
                    $prods->countrating=0;
                 }         
                 
                
                
                if($prods->mrp != 0){
                $discountper=100-(($prods->price*100)/$prods->mrp);
            $prods->discountper=round($discountper,2);
                }else{
                   $prods->discountper=0;   
                }
                
                $prods->maxprice=$price; 
                array_push($result, $prods);
                $c = array($prods->product_id);
                    $app1 =DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                 ->Leftjoin('deal_product','product_varient.varient_id','=','deal_product.varient_id')
                         ->select('store_products.store_id','store_products.stock','product_varient.varient_id', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','deal_product.deal_price', 'deal_product.valid_from', 'deal_product.valid_to')
                        //  ->where('store_products.store_id', $store_id)
                        ->whereIn('product_varient.product_id', $c)
                        ->where('store_products.price','!=',NULL)
                         ->where('product_varient.approved',1)
                         ->get();
                         
                        foreach($app1 as $aa){   
               
		      $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
           ->where('varient_id',$aa->varient_id)
        //   ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
           ->where('deal_product.valid_to','>',$d->toDateString())
           ->first();  
           
           if($deal){
              $app1[$a]->price= round($deal->deal_price,2);
              
           }else{
               $sp = DB::table('store_products')
           ->where('varient_id',$aa->varient_id)
        //   ->where('store_id',$store_id)
           ->first();   
               $app1[$a]->price= round($sp->price,2);
            
           }
              if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$aa->varient_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                $cart = DB::table('store_orders')
                          ->where('varient_id',$aa->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                        //   ->where('store_id',$store_id)
                          ->first(); 
               
                          
                 if($wishlist) {
                    $app1[$a]->isFavourite='true';  
                 } 
                 else{
                    $app1[$a]->isFavourite='false'; 
                 }
                 if($cart) {
                    $app1[$a]->cart_qty=$cart->qty;  
                 } 
                 else{
                    $app1[$a]->cart_qty=0; 
                 }
                 
                }else{
                 $app1[$a]->isFavourite='false'; 
                  $app1[$a]->cart_qty=0;
                }
                 $getrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $app1[$a]->avgrating=round($rating,2); 
                    $app1[$a]->countrating=$countrating;
                 } 
                 else{
                     $app1[$a]->avgrating=0; 
                    $app1[$a]->countrating=0;
                 }         
                 
              if($aa->mrp != 0){
               $discountper=100-(($aa->price*100)/$aa->mrp);
               $app1[$a]->discountper=round($discountper,2);
                }else{
                    $app1[$a]->discountper=0;   
                }
                $app1[$a]->maxprice=$price; 
            $a++;
            }         
                 $result[$k]->varients = $app1;
                 $k++;
                    $l++; 
                $app = json_decode($prods->product_id);
                $apps = array($app);
                $images = DB::table('product_images')
                ->select('image')
                 ->whereIn('product_id', $apps)
                 ->get();
                if(count($images)>0){
                    $result[$m]->images = $images;
                    $m++; 
                }else{
                    $images = DB::table('product')
                 ->select('product_image as image')    
                 ->whereIn('product_id', $apps)
                 ->get();
                 
                  $result[$m]->images = $images;
                    $m++; 
                    
                }
                $tag = DB::table('tags')
                 ->whereIn('product_id', $apps)
                ->get();
                $result[$j]->tags = $tag;  
                $j++;
               
             
            }
            $message = array('status'=>'1', 'message'=>'spotlight products', 'data'=>$recentselling);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'nothing in recentselling');
            return $message;
        } 
    
  }    
  
    public function recentselling(Request $request){
        $current = Carbon::now();    
          $store_id = $request->store_id;
            $filter1 = $request->byname;
    $price1 = DB::table('store_products')
                ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                ->Leftjoin ('store_orders', 'store_products.varient_id', '=', 'store_orders.varient_id') 
                ->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id') 
                ->Leftjoin ('orders', 'store_orders.order_cart_id', '=', 'orders.cart_id')
                ->Leftjoin ('deal_product', 'product_varient.varient_id', '=', 'deal_product.varient_id')
                  ->select('store_products.price','store_products.stock')
                  ->groupBy('store_products.price','store_products.stock')
                //   ->where('store_products.store_id', $store_id)
                  ->where('deal_product.deal_price', NULL)
                  ->where('store_products.price','!=',NULL)
                  ->where('product.hide',0)
                  ->orderBy('store_products.price','desc')
                  ->first();
    
   if($price1){
    $price = $price1->price;
    }else{
            $message = array('status'=>'0', 'message'=>'Products not found');
            return $message;
        }  
    
    $min_rating= $request->min_rating;
    if($min_rating == NULL){
      $min_rating=0;  
    }
    $max_rating= $request->max_rating;
    if($max_rating == NULL){
        $max_rating =5;
    }
     $min_price= $request->min_price;
     if($min_price == NULL){
      $min_price=0;  
    }
    $max_price= $request->max_price;
    if($max_price == NULL){
      $max_price=$price;  
    }
    $stock = $request->stock;
    if($stock == 'out'){
        $stock="<";
        $by=1;
       
    }elseif($stock == 'all' || $stock == NULL){
         $stock="!=";
         $by=NULL;
    }else{
      $stock=">"; 
      $by=0;
    }   
    
      $min_discount= $request->min_discount;
     if($min_discount == NULL){
      $min_discount=0;  
    }
    $max_discount= $request->max_discount;
       if($max_discount == NULL){
      $max_discount=100;  
    }
        if($filter1 != NULL){
       $recentsellings = DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                  ->Leftjoin ('store_orders', 'store_products.varient_id', '=', 'store_orders.varient_id') 
                  ->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id') 
                  ->Leftjoin ('orders', 'store_orders.order_cart_id', '=', 'orders.cart_id')
                  ->Leftjoin ('deal_product', 'product_varient.varient_id', '=', 'deal_product.varient_id')
                  ->select('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail','product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type',DB::raw('count(store_orders.varient_id) as count'),DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'))
                  ->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating')
                //   ->where('store_products.store_id', $store_id)
                  ->where('deal_product.deal_price', NULL)
                  ->where('store_products.price','!=',NULL)
                  ->where('product.hide',0)
                  ->whereBetween('store_products.price',[$min_price, $max_price])
                   ->havingBetween('avgrating',[$min_rating, $max_rating])
                  ->havingBetween('discountper',[$min_discount, $max_discount])
                  ->where('store_products.stock',$stock,$by)
                  ->orderBy('product.product_name',$filter1)
                  ->paginate(30);
    }else{
       $recentsellings = DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                  ->Leftjoin('store_orders', 'store_products.varient_id', '=', 'store_orders.varient_id') 
                  ->Leftjoin('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id') 
                  ->Leftjoin('orders', 'store_orders.order_cart_id', '=', 'orders.cart_id')
                  ->Leftjoin('deal_product', 'product_varient.varient_id', '=', 'deal_product.varient_id')
                  ->select('store_products.store_id','store_products.stock','store_products.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail','product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type',DB::raw('count(store_orders.varient_id) as count'),DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'))
                  ->groupBy('store_products.store_id','store_products.stock','store_products.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating')
                //   ->where('store_products.store_id', $store_id)
                  ->where('deal_product.deal_price', NULL)
                  ->where('store_products.price','!=',NULL)
                  ->where('product.hide',0)
                  ->whereBetween('store_products.price',[$min_price, $max_price])
                  ->havingBetween('avgrating',[$min_rating, $max_rating])
                  ->havingBetween('discountper',[$min_discount, $max_discount])
                  ->where('store_products.stock',$stock,$by)
                  ->orderByRaw('RAND()')
                  ->paginate(30);
          }
    
           
               $prodsd = $recentsellings->unique('product_id'); 
        
        
         $recentselling = NULL;
        foreach($prodsd as $store)
        {
           
                $recentselling[] = $store; 
            
        }      
                  
         if($recentselling != NULL){
             
         $result =array();
            $j = 0;
            $l=0;
            $k=0;
            $m=0;
            foreach ($recentselling as $prods) {
                
              $a=0;
               $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
           ->where('varient_id',$prods->varient_id)
        //   ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
           ->where('deal_product.valid_to','>',$d->toDateString())
           ->first();  
           
           if($deal){
              $prods->price= round($deal->deal_price,2);
              
           }else{
               $sp = DB::table('store_products')
           ->where('varient_id',$prods->varient_id)
        //   ->where('store_id',$store_id)
           ->first();   
               $prods->price= round($sp->price,2);
            
           }
              if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$prods->varient_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                $cart = DB::table('store_orders')
                          ->where('varient_id',$prods->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                        //   ->where('store_id',$store_id)
                          ->first(); 
                   
                 
                          
                 if($wishlist) {
                   $prods->isFavourite='true';  
                 } 
                 else{
                    $prods->isFavourite='false'; 
                 }
                 if($cart) {
                    $prods->cart_qty=$cart->qty;  
                 } 
                 else{
                    $prods->cart_qty=0; 
                 }
                 
                }else{
                $prods->isFavourite='false'; 
                 $prods->cart_qty=0;
                }
                
                 $getrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $prods->avgrating=round($rating,2); 
                    $prods->countrating=$countrating;
                 } 
                 else{
                     $prods->avgrating=0; 
                    $prods->countrating=0;
                 }     
                if($prods->mrp != 0){
                $discountper=100-(($prods->price*100)/$prods->mrp);
                //$prods->discountper=round($discountper,2);
                $prods->discountper=round($discountper,0);
                }else{
                   $prods->discountper=0;   
                }
                $prods->maxprice=$price;
                array_push($result, $prods);
                $c = array($prods->product_id);
                    $app1 =DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                 ->Leftjoin('deal_product','product_varient.varient_id','=','deal_product.varient_id')
                         ->select('store_products.store_id','store_products.stock','product_varient.varient_id', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','deal_product.deal_price', 'deal_product.valid_from', 'deal_product.valid_to')
                        //  ->where('store_products.store_id', $store_id)
                        ->whereIn('product_varient.product_id', $c)
                        ->where('store_products.price','!=',NULL)
                         ->where('product_varient.approved',1)
                         ->get();
                         
                        foreach($app1 as $aa){   
             
		      $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
           ->where('varient_id',$aa->varient_id)
           ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
           ->where('deal_product.valid_to','>',$d->toDateString())
           ->first();  
           
           if($deal){
              $app1[$a]->price= round($deal->deal_price,2);
              
           }else{
               $sp = DB::table('store_products')
           ->where('varient_id',$aa->varient_id)
           ->where('store_id',$store_id)
           ->first();   
               $app1[$a]->price= round($sp->price,2);
            
           }
              if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$aa->varient_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                $cart = DB::table('store_orders')
                          ->where('varient_id',$aa->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                        //   ->where('store_id',$store_id)
                          ->first(); 
              
                 
                          
                 if($wishlist) {
                    $app1[$a]->isFavourite='true';  
                 } 
                 else{
                    $app1[$a]->isFavourite='false'; 
                 }
                 if($cart) {
                    $app1[$a]->cart_qty=$cart->qty;  
                 } 
                 else{
                    $app1[$a]->cart_qty=0; 
                 }
                 
                }else{
                 $app1[$a]->isFavourite='false'; 
                  $app1[$a]->cart_qty=0;
                }
                  $getrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $app1[$a]->avgrating=round($rating,2); 
                    $app1[$a]->countrating=$countrating;
                 } 
                 else{
                     $app1[$a]->avgrating=0; 
                    $app1[$a]->countrating=0;
                 }         
                
                
              if($aa->mrp != 0){
               $discountper=100-(($aa->price*100)/$aa->mrp);
               //$app1[$a]->discountper=round($discountper,2);
               $app1[$a]->discountper=round($discountper,0);
                }else{
                    $app1[$a]->discountper=0;   
                }
               $app1[$a]->maxprice=$price; 
            $a++;
            }         
                 $result[$k]->varients = $app1;
                 $k++;
                    $l++; 
                $app = json_decode($prods->product_id);
                $apps = array($app);
                $images = DB::table('product_images')
                ->select('image')
                 ->whereIn('product_id', $apps)
                 ->get();
                if(count($images)>0){
                    $result[$m]->images = $images;
                    $m++; 
                }else{
                    $images = DB::table('product')
                 ->select('product_image as image')    
                 ->whereIn('product_id', $apps)
                 ->get();
                 
                  $result[$m]->images = $images;
                    $m++; 
                    
                }
                $tag = DB::table('tags')
                 ->whereIn('product_id', $apps)
                ->get();
                $result[$j]->tags = $tag;  
                $j++;
               
             
            }
            $message = array('status'=>'1', 'message'=>'recent selling products', 'data'=>$recentselling);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'nothing in recentselling');
            return $message;
        } 
    
  } 
  
  
  //Subscription Order 
  
  
  public function my_orders_sub(Request $request)
    {
      $cart_id=$request->cart_id;
      $store_order_id=$request->store_order_id;
      $ongoing = DB::table('orders')
            ->join('store','orders.store_id','=','store.id')
            ->join('users','orders.user_id','=','users.id')
             ->join('address','orders.address_id','=','address.address_id')
             ->leftJoin('delivery_boy', 'orders.dboy_id', '=', 'delivery_boy.dboy_id')
            //   ->where('orders.user_id',$user_id)
              ->where('orders.cart_id',$cart_id)
              ->where('orders.order_status', '!=', 'NULL')
              ->where('orders.payment_method', '!=', NULL)
              ->orderBy('orders.order_id', 'DESC')
              ->paginate(10);
    
    
            $pending_sub = DB::table('subscription_order')
            ->where('store_order_id',$store_order_id)
            ->where(function ($query) {
            $query->where('subscription_order.order_status','=','Pending')
            ->orWhere('subscription_order.order_status','=','pending');
            })
            ->get();   
            
            $pause_sub = DB::table('subscription_order')
            ->where('store_order_id',$store_order_id)
            ->where(function ($query) {
            $query->where('subscription_order.order_status','=','Pause')
            ->orWhere('subscription_order.order_status','=','pause');
            })
            ->get();   
          
           $completed_sub = DB::table('subscription_order')
            ->where('store_order_id',$store_order_id)
            ->where(function ($query) {
            $query->where('subscription_order.order_status','=','Completed')
            ->orWhere('subscription_order.order_status','=','completed');
            })
            ->get(); 
            
            $cancelled_sub = DB::table('subscription_order')
            ->where('store_order_id',$store_order_id)
            ->where(function ($query) {
            $query->where('subscription_order.order_status','=','Cancelled')
            ->orWhere('subscription_order.order_status','=','cancelled');
            })
            ->get();

            
            
            
    
    
        $ongoing_sub = DB::table('subscription_order')
            ->leftJoin('delivery_boy', 'subscription_order.dboy_id', '=', 'delivery_boy.dboy_id')
            ->where('cart_id',$cart_id)
            ->where('store_order_id',$store_order_id)
            ->get();
             
            
        foreach($ongoing_sub as $sub)
        {
            $timestamp = strtotime($sub->delivery_date);
            $day=date('D', $timestamp);
            $ongoing_subs[]=array(
                'subscription_id'=>$sub->id,
                'cart_id'=>$sub->cart_id,
                'delivery_date'=>$sub->delivery_date,
                'time_slot'=>$sub->time_slot,
                'order_status'=>$sub->order_status,
                'day'=>$day,
                'store_order_id'=>$sub->store_order_id,
                'processing_product'=>$sub->processing_product
                
                );
        }
            
            
      
      if(count($ongoing)>0){
      foreach($ongoing as $ongoingss){
          
          
  $ongoings = DB::table('orders')
        ->join('store','orders.store_id','=','store.id')
        ->join('users','orders.user_id','=','users.id')
         ->join('address','orders.address_id','=','address.address_id')
         ->leftJoin('delivery_boy', 'orders.dboy_id', '=', 'delivery_boy.dboy_id')
          ->where('orders.cart_id',$cart_id)
          ->where('orders.order_status', '!=', 'NULL')
          ->where('orders.payment_method', '!=', NULL)
          ->orderBy('orders.order_id', 'DESC')
          ->first();
          
        //  $order=DB::table('store_orders')
        //     ->select('store_order_id','product_name','varient_image','quantity','unit','varient_id','qty','price as prices','total_mrp','order_cart_id','order_date','repeat_orders','store_approval','store_id','description','tx_per','price_without_tax','tx_price','tx_name','type')
        //     ->where('order_cart_id',$cart_id)
        //     ->where('store_order_id',$store_order_id)
        //     ->get();
            
            
        $order = DB::select("SELECT store_orders.store_order_id,store_orders.product_name,store_orders.quantity, store_orders.unit,store_orders.varient_id,store_orders.qty, (store_orders.price/store_orders.qty) as price, store_orders.total_mrp,store_orders.order_cart_id,store_orders.order_date,store_orders.repeat_orders, store_orders.store_approval,store_orders.store_id,store_orders.description,store_orders.tx_per, store_orders.price_without_tax,store_orders.tx_price,store_orders.tx_name,store_orders.type,product.product_image as varient_image,product.thumbnail FROM store_orders join product_varient on store_orders.varient_id=product_varient.varient_id join product on product.product_id=product_varient.product_id WHERE order_cart_id='$cart_id'and store_order_id='$store_order_id'");
            
       $ongoings->discountonmrp=$ongoings->total_products_mrp - $ongoings->price_without_delivery; 
       $ongoings->total_items=count($order);
       foreach($order as $orderssss){
           $checkstore= DB::Table('orders')
                 ->where('cart_id',$ongoings->cart_id)
                 ->first();
           $getrating = DB::table('product_rating')
                          ->where('varient_id',$orderssss->varient_id)
                          ->where('user_id',$ongoingss->user_id)
                        //   ->where('store_id',$checkstore->store_id)
                          ->first(); 
                   if($getrating) {
                      
                    $orderssss->rating=$getrating->rating; 
                     $orderssss->rating_description=$getrating->description;
                 } 
                 else{
                      $orderssss->rating=NULL; 
                     $orderssss->rating_description=NULL;
                 }  
                 
            $repeat_orderss=explode(",",trim($orderssss->repeat_orders));
            $total_delivery_week=count($repeat_orderss)*$ongoings->total_delivery;
                 
                 
         
       }   
       
       
       
       
       
       $store_order_idwww= DB::Table('store_orders')
                 ->where('store_order_id',$store_order_id)
                 ->first();
$pricess=$store_order_idwww->price;
        $data=array(
            'user_name'=>$ongoings->receiver_name,
            'to_name'=>$ongoings->to_name,
            'delivery_address'=>$ongoings->house_no.','.$ongoings->society.','.$ongoings->city.','.$ongoings->landmark.','.$ongoings->state,
            'store_name'=>$ongoings->store_name,
            'store_owner'=>$ongoings->employee_name, 
            'store_phone'=>$ongoings->phone_number, 
            'store_address'=>$ongoings->address ,
            'order_status'=>$ongoingss->order_status, 
            'delivery_date'=>$ongoingss->delivery_date, 
            'time_slot'=>$ongoingss->time_slot,
            'payment_method'=>$ongoings->payment_method,
            'payment_status'=>$ongoings->payment_status,
            'paid_by_wallet'=>$ongoings->paid_by_wallet, 
            'cart_id'=>$ongoings->cart_id ,
            'total_price'=>round(($pricess*$total_delivery_week),2),
            'delivery_charge'=>round($ongoings->delivery_charge,2),
            'rem_price'=>round($ongoings->rem_price,2),
            'coupon_discount'=>round($ongoings->coupon_discount,2),
            'dboy_name'=>$ongoingss->boy_name,
            'dboy_phone'=>$ongoingss->boy_phone,
            'price_without_delivery'=>round($ongoings->price_without_delivery,2),
            'avg_tax_per'=>$ongoings->avg_tax_per,
            'total_tax_price'=>$ongoings->total_tax_price,
            'user_id'=>$ongoings->user_id,
            'total_products_mrp'=>$ongoings->total_products_mrp,
            'discountonmrp'=> $ongoings->discountonmrp,
            'cancelling_reason'=>$ongoings->cancelling_reason,
            'order_date'=>$ongoings->order_date,
            'dboy_id'=>$ongoingss->dboy_id,
            'user_signature'=>$ongoingss->user_signature,
            'coupon_id'=>$ongoings->coupon_id,
            'dboy_incentive'=>$ongoings->dboy_incentive,
            'total_items'=>$ongoings->total_items,
            'is_subscription'=>$ongoings->is_subscription,
            'pending_order'=>count($pending_sub),
            'pause_order'=>count($pause_sub),
            'completed_order'=>count($completed_sub),
            'cancelled_order'=>count($cancelled_sub),
            'total_order'=>$total_delivery_week, // need to change
            'data'=>$order,
            'subscription_details'=>$ongoing_subs); 
        }
        $message = array('status'=>'1', 'message'=>'My All orders', 'subscription_data'=>$data);
            return $message;
        }
        else{
            $message = array('status'=>'1', 'message'=>'No Orders Yet' , 'data'=>[]);
            return $message;
        }
  } 
  
  
 public function my_subscription_pause_order(Request $request)
    {
    $subscription_id=$request->subscription_id;
    $pause_reason=$request->pause_reason;
    $cart_id=$request->cart_id;
    $store_order_id=$request->store_order_id;
    $today_date=date('Y-m-d');
    

    
    /* Pause Order  */
    
    /*$pause_details = DB::table('subscription_order')
    ->select('*')
    ->where('cart_id','=',$cart_id)
    ->where('store_order_id','=',$store_order_id)
    ->where('order_status','=','Pause')
    ->get();
    $sub_order=explode(',',$subscription_id);
    $resume_ids=array();
    foreach($pause_details as $pausedetails)
    {
    $sub_order=explode(',',$subscription_id);
    $j=0;
    for($i=0;$i<count($sub_order);$i++)
    {
    
    $sub_order_id=$sub_order[$i];
    if($sub_order_id ==$pausedetails->id)
    {
    $j++;  
    }
    
    }
    if($j == 0){
    $resume_ids[]=$pausedetails->id;
    }
    }
    
    // print_r($resume_ids);
    // print_r($sub_order);
    $resume_idss=implode("','",$resume_ids);
    $sub_orders=implode("','",$sub_order);
    $resume_idsss="'".$resume_idss."'";
    $sub_orderss="'".$sub_orders."'";
    
    $pause_dataa = DB::select("SELECT delivery_date,time_slot,user_id FROM `subscription_order` WHERE `id` IN ($sub_orderss)");
    $pause_data_delivery=array();       
    foreach($pause_dataa as $pausedataa)
    {
    $pause_data_delivery[]=date("d F", strtotime($pausedataa->delivery_date));
    $time_slots=$pausedataa->time_slot;
    $user_ids=$pausedataa->user_id;
    }
    
    $resume_dataa = DB::select("SELECT delivery_date,time_slot,user_id FROM `subscription_order` WHERE `id` IN ($resume_idsss)");
    $resume_data_delivery=array();       
    foreach($resume_dataa as $resumedataa)
    {
    $resume_data_delivery[]=date("l", strtotime($resumedataa->delivery_date))." ".date("d F Y", strtotime($resumedataa->delivery_date));
    $time_slots=$resumedataa->time_slot;
    $user_ids=$resumedataa->user_id;
    }
    
    
    if(!empty($pause_data_delivery))
    {
    $time_slot=$time_slots;    
    }else
    {
    $time_slot=$time_slots;
    }
    
    if(!empty($pause_data_delivery))
    {
    $user_id=$user_ids;    
    }else
    {
    $user_id=$user_ids;
    }
    
    $pause_data_deliveryss=implode(" & ",$pause_data_delivery);     
    $resume_data_deliveryss=implode(" & ",$resume_data_delivery);   
    */
    
    
   
    $olds_dataa = DB::select("SELECT id FROM `subscription_order` WHERE `store_order_id`='$store_order_id' and order_status='Pause'");
    $subscription_id_olds=array();       
    foreach($olds_dataa as $oldsdataa)
    {
      $subscription_id_olds[]=$oldsdataa->id; 
    }

    $subscription_id_old=implode(',',$subscription_id_olds);
    $subscription_id_new=$subscription_id;
    
    $subscription_id_old1=explode(',',$subscription_id_old);
    $subscription_id_new1=explode(',',$subscription_id_new);
    
    sort($subscription_id_old1);
    $subscription_id_old1 = array_values($subscription_id_old1);
    
    sort($subscription_id_new1);
    $subscription_id_new1 = array_values($subscription_id_new1);
    
    

    
    //Pause Order functionality  Start
    
    $new_arr_pause=array();
    for($i=0;$i<count($subscription_id_new1);$i++)
    {
    
    $subscription_id_new12='';
    for($kj=0;$kj<count($subscription_id_old1);$kj++){
    if(trim($subscription_id_new1[$i]) == trim($subscription_id_old1[$kj]))
    {
    $subscription_id_new12=trim($subscription_id_old1[$kj]);
    break;
    }
    }
    if($subscription_id_new12 != trim($subscription_id_new1[$i])){
    $new_arr_pause[]=trim($subscription_id_new1[$i]);
    }
    }
    
   
    //Pause Order functionality  End 
    
    //Resume Order functionality  Start 
    
    $new_arr_resume=array();
    for($ii=0;$ii<count($subscription_id_old1);$ii++)
    {
    
    $subscription_id_new122='';
    for($kjj=0;$kjj<count($subscription_id_new1);$kjj++){
    if(trim($subscription_id_old1[$ii]) == trim($subscription_id_new1[$kjj]))
    {
    $subscription_id_new122=trim($subscription_id_new1[$kjj]);
    break;
    }
    }
    if($subscription_id_new122 != trim($subscription_id_old1[$ii])){
    $new_arr_resume[]=trim($subscription_id_old1[$ii]);
    }
    }
    
    
    $pause_data_deliveryss1=$new_arr_pause;     
    $resume_data_deliveryss1=$new_arr_resume;   
   
    $resume_idss=implode("','",$resume_data_deliveryss1);
    $pause_idss=implode("','",$pause_data_deliveryss1);
    $resume_idsss="'".$resume_idss."'";
    $pause_idsss="'".$pause_idss."'";
   
    $pause_dataa = DB::select("SELECT delivery_date,time_slot,user_id FROM `subscription_order` WHERE `id` IN ($pause_idsss)");
    $pause_data_delivery=array();       
    foreach($pause_dataa as $pausedataa)
    {
    $pause_data_delivery[]=date("d F", strtotime($pausedataa->delivery_date));
    }
    
    $resume_dataa = DB::select("SELECT delivery_date,time_slot,user_id FROM `subscription_order` WHERE `id` IN ($resume_idsss)");
    $resume_data_delivery=array();       
    foreach($resume_dataa as $resumedataa)
    {
    $resume_data_delivery[]=date("d F", strtotime($resumedataa->delivery_date));
    }
    
    
    $pause_data_deliveryss12=implode(" & ",$pause_data_delivery);     
    $resume_data_deliveryss12=implode(" & ",$resume_data_delivery);
    
    
    //echo $subscription_id;die;
    
    
    $Pending_Orders=DB::table('subscription_order')
    ->where('cart_id',$cart_id)
    ->where('store_order_id',$store_order_id)
    ->where('delivery_date','>',$today_date)
    ->update(['order_status'=>"Pending",
    'pause_reason'=>""]);
    
    $sub_order=explode(',',$subscription_id);
    for($i=0;$i<count($sub_order);$i++)
    {
    $sub_order_id=$sub_order[$i];
    $pause_order=DB::table('subscription_order')
    ->where('id',$sub_order_id)
    ->where('delivery_date','>',$today_date)
    ->update(['pause_reason'=>$pause_reason,
    'order_status'=>"Pause"]);
    } 
    
    $ongoings = DB::table('orders')
    ->join('store','orders.store_id','=','store.id')
    ->join('users','orders.user_id','=','users.id')
    ->join('address','orders.address_id','=','address.address_id')
    ->leftJoin('delivery_boy', 'orders.dboy_id', '=', 'delivery_boy.dboy_id')
    ->where('orders.cart_id',$cart_id)
    ->where('orders.order_status', '!=', 'NULL')
    ->where('orders.payment_method', '!=', NULL)
    ->orderBy('orders.order_id', 'DESC')
    ->first();
    
    $subscription_orders = DB::table('subscription_order')
    ->where('subscription_order.cart_id',$cart_id)
    ->where('store_order_id',$store_order_id)
    ->orderBy('subscription_order.id', 'DESC')
    ->first();
    
    $store_details = DB::table('store_orders')
    ->where('store_order_id',$store_order_id)
    ->first();
    
    
    // Subscription Module
    
    $order_id=$ongoings->order_id;
    $datess=$subscription_orders->delivery_date;
    $repeat_orders=$store_details->repeat_orders;
    $total_delivery=count($sub_order);
    $is_subscription=1;
    $created_at = Carbon::now();
    
    $pause_total = DB::table('subscription_order')
    ->where('subscription_order.cart_id',$cart_id)
    ->where('store_order_id',$store_order_id)
    ->where(function ($query) {
    $query->where('subscription_order.order_status','=','Pause')
    ->orWhere('subscription_order.order_status','=','pause');
    })            
    ->get();
    
    
    $other_total = DB::table('subscription_order')
    ->where('subscription_order.cart_id',$cart_id)
    ->where('store_order_id',$store_order_id)
    ->get();
    
    $orderssss = DB::table('orders')
    ->where('orders.cart_id',$cart_id)
    ->first();
    
    $repeat_orderss=explode(",",$repeat_orders);
    $repeat_tatal=count($repeat_orderss);
    $total_records=($orderssss->total_delivery*$repeat_tatal)+count($pause_total);
    $delete_recordss=count($other_total)-$total_records;
    
    if($delete_recordss > 0){
    $delete_records=DB::table('subscription_order')
    ->where('cart_id',$cart_id)
    ->where('store_order_id',$store_order_id)
    ->orderBy('id', 'DESC')
    ->take($delete_recordss)
    ->delete();
    }
    
    
    if($is_subscription == 1){
    $k=0;
    for($i=1;$i<1000;$i++)  
    {
    $date = strtotime("+".$i." day", strtotime($datess));
    $delivery_dates=date("Y-m-d", $date);
    
    $repeat_orderss=explode(",",$repeat_orders);
    $repeat_tatal=count($repeat_orderss);
    
    for($j=0;$j<count($repeat_orderss);$j++){
    $timestamp = strtotime($delivery_dates);
    $day=date('D', $timestamp);
    
    $days_name=trim($repeat_orderss[$j]);
    
    if(strtolower($days_name) == strtolower($day)){
    
    $pause_total = DB::table('subscription_order')
    ->where('subscription_order.cart_id',$cart_id)
    ->where('subscription_order.store_order_id',$store_order_id)
    ->where(function ($query) {
    $query->where('subscription_order.order_status','=','Pause')
    ->orWhere('subscription_order.order_status','=','pause');
    })            
    ->get();
    
    
    $other_total = DB::table('subscription_order')
    ->where('subscription_order.cart_id',$cart_id)
    ->where('subscription_order.store_order_id',$store_order_id)
    ->get();
    
    $orderssss = DB::table('orders')
    ->where('orders.cart_id',$cart_id)
    ->first();
    
    $total_delivery=$orderssss->total_delivery*$repeat_tatal;
    $other_delivery=count($other_total)-count($pause_total);   
    
    if($total_delivery > $other_delivery)
    {
    
    //Pause order subscripion
    
    $numbers =explode(',',$subscription_id);
    sort($numbers);
    $arrlength = count($numbers);
    $subscription_ids='';
    for($xm = 0; $xm<$arrlength;$xm++) {
    
    $sub_order_id=trim($numbers[$xm]);
    $get_total = DB::table('subscription_order')
    ->where('subscription_id',$sub_order_id)
    ->where(function ($query) {
    $query->where('order_status','=','Pending')
    ->orWhere('order_status','=','Completed')
    ->orWhere('order_status','=','Out_For_Delivery');
    })
    ->get();
    
    if(count($get_total) === 0)
    {
    $gets_total = DB::table('subscription_order')
    ->where('id',$sub_order_id)    
    ->first();
    $subscription_ids=$gets_total->subscription_id;  
    break;
    }
    
    }  
    
    $subscription_order = DB::table('subscription_order')
    ->insertGetId([
    'cart_id'=>$subscription_orders->cart_id,
    'user_id'=>$subscription_orders->user_id,
    'order_id'=>$subscription_orders->order_id,
    'store_id'=>$subscription_orders->store_id,
    'delivery_date'=>$delivery_dates,
    'time_slot'=>$subscription_orders->time_slot,
    'created_date'=> $created_at,
    'order_status'=>'Pending',
    'store_order_id'=>$subscription_orders->store_order_id,
    'subscription_id'=>$subscription_ids
    ]);
    }
    $k++;
    }
    }
    
    if($k == $total_delivery)
    {
    break;
    }
    }
    }
    
    
    $data_last=DB::table('subscription_order')
    ->select('*')
    ->where('subscription_order.cart_id',$cart_id)
    ->where('subscription_order.store_order_id',$store_order_id)
    ->groupBy('subscription_id')
    ->orderBy('subscription_id','desc')
    ->first();
    
    $last_id=$data_last->id;
    
    $data_second=DB::table('subscription_order')
    ->select('*')
    ->where('id','>',$last_id)
    ->where('subscription_order.cart_id',$cart_id)
    ->where('subscription_order.store_order_id',$store_order_id)
    ->where(function ($query) {
    $query->where('order_status','=','Pending')
    ->orWhere('order_status','=','Completed')
    ->orWhere('order_status','=','Out_For_Delivery');
    })
    ->get();
    $numbers =explode(',',$subscription_id);
    foreach($data_second as $datasecond)
    {
    sort($numbers);
    $numbers = array_values($numbers);
    $arrlength = count($numbers);
    $sub_order_id=trim($numbers[0]);
    
    if($arrlength != 0){
    $pause_order=DB::table('subscription_order')
    ->where('id',$datasecond->id)
    ->update(['subscription_id'=>$sub_order_id]);
    }
    unset($numbers[0]);
    }
    
    
    //delete last pause orders
    
    $data_last_delete=DB::table('subscription_order')
    ->select('*')
    ->where('subscription_order.cart_id',$cart_id)
    ->where('subscription_order.store_order_id',$store_order_id)
    ->orderBy('id','desc')
    ->get();
    
    foreach($data_last_delete as $datalastdelete){
    if($datalastdelete->order_status == 'Pause'){    
    $delete_records=DB::table('subscription_order')
    ->where('id',$datalastdelete->id)
    ->delete();
    }else
    {
    break;
    }
    }
    
    


    $resume_data_deliveryss1s=array();
    for($jkj=0;$jkj<count($pause_data_deliveryss1);$jkj++)
    {
    $subscription_ordersssss = DB::table('subscription_order')
    ->select('delivery_date')
    ->where('subscription_id',$pause_data_deliveryss1[$jkj])
    ->where('order_status','Pending')
    ->first();
    $resume_data_deliveryss1s[]=date("d F", strtotime(@$subscription_ordersssss->delivery_date));
    }
    
    $pause_data_deliveryss=$pause_data_deliveryss12;
    $resume_data_deliveryss=implode(' & ',@$resume_data_deliveryss1s);
    
    $resume_data_deliveryss_new_sms=$resume_data_deliveryss12;
    
$pause_by="user"; 
  if(!empty($pause_data_deliveryss) && !empty($resume_data_deliveryss)){
    $orders_detailss = DB::table('orders')
    ->select('time_slot','user_id')
    ->where('cart_id',$cart_id)
    ->first(); 
    $time_slot=$orders_detailss->time_slot; 
    $user_id=$orders_detailss->user_id; 
    //Customer mail & sms
    //$this->subscription_order_pause_mail($cart_id, $store_order_id, $user_id, $pause_data_deliveryss, $resume_data_deliveryss,$time_slot,$pause_by);
    //$successmsg = $this->subsscription_order_pause_sms($cart_id,$store_order_id,$user_id,$pause_data_deliveryss,$resume_data_deliveryss,$time_slot,$pause_by);
    //Store Mail & sms
    // $this->subscription_order_pause_mailstore($cart_id, $store_order_id, $user_id, $pause_data_deliveryss, $resume_data_deliveryss,$time_slot,$pause_by);
    // $this->subsscription_order_pause_smsstore($cart_id,$store_order_id,$user_id,$pause_data_deliveryss,$resume_data_deliveryss,$time_slot,$pause_by);
    }
    

    if(!empty($resume_data_deliveryss_new_sms) ){
    $orders_detailss = DB::table('orders')
    ->select('time_slot','user_id')
    ->where('cart_id',$cart_id)
    ->first();    
    $time_slot=$orders_detailss->time_slot; 
    $user_id=$orders_detailss->user_id; 
    //Customer mail & sms
    //$successmsg = $this->subsscription_order_resume_sms($cart_id,$store_order_id,$user_id,$pause_data_deliveryss,$resume_data_deliveryss_new_sms,$time_slot,$pause_by);
    //$this->subscription_order_resume_mail($cart_id, $store_order_id, $user_id, $pause_data_deliveryss, $resume_data_deliveryss_new_sms,$time_slot,$pause_by);
    
    //Store Mail & sms
    // $this->subsscription_order_resume_smsstore($cart_id,$store_order_id,$user_id,$pause_data_deliveryss,$resume_data_deliveryss_new_sms,$time_slot,$pause_by);
    // $this->subscription_order_resume_mailstore($cart_id, $store_order_id, $user_id, $pause_data_deliveryss, $resume_data_deliveryss_new_sms,$time_slot,$pause_by);
    }
    
    
    $message = array('status'=>'1', 'message'=>'My orders Pause');
    return $message;
    }
    
    
       
    
    
    
    public function ongoing_sub(Request $request)
    {
      $user_id = $request->user_id;
    //   $ongoing = DB::table('orders')
    //         ->join('store','orders.store_id','=','store.id')
    //         ->join('users','orders.user_id','=','users.id')
    //          ->join('address','orders.address_id','=','address.address_id')
    //          ->leftJoin('delivery_boy', 'orders.dboy_id', '=', 'delivery_boy.dboy_id')
    //           ->where('orders.user_id',$user_id)
    //           ->where('orders.order_status', '!=', 'NULL')
    //           ->where('orders.is_subscription', '=',1)
    //           ->where('orders.payment_method', '!=', NULL)
    //           ->orderBy('orders.order_id', 'DESC')
    //           ->paginate(10);
      
    //   if(count($ongoing)>0){
    //   foreach($ongoing as $ongoings){
    //   $order = DB::table('store_orders')
    //         ->where('order_cart_id',$ongoings->cart_id)
    //         ->get();
            
    //   $order_subscription = DB::table('subscription_order')
    //         ->where('cart_id',$ongoings->cart_id)
    //         ->get();    
            
    //   $ongoings->discountonmrp=$ongoings->total_products_mrp - $ongoings->price_without_delivery; 
    //   $ongoings->total_items=count($order);
    //   foreach($order as $orderssss){
    //       $checkstore= DB::Table('orders')
    //              ->where('cart_id',$ongoings->cart_id)
    //              ->first();
    //       $getrating = DB::table('product_rating')
    //                       ->where('varient_id',$orderssss->varient_id)
    //                       ->where('user_id',$user_id)
    //                       ->where('store_id',$checkstore->store_id)
    //                       ->first(); 
    //               if($getrating) {
                      
    //                 $orderssss->rating=$getrating->rating; 
    //                  $orderssss->rating_description=$getrating->description;
    //              } 
    //              else{
    //                   $orderssss->rating=NULL; 
    //                  $orderssss->rating_description=NULL;
    //              }     
         
    //   }      
       
       
    //     $ordersssss = DB::table('subscription_order')
    //     ->where('cart_id',$ongoings->cart_id)
    //     ->orderBy('id','DESC')
    //     // ->first();
    //     ->get();
        
    //     foreach($ordersssss as $a){
    //     $delivery_date=$a->delivery_date;
    //     } 

    //     $today=date('Y-m-d');
    //     if($delivery_date > $today)
    //     {
    //     $order_status="Active";
    //     }
    //     else
    //     {
    //     $order_status="Inactive";
    //     }
        
    //     if($ongoings->order_status == "Cancelled"){
    //         $order_status="Cancelled";
    //     }
    
    //     $data[]=array(
    //         'user_name'=>$ongoings->name,
    //         'delivery_address'=>$ongoings->house_no.','.$ongoings->society.','.$ongoings->city.','.$ongoings->landmark.','.$ongoings->state.','.$ongoings->pincode,
    //         'store_name'=>$ongoings->store_name,
    //         'store_owner'=>$ongoings->employee_name, 
    //         'store_phone'=>$ongoings->phone_number, 
    //         'store_email'=>$ongoings->email, 
    //         'store_address'=>$ongoings->address ,
    //         'order_status'=>$order_status, 
    //       // 'order_status'=>$ongoings->order_status, 
    //         'delivery_date'=>$ongoings->delivery_date, 
    //         'time_slot'=>$ongoings->time_slot,
    //         'payment_method'=>$ongoings->payment_method,
    //         'payment_status'=>$ongoings->payment_status,
    //         'paid_by_wallet'=>$ongoings->paid_by_wallet, 
    //         'cart_id'=>$ongoings->cart_id ,
    //         'total_price'=>$ongoings->total_price,
    //         'delivery_charge'=>$ongoings->delivery_charge,
    //         'rem_price'=>$ongoings->rem_price,
    //         'coupon_discount'=>$ongoings->coupon_discount,
    //         'dboy_name'=>$ongoings->boy_name,
    //         'dboy_phone'=>$ongoings->boy_phone,
    //         'price_without_delivery'=>$ongoings->price_without_delivery,
    //         'avg_tax_per'=>$ongoings->avg_tax_per,
    //         'total_tax_price'=>$ongoings->total_tax_price,
    //         'user_id'=>$ongoings->user_id,
    //         'total_products_mrp'=>$ongoings->total_products_mrp,
    //         'discountonmrp'=> $ongoings->discountonmrp,
    //         'cancelling_reason'=>$ongoings->cancelling_reason,
    //         'order_date'=>$ongoings->order_date,
    //         'dboy_id'=>$ongoings->dboy_id,
    //         'user_signature'=>$ongoings->user_signature,
    //         'coupon_id'=>$ongoings->coupon_id,
    //         'dboy_incentive'=>$ongoings->dboy_incentive,
    //         'total_items'=>$ongoings->total_items,
    //         'is_subscription'=>$ongoings->is_subscription,
    //         'total_delivery'=>$ongoings->total_delivery,
    //         'repeat_orders'=>$ongoings->repeat_orders,
    //         'data'=>$order); 
    //     }
           $ongoing = DB::table('orders')
            ->select('orders.cart_id', 'orders.delivery_date','orders.total_delivery','store_orders.price', 'orders.order_date', 'store_orders.store_order_id', 'store_orders.product_name', 'store_orders.total_mrp','store_orders.repeat_orders','orders.order_status')
            ->join('store_orders','orders.cart_id','=','store_orders.order_cart_id')
            ->where('order_cart_id','!=','incart')
            ->where('orders.user_id',$user_id)
            ->where('orders.order_status', '!=', 'NULL')
            ->where('orders.is_subscription', '=',1)
            ->where('orders.payment_method', '!=', 'NULL')
            ->orderBy('orders.order_id', 'DESC')
                //   ->paginate(10);
            ->get();
         $data=array();    
        foreach($ongoing as $ongoings){ 
      
        $ordersssss = DB::table('subscription_order')
        ->where('cart_id',$ongoings->cart_id)
        ->where('store_order_id',$ongoings->store_order_id)
        ->where('order_status','Pending')
        ->orderBy('id','DESC')
        ->first();
        $delivery_date=@$ordersssss->delivery_date;
        
        @$today=date('Y-m-d');
        if(@$delivery_date > @$today)
        {
        $order_status="Active";
        }
        else
        {
        $order_status="Inactive";
        }
    
        if($ongoings->order_status == "Cancelled"){
            $order_status="Cancelled";
        }
    
            $repeat_orderss=explode(",",trim($ongoings->repeat_orders));
            $total_delivery_week=count($repeat_orderss)*$ongoings->total_delivery;
            
            $data[]=array(
            'cart_id'=>$ongoings->cart_id,
            'order_date'=>$ongoings->order_date,
            'delivery_date'=>$ongoings->delivery_date,
            'total_delivery'=>$ongoings->total_delivery,
            'store_order_id'=>$ongoings->store_order_id, 
            'product_name'=>$ongoings->product_name, 
            'total_mrp'=>($ongoings->price*$total_delivery_week), 
            'repeat_orders'=>$ongoings->repeat_orders,
            'order_status'=>$order_status,
            );
        }    
                
        if(!empty($data)){
        $message = array('status'=>'1', 'message'=>'My All Subscription Orders', 'data'=>$data);
        
            return $message;
        }
        else{
            $message = array('status'=>'1', 'message'=>'No Orders Yet' , 'data'=>[]);
            return $message;
        }
                  
                  
  }     
  
    
    
  public function total_deliveries()
    { 
        $ongoing = DB::table('tbl_total_deliveries')
        ->where('status','=',0)
        ->orderBy('total_deliveries', 'ASC')
        ->get();
      
      if(count($ongoing)>0){
      foreach($ongoing as $ongoings){
          
           $data[]=array('total_deliveries'=>"$ongoings->total_deliveries",
                         'type_name'=>"$ongoings->types"); 
      }
      $message = array('status'=>'1', 'message'=>'Total deliveries', 'data'=>$data);
            return $message;
        }
        else{
            $message = array('status'=>'1', 'message'=>'No Yet' , 'data'=>[]);
            return $message;
        }
           
    
    }
    
    
    // Repeat order functionality Code
    
    
 function repeated_order(Request $request)
    {
        $cart_id = trim($request->cart_id);
        $user_id = trim($request->user_id);
        $replace_status=trim($request->replace_status);
        
        
        if(!empty($cart_id) && !empty($user_id) && ($replace_status == 0 ||  $replace_status == 1) ){
    
        $orders_detailsss = DB::table('store_orders')
        ->where('repeated_order_cart','=',$cart_id)
        ->where('order_cart_id','=','incart')
        ->get();
        
        if(count($orders_detailsss) === 0 ){
            
        $orders_details = DB::table('store_orders')
        ->where('order_cart_id','=',$cart_id)
        ->get();
        
        
        //$replace_status 0 : replace , 1 : update
        if($replace_status == 0)
        {
         $delete = DB::table('store_orders')
        ->where('store_approval',$user_id)
        ->where('order_cart_id', 'incart')
        ->delete();  
        }
        
        
        foreach($orders_details as $ordersdetails)
        {
        
        //delete cart product duplicate
        $delete = DB::table('store_orders')
        ->where('store_approval',$user_id)
        ->where('varient_id',$ordersdetails->varient_id)
        ->where('order_cart_id', 'incart')
        ->delete();
        
        
        $varient_details = DB::table('store_products')
        ->where('varient_id','=',$ordersdetails->varient_id)
        ->first();
        
        $repeat_orderss=explode(",",trim($ordersdetails->repeat_orders));
        $total_mrp=count($repeat_orderss)*$varient_details->price;
        

        $store_orders = DB::table('store_orders')
        ->insertGetId([
        'product_name'=>$ordersdetails->product_name,
        'varient_image'=>$ordersdetails->varient_image,
        'quantity'=>$ordersdetails->quantity,
        'unit'=>$ordersdetails->unit,
        'varient_id'=>$ordersdetails->varient_id,
        'qty'=>$ordersdetails->qty,
        'price'=>$varient_details->price,
        'total_mrp'=>$total_mrp,
        'order_cart_id'=>'incart',
        'order_date'=>date('Y-m-d H:i:s'),
        'repeat_orders'=>$ordersdetails->repeat_orders,
        'store_approval'=>$user_id,
        'store_id'=>$ordersdetails->store_id,
        'description'=>$ordersdetails->description,
        'tx_per'=>$ordersdetails->tx_per,
        'price_without_tax'=>$varient_details->price,
        'tx_price'=>$ordersdetails->tx_price,
        'type'=>$ordersdetails->type,
        'repeated_order_cart'=>$ordersdetails->order_cart_id,
        'buying_price'=>$ordersdetails->buying_price
        ]);    
            
        }
        
        $message = array('status'=>'1', 'message'=>'Repeated order added sucessfully');
        return $message;
        }else
        {
        $message = array('status'=>'2', 'message'=>'Your order is already added in the cart');
        return $message;
        }
        
        }else
        {
        $message = array('status'=>'2', 'message'=>'Bad request');
        return $message;    
        }
     
        
    }
    
    
    function cancelledproductorder(Request $request)
    {
        
        $cart_id = trim($request->cart_id);
        $user_id = trim($request->user_id);
        // $store_order_id=trim($request->store_order_id);
        $cancel_reason=trim($request->cancel_reason);
        if(!empty($cart_id) && !empty($user_id)) {
        
        $today_date=date('Y-m-d');
        
        $orders_data = DB::table('orders')
        ->where('cart_id', $cart_id)
        ->where('order_status', 'Pending')
        // ->where('delivery_date','>',$today_date)
        // ->where('si_payment_flag', 'no')
        // ->where('processing_product','!=','1')
        ->update(['order_status'=>"Cancelled",
        'cancel_reason'=>$cancel_reason,
        'cancelled_datetime'=>date('Y-m-d H:i:s')]);
        
        $user_details = DB::table('users')
        ->where('id',$user_id)
        ->orderBy('id','DESC')
        ->first();
        
        $orders_details = DB::table('orders')
        ->where('cart_id',$cart_id)
        ->first();
        
        $store_details = DB::table('store')
        ->where('id',$orders_details->store_id)
        ->first();
        
        // After cancelled order return wallet amount only Card &  
        if($orders_details->payment_method == 'Card' || $orders_details->payment_method == 'Wallet')
        {
        $autual_wallet=$user_details->wallet;
        $order_amt=$orders_details->total_products_mrp;
        $wallet=$autual_wallet+$order_amt;
        $updateuser_wallet_amt = DB::table('users')
        ->where('id',$user_id)
        ->update(['wallet'=>$wallet]);
        
        $payment_deduction = DB::table('tbl_payment_deduction_log')
        ->insertGetId([
        'user_id'=>$user_id,    
        'cart_id'=>$orders_details->cart_id,
        'amount'=>$order_amt,
        'payment_status'=>'Success',
        'payment_method'=>'CancelCash',
        'group_cart_id'=>$orders_details->group_cart_id,
        ]); 
        
        $wallet = new Wallet();
        $wallet->user_id =$user_id;
        $wallet->wallet_amount = $order_amt;
        $wallet->wallet_description ="";
        $wallet->cart_id=$orders_details->cart_id;
        $wallet->wallet_name ="Cancel Order";  
        $wallet->reward_wallet_id ="";
        $wallet->wallet_type="Cash Wallet";  
        $wallet->wallet_dis_name="Refund";
        $wallet->order_cancel="yes";  
        $wallet->save();
        
        
        }
        
        $user_phone=$user_details->user_phone;
        $user_name=$user_details->name;
        $user_email=$user_details->email;
        $store_email=$store_details->email;
        $store_n=$store_details->store_name;
        $store_phone=$store_details->phone_number;
        $prod_name="";
        $price2="";

        if($orders_data){
       
        $user_phone=$user_details->user_phone;       
               
        //mail    
        $this->ordercancelMail($cart_id);
        //notification
        $this->notificatonordercancelled($cart_id);
        //SMS
        $this->ordercancelledsms($cart_id,$user_phone);
        
        // $this->ordercancelMailstore($cart_id,$user_phone,$user_name,$store_email,$store_n,$prod_name, $price2,$store_order_id);
            
        // $this->ordercancelled($cart_id,$user_phone,$user_name,$prod_name, $price2);
        // $this->ordercancelledstore($cart_id,$user_phone,$store_phone,$user_name,$prod_name,$price2);
        
        $message = array('status'=>'1', 'message'=>'This order is cancelled successfully.');
        return $message;   
        }
        else
        {
        $message = array('status'=>'2', 'message'=>'This order is not cancelled.');
        return $message;   
        }
        
        }else
        {
        $message = array('status'=>'2', 'message'=>'Bad request');
        return $message;    
        }
        
    }
    
    
    function cancelorderreason(Request $request)
    {
     
    $cancel_reason = DB::table('cancel_for')
    ->get(); 
    
    $message = array('status'=>'1', 'message'=>'Cancelled order reason.','cancel_reason'=>$cancel_reason);
    return $message;     
        
    }
    
    
    
    
    public function order_details(Request $request)
    {
      $user_id = $request->user_id;
      $cart_id = $request->cart_id;
      $ongoing = DB::table('orders')
          //  ->join('store','orders.store_id','=','store.id')
            ->join('users','orders.user_id','=','users.id')
             ->join('address','orders.address_id','=','address.address_id')
             ->leftJoin('delivery_boy', 'orders.dboy_id', '=', 'delivery_boy.dboy_id')
              ->where('orders.cart_id',$cart_id)
              ->where('orders.order_status', '!=', 'NULL')
              ->where('orders.payment_method', '!=', NULL)
              ->orderBy('orders.order_id', 'DESC')
               ->first();
    //dd($ongoing); 
    //   if(count($ongoing)>0){
    //   foreach($ongoing as $ongoings){
    
    $ongoings=$ongoing;
      $order = DB::table('store_orders')
            ->where('order_cart_id',$ongoing->cart_id)
            ->get();
            
    //   $order_subscription = DB::table('subscription_order')
    //         ->where('cart_id',$ongoings->cart_id)
    //         ->get();    
         $order = DB::select("SELECT `store_order_id`, `product_name`, `varient_image`, `quantity`, `unit`, `varient_id`, `qty`, (price/qty) as price, `total_mrp`, `order_cart_id`, `order_date`, `repeat_orders`, `store_approval`, `store_id`, `description`, `tx_per`, `price_without_tax`, `tx_price`, `tx_name`, `type` FROM `store_orders` WHERE order_cart_id='$ongoings->cart_id'");
       
       $ongoings->discountonmrp=$ongoings->total_products_mrp - $ongoings->price_without_delivery; 
       $ongoings->total_items=count($order);
       foreach($order as $orderssss){
           $checkstore= DB::Table('orders')
                 ->where('cart_id',$ongoings->cart_id)
                 ->first();
           $getrating = DB::table('product_rating')
                          ->where('varient_id',$orderssss->varient_id)
                          ->where('user_id',$user_id)
                          ->where('store_id',$checkstore->store_id)
                          ->first(); 
                   if($getrating) {
                      
                    $orderssss->rating=$getrating->rating; 
                     $orderssss->rating_description=$getrating->description;
                 } 
                 else{
                      $orderssss->rating=NULL; 
                     $orderssss->rating_description=NULL;
                 }     
         
       }           
        
        
        $ordersss = DB::table('store_orders')
        ->where('order_cart_id',$ongoings->cart_id)
        ->get();
        $total_price=0;
        foreach($ordersss as $stores)
        {
        $repeat_orderss=explode(",",trim($stores->repeat_orders));
        $total_delivery_week=count($repeat_orderss)*$ongoings->total_delivery;
        $total_price=$total_price+($stores->price*$total_delivery_week);
        }
            
        if($ongoings->payment_method == 'Card'){
        $payment_method='Card Payment';  
        }else
        {
          $payment_method=$ongoings->payment_method;
        }
        
        
      $orders_data=array();
       foreach($order as $order_ss)
       {
        $date_today=date('Y-m-d');   
        $subscription_order_o = DB::table('subscription_order')
        ->where('store_order_id',$order_ss->store_order_id)
        ->where('delivery_date','>=',$date_today)
        ->where('order_status','Pending')
        ->first();
        $next_delivery_date=@$subscription_order_o->delivery_date;
        if(!empty($next_delivery_date)){
        $order_status_delivery="Active";
        }else
        {
            $subscription_order_completed = DB::table('subscription_order')
            ->where('store_order_id',$order_ss->store_order_id)
            ->where('order_status','Completed')
            ->get();
            $subscription_order_pending = DB::table('subscription_order')
            ->where('store_order_id',$order_ss->store_order_id)
            ->where('order_status','Pending')
            ->get();
            if(count($subscription_order_completed) > 0 || count($subscription_order_pending) > 0)
            {
            $order_status_delivery="Completed";
            }else
            {
            $order_status_delivery="Cancelled";   
            }
        }
        
            $dataasss=DB::table('product_varient')
            ->select('*')
            ->join('product','product.product_id','=','product_varient.product_id')
            ->where('product_varient.varient_id','=',$order_ss->varient_id)
            ->first();
          
          $order_status_delivery=$ongoings->order_status;
          
           $store_orders_personalized=DB::table('store_orders_personalized')
            ->select('*')
            ->where('store_order_id','=',$order_ss->store_order_id)
            ->get();
            
                        
            // Get the client's IP address from the request object
            $ipAddress = $request->ip();
            
            // Make a GET request to the ip-api.com API to get timezone information
            $client = new Client();
            $response = $client->get("http://ip-api.com/json/{$ipAddress}");
            
            // Check if the request was successful
            if ($response->getStatusCode() == 200) {
            $datasss = json_decode($response->getBody());
            // Extract the timezone information from the response
            $timezone = $datasss->timezone;
            }else
            {
            $timezone="";   
            }
            
            $cureentDate=$order_ss->order_date;
            $date = new DateTime($cureentDate);
            $date->setTimezone(new DateTimeZone($timezone)); 
            $OrderDate=$date->format('Y-m-d H:i:s');
            
          
          $orders_data=array(
                "store_order_id"=>$order_ss->store_order_id,
                "product_name"=>$order_ss->product_name,
                "varient_image"=>$order_ss->varient_image,
                "thumbnail"=>@$dataasss->thumbnail,
                "quantity"=>$order_ss->quantity,
                "unit"=>$order_ss->unit,
                "varient_id"=>$order_ss->varient_id,
                "qty"=>$order_ss->qty,
                "price"=>$order_ss->price,
                "total_mrp"=>$order_ss->total_mrp,
                "order_cart_id"=>$order_ss->order_cart_id,
                "order_date"=>$order_ss->order_date,
                "timezone_order_date"=>$OrderDate,
                "repeat_orders"=>$order_ss->repeat_orders,
                "store_approval"=>$order_ss->store_approval,
                "store_id"=>$order_ss->store_id,
                "description"=>$order_ss->description,
                "tx_per"=>$order_ss->tx_per,
                "price_without_tax"=>$order_ss->price_without_tax,
                "tx_price"=>$order_ss->tx_price,
                "tx_name"=>$order_ss->tx_name,
                "type"=>$order_ss->type,
                "rating"=>$order_ss->rating,
                "rating_description"=>$order_ss->rating_description,
                "next_delivery_date"=>$next_delivery_date,
                "order_status_delivery"=>$order_status_delivery,
                "store_orders_personalized"=>$store_orders_personalized
              ); 
       }
        
      
            
        
        
        
            
        $data[]=array(
            'user_name'=>$ongoings->receiver_name,
            'to_name'=>$ongoings->to_name,
            'delivery_address'=>$ongoings->house_no.','.$ongoings->society.','.$ongoings->city.','.$ongoings->landmark.','.$ongoings->state,
            //'store_name'=>$ongoings->store_name,
           // 'store_owner'=>$ongoings->employee_name, 
          //  'store_phone'=>$ongoings->phone_number, 
          //  'store_email'=>$ongoings->email, 
           // 'store_address'=>$ongoings->address ,
            'order_status'=>$ongoings->order_status, 
            'delivery_date'=>$ongoings->delivery_date, 
            'time_slot'=>$ongoings->time_slot,
            // 'payment_method'=>$ongoings->payment_method,
            'payment_method'=>$payment_method,
            'payment_status'=>$ongoings->payment_status,
            'paid_by_wallet'=>$ongoings->paid_by_wallet, 
            'cart_id'=>$ongoings->cart_id ,
            'total_products_mrp'=>$ongoings->total_products_mrp,
            'total_price'=>round($total_price,2),
            'delivery_charge'=>$ongoings->delivery_charge,
            'rem_price'=>$ongoings->rem_price,
            'coupon_discount'=>$ongoings->coupon_discount,
            'dboy_name'=>$ongoings->boy_name,
            'dboy_phone'=>$ongoings->boy_phone,
            'price_without_delivery'=>round($total_price,2),
            'avg_tax_per'=>$ongoings->avg_tax_per,
            'total_tax_price'=>$ongoings->total_tax_price,
            'user_id'=>$ongoings->user_id,
            // 'total_products_mrp'=>round($total_price,2),
            // 'discountonmrp'=> abs($ongoings->discountonmrp),
            'discountonmrp'=>0,
            'cancelling_reason'=>$ongoings->cancelling_reason,
            'order_date'=>$ongoings->order_date,
            'dboy_id'=>$ongoings->dboy_id,
            'user_signature'=>$ongoings->user_signature,
            'coupon_id'=>$ongoings->coupon_id,
            'dboy_incentive'=>$ongoings->dboy_incentive,
            'total_items'=>$ongoings->total_items,
            'is_subscription'=>$ongoings->is_subscription,
            'total_delivery'=>$ongoings->total_delivery,
            'repeat_orders'=>$ongoings->repeat_orders,
            'si_sub_ref_no'=>$ongoings->si_sub_ref_no,
            'si_order'=>$ongoings->si_order,
            'bank_id'=>$ongoings->bank_id,
            'cancel_reason'=>$ongoings->cancel_reason,
            'created_datetime'=>$ongoings->created_date,
            'processing_datetime'=>$ongoings->processing_datetime,
            'ready_for_pickup_datetime'=>$ongoings->ready_for_pickup_datetime,
            'out_of_delivery_datetime'=>$ongoings->out_of_delivery_datetime,
            'complete_delivery_datetime'=>$ongoings->complete_delivery_datetime,
            'refund_datetime'=>$ongoings->refund_datetime,
            'cancelled_datetime'=>$ongoings->cancelled_datetime,
            'group_cart_id'=>$ongoings->group_cart_id,
            'data'=>$orders_data,); 
        // }
        $message = array('status'=>'1', 'message'=>'My All orders', 'data'=>$data);
            return $message;
    }    
         
         
   public function checkout_order_details(Request $request)
    {
      $user_id = $request->user_id;
      $group_cart_id = $request->group_cart_id;
      
    $ordersongoing = DB::table('orders')
    ->where('orders.group_cart_id',$group_cart_id)
    ->orderBy('orders.order_id', 'DESC')
    ->get();
    
    $data=array();
    $delivery_fee_amt=0;
    $total_order_amt=0;
    $total_coupon_discount=0;
    $payment_statuss=0;
    $paid_by_wallet=0;
    foreach($ordersongoing as $ordersongoings)
    {
      $cart_id=$ordersongoings->cart_id;
      $ongoing = DB::table('orders')
          //  ->join('store','orders.store_id','=','store.id')
            ->join('users','orders.user_id','=','users.id')
             ->join('address','orders.address_id','=','address.address_id')
             ->leftJoin('delivery_boy', 'orders.dboy_id', '=', 'delivery_boy.dboy_id')
              ->where('orders.cart_id',$cart_id)
              ->where('orders.order_status', '!=', 'NULL')
              ->where('orders.payment_method', '!=', NULL)
              ->orderBy('orders.order_id', 'DESC')
               ->first();
    
        $ongoings=$ongoing;
        $order = DB::table('store_orders')
        ->where('order_cart_id',$ongoing->cart_id)
        ->get();
        
        $order = DB::select("SELECT `store_order_id`, `product_name`, `varient_image`, `quantity`, `unit`, `varient_id`, `qty`, (price/qty) as price, `total_mrp`, `order_cart_id`, `order_date`, `repeat_orders`, `store_approval`, `store_id`, `description`, `tx_per`, `price_without_tax`, `tx_price`, `tx_name`, `type` FROM `store_orders` WHERE order_cart_id='$ongoings->cart_id'");
        
        $ongoings->discountonmrp=$ongoings->total_products_mrp - $ongoings->price_without_delivery; 
        $ongoings->total_items=count($order);
        foreach($order as $orderssss){
           $checkstore= DB::Table('orders')
                 ->where('cart_id',$ongoings->cart_id)
                 ->first();
           $getrating = DB::table('product_rating')
                          ->where('varient_id',$orderssss->varient_id)
                          ->where('user_id',$user_id)
                          ->where('store_id',$checkstore->store_id)
                          ->first(); 
                   if($getrating) {
                      
                    $orderssss->rating=$getrating->rating; 
                     $orderssss->rating_description=$getrating->description;
                 } 
                 else{
                      $orderssss->rating=NULL; 
                     $orderssss->rating_description=NULL;
                 }     
         
       }           
        
        
        $ordersss = DB::table('store_orders')
        ->where('order_cart_id',$ongoings->cart_id)
        ->get();
        $total_price=0;
        foreach($ordersss as $stores)
        {
        $repeat_orderss=explode(",",trim($stores->repeat_orders));
        $total_delivery_week=count($repeat_orderss)*$ongoings->total_delivery;
        $total_price=$total_price+($stores->price*$total_delivery_week);
        }
            
        if($ongoings->payment_method == 'Card'){
        $payment_method='Card Payment';  
        }else
        {
          $payment_method=$ongoings->payment_method;
        }
        
        
      $orders_data=array();
       foreach($order as $order_ss)
       {
        $date_today=date('Y-m-d');   
        $subscription_order_o = DB::table('subscription_order')
        ->where('store_order_id',$order_ss->store_order_id)
        ->where('delivery_date','>=',$date_today)
        ->where('order_status','Pending')
        ->first();
        $next_delivery_date=@$subscription_order_o->delivery_date;
        if(!empty($next_delivery_date)){
        $order_status_delivery="Active";
        }else
        {
            $subscription_order_completed = DB::table('subscription_order')
            ->where('store_order_id',$order_ss->store_order_id)
            ->where('order_status','Completed')
            ->get();
            $subscription_order_pending = DB::table('subscription_order')
            ->where('store_order_id',$order_ss->store_order_id)
            ->where('order_status','Pending')
            ->get();
            if(count($subscription_order_completed) > 0 || count($subscription_order_pending) > 0)
            {
            $order_status_delivery="Completed";
            }else
            {
            $order_status_delivery="Cancelled";   
            }
        }
        
            $dataasss=DB::table('product_varient')
            ->select('*')
            ->join('product','product.product_id','=','product_varient.product_id')
            ->where('product_varient.varient_id','=',$order_ss->varient_id)
            ->first();
          
          
          $store_orders_personalized=DB::table('store_orders_personalized')
            ->select('*')
            ->where('store_order_id','=',$order_ss->store_order_id)
            ->get();
          
          $order_status_delivery=$ongoings->order_status;
          
          $orders_data=array(
                "store_order_id"=>$order_ss->store_order_id,
                "product_name"=>$order_ss->product_name,
                "varient_image"=>$order_ss->varient_image,
                "thumbnail"=>@$dataasss->thumbnail,
                "quantity"=>$order_ss->quantity,
                "unit"=>$order_ss->unit,
                "varient_id"=>$order_ss->varient_id,
                "qty"=>$order_ss->qty,
                "price"=>$order_ss->price,
                "total_mrp"=>$order_ss->total_mrp,
                "order_cart_id"=>$order_ss->order_cart_id,
                "order_date"=>$order_ss->order_date,
                "repeat_orders"=>$order_ss->repeat_orders,
                "store_approval"=>$order_ss->store_approval,
                "store_id"=>$order_ss->store_id,
                "description"=>$order_ss->description,
                "tx_per"=>$order_ss->tx_per,
                "price_without_tax"=>$order_ss->price_without_tax,
                "tx_price"=>$order_ss->tx_price,
                "tx_name"=>$order_ss->tx_name,
                "type"=>$order_ss->type,
                "rating"=>$order_ss->rating,
                "rating_description"=>$order_ss->rating_description,
                "next_delivery_date"=>$next_delivery_date,
                "order_status_delivery"=>$order_status_delivery,
                "store_orders_personalized"=>$store_orders_personalized
              ); 
       }
        
        
        
        
        
        $paid_by_wallet=$paid_by_wallet+$ongoings->paid_by_wallet;    
        $data[]=array(
            'user_name'=>$ongoings->receiver_name,
            'to_name'=>$ongoings->to_name,
            'delivery_address'=>$ongoings->house_no.','.$ongoings->society.','.$ongoings->city.','.$ongoings->landmark.','.$ongoings->state,
            //'store_name'=>$ongoings->store_name,
           // 'store_owner'=>$ongoings->employee_name, 
          //  'store_phone'=>$ongoings->phone_number, 
          //  'store_email'=>$ongoings->email, 
           // 'store_address'=>$ongoings->address ,
            'order_status'=>$ongoings->order_status, 
            'delivery_date'=>$ongoings->delivery_date, 
            'time_slot'=>$ongoings->time_slot,
            // 'payment_method'=>$ongoings->payment_method,
            'payment_method'=>$payment_method,
            'payment_status'=>$ongoings->payment_status,
            'paid_by_wallet'=>$ongoings->paid_by_wallet, 
            'cart_id'=>$ongoings->cart_id ,
            'total_products_mrp'=>$ongoings->total_products_mrp,
            'total_price'=>round($total_price,2),
            'delivery_charge'=>$ongoings->delivery_charge,
            'rem_price'=>$ongoings->rem_price,
            'coupon_discount'=>$ongoings->coupon_discount,
            'dboy_name'=>$ongoings->boy_name,
            'dboy_phone'=>$ongoings->boy_phone,
            'price_without_delivery'=>round($total_price,2),
            'avg_tax_per'=>$ongoings->avg_tax_per,
            'total_tax_price'=>$ongoings->total_tax_price,
            'user_id'=>$ongoings->user_id,
            // 'total_products_mrp'=>round($total_price,2),
            'discountonmrp'=> $ongoings->discountonmrp,
            'cancelling_reason'=>$ongoings->cancelling_reason,
            'order_date'=>$ongoings->order_date,
            'dboy_id'=>$ongoings->dboy_id,
            'user_signature'=>$ongoings->user_signature,
            'coupon_id'=>$ongoings->coupon_id,
            'dboy_incentive'=>$ongoings->dboy_incentive,
            'total_items'=>$ongoings->total_items,
            'is_subscription'=>$ongoings->is_subscription,
            'total_delivery'=>$ongoings->total_delivery,
            'repeat_orders'=>$ongoings->repeat_orders,
            'si_sub_ref_no'=>$ongoings->si_sub_ref_no,
            'si_order'=>$ongoings->si_order,
            'bank_id'=>$ongoings->bank_id,
            'cancel_reason'=>$ongoings->cancel_reason,
            'data'=>$orders_data); 
            
            $delivery_fee_amt=($delivery_fee_amt+($ongoings->delivery_charge));
            $total_order_amt=($total_order_amt+($ongoings->total_products_mrp));
            $total_coupon_discount=($total_coupon_discount+($ongoings->coupon_discount));
            $payment_statuss=$payment_method;
            

         }
        
        $message = array(
        'status'=>'1', 
        'message'=>'My All orders', 
        'total_order_amt'=>$total_order_amt,
        'delivery_fee_amt'=>$delivery_fee_amt,
        'cart_paid_by_wallet'=>$paid_by_wallet,
        'total_coupon_discount'=>$total_coupon_discount,
        'payment_statuss'=>$payment_statuss,
        'data'=>$data
        );
            return $message;
    }             
                  
    
    
    
    
    
    
    
    
    
    
    
    
}