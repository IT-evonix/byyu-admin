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

class EventOccasionController extends Controller
{
    public function list(Request $request){
       if(request()->is('personalized/*')){
        $title = "Personalized Product List";
        }else{
        $title = "Product List";
        }
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
        ->leftJoin('roles','admin.role_id','=','roles.role_id')
        ->where('admin.email',$admin_email)
        ->first();
    }

    public function eventadd(Request $request){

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
       
        $product_list = DB::table('product')
        ->where('hide','!=',1)
        ->get();  


        return view('admin.event-occasion.add',compact("title","admin_email","admin","logo","user","user1","product_list"));
    }

    public function posteventadd(Request $request) {
        
        $this->validate(
            $request,
            [
                    
                    'event_image' => 'mimes:jpeg,png,jpg,svg,jfif,webp|max:1000|dimensions:width=60,height=60',
                    // 'event_banner_img' => ($request->platform == 'web')? 'required|mimes:jpeg,png,jpg|max:2000|dimensions:width=1900,height=760': 'required|mimes:jpeg,png,jpg|max:2000|dimensions:width=600,height=300',
                ],
            [
                    'event_image.required' => 'Choose special icon.',
                    'event_image.dimensions' => 'Image width and height should be 60 x 60',
                    'event_image.mimes' => 'The image must be a file of type: jpeg,png,jpg,svg,jfif,webp.',
                    'event_image.max' => 'Maximum image size should not more than 1 mb',
                    // 'event_banner_img.required' => 'Choose banner image.',
                    // 'event_banner_img.dimensions' => ($request->platform == 'web')?  'Image width and height should be 1900 x 760':'Image width and height should be 600 x 300',
                    // 'event_banner_img.mimes' => 'The image must be a file of type: jpeg,png,jpg,svg,jfif.',
                    // 'event_banner_img.max' => 'Maximum image size should not more than 2 mb',
                ]
        );
    
        $date=date('d-m-Y'); 
        $event_name=$request->event_name;
        $color_code=$request->color_code;
        $event_image=$request->event_image;
        $event_banner_img=$request->event_banner_img;
        $platform=$request->platform;
        $product_id=$request->product_id;
        $description=$request->description;
        $message=$request->message;
        $sequence=$request->sequence;
        $start_date=$request->start_date;
        $end_date=$request->end_date;
        $meta_title=$request->meta_title;
        $meta_description=$request->meta_description;
         
        
        

        if($request->hasFile('event_image')){
        $image = $request->event_image;
        $fileName = $image->getClientOriginalName();
        $fileName = str_replace(" ", "-", $fileName);
        $image->move('events_img/'.$date.'/', $fileName);
        $filePath_events_img = 'events_img/'.$date.'/'.$fileName;
        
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
        
        if($request->hasFile('event_banner_img')){
        $image = $request->event_banner_img;
        $fileName = $image->getClientOriginalName();
        $fileName = str_replace(" ", "-", $fileName);
        $image->move('events_img/event_banner_img/'.$date.'/', $fileName);
        $filePath_event_banner_img = 'events_img/event_banner_img/'.$date.'/'.$fileName;
        
        $filenameS=$filePath_event_banner_img;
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
        $filePath_event_banner_img = 'N/A';
        }
    
    
        $insert= DB::table('tbl_events')
        ->insertGetId([
        'event_name'=>$event_name,
        'colorcode'=>$color_code,
        'event_image'=>$filePath_events_img,
        'event_banner_img'=>$filePath_event_banner_img,
        'platform'=>$platform,
        'event_description'=>$description,
        'sequence'=>$sequence,
        'start_date'=>$start_date,
        'end_date'=>$end_date,
        'meta_title'=>$meta_title,
        'event_type'=>'occasion',
        'meta_description'=>$meta_description,
        ]);
        
        
       for($i=0;$i<count($message);$i++)
       {
         $insert_message= DB::table('tbl_event_message')
        ->insertGetId([
        'event_id'=>$insert,    
        'message'=>$message[$i],
        'status'=>1,
        'added_by'=>1,
        'added_on'=>date('Y-m-d H:i:s')]);  
       }
       if(!empty($product_id)){
       for($i=0;$i<count($product_id);$i++)
       {
         $insert_product= DB::table('tbl_event_product')
        ->insertGetId([
        'event_id'=>$insert,    
        'product_id'=>$product_id[$i],
        'added_by'=>1,
        'added_on'=>date('Y-m-d H:i:s')]);  
       }
       }
       
       
       
       
    
    return redirect()->back()->with('success', 'Occasion added successfully');
       
    }

    public function Editevent(Request $request){
       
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
        
        $product_list = DB::table('product')
        ->where('hide','!=',1)
        ->get();  
        
        $event_id = $request->event_id;

        $details_events=DB::table('tbl_events')->select('*')->where('id','=',$event_id)->first(); 
        $details_events_message=DB::table('tbl_event_message')->select('*')->where('event_id','=',$event_id)->get(); 
        $details_events_product=DB::table('tbl_event_product')->select('*')->where('event_id','=',$event_id)->get(); 
        
        return view('admin.event-occasion.edit', compact('product_list','title','admin_email','admin','logo','user1','details_events','details_events_message','details_events_product'));     
    }
   
    public function Updateevent(Request $request)
    {
        
        $date=date('d-m-Y'); 
        $event_name=$request->event_name;
        $color_code=$request->color_code;
        $event_image=$request->event_image;
        $event_banner_img=$request->event_banner_img;
        $platform=$request->platform;
        $product_id=$request->product_id;
        $description=$request->description;
        $message=$request->message;
        $event_id=$request->event_id;
        $status=$request->status;
        $sequence=$request->sequence;
        $start_date=$request->start_date;
        $end_date=$request->end_date;
        $meta_title=$request->meta_title;
        $meta_description=$request->meta_description;  

        if($request->hasFile('event_image')){
            $this->validate(
                $request,
                [
                        
                        'event_image' => 'required|mimes:jpeg,png,jpg,svg,jfif,webp|max:2000|dimensions:width=60,height=60',
                    ],
                [
                        'event_image.required' => 'Choose special icon.',
                        'event_image.dimensions' => 'Image width and height should be 60 x 60',
                        'event_image.mimes' => 'The image must be a file of type: jpeg,png,jpg,svg,jfif,webp.',
                        'event_image.max' => 'Maximum image size should not more than 1 mb',
                    ]
            );
            
            $image = $request->event_image;
        $fileName = $image->getClientOriginalName();
        $fileName = str_replace(" ", "-", $fileName);
        $image->move('events_img/'.$date.'/', $fileName);
        $filePath_events_img = 'events_img/'.$date.'/'.$fileName;
        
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
        
         DB::table('tbl_events')
        ->where('id', $event_id)
        ->update(['event_image'=>$filePath_events_img]);
        }
        
        if($request->hasFile('event_banner_img')){
          //  echo $platform;exit;
            $this->validate(
            $request,
            [
                    
                    'event_banner_img' => ($platform == 'web')? 'required|mimes:jpeg,png,jpg,svg,jfif,webp|max:2000|dimensions:width=1900,height=760': 'required|mimes:jpeg,png,jpg,svg,jfif,webp|max:2000|dimensions:width=600,height=300',
                ],
            [
                    'event_banner_img.required' => 'Choose banner image.',
                    'event_banner_img.dimensions' => ($platform == 'web')? 'Image width and height should be 1900 x 760':'Image width and height should be 600 x 300',
                    'event_banner_img.mimes' => 'The image must be a file of type: jpeg,png,jpg,svg,jfif,webp.',
                    'event_banner_img.max' => 'Maximum image size should not more than 2 mb',
                ]
        );
        
        $image = $request->event_banner_img;
        $fileName = $image->getClientOriginalName();
        $fileName = str_replace(" ", "-", $fileName);
        $image->move('events_img/event_banner_img/'.$date.'/', $fileName);
        $filePath_event_banner_img = 'events_img/event_banner_img/'.$date.'/'.$fileName;
        
        $filenameS=$filePath_event_banner_img;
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
        
         DB::table('tbl_events')
        ->where('id', $event_id)
        ->update(['event_banner_img'=>$filePath_event_banner_img]);
        }
        
        
        DB::table('tbl_events')
        ->where('id', $event_id)
        ->update([
        'event_name'=>$event_name,
        'colorcode'=>$color_code,
        'platform'=>$platform,
        'event_description'=>$description,
        'status'=>$status,
        'sequence'=>$sequence,
        'start_date'=>$start_date,
        'end_date'=>$end_date,
        'meta_title'=>$meta_title,
        'event_type'=>'occasion',
        'meta_description'=>$meta_description
        ]);
        
     $deleteold = DB::table('tbl_event_message')->where('event_id', $event_id)->delete();
     $deleteold = DB::table('tbl_event_product')->where('event_id', $event_id)->delete();
      for($i=0;$i<count($message);$i++)
       {
         $insert_message= DB::table('tbl_event_message')
        ->insertGetId([
        'event_id'=>$event_id,    
        'message'=>$message[$i],
        'status'=>1,
        'added_by'=>1,
        'added_on'=>date('Y-m-d H:i:s')]);  
       }
       
       if(!empty($product_id)){
       for($i=0;$i<count($product_id);$i++)
       {
         $insert_product= DB::table('tbl_event_product')
        ->insertGetId([
        'event_id'=>$event_id,    
        'product_id'=>$product_id[$i],
        'added_by'=>1,
        'added_on'=>date('Y-m-d H:i:s')]);  
       }
       }
       
        
        

        return redirect()->back()->with('success', 'Occasion updated successfully');
    }

    public function eventlist(Request $request)
    {
        $title = "Special Days List";
          $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
        
                   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
          $query = DB::table('tbl_events');
          $query->where('event_type','occasion');

          if ($request->filled('search_eventname')) {
            $search_eventname = $request->input('search_eventname');
            $query->where('event_name','like','%'.$search_eventname.'%');
        }
    
        if ($request->filled('search_eventseq')) {
            $search_eventseq = $request->input('search_eventseq');
            $query->where('sequence', '=', $search_eventseq);
        }

        $query->orderBy('id','DESC');
         $events_list = $query->paginate(10);

        // $wallet = Wallet::with('user')->get();       
       /*  $user = DB::table('admin')
                ->get();   
                 */  
                if ($request->Export == "Export All") {
                    $getages = DB::table('tbl_events')->get();
                    // Generate CSV content
                    $contents = "SR.NO,EVENT NAME,EVENT SEQUENCE\n";
                    $i = 1;
                    foreach ($getages as $ages) {
                        $contents .= $i . ",";
                        $contents .= $ages->event_name . ",";
                        $contents .= $ages->sequence . "\n";
                        $i++;
                    }
                    $contents = strip_tags($contents);
                    header("Content-Disposition: attachment; filename=EVENTLIST" . date('d-m-Y') . ".csv");
                    print $contents;
                    exit;
                } 

        return view('admin.event-occasion.list', compact('title','events_list','admin','logo'));          
    }

    public function walletdelete(Request $request)
    {

        $wallet_id=$request->wallet_id;
        $user_amt = Wallet::where('wallet_id',$wallet_id)->with('user')->first();
        $user = Users::find($user_amt->user_id);
        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }
        $user->wallet -= $user_amt->wallet_amount;
        $user->save();
        $user_amt->delete();
        if ($user_amt) {        
            return redirect()->back()->withSuccess(trans('keywords.Deleted Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Nothing to Update'));
        }
    }
    
    
    
    
  public function reviewandratinglist(Request $request)
    {
        $title = "Review & Rating List";
          $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        
                $product_rating_list = DB::table('product_rating')
                ->select('product_rating.*','product.product_name')
                ->join('product_varient','product_varient.varient_id','=','product_rating.varient_id')
                ->join('product','product.product_id','=','product_varient.product_id')
                ->orderBy('product_rating.rate_id','DESC')
                ->get();

        // $wallet = Wallet::with('user')->get();       
       /*  $user = DB::table('admin')
                ->get();    */        
        return view('admin.reviewrating.list', compact('title','product_rating_list','admin','logo'));          
    }
    
    
    public function reviewandratingapproved(Request $request)
    {
        $date=date('d-m-Y'); 
        $rate_id=$request->rate_id;
        DB::table('product_rating')
        ->where('rate_id', $rate_id)
        ->update(['status'=>2]);

        return redirect()->back()->with('success', 'Rating & review approved successfully');
    }
    
     public function reviewandratingrejected(Request $request)
    {
        $date=date('d-m-Y'); 
        $rate_id=$request->rate_id;
        DB::table('product_rating')
        ->where('rate_id', $rate_id)
        ->update(['status'=>3]);

        return redirect()->back()->with('success', 'Rating & review rejected successfully');
    }
    
    public function add2home(Request $request)
    {
    	$id = $request->id;
    	$add = '3';
          
    	$update = DB::table('tbl_events')
    	        ->where('id', $id)
    	        ->update(['status'=>$add]);
    	        
    	 if($update){
            return redirect()->back()->withSuccess('added to homepage');
        }
        else{
            return redirect()->back()->withErrors("Something wents wrong");
        }
    
    }
    
  
   public function delfromhome(Request $request)
    {
    	$id = $request->id;
    	$add = '1';
    	$update = DB::table('tbl_events')
    	       ->where('id', $id)
    	        ->update(['status'=>$add]);
    	        
    	if($update){
            return redirect()->back()->withSuccess('removed from homepage');
        }
        else{
            return redirect()->back()->withErrors("Something wents wrong");
        }        
    }
    
    
  
}
