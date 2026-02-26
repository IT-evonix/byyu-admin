<?php

namespace App\Traits;

use App\User;
use App\Partner;
use App\WebSetting;
use DB;
use Twilio\Rest\Client;

trait SendSms {
 
     public function ordersuccessfull($cart_group_id,$user_phone) {
        $countrycode =DB::table('country_code')
                     ->first();
		$currency = DB::table('currency')
                  ->first();	
                  
        $user_details =DB::table('users')
        ->where('user_phone','=',$user_phone)
        ->first();           
            
    if($user_details->whatsapp_flag != '1' && (@$user_details->country_code =='971' || @$user_details->country_code =='+971') ) 
     {   
        $totalMRP = DB::table('orders')->where('group_cart_id', $cart_group_id)->sum('total_products_mrp');
        $username=$user_details->name;
        // $getInvitationMsg ="Hello,".$username."! Your order #".$cart_group_id." worth AED ".$totalMRP." is confirmed and is currently being processed. Thank you for choosing byyu !";
                $getInvitationMsg = "Hi ".$username.", your BYYU order #".$cart_group_id." is confirmed! Weâ€™re preparing your beautiful gift with love. ðŸ¤Ž â€“ Team BYYU";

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
                            'mobiles' => $countrycode->country_code.$user_phone,
                            'message' => $message1,
                            'sender' => $senderId,
                            'route' => $route,
							'DLT_TE_ID'=>1207162370396674321
                        );
        
                        $url="https://control.msg91.com/api/sendhttp.php";
        
                        $ch = curl_init();
                        curl_setopt_array($ch, array(
                            CURLOPT_URL => $url,
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_POST => true,
                            CURLOPT_POSTFIELDS => $postData
                        ));

                //Ignore SSL certificate verification
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

                //get response
                $output = curl_exec($ch);

                curl_close($ch);
        }
        else if($smsby->smartvision == 1)
        {

            $user_name="developer@Byyu.com";
            $password="Byyu@54321#";
            $api_key="C2004469656b020880d071.35224989";
            $Contacts=$user_details->country_code."".$user_phone;
            $SenderId="byyu";
            $message=$getInvitationMsg; 
            $url="https://customers.smartvision.ae/sms/smsapi?api_key=".$api_key."&type=text&contacts=".$Contacts."&senderid=".$SenderId."&msg=".urlencode($getInvitationMsg);
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            curl_close($ch);
            
            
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
        $user ='+'.$countrycode->country_code.$user_phone;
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
                
    }
    
     public function ordercompletedsms($cart_group_id,$user_phone)  {
         
         $user_details =DB::table('users')
        ->where('user_phone','=',$user_phone)
        ->first();  
         $user_name = $user_details->name;
    if($user_details->whatsapp_flag != '1' && (@$user_details->country_code =='971' || @$user_details->country_code =='+971')) 
     { 
         $countrycode =DB::table('country_code')
                     ->first();
         
        // $getInvitationMsg="Your order #".$cart_group_id." has been delivered. Thanks for celebrating your special moment with byyu !";
         $getInvitationMsg = "Hi ".$user_name.", your BYYU order #".$cart_group_id." has been delivered successfully! Hope it brought smiles & joy. ðŸ¤Ž Thank you for gifting with BYYU. - Team BYYU";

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
                            'mobiles' => $countrycode->country_code.$user_phone,
                            'message' => $message1,
                            'sender' => $senderId,
                            'route' => $route,
							'DLT_TE_ID'=>1207162370396674321
                        );
        
                        $url="https://control.msg91.com/api/sendhttp.php";
        
                        $ch = curl_init();
                        curl_setopt_array($ch, array(
                            CURLOPT_URL => $url,
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_POST => true,
                            CURLOPT_POSTFIELDS => $postData
                        ));

                //Ignore SSL certificate verification
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

                //get response
                $output = curl_exec($ch);

                curl_close($ch);
        }

        else if($smsby->smartvision == 1)
        {
            $user_name="developer@Byyu.com";
            $password="Byyu@54321#";
            $api_key="C2004469656b020880d071.35224989";
            $Contacts=$user_details->country_code."".$user_phone;
            $SenderId="byyu";
            $message=$getInvitationMsg; 
            $url="https://customers.smartvision.ae/sms/smsapi?api_key=".$api_key."&type=text&contacts=".$Contacts."&senderid=".$SenderId."&msg=".urlencode($message);
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            curl_close($ch);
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
    }
    
     public function otpmsg($otpval,$user_phone) {
         
         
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
            
            // $apiUrl = "https://apisocial.telebu.com/whatsapp-api/v1.0/customer/97526/bot/fa1cdae0f5084303/template";
            // $data = [
            // "payload" => [
            // "name" => "byyuotp",
            // "components" => [
            // [
            // "type" => "body",
            // "parameters" => [
            // [
            // "type" => "text",
            // "text" => $otpval
            // ]
            // ]
            // ],
            // [
            // "type" => "button",
            // "sub_type" => "url",
            // "index" => 0,
            // "parameters" => [
            // [
            // "type" => "text",
            // "text" => "Copy"
            // ]
            // ]
            // ]
            // ],
            // "language" => [
            // "code" => "en",
            // "policy" => "deterministic"
            // ],
            // "namespace" => "b9709dc7_552f_4dd9_a553_63551cacd8c7"
            // ],
            // "phoneNumber" => $Contacts
            // ];
            
            // $headers = [
            // "Authorization: Basic e922d557-4b8f-428e-84ed-3e53d1abf8dd-Hiz2rcH",
            // "Content-Type: application/json"
            // ];
            // $ch = curl_init($apiUrl);
            // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            // curl_setopt($ch, CURLOPT_POST, true);
            // curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            // curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            // $response = curl_exec($ch);
            // // if (curl_errno($ch)) {
            // // // echo 'Telebu Error: ' . curl_error($ch);
            // // } else {
            // // // echo 'Telebu Response: ' . $response;
            // // }
            // curl_close($ch);
            
            $curl = curl_init();
            
            curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.gupshup.io/wa/api/v1/template/msg",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => http_build_query([
            "channel"     => "whatsapp",
            "source"      => "971523487661",
            "destination" => $Contacts, // Replace with actual phone number
            "src.name"    => "hUrNL6AkFQuv5RvnMS6KReKd",
            "template"    => json_encode([
            "id"     => "b187660b-280f-4824-af76-17ba2cf0fc1b",
            "params" => [$otpval, $otpval]
            ])
            ]),
            CURLOPT_HTTPHEADER => [
            "Cache-Control: no-cache",
            "Content-Type: application/x-www-form-urlencoded",
            "apikey: ikrrh7pgyciss2xvbactoxknsqbfwp5x",
            "cache-control: no-cache"
            ],
            ]);
            
            $response = curl_exec($curl);
            $err = curl_error($curl);
            
            curl_close($curl);
            
            if ($err) {
            // echo "cURL Error #:" . $err;
            } else {
            // echo $response;
            }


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

//   public function otpmsg($otpval,$user_phone) {
         
         
//         $countrycode =DB::table('country_code')
//         ->first(); 
        
        
//         $user_details =DB::table('users')
//         ->where('user_phone','=',$user_phone)
//         ->first();              

//         //  dd($countrycode);           
//         $getInvitationMsg = "Your OTP for byyu account is: {$otpval} This will be valid for 5 mins"; 
//         $smsby =  DB::table('smsby')
//               ->first();
//         if($smsby->status==1 || $smsby->smartvision == 1){

//         if($smsby->msg91==1){       
//          $sms_api_key=  DB::table('msg91')
//     	              ->select('api_key', 'sender_id')
//                       ->first();
//                         $api_key = $sms_api_key->api_key;
//                         $sender_id = $sms_api_key->sender_id;
//                         $getAuthKey = $api_key;
//                         $getSenderId = $sender_id;
                        
//                         $authKey = $getAuthKey;
//                         $senderId = $getSenderId;
//                         $message1 = $getInvitationMsg;
//                         $route = "4";
//                         $postData = array(
//                             'authkey' => $authKey,
//                             'mobiles' => "91".$user_phone,
//                             'message' => $message1,
//                             'sender' => $sender_id,
//                             'route' => $route,
//                             'DLT_TE_ID'=>1207162370396674321
//                         );
        
//                       $url="http://api.msg91.com/api/sendhttp.php";
//         // init the resource
//         $ch = curl_init();
//         curl_setopt_array($ch, array(
//             CURLOPT_URL => $url,
//             CURLOPT_RETURNTRANSFER => true,
//             CURLOPT_POST => true,
//             CURLOPT_POSTFIELDS => $postData
//             //,CURLOPT_FOLLOWLOCATION => true
//         ));
//         //Ignore SSL certificate verification
//         curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
//         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
//         //get response
//         $output = curl_exec($ch);
//       print_r($output);die();
//         //Print error if any
//         if(curl_errno($ch))
//         {
//             return false;
//         }
//         curl_close($ch);
//         return true;
               
//         }
        
//         else if($smsby->smartvision == 1)
//         {
          
//             $Contacts=$user_details->country_code."".$user_phone; 
//             if($user_details->whatsapp_flag != '1' && (@$user_details->country_code =='971' || @$user_details->country_code =='+971')) 
//             {
//             $user_name="developer@Byyu.com";
//             $password="Byyu@54321#";
//             $api_key="C2004469656b020880d071.35224989";
            
//             $SenderId="byyu";
//             $message="Your ultimate shopping experience begins in a few seconds! Your OTP to access your profile is $otpval ISPD3gfhC72"; 
//             $url="https://customers.smartvision.ae/sms/smsapi?api_key=".$api_key."&type=text&contacts=".$Contacts."&senderid=".$SenderId."&msg=".urlencode($message);
//             $ch = curl_init($url);
//             curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//             $response = curl_exec($ch);
//             curl_close($ch);
//             }else{
            
//                 $apiUrl = 'https://apisocial.telebu.com/whatsapp-api/v1.0/customer/97526/bot/fa1cdae0f5084303/template';
//                 $authorizationHeader = 'Authorization: Basic e922d557-4b8f-428e-84ed-3e53d1abf8dd-Hiz2rcH';
//                 $contentTypeHeader = 'Content-Type: application/json';
//                 $phoneNumber =$Contacts;
                 
//                 $data = [
//                 'payload' => [
//                 'name' => 'otp_template',
//                 'components' => [
//                 [
//                 'type' => 'body',
//                 'parameters' => [
//                 [
//                 'type' => 'text',
//                 'text' => $otpval
//                 ]
//                 ]
//                 ]
//                 ],
//                 'language' => [
//                 'code' => 'en_US',
//                 'policy' => 'deterministic'
//                 ],
//                 'namespace' => 'b9709dc7_552f_4dd9_a553_63551cacd8c7'
//                 ],
//                 'phoneNumber' => $phoneNumber
//                 ];
                
//                 $dataJson = json_encode($data);
                
//                 $ch = curl_init($apiUrl);
//                 curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//                 curl_setopt($ch, CURLOPT_POST, true);
//                 curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJson);
//                 curl_setopt($ch, CURLOPT_HTTPHEADER, [
//                 $authorizationHeader,
//                 $contentTypeHeader
//                 ]);
                
//                 $response = curl_exec($ch);
//                 curl_close($ch);

//           }
            
//         }
//         else{
      
//       $twilio=DB::table('twilio')
//              ->first();
                           
//       $twilsid = $twilio->twilio_sid;  
//       $twiltoken = $twilio->twilio_token; 
//       $twilphone = $twilio->twilio_phone; 
//          // send SMS
//         // Your Account SID and Auth Token from twilio.com/console
//         $sid = $twilsid;
//         $token = $twiltoken;
//         $client = new Client($sid, $token);
//         $user = '+'.$countrycode->country_code.$user_phone;
//         // Use the client to do fun stuff like send text messages!
//         $client->messages->create(
//             // the number you'd like to send the message to
//             $user,
//             array(
//                 // A Twilio phone number you purchased at twilio.com/console
//                 'from' => $twilphone,
//                 // the body of the text message you'd like to send
//                 'body' => $getInvitationMsg
               
//             )
//         );
//         }
//         }          
//     }

     public function ordercancelledsms($cart_group_id,$user_phone) {
        $countrycode =DB::table('country_code')
                     ->first();
        
        $user_details =DB::table('users')
        ->where('user_phone','=',$user_phone)
        ->first();  
    if($user_details->whatsapp_flag != '1' && (@$user_details->country_code =='971' || @$user_details->country_code =='+971')) 
     {
        $currency = DB::table('currency')
                 ->first();
        $totalMRP = DB::table('orders')->where('cart_id', $cart_group_id)->sum('total_products_mrp');         
        $getInvitationMsg = "Order #".$cart_group_id." is canceled, Amt AED ".$totalMRP." will be refunded to your original payment method within 3-4 days. We hope to serve you again in the future!";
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
                            'mobiles' => $countrycode->country_code.$user_phone,
                            'message' => $message1,
                            'sender' => $senderId,
                            'route' => $route,
							'DLT_TE_ID'=>1207162370396674321
                        );
        
                        $url="https://control.msg91.com/api/sendhttp.php";
        
                        $ch = curl_init();
                        curl_setopt_array($ch, array(
                            CURLOPT_URL => $url,
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_POST => true,
                            CURLOPT_POSTFIELDS => $postData
                        ));

                //Ignore SSL certificate verification
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

                //get response
                $output = curl_exec($ch);

                curl_close($ch);
        }
        else if($smsby->smartvision == 1)
        {
            $user_name="developer@Byyu.com";
            $password="Byyu@54321#";
            $api_key="C2004469656b020880d071.35224989";
            $Contacts=$user_details->country_code."".$user_phone;
            $SenderId="byyu";
            $message=$getInvitationMsg; 
            $url="https://customers.smartvision.ae/sms/smsapi?api_key=".$api_key."&type=text&contacts=".$Contacts."&senderid=".$SenderId."&msg=".urlencode($message);
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            curl_close($ch);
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
        $user ='+'.$countrycode->country_code.$user_phone;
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
                
    }
   
     public function orderrefundsms($cart_group_id,$user_phone) {
        $countrycode =DB::table('country_code')
                     ->first();
        
        $user_details =DB::table('users')
        ->where('user_phone','=',$user_phone)
        ->first();  
    if($user_details->whatsapp_flag != '1' && (@$user_details->country_code =='971' || @$user_details->country_code =='+971')) 
     { 
        $currency = DB::table('currency')
                 ->first();
        $totalMRP = DB::table('orders')->where('cart_id', $cart_group_id)->sum('total_products_mrp');            
        $getInvitationMsg = "Refund of AED ".$totalMRP." has been initiated for your byyu order #".$cart_group_id.". Updated balance will reflect in your original payment method within 3 to 4 days. Thank you for choosing byyu. Have a great day! ";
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
                            'mobiles' => $countrycode->country_code.$user_phone,
                            'message' => $message1,
                            'sender' => $senderId,
                            'route' => $route,
							'DLT_TE_ID'=>1207162370396674321
                        );
        
                        $url="https://control.msg91.com/api/sendhttp.php";
        
                        $ch = curl_init();
                        curl_setopt_array($ch, array(
                            CURLOPT_URL => $url,
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_POST => true,
                            CURLOPT_POSTFIELDS => $postData
                        ));

                //Ignore SSL certificate verification
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

                //get response
                $output = curl_exec($ch);

                curl_close($ch);
        }
        else if($smsby->smartvision == 1)
        {
            $user_name="developer@Byyu.com";
            $password="Byyu@54321#";
            $api_key="C2004469656b020880d071.35224989";
            $Contacts=$user_details->country_code."".$user_phone;
            $SenderId="byyu";
            $message=$getInvitationMsg; 
            $url="https://customers.smartvision.ae/sms/smsapi?api_key=".$api_key."&type=text&contacts=".$Contacts."&senderid=".$SenderId."&msg=".urlencode($message);
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            curl_close($ch);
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
        $user ='+'.$countrycode->country_code.$user_phone;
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
                
    }
    
     public function otpmsgs($otpval,$user_phone,$old_phone,$country_code) {
         
         
        $countrycode =DB::table('country_code')
        ->first(); 
        
        
        $user_details =DB::table('tbl_mobile_email_update_info')
        ->where('new_info','=',$user_phone)
        ->first();  
        
        $user_detailss =DB::table('users')
        ->where('user_phone','=',$old_phone)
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
     $Contacts=$country_code."".$user_phone;        
    if(@$user_detailss->whatsapp_flag != '1' && (@$country_code =='971' || @$country_code =='+971')) 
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
            
     }else
     {
         
            // $apiUrl = "https://apisocial.telebu.com/whatsapp-api/v1.0/customer/97526/bot/fa1cdae0f5084303/template";
            // $data = [
            // "payload" => [
            // "name" => "byyuotp",
            // "components" => [
            // [
            // "type" => "body",
            // "parameters" => [
            // [
            // "type" => "text",
            // "text" => $otpval
            // ]
            // ]
            // ],
            // [
            // "type" => "button",
            // "sub_type" => "url",
            // "index" => 0,
            // "parameters" => [
            // [
            // "type" => "text",
            // "text" => "Copy"
            // ]
            // ]
            // ]
            // ],
            // "language" => [
            // "code" => "en",
            // "policy" => "deterministic"
            // ],
            // "namespace" => "b9709dc7_552f_4dd9_a553_63551cacd8c7"
            // ],
            // "phoneNumber" => $Contacts
            // ];
            
            // $headers = [
            // "Authorization: Basic e922d557-4b8f-428e-84ed-3e53d1abf8dd-Hiz2rcH",
            // "Content-Type: application/json"
            // ];
            // $ch = curl_init($apiUrl);
            // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            // curl_setopt($ch, CURLOPT_POST, true);
            // curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            // curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            // $response = curl_exec($ch);
            
        $curl = curl_init();
        
        curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.gupshup.io/wa/api/v1/template/msg",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => http_build_query([
        "channel"     => "whatsapp",
        "source"      => "971523487661",
        "destination" => $Contacts, // Replace with actual phone number
        "src.name"    => "hUrNL6AkFQuv5RvnMS6KReKd",
        "template"    => json_encode([
        "id"     => "b187660b-280f-4824-af76-17ba2cf0fc1b",
        "params" => [$otpval]
        ])
        ]),
        CURLOPT_HTTPHEADER => [
        "Cache-Control: no-cache",
        "Content-Type: application/x-www-form-urlencoded",
        "apikey: ikrrh7pgyciss2xvbactoxknsqbfwp5x",
        "cache-control: no-cache"
        ],
        ]);
        
        $response = curl_exec($curl);
        $err = curl_error($curl);
        
        curl_close($curl);
        
        if ($err) {
        // echo "cURL Error #:" . $err;
        } else {
        // echo $response;
        }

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
    
     public function otpmsg_social($otpval,$user_phone,$user_id) {
         
         
        $countrycode =DB::table('country_code')
        ->first(); 
        
        
        $user_details =DB::table('users')
        ->where('id','=',$user_id)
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
            }else
            {
            
                $apiUrl = 'https://apisocial.telebu.com/whatsapp-api/v1.0/customer/97526/bot/fa1cdae0f5084303/template';
                $authorizationHeader = 'Authorization: Basic e922d557-4b8f-428e-84ed-3e53d1abf8dd-Hiz2rcH';
                $contentTypeHeader = 'Content-Type: application/json';
                $phoneNumber =$Contacts;
                
                $data = [
                'payload' => [
                'name' => 'otp_template',
                'components' => [
                [
                'type' => 'body',
                'parameters' => [
                [
                'type' => 'text',
                'text' => $otpval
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
                'phoneNumber' => $phoneNumber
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
        public function sendWelcomeMessage($user_phone, $user_name = null) {
        // Clean phone number - remove +, spaces, and dashes
        $clean_phone = str_replace(['+', ' ', '-'], '', $user_phone);
        
        // Try to find user by phone number (exact match first)
        $user_details = DB::table('users')
            ->where('user_phone', '=', $clean_phone)
            ->orWhere('user_phone', '=', $user_phone)
            ->first();
        
        // If not found, try without country code (remove first 2-3 digits)
        if (!$user_details && strlen($clean_phone) > 10) {
            // Try removing country code (91 for India, 971 for UAE, etc.)
            $phone_without_code = substr($clean_phone, 2); // Remove first 2 digits
            $user_details = DB::table('users')
                ->where('user_phone', '=', $phone_without_code)
                ->first();
            
            if ($user_details) {
                $clean_phone = $phone_without_code; // Use phone without country code
            }
        }
            
        if (!$user_details) {
            // Log error for debugging
            \Log::error('Welcome message failed: User not found', [
                'phone_provided' => $user_phone,
                'clean_phone' => $clean_phone
            ]);
            return false;
        }
        
        // Use the phone from database
        $db_phone = $user_details->user_phone;
        
        // If user has WhatsApp flag disabled and is from UAE (971), send SMS instead
        if ($user_details->whatsapp_flag != '1' && (@$user_details->country_code == '971' || @$user_details->country_code == '+971')) {
            // Send SMS welcome message for UAE users without WhatsApp
            $countrycode = DB::table('country_code')->first();
            $getInvitationMsg = "Welcome to BYYU, " . ($user_name ?: ($user_details->name ?? 'User')) . "! We're thrilled to have you. Start exploring beautiful gifts and make moments memorable. 🤎 - Team BYYU";
            
            $smsby = DB::table('smsby')->first();
            if ($smsby->status == 1 || $smsby->smartvision == 1) {
                if ($smsby->msg91 == 1) {
                    $sms_api_key = DB::table('msg91')
                        ->select('api_key', 'sender_id')
                        ->first();
                    $api_key = $sms_api_key->api_key;
                    $sender_id = $sms_api_key->sender_id;
                    
                    $postData = array(
                        'authkey' => $api_key,
                        'mobiles' => $countrycode->country_code . $db_phone,
                        'message' => $getInvitationMsg,
                        'sender' => $sender_id,
                        'route' => "4",
                        'DLT_TE_ID' => 1207162370396674321
                    );
                    
                    $url = "https://control.msg91.com/api/sendhttp.php";
                    $ch = curl_init();
                    curl_setopt_array($ch, array(
                        CURLOPT_URL => $url,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_POST => true,
                        CURLOPT_POSTFIELDS => $postData
                    ));
                    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
                    $output = curl_exec($ch);
                    curl_close($ch);
                } else if ($smsby->smartvision == 1) {
                    $api_key = "C2004469656b020880d071.35224989";
                    $country_code_sms = $user_details->country_code ?? '';
                    $country_code_sms = str_replace('+', '', $country_code_sms);
                    $Contacts = $country_code_sms . "" . $db_phone;
                    $SenderId = "byyu";
                    $url = "https://customers.smartvision.ae/sms/smsapi?api_key=" . $api_key . "&type=text&contacts=" . $Contacts . "&senderid=" . $SenderId . "&msg=" . urlencode($getInvitationMsg);
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $response = curl_exec($ch);
                    curl_close($ch);
                }
            } else {
                // Twilio fallback
                $twilio = DB::table('twilio')->first();
                $sid = $twilio->twilio_sid;
                $token = $twilio->twilio_token;
                $twilphone = $twilio->twilio_phone;
                $client = new Client($sid, $token);
                $user = '+' . $countrycode->country_code . $db_phone;
                $client->messages->create(
                    $user,
                    array(
                        'from' => $twilphone,
                        'body' => $getInvitationMsg
                    )
                );
            }
        } else {
            // Send WhatsApp welcome message via Gupshup
            // Build destination phone number with country code
            $country_code = $user_details->country_code ?? '';
            // Remove + if present in country code
            $country_code = str_replace('+', '', $country_code);
            
            // Validate we have required data
            if (empty($db_phone)) {
                \Log::error('Welcome WhatsApp: Phone number is empty', [
                    'user_id' => $user_details->id ?? 'N/A',
                    'user_phone_field' => $db_phone
                ]);
                return false;
            }
            
            // Ensure phone doesn't already have country code
            $phone_for_whatsapp = $db_phone;
            if ($country_code && strlen($phone_for_whatsapp) > 0) {
                // Check if phone already starts with country code
                if (substr($phone_for_whatsapp, 0, strlen($country_code)) != $country_code) {
                    $Contacts = $country_code . $phone_for_whatsapp;
                } else {
                    $Contacts = $phone_for_whatsapp;
                }
            } else {
                // If no country code, use phone as is
                $Contacts = $phone_for_whatsapp;
            }
            
            $name = $user_name ?: ($user_details->name ?? 'User');
            
            // Validate name is not empty
            if (empty($name) || $name == 'User') {
                $name = $user_details->name ?? 'Valued Customer';
            }
            
            $curl = curl_init();
            
            curl_setopt_array($curl, [
                CURLOPT_URL => "https://api.gupshup.io/wa/api/v1/template/msg",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => http_build_query([
                    "channel"     => "whatsapp",
                    "source"      => "971523487661",
                    "destination" => $Contacts,
                    "src.name"    => "hUrNL6AkFQuv5RvnMS6KReKd",
                    "template"    => json_encode([
                        "id"     => "4f396540-ad94-4f79-a909-a7e0ee005cd0",
                        "params" => [$name]
                    ])
                ]),
                CURLOPT_HTTPHEADER => [
                    "Cache-Control: no-cache",
                    "Content-Type: application/x-www-form-urlencoded",
                    "apikey: ikrrh7pgyciss2xvbactoxknsqbfwp5x",
                    "cache-control: no-cache"
                ],
            ]);
            
            $response = curl_exec($curl);
            $err = curl_error($curl);
            $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            
            curl_close($curl);
            
            // Log response for debugging
            \Log::info('Welcome WhatsApp message sent', [
                'phone' => $db_phone,
                'destination' => $Contacts,
                'name' => $name,
                'http_code' => $http_code,
                'response' => $response,
                'error' => $err
            ]);
            
            if ($err) {
                \Log::error('Welcome WhatsApp message error', [
                    'error' => $err,
                    'phone' => $db_phone,
                    'destination' => $Contacts
                ]);
                return false;
            }
            
            // Check if response indicates success
            if ($http_code != 200) {
                \Log::error('Welcome WhatsApp message failed', [
                    'http_code' => $http_code,
                    'response' => $response,
                    'phone' => $db_phone
                ]);
                return false;
            }
            
            return true;
        }
        
        return true;
    }
    
    public function orderConfirmationWhatsApp($cart_group_id, $user_phone) {
        $user_details = DB::table('users')
            ->where('user_phone', '=', $user_phone)
            ->first();
            
        if (!$user_details) {
            return false;
        }
        
        $username = $user_details->name;
        $countrycode = DB::table('country_code')->first();
        
        // If user has WhatsApp flag disabled and is from UAE (971), send SMS instead
        if ($user_details->whatsapp_flag != '1' && (@$user_details->country_code == '971' || @$user_details->country_code == '+971')) {
            // Send SMS for UAE users without WhatsApp
            $totalMRP = DB::table('orders')->where('group_cart_id', $cart_group_id)->sum('total_products_mrp');
            $getInvitationMsg = "Hi " . $username . ", your BYYU order #" . $cart_group_id . " is confirmed! We're preparing your beautiful gift with love. 🤎 – Team BYYU";
            
            $smsby = DB::table('smsby')->first();
            if ($smsby->status == 1 || $smsby->smartvision == 1) {
                if ($smsby->msg91 == 1) {
                    $sms_api_key = DB::table('msg91')
                        ->select('api_key', 'sender_id')
                        ->first();
                    $api_key = $sms_api_key->api_key;
                    $sender_id = $sms_api_key->sender_id;
                    
                    $postData = array(
                        'authkey' => $api_key,
                        'mobiles' => $countrycode->country_code . $user_phone,
                        'message' => $getInvitationMsg,
                        'sender' => $sender_id,
                        'route' => "4",
                        'DLT_TE_ID' => 1207162370396674321
                    );
                    
                    $url = "https://control.msg91.com/api/sendhttp.php";
                    $ch = curl_init();
                    curl_setopt_array($ch, array(
                        CURLOPT_URL => $url,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_POST => true,
                        CURLOPT_POSTFIELDS => $postData
                    ));
                    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
                    $output = curl_exec($ch);
                    curl_close($ch);
                } else if ($smsby->smartvision == 1) {
                    $api_key = "C2004469656b020880d071.35224989";
                    $Contacts = $user_details->country_code . "" . $user_phone;
                    $SenderId = "byyu";
                    $url = "https://customers.smartvision.ae/sms/smsapi?api_key=" . $api_key . "&type=text&contacts=" . $Contacts . "&senderid=" . $SenderId . "&msg=" . urlencode($getInvitationMsg);
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $response = curl_exec($ch);
                    curl_close($ch);
                }
            } else {
                // Twilio fallback
                $twilio = DB::table('twilio')->first();
                $sid = $twilio->twilio_sid;
                $token = $twilio->twilio_token;
                $twilphone = $twilio->twilio_phone;
                $client = new Client($sid, $token);
                $user = '+' . $countrycode->country_code . $user_phone;
                $client->messages->create(
                    $user,
                    array(
                        'from' => $twilphone,
                        'body' => $getInvitationMsg
                    )
                );
            }
        } else {
            // Send WhatsApp Order Confirmation message via Gupshup
            $Contacts = $user_details->country_code . "" . $user_phone;
            
            $curl = curl_init();
            
            curl_setopt_array($curl, [
                CURLOPT_URL => "https://api.gupshup.io/wa/api/v1/template/msg",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => http_build_query([
                    "channel"     => "whatsapp",
                    "source"      => "971523487661",
                    "destination" => $Contacts,
                    "src.name"    => "hUrNL6AkFQuv5RvnMS6KReKd",
                    "template"    => json_encode([
                        "id"     => "1395cd97-c778-48da-bd85-664096daa48d",
                        "params" => [$username, $cart_group_id]
                    ])
                ]),
                CURLOPT_HTTPHEADER => [
                    "Cache-Control: no-cache",
                    "Content-Type: application/x-www-form-urlencoded",
                    "apikey: ikrrh7pgyciss2xvbactoxknsqbfwp5x",
                    "cache-control: no-cache"
                ],
            ]);
            
            $response = curl_exec($curl);
            $err = curl_error($curl);
            
            curl_close($curl);
            
            if ($err) {
                return false;
            }
            
            return true;
        }
        
        return true;
    }
    
    public function orderOutForDeliveryWhatsApp($cart_group_id, $user_phone) {
        $user_details = DB::table('users')
            ->where('user_phone', '=', $user_phone)
            ->first();
            
        if (!$user_details) {
            return false;
        }
        
        $username = $user_details->name;
        $countrycode = DB::table('country_code')->first();
        
        // If user has WhatsApp flag disabled and is from UAE (971), send SMS instead
        if ($user_details->whatsapp_flag != '1' && (@$user_details->country_code == '971' || @$user_details->country_code == '+971')) {
            // Send SMS for UAE users without WhatsApp
            $getInvitationMsg = "Hi " . $username . ", your BYYU order #" . $cart_group_id . " is out for delivery! It will reach you soon. 🤎 – Team BYYU";
            
            $smsby = DB::table('smsby')->first();
            if ($smsby->status == 1 || $smsby->smartvision == 1) {
                if ($smsby->msg91 == 1) {
                    $sms_api_key = DB::table('msg91')
                        ->select('api_key', 'sender_id')
                        ->first();
                    $api_key = $sms_api_key->api_key;
                    $sender_id = $sms_api_key->sender_id;
                    
                    $postData = array(
                        'authkey' => $api_key,
                        'mobiles' => $countrycode->country_code . $user_phone,
                        'message' => $getInvitationMsg,
                        'sender' => $sender_id,
                        'route' => "4",
                        'DLT_TE_ID' => 1207162370396674321
                    );
                    
                    $url = "https://control.msg91.com/api/sendhttp.php";
                    $ch = curl_init();
                    curl_setopt_array($ch, array(
                        CURLOPT_URL => $url,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_POST => true,
                        CURLOPT_POSTFIELDS => $postData
                    ));
                    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
                    $output = curl_exec($ch);
                    curl_close($ch);
                } else if ($smsby->smartvision == 1) {
                    $api_key = "C2004469656b020880d071.35224989";
                    $Contacts = $user_details->country_code . "" . $user_phone;
                    $SenderId = "byyu";
                    $url = "https://customers.smartvision.ae/sms/smsapi?api_key=" . $api_key . "&type=text&contacts=" . $Contacts . "&senderid=" . $SenderId . "&msg=" . urlencode($getInvitationMsg);
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $response = curl_exec($ch);
                    curl_close($ch);
                }
            } else {
                // Twilio fallback
                $twilio = DB::table('twilio')->first();
                $sid = $twilio->twilio_sid;
                $token = $twilio->twilio_token;
                $twilphone = $twilio->twilio_phone;
                $client = new Client($sid, $token);
                $user = '+' . $countrycode->country_code . $user_phone;
                $client->messages->create(
                    $user,
                    array(
                        'from' => $twilphone,
                        'body' => $getInvitationMsg
                    )
                );
            }
        } else {
            // Send WhatsApp Out For Delivery message via Gupshup
            $Contacts = $user_details->country_code . "" . $user_phone;
            
            $curl = curl_init();
            
            curl_setopt_array($curl, [
                CURLOPT_URL => "https://api.gupshup.io/wa/api/v1/template/msg",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => http_build_query([
                    "channel"     => "whatsapp",
                    "source"      => "971523487661",
                    "destination" => $Contacts,
                    "src.name"    => "hUrNL6AkFQuv5RvnMS6KReKd",
                    "template"    => json_encode([
                        "id"     => "042c7078-9b20-46d5-8681-d2d806bfbdad",
                        "params" => [$username, $cart_group_id]
                    ])
                ]),
                CURLOPT_HTTPHEADER => [
                    "Cache-Control: no-cache",
                    "Content-Type: application/x-www-form-urlencoded",
                    "apikey: ikrrh7pgyciss2xvbactoxknsqbfwp5x",
                    "cache-control: no-cache"
                ],
            ]);
            
            $response = curl_exec($curl);
            $err = curl_error($curl);
            
            curl_close($curl);
            
            if ($err) {
                return false;
            }
            
            return true;
        }
        
        return true;
    }
    
    public function orderDeliveredWhatsApp($cart_group_id, $user_phone) {
        $user_details = DB::table('users')
            ->where('user_phone', '=', $user_phone)
            ->first();
            
        if (!$user_details) {
            return false;
        }
        
        $username = $user_details->name;
        $countrycode = DB::table('country_code')->first();
        
        // If user has WhatsApp flag disabled and is from UAE (971), send SMS instead
        if ($user_details->whatsapp_flag != '1' && (@$user_details->country_code == '971' || @$user_details->country_code == '+971')) {
            // Send SMS for UAE users without WhatsApp
            $getInvitationMsg = "Hi " . $username . ", your BYYU order #" . $cart_group_id . " has been delivered successfully! Hope it brought smiles & joy. 🤎 Thank you for gifting with BYYU. - Team BYYU";
            
            $smsby = DB::table('smsby')->first();
            if ($smsby->status == 1 || $smsby->smartvision == 1) {
                if ($smsby->msg91 == 1) {
                    $sms_api_key = DB::table('msg91')
                        ->select('api_key', 'sender_id')
                        ->first();
                    $api_key = $sms_api_key->api_key;
                    $sender_id = $sms_api_key->sender_id;
                    
                    $postData = array(
                        'authkey' => $api_key,
                        'mobiles' => $countrycode->country_code . $user_phone,
                        'message' => $getInvitationMsg,
                        'sender' => $sender_id,
                        'route' => "4",
                        'DLT_TE_ID' => 1207162370396674321
                    );
                    
                    $url = "https://control.msg91.com/api/sendhttp.php";
                    $ch = curl_init();
                    curl_setopt_array($ch, array(
                        CURLOPT_URL => $url,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_POST => true,
                        CURLOPT_POSTFIELDS => $postData
                    ));
                    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
                    $output = curl_exec($ch);
                    curl_close($ch);
                } else if ($smsby->smartvision == 1) {
                    $api_key = "C2004469656b020880d071.35224989";
                    $Contacts = $user_details->country_code . "" . $user_phone;
                    $SenderId = "byyu";
                    $url = "https://customers.smartvision.ae/sms/smsapi?api_key=" . $api_key . "&type=text&contacts=" . $Contacts . "&senderid=" . $SenderId . "&msg=" . urlencode($getInvitationMsg);
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $response = curl_exec($ch);
                    curl_close($ch);
                }
            } else {
                // Twilio fallback
                $twilio = DB::table('twilio')->first();
                $sid = $twilio->twilio_sid;
                $token = $twilio->twilio_token;
                $twilphone = $twilio->twilio_phone;
                $client = new Client($sid, $token);
                $user = '+' . $countrycode->country_code . $user_phone;
                $client->messages->create(
                    $user,
                    array(
                        'from' => $twilphone,
                        'body' => $getInvitationMsg
                    )
                );
            }
        } else {
            // Send WhatsApp Order Delivered message via Gupshup
            $Contacts = $user_details->country_code . "" . $user_phone;
            
            $curl = curl_init();
            
            curl_setopt_array($curl, [
                CURLOPT_URL => "https://api.gupshup.io/wa/api/v1/template/msg",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => http_build_query([
                    "channel"     => "whatsapp",
                    "source"      => "971523487661",
                    "destination" => $Contacts,
                    "src.name"    => "hUrNL6AkFQuv5RvnMS6KReKd",
                    "template"    => json_encode([
                        "id"     => "d1c4a2b7-832d-4889-9383-161d10145f6b",
                        "params" => [$username, $cart_group_id]
                    ])
                ]),
                CURLOPT_HTTPHEADER => [
                    "Cache-Control: no-cache",
                    "Content-Type: application/x-www-form-urlencoded",
                    "apikey: ikrrh7pgyciss2xvbactoxknsqbfwp5x",
                    "cache-control: no-cache"
                ],
            ]);
            
            $response = curl_exec($curl);
            $err = curl_error($curl);
            
            curl_close($curl);
            
            if ($err) {
                return false;
            }
            
            return true;
        }
        
        return true;
    }
    public function abandonedCartWhatsApp($user_phone, $user_name = null) {
        // Clean phone number - remove +, spaces, and dashes
        $clean_phone = str_replace(['+', ' ', '-'], '', $user_phone);
        
        // Try to find user by phone number (multiple strategies)
        $user_details = DB::table('users')
            ->where('user_phone', '=', $clean_phone)
            ->orWhere('user_phone', '=', $user_phone)
            ->first();
        
        // Strategy 2: If not found, try LIKE search
        if (!$user_details) {
            $user_details = DB::table('users')
                ->where('user_phone', 'LIKE', $clean_phone . '%')
                ->orWhere('user_phone', 'LIKE', '%' . $clean_phone)
                ->first();
        }
        
        // Strategy 3: Try without country code if phone is longer than 10 digits
        if (!$user_details && strlen($clean_phone) > 10) {
            $phone_without_code = substr($clean_phone, 2);
            $user_details = DB::table('users')
                ->where('user_phone', '=', $phone_without_code)
                ->orWhere('user_phone', 'LIKE', $phone_without_code . '%')
                ->first();
        }
        
        if (!$user_details) {
            \Log::error('Abandoned cart WhatsApp: User not found', [
                'phone_provided' => $user_phone,
                'clean_phone' => $clean_phone
            ]);
            return false;
        }
        
        // Use the phone from database
        $db_phone = $user_details->user_phone;
        
        // If user has WhatsApp flag disabled and is from UAE (971), send SMS instead
        if ($user_details->whatsapp_flag != '1' && (@$user_details->country_code == '971' || @$user_details->country_code == '+971')) {
            // Send SMS abandoned cart message for UAE users without WhatsApp
            $countrycode = DB::table('country_code')->first();
            $getInvitationMsg = "Don't let this moment slip away! Items in your cart are almost gone. Checkout now before they sell out. 🤎 - Team BYYU";
            
            $smsby = DB::table('smsby')->first();
            if ($smsby->status == 1 || $smsby->smartvision == 1) {
                if ($smsby->msg91 == 1) {
                    $sms_api_key = DB::table('msg91')
                        ->select('api_key', 'sender_id')
                        ->first();
                    $api_key = $sms_api_key->api_key;
                    $sender_id = $sms_api_key->sender_id;
                    
                    $postData = array(
                        'authkey' => $api_key,
                        'mobiles' => $countrycode->country_code . $db_phone,
                        'message' => $getInvitationMsg,
                        'sender' => $sender_id,
                        'route' => "4",
                        'DLT_TE_ID' => 1207162370396674321
                    );
                    
                    $url = "https://control.msg91.com/api/sendhttp.php";
                    $ch = curl_init();
                    curl_setopt_array($ch, array(
                        CURLOPT_URL => $url,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_POST => true,
                        CURLOPT_POSTFIELDS => $postData
                    ));
                    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
                    $output = curl_exec($ch);
                    curl_close($ch);
                } else if ($smsby->smartvision == 1) {
                    $api_key = "C2004469656b020880d071.35224989";
                    $country_code_sms = $user_details->country_code ?? '';
                    $country_code_sms = str_replace('+', '', $country_code_sms);
                    $Contacts = $country_code_sms . "" . $db_phone;
                    $SenderId = "byyu";
                    $url = "https://customers.smartvision.ae/sms/smsapi?api_key=" . $api_key . "&type=text&contacts=" . $Contacts . "&senderid=" . $SenderId . "&msg=" . urlencode($getInvitationMsg);
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $response = curl_exec($ch);
                    curl_close($ch);
                }
            } else {
                // Twilio fallback
                $twilio = DB::table('twilio')->first();
                $sid = $twilio->twilio_sid;
                $token = $twilio->twilio_token;
                $twilphone = $twilio->twilio_phone;
                $client = new Client($sid, $token);
                $user = '+' . $countrycode->country_code . $db_phone;
                $client->messages->create(
                    $user,
                    array(
                        'from' => $twilphone,
                        'body' => $getInvitationMsg
                    )
                );
            }
        } else {
            // Send WhatsApp abandoned cart message via Gupshup
            $country_code = $user_details->country_code ?? '';
            $country_code = str_replace('+', '', $country_code);
            
            // Validate we have required data
            if (empty($db_phone)) {
                \Log::error('Abandoned cart WhatsApp: Phone number is empty', [
                    'user_id' => $user_details->id ?? 'N/A',
                    'user_phone_field' => $db_phone
                ]);
                return false;
            }
            
            // Ensure phone doesn't already have country code
            $phone_for_whatsapp = $db_phone;
            if ($country_code && strlen($phone_for_whatsapp) > 0) {
                if (substr($phone_for_whatsapp, 0, strlen($country_code)) != $country_code) {
                    $Contacts = $country_code . $phone_for_whatsapp;
                } else {
                    $Contacts = $phone_for_whatsapp;
                }
            } else {
                $Contacts = $phone_for_whatsapp;
            }
            
            $name = $user_name ?: ($user_details->name ?? 'User');
            
            // Validate name is not empty
            if (empty($name) || $name == 'User') {
                $name = $user_details->name ?? 'Valued Customer';
            }
            
            $curl = curl_init();
            
            curl_setopt_array($curl, [
                CURLOPT_URL => "https://api.gupshup.io/wa/api/v1/template/msg",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => http_build_query([
                    "channel"     => "whatsapp",
                    "source"      => "971523487661",
                    "destination" => $Contacts,
                    "src.name"    => "hUrNL6AkFQuv5RvnMS6KReKd",
                    "template"    => json_encode([
                        "id"     => "1fee293a-7632-4ead-bc51-f4891690f35c",
                        "params" => [$name]
                    ])
                ]),
                CURLOPT_HTTPHEADER => [
                    "Cache-Control: no-cache",
                    "Content-Type: application/x-www-form-urlencoded",
                    "apikey: ikrrh7pgyciss2xvbactoxknsqbfwp5x",
                    "cache-control: no-cache"
                ],
            ]);
            
            $response = curl_exec($curl);
            $err = curl_error($curl);
            $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            
            curl_close($curl);
            
            // Log response for debugging
            \Log::info('Abandoned cart WhatsApp message sent', [
                'phone' => $db_phone,
                'destination' => $Contacts,
                'name' => $name,
                'http_code' => $http_code,
                'response' => $response,
                'error' => $err
            ]);
            
            if ($err) {
                \Log::error('Abandoned cart WhatsApp curl error', [
                    'error' => $err,
                    'phone' => $db_phone,
                    'destination' => $Contacts
                ]);
                return false;
            }
            
            // Check HTTP status code (200 OK or 202 Accepted are both success)
            if ($http_code != 200 && $http_code != 202) {
                \Log::error('Abandoned cart WhatsApp HTTP error', [
                    'http_code' => $http_code,
                    'response' => $response,
                    'phone' => $db_phone,
                    'destination' => $Contacts
                ]);
                return false;
            }
            
            // Check response body for errors
            if ($response) {
                $response_data = json_decode($response, true);
                // Gupshup returns "submitted" for success, not "success"
                if (isset($response_data['status']) && !in_array($response_data['status'], ['success', 'submitted'])) {
                    \Log::error('Abandoned cart WhatsApp API error', [
                        'response' => $response,
                        'response_data' => $response_data,
                        'phone' => $db_phone,
                        'destination' => $Contacts
                    ]);
                    return false;
                }
                
                // Check for error messages in response
                if (isset($response_data['error']) || (isset($response_data['status']) && strtolower($response_data['status']) == 'error')) {
                    \Log::error('Abandoned cart WhatsApp API returned error', [
                        'response' => $response,
                        'response_data' => $response_data,
                        'phone' => $db_phone
                    ]);
                    return false;
                }
            }
            
            \Log::info('Abandoned cart WhatsApp message sent successfully', [
                'phone' => $db_phone,
                'destination' => $Contacts,
                'name' => $name,
                'response' => $response
            ]);
            
            return true;
        }
        
        return true;
    }
       public function productFollowupReminderWhatsApp($user_phone, $user_name = null, $product_name = null, $product_slug = null) {
        // Clean phone number - remove +, spaces, and dashes
        $clean_phone = str_replace(['+', ' ', '-'], '', $user_phone);
        
        // Try to find user by phone number (multiple strategies)
        $user_details = DB::table('users')
            ->where('user_phone', '=', $clean_phone)
            ->orWhere('user_phone', '=', $user_phone)
            ->first();
        
        // Strategy 2: If not found, try LIKE search
        if (!$user_details) {
            $user_details = DB::table('users')
                ->where('user_phone', 'LIKE', $clean_phone . '%')
                ->orWhere('user_phone', 'LIKE', '%' . $clean_phone)
                ->first();
        }
        
        // Strategy 3: Try without country code if phone is longer than 10 digits
        if (!$user_details && strlen($clean_phone) > 10) {
            $phone_without_code = substr($clean_phone, 2);
            $user_details = DB::table('users')
                ->where('user_phone', '=', $phone_without_code)
                ->orWhere('user_phone', 'LIKE', $phone_without_code . '%')
                ->first();
        }
        
        if (!$user_details) {
            \Log::error('Product followup WhatsApp: User not found', [
                'phone_provided' => $user_phone,
                'clean_phone' => $clean_phone
            ]);
            return false;
        }
        
        // Use the phone from database
        $db_phone = $user_details->user_phone;
        
        // If user has WhatsApp flag disabled and is from UAE (971), send SMS instead
        if ($user_details->whatsapp_flag != '1' && (@$user_details->country_code == '971' || @$user_details->country_code == '+971')) {
            // SMS fallback logic can be added here if needed
            \Log::info('Product followup WhatsApp: User has WhatsApp disabled, skipping', [
                'user_id' => $user_details->id ?? 'N/A',
                'phone' => $db_phone
            ]);
            return false;
        }
        
        // Validate required parameters
        if (empty($product_name) || empty($product_slug)) {
            \Log::error('Product followup WhatsApp: Missing product information', [
                'product_name' => $product_name,
                'product_slug' => $product_slug
            ]);
            return false;
        }
        
        // Send WhatsApp product followup reminder message via Gupshup
        $country_code = $user_details->country_code ?? '';
        $country_code = str_replace('+', '', $country_code);
        
        // Validate we have required data
        if (empty($db_phone)) {
            \Log::error('Product followup WhatsApp: Phone number is empty', [
                'user_id' => $user_details->id ?? 'N/A',
                'user_phone_field' => $db_phone
            ]);
            return false;
        }
        
        // Ensure phone doesn't already have country code
        $phone_for_whatsapp = $db_phone;
        if ($country_code && strlen($phone_for_whatsapp) > 0) {
            if (substr($phone_for_whatsapp, 0, strlen($country_code)) != $country_code) {
                $Contacts = $country_code . $phone_for_whatsapp;
            } else {
                $Contacts = $phone_for_whatsapp;
            }
        } else {
            $Contacts = $phone_for_whatsapp;
        }
        
        $name = $user_name ?: ($user_details->name ?? 'User');
        
        // Validate name is not empty
        if (empty($name) || $name == 'User') {
            $name = $user_details->name ?? 'Valued Customer';
        }
        
        $curl = curl_init();
        
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.gupshup.io/wa/api/v1/template/msg",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => http_build_query([
                "channel"     => "whatsapp",
                "source"      => "971523487661",
                "destination" => $Contacts,
                "src.name"    => "hUrNL6AkFQuv5RvnMS6KReKd",
                "template"    => json_encode([
                    "id"     => "5a07c669-e4da-47e4-8d5c-55ac61bf3cda",
                    "params" => [$name, $product_name, $product_slug]
                ])
            ]),
            CURLOPT_HTTPHEADER => [
                "Cache-Control: no-cache",
                "Content-Type: application/x-www-form-urlencoded",
                "apikey: ikrrh7pgyciss2xvbactoxknsqbfwp5x",
                "cache-control: no-cache"
            ],
        ]);
        
        $response = curl_exec($curl);
        $err = curl_error($curl);
        $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        
        curl_close($curl);
        
        // Log response for debugging
        \Log::info('Product followup WhatsApp message sent', [
            'phone' => $db_phone,
            'destination' => $Contacts,
            'name' => $name,
            'product_name' => $product_name,
            'product_slug' => $product_slug,
            'http_code' => $http_code,
            'response' => $response,
            'error' => $err
        ]);
        
        if ($err) {
            \Log::error('Product followup WhatsApp curl error', [
                'error' => $err,
                'phone' => $db_phone,
                'destination' => $Contacts
            ]);
            return false;
        }
        
        // Check HTTP status code (200 OK or 202 Accepted are both success)
        if ($http_code != 200 && $http_code != 202) {
            \Log::error('Product followup WhatsApp HTTP error', [
                'http_code' => $http_code,
                'response' => $response,
                'phone' => $db_phone,
                'destination' => $Contacts
            ]);
            return false;
        }
        
        // Check response body for errors
        if ($response) {
            $response_data = json_decode($response, true);
            // Gupshup returns "submitted" for success, not "success"
            if (isset($response_data['status']) && !in_array($response_data['status'], ['success', 'submitted'])) {
                \Log::error('Product followup WhatsApp API error', [
                    'response' => $response,
                    'response_data' => $response_data,
                    'phone' => $db_phone,
                    'destination' => $Contacts
                ]);
                return false;
            }
            
            // Check for error messages in response
            if (isset($response_data['error']) || (isset($response_data['status']) && strtolower($response_data['status']) == 'error')) {
                \Log::error('Product followup WhatsApp API returned error', [
                    'response' => $response,
                    'response_data' => $response_data,
                    'phone' => $db_phone
                ]);
                return false;
            }
        }
        
        \Log::info('Product followup WhatsApp message sent successfully', [
            'destination' => $Contacts,
            'name' => $name,
            'product_name' => $product_name,
            'product_slug' => $product_slug,
            'response' => $response
        ]);
        
        return true;
    }


}