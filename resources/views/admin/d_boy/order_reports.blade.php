@extends('admin.layout.app')
<?php use Carbon\carbon;
?>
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
    <hr><br><br>
    </div>
<div class="col-lg-12">
   <div><h2 style="color:black;font-size:21px;text-align:center"><b>Order Report</b></h2></div>
   <br>
<style>
.separator {
    display: flex;
    align-items: center;
    text-align: center;
}
.separator::before, .separator::after {
    content: '';
    flex: 1;
    border-bottom: 1px solid #000;
}
.separator::before {
    margin-right: .25em;
}
.separator::after {
    margin-left: .25em;
}
</style>

</div>
<div class="col-lg-12">
<div class="card">    
<div class="card-header card-header-primary">
<h4 class="card-title ">Order Report</h4>
</div><br> 

<div class="container"> <br> 
<table id="datatableDefaultt1" class="table text-nowrap w-100 table-striped">
    <thead class="thead-light">
        <tr>
            <th class="text-center">#</th>
                      <!--<th>ID</th>-->
                      <th>Order ID</th>
                      <th>Customer Name </th>
                      <th>Phone Number </th>
                      <th>Order Date</th>
                      <th>Sub Start Date</th>
                      <th>Sub End Date</th>
                      <th>Subscription duration</th>
                      <th>Number of deliveries</th>
                      <th>Number of subscriptions</th>
                      <th>Order Value</th>
                      <th>No. of canceled subscriptions</th>
                     <th>Actual order value</th> 
                      <th>Value of canceled subscriptions</th>
                      <th>Value of completed subscriptions </th>
                      <th>Value of pending subscriptions</th>
                      <th>Discount coupon code</th>
                      <th>Value of discount coupon code</th>
                      <th>Wallet Deduction amount</th>
                      <th>Card Deduction amount</th>
                      <th>Customer's location</th>
                    </thead>
                    <tbody>
                         @if(count($suborder)>0)
                        
                            @php $i=1; @endphp
                            @foreach($suborder as $sord)
                            <tr>
                            <td class="text-center">{{$i}}</td>
                            <td>{{$sord->cart_id}}</td>
                            <td>{{$sord->name}}</p></td>
                            <td>{{$sord->user_phone}}</td>
                            <td>{{date('Y-m-d', strtotime($sord->created_date))}}</td>
                            <td>{{$sord->min_date}}</td>
                            <td>{{$sord->max_date}}</td>
                            <td>{{$sord->total_delivery}} Week</td>
                             <?php
                             $sordercount =  DB::table('subscription_order')
                             ->where('cart_id',$sord->cart_id)
                             ->whereNotIn('subscription_order.order_status', ['Cancelled','Pause','Rejected'])
                             ->select('order_status','delivery_date','id','cart_id')
                             ->get();
                             $today = date('Y-m-d');
                             $emptyArray=array();
                             if($sordercount){
                                 foreach($sordercount as $sorder){
                                     if($sorder->order_status == 'Pending' && $sorder->delivery_date <= $today){
                                     }else{
                                        // echo $sorder->cart_id;
                                         array_push($emptyArray, $sorder->id);
                                     }
                                 }
                                 
                             }
                             ?>
                           
                            <td>{{count($emptyArray)}} </td>
                            <td>{{count($sordercount)}}</td>
                            <td>{{$sord->total_products_mrp}}</td>
                              <?php
                             $sorder =  DB::table('subscription_order')
                             ->where('cart_id',$sord->cart_id)
                             ->where('order_status','Cancelled')
                             ->count();
                             ?>
                            <td>{{$sorder}}</td>
                            <td>{{$sord->total_products_mrp - $sord->coupon_discount}}</td>
                             <?php
                             $sid =  DB::table('subscription_order')
                             ->where('cart_id',$sord->cart_id)
                             //->where('cart_id','QQOB534f')
                             ->where('order_status','Cancelled')
                             //->groupBy('cart_id')
                             ->pluck('store_order_id')->toArray();
                             
                             $price = DB::table('store_orders')
                             ->whereIn('store_order_id',array_unique($sid))
                             ->sum('total_mrp');
                            
                             ?>
                             <td>{{round($price, 2)}}</td>
                            <?php
                             $sid1 =  DB::table('subscription_order')
                             ->where('cart_id',$sord->cart_id)
                             ->where('order_status','Completed')
                             //->groupBy('cart_id')
                             ->pluck('store_order_id')->toArray();
                             
                             $price1 = DB::table('store_orders')
                             ->whereIn('store_order_id',array_unique($sid))
                             ->sum('total_mrp');
                            
                             ?>
                             <td>{{round($price1, 2)}}</td>
                             <?php
                             $sid2 =  DB::table('subscription_order')
                             ->where('cart_id',$sord->cart_id)
                             ->where('order_status','Pending')
                             //->groupBy('cart_id')
                             ->pluck('store_order_id')->toArray();
                             
                             $price2 = DB::table('store_orders')
                             ->whereIn('store_order_id',array_unique($sid))
                             ->sum('total_mrp');
                            
                             ?>
                             <td>{{round($price2, 2)}}</td>
                            <td>{{$sord->coupon_code}}</td>
                            <td>{{$sord->coupon_discount}}</td>
                            @if($sord->payment_method == 'Wallet')
                            <td>{{$sord->amount}}</td>
                            @else
                            <td>0</td>
                            @endif
                            @if($sord->payment_method == 'SI')
                            <td>{{$sord->amount}}</td>
                            @else
                            <td>0</td>
                            @endif
                            <td>{{$sord->society}},{{$sord->city}}</td>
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

<div>
 </div>

    @endsection
</div>