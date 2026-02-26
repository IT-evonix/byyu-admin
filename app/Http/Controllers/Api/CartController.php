<?php

namespace App\Http\Controllers\Api;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Carbon\Carbon;
use App\Traits\SendMail;
use App\Traits\SendSms;
use App\Traits\SendInapp;
use Illuminate\Support\Facades\Redirect;
use App\Models\Wallet;
use GuzzleHttp\Client;
use DateTime;
use DateTimeZone;
use Illuminate\Support\Facades\Log;


class CartController extends Controller
{
   use SendMail; 
   use SendSms;
   use SendInapp;
   public function add_to_cart(Request $request)
    {   
        $current = Carbon::now();
        $user_id= $request->user_id;
        $qty = $request->qty;
        $store_id = 1;
        $varient_id = $request->varient_id;
        $repeat_orders = $request->repeat_orders;
        $device_id=$request->device_id;
        
        $delivery_date=$request->delivery_date;
        $delivery_time=$request->delivery_time;
        $personalized_message=$request->personalized_message;
        $delivery_type=$request->delivery_type;
        $platform=$request->platform;
        $egg_eggless=$request->egg_eggless;
        $flavour=$request->flavour;
        
        
        $personalized_text=array();
	   //$Othermesaage=array();
	  if (!empty($request->message)) {
        foreach ($request->message as $i => $msg) {
            $personalized_text[] = [
                "name"  => $request->textname[$i] ?? "Text",
                "value" => $msg,
            ];
        }
		  //$Othermesaage=json_encode($personalized_text, JSON_UNESCAPED_UNICODE);
		      }
	   
$Othermesaage = !empty($personalized_text)
    ? json_encode($personalized_text, true)
    : null; // or '' if your column is NOT NULL
        //personalized Data
        
        $ipAddress = $request->ip();
        $client = new Client();
        $response = $client->get("http://ip-api.com/json/{$ipAddress}");
        $data_ss = json_decode($response->getBody());
        $timezone = $data_ss->timezone;
        // Get the current time in the retrieved timezone
        $date = new \DateTime('now', new \DateTimeZone($timezone));
        $currentTime = $date->format('H');
        
        if($delivery_type == 1){
        $time12Hour =$delivery_time;
        $dateTime = DateTime::createFromFormat('h:i A', $time12Hour);
        $time24Hour = (($dateTime->format('H'))-1);
        
        if($platform == 'web'){
        if($currentTime >= 17 )
        {
         $message = array("status"=>"0", 'message'=>"Please order before 5:00 PM for express delivery");
         return $message;     
        }
        }else
        {
        if($time24Hour >= 17)
        {
         $message = array("status"=>"0", 'message'=>"Please order before 5:00 PM for express delivery");
         return $message;     
        }    
        }
        }

        $personalized_text=@$request->personalized_text; 
        $personalized_image=@$request->personalized_image;
       
        if($personalized_text != '')
        {
        $personalized_text=$request->personalized_text;   
        }else
        {
         $personalized_text=array();   
        }
        
        if($personalized_image != '')
        {
        $personalized_image=$request->personalized_image;
        }else
        {
         $personalized_image=array();   
        }
       
        
        // $repeated_order_cart = $request->repeated_order_cart;
        $repeated_order_cart = '';
        $order_status = "incart";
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
                
            $cart_items = DB::table('store_orders')
                        ->where('store_approval',$user_id)
                        ->where('order_cart_id', 'incart')
                        ->first();
      
        if($cart_items){       
            $store_id1 = $cart_items->store_id; 
       
            if ($store_id != $store_id){
                 $message = array('status'=>'2', 'message'=>'your previous cart items will be cleared when you are going to order from new store.');
        	     return $message; 
            }else{ 
                $cr  = substr(md5(microtime()),rand(0,26),2);
                $cart_id = $val.$val2.$cr;
                $created_at = Carbon::now();
                $ph = DB::table('users')
                  ->select('user_phone','wallet')
                  ->where('id',$user_id)
                  ->first();
            if(!$ph && !empty($user_id)){
                $message = array('status'=>'0', 'message'=>'User not Found');
            	return $message;
            }          
            $user_phone = @$ph->user_phone;
        
        $p = DB::table('store_products')
             ->join('product_varient','store_products.varient_id','=','product_varient.varient_id')
            ->join('product','product_varient.product_id','=','product.product_id')
           ->where('store_products.varient_id',$varient_id)
        //   ->where('store_products.store_id',$store_id)
           ->first();
           
        if($qty < 0){ 
          $message = array('status'=>'0', 'message'=>'Invalid Quantity');
        	return $message;
        }

        if($qty > $p->max_ord_qty){
            $p_name = $p->product_name."(".$p->quantity.$p->unit.")*".$qty;
           $message = array('status'=>'0', 'message'=>'you have to order '.$p_name.' quantity between '.$p->min_ord_qty.' to '.$p->max_ord_qty);
        	return $message;
      }
           if($p->stock < $qty){
                 $message = array('status'=>'0', 'message'=>'only '.$p->stock.' available in stock');
            	return $message; 
           }
              $d = Carbon::Now(); 
              $deal = DB::table('deal_product')
               ->where('varient_id',$varient_id)
            //   ->where('store_id',$store_id)
               ->whereDate('deal_product.valid_from','<=',$d->toDateString())
               ->where('deal_product.valid_to','>',$d->toDateString())
               ->first();  
           
         if($deal){
            $price=round($deal->deal_price,2);    
         }else{
            $price = round($p->price,2);
         } 
         
            $mrpprice = $p->mrp;
            $price2= $price*$qty;
            $pricepr= $price*$qty;
        
               if(str_word_count($repeat_orders)==0){
                    $repeat_orders_days=1;
                }else{
                    $repeat_orders_days=str_word_count($repeat_orders);
                } 
            //$price5=$mrpprice*$qty*$repeat_orders_days;    
            //$price5=$price*$qty*$repeat_orders_days;    

             $price5=$mrpprice*$qty;
            $cat=DB::table('categories')
                 ->join('categories as cat','categories.cat_id', '=', 'cat.parent' )
                 ->select('categories.*')
                 ->where('cat.cat_id',$p->cat_id)
                 ->first();
            $tax_p = $cat->tax_per;
            $tax_type =$cat->tax_type;
            $tax_name =$cat->tax_name;
            if($tax_type==1){
                $tax_price = ($pricepr*$tax_p)/100;     
                $price_without_tax= $pricepr;
                $price2=$pricepr+$tax_price; 
            }else{
                $tax_price = $pricepr-($pricepr/(100+$tax_p)*100);        
                $price_without_tax=$pricepr-$tax_price;
                $price2=$pricepr;
            }

               $var_image = $p->product_image;
               $n =$p->product_name;
      
                $check = DB::table('store_orders')
                    ->where('store_approval',$user_id)
                    ->where('varient_id',$varient_id)
                    ->where('order_cart_id', "incart")
                    ->first();
                    
        $store_order_id_main=@$check->store_order_id;        
        if(!$check){
             $insert = DB::table('store_orders')
                        ->insertGetId([
                                'store_id' => $store_id,
                                'varient_id'=>$varient_id,
                                'qty'=>$qty,
                                'product_name'=>$n,
                                'varient_image'=>$var_image,
                                'quantity'=>$p->quantity,
                                'unit'=>$p->unit,
                                'store_approval'=>$user_id,
                                'total_mrp'=> round(($price5),2),
                                'order_cart_id'=>"incart",
                                'order_date'=>$created_at,
                                'repeat_orders'=>trim($repeat_orders),
                                'price'=>round($price2,2),
                                'description'=>$p->description,
                                'tx_per'=>round($tax_p,2),
                                'price_without_tax'=>round($price_without_tax,2),
                                'tx_price'=>round($tax_price,2),
                                'tx_name'=>$tax_name,
                                'type'=>$p->type,
                                'repeated_order_cart'=>$repeated_order_cart,
                                'device_id'=>$device_id,
                                'personalized_message'=>$personalized_message,
                                'delivery_date'=>$delivery_date,
                                'delivery_time'=>$delivery_time,
                                'delivery_type'=>$delivery_type,
                                'egg_eggless'=>$egg_eggless,
                                'flavour'=>$flavour,
                                'other_message'=>$Othermesaage ?? '',
                                ]);
            $store_order_id=$insert;                    
                                
                                
        }
     else{
         
          $dataaaaa = DB::table('store_orders')
                    ->where('store_approval',$user_id)
                    ->where('varient_id',$varient_id)
                    ->where('order_cart_id', "incart")
                    ->first();
              $del = DB::table('store_orders')
                    ->where('store_approval',$user_id)
                    ->where('varient_id',$varient_id)
                    ->where('order_cart_id', "incart")
                    ->delete();
                $insert = DB::table('store_orders')
                        ->insertGetId([
                                'store_id' => $store_id,
                                'varient_id'=>$varient_id,
                                'qty'=>$qty,
                                'product_name'=>$n,
                                'varient_image'=>$var_image,
                                'quantity'=>$p->quantity,
                                'unit'=>$p->unit,
                                'store_approval'=>$user_id,
                                'total_mrp'=>round(($price5),2),
                                'order_cart_id'=>"incart",
                                'order_date'=>$created_at,
                                'repeat_orders'=>trim($repeat_orders),
                                'price'=>round($price2,2),
                                'description'=>$p->description,
                                'tx_per'=>round($tax_p,2),
                                'price_without_tax'=>round($price_without_tax,2),
                                'tx_price'=>round($tax_price,2),
                                'tx_name'=>$tax_name,
                                'type'=>$p->type,
                                'repeated_order_cart'=>$repeated_order_cart,
                                'device_id'=>$device_id,
                                'personalized_message'=>$personalized_message,
                                'delivery_date'=>$delivery_date,
                                'delivery_time'=>$delivery_time,
                                'delivery_type'=>$dataaaaa->delivery_type,
                                'egg_eggless'=>$dataaaaa->egg_eggless,
                                'flavour'=>$dataaaaa->flavour,
                                'other_message'=>$Othermesaage ?? '',
                                ]);
                                
                $store_order_id=$insert;                
        } 
 
  if($insert){
                $del = DB::table('store_orders')
                    ->where('store_approval',$user_id)
                    ->where('varient_id',$varient_id)
                    ->where('qty', 0)
                    ->delete();
            
                $sum = DB::table('store_orders')
                    // ->where('store_orders.store_id',$store_id)
                    ->where('store_orders.store_approval',$user_id)
                    ->where('store_orders.order_cart_id', 'incart')
                    ->select(DB::raw('SUM(store_orders.total_mrp) as mrp'),DB::raw('SUM(store_orders.price) as sum'),DB::raw('COUNT(store_orders.store_order_id) as count'),DB::raw('SUM(store_orders.tx_price) as sum_tax'),DB::raw('SUM(store_orders.tx_per) as sum_per'))
                    ->first();
            
                if($sum->count!=0){
                    // $tax_per_avg =  $sum->sum_per/$sum->count; 
                    $tax_per_avg=0;
                }else{
                    $tax_per_avg=0;
                }
                    $round_pr= round($tax_per_avg,2);
                    $taxtotal = round($sum->sum_tax,2);      
            
            $cart_items1 = DB::table('store_orders')
                     ->join('store_products', 'store_orders.varient_id','=','store_products.varient_id')
                      ->join('product_varient','store_products.varient_id','=','product_varient.varient_id')
                    ->join('product','product_varient.product_id','=','product.product_id')
                   ->select('store_orders.price as newPrice,store_orders.egg_eggless','store_orders.flavour','store_orders.product_name','store_orders.varient_image','store_orders.quantity','store_orders.unit','store_orders.total_mrp','store_products.price','store_orders.qty as cart_qty','store_orders.total_mrp','store_orders.order_cart_id','store_orders.order_date','store_orders.store_approval','store_orders.store_id','store_orders.varient_id','product.product_id', 'store_products.stock','store_orders.tx_per','store_orders.price_without_tax','store_orders.tx_price','store_orders.tx_name','product.product_image','product_varient.description','product.type','store_orders.price as ord_price')
                   ->groupBy('store_orders.product_name','store_orders.varient_image','store_orders.quantity','store_orders.unit','store_orders.total_mrp','store_orders.qty','store_orders.total_mrp','store_orders.order_cart_id','store_orders.order_date','store_orders.store_approval','store_orders.store_id','store_orders.varient_id','product.product_id', 'store_products.stock','store_orders.tx_per','store_orders.price_without_tax','store_orders.tx_price','store_orders.tx_name','product.product_image','product_varient.description','product.type')
                    // ->where('store_products.store_id',$store_id)
                    ->where('store_orders.store_approval',$user_id)
                    ->where('store_orders.order_cart_id', 'incart')
                    ->get();
                 
    foreach ($cart_items1 as $cart_itemss) {
         $a=0;
         $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
           ->where('varient_id',$cart_itemss->varient_id)
        //   ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
           ->where('deal_product.valid_to','>',$d->toDateString())
           ->first();  
           
           if($deal){
              $cart_itemss->price= round($deal->deal_price,2);
              $new_price=round($deal->deal_price,2)*$cart_itemss->cart_qty;
              $cur_price= round($cart_itemss->ord_price,2);
             
            
              
           }else{
               $sp = DB::table('store_products')
           ->where('varient_id',$cart_itemss->varient_id)
        //   ->where('store_id',$store_id)
           ->first();   
               $cart_itemss->price = round($sp->price,2);
                $new_price=round($sp->price,2)*$cart_itemss->cart_qty;
              $cur_price= round($cart_itemss->ord_price,2);
             
             
           }
         
              
              if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$cart_itemss->varient_id)
                          ->where('user_id',$request->user_id)
                        //   ->where('store_id',$store_id)
                          ->first();
                $cart = DB::table('store_orders')
                          ->where('varient_id',$cart_itemss->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                        //   ->where('store_id',$store_id)
                          ->first(); 
                     
                 
                          
                 if($wishlist) {
                   $cart_itemss->isFavourite='true';  
                 } 
                 else{
                    $cart_itemss->isFavourite='false'; 
                 }
                 if($cart) {
                    $cart_itemss->cart_qty=$cart->qty;  
                 } 
                 else{
                    $cart_itemss->cart_qty=0; 
                 }
                 
                }else{
                $cart_itemss->isFavourite='false'; 
                 $cart_itemss->cart_qty=0;
                }
                 $getrating = DB::table('product_rating')
                          ->where('varient_id',$cart_itemss->varient_id)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$cart_itemss->varient_id)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$cart_itemss->varient_id)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $cart_itemss->avgrating=round($rating,2); 
                    $cart_itemss->countrating=$countrating;
                 } 
                 else{
                     $cart_itemss->avgrating=0; 
                    $cart_itemss->countrating=0;
                 }   
                if($cart_itemss->total_mrp != 0){
                $discountper=100-(($cart_itemss->price*$cart_itemss->cart_qty*100)/$cart_itemss->total_mrp);
            $cart_itemss->discountper=round($discountper,2);
                }else{
                   $cart_itemss->discountper=0;   
                }

               
    }                
                 
            $nearbystore = DB::table('store')
                //   ->where('id',$store_id)
                  ->first();
         
  
            $datee=date('Y-m-d');
            $sum = DB::table('store_orders')
            // ->where('store_orders.store_id',$store_id)
            ->where('store_orders.store_approval',$user_id)
            ->where('store_orders.order_cart_id', 'incart')
            ->select(DB::raw('SUM(store_orders.total_mrp) as mrp'),DB::raw('SUM(store_orders.price) as sum'),DB::raw('COUNT(store_orders.store_order_id) as count'),DB::raw('SUM(store_orders.tx_price) as sum_tax'),DB::raw('SUM(store_orders.tx_per) as sum_per'))
            ->first();
            
            
            //personalized Image & Text Feild 
            
            $orders_personalized=DB::table('store_orders_personalized')
            ->where('store_order_id',$store_order_id_main)
            ->delete();
           
            if(count($personalized_text) > 0){
            for($i=0;$i<count($personalized_text);$i++){
            $insert = DB::table('store_orders_personalized')
            ->insertGetId([
            'store_order_id' => $store_order_id,
            'type'=>'text',
            'name'=>$personalized_text[$i]['name'],
            'value'=>$personalized_text[$i]['value'],
            ]);
            }
            }
            
            \Log::info('personalized_image', ['personalized_image' => $personalized_image]);
            $date=date('d-m-Y');
            if($platform != 'web'){
                if(count($personalized_image) > 0){
                    for($i=0;$i<count($personalized_image);$i++){
                        
                        $image = $personalized_image[$i]['value'];
                        $fileName = $image->getClientOriginalName();
                        $fileName = str_replace(" ", "-", $fileName);
                        $image->move('images/personalized/'.$date.'/', $fileName);
                        $filePath='/images/personalized/'.$date.'/'.$fileName;
                         
                        $insert = DB::table('store_orders_personalized')
                        ->insertGetId([
                        'store_order_id'=>$store_order_id,
                        'type'=>'image',
                        'name'=>$personalized_image[$i]['name'],
                        'value'=>$filePath,
                        ]);
                    }
                }
            }else
            {
            
                for($i=0;$i<count($personalized_image);$i++){
                $insert = DB::table('store_orders_personalized')
                ->insertGetId([
                'store_order_id'=>$store_order_id,
                'type'=>'image',
                'name'=>$personalized_image[$i]['name'],
                'value'=>$personalized_image[$i]['value'],
                ]);    
                }
                
            }
            

  
            $sum1 = round($sum->sum,2);
            $mrppp=round($sum->mrp,2);
            $discountonmrp=$mrppp-$sum1;
            $discountonmrp=round($discountonmrp,2);
            $adata=array('discountonmrp'=>$discountonmrp,'total_price'=>$sum1,'total_mrp'=>$mrppp,'total_items'=>$sum->count,'store_details'=>$nearbystore,'total_tax'=>$taxtotal,'avg_tax'=>$round_pr, 'data'=>$cart_items1);
            
	  // :abacus: Get remaining cart count
        $cartCount = DB::table('store_orders')
            ->where('store_approval', $user_id)
            ->where('order_cart_id', 'incart')
            ->count();
	  
	  
        	$message = array('status'=>'1', 'message'=>'Cart_updated', 'data'=>$adata,'cart_count' => $cartCount);
        	return $message;
        }
        else{
			 // :abacus: Get remaining cart count
        $cartCount = DB::table('store_orders')
            ->where('store_approval', $user_id)
            ->where('order_cart_id', 'incart')
            ->count();
	  
			
        	$message = array('status'=>'0', 'message'=>'insertion failed','cart_count' => $cartCount);
        	return $message;
        }
        
        }
       }
    else{
        $cr  = substr(md5(microtime()),rand(0,26),2);
        $cart_id = $val.$val2.$cr;
        $created_at = Carbon::now();
        $ph = DB::table('users')
                  ->select('user_phone','wallet')
                  ->where('id',$user_id)
                  ->first();
        if(!$ph && !empty($user_id)){
            $message = array('status'=>'0', 'message'=>'User not Found');
        	return $message;
        }          
        $user_phone = @$ph->user_phone;
        
    
        $p = DB::table('store_products')
             ->join('product_varient','store_products.varient_id','=','product_varient.varient_id')
            ->join('product','product_varient.product_id','=','product.product_id')
           ->Leftjoin('deal_product','product_varient.varient_id','=','deal_product.varient_id')
           ->where('store_products.varient_id',$varient_id)
        //   ->where('store_products.store_id',$store_id)
           ->first();
           
         $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
           ->where('varient_id',$varient_id)
        //   ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
           ->where('deal_product.valid_to','>',$d->toDateString())
           ->first();    
           
         if($deal){
          $price= $deal->deal_price;    
        }else{
         $price = $p->price;
        } 
        
        $mrpprice = $p->mrp;
        $price2= $price*$qty;
        $pricepr= $price*$qty;
        
            if(str_word_count($repeat_orders)==0){
                    $repeat_orders_days=1;
                }else{
                    $repeat_orders_days=str_word_count($repeat_orders);
                } 
        //$price5=$mrpprice*$qty*$repeat_orders_days; 
        
         $price5=$mrpprice*$qty;
        $cat=DB::table('categories')
             ->join('categories as cat','categories.cat_id', '=', 'cat.parent' )
             ->select('categories.*')
            ->where('cat.cat_id',$p->cat_id)
            ->first();
         
        $tax_p = $cat->tax_per;
        $tax_type =$cat->tax_type;
        $tax_name =$cat->tax_name;
        $tax_price = ($pricepr*$tax_p)/100;
        $price_without_tax=$pricepr-$tax_price;
         if($tax_type==1){
        $price_without_tax= $pricepr;
         $price2=$pricepr+$tax_price;
        
        }else{
        $price_without_tax=$pricepr-$tax_price;
        $price2=$pricepr;
        }
       $var_image = $p->product_image;
        $n =$p->product_name;
      
        $check = DB::table('store_orders')
            ->where('store_approval',$user_id)
            ->where('varient_id',$varient_id)
            ->where('order_cart_id', "incart")
            ->first();
      
     if(!$check){

        $insert = DB::table('store_orders')
                ->insertGetId([
                        'store_id' => $store_id,
                        'varient_id'=>$varient_id,
                        'qty'=>$qty,
                        'product_name'=>$n,
                        'varient_image'=>$var_image,
                        'quantity'=>$p->quantity,
                        'unit'=>$p->unit,
                        'store_approval'=>$user_id,
                        'total_mrp'=>round(($price5),2),
                        'order_cart_id'=>"incart",
                        'order_date'=>$created_at,
                        'repeat_orders'=>trim($repeat_orders),
                        'price'=>round($price2,2),
                        'description'=>$p->description,
                        'tx_per'=>round($tax_p,2),
                        'price_without_tax'=>round($price_without_tax,2),
                        'tx_price'=>round($tax_price,2),
                        'tx_name'=>$tax_name,
                        'type'=>$p->type,
                        'repeated_order_cart'=>$repeated_order_cart,
                        'device_id'=>$device_id,
                        'personalized_message'=>$personalized_message,
                        'delivery_date'=>$delivery_date,
                        'delivery_time'=>$delivery_time,
                        'delivery_type'=>$delivery_type,
                        'egg_eggless'=>$egg_eggless,
                        'flavour'=>$flavour,
                        'other_message'=>$Othermesaage ?? '',
                        ]);
            
            $store_order_id=$insert;            
      
     }
     else{
         
         $dataaaaa = DB::table('store_orders')
                    ->where('store_approval',$user_id)
                    ->where('varient_id',$varient_id)
                    ->where('order_cart_id', "incart")
                    ->first();
                    
          $del = DB::table('store_orders')
            ->where('store_approval',$user_id)
            ->where('varient_id',$varient_id)
            ->where('order_cart_id', "incart")
            ->delete();
     
         $insert = DB::table('store_orders')
                ->insertGetId([
                        'store_id' => $store_id,
                        'varient_id'=>$varient_id,
                        'qty'=>$qty,
                        'product_name'=>$n,
                        'varient_image'=>$var_image,
                        'quantity'=>$p->quantity,
                        'unit'=>$p->unit,
                        'store_approval'=>$user_id,
                        'total_mrp'=>round(($price5),2),
                        'order_cart_id'=>"incart",
                        'repeat_orders'=>trim($repeat_orders),
                        'order_date'=>$created_at,
                        'price'=>round($price2,2),
                        'description'=>$p->description,
                        'tx_per'=>round($tax_p,2),
                        'price_without_tax'=>round($price_without_tax,2),
                        'tx_price'=>round($tax_price,2),
                        'tx_name'=>$tax_name,
                        'type'=>$p->type,
                        'repeated_order_cart'=>$repeated_order_cart,
                        'device_id'=>$device_id,
                        'personalized_message'=>$personalized_message,
                        'delivery_date'=>$delivery_date,
                        'delivery_time'=>$delivery_time,
                        'delivery_type'=>$dataaaaa->delivery_type,
                        'egg_eggless'=>$dataaaaa->egg_eggless,
                        'flavour'=>$dataaaaa->flavour,
                        'other_message'=>$Othermesaage ?? '',
                        ]);
                        
                $store_order_id=$insert;        
         
     }

   
 
  if($insert){
      $del = DB::table('store_orders')
            ->where('store_approval',$user_id)
            ->where('varient_id',$varient_id)
            ->where('qty', 0)
            ->delete();
       $sum = DB::table('store_orders')
                     ->join('store_products', 'store_orders.varient_id','=','store_products.varient_id')
                      ->join('product_varient','store_products.varient_id','=','product_varient.varient_id')
                    ->join('product','product_varient.product_id','=','product.product_id')
                    // ->where('store_products.store_id',$store_id)
                    ->where('store_orders.store_approval',$user_id)
                    ->where('store_orders.order_cart_id', 'incart')
            ->select(DB::raw('SUM(store_orders.total_mrp) as mrp'),DB::raw('SUM(store_orders.price) as sum'),DB::raw('COUNT(store_orders.store_order_id) as count'),DB::raw('SUM(store_orders.tx_price) as sum_tax'),DB::raw('SUM(store_orders.tx_per) as sum_per'))
            ->first();
            
            
         if($sum->count!=0){
            $tax_per_avg =  $sum->sum_per/$sum->count;  
            }else{
                $tax_per_avg=0;
            }
         
           $round_pr= round($tax_per_avg,2);
           $taxtotal = round($sum->sum_tax,2);      
            
       $cart_items1 = DB::table('store_orders')
                     ->join('store_products', 'store_orders.varient_id','=','store_products.varient_id')
                      ->join('product_varient','store_products.varient_id','=','product_varient.varient_id')
                    ->join('product','product_varient.product_id','=','product.product_id')
                   ->select('store_orders.product_name','store_orders.varient_image','store_orders.quantity','store_orders.unit','store_orders.total_mrp','store_products.price','store_orders.qty as cart_qty','store_orders.total_mrp','store_orders.order_cart_id','store_orders.order_date','store_orders.store_approval','store_orders.store_id','store_orders.varient_id','product.product_id', 'store_products.stock','store_orders.tx_per','store_orders.price_without_tax','store_orders.tx_price','store_orders.tx_name','product.product_image','product_varient.description','product.type','store_orders.price as ord_price')
                   ->groupBy('store_orders.product_name','store_orders.varient_image','store_orders.quantity','store_orders.unit','store_products.price','store_orders.total_mrp','store_orders.qty','store_orders.total_mrp','store_orders.order_cart_id','store_orders.order_date','store_orders.store_approval','store_orders.store_id','store_orders.varient_id','product.product_id', 'store_products.stock','store_orders.tx_per','store_orders.price_without_tax','store_orders.tx_price','store_orders.tx_name','product.product_image','product_varient.description','product.type','store_orders.price')
                    // ->where('store_products.store_id',$store_id)
                    ->where('store_orders.store_approval',$user_id)
                    ->where('store_orders.order_cart_id', 'incart')
		              ->orderBy('store_orders.store_order_id','ASC')
                    ->get();
        foreach ($cart_items1 as $cart_itemss) {
                    $a=0;
                
                          $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
           ->where('varient_id',$varient_id)
        //   ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
           ->where('deal_product.valid_to','>',$d->toDateString())
           ->first();  
           
           if($deal){
              $cart_itemss->price= round($deal->deal_price,2);
              
           }else{
               $sp = DB::table('store_products')
           ->where('varient_id',$cart_itemss->varient_id)
        //   ->where('store_id',$store_id)
           ->first();   
               $cart_itemss->price= round($sp->price,2);
            
           }
              if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$cart_itemss->varient_id)
                        //   ->where('store_id',$store_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                $cart = DB::table('store_orders')
                          ->where('varient_id',$cart_itemss->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                        //   ->where('store_id',$store_id)
                          ->first(); 
              
                 
                          
                 if($wishlist) {
                   $cart_itemss->isFavourite='true';  
                 } 
                 else{
                    $cart_itemss->isFavourite='false'; 
                 }
                 if($cart) {
                    $cart_itemss->cart_qty=$cart->qty;  
                 } 
                 else{
                    $cart_itemss->cart_qty=0; 
                 }
                 
                }else{
                $cart_itemss->isFavourite='false'; 
                 $cart_itemss->cart_qty=0;
                }
                  $getrating = DB::table('product_rating')
                          ->where('varient_id',$cart_itemss->varient_id)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$cart_itemss->varient_id)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$cart_itemss->varient_id)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $cart_itemss->avgrating=round($rating,2); 
                    $cart_itemss->countrating=$countrating;
                 } 
                 else{
                     $cart_itemss->avgrating=0; 
                    $cart_itemss->countrating=0;
                 }         
                if($cart_itemss->total_mrp != 0){
                $discountper=100-(($cart_itemss->price*$cart_itemss->cart_qty*100)/$cart_itemss->total_mrp);
            $cart_itemss->discountper=round($discountper,2);
                }else{
                   $cart_itemss->discountper=0;   
                }
    }        
   
      $nearbystore = DB::table('store')
                //   ->where('id',$store_id)
                  ->first();
         
        
        $datee=date('Y-m-d');
        
        //personalized Image & Text Feild 
        
            if(count($personalized_text) > 0){
            for($i=0;$i<count($personalized_text);$i++){
            $insert = DB::table('store_orders_personalized')
            ->insertGetId([
            'store_order_id' => $store_order_id,
            'type'=>'text',
            'name'=>$personalized_text[$i]['name'],
            'value'=>$personalized_text[$i]['value'],
            ]);
            }
            }
            
            $date=date('d-m-Y');
            if($platform != 'web'){
                if(count($personalized_image) > 0){
                    for($i=0;$i<count($personalized_image);$i++){
                        
                    $image = $personalized_image[$i]['value'];
                    $fileName = $image->getClientOriginalName();
                    $fileName = str_replace(" ", "-", $fileName);
                    $image->move('images/personalized/'.$date.'/', $fileName);
                    $filePath='/images/personalized/'.$date.'/'.$fileName;
                     
                    $insert = DB::table('store_orders_personalized')
                    ->insertGetId([
                    'store_order_id'=>$store_order_id,
                    'type'=>'image',
                    'name'=>$personalized_image[$i]['name'],
                    'value'=>$filePath,
                    ]);
                    }
                }
            }else{
               if(count($personalized_image) > 0){
                    for($i=0;$i<count($personalized_image);$i++){
                        
                   
                    $insert = DB::table('store_orders_personalized')
                    ->insertGetId([
                    'store_order_id'=>$store_order_id,
                    'type'=>'image',
                    'name'=>$personalized_image[$i]['name'],
                    'value'=>$personalized_image[$i]['value'],
                    ]);
                    }
                } 
                
            }
        
        
        
        
        
        
        
        $sum1 = round($sum->sum,2);
        $mrppp=round($sum->mrp,2);
        $discountonmrp=$mrppp-$sum1;
        $discountonmrp=round($discountonmrp,2);
        $adata=array('discountonmrp'=>$discountonmrp,'total_price'=>$sum1,'total_mrp'=>$mrppp,'total_items'=>$sum->count,'store_details'=>$nearbystore,'total_tax'=>$taxtotal,'avg_tax'=>$round_pr, 'data'=>$cart_items1);
	  
	  
	  // :abacus: Get remaining cart count
        $cartCount = DB::table('store_orders')
            ->where('store_approval', $request->user_id)
            ->where('order_cart_id', 'incart')
            ->count();
        
        $message = array('status'=>'1', 'message'=>'Cart Updated', 'data'=>$adata,'cart_count' => $cartCount);
        return $message;
        
        }
        else{
			// :abacus: Get remaining cart count
        $cartCount = DB::table('store_orders')
            ->where('store_approval', $request->user_id)
            ->where('order_cart_id', 'incart')
            ->count();
        $message = array('status'=>'0', 'message'=>'insertion failed','cart_count' => $cartCount);
        return $message;
        }
        
        }
 }
 
 public function make_an_order($input,$payment_method)
    {   
        $current=Carbon::now();
        $user_id=$input['user_id'];
        //dd($user_id);
        $getaddress_id=$input['address_id'];
        // $delivery_date=$request->delivery_date;
       // dd($delivery_date);
        $time_slot=!empty($input['time_slot'])?$input['time_slot']:'';
        
         $total_delivery=!empty($input['total_delivery'])?$input['total_delivery']:'';
        $repeat_orders=!empty($input['repeat_orders'])? trim($input['repeat_orders']):'';
        $is_subscription=!empty($input['is_subscription'])? trim($input['is_subscription']):'';
            
        
        $payment_method=$input['payment_method'];
        $payment_status=$input['payment_status'];
        $walletamt=$input['wallet'];
        $payment_id=$input['payment_id'];
        $payment_gateway=$input['payment_gateway'];
        
        $coupon_code=$input['coupon_code'];
        $coupon_amount=$input['coupon_amount'];
        $wallet_amount=$input['wallet_amount'];
        $wallet_amount_new=$input['wallet_amount'];
        $user_id = $input['user_id'];
        $platform = $input['platform'];
        
        
        if(!empty($total_delivery))
        {
        $total_deli=$total_delivery;
        }else
        {
        $total_delivery_d=  DB::table('tbl_total_deliveries')
        ->where('total_deliveries', $total_delivery)
        ->orderBy('id','ASC')
        ->first();
        $total_deli="";  
        }
       
         $ordsssss = DB::table('orders')
             ->where('payment_method', NULL)
             ->where('user_id',$user_id)
             ->get();
         
         foreach($ordsssss as $ordt){
             DB::table('store_orders')
             ->where('order_cart_id', $ordt->cart_id)
             ->delete();
             
             DB::table('subscription_order')
             ->where('cart_id', $ordt->cart_id)
             ->delete();
         } 
         
         $ordelete = DB::table('orders')
             ->where('payment_method', NULL)
             ->where('user_id',$user_id)
             ->delete();
             
        $store =  DB::table('store_orders')
        ->where('store_approval', $user_id)
        ->where('order_cart_id',"incart")
        ->first();
          if($store){    
        $store_id = $store->store_id;
            $store = DB::table('store')
            // ->where('id', $store_id)
            ->first();
          }else{
            $message = array('status'=>'0', 'message'=>'No Items in cart');
        	return $message;  
          }
        $dell = $store->del_range;
        
        $data_array = DB::table('store_orders')
        ->join('store_products', 'store_orders.varient_id','=','store_products.varient_id')
                      ->join('product_varient','store_products.varient_id','=','product_varient.varient_id')
                    ->join('product','product_varient.product_id','=','product.product_id')
                    ->select('store_orders.*')
              ->where('store_orders.store_approval', $user_id)
              ->where('store_orders.order_cart_id',"incart")
              ->get();
       
        $ar= DB::table('address')
            ->select('society','city','city_id','society_id','lat','lng','address_id')
            ->where('user_id', $user_id)
            ->where('address_id', $getaddress_id)
            ->first();
        $ar_id=DB::table('service_area')
              ->where('society_id',@$ar->society_id)
            //   ->where('store_id',$store_id)
              ->first();
       if(!$ar){
           	$message = array('status'=>'0', 'message'=>'Select any Address');
        	return $message;
       }
        $created_at = Carbon::now();
        $price2=0;
        $price5=0;
        $tax_p=0;
        $tax_price=0;
        $pricecheck=0;
        $ph = DB::table('users')
                  ->select('user_phone','wallet')
                  ->where('id',$user_id)
                  ->first();
        $user_phone = $ph->user_phone;
        $all_wallet_amount=$ph->wallet-$wallet_amount_new;
         $data_array = DB::table('store_orders')
              ->where('store_approval', $user_id)
              ->where('order_cart_id',"incart")
              ->get();
     
      foreach ($data_array as $h){
          
        
        $varient_id = $h->varient_id;
        
            $p = DB::table('store_orders')
            ->join('store_products', 'store_orders.varient_id','=','store_products.varient_id')
            ->join('product_varient','store_products.varient_id','=','product_varient.varient_id')
            ->join('product','product_varient.product_id','=','product.product_id')
            ->select('store_orders.*','product.cat_id','product_varient.buying_price')
            ->where('store_orders.order_cart_id','incart')
            ->where('store_orders.varient_id',$varient_id)
            // ->where('store_orders.store_id',$store_id)
            ->where('store_orders.store_approval',$user_id)
            ->first();
        
            $var_image= $p->varient_image; 
      
        $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
           ->where('varient_id',$varient_id)
        //   ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',@$d->toDateString())
           ->where('deal_product.valid_to','>',@$d->toDateString())
           ->first();  
        $order_qty = $h->qty;   
         if($deal){
          $price= $deal->deal_price;    
        }else{
      @$price = @$p->price/$order_qty;
        } 
       
        $mrpprice = $p->total_mrp;
        
        $pricecheck+= $price*$order_qty;
       
        $tax_p+= $p->tx_per;
        $count = DB::table('store_orders')
            ->where('order_cart_id','incart')
           ->where('varient_id',$varient_id)
        //   ->where('store_id',$store_id)
           ->where('store_approval',$user_id)
           ->count();
        $tax_price+=$p->tx_price;
       
      }
      $tax_avg=$tax_p/$count;
      
    //   $min = DB::table('minimum_maximum_order_value')
    //       ->where('store_id', $store_id)
    //       ->first();
    // if($min){       
    //   if($pricecheck<$min->min_value){
    //       $message = array('status'=>'0', 'message'=>'you have to order between '.$min->min_value.' to '.$min->max_value);
    //     	return $message;
    //   }
    //     if($pricecheck>$min->max_value){
    //       $message = array('status'=>'0', 'message'=>'you have to order between '.$min->min_value.' to '.$min->max_value);
    //     	return $message;
    //   }
    // }
    
    
    $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    $val = "";
    for ($i = 0; $i < 6; $i++){
    $val .= $chars[mt_rand(0, strlen($chars)-1)];
    }
    
    $chars2 = "0123456789";
    $val2 = "";
    for ($i = 0; $i < 2; $i++){
    $val2 .= $chars2[mt_rand(0, strlen($chars2)-1)];
    }        
    $cr  = substr(md5(microtime()),rand(0,26),2);
    $cart_group_id = strtoupper($val.$val2.$cr); 
    $tax_price=0;
    
    
        $check_store_orders = DB::table('store_orders')
        ->select(DB::raw('SUM(price) AS total_price'))
        ->where('order_cart_id','incart')
        ->where('store_approval',$user_id)
        ->first();
        $total_price_all_cart =  $check_store_orders->total_price;
        
        
        $check_store_orders_mrp = DB::table('store_orders')
        ->select(DB::raw('SUM(total_mrp) AS total_mrp'))
        ->where('order_cart_id','incart')
        ->where('store_approval',$user_id)
        ->first();
        
        $total_price_all_cart_mrp =  $check_store_orders_mrp->total_mrp;
        
        $deliveryChargess = DB::table('delivery_charge')
        ->where('status', 1)
        ->whereRaw('? BETWEEN minimum_cart_value AND maximum_cart_value', [$total_price_all_cart_mrp])
        ->first();
        
        if(@$deliveryChargess){
        $deliveryCharges=@$deliveryChargess->delivery_charge;
        }else
        {
        $deliveryCharges=0;   
        }

        // $deliveryCharges = DB::table('store_orders')
        // ->join('product_varient', 'store_orders.varient_id', '=', 'product_varient.varient_id')
        // ->join('product', 'product.product_id', '=', 'product_varient.product_id')
        // ->where('order_cart_id', 'incart')
        // ->where('store_approval', $user_id)
        // ->sum('delivery_charges');


        

    $wallet_amount_deduction=$input['wallet_amount'];
    
    foreach ($data_array as $h){
        
        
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
        $cart_id = strtoupper($val.$val2.$cr);  
          
        
        $varient_id = $h->varient_id;
        $p = DB::table('store_orders')
           ->join('store_products', 'store_orders.varient_id','=','store_products.varient_id')
                      ->join('product_varient','store_products.varient_id','=','product_varient.varient_id')
                    ->join('product','product_varient.product_id','=','product.product_id')
                    ->select('store_orders.*','product.delivery_charges','store_products.min_ord_qty','store_products.max_ord_qty','product.cat_id','product_varient.buying_price')
           ->where('store_orders.varient_id',$varient_id)
        //   ->where('store_orders.store_id',$store_id)
           ->where('store_orders.order_cart_id','incart')
            ->where('store_orders.store_approval',$user_id)
           ->first();

                $var_image= @$p->varient_image; 
                $buying_price = @$p->buying_price;
                
                $store_order_id = @$p->store_order_id;
             
            //  $delivery_charges = @$p->delivery_charges;
      
       $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
           ->where('varient_id',$varient_id)
        //   ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',@$d->toDateString())
           ->where('deal_product.valid_to','>',@$d->toDateString())
           ->first();  
         $order_qty = $h->qty;  
         if($deal){
          $price= $deal->deal_price;    
        }else{
      $price = $p->price/$order_qty;
        } 
        if($order_qty < $p->min_ord_qty){
           
            $p_name = $p->product_name."(".@$p->quantity.@$p->unit.")*".$order_qty;
           $message = array('status'=>'0', 'message'=>'you have to order '.$p_name.' quantity between '.$p->min_ord_qty.' to '.$p->max_ord_qty);
        	return $message;
       }
        if($order_qty >$p->max_ord_qty){
            $p_name = $p->product_name."(".@$p->quantity.@$p->unit.")*".$order_qty;
           $message = array('status'=>'0', 'message'=>'you have to order '.$p_name.' quantity between '.$p->min_ord_qty.' to '.$p->max_ord_qty);
        	return $message;
      }
        $mrpprice = $p->total_mrp;
        
       
        $price5+=$mrpprice;
        $unit[] = $p->unit;
        $qty[]= $p->quantity;
        $p_name[] = $p->product_name."(".@$p->quantity.@$p->unit.")*".$order_qty;
        $prod_name = implode(',',$p_name);
        $n =$p->product_name;
        $total_mrp = $p->total_mrp;
        $price1 = $price*$order_qty;
         $price2+= $price1;
         $cat=DB::table('categories')
             ->join('categories as cat','categories.cat_id', '=', 'cat.parent' )
             ->select('categories.*')
            ->where('cat.cat_id',@$p->cat_id)
            ->first();
        $tax_p = $cat->tax_per;
        $tax_type =$cat->tax_type;
        $tax_name =$cat->tax_name;
        $tax_price+= $p->tx_price;
        $price_without_tax=$p->price_without_tax;
       
       $duplicate_check=DB::table('store_orders')
        ->where('varient_id', $varient_id)
        ->where('order_cart_id',$cart_id)
        ->get();
       
      if(count($duplicate_check) == '0'){
       
        $insert = DB::table('store_orders')
                ->insertGetId([
                        'store_id'=> "",
                        'varient_id'=>$varient_id,
                        'qty'=>$order_qty,
                        'product_name'=>$n,
                        'varient_image'=>@$var_image,
                        'quantity'=>$p->quantity,
                        'unit'=>$p->unit,
                        'total_mrp'=>$total_mrp,
                        'order_cart_id'=>$cart_id,
                        'order_date'=>$created_at,
                        //'store_approval'=>$user_id,
                        'repeat_orders'=>$p->repeat_orders,
                        'price'=>$price1,
                        'description'=>$p->description,
                        'type'=>$p->type,
                        'buying_price'=>@$buying_price,
                        'tx_per'=>$p->tx_per,
                        'price_without_tax'=>$p->price_without_tax,
                        'personalized_message'=>$p->personalized_message,
                        'personalized_message' => isset($input['message']) ? $input['message'] : '', // Check if message exists in input
                        'delivery_date'=>$p->delivery_date,
                        'tx_price'=>$p->tx_price,
                        'tx_name'=>$p->tx_name,
                        'egg_eggless'=>$p->egg_eggless,
                        'flavour'=>$p->flavour,
                        'other_message'=>$p->other_message
                        ]);
            
            $store_order_id=$insert;            
                        
        }
   
             
        
        $ar_id=DB::table('service_area')
        ->where('society_id',@$ar->society_id)
        // ->where('store_id',$store_id)
        ->first();
        $delcharge=DB::table('freedeliverycart')
        // ->where('store_id', $store_id)
        ->first();
        
        if($delcharge && $ar_id){         
        if ($delcharge->min_cart_value <= $price2){
        $charge=0;
        }  
        else{
        $charge =$ar_id->delivery_charge;
        }
        }else{
        $charge=0;
        }
        
        
        $total_price=round(($price2 + $charge),2);
        $price_without_delivery=round($price2,2);
        $total_products_mrp=round($price5,2)*1;
        $store_id="";
        
        $total_mrp=($price1);
        
        
        
        $product_varientss=DB::table('product_varient')
        ->where('varient_id', $varient_id)
        ->first();
       
       $product_id=$product_varientss->product_id;
        
        $vendor_products=DB::table('vendor_products')
        ->where('product_id', $product_id)
        ->first();
        
        
        //Delivery Charge 
        if($deliveryCharges)
        {
        $delivery_charges=($total_mrp*$deliveryCharges)/$total_price_all_cart;
        }else
        {
        $delivery_charges=0;    
        }
        
        
        
        
        //coupon discount amount fixed and percentage
        if($coupon_code !=null && ($coupon_code!=0 || $coupon_code!='0')){
        $coupon_details=DB::table('coupon')
        ->where('coupon_code', $coupon_code)
        ->first();
        $total_coupon_dicount_alll=0;
        $total_coupon_dicount=0;
        // if($coupon_details){
        // if($coupon_details->type == 'fixed')
        // {
        // $total_coupon_dicount=($total_mrp*$coupon_amount)/$total_price_all_cart;
        // }else
        // {
        //   $total_coupon_dicount=($total_mrp*$coupon_details->amount)/100; 
        // }
        // }else
        // {
        //   $total_coupon_dicount=0;  
        // }
        // }else{
        //     $total_coupon_dicount=0;
        // }
        
        if($coupon_details)
              {
                 //code if free delivery coupon is applied
                 if($coupon_details->type == 'fixed' && $coupon_amount==0)
                  {
                    $delivery_charges=0; 
                    $deliveryCharges=0;
                    $total_coupon_dicount=0;
                  }
                else
                {
                  if($coupon_details->type == 'fixed')
                  {
                  $total_coupon_dicount=($total_mrp*$coupon_amount)/$total_price_all_cart;
                  }else
                  {
                    $total_coupon_dicount=($total_mrp*$coupon_details->amount)/100; 
                  }
                }
              }
              else
              {
                $total_coupon_dicount=0;  
              }
            }else{
            $total_coupon_dicount=0;
            }
        
        
        
        if($coupon_code == NULL || $coupon_code == ' ')
        {
            
        if($wallet_amount_new > 0)
        {
        $wallet_amount_save=(($total_mrp+$delivery_charges)*$wallet_amount_new)/($total_price_all_cart+$deliveryCharges);
        }else
        {
        $wallet_amount_save=0;  
        } 
        }
        else
        {
            
        // if($coupon_details){    
        // if($coupon_details->type == 'fixed')
        // {
        // $total_coupon_dicount_alll=($total_price_all_cart*$coupon_amount)/$total_price_all_cart;
        // }else
        // {
        //   $total_coupon_dicount_alll=($total_price_all_cart*$coupon_details->amount)/100; 
        // }
        // }
         if($coupon_details){    
        //code if free delivery coupon is applied
        if($coupon_details->type == 'fixed' && $coupon_amount==0)
        {
          $delivery_charges=0;
          $deliveryCharges=0;
          $total_coupon_dicount_alll=0;
        }
        else
        {
          if($coupon_details->type == 'fixed')
          {
          $total_coupon_dicount_alll=($total_price_all_cart*$coupon_amount)/$total_price_all_cart;
          }else
          {
            $total_coupon_dicount_alll=($total_price_all_cart*$coupon_details->amount)/100; 
          }
        }
        }
        
        if($wallet_amount_new > 0)
        {
        $wallet_amount_save=((($total_mrp+$delivery_charges)-$total_coupon_dicount)*$wallet_amount_new)/(($total_price_all_cart-$total_coupon_dicount_alll)+$deliveryCharges);
        }else
        {
        $wallet_amount_save=0;  
        }
        }
        
       
        
        
        
        $delivery_fee_details = DB::table('tbl_delivery_fee')
        ->first();  
        
        $payment_method_value = $payment_method === "Paid" ? "Card" : $payment_method;
        
        
        $total_products_mrp=(($total_mrp+$delivery_charges)-$total_coupon_dicount-$wallet_amount_save);
        if($total_products_mrp > 0)
        {
        $total_products_mrp=$total_products_mrp;    
        }else
        {
        $total_products_mrp=0;
        }
        // echo "<br>";
        // echo $wallet_amount_save."------";
        // echo $total_coupon_dicount."-----";
        // echo $total_products_mrp;
        // die();
        
        
        
       $oo = DB::table('orders')
        ->insertGetId(['cart_id'=>$cart_id,
        // 'total_price'=>round(($price2 + $charge),2),
        // 'price_without_delivery'=>round($price2,2),
        // 'total_products_mrp'=>round($price5,2),
        'total_price'=>$total_mrp,
        'price_without_delivery'=>($total_mrp+$delivery_charges),
        'total_products_mrp'=>$total_products_mrp,
        'delivery_charge'=>$delivery_charges,
        //'user_id'=>$user_id,
        'store_id'=>$vendor_products->store_id,
        'user_id'=>$input['user_id'],
        // 'store_id'=>$store_id,
        'rem_price'=>round(($total_mrp + $delivery_charges),2),
        'order_date'=> $created_at,
        'delivery_date'=>$p->delivery_date,
        // 'delivery_date'=>$request->delivery_date,
        'time_slot'=>$p->delivery_time,
        // 'time_slot'=>$request->time_slot,
        'address_id'=>$getaddress_id,//$ar->address_id,
        'avg_tax_per'=>round($tax_avg,2),
        'total_tax_price'=>round($tax_price,2),
        'total_delivery'=>$total_deli,
        'repeat_orders'=>trim($repeat_orders),
        'is_subscription'=>$is_subscription,
        'paid_by_wallet'=>$wallet_amount_save,
        'rem_price'=>"",
        'payment_status'=>$payment_status,
        'payment_method'=>$payment_method_value,
        'coupon_id'=>$coupon_code,
        'coupon_discount'=>$total_coupon_dicount,
        'group_cart_id'=>$cart_group_id,
        'platform'=>$platform,
        'created_date'=>date('Y-m-d H:i:s')
        ]+ (
          $payment_method === "Paid" ? [
              'tapcustomer_id' => $input['tapcustomer_id'],
              'transaction_status' => $input['transaction_status'],
              'charge_id' => $input['charge_id']
          ] : []
          )
      );
      
        
        $order_id=$cart_group_id;
        // $datess=$delivery_date;
        
        //if($payment_method === "Paid"){
        if(strcasecmp($payment_method, 'Paid') === 0 ){
        DB::table('users')
        ->where('id', $input['user_id'])
        ->update(['tapcustomer_id' => $input['tapcustomer_id']]);
        
        //update logs start
        $current = Carbon::now();
        $userSession = $input['user_id'] . '_' . Carbon::now()->format('Y-m-d H:i:s');
        DB::table('payment_logs')->insert([
        'activity_name' => "payment screen",
        'description' =>  $input['description'],
        'user_id' => $input['user_id'],
        'user_session' => $userSession,
        'timeStamp' => $current
        ]);
        //update logs end
        
        }
        
        
        $storeorderspersonalized = DB::table('store_orders_personalized')
        ->where('store_order_id', $p->store_order_id)
        ->update(['store_order_id' => $store_order_id ]);
        
            
        $ordelete = DB::table('store_orders')
        ->where('store_order_id',$p->store_order_id)
        ->delete();
        
        $ordersuccessed = DB::table('orders')
        ->where('order_id',$oo)
        ->first();
        
        
        
        
        //Payment Histroy Insert 
        
        if($payment_method == 'COD'){
        $payment_status='Pending';    
        }else
        {
        $payment_status='Success';      
        }
        
        //Wallet amount calculation
        
        $wallet_amount_deduction=$wallet_amount_save;
        
         if($wallet_amount_deduction > 0){
            
        $user_wallet_amount=$ph->wallet;
        $total_order_amount=($total_mrp-$total_coupon_dicount)+$delivery_fee_details->delivery_fee;
        if($user_wallet_amount > 0){
            
        $final_wallet_amount_amt=$user_wallet_amount-$wallet_amount_deduction;
        // if($final_wallet_amount > 0)
        // {
        // $final_wallet_amount=$final_wallet_amount;
        // }else
        // {
        // $final_wallet_amount=0;
        // }
        
        
        $final_wallet_amount=$wallet_amount_deduction;
        
        $user_id = $input['user_id'];
        $currentDate=date('Y-m-d');
        
        $wallets_reward = DB::table('wallets')
        ->where('user_id', $user_id)
        ->where('wallet_type', '=', 'Reward Wallet')
        ->where('wallet_expiry_date', '>', $currentDate)
        ->where('status', '=', 'open')
        ->orderBy('wallet_expiry_date', 'ASC')
        ->get();
        
        $wallets_cash = DB::table('wallets')
        ->select('wallets.*', DB::raw('(`wallet_amount` - `used_wallet_amount`) as calamount'))
        ->where('user_id',$user_id)
        ->where('status', 'open')
        ->where('wallet_type', 'Cash Wallet')
        ->having('calamount', '>', 0)
        ->get();
        
        $wallet_amount_deduction_s=$wallet_amount_deduction;
        
        //Reward Wallet
        //Start
        
        if(count($wallets_reward) > 0 && $wallet_amount_deduction_s > 0)
        {

         foreach($wallets_reward as $walletsreward)
         {
            $wallet_cart_id=$walletsreward->cart_id;
            $wallet_cart_ids=explode(",", $wallet_cart_id);
            $data=$cart_id;
            $array[]=$data;
            $order_cart_id=implode(',',$array);
             
            $wallet_amount=($walletsreward->wallet_amount-$walletsreward->used_wallet_amount); 
            
            if($wallet_amount > 0 && $wallet_amount_deduction_s > 0)
            {
              if($wallet_amount >= $total_order_amount && $wallet_amount_deduction_s > $wallet_amount)
              {
                $autual_wallet_used_amt=$total_order_amount;  
                $total_used_amount=$walletsreward->used_wallet_amount+$total_order_amount;
               
                $update_users=DB::table('wallets')
                ->where('wallet_id',$walletsreward->wallet_id)
                ->update(['used_wallet_amount'=>$total_used_amount,'cart_id'=>$order_cart_id]);
                
                $wallet = new Wallet();
                $wallet->user_id =$user_id;
                $wallet->wallet_amount = $total_order_amount;
                $wallet->wallet_description ="";
                $wallet->wallet_name = $walletsreward->wallet_name;  
                $wallet->reward_wallet_id = $walletsreward->wallet_id;
                $wallet->wallet_type = "Deduction"; 
                $wallet->cart_id=$cart_id;
                $wallet->save();
              }else
              {
                
                $wallet_cart_id=$walletsreward->cart_id;
                $wallet_cart_ids=explode(",", $wallet_cart_id);
                $data=$cart_id;
                $array[]=$data;
                $order_cart_id=implode(',',$array);  
                  
                $autual_wallet_used_amt=($walletsreward->wallet_amount-$walletsreward->used_wallet_amount);
                $total_used_amount=$walletsreward->wallet_amount;
                if($autual_wallet_used_amt > $wallet_amount_deduction_s)
                {
                $total_used_amount=$autual_wallet_used_amt-($autual_wallet_used_amt-$wallet_amount_deduction_s);
                }else
                {
                $total_used_amount=$autual_wallet_used_amt;
                }
                
                $wallet_used_amt=($walletsreward->used_wallet_amount+$total_used_amount);
                
                $update_users=DB::table('wallets')
                ->where('wallet_id',$walletsreward->wallet_id)
                ->update(['used_wallet_amount'=>$wallet_used_amt,'cart_id'=>$order_cart_id]);
                $wallet = new Wallet();
                $wallet->user_id =$user_id;
                $wallet->wallet_amount = $total_used_amount;
                $wallet->wallet_description ="";
                $wallet->wallet_name = $walletsreward->wallet_name;  
                $wallet->reward_wallet_id = $walletsreward->wallet_id;
                $wallet->wallet_type = "Deduction"; 
                $wallet->cart_id=$cart_id;
                $wallet->save();
              }
            $wallet_amount_deduction_s=$wallet_amount_deduction_s-$autual_wallet_used_amt;
            }
            
         }
         
        }
        //End
        

        if(count($wallets_cash) > 0 && $wallet_amount_deduction_s > 0)
        {

         foreach($wallets_cash as $walletsreward)
         {  
            $autual_wallet_used_amt=0; 
            $wallet_amount=($walletsreward->wallet_amount-$walletsreward->used_wallet_amount); 
            
            if($wallet_amount > 0 && $wallet_amount_deduction_s > 0)
            {
              if($wallet_amount >= $total_order_amount && $wallet_amount_deduction_s > $wallet_amount)
              {
                
                $wallet_cart_id=$walletsreward->cart_id;
                $wallet_cart_ids=explode(",", $wallet_cart_id);
                $data=$cart_id;
                $array[]=$data;
                $order_cart_id=implode(',',$array); 
                
                $autual_wallet_used_amt=$total_order_amount;  
                $total_used_amount=$walletsreward->used_wallet_amount+$total_order_amount;
                $update_users=DB::table('wallets')
                ->where('wallet_id',$walletsreward->wallet_id)
                ->update(['used_wallet_amount'=>$total_used_amount,'cart_id'=>$order_cart_id]);
                
                $wallet = new Wallet();
                $wallet->user_id =$user_id;
                $wallet->wallet_amount = $total_order_amount;
                $wallet->wallet_description ="";
                $wallet->wallet_name = $walletsreward->wallet_name;  
                $wallet->reward_wallet_id = $walletsreward->wallet_id;
                $wallet->cart_id=$cart_id;
                $wallet->wallet_type = "Deduction";  
                $wallet->save();
              }else
              {
                $wallet_cart_id=$walletsreward->cart_id;
                $wallet_cart_ids=explode(",", $wallet_cart_id);
                $data=$cart_id;
                $array[]=$data;
                $order_cart_id=implode(',',$array); 
                  
                $autual_wallet_used_amt=($walletsreward->wallet_amount-$walletsreward->used_wallet_amount);
                $total_used_amount=$walletsreward->wallet_amount;
                if($autual_wallet_used_amt > $wallet_amount_deduction_s)
                {
                $total_used_amount=$autual_wallet_used_amt-($autual_wallet_used_amt-$wallet_amount_deduction_s);
                }else
                {
                $total_used_amount=$autual_wallet_used_amt;
                }
                
                $wallet_used_amt=($walletsreward->used_wallet_amount+$total_used_amount);
                
                $update_users=DB::table('wallets')
                ->where('wallet_id',$walletsreward->wallet_id)
                ->update(['used_wallet_amount'=>$wallet_used_amt,'cart_id'=>$order_cart_id]);
                $wallet = new Wallet();
                $wallet->user_id =$user_id;
                $wallet->wallet_amount = $total_used_amount;
                $wallet->wallet_description ="";
                $wallet->cart_id=$cart_id;
                $wallet->wallet_name = $walletsreward->wallet_name;  
                $wallet->reward_wallet_id = $walletsreward->wallet_id;
                $wallet->wallet_type = "Deduction";  
                $wallet->save();
              }
            }
            
           $wallet_amount_deduction_s=$wallet_amount_deduction_s-$autual_wallet_used_amt;
         }
         
        }
        //End

        }
        
        
        }
       
        $wallet_amount_deduction=$wallet_amount_deduction-($total_mrp-$total_coupon_dicount)+$delivery_fee_details->delivery_fee;
 }
 
 
        
        
    
    $update_users=DB::table('users')
    ->where('id',$user_id)
    ->update(['wallet'=>$all_wallet_amount]);
 
 
 
 
   
    // $ordersuccessed->discountonmrp=$ordersuccessed->total_products_mrp -$ordersuccessed->price_without_delivery;              
    
    
    
    //SMS & Mail & Notification Code 
    $email = DB::table('notificationby')
    ->select('email','app')
    ->where('user_id',$user_id)
    ->first();
    $q = DB::table('users')
    ->select('email','name','device_id')
    ->where('id',$user_id)
    ->first();
    
    //USER
    
    //Order Place Mail
    $this->orderplaced($cart_group_id);
    //Order Place Notification
    $codorderplaced = $this->codorderplacedinapp($cart_group_id);
    //Order Place SMS
    $orderplacedmsg = $this->ordersuccessfull($cart_group_id,$user_phone);
    
    $this->orderConfirmationWhatsApp($cart_group_id,$user_phone);
    
    //VENDOR
    $this->orderplacedVendor($cart_group_id);
    
        if($payment_method == 'COD'){
        $payment_status='Pending';    
        }else
        {
        $payment_status='Success';      
        }
        
        
        $cartAmount = DB::table('orders')
        ->where('group_cart_id',$cart_group_id)
        ->sum('total_products_mrp');
        
        if((strcasecmp($payment_method, 'COD') === 0)  || (strcasecmp($payment_method, 'Paid') === 0) || (strcasecmp($payment_method, 'Card') === 0) ){
        $payment_deduction = DB::table('tbl_payment_deduction_log')
        ->insertGetId([
        'user_id'=>$input['user_id'],    
        'cart_id'=>$cart_group_id,
        'amount'=>round($cartAmount,2),
        'payment_status'=>$payment_status,
        'payment_method'=>$payment_method,
        'group_cart_id'=>$cart_group_id
        ]); 
        }
        
        if($wallet_amount_new){
        
        $payment_deduction = DB::table('tbl_payment_deduction_log')
        ->insertGetId([
        'user_id'=>$input['user_id'],    
        'cart_id'=>$cart_group_id,
        'amount'=>$wallet_amount_new,
        'payment_status'=>$payment_status,
        'payment_method'=>"Wallet",
        'group_cart_id'=>$cart_group_id
        ]);     
        }
    
    
    if((strcasecmp($payment_method, 'COD') === 0) || (strcasecmp($payment_method, 'Wallet') === 0)  || (strcasecmp($payment_method, 'Paid') === 0) ){
     //kalyani refrel code   
        $user_id=$input['user_id'];
		
		//check for refe if purchase is first
		$getPurchaseCount= DB::table('orders')
                         ->where('user_id', $user_id)
                         ->count();
	
		if($getPurchaseCount==1)
		{
			$referral = DB::table('tbl_referral')
                      ->select('referral_by')
                     ->where('user_id', $user_id)
                     ->first();
			$getWalletAmountOFReferralBy=DB::table('users')
				                        ->select('wallet')
				                        ->where('id',$referral->referral_by)
				                        ->first();
			//update walletAmount
			$walletRefAmount=($getWalletAmountOFReferralBy->wallet)+25;
			$update_users=DB::table('users')
                         ->where('id',$referral->referral_by)
                         ->update(['wallet'=>$walletRefAmount]);
			
			//made entry in wallet for refereel point
			$walletRefeAdd = new Wallet();
               $walletRefeAdd->user_id=$referral->referral_by; 
              $walletRefeAdd->cart_id=$cart_group_id;
              $walletRefeAdd->wallet_amount=25;
              $walletRefeAdd->wallet_description="Referral Amount";
             $walletRefeAdd->wallet_name="Referral Amount";
             $walletRefeAdd->wallet_type='Cash Wallet';
		      $walletRefeAdd->wallet_dis_name="Referral";
                $walletRefeAdd->save();
                
		}
			
		//	end refrel
    //$message = array('status'=>'1', 'message'=>'Order Placed successfully','order_id'=>$order_id);
   $message = array(
    'status'  => '1',
    'message' => 'Order Placed successfully',
    'data'    => array(
        'order_id' => $order_id
    )
);
    return $message;    
    }else{
        
    return $order_id;
    }
    

 }        
 
    public function show_cart(Request $request)
    { 
        $user_id= $request->user_id;
        $device_id= $request->device_id;
        
        $finalMrpPrice=0;
        $cart_items_S = DB::table('store_orders');
        if(!empty($user_id)){
        $cart_items_S->where('store_approval',$user_id);
        }else{
        $cart_items_S->where('store_approval','=',NULL);
        $cart_items_S->where('device_id',$device_id);
        }
        
        $cart_items_S->where('order_cart_id', 'incart');
        $cart_items= $cart_items_S->get();
       
        if(count($cart_items)>0){
            
            $store_s = DB::table('store_orders');
            if(!empty($user_id)){
            $store_s->where('store_approval',$user_id);
            }else{
            $store_s->where('store_approval','=',NULL);    
            $store_s->where('device_id',$device_id);
            }
            $store_s->where('order_cart_id', 'incart');
            $store=$store_s->first();

            $sum_s = DB::table('store_orders');
            $sum_s->join('store_products', 'store_orders.varient_id','=','store_products.varient_id');
            $sum_s->join('product_varient','store_products.varient_id','=','product_varient.varient_id');
            $sum_s->join('product','product_varient.product_id','=','product.product_id');
            // $sum_s->where('store_products.store_id',$store->store_id);
            if(!empty($user_id)){
            $sum_s->where('store_orders.store_approval',$user_id);
            }else{
            $sum_s->where('store_approval','=',NULL);    
            $sum_s->where('store_orders.device_id',$device_id);
            }
            $sum_s->where('store_orders.order_cart_id', 'incart');
            $sum_s->select(DB::raw('SUM(store_orders.total_mrp) as mrp'),DB::raw('SUM(store_orders.price) as sum'),DB::raw('COUNT(store_orders.store_order_id) as count'),DB::raw('SUM(store_orders.tx_price) as sum_tax'),DB::raw('SUM(store_orders.tx_per) as sum_per'));
            $sum=$sum_s->first();
        //   $tax_per_avg =  @$sum->sum_per/@$sum->count; 
           $tax_per_avg =0;
           $round_pr= round($tax_per_avg,2);
           $taxtotal = round($sum->sum_tax,2);
           
            $cart_items1_s = DB::table('store_orders');
            $cart_items1_s->join('store_products', 'store_orders.varient_id','=','store_products.varient_id');
            $cart_items1_s->join('product_varient','store_products.varient_id','=','product_varient.varient_id');
            $cart_items1_s->join('product','product_varient.product_id','=','product.product_id');
            $cart_items1_s->select('store_orders.price as newPrice,product.delivery_charges','store_orders.flavour','store_orders.egg_eggless','store_orders.delivery_type','store_orders.delivery_date','store_orders.delivery_time','store_orders.personalized_message','store_orders.product_name','store_orders.varient_image','store_orders.quantity','store_orders.unit','store_orders.total_mrp','store_products.price', 'store_products.mrp','store_orders.qty as cart_qty','store_orders.total_mrp','store_orders.order_cart_id','store_orders.order_date','store_orders.store_approval','store_orders.store_id','store_orders.varient_id','product.product_id', 'store_products.stock','store_orders.tx_per','store_orders.price_without_tax','store_orders.tx_price','store_orders.tx_name','product.product_image','product.thumbnail','product_varient.description','product.type','store_orders.price as ord_price' ,'store_orders.repeat_orders as repeat_orders','product.delivery as pdelievry','store_orders.other_message');
            $cart_items1_s->groupBy('store_orders.product_name','store_orders.varient_image','store_orders.quantity','store_orders.unit','store_products.price','store_orders.total_mrp','store_orders.qty','store_orders.total_mrp','store_orders.order_cart_id','store_orders.order_date','store_orders.store_approval','store_orders.store_id','store_orders.varient_id','product.product_id', 'store_products.stock','store_orders.tx_per','store_orders.price_without_tax','store_orders.tx_price','store_orders.tx_name','product.product_image','product_varient.description','product.type','store_orders.price');
            // $cart_items1_s->where('store_products.store_id',$store->store_id);
            
            if(!empty($user_id)){
            $cart_items1_s->where('store_orders.store_approval',$user_id);
            }else{
            $cart_items1_s->where('store_approval','=',NULL);    
            $cart_items1_s->where('store_orders.device_id',$device_id);
            }
            
            $cart_items1_s->where('store_orders.order_cart_id', 'incart');
            $cart_items1_s->where('store_orders.qty','>',0);
            $cart_items1=$cart_items1_s->get();
    $delivery_charges=0;
    			foreach ($cart_items1 as &$row) {
    if (!empty($row->other_message)) {
        $row->other_message = json_decode($row->other_message, true);
    }
}
unset($row); // important
    foreach ($cart_items1 as $cart_itemss) {
                    $a=0;
         $d = Carbon::Now(); 
         $varient_id=$cart_itemss->varient_id;
         $store_id=$cart_itemss->store_id;
         $qty=$cart_itemss->cart_qty;
         $p = DB::table('store_products')
             ->join('product_varient','store_products.varient_id','=','product_varient.varient_id')
            ->join('product','product_varient.product_id','=','product.product_id')
           ->where('store_products.varient_id',$varient_id)
        //   ->where('store_products.store_id',$store_id)
           ->first();
          
       
          $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
           ->where('varient_id',$varient_id)
        //   ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
           ->where('deal_product.valid_to','>',$d->toDateString())
           ->first();  
           
         if($deal){
          $price=round($deal->deal_price,2);    
          
        }else{
      $price = round($p->price,2);
        } 
        $cart_itemss->price=$price;
        
       
        $mrpprice = $p->mrp;
        $price2= $price*$qty;
         $pricepr= $price*$qty;
        $price5=$mrpprice*$qty;
          $cat=DB::table('categories')
             ->join('categories as cat','categories.cat_id', '=', 'cat.parent' )
             ->select('categories.*')
            ->where('cat.cat_id',$p->cat_id)
            ->first();
        $tax_p = $cat->tax_per;
        $tax_type =$cat->tax_type;
        $tax_name =$cat->tax_name;
        $tax_price = ($pricepr*$tax_p)/100;
         if($tax_type==1){
        $price_without_tax= $pricepr;
         $price2=$pricepr+$tax_price;
        
        }else{
        $price_without_tax=$pricepr-$tax_price;
        $price2=$pricepr;
        }
         $finalMrpPrice=$finalMrpPrice+$pricepr;

            //   dd($new_price, $tax_price);
                $update_s=DB::table('store_orders');
                $update_s->where('varient_id',$cart_itemss->varient_id);
               
                if($user_id){
                $update_s->where('store_approval',$user_id);
                }else{
                $update_s->where('store_approval','=',NULL);    
                $update_s->where('device_id',$device_id);
                }
                $update_s->where('order_cart_id',"incart");
                $update=$update_s->update(['price'=>round($price2,2),'total_mrp'=>round($price5,2)]);
              
              
         
              
              if(( $device_id != NULL) || ($request->user_id != NULL && !empty($request->user_id))){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$cart_itemss->varient_id)
                          ->where('user_id',$request->user_id)
                        //   ->where('store_id',$store->store_id)
                          ->first();
                    
                    $cart_s = DB::table('store_orders');
                    $cart_s->where('varient_id',$cart_itemss->varient_id);
                    // $cart_s->where('store_approval',$request->user_id);
                    $cart_s->where('order_cart_id','incart');
                    if(!empty($user_id)){
                    $cart_s->where('store_approval',$user_id);
                    }else{
                    $cart_s->where('store_approval','=',NULL);    
                    $cart_s->where('device_id',$device_id);
                    }
                    //   ->where('store_id',$store->store_id)
                    $cart=$cart_s->first(); 
                     
                 
                          
                 if($wishlist) {
                   $cart_itemss->isFavourite='true';  
                 } 
                 else{
                    $cart_itemss->isFavourite='false'; 
                 }
                 if($cart) {
                    $cart_itemss->cart_qty=$cart->qty;  
                 } 
                 else{
                    $cart_itemss->cart_qty=0; 
                 }
                 
                }else{
                $cart_itemss->isFavourite='false'; 
                 $cart_itemss->cart_qty=0;
                }
                 $getrating = DB::table('product_rating')
                          ->where('varient_id',$cart_itemss->varient_id)
                        //   ->where('store_id',$store->store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$cart_itemss->varient_id)
                        //   ->where('store_id',$store->store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$cart_itemss->varient_id)
                        //   ->where('store_id',$store->store_id)
                          ->avg('rating'); 
                    $cart_itemss->avgrating=round($rating,2); 
                    $cart_itemss->countrating=$countrating;
                 } 
                 else{
                     $cart_itemss->avgrating=0; 
                    $cart_itemss->countrating=0;
                 }   
                // if($cart_itemss->mrp != 0){
                // //$discountper=100-(($cart_itemss->price*$cart_itemss->cart_qty*100)/$cart_itemss->total_mrp);
                // $discountper=100-(($cart_itemss->price*100)/$cart_itemss->mrp);
                
                // //$cart_itemss->discountper=round($discountper,2);
                // $cart_itemss->discountper=round($discountper,0);
                // }else{
                //   $cart_itemss->discountper=0;   
                // }
                $cart_itemss->discountper=null;  
               if($cart_itemss->delivery_date){
            $delivery_date=$cart_itemss->delivery_date;
            $current_date=date('Y-m-d');
            
            // Create a new instance of Carbon
            $ipAddress = $request->ip();
            
            $client = new Client();
            $response = $client->get("http://ip-api.com/json/{$ipAddress}");
            if ($response->getStatusCode() == 200) {
            $data_ss = json_decode($response->getBody());
            $timezone = $data_ss->timezone;
            } else {
            $timezone = "";
            }
            
            $carbon = new Carbon();
            $carbon->setTimezone($timezone);
        
            $current_time = Carbon::now($timezone);
            $current_timenew = $current_time->format('h:i a');
            $current_time_carbon = Carbon::createFromFormat('h:i a', $current_timenew, $timezone);
            $five_pm = Carbon::createFromFormat('h:i a', '05:00 pm', $timezone);
            $four_pm = Carbon::createFromFormat('h:i a', '04:00 pm', $timezone);

            $eight_pm = Carbon::createFromFormat('h:i a', '08:00 pm', $timezone);
            
            $currentDateTime = new DateTime($current_time_carbon);
            $setDateTime = new DateTime($five_pm);  
            
            $tomorrow = Carbon::now()->setTimezone($timezone)->addDay()->toDateString();
            $ddate = $cart_itemss->delivery_date;
            $formatteddDate =$ddate;
            $provideddeliveryDate =$formatteddDate;
            $noon = Carbon::createFromFormat('h:i a', '12:00 pm', $timezone);
            $eleven_pm = Carbon::createFromFormat('h:i a', '11:00 pm', $timezone);
            $time_parts = explode(' - ', $cart_itemss->delivery_time);
            $start_time = $time_parts[0];
            //$start_time_carbon = Carbon::createFromFormat('h:i a', $start_time, $timezone);
            
            // if($cart_itemss->delivery_type == 3 && $delivery_date > $current_date ){
            //     if ($provideddeliveryDate->isSameDay($tomorrow) && $current_time_carbon->greaterThanOrEqualTo($eleven_pm) && $start_time_carbon->lessThan($noon)){
            //          $is_time_valid=1;
            //     }else{
                     $is_time_valid=0;
               // }
    
            // }elseif($cart_itemss->delivery_type == 2 && $delivery_date >= $current_date ){
            //     if ($current_time_carbon->greaterThan($four_pm)) {
            //           $is_time_valid=1;
            //     }else if ($current_time_carbon->greaterThan($noon)) {
            //         if($start_time_carbon->greaterThan($noon) && $start_time_carbon->lessThan($eight_pm)){
            //             $is_time_valid=0;    
            //         }else{
            //             $is_time_valid=1;
            //         }
            //     }elseif ($current_time_carbon->lessThan($noon)) {
            //         if($start_time_carbon->greaterThanOrEqualTo($noon)){
            //           $is_time_valid=0;    
            //         }else{
            //             $is_time_valid=1;
            //         }
            
            //     }else{
            //         $is_time_valid=0;    
            //     }
            // }elseif($cart_itemss->delivery_type == 1  && ($currentDateTime < $setDateTime))
            // {
            // $is_time_valid=0;    
            // }
            // else
            // {
            // $is_time_valid=1;
            // }
            
            $cart_itemss->is_time_valid=$is_time_valid; 

                // $delivery_charges=$delivery_charges+$cart_itemss->delivery_charges;
                $delivery_charges += isset($cart_itemss->delivery_charges) 
    ? $cart_itemss->delivery_charges 
    : 0;

                // array_push($result, $cart_itemss);
			   }
		                
    }                
                    
            $nearbystore = DB::table('store')
                //   ->where('id',$store->store_id)
                  ->first();
        
        $delivery_fee_details = DB::table('tbl_delivery_fee')
        ->first();     
        $datee=date('Y-m-d');
        
        
        
        
        // $delivery_fee=($delivery_fee_details->delivery_fee * count($cart_items1));
        //$delivery_fee=$delivery_charges;

  
      
    // $delivery_fee_discount=(50 * count($cart_items1));
    $delivery_fee_discount=0;
    $mrppp=round($sum->mrp,2);
    $sum1 = round($sum->sum,2);
    $discountonmrp=$mrppp-$sum1;
    $discountonmrp=round($discountonmrp,2);
    
    $deliveryCharges = DB::table('delivery_charge')
    ->whereRaw('? BETWEEN minimum_cart_value AND maximum_cart_value', [$finalMrpPrice])
    ->where('status',"1")
    ->first();
    
    // if(@$deliveryCharges){
    // $delivery_fee=@$deliveryCharges->delivery_charge;
    //  }else
    //  {
    //  $delivery_fee=0;   
    //  }
    
    $max_cart_value=DB::table('delivery_charge')
                       ->where('status', 1)
                      ->max('maximum_cart_value');
	
    if(@$deliveryCharges){
    $delivery_fee=@$deliveryCharges->delivery_charge;
    $valueForShopping=$max_cart_value-$finalMrpPrice;
    $deliveryFreemessage="Add AED " .$valueForShopping." more to get free delivery";
    }else
    {
     $delivery_fee=0;  
     $valueForShopping=0; 
     $deliveryFreemessage='';
    }
    
    //User Wallet Balance 
    
    $user_details= DB::table('users')
    ->select('user_phone','wallet')
    ->where('id',$user_id)
    ->first();
    if($user_id){
    $wallet_balance=$user_details->wallet;
    $total_price=$sum1+$delivery_fee;
    
    $afterdisProductamt=$total_price-$wallet_balance;
    
    if($afterdisProductamt > 0)
    {
    $wallet_rem_balance=0;
    $wallet_used_balance=$wallet_balance;
    $afterdisProductamt=$afterdisProductamt;
    }else
    {
    
    $wallet_rem_balance=abs($afterdisProductamt);
    $wallet_used_balance=$total_price;
    $afterdisProductamt=0;
    }
    }else
    {
     $wallet_rem_balance=0; 
     $wallet_used_balance=0;
     $afterdisProductamt=0;
    }
    
      // Fetch COD status
$cod_setting = DB::table('cod_settings')->first();
$cod_active = 'Yes';

if ($cod_setting && $cod_setting->cod_status) {
    $cod_active = $cod_setting->cod_status;
}

  


    
    $adata=array(
        'discountonmrp'=>$discountonmrp,
        'total_price'=>$sum1+$delivery_fee,
        'total_mrp'=>$mrppp,
        'total_items'=>$sum->count,
        'total_tax'=>$taxtotal,
        'avg_tax'=>$round_pr, 
        'delivery_charge'=>$delivery_fee,
        'delivery_charge_discount'=>$delivery_fee_discount,
        'subscription_fee'=>0.00,
        'store_details'=>$nearbystore,
        'wallet_rem_balance'=>$wallet_rem_balance,
        'wallet_used_balance'=>$wallet_used_balance,
        'afterdisproductamt'=>$afterdisProductamt,
        'order_coupon_amount'=>0,
        'cod_active'=>$cod_active,
         'deliveryFreemessage'=>$deliveryFreemessage,
         'finalMrpPrice'=>$finalMrpPrice,
        'data'=>$cart_items1);
         
         
         
         //Frequently Bought Together


        $prod_random =  DB::table('store_products')
        ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
        ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
        ->join ('categories', 'categories.cat_id', '=', 'product.cat_id')
        // ->where('product.cat_id', $cat_id)
        //   ->where('product.is_subscription', $is_subscription)
        //   ->where('store_products.store_id', $store_id)
        ->where('store_products.price','!=',NULL)
        ->where('product.hide',0)
        ->where('product.approved',1)
        ->where('categories.status','!=',3)
        ->inRandomOrder()
        ->paginate(10);
         
        $prodrandom = $prod_random->unique('product_id'); 
        
        
         $prod_1 = NULL;
        foreach($prodrandom as $storedandom)
        {
           
                $prod_1[] = $storedandom; 
            
        }


if($prod_1 != NULL){
   $result =array();
   $o = 0;
   $p = 0;
   $q = 0;
   $z = 0;
          
            
 foreach($prod_1 as $prodss) {

            $prodss->stock=100;   
            $a=0;
            $d = Carbon::Now(); 
            $deal = DB::table('deal_product')
           ->where('varient_id',$prodss->varient_id)
        //   ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
           ->where('deal_product.valid_to','>',$d->toDateString())
           ->first();  
           
           if($deal){
              $prodss->price= round($deal->deal_price,2);
              
           }else{
               $sp = DB::table('store_products')
           ->where('varient_id',$prodss->varient_id)
        //   ->where('store_id',$store_id)
           ->first();   
               $prodss->price= round($sp->price,2);
            
           }
              if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$prodss->varient_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                          
                // $cart = DB::table('store_orders')
                //           ->where('varient_id',$prodss->varient_id)
                //           ->where('store_approval',$request->user_id)
                //           ->where('order_cart_id','incart')
                //         //   ->where('store_id',$store_id)
                //           ->first(); 
                          
                
                $cart_s = DB::table('store_orders');
                $cart_s->where('varient_id',$prodss->varient_id);
                // $cart_s->where('store_approval',$request->user_id);
                $cart_s->where('order_cart_id','incart');
                if(!empty($user_id)){
                $cart_s->where('store_approval',$user_id);
                }else{
                $cart_s->where('store_approval','=',NULL);     
                $cart_s->where('device_id',$device_id);
                }
                //   ->where('store_id',$store->store_id)
                $cart=$cart_s->first();           
                
                          
                 if($wishlist) {
                   $prodss->isFavourite=true;  
                 } 
                 else{
                    $prodss->isFavourite=false; 
                 }
                 if($cart) {
                    $prodss->cart_qty=$cart->qty;  
                 } 
                 else{
                    $prodss->cart_qty=0; 
                 }
                 
                }else{
                $prodss->isFavourite=false; 
                 $prodss->cart_qty=0;
                }
                $getrating = DB::table('product_rating')
                          ->where('varient_id',$prodss->varient_id)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$prodss->varient_id)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prodss->varient_id)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $prodss->avgrating=$rating; 
                    $prodss->countrating=$countrating;
                 } 
                 else{
                    $prodss->avgrating=0; 
                    $prodss->countrating=0;
                 }         
                 
                // if($prodss->mrp != 0){
                // $discountper=100-(($prodss->price*100)/$prodss->mrp);
                // //$prodss->discountper=round($discountper,2);
                // $prodss->discountper=round($discountper);
                // }else{
                //   $prodss->discountper=0;  
                // }
                $prodss->discountper=null;  
                array_push($result, $prodss);

                $app = json_decode($prodss->product_id);
                $apps = array($app);
                $app =  DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                 ->Leftjoin('deal_product','product_varient.varient_id','=','deal_product.varient_id')
                         ->select('store_products.store_id','store_products.stock','product_varient.varient_id', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity')
                        //  ->where('store_products.store_id', $store_id)
                        ->whereIn('product_varient.product_id', $apps)
                        ->where('store_products.price','!=',NULL)
                         ->where('product_varient.approved',1)
                        ->get();

                 $app = $app->unique('varient_id');         
                $images = DB::table('product_images')
                ->select('image')
                 ->whereIn('product_id', $apps)
                  ->orderBy('type','DESC')
                 ->get();
                if(count($images)>0){
                    $result[$q]->images = $images;
                    $q++; 
                }else{
                    $images = DB::table('product')
                 ->select('product_image as image')    
                 ->whereIn('product_id', $apps)
                 ->get();
                 
                  $result[$q]->images = $images;
                    $q++; 
                    
                }
                $tag = DB::table('tags')
                 ->whereIn('product_id', $apps)
                ->get();
                $result[$p]->tags = $tag;  
                $p++;
                
        foreach($app as $aa){ 
           
         $app[$a]->stock=100;
         $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
           ->where('varient_id',$aa->varient_id)
        //   ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
           ->where('deal_product.valid_to','>',$d->toDateString())
           ->first();  
           
           if($deal){
              $app[$a]->price= round($deal->deal_price,2);
              
           }else{
               $sp = DB::table('store_products')
           ->where('varient_id',$aa->varient_id)
        //   ->where('store_id',$store_id)
           ->first();   
               $app[$a]->price= round($sp->price,2);
            
           }

                     $app[$a]->deal_price=0;
               $app[$a]->valid_from=" ";
               $app[$a]->valid_to=" ";
              if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$aa->varient_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                // $cart = DB::table('store_orders')
                //           ->where('varient_id',$aa->varient_id)
                //           ->where('store_approval',$request->user_id)
                //           ->where('order_cart_id','incart')
                //         //   ->where('store_id',$store_id)
                //           ->first(); 
                          
                $cart_s = DB::table('store_orders');
                $cart_s->where('varient_id',$aa->varient_id);
                // $cart_s->where('store_approval',$request->user_id);
                $cart_s->where('order_cart_id','incart');
                if(!empty($user_id)){
                $cart_s->where('store_approval',$user_id);
                }else{
                $cart_s->where('store_approval','=',NULL);     
                $cart_s->where('device_id',$device_id);
                }
                //   ->where('store_id',$store->store_id)
                $cart=$cart_s->first();           
                          
                          
                     
                 
                          
                 if($wishlist) {
                    $app[$a]->isFavourite=true;  
                 } 
                 else{
                    $app[$a]->isFavourite=false; 
                 }
                 if($cart) {
                    $app[$a]->cart_qty=$cart->qty;  
                 } 
                 else{
                    $app[$a]->cart_qty=0; 
                 }
                 
                }else{
                 $app[$a]->isFavourite=false; 
                  $app[$a]->cart_qty=0;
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
                    $app[$a]->avgrating=$rating; 
                    $app[$a]->countrating=$countrating;
                 } 
                 else{
                     $app[$a]->avgrating=0; 
                    $app[$a]->countrating=0;
                 }   
                if($aa->mrp != 0){
                   $discountper=100-(($aa->price*100)/$aa->mrp);
                   //$app[$a]->discountper=round($discountper,2);
                   $app[$a]->discountper=round($discountper);
                }else{
                    $app[$a]->discountper=0;   
                }
                $app[$a]->discountper=null;   
            $a++;
            }
         
         
          $result[$z]->varients = $app;
            $z++; 
             
            }
 }    
        
            
            
            
            
            
            
        $message = array('status'=>'1', 'message'=>'cart_items','data'=>$adata,'frequentlyboughttogether_product'=>$prod_1,);
        return $message;
        }
        else{
        $message = array('status'=>'0', 'message'=>'No Items in Cart');
        return $message;
        }
    }

        
  public function del_frm_cart(Request $request)
    { 
        $user_id= $request->user_id;
        $store_id = $request->store_id;
        $varient_id = $request->varient_id;
        $cart_items = DB::table('store_orders')
                    ->where('store_approval',$user_id)
                    ->where('order_cart_id', 'incart')
                    ->where('varient_id', $varient_id)
                    ->delete();
         
                        
        if($cart_items){
            $cart_items2 = DB::table('store_orders')
                    ->where('store_approval',$user_id)
                    ->where('order_cart_id', 'incart')
                    ->get();
              $sum = DB::table('store_orders')
                     ->join('store_products', 'store_orders.varient_id','=','store_products.varient_id')
                      ->join('product_varient','store_products.varient_id','=','product_varient.varient_id')
                    ->join('product','product_varient.product_id','=','product.product_id')
                    // ->where('store_products.store_id',$store_id)
                    ->where('store_orders.store_approval',$user_id)
                    ->where('store_orders.order_cart_id', 'incart')
            ->select(DB::raw('SUM(store_orders.total_mrp) as mrp'),DB::raw('SUM(store_orders.price) as sum'),DB::raw('COUNT(store_orders.store_order_id) as count'),DB::raw('SUM(store_orders.tx_price) as sum_tax'),DB::raw('SUM(store_orders.tx_per) as sum_per'))
            ->first();
            
        //   $tax_per_avg =  $sum->sum_per/$sum->count; 
        $tax_per_avg=0;
           $round_pr= round($tax_per_avg,2);
           $taxtotal = round($sum->sum_tax,2);
            
          
  $datee=date('Y-m-d');
   
   $sum1 = round($sum->sum,2);
   $discountonmrp=$sum->mrp-$sum1;
   $discountonmrp=round($discountonmrp,2);
   $data=array('discountonmrp'=>$discountonmrp,'total_price'=>$sum1,'total_items'=>$sum->count, 'data'=>$cart_items2,'total_tax'=>$taxtotal,'avg_tax'=>$round_pr, 'data'=>$cart_items1);
   
            $message = array('status'=>'1', 'message'=>'Product has been removed from cart', 'data'=>$data);
        	return $message;
        }
        else{
        	$message = array('status'=>'0', 'message'=>'insertion failed');
        	return $message;
        }
        }      
        
   public function check_cart(Request $request)
    { 
        $user_id= $request->user_id;
        $store_id = $request->store_id;
        $cart_items = DB::table('store_orders')
                    ->where('store_approval',$user_id)
                    ->where('order_cart_id', 'incart')
                    ->get();
        if(count($cart_items)>0){
        $store =  DB::table('store_orders')
              ->where('store_approval', $user_id)
              ->where('order_cart_id',"incart")
              ->first();
              
        $store_id1 = $store->store_id;
    
        if ($store_id != $store_id){
            $message = array('status'=>'1', 'message'=>'your previous cart items will be cleared when you are going to order from new store.');
        	return $message; 
            
        }
        else{
             $message = array('status'=>'0', 'message'=>'enter to store');
        	return $message; 
        }
        }else{
              $message = array('status'=>'0', 'message'=>'enter to store');
        	return $message; 
        }
        }
        
        
     public function clear_cart(Request $request)
    { 
        $user_id= $request->user_id;
        $cart_items = DB::table('store_orders')
                    ->where('store_approval',$user_id)
                    ->where('order_cart_id', 'incart')
                    ->delete();
        
    
        if ($cart_items){
            $message = array('status'=>'1', 'message'=>'your cart has been cleared.');
        	return $message; 
            
        }
        else{
             $message = array('status'=>'0', 'message'=>'nothing in cart');
        	return $message; 
        }
        }    
         
   
    public function re_ordercart(Request $request)
    {   
        $current = Carbon::now();
        $cart_id=$request->cart_id;
        $user_id=$request->user_id;
        $created_at = Carbon::now();
         $orde = DB::table('orders')
            ->where('cart_id',$cart_id)
             ->first();
           if($orde){    
        $store_id = $orde->store_id;
            $store = DB::table('store')
    //   ->where('id', $store_id)
       ->first();
          }else{
            $message = array('status'=>'0', 'message'=>'No Cart Found');
        	return $message;  
          }
             
        $store_orders =  DB::table('store_orders')
             ->where('order_cart_id',$cart_id)
              ->get();
        
          
        $order_status = "incart";
       foreach($store_orders as $h){
           
        $varient_id = $h->varient_id;
        $p = DB::table('store_products')
             ->join('product_varient','store_products.varient_id','=','product_varient.varient_id')
            ->join('product','product_varient.product_id','=','product.product_id')
           ->where('store_products.varient_id',$varient_id)
        //   ->where('store_products.store_id',$store_id)
           ->first();
           $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
           ->where('varient_id',$varient_id)
        //   ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
           ->where('deal_product.valid_to','>',$d->toDateString())
           ->first();   
           
         if($deal){
          $price= $deal->deal_price;  
           
        }else{
      $price = $p->price;
        } 
       
       $qty=$h->qty;
        $mrpprice = $p->mrp;
        $price2= $price*$qty;
         $pricepr= $price*$qty;
        $price5=$mrpprice*$qty;
         
        $cat=DB::table('categories')
             ->join('categories as cat','categories.cat_id', '=', 'cat.parent' )
             ->select('categories.*')
            ->where('cat.cat_id',$p->cat_id)
            ->first();
        $tax_p = $cat->tax_per;
        $tax_type =$cat->tax_type;
        $tax_name =$cat->tax_name;
        
         if($tax_type==1){
        $tax_price = ($pricepr*$tax_p)/100;     
        $price_without_tax= $pricepr;
         $price2=$pricepr+$tax_price;
        
        }else{
        $tax_price = $pricepr-($pricepr/(100+$tax_p)*100);        
        $price_without_tax=$pricepr-$tax_price;
        $price2=$pricepr;
        }
       $var_image = $p->product_image;
        $n =$p->product_name;
        if($h->qty <= $p->stock){
        $check = DB::table('store_orders')
            ->where('store_approval',$user_id)
            ->where('varient_id',$varient_id)
            ->where('order_cart_id', "incart")
            ->first();
      
     if(!$check){

        $insert = DB::table('store_orders')
                ->insertGetId([
                        'store_id' => $store_id,
                        'varient_id'=>$varient_id,
                        'qty'=>$qty,
                        'product_name'=>$n,
                        'varient_image'=>$var_image,
                        'quantity'=>$p->quantity,
                        'unit'=>$p->unit,
                        'store_approval'=>$user_id,
                        'total_mrp'=>round($price5,2),
                        'order_cart_id'=>"incart",
                        'order_date'=>$created_at,
                        'repeat_orders'=>trim($repeat_orders),
                        'price'=>round($price2,2),
                        'description'=>$p->description,
                         'buying_price'=>$p->buying_price,
                        'tx_per'=>$tax_p,
                        'price_without_tax'=>round($price_without_tax,2),
                        'tx_price'=>round($tax_price,2),
                        'tx_name'=>$tax_name,
                        'type'=>$p->type]);
                        
            $store_order_id=$insert;            
      
     }
     else{
          $del = DB::table('store_orders')
            ->where('store_approval',$user_id)
            ->where('varient_id',$varient_id)
            ->where('order_cart_id', "incart")
            ->delete();
     
         $insert = DB::table('store_orders')
                ->insertGetId([
                        'store_id' => $store_id,
                        'varient_id'=>$varient_id,
                        'qty'=>$qty,
                        'product_name'=>$n,
                        'varient_image'=>$var_image,
                        'quantity'=>$p->quantity,
                        'unit'=>$p->unit,
                        'store_approval'=>$user_id,
                        'total_mrp'=>round($price5,2),
                        'order_cart_id'=>"incart",
                        'order_date'=>$created_at,
                        'repeat_orders'=>trim($repeat_orders),
                        'price'=>round($price2,2),
                        'description'=>$p->description,
                        'tx_per'=>round($tax_p,2),
                        'price_without_tax'=>round($price_without_tax,2),
                        'buying_price'=>$p->buying_price,
                        'tx_price'=>round($tax_price,2),
                        'tx_name'=>$tax_name,
                        'type'=>$p->type]);
            
            $store_order_id=$insert;            
         
     }
  }
}
   
 
  if($insert){
      $del = DB::table('store_orders')
            ->where('store_approval',$user_id)
            ->where('varient_id',$varient_id)
            ->where('qty', 0)
            ->delete();
    
          $sum = DB::table('store_orders')
                     ->join('store_products', 'store_orders.varient_id','=','store_products.varient_id')
                      ->join('product_varient','store_products.varient_id','=','product_varient.varient_id')
                    ->join('product','product_varient.product_id','=','product.product_id')
                    // ->where('store_products.store_id',$store_id)
                    ->where('store_orders.store_approval',$user_id)
                    ->where('store_orders.order_cart_id', 'incart')
            ->select(DB::raw('SUM(store_orders.total_mrp) as mrp'),DB::raw('SUM(store_orders.price) as sum'),DB::raw('COUNT(store_orders.store_order_id) as count'),DB::raw('SUM(store_orders.tx_price) as sum_tax'),DB::raw('SUM(store_orders.tx_per) as sum_per'))
            ->first();
            
        //   $tax_per_avg =  $sum->sum_per/$sum->count; 
        $tax_per_avg=0;
           $round_pr= round($tax_per_avg,2);
           $taxtotal = round($sum->sum_tax,2);

         
            
      $cart_items1 = DB::table('store_orders')
             ->join('store_products', 'store_orders.varient_id','=','store_products.varient_id')
              ->join('product_varient','store_products.varient_id','=','product_varient.varient_id')
            ->join('product','product_varient.product_id','=','product.product_id')
           ->select('store_orders.product_name','store_orders.varient_image','store_orders.quantity','store_orders.unit','store_products.price','store_orders.qty','store_orders.total_mrp','store_orders.order_cart_id','store_orders.order_date','store_orders.store_approval','store_orders.store_id','store_orders.varient_id','product.product_id', 'store_products.stock','store_orders.tx_per','store_orders.price_without_tax','store_orders.tx_price','store_orders.tx_name','product.product_image','product_varient.description','product.type')
            ->groupBy('store_orders.product_name','store_orders.varient_image','store_orders.quantity','store_orders.unit','store_products.price','store_orders.qty','store_orders.total_mrp','store_orders.order_cart_id','store_orders.order_date','store_orders.store_approval','store_orders.store_id','store_orders.varient_id','product.product_id', 'store_products.stock','store_orders.tx_per','store_orders.price_without_tax','store_orders.tx_price','store_orders.tx_name','product.product_image','product_varient.description','product.type')
            // ->where('store_products.store_id',$store_id)
            ->where('store_orders.store_approval',$user_id)
            ->where('store_orders.order_cart_id', "incart")
            ->get();
        foreach ($cart_items1 as $cart_itemss) {
                    $a=0;
                  $deal = DB::table('deal_product')
           ->where('varient_id',$cart_itemss->varient_id)
        //   ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
           ->where('deal_product.valid_to','>',$d->toDateString())
           ->first();  
           
           if($deal){
              $cart_itemss->price= round($deal->deal_price,2);
              
           }else{
               $sp = DB::table('store_products')
           ->where('varient_id',$cart_itemss->varient_id)
        //   ->where('store_id',$store_id)
           ->first();   
               $cart_itemss->price = round($sp->price,2);

           }
                
              if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$cart_itemss->varient_id)
                        //   ->where('store_id',$store_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                $cart = DB::table('store_orders')
                          ->where('varient_id',$cart_itemss->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                        //   ->where('store_id',$store_id)
                          ->first(); 
                   
                 
                          
                 if($wishlist) {
                   $cart_itemss->isFavourite='true';  
                 } 
                 else{
                    $cart_itemss->isFavourite='false'; 
                 }
                 if($cart) {
                    $cart_itemss->cart_qty=$cart->qty;  
                 } 
                 else{
                    $cart_itemss->cart_qty=0; 
                 }
                 
                }else{
                $cart_itemss->isFavourite='false'; 
                 $cart_itemss->cart_qty=0;
                }
                 $getrating = DB::table('product_rating')
                          ->where('varient_id',$cart_itemss->varient_id)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$cart_itemss->varient_id)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$cart_itemss->varient_id)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $cart_itemss->avgrating=round($rating,2); 
                    $cart_itemss->countrating=$countrating;
                 } 
                 else{
                     $cart_itemss->avgrating=0; 
                    $cart_itemss->countrating=0;
                 }     
                if($cart_itemss->total_mrp != 0){
                $discountper=100-(($cart_itemss->price*100)/$cart_itemss->total_mrp);
            $cart_itemss->discountper=round($discountper,2);
                }else{
                   $cart_itemss->discountper=0;   
                }
    }        
   
      $nearbystore = DB::table('store')
                //   ->where('id',$store_id)
                  ->first();
         
  
    $datee=date('Y-m-d');
  
  $sum1 = round($sum->sum,2);
  $mrppp=round($sum->mrp,2);
  $discountonmrp=$mrppp-$sum1;
  $discountonmrp=round($discountonmrp,2);
  $adata=array('discountonmrp'=>$discountonmrp,'total_price'=>$sum1,'total_mrp'=>$mrppp,'total_items'=>$sum->count,'store_details'=>$nearbystore,'total_tax'=>$taxtotal,'avg_tax'=>$round_pr, 'data'=>$cart_items1);
     
     

      
        	$message = array('status'=>'1', 'message'=>'Added order Products to cart which are available in stock', 'data'=>$adata);
        	return $message;
        }
        else{
        	$message = array('status'=>'0', 'message'=>'insertion failed');
        	return $message;
        }
        
}
    
    public function bulk_add_to_cart(Request $request)
    {
        $cart_json = $request->cart_json;  
        foreach($cart_json as $row)
        { 
            $user_id=$row['user_id'];
            // dd($row['user_id']);
            $content = new Request
                ([
                    'user_id' => $row['user_id'],
                    'qty' => $row['qty'],
                    'store_id' => $row['store_id'],
                    'varient_id' => $row['varient_id'],
                    'special' => $row['special'],
                    //'repeated_order_cart' =>$row['repeated_order_cart'],
                    'repeated_order_cart' =>'',
                    'delivery_date' =>$row['delivery_date'],
                    'delivery_time' =>$row['delivery_time'],
                    'personalized_message' =>$row['personalized_message'],
                    'repeat_orders' => trim(str_replace(' ', '', $row['repeat_orders'])),
                ]);
            $this->add_to_cart($content);
        }
       
		// :abacus: Get remaining cart count
        $cartCount = DB::table('store_orders')
            ->where('store_approval', $user_id)
            ->where('order_cart_id', 'incart')
            ->count();

        if($cart_json){
        	$message = array('status'=>'1', 'message'=>'Cart Updated', 'data'=>$cart_json,'cart_count' => $cartCount);
        	return $message;
        }
        else{
        	$message = array('status'=>'0', 'message'=>'insertion failed','cart_count' => $cartCount);
        	return $message;
        }
    }
    
    
    //Payment 
    
    
     public function payment_request(Request $request){
        $payment_method=$request->payment_method;
        $cart_total=$request->total_mrp;

        $input = $request->all();
        // print_r($input);
        
    //   die();
        $cart_items_S = DB::table('store_orders');
        $cart_items_S->where('store_approval',$input['user_id']);
        $cart_items_S->where('order_cart_id', 'incart');
        $cart_items= $cart_items_S->get();
       
                        
        if(count($cart_items)>0){
   
   
        // if($payment_method == 'COD' || $payment_method == 'Wallet'){
        if((strcasecmp($payment_method, 'COD') === 0) || (strcasecmp($payment_method, 'Wallet') === 0)  || (strcasecmp($payment_method, 'Paid') === 0)){
            $payment_method=$payment_method;
            
            
            $response = $this->make_an_order($input,$payment_method);
            return $response;
        }elseif((strcasecmp($payment_method, 'tabby') === 0)){
          $user = DB::table('users')->where('id',$input['user_id'])->first();

          $client = new \GuzzleHttp\Client();
          $response = $client->request('POST', 'https://api.tap.company/v2/charges', [
            'body' => '{"amount":'.$input['total_mrp'].',"currency":"AED","customer_initiated":true,"threeDSecure":true,"save_card":false,"description":"Test Description","metadata":{"coupon_code":"'.$input['coupon_code'].'","coupon_amount":"'.$input['coupon_amount'].'","user_id":"'.$input['user_id'].'","address_id":"'.$input['address_id'].'","payment_method":"'.$input['payment_method'].'","payment_status":"'.$input['payment_status'].'","wallet":"'.$input['wallet'].'","payment_id":"'.$input['payment_id'].'","payment_gateway":"'.$input['payment_gateway'].'","wallet_amount":"'.$input['wallet_amount'].'","platform":"'.$input['platform'].'"},"reference":{"transaction":"txn_01","order":""},"receipt":{"email":true,"sms":true},"customer":{"first_name":"'.$user->name.'","middle_name":"","last_name":"","email":"'.$user->email.'","phone":{"country_code":971,"number":"'.$user->user_phone.'"}},"source":{"id":"src_tabby.installement"},"redirect":{"url":"'.url('api/payment-response').'"}}',
            'headers' => [
              'Authorization' => 'Bearer '.env('TAP_PAYMENT_API_KEY'),
              'accept' => 'application/json',
              'content-type' => 'application/json',
            ],
          ]);
          $payment_response = json_decode($response->getBody(), true);
          // echo "<pre>";print_r($payment_response);echo "</pre>";
         
          $message = array('status'=>'1', 'message'=>'Payment URL','data' => !empty($payment_response['transaction'])?$payment_response['transaction']['url']:'');

          return $message;


        }else{

            $user = DB::table('users')->where('id',$input['user_id'])->first();

            $client = new \GuzzleHttp\Client();
            $response = $client->request('POST', 'https://api.tap.company/v2/charges', [
              'body' => '{"amount":'.$input['total_mrp'].',"currency":"AED","customer_initiated":true,"threeDSecure":true,"save_card":false,"description":"Test Description","metadata":{"coupon_code":"'.$input['coupon_code'].'","coupon_amount":"'.$input['coupon_amount'].'","user_id":"'.$input['user_id'].'","address_id":"'.$input['address_id'].'","payment_method":"'.$input['payment_method'].'","payment_status":"'.$input['payment_status'].'","wallet":"'.$input['wallet'].'","payment_id":"'.$input['payment_id'].'","payment_gateway":"'.$input['payment_gateway'].'","wallet_amount":"'.$input['wallet_amount'].'","platform":"'.$input['platform'].'"},"reference":{"transaction":"txn_01","order":""},"receipt":{"email":true,"sms":true},"customer":{"first_name":"'.$user->name.'","middle_name":"","last_name":"","email":"'.$user->email.'","phone":{"country_code":971,"number":"'.$user->user_phone.'"}},"source":{"id":"src_all"},"redirect":{"url":"'.url('api/payment-response').'"}}',
              'headers' => [
                'Authorization' => 'Bearer '.env('TAP_PAYMENT_API_KEY'),
                'accept' => 'application/json',
                'content-type' => 'application/json',
              ],
            ]);
            $payment_response = json_decode($response->getBody(), true);
            // echo "<pre>";print_r($payment_response);echo "</pre>";
           
            $message = array('status'=>'1', 'message'=>'Payment URL','data' => !empty($payment_response['transaction'])?$payment_response['transaction']['url']:'');

            return $message;
        }
        }
        else{
        $message = array('status'=>'0', 'message'=>'No Items in Cart');
        return $message;
        }
        
        
    }
    
    
     public function payment_callback(Request $request){
        $client = new \GuzzleHttp\Client();

        $response = $client->request('GET', 'https://api.tap.company/v2/charges/'.$request->tap_id, [
          'headers' => [
            'Authorization' => 'Bearer '.env('TAP_PAYMENT_API_KEY'),
            'accept' => 'application/json',
          ],
        ]);

        $payment_response = json_decode($response->getBody(), true);

        if(!empty($payment_response['status'])){
            // $order_id = $payment_response['reference']['order'];

            $order_status = 'Pending';
            if($payment_response['status'] == 'CAPTURED'){

                $order_id = $this->make_an_order($payment_response['metadata'],'Card');

                DB::table('orders')->where('group_cart_id', $order_id)->update(array('order_status' => $order_status, 'payment_status' => 'success','charge_id' =>$payment_response['id']));  

                //  return Redirect::to('https://byyu.com/admin/success/'.$order_id);
                return Redirect::to('https://byyu.com/success/');
                // return Redirect::to('https://esganalytix.com/website-new/success');
            }else{
                return Redirect::to('https://byyu.com/failed/');
                // return Redirect::to('https://esganalytix.com/website-new/failed');
                
                
            }

        }

        

    }      
    
    public function payment_logs(Request $request)
    {
       

      $current = Carbon::now();
      $userSession = $request->user_id . '_' . Carbon::now()->format('Y-m-d H:i:s');
      // Insert a new record
                DB::table('payment_logs')->insert([
                    'activity_name' => $request->activity_name,
                    'description' => $request->description,
                    'user_id' => $request->user_id,
                    'user_session' => $userSession,
                    'timeStamp' => $current

                ]);
                $message= 'Payment log added successfully';

            

            return response()->json(['status'=>1,'message' => $message], 200);
    } 
    
    public function getmessages(Request $request)
    {
     $getevents=DB::table('tbl_events')
     ->where('status',1)
     ->where('platform','web')
     ->get();
     $array_eventss=array();
     foreach($getevents as $geteventss)
     {
 
    $getevents_message=DB::table('tbl_event_message')
    ->select('tbl_event_message.*')
    ->join('tbl_events','tbl_events.id','=','tbl_event_message.event_id')
    ->where('event_id','=',$geteventss->id)
    ->where('tbl_events.platform','web')
    ->get();

      $array_eventss[]=array(
          'id'=>$geteventss->id,
          'event_name'=>$geteventss->event_name,
          'event_description'=>$geteventss->event_description,
          'event_banner_img'=>$geteventss->event_banner_img,
          'colorcode'=>$geteventss->colorcode,
          'events_message'=>$getevents_message
          );
     }
 
     $message = array('status'=>'1', 'message'=>'Message Details', 'data'=>$array_eventss);
     return $message;
 
 
 }
    
	
public function remove_from_cart(Request $request)
{
    $user_id = $request->input('user_id');
    $varient_id = $request->input('varient_id');

    try {
        // Delete the matching record from store_orders
        $deleted = DB::table('store_orders')
            ->where('store_approval', $user_id)
            ->where('varient_id', $varient_id)
            ->where('order_cart_id', 'incart') // Optional: to ensure only cart items are affected
            ->delete();

        if ($deleted) {
            return response()->json([
                'status' => 1,
                'message' => 'Item removed from cart successfully',
            ]);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'No matching item found in cart',
            ]);
        }
    } catch (\Exception $e) {
        return response()->json([
            'status' => 0,
            'message' => 'Error removing item from cart',
            'error' => $e->getMessage(),
        ]);
    }
}
	
public function update_cart(Request $request)
{
    $user_id = $request->input('user_id');
    $cart = $request->input('cart_items', []); // array of items
	$type = $request->input('type');

    if (empty($user_id) || empty($cart)) {
		
		// 🗑️ Delete the item if quantity is zero
		DB::table('store_orders')
			->where('store_approval', $user_id)
			->where('order_cart_id', 'incart')
			->delete();
		
		 // 🧮 Get remaining cart count
        $cartCount = DB::table('store_orders')
            ->where('store_approval', $user_id)
            ->where('order_cart_id', 'incart')
            ->count();
		
        return response()->json([
            'status' => 0,
			'cart_count' => $cartCount,
            'message' => 'Missing user_id or cart data',
        ], 400);
    }

    try {
        // 🔹 Collect all variant IDs from request
        $varientIds = collect($cart)->pluck('varient_id')->filter()->toArray();

        // 🔹 Loop through incoming cart items
        foreach ($cart as $item) {
            $varient_id = $item['varient_id'] ?? null;
            $qty = $item['qty'] ?? 1;
            $price = $item['price'] ?? 0;

            if ($varient_id) {
                if ($qty == 0) {
                    // 🗑️ Delete the item if quantity is zero
                    DB::table('store_orders')
                        ->where('store_approval', $user_id)
                        ->where('varient_id', $varient_id)
                        ->where('order_cart_id', 'incart')
                        ->delete();
                } else {
                    // 🔄 Update existing item
                    DB::table('store_orders')
                        ->where('store_approval', $user_id)
                        ->where('varient_id', $varient_id)
                        ->where('order_cart_id', 'incart')
                        ->update([
                            'qty' => $qty,
                            'price' => DB::raw("$qty * $price"),
                            'total_mrp' => DB::raw("$qty * $price"),
                            'order_date' => now(),
                        ]);
                }
            }
        }

		
        // 🧹 Delete all other items not included in the cart
        if (!empty($varientIds) && $type == 'popup') {
            DB::table('store_orders')
                ->where('store_approval', $user_id)
                ->where('order_cart_id', 'incart')
                ->whereNotIn('varient_id', $varientIds)
                ->delete();
        }

		 // 🧮 Get remaining cart count
        $cartCount = DB::table('store_orders')
            ->where('store_approval', $user_id)
            ->where('order_cart_id', 'incart')
            ->count();
		
        return response()->json([
            'status' => 1,
            'message' => 'Cart updated successfully',
			'cart_count' => $cartCount,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 0,
            'message' => 'Error updating cart',
            'error' => $e->getMessage(),
        ], 500);
    }
}

	
	
public function saveStoreOrders(Request $request)
    {
        $orders = $request->all();

        // Validate request
        if (!is_array($orders) || count($orders) === 0) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid data format or empty order list.',
            ], 400);
        }

        $insertedOrders = [];

        try {
			// Get user_id from first array element
			$userId = $orders[0]['user_id'] ?? null;

			if ($userId) {
				// Delete old records for this user
				DB::table('store_orders')->where('store_approval', $userId)->where('order_cart_id', 'incart')->delete();
			}
            foreach ($orders as $order) {

                // Insert into store_orders table
                $orderId = DB::table('store_orders')->insertGetId([
                    'qty' => $order['qty'],
                    'varient_id' => $order['varient_id'],
                    'product_name' => $order['product_name'],
                    'price' => $order['product_price']*$order['qty'],
					'total_mrp'=> $order['product_price']*$order['qty'],
                    'varient_image' => $order['product_image'] ?? null,
                    'device_id' =>"",
                    'delivery_type'=>3,
                    'delivery_date' => $order['delivery_date'] ?? null,
                    'delivery_time' => $order['delivery_time'] ?? null,
                    'egg_eggless' => $order['egg_eggless'] ?? null,
                    'flavour' => $order['flavour'] ?? null,
                    'store_approval'=> $order['user_id'] ?? null,
                    'order_cart_id' => 'incart',
                    'order_date' => now(),
                ]);
            }

            return response()->json([
                'status' => true,
                'message' => 'Orders saved successfully.',
                'inserted_orders' => $insertedOrders,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error saving orders: ' . $e->getMessage(),
            ], 500);
        }
    }
	
	

   
   
}
