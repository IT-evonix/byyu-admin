<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use App\Models\Admin;
use Auth;
use Hash;
use App\Traits\SendInapp;
use App\Traits\SendSms;
use GuzzleHttp\Client;
use Illuminate\Support\Str;

class UserController extends Controller
{
    // added by swapnil
    use SendInapp;
    use SendSms;
    
    public function list(Request $request)
    {
        //dd(123);
        $title = "App User List";
        $admin_email=Auth::guard('admin')->user()->email;
    	$admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
         $per_page = $request->per_page;

         if(!empty($per_page)){
            $users = DB::table('users')
                   ->LeftJoin('city','users.user_city','=','city.city_id')
                   ->LeftJoin('society','users.user_area','=','society.society_id')
                   ->where('users.email','!=', NULL)
                //   ->where('users.user_phone','!=', NULL)
                   ->orderBy('users.reg_date','desc')
                    ->paginate($per_page);
                    
        }else{
            $users = DB::table('users')
            ->LeftJoin('city','users.user_city','=','city.city_id')
            ->LeftJoin('society','users.user_area','=','society.society_id')
            ->where('users.email','!=', NULL)
            // ->where('users.user_phone','!=', NULL)
            ->orderBy('users.reg_date','desc')
             ->paginate(10);
             
        }
          
        
        // export csv       
        if($request->Export == "Export All"){
            $users = DB::table('users')
                   ->LeftJoin('city','users.user_city','=','city.city_id')
                   ->LeftJoin('society','users.user_area','=','society.society_id')
                   ->where('users.email','!=', NULL)
                //   ->where('users.user_phone','!=', NULL)
                   ->orderBy('users.reg_date','desc')
                    ->get();
                    
              
            $contents = "SR.NO,USER NAME,USER PHONE,USER EMAIL,REGISTRATION DATE,IS VERIFIED, ACTIVATE / BLOCK,ADDRESS \n";
            
            $i = 1;
        
            foreach($users as $key){
                $haddress= DB::table('address')
                   ->where('user_id',$key->id)
                   ->where('type','LIKE','%'.'Home'.'%')
                    ->first();
                if($haddress){
                     //$fulladdress = @$haddress->building_villa.' '.@$haddress->street.' '.@$haddress->house_no.' '.@$haddress->society.' '.@$haddress->landmark.' '.@$haddress->pincode;
                     $fulladdress = @$haddress->building_villa.' '.@$haddress->street.' '.@$haddress->society;
                 
                }else{
                    $fulladdress = '';
                }
                
                $country_code = "";
                if(!empty($key->country_code)){
                    if(str_contains($key->country_code, '+')){
                        $country_code = $key->country_code;
                    }else{
                        $country_code = "+".$key->country_code;
                    }
                }
                
                $contents .= $i  . ",";
                $contents .= $key->name . ",";
                $contents .= $country_code ." ".$key->user_phone. ",";
                $contents .= $key->email . ",";
                $contents .= $key->reg_date . ",";
                $contents .= $key->is_verified . ",";
                $contents .= $key->activate_deactivate_status . ",";
                $contents .= $fulladdress . "\n";
                $i++;
            }
        
            $contents = strip_tags($contents);
            header("Content-Disposition: attachment; filename=User Data".date('d-m-Y').".csv");
            print $contents;
        }

        if($request->Export != "Export All"){
    	    return view('admin.user.list', compact('title',"admin", "logo","users","per_page"));
        }
        
        
    }
    
  public function mem_list(Request $request)
    {
        $title = "App User List";
        $user_id = $request->id;
        $admin_email=Auth::guard('admin')->user()->email;
    	$admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
                
        $userr= DB::table('users')
                   ->where('id',$user_id)
                    ->first();  
        $address= DB::table('address')
                   ->where('user_id',$user_id)
                    ->get();                   
           $users = DB::table('membership_bought')
                   ->join('users','membership_bought.user_id','=','users.id')
                   ->join('membership_plan','membership_bought.mem_id','=','membership_plan.plan_id')
                   ->select('membership_bought.*','users.name','users.user_phone','membership_plan.plan_name')
                   ->orderBy('membership_bought.buy_id','desc')
                   ->where('membership_bought.user_id',$user_id)
                    ->get();
         $ord =DB::table('orders')
              ->join('store','orders.store_id','=','store.id')
             ->join('users', 'orders.user_id', '=','users.id')
             ->join('address', 'orders.address_id', '=','address.address_id')
             ->orderBy('orders.delivery_date','DESC')
             ->where('orders.user_id',$user_id)
             ->paginate(10);
             
         $details  =   DB::table('orders')
                        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                    //   ->where('store_orders.store_approval',1)
                       ->get();
                       
        $details_sub=DB::table('orders')
        ->select('*')
        ->join('subscription_order','orders.cart_id','=','subscription_order.cart_id')
        ->where('orders.is_subscription','=',1)
        ->where('subscription_order.user_id',$user_id)
        ->where(function ($query) {
        $query->where('orders.order_status','=','Cancelled')
        ->orWhere('orders.order_status','=','cancelled');
        })
        ->get();               
                       
                       
    	return view('admin.user.mem', compact('title',"admin", "logo","users","ord","details","userr","address","details_sub"));
    }
    
     public function ed_user(Request $request)
    {
        $ipAddress = $request->ip();
        
        $client = new Client();
        $response = $client->get("http://ip-api.com/json/{$ipAddress}");
        if($response->getStatusCode() == 200){
          $data_ss = json_decode($response->getBody());
        //   print_r($data_ss);exit;
          $country_code = $data_ss->countryCode;
        }else{
          $country_code="";   
        }
        $title = "App User Edit";
        $id = $request->id;
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
                
        $city= DB::table('city')
            ->join('society','city.city_id','=','society.city_id')
                  ->get();
         $society = DB::table('society')
                           ->get();
           $user = DB::table('users')
                   ->where('id', $id)
                   ->orderBy('reg_date','desc')
                    ->first();
        $countrycode =DB::table('country_code')->orderBy('country_code', 'asc')
              ->get();      
              
        $prefixcode =DB::table('tbl_prefix_code')
              ->get();
        
    	return view('admin.user.edit', compact('title',"admin", "logo","user","city", "society","countrycode","prefixcode","country_code"));
    }
    
    
     public function up_user(Request $request)
    {
          $id = $request->id;
        $name = $request->name;
        $email = $request->email;
        //$phone= $request->phone;
        $phone =$request->prefix_code."".$request->phone;
        $country_code = $request->country_code;
        $prefix_code = $request->prefix_code;
        // $city = $request->city;
        // $society = $request->society;
        $wallet = $request->wallet;
        $reward = $request->reward;
        $password1 = $request->password;
        $activate_deactivate_status = $request->activate_deactivate_status;
        $date=date('d-m-Y');
      
         
        $this->validate(
            $request,
                [
                    
                    'name' => 'required',
                    'email'=>'required',
                    'phone'=>'required',
                    // 'city'=>'required',
                    // 'society'=>'required',
                    'wallet'=>'required',
                    'reward'=>'required'
                ],
                [
                    'name.required'=> 'Enter user name.',
                    'email.required'=> 'Enter user email.',
                    'phone.required'=> 'Enter user phone.',
                    // 'city.required'=> 'Enter user city.',
                    // 'society.required'=> 'Enter user society.',
                    'wallet.required'=> 'Enter user wallet.',
                    'reward.required'=> 'Enter user reward.'
                ]
        );

$user =  DB::table('users')
       ->where('id', $id)
       ->first();
       
       if($password1 != NULL){
           $password =bcrypt($password1);
       }else{
           $password =$user->password;
       }

        $insertuser = DB::table('users')
                       ->where('id', $id)
                            ->update([
                                'name'=>$name,
                                'email'=>$email,
                                'password'=>$password,
                                'user_phone'=>$phone,
                                // 'user_city'=>$city,
                                // 'user_area'=>$society,
                                'wallet'=>$wallet,
                                'rewards'=>$reward,
                                'prefix_code'=>$prefix_code,
                                'country_code'=>$country_code,
                                'activate_deactivate_status'=>$activate_deactivate_status
                            ]);


       
        if($insertuser){
            
            
            return redirect()->back()->withSuccess(trans('keywords.Updated Successfully'));
        }
        else{
            return redirect()->back()->withErrors(trans('keywords.Already Updated'));
        }
       
    }
    
    public function daywise(Request $request)
    {
        
         $sel_date = $request->sel_date;
         $date = $request->sel_date; 
         $to_date = $request->to_date;
         $user_name = $request->searchuser_name;
         $next_date = date('Y-m-d', strtotime($date));
         $next_date2 = date('Y-m-d', strtotime($to_date));
         $per_page = $request->per_page;
        //  if($next_date > $next_date2){
        //       return redirect(route('userlist'))->withErrors(trans('From Date should be less than To Date'));  
        //  }
         if($next_date == '1970-01-01'){
              $title = "App User List";
         }else{
              $title = " User Registrations on ".$next_date." - ".$next_date2;
         }
         
        $admin_email=Auth::guard('admin')->user()->email;
    	$admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
           // dd($user_name);
            if($user_name != 'null' && $next_date == '1970-01-01'){
                // echo "if";
                $query = DB::table('users')
                  ->LeftJoin('city','users.user_city','=','city.city_id')
                   ->LeftJoin('society','users.user_area','=','society.society_id')
                   ->where('users.email','!=', NULL)
                   ->where('users.user_phone','!=', NULL);
                    
                    $query->where('users.name','like','%'.$user_name.'%')
                    ->orWhere('users.email','like','%'.$user_name.'%')
                    ->orWhere('users.user_phone','like','%'.$user_name.'%');
        
                // \DB::enableQueryLog();
                $users = $query->paginate($per_page);
                // dd(\DB::getQueryLog());
            }elseif($user_name != 'null' && $next_date != '1970-01-01'){
                // echo "else if";
                $query = DB::table('users')
                      ->LeftJoin('city','users.user_city','=','city.city_id')
                       ->LeftJoin('society','users.user_area','=','society.society_id')
                       ->where('users.email','!=', NULL)
                       ->where('users.user_phone','!=', NULL)
                       ->where('reg_date','>=', $next_date)
                       ->where('reg_date','<=', $next_date2);
                
                $query->where('users.name','like','%'.$user_name.'%')
                        ->orWhere('users.email','like','%'.$user_name.'%')
                        ->orWhere('users.user_phone','like','%'.$user_name.'%');
                         
                $users = $query->paginate($per_page);
            }else{
                 $users = DB::table('users')
                  ->LeftJoin('city','users.user_city','=','city.city_id')
                  ->LeftJoin('society','users.user_area','=','society.society_id')
                   ->where('users.email','!=', NULL)
                   ->where('users.user_phone','!=', NULL)
                   ->where('reg_date','>=', $next_date)
                   ->where('reg_date','<=', $next_date2)
                    ->paginate($per_page);
            }
 if($request->Export == "Export All"){
            if($user_name != 'null' && $next_date == '1970-01-01'){
                 $users = DB::table('users')
                  ->LeftJoin('city','users.user_city','=','city.city_id')
                   ->LeftJoin('society','users.user_area','=','society.society_id')
                   ->where('users.email','!=', NULL)
                   ->where('users.user_phone','!=', NULL)
                   ->where('name','like','%'.$user_name.'%')
                    ->paginate($per_page);
            }elseif($user_name != 'null' && $next_date != '1970-01-01'){
                
            $users = DB::table('users')
                  ->LeftJoin('city','users.user_city','=','city.city_id')
                   ->LeftJoin('society','users.user_area','=','society.society_id')
                   ->where('users.email','!=', NULL)
                   ->where('users.user_phone','!=', NULL)
                   ->where('reg_date','>=', $next_date)
                   ->where('reg_date','<=', $next_date2)
                   ->where('name','like','%'.$user_name.'%')
                    ->paginate($per_page);
            }else{
                 $users = DB::table('users')
                  ->LeftJoin('city','users.user_city','=','city.city_id')
                   ->LeftJoin('society','users.user_area','=','society.society_id')
                   ->where('users.email','!=', NULL)
                   ->where('users.user_phone','!=', NULL)
                   ->where('reg_date','>=', $next_date)
                   ->where('reg_date','<=', $next_date2)
                    ->paginate($per_page);
            }
            $contents = "#,USER NAME,USER PHONE,USER EMAIL,REGISTRATION DATE,IS VERIFIED, ACTIVATE / BLOCK,ACTIONS,DETAILS \n";
            
            $i = 1;
            
            
            foreach($users as $key){
                $country_code = "";
                if(!empty($key->country_code)){
                    if(str_contains($key->country_code, '+')){
                        $country_code = $key->country_code;
                    }else{
                        $country_code = "+".$key->country_code;
                    }
                }
                $contents .= $i . ",";
                $contents .= $key->name . ",";
                $contents .= $country_code ." ".$key->user_phone. ",";
                $contents .= $key->email . ",";
                $contents .= $key->reg_date . ",";
                $contents .= $key->activate_deactivate_status . ",";
                $contents .= ",";
                $contents .= ",";
                $contents .= "Details" . "\n";
                $i++;
            }
        
            $contents = strip_tags($contents);
            header("Content-Disposition: attachment; filename=User Data".date('d-m-Y').".csv");
            print $contents;
        }
        if($request->Export != "Export All"){
    	    return view('admin.user.daywiselist', compact('title',"admin", "logo","users","sel_date","to_date","user_name",'per_page'));
        }            


    }
    
     public function block(Request $request)
    {
        
        $user_id = $request->id;
         $users = DB::table('users')
                ->where('id',$user_id)
                ->update(['block'=>1]);
    if($users){   
    return redirect()->back()->withSuccess(trans('keywords.User Blocked Successfully'));
    }
    else{
      return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));   
    }
    }
    
     public function unblock(Request $request)
    {
        
        $user_id = $request->id;
         $users = DB::table('users')
                ->where('id',$user_id)
                ->update(['block'=>2]);
                
     if($users){   
    return redirect()->back()->withSuccess(trans('keywords.User Unblocked Successfully'));
    }
    else{
      return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));   
    }
    }
    
     public function del_user(Request $request)
    {
        
        $user_id = $request->id;
         $users = DB::table('users')
                ->where('id',$user_id)
                ->delete();
                
     if($users){  
         $address = DB::table('address')
                  ->where('user_id',$user_id)
                ->delete();
         $orders = DB::table('orders')
                 ->where('user_id',$user_id)
                 ->delete();
         
    return redirect()->back()->withSuccess(trans('keywords.Deleted Successfully'));
    }
    else{
      return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));   
    }
    }
    
    
    
    
     public function ordersuccessfullstore() {
         
         
         $cart_id="VFEV83a5";
         $price2="261.76";
         $store_order_id=6;
         $delivery_date="";
         $time_slot="";
         $store_phone="";
        $countrycode =DB::table('country_code')
                     ->first();
		$currency = DB::table('currency')
                  ->first();
       /* $st = DB::table('store_orders')
               ->where('order_cart_id',$cart_id)
               ->where('store_approval',1)
               ->sum('qty');
        $stv= $st." products";  
        
        
        $store_p =DB::table('store_orders')
        ->select('store_orders.product_name', 'store_orders.store_order_id', 'store_orders.quantity', 'store_orders.unit', 'store_orders.qty', 'store_orders.repeat_orders', 'subscription_order.delivery_date', 'subscription_order.time_slot')
        ->join('subscription_order','store_orders.store_order_id','=','subscription_order.store_order_id')
        ->where('order_cart_id','=',$cart_id)
        ->groupBy('subscription_order.store_order_id')
        ->orderBy('subscription_order.id','asc')
        ->get();
        
        $stv='';
        $i=1;
        foreach($store_p as $storess)
        {
            $repeat_orderss=explode(",",trim($storess->repeat_orders));
            $daysss=array();
            for($j=0;$j<count($repeat_orderss);$j++){
            $days_name=trim($repeat_orderss[$j]);
            if($days_name == 'mon')
            {
                $dayss="Monday";
            }
            
            if($days_name == 'tue')
            {
                $dayss="Tuesday";
            }
            
            if($days_name == 'wed')
            {
                $dayss="Wednesday";
            }
            
            if($days_name == 'thu')
            {
                $dayss="Thursday";
            }
            
            if($days_name == 'fri')
            {
                $dayss="Friday";
            }
            
            if($days_name == 'sat')
            {
                $dayss="Saturday";
            }
            
            if($days_name == 'sun')
            {
                $dayss="Sunday";
            }
            $daysss[]=$dayss;
            }//for closed
             $dayssss=implode(' & ', $daysss);
            $stv.=$storess->product_name."( ".$storess->quantity." ".$storess->unit." ) product to be delivered on ".$dayssss." ".$storess->time_slot;
            if(count($store_p) != $i)
            {
            $stv.=", ";
            }  
            $i++;
        }
        $delivery_date1 = date('d-m-Y',strtotime($delivery_date));             
        $getInvitationMsg ="You got a new Subscription id #".$cart_id." contains of: " .$stv;
        
        */
        $dboy_name="G111";
        $subsciption_id=1;
        $store_p =DB::table('store_orders')
        ->select('store_orders.product_name', 'store_orders.store_order_id', 'store_orders.quantity', 'store_orders.unit', 'store_orders.qty', 'store_orders.repeat_orders', 'subscription_order.delivery_date', 'subscription_order.time_slot')
        ->join('subscription_order','store_orders.store_order_id','=','subscription_order.store_order_id')
        ->where('order_cart_id','=',$cart_id)
        ->where('store_orders.store_order_id','=',$store_order_id)
        ->where('subscription_order.id',$subsciption_id)
        ->groupBy('subscription_order.store_order_id')
        ->orderBy('subscription_order.id','asc')
        ->first();
        $delivery_date1 = date('l',strtotime($store_p->delivery_date));
        $stv=$store_p->product_name."( ".$store_p->quantity." ".$store_p->unit." ) product to be delivered on ".$delivery_date1." ".$store_p->time_slot." ".$dboy_name." will delivered the Order.";  

        $getInvitationMsg = "Order ID #".$cart_id." is Delivered Successfully from Store " .$stv;

     }


     public function user_analytics_list(Request $request)
    {
        $title = "User subscription Analytics ";
        $admin_email=Auth::guard('admin')->user()->email;
    	$admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $user_sub_analytics = DB::select("SELECT users.id,users.name,users.user_phone,users.email,users.reg_date, 
                    (CASE    
                        when exists(SELECT subscription_order.id from subscription_order where subscription_order.user_id = users.id) then 'Subscriber' 
                        ELSE 'Non Subscriber' 
                        End ) as is_subscribe,
                    (CASE
                        when exists(SELECT (delivery_date) as totalpending FROM subscription_order where DATE(delivery_date) >= CURDATE() and subscription_order.user_id = users.id) 
                        then 'Active' 
                        ELSE 'Inactive' 
                        End ) as is_subscribe_active_inactive 
                    from users");
         
    	return view('admin.user.user_analytics_list', compact('title',"admin", "logo",'user_sub_analytics'));
    }
    

    public function beforeDeliveryNotification()
    {
        $beforeLastOrderDate = '';
       
        $users = DB::table('subscription_order')
        ->where('subscription_order.delivery_date', '>', date('Y-m-d'))
        ->where('subscription_order.order_status', '=','Pending')
        ->orderBy('subscription_order.delivery_date', 'DESC')
        ->groupBy('subscription_order.user_id')
        ->get();
        
        // print_r($users);

        foreach($users as $user){
            
            $userId = $user->user_id;
            $userPhoneNo = DB::table('users')
                            ->where('id', $userId) 
                            ->select('user_phone')
                            ->first();
            $userPhone = $userPhoneNo->user_phone;            
            $deliveryOrderData = DB::table('subscription_order')
                            ->where('user_id','=' ,$userId)
                            ->where('delivery_date', '>', date('Y-m-d'))
                            ->orderBy('delivery_date', 'DESC')
                            ->first();
            
            $orderId = $deliveryOrderData->cart_id;
            $lastOrderDate = $deliveryOrderData->delivery_date;
            $notification_send_end = $deliveryOrderData->notification_send_end;
            $idss=$deliveryOrderData->id;
            $beforeLastOrderDate = date('Y-m-d', strtotime($lastOrderDate.' - 1 day'));
            $todayDate = date('Y-m-d');
            if($todayDate == $beforeLastOrderDate){
                if($notification_send_end == '1'){
                $this->beforeDateDeliveryNotification($lastOrderDate, $userId, $orderId,$idss); 
                $this->beforeDateDeliverySMS($lastOrderDate, $userId, $orderId, $userPhone); 
                }
            }
            
        }

    }
        
    
    
    // After 24 hours send notification 
    
    public function aftercart24Notification()
    {
       
        $orders_incart = DB::table('store_orders')
        ->where('incart_noti','1')
        ->where('order_cart_id','incart')
        ->groupBy('store_approval')
        ->orderBy('store_order_id','ASC')
        ->get(); 
        
        foreach($orders_incart as $ordersincart){
            
        $store_order_id=$ordersincart->store_order_id;    
        $order_date=$ordersincart->order_date;
        $userid=$ordersincart->store_approval;
        $current_date=date('Y-m-d H:i:s');
        
            // Declare and define two dates
            $date1 = strtotime($order_date);
            $date2 = strtotime($current_date);
            
            // Formulate the Difference between two dates
            $diff = abs($date2 - $date1);
            
            // To get the year divide the resultant date into
            // total seconds in a year (365*60*60*24)
            $years = floor($diff / (365*60*60*24));
            
            // To get the month, subtract it with years and
            // divide the resultant date into
            // total seconds in a month (30*60*60*24)
            $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
            
            // To get the day, subtract it with years and
            // months and divide the resultant date into
            // total seconds in a days (60*60*24)
            $days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
            
            // To get the hour, subtract it with years,
            // months & seconds and divide the resultant
            // date into total seconds in a hours (60*60)
            $hours = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24) / (60*60));
            
            // To get the minutes, subtract it with years,
            // months, seconds and hours and divide the
            // resultant date into total seconds i.e. 60
            $minutes = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60)/ 60);
            
            // To get the minutes, subtract it with years,
            // months, seconds, hours and minutes
            $seconds = floor(($diff - $years * 365*60*60*24  - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60 - $minutes*60));
            // Print the result
            
            // if($days > 0)
            // {
            //  $this->forgotOrderNotification($userid,$store_order_id);   
            // }
            
            if ($minutes >= 30) {
            $this->forgotOrderNotification($userid, $store_order_id);
            //kauhsla
             $user_details = DB::table('users')
                ->where('id', $userid)
                ->select('user_phone', 'name', 'country_code')
                ->first();
            
            if ($user_details && !empty($user_details->user_phone)) {
                try {
                    $this->abandonedCartWhatsApp($user_details->user_phone, $user_details->name);
                } catch (\Exception $e) {
                    \Log::error('Error sending abandoned cart WhatsApp: ' . $e->getMessage(), [
                        'user_id' => $userid,
                        'phone' => $user_details->user_phone ?? 'N/A'
                    ]);
                }
            }
            }

        }
        
    }
       /**
     * Product Followup Reminder Notification
     * Send WhatsApp reminder to users who viewed products but didn't purchase
     * This can be called manually or scheduled via cron
     * 
     * Usage examples:
     * - Manual: /admin/productFollowupReminder?user_id=123&product_id=456
     * - Scheduled: Add to Kernel.php schedule
     */
    // public function productFollowupReminder(Request $request)
    // {
    //     // Get parameters from request body (supports both JSON and form-data)
    //     $user_id = $request->input('user_id');
    //     $product_id = $request->input('product_id');
        
    //     // If called via request, use provided parameters
    //     if ($user_id && $product_id) {
            
    //         $user_details = DB::table('users')
    //             ->where('id', $user_id)
    //             ->select('user_phone', 'name')
    //             ->first();
            
    //         if (!$user_details || empty($user_details->user_phone)) {
    //             return response()->json(['status' => 0, 'message' => 'User not found or phone number missing']);
    //         }
            
    //         // Get product details
    //         $product = DB::table('product')
    //             ->where('product_id', $product_id)
    //             ->select('product_name')
    //             ->first();
            
    //         if (!$product) {
    //             return response()->json(['status' => 0, 'message' => 'Product not found']);
    //         }
            
    //         // Generate product slug from product name
    //         $product_slug = Str::slug($product->product_name) . '-' . $product_id;
            
    //         try {
    //             $result = $this->productFollowupReminderWhatsApp(
    //                 $user_details->user_phone,
    //                 $user_details->name,
    //                 $product->product_name,
    //                 $product_slug
    //             );
                
    //             if ($result) {
    //                 return response()->json(['status' => 1, 'message' => 'Product followup WhatsApp sent successfully']);
    //             } else {
    //                 return response()->json(['status' => 0, 'message' => 'Failed to send WhatsApp']);
    //             }
    //         } catch (\Exception $e) {
    //             \Log::error('Error sending product followup WhatsApp: ' . $e->getMessage());
    //             return response()->json(['status' => 0, 'message' => 'Error: ' . $e->getMessage()]);
    //         }
    //     }
        
    //     // If called without parameters, return error
    //     return response()->json([
    //         'status' => 0, 
    //         'message' => 'Please provide user_id and product_id in request body'
    //     ], 400);
    // }
    
    public function productFollowupReminder(Request $request)
    {
        // Get parameters from request body (supports both JSON and form-data)
        $user_id = $request->input('user_id');
        $product_id = $request->input('product_id');
        
        // If called without parameters (cron/automatic mode), find users automatically
        if (!$user_id || !$product_id) {
            try {
                // Find users who added products to wishlist but didn't purchase within 24-48 hours
                $wishlistItems = DB::table('wishlist')
                    ->where('incart_noti', '1')
                    ->where('created_at', '<=', now()->subHours(24))
                    ->where('created_at', '>=', now()->subHours(48))
                    ->get();
                
                $sentCount = 0;
                $failedCount = 0;
                
                foreach ($wishlistItems as $wishlistItem) {
                    $wishlist_user_id = $wishlistItem->user_id;
                    $wishlist_product_id = $wishlistItem->product_id ?? null;
                    
                    if (!$wishlist_product_id) {
                        continue;
                    }
                    
                    // Check if user already purchased this product (skip if purchased)
                    $hasPurchased = DB::table('orders')
                        ->where('user_id', $wishlist_user_id)
                        ->where('product_id', $wishlist_product_id)
                        ->where('created_at', '>=', $wishlistItem->created_at)
                        ->exists();
                    
                    if ($hasPurchased) {
                        continue; // Skip if user already purchased
                    }
                    
                    // Recursively call this method with the found user_id and product_id
                    $nestedRequest = new \Illuminate\Http\Request();
                    $nestedRequest->merge([
                        'user_id' => $wishlist_user_id,
                        'product_id' => $wishlist_product_id
                    ]);
                    
                    $response = $this->productFollowupReminder($nestedRequest);
                    
                    if ($response instanceof \Illuminate\Http\JsonResponse) {
                        $responseData = json_decode($response->getContent(), true);
                        if (isset($responseData['status']) && $responseData['status'] == 1) {
                            $sentCount++;
                        } else {
                            $failedCount++;
                        }
                    } else {
                        $failedCount++;
                    }
                }
                
                \Log::info('Auto product followup reminder completed', [
                    'sent' => $sentCount,
                    'failed' => $failedCount,
                    'total_processed' => count($wishlistItems)
                ]);
                
                return response()->json([
                    'status' => 1,
                    'message' => "Product followup reminders sent: {$sentCount}, Failed: {$failedCount}",
                    'sent' => $sentCount,
                    'failed' => $failedCount
                ]);
                
            } catch (\Exception $e) {
                \Log::error('Error in auto product followup reminder: ' . $e->getMessage());
                return response()->json([
                    'status' => 0,
                    'message' => 'Error: ' . $e->getMessage()
                ], 500);
            }
        }
        
        // If called with parameters (manual mode), process single user/product
        $user_details = DB::table('users')
            ->where('id', $user_id)
            ->select('user_phone', 'name')
            ->first();
        
        if (!$user_details || empty($user_details->user_phone)) {
            return response()->json(['status' => 0, 'message' => 'User not found or phone number missing']);
        }
        
        // Get product details
        $product = DB::table('product')
            ->where('product_id', $product_id)
            ->select('product_name')
            ->first();
        
        if (!$product) {
            return response()->json(['status' => 0, 'message' => 'Product not found']);
        }
        
        // Generate product slug from product name
        $product_slug = Str::slug($product->product_name) . '-' . $product_id;
        
        try {
            $result = $this->productFollowupReminderWhatsApp(
                $user_details->user_phone,
                $user_details->name,
                $product->product_name,
                $product_slug
            );
            
            if ($result) {
                return response()->json(['status' => 1, 'message' => 'Product followup WhatsApp sent successfully']);
            } else {
                return response()->json(['status' => 0, 'message' => 'Failed to send WhatsApp']);
            }
        } catch (\Exception $e) {
            \Log::error('Error sending product followup WhatsApp: ' . $e->getMessage());
            return response()->json(['status' => 0, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
    
    

    public function wishlistaftercart24Notification()
    {
       
        $orders_incart = DB::table('wishlist')
        ->where('incart_noti','1')
        // ->where('order_cart_id','incart')
        // ->groupBy('store_approval')
        // ->orderBy('store_order_id','ASC')
        ->get(); 
        
        foreach($orders_incart as $ordersincart){
            
        $store_order_id=$ordersincart->wish_id;    
        $order_date=$ordersincart->created_at;
        $userid=$ordersincart->user_id;
        $current_date=date('Y-m-d H:i:s');
        
            // Declare and define two dates
            $date1 = strtotime($order_date);
            $date2 = strtotime($current_date);
            
            // Formulate the Difference between two dates
            $diff = abs($date2 - $date1);
            
            // To get the year divide the resultant date into
            // total seconds in a year (365*60*60*24)
            $years = floor($diff / (365*60*60*24));
            
            // To get the month, subtract it with years and
            // divide the resultant date into
            // total seconds in a month (30*60*60*24)
            $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
            
            // To get the day, subtract it with years and
            // months and divide the resultant date into
            // total seconds in a days (60*60*24)
            $days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
            
            // To get the hour, subtract it with years,
            // months & seconds and divide the resultant
            // date into total seconds in a hours (60*60)
            $hours = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24) / (60*60));
            
            // To get the minutes, subtract it with years,
            // months, seconds and hours and divide the
            // resultant date into total seconds i.e. 60
            $minutes = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60)/ 60);
            
            // To get the minutes, subtract it with years,
            // months, seconds, hours and minutes
            $seconds = floor(($diff - $years * 365*60*60*24  - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60 - $minutes*60));
            // Print the result
            
            if($days > 0)
            {
             $this->wishlistforgotOrderNotification($userid,$store_order_id);   
            }

        }
        
    }
    
    
    public function celebration3daysNotification()
    {
       
        $orders_incart = DB::table('tbl_user_members')
        ->get(); 
        
        foreach($orders_incart as $ordersincart){
        
            $datecebration=date('Y')."-".date('m',strtotime($ordersincart->date_month))."-".$ordersincart->date_day;
            $current_date=date('Y-m-d H:i:s');
            if($datecebration > $current_date){
            // Declare and define two dates
            $date1 = strtotime($datecebration);
            $date2 = strtotime($current_date);
            
            // Formulate the Difference between two dates
            $diff = abs($date2 - $date1);
            
            $days_difference = floor($diff / (60 * 60 * 24));
            
            // To get the year divide the resultant date into
            // total seconds in a year (365*60*60*24)
            $years = floor($diff / (365*60*60*24));
            
            // To get the month, subtract it with years and
            // divide the resultant date into
            // total seconds in a month (30*60*60*24)
            $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
            
            // To get the day, subtract it with years and
            // months and divide the resultant date into
            // total seconds in a days (60*60*24)
            $days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
            
            // To get the hour, subtract it with years,
            // months & seconds and divide the resultant
            // date into total seconds in a hours (60*60)
            $hours = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24) / (60*60));
            
            // To get the minutes, subtract it with years,
            // months, seconds and hours and divide the
            // resultant date into total seconds i.e. 60
            $minutes = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60)/ 60);
            
            // To get the minutes, subtract it with years,
            // months, seconds, hours and minutes
            $seconds = floor(($diff - $years * 365*60*60*24  - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60 - $minutes*60));
            // Print the result
            
            if($days_difference == 3){
            $userid=$ordersincart->user_id;
            $celebrationid=$ordersincart->id;
            $this->celebration3daysNoti($userid,$celebrationid);     
            }
            
            }
            

        }
        
    }
    
    
    public function celebration7daysNotification()
    {
       
        $orders_incart = DB::table('tbl_user_members')
        ->get(); 
        
        foreach($orders_incart as $ordersincart){
        
            $datecebration=date('Y')."-".date('m',strtotime($ordersincart->date_month))."-".$ordersincart->date_day;
            $current_date=date('Y-m-d H:i:s');
            if($datecebration > $current_date){
            // Declare and define two dates
            $date1 = strtotime($datecebration);
            $date2 = strtotime($current_date);
            
            // Formulate the Difference between two dates
            $diff = abs($date2 - $date1);
            
            $days_difference = floor($diff / (60 * 60 * 24));
            
            // To get the year divide the resultant date into
            // total seconds in a year (365*60*60*24)
            $years = floor($diff / (365*60*60*24));
            
            // To get the month, subtract it with years and
            // divide the resultant date into
            // total seconds in a month (30*60*60*24)
            $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
            
            // To get the day, subtract it with years and
            // months and divide the resultant date into
            // total seconds in a days (60*60*24)
            $days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
            
            // To get the hour, subtract it with years,
            // months & seconds and divide the resultant
            // date into total seconds in a hours (60*60)
            $hours = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24) / (60*60));
            
            // To get the minutes, subtract it with years,
            // months, seconds and hours and divide the
            // resultant date into total seconds i.e. 60
            $minutes = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60)/ 60);
            
            // To get the minutes, subtract it with years,
            // months, seconds, hours and minutes
            $seconds = floor(($diff - $years * 365*60*60*24  - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60 - $minutes*60));
            // Print the result
            
            if($days_difference == 7){
            $userid=$ordersincart->user_id;
            $celebrationid=$ordersincart->id;
            $this->celebration3daysNoti($userid,$celebrationid);     
            }
            
            }
            

        }
        
    }
    
    
    public function giftcard7daysexpiryNotification()
    {
    $Date=date('Y-m-d');    
    $date_7=date('Y-m-d', strtotime($Date. ' + 7 day'));
    $orders_incart = DB::table('wallets')
    ->where('wallet_expiry_date',$date_7)
    ->whereRaw('(`wallet_amount` - `used_wallet_amount`) > 0')
    ->get(); 
    foreach($orders_incart as $ordersincart){
    $userid=$ordersincart->user_id;
    $this->giftcard7daysNoti($userid);     
    }
    }
	
	
	
public function updateUserUuids()
{
    $users = DB::table('users')->select('id', 'uuid')->get();

    foreach ($users as $user) {
        if (empty($user->uuid)) {
            DB::table('users')
                ->where('id', $user->id)
                ->update(['uuid' => (string) Str::uuid()]);
        }
    }

    return response()->json(['message' => 'UUIDs updated successfully.']);
}
    
	
	
	public function orderplaced()
      {  
    $cart_group_id="SWWPJM01F3";
        $getorders = DB::table('orders')
        ->join('users','users.id','=','orders.user_id')
        ->join('address','address.address_id','=','orders.address_id')
        ->select('orders.*','users.email','address.*','users.name')
        ->where('group_cart_id', $cart_group_id)
        ->first(); 
        
        $getUser = DB::table('orders')
        ->where('group_cart_id', $cart_group_id)
        ->get(); 
        
        $result = DB::table('orders')
        ->selectRaw('SUM(total_products_mrp) as total_products_mrp, SUM(delivery_charge) as delivery_charge')
        ->where('group_cart_id', $cart_group_id)
        ->first();
        
        // Access the result
        $totalProductsMRP = $result->total_products_mrp;
        $deliveryCharge = $result->delivery_charge;
        
        $result_orders = DB::table('orders')
        ->select('orders.*','store_orders.egg_eggless','store_orders.store_order_id','store_orders.product_name','store_orders.varient_image','store_orders.quantity','store_orders.unit','store_orders.varient_id','store_orders.qty','store_orders.price','store_orders.total_mrp','store_orders.order_cart_id','store_orders.order_date','store_orders.repeat_orders','store_orders.store_approval','store_orders.store_id','store_orders.description','store_orders.tx_per','store_orders.price_without_tax','store_orders.tx_price','store_orders.tx_name','store_orders.type','store_orders.repeated_order_cart','store_orders.incart_noti','store_orders.buying_price','store_orders.device_id','store_orders.delivery_type','store_orders.delivery_time','store_orders.size_of_product','store_orders.personalized_message','store_orders.date','store_orders.selectbox','store_orders.image','store_orders.text','store_orders.textarea')
        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id')
        ->where('group_cart_id',$cart_group_id)
        ->get(); 
        
        $data = array(
        'order_no'=>$getorders->group_cart_id,
        'order_date'=>$getorders->order_date,
        'name'=>$getorders->name,
        'receiver_name'=>$getorders->receiver_name,
	    'receiver_phone'=>$getorders->receiver_phone,
	    'receiver_country_code'=>$getorders->country_code,
        'address'=>$getorders->house_no.",".$getorders->society.",".$getorders->city.",".$getorders->landmark.",".$getorders->state,
        'totalproductsmrp'=>$totalProductsMRP,
        'deliverycharge'=>$deliveryCharge,
        'orders_details'=>$result_orders,
        'house_no'=>$getorders->house_no,
        'coupon_code'=>$getorders->coupon_code,
        'society'=>$getorders->society,
        'city'=>$getorders->city,
        'landmark'=>$getorders->landmark,
        'state'=>$getorders->state,
        'lat'=>$getorders->lat,
        'lng'=>$getorders->lng,
        );

        //$to=$getorders->email;
        $to=$getorders->email;
        $receiver_name=$getorders->receiver_name;
        // $subject="Order Placed Successfully ( Order ID #".$cart_group_id." )";
        $subject="byyu order confirmation. (Gift for ".$receiver_name.",Order ID #".$cart_group_id.")";

        $message = view('sendgrid_mail/orderplaced',
        ['data'=>$data])->render();
        
        
           // Replace these values with your own
            $sendgridApiKey = 'env('SENDGRID_API_KEY')';
            $fromEmail = 'noreply@byyu.com';
            $fromName = 'byyu';
            $toEmail = $to;
            $subject = $subject;
            $message = $message;
            $bccEmails = ['marutikadam.evonix@gmail.com'];
            
            // Prepare email data
            $emailData = [
            'personalizations' => [
            [
            'to' => [
            ['email' => $toEmail]
            ],
            'subject' => $subject,
            'bcc' => array_map(function($email) {
            return ['email' => $email];
            }, $bccEmails)
            ]
            ],
            'from' => [
            'email' => $fromEmail,
            'name' => $fromName
            ],
            'content' => [
            [
            'type' => 'text/html',
            'value' => $message
            ]
            ]
            ];
            
            // Initialize cURL session
            $curl = curl_init();
            
            // Set cURL options
            curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.sendgrid.com/v3/mail/send",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($emailData),
            CURLOPT_HTTPHEADER => [
            "authorization: Bearer $sendgridApiKey",
            "content-type: application/json"
            ]
            ]);
            
            // Execute cURL request
            $response = curl_exec($curl);
            $err = curl_error($curl);
            
            // Close cURL session
            curl_close($curl);
            echo "send";
        
     
    }   
	
	
	
    
   
    
}
