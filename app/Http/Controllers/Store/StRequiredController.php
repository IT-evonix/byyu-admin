<?php
namespace App\Http\Controllers\Store;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use Carbon\Carbon;
use Auth;
use App\Traits\SendMail;
class StRequiredController extends Controller
{

 public function checkmailstatus(Request $request){
    
     $user_name = "Snehal";
     $user_phone = "7028521081";
     //$user_email = "snehal.more@evonix.co";
     $user_email = array("snehal.more@evonix.co", "snehalmore330@gmail.com", "maruti.kadam@evonix.co");
     $orderplaced = $this->welmail1($user_name,$user_phone,$user_email);
 }
 
     public function welmail1($user_name,$user_phone,$user_email) {
        $logo = DB::table('tbl_web_setting')
        ->first();
        $app_name = $logo->name;
        $data = array('to' => $user_email, 'from' => 'info@quickart.ae', 'to-name'=>$user_name, 'from-name' => $app_name);

        /* Mail::send('admin.mail.welmail', compact('user_name','user_phone','user_email','app_name'), function ($m) use ($data){
        $m->from($data['from'], $data['from-name']);
        $m->to($data['to'], $data['to-name'])->subject("Welcome To QuicKart");
        });*/
        

        $to=$user_email;
        $subject="Testing";
        $message = view('sendgrid_mail/welmail',
        ['data'=>$data,
         'to_name'=>$user_name])->render();
        
        if (!$to) return;
        if (!defined('SENDGRID_API_KEY'))
        define("SENDGRID_API_KEY","env('SENDGRID_API_KEY')");
        $errorMessage='';
        //start the params
        $params=[
        'from'=> "info@quickart.ae",
        'fromname'=> "QuicKart",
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
        
        
        
            
        echo "send";
    }
    
 public function reqfortoday(Request $request)
     {
         $date = date('Y-m-d');
       $title = "Required Product List";
         $email=Auth::guard('store')->user()->email;
    	 $store= DB::table('store')
    	 		   ->where('email',$email)
    	 		   ->first();
    	 $store_id = $store->id;		   
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
    	 		   
        $ord =DB::table('store_orders')
             ->join ('orders','store_orders.order_cart_id', '=', 'orders.cart_id')
             ->join('product_varient', 'store_orders.varient_id', '=','product_varient.varient_id')
             ->join('product', 'product_varient.product_id', '=','product.product_id')
             ->select('product.product_name', 'product.product_id','product.product_id')
             ->groupBy('product.product_name', 'product.product_id','product.product_id')
             ->where('orders.delivery_date',$date)
             ->where('orders.payment_method','!=', NULL)
             ->where('orders.store_id', $store_id)
              ->where('orders.order_status','!=', 'Cancelled')
             ->get();
             
             
        $det =  DB::table('store_orders')
             ->join ('orders','store_orders.order_cart_id', '=', 'orders.cart_id')
             ->join('product_varient', 'store_orders.varient_id', '=','product_varient.varient_id')
             ->join('product', 'product_varient.product_id', '=','product.product_id')
             ->select('store_orders.quantity', 'store_orders.unit','product.product_id', DB::raw('count(store_orders.unit) as count'), DB::raw('sum(store_orders.qty) as sumqty'))
             ->groupBy('store_orders.quantity', 'store_orders.unit','product.product_id')
             ->where('orders.delivery_date',$date)
             
             ->where('orders.payment_method','!=', NULL)
             ->where('orders.store_id', $store_id)
              ->where('orders.order_status','!=', 'Cancelled')
             ->get();    
             
         return view('store.stocktoday',compact("email","store",'title','logo','ord','det'));
    } 
    public function paymenthistory(Request $request){
       // dd(123);
          $title = "Required Product List";
        $email=Auth::guard('store')->user()->email;
    	$store= DB::table('store')
    	 		   ->where('email',$email)
    	 		   ->first();
    	 $store_id = $store->id;		   
    	 $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $ord = DB::table('orders')
            ->join('users','orders.user_id','=','users.id')
          ->leftJoin('wallet_payment_history', function ($join) {
                $join->on('wallet_payment_history.cart_id', '=', 'orders.cart_id')
                ->where('orders.si_order', '=', 'no');
                //$join->on('orders.si_order', 'LIKE', "yes");
            })
          ->leftJoin('tbl_si_deduction_log', function ($join) {
                $join->on('tbl_si_deduction_log.card_id', '=', 'orders.cart_id')
               ->where('orders.si_order', '=', 'yes');
                //$join->on('orders.si_order', 'LIKE',"no");
            });
         //->select('orders.*','wallet_payment_history.wallet_status','wallet_payment_history.amount','wallet_payment_history.date','tbl_si_deduction_log.receipt_no')
        // ->get();
         
                 
      if($request->submit == "Search" || $request->submit == "" ){
          
       
     
         //dd($request->search_to_brand);    
        if($request->search_from_date || $request->search_to_date ||  $request->search_to_cartid || $request->search_to_userid){
            //dd(123);
            if($request->search_from_date !='' && $request->search_to_date == '' && $request->search_to_cartid =='null' && $request->search_to_userid =='null' ){ 
                $ord=$ord->where('orders.order_date', '>=', $request->search_from_date);
            }
            if($request->search_from_date =='' && $request->search_to_date != '' && $request->search_to_cartid =='null' && $request->search_to_userid =='null'){ 
                //dd(123);
                $ord=$ord->where('orders.order_date', '<=', $request->search_to_date);
            }
           
            if($request->search_from_date !='' && $request->search_to_date != '' && $request->search_to_cartid =='null' && $request->search_to_userid =='null'){
                 $ord=$ord->where('orders.order_date', '>=', $request->search_from_date)
                          ->where('orders.order_date', '<=', $request->search_to_date);
            }   
            if($request->search_from_date !='' && $request->search_to_date != '' && $request->search_to_cartid !='null' && $request->search_to_userid !='null'){
                 $ord=$ord->where('orders.order_date', '>=', $request->search_from_date)
                          ->where('orders.order_date', '<=', $request->search_to_date)
                          ->where('orders.cart_id','like', '%'.$request->search_to_cartid.'%')
                          ->where('users.name','like', '%'.$request->search_to_userid.'%');
            }     
            if($request->search_from_date !='' && $request->search_to_date != '' && $request->search_to_cartid !='null' && $request->search_to_userid =='null'){
                 $ord=$ord->where('orders.order_date', '>=', $request->search_from_date)
                          ->where('orders.order_date', '<=', $request->search_to_date)
                          ->where('orders.cart_id','like', '%'.$request->search_to_cartid.'%');
            }     
            if($request->search_from_date !='' && $request->search_to_date != '' && $request->search_to_cartid =='null' && $request->search_to_userid !='null'){
                 $ord=$ord->where('orders.order_date', '>=', $request->search_from_date)
                          ->where('orders.order_date', '<=', $request->search_to_date)
                          ->where('users.name','like', '%'.$request->search_to_userid.'%');
            }
            if($request->search_to_product !='' && $request->search_from_date =='' && $request->search_to_date == ''  && $request->search_to_cartid ==null && $request->search_to_userid ==null){
                //dd(111);
                 $ord=$ord->where('orders.cart_id','like', '%'.$request->search_to_cartid.'%');
            } 
            if($request->search_from_date =='' && $request->search_to_date == ''  && $request->search_to_cartid !=null && $request->search_to_userid ==null){
                 $ord=$ord->where('orders.cart_id','like', '%'.$request->search_to_cartid.'%');
            }    
            if( $request->search_from_date =='' && $request->search_to_date == ''  && $request->search_to_cartid ==null && $request->search_to_userid !=null){
                 $ord=$ord->where('users.name','like', '%'.$request->search_to_userid.'%');
            }   
            if( $request->search_from_date =='' && $request->search_to_date == ''  && $request->search_to_cartid !=null  &&  $request->search_to_userid == null){
              
                 $ord=$ord->where('orders.cart_id','like', '%'.$request->search_to_cartid.'%');
            } 
            if($request->search_from_date =='' && $request->search_to_date == ''  && $request->search_to_brand !=null && $request->search_to_userid !=null){
              
                 $ord=$ord->where('orders.cart_id','like', '%'.$request->search_to_cartid.'%')->where('users.name','like', '%'.$request->search_to_userid.'%');
            }
            
            $ord=$ord->select('users.name','orders.*','wallet_payment_history.wallet_status','wallet_payment_history.amount','wallet_payment_history.date','tbl_si_deduction_log.receipt_no','tbl_si_deduction_log.amount as siamount')
             ->paginate(100); 

        }else{
            $ord=$ord->select('users.name','orders.*','wallet_payment_history.date','wallet_payment_history.wallet_status','wallet_payment_history.amount','wallet_payment_history.date','tbl_si_deduction_log.receipt_no','tbl_si_deduction_log.amount as siamount')
             ->paginate(100);   
        }
     
     
            
            return view('store.paymenthistory',compact("email","store",'title','logo','ord'));
          
      }elseif($request->submit == "Export"){
            $ord = DB::table('orders')
            ->join('users','orders.user_id','=','users.id')
          ->leftJoin('wallet_payment_history', function ($join) {
                $join->on('wallet_payment_history.cart_id', '=', 'orders.cart_id')
                ->where('orders.si_order', '=', 'no');
                //$join->on('orders.si_order', 'LIKE', "yes");
            })
          ->leftJoin('tbl_si_deduction_log', function ($join) {
                $join->on('tbl_si_deduction_log.card_id', '=', 'orders.cart_id')
               ->where('orders.si_order', '=', 'yes');
                //$join->on('orders.si_order', 'LIKE',"no");
            });

        if($_REQUEST){ 
            
            if(!empty($request->search_from_date) != '' && !empty($request->search_to_date) != ''){
                $from_orders_date=$request->search_from_date;
                $to_orders_date=$request->search_to_date;
                $ord=$ord->whereBetween('orders.order_date',[$from_orders_date,$to_orders_date]);
            }
                
            if(!empty($request->search_to_cartid))
            {
                $ord=$ord->where('orders.cart_id','like', '%'.$request->search_to_cartid.'%');
            } 
            
            if(!empty($request->search_to_userid))
            {
                $ord=$ord->where('users.name','like', '%'.$request->search_to_userid.'%');
            }
       
            
    
             $ord=$ord->select('users.name','orders.*','wallet_payment_history.wallet_status','wallet_payment_history.amount','wallet_payment_history.date','tbl_si_deduction_log.receipt_no','tbl_si_deduction_log.amount as siamount')->get();
        }else{
           $ord=$ord->select('users.name','orders.*','wallet_payment_history.wallet_status','wallet_payment_history.amount','wallet_payment_history.date','tbl_si_deduction_log.receipt_no','tbl_si_deduction_log.amount as siamount')->get();
        }

       
        
       // dd($ord);

        $filename = 'PaymentHistory-Export-'. date('d-m-Y') . time() . '.csv';
            $handle = fopen($filename, 'w+');
            fputcsv($handle, array(
             
                   'Id',
                   'Order Id',
                   'User Name',
                   'Payment Method',
                   'Price',
                   'Date',
                  
                  
            ));

            foreach ($ord as $k => $v) {
                
               $delivey = DB::table('subscription_order')
                ->where('cart_id', $v->cart_id)
                ->select('delivery_date','delivery_unique_code')
                ->first();
                 
            if($v->si_order == 'no'){
                $paymentmtd = 'Card';
            }else{
                $paymentmtd = 'SI';
            }
            
             if($v->siamount){
                 $amount = $v->siamount;
             }else{
                 $amount = $v->amount;
             }
                fputcsv($handle, array(
                   
                               @$k+1,
                               @$v->cart_id,
                               @$delivey->delivery_unique_code,
                               @$delivey->delivery_date,
                               @$v->name,
                               @$paymentmtd,
                               @$amount ,
                               @$v->order_date
                               
                               
			               
                ));
            }
            $headers = array(
                'Content-Type' => 'text/csv'
            );
            fclose($handle);
             return response()->download($filename)->deleteFileAfterSend(true);
          
      }  
      
      
      
    }
    public function orderreport(Request $request){
        //dd(123);
       // dd($request->all());
        $date = date('Y-m-d');
         $day = 1;
         $day1 = 2;
         $next_date = date('Y-m-d', strtotime($date.' + '.$day.' days'));
         $afternext_date = date('Y-m-d', strtotime($date.' + '.$day1.' days'));
        $title = "Required Product List";
        $email=Auth::guard('store')->user()->email;
    	$store= DB::table('store')
    	 		   ->where('email',$email)
    	 		   ->first();
    	 $store_id = $store->id;		   
    	 $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();

        
      if($request->submit == "Search" || $request->submit == "" ){
          
           $ord = DB::table('store_orders')
         ->join('subscription_order','store_orders.store_order_id','=','subscription_order.store_order_id')
         ->select('store_orders.*','subscription_order.time_slot','subscription_order.delivery_date',\DB::raw('COUNT(store_orders.product_name) as total_count'),DB::raw('SUM(store_orders.qty) AS sum_of_qty'));
         //->whereBetween('subscription_order.delivery_date', array($next_date, $afternext_date));
         //->groupBy('store_orders.product_name');
         //->paginate(50);  
     
         //dd($request->search_to_brand);    
        if($request->search_from_date || $request->search_to_date || $request->search_to_product || $request->search_to_brand || $request->search_to_timeslot){
            //dd(123);
            if($request->search_from_date !='' && $request->search_to_date == '' && $request->search_to_brand =='null' && $request->search_to_timeslot =='null' ){ 
                $ord=$ord->where('subscription_order.delivery_date', '>=', $request->search_from_date);
            }
            if($request->search_from_date =='' && $request->search_to_date != '' && $request->search_to_brand =='null' && $request->search_to_timeslot =='null'){ 
                //dd(123);
                $ord=$ord->where('subscription_order.delivery_date', '<=', $request->search_to_date);
            }
           
            if($request->search_from_date !='' && $request->search_to_date != '' && $request->search_to_brand =='null' && $request->search_to_timeslot =='null'){
                 $ord=$ord->where('subscription_order.delivery_date', '>=', $request->search_from_date)
                          ->where('subscription_order.delivery_date', '<=', $request->search_to_date);
            }   
            if($request->search_from_date !='' && $request->search_to_date != '' && $request->search_to_brand !='null' && $request->search_to_timeslot !='null'){
                 $ord=$ord->where('subscription_order.delivery_date', '>=', $request->search_from_date)
                          ->where('subscription_order.delivery_date', '<=', $request->search_to_date)
                          ->where('store_orders.product_name','like', '%'.$request->search_to_brand.'%')
                          ->where('subscription_order.time_slot','like', '%'.$request->search_to_timeslot.'%');
            }     
            if($request->search_from_date !='' && $request->search_to_date != '' && $request->search_to_brand !='null' && $request->search_to_timeslot =='null'){
                 $ord=$ord->where('subscription_order.delivery_date', '>=', $request->search_from_date)
                          ->where('subscription_order.delivery_date', '<=', $request->search_to_date)
                          ->where('store_orders.product_name','like', '%'.$request->search_to_brand.'%');
            }     
            if($request->search_from_date !='' && $request->search_to_date != '' && $request->search_to_brand =='null' && $request->search_to_timeslot !='null'){
                 $ord=$ord->where('subscription_order.delivery_date', '>=', $request->search_from_date)
                          ->where('subscription_order.delivery_date', '<=', $request->search_to_date)
                          ->where('subscription_order.time_slot','like', '%'.$request->search_to_timeslot.'%');
            }
            if($request->search_to_product !='' && $request->search_from_date =='' && $request->search_to_date == ''  && $request->search_to_brand ==null && $request->search_to_timeslot ==null){
                //dd(111);
                 $ord=$ord->where('store_orders.product_name','like', '%'.$request->search_to_product.'%');
            } 
            if($request->search_to_product =='' && $request->search_from_date =='' && $request->search_to_date == ''  && $request->search_to_brand !=null && $request->search_to_timeslot ==null){
                 $ord=$ord->where('store_orders.product_name','like', '%'.$request->search_to_brand.'%');
            }    
            if($request->search_to_product =='' && $request->search_from_date =='' && $request->search_to_date == ''  && $request->search_to_brand ==null && $request->search_to_timeslot !=null){
                 $ord=$ord->where('subscription_order.time_slot','like', '%'.$request->search_to_timeslot.'%');
            }   
            if($request->search_to_product !='' && $request->search_from_date =='' && $request->search_to_date == ''  && $request->search_to_brand !=null  &&  $request->search_to_timeslot == null){
              
                 $ord=$ord->where('store_orders.product_name','like', '%'.$request->search_to_brand.'%')->where('store_orders.product_name','like', '%'.$request->search_to_product.'%');
            } 
            if($request->search_to_product =='' && $request->search_from_date =='' && $request->search_to_date == ''  && $request->search_to_brand !=null && $request->search_to_timeslot !=null){
              
                 $ord=$ord->where('store_orders.product_name','like', '%'.$request->search_to_brand.'%')->where('subscription_order.time_slot','like', '%'.$request->search_to_timeslot.'%');
            }
            $ord=$ord->where('subscription_order.order_status','!=','Cancelled');
            $ord=$ord->where('subscription_order.order_status','!=','Pause');
            $ord=$ord->groupBy('store_orders.product_name','subscription_order.time_slot','subscription_order.delivery_date')
            //->groupBy('store_orders.product_name')
             ->paginate(50); 

        }else{
            $ord=$ord->where('subscription_order.order_status','!=','Cancelled');
            $ord=$ord->where('subscription_order.order_status','!=','Pause');
             $ord=$ord->whereBetween('subscription_order.delivery_date', array($next_date, $afternext_date))
            // ->groupBy('store_orders.product_name')
             ->groupBy('store_orders.product_name','subscription_order.time_slot','subscription_order.delivery_date')
             ->paginate(50);   
        }
     
     
     
          $details  =   DB::table('orders')
                    ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
                   ->where('orders.store_id',$store->id)
                   ->where('store_orders.store_approval',1)
                   ->where('orders.is_subscription','=',1)
                   ->get();  
         $brands = DB::table('brands')->select('cat_id','title')->get();
         $timeslot = DB::table('tbl_time_slots')->select('time_slots')->get();
            
            return view('store.orderreport',compact("email","store",'title','logo','ord','details','brands','timeslot'));
          
      }elseif($request->submit == "Export"){
                  $ord = DB::table('store_orders')
            ->join('subscription_order','store_orders.store_order_id','=','subscription_order.store_order_id')
            //->select('store_orders.*','subscription_order.time_slot','subscription_order.delivery_date',\DB::raw('COUNT(store_orders.product_name) as total_count'),DB::raw('SUM(store_orders.qty) AS sum_of_qty'))
            // ->whereBetween('subscription_order.delivery_date', array($next_date, $afternext_date))
             //->groupBy('store_orders.product_name')
             ->groupBy('store_orders.product_name','subscription_order.time_slot','subscription_order.delivery_date');

        if($_REQUEST){ 
       
           
            if($request->search_from_date !='' && $request->search_to_date == '' && $request->search_to_brand ==null && $request->search_to_timeslot ==null){

                $ord=$ord->where('subscription_order.delivery_date', '>=', $request->search_from_date);
  
            }
            if($request->search_to_date !='' && $request->search_from_date =='' && $request->search_to_brand ==null && $request->search_to_timeslot ==null){
               
                $ord=$ord->where('subscription_order.delivery_date', '<=', $request->search_to_date);
  
            }  
            // if($request->search_to_date =='' && $request->search_from_date =='' && $request->search_to_brand !=null){
               
            //     $ord=$ord->where('store_orders.product_name','like', '%'.$request->search_to_brand.'%');
  
            // }
            if($request->search_to_date !='' && $request->search_from_date =='' && $request->search_to_brand !=null && $request->search_to_timeslot ==null){
               
                $ord=$ord->where('subscription_order.delivery_date', '<=', $request->search_to_date)->where('store_orders.product_name','like', '%'.$request->search_to_brand.'%');
  
            }  
            if($request->search_to_date !='' && $request->search_from_date =='' && $request->search_to_brand ==null && $request->search_to_timeslot !=null){
               
                $ord=$ord->where('subscription_order.delivery_date', '<=', $request->search_to_date)->where('subscription_order.time_slot','like', '%'.$request->search_to_timeslot.'%');
  
            }
            if($request->search_from_date !='' && $request->search_to_date !='' && $request->search_to_brand !=null && $request->search_to_timeslot ==null){
                //dd(111);
               $ord=$ord->where('subscription_order.delivery_date', '>=', $request->search_from_date)
                        ->where('subscription_order.delivery_date', '<=', $request->search_to_date)
                        ->where('store_orders.product_name','like', '%'.$request->search_to_brand.'%');
  
            }   
            if($request->search_from_date !='' && $request->search_to_date !='' && $request->search_to_brand ==null && $request->search_to_timeslot !=null){
                //dd(111);
               $ord=$ord->where('subscription_order.delivery_date', '>=', $request->search_from_date)
                        ->where('subscription_order.delivery_date', '<=', $request->search_to_date)
                        ->where('subscription_order.time_slot','like', '%'.$request->search_to_timeslot.'%');
  
            }   
            if($request->search_from_date !='' && $request->search_to_date !='' && $request->search_to_brand !=null && $request->search_to_timeslot !=null){
                //dd(111);
               $ord=$ord->where('subscription_order.delivery_date', '>=', $request->search_from_date)
                        ->where('subscription_order.delivery_date', '<=', $request->search_to_date)
                        ->where('store_orders.product_name','like', '%'.$request->search_to_brand.'%')
                        ->where('subscription_order.time_slot','like', '%'.$request->search_to_timeslot.'%');
  
            } 
            if($request->search_from_date !='' && $request->search_to_date !='' && $request->search_to_brand == null && $request->search_to_timeslot ==null){
               // dd(111);
               $ord=$ord->where('subscription_order.delivery_date', '>=', $request->search_from_date)
                        ->where('subscription_order.delivery_date', '<=', $request->search_to_date);
  
            }
             
             $ord=$ord->where('subscription_order.store_id','!=', 0);
        }else{
            $ord=$ord->where('subscription_order.store_id','!=', 0);
        }

        $ord=$ord->where('subscription_order.order_status','!=','Cancelled');
        $ord=$ord->where('subscription_order.order_status','!=','Pause');
        $ord = $ord->select('store_orders.*','subscription_order.time_slot','subscription_order.delivery_date',\DB::raw('COUNT(store_orders.product_name) as total_count'),DB::raw('SUM(store_orders.qty) AS sum_of_qty'))->get();
        
       // dd($ord);

        $filename = 'Orders-Export-'. date('d-m-Y') . time() . '.csv';
            $handle = fopen($filename, 'w+');
            fputcsv($handle, array(
             
                   'Id',
                   'Barcode',
                   'Product Name',
                   'Unit',
                   'Quantity',
                   'Deliver Date',
                   'Time Slot',
                  
                  
            ));

            foreach ($ord as $k => $v) {
                 
       
            
             $barcode = DB::table('product')
                        ->join('product_varient','product.product_id','=','product_varient.product_id')
                        ->where('product.product_name','like', '%'.$v->product_name.'%')
                        ->select('product_varient.ean','product.product_name')
                        ->first();
                
                fputcsv($handle, array(
                   
                               @$k+1,
                               @$barcode->ean,
                               @$v->product_name,
                               @$v->quantity.' '.@$v->unit,
                               @$v->sum_of_qty ,
                               @$v->delivery_date,
                               @$v->time_slot
                               
                               
			               
                ));
            }
            $headers = array(
                'Content-Type' => 'text/csv'
            );
            fclose($handle);
             return response()->download($filename)->deleteFileAfterSend(true);
          
      }    

        
        
        
    }
    
      public function orderreportexport(Request $request){
        //dd($request->all());
        // $startdate = $request->search_start_date; 
        // $enddate = $request->search_end_date;
        $startdate =  $request->fromdate; 
        $enddate =  $request->todate; 
         $email=Auth::guard('store')->user()->email;
    	$store= DB::table('store')
	 		   ->where('email',$email)
	 		   ->first();
    	 $store_id = $store->id;

        // $ord = DB::table('orders')
        // ->select('subscription_order.id as subscription_id','store_orders.product_name','subscription_order.processing_product','subscription_order.order_id', 'subscription_order.cart_id', 'subscription_order.store_id', 'subscription_order.dboy_id', 'subscription_order.delivery_date', 'subscription_order.time_slot', 'subscription_order.order_status', 'subscription_order.user_signature', 'subscription_order.dboy_incentive', 'subscription_order.pause_reason', 'orders.user_id', 'orders.store_id', 'orders.address_id', 'orders.cart_id', 'orders.total_price', 'orders.price_without_delivery', 'orders.total_products_mrp', 'orders.payment_method', 'orders.paid_by_wallet', 'orders.rem_price', 'orders.avg_tax_per', 'orders.total_tax_price', 'orders.order_date', 'orders.delivery_charge', 'orders.cancelling_reason', 'orders.coupon_id', 'orders.coupon_discount', 'orders.payment_status', 'orders.cancel_by_store', 'orders.dboy_incentive', 'orders.total_delivery', 'orders.repeat_orders', 'orders.is_subscription', 'store.store_name', 'store.employee_name', 'store.phone_number', 'store.store_photo', 'store.city', 'store.city_id', 'store.admin_share', 'store.device_id', 'store.email', 'store.del_range', 'store.lat', 'store.lng', 'store.address', 'store.admin_approval', 'store.orders', 'store.store_status', 'store.store_opening_time', 'store.store_closing_time', 'store.time_interval', 'store.inactive_reason', 'store.id_type', 'store.id_photo', 'users.name', 'users.email', 'users.email_verified_at', 'users.remember_token', 'users.user_phone', 'users.device_id', 'users.user_image', 'users.user_city', 'users.user_area', 'users.otp_value', 'users.status', 'users.wallet', 'users.rewards', 'users.is_verified', 'users.block', 'users.reg_date', 'users.app_update', 'users.facebook_id', 'users.referral_code', 'users.membership', 'users.mem_plan_start', 'address.type', 'address.receiver_name', 'address.receiver_phone', 'address.society', 'address.house_no', 'address.landmark', 'address.state', 'address.pincode', 'address.select_status', 'delivery_boy.boy_name', 'delivery_boy.boy_phone', 'delivery_boy.boy_city', 'delivery_boy.boy_loc', 'delivery_boy.store_dboy_id','store_orders.price','store_orders.quantity','store_orders.unit')
        // ->join('users','orders.user_id','=','users.id')
        // ->join('store','orders.store_id','=','store.id')
        // ->join('address','orders.address_id','=','address.address_id')
        // ->join('subscription_order','orders.cart_id','=','subscription_order.cart_id')
        // ->join('store_orders','orders.cart_id','=','store_orders.order_cart_id')
        // ->leftjoin('delivery_boy','delivery_boy.dboy_id','=','subscription_order.dboy_id')
        // ->where('subscription_order.order_status','!=','Completed')
        // ->where('orders.order_status','!=','Cancelled')
        // ->where('orders.order_status','=','Pending')
        // ->where('subscription_order.order_status','!=','Pause')
        // ->where('orders.is_subscription','=',1)
        // ->where('orders.store_id',$store->id)
        // ->where('orders.payment_method','!=', NULL);
        
        $ord = DB::table('store_orders')
    ->join('subscription_order','store_orders.order_cart_id','=','subscription_order.cart_id')
    ->select('store_orders.*','subscription_order.time_slot','subscription_order.delivery_date',\DB::raw('COUNT(store_orders.product_name) as total_count'),DB::raw('SUM(store_orders.qty) AS sum_of_qty'))
    // ->whereBetween('subscription_order.delivery_date', array($next_date, $afternext_date))
     ->groupBy('store_orders.product_name');

        if($_REQUEST){ 
       
           
            if($request->fromdate !='' && $request->todate == '' && $request->brand ==null){

                $ord=$ord->where('subscription_order.delivery_date', '>=', $request->fromdate);
  
            }
            if($request->todate !='' && $request->fromdate =='' && $request->brand ==null){
               
                $ord=$ord->where('subscription_order.delivery_date', '<=', $request->todate);
  
            }  
            if($request->todate =='' && $request->fromdate =='' && $request->brand !=null){
               
                $ord=$ord->where('store_orders.product_name','like', '%'.$request->brand.'%');
  
            }
            if($request->todate !='' && $request->fromdate =='' && $request->brand !=null){
               
                $ord=$ord->where('subscription_order.delivery_date', '<=', $request->todate)->where('store_orders.product_name','like', '%'.$request->brand.'%');
  
            }
            if($request->fromdate !='' && $request->todate !='' && $request->brand !=null){
                //dd(111);
               $ord=$ord->where('subscription_order.delivery_date', '>=', $request->fromdate)
                        ->where('subscription_order.delivery_date', '<=', $request->todate)
                        ->where('store_orders.product_name','like', '%'.$request->brand.'%');
  
            }
             
             $ord=$ord->where('subscription_order.store_id','!=', 0);
        }else{
            $ord=$ord->where('subscription_order.store_id','!=', 0);
        }

        $ord = $ord->orderBy('subscription_order.delivery_date', 'asc')->get();


        $filename = 'Orders-Export-'. date('d-m-Y') . time() . '.csv';
            $handle = fopen($filename, 'w+');
            fputcsv($handle, array(
             
                   'Id',
                   'Barcode',
                   'Product Name',
                   'Unit',
                   'Quantity',
                   'Deliver Date',
                   'Time Slot',
                  
                  
            ));

            foreach ($ord as $k => $v) {
                 
       
            
             $barcode = DB::table('product')
                        ->join('product_varient','product.product_id','=','product_varient.product_id')
                        ->where('product.product_name','like', '%'.$v->product_name.'%')
                        ->select('product_varient.ean','product.product_name')
                        ->first();
                
                fputcsv($handle, array(
                   
                               @$k+1,
                               @$barcode->ean,
                               @$v->product_name,
                               @$v->quantity.' '.@$v->unit,
                               @$v->sum_of_qty ,
                               @$v->delivery_date,
                               @$v->time_slot
                               
                               
			               
                ));
            }
            $headers = array(
                'Content-Type' => 'text/csv'
            );
            fclose($handle);
            //return response()->download($filename)->deleteFileAfterSend(true);
            //return response()->download($filename);
             return response()->download($filename)->deleteFileAfterSend(true);
             


    }
    
    public function reqforthirty(Request $request)
     {
         $date = date('Y-m-d');
       $title = "Required Product List";
         $email=Auth::guard('store')->user()->email;
    	 $store= DB::table('store')
    	 		   ->where('email',$email)
    	 		   ->first();
    	 $store_id = $store->id;		   
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
    	 		   
        $ord =DB::table('store_orders')
             ->join ('orders','store_orders.order_cart_id', '=', 'orders.cart_id')
             ->join('product_varient', 'store_orders.varient_id', '=','product_varient.varient_id')
             ->join('product', 'product_varient.product_id', '=','product.product_id')
             ->select('product.product_name', 'product.product_id','product.product_id')
             ->groupBy('product.product_name', 'product.product_id','product.product_id')
             ->whereDate('orders.delivery_date', '>', Carbon::now()->subDays(30))
             ->where('orders.payment_method','!=', NULL)
             ->where('orders.store_id', $store_id)
             ->where('orders.order_status', 'Completed')
             ->get();
             
             
        $det =  DB::table('store_orders')
             ->join ('orders','store_orders.order_cart_id', '=', 'orders.cart_id')
             ->join('product_varient', 'store_orders.varient_id', '=','product_varient.varient_id')
             ->join('product', 'product_varient.product_id', '=','product.product_id')
             ->select('store_orders.quantity', 'store_orders.unit','product.product_id', DB::raw('count(store_orders.unit) as count'), DB::raw('sum(store_orders.qty) as sumqty'))
             ->groupBy('store_orders.quantity', 'store_orders.unit','product.product_id')
            ->whereDate('orders.delivery_date', '>', Carbon::now()->subDays(30))
             ->where('orders.payment_method','!=', NULL)
             ->where('orders.store_id', $store_id)
              ->where('orders.order_status', 'Completed')
             ->get();    
         return view('store.stockthirty',compact("email","store",'title','logo','ord','det'));
    }     
    
     public function reqfordate(Request $request)
     {
         $date = date('Y-m-d');
         $sel_date = $request->sel_date;
         $next_date = date('Y-m-d', strtotime($sel_date));
         
         $email=Auth::guard('store')->user()->email;
    	 $store= DB::table('store')
    	 		   ->where('email',$email)
    	 		   ->first();
    	 $store_id = $store->id;		   
    	 $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
      if($next_date != $date){	 
          $title = "Required Product List on ".$next_date;
        $ord =DB::table('store_orders')
             ->join ('orders','store_orders.order_cart_id', '=', 'orders.cart_id')
             ->join('product_varient', 'store_orders.varient_id', '=','product_varient.varient_id')
             ->join('product', 'product_varient.product_id', '=','product.product_id')
             ->select('product.product_name', 'product.product_id','product.product_id')
             ->groupBy('product.product_name', 'product.product_id','product.product_id')
             ->where('orders.delivery_date',$next_date)
             ->where('orders.payment_method','!=', NULL)
             ->where('orders.store_id', $store_id)
              ->where('orders.order_status','!=', 'Cancelled')
             ->get();
             
             
        $det =  DB::table('store_orders')
             ->join ('orders','store_orders.order_cart_id', '=', 'orders.cart_id')
             ->join('product_varient', 'store_orders.varient_id', '=','product_varient.varient_id')
             ->join('product', 'product_varient.product_id', '=','product.product_id')
             ->select('store_orders.quantity', 'store_orders.unit','product.product_id', DB::raw('count(store_orders.unit) as count'), DB::raw('sum(store_orders.qty) as sumqty'))
             ->groupBy('store_orders.quantity', 'store_orders.unit','product.product_id')
             ->where('orders.delivery_date',$next_date)
             ->where('orders.payment_method','!=', NULL)
             ->where('orders.store_id', $store_id)
              ->where('orders.order_status','!=', 'Cancelled')
             ->get();    
             
         return view('store.datewise',compact("email","store",'title','logo','ord','det'));
      }else{
          $title = "Required Product List on ".$date;
          $ord =DB::table('store_orders')
             ->join ('orders','store_orders.order_cart_id', '=', 'orders.cart_id')
             ->join('product_varient', 'store_orders.varient_id', '=','product_varient.varient_id')
             ->join('product', 'product_varient.product_id', '=','product.product_id')
             ->select('product.product_name', 'product.product_id','product.product_id')
             ->groupBy('product.product_name', 'product.product_id','product.product_id')
             ->where('orders.delivery_date',$date)
             ->where('orders.payment_method','!=', NULL)
             ->where('orders.store_id', $store_id)
              ->where('orders.order_status','!=', 'Cancelled')
             ->get();
             
             
        $det =  DB::table('store_orders')
             ->join ('orders','store_orders.order_cart_id', '=', 'orders.cart_id')
             ->join('product_varient', 'store_orders.varient_id', '=','product_varient.varient_id')
             ->join('product', 'product_varient.product_id', '=','product.product_id')
             ->select('store_orders.quantity', 'store_orders.unit','product.product_id', DB::raw('count(store_orders.unit) as count'), DB::raw('sum(store_orders.qty) as sumqty'))
             ->groupBy('store_orders.quantity', 'store_orders.unit','product.product_id')
             ->where('orders.delivery_date',$date)
             
             ->where('orders.payment_method','!=', NULL)
             ->where('orders.store_id', $store_id)
              ->where('orders.order_status','!=', 'Cancelled')
             ->get();  
      }
    }      
 
 
 
 



}
