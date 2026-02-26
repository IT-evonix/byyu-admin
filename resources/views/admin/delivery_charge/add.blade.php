@extends('admin.layout.app')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>  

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
                  <h4 class="card-title">{{ __('keywords.Add')}} {{ __('Delivery Charge')}}</h4>
                  <form class="forms-sample" action="{{route('addNewDeliveryCharge')}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}
                </div>
                <div class="card-body">
                      <div class="row">
                        <div class="col-md-6">
                          <div class="form-group">
                            <label class="bmd-label-floating">{{ __('Minimum Cart Value')}} *</label>
                            <input type="number" name="minimum_cart_value" class="form-control" value="{{old('minimum_cart_value')}}" pattern="[0-9]{0,5}" required>
                          </div>
                        </div>
                      </div>

                        <div class="row">
                          <div class="col-md-6">
                            <div class="form-group">
                              <label class="bmd-label-floating">{{ __('Maximum Cart Value')}} *</label>
                              <input type="number" name="maximum_cart_value" class="form-control" value="{{old('maximum_cart_value')}}" pattern="[A-Za-z\s]{0,50}" required>
                            </div>
                          </div>
                        </div>

                        <div class="row">
                          <div class="col-md-6">
                            <div class="form-group">
                              <label class="bmd-label-floating">{{ __('Delivery Charge')}} *</label>
                              <input type="number" name="delivery_charge" class="form-control" value="{{old('delivery_charge')}}" pattern="[A-Za-z\s]{0,50}" required>
                            </div>
                          </div>
                        </div>
            
                    <br>
                    <button type="submit" class="btn btn-primary pull-center">{{ __('keywords.Submit')}}</button>
                    <a href="{{route('deliveryChargelist')}}" class="btn">{{ __('keywords.Close')}}</a>
                    <div class="clearfix"></div>
                    </div> 
                  </form>
                </div>
              </div>
            </div>
			</div>
          </div>
@endsection

<script src="{{url('assets/theme_assets/plugins/bs-custom-file-input/dist/bs-custom-file-input.min.js')}}"></script>
<script>
  $(document).ready(function() {
    bsCustomFileInput.init();
  });
</script>



