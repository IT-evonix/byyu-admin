<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use App\Models\Wallet;
use App\Models\Admin;
use App\Users;

use Auth;
use Illuminate\Support\Facades\Storage;

class WalletController extends Controller
{
    public function list(Request $request){
       if(request()->is('personalized/*')){
        $title = "Personalized Product List";
        }else{
        $title = "Product List";
        }
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
        ->leftJoin('roles','admin.role_id','=','roles.role_id')
        ->where('admin.email',$admin_email)
        ->first();
    }

    public function walletadd(Request $request){

        $title = "Add Product";
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
        ->leftJoin('roles','admin.role_id','=','roles.role_id')
        ->where('admin.email',$admin_email)
        ->first();
        $logo = DB::table('tbl_web_setting')
        ->where('set_id', '1')
        ->first();

        $user = Admin::get();   

        $user1 = DB::table('users')
        ->where('is_verified',1)
        ->get();  

        return view('admin.wallet.add',compact("title","admin_email","admin","logo","user","user1"));
    }

    public function postwalletadd(Request $request) {
         $wallet_dis_name=$request->wallet_dis_name_other;
        if($request->wallet_amount > 0){
        if($request->wallet_type == 'Cash Wallet'){            
        $wallet = new Wallet();
        /* $wallet->cart_id = $request->cart_id;
        $wallet->wallet_type = $request->wallet_type;*/
        $wallet->user_id = $request->user_id;
        $wallet->wallet_amount = $request->wallet_amount;
        $wallet->wallet_description = $request->wallet_description;
        $wallet->wallet_name = $request->wallet_name;  
        $wallet->wallet_type = "Cash Wallet"; 
        $wallet->wallet_dis_name =$wallet_dis_name; 
        $wallet->save();

        // Update the user's wallet balance
        $user = Users::find($request->user_id);
        $user->wallet += $request->wallet_amount;
        $user->save();
        return redirect()->back()->withSuccess(trans('Wallet Amount Added Successfully'));
        }else
        {
        
        
         $wallets_cash = DB::table('wallets')
        ->select('wallets.*', DB::raw('(`wallet_amount` - `used_wallet_amount`) as calamount'))
        ->where('user_id',$request->user_id)
        ->where('status', 'open')
        ->where('wallet_type', 'Cash Wallet')
        ->having('calamount', '>', 0)
        ->get();
        $wallet_amount_deductionss=$request->wallet_amount;
        $wallet_amount_deduction_s=$request->wallet_amount;
        
         $wallets_user = DB::table('users')
        ->select('wallet')
        ->where('id',$request->user_id)
        ->first();
        $wallets_amount=$wallets_user->wallet;
        
        //Start
        if($wallets_amount >= $wallet_amount_deduction_s)
        {

         foreach($wallets_cash as $walletsreward)
         {  
            $autual_wallet_used_amt=0; 
            $wallet_amount=($walletsreward->wallet_amount-$walletsreward->used_wallet_amount); 
            
            if($wallet_amount > 0 && $wallet_amount_deduction_s > 0)
            {
              if($wallet_amount >= $wallet_amount_deduction_s && $wallet_amount_deduction_s > $wallet_amount)
              {
                
                $autual_wallet_used_amt=$total_order_amount;  
                $total_used_amount=$walletsreward->used_wallet_amount+$total_order_amount;
                $update_users=DB::table('wallets')
                ->where('wallet_id',$walletsreward->wallet_id)
                ->update(['used_wallet_amount'=>$total_used_amount]);
                
                $wallet = new Wallet();
                $wallet->user_id =$request->user_id;
                $wallet->wallet_amount = $total_order_amount;
                $wallet->wallet_description ="";
                $wallet->wallet_name = $walletsreward->wallet_name;  
                $wallet->reward_wallet_id = $walletsreward->wallet_id;
                $wallet->cart_id=$cart_id;
                $wallet->wallet_type = "Deduction";  
                $wallet->save();
              }else
              {
      
                $autual_wallet_used_amt=($walletsreward->wallet_amount-$walletsreward->used_wallet_amount);
                $total_used_amount=$walletsreward->wallet_amount;
                if($autual_wallet_used_amt > $wallet_amount_deduction_s)
                {
                $total_used_amount=$autual_wallet_used_amt-($autual_wallet_used_amt-$wallet_amount_deduction_s);
                }else
                {
                $total_used_amount=$autual_wallet_used_amt;
                }
                
                $wallet_used_amt=($walletsreward->used_wallet_amount+$total_used_amount);
                
                $update_users=DB::table('wallets')
                ->where('wallet_id',$walletsreward->wallet_id)
                ->update(['used_wallet_amount'=>$wallet_used_amt]);
                $wallet = new Wallet();
                $wallet->user_id =$request->user_id;
                $wallet->wallet_amount = $total_used_amount;
                $wallet->wallet_description ="";
                $wallet->cart_id="";
                $wallet->wallet_name = $walletsreward->wallet_name;  
                $wallet->reward_wallet_id = $walletsreward->wallet_id;
                $wallet->wallet_type = "Deduction";  
                $wallet->save();
              }
            }
            
           $wallet_amount_deduction_s=$wallet_amount_deduction_s-$autual_wallet_used_amt;
           
       
         }
        // Update the user's wallet balance
        $user = Users::find($request->user_id);
        $user->wallet -= $wallet_amount_deductionss;
        $user->save();
       return redirect()->back()->withSuccess(trans('Wallet Amount Deducted Successfully'));   
        }else
        {
         return redirect()->back()->withErrors(trans('The amount you have entered for deduction exceeds the available balance in your wallet'));   
        }
        //End

         
            
        }
        
        } else {
        return redirect()->back()->withErrors(trans('Amount is wrong'));
        }
        
    }

    public function EditWallet(Request $request){
       
        $title = "Edit Wallet";
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
        ->leftJoin('roles','admin.role_id','=','roles.role_id')
        ->where('admin.email',$admin_email)
        ->first();
        $logo = DB::table('tbl_web_setting')
        ->where('set_id', '1')
        ->first();
        $user1 = DB::table('users')->get();
        $wallet_id = $request->wallet_id;
        $data = Wallet::where('wallet_id',$wallet_id)->with('user')->first();
        return view('admin.wallet.edit', compact('data','title','admin_email','admin','logo','user1'));     
    }
   
    public function UpdateWallet(Request $request)
    {
        $wallet_id = $request->wallet_id;
        $wallet_update = Wallet::find($wallet_id);
        $wallet_update->user_id = $request->user_id;
        $wallet_update->wallet_amount = $request->wallet_amount;
        $wallet_update->wallet_description = $request->wallet_description;
        $wallet_update->wallet_name = $request->wallet_name;  
        $wallet_update->save();
       
        // Save the changes to the database
        $user = Users::find($request->user_id);
        $user->wallet += $request->wallet_amount;
        $user->save();

        return redirect()->back()->with('success', 'Reward updated successfully');
    }

    public function walletList(Request $request)
    {
        $title = "Wallet List";
          $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
           $search_orderid=$request->search_orderid;    
            $wallet_list = DB::table('wallets');
            $wallet_list->join('users','users.id','=','wallets.user_id');
            if($request->search_orderid !='')
            {
            $wallet_list->where(function($query) use ($search_orderid) {
            $query->where('users.name', 'like', '%'.$search_orderid.'%')
            ->orWhere('users.user_phone', 'like', '%'.$search_orderid.'%');
            });    
            }
            $wallet_list->where('wallet_amount','!=',0);
            $wallet_list->orderBy('wallet_id','DESC');
            $wallet=$wallet_list->paginate(10);
        
        $cash_wallet_s = DB::table('wallets');
        $cash_wallet_s->join('users','users.id','=','wallets.user_id');
        $cash_wallet_s->where('wallet_type', 'Cash Wallet');
        if($request->search_orderid !='')
        {
        $cash_wallet_s->where("users.name",'like','%'.$request->search_orderid.'%')->orWhere("users.user_phone",'like','%'.$request->search_orderid.'%');
        }
        $cash_wallet=$cash_wallet_s->sum('wallet_amount');
        
        $reward_wallet_s = DB::table('wallets');
        $reward_wallet_s->join('users','users.id','=','wallets.user_id');
        $reward_wallet_s->where('wallet_type','Reward Wallet');
        if($request->search_orderid !='')
        {
        $reward_wallet_s->where("users.name",'like','%'.$request->search_orderid.'%')->orWhere("users.user_phone",'like','%'.$request->search_orderid.'%');
        }
        $reward_wallet=$reward_wallet_s->sum('wallet_amount');
        
        
        $used_wallet_amount_wallet_s = DB::table('wallets');
        $used_wallet_amount_wallet_s->join('users','users.id','=','wallets.user_id');
        $used_wallet_amount_wallet_s->where('wallet_type','!=','Deduction');
        if($request->search_orderid !='')
        {
        $used_wallet_amount_wallet_s->where("users.name",'like','%'.$request->search_orderid.'%')->orWhere("users.user_phone",'like','%'.$request->search_orderid.'%');
        }
        
        $used_wallet_amount_wallet=$used_wallet_amount_wallet_s->sum('used_wallet_amount');


        if ($request->Export == "Export All") {
        
        $wallet_list = DB::table('wallets');
        $wallet_list->join('users','users.id','=','wallets.user_id');
        if($request->search_orderid !='')
        {
        $wallet_list->where(function($query) use ($search_orderid) {
        $query->where('users.name', 'like', '%'.$search_orderid.'%')
        ->orWhere('users.user_phone', 'like', '%'.$search_orderid.'%');
        });    
        }
        $wallet_list->where('wallet_amount','!=',0);
        $wallet_list->orderBy('wallet_id','DESC');
        $wallet_lists=$wallet_list->get();
        
        // Generate CSV content
        $contents = "SR.NO,Wallet Type,Wallet Name,User Name,Phone No,Wallet Amount,Wallet Type,Cart Id,Expiry Date\n";
        $i = 1;
        foreach ($wallet_lists as $wlt) {
        
        $cart_id=explode(",",$wlt->cart_id);
        $cart_id_unique =array_unique($cart_id);
        $cart_id=implode(',',$cart_id_unique);
            
        $contents .= $i . ",";
        $contents .= $wlt->wallet_dis_name . ",";
        $contents .= $wlt->wallet_name . ",";
        $contents .= $wlt->name . ",";
        $contents .= $wlt->country_code." ".$wlt->user_phone. ",";
        if($wlt->wallet_type == 'Reward Wallet' || $wlt->wallet_type == 'Cash Wallet')
        {
        $contents .="+".$wlt->wallet_amount . ",";    
        }else
        {
        $contents .="-".$wlt->wallet_amount . ",";     
        }
        $contents .= $wlt->wallet_type . ",";
        $contents .= $cart_id . ",";
        $contents .= $wlt->wallet_expiry_date . "\n";
        $i++;
        }
        $contents = strip_tags($contents);
        header("Content-Disposition: attachment; filename=WALLETLIST" . date('d-m-Y') . ".csv");
        print $contents;
        exit;
        }

        
        
        // $wallet = Wallet::with('user')->get();       
        
        // print_r($wallet);die();      
        return view('admin.wallet.list', compact('title','wallet','admin','logo','cash_wallet','reward_wallet','used_wallet_amount_wallet'));          
    }

    public function walletdelete(Request $request)
    {

        $wallet_id=$request->wallet_id;
        $user_amt = Wallet::where('wallet_id',$wallet_id)->with('user')->first();
        $user = Users::find($user_amt->user_id);
        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }
        $user->wallet -= $user_amt->wallet_amount;
        $user->save();
        $user_amt->delete();
        if ($user_amt) {        
            return redirect()->back()->withSuccess(trans('keywords.Deleted Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Nothing to Update'));
        }
    }
  
}
