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
                  <h4 class="card-title">Add Special Day Products for {{$day->title}}</h4>
                  <form class="forms-sample" action="{{route('specialDayProductsUpdate', $day->id)}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="bmd-label-floating">Products</label>
                                <br>
                                <table class="table table-striped text-nowrap w-100">
                                    <thead class="thead-light">
                                        <tr>
                                            <th class="text-center">Checkbox</th>
                                            <th>{{ __('keywords.Product')}} {{ __('keywords.Image')}}</th>
                                            <th>{{ __('keywords.Product')}} {{ __('keywords.Name')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($products as $product)
                                    <tr>
                                        <td><input type="checkbox" id="{{$product->product_name.$product->product_id}}" name="product[]" value="{{$product->product_id}}" @if(in_array($product->product_id,$productAdded)) checked @endif></td>
                                        <td><img src="{{$url_aws.$product->product_image}}" alt="image"  style="width:50px;height:50px; border-radius:50%"/></td>
                                        <td><label for="{{$product->product_name.$product->product_id}}"> {{$product->product_name}}</label></td>
                                    </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <br>
                    <button type="submit" class="btn btn-primary pull-center">{{ __('keywords.Submit')}}</button>
                    <a href="{{route('SpecialDaysList')}}" class="btn">{{ __('keywords.Close')}}</a>
                    <div class="clearfix"></div>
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



