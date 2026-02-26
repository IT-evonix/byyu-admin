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

class ExclusivePicksController extends Controller
{  
	public function exclusivepickslist(Request $request)
	{
		$title = "Exclusive Picks List";
          $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
        
                   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
          $query = DB::table('Exclusive_Picks');
		$query->orderBy('ep_id','DESC');
        $events_list = $query->paginate(10);
 

        return view('admin.Exclusive-Picks.list', compact('title','events_list','admin','logo'));
	}
	public function add()
	{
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
		 return view('admin.Exclusive-Picks.add',compact("title","admin_email","admin","logo","user","user1"));
	}
	public function postadd(Request $request)
	{
		 $this->validate(
        $request,
         [
        'image_file' => 'mimes:jpeg,png,jpg,svg,jfif,webp|max:2000|dimensions:width=600,height=382',
        ],
        [
        'image_file.required' => 'Choose special icon.',
        'image_file.mimes' => 'The image must be a file of type: jpeg,png,jpg,svg,jfif,webp.',
        'image_file.max' => 'Maximum image size should not more than 1 mb',
        ]
        );
		
		$date=date('d-m-Y'); 
		$image_file=$request->image_file;
		$epurl=$request->url;
		
		if($request->hasFile('image_file')){
        $image = $request->image_file;
        $fileName = $image->getClientOriginalName();
        $fileName = str_replace(" ", "-", $fileName);
        $image->move('exclusive_picks_img/'.$date.'/', $fileName);
        $filePath_events_img = 'exclusive_picks_img/'.$date.'/'.$fileName;
        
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
		
		$insert= DB::table('Exclusive_Picks')
        ->insertGetId([
        'ep_url'=>$epurl,
        'ep_image_path'=>$filePath_events_img,
        ]);
		
		return redirect()->back()->with('success', 'Exclusive Picks added successfully');
	}
	public function Editpicks(Request $request)
	{
		$title = "Edit Exclusive Picks";
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
        ->leftJoin('roles','admin.role_id','=','roles.role_id')
        ->where('admin.email',$admin_email)
        ->first();
        $logo = DB::table('tbl_web_setting')
        ->where('set_id', '1')
        ->first();
        $user1 = DB::table('users')->get();
		
		$picks_id=$request->event_id;
		//echo $request->event_id;die;
		
		$details_events=DB::table('Exclusive_Picks')->select('*')->where('ep_id','=',$picks_id)->first(); 
		return view('admin.Exclusive-Picks.edit', compact('title','admin_email','admin','logo','user1','details_events'));    
	}
	
		public function Update(Request $request)
		{
			$date=date('d-m-Y'); 
			$ep_image=$request->ep_image;
			$ep_url=$request->ep_url;
			$ep_status=$request->ep_status;
			$picks_id=$request->picks_id;
			
			if($request->hasFile('ep_image')){
				$this->validate(
				$request,
				[

				'ep_image' => 'required|mimes:jpeg,png,jpg,svg,jfif,webp|max:2000|dimensions:width=600,height=382',
			],
			[
				'ep_image.required' => 'Choose Exclusive Pick Image.',
				'ep_image.dimensions' => 'Image width and height should be 600 x 382',
				'ep_image.mimes' => 'The image must be a file of type: jpeg,png,jpg,svg,jfif,webp.',
				'ep_image.max' => 'Maximum image size should not more than 1 mb',
				]
				);
				$image = $request->ep_image;
				$fileName = $image->getClientOriginalName();
				$fileName = str_replace(" ", "-", $fileName);
				$image->move('exclusive_picks_img/'.$date.'/', $fileName);
				$filePath_events_img = 'exclusive_picks_img/'.$date.'/'.$fileName;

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

				
				DB::table('Exclusive_Picks')
				->where('ep_id', $picks_id)
				->update(['ep_image_path'=>$filePath_events_img]);
        }
		 DB::table('Exclusive_Picks')
        ->where('ep_id', $picks_id)
        ->update([
        'ep_url'=>$ep_url,
        'ep_status'=>$ep_status,
        ]);
        return redirect()->back()->with('success', 'Exclusive Picks updated successfully');
        
		}
	
		
}
