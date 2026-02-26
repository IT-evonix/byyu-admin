<?php

namespace App\Http\Controllers\Store;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use Carbon\Carbon;
use App\Traits\SendMail;
use App\Traits\SendSms;
use Auth;
use Illuminate\Support\Facades\Storage;


class StoreordersControllerSubscription extends Controller
{
    use SendMail;
    use SendSms;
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
     public function all_orders_sub_query(Request $request){
         //dd(111);
         $orddetails  =   DB::table('orders')
                        ->select('order_id')
                        ->get();

        foreach($orddetails as $ord){
            $order[]  =   DB::table('subscription_order')
                        ->where('order_id', $ord->order_id)
                        ->where('order_status1', 'Completed')->select('order_id')->get();
                        
           

        }
        dd($order);
    }
     public function store_com_orders(Request $request)
    {
         $title = trans('keywords.Completed Orders');
           $email=Auth::guard('store')->user()->email;
         $store= DB::table('store')
                   ->where('email',$email)
                   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();  
        /*        
        $ord =DB::table('orders')
             ->join('store','orders.store_id', '=', 'store.id')
             ->join('address', 'orders.address_id', '=','address.address_id')
             ->join('delivery_boy','orders.dboy_id', '=', 'delivery_boy.dboy_id')
             ->join('users', 'orders.user_id', '=','users.id')
             ->orderBy('orders.delivery_date','DESC')
             ->where('orders.store_id', $store->id)
             ->Where('order_status', 'Completed')
             ->where('orders.is_subscription','=',1)
             ->paginate(150);
             */
             
        // $ord =  DB::table('orders')
        // ->select('subscription_order.out_of_delivery_datetime','subscription_order.complete_delivery_datetime','subscription_order.order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'delivery_boy.boy_city', 'delivery_boy.boy_loc', 'delivery_boy.store_dboy_id')
        // ->join('store','orders.store_id','=','store.id')
        // ->join('users','orders.user_id','=','users.id')
        // ->join('subscription_order','orders.order_id','=','subscription_order.order_id')
        // ->join('delivery_boy','delivery_boy.dboy_id','=','subscription_order.dboy_id')
        // ->join('address','orders.address_id','=','address.address_id')
        // ->where('orders.is_subscription','=',1)
        // ->where('orders.store_id', $store->id)
        // ->where(function ($query) {
        // $query->where('subscription_order.order_status','=','completed')
        // ->orWhere('subscription_order.order_status','=','Completed');
        // })
        // ->paginate(150);  
        
          $ord=DB::table('orders')->orderBy('orders.delivery_date','DESC')
        ->select('subscription_order.order_id','subscription_order.store_order_id','subscription_order.out_of_delivery_datetime','subscription_order.complete_delivery_datetime', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'delivery_boy.boy_city', 'delivery_boy.boy_loc', 'delivery_boy.store_dboy_id')
        ->join('store','orders.store_id','=','store.id')
        ->join('users','orders.user_id','=','users.id')
        ->join('subscription_order','orders.cart_id','=','subscription_order.cart_id')
        ->join('delivery_boy','delivery_boy.dboy_id','=','subscription_order.dboy_id')
        ->join('address','orders.address_id','=','address.address_id')
        ->where('orders.store_id', $store->id);
            if($request->search_orderid  || $request->search_order_date){
            //dd(123);
            if($request->search_orderid !='' && $request->search_order_date == '' ){ 
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
            }
           
            if($request->search_orderid == '' && $request->search_order_date != ''){
              $ord=$ord->where("subscription_order.delivery_date",'=',$request->search_order_date);
            }
            if( $request->search_orderid !='' && $request->search_order_date !=''){
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%')->where("subscription_order.delivery_date",'=',$request->search_order_date);
            }
            
            $ord=$ord->where('orders.is_subscription','1')
             ->where(function ($query) {
                $query->where('subscription_order.order_status','=','completed')
                ->orWhere('subscription_order.order_status','=','Completed');
                })
             ->paginate(400);

            }else{
                $ord=$ord->where('orders.is_subscription','1')
                 ->where(function ($query) {
                    $query->where('subscription_order.order_status','=','completed')
                    ->orWhere('subscription_order.order_status','=','Completed');
                    })
                 ->paginate(20);
            } 
        

             
         $details  =   DB::table('orders')
    	                ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
    	                ->where('store_orders.store_approval',1)
    	                ->where('orders.is_subscription','=',1)
    	                ->get();         
           if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/').'/';
        }              
       return view('store.all_orders_sub.com_orders', compact('title','logo','ord','details','store','url_aws'));         
    }
    
    
    
      public function store_can_orders(Request $request)
    {
         $title = trans('keywords.Cancelled Orders');
           $email=Auth::guard('store')->user()->email;
         $store= DB::table('store')
                   ->where('email',$email)
                   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();  
                
       /* $ord =DB::table('orders')
             ->leftjoin('store','orders.store_id', '=', 'store.id')
             ->join('address', 'orders.address_id', '=','address.address_id')
             ->leftjoin('delivery_boy','orders.dboy_id', '=', 'delivery_boy.dboy_id')
             ->join('users', 'orders.user_id', '=','users.id')
             ->orderBy('orders.delivery_date','DESC')
             ->where('orders.store_id', $store->id)
             ->where('orders.is_subscription','=',1)
             ->Where('order_status', 'Cancelled')
             ->orWhere('order_status1', 'cancelled')
             ->paginate(150);*/
             
             
             
            // $ord = DB::table('orders')
            // ->select('*')
            // ->leftJoin('store','orders.store_id','=','store.id')
            // ->join('address','orders.address_id','=','address.address_id')
            // ->leftJoin('delivery_boy','orders.dboy_id','=','delivery_boy.dboy_id')
            // ->join('users','orders.user_id','=','users.id')
            // ->where('orders.store_id','=',$store->id)
            // ->where('orders.is_subscription','=',1)
            // ->where(function ($query) {
            // $query->where('order_status','=','Cancelled')
            // ->orWhere('order_status','=','cancelled');
            // })
            // ->paginate(150);   
            
              $ord = DB::table('orders')
            ->select('*')
            ->leftJoin('store','orders.store_id','=','store.id')
            ->join('address','orders.address_id','=','address.address_id')
            ->leftJoin('delivery_boy','orders.dboy_id','=','delivery_boy.dboy_id')
            ->join('users','orders.user_id','=','users.id')
            ->where('orders.store_id','=',$store->id);
            if($request->search_orderid  || $request->from_order_date){
            //dd(123);
            if($request->search_orderid !='' && $request->search_order_date == '' ){ 
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
            }
           
            if($request->search_orderid == '' && $request->search_order_date != ''){
              $ord=$ord->where("orders.delivery_date",'=',$request->search_order_date);
            }
            if( $request->search_orderid !='' && $request->search_order_date !=''){
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%')->where("orders.delivery_date",'=',$request->search_order_date);
            }
            
            $ord=$ord->where('orders.is_subscription','1')
              ->where(function ($query) {
                $query->where('orders.order_status','=','cancelled')
                ->orWhere('orders.order_status','=','Cancelled');
                })
             ->paginate(400);

            }else{
                $ord=$ord->where('orders.is_subscription','1')
                  ->where(function ($query) {
                    $query->where('orders.order_status','=','cancelled')
                    ->orWhere('orders.order_status','=','Cancelled');
                    })
                 ->paginate(20);
            }  
            
            

             
         $details  =   DB::table('orders')
    	                ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id')
    	               ->where('store_orders.store_approval',1)
    	               ->where('orders.is_subscription','=',1)
    	               ->get();    
    	               
    	               
     
       return view('store.all_orders_sub.cancelled', compact('title','logo','ord','details','store'));         
    }
    
    
      public function store_pen_orders(Request $request)
    {
         $title = trans('keywords.Pending Orders');
           $email=Auth::guard('store')->user()->email;
         $store= DB::table('store')
                   ->where('email',$email)
                   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();  
                
                
        // $ord =DB::table('orders')
        //      ->join('users', 'orders.user_id', '=','users.id')
        //      ->join('address', 'orders.address_id', '=','address.address_id')
        //      ->orderBy('orders.delivery_date','DESC')
        //      ->where('orders.order_status', 'Pending')
        //      ->where('orders.is_subscription','=',1)
        //      ->orWhere('orders.order_status', 'pending')
        //      ->where('orders.store_id', $store->id)
        //      ->paginate(150);
        
        
        
        //dummy
        // $ord=  DB::table('orders')    
        // ->select('subscription_order.order_id','subscription_order.store_order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'delivery_boy.boy_city', 'delivery_boy.boy_loc', 'delivery_boy.store_dboy_id')
        // ->join('users','orders.user_id','=','users.id')
        // ->join('store','orders.store_id','=','store.id')
        // ->join('address','orders.address_id','=','address.address_id')
        // ->join('subscription_order','orders.order_id','=','subscription_order.order_id')
        // ->leftJoin('delivery_boy','delivery_boy.dboy_id','=','subscription_order.dboy_id')
        // ->orderBy('orders.delivery_date','DESC')
        // //->where('orders.is_subscription','=',1)
        // ->where('orders.store_id',$store->id)
        // ->where('orders.payment_method','!=', NULL)
        // ->where('orders.store_id','!=', 0);
        
        
        
        //for search
        $ord=DB::table('orders')->orderBy('orders.delivery_date','DESC')
        ->join('users', 'orders.user_id', '=','users.id')
        ->join('address', 'orders.address_id', '=','address.address_id')
        ->join('store','orders.store_id','=','store.id')
        ->join('subscription_order','orders.cart_id','=','subscription_order.cart_id')
        ->where('orders.store_id', $store->id)
        ->where('subscription_order.order_status','=','Pending');
         
        if($request->search_orderid  || $request->search_order_date){
            //dd(123);
            if($request->search_orderid !='' && $request->search_order_date == '' ){ 
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
            }
           
            if($request->search_orderid == '' && $request->search_order_date != ''){
               // dd(111);
              $ord=$ord->where("orders.order_date",'=',$request->search_order_date);
            }
            if( $request->search_orderid !='' && $request->search_order_date !=''){
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%')->where("orders.order_date",'=',$request->search_order_date);
            }
            
            $ord=$ord->where(function ($query) {
            $query->where('subscription_order.order_status','=','Pending')
            ->orWhere('subscription_order.order_status','=','pending');
            })
            ->where('orders.is_subscription','1')
             ->groupBy('subscription_order.cart_id')
             ->paginate(400);

        }else{
            $ord=$ord->where(function ($query) {
            $query->where('subscription_order.order_status','=','Pending')
            ->orWhere('subscription_order.order_status','=','pending');
            })
            ->where('orders.is_subscription','1')
            ->groupBy('subscription_order.cart_id')
             ->paginate(20);
        }
             
         $details  =   DB::table('orders')
    	                ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
    	               //->where('store_orders.store_approval',1)
    	               ->where('orders.is_subscription','=',1)
    	               ->get(); 
    	               
    	               
            $details_sub=DB::table('orders')
            ->select('*')
            ->join('subscription_order','orders.cart_id','=','subscription_order.cart_id')
            ->where('orders.is_subscription','=',1)
            ->where(function ($query) {
            $query->where('subscription_order.order_status','=','Pending')
            ->orWhere('subscription_order.order_status','=','pending');
            })
            ->get();          
                        
       return view('store.all_orders_sub.pending', compact('title','logo','ord','details','store','details_sub'));         
    }
    

       public function store_dboy_orders(Request $request)
    {
         $title = "Delivery Boy Order section";
         $id = $request->id;
        
         $email=Auth::guard('store')->user()->email;
         $store= DB::table('store')
                   ->where('email',$email)
                   ->first();
        $logo = DB::table('tbl_web_setting')
                ->first();
            $dboy = DB::table('store_delivery_boy')
                ->where('ad_dboy_id',$id)
                ->where('store_id', $store->id)
                ->first();
          $date = date('Y-m-d');
     $nearbydboy = DB::table('store_delivery_boy')
                ->leftJoin('orders', 'store_delivery_boy.ad_dboy_id', '=', 'orders.dboy_id') 
                ->select("store_delivery_boy.boy_name","store_delivery_boy.ad_dboy_id as dboy_id","store_delivery_boy.lat","store_delivery_boy.lng","store_delivery_boy.boy_city",DB::raw("Count(orders.order_id)as count"),DB::raw("6371 * acos(cos(radians(".$dboy->lat . ")) 
                * cos(radians(store_delivery_boy.lat)) 
                * cos(radians(store_delivery_boy.lng) - radians(" . $dboy->lng . ")) 
                + sin(radians(" .$dboy->lat. ")) 
                * sin(radians(store_delivery_boy.lat))) AS distance"))
               ->groupBy("store_delivery_boy.boy_name","store_delivery_boy.ad_dboy_id","store_delivery_boy.lat","store_delivery_boy.lng","store_delivery_boy.boy_city")
               ->where('store_delivery_boy.boy_city', $dboy->boy_city)
               ->where('store_delivery_boy.dboy_id','!=',$dboy->dboy_id)
               ->where('store_delivery_boy.store_id',$store->id)
               ->orderBy('count')
               ->orderBy('distance')
               ->get();  
    
                
        $ord =DB::table('orders')
             ->join('users', 'orders.user_id', '=','users.id')
               ->join('store','orders.store_id','=','store.id')
             ->join('address', 'orders.address_id', '=','address.address_id')
			->leftjoin('delivery_boy', 'orders.dboy_id','=','delivery_boy.dboy_id')
             ->where('orders.dboy_id',$dboy->dboy_id)
             ->orderBy('orders.delivery_date','ASC')
             ->where('order_status','!=', 'completed')
             ->paginate(150);
             
         $details  =   DB::table('orders')
                     ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                     ->where('orders.dboy_id',$id)
                     ->where('store_orders.store_approval',1)
                     ->get();         
                
       return view('store.d_boy.orders', compact('title','logo','ord','dboy','details','store','nearbydboy'));         
    }
    
    
     
     public function missed_orders(Request $request)
    {   
         $title = trans('keywords.Missed Orders');
         $email=Auth::guard('store')->user()->email;
         $store= DB::table('store')
                   ->where('email',$email)
                   ->first();
        $logo = DB::table('tbl_web_setting')
                ->first();
        $today = date('Y-m-d');  
        $day = 1;
        $next_date = date('Y-m-d', strtotime($today.' - '.$day.' days'));
        // $ord =DB::table('orders')
        // ->join('users', 'orders.user_id', '=','users.id')
        // ->join('address', 'orders.address_id', '=','address.address_id')
        // ->join('store','orders.store_id','=','store.id')
        // ->leftJoin('delivery_boy','orders.dboy_id','=','delivery_boy.dboy_id')
        // ->orderBy('orders.delivery_date','DESC')
        // ->select('orders.*','users.*','store.*','delivery_boy.boy_name','address.*')
        // ->where('orders.order_status', '!=','Completed')
        // ->where('orders.order_status', '!=','Cancelled')
        // ->where('orders.is_subscription','=',1)
        // ->where('orders.delivery_date','<',$today)
        // ->where('orders.store_id',$store->id)
        // ->where('orders.payment_method','!=', NULL)
        // ->where('orders.store_id','!=', 0)
        // ->paginate(150);
        
        
        
        // $ord = DB::table('orders')
        // ->select('subscription_order.order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'delivery_boy.boy_city', 'delivery_boy.boy_loc', 'delivery_boy.store_dboy_id')
        // ->join('users','orders.user_id','=','users.id')
        // ->join('store','orders.store_id','=','store.id')
        // ->join('address','orders.address_id','=','address.address_id')
        // ->join('subscription_order','orders.order_id','=','subscription_order.order_id')
        // ->leftJoin('delivery_boy','delivery_boy.dboy_id','=','subscription_order.dboy_id')
        // ->orderBy('orders.delivery_date','DESC')
        // ->where('subscription_order.order_status','!=','Completed')
        // ->where('subscription_order.order_status','!=','Cancelled')
        // ->where('subscription_order.order_status','!=','Pause')
        // ->where('orders.is_subscription','=',1)
        // ->where('subscription_order.delivery_date','<',$today)
        // ->where('orders.store_id',$store->id)
        // ->where('orders.payment_method','!=', NULL)
        // ->where('orders.store_id','!=', 0)
        // ->paginate(150);
        
             //for search
        $ord=  DB::table('orders')    
        ->select('subscription_order.order_id','subscription_order.store_order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.address_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'delivery_boy.boy_city', 'delivery_boy.boy_loc', 'delivery_boy.store_dboy_id')
        ->join('users','orders.user_id','=','users.id')
        ->join('store','orders.store_id','=','store.id')
        ->join('address','orders.address_id','=','address.address_id')
        ->join('subscription_order','orders.order_id','=','subscription_order.order_id')
        ->leftJoin('delivery_boy','delivery_boy.dboy_id','=','subscription_order.dboy_id')
        ->orderBy('subscription_order.delivery_date','DESC')
        //->where('orders.is_subscription','=',1)
        ->where('orders.store_id',$store->id)
        ->where('orders.payment_method','!=', NULL)
        ->where('orders.store_id','!=', 0);
         
        if($request->search_orderid  || $request->search_order_date){
            //dd(123);
            if($request->search_orderid !='' && $request->search_order_date == '' ){ 
                //$ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
                $qry = $request->search_order_date;
                $ord=$ord->where(function($query) use($qry) {
                        $query->where("orders.cart_id",'like','%'.$qry.'%')
                        ->orWhere("users.name",'like','%'.$qry.'%'); 
                    });
           
            }
           
            if($request->search_orderid == '' && $request->search_order_date != ''){
              $ord=$ord->where("subscription_order.delivery_date",'=',$request->search_order_date);
            }
            if( $request->search_orderid !='' && $request->search_order_date !=''){
                $ord=$ord->where("subscription_order.delivery_date",'=',$request->search_order_date)->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
            }
            
            $ord=$ord ->where('subscription_order.order_status','!=','Completed')
            ->where('subscription_order.order_status','!=','Cancelled')
            ->where('subscription_order.order_status','!=','Pause')->where('orders.is_subscription','1')
             ->where('subscription_order.delivery_date','<',$today)
             ->groupBy('subscription_order.store_order_id','subscription_order.delivery_date')
             ->paginate(400);

        }else{
            $ord=$ord->where('subscription_order.order_status','!=','Completed')
            ->where('subscription_order.order_status','!=','Cancelled')
            ->where('subscription_order.order_status','!=','Pause')
            ->where('orders.is_subscription','1')
             ->where('subscription_order.delivery_date','<',$today)
             ->groupBy('subscription_order.store_order_id','subscription_order.delivery_date')
             ->paginate(20);
        }
        
         $details  =   DB::table('orders')
    	                ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
    	               ->where('store_orders.store_approval',1)
    	               ->where('orders.is_subscription','=',1)
    	               ->get();  
    	               
    	               
    	 $delivery = DB::table('store_delivery_boy')
    	           ->where('store_id', $store->id)
    	           ->get();
                
       return view('store.all_orders_sub.missed', compact('title','logo','ord','details','store','delivery'));         
    }
    
    
    public function change(Request $request)
    {
       $cart_id = $request->cart_id;
       
        $user = DB::table('orders')
              ->where('cart_id',$cart_id)
              ->first();
        $user_id1 = $user->user_id;
         $userwa1 = DB::table('users')
                     ->where('id',$user_id1)
                     ->first();
      $reason = 'Cancelled By Admin';
      $order_status = 'Cancelled';
      $updated_at = Carbon::now();
      $order = DB::table('orders')
                  ->where('cart_id', $cart_id)
                  ->update([
                        'cancelling_reason'=>$reason,
                        'order_status'=>$order_status,
                        'updated_at'=>$updated_at]);
      
       if($order){
        if($user->payment_method == 'COD' || $user->payment_method == 'Cod' || $user->payment_method == 'cod'){
            $newbal1 = $userwa1->wallet + $user->paid_by_wallet;  
            
            $userwalletupdate = DB::table('users')
             ->where('id',$user_id1)
             ->update(['wallet'=>$newbal1]);  
              }
          else{
              if($user->payment_status=='success'){
                  $newbal1 = $userwa1->wallet + $user->rem_price + $user->paid_by_wallet;
                  
                  $userwalletupdate = DB::table('users')
               ->where('id',$user_id1)
               ->update(['wallet'=>$newbal1]);  
              }
              else{
                   $newbal1 = $userwa1->wallet;    
              }
             }                 
           
        	 return redirect()->back()->withSuccess(trans('keywords.Updated Successfully'));
        }
        else{
         return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
        }
    }
    
        public function assigndboyo(Request $request)
    {
         
         $email=Auth::guard('store')->user()->email;
         $store= DB::table('store')
                   ->where('email',$email)
                   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
      $cart_id=$request->id;
         $d_boy = $request->dboy_id;
          $ord =DB::table('orders')
             ->where('cart_id', $cart_id)
             ->update(['dboy_id'=>$d_boy]);
             
      
      return redirect()->back()->withSuccess(trans('keywords.Assigned to Another Delivery Boy Successfully'));
    }
    
    
       public function assigndboy(Request $request)
    {
         $date = date('Y-m-d');
         $day = 1;
         $next_date = date('Y-m-d', strtotime($date.' + '.$day.' days'));
         $cart_id=$request->id;
         $d_boy = $request->d_boy;
         $boy = DB::table('delivery_boy')
              ->where('dboy_id',$d_boy)
              ->first();
        $email=Auth::guard('store')->user()->email;
         $store= DB::table('store')
                   ->where('email',$email)
                   ->first();
        $logo = DB::table('tbl_web_setting')
                ->first();
      
          $ord =DB::table('orders')
             ->where('cart_id', $cart_id)
             ->update(['dboy_id'=>$d_boy, 'time_slot'=>'anytime','delivery_date'=>$next_date,'order_status'=>'Confirmed']);
             
      
      return redirect()->back()->withSuccess(trans('keywords.Assigned to').' '.$boy->boy_name.' '. trans('keywords.Successfully'));
    }
     public function store_on_orders(Request $request)
    {
         $title = trans('keywords.Confirmed Orders');
        $email=Auth::guard('store')->user()->email;
         $store= DB::table('store')
                   ->where('email',$email)
                   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
                
        // $ord =DB::table('orders')
        //       ->join('store','orders.store_id','=','store.id')
        //      ->join('users', 'orders.user_id', '=','users.id')
        //      ->join('address', 'orders.address_id', '=','address.address_id')
        //      ->orderBy('orders.delivery_date','DESC')
        //       ->where('orders.is_subscription','=',1)
        //      ->where('orders.order_status', 'Confirmed')
        //      ->orWhere('orders.order_status', 'confirmed')
        //      ->where('orders.store_id',$store->id)
        //      ->paginate(150);
             
            // $ord = DB::table('orders')
            // ->select('*')
            // ->join('store','orders.store_id','=','store.id')
            // ->join('users','orders.user_id','=','users.id')
            // ->join('address','orders.address_id','=','address.address_id')
            // ->where('orders.is_subscription','=',1)
            // ->where(function ($query) {
            // $query->where('orders.order_status','=','Confirmed')
            // ->orWhere('orders.order_status','=','confirmed');
            // })
            // ->where('orders.store_id','=',$store->id)
            // ->paginate(150);
           
    //     $ord = DB::table('orders')
    //     ->select('subscription_order.order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status')
    //     ->join('store','orders.store_id','=','store.id')
    //     ->join('users','orders.user_id','=','users.id')
    //     ->join('address','orders.address_id','=','address.address_id')
    //     ->join('subscription_order','orders.order_id','=','subscription_order.order_id')
    //     ->where('orders.is_subscription','=',1)
    //     ->where('orders.store_id','=',$store->id)
    //     ->where(function ($query) {
    //     $query->where('subscription_order.order_status','=','Confirmed')
    //     ->orWhere('subscription_order.order_status','=','confirmed');
    //     })
    //   ->paginate(150);     
       
       
             //for search
        //   $ord = DB::table('orders')
        //     ->select('subscription_order.store_order_id','subscription_order.order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status')
        //     ->join('store','orders.store_id','=','store.id')
        //     ->join('users','orders.user_id','=','users.id')
        //     ->join('address','orders.address_id','=','address.address_id')
        //     ->join('subscription_order','orders.order_id','=','subscription_order.order_id')
        //     ->where('orders.store_id','=',$store->id);
        $ord = DB::table('orders')
        ->select('subscription_order.id as subscription_id','subscription_order.order_id','subscription_order.store_order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'delivery_boy.boy_city', 'delivery_boy.boy_loc', 'delivery_boy.store_dboy_id')
        ->join('users','orders.user_id','=','users.id')
        ->join('store','orders.store_id','=','store.id')
        ->join('address','orders.address_id','=','address.address_id')
        ->join('subscription_order','orders.cart_id','=','subscription_order.cart_id')
        ->leftjoin('delivery_boy','delivery_boy.dboy_id','=','subscription_order.dboy_id')
        ->where('orders.store_id',$store->id)
        ->where('orders.payment_method','!=', NULL)
        ->where('orders.store_id','!=', 0)
        ->where('orders.is_subscription','1')
        ->where('subscription_order.order_status','=','Confirmed');
        if($request->search_orderid  || $request->search_order_date){
            //dd(123);
            if($request->search_orderid !='' && $request->search_order_date == '' ){ 
                $ord=$ord->where("subscription_order.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
            }
           
            if($request->search_orderid == '' && $request->search_order_date != ''){
              $ord=$ord->where("subscription_order.delivery_date",'=',$request->search_order_date);
            }
            if( $request->search_orderid !='' && $request->search_order_date !=''){
                $ord=$ord->where("subscription_order.delivery_date",'=',$request->search_order_date)->where("subscription_order.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
            }
            
            $ord=$ord->where('subscription_order.order_status','=','Confirmed')->paginate(400);

        }else{
            $ord=$ord->where('subscription_order.order_status','=','Confirmed')->paginate(20);
        }     
             
            
            
            
         $details  =   DB::table('orders')
                        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                       ->where('store_orders.store_approval',1)
                       ->where('orders.is_subscription','=',1)
                       ->get();         
                
       return view('store.all_orders_sub.ongoing', compact('title','logo','ord','details','store'));         
    }
    
 public function store_all_orders(Request $request)
    {
        //dd(11);
         $title = trans('keywords.All Orders');
        $email=Auth::guard('store')->user()->email;
         $store= DB::table('store')
                   ->where('email',$email)
                   ->first();
        if($store->store_id != null){
	      $store1= DB::table('store')
	 		   ->where('id',$store->store_id)
	 		   ->first();
	 	  $storeid = $store1->id;
    	 }else{
    	      $storeid = $store->id;
    	 }
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
       
                 //for search
                 
            $ord = DB::table('orders');
            $ord->join('store','orders.store_id','=','store.id');
            $ord->join('users', 'orders.user_id', '=','users.id');
            $ord->join('address', 'orders.address_id', '=','address.address_id');
            $ord->where('orders.store_id',$storeid);
            
            //old
            // $search_orderid=$request->search_orderid;
            
            // if(!empty($request->search_orderid)){
            // $ord->where(function ($query) use ($search_orderid) {
            // $query->where("orders.cart_id",'like','%'.$search_orderid.'%')
            //  ->orWhere("users.name",'like','%'.$search_orderid.'%');
            // });
            // }
            
        //new
        if($request->search_orderid  || $request->search_order_date){
            //dd(123);
            if($request->search_orderid !='' && $request->search_order_date == '' ){ 
                //dd(111);
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
            }
           
            if($request->search_orderid == '' && $request->search_order_date != ''){
              $ord=$ord->where("orders.order_date",'=',$request->search_order_date);
            }
            if( $request->search_orderid !='' && $request->search_order_date !=''){
                $ord=$ord->where("orders.order_date",'=',$request->search_order_date)->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
            }
            
            

        }
            
            
            
            
            
            
            
            
            
            
            
            $ord=$ord->orderBy('orders.delivery_date','DESC')
            ->paginate(20);
            //->get();



        if($request->Export == "Export All"){
        
        $ord_export = DB::table('orders')->orderBy('orders.delivery_date','DESC');
        $ord_export->join('store','orders.store_id','=','store.id');
        $ord_export->join('users', 'orders.user_id', '=','users.id');
        $ord_export->join('address', 'orders.address_id', '=','address.address_id');
        $ord_export->where('orders.store_id',$storeid);
        
        // $search_orderid=$request->search_orderid;
        
        // if(!empty($request->search_orderid)){
        // $ord_export->where(function ($query) use ($search_orderid) {
        // $query->where("orders.cart_id",'like','%'.$search_orderid.'%')
        // ->orWhere("users.name",'like','%'.$search_orderid.'%');
        // });
        // }
        
                //new
        if($request->search_orderid  || $request->search_order_date){
            //dd(123);
            if($request->search_orderid !='' && $request->search_order_date == '' ){ 
                //dd(111);
                $ord_export=$ord_export->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
            }
           
            if($request->search_orderid == '' && $request->search_order_date != ''){
              $ord_export=$ord_export->where("orders.order_date",'=',$request->search_order_date);
            }
            if( $request->search_orderid !='' && $request->search_order_date !=''){
                $ord_export=$ord_export->where("orders.order_date",'=',$request->search_order_date)->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
            }
            
            

        }
        
        $ord_export=$ord_export->where('orders.is_subscription','1')
        ->get();
        
        
        $contents = "SR.NO,ORDER ID,CART PRICE,USER,ORDER DATE,PAYMENT METHOD\n";
		$i = 1;
       
		foreach ($ord_export as $key) {
		    
		    
		    if($key->si_order ==  'yes'){$payment_method="Card Payment";}else{$payment_method= $key->payment_method;}
		    $contents .= $i . ",";
            $contents .= $key->cart_id.",";
            $contents .= ($key->total_products_mrp-$key->coupon_discount) . ",";
             $contents .= $key->name."( ".$key->user_phone." )".",";
            $contents .= $key->order_date.",";
            // $contents .= $key->order_status . ",";
            $contents .= $payment_method . "\n";
            
            $i++;   
            }
        $contents = strip_tags($contents);
		header("Content-Disposition: attachment; filename=exportall" . date('d-m-Y') . ".csv");
 		print $contents;
        }
    


        $details  =   DB::table('orders')
        ->select('store_orders.*','orders.*','product_varient.ean')
        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
        ->join('product_varient', 'product_varient.varient_id', '=', 'store_orders.varient_id') 
        //->where('store_orders.store_approval',1)
        // ->where('orders.is_subscription','=',1)
        ->get();         

        $details_sub=DB::table('orders')
        ->select('*')
        ->join('subscription_order','orders.cart_id','=','subscription_order.cart_id')
        ->where('orders.is_subscription','=',1)
        ->orderBy('subscription_order.delivery_date','ASC')
        ->get();       
        
        if($request->Export != "Export All"){       
        return view('store.all_orders_sub.all_orders', compact('title','logo','ord','details','store','details_sub'));  
        }
        
    }
    public function store_out_orders(Request $request)
    {
         $title = trans('keywords.All Orders');
        $email=Auth::guard('store')->user()->email;
         $store= DB::table('store')
                   ->where('email',$email)
                   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
                
        // $ord =DB::table('orders')
        //       ->join('store','orders.store_id','=','store.id')
        //      ->join('users', 'orders.user_id', '=','users.id')
        //      ->join('address', 'orders.address_id', '=','address.address_id')
        //      ->where('orders.is_subscription','=',1)
        //       ->where('orders.order_status', 'Out_For_Delivery')
        //      ->orWhere('orders.order_status', 'out_for_delivery')
        //      ->where('orders.store_id',$store->id)
        //      ->orderBy('orders.delivery_date','DESC')
        //      ->paginate(150);
             
             
       /* $ord =DB::table('orders')
        ->select('*')
        ->join('store','orders.store_id','=','store.id')
        ->join('users','orders.user_id','=','users.id')
        ->join('address','orders.address_id','=','address.address_id')
        ->where('orders.is_subscription','=',1)
        ->where(function ($query) {
        $query->where('orders.order_status','=','Out_For_Delivery')
        ->orWhere('orders.order_status','=','out_for_delivery');
        })
        ->where('orders.store_id','=',$store->id)
        ->orderBy('orders.delivery_date','desc')
        ->paginate(150);*/   
        
        
        
    //     $ord = DB::table('orders')
    //     ->select('subscription_order.order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status')
    //     ->join('store','orders.store_id','=','store.id')
    //     ->join('users','orders.user_id','=','users.id')
    //     ->join('address','orders.address_id','=','address.address_id')
    //     ->join('subscription_order','orders.order_id','=','subscription_order.order_id')
    //     ->where('orders.is_subscription','=',1)
    //     ->where(function ($query) {
    //     $query->where('subscription_order.order_status','=','Out_For_Delivery')
    //     ->orWhere('subscription_order.order_status','=','out_For_Delivery');
    //     })
    //   ->paginate(150);   
       
       
                    //for search
        $ord = DB::table('orders')
        ->select('subscription_order.store_order_id','subscription_order.order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status')
        ->join('store','orders.store_id','=','store.id')
        ->join('users','orders.user_id','=','users.id')
        ->join('address','orders.address_id','=','address.address_id')
        ->join('subscription_order','orders.order_id','=','subscription_order.order_id')
        ->where('orders.is_subscription','1')->where('subscription_order.order_status','=','Out_For_Delivery');
         
        if($request->search_orderid  || $request->search_order_date){
            //dd(123);
            if($request->search_orderid !='' && $request->search_order_date == '' ){ 
                //dd(111);
                $ord=$ord->where("subscription_order.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
            }
           
            if($request->search_orderid == '' && $request->search_order_date != ''){
              $ord=$ord->where("subscription_order.delivery_date",'=',$request->search_order_date);
            }
            if( $request->search_orderid !='' && $request->search_order_date !=''){
                $ord=$ord->where("subscription_order.delivery_date",'=',$request->search_order_date)->where("subscription_order.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
            }
            
            $ord=$ord->where('subscription_order.order_status','=','Out_For_Delivery')->paginate(20);
               // ->orWhere('subscription_order.order_status','=','Out_For_Delivery')
            

        }else{
           
            $ord=$ord->where('subscription_order.order_status','=','Out_For_Delivery')->paginate(20);
                //->orWhere('subscription_order.order_status','=','Out_For_Delivery')
            
        }
       
 
         $details  =   DB::table('orders')
                        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                       ->where('store_orders.store_approval',1)
                       ->where('orders.is_subscription','=',1)
                       ->get();         
                
       return view('store.all_orders_sub.out_orders', compact('title','logo','ord','details','store'));         
    }
    
    public function store_failed_orders(Request $request)
    {
         $title = trans('keywords.Payment Failed Orders');
       $email=Auth::guard('store')->user()->email;
         $store= DB::table('store')
                   ->where('email',$email)
                   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
                
            // $ord =DB::table('orders')
            // ->join('store','orders.store_id','=','store.id')
            // ->join('users', 'orders.user_id', '=','users.id')
            // ->join('address', 'orders.address_id', '=','address.address_id')
            // ->where('orders.payment_status', 'failed')
            // ->where('orders.is_subscription','=',1)
            // ->where('orders.store_id',$store->id)
            // ->orderBy('orders.delivery_date','DESC')
            // ->paginate(150);
            
        
                             //for search
   $ord = DB::table('orders')
   ->select('subscription_order.store_order_id','subscription_order.order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status')
        ->join('store','orders.store_id','=','store.id')
        ->join('users','orders.user_id','=','users.id')
        ->join('address','orders.address_id','=','address.address_id')
         ->join('subscription_order','orders.order_id','=','subscription_order.order_id')
         ->where('orders.store_id',$store->id);
        if($request->search_orderid  || $request->search_order_date){
            //dd(123);
            if($request->search_orderid !='' && $request->search_order_date == '' ){ 
                $ord=$ord->where("subscription_order.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
            }
           
            if($request->search_orderid == '' && $request->search_order_date != ''){
              $ord=$ord->where("subscription_order.delivery_date",'=',$request->search_order_date);
            }
            if( $request->search_orderid !='' && $request->search_order_date !=''){
                $ord=$ord->where("subscription_order.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%')->where("subscription_order.delivery_date",'=',$request->search_order_date);
            }
            
            $ord=$ord->where('orders.is_subscription','1')
              ->where('orders.payment_status', 'failed')
             ->paginate(400);

        }else{
            $ord=$ord->where('orders.is_subscription','1')
              ->where('orders.payment_status', 'failed')
             ->paginate(20);
        }
           
             
         $details  =   DB::table('orders')
                        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                       ->where('store_orders.store_approval',1)
                       ->where('orders.is_subscription','=',1)
                       ->get();         
                
       return view('store.all_orders_sub.failed', compact('title','logo','ord','details','store'));         
    }
    
    
    /* Subscription Order Report */
    
    
     public function subscription_order_reports(Request $request)
      {
         // dd(11);
        $society_search_list=$request->society; 
        $society=$request->society;

        
        $today=date('Y-m-d'); 
        $orders_status=$request->orders_status;  
        $title=$orders_status." Orders";
        
        $email=Auth::guard('store')->user()->email;
        $store= DB::table('store')
                   ->where('email',$email)
                   ->first();
        //dd($store);
        $storeroleid = $store->store_role_id;
        $store_role = DB::table('store_roles')
                   //->where('store_role_id ',$store->store_role_id)
                   ->where('store_role_id',$storeroleid)
                   ->first();
                   //dd($store_role);
        if($store->store_id!=NULL){
            $storeid = $store->store_id;
        }else{
            $storeid = $store->id;
        }
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        
        $result_Filter = DB::table('orders');
        $result_Filter->select('orders.order_date','subscription_order.cancel_reason','subscription_order.si_payment_flag','orders.si_order', 'product_varient.ean','subscription_order.out_of_delivery_datetime','subscription_order.id as subscription_idsss','subscription_order.delivery_unique_code','subscription_order.complete_delivery_datetime','address.building_villa','address.street','subscription_order.subscription_id as subscription_id','subscription_order.order_id','subscription_order.store_order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'delivery_boy.boy_city', 'delivery_boy.boy_loc', 'delivery_boy.store_dboy_id');
        $result_Filter->join('users','orders.user_id','=','users.id');
        $result_Filter->join('store','orders.store_id','=','store.id');
        $result_Filter->join('address','orders.address_id','=','address.address_id');
        $result_Filter->join('subscription_order','orders.cart_id','=','subscription_order.cart_id');
        $result_Filter->leftjoin('store_orders','store_orders.store_order_id','=','subscription_order.store_order_id');
        $result_Filter->leftjoin('product_varient','product_varient.varient_id','=','store_orders.varient_id');
        $result_Filter->leftjoin('delivery_boy','delivery_boy.dboy_id','=','subscription_order.dboy_id');
        $result_Filter->where('orders.store_id',$storeid);
        $result_Filter->where('orders.payment_method','!=', NULL);
        $result_Filter->where('orders.store_id','!=', 0);
        $result_Filter->where('orders.is_subscription','1');
        if($orders_status != 'All' && $orders_status != 'Missed'){
        $result_Filter->where('subscription_order.order_status','=',$orders_status);
        }
        if(!empty($request->search_orderid)){ 
        $searchValue=$request->search_orderid;
         $result_Filter->where(function ($query) use ($searchValue) {
            $query->where('subscription_order.cart_id','like','%'.$searchValue.'%')
            ->orWhere('users.name','like','%'.$searchValue.'%')
            ->orWhere('subscription_order.id','like','%'.$searchValue.'%')
            ->orWhere('product_varient.ean','like','%'.$searchValue.'%')
            ->orWhere('subscription_order.delivery_unique_code','like','%'.$searchValue.'%');
            });
        }
   
        if(!empty($request->from_order_date) != '' && !empty($request->to_order_date) != ''){
        $from_order_date=$request->from_order_date;
        $to_order_date=$request->to_order_date;
        $result_Filter->whereBetween('subscription_order.delivery_date',[$from_order_date,$to_order_date]);
        }
        
        if(!empty($request->from_orders_date) != '' && !empty($request->to_orders_date) != ''){
        $from_orders_date=$request->from_orders_date;
        $to_orders_date=$request->to_orders_date;
        $result_Filter->whereBetween('orders.order_date',[$from_orders_date,$to_orders_date]);
        }
        
        if(!empty($request->time_slots))
        {
         $time_slots=$request->time_slots;
         $result_Filter->where('subscription_order.time_slot',$time_slots);
        }
            
        if($orders_status != 'All' && $orders_status != 'Missed'){
        $result_Filter->where('subscription_order.order_status','=',$orders_status);
        }
        
        if(!empty($society_search_list))
        {
        $result_Filter->whereIn('address.society_id',$society_search_list);
        }
        
        if($orders_status == 'Missed')
        {
        $result_Filter->where('subscription_order.order_status','!=','Completed');
        $result_Filter->where('subscription_order.order_status','!=','Cancelled');
        $result_Filter->where('subscription_order.order_status','!=','Pause');
        $result_Filter->where('subscription_order.delivery_date','<',$today);
        }
        
        $ord=$result_Filter->orderBy('subscription_order.delivery_date','DESC'); 
        if(!empty($orders_status) && empty($society_search_list) && empty($request->time_slots) &&  empty($request->from_order_date) && empty($request->to_order_date) && empty($request->search_orderid))
        {
        $ord=$result_Filter->paginate(20);   
        }else
        {
        $ord=$result_Filter->paginate(20);     
        }
            
            
            
         $details  =   DB::table('orders')
                        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                       ->where('store_orders.store_approval',1)
                       ->where('orders.is_subscription','=',1)
                       ->get();    
         
         
         
                       
        $timeslots_list = DB::table('tbl_time_slots')
            ->get();
            
            
            
        $store_area_list = DB::table('service_area')
        ->where('service_area.store_id',$storeid)
        ->get();
        
        
        if($request->Export == "Export All"){
            
        $result_export = DB::table('orders');
        $result_export->select('orders.order_date','subscription_order.cancel_reason','subscription_order.si_payment_flag','orders.si_order','product_varient.ean','subscription_order.subscription_id','subscription_order.id as subscription_idsss','subscription_order.delivery_unique_code','subscription_order.order_id','subscription_order.store_order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.building_villa','address.street','address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'delivery_boy.boy_city', 'delivery_boy.boy_loc', 'delivery_boy.store_dboy_id');
        $result_export->join('users','orders.user_id','=','users.id');
        $result_export->join('store','orders.store_id','=','store.id');
        $result_export->join('address','orders.address_id','=','address.address_id');
        $result_export->join('subscription_order','orders.cart_id','=','subscription_order.cart_id');
        $result_export->leftjoin('store_orders','store_orders.store_order_id','=','subscription_order.store_order_id');
        $result_export->leftjoin('product_varient','product_varient.varient_id','=','store_orders.varient_id');
        $result_export->leftjoin('delivery_boy','delivery_boy.dboy_id','=','subscription_order.dboy_id');
        $result_export->where('orders.store_id',$storeid);
        $result_export->where('orders.payment_method','!=', NULL);
        $result_export->where('orders.store_id','!=', 0);
        $result_export->where('orders.is_subscription','1');
        if($orders_status != 'All' && $orders_status != 'Missed'){
        $result_export->where('subscription_order.order_status','=',$orders_status);
        }
        if(!empty($request->search_orderid)){ 
        $searchValue=$request->search_orderid;
         $result_export->where(function ($query) use ($searchValue) {
            $query->where('subscription_order.cart_id','like','%'.$searchValue.'%')
            ->orWhere('users.name','like','%'.$searchValue.'%')
            ->orWhere('subscription_order.id','like','%'.$searchValue.'%')
            ->orWhere('product_varient.ean','like','%'.$searchValue.'%')
            ->orWhere('subscription_order.delivery_unique_code','like','%'.$searchValue.'%');
            });
        }
   
        if(!empty($request->from_order_date) != '' && !empty($request->to_order_date) != ''){
        $from_order_date=$request->from_order_date;
        $to_order_date=$request->to_order_date;
        $result_export->whereBetween('subscription_order.delivery_date',[$from_order_date,$to_order_date]);
        }
        
        if(!empty($request->from_orders_date) != '' && !empty($request->to_orders_date) != ''){
        $from_orders_date=$request->from_orders_date;
        $to_orders_date=$request->to_orders_date;
        $result_export->whereBetween('orders.order_date',[$from_orders_date,$to_orders_date]);
        }
        
        if(!empty($request->time_slots))
        {
        $time_slots=$request->time_slots;
         $result_export->where('subscription_order.time_slot',$time_slots); 
        }
            
        if($orders_status != 'All' && $orders_status != 'Missed'){
        $result_export->where('subscription_order.order_status','=',$orders_status);
        }
        
        if($orders_status == 'Missed')
        {
        $result_export->where('subscription_order.order_status','!=','Completed');
        $result_export->where('subscription_order.order_status','!=','Cancelled');
        $result_export->where('subscription_order.order_status','!=','Pause');
        $result_export->where('subscription_order.delivery_date','<',$today);
        }
        
        if(!empty($society_search_list))
        {
        $result_export->whereIn('address.society_id',$society_search_list);
        }
        
        
        $exports=$result_export->get();
        if($orders_status == 'Pause'){
        $contents = "SR.NO,ORDER ID || SUBSCRIPTION ID,DELIVERY ID,PRICE,CUSTOMER,OTHER STATUS,DELIVERY DATE,BARCODE,STATUS,PAYMENT METHOD,PAYMENT STATUS,DELIVERY ADDRESS,PRODUCT NAME,QTY,TAX,BASIC PRICE,TOTAL PRICE,CANCEL ORDER REASON,Delivered By \n";
        } else {
        $contents = "SR.NO,ORDER ID || SUBSCRIPTION ID,DELIVERY ID,PRICE,CUSTOMER,DELIVERY DATE,BARCODE,STATUS,PAYMENT METHOD,PAYMENT STATUS,DELIVERY ADDRESS,PRODUCT NAME,QTY,TAX,BASIC PRICE,TOTAL PRICE,CANCEL ORDER REASON,Delivered By \n";
        }
		$i = 1;
       
		foreach ($exports as $key) {
		    
		     $list=DB::table('store_orders')
             ->where('store_order_id',$key->store_order_id)
             ->select('*')
             ->first();
             
             $address=DB::table('address')
             ->where('address_id',$key->address_id)
             ->select('*')
             ->first();
             
             
            $subscription_id=$key->subscription_id;
            $subscriptionorder=DB::table('subscription_order')
            ->where('subscription_id',$subscription_id)
            ->where('order_status','!=','Pause')
            ->select('order_status')
            ->first(); 
             
            if($orders_status == 'Pause'){ 
            if(@$subscriptionorder->order_status ==NULL || @$subscriptionorder->order_status==""){
            $oldorder_status='Completed'; 
            }else
            {
            $oldorder_status=@$subscriptionorder->order_status;
            }
            } 
             
             
             if($key->si_order ==  'yes'){$payment_method="Card Payment";}else{$payment_method= $key->payment_method;}
             if($key->si_payment_flag == 'no' && @$subscriptionorder->order_status !="Completed"){$payments="Pending";}else{$payments="Success";}
              
            $basic_price=$list->price/$list->qty;
            $product_name=$list->product_name." ( ".$list->quantity." ".$list->unit." )";
            $product_names=str_replace(","," ",$product_name);
            
            
            $addressss=$address->building_villa." || ".$address->street." || ".$address->society." || ".$address->city." || ".$address->landmark;
            $addresss=str_replace(',', ' ',$addressss);
            $contents .= $i . ",";
            $contents .= $key->cart_id." || ".$key->subscription_id. ",";
            $contents .= $key->delivery_unique_code . ",";
            $contents .= $list->price . ",";
            $contents .= $key->name."( ".$key->user_phone." )".",";
            if($orders_status == 'Pause'){ 
            $contents .= $oldorder_status.",";
            }
            $contents .= $key->delivery_date."( ".$key->time_slot." )".",";
            $contents .= $key->ean . ",";
            $contents .= $key->order_status . ",";
            $contents .= $payment_method . ",";
            $contents .= $payments . ",";
            $contents .= $addresss . ",";
            $contents .= $product_names.",";
            $contents .= $list->qty. ",";
            $contents .= $list->tx_per . ",";
            $contents .= $basic_price. ",";
            $contents .= $list->price . ",";
            $contents .= $key->cancel_reason . ",";
            $contents .= $key->boy_name . "\n";
            $i++;   
            }
        $contents = strip_tags($contents);
		header("Content-Disposition: attachment; filename=exportall" . date('d-m-Y') . ".csv");
 		print $contents;
        }
    
        if($request->Export != "Export All"){
       return view('store.subscription_report.subscription_report', compact('store_role','title','orders_status','logo','ord','details','store','timeslots_list','store_area_list','society'));         
        }
            
}



 
    
  public function delivery_wise_orders_report(Request $request)
      {

        $today=date('Y-m-d'); 
        $orders_status='All';
        $title=$orders_status." Orders";
        $email=Auth::guard('store')->user()->email;
        $store= DB::table('store')
                   ->where('email',$email)
                   ->first();
        if($store->store_id != null){
	      $store1= DB::table('store')
	 		   ->where('id',$store->store_id)
	 		   ->first();
	 	  $storeid = $store1->id;
    	 }else{
    	      $storeid = $store->id;
    	 }
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
    
        $result_Filter =DB::table('delivery_boy');
        $result_Filter->join('subscription_order','subscription_order.dboy_id','=','delivery_boy.dboy_id');
        $result_Filter->select('delivery_boy.*');
        $result_Filter->where('subscription_order.store_id',$storeid);
        $result_Filter->groupBy('subscription_order.dboy_id');
        $ords=$result_Filter->get();   
        $ord=array();
         foreach($ords as $ordss)
         {
                
        $result_com =DB::table('subscription_order');
        $result_com->select('subscription_order.*');
        $result_com->where('subscription_order.dboy_id',$ordss->dboy_id);
        $result_com->where('subscription_order.order_status','Completed');
        if(!empty($request->from_order_date) != '' && !empty($request->to_order_date) != ''){
        $from_order_date=$request->from_order_date;
        $to_order_date=$request->to_order_date;
        $result_com->whereBetween('subscription_order.delivery_date',[$from_order_date,$to_order_date]);
        }
        $com_order=$result_com->get();
        
        
        $result_out =DB::table('subscription_order');
        $result_out->select('subscription_order.*');
        $result_out->where('subscription_order.dboy_id',$ordss->dboy_id);
        $result_out->where('subscription_order.order_status','Out_For_Delivery');
        if(!empty($request->from_order_date) != '' && !empty($request->to_order_date) != ''){
        $from_order_date=$request->from_order_date;
        $to_order_date=$request->to_order_date;
        $result_out->whereBetween('subscription_order.delivery_date',[$from_order_date,$to_order_date]);
        }
        $out_order=$result_out->get();
        
        
        $result_con =DB::table('subscription_order');
        $result_con->select('subscription_order.*');
        $result_con->where('subscription_order.dboy_id',$ordss->dboy_id);
        $result_con->where('subscription_order.order_status','Confirmed');
        if(!empty($request->from_order_date) != '' && !empty($request->to_order_date) != ''){
        $from_order_date=$request->from_order_date;
        $to_order_date=$request->to_order_date;
        $result_con->whereBetween('subscription_order.delivery_date',[$from_order_date,$to_order_date]);
        }
        $con_order=$result_con->get();
        
          $ord[]=array( 
              'boy_name'=>$ordss->boy_name,
              'boy_phone'=>$ordss->boy_phone,
              'com_order'=>count($com_order),
              'out_order'=>count($out_order),
              'con_order'=>count($con_order)
              );    
         }
            
         
         return view('store.subscription_report.delivery_wise_orders_report', compact('title','orders_status','logo','ord','store'));         
} 

    
    
    function pause_and_resume_order(Request $request)
    {
        
        $idss=$request->subscription_idsss;
        $pause_idsss=$request->pause_idsss;
        // echo $idss;
        // die;
        if($pause_idsss == 'pause'){
        $subscription_ordersss = DB::table('subscription_order')
        ->select('store_order_id','id','cart_id','delivery_date','subscription_id')
        ->where('id', $idss)
        ->where('order_status', 'Pending')
        ->first();
         $pause_reason="Pause by store admin";
        }else
        {
         $subscription_ordersss = DB::table('subscription_order')
        ->select('store_order_id','id','cart_id','delivery_date','subscription_id')
        ->where('id', $idss)
        ->where('order_status', 'Pause')
        ->first();  
         $pause_reason="Resume by store admin";
        }
        
        $store_order_id=$subscription_ordersss->store_order_id;
        $id=$subscription_ordersss->id;
        $subscription_idss=$subscription_ordersss->subscription_id;
        $cart_id=$subscription_ordersss->cart_id;
        $delivery_datessss=$subscription_ordersss->delivery_date;
        $today_date=date('Y-m-d');
       
        
        $olds_dataa = DB::select("SELECT id FROM `subscription_order` WHERE `store_order_id`='$store_order_id' and order_status='Pause'");
        $subscription_id_olds=array();       
        foreach($olds_dataa as $oldsdataa)
        {
         $subscription_id_olds[]=$oldsdataa->id; 
        }
       
        $subscription_id_old=implode(',',$subscription_id_olds);
         
         if($pause_idsss == 'pause')
         {
            $subscription_id_old .=','.$id;
            $subscription_id_old1=explode(',',$subscription_id_old);
            
            foreach($subscription_id_old1 as $key => $link) 
            { 
            if($link === '') 
            { 
            unset($subscription_id_old1[$key]); 
            } 
            } 
            $subscription_id_old12 = array_values($subscription_id_old1);
            $message="Pause successfully";
             
         }else
         {
            $subscription_id_old1=explode(',',$subscription_id_old);
            foreach($subscription_id_old1 as $key => $link) 
            { 
            if($link == $id) 
            { 
            unset($subscription_id_old1[$key]); 
            } 
            }
            
            $subscription_id_old12 = array_values($subscription_id_old1);
            $message="Resume successfully";
         }
         
        //  print_r($subscription_id_old12);
        //  die;
         
        $Pending_Orders=DB::table('subscription_order')
        ->where('cart_id',$cart_id)
        ->where('store_order_id',$store_order_id)
        ->where('delivery_date','>=',$today_date)
        ->update(['order_status'=>"Pending",
        'pause_reason'=>""]);
        
        $sub_order=$subscription_id_old12;
        for($i=0;$i<count($sub_order);$i++)
        {
        $sub_order_id=$sub_order[$i];
        $pause_order=DB::table('subscription_order')
        ->where('id',$sub_order_id)
        ->where('delivery_date','>=',$today_date)
        ->update(['pause_reason'=>$pause_reason,
        'order_status'=>"Pause"]);
        } 
        
        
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
        
        $store_details = DB::table('store_orders')
        ->where('store_order_id',$store_order_id)
        ->first();
        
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
        
        $order_id=$ongoings->order_id;
        $datess=$subscription_orders->delivery_date;
        $repeat_orders=$store_details->repeat_orders;
        $total_delivery=count($sub_order);
        $is_subscription=1;
        $created_at = Carbon::now();
        $time_slot=$orderssss->time_slot;
        $user_id=$orderssss->user_id;
        
        
        $repeat_orderss=explode(",",$repeat_orders);
        $repeat_tatal=count($repeat_orderss);
        $total_records=($orderssss->total_delivery*$repeat_tatal)+count($pause_total);
        $delete_recordss=count($other_total)-$total_records;
        
        //delete records
        
        if($delete_recordss > 0){
        $delete_records=DB::table('subscription_order')
        ->where('cart_id',$cart_id)
        ->where('store_order_id',$store_order_id)
        ->orderBy('id', 'DESC')
        ->take($delete_recordss)
        ->delete();
        }
        
        
        //insert records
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
        
        $numbers =$subscription_id_old12;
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
        
        
    //set first to last puase records    
        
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
    $numbers =$subscription_id_old12;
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
    
     sleep(5);
    
     $subscription_ordersssss = DB::table('subscription_order')
    ->select('delivery_date')
    ->where('subscription_id',$subscription_idss)
    ->where('order_status','Pending')
    ->first();
    
    $pause_data_deliveryss=date("d F", strtotime(@$delivery_datessss));
    $resume_data_deliveryss=date("d F", strtotime(@$subscription_ordersssss->delivery_date));
    $resume_data_deliveryss_new_sms=@$pause_data_deliveryss;
    
    $pause_by="store";
    
    if($pause_idsss == 'pause')
     {
         
        // //Customer mail & sms
        // $this->subscription_order_pause_mail($cart_id, $store_order_id, $user_id, $pause_data_deliveryss, $resume_data_deliveryss,$time_slot,$pause_by);
        // $successmsg = $this->subsscription_order_pause_sms($cart_id,$store_order_id,$user_id,$pause_data_deliveryss,$resume_data_deliveryss,$time_slot,$pause_by);
        // //Store Mail & sms
        // $this->subscription_order_pause_mailstore($cart_id, $store_order_id, $user_id, $pause_data_deliveryss, $resume_data_deliveryss,$time_slot,$pause_by);
        // $this->subsscription_order_pause_smsstore($cart_id,$store_order_id,$user_id,$pause_data_deliveryss,$resume_data_deliveryss,$time_slot,$pause_by);
         
     }else
     {
        // //Customer mail & sms
        // $successmsg = $this->subsscription_order_resume_sms($cart_id,$store_order_id,$user_id,$pause_data_deliveryss,$resume_data_deliveryss_new_sms,$time_slot,$pause_by);
        // $this->subscription_order_resume_mail($cart_id, $store_order_id, $user_id, $pause_data_deliveryss, $resume_data_deliveryss_new_sms,$time_slot,$pause_by);
        // //Store Mail & sms
        // $this->subsscription_order_resume_smsstore($cart_id,$store_order_id,$user_id,$pause_data_deliveryss,$resume_data_deliveryss_new_sms,$time_slot,$pause_by);
        // $this->subscription_order_resume_mailstore($cart_id, $store_order_id, $user_id, $pause_data_deliveryss, $resume_data_deliveryss_new_sms,$time_slot,$pause_by);
         
     }
    
        
     return redirect()->back()->withSuccess(trans($message));
    }
    
    
    
    
    
    //Coupon code functionality
    
      
  public function coupon_wise_orders_report(Request $request)
      {

        $today=date('Y-m-d'); 
        $orders_status='All';
        $title=$orders_status." Orders";
        $email=Auth::guard('store')->user()->email;
        $store= DB::table('store')
                   ->where('email',$email)
                   ->first();
        	 if($store->store_id != null){
	      $store1= DB::table('store')
	 		   ->where('id',$store->store_id)
	 		   ->first();
	 	  $storeid = $store1->id;
    	 }else{
    	      $storeid = $store->id;
    	 }
       // dd($storeid);
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
                
        if(!empty($request->search_data) != ''){
        $search_data=$request->search_data;  
        $wheress=" and (users.name LIKE '%$search_data%' or orders.coupon_code LIKE '%$search_data%' )";
        }else
        {
         $wheress=" ";
        }

        // $ordss = DB::select("SELECT store_orders.varient_id,users.id,users.name,users.email,users.user_phone,orders.delivery_date,orders.delivery_date,orders.coupon_code,GROUP_CONCAT(orders.cart_id) as cart_id ,count(id) as total_coupon FROM orders 
        // JOIN users ON orders.user_id=users.id 
        // JOIN store_orders ON orders.cart_id=store_orders.order_cart_id 
        // WHERE coupon_id !='NULL' and orders.store_id='$store->id' $wheress 
        // GROUP BY user_id,coupon_code ORDER BY id ASC");
        
        $ordss = DB::select("SELECT orders.coupon_discount,orders.coupon_code,orders.delivery_date,orders.coupon_code,product_varient.ean,GROUP_CONCAT(product_varient.ean) as barcode,store_orders.varient_id,users.id,users.name,users.email,users.user_phone,orders.coupon_code,GROUP_CONCAT(orders.cart_id) as cart_id ,count(id) as total_coupon FROM orders 
        JOIN users ON orders.user_id=users.id 
        JOIN store_orders ON orders.cart_id=store_orders.order_cart_id 
        JOIN product_varient ON store_orders.varient_id=product_varient.varient_id 
        WHERE coupon_id !='NULL' and orders.store_id='$storeid' $wheress GROUP BY user_id,coupon_code ORDER BY id ASC");
       // dd($ordss);

        return view('store.subscription_report.coupon_wise_orders_report', compact('title','logo','ordss','store'));         
    } 

    
    function order_si_payment_deduction(Request $request)
      {
         
        
            $idss=$request->subscription_id_payment;
            $today_date=date('Y-m-d');
            $order_list=DB::table('subscription_order')
            ->select('subscription_order.cart_id')
            ->join('orders','subscription_order.cart_id','=','orders.cart_id')
            ->where('subscription_order.delivery_date','=',$today_date)
            ->where('subscription_order.si_payment_flag','=','no')
            ->where('subscription_order.subscription_id','=',$idss)
            ->where('subscription_order.order_status','=','Pending')
            ->where('orders.si_order','=','yes')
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
                ->where('subscription_order.subscription_id','=',$idss)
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
                $wallet= $wall->wallet;
                }else{
                $wallet= 0;
                }
                 
                $reserve_amt=DB::select("SELECT subscription_order.cart_id,store_orders.price as prices,subscription_order.store_order_id ,count(subscription_order.store_order_id)as cnt_total
                FROM store_orders join subscription_order on store_orders.store_order_id = subscription_order.store_order_id join orders on orders.cart_id=subscription_order.cart_id  WHERE subscription_order.user_id='$user_id' and (subscription_order.order_status='Pending' OR subscription_order.order_status='Out_For_Delivery' OR subscription_order.order_status='Confirmed') and orders.si_order='no'  GROUP BY store_orders.store_order_id");
                $total_reserve_amt=0;
                foreach($reserve_amt as $totalreserveamt)
                {
                $total_reserve_amt=($total_reserve_amt + ($totalreserveamt->cnt_total * $totalreserveamt->prices));
                }
                
                $total_wallet=round($wallet - $total_reserve_amt,2);
                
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
                'payment_status'=>$si_create_data->si_charge_status,
                'reference_no'=>trim($si_create_data->reference_no),
                // 'bank_ref_no'=>trim($si_create_data->bank_ref_no),
                'receipt_no'=>trim($si_create_data->receipt_no),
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
                    ->where('subscription_order.delivery_date','=',$today_date)
                    ->where('subscription_order.order_status','=','Pending')
                    ->where('subscription_order.subscription_id','=',$idss)
                    ->update([
                    'si_payment_flag'=>'yes',
                    'si_sub_ref_no'=>trim($si_sub_ref_no),
                    'si_mer_charge_ref_no'=>trim($si_mer_charge_ref_no),
                    'reference_no'=>trim($si_create_data->reference_no),
                    'bank_ref_no'=>trim($si_create_data->bank_ref_no),
                    'deduction_amt'=>'',
                    'payment_status'=>'4',
                    'deduction_date'=>date('Y-m-d H:i:s')
                    ]);
                    
                    
                    //Sucess SMS & Mail
                    
                    $user_details=DB::table('users')
                    ->select('email','user_phone','name')
                    ->where('id','=',$user_id)
                    ->first();
                    
                    $user_name=$user_details->name;
                    
                    //SMS
                    
                    $key="1ZvL1hbH1WAKX";
                    $SenderId="Quickart";
                    $order_ids=$cart_id;
                    
                    
                    if($wallet_deduction_amt > 0)
                    {
                    //$message="Your payment of ".$total_deduction_amt." AED for Order ID ".$order_ids." is successful. You will receive delivery as per your chosen schedule."; 
                    $message="Your payment of ".$orders_amt." AED for Order ID #".$order_ids." is successfully deducted by store. You will receive delivery as per your chosen schedule. Amount deducted from your wallet is ".$wallet_deduction_amt." AED and amount deducted from your card is ".$total_deduction_amt." AED";
                    }else
                    {
                    //$message="Your payment of ".$total_deduction_amt." AED for Order ID ".$order_ids." is successful. You will receive delivery as per your chosen schedule."; 
                    $message="Your payment of ".$total_deduction_amt." AED for Order ID #".$order_ids." is successfully deducted by store. You will receive delivery as per your chosen schedule.Amount deducted from your card is ".$total_deduction_amt." AED";
                    }
                    
                    $Contacts="971".$user_details->user_phone;
                    $url="https://smsapp.smartvision.ae/api/Service/SendSMS?Key=".$key."&SenderId=".$SenderId."&Msg=".urlencode($message)."&Contacts=".$Contacts;
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $curl_scraped_page = curl_exec($ch);
                    curl_close($ch);
                    
                     
                    //Notification
                    
                    $notification_title="Hey ".$user_name.", your payment is successful.";
                    if($wallet_deduction_amt > 0)
                    {
                    //$notification_text="Your payment of ".$total_deduction_amt." AED for Order ID ".$order_ids." is successful. You will receive delivery as per your chosen schedule.";
                    $notification_text="Your payment of ".$orders_amt." AED for Order ID #".$order_ids." is successfully deducted by store. You will receive delivery as per your chosen schedule. Amount deducted from your wallet is ".$wallet_deduction_amt." AED and amount deducted from your card is ".$total_deduction_amt." AED";
                    }else
                    {
                    //$notification_text="Your payment of ".$total_deduction_amt." AED for Order ID ".$order_ids." is successful. You will receive delivery as per your chosen schedule.";
                    $notification_text="Your payment of ".$total_deduction_amt." AED for Order ID #".$order_ids." is successfully deducted by store. You will receive delivery as per your chosen schedule.Amount deducted from your card is ".$total_deduction_amt." AED";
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
                    
                    if($wallet_deduction_amt > 0)
                    {
                    //$message="Your payment of ".$total_deduction_amt." AED for Order ID ".$order_ids." is successful. You will receive delivery as per your chosen schedule."; 
                    $message="Your payment of ".$orders_amt." AED for Order ID #".$order_ids." is successful. Amount deducted from your wallet is ".$wallet_deduction_amt." AED and amount deducted from your card is ".$total_deduction_amt." AED";
                    }else
                    {
                    //$message="Your payment of ".$total_deduction_amt." AED for Order ID ".$order_ids." is successful. You will receive delivery as per your chosen schedule."; 
                    $message="Your payment of ".$total_deduction_amt." AED for Order ID #".$order_ids." is successful. Amount deducted from your card is ".$total_deduction_amt." AED";
                    }
                    
                    return redirect()->back()->withSuccess(trans($message));
                    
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
                    
                    $key="1ZvL1hbH1WAKX";
                    $SenderId="Quickart";
                    $order_ids=$cart_id;
                    $message="Payment failed for Subscription ID ".$order_ids.", please make sure sufficient fund available"; 
                    $Contacts="971".$user_details->user_phone;
                    $url="https://smsapp.smartvision.ae/api/Service/SendSMS?Key=".$key."&SenderId=".$SenderId."&Msg=".urlencode($message)."&Contacts=".$Contacts;
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $curl_scraped_page = curl_exec($ch);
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
                    
                    
                    $message="Payment failed for Subscription ID ".$order_ids.", please make sure sufficient fund is available";
                    return redirect()->back()->withErrors(trans($message));
                    
                        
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
                
                
                 $update_= DB::table('subscription_order')
                    ->where('subscription_order.cart_id','=',$cart_id)
                    ->where('subscription_order.delivery_date','=',$today_date)
                    ->where('subscription_order.subscription_id','=',$idss)
                    ->where('subscription_order.order_status','=','Pending')
                    ->update([
                    'si_payment_flag'=>'yes',
                    'si_sub_ref_no'=>trim($si_sub_ref_no),
                    'si_mer_charge_ref_no'=>trim($si_mer_charge_ref_no),
                    'reference_no'=>'',
                    'bank_ref_no'=>'',
                    'deduction_amt'=>'',
                    'payment_status'=>'4',
                    'deduction_date'=>date('Y-m-d H:i:s')
                    ]);
                    
                    
                    
                   //Sucess SMS & Mail
                    
                    $user_details=DB::table('users')
                    ->select('email','user_phone','name')
                    ->where('id','=',$user_id)
                    ->first();
                    
                    $user_name=$user_details->name;
                    
                    //SMS
                    
                    $key="1ZvL1hbH1WAKX";
                    $SenderId="Quickart";
                    $order_ids=$cart_id;
                    $total_deduction_amt=$orders_amt;
                    
                    //$message="Your payment of ".$total_deduction_amt." AED for Order ID ".$order_ids." is successful. You will receive delivery as per your chosen schedule."; 
                    $message="Your payment of ".$total_deduction_amt." AED for Order ID #".$order_ids." is successfully deducted by store. You will receive delivery as per your chosen schedule. Amount deducted from your wallet is ".$total_deduction_amt." AED";
                    $Contacts="971".$user_details->user_phone;
                    $url="https://smsapp.smartvision.ae/api/Service/SendSMS?Key=".$key."&SenderId=".$SenderId."&Msg=".urlencode($message)."&Contacts=".$Contacts;
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $curl_scraped_page = curl_exec($ch);
                    curl_close($ch);
                    
                     
                    //Notification
                    
                    $notification_title="Hey ".$user_name.", your payment is successful.";
                    //$notification_text="Your payment of ".$total_deduction_amt." AED for Order ID ".$order_ids." is successful. You will receive delivery as per your chosen schedule.";
                    $notification_text="Your payment of ".$total_deduction_amt." AED for Order ID #".$order_ids." is successfully deducted by store. You will receive delivery as per your chosen schedule. Amount deducted from your wallet is ".$total_deduction_amt." AED";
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
                    
                    $message="Your payment of ".$total_deduction_amt." AED for Order ID #".$order_ids." is successful. You will receive delivery as per your chosen schedule. Amount deducted from your wallet is ".$total_deduction_amt." AED";
                    return redirect()->back()->withErrors(trans($message));
                    
                    }
                  
                }
                 
                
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
    
    function produt_report(Request $request)
     {
        $today=date('Y-m-d'); 
        $orders_status="All";
        $title=$orders_status." Orders";
        $email=Auth::guard('store')->user()->email;
        $store= DB::table('store')
        ->where('email',$email)
        ->first();
        
        $logo = DB::table('tbl_web_setting')
        ->where('set_id', '1')
        ->first();
        

         $product =  DB::table('store_products')
                ->join('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                ->join('product', 'product_varient.product_id', '=', 'product.product_id')
                 ->join('categories','product.cat_id','=','categories.cat_id')
                 ->select('product.product_name','product_varient.ean','categories.title','store_products.*')
                ->where('store_id', $store->id);
                 if($request->search_productname !=''  ){ 
                    $product=$product->where("product.product_name",'like','%'.$request->search_productname.'%');
                }  
                if($request->search_barcode !=''  ){ 
                    $product=$product->where("product_varient.ean",'like','%'.$request->search_barcode.'%');
                }
            $product=$product->get();
                
                    // export csv       
                if($request->Export == "Export All"){
                        $selectedprod =  DB::table('store_products')
                            ->join('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                            ->join('product', 'product_varient.product_id', '=', 'product.product_id')
                             ->join('categories','product.cat_id','=','categories.cat_id')
                             ->select('product.product_name','product_varient.ean','categories.title','store_products.*')
                            ->where('store_id', $store->id)
                            ->get();
                    $contents = "#,Product Name,Barcode,Buying Price,Selling Price,Discounted Price,Category \n";
                    
                    $i = 1;
                    foreach($selectedprod as $key){
                 
                        $sellingprice =  DB::table('deal_product')->where('varient_id',$key->varient_id)->select('deal_price')->first();
                        if($sellingprice){
                            $price = $sellingprice->deal_price;
                        }else{
                            $price = $key->price;
                        }
   
                        $productname  = str_replace(',', '', $key->product_name);
                        $contents .= $i . ",";
                        $contents .= @$productname. ",";
                        $contents .= @$key->ean. ",";
                        $contents .= $key->buyingprice. ",";
                        $contents .= $key->mrp . ",";
                        $contents .= $price . ",";
                        $contents .= $key->title . "\n";
                        $i++;
                    }
                
                    $contents = strip_tags($contents);
                    header("Content-Disposition: attachment; filename=Product Data".date('d-m-Y').".csv");
                    print $contents;
                }
          if($request->Export != "Export All"){
         return view('store.subscription_report.product_report', compact('title','logo','product','store')); 
          }
     }
    
    function today_payment_report(Request $request)
     {
        
        $today=date('Y-m-d'); 
        $orders_status="All";
        $title=$orders_status." Orders";
        $email=Auth::guard('store')->user()->email;
        $store= DB::table('store')
        ->where('email',$email)
        ->first();
        
        $logo = DB::table('tbl_web_setting')
        ->where('set_id', '1')
        ->first();
        
        $tommorrow = date('Y-m-d',strtotime("+1 days"));
        $yesterday = date('Y-m-d',strtotime("-1 days"));
        $today=date('Y-m-d');
        $ordss = DB::table('subscription_order')
        ->select('subscription_order.*', 'users.name', 'users.email', 'users.user_phone')
        ->join('users','subscription_order.user_id','=','users.id')
        ->join('orders','subscription_order.cart_id','=','orders.cart_id')
        ->whereIn('subscription_order.delivery_date', [$yesterday, $today,$tommorrow])
        ->where('subscription_order.order_status','!=','Pause')
        ->where('orders.si_order','=','yes')
        ->get();
        
        return view('store.subscription_report.today_payment_report', compact('title','logo','ordss','store'));         
      }
      
      
      
      
    public function all_payment_report(Request $request)
      {
         // dd(11);
        $society_search_list=$request->society; 
        $society=$request->society;

        
        $today=date('Y-m-d'); 
        $orders_status=$request->orders_status;  
        $title=$orders_status." Orders";
        
        $email=Auth::guard('store')->user()->email;
        $store= DB::table('store')
                   ->where('email',$email)
                   ->first();
        //dd($store);
        $storeroleid = $store->store_role_id;
        $store_role = DB::table('store_roles')
                   //->where('store_role_id ',$store->store_role_id)
                   ->where('store_role_id',$storeroleid)
                   ->first();
                   //dd($store_role);
        if($store->store_id!=NULL){
            $storeid = $store->store_id;
        }else{
            $storeid = $store->id;
        }
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        
        $result_Filter = DB::table('wallet_payment_history');
        $result_Filter->leftJoin('orders','orders.cart_id','=','wallet_payment_history.cart_id');
        $result_Filter->where('si_order', 'no');
        $ord=$result_Filter->paginate(20); 
        
        
        $result_Filter1 = DB::table('tbl_si_deduction_log');
        $result_Filter1->leftJoin('orders','orders.cart_id','=','tbl_si_deduction_log.card_id');
        $result_Filter1->where('si_order', 'yes');
        $ord1=$result_Filter1->paginate(20); 
        
        return view('store.subscription_report.all_payment_report', compact('store_role','title','orders_status','logo','ord','store'));         

            
}

 
 function processing_order(Request $request)
    {
        $cart_id=$request->cart_id;
        $ord =DB::table('orders')
        ->where('cart_id',$cart_id)
        ->update(['order_status'=>'Processing','processing_datetime'=>date('Y-m-d H:i:s')]); 
        $message="Order status updated successfully";
        
        //Mail
        $this->orderprocessingMail($cart_id);
        //Notification
        $this->notificatonorderprocessing($cart_id);
        
        return redirect()->back()->withSuccess(trans($message));
    
    }

 function ready_for_pickup(Request $request)
    {
        $cart_id=$request->cart_id;
        $ord =DB::table('orders')
        ->where('cart_id',$cart_id)
        ->update(['order_status'=>'Ready_For_Pickup','ready_for_pickup_datetime'=>date('Y-m-d H:i:s')]); 
        $message="Order status updated successfully";
        
        //Mail
        $this->orderreadyforpickupMail($cart_id);
        //Notification
        $this->notificatonorderreadyforpickup($cart_id);
        
        return redirect()->back()->withSuccess(trans($message));
    
    }
    
    function out_for_delivery(Request $request)
    {
        $cart_id=$request->cart_id;
        $ord =DB::table('orders')
        ->where('cart_id',$cart_id)
        ->update(['order_status'=>'Out_For_Delivery','out_of_delivery_datetime'=>date('Y-m-d H:i:s')]);
        $message="Order status updated successfully";
        
        //Mail
        $this->orderoutfordeliveryMail($cart_id);
        //Notification
        $this->notificatonorderoutfordelivery($cart_id);
        
        return redirect()->back()->withSuccess(trans($message));
    }
    
    
    
     function update_delivery_status_vendor(Request $request)
    {
        $cart_id=$request->subscription_list;
        
        $cart_id_s=explode(",",$cart_id);
        
        if(!empty($cart_id_s[0])){
        
        foreach($cart_id_s as $cartids){
        
        if($cartids != 'on'){  
        $order_details = DB::table('orders')
        ->where('cart_id',$cartids)
        ->first();
        
        
        if($order_details->order_status == 'Pending'){
        $order_status="Processing";
        
        //Mail
        $this->orderprocessingMail($cartids);
        //Notification
        $this->notificatonorderprocessing($cartids);
        
        $ord =DB::table('orders')
        ->where('cart_id',$cartids)
        ->update(['order_status'=>$order_status,'processing_datetime'=>date('Y-m-d H:i:s')]); 
        }
        
        if($order_details->order_status == 'Processing'){
        $order_status="Ready_For_Pickup";   
        
        //Mail
        $this->orderreadyforpickupMail($cartids);
        //Notification
        $this->notificatonorderreadyforpickup($cartids);
        
        $ord =DB::table('orders')
        ->where('cart_id',$cartids)
        ->update(['order_status'=>$order_status,'ready_for_pickup_datetime'=>date('Y-m-d H:i:s')]); 
        }
        
        if($order_details->order_status == 'Ready_For_Pickup'){
        $order_status="Out_For_Delivery";   

        //Mail
        $this->orderoutfordeliveryMail($cartids);
        //Notification
        $this->notificatonorderoutfordelivery($cartids);
        
         $ord =DB::table('orders')
        ->where('cart_id',$cartids)
        ->update(['order_status'=>$order_status,'out_of_delivery_datetime'=>date('Y-m-d H:i:s')]); 
        }
        
        if($order_details->order_status == 'Out_For_Delivery'){
        $order_status="Completed"; 
        
        //Mail
        $this->ordercompletedMail($cartids);
        //Notification
        $this->notificatonordercompleted($cartids);
        
        $ord =DB::table('orders')
        ->where('cart_id',$cartids)
        ->update(['order_status'=>$order_status,'complete_delivery_datetime'=>date('Y-m-d H:i:s')]); 
        }
        
        
        
        if($order_status == 'Completed' ){
        $ord =DB::table('tbl_payment_deduction_log')
        ->where('cart_id',$cartids)
        ->update(['payment_status'=>'Success']); 
        }
        
        }
        }
        $message="Order status updated successfully";
         return redirect()->back()->withSuccess(trans($message));
        }else
        {
        $message="Plase select any one order";
        return redirect()->back()->withErrors(trans($message));
        }
       
        
    }
    
    
    
    
    
} 