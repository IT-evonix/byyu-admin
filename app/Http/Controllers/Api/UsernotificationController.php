<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Carbon\Carbon;

class UsernotificationController extends Controller
{
//   public function notificationlist(Request $request)
//     {  
//         $user = $request->user_id;
//         $notifybys = DB::table('user_notification')
//                 ->where('user_id',$user)
//                 ->orderBy('noti_id','DESC')
//                 ->paginate(10);
             
//              $notifyby = array();
        
//          if(count($notifybys)>0){
//               foreach($notifybys as $notifybyss){   
                
//                 if(!empty($notifybyss->image) && $notifybyss->image != NULL && $notifybyss->image != 'N/A')
//                 {
//                 $image=$notifybyss->image;    
//                 }else
//                 {
//                   $image= "/images/icon.png"; 
//                 }
                   
//               $notifyby[] =array(
//                   "noti_id"=>$notifybyss->noti_id,
//                   "user_id"=>$notifybyss->user_id,
//                   "noti_title"=>$notifybyss->noti_title,
//                   "image"=>$image,
//                   "noti_message"=>$notifybyss->noti_message,
//                   "read_by_user"=>$notifybyss->read_by_user,
//                   "order_id"=>isset($notifybyss->order_id) && $notifybyss->order_id !== null ? $notifybyss->order_id : '',
//                   "created_at"=>$notifybyss->created_at
//                   );
                  
                  
//               }
//             $message = array('status'=>'1', 'message'=>'Notification List', 'data'=>$notifyby);
//             return $message;
//             }
//         else{
//             $message = array('status'=>'0', 'message'=>'Not Found', 'data'=>[]);
//             return $message;
//         }
//     }
 public function notificationlist(Request $request)
    {  
        $user = $request->user_id;
        $notifybys = DB::table('user_notification as un')
                // user_notification.order_id stores group_cart_id; join on orders.group_cart_id
                ->leftJoin('orders as o', 'un.order_id', '=', 'o.group_cart_id')
                ->select(
                    'un.noti_id',
                    'un.user_id',
                    'un.noti_title',
                    'un.image',
                    'un.noti_message',
                    'un.read_by_user',
                    'un.order_id',
                    DB::raw('GROUP_CONCAT(DISTINCT o.cart_id) as cart_ids'),
                    'un.created_at'
                )
                ->where('un.user_id',$user)
                ->groupBy(
                    'un.noti_id',
                    'un.user_id',
                    'un.noti_title',
                    'un.image',
                    'un.noti_message',
                    'un.read_by_user',
                    'un.order_id',
                    'un.created_at'
                )
                ->orderBy('un.noti_id','DESC')
                ->paginate(10);
             
        $notifyby = array();
        
         if(count($notifybys->items()) > 0){
               foreach($notifybys as $notifybyss){   
                
                if(!empty($notifybyss->image) && $notifybyss->image != NULL && $notifybyss->image != 'N/A')
                {
                $image=$notifybyss->image;    
                }else
                {
                  $image= "/images/icon.png"; 
                }
                   
              $cartIds = [];
              if (!empty($notifybyss->cart_ids)) {
                  $cartIds = explode(',', $notifybyss->cart_ids);
              }

              $notifyby[] =array(
                  "noti_id"=>$notifybyss->noti_id,
                  "user_id"=>$notifybyss->user_id,
                  "noti_title"=>$notifybyss->noti_title,
                  "image"=>$image,
                  "noti_message"=>$notifybyss->noti_message,
                  "read_by_user"=>$notifybyss->read_by_user,
                  "order_id"=>isset($notifybyss->order_id) && $notifybyss->order_id !== null ? $notifybyss->order_id : '',
                  // all cart_ids for this group_cart_id (order_id)
                  "cart_ids"=>$cartIds,
                  "created_at"=>$notifybyss->created_at
                   );
                  
                  
              }
            $message = array('status'=>'1', 'message'=>'Notification List', 'data'=>$notifyby);
            return $message;
            }
        else{
            $message = array('status'=>'0', 'message'=>'Not Found', 'data'=>[]);
            return $message;    
        }
    }
    
    public function read_by_user(Request $request)
    {  
        $noti_id = $request->noti_id;
        $notifyby = DB::table('user_notification')
                ->where('noti_id',$noti_id)
                ->update(['read_by_user'=> 1]);
                
         if($notifyby){
            $message = array('status'=>'1', 'message'=>'Read by user');
            return $message;
            }
        else{
            $message = array('status'=>'0', 'message'=>'Not Found', 'data'=>[]);
            return $message;
        }
    }
    
     public function mark_all_as_read(Request $request)
    {  
        $user_id = $request->user_id;
        $notifyby = DB::table('user_notification')
                ->where('user_id',$user_id)
                ->update(['read_by_user'=> 1]);
                
         if($notifyby){
            $message = array('status'=>'1', 'message'=>'Marked All as Read');
            return $message;
            }
        else{
            $message = array('status'=>'0', 'message'=>'Not Found', 'data'=>[]);
            return $message;
        }
    }
    
    
     public function delete_all(Request $request)
    {  
        $user_id = $request->user_id;
        $notifyby = DB::table('user_notification')
                ->where('user_id',$user_id)
                ->delete();
                
         if($notifyby){
            $message = array('status'=>'1', 'message'=>'All Notifications are Deleted');
            return $message;
            }
        else{
            $message = array('status'=>'0', 'message'=>'Not Found', 'data'=>[]);
            return $message;
        }
    }
}
