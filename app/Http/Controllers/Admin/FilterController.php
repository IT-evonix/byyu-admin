<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use Carbon\carbon;
use Auth;
use Illuminate\Support\Facades\Storage;

class FilterController extends Controller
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

/*product type*/

public function agefilterlist(Request $request)
{
    $title = "Product Type List";
    $admin_email = Auth::guard('admin')->user()->email;
    $admin = DB::table('admin')
                ->leftJoin('roles', 'admin.role_id', '=', 'roles.role_id')
                ->where('admin.email', $admin_email)
                ->first();
    $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();

    if ($this->storage_space != "same_server") {
        $url_aws = rtrim(Storage::disk($this->storage_space)->url('/'), "/");
    } else {
        $url_aws = url('/');
    }

    $query = DB::table('tbl_search_age');

    if ($request->filled('search_minage')) {
        $query->where('min_age', '=', $request->input('search_minage'));
    }

    if ($request->filled('search_maxage')) {
        $query->where('max_age', '=', $request->input('search_maxage'));
    }

    $member = $query->paginate(100);

    if ($request->Export == "Export All") {
        $getages = DB::table('tbl_search_age')->get();
        // Generate CSV content
        $contents = "SR.NO,MIN AGE,MAX AGE\n";
        $i = 1;
        foreach ($getages as $ages) {
            $contents .= $i . ",";
            $contents .= $ages->min_age . ",";
            $contents .= $ages->max_age . "\n";
            $i++;
        }
        $contents = strip_tags($contents);
        header("Content-Disposition: attachment; filename=AGEFILTERLIST" . date('d-m-Y') . ".csv");
        print $contents;
        exit;
    }

    return view('admin.filter.age.index', compact('title', 'admin', 'logo', 'member', 'url_aws'));
}



    public function Addagefilter(Request $request)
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
                
        return view('admin.filter.age.add', compact("member", "admin_email", "logo", "admin", "title","url_aws"));
    }


    public function AddNewagefilter(Request $request)
    {
        $min_age = $request->min_age;
        $max_age = $request->max_age;
        
       $date=date('Y-m-d');
     
        $this->validate(
        $request,
        [
        'min_age' => 'required',
        'max_age' => 'required',
        ]
        );
        
        
            if ($request->hasFile('icon_image')) {
            
            $date=date('Y-m-d');    
            $icon_image = $request->icon_image;
            $fileName = $icon_image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);
            $icon_image->move('uploads/search_filter_icon/'.$date.'/', $fileName);
            $filePath = '/uploads/search_filter_icon/'.$date.'/'.$fileName;
            } else {
            $filePath = 'images/';
            }
        
        

            $insertCategory = DB::table('tbl_search_age')
            ->insert([
            'min_age'=>$min_age,  
            'max_age'=>$max_age,  
            'icon'=>$filePath,
            'added_on'=>date('Y-m-d')
            ]);
        
        if ($insertCategory) {
            return redirect('agefilter/list')->withSuccess(trans('keywords.Added Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
        }
    }


    public function Editagefilter(Request $request)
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
      
        $member=  DB::table('tbl_search_age')
            ->where('id', $producttype_id)
            ->first();
            
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
        return view('admin.filter.age.edit', compact("member", "admin_email", "admin", "logo", "title","url_aws"));
    }

    public function Updateagefilter(Request $request)
    {
        $producttype_id = $request->id;
        $min_age = $request->min_age;
        $max_age = $request->max_age;
      
        $this->validate(
        $request,
        [
        'min_age' => 'required',
        'max_age' => 'required'
        ]
       
        );
        
        
        if ($request->hasFile('icon_image')) {
        $date=date('Y-m-d');      
        $icon_image = $request->icon_image;
        $fileName = $icon_image->getClientOriginalName();
        $fileName = str_replace(" ", "-", $fileName);
        $icon_image->move('uploads/search_filter_icon/'.$date.'/', $fileName);
        $filePath = '/uploads/search_filter_icon/'.$date.'/'.$fileName;
        
        $insertCategory = DB::table('tbl_search_gender')
        ->where('id',$producttype_id)
        ->update([
        'icon'=>$filePath
        ]);
        } 

        $insertCategory = DB::table('tbl_search_age')
        ->where('id',$producttype_id)
        ->update([
        'min_age'=>$min_age,  
        'max_age'=>$max_age, 
        ]);
    

        
        // if ($insertCategory) {
            return redirect('agefilter/list')->withSuccess(trans('keywords.Updated Successfully'));
        // } else {
        //     return redirect()->back()->withErrors(trans('Already Updated'));
        // }
    }
    
    
    //Gender Filter
    
    
     public function genderfilterlist(Request $request)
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
           
        $member = DB::table('tbl_search_gender')
        ->get();
        $query = DB::table('tbl_search_gender');
     

    if ($request->filled('search_gender')) {
        $search_gender = $request->input('search_gender');
        $query->where('name', '=', $search_gender);
    }
     $member = $query->paginate(10);
     if ($request->Export == "Export All") {
        $getages = DB::table('tbl_search_gender')->get();
        // Generate CSV content
        $contents = "SR.NO, GENDER NAME\n";
        $i = 1;
        foreach ($getages as $ages) {
            $contents .= $i . ",";
            $contents .= $ages->name . "\n";
            $i++;
        }
        $contents = strip_tags($contents);
        header("Content-Disposition: attachment; filename=GENDERFILTERLIST" . date('d-m-Y') . ".csv");
        print $contents;
        exit;
    }
        return view('admin.filter.gender.index', compact('title', "admin", "logo", "member","url_aws"));
    }


    public function Addgenderfilter(Request $request)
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
        $member = DB::table('tbl_search_gender')
                    ->get();
             
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
                
        return view('admin.filter.gender.add', compact("member", "admin_email", "logo", "admin", "title","url_aws"));
    }


    public function AddNewgenderfilter(Request $request)
    {
        $name = $request->name;
        
       //$date=date('Y-m-d');
     
        $this->validate(
            $request,
            [
            'name' => 'required',
            ]
            
        );
        
        if ($request->hasFile('icon_image')) {
        $date=date('Y-m-d');      
        $icon_image = $request->icon_image;
        $fileName = $icon_image->getClientOriginalName();
        $fileName = str_replace(" ", "-", $fileName);
        $icon_image->move('uploads/search_filter_icon/'.$date.'/', $fileName);
        $filePath = '/uploads/search_filter_icon/'.$date.'/'.$fileName;
        } else {
        $filePath = 'images/';
        }

            $insertCategory = DB::table('tbl_search_gender')
            ->insert([
            'name'=>$name,
            'icon'=>$filePath,
            ]);
        
        if ($insertCategory) {
            return redirect('genderfilter/list')->withSuccess(trans('keywords.Added Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
        }
    }


    public function Editgenderfilter(Request $request)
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
      
        $member=  DB::table('tbl_search_gender')
            ->where('id', $producttype_id)
            ->first();
            
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
        return view('admin.filter.gender.edit', compact("member", "admin_email", "admin", "logo", "title","url_aws"));
    }

    public function Updategenderfilter(Request $request)
    {
        $producttype_id = $request->id;
        $name= $request->name;
      
        $this->validate(
        $request,
        [
        'name' => 'required'
        ]
       
        );
        
        if ($request->hasFile('icon_image')) {
        $date=date('Y-m-d');      
        $icon_image = $request->icon_image;
        $fileName = $icon_image->getClientOriginalName();
        $fileName = str_replace(" ", "-", $fileName);
        $icon_image->move('uploads/search_filter_icon/'.$date.'/', $fileName);
        $filePath = '/uploads/search_filter_icon/'.$date.'/'.$fileName;
        
        $insertCategory = DB::table('tbl_search_gender')
        ->where('id',$producttype_id)
        ->update([
        'icon'=>$filePath
        ]);
        } 
        
          
        $insertCategory = DB::table('tbl_search_gender')
        ->where('id',$producttype_id)
        ->update([
        'name'=>$name,
      
        ]);
        
        //if ($insertCategory) {
            return redirect('genderfilter/list')->withSuccess(trans('keywords.Updated Successfully'));
        // } else {
        //     return redirect()->back()->withErrors(trans('Already Updated'));
        // }
    }
    
    
    
    
     //Occasion Filter
    
    
     public function occasionfilterlist(Request $request)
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

        $query = DB::table('tbl_search_occasion');

        if ($request->filled('search_occasionname')) {
            $search_occasionname = $request->input('search_occasionname');
            $query->where('name', '=', $search_occasionname);
        }    
           
        $member = $query->paginate(10);

        if ($request->Export == "Export All") {
            $getages = DB::table('tbl_search_occasion')->get();
            // Generate CSV content
            $contents = "SR.NO,OCCASION NAME\n";
            $i = 1;
            foreach ($getages as $ages) {
                $contents .= $i . ",";
                $contents .= $ages->name . "\n";
                $i++;
            }
            $contents = strip_tags($contents);
            header("Content-Disposition: attachment; filename=OCCASIONFILTERLIST" . date('d-m-Y') . ".csv");
            print $contents;
            exit;
        }
        return view('admin.filter.occasion.index', compact('title', "admin", "logo", "member","url_aws"));
    }


    public function Addoccasionfilter(Request $request)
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
        $member = DB::table('tbl_search_occasion')
                    ->get();
             
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
                
        return view('admin.filter.occasion.add', compact("member", "admin_email", "logo", "admin", "title","url_aws"));
    }


    public function AddNewoccasionfilter(Request $request)
    {
        $name = $request->name;
        
       //$date=date('Y-m-d');
        
        $this->validate(
        $request,
        [
        'name' => 'required',
        ]
        );
        
        if ($request->hasFile('icon_image')) {
        $date=date('Y-m-d');      
        $icon_image = $request->icon_image;
        $fileName = $icon_image->getClientOriginalName();
        $fileName = str_replace(" ", "-", $fileName);
        $icon_image->move('uploads/search_filter_icon/'.$date.'/', $fileName);
        $filePath = '/uploads/search_filter_icon/'.$date.'/'.$fileName;
        } else {
        $filePath = 'images/';
        }

            $insertCategory = DB::table('tbl_search_occasion')
            ->insert([
            'name'=>$name,      
            'icon'=>$filePath,
            ]);
        
        if ($insertCategory) {
            return redirect('occasionfilter/list')->withSuccess(trans('keywords.Added Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
        }
    }


    public function Editoccasionfilter(Request $request)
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
      
        $member=  DB::table('tbl_search_occasion')
            ->where('id', $producttype_id)
            ->first();
            
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
        return view('admin.filter.occasion.edit', compact("member", "admin_email", "admin", "logo", "title","url_aws"));
    }

    public function Updateoccasionfilter(Request $request)
    {
        $producttype_id = $request->id;
        $name= $request->name;
      
        $this->validate(
        $request,
        [
        'name' => 'required'
        ]
       
        );
        
        if ($request->hasFile('icon_image')) {
        $date=date('Y-m-d');      
        $icon_image = $request->icon_image;
        $fileName = $icon_image->getClientOriginalName();
        $fileName = str_replace(" ", "-", $fileName);
        $icon_image->move('uploads/search_filter_icon/'.$date.'/', $fileName);
        $filePath = '/uploads/search_filter_icon/'.$date.'/'.$fileName;
        
        $insertCategory = DB::table('tbl_search_occasion')
        ->where('id',$producttype_id)
        ->update([
        'icon'=>$filePath
        ]);
        } 

        $insertCategory = DB::table('tbl_search_occasion')
        ->where('id',$producttype_id)
        ->update([
        'name'=>$name,
      
        ]);
        
        // if ($insertCategory) {
            return redirect('occasionfilter/list')->withSuccess(trans('keywords.Updated Successfully'));
        // } else {
        //     return redirect()->back()->withErrors(trans('Already Updated'));
        // }
    }
    
    
    
    
    
     //Occasion Filter
    
    
     public function relationshipfilterlist(Request $request)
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
           
      
        $query = DB::table('tbl_search_relationship');

        if ($request->filled('search_relationship')) {
            $search_relationship = $request->input('search_relationship');
            $query->where('name', '=', $search_relationship);
        }
        $member = $query->get();

        if ($request->Export == "Export All") {
            $getages = DB::table('tbl_search_relationship')->get();
            // Generate CSV content
            $contents = "SR.NO,RELATIONSHIP NAME\n";
            $i = 1;
            foreach ($getages as $ages) {
                $contents .= $i . ",";
                $contents .= $ages->name . "\n";
                $i++;
            }
            $contents = strip_tags($contents);
            header("Content-Disposition: attachment; filename=RELATIONSHIPFILTERLIST" . date('d-m-Y') . ".csv");
            print $contents;
            exit;
        }
    
        return view('admin.filter.relationship.index', compact('title', "admin", "logo", "member","url_aws"));
    }


    public function Addrelationshipfilter(Request $request)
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
        $member = DB::table('tbl_search_relationship')
                    ->get();
             
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
                
        return view('admin.filter.relationship.add', compact("member", "admin_email", "logo", "admin", "title","url_aws"));
    }


    public function AddNewrelationshipfilter(Request $request)
    {
        $name = $request->name;
        
       //$date=date('Y-m-d');
     
        $this->validate(
            $request,
            [
            'name' => 'required',
            ]
            
        );
        
        if ($request->hasFile('icon_image')) {
        $date=date('Y-m-d');      
        $icon_image = $request->icon_image;
        $fileName = $icon_image->getClientOriginalName();
        $fileName = str_replace(" ", "-", $fileName);
        $icon_image->move('uploads/search_filter_icon/'.$date.'/', $fileName);
        $filePath = '/uploads/search_filter_icon/'.$date.'/'.$fileName;
        } else {
        $filePath = 'images/';
        }

            $insertCategory = DB::table('tbl_search_relationship')
            ->insert([
            'name'=>$name,    
            'icon'=>$filePath,
            ]);
        
        if ($insertCategory) {
            return redirect('relationshipfilter/list')->withSuccess(trans('keywords.Added Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
        }
    }


    public function Editrelationshipfilter(Request $request)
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
      
        $member=  DB::table('tbl_search_relationship')
            ->where('id', $producttype_id)
            ->first();
            
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
        return view('admin.filter.relationship.edit', compact("member", "admin_email", "admin", "logo", "title","url_aws"));
    }

    public function Updaterelationshipfilter(Request $request)
    {
        $producttype_id = $request->id;
        $name= $request->name;
      
        $this->validate(
        $request,
        [
        'name' => 'required'
        ]
       
        );
        
        
        if ($request->hasFile('icon_image')) {
        $date=date('Y-m-d');      
        $icon_image = $request->icon_image;
        $fileName = $icon_image->getClientOriginalName();
        $fileName = str_replace(" ", "-", $fileName);
        $icon_image->move('uploads/search_filter_icon/'.$date.'/', $fileName);
        $filePath = '/uploads/search_filter_icon/'.$date.'/'.$fileName;
        
        $insertCategory = DB::table('tbl_search_relationship')
        ->where('id',$producttype_id)
        ->update([
        'icon'=>$filePath
        ]);
        } 
        

        $insertCategory = DB::table('tbl_search_relationship')
        ->where('id',$producttype_id)
        ->update([
        'name'=>$name,
      
        ]);
        
        // if ($insertCategory) {
            return redirect('relationshipfilter/list')->withSuccess(trans('keywords.Updated Successfully'));
        // } else {
        //     return redirect()->back()->withErrors(trans('Already Updated'));
        // }
    }
    
    
    
    
        //Gender Filter
    
    
     public function celabrationtypelist(Request $request)
    {
        $title = "Celebration Type List";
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
        $query = DB::table('tbl_celebration_event');
        if ($request->filled('search_celebrationname')) {
            $search_celebrationname = $request->input('search_celebrationname');
            $query->where('celebration_name', '=', $search_celebrationname);
        }
        $member = $query->paginate(10);
        if ($request->Export == "Export All") {
            $getages = DB::table('tbl_celebration_event')->get();
            // Generate CSV content
            $contents = "SR.NO, CELEBRATION NAME\n";
            $i = 1;
            foreach ($getages as $ages) {
                $contents .= $i . ",";
                $contents .= $ages->celebration_name . "\n";
                $i++;
            }
            $contents = strip_tags($contents);
            header("Content-Disposition: attachment; filename=CELEBRATIONLIST" . date('d-m-Y') . ".csv");
            print $contents;
            exit;
        }

        return view('admin.filter.celebration.index', compact('title', "admin", "logo", "member","url_aws"));
    }


    public function Addcelabrationtype(Request $request)
    {
        $title = "Add Celebration Type";
        $admin_email=Auth::guard('admin')->user()->email;

        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $member = DB::table('tbl_celebration_event')
                    ->get();
             
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
                
        return view('admin.filter.celebration.add', compact("member", "admin_email", "logo", "admin", "title","url_aws"));
    }


    public function AddNewcelabrationtype(Request $request)
    {
        $name = $request->name;
        
        $this->validate($request,['name' => 'required']);
        
         if ($request->hasFile('icon_image')) {
            
            $date=date('Y-m-d');    
           
            $icon_image = $request->icon_image;
            $fileName = $icon_image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);
            $icon_image->move('uploads/search_filter_icon/'.$date.'/', $fileName);
            $filePath = '/uploads/search_filter_icon/'.$date.'/'.$fileName;
            } else {
            $filePath = 'images/';
            }
            
            
            $filePath_events_img = 'uploads/search_filter_icon/'.$date.'/'.$fileName;
            
            $filenameS=$filePath_events_img;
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
        

            $insertCategory = DB::table('tbl_celebration_event')
            ->insert([
            'celebration_name'=>$name,
            'icon'=>$filePath,
            'status'=>1,
            'added_on'=>date('Y-m-d H:i:s')
            ]);
        
        if ($insertCategory) {
            return redirect('celabrationtype/list')->withSuccess(trans('keywords.Added Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
        }
    }


    public function Editcelabrationtype(Request $request)
    {
        $producttype_id = $request->id;
        $title = "Edit Celebration Type";
        $admin_email=Auth::guard('admin')->user()->email;;
        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
      
        $member=  DB::table('tbl_celebration_event')
            ->where('id', $producttype_id)
            ->first();
            
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
        return view('admin.filter.celebration.edit', compact("member", "admin_email", "admin", "logo", "title","url_aws"));
    }

    public function Updatecelabrationtype(Request $request)
    {
        $producttype_id = $request->id;
        $name= $request->name;
      
        $this->validate(
        $request,
        [
        'name' => 'required'
        ]
        );
        
        
        if ($request->hasFile('icon_image')) {
        $date=date('Y-m-d');      
        $icon_image = $request->icon_image;
        $fileName = $icon_image->getClientOriginalName();
        $fileName = str_replace(" ", "-", $fileName);
        $icon_image->move('uploads/search_filter_icon/'.$date.'/', $fileName);
        $filePath = '/uploads/search_filter_icon/'.$date.'/'.$fileName;
        
        $insertCategory = DB::table('tbl_celebration_event')
        ->where('id',$producttype_id)
        ->update([
        'icon'=>$filePath
        ]);
        
       
        $filePath_events_img = 'uploads/search_filter_icon/'.$date.'/'.$fileName;
        
        $filenameS=$filePath_events_img;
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
        
        $insertCategory = DB::table('tbl_celebration_event')
        ->where('id',$producttype_id)
        ->update([
        'celebration_name'=>$name,
        'status'=>1,
        'added_on'=>date('Y-m-d H:i:s')
        ]);
        
            return redirect('celabrationtype/list')->withSuccess(trans('keywords.Updated Successfully'));
    }
    
    
      
    
    //Flavour Filter
    
    public function flavourfilterlist(Request $request)
    {
        $title = "Flavour Filter List";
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
           
      
        $query = DB::table('flavours')->where('type', 1);

        if ($request->filled('search_flavour')) {
            $search_flavour = $request->input('search_flavour');
            $query->where('name', 'like', '%'.$search_flavour.'%');
        }
        $member = $query->orderBy('id','DESC')->get();

        if ($request->Export == "Export All") {
            $getflavours = DB::table('flavours')->where('type', 1)->get();
            // Generate CSV content
            $contents = "SR.NO,FLAVOUR NAME,STATUS\n";
            $i = 1;
            foreach ($getflavours as $flavour) {
                $contents .= $i . ",";
                $contents .= $flavour->name . ",";
                $contents .= ($flavour->status == 'active' ? 'Active' : 'Inactive') . "\n";
                $i++;
            }
            $contents = strip_tags($contents);
            header("Content-Disposition: attachment; filename=FLAVOURFILTERLIST" . date('d-m-Y') . ".csv");
            print $contents;
            exit;
        }
    
        return view('admin.filter.flavour.index', compact('title', "admin", "logo", "member","url_aws"));
    }

    public function Addflavourfilter(Request $request)
    {
        $title = "Add Flavour Filter";
        $admin_email=Auth::guard('admin')->user()->email;

        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $member = DB::table('flavours')
                    ->where('type', 1)
                    ->get();
             
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
                
        return view('admin.filter.flavour.add', compact("member", "admin_email", "logo", "admin", "title","url_aws"));
    }

    public function AddNewflavourfilter(Request $request)
    {
        $name = $request->name;
        $status = $request->has('status') ? 'active' : 'inactive';
     
        $this->validate(
            $request,
            [
            'name' => 'required',
            ]
        );
        
            $insertCategory = DB::table('flavours')
            ->insert([
            'name'=>$name,    
            'status'=>$status,
            'type'=>1,
            'created_at'=>date('Y-m-d H:i:s')
            ]);
        
        if ($insertCategory) {
            return redirect('flavourfilter/list')->withSuccess(trans('keywords.Added Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
        }
    }

    public function Editflavourfilter(Request $request)
    {
        $flavour_id = $request->id;
        $title = "Edit Flavour Filter";
        $admin_email=Auth::guard('admin')->user()->email;;
        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
      
        $member=  DB::table('flavours')
            ->where('id', $flavour_id)
            ->where('type', 1)
            ->first();
            
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
        return view('admin.filter.flavour.edit', compact("member", "admin_email", "admin", "logo", "title","url_aws"));
    }

    public function Updateflavourfilter(Request $request)
    {
        $flavour_id = $request->id;
        $name= $request->name;
        $status = $request->has('status') ? 'active' : 'inactive';
      
        $this->validate(
        $request,
        [
        'name' => 'required'
        ]
       
        );
        
        
        $insertCategory = DB::table('flavours')
        ->where('id',$flavour_id)
        ->where('type', 1)
        ->update([
        'name'=>$name,
        'status'=>$status
        ]);
        
        return redirect('flavourfilter/list')->withSuccess(trans('keywords.Updated Successfully'));
    }
    
    public function toggleflavourfilterstatus($id)
    {
        $flavour = DB::table('flavours')->where('id', $id)->where('type', 1)->first();
        
        if ($flavour) {
            $newStatus = ($flavour->status == 'active') ? 'inactive' : 'active';
            DB::table('flavours')
                ->where('id', $id)
                ->where('type', 1)
                ->update([
                    'status' => $newStatus
                ]);
            
            return redirect('flavourfilter/list')->withSuccess(trans('keywords.Updated Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Went Wrong'));
        }
    }    
    //Color Palette Filter
    
    public function colorpalettefilterlist(Request $request)
    {
        $title = "Color Palette Filter List";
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
           
      
        $query = DB::table('flavours')->where('type', 0);

        if ($request->filled('search_color')) {
            $search_color = $request->input('search_color');
            $query->where('name', 'like', '%'.$search_color.'%');
        }
        $member = $query->orderBy('id','DESC')->get();

        if ($request->Export == "Export All") {
            $getcolors = DB::table('flavours')->where('type', 0)->get();
            // Generate CSV content
            $contents = "SR.NO,COLOR NAME,STATUS\n";
            $i = 1;
            foreach ($getcolors as $color) {
                $contents .= $i . ",";
                $contents .= $color->name . ",";
                $contents .= ($color->status == 'active' ? 'Active' : 'Inactive') . "\n";
                $i++;
            }
            $contents = strip_tags($contents);
            header("Content-Disposition: attachment; filename=COLORPALETTEFILTERLIST" . date('d-m-Y') . ".csv");
            print $contents;
            exit;
        }
    
        return view('admin.filter.colorpalette.index', compact('title', "admin", "logo", "member","url_aws"));
    }

    public function Addcolorpalettefilter(Request $request)
    {
        $title = "Add Color Palette Filter";
        $admin_email=Auth::guard('admin')->user()->email;

        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $member = DB::table('flavours')
                    ->where('type', 0)
                    ->get();
             
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
                
        return view('admin.filter.colorpalette.add', compact("member", "admin_email", "logo", "admin", "title","url_aws"));
    }

    public function AddNewcolorpalettefilter(Request $request)
    {
        $name = $request->name;
        $status = $request->has('status') ? 'active' : 'inactive';
     
        $this->validate(
            $request,
            [
            'name' => 'required',
            ]
        );
        
            $insertCategory = DB::table('flavours')
            ->insert([
            'name'=>$name,    
            'status'=>$status,
            'type'=>0,
            'created_at'=>date('Y-m-d H:i:s')
            ]);
        
        if ($insertCategory) {
            return redirect('colorpalettefilter/list')->withSuccess(trans('keywords.Added Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
        }
    }

    public function Editcolorpalettefilter(Request $request)
    {
        $color_id = $request->id;
        $title = "Edit Color Palette Filter";
        $admin_email=Auth::guard('admin')->user()->email;;
        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
      
        $member=  DB::table('flavours')
            ->where('id', $color_id)
            ->where('type', 0)
            ->first();
            
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
        return view('admin.filter.colorpalette.edit', compact("member", "admin_email", "admin", "logo", "title","url_aws"));
    }

    public function Updatecolorpalettefilter(Request $request)
    {
        $color_id = $request->id;
        $name= $request->name;
        $status = $request->has('status') ? 'active' : 'inactive';
      
        $this->validate(
        $request,
        [
        'name' => 'required'
        ]
       
        );
        
        
        $insertCategory = DB::table('flavours')
        ->where('id',$color_id)
        ->where('type', 0)
        ->update([
        'name'=>$name,
        'status'=>$status
        ]);
        
        return redirect('colorpalettefilter/list')->withSuccess(trans('keywords.Updated Successfully'));
    }
    
    public function togglecolorpalettefilterstatus($id)
    {
        $color = DB::table('flavours')->where('id', $id)->where('type', 0)->first();
        
        if ($color) {
            $newStatus = ($color->status == 'active') ? 'inactive' : 'active';
            DB::table('flavours')
                ->where('id', $id)
                ->where('type', 0)
                ->update([
                    'status' => $newStatus
                ]);
            
            return redirect('colorpalettefilter/list')->withSuccess(trans('keywords.Updated Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Went Wrong'));
        }
    }    
    //Packaging Filter
    
    public function packagingfilterlist(Request $request)
    {
        $title = "Packaging Filter List";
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
           
      
        $query = DB::table('tbl_packaging_filter');

        if ($request->filled('search_packaging')) {
            $search_packaging = $request->input('search_packaging');
            $query->where('type', 'like', '%'.$search_packaging.'%');
        }
        $member = $query->orderBy('id','DESC')->get();

        if ($request->Export == "Export All") {
            $getpackaging = DB::table('tbl_packaging_filter')->get();
            // Generate CSV content
            $contents = "SR.NO,PACKAGING NAME,STATUS\n";
            $i = 1;
            foreach ($getpackaging as $packaging) {
                $contents .= $i . ",";
                $contents .= $packaging->type . ",";
                $contents .= ($packaging->is_deleted == 1 ? 'Active' : 'Inactive') . "\n";
                $i++;
            }
            $contents = strip_tags($contents);
            header("Content-Disposition: attachment; filename=PACKAGINGFILTERLIST" . date('d-m-Y') . ".csv");
            print $contents;
            exit;
        }
    
        return view('admin.filter.packaging.index', compact('title', "admin", "logo", "member","url_aws"));
    }

    public function Addpackagingfilter(Request $request)
    {
        $title = "Add Packaging Filter";
        $admin_email=Auth::guard('admin')->user()->email;

        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $member = DB::table('tbl_packaging_filter')
                    ->get();
             
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
                
        return view('admin.filter.packaging.add', compact("member", "admin_email", "logo", "admin", "title","url_aws"));
    }

    public function AddNewpackagingfilter(Request $request)
    {
        $name = $request->name;
        $status = $request->has('status') ? 1 : 0;
     
        $this->validate(
            $request,
            [
            'name' => 'required',
            ]
        );
        
            $insertCategory = DB::table('tbl_packaging_filter')
            ->insert([
            'type'=>$name,    
            'is_deleted'=>$status,
            'createde_at'=>date('Y-m-d H:i:s')
            ]);
        
        if ($insertCategory) {
            return redirect('packagingfilter/list')->withSuccess(trans('keywords.Added Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
        }
    }

    public function Editpackagingfilter(Request $request)
    {
        $packaging_id = $request->id;
        $title = "Edit Packaging Filter";
        $admin_email=Auth::guard('admin')->user()->email;;
        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
      
        $member=  DB::table('tbl_packaging_filter')
            ->where('id', $packaging_id)
            ->first();
            
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
        return view('admin.filter.packaging.edit', compact("member", "admin_email", "admin", "logo", "title","url_aws"));
    }

    public function Updatepackagingfilter(Request $request)
    {
        $packaging_id = $request->id;
        $name= $request->name;
        $status = $request->has('status') ? 1 : 0;
      
        $this->validate(
        $request,
        [
        'name' => 'required'
        ]
       
        );
        
        
        $insertCategory = DB::table('tbl_packaging_filter')
        ->where('id',$packaging_id)
        ->update([
        'type'=>$name,
        'is_deleted'=>$status
        ]);
        
        return redirect('packagingfilter/list')->withSuccess(trans('keywords.Updated Successfully'));
    }
    
    public function togglepackagingfilterstatus($id)
    {
        $packaging = DB::table('tbl_packaging_filter')->where('id', $id)->first();
        
        if ($packaging) {
            $newStatus = ($packaging->is_deleted == 1) ? 0 : 1;
            DB::table('tbl_packaging_filter')
                ->where('id', $id)
                ->update([
                    'is_deleted' => $newStatus
                ]);
            
            return redirect('packagingfilter/list')->withSuccess(trans('keywords.Updated Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Went Wrong'));
        }
    }    
    //Plant Filter
    
    public function plantfilterlist(Request $request)
    {
        $title = "Plant Filter List";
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
           
      
        $query = DB::table('tbl_plant_filter');

        if ($request->filled('search_plant')) {
            $search_plant = $request->input('search_plant');
            $query->where('type', 'like', '%'.$search_plant.'%');
        }
        $member = $query->orderBy('id','DESC')->get();

        if ($request->Export == "Export All") {
            $getplants = DB::table('tbl_plant_filter')->get();
            // Generate CSV content
            $contents = "SR.NO,PLANT NAME,STATUS\n";
            $i = 1;
            foreach ($getplants as $plant) {
                $contents .= $i . ",";
                $contents .= $plant->type . ",";
                $contents .= ($plant->is_deleted == 1 ? 'Active' : 'Inactive') . "\n";
                $i++;
            }
            $contents = strip_tags($contents);
            header("Content-Disposition: attachment; filename=PLANTFILTERLIST" . date('d-m-Y') . ".csv");
            print $contents;
            exit;
        }
    
        return view('admin.filter.plant.index', compact('title', "admin", "logo", "member","url_aws"));
    }

    public function Addplantfilter(Request $request)
    {
        $title = "Add Plant Filter";
        $admin_email=Auth::guard('admin')->user()->email;

        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $member = DB::table('tbl_plant_filter')
                    ->get();
             
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
                
        return view('admin.filter.plant.add', compact("member", "admin_email", "logo", "admin", "title","url_aws"));
    }

    public function AddNewplantfilter(Request $request)
    {
        $name = $request->name;
        $status = $request->has('status') ? 1 : 0;
     
        $this->validate(
            $request,
            [
            'name' => 'required',
            ]
        );
        
            $insertCategory = DB::table('tbl_plant_filter')
            ->insert([
            'type'=>$name,    
            'is_deleted'=>$status,
            'createde_at'=>date('Y-m-d H:i:s')
            ]);
        
        if ($insertCategory) {
            return redirect('plantfilter/list')->withSuccess(trans('keywords.Added Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
        }
    }

    public function Editplantfilter(Request $request)
    {
        $plant_id = $request->id;
        $title = "Edit Plant Filter";
        $admin_email=Auth::guard('admin')->user()->email;;
        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
      
        $member=  DB::table('tbl_plant_filter')
            ->where('id', $plant_id)
            ->first();
            
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        } 
        return view('admin.filter.plant.edit', compact("member", "admin_email", "admin", "logo", "title","url_aws"));
    }

    public function Updateplantfilter(Request $request)
    {
        $plant_id = $request->id;
        $name= $request->name;
        $status = $request->has('status') ? 1 : 0;
      
        $this->validate(
        $request,
        [
        'name' => 'required'
        ]
       
        );
        
        
        $insertCategory = DB::table('tbl_plant_filter')
        ->where('id',$plant_id)
        ->update([
        'type'=>$name,
        'is_deleted'=>$status
        ]);
        
        return redirect('plantfilter/list')->withSuccess(trans('keywords.Updated Successfully'));
    }
    
    public function toggleplantfilterstatus($id)
    {
        $plant = DB::table('tbl_plant_filter')->where('id', $id)->first();
        
        if ($plant) {
            $newStatus = ($plant->is_deleted == 1) ? 0 : 1;
            DB::table('tbl_plant_filter')
                ->where('id', $id)
                ->update([
                    'is_deleted' => $newStatus
                ]);
            
            return redirect('plantfilter/list')->withSuccess(trans('keywords.Updated Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Went Wrong'));
        }
    }
    
  
    
    
    
    
    
    
    
    
    



}
