<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use Carbon\carbon;
use App\Models\Banner;
use Auth;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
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
        $title = "Banner List";
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        
        $url_aws = "";
         
        $banners = Banner::paginate(10);
        
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/').'/';
        } 

        return view('admin.banner.index', compact('title', "admin", "logo", "banners", "url_aws"));
    }

    public function add(Request $request)
    {
        $title = "Add Banner";
        $admin_email=Auth::guard('admin')->user()->email;

        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        
        return view('admin.banner.add', compact("admin_email", "logo", "admin", "title"));
    }
    
    public function save(Request $request)
    {  
        $date = date('Y-m-d');   
        $this->validate(
            $request,
            [    
                'url' => ['required','regex:/\b(?:(?:https?|ftp):\/\/|www\.)[-a-z0-9+&@#\/%?=~_|!:,.;]*[-a-z0-9+&@#\/%=~_|]/i'],
                'image' => 'required|mimes:jpeg,png,jpg,webp|max:1000',
                'thumbnail' => 'required|mimes:jpeg,png,jpg,webp|max:1000',
            ],
            [
                'url.required' => 'Enter URL.',
                'url.regex' => 'Enter Proper URL',
                'image.required' => 'Choose special day image.',
                'image.mimes' => 'Special days banner should be jpeg/png/jpg/webp.',
                'image.max' => 'Special days banner max size should be 1000 kB.',
                'thumbnail.required' => 'Choose special day image.',
                'thumbnail.mimes' => 'Special days Thumbnail banner should be jpeg/png/jpg/webp.',
                'thumbnail.max' => 'Special days Thumbnail banner max size should be 1000 kB.',
            ]
        );  

        if ($request->hasFile('image')) {
            $image = $request->image;
            $fileName = $image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);
           

           if($this->storage_space != "same_server"){
                $image_name = $image->getClientOriginalName();
                $image = $request->file('image');
                $filePath = '/banner/'.$image_name;
                Storage::disk($this->storage_space)->put($filePath, fopen($request->file('image'), 'r+'), 'public');
            }
            else{
                $image->move('images/banner/'.$date.'/', $fileName);
                $filePath = 'images/banner/'.$date.'/'.$fileName;
            }
        } else {
            $filePath = 'images/banner/';
            $category_image = 'N/A';
        }

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->thumbnail;
            $fileName = $thumbnail->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);
           

           if($this->storage_space != "same_server"){
                $thumbnail_name = $thumbnail->getClientOriginalName();
                $thumbnail = $request->file('thumbnail');
                $thumbnailfilePath = '/banner/'.$thumbnail_name;
                Storage::disk($this->storage_space)->put($thumbnailfilePath, fopen($request->file('thumbnail'), 'r+'), 'public');
            }
            else{
                $thumbnail->move('images/banner/thumbnails/'.$date.'/', $fileName);
                $thumbnailfilePath = 'images/banner/thumbnails/'.$date.'/'.$fileName;
            }
        } else {
            $thumbnailfilePath = 'images/banner/thumbnails/';
            $category_thumbnail = 'N/A';
        }
        
        $insertSpecialDays = DB::table('banner')
                            ->insertGetId([
                                'url'=>$request->url,
                                'image'=>$filePath,
                                'banner_support_image'=>$thumbnailfilePath
                            ]);
        
        if ($insertSpecialDays) {        
            return redirect()->back()->withSuccess(trans('Added Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('Something Wents Wrong'));
        }
    }
    
    public function edit(Request $request,$id)
    {
        $title = "Edit Special Daye";
        $admin_email=Auth::guard('admin')->user()->email;;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $banner = Banner::where('id', $id)
                    ->first();

        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/').'/';
        } 
 
        return view('admin.banner.edit', compact("banner", "admin_email", "admin", "logo", "title","url_aws"));
    }

    public function update(Request $request,$id)
    {
        $date = date('Y-m-d');
        $this->validate(
            $request,
            [ 
                'url' => ['required','regex:/\b(?:(?:https?|ftp):\/\/|www\.)[-a-z0-9+&@#\/%?=~_|!:,.;]*[-a-z0-9+&@#\/%=~_|]/i'],
                'image' => 'mimes:jpeg,png,jpg,webp|max:1000',
                'thumbnail' => 'mimes:jpeg,png,jpg,webp|max:1000',
            ],
            [
                'url.required' => 'Enter URL.',
                'url.regex' => 'Enter Proper URL',
                'image.mimes' => 'Special days banner should be jpeg/png/jpg/webp.',
                'image.max' => 'Special days banner max size should be 1000 kB.',
                'thumbnail.mimes' => 'Special days banner should be jpeg/png/jpg/webp.',
                'thumbnail.max' => 'Special days banner max size should be 1000 kB.',
            ]
        );
        
        $getDay = DB::table('banner')
            ->where('id', $id)
            ->first();
        
        $image = $getDay->image;
        $thumbnail = $getDay->banner_support_image;
        
        if ($request->hasFile('image')) {        
            $image = $request->image;
            $fileName = $image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);

            if($this->storage_space != "same_server"){
                $image_name = $image->getClientOriginalName();
                $image = $request->file('image');
                $filePath = '/banner/'.$image_name;
                Storage::disk($this->storage_space)->put($filePath, fopen($request->file('image'), 'r+'), 'public');
            }
            else {
                $image->move('images/special_days/'.$date.'/', $fileName);
                $filePath = 'images/special_days/'.$date.'/'.$fileName;
            }
        } else {
            $filePath = $image;
        }

        if ($request->hasFile('thumbnail')) {        
            $thumbnail = $request->thumbnail;
            $fileName = $thumbnail->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);

            if($this->storage_space != "same_server"){
                $thumbnail_name = $thumbnail->getClientOriginalName();
                $thumbnail = $request->file('thumbnail');
                $thumbnailfilePath = '/special_days/'.$thumbnail_name;
                Storage::disk($this->storage_space)->put($thumbnailfilePath, fopen($request->file('thumbnail'), 'r+'), 'public');
            }
            else {
                $thumbnail->move('images/banner/thumbnails/'.$date.'/', $fileName);
                $thumbnailfilePath = 'images/banner/thumbnails/'.$date.'/'.$fileName;
            }
        } else {
            $thumbnailfilePath = $thumbnail;
        }

        $updateDay = DB::table('banner')
        ->where('id', $id)
        ->update([
            'url'=>$request->url,
            'image'=>$filePath,
            'banner_support_image'=>$thumbnailfilePath
        ]);
          
        if ($updateDay) {
            return redirect()->back()->withSuccess(trans('keywords.Updated Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Already Updated'));
        }
    }
    public function delete(Request $request)
    {
        $id=$request->id;

        $delete=DB::table('banner')->where('id', $request->id)->delete();
        if ($delete) {
            return redirect()->back()->withSuccess(trans('keywords.Deleted Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Nothing to Update'));
        }
    }
    public function DeleteCategory(Request $request)
    {
        $category_id=$request->category_id;

        $delete=DB::table('categories')->where('cat_id', $request->category_id)->delete();
        if ($delete) {
            $deleteproduct=DB::table('product')
          ->where('cat_id', $request->category_id)->delete();
          
            $deletechild=DB::table('categories')
          ->where('parent', $request->category_id)->delete();
            return redirect()->back()->withSuccess(trans('keywords.Deleted Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Nothing to Update'));
        }
    }
    public function changeBannerStatus(Request $request)
    {
        $id = $request->id;
        $status =$request->status;
        $pro = Banner::where('id',$id)
             ->update(['status'=>$status]);

        return response()->json(['success'=>trans('keywords.Status change successfully')]);
    }
}
