@extends('admin.layout.app')

    <link href="{{url('assets/css/multiselect.css')}}" rel="stylesheet"/>
    <script src="{{url('assets/js/multiselect.min.js')}}"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.js"></script>
    <script src="https://code.jquery.com/jquery-3.4.1.js" type="text/javascript"></script>
    <script src="https://unpkg.com/@mapbox/mapbox-sdk/umd/mapbox-sdk.min.js"></script>
    <!-- vendor css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- summernote -->
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <!-- end -->
<style>
/* example of setting the width for multiselect */
#testSelect1_multiSelect {
width: 100%;
}
.multiselect-wrapper .multiselect-list {
padding: 5px;
min-width: 17%;
}

.btn {
  background-color: DodgerBlue!important;
  border: none;
  color: white!important;
  padding: 12px 16px;
  font-size: 16px;
  cursor: pointer;
}
.btn:hover {
  background-color: RoyalBlue;
}
/*summernote style*/
li {
    list-style-type: disc !important;
}
ol li {
    list-style-type: decimal !important;
}


</style>
      <!-- end vendor -->
  @section ('content')
 <div class="container-fluid">
          <div class="row">
            <div class="col-lg-12">
                @if (session()->has('success'))
               <div class="alert alert-success">
                @if(is_array(session()->get('success')))
                        <ul>
                            @foreach (session()->get('success') as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                        @else
                            {{ session()->get('success') }}
                        @endif
                    </div>
                @endif
                 @if (count($errors) > 0)
                  @if($errors->any())
                    <div class="alert alert-danger" role="alert">
                      {{$errors->first()}}
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">×</span>
                      </button>
                    </div>
                  @endif
                @endif
                </div>
            <div class="col-md-12">
              <div class="card">
                <div class="card-header card-header-primary">
                  <h4 class="card-title">{{ __('keywords.Add Product')}}</h4>


                </div>
                <form  id="form" class="forms-sample" action="{{route('UpdateProduct', $product->product_id)}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}
                <div class="card-body">

                    <div class="row">

                        <!--<div class="col-md-2">-->
                        <!--  <div class="form-group">-->

                        <!--    <label class="bmd-label-floating">Product Type</label>-->
                        <!--    <select name="id" class="form-control degree-selected" required>-->
                        <!--      <option disabled selected value="">Select Type</option>-->

                        <!--      @foreach($product_typ as $typ)    -->
                        <!--      <option value="{{$typ->id}}"  @if($typ->id ==$product->id)selected @endif >-->
                        <!--        {{$typ->product_type_name}}</option>-->
                        <!--      @endforeach-->
                        <!--    </select>-->
                        <!--  </div>-->
                        <!--</div>-->
                        <!-- input box -->
                        <!-- end input box -->
                        <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Category')}}<span style="color: red">*</span></label>

                        <select name="main_cat" class="form-control" onchange="getSubcategory(this.value);" id="category_id" required>
                        <option value="">Select Category</option>
                        @foreach($cate as $categorys)
                        <option value="{{$categorys->cat_id}}">{{$categorys->title}}</option>
                        @endforeach
                        </select>
                        <script type="text/javascript">
                        document.getElementById('category_id').value="{{$maincategory->parent}}";
                        </script>
                        </div>
                      </div>

                        <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('Subcategory')}}<span style="color: red">*</span></label>
                          <select name="cat_id" class="form-control" id="subcategory_id" required>
                            <option value="">Select Subcategory</option>
                            @foreach($subcategory as $subbb)
                            <option value="{{$subbb->cat_id}}">{{$subbb->title}}</option>
                            @endforeach
                          </select>
                           <script type="text/javascript">
                            document.getElementById('subcategory_id').value="{{$product->cat_id}}";
                            </script>
                        </div>
                      </div>

                    <div class="col-md-4">
                    <div class="form-group">
                    <label class="bmd-label-floating">{{ __('Special Days')}} <span style="color: red">*</span><b>(Product will be visible in selected occasion on frontend product listing page)</b></label>
                    <select name="event_id[]" id="testSelect1" class="form-control" multiple >
                    @foreach($eventslist as $eventslists)
                    <option value="{{$eventslists->id}}" <?php foreach($events_products_list as $eventsproductslist) { if($eventsproductslist->event_id == $eventslists->id) { ?> selected <?php }  } ?>>{{$eventslists->event_name}} ( {{ucwords($eventslists->event_type)}} ) </option>
                    @endforeach
                    </select>
                    </div>
                    </div>

 <?php //echo "<pre>";print_r($occasion_products_list);echo "</pre>";  ?>
                      <!-- <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Type')}}</label>
                          <select name="type" class="form-control" required>
                              <option disabled selected value="">{{ __('keywords.Select')}} {{ __('keywords.Type')}}</option>
                              <option value="Regular">{{ __('keywords.Regular')}}</option>
                              <option value="In Season">{{ __('keywords.In Season')}}</option>

                          </select>
                        </div>
                      </div> -->

                    </div>

                     <div class="row">
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Product')}} {{ __('keywords.Name')}} <span style="color: red">*</span></label>
                          <input type="text" name="product_name" class="form-control"  value="{{$product->product_name}}"  required>
                        </div>
                      </div>
                      
                      
                    <div class="col-md-4">
                    <div class="form-group" style="width: 200px;">
                    <label class="bmd-label-floating" style="display: block; margin-bottom: 5px;">{{ __('Egg/Eggless') }}</label>
                    <select name="varient[]" id="testSelectnew1" class="form-control" multiple style="width: 100%;">
                    @php
                    $selectedvarient = explode(',', $product->varient);
                    @endphp
                    <option value="egg" {{ in_array('egg', $selectedvarient) ? 'selected' : '' }}>Egg</option>
                    <option value="eggless" {{ in_array('eggless', $selectedvarient) ? 'selected' : '' }}>Eggless</option>
                    </select>
                    </div>
                    </div>
                    
                    <div class="col-md-4">
                    <div class="form-group" style="width: 200px;">
                    <label class="bmd-label-floating" style="display: block; margin-bottom: 5px;">{{ __('Add Flavour/Color') }}</label>
                    <select name="flavours[]" id="testSelectnew" class="form-control" multiple style="width: 100%;">
                    @php
                    $selectedFlavours = explode(',', $product->flavour);
                    @endphp
                    @foreach($flavours as $flavour)
                    <option value="{{ $flavour->id }}"
                    {{ in_array($flavour->id, $selectedFlavours) ? 'selected' : '' }}>
                    {{ $flavour->name }}
                    </option>
                    @endforeach
                    </select>
                    </div>
                    </div>
                      
                    <div class="col-md-4">
                    <div class="form-group">
                    <label class="bmd-label-floating" style="display: block; margin-bottom: 5px;">Choose Name</label>
                    <select name="flavour_name" id="flavour_name" class="form-control">
                    <option value="">Select Choose Name</option>        
                    <option value="Colour">Colour</option>
                    <option value="Flavour">Flavour</option>
                    </select>
                    <script type="text/javascript">
                    document.getElementById('flavour_name').value="{{$product->flavour_name}}";
                    </script>
                    </div>
                    </div>
                     <div class="col-md-4">
                        	<div class="form-group" style="width: 200px;">
                        		<label class="bmd-label-floating" style="display: block; margin-bottom: 5px;">Choose Plant Options</label>
                        		<select name="plant_name" id="plant_name" class="form-control">
                        			<option value="">Select Type</option>        
                        			@foreach($plantsFilter  as $plant)
										
											<option value="{{$plant->id}}" {{ $product->plant_id == $plant->id ? 'selected' : '' }}>{{$plant->type}}</option>
										
									@endforeach
                        		</select>
                        	</div>
                        </div>
						 
						 <div class="col-md-4">
                        	<div class="form-group" style="width: 200px;">
                        		<label class="bmd-label-floating" style="display: block; margin-bottom: 5px;">Choose Packaging Options</label>
                        		<select name="Packaging_name" id="Packaging_name" class="form-control">
                        			<option value="">Select Type</option>        
                        			@foreach($packagingFilter  as $pack)
									<option value="{{$pack->id}}" {{ $product->packaging_id == $pack->id ? 'selected' : '' }}>{{$pack->type}}</option>
									@endforeach
                        		</select>
                        	</div>
                        </div>
                      
  
                      <!-- <div class="col-md-6">-->
                      <!--  <div class="form-group">-->
                      <!--    <label class="bmd-label-floating">{{ __('keywords.Quantity')}}</label>-->
                      <!--    <input type="number" name="quantity" class="form-control"  value="{{$product->quantity}}" required>-->
                      <!--  </div>-->
                      <!--</div>-->
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Tags')}}<span style="color: red">*</span><b>(Used for Search Functionality In Frontend)</b></label>
                          <input type="text" data-role="tagsinput" class="form-control" name="tags">
                          <br>
                          <strong>Tags:</strong>
                          @foreach($tags as $tagssss)

                          @if($tagssss->product_id == $product -> product_id)
                          <input type="hidden" name="old_tag[]" value="{{$tagssss->tag_id}}">
                          <button class="btn" type="button" id="button{{$tagssss->tag_id}}">{{$tagssss->tag}}<i class="fa fa-close" onclick="deleteItem(this, {{$tagssss->tag_id}});" style="margin-left:30px"></i></button>
                          @endif
                          @endforeach
                        </div>
                      </div>
                    </div>
                     <div class="row">
                      <!--<div class="col-md-6">-->
                      <!--  <div class="form-group">-->
                      <!--    <label class="bmd-label-floating">{{ __('keywords.Unit')}} (G/KG/Ltrs/Ml)</label>-->
                      <!--    <input type="text" name="unit" class="form-control" title="KG/G/Ltrs/Ml etc"  value="{{$product->unit}}">    -->
                      <!--  </div>-->
                      <!--</div>-->
                      <!--<div class="col-md-6">-->
                      <!--  <div class="form-group">-->
                      <!--    <label class="bmd-label-floating">Bar Code</label>-->
                      <!--    <input type="text" name="ean" class="form-control"  value="{{$product->ean}}" required>-->
                      <!--  </div>-->
                      <!--</div>-->
                    </div>

                    <!--<div class="row">-->
                    <!--   <div class="col-md-6">-->
                    <!--    <div class="form-group">-->
                          <!--<label class="bmd-label-floating">{{ __('keywords.MRP')}}</label>-->

                    <!--      <label class="bmd-label-floating">Selling Price</label>-->
                    <!--      @foreach($admin_details as $admin_prd)-->
                    <!--      <input type="number" step="0.01" name="mrp" class="form-control" value="{{$admin_prd->base_mrp}}" required>-->
                    <!--      @endforeach-->
                    <!--    </div>-->
                    <!--  </div>-->
                    <!--    <div class="col-md-6">-->
                    <!--    <div class="form-group">-->
                          <!--<label class="bmd-label-floating">{{ __('keywords.Price')}}</label>-->
                    <!--      <label class="bmd-label-floating">Discounted Price</label>-->
                    <!--      @foreach($admin_details as $admin_prd)-->
                    <!--      <input type="number" step="0.01" name="price" class="form-control" value="{{$admin_prd->base_price}}" required>-->
                    <!--      @endforeach-->
                    <!--    </div>-->
                    <!--  </div>      -->
                    <!--</div>-->


                     <div class="row">

                      <div class="col-md-6">
                        <div id="imagePreview"><img src="{{$url_aws.$product->product_image}}" alt="image" name="old_image" style="width:100px;height:100px; border-radius:50%"></div>
                        <label class="bmd-label-floating">{{ __('keywords.Main')}} {{ __('keywords.Product')}} {{ __('keywords.Image')}}<span style="color: red">*</span> <b>({{ __('Accepted formats:jpg, jpeg, png, jfif. Max Size:1000 KB,Dimension:600 px x 600 px')}})</b></label>
                        <div class="custom-file">
                          <input type="file" class="custom-file-input" id="customFile" name="product_image" accept="image/png, image/jpeg, image/webp,image/jpg">
                          <label class="custom-file-label" for="customFile">Choose file</label>
                        </div>
                         <div id="validationmainimg" style="color: red;"></div>
                      </div>

                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('Product Sequence')}} <span style="color: red">*</span></label>
                          <input type="text" name="prodcutsequence" class="form-control"  value="{{$product->prodcutsequence}}"  >
                        </div>
                      </div>


                    </div>

                     <div class="row">
                      <div class="col-md-12">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('Product Description')}} <span style="color: red">*</span></label>
                          <textarea id="summernote" name="description" class="form-control">{{$product->description}}</textarea>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                     <div class="col-md-4">
                      <div class="form-group">
                       <div id="imagePreview1" style="display: flex;float: left;">
                        @foreach($images as $im)
                        <div class="other-images"><img src="{{$url_aws.$im->image}}" alt="image" style="width:50px;height:50px; border-radius:50%;border:2px solid black;float: left;">
                        <button type="button" class="btn-img-remove" class="mt-4 mr-2" data-image-id="{{$im->image_id}}"><i class="fa fa-trash"></i></button></div>
                        @endforeach
                      </div>
                       <label class="bmd-label-floating"> {{ __('keywords.Product')}} {{ __('keywords.Images')}}  <b>({{ __('Accepted formats:jpg, jpeg, png, jfif. Max Size:1000 KB,Dimension:600 px x 600 px')}})</b></label>
                       <div class="custom-file">
                        <input type="file" class="custom-file-input" id="customFile1" name="images[]" accept="image/png, image/jpeg, image/webp,image/jpg" style="width:100vw;max-width:100%;white-space: normal;word-wrap: break-word;" multiple/>
                        <label class="custom-file-label" for="customFile1">Choose file</label>
                      </div>
                    </div>
                    <input type="hidden" name="delete_image_id[]" class="delete_image_id">
                     <div id="validationimg" style="color: red;"></div>
                  </div>

                  <div class="col-md-4">
                    <div class="form-group">
                      <label class="bmd-label-floating">{{ __('Vendor')}} <span style="color: red">*</span></label><br><br>
                      <select id='store_id' name="store_id"  class="form-control" >
                        <option value=""> Select Vendor</option>
                        @foreach($store as $storess)
                        <option value="{{$storess->id}}">{{$storess->store_name}}</option>
                        @endforeach
                      </select>
                    </div>
                    <script type="text/javascript">
                    document.getElementById('store_id').value="<?php echo @$vendor_productss->store_id;?>";
                    </script>
                    <div id="validationMessage" style="color: red;"></div>
                  </div>

                    <!--<div class="col-md-4">-->
                    <!--    <div class="form-group">-->
                    <!--      <label class="bmd-label-floating">{{ __('keywords.Price')}}</label>-->
                    <!--      <label class="bmd-label-floating">Earliest Delivery <span style="color: red">*</span><b>(1 for Express,2 for Same Day,3 for Next Day)</b></label>-->
                    <!--      <input type="number"  name="delivery" class="form-control" value="{{$product->delivery}}" required>-->
                    <!--    </div>-->
                    <!--  </div>-->
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="bmd-label-floating">Select Delivery Type <span style="color: red">*</span><b>(1 for Express, 2 for Same Day, 3 for Scheduled Day)</b></label>
                            <select name="delivery" class="form-control" required>
                                <option value="">Select Delivery</option>
                                <option value="1" {{ $product->delivery == 1 ? 'selected' : '' }}>Express</option>
                                <option value="2" {{ $product->delivery == 2 ? 'selected' : '' }}>Same Day</option>
                                <option value="3" {{ $product->delivery == 3 ? 'selected' : '' }}>Scheduled Day</option>
                            </select>
                        </div>
                    </div>

                </div>
                                 

                <!-- DELIVERY INFORMATION -->
                <br><br>
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label class="bmd-label-floating">{{ __('Delivery Information')}}</label>
                      <textarea id="summernote1" name="product_rows_name">{!! $product->product_rows_name !!}</textarea>
                    </div>
                  </div>
                </div>
                
                <div class="row col-md-12 mb-2">
                <b>(Product will be visible for selected filters on product listng page) </b>   
                </div>  

                <div class="row">
                <div class="col-md-6">
                <div class="form-group">
                <label class="bmd-label-floating">{{ __('Select Age Filter')}}</label>
                <select name="product_filter[]" id="testSelect3" class="form-control" multiple >
                @foreach($search_age as $searchage)
                <?php $data="age-".$searchage->id; ?>
                <option value="age-{{$searchage->id}}" <?php foreach($age_products_list as $ageproductslist) { if($ageproductslist->filter_id == $data) { ?> selected <?php }  } ?>>{{$searchage->min_age}} to {{$searchage->max_age}}</option>
                @endforeach
                </select>
                </div>
                </div>

                <div class="col-md-6">
                <div class="form-group">
                <label class="bmd-label-floating">{{ __('Select Gender Filter')}}</label>
                <select name="product_filter1[]" id="testSelect4" class="form-control" multiple >
                 @foreach($search_gender as $searchgender)
                <?php $data="gender-".$searchgender->id; ?>
                <option value="gender-{{$searchgender->id}}" <?php foreach($gender_products_list as $genderproductslist) { if($genderproductslist->filter_id == $data) { ?> selected <?php }  } ?>>{{$searchgender->name}}</option>
                @endforeach
                </select>
                </div>
                </div>


                <div class="col-md-6">
                <div class="form-group">
                <label class="bmd-label-floating">{{ __('Select Occasion Filter')}}</label>
                <select name="product_filter2[]" id="testSelect5" class="form-control" multiple >
                  @foreach($search_occasion as $searchoccasion)
                <?php $data="occasion-".$searchoccasion->id; ?>
                <option value="occasion-{{$searchoccasion->id}}" <?php foreach($occasion_products_list as $occasionproductslist) { if($occasionproductslist->filter_id == $data) { ?> selected <?php }  } ?>>{{$searchoccasion->name}}</option>
                @endforeach
                </select>
                </div>
                </div>

                <div class="col-md-6">
                <div class="form-group">
                <label class="bmd-label-floating">{{ __('Select Relation Filter')}}</label>
                <select name="product_filter3[]" id="testSelect6" class="form-control" multiple >
                @foreach($search_relationship as $searchrelationship)
                <?php $data="relationship-".$searchrelationship->id; ?>
                <option value="relationship-{{$searchrelationship->id}}" <?php foreach($relationship_products_list as $relationshipproductslist) { if($relationshipproductslist->filter_id == $data) { ?> selected <?php }  } ?>>{{$searchrelationship->name}}</option>
                @endforeach
                </select>
                </div>
                </div>
                
                <!--<div class="col-md-4">-->
                <!--<div class="form-group">-->
                <!--<label class="bmd-label-floating">Delivery Charges</label>-->
                <!--<input type="number"  id="delivery_charges" name="delivery_charges" value="{{$product->delivery_charges}}"  class="form-control" />-->
                <!--</div>-->
                <!--</div> -->

                </div>







                <!-- end -->
                    <!-- dyanmic row -->
                    <br>
                    <div class="row col-md-12 mb-2">
                <b>(You can ask detail to user on product detail page to customize it for e.g. To customize mug you can ask user to upload pictures) </b>   
                </div> 
                    <!--<br><br>-->

                    <div class="table-responsive overflow-content" >
                    <!--<br><br>-->
                    <table class="table hide" id="table" style="">
                    <thead>
                     <th colspan="8"><center><b>DYNAMIC FIELD</b></center></th>
                    </thead>
                    <thead>
                        <th>Sr.No</th>
                        <th>Type</th>
                        <th>Name</th>
                        <th>Character Limit</th>
                    </thead>
                   <tbody>
                    <tr>
                    <td>1</td>
                    <td><input class="form-control" type="text" name="field_type[]" value="Date" readonly placeholder="Limit"></td>
                    <td><input type="text" class="form-control" name="field_value[]" value="<?php echo @$prod_date->field_value;?>" placeholder="header" ></td>
                    <td><input class="form-control" type="text" name="character_limt[]" value="<?php echo @$prod_date->character_limt;?>" placeholder="Limit" readonly>
                    <input type="hidden" name="row_id" id="row_id" value="<?php echo 2+count($prod_detailss);?>"></td>
                    </tr>

                    <!-- time row -->
                    <tr style="display:none;">
                    <td>2</td>
                    <td><input class="form-control" type="text" readonly name="field_type1" value="Time" placeholder=""></td>
                    <td><select name="timeslotss[]" class="form-control"  id='testSelect2' multiple>
                    @foreach($prod_solt1 as $time)
                    <option value="{{$time->id}}" <?php if(!empty($slottimeprod) > 0 ) { foreach($slottimeprod as $varientprod) {
                    if($varientprod->time_slot_id == $time->id) {  ?> selected="selected" <?php }  } } ?> >{{$time->time_slots}}</option>
                    @endforeach
                    </select><div id="validationMessage1" style="color: red;"></div></td>
                    <td><input class="form-control" type="text" name="characterlimt2" id="character_limt1" value="-" placeholder="Limit" readonly></td>
                    </tr>
                    <!-- end row -->
                    <?php $i=3; ?>
                    @foreach($prod_detailss as $proddetailss)
                    <tr>
                    <td>{{$i}}</td>
                    <td><input class="form-control" type="text" name="field_type[]" value="{{$proddetailss->field_type}}" readonly placeholder="Limit" readonly></td>
                    <td><input type="text" class="form-control" name="field_value[]" value="{{$proddetailss->field_value}}" placeholder="header" ></td>
                    <td><input class="form-control" type="text" name="character_limt[]" value="{{$proddetailss->character_limt}}" placeholder="Limit" >
                    <input type="hidden" name="row_id" id="row_id" value="2"></td>
                    </tr>
                    <?php $i++; ?>
                    @endforeach

                    </tbody>
                    </table>
                    <button type="button" onclick="addrow()" class="btn btn-primary pull-center">Add Row</button>
                    <button type="button" onclick="deleterow()" class="btn btn-primary pull-center ml-2">Delete Row</button><br><br><br>
                    </div>
                    
                    <div class="row">
                     <div class="col-md-6">
                       <div class="form-group">
                            <label class="bmd-label-floating">Meta Title <span style="color: red">*</span></label>
                            <input type="text"  name="meta_title" class="form-control" placeholder='Meta Title' value="{{ $product->meta_title }}">
                          </div>
                     </div>
                     <div class="col-md-6">
                       <div class="form-group">
                            <label class="bmd-label-floating">Meta Description <span style="color: red">*</span></label>
                            <textarea name="meta_description" class="form-control" placeholder='Meta Description' value="{{ $product->meta_description }}"></textarea>
                          </div>
                     </div>
                   </div>
                    

                     <!-- End Row -->
                    <br>
                    <button type="submit" class="btn btn-primary pull-center">{{ __('keywords.Submit')}}</button>
                    <a href="{{route('productlist')}}" class="btn">{{ __('keywords.Close')}}</a>
                    <div class="clearfix"></div>
                  </form>
                </div>
              </div>
            </div>
      </div>
          </div>


 <script>
  
  
  
    </script>
    <script>
function deleteItem(buttonElement, tag_id) {
  // Remove the button element from the DOM
  buttonElement.parentElement.remove();

  // Remove the corresponding value from the old_tag[] input
  removeValueFromOldTagsInput(tag_id);
}

function removeValueFromOldTagsInput(tag_id) {
  var oldTagsInputs = document.getElementsByName('old_tag[]');
  for (var i = 0; i < oldTagsInputs.length; i++) {
    if (oldTagsInputs[i].value == tag_id) {
      // Remove the input element with the matching value
      oldTagsInputs[i].remove();

      // Optionally, you can break out of the loop if you expect only one matching value.
      // break;
    }
  }
}


</script>


          <script>
            $('#summernote').summernote({
              placeholder: 'Hello stand alone ui',
              tabsize: 2,
              height: 120,
              toolbar: [
              ['style', ['style']],
              ['font', ['bold', 'underline', 'clear']],
              ['color', ['color']],
              ['para', ['ul', 'ol', 'paragraph']],
              ['table', ['table']],
              ['insert', ['link', 'picture', 'video']],
              ['view', ['fullscreen', 'codeview', 'help']]
              ]
            });
          </script>

          <script>
            $('#summernote1').summernote({
              placeholder: 'Delivery Information',
              tabsize: 2,
              height: 120,
              toolbar: [
              ['style', ['style']],
              ['font', ['bold', 'underline', 'clear']],
              ['color', ['color']],
              ['para', ['ul', 'ol', 'paragraph']],
              ['table', ['table']],
              ['insert', ['link', 'picture', 'video']],
              ['view', ['fullscreen', 'codeview', 'help']]
              ]
            });
          </script>

          <script type="text/javascript">

          </script>

          <!-- validation for description -->
          <!-- end -->
<!-- multiple select validation -->
   <script>
       document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('form');
    const selectBox = document.getElementById('testSelect1');
    const validationMessage = document.getElementById('validationMessage');

    const selectBox1 = document.getElementById('testSelect2');
    const validationMessage1 = document.getElementById('validationMessage1');

    const selectBox3 = document.getElementById('testSelect3');
    const validationMessage3 = document.getElementById('validationMessage3');
    
    const selectBoxnew = document.getElementById('testSelectnew');
    const validationMessagenew = document.getElementById('validationMessagenew');
    
     const selectBoxnew1 = document.getElementById('testSelectnew1');
    const validationMessagenew1 = document.getElementById('validationMessagenew1');

    const selectBox4 = document.getElementById('testSelect4');
    const validationMessage4 = document.getElementById('validationMessage4');

    const selectBox5 = document.getElementById('testSelect5');
    const validationMessage5 = document.getElementById('validationMessage5');

    const selectBox6 = document.getElementById('testSelect6');
    const validationMessage6 = document.getElementById('validationMessage6');

    // form.addEventListener('submit', function (event) {
    //     if (selectBox.selectedOptions.length === 0) {
    //         validationMessage.innerHTML = '* Please select at least one vendor.';
    //         event.preventDefault();
    //     } else {
    //         validationMessage.innerHTML = '';
    //     }
    // });

    // form.addEventListener('submit', function (event) {
    //     if (selectBox1.selectedOptions.length === 0) {
    //         validationMessage1.innerHTML = '* Please select at least one Time slot.';
    //         event.preventDefault();
    //     } else {
    //         validationMessage1.innerHTML = '';
    //     }
    // });
});
  </script>
  <!-- end -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Include Select2 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<!-- Include Select2 JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
 jQuery(document).ready(function($) {

$('#category_id').select2();
$('#subcategory_id').select2();
$('#store_id').select2();


});
</script>
<script>
document.multiselect('#testSelect1')
.setCheckBoxClick("checkboxAll", function(target, args) {
console.log("Checkbox 'Select All' was clicked and got value ", args.checked);
})
.setCheckBoxClick("1", function(target, args) {
console.log("Checkbox for item with value '1' was clicked and got value ", args.checked);
});

function enable() {
document.multiselect('#testSelect1').setIsEnabled(true);
}

function disable() {
document.multiselect('#testSelect1').setIsEnabled(false);
}


document.multiselect('#testSelect2')
.setCheckBoxClick("checkboxAll", function(target, args) {
console.log("Checkbox 'Select All' was clicked and got value ", args.checked);
})
.setCheckBoxClick("1", function(target, args) {
console.log("Checkbox for item with value '1' was clicked and got value ", args.checked);
});

function enable() {
document.multiselect('#testSelect2').setIsEnabled(true);
}

function disable() {
document.multiselect('#testSelect2').setIsEnabled(false);
}



document.multiselect('#testSelect3')
.setCheckBoxClick("checkboxAll", function(target, args) {
console.log("Checkbox 'Select All' was clicked and got value ", args.checked);
})
.setCheckBoxClick("1", function(target, args) {
console.log("Checkbox for item with value '1' was clicked and got value ", args.checked);
});
function enable() {
document.multiselect('#testSelect3').setIsEnabled(true);
}
function disable() {
document.multiselect('#testSelect3').setIsEnabled(false);
}



document.multiselect('#testSelectnew')
.setCheckBoxClick("checkboxAll", function(target, args) {
console.log("Checkbox 'Select All' was clicked and got value ", args.checked);
})
.setCheckBoxClick("1", function(target, args) {
console.log("Checkbox for item with value '1' was clicked and got value ", args.checked);
});
function enable() {
document.multiselect('#testSelectnew').setIsEnabled(true);
}
function disable() {
document.multiselect('#testSelectnew').setIsEnabled(false);
}


document.multiselect('#testSelectnew1')
.setCheckBoxClick("checkboxAll", function(target, args) {
console.log("Checkbox 'Select All' was clicked and got value ", args.checked);
})
.setCheckBoxClick("1", function(target, args) {
console.log("Checkbox for item with value '1' was clicked and got value ", args.checked);
});
function enable() {
document.multiselect('#testSelectnew1').setIsEnabled(true);
}
function disable() {
document.multiselect('#testSelectnew1').setIsEnabled(false);
}



document.multiselect('#testSelect4')
.setCheckBoxClick("checkboxAll", function(target, args) {
console.log("Checkbox 'Select All' was clicked and got value ", args.checked);
})
.setCheckBoxClick("1", function(target, args) {
console.log("Checkbox for item with value '1' was clicked and got value ", args.checked);
});
function enable() {
document.multiselect('#testSelect4').setIsEnabled(true);
}
function disable() {
document.multiselect('#testSelect4').setIsEnabled(false);
}



document.multiselect('#testSelect5')
.setCheckBoxClick("checkboxAll", function(target, args) {
console.log("Checkbox 'Select All' was clicked and got value ", args.checked);
})
.setCheckBoxClick("1", function(target, args) {
console.log("Checkbox for item with value '1' was clicked and got value ", args.checked);
});
function enable() {
document.multiselect('#testSelect5').setIsEnabled(true);
}
function disable() {
document.multiselect('#testSelect5').setIsEnabled(false);
}


document.multiselect('#testSelect6')
.setCheckBoxClick("checkboxAll", function(target, args) {
console.log("Checkbox 'Select All' was clicked and got value ", args.checked);
})
.setCheckBoxClick("1", function(target, args) {
console.log("Checkbox for item with value '1' was clicked and got value ", args.checked);
});
function enable() {
document.multiselect('#testSelect6').setIsEnabled(true);
}
function disable() {
document.multiselect('#testSelect6').setIsEnabled(false);
}


</script>

<script>
function get_deliveryboytype(val)
{
  if(val == 'id')
    {
    $("#testSelect1").removeAttr("required");
    document.getElementById("selectedstores").style.display = "none";


    }

}


function get_deliveryboytype1(val)
{
  if(val == 'sharingboy')
    {
    $("#testSelect2").removeAttr("required");
    document.getElementById("selectedstores").style.display = "none";

    }else
    {
    document.getElementById("selectedstores").style.display = "block";
    $("#testSelect2").attr("required", "true");
    }

}
</script>

<script type="text/javascript">
function CheckCheckboxes2(chk) {
  //alert(chk);
  if($('#checkbox_check_'+chk).is(':checked'))
    {
    document.getElementById('field_limit'+chk).removeAttribute('readonly');
    document.getElementById('field_value'+chk).removeAttribute('readonly');
    document.getElementById('require'+chk).removeAttribute('readonly');
    if(chk != 3){
    document.getElementById('character_limt'+chk).removeAttribute('readonly');
     }
    }else
    {
    document.getElementById('field_limit'+chk).setAttribute('readonly',true);
    document.getElementById('field_value'+chk).setAttribute('readonly',true);
    document.getElementById('require'+chk).setAttribute('readonly',true);
    }
}

</script>

<!-- image validation -->
<script>
// $(document).ready(function() {
//     $('#form').submit(function(event) {
//         var fileInput = $('#customFile')[0];
//         //var fileInput1 = $('#customFile1')[0];
//         if (fileInput.files.length > 0) {
//             var fileSize = fileInput.files[0].size;
//             var maxSize = 1000 * 1024;  // 1000 KB (1 MB)
//             if (fileSize > maxSize) {
//                 $('#validationmainimg').html('Image size exceeds the allowed limit (1000 KB).');
//                 event.preventDefault();
//             } else {

//                 $('#validationmainimg').html('');
//             }
//         }
//     });
// });
</script>

<script type="text/javascript">
//   $(document).ready(function() {
//     $('#form').submit(function(event) {
//         var fileInput1 = $('#customFile1')[0];
//         if (fileInput1.files.length > 0) {
//             var maxSize = 1000 * 1024;  // 1000 KB (1 MB)
//             var hasError = false;
//             for (var i = 0; i < fileInput1.files.length; i++) {
//                 var fileSize = fileInput1.files[i].size;
//                 if (fileSize > maxSize) {
//                     $('#validationimg').html('Image size exceeds the allowed limit (1000 KB).');
//                     hasError = true;
//                     event.preventDefault();
//                     break;
//                 }
//             }

//             if (!hasError) {
//                 $('#validationimg').html('');
//             }
//         }
//     });
// });

</script>
<!-- end -->


<!-- end -->
<!--
<script type="text/javascript">
  $(document).ready(function(){
    $('.degree-selected').change(function () {
        var selectedItem = $(this).val(); // Get the selected item's value
         // Display the selected item's value in the console
        console.log(selectedItem);
        if (selectedItem === '') {
          console.log(selectedItem);
            if (!$('#other-field').length) {
                $('<input type="text" name="other-field" id="other-field">').appendTo('#form');
            }
        }
    });
});
</script> -->

<script>
// Initialize Select2
$(document).ready(function() {
$.noConflict();
$('#myDropdown').select2();
});
</script>
@endsection

<script>
    function getSubcategory(val)
    {
    var _token = jQuery('input[name="_token"]').val();
    jQuery.ajax({
       url: "{{ENV('APP_URL')}}getSubcategory",
   // url: "{{ENV('APP_URL')}}getSubcategory",
    //url:"{{url("https://byyu.com/admin/getSubcategory")}}",
    method: "POST",
    data: {cat_id:val,_token: _token
    },
    success: function(result) {
    jQuery('#subcategory_id').html(result);
    }
    });
    }
</script>

<script src="{{url('assets/theme_assets/plugins/bs-custom-file-input/dist/bs-custom-file-input.min.js')}}"></script>
<script>
  $(document).ready(function() {
    bsCustomFileInput.init();
    
    function filePreview(input) {
      if (input.files && input.files[0]) {
          var reader = new FileReader();
          reader.onload = function (e) {
              $('#categoryForm + embed').remove();
              $('#imagePreview').html('<embed src="'+e.target.result+'" style="width: 100px;height:100px;border-radius: 50%;"/>');
              $('#banner_name_div').addClass('mt-5 pt-4');
          };
          reader.readAsDataURL(input.files[0]);
      }
    }

    function filePreview1(input) {
      if (input.files) {
        for(var i=0;i<input.files.length;i++){
          var reader = new FileReader();
          fileArr.push(input.files[i]);
          var file_nameu = input.files[i].name;
          console.log(input.files[i].name);
          reader.onload = function (e) {
              $('#categoryForm + embed').remove();
              $('#imagePreview1').append('<div class="other-images"><embed src="'+e.target.result+'" style="width:50px;height:50px; border-radius:50%;border:2px solid black;float: left;"  /><button class="btn-img-remove" type="button" class="btn-img-remove" data-image-id="0" role="'+file_nameu+'"><i class="fa fa-trash"></i></button></div>');
              $('#banner_name_div').addClass('mt-5 pt-4');
          }; 
          reader.readAsDataURL(input.files[i]);
        }
          
      }
    }

    $("#customFile").change(function () {
        filePreview(this);
    });

     var fileArr = [];
    // var fileInput = $('#customFile1');
    $("#customFile1").change(function (e) {
        if (fileArr.length > 0) fileArr = [];
        filePreview1(this);
    });

    $(document).on('click','.btn-img-remove',function(evt){
        var image_id = $(this).attr('data-image-id');
       
        if(image_id == 0){
          
           var fileName = $(this).attr('role');
          // $(`#${divName}`).remove();
          // var filenamearr = [];
          for (var i = 0; i < fileArr.length; i++) {
            console.log(fileArr[i].name,fileName);
            if (fileArr[i].name == fileName) {
              fileArr.splice(i, 1);
              console.log('splice');
            }
          }
          
          document.getElementById('customFile1').files = FileListItem(fileArr);

          // var filename = (filenamearr.length > 1) ? filenamearr.join(',') : filenamearr;
          // $('.custom-file-label').html(filename);
         
          $(this).parents('.other-images').remove();
          evt.preventDefault();
  
        }else{
          var deleted_image_ids = [];
          deleted_image_ids = $('.delete_image_id').val() ? $('.delete_image_id').val().split(',') : [];
          console.log('deleted_image_ids',deleted_image_ids);
          deleted_image_ids.push($(this).attr('data-image-id'));
          $('.delete_image_id').val(deleted_image_ids);
          $(this).parents('.other-images').remove();
        }
    });

    function FileListItem(file) {
      file = [].slice.call(Array.isArray(file) ? file : arguments)
      for (var c, b = c = file.length, d = !0; b-- && d;) d = file[b] instanceof File
      if (!d) throw new TypeError("expected argument to FileList is File or array of File objects")
      for (b = (new ClipboardEvent("")).clipboardData || new DataTransfer; c--;) b.items.add(file[c])
      return b.files
    }
  });
</script>

<!-- Add Row -->
<!-- dyanmic Row -->

<style>
.multiselect-wrapper .multiselect-input
{
width:255px;
height:calc(1.5em + 0.75rem + 2px);
padding:0.375rem 0.75rem;
font-size:0.875rem;
font-weight:400;
line-height:1.5;
color:#3c4e71;
background-color:#fff;
background-clip:padding-box;
border:1px solid #c9d2e3;
border-radius:6px;
transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
}
}
</style>

<script>
function addrow()
{
var tableRow = document.getElementById("table");
var row_id = document.getElementById("row_id").value;
var id=parseInt(row_id)+1;
document.getElementById("row_id").value = id;
var row = tableRow.insertRow(-1);
var cell1 = row.insertCell(0);
var cell2 = row.insertCell(1);
var cell3 = row.insertCell(2);
var cell4 = row.insertCell(3);

cell1.innerHTML = "<td>"+id+"</td>";
cell2.innerHTML = '<td><select class="form-control" name="field_type[]" required><option value="">Select Type</option><option value="Image">Image</option><option value="Text">Text</option></td>';
cell3.innerHTML = '<td><input type="text" class="form-control" name="field_value[]" value="" placeholder="Value" required></td>';
cell4.innerHTML = '<td><input class="form-control" type="text" name="character_limt[]" placeholder="Limit"></td>';
}

function deleterow(tableID) {
var table = document.getElementById("table");
var rowCount = table.rows.length;
var rowCount1 = "<?php echo count($prod_detailss);?>";
var idsss=parseInt(rowCount1)+4;
if(rowCount != idsss){
table.deleteRow(rowCount -1);
var row_id = document.getElementById("row_id").value;
var id=parseInt(row_id)-1;
document.getElementById("row_id").value = id;
}
}
</script>





