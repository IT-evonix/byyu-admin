<?php
namespace App\Http\Controllers\Admin;

use DB;
use Auth;
use Session;
use App\Users;
use App\Models\Wallet;
use App\Models\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class ReferralController extends Controller
{

 public function referralList(Request $request)
    {
    $title = "Referral List";
    $admin_email=Auth::guard('admin')->user()->email;
    $admin= DB::table('admin')
    ->leftJoin('roles','admin.role_id','=','roles.role_id')
    ->where('admin.email',$admin_email)
    ->first();
    $logo = DB::table('tbl_web_setting')
    ->where('set_id', '1')
    ->first();
    
    $users_list = DB::table('users');
    $users_list->where('email','!=',NULL);
    if($request->search_orderid !='')
    {
    $users_list->where("users.name",'like','%'.$request->search_orderid.'%')->orWhere("users.user_phone",'like','%'.$request->search_orderid.'%');
    }
    if($request->search_referralcode !='')
    {
    $users_list->where("users.referral_code",'like','%'.$request->search_referralcode.'%');
    }
    if($request->search_referralamt !='')
    {
    $users_list->where("users.referral_amount",'like','%'.$request->search_referralamt.'%');
    }
    if($request->search_referralreturnamt !='')
    {
    $users_list->where("users.referral_return_amount",'like','%'.$request->search_referralreturnamt.'%');
    }
    $per_page = $request->per_page;
    if(!empty($per_page)){
        $userss=$users_list->paginate($per_page);
    }else{
        $userss=$users_list->paginate(10);
    }

    if ($request->Export == "Export All") {
        $categoryExport =  DB::table('users')->where('email','!=',NULL)->get();
        //  echo "<pre>";print_r($categoryExport);exit;
         
        // Generate CSV content
        $contents = "SR NO,USER NAME,USER PHONE NO,REFEERAL CODE,REFEERAL AMOUNT,REFEERAL RETURN AMOUNT\n";
        $i=1;

        foreach ($categoryExport as $category) {
            $contents .= $i . ",";
            $contents .= $category->name . ",";
            $contents .= $category->user_phone . ",";
            $contents .= $category->referral_code . ",";
            $contents .= $category->referral_amount . ",";
            $contents .= $category->referral_return_amount . "\n";
           $i++;
        }

        $contents = strip_tags($contents);
        header("Content-Disposition: attachment; filename=REFEERALLIST" . date('d-m-Y') . ".csv");
        print $contents;
        exit;
    }
    
    return view('admin.referral.list', compact('title','userss','admin','logo','per_page'));  
    }
    
    public function EditReferral(Request $request){
    
    $title = "Edit Referral";
    $admin_email=Auth::guard('admin')->user()->email;
    $admin= DB::table('admin')
    ->leftJoin('roles','admin.role_id','=','roles.role_id')
    ->where('admin.email',$admin_email)
    ->first();
    $logo = DB::table('tbl_web_setting')
    ->where('set_id', '1')
    ->first();
    $user1 = DB::table('users')->get();
    $id = $request->id;
    $users = DB::table('users')->where('id','=',$id)->first();
    return view('admin.referral.edit', compact('users','title','admin_email','admin','logo','user1'));     
    }
    
    public function UpdateReferral(Request $request){
    $user_id=$request->user_id;
    $referral_code=$request->referral_code;
    $referral_amount=$request->referral_amount;
    $referral_return_amount=$request->referral_return_amount;
    $ord =DB::table('users')
    ->where('id', $user_id)
    ->update([
        'referral_code'=>$referral_code,
        'referral_amount'=>$referral_amount,
        'referral_return_amount'=>$referral_return_amount]);
    
    return redirect()->back()->withSuccess(trans('keywords.Updated Successfully'));
    
    }
        
        
        
     public function usedReferralList(Request $request)
    {
        $title = "Used Referral List";
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
        ->leftJoin('roles','admin.role_id','=','roles.role_id')
        ->where('admin.email',$admin_email)
        ->first();
        $logo = DB::table('tbl_web_setting')
        ->where('set_id', '1')
        ->first();
        
        $id = $request->id;
        $users_list = DB::table('users');
        $users_list->select('tbl_referral.*','users.name','users.user_phone');
        $users_list->join('tbl_referral','tbl_referral.user_id','=','users.id');
        $users_list->where('referral_by','=',$id);
        if($request->search_orderid !='')
        {
        $users_list->where("users.name",'like','%'.$request->search_orderid.'%')->orWhere("users.user_phone",'like','%'.$request->search_orderid.'%');
        }
        $userss=$users_list->paginate(10);
        // echo "<pre>";print_r($userss);echo "</pre>";exit;

        $users_list = DB::table('users');
        $users_list->select(DB::raw('sum(tbl_referral.referral_amount) as total_referral_amount,sum(tbl_referral.referral_return_amount) as total_referral_return_amount'));
        $users_list->join('tbl_referral','tbl_referral.user_id','=','users.id');
        $users_list->groupBy('referral_by');
        $users_list->where('referral_by','=',$id);
        $user_total_referral_amount=$users_list->first();

        $users_list = DB::table('users');
        $users_list->select(DB::raw('count(tbl_referral.referral_amount) as total_referral_amount,count(tbl_referral.referral_return_amount) as total_referral_return_amount'));
        $users_list->join('tbl_referral','tbl_referral.user_id','=','users.id');
        $users_list->groupBy('referral_by');
        $users_list->where('referral_by','=',$id);
        $user_total_count_referral_amount=$users_list->first();
        // print_r($user_total_referral_amount);exit;

        return view('admin.referral.usedlist', compact('title','userss','admin','logo','id','user_total_referral_amount','user_total_count_referral_amount'));  
    } 

}
