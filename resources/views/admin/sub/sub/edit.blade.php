@extends('admin.layout.app')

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
                  <h4 class="card-title">{{ __('keywords.Edit')}} {{ __('keywords.Sub-Admin')}}</h4>
                  <form class="forms-sample" action="{{route('UpdateSubadmin', $subadmin->id)}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}
                </div>
                <div class="card-body">
                     <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Sub Admin Name')}} <span style="color: red">*</span></label>
                          <input type="text" name="name" class="form-control" value="{{$subadmin->name}}"  pattern="[A-Za-z\s]{0,50}" required>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Email')}} <span style="color: red">*</span></label>
                          <input type="email" name="email" class="form-control" value="{{$subadmin->email}}" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2, 4}$" required>
                        </div>
                      </div>
                      
                      

                    </div>
                    
                     <div class="row">
                      <div class="col-md-6">
                        <label class="bmd-label-floating">{{ __('keywords.Image')}} </label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile" name="image"/>
                            <label class="custom-file-label" for="customFile">Choose file</label>
                          </div>
                          
                          <br>&nbsp;&nbsp;
                          <div id="imagePreview"><img src="{{$url_aws.$subadmin->admin_image}}" alt="sub admin image" style="width:100px; height:100px; border-radius:50%;"/></div>
                         <!--<img src="{{$url_aws.$subadmin->admin_image}}" alt="sub admin image" style="width:50px; height:50px; border-radius:50%;"/>-->
                      </div>
                         
                       <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Role Name')}} <span style="color: red">*</span></label>
                            <select name="role_id" class="form-control" required>
                               <option disabled >{{ __('keywords.Select')}} {{ __('keywords.Role Name')}}</option>
                              @foreach($roles as $role) 
                              <option value="{{$role->role_id}}" @if($subadmin->role_id==$role->role_id)selected @endif >{{$role->role_name}}</option>
                               @endforeach
                          </select>
                        </div>
                        </div>
                    
                    </div>
                      <div class="row">
                        <!--  <div class="col-md-6">-->
                        <!--    <div class="form-group">-->
                        <!--      <label class="bmd-label-floating">Store Name</label>-->
                        <!--        <select name="store_id" class="form-control" required>-->
                        <!--           <option disabled selected value="">Select Store Name</option>-->
                        <!--          @foreach($stores as $store) -->
                        <!--          <option value="{{$store->id}}" @if($subadmin->store_id==$store->id)selected @endif>{{$store->store_name}}</option>-->
                        <!--           @endforeach-->
                        <!--      </select>-->
                        <!--    </div>-->
                        <!--</div>-->
                     <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Password')}}</label>
                       <!--    <input type="text" name="password" class="form-control" value="{{$subadmin->password}}"> -->
                          <input type="password" placeholder="Enter New Password If you want to change" name="password" class="form-control">
                        </div>
                      </div>
                       
                      </div>

                   
                    
                    <br>
                    <button type="submit" class="btn btn-primary pull-center">{{ __('keywords.Submit')}}</button>
                    <a href="{{route('subadminlist')}}" class="btn">{{ __('keywords.Close')}}</a>
                    <div class="clearfix"></div>
                  </form>
                </div>
              </div>
            </div>
			</div>
          </div>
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
              $('#adminForm + embed').remove();
              $('#imagePreview').html('<embed src="'+e.target.result+'" style="width: 100px;height: 100px;border-radius: 50%;"/>');
          };
          reader.readAsDataURL(input.files[0]);
      }
    }

    $("#customFile").change(function () {
        filePreview(this);
    });
  });
</script>