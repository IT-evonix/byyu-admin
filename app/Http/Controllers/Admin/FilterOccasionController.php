<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use App\Models\Wallet;
use App\Models\Admin;
use App\Users;
use Auth;
use Illuminate\Support\Facades\Storage;

class FilterOccasionController extends Controller
{  
    
    public function filterlist(Request $request){
        $title = "Special Days List";
          $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
        
                   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
          $query = DB::table('tbl_filter_basic');

          if ($request->filled('search_eventname')) {
            $search_eventname = $request->input('search_eventname');
            $query->where('name','like','%'.$search_eventname.'%');
        }
    
        $query->orderBy('id','DESC');
        $events_list = $query->paginate(10);
 

        return view('admin.filter-occasion.list', compact('title','events_list','admin','logo'));          
    }
    
    
    public function filteradd(Request $request){

        $title = "Add Product";
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
        ->leftJoin('roles','admin.role_id','=','roles.role_id')
        ->where('admin.email',$admin_email)
        ->first();
        $logo = DB::table('tbl_web_setting')
        ->where('set_id', '1')
        ->first();

        $user = Admin::get();   

        $user1 = DB::table('users')
                ->get();  
       
        $categories = DB::table('categories')
        ->where('parent','=',0)
        ->whereIn('status', [1, 2])
        ->get();

        $product_list = [];
        foreach($categories as $cat){
            $product_list[] = $cat;
            $subcategories = DB::table('categories')
            ->where('parent','=',$cat->cat_id)
            ->whereIn('status', [1, 2])
            ->get();
            foreach($subcategories as $subcat){
                $subcat->title = '--- '.$subcat->title;
                $product_list[] = $subcat;
            }
        }



        return view('admin.filter-occasion.add',compact("title","admin_email","admin","logo","user","user1","product_list"));
    }

    // public function filteradd(Request $request){

    //     $title = "Add Product";
    //     $admin_email=Auth::guard('admin')->user()->email;
    //     $admin= DB::table('admin')
    //     ->leftJoin('roles','admin.role_id','=','roles.role_id')
    //     ->where('admin.email',$admin_email)
    //     ->first();
    //     $logo = DB::table('tbl_web_setting')
    //     ->where('set_id', '1')
    //     ->first();

    //     $user = Admin::get();   

    //     $user1 = DB::table('users')
    //             ->get();  
       
    //     $product_list = DB::table('categories')
    //     ->where('parent','=',0)
    //     ->whereIn('status', [1, 2])
    //     ->get();  


    //     return view('admin.filter-occasion.add',compact("title","admin_email","admin","logo","user","user1","product_list"));
    // }

    public function postfilteradd(Request $request) {
        
        $this->validate(
        $request,
        [
        'event_image' => 'mimes:jpeg,png,jpg|max:1000',
        ],
        [
        'event_image.required' => 'Choose special icon.',
        'event_image.mimes' => 'The image must be a file of type: jpeg,png,jpg,svg,jfif.',
        'event_image.max' => 'Maximum image size should not more than 1 mb',
        ]
        );
    
        $date=date('d-m-Y'); 
        $event_name=$request->event_name;
        $event_image=$request->event_image;
        $product_id=$request->product_id;


        if($request->hasFile('event_image')){
        $image = $request->event_image;
        $fileName = $image->getClientOriginalName();
        $fileName = str_replace(" ", "-", $fileName);
        $image->move('category_filter_img/'.$date.'/', $fileName);
        $filePath_events_img = 'category_filter_img/'.$date.'/'.$fileName;
        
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
        else{
        $filePath_events_img = 'N/A';
        }
    
        $insert= DB::table('tbl_filter_basic')
        ->insertGetId([
        'name'=>$event_name,
        'image'=>$filePath_events_img,
        ]);
       
       if(!empty($product_id)){
       for($i=0;$i<count($product_id);$i++)
       {
         $insert_product= DB::table('tbl_filter_details')
        ->insertGetId([
        'basic_id'=>$insert,    
        'cat_id'=>$product_id[$i],
        'created_at'=>date('Y-m-d H:i:s')]);  
       }
       }
    
    return redirect()->back()->with('success', 'Filter Catregory added successfully');
       
    }
    
    
    
    public function Editfilter(Request $request){
       
        $title = "Edit Special Day";
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
        ->leftJoin('roles','admin.role_id','=','roles.role_id')
        ->where('admin.email',$admin_email)
        ->first();
        $logo = DB::table('tbl_web_setting')
        ->where('set_id', '1')
        ->first();
        $user1 = DB::table('users')->get();
        
        $categories = DB::table('categories')
        ->where('parent','=',0)
        ->whereIn('status', [1,2])
        ->get();    

        $product_list = [];
        foreach($categories as $cat){
            $product_list[] = $cat;
            $subcategories = DB::table('categories')
            ->where('parent','=',$cat->cat_id)
            ->whereIn('status', [1, 2])
            ->get();
            foreach($subcategories as $subcat){
                $subcat->title = '--- '.$subcat->title;
                $product_list[] = $subcat;
            }
        }
    
        
        $basic_id = $request->event_id;

        $details_events=DB::table('tbl_filter_basic')->select('*')->where('id','=',$basic_id)->first(); 
        $details_events_product=DB::table('tbl_filter_details')->select('*')->where('basic_id','=',$basic_id)->get(); 
        
        return view('admin.filter-occasion.edit', compact('product_list','title','admin_email','admin','logo','user1','details_events','details_events_product'));     
    }
   

    // public function Editfilter(Request $request){
       
    //     $title = "Edit Special Day";
    //     $admin_email=Auth::guard('admin')->user()->email;
    //     $admin= DB::table('admin')
    //     ->leftJoin('roles','admin.role_id','=','roles.role_id')
    //     ->where('admin.email',$admin_email)
    //     ->first();
    //     $logo = DB::table('tbl_web_setting')
    //     ->where('set_id', '1')
    //     ->first();
    //     $user1 = DB::table('users')->get();
        
    //     $product_list = DB::table('categories')
    //     ->where('parent','=',0)
    //     ->whereIn('status', [1,2])
    //     ->get();    
        
    //     $basic_id = $request->event_id;

    //     $details_events=DB::table('tbl_filter_basic')->select('*')->where('id','=',$basic_id)->first(); 
    //     $details_events_product=DB::table('tbl_filter_details')->select('*')->where('basic_id','=',$basic_id)->get(); 
        
    //     return view('admin.filter-occasion.edit', compact('product_list','title','admin_email','admin','logo','user1','details_events','details_events_product'));     
    // }
   
    public function Updatefilter(Request $request){
        
        $date=date('d-m-Y'); 
        $event_name=$request->event_name;
        $event_image=$request->event_image;
        $product_id=$request->product_id;
        $event_id=$request->event_id;
        $status=$request->status;

        if($request->hasFile('event_image')){
        $this->validate(
        $request,
        [
        
        'event_image' => 'required|mimes:jpeg,png,jpg|max:2000',
        ],
        [
        'event_image.required' => 'Choose special icon.',
        'event_image.mimes' => 'The image must be a file of type: jpeg,png,jpg,svg,jfif.',
        'event_image.max' => 'Maximum image size should not more than 1 mb',
        ]
        );
        
        $image = $request->event_image;
        $fileName = $image->getClientOriginalName();
        $fileName = str_replace(" ", "-", $fileName);
        $image->move('category_filter_img/'.$date.'/', $fileName);
        $filePath_events_img = 'category_filter_img/'.$date.'/'.$fileName;
        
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
        
        DB::table('tbl_filter_basic')
        ->where('id', $event_id)
        ->update(['image'=>$filePath_events_img]);
        }
        

        
        DB::table('tbl_filter_basic')
        ->where('id', $event_id)
        ->update([
        'name'=>$event_name,
        'status'=>$status,
        ]);
        
        $deleteold = DB::table('tbl_filter_details')->where('basic_id', $event_id)->delete();
        if(!empty($product_id)){
        for($i=0;$i<count($product_id);$i++)
        {
        $insert_product= DB::table('tbl_filter_details')
        ->insertGetId([
        'basic_id'=>$event_id,    
        'cat_id'=>$product_id[$i],
        'created_at'=>date('Y-m-d H:i:s')]);  
        }
        }

        return redirect()->back()->with('success', 'Filter Catregory updated successfully');
    }
    
  
}
