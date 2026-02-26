<?php

namespace App\Http\Controllers\Api;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class SmsController extends Controller
{
    private function checkAuthorization($request)
    {
        // Check if the authorization key is present and matches
        $authorizationKey = $request->header('access-key');
        if ($authorizationKey != 'f39cbafde6e80c60ca333d16362bba46') {
            return false;
        }
        return true;
    }
    public function checkUser(Request $request)
    {   
        // Get the credential from the request
        $credential = $request->input('mobile_number');
        
        if (!$this->checkAuthorization($request)) {
            $this->APIlogOtp("User validation",$credential,"failed");
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Invalid authorization key.',
            ], 401);
             
        }
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'mobile_number' => 'required',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide a valid  mobile number or email.',
            ]);
        }

        // Get the credential from the request
        $credential = $request->input('mobile_number');

        // Check if the input is a valid email address
        if (filter_var($credential, FILTER_VALIDATE_EMAIL)) {
            // If it's an email address, check the users table for that email
            $user = DB::table('users')
                ->where('email', $credential)
                ->first();
        } else {
            $mobile_number=str_replace(" ","",$credential);
            // If it's not an email address, assume it's a mobile number and check the users table for that mobile number
            $user = DB::table('users')
            ->where(DB::raw("CONCAT(country_code, user_phone)"), '=', $mobile_number)
            ->first();
        }

        // If user exists, return success response with username
        if ($user) {
            $this->APIlogOtp("User validation",$credential,"success");
            return response()->json([
                'success' => true,
                'username' => $user->name, // Assuming username is a column in the users table
                'userid' => $user->id, // Assuming username is a column in the users table
            ]);
            
        } else {
            // If user does not exist, return failure response
            $this->APIlogOtp("User validation",$credential,"failed");  
            return response()->json([
                'success' => false,
                'message' => 'Please provide a registered email address or mobile number.',
            ]);

        }
    }

    public function sendSms(Request $request)
    { 
        // Check if the input is an email or a mobile number
        $mobile_number = $request->input('mobile_number');
        
        if (!$this->checkAuthorization($request)) {
            $this->APIlogOtp("Send OTP",$mobile_number,"failed");  
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Invalid authorization key.',
            ], 401);
        }
        // Validate the request data
        // $request->validate([
        //     'mobile_number' => 'required',
        // ]);
        
        $mobile_number=$request->mobile_number;
        if(empty($mobile_number))
        {
        $this->APIlogOtp("Send OTP",$mobile_number,"failed");      
        return response()->json([
        'success' => false,
        'message' => 'Mobile Number is required.'
        ]);   
        }

        // Check if the input is an email or a mobile number
        $mobile_number = $request->input('mobile_number');
        if (filter_var($mobile_number, FILTER_VALIDATE_EMAIL)) {
            // If the input is an email, check for the user by email
            $user = DB::table('users')
                ->where('email', $mobile_number)
                ->first();
        } else {
            $mobile_number=str_replace(" ","",$mobile_number);
            // If the input is a mobile number, check for the user by mobile number
            $user = DB::table('users')
            ->where(DB::raw("CONCAT(country_code, user_phone)"), '=', $mobile_number)
            ->first();       
            
        }

        // Check if a user with the provided credential exists
        if (!$user) {
            $this->APIlogOtp("Send OTP",$mobile_number,"failed"); 
            return response()->json([
                'success' => false,
                'message' => 'User not found .',
            ]);
        }

        // Get user data
        $whatsappFlag = $user->whatsapp_flag;
        $countryCode = $user->country_code;

        // Generate OTP
        $chars = "0123456789";
        $otp = "";
        for ($i = 0; $i < 6; $i++){
        $otp .= $chars[mt_rand(0, strlen($chars)-1)];
        }

        // echo "<pre>";print_r($user);exit;
        // Check conditions and send appropriate response
        if ($whatsappFlag == 1 && $countryCode == '971') {

            $apiUrl = 'https://apisocial.telebu.com/whatsapp-api/v1.0/customer/97526/bot/fa1cdae0f5084303/template';
            $authorizationHeader = 'Authorization: Basic e922d557-4b8f-428e-84ed-3e53d1abf8dd-Hiz2rcH';
            $contentTypeHeader = 'Content-Type: application/json';
            $phone_number =$mobile_number;
                //  $phone_number=+917387981658;


            $data = [
            'payload' => [
            'name' => 'otp_template',
            'components' => [
            [
            'type' => 'body',
            'parameters' => [
            [
            'type' => 'text',
            'text' => $otp
            ]
            ]
            ]
            ],
            'language' => [
            'code' => 'en_US',
            'policy' => 'deterministic'
            ],
            'namespace' => 'b9709dc7_552f_4dd9_a553_63551cacd8c7'
            ],
            'phoneNumber' =>$phone_number
            ];
            $dataJson = json_encode($data);
            $ch = curl_init($apiUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJson);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
            $authorizationHeader,
            $contentTypeHeader
            ]);
            $response = curl_exec($ch);
            curl_close($ch);



                DB::table('users')->where('id', $user->id)->update([
                    'otp' => $otp,
                    'send_type' => 'whatsapp',
                ]);

                // $this->logOtp($user->id, $otp, 'whatsapp');
            $this->APIlogOtp("Send OTP",$mobile_number,"success");
            return response()->json([
                'success' => true,
                'otp'=>$otp,
                'username'=>$user->name,
                'userid'=>$user->id,
                'message' => 'Send OTP on WhatsApp'
            ]);
            
        } elseif ($whatsappFlag == 0 && $countryCode == '971') {
            // Send SMS OTP
             $user_name="developer@Byyu.com";
             $password="Byyu@54321#";
             $api_key="C2004469656b020880d071.35224989";
             $Contacts = '+'.$mobile_number;
            // $Contacts=+917387981658;


             $SenderId="byyu";
             $getInvitationMsg="please check the otp .$otp.";
             $url="https://customers.smartvision.ae/sms/smsapi?api_key=".$api_key."&type=text&contacts=".$Contacts."&senderid=".$SenderId."&msg=".urlencode($getInvitationMsg);
             $ch = curl_init($url);
             curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
             $response = curl_exec($ch);
             curl_close($ch);
             DB::table('users')->where('id', $user->id)->update([
                'otp' => $otp,
                'send_type' => 'SMS',
            ]);

            // $this->logOtp($user->id, $otp, 'sms');
            $this->APIlogOtp("Send OTP",$mobile_number,"success"); 
            return response()->json([
            'success' => true,
            'otp'=>$otp,
            'username'=>$user->name,
            'userid'=>$user->id,
            'message' => 'Send OTP on SMS'
            ]);
        } elseif($countryCode != '971') {
            $apiUrl = 'https://apisocial.telebu.com/whatsapp-api/v1.0/customer/97526/bot/fa1cdae0f5084303/template';
            $authorizationHeader = 'Authorization: Basic e922d557-4b8f-428e-84ed-3e53d1abf8dd-Hiz2rcH';
            $contentTypeHeader = 'Content-Type: application/json';
            $phone_number = $mobile_number;
            $data = [
                'payload' => [
                'name' => 'otp_template',
                'components' => [
                [
                'type' => 'body',
                'parameters' => [
                [
                'type' => 'text',
                'text' => $otp
                ]
                ]
                ]
                ],
                'language' => [
                'code' => 'en_US',
                'policy' => 'deterministic'
                ],
                'namespace' => 'b9709dc7_552f_4dd9_a553_63551cacd8c7'
                ],
                'phoneNumber' =>$phone_number
                ];
                $dataJson = json_encode($data);
                $ch = curl_init($apiUrl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJson);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                $authorizationHeader,
                $contentTypeHeader
                ]);
                $response = curl_exec($ch);
                curl_close($ch);

            DB::table('users')->where('id', $user->id)->update([
                'otp' => $otp,
                'send_type' => 'whatsapp',
            ]);

            // $this->logOtp($user->id, $otp, 'whatsapp');

            // Send OTP on WhatsApp
            $this->APIlogOtp("Send OTP",$mobile_number,"success");
            return response()->json([
            'success' => true,
            'otp'=>$otp,
            'username'=>$user->name,
            'userid'=>$user->id,
            'message' => 'Send OTP on WhatsApp',
            ]);
            
        } else {
            $this->APIlogOtp("Send SMS",$mobile_number,"failed");
            return response()->json([
                'success' => false,
                'message' => 'Please check if mobile number is correct and try again.',
            ]);
            
        }
    }
    public function validateOtp(Request $request)
    {
        if (!$this->checkAuthorization($request)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Invalid authorization key.',
            ], 401);
        }
        

        // Retrieve the otp from the request
        $otp = $request->input('otp');
        $userid= $request->input('userid');
        
        // Validate the request data
       
        
        if(empty($otp) || empty($userid))
        {
        return response()->json([
        'success' => false,
        'message' => 'userid and otp is required.'
        ]);   
        }
        
        // Check if the otp exists in the users table
        $user = DB::table('users')
        ->where('otp', $otp)
        ->where('id',$userid)
        ->first();

        if ($user) {
            // Return success response if the otp exists
            $this->APIlogOtp("OTP validate",$user->user_phone,"success");
            return response()->json([
                'success' => true,
                'username' => $user->name, // Assuming 'name' is the field you want to return
                'userid' => $user->id
            ]);
            
        } else {
            // Return failure response if the otp does not exist
            $this->APIlogOtp("OTP validate",$userid,"failed");
            return response()->json([
                'success' => false,
                'message' => 'OTP validation failed. Please request a new OTP.'
            ], 200); // 400 Bad Request status code
            
        }
    }

    public function getOrderdetails(Request $request)
    {
        
         // Get the mobile number from the request
        $mobile_number = $request->input('mobile_number');
        
        if (!$this->checkAuthorization($request)) {
            $this->APIlogOtp("Order Details",$mobile_number,"failed"); 
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Invalid authorization key.',
            ], 401);
            
        }
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'mobile_number' => 'required',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            $this->APIlogOtp("Order Details",$mobile_number,"failed");
            return response()->json([
                'success' => false,
                'message' => 'Please provide a valid mobile number or email.',
            ]);
            
        }


        // Check the users table for the user with the provided mobile number
        $mobile_number=str_replace(" ","",$mobile_number);
        $user = DB::table('users')
            ->where(DB::raw("CONCAT(country_code, user_phone)"), '=', $mobile_number)
            ->first();

        // If user exists, proceed to fetch data from store_orders
        if ($user) {
            // Get the user ID
            $user_id = $user->id;

            // Check orders table for all records with user_id
            $orders = DB::table('orders')
                ->where('user_id', $user_id)
                ->groupBy('group_cart_id')
                ->orderBy('order_id','DESC')
                ->limit(4)
                ->get();

            // If orders exist, proceed to fetch data from store_orders for each order
            if ($orders->isNotEmpty()) {
                $orderDetails = [];
                // echo "<pre>";print_r($orders);exit;
                foreach ($orders as $order) {
                    // Get the order ID and status
                    $order_id = $order->group_cart_id;
                    $order_status = $order->order_status;
  
                    // Check store_orders table for data using order_cart_id
                    $store_orders = DB::table('orders')
                    ->select('orders.*','store_orders.product_name')
                    ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id')
                    ->where('orders.group_cart_id',$order_id)
                    ->select('orders.*', 'store_orders.*') // Selecting all columns, adjust as needed
                    ->get();

                    // Prepare product details array
                    $productDetails = [];
                    foreach ($store_orders as $store_order) {
                        $productDetails[] = [
                            'product_name' => $store_order->product_name,
                            'delivery_date' => $store_order->delivery_date,
                            'time_slot' => $store_order->time_slot,
                            'order_status' => $store_order->order_status,
                        ];
                    }

                    // Add order details to the result array
                    $orderDetails[] = [
                        'order_id' => $order_id,
                        'product_details' => $productDetails,
                    ];
                }
                $productDetails=array("product_name"=>"Others","delivery_date"=>"Others","time_slot"=>"Others","order_status"=>"Others");
                 $orderDetails[] = [
                        'order_id' => "Others",
                        'product_details' =>$productDetails,
                    ];

                // Return success response with order details
                $this->APIlogOtp("Order Details",$mobile_number,"success");
                return response()->json([
                    'success' => true,
                    'username' => $user->name,
                    'userid' => $user_id,
                    'order_details' => $orderDetails,
                ]);
                
            } else {
                // If no orders found, return failure response
                $this->APIlogOtp("Order Details",$mobile_number,"failed");
                return response()->json([
                    'success' => false,
                    'message' => 'No orders found for the user.',
                ]);
                
            }
        } else {
            // If user not found, return failure response
            $this->APIlogOtp("Order Details",$mobile_number,"failed");
            return response()->json([
                'success' => false,
                'message' => 'Please provide a registered mobile number.',
            ]);
        }
    }
    
    public function getOrderDetailsbyId(Request $request)
    {
        
         // Get the mobile number from the request
        $order_id = $request->input('order_id');
        
        if (!$this->checkAuthorization($request)) {
            $this->APIlogOtp("Order Details",$order_id,"failed"); 
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Invalid authorization key.',
            ], 401);
            
        }
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'order_id' => 'required',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            $this->APIlogOtp("Order Details",$order_id,"failed");
            return response()->json([
                'success' => false,
                'message' => 'Please provide a valid orders number.',
            ]);
            
        }



        // If user exists, proceed to fetch data from store_orders
        if ($order_id) {
            // Get the user ID
            $order_id = $request->order_id;

            // Check orders table for all records with user_id
            $orders = DB::table('orders')
            ->where('group_cart_id', $order_id)
            ->get();

            // If orders exist, proceed to fetch data from store_orders for each order
            if ($orders->isNotEmpty()) {
                $orderDetails = [];
                // echo "<pre>";print_r($orders);exit;
                foreach ($orders as $order) {
                    // Get the order ID and status
                    $order_id = $order->group_cart_id;
                    $order_status = $order->order_status;
  
                    // Check store_orders table for data using order_cart_id
                    $store_orders = DB::table('orders')
                    ->select('orders.*','store_orders.product_name')
                    ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id')
                    ->where('orders.group_cart_id',$order_id)
                    ->select('orders.*', 'store_orders.*') // Selecting all columns, adjust as needed
                    ->get();

                    // Prepare product details array
                    $productDetails = [];
                    foreach ($store_orders as $store_order) {
                        $user_id=$store_order->user_id;
                        $user = DB::table('users')
                        ->where('id','=', $user_id)
                        ->first();
                        $productDetails[] = [
                            'product_name' => $store_order->product_name,
                            'delivery_date' => $store_order->delivery_date,
                            'time_slot' => $store_order->time_slot,
                            'order_status' => $store_order->order_status,
                        ];
                    }

                    // Add order details to the result array
                    $orderDetails[] = [
                        'order_id' => $order_id,
                        'product_details' => $productDetails,
                    ];
                }

                // Return success response with order details
                $this->APIlogOtp("Order Details",$order_id,"success");
                return response()->json([
                    'success' => true,
                    'username' => $user->name,
                    'userid' => $user_id,
                    'order_details' => $orderDetails,
                ]);
                
            } else {
                // If no orders found, return failure response
                $this->APIlogOtp("Order Details",$order_id,"failed");
                return response()->json([
                    'success' => false,
                    'message' => 'No orders found for the user.',
                ]);
                
            }
        } else {
            // If user not found, return failure response
            $this->APIlogOtp("Order Details",$mobile_number,"failed");
            return response()->json([
                'success' => false,
                'message' => 'Please provide a  correct orders details.',
            ]);
        }
    }
    
    private function APIlogOtp($name, $mobileNo, $status)
    {
    // Insert a record into whatapp_api_logs table
    DB::table('whatapp_api_logs')->insert([
    'api_name'=>$name,
    'mobileno'=>$mobileNo,
    'status'=>$status,
    'sent_at'=>now(), // or use specific datetime format if needed
    ]);
    }
    

    public function getTopProducts(Request $request)
    {
        $cat_id=$request->cat_id;
        $categories_details = DB::table('categories')
        ->select('*')
        ->where('parent',$cat_id)
        ->get();
        
        $arry=array();
        foreach($categories_details as $categoriesdetails)
        {
        $arry[]=$categoriesdetails->cat_id;   
        }
    if(count($categories_details) > 0){
    // and 'product_name' is the product name column
    $topProducts = DB::table('store_orders')
    ->join('product', 'store_orders.product_name', '=', 'product.product_name')
    ->join('categories', 'product.cat_id', '=', 'categories.cat_id')
    ->where('store_orders.order_cart_id', '!=', 'incart') // Check order_cart_id is not equal to 'incart'
    ->whereIn('product.cat_id',$arry)
    ->groupBy('store_orders.product_name') // Group by product name
    ->orderByDesc(DB::raw('SUM(store_orders.qty)')) // Order by the sum of quantity in descending order
    ->take(4) // Get the top 4 products
    ->get(['store_orders.product_name','store_orders.varient_image as product_image', DB::raw('SUM(store_orders.qty) as total_qty'), 'categories.title as category_name','product.product_id']); // Select product_name, sum of quantity, and category title
    
    foreach ($topProducts as $product) {
    $product->product_link = 'https://www.byyu.com/product-details/product/' . $product->product_id . '-' . urlencode($product->product_name);
    $product->product_image ="https://byyu.b-cdn.net".$product->product_image;
    unset($product->total_qty);
    }
    $this->APIlogOtp("Order Details",$cat_id,"Success");
    return response()->json([
    'success' => true,
    'top_products' => $topProducts,
    ]);
    }else
    {
    $this->APIlogOtp("Order Details",$cat_id,"failed");
    return response()->json([
    'success' => false,
    'message' => 'Please provide a correct cat id.',
    ]);   
    }
    }
    
    public function categoriesList()
    {
        $categories = DB::table('product')
        ->join('categories', 'product.cat_id', '=', 'categories.cat_id')
        ->select('categories.parent', 'categories.cat_id', 'categories.title as cat_name', 'categories.image as cat_image', 'categories.description as cat_description')
        ->groupBy('product.cat_id')
        ->get();
        
        $uniqueParents = [];
        
        foreach ($categories as $category) {
        if (!in_array($category->parent, $uniqueParents)) {
        $uniqueParents[] = $category->parent;
        }
        }

    // Fetch all categories from the database using DB::table
    $categories = DB::table('categories')
                ->select('cat_id','title as cat_name','image as cat_image','description as cat_description')
                ->where('parent',0)
                ->whereIn('cat_id',$uniqueParents)
                ->get();
    foreach ($categories as $category) {
    $category->cat_image ="https://byyu.b-cdn.net".$category->cat_image;
    }
    $this->APIlogOtp("Order Details","Catee API","Success");
    // Return a JSON response
    return response()->json([
    'success' => true,
    'categories' => $categories,
    ]);
    }
    
    
    



}
