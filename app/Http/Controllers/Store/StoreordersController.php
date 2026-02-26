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

class StoreordersController extends Controller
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
                
        // $ord =DB::table('orders')
        //      ->join('store','orders.store_id', '=', 'store.id')
        //      ->join('address', 'orders.address_id', '=','address.address_id')
        //      ->join('delivery_boy','orders.dboy_id', '=', 'delivery_boy.dboy_id')
        //      ->join('users', 'orders.user_id', '=','users.id')
        //      ->orderBy('orders.delivery_date','DESC')
        //      ->where('orders.store_id', $store->id)
        //      ->Where('order_status', 'Completed')
        //      ->where('orders.is_subscription','=',0)
        //      ->paginate(150);
             
         //for search
        
        $ord =DB::table('orders')
             ->join('store','orders.store_id', '=', 'store.id')
             ->join('address', 'orders.address_id', '=','address.address_id')
             ->join('delivery_boy','orders.dboy_id', '=', 'delivery_boy.dboy_id')
             ->join('users', 'orders.user_id', '=','users.id')
             ->orderBy('orders.delivery_date','DESC')
             ->where('orders.store_id', $store->id)
             ->Where('order_status', 'Completed');
             
            if($request->search_orderid  || $request->search_order_date){
            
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
       return view('store.all_orders.com_orders', compact('title','logo','ord','details','store','url_aws'));         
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
                
        // $ord =DB::table('orders')
        //      ->leftjoin('store','orders.store_id', '=', 'store.id')
        //      ->join('address', 'orders.address_id', '=','address.address_id')
        //      ->leftjoin('delivery_boy','orders.dboy_id', '=', 'delivery_boy.dboy_id')
        //      ->join('users', 'orders.user_id', '=','users.id')
        //      ->orderBy('orders.delivery_date','DESC')
        //      ->where('orders.store_id', $store->id)
        //      ->where('orders.is_subscription','=',0)
        //      ->where('order_status', 'Cancelled')
        //      ->paginate(150);
             
        //for search
        
          $ord =DB::table('orders')
             ->leftjoin('store','orders.store_id', '=', 'store.id')
             ->join('address', 'orders.address_id', '=','address.address_id')
             ->leftjoin('delivery_boy','orders.dboy_id', '=', 'delivery_boy.dboy_id')
             ->join('users', 'orders.user_id', '=','users.id')
             ->orderBy('orders.delivery_date','DESC')
             ->where('orders.store_id', $store->id)
              ->where('order_status', 'Cancelled');
             
            if($request->search_orderid  || $request->search_order_date){
            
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
                
       return view('store.all_orders.cancelled', compact('title','logo','ord','details','store'));         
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
        //      ->where('orders.is_subscription','=',0)
        //      ->orWhere('orders.order_status', 'pending')
        //      ->where('orders.store_id', $store->id)
        //      ->paginate(150);
        
        
               //for search
        $ord=DB::table('orders')->orderBy('orders.delivery_date','DESC')
             ->join('store','orders.store_id','=','store.id')
             ->join('users', 'orders.user_id', '=','users.id')
             ->join('address', 'orders.address_id', '=','address.address_id')
              ->where(function ($query) {
                $query->where('orders.order_status','=','Pending')
                ->orWhere('orders.order_status','=','pending');
                })
             ->where('orders.store_id', $store->id);
        if($request->search_orderid  || $request->search_order_date){
            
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
                
       return view('store.all_orders.pending', compact('title','logo','ord','details','store'));         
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
            ->select('*')
            ->join('users','orders.user_id','=','users.id')
            ->join('store','orders.store_id','=','store.id')
            ->join('subscription_order','subscription_order.cart_id','=','orders.cart_id')
            ->join('address','orders.address_id','=','address.address_id')
            ->leftJoin('delivery_boy','orders.dboy_id','=','delivery_boy.dboy_id')
            ->where('subscription_order.dboy_id','=',$id)
            ->where('orders.store_id','=',$store->id)
            ->groupBy('subscription_order.delivery_unique_code')
            ->get();
             
        /*$details  =   DB::table('orders')
        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
        ->where('orders.dboy_id',$id)
        ->where('store_orders.store_approval',1)
        ->get();*/
        
        $details=DB::table('subscription_order')
        ->join('store_orders', 'subscription_order.store_order_id', '=', 'store_orders.store_order_id') 
        ->where('subscription_order.store_id',$store->id)
        ->where('subscription_order.dboy_id',$id)
        ->where('subscription_order.order_status','!=','Pause')
        ->where('subscription_order.order_status','!=','Cancelled')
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
        // ->where('orders.is_subscription','=',0)
        // ->where('orders.delivery_date','<',$today)
        // ->where('orders.store_id',$store->id)
        // ->where('orders.payment_method','!=', NULL)
        // ->where('orders.store_id','!=', 0)
        // ->paginate(150);
        
        
                 //for search
        $ord =DB::table('orders')
        ->join('users', 'orders.user_id', '=','users.id')
        ->join('address', 'orders.address_id', '=','address.address_id')
        ->join('store','orders.store_id','=','store.id')
        ->leftJoin('delivery_boy','orders.dboy_id','=','delivery_boy.dboy_id')
        ->orderBy('orders.delivery_date','DESC')
        ->select('orders.*','users.*','store.*','delivery_boy.boy_name','address.*')
        ->where('orders.order_status', '!=','Completed')
        ->where('orders.order_status', '!=','Cancelled')
        ->where('orders.delivery_date','<',$today)
        ->where('orders.store_id',$store->id)
        ->where('orders.payment_method','!=', NULL)
        ->where('orders.store_id','!=', 0);
        if($request->search_orderid  || $request->search_order_date){
            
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
    	               
    	               
    	 $delivery = DB::table('store_delivery_boy')
    	           ->where('store_id', $store->id)
    	           ->get();
                
       return view('store.all_orders.missed', compact('title','logo','ord','details','store','delivery'));         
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
        //       ->where('orders.is_subscription','=',0)
        //      ->where('orders.order_status', 'Confirmed')
        //      ->orWhere('orders.order_status', 'confirmed')
        //      ->where('orders.store_id',$store->id)
        //      ->paginate(150);
             
            // $ord = DB::table('orders')
            // ->select('*')
            // ->join('store','orders.store_id','=','store.id')
            // ->join('users','orders.user_id','=','users.id')
            // ->join('address','orders.address_id','=','address.address_id')
            // ->where('orders.is_subscription','=',0)
            // ->where(function ($query) {
            // $query->where('orders.order_status','=','Confirmed')
            // ->orWhere('orders.order_status','=','confirmed');
            // })
            // ->where('orders.store_id','=',$store->id)
            // ->paginate(150);
            
            
           //for search
        
          $ord =DB::table('orders')
             ->leftjoin('store','orders.store_id', '=', 'store.id')
             ->join('address', 'orders.address_id', '=','address.address_id')
             ->leftjoin('delivery_boy','orders.dboy_id', '=', 'delivery_boy.dboy_id')
             ->join('users', 'orders.user_id', '=','users.id')
             ->orderBy('orders.delivery_date','DESC')
             ->where('orders.store_id', $store->id)
             ->where(function ($query) {
                $query->where('orders.order_status','=','Confirmed')
                ->orWhere('orders.order_status','=','confirmed');
                });
             
            if($request->search_orderid  || $request->search_order_date){
            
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
                
       return view('store.all_orders.ongoing', compact('title','logo','ord','details','store'));         
    }
    
 public function store_all_orders(Request $request)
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
        //      ->where('orders.store_id',$store->id)
        //      ->where('orders.is_subscription','=',0)
        //      ->orderBy('orders.delivery_date','DESC')
        //      ->paginate(150);
        
        
           //for search
                $ord=DB::table('orders')->where('orders.store_id',$store->id)->orderBy('orders.delivery_date','DESC')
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
                       ->where('orders.is_subscription','=',0)
                       ->get();         
                
       return view('store.all_orders.all_orders', compact('title','logo','ord','details','store'));         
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
        //      ->where('orders.is_subscription','=',0)
        //       ->where('orders.order_status', 'Out_For_Delivery')
        //      ->orWhere('orders.order_status', 'out_for_delivery')
        //      ->where('orders.store_id',$store->id)
        //      ->orderBy('orders.delivery_date','DESC')
        //      ->paginate(150);
             
             
        // $ord =DB::table('orders')
        // ->select('*')
        // ->join('store','orders.store_id','=','store.id')
        // ->join('users','orders.user_id','=','users.id')
        // ->join('address','orders.address_id','=','address.address_id')
        // ->where('orders.is_subscription','=',0)
        // ->where(function ($query) {
        // $query->where('orders.order_status','=','Out_For_Delivery')
        // ->orWhere('orders.order_status','=','out_for_delivery');
        // })
        // ->where('orders.store_id','=',$store->id)
        // ->orderBy('orders.delivery_date','desc')
        // ->paginate(150);     
        
        
            //for search
        
          $ord =DB::table('orders')
             ->join('store','orders.store_id', '=', 'store.id')
             ->join('address', 'orders.address_id', '=','address.address_id')
             ->join('users', 'orders.user_id', '=','users.id')
             ->orderBy('orders.delivery_date','DESC')
             ->where('orders.store_id', $store->id)
             ->where(function ($query) {
                $query->where('orders.order_status','=','Out_For_Delivery')
                ->orWhere('orders.order_status','=','out_for_delivery');
                });
             
            if($request->search_orderid  || $request->search_order_date){
            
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
                
       return view('store.all_orders.out_orders', compact('title','logo','ord','details','store'));         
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
            // ->where('orders.is_subscription','=',0)
            // ->where('orders.store_id',$store->id)
            // ->orderBy('orders.delivery_date','DESC')
            // ->paginate(150);
            
        //for search
        
          $ord =DB::table('orders')
             ->join('store','orders.store_id', '=', 'store.id')
             ->join('address', 'orders.address_id', '=','address.address_id')
             ->join('users', 'orders.user_id', '=','users.id')
             ->orderBy('orders.delivery_date','DESC')
             ->where('orders.store_id', $store->id)
             ->where('orders.payment_status', 'failed');
             
            if($request->search_orderid  || $request->search_order_date){
            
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
                
       return view('store.all_orders.failed', compact('title','logo','ord','details','store'));         
    }
} 