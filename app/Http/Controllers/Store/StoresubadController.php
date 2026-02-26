<?php

namespace App\Http\Controllers\Store;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use DB;
use Session;
use Hash;
use Carbon\Carbon;
use App\Models\Admin;
use Auth;

class StoresubadController extends Controller
{
    public function sub(Request $request)
        {
         
          $store_email=Auth::guard('store')->user()->email;
          
    	 $store= DB::table('store')
    	         ->leftJoin('store_roles','store.store_role_id','=','store_roles.store_role_id')
    	 		 ->where('store.email',$store_email)
    	 		   ->first();
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
       
         
          $sub = DB::table('store_roles')
                ->paginate(40);
         // dd($sub);             
    	    
        return view('store.sub.index',compact("store_email","sub","store","logo"));
    }
        
    
    public function add(Request $request)
        {
          
          $store_email=Auth::guard('store')->user()->email;
    	 $store= DB::table('store')
    	         ->leftJoin('store_roles','store.store_role_id','=','store_roles.store_role_id')
    	 		 ->where('store.email',$store_email)
    	 		   ->first();
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
          
          
       
        return view('store.sub.add',compact("store_email","store","logo"));
    }
    
  
    public function addnew(Request $request)
        {
         $name=$request->name;
          $dashboard= $request->dashboard;
         $tax=$request->tax;
         $id=$request->id_mgmt;
         $membership= $request->membership;
         $reports= $request->reports;
         $notification=$request->notification;
         $users = $request->users;
         $category = $request->category;
         $product = $request->product;
         $area = $request->area;
         $store=$request->store;
         $orders= $request->orders;
         $payout = $request->payout;
         $rewards=$request->rewards;
         $delivery_boy=$request->delivery_boy;
         $pages=$request->pages;
         $feedback=$request->feedback;
         $callback=$request->callback;
         $settings=$request->settings;
         $reason=$request->reason;
         $coupon=$request->coupon;
         $banner=$request->banner;
         $product_banner=$request->product_banner;
         $product_request=$request->product_request;
         $created_at = Carbon::now();
       
        

       

        if($coupon=="")
        {
            $coupon=0;
        }
        if($banner=="")
        {
            $banner=0;
        }  
        if($product_banner=="")
        {
            $product_banner=0;
        }
        if($product_request=="")
        {
            $product_request=0;
        }
        if($reason=="")
        {
            $reason=0;
        }

        if($dashboard=="")
        {
            $dashboard=0;
        }

        if($tax=="")
        {
            $tax=0;
        }

        if($id=="")
        {
            $id=0;
        }

        if($category=="")
        {
            $category=0;
        }

        if($membership=="")
        {
            $membership=0;
        }

        if($reports=="")
        {
            $reports=0;
        }

        if($notification=="")
        {
            $notification=0;
        }

        if($users=="")
        {
            $users=0;
        }

        if($product=="")
        {
            $product=0;
        }

        if($area=="")
        {
            $area=0;
        }
        
        if($store=="")
        {
            $store=0;
        }

        if($orders=="")
        {
            $orders=0;
        }

        if($payout=="")
        {
            $payout=0;
        }

        if($delivery_boy=="")
        {
            $delivery_boy=0;
        }

        if($rewards=="")
        {
            $rewards=0;
        }

        if($pages=="")
        {
            $pages=0;
        }

        if($feedback=="")
        {
            $feedback=0;
        }

        if($callback=="")
        {
            $callback=0;
        }


        if($settings=="")
        {
            $settings=0;
        }

        
   

        $this->validate(
            $request,
                [
                    
                    'name'=>'required',
                    
            
                ],
                [
                    
                    'name.required'=>'Role Name Required',
                ]
        );
        
         $store_email=Auth::guard('store')->user()->email;
    // 	 $store= DB::table('store')
    // 	 		   ->where('email',$store_email)
    // 	 		   ->first();
    // 	 $storeid = $store->id;
    $storeid = 7;
     
    	 //dd($storeid);
                    $insert = DB::table('store_roles')
                    ->insertGetId(['role_name'=>$name,
                       'dashboard'=>$dashboard,
                       'tax'=>$tax,
    	               'category'=>$category,
    	               'id'=>$id,
    	               'membership'=>$membership,
    	               'reports'=>$reports,
    	               'notification'=>$notification,
    	               'users'=>$users,
    	               'product'=>$product,
                       'area'=>$area,
                       'store'=>$store,
                       'orders'=>$orders,
                       'payout'=>$payout,
                       'rewards'=>$rewards,
                       'delivery_boy'=>$delivery_boy,
                       'pages'=>$pages,
                       'feedback'=>$feedback,
                       'callback'=>$callback,
                       'notification'=>$notification,
                       'settings'=>$settings,
                       'reason'=>$reason,
                       'coupon'=>$coupon,
                       'banner'=>$banner,
                       'product_banner'=>$product_banner,
                       'product_request'=>$product_request,
                       'store_id'=>$storeid
                       ]);
                    
                  
                    
     
        //return redirect()->back()->withSuccess('Added Successfully');
        return redirect()->route('storerolelist')->withSuccess('Added Successfully');

    }
    
    public function edit(Request $request)
        {
     
            $id=$request->id;
            
      $store_email=Auth::guard('store')->user()->email;
 
 	   $store= DB::table('store')
     ->leftJoin('store_roles','store.store_role_id','=','store_roles.store_role_id')
 	 ->where('store.email',$store_email)
 	   ->first();
    	 $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();        
    	  $sub= DB::table('store_roles')
    	 		     ->where('store_role_id',$id)
    	 		     ->first();
    
    	 		              
        return view('store.sub.edit',compact("sub","id","store","store_email","logo"));
    }
    
    public function update(Request $request)
        {
           $id = $request->id;  
           $sub= DB::table('store_roles')
                ->where('store_role_id',$id)
                ->first();
         $name=$request->name;
          $dashboard= $request->dashboard;
         $tax=$request->tax;
         $id_mgmt=$request->id_mgmt;
        // dd($id);
         $membership= $request->membership;
         $reports= $request->reports;
         $notification=$request->notification;
         $users = $request->users;
         $category = $request->category;
         $product = $request->product;
         $area = $request->area;
         $store=$request->store;
         $orders= $request->orders;
         $payout = $request->payout;
         $rewards=$request->rewards;
         $delivery_boy=$request->delivery_boy;
         $pages=$request->pages;
         $feedback=$request->feedback;
         $callback=$request->callback;
         $settings=$request->settings;
         $reason=$request->reason;
         $created_at = Carbon::now();
          $coupon=$request->coupon;
         $banner=$request->banner;
         $product_banner=$request->product_banner;
         $product_request=$request->product_request;
       
        
         if($coupon=="")
        {
            $coupon=0;
        }
        if($banner=="")
        {
            $banner=0;
        } 
        if($product_banner=="")
        {
            $product_banner=0;
        }
        if($product_request=="")
        {
            $product_request=0;
        }
       

        if($reason=="")
        {
            $reason=0;
        }

        if($dashboard=="")
        {
            $dashboard=0;
        }

        if($tax=="")
        {
            $tax=0;
        }

        if($id_mgmt=="")
        {
            $id_mgmt=0;
        }

        if($category=="")
        {
            $category=0;
        }

        if($membership=="")
        {
            $membership=0;
        }

        if($reports=="")
        {
            $reports=0;
        }

        if($notification=="")
        {
            $notification=0;
        }

        if($users=="")
        {
            $users=0;
        }

        if($product=="")
        {
            $product=0;
        }

        if($area=="")
        {
            $area=0;
        }
        
        if($store=="")
        {
            $store=0;
        }

        if($orders=="")
        {
            $orders=0;
        }

        if($payout=="")
        {
            $payout=0;
        }

        if($delivery_boy=="")
        {
            $delivery_boy=0;
        }

        if($rewards=="")
        {
            $rewards=0;
        }

        if($pages=="")
        {
            $pages=0;
        }

        if($feedback=="")
        {
            $feedback=0;
        }

        if($callback=="")
        {
            $callback=0;
        }


        if($settings=="")
        {
            $settings=0;
        }

        
   

        $this->validate(
            $request,
                [
                    
                    'name'=>'required',
                    
            
                ],
                [
                    
                    'name.required'=>'Role Name Required',
                ]
        );
   

        $this->validate(
            $request,
                [
                    
                    'name'=>'required',
            
                ],
                [
                    
                    'name.required'=>'Role Name Required',
                ]
        );
        
    

                   
                    
                   
                    $insert = DB::table('store_roles')
                     ->where('store_role_id', $id)
                    ->update(['role_name'=>$name,
                       'dashboard'=>$dashboard,
                       'tax'=>$tax,
    	               'category'=>$category,
    	               'id'=>$id_mgmt,
    	               'membership'=>$membership,
    	               'reports'=>$reports,
    	               'notification'=>$notification,
    	               'users'=>$users,
    	               'product'=>$product,
                       'area'=>$area,
                       'store'=>$store,
                       'orders'=>$orders,
                       'payout'=>$payout,
                       'rewards'=>$rewards,
                       'delivery_boy'=>$delivery_boy,
                       'pages'=>$pages,
                       'feedback'=>$feedback,
                       'callback'=>$callback,
                       'notification'=>$notification,
                       'settings'=>$settings,
                       'reason'=>$reason,
                        'coupon'=>$coupon,
                       'banner'=>$banner,
                       'product_banner'=>$product_banner,
                       'product_request'=>$product_request
                       ]);
                       
                       
         //return redirect()->back()->withErrors('Updated Successfully');   
         return redirect()->route('storerolelist')->withSuccess('Updated Successfully');
                    
    }
    

    
   
    public function delete(Request $request)
    {
        
        $id=$request->id;

    	$delete=DB::table('store_roles')->where('store_role_id',$id)->delete();
    	
    	
        if($delete)
        {
            $delete=DB::table('store_roles')->where('store_role_id',$id)->delete();
    
        return redirect()->back()->withErrors('delete successfully');

        }
        else
        {
           return redirect()->back()->withErrors('unsuccessfull delete'); 
        }

    }



}