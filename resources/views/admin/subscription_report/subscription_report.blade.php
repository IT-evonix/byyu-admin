@extends('admin.layout.app')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<link href="{{url('assets/select/styles/multiselect.css')}}" rel="stylesheet"/>
<script src="{{url('assets/select/scripts/multiselect.min.js')}}"></script>
<style>
#testSelect1_multiSelect {
width: 100%;
}

#testSelect1ss{
    padding-top:18px !important;
}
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
</style>

  <style>
    /* Loader container */
    .loader-container {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent black overlay */
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 9999; /* Ensure it's on top of other elements */
    }

    /* Loader animation (you can replace this with your own loader) */
    .loader {
      border: 16px solid #f3f3f3; /* Light grey */
      border-top: 16px solid #3498db; /* Blue */
      border-radius: 50%;
      width: 120px;
      height: 120px;
      animation: spin 2s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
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
      <h4 class="card-title ">{{$title}}</h4>
    </div>
<br>
<div class="container-fluid">
 <div class="row">
<div class="col-lg-12">

                    <form id="form-filter"  action="{{route('all_orders_report_admin')}}" method="get" >
                    <div class="form-row">
                        <input type="hidden" name="per_page" class="per_page" id="per_page" value="{{$per_page ?? 20}}">
                            
                            <div class="col-lg-2">
                            <lable>Order Status:</lable>
                            <input type="hidden" value="{{$orders_status}}" >
                            <select class="form-control" id="orders_status" name="orders_status">
                                <option value="">Select Status</option>
                                <option value="All">All</option>
                                <option value="Pending">Placed</option>
                                <option value="Processing">Processing</option>
                                <option value="Ready_For_Pickup">Ready For Pickup</option>
                                <option value="Out_For_Delivery">Out For Delivery</option>
                                <option value="Completed">Completed</option>
                                <option value="Cancelled">Cancelled</option>
                                <option value="Refund">Refund</option>
                            </select>
                            <script type="text/javascript">
                            document.getElementById('orders_status').value="{{$orders_status}}";
                            </script>
                            </div>
                            
                            
                            <div class="col-lg-6">
                            <lable>Order ID/Product ID/Customer Name/Customer Phone:</lable>
                            <!--<input type="hidden" value="{{$orders_status}}" id="orders_status" name="orders_status">-->
                            <input type="text" value="{{ !empty(Request::get('search_orderid')) ? Request::get('search_orderid') : '' }}" name="search_orderid" id="search_orderid" aria-controls="editable-sample" class="form-control medium" placeholder="Order ID/Product ID/Customer Name/Customer Phone"/>
                            </div>  
                            
                            <!--<div class="col-lg-3">
                            <lable>Time Slot:</lable>
                            <select id='time_slots' name="time_slots"  class="form-control" >
                            <option value="">Select Time Slot </option>    
                            @foreach($timeslots_list as $timeslotslist)
                            <option value="{{$timeslotslist->time_slots}}">{{$timeslotslist->time_slots}}</option>
                            @endforeach
                            </select>
                            <span id="time_slots_error" style="display:none"><b style="color:red;">Please select time slot</b></span>
                            <script type="text/javascript">
                            document.getElementById('time_slots').value="{{ !empty(Request::get('time_slots')) ? Request::get('time_slots') : '' }}";
                            </script>                            
                            </div>
                            <br><br><br>
                            
                            -->
                            <div class="col-lg-2">
                                <lable>Delivery From Date :</lable>
                                <input type="date" value="{{ !empty(Request::get('from_order_date')) ? Request::get('from_order_date') : '' }}" name="from_order_date"  id="from_order_date" aria-controls="editable-sample" class="form-control medium" />
                            </div>
                            <div class="col-lg-2">
                                <lable>Delivery To Date :</lable>
                                <input type="date" value="{{ !empty(Request::get('to_order_date')) ? Request::get('to_order_date') : '' }}" name="to_order_date" id="to_order_date" aria-controls="editable-sample" class="form-control medium" />
                            </div>
                            
                           <!-- 
                            <div class="col-lg-6" id="testSelect1ss1">   
                            <lable>Select Area:</lable>
                            <select id='testSelect1' name="society[]"  class="form-control" multiple>
                            @foreach($store_area_list as $areas)
                            <option value="{{$areas->society_id}}" <?php if(!empty($society) > 0 ) { for($i=0;$i<count($society);$i++) { if($society[$i] == $areas->society_id) { ?> selected="selected" <?php }  } } ?> >{{$areas->society_name}} </option>
                            @endforeach
                            </select>
                            </div>
                           
                            <br><br><br><br>
                            <div class="col-lg-3">
                                <lable>Order From Date :</lable>
                                <input type="date" value="{{ !empty(Request::get('from_orders_date')) ? Request::get('from_orders_date') : '' }}" name="from_orders_date"  id="from_orders_date" aria-controls="editable-sample" class="form-control medium" />
                            </div>
                            <div class="col-lg-3">
                                <lable>Order To Date :</lable>
                                <input type="date" value="{{ !empty(Request::get('to_orders_date')) ? Request::get('to_orders_date') : '' }}" name="to_orders_date" id="to_orders_date" aria-controls="editable-sample" class="form-control medium" />
                            </div>
                            
                            <div class="col-lg-6">
                            </div>    
                            
                             -->
                            
                             <div class="form-group col-md-2 noBottomMargin">
                                 <br>
                                 <input type="submit" name="submit" value="Search" class="btn btn-primary btn-search form-control">
                             </div>
                            <div class="form-group col-md-2 noBottomMargin">
                                <br>
                                <?php $orders_statuss1="orders_status=All";?>
                                <a href="{{route('all_orders_report_admin',$orders_statuss1)}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                             </div>
                             <div class="form-group col-md-2 noBottomMargin">
                                 <br>
                                 <input type="submit" name="Export" value="Export All" class="btn btn-success form-control">
                             </div>
                             </div>
                        </form> 
                        
        <!--<a type="button" class="btn btn-success" onclick=export_all_reports();>Export All</a>-->

</div>
</div>
</div>

<!--<form class="forms-sample" action="{{route('update_delivery_status')}}" method="post" enctype="multipart/form-data" onsubmit="submitForm()">-->
<!--{{csrf_field()}}-->
<!--<div class="row">-->
<!--<div class="col-md-3" align="center">-->
<!--<input type="hidden" id="subscription_list" name="subscription_list">-->
<!--<button type="submit" class="btn btn-primary pull-center">{{ __('Update Order Status')}}</button>-->
<!--</div>-->
<!--</div>-->

<!--<div class="clearfix"></div>-->
<!--</form>-->


<div class="container"> <br> 


    <div class="loader-container" id="loader" style="display: none;">
    <!-- Loader animation (you can replace this with your own loader) -->
    <div class="loader"></div>
    </div>

<table id="datatableDefault" class="table table-striped text-nowrap w-100">
@if(count($ord)>0)
<div class="form-inline col-md-5">
<div class="form-group form-group-per-page">
<label for="perPage">Show Entries&nbsp;</label>
<select class="form-control" id="perPage" name="perPage">
<option value="10" @if($per_page==10) selected @endif>10</option>
<option value="25" @if($per_page==25) selected @endif>25</option>
<option value="50" @if($per_page==50) selected @endif>50</option>
<option value="100" @if($per_page==100) selected @endif>100</option>
</select>
</div>
</div>
@endif
    
    
    
    <thead class="thead-light">
        <tr>
        <th class="text-center">#</th>
        <th>Select All<br><input type="checkbox" id="checkall" class="from-control checkboxid" onclick="toggle(this)"></th>
        <th>Order ID</th>
        <th>Product ID</th>
        <th>Price</th>
        <th>Customer</th>
        <th>Vendor</th>
        <th>Order Date</th>
        <th>{{ __('keywords.Delivery_Date')}}</th>
        <th>Platform</th>
        <th>Order Status</th>
        <th>{{ __('keywords.Payment Method')}}</th>
        <th>Payment Status</th>
        <th>{{ __('keywords.Details')}}</th>
        <!--<th>{{ __('Assign To Vendor')}}</th>-->
        <th>{{ __('Update Status')}}</th>
        </tr>
    </thead>
    <tbody>
           @if(count($ord)>0)
          @php $i=1; @endphp
          @foreach($ord as $ords)
        <tr>
            <td class="text-center">{{$i}}</td>
            <td>@if($ords->order_status !="Completed" && $ords->order_status !="Cancelled" && $ords->order_status !="Refund")
            <input onclick="checkboxcheck()" type="checkbox" id="ids" name="id" class="from-control checkboxids" value="{{$ords->cart_id}}">
            @endif
            </td>
            <td>{{$ords->group_cart_id}} </td> 
            <td>{{$ords->cart_id}} </td>

            <td>{{$ords->total_products_mrp}}  </td>
            <td>{{$ords->name}} ( {{$ords->user_phone}} )</td>
            
           
            
            @if($orders_status == 'Pause')

            @if($ords->order_status ==NULL || $ords->order_status =="")
            <td><p><span class="dot" style="color:orange"></span><b style="color:green">Completed</b></p></td>
            @endif 
            @if($ords->order_status  == "Pending" || $ords->order_status  == "pending")
            <td><p><span class="dot" style="color:orange"></span><b style="color:orange">Placed</b></p></td>
            @endif 
            @if($ords->order_status =="Confirmed" || $ords->order_status =="confirmed")
            <td><p><span class="dot" style="color:purple"></span><b style="color:purple">Confirmed</b></p></td>
            @endif
            @if($ords->order_status =="out_for_delivery" || $ords->order_status =="Out_For_Delivery")
            <td><p><span class="dot" style="color:orange"></span><b style="color:orange">Out For Delivery</b></p></td>
            @endif
            @if($ords->order_status =="Cancelled" || $ords->order_status =="cancelled")
            <td><p><span class="dot" style="color:red"></span><b style="color:red">Cancelled</b></p></td>
            @endif
            @if($ords->order_status =="Completed" || $ords->order_status =="completed")
            <td><p><span class="dot" style="color:green"></span><b style="color:green">Completed</b></p></td>
            @endif
            @if($ords->order_status =="Pause" || $ords->order_status =="pause")
            <td><p><span class="dot" style="color:#2dccff"></span><b style="color:#2dccff">Pause</b></p></td>
            @endif
            @endif
            @if(!empty($ords->store_name)) 
            <td>{{$ords->store_name}} ( {{$ords->phone_number}} )</td>
            @else
            <td></td>
            @endif
            <td>{{$ords->order_date}}</td>
            <td>{{$ords->delivery_date}}({{$ords->time_slot}})</td>
           
            <td>@if($ords->platform){{$ords->platform}} @else Website @endif</td>
            
            @if($ords->order_status==NULL || $ords->order_status=="")
            <td><p><span class="dot" style="color:orange"></span><b style="color:orange">NOT PLACED</b></p></td>
            @endif 
            @if($ords->order_status == "Pending" || $ords->order_status == "pending")
            <td><p><span class="dot" style="color:orange"></span><b style="color:orange">Placed</b></p></td>
            @endif 
            @if($ords->order_status=="Confirmed" || $ords->order_status=="confirmed")
            <td><p><span class="dot" style="color:blue"></span><b style="color:blue">Confirmed</b></p></td>
            @endif
            @if($ords->order_status=="out_for_delivery" || $ords->order_status=="Out_For_Delivery")
            <td><p><span class="dot" style="color:#3865a3"></span><b style="color:#3865a3">Out For Delivery</b></p></td>
            @endif
            @if($ords->order_status=="Cancelled" || $ords->order_status=="cancelled")
            <td><p><span class="dot" style="color:red"></span><b style="color:red">Cancelled</b></p></td>
            @endif 
            @if($ords->order_status=="Completed" || $ords->order_status=="completed")
            <td><p><span class="dot" style="color:green"></span><b style="color:green">Completed</b></p></td>
            @endif
            @if($ords->order_status=="Processing" || $ords->order_status=="Processing")
            <td><p><span class="dot" style="color:#2dccff"></span><b style="color:#2dccff">Processing</b></p></td>
            @endif
            
            @if($ords->order_status=="Ready_For_Pickup" || $ords->order_status=="ready_for_pickup")
             <td><p><span class="dot" style="color:purple"></span><b style="color:purple">Ready For Pickup</b></p></td>
            @endif
            
            @if($ords->order_status =="Refund" || $ords->order_status =="Refund")
            <td><p><span class="dot" style="color:#ab352c"></span><b style="color:#ab352c">Refund</b></p></td>
            @endif
            
            <td>
            @if($ords->payment_method == "Card")
            <b style="color:green">Card Payment</b>
            @elseif($ords->payment_method == "Wallet")
            <b style="color:green">Wallet Payment</b>
            @else
            @if($ords->payment_method == "COD" || $ords->payment_method == "cod" || $ords->payment_method == "Cod" || $ords->payment_method == "COD") 
            <b style="color:red"> 
            @else 
            <b style="color:green"> 
            @endif 
            {{$ords->payment_method}}
            </b>
            @endif
            </td>
            <td>
                
            @if( ($ords->payment_method == "COD" || $ords->payment_method == "cod" || $ords->payment_method == "Cod" || $ords->payment_method == "COD") &&  ($ords->order_status != "Completed" && $ords->order_status != "Refund") )
            <p><span class="dot" style="color:orange"></span><b style="color:orange">Pending</b></p>
            @else
            <p><span class="dot" style="color:green"></span><b style="color:green">Success</b></p>
            @endif
            </td>
            
            <td><button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal1{{$ords->cart_id}}{{$ords->cart_id}}">{{ __('keywords.Details')}}</button>
            &nbsp; &nbsp;<a target="_blank" rel="noopener noreferrer" style="margin-right: 10px; !important" href="{{ENV('APP_URL')}}admin/invoice/{{$ords->cart_id}}/{{$ords->cart_id}}/{{$ords->delivery_date}}" class="btn btn-success">
            Invoice</a>
            &nbsp; &nbsp;<a target="_blank" rel="noopener noreferrer"  href="{{ENV('APP_URL')}}admin/invoice/a4/{{$ords->cart_id}}/{{$ords->cart_id}}/{{$ords->delivery_date}}" class="btn btn-success">
            A4 Invoice
            </a></td>
           <!--<td></td>-->
          <!--<td> <?php
            if( $ords->order_status == "Pending" && ( empty($ords->store_id) || $ords->store_id == 0 ) ){ ?>
            <form action="{{route('assign_to_vendor')}}" method="post"> 
            {{csrf_field()}}
            <select id='store_id' name="store_id"  class="form-control" required style="padding:0px">
            <option value="">Select Vendor</option>    
            @foreach($store_list as $storelist)
            <option value="{{$storelist->id}}">{{$storelist->store_name}}</option>
            @endforeach
            </select>
            <br>
            <input type="hidden" id="cart_id" name="cart_id" value="{{$ords->cart_id}}">
            <input type="submit" name="submit" value="Assign To Vendor" class="btn btn-info form-control" style="color:#fff;padding:5px">
            </form>
            <?php } ?> 
          </td>-->
            <td>
            
            <?php
            if( $ords->order_status == "Pending"){ ?>
            <form action="{{route('admin_processing')}}" method="post"  onsubmit="submitForm()"> 
            {{csrf_field()}}
            <input type="hidden" id="cart_id" name="cart_id" value="{{$ords->cart_id}}">
            <input type="submit" name="submit" value="Processing" class="btn btn-info form-control" style="color:#fff;padding:5px;width: 50%;">
            </form>
            <?php } ?>    
                
            <?php
            if( $ords->order_status == "Processing"){ ?>
            <form action="{{route('admin_ready_for_pickup')}}" method="post"  onsubmit="submitForm()"> 
            {{csrf_field()}}
            <input type="hidden" id="cart_id" name="cart_id" value="{{$ords->cart_id}}">
            <input type="submit" name="submit" value="Ready For Pickup" class="btn btn-info form-control" style="color:#fff;padding:5px;width: 50%;">
            </form>
            <?php } ?>
            
            <?php
            if( $ords->order_status == "Ready_For_Pickup"){ ?>
            <form action="{{route('admin_out_for_delivery')}}" method="post"  onsubmit="submitForm()"> 
            {{csrf_field()}}
            <input type="hidden" id="cart_id" name="cart_id" value="{{$ords->cart_id}}">
            <input type="submit" name="submit" value="Out For Delivery" class="btn btn-info form-control" style="color:#fff;padding:5px;width: 50%;">
            </form>
            <?php } ?>
            
            <?php
            if( $ords->order_status == "Out_For_Delivery"){ ?>
            <form action="{{route('admin_delivery_completed')}}" method="post"   onsubmit="submitForm()"> 
            {{csrf_field()}}
            <input type="hidden" id="cart_id" name="cart_id" value="{{$ords->cart_id}}">
            <input type="submit" name="submit" value="Completed" class="btn btn-info form-control" style="color:#fff;padding:5px;width: 50%;">
            </form>
            <?php } ?>
            
            <?php
            if( $ords->order_status == "Completed"){ ?>
            <form action="{{route('admin_delivery_refund')}}" method="post"  onsubmit="submitForm()"> 
            {{csrf_field()}}
            <input type="hidden" id="cart_id" name="cart_id" value="{{$ords->cart_id}}">
            <input type="submit" name="submit" value="Refund" class="btn btn-info form-control" style="color:#fff;padding:5px;width: 50%;">
            </form>
            <?php } ?>
            
            <?php
            if( $ords->order_status != "Completed" && $ords->order_status != "Refund" && $ords->order_status != "Cancelled"){ ?>
            <form action="{{route('admin_delivery_cancel')}}" method="post"  onsubmit="submitForm()"> 
            {{csrf_field()}}
            <input type="hidden" id="cart_id" name="cart_id" value="{{$ords->cart_id}}">
            <input type="submit" name="submit" value="Cancel" class="btn btn-info form-control" style="color:#fff;padding:5px;width: 50%;">
            </form>
            <?php } ?>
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


<?php 
$search_orderid=Request::get('search_orderid');
$time_slots=Request::get('time_slots');
$from_order_date=Request::get('from_order_date');
$to_order_date=Request::get('to_order_date');
$from_orders_date=Request::get('from_orders_date');
$to_orders_date=Request::get('to_orders_date');
$society=Request::get('society');

if(!empty($orders_status) || !empty($society) || !empty($time_slots) ||  !empty($from_order_date) || !empty($to_order_date) || !empty($search_orderid) || !empty($from_orders_date) || !empty($to_orders_date))
{
    
?>
@if ($ord->lastPage() > 1)
<?php  
$str_pre=$ord->url($ord->currentPage()-1);
$str_pre1=explode("?",$str_pre);
$search_pre=$str_pre1[0]."?".$str_pre1[1].'&orders_status='.$orders_status.'&search_orderid='.$search_orderid.'&time_slots='.$time_slots.'&from_order_date='.$from_order_date.'&to_order_date='.$to_order_date.'&from_orders_date='.$from_orders_date.'&to_orders_date='.$to_orders_date.'&submit=Search';
?>

<?php  
$str_nxt=$ord->url($ord->currentPage()+1);
$str_nxt1=explode("?",$str_nxt);
$search_nxt=$str_nxt1[0]."?".$str_nxt1[1].'&orders_status='.$orders_status.'&search_orderid='.$search_orderid.'&time_slots='.$time_slots.'&from_order_date='.$from_order_date.'&to_order_date='.$to_order_date.'&from_orders_date='.$from_orders_date.'&to_orders_date='.$to_orders_date.'&submit=Search';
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
$search=$str1[0]."?".$str1[1].'&orders_status='.$orders_status.'&search_orderid='.$search_orderid.'&time_slots='.$time_slots.'&from_order_date='.$from_order_date.'&to_order_date='.$to_order_date.'&from_orders_date='.$from_orders_date.'&to_orders_date='.$to_orders_date.'&submit=Search';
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

<?php } ?>
<br><br>



















</div>
</div>
</div>
</div>
</div>
<div>
</div>
<br><br><br><br>

<!--/////////details model//////////-->
<!--/////////details model//////////-->
@foreach($ord as $ords)
 <div id="printThis">
<div class="modal fade" id="exampleModal1{{$ords->cart_id}}{{$ords->cart_id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="container">
     
    	<div class="modal-dialog" role="document">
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
                        <td colspan="5">
                            <table class="table">
                                <tr>
                                    <td valign="top" style="width:50%">
                                     <strong> {{ __('Order ID')}} : </strong> {{$ords->group_cart_id}}
                                     <br />   
                                    <strong> {{ __('Product ID')}} : </strong> {{$ords->cart_id}}
                                    <br />
                                      <strong>{{ __('keywords.Customer_name')}} : </strong>{{$ords->receiver_name}}<br/>
                                        <strong>{{ __('keywords.Contact')}} : </strong>{{$ords->receiver_phone}}<br/> 
                                    <strong>  {{ __('keywords.Delivery_Date')}} : </strong>{{$ords->delivery_date}}
                                    <br />
                                    <strong>  {{ __('keywords.Time_Slot')}} : </strong>{{$ords->time_slot}}
                                    <br />
                                    </td>
                                    <td  style="width:50%" align="right">
                                        <strong> {{ __('keywords.Delivery Address')}} </strong><br />
                                      <b>{{$ords->type}} :</b> 
                                        @if($ords->city)<br>{{trim($ords->city)}},@endif
                                        @if($ords->house_no)<br>{{trim($ords->house_no)}},@endif
                                        @if($ords->building_villa)<br>{{trim($ords->building_villa)}},@endif
                                        @if($ords->society)<br>{{trim($ords->society)}},@endif
                                        @if($ords->landmark)<br>{{trim($ords->landmark)}}@endif
                                        @if($ords->emirates)<br>{{trim($ords->emirates)}}@endif
                                       <br>
                                        <strong> {{ __('byyu commission')}} </strong>: {{$ords->admin_share}}%<br />
                                        <strong> {{ __('Commission Amount')}} </strong>: {{number_format(($ords->price_without_delivery*$ords->admin_share)/100,2)}} AED<br />
                                     </td>
                                    
                                </tr>
                                
                            </table>
                        </td>
                    </tr>
                    
                    
                    <tr>
                        <th>{{ __('keywords.Product_Name')}}</th>
                        <th>{{ __('keywords.Qty')}}</th>
                        <th>{{ __('Total MRP')}}</th>
                        <th>{{ __('keywords.Price')}}</th>
                        <th>{{ __('keywords.Total_Price')}}</th>
                    </tr>
                    @if(count($details)>0)
                            @php $i=1; @endphp
                            
                        @foreach($details as $detailss)
                        @if($detailss->order_cart_id == $ords->cart_id)            
                          <tr>             
                       
                         <td><p><img style="width:25px;height:25px; border-radius:50%" src="{{url($detailss->varient_image)}}" alt="$detailss->product_name">  {{$detailss->product_name}}({{$detailss->quantity}}{{$detailss->unit}})</p>
                            </td>
                            <td>{{$detailss->qty}}</td>
                             <td>{{number_format($detailss->total_mrp,2)}}</td>
                             <td>
                            <p><span style="color:grey">{{number_format($detailss->price/$detailss->qty,2)}}</span></p>
                           </td>
                            <td> 
                            <p><span style="color:grey">{{number_format(($detailss->price),2)}}</span></p>
                           </td>
    		          	 
                         </tr>
                          <tr>
                        <!--<td><b>Personalized Details</b></td>-->
                          <td><strong>{{ __('Personalized Message:')}}</strong></td>
                            @foreach($details as $detailsss)
                                @if($detailsss->order_cart_id==$ords->cart_id)
                                    </tr> <!-- Close the current table row -->
                                    <tr> <!-- Open a new table row -->
                                    <td colspan="5">
                                        <strong>{{$detailsss->personalized_message}}</strong><br>
                                    </td>
                                @endif
                            @endforeach
                        @foreach($personalized_details as $personalizeddetails)
                        @if($detailss->store_order_id == $personalizeddetails->store_order_id)
                        <tr>
                        <td colspan="2">{{$personalizeddetails->name}}</td>
                        <td colspan="3">
                            <?php if(!empty($personalizeddetails->value)){
                               if($personalizeddetails->type == 'text') { 
                                echo $personalizeddetails->value; 
                                } else { 
                                ?> <img style="width:25px;height:25px; border-radius:50%" src="{{url($personalizeddetails->value)}}"> <?php
                                } 
                            }else{
                                echo "-";
                            } ?> </td>
                        </tr>
                        @endif            
                        @endforeach           
                        </tr>
                        @endif
                        @php $i++; @endphp
                        @endforeach
                        @else
                        <tr>
                              <td>{{ __('keywords.No_data_found')}}</td>
                            </tr>
                       @endif
                       
                       <tr>
							 @foreach($details as $detailss)
                       			@if($detailss->order_cart_id==$ords->cart_id)
									<td><strong>Other Message</strong></td>
									<td><p>@php
											$messages = json_decode($detailss->other_message, true);
										@endphp

										@if(!empty($messages))
											{{ collect($messages)
												->map(fn($m) => $m['value'])
												->implode('  ') }}
										@endif</p></td>
								@endif
							@endforeach
							
				  		</tr>
                   
                        @foreach($details as $detailss)
                        @if($detailss->order_cart_id==$ords->cart_id)
                           
                           
                            <tr>
                            <td colspan="4" class="text-right"><strong class="pull-right">{{ __('Products MRP')}} : </strong></td>
                            <td  class="text-right" colspan="1">
                            <!--<strong>{{number_format($ords->price_without_delivery,2)}}</strong>-->
                            <strong>{{number_format($detailss->total_mrp,2)}}</strong>
                            </td>
                            </tr>
                            
                            <tr>
                            <td colspan="4" class="text-right"><strong class="pull-right">{{ __('Discount On Amount')}} : </strong></td>
                            <td  class="text-right" colspan="1">
                            <!--<strong>{{number_format($ords->price_without_delivery,2)}}</strong>-->
                            <strong>{{number_format($detailss->total_mrp-$detailss->price,2)}}</strong>
                            </td>
                            </tr>
                           
                            <tr>
                            <td colspan="4" class="text-right"><strong class="pull-right">{{ __('keywords.Products_Price')}} : </strong></td>
                            <td  class="text-right" colspan="1">
                            <!--<strong>{{number_format($ords->price_without_delivery,2)}}</strong>-->
                            <strong>{{number_format($detailss->price,2)}}</strong>
                            </td>
                            </tr>
                            
                            <tr>
                                <td colspan="4"  class="text-right"><strong class="pull-right">{{ __('Coupon Discount')}} ({{$ords->coupon_id}}) : </strong></td>
                                 <td  class="text-right"  colspan="1">
                                    <strong >-{{number_format($ords->coupon_discount,2)}}</strong>
                                </td>
                            </tr>
                            
                            @if($ords->delivery_charge)
                            <tr>
                                <td colspan="4"  class="text-right"><strong class="pull-right">{{ __('keywords.Delivery_Charge')}} : </strong></td>
                                 <td  class="text-right"  colspan="1">
                                    <strong >+{{number_format($ords->delivery_charge,2)}}</strong>
                                </td>
                            </tr>
                            
                            @endif
                            
                            
                            <tr>    
                                <td colspan="4"  class="text-right"><strong class="pull-right">Paid By Wallet : </strong></td>
                                 <td  class="text-right" colspan="1">
                                     <?php
                                     $paidbywallet = ($detailss->price)-($ords->total_products_mrp+$ords->coupon_discount);
                                     ?>
                                    <strong>-{{number_format($detailss->paid_by_wallet,2)}}</strong>
                                    <!--<strong>-{{number_format($ords->paid_by_wallet,2)}}</strong>-->
                                </td>
                            </tr>

                            <tr>
                                <td colspan="4" class="text-right"><strong class="pull-right">{{ __('keywords.Net_Total(Payable)')}}:</strong></td>
                                <!--<td  class="text-right" colspan="1">{{number_format($ords->rem_price,2)}}</td>-->
                                 <?php
                                     $total = ($detailss->total_products_mrp);
                                     ?>
                                <td  class="text-right" colspan="1">{{number_format($total,2)}}</td>
                            </tr>
                            @endif
                            @endforeach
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

  $(document).ready(function(){
      var per_page = '{{$per_page}}';
      $('#perPage [value="'+ per_page +'"]').attr('selected','selected');

      var form = $('form#form-filter');
      $('#perPage').on('change',function(){

         $('#per_page').val($(this).val());
         $('.btn-search').click();
      });
    });

    
document.multiselect('#testSelect1')
.setCheckBoxClick("checkboxAll", function(target, args) {
console.log("Checkbox 'Select All' was clicked and got value ", args.checked);
})
.setCheckBoxClick("1", function(target, args) {
console.log("Checkbox for item with value '1' was clicked and got value ", args.checked);
});

function enable() {
document.multiselect('#testSelect1').setIsEnabled(true);
}

function disable() {
document.multiselect('#testSelect1').setIsEnabled(false);
}


    
</script>                  


    @endsection
</div>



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


<script>
    function confirmstatusprocessing(cart_id) {
        
      // Display a confirmation dialog
      var confirmed = window.confirm("Are you sure you want to update status?");
      // If the user clicks OK, submit the form
        if (confirmed) {
        $('#statusprocessing-'+cart_id).submit();
        }
    }
  </script>
  
    <script>
    function submitForm() {
    document.getElementById("loader").style.display = "flex";
    }
    </script>
