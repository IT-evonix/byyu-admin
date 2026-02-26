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
                  <h4 class="card-title">{{ __('Edit Referral')}}</h4>
                  <form  id="form" method="post" class="forms-sample" action="{{route('UpdateReferral',$users->id)}}" enctype="multipart/form-data">
                      {{csrf_field()}}
                </div>
                <div class="card-body">
                    <div class="row">
                       
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="bmd-label-floating">{{ __('User Name')}}</label>
                            <input type="text" name="name" class="form-control" value="{{$users->name}}" readonly>
                            <input type="hidden" name="user_id" value="{{$users->id}}" >
                          </div>
                        </div>
                        
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="bmd-label-floating">{{ __('User Phone No')}}</label>
                            <input type="text" name="user_phone" class="form-control" value="{{$users->user_phone}}" readonly >
                          </div>
                        </div>
                        
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="bmd-label-floating">{{ __('Email Id')}}</label>
                            <input type="text" name="email" class="form-control" value="{{$users->email}}" readonly >
                          </div>
                        </div>
                        
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="bmd-label-floating">{{ __('Referral Code')}}</label>
                            <input type="text" name="referral_code" class="form-control" value="{{$users->referral_code}}">
                          </div>
                        </div>
                        
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="bmd-label-floating">{{ __('Referral Amount')}}</label>
                            <input type="number" name="referral_amount" class="form-control" value="{{$users->referral_amount}}">
                          </div>
                        </div>
                        
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="bmd-label-floating">{{ __('Referral Return Amount')}}(On making first purchase)</label>
                            <input type="number" name="referral_return_amount" class="form-control" value="{{$users->referral_return_amount}}">
                          </div>
                        </div>
                    </div>                
                     
                    <button type="submit" class="btn btn-primary pull-center">{{ __('keywords.Submit')}}</button>
                    <a href="{{route('referralList')}}" class="btn">{{ __('keywords.Close')}}</a>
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

<!-- end -->
<script src="{{url('assets/theme_assets/plugins/bs-custom-file-input/dist/bs-custom-file-input.min.js')}}"></script>
<script>
  $(document).ready(function() {
    bsCustomFileInput.init();
  });
</script>

<!-- dyanmic Row -->






<!-- end -->




