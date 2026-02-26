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
                  <h4 class="card-title">{{ __('keywords.Update')}} {{ __('keywords.Delivery Charge')}}</h4>
                  <form class="forms-sample" action="{{route('updateDeliveryCharge',$deliverycharge->id)}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}
                </div>
                <div class="card-body">
                      <div class="row">
                        <div class="col-md-6">
                          <div class="form-group">
                            
                            <label class="bmd-label-floating">{{ __('keywords.Minimum Cart Value')}} *</label>
                            <input type="number" name="minimum_cart_value" class="form-control" value="{{$deliverycharge->minimum_cart_value}}" pattern="[0-9]{0,5}" required>
                          </div>
                        </div>
                      </div>

                        <div class="row">
                          <div class="col-md-6">
                            <div class="form-group">
                              <label class="bmd-label-floating">{{ __('keywords.Maximum Cart Value')}} *</label>
                              <input type="number" name="maximum_cart_value" class="form-control" value="{{$deliverycharge->maximum_cart_value}}" pattern="[0-9]{0,50}" required>
                            </div>
                          </div>
                        </div>

                        <div class="row">
                          <div class="col-md-6">
                            <div class="form-group">
                              <label class="bmd-label-floating">{{ __('keywords.Delivery Charge')}} *</label>
                              <input type="number" name="delivery_charge" class="form-control" value="{{$deliverycharge->delivery_charge}}" pattern="[0-9]{0,50}" required>
                            </div>
                          </div>
                        </div>
                        
                        <div class="row">
                          <div class="col-md-6">
                            <div class="form-group">
                              <label class="bmd-label-floating mr-2" style="float:left;">{{ __('keywords.Status')}} *</label>         
                              <div class="col-md-3"  style="float:left;">
                                <input type="radio" id="active" name="status" value="1" @if($deliverycharge->status == 1) checked @endif>
                                    <label for="On">{{ __('keywords.Active')}}</label>
                              </div>
                              <div class="col-md-3" style="float:left;">
                                    <input type="radio" id="inactive" name="status" value="0" @if($deliverycharge->status == 0) checked @endif>
                                    <label for="Off">{{ __('keywords.Inactive')}}</label><br>
                              </div> 
                              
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



