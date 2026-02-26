<?php

namespace App\Traits;
use DB;
use Mail;
use Illuminate\Support\Facades\View;


trait SendMail {
    
    function welmail($user_id)
    {  
    
    $getUser = DB::table('users')
    ->where('id', $user_id)
    ->first(); 
    $data = array('name' => $getUser->name);
    $message1= View::make('sendgrid_mail/welmail',['data'=>$data])->render();;
    $subject1="Welcome to BYYU: Where Moments Become Memorable";
    $to=$getUser->email;
    $message =urlencode($message1);
    $subject=$subject1;
    $to=$to;
    $url = 'https://api2.juvlon.com/v4/httpSendMail';
    $data = '{"ApiKey":"OTg0MTAjIyMyMDIzLTEyLTEyIDE2OjE4OjAy",
    "requests":
    [{
    "subject":"'.$subject.'",
    "from":"noreply@byyu.com",
    "body":"'.$message.'",       
    "to":"'.$to.'"
    }]
    }';
    $options = array(
    'http' => array(
    'header'  => "Content-type: application/json\r\n",
    'method'  => 'POST',
    'content' => $data
    )
    );
    $context  = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    
    // if ($result === FALSE) { /* Handle error */ }
    // $resultDecode = json_decode($result); 
    // MailLog::create([
    //     'mail_from' => 'noreply@byyu.com',
    //     'mail_to' => $to,
    //     'transactionId' => $resultDecode->transactionId,
    //     'subject' => $subject,
    //     'body' => $message,
    //     '$message' => $result
    // ]);
    
    return "send";
    }
    
    function orderplaced($cart_group_id)
    {  
    
    $getorders = DB::table('orders')
    ->join('users','users.id','=','orders.user_id')
    ->join('address','address.address_id','=','orders.address_id')
    ->select('orders.*','users.email','address.*')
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
    ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id')
    ->where('group_cart_id',$cart_group_id)
    ->get(); 
    
    $data = array(
    'order_no'=>$getorders->group_cart_id,
    'order_date'=>$getorders->order_date,
    'receiver_name'=>$getorders->receiver_name,
    'address'=>$getorders->society.",".$getorders->city,
    'totalproductsmrp'=>$totalProductsMRP,
    'deliverycharge'=>$deliveryCharge,
    'orders_details'=>$result_orders
    );
    $message1= View::make('sendgrid_mail/orderplaced',['data'=>$data])->render();;
    $subject1="Order Placed Successfully";
    $to=$getorders->email;
    $message =urlencode($message1);
    $subject=$subject1;
    $to=$to;
    $url = 'https://api2.juvlon.com/v4/httpSendMail';
    $data = '{"ApiKey":"OTg0MTAjIyMyMDIzLTEyLTEyIDE2OjE4OjAy",
    "requests":
    [{
    "subject":"'.$subject.'",
    "from":"noreply@byyu.com",
    "body":"'.$message.'",       
    "to":"'.$to.'"
    }]
    }';
    $options = array(
    'http' => array(
    'header'  => "Content-type: application/json\r\n",
    'method'  => 'POST',
    'content' => $data
    )
    );
    $context  = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    
    // if ($result === FALSE) { /* Handle error */ }
    // $resultDecode = json_decode($result); 
    // MailLog::create([
    //     'mail_from' => 'noreply@byyu.com',
    //     'mail_to' => $to,
    //     'transactionId' => $resultDecode->transactionId,
    //     'subject' => $subject,
    //     'body' => $message,
    //     '$message' => $result
    // ]);
    
    return "send";
    }
    
    function orderprocessingMail($cart_id)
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
    'address'=>$getorders->society.",".$getorders->city,
    'totalproductsmrp'=>$totalProductsMRP,
    'deliverycharge'=>$deliveryCharge,
    'orders_details'=>$result_orders
    );
    $message1= View::make('sendgrid_mail/processingorder',['data'=>$data])->render();;
    $subject1="Order is Processing";
    $to=$getorders->email;
    $message =urlencode($message1);
    $subject=$subject1;
    $to=$to;
    $url = 'https://api2.juvlon.com/v4/httpSendMail';
    $data = '{"ApiKey":"OTg0MTAjIyMyMDIzLTEyLTEyIDE2OjE4OjAy",
    "requests":
    [{
    "subject":"'.$subject.'",
    "from":"noreply@byyu.com",
    "body":"'.$message.'",       
    "to":"'.$to.'"
    }]
    }';
    $options = array(
    'http' => array(
    'header'  => "Content-type: application/json\r\n",
    'method'  => 'POST',
    'content' => $data
    )
    );
    $context  = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    
    //print_r($result);die();
    // if ($result === FALSE) { /* Handle error */ }
    // $resultDecode = json_decode($result); 
    // MailLog::create([
    //     'mail_from' => 'noreply@byyu.com',
    //     'mail_to' => $to,
    //     'transactionId' => $resultDecode->transactionId,
    //     'subject' => $subject,
    //     'body' => $message,
    //     '$message' => $result
    // ]);
    
    return "send";
    }
    
    function orderreadyforpickupMail($cart_id)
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
    'address'=>$getorders->society.",".$getorders->city,
    'totalproductsmrp'=>$totalProductsMRP,
    'deliverycharge'=>$deliveryCharge,
    'orders_details'=>$result_orders
    );
    $message1= View::make('sendgrid_mail/orderreadyforpickup',['data'=>$data])->render();;
    $subject1="Order is Ready For Pickup";
    $to=$getorders->email;
    $message =urlencode($message1);
    $subject=$subject1;
    $to=$to;
    $url = 'https://api2.juvlon.com/v4/httpSendMail';
    $data = '{"ApiKey":"OTg0MTAjIyMyMDIzLTEyLTEyIDE2OjE4OjAy",
    "requests":
    [{
    "subject":"'.$subject.'",
    "from":"noreply@byyu.com",
    "body":"'.$message.'",       
    "to":"'.$to.'"
    }]
    }';
    $options = array(
    'http' => array(
    'header'  => "Content-type: application/json\r\n",
    'method'  => 'POST',
    'content' => $data
    )
    );
    $context  = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    
    //print_r($result);die();
    // if ($result === FALSE) { /* Handle error */ }
    // $resultDecode = json_decode($result); 
    // MailLog::create([
    //     'mail_from' => 'noreply@byyu.com',
    //     'mail_to' => $to,
    //     'transactionId' => $resultDecode->transactionId,
    //     'subject' => $subject,
    //     'body' => $message,
    //     '$message' => $result
    // ]);
    
    return "send";
    }
    
    function orderoutfordeliveryMail($cart_id)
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
    'address'=>$getorders->society.",".$getorders->city,
    'totalproductsmrp'=>$totalProductsMRP,
    'deliverycharge'=>$deliveryCharge,
    'orders_details'=>$result_orders
    );
    $message1= View::make('sendgrid_mail/orderoutfordelivery',['data'=>$data])->render();;
    $subject1="Order is Out For Delivery";
    $to=$getorders->email;
    $message =urlencode($message1);
    $subject=$subject1;
    $to=$to;
    $url = 'https://api2.juvlon.com/v4/httpSendMail';
    $data = '{"ApiKey":"OTg0MTAjIyMyMDIzLTEyLTEyIDE2OjE4OjAy",
    "requests":
    [{
    "subject":"'.$subject.'",
    "from":"noreply@byyu.com",
    "body":"'.$message.'",       
    "to":"'.$to.'"
    }]
    }';
    $options = array(
    'http' => array(
    'header'  => "Content-type: application/json\r\n",
    'method'  => 'POST',
    'content' => $data
    )
    );
    $context  = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    
    //print_r($result);die();
    // if ($result === FALSE) { /* Handle error */ }
    // $resultDecode = json_decode($result); 
    // MailLog::create([
    //     'mail_from' => 'noreply@byyu.com',
    //     'mail_to' => $to,
    //     'transactionId' => $resultDecode->transactionId,
    //     'subject' => $subject,
    //     'body' => $message,
    //     '$message' => $result
    // ]);
    
    return "send";
    }
    
    function ordercompletedMail($cart_id)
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
    'address'=>$getorders->society.",".$getorders->city,
    'totalproductsmrp'=>$totalProductsMRP,
    'deliverycharge'=>$deliveryCharge,
    'orders_details'=>$result_orders
    );
    $message1= View::make('sendgrid_mail/ordercompleted',['data'=>$data])->render();;
    $subject1="Order is Completed";
    $to=$getorders->email;
    $message =urlencode($message1);
    $subject=$subject1;
    $to=$to;
    $url = 'https://api2.juvlon.com/v4/httpSendMail';
    $data = '{"ApiKey":"OTg0MTAjIyMyMDIzLTEyLTEyIDE2OjE4OjAy",
    "requests":
    [{
    "subject":"'.$subject.'",
    "from":"noreply@byyu.com",
    "body":"'.$message.'",       
    "to":"'.$to.'"
    }]
    }';
    $options = array(
    'http' => array(
    'header'  => "Content-type: application/json\r\n",
    'method'  => 'POST',
    'content' => $data
    )
    );
    $context  = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    
    //print_r($result);die();
    // if ($result === FALSE) { /* Handle error */ }
    // $resultDecode = json_decode($result); 
    // MailLog::create([
    //     'mail_from' => 'noreply@byyu.com',
    //     'mail_to' => $to,
    //     'transactionId' => $resultDecode->transactionId,
    //     'subject' => $subject,
    //     'body' => $message,
    //     '$message' => $result
    // ]);
    
    return "send";
    }
    
    function orderrefundMail($cart_id)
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
    'address'=>$getorders->society.",".$getorders->city,
    'totalproductsmrp'=>$totalProductsMRP,
    'deliverycharge'=>$deliveryCharge,
    'orders_details'=>$result_orders
    );
    $message1= View::make('sendgrid_mail/orderrefund',['data'=>$data])->render();;
    $subject1="Order is Refund";
    $to=$getorders->email;
    $message =urlencode($message1);
    $subject=$subject1;
    $to=$to;
    $url = 'https://api2.juvlon.com/v4/httpSendMail';
    $data = '{"ApiKey":"OTg0MTAjIyMyMDIzLTEyLTEyIDE2OjE4OjAy",
    "requests":
    [{
    "subject":"'.$subject.'",
    "from":"noreply@byyu.com",
    "body":"'.$message.'",       
    "to":"'.$to.'"
    }]
    }';
    $options = array(
    'http' => array(
    'header'  => "Content-type: application/json\r\n",
    'method'  => 'POST',
    'content' => $data
    )
    );
    $context  = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    
    //print_r($result);die();
    // if ($result === FALSE) { /* Handle error */ }
    // $resultDecode = json_decode($result); 
    // MailLog::create([
    //     'mail_from' => 'noreply@byyu.com',
    //     'mail_to' => $to,
    //     'transactionId' => $resultDecode->transactionId,
    //     'subject' => $subject,
    //     'body' => $message,
    //     '$message' => $result
    // ]);
    
    return "send";
    }
    
    function ordercancelMail($cart_id)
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
    'address'=>$getorders->society.",".$getorders->city,
    'totalproductsmrp'=>$totalProductsMRP,
    'deliverycharge'=>$deliveryCharge,
    'orders_details'=>$result_orders
    );
    $message1= View::make('sendgrid_mail/cancelledorder',['data'=>$data])->render();;
    $subject1="Order Cancelled Successfully";
    $to=$getorders->email;
    $message =urlencode($message1);
    $subject=$subject1;
    $to=$to;
    $url = 'https://api2.juvlon.com/v4/httpSendMail';
    $data = '{"ApiKey":"OTg0MTAjIyMyMDIzLTEyLTEyIDE2OjE4OjAy",
    "requests":
    [{
    "subject":"'.$subject.'",
    "from":"noreply@byyu.com",
    "body":"'.$message.'",       
    "to":"'.$to.'"
    }]
    }';
    $options = array(
    'http' => array(
    'header'  => "Content-type: application/json\r\n",
    'method'  => 'POST',
    'content' => $data
    )
    );
    $context  = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    
    //print_r($result);die();
    // if ($result === FALSE) { /* Handle error */ }
    // $resultDecode = json_decode($result); 
    // MailLog::create([
    //     'mail_from' => 'noreply@byyu.com',
    //     'mail_to' => $to,
    //     'transactionId' => $resultDecode->transactionId,
    //     'subject' => $subject,
    //     'body' => $message,
    //     '$message' => $result
    // ]);
    
    return "send";
    }
    
    function otpmail($user_id,$otpval,$new_info)
    {  
    
    $getUser = DB::table('users')
    ->where('id', $user_id)
    ->first(); 
    $data = array('name' => $getUser->name,'otp' => $otpval);
    $message1= View::make('sendgrid_mail/otpmail',['data'=>$data])->render();;
    $subject1="OTP Verification";
    $to=$getUser->email;
    $message =urlencode($message1);
    $subject=$subject1;
    $to=$to;
    $url = 'https://api2.juvlon.com/v4/httpSendMail';
    $data = '{"ApiKey":"OTg0MTAjIyMyMDIzLTEyLTEyIDE2OjE4OjAy",
    "requests":
    [{
    "subject":"'.$subject.'",
    "from":"noreply@byyu.com",
    "body":"'.$message.'",       
    "to":"'.$to.'"
    }]
    }';
    $options = array(
    'http' => array(
    'header'  => "Content-type: application/json\r\n",
    'method'  => 'POST',
    'content' => $data
    )
    );
    $context  = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    
    // if ($result === FALSE) { /* Handle error */ }
    // $resultDecode = json_decode($result); 
    // MailLog::create([
    //     'mail_from' => 'noreply@byyu.com',
    //     'mail_to' => $to,
    //     'transactionId' => $resultDecode->transactionId,
    //     'subject' => $subject,
    //     'body' => $message,
    //     '$message' => $result
    // ]);
    
    return "send";
    }
        
}