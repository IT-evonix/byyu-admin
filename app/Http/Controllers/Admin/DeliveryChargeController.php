<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use Carbon\carbon;
use Auth;
use Illuminate\Support\Facades\Storage;

class DeliveryChargeController extends Controller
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

    public function list(Request $request)
    {
        $title = "Delivery Charges List";
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $per_page = $request->per_page;        
        
        $url_aws = "";
         
        $category = DB::table('delivery_charge')
                    ->orderBy('id','DESC')
                    ->paginate(10);
                    
        $query=DB::table('delivery_charge');

        // if ($request->filled('search__title')) {
        //     $query->where('title', $request->input('search__title'));
        // }
        // if ($request->filled('search_categoryid')) {
        //     $query->where('cat_id', $request->input('search_categoryid'));
        // }
        // if ($request->filled('search_sequence')) {
        //     $query->where('sequence_list', $request->input('search_sequence'));
        // }

        if ($request->Export != "Export All") {
            if(!empty($per_page)){
                $deliveryCharges = $query->orderBy('delivery_charge.id', 'desc')->paginate($per_page);
            }else{
                $deliveryCharges = $query->orderBy('delivery_charge.id', 'desc')->paginate(10);

            }
        }

        $adminTopApp =  DB::table('delivery_charge')->get();

        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }
        else{
            $url_aws=url('/').'/';
        }
        if ($request->Export == "Export All") {
            $deliverychargeExport = $query->get();

            // Generate CSV content
            $contents = "SR.NO,MINIMUM CART VALUE,MAXIMUM CART VALUE,DELIVERY CHARGE\n";
            $i=1;

            foreach ($deliverychargeExport as $deliverycharge) {
                $contents .= $i . ",";
                $contents .= $deliverycharge->minimum_cart_value . ",";
                $contents .= $deliverycharge->maximum_cart_value . ",";
                $contents .= $deliverycharge->delivery_charge . "\n";
                $i++;

            }

            $contents = strip_tags($contents);
            header("Content-Disposition: attachment; filename=CategoryList" . date('d-m-Y') . ".csv");
            print $contents;
        }

        if ($request->Export != "Export All") {
            return view('admin.delivery_charge.index', compact('title', 'admin', 'logo', 'deliveryCharges', 'adminTopApp', 'url_aws','per_page'));
        }


        // return view('admin.category.index', compact('title', "admin", "logo", "category", "adminTopApp", "url_aws"));
    }

    public function addDeliveryCharge(Request $request)
    {
        $title = "Add Delivery Charge";
        $admin_email=Auth::guard('admin')->user()->email;

        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
      
        return view('admin.delivery_charge.add', compact("admin_email", "logo", "admin", "title"));
    }
    
    public function addNewDeliveryCharge(Request $request)
    {
        $minimum_cart_value = $request->minimum_cart_value;
        $maximum_cart_value = $request->maximum_cart_value;
        $delivery_charge = $request->delivery_charge;
        $status = 1;

        $this->validate(
            $request,
            [
              'minimum_cart_value' => 'required',
              'maximum_cart_value' => 'required|gte:minimum_cart_value',
              'delivery_charge' => 'required',
            ],
            [
              'minimum_cart_value.required' => 'Minimum cart value required',
              'maximum_cart_value.required' => 'Maximum cart value required',
              'delivery_charge.required' => 'Delivery charge value required',
            ]
        );
        
        $insertDeliveryCharge = DB::table('delivery_charge')
        ->insertGetId([
        'minimum_cart_value'=>$minimum_cart_value,
        'maximum_cart_value'=>$maximum_cart_value,
        'delivery_charge'=>$delivery_charge,
        'status'=>$status
        ]);
        
        if ($insertDeliveryCharge) {
            return redirect()->back()->withSuccess(trans('keywords.Added Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
        }
    }
    
    public function editDeliveryCharge(Request $request)
    {
        $deliverycharge_id = $request->deliverycharge_id;
        $title = "Edit Delivery Charge";
        $admin_email=Auth::guard('admin')->user()->email;;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
                    
        $deliverycharge=  DB::table('delivery_charge')->where('id', $deliverycharge_id)->first();
 
        return view('admin.delivery_charge.edit', compact("deliverycharge", "admin_email", "admin", "logo", "title"));
    }

    public function updateDeliveryCharge(Request $request)
    {
        $deliverycharge_id = $request->deliverycharge_id;
        $minimum_cart_value = $request->minimum_cart_value;
        $maximum_cart_value = $request->maximum_cart_value;
        $delivery_charge = $request->delivery_charge;
        $status = $request->status;

        $this->validate(
            $request,
            [
              'minimum_cart_value' => 'required',
              'maximum_cart_value' => 'required|gte:minimum_cart_value',
              'delivery_charge' => 'required',
              'status' => 'required',
            ],
            [
              'minimum_cart_value.required' => 'Minimum cart value required',
              'maximum_cart_value.required' => 'Maximum cart value required',
              'delivery_charge.required' => 'Delivery charge value required',
              'status.required' => 'Please select status',
            ]
        );
         
        $updateDeliveryCharge = DB::table('delivery_charge')->where('id', $deliverycharge_id)
        ->update([
        'minimum_cart_value'=>$minimum_cart_value,
        'maximum_cart_value'=>$maximum_cart_value,
        'delivery_charge'=>$delivery_charge,
        'status'=>$status
        ]);
        
        if ($updateDeliveryCharge) {
            return redirect()->back()->withSuccess(trans('keywords.Updated Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Already Updated'));
        }
    }
    
    
    
    
  //   public function DeleteCategory(Request $request)
  //   {
  //       $category_id=$request->category_id;

  //       $delete=DB::table('categories')->where('cat_id', $request->category_id)->delete();
  //       if ($delete) {
  //           $deleteproduct=DB::table('product')
  //         ->where('cat_id', $request->category_id)->delete();
          
  //           $deletechild=DB::table('categories')
  //         ->where('parent', $request->category_id)->delete();
  //           return redirect()->back()->withSuccess(trans('keywords.Deleted Successfully'));
  //       } else {
  //           return redirect()->back()->withErrors(trans('keywords.Nothing to Update'));
  //       }
  //   }
}
