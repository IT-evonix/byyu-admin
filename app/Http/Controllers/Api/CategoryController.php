<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Carbon\Carbon;
use GuzzleHttp\Client;
use DateTime;
use DateTimeZone;


class CategoryController extends Controller
{

  public function product_images(Request $request){
      $prod_id = $request->product_id;
                
      $images = DB::table('product_images')
                 ->where('product_id', $prod_id)
                  ->orderBy('type','DESC')
                 ->get();

      if(count($images)>0){
         $message = array('status'=>'1', 'message'=>'Product Images', 'data'=>$images);
            return $message;
      }
      else{
          $prod_id = $request->product_id;
                
      $images = DB::table('product')
                 ->where('product_id', $prod_id)
                 ->get();
         if(count($images)>0){
         $message = array('status'=>'1', 'message'=>'Product Images', 'data'=>$images);
            return $message;
          }
          else{
              $message = array('status'=>'0', 'message'=>'no images found', 'data'=>$images);
            return $message;
          }
      }

}
    public function getneareststore(Request $request)
    {
        $lat = $request->lat;
        $lng = $request->lng;
        $store_id='';
        
        
        if($lat != NULL  && $lng != NULL )
        {
        
        $nearbystores = DB::select('select `store`.`phone_number`, `store`.`store_opening_time`, `store`.`store_closing_time`, `store`.`del_range`, `store`.`device_id`, `store`.`id`, `store`.`store_name`, `store`.`store_status`, `store`.`inactive_reason`, `store`.`lat`, `store`.`lng`, `store`.`store_opening_time`, `store`.`store_closing_time`, `store`.`city`, `store`.`city_id`, 6371 * acos(cos(radians('.$lat.')) 
        * cos(radians(store.lat)) 
        * cos(radians(store.lng) - radians('. $lng.')) 
        + sin(radians('. $lat.')) 
        * sin(radians(store.lat))) AS distance from `store` inner join `store_products` on `store`.`id` = `store_products`.`store_id` inner join `product_varient` on `store_products`.`varient_id` = `product_varient`.`varient_id` inner join `product` on `product_varient`.`product_id` = `product`.`product_id` where `store`.`store_status` = 1 group by `store`.`phone_number`, `store`.`store_opening_time`, `store`.`store_closing_time`, `store`.`del_range`, `store`.`device_id`, `store`.`id`, `store`.`store_name`, `store`.`store_status`, `store`.`inactive_reason`, `store`.`lat`, `store`.`lng`, `store`.`store_opening_time`, `store`.`store_closing_time`, `store`.`city`, `store`.`city_id` having distance < del_range order by `del_range` asc limit 1');
        if(!empty($nearbystores))
        {
            
        foreach($nearbystores as $nearstores)
        {
        $store_id=$nearstores->id;
        }
       
        }else
        {
          $store_ids= DB::table('store')
           ->where('city','Dubai')
           ->first();
          $store_id= $store_ids->id;  
        }
       
      $nearbystore = DB::table('store')
                  ->join ('store_products', 'store.id', '=', 'store_products.store_id')
                      ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                    ->select('store.phone_number','store.store_opening_time','store.store_closing_time','store.del_range','store.device_id','store.id','store.store_name','store.store_status','store.inactive_reason','store.lat','store.lng','store.store_opening_time','store.store_closing_time','store.city','store.city_id',DB::raw("6371 * acos(cos(radians(".$lat . ")) 
                    * cos(radians(store.lat)) 
                    * cos(radians(store.lng) - radians(" . $lng . ")) 
                    + sin(radians(" .$lat. ")) 
                    * sin(radians(store.lat))) AS distance"))
                 ->groupBy('store.phone_number','store.store_opening_time','store.store_closing_time','store.del_range','store.device_id','store.id','store.store_name','store.store_status','store.inactive_reason','store.lat','store.lng','store.store_opening_time','store.store_closing_time','store.city','store.city_id')  
                  ->orderBy('distance')
                  ->where('store.store_status',1)
                  ->where('store.id',$store_id)
                  ->first();
    
    
    if($nearbystore){    
    $o_t = date('Y-m-d h:i a', strtotime($nearbystore->store_opening_time)); 
	 $c_t = date('Y-m-d h:i a', strtotime($nearbystore->store_closing_time));        
    $nearbystore->store_opening_time=$o_t;
	$nearbystore->store_closing_time=$c_t;	
     if($nearbystore->del_range >= $nearbystore->distance)  {  
           if($nearbystore->store_status == 1){
            $message = array('status'=>'1', 'message'=>'Store Found at your location', 'data'=>$nearbystore);
            return $message;
           }
           else{
                $message = array('status'=>'2', 'message'=>'Store Is Closed', 'data'=>$nearbystore);
            return $message;
           }
        }
        else{
              $cities= DB::table('city')
                    ->join('store', 'city.city_name', '=', 'store.city')
                       ->join ('store_products', 'store.id', '=', 'store_products.store_id')
                      ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                     ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                    ->select('city.city_name')
                    ->groupBy('city.city_name')
                  ->get();
          foreach($cities as $city){        
        $c_name[] = $city->city_name;
        $city_name = implode(',',$c_name);    
          }        
                  
            
            $message = array('status'=>'0', 'message'=>'We are not delivering your area. We service in Dubai only');
            return $message;
        }    

    }
    else{
         $cities= DB::table('city')
                    ->join('store', 'city.city_name', '=', 'store.city')
                    ->select('city.city_name')
                    ->groupBy('city.city_name')
                  ->get();
                  
       foreach($cities as $city){        
        $c_name[] = $city->city_name;
        $city_name = implode(',',$c_name);    
          }           
                  
                  
            
           $message = array('status'=>'0', 'message'=>'We are not delivering your area. we service in '.$city_name.' only');
            return $message;
        }    
        
        } else
        {
        $message = array('status'=>'0', 'message'=>'Please allow user location permission to check deliverable product');
        return $message;
        }    

        
        
    }


  public function oneapi(Request $request)
    {
       $d = Carbon::Now();
       $store_id = $request->store_id;
       $is_subscription = $request->is_subscription;

        $topcat = DB::table('categories')
        ->select('categories.*')
        ->groupBy('categories.title','categories.cat_id','categories.image', 'categories.description')
        ->where('categories.parent', 0)
        ->whereIn('status',['1','2'])
        ->orderBy('categories.sequence_list','ASC')
        ->limit(7)
        ->get();
        $topsix= $topcat->unique('cat_id');        
        
        $categoriesDetails = DB::table('categories')
        ->select('*')
        ->where('status','2')
        ->get();
        $arryID=array();
        foreach($categoriesDetails as $categoriesDetail)
        {
        $arryID[]=$categoriesDetail->cat_id;   
        }
        
        $categoriesss =DB::table('categories')
        ->select('*')
        ->whereIn('cat_id',$arryID)
        ->orderBy('sequence_list','ASC')
        ->get();
        $catsss_array=array();
        
        foreach($categoriesss as $catsss)
        {
            
        $categories_details = DB::table('categories')
        ->select('*')
        ->where('parent',$catsss->cat_id)
        ->get();
        
        $arry=array();
        foreach($categories_details as $categoriesdetails)
        {
        $arry[]=$categoriesdetails->cat_id;   
        }
         
      
        //////recentselling///////
        
        $recentsellings = DB::table('store_products')
        ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
        ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
        ->Leftjoin ('store_orders', 'product_varient.varient_id', '=', 'store_orders.varient_id') 
        ->Leftjoin ('orders', 'store_orders.order_cart_id', '=', 'orders.cart_id')
        ->Leftjoin ('deal_product', 'product_varient.varient_id', '=', 'deal_product.varient_id')
        ->select('store_products.store_id','product.is_subscription','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.delivery','product.type',DB::raw('count(store_orders.varient_id) as count'))
        ->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type')
        // ->where('store_products.store_id', $store_id)
        ->whereIn('product.cat_id',$arry)
        ->where('product.hide','!=',1)
        // ->orderBy('product.product_id','DESC')
        ->inRandomOrder() // This will order the results randomly
        ->limit(10)
        ->get();


       $prodsd = $recentsellings->unique('product_id'); 
        
        
         $recentselling = NULL;
        foreach($prodsd as $store)
        {
           
                $recentselling[] = $store; 
            
        } 
         
        $result =array(); 
         if($recentselling != NULL && count($recentsellings) != '0' && !empty($recentsellings) != 0 ){
             
         
            $j = 0;
            $l=0;
            $k=0;
            $m=0;
           
        foreach ($recentselling as $prods) {
            
        //  $prods->stock=100;     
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
               @$prods->price= round(@$sp->price,2);
            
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
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $prods->avgrating=$rating; 
                    $prods->countrating=$countrating;
                 } 
                 else{
                     $prods->avgrating=0; 
                    $prods->countrating=0;
                 }         
                if($prods->mrp != 0){
                $discountper=100-(($prods->price*100)/$prods->mrp);
                //$prods->discountper=round($discountper,2);
                $prods->discountper=round($discountper);
                }else{
                   $prods->discountper=0;   
                }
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

        //  $app1[$a]->stock=100;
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
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $app1[$a]->avgrating=$rating; 
                    $app1[$a]->countrating=$countrating;
                 } 
                 else{
                     $app1[$a]->avgrating=0; 
                    $app1[$a]->countrating=0;
                 }     
              if($aa->mrp != 0){
               $discountper=100-(($aa->price*100)/$aa->mrp);
               //$app1[$a]->discountper=round($discountper,2);
               $app1[$a]->discountper=round($discountper);
                }else{
                    $app1[$a]->discountper=0;   
                }
          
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
                  ->orderBy('type','DESC')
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
        } 
        
        
        $categoriesssssss =DB::table('categories')
        ->select('*')
        ->where('cat_id',$catsss->cat_id)
        ->first();
        
        
        
         $catsss_array[]=array(
             "cat_name"=>$categoriesssssss->title,
             "cat_id"=>$catsss->cat_id,
             "product_list"=>$result
             );
        }
         
    
    $banner = DB::table('banner')
    ->select('*')
    ->limit('6')
    ->get();

            
    $filter1 = $request->byname;
    if($filter1 != NULL){
       $filter=$filter1; 
    }else{
      $filter='asc';  
    }
      $filter2 = $request->latest;
    if($filter2 != NULL){
       $filter3=$filter2; 
    }else{
      $filter3='asc';  
    }
	
	
        //////deal product//////
        $deal_products = NULL;
        
        //////whatsnew//////
        $new = NULL;

       //////top selling///////////
       $topsellings = DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                  ->Leftjoin ('store_orders', 'store_products.varient_id', '=', 'store_orders.varient_id') 
                  ->Leftjoin ('orders', 'store_orders.order_cart_id', '=', 'orders.cart_id')
                  ->Leftjoin ('deal_product', 'product_varient.varient_id', '=', 'deal_product.varient_id')
                  ->select('store_products.store_id','product.cat_id','product.is_subscription','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product.thumbnail','product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type',DB::raw('count(store_orders.varient_id) as count'))
                  //->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type')
                  ->groupBy('product.cat_id')
                //   ->where('store_products.store_id', $store_id)
                //   ->where('product.is_subscription', $is_subscription)
                  ->where('deal_product.deal_price', NULL)
                  ->where('store_products.price','!=',NULL)
                  ->where('product.hide','!=',1)
                //   ->orderBy('count','desc')
                //   ->orderBy('product.product_name',$filter)
                //   ->orderBy('store_products.p_id',$filter3)
                  ->limit(15)
                  ->get();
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
            //   $prods->stock=100;  
              $a=0;
               $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
           ->where('varient_id',$prods->varient_id)
        //   ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
           ->where('deal_product.valid_to','>',$d->toDateString())
           ->first();
           
           
            $categoriesss = DB::table('categories')
           ->where('cat_id',$prods->cat_id)
           ->first();
           
           

           //maruti new code
           
           $prods->product_name=$categoriesss->title;
           
           
           if($deal){
              $prods->price= round($deal->deal_price,2);
              
           }else{
               $sp = DB::table('store_products')
           ->where('varient_id',$prods->varient_id)
        //   ->where('store_id',$store_id)
           ->first();   
               $prods->price= round(@$sp->price,2);
            
           } 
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
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $prods->avgrating=$rating; 
                    $prods->countrating=$countrating;
                 } 
                 else{
                     $prods->avgrating=0; 
                    $prods->countrating=0;
                 }        
                if($prods->mrp != 0){
                $discountper=100-(($prods->price*100)/$prods->mrp);
                //$prods->discountper=round($discountper,2);
                $prods->discountper=round($discountper);
                }else{
                   $prods->discountper=0;   
                }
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

            // $app1[$a]->stock=100;   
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
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $app1[$a]->avgrating=$rating; 
                    $app1[$a]->countrating=$countrating;
                 } 
                 else{
                     $app1[$a]->avgrating=0; 
                    $app1[$a]->countrating=0;
                 }        
              if($aa->mrp != 0){
               $discountper=100-(($aa->price*100)/$aa->mrp);
               //$app1[$a]->discountper=round($discountper,2);
               $app1[$a]->discountper=round($discountper);
                }else{
                    $app1[$a]->discountper=0;   
                }
          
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
                  ->orderBy('type','DESC')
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
    }
    
    //////////spot selling//////////////////
    $spots = NULL;
    
    
    //// Category Wise //////
        
  
         
    //////recentselling///////
    $recentsellings = DB::table('store_products')
    ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
    ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
    ->Leftjoin ('store_orders', 'product_varient.varient_id', '=', 'store_orders.varient_id') 
    ->Leftjoin ('orders', 'store_orders.order_cart_id', '=', 'orders.cart_id')
    ->Leftjoin ('deal_product', 'product_varient.varient_id', '=', 'deal_product.varient_id')
    ->select('store_products.store_id','product.is_subscription','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type',DB::raw('count(store_orders.varient_id) as count'))
    ->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type')
    //   ->where('store_products.store_id', $store_id)
    //   ->where('product.is_subscription', $is_subscription)
    ->orderByRaw('RAND()')
    ->where('deal_product.deal_price', NULL)
    ->where('product.hide','!=',1)
    ->where('store_products.price','!=',NULL)
    ->orderBy('product.product_name',$filter)
    ->orderBy('store_products.p_id',$filter3)
    ->limit(8)
    ->get();
    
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
    //  $prods->stock=100;     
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
    ->where('product_rating.status',2)
    //   ->where('store_id',$store_id)
    ->get(); 
    if(count($getrating)>0) {
    $countrating = DB::table('product_rating')
    ->where('varient_id',$prods->varient_id)
    ->where('product_rating.status',2)
    //   ->where('store_id',$store_id)
    ->count();
    $rating = DB::table('product_rating')
    ->where('varient_id',$prods->varient_id)
    ->where('product_rating.status',2)
    //   ->where('store_id',$store_id)
    ->avg('rating'); 
    $prods->avgrating=$rating; 
    $prods->countrating=$countrating;
    } 
    else{
    $prods->avgrating=0; 
    $prods->countrating=0;
    }         
    if($prods->mrp != 0){
    $discountper=100-(($prods->price*100)/$prods->mrp);
    //$prods->discountper=round($discountper,2);
    $prods->discountper=round($discountper);
    }else{
    $prods->discountper=0;   
    }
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
    
    //  $app1[$a]->stock=100;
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
    $app1[$a]->price= round(@$sp->price,2);
    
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
    ->where('product_rating.status',2)
    //   ->where('store_id',$store_id)
    ->get(); 
    if(count($getrating)>0) {
    $countrating = DB::table('product_rating')
    ->where('varient_id',$aa->varient_id)
    ->where('product_rating.status',2)
    //   ->where('store_id',$store_id)
    ->count();
    $rating = DB::table('product_rating')
    ->where('varient_id',$aa->varient_id)
    ->where('product_rating.status',2)
    //   ->where('store_id',$store_id)
    ->avg('rating'); 
    $app1[$a]->avgrating=$rating; 
    $app1[$a]->countrating=$countrating;
    } 
    else{
    $app1[$a]->avgrating=0; 
    $app1[$a]->countrating=0;
    }     
    if($aa->mrp != 0){
    $discountper=100-(($aa->price*100)/$aa->mrp);
    //$app1[$a]->discountper=round($discountper,2);
    $app1[$a]->discountper=round($discountper);
    }else{
    $app1[$a]->discountper=0;   
    }
    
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
    ->orderBy('type','DESC')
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
    }

        /////homecategories//////
        $cat=NULL;
        
        if($recentselling != NULL){
         $recent_selling = $recentselling;
          }else{
             $recent_selling=array();  
          }
          if($topselling != NULL){
         $top_selling =$topselling;
          }else{
              $top_selling=array();
          }
          
          if($new != NULL){
         $whatsnew =$new;
          }
          else{
            $whatsnew =array();  
          }
          
         if($deal_products != NULL){
         $deal = $deal_products;
         }else{
          $deal =array();
          
         }
         
           if($spots != NULL){
         $spotlight =$spots;
          }else{
              $spotlight=NULL;
          }
         
            $subscripton_details=array('is_subscription'=>1,
            'message'=>"");
            
            $popupdata="";
        
        $ipAddress = $request->ip();
        $client = new Client();
        $response = $client->get("http://ip-api.com/json/{$ipAddress}");
        if ($response->getStatusCode() == 200){
        $data_ss = json_decode($response->getBody());
        $timezone = $data_ss->timezone;
        $current_Date = now()->setTimezone($timezone)->format('Y-m-d');
        }
        
        $events_details_app=DB::table('tbl_events')
        ->where('status',1)
        ->where('start_date', '<=', $current_Date)
        ->where('end_date', '>=', $current_Date)
        ->where('platform','app')
        ->orderBy('sequence','ASC')
        ->get(); 
        
        $platform=@$request->platform;
        if($platform == 'web'){
        $events_details=DB::table('tbl_events')
        ->where('status',1)
        ->where('start_date', '<=', $current_Date)
        ->where('end_date', '>=', $current_Date)
        ->where('platform','web')
        ->orderBy('sequence','ASC')
        ->get();
        } else
        {
        $events_details=DB::table('tbl_events')
        ->where('status',1)
        ->where('start_date', '<=', $current_Date)
        ->where('end_date', '>=', $current_Date)
        ->where('platform','app')
        ->orderBy('sequence','ASC')
        ->get();   
        }
        // Personalized Gifts

$categoriesss =DB::table('categories')
->select('*')
->where('cat_id','5')
->get();

foreach($categoriesss as $catsss)
{
        $categories_details = DB::table('categories')
        ->select('*')
        ->where('parent',$catsss->cat_id)
        ->get();
        
        $arry=array();
            foreach($categories_details as $categoriesdetails)
        {
        $arry[]=$categoriesdetails->cat_id;   
        }
         
        //  $product_list =DB::table('product')
        // ->select('*')
        // ->where('cat_id',$catsss->cat_id)
        // ->get();
        
        //////recentselling///////
        
        $recentsellings = DB::table('store_products')
        ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
        ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
        ->Leftjoin ('store_orders', 'product_varient.varient_id', '=', 'store_orders.varient_id') 
        ->Leftjoin ('orders', 'store_orders.order_cart_id', '=', 'orders.cart_id')
        ->Leftjoin ('deal_product', 'product_varient.varient_id', '=', 'deal_product.varient_id')
        ->select('product.cat_id','store_products.store_id','product.is_subscription','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.delivery','product.type',DB::raw('count(store_orders.varient_id) as count'))
        ->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type')
        // ->where('store_products.store_id', $store_id)
        ->whereIn('product.cat_id',$arry)
        ->where('product.hide','!=',1)
        ->get();


       $prodsd = $recentsellings->unique('product_id'); 
        
        
         $recentselling = NULL;
        foreach($prodsd as $store)
        {
           
                $recentselling[] = $store; 
            
        } 
         
        $result =array(); 
         if($recentselling != NULL && count($recentsellings) != '0' && !empty($recentsellings) != 0 ){         
            $j = 0;
            $l=0;
            $k=0;
            $m=0;
            $z=0;
           
        foreach ($recentselling as $prods) {
         
         $prods->cat_id=$prods->cat_id;     
        //  $prods->stock=100;     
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
               @$prods->price= round(@$sp->price,2);
            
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
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $prods->avgrating=$rating; 
                    $prods->countrating=$countrating;
                 } 
                 else{
                     $prods->avgrating=0; 
                    $prods->countrating=0;
                 }         
                if($prods->mrp != 0){
                $discountper=100-(($prods->price*100)/$prods->mrp);
                //$prods->discountper=round($discountper,2);
                $prods->discountper=round($discountper);
                }else{
                   $prods->discountper=0;   
                }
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

        //  $app1[$a]->stock=100;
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
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $app1[$a]->avgrating=$rating; 
                    $app1[$a]->countrating=$countrating;
                 } 
                 else{
                     $app1[$a]->avgrating=0; 
                    $app1[$a]->countrating=0;
                 }     
              if($aa->mrp != 0){
               $discountper=100-(($aa->price*100)/$aa->mrp);
               //$app1[$a]->discountper=round($discountper,2);
               $app1[$a]->discountper=round($discountper);
                }else{
                    $app1[$a]->discountper=0;   
                }
          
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
                  ->orderBy('type','DESC')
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
               
            //   $subcategory = DB::table('categories')
            //                 ->whereIn('cat_id',$arry)
            //                 ->get();
            //     $result[$z]->subcategory = $subcategory;  
                $z++;
              
             
            }
        } 
        $personalized_gifts=$result;
        
     }
        
        
        $categories_details = DB::table('categories')
        ->select('*')
        ->where('parent','16')
        ->get();
        
        $arry=array();
        foreach($categories_details as $categoriesdetails)
        {
        $arry[]=$categoriesdetails->cat_id;   
        }
        
        $subcategory = DB::table('product')
        ->select('product.*','categories.parent as cat_ids')
        ->join('categories','categories.cat_id','=','product.cat_id')
        ->where('product.cat_id',16)
        ->where('product.hide','!=',1)
        ->limit('7')
        ->get();
        $personalized_subcategory = $subcategory;  
        
          
        // $cat_list =DB::table('categories')
        //             ->select('*')
        //             ->where('parent','0')
        //             ->get();
          

          
        
        $message = array(
        'status'=>'1', 
        'message'=>'Homepage data', 
        'banner'=>$banner,
        'second_banner'=>[],
        'top_cat'=>$topsix, 
        'recentselling'=>$catsss_array,
        'topselling'=>$top_selling,
        'dealproduct'=>$deal,
        'whatsnew'=>$whatsnew,
        'spotlight'=>$spotlight,
        'category'=>$cat,
        'subscripton_details'=>$subscripton_details,
        'popupdata'=>$popupdata,
        'events'=>$events_details,
        'personalized_gifts'=>$personalized_gifts,
        'personalized_subcategory'=>$personalized_subcategory,
        'personalized_subcategory_id'=>'8',
        'events_details_app'=>$events_details_app,
        'map_data'=>"",
       //'personalized_gifts'=>$cat_list
        );
        return $message;
    }
    
      
    public function cate(Request $request)
    {
    $store_id = $request->store_id;  
    $filter1 = $request->byname;
    $page=$request->page;
    
    if($page == 1 ){
    
    if($filter1 != NULL){
       $filter=$filter1; 
    }else{
      $filter='asc';  
    }
     $filter2 = $request->latest;
    if($filter2 != NULL){
       $filter3=$filter2; 
    }else{
      $filter3='asc';  
    }
     $cats = DB::table('categories')
          ->join('categories as cat','categories.cat_id', '=', 'cat.parent' )
        //   ->join('product','cat.cat_id', '=', 'product.cat_id' )
        //   ->join('product_varient','product.product_id', '=', 'product_varient.product_id' )
        //   ->join('store_products','product_varient.varient_id', '=', 'store_products.varient_id' )
           ->select('categories.order_list','categories.title','categories.cat_id','categories.image','categories.description','categories.meta_title','categories.meta_description', DB::raw('COUNT(cat.cat_id) as subcat_count'))
          ->groupBy('categories.title','categories.cat_id','categories.image','categories.description')
          ->where('categories.level', 0)
        //   ->where('product.hide','!=',1)
          ->whereIn('categories.status',['1','2'])
        //   ->where('store_products.store_id', $store_id)
         // ->orderBy('categories.title',$filter)
          //->orderBy('categories.cat_id',$filter3)
          ->orderBy('categories.sequence_list','asc')
          ->get();
          
    $prodsd = $cats->unique('cat_id'); 
        

         $cat = NULL;
        foreach($prodsd as $store)
        {
            
            $catss = DB::table('categories')
            // ->join('product','categories.cat_id', '=', 'product.cat_id' )
            // ->join('product_varient','product.product_id', '=', 'product_varient.product_id' )
            // ->join('store_products','product_varient.varient_id', '=', 'store_products.varient_id' )
            ->select('categories.order_list','categories.title','categories.cat_id','categories.image','categories.description')
            ->groupBy('categories.title','categories.cat_id','categories.image','categories.description')
            ->where('categories.parent',$store->cat_id)
            ->where('categories.level',1)
            // ->orderBy('categories.title','asc')
            ->paginate(10);
            $pros = $catss->unique('cat_id'); 
        
    
         $cateeees = NULL;
        foreach($pros as $prossss)
        {
           
                $cateeees[] = $prossss; 
            
        }  
         
            $store->subcat_count=count($cateeees);   
                $cat[] = $store; 
             
            
        }      
                  


        if($cat != NULL){
            $result =array();
            $i = 0;

            foreach ($cat as $cats) {
                array_push($result, $cats);

                $app = json_decode($cats->cat_id);
                $apps = array($app);
                $app = DB::table('categories')
                ->join('product','categories.cat_id', '=', 'product.cat_id' )
                ->join('product_varient','product.product_id', '=', 'product_varient.product_id' )
                ->join('store_products','product_varient.varient_id', '=', 'store_products.varient_id' )
                ->select('categories.title','categories.cat_id','categories.image','store_products.store_id','categories.description',DB::raw("MIN(store_products.price) as stfrom" ))
                ->groupBy('categories.title','categories.cat_id','categories.image','store_products.store_id', 'categories.description','store_products.price')
                ->whereIn('categories.parent', $apps)
                ->where('product.hide','!=',1)
                ->where('categories.level',1)
                // ->orderBy('categories.order_list','asc')
                ->get();
                $pro = $app->unique('cat_id'); 
        
    
         $cateeee = NULL;
        foreach($pro as $prossss)
        {
           
                $cateeee[] = $prossss; 
            
        }           
                $result[$i]->subcategory = $cateeee;
                $i++; 
                
             
            }

            $message = array('status'=>'1', 'message'=>'data found', 'data'=>$cat);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'Category not found');
            return $message;
        }
        
       }
        else{
            $message = array('status'=>'0', 'message'=>'Category not found');
            return $message;
        }
        
    }
    
    
    
    
     public function top_cat_prduct(Request $request){
          $store_id = $request->store_id;
                
      $topcat = DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                  ->Leftjoin ('store_orders', 'product_varient.varient_id', '=', 'store_orders.varient_id') 
                  ->Leftjoin ('orders', 'store_orders.order_cart_id', '=', 'orders.cart_id')
                   ->join('store', 'store_products.store_id', '=', 'store.id')
                  ->join ('categories', 'product.cat_id','=','categories.cat_id')
                  ->select('categories.title','categories.cat_id',DB::raw("count('orders.order_id') as count" )) 
                  ->groupBy('categories.title','categories.cat_id')
                   ->where('store_products.price','!=',NULL)
                   ->where('product.hide','!=',1)
                   ->where('store.id',$store_id)
                  ->orderBy('count','desc')
                  ->limit(4)
                  ->get();
                  
        $topsix = NULL;
        foreach($topcat as $store)
        {
            
                $topsix[] = $store; 
            
        }      
                  
         if($topsix != NULL){
              $result =array();
            $i = 0;

            foreach ($topsix as $cats) {
                array_push($result, $cats);

                $app = json_decode($cats->cat_id);
                $apps = array($app);
                $app = DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
          ->whereIn('product.cat_id', $apps)
          ->where('store_products.store_id', $store_id)
          ->where('store_products.price','!=',NULL)
          ->where('product.hide',0)
          ->where('product.approved',1)
            ->limit(6)
             ->get();
                        
                $result[$i]->products = $app;
                $i++; 
                $res =array();
                $j = 0;
                $k = 0;
                $m=0;
                foreach ($app as $appss) {
                    array_push($res, $appss);
                    $c = array($appss->product_id);
                    $app1 =DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                 ->Leftjoin('deal_product','product_varient.varient_id','=','deal_product.varient_id')
                         ->select('store_products.store_id','store_products.stock','product_varient.varient_id', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','deal_product.deal_price', 'deal_product.valid_from', 'deal_product.valid_to')
                         ->where('store_products.store_id', $store_id)
                        ->whereIn('product_varient.product_id', $c)
                        ->where('store_products.price','!=',NULL)
                         ->where('product_varient.approved',1)
                         ->get();
                $images = DB::table('product_images')
                ->select('image')
                 ->whereIn('product_id', $c)
                  ->orderBy('type','DESC')
                 ->get();
                if(count($images)>0){
                    $result[$m]->images = $images;
                    $m++; 
                }else{
                    $images = DB::table('product')
                 ->select('product_image as image')    
                 ->whereIn('product_id', $c)
                 ->get();
                 
                  $result[$m]->images = $images;
                    $m++; 
                    
                }         
                    $tag = DB::table('tags')
                 ->whereIn('product_id', $c)
                ->get();
                
                if(count($tag)>0){        
                    $res[$k]->tags = $tag;
                    $k++; 
                   }
                   else{
                     $res[$k]->tags = [];
                    $k++;  
                   }
                         
                    $res[$j]->varients = $app1;
                    $j++; 
                 
                 }   
             
            }

            $message = array('status'=>'1', 'message'=>'data found', 'data'=>$topsix);
            return $message;
        }
        else{
          $message = array('status'=>'0', 'message'=>'Nothing in Top Categories');
          return $message;
        } 
    
  }   
    
    
    public function catego(Request $request)
    {
    // $store_id = $request->store_id; 
    $cat_id = $request->cat_id;
     $cat = DB::table('categories')
          ->join('product','categories.cat_id', '=', 'product.cat_id' )
          ->join('product_varient','product.product_id', '=', 'product_varient.product_id' )
          ->join('store_products','product_varient.varient_id', '=', 'store_products.varient_id' )
          ->select('categories.status','categories.order_list','categories.title','categories.cat_id','categories.image', 'categories.description')
          ->groupBy('categories.title','categories.cat_id','categories.image', 'categories.description')
        //   ->where('store_products.store_id', $store_id)
          ->where('categories.parent', $cat_id)
          ->where('categories.status', 1)
          ->orderBy('categories.cat_id','asc')
          ->paginate(100);
          
     foreach($cat as $cats){
          $prodsssss =  DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                ->select('product.product_id')
                  ->groupBy('product.product_id')
          ->where('product.cat_id', $cats->cat_id)
        //   ->where('store_products.store_id', $store_id)
          ->where('store_products.price','!=',NULL)
          ->where('product.hide',0)
          ->where('product.approved',1)
          ->get();
         if(count($prodsssss)>0){
         $cats->prod_count=count($prodsssss);
         }else{
           $cats->prod_count=0;  
         }
         $catss[]=$cats;
     }      
          

        if(count($cat)>0){
            

            $message = array('status'=>'1', 'message'=>'data found', 'data'=>$catss);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'data not found');
            return $message;
        }
    }
    
 public function cat_product(Request $request)
    {
       $cat_id =$request->cat_id;  
       $store_id = $request->store_id;
       $filter1 = $request->byname;
       //$is_subscription = $request->is_subscription;
       $is_subscription=1;
       $page_count = @$request->page;
       $platform = $request->platform;
       $priceSortId = $request->pricesortid;
       $discountSortId = $request->discountsortid;
       $sortId = $request->sortid;
       $ocassionId = $request->ocassionid;
       

       $categories_details = DB::table('categories')
        ->select('*')
        ->where('parent',$cat_id)
        ->get();
        
        $arry=array();
        foreach($categories_details as $categoriesdetails)
        {
        $arry[]=$categoriesdetails->cat_id;   
        }

    $price1 =DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                  ->select('store_products.price','product.is_subscription','store_products.stock')                  
                //   ->where('product.cat_id', $cat_id)
                  ->whereIn('product.cat_id',$arry)
                //   ->where('store_products.store_id', $store_id)
                //   ->where('product.is_subscription', $is_subscription)
                  ->where('store_products.price','!=',NULL)
                  ->where('product.hide','!=',1)
                  ->where('product.approved',1)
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
       
    }elseif($stock == 'all'){
         $stock="!=";
         $by=NULL;
    }else{
      $stock=">="; 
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
	if($sortId != NULL || $priceSortId != NULL || $discountSortId != NULL || $ocassionId !=NULL){
	    
	    $sortlist =DB::table('tbl_sort_by')
        ->where('tbl_sort_by.id',$sortId)
        ->first();
        
        $pricesortlist =DB::table('tbl_sort_by')
        ->where('tbl_sort_by.id',$priceSortId)
        ->first();
        
        $discountsortlist =DB::table('tbl_sort_by')
        ->where('tbl_sort_by.id',$discountSortId)
        ->first();
        

        $min_rating= $request->min_rating;
        if($min_rating == NULL){
        $min_rating=0;  
        }
        $max_rating= $request->max_rating;
        if($max_rating == NULL){
        $max_rating =5;
        }
        
        //Price
        if(@$pricesortlist->type == 'price'){
        $min_price=$pricesortlist->min_price;  
        $max_price=$pricesortlist->max_price; 
        }else
        {
         $min_price=0;  
         $max_price=0;    
        }
        
        //Discount
        if(@$discountsortlist->type == 'discount'){
        $min_discount=$discountsortlist->min_price;  
        $max_discount=$discountsortlist->max_price;
        }else
        {
        $min_discount=0;  
        $max_discount=0;    
        }
        
       
        $prodsssss_s =DB::table('store_products');
        $prodsssss_s->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id');
        $prodsssss_s->join ('product', 'product_varient.product_id', '=', 'product.product_id');
        $prodsssss_s->join ('categories', 'categories.cat_id', '=', 'product.cat_id');
        $prodsssss_s->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id'); 
        $prodsssss_s->Leftjoin ('tbl_product_filter', 'tbl_product_filter.product_id', '=', 'product.product_id'); 
        $prodsssss_s->select('store_products.store_id','product.is_subscription','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product.delivery',DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'));
        $prodsssss_s->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating');
        // $prodsssss_s->where('product.cat_id', $cat_id);
        $prodsssss_s->whereIn('product.cat_id',$arry);
        $prodsssss_s->where('product.hide','!=',1);
        $prodsssss_s->where('categories.status','!=',3);
        // $prodsssss_s->where('store_products.store_id', $store_id);
        // $prodsssss_s->where('product.is_subscription', $is_subscription);
        // $prodsssss_s->where('store_products.price','!=',NULL);
        // $prodsssss_s->where('product.hide',0);
        // $prodsssss_s->where('product.approved',1);
        // $prodsssss_s->havingBetween('avgrating',[$min_rating, $max_rating]);
        
        if(@$ocassionId){
          $prodsssss_s->where('tbl_product_filter.filter_id','occasion-'.$ocassionId);
        } 
        
        if(@$pricesortlist->type == 'price'){
        $prodsssss_s->whereBetween('store_products.price',[$min_price, $max_price]);
        }

        if(@$discountsortlist->type == 'discount'){
        $prodsssss_s->havingBetween('discountper',[$min_discount, $max_discount]);
        }
        
        if(@$sortlist->type == 'az'){
        $prodsssss_s->orderBy('product.product_name','ASC');
	    }
	    
	    if(@$sortlist->type == 'za'){
        $prodsssss_s->orderBy('product.product_name','DESC');
	    }
	    
	    if(@$sortlist->type == 'lowhigh'){
        $prodsssss_s->orderBy('store_products.price','ASC');
	    }
        
        if(@$sortlist->type == 'highlow'){
        $prodsssss_s->orderBy('store_products.price','DESC');
	    }
	    
	    if(@$sortlist->type == 'new'){
        $prodsssss_s->orderBy('product.product_id','DESC');
	    }
        
        $prodsssss_s->inRandomOrder(); // This will order the results randomly
        
        if($platform == 'web'){
        $prodsssss=$prodsssss_s->get();
        }else
        {
        $prodsssss=$prodsssss_s->paginate(20);    
        }
        //}
	}else{

	    $prodsssss_s =  DB::table('store_products');
        $prodsssss_s->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id');
        $prodsssss_s->join ('product', 'product_varient.product_id', '=', 'product.product_id');
        $prodsssss_s->join ('categories', 'categories.cat_id', '=', 'product.cat_id');
        $prodsssss_s->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id'); 
        $prodsssss_s->select('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product.delivery',DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'),'product.is_subscription');
        $prodsssss_s->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating');
        // $prodsssss_s->where('product.cat_id', $cat_id);
        $prodsssss_s->whereIn('product.cat_id',$arry);
        $prodsssss_s->where('product.hide','!=',1);
        $prodsssss_s->where('categories.status','!=',3);
        // $prodsssss_s->where('store_products.store_id', $store_id);
        // $prodsssss_s->where('product.is_subscription', $is_subscription);
        // $prodsssss_s->where('store_products.price','!=',NULL);
        // $prodsssss_s->where('product.hide',0);
        // $prodsssss_s->where('product.approved',1);
        // $prodsssss_s->havingBetween('avgrating',[$min_rating, $max_rating]);
        // $prodsssss_s->havingBetween('discountper',[$min_discount, $max_discount]);
        // $prodsssss_s->where('store_products.stock',$stock,$by);
        // if($page_count == '0' || $page_count == '1' || empty($page_count)){
        // $prodsssss=$prodsssss_s->paginate(30);
        // }else
        // {
        $prodsssss_s->inRandomOrder(); // This will order the results randomly

        if($platform == 'web'){
            
        $prodsssss=$prodsssss_s->get();
        }else
        {
          
        $prodsssss=$prodsssss_s->paginate(20);    
        }
        
        //}
	}  
        $prodsd = $prodsssss->unique('product_id'); 
        
        
         $prod = NULL;
        foreach($prodsd as $store)
        {
           
                $prod[] = $store; 
            
        }
         
        if($prod != NULL){
            $result =array();
            $i = 0;
            $j = 0;
            $m = 0;
            foreach ($prod as $prods) {
            // $prods->stock=100; 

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
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $prods->avgrating=$rating; 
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

                $app = json_decode($prods->product_id);
                $apps = array($app);
                $app =  DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                 ->Leftjoin('deal_product','product_varient.varient_id','=','deal_product.varient_id')
                         ->select('store_products.store_id','store_products.stock','product_varient.varient_id', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','deal_product.deal_price', 'deal_product.valid_from', 'deal_product.valid_to')
                        //  ->where('store_products.store_id', $store_id)
                        ->whereIn('product_varient.product_id', $apps)
                        ->where('store_products.price','!=',NULL)
                         ->where('product_varient.approved',1)
                        ->get();
                $images = DB::table('product_images')
                ->select('image')
                 ->whereIn('product_id', $apps)
                  ->orderBy('type','DESC')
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
                
         foreach($app as $aa){ 
            
        //  $app[$a]->stock=100;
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
                    $app[$a]->isFavourite='true';  
                 } 
                 else{
                    $app[$a]->isFavourite='false'; 
                 }
                 if($cart) {
                    $app[$a]->cart_qty=$cart->qty;  
                 } 
                 else{
                    $app[$a]->cart_qty=0; 
                 }
                 
                }else{
                 $app[$a]->isFavourite='false'; 
                  $app[$a]->cart_qty=0;
                }
                
                $getrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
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
               $app[$a]->discountper=round($discountper,0);
                }else{
                    $app[$a]->discountper=0;   
                }
                 $app[$a]->maxprice=$price; 
            $a++;
            }
                $result[$i]->varients = $app;
                $i++; 
             
            }

            $message = array('status'=>'1', 'message'=>'Products found', 'data'=>$prod,'total_products'=>count($prod));
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'Products not found');
            return $message;
        }
     
    }   
    
    
 
    

    
     public function varient(Request $request)
    {
        $prod_id = $request->product_id;
         $store_id = $request->store_id;
        $varient= DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                 ->Leftjoin('deal_product','product_varient.varient_id','=','deal_product.varient_id')
                         ->select('store_products.store_id','store_products.stock','product_varient.varient_id', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','deal_product.deal_price', 'deal_product.valid_from', 'deal_product.valid_to')
                ->where('product_id',$prod_id)
                ->where('store_products.price','!=',NULL)
                ->where('store_products.store_id',$store_id)
                ->where('product_varient.approved',1)
                ->get();
        if(count($varient)>0){        
          $message = array('status'=>'1', 'message'=>'varients', 'data'=>$varient);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'Varients not found');
            return $message;
        } 
   
                
    }
    
    
     public function dealproduct(Request $request)
    {
        $d = Carbon::Now();
       $store_id = $request->store_id;
           $filter1 = $request->byname;
     $filter1 = $request->byname;
    $price1 = DB::table('deal_product')
                ->join('store_products', 'deal_product.varient_id', '=', 'store_products.varient_id')
                ->join('store', 'deal_product.store_id', '=', 'store.id')
                ->join('product_varient', 'deal_product.varient_id', '=', 'product_varient.varient_id')
                ->join('product', 'product_varient.product_id', '=', 'product.product_id')
                 ->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id') 
                 ->select('deal_product.deal_price')
                  ->groupBy('deal_product.deal_price')
                ->whereDate('deal_product.valid_from','<=',$d->toDateString())
                ->where('deal_product.valid_to','>',$d->toDateString())
                ->where('store_products.price','!=',NULL)
                ->where('product.hide',0)
                ->where('deal_product.store_id',$store_id)
                  ->orderBy('deal_product.deal_price','desc')
                  ->first();
    if($price1){
    $price = $price1->deal_price;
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
      $max_price=2500;  
    }
       $stock = $request->stock;
    if($stock == 'out'){
        $stock="<";
        $by=1;
       
    }elseif($stock == 'in'){
		 $stock=">"; 
      $by=0;
       
    }else{
       $stock="!=";
         $by=NULL;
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
		 $deal_pssss= DB::table('deal_product')
                ->join('store_products', 'deal_product.varient_id', '=', 'store_products.varient_id')
                ->join('store', 'deal_product.store_id', '=', 'store.id')
                ->join('product_varient', 'deal_product.varient_id', '=', 'product_varient.varient_id')
                ->join('product', 'product_varient.product_id', '=', 'product.product_id')
                 ->Leftjoin('product_rating', 'deal_product.varient_id', '=', 'product_rating.varient_id') 
                ->select('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product.product_image','product.thumbnail', 'product_varient.description', 'deal_product.deal_price as price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type',DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'),'deal_product.valid_to','deal_product.valid_from')
                  ->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'deal_product.deal_price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating','deal_product.valid_to','deal_product.valid_from')
                ->whereDate('deal_product.valid_from','<=',$d->toDateString())
                ->where('deal_product.valid_to','>',$d->toDateString())
                ->where('store_products.price','!=',NULL)
                ->where('product.hide',0)
                 ->whereBetween('store_products.price',[$min_price, $max_price])
                   ->havingBetween('avgrating',[$min_rating, $max_rating])
                  ->havingBetween('discountper',[$min_discount, $max_discount])
                ->where('deal_product.store_id',$store_id)
		        ->where('store_products.stock',$stock,$by)
                ->orderBy('product.product_name',$filter1)
                ->paginate(30);
       
   }else{
       $deal_pssss= DB::table('deal_product')
                ->join('store_products', 'deal_product.varient_id', '=', 'store_products.varient_id')
                ->join('store', 'deal_product.store_id', '=', 'store.id')
                ->join('product_varient', 'deal_product.varient_id', '=', 'product_varient.varient_id')
                ->join('product', 'product_varient.product_id', '=', 'product.product_id')
                 ->Leftjoin('product_rating', 'deal_product.varient_id', '=', 'product_rating.varient_id') 
                ->select('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'deal_product.deal_price as price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type',DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'),'deal_product.valid_to','deal_product.valid_from')
                  ->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'deal_product.deal_price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating','deal_product.valid_to','deal_product.valid_from')
                ->whereDate('deal_product.valid_from','<=',$d->toDateString())
                ->where('deal_product.valid_to','>',$d->toDateString())
                ->where('store_products.price','!=',NULL)
                ->where('product.hide',0)
                 ->whereBetween('store_products.price',[$min_price, $max_price])
                   ->havingBetween('avgrating',[$min_rating, $max_rating])
                  ->havingBetween('discountper',[$min_discount, $max_discount])
                  ->orderBy('deal_product.deal_id','desc')
                ->where('deal_product.store_id',$store_id)
		        ->where('store_products.stock',$stock,$by)
                ->paginate(30);
   }             
           $deal_p = $deal_pssss->unique('varient_id');        
          
         $deal_products = NULL;
        foreach($deal_p as $store)
        {
           
                $deal_products[] = $store; 
            
        }
         if($deal_products != NULL){
            $result =array();
            $i = 0;
             $j = 0;
             $k=0;
             $l=0;
             $m=0;
            foreach ($deal_products as $deal_ps) {
                    $a=0;
                
                
              if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$deal_ps->varient_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                $cart = DB::table('store_orders')
                          ->where('varient_id',$deal_ps->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                          ->where('store_id',$store_id)
                          ->first(); 
                 
                 
                          
                 if($wishlist) {
                   $deal_ps->isFavourite='true';  
                 } 
                 else{
                    $deal_ps->isFavourite='false'; 
                 }
                 if($cart) {
                    $deal_ps->cart_qty=$cart->qty;  
                 } 
                 else{
                    $deal_ps->cart_qty=0; 
                 }
                 
                }else{
                $deal_ps->isFavourite='false'; 
                 $deal_ps->cart_qty=0;
                }
                 $getrating = DB::table('product_rating')
                          ->where('varient_id',$deal_ps->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$deal_ps->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$deal_ps->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $deal_ps->avgrating=$rating; 
                    $deal_ps->countrating=$countrating;
                 } 
                 else{
                     $deal_ps->avgrating=0; 
                    $deal_ps->countrating=0;
                 }       
                if($deal_ps->mrp != 0){
                $discountper=100-(($deal_ps->price*100)/$deal_ps->mrp);
            //$deal_ps->discountper=round($discountper,2);
            $deal_ps->discountper=round($discountper,0);
                }else{
                   $deal_ps->discountper=0;   
                }
                $deal_ps->maxprice =$price;
                array_push($result, $deal_ps);
                  $c = array($deal_ps->product_id);
                    $app1 =DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                 ->join('deal_product','product_varient.varient_id','=','deal_product.varient_id')
                         ->select('store_products.store_id','store_products.stock','product_varient.varient_id', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','deal_product.deal_price', 'deal_product.valid_from', 'deal_product.valid_to')
                         ->where('store_products.store_id', $store_id)
                        ->whereIn('product_varient.product_id', $c)
                        ->where('store_products.price','!=',NULL)
                         ->where('product_varient.approved',1)
                         ->get();
                $images = DB::table('product_images')
                ->select('image')
                 ->whereIn('product_id', $c)
                  ->orderBy('type','DESC')
                 ->get();
                if(count($images)>0){
                    $result[$m]->images = $images;
                    $m++; 
                }else{
                    $images = DB::table('product')
                 ->select('product_image as image')    
                 ->whereIn('product_id', $c)
                 ->get();
                 
                  $result[$m]->images = $images;
                    $m++; 
                    
                }
                    $tag = DB::table('tags')
                 ->whereIn('product_id', $c)
                ->get();
                
                if(count($tag)>0){        
                    $result[$k]->tags = $tag;
                    $k++; 
                   }
                   else{
                     $result[$k]->tags = [];
                    $k++;  
                   }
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
                          ->where('store_id',$store_id)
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
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $app1[$a]->avgrating=$rating; 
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
                   $app1[$a]->maxprice =$price;
            $a++;
            }     
                    $result[$l]->varients = $app1;
                    $l++; 
                 
                $val_to =  $deal_ps->valid_to;       
                $diff_in_minutes = $d->diffInMinutes($val_to); 
                $totalDuration =  $d->diff($val_to)->format('%H:%I:%S');
                $result[$i]->timediff = $diff_in_minutes;
                $i++; 
                $result[$j]->hoursmin= $totalDuration;
                $j++; 
            }
         

            $message = array('status'=>'1', 'message'=>'Products found', 'data'=>$deal_products);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'Products not found');
            return $message;
        }     

    }
    
       public function top_cat(Request $request){
          $store_id = $request->store_id;
                
      $topcat = DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                  ->Leftjoin ('store_orders', 'product_varient.varient_id', '=', 'store_orders.varient_id') 
                  ->Leftjoin ('orders', 'store_orders.order_cart_id', '=', 'orders.cart_id')
                   ->join('store', 'store_products.store_id', '=', 'store.id')
                  ->join ('categories', 'product.cat_id','=','categories.cat_id')
                  ->select('store.del_range','store.id','categories.title', 'categories.image', 'categories.description','categories.cat_id',DB::raw("count('orders.order_id') as count" )) 
                  ->groupBy('store.del_range','store.id','categories.title', 'categories.image', 'categories.description','categories.cat_id')
                   ->where('store_products.price','!=',NULL)
                   ->where('product.hide',0)
                   ->where('store.id',$store_id)
                  ->orderBy('count','desc')
                  ->get();
                  
        $topsix = NULL;
        foreach($topcat as $store)
        {
            
                $topsix[] = $store; 
            
        }      
                  
         if($topsix != NULL){
          $message = array('status'=>'1', 'message'=>'Top Categories', 'data'=>$topsix);
          return $message;
        }
        else{
          $message = array('status'=>'0', 'message'=>'Nothing in Top Categories');
          return $message;
        } 
    
  }   

 
    
     
  public function tag_product(Request $request)
    {
      $tag =ucfirst($request->tag_name);  
       $store_id = $request->store_id;
        $filter1 = $request->byname;
   $filter1 = $request->byname;
    $price1 =DB::table('tags')
                 ->join ('product', 'tags.product_id', '=', 'product.product_id')
                 ->join ('product_varient', 'product.product_id', '=', 'product_varient.product_id')
                 ->join('store_products', 'product_varient.varient_id', '=','store_products.varient_id')
                 ->select('store_products.price','store_products.stock')  
                 ->where('tags.tag', $tag)
                 ->where('store_products.store_id', $store_id)
                 ->where('store_products.price','!=',NULL)
                 ->where('product.hide',0)
                 ->where('product.approved',1)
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
       
    }elseif($stock == 'all'){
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
       
       $prodsssss = DB::table('tags')
                  ->join ('product', 'tags.product_id', '=', 'product.product_id')
                  ->join ('product_varient', 'product.product_id', '=', 'product_varient.product_id')
                 ->join('store_products', 'product_varient.varient_id', '=','store_products.varient_id')
                  ->Leftjoin('product_rating', 'product_varient.varient_id', '=', 'product_rating.varient_id')
                 ->select('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type',DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'))
                  ->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating')
                  ->where('tags.tag', $tag)
                  ->where('store_products.store_id', $store_id)
                  ->where('store_products.price','!=',NULL)
                  ->where('product.hide',0)
                  ->where('product.approved',1)
                  //->whereBetween('store_products.price',[$min_price, $max_price])
                 //->havingBetween('avgrating',[$min_rating, $max_rating])
                 //->havingBetween('discountper',[$min_discount, $max_discount])
                 //->where('store_products.stock',$stock,$by)
                ->orderBy('product.product_name',$filter1)
                ->paginate(10);
	}else{
	    $prodsssss =  DB::table('tags')
                  ->join ('product', 'tags.product_id', '=', 'product.product_id')
                  ->join ('product_varient', 'product.product_id', '=', 'product_varient.product_id')
                 ->join('store_products', 'product_varient.varient_id', '=','store_products.varient_id')
                  ->Leftjoin('product_rating', 'product_varient.varient_id', '=', 'product_rating.varient_id')
                 ->select('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type',DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'))
                  ->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating')
                  ->where('tags.tag', $tag)
                  ->where('store_products.store_id', $store_id)
                  ->where('store_products.price','!=',NULL)
                  ->where('product.hide',0)
                  ->where('product.approved',1)
                 // ->whereBetween('store_products.price',[$min_price, $max_price])
                 //->havingBetween('avgrating',[$min_rating, $max_rating])
                 //->havingBetween('discountper',[$min_discount, $max_discount])
                // ->where('store_products.stock',$stock,$by)
                ->paginate(10);
	}  
        $prodsd = $prodsssss->unique('product_id'); 
        
        
         $prod = NULL;
        foreach($prodsd as $store)
        {
           
                $prod[] = $store; 
            
        }
         
        if($prod != NULL){
            $result =array();
            $i = 0;
            $j = 0;
            $m = 0;
            foreach ($prod as $prods) {
                   $a=0;
                
                
              if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$prods->varient_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                $cart = DB::table('store_orders')
                          ->where('varient_id',$prods->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                          ->where('store_id',$store_id)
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
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $prods->avgrating=$rating; 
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

                $app = json_decode($prods->product_id);
                $apps = array($app);
                $app =  DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                 ->Leftjoin('deal_product','product_varient.varient_id','=','deal_product.varient_id')
                         ->select('store_products.store_id','store_products.stock','product_varient.varient_id', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','deal_product.deal_price', 'deal_product.valid_from', 'deal_product.valid_to')
                         ->where('store_products.store_id', $store_id)
                        ->whereIn('product_varient.product_id', $apps)
                        ->where('store_products.price','!=',NULL)
                         ->where('product_varient.approved',1)
                        ->get();
                $images = DB::table('product_images')
                ->select('image')
                 ->whereIn('product_id', $apps)
                  ->orderBy('type','DESC')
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
                
                  foreach($app as $aa){   
            
              if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$aa->varient_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                $cart = DB::table('store_orders')
                          ->where('varient_id',$aa->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                          ->where('store_id',$store_id)
                          ->first(); 
               
                          
                 if($wishlist) {
                    $app[$a]->isFavourite='true';  
                 } 
                 else{
                    $app[$a]->isFavourite='false'; 
                 }
                 if($cart) {
                    $app[$a]->cart_qty=$cart->qty;  
                 } 
                 else{
                    $app[$a]->cart_qty=0; 
                 }
                 
                }else{
                 $app[$a]->isFavourite='false'; 
                  $app[$a]->cart_qty=0;
                }
                 $getrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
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
               $app[$a]->discountper=round($discountper,0);
                }else{
                    $app[$a]->discountper=0;   
                }
                 $app[$a]->maxprice=$price; 
            $a++;
            }
                $result[$i]->varients = $app;
                $i++; 
             
            }

            $message = array('status'=>'1', 'message'=>'Products found', 'data'=>$prod);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'Products not found');
            return $message;
        }
     
    }   
    

      
   public function banner_var(Request $request)
    {
        $prod_id = $request->varient_id;
         $store_id = $request->store_id;
           $prod = DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                  ->Leftjoin ('store_orders', 'product_varient.varient_id', '=', 'store_orders.varient_id') 
                  ->Leftjoin ('orders', 'store_orders.order_cart_id', '=', 'orders.cart_id')
                  ->Leftjoin ('deal_product', 'product_varient.varient_id', '=', 'deal_product.varient_id')
                  ->select('product.cat_id','store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type',DB::raw('count(store_orders.varient_id) as count'))
                  ->groupBy('product.cat_id','store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type')
                   ->where('store_products.store_id', $store_id)
                   ->where('store_products.varient_id',$prod_id)
                  ->where('deal_product.deal_price', NULL)
                  ->where('product.hide',0)
                ->where('store_products.price','!=',NULL)
                  ->first();
         if(!$prod){
             $message = array('status'=>'0', 'message'=>'Product not found');
            return $message;  
         }         
         if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$prod_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                $cart = DB::table('store_orders')
                          ->where('varient_id',$prod_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                          ->where('store_id',$store_id)
                          ->first(); 
                
                 
                          
                 if($wishlist) {
                    $prod->isFavourite='true';  
                 } 
                 else{
                    $prod->isFavourite='false'; 
                 }
                 if($cart) {
                    $prod->cart_qty=$cart->qty;  
                 } 
                 else{
                    $prod->cart_qty=0; 
                 }
                 
                }else{
                 $prod->isFavourite='false'; 
                  $prod->cart_qty=0;
                }  
                 $getrating = DB::table('product_rating')
                          ->where('varient_id',$prod_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$prod_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prod_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $prod->avgrating=$rating; 
                    $prod->countrating=$countrating;
                 } 
                 else{
                     $prod->avgrating=0; 
                    $prod->countrating=0;
                 }        
                 if($prod->mrp != 0){
                $discountper=100-(($prod->price*100)/$prod->mrp);
                $prod->discountper=round($discountper,2);
                }else{
                  $prod->discountper=0;  
                }
         
        if($prod){
            $cat_id=$prod->cat_id;
       $prodsssss =  DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
          ->where('product.cat_id', $cat_id)
          ->where('store_products.store_id', $store_id)
          ->where('store_products.price','!=',NULL)
          ->where('product.hide',0)
          ->where('product.approved',1)
          ->paginate(5);
         
        $prodsd = $prodsssss->unique('product_id'); 
        
        
         $prod1 = NULL;
        foreach($prodsd as $store)
        {
           
                $prod1[] = $store; 
            
        }
         
        if($prod1 != NULL){
            $result =array();
            $o = 0;
            $p = 0;
            $q = 0;
            $z = 0;
          
            
            foreach($prod1 as $prods) {
                $a=0;
                
                
              if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$prods->varient_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                $cart = DB::table('store_orders')
                          ->where('varient_id',$prods->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                          ->where('store_id',$store_id)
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
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $prods->avgrating=$rating; 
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
                array_push($result, $prods);

                $app = json_decode($prods->product_id);
                $apps = array($app);
                $app =  DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                 ->Leftjoin('deal_product','product_varient.varient_id','=','deal_product.varient_id')
                         ->select('store_products.store_id','store_products.stock','product_varient.varient_id', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','deal_product.deal_price', 'deal_product.valid_from', 'deal_product.valid_to')
                         ->where('store_products.store_id', $store_id)
                        ->whereIn('product_varient.product_id', $apps)
                        ->where('store_products.price','!=',NULL)
                         ->where('product_varient.approved',1)
                        ->get();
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
            
              if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$aa->varient_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                $cart = DB::table('store_orders')
                          ->where('varient_id',$aa->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                          ->where('store_id',$store_id)
                          ->first(); 
                   
                 
                          
                 if($wishlist) {
                    $app[$a]->isFavourite='true';  
                 } 
                 else{
                    $app[$a]->isFavourite='false'; 
                 }
                 if($cart) {
                    $app[$a]->cart_qty=$cart->qty;  
                 } 
                 else{
                    $app[$a]->cart_qty=0; 
                 }
                 
                }else{
                 $app[$a]->isFavourite='false'; 
                  $app[$a]->cart_qty=0;
                }
                $getrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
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
               $app[$a]->discountper=round($discountper,2);
                }else{
                    $app[$a]->discountper=0;   
                }
          
            $a++;
            }
         
         
          $result[$z]->varients = $app;
            $z++; 
             
            }
          
          
            
        } 
            $result =array();
            $i = 0;
            $j = 0;
            $m = 0;
  
                array_push($result, $prod);

                $p_id =$prod->product_id;
               
                $app =  DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                 ->Leftjoin('deal_product','product_varient.varient_id','=','deal_product.varient_id')
                         ->select('store_products.store_id','store_products.stock','product_varient.varient_id', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','deal_product.deal_price', 'deal_product.valid_from', 'deal_product.valid_to')
                         ->where('store_products.store_id', $store_id)
                        ->where('product_varient.product_id', $p_id)
                        ->where('store_products.price','!=',NULL)
                         ->where('product_varient.approved',1)
                        ->get();
                $images = DB::table('product_images')
                ->select('image')
                 ->where('product_id', $p_id)
                  ->orderBy('type','DESC')
                 ->get();
                if(count($images)>0){
                    $result[$m]->images = $images;
                    $m++; 
                }else{
                    $images = DB::table('product')
                 ->select('product_image as image')    
                 ->where('product_id', $p_id)
                 ->get();
                 
                  $result[$m]->images = $images;
                    $m++; 
                    
                }
                $tag = DB::table('tags')
                 ->where('product_id', $p_id)
                ->get();
                $result[$j]->tags = $tag;  
                $j++;
               if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$app[$i]->varient_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                $cart = DB::table('store_orders')
                          ->where('varient_id',$app[$i]->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                          ->where('store_id',$store_id)
                          ->first(); 
                      
                 
                          
                 if($wishlist) {
                    $app[$i]->isFavourite='true';  
                 } 
                 else{
                    $app[$i]->isFavourite='false'; 
                 }
                 if($cart) {
                    $app[$i]->cart_qty=$cart->qty;  
                 } 
                 else{
                    $app[$i]->cart_qty=0; 
                 }
                 
                }else{
                 $app[$i]->isFavourite='false'; 
                  $app[$i]->cart_qty=0;
                }
                $getrating = DB::table('product_rating')
                          ->where('varient_id',$app[$i]->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$app[$i]->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$app[$i]->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $app[$i]->avgrating=$rating; 
                    $app[$i]->countrating=$countrating;
                 } 
                 else{
                     $app[$i]->avgrating=0; 
                    $app[$i]->countrating=0;
                 }   
                if($app[$i]->mrp != 0){
                $discountper=($app[$i]->price*100)/$app[$i]->mrp;
                $app[$i]->discountper =round($discountper,2);
                }else{
                   $app[$i]->discountper =0; 
                }
                $result[$i]->varients = $app;
               
                $i++; 
             
           $data=array('detail'=>$prod,'similar_product'=>$prod1);

            $message = array('status'=>'1', 'message'=>'Products Detail', 'data'=>$data);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'Product not found');
            return $message;
        }
      
                
    }
    
    public function product_det(Request $request)
    {
     try{   
      $product_id =$request->product_id;  
      $store_id = $request->store_id;
    //   $is_subscription = $request->is_subscription;
      $is_subscription =1;
      $prod = DB::table('store_products')
              ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
              ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
          ->where('product.product_id', $product_id)
        //   ->where('product.is_subscription', $is_subscription)
        //   ->where('store_products.store_id', $store_id)
          ->where('store_products.price','!=',NULL)
          ->where('product.hide',0)
          ->where('product.approved',1)
          ->first();
          
        
        // fetch cat title
        if($prod){
          // Fetch category details using the cat_id
          $fetchcategory = DB::table('categories')
              ->where('cat_id', $prod->cat_id)
              ->first();
          
          if ($fetchcategory) {
              $parent_id = $fetchcategory->parent;
          
              // Fetch the title of the parent category using the parent_id
              $parentCategory = DB::table('categories')
                  ->where('cat_id', $parent_id)
                  ->first();
          
              if ($parentCategory) {
                  $parentTitle = $parentCategory->title;
              } else {
                  $parentTitle = null; // or handle the case where parent category is not found
              }
          } else {
              $parentTitle = null; // or handle the case where the category is not found
          }
          $prod->cat_title=$parentTitle;  
          
          
        $cat_id=$prod->cat_id;
        $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
          ->where('varient_id',$prod->varient_id)
        //   ->where('store_id',$store_id)
          ->whereDate('deal_product.valid_from','<=',$d->toDateString())
          ->where('deal_product.valid_to','>',$d->toDateString())
          ->first();  
           
          if($deal){
              $prod->price= round($deal->deal_price,2);
              
          }else{
              $sp = DB::table('store_products')
          ->where('varient_id',$prod->varient_id)
        //   ->where('store_id',$store_id)
          ->first();   
              $prod->price= round($sp->price,2);
            
          }
          if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$prod->varient_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                $cart = DB::table('store_orders')
                          ->where('varient_id',$prod->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                        //   ->where('store_id',$store_id)
                          ->first(); 
                 
                 
                //  $prod->stock=100;          
                 if($wishlist) {
                    $prod->isFavourite='true';  
                 } 
                 else{
                    $prod->isFavourite='false'; 
                 }
                 if($cart) {
                    $prod->cart_qty=$cart->qty; 
                    $prod->cart_personalized_message=$cart->personalized_message;
                    $prod->cart_delivery_time=$cart->delivery_time;
                    $prod->cart_delivery_date=$cart->delivery_date;

                 } 
                 else{
                    $prod->cart_qty=0; 
                    $prod->cart_personalized_message="";
                    $prod->cart_delivery_time="";
                    $prod->cart_delivery_date="";
                 }
                 
                }else{
                    $prod->isFavourite='false'; 
                    $prod->cart_qty=0;
                    $prod->cart_personalized_message="";
                    $prod->cart_delivery_time="";
                    $prod->cart_delivery_date="";
                }  
                
                if($prod->varient){
                $prod->egg_eggless=explode(',',$prod->varient);
                }else
                {
                 $prod->egg_eggless=array();   
                }
                
                if($prod->flavour){
                $flavourData=explode(',',$prod->flavour);
               $getrating = DB::table('flavours')
                    ->select('name')
                    ->whereIn('id', $flavourData)
                    ->where('status', 'active')
                    ->get();
                $prod->flavour=$getrating;
                }else
                {
                 $prod->flavour=array();   
                }
                
                $parentCategory=DB::table('categories')
                ->where('categories.cat_id',$prod->cat_id)
                ->first();
                $parentID=$parentCategory->parent;
                $parentCategoryDeatils=DB::table('categories')
                ->where('categories.cat_id',$parentID)
                ->first();
                
                
                $prod->from_date =$parentCategoryDeatils->from_date;    
                $prod->to_date =$parentCategoryDeatils->to_date;
                
                
                  $getrating = DB::table('product_rating')
                          ->where('varient_id',$prod->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                  if(count($getrating)>0) {
                      $countrating = DB::table('product_rating')
                          ->where('varient_id',$prod->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prod->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $prod->avgrating=$rating; 
                    $prod->countrating=$countrating;
                 } 
                 else{
                     $prod->avgrating=0; 
                    $prod->countrating=0;
                 }      
                 if($prod->mrp != 0){
                $discountper=100-(($prod->price*100)/$prod->mrp);
                $prod->discountper=round($discountper,2);
                $prod->discountper=round($discountper);
                }else{
                  $prod->discountper=0;  
                }
                // $prod->discountper=null; 
         
        if($prod){
            $cat_id=$prod->cat_id;
      $prodsssss =  DB::table('store_products')
                  ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                  ->join ('categories', 'categories.cat_id', '=', 'product.cat_id')
          ->where('product.cat_id', $cat_id)
        //   ->where('categories.status','!=',3)
        //   ->where('product.is_subscription', $is_subscription)
        //   ->where('store_products.store_id', $store_id)
          ->where('store_products.price','!=',NULL)
          ->where('product.hide',0)
          ->where('product.approved',1)
          ->inRandomOrder()
          ->paginate(5);
         
        $prodsd = $prodsssss->unique('product_id'); 
        
        
         $prod1 = NULL;
        foreach($prodsd as $store)
        {
           
                $prod1[] = $store; 
            
        }
         
        if($prod1 != NULL){
            $result =array();
            $o = 0;
            $p = 0;
            $q = 0;
            $z = 0;
          
            
            foreach($prod1 as $prods) {

            // $prods->stock=100;   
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
                    $prods->cart_personalized_message=$cart->personalized_message;
                    $prods->cart_delivery_time=$cart->delivery_time;
                    $prods->cart_delivery_date=$cart->delivery_date;
                 } 
                 else{
                    $prods->cart_qty=0; 
                    $prods->cart_personalized_message="";
                    $prods->cart_delivery_time="";
                    $prods->cart_delivery_date="";
                 }
                 
                }else{
                $prods->isFavourite='false'; 
                $prods->cart_qty=0;
                $prods->cart_personalized_message="";
                $prods->cart_delivery_time="";
                $prods->cart_delivery_date="";
                }
                $getrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                  if(count($getrating)>0) {
                      $countrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $prods->avgrating=$rating; 
                    $prods->countrating=$countrating;
                 } 
                 else{
                     $prods->avgrating=0; 
                    $prods->countrating=0;
                 }         
                 
                // if($prods->mrp != 0){
                // $discountper=100-(($prods->price*100)/$prods->mrp);
                // //$prods->discountper=round($discountper,2);
                // $prods->discountper=round($discountper);
                // }else{
                //   $prods->discountper=0;  
                // }
                $prods->discountper=null;  
                array_push($result, $prods);

                $app = json_decode($prods->product_id);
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
           
        //  $app[$a]->stock=100;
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
                $cart = DB::table('store_orders')
                          ->where('varient_id',$aa->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                        //   ->where('store_id',$store_id)
                          ->first(); 
                     
                 
                          
                 if($wishlist) {
                    $app[$a]->isFavourite='true';  
                 } 
                 else{
                    $app[$a]->isFavourite='false'; 
                 }
                 if($cart) {
                    $app[$a]->cart_qty=$cart->qty;  
                    $app[$a]->cart_personalized_message=$cart->personalized_message;
                    $app[$a]->cart_delivery_time=$cart->delivery_time;
                    $app[$a]->cart_delivery_date=$cart->delivery_date;
                 } 
                 else{
                    $app[$a]->cart_qty=0;
                    $app[$a]->cart_personalized_message="";
                    $app[$a]->cart_delivery_time="";
                    $app[$a]->cart_delivery_date="";
                 }
                 
                }else{
                $app[$a]->isFavourite='false'; 
                $app[$a]->cart_qty=0;
                $app[$a]->cart_personalized_message="";
                $app[$a]->cart_delivery_time="";
                $app[$a]->cart_delivery_date="";
                }
                 $getrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                  if(count($getrating)>0) {
                      $countrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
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
                //  $app[$a]->discountper=null;  
            $a++;
            }
         
         
          $result[$z]->varients = $app;
            $z++; 
             
            }
          
          
            
        } 
            $result =array();
            $i = 0;
            $j = 0;
            $m = 0;
  
                array_push($result, $prod);

                $p_id =$prod->product_id;
               
                $app =  DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                 ->Leftjoin('deal_product','product_varient.varient_id','=','deal_product.varient_id')
                         ->select('store_products.store_id','store_products.stock','product_varient.varient_id', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity')
                        //  ->where('store_products.store_id', $store_id)
                        ->where('product_varient.product_id', $p_id)
                        ->where('store_products.price','!=',NULL)
                         ->where('product_varient.approved',1)
                        ->get();
                        
                        
                        
                $parentCategory=DB::table('categories')
                ->where('categories.cat_id',$prod->cat_id)
                ->first();
                $parentID=$parentCategory->parent;
                $parentCategoryDeatils=DB::table('categories')
                ->where('categories.cat_id',$parentID)
                ->first();
                
                
                // $result[$m]->from_date =$parentCategoryDeatils->from_date;    
                // $result[$m]->to_date =$parentCategoryDeatils->to_date;         
                        
                $app = $app->unique('varient_id');         
                $images = DB::table('product_images')
                ->select('image')
                 ->where('product_id', $p_id)
                  ->orderBy('type','DESC')
                 ->get();
                if(count($images)>0){
                    $result[$m]->images = $images;
                    $m++; 
                }else{
                    $images = DB::table('product')
                 ->select('product_image as image')    
                 ->where('product_id', $p_id)
                
                 ->get();
                 
                  $result[$m]->images = $images;
                    $m++; 
                    
                }
                $tag = DB::table('tags')
                 ->where('product_id', $p_id)
                ->get();
                $result[$j]->tags = $tag;  
                $j++;
            foreach($app as $aas){  
              $aas->deal_price=0;
              $aas->valid_from=" ";
              $aas->valid_to=" ";
            //   $aas->stock=100;
               
                  $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
          ->where('varient_id',$aas->varient_id)
        //   ->where('store_id',$store_id)
          ->whereDate('deal_product.valid_from','<=',$d->toDateString())
          ->where('deal_product.valid_to','>',$d->toDateString())
          ->first();  
           
          if($deal){
              $aas->price= round($deal->deal_price,2);
              
          }else{
              $sp = DB::table('store_products')
          ->where('varient_id',$aas->varient_id)
        //   ->where('store_id',$store_id)
          ->first();   
              $aas->price= round($sp->price,2);
            
          }
              if($request->user_id != NULL){
                $wishlist = DB::table('wishlist')
                          ->where('varient_id',$aas->varient_id)
                          ->where('user_id',$request->user_id)
                          ->first();
                $cart = DB::table('store_orders')
                          ->where('varient_id',$aas->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                        //   ->where('store_id',$store_id)
                          ->first(); 
               
                          
                 if($wishlist) {
                    $aas->isFavourite='true';  
                 } 
                 else{
                    $aas->isFavourite='false'; 
                 }
                 if($cart) {
                    $aas->cart_qty=$cart->qty; 
                    $aas->cart_personalized_message=$cart->personalized_message;
                    $aas->cart_delivery_time=$cart->delivery_time;
                    $aas->cart_delivery_date=$cart->delivery_date;
                 } 
                 else{
                    $aas->cart_qty=0; 
                    $aas->cart_personalized_message="";
                    $aas->cart_delivery_time="";
                    $aas->cart_delivery_date="";
                 }
                 
                }else{
                 $aas->isFavourite='false'; 
                  $aas->cart_qty=0;
                  $aas->cart_personalized_message="";
                    $aas->cart_delivery_time="";
                    $aas->cart_delivery_date="";
                }
                 $getrating = DB::table('product_rating')
                          ->where('varient_id',$aas->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                  if(count($getrating)>0) {
                      $countrating = DB::table('product_rating')
                          ->where('varient_id',$aas->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$aas->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $aas->avgrating=$rating; 
                    $aas->countrating=$countrating;
                 } 
                 else{
                     $aas->avgrating=0; 
                    $aas->countrating=0;
                 }         
                 
                if($aas->mrp != 0){
                $discountper=100-($aas->price*100)/$aas->mrp;
                //$aas->discountper =round($discountper,2);
                $aas->discountper =round($discountper);
                }else{
                  $aas->discountper =0; 
                }
                // $aas->discountper=null; 
                $aasss[]=$aas;
            }
                $result[$i]->varients = $aasss;
               
                $i++;
            

//Frequently Bought Together
        
         $checkdata=  DB::table('categories')
        ->where('cat_id', $cat_id)
        ->first(); 
         
        $check=  DB::table('categories')
        ->where('parent', $checkdata->parent)
        ->get(); 
        if(count($check)>0)  {
        foreach($check as $ch){
        $ch2 = $ch->cat_id;
        $ch3[] = array($ch2);
        }
        }
         

        $prod_random =  DB::table('store_products')
        ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
        ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
        ->join ('categories', 'categories.cat_id', '=', 'product.cat_id')
        // ->where('product.cat_id','!=',$cat_id)
        ->whereNotIn('product.cat_id', $ch3)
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

            // $prodss->stock=100;   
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
                $cart = DB::table('store_orders')
                          ->where('varient_id',$prodss->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                        //   ->where('store_id',$store_id)
                          ->first(); 
                
                          
                 if($wishlist) {
                  $prodss->isFavourite='true';  
                 } 
                 else{
                    $prodss->isFavourite='false'; 
                 }
                 if($cart) {
                    $prodss->cart_qty=$cart->qty; 
                    $prodss->cart_personalized_message=$cart->personalized_message;
                    $prodss->cart_delivery_time=$cart->delivery_time;
                    $prodss->cart_delivery_date=$cart->delivery_date;
                 } 
                 else{
                    $prodss->cart_qty=0; 
                    $prodss->cart_personalized_message="";
                    $prodss->cart_delivery_time="";
                    $prodss->cart_delivery_date="";
                 }
                 
                }else{
                $prodss->isFavourite='false'; 
                $prodss->cart_qty=0;
                $prodss->cart_personalized_message="";
                $prodss->cart_delivery_time="";
                $prodss->cart_delivery_date="";
                }
                $getrating = DB::table('product_rating')
                          ->where('varient_id',$prodss->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                  if(count($getrating)>0) {
                      $countrating = DB::table('product_rating')
                          ->where('varient_id',$prodss->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prodss->varient_id)
                          ->where('product_rating.status',2)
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
           
        //  $app[$a]->stock=100;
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
                $cart = DB::table('store_orders')
                          ->where('varient_id',$aa->varient_id)
                          ->where('store_approval',$request->user_id)
                          ->where('order_cart_id','incart')
                        //   ->where('store_id',$store_id)
                          ->first(); 
                     
                 
                          
                 if($wishlist) {
                    $app[$a]->isFavourite='true';  
                 } 
                 else{
                    $app[$a]->isFavourite='false'; 
                 }
                 if($cart) {
                    $app[$a]->cart_qty=$cart->qty; 
                    $app[$a]->cart_personalized_message=$cart->personalized_message;
                    $app[$a]->cart_delivery_time=$cart->delivery_time;
                    $app[$a]->cart_delivery_date=$cart->delivery_date;
                 } 
                 else{
                    $app[$a]->cart_qty=0;
                    $app[$a]->cart_personalized_message="";
                    $app[$a]->cart_delivery_time="";
                    $app[$a]->cart_delivery_date="";
                 }
                 
                }else{
                 $app[$a]->isFavourite='false'; 
                  $app[$a]->cart_qty=0;
                  $app[$a]->cart_personalized_message="";
                    $app[$a]->cart_delivery_time="";
                    $app[$a]->cart_delivery_date="";
                }
                 $getrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                  if(count($getrating)>0) {
                      $countrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                        //   ->where('store_id',$store_id)
                        ->where('product_rating.status',2)
                          ->avg('rating'); 
                    $app[$a]->avgrating=$rating; 
                    $app[$a]->countrating=$countrating;
                 } 
                 else{
                     $app[$a]->avgrating=0; 
                    $app[$a]->countrating=0;
                 }   
                // if($aa->mrp != 0){
                //   $discountper=100-(($aa->price*100)/$aa->mrp);
                //   //$app[$a]->discountper=round($discountper,2);
                //   $app[$a]->discountper=round($discountper);
                // }else{
                //     $app[$a]->discountper=0;   
                // }
                $app[$a]->discountper=null;   
          
            $a++;
            }
         
         
          $result[$z]->varients = $app;
            $z++; 
             
            }
 } 
    
            $getevents=DB::table('tbl_events')
            ->where('status',1)
            ->get(); 
            
            $array_eventss=array();
            if($getevents){
            foreach($getevents as $geteventss)
            {
             
             $getevents_message=DB::table('tbl_event_message')
             ->where('event_id','=',$geteventss->id)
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
            }else{
                $message = array('status'=>'0', 'message'=>'Product not found in events');
                return $message;
            }
            
            $prod_varients = DB::table('store_products')
            ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
            ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
            ->where('product.product_id', $product_id)
            ->where('store_products.price','!=',NULL)
            ->where('product.hide',0)
            ->where('product.approved',1)
            ->get();
            
            $dats_p=array();
            foreach($prod_varients as $prodvarients)
            {
             $dats_p[]=$prodvarients->varient_id;   
            }
            
            // print_r($dats_p);
            // die();
            
            $getrating_details = DB::table('product_rating')
            ->join('users','product_rating.user_id','=','users.id')
            ->select('users.name as user_name','product_rating.*')
            ->whereIn('product_rating.varient_id',$dats_p)
            ->where('product_rating.status',2)
            //   ->where('product_rating.store_id', $store_id)
            ->paginate(5);
            
                    
            if(count($getrating_details) > 0 ){
            foreach($getrating_details as $getratings)
            {
            $ratingssss[]=$getratings;
            }
            } else
            {
             $ratingssss=array();   
            }
            
            
            //Product Time Solts
            
             $time_slots_details = DB::table('product_time_slots')
            ->join('tbl_time_slots','product_time_slots.time_slot_id','=','tbl_time_slots.id')
            ->select('tbl_time_slots.time_slots')
            ->where('product_time_slots.product_id',$product_id)
            ->orderBy('tbl_time_slots.seq','ASC')
            ->get();
            
            $other_details =DB::table('product_details')
            ->select('field_type','field_value','character_limt')
            ->where('product_details.product_id',$product_id)
            ->where('product_details.field_type','!=','Date')
            ->get();
            
            // $product_information =DB::table('product_rows')
            // ->select('product_rows_name')
            // ->where('product_rows.product_id',$product_id)
            // ->get();
            
            $product_information = DB::table('product')
    ->join('product_varient', 'product_varient.product_id', '=', 'product.product_id')
    ->join('categories', 'categories.cat_id', '=', 'product.cat_id')
    ->join('categories as cp', 'cp.cat_id', '=', 'categories.parent')
    ->where('product.product_id', $product_id)
    ->select(
        'cp.delivery_information'
     
    )
    ->first();

            
        // Get the client's IP address from the request object
        $ipAddress = $request->ip();
        
        // Make a GET request to the ip-api.com API to get timezone information
        $client = new Client();
        $response = $client->get("http://ip-api.com/json/{$ipAddress}");
        
        // Check if the request was successful
        if ($response->getStatusCode() == 200) {
        $data = json_decode($response->getBody());
        
        // Extract the timezone information from the response
        $timezone = $data->timezone;
        }else
        {
        $timezone="";   
        }
        
            $cureentDate=date('Y-m-d H:i:s');
            $date = new DateTime($cureentDate);
            $date->setTimezone(new DateTimeZone($timezone)); 
            $timezoneDate=$date->format('H:i');
            
            
            $time_slots_details_same_day = DB::table('product_time_slots')
            ->join('tbl_time_slots','product_time_slots.time_slot_id','=','tbl_time_slots.id')
            ->select('tbl_time_slots.time_slots')
            ->where('product_time_slots.product_id',$product_id)
            ->where('tbl_time_slots.time_condition','>=',$timezoneDate)
            ->orderBy('tbl_time_slots.seq','ASC')
            ->get();

            
            
            
            
            
             
          $data=array('detail'=>$prod,'similar_product'=>$prod1,'frequentlyboughttogether_product'=>$prod_1,'events_detail'=>$array_eventss,'rating_review'=>$ratingssss,'time_slots_details'=>$time_slots_details,'other_details'=>$other_details,'delivery_information'=>$product_information,"time_slots_details_same_day"=>$time_slots_details_same_day,'parent_id'=>$parent_id);

            $message = array('status'=>'1', 'message'=>'Products Detail', 'data'=>$data);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'Product not found');
            return $message;
        }
        }else{
            $message = array('status'=>'0', 'message'=>'Product not found');
            return $message;
        }
     }
     catch(Exception $e){
         $message = array('status'=>'0', 'message'=>'Product not found','error'=>$e);
         return $message;
     }
    }  
    
   
    //Category Wise Products
    
    
    
          
  public function main_cat_product(Request $request)
    {
       $cat_id =$request->cat_id;  
       $store_id = $request->store_id;
       $filter1 = $request->byname;
       $filter1 = $request->byname;
   
   
   
//   
//   whereIn(Coulumn_name, Array);

$parent_category = DB::table('categories')
->select('*')
->where('parent',$cat_id)
->get();


$parent_c=array();
foreach($parent_category as $parent_cat)
{
 $parent_c[]=$parent_cat->cat_id;   
}

$cat_id=implode("','", $parent_c);


$cat_ids="'".$cat_id."'";
   
   
    $price1 =DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                  ->select('store_products.price','store_products.stock')                  
                  ->whereIN('product.cat_id',[$cat_ids])
                  ->where('store_products.store_id', $store_id)
                  ->where('store_products.price','!=',NULL)
                  ->where('product.hide',0)
                  ->where('product.approved',1)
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
       
    }elseif($stock == 'all'){
         $stock="!=";
         $by=NULL;
    }else{
      $stock=">="; 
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
       
       $prodsssss =  DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                ->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id') 
                ->select('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type',DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'))
                  ->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating')
        //   ->where('product.cat_id', $cat_id)
        ->whereIn('product.cat_id', [$cat_ids])
          ->where('store_products.store_id', $store_id)
          ->where('store_products.price','!=',NULL)
          ->where('product.hide',0)
          ->where('product.approved',1)
          ->whereBetween('store_products.price',[$min_price, $max_price])
         ->havingBetween('avgrating',[$min_rating, $max_rating])
         ->havingBetween('discountper',[$min_discount, $max_discount])
         ->where('store_products.stock',$stock,$by)
        ->orderBy('product.product_name',$filter1)
          ->paginate(10);
	}else{
	    $prodsssss =  DB::table('store_products')
        ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
         ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
         ->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id') 
         ->select('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type',DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'))
         ->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating')
        //   ->where('product.cat_id', $cat_id)
        ->whereIn('product.cat_id', [$cat_ids])
          ->where('store_products.store_id', $store_id)
          ->where('store_products.price','!=',NULL)
          ->where('product.hide',0)
          ->where('product.approved',1)
         ->whereBetween('store_products.price',[$min_price, $max_price])
        ->havingBetween('avgrating',[$min_rating, $max_rating])
        ->havingBetween('discountper',[$min_discount, $max_discount])
         ->where('store_products.stock',$stock,$by)
          ->paginate(10);
	}  
        $prodsd = $prodsssss->unique('product_id'); 
        
        
         $prod = NULL;
        foreach($prodsd as $store)
        {
           
                $prod[] = $store; 
            
        }
         
        if($prod != NULL){
            $result =array();
            $i = 0;
            $j = 0;
            $m = 0;
            foreach ($prod as $prods) {
                   $a=0;
                  $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
           ->where('varient_id',$prods->varient_id)
           ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
           ->where('deal_product.valid_to','>',$d->toDateString())
           ->first();  
           
           if($deal){
              $prods->price= round($deal->deal_price,2);
              
           }else{
               $sp = DB::table('store_products')
           ->where('varient_id',$prods->varient_id)
           ->where('store_id',$store_id)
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
                          ->where('store_id',$store_id)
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
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $prods->avgrating=$rating; 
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

                $app = json_decode($prods->product_id);
                $apps = array($app);
                $app =  DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                 ->Leftjoin('deal_product','product_varient.varient_id','=','deal_product.varient_id')
                         ->select('store_products.store_id','store_products.stock','product_varient.varient_id', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','deal_product.deal_price', 'deal_product.valid_from', 'deal_product.valid_to')
                         ->where('store_products.store_id', $store_id)
                        ->whereIn('product_varient.product_id', $apps)
                        ->where('store_products.price','!=',NULL)
                         ->where('product_varient.approved',1)
                        ->get();
                $images = DB::table('product_images')
                ->select('image')
                 ->whereIn('product_id', $apps)
                  ->orderBy('type','DESC')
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
                
                  foreach($app as $aa){   
                $d = Carbon::Now(); 
         $deal = DB::table('deal_product')
           ->where('varient_id',$aa->varient_id)
           ->where('store_id',$store_id)
           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
           ->where('deal_product.valid_to','>',$d->toDateString())
           ->first();  
           
           if($deal){
              $app[$a]->price= round($deal->deal_price,2);
              
           }else{
               $sp = DB::table('store_products')
           ->where('varient_id',$aa->varient_id)
           ->where('store_id',$store_id)
           ->first();   
               $app[$a]->price= round($sp->price,2);
            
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
                          ->where('store_id',$store_id)
                          ->first(); 
                    
                 
                          
                 if($wishlist) {
                    $app[$a]->isFavourite='true';  
                 } 
                 else{
                    $app[$a]->isFavourite='false'; 
                 }
                 if($cart) {
                    $app[$a]->cart_qty=$cart->qty;  
                 } 
                 else{
                    $app[$a]->cart_qty=0; 
                 }
                 
                }else{
                 $app[$a]->isFavourite='false'; 
                  $app[$a]->cart_qty=0;
                }
                
                $getrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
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
               $app[$a]->discountper=round($discountper,2);
                }else{
                    $app[$a]->discountper=0;   
                }
                 $app[$a]->maxprice=$price; 
            $a++;
            }
                $result[$i]->varients = $app;
                $i++; 
             
            }

            $message = array('status'=>'1', 'message'=>'Products found', 'data'=>$prod);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'Products not found');
            return $message;
        }
     
    } 
    
    

    function update_noti(Request $request)
    {
      $user_id= $request->user_id;
      $user_ids = DB::table('users')
      ->where('id',$user_id)
      ->update(['noti_popup'=>1]); 
      $message = array('status'=>'1', 'message'=>'Update Successfully');
      return $message;
    }
    
    
    
  function allevent(Request $request)
    {
        $all_events = DB::table('tbl_events')
        ->where('platform','app')
        ->whereIn('status',[3])
        ->get();  
        $message = array('status'=>'1', 'message'=>'All event list','data'=>$all_events);
        return $message;
    }
    
    
    
    public function sub_cat_product(Request $request)
    {
       $cat_id =$request->cat_id;  
       $store_id = $request->store_id;
       $filter1 = $request->byname;
       //$is_subscription = $request->is_subscription;
       $is_subscription=1;
       $page_count = @$request->page;
       $platform = $request->platform;
       $priceSortId = $request->pricesortid;
       $discountSortId = $request->discountsortid;
       $sortId = $request->sortid;
       

    //   $categories_details = DB::table('categories')
    //     ->select('*')
    //     ->where('parent',$cat_id)
    //     ->get();
        
    //     $arry=array();
    //     foreach($categories_details as $categoriesdetails)
    //     {
    //     $arry[]=$categoriesdetails->cat_id;   
    //     }

    $price1 =DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                  ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
                  ->select('store_products.price','product.is_subscription','store_products.stock')                  
                //   ->where('product.cat_id', $cat_id)
                  ->where('product.cat_id',$cat_id)
                //   ->where('store_products.store_id', $store_id)
                //   ->where('product.is_subscription', $is_subscription)
                  ->where('store_products.price','!=',NULL)
                  ->where('product.hide',0)
                  ->where('product.approved',1)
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
       
    }elseif($stock == 'all'){
         $stock="!=";
         $by=NULL;
    }else{
      $stock=">="; 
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

if($sortId != NULL || $priceSortId != NULL || $discountSortId != NULL){
	    
	    $sortlist =DB::table('tbl_sort_by')
        ->where('tbl_sort_by.id',$sortId)
        ->first();
        
        $pricesortlist =DB::table('tbl_sort_by')
        ->where('tbl_sort_by.id',$priceSortId)
        ->first();
        
        $discountsortlist =DB::table('tbl_sort_by')
        ->where('tbl_sort_by.id',$discountSortId)
        ->first();
        

        $min_rating= $request->min_rating;
        if($min_rating == NULL){
        $min_rating=0;  
        }
        $max_rating= $request->max_rating;
        if($max_rating == NULL){
        $max_rating =5;
        }
        
        //Price
        if(@$pricesortlist->type == 'price'){
        $min_price=$pricesortlist->min_price;  
        $max_price=$pricesortlist->max_price; 
        }else
        {
         $min_price=0;  
         $max_price=0;    
        }
        
        //Discount
        if(@$discountsortlist->type == 'discount'){
        $min_discount=$discountsortlist->min_price;  
        $max_discount=$discountsortlist->max_price;
        }else
        {
        $min_discount=0;  
        $max_discount=0;    
        }
        $prodsssss_s =DB::table('store_products');
        $prodsssss_s->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id');
        $prodsssss_s->join ('product', 'product_varient.product_id', '=', 'product.product_id');
        $prodsssss_s->join ('categories', 'categories.cat_id', '=', 'product.cat_id');
        $prodsssss_s->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id'); 
        $prodsssss_s->select('store_products.store_id','product.is_subscription','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product.delivery',DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'));
        $prodsssss_s->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating');
        // $prodsssss_s->where('product.cat_id', $cat_id);
        $prodsssss_s->where('product.cat_id',$cat_id);
        $prodsssss_s->where('categories.status','!=',3);
        // $prodsssss_s->where('store_products.store_id', $store_id);
        // $prodsssss_s->where('product.is_subscription', $is_subscription);
        // $prodsssss_s->where('store_products.price','!=',NULL);
        $prodsssss_s->where('product.hide',0);
        // $prodsssss_s->where('product.approved',1);
        // $prodsssss_s->havingBetween('avgrating',[$min_rating, $max_rating]);
        // $prodsssss_s->havingBetween('discountper',[$min_discount, $max_discount]);
        // $prodsssss_s->where('store_products.stock',$stock,$by);
        // $prodsssss_s->orderBy('product.product_name',$filter1);
        // if($page_count == '0' || $page_count == '1' || empty($page_count)){
        // $prodsssss=$prodsssss_s->paginate(30);
        // }else
        // {
        
        if(@$pricesortlist->type == 'price'){
        $prodsssss_s->whereBetween('store_products.price',[$min_price, $max_price]);
        }

        if(@$discountsortlist->type == 'discount'){
        $prodsssss_s->havingBetween('discountper',[$min_discount, $max_discount]);
        }
        
        if(@$sortlist->type == 'az'){
        $prodsssss_s->orderBy('product.product_name','ASC');
	    }
	    
	    if(@$sortlist->type == 'za'){
        $prodsssss_s->orderBy('product.product_name','DESC');
	    }
	    
	    if(@$sortlist->type == 'lowhigh'){
        $prodsssss_s->orderBy('store_products.price','ASC');
	    }
        
        if(@$sortlist->type == 'highlow'){
        $prodsssss_s->orderBy('store_products.price','DESC');
	    }
	    
	    if(@$sortlist->type == 'new'){
        $prodsssss_s->orderBy('product.product_id','DESC');
	    }
       
        
        $prodsssss=$prodsssss_s->paginate(20);
        //}
	}else{
	    $prodsssss_s =  DB::table('store_products');
        $prodsssss_s->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id');
        $prodsssss_s->join ('product', 'product_varient.product_id', '=', 'product.product_id');
        $prodsssss_s->join ('categories', 'categories.cat_id', '=', 'product.cat_id');
        $prodsssss_s->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id'); 
        $prodsssss_s->select('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product.delivery',DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'),'product.is_subscription');
        $prodsssss_s->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating');
        // $prodsssss_s->where('product.cat_id', $cat_id);
        $prodsssss_s->where('product.cat_id',$cat_id);
        // $prodsssss_s->where('store_products.store_id', $store_id);
        // $prodsssss_s->where('product.is_subscription', $is_subscription);
        // $prodsssss_s->where('store_products.price','!=',NULL);
        $prodsssss_s->where('product.hide',0);
        $prodsssss_s->where('categories.status','!=',3);
        // $prodsssss_s->where('product.approved',1);
        // $prodsssss_s->havingBetween('avgrating',[$min_rating, $max_rating]);
        // $prodsssss_s->havingBetween('discountper',[$min_discount, $max_discount]);
        // $prodsssss_s->where('store_products.stock',$stock,$by);
        // if($page_count == '0' || $page_count == '1' || empty($page_count)){
        // $prodsssss=$prodsssss_s->paginate(30);
        // }else
        // {
        
         
        
        
        $prodsssss=$prodsssss_s->paginate(20);
        //}
	}  
        $prodsd = $prodsssss->unique('product_id'); 
        
        
         $prod = NULL;
        foreach($prodsd as $store)
        {
           
                $prod[] = $store; 
            
        }
         
        if($prod != NULL){
            $result =array();
            $i = 0;
            $j = 0;
            $m = 0;
            foreach ($prod as $prods) {
            // $prods->stock=100; 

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
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                        
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->avg('rating'); 
                    $prods->avgrating=$rating; 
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

                $app = json_decode($prods->product_id);
                $apps = array($app);
                $app =  DB::table('store_products')
                 ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                 ->Leftjoin('deal_product','product_varient.varient_id','=','deal_product.varient_id')
                         ->select('store_products.store_id','store_products.stock','product_varient.varient_id', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','deal_product.deal_price', 'deal_product.valid_from', 'deal_product.valid_to')
                        //  ->where('store_products.store_id', $store_id)
                        ->whereIn('product_varient.product_id', $apps)
                        ->where('store_products.price','!=',NULL)
                         ->where('product_varient.approved',1)
                        ->get();
                $images = DB::table('product_images')
                ->select('image')
                 ->whereIn('product_id', $apps)
                  ->orderBy('type','DESC')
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
                
         foreach($app as $aa){ 
            
        //  $app[$a]->stock=100;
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
                    $app[$a]->isFavourite='true';  
                 } 
                 else{
                    $app[$a]->isFavourite='false'; 
                 }
                 if($cart) {
                    $app[$a]->cart_qty=$cart->qty;  
                 } 
                 else{
                    $app[$a]->cart_qty=0; 
                 }
                 
                }else{
                 $app[$a]->isFavourite='false'; 
                  $app[$a]->cart_qty=0;
                }
                
                $getrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$aa->varient_id)
                          ->where('product_rating.status',2)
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
               $app[$a]->discountper=round($discountper,0);
                }else{
                    $app[$a]->discountper=0;   
                }
                 $app[$a]->maxprice=$price; 
            $a++;
            }
                $result[$i]->varients = $app;
                $i++; 
             
            }

            $message = array('status'=>'1', 'message'=>'Products found', 'data'=>$prod);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'Products not found');
            return $message;
        }
     
    }   
    
    
    
    function celebrationevent(Request $request)
    {
    $all_events = DB::table('tbl_celebration_event')
    ->select('celebration_name','icon')
    ->get();  
    $message = array('status'=>'1', 'message'=>'celebration name list','data'=>$all_events);
    return $message;
    }
    
    
    function addmember(Request $request)
    {
     
    $insertusermembers = DB::table('tbl_user_members')
    ->insertGetId([
    'user_id'=>$request->user_id,
    'name'=>$request->name,
    'relation'=>$request->relation,
    'celebration_name'=>$request->celebration_name,
    'date_day'=>$request->date_day,
    'date_month'=>$request->date_month,
    'date_year'=>$request->date_year,
    'added_on'=>date('Y-m-d H:i:s')
    ]);
    
    
    $all_member = DB::table('tbl_user_members')
    ->select('*')
    ->where('user_id',$request->user_id)
    ->where('is_delete','0')
    ->get();     
        
    $message = array('status'=>'1', 'message'=>'Special day added successfully','data'=>$all_member);
    return $message;            
    
    }
    
    function showmember(Request $request)
    {
    $all_member = DB::table('tbl_user_members')
    ->select('tbl_user_members.*','tbl_celebration_event.icon')
    ->join('tbl_celebration_event','tbl_celebration_event.celebration_name','=','tbl_user_members.celebration_name')
    ->where('tbl_user_members.user_id',$request->user_id)
    ->where('tbl_user_members.is_delete','0')
    ->get();     
    $data=array();
    foreach($all_member as $allmember)
    {
        
        // Get the current day, month, and year
        $currentDay = Carbon::now()->day;
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        
        // Define the specific day, month, and year
        $specificDay = $allmember->date_day;
        $specificMonthString =$allmember->date_month;
        // Convert the month name to its numeric representation
        $specificMonth = Carbon::parse($specificMonthString)->month;
       
        if ($specificMonth < $currentMonth  || ($specificMonth == $currentMonth && $specificDay < $currentDay) ) {
        $specificYear = $currentYear + 1; // If the specific date is in the next year, adjust the year
        } else {
        $specificYear = $currentYear;
        }
        
        // Create Carbon instances for the current and specific dates
        $currentDate = Carbon::createFromDate($currentYear, $currentMonth, $currentDay);
        $specificDate = Carbon::createFromDate($specificYear, $specificMonth, $specificDay);
        
        // Calculate the difference in days
        $daysDifference =$currentDate->diffInDays($specificDate);
        
        if($daysDifference == 0)
        {
          $daysDifferences="Today";  
        }
        else if($daysDifference == 1)
        {
          $daysDifferences="Tommorrow";  
        }
        else
        {
         $daysDifferences="Next ".$daysDifference." Days";
        }
     
        $data[]=array(
        "id"=>$allmember->id,
        "user_id"=>$allmember->user_id,
        "name"=>$allmember->name,
        "relation"=>$allmember->relation,
        "celebration_name"=>$allmember->celebration_name,
        "date_month"=>$allmember->date_month,
        "date_day"=>$allmember->date_day,
        "date_year"=>$allmember->date_year,
        "added_on"=>$allmember->added_on,
        "is_delete"=> $allmember->is_delete,
        "icon"=>$allmember->icon,
        "nextdays"=>$daysDifferences
        );   
    }
        
    $message = array('status'=>'1', 'message'=>'Member List','data'=>$data);
    return $message;            
    }
    
    
   function edit_member(Request $request)
    {
      // echo "hii";exit;
    $all_member = DB::table('tbl_user_members')
    ->select('*')
    ->where('id',$request->id)
    ->first();   
    $message = array('status'=>'1', 'message'=>'Member','data'=>$all_member);
    return $message;   
    }

    
    
    
    function updatemember(Request $request)
    {
    
    $mem_id=$request->mem_id;
    
    $updatemember = DB::table('tbl_user_members')
    ->where('id',$mem_id)
    ->update([
    'user_id'=>$request->user_id,
    'name'=>$request->name,
    'relation'=>$request->relation,
    'celebration_name'=>$request->celebration_name,
    'date_day'=>$request->date_day,
    'date_month'=>$request->date_month,
    'date_year'=>$request->date_year,
    'added_on'=>date('Y-m-d H:i:s')
    ]); 

    $all_member = DB::table('tbl_user_members')
    ->select('*')
    ->where('user_id',$request->user_id)
    ->where('is_delete','0')
    ->get();     
        
    $message = array('status'=>'1', 'message'=>'Special day updated successfully','data'=>$all_member);
    return $message;            
    
    }
    
    
    function deletemember(Request $request)
    {
    
    $mem_id=$request->mem_id;
    $updatemember = DB::table('tbl_user_members')
    ->where('id',$mem_id)
    ->update([
    'is_delete'=>1
    ]); 

    $all_member = DB::table('tbl_user_members')
    ->select('*')
    ->where('user_id',$request->user_id)
    ->where('is_delete','0')
    ->get();     
        
    $message = array('status'=>'1', 'message'=>'Special day deleted successfully','data'=>$all_member);
    return $message;            
    
    }
    
    function sortfillter(Request $request)
    {
        $filterPrice = DB::table('tbl_sort_by')
        ->select('id','type','name')
        ->where('filter','filter')
        ->where('type','price')
        ->orderBy('type')
        ->get();
        
        $filterDiscount = DB::table('tbl_sort_by')
        ->select('id','type','name')
        ->where('filter','filter')
        ->where('type','discount')
        ->orderBy('type')
        ->get();
        
        $sort = DB::table('tbl_sort_by')
        ->select('id','type','name')
        ->where('filter','sort')
        ->orderBy('seq','ASC')
        ->get();
        
        $occasion= DB::table('tbl_search_occasion')
        ->select('id','name')
        ->orderBy('name','ASC')
        ->get();
    
    $message = array('status'=>'1', 'message'=>'Filter Data','filter_price'=>$filterPrice,'filter_discount'=>$filterDiscount,'sort'=>$sort,'ocassion'=>$occasion);
    
    return $message;                
        
    }
    
    
    
    public function subcateeList(Request $request)
    {
    
    $cat_id = $request->cat_id;
    $catList = DB::table('categories')
    ->select('categories.status','categories.order_list','categories.title','categories.cat_id','categories.image', 'categories.description')
    ->where('categories.parent', $cat_id)
    ->where('categories.status', '!=', '3')
    ->orderBy('categories.cat_id','asc')
    ->get();
    
    $message = array('status'=>'1', 'message'=>'Sub Categery List','subcatlist'=>$catList);
    return $message;                
    
    }  
    
    
            
        public function get_daytimeslot(Request $request)
        {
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
        
            // Now continue with the rest of your function logic
            $date = $request->date;
            $formattedDate = \Carbon\Carbon::createFromFormat('Y-m-d', $date)->format('d-m-Y');
        
            $providedDate = $carbon->createFromFormat('d-m-Y', $formattedDate);
            $today = Carbon::now()->setTimezone($timezone)->toDateString();
        
            // Get tomorrow's date
            $tomorrow = Carbon::now()->setTimezone($timezone)->addDay()->toDateString();
        
            $day = $carbon->createFromFormat('d-m-Y', $formattedDate)->format('l'); // Get the day name
            $product_id = $request->product_id;
            
            $varientDetails = DB::table('product_varient')
            ->where('varient_id', $product_id)
            ->first();
            
            $product_id = @$varientDetails->product_id;
            $vendor_product = DB::table('vendor_products')
                                ->where('product_id',$product_id)
                                ->first();
                                
                                
        
            if ($vendor_product) {
                $store_id = $vendor_product->store_id;
                $vendor_timeslots = DB::table('vendor_timeslots')
                                    ->select('time_slot')
                                    ->where('store_id', $store_id)
                                    ->where('day', $day)
                                    ->get();
        
                $combined_data = [];
                $current_time = Carbon::now($timezone);
                
                foreach ($vendor_timeslots as $timeslot) {
                    $time_slot_data = DB::table('tbl_time_slots')
                                        ->select('id', 'time_slots')
                                        ->where('id', $timeslot->time_slot)
                                        ->where('status',0)
                                        ->first();
                    if ($time_slot_data) {
                        $time_parts = explode(' - ', $time_slot_data->time_slots);
                        $start_time = $time_parts[0];
        
                        $current_timenew = $current_time->format('h:i a');
                        $noon = Carbon::createFromFormat('h:i a', '12:00 pm', $timezone);
                        $current_time_carbon = Carbon::createFromFormat('h:i a', $current_timenew, $timezone);
                        $start_time_carbon = Carbon::createFromFormat('h:i a', $start_time, $timezone);
                        $four_pm = Carbon::createFromFormat('h:i a', '04:00 pm', $timezone);
                        // echo "<pre>"; print_r($current_time_carbon); exit;
                        $eight_pm = Carbon::createFromFormat('h:i a', '08:00 pm', $timezone);
                        $eight_am = Carbon::createFromFormat('h:i a', '08:00 am', $timezone);
                        $eleven_pm = Carbon::createFromFormat('h:i a', '11:00 pm', $timezone);
        
                        if ($providedDate->isSameDay($today)) {
                            if ($current_time_carbon->greaterThan($four_pm)) {
                                continue;
                            }
                            if ($current_time_carbon->greaterThan($noon)) {
                                if($start_time_carbon->greaterThan($noon) && $start_time_carbon->lessThan($eight_pm)){
                               
                                    $combined_data[] = [
                                        'time_slot_id' => $time_slot_data->id,
                                        'time_slot' => $time_slot_data->time_slots,
                                    ];
                                  }
                            } elseif ($current_time_carbon->lessThan($noon)) {
                               if($start_time_carbon->greaterThanOrEqualTo($noon)){
                                   if ($start_time_carbon->lessThanOrEqualTo($four_pm)) { //added on 20-8-2024 priyanka
                                        $combined_data[] = [
                                            'time_slot_id' => $time_slot_data->id,
                                            'time_slot' => $time_slot_data->time_slots,
                                        ];
                                   }
                              }
                           
                              
                            }
                        } elseif ($providedDate->isSameDay($tomorrow)) {
                            if ($current_time_carbon->greaterThanOrEqualTo($eleven_pm) && $start_time_carbon->lessThan($noon)) {
                              
                            }else{
                                $combined_data[] = [
                                      'time_slot_id' => $time_slot_data->id,
                                      'time_slot' => $time_slot_data->time_slots,
                                    ];
                            }
                        } elseif ($providedDate->isFuture()) {
                            $combined_data[] = [
                                'time_slot_id' => $time_slot_data->id,
                                'time_slot' => $time_slot_data->time_slots,
                            ];
                        }
                    }
                }
        
                if (count($combined_data) > 0) {
                    $message = [
                        'status' => '1',
                        'message' => 'Time Slots',
                        'data' => $combined_data
                    ];
                } else {
                    $message = [
                        'status' => '0',
                        'message' => 'No Time Slots available'
                    ];
                }
            } else {
                $message = [
                    'status' => '0',
                    'message' => 'Product not found'
                ];
            }
            return $message;
        }
           
        
    public function fetchCountryCode(Request $request)
        {
            $ipAddress = $request->ip();
            $client = new Client();
            $response = $client->get("http://ip-api.com/json/{$ipAddress}");
        
            if ($response->getStatusCode() == 200) {
                $data_ss = json_decode($response->getBody());
                $countryCode = $data_ss->countryCode;
                          //  echo '<pre>'; print_r($data_ss); echo '</pre>'; exit;

                
                $message = [
                  'status' => '1',
                  'message' => $countryCode
                  ];

            }else{
              $message = [
                'status' => '0',
                'countryCode' => 'Country not found'
                ];

            }
            return $message;
     
        }
    
    
    
    public function subcatlist(Request $request)
    {
    $cat_id = $request->cat_id;
    $catList = DB::table('categories')
    ->select('cat_id','title','image','parent')
    ->where('categories.parent', $cat_id)
    ->where('categories.status', 1)
    ->orderBy('categories.cat_id','asc')
    ->get();
    $message = ['status' => '1','message' => 'Category List','data'=>$catList];
    return $message;      
    }
 
    
    /////////////////////NIkhill added product detail api
    
//     public function product_det(Request $request)
// {
//     try {
//         // Validate required parameters
//         if (!$request->has('product_id')) {
//             return response()->json(['status' => '0', 'message' => 'Product ID is required']);
//         }

//         $product_id = $request->product_id;
//         $store_id = $request->store_id ?? null;
//         $user_id = $request->user_id ?? null;
//         $is_subscription = 1; // Hardcoded as per original code

//         // Get main product details
//         $prod = $this->getMainProductDetails($product_id, $is_subscription, $store_id);

//         if (!$prod) {
//             return response()->json(['status' => '0', 'message' => 'Product not found']);
//         }

//         // Process product data
//         $prod = $this->processProductData($prod, $user_id, $store_id);

//         // Get similar products
//         $similarProducts = $this->getSimilarProducts($prod->cat_id, $is_subscription, $store_id, $user_id);

//         // Get frequently bought together products
//         $frequentlyBoughtProducts = $this->getFrequentlyBoughtProducts($prod->cat_id, $is_subscription, $store_id, $user_id);

//         // Get events data
//         $eventsData = $this->getEventsData();

//         // Get product variants for ratings
//         $productVariants = $this->getProductVariants($product_id);
//         $variantIds = $productVariants->pluck('varient_id')->toArray();

//         // Get ratings and reviews
//         $ratings = $this->getProductRatings($variantIds, $store_id);

//         // Get time slots and other details
//         $timeSlots = $this->getTimeSlots($product_id);
//         $otherDetails = $this->getOtherProductDetails($product_id);
//         $productInfo = $this->getProductInformation($product_id);

//         // Get same-day time slots based on timezone
//         $timezone = $this->getClientTimezone($request);
//         $sameDayTimeSlots = $this->getSameDayTimeSlots($product_id, $timezone);

//         // Prepare final response
//         $responseData = [
//             'detail' => $prod,
//             'similar_product' => $similarProducts,
//             'frequentlyboughttogether_product' => $frequentlyBoughtProducts,
//             'events_detail' => $eventsData,
//             'rating_review' => $ratings,
//             'time_slots_details' => $timeSlots,
//             'other_details' => $otherDetails,
//             'delivery_information' => $productInfo,
//             'time_slots_details_same_day' => $sameDayTimeSlots
//         ];

//         return response()->json(['status' => '1', 'message' => 'Products Detail', 'data' => $responseData]);

//     } catch (\Exception $e) {
//         \Log::error('Product detail error: ' . $e->getMessage());
//         return response()->json(['status' => '0', 'message' => 'An error occurred while processing your request']);
//     }
// }

// Helper methods

// private function getMainProductDetails($product_id, $is_subscription, $store_id)
// {
//     $prod = DB::table('store_products')
//         ->join('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
//         ->join('product', 'product_varient.product_id', '=', 'product.product_id')
//         ->where('product.product_id', $product_id)
//         ->where('store_products.price', '!=', NULL)
//         ->where('product.hide', 0)
//         ->where('product.approved', 1)
//         ->first();

//     return $prod ?: null;
// }

// private function processProductData($prod, $user_id, $store_id)
// {
//     // Add category title
//     $prod = $this->addCategoryTitle($prod);

//     // Process pricing (deal or regular)
//     $prod = $this->processProductPricing($prod, $store_id);

//     // Process user-specific data (wishlist, cart)
//     $prod = $this->processUserSpecificData($prod, $user_id, $store_id);

//     // Process variant data
//     $prod = $this->processVariantData($prod);

//     // Process flavor data
//     $prod = $this->processFlavorData($prod);

//     // Add category date range
//     $prod = $this->addCategoryDateRange($prod);

//     // Process ratings
//     $prod = $this->processProductRatings($prod, $store_id);

//     // Calculate discount percentage
//     $prod = $this->calculateDiscountPercentage($prod);

//     return $prod;
// }

// private function addCategoryTitle($prod)
// {
//     $fetchcategory = DB::table('categories')
//         ->where('cat_id', $prod->cat_id)
//         ->first();

//     if ($fetchcategory) {
//         $parentCategory = DB::table('categories')
//             ->where('cat_id', $fetchcategory->parent)
//             ->first();

//         $prod->cat_title = $parentCategory ? $parentCategory->title : null;
//     } else {
//         $prod->cat_title = null;
//     }

//     return $prod;
// }

// private function processProductPricing($prod, $store_id)
// {
//     $d = Carbon::now();
//     $deal = DB::table('deal_product')
//         ->where('varient_id', $prod->varient_id)
//         ->whereDate('valid_from', '<=', $d->toDateString())
//         ->where('valid_to', '>', $d->toDateString())
//         ->first();

//     $prod->price = $deal 
//         ? round($deal->deal_price, 2)
//         : round(DB::table('store_products')
//             ->where('varient_id', $prod->varient_id)
//             ->value('price'), 2);

//     return $prod;
// }

// private function processUserSpecificData($prod, $user_id, $store_id)
// {
//     if ($user_id) {
//         // Wishlist check
//         $wishlist = DB::table('wishlist')
//             ->where('varient_id', $prod->varient_id)
//             ->where('user_id', $user_id)
//             ->exists();

//         $prod->isFavourite = $wishlist ? 'true' : 'false';

//         // Cart check
//         $cart = DB::table('store_orders')
//             ->where('varient_id', $prod->varient_id)
//             ->where('store_approval', $user_id)
//             ->where('order_cart_id', 'incart')
//             ->first();

//         if ($cart) {
//             $prod->cart_qty = $cart->qty;
//             $prod->cart_personalized_message = $cart->personalized_message ?? "";
//             $prod->cart_delivery_time = $cart->delivery_time ?? "";
//             $prod->cart_delivery_date = $cart->delivery_date ?? "";
//         } else {
//             $prod->cart_qty = 0;
//             $prod->cart_personalized_message = "";
//             $prod->cart_delivery_time = "";
//             $prod->cart_delivery_date = "";
//         }
//     } else {
//         $prod->isFavourite = 'false';
//         $prod->cart_qty = 0;
//         $prod->cart_personalized_message = "";
//         $prod->cart_delivery_time = "";
//         $prod->cart_delivery_date = "";
//     }

//     return $prod;
// }

// private function processVariantData($prod)
// {
//     $prod->egg_eggless = $prod->varient 
//         ? explode(',', $prod->varient) 
//         : [];

//     return $prod;
// }

// private function processFlavorData($prod)
// {
//     if ($prod->flavour) {
//         $flavourData = explode(',', $prod->flavour);
//         $prod->flavour = DB::table('flavours')
//             ->select('name')
//             ->whereIn('id', $flavourData)
//             ->get();
//     } else {
//         $prod->flavour = [];
//     }

//     return $prod;
// }

// private function addCategoryDateRange($prod)
// {
//     $parentCategory = DB::table('categories')
//         ->where('cat_id', $prod->cat_id)
//         ->first();

//     if ($parentCategory) {
//         $parentDetails = DB::table('categories')
//             ->where('cat_id', $parentCategory->parent)
//             ->first();

//         if ($parentDetails) {
//             $prod->from_date = $parentDetails->from_date;
//             $prod->to_date = $parentDetails->to_date;
//         }
//     }

//     return $prod;
// }

// private function processProductRatings($prod, $store_id)
// {
//     $ratings = DB::table('product_rating')
//         ->where('varient_id', $prod->varient_id)
//         ->where('status', 2);

//     if ($ratings->exists()) {
//         $prod->countrating = $ratings->count();
//         $prod->avgrating = $ratings->avg('rating');
//     } else {
//         $prod->avgrating = 0;
//         $prod->countrating = 0;
//     }

//     return $prod;
// }

// private function calculateDiscountPercentage($prod)
// {
//     if ($prod->mrp != 0) {
//         $discountper = 100 - (($prod->price * 100) / $prod->mrp);
//         $prod->discountper = round($discountper);
//     } else {
//         $prod->discountper = 0;
//     }

//     return $prod;
// }

// private function getSimilarProducts($cat_id, $is_subscription, $store_id, $user_id)
// {
//     $products = DB::table('store_products')
//         ->join('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
//         ->join('product', 'product_varient.product_id', '=', 'product.product_id')
//         ->join('categories', 'categories.cat_id', '=', 'product.cat_id')
//         ->where('product.cat_id', $cat_id)
//         ->where('categories.status', '!=', 3)
//         ->where('store_products.price', '!=', NULL)
//         ->where('product.hide', 0)
//         ->where('product.approved', 1)
//         ->inRandomOrder()
//         ->paginate(5);

//     $uniqueProducts = $products->unique('product_id');
//     $result = [];

//     foreach ($uniqueProducts as $product) {
//         $product = $this->processProductPricing($product, $store_id);
//         $product = $this->processUserSpecificData($product, $user_id, $store_id);
//         $product = $this->processProductRatings($product, $store_id);
//         $product->discountper = null;
        
//         // Get variants, images, tags for each product
//         $product->varients = $this->getProductVariants($product->product_id, $store_id, $user_id);
//         $product->images = $this->getProductImages($product->product_id);
//         $product->tags = $this->getProductTags($product->product_id);
        
//         $result[] = $product;
//     }

//     return $result;
// }

// private function getFrequentlyBoughtProducts($cat_id, $is_subscription, $store_id, $user_id)
// {
//     $checkdata = DB::table('categories')
//         ->where('cat_id', $cat_id)
//         ->first();

//     $excludedCats = [];
//     if ($checkdata) {
//         $excludedCats = DB::table('categories')
//             ->where('parent', $checkdata->parent)
//             ->pluck('cat_id')
//             ->toArray();
//     }

//     $products = DB::table('store_products')
//         ->join('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
//         ->join('product', 'product_varient.product_id', '=', 'product.product_id')
//         ->join('categories', 'categories.cat_id', '=', 'product.cat_id')
//         ->whereNotIn('product.cat_id', $excludedCats)
//         ->where('store_products.price', '!=', NULL)
//         ->where('product.hide', 0)
//         ->where('product.approved', 1)
//         ->where('categories.status', '!=', 3)
//         ->inRandomOrder()
//         ->paginate(10);

//     $uniqueProducts = $products->unique('product_id');
//     $result = [];

//     foreach ($uniqueProducts as $product) {
//         $product = $this->processProductPricing($product, $store_id);
//         $product = $this->processUserSpecificData($product, $user_id, $store_id);
//         $product = $this->processProductRatings($product, $store_id);
//         $product->discountper = null;
        
//         // Get variants, images, tags for each product
//         $product->varients = $this->getProductVariants($product->product_id, $store_id, $user_id);
//         $product->images = $this->getProductImages($product->product_id);
//         $product->tags = $this->getProductTags($product->product_id);
        
//         $result[] = $product;
//     }

//     return $result;
// }

// private function getEventsData()
// {
//     $events = DB::table('tbl_events')
//         ->where('status', 1)
//         ->get();

//     $eventsData = [];
//     foreach ($events as $event) {
//         $messages = DB::table('tbl_event_message')
//             ->where('event_id', $event->id)
//             ->get();

//         $eventsData[] = [
//             'id' => $event->id,
//             'event_name' => $event->event_name,
//             'event_description' => $event->event_description,
//             'event_banner_img' => $event->event_banner_img,
//             'colorcode' => $event->colorcode,
//             'events_message' => $messages
//         ];
//     }

//     return $eventsData;
// }

// private function getProductVariants($product_id)
// {
//     return DB::table('store_products')
//         ->join('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
//         ->where('product_varient.product_id', $product_id)
//         ->where('store_products.price', '!=', NULL)
//         ->where('product_varient.approved', 1)
//         ->get();
// }

// private function getProductRatings($variantIds, $store_id)
// {
//     return DB::table('product_rating')
//         ->join('users', 'product_rating.user_id', '=', 'users.id')
//         ->select('users.name as user_name', 'product_rating.*')
//         ->whereIn('product_rating.varient_id', $variantIds)
//         ->where('product_rating.status', 2)
//         ->paginate(5);
// }

// private function getTimeSlots($product_id)
// {
//     return DB::table('product_time_slots')
//         ->join('tbl_time_slots', 'product_time_slots.time_slot_id', '=', 'tbl_time_slots.id')
//         ->select('tbl_time_slots.time_slots')
//         ->where('product_time_slots.product_id', $product_id)
//         ->orderBy('tbl_time_slots.seq', 'ASC')
//         ->get();
// }

// private function getOtherProductDetails($product_id)
// {
//     return DB::table('product_details')
//         ->select('field_type', 'field_value', 'character_limt')
//         ->where('product_id', $product_id)
//         ->where('field_type', '!=', 'Date')
//         ->get();
// }

// private function getProductInformation($product_id)
// {
//     return DB::table('product_rows')
//         ->select('product_rows_name')
//         ->where('product_id', $product_id)
//         ->get();
// }

// private function getClientTimezone($request)
// {
//     try {
//         $ipAddress = $request->ip();
//         $client = new Client();
//         $response = $client->get("http://ip-api.com/json/{$ipAddress}");
        
//         if ($response->getStatusCode() == 200) {
//             $data = json_decode($response->getBody());
//             return $data->timezone ?? 'UTC';
//         }
//     } catch (\Exception $e) {
//         \Log::error('Timezone detection error: ' . $e->getMessage());
//     }
    
//     return 'UTC';
// }

// private function getSameDayTimeSlots($product_id, $timezone)
// {
//     try {
//         $date = new DateTime('now', new DateTimeZone($timezone));
//         $currentTime = $date->format('H:i');

//         return DB::table('product_time_slots')
//             ->join('tbl_time_slots', 'product_time_slots.time_slot_id', '=', 'tbl_time_slots.id')
//             ->select('tbl_time_slots.time_slots')
//             ->where('product_time_slots.product_id', $product_id)
//             ->where('tbl_time_slots.time_condition', '>=', $currentTime)
//             ->orderBy('tbl_time_slots.seq', 'ASC')
//             ->get();
//     } catch (\Exception $e) {
//         \Log::error('Same day time slots error: ' . $e->getMessage());
//         return collect();
//     }
// }

// private function getProductImages($product_id)
// {
//     $images = DB::table('product_images')
//         ->select('image')
//         ->where('product_id', $product_id)
//         ->orderBy('type', 'DESC')
//         ->get();

//     return $images->count() > 0 
//         ? $images 
//         : DB::table('product')
//             ->select('product_image as image')
//             ->where('product_id', $product_id)
//             ->get();
// }

// private function getProductTags($product_id)
// {
//     return DB::table('tags')
//         ->where('product_id', $product_id)
//         ->get();
// }
    
    public function getFilterData(Request $request)
{
    $cat_id = intval($request->cat_id);
    // --------------------------------------------
    // IF cat_id = 0 => SHOW ALL FILTERS
    // --------------------------------------------
    if ($cat_id == 0) {
        $showColor      = true;
        $showPackaging  = true;
        $showPlants     = true;
        $showFlavour    = true;
        $showVariant    = true;
        $showType       = true;
        $showDelivery   = true;
    }
    else {
        // --------------------------------------------
        // OLD LOGIC (CATEGORY SPECIFIC VISIBILITY)
        // --------------------------------------------
        $showColor      = !in_array($cat_id, [8,18,17,7]);
        $showPackaging  = ($cat_id != 8);
        $showPlants     = ($cat_id == 18);
        $showFlavour    = ($cat_id == 8);
        $showVariant    = ($cat_id == 8);
        $showType       = ($cat_id == 8);
        $showDelivery   = true; // Always true
    }
    // --------------------------------------------
    // DATABASE FETCH
    // // --------------------------------------------
    // $flavours = DB::table('flavours')->where('type', 1)->get();
    // $colors   = DB::table('flavours')->where('type', 0)->get();
    // $plants   = DB::table('tbl_plant_filter')->where('is_deleted', 1)->get();
    // $packs    = DB::table('tbl_packaging_filter')->where('is_deleted', 1)->get();
    $flavours = DB::table('flavours')->where('type', 1)->where('status', 'active')->get();
    $colors   = DB::table('flavours')->where('type', 0)->where('status', 'active')->get();
    $plants   = DB::table('tbl_plant_filter')->where('is_deleted', 1)->get();
    $packs    = DB::table('tbl_packaging_filter')->where('is_deleted', 1)->get();
    $variants = DB::table('categories as c')
        ->join('categories as subcat', 'subcat.parent', '=', 'c.cat_id')
        ->join('product as p', 'p.cat_id', '=', 'subcat.cat_id')
        ->join('product_varient as pv', 'pv.product_id', '=', 'p.product_id')
        ->where('subcat.parent', 8)
        ->where('p.hide', '!=', 1)
        ->groupBy('pv.quantity', 'pv.unit')
        ->select('p.*', 'pv.*', 'subcat.parent', 'subcat.cat_id')
        ->get();
    $occasion = DB::table('tbl_search_occasion')
        ->select('id','name')
        ->where('is_delete', 0)
        ->get();
    // --------------------------------------------
    // STATIC FILTERS
    // --------------------------------------------
    $types = [
        ['id' => 1, 'name' => 'Egg'],
        ['id' => 2, 'name' => 'Eggless']
    ];
    $deliveryTypes = [
        ['id' => 1, 'name' => 'Express Delivery'],
        ['id' => 2, 'name' => 'Same Day Delivery'],
        ['id' => 3, 'name' => 'Scheduled Delivery']
    ];
    // --------------------------------------------
    // RESPONSE
    // --------------------------------------------
    return [
        'status'  => '1',
        'message' => 'All filter data',
        'data' => [
            'occasion' => [
                'title' => 'Occasion',
                'items' => $occasion
            ],
            'delivery' => [
                'title' => 'Delivery Type',
                'items' => $showDelivery ? $deliveryTypes : []
            ],
            'colors' => [
                'title' => 'Color Palette',
                'items' => $showColor ? $colors : []
            ],
            'packs' => [
                'title' => 'Packaging',
                'items' => $showPackaging ? $packs : []
            ],
            'plants' => [
                'title' => 'Plants',
                'items' => $showPlants ? $plants : []
            ],
            'flavours' => [
                'title' => 'Flavours',
                'items' => $showFlavour ? $flavours : []
            ],
            'variants' => [
                'title' => 'Variants',
                'items' => $showVariant ? $variants : []
            ],
            'types' => [
                'title' => 'Type',
                'items' => $showType ? $types : []
            ]
        ]
    ];
}


    
    public function getpicks(Request $request)
	{
			$getPicks=DB::table('Exclusive_Picks')->where('ep_status',1)->get();
			  return response()->json([
                'status' => true,
                'message' => 'Exclusive Picks.',
                'picks' => $getPicks,
            ], 200);
			
	}
	
	public function offerStatus(Request $request)
	{
		$getofferStatus=DB::table('product_offer_enable_disable')->first();
		
		 $message = array('status'=>'1', 'message'=>'Offer Enable Disable','data'=>$getofferStatus);
    return $message;      
	}
	
	public function delivery_typeApi(Request $request)
	{
		$ipAddress = $request->ip();
        
          $client = new Client();
          $response = $client->get("http://ip-api.com/json/{$ipAddress}");
          if ($response->getStatusCode() == 200) {
              $data_ss = json_decode($response->getBody());
              $timezone = $data_ss->timezone;
          } else {
              //$timezone = "";
         }
      	//$timezone="";
          $carbon = new Carbon();
          $carbon->setTimezone($timezone);
		$getDeliveryType=$request->delivery_type_array;
		
		$types = $request->input('delivery_type_array');
		$currentTime = Carbon::now('Asia/Dubai');
		$deliveryDateInput = $request->dateToPass ?? null;
		//echo 'ct'.$currentTime;
		//$currentTime = Carbon::createFromTime(22, 0, 0, 'Asia/Dubai');
		//echo '<br>ct9'.$currentTime1;
			if(count($getDeliveryType)==1)
			  {
				foreach($getDeliveryType as $deliveryId)
				{
					if($deliveryId==1)
					{
						if($deliveryDateInput)
						{
							$dateSend=$deliveryDateInput;
						}
						else
						{
							$dateSend=Carbon::now()->format('Y-m-d'); 
						}
						$deliveryDate = Carbon::parse($dateSend, 'Asia/Dubai');
						$newTime = $currentTime->copy()->addHours(2);
						
							$slots = DB::table('tbl_time_slots')->where('status', 0)->orderBy('seq', 'asc')->get();

							$availableSlots = collect(); // Empty collection to hold only one slot

							foreach ($slots as $slot) {

							[$startStr, $endStr] = explode(' - ', $slot->time_slots);

							// Anchor times to delivery date
							$startTime = Carbon::createFromFormat('g:i A', trim($startStr))
								->setDateFrom($deliveryDate);

							$endTime = Carbon::createFromFormat('g:i A', trim($endStr))
								->setDateFrom($deliveryDate);

							// Handle overnight slots (e.g. 10 PM - 2 AM)
							if ($endTime->lte($startTime)) {
								$endTime->addDay();
							}

							if ($deliveryDate->isToday()) {
								// Only slots starting at least 2 hours after now
								$twoHoursLater = $currentTime->copy()->addHours(2);

								if($currentTime->hour < 17)
								{
									if ($endTime->gt($twoHoursLater)) {
										$availableSlots->push($slot);
										$message='Your product will be delivered within 2 hours.';
										break;
									}
									
								}
								else
								{
									//return false;
									 $message = 'For express delivery, please place order before 5 PM or select next date';
								}
							} else if ($deliveryDate->isTomorrow()) {
								// Tomorrow special condition
								if ($slot->seq == 1 && $currentTime->hour >= 22) {
									// No slot available for first sequence if it's late night
									continue; 
								}
								$availableSlots->push($slot);
								$message = '';

							} else {
								// ELSE CONDITION: Any date after tomorrow
								// Here we assume **all slots are available**
								$availableSlots->push($slot);
								$message = '';
							}
						}


						
						$date=$dateSend; 
						$message=$message;
						$timeslotcheck='yes';
						$time=$availableSlots;
						$type=1;
					}
					else if($deliveryId==2)
					{
						$slotStatus='yes';
						if($deliveryDateInput)
						{
							$dateSend=$deliveryDateInput;
						}
						else
						{
							$dateSend=Carbon::now()->format('Y-m-d'); 
						}
						$deliveryDate = Carbon::parse($dateSend, 'Asia/Dubai');

								$newTime = $currentTime->copy()->addHours(2);
								
								$slots = DB::table('tbl_time_slots')->where('status',0)->orderBy('seq', 'asc')->get();

						$availableSlots = $slots->filter(function($slot) use ($currentTime, $deliveryDate) {

							[$startStr, $endStr] = explode(' - ', $slot->time_slots);

							$startTime = Carbon::createFromFormat('g:i A', trim($startStr), 'Asia/Dubai')
								->setDateFrom($deliveryDate);
							$endTime   = Carbon::createFromFormat('g:i A', trim($endStr), 'Asia/Dubai')
								->setDateFrom($deliveryDate);

							// Handle overnight slots
							if ($endTime->lte($startTime)) {
								$endTime->addDay();
							}

							// CASE 1: Delivery is today → only slots starting at least 2 hours from now
							if ($deliveryDate->isToday()) {
								
								
								$twoHoursLater = $currentTime->copy()->addHours(2);
								$checkTime = $twoHoursLater->copy();
								//echo $currentTime->hour;
								if($currentTime->hour < 17)
								{
									
									 return
											$checkTime->betweenIncluded($startTime, $endTime)
											|| $startTime->gte($checkTime);
								}
								else
								{
									return false;
								}
							}

							// CASE 2: Delivery is tomorrow → optionally hide first slot if current time >= 10 PM
							if ($deliveryDate->isTomorrow()) {
								if ($slot->seq == 1 && $currentTime->hour >= 22) {
									return false;
								}
							}

							// CASE 3: Future dates → show all slots
							return true;

						});
						//print_r($availableSlots);
					
						$date=$dateSend; 
						
						// Check if today and after 5 PM
						if ($deliveryDate->isToday() && $currentTime->hour >= 17) {
							
							$message = "For Same Day delivery, please place order before 5 PM or select next day date";
							$slotStatus = 'no';
							$availableSlots = collect(); // empty slots
						} 
						// Else check if any slots are available
						elseif (count($availableSlots) > 0) {
							$message = '';
							$slotStatus = 'yes';
						} 
						// No slots available
						else {
							$message = "No Slot Available To Place Order";
							$slotStatus = 'no';
						}

						
						$availableSlots = $availableSlots->values();
						$message=$message;
						$timeslotcheck=$slotStatus;
						$time=$availableSlots;
						$type=2;
					}
					else if($deliveryId==3)
					{
						

						$deliveryDateInput = $request->dateToPass ?? null;
						
						
						try {
								// Parse the delivery date input (user's selected date)
								$deliveryDate = $deliveryDateInput 
									? Carbon::parse(trim($deliveryDateInput), 'Asia/Dubai')
									: Carbon::now('Asia/Dubai')->addDay(); // default to next day
							} catch (\Exception $e) {
								$deliveryDate = Carbon::now('Asia/Dubai')->addDay();
							}

							// Check if delivery date is tomorrow relative to today
							

							
						if ($deliveryDate->isToday()) {
							$date='';
							$message="For Schedule Product You Can Not Select Today's Date";

							$time=[];
							$timeslotcheck='no';
							$type=3;
							break;
						}

						$slots = DB::table('tbl_time_slots')->where('status',0)->orderBy('seq', 'asc')->get();

						$availableSlots = $slots->filter(function($slot) use ($currentTime, $deliveryDate) {

							[$startStr, $endStr] = explode(' - ', $slot->time_slots);

							$startTime = Carbon::createFromFormat('g:i A', trim($startStr), 'Asia/Dubai');
							$endTime   = Carbon::createFromFormat('g:i A', trim($endStr), 'Asia/Dubai');

							// Handle overnight slots (e.g., 08:00 PM - 12:00 AM)
							if ($endTime->lte($startTime)) {
								$endTime->addDay();
							}
							$isTomorrowDelivery = $deliveryDate->toDateString() == $currentTime->copy()->addDay()->toDateString();
							//echo $currentTime->hour;
							// Hide first slot only if delivery date is next day AND current time >= 10 PM
							if ($slot->seq == 1 &&
								 $isTomorrowDelivery && $currentTime->hour >= 22
							) {
								return false;
							}

							

							// If delivery date is in the future, show all slots
							return true;
						});

						$date=$deliveryDate->format('Y-m-d');;
						$message='';
						
						$time=$availableSlots;
						$timeslotcheck='yes';
						$type=3;
					}
					
					else
					{
						


						
						$date='';
						$message='';
						$time=[];
						$timeslotcheck='';
						$type='';
					}

				}
			  }
		
				else if(count($getDeliveryType)==2)
				{
					if(in_array(1,$getDeliveryType) && in_array(2,$getDeliveryType))
					{
						$newTime = $currentTime->copy()->addHours(2);
						if($deliveryDateInput)
						{
							$dateSend=$deliveryDateInput;
						}
						else
						{
							$dateSend=Carbon::now()->format('Y-m-d'); 
						}
						$deliveryDate = Carbon::parse($dateSend, 'Asia/Dubai');

							if (!$deliveryDate->isToday()) {
									
									$date = '';
									$message = 'Express and Same Day items cannot be delivered on a future date. Please choose today or remove Scheduled items';
									$timeslotcheck = 'no';
									$time = [];
									$type = '1 and 2';

									// STOP further processing
									 return response()->json([
											'status' => true,
											'Title' => 'Delivery.',
											'Date' => $date,
											'time'=>$time,
											'message'=>$message,
											'timeslotStatus'=>$timeslotcheck,
											'type'=>$type,
										], 200);
								}
							
								$newTime = $currentTime->copy()->addHours(2);
								
								$slots = DB::table('tbl_time_slots')->where('status',0)->orderBy('seq', 'asc')->get();

						$availableSlots = $slots->filter(function($slot) use ($currentTime, $deliveryDate) {

							[$startStr, $endStr] = explode(' - ', $slot->time_slots);

							$startTime = Carbon::createFromFormat('g:i A', trim($startStr), 'Asia/Dubai')
								->setDateFrom($deliveryDate);
							$endTime   = Carbon::createFromFormat('g:i A', trim($endStr), 'Asia/Dubai')
								->setDateFrom($deliveryDate);

							// Handle overnight slots
							if ($endTime->lte($startTime)) {
								$endTime->addDay();
							}

							// CASE 1: Delivery is today → only slots starting at least 2 hours from now
							if ($deliveryDate->isToday() && $currentTime->hour < 17) {
								$twoHoursLater = $currentTime->copy()->addHours(2);
								$checkTime = $twoHoursLater->copy();
								
								 return
										$checkTime->betweenIncluded($startTime, $endTime)
										|| $startTime->gt($checkTime);
							
							}
							else
							{
								return false;
							}

							// CASE 2: Delivery is tomorrow → optionally hide first slot if current time >= 10 PM
							//if ($deliveryDate->isTomorrow()) {
								//if ($slot->seq == 1 && $currentTime->hour >= 22) {
									return false;
								//}
							//}

							// CASE 3: Future dates → show all slots
							return true;

						});
						$date=$dateSend;
						// Check if today and after 5 PM
						if ($deliveryDate->isToday() && $currentTime->hour >= 17) {
							$message = "For Express And Same Day delivery, Please place order before 5 PM ";
							$slotStatus = 'no';
							$availableSlots = collect(); // empty slots
						} 
						// Else check if any slots are available
						elseif (count($availableSlots) > 0) {
							$message = '';
							$slotStatus = 'yes';
						} 
						// No slots available
						else {
							$message = "No Slot Available To Place Order";
							$slotStatus = 'no';
						}
						$availableSlots = $availableSlots->values();
						$timeslotcheck=$slotStatus;
						$time=$availableSlots;
						$type='1 and 2';
					}
					//to check dleivery type is Express + Scheduled
					if(in_array(1,$getDeliveryType) && in_array(3,$getDeliveryType))
					{
						//getdate pre-filed by user
						$deliveryDateInput = $request->dateToPass ?? null;
						if ($deliveryDateInput) 
						{
							// Parse the input date with timezone
							$deliveryDate = Carbon::parse($deliveryDateInput, 'Asia/Dubai');

							// Check if it is today then show Scheduled product can not be delivered
							if ($deliveryDate->isToday()) {
								// Selected date is today
								$message = "Scheduled product cannot be delivered at selected date. Please select a future date or remove Scheduled items.";
								$timeslotcheck='no';
								$availableSlots=[];
							} else {
								
								
								//not today date give timeslot to check and if order is place after or on 10 pm then don't show first slot if                                 order place today for next day and time is 10pm or later
								try {
								// Parse the delivery date input (user's selected date)
								$deliveryDate = $deliveryDateInput 
									? Carbon::parse(trim($deliveryDateInput), 'Asia/Dubai')
									: Carbon::now('Asia/Dubai')->addDay(); // default to next day
								} catch (\Exception $e) {
									$deliveryDate = Carbon::now('Asia/Dubai')->addDay();
								}

							// Check if delivery date is tomorrow relative to today
							

							


						$slots = DB::table('tbl_time_slots')->where('status',0)->orderBy('seq', 'asc')->get();

						$availableSlots = $slots->filter(function($slot) use ($currentTime, $deliveryDate) {

							[$startStr, $endStr] = explode(' - ', $slot->time_slots);

							$startTime = Carbon::createFromFormat('g:i A', trim($startStr), 'Asia/Dubai');
							$endTime   = Carbon::createFromFormat('g:i A', trim($endStr), 'Asia/Dubai');

							// Handle overnight slots (e.g., 08:00 PM - 12:00 AM)
							if ($endTime->lte($startTime)) {
								$endTime->addDay();
							}
							$isTomorrowDelivery = $deliveryDate->toDateString() == $currentTime->copy()->addDay()->toDateString();
							//echo $currentTime->hour;
							// Hide first slot only if delivery date is next day AND current time >= 10 PM
							if ($slot->seq == 1 &&
								 $isTomorrowDelivery && $currentTime->hour >= 22
							) {
								return false;
							}

							

							// If delivery date is in the future, show all slots
							return true;
						});

								$message = "";
								$timeslotcheck='yes';
								$availableSlots=$availableSlots;
							}
						}
						$date=$deliveryDateInput; 
						$message=$message;
						$timeslotcheck=$timeslotcheck;
						$time=$availableSlots;
						$type='1 and 3';
					}
					if(in_array(2,$getDeliveryType) && in_array(3,$getDeliveryType))
					{
						//getdate pre-filed by user
						$deliveryDateInput = $request->dateToPass ?? null;
						if ($deliveryDateInput) 
						{
							// Parse the input date with timezone
							$deliveryDate = Carbon::parse($deliveryDateInput, 'Asia/Dubai');

							// Check if it is today then show Scheduled product can not be delivered
							if ($deliveryDate->isToday()) {
								// Selected date is today
								//$message = "scheduled product - cannot be delivered at selected date Please select a future date or remove Scheduled items.";
								$message="Scheduled product cannot be delivered at selected date. Please select a future date or remove Scheduled items.";
								$timeslotcheck='no';
								$availableSlots=[];
							} else {
								$message = "";
								$timeslotcheck='yes';
								$availableSlots=[];
								
								//not today date give timeslot to check and if order is place after or on 10 pm then don't show first slot if                                 order place today for next day and time is 10pm or later
								try {
								// Parse the delivery date input (user's selected date)
								$deliveryDate = $deliveryDateInput 
									? Carbon::parse(trim($deliveryDateInput), 'Asia/Dubai')
									: Carbon::now('Asia/Dubai')->addDay(); // default to next day
								} catch (\Exception $e) {
									$deliveryDate = Carbon::now('Asia/Dubai')->addDay();
								}

							// Check if delivery date is tomorrow relative to today
							

							


						$slots = DB::table('tbl_time_slots')->where('status',0)->orderBy('seq', 'asc')->get();

						$availableSlots = $slots->filter(function($slot) use ($currentTime, $deliveryDate) {

							[$startStr, $endStr] = explode(' - ', $slot->time_slots);

							$startTime = Carbon::createFromFormat('g:i A', trim($startStr), 'Asia/Dubai');
							$endTime   = Carbon::createFromFormat('g:i A', trim($endStr), 'Asia/Dubai');

							// Handle overnight slots (e.g., 08:00 PM - 12:00 AM)
							if ($endTime->lte($startTime)) {
								$endTime->addDay();
							}
							$isTomorrowDelivery = $deliveryDate->toDateString() == $currentTime->copy()->addDay()->toDateString();
							//echo $currentTime->hour;
							// Hide first slot only if delivery date is next day AND current time >= 10 PM
							if ($slot->seq == 1 &&
								 $isTomorrowDelivery && $currentTime->hour >= 22
							) {
								return false;
							}

							

							// If delivery date is in the future, show all slots
							return true;
						});

							}
						}
						$date=$deliveryDateInput; 
						$message=$message;
						$timeslotcheck=$timeslotcheck;
						$time=$availableSlots;
						$type='2 and 3';
					}
					
				}
				else if(count($getDeliveryType)==3)
				{
					$deliveryDateInput = $request->dateToPass ?? null;
						if ($deliveryDateInput) 
						{
							// Parse the input date with timezone
							$deliveryDate = Carbon::parse($deliveryDateInput, 'Asia/Dubai');

							// Check if it is today then show Scheduled product can not be delivered
							if ($deliveryDate->isToday()) {
								$message = "Scheduled product cannot be delivered at selected date. Please select a future date or remove Scheduled items.";
								$timeslotcheck='no';
								$availableSlots=[];
							}
							else
							{
								
								$message = "Express and Same Day items cannot be delivered on a future date. Please choose today or remove Scheduled items.";
								$timeslotcheck='no';
								$availableSlots=[];
							}
						}
					else
					{
						$message = "Please Select Date";
								$timeslotcheck='no';
								$availableSlots=[];
					}
					$date=$deliveryDateInput; 
						$message=$message;
						$timeslotcheck=$timeslotcheck;
						$time=$availableSlots;
						$type='1 and 2 and 3';
				}
			else
			{
				$date='';
				$time=[];
				$message='';
				$timeslotcheck='';
				$type='';
			}

		
		 return response()->json([
                'status' => true,
                'Title' => 'Delivery.',
                'Date' => $date,
			 	'time'=>$time,
			 	'message'=>$message,
			 	'timeslotStatus'=>$timeslotcheck,
			 	'type'=>$type,
            ], 200);
	}
	
	public function deliveryCharges(Request $request)
	{
		$mrppp=$request->mrp;
		$deliveryCharges = DB::table('delivery_charge')
		->whereRaw('? BETWEEN minimum_cart_value AND maximum_cart_value', [$mrppp])
		->where('status',"1")
		->first();
  $max_cart_value=DB::table('delivery_charge')
                       ->where('status', 1)
                      ->max('maximum_cart_value');
		$valueForShopping=$max_cart_value-$mrppp;
          
		if(@$deliveryCharges){
		$delivery_fee=@$deliveryCharges->delivery_charge;
		}else
		{
		 $delivery_fee=0;   
		}
		
		 $message = array('status'=>'1', 'message'=>'Delivery charges','data'=>$delivery_fee,'max_cart_value'=>$valueForShopping);
    return $message;     
	}
    
    
    
    
}