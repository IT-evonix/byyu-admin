<?php

namespace App\Http\Controllers\Driverapi;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Carbon\Carbon;

class DriverstatusController extends Controller
{
   public function status(Request $request)
    { 
        $dboy_id = $request->dboy_id; 
        $status = $request->status;
        
        $update= DB::table('delivery_boy') 
               ->where('dboy_id', $dboy_id)
               ->update(['status'=>$status]);
               
        if($update){
            $message = array('status'=>'1', 'message'=>'Status Updated');
        	return $message;
        }  
        else{
            $message = array('status'=>'0', 'message'=>'Nothing happened');
        	return $message;
        }
               
    }
    
    
     public function get_status(Request $request)
    { 
        $dboy_id = $request->dboy_id; 
        
        
        $update= DB::table('delivery_boy') 
              ->select('status')
               ->where('dboy_id', $dboy_id)
               ->first();
               
       $orders = DB::table('orders')
                  ->where('dboy_id', $dboy_id)
                  ->Where('order_status','!=',NULL)
                  ->where('order_status','!=','Cancelled')
                   ->where('is_subscription','=',0)
                  ->where('payment_method','!=',NULL)
                  ->count();
                  
       $orders_sub= DB::table('orders')
        ->join('subscription_order','orders.order_id','=','subscription_order.order_id')
        ->where('subscription_order.dboy_id','=',1)
        ->whereNotNull('subscription_order.order_status')
        ->where('subscription_order.order_status','!=','Cancelled')
        ->where('is_subscription','=',1)
        ->whereNotNull('orders.payment_method')
        ->count();
     $orders=$orders_sub+$orders;
                  
                  
                  
          $completed =  DB::table('orders')
                  ->where('dboy_id', $dboy_id)
                  ->where('order_status','Completed')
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
        
    $insight_total_orders =  DB::table('subscription_order')
    ->where('dboy_id', $dboy_id)
    ->groupBy('delivery_unique_code')
    ->get();
    
    $date=date('Y-m-d');
    $day = 1;
    $next_date = date('Y-m-d', strtotime($date.' + '.$day.' days'));
    $total_orders =  DB::table('subscription_order')
    ->where('dboy_id', $dboy_id)
    ->where(function ($query) use ($next_date,$date) {
    $query->where('delivery_date','=',$date)
    ->orWhere('delivery_date','=',$next_date);
    })
    ->groupBy('delivery_unique_code')
    ->get();
    
                  
         if($update){
        	$message = array('status'=>'1', 
        	'message'=>'Delivery boy Status',
        	'online_status'=>$update->status, 
        	'total_orders'=>count($total_orders),
        	'total_incentive'=>$total_incentive, 
        	'received_incentive'=>$received_incentive,
        	'remaining_incentive'=>$remaining_incentive,
        	'pending_orders'=>$pending,
        	'completed_orders'=>$completed,
        	'insight_total_orders'=>count($insight_total_orders));
        	return $message;
        }       
               
               

        else{
            $message = array('status'=>'0', 'message'=>'Nothing happened');
        	return $message;
        }
               
    }
    
    
    
     public function latlngupdate(Request $request)
    { 
        $dboy_id = $request->dboy_id; 
        $lat = $request->lat;
         $lng = $request->lng;
        $update= DB::table('delivery_boy') 
               ->where('dboy_id', $dboy_id)
               ->update(['current_lat'=>$lat,
                         'current_lng'=>$lng]);
               
        if($update){
            $message = array('status'=>'1', 'message'=>'Lat Lng Updated');
        	return $message;
        }  
        else{
            $message = array('status'=>'0', 'message'=>'Nothing happened');
        	return $message;
        }
               
    }
    
    
    
    public function webhooks_client(Request $request)
    {
        $delivery_unique_code = $request->delivery_unique_code; 
        $order_status = $request->order_status;
        $update= DB::table('orders') 
        ->where('cart_id', $delivery_unique_code)
        ->update(['order_status'=>$order_status]);
        
        $message = array('status'=>'200', 'message'=>'Order status updated successfully');
        return $message;   
    }
    
    
    
    
    
    
}