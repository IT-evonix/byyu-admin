<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use Carbon\Carbon;
use App\Traits\SendInapp;
use App\Traits\SendMail;
use App\Traits\SendSms;
use App\Models\Admin;
use Auth;
use Illuminate\Support\Facades\Storage;


class SubscriptionController extends Controller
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

    
     public function admin_com_orders(Request $request)
    {
         $title = trans('keywords.Completed Orders');
         $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
                
        // $ord =DB::table('orders')
        //      ->join('store','orders.store_id', '=', 'store.id')
        //       ->join('address', 'orders.address_id', '=','address.address_id')
        //      ->join('delivery_boy','orders.dboy_id', '=', 'delivery_boy.dboy_id')
        //      ->join('users', 'orders.user_id', '=','users.id')
        //      ->orderBy('orders.delivery_date','DESC')
        //     ->where('orders.is_subscription','=',1)
        //     ->where(function ($query) {
        //     $query->where('orders.order_status','=','completed')
        //     ->orWhere('orders.order_status','=','Completed');
        //     })
        //     ->paginate(150);
       
       
        // $ord =  DB::table('orders')
        // ->select('subscription_order.order_id','subscription_order.out_of_delivery_datetime','subscription_order.complete_delivery_datetime', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'delivery_boy.boy_city', 'delivery_boy.boy_loc', 'delivery_boy.store_dboy_id')
        // ->join('store','orders.store_id','=','store.id')
        // ->join('users','orders.user_id','=','users.id')
        // ->join('subscription_order','orders.order_id','=','subscription_order.order_id')
        // ->join('delivery_boy','delivery_boy.dboy_id','=','subscription_order.dboy_id')
        // ->join('address','orders.address_id','=','address.address_id')
        // ->where('orders.is_subscription','=',1)
        // ->where(function ($query) {
        // $query->where('subscription_order.order_status','=','completed')
        // ->orWhere('subscription_order.order_status','=','Completed');
        // })
        // ->paginate(150);  
  
        
           $ord=DB::table('orders')->orderBy('orders.delivery_date','DESC')
                ->select('store_orders.store_order_id','subscription_order.order_id','subscription_order.out_of_delivery_datetime','subscription_order.complete_delivery_datetime', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'delivery_boy.boy_city', 'delivery_boy.boy_loc', 'delivery_boy.store_dboy_id')
                ->join('store','orders.store_id','=','store.id')
                ->join('users','orders.user_id','=','users.id')
                ->join('subscription_order','orders.cart_id','=','subscription_order.cart_id')
                ->join('delivery_boy','delivery_boy.dboy_id','=','subscription_order.dboy_id')
                ->join('address','orders.address_id','=','address.address_id')
                ->join('store_orders','orders.cart_id','=','store_orders.order_cart_id');
            if($request->search_orderid  || $request->search_order_date){
            //dd(123);
            if($request->search_orderid !='' && $request->search_order_date == '' ){ 
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
            }
           
            if($request->search_orderid == '' && $request->search_order_date != ''){
              $ord=$ord->where("orders.order_date",'=',$request->search_order_date);
            }
            if( $request->search_orderid !='' && $request->search_order_date !=''){
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%')->where("orders.order_date",'=',$request->search_order_date);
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
       return view('admin.all_orders_sub.com_orders', compact('title','logo','ord','details','admin','url_aws'));         
    }
    
    
    
      public function admin_can_orders(Request $request)
    {
         $title = trans('keywords.Cancelled Orders');
         $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
                
            // $ord =DB::table('orders')
            //  ->leftjoin('store','orders.store_id', '=', 'store.id')
            //   ->join('address', 'orders.address_id', '=','address.address_id')
            //  ->leftjoin('delivery_boy','orders.dboy_id', '=', 'delivery_boy.dboy_id')
            //  ->join('users', 'orders.user_id', '=','users.id')
            //  ->orderBy('orders.delivery_date','DESC')
            //     ->where('orders.is_subscription','=',1)
            //     ->where(function ($query) {
            //     $query->where('orders.order_status','=','cancelled')
            //     ->orWhere('orders.order_status','=','Cancelled');
            //     })
            //  ->paginate(150);
             
            $ord=DB::table('orders')->orderBy('orders.delivery_date','DESC')
            ->join('store','orders.store_id','=','store.id')
             ->leftjoin('delivery_boy','orders.dboy_id', '=', 'delivery_boy.dboy_id')
            ->join('users', 'orders.user_id', '=','users.id')
            ->join('address', 'orders.address_id', '=','address.address_id');
        if($request->search_orderid  || $request->search_order_date){
            //dd(123);
            if($request->search_orderid !='' && $request->search_order_date == '' ){ 
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
            }
           
            if($request->search_orderid == '' && $request->search_order_date != ''){
              $ord=$ord->where("orders.order_date",'=',$request->search_order_date);
            }
            if( $request->search_orderid !='' && $request->search_order_date !=''){
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%')->where("orders.order_date",'=',$request->search_order_date);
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
                       
                       
                       
        $details_sub=DB::table('orders')
        ->select('*')
        ->join('subscription_order','orders.cart_id','=','subscription_order.cart_id')
        ->where('orders.is_subscription','=',1)
        ->get();                
                
       return view('admin.all_orders_sub.cancelled', compact('title','logo','ord','details','details_sub','admin'));         
    }
    
    
      public function admin_pen_orders(Request $request)
    {
         $title = trans('keywords.Pending Orders');
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
                
        // $ord =DB::table('orders')
        //       ->join('store','orders.store_id','=','store.id')
        //      ->join('users', 'orders.user_id', '=','users.id')
        //      ->join('address', 'orders.address_id', '=','address.address_id')
        //      ->orderBy('orders.delivery_date','DESC')
        //     ->where('orders.is_subscription','=',1)
        //     ->where(function ($query) {
        //     $query->where('orders.order_status','=','Pending')
        //     ->orWhere('orders.order_status','=','pending');
        //     })
        //     ->paginate(150);
                       //for search
                $ord=DB::table('orders')->orderBy('orders.delivery_date','DESC')
                ->join('store','orders.store_id','=','store.id')
                ->join('users', 'orders.user_id', '=','users.id')
                ->join('address', 'orders.address_id', '=','address.address_id');
        if($request->search_orderid  || $request->search_order_date){
            //dd(123);
            if($request->search_orderid !='' && $request->search_order_date == '' ){ 
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
            }
           
            if($request->search_orderid == '' && $request->search_order_date != ''){
              $ord=$ord->where("orders.order_date",'=',$request->search_order_date);
            }
            if( $request->search_orderid !='' && $request->search_order_date !=''){
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%')->where("orders.order_date",'=',$request->search_order_date);
            }
            
            $ord=$ord->where('orders.is_subscription','1')
             ->where(function ($query) {
                $query->where('orders.order_status','=','Pending')
                ->orWhere('orders.order_status','=','pending');
                })
             ->paginate(400);

        }else{
            $ord=$ord->where('orders.is_subscription','1')
             ->where(function ($query) {
                $query->where('orders.order_status','=','Pending')
                ->orWhere('orders.order_status','=','pending');
                })
             ->paginate(20);
        }
            
             
         $details  =   DB::table('orders')
                        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                       ->where('store_orders.store_approval',1)
                       ->where('orders.is_subscription','=', 1)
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
                
       return view('admin.all_orders_sub.pending', compact('title','logo','ord','details','details_sub','admin'));         
    }
    
    
    public function admin_store_orders(Request $request)
    {
         $title = "Store Order section";
         $id = $request->id;
         $store = DB::table('store')
                ->where('id',$id)
                ->first();
        $admin_email=Auth::guard('admin')->user()->email;
       $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
                
        $ord =DB::table('orders')
             ->join('users', 'orders.user_id', '=','users.id')
              ->join('store','orders.store_id','=','store.id')
              ->join('address', 'orders.address_id', '=','address.address_id')
             ->where('orders.store_id',$store->id)
             ->orderBy('orders.order_id','ASC')
             ->where('order_status','!=', 'completed')
             ->paginate(150);
             
         $details  =   DB::table('orders')
                        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                       ->where('orders.store_id',$id)
                       ->where('store_orders.store_approval',1)
                       ->get();         
                
       return view('admin.store.orders', compact('title','logo','ord','store','details','admin'));         
    }
    
    
    
     public function admin_dboy_orders(Request $request)
    {
         $title = "Delivery Boy Order section";
         $id = $request->id;
         $dboy = DB::table('delivery_boy')
                ->where('dboy_id',$id)
                ->first();
                
                
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
    
          $date = date('Y-m-d');
     $nearbydboy = DB::table('store_delivery_boy')
                ->leftJoin('orders', 'store_delivery_boy.ad_dboy_id', '=', 'orders.dboy_id') 
                ->select("store_delivery_boy.store_id","store_delivery_boy.boy_name","store_delivery_boy.dboy_id","store_delivery_boy.lat","store_delivery_boy.lng","store_delivery_boy.boy_city",DB::raw("Count(orders.order_id)as count"),DB::raw("6371 * acos(cos(radians(".$dboy->lat . ")) 
                * cos(radians(store_delivery_boy.lat)) 
                * cos(radians(store_delivery_boy.lng) - radians(" . $dboy->lng . ")) 
                + sin(radians(" .$dboy->lat. ")) 
                * sin(radians(store_delivery_boy.lat))) AS distance"))
               ->groupBy("store_delivery_boy.store_id","store_delivery_boy.boy_name","store_delivery_boy.dboy_id","store_delivery_boy.lat","store_delivery_boy.lng","store_delivery_boy.boy_city")
               ->where('store_delivery_boy.boy_city', $dboy->boy_city)
               ->where('store_delivery_boy.ad_dboy_id','!=',$dboy->dboy_id)
               ->orderBy('count')
               ->orderBy('distance')
               ->get();  
    
                
        $ord =DB::table('orders')
             ->join('users', 'orders.user_id', '=','users.id')
              ->join('store','orders.store_id','=','store.id')
              ->join('address', 'orders.address_id', '=','address.address_id')
             ->where('orders.dboy_id',$dboy->dboy_id)
             ->orderBy('orders.delivery_date','ASC')
             ->where('order_status','!=', 'completed')
             ->paginate(150);
             
         $details  =   DB::table('orders')
                       ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                       ->where('orders.dboy_id',$id)
                       ->where('store_orders.store_approval',1)
                       ->get();         
                
       return view('admin.d_boy.orders', compact('title','logo','ord','dboy','details','admin','nearbydboy'));         
    }
    
    
    
    public function store_cancelled(Request $request)
    {
         $title = "Store Cancelled Orders";
         $admin_email=Auth::guard('admin')->user()->email;
         $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
                
        $ord =DB::table('orders')
             ->join('users', 'orders.user_id', '=','users.id')
             ->join('address', 'orders.address_id', '=','address.address_id')
             ->orderBy('orders.delivery_date','ASC')
             ->where('order_status','!=', 'completed')
             ->where('order_status','!=', 'cancelled')
              ->where('payment_method','!=', NULL)
              ->where('orders.is_subscription','=', 1)
             ->where('store_id', 0)
             ->paginate(150);
             

          
          $nearbystores = DB::table('store')
                      ->join('service_area','store.id','=','service_area.store_id')
                     ->select('store.id','store.store_name')
					->groupBy('store.id','store.store_name')
                      ->get();
	
         
             
         $details  =   DB::table('orders')
                        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                       ->where('store_orders.store_approval',1)
                       ->where('orders.is_subscription','=', 1)
                       ->get();         
                
       return view('admin.store.cancel_orders', compact('title','logo','ord','details','admin','nearbystores'));  
    }
    
    
    public function assignstore(Request $request)
    {
         $title = "Store Cancelled Orders";
         $cart_id=$request->id;
         $store = $request->store;
         $admin_email=Auth::guard('admin')->user()->email;
         $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
      
          $ord =DB::table('orders')
             ->where('cart_id', $cart_id)
             ->update(['store_id'=>$store, 'cancel_by_store'=>0]);
             
        
      return redirect()->back()->withSuccess(trans('keywords.Assigned to Store Successfully'));
    }
    
    
    
    
       public function assigndboy(Request $request)
    {
         $cart_id=$request->id;
         $d_boy = $request->d_boy;
         $admin_email=Auth::guard('admin')->user()->email;
         $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
      
          $ord =DB::table('orders')
             ->where('cart_id', $cart_id)
             ->update(['dboy_id'=>$d_boy]);
             
      
      return redirect()->back()->withSuccess(trans('keywords.Assigned to Another Delivery Boy Successfully'));
    }
    
    
        public function rejectorder(Request $request)
    {
         $cart_id=$request->id;
         $ord= DB::table('orders')
                ->where('cart_id',$cart_id)
                ->first();
         $date_of_recharge= carbon::now();          
         $total_price = $ord->rem_price;        
         $user = DB::table('users')
                ->where('id',$ord->user_id)
                ->first();  
         $user_id = $ord->user_id;      
         $wall = $user->wallet;     
         $bywallet = $ord->paid_by_wallet;  
         if($ord->payment_method != 'COD' && $ord->payment_method != 'cod' && $ord->payment_method != 'Cod'){
            
        $newwallet = $wall + $total_price + $bywallet;
        $update = DB::table('users')
                ->where('id',$ord->user_id)
                ->update(['wallet'=>$newwallet]);
                
        $his = DB::table('wallet_recharge_history')
                    ->insert(['user_id'=>$user_id,
                    'amount'=>$total_price + $bywallet,
                    'date_of_recharge'=>$date_of_recharge,
                    'recharge_status'=> 'refunded',
                    'payment_gateway'=>"cart_id ( ".$cart_id." )"]);
         }  
         else{
             
                $newwallet = $wall + $bywallet;
              $update = DB::table('users')
                ->where('id',$ord->user_id)
                ->update(['wallet'=>$newwallet]);
              if($bywallet >0){  
                $his = DB::table('wallet_recharge_history')
                    ->insert(['user_id'=>$user_id,
                    'amount'=>$bywallet,
                    'date_of_recharge'=>$date_of_recharge,
                    'recharge_status'=> 'refunded',
                    'payment_gateway'=>"cart_id ( ".$cart_id." )"]);
              }
         }
         
         $cause = $request->cause;
         
         $checknotificationby = DB::table('notificationby')
                              ->where('user_id',$user->id)
                              ->first();
         if($checknotificationby->sms == 1){
         //$sendmsg = $this->sendrejectmsg($cause,$user,$cart_id);
         }
         if($checknotificationby->email == 1){
         //$sendmail = $this->sendrejectmail($cause,$user,$cart_id);
         }
         if($checknotificationby->app == 1){
         //////send notification to user//////////
        // $sendinapp = $this->sendrejectnotification($cause,$user,$cart_id,$user_id);
         
             
         }
         
          $ordee =DB::table('orders')
             ->where('cart_id', $cart_id)
             ->update(['cancelling_reason'=>"Cancelled by Admin due to the following reason: ".$cause,
             'order_status'=>"Cancelled"]);
          
           $cart_status=DB::table('cart_status')
                         ->where('cart_id',$cart_id)
                         ->first();
            if($cart_status){             
             $cart_status=DB::table('cart_status')
                         ->where('cart_id',$cart_id)
                        ->update(['cancelled'=>Carbon::now()]);
            }  
            
              $v = DB::table('store_orders')
 		   ->where('order_cart_id',$cart_id)
 		   ->get();   
 		 foreach($v as $vs){
                $qt = $vs->qty;
               $pr = DB::table('store_products')
            ->join('product_varient','store_products.varient_id','=','product_varient.varient_id') 
            ->join('product','product_varient.product_id','=','product.product_id')
           ->where('store_products.varient_id',$vs->varient_id)
           ->where('store_products.store_id',$ord->store_id)
           ->first();
           
            $stoc = DB::table('store_products')
                    ->where('varient_id',$vs->varient_id)
                    ->where('store_id',$ord->store_id) 
                    ->first();
              if($stoc){     
                $newstock = $stoc->stock + $qt;     
                $st = DB::table('store_products')
                    ->where('varient_id',$vs->varient_id)
                    ->where('store_id',$ord->store_id)
                    ->update(['stock'=>$newstock]);
              }
           
             }
             
         return redirect()->back()->withSuccess(trans('keywords.Order Rejected Successfully'));
    }
    
     public function missed_orders(Request $request)
    {
        //dd(11);
         $title = trans('keywords.Missed Orders');
         $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $today = date('Y-m-d');  
        $day = 1;
        $next_date = date('Y-m-d', strtotime($today.' - '.$day.' days'));
        // $ord =DB::table('orders')
        //      ->join('users', 'orders.user_id', '=','users.id')
        //      ->join('store','orders.store_id','=','store.id')
        //       ->join('address', 'orders.address_id', '=','address.address_id')
        //      ->leftJoin('delivery_boy','orders.dboy_id','=','delivery_boy.dboy_id')
        //      ->orderBy('orders.delivery_date','DESC')
        //      ->select('orders.*','users.*','store.*','delivery_boy.boy_name','address.*')
        //     ->where('orders.order_status', '!=','Completed')
        //     ->where('orders.order_status', '!=','Cancelled')
        //     ->where('orders.is_subscription', '=',1)
        //      ->where('orders.delivery_date','<',$today)
        //      ->where('orders.payment_method','!=', NULL)
        //      ->where('orders.store_id1','!=', 0)
        //     ->paginate(150);
        
                $ord = DB::table('orders')
                ->select('store_orders.store_order_id','subscription_order.order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.building_villa', 'address.street', 'address.select_status', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'delivery_boy.boy_city', 'delivery_boy.boy_loc', 'delivery_boy.store_dboy_id')
                ->join('users','orders.user_id','=','users.id')
                ->join('store','orders.store_id','=','store.id')
                ->join('address','orders.address_id','=','address.address_id')
                ->join('subscription_order','orders.order_id','=','subscription_order.order_id')
                ->join('delivery_boy','delivery_boy.dboy_id','=','subscription_order.dboy_id')
                ->join('store_orders','orders.cart_id','=','store_orders.order_cart_id')
                ->where('subscription_order.order_status','!=','Completed')
                ->where('subscription_order.order_status','!=','Cancelled')
                ->where('subscription_order.order_status','!=','Pause')
                ->where('subscription_order.delivery_date','<',$today)
                ->whereNotNull('orders.payment_method')
                ->where('orders.store_id','!=',0);
            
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
                ->where('subscription_order.order_status','!=','Completed')
                ->where('subscription_order.order_status','!=','Cancelled')
                ->where('subscription_order.order_status','!=','Pause')
                ->paginate(400);

            }else{
                $ord=$ord->where('orders.is_subscription','1')
                  ->where('subscription_order.order_status','!=','Completed')
                  ->where('subscription_order.order_status','!=','Cancelled')
                  ->where('subscription_order.order_status','!=','Pause')
                  ->paginate(150);
            }     
            
            
             
         $details  =   DB::table('orders')
                        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                       ->where('store_orders.store_approval',1)
                       ->get();  
                       
                       
         $delivery = DB::table('store_delivery_boy')
                   ->get();
                
       return view('admin.all_orders_sub.missed', compact('title','logo','ord','details','admin','delivery'));         
    }
         public function admin_on_orders(Request $request)
    {
         $title = trans('keywords.Confirmed Orders');
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
                
        // $ord =DB::table('orders')
        //       ->join('store','orders.store_id','=','store.id')
        //      ->join('users', 'orders.user_id', '=','users.id')
        //      ->join('address', 'orders.address_id', '=','address.address_id')
        //      ->orderBy('orders.delivery_date','DESC')
        //     ->where('orders.is_subscription','=',1)
        //     ->where(function ($query) {
        //     $query->where('orders.order_status','=','Confirmed')
        //     ->orWhere('orders.order_status','=','confirmed');
        //     })
        //      ->paginate(150);
             
             
    //     $ord = DB::table('orders')
    //     ->select('subscription_order.order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status')
    //     ->join('store','orders.store_id','=','store.id')
    //     ->join('users','orders.user_id','=','users.id')
    //     ->join('address','orders.address_id','=','address.address_id')
    //     ->join('subscription_order','orders.order_id','=','subscription_order.order_id')
    //     ->where('orders.is_subscription','=',1)
    //     ->where(function ($query) {
    //     $query->where('subscription_order.order_status','=','Confirmed')
    //     ->orWhere('subscription_order.order_status','=','confirmed');
    //     })
    //   ->paginate(150);             
             
        //for search
   $ord = DB::table('orders')
        ->select('store_orders.store_order_id','subscription_order.order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.address_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.building_villa', 'address.street', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status')
        ->join('store','orders.store_id','=','store.id')
        ->join('users','orders.user_id','=','users.id')
        ->join('address','orders.address_id','=','address.address_id')
        ->join('subscription_order','orders.order_id','=','subscription_order.order_id')
        ->join('store_orders','orders.cart_id','=','store_orders.order_cart_id')
        ->groupBy('store_orders.store_order_id');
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
              ->where(function ($query) {
                $query->where('subscription_order.order_status','=','Confirmed')
                ->orWhere('subscription_order.order_status','=','Confirmed');
                })
             ->paginate(400);

        }else{
            $ord=$ord->where('orders.is_subscription','1')
              ->where(function ($query) {
                $query->where('subscription_order.order_status','=','Confirmed')
                ->orWhere('subscription_order.order_status','=','Confirmed');
                })
             ->paginate(20);
        }     
             
         $details  =   DB::table('orders')
                        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                       ->where('store_orders.store_approval',1)
                       ->where('orders.is_subscription','=',1)
                       ->get();         
                
       return view('admin.all_orders_sub.ongoing', compact('title','logo','ord','details','admin'));         
    }
    
 public function admin_all_orders(Request $request)
    {
         $title = trans('keywords.All Orders');
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
                
        // $ord =DB::table('orders')
        //       ->join('store','orders.store_id','=','store.id')
        //      ->join('users', 'orders.user_id', '=','users.id')
        //      ->join('address', 'orders.address_id', '=','address.address_id')
        //      ->where('orders.is_subscription',1)
        //      ->orderBy('orders.delivery_date','DESC')
        //      ->paginate(150);
        
         //for search
                $ord=DB::table('orders')->orderBy('orders.delivery_date','DESC')
                ->join('store','orders.store_id','=','store.id')
                ->join('users', 'orders.user_id', '=','users.id')
                ->join('address', 'orders.address_id', '=','address.address_id');
        if($request->search_orderid || $request->search_order_status || $request->search_order_date){
            //dd(123);
            if($request->search_orderid !='' && $request->search_order_status == 'none' && $request->search_order_date == ''){ 
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
            }
            if($request->search_orderid !='' && $request->search_order_status != 'none' && $request->search_order_date == ''){ 
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%')->where("orders.order_status",'like',$request->search_order_status);
            }
            if($request->search_orderid !='' && $request->search_order_status == 'none' && $request->search_order_date != ''){ 
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%')->where("orders.order_date",'=',$request->search_order_date);
            }
            if($request->search_order_status != 'none' && $request->search_orderid ==''&& $request->search_order_date != ''){
                $ord=$ord->where("orders.order_status",'like',$request->search_order_status)->where("orders.order_date",'=',$request->search_order_date);
            }
            if($request->search_order_status != 'none' && $request->search_orderid ==''&& $request->search_order_date == ''){
                $ord=$ord->where("orders.order_status",'like',$request->search_order_status);
            }
            if($request->search_order_status == 'none' && $request->search_orderid ==''&& $request->search_order_date != ''){
              $ord=$ord->where("orders.order_date",'=',$request->search_order_date);
            }
            if($request->search_order_status != 'none' && $request->search_orderid !='' && $request->search_order_date !=''){
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%')->where("orders.order_status",'like',$request->search_order_status)->where("orders.order_date",'=',$request->search_order_date);
            }
            
            $ord=$ord->where('orders.is_subscription','1')
             ->paginate(400);

        }else{
            $ord=$ord->where('orders.is_subscription','1')
             ->paginate(20);
        }
             
         $details  =   DB::table('orders')
                        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                       ->where('store_orders.store_approval',1)
                       ->where('orders.is_subscription',1)
                       ->get();         
                
                
        $details_sub=DB::table('orders')
        ->select('*')
        ->join('subscription_order','orders.cart_id','=','subscription_order.cart_id')
        ->where('orders.is_subscription','=',1)
        ->get(); 

                       
       return view('admin.all_orders_sub.all_orders', compact('title','logo','ord','details','admin','details_sub'));         
    }
    public function admin_out_orders(Request $request)
    {
         $title = trans('keywords.Out For Delivery Orders');
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
                
        // $ord =DB::table('orders')
        //       ->join('store','orders.store_id','=','store.id')
        //      ->join('users', 'orders.user_id', '=','users.id')
        //      ->join('address', 'orders.address_id', '=','address.address_id')
        //     ->where('orders.is_subscription','=',1)
        //     ->where(function ($query) {
        //     $query->where('orders.order_status','=','Out_For_Delivery')
        //     ->orWhere('orders.order_status','=','out_For_Delivery');
        //     })
        //      ->orderBy('orders.delivery_date','DESC')
        //      ->paginate(150);
             
             
    //      $ord = DB::table('orders')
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
        ->select('store_orders.store_order_id','subscription_order.order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.building_villa', 'address.street', 'address.select_status')
        ->join('store','orders.store_id','=','store.id')
        ->join('users','orders.user_id','=','users.id')
        ->join('address','orders.address_id','=','address.address_id')
        ->join('subscription_order','orders.order_id','=','subscription_order.order_id')
         ->join('store_orders','orders.cart_id','=','store_orders.order_cart_id');
         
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
            ->where(function ($query) {
                $query->where('subscription_order.order_status','=','Out_For_Delivery')
                ->orWhere('subscription_order.order_status','=','Out_For_Delivery');
                })
             ->paginate(400);

        }else{
            $ord=$ord->where('orders.is_subscription','1')
            ->where(function ($query) {
                $query->where('subscription_order.order_status','=','Out_For_Delivery')
                ->orWhere('subscription_order.order_status','=','Out_For_Delivery');
                })
             ->paginate(20);
        }
             
         $details  =   DB::table('orders')
                        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                       ->where('store_orders.store_approval',1)
                       ->where('orders.is_subscription','=',1)
                       ->get();         
                
       return view('admin.all_orders_sub.out_orders', compact('title','logo','ord','details','admin'));         
    }
     public function admin_failed_orders(Request $request)
    {
         $title = trans('keywords.Payment Failed Orders');
        $admin_email=Auth::guard('admin')->user()->email;
         $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
                
        // $ord =DB::table('orders')
        //       ->join('store','orders.store_id','=','store.id')
        //      ->join('users', 'orders.user_id', '=','users.id')
        //      ->join('address', 'orders.address_id', '=','address.address_id')
        //       ->where('orders.payment_status', 'failed')
        //       ->where('orders.is_subscription','=',1)
        //      ->orderBy('orders.delivery_date','DESC')
        //      ->paginate(150);
             
                     //for search
   $ord = DB::table('orders')
        ->select('subscription_order.order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status')
        ->join('store','orders.store_id','=','store.id')
        ->join('users','orders.user_id','=','users.id')
        ->join('address','orders.address_id','=','address.address_id');
         
        if($request->search_orderid  || $request->search_order_date){
            //dd(123);
            if($request->search_orderid !='' && $request->search_order_date == '' ){ 
                $ord=$ord->where("subscription_order.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
            }
           
            if($request->search_orderid == '' && $request->search_order_date != ''){
              $ord=$ord->where("orders.order_date",'=',$request->search_order_date);
            }
            if( $request->search_orderid !='' && $request->search_order_date !=''){
                $ord=$ord->where("subscription_order.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%')->where("orders.order_date",'=',$request->search_order_date);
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
                
       return view('admin.all_orders_sub.failed', compact('title','logo','ord','details','admin'));         
    }
}