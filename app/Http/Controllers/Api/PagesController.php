<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Carbon\Carbon;
use App\Models\Wallet;
use App\Users;



class PagesController extends Controller
{
 
    public function appaboutus(Request $request)
    {
          $about_us = DB::table('aboutuspage')
                      ->first();
                      
        if($about_us)   { 
            $message = array('status'=>'1', 'message'=>'Privacy Policy', 'data'=>$about_us);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'data not found', 'data'=>[]);
            return $message;
        }

        return $message;
    }
    
    
    public function appaboutusNew(Request $request)
    {
          $about_us = DB::table('aboutuspage')
                      ->first();
                      
        if($about_us)   { 
            $message = array('status'=>'1', 'message'=>'Privacy Policy', 'data'=>$about_us);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'data not found', 'data'=>[]);
            return $message;
        }

        return $message;
    }
    
    
    public function appterms(Request $request)
    {
          $terms = DB::table('termspage')
                      ->first();
                      
        if($terms)   { 
            $message = array('status'=>'1', 'message'=>'Terms & Condition', 'data'=>$terms);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'data not found', 'data'=>[]);
            return $message;
        }

        return $message;
    }
    
    
 public function apptermsNew(Request $request)
    {
          $terms = DB::table('termspage')
                      ->first();
                      
        if($terms)   { 
            $message = array('status'=>'1', 'message'=>'Terms & Condition', 'data'=>$terms);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'data not found', 'data'=>[]);
            return $message;
        }

        return $message;
    }
    
    public function event_details(Request $request)
    {
            
            $event_id=$request->event_id;
            $platform=$request->platform;
            $priceSortId = $request->pricesortid;
            $discountSortId = $request->discountsortid;
            $sortId = $request->sortid;
            $ocassionid = $request->ocassionid;
            
            $cat_id = $request->cat_id;
            $cat_type = $request->cat_type;

            
            $getevents=DB::table('tbl_events')
            ->where('status',1)
            ->where('id',$event_id)
            ->first(); 
            
           if($getevents)
           {
            $getevents_message=DB::table('tbl_event_message')
            ->where('event_id','=',$event_id)
            ->get(); 
            
            $array_eventss=array(
            'id'=>$getevents->id,
            'event_name'=>$getevents->event_name,
            'event_description'=>$getevents->event_description,
            'event_banner_img'=>$getevents->event_banner_img,
            'colorcode'=>$getevents->colorcode,
            'events_message'=>$getevents_message,
            'meta_title'=>$getevents->meta_title,
            'meta_description'=>$getevents->meta_description,
            );  
            
            $event_id =$getevents->id;  
            $is_subscription=1;
            
              $event_details = DB::table('tbl_event_product')
                ->select('*')
                ->where('event_id',$event_id)
                ->get();
            
                $arry=array();
                foreach($event_details as $eventdetails)
                {
                $arry[]=$eventdetails->product_id;   
                }

            $price1 =DB::table('store_products')
            ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
            ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
            ->select('store_products.price','product.is_subscription','store_products.stock')                  
            //   ->where('product.cat_id', $cat_id)
            ->whereIn('product.product_id',$arry)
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
            // $message = array('status'=>'0', 'message'=>'Products not found');
            // return $message;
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
      $max_price=@$price;  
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
	
	   
	    if($sortId != NULL || $priceSortId != NULL || $discountSortId != NULL || $ocassionid != NULL || $cat_id != NULL){
        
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
        
        
        $prodsssss_s =  DB::table('store_products');
        $prodsssss_s->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id');
        $prodsssss_s->join ('product', 'product_varient.product_id', '=', 'product.product_id');
        $prodsssss_s->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id'); 
        $prodsssss_s->Leftjoin ('tbl_product_filter', 'product.product_id', '=', 'tbl_product_filter.product_id'); 
        $prodsssss_s->select('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product.delivery',DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'),'product.is_subscription');
        $prodsssss_s->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating');
        $prodsssss_s->whereIn('product.product_id',$arry);
        $prodsssss_s->where('product.hide','!=',1);
        
        if(!empty($cat_id)){
        	if($cat_type == 'sub'){
        		$prodsssss_s->where('product.cat_id',$cat_id);
        	}else{
        		$categories_details = DB::table('categories')->select('*')->where('parent',$cat_id)->get();
        
        		$arry=array();
        		foreach($categories_details as $categoriesdetails){
        			 $arry[]=$categoriesdetails->cat_id;   
        		}
        		$prodsssss_s->whereIn('product.cat_id',$arry);
        	}
        	
        }
        
        if(@$pricesortlist->type == 'price'){
        $prodsssss_s->whereBetween('store_products.price',[$min_price, $max_price]);
        }

        if(@$discountsortlist->type == 'discount'){
        $prodsssss_s->havingBetween('discountper',[$min_discount, $max_discount]);
        }
        
        if(@$ocassionid){
        $prodsssss_s->where('tbl_product_filter.filter_id','occasion-'.$ocassionid);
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
        
        if($platform == 'website'){
        $prodsssss=$prodsssss_s->get();
        }else
        {
        $prodsssss=$prodsssss_s->paginate(20);
        }   
        
        }else
        {
	    $prodsssss_s =  DB::table('store_products');
        $prodsssss_s->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id');
        $prodsssss_s->join ('product', 'product_varient.product_id', '=', 'product.product_id');
        $prodsssss_s->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id'); 
        $prodsssss_s->select('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product.delivery',DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'),'product.is_subscription');
        $prodsssss_s->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating');
        $prodsssss_s->whereIn('product.product_id',$arry);
        $prodsssss_s->where('product.hide','!=',1);
        $prodsssss_s->inRandomOrder(); // This will order the results randomly
        if($platform == 'website'){
        $prodsssss=$prodsssss_s->get();
        }else
        {
        $prodsssss=$prodsssss_s->paginate(20);
        }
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
                   $prods->isFavourite="true";  
                 } 
                 else{
                    $prods->isFavourite="false"; 
                 }
                 if($cart) {
                    $prods->cart_qty=$cart->qty;  
                 } 
                 else{
                    $prods->cart_qty=0; 
                 }
                 
                }else{
                $prods->isFavourite="false"; 
                 $prods->cart_qty=0;
                }
                $getrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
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
                    $app[$a]->isFavourite="true";  
                 } 
                 else{
                    $app[$a]->isFavourite="false"; 
                 }
                 if($cart) {
                    $app[$a]->cart_qty=$cart->qty;  
                 } 
                 else{
                    $app[$a]->cart_qty=0; 
                 }
                 
                }else{
                 $app[$a]->isFavourite="false"; 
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
        
        $message = array('status'=>'1', 'message'=>'Event Product List','event_details'=>$array_eventss,'productlist'=>$result);
        return $message;
        } else
        {
        $message = array('status'=>'0', 'message'=>'Products not found');
        return $message;   
        }
        
           }else
           {
            $message = array('status'=>'0', 'message'=>'Products not found');
            return $message;      
           }

     
     
    
    }
    
    
    public function offers(Request $request)
    {
        $min_discount=1;
        $max_discount=100;
        $priceSortId = $request->pricesortid;
        $discountSortId = $request->discountsortid;
        $sortId = $request->sortid;
        $ocassionid = $request->ocassionid;
        
     if($sortId != NULL || $priceSortId != NULL || $discountSortId != NULL || $ocassionid != NULL){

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
        $min_discount=1;
        $max_discount=100;   
        }
    
        $prodsssss_s =DB::table('store_products');
        $prodsssss_s->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id');
        $prodsssss_s->join ('product', 'product_varient.product_id', '=', 'product.product_id');
        $prodsssss_s->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id'); 
        $prodsssss_s->Leftjoin ('tbl_product_filter', 'product.product_id', '=', 'tbl_product_filter.product_id'); 
        $prodsssss_s->select('store_products.store_id','product.is_subscription','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product.delivery',DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'));
        $prodsssss_s->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating');
        $prodsssss_s->where('product.hide','!=',1);
        
        if(@$pricesortlist->type == 'price'){
        $prodsssss_s->whereBetween('store_products.price',[$min_price, $max_price]);
        }
        
        if(@$ocassionid){
        $prodsssss_s->whereBetween('store_products.filter_id','occasion-'.$ocassionid);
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
        
        $prodsssss_s->havingBetween('discountper',[$min_discount, $max_discount]);
        $prodsssss_s->orderBy('product.product_id','DESC');
        $prodsssss=$prodsssss_s->get();
        
    
        }else
        {
        $prodsssss_s =DB::table('store_products');
        $prodsssss_s->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id');
        $prodsssss_s->join ('product', 'product_varient.product_id', '=', 'product.product_id');
        $prodsssss_s->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id'); 
        $prodsssss_s->select('store_products.store_id','product.is_subscription','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product.delivery',DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'));
        $prodsssss_s->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating');
        $prodsssss_s->where('product.hide','!=',1);
        $prodsssss_s->havingBetween('discountper',[$min_discount, $max_discount]);
        $prodsssss_s->orderBy('product.product_id','DESC');
        $prodsssss=$prodsssss_s->get();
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
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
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
                $prods->maxprice=0;
                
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
               $app[$a]->discountper=round($discountper,0);
                }else{
                    $app[$a]->discountper=0;   
                }
                 $app[$a]->maxprice=0; 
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
    
    
    
    public function payment_history(Request $request)
    {
        
        $user_id=$request->user_id;
        
        $payment_deduction_log = DB::table('tbl_payment_deduction_log')
        ->where('user_id',$user_id)
        ->get();
        
        $payment_deduction_log_data=array();
        foreach($payment_deduction_log as $paymentdeductionlog){
         
         $order_details= DB::table('orders')
        ->where('cart_id',$paymentdeductionlog->cart_id)
        ->first();
        
         $coupon_details= DB::table('coupon')
        ->where('coupon_id',$order_details->coupon_id)
        ->first();
         
         $payment_deduction_log_data[]=array(
             'id'=>$paymentdeductionlog->id,
             'user_id'=>$paymentdeductionlog->user_id,
             'bank_id'=>$paymentdeductionlog->bank_id,
             'cart_id'=>$paymentdeductionlog->cart_id,
             'amount'=>$paymentdeductionlog->amount,
             'payment_status'=>$paymentdeductionlog->payment_status,
             'payment_method'=>$paymentdeductionlog->payment_method,
             'group_cart_id'=>$paymentdeductionlog->group_cart_id,
             'json_data'=>$paymentdeductionlog->json_data,
             'order_status'=>$order_details->order_status,
             'order_date'=>$order_details->order_date,
             'delivery_date'=>$order_details->delivery_date,
             'coupon_code'=>@$coupon_details->coupon_code,
             'coupon_discount'=>$order_details->coupon_discount,
             'created_date'=>$paymentdeductionlog->created_date
             );   
        }
                      
        if($payment_deduction_log_data)   { 
            $message = array('status'=>'1', 'message'=>'Payment History', 'data'=>$payment_deduction_log_data);
            return $message;
        }
        else{
            $message = array('status'=>'0', 'message'=>'data not found', 'data'=>[]);
            return $message;
        }

        return $message;
    }
    
    
    
    
  public function reward_wallet(Request $request)
    {
        
        $reward_code=$request->reward_code;
        $device_id=$request->device_id;
        $user_id=$request->user_id;
        
        $rewards_details = DB::table('rewards')
        ->where('coupon_code','=',$reward_code)
        ->where('status','=',1)
        ->get();
        
        $user_details= DB::table('users')
        ->where('id',$user_id)
        ->first();
        
        $wallet_amt=$user_details->wallet;
                      
        if(count($rewards_details) > 0) { 
            
        $rewards_details = DB::table('rewards')
        ->where('coupon_code','=',$reward_code)
        ->where('status','=',1)
        ->first();
        
        $Date = date('Y-m-d');
        $days=$rewards_details->expiry_days;
        $expiry_date=date('Y-m-d', strtotime($Date. ' + '.$days.' days'));

        //Update Reward Amount
        $rewards_updates =DB::table('rewards')
        ->where('coupon_code','=',$reward_code)
        ->update([
            'user_id'=>$user_id, 
            'status'=>2,
            'expiry_date'=>$expiry_date
            ]);
        
        //Wallet Table add reward Wallet amount 
        
        $wallet = new Wallet();
        $wallet->user_id =$user_id;
        $wallet->wallet_amount = $rewards_details->reward_amount;
        $wallet->wallet_description = $rewards_details->reward_description;
        $wallet->wallet_name = $rewards_details->reward_name;  
        $wallet->reward_wallet_id = $rewards_details->reward_id;
        $wallet->wallet_expiry_date = $expiry_date;
        $wallet->wallet_type = "Reward Wallet";  
        $wallet->wallet_dis_name="Reward";
        $wallet->save();
        
        // Update the user's wallet balance
        $user = Users::find($user_id);
        $user->wallet +=$rewards_details->reward_amount;
        $user->save();
        
        
        $rewards_details = DB::table('rewards')
        ->where('user_id','=',$user_id)
        ->get();
        
        $user_details= DB::table('users')
        ->where('id',$user_id)
        ->first();
        $wallet_amt=$user_details->wallet;
        
        $message = array('status'=>'1', 'message'=>'Gift card added successfully', 'data'=>$rewards_details,'wallet'=>$wallet_amt);
        return $message;
        }
        else{
        
        $rewards_details = DB::table('rewards')
        ->where('coupon_code','=',$reward_code)
        ->get();
        if(count($rewards_details) > 0){
        $message = array('status'=>'0', 'message'=>'Gift card code already used', 'data'=>[],'wallet'=>$wallet_amt);
        return $message;  
        }else{
        $message = array('status'=>'0', 'message'=>'Gift card code not found', 'data'=>[],'wallet'=>$wallet_amt);
        return $message;
        }
        }

        return $message;
    }
    
    
    function cash_reward_wallet_history(Request $request)
    {
     
    $user_id=$request->user_id;
    $cash_total_amt=0;
    $reward_total_amt=0;
    $total_amt=0;
    $cashTotalAmount = DB::table('wallets')
    ->select(DB::raw('(SUM(wallet_amount) - SUM(used_wallet_amount)) as cash_total_amt'))
    ->where('wallet_type', 'Cash Wallet')
    ->where('user_id', $user_id)
    ->orderBy('wallet_id','DESC')
    ->get();
    
    foreach($cashTotalAmount as $cashTotalAmounts)
    {
    if(!empty($cashTotalAmounts->cash_total_amt)){    
    $cash_total_amt=$cashTotalAmounts->cash_total_amt; 
    }
    }
    
   
    $rewardTotalAmount = DB::table('wallets')
    ->select(DB::raw('(SUM(wallet_amount) - SUM(used_wallet_amount)) as reward_total_amt'))
    ->where('wallet_type', 'Reward Wallet')
    ->where('user_id', $user_id)
    ->orderBy('wallet_id','DESC')
    ->get();
    
    foreach($rewardTotalAmount as $rewardTotalAmounts)
    {
    if(!empty($rewardTotalAmounts->reward_total_amt)){
    $reward_total_amt=$rewardTotalAmounts->reward_total_amt;
    }
    }
    $total_amt=$cash_total_amt+$reward_total_amt;

    
    $wallet_details = DB::table('wallets')
        ->where('user_id', $user_id)
        ->where('wallet_amount','!=',0)
        ->orderBy('wallet_id','DESC')
        ->get();
    
    $all_wallet=array();    
    foreach($wallet_details as $walletdetails)
    {
    if($walletdetails->wallet_type == 'Reward Wallet')
    {
     $walletname="Cashback";   
     $walletcart_id="";
    }else if ($walletdetails->wallet_type == 'Cash Wallet')
    {
     $walletname="Cash";
     $walletcart_id="";
    }else
    {
    $order_details= DB::table('orders')
    ->where('cart_id',$walletdetails->cart_id)
    ->first();
    
    $walletname="Order Fee";   
    $walletcart_id=@$order_details->group_cart_id;
    }
    
    if($walletdetails->wallet_type == 'Reward Wallet')
    {
    $wallet_dis_name="Gift Vouchers";   
    }else
    {
    $wallet_dis_name=$walletdetails->wallet_dis_name;   
    }
   
        
    $all_wallet[]=array(
        "wallet_id"=>$walletdetails->wallet_id,
        "user_id"=>$walletdetails->user_id,
        "cart_id"=>$walletcart_id,
        "wallet_amount"=>$walletdetails->wallet_amount,
        "wallet_expiry_date"=>$walletdetails->wallet_expiry_date,
        "wallet_description"=>$walletdetails->wallet_description,
        "wallet_name"=>$walletname,
        "wallet_dis_name"=>$wallet_dis_name,
        "wallet_type"=>$walletdetails->wallet_type,
        "created_at"=>$walletdetails->created_at,
        );
    }
    
    $pending_expiry = DB::table('wallets')
    ->select('*')
    ->where('wallet_type', 'Reward Wallet')
    ->where('user_id', $user_id)
    // ->where('wallet_amount','!=',0)
    ->orderBy('wallet_id','DESC')
    ->get();
    
     $pending_expiry_wallet=array();    
    foreach($pending_expiry as $pendingexpiry)
    {  
    $remain_amt=$pendingexpiry->wallet_amount-$pendingexpiry->used_wallet_amount;
    if($remain_amt > 0){
    $expiry_date=$pendingexpiry->wallet_expiry_date;
    $current_date=date("Y-m-d");
    if($expiry_date >= $current_date)
    {
    $wallet_status="Credited";
    }else
    {
    $wallet_status="Expired";
    }  
    
    
    
    
    
    $pending_expiry_wallet[]=array(
    "wallet_id"=>$pendingexpiry->wallet_id,
    "user_id"=>$pendingexpiry->user_id,
    "cart_id"=>"",
    "wallet_amount"=>$pendingexpiry->wallet_amount,
    "wallet_expiry_date"=>$pendingexpiry->wallet_expiry_date,
    "wallet_description"=>$pendingexpiry->wallet_description,
    "wallet_name"=>"Gift Vouchers",
    "wallet_type"=>$pendingexpiry->wallet_type,
    "wallet_status"=>$wallet_status,
    "created_at"=>$pendingexpiry->created_at,
    );
    }
    }


    $message = array(
        'status'=>'1', 
        'message'=>'Wallet amount', 
        'total_wallet_amount'=>$total_amt,
        'cash_wallet_amount'=>$cash_total_amt,
        'reward_wallet_amount'=>$reward_total_amt,
        'all_wallet_details'=>$all_wallet,
        'pending_expiry_wallet_details'=>$pending_expiry_wallet,
        );
    return $message;
     
     
    }
    
    function contactus(Request $request)
    {
     
     $user_id=$request->user_id;
     $name=$request->name;
     $phone_no=$request->phone_no;
     $message=$request->message;
     $user_image = $request->filepath;
     $type = $request->type;
     
        
        
        
        if($request->filepath){
        $image = $request->filepath;
        $fileName = $image->getClientOriginalName();
        $fileName = str_replace(" ", "-", $fileName);
        $dates=date("Y-m-d");
        $image->move('uploads/contactus_image/', $fileName);
        $filePath = '/uploads/contactus_image/'.$fileName;
        }
        else{
        $filePath = "";
        }
        
        $insertid = DB::table('tbl_contact_us')
        ->insertGetId([
        'user_id'=>$user_id,
        'name'=>$name,
        'type'=>$type,
        'phone_no'=>$phone_no,
        'message'=>$message,
        'filepath'=>$filePath,
        'added_on'=>date('Y-m-d H:i:s'),
        ]);
        
        $message = array('status'=>'1', 'message'=>'Enquiry Submitted Successfully.');
        return $message;   
    }
    
    
    
    function searchfilters(Request $request)
    {
    
    // $search_age = DB::table('tbl_search_age')
    // ->select('*')
    // ->where('is_delete','0')
    // ->get();
    
    $search_age= DB::table('tbl_search_age')
    ->select(['id',DB::raw("CONCAT(min_age, ' to ', max_age) AS name"),'min_age','max_age','icon','added_on','added_by','is_delete'])
    ->get();
    
    $search_gender = DB::table('tbl_search_gender')
    ->select('*')
    ->where('is_delete','0')
    ->get();
    
    $search_occasion = DB::table('tbl_search_occasion')
    ->select('*')
    ->where('is_delete','0')
    ->get();
    
    $search_relationship = DB::table('tbl_search_relationship')
    ->select('*')
    ->where('is_delete','0')
    ->get();
    
     
    $data=array(
        'search_age'=>$search_age,
        'search_gender'=>$search_gender,
        'search_occasion'=>$search_occasion,
        'search_relationship'=>$search_relationship
        ); 
    $message = array('status'=>'1', 'message'=>'Search Filter', 'data'=>$data);
    return $message;   
    }
    
    
//     function productfilters(Request $request)
//     {
//         $min_age=$request->min_age;
//         $max_age=$request->max_age;
        
//         $agelist = DB::table('tbl_search_age')
//         ->select('*')
//         ->where('min_age',$min_age)
//         ->where('max_age',$max_age)
//         ->first();
    
        
//         $age_id ="age-".$agelist->id;  
//         $gender_id = $request->gender_id;
//         $occasion_id = $request->occasion_id;
//         $relationship_id = $request->relationship_id;
//         $is_subscription=1;
//         $page_count = @$request->page;
        
        
//         $price1 =DB::table('store_products')
//         ->join('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
//         ->join('product', 'product_varient.product_id', '=', 'product.product_id')
//         ->join('tbl_product_filter', 'tbl_product_filter.product_id', '=', 'product.product_id')
//         ->select('store_products.price','product.is_subscription','store_products.stock')                  
//         ->where(function ($query) use ($gender_id,$age_id,$occasion_id,$relationship_id) {
//         $query->where('tbl_product_filter.filter_id',$age_id)
//         ->orWhere('tbl_product_filter.filter_id',$gender_id)
//         ->orWhere('tbl_product_filter.filter_id',$occasion_id)
//         ->orWhere('tbl_product_filter.filter_id',$relationship_id);
//         })
//         ->where('store_products.price','!=',NULL)
//         ->where('product.hide',0)
//         ->where('product.approved',1)
//         ->orderBy('store_products.price','desc')
//         ->first();

//         if($price1){
//         $price = $price1->price;
//         }else{
//         $message = array('status'=>'0', 'message'=>'Products not found');
//         return $message;
//         } 
    
//     $min_rating= $request->min_rating;
//     if($min_rating == NULL){
//       $min_rating=0;  
//     }
//     $max_rating= $request->max_rating;
//     if($max_rating == NULL){
//         $max_rating =5;
//     }
//      $min_price= $request->min_price;
//      if($min_price == NULL){
//       $min_price=0;  
//     }
//     $max_price= $request->max_price;
//     if($max_price == NULL){
//       $max_price=$price;  
//     }
//     $stock = $request->stock;
//     if($stock == 'out'){
//         $stock="<";
//         $by=1;
       
//     }elseif($stock == 'all'){
//          $stock="!=";
//          $by=NULL;
//     }else{
//       $stock=">="; 
//       $by=0;
//     }    
//       $min_discount= $request->min_discount;
//      if($min_discount == NULL){
//       $min_discount=0;  
//     }
//     $max_discount= $request->max_discount;
//       if($max_discount == NULL){
//       $max_discount=100;  
//     }
//     $filter1=NULL;
// 	if($filter1 != NULL){
       
//         $prodsssss_s =DB::table('store_products');
//         $prodsssss_s->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id');
//         $prodsssss_s->join ('product', 'product_varient.product_id', '=', 'product.product_id');
//         $prodsssss_s->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id'); 
//         $prodsssss_s->join('tbl_product_filter', 'tbl_product_filter.product_id', '=', 'product.product_id');
//         $prodsssss_s->select('store_products.store_id','product.is_subscription','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product.delivery',DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'));
//         $prodsssss_s->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating');
//         $prodsssss_s->where(function ($query) use ($gender_id,$age_id,$occasion_id,$relationship_id) {
//         $query->where('tbl_product_filter.filter_id',$age_id)
//         ->where('tbl_product_filter.filter_id',$gender_id)
//         ->where('tbl_product_filter.filter_id',$occasion_id)
//         ->where('tbl_product_filter.filter_id',$relationship_id);
//         });
//         $prodsssss_s->where('product.hide',0);
//         $prodsssss_s->inRandomOrder(); // This will order the results randomly
//         $prodsssss=$prodsssss_s->get();

// 	}else{
// 	   // $prodsssss_s =  DB::table('store_products');
//     //     $prodsssss_s->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id');
//     //     $prodsssss_s->join ('product', 'product_varient.product_id', '=', 'product.product_id');
//     //     $prodsssss_s->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id'); 
//     //      $prodsssss_s->join('tbl_product_filter', 'tbl_product_filter.product_id', '=', 'product.product_id');
//     //     $prodsssss_s->select('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product.delivery',DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'),'product.is_subscription');
//     //     $prodsssss_s->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating');
//     //     $prodsssss_s->where(function ($query) use ($gender_id,$age_id,$occasion_id,$relationship_id) {
//     //     $query->where('tbl_product_filter.filter_id',$age_id)
//     //     ->where('tbl_product_filter.filter_id',$gender_id)
//     //     ->where('tbl_product_filter.filter_id',$occasion_id)
//     //     ->where('tbl_product_filter.filter_id',$relationship_id);
//     //     });
//     //     $prodsssss=$prodsssss_s->get();
    
//     $prodsssss = DB::table('store_products')
//     ->select(
//         'store_products.store_id',
//         'store_products.stock',
//         'product_varient.varient_id',
//         'product.product_id',
//         'product.product_name',
//         'product.product_image',
//         'product.thumbnail',
//         'product_varient.description',
//         'store_products.price',
//         'store_products.mrp',
//         'product_varient.varient_image',
//         'product_varient.unit',
//         'product_varient.quantity',
//         'product.type',
//         'product.delivery',
//         DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),
//         DB::raw('SUM(IFNULL(product_rating.rating,0))/COUNT(IFNULL(product_rating.rating,0)) as avgrating'),
//         'product.is_subscription'
//     )
//     ->join('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
//     ->join('product', 'product_varient.product_id', '=', 'product.product_id')
//     ->leftJoin('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id')
//     ->join('tbl_product_filter', 'tbl_product_filter.product_id', '=', 'product.product_id')
//     ->groupBy('product.product_id')
//     ->havingRaw("SUM(CASE WHEN tbl_product_filter.filter_id = '$age_id' THEN 1 ELSE 0 END) > 0")
//     ->havingRaw("SUM(CASE WHEN tbl_product_filter.filter_id = '$gender_id' THEN 1 ELSE 0 END) > 0")
//     ->havingRaw("SUM(CASE WHEN tbl_product_filter.filter_id = '$occasion_id' THEN 1 ELSE 0 END) > 0")
//     ->havingRaw("SUM(CASE WHEN tbl_product_filter.filter_id = '$relationship_id' THEN 1 ELSE 0 END) > 0")
//     ->where('product.hide',0)
//     ->inRandomOrder() // This will order the results randomly       
//     ->get();

// 	}  
//         $prodsd = $prodsssss->unique('product_id'); 
        
        
//          $prod = NULL;
//         foreach($prodsd as $store)
//         {
           
//                 $prod[] = $store; 
            
//         }
         
//         if($prod != NULL){
//             $result =array();
//             $i = 0;
//             $j = 0;
//             $m = 0;
//             foreach ($prod as $prods) {
//             // $prods->stock=100; 

//          $a=0;
//          $d = Carbon::Now(); 
//          $deal = DB::table('deal_product')
//           ->where('varient_id',$prods->varient_id)
//         //   ->where('store_id',$store_id)
//           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
//           ->where('deal_product.valid_to','>',$d->toDateString())
//           ->first();  
           
//           if($deal){
//               $prods->price= round($deal->deal_price,2);
              
//           }else{
//               $sp = DB::table('store_products')
//           ->where('varient_id',$prods->varient_id)
//         //   ->where('store_id',$store_id)
//           ->first();   
//               $prods->price= round($sp->price,2);
            
//           }
                
//               if($request->user_id != NULL){
//                 $wishlist = DB::table('wishlist')
//                           ->where('varient_id',$prods->varient_id)
//                           ->where('user_id',$request->user_id)
//                           ->first();
//                 $cart = DB::table('store_orders')
//                           ->where('varient_id',$prods->varient_id)
//                           ->where('store_approval',$request->user_id)
//                           ->where('order_cart_id','incart')
//                         //   ->where('store_id',$store_id)
//                           ->first(); 
                
                          
//                  if($wishlist) {
//                   $prods->isFavourite='true';  
//                  } 
//                  else{
//                     $prods->isFavourite='false'; 
//                  }
//                  if($cart) {
//                     $prods->cart_qty=$cart->qty;  
//                  } 
//                  else{
//                     $prods->cart_qty=0; 
//                  }
                 
//                 }else{
//                 $prods->isFavourite='false'; 
//                  $prods->cart_qty=0;
//                 }
//                 $getrating = DB::table('product_rating')
//                           ->where('varient_id',$prods->varient_id)
//                         //   ->where('store_id',$store_id)
//                           ->get(); 
//                   if(count($getrating)>0) {
//                       $countrating = DB::table('product_rating')
//                           ->where('varient_id',$prods->varient_id)
//                         //   ->where('store_id',$store_id)
//                           ->count();
//                         $rating = DB::table('product_rating')
//                           ->where('varient_id',$prods->varient_id)
//                         //   ->where('store_id',$store_id)
//                           ->avg('rating'); 
//                     $prods->avgrating=$rating; 
//                     $prods->countrating=$countrating;
//                  } 
//                  else{
//                      $prods->avgrating=0; 
//                     $prods->countrating=0;
//                  }         
                 
//                 if($prods->mrp != 0){
//                 $discountper=100-(($prods->price*100)/$prods->mrp);
//                 //$prods->discountper=round($discountper,2);
//                 $prods->discountper=round($discountper,0);
//                 }else{
//                   $prods->discountper=0;   
//                 }
//                 $prods->maxprice=$price;
                
//                 array_push($result, $prods);

//                 $app = json_decode($prods->product_id);
//                 $apps = array($app);
//                 $app =  DB::table('store_products')
//                  ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
//                  ->Leftjoin('deal_product','product_varient.varient_id','=','deal_product.varient_id')
//                          ->select('store_products.store_id','store_products.stock','product_varient.varient_id', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','deal_product.deal_price', 'deal_product.valid_from', 'deal_product.valid_to')
//                         //  ->where('store_products.store_id', $store_id)
//                         ->whereIn('product_varient.product_id', $apps)
//                         ->where('store_products.price','!=',NULL)
//                          ->where('product_varient.approved',1)
//                         ->get();
//                 $images = DB::table('product_images')
//                 ->select('image')
//                  ->whereIn('product_id', $apps)
//                   ->orderBy('type','DESC')
//                  ->get();
//                 if(count($images)>0){
//                     $result[$m]->images = $images;
//                     $m++; 
//                 }else{
//                     $images = DB::table('product')
//                  ->select('product_image as image')    
//                  ->whereIn('product_id', $apps)
//                  ->get();
                 
//                   $result[$m]->images = $images;
//                     $m++; 
                    
//                 }
//                 $tag = DB::table('tags')
//                  ->whereIn('product_id', $apps)
//                 ->get();
//                 $result[$j]->tags = $tag;  
//                 $j++;
                
//          foreach($app as $aa){ 
            
//         //  $app[$a]->stock=100;
//          $d = Carbon::Now(); 
//          $deal = DB::table('deal_product')
//           ->where('varient_id',$aa->varient_id)
//         //   ->where('store_id',$store_id)
//           ->whereDate('deal_product.valid_from','<=',$d->toDateString())
//           ->where('deal_product.valid_to','>',$d->toDateString())
//           ->first();  
           
//           if($deal){
//               $app[$a]->price= round($deal->deal_price,2);
              
//           }else{
//               $sp = DB::table('store_products')
//           ->where('varient_id',$aa->varient_id)
//         //   ->where('store_id',$store_id)
//           ->first();   
//               $app[$a]->price= round($sp->price,2);
            
//           }
//               if($request->user_id != NULL){
//                 $wishlist = DB::table('wishlist')
//                           ->where('varient_id',$aa->varient_id)
//                           ->where('user_id',$request->user_id)
//                           ->first();
//                 $cart = DB::table('store_orders')
//                           ->where('varient_id',$aa->varient_id)
//                           ->where('store_approval',$request->user_id)
//                           ->where('order_cart_id','incart')
//                         //   ->where('store_id',$store_id)
//                           ->first(); 
                    
                 
                          
//                  if($wishlist) {
//                     $app[$a]->isFavourite='true';  
//                  } 
//                  else{
//                     $app[$a]->isFavourite='false'; 
//                  }
//                  if($cart) {
//                     $app[$a]->cart_qty=$cart->qty;  
//                  } 
//                  else{
//                     $app[$a]->cart_qty=0; 
//                  }
                 
//                 }else{
//                  $app[$a]->isFavourite='false'; 
//                   $app[$a]->cart_qty=0;
//                 }
                
//                 $getrating = DB::table('product_rating')
//                           ->where('varient_id',$aa->varient_id)
//                         //   ->where('store_id',$store_id)
//                           ->get(); 
//                   if(count($getrating)>0) {
//                       $countrating = DB::table('product_rating')
//                           ->where('varient_id',$aa->varient_id)
//                         //   ->where('store_id',$store_id)
//                           ->count();
//                         $rating = DB::table('product_rating')
//                           ->where('varient_id',$aa->varient_id)
//                         //   ->where('store_id',$store_id)
//                           ->avg('rating'); 
//                     $app[$a]->avgrating=$rating; 
//                     $app[$a]->countrating=$countrating;
//                  } 
//                  else{
//                      $app[$a]->avgrating=0; 
//                     $app[$a]->countrating=0;
//                  }     
//               if($aa->mrp != 0){
//               $discountper=100-(($aa->price*100)/$aa->mrp);
//               //$app[$a]->discountper=round($discountper,2);
//               $app[$a]->discountper=round($discountper,0);
//                 }else{
//                     $app[$a]->discountper=0;   
//                 }
//                  $app[$a]->maxprice=$price; 
//             $a++;
//             }
//                 $result[$i]->varients = $app;
//                 $i++; 
             
//             }

//             $message = array('status'=>'1', 'message'=>'Products found', 'data'=>$prod);
//             return $message;
//         }
//         else{
//             $message = array('status'=>'0', 'message'=>'Products not found');
//             return $message;
//         }
     
        
//     }
    
function productfilters(Request $request)
    {
        $input = $request->all();
        // print_r($input);
        $min_age=$request->min_age;
        $max_age=$request->max_age;
        
        $agelist = DB::table('tbl_search_age')
        ->select('*')
        ->where('min_age',$min_age)
        ->where('max_age',$max_age)
        ->first();
    
        
        $age_id = !empty($agelist) ? "age-".$agelist->id : "";  
        $gender_id = $request->gender_id;
        $occasion_id = $request->occasion_id;
        $relationship_id = $request->relationship_id;
        //added by priyanka start
        $priceSortId = $request->pricesortid;
        $discountSortId = $request->discountsortid;
        $sortId = $request->sortid;
        $ocassionid = $request->ocassionid;
        $cat_id = $request->cat_id;
        $cat_type = $request->cat_type;
        //added by priyanka end
        
        $is_subscription=1;
        $page_count = @$request->page;
        
        
        $price1 =DB::table('store_products')
        ->join('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
        ->join('product', 'product_varient.product_id', '=', 'product.product_id')
        ->leftJoin('tbl_product_filter', 'tbl_product_filter.product_id', '=', 'product.product_id')
        ->select('store_products.price','product.is_subscription','store_products.stock')                  
        ->where(function ($query) use ($gender_id,$age_id,$occasion_id,$relationship_id) {
              if(!empty($age_id)){
                  $query->orWhere('tbl_product_filter.filter_id',$age_id);
              }
              if(!empty($gender_id)){
                  $query->orWhere('tbl_product_filter.filter_id',$gender_id);
              }
              if(!empty($occasion_id)){
                  $query->orWhere('tbl_product_filter.filter_id',$occasion_id);
              }
              if(!empty($relationship_id)){
                  $query->orWhere('tbl_product_filter.filter_id',$relationship_id);
              }
            // $query->where('tbl_product_filter.filter_id',$age_id)
            // ->orWhere('tbl_product_filter.filter_id',$gender_id)
            // ->orWhere('tbl_product_filter.filter_id',$occasion_id)
            // ->orWhere('tbl_product_filter.filter_id',$relationship_id);
        })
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
    
   
	if($sortId != NULL || $priceSortId != NULL || $discountSortId != NULL || $ocassionid !=NULL){
	    
	    $sortlist =DB::table('tbl_sort_by')
        ->where('tbl_sort_by.id',$sortId)
        ->first();
        
        $pricesortlist =DB::table('tbl_sort_by')
        ->where('tbl_sort_by.id',$priceSortId)
        ->first();
        
        $discountsortlist =DB::table('tbl_sort_by')
        ->where('tbl_sort_by.id',$discountSortId)
        ->first();
        
        $ocassionlist =DB::table('tbl_sort_by')
        ->where('tbl_sort_by.id',$ocassionid)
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
	}
    $filter1=NULL;
	if($filter1 != NULL){
       
        $prodsssss_s =DB::table('store_products');
        $prodsssss_s->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id');
        $prodsssss_s->join ('product', 'product_varient.product_id', '=', 'product.product_id');
        $prodsssss_s->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id'); 
        $prodsssss_s->Leftjoin('tbl_product_filter', 'tbl_product_filter.product_id', '=', 'product.product_id');
        $prodsssss_s->select('store_products.store_id','product.is_subscription','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product.delivery',DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'));
        $prodsssss_s->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating');
        $prodsssss_s->where(function ($query) use ($gender_id,$age_id,$occasion_id,$relationship_id) {
              if(!empty($age_id)){
                  $query->where('tbl_product_filter.filter_id',$age_id);
              }
              if(!empty($gender_id)){
                  $query->where('tbl_product_filter.filter_id',$gender_id);
              }
              if(!empty($occasion_id)){
                  $query->where('tbl_product_filter.filter_id',$occasion_id);
              }
              if(!empty($relationship_id)){
                  $query->where('tbl_product_filter.filter_id',$relationship_id);
              }
                // $query->where('tbl_product_filter.filter_id',$age_id)
                //     ->where('tbl_product_filter.filter_id',$gender_id)
                //     ->where('tbl_product_filter.filter_id',$occasion_id)
                //     ->where('tbl_product_filter.filter_id',$relationship_id);
        });
        
        
        $prodsssss_s->where('product.hide',0);
        $prodsssss_s->inRandomOrder(); // This will order the results randomly
        $prodsssss=$prodsssss_s->get();

	}else{
	   // $prodsssss_s =  DB::table('store_products');
    //     $prodsssss_s->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id');
    //     $prodsssss_s->join ('product', 'product_varient.product_id', '=', 'product.product_id');
    //     $prodsssss_s->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id'); 
    //      $prodsssss_s->join('tbl_product_filter', 'tbl_product_filter.product_id', '=', 'product.product_id');
    //     $prodsssss_s->select('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product.delivery',DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'),'product.is_subscription');
    //     $prodsssss_s->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating');
    //     $prodsssss_s->where(function ($query) use ($gender_id,$age_id,$occasion_id,$relationship_id) {
    //     $query->where('tbl_product_filter.filter_id',$age_id)
    //     ->where('tbl_product_filter.filter_id',$gender_id)
    //     ->where('tbl_product_filter.filter_id',$occasion_id)
    //     ->where('tbl_product_filter.filter_id',$relationship_id);
    //     });
    //     $prodsssss=$prodsssss_s->get();
    
    $prodsssss_s = DB::table('store_products')
    ->select(
        'store_products.store_id',
        'store_products.stock',
        'product_varient.varient_id',
        'product.product_id',
        'product.product_name',
        'product.product_image',
        'product.thumbnail',
        'product_varient.description',
        'store_products.price',
        'store_products.mrp',
        'product_varient.varient_image',
        'product_varient.unit',
        'product_varient.quantity',
        'product.type',
        'product.delivery',
        DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),
        DB::raw('SUM(IFNULL(product_rating.rating,0))/COUNT(IFNULL(product_rating.rating,0)) as avgrating'),
        'product.is_subscription'
    )
    ->join('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
    ->join('product', 'product_varient.product_id', '=', 'product.product_id')
    ->leftJoin('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id')
    ->join('tbl_product_filter', 'tbl_product_filter.product_id', '=', 'product.product_id')
    ->groupBy('product.product_id');
    // if(empty($age_id)){
    //     $prodsssss_s->havingRaw("SUM(CASE WHEN tbl_product_filter.filter_id = '$age_id' THEN 1 ELSE 0 END) > 0");
    // }
    if(!empty($gender_id)){
        $prodsssss_s->havingRaw("SUM(CASE WHEN tbl_product_filter.filter_id = '$gender_id' THEN 1 ELSE 0 END) > 0");
    }
    if(!empty($occasion_id)){
        $prodsssss_s->havingRaw("SUM(CASE WHEN tbl_product_filter.filter_id = '$occasion_id' THEN 1 ELSE 0 END) > 0");
    }
    if(!empty($relationship_id)){
        $prodsssss_s->havingRaw("SUM(CASE WHEN tbl_product_filter.filter_id = '$relationship_id' THEN 1 ELSE 0 END) > 0");
    }
    // $prodsssss_s->havingRaw("SUM(CASE WHEN tbl_product_filter.filter_id = '$gender_id' THEN 1 ELSE 0 END) > 0");
    // $prodsssss_s->havingRaw("SUM(CASE WHEN tbl_product_filter.filter_id = '$occasion_id' THEN 1 ELSE 0 END) > 0");
    // $prodsssss_s->havingRaw("SUM(CASE WHEN tbl_product_filter.filter_id = '$relationship_id' THEN 1 ELSE 0 END) > 0");
    $prodsssss_s->where('product.hide',0);
        if(!empty($cat_id)){
            	if($cat_type == 'sub'){
            		$prodsssss_s->where('product.cat_id',$cat_id);
            	}else{
            		$categories_details = DB::table('categories')->select('*')->where('parent',$cat_id)->get();
            
            		$arry=array();
            		foreach($categories_details as $categoriesdetails){
            			 $arry[]=$categoriesdetails->cat_id;   
            		}
            		$prodsssss_s->whereIn('product.cat_id',$arry);
            	}
            	
        }
            
        if(@$pricesortlist->type == 'price'){
            // echo $min_price." ". $max_price;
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
        $prodsssss= $prodsssss_s->inRandomOrder()->get();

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
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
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
    
    
    
    public function memberlink(Request $request)
    {
            
            $event_id=$request->member_id;
            
            $getevents=DB::table('tbl_events')
            // ->where('status',1)
            ->where('event_name',$event_id)
            ->first(); 
            
           if($getevents)
           {
            $event_id=$getevents->id;   
            $getevents_message=DB::table('tbl_event_message')
            ->where('event_id','=',$event_id)
            ->get(); 
            
            $array_eventss=array(
            'id'=>$getevents->id,
            'event_name'=>$getevents->event_name,
            'event_description'=>$getevents->event_description,
            'event_banner_img'=>$getevents->event_banner_img,
            'colorcode'=>$getevents->colorcode,
            'events_message'=>$getevents_message
            );  
            
            $event_id =$getevents->id;  
            $is_subscription=1;
            
              $event_details = DB::table('tbl_event_product')
                ->select('*')
                ->where('event_id',$event_id)
                ->get();
            
                $arry=array();
                foreach($event_details as $eventdetails)
                {
                $arry[]=$eventdetails->product_id;   
                }

            $price1 =DB::table('store_products')
            ->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
            ->join ('product', 'product_varient.product_id', '=', 'product.product_id')
            ->select('store_products.price','product.is_subscription','store_products.stock')                  
            //   ->where('product.cat_id', $cat_id)
            ->whereIn('product.product_id',$arry)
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
            // $message = array('status'=>'0', 'message'=>'Products not found');
            // return $message;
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
      $max_price=@$price;  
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
	
	    $prodsssss_s =  DB::table('store_products');
        $prodsssss_s->join ('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id');
        $prodsssss_s->join ('product', 'product_varient.product_id', '=', 'product.product_id');
        $prodsssss_s->Leftjoin ('product_rating', 'store_products.varient_id', '=', 'product_rating.varient_id'); 
        $prodsssss_s->select('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image','product.thumbnail', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product.delivery',DB::raw('100-((store_products.price*100)/store_products.mrp) as discountper'),DB::raw('sum(IFNULL(product_rating.rating,0))/count(IFNULL(product_rating.rating,0)) as avgrating'),'product.is_subscription');
        $prodsssss_s->groupBy('store_products.store_id','store_products.stock','product_varient.varient_id','product.product_id','product.product_name', 'product.product_image', 'product_varient.description', 'store_products.price', 'store_products.mrp', 'product_varient.varient_image','product_varient.unit','product_varient.quantity','product.type','product_rating.rating');
        $prodsssss_s->whereIn('product.product_id',$arry);
        $prodsssss=$prodsssss_s->get();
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
                   $prods->isFavourite="true";  
                 } 
                 else{
                    $prods->isFavourite="false"; 
                 }
                 if($cart) {
                    $prods->cart_qty=$cart->qty;  
                 } 
                 else{
                    $prods->cart_qty=0; 
                 }
                 
                }else{
                $prods->isFavourite="false"; 
                 $prods->cart_qty=0;
                }
                $getrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                        //   ->where('store_id',$store_id)
                          ->get(); 
                   if(count($getrating)>0) {
                       $countrating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
                        //   ->where('store_id',$store_id)
                          ->count();
                        $rating = DB::table('product_rating')
                          ->where('varient_id',$prods->varient_id)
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
                    $app[$a]->isFavourite="true";  
                 } 
                 else{
                    $app[$a]->isFavourite="false"; 
                 }
                 if($cart) {
                    $app[$a]->cart_qty=$cart->qty;  
                 } 
                 else{
                    $app[$a]->cart_qty=0; 
                 }
                 
                }else{
                 $app[$a]->isFavourite="false"; 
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
        
        $message = array('status'=>'1', 'message'=>'Event Product List','event_details'=>$array_eventss,'productlist'=>$result);
        return $message;
        } else
        {
        $message = array('status'=>'0', 'message'=>'Products not found');
        return $message;   
        }
        
           }else
           {
            $message = array('status'=>'0', 'message'=>'Products not found');
            return $message;      
           }

     
     
    
    }
    
    public function contactus_submit(Request $request){
         $this->validate(
            $request,
            [
                    
                    'firstname' => 'required',
                    'lastname' => 'required',
                    'mobileno'=> 'required',
                    'email' => 'required|email:rfc,dns',
                    'message' => 'required'
                ],
            [
                    'firstname.required' => 'Enter category name.',
                    'lastname.required' => 'Choose category image.',
                    'mobileno'=> 'Mobile No. required',
                    'email.required' => 'Email required',
                    'message.required' => 'Message required'
                ]
        );
        
          $insertEnquiry = DB::table('tbl_corporate_gift_enquiries')
                ->insertGetId([
                'first_name'=>$request->firstname,
                'last_name'=>$request->lastname,
                'email'=>$request->email,
                'mobile_no'=>$request->mobileno,
                'message'=>$request->message,
                ]);
        
        if ($insertEnquiry) {
            $message = array('status'=>'1', 'message'=>'Thank you for your inquiry! Our team will get back to you shortly');
            return $message;  
        } else {
            $message = array('status'=>'0', 'message'=>'Your Enquiry could not submitted.');
            return $message;  
        }

    }
    
    
    
    
    
    
    
}
