<?php

namespace App\Http\Controllers\store;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use Carbon\carbon;
use Auth;
use Hash;
use Mail;
use Illuminate\Support\Facades\Storage;
use App\Traits\SendMail;
use Illuminate\Support\Facades\Http;

class StoresubController extends Controller
{
    
     use SendMail; 
     public function __construct(){
        $storage =  DB::table('image_space')
                    ->first();

        if($storage->aws == 1){
            $this->storage_space = "s3.aws";
        }
        else if($storage->digital_ocean == 1){
            $this->storage_space = "s3.digitalocean";
        }else{
            $this->storage_space ="same_server";
        }

    }

    public function list(Request $request)
    {
        $title = "Sub-Admin List";
        $store_email=Auth::guard('store')->user()->email;
        $store= DB::table('store')
    	         ->leftJoin('store_roles','store.store_role_id','=','store_roles.store_role_id')
    	 		 ->where('store.email',$store_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        
        $url_aws = "";

                
        $substore = DB::table('store')
                 ->where('store_role_id','!=',0)
                    ->get();
        $roles =DB::table('store_roles')
               ->get();
       
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/').'/';
        } 
            

        return view('store.sub.sub.index', compact('title', "store", "logo", "url_aws","substore","roles"));
    }

    
    public function Add(Request $request)
    {
        $title = "Add Sub Admin";
        $store_email=Auth::guard('store')->user()->email;

      $store= DB::table('store')
    	         ->leftJoin('store_roles','store.store_role_id','=','store_roles.store_role_id')
    	 		 ->where('store.email',$store_email)
    	 		 ->select('store.id as storeid','store.*')
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
       $substore = DB::table('store')
                 ->where('store_role_id','!=',0)
                    ->get();
        $roles =DB::table('store_roles')
               ->get();
        return view('store.sub.sub.add', compact("substore", "store_email", "logo", "store", "title","roles"));
    }
    
    public function AddNew(Request $request)
    {
      
        $name = $request->name;
        $password = Hash::make($request->password);
        $role_id = $request->role_id;
         $email = $request->email;
         $roles =DB::table('store_roles')
                ->where('store_role_id',$role_id)
               ->first();
        $role_name =$roles->role_name;      
        $store_id = $request->store_id;
       
       
     
        $this->validate(
            $request,
            [
                    
                    'name' => 'required',
                    'image' => 'required|mimes:jpeg,png,jpg|max:1024',
                    'password'=>'required',
                    'role_id'=>'required',
                    'email'=>'required'
                ],
            [
                    'name.required' => 'Enter name.',
                    'image.required' => 'Choose image.',
                     'password.required'=>'Enter Password',
                    'role_id.required'=>'select role',
                    'email.required'=>'Enter Email'
                ]
        );

         $chkstoremail = DB::table('store')
                      ->where('email', $email)
                      ->first();              
        
        if($chkstoremail){
             return redirect()->back()->withErrors(trans('This Email is Already Registered'));
        } 

        $date=date('Y-m-d');

        if ($request->hasFile('image')) {
            $category_image = $request->image;
            $fileName = $category_image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);
           

           if($this->storage_space != "same_server"){
                $category_image_name = $category_image->getClientOriginalName();
                $category_image = $request->file('image');
                $filePath = '/category/'.$category_image_name;
                Storage::disk($this->storage_space)->put($filePath, fopen($request->file('image'), 'r+'), 'public');
            }
            else{
           
            $category_image->move('images/category/'.$date.'/', $fileName);
            $filePath = '/images/category/'.$date.'/'.$fileName;
        
            }


        } else {
            $filePath = 'N/A';
            $category_image = 'N/A';
        }

        $insertCategory = DB::table('store')
                            ->insert([
                                'employee_name'=>$name,
                                'email'=>$email,
                                'password'=>$password,
                                'store_role_id'=>$role_id,
                                'store_photo'=>$filePath,
                                'role_name'=>$role_name,
                                'store_id'=>$store_id
                            ]);
        
        if ($insertCategory) {
            return redirect()->back()->withSuccess(trans('keywords.Added Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
        }
    }
    
    public function Edit(Request $request)
    {
        $id = $request->id;
        $title = "Edit Sub Amdin";
        $store_email=Auth::guard('store')->user()->email;;
    
    	  $store= DB::table('store')
    	         ->leftJoin('store_roles','store.store_role_id','=','store_roles.store_role_id')
    	 		 ->where('store.email',$store_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $substore = DB::table('store')
                 ->where('id',$id)
                  ->first();
                    
         $roles =DB::table('store_roles')
               ->get();
            
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/').'/';
        } 
           
        return view('store.sub.sub.edit', compact("substore", "store_email", "store", "logo", "title","url_aws","roles"));
    }

    public function Update(Request $request)
    {
        $id = $request->id;
         $name = $request->name;
       
        $role_id = $request->role_id;
         $email = $request->email;
         $roles =DB::table('store_roles')
                ->where('store_role_id',$role_id)
               ->first();
        $role_name =$roles->role_name;      
       
         $chkstoremail = DB::table('store')
                        ->where('id','!=', $id)
                      ->where('email', $email)
                      ->first();              
        
        if($chkstoremail){
             return redirect()->back()->withErrors(trans('This Email is Already Registered'));
        } 

     
        $this->validate(
            $request,
            [
                    
                    'name' => 'required',
                    //'password'=>'required',
                    'role_id'=>'required',
                    'email'=>'required'
                ],
            [
                    'name.required' => 'Enter name.',
                    // 'password.required'=>'Enter Password',
                    'role_id.required'=>'select role',
                    'email.required'=>'Enter Email'
                ]
        );

        
 $date=date('Y-m-d');
        
 $getCategory = DB::table('store')
                    ->where('id', $id)
                    ->first();

       
       if($request->password != NULL){
           //$password =bcrypt($password1);
            $password = Hash::make($request->password);
       }else{
           $password =$getCategory->password;
       }

        $image = $getCategory->store_photo;

        if ($request->hasFile('image')) {
            $this->validate(
                $request,
                [
                    'cat_image' => 'required|mimes:jpeg,png,jpg|max:1024',
                ],
                [
                    'cat_image.required' => 'Choose category image.',
                ]
            );


            $category_image = $request->image;
            $category_image_name = $category_image->getClientOriginalName();
            $category_image = $request->file('cat_image');
           
               
             
           
            if($this->storage_space != "same_server"){
                 $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
                 $filePath = '/category/'.$category_image_name;
                Storage::disk($this->storage_space)->delete($url_aws.$getCategory->admin_image);
                Storage::disk($this->storage_space)->put($filePath, fopen($request->file('image'), 'r+'), 'public');
            }
            else {
            $fileName = $category_image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);
            $category_image->move('images/category/'.$date.'/', $fileName);
            $category_image_name = $category_image->getClientOriginalName();
            $filePath = '/images/category/'.$date.'/'.$fileName;
            }


        } else {
            $filePath = $image;
        }

        $insertCategory = DB::table('store')
                            ->where('id', $id)
                            ->update([
                                'employee_name'=>$name,
                                'email'=>$email,
                                'password'=>$password,
                                'store_role_id'=>$role_id,
                                'store_photo'=>$filePath,
                                'role_name'=>$role_name
                            ]);
        
        if ($insertCategory) {
            return redirect()->back()->withSuccess(trans('keywords.Updated Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Already Updated'));
        }
        
     
    }
    
    
    
    public function Delete(Request $request)
    {
        $id=$request->id;

        $delete=DB::table('store')->where('id', $id)->delete();
        if ($delete) {
         
            return redirect()->back()->withSuccess(trans('keywords.Deleted Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Nothing to Update'));
        }
    }
    
    
    
    
  
public function txt_mail()
{
    $cart_id="TAZO385d";
    $prod_name="AI Ain Berry Mix Grape Nectar 1Litre";
    $price2="55.35";
    $delivery_date="2022-06-08";
    $time_slot="07:00 am - 10:00 am";
    $user_email="maruti.kadam@evonix.co";
    $user_name="Maruti";
$this->orderplacedMail($cart_id,$prod_name,$price2,$delivery_date,$time_slot,$user_email,$user_name); 
}  
    
    
    
public function insert_server()
{
        $apiURL = 'https://delivery.evonix.in/admin/api/update_data';
        $postInput = [
            'id' =>1,
            'dboy_id' =>11,
        ];
  
        $headers = [
            'X-header' => 'value'
        ];
  
        $response = Http::withHeaders($headers)->post($apiURL, $postInput);
  
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
     
        dd($responseBody);
}



function newcode()
{
     $user_data=DB::table('users')
    ->select('*')
    ->where('id','=','424')
    ->get();
    
    if(count($user_data) == 1)
    {
     
        $order_list = DB::table('orders')
        ->select('*')
        ->where('user_id','=','424')
        ->orderBy('order_id','asc')
        ->first(); 
        
        $total_amt=$order_list->total_products_mrp - $order_list->coupon_discount;
        $total_delivery=$order_list->total_delivery;
        $cart_id=$order_list->cart_id;
        $user_id=$order_list->user_id;
        
        if($total_amt >= 100 && $total_delivery >= 4)
        {
            
             
            if($total_amt > 250)
            {
            $total_amt_dis = 50;
            } else
            {
            $total_amt_dis = round($total_amt * 20 / 100,2); 
            }
            
            $datetoday=date('Y-m-d');
            $subscriptionorder = DB::table('subscription_order')
            ->select('*')
            ->where('cart_id','=',$cart_id)
            ->where('order_status','!=','Pause')
            ->orderBy('delivery_date','desc')
            ->first();
            
            $delivery_date=$subscriptionorder->delivery_date;
            $order_status=$subscriptionorder->order_status;

            if($delivery_date  == $datetoday &&  $order_status == 'Completed')
            {
                $user_datas=DB::table('users')
                ->select('*')
                ->where('id','=',$user_id)
                ->first();
                $wallet_amt=$user_datas->wallet + $total_amt_dis;
                $update_wallet = DB::table('users')
                ->where('id', $user_id)
                ->update([
                'wallet'=>$wallet_amt
                ]);
                 
            }
        
            
        }
     
    }
    
        
    
    
}
    
    
    
    
    
    
    
    
    
    
    
}
