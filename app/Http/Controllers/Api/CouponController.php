<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Carbon\Carbon;

class CouponController extends Controller
{
   public function apply_coupon(Request $request)
    {
    
    
        $store_id = $request->store_id;
        $coupon_code = $request->coupon_code;
        $user_id = $request->user_id;
        $total_delivery = $request->total_delivery;
        $cart_value=$request->cart_value;
        
        $validCoupon = DB::table('store_orders')
                      ->join('store_products', 'store_orders.varient_id', '=', 'store_products.varient_id')
                      ->where('store_approval', $user_id)
                      ->where('order_cart_id', 'incart')
                      ->get();
              
        // foreach($validCoupon as $valid){
        //     if($valid->mrp != $valid->price){
        //         $message = array('status'=>'0', 'message'=>'Coupon can not be applied on discounted products.');
        //         return $message;
        //     }
        // }
        
        $d = Carbon::Now();
        $validCouponss =  DB::table('store_orders')
                        ->select('deal_product.deal_price','store_products.mrp')
                        ->join('deal_product', 'store_orders.varient_id', '=', 'deal_product.varient_id')
                        ->join('store_products', 'store_orders.varient_id', '=', 'store_products.varient_id')
                        ->where('store_approval', $user_id)
                        ->whereDate('deal_product.valid_from','<=',$d->toDateString())
                        ->where('deal_product.valid_to','>',$d->toDateString())
                        ->where('order_cart_id', 'incart')
                        ->get();
                       
         foreach($validCouponss as $validss){
            if($validss->mrp != $validss->deal_price){
                $message = array('status'=>'0', 'message'=>'Coupon can not be applied on discounted products.');
                return $message;
            }
        }
        
        
        
        $coupon = DB::table('coupon')
                ->where('coupon_code', $coupon_code)
                ->first(); 
                
        $orderss = DB::table('orders')
        ->where('user_id', $user_id)
        ->where('coupon_code', $coupon_code)
        ->get();        
        
        $ordersss = DB::table('orders')
        ->where('coupon_code', $coupon_code)
        ->get();  
        
        $coupon_codelists = DB::table('coupon')
        ->where('coupon_code', $coupon_code)
        ->get();
        
         $coupon_codelist = DB::table('coupon')
        ->where('coupon_code', $coupon_code)
        ->first();
        
        $uses_restriction=@$coupon_codelist->uses_restriction;
        $coupon_visibility=@$coupon_codelist->coupon_visibility;
        
    if(count($coupon_codelists) > 0)
    {
        
    
    $start_date=$coupon_codelist->start_date; 
    $end_date=$coupon_codelist->end_date;
    $currentdate=date('Y-m-d');  
    if($start_date <= $currentdate && $end_date >= $currentdate)
    {   
    
    
    
    if($coupon_visibility == 'Show To Customer'){
        
        // Show Coupon Visibility  
        
        if($uses_restriction > count($ordersss)){

        
        if(count($orderss) == 0){  
            
        if($coupon){        
            $check = DB::table('store_orders')
                ->select(DB::raw('SUM(price) AS total_price'))
                ->where('order_cart_id','incart')
                // ->where('store_id',$store_id)
                ->where('store_approval',$user_id)
                ->first();
             
             $countQuery = DB::table('store_orders')
            ->where('order_cart_id', 'incart')
            // ->where('store_id', $store_id)
            ->where('store_approval', $user_id)
            ->count();
             if($countQuery==0)
             {
                 $p=$cart_value;
             }
             else
             {
                $p =  $check->total_price; 
             }
            $mincart = $coupon->cart_value;
            $max_cart_value = $coupon->max_cart_value;
        
             
           if($mincart <= $p){
               
            if ($max_cart_value && $p >= $max_cart_value) {
            $message = array('status' => '0', 'message' => 'Cart value exceeds the maximum limit of '.$max_cart_value.' AED to apply this coupon.');
            return $message;
            }
               
               
                 $check2 = DB::table('orders')
                      ->where('coupon_id',$coupon->coupon_id)
                      ->where('user_id',$user_id)
                      ->where('order_status','!=','Cancelled')
                      ->count();
               
                 if($coupon->uses_restriction > $check2){
              
                    $mincart = $coupon->cart_value;
                    $am = $coupon->amount;  
                    $type = $coupon->type;
                    if($type=='%'||$type=='Percentage'||$type=='percentage'){
                        $per = ($p*$am)/100;  
                        $discount_amount = $p-$per;
                    }
                    else{
                        $per = $am;
                        $discount_amount = $p-$am; 
                    }
                        $save_amount = $p-$discount_amount;
                    // if($save_amount >= $coupon->max_discount_amount){
                    //         $save_amount = $coupon->max_discount_amount;   
                    //}
                    
                    $data = array(
                    'coupon_type' => $coupon->type,
                    'coupon_id' => $coupon->coupon_id,
                    'coupon_code' => $coupon->coupon_code,
                    'cart_amount'=>round($p,2),
                    'discounted_amount'=>round($discount_amount,2),
                    'save_amount'=>round($save_amount,2),
                    'coupon_guest_data'=>$coupon,
                    );
                    
                         
                     $message = array('status'=>'1', 'message'=>'Coupon Applied Successfully', 'data'=>$data);
                         return $message;
                }
         }else{
              $message = array('status'=>'0', 'message'=>'Cart value is low. Minimum cart value to apply this coupon should be '.$mincart.' AED');
              return $message;
         }
        }else{
             $message = array('status'=>'0', 'message'=>'Coupon code is not valid');
             return $message;
        }
        }else
        {
            $message = array('status'=>'0', 'message'=>'Already used coupon code');
             return $message; 
        }
        }else
        {
             $message = array('status'=>'0', 'message'=>'Coupon is expired');
             return $message;  
        }
        
        
        } else
        {
            
       // Hide Coupon Visibility  

        if($uses_restriction  > count($orderss)){  
            
        if($coupon){        
            $check = DB::table('store_orders')
                ->select(DB::raw('SUM(price) AS total_price'))
                ->where('order_cart_id','incart')
                // ->where('store_id',$store_id)
                ->where('store_approval',$user_id)
                ->first();
             
            $p =  $check->total_price;  
            $mincart = $coupon->cart_value;
            $max_cart_value = $coupon->max_cart_value;
        
             
           if($mincart <= $p){
            
            if ($max_cart_value && $p >= $max_cart_value) {
            $message = array('status' => '0', 'message' => 'Cart value exceeds the maximum limit of '.$max_cart_value.' AED to apply this coupon.');
            return $message;
            }   
               
               
                 $check2 = DB::table('orders')
                      ->where('coupon_id',$coupon->coupon_id)
                      ->where('user_id',$user_id)
                      ->where('order_status','!=','Cancelled')
                      ->count();
               
                 if($coupon->uses_restriction > $check2){
              
                    $mincart = $coupon->cart_value;
                    $am = $coupon->amount;  
                    $type = $coupon->type;
                    if($type=='%'||$type=='Percentage'||$type=='percentage'){
                        $per = ($p*$am)/100;  
                        $discount_amount = $p-$per;
                    }
                    else{
                        $per = $am;
                        $discount_amount = $p-$am; 
                    }
                        $save_amount = $p-$discount_amount;
                    // if($save_amount >= $coupon->max_discount_amount){
                    //         $save_amount = $coupon->max_discount_amount;   
                    // }
                       $data = array(
                                'coupon_type' => $coupon->type, 
                                'coupon_id' => $coupon->coupon_id,
                                'coupon_code' => $coupon->coupon_code,
                                'cart_amount'=>round($p,2),
                                'discounted_amount'=>round($discount_amount,2),
                                'save_amount'=>round($save_amount,2)
                            );
                    
                         
                     $message = array('status'=>'1', 'message'=>'Coupon Applied Successfully', 'data'=>$data);
                         return $message;
                }
         }else{
              $message = array('status'=>'0', 'message'=>'Cart value is low. Minimum cart value to apply this coupon should be '.$mincart.' AED');
              return $message;
         }
        }else{
             $message = array('status'=>'0', 'message'=>'Coupon code is not valid');
             return $message;
        }
        }else
        {
            $message = array('status'=>'0', 'message'=>'Already used coupon code');
             return $message; 
        }
           
            
            
            
        }
        
      
      
    }else
    {
    $message = array('status'=>'0', 'message'=>'Coupon is expired');
    return $message;   
    } 
     
     
     
      
        
    }else
    {
      $message = array('status'=>'0', 'message'=>'Coupon code is not valid');
      return $message;   
    }
        
        
        
        
        
    }
    
    
    
    
    
    
    
    
        // $update=DB::table('orders')
        //       ->where('cart_id',$cart_id)
        //       ->update(['rem_price'=>$rem_price,
        //       'coupon_discount'=>$per,
        //       'coupon_id'=>$coupon->coupon_id]);
              
    //     $order =DB::table('orders')
    //           ->where('cart_id',$cart_id)
    //           ->first();
              
    // $coup = $order->price_without_delivery-$per;          
    //   $order->discountonmrp=$order->total_products_mrp - $order->price_without_delivery;                    
    //  if($order){   
    //     if($update){
    //         $message = array('status'=>'1', 'message'=>'Coupon Applied Successfully', 'data'=>$order);
    //         return $message;
    //         }
        // else{
        //     $order =DB::table('orders')
        //       ->where('cart_id',$cart_id)
        //       ->first();
        //     $order->discountonmrp=$order->total_products_mrp -$order->price_without_delivery;   
        //     $message = array('status'=>'0', 'message'=>'Cannot Applied! Try again Later', 'data'=>$order);
        //     return $message;
        // }
    //  }else{
    //      $order =DB::table('orders')
    //           ->where('cart_id',$cart_id)
    //           ->first();
    //           $order->discountonmrp=$order->total_products_mrp -$order->price_without_delivery;   
    //      $message = array('status'=>'0', 'message'=>'order not found', 'data'=>$order);
    //      return $message;
    //  }
    // }
    // else{
    //     $order =DB::table('orders')
    //           ->where('cart_id',$cart_id)
    //           ->first();
    //           $order->discountonmrp=$order->total_products_mrp -$order->price_without_delivery;   
    //      $message = array('status'=>'0', 'message'=>'Invalid Coupon! Maximum use limit reached', 'data'=>$order);
    //      return $message;
    // }
    //     }
    //     else{
    //         $update=DB::table('orders')
    //           ->where('cart_id',$cart_id)
    //           ->update(['rem_price'=>$p,
    //           'coupon_discount'=>0,
    //           'coupon_id'=>0]);
    //          $order =DB::table('orders')
    //           ->where('cart_id',$cart_id)
    //           ->first();  
              
    //      if($update){
    //          $order->discountonmrp=$order->total_products_mrp -$order->price_without_delivery;   
    //         $message = array('status'=>'1', 'message'=>'Coupon Unapplied', 'data'=>$order);
    //         return $message;
    //         }
    //     else{
    //         $order =DB::table('orders')
    //           ->where('cart_id',$cart_id)
    //           ->first();
    //           $order->discountonmrp=$order->total_products_mrp -$order->price_without_delivery;   
    //         $message = array('status'=>'0', 'message'=>'Try again Later', 'data'=>$order);
    //         return $message;
    //     }      
    //     }
    
    // }else{
    //     $order =DB::table('orders')
    //           ->where('cart_id',$cart_id)
    //           ->first();
    //           $order->discountonmrp=$order->total_products_mrp -$order->price_without_delivery;   
    //     $message = array('status'=>'0', 'message'=>'Cart Value is low! minimum cart value should be greater than equal to '.$mincart, 'data'=>$order);
    //         return $message;
    //     }
            
    //         $order =DB::table('orders')
    //           ->where('cart_id',$cart_id)
    //           ->first();
    //           $order->discountonmrp=$order->total_products_mrp -$order->price_without_delivery;   
    //     $message = array('status'=>'0', 'message'=>'Coupon not found', 'data'=>$order);
    //         return $message;
    // }
    // }
    
    public function coupon_list(Request $request)
    {
        $currentdate = Carbon::now();
        $cart_id = $request->cart_id; 
        $store_id = $request->store_id;
        $check = DB::table('orders')
               ->where('cart_id',$cart_id)
               ->first();
        if($check){        
        $p=$check->total_price;
        $coupon = DB::table('coupon')
                // ->where('store_id',$check->store_id)
                ->where('coupon_visibility','=', 'Show To Customer')
                ->where('cart_value','<=', $p)
                ->where('start_date','<=',$currentdate)
                ->where('end_date','>=',$currentdate)
                ->get();
        }else{
            
         $coupon = DB::table('coupon')
            // ->where('store_id',$store_id)
            ->where('coupon_visibility','=', 'Show To Customer')
            ->where('start_date','<=',$currentdate)
            ->where('end_date','>=',$currentdate)
            ->get();
        }
         
         if(count($coupon)>0){
             
     foreach($coupon as $coupons){
             $check2 = DB::table('orders')
               ->where('coupon_id',$coupons->coupon_id)
               ->where('user_id',$request->user_id)
               ->where('order_status','!=','Cancelled')
               ->count();
              $coupons->user_uses=$check2; 
           
           $couponss[]=$coupons;
        
           }     
            $message = array('status'=>'1', 'message'=>'Coupon List', 'data'=>$couponss);
            return $message;
            }
        else{
            $message = array('status'=>'0', 'message'=>'Coupon not Found');
            return $message;
        }
    
    }
    
}