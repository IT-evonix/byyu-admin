<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use Carbon\carbon;
use Auth;
use Illuminate\Support\Facades\Storage;

class PrefixController extends Controller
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
        $title = "Prefix Code List";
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
            $url_aws=url('/').'/';
        }       

                
        $member = DB::table('tbl_prefix_code')
        ->where('hide',0)
        ->get();
     
            

        return view('admin.prefix_code.index', compact('title', "admin", "logo", "member","url_aws"));
    }

    
    public function AddPrefix(Request $request)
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
        $member = DB::table('tbl_prefix_code')
                    ->get();
             
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/').'/';
        } 
                
        return view('admin.prefix_code.add', compact("member", "admin_email", "logo", "admin", "title","url_aws"));
    }
    
    public function AddNewPrefix(Request $request)
    {
        $prefix_code= $request->prefix_code;
        $hide = $request->hide;
       $date=date('Y-m-d');
     
        $this->validate(
            $request,
            [
            'prefix_code' => 'required',
            'hide' => 'required',
            ],
            [
            'prefix_code.required' => 'Enter plan name.',
            ]
        );

            $insertCategory = DB::table('tbl_prefix_code')
            ->insert([
            'prefix_code'=>$prefix_code,
            'hide'=>$hide,
            ]);
        
        if ($insertCategory) {
            return redirect()->back()->withSuccess(trans('keywords.Added Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
        }
    }
    
    public function EditPrefix(Request $request)
    {
        $category_id = $request->plan_id;
        $title = "Edit Prefix Plan";
        $admin_email=Auth::guard('admin')->user()->email;;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
      
        $member=  DB::table('tbl_prefix_code')
            ->where('id', $category_id)
            ->first();
            
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/').'/';
        } 
                
 
        return view('admin.prefix_code.edit', compact("member", "admin_email", "admin", "logo", "title","url_aws"));
    }

    public function UpdatePrefix(Request $request)
    {
        $category_id = $request->plan_id;
        $date=date('Y-m-d');
        $prefix_code= $request->prefix_code;
        $hide = $request->hide;

        $this->validate(
        $request,
        [
        'prefix_code' => 'required'
        ],
        [
        'prefix_code.required' => 'Enter plan name.'
        ]
        );

        $insertCategory = DB::table('tbl_prefix_code')
        ->where('id',$category_id)
        ->update([
        'prefix_code'=>$prefix_code,
        'hide'=>$hide,
        ]);
        
        if ($insertCategory) {
            return redirect()->back()->withSuccess(trans('keywords.Updated Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('Already Updated'));
        }
    }
    
    

}
