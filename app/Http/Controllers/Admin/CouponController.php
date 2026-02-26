<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use App\Models\Admin;
use App\Models\Storeproducts;
use Auth;
use Illuminate\Support\Facades\Storage;

class CouponController extends Controller
{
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
        public function couponlist(Request $request)
    {
         //$title = trans('keywords.Coupon List');
         if(request()->is('personalized/*')){
            $title = "Personalized Product List";
        }else{
            $title = "Product List";
        }
       $admin_email=Auth::guard('admin')->user()->email;

       $store= DB::table('admin')
                ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();

         $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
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
        
         $query = DB::table('coupon');

         if ($request->filled('search_couponname')) {
            $search_couponname = $request->input('search_couponname');
            $query->where('coupon_name', '=', $search_couponname);
        }
        if ($request->filled('search_discount')) {
            $search_discount = $request->input('search_discount');
            $query->where('cart_value', '=', $search_discount);
        }
        if ($request->filled('search_amount')) {
            $search_amount = $request->input('search_amount');
            $query->where('amount', '=', $search_amount);
        }
        if ($request->filled('search_fromdate')) {
            $search_fromdate = $request->input('search_fromdate');
            $query->where('start_date', '=', $search_fromdate);
        }
        if ($request->filled('search_todate')) {
            $search_todate = $request->input('search_todate');
            $query->where('end_date', '=', $search_todate);
        }

        $coupon= $query
                /*->where('store_id', $storeid)*/
                ->paginate(10);
        if ($request->Export == "Export All") {
            $getages = DB::table('coupon')->get();
            // Generate CSV content
            $contents = "SR.NO,COUPON NAME,CART VALUE,AMOUNT, FROM DATE, TO DATE\n";
            $i = 1;
            foreach ($getages as $ages) {
                $contents .= $i . ",";
                $contents .= $ages->coupon_name . ",";
                $contents .= $ages->cart_value . ",";
                $contents .= $ages->amount . ",";
                $contents .= $ages->start_date . ",";
                $contents .= $ages->end_date . "\n";

                $i++;
            }
            $contents = strip_tags($contents);
            header("Content-Disposition: attachment; filename=COUPONLIST" . date('d-m-Y') . ".csv");
            print $contents;
            exit;
        }


        return view('admin.coupon_management.couponlist',compact("title","coupon",'store','admin_email','logo','admin'));
    }
    
     public function coupon(Request $request)
    {
         $title = "Add Coupon";
        $store_email=Auth::guard('admin')->user()->email;
       $store= DB::table('admin')
             ->where('email',$store_email)
             ->first();
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
       
        $coupon= DB::table('coupon')
                ->where('store_id', $store->id)
                ->get();
         return view('admin.coupon_management.couponadd',compact("title","coupon",'store','store_email','logo','admin'));
    }
    
    
    public function addcoupon(Request $request)
    {
        $date=date('d-m-Y');
        $coupon_name = $request->coupon_name;
        $max_discount_amount = $request->max_discount_amount;
        $coupon_code = $request->coupon_code;
        $coupon_desc = $request->coupon_desc;
        $valid_to = $request->valid_to;
        $valid_from = $request->valid_from;
        // $cart_value = (!empty($request->cart_value)) ? ($request->cart_value) : ('0');
        $cart_value =$request->cart_value;
        $max_cart_value =$request->max_cart_value;
        $coupon_type = $request->coupon_type;
        $coupon_limit = $request->coupon_limit;
        $coupon_discount =$request->coupon_discount;
        $restriction = $request->restriction;
        $coupon_visibility = $request->coupon_visibility;
        $term_and_conditions = $request->term_and_conditions;
        $discount = str_replace("%",'', $coupon_discount);

        $store_email=Auth::guard('admin')->user()->email;
       $store= DB::table('store')
             ->where('email',$store_email)
             ->first();
        
      $this->validate(
            $request,
                [
                    
                    'coupon_name'=>'required',
                    'image' => 'required|mimes:jpeg,png,jpg|max:1000|dimensions:width=520,height=180',
                    'coupon_code'=>'required',
                    'coupon_desc'=>'required',
                    'valid_to'=>'required',
                    'valid_from'=>'required',
                    'cart_value'=>'required|lte:max_cart_value',
                    'max_cart_value'=>'required',
                    'restriction'=>'required',
                    'coupon_visibility'=>'required'
                ],
                [
                    
                    'coupon_name.required'=>'Coupon Name Required',
                    'image.required' => 'Choose coupon image.',
                    'image.dimensions' => 'Image width and height should be 520 x 180',
                    'image.mimes' => 'The image must be a file of type: jpeg,png,jpg,svg,jfif.',
                    'image.max' => 'Maximum image size should not more than 1 mb',
                    'coupon_code.required'=>'Coupon Code Required',
                    'coupon_desc.required'=>'Coupon Description Required',
                    'valid_to.required'=>'Date Required',
                    'valid_from.required'=>'Date Required',
                    'cart_value.required'=>'Cart value Required',
                    'cart_value.lte'=>'Minimum Cart value should be less than :value',
                    'restriction.required'=>'Enter Uses Restiction limit',
                    'coupon_visibility'=>'Select coupon visibility'

                ]
        );


        if($request->hasFile('image')){
          $image = $request->image;
            $fileName = $image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);
           

           if($this->storage_space != "same_server"){
                $image_name = $image->getClientOriginalName();
                $image = $request->file('image');
                $filePath = '/coupon/'.$image_name;
                Storage::disk($this->storage_space)->put($filePath, fopen($request->file('image'), 'r+'), 'public');
            }
            else{
           
           $image->move('images/coupon/'.$date.'/', $fileName);
            $filePath = '/images/coupon/'.$date.'/'.$fileName;
            
            
            $filenameS='images/coupon/'.$date.'/'.$fileName;
            $STORAGE_ZONE_NAME='product-image';
            $FILENAME_TO_UPLOAD=$filenameS;
            $ACCESS_KEY = '31c8ddd0-f05b-49e2-8f7900e29c04-30f1-42fd';
            $FILE_PATH =$filenameS;  // Full path to your local file
            $url = "https://storage.bunnycdn.com/{$STORAGE_ZONE_NAME}/{$FILENAME_TO_UPLOAD}";
            $ch = curl_init();
            $options = array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_PUT => true,
            CURLOPT_INFILE => fopen($FILE_PATH, 'r'),
            CURLOPT_INFILESIZE => filesize($FILE_PATH),
            CURLOPT_HTTPHEADER => array(
            "AccessKey: {$ACCESS_KEY}",
            'Content-Type: application/octet-stream'
            )
            );
            curl_setopt_array($ch, $options);
            $response = curl_exec($ch);
            
        
            }
        }
        else{
            $filePath = 'N/A';
        }
        $insert = DB::table('coupon')
                  ->insert([
                       'coupon_name'=>$coupon_name,
                       'coupon_image'=>$filePath,
                       'coupon_description'=>$coupon_desc,
                       'coupon_code'=>$coupon_code,
                       'start_date'=>$valid_to,
                       'end_date'=>$valid_from,
                       'type'=>$coupon_type,
                       'uses_restriction'=>$restriction,
                       'amount'=>$discount,
                       'coupon_limit'=>$coupon_limit,
                       'cart_value'=>$cart_value,
                       'max_cart_value'=>$max_cart_value,
                    //   'max_discount_amount'=>$max_discount_amount,
                       'coupon_visibility'=>$coupon_visibility,
                       'term_and_conditions'=>$term_and_conditions,
                       'store_id'=>null]);
     
     return redirect('coupon/list')->withSuccess(trans('keywords.Added Successfully'));

    }
    
    public function editcoupon(Request $request)
    {
    	 $title = "Edit Coupon";
        $store_email=Auth::guard('admin')->user()->email;
       $store= DB::table('admin')
             ->where('email',$store_email)
             ->first();
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
         $coupon_id=$request->coupon_id;
    	 $coupon= DB::table('coupon')
    	 		  ->where('coupon_id',$coupon_id)
    	 		  ->first();
    	 if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }
        else{
            $url_aws=url('/').'/';
        } 		  
    	 return view('admin.coupon_management.couponedit',compact("coupon","coupon_id","title",'store','logo','admin','url_aws'));


    }
    public function updatecoupon(Request $request)
    {
       $date=date('d-m-Y');
       $max_discount_amount = $request->max_discount_amount;
        $coupon_id = $request->coupon_id;
        $coupon_name = $request->coupon_name;
        $coupon_code = $request->coupon_code;
        $coupon_type = $request->coupon_type;
        $coupon_desc = $request->coupon_desc;
        $valid_to = $request->valid_to;
		$coupon_discount =$request->coupon_discount;
		 $discount = str_replace("%",'', $coupon_discount);
        $valid_from = $request->valid_from;
        $coupon_limit= $request->coupon_limit;
        $cart_value =$request->cart_value;
        $max_cart_value =$request->max_cart_value;
        $restriction = $request->restriction;
        $coupon_visibility=$request->coupon_visibility;
        $term_and_conditions=$request->term_and_conditions;
      $this->validate(
            $request,
                [
                    
                    'coupon_name'=>'required',
                    'coupon_code'=>'required',
                    'coupon_desc'=>'required',
                    'valid_to'=>'required',
                    'valid_from'=>'required',
                    'cart_value'=>'required|lte:max_cart_value',
                    'max_cart_value'=>'required',
                    'restriction'=>'required',
                    'coupon_visibility'=>'required'
                ],
                [
                    
                    'coupon_name.required'=>'Coupon Name Required',
                    'coupon_code.required'=>'Coupon Code Required',
                    'coupon_desc.required'=>'Coupon Description Required',
                    'valid_to.required'=>'Date Required',
                    'valid_from.required'=>'Date Required',
                    'cart_value.required'=>'Cart value Required',
                    'cart_value.lte'=>'Minimum Cart value should be less than :value',
                    'restriction.required'=>'Enter Uses Restiction limit',
                    'coupon_visibility'=>'Select Coupon Visibility'

                ]
        );
        
     if($request->hasFile('image')){
              
                  
      $this->validate(
            $request,
                [
                    'image' => 'required|mimes:jpeg,png,jpg|max:1000|dimensions:width=520,height=180',
                ],
                [
                    'image.required' => 'Choose coupon image.',
                    'image.dimensions' => 'Image width and height should be 520 x 180',
                    'image.mimes' => 'The image must be a file of type: jpeg,png,jpg,svg,jfif.',
                    'image.max' => 'Maximum image size should not more than 1 mb',

                ]
        );
          $image = $request->image;
            $fileName = $image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);
           

           if($this->storage_space != "same_server"){
                $image_name = $image->getClientOriginalName();
                $image = $request->file('image');
                $filePath = '/coupon/'.$image_name;
                Storage::disk($this->storage_space)->put($filePath, fopen($request->file('image'), 'r+'), 'public');
            }
            else{
           
           $image->move('images/coupon/'.$date.'/', $fileName);
            $filePath = '/images/coupon/'.$date.'/'.$fileName;
            
            $filenameS='images/coupon/'.$date.'/'.$fileName;
            $STORAGE_ZONE_NAME='product-image';
            $FILENAME_TO_UPLOAD=$filenameS;
            $ACCESS_KEY = '31c8ddd0-f05b-49e2-8f7900e29c04-30f1-42fd';
            $FILE_PATH =$filenameS;  // Full path to your local file
            $url = "https://storage.bunnycdn.com/{$STORAGE_ZONE_NAME}/{$FILENAME_TO_UPLOAD}";
            $ch = curl_init();
            $options = array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_PUT => true,
            CURLOPT_INFILE => fopen($FILE_PATH, 'r'),
            CURLOPT_INFILESIZE => filesize($FILE_PATH),
            CURLOPT_HTTPHEADER => array(
            "AccessKey: {$ACCESS_KEY}",
            'Content-Type: application/octet-stream'
            )
            );
            curl_setopt_array($ch, $options);
            $response = curl_exec($ch);
        
            }
        }
        else{
             $check=DB::table('coupon')
                 ->where('coupon_id', $coupon_id)
                 ->first();
            $filePath = $check->coupon_image;
        }
        $update = DB::table('coupon')
                 ->where('coupon_id', $coupon_id)
                 ->update([
                      'coupon_name'=>$coupon_name,
                      'coupon_image'=>$filePath,
                       'coupon_description'=>$coupon_desc,
                       'coupon_code'=>$coupon_code,
                       'start_date'=>$valid_to,
					   'amount'=>$discount,
                       'type'=>$coupon_type,
                       'end_date'=>$valid_from,
                       'coupon_limit'=>$coupon_limit,
                       'cart_value'=>$cart_value,
                    //   'max_discount_amount'=>$max_discount_amount,
                       'max_cart_value'=>$max_cart_value,
                       'coupon_visibility'=>$coupon_visibility,
                       'uses_restriction'=>$restriction,
                       'term_and_conditions'=>$term_and_conditions]);

        if($update){

             

            return redirect('coupon/list')->withSuccess(trans('keywords.Updated Successfully'));
        }
        else{
            return redirect('coupon/list')->withSuccess(trans('Updated Successfully'));
        }
    }
  public function deletecoupon(Request $request)
    {
         
        $coupon_id=$request->coupon_id;

        $getfile=DB::table('coupon')
                ->where('coupon_id',$coupon_id)
                ->first();


    	$delete=DB::table('coupon')->where('coupon_id',$request->coupon_id)->delete();
        if($delete)
        {
         return redirect()->back()->withSuccess(trans('keywords.Deleted Successfully'));
            }
   
        else
        {
           return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong.')); 
        }

    }
	
    
}
