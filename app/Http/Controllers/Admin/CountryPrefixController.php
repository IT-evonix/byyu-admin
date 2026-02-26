<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use Carbon\carbon;
use Auth;
use Illuminate\Support\Facades\Storage;

class CountryPrefixController extends Controller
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
        
        $title = "County Code List";
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        
         if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
        $query=DB::table('country_code');     
        if ($request->filled('search_countrycode')) {
            $search_countrycode = $request->input('search_countrycode');
            $query->where('country_code', '=', $search_countrycode);
        } 

                
        $member = $query
        ->where('hide',0)
        ->paginate(10);
     
            
    if ($request->Export == "Export All") {
        $getages = DB::table('country_code')->get();
        // Generate CSV content
        $contents = "SR.NO,COUNTRY CODE\n";
        $i = 1;
        foreach ($getages as $ages) {
            $contents .= $i . ",";
            
            $contents .= $ages->country_code . "\n";
            $i++;
        }
        $contents = strip_tags($contents);
        header("Content-Disposition: attachment; filename=COUNTRYCODEFILTERLIST" . date('d-m-Y') . ".csv");
        print $contents;
        exit;
    }

        return view('admin.country_code.index', compact('title', "admin", "logo", "member","url_aws"));
    }

    public function timeslotList(Request $request)
    {
        $title = "Timeslot List";
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        
         if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        }       

        $query = DB::table('tbl_time_slots');

        if ($request->filled('search_timeslots')) {
            $search_timeslots = $request->input('search_timeslots');
            $query->where('time_slots', 'like', '%' . $search_timeslots . '%');
        
    
        }
                
        $timeslots =$query
        ->paginate(10);
     
        if ($request->Export == "Export All") {
            $getages = DB::table('tbl_time_slots')->get();
            // Generate CSV content
            $contents = "SR.NO,TIMESLOTS\n";
            $i = 1;
            foreach ($getages as $ages) {
                $contents .= $i . ",";
                $contents .= $ages->time_slots . "\n";
                $i++;
            }
            $contents = strip_tags($contents);
            header("Content-Disposition: attachment; filename=TIMESLOTSFILTERLIST" . date('d-m-Y') . ".csv");
            print $contents;
            exit;
        }
            

        return view('admin.timeslots.list', compact('title', "admin", "logo", "timeslots","url_aws"));
    }

    
    public function AddCountry(Request $request)
    {
        $title = "Add Membership Plan";
        $admin_email=Auth::guard('admin')->user()->email;

        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $member = DB::table('country_code')
                    ->get();
             
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
                
        return view('admin.country_code.add', compact("member", "admin_email", "logo", "admin", "title","url_aws"));
    }

    public function addTimeslot(Request $request)
    {
        $title = "Add Timeslot";
        $admin_email=Auth::guard('admin')->user()->email;

        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $timeslots = DB::table('tbl_time_slots')
                    ->get();
             
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
                
        return view('admin.timeslots.add', compact("timeslots", "admin_email", "logo", "admin", "title","url_aws"));
    }
    
    public function AddNewCountry(Request $request)
    {
        $country_code= $request->country_code;
        $hide = $request->hide;
       $date=date('Y-m-d');
     
        $this->validate(
            $request,
            [
            'country_code' => 'required',
            'hide' => 'required',
            ],
            [
            'country_code.required' => 'Enter plan name.',
            ]
        );

            $insertCategory = DB::table('country_code')
            ->insert([
            'country_code'=>$country_code,
            'hide'=>$hide,
            ]);
        
        if ($insertCategory) {
            return redirect()->back()->withSuccess(trans('keywords.Added Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
        }
    }

    public function saveTimeslot(Request $request)
    {
       $date=date('Y-m-d');
     
        $this->validate(
            $request,
            [
            'time_slots' => 'required'
            ],
            [
            'time_slots.required' => 'Enter timeslot.',
            ]
        );

            $insertCategory = DB::table('tbl_time_slots')
            ->insert([
                'time_slots'=>$request->time_slots,
            ]);
        
        if ($insertCategory) {
            return redirect()->back()->withSuccess(trans('keywords.Added Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
        }
    }
    
    public function EditCountry(Request $request)
    {
        $category_id = $request->plan_id;
        $title = "Edit Membership Plan";
        $admin_email=Auth::guard('admin')->user()->email;;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
      
        $member=  DB::table('country_code')
            ->where('code_id', $category_id)
            ->first();
            
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
                
 
        return view('admin.country_code.edit', compact("member", "admin_email", "admin", "logo", "title","url_aws"));
    }

    public function editTimeslot(Request $request)
    {
        $slot_id = $request->slot_id;
        $title = "Edit Timeslot";
        $admin_email=Auth::guard('admin')->user()->email;;
        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
      
        $timeslot=  DB::table('tbl_time_slots')
            ->where('id', $slot_id)
            ->first();
            
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
                
 
        return view('admin.timeslots.edit', compact("timeslot", "admin_email", "admin", "logo", "title","url_aws"));
    }

    public function UpdateCountry(Request $request)
    {
        $category_id = $request->plan_id;
        $date=date('Y-m-d');
        $country_code= $request->country_code;
        $hide = $request->hide;

        $this->validate(
        $request,
        [
        'country_code' => 'required'
        ],
        [
        'country_code.required' => 'Enter plan name.'
        ]
        );

        $insertCategory = DB::table('country_code')
        ->where('code_id',$category_id)
        ->update([
        'country_code'=>$country_code,
        'hide'=>$hide,
        ]);
        
        if ($insertCategory) {
            return redirect()->back()->withSuccess(trans('keywords.Updated Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('Already Updated'));
        }
    }
    
    public function updateTimeslot(Request $request)
    {
        $slot_id = $request->slot_id;
        $date=date('Y-m-d');
        $time_slots= $request->time_slots;

        $this->validate(
        $request,
        [
        'time_slots' => 'required'
        ],
        [
        'time_slots.required' => 'Enter timeslot.'
        ]
        );

        $insertTimestamp = DB::table('tbl_time_slots')
        ->where('id',$slot_id)
        ->update([
        'time_slots'=>$time_slots
        ]);
        
        if ($insertTimestamp) {
            return redirect()->back()->withSuccess(trans('keywords.Updated Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('Already Updated'));
        }
    }
    public function deleteTimeslot(Request $request)
    {
        $slot_id = $request->slot_id;

        $deleteTimestamp = DB::table('tbl_time_slots')
        ->where('id',$slot_id)
        ->delete();
        
        if ($deleteTimestamp) {
            return redirect()->back()->withSuccess(trans('keywords.Deleted Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('Already Updated'));
        }
    }



/*product type*/

    public function producttypelist(Request $request)
    {
        $title = "Product Type List";
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        
         if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        }       
           
        $member = DB::table('product_types')
        ->get();
        return view('admin.product_type.index', compact('title', "admin", "logo", "member","url_aws"));
    }


    public function AddProductType(Request $request)
    {
        $title = "Add Product Type";
        $admin_email=Auth::guard('admin')->user()->email;

        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $member = DB::table('country_code')
                    ->get();
             
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
                
        return view('admin.product_type.add', compact("member", "admin_email", "logo", "admin", "title","url_aws"));
    }


    public function AddNewProductType(Request $request)
    {
        $product_type_name = $request->product_type_name;
        
       //$date=date('Y-m-d');
     
        $this->validate(
            $request,
            [
            'product_type_name' => 'required',
            ]
            
        );

            $insertCategory = DB::table('product_types')
            ->insert([
            'product_type_name'=>$product_type_name,      
            ]);
        
        if ($insertCategory) {
            return redirect('producttype/list')->withSuccess(trans('keywords.Added Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
        }
    }


    public function EditProductType(Request $request)
    {
        $producttype_id = $request->id;
        $title = "Edit Product Type";
        $admin_email=Auth::guard('admin')->user()->email;;
        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
      
        $member=  DB::table('product_types')
            ->where('id', $producttype_id)
            ->first();
            
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
        return view('admin.product_type.edit', compact("member", "admin_email", "admin", "logo", "title","url_aws"));
    }

    public function UpdateProductType(Request $request)
    {
        $producttype_id = $request->id;
        $product_type_name= $request->product_type_name;
      
        $this->validate(
        $request,
        [
        'product_type_name' => 'required'
        ]
       
        );

        $insertCategory = DB::table('product_types')
        ->where('id',$producttype_id)
        ->update([
        'product_type_name'=>$product_type_name,
      
        ]);
        
        if ($insertCategory) {
            return redirect('producttype/list')->withSuccess(trans('keywords.Updated Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('Already Updated'));
        }
    }



}
