<?php

namespace App\Traits;
use DB;
use Mail;
use App\Users;
use Carbon\Carbon;
use App\Traits\GetAccessToken;
use Illuminate\Support\Facades\Log;

trait SendInapp {
    
    use GetAccessToken;
    ////for user////
    ///////Order Placed///////
    public function codorderplacedinapp($cart_group_id) {
            $access_token = $this->get_access_token("/home/byyu/public_html/admin/app/Traits/byyu-a656a-firebase-adminsdk-8ufnt-d9cbcb3439.json");

            $getorders = DB::table('orders')
            ->join('users','users.id','=','orders.user_id')
            ->join('address','address.address_id','=','orders.address_id')
            ->select('orders.*','users.id as user_id','users.name','users.country_code','users.user_phone','users.whatsapp_flag')
            ->where('group_cart_id', $cart_group_id)
            ->first(); 
            $user_name=$getorders->name;
            $user_id=$getorders->user_id;
            
            // $notification_title = "Hey ".$user_name.", your order is placed";
            // $notification_text="Order Successfully Placed: Your Order ID #".$cart_group_id.". All the orders will be delivered to you as per your chosen schedule.";
            
            // $notification_title = "Order Confirmation";
            // $notification_text="Your Order #".$cart_group_id." is confirmed and is currently being prepared for delivery!  Let's create special memories !";
            $notification_title = "Order Confirmation";

            $notification_text = "✅ Order #{$cart_group_id} confirmed! Your thoughtful gift is being prepared – we’ll notify you once it’s out for delivery.";
      
            $date = date('d-m-Y');
            
            
            $getDevice = DB::table('users')
            ->where('id', $user_id)
            ->select('fcm_token')
            ->first();
            $created_at = Carbon::now();
            
            if($getDevice){
            
            
            $getFcm = DB::table('fcm')
            ->first();
            
            $getFcmKey = $getFcm->server_key;
            $fcmUrl = 'https://fcm.googleapis.com/fcm/send';
            $token = $getDevice->fcm_token;
            
            //kaushal 
             $cartIds = DB::table('orders')
                ->where('group_cart_id', $cart_group_id)
                ->pluck('cart_id')
                ->toArray();
             
            // $response = $this->sendFCMNotification($access_token, $token,$notification_title,$notification_text);    
              $dataPayload = [
                'type' => 'order',
                'order_id' => $cart_group_id,
                 'cart_ids' => $cartIds,
                'screen' => 'order_confirmation'
            ];
            
            $response = $this->sendFCMNotification($access_token, $token,$notification_title,$notification_text, $dataPayload);    


            // $notification = [
            // 'title' => $notification_title,
            // 'body' => $notification_text,
            // 'sound' => true,
            // ];
            
            // $extraNotificationData = ["message" => $notification];
            
            // $fcmNotification = [
            // 'to'        => $token,
            // 'notification' => $notification,
            // 'data' => $extraNotificationData,
            // ];
            
            // $headers = [
            // 'Authorization: key='.$getFcmKey,
            // 'Content-Type: application/json'
            // ];
            
            // $ch = curl_init();
            // curl_setopt($ch, CURLOPT_URL,$fcmUrl);
            // curl_setopt($ch, CURLOPT_POST, true);
            // curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            // curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
            // $result = curl_exec($ch);
            // curl_close($ch);
            
            $dater=Carbon::now();
            $dd = DB::table('user_notification')
            ->insert(['user_id'=>$user_id,
            'noti_title'=>$notification_title,
            'noti_message'=>$notification_text,
             'order_id'=>$cart_group_id,
            'created_at'=> $dater]);
            
            // $results = json_decode($result);
            
            
        //================== Whatapp Order Placed ======================
        
        
        if($getorders->country_code !='971' || $getorders->whatsapp_flag == '1'){
        
        $apiDomain = "apisocial.telebu.com";
        $phoneNumber =$getorders->country_code."".$getorders->user_phone;
        $order_no="#".$cart_group_id;
        $url = "https://$apiDomain/whatsapp-api/v1.0/customer/97526/bot/fa1cdae0f5084303/template";
        $authorizationHeader = 'Authorization: Basic e922d557-4b8f-428e-84ed-3e53d1abf8dd-Hiz2rcH';
        $contentTypeHeader = 'Content-Type: application/json';
        
        $data = [
        'payload' => [
        'name' => 'order_confirmation',
        'components' => [
        [
        'type' => 'body',
        'parameters' => [
        [
        'type' => 'text',
        'text' => $order_no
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
        'phoneNumber' =>$phoneNumber
        ];
        
        $dataJson = json_encode($data);
        
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $dataJson);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array($authorizationHeader, $contentTypeHeader));
        
        $response = curl_exec($curl);
        curl_close($curl);

        }
        
                
          }
        }
          
    ///Order is Processing
    public function notificatonorderprocessing($cart_id) {
            
           $access_token = $this->get_access_token("/home/byyu/public_html/admin/app/Traits/byyu-a656a-firebase-adminsdk-8ufnt-d9cbcb3439.json");
           
            $getorders = DB::table('orders')
            ->join('users','users.id','=','orders.user_id')
            ->join('address','address.address_id','=','orders.address_id')
            ->select('orders.*','users.id as user_id','users.name','users.country_code','users.user_phone','users.whatsapp_flag')
            ->where('cart_id', $cart_id)
            ->first(); 
            $user_name=$getorders->name;
            $user_id=$getorders->user_id;
            $cart_group_id=$getorders->group_cart_id;
        
                // $notification_title = "Hey ".$user_name.", your order is processing";
                // $notification_text="Order is Processing: Your product id #".$cart_id.". All the orders will be delivered to you as per your chosen schedule.";
                
            $notification_title = "Order Processing";
            $notification_text="Your Order #".$cart_group_id." is on its way! It's being carefully processed to surprise your loved ones.";
            
                $date = date('d-m-Y');
                
        
                $getDevice = DB::table('users')
                         ->where('id', $user_id)
                        ->select('fcm_token')
                        ->first();
                    
                $created_at = Carbon::now();
        
                if($getDevice){
                $token = $getDevice->fcm_token;        
                $response = $this->sendFCMNotification($access_token, $token,$notification_title,$notification_text);    
                
                
                $getFcm = DB::table('fcm')
                            ->first();
                            
                $getFcmKey = $getFcm->server_key;
                $fcmUrl = 'https://fcm.googleapis.com/fcm/send';
                
                    
        
                    // $notification = [
                    //     'title' => $notification_title,
                    //     'body' => $notification_text,
                    //     'sound' => true,
                    // ];
                    
                    // $extraNotificationData = ["message" => $notification];
        
                    // $fcmNotification = [
                    //     'to'        => $token,
                    //     'notification' => $notification,
                    //     'data' => $extraNotificationData,
                    // ];
        
                    // $headers = [
                    //     'Authorization: key='.$getFcmKey,
                    //     'Content-Type: application/json'
                    // ];
        
                    // $ch = curl_init();
                    // curl_setopt($ch, CURLOPT_URL,$fcmUrl);
                    // curl_setopt($ch, CURLOPT_POST, true);
                    // curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                    // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    // curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
                    // $result = curl_exec($ch);
                    // curl_close($ch);
                    
             $dater=Carbon::now();
                $dd = DB::table('user_notification')
                    ->insert(['user_id'=>$user_id,
                     'noti_title'=>$notification_title,
                     'noti_message'=>$notification_text,
					 'created_at'=> $dater]);
                    
                // $results = json_decode($result);
                
            
        //================== Whatapp Order Processing ======================
        
            if($getorders->country_code !='971' || $getorders->whatsapp_flag == '1'){
            $apiDomain = "apisocial.telebu.com";
            $authorization = "e922d557-4b8f-428e-84ed-3e53d1abf8dd-Hiz2rcH";
            $phoneNumber =$getorders->country_code."".$getorders->user_phone;
            $order_no="#".$cart_group_id;
            $url = "https://$apiDomain/whatsapp-api/v1.0/customer/97526/bot/fa1cdae0f5084303/template";
            $data = [
            "payload" => [
            "name" => "order_processed",
            "components" => [
            [
            "type" => "body",
            "parameters" => [
            [
            "type" => "text",
            "text" => $order_no
            ],    
            [
            "type" => "text",
            "text" => $order_no
            ]
            ]
            ]
            ],
            "language" => [
            "code" => "en_US",
            "policy" => "deterministic"
            ],
            "namespace" => "a6c02894_961f_4256_9576_0ec72f2c48da"
            ],
            "phoneNumber" => $phoneNumber
            ];
            // Convert the data to JSON format
            $dataJson = json_encode($data);
            // Initialize cURL session
            $ch = curl_init();
            // Set the cURL options
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJson);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Basic $authorization",
            "Content-Type: application/json"
            ]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            // Execute the cURL request
            $response = curl_exec($ch);
            // Check for errors
            // if ($response === false) {
            // echo "cURL Error: " . curl_error($ch);
            // } else {
            // echo "Response: " . $response;
            // }
            // Close cURL session
            curl_close($ch);
            }


           }
          }
          
    ///Order is Ready For Pickup
    public function notificatonorderreadyforpickup($cart_id) {
            $access_token = $this->get_access_token("/home/byyu/public_html/admin/app/Traits/byyu-a656a-firebase-adminsdk-8ufnt-d9cbcb3439.json");
            
            $getorders = DB::table('orders')
            ->join('users','users.id','=','orders.user_id')
            ->join('address','address.address_id','=','orders.address_id')
            ->select('orders.*','users.id as user_id','users.name','users.country_code','users.user_phone','users.whatsapp_flag')
            ->where('cart_id', $cart_id)
            ->first(); 
            $user_name=$getorders->name;
            $user_id=$getorders->user_id;
            $cart_group_id=$getorders->group_cart_id;
        
                // $notification_title = "Hey ".$user_name.", your order is ready for pickup";
                // $notification_text = "Ready For Pickup: Your product id #".$cart_id." is ready for pickup";
                
            $notification_title = "Order Ready for Pickup";
            $notification_text="Your Order #".$cart_group_id." is ready for pickup! Get ready to welcome the happy surprise.";
            


                $date = date('d-m-Y');
                
        
                $getDevice = DB::table('users')
                         ->where('id', $user_id)
                        ->select('fcm_token')
                        ->first();
                     
                $created_at = Carbon::now();
        
                if($getDevice){
                $token = $getDevice->fcm_token;       
                $response = $this->sendFCMNotification($access_token, $token,$notification_title,$notification_text);
                
                $getFcm = DB::table('fcm')
                            ->first();
                            
                $getFcmKey = $getFcm->server_key;
                $fcmUrl = 'https://fcm.googleapis.com/fcm/send';
                
                    
        
                    // $notification = [
                    //     'title' => $notification_title,
                    //     'body' => $notification_text,
                    //     'sound' => true,
                    // ];
                    
                    // $extraNotificationData = ["message" => $notification];
        
                    // $fcmNotification = [
                    //     'to'        => $token,
                    //     'notification' => $notification,
                    //     'data' => $extraNotificationData,
                    // ];
        
                    // $headers = [
                    //     'Authorization: key='.$getFcmKey,
                    //     'Content-Type: application/json'
                    // ];
        
                    // $ch = curl_init();
                    // curl_setopt($ch, CURLOPT_URL,$fcmUrl);
                    // curl_setopt($ch, CURLOPT_POST, true);
                    // curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                    // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    // curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
                    // $result = curl_exec($ch);
                    // curl_close($ch);
                    
             $dater=Carbon::now();
                $dd = DB::table('user_notification')
                    ->insert(['user_id'=>$user_id,
                     'noti_title'=>$notification_title,
                     'noti_message'=>$notification_text,
					 'created_at'=> $dater]);
                    
                // $results = json_decode($result);
                
            //================== Whatapp Order Ready For Pickup  ======================
            
            if($getorders->country_code !='971' || $getorders->whatsapp_flag == '1'){
           /* $apiDomain = "apisocial.telebu.com";
            $authorization = "e922d557-4b8f-428e-84ed-3e53d1abf8dd-Hiz2rcH";
            $phoneNumber =$getorders->country_code."".$getorders->user_phone;
            $order_no="#".$cart_group_id;
            $url = "https://$apiDomain/whatsapp-api/v1.0/customer/97526/bot/fa1cdae0f5084303/template";
            $data = [
            "payload" => [
            "name" => "order_ready_pickup",
            "components" => [
            [
            "type" => "body",
            "parameters" => [
            [
            "type" => "text",
            "text" => $user_name
            ],     
            [
            "type" => "text",
            "text" => $order_no
            ]
            ]
            ]
            ],
            "language" => [
            "code" => "en_US",
            "policy" => "deterministic"
            ],
            "namespace" => "a6c02894_961f_4256_9576_0ec72f2c48da"
            ],
            "phoneNumber" => $phoneNumber
            ];
            // Convert data to JSON format
            $dataJson = json_encode($data);
            // Initialize cURL session
            $ch = curl_init();
            // Set the cURL options
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJson);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Basic $authorization",
            "Content-Type: application/json"
            ]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            
            // Execute the cURL request
            $response = curl_exec($ch);
            
            // // Check for errors
            // if ($response === false) {
            // echo "cURL Error: " . curl_error($ch);
            // } else {
            // echo "Response: " . $response;
            // }
            // Close cURL session
            curl_close($ch);*/
            }

            
            
            }
          }
          
    ///Order is Out For Delivery
    public function notificatonorderoutfordelivery($cart_id) {
            $access_token = $this->get_access_token("/home/byyu/public_html/admin/app/Traits/byyu-a656a-firebase-adminsdk-8ufnt-d9cbcb3439.json");
            
            $getorders = DB::table('orders')
            ->join('users','users.id','=','orders.user_id')
            ->join('address','address.address_id','=','orders.address_id')
            ->select('orders.*','users.id as user_id','users.name','users.country_code','users.user_phone','users.whatsapp_flag')
            ->where('cart_id', $cart_id)
            ->first(); 
            $user_name=$getorders->name;
            $user_id=$getorders->user_id;
            $cart_group_id=$getorders->group_cart_id;
        
                // $notification_title = "Hey ".$user_name.", your order is out for delivery";
                // $notification_text = "Out For Delivery: Your product id #".$cart_id." is out for delivery";

            // $notification_title = "Order Out for Delivery";
            // $notification_text="Your Order #".$cart_group_id." is out for delivery! Let's get ready for a surprise!";
             $notification_title = "🚚 Out for Delivery";
              $notification_text = "Your BYYU order #{$cart_group_id} is out for delivery! Stay tuned - your surprise is almost there.💝";


                $date = date('d-m-Y');
                
        
                $getDevice = DB::table('users')
                         ->where('id', $user_id)
                        ->select('fcm_token')
                        ->first();
                       
                $created_at = Carbon::now();
        
                if($getDevice){
                $token = $getDevice->fcm_token;         
                $response = $this->sendFCMNotification($access_token, $token,$notification_title,$notification_text);
                \Log::info('fcm res', ['response' => $response]);
                
                $getFcm = DB::table('fcm')
                            ->first();
                            
                $getFcmKey = $getFcm->server_key;
                $fcmUrl = 'https://fcm.googleapis.com/fcm/send';
                
                    
        
                    // $notification = [
                    //     'title' => $notification_title,
                    //     'body' => $notification_text,
                    //     'sound' => true,
                    // ];
                    
                    // $extraNotificationData = ["message" => $notification];
        
                    // $fcmNotification = [
                    //     'to'        => $token,
                    //     'notification' => $notification,
                    //     'data' => $extraNotificationData,
                    // ];
        
                    // $headers = [
                    //     'Authorization: key='.$getFcmKey,
                    //     'Content-Type: application/json'
                    // ];
        
                    // $ch = curl_init();
                    // curl_setopt($ch, CURLOPT_URL,$fcmUrl);
                    // curl_setopt($ch, CURLOPT_POST, true);
                    // curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                    // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    // curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
                    // $result = curl_exec($ch);
                    // curl_close($ch);
                    
             $dater=Carbon::now();
                $dd = DB::table('user_notification')
                    ->insert(['user_id'=>$user_id,
                     'noti_title'=>$notification_title,
                     'noti_message'=>$notification_text,
					 'created_at'=> $dater]);
                    
                // $results = json_decode($result);
                
        //================== Whatapp Order Out For Delivery  ======================
        
            if($getorders->country_code !='971' || $getorders->whatsapp_flag == '1'){
            $apiDomain = "apisocial.telebu.com";
            $authorization = "e922d557-4b8f-428e-84ed-3e53d1abf8dd-Hiz2rcH";
            $phoneNumber =$getorders->country_code."".$getorders->user_phone;
            $order_no="#".$cart_group_id;
            $url = "https://$apiDomain/whatsapp-api/v1.0/customer/97526/bot/fa1cdae0f5084303/template";
            
            $data = [
            "payload" => [
            "name" => "order_out_for_delivery",
            "components" => [
            [
            "type" => "body",
            "parameters" => [
            [
            "type" => "text",
            "text" => $user_name
            ],     
            [
            "type" => "text",
            "text" => $order_no
            ]
            ]
            ]
            ],
            "language" => [
            "code" => "en_US",
            "policy" => "deterministic"
            ],
            "namespace" => "a6c02894_961f_4256_9576_0ec72f2c48da"
            ],
            "phoneNumber" => $phoneNumber
            ];
            
            // Convert data to JSON format
            $dataJson = json_encode($data);
            // Initialize cURL session
            $ch = curl_init();
            // Set the cURL options
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJson);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Basic $authorization",
            "Content-Type: application/json"
            ]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            
            // Execute the cURL request
            $response = curl_exec($ch);
            
            // // Check for errors
            // if ($response === false) {
            // echo "cURL Error: " . curl_error($ch);
            // } else {
            // echo "Response: " . $response;
            // }
            
            // Close cURL session
            curl_close($ch);
            }

        }
    }
          
    ///Order is Completed
    public function notificatonordercompleted($cart_id) {
            $access_token = $this->get_access_token("/home/byyu/public_html/admin/app/Traits/byyu-a656a-firebase-adminsdk-8ufnt-d9cbcb3439.json");
            
            $getorders = DB::table('orders')
            ->join('users','users.id','=','orders.user_id')
            ->join('address','address.address_id','=','orders.address_id')
            ->select('orders.*','users.id as user_id','users.name','users.country_code','users.user_phone','users.whatsapp_flag')
            ->where('cart_id', $cart_id)
            ->first(); 
            $user_name=$getorders->name;
            $user_id=$getorders->user_id;
            $cart_group_id=$getorders->group_cart_id;
        
                // $notification_title = "Hey ".$user_name.", your order has been delivered";
                // $notification_text = "Delivery Completed: Your product id #".$cart_id." is delivered successfully";
                
                // $notification_title = "Order Delivered";
                // $notification_text="Your Order #".$cart_group_id." has been delivered! Thanks for letting byyu create special moments for you :-)";
                
                $notification_title = "🎉 Delivered with Love";
                $notification_text = "Your BYYU order #{$cart_group_id} has been delivered! Thank you for spreading joy through gifts. 🤎";


                $date = date('d-m-Y');
                
        
                $getDevice = DB::table('users')
                         ->where('id', $user_id)
                        ->select('fcm_token')
                        ->first();
                   
                $created_at = Carbon::now();
        
                if($getDevice){
                $token = $getDevice->fcm_token;             
                $response = $this->sendFCMNotification($access_token, $token,$notification_title,$notification_text);
                
                $getFcm = DB::table('fcm')
                            ->first();
                            
                $getFcmKey = $getFcm->server_key;
                $fcmUrl = 'https://fcm.googleapis.com/fcm/send';
                
                    
        
                    // $notification = [
                    //     'title' => $notification_title,
                    //     'body' => $notification_text,
                    //     'sound' => true,
                    // ];
                    
                    // $extraNotificationData = ["message" => $notification];
        
                    // $fcmNotification = [
                    //     'to'        => $token,
                    //     'notification' => $notification,
                    //     'data' => $extraNotificationData,
                    // ];
        
                    // $headers = [
                    //     'Authorization: key='.$getFcmKey,
                    //     'Content-Type: application/json'
                    // ];
        
                    // $ch = curl_init();
                    // curl_setopt($ch, CURLOPT_URL,$fcmUrl);
                    // curl_setopt($ch, CURLOPT_POST, true);
                    // curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                    // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    // curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
                    // $result = curl_exec($ch);
                    // curl_close($ch);
                    
             $dater=Carbon::now();
                $dd = DB::table('user_notification')
                    ->insert(['user_id'=>$user_id,
                     'noti_title'=>$notification_title,
                     'noti_message'=>$notification_text,
					 'created_at'=> $dater]);
                    
                // $results = json_decode($result);
                
    //================== Whatapp Order Completed  ======================
    
                if($getorders->country_code !='971' || $getorders->whatsapp_flag == '1'){
                $apiDomain = "apisocial.telebu.com";
                $phoneNumber =$getorders->country_code."".$getorders->user_phone;
                $order_no="#".$cart_group_id;
                $url = "https://$apiDomain/whatsapp-api/v1.0/customer/97526/bot/fa1cdae0f5084303/template";
                $authorizationHeader = 'Authorization: Basic e922d557-4b8f-428e-84ed-3e53d1abf8dd-Hiz2rcH';
                $contentTypeHeader = 'Content-Type: application/json';
                
                $data = [
                'payload' => [
                'name'=>'delivered_template',
                'components' => [
                [
                'type' => 'body',
                'parameters' => [
                [
                'type' => 'text',
                'text' => $order_no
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
                'phoneNumber' =>$phoneNumber
                ];
                
                $dataJson = json_encode($data);
                
                $curl = curl_init($url);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $dataJson);
                curl_setopt($curl, CURLOPT_HTTPHEADER, array($authorizationHeader, $contentTypeHeader));
                
                $response = curl_exec($curl);
                curl_close($curl);
            }
    
        
                
                }
          }
          
    ///Refund Orders
    public function notificatonorderrefund($cart_id) {
            $access_token = $this->get_access_token("/home/byyu/public_html/admin/app/Traits/byyu-a656a-firebase-adminsdk-8ufnt-d9cbcb3439.json");
            
            $getorders = DB::table('orders')
            ->join('users','users.id','=','orders.user_id')
            ->join('address','address.address_id','=','orders.address_id')
            ->select('orders.*','users.id as user_id','users.name','users.country_code','users.user_phone','users.whatsapp_flag')
            ->where('cart_id', $cart_id)
            ->first(); 
            $user_name=$getorders->name;
            $user_id=$getorders->user_id;
            $cart_group_id=$getorders->group_cart_id;
        
                // $notification_title = "Hey ".$user_name.", your order amount has been refunded";
                // $notification_text = "Refund Order: Your product id #".$cart_id." amount has been refunded successfully";
                
                $notification_title = "Order Refunded";
                $notification_text="Refund for your order #".$cart_group_id." has been processed. The amount will be credited back via the original payment method in 3-4 days";


                $date = date('d-m-Y');
                
        
                $getDevice = DB::table('users')
                         ->where('id', $user_id)
                        ->select('fcm_token')
                        ->first();
                    
                $created_at = Carbon::now();
        
                if($getDevice){
                $token = $getDevice->fcm_token;            
                $response = $this->sendFCMNotification($access_token, $token,$notification_title,$notification_text);
                
                $getFcm = DB::table('fcm')
                            ->first();
                            
                $getFcmKey = $getFcm->server_key;
                $fcmUrl = 'https://fcm.googleapis.com/fcm/send';
                
                    
        
                    // $notification = [
                    //     'title' => $notification_title,
                    //     'body' => $notification_text,
                    //     'sound' => true,
                    // ];
                    
                    // $extraNotificationData = ["message" => $notification];
        
                    // $fcmNotification = [
                    //     'to'        => $token,
                    //     'notification' => $notification,
                    //     'data' => $extraNotificationData,
                    // ];
        
                    // $headers = [
                    //     'Authorization: key='.$getFcmKey,
                    //     'Content-Type: application/json'
                    // ];
        
                    // $ch = curl_init();
                    // curl_setopt($ch, CURLOPT_URL,$fcmUrl);
                    // curl_setopt($ch, CURLOPT_POST, true);
                    // curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                    // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    // curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
                    // $result = curl_exec($ch);
                    // curl_close($ch);
                    
             $dater=Carbon::now();
                $dd = DB::table('user_notification')
                    ->insert(['user_id'=>$user_id,
                     'noti_title'=>$notification_title,
                     'noti_message'=>$notification_text,
					 'created_at'=> $dater]);
                    
                // $results = json_decode($result);
                
                //================== Whatapp Order Refund  ======================
                if($getorders->country_code !='971' || $getorders->whatsapp_flag == '1'){
                $apiDomain = "apisocial.telebu.com";
                $phoneNumber =$getorders->country_code."".$getorders->user_phone;
                $order_no="#".$cart_group_id;
                $url = "https://$apiDomain/whatsapp-api/v1.0/customer/97526/bot/fa1cdae0f5084303/template";
                $authorizationHeader = 'Authorization: Basic e922d557-4b8f-428e-84ed-3e53d1abf8dd-Hiz2rcH';
                $contentTypeHeader = 'Content-Type: application/json';
                
                $data = [
                'payload' => [
                'name' => 'order_refund',
                'components' => [
                [
                'type' => 'body',
                'parameters' => [
                [
                'type' => 'text',
                'text' => $order_no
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
                'phoneNumber' =>$phoneNumber
                ];
                
                $dataJson = json_encode($data);
                
                $curl = curl_init($url);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $dataJson);
                curl_setopt($curl, CURLOPT_HTTPHEADER, array($authorizationHeader, $contentTypeHeader));
                
                $response = curl_exec($curl);
                curl_close($curl);
                }

        
        
                }
          }
          
    ///Order is Cancelled
    public function notificatonordercancelled($cart_id) {
            $access_token = $this->get_access_token("/home/byyu/public_html/admin/app/Traits/byyu-a656a-firebase-adminsdk-8ufnt-d9cbcb3439.json");       
            $getorders = DB::table('orders')
            ->join('users','users.id','=','orders.user_id')
            ->join('address','address.address_id','=','orders.address_id')
            ->select('orders.*','users.id as user_id','users.name','users.country_code','users.user_phone','users.whatsapp_flag')
            ->where('cart_id', $cart_id)
            ->first(); 
            $user_name=$getorders->name;
            $user_id=$getorders->user_id;
            $cart_group_id=$getorders->group_cart_id;
        
                // $notification_title = "Hey ".$user_name.", your order has been cancelled";
                // $notification_text = "Order is Cancelled: Your product id #".$cart_id.". has been cancelled successfully";

                $notification_title = "Order Cancelled";
                $notification_text="We regret to hear that your order #".$cart_group_id." has been canceled. We will fix it and will be able to assist you in gifting in the near future";

                $date = date('d-m-Y');
                
        
                $getDevice = DB::table('users')
                         ->where('id', $user_id)
                        ->select('fcm_token')
                        ->first();
                     
                $created_at = Carbon::now();
        
                if($getDevice){
                $token = $getDevice->fcm_token;           
                $response = $this->sendFCMNotification($access_token, $token,$notification_title,$notification_text);
                
                $getFcm = DB::table('fcm')
                            ->first();
                            
                $getFcmKey = $getFcm->server_key;
                $fcmUrl = 'https://fcm.googleapis.com/fcm/send';
                
                    
        
                    // $notification = [
                    //     'title' => $notification_title,
                    //     'body' => $notification_text,
                    //     'sound' => true,
                    // ];
                    
                    // $extraNotificationData = ["message" => $notification];
        
                    // $fcmNotification = [
                    //     'to'        => $token,
                    //     'notification' => $notification,
                    //     'data' => $extraNotificationData,
                    // ];
        
                    // $headers = [
                    //     'Authorization: key='.$getFcmKey,
                    //     'Content-Type: application/json'
                    // ];
        
                    // $ch = curl_init();
                    // curl_setopt($ch, CURLOPT_URL,$fcmUrl);
                    // curl_setopt($ch, CURLOPT_POST, true);
                    // curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                    // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    // curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
                    // $result = curl_exec($ch);
                    // curl_close($ch);
                    
             $dater=Carbon::now();
                $dd = DB::table('user_notification')
                    ->insert(['user_id'=>$user_id,
                     'noti_title'=>$notification_title,
                     'noti_message'=>$notification_text,
					 'created_at'=> $dater]);
                    
                // $results = json_decode($result);
                
        //================== Whatapp Order Cancelled  ======================
        
                if($getorders->country_code !='971' || $getorders->whatsapp_flag == '1'){
                $apiDomain = "apisocial.telebu.com";
                $phoneNumber =$getorders->country_code."".$getorders->user_phone;
                $order_no="#".$cart_group_id;
                $url = "https://$apiDomain/whatsapp-api/v1.0/customer/97526/bot/fa1cdae0f5084303/template";
                $authorizationHeader = 'Authorization: Basic e922d557-4b8f-428e-84ed-3e53d1abf8dd-Hiz2rcH';
                $contentTypeHeader = 'Content-Type: application/json';
                
                $data = [
                'payload' => [
                'name' => 'order_cancellation',
                'components' => [
                [
                'type' => 'body',
                'parameters' => [
                [
                'type' => 'text',
                'text' => $order_no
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
                'phoneNumber' =>$phoneNumber
                ];
                
                $dataJson = json_encode($data);
                
                $curl = curl_init($url);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $dataJson);
                curl_setopt($curl, CURLOPT_HTTPHEADER, array($authorizationHeader, $contentTypeHeader));
                
                $response = curl_exec($curl);
                curl_close($curl);
                
                
                }
                
                }
          }
    
    // Notification cart item 24 hours   
    public function forgotOrderNotification($userid,$store_order_id){
        $access_token = $this->get_access_token("/home/byyu/public_html/admin/app/Traits/byyu-a656a-firebase-adminsdk-8ufnt-d9cbcb3439.json");
        
        // $notification_title = "Reminder: Items Left in Your Cart";
        // $notification_text = "OOPS! You left something in your cart. we want to make sure you get all what you’re looking for, check your cart and place order now.";
        
         $notification_title = "Don’t let this moment slip away!";
        $notification_text = "Items in your cart are almost gone. Checkout now before they sell out."
;
        $date = date('d-m-Y');      
        $getDevice = DB::table('users')
                    ->where('id', $userid)
                    ->select('fcm_token')
                    ->first();
        
        
        $created_at = Carbon::now();

        if($getDevice){
            $token = $getDevice->fcm_token;
            $response = $this->sendFCMNotification($access_token, $token,$notification_title,$notification_text);
            
            $getFcm = DB::table('fcm')
                        ->first();
                        
            $getFcmKey = $getFcm->server_key;
            $fcmUrl = 'https://fcm.googleapis.com/fcm/send';
        
            

            // $notification = [
            //     'title' => $notification_title,
            //     'body' => $notification_text,
            //     'sound' => true,
            // ];
           
            // $extraNotificationData = ["message" => $notification];

            // $fcmNotification = [
            //     'to'        => $token,
            //     'notification' => $notification,
            //     'data' => $extraNotificationData,
            // ];

            // $headers = [
            //     'Authorization: key='.$getFcmKey,
            //     'Content-Type: application/json'
            // ];

            // $ch = curl_init();
            // curl_setopt($ch, CURLOPT_URL,$fcmUrl);
            // curl_setopt($ch, CURLOPT_POST, true);
            // curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            // curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
            // $result = curl_exec($ch);
            // curl_close($ch);
            
            $dater=Carbon::now();
            
            $dd = DB::table('user_notification')
                ->insert(['user_id'=>$userid,
                    'noti_title'=>$notification_title,
                    'noti_message'=>$notification_text,
                    'created_at'=>$dater]);
                    
            $users = DB::table('store_orders')
            ->where('store_approval',$userid)
            ->where('order_cart_id','incart')
            ->update(['incart_noti'=>2]);      
                    
                
            // $results = json_decode($result);
        }
    }    
         
    // Notification wishlist item 24 hours   
    public function wishlistforgotOrderNotification($userid,$store_order_id){
        $access_token = $this->get_access_token("/home/byyu/public_html/admin/app/Traits/byyu-a656a-firebase-adminsdk-8ufnt-d9cbcb3439.json");
        
        $notification_title = "";
        $notification_text = "OOPS! You left something in your wishlist. We want to make sure you get all what you’re looking for, check your wishlist and place order now.";
        $date = date('d-m-Y');      
        $getDevice = DB::table('users')
                    ->where('id', $userid)
                    ->select('fcm_token')
                    ->first();
        
        $created_at = Carbon::now();

        if($getDevice){
        $token = $getDevice->fcm_token;        
        $response = $this->sendFCMNotification($access_token, $token,$notification_title,$notification_text);
        
        $getFcm = DB::table('fcm')
                    ->first();
                    
        $getFcmKey = $getFcm->server_key;
        $fcmUrl = 'https://fcm.googleapis.com/fcm/send';
        
            

            // $notification = [
            //     // 'title' => $notification_title,
            //     'body' => $notification_text,
            //     'sound' => true,
            // ];
           
            // $extraNotificationData = ["message" => $notification];

            // $fcmNotification = [
            //     'to'        => $token,
            //     'notification' => $notification,
            //     'data' => $extraNotificationData,
            // ];

            // $headers = [
            //     'Authorization: key='.$getFcmKey,
            //     'Content-Type: application/json'
            // ];

            // $ch = curl_init();
            // curl_setopt($ch, CURLOPT_URL,$fcmUrl);
            // curl_setopt($ch, CURLOPT_POST, true);
            // curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            // curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
            // $result = curl_exec($ch);
            // curl_close($ch);
            
            $dater=Carbon::now();
            
            $dd = DB::table('user_notification')
                ->insert(['user_id'=>$userid,
                    'noti_title'=>'',
                    'noti_message'=>$notification_text,
                    'created_at'=>$dater]);
                    
            $users = DB::table('wishlist')
            ->where('wish_id',$store_order_id)
            ->update(['incart_noti'=>2]);      
                    
                
            // $results = json_decode($result);
        }
    } 
    
    // Notification wishlist item 24 hours   
    public function celebration3daysNoti($userid,$celebrationid){
        $access_token = $this->get_access_token("/home/byyu/public_html/admin/app/Traits/byyu-a656a-firebase-adminsdk-8ufnt-d9cbcb3439.json");
        
        $getcelebration3daysNoti = DB::table('tbl_user_members')
        ->where('id', $celebrationid)
        ->first();
        $notification_title = $getcelebration3daysNoti->celebration_name." Reminder";
        if($getcelebration3daysNoti->celebration_name == 'Birthday'){    
        $notification_text = "Reminder: ".$getcelebration3daysNoti->name." Birthday is Coming Up Soon!, Don't Miss the Chance to Send Your Warm Wishes and Make Their Day Extra Special!";
        }
        
        if($getcelebration3daysNoti->celebration_name == 'Anniversary'){    
        $notification_text = "Reminder: ".$getcelebration3daysNoti->name." Anniversary is Around the Corner!, Take the Time to Celebrate Their Love and Cherish the Special Moments Together! ";
        }
        
        $date = date('d-m-Y');      
        $getDevice = DB::table('users')
                    ->where('id', $userid)
                    ->select('fcm_token')
                    ->first();
        
        $created_at = Carbon::now();

        if($getDevice){
        $token = $getDevice->fcm_token;    
        $response = $this->sendFCMNotification($access_token, $token,$notification_title,$notification_text);
        $getFcm = DB::table('fcm')
                    ->first();
                    
        $getFcmKey = $getFcm->server_key;
        $fcmUrl = 'https://fcm.googleapis.com/fcm/send';
        
            

            // $notification = [
            //     'title' => $notification_title,
            //     'body' => $notification_text,
            //     'sound' => true,
            // ];
           
            // $extraNotificationData = ["message" => $notification];

            // $fcmNotification = [
            //     'to'        => $token,
            //     'notification' => $notification,
            //     'data' => $extraNotificationData,
            // ];

            // $headers = [
            //     'Authorization: key='.$getFcmKey,
            //     'Content-Type: application/json'
            // ];

            // $ch = curl_init();
            // curl_setopt($ch, CURLOPT_URL,$fcmUrl);
            // curl_setopt($ch, CURLOPT_POST, true);
            // curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            // curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
            // $result = curl_exec($ch);
            // curl_close($ch);
            
            $dater=Carbon::now();
            
            $dd = DB::table('user_notification')
                ->insert(['user_id'=>$userid,
                    'noti_title'=>$notification_title,
                    'noti_message'=>$notification_text,
                    'created_at'=>$dater]);
                    
            // $users = DB::table('wishlist')
            // ->where('wish_id',$store_order_id)
            // ->update(['incart_noti'=>2]);      
                    
                
            // $results = json_decode($result);
        }
    } 
    
    
    // Notification wishlist item 24 hours   
    public function giftcard7daysNoti($userid){
        $access_token = $this->get_access_token("/home/byyu/public_html/admin/app/Traits/byyu-a656a-firebase-adminsdk-8ufnt-d9cbcb3439.json");
       
        $notification_title ="Gift Card Expiry Reminder";
        $notification_text = "Reminder:  Your Gift Card is Expiring Soon! Act Now!";

        $date = date('d-m-Y');      
        $getDevice = DB::table('users')
                    ->where('id', $userid)
                    ->select('fcm_token')
                    ->first();
        
        $created_at = Carbon::now();

        if($getDevice){
        $token = $getDevice->fcm_token;        
        $response = $this->sendFCMNotification($access_token, $token,$notification_title,$notification_text);
        
        $getFcm = DB::table('fcm')
                    ->first();
                    
        $getFcmKey = $getFcm->server_key;
        $fcmUrl = 'https://fcm.googleapis.com/fcm/send';
        
            

            // $notification = [
            //     'title' => $notification_title,
            //     'body' => $notification_text,
            //     'sound' => true,
            // ];
           
            // $extraNotificationData = ["message" => $notification];

            // $fcmNotification = [
            //     'to'        => $token,
            //     'notification' => $notification,
            //     'data' => $extraNotificationData,
            // ];

            // $headers = [
            //     'Authorization: key='.$getFcmKey,
            //     'Content-Type: application/json'
            // ];

            // $ch = curl_init();
            // curl_setopt($ch, CURLOPT_URL,$fcmUrl);
            // curl_setopt($ch, CURLOPT_POST, true);
            // curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            // curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
            // $result = curl_exec($ch);
            // curl_close($ch);
            
            $dater=Carbon::now();
            
            $dd = DB::table('user_notification')
                ->insert(['user_id'=>$userid,
                    'noti_title'=>$notification_title,
                    'noti_message'=>$notification_text,
                    'created_at'=>$dater]);
                    
            // $users = DB::table('wishlist')
            // ->where('wish_id',$store_order_id)
            // ->update(['incart_noti'=>2]);      
                    
                
            // $results = json_decode($result);
        }
    } 
    
    function sendFCMNotification($access_token, $token,$title,$message) {
        $url = "https://fcm.googleapis.com/v1/projects/byyu-a656a/messages:send";
        $data = [
            'message' => [
                "token" => $token,
                "notification"=> [
                    "title"=> $title,
                    "body"=> $message
                ]
            ]
        ];
        $options = array(
            CURLOPT_URL => $url,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => array(
                "Authorization: Bearer " . $access_token,
                "Content-Type: application/json",
            ),
            CURLOPT_POSTFIELDS => json_encode($data),
        );
        $curl = curl_init();
        curl_setopt_array($curl, $options);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($curl);
        curl_close($curl);
        return $response;
    }
    
    
    
    function sendTestNotification($userid){
        $access_token = $this->get_access_token("/home/byyu/public_html/admin/app/Traits/byyu-a656a-firebase-adminsdk-8ufnt-d9cbcb3439.json");
       
        $notification_title ="Gift Card Expiry Reminder";
        $notification_text = "Reminder:  Your Gift Card is Expiring Soon! Act Now!";

        $date = date('d-m-Y');      
        $getDevice = DB::table('users')
                    ->where('id', $userid)
                    ->select('fcm_token')
                    ->first();
        
        
        $created_at = Carbon::now();

        if($getDevice){
        $token = $getDevice->fcm_token;
        $response = $this->sendFCMNotification($access_token, $token,$notification_title,$notification_text);
        //echo $response . '<br>';    
        
        $dater=Carbon::now();
        
        $dd = DB::table('user_notification')
            ->insert(['user_id'=>$userid,
                'noti_title'=>$notification_title,
                'noti_message'=>$notification_text,
                'created_at'=>$dater]);
       
        }


    }
          
          
             
}