<?php

namespace App\Http\Controllers\Store;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use Auth;

class PriceController extends Controller
{
      public function stt_product(Request $request)
    {
        $title = "Products Price/Mrp";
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
         
        // $selected =  DB::table('store_products')
        //         ->join('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
        //         ->join('product', 'product_varient.product_id', '=', 'product.product_id')
        //         ->where('store_id', $store->id)
        //       ->paginate(150); 
               
        
           $selected =  DB::table('store_products')
                ->join('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                ->join('product', 'product_varient.product_id', '=', 'product.product_id')
                ->where('store_id', $storeid);
             if($request->search_productname !=''  ){ 
                $selected=$selected->where("product.product_name",'like','%'.$request->search_productname.'%');
            }
            $selected=$selected->paginate(150);
                
         
                    // export csv       
                if($request->Export == "Export All"){
                       $selectedprod =  DB::table('store_products')
                                ->join('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                                ->join('product', 'product_varient.product_id', '=', 'product.product_id')
                                ->where('store_id', $storeid)
                                ->get();
                    $contents = "#,Product Name,ID,Discounted Price,Selling Price,Buying Price \n";
                    
                    $i = 1;
                    foreach($selectedprod as $key){
                        $productname  = str_replace(',', '', $key->product_name) .@$key->quantity. @$key->unit;
                        $contents .= $i . ",";
                        $contents .= @$productname. ",";
                        $contents .= @$key->p_id. ",";
                        $contents .= $key->price. ",";
                        $contents .= $key->mrp . ",";
                        $contents .= $key->buyingprice . "\n";
                        $i++;
                    }
                
                    $contents = strip_tags($contents);
                    header("Content-Disposition: attachment; filename=Product Data".date('d-m-Y').".csv");
                    print $contents;
                }   
                
            if($request->Export != "Export All"){
        	return view('store.products.product', compact('title',"store", "logo","selected"));
            }
        }
     
      public function stt_product2(Request $request)
    {
        //dd(11);
        $title = "Products Price/Mrp";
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
         
        // $selected =  DB::table('store_products')
        //         ->join('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
        //         ->join('product', 'product_varient.product_id', '=', 'product.product_id')
        //         ->where('store_id', $store->id)
        //         ->paginate(150);
                
         $selected =  DB::table('store_products')
                ->join('product_varient', 'store_products.varient_id', '=', 'product_varient.varient_id')
                ->join('product', 'product_varient.product_id', '=', 'product.product_id')
                ->where('store_id', $storeid);
             if($request->search_productname !=''  ){ 
                $selected=$selected->where("product.product_name",'like','%'.$request->search_productname.'%');
            }
            $selected=$selected->paginate(150);
                
      
    	return view('store.products.quantity', compact('title',"store", "logo","selected"));
          
        }
    
     public function qty_update(Request $request)
    {
        $id =$request->id;
        $min_qty = $request->min_qty;
        $max_qty = $request->max_qty;
    	 $stockupdate = DB::table('store_products')
                ->where('p_id', $id)
                ->update(['min_ord_qty'=>$min_qty,
                'max_ord_qty'=>$max_qty]);
         if($stockupdate){
            return redirect()->back()->withSuccess(trans('keywords.Updated Successfully')); 
         } else{
         return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
         }

    }
 
    
     public function price_update(Request $request)
    {
        //dd($request->buying_price);
        $id =$request->id;
        $mrp = $request->mrp;
        $price = $request->price;
        $buying_price = $request->buying_price;
    	 $stockupdate = DB::table('store_products')
                ->where('p_id', $id)
                ->update(['mrp'=>$mrp,
                'price'=>$price,'buyingprice'=>$buying_price]);
         if($stockupdate){
            return redirect()->back()->withSuccess(trans('keywords.Updated Successfully')); 
         } else{
         return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
         }

    }
}
