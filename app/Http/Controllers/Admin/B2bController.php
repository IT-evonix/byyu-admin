<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use Carbon\carbon;
use App\Models\Banner;
use Auth;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Client;


class B2bController extends Controller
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
    public function allstoreorders(Request $request)
    {
        $title = trans('keywords.All  P2P Orders');

        $admin_email = Auth::guard('admin')->user()->email;
        $admin = DB::table('admin')
                ->leftJoin('roles', 'admin.role_id', '=', 'roles.role_id')
                ->where('admin.email', $admin_email)
                ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();

        $query = DB::table('bb_order');
        
        $per_page = $request->per_page;

        // Parse and apply search filters
        if ($request->filled('search__orderid')) {
            $query->where('order_id', $request->input('search__orderid'));
        }

        if ($request->filled('search_orderdate')) {
            $query->whereDate('order_date', $request->input('search_orderdate'));
        }

        if ($request->filled('search_companyname')) {
            $query->where('company_name', 'like', '%' . $request->input('search_companyname') . '%');
        }

        if ($request->filled('search_contactname')) {
            $query->where('contact_name', 'like', '%' . $request->input('search_contactname') . '%');
        }

        if ($request->filled('search_status')) {
            $statusValue = $this->getStatusValue($request->input('search_status'));
            $query->where('status', $statusValue);

        }
        if ($request->filled('search_paymentstatus')) {
            $paymentstatusValue = $this->getPaymentStatusValue($request->input('search_paymentstatus'));
            $query->where('payment_status', $paymentstatusValue);

        }
        $storeOrders = $query->orderBy('bb_order.order_datetime', 'desc')->paginate(150);
        if ($request->Export == "Export All") {
            $storeOrdersExport = $query->orderBy('bb_order.order_id', 'desc')->get();

            // Generate CSV content
            $contents = "ORDER ID,ORDER DATE,COMPANY NAME,CONTACT NAME,ORDER STATUS,PAYMENT STATUS\n";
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
                $contents .= $order->company_name . ",";
                $contents .= $order->contact_name . ",";
                $contents .=$status . ",";
                $contents .= $payment_status. "\n";
                $i++;

            }

            $contents = strip_tags($contents);
            header("Content-Disposition: attachment; filename=B2BOrdersReport" . date('d-m-Y') . ".csv");
            print $contents;
        }



        $bb_orders = $query->orderBy('id', 'desc')->get();
        if(!empty($per_page)){
            $bb_orders = $query->paginate($per_page);
        }else{
            $bb_orders = $query->paginate(500);
        }

        $bb_orders_with_details = [];

        foreach ($bb_orders as $bb_order) {
            // Fetch product details for each order
            $product_details = DB::table('bb_product_order')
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

            // Add product details array to the current order object
            $bb_order->product_details = $product_details_array;

            // Add the modified $bb_order object to the new array
            $bb_orders_with_details[] = $bb_order;
        }
        // echo "<pre>";print_r($bb_orders_with_details);exit;

        // Now $bb_orders_with_details array contains all orders with associated product details
        if ($request->Export != "Export All") {
            return view('admin.b2borders.list', compact( 'title', 'admin', 'logo', 'bb_orders_with_details','per_page'));
        }

        // return view('admin.b2borders.list', compact('logo', 'admin', 'title', 'bb_orders_with_details'));
    }

public function addstoreorder(Request $request)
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
    
    $title = trans('keywords.All  P2P Orders');

    $admin_email=Auth::guard('admin')->user()->email;
    $admin= DB::table('admin')
    ->leftJoin('roles','admin.role_id','=','roles.role_id')
     ->where('admin.email',$admin_email)
       ->first();
    $logo = DB::table('tbl_web_setting')
    ->where('set_id', '1')
    ->first();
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
    // $Products = DB::table('product')
    // ->get();
    $time_slots = DB::table('tbl_time_slots')
    ->select("id","time_slots")
    ->get();
      // Get current date and year
      $date = Carbon::now();
      $day = $date->day;
      $month = $date->month;
      $year = substr($date->year, -2); // Get the last two digits of the year

      // Convert the day to a two-digit string
      $dayString = str_pad($day, 2, '0', STR_PAD_LEFT);

      // Generate a random character
      $randomChar = chr(rand(65, 90)); // Random uppercase letter (ASCII)

      // Get the latest sequential number from the 'bb_order' table or start from 1 if none exists
    //   $latestID = DB::table('bb_order')->max('order_id');
    //   $sequentialNumber = $latestID ? intval(substr($latestID, -3)) + 1 : 1;
    //   $sequentialNumber = str_pad($sequentialNumber, 3, '0', STR_PAD_LEFT); // Ensure 3 digits

    //   // Construct the final ID
    //   $order_id = 'BB' . $dayString . $year . $randomChar . $sequentialNumber;
    // Get the latest order ID from the database
$latestOrder = DB::table('bb_order')->latest('id')->first();

// If there are existing orders
if ($latestOrder) {
    // Extract the last 3 digits from the existing order ID
    $lastSequentialNumber = intval(substr($latestOrder->order_id, -3));

    // Increment the sequential number
    $sequentialNumber = $lastSequentialNumber + 1;

    // Pad the sequential number to ensure it's always 3 digits long
    $sequentialNumberPadded = str_pad($sequentialNumber, 3, '0', STR_PAD_LEFT);

    // Construct the final order ID
    $order_id = 'BB' . $dayString . $year . $randomChar . $sequentialNumberPadded;
} else {
    // If there are no existing orders, start from 1
    $sequentialNumberPadded = '001';
    $order_id = 'BB' . $dayString . $year . $randomChar . $sequentialNumberPadded;
}



    return view('admin.b2borders.add',compact('logo','admin','title','Products','time_slots','order_id','country_code'));
}

public function get_products()
{
    $products = DB::table('product')
    ->orderBy('product_name')
    ->select('*')
    ->get();
    foreach ($products as $product) {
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
    return response()->json(['products' => $products]);

}
public function get_product_details(Request $request)
{
    $ipAddress = $request->ip();
    $client = new Client();
    $response = $client->get("http://ip-api.com/json/{$ipAddress}");
    if($response->getStatusCode() == 200){
        $data_ss = json_decode($response->getBody());
        $timezone = $data_ss->timezone;
        }else
        {
        $timezone="";   
        }
    
  
    $current_time = Carbon::now($timezone); // Get the current time



    $product_id = $request->input('product_id');
    $selectedDate = $request->input('selectedDate');
    $day = date('l', strtotime($selectedDate));

    $products = DB::table('product_varient')->where('product_id', $product_id)->get();
    $vendorProduct = DB::table('vendor_products')->where('product_id', $product_id)->first();
    $timeslotdataarr = [];
    $options = []; // Initialize options array

    $options[] = [
        'value' => '',
        'text' => 'Select a time slot', // You can customize this message
    ];

    if ($vendorProduct) {
        $timeslots = DB::table('vendor_timeslots')
            ->where('store_id', $vendorProduct->store_id)
            ->where('day', $day)
            ->get();

        foreach ($timeslots as $slot) {
            $timeslotdataarr[] = DB::table('tbl_time_slots')->where('id', $slot->time_slot)->first();
        }

        // If timeslots data is available
        if (!empty($timeslotdataarr)) {
            // Combine time slot data into a single array
            foreach ($timeslotdataarr as $row) {
                $time_slots_parts = explode(' - ', $row->time_slots);
                $start_time = \Carbon\Carbon::createFromFormat('h:i a', trim($time_slots_parts[0]), $timezone);

            if($selectedDate == date('Y-m-d')){
                if ($current_time->lt($start_time)) {
                    $options[] = [
                        'value' => $row->id,
                        'text' => $row->time_slots,
                    ];
                }
            }else{
                $options[] = [
                    'value' => $row->id,
                    'text' => $row->time_slots,
                ];

            }

            }
        }

        // Prepare response data
        $response_data = [
            'products' => $products,
            'options' => $options,
        ];

        return response()->json($response_data);
    }
}



public function bborderedit(Request $request,$order_id)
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
    
    $title = trans('keywords.All  P2P Orders');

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
    $order = DB::table('bb_order')->where('order_id', $order_id)->first();
    $bborderproductdetails= DB::table('bb_product_order')->where('order_id', $order_id)->get();
    //  echo "<pre>";print_r($bborderproductdetails);exit;
    return view('admin.b2borders.edit',compact('logo','admin','title','Products','time_slots','order','order_id','bborderproductdetails','country_code'));
}

public function bborderadd(Request $request)
{
    $this->validate($request, [
        'order_id' => 'required|string',
        'select_date' => 'required|date',
        // 'timeslots' => 'required|array',
        'companyname' => 'required|string',
        // 'tax_registration_no' => 'required',
        // 'trade_license_no' => 'required',
        // 'contact_name' => 'required|string',
        'contact_no' => 'required|string',
        'address' => 'required|string',
        'shipping_address' => 'required|string',
        'product' => 'required',
        'quantity_unit.*' => 'required|string',
        'qty.*' => 'required',
        'finalamount'=>'required',
    ]);

    $timeSlots = $request->input('timeslots');
    // $timeSlotsString = implode(',', $timeSlots);
    $new=$request->all();
    // echo "<pre>";print_r($new);exit;


    $data = array_map(function($product, $qty, $price, $total, $message,$discount) use ($request){
        return [
            'order_id' => $request->order_id,
            'product' => $product,
            'qty' => $qty,
            'price' => $price,
            'total' => $total,
            'message' => $message,
            'discount'=>$discount,
            // 'time_slot' => !empty($timeSlots)?$timeSlots:'', // Add time_slot field with $timeSlotsString value

        ];
    },
    $request->input('product'),
    $request->input('qty'),
    $request->input('price'),
    $request->input('total'),
    $request->input('message'),
    $request->input('discount'),
    // $request->input('timeslots'),
);

    // echo "<pre>";print_r($data);exit;



    $insertedId = DB::table('bb_order')->insert([
        'order_id' => $request->input('order_id'),
        'order_date' => $request->input('select_date'),
        'company_name' => $request->input('companyname'),
        'tax_registration_no' => !empty($request->input('tax_registration_no'))?$request->input('tax_registration_no'):'',
        'trade_license_no' => !empty($request->input('trade_license_no'))?$request->input('trade_license_no'):'',
        'contact_name' => !empty($request->input('contact_name'))?$request->input('contact_name'):'',
        'country_code' => $request->input('country_code'),
        'contact_number' => $request->input('contact_no'),
        'address' => $request->input('address'),
        'shipping_address' => $request->input('shipping_address'),
        'finalamount'=>$request->input('finalamount'),
        'status'=>1,
        'payment_status'=>1

    ]);

    if ($insertedId) {
        // Insert data into bb_product_order table
        foreach ($data as $row) {
            $store_id = DB::table('vendor_products')
            ->where('product_id', $row['product'])
            ->value('store_id');

            DB::table('bb_product_order')->insert([
                'order_id' => $row['order_id'],
                'product_id' => $row['product'],
                'store_id' => $store_id, // Insert store_id obtained from the query
                'qty' => $row['qty'],
                'price' => $row['price'],
                'total' => $row['total'],
                'message' => $row['message'],
                'discount' => $row['discount'],
                // 'time_slot' => $row['time_slot'],

            ]);
        }

        // return redirect()->back()->withSuccess(trans('Added Successfully'));
        return redirect()->route('allstoreorders')->withSuccess(trans('Added Successfully'));

    } else {
        // Handle failure case here
        // return redirect()->back()->withErrors(trans('Something Wents Wrong'));
        return redirect()->route('allstoreorders')->withErrors(trans('Something Wents Wrong'));

    }
}
public function updatePartiallyPaidValue(Request $request) {
    $orderId = $request->input('orderId');
    $partiallyPaidValue = $request->input('partiallyPaidValue');

    $updated = DB::table('bb_order')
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


public function bborderdelete($order_id)
{
    // Delete record from bb_order table
    DB::table('bb_order')->where('order_id', $order_id)->delete();

    // Delete records from bb_product_order table where order_id matches
    DB::table('bb_product_order')->where('order_id', $order_id)->delete();

    // Redirect to some page after successful deletion
    return redirect()->back()->with('success', 'Order deleted successfully');
}

//   <form class="forms-sample" action="{{route('bborderupdate')}}" method="post" enctype="multipart/form-data">
public function bborderupdate(Request $request)
                {
                        //  echo "<pre>";print_r($request->all());exit;

                    $this->validate($request, [
                        'order_id' => 'required|string',
                        // 'timeslots' => 'required|array',
                        'companyname' => 'required|string',
                        // 'tax_registration_no' => 'required',
                        // 'trade_license_no' => 'required',
                        // 'contact_name' => 'required|string',
                        'contact_no' => 'required|string',
                        'address' => 'required|string',
                        'shipping_address' => 'required|string',
                        'product' => 'required',
                        'quantity_unit.*' => 'required|string',
                        'qty.*' => 'required',
                    ]);

                    $timeSlots = $request->input('timeslots');
                    // $timeSlotsString = implode(',', $timeSlots);

                    $data = array_map(function($product, $qty, $price, $total, $message,$discount) use ($request){
                        return [
                            'order_id' => $request->order_id,
                            'product' => $product,
                            'qty' => $qty,
                            'price' => $price,
                            'total' => $total,
                            'message' => $message,
                            'discount'=>$discount,
                            // 'time_slot' => !empty($timeSlots)?$timeSlots:'',
                        ];
                    },
                    $request->input('product'),
                    $request->input('qty'),
                    $request->input('price'),
                    $request->input('total'),
                    $request->input('message'),
                    $request->input('discount'),
                    // $request->input('timeslots'),



                );


                    // Update data in bb_order table
                    $updated = DB::table('bb_order')
                        ->where('order_id', $request->input('order_id'))
                        ->update([
                            'company_name' => $request->input('companyname'),
                            'tax_registration_no' => !empty($request->input('tax_registration_no'))?$request->input('tax_registration_no'):'',
                            'trade_license_no' => !empty($request->input('trade_license_no'))?$request->input('trade_license_no'):'',
                            'contact_name' => !empty($request->input('contact_name'))?$request->input('contact_name'):'',
                            'country_code' => $request->input('country_code'),
                            'contact_number' => $request->input('contact_no'),
                            'address' => $request->input('address'),
                            'finalamount'=>$request->input('finalamount'),
                            'shipping_address' => $request->input('shipping_address'),
                            'invoice_date' => $request->input('invoice_date')
                        ]);

                        // Delete existing product order details
                        DB::table('bb_product_order')->where('order_id', $request->input('order_id'))->delete();


                        // Insert updated product order details
                        foreach ($data as $row) {
                            $store_id = DB::table('vendor_products')
                                ->where('product_id', $row['product'])
                                ->value('store_id');

                            DB::table('bb_product_order')->insert([
                                'order_id' => $row['order_id'],
                                'product_id' => $row['product'],
                                'store_id' => $store_id, // Insert store_id obtained from the query
                                'qty' => $row['qty'],
                                'price' => $row['price'],
                                'total' => $row['total'],
                                'message' => $row['message'],
                                'discount' => $row['discount'],
                                // 'time_slot' => $row['time_slot'],
                            ]);
                        }

                        return redirect()->route('allstoreorders')->withSuccess(trans('Updated Successfully'));


                }
 public function updateorderstatus(Request $request) {
                    $orderId = $request->input('orderId');
                    $status = $request->input('orderstatus');

                    $updated = DB::table('bb_order')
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

public function updatepaymentstatus(Request $request) {
                    $orderId = $request->input('orderId');
                    $paymentstatus = $request->input('paymentstatus');

                    $updated = DB::table('bb_order')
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


}
