@extends('admin.layout.app')
<link href="{{url('assets/css/multiselect.css')}}" rel="stylesheet"/>
<script src="{{url('assets/js/multiselect.min.js')}}"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>  
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.js"></script>   
<script src="https://code.jquery.com/jquery-3.4.1.js" type="text/javascript"></script>
<script src="https://unpkg.com/@mapbox/mapbox-sdk/umd/mapbox-sdk.min.js"></script><!-- summernote -->
<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<!-- end -->
<style>
/*summernote style*/
li {
list-style-type: disc !important; 
}
ol li {
list-style-type: decimal !important; 
}
</style>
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
                  <h4 class="card-title">{{ __('keywords.Add Coupon')}}</h4>
                  <form class="forms-sample" action="{{route('addcoupon')}}" method="post" enctype="multipart/form-data" >
                      {{csrf_field()}}
                </div>
                <div class="card-body">
                  <form>
                    <div class="row">
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Coupon Name')}}</label>
                          <input type="text"name="coupon_name" class="form-control" value="{{old('coupon_name')}}" required>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Coupon Code')}}</label>
                          <input type="text" name="coupon_code" class="form-control" value="{{old('coupon_code')}}" required>
                        </div>
                      </div>
                      
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('Coupon Usage Limit')}}</label>
                          <input type="number" name="coupon_limit" class="form-control" value="{{old('coupon_limit')}}" required>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-5">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Description')}}(For admin purpose)</label>
                          <input type="text" name="coupon_desc" class="form-control" value="{{old('coupon_desc')}}" required>
                        </div>
                      </div>
                      <div class="col-md-5">
                        <label class="bmd-label-floating">{{ __('keywords.Coupon')}} {{ __('keywords.Image')}}<b>({{ __('Accepted formats:jpg, jpeg, png, jfif. Max Size:1000 KB,Dimension:520 px x 180 px')}})</b></label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile" name="image" accept="image/*" >
                            <label class="custom-file-label" for="customFile">Choose file</label>
                          </div>
                      </div>
                      <div class="col-md-2">
                        <div id="imagePreview" class="mt-3"></div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-4">
                        <div class="form-group">
                          <!--<label class="bmd-label-floating">Valid From</label>-->
                          <label class="card-description">{{ __('keywords.From Date')}}</label>
                          <input type="date" name="valid_to" class="form-control" value="{{old('valid_to')}}" required>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="card-description">{{ __('keywords.To Date')}}</label>
                          <input type="date" name="valid_from" class="form-control" value="{{old('valid_from')}}" required>
                        </div>
                      </div>
                      
                      
                <div class="col-md-4">
                <div class="form-group">
                <label for="exampleFormControlSelect3" class="card-description">Coupon Visibility</label>
                <select name="coupon_visibility" class="form-control"  required>
                    <option value="">Select </option>
                    <option value="Show To Customer">Show To Customer</option>
                    <option value="Hide From Customer">Hide From Customer</option>
                </select>    
                </div>
                </div>
                  
                    </div><br>
                    <div class="row">
                    
                    <div class="col-md-2">
                        <div class="form-group">
                          <label class="card-description">{{ __('keywords.Minimum Cart Value')}}</label>
                          <input type="number" name="cart_value" class="form-control" value="{{old('cart_value')}}" required>
                        </div>
                    </div>
                      
                    <div class="col-md-2">
                        <div class="form-group">
                          <label class="card-description">Maximum Cart Value</label>
                          <input type="number" name="max_cart_value" class="form-control" value="{{old('max_cart_value')}}" required>
                        </div>
                     </div>      
                    <!--<div class="col-md-4">-->
                    <!--    <div class="form-group">-->
                    <!--      <label class="card-description">Maximum Discount Amount</label>-->
                    <!--      <input type="number" name="max_discount_amount" class="form-control" value="{{old('max_discount_amount')}}" required>-->
                    <!--    </div>-->
                    <!-- </div>-->
                    <div class="col-md-4">
                    <div class="form-group">
                    <label for="exampleFormControlSelect3">{{ __('keywords.Discount')}}</label>
                    <select class="form-control form-control-sm img" id="exampleFormControlSelect3" name="coupon_type" required>
                      <option value="">select</option>
                      <option value="percentage">{{ __('keywords.Percentage')}}</option>
                       <option value="fixed">{{ __('Fixed')}}</option> 
                    </select>
                     <input type="text" class="form-control des_price" id="exampleInputName1" name="coupon_discount" required placeholder="Enter discount" value="{{old('coupon_discount')}}">
                    </div>
                </div>
                
                <div class="col-md-4">
                <div class="form-group">
                <label for="exampleFormControlSelect3">Uses Limit Per User</label>
                <input type="text" name="restriction" class="form-control" placeholder="maximum uses per user"  value="{{old('restriction')}}" required>
                </div>
                </div>
            </div>
             <div class="row">
                      <div class="col-md-12">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('Term & Conditions')}}</label>
                          <textarea id="summernote1111" class="form-control" name="term_and_conditions" ></textarea>
                        </div>
                        <div id="validationsummernote" style="color: red;"></div>
                      </div>
                    </div>
            
                    <button type="submit" class="btn btn-primary pull-center">{{ __('keywords.Submit')}}</button>
                    <div class="clearfix"></div>
                  </form>
                </div>
              </div>
            </div>
			</div>
          </div>
          
<script type="text/javascript">
        	$(document).ready(function(){
        	
                $(".des_price").hide();
                
        		$(".img").on('change', function(){
        	        $(".des_price").show();
        			
        	});
        	});
</script>   


<script>
  $('#summernote').summernote({
    placeholder: 'Term & Conditions',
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

@endsection
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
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

              $('#couponForm + embed').remove();
              $('#imagePreview').html('<embed src="'+e.target.result+'" style="width: 50px;height: 50px;border-radius: 50%;"/>');
          };
          reader.readAsDataURL(input.files[0]);
      }
    }

    $("#customFile").change(function () {
        filePreview(this);
    });
});
</script>


