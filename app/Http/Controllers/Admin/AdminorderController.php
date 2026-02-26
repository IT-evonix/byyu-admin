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
use App\Models\Wallet;



class AdminorderController extends Controller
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
        //     ->where('orders.is_subscription','=',0)
        //     ->where(function ($query) {
        //     $query->where('orders.order_status','=','completed')
        //     ->orWhere('orders.order_status','=','Completed');
        //     })
        //      ->paginate(15);
             
            $ord=DB::table('orders')->orderBy('orders.delivery_date','DESC')
        ->join('store','orders.store_id','=','store.id')
         ->join('delivery_boy','orders.dboy_id', '=', 'delivery_boy.dboy_id')
        ->join('users', 'orders.user_id', '=','users.id')
        ->join('address', 'orders.address_id', '=','address.address_id')
         ->where(function ($query) {
        $query->where('orders.order_status','=','completed')
        ->orWhere('orders.order_status','=','Completed');
        });
        if($request->search_orderid  || $request->search_order_date){
            //dd($request->search_order_date);
            if($request->search_orderid !='' && $request->search_order_date == '' ){ 
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
            }
           
            if($request->search_orderid == '' && $request->search_order_date != ''){
                
              $ord=$ord->where("orders.order_date",'=',$request->search_order_date);
            }
            if( $request->search_orderid !='' && $request->search_order_date !=''){
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%')->where("orders.order_date",'=',$request->search_order_date);
            }
            
            $ord=$ord->where('orders.is_subscription','0')
             ->paginate(400);

        }else{
            $ord=$ord->where('orders.is_subscription','0')
             ->paginate(20);
        }
             
         $details  =   DB::table('orders')
                        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                       ->where('store_orders.store_approval',1)
                       ->where('orders.is_subscription','=',0)
                       ->get();         
          
           if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/').'/';
        }            
       return view('admin.all_orders.com_orders', compact('title','logo','ord','details','admin','url_aws'));         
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
        //      ->leftjoin('store','orders.store_id', '=', 'store.id')
        //       ->join('address', 'orders.address_id', '=','address.address_id')
        //      ->leftjoin('delivery_boy','orders.dboy_id', '=', 'delivery_boy.dboy_id')
        //      ->join('users', 'orders.user_id', '=','users.id')
        //      ->orderBy('orders.delivery_date','DESC')
        //         ->where('orders.is_subscription','=',0)
        //         ->where(function ($query) {
        //         $query->where('orders.order_status','=','cancelled')
        //         ->orWhere('orders.order_status','=','Cancelled');
        //         })
             
        //      ->paginate(150);
             
        //for search
        $ord=DB::table('orders')->orderBy('orders.delivery_date','DESC')
        ->join('store','orders.store_id','=','store.id')
         ->leftjoin('delivery_boy','orders.dboy_id', '=', 'delivery_boy.dboy_id')
        ->join('users', 'orders.user_id', '=','users.id')
        ->join('address', 'orders.address_id', '=','address.address_id')
         ->where(function ($query) {
        $query->where('orders.order_status','=','cancelled')
        ->orWhere('orders.order_status','=','Cancelled');
        });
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
            
            $ord=$ord->where('orders.is_subscription','0')
             ->paginate(400);

        }else{
            $ord=$ord->where('orders.is_subscription','0')
             ->paginate(20);
        }
             
         $details  =   DB::table('orders')
                        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id')
                       ->where('store_orders.store_approval',1)
                       ->where('orders.is_subscription','=',0)
                       ->get();         
                
       return view('admin.all_orders.cancelled', compact('title','logo','ord','details','admin'));         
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
        //     //  ->where('orders.is_subscription','=', 0)
        //     //  ->where('orders.order_status', 'Pending')
        //     //  ->orWhere('orders.order_status', 'pending')
        //     ->where('orders.is_subscription','=',0)
        //     ->where(function ($query) {
        //     $query->where('orders.order_status','=','Pending')
        //     ->orWhere('orders.order_status','=','pending');
        //     })
        //     ->paginate(150);
            
            
               //for search
                $ord=DB::table('orders')->orderBy('orders.delivery_date','DESC')
                ->join('store','orders.store_id','=','store.id')
                ->join('users', 'orders.user_id', '=','users.id')
                ->join('address', 'orders.address_id', '=','address.address_id')
                 ->where(function ($query) {
                $query->where('orders.order_status','=','Pending')
                ->orWhere('orders.order_status','=','pending');
                });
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
            
            $ord=$ord->where('orders.is_subscription','0')
             ->paginate(400);

        }else{
            $ord=$ord->where('orders.is_subscription','0')
             ->paginate(20);
        }
            
            
             
         $details  =   DB::table('orders')
                        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                       ->where('store_orders.store_approval',1)
                       ->where('orders.is_subscription','=', 0)
                       ->get();         
                
       return view('admin.all_orders.pending', compact('title','logo','ord','details','admin'));         
    }
    
    
    public function admin_vendor_orders(Request $request)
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
        // ->where('order_status','!=', 'completed')
        ->paginate(50);
        
        $details  =   DB::table('orders')
        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
        // ->where('store_orders.store_approval',1)
        ->get();   
        
        
        $details_sub=DB::table('orders')
        ->select('*')
        ->join('subscription_order','orders.cart_id','=','subscription_order.cart_id')
        ->where('orders.is_subscription','=',1)
        ->where('subscription_order.store_id',$id)
        ->orderBy('subscription_order.delivery_date','ASC')
        ->get(); 
               
                
       return view('admin.store.orders', compact('title','logo','ord','store','details','admin','details_sub'));         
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
    
                
       /* $ord =DB::table('orders')
             ->join('users', 'orders.user_id', '=','users.id')
              ->join('store','orders.store_id','=','store.id')
              ->join('address', 'orders.address_id', '=','address.address_id')
             ->where('orders.dboy_id',$dboy->dboy_id)
             ->orderBy('orders.delivery_date','ASC')
             ->where('order_status','!=', 'completed')
             ->paginate(150);*/
         $details  = DB::table('orders')
                       ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                       ->where('orders.dboy_id',$id)
                       ->where('store_orders.store_approval',1)
                       ->get();     
             
             
            $ord =DB::table('orders')
            ->select('*')
            ->join('users','orders.user_id','=','users.id')
            ->join('store','orders.store_id','=','store.id')
            ->join('subscription_order','subscription_order.cart_id','=','orders.cart_id')
            ->join('address','orders.address_id','=','address.address_id')
            ->leftJoin('delivery_boy','orders.dboy_id','=','delivery_boy.dboy_id')
            ->where('subscription_order.dboy_id','=',$id)
            ->groupBy('subscription_order.delivery_unique_code')
            ->get();     
             
        $details=DB::table('subscription_order')
        ->join('store_orders', 'subscription_order.store_order_id', '=', 'store_orders.store_order_id') 
        ->where('subscription_order.dboy_id',$id)
        ->where('subscription_order.order_status','!=','Pause')
        ->where('subscription_order.order_status','!=','Cancelled')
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
              ->where('orders.is_subscription','=', '0')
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
                       ->where('orders.is_subscription','=', '0')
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
        // $sendmsg = $this->sendrejectmsg($cause,$user,$cart_id);
         }
         if($checknotificationby->email == 1){
         //$sendmail = $this->sendrejectmail($cause,$user,$cart_id);
         }
         if($checknotificationby->app == 1){
         //////send notification to user//////////
         //$sendinapp = $this->sendrejectnotification($cause,$user,$cart_id,$user_id);
         
             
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
        //     ->where('orders.is_subscription', '=',0)
        //      ->where('orders.delivery_date','<',$today)
        //      ->where('orders.payment_method','!=', NULL)
        //      ->where('orders.store_id','!=', 0)
        //     ->paginate(150);
        
        
              $ord =DB::table('orders')
             ->join('users', 'orders.user_id', '=','users.id')
             ->join('store','orders.store_id','=','store.id')
              ->join('address', 'orders.address_id', '=','address.address_id')
             ->leftJoin('delivery_boy','orders.dboy_id','=','delivery_boy.dboy_id')
             ->orderBy('orders.delivery_date','DESC')
             ->select('orders.*','users.*','store.*','delivery_boy.boy_name','address.*')
            ->where('orders.order_status', '!=','Completed')
            ->where('orders.order_status', '!=','Cancelled')
             ->where('orders.delivery_date','<',$today)
             ->where('orders.payment_method','!=', NULL)
             ->where('orders.store_id','!=', 0);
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
            
            $ord=$ord->where('orders.is_subscription','0')
             ->paginate(400);

        }else{
            $ord=$ord->where('orders.is_subscription','0')
             ->paginate(20);
        }
             
         $details  =   DB::table('orders')
                        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                       ->where('store_orders.store_approval',1)
                       ->get();  
                       
                       
         $delivery = DB::table('store_delivery_boy')
                   ->get();
                
       return view('admin.all_orders.missed', compact('title','logo','ord','details','admin','delivery'));         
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
        //     ->where('orders.is_subscription','=',0)
        //     ->where(function ($query) {
        //     $query->where('orders.order_status','=','Confirmed')
        //     ->orWhere('orders.order_status','=','confirmed');
        //     })
        //      ->paginate(150);
         //for search
                $ord=DB::table('orders')->orderBy('orders.delivery_date','DESC')
                ->join('store','orders.store_id','=','store.id')
                ->join('users', 'orders.user_id', '=','users.id')
                ->join('address', 'orders.address_id', '=','address.address_id')
                 ->where(function ($query) {
                $query->where('orders.order_status','=','Confirmed')
                ->orWhere('orders.order_status','=','confirmed');
                });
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
            
            $ord=$ord->where('orders.is_subscription','0')
             ->paginate(400);

        }else{
            $ord=$ord->where('orders.is_subscription','0')
             ->paginate(20);
        }
             
         $details  =   DB::table('orders')
                        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                       ->where('store_orders.store_approval',1)
                       ->where('orders.is_subscription','=',0)
                       ->get();         
                
       return view('admin.all_orders.ongoing', compact('title','logo','ord','details','admin'));         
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
        //      ->where('orders.is_subscription','0')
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
            
            $ord=$ord->where('orders.is_subscription','0')
             ->paginate(400);

        }else{
            $ord=$ord->where('orders.is_subscription','0')
             ->paginate(20);
        }
             
         $details  =   DB::table('orders')
                        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                       ->where('store_orders.store_approval',1)
                       ->where('orders.is_subscription','0')
                       ->get();         
                
       return view('admin.all_orders.all_orders', compact('title','logo','ord','details','admin'));         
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
        //     ->where('orders.is_subscription','=',0)
        //     ->where(function ($query) {
        //     $query->where('orders.order_status','=','Out_For_Delivery')
        //     ->orWhere('orders.order_status','=','out_For_Delivery');
        //     })
        //      ->orderBy('orders.delivery_date','DESC')
        //      ->paginate(150);
             
        //for search
        $ord=DB::table('orders')->orderBy('orders.delivery_date','DESC')
        ->join('store','orders.store_id','=','store.id')
        ->join('users', 'orders.user_id', '=','users.id')
        ->join('address', 'orders.address_id', '=','address.address_id')
         ->where(function ($query) {
        $query->where('orders.order_status','=','Out_For_Delivery')
        ->orWhere('orders.order_status','=','out_For_Delivery');
        });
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
            
            $ord=$ord->where('orders.is_subscription','0')
             ->paginate(400);

        }else{
            $ord=$ord->where('orders.is_subscription','0')
             ->paginate(20);
        }
                
             
         $details  =   DB::table('orders')
                        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                       ->where('store_orders.store_approval',1)
                       ->where('orders.is_subscription','=',0)
                       ->get();         
                
       return view('admin.all_orders.out_orders', compact('title','logo','ord','details','admin'));         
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
        //       ->where('orders.is_subscription','=',0)
        //      ->orderBy('orders.delivery_date','DESC')
        //      ->paginate(150);
             
         //for search
        $ord=DB::table('orders')->orderBy('orders.delivery_date','DESC')
        ->join('store','orders.store_id','=','store.id')
        ->join('users', 'orders.user_id', '=','users.id')
        ->join('address', 'orders.address_id', '=','address.address_id')
         ->where('orders.payment_status', 'failed');
        if($request->search_orderid  || $request->search_order_date){
            //dd(123);
            if($request->search_orderid !='' && $request->search_order_date == '' ){ 
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%');
            }
           
            if($request->search_orderid == 'none' && $request->search_order_date != ''){
              $ord=$ord->where("orders.order_date",'=',$request->search_order_date);
            }
            if( $request->search_orderid !='' && $request->search_order_date !=''){
                $ord=$ord->where("orders.cart_id",'like','%'.$request->search_orderid.'%')->orWhere("users.name",'like','%'.$request->search_orderid.'%')->where("orders.order_date",'=',$request->search_order_date);
            }
            
            $ord=$ord->where('orders.is_subscription','0')
             ->paginate(400);

        }else{
            $ord=$ord->where('orders.is_subscription','0')
             ->paginate(20);
        }
             
         $details  =   DB::table('orders')
                        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                       ->where('store_orders.store_approval',1)
                       ->where('orders.is_subscription','=',0)
                       ->get();         
                
       return view('admin.all_orders.failed', compact('title','logo','ord','details','admin'));         
    }
    
    
    function testmap()
    {
        $checkmap = DB::table('map_api')
        ->first();
        $address ="Dubai - United Arab Emirates";
        $addres = str_replace(" ", "+", $address);
        $address1 = str_replace("-", "+", $addres);   
        
        $response =json_decode(file_get_contents("https://maps.googleapis.com/maps/api/geocode/json?address=".urlencode($address1)."&key=".$checkmap->map_api_key));
         
         print_r($response);
         $lat = $response->results[0]->geometry->location->lat;
         $lng = $response->results[0]->geometry->location->lng;
    }
    
    
    
    
    /* Subscription Order Report */
    
    
     public function subscription_order_reports(Request $request)
      {
        $society_search_list=$request->society; 
        $society=$request->society;

        
        $today=date('Y-m-d'); 
        $orders_status=$request->orders_status;  
        $title=$orders_status." Orders";
        
        // $email=Auth::guard('store')->user()->email;
        $store= DB::table('store')
                //   ->where('email',$email)
                   ->first();
        
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
    	 		   
    	 		   
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        
        $result_Filter = DB::table('orders');
        $result_Filter->select('orders.*','users.name','users.user_phone','address.*','store.store_name','store.phone_number','store.admin_share');
        $result_Filter->join('users','orders.user_id','=','users.id');
        $result_Filter->join('address','orders.address_id','=','address.address_id');
        $result_Filter->leftjoin('store_orders','store_orders.order_cart_id','=','orders.cart_id');
        $result_Filter->leftjoin('product_varient','product_varient.varient_id','=','store_orders.varient_id');
        $result_Filter->leftjoin('store','store.id','=','orders.store_id');
        $result_Filter->where('orders.payment_method','!=', NULL);
        $result_Filter->where('orders.order_date','>', '2024-02-29');
        
        if(!empty($orders_status) && $orders_status != 'All')
        {
         $result_Filter->where('orders.order_status','=', $orders_status);   
        }
        
        
        if(!empty($request->search_orderid)){ 
        $searchValue=$request->search_orderid;
        $result_Filter->where(function ($query) use ($searchValue) {
        $query->where('orders.cart_id','like','%'.$searchValue.'%')
        ->orWhere('orders.group_cart_id','like','%'.$searchValue.'%')
        ->orWhere('users.name','like','%'.$searchValue.'%')
        ->orWhere('users.user_phone','like','%'.$searchValue.'%');
        });
        }
        
        if(!empty($request->from_order_date) != '' && !empty($request->to_order_date) != ''){
        $from_order_date=$request->from_order_date;
        $to_order_date=$request->to_order_date;
        $result_Filter->whereBetween('orders.delivery_date',[$from_order_date,$to_order_date]);
        }
        $result_Filter->orderBy('orders.order_id','DESC'); 
        //$ord=$result_Filter->paginate(20);   
        
         $per_page = $request->per_page;

        if(!empty($per_page)){
            $ord=$result_Filter->paginate($per_page);  
        }else{
            $ord=$result_Filter->paginate(20);  
        }
        
        $details  =   DB::table('orders')
        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
        // ->where('store_orders.store_approval',1)
        ->get();   
        
        
        $personalized_details  =   DB::table('store_orders_personalized')
        ->select('store_orders_personalized.*')
        ->join('store_orders', 'store_orders_personalized.store_order_id', '=', 'store_orders.store_order_id') 
        ->get(); 
         
        $timeslots_list = DB::table('tbl_time_slots')
            ->get();
            
        $store_list = DB::table('store')
        ->where('store_status',1)
        ->get();
            
        $store_area_list = DB::table('service_area')
        // ->where('service_area.store_id',$store->id)
        ->get();
        
        
        if($request->Export == "Export All"){
        
        $result_export = DB::table('orders');
        $result_export->select('orders.*','users.name','users.user_phone','address.*','store.store_name','store.phone_number','store.admin_share');
        $result_export->join('users','orders.user_id','=','users.id');
        $result_export->join('address','orders.address_id','=','address.address_id');
        $result_export->leftjoin('store_orders','store_orders.order_cart_id','=','orders.cart_id');
        $result_export->leftjoin('product_varient','product_varient.varient_id','=','store_orders.varient_id');
        $result_export->leftjoin('store','store.id','=','orders.store_id');
        $result_export->where('orders.payment_method','!=', NULL);
        $result_export->where('orders.order_date','>', '2024-02-29');
        
        if(!empty($orders_status) && $orders_status != 'All')
        {
         $result_export->where('orders.order_status','=', $orders_status);   
        }
        
        
        if(!empty($request->search_orderid)){ 
        $searchValue=$request->search_orderid;
        $result_export->where(function ($query) use ($searchValue) {
        $query->where('orders.cart_id','like','%'.$searchValue.'%')
        ->orWhere('orders.group_cart_id','like','%'.$searchValue.'%')
        ->orWhere('users.name','like','%'.$searchValue.'%')
        ->orWhere('users.user_phone','like','%'.$searchValue.'%');
        });
        }
        
        if(!empty($request->from_order_date) != '' && !empty($request->to_order_date) != ''){
        $from_order_date=$request->from_order_date;
        $to_order_date=$request->to_order_date;
        $result_export->whereBetween('orders.delivery_date',[$from_order_date,$to_order_date]);
        }
        $result_export->orderBy('orders.order_id','DESC'); 
        $exports=$result_export->get(); 
        
        $contents = "SR.NO,ORDER ID,PRODUCT ID,PRICE,COUPON DISCOUNT,CUSTOMER,VENDOE,ORDER DATE,DELIVERY DATE,ORDER STATUS,PAYMENT METHOD,DELIVERY ADDRESS,PRODUCT NAME,QTY,BASIC PRICE,TOTAL PRICE,MRP,PAID BY WALLET AMOUNT\n";
        $i=1;
        foreach ($exports as $key){
        $list=DB::table('store_orders')
        ->where('order_cart_id',$key->cart_id)
        ->select('*')
        ->first();
        
        $address=DB::table('address')
        ->where('address_id',$key->address_id)
        ->select('*')
        ->first();
        
            $basic_price=$list->price/$list->qty;
            $product_name=$list->product_name." ( ".$list->quantity." ".$list->unit." )";
            $product_names=str_replace(","," ",$product_name);
            $addressss=$address->house_no.'||'.$address->society.'||'.$address->city.'||'.$address->landmark.'||'.$address->state;
            $addresss=str_replace(',', ' ',$addressss);
            
            $contents .= $i . ",";
            $contents .= $key->group_cart_id.",";
            $contents .= $key->cart_id.",";
            $contents .= $key->total_products_mrp . ",";
            $contents .= $key->coupon_discount . ",";
            $contents .= $key->name."( ".$key->user_phone." )".",";
            $contents .= $key->store_name."( ".$key->phone_number." )".",";
            $contents .= $key->order_date.",";
            $contents .= $key->delivery_date."( ".$key->time_slot." )".",";
            $contents .= $key->order_status . ",";
            $contents .= $key->payment_method . ",";
            $contents .= $addresss . ",";
            $contents .= $product_names.",";
            $contents .= $list->qty. ",";
            $contents .= $basic_price. ",";
            $contents .= $list->price . ",";
            $contents .= @$list->total_mrp . ",";
            $contents .= @$key->paid_by_wallet . "\n";
            
            $i++;   
        }
        
        $contents = strip_tags($contents);
		header("Content-Disposition: attachment; filename=exportall" . date('d-m-Y') . ".csv");
 		print $contents;
            
        }
        
        if($request->Export != "Export All"){    
        return view('admin.subscription_report.subscription_report', compact('admin','title','orders_status','logo','ord','details','timeslots_list','store_area_list','society','store_list','personalized_details','per_page'));         
        }
}
    
    
    
    
    
    function webhooks(Request $request)
    {
       echo $delivery_unique_code=$request->delivery_unique_code;
        
        // $ord =DB::table('orders')
        // ->where('cart_id', $delivery_unique_code)
        // ->update(['order_status','Confirmed']);

//       $message = array('status'=>'200', 'message'=>$delivery_unique_code);
//  		return $message;   
     
    }
    
    
    
       
    function assign_to_vendor(Request $request)
    {
        $store_id=$request->store_id;
        $cart_id=$request->cart_id;
        $ord =DB::table('orders')
        ->where('cart_id',$cart_id)
        ->update(['store_id'=>$store_id]); 
        $message="Order assigned successfully";
        return redirect()->back()->withSuccess(trans($message));
    
    }
   
   
    function admin_processing(Request $request)
    {
        $cart_id=$request->cart_id;
        $ord =DB::table('orders')
        ->where('cart_id',$cart_id)
        ->update(['order_status'=>'Processing','processing_datetime'=>date('Y-m-d H:i:s')]); 
        $message="Order status updated successfully";
        
        //Mail
        //$this->orderprocessingMail($cart_id);
        //Notification
       // $this->notificatonorderprocessing($cart_id);
        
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
        //$this->orderreadyforpickupMail($cart_id);
        //Notification
       // $this->notificatonorderreadyforpickup($cart_id);
        
        return redirect()->back()->withSuccess(trans($message));
    }
    
    function out_for_delivery(Request $request)
    {
        $cart_id=$request->cart_id;
        $ord =DB::table('orders')
        ->where('cart_id',$cart_id)
        ->update(['order_status'=>'Out_For_Delivery','out_of_delivery_datetime'=>date('Y-m-d H:i:s')]); 
        $message="Order status updated successfully";
        
          $order_details = DB::table('orders')
            ->where('cart_id',$cart_id)
            ->first();
        $user_details = DB::table('users')
            ->where('id','=',$order_details->user_id)
            ->first();
        $user_phone = $user_details ? $user_details->user_phone : null;
        
        //Mail
        //$this->orderoutfordeliveryMail($cart_id);
        //Notification
     //   $this->notificatonorderoutfordelivery($cart_id);
        try {
            $this->notificatonorderoutfordelivery($cart_id);
        } catch (\Exception $e) {
            \Log::error('Out for delivery notification error: ' . $e->getMessage());
        }
        //Out For Delivery WhatsApp
        if($user_phone){
            try {
                $this->orderOutForDeliveryWhatsApp($cart_id,$user_phone);
            } catch (\Exception $e) {
                \Log::error('Out for delivery WhatsApp error: ' . $e->getMessage());
            }
        }
        
        return redirect()->back()->withSuccess(trans($message));
    }
    
    function completed_delivery(Request $request)
    {
        $cart_id=$request->cart_id;
        $ord =DB::table('orders')
        ->where('cart_id',$cart_id)
        ->update(['order_status'=>'Completed','complete_delivery_datetime'=>date('Y-m-d H:i:s')]); 
        
        $ord =DB::table('tbl_payment_deduction_log')
        ->where('cart_id',$cart_id)
        ->update(['payment_status'=>'Success']); 
        $message="Order status updated successfully";
        
        
        $order_details =DB::table('orders')
        ->where('cart_id',$cart_id)
        ->first();
        
        $user_details =DB::table('users')
        ->where('id','=',$order_details->user_id)
        ->first();
        $user_phone=$user_details->user_phone;
            
        //Mail
        $this->ordercompletedMail($cart_id);
        // $this->ordercompletedMailVendor($cart_id);
        // $this->orderfeedbackMail($cart_id);
        //Notification
        $this->notificatonordercompleted($cart_id);
        //SMS
        $this->ordercompletedsms($cart_id,$user_phone);
        
        try {
            $this->orderDeliveredWhatsApp($cart_id,$user_phone);
        } catch (\Exception $e) {
            \Log::error('Order delivered WhatsApp error: ' . $e->getMessage());
        }
        
        // Referral Code Condition check
        $referral_check = DB::table('tbl_referral')
        ->where('user_id',$order_details->user_id)
        ->get();
        
        $order_first_detail =DB::table('orders')
        ->where('user_id',$order_details->user_id)
        ->orderBy('order_id','asc')
        ->first();
        
        
        // Evrey order 10% discount 
        
       /* $total_products_mrp=(($order_details->total_products_mrp*10)/100);
        
        //Wallet Table add reward Wallet amount 
        
        $wallet = new Wallet();
        $wallet->user_id=$order_details->user_id;
        $wallet->cart_id=$order_details->cart_id;
        $wallet->wallet_amount=$total_products_mrp;
        $wallet->wallet_description="Gift Cashback Amount";
        $wallet->wallet_name="Gift Cashback Amount";  
        $wallet->reward_wallet_id="";
        $wallet->wallet_expiry_date="";
        $wallet->wallet_type="Cash Wallet";  
        $wallet->save();
        
        $usersDetails = DB::table('users')
        ->where('id',$order_details->user_id)
        ->first(); 

        $wallet_amt=($usersDetails->wallet+$total_products_mrp);
       
        // User Wallet Amount Update 
        $userupdate2 = DB::table('users')
        ->where('id', $order_details->user_id)
        ->update(['wallet'=>$wallet_amt]);
        */
        
        
    if( count($referral_check) > 0 && $order_first_detail->cart_id == $cart_id){
         
         $referrals = DB::table('tbl_referral')
        ->where('user_id',$order_details->user_id)
        ->first();
        $referral_by=$referrals->referral_by;
        
        
        // Referral Return Amount of Users
        
        $usersDetails = DB::table('users')
        ->where('id',$referral_by)
        ->first(); 

        $referral_return_amount=$usersDetails->referral_return_amount;
        $wallet_amt=($usersDetails->wallet+$referral_return_amount);
       
        // User Wallet Amount Update 
        $userupdate2 = DB::table('users')
        ->where('id', $referral_by)
        ->update(['wallet'=>$wallet_amt]); 
        
        //Referral Return Amount Update 
        $userupdate2 = DB::table('tbl_referral')
        ->where('user_id',$order_details->user_id)
        ->update(['referral_return_amount'=>$referral_return_amount]); 
        
        //Wallet Table add reward Wallet amount 
        
        $wallet = new Wallet();
        $wallet->user_id=$referral_by;
        $wallet->cart_id=$order_details->cart_id;
        $wallet->wallet_amount=$referral_return_amount;
        $wallet->wallet_description="Referral Return Amount";
        $wallet->wallet_name="Referral Return Amount";  
        $wallet->reward_wallet_id="";
        $wallet->wallet_expiry_date="";
        $wallet->wallet_type="Cash Wallet";  
        $wallet->wallet_dis_name="Referral";
        $wallet->save();

        
        //Referral Amount of Users
        
        $usersDetailsM = DB::table('users')
        ->where('id',$order_details->user_id)
        ->first(); 
         
        $referral_amount=$usersDetails->referral_amount;
        $wallet_amt=($usersDetailsM->wallet+$referral_amount);

        $userupdate2 = DB::table('users')
        ->where('id', $order_details->user_id)
        ->update(['wallet'=>$wallet_amt]); 
        
        //Wallet Table add reward Wallet amount 
        
        $wallet = new Wallet();
        $wallet->user_id=$usersDetailsM->id;
        $wallet->wallet_amount=$referral_amount;
        $wallet->wallet_description="Referral Amount";
        $wallet->wallet_name="Referral Amount";  
        $wallet->reward_wallet_id="";
        $wallet->wallet_expiry_date="";
        $wallet->wallet_type="Cash Wallet";
        $wallet->wallet_dis_name="Referral";
        $wallet->save();
        
        }
        
        
        
        return redirect()->back()->withSuccess(trans($message));
    }
    
    
    function delivery_refund(Request $request)
    {
        $cart_id=$request->cart_id;

        $orders_details= DB::table('orders')
        ->where('cart_id',$cart_id)
        ->first();
        
        $user_id=$orders_details->user_id;
        
        $user_details = DB::table('users')
        ->where('id',$user_id)
        ->orderBy('id','DESC')
        ->first();
        
        $autual_wallet=$user_details->wallet;
        $order_amt=($orders_details->total_products_mrp + $orders_details->paid_by_wallet);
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
        'payment_method'=>'RefundCash',
        'group_cart_id'=>$orders_details->group_cart_id,
        ]); 
        
        $wallet = new Wallet();
        $wallet->user_id =$user_id;
        $wallet->wallet_amount = $order_amt;
        $wallet->wallet_description ="";
        $wallet->cart_id=$orders_details->cart_id;
        $wallet->wallet_name ="Refund Order";  
        $wallet->reward_wallet_id ="";
        $wallet->wallet_type="Cash Wallet";  
        $wallet->wallet_dis_name="Refund";
        $wallet->order_cancel="no";  
        $wallet->save();
        
         $ord =DB::table('orders')
        ->where('cart_id',$cart_id)
        ->update(['order_status'=>'Refund','refund_datetime'=>date('Y-m-d H:i:s')]); 
        $message="Order status updated successfully";
        
        $order_details =DB::table('orders')
        ->where('cart_id',$cart_id)
        ->first();
        
        $user_details =DB::table('users')
        ->where('id','=',$order_details->user_id)
        ->first();
        $user_phone=$user_details->user_phone;
        
        //Mail
        //$this->orderrefundMail($cart_id);
        //Notification
        $this->notificatonorderrefund($cart_id);
        //SMS
        $this->orderrefundsms($cart_id,$user_phone);
        
        return redirect()->back()->withSuccess(trans($message));
    }
    
    
    
    
    function update_delivery_status(Request $request)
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
        //$this->orderprocessingMail($cartids);
        //Notification
        //$this->notificatonorderprocessing($cartids);
        
        $ord =DB::table('orders')
        ->where('cart_id',$cartids)
        ->update(['order_status'=>$order_status,'processing_datetime'=>date('Y-m-d H:i:s')]); 
        
        
        }
        
        if($order_details->order_status == 'Processing'){
        $order_status="Ready_For_Pickup"; 
        
        //Mail
       // $this->orderreadyforpickupMail($cartids);
        //Notification
        //$this->notificatonorderreadyforpickup($cartids);
        
        $ord =DB::table('orders')
        ->where('cart_id',$cartids)
        ->update(['order_status'=>$order_status,'ready_for_pickup_datetime'=>date('Y-m-d H:i:s')]); 
        
        }
        
        if($order_details->order_status == 'Ready_For_Pickup'){
        $order_status="Out_For_Delivery";
        
        //Mail
        //$this->orderoutfordeliveryMail($cartids);
        //Notification
        $this->notificatonorderoutfordelivery($cartids);
        
        $ord =DB::table('orders')
        ->where('cart_id',$cartids)
        ->update(['order_status'=>$order_status,'out_of_delivery_datetime'=>date('Y-m-d H:i:s')]); 
        
        }
        
        if($order_details->order_status == 'Out_For_Delivery'){
        $order_status="Completed";
        
        
        $order_details =DB::table('orders')
        ->where('cart_id',$cartids)
        ->first();
        
        $user_details =DB::table('users')
        ->where('id','=',$order_details->user_id)
        ->first();
        $user_phone=$user_details->user_phone;
        
        //Mail
        $this->ordercompletedMail($cartids);
        // $this->ordercompletedMailVendor($cartids);
        // $this->orderfeedbackMail($cartids);
        //Notification
        $this->notificatonordercompleted($cartids);
        //SMS
        $this->ordercompletedsms($cartids,$user_phone);
        
        $ord =DB::table('orders')
        ->where('cart_id',$cartids)
        ->update(['order_status'=>$order_status,'complete_delivery_datetime'=>date('Y-m-d H:i:s')]); 
        
       
       // Referral Code Condition check
        $referral_check = DB::table('tbl_referral')
        ->where('user_id',$order_details->user_id)
        ->get();
        
        $order_first_detail =DB::table('orders')
        ->where('user_id',$order_details->user_id)
        ->orderBy('order_id','asc')
        ->first();
        
        
        // Evrey order 10% discount 
        
       /* $total_products_mrp=(($order_details->total_products_mrp*10)/100);
        
        //Wallet Table add reward Wallet amount 
        
        $wallet = new Wallet();
        $wallet->user_id=$order_details->user_id;
        $wallet->cart_id=$order_details->cart_id;
        $wallet->wallet_amount=$total_products_mrp;
        $wallet->wallet_description="Gift Cashback Amount";
        $wallet->wallet_name="Gift Cashback Amount";  
        $wallet->reward_wallet_id="";
        $wallet->wallet_expiry_date="";
        $wallet->wallet_type="Cash Wallet";  
        $wallet->save();
        
        $usersDetails = DB::table('users')
        ->where('id',$order_details->user_id)
        ->first(); 

        $wallet_amt=($usersDetails->wallet+$total_products_mrp);
       
        // User Wallet Amount Update 
        $userupdate2 = DB::table('users')
        ->where('id', $order_details->user_id)
        ->update(['wallet'=>$wallet_amt]); 
        */
        
        
        
        // if( count($referral_check) > 0 && $order_first_detail->cart_id == $cartids){
         
        //  $referrals = DB::table('tbl_referral')
        // ->where('user_id',$order_details->user_id)
        // ->first();
        // $referral_by=$referrals->referral_by;
        
        // $usersDetails = DB::table('users')
        // ->where('id',$referral_by)
        // ->first(); 

        // $referral_return_amount=$usersDetails->referral_return_amount;
        // $wallet_amt=($usersDetails->wallet+$referral_return_amount);
       
        // // User Wallet Amount Update 
        // $userupdate2 = DB::table('users')
        // ->where('id', $referral_by)
        // ->update(['wallet'=>$wallet_amt]); 
        
        // //Referral Amount Update 
        // $userupdate2 = DB::table('tbl_referral')
        // ->where('user_id',$order_details->user_id)
        // ->update(['referral_return_amount'=>$referral_return_amount]); 
        
        // //Wallet Table add reward Wallet amount 
        
        // $wallet = new Wallet();
        // $wallet->user_id=$referral_by;
        // $wallet->wallet_amount=$referral_return_amount;
        // $wallet->wallet_description="Referral Return Amount";
        // $wallet->wallet_name="Referral Return Amount";  
        // $wallet->reward_wallet_id="";
        // $wallet->wallet_expiry_date="";
        // $wallet->wallet_type="Cash Wallet";  
        // $wallet->wallet_dis_name="Referral";
        // $wallet->save();
        
        // }
        
        
        
        if( count($referral_check) > 0 && $order_first_detail->cart_id == $cartids){
         
         $referrals = DB::table('tbl_referral')
        ->where('user_id',$order_details->user_id)
        ->first();
        $referral_by=$referrals->referral_by;
        
        
        // Referral Return Amount of Users
        
        $usersDetails = DB::table('users')
        ->where('id',$referral_by)
        ->first(); 

        $referral_return_amount=$usersDetails->referral_return_amount;
        $wallet_amt=($usersDetails->wallet+$referral_return_amount);
       
        // User Wallet Amount Update 
        $userupdate2 = DB::table('users')
        ->where('id', $referral_by)
        ->update(['wallet'=>$wallet_amt]); 
        
        //Referral Return Amount Update 
        $userupdate2 = DB::table('tbl_referral')
        ->where('user_id',$order_details->user_id)
        ->update(['referral_return_amount'=>$referral_return_amount]); 
        
        //Wallet Table add reward Wallet amount 
        
        $wallet = new Wallet();
        $wallet->user_id=$referral_by;
        $wallet->cart_id=$order_details->cart_id;
        $wallet->wallet_amount=$referral_return_amount;
        $wallet->wallet_description="Referral Return Amount";
        $wallet->wallet_name="Referral Return Amount";  
        $wallet->reward_wallet_id="";
        $wallet->wallet_expiry_date="";
        $wallet->wallet_type="Cash Wallet";  
        $wallet->wallet_dis_name="Referral";
        $wallet->save();

        
        //Referral Amount of Users
        
        $usersDetailsM = DB::table('users')
        ->where('id',$order_details->user_id)
        ->first(); 
         
        $referral_amount=$usersDetails->referral_amount;
        $wallet_amt=($usersDetailsM->wallet+$referral_amount);

        $userupdate2 = DB::table('users')
        ->where('id', $order_details->user_id)
        ->update(['wallet'=>$wallet_amt]); 
        
        //Wallet Table add reward Wallet amount 
        
        $wallet = new Wallet();
        $wallet->user_id=$usersDetailsM->id;
        $wallet->wallet_amount=$referral_amount;
        $wallet->wallet_description="Referral Amount";
        $wallet->wallet_name="Referral Amount";  
        $wallet->reward_wallet_id="";
        $wallet->wallet_expiry_date="";
        $wallet->wallet_type="Cash Wallet";
        $wallet->wallet_dis_name="Referral";
        $wallet->save();
        
        }
        
        
        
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
    

    function delivery_cancel(Request $request)
    {
        $cart_id=$request->cart_id;
        $ord =DB::table('orders')
        ->where('cart_id',$cart_id)
        ->update(['order_status'=>'Cancelled','cancelled_datetime'=>date('Y-m-d H:i:s')]); 
        $message="Order status updated successfully";
        
        //Mail
        $this->ordercancelMail($cart_id);
        //Notification
        // $this->notificatonorderreadyforpickup($cart_id);
        
        //Vendor Mail
         $this->ordercancelVendorMail($cart_id);
        
        $orders_details = DB::table('orders')
        ->where('cart_id',$cart_id)
        ->first();
        $user_id=$orders_details->user_id;
        $user_details = DB::table('users')
        ->where('id',$user_id)
        ->orderBy('id','DESC')
        ->first();
        
        
        $autual_wallet=$user_details->wallet;
        $order_amt=($orders_details->total_products_mrp + $orders_details->paid_by_wallet);
        $wallet=$autual_wallet+$order_amt;
        $updateuser_wallet_amt = DB::table('users')
        ->where('id',$user_id)
        ->update(['wallet'=>$wallet]);
        
        //Wallet Table add Cancelled Wallet amount 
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
        
        
        return redirect()->back()->withSuccess(trans($message));
    }
    
    function getOrder(Request $request){
        $getorders = DB::table('orders')
        ->join('users','users.id','=','orders.user_id')
        ->join('address','address.address_id','=','orders.address_id')
        ->select('orders.*','users.email','address.*','users.name')
        ->where('group_cart_id', $request->cart_group_id)
        ->first(); 
        
        $getUser = DB::table('orders')
        ->where('group_cart_id', $request->cart_group_id)
        ->get(); 
        
        $result = DB::table('orders')
        ->selectRaw('SUM(total_products_mrp) as total_products_mrp, SUM(delivery_charge) as delivery_charge')
        ->where('group_cart_id', $request->cart_group_id)
        ->first();
        
        // Access the result
        $totalProductsMRP = $result->total_products_mrp;
        $deliveryCharge = $result->delivery_charge;
        
        $result_orders = DB::table('orders')
        ->select('orders.*','store_orders.egg_eggless','store_orders.store_order_id','store_orders.product_name','store_orders.varient_image','store_orders.quantity','store_orders.unit','store_orders.varient_id','store_orders.qty','store_orders.price','store_orders.total_mrp','store_orders.order_cart_id','store_orders.order_date','store_orders.repeat_orders','store_orders.store_approval','store_orders.store_id','store_orders.description','store_orders.tx_per','store_orders.price_without_tax','store_orders.tx_price','store_orders.tx_name','store_orders.type','store_orders.repeated_order_cart','store_orders.incart_noti','store_orders.buying_price','store_orders.device_id','store_orders.delivery_type','store_orders.delivery_time','store_orders.size_of_product','store_orders.personalized_message','store_orders.date','store_orders.selectbox','store_orders.image','store_orders.text','store_orders.textarea')
        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id')
        ->where('group_cart_id',$request->cart_group_id)
        ->get(); 
        
        $data = array(
        'order_no'=>$getorders->group_cart_id,
        'order_date'=>$getorders->order_date,
        'name'=>$getorders->name,
        'receiver_name'=>$getorders->receiver_name,
	    'receiver_phone'=>$getorders->receiver_phone,
	    'receiver_country_code'=>$getorders->country_code,
        'address'=>$getorders->house_no.",".$getorders->society.",".$getorders->city.",".$getorders->landmark.",".$getorders->state,
        'totalproductsmrp'=>$totalProductsMRP,
        'deliverycharge'=>$deliveryCharge,
        'orders_details'=>$result_orders,
        'house_no'=>$getorders->house_no,
        'coupon_code'=>$getorders->coupon_code,
        'society'=>$getorders->society,
        'city'=>$getorders->city,
        'landmark'=>$getorders->landmark,
        'state'=>$getorders->state,
        'lat'=>$getorders->lat,
        'lng'=>$getorders->lng,
        'admin_share'=>0
        );

        // //$to=$getorders->email;
        // $to=$getorders->email;
        // $receiver_name=$getorders->receiver_name;
        // // $subject="Order Placed Successfully ( Order ID #".$cart_group_id." )";
        // $subject="byyu order confirmation. (Gift for ".$receiver_name.",Order ID #".$cart_group_id.")";

        return view('sendgrid_mail/orderplacedvendor',['data'=>$data]);
    }
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
        
}