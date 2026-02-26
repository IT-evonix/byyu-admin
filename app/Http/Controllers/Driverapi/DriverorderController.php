<?php

namespace App\Http\Controllers\Driverapi;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Carbon\Carbon;
use App\Traits\SendInapp;
use App\Traits\SendMail;
use App\Traits\SendSms;
use Illuminate\Support\Facades\Storage;

class DriverorderController extends Controller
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
	
	
    public function completed_orders(Request $request)
     {
         
        $dboy_id = $request->dboy_id;
    	 		   
        $orde =DB::table('orders')
             ->join('users', 'orders.user_id', '=','users.id')
             ->join('store', 'orders.store_id', '=', 'store.id')
             ->join('address', 'orders.address_id','=','address.address_id')
             ->join('delivery_boy', 'orders.dboy_id', '=','delivery_boy.dboy_id')
             ->select('orders.order_status','orders.cart_id','users.name', 'users.user_phone', 'orders.delivery_date', 'orders.total_price','orders.delivery_charge','orders.rem_price','orders.payment_status','delivery_boy.boy_name','delivery_boy.boy_phone','orders.time_slot', 'store.address as store_address', 'store.store_name','store.phone_number','store.lat as store_lat','store.lng as store_lng','address.lat as userlat', 'address.lng as userlng', 'delivery_boy.lat as dboy_lat', 'delivery_boy.lng as dboy_lng', 'address.receiver_name', 'address.receiver_phone', 'address.city','address.society','address.house_no','address.landmark','address.state')
             ->where('orders.dboy_id',$dboy_id)
             ->where('orders.is_subscription','=',0)
             ->orderBy('orders.delivery_date', 'desc')
             ->get();
             
             

       $orde_sub = DB::table('orders')
        ->select('subscription_order.delivery_unique_code','subscription_order.order_status', 'subscription_order.cart_id', 'users.name', 'users.user_phone', 'subscription_order.delivery_date', 'orders.total_price', 'orders.delivery_charge', 'orders.rem_price', 'orders.payment_status', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'orders.time_slot', 'store.address as store_address', 'store.store_name', 'store.phone_number', 'store.lat as store_lat', 'store.lng as store_lng', 'address.lat as userlat', 'address.lng as userlng', 'delivery_boy.lat as dboy_lat', 'delivery_boy.lng as dboy_lng', 'address.receiver_name', 'address.receiver_phone', 'address.city', 'address.society', 'address.house_no', 'address.landmark', 'address.state')
        ->join('users','orders.user_id','=','users.id')
        ->join('store','orders.store_id','=','store.id')
        ->join('address','orders.address_id','=','address.address_id')
        ->join('subscription_order','orders.order_id','=','subscription_order.order_id')
        ->join('delivery_boy','subscription_order.dboy_id','=','delivery_boy.dboy_id')
        ->where('subscription_order.dboy_id','=',$dboy_id)
        ->where('orders.is_subscription','=',1)
        ->groupBy('subscription_order.delivery_unique_code')
        ->orderBy('orders.delivery_date','desc')
        ->get();
                    
         $orders = DB::table('orders')
                  ->where('dboy_id', $dboy_id)
                  ->Where('order_status','!=',NULL)
                  ->where('order_status','!=','Cancelled')
                  ->where('payment_method','!=',NULL)
                  ->count();
                  
                  
         $pending =  DB::table('orders')
                  ->where('dboy_id', $dboy_id)
                  ->where('order_status','Confirmed')
                  ->where('payment_method','!=',NULL)
                  ->count();         
                  
         $driver_incentive =  DB::table('driver_incentive')
                ->where('dboy_id', $dboy_id )
                ->first();   
                
        if($driver_incentive){
            $total_incentive= $driver_incentive->earned_till_now;
            $received_incentive= $driver_incentive->paid_till_now;
            $remaining_incentive = $driver_incentive->remaining;
        }   else{
            $total_incentive= 0;
            $received_incentive= 0;
            $remaining_incentive = 0;
        }    
                  
       
        $prodsd = $orde->unique('cart_id'); 
        
        // $prodsd_sub=$orde_sub->unique('cart_id'); 
        $prodsd_sub=$orde_sub; 

        
        
        $ord = NULL;
        foreach($prodsd as $store)
        {
          $ord[] = $store; 
        }  
        
        $ord_sub = NULL;
        foreach($prodsd_sub as $stores)
        {
          $ord_sub[] = $stores; 
        }
       
     if($ord != NULL || $ord_sub != NULL){
         
      if($ord != NULL){         
      foreach($ord as $ords){
             $cart_id = $ords->cart_id;    
         $details  =   DB::table('store_orders')
    	               ->where('order_cart_id',$cart_id)
    	               ->where('store_approval',1)
    	               ->sum('store_orders.qty');
        
        $data[]=array(
            'user_address'=>$ords->house_no.','.$ords->society.','.$ords->city.','.$ords->landmark.','.$ords->state ,
            'order_status'=>$ords->order_status,
            'store_name'=>$ords->store_name, 
            'store_lat'=>$ords->store_lat, 
            'store_lng'=>$ords->store_lng, 
            'store_address'=>$ords->store_address, 
            'user_lat'=>$ords->userlat, 
            'user_lng'=>$ords->userlng, 
            'dboy_lat'=>$ords->dboy_lat, 
            'dboy_lng'=>$ords->dboy_lng, 
            'cart_id'=>$cart_id,
            'user_name'=>$ords->name, 
            'user_phone'=>$ords->user_phone, 
            'remaining_price'=>$ords->rem_price,
            'delivery_boy_name'=>$ords->boy_name,
            'delivery_boy_phone'=>$ords->boy_phone,
            'delivery_date'=>$ords->delivery_date,
            'time_slot'=>$ords->time_slot,
            'is_subscription'=>0,
            'order_details'=>$details); 
        }
        
       }
       
       //Subscription Orders
       
       if($ord_sub != NULL){         
      foreach($ord_sub as $ordsub){
         $cart_id = $ordsub->cart_id;    
         $details  =   DB::table('store_orders')
    	               ->where('order_cart_id',$cart_id)
    	               ->where('store_approval',1)
    	               ->sum('store_orders.qty');
    	               
        $delivery_id_wise_price=DB::table('subscription_order')
        ->join('store_orders','subscription_order.store_order_id','=','store_orders.store_order_id')
        ->where('delivery_unique_code','=',$ordsub->delivery_unique_code)
        ->sum('store_orders.price');             
    	               
        
        $data[]=array(
            'user_address'=>$ordsub->house_no.','.$ordsub->society.','.$ordsub->city.','.$ordsub->landmark.','.$ordsub->state ,
            'delivery_unique_code'=>$ordsub->delivery_unique_code,
            'order_status'=>$ordsub->order_status,
            'store_name'=>$ordsub->store_name, 
            'store_lat'=>$ordsub->store_lat, 
            'store_lng'=>$ordsub->store_lng, 
            'store_address'=>$ordsub->store_address, 
            'user_lat'=>$ordsub->userlat, 
            'user_lng'=>$ordsub->userlng, 
            'dboy_lat'=>$ordsub->dboy_lat, 
            'dboy_lng'=>$ordsub->dboy_lng, 
            'cart_id'=>$cart_id,
            'user_name'=>$ordsub->name, 
            'user_phone'=>$ordsub->user_phone, 
            'remaining_price'=>$delivery_id_wise_price,
            'delivery_boy_name'=>$ordsub->boy_name,
            'delivery_boy_phone'=>$ordsub->boy_phone,
            'delivery_date'=>$ordsub->delivery_date,
            'time_slot'=>$ordsub->time_slot,
            'is_subscription'=>1,
            'order_details'=>$details); 
        }
        
       }
       
       
       
       
        }
        else{
            $data=array();
        }
        return $data;     
    }       
    
   public function order_items(Request $request)
     {
         
        $cart_id = $request->cart_id;
    	 		   
          	               
    	  $items  =   DB::table('store_orders')
    	              ->leftJoin('product_varient', 'store_orders.varient_id','=','product_varient.varient_id')
    	               ->select('store_orders.*','product_varient.description')
    	               ->where('store_orders.order_cart_id',$cart_id)
    	               ->where('store_orders.store_approval',1)
    	               ->get();             
       
       if(count($items)>0){
        
         $message = array('status'=>'1', 'message'=>'order items', 'cart_items'=>$items);
        	return $message;
    	          }          
            else{
             $message = array('status'=>'0', 'message'=>'Items are not there in order');
        	return $message;
       }            
    }       
    
 public function ordersfortoday(Request $request)
     {
         $date = date('Y-m-d');
        $dboy_id = $request->dboy_id;
    	 		   
        $orde =DB::table('orders')
             ->join('users', 'orders.user_id', '=','users.id')
             ->join('store', 'orders.store_id', '=', 'store.id')
             ->join('address', 'orders.address_id','=','address.address_id')
             ->join('delivery_boy', 'orders.dboy_id', '=','delivery_boy.dboy_id')
             ->select('orders.si_order','address.receiver_name','address.receiver_phone','users.country_code','address.building_villa','address.street','orders.order_status','orders.cart_id','users.name', 'users.user_phone', 'orders.delivery_date', 'orders.total_price','orders.delivery_charge','orders.rem_price','orders.payment_status','orders.payment_method','delivery_boy.boy_name','delivery_boy.boy_phone','orders.time_slot', 'store.address as store_address', 'store.store_name','store.phone_number','store.lat as store_lat','store.lng as store_lng','address.lat as userlat', 'address.lng as userlng', 'delivery_boy.lat as dboy_lat', 'delivery_boy.lng as dboy_lng', 'address.receiver_name', 'address.receiver_phone', 'address.city','address.society','address.house_no','address.landmark','address.state')
             ->where('orders.store_id','!=',0)
             ->where('orders.is_subscription','=',0)
             ->where('orders.dboy_id',$dboy_id)
             ->where('orders.delivery_date', $date)
             ->orderBy('address.society','asc')
             ->get();
             
             $prodsd = $orde->unique('cart_id');
             
            $orde_sub=DB::table('orders')
            ->select('orders.si_order','subscription_order.delivery_unique_code','address.receiver_name','address.receiver_phone','users.country_code','address.building_villa','address.street','subscription_order.order_status','subscription_order.store_order_id', 'subscription_order.cart_id','subscription_order.id', 'users.name', 'users.user_phone', 'subscription_order.delivery_date', 'orders.total_price', 'orders.delivery_charge', 'orders.rem_price', 'orders.payment_status', 'orders.payment_method', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'orders.time_slot', 'store.address as store_address', 'store.store_name', 'store.phone_number', 'store.lat as store_lat', 'store.lng as store_lng', 'address.lat as userlat', 'address.lng as userlng', 'delivery_boy.lat as dboy_lat', 'delivery_boy.lng as dboy_lng', 'address.receiver_name', 'address.receiver_phone', 'address.city', 'address.society', 'address.house_no', 'address.landmark', 'address.state')
            ->join('users','orders.user_id','=','users.id')
            ->join('store','orders.store_id','=','store.id')
            ->join('subscription_order','orders.cart_id','=','subscription_order.cart_id')
            ->join('address','orders.address_id','=','address.address_id')
            ->join('delivery_boy','subscription_order.dboy_id','=','delivery_boy.dboy_id')
            ->where('subscription_order.store_id','!=',0)
            ->where('orders.is_subscription','=',1)
            ->where('subscription_order.dboy_id','=',$dboy_id)
            ->where('subscription_order.delivery_date','=',$date)
            ->where('subscription_order.order_status','!=','Cancelled')
            ->groupBy('subscription_order.delivery_unique_code')
            ->orderBy('address.society','asc')
            ->get();
 
             //$prodsdsub = $orde_sub->unique('cart_id');
             
             $prodsdsub = $orde_sub;
             
        
        
        
        $ord = NULL;
        foreach($prodsd as $store)
        {
        $ord[] = $store; 
        }   
        
        $ord_sub = NULL;
        foreach($prodsdsub as $stores)
        {
         $ord_sub[] = $stores; 
        }
       
     
     
     if($ord != NULL || $ord_sub != NULL){
         
      if($ord != NULL){    
      foreach($ord as $ords){
         
         $cart_id = $ords->cart_id;    
         $details  =   DB::table('store_orders')
    	               ->where('order_cart_id',$cart_id)
    	               ->where('store_approval',1)
    	               ->sum('store_orders.qty');
    	               
    	 $items  =   DB::table('store_orders')
    	               ->where('order_cart_id',$cart_id)
    	               ->where('store_approval',1)
    	               ->get();  
    	               
    	    $total_amount=0;
    	    $data_items=array();
            foreach($items as $item){
    	    $data_items[]=array(
                'store_order_id'=>$item->store_order_id,
                'product_name'=>$item->product_name,
                'varient_image'=>$item->varient_image,
                'quantity'=>$item->quantity,
                'unit'=>$item->unit,
                'varient_id'=>$item->varient_id,
                'qty'=>$item->qty,
                'price'=>number_format($item->price,2),
                'total_mrp'=>number_format($item->total_mrp,2),
                'order_cart_id'=>$item->order_cart_id,
                'order_date'=>$item->order_date,
                'store_approval'=>$item->store_approval,
                'store_id'=>$item->store_id,
                'description'=>$item->description,
                'tx_per'=>number_format($item->tx_per,2),
                'price_without_tax'=>number_format($item->price_without_tax,2),
                'tx_price'=>$item->tx_price,
                'tx_name'=>$item->tx_name,
                'type'=>$item->type
    	    );
    	  }             
        
        
        $total_amounts = DB::select("SELECT SUM(`price`) as total_amount FROM `store_orders` WHERE `order_cart_id`='$cart_id'");
        foreach($total_amounts as $totalamounts)
        {
        $total_amount=$totalamounts->total_amount;
        }
        
        if($ords->si_order ==  'yes'){$payment_method="Card Payment";}else{$payment_method= $ords->payment_method;}
        
        $data[]=array(
            'subsciption_id'=>0,
            'cart_id'=>$ords->cart_id,
            'payment_method'=>$payment_method, 
            'payment_status'=>$ords->payment_status,
            // 'user_address'=>$ords->building_villa.','.$ords->street.','.$ords->society.','.$ords->city,
            'user_address'=>$ords->street.','.$ords->society,
            'building_villa'=>$ords->building_villa,
            'order_status'=>$ords->order_status,
            'store_name'=>$ords->store_name, 
            'store_lat'=>$ords->store_lat, 
            'store_lng'=>$ords->store_lng, 
            'store_address'=>$ords->store_address, 
            'user_lat'=>$ords->userlat, 
            'user_lng'=>$ords->userlng, 
            'dboy_lat'=>$ords->dboy_lat, 
            'dboy_lng'=>$ords->dboy_lng, 
            'cart_id'=>$cart_id,
            'user_name'=>$ords->receiver_name, 
            'user_phone'=>"+".$ords->country_code."".$ords->receiver_phone, 
            'remaining_price'=>$total_amount,
            'delivery_boy_name'=>$ords->boy_name,
            'delivery_boy_phone'=>"+".$ords->country_code."".$ords->boy_phone,
            'delivery_date'=>$ords->delivery_date,
            'time_slot'=>$ords->time_slot,
            'is_subscription'=>0,
            'total_items'=>$details,
            'items'=>$data_items); 
        }
        
      }
        
    if($ord_sub != NULL){     
        
        foreach($ord_sub as $ordsub){
         $cart_id = $ordsub->cart_id;   
         $delivery_unique_code = $ordsub->delivery_unique_code;   
         $details  =   DB::table('store_orders')
    	               ->where('order_cart_id',$cart_id)
    	               ->where('store_order_id',$ordsub->store_order_id)
    	               ->where('store_approval',1)
    	               ->sum('store_orders.qty');
    	               
    // 	  $items  =   DB::table('store_orders')
    // 	               ->where('order_cart_id',$cart_id)
    // 	               ->where('store_order_id',$ordsub->store_order_id)
    // 	               ->where('store_approval1',1)
    // 	               ->get(); 
    
            $items=DB::table('store_orders')
            ->select('*')
            ->join('subscription_order','store_orders.store_order_id','=','subscription_order.store_order_id')
            ->where('subscription_order.delivery_unique_code','=',$delivery_unique_code)
            ->where('subscription_order.order_status','!=','Pause')
            ->where('subscription_order.order_status','!=','Cancelled')
            ->get();
    	               
            $data_items=array();
            foreach($items as $item){
    	    $data_items[]=array(
                'store_order_id'=>$item->store_order_id,
                'product_name'=>$item->product_name,
                'varient_image'=>$item->varient_image,
                'quantity'=>$item->quantity,
                'unit'=>$item->unit,
                'varient_id'=>$item->varient_id,
                'qty'=>$item->qty,
                'price'=>number_format($item->price,2),
                'total_mrp'=>number_format($item->total_mrp,2),
                'order_cart_id'=>$item->order_cart_id,
                'order_date'=>$ordsub->delivery_date.""." ( ".$ordsub->time_slot." )",
                'store_approval'=>$item->store_approval,
                'store_id'=>$item->store_id,
                'description'=>$item->description,
                'tx_per'=>number_format($item->tx_per,2),
                'price_without_tax'=>number_format($item->price_without_tax,2),
                'tx_price'=>$item->tx_price,
                'tx_name'=>$item->tx_name,
                'type'=>$item->type
    	    );
    	  }         
        
        $total_amounts = DB::select("SELECT SUM(`price`) as total_amount FROM `store_orders` WHERE `order_cart_id`='$cart_id' and store_order_id='$ordsub->store_order_id'");
        
        foreach($total_amounts as $totalamounts)
        {
        $total_amount=$totalamounts->total_amount;
        }
        
                if($ordsub->si_order ==  'yes'){$payment_method="Card Payment";}else{$payment_method= $ordsub->payment_method;}

        $data[]=array(
            'subsciption_id'=>$ordsub->id,
            'delivery_unique_code'=>$ordsub->delivery_unique_code,
            'cart_id'=>$ordsub->cart_id,
            'payment_method'=>$payment_method, 
            'payment_status'=>$ordsub->payment_status,
            //'user_address'=>$ordsub->building_villa.','.$ordsub->street.','.$ordsub->society.','.$ordsub->city,
            'user_address'=>$ordsub->street.','.$ordsub->society,
            'building_villa'=>$ordsub->building_villa,
            'order_status'=>$ordsub->order_status,
            'store_name'=>$ordsub->store_name, 
            'store_lat'=>$ordsub->store_lat, 
            'store_lng'=>$ordsub->store_lng, 
            'store_address'=>$ordsub->store_address, 
            'user_lat'=>$ordsub->userlat, 
            'user_lng'=>$ordsub->userlng, 
            'dboy_lat'=>$ordsub->dboy_lat, 
            'dboy_lng'=>$ordsub->dboy_lng, 
            'cart_id'=>$cart_id,
            'user_name'=>$ordsub->receiver_name, 
            'user_phone'=>"+".$ordsub->country_code."".$ordsub->receiver_phone, 
            'remaining_price'=>$total_amount,
            'delivery_boy_name'=>$ordsub->boy_name,
            'delivery_boy_phone'=>"+".$ordsub->country_code."".$ordsub->boy_phone,
            'delivery_date'=>$ordsub->delivery_date,
            'time_slot'=>$ordsub->time_slot,
            'total_items'=>count($items),
            'is_subscription'=>1,
            'items'=>$data_items); 
        }
     }
        
        }
        else{
            $data[]=array('order_details'=>'no orders found');
        }
        
        
        
        
        
        
        
        
        return $data;     
    
    
    }      
    
     public function ordersfornextday(Request $request)
     {
         $date = date('Y-m-d');
         $day = 1;
         $next_date = date('Y-m-d', strtotime($date.' + '.$day.' days'));
         $dboy_id = $request->dboy_id;
    	 		   
        $orde =DB::table('orders')
             ->join('users', 'orders.user_id', '=','users.id')
             ->join('store', 'orders.store_id', '=', 'store.id')
             ->join('address', 'orders.address_id','=','address.address_id')
             ->join('delivery_boy', 'orders.dboy_id', '=','delivery_boy.dboy_id')
             ->select('address.receiver_name','address.receiver_phone','users.country_code','address.building_villa','address.street','orders.order_status','orders.cart_id','users.name', 'users.user_phone', 'orders.delivery_date', 'orders.total_price','orders.delivery_charge','orders.rem_price','orders.payment_status','orders.payment_method','delivery_boy.boy_name','delivery_boy.boy_phone','orders.time_slot', 'store.address as store_address', 'store.store_name','store.phone_number','store.lat as store_lat','store.lng as store_lng','address.lat as userlat', 'address.lng as userlng', 'delivery_boy.lat as dboy_lat', 'delivery_boy.lng as dboy_lng', 'address.receiver_name', 'address.receiver_phone', 'address.city','address.society','address.house_no','address.landmark','address.state','store.phone_number')
             ->where('orders.order_status','!=', 'completed')
             ->where('orders.order_status','!=', 'Completed')
             ->where('orders.store_id','!=',0)
             ->where('orders.is_subscription','=',0)
             ->where('orders.dboy_id',$dboy_id)
             ->whereDate('orders.delivery_date', $next_date)
             ->orderBy('orders.time_slot', 'ASC')
             ->get();
        $prodsd = $orde->unique('cart_id'); 
        
        
        $orde_sub = DB::table('orders')
        ->select('subscription_order.delivery_unique_code','address.receiver_name','address.receiver_phone','users.country_code','address.building_villa','address.street','subscription_order.order_status','subscription_order.id','subscription_order.store_order_id', 'subscription_order.cart_id', 'users.name', 'users.user_phone', 'subscription_order.delivery_date', 'orders.total_price', 'orders.delivery_charge', 'orders.rem_price', 'orders.payment_status', 'orders.payment_method', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'orders.time_slot', 'store.address as store_address', 'store.store_name', 'store.phone_number', 'store.lat as store_lat', 'store.lng as store_lng', 'address.lat as userlat', 'address.lng as userlng', 'delivery_boy.lat as dboy_lat', 'delivery_boy.lng as dboy_lng', 'address.receiver_name', 'address.receiver_phone', 'address.city', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'store.phone_number')
        ->join('users','orders.user_id','=','users.id')
        ->join('store','orders.store_id','=','store.id')
        ->join('subscription_order','orders.cart_id','=','subscription_order.cart_id')
        ->join('address','orders.address_id','=','address.address_id')
        ->join('delivery_boy','subscription_order.dboy_id','=','delivery_boy.dboy_id')
        ->where('subscription_order.order_status','!=','completed')
        ->where('subscription_order.order_status','!=','Completed')
        ->where('subscription_order.store_id','!=',0)
        ->where('orders.is_subscription','=',1)
        ->where('subscription_order.dboy_id','=',$dboy_id)
        ->whereDate('subscription_order.delivery_date','=',$next_date)
        ->groupBy('subscription_order.delivery_unique_code')
        ->orderBy('orders.time_slot','asc')
        ->get();
        
        
        // $prodsdsub = $orde_sub->unique('cart_id'); 
        $prodsdsub = $orde_sub;
        
        $ord = NULL;
        foreach($prodsd as $store)
        {
         $ord[] = $store; 
        }    
        
        $ord_sub = NULL;
        foreach($prodsdsub as $stores)
        {
         $ord_sub[] = $stores; 
        } 
       
     if($ord != NULL || $ord_sub != NULL){
    
    if($ord != NULL){     
      foreach($ord as $ords){
             $cart_id = $ords->cart_id;    
         $details  =   DB::table('store_orders')
    	               ->where('order_cart_id',$cart_id)
    	               ->where('store_approval',1)
    	               ->sum('store_orders.qty');
           $items  =   DB::table('store_orders')
    	               ->where('order_cart_id',$cart_id)
    	               ->where('store_approval',1)
    	               ->get();
    	    $data_items=array();        
    	    foreach($items as $item){
    	    $data_items[]=array(
                'store_order_id'=>$item->store_order_id,
                'product_name'=>$item->product_name,
                'varient_image'=>$item->varient_image,
                'quantity'=>$item->quantity,
                'unit'=>$item->unit,
                'varient_id'=>$item->varient_id,
                'qty'=>$item->qty,
                'price'=>number_format($item->price,2),
                'total_mrp'=>number_format($item->total_mrp,2),
                'order_cart_id'=>$item->order_cart_id,
                'order_date'=>$item->order_date,
                'store_approval'=>$item->store_approval,
                'store_id'=>$item->store_id,
                'description'=>$item->description,
                'tx_per'=>number_format($item->tx_per,2),
                'price_without_tax'=>number_format($item->price_without_tax,2),
                'tx_price'=>$item->tx_price,
                'tx_name'=>$item->tx_name,
                'type'=>$item->type
    	    );
    	  } 
    	  
        $total_amounts = DB::select("SELECT SUM(`price`) as total_amount FROM `store_orders` WHERE `order_cart_id`='$cart_id'");
        foreach($total_amounts as $totalamounts)
        {
        $total_amount=$totalamounts->total_amount;
        }
        
                 
        $data[]=array(
            'subsciption_id'=>0,
            'payment_method'=>$ords->payment_method,
            'payment_status'=>$ords->payment_status,
            'user_address'=>$ords->building_villa.','.$ords->street.','.$ords->society.','.$ords->city,
            'order_status'=>$ords->order_status,
            'store_name'=>$ords->store_name,
            'store_phone'=>$ords->phone_number, 
            'store_lat'=>$ords->store_lat, 
            'store_lng'=>$ords->store_lng, 
            'store_address'=>$ords->store_address, 
            'user_lat'=>$ords->userlat, 
            'user_lng'=>$ords->userlng, 
            'dboy_lat'=>$ords->dboy_lat, 
            'dboy_lng'=>$ords->dboy_lng, 
            'cart_id'=>$cart_id,
            'user_name'=>$ords->receiver_name, 
            'user_phone'=>"+".$ords->country_code."".$ords->receiver_phone, 
            'remaining_price'=>$total_amount,
            'delivery_boy_name'=>$ords->boy_name,
            'delivery_boy_phone'=>"+".$ords->country_code."".$ords->boy_phone,
            'delivery_date'=>$ords->delivery_date,
            'time_slot'=>$ords->time_slot,
            'is_subscription'=>0,
            'total_items'=>$details,
            'items'=>$data_items); 
        }
     }
        
       if($ord_sub != NULL){   
        //Subscription Order
        
        foreach($ord_sub as $ordsub){
             $cart_id = $ordsub->cart_id; 
             $delivery_unique_code=$ordsub->delivery_unique_code;
             $details  =   DB::table('store_orders')
    	               ->where('order_cart_id',$cart_id)
    	               ->where('store_approval',1)
    	               ->where('store_order_id',$ordsub->store_order_id)
    	               ->sum('store_orders.qty');
            //  $items  =   DB::table('store_orders')
    	       //        ->where('order_cart_id',$cart_id)
    	       //        ->where('store_order_id',$ordsub->store_order_id)
    	       //        ->where('store_approval',1)
    	       //        ->get(); 
    	  
    	   $items=DB::table('store_orders')
            ->select('*')
            ->join('subscription_order','store_orders.store_order_id','=','subscription_order.store_order_id')
            ->where('subscription_order.delivery_unique_code','=',$delivery_unique_code)
            ->where('subscription_order.order_status','!=','Pause')
            ->get();
    	  
    	  $data_items=array();             
    	  foreach($items as $item){
    	    $data_items[]=array(
                'store_order_id'=>$item->store_order_id,
                'product_name'=>$item->product_name,
                'varient_image'=>$item->varient_image,
                'quantity'=>$item->quantity,
                'unit'=>$item->unit,
                'varient_id'=>$item->varient_id,
                'qty'=>$item->qty,
                'price'=>number_format($item->price,2),
                'total_mrp'=>number_format($item->total_mrp,2),
                'order_cart_id'=>$item->order_cart_id,
                'order_date'=>$ordsub->delivery_date.""." ( ".$ordsub->time_slot." )",
                'store_approval'=>$item->store_approval,
                'store_id'=>$item->store_id,
                'description'=>$item->description,
                'tx_per'=>number_format($item->tx_per,2),
                'price_without_tax'=>number_format($item->price_without_tax,2),
                'tx_price'=>$item->tx_price,
                'tx_name'=>$item->tx_name,
                'type'=>$item->type
    	    );
    	  }
    	               
            $total_amounts = DB::select("SELECT SUM(`price`) as total_amount FROM `store_orders` WHERE `order_cart_id`='$cart_id' and store_order_id='$ordsub->store_order_id'");
            foreach($total_amounts as $totalamounts)
            {
            $total_amount=$totalamounts->total_amount;
            }

             
        $data[]=array(
            'subsciption_id'=>$ordsub->id,
            'delivery_unique_code'=>$ordsub->delivery_unique_code,
            'payment_method'=>$ordsub->payment_method,
            'payment_status'=>$ordsub->payment_status,
            'user_address'=>$ordsub->building_villa.','.$ordsub->street.','.$ordsub->society.','.$ordsub->city,
            'order_status'=>$ordsub->order_status,
            'store_name'=>$ordsub->store_name,
            'store_phone'=>$ordsub->phone_number, 
            'store_lat'=>$ordsub->store_lat, 
            'store_lng'=>$ordsub->store_lng, 
            'store_address'=>$ordsub->store_address, 
            'user_lat'=>$ordsub->userlat, 
            'user_lng'=>$ordsub->userlng, 
            'dboy_lat'=>$ordsub->dboy_lat, 
            'dboy_lng'=>$ordsub->dboy_lng, 
            'cart_id'=>$cart_id,
            'user_name'=>$ordsub->receiver_name, 
            'user_phone'=>"+".$ordsub->country_code."".$ordsub->receiver_phone,  
            'remaining_price'=>$total_amount,
            'delivery_boy_name'=>$ordsub->boy_name,
            'delivery_boy_phone'=>"+".$ordsub->country_code."".$ordsub->boy_phone,
            'delivery_date'=>$ordsub->delivery_date,
            'time_slot'=>$ordsub->time_slot,
            'is_subscription'=>1,
            'total_items'=>count($items),
            'items'=>$data_items); 
        }
       }
        
        
        }
        else{
            $data[]=array('order_details'=>'no orders found');
        }
        return $data;     
    }      
 
 
 
 
 
 
            
  public function delivery_out(Request $request)
    {
            // $cart_id= $request->cart_id;
            $subsciption_ids=$request->data;
            
            $j=1;
            $sub_count=count($subsciption_ids);

            for($kj=0;$kj<count($subsciption_ids);$kj++)
            {
            
              $cart_id=trim($subsciption_ids[$kj]['cart_id']); 
              $subsciption_id=trim($subsciption_ids[$kj]['subsciption_id']);
              $delivery_unique_code=trim($subsciption_ids[$kj]['delivery_unique_code']);
              
              $current_dboy_lat=trim($subsciption_ids[$kj]['dboy_lat']);
              $current_dboy_lng=trim($subsciption_ids[$kj]['dboy_lng']);
             
        
        
            // $sub_order=explode(',',$subsciption_ids);
            // $j=1;
            // $sub_count=count($sub_order);
            // for($i=0;$i<count($sub_order);$i++)
            // {
              //$subsciption_id=trim($sub_order[$i]);
               
            //   $subscription_details = DB::table('subscription_order')
            //     ->select('*')
            //     ->where('id',$subsciption_id)
            //     ->first();
                //$cart_id=$subscription_details->cart_id;
                
                $order_subscription = DB::table('orders')
                ->select('*')
                ->where('cart_id',$cart_id)
                ->orderBy('order_id', 'desc')
                ->first();
                $is_subscription=$order_subscription->is_subscription;
      
                if($is_subscription == 1)
                {
                $ord = DB::table('subscription_order')
                ->where('cart_id',$cart_id)
                ->where('id',$subsciption_id)
                ->first();   
                } else
                {
                $ord = DB::table('orders')
                ->where('cart_id',$cart_id)
                ->first();
                }
                
                $store_id = $ord->store_id;
                $delivery_dates = $ord->delivery_date;
                $getd = DB::table('store')
                ->where('id', $store_id)
                ->first();
                
                $store_n =$getd->store_name;
                $store_email = $getd->email;
                $store_phone = $getd->phone_number;
                $getdboy = DB::table('delivery_boy')
                ->where('dboy_id', $ord->dboy_id)
                ->first();
                
                $dboy_name =  $getdboy->boy_name;    
                $user_id=$ord->user_id;    
        
                $subscription_ordersss = DB::table('subscription_order')
                ->where('id',$subsciption_id)
                ->first();
                $store_order_id=$subscription_ordersss->store_order_id;
                $var= DB::table('store_orders')
                ->where('order_cart_id', $cart_id)
                ->where('store_order_id',$store_order_id)
                ->get();
                $price2=0;
                $ph = DB::table('users')
                ->select('user_phone','wallet','name')
                ->where('id',$ord->user_id)
                ->first();
                $user_phone = $ph->user_phone; 
                $user_name = $ph->name;
                foreach ($var as $h){
                $varient_id = $h->varient_id;
                $p = DB::table('store_orders')
                ->where('varient_id',$varient_id)
                ->where('store_id',$store_id)
                ->where('order_cart_id',$cart_id)
                ->first();
                $price = $p->price;   
                $order_qty = $h->qty;
                $price2+= $p->price;
                $unit[] = $p->unit;
                $qty[]= $p->quantity;
                $p_name[] = $p->product_name."(".$p->quantity.$p->unit.")*".$order_qty;
                $prod_name = implode(',',$p_name);
                }
                $currency = DB::table('currency')
                ->first();
                $apppp = DB::table('tbl_web_setting')
                ->first();          
       
       
                $status = 'Out_For_Delivery';
                $out_of_delivery_datetime=date('Y-m-d H:i:s');      
                if($is_subscription == 1)
                {
                $update= DB::table('subscription_order')
                //->where('cart_id',$cart_id)
               // ->where('id',$subsciption_id)
                ->where('delivery_unique_code',$delivery_unique_code) 
                ->where('order_status','Confirmed') 
                ->update([
                'order_status'=>$status,
                'out_of_delivery_datetime'=>$out_of_delivery_datetime,
                'current_dboy_lat'=>$current_dboy_lat,
                'current_dboy_lng'=>$current_dboy_lng]);   
                }else
                {
                $update= DB::table('orders')
                ->where('cart_id',$cart_id)
                ->update([
                'order_status'=>$status,
                'out_of_delivery_datetime'=>$out_of_delivery_datetime]);
                } 
       
                $ord = DB::table('orders')
                ->where('cart_id',$cart_id)
                ->first();
            
                if($update){
                    
                $sms = DB::table('notificationby')
                ->select('sms','app')
                ->where('user_id',$ord->user_id)
                ->first();
                $sms_status = $sms->sms;
                $sms_api_key=  DB::table('msg91')
                ->select('api_key', 'sender_id')
                ->first();
                $api_key = $sms_api_key->api_key;
                $sender_id = $sms_api_key->sender_id;
                if($sms_status == 1){
                //$successmsg = $this->delout($cart_id, $prod_name, $price2,$currency,$ord,$user_phone,$delivery_unique_code);
                }
                
                //////send app notification////
                if($sms->app == 1){
                if($ord->payment_method=="COD" || $ord->payment_method=="cod"){
                //$successmsginapp = $this->deloutinapp($cart_id, $prod_name, $price2,$currency,$ord,$user_phone,$user_id,$store_n,$store_n,$delivery_unique_code);
                }
                else{
                //$successmsginapp = $this->deloutinappcard($cart_id, $prod_name, $price2,$currency,$ord,$user_phone,$user_id,$store_n,$store_n,$delivery_unique_code);
                }
                }
                
                /////send mail
                $email = DB::table('notificationby')
                ->select('email')
                ->where('user_id',$ord->user_id)
                ->first();
                $email_status = $email->email;
                
                $rem_price = $ord->rem_price;
                if($email_status == 1){
                if($ord->payment_method=="COD" || $ord->payment_method=="cod"){
                $q = DB::table('users')
                ->select('email','name')
                ->where('id',$ord->user_id)
                ->first();
                $user_email = $q->email;   
                $user_name = $q->name;
                
                $subscription_ordersss = DB::table('subscription_order')
                ->where('id',$subsciption_id)
                ->first();
                $store_order_id=$subscription_ordersss->store_order_id;
                //$successmail = $this->coddeloutMail($cart_id, $prod_name, $price2,$user_email, $user_name,$rem_price,$store_order_id,$delivery_unique_code);
                }
                else{
                $q = DB::table('users')
                ->select('email','name')
                ->where('id',$ord->user_id)
                ->first();
                $user_email = $q->email;   
                $user_name = $q->name;
                $subscription_ordersss = DB::table('subscription_order')
                ->where('id',$subsciption_id)
                ->first();
                $store_order_id=$subscription_ordersss->store_order_id;
                //$successmail = $this->deloutMail($cart_id, $prod_name, $price2,$user_email, $user_name,$rem_price,$store_order_id,$delivery_unique_code);
                }
               
                    
                if($getd){
                $subscription_ordersss = DB::table('subscription_order')
                ->where('id',$subsciption_id)
                ->first();
                $store_order_id=$subscription_ordersss->store_order_id;        
                    
                //$successmailstore = $this->coddeloutMailstore($cart_id, $prod_name, $price2, $user_email, $user_name, $rem_price,$store_n, $store_email,$store_order_id,$delivery_unique_code);
                //$successmsginapp = $this->deloutinappstore($cart_id, $prod_name, $price2,$currency,$ord,$user_phone,$user_id,$store_id,$store_n);
                //$successmsgstore = $this->deloutstore($cart_id, $prod_name, $price2,$currency,$ord,$user_phone,$dboy_name, $store_n,$store_phone,$store_order_id,$subsciption_id,$delivery_unique_code);
                }
                
                $admin = DB::table('admin')
                ->first();
                $admin_email = $admin->email;
                $admin_name = $admin->name;
                //$successmailadmin = $this->coddeloutMailadmin($cart_id, $prod_name, $price2, $user_email, $user_name, $rem_price,$admin_name,$admin_email);
                } 
               
                $cart_status=DB::table('cart_status')
                ->where('cart_id',$cart_id)
                ->first();
                if($cart_status){             
                $cart_status=DB::table('cart_status')
                ->where('cart_id',$cart_id)
                ->update(['out_for_delivery'=>Carbon::now()]);
                }
            
            if($j == $sub_count){
            $message = array('status'=>'1', 'message'=>'out for delivery');
            return $message;
            }
            }          
            else{
            if($j == $sub_count){   
            $message = array('status'=>'0', 'message'=>'something went wrong');
            return $message;
            }
            }
        $j++;    
       
        }    
          
     
              
    }

    
    public function delivery_completed(Request $request)
    {
       $cart_id= $request->cart_id;
       $subsciption_id=$request->subsciption_id;
       $delivery_unique_code=$request->delivery_unique_code;

       
        $order_subscription = DB::table('orders')
        ->select('*')
        ->where('cart_id',$cart_id)
        ->orderBy('order_id', 'desc')
        ->first();
        $is_subscription=$order_subscription->is_subscription;       
        
        $currency = DB::table('currency')
            ->first();
		$date = date('d-m-Y');
		
        if($is_subscription == 1)
        {
        $ord = DB::table('subscription_order')
        ->where('cart_id',$cart_id)
        ->where('id',$subsciption_id)
        ->first();   
        }else
        {
        $ord = DB::table('orders')
        ->where('cart_id',$cart_id)
        ->first();
        }
      
      
      
            $q = DB::table('users')
                              ->select('email','name')
                              ->where('id',$ord->user_id)
                              ->first();
         $user_email = $q->email;             
        $user_name =$q->name;
		$store_id=$ord->store_id;
		 $getd = DB::table('store')
             ->where('id', $store_id)
             ->first();
             
        $store_n =$getd->store_name;
        $store_email = $getd->email;
        $store_phone=$getd->phone_number;
        $getdboy = DB::table('delivery_boy')
             ->where('dboy_id', $ord->dboy_id)
             ->first();
             
        $dboy_name =  $getdboy->boy_name; 
          $user_id = $ord->user_id;  
		  
        if ($request->hasFile('user_signature')) {
            $user_signature = $request->user_signature;
            $fileName = $user_signature->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);
           

           if($this->storage_space != "same_server"){
                $category_image_name = $user_signature->getClientOriginalName();
                $user_signature = $request->file('user_signature');
                $filePath = '/signature/'.$category_image_name;
                Storage::disk($this->storage_space)->put($filePath, fopen($request->file('user_signature'), 'r+'), 'public');
            }
            else{
           
            $user_signature->move('images/users/'.$date.'/', $fileName);
            $filePath = '/images/users/'.$date.'/'.$fileName;
        
            }


        } else {
            $filePath = 'images/';
            $filePath = 'N/A';
        }
    
        $subscription_ordersss = DB::table('subscription_order')
        ->where('id',$subsciption_id)
        ->first();
        $store_order_id=$subscription_ordersss->store_order_id;
          
       $var= DB::table('store_orders')
           ->where('order_cart_id', $cart_id)
           ->where('store_order_id',$store_order_id)
           ->get();
        $price2=0;
        $ph = DB::table('users')
                  ->select('user_phone','wallet','name')
                  ->where('id',$ord->user_id)
                  ->first();
        $user_phone = $ph->user_phone;   
        $user_name = $ph->name;
        foreach ($var as $h){
        $varient_id = $h->varient_id;
       $p = DB::table('store_orders')
           ->where('varient_id',$varient_id)
           ->where('store_id',$store_id)
           ->where('order_cart_id',$cart_id)
           ->first();
        $price = $p->price;   
        $order_qty = $h->qty;
        $price2+=  $p->price;
        $unit[] = $p->unit;
        $qty[]= $p->quantity;
        $p_name[] = $p->product_name."(".$p->quantity.$p->unit.")*".$order_qty;
        $prod_name = implode(',',$p_name);
        }
         $apppp = DB::table('tbl_web_setting')
                  ->first();  
       $status = 'Completed';
       
       $delivery_boy = DB::table('delivery_boy')
                     ->where('dboy_id',$ord->dboy_id)
                     ->first();
       
       if($delivery_boy->added_by == 'admin'){
        $incentive = DB::table('admin_driver_incentive')
                       ->first();
                if($incentive){
                    $in_am =$incentive->incentive;
                }else{
                    $in_am =0;
                }       
                       
       }else{
         $incentive = DB::table('store_driver_incentive')
                      ->where('store_id',$ord->store_id)
                       ->first();
                       
                 if($incentive){
                    $in_am =$incentive->incentive;
                }else{
                    $in_am =0;
                }        
       }
              $dateet=date('Y-m-d');  
        
        $complete_delivery_datetime=date('Y-m-d H:i:s');      
        if($is_subscription == 1)
          {
              $update= DB::table('subscription_order')
              //->where('cart_id',$cart_id)
              //->where('id',$subsciption_id)
              ->where('delivery_unique_code',$delivery_unique_code)
              ->where('order_status','Out_For_Delivery')
              ->update([
                  'order_status'=>$status,
                  'user_signature'=>$filePath,
                  'dboy_incentive'=>$in_am,
                  'delivery_date'=>$dateet,
                  'complete_delivery_datetime'=>$complete_delivery_datetime]);
                   
          }else
          
          {
              $update= DB::table('orders')
              ->where('cart_id',$cart_id)
              ->update([
                  'order_status'=>$status,
                  'user_signature'=>$filePath,
                  'dboy_incentive'=>$in_am,
                  'delivery_date'=>$dateet,
                  'complete_delivery_datetime'=>$complete_delivery_datetime]);
                
          }
              

        $ord = DB::table('orders')
        ->where('cart_id',$cart_id)
        ->first();      
              
              
        if($update){
            
            $check = DB::table('driver_incentive')
                    ->where('dboy_id', $ord->dboy_id)
                    ->first();
                    
            if($check){
                $newin = $in_am + $check->earned_till_now;
                $inst = DB::table('driver_incentive')
                    ->where('dboy_id', $ord->dboy_id)
                    ->update(['earned_till_now'=>$newin, 'remaining'=>$newin-$check->paid_till_now]);
            }else{
                $inst =  DB::table('driver_incentive')
                    ->insert(['earned_till_now'=>$in_am, 'remaining'=>$in_am,'dboy_id'=>$ord->dboy_id,'paid_till_now'=>0]);
            }
                    
            $sms = DB::table('notificationby')
                       ->select('sms','app')
                       ->where('user_id',$ord->user_id)
                       ->first();
            $sms_status = $sms->sms;
            $sms_api_key=  DB::table('msg91')
    	              ->select('api_key', 'sender_id')
                      ->first();
            $api_key = $sms_api_key->api_key;
            $sender_id = $sms_api_key->sender_id;
                if($sms_status == 1){
                    //$successmsg = $this->delcomsms($cart_id, $prod_name, $price2,$currency,$user_phone,$delivery_unique_code); 
                     
                   }
                ////send notification to app///
                if($sms->app == 1){
                  
                        
                 //$successmsginapp = $this->delcominapp($cart_id, $prod_name, $price2,$currency,$ord,$user_phone,$user_id,$delivery_unique_code);
              
                }   
        
   
              
            /////send mail
            $email = DB::table('notificationby')
                   ->select('email')
                   ->where('user_id',$ord->user_id)
                   ->first();
            $email_status = $email->email;  
            if($email_status == 1){
                
                    $subscription_ordersss = DB::table('subscription_order')
                    ->where('id',$subsciption_id)
                    ->first();
                    $store_order_id=$subscription_ordersss->store_order_id; 
                
                    //$successmail = $this->delcomMail($cart_id, $prod_name, $price2,$user_email,$user_name,$store_order_id,$delivery_unique_code); 
               }
               
               
			  ////rewards earned////
           $checkre =DB::table('reward_points')
                    ->where('min_cart_value','<=',$ord->total_price)
                    ->orderBy('min_cart_value','desc')
                    ->first();
            if($checkre){       
           $reward_point1 = $checkre->reward_point;
            $datee=date('Y-m-d');
     $checkmem = DB::table('users')
               ->where('id',$user_id)
               ->whereDate('mem_plan_expiry','>=',$datee)
               ->first();
    if($checkmem){           
           $plan = DB::table('membership_plan')
                 ->where('plan_id',$checkmem->membership)
                 ->first();
           $reward_point = $reward_point1 * $plan->reward;      
            
    }else{
        $reward_point = $reward_point1;
    }
           $inreward = DB::table('users')
                     ->where('id',$user_id)
                     ->update(['rewards'=>$reward_point]);
           
           $cartreward = DB::table('cart_rewards')
                     ->insert(['cart_id'=>$cart_id, 'rewards'=>$reward_point, 'user_id'=>$user_id]);
            }
            

                if($getd){
                $subscription_ordersss = DB::table('subscription_order')
                ->where('id',$subsciption_id)
                ->first();
                $store_order_id=$subscription_ordersss->store_order_id;
                
                // $successmailstore = $this->delcomMailstore($cart_id, $prod_name, $price2,$user_email, $user_name,$dboy_name,$store_n,$store_email,$store_order_id,$delivery_unique_code);
                // $successmsginappstore = $this->delcominappstore($cart_id, $prod_name, $price2,$currency,$ord,$user_phone,$user_id,$store_id);
                // //$successmsgstore = $this->delcomsmsstore($cart_id, $prod_name, $price2,$currency,$user_phone,$dboy_name,$store_n,$store_phone,$store_order_id,$subsciption_id,$delivery_unique_code);
                }
                
                        if($email_status == 1){  
                        $admin = DB::table('admin')
                        ->first();
                        $admin_email = $admin->email;
                        $admin_name = $admin->name;
                        //$successmailadmin = $this->delcomMailadmin($cart_id, $prod_name, $price2,$user_email, $user_name,$dboy_name,$store_n,$admin_email, $admin_name);
                        }
             $cart_status=DB::table('cart_status')
                         ->where('cart_id',$cart_id)
                         ->first();
            if($cart_status){             
             $cart_status=DB::table('cart_status')
                         ->where('cart_id',$cart_id)
                        ->update(['completed'=>Carbon::now()]);
            }
            
            
            
        // Insert wallet data 
        
        $created_date=date('Y-m-d h:i:s');
        $date=date('Y-m-d');
        $wallet_status="Done";
        $user_id=$order_subscription->user_id;
        
        // $price_amount= DB::table('store_orders')
        // ->select(DB::raw("'SUM'(price) as amount"))
        // ->where('order_cart_id','=',$order_subscription->cart_id)
        // ->first();
        
         $order_subscriptions = DB::table('subscription_order')
        ->where('cart_id',$cart_id)
        ->where('id',$subsciption_id)
        ->first(); 
        
        
        
        $price_amount = DB::table('store_orders')
        ->where('store_order_id', '=', $order_subscriptions->store_order_id)
        ->sum('price');

        $wallet_amount= DB::table('users')
        ->select('wallet')
        ->where('id','=',$order_subscription->user_id)
        ->first();
        
        $amount=$price_amount;

        $delivery_id_wise_price=DB::table('subscription_order')
        ->join('store_orders','subscription_order.store_order_id','=','store_orders.store_order_id')
        ->where('delivery_unique_code','=',$delivery_unique_code)
        ->where('order_status','=','Completed')
        ->sum('store_orders.price');
        
        $wallet_amt = $wallet_amount->wallet - $delivery_id_wise_price;
        
        $delivery_id_list=DB::table('subscription_order')
        ->join('store_orders','subscription_order.store_order_id','=','store_orders.store_order_id')
        ->where('delivery_unique_code','=',$delivery_unique_code)
        ->where('order_status','=','Completed')
        ->get(); 
        
        
        
        foreach($delivery_id_list as $deliveryidlist){
            
        
        $insert = DB::table('wallet_payment_history')
                ->insertGetId([
                        'user_id'=>$deliveryidlist->user_id,
                        'store_id'=>$deliveryidlist->store_id,
                        'cart_id'=>$deliveryidlist->cart_id,
                        'wallet_status'=>$wallet_status,
                        'amount'=>$deliveryidlist->price,
                        'date'=>$date,
                        'time_slot'=>$deliveryidlist->time_slot,
                        'created_date'=>$created_date,
                        'store_order_id'=>$deliveryidlist->store_order_id,
                        'delivery_unique_code'=>$delivery_unique_code,
                        ]);
        
        }                
        
           
        $cart_details=DB::table('subscription_order')
        ->select('orders.si_order')
        ->join('orders','subscription_order.cart_id','=','orders.cart_id')
        ->where('subscription_order.delivery_unique_code','=',$delivery_unique_code)
        ->first();
        
         $si_order=$cart_details->si_order;
         
        if($si_order == 'no'){
            
        $update_user_wallet=DB::table('users')
        ->where('id',$user_id)
        ->update(['wallet'=>round($wallet_amt,2)]);                
        
        }   
            
            
       $orders_details = DB::table('subscription_order')
        ->where('delivery_unique_code', $delivery_unique_code)
        ->first();
        
        $dboy_lat=$orders_details->current_dboy_lat;
        $dboy_lng=$orders_details->current_dboy_lng;
        
        $orderss_details = DB::table('orders')
        ->where('cart_id', $cart_id)
        ->first();
         $address_id=$orderss_details->address_id;
         $address_details = DB::table('address')
        ->where('address_id', $address_id)
        ->first();
        $user_lat=$address_details->lat;
        $user_lng=$address_details->lng;
        
        $lat1=$user_lat; 
        $lon1=$user_lng;
        
        $lat2=$dboy_lat; 
        $lon2=$dboy_lng; 
        
        $pi80 = M_PI / 180; 
        $lat1 *= $pi80; 
        $lon1 *= $pi80; 
        $lat2 *= $pi80; 
        $lon2 *= $pi80; 
        $r = 6372.797; // mean radius of Earth in km 
        $dlat = $lat2 - $lat1; 
        $dlon = $lon2 - $lon1; 
        $a = sin($dlat / 2) * sin($dlat / 2) + cos($lat1) * cos($lat2) * sin($dlon / 2) * sin($dlon / 2); 
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a)); 
        $km =round( $r * $c,2); 
         
        $area_km=$km." KM";    
        
        $to_time = strtotime($orders_details->out_of_delivery_datetime);
        $from_time = strtotime($orders_details->complete_delivery_datetime);
        $total_min=round(abs($to_time - $from_time) / 60). " Min";
        
        
    // End OF order Add wallet amount
        
     
    $user_data=DB::table('users')
    ->select('*')
    ->where('id','=',$ord->user_id)
    ->get();
    
    if(count($user_data) == 1)
    {
     
        $order_list = DB::table('orders')
        ->select('*')
        ->where('user_id','=',$ord->user_id)
        ->orderBy('order_id','asc')
        ->first(); 
        
        $total_amt=$order_list->total_products_mrp - $order_list->coupon_discount;
        $total_delivery=$order_list->total_delivery;
        $cart_id=$order_list->cart_id;
        $user_id=$order_list->user_id;
        $order_date=$order_list->order_date;
        
        if($total_amt >= 100 && $total_delivery >= 4)
        {
            
             
            if($total_amt > 250)
            {
            $total_amt_dis = 50;
            } else
            {
            $total_amt_dis = round($total_amt * 20 / 100,2); 
            }
            
            $datetoday=date('Y-m-d');
            $subscriptionorder = DB::table('subscription_order')
            ->select('*')
            ->where('cart_id','=',$cart_id)
            ->where('order_status','!=','Pause')
            ->orderBy('delivery_date','desc')
            ->first();
            
            $delivery_date=$subscriptionorder->delivery_date;
            $order_status=$subscriptionorder->order_status;
            
            
            if( $order_date > '2023-01-10')
            {
            

            if($delivery_date  == $datetoday &&  $order_status == 'Completed')
            {
                $user_datas=DB::table('users')
                ->select('*')
                ->where('id','=',$user_id)
                ->first();
                
                // $wallet_amt=$user_datas->wallet + $total_amt_dis;
                // $update_wallet = DB::table('users')
                // ->where('id', $user_id)
                // ->update([
                // 'wallet'=>$wallet_amt
                // ]);
                 
            }
            
            }    
        
            
        }
     
    }
    
    
    
    // Wallet amount added
    
    //AED 50 to 99 - give 10% cash back
    //AED 100 to 199 - give 12% cash back
    //AED 200 to 250 - give 15% cash back
    //AED 250 to 299 - give 18% cash back
    //Above 300 - give 20% cash back
    
    
    $delivery_unique_code=$request->delivery_unique_code;
    
     $orders_detailss = DB::table('subscription_order')
        ->where('subscription_order.delivery_unique_code', $delivery_unique_code)
        ->groupBy('subscription_order.cart_id')
        ->get();
    
    $total_products_dis_amt=0;
    foreach($orders_detailss as $ordersdetails)
    {
       $cart_id=$ordersdetails->cart_id;
       
       $orders_det = DB::table('subscription_order')
        ->where('subscription_order.cart_id', $cart_id)
        ->orderBy('subscription_order.delivery_date','DESC')
        ->first();
        
        $orders_dett = DB::table('orders')
        ->where('orders.cart_id', $cart_id)
        ->first();
        
       $order_date=$orders_dett->order_date;
       $order_dates=str_replace("-","",$order_date);
        
        
       if($order_dates >= 20230501 &&  $order_dates <= 20230531){
          
       $today_date=date('Y-m-d');
       if($orders_det->delivery_date == $today_date)
       {
      
        
       $orders_det_s = DB::table('subscription_order')
        ->where('subscription_order.cart_id', $cart_id)
        ->where('subscription_order.order_status', 'Cancelled')
        ->get();    
        $prices=0;
        foreach($orders_det_s as $ordersdets)
        {
         
         $store_order_id=$ordersdets->store_order_id;
         $store_orders_s = DB::table('store_orders')
        ->where('store_orders.store_order_id', $store_order_id)
        ->first();  
        
        $prices=$prices + $store_orders_s->price;
        }
          
       $total_products_mrp1=($orders_dett->total_products_mrp-$prices);
       $total_products_mrp=($total_products_mrp1-$orders_dett->coupon_discount);
       if($total_products_mrp >= 50 ) {

        // 10 % discount
        if($total_products_mrp >= 50 && $total_products_mrp <= 99)
        {
          $total_products_dis_amt=$total_products_mrp*10/100;  
        }
        
        // 12 % discount
        if($total_products_mrp >= 100 && $total_products_mrp <= 199)
        {
         $total_products_dis_amt=$total_products_mrp*12/100;     
        }
        
        // 15 % discount
        if($total_products_mrp >= 200 && $total_products_mrp <= 250)
        {
         $total_products_dis_amt=$total_products_mrp*15/100;        
        }
        
        // 18 % discount
        if($total_products_mrp >= 250 && $total_products_mrp <= 299)
        {
         $total_products_dis_amt=$total_products_mrp*18/100;        
        }
        
        // 20 % discount
        if($total_products_mrp >= 300)
        {
         $total_products_dis_amt=$total_products_mrp*20/100;        
        }
        
        if($total_products_dis_amt <= 50)
        {
        $total_products_dis_amt=$total_products_dis_amt;
        }else
        {
        $total_products_dis_amt=50;
        }
       
       }
       
       }
       
      //Update Walllet amount check only five records & discount amount added
      
      if($total_products_dis_amt > 0)
        {
          
        $orders_lists = DB::table('orders')
        ->where('orders.user_id', $user_id)
        ->where('orders.aft_com_order_dis', 1)
        ->get();
            
            
        if(count($orders_lists) <= 5 )
        {
        $user_id=$ordersdetails->user_id;
        $user_datas=DB::table('users')
        ->select('*')
        ->where('id','=',$user_id)
        ->first();
        
        $wallet_amt=$user_datas->wallet + $total_products_dis_amt;
        $update_wallet = DB::table('users')
        ->where('id', $user_id)
        ->update([
        'wallet'=>$wallet_amt
        ]);
        
        $order_updates = DB::table('orders')
        ->where('cart_id', $cart_id)
        ->update([
        'aft_com_order_dis'=>1
        ]);
        
        }
        
        }
        
       
      }
    
    }
    
    
    
    
   
     


    	   $message = array('status'=>'1', 'message'=>'Delivery Completed','distance'=>$area_km,'timeinmin'=>$total_min);
        	return $message;
    	          }          
            else{
             $message = array('status'=>'0', 'message'=>'something went wrong');
        	return $message;
       }       
              
    }


   public function completeorderlist(Request $request)
    {  

         $date = $request->from_date;
	     $dboy_id = $request->dboy_id;
         $payment_method = $request->payment_method;
         $to_date = $request->to_date;
         $next_date = date('Y-m-d', strtotime($date));
         $next_date2 = date('Y-m-d', strtotime($to_date));
         $title = $payment_method." orders of ".$next_date.' - '.$next_date2;
        if($payment_method == "COD"){       
        $ord =DB::table('orders')
             ->join('users', 'orders.user_id', '=','users.id')
             ->join('address', 'orders.address_id', '=','address.address_id')
             ->join('store', 'orders.store_id','=','store.id')
			->join('delivery_boy', 'orders.dboy_id','=','delivery_boy.dboy_id')
			 ->select('orders.order_status','orders.cart_id','users.name', 'users.user_phone', 'orders.delivery_date', 'orders.total_price','orders.delivery_charge','orders.rem_price','orders.payment_status','delivery_boy.boy_name','delivery_boy.boy_phone','orders.time_slot', 'store.address as store_address', 'store.store_name','store.phone_number','store.lat as store_lat','store.lng as store_lng','address.lat as userlat', 'address.lng as userlng', 'delivery_boy.lat as dboy_lat', 'delivery_boy.lng as dboy_lng', 'address.receiver_name', 'address.receiver_phone', 'address.city','address.society','address.house_no','address.landmark','address.state')
             ->where('orders.delivery_date','>=', $next_date)
            ->where('orders.delivery_date','<', $next_date2)
             ->where('orders.dboy_id',$dboy_id)
              ->where('orders.order_status','completed')
             ->where('payment_method', $payment_method)
             ->where('payment_status', '!=',"failed")
             ->get();
        }
        elseif($payment_method == "wallet"){
            $ord =DB::table('orders')
             ->join('users', 'orders.user_id', '=','users.id')
             ->join('address', 'orders.address_id', '=','address.address_id')
             ->join('store', 'orders.store_id','=','store.id')
			->join('delivery_boy', 'orders.dboy_id','=','delivery_boy.dboy_id')
			 ->select('orders.order_status','orders.cart_id','users.name', 'users.user_phone', 'orders.delivery_date', 'orders.total_price','orders.delivery_charge','orders.rem_price','orders.payment_status','delivery_boy.boy_name','delivery_boy.boy_phone','orders.time_slot', 'store.address as store_address', 'store.store_name','store.phone_number','store.lat as store_lat','store.lng as store_lng','address.lat as userlat', 'address.lng as userlng', 'delivery_boy.lat as dboy_lat', 'delivery_boy.lng as dboy_lng', 'address.receiver_name', 'address.receiver_phone', 'address.city','address.society','address.house_no','address.landmark','address.state')
             ->where('orders.delivery_date','>=', $next_date)
            ->where('orders.delivery_date','<', $next_date2)
             ->where('orders.dboy_id',$dboy_id)
               ->where('orders.order_status','completed')
              ->where('payment_method','wallet')
             ->where('payment_status', '!=',"failed")
             ->get();
        }
         elseif($payment_method == "online"){
            $ord =DB::table('orders')
             ->join('users', 'orders.user_id', '=','users.id')
             ->join('address', 'orders.address_id', '=','address.address_id')
             ->join('store', 'orders.store_id','=','store.id')
			->join('delivery_boy', 'orders.dboy_id','=','delivery_boy.dboy_id')
			 ->select('orders.order_status','orders.cart_id','users.name', 'users.user_phone', 'orders.delivery_date', 'orders.total_price','orders.delivery_charge','orders.rem_price','orders.payment_status','delivery_boy.boy_name','delivery_boy.boy_phone','orders.time_slot', 'store.address as store_address', 'store.store_name','store.phone_number','store.lat as store_lat','store.lng as store_lng','address.lat as userlat', 'address.lng as userlng', 'delivery_boy.lat as dboy_lat', 'delivery_boy.lng as dboy_lng', 'address.receiver_name', 'address.receiver_phone', 'address.city','address.society','address.house_no','address.landmark','address.state')
            ->where('orders.delivery_date','>=', $next_date)
            ->where('orders.delivery_date','<', $next_date2)
             ->where('orders.dboy_id',$dboy_id)
               ->where('orders.order_status','completed')
              ->where('payment_method','!=','COD')
              ->where('payment_method','!=','wallet')
              ->where('payment_method','!=',NULL)
             ->where('payment_status', '!=',"failed")
             ->get();
        }
        else{
            $ord =DB::table('orders')
             ->join('users', 'orders.user_id', '=','users.id')
             ->join('address', 'orders.address_id', '=','address.address_id')
             ->join('store', 'orders.store_id','=','store.id')
			->join('delivery_boy', 'orders.dboy_id','=','delivery_boy.dboy_id')
			 ->select('orders.order_status','orders.cart_id','users.name', 'users.user_phone', 'orders.delivery_date', 'orders.total_price','orders.delivery_charge','orders.rem_price','orders.payment_status','delivery_boy.boy_name','delivery_boy.boy_phone','orders.time_slot', 'store.address as store_address', 'store.store_name','store.phone_number','store.lat as store_lat','store.lng as store_lng','address.lat as userlat', 'address.lng as userlng', 'delivery_boy.lat as dboy_lat', 'delivery_boy.lng as dboy_lng', 'address.receiver_name', 'address.receiver_phone', 'address.city','address.society','address.house_no','address.landmark','address.state')
            ->where('orders.delivery_date','>=', $next_date)
            ->where('orders.delivery_date','<', $next_date2)
             ->where('orders.dboy_id',$dboy_id)
              ->where('orders.order_status','completed')
             ->where('payment_status', '!=',"failed")
             ->get();
        }
         if(count($ord)>0){
      foreach($ord as $ords){
             $cart_id = $ords->cart_id;    
         $details  =   DB::table('store_orders')
    	               ->where('order_cart_id',$cart_id)
    	               ->where('store_approval',1)
    	               ->sum('store_orders.qty');
        
        $data[]=array('user_address'=>$ords->house_no.','.$ords->society.','.$ords->city.','.$ords->landmark.','.$ords->state ,'order_status'=>$ords->order_status,'store_name'=>$ords->store_name, 'store_lat'=>$ords->store_lat, 'store_lng'=>$ords->store_lng, 'store_address'=>$ords->store_address, 'user_lat'=>$ords->userlat, 'user_lng'=>$ords->userlng, 'dboy_lat'=>$ords->dboy_lat, 'dboy_lng'=>$ords->dboy_lng, 'cart_id'=>$cart_id,'user_name'=>$ords->name, 'user_phone'=>$ords->user_phone, 'remaining_price'=>$ords->rem_price,'delivery_boy_name'=>$ords->boy_name,'delivery_boy_phone'=>$ords->boy_phone,'delivery_date'=>$ords->delivery_date,'time_slot'=>$ords->time_slot,'order_details'=>$details, 'title'=> $title); 
        }
        }
        else{
            $data[]=array('order_details'=>'no orders found');
        }
        return $data;     
        
        
    }















  public function delivery_outsms(Request $request)
    {
            $subsciption_ids=$request->data;
            $unique_arr = array_unique( array_column( $subsciption_ids , 'cart_id' ) );
            $arr_countss=array_intersect_key( $subsciption_ids, $unique_arr );
            $arr_countsss=array_merge($arr_countss);
            for($kj=0;$kj<count($arr_countsss);$kj++)
            {
            
              $cart_id=trim($arr_countsss[$kj]['cart_id']);
              $subsciption_id=trim($arr_countsss[$kj]['subsciption_id']);
              
                
                $subscription_ordersss = DB::table('subscription_order')
                ->where('id',$subsciption_id)
                ->first();
                
                $ordersss = DB::table('orders')
                ->where('cart_id',$cart_id)
                ->first();
               
                $user_id=$ordersss->user_id;
                $sms = DB::table('notificationby')
                ->select('sms','app')
                ->where('user_id',$user_id)
                ->first();
                $sms_status = $sms->sms;
                $sms_api_key=  DB::table('msg91')
                ->select('api_key', 'sender_id')
                ->first();
                $api_key = $sms_api_key->api_key;
                $sender_id = $sms_api_key->sender_id;
                
                $ord = DB::table('orders')
                ->where('cart_id',$cart_id)
                ->first();
                
                $store_id=$ord->store_id;
                
                $currency = DB::table('currency')
                ->first();
                
                $ph = DB::table('users')
                ->select('user_phone','wallet','name')
                ->where('id',$user_id)
                ->first();
                $user_phone = $ph->user_phone;
                 
                $getdboy = DB::table('delivery_boy')
                ->where('dboy_id', $subscription_ordersss->dboy_id)
                ->first();
                
                $dboy_name =  $getdboy->boy_name;    
                $user_id=$ord->user_id;
                
                $getd = DB::table('store')
                ->where('id', $store_id)
                ->first();
                
                $store_n =$getd->store_name;
                $store_email = $getd->email;
                $store_phone = $getd->phone_number;

                $prod_name='';
                $price2='';
                
            $subscription_idsss=DB::table('subscription_order')
            ->select('store_order_id','id')
            ->where('cart_id','=',$cart_id)
            ->where('dboy_id','=',$subscription_ordersss->dboy_id)
            ->where('delivery_date','=',$subscription_ordersss->delivery_date)
            ->where('time_slot','=',$subscription_ordersss->time_slot)
            ->get();
            
            $arrr=array();
             foreach($subscription_idsss as $subscription_isd)
             {
              $arrr[]=$subscription_isd->store_order_id;  
             }
             
             
             $arrr_subid=array();
             foreach($subscription_idsss as $subscription_isd)
             {
              $arrr_subid[]=$subscription_isd->id;  
             }
                if($sms_status == 1){
                //$successmsg = $this->delout($cart_id, $prod_name, $price2,$currency,$ord,$user_phone);
                
                $store_order_id=$arrr;      
                $subsciption_id=$arrr_subid;  
                $prod_name=$subscription_ordersss->time_slot;
                //$successmsgstore = $this->deloutstore($cart_id, $prod_name, $price2,$currency,$ord,$user_phone,$dboy_name,$store_n,$store_phone,$store_order_id,$subsciption_id);
                    
                }
            
            }
        }





function discount_amt(Request $request)
{
    $delivery_unique_code=$request->delivery_unique_code;
    $user_id=$request->user_id;
     $orders_detailss = DB::table('subscription_order')
        ->where('subscription_order.delivery_unique_code', $delivery_unique_code)
        ->groupBy('subscription_order.cart_id')
        ->get();
    
    $total_products_dis_amt=0;
    foreach($orders_detailss as $ordersdetails)
    {
       $cart_id=$ordersdetails->cart_id;
       
       $orders_det = DB::table('subscription_order')
        ->where('subscription_order.cart_id', $cart_id)
        ->orderBy('subscription_order.delivery_date','DESC')
        ->first();
        
        $orders_dett = DB::table('orders')
        ->where('orders.cart_id', $cart_id)
        ->first();
        
       $order_date=$orders_dett->order_date;
       $order_dates=str_replace("-","",$order_date);
        
        
       if($order_dates >= 20230501 &&  $order_dates <= 20230531){
          
       $today_date=date('Y-m-d');
       $delivery_date=date('Y-m-d');
       if($delivery_date == $today_date)
       {
      
        
       $orders_det_s = DB::table('subscription_order')
        ->where('subscription_order.cart_id', $cart_id)
        ->where('subscription_order.order_status', 'Cancelled')
        ->get();    
        $prices=0;
        foreach($orders_det_s as $ordersdets)
        {
         
         $store_order_id=$ordersdets->store_order_id;
         $store_orders_s = DB::table('store_orders')
        ->where('store_orders.store_order_id', $store_order_id)
        ->first();  
        
        $prices=$prices + $store_orders_s->price;
        }
          
       $total_products_mrp=($orders_dett->total_products_mrp-$prices);
       
       if($total_products_mrp >= 50 ) {

        // 10 % discount
        if($total_products_mrp >= 50 && $total_products_mrp <= 99)
        {
          $total_products_dis_amt=$total_products_mrp*10/100;  
        }
        
        // 12 % discount
        if($total_products_mrp >= 100 && $total_products_mrp <= 199)
        {
         $total_products_dis_amt=$total_products_mrp*12/100;     
        }
        
        // 15 % discount
        if($total_products_mrp >= 200 && $total_products_mrp <= 250)
        {
         $total_products_dis_amt=$total_products_mrp*15/100;        
        }
        
        // 18 % discount
        if($total_products_mrp >= 250 && $total_products_mrp <= 299)
        {
         $total_products_dis_amt=$total_products_mrp*18/100;        
        }
        
        // 20 % discount
        if($total_products_mrp >= 300)
        {
         $total_products_dis_amt=$total_products_mrp*20/100;        
        }
        
        if($total_products_dis_amt <= 50)
        {
        $total_products_dis_amt=$total_products_dis_amt;
        }else
        {
        $total_products_dis_amt=50;
        }
       
       }
       
       }
       
      //Update Walllet amount check only five records & discount amount added
      
      if($total_products_dis_amt > 0)
        {
          
        $orders_lists = DB::table('orders')
        ->where('orders.user_id', $user_id)
        ->where('orders.aft_com_order_dis', 1)
        ->get();
            
            
        if(count($orders_lists) <= 5 )
        {
        $user_id=$ordersdetails->user_id;
        $user_datas=DB::table('users')
        ->select('*')
        ->where('id','=',$user_id)
        ->first();
        
        $wallet_amt=$user_datas->wallet + $total_products_dis_amt;
        $update_wallet = DB::table('users')
        ->where('id', $user_id)
        ->update([
        'wallet'=>$wallet_amt
        ]);
        
        $order_updates = DB::table('orders')
        ->where('cart_id', $cart_id)
        ->update([
        'aft_com_order_dis'=>1
        ]);
        
        }
        
        }
        
       
      }
    
    }
    
}












}