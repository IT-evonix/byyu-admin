@extends('admin.layout.app')
@section ('content')
<!-- summernote -->
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <!-- end -->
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
                  <h4 class="card-title">{{ __('Gift Vouchers')}}</h4>
                  <form class="forms-sample" action="{{route('rewardadd')}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}
                </div>
                <div class="card-body">
                  <form>

                    <div class="row">
                      <!--<div class="col-md-4">-->
                      <!--  <div class="form-group">-->
                          <!--<label class="bmd-label-floating">Valid From</label>-->
                      <!--    <p class="card-description">{{ __('keywords.User')}}</p>   -->
                      <!--    <select name="user_id" class="form-control degree-selected">-->
                      <!--      <option  selected>select User</option>   -->
                      <!--      @foreach($user as $users)-->
                      <!--      <option value="{{$users->id}}">{{$users->name}} ( {{$users->user_phone}} )</option>-->
                      <!--      @endforeach-->
                      <!--    </select>-->
                      <!--  </div>-->
                      <!--</div>-->
                      <div class="col-md-6">
                        <div class="form-group">
                          <!--<label class="bmd-label-floating">Minimum Cart Value</label>-->
                          <p class="card-description">{{ __('Name')}}</p>
                          <input type="text" name="reward_name" class="form-control"  pattern="(/^[a-zA-Z0-9!@#$%^&*()]+$/)" required >
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <!--<label class="bmd-label-floating">Minimum Cart Value</label>-->
                          <p class="card-description">{{ __('Generate Count Gift Voucher')}}</p>
                          <input type="number" name="auto_count" class="form-control" required>
                        </div>
                      </div>         
                    </div>

                        <div class="row">  
                         <div class="col-md-4">
                          <div class="form-group">
                            <p class="card-description">{{ __('keywords.Image')}}<span aria-hidden="true" style="color: red;">*</span> <b>({{ __('Accepted formats:jpg, jpeg, png, jfif. Max Size:1000 KB,Dimension:520 px x 180 px')}})</b></p>
                            <!--<input type="file" name="image" class="form-control" required>-->
                            <div class="custom-file">
                              <input type="file" class="custom-file-input" id="customFile" name="image" accept="image/*" required/>
                              <label class="custom-file-label" for="customFile">Choose file</label>
                            </div>
                          </div>
                          <div id="imagePreview" ></div>
                        </div>
                        
                      <!--<div class="col-md-4">-->
                      <!--  <div class="form-group">-->
                          <!--<label class="bmd-label-floating">Minimum Cart Value</label>-->
                      <!--    <p class="card-description">{{ __('Expiry Days')}}</p>-->
                      <!--    <input type="number" name="expiry_days" class="form-control"  required>-->
                      <!--  </div>-->
                      <!--</div>-->
                        <div class="col-md-4">
                        <div class="form-group">
                          <p class="card-description">{{ __('keywords.Expiry Date')}}<span aria-hidden="true" style="color: red;">*</span> <small>(Gift Voucher expiry date)</small></p>
                          <input type="date" name="expiry_date" class="form-control" id="expiry_date" value="{{old('expiry_date')}}" required>
                        </div>
                      </div>
                         <div class="col-md-4">
                        <div class="form-group">
                          <!--<label class="bmd-label-floating">Minimum Cart Value</label>-->
                          <p class="card-description">{{ __('Gift Voucher Amount')}}</p>
                          <input type="text" name=" reward_amount" class="form-control" required>
                        </div>
                      </div>

                   <!--     <div class="col-md-4">
                        <div class="form-group">
                          <p class="card-description">{{ __('keywords.Expiry Date')}}</p>
                          <input type="date" name="expiry_date" class="form-control" value="{{old('expiry_date')}}">
                        </div>
                      </div> -->
                    </div>

                    <div class="row">
                      <div class="col-md-12">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('Description')}}</label>
                          <textarea id="summernote" name="reward_description"  /></textarea>
                        </div>
                      </div>
                    </div>
                    <button type="submit" class="btn btn-primary pull-center">{{ __('keywords.Submit')}}</button>
                    <a href="{{route('RewardList')}}" class="btn btn-dark">{{ __('keywords.Close')}}</a>
                    <div class="clearfix"></div>
                  </form>
                </div>
              </div>
            </div>
			</div>
          </div>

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
          @endsection
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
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
          