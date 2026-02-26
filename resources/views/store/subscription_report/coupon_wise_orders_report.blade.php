@extends('store.layout.app')
<style>
    @media screen {
  #printSection {
      display: none;
  }
}

@media print {
  body * {
    visibility:hidden;
  }
  #printSection, #printSection * {
    visibility:visible;
  }
  #printSection {
    position:absolute;
    left:0;
    top:0;
  }
}



.dot1 {
  height: 15px;
  width: 15px;
  background-color: #bbb;
  border-radius: 50%;
  display: inline-block;
}

.dot2 {
  height: 15px;
  width: 15px;
  background-color:#18d26b !important;
  border-radius: 50%;
  display: inline-block;
}

.dot3 {
  height: 15px;
  width: 15px;
  background-color:red;
  border-radius: 50%;
  display: inline-block;
}

.dot4 {
  height: 15px;
  width: 15px;
  background-color:orange;
  border-radius: 50%;
  display: inline-block;
}

.dot5 {
  height: 15px;
  width: 15px;
  background-color:blue;
  border-radius: 50%;
  display: inline-block;
}

#modaldialogss {
    max-width: 650px;
    margin: 1.75rem auto;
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
      <h4 class="card-title ">{{ __('keywords.All orders')}}</h4>
    </div>
	<br>
<div class="container-fluid">
 <div class="row">
<div class="col-lg-12">
<form action="{{route('coupon_wise_orders_report')}}" method="get" >
<div class="form-row">
 
    <div class="col-lg-6">
        <lable>Coupon Code / User Name : </lable>
        <input type="text" placeholder="Coupon Code / User Name" value="{{ !empty(Request::get('search_data')) ? Request::get('search_data') : '' }}" name="search_data"  id="search_data" aria-controls="editable-sample" class="form-control medium" />
    </div>
    <br><br><br>
    
     <div class="form-group col-md-2 noBottomMargin">
         <br>
         <input type="submit" name="submit" value="Search" class="btn btn-primary form-control">
     </div>
    <div class="form-group col-md-2 noBottomMargin">
        <br>
        <?php $orders_statuss="orders_status=All";?>
        <a href="{{route('coupon_wise_orders_report',@$orders_statuss)}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
     </div>
    
     </div>
</form> 
</div>
</div>
</div>
<div class="container"> <br> 
<table id="datatableDefault1" class="table table-striped text-nowrap w-100">
    <thead class="thead-light">
       <tr>
        <th class="text-center">#</th>
        <th>User Name</th>
        <th>Email Id</th>
        <th>User Phone No</th>
        <th>Coupon Code</th>
        <th>Coupon Count</th>
        <th>Order No </th>
        <th>Barcode</th>
        <th>Delivery Date</th>
        <th>Discount Amount</th>
        <th>Rate</th>
        <th>Type of Discount</th>
        </tr>
    </thead>
    <tbody>
           @if(count($ordss)>0)
          @php $i=1; @endphp
          
          <?php //print_r($ordss);die();?>
          @foreach($ordss as $ords)
        <tr>
            <td class="text-center">{{$i}}</td>
            <td>{{$ords->name}}</td>
            <td>{{$ords->email}}</td>
            <td>{{$ords->user_phone}}</td>
            <td>{{$ords->coupon_code}}</td>
            <td>{{$ords->total_coupon}}</td>
            <td>{{$ords->cart_id}}</td>
            <td>{{$ords->barcode}}</td>
            <td>{{$ords->delivery_date}}</td>
            <td>{{$ords->coupon_discount}}</td>
            <?php
            $coupon_code = DB::table('coupon')->where('coupon_code',$ords->coupon_code)->select('type','max_discount_amount')->first();
          
            ?>
           @if($coupon_code)
            <td>{{@$coupon_code->max_discount_amount}} {{@$coupon_code->type}}</td>
            <td>Product Wise</td>
            @else
            <td>-</td>
            <td>Product Wise</td>
            @endif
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

</div>
</div>
</div>
</div>
</div>
<div>
</div>
@endsection
</div>