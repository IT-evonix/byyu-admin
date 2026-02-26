<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use Carbon\carbon;
use Auth;
use Hash;
use Mail;
use Illuminate\Support\Facades\Storage;
use App\Traits\SendMail;
use App\Traits\SendSms;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\View;
use GuzzleHttp\Client;
use DateTime;
use DateTimeZone;





class AdminController extends Controller
{
    
    use SendMail; 
    use SendSms;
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
     public function byyuotpmessage() {
         
         
          $user_phone = "8390030636";
         $otpval  = "123456";
         
         
        $countrycode =DB::table('country_code')
        ->first(); 
        
        
        $user_details =DB::table('users')
        ->where('user_phone','=',$user_phone)
        ->first();              

        //  dd($countrycode);           
        $getInvitationMsg = "Your OTP for byyu account is: {$otpval} This will be valid for 5 mins"; 
        $smsby =  DB::table('smsby')
              ->first();
        if($smsby->status==1 || $smsby->smartvision == 1){

        if($smsby->msg91==1){       
         $sms_api_key=  DB::table('msg91')
    	              ->select('api_key', 'sender_id')
                      ->first();
                        $api_key = $sms_api_key->api_key;
                        $sender_id = $sms_api_key->sender_id;
                        $getAuthKey = $api_key;
                        $getSenderId = $sender_id;
                        
                        $authKey = $getAuthKey;
                        $senderId = $getSenderId;
                        $message1 = $getInvitationMsg;
                        $route = "4";
                        $postData = array(
                            'authkey' => $authKey,
                            'mobiles' => "91".$user_phone,
                            'message' => $message1,
                            'sender' => $sender_id,
                            'route' => $route,
                            'DLT_TE_ID'=>1207162370396674321
                        );
        
                      $url="http://api.msg91.com/api/sendhttp.php";
        // init the resource
        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postData
            //,CURLOPT_FOLLOWLOCATION => true
        ));
        //Ignore SSL certificate verification
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        //get response
        $output = curl_exec($ch);
      print_r($output);die();
        //Print error if any
        if(curl_errno($ch))
        {
            return false;
        }
        curl_close($ch);
        return true;
               
        }
        
        else if($smsby->smartvision == 1)
        {
          
            $Contacts=$user_details->country_code."".$user_phone; 
            if($user_details->whatsapp_flag != '1' && (@$user_details->country_code =='971' || @$user_details->country_code =='+971')) 
            {
            $user_name="developer@Byyu.com";
            $password="Byyu@54321#";
            $api_key="C2004469656b020880d071.35224989";
            
            $SenderId="byyu";
            $message="Your ultimate shopping experience begins in a few seconds! Your OTP to access your profile is $otpval ISPD3gfhC72"; 
            $url="https://customers.smartvision.ae/sms/smsapi?api_key=".$api_key."&type=text&contacts=".$Contacts."&senderid=".$SenderId."&msg=".urlencode($message);
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            curl_close($ch);
            }else{
          $apiUrl = "https://apisocial.telebu.com/whatsapp-api/v1.0/customer/97526/bot/fa1cdae0f5084303/template";

$data = [
    "payload" => [
        "name" => "byyuotp",
        "components" => [
            [
                "type" => "body",
                "parameters" => [
                    [
                        "type" => "text",
                        "text" => $otpval
                    ]
                ]
            ],
            [
                "type" => "button",
                "sub_type" => "url",
                "index" => 0,
                "parameters" => [
                    [
                        "type" => "text",
                        "text" => "Copy"
                    ]
                ]
            ]
        ],
        "language" => [
            "code" => "en",
            "policy" => "deterministic"
        ],
        "namespace" => "b9709dc7_552f_4dd9_a553_63551cacd8c7"
    ],
    "phoneNumber" => $Contacts
];

$headers = [
    "Authorization: Basic e922d557-4b8f-428e-84ed-3e53d1abf8dd-Hiz2rcH",
    "Content-Type: application/json"
];

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo 'Telebu Error: ' . curl_error($ch);
} else {
    echo 'Telebu Response: ' . $response;
}

curl_close($ch);

                
                // $dataJson = json_encode($data);
                
                // $ch = curl_init($apiUrl);
                // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                // curl_setopt($ch, CURLOPT_POST, true);
                // curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJson);
                // curl_setopt($ch, CURLOPT_HTTPHEADER, [
                // $authorizationHeader,
                // $contentTypeHeader
                // ]);
                
                // $response = curl_exec($ch);
                // curl_close($ch);

          }
            
        }
        else{
      
      $twilio=DB::table('twilio')
             ->first();
                           
      $twilsid = $twilio->twilio_sid;  
      $twiltoken = $twilio->twilio_token; 
      $twilphone = $twilio->twilio_phone; 
         // send SMS
        // Your Account SID and Auth Token from twilio.com/console
        $sid = $twilsid;
        $token = $twiltoken;
        $client = new Client($sid, $token);
        $user = '+'.$countrycode->country_code.$user_phone;
        // Use the client to do fun stuff like send text messages!
        $client->messages->create(
            // the number you'd like to send the message to
            $user,
            array(
                // A Twilio phone number you purchased at twilio.com/console
                'from' => $twilphone,
                // the body of the text message you'd like to send
                'body' => $getInvitationMsg
               
            )
        );
        }
        }          
    }
    
    

    public function list(Request $request)
    {
        $title = "Sub-Admin List";
        $admin_email=Auth::guard('admin')->user()->email;
       $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        
        $url_aws = "";

                
        $subadmin = DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.role_id','!=',0)
                 ->select('admin.*','roles.role_name')
                 ->get();
        $roles =DB::table('roles')
               ->get();
       
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/').'/';
        } 
            

        return view('admin.sub.sub.index', compact('title', "admin", "logo", "url_aws","subadmin","roles"));
    }

    
    public function Add(Request $request)
    {
       // dd(123);
        $title = "Add Sub Admin";
        $admin_email=Auth::guard('admin')->user()->email;

       $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $subadmin = DB::table('admin')
                 ->where('role_id','!=',0)
                    ->get();
                    
         $roles =DB::table('roles')
               ->get();
               
        $stores =DB::table('store')
               ->get();
        return view('admin.sub.sub.add', compact("subadmin", "admin_email", "logo", "admin", "title","roles","stores"));
    }
    
    public function AddNew(Request $request)
    {
      //dd(123);
        $name = $request->name;
        $password = Hash::make($request->password);
        $role_id = $request->role_id;
         $email = $request->email;
         $roles =DB::table('roles')
                ->where('role_id',$role_id)
               ->first();
        $role_name =$roles->role_name;   
        //$store_id = $request->store_id;
       
     
        $this->validate(
            $request,
            [
                    
                    'name' => 'required',
                    'image' => 'required|mimes:jpeg,png,jpg|max:1024',
                    'password'=>'required',
                    //'store_id'=>'required',
                    'role_id'=>'required',
                    'email'=>'required'
                ],
            [
                    'name.required' => 'Enter name.',
                    'image.required' => 'Choose image.',
                     'password.required'=>'Enter Password',
                    'role_id.required'=>'select role',
                    //'store_id.required'=>'Select Store Name',
                    'email.required'=>'Enter Email'
                ]
        );

  
        $chkstoremail = DB::table('admin')
                      ->where('email', $email)
                      ->first();              
        
       
        if($chkstoremail){
             return redirect()->back()->withErrors(trans('This Email is Already Registered.'));
        } 
        
        
        

        $date=date('Y-m-d');

        if ($request->hasFile('image')) {
            $category_image = $request->image;
            $fileName = $category_image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);
           

           if($this->storage_space != "same_server"){
                $category_image_name = $category_image->getClientOriginalName();
                $category_image = $request->file('image');
                $filePath = '/category/'.$category_image_name;
                Storage::disk($this->storage_space)->put($filePath, fopen($request->file('image'), 'r+'), 'public');
            }
            else{
           
            $category_image->move('images/subadmin/'.$date.'/', $fileName);
            $filePath = '/images/subadmin/'.$date.'/'.$fileName;
        
            }


        } else {
            $filePath = 'N/A';
            $category_image = 'N/A';
        }

        $insertCategory = DB::table('admin')
                            ->insert([
                                'name'=>$name,
                                'email'=>$email,
                                'password'=>$password,
                                'role_id'=>$role_id,
                                'admin_image'=>$filePath,
                                'role_name'=>$role_name,
                               // 'store_id'=>$store_id,
                            ]);
        
        if ($insertCategory) {
            return redirect()->back()->withSuccess(trans('keywords.Added Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
        }
    }
    
    public function Edit(Request $request)
    {
        $id = $request->id;
        $title = "Edit Sub Amdin";
        $admin_email=Auth::guard('admin')->user()->email;;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $subadmin = DB::table('admin')
                 ->where('id',$id)
                  ->first();
                    
         $roles =DB::table('roles')
               ->get();
               
        $stores =DB::table('store')
               ->get();
            
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/').'/';
        } 
           
        return view('admin.sub.sub.edit', compact("stores","subadmin", "admin_email", "admin", "logo", "title","url_aws","roles"));
    }

    public function Update(Request $request)
    {
        $id = $request->id;
         $name = $request->name;
       
        //$store_id = $request->store_id;
        $role_id = $request->role_id;
         $email = $request->email;
         $roles =DB::table('roles')
                ->where('role_id',$role_id)
               ->first();
        $role_name =$roles->role_name;      
       
       
     
        $this->validate(
            $request,
            [
                    
                    'name' => 'required',
                    //'password'=>'required',
                    'role_id'=>'required',
                  //  'store_id'=>'required',
                    'email'=>'required'
                ],
            [
                    'name.required' => 'Enter name.',
                    // 'password.required'=>'Enter Password',
                    'role_id.required'=>'select role',
                   // 'store_id.required'=>'select Store',
                    'email.required'=>'Enter Email'
                ]
        );

        
 $date=date('Y-m-d');
        
 $getCategory = DB::table('admin')
                    ->where('id', $id)
                    ->first();
                    
          $chkstoremail = DB::table('admin')
                      ->where('email', $email)
                      ->first();              
        if($email!=$getCategory->email){
       
            if($chkstoremail){
                 return redirect()->back()->withErrors(trans('This Email is Already Registered.'));
            }               
        
        }
       
        
       
       if($request->password != NULL){
           //$password =bcrypt($password1);
            $password = Hash::make($request->password);
       }else{
           $password =$getCategory->password;
       }

        $image = $getCategory->admin_image;

        if ($request->hasFile('image')) {
            $this->validate(
                $request,
                [
                    'image' => 'mimes:jpeg,png,jpg|max:1024',
                ],
                [
                    'image.required' => 'Choose admin image.',
                ]
            );


            $category_image = $request->image;
            $category_image_name = $category_image->getClientOriginalName();
            $category_image = $request->file('image');
           
               
            if($this->storage_space != "same_server"){
                 $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
                 $filePath = '/subadmin/'.$category_image_name;
                Storage::disk($this->storage_space)->delete($url_aws.$getCategory->admin_image);
                Storage::disk($this->storage_space)->put($filePath, fopen($request->file('image'), 'r+'), 'public');
            }
            else {
            $fileName = $category_image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);
            $category_image->move('images/subadmin/'.$date.'/', $fileName);
            $category_image_name = $category_image->getClientOriginalName();
            $filePath = '/images/subadmin/'.$date.'/'.$fileName;
            }


        } else {
            $filePath = $image;
        }

        $insertCategory = DB::table('admin')
                            ->where('id', $id)
                            ->update([
                                'name'=>$name,
                                'email'=>$email,
                                'password'=>$password,
                                'role_id'=>$role_id,
                                //'store_id'=>$store_id,
                                'admin_image'=>$filePath,
                                'role_name'=>$role_name
                            ]);
        
        if ($insertCategory) {
            return redirect()->back()->withSuccess(trans('keywords.Updated Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Already Updated'));
        }
        
     
    }
    
    
    
    public function Delete(Request $request)
    {
        $id=$request->id;

        $delete=DB::table('admin')->where('id', $id)->delete();
        if ($delete) {
         
            return redirect()->back()->withSuccess(trans('keywords.Deleted Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Nothing to Update'));
        }
    }
    
    
    
    
  
public function txt_mail()
{
    $cart_id="TAZO385d";
    $prod_name="AI Ain Berry Mix Grape Nectar 1Litre";
    $price2="55.35";
    $delivery_date="2022-06-08";
    $time_slot="07:00 am - 10:00 am";
    $user_email="maruti.kadam@evonix.co";
    $user_name="Maruti";
//$this->orderplacedMail($cart_id,$prod_name,$price2,$delivery_date,$time_slot,$user_email,$user_name); 
}  
    
    
    
public function insert_server()
{
        $apiURL = 'https://delivery.evonix.in/admin/api/update_data';
        $postInput = [
            'id' =>1,
            'dboy_id' =>11,
        ];
  
        $headers = [
            'X-header' => 'value'
        ];
  
        $response = Http::withHeaders($headers)->post($apiURL, $postInput);
  
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
     
        dd($responseBody);
}



    function newcode()
    {
      $wallet="100";
      
      if($wallet > 0){
        $cart_id="PNHC29f7";
        
        // Wallet deduction amt
        $si_deduction_amt=DB::table('tbl_si_deduction_log')
        ->where('card_id','=',$cart_id)
        ->where('payment_method','=','Wallet')
        ->sum('tbl_si_deduction_log.amount');
        
        // Wallet deduction amt
        $orders_amt=DB::table('orders')
        ->where('cart_id','=',$cart_id)
        ->sum('total_products_mrp');
        
        //Cancelled orders amt
        
        $cancelled_orders=DB::table('subscription_order')
        ->select('store_orders.*')
        ->join('store_orders','subscription_order.store_order_id','=','store_orders.store_order_id')
        ->where('subscription_order.order_status','=','Cancelled')
        ->where('subscription_order.cart_id','=',$cart_id)
        ->get();
        $cancelled_amt=0;
        foreach($cancelled_orders as $cancelledorders)
        {
         $cancelled_amt=$cancelled_amt+$cancelledorders->price;   
        }
       
        $atual_orders_amt=(($orders_amt-$cancelled_amt)/2);
        if($atual_orders_amt > 0)
        {
        $atual_orders_amt=round($atual_orders_amt,2);    
        }
        else
        {
        $atual_orders_amt=0;
        }
        
        $use_wallet_amt=$atual_orders_amt-$si_deduction_amt;
        
        if($use_wallet_amt > $wallet)
        {
         $wallet=$wallet;   
        }else
        {
         $wallet=$use_wallet_amt;    
        }

echo $wallet;
      }
      
      
      
      
         
    }
    
        
        
    function otpmsg(Request $request){
    $this->orderplacedVendor('KYUZWD096E');
    
    }

            
            function bullkproductcsv()
            {
            $excelfile = DB::table('tbl_excelfile')
            ->select('excel_name','table_name','message','id')
            ->get();  

            $contents="";
            $i=1;
            foreach($excelfile as $excelfiles)
            {
            if($excelfiles->message)
            {
             $message=$excelfiles->message; 
            }else if($excelfiles->table_name)
            {
                
            $dataFile = DB::table($excelfiles->table_name)
            ->select('*')
            ->get(); 
            
            $k=1;
            $messageData="";
            foreach($dataFile as $data)
            {
            
            if($excelfiles->excel_name == 'vendor')
            {
                if(count($dataFile) == $k){
                $messageData .=$data->id.":".$data->store_name; 
                }else
                {
                $messageData .=$data->id.":".$data->store_name." | ";     
                }  
            }else if($excelfiles->excel_name == 'sub_cat_id')
            {
                if($data->parent != '0'){
                if(count($dataFile) == $k){
                $messageData .=$data->cat_id.":".$data->title; 
                }else
                {
                $messageData .=$data->cat_id.":".$data->title." | ";     
                }
                }
            }
            else if($excelfiles->excel_name == 'packaging_id')
            {
                if($data->is_deleted != '0'){
                if(count($dataFile) == $k){
                $messageData .=$data->id.":".$data->type; 
                }else
                {
                $messageData .=$data->id.":".$data->type." | ";     
                }
                }
            }
			else if($excelfiles->excel_name == 'plant_id')
            {
                if($data->is_deleted != '0'){
                if(count($dataFile) == $k){
                $messageData .=$data->id.":".$data->type; 
                }else
                {
                $messageData .=$data->id.":".$data->type." | ";     
                }
                }
            }
				else if($excelfiles->excel_name == 'banner')
            {
				if($data->status != '2' && $data->event_type=='banner')
				{
                  if(count($dataFile) == $k)
				  {
                     $messageData .=$data->id.":".str_replace(',', '', $data->event_name); 
                  }
				 else
                 {
                   $messageData .=$data->id.":".str_replace(',', '', $data->event_name)." | ";  
                 }
                }
			}
            
            else
            {
            if(count($dataFile) == $k){
            $messageData .=$data->id.":".$data->name; 
            }else
            {
             $messageData .=$data->id.":".$data->name." | ";     
            }
            }
            
            $k++;
            }
            
             $message=$messageData;   
            }else
            {
             $message="-";   
            }
            
            
            
            if(count($excelfile) == $i){
            $contents .=$message."\n"; 
            }else
            {
             $contents .=$message.",";    
            }
            $i++;
            }
            
            $j=1;
            foreach($excelfile as $excelfiles)
            {
            if(count($excelfile) == $i){
            $contents .=$excelfiles->excel_name."\n"; 
            }else
            {
             $contents .=$excelfiles->excel_name.",";     
            }
            $j++;
            }
            
            
             $contents = strip_tags($contents);
			
            header("Content-Disposition: attachment; filename=product-sample.csv");

            print $contents;
            
            }
            
            
            function bullkproductcsvfailed()
            {
            $excelfile = DB::table('tbl_bulk_excelfile_failed')
            ->select('*')
            ->get();  

            $contents="sub_cat_id,product_name,product_image,delivery,quantity,unit,discounted_price,selling_price,description,tags,occasion(Filter management data),age(Filter management data),gender(Filter management data),relation(Filter management data),vendor,required_message,image_message,subcat_message\n";
            foreach($excelfile as $excelfiles)
            {
            $contents .=$excelfiles->sub_cat_id.","; 
            $contents .=str_replace(',',' ',$excelfiles->product_name).","; 
            $contents .=$excelfiles->product_image.","; 
            $contents .=$excelfiles->delivery.","; 
            $contents .=$excelfiles->quantity.","; 
            $contents .=$excelfiles->unit.","; 
            $contents .=$excelfiles->discounted_price.","; 
            $contents .=$excelfiles->selling_price.","; 
            $contents .=$excelfiles->description.","; 
            $contents .=str_replace(',','|',$excelfiles->tags).","; 
            $contents .=str_replace(',','|',$excelfiles->occasion).","; 
            $contents .=str_replace(',','|',$excelfiles->age).","; 
            $contents .=str_replace(',','|',$excelfiles->gender).","; 
            $contents .=str_replace(',','|',$excelfiles->relation).","; 
            $contents .=str_replace(',','|',$excelfiles->vendor).","; 
            $contents .=str_replace(',','|',$excelfiles->required_message).","; 
            $contents .=str_replace(',','|',$excelfiles->image_message).","; 
            $contents .=str_replace(',','|',$excelfiles->subcat_message)."\n"; 
            }
            
            $contents = strip_tags($contents);
            header("Content-Disposition: attachment; filename=failed-product-file.csv");
            print $contents;
            
            }


    
}
