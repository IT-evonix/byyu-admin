<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use App\Models\Admin;
use App\Models\Storeproducts;
use Auth;
use Illuminate\Support\Facades\Storage;


class ProductController extends Controller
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
    public function list(Request $request)
    {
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
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $categories = DB::table('categories')
                ->where('status', '1')
                ->where('level', '1')
                // ->where('parent',0)
                ->select('cat_id','title')
                ->get();
                
        $per_page = $request->per_page;        
                // print_r($categories);
        //   $product = DB::table('product')
        //             ->join('categories','product.cat_id','=','categories.cat_id')
        //             ->where('product.approved', 1)
        //             ->orderBy('product_id', 'desc')
        //           ->paginate(20);
        
        $brands = DB::table('brands')
        ->where('parent', 0)
        ->get();
        
        $vendorList = DB::table('store')
        ->get();
        
        $product = DB::table('product')
        ->join('categories','product.cat_id','=','categories.cat_id')
        ->join('product_varient','product.product_id','=','product_varient.product_id')
        ->join('vendor_products','product.product_id','=','vendor_products.product_id')
        ->join('store','store.id','=','vendor_products.store_id')
        ->where('product.approved', 1);
                
                   
        if($request->search_productname  || $request->search_category || $request->search_barcode || $request->vendor_id){
            if($request->search_productname){
            $product=$product->where("product.product_name",'like','%'.$request->search_productname.'%');
            }
            
            if($request->search_category){ 
            $product=$product->where("product.cat_id",'=',$request->search_category);
            }
            
            if($request->search_barcode){ 
            $product=$product->where("product_varient.ean",'=',$request->search_barcode);
            }
            
            if($request->vendor_id){ 
            $product=$product->where("vendor_products.store_id",'=',$request->vendor_id);
            }
            
            $product=$product->groupBy('product_varient.product_id'); 
            $product=$product->orderBy('product.product_id', 'desc')
            ->paginate(150);

        }else{
            $product=$product->groupBy('product_varient.product_id');
            // $product=$product->orderBy('product.product_id', 'desc')
            // ->paginate(20);
            
            if(!empty($per_page)){
            $product=$product->orderBy('product.product_id', 'desc')
            ->paginate($per_page);
            }else{
            $product=$product->orderBy('product.product_id', 'desc')
            ->paginate(10);
            
            }
        }
                   
                   
            
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        }
        
        
        if($request->Export == "Export All"){
            
            $products = DB::table('product')
            ->join('categories','product.cat_id','=','categories.cat_id')
            ->join('product_varient','product.product_id','=','product_varient.product_id')
            ->join('vendor_products','product.product_id','=','vendor_products.product_id')
            ->join('store','store.id','=','vendor_products.store_id')
            ->where('product.approved', 1);
            
            if($request->search_productname){
            $products->where("product.product_name",'like','%'.$request->search_productname.'%');
            }
            
            if($request->search_category){ 
            $products->where("product.cat_id",'=',$request->search_category);
            }
            
            if($request->search_barcode){ 
            $products->where("product.ean",'=',$request->search_barcode);
            }
            
            if($request->vendor_id){ 
            $products->where("vendor_products.store_id",'=',$request->vendor_id);
            }
            
            $products->groupBy('product_varient.product_id');
            $product=$products->orderBy('product.product_id', 'desc')
            ->get();

            
            $contents = "SR.NO,VENDOR NAME,PRODUCT NAME,BARCODE,PRODUCT ID,CATEGORY,TYPE,SELLING PRICE,DISCOUNTED PRICE,BUYING PRICE,STATUS \n";
            
            $i = 1;
            
            foreach($product as $key){
                
                $contents .= $i . ",";
                $contents .= str_replace(","," ",$key->store_name) . ",";
                $contents .= str_replace(","," ",$key->product_name) . ",";
                $contents .= $key->ean . ",";
                $contents .= $key->product_id . ",";
                $contents .= $key->title . ",";
                $contents .= $key->type . ",";
                $contents .= $key->base_mrp . ",";
                $contents .= $key->base_price . ",";
                $contents .= ($key->buying_price)? $key->buying_price . "," : "0" . ",";
                $contents .= ($key->hide) ? "hide"."\n" : "show" . "\n";
                $i++;
            }
            
            $contents = strip_tags($contents);
            header("Content-Disposition: attachment; filename=ExcelReport".date('d-m-Y').".csv");
            print $contents;
        }
        $getofferStatus = DB::table('product_offer_enable_disable')->first();
        if($request->Export != "Export All"){
            return view('admin.product.list', compact('categories','title', 'brands',"admin", "logo","product","url_aws","vendorList","per_page","getofferStatus"));
        }
    }

     public function AddProductmulti(Request $request)
    {
    
        $title = "Add Product";
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
           $cat = DB::table('categories')
                   ->select('parent')
                   ->get();

            $store = DB::table('store')
                    ->where('store_status',1)
                    ->orderBy('store_name', 'asc')
                     ->get();    

        if(count($cat)>0){           
        foreach($cat as $cats) {
            $a = $cats->parent;
           $aa[] = array($a); 
        }
        }
        else{
            $a = 0;
           $aa[] = array($a);
        }
        
        $category = DB::table('categories')
        ->where('parent', 0)
        ->whereIn('status', [2, 1])
        ->get();


        $timeslot = DB::table('tbl_time_slots')->get();


        $brands = DB::table('brands')
                    ->where('parent', 0)
                    ->get();
        $product_typ = DB::table('product_types')->get();
        
         
        $search_age = DB::table('tbl_search_age')
        ->select('*')
        ->where('is_delete','0')
        ->get();
        
        $search_gender = DB::table('tbl_search_gender')
        ->select('*')
        ->where('is_delete','0')
        ->get();
        
        $search_occasion = DB::table('tbl_search_occasion')
        ->select('*')
        ->where('is_delete','0')
        ->get();
        
        $search_relationship = DB::table('tbl_search_relationship')
        ->select('*')
        ->where('is_delete','0')
        ->get();
        
       
          $flavours = DB::table('flavours')
             ->where('status', 'active')
             ->select('*')
             ->get();
        
        $eventslist = DB::table('tbl_events')->where('status','!=',2)->get();
		
	
// 		$plantsFilter=DB::table('tbl_plant_filter')->select('*')->get();
// 		$packagingFilter=DB::table('tbl_packaging_filter')->select('*')->get();


$plantsFilter = DB::table('tbl_plant_filter')
    ->where('is_deleted', 1)
    ->get();

$packagingFilter = DB::table('tbl_packaging_filter')
    ->where('is_deleted', 1)
    ->get();

        
        return view('admin.product.addmultiple',compact("search_age","search_gender","search_occasion","search_relationship","category", "brands","admin_email","logo", "admin","title","product_typ","store","timeslot","eventslist","flavours","plantsFilter","packagingFilter"));
     }
	
	 public function AddNewProductmulti(Request $request)
    { 
		 $flag=0;
		  $field_value = $request->field_value;
        $character_limt = $request->character_limt;
        $field_type = $request->field_type;
        $time_slot_id = $request->timeslotss;
        

        //return $request->all();
        $store_id= $request->store_id;
        //dd($store_id);die();
        //$brand_id=$request->brand_id;
        $product_type_id=1;
        $category_id=$request->cat_id;
        $type =$request->type;
        $product_name = $request->product_name;
        $quantity = $request->quantity;
        $unit = $request->unit;
        $price = $request->price;
        $description = $request->description;
        $date=date('d-m-Y');
        $mrp = $request->mrp;
        $stock = $request->stock;     
        $ean = $request->ean;
        $images = $request->images;
        $thumbnail = $request->thumbnail;
        $date = $request->date;
        $delivery = $request->delivery;
        $product_rows_name = $request->product_rows_name;
        $field_limit1 = $request->field_limit1;
        $require1 = $request->require1;
        //$timeslot1 = $request->timeslot1;
        $character_limt1 = $request->character_limt1;
        $field_type1 = $request->field_type1;
        //$product_rows_name1 = $request->product_rows_name1;
        $prodcutsequence=$request->prodcutsequence;
        
        //echo $fieldValueCount = count($field_value);
                // $commaSeparatedValues = implode(',', $delivery);

        
        
        $product_filter=$request->product_filter;
        $product_filter1=$request->product_filter1;
        $product_filter2=$request->product_filter2;
        $product_filter3=$request->product_filter3;
        $varient=$request->varient; 
        $selectedFlavours = $request->input('flavours');
        
        $meta_title=$product_name; //$request->meta_title;
        $meta_description=substr(strip_tags($description),0,100);
        
        if (!empty($selectedFlavours) && is_array($selectedFlavours)) {
            $flavours = implode(',', $selectedFlavours);
        } else {
            $flavours=null;
        }  
        
         if (!empty($varient) && is_array($varient)) {
            $varients = implode(',', $varient);
        } else {
            $varients=null;
        }  
        
        
        $event_id= $request->event_id;
           
        $this->validate(
            $request,
                [
                    //'brand_id' => 'required',
                    //'cat_id'=>'required',
                    //'product_name' => 'required|alpha|alpha_dash|alpha_num',
                    //'product_image' => 'required|mimes:jpeg,png,jpg,webp|max:5000',
                    /*'images' => 'mimes:jpeg,png,jpg,webp|max:5000',*/
                    //'thumbnail' => 'required|mimes:jpeg,png,jpg|dimensions:width=1000,height=1000',
                    'quantity'=> 'required',
                    'product_image' => 'required|mimes:jpeg,png,jpg,svg,jfif,webp|max:1000|dimensions:width=600,height=600',
                    'thumbnail.*' => 'required|mimes:jpeg,png,jpg,svg,jfif,webp|max:1000|dimensions:width=600,height=600',
                    'price'=> 'required',
                    'mrp'=>'required',
                    //'tags' => 'required',
                    // 'ean'=>'required',
                    // 'type'=>'required'
                ],
                [
                    //'brand_id.required'=>'Select brand',
                    //'cat_id.required'=>'Select category',
                    'product_name.required' => 'Enter product name.',
                    'product_image.required' => 'Choose category image.',
                    'product_image.dimensions' => 'Main Image width and height should be 600 x 600',
                    'product_image.mimes' => 'Main image must be a file of type: jpeg,png,jpg,svg,jfif.',
                    'product_image.max' => 'Maximum main image size should not more than 1 mb',
                    'thumbnail.*.required' => 'Choose product image.',
                    'thumbnail.*.dimensions' => 'Image width and height should be 600 x 600',
                    'thumbnail.*.mimes' => 'The image must be a file of type: jpeg,png,jpg,svg,jfif.',
                    'thumbnail.*.max' => 'Maximum image size should not more than 1 mb',
                    'quantity.required' => 'Enter quantity.',
                  
                    'price.required' => 'Enter price.',
                    'mrp.required'=>'Enter MRP.',
                    //'tags.required'=> 'Enter Tags',
                    // 'ean.required'=>'Enter Ean Code',
                    // 'type.required'=>'Select Product Type'
                ]
        );

         $tags = explode(",", $request->tags);

        
          if ($request->hasFile('product_image')) {
           $product_image = $request->product_image;
            $fileName = $product_image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);
           

           if($this->storage_space != "same_server"){
                $product_image_name = $product_image->getClientOriginalName();
                $product_image = $request->file('product_image');
                $filePath = '/product/'.$product_image_name;
                Storage::disk($this->storage_space)->put($filePath, fopen($request->file('product_image'), 'r+'), 'public');
            }
            else{
           
            $date=date('d-m-Y');
            $product_image->move('images/product/'.$date.'/', $fileName);
            $filePath = '/images/product/'.$date.'/'.$fileName;
            
            
            $filenameS='images/product/'.$date.'/'.$fileName;
            $STORAGE_ZONE_NAME='product-image';
            $FILENAME_TO_UPLOAD=$filenameS;
            $ACCESS_KEY = '31c8ddd0-f05b-49e2-8f7900e29c04-30f1-42fd';
            $FILE_PATH =$filenameS;  // Full path to your local file
            $url = "https://storage.bunnycdn.com/{$STORAGE_ZONE_NAME}/{$FILENAME_TO_UPLOAD}";
            $ch = curl_init();
            $options = array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_PUT => true,
            CURLOPT_INFILE => fopen($FILE_PATH, 'r'),
            CURLOPT_INFILESIZE => filesize($FILE_PATH),
            CURLOPT_HTTPHEADER => array(
            "AccessKey: {$ACCESS_KEY}",
            'Content-Type: application/octet-stream'
            )
            );
            curl_setopt_array($ch, $options);
            $response = curl_exec($ch);
        
            }
        } else {
            $filePath = 'images/';
            $filePath = 'N/A';
        }

        //thumbnail img
        
        if ($request->hasFile('thumbnail')) {
           $thumbnail = $request->thumbnail;
            $tfileName = $thumbnail->getClientOriginalName();
            $tfileName = str_replace(" ", "-", $tfileName);
           

           if($this->storage_space != "same_server"){
                $thumbnail_name = $thumbnail->getClientOriginalName();
                $thumbnail = $request->file('thumbnail');
                $tfilePath = '/product/thumbnail/'.$thumbnail_name;
                Storage::disk($this->storage_space)->put($tfilePath, fopen($request->file('thumbnail'), 'r+'), 'public');
            }
            else{
           $date=date('d-m-Y');
           $thumbnail->move('images/product/thumbnail/'.$date.'/', $tfileName);
            $tfilePath = '/images/product/thumbnail/'.$date.'/'.$tfileName;
        
            }
        } else {
            $tfilePath = 'images/';
            $tfilePath = 'N/A';
        }
		 

        
		 foreach($category_id as $cat_id)
		 {
			 $insertproduct = DB::table('product')
                            ->insertGetId([
                                //'brand_id'=>$brand_id,
                                'cat_id'=>$cat_id,
                                'product_name'=>$product_name,
                                'product_image'=>$filePath,
                                'product_bunny_image'=>$filePath,
                                'thumbnail'=>$tfilePath,
                                'delivery' =>$delivery,
                                'id'=>$product_type_id,   
                                'varient'=>$varients,
                                'flavour'=>$flavours,
                                'meta_title'=>$meta_title,
                                'meta_description'=>$meta_description,
                                'delivery_charges'=>0,
                                'flavour_name'=>$request->flavour_name,
								'packaging_id'=>$request->Packaging_name,
								'plant_id'=>$request->plant_name,
								'prodcutsequence'=>$prodcutsequence,
                            ]);
			 
						 if(!empty($event_id)){      
							  for($ei=0;$ei<count($event_id);$ei++)
							   {
								 $insert_product= DB::table('tbl_event_product')
								->insertGetId([
								'event_id'=>$event_id[$ei],    
								'product_id'=>$insertproduct,
								'added_by'=>1,
								'added_on'=>date('Y-m-d H:i:s')]);  
							   }
				  		}
			 			if($insertproduct)
						{
							$main_image = DB::table('product_images')
							->insert([
								'product_id'=>$insertproduct,
								'image'=>$filePath,
								'bunny_image'=>$filePath,
								'type'=>1       
							]);
							
							$product_varient_ids = DB::table('product_varient')
							->insertGetId([
								'product_id'=>$insertproduct,
								'quantity'=>$quantity,
								'varient_image'=>'N/A',
								'unit'=>$unit,
								'ean'=>$ean,
								'base_price'=>$price,
								'base_mrp'=>$mrp,
								'buying_price'=>$request->buying_price,
								'description'=>$description,
								'id'=>$product_type_id,

							]);
							
							$vendor = DB::table('vendor_products')
							->insertGetId([
								'product_id'=>$insertproduct,
								'varient_id'=>$product_varient_ids,
								'store_id'=>$store_id,
								'is_active'=>1
							 ]);  
                 
                 
            
							$vendor = DB::table('store_products')
							->insertGetId([
							'varient_id'=>$product_varient_ids,
							'store_id'=>1,
							'stock'=>1000,
							'mrp'=>$mrp,
							'price'=>$price,
							'min_ord_qty'=>1,
							'max_ord_qty'=>100,
							'is_active'=>1,
							]);     
							
							      $fieldValueCount = count($field_value);
      $characterLimitCount = count($character_limt);
      $fieldTypeCount = count($field_type);
      
      for ($j = 0; $j < $characterLimitCount; $j++) {
          
            $prod_details = DB::table('product_details')
            ->insertGetId([
                'product_id' => $insertproduct,
                // 'field_limit' => $field_limit[$j],
                // 'require' => $require[$j],
                'field_value' => $field_value[$j], 
                'character_limt' => $character_limt[$j],
                'field_type' => $field_type[$j],
            ]);
       }

/*end*/


            $prod_row = DB::table('product_rows')
                ->insertGetId([
                'product_rows_name'=>$product_rows_name,  
                'product_id' =>$insertproduct,
            ]);
       

            foreach($tags as $tag){
                $tag1 = ucfirst($tag);
             DB::table('tags')
            ->insertGetId([
                'product_id'=>$insertproduct,
                'tag'=>$tag1
            ]);
             }
        if($images != NULL){
             foreach($images as $image){
            $fileName = $image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);
           

           if($this->storage_space != "same_server"){
                $product_image_name = $image->getClientOriginalName();
                $product_image = $request->file('product_image');
                $filePath1 = '/product/'.$product_image_name;
                Storage::disk($this->storage_space)->put($filePath1, fopen($image, 'r+'), 'public');
            }
            else{
            $date=date('d-m-Y');
            $image->move('images/product/'.$date.'/', $fileName);
            $filePath1 = '/images/product/'.$date.'/'.$fileName;
            
            $filenameS='images/product/'.$date.'/'.$fileName;
            $STORAGE_ZONE_NAME='product-image';
            $FILENAME_TO_UPLOAD=$filenameS;
            $ACCESS_KEY = '31c8ddd0-f05b-49e2-8f7900e29c04-30f1-42fd';
            $FILE_PATH =$filenameS;  // Full path to your local file
            $url = "https://storage.bunnycdn.com/{$STORAGE_ZONE_NAME}/{$FILENAME_TO_UPLOAD}";
            $ch = curl_init();
            $options = array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_PUT => true,
            CURLOPT_INFILE => fopen($FILE_PATH, 'r'),
            CURLOPT_INFILESIZE => filesize($FILE_PATH),
            CURLOPT_HTTPHEADER => array(
            "AccessKey: {$ACCESS_KEY}",
            'Content-Type: application/octet-stream'
            )
            );
            curl_setopt_array($ch, $options);
            $response = curl_exec($ch);
        
            }
             $images= DB::table('product_images')
            ->insert([
                'product_id'=>$insertproduct,
                'image'=>$filePath1,
                'bunny_image'=>$filePath1
            ]);
             }
         }
         
         
           		if(!empty($product_filter)){
                for($pf=0;$pf<count(@$product_filter);$pf++)
                {
                $product_filters=explode('-',$product_filter[$pf]);
                $type=$product_filters['0'];
                $filter_id=$product_filters['1'];
                $insert_product= DB::table('tbl_product_filter')
                ->insertGetId([
                'filter_id'=>$product_filter[$pf],
                'type'=>$type,
                'product_id'=>$insertproduct]);
                }
                }
                
                
                if(!empty($product_filter1)){
                for($pf=0;$pf<count(@$product_filter1);$pf++)
                {
                $product_filters=explode('-',$product_filter1[$pf]);
                $type=$product_filters['0'];
                $filter_id=$product_filters['1'];
                $insert_product= DB::table('tbl_product_filter')
                ->insertGetId([
                'filter_id'=>$product_filter1[$pf],
                'type'=>$type,
                'product_id'=>$insertproduct]);
                }
                }
                
                
                if(!empty($product_filter2)){
                for($pf=0;$pf<count(@$product_filter2);$pf++)
                {
                $product_filters=explode('-',$product_filter2[$pf]);
                $type=$product_filters['0'];
                $filter_id=$product_filters['1'];
                $insert_product= DB::table('tbl_product_filter')
                ->insertGetId([
                'filter_id'=>$product_filter2[$pf],
                'type'=>$type,
                'product_id'=>$insertproduct]);
                }
                }
                
                if(!empty($product_filter3)){
                for($pf=0;$pf<count(@$product_filter3);$pf++)
                {
                $product_filters=explode('-',$product_filter3[$pf]);
                $type=$product_filters['0'];
                $filter_id=$product_filters['1'];
                $insert_product= DB::table('tbl_product_filter')
                ->insertGetId([
                'filter_id'=>$product_filter3[$pf],
                'type'=>$type,
                'product_id'=>$insertproduct]);
                }
				}
						
				$flag=1;
        }
        else{
           $flag=0;
        }
			 
		 }
		 
		 if($flag==1)
		 {
			 return redirect()->back()->withSuccess(trans('keywords.Added Successfully'));
		 }
		 else
		 {
			  return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
		 }
		
		 
	}
    
    
    public function AddProduct(Request $request)
    {
    
        $title = "Add Product";
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();
          $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
           $cat = DB::table('categories')
                   ->select('parent')
                   ->get();

            $store = DB::table('store')
                    ->where('store_status',1)
                    ->orderBy('store_name', 'asc')
                     ->get();    

        if(count($cat)>0){           
        foreach($cat as $cats) {
            $a = $cats->parent;
           $aa[] = array($a); 
        }
        }
        else{
            $a = 0;
           $aa[] = array($a);
        }
        
        $category = DB::table('categories')
        ->where('parent', 0)
        ->whereIn('status', [2, 1])
        ->get();


        $timeslot = DB::table('tbl_time_slots')->get();


        $brands = DB::table('brands')
                    ->where('parent', 0)
                    ->get();
        $product_typ = DB::table('product_types')->get();
        
         
        $search_age = DB::table('tbl_search_age')
        ->select('*')
        ->where('is_delete','0')
        ->get();
        
        $search_gender = DB::table('tbl_search_gender')
        ->select('*')
        ->where('is_delete','0')
        ->get();
        
        $search_occasion = DB::table('tbl_search_occasion')
        ->select('*')
        ->where('is_delete','0')
        ->get();
        
        $search_relationship = DB::table('tbl_search_relationship')
        ->select('*')
        ->where('is_delete','0')
        ->get();
        
       
         $flavours = DB::table('flavours')
             ->where('status', 'active')
             ->select('*')
             ->get();
        
        $eventslist = DB::table('tbl_events')->where('status','!=',2)->get();
//         $plantsFilter=DB::table('tbl_plant_filter')->select('*')->get();
// 		$packagingFilter=DB::table('tbl_packaging_filter')->select('*')->get();

$plantsFilter = DB::table('tbl_plant_filter')
    ->where('is_deleted', 1)
    ->get();

$packagingFilter = DB::table('tbl_packaging_filter')
    ->where('is_deleted', 1)
    ->get();

        
        return view('admin.product.add',compact("search_age","search_gender","search_occasion","search_relationship","category", "brands","admin_email","logo", "admin","title","product_typ","store","timeslot","eventslist","flavours","plantsFilter","packagingFilter"));
     }
     
    public function AddNewProduct(Request $request)
    {   

        // $field_limit = $request->field_limit;
        // $require = $request->require;
        $field_value = $request->field_value;
        $character_limt = $request->character_limt;
        $field_type = $request->field_type;
        $time_slot_id = $request->timeslotss;
        

        //return $request->all();
        $store_id= $request->store_id;
        //dd($store_id);die();
        //$brand_id=$request->brand_id;
        $product_type_id=1;
        $category_id=$request->cat_id;
        $type =$request->type;
        $product_name = $request->product_name;
        $quantity = $request->quantity;
        $unit = $request->unit;
        $price = $request->price;
        $description = $request->description;
        $date=date('d-m-Y');
        $mrp = $request->mrp;
        $stock = $request->stock;     
        $ean = $request->ean;
        $images = $request->images;
        $thumbnail = $request->thumbnail;
        $date = $request->date;
        $delivery = $request->delivery;
        $product_rows_name = $request->product_rows_name;
        $field_limit1 = $request->field_limit1;
        $require1 = $request->require1;
        //$timeslot1 = $request->timeslot1;
        $character_limt1 = $request->character_limt1;
        $field_type1 = $request->field_type1;
        //$product_rows_name1 = $request->product_rows_name1;
        
        //echo $fieldValueCount = count($field_value);
                // $commaSeparatedValues = implode(',', $delivery);

        
        
        $product_filter=$request->product_filter;
        $product_filter1=$request->product_filter1;
        $product_filter2=$request->product_filter2;
        $product_filter3=$request->product_filter3;
        $varient=$request->varient; 
        $selectedFlavours = $request->input('flavours');
        
        $meta_title=$product_name; //$request->meta_title;
        $meta_description=substr(strip_tags($description),0,100);
        
        if (!empty($selectedFlavours) && is_array($selectedFlavours)) {
            $flavours = implode(',', $selectedFlavours);
        } else {
            $flavours=null;
        }  
        
         if (!empty($varient) && is_array($varient)) {
            $varients = implode(',', $varient);
        } else {
            $varients=null;
        }  
        
        
        $event_id= $request->event_id;
           
        $this->validate(
            $request,
                [
                    //'brand_id' => 'required',
                    //'cat_id'=>'required',
                    //'product_name' => 'required|alpha|alpha_dash|alpha_num',
                    //'product_image' => 'required|mimes:jpeg,png,jpg,webp|max:5000',
                    /*'images' => 'mimes:jpeg,png,jpg,webp|max:5000',*/
                    //'thumbnail' => 'required|mimes:jpeg,png,jpg|dimensions:width=1000,height=1000',
                    'quantity'=> 'required',
                    'product_image' => 'required|mimes:jpeg,png,jpg,svg,jfif,webp|max:1000|dimensions:width=600,height=600',
                    'thumbnail.*' => 'required|mimes:jpeg,png,jpg,svg,jfif,webp|max:1000|dimensions:width=600,height=600',
                    'price'=> 'required',
                    'mrp'=>'required',
                    //'tags' => 'required',
                    // 'ean'=>'required',
                    // 'type'=>'required'
                ],
                [
                    //'brand_id.required'=>'Select brand',
                    //'cat_id.required'=>'Select category',
                    'product_name.required' => 'Enter product name.',
                    'product_image.required' => 'Choose category image.',
                    'product_image.dimensions' => 'Main Image width and height should be 600 x 600',
                    'product_image.mimes' => 'Main image must be a file of type: jpeg,png,jpg,svg,jfif.',
                    'product_image.max' => 'Maximum main image size should not more than 1 mb',
                    'thumbnail.*.required' => 'Choose product image.',
                    'thumbnail.*.dimensions' => 'Image width and height should be 600 x 600',
                    'thumbnail.*.mimes' => 'The image must be a file of type: jpeg,png,jpg,svg,jfif.',
                    'thumbnail.*.max' => 'Maximum image size should not more than 1 mb',
                    'quantity.required' => 'Enter quantity.',
                  
                    'price.required' => 'Enter price.',
                    'mrp.required'=>'Enter MRP.',
                    //'tags.required'=> 'Enter Tags',
                    // 'ean.required'=>'Enter Ean Code',
                    // 'type.required'=>'Select Product Type'
                ]
        );

         $tags = explode(",", $request->tags);

        
           if ($request->hasFile('product_image')) {
           $product_image = $request->product_image;
            $fileName = $product_image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);
           

           if($this->storage_space != "same_server"){
                $product_image_name = $product_image->getClientOriginalName();
                $product_image = $request->file('product_image');
                $filePath = '/product/'.$product_image_name;
                Storage::disk($this->storage_space)->put($filePath, fopen($request->file('product_image'), 'r+'), 'public');
            }
            else{
           
            $date=date('d-m-Y');
            $product_image->move('images/product/'.$date.'/', $fileName);
            $filePath = '/images/product/'.$date.'/'.$fileName;
            
            
            $filenameS='images/product/'.$date.'/'.$fileName;
            $STORAGE_ZONE_NAME='product-image';
            $FILENAME_TO_UPLOAD=$filenameS;
            $ACCESS_KEY = '31c8ddd0-f05b-49e2-8f7900e29c04-30f1-42fd';
            $FILE_PATH =$filenameS;  // Full path to your local file
            $url = "https://storage.bunnycdn.com/{$STORAGE_ZONE_NAME}/{$FILENAME_TO_UPLOAD}";
            $ch = curl_init();
            $options = array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_PUT => true,
            CURLOPT_INFILE => fopen($FILE_PATH, 'r'),
            CURLOPT_INFILESIZE => filesize($FILE_PATH),
            CURLOPT_HTTPHEADER => array(
            "AccessKey: {$ACCESS_KEY}",
            'Content-Type: application/octet-stream'
            )
            );
            curl_setopt_array($ch, $options);
            $response = curl_exec($ch);
        
            }
        } else {
            $filePath = 'images/';
            $filePath = 'N/A';
        }

        //thumbnail img
        
        if ($request->hasFile('thumbnail')) {
           $thumbnail = $request->thumbnail;
            $tfileName = $thumbnail->getClientOriginalName();
            $tfileName = str_replace(" ", "-", $tfileName);
           

           if($this->storage_space != "same_server"){
                $thumbnail_name = $thumbnail->getClientOriginalName();
                $thumbnail = $request->file('thumbnail');
                $tfilePath = '/product/thumbnail/'.$thumbnail_name;
                Storage::disk($this->storage_space)->put($tfilePath, fopen($request->file('thumbnail'), 'r+'), 'public');
            }
            else{
           $date=date('d-m-Y');
           $thumbnail->move('images/product/thumbnail/'.$date.'/', $tfileName);
            $tfilePath = '/images/product/thumbnail/'.$date.'/'.$tfileName;
        
            }
        } else {
            $tfilePath = 'images/';
            $tfilePath = 'N/A';
        }

        $insertproduct = DB::table('product')
                            ->insertGetId([
                                //'brand_id'=>$brand_id,
                                'cat_id'=>$category_id,
                                'product_name'=>$product_name,
                                'product_image'=>$filePath,
                                'product_bunny_image'=>$filePath,
                                'thumbnail'=>$tfilePath,
                                'delivery' =>$delivery,
                                'id'=>$product_type_id,   
                                'varient'=>$varients,
                                'flavour'=>$flavours,
                                'meta_title'=>$meta_title,
                                'meta_description'=>$meta_description,
                                'delivery_charges'=>0,
                                'flavour_name'=>$request->flavour_name,
                                'packaging_id'=>$request->Packaging_name,
								'plant_id'=>$request->plant_name,
                            ]);

            // for ($t=0; $t<count($time_slot_id); $t++) { 
            // $prod_time_slot = DB::table('product_time_slots')
            // ->insert([
            //     'product_id'=>$insertproduct,
            //     'time_slot_id'=>$time_slot_id[$t],         
            // ]);
            // }

          
      if(!empty($event_id)){      
      for($ei=0;$ei<count($event_id);$ei++)
       {
         $insert_product= DB::table('tbl_event_product')
        ->insertGetId([
        'event_id'=>$event_id[$ei],    
        'product_id'=>$insertproduct,
        'added_by'=>1,
        'added_on'=>date('Y-m-d H:i:s')]);  
       }
      }
  
        if($insertproduct){

            $main_image = DB::table('product_images')
            ->insert([
                'product_id'=>$insertproduct,
                'image'=>$filePath,
                'bunny_image'=>$filePath,
                'type'=>1       
            ]);

            $product_varient_ids = DB::table('product_varient')
            ->insertGetId([
                'product_id'=>$insertproduct,
                'quantity'=>$quantity,
                'varient_image'=>'N/A',
                'unit'=>$unit,
                'ean'=>$ean,
                'base_price'=>$price,
                'base_mrp'=>$mrp,
                'buying_price'=>$request->buying_price,
                'description'=>$description,
                'id'=>$product_type_id,
               
            ]);
            
             $vendor = DB::table('vendor_products')
                ->insertGetId([
                    'product_id'=>$insertproduct,
                    'varient_id'=>$product_varient_ids,
                    'store_id'=>$store_id,
                    'is_active'=>1
                 ]);  
                 
                 
            
                $vendor = DB::table('store_products')
                ->insertGetId([
                'varient_id'=>$product_varient_ids,
                'store_id'=>1,
                'stock'=>1000,
                'mrp'=>$mrp,
                'price'=>$price,
                'min_ord_qty'=>1,
                'max_ord_qty'=>100,
                'is_active'=>1,
                ]);       

            /*Sneha Rajgure*/

           /* for ($ik=0; $ik<count($store_id); $ik++) { 
             
                $vendor = DB::table('store_products')
                ->insertGetId([
                    'varient_id'=>$product_varient_ids,
                    'store_id'=>$store_id[$ik],
                    'stock'=>1000,
                    'mrp'=>$mrp,
                    'price'=>$price,
                    'min_ord_qty'=>1,
                    'max_ord_qty'=>100,
                    'is_active'=>1,
                ]);     
            }
          */

        /*dyanmic row*/    
    //   $fieldLimitCount = count($field_limit);
    //   $requireCount = count($require);
      $fieldValueCount = count($field_value);
      $characterLimitCount = count($character_limt);
      $fieldTypeCount = count($field_type);
      
      for ($j = 0; $j < $characterLimitCount; $j++) {
          
            $prod_details = DB::table('product_details')
            ->insertGetId([
                'product_id' => $insertproduct,
                // 'field_limit' => $field_limit[$j],
                // 'require' => $require[$j],
                'field_value' => $field_value[$j], 
                'character_limt' => $character_limt[$j],
                'field_type' => $field_type[$j],
            ]);
       }

/*end*/


            $prod_row = DB::table('product_rows')
                ->insertGetId([
                'product_rows_name'=>$product_rows_name,  
                'product_id' =>$insertproduct,
            ]);
       

            foreach($tags as $tag){
                $tag1 = ucfirst($tag);
             DB::table('tags')
            ->insertGetId([
                'product_id'=>$insertproduct,
                'tag'=>$tag1
            ]);
             }
        if($images != NULL){
             foreach($images as $image){
            $fileName = $image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);
           

           if($this->storage_space != "same_server"){
                $product_image_name = $image->getClientOriginalName();
                $product_image = $request->file('product_image');
                $filePath1 = '/product/'.$product_image_name;
                Storage::disk($this->storage_space)->put($filePath1, fopen($image, 'r+'), 'public');
            }
            else{
            $date=date('d-m-Y');
            $image->move('images/product/'.$date.'/', $fileName);
            $filePath1 = '/images/product/'.$date.'/'.$fileName;
            
            $filenameS='images/product/'.$date.'/'.$fileName;
            $STORAGE_ZONE_NAME='product-image';
            $FILENAME_TO_UPLOAD=$filenameS;
            $ACCESS_KEY = '31c8ddd0-f05b-49e2-8f7900e29c04-30f1-42fd';
            $FILE_PATH =$filenameS;  // Full path to your local file
            $url = "https://storage.bunnycdn.com/{$STORAGE_ZONE_NAME}/{$FILENAME_TO_UPLOAD}";
            $ch = curl_init();
            $options = array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_PUT => true,
            CURLOPT_INFILE => fopen($FILE_PATH, 'r'),
            CURLOPT_INFILESIZE => filesize($FILE_PATH),
            CURLOPT_HTTPHEADER => array(
            "AccessKey: {$ACCESS_KEY}",
            'Content-Type: application/octet-stream'
            )
            );
            curl_setopt_array($ch, $options);
            $response = curl_exec($ch);
        
            }
             $images= DB::table('product_images')
            ->insert([
                'product_id'=>$insertproduct,
                'image'=>$filePath1,
                'bunny_image'=>$filePath1
            ]);
             }
         }
         
         
           if(!empty($product_filter)){
                for($pf=0;$pf<count(@$product_filter);$pf++)
                {
                $product_filters=explode('-',$product_filter[$pf]);
                $type=$product_filters['0'];
                $filter_id=$product_filters['1'];
                $insert_product= DB::table('tbl_product_filter')
                ->insertGetId([
                'filter_id'=>$product_filter[$pf],
                'type'=>$type,
                'product_id'=>$insertproduct]);
                }
                }
                
                
                if(!empty($product_filter1)){
                for($pf=0;$pf<count(@$product_filter1);$pf++)
                {
                $product_filters=explode('-',$product_filter1[$pf]);
                $type=$product_filters['0'];
                $filter_id=$product_filters['1'];
                $insert_product= DB::table('tbl_product_filter')
                ->insertGetId([
                'filter_id'=>$product_filter1[$pf],
                'type'=>$type,
                'product_id'=>$insertproduct]);
                }
                }
                
                
                if(!empty($product_filter2)){
                for($pf=0;$pf<count(@$product_filter2);$pf++)
                {
                $product_filters=explode('-',$product_filter2[$pf]);
                $type=$product_filters['0'];
                $filter_id=$product_filters['1'];
                $insert_product= DB::table('tbl_product_filter')
                ->insertGetId([
                'filter_id'=>$product_filter2[$pf],
                'type'=>$type,
                'product_id'=>$insertproduct]);
                }
                }
                
                if(!empty($product_filter3)){
                for($pf=0;$pf<count(@$product_filter3);$pf++)
                {
                $product_filters=explode('-',$product_filter3[$pf]);
                $type=$product_filters['0'];
                $filter_id=$product_filters['1'];
                $insert_product= DB::table('tbl_product_filter')
                ->insertGetId([
                'filter_id'=>$product_filter3[$pf],
                'type'=>$type,
                'product_id'=>$insertproduct]);
                }
                }
               
         
         
            return redirect()->back()->withSuccess(trans('keywords.Added Successfully'));
        }
        else{
            return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
        }
      
    }
    
    public function EditProduct(Request $request)
    {
         $product_id = $request->product_id;

         $title = "Edit Product";
         $admin_email=Auth::guard('admin')->user()->email;

        $admin= DB::table('admin')
                 ->leftJoin('roles','admin.role_id','=','roles.role_id')
                 ->where('admin.email',$admin_email)
                   ->first();

        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $product_typ = DB::table('product_types')
                ->get();

          $product = DB::table('product')
                   ->join('product_varient','product.product_id','=','product_varient.product_id')
                    // ->join('product_types','product.id','=','product_types.id')
                    ->leftJoin('product_rows','product.product_id','=','product_rows.product_id')
                   ->where('product.product_id',$product_id)
                   ->select('product.*','product_varient.base_mrp','product_varient.base_price','product_varient.buying_price','product_varient.quantity','product_varient.unit','product_varient.ean','product_varient.base_mrp','product_varient.base_price','product_varient.base_price','product_varient.description','product_rows.product_rows_name')
                    ->first();
                  

            $prod_date = DB::table('product_details')    
                            ->where('product_details.product_id',$product_id)
                            ->where('field_type','Date')
                            ->first();

            $prod_time = DB::table('product_details')    
                            ->where('product_details.product_id',$product_id)
                            ->where('field_type','Time')
                            ->first();
                            //dd($prod_time);
            $prod_detailss = DB::table('product_details')    
                            ->where('product_details.product_id',$product_id)
                            ->where('field_type','!=','Date')
                            ->get();
           
          
           $tags = DB::table('tags')
                  /* ->join('product','product.id','=','product.id') */
                 ->get();

            $store = DB::table('store')
                    ->where('store_status',1)
                    ->orderBy('store_name', 'asc')
                    ->get();

            $store_prod = DB::table('store_products')
                          ->get();  

             $prod_solt1 = DB::table('tbl_time_slots')->get();
              
           /*   $varient_prod = DB::table('store_products')
            ->whereIn('varient_id', $store_prod)
            ->orderBy('p_id', 'desc');*/
            //dd($varient_prod);


            $admin_details = DB::table('product_varient')
            ->select('*')
            ->where('product_id',$product_id)
            ->get();
            //dd($admin_details);
            $arry=array();
            foreach($admin_details as $admindetails)
            {
            $arry[]=$admindetails->varient_id;
            }
           $varient_prod = DB::table('store_products')
            ->select('*')
            ->whereIn('varient_id',$arry)
            ->groupBy('store_id')
            ->get();

            $slottimeprod = DB::table('product_time_slots')
                        ->where('product_id',$product_id)
                        ->join('tbl_time_slots','product_time_slots.time_slot_id','=','tbl_time_slots.id')
                        ->select('product_time_slots.*','tbl_time_slots.time_slots')
                        ->groupBy('time_slot_id')
                        ->get();
                      
            
            /*$varient_prod = Storeproducts::with('variant')->get();
            return $varient_prod;*/

          $images = DB::table('product_images')
           ->where('product_id',$product_id)
           ->get();
   
                   
         $cate = DB::table('categories')
                 
                  ->where('parent', '=', 0)
/*                  ->WhereNotIn('cat_id',$aa)
                  ->orderBy('title', 'asc')

*/              ->orderBy('title', 'asc')->get();
            $maincategory = DB::table('categories')
            ->where('cat_id',$product->cat_id)
            ->first();  
            
            $subcategory = DB::table('categories')
            ->where('parent',$maincategory->parent)
            ->orderBy('title', 'asc')
            ->get();  
                  
                  
           
          if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/');
        }  
        $thumbnailurl = url('/');
        
        
        $vendor_productss = DB::table('vendor_products')
        ->where('product_id',$product_id)
        ->first();
        
        // $eventslist = DB::table('tbl_events')->get();
        $eventslist = DB::table('tbl_events')->where('status','!=',2)->get();

        $events_products_list = DB::table('tbl_event_product')
        ->where('product_id',$product_id)
        ->get();
        
        $search_age = DB::table('tbl_search_age')
        ->select('*')
        ->get();
        
        $search_gender = DB::table('tbl_search_gender')
        ->select('*')
        ->get();
        
        $search_occasion = DB::table('tbl_search_occasion')
        ->select('*')
        ->get();
        
        $search_relationship = DB::table('tbl_search_relationship')
        ->select('*')
        ->get();
        
        $age_products_list = DB::table('tbl_product_filter')
        ->where('product_id',$product_id)
        ->where('type','age')
        ->get();
        
        $gender_products_list = DB::table('tbl_product_filter')
        ->where('product_id',$product_id)
        ->where('type','gender')
        ->get();
        
        $occasion_products_list = DB::table('tbl_product_filter')
        ->where('product_id',$product_id)
        ->where('type','occasion')
        ->get();
        
        $relationship_products_list = DB::table('tbl_product_filter')
        ->where('product_id',$product_id)
        ->where('type','relationship')
        ->get();
        
          $flavours = DB::table('flavours')
             ->select('*')
             ->get();
    	$plantsFilter=DB::table('tbl_plant_filter')->select('*')->get();
		$packagingFilter=DB::table('tbl_packaging_filter')->select('*')->get();
        
        return view('admin.product.edit',compact("relationship_products_list","gender_products_list","occasion_products_list","age_products_list","search_age","search_gender","search_occasion","search_relationship","prod_detailss","maincategory","slottimeprod","admin_email","admin","logo","title","product","tags","images","url_aws","cate","thumbnailurl","product_typ","prod_date","store","store_prod","varient_prod","admin_details","prod_date","prod_time","subcategory","prod_solt1","vendor_productss","events_products_list","eventslist","flavours","plantsFilter","packagingFilter"));
    }

    public function UpdateProduct(Request $request)
    {

       // dd(111);
        $product_id =$request->product_id;
        $category_id=$request->cat_id;
        $store_id= $request->store_id;
        $time_slot_id = $request->timeslot1;
        $product_type_id=1;
        $product_id = $request->product_id;
        $product_name = $request->product_name;
        $date=date('d-m-Y');
        $product_image = $request->product_image;
        $thumbnail = $request->thumbnail;
        $tags = explode(",", $request->tags);
        $images = $request->images;
        $type =$request->type;
        $price = $request->price;
        $mrp = $request->mrp;
        $description = $request->description;
        // $field_limit = $request->field_limit;
        // $require = $request->require;
        $field_value = $request->field_value;
        $character_limt = $request->character_limt;
        $time_slot_id = $request->timeslotss;
        $field_type = $request->field_type;
        $product_rows_name = $request->product_rows_name;
        // $field_limit1 = $request->field_limit1;
        // $require1 = $request->require1;
        $character_limt1 = $request->character_limt1;
        $field_type1 = $request->field_type1;
        $unit = $request->unit;
        $quantity = $request->quantity;
        $price = $request->price;
        $mrp = $request->mrp;
        $ean = $request->ean;
        $event_id = $request->event_id;
        $delivery=$request->delivery;
        
        $product_filter=$request->product_filter;
        $product_filter1=$request->product_filter1;
        $product_filter2=$request->product_filter2;
        $product_filter3=$request->product_filter3;
        
        $prodcutsequence=$request->prodcutsequence;
        
        $meta_title=$request->meta_title;
        $meta_description=$request->meta_description;

        // $commaSeparatedValues = implode(',', $delivery);
        $varient=$request->varient; 
        $selectedFlavours = $request->input('flavours');
        
        if (!empty($selectedFlavours) && is_array($selectedFlavours)) {
            $flavours = implode(',', $selectedFlavours);
        } else {
            $flavours=null;
        }  
        
        if (!empty($varient) && is_array($varient)) {
            $varients = implode(',', $varient);
        } else {
            $varients=null;
        }  
        


        $this->validate(
            $request,
                [                 
                    'product_name' => 'required',
                    'cat_id'=>'required',
                    // 'price'=> 'required',
                    // 'mrp'=>'required',
                    // 'type'=>'required'
                ],
                [
                    'product_name.required' => 'Enter product name.',
                    'cat_id.required'=>'Select category',
                    // 'price.required' => 'Enter price.',
                    // 'mrp.required'=>'Enter MRP.',
                    // 'type.required'=>'Select Type'
                ]
        );

        $getProduct = DB::table('product')
                    ->where('product_id',$product_id)
                    ->first();

        $image = $getProduct->product_image;
        $thumbimage = $getProduct->thumbnail;
  
        if(!empty($thumbnail))
        {
            if($request->hasFile('thumbnail')){
                $this->validate(
                    $request,
                    [
                        'thumbnail.*' => 'required|mimes:jpeg,png,jpg,svg,jfif,webp|max:1000|dimensions:width=600,height=600',
                    ],
                    [
                        'thumbnail.*.required' => 'Choose product image.',
                        'thumbnail.*.dimensions' => 'Image width and height should be 600 x 600',
                        'thumbnail.*.mimes' => 'The image must be a file of type: jpeg,png,jpg,svg,jfif,webp.',
                        'thumbnail.*.max' => 'Maximum image size should not more than 1 mb',
                    ]
                );
        
                $thumbnail = $request->thumbnail;
                $fileName = $thumbnail->getClientOriginalName();
                $fileName = str_replace(" ", "-", $fileName);
            
                if($this->storage_space != "same_server"){
                    $thumbnail_name = $thumbnail->getClientOriginalName();
                    $thumbnail = $request->file('thumbnail');
                    $tfilePath = '/product/thumbnail'.$product_image_name;
                    Storage::disk($this->storage_space)->put($filePath, fopen($request->file('thumbnail'), 'r+'), 'public');
                }
                else{
                    $thumbnail->move('images/product/thumbnail/'.$date.'/', $fileName);
                    $tfilePath = '/images/product/thumbnail/'.$date.'/'.$fileName;
                } 
            }else{
                $tfilePath = $thumbimage;
            }
  
            DB::table('product')
                ->where('product_id', $product_id)
                ->update([
                'thumbnail'=>$tfilePath
            ]);
  
        }
        
        if(!empty($product_image)){
            if($request->hasFile('product_image')){
                $this->validate(
                    $request,
                    [
                        'product_image' => 'required|mimes:jpeg,png,jpg,svg,jfif,webp|max:1000|dimensions:width=600,height=600',
                    ],
                    [
                        'product_image.required' => 'Choose product main image.',
                        'product_image.dimensions' => 'Main Image width and height should be 600 x 600',
                        'product_image.mimes' => 'Main image must be a file of type: jpeg,png,jpg,svg,jfif,webp.',
                        'product_image.max' => 'Maximum main image size should not more than 1 mb',
                    ]
                );
               
                $product_image = $request->product_image;
                $fileName = $product_image->getClientOriginalName();
                $fileName = str_replace(" ", "-", $fileName);
            
                if($this->storage_space != "same_server"){
                    $product_image_name = $product_image->getClientOriginalName();
                    $product_image = $request->file('product_image');
                    $filePath = '/product/'.$product_image_name;
                    Storage::disk($this->storage_space)->put($filePath, fopen($request->file('product_image'), 'r+'), 'public');
                }
                else{
                    $date=date('d-m-Y');
                    $product_image->move('images/product/'.$date.'/', $fileName);
                    $filePath = '/images/product/'.$date.'/'.$fileName;
                    $filenameS = 'images/product/'.$date.'/'.$fileName;
                    
                    $STORAGE_ZONE_NAME='product-image';
                    $FILENAME_TO_UPLOAD=$filenameS;
                    $ACCESS_KEY = '31c8ddd0-f05b-49e2-8f7900e29c04-30f1-42fd';
                    $FILE_PATH =$filenameS;  // Full path to your local file
                    $url = "https://storage.bunnycdn.com/{$STORAGE_ZONE_NAME}/{$FILENAME_TO_UPLOAD}";
                    $ch = curl_init();
                    $options = array(
                    CURLOPT_URL => $url,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_PUT => true,
                    CURLOPT_INFILE => fopen($FILE_PATH, 'r'),
                    CURLOPT_INFILESIZE => filesize($FILE_PATH),
                    CURLOPT_HTTPHEADER => array(
                    "AccessKey: {$ACCESS_KEY}",
                    'Content-Type: application/octet-stream'
                    )
                    );
                    curl_setopt_array($ch, $options);
                    $response = curl_exec($ch);
            
                    
                    
                }
            }
            else{
                $filePath = $image;
            }
            
        $deleteold = DB::table('product_images')
        ->where('product_id', $product_id)
        ->where('type','=',1)
        ->delete();
      
              
            DB::table('product')
                ->where('product_id', $product_id)
                ->update([
                    'product_image'=>$filePath,
                    'product_bunny_image'=>$filePath
                ]);
            
            DB::table('product_images')
            ->insert([
                'product_id'=> $product_id,
                'image'=>$filePath,
                'bunny_image'=>$filePath,
                'type'=>1
            ]);
        }
        
        $delete_image_id = $request->delete_image_id[0];
        // print_r($delete_image_id);exit;
        if(!empty($delete_image_id)){
            $delete_image_ids = explode(',',$delete_image_id);
            DB::table('product_images')
                ->whereIn('image_id', $delete_image_ids)
                ->delete();
        }
        
        $insertproduct = DB::table('product')
        ->where('product_id', $product_id)
        ->update([
        'cat_id'=>$category_id,
        'product_name'=>$product_name,
        'delivery'=>$delivery,
        'prodcutsequence'=>$prodcutsequence,
        'varient'=>$varients,
        'flavour'=>$flavours,
        'meta_title'=>$meta_title,
        'meta_description'=>$meta_description,
        'delivery_charges'=>0,
        'flavour_name'=>$request->flavour_name,
        'packaging_id'=>$request->Packaging_name,
			'plant_id'=>$request->plant_name,
        // 'product_image'=>$filePath,
        // 'type'=>$type
        ]);
        
        
            $prod_varient= DB::table('product_varient')
            ->where('product_id',$product_id)
            ->update([
            'description'=>$description,  
            ]);

        // $delete_main_image = DB::table('product_images')
        //             ->where('product_id', $product_id)
        //             ->where('type', 1)
        //             ->delete();   

        $enternew = NULL; 

            $old_tags = $request->old_tag;

            if($old_tags!=""){
                 $deleteold = DB::table('tags')
            ->where('product_id', $product_id)
            ->whereNotIn('tag_id',$old_tags)
            ->delete();

            }else{
            $deleteold = DB::table('tags')
            ->where('product_id', $product_id)
            ->delete();
            }
           
         foreach($tags as $tag){
                if($tag!=""){
                     DB::table('tags')
            ->insertGetId([
                'product_id'=>$product_id,
                'tag'=>$tag

            ]);
                }
               // $tag1 = ucfirst($tag);
            
             }

        $enternewim = NULL; 
                
        if(!empty($images))
        {
            
            if($request->images != NULL){
                // $deleteold = DB::table('product_images')
                //     ->where('product_id', $product_id)
                //     ->where('type','!=',1)
                //     ->delete();
    
                foreach($images as $image){

                    $fileName = $image->getClientOriginalName();
                    $fileName = str_replace(" ", "-", $fileName);
        
                    if($this->storage_space != "same_server"){
                        $product_image_name = $image->getClientOriginalName();
                        $product_image = $request->file('product_image');
                        $filePath1 = '/product/'.$product_image_name;
                        Storage::disk($this->storage_space)->put($filePath1, fopen($image, 'r+'), 'public');
                    }
                    else{
                        $date=date('d-m-Y');
                        $image->move('images/product/'.$date.'/', $fileName);
                        $filePath1 = '/images/product/'.$date.'/'.$fileName;
                        
                        $filenameS='images/product/'.$date.'/'.$fileName;
                        $STORAGE_ZONE_NAME='product-image';
                        $FILENAME_TO_UPLOAD=$filenameS;
                        $ACCESS_KEY = '31c8ddd0-f05b-49e2-8f7900e29c04-30f1-42fd';
                        $FILE_PATH =$filenameS;  // Full path to your local file
                        $url = "https://storage.bunnycdn.com/{$STORAGE_ZONE_NAME}/{$FILENAME_TO_UPLOAD}";
                        $ch = curl_init();
                        $options = array(
                        CURLOPT_URL => $url,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_PUT => true,
                        CURLOPT_INFILE => fopen($FILE_PATH, 'r'),
                        CURLOPT_INFILESIZE => filesize($FILE_PATH),
                        CURLOPT_HTTPHEADER => array(
                        "AccessKey: {$ACCESS_KEY}",
                        'Content-Type: application/octet-stream'
                        )
                        );
                        curl_setopt_array($ch, $options);
                        $response = curl_exec($ch);
            
                    }
            
                    $enternewim= DB::table('product_images')
                        ->insert([
                            'product_id'=>$product_id,
                            'image'=>$filePath1,
                            'bunny_image'=>$filePath1,
                        ]);
                }
            }
        }

                    
                    if(!empty($event_id)){
                    $deleteold = DB::table('tbl_event_product')->where('product_id', $product_id)->delete();
                    
                    
                    for($ei=0;$ei<count(@$event_id);$ei++)
                    {
                    $insert_product= DB::table('tbl_event_product')
                    ->insertGetId([
                    'event_id'=>$event_id[$ei],    
                    'product_id'=>$product_id,
                    'added_by'=>1,
                    'added_on'=>date('Y-m-d H:i:s')]);  
                    }
                    }

                    $varient_id = DB::table('product_varient')->where('product_id', $product_id)->pluck('varient_id')->first();
                    
                    
                    $vendor_productss = DB::table('vendor_products')->where('product_id', $product_id)->get();
                    
                    
                    if(count($vendor_productss) > 0 ){
                    $prod_row = DB::table('vendor_products')
                    ->where('product_id',$product_id)
                    ->update([
                    'store_id'=>$store_id,
                    'is_active'=>1 
                    ]);
                    }else
                    {
                    
                    $vendor = DB::table('vendor_products')
                    ->insertGetId([
                    'product_id'=>$product_id,
                    // 'varient_id'=>$product_varient_ids,
                    'store_id'=>$store_id,
                    'is_active'=>1
                    ]); 
                    
                    }
                    
                    

                        

                        $prod_row = DB::table('product_rows')
                        ->where('product_id',$product_id)
                        ->update([
                            'product_rows_name'=>$product_rows_name,  
                        ]);


                        $details_prod = DB::table('product_details')
                            ->where('product_id',$product_id)->get();
                       
                   
                        $delete_prod = DB::table('product_details')->where('product_id',$product_id)->delete();
                            // $fieldLimitCount = count($field_limit);
                            // $requireCount = count($require);
                            $fieldValueCount = count($field_value);
                            $characterLimitCount = count($character_limt);
                            $fieldTypeCount = count($field_type);

                            for ($j = 0; $j < $characterLimitCount; $j++) {
                            
                            $prod_details = DB::table('product_details')
                            ->insert([
                            'product_id' => $product_id,
                            // 'field_limit' => $field_limit[$j],
                            // 'require' => $require[$j],
                            'field_value' => $field_value[$j], 
                            'character_limt' => $character_limt[$j],
                            'field_type' => $field_type[$j],
                            ]);
                            }

                if(!empty($request->timeslotss)){
                    $time = DB::table('product_time_slots')->where('product_id',$product_id)->delete();
                    foreach($request->timeslotss as $value)
                    {       
                    $vendor = DB::table('product_time_slots')
                    ->insert([
                    'product_id'=>$product_id,
                    'time_slot_id'=>$value,            
                    ]);                         
                    }
                }
                
                /*end*/
               
               
               $deleteold = DB::table('tbl_product_filter')->where('product_id', $product_id)->delete();
                if(!empty($product_filter)){
                for($pf=0;$pf<count(@$product_filter);$pf++)
                {
                $product_filters=explode('-',$product_filter[$pf]);
                $type=$product_filters['0'];
                $filter_id=$product_filters['1'];
                $insert_product= DB::table('tbl_product_filter')
                ->insertGetId([
                'filter_id'=>$product_filter[$pf],
                'type'=>$type,
                'product_id'=>$product_id]);
                }
                }
                
                
                if(!empty($product_filter1)){
                for($pf=0;$pf<count(@$product_filter1);$pf++)
                {
                $product_filters=explode('-',$product_filter1[$pf]);
                $type=$product_filters['0'];
                $filter_id=$product_filters['1'];
                $insert_product= DB::table('tbl_product_filter')
                ->insertGetId([
                'filter_id'=>$product_filter1[$pf],
                'type'=>$type,
                'product_id'=>$product_id]);
                }
                }
                
                
                if(!empty($product_filter2)){
                for($pf=0;$pf<count(@$product_filter2);$pf++)
                {
                $product_filters=explode('-',$product_filter2[$pf]);
                $type=$product_filters['0'];
                $filter_id=$product_filters['1'];
                $insert_product= DB::table('tbl_product_filter')
                ->insertGetId([
                'filter_id'=>$product_filter2[$pf],
                'type'=>$type,
                'product_id'=>$product_id]);
                }
                }
                
                if(!empty($product_filter3)){
                for($pf=0;$pf<count(@$product_filter3);$pf++)
                {
                $product_filters=explode('-',$product_filter3[$pf]);
                $type=$product_filters['0'];
                $filter_id=$product_filters['1'];
                $insert_product= DB::table('tbl_product_filter')
                ->insertGetId([
                'filter_id'=>$product_filter3[$pf],
                'type'=>$type,
                'product_id'=>$product_id]);
                }
                }
               
               
        if($insertproduct || $enternew != NULL || $enternewim != NULL){
            return redirect()->back()->withSuccess(trans('keywords.Updated Successfully'));
        }
        else{
            return redirect()->back()->withSuccess(trans('keywords.Updated Successfully'));
        } 
    }   
    
      
 public function DeleteProduct(Request $request)
    {
        $product_id=$request->product_id;

        $delete=DB::table('product')->where('product_id',$request->product_id)->delete();
        if($delete)
        {
         $delete=DB::table('product_varient')->where('product_id',$request->product_id)->delete();  
           $deleteold = DB::table('tags')
               ->where('product_id', $product_id)
               ->delete();
        return redirect()->back()->withSuccess(trans('keywords.Deleted Successfully'));
        }
        else
        {
           return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong')); 
        }
    }




    public function getSubcategory(Request $request)
    {
        $cat_id = $request->get('cat_id');
        $data = DB::table('categories')->where('parent',$cat_id)
        ->whereIn('status', [2, 1])
        ->orderBy('title', 'asc')
        ->get();

        $output = '<option value=""> --Select Your Subcategory -- </option>';
        foreach ($data as $row) {
            $output .= '<option value="' . $row->cat_id . '">' . $row->title . '</option>';
        }
        echo $output;
        die;
    }


/*    public function getEditSubcategory(Request $request)
    {
        $cat_id = $request->get('cat_id');
        $data = DB::table('categories')->where('parent',$cat_id)->get();
        $output = '<option value=""> --Select Your Subcategory -- </option>';
        foreach ($data as $row) {
            $output .= '<option value="' . $row->cat_id . '">' . $row->title . '</option>';
        }
        echo $output;
        die;
    }
*/

public function offerEnable(Request $request)
	{
		$data = DB::table('product_offer_enable_disable')->get();

		if ($data->count() > 0) {

			foreach ($data as $row) {

				$newStatus = ($row->po_status == 1) ? 0 : 1;
				$message = $newStatus == 1
        ? "Offer Enable successfully"
        : "Offer Disable successfully";
				DB::table('product_offer_enable_disable')
					->where('po_id', $row->po_id) // use correct primary key
					->update(['po_status' => $newStatus]);
			}
		}
		else
		{
			 DB::table('product_offer_enable_disable')->insert([
        'po_status' => 1,
		'po_created_at' => now(),
				 ]);
			
			$message="Offer Enable successfully";
		}
		 return redirect()->back()->withSuccess($message);

			
	}
}