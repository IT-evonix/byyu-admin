<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use Carbon\carbon;
use Auth;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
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
        $title = "Category List";
        $admin_email=Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $per_page = $request->per_page;        
        
        $url_aws = "";
         
        $category = DB::table('categories')
                    ->where('parent',0)
                    ->orderBy('cat_id','DESC')
                    ->paginate(100);
                    
$query=DB::table('categories');

    if ($request->filled('search__title')) {
        $query->where('title', $request->input('search__title'));
    }
    if ($request->filled('search_categoryid')) {
        $query->where('cat_id', $request->input('search_categoryid'));
    }
    if ($request->filled('search_sequence')) {
        $query->where('sequence_list', $request->input('search_sequence'));
    }
    
     $query->where('parent', 0);

if ($request->Export != "Export All") {
    if(!empty($per_page)){
        $category = $query->orderBy('categories.cat_id', 'desc')->paginate($per_page);
    }else{
        $category = $query->orderBy('categories.cat_id', 'desc')->paginate(10);

    }
}

        $adminTopApp =  DB::table('categories')
                  ->get();

        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }
        else{
            $url_aws=url('/').'/';
        }
        if ($request->Export == "Export All") {
            $categoryExport = $query->get();

            // Generate CSV content
            $contents = "SR.NO,TITLE,CAT ID,SEQUENCE\n";
            $i=1;

            foreach ($categoryExport as $category) {
                $contents .= $i . ",";
                $contents .= $category->title . ",";
                // $contents .= $category->image . ",";
                $contents .= $category->cat_id . ",";
                $contents .= $category->sequence_list . "\n";
                $i++;

            }

            $contents = strip_tags($contents);
            header("Content-Disposition: attachment; filename=CategoryList" . date('d-m-Y') . ".csv");
            print $contents;
        }

        if ($request->Export != "Export All") {
            return view('admin.category.index', compact('title', 'admin', 'logo', 'category', 'adminTopApp', 'url_aws','per_page'));
        }


        // return view('admin.category.index', compact('title', "admin", "logo", "category", "adminTopApp", "url_aws"));
    }

    public function AddCategory(Request $request)
    {
        $title = "Add Category";
        $admin_email=Auth::guard('admin')->user()->email;

        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $category = DB::table('categories')
                    ->where('level', 0)
                    ->get();
        $tax =DB::table('tax_types')
             ->get();
        return view('admin.category.add', compact("category", "admin_email", "logo", "admin", "title","tax"));
    }
    
    public function AddNewCategory(Request $request)
    {
        $parent_id = $request->parent_id;
        $cat_id = $request->cat_id;
        $type = $request->type;
        $meta_title=$request->meta_title;
        $meta_description=$request->meta_description;
        $discount_per = (!empty($request->discount_per)) ? ($request->discount_per) : ('0');
        if($type==NULL){
			$type=0;
		}
        $tax=$request->tax;
        if($tax==NULL){
			$tax=NULL;
            $tx_name=NULL;
		}else{
			$tx=DB::table('tax_types')
		   ->where('tax_id',$tax)
		   ->first();
          $tx_name=$tx->name;
		}
        $tax_per =$request->tax_per;
		 if($tax_per==NULL){
			$tax_per=0;
		}
        $category_name = $request->cat_name;
        // $status = 1;
         $status = $request->status !== null ? $request->status : 1;
        $slug = str_replace(" ", '-', $category_name);
        $date=date('d-m-Y');
        $desc = $request->desc;
        $filePath = '';
        if ($desc==null) {
            $desc= $category_name;
        }
        $category = DB::table('categories')
                  ->where('cat_id', $parent_id)
                  ->first();

        $category_image_name = "";

                         
        if ($status=="") {
            $status=0;
        }
  
        if ($category) {
            if ($parent_id==$category->cat_id) {
                if ($category->level==0) {
                    $level = 1;
                } elseif ($category->level==1) {
                    $level = 2;
                }
            }
        } else {
            $level = 0;
        }
        
     
        $this->validate(
            $request,
            [
                    
                    'cat_name' => 'required',
                    'cat_image' => 'required|mimes:jpeg,png,jpg,svg,jfif,webp|max:1000|dimensions:width=600,height=600',
                ],
            [
                    'cat_name.required' => 'Enter category name.',
                    'cat_image.required' => 'Choose category image.',
                    'cat_image.dimensions' => 'Image width and height should be 600 x 600',
                    'cat_image.mimes' => 'The image must be a file of type: jpeg,png,jpg,svg,jfif,webp.',
                    'cat_image.max' => 'Maximum image size should not more than 1 mb',
                ]
        );

        

        

        if ($request->hasFile('cat_image')) {
            $category_image = $request->cat_image;
            $fileName = $category_image->getClientOriginalName();
            $fileName = str_replace(" ", "-", $fileName);
           

           if($this->storage_space != "same_server"){
                $category_image_name = $category_image->getClientOriginalName();
                $category_image = $request->file('cat_image');
                $filePath = '/category/'.$category_image_name;
                Storage::disk($this->storage_space)->put($filePath, fopen($request->file('cat_image'), 'r+'), 'public');
            }
            else{
           
            $category_image->move('images/category/'.$date.'/', $fileName);
            $filePath = 'images/category/'.$date.'/'.$fileName;
            
            $filenameS='images/category/'.$date.'/'.$fileName;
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
            $category_image = 'N/A';
        }
        
        if($level == 0)
        {
            $categoriess = DB::table('categories')
            ->where('level', '0')
            ->orderBy('sequence_list','DESC')
            ->first();
            $sequence_list= $request->sequence_list;
        }else
        {
            $sequence_list='';
        }
        
                $insertCategory = DB::table('categories')
                ->insertGetId([
                'parent'=>$parent_id,
                'title'=>$category_name,
                'slug'=>$slug,
                'level'=>$level,
                'image'=>$filePath,
                'status'=>$status,
                'description'=>$desc,
                'tax_type'=>$type,
                'tx_id'=>$tax,
                'tax_per'=>$tax_per,
                'tax_name'=>$tx_name,
                'discount_per'=>$discount_per,
                'sequence_list'=>$sequence_list,
                'meta_title'=>$meta_title,
                'meta_description'=>$meta_description,
                'from_date'=>$request->from_date,
                'to_date'=>$request->to_date,
                ]);
        
        if ($insertCategory) {
            
        // $updatelists = DB::table('categories')
        // ->where('cat_id', $insertCategory)
        // ->update([
        // 'order_list'=>$insertCategory]);
        
            return redirect()->back()->withSuccess(trans('keywords.Added Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
        }
    }
    
    public function EditCategory(Request $request)
    {
        $category_id = $request->category_id;
        $title = "Edit Category";
        $admin_email=Auth::guard('admin')->user()->email;;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')
                ->where('set_id', '1')
                ->first();
        $category = DB::table('categories')
                    ->where('level', 0)
                    ->orWhere('level', 1)
                    ->where('cat_id', '!=', $category_id)
                    ->get();
                    
        $cat=  DB::table('categories')
            ->where('cat_id', $category_id)
            ->first();
            
        if($this->storage_space != "same_server"){
           $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        }          
        else{
            $url_aws=url('/').'/';
        } 
            $tax =DB::table('tax_types')
             ->get();      
 
        return view('admin.category.edit', compact("category", "admin_email", "admin", "logo", "cat", "title","url_aws","tax"));
    }

    public function UpdateCategory(Request $request)
    {
        $category_id = $request->category_id;
        $sequence_list = $request->sequence_list;
        $meta_title=$request->meta_title;
        $meta_description=$request->meta_description;
        $discount_per = (!empty($request->discount_per)) ? ($request->discount_per) : ('0');
        $type = $request->type;
        if($type==NULL){
        $type=0;
        }
        $tax=$request->tax;
        if($tax==NULL){
        $tax=NULL;
        $tx_name=NULL;
        }else{
        $tx=DB::table('tax_types')
        ->where('tax_id',$tax)
        ->first();
        $tx_name=$tx->name;
        }
        $tax_per =$request->tax_per;
        if($tax_per==NULL){
        $tax_per=0;
        }
        $parent_id = $request->parent_id;
        $category_name = $request->cat_name;
        $status = $request->status;
        $slug = str_replace(" ", '-', $category_name);
        $date=date('d-m-Y');
        $desc = $request->desc;
        if ($desc==null) {
        $desc= $category_name;
        }
        
        $category_image_name = "";
        $filePath = "";
        
        $category = DB::table('categories')
        ->where('cat_id', $parent_id)
        ->first();
        
        // if ($status=="") {
        // $status=0;
        // }
        
        if ($category) {
        if ($parent_id==$category->cat_id) {
        if ($category->level==0) {
        $level = 1;
        } elseif ($category->level==1) {
        $level = 2;
        }
        }
        } else {
        $level = 0;
        }
        
        
        
        
        $this->validate(
        $request,
        [
        
        'cat_name' => 'required',
        ],
        [
        'cat_name.required' => 'Enter category name.', 
        ]
        );
        
        $getCategory = DB::table('categories')
        ->where('cat_id', $category_id)
        ->first();
        
        $image = $getCategory->image;
        
        if ($request->hasFile('cat_image')) {
        
        $this->validate(
            $request,
            [
                    
                    'cat_image' => 'required|mimes:jpeg,png,jpg,svg,jfif,webp|max:1000|dimensions:width=600,height=600',
                ],
            [
                    'cat_image.required' => 'Choose category image.',
                    'cat_image.dimensions' => 'Image width and height should be 600 x 600',
                    'cat_image.mimes' => 'The image must be a file of type: jpeg,png,jpg,svg,jfif,webp.',
                    'cat_image.max' => 'Maximum image size should not more than 1 mb',
                ]
        );
        
        
        $category_image = $request->cat_image;
        $category_image_name = $category_image->getClientOriginalName();
        $category_image = $request->file('cat_image');
        
        
        
        
        if($this->storage_space != "same_server"){
        $url_aws =  rtrim(Storage::disk($this->storage_space)->url('/'),"/");
        $filePath = '/category/'.$category_image_name;
        Storage::disk($this->storage_space)->delete($url_aws.$getCategory->image);
        Storage::disk($this->storage_space)->put($filePath, fopen($request->file('cat_image'), 'r+'), 'public');
        }
        else {
        $fileName = $category_image->getClientOriginalName();
        $fileName = str_replace(" ", "-", $fileName);
        $category_image->move('images/category/'.$date.'/', $fileName);
        $category_image_name = $category_image->getClientOriginalName();
        $filePath = '/images/category/'.$date.'/'.$fileName;
        
            $filenameS='images/category/'.$date.'/'.$fileName;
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
        $filePath = $image;
        }
        $tx=DB::table('tax_types')
        ->where('tax_id',$tax)
        ->first();
        
        if($status == 3){
            DB::table('categories')
            ->where('parent', $category_id)
            ->update(['status'=>3]);
        }else if($status == 1 || $status == 2){
             DB::table('categories')
            ->where('parent', $category_id)
            ->update(['status'=>1]);
        }
        
        $insertCategory = DB::table('categories')
        ->where('cat_id', $category_id)
        ->update([
        'parent'=>$parent_id,
        'title'=>$category_name,
        'slug'=>$slug,
        'level'=>$level,
        'image'=>$filePath,
        'status'=>$status,
        'description'=>$desc,
        'tax_type'=>$type,
        'tx_id'=>$tax,
        'tax_per'=>$tax_per,
        'tax_name'=>$tx_name,
        'discount_per'=>$discount_per,
        'sequence_list'=>$sequence_list,
        'meta_title'=>$meta_title,
        'meta_description'=>$meta_description,
        'from_date'=>$request->from_date,
        'to_date'=>$request->to_date,
        ]);
        
    //all subcategory & all store updates prices
    
    
    // if($discount_per !='' && !empty($discount_per))
    // {
    
       
        if($parent_id == 0){
        $getsubCategory=DB::table('categories')
        ->where('parent', $category_id)
        ->get();
        }else
        {
        $getsubCategory=DB::table('categories')
        ->where('cat_id', $category_id)
        ->get();  
        }
        
        foreach($getsubCategory as $getsubCat)
        {
            $cat_id=$getsubCat->cat_id;
            
            // $Updatecategoryss = DB::table('categories')
            // ->where('cat_id', $cat_id)
            // ->update(['discount_per'=>$discount_per]);
            
            $getproduct=DB::table('product')
            ->where('cat_id', $cat_id)
            ->get();
            
            foreach($getproduct as $getpro)
             {
                $product_id=$getpro->product_id; 
                
                $getproductvarient=DB::table('product_varient')
                ->where('product_id', $product_id)
                ->get();
                
                foreach($getproductvarient as $getprovarient)
                {
                    $varient_id=$getprovarient->varient_id;
                    $base_mrp=$getprovarient->base_mrp;
                    $base_price=$getprovarient->base_price;
                    $getstoreproducts=DB::table('store_products')
                    ->where('varient_id', $varient_id)
                    ->get();
                    
                    
                    
                    foreach($getstoreproducts as $getstoreprod)
                    {
                        $p_id=$getstoreprod->p_id;
                        $price_dis=$base_price*$discount_per/100;
                        $price_upt=$base_price-$price_dis;
    
                        // $Updatestoreproducts = DB::table('store_products')
                        // ->where('p_id', $p_id)
                        // ->update(['price'=>$price_upt,'mrp'=>$base_mrp]);
                         
                    }
                    
                    
                }
                
             }

        }
   // }
       
         
        
        
        if ($insertCategory) {
        return redirect()->back()->withSuccess(trans('keywords.Updated Successfully'));
        } else {
        return redirect()->back()->withErrors(trans('keywords.Already Updated'));
        }
    }
    
    
    
    public function DeleteCategory(Request $request)
    {
        $category_id=$request->category_id;

        $delete=DB::table('categories')->where('cat_id', $request->category_id)->delete();
        if ($delete) {
            $deleteproduct=DB::table('product')
          ->where('cat_id', $request->category_id)->delete();
          
            $deletechild=DB::table('categories')
          ->where('parent', $request->category_id)->delete();
            return redirect()->back()->withSuccess(trans('keywords.Deleted Successfully'));
        } else {
            return redirect()->back()->withErrors(trans('keywords.Nothing to Update'));
        }
    }
}
