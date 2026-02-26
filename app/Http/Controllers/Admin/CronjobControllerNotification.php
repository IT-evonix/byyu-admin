<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use Carbon\Carbon;

class CronjobControllerNotification extends Controller
 {
    
    
     public function notification_remove_before_months(Request $request)
     {
        $first_date="2023-01-01";
        $second_date=date("y-m-d",strtotime("-30 day"));
        
        $deletenotification=DB::table('user_notification')
        ->whereBetween('created_at', [$first_date, $second_date])
        ->delete();

     }
     
     function delete_notification()
     {
        $notification_user=DB::table('user_notification')
        ->select(DB::raw('count(noti_id) as total'),'user_id','noti_title')
        ->groupBy('user_id','noti_title')
        ->having('total', '>', 1)
        ->get();
        foreach($notification_user as $notificationuser){
           
           
            $notification_userss=DB::table('user_notification')
            ->select('user_id')
            ->where('user_id',$notificationuser->user_id)
            ->where('noti_title',$notificationuser->noti_title)
            ->get();
            
        $limit_delete=count($notification_userss)-1;
        $deletenotification=DB::table('user_notification')
        ->where('user_id',$notificationuser->user_id)
        ->where('noti_title',$notificationuser->noti_title) 
        ->take($limit_delete)
        ->delete();
        // echo "<br>";
        // echo $notificationuser->user_id." - ".count($notification_userss)."-".$notificationuser->noti_title;
        // die();
            
            
            
        }
     }
     
     
 }     