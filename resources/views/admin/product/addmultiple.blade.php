@extends('admin.layout.app')

    <link href="{{url('assets/css/multiselect.css')}}" rel="stylesheet"/>
    <script src="{{url('assets/js/multiselect.min.js')}}"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.js"></script>
    <script src="https://code.jquery.com/jquery-3.4.1.js" type="text/javascript"></script>
    <script src="https://unpkg.com/@mapbox/mapbox-sdk/umd/mapbox-sdk.min.js"></script>

    <!-- summernote -->
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <!-- end -->

    <!-- vendor css -->

<style>
/* example of setting the width for multiselect */
#testSelect1_multiSelect {
width: 100%;
}
.multiselect-wrapper .multiselect-list {
padding: 5px;
min-width: 17%;
}
.custom-primary-color {
    background-color: #007bff !important;
    border-color: #007bff !important;
        color: white !important;

}

/*summernote style*/
li {
    list-style-type: disc !important;
}
ol li {
    list-style-type: decimal !important;
}



/*date picker*/


/*end*/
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
                <div class="card-body">
                <form name="myform" id="form" class="forms-sample" action="{{route('AddNewProductmulti')}}" method="post" enctype="multipart/form-data" onsubmit="return validteform()">
                {{csrf_field()}}
                    <div class="row">
                     <!--    <div class="col-md-4">
                            <div class="form-group">
                              <label class="bmd-label-floating">Brand Name</label>
                              <select name="brand_id" class="form-control" >
                                  <option disabled selected value="">Select Brand</option>
                                    @foreach($brands as $brand)
                                      <option value="{{ $brand->cat_id }}">{{ $brand->title}}</option>
                                    @endforeach
                              </select>
                            </div>
                        </div> -->
                        <!--<div class="col-md-2">-->
                        <!--  <div class="form-group">-->
                        <!--    <label class="bmd-label-floating">Product Type</label>-->
                        <!--    <select name="id" class="form-control degree-selected" required>-->
                        <!--      <option disabled selected value="" >Select Type</option>-->
                        <!--      @foreach($product_typ as $typs)-->
                        <!--      <option value="{{ $typs->id }}" id="dropdown-button" >{{ $typs->product_type_name }}</option>-->
                        <!--      @endforeach -->
                        <!--    </select>-->
                        <!--  </div>-->
                        <!--</div>-->
                        <!-- input box -->
                        <!-- end input box -->
                        <div class="col-md-4">
                        <div class="form-group">
							
                          <label class="bmd-label-floating">{{ __('keywords.Category')}} <span style="color: red">*</span></label>
                          <select name="cat_id1" class="form-control" onchange="getSubcategory(this.value);" id="category_id" required>
                              <option disabled selected value="">{{ __('keywords.Select')}} {{ __('keywords.Category')}}</option>
							  
                              @foreach($category as $categorys)
                        <option value="{{$categorys->cat_id}}">@if($categorys->level==1)-@endif @if($categorys->level==2)--@endif {{$categorys->title}}</option>
                          @endforeach

                          </select>
                        </div>
							<button type="button"  onclick="addMoreCat()" id="addMore"class="btn btn-info pull-center">+</button>
                      </div>
                        <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('Subcategory')}} <span style="color: red">*</span></label>
                          <select name="cat_id[]" class="form-control" id="subcategory_id" required >
                              <option disabled selected value="">{{ __('keywords.Select')}} {{ __('Subcategory')}}</option>
                          </select>
                        </div>
							
                      </div>

                    <div class="col-md-4">
                    <div class="form-group">
                    <label class="bmd-label-floating">{{ __('Special Days')}} <span style="color: red">*</span><b>(Product will be visible in selected occasion on frontend product listing page)</b></label>
                    <select name="event_id[]" id="testSelect1" class="form-control"  multiple >
                    @foreach($eventslist as $eventslists)
                    <option value="{{$eventslists->id}}">{{$eventslists->event_name}} ( {{ucwords($eventslists->event_type)}} ) </option>
                    @endforeach
                    </select>
                    </div>
                    </div>




                      <!-- <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Type')}}</label>
                          <select name="type" class="form-control" >
                              <option disabled selected value="">{{ __('keywords.Select')}} {{ __('keywords.Type')}}</option>
                              <option value="Regular">{{ __('keywords.Regular')}}</option>
                              <option value="In Season">{{ __('keywords.In Season')}}</option>

                          </select>
                        </div>
                      </div> -->

                    </div>
					<div class="row" >
						<div class="col-md-12" id="appendNewCat"></div>
					</div>


                     <div class="row">
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Product')}} {{ __('keywords.Name')}}<span style="color: red">*</span></label>
                          <input type="text" name="product_name" class="form-control" value="{{old('product_name')}}"   required>
                        </div>
                      </div>
                      

                        
                        <div class="col-md-4">
                        <div class="form-group" style="width: 200px;">
                        <label class="bmd-label-floating" style="display: block; margin-bottom: 5px;">{{ __('Egg/Eggless') }}</label>
                        <select name="varient[]" id="testSelectnew1" class="form-control" multiple style="width: 100%;">
                        <option value="egg">Egg</option>
                        <option value="eggless">Eggless</option>
                        </select>
                        </div>
                        </div>

                    <div class="col-md-4">
                    <div class="form-group" style="width: 200px;">
                    <label class="bmd-label-floating" style="display: block; margin-bottom: 5px;">{{ __('Add Flavour/Color') }}</label>
                    <select name="flavours[]" id="testSelectnew" class="form-control" multiple style="width: 100%;">
                    @foreach($flavours as $flavour)
                    <option value="{{$flavour->id}}">{{$flavour->name}}</option>
                    @endforeach
                    </select>
                    </div>
                    </div>
                    
                     <div class="col-md-4">
                        <div class="form-group" style="width: 200px;">
                        <label class="bmd-label-floating" style="display: block; margin-bottom: 5px;">Choose Name</label>
                        <select name="flavour_name" id="flavour_name" class="form-control">
                        <option value="">Select Choose Name</option>        
                        <option value="Colour">Colour</option>
                        <option value="Flavour">Flavour</option>
                        </select>
                        </div>
                        </div>
						 <div class="col-md-4">
                        	<div class="form-group" style="width: 200px;">
                        		<label class="bmd-label-floating" style="display: block; margin-bottom: 5px;">Choose Plant Options</label>
                        		<select name="plant_name" id="plant_name" class="form-control">
                        			<option value="">Select Type</option>        
                        			@foreach($plantsFilter  as $plant)
									<option value="{{$plant->id}}">{{$plant->type}}</option>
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
									<option value="{{$pack->id}}">{{$pack->type}}</option>
									@endforeach
                        		</select>
                        	</div>
                        </div>
                      
                      
                      
                    </div>
                     <div class="row">
                     
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Quantity')}}
                          <span style="color: red">*</span>
                          <span><b>(eg. 5 kg cake so write 5 in  the box)</b></span>
			
                          </label>
                          <input type="number" name="quantity" class="form-control"  value="{{old('quantity')}}" rrequired>
                        </div>
                      </div>     
                         
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Unit')}} (G/KG/Ltrs/Ml/Box)</label>
                          <input type="text" name="unit" class="form-control" title="KG/G/Ltrs/Ml etc"  value="">
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">Bar Code</label>
                          <input type="text" name="ean" class="form-control"  value="{{old('ean')}}" >
                        </div>
                      </div>
                    </div>

                    <div class="row">
                       <div class="col-md-6">
                        <div class="form-group">
                          <!--<label class="bmd-label-floating">{{ __('keywords.MRP')}}</label>-->
                          <label class="bmd-label-floating">Selling Price <span style="color: red">*</span></label>
                          <input type="number" step="0.01" name="mrp" class="form-control" value="{{old('mrp')}}" required>
                        </div>
                      </div>
                        <div class="col-md-6">
                        <div class="form-group">
                          <!--<label class="bmd-label-floating">{{ __('keywords.Price')}}</label>-->
                          <label class="bmd-label-floating">Discounted Price <span style="color: red">*</span><b>(Final Price Visible To Customer)</b></label>
                          <input type="number" step="0.01" name="price" class="form-control" value="{{old('price')}}" required>
                        </div>
                      </div>

                      <!-- <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">Buying Price</label>
                          <input type="number" step="0.01" name="buying_price" class="form-control" value="{{old('buying_price')}}">
                        </div>
                      </div> -->
                    </div>


                     <div class="row">
                      <div class="col-md-4">
                        <div id="imagePreview" ></div>  
                        <label class="bmd-label-floating">{{ __('keywords.Main')}} {{ __('keywords.Product')}} {{ __('keywords.Image')}}<span style="color: red">*</span> <b>({{ __('Accepted formats:jpg, jpeg, png, jfif. Max Size:1000 KB,Dimension:600 px x 600 px')}})</b></label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile" name="product_image" style="width:100vw;max-width:100%;white-space: normal;word-wrap: break-word;" accept="image/png, image/jpeg, image/webp,image/jpg" required>
                           <!--  <button onclick="saveFileName()">Save File Name</button> -->
                            <p id="fileName"></p>
                             <div id="feedback"></div>
                            <label class="custom-file-label" for="customFile">Choose file</label>
                          </div>
                          <div id="validationmainimg" style="color: red;"></div>

                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('Product Sequence')}} <!--span style="color: red">*</span--></label>
                          <input type="text" name="prodcutsequence" class="form-control"    >
                        </div>
                      </div>
                       <div class="col-md-4">
                      <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Tags')}} <span style="color: red">*</span><b>(Used For Search Functionality In Frontend)</b></label>
                           <input type="text" data-role="tagsinput" class="form-control" name="tags" value="{{old('tags')}}" />
                        </div>
                        </div>
                    </div>

                     <div class="row">
                      <div class="col-md-12">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('Product Description')}} <span style="color: red">*</span></label>
                      <!--     <textarea type="text" name="description" class="form-control" >{{old('description')}}</textarea> -->
                          <textarea id="summernote" name="description" ></textarea>
                        </div>
                        <div id="validationsummernote" style="color: red;"></div>
                      </div>
                    </div>
                    <div class="row">
                     <div class="col-md-4">
                      <div id="imagePreview1" style="display: flex;float: left;"></div>         
                      <div class="form-group">
                        <label class="bmd-label-floating"> {{ __('keywords.Product')}} {{ __('keywords.Images')}}  <b>({{ __('Accepted formats:jpg, jpeg, png, jfif. Max Size:1000 KB,Dimension:600 px x 600 px')}})</b></label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile1" name="images[]" style="width:100vw;max-width:100%;white-space: normal;word-wrap: break-word;" accept="image/png, image/jpeg, image/webp,image/jpg" multiple/>
                            <label class="custom-file-label" for="customFile1">Choose file</label>
                          </div>
                    </div>
                     <div id="validationimg" style="color: red;"></div>
                    </div>

                    <div class="col-md-4">

                      <div class="form-group">
                        <label class="bmd-label-floating">{{ __('Vendor')}}<span style="color: red">*</span></label> <br><br>
                        <select name="store_id" class="form-control" id="testSelect12" required>
                         <option value="">Select Vendor</option>
                          @foreach($store as $vendor)
                          <option value="{{$vendor->id}}"> {{$vendor->store_name}}</option>
                          @endforeach
                        </select>
                        <input type="hidden" name="row_id" id="row_id" value="2">
                      </div>
                       <div id="validationMessage" style="color: red;"></div>
                    </div>

                     <!--<div class="col-md-4">-->
                     <!--   <div class="form-group">-->
                     <!--     <label class="bmd-label-floating">{{ __('keywords.Price')}}</label>-->
                     <!--     <label class="bmd-label-floating">Earliest Delivery <span style="color: red">*</span>-->
                     <!--     <b>(1 for Express,2 for Same Day,3 for Next Day)</b></label>-->

                     <!--     <input type="number"  name="delivery" class="form-control" value="{{old('price')}}" required>-->
                     <!--   </div>-->
                     <!-- </div>-->
                        <!-- temp hide start -->
                           <div class="col-md-4">
                              <div class="form-group">
                                  <label class="bmd-label-floating">Select Delivery Type <span style="color: red">*</span><b>(1 for Express, 2 for Same Day, 3 for Next Day)</b></label>
                                  <select name="delivery" class="form-control"  required>
                                      <option value="">Select Delivery</option>
                                      <option value="1">Express</option>
                                      <option value="2">Same Day</option>
                                      <option value="3">Scheduled Day</option>
                                  </select>
                              </div>
                          </div>
                          <!--</div>-->
                        <!-- temp hide end -->



                    <!-- <div class="col-md-6">
                      <div class="form-group">
                        <label class="bmd-label-floating"> {{ __('keywords.Product')}} Thumbnail <b>(100X100)</b></label>
                        <div class="custom-file">
                             <input type="file" class="custom-file-input" id="customFile" name="thumbnail" accept="image/*" />
                            <label class="custom-file-label" for="customFile">Choose file</label>
                          </div>
                    </div>
                    </div> -->

                     </div>
                     <!-- DELIVERY INFORMATION -->
                    <br><br>
                     <div class="row">
                      <div class="col-md-12">
                        <div class="form-group">
                          <label class="bmd-label-floating"> </label>
                          <textarea id="summernote1" name="product_rows_name"></textarea>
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
                <option value="age-{{$searchage->id}}">{{$searchage->min_age}} to {{$searchage->max_age}}</option>
                @endforeach
                </select>
                </div>
                </div>

                <div class="col-md-6">
                <div class="form-group">
                <label class="bmd-label-floating">{{ __('Select Gender Filter')}}</label>
                <select name="product_filter1[]" id="testSelect4" class="form-control" multiple >
                 @foreach($search_gender as $searchgender)
                <option value="gender-{{$searchgender->id}}">{{$searchgender->name}}</option>
                @endforeach
                </select>
                </div>
                </div>


                <div class="col-md-6">
                <div class="form-group">
                <label class="bmd-label-floating">{{ __('Select Occasion Filter')}}</label>
                <select name="product_filter2[]" id="testSelect5" class="form-control" multiple >
                  @foreach($search_occasion as $searchoccasion)
                <option value="occasion-{{$searchoccasion->id}}">{{$searchoccasion->name}}</option>
                @endforeach
                </select>
                </div>
                </div>

                <div class="col-md-6">
                <div class="form-group">
                <label class="bmd-label-floating">{{ __('Select Relation Filter')}}</label>
                <select name="product_filter3[]" id="testSelect6" class="form-control" multiple >
                @foreach($search_relationship as $searchrelationship)
                <option value="relationship-{{$searchrelationship->id}}">{{$searchrelationship->name}}</option>
                @endforeach
                </select>
                </div>
                </div>
                
                <!--<div class="col-md-4">-->
                <!--<div class="form-group">-->
                <!--<label class="bmd-label-floating">Delivery Charges</label>-->
                <!--<input type="number"  id="delivery_charges" name="delivery_charges" value="0"  class="form-control" />-->
                <!--</div>-->
                <!--</div> -->

                </div>







                     <!-- End Row -->
                    <br><br>
                    <!-- dyanmic row -->
                     <div class="row col-md-12 mb-2">
                <b>(You can ask detail to user on product detail page to customize it for e.g. To customize mug you can ask user to upload pictures) </b>   
                </div>  

                    <!--<br><br>-->
                    <div class="table-responsive overflow-content" >
                    <table class="table hide" id="table" style="">
                    <thead>
                     <th colspan="5"><center><b>PERSONALISE PRODUCTS</b></center></th>
                    </thead>
                    <thead>
                        <th>Sr.No</th>
                        <th>Type</th>
                        <th>Name</th>
                        <th>Character Limit</th>
                    </thead>
                   <tbody>

                    <!-- date row -->
                    <tr>
                    <td>1</td>
                    <td><input class="form-control" type="text" name="field_type[]" value="Date" readonly placeholder="Limit"></td>
                    <td><input type="text" class="form-control" name="field_value[]" value="" placeholder="Value" required></td>
                    <td><input class="form-control" type="text" name="character_limt[]" value="-" placeholder="Limit" readonly></td>
                    </tr>
                    <!-- date end row -->

                      <!-- time row -->
                    <tr style="display:none;">
                        <td>2</td>
                        <td><input class="form-control" type="text" readonly name="field_type1" value="Time" placeholder=""></td>
                        <td><select name="timeslotss[]" class="form-control"  id='testSelect2' style="min-width: 17px!important;" multiple >
                        @foreach($timeslot as $time)
                        <option value="{{$time->id}}"> {{$time->time_slots}}</option>
                        @endforeach
                        </select><div id="validationMessage1" style="color: red;"></div>
                        </td>
                        <td><input class="form-control" type="text" name="characterlimt2" id="character_limt1" value="-" placeholder="Limit" readonly></td>
                     </tr>
                    <!-- end row -->


                    </tbody>
                    </table>
                    <br> <br> <br>
                    <button type="button" onclick="addrow()" class="btn btn-primary pull-center">Add Row</button>
                    <button type="button" onclick="deleterow()" class="btn btn-primary pull-center ml-2">Delete Row</button>
                    <br><br>

                    </div>

                     <!-- End Row -->
                    <br>

                    <!-- end dyanamic row -->




                    <button type="submit" class="btn btn-primary pull-center" onclick="validateForm()">{{ __('keywords.Submit')}}</button>
                    <a href="{{route('productlist')}}" class="btn custom-primary-color">{{ __('keywords.Close')}}</a>
                    <div class="clearfix"></div>

                  </form>
                </div>
              </div>
            </div>
      </div>
          </div>

<!-- jQuery -->
<script>
  
//  delivery dropdown code start

// document.multiselect('#delivery')
// .setCheckBoxClick("checkboxAll", function(target, args) {
// console.log("Checkbox 'Select All' was clicked and got value ", args.checked);
// })
// .setCheckBoxClick("1", function(target, args) {
// console.log("Checkbox for item with value '1' was clicked and got value ", args.checked);
// });

// function enable() {
// document.multiselect('#delivery').setIsEnabled(true);
// }

// function disable() {
// document.multiselect('#delivery').setIsEnabled(false);
// }

//delivery dropdown code end

  </script>
<!-- description validation -->
<script type="text/javascript">
        $(document).ready(function() {
            // Initialize Summernote
            $('#summernote').summernote();

            $('#myForm').on('submit', function(event) {
                // Get Summernote content
                var content = $('#summernote').summernote('code');

                // Check if the content is empty or contains only HTML tags
                if (content.trim() === '' || content === '<p><br></p>') {
                    $('#validationsummernote').html('Please enter content in the editor.');
                    event.preventDefault();
                } else {
                    $('#validationsummernote').html('');
                }
            });
        });
</script>
<!-- end -->



<script>
  $('#summernote').summernote({
    placeholder: 'Description',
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
   <!-- validation for description -->
      <script type="text/javascript">
        $(document).ready(function () {
    $('#summernote').summernote({
        height: 300, // Set the height of the editor as needed
        // Other Summernote options here
    });

    // Add a click event handler for the validation button
    $('#validateButton').click(function () {
        validateSummernote();
    });
});

function validateSummernote() {
    // Get the HTML content from the Summernote editor
    var summernoteContent = $('#summernote').summernote('code');

    // Implement your validation logic here
    if (summernoteContent.trim() === '' || summernoteContent === '<p><br></p>') {
        $('#validationMessage').text('Content cannot be empty.');
    } else {
        $('#validationMessage').text('Validation passed!');
    }
}

      </script>
<!-- multiple select validation -->
   <script>
       document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('form'); // Make sure you have a form with id="form"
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

    form.addEventListener('submit', function (event) {
        if (selectBox.selectedOptions.length === 0) {
            validationMessage.innerHTML = '* Please select at least one vendor.';
            event.preventDefault();
        } else {
            validationMessage.innerHTML = '';
        }
    });
// form.addEventListener('submit', function (event) {
// if (selectBox1.selectedOptions.length === 0) {
// validationMessage1.innerHTML = '* Please select at least one Time slot.';
// event.preventDefault();
// } else {
// validationMessage1.innerHTML = '';
// }
// });
// });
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
$('#testSelect12').select2();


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
  if(val == 'sharingboy')
    {
    $("#testSelect1").removeAttr("");
    document.getElementById("selectedstores").style.display = "none";

    }else
    {
    document.getElementById("selectedstores").style.display = "block";
    $("#testSelect1").attr("", "true");
    }

}


function get_deliveryboytype1(val)
{
  if(val == 'sharingboy')
    {
    $("#testSelect2").removeAttr("");
    document.getElementById("selectedstores").style.display = "none";

    }else
    {
    document.getElementById("selectedstores").style.display = "block";
    $("#testSelect2").attr("", "true");
    }

}
</script>


<script>
// Initialize Select2
$(document).ready(function() {
$.noConflict();
$('#myDropdown').select2();
});
</script>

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

@endsection

<!-- subcategory -->
<script>
    function getSubcategory(val,count=0)
    {
		//alert(count);
    var _token = jQuery('input[name="_token"]').val();
    jQuery.ajax({
    url: "{{ENV('APP_URL')}}getSubcategory",
    method: "POST",
    data: {cat_id:val,_token: _token
    },
    success: function(result) {
		//alert(result);
		if(count==0)
		{
    		jQuery('#subcategory_id').html(result);
		}
		else
		{
			jQuery('#subcategory_id_'+count).html(result);
		}
    }
    });
    }
</script>
<!-- end -->
<script src="{{url('assets/theme_assets/plugins/bs-custom-file-input/dist/bs-custom-file-input.min.js')}}"></script>
<script>
  $(document).ready(function() {
    bsCustomFileInput.init();
    
     function filePreview(input) {
      if (input.files && input.files[0]) {
          var reader = new FileReader();
          reader.onload = function (e) {
              // $('#categoryForm + img').remove();
              // $('#imagePreview').html('<img src="'+e.target.result+'" style="width: 100px;height: 100px;border-radius: 50%;"/>');

              $('#form + embed').remove();
              $('#imagePreview').html('<embed src="'+e.target.result+'" style="width:100px;height: 100px;border-radius: 50%;"/>');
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

<!-- dyanmic Row -->


<script type="text/javascript">
    $(document).ready(function() {
        $('#example-getting-started').multiselect();
    });
</script>

<!-- image validation -->

<script>
$(document).ready(function() {
    $('#form').submit(function(event) {
        var fileInput = $('#customFile')[0];
        //var fileInput1 = $('#customFile1')[0];
        if (fileInput.files.length > 0) {
            var fileSize = fileInput.files[0].size; // in bytes
            var maxSize = 1000 * 1024;  // 1000 KB (1 MB)


            if (fileSize > maxSize) {
                $('#validationmainimg').html('Image size exceeds the allowed limit (1000 KB).');
                event.preventDefault();
            } else {

                $('#validationmainimg').html('');
            }
        }

         /* if (fileInput1.files.length > 0) {
            var fileSize1 = fileInput1.files[0].size; // in bytes
            var maxSize1 = 1000 * 1024;  // 1000 KB (1 MB)
            if (fileSize1 > maxSize1) {
                $('#validationimg').html('Image1 size exceeds the allowed limit (1000 KB).');
                event.preventDefault();
            } else {
                $('#validationimg').html('');
            }
          }*/
    });
});
</script>

<script type="text/javascript">
  $(document).ready(function() {
    $('#form').submit(function(event) {
        var fileInput1 = $('#customFile1')[0];

        if (fileInput1.files.length > 0) {
            var maxSize = 1000 * 1024;  // 1000 KB (1 MB)
            var hasError = false;

            for (var i = 0; i < fileInput1.files.length; i++) {
                var fileSize = fileInput1.files[i].size; // in bytes

                if (fileSize > maxSize) {
                    $('#validationimg').html('Image size exceeds the allowed limit (1000 KB).');
                    hasError = true;
                    event.preventDefault();
                    break; // Stop checking other images if one is too large
                }
            }

            if (!hasError) {
                $('#validationimg').html('');
            }
        }
    });
});

</script>
<!-- end -->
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
if(rowCount != 4){
table.deleteRow(rowCount -1);
var row_id = document.getElementById("row_id").value;
var id=parseInt(row_id)-1;
document.getElementById("row_id").value = id;
}
}

var catCount=1;
function addMoreCat()
{
	
	catCount=Number(catCount)+Number(1);
	var appendRow="";
	appendRow+='<div class="row" id="catRow_'+catCount+'"><div class="col-md-4"><div class="form-group"><label class="bmd-label-floating">{{ __('keywords.Category')}} <span style="color: red">*</span></label><select name="cat_id1" class="form-control" onchange="getSubcategory(this.value,catCount)" id="category_id_'+catCount+'" required><option disabled selected value="">{{ __('keywords.Select')}} {{ __('keywords.Category')}}</option>@foreach($category as $categorys) <option value="{{$categorys->cat_id}}">@if($categorys->level==1)-@endif @if($categorys->level==2)--@endif {{$categorys->title}}</option>@endforeach</select></div></div><div class="col-md-4"><div class="form-group"><label class="bmd-label-floating">{{ __('Subcategory')}} <span style="color: red">*</span></label><select name="cat_id[]" class="form-control" id="subcategory_id_'+catCount+'" required ><option disabled selected value="">{{ __('keywords.Select')}} {{ __('Subcategory')}}</option></select></div></div><div class="col-md-1 text-center"><button type="button" onclick="removeCat('+catCount+')" class="btn btn-sm btn-outline-danger" style="margin-top: 25px;">X</button></div></div>';
	
	$('#appendNewCat').append(appendRow);
	$(`#category_id_${catCount}`).select2();
    $(`#subcategory_id_${catCount}`).select2();
	
}
function removeCat(catCount)
{
	//alert(catCount);
	$('#catRow_'+catCount).remove();
}
</script>




