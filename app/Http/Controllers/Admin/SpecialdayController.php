<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use Carbon\carbon;
use Auth;
use Illuminate\Support\Facades\Storage;

class SpecialdayController extends Controller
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
        $title = "Special Day List";
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        
        $url_aws = "";
         
        $specialDays = DB::table('special_days')
                    ->paginate(10);
        
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/').'/';
        } 

        return view('admin.specialDays.index', compact('title', "admin", "logo", "specialDays", "url_aws"));
    }

    public function add(Request $request)
    {
        $title = "Add Special Day";
        $admin_email=Auth::guard('admin')->user()->email;

        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        
        return view('admin.specialDays.add', compact("admin_email", "logo", "admin", "title"));
    }
    
    public function save(Request $request)
    {  
        $date = date('Y-m-d');   
        $this->validate(
            $request,
            [    
                'name' => 'required',
                'desc' => 'required',
                'startDate' => 'required',
                'endDate' => 'required',
                'image' => 'required|mimes:jpeg,png,jpg,webp|max:1000',
            ],
            [
                'name.required' => 'Enter special day name.',
                'desc' => 'Enter special day description',
                'startDate' => 'Enter special day start date',
                'endDate' => 'Enter special day end date',
                'image.required' => 'Choose special day image.',
                'image.mimes' => 'Special days banner should be jpeg/png/jpg.',
                'image.max' => 'Special days banner max size should be 1000 kB.',
            ]
        );  

        if ($request->hasFile('image')) {
            $image = $request->image;
            $fileName = $image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);
           

           if($this->storage_space != "same_server"){
                $image_name = $image->getClientOriginalName();
                $image = $request->file('image');
                $filePath = '/special_days/'.$image_name;
                Storage::disk($this->storage_space)->put($filePath, fopen($request->file('image'), 'r+'), 'public');
            }
            else{
                $image->move('images/special_days/'.$date.'/', $fileName);
                $filePath = 'images/special_days/'.$date.'/'.$fileName;
            }
        } else {
            $filePath = 'images/';
            $category_image = 'N/A';
        }
        
        $insertSpecialDays = DB::table('special_days')
                            ->insertGetId([
                                'title'=>$request->name,
                                'start_date'=>$request->startDate." 00.00.00",
                                'end_date'=>$request->endDate." 23.59.59",
                                'image'=>$filePath,
                                'description'=>$request->desc,
                            ]);
        
        if ($insertSpecialDays) {        
            return redirect()->back()->withSuccess(trans('Added Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('Something Wents Wrong'));
        }
    }
    
    public function edit(Request $request,$id)
    {
        $id = $request->id;
        $title = "Edit Special Daye";
        $admin_email=Auth::guard('admin')->user()->email;;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $specialDay = DB::table('special_days')
                    ->where('id', $id)
                    ->first();
            
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/').'/';
        } 
 
        return view('admin.specialDays.edit', compact("specialDay", "admin_email", "admin", "logo", "title","url_aws"));
    }

    public function update(Request $request)
    {
        $id = $request->id;
        $this->validate(
            $request,
            [ 
                'name' => 'required',
                'desc' => 'required',
                'startDate' => 'required',
                'endDate' => 'required',
                'image' => 'mimes:jpeg,png,jpg,webp|max:1000',
            ],
            [
                'name.required' => 'Enter special day name.',
                'desc' => 'Enter special day description',
                'startDate' => 'Enter special day start date',
                'endDate' => 'Enter special day end date',
                'image.mimes' => 'Special days banner should be jpeg/png/jpg/webp.',
                'image.max' => 'Special days banner max size should be 1000 kB.',
            ]
        );
        
        $getDay = DB::table('special_days')
            ->where('id', $id)
            ->first();
        
        $image = $getDay->image;
        
        if ($request->hasFile('image')) {        
            $image = $request->image;
            $fileName = $image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);

            if($this->storage_space != "same_server"){
                $image_name = $image->getClientOriginalName();
                $image = $request->file('image');
                $filePath = '/special_days/'.$image_name;
                Storage::disk($this->storage_space)->put($filePath, fopen($request->file('image'), 'r+'), 'public');
            }
            else {
                $image->move('images/special_days/'.$date.'/', $fileName);
                $filePath = 'images/special_days/'.$date.'/'.$fileName;
            }
        } else {
            $filePath = $image;
        }

        $updateDay = DB::table('special_days')
        ->where('id', $id)
        ->update([
            'title'=>$request->name,
            'start_date'=>$request->startDate." 00.00.00",
            'end_date'=>$request->endDate." 23.59.59",
            'image'=>$filePath,
            'description'=>$request->desc,
        ]);
          
        if ($updateDay) {
            return redirect()->back()->withSuccess(trans('keywords.Updated Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Already Updated'));
        }
    }
    
    
    
    public function delete(Request $request,$id)
    {
        $delete=DB::table('special_days')->where('id', $id)->delete();
        if ($delete) {
            return redirect()->back()->withSuccess(trans('keywords.Deleted Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Nothing to Update'));
        }
    }
    public function specialDayProducts($id){
        $title = "Add Products to Special Daye";
        $admin_email=Auth::guard('admin')->user()->email;;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $products = DB::table('product')
                    ->where('hide', 0)
                    ->get();
        $day = DB::table('special_days')->where('id', $id)->first();  
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
        $productAdded = DB::table('special_day_products')->where('day_id',$id)->pluck('product_id')->toArray();

        return view('admin.specialDays.products', compact("products", "admin_email", "admin", "logo", "title","url_aws","day","productAdded"));
    }
    public function specialDayProductsUpdate(Request $request,$id){

        foreach($request->product as $product){
            DB::table('special_day_products')
                ->insertGetId([
                    'day_id'=>$id,
                    'product_id'=>$product,
                ]);
        }
        return redirect()->back()->withSuccess(trans('keywords.Product Added Successfully'));
    }
}
