@extends('store.layout.app')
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
input.btn.btn-info.form-control {
    width: 40%;
    color: white !important;
    padding: 0px !important;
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
      <h4 class="card-title ">{{$title}} </h4>
    </div>
<br>
<div class="container-fluid">
 <div class="row">
<div class="col-lg-12">
              @if($orders_status == 'Pending')
               <form action="{{route('pending_orders_report')}}" method="get" >
              @elseif($orders_status == 'Confirmed')
              <form action="{{route('ongoing_orders_report')}}" method="get" >
              @elseif($orders_status == 'Out_For_Delivery')
              <form action="{{route('out_for_delivery_orders_report')}}" method="get" >
              @elseif($orders_status == 'Completed')
              <form action="{{route('completed_orders_report')}}" method="get" >
             @elseif($orders_status == 'Missed')
             <form action="{{route('missed_orders_report')}}" method="get" >
             @elseif($orders_status == 'All')
             <form action="{{route('all_orders_report')}}" method="get" >
             @elseif($orders_status == 'Pause')
             <form action="{{route('pause_orders_report')}}" method="get" >
              @else
              <form action="{{route('cancelled_orders_report')}}" method="get" > 
              @endif
                        <div class="form-row">
                            
                            <div class="col-lg-3">
                            <lable>Order Status:</lable>
                            <!--<input type="hidden" value="{{$orders_status}}" >-->
                            <select class="form-control" id="orders_status" name="orders_status">
                                <option value="">Select Status</option>
                                <option value="All">All</option>
                                <option value="Pending">Pending</option>
                                <option value="Confirmed">Confirmed</option>
                                <option value="Out_For_Delivery">Out For Delivery</option>
                                <option value="Completed">Completed</option>
                                <option value="Cancelled">Cancelled</option>
                                <option value="Missed">Missed</option>
                                <option value="Pause">Pause</option>
                                <!--<option value="Nextday">Next Day</option>-->
                            </select>
                            <script type="text/javascript">
                            document.getElementById('orders_status').value="{{$orders_status}}";
                            </script>
                            </div>
                            
                            
                            <div class="col-lg-6">
                            <lable>Order ID/Customer Name/Delivery ID/Barcode:</lable>
                            <!--<input type="hidden" value="{{$orders_status}}" id="orders_status" name="orders_status">-->
                            <input type="text" value="{{ !empty(Request::get('search_orderid')) ? Request::get('search_orderid') : '' }}" name="search_orderid" id="search_orderid" aria-controls="editable-sample" class="form-control medium" placeholder="Order ID/Customer Name/Delivery ID/Barcode"/>
                            </div>
                            <br><br><br><br>
                            <div class="col-lg-3">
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
                            <div class="col-lg-3">
                                <lable>Delivery From Date :</lable>
                                <input type="date" value="{{ !empty(Request::get('from_order_date')) ? Request::get('from_order_date') : '' }}" name="from_order_date"  id="from_order_date" aria-controls="editable-sample" class="form-control medium" />
                            </div>
                            <div class="col-lg-3">
                                <lable>Delivery To Date :</lable>
                                <input type="date" value="{{ !empty(Request::get('to_order_date')) ? Request::get('to_order_date') : '' }}" name="to_order_date" id="to_order_date" aria-controls="editable-sample" class="form-control medium" />
                            </div>
                            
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
                             <div class="form-group col-md-2 noBottomMargin">
                                 <br>
                                 <input type="submit" name="submit" value="Search" class="btn btn-primary form-control">
                             </div>
                            <div class="form-group col-md-2 noBottomMargin">
                                <br>
                                <?php $orders_statuss="orders_status=".$orders_status;?>
                                
                                
                                @if($orders_status == 'Pending')
                                <a href="{{route('pending_orders_report',$orders_statuss)}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                                @elseif($orders_status == 'Confirmed')
                                <a href="{{route('ongoing_orders_report',$orders_statuss)}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                                @elseif($orders_status == 'Out_For_Delivery')
                                <a href="{{route('out_for_delivery_orders_report',$orders_statuss)}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                                @elseif($orders_status == 'Completed')
                                <a href="{{route('completed_orders_report',$orders_statuss)}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                                @elseif($orders_status == 'Missed')
                                <a href="{{route('missed_orders_report',$orders_statuss)}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                                @elseif($orders_status == 'All')
                                <a href="{{route('all_orders_report',$orders_statuss)}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                                @elseif($orders_status == 'Pause')
                                <a href="{{route('pause_orders_report',$orders_statuss)}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                                @else
                                <a href="{{route('cancelled_orders_report',$orders_statuss)}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                                @endif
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
<div class="container"> <br> 
<table id="datatableDefault" class="table table-striped text-nowrap w-100">
    <thead class="thead-light">
        <tr>
        <th class="text-center">#</th>
        <th>ORDER ID || Subscription ID</th>
        <th>DELIVERY ID</th>
        <th>Price</th>
        <th>Customer</th>
        <!--<th>Order Date</th>-->
        @if($orders_status == 'Pause')
        <th>Other Status</th>
        @endif
        <th>{{ __('keywords.Delivery_Date')}}</th>
        <th>Order Date</th>
        <th>Barcode</th>
        <th>Order Status</th>
        <th>{{ __('keywords.Payment Method')}}</th>
        <th>Payment Status</th>
        <th>Delivered Time</th>
        <th>{{ __('keywords.Details')}}</th>
        <th>{{ __('keywords.Invoice')}}</th>
        @if($store->store_id!=NULL)
            @if($store_role->store_role_id != 21 && $store_role->store_role_id != 22 && $store_role->store_role_id != 23 && $store_role->store_role_id != 19  )
                <th>Pause / Resume </th>
                <th>Payment Deduction </th>
      
            @endif
        @else
                <th>Pause / Resume </th>
                <th>Payment Deduction </th>
        @endif
        <th>Cancel Order Reason </th>
        <th>Delivered By</th>
        </tr>
    </thead>
    <tbody>
           @if(count($ord)>0)
          @php $i=1; @endphp
          @foreach($ord as $ords)
        <tr>
            <td class="text-center">{{$i}}</td>
            <td>{{$ords->cart_id}} ||  {{$ords->subscription_id}}</td>
            <td>{{$ords->delivery_unique_code}}</td>
             <?php
             $list  =   DB::table('store_orders')
             ->where('store_order_id',$ords->store_order_id)
             ->select('price','qty')
             ->first();
           ?>
            <td>{{number_format($list->price,2)}}</td>
            <td>{{$ords->name}}<p style="font-size:14px">({{$ords->user_phone}})</p></td>
            
            <?php
            $subscription_id=$ords->subscription_id;
            $subscriptionorder=DB::table('subscription_order')
            ->where('subscription_id',$subscription_id)
            ->where('order_status','!=','Pause')
            ->select('order_status')
            ->first();
            ?>
            @if($orders_status == 'Pause')
            @if(@$subscriptionorder->order_status==NULL || @$subscriptionorder->order_status=="")
            <td><p><span class="dot" style="color:orange"></span><b style="color:green">Completed</b></p></td>
            @endif 
            @if(@$subscriptionorder->order_status == "Pending" || @$subscriptionorder->order_status == "pending")
            <td><p><span class="dot" style="color:orange"></span><b style="color:orange">Pending</b></p></td>
            @endif 
            @if(@$subscriptionorder->order_status=="Confirmed" || @$subscriptionorder->order_status=="confirmed")
            <td><p><span class="dot" style="color:purple"></span><b style="color:purple">Confirmed</b></p></td>
            @endif
            @if(@$subscriptionorder->order_status=="out_for_delivery" || @$subscriptionorder->order_status=="Out_For_Delivery")
            <td><p><span class="dot" style="color:orange"></span><b style="color:orange">Out For Delivery</b></p></td>
            @endif
            @if(@$subscriptionorder->order_status=="Cancelled" || @$subscriptionorder->order_status=="cancelled")
            <td><p><span class="dot" style="color:red"></span><b style="color:red">Cancelled</b></p></td>
            @endif
            @if(@$subscriptionorder->order_status=="Completed" || @$subscriptionorder->order_status=="completed")
            <td><p><span class="dot" style="color:green"></span><b style="color:green">Completed</b></p></td>
            @endif
            @if(@$subscriptionorder->order_status=="Pause" || @$subscriptionorder->order_status=="pause")
            <td><p><span class="dot" style="color:#2dccff"></span><b style="color:#2dccff">Pause</b></p></td>
            @endif
            
            
            @endif
            
            
            <!--<td>{{$ords->order_date}}</td>-->
             <td>{{$ords->delivery_date}}({{$ords->time_slot}})</td>
             <td>{{$ords->order_date}}</td>
             <td>{{$ords->ean}}</td>
            @if($ords->order_status==NULL || $ords->order_status=="")
             <td><p><span class="dot" style="color:orange"></span><b style="color:orange">NOT PLACED</b></p></td>
            @endif 
               @if($ords->order_status == "Pending" || $ords->order_status == "pending")
             <td><p><span class="dot" style="color:orange"></span><b style="color:orange">Pending</b></p></td>
            @endif 
             @if($ords->order_status=="Confirmed" || $ords->order_status=="confirmed")
             <td><p><span class="dot" style="color:purple"></span><b style="color:purple">Confirmed</b></p></td>
            @endif
             @if($ords->order_status=="out_for_delivery" || $ords->order_status=="Out_For_Delivery")
             <td><p><span class="dot" style="color:orange"></span><b style="color:orange">Out For Delivery</b></p></td>
            @endif
             @if($ords->order_status=="Cancelled" || $ords->order_status=="cancelled")
             <td><p><span class="dot" style="color:red"></span><b style="color:red">Cancelled</b></p></td>
            @endif
             @if($ords->order_status=="Completed" || $ords->order_status=="completed")
             <td><p><span class="dot" style="color:green"></span><b style="color:green">Completed</b></p></td>
            @endif
             @if($ords->order_status=="Pause" || $ords->order_status=="pause")
             <td><p><span class="dot" style="color:#2dccff"></span><b style="color:#2dccff">Pause</b></p></td>
            @endif
            <td>
            @if($ords->si_order ==  'yes')
            <b style="color:green">Card Payment</b>
            @else
            @if($ords->payment_method == "COD" || $ords->payment_method == "cod" || $ords->payment_method == "Cod" || $ords->payment_method == "COD") <b style="color:red"> @else <b style="color:green"> @endif {{$ords->payment_method}}</b>
            @endif
            </td>
            <td>
            @if($ords->si_order ==  'yes')   
            @if($ords->si_payment_flag == 'no' && @$subscriptionorder->order_status !="Completed")
            <p><span class="dot" style="color:orange"></span><b style="color:orange">Pending</b></p>
            @else
            <p><span class="dot" style="color:green"></span><b style="color:green">Success</b></p>
            @endif
            @else
            <p><span class="dot" style="color:green"></span><b style="color:green">Success</b></p>
            @endif
            </td>
            <?php
            $to_time = strtotime($ords->out_of_delivery_datetime);
            $from_time = strtotime($ords->complete_delivery_datetime);
            $total_min=round(abs($to_time - $from_time) / 60). " minute";
            $from_datte=date('h:i a',strtotime($ords->complete_delivery_datetime));
            ?>
            <td>{{$total_min}} ({{$from_datte}})</td>
           
            <td><button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal1{{$ords->subscription_id}}{{$ords->cart_id}}">{{ __('keywords.Details')}}</button></td>
            <td><a target="_blank" rel="noopener noreferrer" style="margin-right: 10px; !important" href="{{ENV('APP_URL')}}store/store/invoice/{{$ords->cart_id}}/{{$ords->store_order_id}}/{{$ords->delivery_date}}" class="btn btn-success">
            Invoice
            </a>&nbsp; &nbsp;<a target="_blank" rel="noopener noreferrer"  href="{{ENV('APP_URL')}}store/store/invoice/a4/{{$ords->cart_id}}/{{$ords->store_order_id}}/{{$ords->delivery_date}}" class="btn btn-success">
            A4 Invoice
            </a></td>
             @if($store->store_id!=NULL)
             @if($store_role->store_role_id != 21 && $store_role->store_role_id != 22 && $store_role->store_role_id != 23 && $store_role->store_role_id != 19  )  
            <td>
            
            <form action="{{route('pause_and_resume_order')}}" method="post" > 
            {{csrf_field()}}
            <input type="hidden" name="subscription_idsss" value="{{$ords->subscription_idsss}}">
            <?php
            $cureent_datetime=date('H:i');
            if($cureent_datetime > "12:00")
            {
            $calendar_t_value=1;    
            }else
            {
            $calendar_t_value=1; 
            }
            $Date =date("Y-m-d");
            $datesssss=date('Y-m-d', strtotime($Date. ' + '.$calendar_t_value.' days'));
            $delivery_date=$ords->delivery_date;
            $datesssssss=date('Y-m-d');
            $order_status=$ords->order_status;
            if( $datesssssss <= $delivery_date && ($ords->order_status == "Pending" || $ords->order_status == "Pause") && $ords->si_payment_flag == 'no'){
           
           if($order_status == "Pause" && $datesssss <= $delivery_date){    
          ?>
          <input type="hidden" name="pause_idsss" value="resume">
          <input type="submit" name="submit" value="Resume" class="btn btn-info form-control">
          <?php } else if($order_status == "Pending") { ?>
          <input type="hidden" name="pause_idsss" value="pause">
          <input type="submit" name="submit" value="Pause" class="btn btn-info form-control">
          <?php } } ?>
          </form>
          
          </td>
          
          <td>
            <?php 
            $time_slot=$ords->time_slot;
            $dates=date('H:i:s');
            if( (($dates >= '20:00:00' || $dates <= "10:00:00") && ($time_slot == "06:00 am - 10:00 am"))){
            ?>
            <?php
            $delivery_date=$ords->delivery_date;
            $date_today=date('Y-m-d');
            $calendar_t_value=1; 
            $next_day=date('Y-m-d', strtotime($date_today. ' + '.$calendar_t_value.' days'));
            if( ( $date_today == $delivery_date || $next_day == $delivery_date)  && $ords->si_payment_flag == 'no' && $ords->order_status == "Pending" && $ords->si_order ==  'yes' ){ ?>
            <form action="{{route('order_si_payment_deduction')}}" method="post" > 
            {{csrf_field()}}
            <input type="hidden" name="subscription_id_payment" value="{{$ords->subscription_id}}">
            <input type="submit" name="submit" value="Pay Now" class="btn btn-info form-control">
            </form>
            <?php } ?> 
            <?php } ?>
            
            <?php 
            $time_slot=$ords->time_slot;
            $dates=date('H:i:s');
            if( (($dates >= '12:00:00' && $dates <= "21:00:00") && ( ($time_slot == "05:00 pm - 09:00 pm") && ($time_slot == "02:00 pm - 05:00 pm") ) ) ){
            ?>
            <?php
            $delivery_date=$ords->delivery_date;
            $date_today=date('Y-m-d');
            if( $date_today == $delivery_date && $ords->si_payment_flag == 'no' && $ords->order_status == "Pending" && $ords->si_order ==  'yes' ){ ?>
            <form action="{{route('order_si_payment_deduction')}}" method="post" > 
            {{csrf_field()}}
            <input type="hidden" name="subscription_id_payment" value="{{$ords->subscription_id}}">
            <input type="submit" name="submit" value="Pay Now" class="btn btn-info form-control">
            </form>
            <?php } ?> 
            <?php } ?>
            
            
          </td>
          @endif
          @else
          <td>
            
            <form action="{{route('pause_and_resume_order')}}" method="post" > 
            {{csrf_field()}}
            <input type="hidden" name="subscription_idsss" value="{{$ords->subscription_idsss}}">
            <?php
            $cureent_datetime=date('H:i');
            if($cureent_datetime > "12:00")
            {
            $calendar_t_value=1;    
            }else
            {
            $calendar_t_value=1; 
            }
            $Date =date("Y-m-d");
            $datesssss=date('Y-m-d', strtotime($Date. ' + '.$calendar_t_value.' days'));
            $delivery_date=$ords->delivery_date;
            $datesssssss=date('Y-m-d');
            $order_status=$ords->order_status;
            if( $datesssssss <= $delivery_date && ($ords->order_status == "Pending" || $ords->order_status == "Pause") && $ords->si_payment_flag == 'no'){
           
           if($order_status == "Pause" && $datesssss <= $delivery_date){    
          ?>
          <input type="hidden" name="pause_idsss" value="resume">
          <input type="submit" name="submit" value="Resume" class="btn btn-info form-control">
          <?php } else if($order_status == "Pending") { ?>
          <input type="hidden" name="pause_idsss" value="pause">
          <input type="submit" name="submit" value="Pause" class="btn btn-info form-control">
          <?php } } ?>
          </form>
          
          </td>
          
          <td>
            <?php 
            $time_slot=$ords->time_slot;
            $dates=date('H:i:s');
            if( (($dates >= '20:00:00' || $dates <= "10:00:00") && ($time_slot == "06:00 am - 10:00 am"))){
            ?>
            <?php
            $delivery_date=$ords->delivery_date;
            $date_today=date('Y-m-d');
            $calendar_t_value=1; 
            $next_day=date('Y-m-d', strtotime($date_today. ' + '.$calendar_t_value.' days'));
            if( ( $date_today == $delivery_date || $next_day == $delivery_date)  && $ords->si_payment_flag == 'no' && $ords->order_status == "Pending" && $ords->si_order ==  'yes' ){ ?>
            <form action="{{route('order_si_payment_deduction')}}" method="post" > 
            {{csrf_field()}}
            <input type="hidden" name="subscription_id_payment" value="{{$ords->subscription_id}}">
            <input type="submit" name="submit" value="Pay Now" class="btn btn-info form-control">
            </form>
            <?php } ?> 
            <?php } ?>
            
            <?php 
            $time_slot=$ords->time_slot;
            $dates=date('H:i:s');
            if( (($dates >= '12:00:00' && $dates <= "21:00:00") && ( ($time_slot == "05:00 pm - 09:00 pm") && ($time_slot == "02:00 pm - 05:00 pm") ) ) ){
            ?>
            <?php
            $delivery_date=$ords->delivery_date;
            $date_today=date('Y-m-d');
            if( $date_today == $delivery_date && $ords->si_payment_flag == 'no' && $ords->order_status == "Pending" && $ords->si_order ==  'yes' ){ ?>
            <form action="{{route('order_si_payment_deduction')}}" method="post" > 
            {{csrf_field()}}
            <input type="hidden" name="subscription_id_payment" value="{{$ords->subscription_id}}">
            <input type="submit" name="submit" value="Pay Now" class="btn btn-info form-control">
            </form>
            <?php } ?> 
            <?php } ?>
            
            
          </td>
          @endif
            <td>{{$ords->cancel_reason}}</td>
            <td>{{@$ords->boy_name}}</td>
        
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
<div class="modal fade" id="exampleModal1{{$ords->subscription_id}}{{$ords->cart_id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                    <strong> {{ __('keywords.Order_Id')}} : </strong> {{$ords->cart_id}}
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
                                      
                                        <b>{{$ords->type}} :</b> {{$ords->building_villa}},{{$ords->street}},{{$ords->society}},<br>@if($ords->landmark !=NULL) {{$ords->landmark}},<br>@endif {{$ords->city}},{{$ords->state}},<br>
                                          {{$ords->pincode}}
                                     </td>
                                    
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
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
                          @if($detailss->cart_id==$ords->cart_id)
                          @if($detailss->store_order_id==$ords->store_order_id)
                         <td><p><img style="width:25px;height:25px; border-radius:50%" src="{{url($detailss->varient_image)}}" alt="$detailss->product_name">  {{$detailss->product_name}}({{$detailss->quantity}}{{$detailss->unit}})</p>
                            </td>
                            <td>{{$detailss->qty}}</td>
                             <td> @if($detailss->tx_per == 0 || $detailss->tx_per == NULL)0 @else {{$detailss->tx_per}}@endif % @if($detailss->tx_per != 0 && $detailss->tx_name != NULL)({{$detailss->tx_name}})@endif</td>
                             <td>
                            <p><span style="color:grey">{{number_format($detailss->price/$detailss->qty,2)}}</span></p>
                           </td>
                            <td> 
                            <p><span style="color:grey">{{number_format(($detailss->price),2)}}</span></p>
                           </td>
                           @endif
    		          	  @endif
                         </tr>
                            @php $i++; @endphp
                            @endforeach
                          @else
                            <tr>
                              <td>{{ __('keywords.No_data_found')}}</td>
                            </tr>
                                  @endif
                   
                        @foreach($details as $detailss)
                        @if($detailss->cart_id==$ords->cart_id)
                          @if($detailss->store_order_id==$ords->store_order_id)
                            <tr>
                                <td colspan="4" class="text-right"><strong class="pull-right">{{ __('keywords.Products_Price')}} : </strong></td>
                                 <td  class="text-right" colspan="1">
                                    <!--<strong>{{number_format($ords->price_without_delivery,2)}}</strong>-->
                                    <strong>{{number_format($detailss->price,2)}}</strong>
                                </td>
                            </tr><tr>
                                <td colspan="4"  class="text-right"><strong class="pull-right">{{ __('keywords.Delivery_Charge')}} : </strong></td>
                                 <td  class="text-right"  colspan="1">
                                    <strong >+{{number_format($ords->delivery_charge,2)}}</strong>
                                </td>
                            </tr>
                            @if($ords->paid_by_wallet > 0 && $ords->si_order ==  'no'))
                            <tr>    
                                <td colspan="4"  class="text-right"><strong class="pull-right">Paid By Wallet : </strong></td>
                                 <td  class="text-right" colspan="1">
                                     <?php
                                     $paidbywallet = ($detailss->price)+$detailss->delivery_charge;
                                     ?>
                                    <strong>-{{number_format($paidbywallet,2)}}</strong>
                                    <!--<strong>-{{number_format($ords->paid_by_wallet,2)}}</strong>-->
                                </td>
                            </tr>
                            @endif
                            @if($ords->coupon_discount > 0)
                           <!-- <tr>    
                                <td colspan="4" class="text-right"><strong class="pull-right">{{ __('keywords.Coupon_Discount')}} : </strong></td>
                                 <td  class="text-right" colspan="1">
                                    <strong class="">-{{number_format($ords->coupon_discount,2)}}</strong>
                                </td>
                            </tr>-->
                            @endif
                            <tr>
                                <td colspan="4" class="text-right"><strong class="pull-right">{{ __('keywords.Net_Total(Payable)')}}:</strong></td>
                                <!--<td  class="text-right" colspan="1">{{number_format($ords->rem_price,2)}}</td>-->
                                 <?php
                                     $total = ($detailss->price)+$detailss->delivery_charge;
                                     ?>
                                <td  class="text-right" colspan="1">{{number_format($total,2)}}</td>
                            </tr>
                            @endif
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



/*function export_all_reports()
{
    var _token = jQuery('input[name="_token"]').val();
    var orders_status=document.getElementById("orders_status").value;
    var from_order_date=document.getElementById("from_order_date").value;
    var to_order_date=document.getElementById("to_order_date").value;
    var search_orderid=document.getElementById("search_orderid").value;
    var time_slots=document.getElementById("time_slots").value;
    
    jQuery.ajax({
    url: "{{ENV('APP_URL')}}store/store/export_all_reports",
    method: "POST",
    data: {time_slots:time_slots,orders_status:orders_status,from_order_date:from_order_date,to_order_date:to_order_date,search_orderid:search_orderid,_token: _token
    },
    success: function(result) {
    jQuery('#department_id').html(result);
    }
    })

}*/
</script>