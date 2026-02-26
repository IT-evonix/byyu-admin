@extends('admin.layout.app')

<style>

   

    .material-icons{

        margin-top:0px !important;

        margin-bottom:0px !important;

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

<div class="col-lg-12">

<div class="card">    

<div class="card-header card-header-primary">

    <div class="row">

    <div class="col-md-6">

      <h1 class="card-title"><b>{{ __('keywords.Coupon')}} {{ __('keywords.List')}}</b></h1>

      </div>

       <div class="col-md-6">

      <a href="{{route('coupon')}}" class="btn btn-primary p-1 ml-auto" style="width:15%;float:right;padding: 3px 0px 3px 0px;">{{ __('keywords.Add')}}</a>

      </div>

       </div>

    </div>

<div class="container"><br>
<form action="{{route('couponlist')}}" method="get" >
                        <div class="form-row">
                        <div class="col-lg-3">
                            <lable> COUPON NAME :</lable>
                            <input type="text" value="{{ !empty(Request::get('search_couponname')) ? Request::get('search_couponname') : '' }}" name="search_couponname" aria-controls="editable-sample" class="form-control medium" placeholder="search coupon name"/>
                            </div>
                            <div class="col-lg-3">
                            <lable> CART VALUE :</lable>
                            <input type="text" value="{{ !empty(Request::get('search_discount')) ? Request::get('search_discount') : '' }}" name="search_discount" aria-controls="editable-sample" class="form-control medium" placeholder="search cart value"/>
                            </div>
                            <!-- <div class="col-lg-2">
                            <lable> AMOUNT :</lable>
                            <input type="text" value="{{ !empty(Request::get('search_amount')) ? Request::get('search_amount') : '' }}" name="search_amount" aria-controls="editable-sample" class="form-control medium" placeholder="search amount"/>
                            </div> -->
                            <div class="col-lg-3">
                            <lable> FROM DATE :</lable>
                            <input type="DATE" value="{{ !empty(Request::get('search_fromdate')) ? Request::get('search_fromdate') : '' }}" name="search_fromdate" aria-controls="editable-sample" class="form-control medium" placeholder="search from date"/>
                            </div>
                            <div class="col-lg-3">
                            <lable> TO DATE :</lable>
                            <input type="DATE" value="{{ !empty(Request::get('search_todate')) ? Request::get('search_todate') : '' }}" name="search_todate" aria-controls="editable-sample" class="form-control medium" placeholder="search to date"/>
                            </div>
                          
                          
        

                             </div>
                            <div class="form-row">
                                <div class="form-group col-md-2 noBottomMargin">
                                 <br>
                                 <input type="submit" name="submit" value="Search" class="btn btn-primary form-control">
                             </div>
                            <div class="form-group col-md-2 noBottomMargin">
                                <br>
                                <a href="{{route('couponlist')}}" class="btn reset-btn btn-block" style="background-color:ebeef4">Reset </a>
                             </div>
                             <div class="form-group col-md-2 noBottomMargin">
                                 <br>
                                 
                                 <input type="submit" name="Export" value="Export All" class="btn btn-success form-control">
                             </div>
                            </div>
                        </form>

<table id="datatableDefault" class="table text-nowrap w-100 table-striped">

    <thead class="thead-light">

        <tr>

            <th>#</th>

            <th>{{ __('keywords.Coupon Name')}}</th>
            
            <th>{{ __('keywords.Coupon Code')}}</th>

            <th>{{ __('keywords.Discount')}}</th>

            <th>{{ __('keywords.Amount')}}</th>

            <th>{{ __('keywords.From Date')}}</th>

            <th>{{ __('keywords.To Date')}}</th>

            <th>{{ __('keywords.Uses Limit Per User')}}</th>

            <th>{{ __('keywords.Cart Value')}}</th>

            <th>Coupon Visibility</th>

            <th class="text-center">{{ __('keywords.Actions')}}</th>

        </tr>

    </thead>

    <tbody>

           @if(count($coupon)>0)

          @php $i=1; @endphp

          @foreach($coupon as $cities)

        <tr>

            <td class="text-center">{{$i}}</td>

            <td>{{$cities->coupon_name}}</td>
            
            <td>{{$cities->coupon_code}}</td>

            <td>{{$cities->amount}}</td>

            <td>{{$cities->type}}</td>

            <td>{{$cities->start_date}}</td>

            <td>{{$cities->end_date}}</td>

            <td>{{$cities->uses_restriction}}</td>

            <td>{{$cities->cart_value}}</td>

            <td>{{$cities->coupon_visibility}}</td>



            <td class="td-actions text-center">

                <a href="{{route('editcoupon',$cities->coupon_id)}}" rel="tooltip" class="btn btn-success">

                    <i class="material-icons">edit</i>

                </a>

               <!--<a href="{{route('deletecoupon',$cities->coupon_id)}}" onClick="return confirm('Are you sure you want to permanently remove this Coupon.')" rel="tooltip" class="btn btn-danger">-->

               <!--     <i class="material-icons">close</i>-->

               <!-- </a>-->

            </td>

        </tr>

          @php $i++; @endphp

                 @endforeach

                  @else

                    <tr>

                      <td>{{ __('keywords.No data found')}}</td>

                    </tr>

                  @endif

    </tbody>

</table>

<br>

<div class="pull-right mb-1" style="float: right;">
  {{ $coupon->withQueryString()->links("pagination::bootstrap-4") }}
</div>
</div>

</div>

</div>

</div>

</div>

<div>

    </div>



    @endsection

</div>