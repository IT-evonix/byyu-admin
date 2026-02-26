<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use App\Models\Admin;
use App\Models\Reward;
use Auth;

class RewardController extends Controller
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
    
    public function RewardList(Request $request)
    {
         $title = "Reward Point List";
          $admin_email=Auth::guard('admin')->user()->email;
    	  $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        
        /*$reward = DB::table('reward_points')
                ->get();*/

         $query = DB::table('rewards');
     
        if ($request->filled('search_name')) {
            $search_name = $request->input('search_name');
            $query->where('reward_name', '=', $search_name);
        }
        if ($request->filled('search_expirydays')) {
            $search_expirydays = $request->input('search_expirydays');
            $query->where('expiry_days', '=', $search_expirydays);
        }
        if ($request->filled('search_amount')) {
            $search_amount = $request->input('search_amount');
            $query->where('reward_amount', '=', $search_amount);
        }
        if ($request->filled('search_expirydate')) {
            $search_expirydate = $request->input('search_expirydate');
            $query->where('expiry_date', '=', $search_expirydate);
        }
        if ($request->filled('search_giftcode')) {
            $search_giftcode = $request->input('search_giftcode');
            $query->where('coupon_code', '=', $search_giftcode);
        }


        $data_rewards = $query->paginate(10);  
        if ($request->Export == "Export All") {
            $getages = DB::table('rewards')->get();
            // Generate CSV content
            $contents = "SR.NO,NAME,EXPIRY DAYS,AMOUNT,EXPIRY DATE, GIFT CODE\n";
            $i = 1;
            foreach ($getages as $ages) {
                $contents .= $i . ",";
                $contents .= $ages->reward_name . ",";
                $contents .= $ages->expiry_days . ",";
                $contents .= $ages->reward_amount . ",";
                $contents .= $ages->expiry_date . ",";
                $contents .= $ages->coupon_code . "\n";
                $i++;
            }
            $contents = strip_tags($contents);
            header("Content-Disposition: attachment; filename=REWARDLIST" . date('d-m-Y') . ".csv");
            print $contents;
            exit;
        }      
        return view('admin.reward.list', compact('title','admin','logo','data_rewards'));          
    }
    public function reward(Request $request)
    {
        $title = "Add Reward Point";
          $admin_email=Auth::guard('admin')->user()->email;
    	$admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        
         $reward = DB::table('reward_points')
                ->get();
         $user = DB::table('users')
                ->where('user_phone','!=',NULL)
                ->where('email','!=',NULL)
                ->get();            
        return view('admin.reward.rewardadd', compact('title','reward','admin','logo','user'));          
    }

    public function rewardadd(Request $request)
    {  
        

        $count = $request->auto_count;

        $request->validate([
       'image' => 'required|mimes:jpeg,png,jpg|max:1000|dimensions:width=520,height=180',
        ],[
            'image.required' => 'Choose gift voucher image.',
            'image.dimensions' => 'Image width and height should be 520 x 180',
            'image.mimes' => 'The image must be a file of type: jpeg,png,jpg,svg,jfif.',
            'image.max' => 'Maximum image size should not more than 1 mb',  
            ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $image_name = $image->getClientOriginalName();
            $image->move('reward_img/image', $image_name);
            $profile = "reward_img/image/" . $image_name;
        }

        for ($i = 0; $i < $count; $i++) {

            $reward_data = new Reward();
            $reward_data->user_id = $request->user_id;
            $reward_data->reward_name = $request->reward_name;
            $expiryDate = \Carbon\Carbon::parse($request->expiry_date)->timezone(config('app.timezone'))->format('Y-m-d');

            $expiry_days =$this->dateDiffInDays($expiryDate);
            $reward_data->expiry_days = $expiry_days;
            // $reward_data->expiry_date = $expiryDate;
            $reward_data->reward_description = $request->reward_description;
            $reward_data->reward_amount = $request->reward_amount;

        // Generate a unique total_genarte_count for each iteration
            $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
            $charactersLength = strlen($characters);
            $coupon_code = '';
            for ($j = 0; $j < 16; $j++) {
                $coupon_code .= $characters[rand(0, $charactersLength - 1)];
            }
            $reward_data->coupon_code = $coupon_code;

        // Use the image path generated outside the loop
            $reward_data->image = $profile;
            $reward_data->save();
        }
        
       return redirect()->back()->with('success', 'Reward added successfully');
        
    }
    
    function dateDiffInDays($date) { 
        
        // $to_date = time(); // Current date and time in Unix timestamp format
        // $from_date = strtotime($date); // Convert the specified date string to a Unix timestamp
        // $day_diff = $from_date -$to_date; // Calculate the difference in seconds between the two timestamps
        // return floor($day_diff/(60*60*24)); 
        $to_date = strtotime(date('Y-m-d'));        // today at 00:00
        $from_date = strtotime(date('Y-m-d', strtotime($date))); // target at 00:00
        
        $day_diff = $from_date - $to_date;
        return floor($day_diff / (60 * 60 * 24));
    } 

    public function rewardedit(Request $request){
        $title = "Home";
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
        $logo = DB::table('tbl_web_setting')
        ->where('set_id', '1')
        ->first();
        
        $user = DB::table('users')
        ->where('user_phone','!=',NULL)
        ->where('email','!=',NULL)
        ->get(); 
        
        $reward_id = $request->reward_id;

      /*  $reward = DB::table('rewards')
                ->where('reward_id',$reward_id)           
                ->first();*/
        $reward = Reward::where('reward_id',$reward_id)->with('user')->first();
        
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }
        else{
            $url_aws=url('/').'/';
        }
     
        return view('admin.reward.rewardedit', compact('title','reward','admin','logo','user','url_aws'));    
    }

    public function updatereward(Request $request)
    {
        $reward_id = $request->reward_id;
        $reward = Reward::find($reward_id);

        if ($request->hasFile('image')) {
            
            $request->validate([
                'image' => 'required|mimes:jpeg,png,jpg|max:1000|dimensions:width=520,height=180',
            ],[
                'image.required' => 'Choose gift voucher image.',
                'image.dimensions' => 'Image width and height should be 520 x 180',
                'image.mimes' => 'The image must be a file of type: jpeg,png,jpg,svg,jfif.',
                'image.max' => 'Maximum image size should not more than 1 mb',  
            ]);
            
            $image = $request->file('image');
            $image_name = $image->getClientOriginalName();
            $image->move(public_path('/reward_img/image'), $image_name);
            $profile = "/reward_img/image/" . $image_name;
            $reward->image = $profile;
        }

    // Update the other attributes
        // $reward_data->user_id = $request->user_id;
        $reward->reward_name = $request->reward_name;
         $expiryDate = \Carbon\Carbon::parse($request->expiry_date)->timezone(config('app.timezone'))->format('Y-m-d');

            $expiry_days =$this->dateDiffInDays($expiryDate);
            $reward_data->expiry_days = $expiry_days;
        // $expiry_days =$this->dateDiffInDays($request->expiry_date);
        $reward->expiry_days = $expiry_days;
        $reward->expiry_date = $expiryDate;
        $reward->expiry_time = $request->expiry_time;
        $reward->reward_description = $request->reward_description;
        $reward->reward_amount = $request->reward_amount;

    // Save the changes to the database
        $reward->save();
        return redirect()->back()->with('success', 'Reward updated successfully');
    }


    
    public function rewarddelete(Request $request)
    {
        $reward_id=$request->reward_id;
        $delete=DB::table('rewards')->where('reward_id', $request->reward_id)->delete();
        if ($delete) {        
            return redirect()->back()->withSuccess(trans('keywords.Deleted Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Nothing to Update'));
        }
    }

}