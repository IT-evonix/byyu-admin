<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\YourExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ImportProducts;
use App\Http\Controllers\Controller;
use DB;
use Session;
use Hash;
use App\Models\Admin;
use Auth;
use Intervention\Image\Facades\Image; // Import Intervention Image facade
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;





class ImportExcelController extends Controller
{
    public function bulkupcity(Request $request)
    {
        $title = "Bulk Upload Cities and Area";
          $admin_email=Auth::guard('admin')->user()->email;
    	$admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        
          
    	return view('admin.city.bulkuploadcity', compact('title',"admin", "logo"));
    }
    
    public function importcity(Request $request)
    {
       $this->validate(
            $request,
                [
                    
                    'select_file' => 'required'
                ],
                [
                    'select_file.required' => 'choose a csv file.'
                ]
        );
          $count=0;
            $fp = fopen($_FILES['select_file']['tmp_name'],'r') or die("can't open file");
            while($csv_line = fgetcsv($fp,1024))
            {
                $count++;
                if($count == 1)
                {
                    continue;
                }//keep this if condition if you want to remove the first row
                for($i = 0, $j = count($csv_line); $i < $j; $i++)
                {

                    $insert_csv0 = array();
                    $insert_csv0['city_name'] =  ucfirst($csv_line[0]);
                 
                    
                    
                    
                   
                }
                $i++;
                $data = array(
                    'city_name' => $insert_csv0['city_name']
                    );
                
                $inserted = DB::table('city')->insertGetId($data);
               
                
                // var_dump($inserted);
            }
            fclose($fp) or die("can't close file");
          return back()->with('success', trans('keywords.Cities imported successfully'));
            return $data;
        // var_dump($inserted1);
   } 
   
    public function importsociety(Request $request)
    {
       $this->validate(
            $request,
                [
                    
                    'select_file' => 'required'
                ],
                [
                    'select_file.required' => 'choose a csv file.'
                ]
        );
          $count=0;
            $fp = fopen($_FILES['select_file']['tmp_name'],'r') or die("can't open file");
            while($csv_line = fgetcsv($fp,1024))
            {
                $count++;
                if($count == 1)
                {
                    continue;
                }//keep this if condition if you want to remove the first row
                for($i = 0, $j = count($csv_line); $i < $j; $i++)
                {

                    $insert_csv0 = array();
                    $insert_csv0['society_name'] = ucfirst($csv_line[0]);
                    $insert_csv1['city_id'] = $csv_line[1];

                }
                $i++;
                $data = array(
                    'society_name' => $insert_csv0['society_name'],
                    'city_id' =>$insert_csv1['city_id']
                    );
                
                $inserted = DB::table('society')->insertGetId($data);
               
                
                // var_dump($inserted);
            }
            fclose($fp) or die("can't close file");
          return back()->with('success', trans('keywords.Societies imported successfully'));
            return $data;
        // var_dump($inserted1);
   } 

    public function bulkup(Request $request)
    {
        $title = "Bulk Upload products and varients";
          $admin_email=Auth::guard('admin')->user()->email;
    	 $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
    	  $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        
        $bulk_excelfile_failed=DB::table('tbl_bulk_excelfile_failed')->get();
        
    	return view('admin.product.bulkupload', compact('title',"admin", "logo","bulk_excelfile_failed"));
    }
    
    public function bulkup_days(Request $request)
    {
    $title = "Bulk Upload products";
    $admin_email=Auth::guard('admin')->user()->email;
    $admin= DB::table('admin')
    ->leftJoin('roles','admin.role_id','=','roles.role_id')
    ->where('admin.email',$admin_email)
    ->first();
    $logo = DB::table('tbl_web_setting')
    ->where('set_id', '1')
    ->first();
    
    
    return view('admin.product.bulkuploaddays', compact('title',"admin", "logo"));
    }

    public function import(Request $request)
    {
       $this->validate(
            $request,
                [
                    
                    'select_file' => 'required'
                ],
                [
                    'select_file.required' => 'choose a csv file.'
                ]
        );
          $count=0;
            $fp = fopen($_FILES['select_file']['tmp_name'],'r') or die("can't open file");
            while($csv_line = fgetcsv($fp,1024))
            {
                $count++;
                if($count == 1)
                {
                    continue;
                }//keep this if condition if you want to remove the first row
                for($i = 0, $j = count($csv_line); $i < $j; $i++)
                {

                    $insert_csv0 = array();
                    $insert_csv0['cat_id'] = $csv_line[0];
                    $insert_csv0['product_name'] = $csv_line[1];
                    $insert_csv0['product_image'] = $csv_line[2];
                    
                    
                     $insert_csv1 = array();
                    $insert_csv1['quantity'] = $csv_line[3];
                    $insert_csv1['unit'] = $csv_line[4];
                    $insert_csv1['base_mrp'] = $csv_line[5];
                    $insert_csv1['base_price'] = $csv_line[6];
                    $insert_csv1['description'] = $csv_line[7];
                    $insert_csv1['ean'] = $csv_line[8];
                   
                }
                $i++;
                $data = array(
                    'cat_id' => $insert_csv0['cat_id'],
                    'product_name' => $insert_csv0['product_name'],
                    'product_image' =>  'images/products/'.$insert_csv0['product_image'],
                    
                    );
                
                $inserted = DB::table('product')->insertGetId($data);
                 $data1 = array(
                     'product_id'=>$inserted,
                    'quantity' => $insert_csv1['quantity'],
                    'unit' => $insert_csv1['unit'],
                    'base_mrp' => $insert_csv1['base_mrp'],
                    'base_price' => $insert_csv1['base_price'],
                    'description' => $insert_csv1['description']
                    );   
                $inserted1 = DB::table('product_varient')->insertGetId($data1);


                 $tags = explode(",", $csv_line[9]);
             foreach($tags as $tag){
             DB::table('tags')
            ->insertGetId([
                'product_id'=>$inserted,
                'tag'=>$tag
            ]);      
             }   
                // var_dump($inserted);
            }
            fclose($fp) or die("can't close file");
          return back()->with('success', trans('keywords.Products imported successfully'));
            return $data;
        // var_dump($inserted1);
   } 
    
    public function import_varients(Request $request)
    {
          $this->validate(
            $request,
                [
                    
                    'select_file' => 'required'
                ],
                [
                    'select_file.required' => 'choose a csv file.'
                ]
        );
          $count=0;
            $fp = fopen($_FILES['select_file']['tmp_name'],'r') or die("can't open file");
            while($csv_line = fgetcsv($fp,1024))
            {
                $count++;
                if($count == 1)
                {
                    continue;
                }//keep this if condition if you want to remove the first row
                for($i = 0, $j = count($csv_line); $i < $j; $i++)
                {
                    $insert_csv1 = array();
                    $insert_csv1['product_id'] = $csv_line[0];
                    $insert_csv1['quantity'] = $csv_line[1];
                    $insert_csv1['unit'] = $csv_line[2];
                    $insert_csv1['base_mrp'] = $csv_line[3];
                    $insert_csv1['base_price'] = $csv_line[4];
                    $insert_csv1['description'] = $csv_line[5];
                    $insert_csv1['ean'] = $csv_line[6];
                   
                }
                $i++;
                
                 $data1 = array(
                     'product_id'=>$insert_csv1['product_id'],
                    'quantity' => $insert_csv1['quantity'],
                    'unit' => $insert_csv1['unit'],
                    'base_mrp' => $insert_csv1['base_mrp'],
                    'base_price' => $insert_csv1['base_price'],
                    'description' => $insert_csv1['description'],
                    );   
                $inserted1 = DB::table('product_varient')->insertGetId($data1);

              
        }
            fclose($fp) or die("can't close file");
          return back()->with('success', trans('keywords.Products Varient successfully'));
            return $data;
        // var_dump($inserted1);
   } 
   function upload_bulk_product(Request $request){
        // dd($request->file('csv_file'), $request->file('photo'));

   
   
        $file=$request->file('csv_file');
        $handle=fopen($request->file('csv_file'),'r');
        while (($filesop = fgetcsv($handle, 100000000, ",")) !== false) {
        // count($line) is the number of columns
        $numcols = count($filesop);
        }
        $img_count=count($request->file('photo'));
       //echo $numcols;die;
        if($numcols == 19)
        {
            $j=0;
            $handle=fopen($request->file('csv_file'),'r');
            while (($filesop = fgetcsv($handle, 100000000, ",")) !== false) {
            $j++;
            }   

        if(($j-2) <= $img_count)
         {   
             
            //csv file Upload
            if ($request->hasfile('csv_file')) 
            {
            $image=$request->file('csv_file');
            $filename_csv  = $image->getClientOriginalName();
            $filenamecsv="uploads/csv_file/".$filename_csv;
            if (!file_exists($filenamecsv)) {
            $image->move('uploads/csv_file/', $filename_csv);
            }
            else
            {
            $characters='0123456789abcdefghijklmnopqrstuvwxyz';
            $charactersLength = strlen($characters);
            $randomString = '';
            for ($i = 0; $i < 18; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
            }
            $file_name = $_FILES["csv_file"]["name"];
            $file_tmp = $_FILES["csv_file"]["tmp_name"];
            $ext = pathinfo($file_name, PATHINFO_EXTENSION);
            $filenamecsv = $randomString . '.' . $ext;
            $filename_csv = $filenamecsv; 
            $image->move('uploads/csv_file/', $filename_csv);
            }
            }
            
            $csvinsertid=DB::table('tbl_csv_file')->insertGetId([
            'csv_file'=>$filename_csv,
            'created_date'=>date('Y-m-d H:i:s'),
            'created_by'=>'',
            ]);
            
            # create directory of Year
            $bulk_product_folder = "images/bulk_product/".$csvinsertid;
            # create directory if not exists in upload/ directory
            if(!is_dir($bulk_product_folder)){
            mkdir($bulk_product_folder, 0777);
            }
            
            
            if ($request->hasfile('photo')) 
            {
            foreach ($request->file('photo') as $image)
            {
            $image=$image;
            $filename_c=$image->getClientOriginalName();
            $filename_new = $filename_c;
            
            $filename1= str_replace(" ", "-", $filename_new);
            
            $image->move($bulk_product_folder.'/', $filename1);
            
            $filenameS=$bulk_product_folder.'/'.$filename1;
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

            }//foreach close
            
            }//image close
            

            
            $handle=fopen('uploads/csv_file/'.$filename_csv,'r');
            $c = 1;
            
            $insert=0;
            $failed=0;
            DB::table('tbl_bulk_excelfile_failed')->truncate();
            
            // Define custom error messages
            $customMessages = [
            'cat_id.required' => 'The category ID field is required.',
            'product_name.required' => 'The product name field is required.',
            'product_image.required' => 'The product image field is required.',
            'delivery.required' => 'The delivery field is required.',
            'quantity.required' => 'The quantity field is required.',
            'unit.required' => 'The unit field is required.',
            'base_price.required' => 'The base price field is required.',
            'base_mrp.required' => 'The base MRP field is required.',
            'description.required' => 'The description field is required.',
            'tags.required' => 'The tags field is required.',
            'occasion.required' => 'The occasion field is required.',
            'age.required' => 'The age field is required.',
            'gender.required' => 'The gender field is required.',
            'relation.required' => 'The relation field is required.',
            'vendor.required' => 'The vendor field is required.',
            ];
            
            while (($filesop = fgetcsv($handle, 100000000, ",")) !== false) {
            if($c != 1 && $c != 2)
            {
                
              
                $cat_id =trim($filesop[0]);
                $product_name = trim($filesop[1]);
                $product_image = trim($filesop[2]);
                $delivery = trim($filesop[3]);
                $quantity = trim($filesop[4]);
                $unit = trim($filesop[5]);
                $base_price = trim($filesop[6]);
                $base_mrp = trim($filesop[7]);
                $description = str_replace(',',' ',trim($filesop[8]));
                $tags = trim($filesop[9]);
                $occasion = trim($filesop[10]);
                $age = trim($filesop[11]);
                $gender = trim($filesop[12]);
                $relation = trim($filesop[13]);
                $vendor_id = trim($filesop[14]);
				$pseq = trim($filesop[15]);
				$pseq = ($pseq === '') ? null : $pseq;
				$packing = trim($filesop[16]);
				$plant = trim($filesop[17]);
                $filename_check=$product_image;
				$banner=explode('_',$filesop[18]);
				
				
				
                //$filePath =$bulk_product_folder."/".$filename_check;
            
				
				$explodeQuantity=explode('_',$quantity);
				$explodeunit=explode('_',$unit);
				$explodeBase_price=explode('_',$base_price);
				$explodeBase_mrp=explode('_',$base_mrp);
				$explodeDescription=explode('_',$description);
				$countArray = count($explodeQuantity);
				$varient_message=1;
				
					if (
						$countArray !== count($explodeunit) ||
						$countArray !== count($explodeBase_price) ||
						$countArray !== count($explodeBase_mrp) ||
						$countArray !== count($explodeDescription)
					) {
						$varient_message=0;
						$error_message="Please check quantity,kg,price and description count is same or not";
						return redirect()->back()->withErrors(trans('Please check quantity,kg,price and description count is same or not.'));  
						}
				
				
            // All filed vadlidation
            
            $validator = Validator::make([
            'cat_id' => $filesop[0],
            'product_name' => $filesop[1],
            'product_image' => $filesop[2],
            'delivery' => $filesop[3],
            'quantity' => $filesop[4],
            'unit' => $filesop[5],
            'base_price' => $filesop[6],
            'base_mrp' => $filesop[7],
            'description' => $filesop[8],
            'tags' => $filesop[9],
            'occasion' => $filesop[10],
            'age' => $filesop[11],
            'gender' => $filesop[12],
            'relation' => $filesop[13],
            'vendor' => $filesop[14],
            ], [
            '*' => 'required', // All fields are required
            ],$customMessages);
            
            if ($validator->fails()) {
            // Handle validation failure for this row
            $errors = $validator->errors()->all();
            $message=2;
            // Log or handle errors as per your requirement
            } else {
            // Data in this row is valid, proceed with processing
            $message=1;
            $errors=array();
            }
            
            //Image exit check
            
            $productImageExplode = explode(',',$filesop[2]);    
            for($pi=0;$pi<count($productImageExplode);$pi++){
            if(!empty($productImageExplode[$pi])){
            $fileNameData= str_replace(" ", "-", $productImageExplode[$pi]);    
            $filenameS=$bulk_product_folder."/".$fileNameData;
            if (file_exists($filenameS)) {
            $message_image=1;
            $errors_image="";
            }else
            {
            $errors_image="The product image must be a valid image file.";    
            $message_image=2;  
            break;
            }
            }else
            {
            $errors_image="The product image must be a valid image file.";    
            $message_image=2;    
            }
            }
            
            //Sub categries check correct
            
            $subcate=$filesop[0];
            $categories = DB::table('categories')->where('cat_id',$subcate)->where('parent','!=','0')->get();
            if(count($categories) == 0)
            {
            $errors_cat="The sub categories must be a valid";    
            $message_cat=2;     
            }else
            {
            $errors_cat="";    
            $message_cat=1;     
            }

            if($message_cat== 2 || $message_image == 2 || $message == 2){
            $failed=$failed+1;    
            $insertproduct = DB::table('tbl_bulk_excelfile_failed')
            ->insertGetId([
            'sub_cat_id' => $filesop[0],
            'product_name' => $filesop[1],
            'product_image' => $filesop[2],
            'delivery' => $filesop[3],
            'quantity' => $filesop[4],
            'unit' => $filesop[5],
            'discounted_price' => $filesop[6],
            'selling_price' => $filesop[7],
            'description' => $filesop[8],
            'tags' => $filesop[9],
            'occasion' => $filesop[10],
            'age' => $filesop[11],
            'gender' => $filesop[12],
            'relation' => $filesop[13],
            'vendor' => $filesop[14], 
            'required_message'=>implode(',',$errors),
            'image_message'=>$errors_image,
            'subcat_message'=>$errors_cat,
            ]);
            }
            else{
            
            $insert=$insert+1;
            //Product Insert 
            
            $insertproduct = DB::table('product')
            ->insertGetId([
            //'brand_id'=>$brand_id,
            'cat_id'=>$cat_id,
            'product_name'=>$product_name,
            'product_image'=>"",
            'thumbnail'=>"",
            'delivery' =>$delivery,
            'id'=>1,
			'prodcutsequence'=>$pseq,
			'packaging_id'=>$packing,
			'plant_id'=>$plant,
            'hide'=>0
            ]);
            
            //Time Slot Insert
            $timeslot = DB::table('tbl_time_slots')->get();
            foreach($timeslot as $timeslots){
            $prod_time_slot = DB::table('product_time_slots')
            ->insert([
            'product_id'=>$insertproduct,
            'time_slot_id'=>$timeslots->id,         
            ]);
            }
            
            //Product Main Image Insert
            $productImageExplode = explode(',',$filesop[2]);    
            for($pi=0;$pi<count($productImageExplode);$pi++){
            $fileNameData= str_replace(" ", "-", $productImageExplode[$pi]);
            if(!empty($productImageExplode[$pi])){
            $filenameS=$bulk_product_folder."/".$fileNameData;
            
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
            
            $main_image = DB::table('product_images')
            ->insert([
            'product_id'=>$insertproduct,
            'image'=>"/".str_replace(" ", "-", $filenameS),
            'bunny_image'=>"/".str_replace(" ", "-", $filenameS),
            'type'=>1       
            ]);
            
            if($pi == 0){
            $update_users=DB::table('product')
                ->where('product_id',$insertproduct)
                ->update(['product_image'=>"/".str_replace(" ", "-", $filenameS),'product_bunny_image'=>"/".str_replace(" ", "-", $filenameS)]);
            }
            }
            }

			
			
			foreach($explodeQuantity as $key=>$val)
			{
				$explodeunit=explode('_',$unit);
				$explodeBase_price=explode('_',$base_price);
				$explodeBase_mrp=explode('_',$base_mrp);
				$explodeDescription=explode('_',$description);
					//echo $explodeQuantity[$key];
				
				//Product Varient Insert
				$product_varient_ids = DB::table('product_varient')
				->insertGetId([
				'product_id'=>$insertproduct,
				'quantity'=> $explodeQuantity[$key],
				'varient_image'=>'N/A',
				'unit'=>$explodeunit[$key],
				'ean'=>rand(100000000,1000000000),
				'base_price'=>$explodeBase_price[$key],
				'base_mrp'=>$explodeBase_mrp[$key],
				'buying_price'=>$explodeBase_mrp[$key],
				'description'=>$explodeDescription[$key],
				'id'=>1,
				]);

				//Vendor Add Product Insert
				$vendor = DB::table('vendor_products')
				->insertGetId([
				'product_id'=>$insertproduct,
				'varient_id'=>$product_varient_ids,
				'store_id'=>$vendor_id,
				'is_active'=>1
				]);  

				//Store Add Product Insert
				$vendor = DB::table('store_products')
				->insertGetId([
				'varient_id'=>$product_varient_ids,
				'store_id'=>$vendor_id,
				'stock'=>1000,
				'mrp'=>$base_mrp,
				'price'=>$base_price,
				'min_ord_qty'=>1,
				'max_ord_qty'=>100,
				'is_active'=>1,
				]);  
			}

			//special days insert code
			foreach($banner as $key=>$val)
			{
				$product_special_days= DB::table('tbl_event_product')
								->insertGetId([
								'event_id'=>$banner[$key],    
								'product_id'=>$insertproduct,
								'added_by'=>1,
								'added_on'=>date('Y-m-d H:i:s')]);  
							   
			}
            //Product Dynamic Columan Insert
            $prod_details = DB::table('product_details')
            ->insertGetId([
            'product_id' => $insertproduct,
            'field_value' =>'Date', 
            'character_limt' =>'-',
            'field_type' =>'Date',
            ]);
            
            //Product description Insert 
            $prod_row = DB::table('product_rows')
            ->insertGetId([
            'product_rows_name'=>"",  
            'product_id' =>$insertproduct,
            ]);
            
            //Tags Insert
            $tagss = explode(",", $tags);
            foreach($tagss as $tag){
            DB::table('tags')
            ->insertGetId([
            'product_id'=>$insertproduct,
            'tag'=>$tag
            ]);      
            }
            //Filter Insert 
            $occasion = explode(',',$filesop[10]);
            for($i=0;$i<count($occasion);$i++){
            $insertOccasion = DB::table('tbl_product_filter')
            ->insertGetId([
            'product_id'=>$insertproduct,
            'type'=>"occasion",
            'filter_id'=>"occasion-".$occasion[$i],
            ]);
            }
            $age = explode(',',$filesop[11]);
            for($i=0;$i<count($age);$i++){
            $insertage = DB::table('tbl_product_filter')
            ->insertGetId([
            'product_id'=>$insertproduct,
            'type'=>"age",
            'filter_id'=>"age-".$age[$i],
            ]);
            }
            $relation = explode(',',$filesop[13]);
            for($i=0;$i<count($relation);$i++){
            $insertRelation = DB::table('tbl_product_filter')
            ->insertGetId([
            'product_id'=>$insertproduct,
            'type'=>"relationship",
            'filter_id'=>"relationship-".$relation[$i],
            ]);
            }
            $gender = explode(',',$filesop[12]);
            for($i=0;$i<count($gender);$i++){
            $insertGender = DB::table('tbl_product_filter')
            ->insertGetId([
            'product_id'=>$insertproduct,
            'type'=>"gender",
            'filter_id'=>"gender-".$gender[$i],
            ]);
            }
            
            }
            
          }
            $c ++;
		}
  
        //  die();
//         dd([
//     'csv_file' => $request->file('csv_file'),
//     'photo_files' => $request->file('photo'),
//     'all_request_data' => $request->all()
// ]);

        return redirect()->back()->withSuccess(trans($insert.' Product uploaded successfully and '.$failed.' product is failed.'));
         }else
         {
          return redirect()->back()->withErrors(trans('Uploaded image count does not match with csv file.'));   
         }
        
        } else
        {
        return redirect()->back()->withErrors(trans('Kindly select correct csv file for Bulk upload. Please refer sample csv file provided.'));   
        }
        
       
   }
   
    function upload_bulk_product_part1(Request $request){
        // dd($request->file('csv_file'), $request->file('photo'));

   
   
        $file=$request->file('csv_file');
        $handle=fopen($request->file('csv_file'),'r');
        while (($filesop = fgetcsv($handle, 100000000, ",")) !== false) {
        // count($line) is the number of columns
        $numcols = count($filesop);
        }
        $img_count=count($request->file('photo'));
       // echo $numcols;die;
        if($numcols == 18)
        {
            $j=0;
            $handle=fopen($request->file('csv_file'),'r');
            while (($filesop = fgetcsv($handle, 100000000, ",")) !== false) {
            $j++;
            }   

        if(($j-2) <= $img_count)
         {   
             
            //csv file Upload
            if ($request->hasfile('csv_file')) 
            {
            $image=$request->file('csv_file');
            $filename_csv  = $image->getClientOriginalName();
            $filenamecsv="uploads/csv_file/".$filename_csv;
            if (!file_exists($filenamecsv)) {
            $image->move('uploads/csv_file/', $filename_csv);
            }
            else
            {
            $characters='0123456789abcdefghijklmnopqrstuvwxyz';
            $charactersLength = strlen($characters);
            $randomString = '';
            for ($i = 0; $i < 18; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
            }
            $file_name = $_FILES["csv_file"]["name"];
            $file_tmp = $_FILES["csv_file"]["tmp_name"];
            $ext = pathinfo($file_name, PATHINFO_EXTENSION);
            $filenamecsv = $randomString . '.' . $ext;
            $filename_csv = $filenamecsv; 
            $image->move('uploads/csv_file/', $filename_csv);
            }
            }
            
            $csvinsertid=DB::table('tbl_csv_file')->insertGetId([
            'csv_file'=>$filename_csv,
            'created_date'=>date('Y-m-d H:i:s'),
            'created_by'=>'',
            ]);
            
            # create directory of Year
            $bulk_product_folder = "images/bulk_product/".$csvinsertid;
            # create directory if not exists in upload/ directory
            if(!is_dir($bulk_product_folder)){
            mkdir($bulk_product_folder, 0777);
            }
            
            
            if ($request->hasfile('photo')) 
            {
            foreach ($request->file('photo') as $image)
            {
            $image=$image;
            $filename_c=$image->getClientOriginalName();
            $filename_new = $filename_c;
            
            $filename1= str_replace(" ", "-", $filename_new);
            
            $image->move($bulk_product_folder.'/', $filename1);
            
            $filenameS=$bulk_product_folder.'/'.$filename1;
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

            }//foreach close
            
            }//image close
            

            
            $handle=fopen('uploads/csv_file/'.$filename_csv,'r');
            $c = 1;
            
            $insert=0;
            $failed=0;
            DB::table('tbl_bulk_excelfile_failed')->truncate();
            
            // Define custom error messages
            $customMessages = [
            'cat_id.required' => 'The category ID field is required.',
            'product_name.required' => 'The product name field is required.',
            'product_image.required' => 'The product image field is required.',
            'delivery.required' => 'The delivery field is required.',
            'quantity.required' => 'The quantity field is required.',
            'unit.required' => 'The unit field is required.',
            'base_price.required' => 'The base price field is required.',
            'base_mrp.required' => 'The base MRP field is required.',
            'description.required' => 'The description field is required.',
            'tags.required' => 'The tags field is required.',
            'occasion.required' => 'The occasion field is required.',
            'age.required' => 'The age field is required.',
            'gender.required' => 'The gender field is required.',
            'relation.required' => 'The relation field is required.',
            'vendor.required' => 'The vendor field is required.',
            ];
            
            while (($filesop = fgetcsv($handle, 100000000, ",")) !== false) {
            if($c != 1 && $c != 2)
            {
                
              
                $cat_id =trim($filesop[0]);
                $product_name = trim($filesop[1]);
                $product_image = trim($filesop[2]);
                $delivery = trim($filesop[3]);
                $quantity = trim($filesop[4]);
                $unit = trim($filesop[5]);
                $base_price = trim($filesop[6]);
                $base_mrp = trim($filesop[7]);
                $description = str_replace(',',' ',trim($filesop[8]));
                $tags = trim($filesop[9]);
                $occasion = trim($filesop[10]);
                $age = trim($filesop[11]);
                $gender = trim($filesop[12]);
                $relation = trim($filesop[13]);
                $vendor_id = trim($filesop[14]);
				$pseq = trim($filesop[15]);
				$pseq = ($pseq === '') ? null : $pseq;
				$packing = trim($filesop[16]);
				$plant = trim($filesop[17]);
                $filename_check=$product_image;
                //$filePath =$bulk_product_folder."/".$filename_check;
            
				
            // All filed vadlidation
            
            $validator = Validator::make([
            'cat_id' => $filesop[0],
            'product_name' => $filesop[1],
            'product_image' => $filesop[2],
            'delivery' => $filesop[3],
            'quantity' => $filesop[4],
            'unit' => $filesop[5],
            'base_price' => $filesop[6],
            'base_mrp' => $filesop[7],
            'description' => $filesop[8],
            'tags' => $filesop[9],
            'occasion' => $filesop[10],
            'age' => $filesop[11],
            'gender' => $filesop[12],
            'relation' => $filesop[13],
            'vendor' => $filesop[14],
            ], [
            '*' => 'required', // All fields are required
            ],$customMessages);
            
            if ($validator->fails()) {
            // Handle validation failure for this row
            $errors = $validator->errors()->all();
            $message=2;
            // Log or handle errors as per your requirement
            } else {
            // Data in this row is valid, proceed with processing
            $message=1;
            $errors=array();
            }
            
            //Image exit check
            
            $productImageExplode = explode(',',$filesop[2]);    
            for($pi=0;$pi<count($productImageExplode);$pi++){
            if(!empty($productImageExplode[$pi])){
            $fileNameData= str_replace(" ", "-", $productImageExplode[$pi]);    
            $filenameS=$bulk_product_folder."/".$fileNameData;
            if (file_exists($filenameS)) {
            $message_image=1;
            $errors_image="";
            }else
            {
            $errors_image="The product image must be a valid image file.";    
            $message_image=2;  
            break;
            }
            }else
            {
            $errors_image="The product image must be a valid image file.";    
            $message_image=2;    
            }
            }
            
            //Sub categries check correct
            
            $subcate=$filesop[0];
            $categories = DB::table('categories')->where('cat_id',$subcate)->where('parent','!=','0')->get();
            if(count($categories) == 0)
            {
            $errors_cat="The sub categories must be a valid";    
            $message_cat=2;     
            }else
            {
            $errors_cat="";    
            $message_cat=1;     
            }

            if($message_cat== 2 || $message_image == 2 || $message == 2){
            $failed=$failed+1;    
            $insertproduct = DB::table('tbl_bulk_excelfile_failed')
            ->insertGetId([
            'sub_cat_id' => $filesop[0],
            'product_name' => $filesop[1],
            'product_image' => $filesop[2],
            'delivery' => $filesop[3],
            'quantity' => $filesop[4],
            'unit' => $filesop[5],
            'discounted_price' => $filesop[6],
            'selling_price' => $filesop[7],
            'description' => $filesop[8],
            'tags' => $filesop[9],
            'occasion' => $filesop[10],
            'age' => $filesop[11],
            'gender' => $filesop[12],
            'relation' => $filesop[13],
            'vendor' => $filesop[14], 
            'required_message'=>implode(',',$errors),
            'image_message'=>$errors_image,
            'subcat_message'=>$errors_cat,
            ]);
            }
            else{
            
            $insert=$insert+1;
            //Product Insert 
            
            $insertproduct = DB::table('product')
            ->insertGetId([
            //'brand_id'=>$brand_id,
            'cat_id'=>$cat_id,
            'product_name'=>$product_name,
            'product_image'=>"",
            'thumbnail'=>"",
            'delivery' =>$delivery,
            'id'=>1,
			'prodcutsequence'=>$pseq,
			'packaging_id'=>$packing,
			'plant_id'=>$plant,
            'hide'=>0
            ]);
            
            //Time Slot Insert
            $timeslot = DB::table('tbl_time_slots')->get();
            foreach($timeslot as $timeslots){
            $prod_time_slot = DB::table('product_time_slots')
            ->insert([
            'product_id'=>$insertproduct,
            'time_slot_id'=>$timeslots->id,         
            ]);
            }
            
            //Product Main Image Insert
            $productImageExplode = explode(',',$filesop[2]);    
            for($pi=0;$pi<count($productImageExplode);$pi++){
            $fileNameData= str_replace(" ", "-", $productImageExplode[$pi]);
            if(!empty($productImageExplode[$pi])){
            $filenameS=$bulk_product_folder."/".$fileNameData;
            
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
            
            $main_image = DB::table('product_images')
            ->insert([
            'product_id'=>$insertproduct,
            'image'=>"/".str_replace(" ", "-", $filenameS),
            'bunny_image'=>"/".str_replace(" ", "-", $filenameS),
            'type'=>1       
            ]);
            
            if($pi == 0){
            $update_users=DB::table('product')
                ->where('product_id',$insertproduct)
                ->update(['product_image'=>"/".str_replace(" ", "-", $filenameS),'product_bunny_image'=>"/".str_replace(" ", "-", $filenameS)]);
            }
            }
            }

            //Product Varient Insert
            $product_varient_ids = DB::table('product_varient')
            ->insertGetId([
            'product_id'=>$insertproduct,
            'quantity'=>$quantity,
            'varient_image'=>'N/A',
            'unit'=>$unit,
            'ean'=>rand(100000000,1000000000),
            'base_price'=>$base_price,
            'base_mrp'=>$base_mrp,
            'buying_price'=>$base_mrp,
            'description'=>$description,
            'id'=>1,
            ]);
            
            //Vendor Add Product Insert
            $vendor = DB::table('vendor_products')
            ->insertGetId([
            'product_id'=>$insertproduct,
            'varient_id'=>$product_varient_ids,
            'store_id'=>$vendor_id,
            'is_active'=>1
            ]);  
            
            //Store Add Product Insert
            $vendor = DB::table('store_products')
            ->insertGetId([
            'varient_id'=>$product_varient_ids,
            'store_id'=>$vendor_id,
            'stock'=>1000,
            'mrp'=>$base_mrp,
            'price'=>$base_price,
            'min_ord_qty'=>1,
            'max_ord_qty'=>100,
            'is_active'=>1,
            ]);  
            
            //Product Dynamic Columan Insert
            $prod_details = DB::table('product_details')
            ->insertGetId([
            'product_id' => $insertproduct,
            'field_value' =>'Date', 
            'character_limt' =>'-',
            'field_type' =>'Date',
            ]);
            
            //Product description Insert 
            $prod_row = DB::table('product_rows')
            ->insertGetId([
            'product_rows_name'=>"",  
            'product_id' =>$insertproduct,
            ]);
            
            //Tags Insert
            $tagss = explode(",", $tags);
            foreach($tagss as $tag){
            DB::table('tags')
            ->insertGetId([
            'product_id'=>$insertproduct,
            'tag'=>$tag
            ]);      
            }
            //Filter Insert 
            $occasion = explode(',',$filesop[10]);
            for($i=0;$i<count($occasion);$i++){
            $insertOccasion = DB::table('tbl_product_filter')
            ->insertGetId([
            'product_id'=>$insertproduct,
            'type'=>"occasion",
            'filter_id'=>"occasion-".$occasion[$i],
            ]);
            }
            $age = explode(',',$filesop[11]);
            for($i=0;$i<count($age);$i++){
            $insertage = DB::table('tbl_product_filter')
            ->insertGetId([
            'product_id'=>$insertproduct,
            'type'=>"age",
            'filter_id'=>"age-".$age[$i],
            ]);
            }
            $relation = explode(',',$filesop[13]);
            for($i=0;$i<count($relation);$i++){
            $insertRelation = DB::table('tbl_product_filter')
            ->insertGetId([
            'product_id'=>$insertproduct,
            'type'=>"relationship",
            'filter_id'=>"relationship-".$relation[$i],
            ]);
            }
            $gender = explode(',',$filesop[12]);
            for($i=0;$i<count($gender);$i++){
            $insertGender = DB::table('tbl_product_filter')
            ->insertGetId([
            'product_id'=>$insertproduct,
            'type'=>"gender",
            'filter_id'=>"gender-".$gender[$i],
            ]);
            }
            
            }
            
          }
            $c ++;
		}
  
        //  die();
//         dd([
//     'csv_file' => $request->file('csv_file'),
//     'photo_files' => $request->file('photo'),
//     'all_request_data' => $request->all()
// ]);

        return redirect()->back()->withSuccess(trans($insert.' Product uploaded successfully and '.$failed.' product is failed.'));
         }else
         {
          return redirect()->back()->withErrors(trans('Uploaded image count does not match with csv file.'));   
         }
        
        } else
        {
        return redirect()->back()->withErrors(trans('Kindly select correct csv file for Bulk upload. Please refer sample csv file provided.'));   
        }
        
       
   }
   
    function upload_bulk_product_original(Request $request){
        // dd($request->file('csv_file'), $request->file('photo'));

   
   
        $file=$request->file('csv_file');
        $handle=fopen($request->file('csv_file'),'r');
        while (($filesop = fgetcsv($handle, 100000000, ",")) !== false) {
        // count($line) is the number of columns
        $numcols = count($filesop);
        }
        $img_count=count($request->file('photo'));
        
        if($numcols == 15)
        {
            $j=0;
            $handle=fopen($request->file('csv_file'),'r');
            while (($filesop = fgetcsv($handle, 100000000, ",")) !== false) {
            $j++;
            }   

        if(($j-2) <= $img_count)
         {   
             
            //csv file Upload
            if ($request->hasfile('csv_file')) 
            {
            $image=$request->file('csv_file');
            $filename_csv  = $image->getClientOriginalName();
            $filenamecsv="uploads/csv_file/".$filename_csv;
            if (!file_exists($filenamecsv)) {
            $image->move('uploads/csv_file/', $filename_csv);
            }
            else
            {
            $characters='0123456789abcdefghijklmnopqrstuvwxyz';
            $charactersLength = strlen($characters);
            $randomString = '';
            for ($i = 0; $i < 18; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
            }
            $file_name = $_FILES["csv_file"]["name"];
            $file_tmp = $_FILES["csv_file"]["tmp_name"];
            $ext = pathinfo($file_name, PATHINFO_EXTENSION);
            $filenamecsv = $randomString . '.' . $ext;
            $filename_csv = $filenamecsv; 
            $image->move('uploads/csv_file/', $filename_csv);
            }
            }
            
            $csvinsertid=DB::table('tbl_csv_file')->insertGetId([
            'csv_file'=>$filename_csv,
            'created_date'=>date('Y-m-d H:i:s'),
            'created_by'=>'',
            ]);
            
            # create directory of Year
            $bulk_product_folder = "images/bulk_product/".$csvinsertid;
            # create directory if not exists in upload/ directory
            if(!is_dir($bulk_product_folder)){
            mkdir($bulk_product_folder, 0777);
            }
            
            
            if ($request->hasfile('photo')) 
            {
            foreach ($request->file('photo') as $image)
            {
            $image=$image;
            $filename_c=$image->getClientOriginalName();
            $filename_new = $filename_c;
            
            $filename1= str_replace(" ", "-", $filename_new);
            
            $image->move($bulk_product_folder.'/', $filename1);
            
            $filenameS=$bulk_product_folder.'/'.$filename1;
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

            }//foreach close
            
            }//image close
            

            
            $handle=fopen('uploads/csv_file/'.$filename_csv,'r');
            $c = 1;
            
            $insert=0;
            $failed=0;
            DB::table('tbl_bulk_excelfile_failed')->truncate();
            
            // Define custom error messages
            $customMessages = [
            'cat_id.required' => 'The category ID field is required.',
            'product_name.required' => 'The product name field is required.',
            'product_image.required' => 'The product image field is required.',
            'delivery.required' => 'The delivery field is required.',
            'quantity.required' => 'The quantity field is required.',
            'unit.required' => 'The unit field is required.',
            'base_price.required' => 'The base price field is required.',
            'base_mrp.required' => 'The base MRP field is required.',
            'description.required' => 'The description field is required.',
            'tags.required' => 'The tags field is required.',
            'occasion.required' => 'The occasion field is required.',
            'age.required' => 'The age field is required.',
            'gender.required' => 'The gender field is required.',
            'relation.required' => 'The relation field is required.',
            'vendor.required' => 'The vendor field is required.',
            ];
            
            while (($filesop = fgetcsv($handle, 100000000, ",")) !== false) {
            if($c != 1 && $c != 2)
            {
                
              
                $cat_id =trim($filesop[0]);
                $product_name = trim($filesop[1]);
                $product_image = trim($filesop[2]);
                $delivery = trim($filesop[3]);
                $quantity = trim($filesop[4]);
                $unit = trim($filesop[5]);
                $base_price = trim($filesop[6]);
                $base_mrp = trim($filesop[7]);
                $description = str_replace(',',' ',trim($filesop[8]));
                $tags = trim($filesop[9]);
                $occasion = trim($filesop[10]);
                $age = trim($filesop[11]);
                $gender = trim($filesop[12]);
                $relation = trim($filesop[13]);
                $vendor_id = trim($filesop[14]);
                $filename_check=$product_image;
                //$filePath =$bulk_product_folder."/".$filename_check;
            
            // All filed vadlidation
            
            $validator = Validator::make([
            'cat_id' => $filesop[0],
            'product_name' => $filesop[1],
            'product_image' => $filesop[2],
            'delivery' => $filesop[3],
            'quantity' => $filesop[4],
            'unit' => $filesop[5],
            'base_price' => $filesop[6],
            'base_mrp' => $filesop[7],
            'description' => $filesop[8],
            'tags' => $filesop[9],
            'occasion' => $filesop[10],
            'age' => $filesop[11],
            'gender' => $filesop[12],
            'relation' => $filesop[13],
            'vendor' => $filesop[14],
            ], [
            '*' => 'required', // All fields are required
            ],$customMessages);
            
            if ($validator->fails()) {
            // Handle validation failure for this row
            $errors = $validator->errors()->all();
            $message=2;
            // Log or handle errors as per your requirement
            } else {
            // Data in this row is valid, proceed with processing
            $message=1;
            $errors=array();
            }
            
            //Image exit check
            
            $productImageExplode = explode(',',$filesop[2]);    
            for($pi=0;$pi<count($productImageExplode);$pi++){
            if(!empty($productImageExplode[$pi])){
            $fileNameData= str_replace(" ", "-", $productImageExplode[$pi]);    
            $filenameS=$bulk_product_folder."/".$fileNameData;
            if (file_exists($filenameS)) {
            $message_image=1;
            $errors_image="";
            }else
            {
            $errors_image="The product image must be a valid image file.";    
            $message_image=2;  
            break;
            }
            }else
            {
            $errors_image="The product image must be a valid image file.";    
            $message_image=2;    
            }
            }
            
            //Sub categries check correct
            
            $subcate=$filesop[0];
            $categories = DB::table('categories')->where('cat_id',$subcate)->where('parent','!=','0')->get();
            if(count($categories) == 0)
            {
            $errors_cat="The sub categories must be a valid";    
            $message_cat=2;     
            }else
            {
            $errors_cat="";    
            $message_cat=1;     
            }

            if($message_cat== 2 || $message_image == 2 || $message == 2){
            $failed=$failed+1;    
            $insertproduct = DB::table('tbl_bulk_excelfile_failed')
            ->insertGetId([
            'sub_cat_id' => $filesop[0],
            'product_name' => $filesop[1],
            'product_image' => $filesop[2],
            'delivery' => $filesop[3],
            'quantity' => $filesop[4],
            'unit' => $filesop[5],
            'discounted_price' => $filesop[6],
            'selling_price' => $filesop[7],
            'description' => $filesop[8],
            'tags' => $filesop[9],
            'occasion' => $filesop[10],
            'age' => $filesop[11],
            'gender' => $filesop[12],
            'relation' => $filesop[13],
            'vendor' => $filesop[14], 
            'required_message'=>implode(',',$errors),
            'image_message'=>$errors_image,
            'subcat_message'=>$errors_cat,
            ]);
            }
            else{
            
            $insert=$insert+1;
            //Product Insert 
            
            $insertproduct = DB::table('product')
            ->insertGetId([
            //'brand_id'=>$brand_id,
            'cat_id'=>$cat_id,
            'product_name'=>$product_name,
            'product_image'=>"",
            'thumbnail'=>"",
            'delivery' =>$delivery,
            'id'=>1,
            'hide'=>0
            ]);
            
            //Time Slot Insert
            $timeslot = DB::table('tbl_time_slots')->get();
            foreach($timeslot as $timeslots){
            $prod_time_slot = DB::table('product_time_slots')
            ->insert([
            'product_id'=>$insertproduct,
            'time_slot_id'=>$timeslots->id,         
            ]);
            }
            
            //Product Main Image Insert
            $productImageExplode = explode(',',$filesop[2]);    
            for($pi=0;$pi<count($productImageExplode);$pi++){
            $fileNameData= str_replace(" ", "-", $productImageExplode[$pi]);
            if(!empty($productImageExplode[$pi])){
            $filenameS=$bulk_product_folder."/".$fileNameData;
            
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
            
            $main_image = DB::table('product_images')
            ->insert([
            'product_id'=>$insertproduct,
            'image'=>"/".str_replace(" ", "-", $filenameS),
            'bunny_image'=>"/".str_replace(" ", "-", $filenameS),
            'type'=>1       
            ]);
            
            if($pi == 0){
            $update_users=DB::table('product')
                ->where('product_id',$insertproduct)
                ->update(['product_image'=>"/".str_replace(" ", "-", $filenameS),'product_bunny_image'=>"/".str_replace(" ", "-", $filenameS)]);
            }
            }
            }

            //Product Varient Insert
            $product_varient_ids = DB::table('product_varient')
            ->insertGetId([
            'product_id'=>$insertproduct,
            'quantity'=>$quantity,
            'varient_image'=>'N/A',
            'unit'=>$unit,
            'ean'=>rand(100000000,1000000000),
            'base_price'=>$base_price,
            'base_mrp'=>$base_mrp,
            'buying_price'=>$base_mrp,
            'description'=>$description,
            'id'=>1,
            ]);
            
            //Vendor Add Product Insert
            $vendor = DB::table('vendor_products')
            ->insertGetId([
            'product_id'=>$insertproduct,
            'varient_id'=>$product_varient_ids,
            'store_id'=>$vendor_id,
            'is_active'=>1
            ]);  
            
            //Store Add Product Insert
            $vendor = DB::table('store_products')
            ->insertGetId([
            'varient_id'=>$product_varient_ids,
            'store_id'=>$vendor_id,
            'stock'=>1000,
            'mrp'=>$base_mrp,
            'price'=>$base_price,
            'min_ord_qty'=>1,
            'max_ord_qty'=>100,
            'is_active'=>1,
            ]);  
            
            //Product Dynamic Columan Insert
            $prod_details = DB::table('product_details')
            ->insertGetId([
            'product_id' => $insertproduct,
            'field_value' =>'Date', 
            'character_limt' =>'-',
            'field_type' =>'Date',
            ]);
            
            //Product description Insert 
            $prod_row = DB::table('product_rows')
            ->insertGetId([
            'product_rows_name'=>"",  
            'product_id' =>$insertproduct,
            ]);
            
            //Tags Insert
            $tagss = explode(",", $tags);
            foreach($tagss as $tag){
            DB::table('tags')
            ->insertGetId([
            'product_id'=>$insertproduct,
            'tag'=>$tag
            ]);      
            }
            //Filter Insert 
            $occasion = explode(',',$filesop[10]);
            for($i=0;$i<count($occasion);$i++){
            $insertOccasion = DB::table('tbl_product_filter')
            ->insertGetId([
            'product_id'=>$insertproduct,
            'type'=>"occasion",
            'filter_id'=>"occasion-".$occasion[$i],
            ]);
            }
            $age = explode(',',$filesop[11]);
            for($i=0;$i<count($age);$i++){
            $insertage = DB::table('tbl_product_filter')
            ->insertGetId([
            'product_id'=>$insertproduct,
            'type'=>"age",
            'filter_id'=>"age-".$age[$i],
            ]);
            }
            $relation = explode(',',$filesop[13]);
            for($i=0;$i<count($relation);$i++){
            $insertRelation = DB::table('tbl_product_filter')
            ->insertGetId([
            'product_id'=>$insertproduct,
            'type'=>"relationship",
            'filter_id'=>"relationship-".$relation[$i],
            ]);
            }
            $gender = explode(',',$filesop[12]);
            for($i=0;$i<count($gender);$i++){
            $insertGender = DB::table('tbl_product_filter')
            ->insertGetId([
            'product_id'=>$insertproduct,
            'type'=>"gender",
            'filter_id'=>"gender-".$gender[$i],
            ]);
            }
            
            }
            
          }
            $c ++;
		}
  
        //  die();
//         dd([
//     'csv_file' => $request->file('csv_file'),
//     'photo_files' => $request->file('photo'),
//     'all_request_data' => $request->all()
// ]);

        return redirect()->back()->withSuccess(trans($insert.' Product uploaded successfully and '.$failed.' product is failed.'));
         }else
         {
          return redirect()->back()->withErrors(trans('Uploaded image count does not match with csv file.'));   
         }
        
        } else
        {
        return redirect()->back()->withErrors(trans('Kindly select correct csv file for Bulk upload. Please refer sample csv file provided.'));   
        }
        
       
   }
   
   
      function upload_bulk_productdays(Request $request){
        
        
            $j=0;
            $handle=fopen($request->file('csv_file'),'r');
            while (($filesop = fgetcsv($handle, 1000, ",")) !== false) {
            $j++;
            }    
            

            //csv file Upload
            if ($request->hasfile('csv_file')) 
            {
            $image=$request->file('csv_file');
            $filename_csv  = $image->getClientOriginalName();
            $filenamecsv="uploads/csv_file/".$filename_csv;
            if (!file_exists($filenamecsv)) {
            $image->move('uploads/csv_file/', $filename_csv);
            }
            else
            {
            $characters='0123456789abcdefghijklmnopqrstuvwxyz';
            $charactersLength = strlen($characters);
            $randomString = '';
            for ($i = 0; $i < 18; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
            }
            $file_name = $_FILES["csv_file"]["name"];
            $file_tmp = $_FILES["csv_file"]["tmp_name"];
            $ext = pathinfo($file_name, PATHINFO_EXTENSION);
            $filenamecsv = $randomString . '.' . $ext;
            $filename_csv = $filenamecsv; 
            $image->move('uploads/csv_file/', $filename_csv);
            }
            }
            
            $csvinsertid=DB::table('tbl_csv_file')->insertGetId([
            'csv_file'=>$filename_csv,
            'created_date'=>date('Y-m-d H:i:s'),
            'created_by'=>'',
            ]);
          
            
           

            
            $handle=fopen('uploads/csv_file/'.$filename_csv,'r');
            $c = 1;
            while (($filesop = fgetcsv($handle, 1000, ",")) !== false) {
            if($c != 1)
            {
               
            $product_id = $filesop[0];
            $event_id = explode(',',$filesop[1]);    
                
            for($i=0;$i<count($event_id);$i++){
            $insertproduct = DB::table('tbl_event_product')
            ->insertGetId([
            'event_id'=>$event_id[$i],
            'product_id'=>$product_id,
            'added_on'=>date('Y-m-d H:i:s'),
            ]);
            }
        
        // $product_id = $filesop[0];
        // $Occasion = explode(',',$filesop[1]);
        // $Age = explode(',',$filesop[2]);
        // $Gender = explode(',',$filesop[3]);
        // $Relation = explode(',',$filesop[4]);
    
            /*for($i=0;$i<count($Occasion);$i++){
            $insertproduct = DB::table('tbl_product_filter')
            ->insertGetId([
            'product_id'=>$product_id,
            'type'=>"occasion",
            'filter_id'=>"occasion-".$Occasion[$i],
            ]);
            }
            
            
            for($i=0;$i<count($Age);$i++){
            $insertproduct = DB::table('tbl_product_filter')
            ->insertGetId([
            'product_id'=>$product_id,
            'type'=>"age",
            'filter_id'=>"age-".$Age[$i],
            ]);
            }
            
             for($i=0;$i<count($Relation);$i++){
            $insertproduct = DB::table('tbl_product_filter')
            ->insertGetId([
            'product_id'=>$product_id,
            'type'=>"relationship",
            'filter_id'=>"relationship-".$Relation[$i],
            ]);
            }
            
            for($i=0;$i<count($Gender);$i++){
            $insertproduct = DB::table('tbl_product_filter')
            ->insertGetId([
            'product_id'=>$product_id,
            'type'=>"gender",
            'filter_id'=>"gender-".$Gender[$i],
            ]);
            }*/
            
          }
        $c ++;
		}
        return redirect()->back()->withSuccess(trans('Files fetched successfully'));
   }
   

   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
    

}
