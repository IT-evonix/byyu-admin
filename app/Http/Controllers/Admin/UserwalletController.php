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

    public function wallet_ledger(Request $request)
    {
       
        $title = "Wallet Ledger Report";
        $user_id = (!empty($_GET["user_name"])) ? ($_GET["user_name"]) : ('');
        $order_id= (!empty($_GET["order_id"])) ? ($_GET["order_id"]) : ('');
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
        ->leftJoin('roles','admin.role_id','=','roles.role_id')
        ->where('admin.email',$admin_email)
        ->first();
        $logo = DB::table('tbl_web_setting')
        ->where('set_id', '1')
        ->first();
        
        if(!empty($user_id) || !empty($order_id))
        {
            
            
        if(!empty($user_id) && !empty($order_id))
        {
        
        $users = DB::table('wallet_payment_history')
        ->join('users','wallet_payment_history.user_id','=','users.id')
        ->leftJoin('store','wallet_payment_history.store_id','=','store.id')
        ->select('wallet_payment_history.*', 'users.name', 'users.user_phone','users.wallet','store.store_name')
        //->where('wallet_payment_history.store_id','=',$store_id)
        ->where('wallet_payment_history.cart_id','=',$order_id)
        ->where('wallet_payment_history.user_id','=',$user_id)
        ->orderBy('wallet_payment_history.id', 'DESC')
       // ->paginate(10);
       ->get();
        
        }else
        {
            
        $users = DB::table('wallet_payment_history')
        ->join('users','wallet_payment_history.user_id','=','users.id')
        ->leftJoin('store','wallet_payment_history.store_id','=','store.id')
        ->select('wallet_payment_history.*', 'users.name', 'users.user_phone','users.wallet','store.store_name')
        //->where(function ($query) use ($user_id,$store_id){
        ->where(function ($query) use ($user_id,$order_id){
       // $query->where('wallet_payment_history.store_id','=',$store_id)
        $query->where('wallet_payment_history.cart_id','=',$order_id)
        ->orWhere('wallet_payment_history.user_id','=',$user_id);
        })
        ->orderBy('wallet_payment_history.id', 'DESC')
       // ->paginate(10); 
       ->get();
        }
            
        }else
        {
        $users = DB::table('wallet_payment_history')
        ->join('users','wallet_payment_history.user_id','=','users.id')
        ->leftJoin('store','wallet_payment_history.store_id','=','store.id')
        ->select('wallet_payment_history.*', 'users.name', 'users.user_phone','users.wallet','store.store_name')
        ->orderBy('wallet_payment_history.id', 'DESC')
       // ->paginate(10);
       ->get();
        }
       // dd($users);
        $user_list=DB::table('users')
        ->where('email','!=','')
        ->orderBy('name', 'ASC')
        ->get();
        
         $store_list=DB::table('store')
        ->where('admin_approval','=','1')
        ->orderBy('store_name', 'ASC')
        ->get();
        
    	return view('admin.user.wallet_ledger_report', compact('title',"admin", "logo","users","user_list","user_id"));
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
    
    public function deduct(Request $request)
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
        
    $admin_email=Auth::guard('admin')->user()->email;
       $admin= DB::table('admin')
    	 		 ->where('admin.email',$admin_email)
    	 		 ->first();
       
        if($admin->role_id == 8 ){
            if($amt>25){
                 return redirect()->back()->withErrors('Deduct amount should be less than 25.');
            }
            if($request->total_amount < 25){
                return redirect()->back()->withErrors('Current wallet amount less than 25.');
            }
        }   
        if($admin->role_id == 12 ){
            if($amt>10){
                 return redirect()->back()->withErrors('Deduct amount should be less than 10.');
            }
            if($request->total_amount < 10){
                return redirect()->back()->withErrors('Current wallet amount less than 10.');
            }
        }
       $wallet = $st->wallet;
       $add = $wallet-$amt;
       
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
        ->leftJoin('store','wallet_payment_history.store_id','=','store.id')
        ->leftJoin('orders','orders.cart_id','=','wallet_payment_history.cart_id')
        ->select('wallet_payment_history.*', 'users.name', 'users.user_phone','users.wallet','store.store_name','orders.si_order','orders.payment_method')
        ->where('wallet_payment_history.store_id','=',$store_id)
        ->where('wallet_payment_history.user_id','=',$user_id)
        ->orderBy('wallet_payment_history.id', 'DESC')
        ->paginate(10);
        
        }else
        {
            
        $users = DB::table('wallet_payment_history')
        ->join('users','wallet_payment_history.user_id','=','users.id')
        ->leftJoin('store','wallet_payment_history.store_id','=','store.id')
        ->leftJoin('orders','orders.cart_id','=','wallet_payment_history.cart_id')
        ->select('wallet_payment_history.*', 'users.name', 'users.user_phone','users.wallet','store.store_name','orders.si_order','orders.payment_method')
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
        ->leftJoin('store','wallet_payment_history.store_id','=','store.id')
        ->leftJoin('orders','orders.cart_id','=','wallet_payment_history.cart_id')
        ->select('wallet_payment_history.*', 'users.name', 'users.user_phone','users.wallet','store.store_name','orders.si_order','orders.payment_method')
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
        
       
        return view('admin.user.wallet_transactions', compact('title',"admin", "logo","users","user_list","store_list","user_id","store_id"));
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
        foreach($users_details as $key => $usersdetail)
        {
            $userss = DB::table('users')
            ->select('*')
            ->where('id',$usersdetail->referral_by)
            ->first();
            $users[$key]=array(
                "name"=>$usersdetail->name,
                "email"=>$usersdetail->email,
                "user_phone"=>$usersdetail->user_phone,
                "referral_code"=>$userss->referral_code,
                "reg_date"=>$usersdetail->reg_date
                );
            
        }
        
    	return view('admin.user.use_referral_code_report', compact('title',"admin", "logo","users"));
    }

    
    

  }