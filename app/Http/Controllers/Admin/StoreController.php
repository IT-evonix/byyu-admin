<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use App\Models\Admin;
use Auth;
use Hash;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Client;

class StoreController extends Controller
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
    public function storeclist(Request $request)
    {
         $title = "Home";
          $admin_email=Auth::guard('admin')->user()->email;
    	$admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
    	 $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
       $per_page = $request->per_page;
       
               $query = DB::table('store');



        // echo $request->input('search_vendorname');exit;
        // Parse and apply search filters
        if ($request->filled('search_vendorname')) {
            $query->where('store_name', 'like', '%' . $request->input('search_vendorname') . '%');
        }

        if ($request->filled('search_city')) {
            $query->where('city', 'like', '%' . $request->input('search_city') . '%');
        }

        if ($request->filled('search_email')) {
            $query->where('email', 'like', '%' . $request->input('search_email') . '%');
        }

        if ($request->filled('search_phone')) {
            $query->where('phone_number', 'like', '%' . $request->input('search_phone') . '%');
        }

        if(!empty($per_page)){
            $city = $query->where('admin_approval', 1)->paginate($per_page);
        }else{
            $city = $query->where('admin_approval', 1)->paginate(10);
        }

        // Export functionality
        if ($request->Export == "Export All") {
            $query2 = DB::table('store');
            $cityExport = $query2->get();

            // Generate CSV content
            $contents = "SR.NO,VENDOR NAME,CITY,MOBILE,EMAIL\n";
            $i=1;

            foreach ($cityExport as $store) {
                $contents .= $i . ",";
                $contents .= $store->store_name . ",";
                $contents .= $store->city . ",";
                $contents .= $store->phone_number . ",";
                $contents .= $store->email . "\n";
                $i++;
            }

            $contents = strip_tags($contents);
            header("Content-Disposition: attachment; filename=VendorListReport" . date('d-m-Y') . ".csv");
            print $contents;
            exit; // Terminate script after exporting
        }

        if ($this->storage_space != "same_server") {
            $url_aws = rtrim(Storage::disk($this->storage_space)->url('/'), "/");
        } else {
            $url_aws = url('/') . '/';
        }


        return view('admin.store.storeclist', compact('title','city','admin','logo','url_aws','per_page'));


    }
    public function store(Request $request)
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
        $title = "Home";
        $admin_email=Auth::guard('admin')->user()->email;
    	$admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();

        $city = DB::table('city')
                ->get();
        $time_slots = DB::table('tbl_time_slots')
                ->select("id","time_slots")
                ->get();
        $map1 = DB::table('map_api')
             ->first();
         $map = $map1->map_api_key;
         $mapset = DB::table('map_settings')
                ->first();
        $mapbox = DB::table('mapbox')
                ->first();
        $id = DB::table('id_types')
             ->get();
    
        $countries = DB::table('tbl_country')
             ->get();              
        return view('admin.store.storeadd', compact('title','city','admin','logo','map','mapset','mapbox','id','time_slots','country_code','countries'));


    }
    public function storeadd(Request $request)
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
    
        $title = "Home";

        $all = $request->all();
                            // echo "<pre>";print_r($all);exit;

        $daysOfWeek = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
        $timeSlots = $request->input('time_slots');




        $store_name = $request->store_name;
        $emp_name = $request->emp_name;
        $number = $request->number;
       /* $city = $request->city;
		if($city != NULL || $city != 0){
         $citydet=DB::table('city')
                ->where('city_name',$city)
                ->first();
        $city_id=$citydet->city_id;
        }else{
         return redirect()->back()->withErrors('Please select any city');
        }*/

        $email = $request->email;
        $id_name = $request->id_name;
        $id_img = $request->id_img;
        $id_numb = $request->id_numb;
        $range = $request->range;
        $password = Hash::make($request->password);
        /*$orders_per_slot = $request->orders;*/
        $detailed_address = $request->detailed_address;
        $country_code = $request->country_code;
        $country = $request->country;
        $city = $request->city;
        $address = $request->address;
        $share =$request->share;
        $discount = str_replace("%",'', $share);
        $addres = str_replace(" ", "+", $address);
        $address1 = str_replace("-", "+", $addres);
        $start_time = $request->start_time;
        $end_time = $request->end_time;
        $interval = $request->interval;
        $date=date('d-m-Y');
        $checkmap = DB::table('map_api')
                  ->first();
         $mapset= DB::table('map_settings')
                ->first();






        $this->validate(
            $request,
                [

                    'store_name'=>'required',
                    'emp_name'=>'required',
                    'number'=>'required',
                   /* 'range'=>'required',*/
                    'address'=>'required',
                   /* 'start_time'=>'required',
                    'end_time'=>'required',*/
                   /* 'interval'=>'required',*/
                    'email'=>'required',
                    'password'=>'required',
                    // 'image'=>'required|mimes:jpeg,png,jpg|max:1000',
                  /*  'orders'=>'required',*/
                    'id_name'=>'required',
                    'id_numb'=>'required',
                    'id_img'=>'required|mimes:jpeg,png,jpg|max:1000',
                ],
                [

                    'store_name.required'=>'Store Name Required',
                    'emp_name.required'=>'Employee Name Required',
                    'number.required'=>'Phone Number Required',
                   /* 'range.required'=>'Enter delivery range',*/
                    /* 'start_time.required'=>'Enter Start time',
                    'end_time.required'=>'Enter End time',*/
                   /* 'interval.required'=>'Enter Timeslot Interval',*/
                    'address.required'=>'Enter store address',
                    'email.required'=>'E-mail Address Required',
                    'password.required'=>'Password Required',
                    // 'image.required'=>'Image Required',
                 /*   'orders.required'=>'Enter Orders Per Slot',*/
                     'id_name.required'=>'Select ID',
                    'id_numb.required'=>'Insert ID number',
                    'id_img.required'=>'Insert ID Photo'

                ]
        );
        $chkstorphon = DB::table('store')
                      ->where('phone_number', $number)
                      ->first();
         $chkstoremail = DB::table('store')
                      ->where('email', $email)
                      ->first();

         if($chkstorphon && $chkstoremail){
             return redirect()->back()->withErrors(trans('keywords.This Phone Number and Email Are Already Registered With Another Store'));
        }

        if($chkstorphon){
             return redirect()->back()->withErrors(trans('keywords.This Phone Number is Already Registered With Another Store'));
        }
        if($chkstoremail){
             return redirect()->back()->withErrors(trans('keywords.This Email is Already Registered With Another Store'));
        }

        // if($mapset->mapbox == 0 && $mapset->google_map == 1){
        // $response =json_decode(file_get_contents("https://maps.googleapis.com/maps/api/geocode/json?address=".urlencode($address1)."&key=".$checkmap->map_api_key));
        // if(!empty($response)){
        //  $lat = @$response->results[0]->geometry->location->lat;
        //  $lng = @$response->results[0]->geometry->location->lng;
        // }else
        // {
        //     $lat = ;
        //     $lng = @$request->lng;
        // }
        // }
        // else{
           $lat = "";
           $lng = "";
        //}

          if($request->hasFile('image')){
              $image = $request->image;
            $fileName = $image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);


           if($this->storage_space != "same_server"){
                $image_name = $image->getClientOriginalName();
                $image = $request->file('image');
                $filePath = '/store/'.$image_name;
                Storage::disk($this->storage_space)->put($filePath, fopen($request->file('image'), 'r+'), 'public');
            }
            else{

           $image->move('images/store/'.$date.'/', $fileName);
            $filePath = '/images/store/'.$date.'/'.$fileName;

            }
        }
        else{
            $filePath = 'N/A';
        }


        if($request->hasFile('id_img')){
              $id_img = $request->id_img;
            $fileName11 = $id_img->getClientOriginalName();
            $fileName11 = str_replace(" ", "-", $fileName11);


           if($this->storage_space != "same_server"){
                $image_name = $id_img->getClientOriginalName();
                $id_img = $request->file('id_image');
                $filePath11 = '/store/'.$image_name;
                Storage::disk($this->storage_space)->put($filePath11, fopen($request->file('id_image'), 'r+'), 'public');
            }
            else{

            $id_img->move('images/store/'.$date.'/', $fileName11);
            $filePath11 = '/images/store/'.$date.'/'.$fileName11;

            }
        }
        else{
            $filePath11 = 'N/A';
        }



    	$insert = DB::table('store')
                    ->insertgetid([
                        'store_name'=>$store_name,
                        'employee_name'=>$emp_name,
                        'phone_number'=>$number,
                      /*  'city'=>$city,*/
                       /* 'city_id'=>$city_id,*/
                        'email'=>$email,
                        /*'del_range'=> $range,*/
                        'password'=>$password,
                        'address'=>$address,
                        'detailed_address'=>$detailed_address,
                        'country'=>$country,
                        'country_code'=>$country_code,
                        'city'=>$city,
                        /*'store_opening_time'=>$start_time,*/
                        /*'store_closing_time'=>$end_time,*/
                        /*'time_interval'=>$interval,*/
                        'lat'=>$lat,
                        'lng'=>$lng,
                        'admin_share'=>$share,
                        'store_photo'=>$filePath,
                       /* 'orders'=>$orders_per_slot,*/
                        'id_type'=>$id_name,
                        'id_number'=>$id_numb,
                        'id_photo'=>$filePath11,

                        ]);

      if($insert){

          $society=DB::table('society')
                //  ->where('city_id',$city_id)
                  ->get();

          foreach($society as $s){
              $ser_area=DB::table('service_area')
                       ->insert(['store_id'=>$insert,
                       'society_name'=>$s->society_name,
                       'society_id'=>$s->society_id,
                       'delivery_charge'=>0,
                       'added_by'=>0
                        //'city_id'=>$city_id
                    ]);
          }


        $document_name=$request->name;
        $document_file=$request->file;
        for($i=0;$i<count($_FILES["file"]["tmp_name"]);$i++) {

        $file_name=$_FILES["file"]["name"][$i];
        $file_tmp=$_FILES["file"]["tmp_name"][$i];
        $ext=pathinfo($file_name,PATHINFO_EXTENSION);

        $filename=basename($file_name,$ext);
        $newFileName=$filename.time().".".$ext;
        move_uploaded_file($file_tmp=$_FILES["file"]["tmp_name"][$i],"uploads/vendor_document/".$newFileName);

        $store_documents=DB::table('store_document')
        ->insert([
        'store_id'=>$insert,
        'document_name'=>$document_name[$i],
        'document_image'=>$newFileName,
        'added_on'=>date('Y-m-d H:i:s')
        ]);

        foreach ($timeSlots as $index => $timeSlot) {
            // Get the day from the $daysOfWeek array using the index
            $day = $daysOfWeek[$index];

            // Iterate over the time slots for the current day
            foreach ($timeSlot as $slot) {
                // Insert into the vendor_timeslots table using query builder
                DB::table('vendor_timeslots')->insert([
                    'store_id' => $insert, // Assuming store_id is 1
                    'day' => $day,
                    'time_slot' => $slot,
                    'created_at'=>date('Y-m-d H:i:s')

                ]);
            }
        }
        }


        return redirect()->back()->withSuccess(trans('keywords.Added Successfully'));
      }else{
         return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
      }

    }

    public function storedit(Request $request)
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
        
        $title = "Edit Store";
        $admin_email=Auth::guard('admin')->user()->email;
    	$admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $store_id = $request->store_id;

        $city = DB::table('city')
                    ->get();

         $id = DB::table('id_types')
             ->get();
       $map1 = DB::table('map_api')
             ->first();
         $map = $map1->map_api_key;
        $store = DB::table('store')
                ->where('id',$store_id)
                ->first();
         $mapset = DB::table('map_settings')
                ->first();
        $mapbox = DB::table('mapbox')
                ->first();


         $store_document = DB::table('store_document')
                ->where('store_id',$store_id)
                ->get();

        $time_slots = DB::table('tbl_time_slots')
                ->select("id","time_slots")
                ->get();
        
        $countries = DB::table('tbl_country')
             ->get();  

         if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }
        else{
            $url_aws=url('/').'/';
        }

        return view('admin.store.storeedit', compact('title','id','city','store','admin','logo','map','mapset','mapbox','url_aws','store_document','time_slots','country_code','countries'));

    }

    public function storeupdate(Request $request)
    {



        $title = "Update store";
        $store_id = $request->store_id;

        $share =$request->share;
        $store_name = $request->store_name;
        $emp_name = $request->emp_name;
        $number = $request->number;
         $id_name = $request->id_name;
        $id_img = $request->id_img;
        $id_numb = $request->id_numb;

        $range = $request->range;
        /*$orders_per_slot = $request->orders;*/
        $email = $request->email;
        //$password = Hash::make($request->password);
        $detailed_address = $request->detailed_address;
        $country_code = $request->country_code;
        $country = $request->country;
        $city = $request->city;
        $address = $request->address;
        $addres = str_replace(" ", "+", $address);
        $address1 = str_replace("-", "+", $addres);
        $start_time = $request->start_time;
        $end_time = $request->end_time;
        $interval = $request->interval;
        $date=date('d-m-Y');
        $this->validate(
            $request,
                [

                    'store_name'=>'required',
                    'emp_name'=>'required',
                    'number'=>'required',
                    /*'range'=>'required',*/
                    'address'=>'required',
                    /*'start_time'=>'required',
                    'end_time'=>'required',
                    'interval'=>'required',*/
                    'email'=>'required',
                   // 'password'=>'required',
                    /*'orders'=>'required',*/
                    'id_name'=>'required',
                    'id_numb'=>'required'
                ],
                [

                    'store_name.required'=>'Store Name Required',
                    'emp_name.required'=>'Employee Name Required',
                    'number.required'=>'Phone Number Required',
                   /* 'range.required'=>'Enter delivery range',*/
                    /* 'start_time.required'=>'Enter Start time',
                    'end_time.required'=>'Enter End time',
                    'interval.required'=>'Enter Timeslot Interval',*/
                    'address.required'=>'Enter store address',
                    'email.required'=>'E-mail Address Required',
                   // 'password.required'=>'Password Required',
                     /*'orders.required'=>'Enter Orders Per Slot',*/
                      'id_name.required'=>'Select ID',
                    'id_numb.required'=>'Insert ID number'

                ]
        );
         $checkmap = DB::table('map_api')
                  ->first();
         $mapset= DB::table('map_settings')
                ->first();
         $chkstorphon = DB::table('store')
                      ->where('phone_number', $number)
                      ->where('id', '!=', $store_id)
                      ->first();
         $chkstoremail = DB::table('store')
                      ->where('email', $email)
                      ->where('id', '!=', $store_id)
                      ->first();

/*   if($chkstorphon){
             return redirect()->back()->withErrors(trans('keywords.This Phone Number is Already Registered With Another Store'));
        }
        if($chkstoremail){
             return redirect()->back()->withErrors(trans('keywords.This Email is Already Registered With Another Store'));
        } */

        if($mapset->mapbox == 0 && $mapset->google_map == 1){
        $response = json_decode(file_get_contents("https://maps.googleapis.com/maps/api/geocode/json?address=".urlencode($address1)."&key=".$checkmap->map_api_key));

         $lat = @$response->results[0]->geometry->location->lat;
         $lng = @$response->results[0]->geometry->location->lng;
        }
        else{
            $lat = $request->lat;
            $lng = $request->lng;
        }

         $getstore = DB::table('store')
                        ->where('id', $store_id)
                        ->first();

        $image = $getstore->store_photo;

        if($request->password != NULL){
           //$password =bcrypt($password1);
            $password = Hash::make($request->password);
       }else{
           $password =$getstore->password;
       }
        if($request->hasFile('image')){
              $this->validate(
            $request,
                [
                    'image' => 'required|mimes:jpeg,png,jpg|max:1000',
                ],
                [
                    'image.required' => 'Choose Store image.',
                ]
              );
            if(file_exists($image)){
                unlink($image);
            }
             $image = $request->image;
            $fileName = $image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);


           if($this->storage_space != "same_server"){
                $image_name = $image->getClientOriginalName();
                $image = $request->file('image');
                $filePath = '/store/'.$image_name;
                Storage::disk($this->storage_space)->put($filePath, fopen($request->file('image'), 'r+'), 'public');
            }
            else{

           $image->move('images/store/'.$date.'/', $fileName);
            $filePath = '/images/store/'.$date.'/'.$fileName;

            }
        }
        else{
            $filePath = $image;
        }


         if($request->hasFile('id_img')){
              $this->validate(
            $request,
                [
                    'id_img' => 'required|mimes:jpeg,png,jpg|max:1000',
                ],
                [
                    'id_img.required' => 'Choose ID image.',
                ]
              );
              $id_img = $request->id_img;
            $fileName11 = $id_img->getClientOriginalName();
            $fileName11 = str_replace(" ", "-", $fileName11);


           if($this->storage_space != "same_server"){
                $image_name = $id_img->getClientOriginalName();
                $id_img = $request->file('id_image');
                $filePath11 = '/store/'.$image_name;
                Storage::disk($this->storage_space)->put($filePath11, fopen($request->file('id_image'), 'r+'), 'public');
            }
            else{

           $id_img->move('images/store/'.$date.'/', $fileName11);
            $filePath11 = '/images/store/'.$date.'/'.$fileName11;

            }
        }
        else{
            $filePath11 = $getstore->id_photo;
        }

    	 $insert = DB::table('store')
    	            ->where('id',$store_id)
                    ->update([
                        'store_name'=>$store_name,
                        'employee_name'=>$emp_name,
                        'phone_number'=>$number,
                        'email'=>$email,
                        /*'del_range'=>$range,*/
                        'password'=>$password,
                         /*'store_opening_time'=>$start_time,*/
                        /*'store_closing_time'=>$end_time,*/
                        /*'time_interval'=>$interval,*/
                        'address'=>$address,
                        'detailed_address'=>$detailed_address,
                        'country'=>$country,
                        'country_code'=>$country_code,
                        'city'=>$city,
                        'lat'=>$lat,
                        'lng'=>$lng,
                        'admin_share'=>$share,
                        'store_photo'=>$filePath,
                         /*'orders'=>$orders_per_slot,*/
                          'id_type'=>$id_name,
                        'id_number'=>$id_numb,
                        'id_photo'=>$filePath11,
                        ]);

                $store = DB::table('store')
                ->where('id',$store_id)
                ->first();
                $rowsDeleted = DB::table('vendor_timeslots')
                ->where('store_id', $store_id)
                ->delete();
                $daysOfWeek = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
                $timeSlots = $request->time_slots;

                // if ($rowsDeleted > 0) {

                foreach ($timeSlots as $index => $timeSlot) {
                    // Get the day from the $daysOfWeek array using the index
                    $day = $daysOfWeek[$index];

                    // Iterate over the time slots for the current day
                    foreach ($timeSlot as $slot) {
                        // Update or create a record in the vendor_timeslots table
                        DB::table('vendor_timeslots')->updateOrInsert(
                            [
                                'store_id' => $store_id, // Assuming store_id is 1
                                'day' => $day,
                                'time_slot' => $slot,
                                'updated_at' => date('Y-m-d H:i:s')

                            ]

                        );
                    }
                }
            //}






        $document_name=$request->name;
        $document_file=$request->file;
        $document_id=$request->document_id;

        for($i=0;$i<count($document_name);$i++) {


        if($document_id[$i] == 'new_row'){
        $file_name=$_FILES["file"]["name"][$i];
        $file_tmp=$_FILES["file"]["tmp_name"][$i];
        $ext=pathinfo($file_name,PATHINFO_EXTENSION);

        $filename=basename($file_name,$ext);
        $newFileName=$filename.time().".".$ext;
        move_uploaded_file($file_tmp=$_FILES["file"]["tmp_name"][$i],"uploads/vendor_document/".$newFileName);

        $store_documents=DB::table('store_document')
        ->insert([
        'store_id'=>$store_id,
        'document_name'=>$document_name[$i],
        'document_image'=>$newFileName,
        'added_on'=>date('Y-m-d H:i:s')
        ]);
        }else
        {

        if($request->hasFile('file')){
        $file_name=$_FILES["file"]["name"][$i];
        $file_tmp=$_FILES["file"]["tmp_name"][$i];
        $ext=pathinfo($file_name,PATHINFO_EXTENSION);

        $filename=basename($file_name,$ext);
        $newFileName=$filename.time().".".$ext;
        move_uploaded_file($file_tmp=$_FILES["file"]["tmp_name"][$i],"uploads/vendor_document/".$newFileName);

        $store_documents = DB::table('store_document')
        ->where('id',$document_id[$i])
        ->update([
        'document_image'=>$newFileName,
        ]);

        }



        $store_documents = DB::table('store_document')
        ->where('id',$document_id[$i])
        ->update([
        'document_name'=>$document_name[$i],
        'added_on'=>date('Y-m-d H:i:s')
        ]);


        }

        }



     return redirect()->back()->withSuccess(trans('keywords.Updated Successfully'));
    }

    public function storedelete(Request $request)
    {

                    $store_id=$request->store_id;

                	$delete=DB::table('store')->where('id',$store_id)->delete();
                    if($delete)
                    {
                    DB::table('store_products')->where('store_id',$store_id)->delete();
                     DB::table('orders')->where('store_id',$store_id)->delete();
                     DB::table('store_orders')->where('store_id',$store_id)->delete();
                     DB::table('store_notification')->where('store_id',$store_id)->delete();
                     DB::table('vendor_timeslots')->where('store_id',$store_id)->delete();

                    return redirect()->back()->withSuccess(trans('keywords.Deleted Successfully'));

                    }
                    else
                    {
                       return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
                    }
    }
}
