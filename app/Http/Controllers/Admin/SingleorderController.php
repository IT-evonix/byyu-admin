<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use Carbon\carbon;
use Auth;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Client;

class SingleorderController extends Controller

{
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


    public function updatesingleorder(Request $request)
    {
            // echo "<pre>";print_r($request->all());exit;

              $this->validate($request, [
                'order_id' => 'required',
                'select_date' => 'required|date',
                'timeslots' => 'required',
                'receiver_name' => 'required',
                'sender_name' => 'required',
                'receiver_phone' => 'required',
                'sender_phone' => 'required',
                'address' => 'required',
                'product' => 'required',
                'sender_email' => 'required|email',
                'qty' => 'required',
                // 'finalamount' => 'required|numeric',
            ], [
                'order_id.required' => 'Order ID is required.',
                'select_date.required' => 'Select date is required.',
                'select_date.date' => 'Select date must be a valid date.',
                'timeslots.required' => 'Time slots are required.',
                'receiver_name.required' => 'Receiver name is required.',
                'sender_name.required' => 'Sender name is required.',
                'receiver_phone.required' => 'Receiver phone number is required.',
                'sender_phone.required' => 'Sender phone number is required.',
                'address.required' => 'Address is required.',
                'product.required' => 'Product is required.',
                'sender_email.required' => 'Sender email is required.',
                'sender_email.email' => 'Sender email must be a valid email address.',
                'qty.required' => 'Quantity is required.',
            ]);

        $timeSlots = $request->input('timeslots');
        $timeSlotsString = implode(',', $timeSlots);

        $data = array_map(function($product, $qty, $price, $total, $message,$discount,$timeSlots) use ($request){
            return [
                'order_id' => $request->order_id,
                'product' => $product,
                'qty' => $qty,
                'price' => $price,
                'total' => $total,
                'message' => $message,
                'discount'=>$discount,
                'time_slot' => $timeSlots, // Add time_slot field with $timeSlotsString value

            ];
        },$request->input('product'),
        $request->input('qty'),
        $request->input('price'),
        $request->input('total'),
        $request->input('message'),
        $request->input('discount'),
        $request->input('timeslots'),
      );


        // Update data in bb_order table
        $updated = DB::table('single_orders')
            ->where('order_id', $request->input('order_id'))
            ->update([

                'order_date' => $request->input('select_date'),
                'delivery_type' => $request->input('delivery_type'),
                'receiver_name' => $request->input('receiver_name'),
                'receiver_phone' => $request->input('receiver_phone'),
                'receiver_contrycode'=>$request->input('country_code'),
                'receiver_address' => $request->input('address'),
                'sender_name' => $request->input('sender_name'),
                'sender_phone' => $request->input('sender_phone'),
                'sender_countrycode' => $request->input('sender_countrycode'),
                'sender_email' => $request->input('sender_email'),
                'receiver_city' => $request->input('city_name'),
                'finalamount'=>$request->input('finalamount'),
                // 'payment_status'=>"Fully Paid"

            ]);

            // Delete existing product order details
            DB::table('single_product_order')->where('order_id', $request->input('order_id'))->delete();


            // Insert updated product order details
            foreach ($data as $row) {
                $store_id = DB::table('vendor_products')
                    ->where('product_id', $row['product'])
                    ->value('store_id');

                DB::table('single_product_order')->insert([
                    'order_id' => $row['order_id'],
                    'product_id' => $row['product'],
                    'store_id' => $store_id, // Insert store_id obtained from the query
                    'quantity' => $row['qty'],
                    'price' => $row['price'],
                    'total' => $row['total'],
                    'message' => $row['message'],
                    'discount' => $row['discount'],
                    'time_slot' => $row['time_slot'],
                ]);
            }

            return redirect()->route('single_orderlist')->withSuccess(trans('Updated Successfully'));


    }


    public function single_orderlist(Request $request)
    {
        $title = trans('keywords.All Single Orders');

        $admin_email = Auth::guard('admin')->user()->email;
        $admin = DB::table('admin')
                ->leftJoin('roles', 'admin.role_id', '=', 'roles.role_id')
                ->where('admin.email', $admin_email)
                ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();

        $timeslots=DB::table('tbl_time_slots')->get();
        $timeslotLookup = $timeslots->pluck('time_slots', 'id');

        // echo "<pre>";print_r($timeslotLookup);exit;


        $query = DB::table('single_orders');

        // Parse and apply search filters
        if ($request->filled('search__orderid')) {
            $query->where('order_id', $request->input('search__orderid'));
        }

        if ($request->filled('search_orderdate')) {
            $query->whereDate('order_date', $request->input('search_orderdate'));
        }

        if ($request->filled('search_receivername')) {
            $query->where('receiver_name', 'like', '%' . $request->input('search_receivername') . '%');
        }

        if ($request->filled('search_sendername')) {
            $query->where('sender_name', 'like', '%' . $request->input('search_sendername') . '%');
        }

        if ($request->filled('search_status')) {
            $statusValue = $this->getStatusValue($request->input('search_status'));
            $query->where('status', $statusValue);

        }
        if ($request->filled('search_reciverphone')) {
            $query->where('receiver_phone', 'like', '%' . $request->input('search_reciverphone') . '%');

        }
        $storeOrders = $query->orderBy('single_orders.created_at', 'desc')->paginate(10);
        if ($request->Export == "Export All") {
            $storeOrdersExport = $query->orderBy('single_orders.order_id', 'desc')->get();

            // Generate CSV content
            $contents = "ORDER ID,ORDER DATE,ORDER STATUS,PAYMENT STATUS\n";
            $i=1;

            // echo "<pre>";print_r($storeOrdersExport);exit;
            foreach ($storeOrdersExport as $order) {
                $status = null;

                $status = null;

if ($order->status == 1) {
    $status = 'Placed';
} elseif ($order->status == 2) {
    $status = 'Processing';
} elseif ($order->status == 3) {
    $status = 'Ready for pickup';
} elseif ($order->status == 4) {
    $status = 'Out for delivery';
} elseif ($order->status == 5) {
    $status = 'Completed';
} elseif ($order->status == 6) {
    $status = 'Canceled';
} elseif ($order->status == 7) {
    $status = 'Refund';
}
$payment_status=null;
if ($order->payment_status  == 1) {
    $payment_status = 'Pending';
} elseif ($order->payment_status == 2) {
    $payment_status = 'Partially Paid';
} elseif ($order->payment_status == 3) {
    $payment_status = 'Fully Paid';
}

                // echo $status;exit;
                $contents .= $i . ",";
                $contents .= $order->order_id . ",";
                $contents .= $order->order_date . ",";
                // $contents .= $order->company_name . ",";
                // $contents .= $order->contact_name . ",";
                $contents .=$status . ",";
                $contents .= $payment_status. "\n";
                $i++;

            }

            $contents = strip_tags($contents);
            header("Content-Disposition: attachment; filename=B2BOrdersReport" . date('d-m-Y') . ".csv");
            print $contents;
        }



        $bb_orders = $query->orderBy('id', 'desc')->get();

        $bb_orders_with_details = [];

        foreach ($bb_orders as $bb_order) {
            // Fetch product details for each order
            $product_details = DB::table('single_product_order')
                                ->where('order_id', $bb_order->order_id)
                                ->select('*') // Select all columns except order_id
                                ->get();

            // Convert product details collection to array
            $product_details_array = $product_details->toArray();

            // Add store_name to product details array
            foreach ($product_details_array as &$detail) {
                // Fetch store_name based on store_id
                $store = DB::table('store')
                         ->where('id', $detail->store_id)
                         ->first();

                // Add store_name to product details array if store exists
                if ($store) {
                    $detail->store_name = $store->store_name;
                } else {
                    $detail->store_name = null; // Or any default value
                }

                // Remove order_id from each product detail
                unset($detail->order_id);
            }

            $bb_order->product_details = $product_details_array;

            $bb_orders_with_details[] = $bb_order;
        }

        // Now $bb_orders_with_details array contains all orders with associated product details
        if ($request->Export != "Export All") {
            return view('admin.singleorders.list', compact( 'title', 'admin', 'logo', 'bb_orders_with_details','timeslotLookup'));
        }

    }
    private function getPaymentStatusValue($dropdownValue)
{
    switch ($dropdownValue) {
        case 'Pending':
            return 1;
        case 'Partially Paid':
            return 2;
        case 'Fully Paid':
            return 3;
        default:
            return null;
    }
}


private function getStatusValue($dropdownValue)
{
    switch ($dropdownValue) {
        case 'Placed':
            return 1;
        case 'Processing':
            return 2;
        case 'Ready for pickup':
            return 3;
        case 'Out for delivery':
            return 4;
        case 'Completed':
            return 5;
        case 'Canceled':
            return 6;
        case 'Refund':
            return 7;
        default:
            return null;
    }
}
public function manualupdateorderstatus(Request $request) {
    $orderId = $request->input('orderId');
    $status = $request->input('orderstatus');

    $updated = DB::table('single_orders')
        ->where('order_id', $orderId)
        ->update([
            'status'=>$status
    ]);

    if ($updated) {
        return response()->json(['success' => true, 'message' => 'Order status updated successfully']);
    } else {
        return response()->json(['success' => false, 'message' => 'Failed to update Order status'], 404);
    }
}
public function updatePartiallyPaidValueorder(Request $request) {
    $orderId = $request->input('orderId');
    $partiallyPaidValue = $request->input('partiallyPaidValue');

    $updated = DB::table('single_orders')
        ->where('order_id', $orderId)
        ->update(
            ['partially_paid_value' => $partiallyPaidValue,
            'payment_status'=>2
    ]);

    if ($updated) {
        return response()->json(['success' => true, 'message' => 'Partially paid value updated successfully']);
    } else {
        return response()->json(['success' => false, 'message' => 'Failed to update partially paid value'], 404);
    }
}
public function singleorderdelete($order_id)
{
    DB::table('single_orders')->where('order_id', $order_id)->delete();

    DB::table('single_product_order')->where('order_id', $order_id)->delete();

    return redirect()->back()->with('success', 'Order deleted successfully');
}
public function manualupdatepaymentstatus(Request $request) {
    $orderId = $request->input('orderId');
    $paymentstatus = $request->input('paymentstatus');

    $updated = DB::table('single_orders')
        ->where('order_id', $orderId)
        ->update([
            'payment_status'=>$paymentstatus
    ]);

    if ($updated) {
        return response()->json(['success' => true, 'message' => 'Payment status updated successfully']);
    } else {
        return response()->json(['success' => false, 'message' => 'Failed to update Payment status'], 404);
    }
}

public function singleorderedit(Request $request,$order_id)
{
    $title = trans('keywords.All  B2B Orders');

    $admin_email=Auth::guard('admin')->user()->email;
    $admin= DB::table('admin')
    ->leftJoin('roles','admin.role_id','=','roles.role_id')
     ->where('admin.email',$admin_email)
       ->first();
    $logo = DB::table('tbl_web_setting')
    ->where('set_id', '1')
    ->first();
    // $Products = DB::table('product')
    // ->get();
     //product start
     $Products = DB::table('product')
     ->orderBy('product_name')
     ->select('*')
     ->get();
     foreach ($Products as $product) {
         // Fetch product variants for the current product ID
         $variants = DB::table('product_varient')
             ->where('product_id', $product->product_id)
             ->select('quantity', 'unit')
             ->get();
             if ($variants->count() > 0) {

                 $variantNames = $variants->map(function ($variant) {
                     // Check if quantity and unit are not empty or null
                     if (!empty($variant->quantity) || !empty($variant->unit)) {
                         return $variant->quantity . ' ' . $variant->unit;
                     } else {
                         return '';
                     }

                 })->filter()->implode(', ');




             // Update product name with concatenated variant names
             $product->product_name .= ' (' . $variantNames . ')';
         }
         }

     //product end
    $time_slots = DB::table('tbl_time_slots')
    ->select("id","time_slots")
    ->get();
    $order = DB::table('single_orders')->where('order_id', $order_id)->first();
    $bborderproductdetails= DB::table('single_product_order')->where('order_id', $order_id)->get();
    //  echo "<pre>";print_r($order);exit;
    return view('admin.singleorders.edit',compact('logo','admin','title','Products','time_slots','order','order_id','bborderproductdetails'));
}

    public function addsingleorder(Request $request)
    {
        $ipAddress = $request->ip();
        
        $client = new Client();
        $response = $client->get("http://ip-api.com/json/{$ipAddress}");
        if($response->getStatusCode() == 200){
          $data_ss = json_decode($response->getBody());
        //   print_r($data_ss);exit;
          $country_code = $data_ss->countryCode;
        }else{
          $country_code="";   
        }
        
        $title = "Banner List";
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
                if($this->storage_space != "same_server"){
                    $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
                 }
        $date = Carbon::now();
        $day = $date->day;
        $month = $date->month;
        $year = substr($date->year, -2); // Get the last two digits of the year
        $dayString = str_pad($day, 2, '0', STR_PAD_LEFT);
        $randomChar = chr(rand(65, 90)); // Random uppercase letter (ASCII)
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < 2; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }

        $latestOrder = DB::table('single_orders')->latest('id')->first();
        if ($latestOrder) {
            $lastSequentialNumber = intval(substr($latestOrder->order_id, -3));

            $sequentialNumber = $lastSequentialNumber + 1;

            $sequentialNumberPadded = str_pad($sequentialNumber, 3, '0', STR_PAD_LEFT);

            $order_id = $randomString . $dayString . $year . $randomChar . $sequentialNumberPadded;
        } else {
            $sequentialNumberPadded = '001';
            $order_id = $randomString . $dayString . $year . $randomChar . $sequentialNumberPadded;
        }
        $Products = DB::table('product')
        ->orderBy('product_name')
        ->select('*')
        ->get();
            foreach ($Products as $product) {
                // Fetch product variants for the current product ID
                $variants = DB::table('product_varient')
                    ->where('product_id', $product->product_id)
                    ->select('quantity', 'unit')
                    ->get();
                    if ($variants->count() > 0) {

                        $variantNames = $variants->map(function ($variant) {
                            // Check if quantity and unit are not empty or null
                            if (!empty($variant->quantity) || !empty($variant->unit)) {
                                return $variant->quantity . ' ' . $variant->unit;
                            } else {
                                return '';
                            }

                        })->filter()->implode(', ');




                    // Update product name with concatenated variant names
                    $product->product_name .= ' (' . $variantNames . ')';
                }
                }

                return view('admin.singleorders.create', compact('title', "admin", "logo","order_id","Products","country_code"));

    }
public function storesingleorder(Request $request)
    {

        $this->validate($request, [
            'order_id' => 'required',
            'select_date' => 'required|date',
            'timeslots' => 'required',
            'receiver_name' => 'required',
            'sender_name' => 'required',
            'receiver_phone' => 'required',
            'sender_phone' => 'required',
            'address' => 'required',
            'product' => 'required',
            'sender_email' => 'required|email',
            'qty' => 'required',
            // 'finalamount' => 'required|numeric',
        ], [
            'order_id.required' => 'Order ID is required.',
            'select_date.required' => 'Select date is required.',
            'select_date.date' => 'Select date must be a valid date.',
            'timeslots.required' => 'Time slots are required.',
            'receiver_name.required' => 'Receiver name is required.',
            'sender_name.required' => 'Sender name is required.',
            'receiver_phone.required' => 'Receiver phone number is required.',
            'sender_phone.required' => 'Sender phone number is required.',
            'address.required' => 'Address is required.',
            'product.required' => 'Product is required.',
            'sender_email.required' => 'Sender email is required.',
            'sender_email.email' => 'Sender email must be a valid email address.',
            'qty.required' => 'Quantity is required.',
        ]);

        $timeSlots = $request->input('timeslots');
        $timeSlotsString = implode(',', $timeSlots);
        $new=$request->all();

        $data = array_map(function($product, $qty, $price, $total, $message,$discount,$timeSlots) use ($request){
            return [
                'order_id' => $request->order_id,
                'product' => $product,
                'qty' => $qty,
                'price' => $price,
                'total' => $total,
                'message' => $message,
                'discount'=>$discount,
                'time_slot' => $timeSlots, // Add time_slot field with $timeSlotsString value

            ];
        },$request->input('product'),
        $request->input('qty'),
        $request->input('price'),
        $request->input('total'),
        $request->input('message'),
        $request->input('discount'),
        $request->input('timeslots'),
      );


      $insertedId = DB::table('single_orders')->insert([
        'order_id' => $request->input('order_id'),
        'order_date' => $request->input('select_date'),
        'delivery_type' => $request->input('delivery_type'),
        'receiver_name' => $request->input('receiver_name'),
        'receiver_phone' => $request->input('receiver_phone'),
        'receiver_contrycode'=>$request->input('country_code'),
        'receiver_address' => $request->input('address'),

        'sender_name' => $request->input('sender_name'),
        'sender_phone' => $request->input('sender_phone'),
        'sender_countrycode' => $request->input('sender_countrycode'),
        'sender_email' => $request->input('sender_email'),

        'receiver_city' => $request->input('city_name'),
        'finalamount'=>$request->input('finalamount'),
        'status'=>1,
        'payment_status'=>"fully paid"

      ]);
    //  echo "<pre>";print_r($data);exit;

    if ($insertedId) {
        // Insert data into bb_product_order table
        foreach ($data as $row) {
            $store_id = DB::table('vendor_products')
            ->where('product_id', $row['product'])
            ->value('store_id');

            DB::table('single_product_order')->insert([
                'order_id' => $row['order_id'],
                'product_id' => $row['product'],
                'store_id' => $store_id, // Insert store_id obtained from the query
                'quantity' => $row['qty'],
                'price' => $row['price'],
                'total' => $row['total'],
                'message' => $row['message'],
                'discount' => $row['discount'],
                'time_slot' => $row['time_slot'],

            ]);
        }

        return redirect()->route('single_orderlist')->withSuccess(trans('Added Successfully'));

       } else {
       return redirect()->route('single_orderlist')->withErrors(trans('Something Wents Wrong'));

      }
    }


}
