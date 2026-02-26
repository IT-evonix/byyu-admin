<?php

namespace App\Http\Controllers\Store;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use Carbon\Carbon;
use App\Traits\SendSms;
use App\Traits\SendMail;
use App\Traits\SendInapp;
use Auth;

class AssignorderControllerSubscription extends Controller
{
    use SendSms;
    use SendInapp;
    use SendMail;
    public function assignedorders(Request $request)
    {
        $title = "Order section (Today)";
         $email=Auth::guard('store')->user()->email;
    	 $store= DB::table('store')
    	 		   ->where('email',$email)
    	 		   ->first();
    	 $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
          $date = date('Y-m-d');      
        
         /*$ord =DB::table('orders')
             ->join('users', 'orders.user_id', '=','users.id')
             ->join('store','orders.store_id','=','store.id')
             ->join('address', 'orders.address_id', '=','address.address_id')
             ->leftjoin('delivery_boy', 'orders.dboy_id','=','delivery_boy.dboy_id')
             ->where('orders.store_id',$store->id)
             ->where('orders.delivery_date',$date)
             ->where('orders.is_subscription','=',1)
             ->where('payment_method', '!=', NULL)
             ->where('orders.order_status','!=','cancelled')
			->where('orders.order_status','!=','Completed')
             ->get();*/
             
        $ord = DB::table('orders')
        ->select('subscription_order.id as subscription_id','subscription_order.order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'delivery_boy.boy_city', 'delivery_boy.boy_loc', 'delivery_boy.store_dboy_id')
        ->join('users','orders.user_id','=','users.id')
        ->join('store','orders.store_id','=','store.id')
        ->join('address','orders.address_id','=','address.address_id')
        ->join('subscription_order','orders.order_id','=','subscription_order.order_id')
        ->leftjoin('delivery_boy','delivery_boy.dboy_id','=','subscription_order.dboy_id')
        ->where('subscription_order.order_status','!=','Completed')
        ->where('subscription_order.order_status','!=','Cancelled')
        ->where('subscription_order.order_status','!=','Pause')
        ->where('orders.is_subscription','=',1)
        ->where('subscription_order.delivery_date',$date)
        ->where('orders.store_id',$store->id)
        ->where('orders.payment_method','!=', NULL)
        ->where('orders.store_id','!=', 0)
        ->paginate(150);        
             
             
         $details  =   DB::table('orders')
    	                ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
    	               ->where('orders.store_id',$store->id)
    	               ->where('store_orders.store_approval',1)
    	               ->where('orders.is_subscription','=',1)
    	               ->get();         
                
           $nearbydboy = DB::table('delivery_boy')
                ->join('store_delivery_boy','delivery_boy.dboy_id','=','store_delivery_boy.ad_dboy_id')
                ->leftJoin('orders', 'delivery_boy.dboy_id', '=', 'orders.dboy_id') 
                ->select("delivery_boy.boy_name","delivery_boy.dboy_id","delivery_boy.lat","delivery_boy.lng","delivery_boy.boy_city",DB::raw("Count(orders.order_id)as count"),DB::raw("6371 * acos(cos(radians(".$store->lat . ")) 
                * cos(radians(delivery_boy.lat)) 
                * cos(radians(delivery_boy.lng) - radians(" . $store->lng . ")) 
                + sin(radians(" .$store->lat. ")) 
                * sin(radians(delivery_boy.lat))) AS distance"))
               ->groupBy("delivery_boy.boy_name","delivery_boy.dboy_id","delivery_boy.lat","delivery_boy.lng","delivery_boy.boy_city")
               ->where('delivery_boy.boy_city', $store->city)
               ->orderBy('distance')
               ->get();  	       
       return view('store.orders_sub.assignedorders', compact('title','logo','ord','store','details','nearbydboy'));         
    }
        
    
  public function orders(Request $request)
    {
          $title = "Order section (Next Day)";
		 $date = date('Y-m-d');
         $day = 1;
         $next_date = date('Y-m-d', strtotime($date.' + '.$day.' days'));
         $email=Auth::guard('store')->user()->email;
    	 $store= DB::table('store')
    	 		   ->where('email',$email)
    	 		   ->first();
    	 $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
                
            // $ord =DB::table('orders')
            // ->join('users', 'orders.user_id', '=','users.id')
            // ->join('store','orders.store_id','=','store.id')
            // ->join('address', 'orders.address_id', '=','address.address_id')
            // ->leftjoin('delivery_boy', 'orders.dboy_id','=','delivery_boy.dboy_id')
            // ->where('orders.store_id',$store->id)
            // ->where('orders.delivery_date', $next_date)
            // ->where('orders.order_status','!=','cancelled')
            // ->where('orders.order_status','!=','Completed')
            // ->where('orders.is_subscription','=',1)
            // ->where('payment_method', '!=', NULL)
            // ->get();
             
             
            $ord = DB::table('orders')
            ->select('subscription_order.id as subscription_id','subscription_order.order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'delivery_boy.boy_city', 'delivery_boy.boy_loc', 'delivery_boy.store_dboy_id')
            ->join('users','orders.user_id','=','users.id')
            ->join('store','orders.store_id','=','store.id')
            ->join('address','orders.address_id','=','address.address_id')
            ->join('subscription_order','orders.order_id','=','subscription_order.order_id')
            ->leftjoin('delivery_boy','delivery_boy.dboy_id','=','subscription_order.dboy_id')
            ->where('subscription_order.order_status','!=','Completed')
            ->where('subscription_order.order_status','!=','Cancelled')
            ->where('subscription_order.order_status','!=','Pause')
            ->where('orders.is_subscription','=',1)
            ->where('subscription_order.delivery_date',$next_date)
            ->where('orders.store_id',$store->id)
            ->where('orders.payment_method','!=', NULL)
            ->where('orders.store_id','!=', 0)
            ->paginate(150);  
             
             
            $details  =   DB::table('orders')
            ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
            ->where('orders.store_id',$store->id)
            ->where('store_orders.store_approval',1)
            ->where('orders.is_subscription','=',1)
            ->get();            
            $store_id = $store->id;
    	 		   
    	 $nearbydboy = DB::table('delivery_boy')
                ->join('store_delivery_boy','delivery_boy.dboy_id','=','store_delivery_boy.ad_dboy_id')
                ->leftJoin('orders', 'delivery_boy.dboy_id', '=', 'orders.dboy_id') 
                ->select("delivery_boy.boy_name","delivery_boy.dboy_id","delivery_boy.lat","delivery_boy.lng","delivery_boy.boy_city",DB::raw("Count(orders.order_id)as count"),DB::raw("6371 * acos(cos(radians(".$store->lat . ")) 
                * cos(radians(delivery_boy.lat)) 
                * cos(radians(delivery_boy.lng) - radians(" . $store->lng . ")) 
                + sin(radians(" .$store->lat. ")) 
                * sin(radians(delivery_boy.lat))) AS distance"))
               ->groupBy("delivery_boy.boy_name","delivery_boy.dboy_id","delivery_boy.lat","delivery_boy.lng","delivery_boy.boy_city")
               ->where('delivery_boy.boy_city', $store->city)
               ->orderBy('distance')
               ->get();  	     
       return view('store.orders_sub.orders', compact('title','logo','ord','store','details', 'nearbydboy'));         
    }    

   
   
   
       
    public function confirm_order(Request $request)
    {
       $cart_id= $request->cart_id;
       $gt_orders =DB::table('orders')
                  ->join('address','orders.address_id','=','address.address_id')
                  ->select('address.lat', 'address.lng')
                  ->where('orders.cart_id',$cart_id)
                  ->first();
       $dboy_id = $request->dboy_id;
        $email=Auth::guard('store')->user()->email;
    	 $store= DB::table('store')
    	 		   ->where('email',$email)
    	 		   ->first();
        $store_id = $store->id;  
        $curr = DB::table('currency')
             ->first();      
        
          $orr =   DB::table('orders')
                ->where('cart_id',$cart_id)
                ->first();
           $userssss =  DB::table('users')
                ->where('id',$orr->user_id)
                ->first();      
         $user_phone=$userssss->user_phone; 
         $user_name = $userssss->name;
          $v = DB::table('store_orders')
 		   ->where('order_cart_id',$cart_id)
 		   ->get(); 
 		  $nearbydboy = DB::table('store_delivery_boy')
                ->select("store_delivery_boy.ad_dboy_id",DB::raw("6371 * acos(cos(radians(".$gt_orders->lat . ")) 
                * cos(radians(store_delivery_boy.lat)) 
                * cos(radians(store_delivery_boy.lng) - radians(" . $gt_orders->lng . ")) 
                + sin(radians(" .$gt_orders->lat. ")) 
                * sin(radians(store_delivery_boy.lat))) AS distance"))
               ->groupBy("store_delivery_boy.boy_name","store_delivery_boy.dboy_id","store_delivery_boy.lat","store_delivery_boy.lng","store_delivery_boy.boy_city")
               ->where('store_delivery_boy.store_id' ,$store_id) 
               ->where('store_delivery_boy.status','1')
               ->orderBy('distance')
               ->first();  	
               
               
        $getDDevice = DB::table('delivery_boy')
                         ->where('dboy_id', $dboy_id)
                        ->select('device_id','boy_name','dboy_id')
                        ->first();  
 		    
 		 foreach($v as $vs){
                $qt = $vs->qty;
               $pr = DB::table('store_products')
            ->join('product_varient','store_products.varient_id','=','product_varient.varient_id') 
            ->join('product','product_varient.product_id','=','product.product_id')
           ->where('store_products.varient_id',$vs->varient_id)
           ->where('store_products.store_id',$store_id)
           ->first();
           
            $stoc = DB::table('store_products')
                    ->where('varient_id',$vs->varient_id)
                    ->where('store_id',$store_id) 
                    ->first();
           
           
             }
    
         
 
       $orderconfirm = DB::table('orders')
                    ->where('cart_id',$cart_id)
                    ->where('order_status','!=','Pause')
                    ->where('order_status','!=','Cancelled')
                    ->update(['order_status'=>'Confirmed',
                    'dboy_id'=>$nearbydboy->ad_dboy_id]);
                    
          $v = DB::table('store_orders')
 		   ->where('order_cart_id',$cart_id)
 		   ->get();  
 		   
         if($orderconfirm){
             
             $cart_status=DB::table('cart_status')
                         ->where('cart_id',$cart_id)
                         ->first();
            if($cart_status){             
             $cart_status=DB::table('cart_status')
                         ->where('cart_id',$cart_id)
                        ->update(['confirm'=>Carbon::now()]);
            }  
              //send sms and app notification to user//
              $sms = DB::table('notificationby')
                       ->select('sms','app')
                       ->where('user_id',$orr->user_id)
                       ->first();
            $sms_status = $sms->sms;
                if($sms_status == 1){
                //$codorderplaced = $this->orderconfirmedsms($cart_id,$user_phone,$orr);
                }
            
            if($sms->app == 1){
            //$confirmedinappuser = $this->orderconfirmedinapp($cart_id,$user_phone,$orr);
            }
            //$confirmedinappdriver = $this->orderconfirmedinappdriver($getDDevice,$cart_id,$user_phone,$orr,$curr);
             
                
                $cart_status=DB::table('cart_status')
                         ->where('cart_id',$cart_id)
                         ->first();
            if($cart_status){             
             $cart_status=DB::table('cart_status')
                         ->where('cart_id',$cart_id)
                        ->update(['confirm'=>Carbon::now()]);
            }
             
        	return redirect()->back()->withSuccess(trans('keywords.Order is confirmed and Assigned to').' '.$getDDevice->boy_name);
              }
    	else{
    	return redirect()->back()->withErrors(trans('keywords.Already Assigned to').' '.$getDDevice->boy_name);
    	} 
    }
            
 public function reassign_order(Request $request)
    {
        
        
        $delivery_unique_code=$request->delivery_unique_code;
        $gt_sub =DB::table('subscription_order')
        ->select('cart_id')
        ->where('delivery_unique_code',$delivery_unique_code)
        ->first();
        
        $cart_id= $gt_sub->cart_id;
       
       if($request->dboy_id != '')
       {
       $gt_orders =DB::table('orders')
                  ->join('address','orders.address_id','=','address.address_id')
                  ->select('address.lat', 'address.lng')
                  ->where('orders.cart_id',$cart_id)
                  ->first();
       $dboy_id = $request->dboy_id;
        $email=Auth::guard('store')->user()->email;
    	 $store= DB::table('store')
    	 		   ->where('email',$email)
    	 		   ->first();
        $store_id = $store->id;  
        $curr = DB::table('currency')
             ->first();      
        
          $orr =   DB::table('orders')
                ->where('cart_id',$cart_id)
                ->first();
           $userssss =  DB::table('users')
                ->where('id',$orr->user_id)
                ->first();      
         $user_phone=$userssss->user_phone; 
         $user_name = $userssss->name;
          $v = DB::table('store_orders')
 		   ->where('order_cart_id',$cart_id)
 		   ->get(); 
 	 	
        $getDDevice = DB::table('delivery_boy')
                        ->where('dboy_id', $dboy_id)
                        ->first();  
 		    
 		 foreach($v as $vs){
                $qt = $vs->qty;
               $pr = DB::table('store_products')
            ->join('product_varient','store_products.varient_id','=','product_varient.varient_id') 
            ->join('product','product_varient.product_id','=','product.product_id')
           ->where('store_products.varient_id',$vs->varient_id)
           ->where('store_products.store_id',$store_id)
           ->first();
           
            $stoc = DB::table('store_products')
                    ->where('varient_id',$vs->varient_id)
                    ->where('store_id',$store_id) 
                    ->first();
              if($stoc){     
                $newstock = $stoc->stock - $qt;     
                $st = DB::table('store_products')
                    ->where('varient_id',$vs->varient_id)
                    ->where('store_id',$store_id)
                    ->update(['stock'=>$newstock]);
              }
           
             }
    
         
 
    //   $orderconfirm = DB::table('orders')
    //                 ->where('cart_id',$cart_id)
    //                 ->update(['order_status'=>'Confirmed',
    //                 'dboy_id'=>$dboy_id]);
    
        //Update Confirmed Order Subscription Order
        
        
        
        // Delivery unique code functionality
          
          
          
        /*$gttt_sub =DB::table('subscription_order')
        ->select('delivery_date','time_slot','user_id','dboy_id')
        ->where('id',$subscription_id)
        ->first();
        
        $gttt_orders =DB::table('orders')
        ->where('cart_id',$cart_id) 
        ->first();
            
        $delivery_unque_check=DB::table('orders')
        ->select('*')
        ->join('address','orders.address_id','=','address.address_id')
        ->join('subscription_order','orders.cart_id','=','subscription_order.cart_id')
        ->where('subscription_order.delivery_date','=',$gttt_sub->delivery_date)
        ->where('subscription_order.time_slot','=',$gttt_sub->time_slot)
        ->where('orders.user_id','=',$gttt_sub->user_id)
        ->where('subscription_order.dboy_id','=',$dboy_id)
        ->where('orders.address_id',$gttt_orders->address_id)
        ->where('subscription_order.delivery_unique_code','!=',null)
        ->get();
            $delivery_unique_code='';
            if(count($delivery_unque_check) == 0)
            {
                
            $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
            $val = "";
            for ($i = 0; $i < 6; $i++){
            $val .= $chars[mt_rand(0, strlen($chars)-1)];
            }
            
            $chars2 = "0123456789";
            $val2 = "";
            for ($i = 0; $i < 4; $i++){
            $val2 .= $chars2[mt_rand(0, strlen($chars2)-1)];
            }        
            
            $cr  = substr(md5(microtime()),rand(0,26),2);
            $delivery_unique_code = $val.$val2.$cr;
            
                
            }
            else
            {
                
             foreach($delivery_unque_check as $deliveryunquecheck)  {  
              $delivery_unique_code=$deliveryunquecheck->delivery_unique_code;
              break;
             }
             
            }
            */
            $orderconfirm = DB::table('subscription_order')
            ->where('delivery_unique_code',$delivery_unique_code)
            ->where('order_status','!=','Pause')
            ->where('order_status','!=','Cancelled')
            ->update(['order_status'=>'Confirmed',
                      'dboy_id'=>$dboy_id]);
            
            
            
            
                    
            $v = DB::table('store_orders')
            ->where('order_cart_id',$cart_id)
            ->get();  

         if($orderconfirm){
              //send sms and app notification to user//
              $sms = DB::table('notificationby')
                       ->select('sms','app')
                       ->where('user_id',$orr->user_id)
                       ->first();
            $sms_status = $sms->sms;
                if($sms_status == 1){
                //$codorderplaced = $this->orderconfirmedsms($cart_id,$user_phone,$orr);
                }

            //Notificaion User & Deiver by MK
            if($sms->app == 1){
            //$confirmedinappuser = $this->orderconfirmedinapp($cart_id,$user_phone,$orr,$delivery_unique_code);
            }
            //$confirmedinappdriver = $this->orderconfirmedinappdriver($getDDevice,$cart_id,$user_phone,$orr,$curr,$delivery_unique_code);

             
             
        	return redirect()->back()->withSuccess(trans('keywords.Order is confirmed and Assigned to').' '.$getDDevice->boy_name);
              }
    	else{
    	return redirect()->back()->withErrors(trans('keywords.Already Assigned to') .' '.$getDDevice->boy_name);
    	} 
    	
       }else
       {
         return redirect()->back()->withErrors(trans('Please select delivery boy'));
       }
    	
    }
   
   
      
    public function confirm_order_today(Request $request)
    {  
        $subscription_id=$request->subscription_id;
        $gt_sub =DB::table('subscription_order')
            ->select('cart_id')
            ->where('id',$subscription_id)
            ->first();
            
            $cart_id= $gt_sub->cart_id;
            $gt_orders =DB::table('orders')
            ->join('address','orders.address_id','=','address.address_id')
            ->select('address.lat', 'address.lng')
            ->where('orders.cart_id',$cart_id)
            ->first();
            $dboy_id = $request->dboy_id;
            $email=Auth::guard('store')->user()->email;
            $store= DB::table('store')
            ->where('email',$email)
            ->first();
            $store_id = $store->id;  
            $curr = DB::table('currency')
            ->first();      
            
            $orr =   DB::table('orders')
            ->where('cart_id',$cart_id)
            ->first();
            $userssss =  DB::table('users')
            ->where('id',$orr->user_id)
            ->first();      
            $user_phone=$userssss->user_phone; 
            $user_name = $userssss->name;
            $v = DB::table('store_orders')
            ->where('order_cart_id',$cart_id)
            ->get(); 
            $nearbydboy = DB::table('store_delivery_boy')
            ->select("store_delivery_boy.ad_dboy_id",DB::raw("6371 * acos(cos(radians(".$gt_orders->lat . ")) 
            * cos(radians(store_delivery_boy.lat)) 
            * cos(radians(store_delivery_boy.lng) - radians(" . $gt_orders->lng . ")) 
            + sin(radians(" .$gt_orders->lat. ")) 
            * sin(radians(store_delivery_boy.lat))) AS distance"))
            ->groupBy("store_delivery_boy.boy_name","store_delivery_boy.dboy_id","store_delivery_boy.lat","store_delivery_boy.lng","store_delivery_boy.boy_city")
            ->where('store_delivery_boy.store_id' ,$store_id) 
            ->where('store_delivery_boy.status','1')
            ->orderBy('distance')
            ->first();  	
            
            
            $getDDevice = DB::table('delivery_boy')
            ->where('dboy_id', $dboy_id)
            ->select('device_id','boy_name','dboy_id')
            ->first();  
 		    
            foreach($v as $vs){
            $qt = $vs->qty;
            $pr = DB::table('store_products')
            ->join('product_varient','store_products.varient_id','=','product_varient.varient_id') 
            ->join('product','product_varient.product_id','=','product.product_id')
            ->where('store_products.varient_id',$vs->varient_id)
            ->where('store_products.store_id',$store_id)
            ->first();
            
            $stoc = DB::table('store_products')
            ->where('varient_id',$vs->varient_id)
            ->where('store_id',$store_id) 
            ->first();
            }
            
            // $orderconfirm = DB::table('orders')
            // ->where('cart_id',$cart_id)
            // ->update(['order_status'=>'Confirmed',
            // 'dboy_id'=>$nearbydboy->ad_dboy_id]);
            
            
            //Update Confirmed Order Subscription Order
            
            $orderconfirm = DB::table('subscription_order')
            ->where('id',$subscription_id)
            ->where('order_status','!=','Pause')
            ->where('order_status','!=','Cancelled')
            ->update(['order_status'=>'Confirmed',
            'dboy_id'=>$nearbydboy->ad_dboy_id]);
            
            
            $v = DB::table('store_orders')
            ->where('order_cart_id',$cart_id)
            ->get();  
            
            if($orderconfirm){
            $cart_status=DB::table('cart_status')
            ->where('cart_id',$cart_id)
            ->first();
            if($cart_status){             
            $cart_status=DB::table('cart_status')
            ->where('cart_id',$cart_id)
            ->update(['confirm'=>Carbon::now()]);
            }  
            //send sms and app notification to user//
            $sms = DB::table('notificationby')
            ->select('sms','app')
            ->where('user_id',$orr->user_id)
            ->first();
            $sms_status = $sms->sms;
            if($sms_status == 1){
            //$codorderplaced = $this->orderconfirmedsms($cart_id,$user_phone,$orr);
            }
            
            if($sms->app == 1){
            //$confirmedinappuser = $this->orderconfirmedinapp($cart_id,$user_phone,$orr);
            }
            //$confirmedinappdriver = $this->orderconfirmedinappdriver($getDDevice,$cart_id,$user_phone,$orr,$curr);
            
            
            $cart_status=DB::table('cart_status')
            ->where('cart_id',$cart_id)
            ->first();
            if($cart_status){             
            $cart_status=DB::table('cart_status')
            ->where('cart_id',$cart_id)
            ->update(['confirm'=>Carbon::now()]);
            }
             
        	return redirect()->back()->withSuccess(trans('keywords.Order is confirmed and Assigned to').' '.$getDDevice->boy_name);
              }
    	else{
    	return redirect()->back()->withErrors(trans('keywords.Already Assigned to').' '.$getDDevice->boy_name);
    	} 
    }
   
   
   
   
   
    public function assignedorders_mul(Request $request)
    {
     //  dd(111);
        $time_slots = (!empty($_GET["time_slots"])) ? ($_GET["time_slots"]) : ('');
        $society = (!empty($_GET["society"])) ? ($_GET["society"]) : ('');
        $user_idss = (!empty($_GET["user_id"])) ? ($_GET["user_id"]) : ('');
        
        
        // if(!empty($user_idss)){
        $address_user=explode(',',$user_idss);
        @$user_ids=$address_user[0];
        @$address_ids=$address_user[1];
        // }else
        // {
        // $user_ids='';
        // $address_ids='';   
        // }
        
        if(!empty($society))
        {
        $society_list=implode("','", $society);
        $list_of_area="'".$society_list."'";
        }else
        {
         $list_of_area=""; 
        }
         $title = "Order section (Today)";
         $email=Auth::guard('store')->user()->email;
    	 $store1= DB::table('store')
    	 		   ->where('email',$email)
    	 		   ->first();
    	 		   
    	 if($store1->store_id!=NULL){
    	   //dd(2222);
    	     $store= DB::table('store')
    	 		   ->where('email',$email)
    	 		   ->first();
    	     $mainstore= DB::table('store')
    	 		   ->where('id',$store1->store_id)
    	 		   ->first();
    	 	 $storeid = $mainstore->id;
    	 	 $lat = $mainstore->lat;
    	 	 $lng = $mainstore->lng;
    	 	 $city = $mainstore->city;
    	 }else{
    	     $store= DB::table('store')
    	 		   ->where('email',$email)
    	 		   ->first();
    	 	 $storeid = $store->id;
    	 	 $lat = $store->lat;
    	 	 $lng = $store->lng;
    	 	 $city = $store->city;
    	 }
    	//dd($store);
    	 $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $date = date('Y-m-d');      
        
        
        if(!empty($society_list) && !empty($list_of_area))
        {
            
        if(!empty($user_ids))
        {
        $customer_adddress=" and orders.user_id='$user_ids' and orders.address_id='$address_ids' ";     
        }else
        {
         $customer_adddress=" ";     
        }
        /*
        $ord = DB::table('orders')
        ->select('subscription_order.id as subscription_id','subscription_order.order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'delivery_boy.boy_city', 'delivery_boy.boy_loc', 'delivery_boy.store_dboy_id')
        ->join('users','orders.user_id','=','users.id')
        ->join('store','orders.store_id','=','store.id')
        ->join('address','orders.address_id','=','address.address_id')
        ->join('subscription_order','orders.order_id','=','subscription_order.order_id')
        ->leftjoin('delivery_boy','delivery_boy.dboy_id','=','subscription_order.dboy_id')
        ->where('subscription_order.order_status','!=','Completed')
        ->where('subscription_order.order_status','!=','Cancelled')
        ->where('subscription_order.order_status','!=','Pause')
        ->where('orders.is_subscription','=',1)
        ->where('subscription_order.delivery_date',$date)
        ->where('orders.store_id',$store->id)
        ->whereIn('address.society_id',[$list_of_area]) 
        ->where('orders.time_slot',$time_slots) 
        ->where('orders.payment_method','!=', NULL)
        ->where('orders.store_id','!=', 0)
        ->paginate(150);  
        
        */
        
        $ord = DB::select("select
        subscription_order.delivery_unique_code,
        subscription_order.id as subscription_id,
        subscription_order.order_id, 
        subscription_order.store_order_id,
        subscription_order.cart_id, 
        subscription_order.store_id, 
        subscription_order.dboy_id, 
        subscription_order.delivery_date, 
        subscription_order.time_slot, 
        subscription_order.order_status, 
        subscription_order.user_signature, 
        subscription_order.dboy_incentive, 
        subscription_order.pause_reason, 
        orders.user_id,
        orders.store_id, 
        orders.address_id, 
        orders.cart_id, 
        orders.total_price, 
        orders.price_without_delivery, 
        orders.total_products_mrp, 
        orders.payment_method, 
        orders.paid_by_wallet, 
        orders.rem_price, 
        orders.avg_tax_per, 
        orders.total_tax_price, 
        orders.order_date, 
        orders.delivery_charge, 
        orders.cancelling_reason, 
        orders.coupon_id, 
        orders.coupon_discount, 
        orders.payment_status, 
        orders.cancel_by_store, 
        orders.dboy_incentive, 
        orders.total_delivery, 
        orders.repeat_orders, 
        orders.is_subscription, 
        store.store_name, 
        store.employee_name, 
        store.phone_number, 
        store.store_photo, 
        store.city, 
        store.city_id, 
        store.admin_share, 
        store.device_id, 
        store.email, 
        store.del_range, 
        store.lat, 
        store.lng, 
        store.address, 
        store.admin_approval, 
        store.orders, 
        store.store_status, 
        store.store_opening_time, 
        store.store_closing_time, 
        store.time_interval, 
        store.inactive_reason, 
        store.id_type, 
        store.id_photo, 
        users.name, 
        users.email, 
        users.email_verified_at, 
        users.remember_token, 
        users.user_phone, 
        users.device_id, 
        users.user_image, 
        users.user_city, 
        users.user_area, 
        users.otp_value, 
        users.status, 
        users.wallet, 
        users.rewards, 
        users.is_verified, 
        users.block, 
        users.reg_date, 
        users.app_update, 
        users.facebook_id,
        users.referral_code, 
        users.membership, 
        users.mem_plan_start, 
        address.type,
        address.receiver_name, 
        address.receiver_phone, 
        address.society, 
        address.house_no, 
        address.landmark, 
        address.state, 
        address.pincode, 
        address.pincode, 
        address.building_villa,
        address.street,
        address.select_status, 
        delivery_boy.boy_name, 
        delivery_boy.boy_phone, 
        delivery_boy.boy_city, 
        delivery_boy.boy_loc, 
        delivery_boy.store_dboy_id,
        GROUP_CONCAT(DISTINCT `si_payment_flag`) as  si_payment_flag,
        orders.si_order
        
        from `orders` inner join `users` on `orders`.`user_id` = `users`.`id` 
        inner join `store` on `orders`.`store_id` = `store`.`id` 
        inner join `address` on `orders`.`address_id` = `address`.`address_id` 
        inner join `subscription_order` on `orders`.`cart_id` = `subscription_order`.`cart_id` 
        left join `delivery_boy` on `delivery_boy`.`dboy_id` = `subscription_order`.`dboy_id` 
        where 
        `orders`.`order_status` != 'Cancelled' and 
        `subscription_order`.`order_status` != 'Pause' and 
        `subscription_order`.`order_status` != 'Cancelled' and 
        `orders`.`is_subscription` = 1 and 
        `subscription_order`.`delivery_date` = '$date'  and 
        `orders`.`store_id` = '$storeid' and 
        `address`.`society_id` in ($list_of_area) and 
        `orders`.`time_slot` = '$time_slots' and 
        `orders`.`payment_method` is not null and 
        `orders`.`store_id` != 0
        $customer_adddress
        
        GROUP BY delivery_unique_code
        ");
        
   //`subscription_order`.`order_status` != 'Completed' and 
        }else
        
        {
        $ord = DB::table('orders')
        ->select('orders.si_order',DB::raw("GROUP_CONCAT(DISTINCT si_payment_flag) as si_payment_flag"),'subscription_order.delivery_unique_code','address.building_villa','address.street','subscription_order.id as subscription_id','subscription_order.order_id','subscription_order.store_order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'delivery_boy.boy_city', 'delivery_boy.boy_loc', 'delivery_boy.store_dboy_id')
        ->join('users','orders.user_id','=','users.id')
        ->join('store','orders.store_id','=','store.id')
        ->join('address','orders.address_id','=','address.address_id')
        ->join('subscription_order','orders.cart_id','=','subscription_order.cart_id')
        ->leftjoin('delivery_boy','delivery_boy.dboy_id','=','subscription_order.dboy_id')
        // ->where('subscription_order.order_status','!=','Completed')
        ->where('orders.order_status','!=','Cancelled')
        ->where('subscription_order.order_status','!=','Pause')
        ->where('subscription_order.order_status','!=','Cancelled')
        ->where('orders.is_subscription','=',1)
        ->where('subscription_order.delivery_date',$date)
        ->where('orders.store_id',$storeid)
        ->where('orders.payment_method','!=', NULL)
        ->where('orders.store_id','!=', 0)
        ->groupBy('subscription_order.delivery_unique_code')
        ->get(); 
        
        
 
            
        }
        //dd($ord);
             
        /*$details  =   DB::table('orders')
        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
        ->where('orders.store_id',$store->id)
        ->where('store_orders.store_approval',1)
        ->where('orders.is_subscription','=',1)
        ->get();   */      
                
        
        $details=DB::table('subscription_order')
        ->select('subscription_order.*','store_orders.*','product_varient.ean')
        ->join('store_orders', 'subscription_order.store_order_id', '=', 'store_orders.store_order_id') 
        ->join('product_varient', 'product_varient.varient_id', '=', 'store_orders.varient_id') 
        ->where('subscription_order.store_id',$storeid)
        ->where('subscription_order.order_status','!=','Pause')
        ->where('subscription_order.order_status','!=','Cancelled')
        ->where('store_orders.store_approval',1)
        ->get();
        
        
           $nearbydboy = DB::table('delivery_boy')
                ->join('store_delivery_boy','delivery_boy.dboy_id','=','store_delivery_boy.ad_dboy_id')
                ->leftJoin('orders', 'delivery_boy.dboy_id', '=', 'orders.dboy_id') 
                ->select("delivery_boy.boy_name","delivery_boy.dboy_id","delivery_boy.lat","delivery_boy.lng","delivery_boy.boy_city",DB::raw("Count(orders.order_id)as count"),DB::raw("6371 * acos(cos(radians(".$lat . ")) 
                * cos(radians(delivery_boy.lat)) 
                * cos(radians(delivery_boy.lng) - radians(" . $lng . ")) 
                + sin(radians(" .$lat. ")) 
                * sin(radians(delivery_boy.lat))) AS distance"))
               ->groupBy("delivery_boy.boy_name","delivery_boy.dboy_id","delivery_boy.lat","delivery_boy.lng","delivery_boy.boy_city")
               ->where('delivery_boy.activate_deactivate_status','activate')
               ->where('delivery_boy.boy_city', $city)
               ->orderBy('distance')
               ->get();
               
            
            $store_area_list = DB::table('service_area')
            ->where('service_area.store_id',$storeid)
            ->get();
            
             $timeslots_list = DB::table('tbl_time_slots')
            ->get();         
               
               
        $users_list =DB::table('users')
        ->select('users.id', 'users.name', 'orders.address_id', 'address.city', 'address.society', 'address.landmark', 'address.building_villa', 'address.street')
        ->join('subscription_order','users.id','=','subscription_order.user_id')
        ->leftJoin('orders','orders.cart_id','=','subscription_order.cart_id')
        ->leftJoin('address','address.address_id','=','orders.address_id')
        ->where('subscription_order.delivery_date','=',$date)
        ->groupBy('orders.address_id')
        ->orderBy('users.name','asc')
        ->get();
               
       return view('store.orders_sub.assignedordersub', compact('details','date','storeid','title','logo','ord','store','nearbydboy','store_area_list','timeslots_list','time_slots','society','users_list'));         
    }
        
   
      public function assignedprocessorders_mul(Request $request)
    {
        
         $title = "Order section (Today)";
         $email=Auth::guard('store')->user()->email;
    	 $store1= DB::table('store')
    	 		   ->where('email',$email)
    	 		   ->first();
     if($store1->store_id!=NULL){
    	   //dd(2222);
    	     $store= DB::table('store')
    	 		   ->where('email',$email)
    	 		   ->first();
    	     $mainstore= DB::table('store')
    	 		   ->where('id',$store1->store_id)
    	 		   ->first();
    	 	 $storeid = $mainstore->id;
    	 	 $lat = $mainstore->lat;
    	 	 $lng = $mainstore->lng;
    	 	 $city = $mainstore->city;
    	 }else{
    	     $store= DB::table('store')
    	 		   ->where('email',$email)
    	 		   ->first();
    	 	 $storeid = $store->id;
    	 	 $lat = $store->lat;
    	 	 $lng = $store->lng;
    	 	 $city = $store->city;
    	 }
    	 $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $date = date('Y-m-d');  
          $day = 1;
          $day1 = 2;
         $next_date = date('Y-m-d', strtotime($date.' + '.$day.' days'));
         $afternext_date = date('Y-m-d', strtotime($date.' + '.$day1.' days'));
        
        
      
$result_Filter = DB::table('orders');
$result_Filter->select('orders.si_order',DB::raw("GROUP_CONCAT(DISTINCT si_payment_flag) as si_payment_flag"),'product_varient.ean','subscription_order.id as subscription_id','store_orders.product_name','subscription_order.processing_product','store_orders.store_order_id','subscription_order.order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.address_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'delivery_boy.boy_city', 'delivery_boy.boy_loc', 'delivery_boy.store_dboy_id','store_orders.price');
$result_Filter->join('users','orders.user_id','=','users.id');
$result_Filter->join('store','orders.store_id','=','store.id');
$result_Filter->join('address','orders.address_id','=','address.address_id');
$result_Filter->join('subscription_order','orders.cart_id','=','subscription_order.cart_id');
$result_Filter->join('store_orders','store_orders.store_order_id','=','subscription_order.store_order_id');
$result_Filter->leftjoin('product_varient','product_varient.varient_id','=','store_orders.varient_id');
$result_Filter->leftjoin('delivery_boy','delivery_boy.dboy_id','=','subscription_order.dboy_id');
$result_Filter->where('subscription_order.order_status','!=','Completed');
$result_Filter->where('orders.order_status','!=','Cancelled');
// $result_Filter->where('subscription_order.order_status','!=','Pause');
$result_Filter->where('orders.is_subscription','=',1);
$result_Filter->where('orders.store_id',$storeid);
$result_Filter->where('orders.payment_method','!=', NULL);
$result_Filter->groupBy('store_orders.store_order_id','subscription_order.delivery_date');

if($request->search_orderid !=''){ 
$search_orderid=$request->search_orderid;
$result_Filter->where(function ($query) use ($search_orderid) {
$query->where('orders.cart_id','like','%'.$search_orderid.'%')
->orWhere('product_varient.ean','like','%'.$search_orderid.'%')
->orWhere('users.name','like','%'.$search_orderid.'%');
});
}
if($request->search_productname != ''){ 
$result_Filter->where("store_orders.product_name",'like','%'.$request->search_productname.'%');
}
if($request->search_order_date != ''){ 
$result_Filter->where("subscription_order.delivery_date",'=',$request->search_order_date);
}

if($request->time_slots != ''){ 
$result_Filter->where("subscription_order.time_slot",'=',$request->time_slots);
}


$result_Filter->where('orders.store_id','!=', 0);
$result_Filter->whereBetween('subscription_order.delivery_date', array($next_date, $afternext_date));
$ord=$result_Filter->paginate(400);

        
        
        
        
        
    
        //dd($ord);
             
         $details  =   DB::table('orders')
    	                ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
    	               ->where('orders.store_id',$storeid)
    	               ->where('store_orders.store_approval',1)
    	               ->where('orders.is_subscription','=',1)
    	               ->get();         
                
           $nearbydboy = DB::table('delivery_boy')
                ->join('store_delivery_boy','delivery_boy.dboy_id','=','store_delivery_boy.ad_dboy_id')
                ->leftJoin('orders', 'delivery_boy.dboy_id', '=', 'orders.dboy_id') 
                ->select("delivery_boy.boy_name","delivery_boy.dboy_id","delivery_boy.lat","delivery_boy.lng","delivery_boy.boy_city",DB::raw("Count(orders.order_id)as count"),DB::raw("6371 * acos(cos(radians(".$lat . ")) 
                * cos(radians(delivery_boy.lat)) 
                * cos(radians(delivery_boy.lng) - radians(" . $lng . ")) 
                + sin(radians(" .$lat. ")) 
                * sin(radians(delivery_boy.lat))) AS distance"))
               ->groupBy("delivery_boy.boy_name","delivery_boy.dboy_id","delivery_boy.lat","delivery_boy.lng","delivery_boy.boy_city")
               ->where('delivery_boy.boy_city', $city)
               ->orderBy('distance')
               ->get();
               
            
            $store_area_list = DB::table('service_area')
            ->where('service_area.store_id',$storeid)
            ->get();
            
             $timeslots_list = DB::table('tbl_time_slots')
            ->get();         
               
               
       return view('store.orders_sub.assignedordersubproc', compact('title','logo','ord','store','details','nearbydboy','store_area_list','timeslots_list'));         
    }
   
   
      public function store_processing_product(Request $request)
    {
        $subscription_list=$request->subscription_list;
        $subscription_new=explode(",", $subscription_list);
       // dd(array_unique($subscription_new));
        $finalsubarray = array_unique($subscription_new);
        $total_records=count($subscription_new);
        
         if($subscription_list != ''){
             
               $orderconfirm = DB::table('subscription_order')
                ->whereIn('id',$finalsubarray)
                ->update(['processing_product'=> 1]);
            
              return redirect()->back()->withSuccess(trans('Product Successfully Processed.'));
         }else{
              return redirect()->back()->withErrors(trans('Please select at least one product'));
         }
    }
   
   
   
   
   public function reassign_order_mutiple(Request $request)
    {
     
     
        $subscription_list=$request->delivery_unique_code;
        $subscription_new=explode(",", $subscription_list);
        $total_records=count($subscription_new);
        // echo $total_records;
        // print_r($subscription_new);die();
        
        
     if($request->dboy_id != '')
        {
            
        if($subscription_list != '')
        {
        
        $j=1;
        for($i=0;$i<count($subscription_new);$i++)
        {
    
        $subscription_id=$subscription_new[$i];
        
        if($subscription_id != 'on')
        {
            
        $gt_sub =DB::table('subscription_order')
        ->select('cart_id')
        ->where('delivery_unique_code',$subscription_id)
        ->first();
        
        $cart_id= $gt_sub->cart_id;
        
        $gt_orders =DB::table('orders')
        ->join('address','orders.address_id','=','address.address_id')
        ->select('address.lat', 'address.lng')
        ->where('orders.cart_id',$cart_id)
        ->first();
        
        $dboy_id = $request->dboy_id;
        $email=Auth::guard('store')->user()->email;
        $store= DB::table('store')
        ->where('email',$email)
        ->first();
        
        $store_id = $store->id;  
        $curr = DB::table('currency')
        ->first();      
        
        $orr =   DB::table('orders')
        ->where('cart_id',$cart_id)
        ->first();
        
        $userssss =  DB::table('users')
        ->where('id',$orr->user_id)
        ->first();
        
        $user_phone=$userssss->user_phone; 
        $user_name = $userssss->name;
        $v = DB::table('store_orders')
        ->where('order_cart_id',$cart_id)
        ->get(); 
        
        $getDDevice = DB::table('delivery_boy')
        ->where('dboy_id', $dboy_id)
        ->first();  
 		    
 		    foreach($v as $vs){
 		     
                    $qt = $vs->qty;
                    $pr = DB::table('store_products')
                    ->join('product_varient','store_products.varient_id','=','product_varient.varient_id') 
                    ->join('product','product_varient.product_id','=','product.product_id')
                    ->where('store_products.varient_id',$vs->varient_id)
                    ->where('store_products.store_id',$store_id)
                    ->first();

                    $stoc = DB::table('store_products')
                    ->where('varient_id',$vs->varient_id)
                    ->where('store_id',$store_id) 
                    ->first();
                    
                    if($stoc){     
                    $newstock = $stoc->stock - $qt;     
                    $st = DB::table('store_products')
                    ->where('varient_id',$vs->varient_id)
                    ->where('store_id',$store_id)
                    ->update(['stock'=>$newstock]);
                    }
             }
    
            //Update Confirmed Order Subscription Order
            
            
            
          /*  
     
        $gttt_sub =DB::table('subscription_order')
        ->select('delivery_date','time_slot','user_id','dboy_id')
        ->where('id',$subscription_id)
        ->first();
          
            
        $gttt_orders =DB::table('orders')
        ->where('cart_id',$cart_id) 
        ->first();
            
        $delivery_unque_check=DB::table('orders')
        ->select('*')
        ->join('address','orders.address_id','=','address.address_id')
        ->join('subscription_order','orders.cart_id','=','subscription_order.cart_id')
        ->where('subscription_order.delivery_date','=',$gttt_sub->delivery_date)
        ->where('subscription_order.time_slot','=',$gttt_sub->time_slot)
        ->where('orders.user_id','=',$gttt_sub->user_id)
        ->where('subscription_order.dboy_id','=',$dboy_id)
        ->where('orders.address_id',$gttt_orders->address_id)
        ->where('subscription_order.delivery_unique_code','!=',null)
        ->get();
            $delivery_unique_code='';
            if(count($delivery_unque_check) == 0)
            {
                
            $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
            $val = "";
            for ($kg = 0; $kg < 6; $kg++){
            $val .= $chars[mt_rand(0, strlen($chars)-1)];
            }
            
            $chars2 = "0123456789";
            $val2 = "";
            for ($kg = 0; $kg < 4; $kg++){
            $val2 .= $chars2[mt_rand(0, strlen($chars2)-1)];
            }        
            
            $cr  = substr(md5(microtime()),rand(0,26),2);
            $delivery_unique_code = $val.$val2.$cr;
            
                
            }
            else
            {
                
             foreach($delivery_unque_check as $deliveryunquecheck)  {  
              $delivery_unique_code=$deliveryunquecheck->delivery_unique_code;
              break;
             }
             
            }
            */
            
            $orderconfirm = DB::table('subscription_order')
            ->where('delivery_unique_code',$subscription_id)
            ->where('order_status','!=','Pause')
            ->where('order_status','!=','Cancelled')
            ->update(['order_status'=>'Confirmed',
            'dboy_id'=>$dboy_id]);
            
            $v = DB::table('store_orders')
            ->where('order_cart_id',$cart_id)
            ->get();  
 		   
            if($orderconfirm)
            {
            //send sms and app notification to user//
            $sms = DB::table('notificationby')
            ->select('sms','app')
            ->where('user_id',$orr->user_id)
            ->first();
            $sms_status = $sms->sms;
            if($sms_status == 1){
           // $codorderplaced = $this->orderconfirmedsms($cart_id,$user_phone,$orr);
            }
            
            
            if($sms->app == 1){
            //$confirmedinappuser = $this->orderconfirmedinapp($cart_id,$user_phone,$orr);
            }
            //$confirmedinappdriver = $this->orderconfirmedinappdriver($getDDevice,$cart_id,$user_phone,$orr,$curr);
            
            
            
            if($j == $total_records){
                
            return redirect()->back()->withSuccess(trans('keywords.Order is confirmed and Assigned to').' '.$getDDevice->boy_name);
            }
            
            }
            else{
                
            if($j == $total_records){   
            return redirect()->back()->withErrors(trans('Already Assigned to') .' '.$getDDevice->boy_name);
            }
            
            }
          }    
            
        $j++;    
        }   
        }
        else
        {
         return redirect()->back()->withErrors(trans('Please select at least one order'));
        }
        
        }
        else
        {
         return redirect()->back()->withErrors(trans('Please select delivery boy '));
        }
        
        
        
        
        
    }
    
    
    
    
    
    
    
    
    
    public function orders_multiple(Request $request)
    {
       // dd(123);
            $time_slots = (!empty($_GET["time_slots"])) ? ($_GET["time_slots"]) : ('');
            $society = (!empty($_GET["society"])) ? ($_GET["society"]) : ('');
            $user_idss = (!empty($_GET["user_id"])) ? ($_GET["user_id"]) : ('');
            
            if(!empty($society))
            {
            $society_list=implode("','", $society);
            $list_of_area="'".$society_list."'";
            }else
            {
            $list_of_area=""; 
            }
        
        $address_user=explode(',',$user_idss);
        @$user_ids=$address_user[0];
        @$address_ids=$address_user[1];
        
        
         $title = "Order section (Next Day)";
		 $date = date('Y-m-d');
         $day = 1;
         $next_date = date('Y-m-d', strtotime($date.' + '.$day.' days'));
         $email=Auth::guard('store')->user()->email;
    	 $store1= DB::table('store')
    	 		   ->where('email',$email)
    	 		   ->first();
   
    	  if($store1->store_id!=NULL){
    	   //dd(2222);
    	     $store= DB::table('store')
    	 		   ->where('email',$email)
    	 		   ->first();
    	     $mainstore= DB::table('store')
    	 		   ->where('id',$store1->store_id)
    	 		   ->first();
    	 	 $storeid = $mainstore->id;
    	 	 $lat = $mainstore->lat;
    	 	 $lng = $mainstore->lng;
    	 	 $city = $mainstore->city;
    	 }else{
    	     $store= DB::table('store')
    	 		   ->where('email',$email)
    	 		   ->first();
    	 	 $storeid = $store->id;
    	 	 $lat = $store->lat;
    	 	 $lng = $store->lng;
    	 	 $city = $store->city;
    	 }
    	 $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
                
            // $ord =DB::table('orders')
            // ->join('users', 'orders.user_id', '=','users.id')
            // ->join('store','orders.store_id','=','store.id')
            // ->join('address', 'orders.address_id', '=','address.address_id')
            // ->leftjoin('delivery_boy', 'orders.dboy_id','=','delivery_boy.dboy_id')
            // ->where('orders.store_id',$store->id)
            // ->where('orders.delivery_date', $next_date)
            // ->where('orders.order_status','!=','cancelled')
            // ->where('orders.order_status','!=','Completed')
            // ->where('orders.is_subscription','=',1)
            // ->where('payment_method', '!=', NULL)
            // ->get();
             
             
        
        if(!empty($society_list) && !empty($time_slots))
        {
            
        if(!empty($user_ids))
        {
        $customer_adddress=" and orders.user_id='$user_ids' and orders.address_id='$address_ids' ";     
        }else
        {
         $customer_adddress=" ";     
        }    
        
        $ord = DB::select("select 
        subscription_order.id as subscription_id,
        subscription_order.order_id, 
        subscription_order.store_order_id,
        subscription_order.cart_id, 
        subscription_order.store_id, 
        subscription_order.dboy_id, 
        subscription_order.delivery_date, 
        subscription_order.time_slot, 
        subscription_order.order_status, 
        subscription_order.user_signature, 
        subscription_order.dboy_incentive, 
        subscription_order.pause_reason, 
        subscription_order.delivery_unique_code, 
        orders.user_id,
        orders.store_id, 
        orders.address_id, 
        orders.total_price, 
        orders.price_without_delivery, 
        orders.total_products_mrp, 
        orders.payment_method, 
        orders.paid_by_wallet, 
        orders.rem_price, 
        orders.avg_tax_per, 
        orders.total_tax_price, 
        orders.order_date, 
        orders.delivery_charge, 
        orders.cancelling_reason, 
        orders.coupon_id, 
        orders.coupon_discount, 
        orders.payment_status, 
        orders.cancel_by_store, 
        orders.dboy_incentive, 
        orders.total_delivery, 
        orders.repeat_orders, 
        orders.is_subscription, 
        store.store_name, 
        store.employee_name, 
        store.phone_number, 
        store.store_photo, 
        store.city, 
        store.city_id, 
        store.admin_share, 
        store.device_id, 
        store.email, 
        store.del_range, 
        store.lat, 
        store.lng, 
        store.address, 
        store.admin_approval, 
        store.orders, 
        store.store_status, 
        store.store_opening_time, 
        store.store_closing_time, 
        store.time_interval, 
        store.inactive_reason, 
        store.id_type, 
        store.id_photo, 
        users.name, 
        users.email, 
        users.email_verified_at, 
        users.remember_token, 
        users.user_phone, 
        users.device_id, 
        users.user_image, 
        users.user_city, 
        users.user_area, 
        users.otp_value, 
        users.status, 
        users.wallet, 
        users.rewards, 
        users.is_verified, 
        users.block, 
        users.reg_date, 
        users.app_update, 
        users.facebook_id,
        users.referral_code, 
        users.membership, 
        users.mem_plan_start, 
        address.type,
        address.receiver_name, 
        address.receiver_phone, 
        address.society, 
        address.house_no, 
        address.landmark, 
        address.state, 
        address.pincode,
        address.building_villa,
        address.street,
        address.select_status, 
        delivery_boy.boy_name, 
        delivery_boy.boy_phone, 
        delivery_boy.boy_city, 
        delivery_boy.boy_loc, 
        delivery_boy.store_dboy_id,
        GROUP_CONCAT(DISTINCT `si_payment_flag`) as  si_payment_flag,
        orders.si_order
        from `orders` 
        inner join `users` on `orders`.`user_id` = `users`.`id` 
        inner join `store` on `orders`.`store_id` = `store`.`id` 
        inner join `address` on `orders`.`address_id` = `address`.`address_id` 
        inner join `subscription_order` on `orders`.`cart_id` = `subscription_order`.`cart_id` 
        left join `delivery_boy` on `delivery_boy`.`dboy_id` = `subscription_order`.`dboy_id` 
        where `subscription_order`.`order_status` != 'Completed' and
        `orders`.`order_status` != 'Cancelled' and
        `subscription_order`.`order_status` != 'Pause' and
        `subscription_order`.`order_status` != 'Cancelled' and
        `orders`.`is_subscription` = 1 and
        `subscription_order`.`delivery_date` = '$next_date' and
        `orders`.`store_id` = '$storeid' and
        `address`.`society_id` in ($list_of_area) and
        `orders`.`time_slot` = '$time_slots' and
        `orders`.`payment_method` is not null and
        `orders`.`store_id` != 0
        $customer_adddress
        group by subscription_order.delivery_unique_code");
        } else {
        
        // $ord = DB::table('orders')
        // ->select('subscription_order.id as subscription_id','subscription_order.order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'delivery_boy.boy_city', 'delivery_boy.boy_loc', 'delivery_boy.store_dboy_id')
        // ->join('users','orders.user_id','=','users.id')
        // ->join('store','orders.store_id','=','store.id')
        // ->join('address','orders.address_id','=','address.address_id')
        // ->join('subscription_order','orders.order_id','=','subscription_order.order_id')
        // ->leftjoin('delivery_boy','delivery_boy.dboy_id','=','subscription_order.dboy_id')
        // ->where('subscription_order.order_status','!=','Completed')
        // ->where('subscription_order.order_status','!=','Cancelled')
        // ->where('subscription_order.order_status','!=','Pause')
        // ->where('orders.is_subscription','=',1)
        // ->where('subscription_order.delivery_date',$next_date)
        // ->where('orders.store_id',$store->id)
        // ->where('orders.payment_method','!=', NULL)
        // ->where('orders.store_id','!=', 0)
        // ->paginate(150);  
        
        $ord = DB::select("select 
        subscription_order.id as subscription_id,
        subscription_order.order_id, 
        subscription_order.store_order_id,
        subscription_order.cart_id, 
        subscription_order.store_id, 
        subscription_order.dboy_id, 
        subscription_order.delivery_date, 
        subscription_order.time_slot, 
        subscription_order.order_status, 
        subscription_order.user_signature, 
        subscription_order.dboy_incentive, 
        subscription_order.pause_reason,
        subscription_order.delivery_unique_code, 
        orders.user_id,
        orders.store_id, 
        orders.address_id, 
        orders.total_price, 
        orders.price_without_delivery, 
        orders.total_products_mrp, 
        orders.payment_method, 
        orders.paid_by_wallet, 
        orders.rem_price, 
        orders.avg_tax_per, 
        orders.total_tax_price, 
        orders.order_date, 
        orders.delivery_charge, 
        orders.cancelling_reason, 
        orders.coupon_id, 
        orders.coupon_discount, 
        orders.payment_status, 
        orders.cancel_by_store, 
        orders.dboy_incentive, 
        orders.total_delivery, 
        orders.repeat_orders, 
        orders.is_subscription, 
        store.store_name, 
        store.employee_name, 
        store.phone_number, 
        store.store_photo, 
        store.city, 
        store.city_id, 
        store.admin_share, 
        store.device_id, 
        store.email, 
        store.del_range, 
        store.lat, 
        store.lng, 
        store.address, 
        store.admin_approval, 
        store.orders, 
        store.store_status, 
        store.store_opening_time, 
        store.store_closing_time, 
        store.time_interval, 
        store.inactive_reason, 
        store.id_type, 
        store.id_photo, 
        users.name, 
        users.email, 
        users.email_verified_at, 
        users.remember_token, 
        users.user_phone, 
        users.device_id, 
        users.user_image, 
        users.user_city, 
        users.user_area, 
        users.otp_value, 
        users.status, 
        users.wallet, 
        users.rewards, 
        users.is_verified, 
        users.block, 
        users.reg_date, 
        users.app_update, 
        users.facebook_id,
        users.referral_code, 
        users.membership, 
        users.mem_plan_start, 
        address.type,
        address.receiver_name, 
        address.receiver_phone, 
        address.society, 
        address.house_no, 
        address.landmark, 
        address.state, 
        address.pincode,
        address.building_villa,
        address.street,
        address.select_status, 
        delivery_boy.boy_name, 
        delivery_boy.boy_phone, 
        delivery_boy.boy_city, 
        delivery_boy.boy_loc, 
        delivery_boy.store_dboy_id,
        GROUP_CONCAT(DISTINCT `si_payment_flag`) as  si_payment_flag,
        orders.si_order
        from `orders` inner join `users` on `orders`.`user_id` = `users`.`id` inner join `store` on `orders`.`store_id` = `store`.`id` inner join `address` on `orders`.`address_id` = `address`.`address_id` inner join `subscription_order` on `orders`.`cart_id` = `subscription_order`.`cart_id` left join `delivery_boy` on `delivery_boy`.`dboy_id` = `subscription_order`.`dboy_id` where `subscription_order`.`order_status` != 'Completed' and `orders`.`order_status` != 'Cancelled' and `subscription_order`.`order_status` != 'Pause' and `subscription_order`.`order_status` != 'Cancelled' and `orders`.`is_subscription` = 1 and `subscription_order`.`delivery_date` = '$next_date' and `orders`.`store_id` = '$storeid' and `orders`.`payment_method` is not null and `orders`.`store_id` != 0 
        group by subscription_order.delivery_unique_code 
        ");
        
      }     
             
           /* $details  =   DB::table('orders')
            ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
            ->where('orders.store_id',$store->id)
            //->where('store_orders.store_approval',1)
            ->where('orders.is_subscription','=',1)
            ->get();  */
            
            
        $details=DB::table('subscription_order')
        ->select('subscription_order.*','store_orders.*','product_varient.ean')
        ->join('store_orders', 'subscription_order.store_order_id', '=', 'store_orders.store_order_id') 
        ->leftJoin('product_varient', 'product_varient.varient_id', '=', 'store_orders.varient_id') 
        ->where('subscription_order.store_id',$storeid)
        ->where('subscription_order.order_status','!=','Pause')
        ->where('subscription_order.order_status','!=','Cancelled')
        ->where('store_orders.store_approval',1)
        ->get();
        
            
           // dd($details);
            $store_id = $store->id;
    	 		   
    	 $nearbydboy = DB::table('delivery_boy')
                ->join('store_delivery_boy','delivery_boy.dboy_id','=','store_delivery_boy.ad_dboy_id')
                ->leftJoin('orders', 'delivery_boy.dboy_id', '=', 'orders.dboy_id') 
                ->select("delivery_boy.boy_name","delivery_boy.dboy_id","delivery_boy.lat","delivery_boy.lng","delivery_boy.boy_city",DB::raw("Count(orders.order_id)as count"),DB::raw("6371 * acos(cos(radians(".$lat . ")) 
                * cos(radians(delivery_boy.lat)) 
                * cos(radians(delivery_boy.lng) - radians(" . $lng . ")) 
                + sin(radians(" .$lat. ")) 
                * sin(radians(delivery_boy.lat))) AS distance"))
               ->groupBy("delivery_boy.boy_name","delivery_boy.dboy_id","delivery_boy.lat","delivery_boy.lng","delivery_boy.boy_city")
               ->where('delivery_boy.boy_city', $city)
               ->where('delivery_boy.activate_deactivate_status','activate')
               ->orderBy('distance')
               ->get();  
            
        $store_area_list = DB::table('service_area')
        ->where('service_area.store_id',$storeid)
        ->get();
        
        $timeslots_list = DB::table('tbl_time_slots')
        ->get();            
               
        $users_list =DB::table('users')
        ->select('users.id', 'users.name', 'orders.address_id', 'address.city', 'address.society', 'address.landmark', 'address.building_villa', 'address.street')
        ->join('subscription_order','users.id','=','subscription_order.user_id')
        ->leftJoin('orders','orders.cart_id','=','subscription_order.cart_id')
        ->leftJoin('address','address.address_id','=','orders.address_id')
        ->where('subscription_order.delivery_date','=',$next_date)
        ->groupBy('orders.address_id')
        ->orderBy('users.name','asc')
        ->get();       
       return view('store.orders_sub.orders_sub', compact('title','logo','ord','store','details', 'nearbydboy','store_area_list','timeslots_list','time_slots','society','users_list'));         
    }    

   

   

   
   
   
}      