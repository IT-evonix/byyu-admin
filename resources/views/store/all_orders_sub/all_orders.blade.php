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

.dot6 {
  height: 15px;
  width: 15px;
  background-color:#990000;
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
               <form action="{{route('store_all_orders_sub')}}" method="get" >
                        <div class="form-row">
                            <div class="col-lg-3">
                            <lable>Order ID/User Name:</lable>
                            <input type="text" value="{{ !empty(Request::get('search_orderid')) ? Request::get('search_orderid') : '' }}" name="search_orderid" aria-controls="editable-sample" class="form-control medium" placeholder="Order Id/User Name"/>
                            </div>  
                            <!--<div class="col-lg-2">
                            <lable>Order Status:</lable>
                            <select name='search_order_status' id="search_order_status" class="form-control">
                            <option value="none"  {{ Request::get('search_order_status') == 'none' ? 'selected' : '' }}>Status</option>
                            <option value="Pending" {{ Request::get('search_order_status') == 'Pending' ? 'selected' : '' }}>Active</option>
                            <option value="Completed" {{ Request::get('search_order_status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                            <option value="Cancelled" {{ Request::get('search_order_status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            </div> --> 
                            <div class="col-lg-3">
                                <lable>Order Date:</lable>
                                <input type="date" value="{{ !empty(Request::get('search_order_date')) ? Request::get('search_order_date') : '' }}" name="search_order_date" aria-controls="editable-sample" class="form-control medium" placeholder="Search Order Id"/>
                            </div>
                             <div class="form-group col-md-2 noBottomMargin">
                                 <br>
                                 <input type="submit" name="submit" value="Search" class="btn btn-primary form-control">
                             </div>
                            <div class="form-group col-md-2 noBottomMargin">
                                <br>
                                <a href="{{route('store_all_orders_sub')}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                             </div>
                             <!--<div class="form-group col-md-2 noBottomMargin">-->
                             <!--   <br>-->
                             <!--     <input type="submit" name="Export" value="Export All" class="btn btn-success form-control">-->
                             <!-- </div>-->
                             
                             </div>
                        </form> 
</div>
</div>
</div>

<form class="forms-sample" action="{{route('update_delivery_status_vendor')}}" method="post" enctype="multipart/form-data">
{{csrf_field()}}
<div class="row">
<div class="col-md-3" align="center">
<input type="hidden" id="subscription_list" name="subscription_list">
<button type="submit" class="btn btn-primary pull-center">{{ __('Update Order Status')}}</button>
</div>
</div>

<div class="clearfix"></div>
</form>

<div class="container"> <br> 
<table id="datatableDefault" class="table table-striped text-nowrap w-100">
    <thead class="thead-light">
        <tr>
            <th class="text-center">#</th>
            <th>Select All<br><input type="checkbox" id="checkall" class="from-control checkboxid" onclick="toggle(this)"></th>
            <th>ORDER ID</th>
            <th>{{ __('keywords.Cart price')}}</th>
            <th>{{ __('keywords.User')}}</th>
            <th>Order Date</th>
            <th>Delivery Date</th>
            <th>{{ __('keywords.Status')}}</th>
            <th>{{ __('keywords.Payment Method')}}</th>
            <th>{{ __('Update Status')}}</th>
            <th>{{ __('keywords.Details')}}</th>
        </tr>
    </thead>
    <tbody>
           @if(count($ord)>0)
          @php $i=1; @endphp
          @foreach($ord as $ords)
        <tr>
            <td class="text-center">{{$i}}</td>
            <td>@if($ords->order_status !="Completed" && $ords->order_status !="Out_For_Delivery" && $ords->order_status !="Refund" && $ords->order_status !="Cancelled")
            <input onclick="checkboxcheck()" type="checkbox" id="ids" name="id" class="from-control checkboxids" value="{{$ords->cart_id}}">
            @endif
            </td>
            <td>{{$ords->cart_id}}</td>
            <!--<td>{{number_format($ords->total_price,2)}}</td>-->
            <td>{{number_format($ords->total_products_mrp-$ords->coupon_discount,2)}}</td>
            <td>{{$ords->name}}<p style="font-size:14px">({{$ords->user_phone}})</p></td>
             <td>{{$ords->order_date}}</td>
             <td>{{$ords->delivery_date}}</td>
              @if($ords->order_status==NULL || $ords->order_status=="")
             <td><p><span class="dot" style="color:orange"></span><b style="color:orange">NOT PLACED</b></p></td>
            @endif 
            
            @if($ords->order_status == "Pending" || $ords->order_status == "pending")
            <td><p><span class="dot" style="color:orange"></span><b style="color:orange">Pending</b></p></td>
            <!--<td><p><span class="dot" style="color:orange"></span><b style="color:orange">Active</b></p></td>-->
            @endif 
            
            @if($ords->order_status=="Processing" || $ords->order_status=="Processing")
             <td><p><span class="dot" style="color:#2dccff"></span><b style="color:#2dccff">Processing</b></p></td>
            @endif
            
            @if($ords->order_status=="out_for_delivery" || $ords->order_status=="Out_For_Delivery")
             <td><p><span class="dot" style="color:#3865a3"></span><b style="color:#3865a3">Out For Delivery</b></p></td>
            @endif
             @if($ords->order_status=="Cancelled" || $ords->order_status=="cancelled")
             <td><p><span class="dot" style="color:red"></span><b style="color:red">Cancelled</b></p></td>
            @endif
             @if($ords->order_status=="Completed" || $ords->order_status=="completed")
             <!--<td><p><span class="dot" style="color:green"></span><b style="color:green">Inative</b></p></td>-->
             <td><p><span class="dot" style="color:green"></span><b style="color:green">Completed</b></p></td>
            @endif
            
            @if($ords->order_status=="Ready_For_Pickup" || $ords->order_status=="ready_for_pickup")
             <td><p><span class="dot" style="color:purple"></span><b style="color:purple">Ready For Pickup</b></p></td>
            @endif
            
             @if($ords->order_status =="Refund" || $ords->order_status =="Refund")
            <td><p><span class="dot" style="color:#ab352c"></span><b style="color:#ab352c">Refund</b></p></td>
            @endif
            
              <td>
                  
                  @if($ords->si_order == 'no')
                  @if($ords->payment_method == "COD" || $ords->payment_method == "cod" || $ords->payment_method == "Cod" || $ords->payment_method == "COD") 
                  <b style="color:green"> {{$ords->payment_method}}
                  @else 
                  <b style="color:green"> Card Payment
                  @endif 
                  </b>
                  @else
                   <b style="color:green"> Card Payment </b>
                  @endif
                  </td>
                <td> 
                <?php
                if( $ords->order_status == "Pending"){ ?>
                <form action="{{route('processing_order')}}" method="post" > 
                {{csrf_field()}}
                <input type="hidden" id="cart_id" name="cart_id" value="{{$ords->cart_id}}">
                <input type="submit" name="submit" value="Processing" class="btn btn-info form-control" style="color:#fff;padding:5px;width: 50%;">
                </form>
                <?php } ?>
                
                <?php
                if( $ords->order_status == "Processing"){ ?>
                <form action="{{route('ready_for_pickup')}}" method="post" > 
                {{csrf_field()}}
                <input type="hidden" id="cart_id" name="cart_id" value="{{$ords->cart_id}}">
                <input type="submit" name="submit" value="Ready For Pickup" class="btn btn-info form-control" style="color:#fff;padding:5px;width: 50%;">
                </form>
                <?php } ?>
                <?php
                if( $ords->order_status == "Ready_For_Pickup"){ ?>
                <form action="{{route('out_for_delivery')}}" method="post" > 
                {{csrf_field()}}
                <input type="hidden" id="cart_id" name="cart_id" value="{{$ords->cart_id}}">
                <input type="submit" name="submit" value="Out For Delivery" class="btn btn-info form-control" style="color:#fff;padding:5px;width: 50%;">
                </form>
                <?php } ?>
                </td>
                <td><button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal1{{$ords->cart_id}}">{{ __('keywords.Details')}}</button>
                &nbsp; &nbsp;<a target="_blank" rel="noopener noreferrer" style="margin-right: 10px; !important" href="{{ENV('APP_URL')}}vendors/store/invoice/{{$ords->cart_id}}/{{$ords->delivery_date}}" class="btn btn-success">Invoice</a>
                &nbsp; &nbsp;<a target="_blank" rel="noopener noreferrer"  href="{{ENV('APP_URL')}}vendors/store/invoice/a4/{{$ords->cart_id}}/{{$ords->delivery_date}}" class="btn btn-success">
                A4 Invoice
                </a></td>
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

<?php 
$search_orderid=Request::get('search_orderid');

// if(empty($search_orderid))
// {
    
?>
@if ($ord->lastPage() > 1)
<?php  
$str_pre=$ord->url($ord->currentPage()-1);
$str_pre1=explode("?",$str_pre);
$search_pre=$str_pre1[0]."?".$str_pre1[1].'&search_orderid='.$search_orderid;
?>

<?php  
$str_nxt=$ord->url($ord->currentPage()+1);
$str_nxt1=explode("?",$str_nxt);
$search_nxt=$str_nxt1[0]."?".$str_nxt1[1].'&search_orderid='.$search_orderid;
?>
<nav aria-label="Page navigation example">
<ul class="pagination">
<li class="page-item {{ ($ord->currentPage() == 1) ? ' disabled' : '' }}">
<a class="page-link" href="{{$search_pre}}" aria-label="Previous">
<span aria-hidden="true">&laquo;</span>
<span class="sr-only">Previous</span>
</a>
</li>
@for ($i = 1; $i <= $ord->lastPage(); $i++)
<?php 
$str=$ord->url($i);
$str1=explode("?",$str);
$search=$str1[0]."?".$str1[1].'&search_orderid='.$search_orderid;
?>
<?php 
$pagess=@$_GET['page'];
?>
@if($pagess > 7)

@if($i == 1 || $i == 2)
<li class="page-item {{ ($ord->currentPage() == $i) ? ' active' : '' }}" ><a class="page-link" href="{{ $search }}">{{ $i }}</a></li>
@else

@if(($pagess-4) < $i  && ($pagess+3) >= $i )
<li class="page-item {{ ($ord->currentPage() == $i) ? ' active' : '' }}" ><a class="page-link" href="{{ $search }}">{{ $i }}</a></li>
@else

@if($i == 3)
<li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
@endif

@if(($ord->lastPage()-2) == $i)
<li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
@endif

@if(($ord->lastPage()-1) <= $i)
<li class="page-item {{ ($ord->currentPage() == $i) ? ' active' : '' }}" ><a class="page-link" href="{{ $search }}">{{ $i }}</a></li>
@endif

@endif

@endif

@else
@if($i <= 10 && $pagess <= 10)
<li class="page-item {{ ($ord->currentPage() == $i) ? ' active' : '' }}" ><a class="page-link" href="{{ $search }}">{{ $i }}</a></li>
@else
@if(($ord->lastPage()-2) == $i)
<li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
@endif
@if(($ord->lastPage()-1) <= $i)
<li class="page-item {{ ($ord->currentPage() == $i) ? ' active' : '' }}" ><a class="page-link" href="{{ $search }}">{{ $i }}</a></li>
@endif
@endif     
@endif

@endfor
<li class="page-item {{ ($ord->currentPage() == $ord->lastPage()) ? ' disabled' : '' }}">
<a class="page-link" href="{{$search_nxt}}" aria-label="Next">
<span aria-hidden="true">&raquo;</span>
<span class="sr-only">Next</span>
</a>
</li>
</ul>
</nav>
@endif

<?php //} ?>
<br><br>










</div>
</div>
</div>
</div>
</div>
<div>
</div>

<br><br><br><br><br><br><br><br>
<!--/////////details model//////////-->
<!--/////////details model//////////-->
@foreach($ord as $ords)
 <div id="printThis">
<div class="modal fade" id="exampleModal1{{$ords->cart_id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="container">
     
    	<div class="modal-dialog" id="modaldialogss" role="document">
    		<div class="modal-content">
    			<div class="modal-header">
    				<h5 class="modal-title" id="exampleModalLabel">{{ __('keywords.Order Details')}}</h5>
    					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
    						<span aria-hidden="true">&times;</span>
    					</button>
    			</div>
        <div class="material-datatables">
              <form role="form" method="post" action="" >
            <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%" data-background-color="purple">

                
                <tbody>
                    <tr>
                        <td colspan="6">
                            <table class="table">
                                <tr>
                                    <td valign="top" style="width:50%">
                                    <strong> {{ __('keywords.Order_Id')}} : </strong> {{$ords->cart_id}}
                                    <br />
                                      <strong>{{ __('keywords.Customer_name')}} : </strong>{{$ords->receiver_name}}<br/>
                                        <strong>{{ __('keywords.Contact')}} : </strong>{{$ords->receiver_phone}}<br/> 
                                    <!--<strong>  {{ __('keywords.Delivery_Date')}} : </strong>{{$ords->delivery_date}} -->
                                    <strong>  Order Date : </strong>{{$ords->order_date}}
                                    <br />
                                    <strong>  {{ __('keywords.Time_Slot')}} : </strong>{{$ords->time_slot}}
                                    <br />
                                    </td>
                                    <td  style="width:50%" align="right">
                                        <strong> {{ __('keywords.Delivery Address')}} </strong><br />
                                      
                                        <b>{{$ords->type}} :</b> {{$ords->house_no}},{{$ords->society}},<br>@if($ords->landmark !=NULL) {{$ords->landmark}},<br>@endif {{$ords->city}},{{$ords->state}},<br>
                                          {{$ords->pincode}}
                                     </td>
                                    
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <th>Barcode</th>
                        <th>{{ __('keywords.Product_Name')}}</th>
                        <th>{{ __('keywords.Qty')}}</th>
                        <th>{{ __('keywords.Tax')}}</th>
                        <th>{{ __('keywords.Price')}}</th>
                        <th>{{ __('keywords.Total_Price')}}</th>
                    </tr>
                    @if(count($details)>0)
                            @php $i=1; @endphp
                                      
                          <tr>             
                        @foreach($details as $detailss)
                          @if($detailss->order_cart_id==$ords->cart_id)
                            <td>{{$detailss->ean}}</td>
                            <td><p><img style="width:25px;height:25px; border-radius:50%" src="{{url($detailss->varient_image)}}" alt="$detailss->product_name">  {{$detailss->product_name}}({{$detailss->quantity}}{{$detailss->unit}})</p>
                            </td>
                            <td>{{$detailss->qty}}</td>
                            <td> @if($detailss->tx_per == 0 || $detailss->tx_per == NULL)0 @else {{$detailss->tx_per}}@endif % @if($detailss->tx_per != 0 && $detailss->tx_name != NULL)({{$detailss->tx_name}})@endif</td>
                            <td>
                            <p><span style="color:grey">{{number_format(($detailss->price/$detailss->qty),2)}}</span></p>
                            </td>
                            <td> 
                            <p><span style="color:grey">{{number_format(($detailss->price),2)}}</span></p>
                            </td>
    		          	  @endif
    		          	
    		          	  
    		          	  
    		          	  
    		          	  
                         </tr>
                            @php $i++; @endphp
                            
                            
                            
                            
                            @endforeach
                          @else
                            <tr>
                              <td>{{ __('keywords.No_data_found')}}</td>
                            </tr>
                                  @endif
                   
                   
                    <tr>
                        <td colspan="5" class="text-right"><strong class="pull-right">Total {{ __('keywords.Products_Price')}} : </strong></td>
                         <td  class="text-right" colspan="1">
                            <!--<strong>{{number_format($ords->price_without_delivery,2)}}</strong>-->
                            <strong>{{number_format($ords->total_products_mrp,2)}}</strong>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5"  class="text-right"><strong class="pull-right">{{ __('keywords.Delivery_Charge')}} : </strong></td>
                         <td  class="text-right"  colspan="1">
                            <strong >{{number_format($ords->delivery_charge,2)}}</strong>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5"  class="text-right"><strong class="pull-right">Coupon Discount : </strong></td>
                         <td  class="text-right"  colspan="1">
                            <strong >{{number_format($ords->coupon_discount,2)}}</strong>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" class="text-right"><strong class="pull-right">{{ __('keywords.Net_Total(Payable)')}}:</strong></td>
                        <!--<td  class="text-right" colspan="1">{{number_format($ords->rem_price,2)}}</td>-->
                        <td  class="text-right" colspan="1"> <strong>{{number_format(($ords->total_products_mrp-$ords->coupon_discount),2)}}</strong></td>
                    </tr>
                </tbody>
            </table>
            
            


            
            </form>
        </div>
         <div class="modal-footer">
       <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">{{ __('keywords.Close')}}</button>
      </div>
    </div>
    
    <!-- end content-->
</div></div>
                            <!--  end card  -->
	
		</div>
	</div>
</div>

@endforeach                       



<script>
function toggle(source) {
  var checkBox = document.getElementById("checkall");
  if (checkBox.checked == true){
  $('#vefiy_check').prop('disabled', false);
  }else
  {
    $('#vefiy_check').prop('disabled', true);
  }
  
  checkboxes = document.getElementsByName('id');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
  
var array = []
var checkboxes = document.querySelectorAll('input[type=checkbox]:checked')

for (var i = 0; i < checkboxes.length; i++) {
array.push(checkboxes[i].value);
}
document.getElementById("subscription_list").value=array;
}


function checkboxcheck()
{
  checkboxes = document.getElementsByName('id');
  for(var i=0, n=checkboxes.length;i<n;i++) {
  if (checkboxes[i].checked == true){
  $('#vefiy_check').prop('disabled', false);
//   return false;
  }else
  {
    $('#vefiy_check').prop('disabled', true);
  }
  }

var array = []
var checkboxes = document.querySelectorAll('input[type=checkbox]:checked')

for (var i = 0; i < checkboxes.length; i++) {
array.push(checkboxes[i].value);
}
document.getElementById("subscription_list").value=array;
}
</script>


@endsection
</div>