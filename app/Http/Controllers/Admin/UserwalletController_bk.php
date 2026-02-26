<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use App\Models\Admin;
use Auth;
class UserwalletController extends Controller
{
    public function list(Request $request)
    {
        $title = "wallet_recharge_history";
        $admin_email=Auth::guard('admin')->user()->email;
    	 $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
           $users = DB::table('wallet_recharge_history')
                   ->join('users','wallet_recharge_history.user_id','=','users.id')
                   ->select('wallet_recharge_history.*', 'users.name', 'users.user_phone','users.wallet')
                   ->orderBy('wallet_recharge_history', 'DESC')
                    ->paginate(10);
        
    	return view('admin.user.wallet', compact('title',"admin", "logo","users"));
    }


      public function pay(Request $request)
    {
        $req_id = $request->id;
        
        $st = DB::table('users')
            ->where('id',$req_id) 
            ->first();
       
        
        if($st){
           $store_id=$st->id;
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $amt = $request->amt;
       $wallet = $st->wallet;
       $add = $wallet+$amt;
       
        $update = DB::table('users')
                ->where('id',$req_id)
                ->update(['wallet'=>$add]);
       
            
            
           //  return redirect()->back()->withSuccess(trans('keywords.Amount of').' '.$amt.' '.trans('keywords.recharged on user wallet.'));
        return redirect('/user/list/');
        }
        else{
             return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
        }
    }
    
    
    
     public function list_transactions(Request $request)
      {
        
        $user_id = (!empty($_GET["user_name"])) ? ($_GET["user_name"]) : ('');
        $store_id= (!empty($_GET["store_name"])) ? ($_GET["store_name"]) : ('');
        
        $title = "wallet_recharge_history";
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
        ->leftJoin('roles','admin.role_id','=','roles.role_id')
        ->where('admin.email',$admin_email)
        ->first();
        $logo = DB::table('tbl_web_setting')
        ->where('set_id', '1')
        ->first();
        
        
        if(!empty($user_id) || !empty($store_id))
        {
            
            
        if(!empty($user_id) && !empty($store_id))
        {
        
        $users = DB::table('wallet_payment_history')
        ->join('users','wallet_payment_history.user_id','=','users.id')
         //->join('tbl_si_deduction_log', 'wallet_payment_history.cart_id','=','tbl_si_deduction_log.card_id')
        ->leftJoin('store','wallet_payment_history.store_id','=','store.id')
        ->select('wallet_payment_history.*', 'users.name', 'users.user_phone','users.wallet','store.store_name')
        ->where('wallet_payment_history.store_id','=',$store_id)
        ->where('wallet_payment_history.user_id','=',$user_id)
        ->orderBy('wallet_payment_history.id', 'DESC')
        ->paginate(10);
        
        }else
        {
            
        $users = DB::table('wallet_payment_history')
        ->join('users','wallet_payment_history.user_id','=','users.id')
        // ->join('tbl_si_deduction_log', 'wallet_payment_history.cart_id','=','tbl_si_deduction_log.card_id')
        ->leftJoin('store','wallet_payment_history.store_id','=','store.id')
        ->select('wallet_payment_history.*', 'users.name', 'users.user_phone','users.wallet','store.store_name')
        ->where(function ($query) use ($user_id,$store_id){
        $query->where('wallet_payment_history.store_id','=',$store_id)
        ->orWhere('wallet_payment_history.user_id','=',$user_id);
        })
        ->orderBy('wallet_payment_history.id', 'DESC')
        ->paginate(10);   
        }
            
        }else
        {
        $users = DB::table('wallet_payment_history')
        ->join('users','wallet_payment_history.user_id','=','users.id')
        //->join('tbl_si_deduction_log', 'wallet_payment_history.cart_id','=','tbl_si_deduction_log.card_id')
        ->leftJoin('store','wallet_payment_history.store_id','=','store.id')
        ->select('wallet_payment_history.*', 'users.name', 'users.user_phone','users.wallet','store.store_name'
        //,'tbl_si_deduction_log.payment_method','tbl_si_deduction_log.reference_no'
        )
        ->orderBy('wallet_payment_history.id', 'DESC')
        ->paginate(10);
        }
        
        $user_list=DB::table('users')
        ->where('email','!=','')
        ->orderBy('name', 'ASC')
        ->get();
        
         $store_list=DB::table('store')
        ->where('admin_approval','=','1')
        ->orderBy('store_name', 'ASC')
        ->get();
        
        //for export
        if($request->Export == "Export All"){
        
        $wallet_export = DB::table('wallet_payment_history')
        ->join('users','wallet_payment_history.user_id','=','users.id')
         //->join('tbl_si_deduction_log', 'wallet_payment_history.cart_id','=','tbl_si_deduction_log.card_id')
        ->leftJoin('store','wallet_payment_history.store_id','=','store.id')
        ->select('wallet_payment_history.*', 'users.name', 'users.user_phone','users.wallet','store.store_name')
        ->orderBy('wallet_payment_history.id', 'DESC');
        
        $search_orderid=$request->search_orderid;
        
        if(!empty($user_id) || !empty($store_id)) {
            
              
            if(!empty($user_id) && !empty($store_id))
            {
            
            $wallet_export->where('wallet_payment_history.store_id','=',$store_id)
            ->where('wallet_payment_history.user_id','=',$user_id);
            
            }else
            {
                
               $wallet_export->where(function ($query) use ($user_id,$store_id){
                $query->where('wallet_payment_history.store_id','=',$store_id)
                ->orWhere('wallet_payment_history.user_id','=',$user_id);
                });   
            }  
             
            
        }
        
        $wallet_export=$wallet_export->get();
        
        
        $contents = "SR.NO,CART ID,USER NAME,USER PHONE,STORE NAME,TRANSACTIONS Amount,TRANSACTIONS DATE,TIME SLOT,STATUS\n";
		$i = 1;
       
		foreach ($wallet_export as $key) {
		    
		    if($key->wallet_status ==  'Done'){$payment_method="Success";}elseif($key->wallet_status=='refunded'){$payment_method= "Refunded";}else{$payment_method= "Failed";}
		   
		    $contents .= $i . ",";
            $contents .= $key->cart_id.",";
            $contents .= $key->name.",";
            $contents .= $key->user_phone.",";
            $contents .= $key->store_name.",";
            $contents .= number_format($key->amount,2) . ",";
            $contents .= $key->date.",";
            $contents .= $key->time_slot.",";
            $contents .= $payment_method . "\n";
            
            $i++;   
            }
        $contents = strip_tags($contents);
		header("Content-Disposition: attachment; filename=exportall" . date('d-m-Y') . ".csv");
 		print $contents;
        }
        
        
        if($request->Export != "Export All"){  
            return view('admin.user.wallet_transactions', compact('title',"admin", "logo","users","user_list","store_list","user_id","store_id"));
        }
    }
    
    
public function use_referral_code_report(Request $request)
    {
        
        $title = "Referral Code Report";
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
        ->leftJoin('roles','admin.role_id','=','roles.role_id')
        ->where('admin.email',$admin_email)
        ->first();
        $logo = DB::table('tbl_web_setting')
        ->where('set_id', '1')
        ->first();

        $referral_code=$request->referral_code; 
        
        $referral_code_ids = DB::table('users')
        ->select('*')
        ->where('referral_code',$referral_code)
         ->where('referral_code','!=',NULL)
        ->first();
        $users_details_s=DB::table('users');
        $users_details_s->select('*');
        $users_details_s->join('tbl_referral','tbl_referral.user_id','=','users.id');
        if(!empty($referral_code_ids->id)){
        $users_details_s->where('tbl_referral.referral_by',$referral_code_ids->id);   
        }
        $users_details_s->groupBy('users.id');
        $users_details=$users_details_s->get();
        
        $users_data=array();
        foreach($users_details as $usersdetail)
        {
            $userss = DB::table('users')
            ->select('*')
            ->where('id',$usersdetail->referral_by)
            ->first();
            $users[]=array(
                "name"=>$usersdetail->name,
                "email"=>$usersdetail->email,
                "user_phone"=>$usersdetail->user_phone,
                "referral_code"=>$userss->referral_code
                );
            
        }
        
    	return view('admin.user.use_referral_code_report', compact('title',"admin", "logo","users"));
    }


    
    

  }