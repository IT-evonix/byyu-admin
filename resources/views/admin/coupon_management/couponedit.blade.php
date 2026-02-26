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
                  <h4 class="card-title">{{ __('keywords.Edit')}} {{ __('keywords.Coupon Details')}}</h4>
                  <form class="forms-sample" action="{{route('updatecoupon')}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}
                </div>
                <div class="card-body">
                  <form>
                    <div class="row">
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Coupon Name')}}</label>
                          <input type="hidden" name="coupon_id"  value="{{$coupon->coupon_id}}">
                          <input type="text" value="{{$coupon->coupon_name}}" name="coupon_name" class="form-control" required>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Coupon Code')}}</label>
                          <input type="text" value="{{$coupon->coupon_code}}" name="coupon_code" class="form-control" required>
                        </div>
                      </div>
                      
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('Coupon Usage Limit')}}</label>
                          <input type="number" value="{{$coupon->coupon_limit}}" name="coupon_limit" class="form-control" required>
                        </div>
                      </div>
                      
                    </div>
                    <div class="row">
                      <div class="col-md-5">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Description')}} (For admin purpose)</label>
                          <input type="text" value="{{$coupon->coupon_description}}"  name="coupon_desc" class="form-control" required>
                        </div>
                      </div>
                      <div class="col-md-5">
                        <label class="bmd-label-floating">{{ __('keywords.Coupon')}} {{ __('keywords.Image')}}<b>({{ __('Accepted formats:jpg, jpeg, png, jfif. Max Size:1000 KB,Dimension:520 px x 180 px')}})</b></label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile" name="image" accept="image/*"/>
                            <label class="custom-file-label" for="customFile">Choose file</label>
                        </div>
                      </div>
                      <div class="col-md-2">
                        <div id="imagePreview" class="mt-3"><img src="{{$url_aws.$coupon->coupon_image}}" alt="image"  style="width:50px;height:50px; border-radius:50%"/></div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-4">
                        <div class="form-group">
                          <!--<label class="bmd-label-floating">Valid From</label>-->
                          <p class="card-description">{{ __('keywords.From Date')}}</p>
                          <!--<input type="datetime-local" value="{{$coupon->start_date}}" name="valid_to" class="form-control">-->
                          <input type="date" value="{{$coupon->start_date}}" name="valid_to" class="form-control" required> 
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                         
                          <p class="card-description">{{ __('keywords.To Date')}}</p>
                          <!--<input type="datetime-local" value="{{$coupon->end_date}}" name="valid_from" class="form-control">-->
                          <input type="date" value="{{$coupon->end_date}}" name="valid_from" class="form-control" required>
                        </div>
                      </div>
                      
                      
                      
                        <div class="col-md-4">
                        <div class="form-group">
                        <label for="exampleFormControlSelect3">Coupon Visibility</label>
                        <select name="coupon_visibility" class="form-control"  required id="coupon_visibility">
                        <option value="">Select </option>
                        <option value="Show To Customer">Show To Customer</option>
                        <option value="Hide From Customer">Hide From Customer</option>
                        </select>    
                        <script>
                            document.getElementById('coupon_visibility').value="{{$coupon->coupon_visibility}}";
                        </script>
                        </div>
                        </div>
                    
                    </div>
                    <br>
                <div class="row">
                    
                    <div class="col-md-2">
                        <div class="form-group">
                          <p class="card-description">{{ __('keywords.Minimum Cart Value')}}</p>
                          <input type="number" value="{{$coupon->cart_value}}" name="cart_value" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="col-md-2">
                        <div class="form-group">
                          <label class="card-description">Maximum Cart Value</label>
                          <input type="number" name="max_cart_value" class="form-control" value="{{$coupon->max_cart_value}}" required>
                        </div>
                     </div>    
                    
                    <!--<div class="col-md-4">-->
                    <!--    <div class="form-group">-->
                    <!--      <p class="card-description">Maximum Discount Amount</p>-->
                    <!--      <input type="number" name="max_discount_amount" class="form-control" value="{{$coupon->max_discount_amount}}" required>-->
                    <!--    </div>-->
                    <!--  </div>-->
                        <div class="col-md-4">
                        <div class="form-group">
                        <label for="exampleFormControlSelect3">{{ __('keywords.Discount')}}</label>
                        <select class="form-control form-control-sm img" id="exampleFormControlSelect3" value="{{$coupon->type}}"  name="coupon_type" required>
                        <!--<option values="">Select</option>-->
                        <option value="percentage" @if($coupon->type == 'percentage' || $coupon->type == 'Percentage' ||$coupon->type == 'PERCENTAGE') selected @endif>{{ __('keywords.Percentage')}}</option>
                        <option value="fixed" @if($coupon->type == 'fixed'|| $coupon->type == 'fixed' ||$coupon->type == 'fixed') selected @endif>{{ __('fixed')}}</option> 
                        
                        </select>
                        <input type="text" class="form-control " id="exampleInputName1" value="{{$coupon->amount}}" name="coupon_discount" placeholder="Enter discount" > 
                        </div>
                        </div>
                        <div class="col-md-4">
                        <div class="form-group">
                        <label for="exampleFormControlSelect3">Uses Limit Per User</label>
                        <input type="text" name="restriction" class="form-control" value="{{$coupon->uses_restriction}}">
                        </div>
                        </div>
                        </div>

                <div class="row">
                <div class="col-md-12">
                <div class="form-group">
                <label class="bmd-label-floating">{{ __('Term & Conditions')}}</label>
                <textarea id="summernote111" class="form-control"  name="term_and_conditions" >{{$coupon->term_and_conditions}}</textarea>
                </div>
                <div id="validationsummernote" style="color: red;"></div>
                </div>
                </div>
            

                    <button type="submit" class="btn btn-primary pull-center">Submit</button>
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
<script src="{{url('assets/theme_assets/plugins/bs-custom-file-input/dist/bs-custom-file-input.min.js')}}"></script>
<script>
$(document).ready(function() {
bsCustomFileInput.init();

function filePreview(input) {
      if (input.files && input.files[0]) {
          var reader = new FileReader();
          reader.onload = function (e) {
              $('#categoryForm + embed').remove();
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