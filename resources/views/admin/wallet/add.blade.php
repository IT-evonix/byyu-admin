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
min-width: 91%;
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
                  <h4 class="card-title">{{ __('Add Wallet')}}</h4>
                  <form  id="form" method="post" class="forms-sample" action="{{route('postwalletadd')}}" enctype="multipart/form-data">
                      {{csrf_field()}}
                </div>
                <div class="card-body">
 
                    <div class="row">
                       
                       <div class="col-md-6">
                          <div class="form-group">
                            <label class="bmd-label-floating">Wallet Type</label>
                            <select name="wallet_dis_name" class="form-control degree-selected"  required>
                            <option value="">Select Type</option>  
                            <option value="Compensation">Compensation</option>
                            <option value="Marketing Campaign">Marketing Campaign</option>
                            <option value="Other">Other</option>
                            </select>
                            <br>
                            <input type="text" name="wallet_dis_name_other" id="wallet_dis_name_other" placeholder="Enter Type" class="form-control" >
                          </div>
                        </div>
                        
                        
                        
                        <div class="col-md-6">
                          <div class="form-group">
                            <label class="bmd-label-floating">User (Mobile No) (Email)</label>
                            <select name="user_id" id="user_id" class="form-control degree-selected select2" required>
                            <option  value="">Select User</option>   
                            @foreach($user1 as $users)
                            <option value="{{$users->id}}">{{$users->name}} ({{$users->country_code}}{{$users->user_phone}}) ({{$users->email}})</option>
                            @endforeach  
                            </select>
                          </div>
                        </div>
                        
                        <div class="col-md-6">
                          <div class="form-group">
                            <label class="bmd-label-floating">{{ __('Wallet Name')}}</label>
                            <input type="text" name="wallet_name" class="form-control" value="{{old('wallet_name')}}" required>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-group">
                            <!--<label class="bmd-label-floating">{{ __('keywords.MRP')}}</label>-->
                            <label class="bmd-label-floating">Wallet Amount</label>
                            <input type="number" step="0.01" name="wallet_amount" class="form-control" value="{{old('mrp')}}" required>
                          </div>
                        </div> 
                        <!-- input box -->
                        <!-- end input box -->
          <!--               <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Cart')}}</label>
                          <select name="cart_id" class="form-control" onchange="getSubcategory(this.value);" id="category_id" >
                              <option disabled selected>select cart</option> 
                              <option  value="1">cart</option>    
                          </select>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Type')}}</label>
                          <select name="type" class="form-control" onchange="getSubcategory(this.value);" id="category_id" >
                            <option selected value="">Select Type</option>
                            <option  value="Credited">Credited</option>
                            <option  value="Debited">Debited</option>    
                          </select>
                        </div>
                      </div> -->
                    </div>
                    <!-- <div class="row">
                       <div class="col-md-4">
                        <div class="form-group">
                  
                          <label class="bmd-label-floating">Amount</label>
                          <input type="number" step="0.01" name="wallet_amount" class="form-control" value="{{old('mrp')}}" >
                        </div>
                      </div>      
                    </div> -->
                    
                     <div class="row">
                    <div class="col-md-12">
                    <div class="form-group">
                    <label class="bmd-label-floating">{{ __('Select Payment Type') }} <span aria-hidden="true" style="color: red;">*</span> </label>
                    
                    <div>
                    <label>
                    <input type="radio" name="wallet_type" value="Cash Wallet" required>
                    Add Amount
                    </label>
                    </div>
                    
                    <div>
                    <label>
                    <input type="radio" name="wallet_type" value="Deduction" required>
                    Deduction Amount
                    </label>
                    </div>
                    
                    </div>
                    </div>
                    </div>
                    
                     <div class="row">
                      <div class="col-md-12">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('Description')}} (For admin purpose)</label>
                          <textarea id="summernote" name="wallet_description" /></textarea>
                        </div>
                      </div>
                    </div>
                    
                     <!-- DELIVERY INFORMATION -->
                    
                     <!-- End Row -->
                   

                    <!-- end dyanamic row -->



      
                    <button type="submit" class="btn btn-primary pull-center">{{ __('keywords.Submit')}}</button>
                    <a href="{{route('walletList')}}" class="btn">{{ __('keywords.Close')}}</a>
                    <div class="clearfix"></div>
                  </form>
                </div>
              </div>
            </div>
			</div>
          </div>

<!-- jQuery -->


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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- Include Select2 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
  <!-- Include Select2 JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
function wallet_dis_names(val)
{
if(val == 'Other')
{
document.getElementById("wallet_dis_name_other").style.display = "block";
document.getElementById("wallet_dis_name_other").required = true;


}else
{
document.getElementById("wallet_dis_name_other").style.display = "none";
document.getElementById("wallet_dis_name_other").required = false;

}

}
</script>

<!-- Include jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<!-- Include Select2 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<!-- Include Select2 JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<!-- JavaScript to initialize Select2 -->
<script>
jQuery(document).ready(function($) {
// Use $ inside this function
$('#user_id').select2();
});
</script>
          





@endsection

<!-- subcategory -->

<!-- end -->
<script src="{{url('assets/theme_assets/plugins/bs-custom-file-input/dist/bs-custom-file-input.min.js')}}"></script>
<script>
  $(document).ready(function() {
    bsCustomFileInput.init();
  });
</script>






