<?php

namespace App\Traits;
use DB;
use Mail;
use Illuminate\Support\Facades\View;


trait SendMail {

//======================================= Users Mail =================================================
//======================================================================================================
//======================================================================================================
//======================================================================================================
//======================================================================================================
//======================================================================================================
//======================================================================================================
//======================================================================================================    
    
public function welmail($user_id)
      {  
    
        $getUser = DB::table('users')
        ->where('id', $user_id)
        ->first(); 
        $data = array('name' => $getUser->name);

        $to=$getUser->email;
        $name=$getUser->name;
        $subject="Unwrap the Joy, ".$name."! Welcome to Byyu!";
        $message = view('sendgrid_mail/welmail',
        ['data'=>$data])->render();
        
        if (!$to) return;
        if (!defined('SENDGRID_API_KEY'))
        define("SENDGRID_API_KEY",env('SENDGRID_API_KEY'));
        $errorMessage='';
        //start the params
        $params=[
        'from'=> "noreply@byyu.com",
        'fromname'=> "byyu",
        'subject'=> $subject,
        'text'=> preg_replace("/\n\s+/","\n",rtrim(html_entity_decode(strip_tags($message)))),
        'html'=> $message,
        ];
        
        //if we have an array of email addresses, add a to[i] param for each
        if (is_array($to)) {
        $i=0;
        foreach($to as $t) $params['to['.$i++.']']=$t;
        //just one email, can add simply like this
        } else {
        $params['to']=$to;
        }
        
        // Generate curl request
        $session = curl_init('https://api.sendgrid.com/api/mail.send.json');
        // Tell PHP not to use SSLv3 (instead opting for TLS)
        curl_setopt($session, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
        curl_setopt($session, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.SENDGRID_API_KEY));
        // Tell curl to use HTTP POST
        curl_setopt ($session, CURLOPT_POST, true);
        // Tell curl that this is the body of the POST
        curl_setopt ($session, CURLOPT_POSTFIELDS, $params);
        // Tell curl not to return headers, but do return the response
        curl_setopt($session, CURLOPT_HEADER, false);
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);
        //execute and obtain response
        $response = curl_exec($session);
        curl_close($session);
        
        //no response at all. that's bad!
        if (!$response) {
        $errorMessage="SENDGRID SENT NO RESPONSE<br>";
        } else {
        $response=json_decode($response,true);
        //wasn't a success
        if ($response['message']!='success') {
        $errorMessage="SENDGRID SENDING ERROR<br>Error(s): ".implode("<br>",$response['errors']);
        }
        }
        
        //finish forming error message and save to log
        if ($errorMessage) {
        $errorMessage.="Subject: ".$subject."<br>To: ";
        if (is_array($to)) {
        $errorMessage.=implode(",",$to);
        //just one email, can add simply like this
        } else {
        $errorMessage.=$to;
        }
        //yourOwnLoggingFunction($errorMessage);
        }
        
        
        
            
        return "send";
    }    
    
public function orderplaced($cart_group_id)
      {  
    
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
        ->select('orders.*','store_orders.egg_eggless','store_orders.store_order_id','store_orders.product_name','store_orders.varient_image','store_orders.quantity','store_orders.unit','store_orders.varient_id','store_orders.qty','store_orders.price','store_orders.total_mrp','store_orders.order_cart_id','store_orders.order_date','store_orders.repeat_orders','store_orders.store_approval','store_orders.store_id','store_orders.description','store_orders.tx_per','store_orders.price_without_tax','store_orders.tx_price','store_orders.tx_name','store_orders.type','store_orders.repeated_order_cart','store_orders.incart_noti','store_orders.buying_price','store_orders.device_id','store_orders.delivery_type','store_orders.delivery_time','store_orders.size_of_product','store_orders.personalized_message','store_orders.date','store_orders.selectbox','store_orders.image','store_orders.text','store_orders.textarea','store_orders.other_message')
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
        // $subject="New order confirmation. (Order ID #".$cart_group_id.")";
        
         $subject="Your order #{$cart_group_id} is confirmed. Crafted with love, just for you.";


        $message = view('sendgrid_mail/orderplaced',
        ['data'=>$data])->render();
        
        
           // Replace these values with your own
            $sendgridApiKey = env('SENDGRID_API_KEY');
            $fromEmail = 'noreply@byyu.com';
            $fromName = 'byyu';
            $toEmail = $to;
            $subject = $subject;
            $message = $message;
            $bccEmails = ['yash.upaganlawar@byyu.com', 'pinkey@byyu.com','priyank.singhal@byyu.com','atul@byyu.com'];
            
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
            return "send";
        
        
       /* if (!$to) return;
        if (!defined('SENDGRID_API_KEY'))
        define("SENDGRID_API_KEY",env('SENDGRID_API_KEY'));
        $errorMessage='';
        //start the params
        $params=[
        'from'=> "noreply@byyu.com",
        'fromname'=> "byyu",
        'subject'=> $subject,
        'text'=> preg_replace("/\n\s+/","\n",rtrim(html_entity_decode(strip_tags($message)))),
        'html'=> $message,
        ];
        
        //if we have an array of email addresses, add a to[i] param for each
        if (is_array($to)) {
        $i=0;
        foreach($to as $t) $params['to['.$i++.']']=$t;
        //just one email, can add simply like this
        } else {
        $params['to']=$to;
        }
        
        // Generate curl request
        $session = curl_init('https://api.sendgrid.com/api/mail.send.json');
        // Tell PHP not to use SSLv3 (instead opting for TLS)
        curl_setopt($session, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
        curl_setopt($session, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.SENDGRID_API_KEY));
        // Tell curl to use HTTP POST
        curl_setopt ($session, CURLOPT_POST, true);
        // Tell curl that this is the body of the POST
        curl_setopt ($session, CURLOPT_POSTFIELDS, $params);
        // Tell curl not to return headers, but do return the response
        curl_setopt($session, CURLOPT_HEADER, false);
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);
        //execute and obtain response
        $response = curl_exec($session);
        curl_close($session);
        
        //no response at all. that's bad!
        if (!$response) {
        $errorMessage="SENDGRID SENT NO RESPONSE<br>";
        } else {
        $response=json_decode($response,true);
        //wasn't a success
        if ($response['message']!='success') {
        $errorMessage="SENDGRID SENDING ERROR<br>Error(s): ".implode("<br>",$response['errors']);
        }
        }
        
        //finish forming error message and save to log
        if ($errorMessage) {
        $errorMessage.="Subject: ".$subject."<br>To: ";
        if (is_array($to)) {
        $errorMessage.=implode(",",$to);
        //just one email, can add simply like this
        } else {
        $errorMessage.=$to;
        }
        //yourOwnLoggingFunction($errorMessage);
        }
        return "send";
        */
    }   
 
public function orderprocessingMail($cart_id)
      {  
    
        $getorders = DB::table('orders')
        ->join('users','users.id','=','orders.user_id')
        ->join('address','address.address_id','=','orders.address_id')
        ->select('orders.*','users.email','users.name','address.*')
        ->where('cart_id', $cart_id)
        ->first(); 
        
        $getUser = DB::table('orders')
        ->where('cart_id', $cart_id)
        ->get(); 
        
        $result = DB::table('orders')
        ->selectRaw('SUM(total_products_mrp) as total_products_mrp, SUM(delivery_charge) as delivery_charge')
        ->where('cart_id', $cart_id)
        ->first();
        
        // Access the result
        $totalProductsMRP = $result->total_products_mrp;
        $deliveryCharge = $result->delivery_charge;
        
        $result_orders = DB::table('orders')
        ->select('orders.*','store_orders.store_order_id','store_orders.product_name','store_orders.varient_image','store_orders.quantity','store_orders.unit','store_orders.varient_id','store_orders.qty','store_orders.price','store_orders.total_mrp','store_orders.order_cart_id','store_orders.order_date','store_orders.repeat_orders','store_orders.store_approval','store_orders.store_id','store_orders.description','store_orders.tx_per','store_orders.price_without_tax','store_orders.tx_price','store_orders.tx_name','store_orders.type','store_orders.repeated_order_cart','store_orders.incart_noti','store_orders.buying_price','store_orders.device_id','store_orders.delivery_type','store_orders.delivery_time','store_orders.size_of_product','store_orders.personalized_message','store_orders.date','store_orders.selectbox','store_orders.image','store_orders.text','store_orders.textarea')
        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id')
        ->where('cart_id',$cart_id)
        ->get(); 
        
        $data = array(
        'order_no'=>$getorders->cart_id,
        'order_date'=>$getorders->order_date,
        'name'=>$getorders->name,
        'receiver_name'=>$getorders->receiver_name,
        'address'=>$getorders->house_no.",".$getorders->society.",".$getorders->city.",".$getorders->landmark.",".$getorders->state,
        'totalproductsmrp'=>$totalProductsMRP,
        'deliverycharge'=>$deliveryCharge,
        'orders_details'=>$result_orders,
        'house_no'=>$getorders->house_no,
        'society'=>$getorders->society,
        'city'=>$getorders->city,
        'landmark'=>$getorders->landmark,
        'state'=>$getorders->state,
        );

        $to=$getorders->email;
        $subject="Your Gift is Being Prepared! ( Product ID #".$cart_id." )";
        $message = view('sendgrid_mail/processingorder',
        ['data'=>$data])->render();
        
        if (!$to) return;
        if (!defined('SENDGRID_API_KEY'))
        define("SENDGRID_API_KEY",env('SENDGRID_API_KEY'));
        $errorMessage='';
        //start the params
        $params=[
        'from'=> "noreply@byyu.com",
        'fromname'=> "byyu",
        'subject'=> $subject,
        'text'=> preg_replace("/\n\s+/","\n",rtrim(html_entity_decode(strip_tags($message)))),
        'html'=> $message,
        ];
        
        //if we have an array of email addresses, add a to[i] param for each
        if (is_array($to)) {
        $i=0;
        foreach($to as $t) $params['to['.$i++.']']=$t;
        //just one email, can add simply like this
        } else {
        $params['to']=$to;
        }
        
        // Generate curl request
        $session = curl_init('https://api.sendgrid.com/api/mail.send.json');
        // Tell PHP not to use SSLv3 (instead opting for TLS)
        curl_setopt($session, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
        curl_setopt($session, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.SENDGRID_API_KEY));
        // Tell curl to use HTTP POST
        curl_setopt ($session, CURLOPT_POST, true);
        // Tell curl that this is the body of the POST
        curl_setopt ($session, CURLOPT_POSTFIELDS, $params);
        // Tell curl not to return headers, but do return the response
        curl_setopt($session, CURLOPT_HEADER, false);
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);
        //execute and obtain response
        $response = curl_exec($session);
        curl_close($session);
        
        //no response at all. that's bad!
        if (!$response) {
        $errorMessage="SENDGRID SENT NO RESPONSE<br>";
        } else {
        $response=json_decode($response,true);
        //wasn't a success
        if ($response['message']!='success') {
        $errorMessage="SENDGRID SENDING ERROR<br>Error(s): ".implode("<br>",$response['errors']);
        }
        }
        
        //finish forming error message and save to log
        if ($errorMessage) {
        $errorMessage.="Subject: ".$subject."<br>To: ";
        if (is_array($to)) {
        $errorMessage.=implode(",",$to);
        //just one email, can add simply like this
        } else {
        $errorMessage.=$to;
        }
        //yourOwnLoggingFunction($errorMessage);
        }
        
        
        
            
        return "send";
    }    
    
public function orderreadyforpickupMail($cart_id)
      {  
    
        $getorders = DB::table('orders')
        ->join('users','users.id','=','orders.user_id')
        ->join('address','address.address_id','=','orders.address_id')
        ->select('orders.*','users.email','users.name','address.*')
        ->where('cart_id', $cart_id)
        ->first(); 
        
        $getUser = DB::table('orders')
        ->where('cart_id', $cart_id)
        ->get(); 
        
        $result = DB::table('orders')
        ->selectRaw('SUM(total_products_mrp) as total_products_mrp, SUM(delivery_charge) as delivery_charge')
        ->where('cart_id', $cart_id)
        ->first();
        
        // Access the result
        $totalProductsMRP = $result->total_products_mrp;
        $deliveryCharge = $result->delivery_charge;
        
        $result_orders = DB::table('orders')
        ->select('orders.*','store_orders.store_order_id','store_orders.product_name','store_orders.varient_image','store_orders.quantity','store_orders.unit','store_orders.varient_id','store_orders.qty','store_orders.price','store_orders.total_mrp','store_orders.order_cart_id','store_orders.order_date','store_orders.repeat_orders','store_orders.store_approval','store_orders.store_id','store_orders.description','store_orders.tx_per','store_orders.price_without_tax','store_orders.tx_price','store_orders.tx_name','store_orders.type','store_orders.repeated_order_cart','store_orders.incart_noti','store_orders.buying_price','store_orders.device_id','store_orders.delivery_type','store_orders.delivery_time','store_orders.size_of_product','store_orders.personalized_message','store_orders.date','store_orders.selectbox','store_orders.image','store_orders.text','store_orders.textarea')
        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id')
        ->where('cart_id',$cart_id)
        ->get(); 
        
        $data = array(
        'order_no'=>$getorders->cart_id,
        'order_date'=>$getorders->order_date,
        'name'=>$getorders->name,
        'receiver_name'=>$getorders->receiver_name,
        'address'=>$getorders->house_no.",".$getorders->society.",".$getorders->city.",".$getorders->landmark.",".$getorders->state,
        'totalproductsmrp'=>$totalProductsMRP,
        'deliverycharge'=>$deliveryCharge,
        'orders_details'=>$result_orders,
        'house_no'=>$getorders->house_no,
        'society'=>$getorders->society,
        'city'=>$getorders->city,
        'landmark'=>$getorders->landmark,
        'state'=>$getorders->state,
        );

        $to=$getorders->email;
        $subject="Your byyu Gift Shipment is Awaiting Pickup! ( Product ID #".$cart_id." )";
        $message = view('sendgrid_mail/orderreadyforpickup',
        ['data'=>$data])->render();
        
        if (!$to) return;
        if (!defined('SENDGRID_API_KEY'))
        define("SENDGRID_API_KEY",env('SENDGRID_API_KEY'));
        $errorMessage='';
        //start the params
        $params=[
        'from'=> "noreply@byyu.com",
        'fromname'=> "byyu",
        'subject'=> $subject,
        'text'=> preg_replace("/\n\s+/","\n",rtrim(html_entity_decode(strip_tags($message)))),
        'html'=> $message,
        ];
        
        //if we have an array of email addresses, add a to[i] param for each
        if (is_array($to)) {
        $i=0;
        foreach($to as $t) $params['to['.$i++.']']=$t;
        //just one email, can add simply like this
        } else {
        $params['to']=$to;
        }
        
        // Generate curl request
        $session = curl_init('https://api.sendgrid.com/api/mail.send.json');
        // Tell PHP not to use SSLv3 (instead opting for TLS)
        curl_setopt($session, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
        curl_setopt($session, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.SENDGRID_API_KEY));
        // Tell curl to use HTTP POST
        curl_setopt ($session, CURLOPT_POST, true);
        // Tell curl that this is the body of the POST
        curl_setopt ($session, CURLOPT_POSTFIELDS, $params);
        // Tell curl not to return headers, but do return the response
        curl_setopt($session, CURLOPT_HEADER, false);
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);
        //execute and obtain response
        $response = curl_exec($session);
        curl_close($session);
        
        //no response at all. that's bad!
        if (!$response) {
        $errorMessage="SENDGRID SENT NO RESPONSE<br>";
        } else {
        $response=json_decode($response,true);
        //wasn't a success
        if ($response['message']!='success') {
        $errorMessage="SENDGRID SENDING ERROR<br>Error(s): ".implode("<br>",$response['errors']);
        }
        }
        
        //finish forming error message and save to log
        if ($errorMessage) {
        $errorMessage.="Subject: ".$subject."<br>To: ";
        if (is_array($to)) {
        $errorMessage.=implode(",",$to);
        //just one email, can add simply like this
        } else {
        $errorMessage.=$to;
        }
        //yourOwnLoggingFunction($errorMessage);
        }
        
        
        
            
        return "send";
    }    
    
public function orderoutfordeliveryMail($cart_id)
      {  
    
        $getorders = DB::table('orders')
        ->join('users','users.id','=','orders.user_id')
        ->join('address','address.address_id','=','orders.address_id')
        ->select('orders.*','users.email','users.name','address.*')
        ->where('cart_id', $cart_id)
        ->first(); 
        
        $getUser = DB::table('orders')
        ->where('cart_id', $cart_id)
        ->get(); 
        
        $result = DB::table('orders')
        ->selectRaw('SUM(total_products_mrp) as total_products_mrp, SUM(delivery_charge) as delivery_charge')
        ->where('cart_id', $cart_id)
        ->first();
        
        // Access the result
        $totalProductsMRP = $result->total_products_mrp;
        $deliveryCharge = $result->delivery_charge;
        
        $result_orders = DB::table('orders')
        ->select('orders.*','store_orders.store_order_id','store_orders.product_name','store_orders.varient_image','store_orders.quantity','store_orders.unit','store_orders.varient_id','store_orders.qty','store_orders.price','store_orders.total_mrp','store_orders.order_cart_id','store_orders.order_date','store_orders.repeat_orders','store_orders.store_approval','store_orders.store_id','store_orders.description','store_orders.tx_per','store_orders.price_without_tax','store_orders.tx_price','store_orders.tx_name','store_orders.type','store_orders.repeated_order_cart','store_orders.incart_noti','store_orders.buying_price','store_orders.device_id','store_orders.delivery_type','store_orders.delivery_time','store_orders.size_of_product','store_orders.personalized_message','store_orders.date','store_orders.selectbox','store_orders.image','store_orders.text','store_orders.textarea')
        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id')
        ->where('cart_id',$cart_id)
        ->get(); 
        
        $data = array(
        'order_no'=>$getorders->cart_id,
        'order_date'=>$getorders->order_date,
        'name'=>$getorders->name,
        'receiver_name'=>$getorders->receiver_name,
        'address'=>$getorders->house_no.",".$getorders->society.",".$getorders->city.",".$getorders->landmark.",".$getorders->state,
        'totalproductsmrp'=>$totalProductsMRP,
        'deliverycharge'=>$deliveryCharge,
        'orders_details'=>$result_orders,
        'house_no'=>$getorders->house_no,
        'society'=>$getorders->society,
        'city'=>$getorders->city,
        'landmark'=>$getorders->landmark,
        'state'=>$getorders->state,
        );

        $to=$getorders->email;
        // $subject="Your Gift is Out for Delivery! ( Product ID #".$cart_id." )";
        $subject = "{$getorders->name}, Your order #{$cart_id} is out for delivery";
        $message = view('sendgrid_mail/orderoutfordelivery',
        ['data'=>$data])->render();
        
        if (!$to) return;
        if (!defined('SENDGRID_API_KEY'))
        define("SENDGRID_API_KEY",env('SENDGRID_API_KEY'));
        $errorMessage='';
        //start the params
        $params=[
        'from'=> "noreply@byyu.com",
        'fromname'=> "byyu",
        'subject'=> $subject,
        'text'=> preg_replace("/\n\s+/","\n",rtrim(html_entity_decode(strip_tags($message)))),
        'html'=> $message,
        ];
        
        //if we have an array of email addresses, add a to[i] param for each
        if (is_array($to)) {
        $i=0;
        foreach($to as $t) $params['to['.$i++.']']=$t;
        //just one email, can add simply like this
        } else {
        $params['to']=$to;
        }
        
        // Generate curl request
        $session = curl_init('https://api.sendgrid.com/api/mail.send.json');
        // Tell PHP not to use SSLv3 (instead opting for TLS)
        curl_setopt($session, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
        curl_setopt($session, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.SENDGRID_API_KEY));
        // Tell curl to use HTTP POST
        curl_setopt ($session, CURLOPT_POST, true);
        // Tell curl that this is the body of the POST
        curl_setopt ($session, CURLOPT_POSTFIELDS, $params);
        // Tell curl not to return headers, but do return the response
        curl_setopt($session, CURLOPT_HEADER, false);
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);
        //execute and obtain response
        $response = curl_exec($session);
        curl_close($session);
        
        //no response at all. that's bad!
        if (!$response) {
        $errorMessage="SENDGRID SENT NO RESPONSE<br>";
        } else {
        $response=json_decode($response,true);
        //wasn't a success
        if ($response['message']!='success') {
        $errorMessage="SENDGRID SENDING ERROR<br>Error(s): ".implode("<br>",$response['errors']);
        }
        }
        
        //finish forming error message and save to log
        if ($errorMessage) {
        $errorMessage.="Subject: ".$subject."<br>To: ";
        if (is_array($to)) {
        $errorMessage.=implode(",",$to);
        //just one email, can add simply like this
        } else {
        $errorMessage.=$to;
        }
        //yourOwnLoggingFunction($errorMessage);
        }
        
        
        
            
        return "send";
    }       

public function ordercompletedMail($cart_id)
      {  
    
        $getorders = DB::table('orders')
        ->join('users','users.id','=','orders.user_id')
        ->join('address','address.address_id','=','orders.address_id')
        ->select('orders.*','users.email','users.name','address.*')
        ->where('cart_id', $cart_id)
        ->first(); 
        
        $getUser = DB::table('orders')
        ->where('cart_id', $cart_id)
        ->get(); 
        
        $result = DB::table('orders')
        ->selectRaw('SUM(total_products_mrp) as total_products_mrp, SUM(delivery_charge) as delivery_charge')
        ->where('cart_id', $cart_id)
        ->first();
        
        // Access the result
        $totalProductsMRP = $result->total_products_mrp;
        $deliveryCharge = $result->delivery_charge;
        
        $result_orders = DB::table('orders')
        ->select('orders.*','store_orders.store_order_id','store_orders.product_name','store_orders.varient_image','store_orders.quantity','store_orders.unit','store_orders.varient_id','store_orders.qty','store_orders.price','store_orders.total_mrp','store_orders.order_cart_id','store_orders.order_date','store_orders.repeat_orders','store_orders.store_approval','store_orders.store_id','store_orders.description','store_orders.tx_per','store_orders.price_without_tax','store_orders.tx_price','store_orders.tx_name','store_orders.type','store_orders.repeated_order_cart','store_orders.incart_noti','store_orders.buying_price','store_orders.device_id','store_orders.delivery_type','store_orders.delivery_time','store_orders.size_of_product','store_orders.personalized_message','store_orders.date','store_orders.selectbox','store_orders.image','store_orders.text','store_orders.textarea')
        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id')
        ->where('cart_id',$cart_id)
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
        'coupon_code'=>$getorders->coupon_code,
        'house_no'=>$getorders->house_no,
        'society'=>$getorders->society,
        'city'=>$getorders->city,
        'landmark'=>$getorders->landmark,
        'state'=>$getorders->state,
        );

        //$to=$getorders->email;
        $to=$getorders->email;
        // $subject="Your Gift is Delivered! Spread the Joy! ( Product ID #".$cart_id." )";
        $subject = "Your order #{$cart_id} has been delivered";
        $message = view('sendgrid_mail/ordercompleted',
        ['data'=>$data])->render();
        
        // Replace these values with your own
            $sendgridApiKey = env('SENDGRID_API_KEY');
            $fromEmail = 'noreply@byyu.com';
            $fromName = 'byyu';
            $toEmail = $to;
            $subject = $subject;
            $message = $message;
            $bccEmails = ['yash.upaganlawar@byyu.com', 'pinkey@byyu.com','priyank.singhal@byyu.com','atul@byyu.com'];
            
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
            return "send";
        
        
        /*if (!$to) return;
        if (!defined('SENDGRID_API_KEY'))
        define("SENDGRID_API_KEY",env('SENDGRID_API_KEY'));
        $errorMessage='';
        //start the params
        $params=[
        'from'=> "noreply@byyu.com",
        'fromname'=> "byyu",
        'subject'=> $subject,
        'text'=> preg_replace("/\n\s+/","\n",rtrim(html_entity_decode(strip_tags($message)))),
        'html'=> $message,
        ];
        
        //if we have an array of email addresses, add a to[i] param for each
        if (is_array($to)) {
        $i=0;
        foreach($to as $t) $params['to['.$i++.']']=$t;
        //just one email, can add simply like this
        } else {
        $params['to']=$to;
        }
        
        // Generate curl request
        $session = curl_init('https://api.sendgrid.com/api/mail.send.json');
        // Tell PHP not to use SSLv3 (instead opting for TLS)
        curl_setopt($session, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
        curl_setopt($session, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.SENDGRID_API_KEY));
        // Tell curl to use HTTP POST
        curl_setopt ($session, CURLOPT_POST, true);
        // Tell curl that this is the body of the POST
        curl_setopt ($session, CURLOPT_POSTFIELDS, $params);
        // Tell curl not to return headers, but do return the response
        curl_setopt($session, CURLOPT_HEADER, false);
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);
        //execute and obtain response
        $response = curl_exec($session);
        curl_close($session);
        
        //no response at all. that's bad!
        if (!$response) {
        $errorMessage="SENDGRID SENT NO RESPONSE<br>";
        } else {
        $response=json_decode($response,true);
        //wasn't a success
        if ($response['message']!='success') {
        $errorMessage="SENDGRID SENDING ERROR<br>Error(s): ".implode("<br>",$response['errors']);
        }
        }
        
        //finish forming error message and save to log
        if ($errorMessage) {
        $errorMessage.="Subject: ".$subject."<br>To: ";
        if (is_array($to)) {
        $errorMessage.=implode(",",$to);
        //just one email, can add simply like this
        } else {
        $errorMessage.=$to;
        }
        //yourOwnLoggingFunction($errorMessage);
        }
        
        return "send";*/
        
    } 
        
public function orderrefundMail($cart_id)
      {  
    
        $getorders = DB::table('orders')
        ->join('users','users.id','=','orders.user_id')
        ->join('address','address.address_id','=','orders.address_id')
        ->select('orders.*','users.email','users.name','address.*')
        ->where('cart_id', $cart_id)
        ->first(); 
        
        $getUser = DB::table('orders')
        ->where('cart_id', $cart_id)
        ->get(); 
        
        $result = DB::table('orders')
        ->select('orders.*','store_orders.store_order_id','store_orders.product_name','store_orders.varient_image','store_orders.quantity','store_orders.unit','store_orders.varient_id','store_orders.qty','store_orders.price','store_orders.total_mrp','store_orders.order_cart_id','store_orders.order_date','store_orders.repeat_orders','store_orders.store_approval','store_orders.store_id','store_orders.description','store_orders.tx_per','store_orders.price_without_tax','store_orders.tx_price','store_orders.tx_name','store_orders.type','store_orders.repeated_order_cart','store_orders.incart_noti','store_orders.buying_price','store_orders.device_id','store_orders.delivery_type','store_orders.delivery_time','store_orders.size_of_product','store_orders.personalized_message','store_orders.date','store_orders.selectbox','store_orders.image','store_orders.text','store_orders.textarea')
        ->selectRaw('SUM(total_products_mrp) as total_products_mrp, SUM(delivery_charge) as delivery_charge')
        ->join('store_orders','orders.cart_id','=','store_orders.order_cart_id')
        ->where('cart_id', $cart_id)
        ->first();
        
        // Access the result
        $totalProductsMRP = $result->total_products_mrp;
        $deliveryCharge = $result->delivery_charge;
        
        $result_orders = DB::table('orders')
        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id')
        ->where('cart_id',$cart_id)
        ->get(); 
        
        $data = array(
        'order_no'=>$getorders->cart_id,
        'order_date'=>$getorders->order_date,
        'name'=>$getorders->name,
        'receiver_name'=>$getorders->receiver_name,
        'address'=>$getorders->house_no.",".$getorders->society.",".$getorders->city.",".$getorders->landmark.",".$getorders->state,
        'totalproductsmrp'=>$totalProductsMRP,
        'deliverycharge'=>$deliveryCharge,
        'orders_details'=>$result_orders,
        'house_no'=>$getorders->house_no,
        'society'=>$getorders->society,
        'city'=>$getorders->city,
        'landmark'=>$getorders->landmark,
        'state'=>$getorders->state,
        );

        //$to=$getorders->email;
        $to=$getorders->email;
        $subject="Your product ID ( Product ID #".$cart_id." ) Refund Confirmation";
        $message = view('sendgrid_mail/orderrefund',
        ['data'=>$data])->render();
        
        
        // Replace these values with your own
            $sendgridApiKey = env('SENDGRID_API_KEY');
            $fromEmail = 'noreply@byyu.com';
            $fromName = 'byyu';
            $toEmail = $to;
            $subject = $subject;
            $message = $message;
            $bccEmails = ['yash.upaganlawar@byyu.com', 'pinkey@byyu.com','priyank.singhal@byyu.com','atul@byyu.com'];
            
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
            return "send";
        
        
        /*if (!$to) return;
        if (!defined('SENDGRID_API_KEY'))
        define("SENDGRID_API_KEY",env('SENDGRID_API_KEY'));
        $errorMessage='';
        //start the params
        $params=[
        'from'=> "noreply@byyu.com",
        'fromname'=> "byyu",
        'subject'=> $subject,
        'text'=> preg_replace("/\n\s+/","\n",rtrim(html_entity_decode(strip_tags($message)))),
        'html'=> $message,
        ];
        
        //if we have an array of email addresses, add a to[i] param for each
        if (is_array($to)) {
        $i=0;
        foreach($to as $t) $params['to['.$i++.']']=$t;
        //just one email, can add simply like this
        } else {
        $params['to']=$to;
        }
        
        // Generate curl request
        $session = curl_init('https://api.sendgrid.com/api/mail.send.json');
        // Tell PHP not to use SSLv3 (instead opting for TLS)
        curl_setopt($session, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
        curl_setopt($session, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.SENDGRID_API_KEY));
        // Tell curl to use HTTP POST
        curl_setopt ($session, CURLOPT_POST, true);
        // Tell curl that this is the body of the POST
        curl_setopt ($session, CURLOPT_POSTFIELDS, $params);
        // Tell curl not to return headers, but do return the response
        curl_setopt($session, CURLOPT_HEADER, false);
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);
        //execute and obtain response
        $response = curl_exec($session);
        curl_close($session);
        
        //no response at all. that's bad!
        if (!$response) {
        $errorMessage="SENDGRID SENT NO RESPONSE<br>";
        } else {
        $response=json_decode($response,true);
        //wasn't a success
        if ($response['message']!='success') {
        $errorMessage="SENDGRID SENDING ERROR<br>Error(s): ".implode("<br>",$response['errors']);
        }
        }
        
        //finish forming error message and save to log
        if ($errorMessage) {
        $errorMessage.="Subject: ".$subject."<br>To: ";
        if (is_array($to)) {
        $errorMessage.=implode(",",$to);
        //just one email, can add simply like this
        } else {
        $errorMessage.=$to;
        }
        //yourOwnLoggingFunction($errorMessage);
        }
        return "send";*/
    }         

public function ordercancelMail($cart_id)
      {  
    
        $getorders = DB::table('orders')
        ->join('users','users.id','=','orders.user_id')
        ->join('address','address.address_id','=','orders.address_id')
        ->select('orders.*','users.email','users.name','address.*')
        ->where('cart_id', $cart_id)
        ->first(); 
        
        $getUser = DB::table('orders')
        ->where('cart_id', $cart_id)
        ->get(); 
        
        $result = DB::table('orders')
        ->select('orders.*','store_orders.store_order_id','store_orders.product_name','store_orders.varient_image','store_orders.quantity','store_orders.unit','store_orders.varient_id','store_orders.qty','store_orders.price','store_orders.total_mrp','store_orders.order_cart_id','store_orders.order_date','store_orders.repeat_orders','store_orders.store_approval','store_orders.store_id','store_orders.description','store_orders.tx_per','store_orders.price_without_tax','store_orders.tx_price','store_orders.tx_name','store_orders.type','store_orders.repeated_order_cart','store_orders.incart_noti','store_orders.buying_price','store_orders.device_id','store_orders.delivery_type','store_orders.delivery_time','store_orders.size_of_product','store_orders.personalized_message','store_orders.date','store_orders.selectbox','store_orders.image','store_orders.text','store_orders.textarea')
        ->selectRaw('SUM(total_products_mrp) as total_products_mrp, SUM(delivery_charge) as delivery_charge')
        ->join('store_orders','orders.cart_id','=','store_orders.order_cart_id')
        ->where('cart_id', $cart_id)
        ->first();
        
        // Access the result
        $totalProductsMRP = $result->total_products_mrp;
        $deliveryCharge = $result->delivery_charge;
        $totalqty=$result->qty;
        $product_name=$result->product_name;
        $varient_image=$result->varient_image;
        
        $result_orders = DB::table('orders')
        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id')
        ->where('cart_id',$cart_id)
        ->get(); 
        
        $data = array(
        'order_no'=>$getorders->cart_id,
        'order_date'=>$getorders->order_date,
        'name'=>$getorders->name,
        'cancel_reason'=>$getorders->cancel_reason,
        'receiver_name'=>$getorders->receiver_name,
        'address'=>$getorders->house_no.",".$getorders->society.",".$getorders->city.",".$getorders->landmark.",".$getorders->state,
        'totalproductsmrp'=>$totalProductsMRP,
        'deliverycharge'=>$deliveryCharge,
        'orders_details'=>$result_orders,
        'house_no'=>$getorders->house_no,
        'society'=>$getorders->society,
        'city'=>$getorders->city,
        'landmark'=>$getorders->landmark,
        'state'=>$getorders->state,
        'totalqty'=>$totalqty,
        'product_name'=>$product_name,
        'varient_image'=>$varient_image
        );

        //$to=$getorders->email;
        $to=$getorders->email;
        $subject="Your product ID ( Product ID #".$cart_id." ) Has Been Canceled";
        $message = view('sendgrid_mail/cancelledorder',
        ['data'=>$data])->render();
        
        // Replace these values with your own
            $sendgridApiKey = env('SENDGRID_API_KEY');
            $fromEmail = 'noreply@byyu.com';
            $fromName = 'byyu';
            $toEmail = $to;
            $subject = $subject;
            $message = $message;
            $bccEmails = ['yash.upaganlawar@byyu.com', 'pinkey@byyu.com','priyank.singhal@byyu.com','atul@byyu.com'];
            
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
            return "send";
        
        
        /*if (!$to) return;
        if (!defined('SENDGRID_API_KEY'))
        define("SENDGRID_API_KEY",env('SENDGRID_API_KEY'));
        $errorMessage='';
        //start the params
        $params=[
        'from'=> "noreply@byyu.com",
        'fromname'=> "byyu",
        'subject'=> $subject,
        'text'=> preg_replace("/\n\s+/","\n",rtrim(html_entity_decode(strip_tags($message)))),
        'html'=> $message,
        ];
        
        //if we have an array of email addresses, add a to[i] param for each
        if (is_array($to)) {
        $i=0;
        foreach($to as $t) $params['to['.$i++.']']=$t;
        //just one email, can add simply like this
        } else {
        $params['to']=$to;
        }
        
        // Generate curl request
        $session = curl_init('https://api.sendgrid.com/api/mail.send.json');
        // Tell PHP not to use SSLv3 (instead opting for TLS)
        curl_setopt($session, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
        curl_setopt($session, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.SENDGRID_API_KEY));
        // Tell curl to use HTTP POST
        curl_setopt ($session, CURLOPT_POST, true);
        // Tell curl that this is the body of the POST
        curl_setopt ($session, CURLOPT_POSTFIELDS, $params);
        // Tell curl not to return headers, but do return the response
        curl_setopt($session, CURLOPT_HEADER, false);
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);
        //execute and obtain response
        $response = curl_exec($session);
        curl_close($session);
        
        //no response at all. that's bad!
        if (!$response) {
        $errorMessage="SENDGRID SENT NO RESPONSE<br>";
        } else {
        $response=json_decode($response,true);
        //wasn't a success
        if ($response['message']!='success') {
        $errorMessage="SENDGRID SENDING ERROR<br>Error(s): ".implode("<br>",$response['errors']);
        }
        }
        
        //finish forming error message and save to log
        if ($errorMessage) {
        $errorMessage.="Subject: ".$subject."<br>To: ";
        if (is_array($to)) {
        $errorMessage.=implode(",",$to);
        //just one email, can add simply like this
        } else {
        $errorMessage.=$to;
        }
        //yourOwnLoggingFunction($errorMessage);
        }
        return "send";
        */
    }   
    
public function orderfeedbackMail($cart_id)
      {  
    
        $getorders = DB::table('orders')
        ->join('users','users.id','=','orders.user_id')
        ->join('address','address.address_id','=','orders.address_id')
        ->select('orders.*','users.email','address.*')
        ->where('cart_id', $cart_id)
        ->first(); 
        
        $getUser = DB::table('orders')
        ->where('cart_id', $cart_id)
        ->get(); 
        
        $result = DB::table('orders')
        ->selectRaw('SUM(total_products_mrp) as total_products_mrp, SUM(delivery_charge) as delivery_charge')
        ->where('cart_id', $cart_id)
        ->first();
        
        // Access the result
        $totalProductsMRP = $result->total_products_mrp;
        $deliveryCharge = $result->delivery_charge;
        
        $result_orders = DB::table('orders')
        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id')
        ->where('cart_id',$cart_id)
        ->get(); 
        
        $data = array(
        'order_no'=>$getorders->cart_id,
        'order_date'=>$getorders->order_date,
        'receiver_name'=>$getorders->receiver_name,
        'address'=>$getorders->house_no.",".$getorders->society.",".$getorders->city.",".$getorders->landmark.",".$getorders->state,
        'totalproductsmrp'=>$totalProductsMRP,
        'deliverycharge'=>$deliveryCharge,
        'orders_details'=>$result_orders,
        'house_no'=>$getorders->house_no,
        'society'=>$getorders->society,
        'city'=>$getorders->city,
        'landmark'=>$getorders->landmark,
        'state'=>$getorders->state,
        );

        $to=$getorders->email;
        $subject="We'd Love Your Feedback on Your Recent Order";
        $message = view('sendgrid_mail/feedbackmail',
        ['data'=>$data])->render();
        
        if (!$to) return;
        if (!defined('SENDGRID_API_KEY'))
        define("SENDGRID_API_KEY",env('SENDGRID_API_KEY'));
        $errorMessage='';
        //start the params
        $params=[
        'from'=> "noreply@byyu.com",
        'fromname'=> "byyu",
        'subject'=> $subject,
        'text'=> preg_replace("/\n\s+/","\n",rtrim(html_entity_decode(strip_tags($message)))),
        'html'=> $message,
        ];
        
        //if we have an array of email addresses, add a to[i] param for each
        if (is_array($to)) {
        $i=0;
        foreach($to as $t) $params['to['.$i++.']']=$t;
        //just one email, can add simply like this
        } else {
        $params['to']=$to;
        }
        
        // Generate curl request
        $session = curl_init('https://api.sendgrid.com/api/mail.send.json');
        // Tell PHP not to use SSLv3 (instead opting for TLS)
        curl_setopt($session, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
        curl_setopt($session, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.SENDGRID_API_KEY));
        // Tell curl to use HTTP POST
        curl_setopt ($session, CURLOPT_POST, true);
        // Tell curl that this is the body of the POST
        curl_setopt ($session, CURLOPT_POSTFIELDS, $params);
        // Tell curl not to return headers, but do return the response
        curl_setopt($session, CURLOPT_HEADER, false);
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);
        //execute and obtain response
        $response = curl_exec($session);
        curl_close($session);
        
        //no response at all. that's bad!
        if (!$response) {
        $errorMessage="SENDGRID SENT NO RESPONSE<br>";
        } else {
        $response=json_decode($response,true);
        //wasn't a success
        if ($response['message']!='success') {
        $errorMessage="SENDGRID SENDING ERROR<br>Error(s): ".implode("<br>",$response['errors']);
        }
        }
        
        //finish forming error message and save to log
        if ($errorMessage) {
        $errorMessage.="Subject: ".$subject."<br>To: ";
        if (is_array($to)) {
        $errorMessage.=implode(",",$to);
        //just one email, can add simply like this
        } else {
        $errorMessage.=$to;
        }
        //yourOwnLoggingFunction($errorMessage);
        }
        
        
            
        return "send";
    }     
    
    
public function otpmail($user_id,$otpval,$new_info)
      {  
    
        $getUser = DB::table('users')
        ->where('id', $user_id)
        ->first(); 
        $data = array('name' => $getUser->name,'otp' => $otpval);
        $to=$new_info;
        $subject="OTP Verification";
        $message = view('sendgrid_mail/otpmail',
        ['data'=>$data])->render();
        
        if (!$to) return;
        if (!defined('SENDGRID_API_KEY'))
        define("SENDGRID_API_KEY",env('SENDGRID_API_KEY'));
        $errorMessage='';
        //start the params
        $params=[
        'from'=> "noreply@byyu.com",
        'fromname'=> "byyu",
        'subject'=> $subject,
        'text'=> preg_replace("/\n\s+/","\n",rtrim(html_entity_decode(strip_tags($message)))),
        'html'=> $message,
        ];
        
        //if we have an array of email addresses, add a to[i] param for each
        if (is_array($to)) {
        $i=0;
        foreach($to as $t) $params['to['.$i++.']']=$t;
        //just one email, can add simply like this
        } else {
        $params['to']=$to;
        }
        
        // Generate curl request
        $session = curl_init('https://api.sendgrid.com/api/mail.send.json');
        // Tell PHP not to use SSLv3 (instead opting for TLS)
        curl_setopt($session, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
        curl_setopt($session, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.SENDGRID_API_KEY));
        // Tell curl to use HTTP POST
        curl_setopt ($session, CURLOPT_POST, true);
        // Tell curl that this is the body of the POST
        curl_setopt ($session, CURLOPT_POSTFIELDS, $params);
        // Tell curl not to return headers, but do return the response
        curl_setopt($session, CURLOPT_HEADER, false);
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);
        //execute and obtain response
        $response = curl_exec($session);
        curl_close($session);
        
        //no response at all. that's bad!
        if (!$response) {
        $errorMessage="SENDGRID SENT NO RESPONSE<br>";
        } else {
        $response=json_decode($response,true);
        //wasn't a success
        if ($response['message']!='success') {
        $errorMessage="SENDGRID SENDING ERROR<br>Error(s): ".implode("<br>",$response['errors']);
        }
        }
        
        //finish forming error message and save to log
        if ($errorMessage) {
        $errorMessage.="Subject: ".$subject."<br>To: ";
        if (is_array($to)) {
        $errorMessage.=implode(",",$to);
        //just one email, can add simply like this
        } else {
        $errorMessage.=$to;
        }
        //yourOwnLoggingFunction($errorMessage);
        }
        
            
        return "send";
    }          
    

//======================================= Vendors Mail =================================================
//======================================================================================================
//======================================================================================================
//======================================================================================================
//======================================================================================================
//======================================================================================================
//======================================================================================================
//======================================================================================================

public function orderplacedVendor($cart_group_id)
      {  
    
        
         $getorders = DB::table('orders')
        ->join('store','store.id','=','orders.store_id')
        ->join('address','address.address_id','=','orders.address_id')
        ->select('orders.*','store.email','address.*','store.store_name','store.admin_share')
        ->where('group_cart_id', $cart_group_id)
        ->get(); 
        
        foreach ($getorders as $order) {
        $cart_id=$order->cart_id;
        $getUser = DB::table('orders')
        ->where('cart_id', $cart_id)
        ->get(); 
        
        $result = DB::table('orders')
        ->selectRaw('SUM(total_products_mrp) as total_products_mrp, SUM(delivery_charge) as delivery_charge')
        ->where('cart_id', $cart_id)
        ->first();
        
        // Access the result
        $totalProductsMRP = $result->total_products_mrp;
        $deliveryCharge = $result->delivery_charge;
        
        $result_orders = DB::table('orders')
        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id')
        ->where('cart_id',$cart_id)
        ->get(); 
        
         $result_ordersss = DB::table('orders')
        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id')
        ->where('cart_id',$cart_id)
        ->first();
        
        $store_orders_personalized = DB::table('store_orders_personalized')
        ->where('store_order_id',$result_ordersss->store_order_id)
        ->get();
        
        
        
        $data = array(
        'order_no'=>$cart_group_id,
        'order_date'=>$order->order_date,
        'receiver_name'=>$order->receiver_name,
        'name'=>$order->store_name,
        'address'=>$order->house_no.",".$order->society.",".$order->city.",".$order->landmark.",".$order->state,
        'totalproductsmrp'=>$totalProductsMRP,
        'deliverycharge'=>$deliveryCharge,
        'orders_details'=>$result_orders,
        'coupon_code'=>$order->coupon_code,
        'admin_share'=>$order->admin_share,
        'house_no'=>$order->house_no,
        'society'=>$order->society,
        'city'=>$order->city,
        'landmark'=>$order->landmark,
        'state'=>$order->state,
        'lat'=>$order->lat,
        'lng'=>$order->lng,
        'store_orders_personalized'=>$store_orders_personalized
        );

        //$to=$getorders->email;
        $toemail=$order->email;
        $emailArray = explode(',', $toemail);
        $to = array_map('trim', $emailArray);
        
        $subject="New Order Confirmation ( Order ID #".$cart_group_id." ) ";
        $message = view('sendgrid_mail/orderplacedvendor',
        ['data'=>$data])->render();
        
        if (!$to) return;
        if (!defined('SENDGRID_API_KEY'))
        define("SENDGRID_API_KEY",env('SENDGRID_API_KEY'));
        $errorMessage='';
        //start the params
        $params=[
        'from'=> "noreply@byyu.com",
        'fromname'=> "byyu",
        // 'cc' => ['yash.upaganlawar@byyu.com', 'pinkey@byyu.com'],
        'subject'=> $subject,
        'text'=> preg_replace("/\n\s+/","\n",rtrim(html_entity_decode(strip_tags($message)))),
        'html'=> $message,
        ];
        
        //if we have an array of email addresses, add a to[i] param for each
        if (is_array($to)) {
        $i=0;
        foreach($to as $t) $params['to['.$i++.']']=$t;
        //just one email, can add simply like this
        } else {
        $params['to']=$to;
        }
        
        // Generate curl request
        $session = curl_init('https://api.sendgrid.com/api/mail.send.json');
        // Tell PHP not to use SSLv3 (instead opting for TLS)
        curl_setopt($session, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
        curl_setopt($session, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.SENDGRID_API_KEY));
        // Tell curl to use HTTP POST
        curl_setopt ($session, CURLOPT_POST, true);
        // Tell curl that this is the body of the POST
        curl_setopt ($session, CURLOPT_POSTFIELDS, $params);
        // Tell curl not to return headers, but do return the response
        curl_setopt($session, CURLOPT_HEADER, false);
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);
        //execute and obtain response
        $response = curl_exec($session);
        curl_close($session);
        
        //no response at all. that's bad!
        if (!$response) {
        $errorMessage="SENDGRID SENT NO RESPONSE<br>";
        } else {
        $response=json_decode($response,true);
        //wasn't a success
        if ($response['message']!='success') {
        $errorMessage="SENDGRID SENDING ERROR<br>Error(s): ".implode("<br>",$response['errors']);
        }
        }
        
        //finish forming error message and save to log
        if ($errorMessage) {
        $errorMessage.="Subject: ".$subject."<br>To: ";
        if (is_array($to)) {
        $errorMessage.=implode(",",$to);
        //just one email, can add simply like this
        } else {
        $errorMessage.=$to;
        }
        //yourOwnLoggingFunction($errorMessage);
        }
        
        }
        
            
        return "send";
    }   

public function ordercompletedMailVendor($cart_id)
      {  
    
        $getorders = DB::table('orders')
        ->join('store','store.id','=','orders.store_id')
        ->join('address','address.address_id','=','orders.address_id')
        ->select('orders.*','store.email','address.*','store.store_name','store.admin_share')
        ->where('cart_id', $cart_id)
        ->first(); 
        
        $getUser = DB::table('orders')
        ->where('cart_id', $cart_id)
        ->get(); 
        
        $result = DB::table('orders')
        ->selectRaw('SUM(total_products_mrp) as total_products_mrp, SUM(delivery_charge) as delivery_charge')
        ->where('cart_id', $cart_id)
        ->first();
        
        // Access the result
        $totalProductsMRP = $result->total_products_mrp;
        $deliveryCharge = $result->delivery_charge;
        
        $result_orders = DB::table('orders')
        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id')
        ->where('cart_id',$cart_id)
        ->get(); 
        
        $data = array(
        'order_no'=>$getorders->cart_id,
        'order_date'=>$getorders->order_date,
        'name'=>$getorders->store_name,
        'receiver_name'=>$getorders->receiver_name,
        'address'=>$getorders->house_no.",".$getorders->society.",".$getorders->city.",".$getorders->landmark.",".$getorders->state,
        'totalproductsmrp'=>$totalProductsMRP,
        'deliverycharge'=>$deliveryCharge,
        'orders_details'=>$result_orders,
        'admin_share'=>$getorders->admin_share,
        'house_no'=>$getorders->house_no,
        'society'=>$getorders->society,
        'city'=>$getorders->city,
        'landmark'=>$getorders->landmark,
        'state'=>$getorders->state,
        );

        $to=$getorders->email;
        $subject="Order is Completed ( Product ID #".$cart_id." )";
        $message = view('sendgrid_mail/ordercompletedvendor',
        ['data'=>$data])->render();
        
        if (!$to) return;
        if (!defined('SENDGRID_API_KEY'))
        define("SENDGRID_API_KEY",env('SENDGRID_API_KEY'));
        $errorMessage='';
        //start the params
        $params=[
        'from'=> "noreply@byyu.com",
        'fromname'=> "byyu",
        // 'cc' => ['yash.upaganlawar@byyu.com', 'pinkey@byyu.com'],
        'subject'=> $subject,
        'text'=> preg_replace("/\n\s+/","\n",rtrim(html_entity_decode(strip_tags($message)))),
        'html'=> $message,
        ];
        
        //if we have an array of email addresses, add a to[i] param for each
        if (is_array($to)) {
        $i=0;
        foreach($to as $t) $params['to['.$i++.']']=$t;
        //just one email, can add simply like this
        } else {
        $params['to']=$to;
        }
        
        // Generate curl request
        $session = curl_init('https://api.sendgrid.com/api/mail.send.json');
        // Tell PHP not to use SSLv3 (instead opting for TLS)
        curl_setopt($session, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
        curl_setopt($session, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.SENDGRID_API_KEY));
        // Tell curl to use HTTP POST
        curl_setopt ($session, CURLOPT_POST, true);
        // Tell curl that this is the body of the POST
        curl_setopt ($session, CURLOPT_POSTFIELDS, $params);
        // Tell curl not to return headers, but do return the response
        curl_setopt($session, CURLOPT_HEADER, false);
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);
        //execute and obtain response
        $response = curl_exec($session);
        curl_close($session);
        
        //no response at all. that's bad!
        if (!$response) {
        $errorMessage="SENDGRID SENT NO RESPONSE<br>";
        } else {
        $response=json_decode($response,true);
        //wasn't a success
        if ($response['message']!='success') {
        $errorMessage="SENDGRID SENDING ERROR<br>Error(s): ".implode("<br>",$response['errors']);
        }
        }
        
        //finish forming error message and save to log
        if ($errorMessage) {
        $errorMessage.="Subject: ".$subject."<br>To: ";
        if (is_array($to)) {
        $errorMessage.=implode(",",$to);
        //just one email, can add simply like this
        } else {
        $errorMessage.=$to;
        }
        //yourOwnLoggingFunction($errorMessage);
        }
        
        
        
            
        return "send";
    } 
    
    
public function ordercancelVendorMail($cart_id)
      {  
    
        $getorders = DB::table('orders')
        ->join('store','store.id','=','orders.store_id')
        ->join('address','address.address_id','=','orders.address_id')
        ->select('orders.*','store.email','address.*','store.store_name','store.admin_share')
        ->where('cart_id', $cart_id)
        ->first(); 
        
        $getUser = DB::table('orders')
        ->where('cart_id', $cart_id)
        ->get(); 
        
        $result = DB::table('orders')
        ->selectRaw('SUM(total_products_mrp) as total_products_mrp, SUM(delivery_charge) as delivery_charge')
        ->where('cart_id', $cart_id)
        ->first();
        
        // Access the result
        $totalProductsMRP = $result->total_products_mrp;
        $deliveryCharge = $result->delivery_charge;
        
        $result_orders = DB::table('orders')
        ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id')
        ->where('cart_id',$cart_id)
        ->get(); 
        
        $data = array(
        'order_no'=>$getorders->cart_id,
        'order_date'=>$getorders->order_date,
        'name'=>$getorders->store_name,
        'receiver_name'=>$getorders->receiver_name,
        'address'=>$getorders->house_no.",".$getorders->society.",".$getorders->city.",".$getorders->landmark.",".$getorders->state,
        'totalproductsmrp'=>$totalProductsMRP,
        'deliverycharge'=>$deliveryCharge,
        'orders_details'=>$result_orders,
        'admin_share'=>$getorders->admin_share,
        'house_no'=>$getorders->house_no,
        'society'=>$getorders->society,
        'city'=>$getorders->city,
        'landmark'=>$getorders->landmark,
        'state'=>$getorders->state,
        );

        $to=$getorders->email;
        $subject="Order is Cancelled ( Order ID #".$cart_id." )";
        $message = view('sendgrid_mail/cancelledordervendor',
        ['data'=>$data])->render();
        
        if (!$to) return;
        if (!defined('SENDGRID_API_KEY'))
        define("SENDGRID_API_KEY",env('SENDGRID_API_KEY'));
        $errorMessage='';
        //start the params
        $params=[
        'from'=> "noreply@byyu.com",
        'fromname'=> "byyu",
        // 'cc' => ['yash.upaganlawar@byyu.com', 'pinkey@byyu.com'],
        'subject'=> $subject,
        'text'=> preg_replace("/\n\s+/","\n",rtrim(html_entity_decode(strip_tags($message)))),
        'html'=> $message,
        ];
        
        //if we have an array of email addresses, add a to[i] param for each
        if (is_array($to)) {
        $i=0;
        foreach($to as $t) $params['to['.$i++.']']=$t;
        //just one email, can add simply like this
        } else {
        $params['to']=$to;
        }
        
        // Generate curl request
        $session = curl_init('https://api.sendgrid.com/api/mail.send.json');
        // Tell PHP not to use SSLv3 (instead opting for TLS)
        curl_setopt($session, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
        curl_setopt($session, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.SENDGRID_API_KEY));
        // Tell curl to use HTTP POST
        curl_setopt ($session, CURLOPT_POST, true);
        // Tell curl that this is the body of the POST
        curl_setopt ($session, CURLOPT_POSTFIELDS, $params);
        // Tell curl not to return headers, but do return the response
        curl_setopt($session, CURLOPT_HEADER, false);
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);
        //execute and obtain response
        $response = curl_exec($session);
        curl_close($session);
        
        //no response at all. that's bad!
        if (!$response) {
        $errorMessage="SENDGRID SENT NO RESPONSE<br>";
        } else {
        $response=json_decode($response,true);
        //wasn't a success
        if ($response['message']!='success') {
        $errorMessage="SENDGRID SENDING ERROR<br>Error(s): ".implode("<br>",$response['errors']);
        }
        }
        
        //finish forming error message and save to log
        if ($errorMessage) {
        $errorMessage.="Subject: ".$subject."<br>To: ";
        if (is_array($to)) {
        $errorMessage.=implode(",",$to);
        //just one email, can add simply like this
        } else {
        $errorMessage.=$to;
        }
        //yourOwnLoggingFunction($errorMessage);
        }
        
        
        
            
        return "send";
    }   
    
    public function deleteAccountmail($user_id)
    {  
    
        $getUser = DB::table('users')
        ->where('id', $user_id)
        ->first(); 
        $data = array('name' => $getUser->name);

        $to=$getUser->email;
        $name=$getUser->name;
        $subject="Your byyu Account Has Been Deactivated";
        $message = view('sendgrid_mail/deleteAccount',['data'=>$data])->render();
        
        if (!$to) return;
        if (!defined('SENDGRID_API_KEY'))
        define("SENDGRID_API_KEY",env('SENDGRID_API_KEY'));
        $errorMessage='';
        //start the params
        $params=[
        'from'=> "noreply@byyu.com",
        'fromname'=> "byyu",
        'subject'=> $subject,
        'text'=> preg_replace("/\n\s+/","\n",rtrim(html_entity_decode(strip_tags($message)))),
        'html'=> $message,
        ];
        
        //if we have an array of email addresses, add a to[i] param for each
        if (is_array($to)) {
        $i=0;
        foreach($to as $t) $params['to['.$i++.']']=$t;
        //just one email, can add simply like this
        } else {
        $params['to']=$to;
        }
        
        // Generate curl request
        $session = curl_init('https://api.sendgrid.com/api/mail.send.json');
        // Tell PHP not to use SSLv3 (instead opting for TLS)
        curl_setopt($session, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
        curl_setopt($session, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.SENDGRID_API_KEY));
        // Tell curl to use HTTP POST
        curl_setopt ($session, CURLOPT_POST, true);
        // Tell curl that this is the body of the POST
        curl_setopt ($session, CURLOPT_POSTFIELDS, $params);
        // Tell curl not to return headers, but do return the response
        curl_setopt($session, CURLOPT_HEADER, false);
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);
        //execute and obtain response
        $response = curl_exec($session);
        
        curl_close($session);
        
        //no response at all. that's bad!
        if (!$response) {
        $errorMessage="SENDGRID SENT NO RESPONSE<br>";
        } else {
        $response=json_decode($response,true);
        //wasn't a success
        if ($response['message']!='success') {
        $errorMessage="SENDGRID SENDING ERROR<br>Error(s): ".implode("<br>",$response['errors']);
        }
        }
        
        //finish forming error message and save to log
        if ($errorMessage) {
        $errorMessage.="Subject: ".$subject."<br>To: ";
        if (is_array($to)) {
        $errorMessage.=implode(",",$to);
        //just one email, can add simply like this
        } else {
        $errorMessage.=$to;
        }
        //yourOwnLoggingFunction($errorMessage);
        }
        
         
        return "send";
    }
         
    public function accountReactivationMail($user_id)
    {  
    
        $getUser = DB::table('users')
        ->where('id', $user_id)
        ->first(); 
        $data = array('name' => $getUser->name);

        $to=$getUser->email;
        $name=$getUser->name;
        $subject="Your byyu Account Has Been Reactivated";
        $message = view('sendgrid_mail/reactivateAccount',['data'=>$data])->render();
        
        if (!$to) return;
        if (!defined('SENDGRID_API_KEY'))
        define("SENDGRID_API_KEY",env('SENDGRID_API_KEY'));
        $errorMessage='';
        //start the params
        $params=[
        'from'=> "noreply@byyu.com",
        'fromname'=> "byyu",
        'subject'=> $subject,
        'text'=> preg_replace("/\n\s+/","\n",rtrim(html_entity_decode(strip_tags($message)))),
        'html'=> $message,
        ];
        
        //if we have an array of email addresses, add a to[i] param for each
        if (is_array($to)) {
        $i=0;
        foreach($to as $t) $params['to['.$i++.']']=$t;
        //just one email, can add simply like this
        } else {
        $params['to']=$to;
        }
        
        // Generate curl request
        $session = curl_init('https://api.sendgrid.com/api/mail.send.json');
        // Tell PHP not to use SSLv3 (instead opting for TLS)
        curl_setopt($session, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
        curl_setopt($session, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.SENDGRID_API_KEY));
        // Tell curl to use HTTP POST
        curl_setopt ($session, CURLOPT_POST, true);
        // Tell curl that this is the body of the POST
        curl_setopt ($session, CURLOPT_POSTFIELDS, $params);
        // Tell curl not to return headers, but do return the response
        curl_setopt($session, CURLOPT_HEADER, false);
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);
        //execute and obtain response
        $response = curl_exec($session);
        
        curl_close($session);
        
        //no response at all. that's bad!
        if (!$response) {
        $errorMessage="SENDGRID SENT NO RESPONSE<br>";
        } else {
        $response=json_decode($response,true);
        //wasn't a success
        if ($response['message']!='success') {
        $errorMessage="SENDGRID SENDING ERROR<br>Error(s): ".implode("<br>",$response['errors']);
        }
        }
        
        //finish forming error message and save to log
        if ($errorMessage) {
        $errorMessage.="Subject: ".$subject."<br>To: ";
        if (is_array($to)) {
        $errorMessage.=implode(",",$to);
        //just one email, can add simply like this
        } else {
        $errorMessage.=$to;
        }
        //yourOwnLoggingFunction($errorMessage);
        }
        
         
        return "send";
    }           
        
    
}




?>
